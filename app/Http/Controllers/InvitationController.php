<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Template;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View as ViewFacade;
use Illuminate\View\View;

class InvitationController extends Controller
{
    /**
     * Display a public digital invitation by slug (?guest=...) or root guest path (/{guest}).
     */
    public function show(Request $request, string $slug): View
    {
        $event = Event::with('template')
            ->where('slug', $slug)
            ->first();

        if ($event) {
            if (! $event->is_published && Auth::id() !== $event->user_id) {
                abort(404);
            }

            $rawQueryGuest = (string) $request->query('guest', '');

            return $this->renderEventView(
                event: $event,
                bladeView: $event->template?->blade_view ?? 'invitations.templates.royal-khmer',
                guestName: $rawQueryGuest !== '' ? Event::decodeGuestSegment($rawQueryGuest) : '',
                isTemplatePreview: false
            );
        }

        // Fallback: treat root /{slug} as a personalized guest name for the primary published event,
        // matching https://vl-the-wedding-22.vercel.app/លោកបងធ្មេញស្អាត_Yen_Vannon
        $primaryEvent = Event::with('template')
            ->where('is_published', true)
            ->orderBy('id')
            ->first();

        abort_if(! $primaryEvent, 404);

        return $this->renderEventView(
            event: $primaryEvent,
            bladeView: $primaryEvent->template?->blade_view ?? 'invitations.templates.royal-khmer',
            guestName: Event::decodeGuestSegment($slug),
            isTemplatePreview: false
        );
    }

    /**
     * Display a specific event's digital invitation with a path-based guest name (/{slug}/{guest}).
     */
    public function showWithGuest(string $slug, string $guest): View
    {
        $event = Event::with('template')
            ->where('slug', $slug)
            ->firstOrFail();

        if (! $event->is_published && Auth::id() !== $event->user_id) {
            abort(404);
        }

        return $this->renderEventView(
            event: $event,
            bladeView: $event->template?->blade_view ?? 'invitations.templates.royal-khmer',
            guestName: Event::decodeGuestSegment($guest),
            isTemplatePreview: false
        );
    }

    /**
     * Render the public Guest Link Generator (/generate or /{slug}/generate).
     */
    public function linkGenerator(?string $slug = null): View
    {
        $event = $slug
            ? Event::with('template')->where('slug', $slug)->firstOrFail()
            : Event::with('template')->where('is_published', true)->orderBy('id')->firstOrFail();

        if (! $event->is_published && Auth::id() !== $event->user_id) {
            abort(404);
        }

        return view('invitations.generate', [
            'event' => $event,
        ]);
    }

    /**
     * Preview a specific template using the featured sample event.
     */
    public function previewTemplate(Request $request, Template $template): View
    {
        $event = Event::with('template')
            ->where('is_published', true)
            ->latest('id')
            ->first();

        if (! $event) {
            $event = new Event([
                'slug' => 'sample-preview',
                'title_km' => 'សិរីសួស្តីពិធីមង្គលអាពាហ៍ពិពាហ៍',
                'title_en' => 'The Wedding Celebration of Visal & Bopha',
                'event_date' => now()->addMonths(2),
                'groom_name' => 'សុខ វិសាល',
                'bride_name' => 'លី បុប្ផា',
                'location_name' => 'ភ្នំពេញ (Phnom Penh)',
                'map_url' => 'https://maps.google.com/?q=Phnom+Penh',
                'music_url' => '/audio/khmer-wedding-melody.wav',
                'khqr_image' => '/images/sample/sample-khqr.svg',
                'gallery_json' => [
                    '/images/sample/gallery-1.svg',
                    '/images/sample/gallery-2.svg',
                ],
                'is_published' => true,
            ]);
        }

        $event->setRelation('template', $template);

        $defaultGuest = app()->getLocale() === 'km'
            ? 'ឯកឧត្តម និងលោកជំទាវ'
            : 'Distinguished Guest';

        return $this->renderEventView(
            event: $event,
            bladeView: $template->blade_view,
            guestName: trim((string) $request->query('guest', $defaultGuest)),
            isTemplatePreview: true
        );
    }

