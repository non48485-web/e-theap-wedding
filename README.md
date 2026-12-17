# E-Theap — Khmer & English Digital Wedding Invitation Platform

A bilingual (**Khmer & English**) digital wedding & event e-invitation platform built with **Laravel 11**, **MySQL**, **Tailwind CSS**, and **Alpine.js**, paired with a **Cloudflare Workers + D1** edge runtime for free global HTTPS hosting.

## Highlights

- **Personalized Path URLs (like `vl-the-wedding-22.vercel.app`)**:
  - Root short guest links: `/{guest}` (e.g. `/លោកបងធ្មេញស្អាត_Yen_Vannon`)
  - Event-scoped guest links: `/{slug}/{guest}` (e.g. `/visal-weds-bopha/លោកបងធ្មេញស្អាត_Yen_Vannon`)
  - Query string links: `/{slug}?guest=...`
- **Public Guest Link Generator (`/generate`)**: Generate & copy personalized Khmer/English guest links in one click or share directly to Telegram.
- **12 Handcrafted Bilingual Templates (`/templates`)**:
  - *Wedding*: Royal Khmer Gold, Modern Emerald Floral, Golden Angkor Heritage, Lotus Rose Blush, Sapphire Royal Palace, Ivory Minimalist Luxe, Ruby Mandarin Prestige, Lavender Pastel Garden
  - *Engagement*: Peacock Teal Engagement, Champagne Silk Engagement
  - *Birthday & Ceremony*: Starlight Gala Birthday, Saffron Blessing Ceremony
- **Responsive Pricing & Comparison Page (`/price`)**: 4 plans with USD/KHR toggle, feature comparison matrix, and FAQ accordion.
- **Interactive 480px Mobile-First Invitation Experience**:
  - Animated split-door cover screen displaying the guest's name
  - Floating Khmer pentatonic background music toggle & subtle floating golden butterflies
  - Live JS countdown timer, Save to Google Calendar button, ceremony schedule, alternating editorial gallery with lightbox, scannable venue map QR + Google Maps button, Bakong KHQR gift box, and live AJAX RSVP + Guestbook wishes wall.
- **Protected Admin Studio (`/admin`)**: Create/edit events, visual 12-template selector, upload KHQR & gallery photos, bulk import guest names, and copy personalized links.

## Local Development (Laravel 11 + MySQL)

```bash
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
php artisan serve
```

Default seeded admin credentials: `admin@etheap.test` / `password`.

## Docker Deployment

```bash
docker build -t e-theap-wedding .
docker run -p 8080:8080 -e APP_KEY=... -e DB_HOST=... e-theap-wedding
```

## Live Free Edge Hosting (Cloudflare Workers + D1)

- Worker entry: `cloudflare/worker.js`
- Configuration: `wrangler.jsonc`
- Supports D1-backed live RSVP & Guestbook persistence plus global edge caching.
