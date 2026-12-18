/**
 * E-Theap Digital Wedding Invitation — Cloudflare Worker + D1 Edge Runtime
 * Serves pre-rendered Laravel Blade pages, Vite assets, SVG artwork,
 * synthesized Khmer pentatonic WAV melody, dynamic personalized guest routes
 * (/{guest} & /visal-weds-bopha/{guest}), and live D1-backed RSVP/Guestbook.
 */

const INVITATION_BASE_PATH = "/__invitation_base__";
const RESERVED_PATHS = new Set([
  "admin",
  "login",
  "logout",
  "robots.txt",
  "favicon.ico",
  "up",
]);

function escapeHtml(str) {
  return String(str)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

function decodeGuestSegment(raw) {
  try {
    return decodeURIComponent(raw).replace(/_+/g, " ").trim();
  } catch {
    return String(raw).replace(/_+/g, " ").trim();
  }
}

function base64ToUint8Array(b64) {
  const bin = atob(b64);
  const len = bin.length;
  const bytes = new Uint8Array(len);
  for (let i = 0; i < len; i++) {
    bytes[i] = bin.charCodeAt(i);
  }
  return bytes;
}

async function decodeAssetResponse(row, cacheControl) {
  const bytes = base64ToUint8Array(row.body_b64);
  const headers = {
    "Content-Type": row.content_type,
    "Cache-Control": cacheControl,
  };
  if (Number(row.is_gzip) === 1) {
    const stream = new Response(bytes).body.pipeThrough(
      new DecompressionStream("gzip")
    );
    return new Response(stream, { status: 200, headers });
  }
  return new Response(bytes, { status: 200, headers });
}

async function decodeAssetText(row) {
  const res = await decodeAssetResponse(row, "no-cache");
  return await res.text();
}

function buildWeddingWavBuffer() {
  const sampleRate = 11025;
  const duration = 8;
  const totalSamples = sampleRate * duration;
  const notes = [261.63, 293.66, 329.63, 392.0, 440.0, 523.25, 440.0, 392.0];
  const noteLen = Math.floor(totalSamples / notes.length);
  const dataSize = totalSamples * 2;
  const buffer = new ArrayBuffer(44 + dataSize);
  const view = new DataView(buffer);

  const writeStr = (offset, str) => {
    for (let i = 0; i < str.length; i++) {
      view.setUint8(offset + i, str.charCodeAt(i));
    }
  };

  writeStr(0, "RIFF");
  view.setUint32(4, 36 + dataSize, true);
  writeStr(8, "WAVE");
  writeStr(12, "fmt ");
  view.setUint32(16, 16, true);
  view.setUint16(20, 1, true);
  view.setUint16(22, 1, true);
  view.setUint32(24, sampleRate, true);
  view.setUint32(28, sampleRate * 2, true);
  view.setUint16(32, 2, true);
  view.setUint16(34, 16, true);
  writeStr(36, "data");
  view.setUint32(40, dataSize, true);

  for (let i = 0; i < totalSamples; i++) {
    const idx = Math.min(notes.length - 1, Math.floor(i / noteLen));
    const pos = i % noteLen;
    const t = i / sampleRate;
    const env =
      Math.min(1.0, pos / 400.0) * Math.min(1.0, (noteLen - pos) / 800.0);
    const freq = notes[idx];
    const val =
      (0.55 * Math.sin(2 * Math.PI * freq * t) +
        0.25 * Math.sin(2 * Math.PI * (freq * 1.5) * t) +
        0.2 * Math.sin(2 * Math.PI * (freq * 0.5) * t)) *
      env;
    const clamped = Math.max(-1.0, Math.min(1.0, val));
    view.setInt16(44 + i * 2, Math.round(clamped * 9000), true);
  }

  return buffer;
}

async function renderInvitationPage(env, guestName, requestUrl) {
  const assetRow = await env.DB.prepare(
    "SELECT path, content_type, is_gzip, body_b64 FROM edge_assets WHERE path = ? LIMIT 1"
  )
    .bind(INVITATION_BASE_PATH)
    .first();

  if (!assetRow) {
    return new Response("Invitation template not seeded yet.", { status: 503 });
  }

  const wishesResult = await env.DB.prepare(
    "SELECT id, name, rsvp_status, pax, wish_message, created_at_human FROM guests WHERE wish_message IS NOT NULL AND wish_message != '' ORDER BY id DESC LIMIT 50"
  ).all();

  const wishes = wishesResult.results || [];
  let html = await decodeAssetText(assetRow);

  const safeGuestText = escapeHtml(guestName || "ភ្ញៀវកិត្តិយស");
  const safeOgText = escapeHtml(guestName || "");

  html = html
    .replaceAll("'ETHEAP_SSR_GUEST_PLACEHOLDER'", "''")
    .replaceAll("&#039;ETHEAP_SSR_GUEST_PLACEHOLDER&#039;", "&#039;&#039;")
    .replaceAll("ETHEAP_SSR_GUEST_PLACEHOLDER", safeGuestText)
    .replaceAll("ETHEAP_OG_GUEST_PLACEHOLDER", safeOgText);

  const edgePayload = JSON.stringify({
    guestName: guestName || "",
    wishes,
  }).replace(/<\//g, "<\\/");

  const injection = `<script>window.__ETHEAP_EDGE__=${edgePayload};</script></head>`;
  html = html.replace("</head>", injection);

  const origin = new URL(requestUrl).origin;
  html = html.replace(
    /content="\/images\/templates\//g,
    `content="${origin}/images/templates/`
  );

  return new Response(html, {
    status: 200,
    headers: {
      "Content-Type": "text/html; charset=utf-8",
      "Cache-Control": "no-store",
    },
  });
}

export default {
  async fetch(request, env, ctx) {
    const url = new URL(request.url);
    const pathname = url.pathname.length > 1 ? url.pathname.replace(/\/+$/, "") : "/";

    console.log(
      JSON.stringify({
        level: "info",
        method: request.method,
        pathname,
      })
    );

    try {
      // 1. Health check
      if (pathname === "/up") {
        return Response.json({ ok: true, service: "e-theap-wedding" });
      }

      // 2. Audio melody (cached at edge)
      if (request.method === "GET" && pathname === "/audio/khmer-wedding-melody.wav") {
        const cache = caches.default;
        const cacheKey = new Request(url.origin + pathname, { method: "GET" });
        const cached = await cache.match(cacheKey);
        if (cached) return cached;

        const wav = buildWeddingWavBuffer();
        const res = new Response(wav, {
          status: 200,
          headers: {
            "Content-Type": "audio/wav",
            "Cache-Control": "public, max-age=31536000, immutable",
          },
        });
        ctx.waitUntil(cache.put(cacheKey, res.clone()));
        return res;
      }

      // 3. Language switcher
      if (request.method === "GET" && (pathname === "/lang/km" || pathname === "/lang/en")) {
        const locale = pathname.endsWith("/en") ? "en" : "km";
        const accept = request.headers.get("Accept") || "";
        const cookie = `locale=${locale}; Path=/; Max-Age=31536000; SameSite=Lax`;

        if (accept.includes("application/json")) {
          return new Response(JSON.stringify({ success: true, locale }), {
            status: 200,
            headers: {
              "Content-Type": "application/json",
              "Set-Cookie": cookie,
            },
          });
        }

        const referer = request.headers.get("Referer") || "/";
        return new Response(null, {
          status: 302,
          headers: {
            Location: referer,
            "Set-Cookie": cookie,
          },
        });
      }

      // 4. AJAX RSVP & Guestbook submission backed by Cloudflare D1
      if (request.method === "POST" && /^\/invitations\/[^/]+\/rsvp$/.test(pathname)) {
        const contentLength = Number(request.headers.get("content-length") || "0");
        if (contentLength > 16384) {
          return Response.json({ message: "Payload too large." }, { status: 413 });
        }

        let body;
        try {
          body = await request.json();
        } catch {
          return Response.json({ message: "Invalid JSON payload." }, { status: 400 });
        }

        const name = String(body?.name || "").trim().slice(0, 255);
        const phone = body?.phone ? String(body.phone).trim().slice(0, 50) : null;
        const rsvpStatus = body?.rsvp_status === "declined" ? "declined" : "attending";
        const pax =
          rsvpStatus === "declined"
            ? 0
            : Math.max(1, Math.min(20, Number(body?.pax) || 1));
        const wishRaw = String(body?.wish_message || "").trim().slice(0, 1000);
        const wishMessage = wishRaw !== "" ? wishRaw : null;

        if (!name) {
          return Response.json({ message: "Name is required." }, { status: 422 });
        }

        const pending = await env.DB.prepare(
          "SELECT id, phone, wish_message FROM guests WHERE LOWER(name) = LOWER(?) AND rsvp_status = 'pending' LIMIT 1"
        )
          .bind(name)
          .first();

        let guestId;
        let statusCode = 201;

        if (pending) {
          statusCode = 200;
          guestId = pending.id;
          await env.DB.prepare(
            "UPDATE guests SET name = ?, phone = ?, rsvp_status = ?, pax = ?, wish_message = ?, created_at_human = 'Just now' WHERE id = ?"
          )
            .bind(
              name,
              phone || pending.phone || null,
              rsvpStatus,
              pax,
              wishMessage || pending.wish_message || null,
              guestId
            )
            .run();
        } else {
          const inserted = await env.DB.prepare(
            "INSERT INTO guests (name, phone, rsvp_status, pax, wish_message, created_at_human) VALUES (?, ?, ?, ?, ?, 'Just now')"
          )
            .bind(name, phone, rsvpStatus, pax, wishMessage)
            .run();
          guestId = inserted.meta?.last_row_id || Date.now();
        }

        const counts = await env.DB.prepare(
          "SELECT COALESCE(SUM(CASE WHEN rsvp_status = 'attending' THEN pax ELSE 0 END), 0) AS attending_pax, SUM(CASE WHEN wish_message IS NOT NULL AND wish_message != '' THEN 1 ELSE 0 END) AS wishes_count FROM guests"
        ).first();

        return Response.json(
          {
            success: true,
            message:
              "សូមអរគុណ! ការបញ្ជាក់ និងពាក្យជូនពររបស់លោកអ្នកត្រូវបានរក្សាទុក។",
            guest: {
              id: guestId,
              name,
              rsvp_status: rsvpStatus,
              pax,
              wish_message: wishMessage,
              created_at_human: "Just now",
            },
            stats: {
              attending_pax: Number(counts?.attending_pax || 0),
              wishes_count: Number(counts?.wishes_count || 0),
            },
          },
          { status: statusCode }
        );
      }

      if (request.method !== "GET" && request.method !== "HEAD") {
        return new Response("Method Not Allowed", { status: 405 });
      }

      // 5. Exact pre-rendered page or static asset lookup in D1 edge_assets
      const exactAsset = await env.DB.prepare(
        "SELECT path, content_type, is_gzip, body_b64 FROM edge_assets WHERE path = ? LIMIT 1"
      )
        .bind(pathname)
        .first();

      if (exactAsset) {
        const isStatic =
          pathname.startsWith("/build/") || pathname.startsWith("/images/");
        return await decodeAssetResponse(
          exactAsset,
          isStatic ? "public, max-age=31536000, immutable" : "public, max-age=300"
        );
      }

      // 6. Generator alias for event (/visal-weds-bopha/generate)
      if (/^\/[^/]+\/generate$/.test(pathname)) {
        const genAsset = await env.DB.prepare(
          "SELECT path, content_type, is_gzip, body_b64 FROM edge_assets WHERE path = '/generate' LIMIT 1"
        ).first();
        if (genAsset) {
          return await decodeAssetResponse(genAsset, "public, max-age=300");
        }
      }

      // 7. Sample event base URL (/visal-weds-bopha?guest=...)
      if (pathname === "/visal-weds-bopha") {
        const qGuest = url.searchParams.get("guest") || "";
        return await renderInvitationPage(
          env,
          qGuest ? decodeGuestSegment(qGuest) : "",
          request.url
        );
      }

      // 8. Event-scoped path guest URL (/visal-weds-bopha/{guest})
      const eventGuestMatch = pathname.match(/^\/visal-weds-bopha\/(.+)$/);
      if (eventGuestMatch) {
        return await renderInvitationPage(
          env,
          decodeGuestSegment(eventGuestMatch[1]),
          request.url
        );
      }

      // 9. Root personalized guest URL (/{guest}, e.g. /លោកបងធ្មេញស្អាត_Yen_Vannon)
      const segments = pathname.slice(1).split("/");
      if (segments.length === 1 && segments[0] !== "") {
        const firstSeg = segments[0];
        if (RESERVED_PATHS.has(firstSeg.toLowerCase())) {
          if (firstSeg === "login" || firstSeg.startsWith("admin")) {
            return new Response(
              "Admin dashboard runs on the full Laravel + MySQL server (see README.md for Docker / local setup).",
              { status: 200, headers: { "Content-Type": "text/plain; charset=utf-8" } }
            );
          }
          return new Response("Not Found", { status: 404 });
        }
        return await renderInvitationPage(
          env,
          decodeGuestSegment(firstSeg),
          request.url
        );
      }

      return new Response("Not Found", { status: 404 });
    } catch (err) {
      console.error(
        JSON.stringify({
          level: "error",
          message: err instanceof Error ? err.message : String(err),
          pathname,
        })
      );
      return new Response("Internal Server Error", { status: 500 });
    }
  },
};