    /**
     * Handle AJAX RSVP & Guestbook wish submissions.
     */
    public function submitRsvp(Request $request, string $slug): JsonResponse
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        if (! $event->is_published && Auth::id() !== $event->user_id) {
            abort(404);
        }

        $validated = $request->validate([
            'guest_id' => ['nullable', 'integer'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'rsvp_status' => ['required', 'in:attending,declined'],
            'pax' => ['nullable', 'integer', 'min:0', 'max:20'],
            'wish_message' => ['nullable', 'string', 'max:1000'],
        ]);

        $name = trim($validated['name']);
        $status = $validated['rsvp_status'];
        $pax = $status === 'declined'
            ? 0
            : max(1, (int) ($validated['pax'] ?? 1));
        $wishMessage = isset($validated['wish_message']) && trim($validated['wish_message']) !== ''
            ? trim($validated['wish_message'])
            : null;

        $guest = null;

        if (! empty($validated['guest_id'])) {
            $guest = Guest::where('event_id', $event->id)
                ->where('id', $validated['guest_id'])
                ->first();
        }

        if (! $guest) {
            $guest = Guest::where('event_id', $event->id)
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->where('rsvp_status', 'pending')
                ->first();
        }

        $wasCreated = false;
        if ($guest) {
            $guest->update([
                'name' => $name,
                'phone' => $validated['phone'] ?? $guest->phone,
                'rsvp_status' => $status,
                'pax' => $pax,
                'wish_message' => $wishMessage ?? $guest->wish_message,
            ]);
        } else {
            $guest = Guest::create([
                'event_id' => $event->id,
                'name' => $name,
                'phone' => $validated['phone'] ?? null,
                'rsvp_status' => $status,
                'pax' => $pax,
                'wish_message' => $wishMessage,
            ]);
            $wasCreated = true;
        }

        $attendingCount = (int) Guest::where('event_id', $event->id)
            ->where('rsvp_status', 'attending')
            ->sum('pax');

        $wishesCount = Guest::where('event_id', $event->id)
            ->whereNotNull('wish_message')
            ->where('wish_message', '!=', '')
            ->count();

        return response()->json([
            'success' => true,
            'message' => app()->getLocale() === 'km'
                ? 'សូមអរគុណ! ការបញ្ជាក់ និងពាក្យជូនពររបស់លោកអ្នកត្រូវបានរក្សាទុក។'
                : 'Thank you! Your RSVP and wedding wish have been saved.',
            'guest' => [
                'id' => $guest->id,
                'name' => $guest->name,
                'rsvp_status' => $guest->rsvp_status,
                'pax' => $guest->pax,
                'wish_message' => $guest->wish_message,
                'created_at_human' => $guest->updated_at?->diffForHumans() ?? 'Just now',
            ],
            'stats' => [
                'attending_pax' => $attendingCount,
                'wishes_count' => $wishesCount,
            ],
        ], $wasCreated ? 201 : 200);
    }

    /**
     * Prepare shared data and render the requested template view.
     */
    private function renderEventView(
        Event $event,
        string $bladeView,
        string $guestName,
        bool $isTemplatePreview
    ): View {
        $viewName = ViewFacade::exists($bladeView)
            ? $bladeView
            : 'invitations.templates.royal-khmer';

        $matchedGuest = null;
        $wishes = collect();
        $attendingPax = 0;

        if ($event->exists) {
            if ($guestName !== '') {
                $matchedGuest = Guest::where('event_id', $event->id)
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($guestName)])
                    ->first();
            }

            $wishes = Guest::where('event_id', $event->id)
                ->whereNotNull('wish_message')
                ->where('wish_message', '!=', '')
                ->latest('updated_at')
                ->get();

            $attendingPax = (int) Guest::where('event_id', $event->id)
                ->where('rsvp_status', 'attending')
                ->sum('pax');
        }

        return view($viewName, [
            'event' => $event,
            'guestName' => $guestName,
            'matchedGuest' => $matchedGuest,
            'wishes' => $wishes,
            'attendingPax' => $attendingPax,
            'isTemplatePreview' => $isTemplatePreview,
        ]);
    }
}
