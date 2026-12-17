<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GuestController extends Controller
{
    /**
     * Display guest list, personalized link copier, RSVPs, and wishes for an event.
     */
    public function index(Request $request, Event $event): View
    {
        abort_unless($event->user_id === Auth::id(), 403);

        $filter = (string) $request->query('filter', 'all');
        $search = trim((string) $request->query('q', ''));

        $guestsQuery = $event->guests()->latest('id');

        if (in_array($filter, ['attending', 'declined', 'pending'], true)) {
            $guestsQuery->where('rsvp_status', $filter);
        } elseif ($filter === 'wishes') {
            $guestsQuery->whereNotNull('wish_message')->where('wish_message', '!=', '');
        }

        if ($search !== '') {
            $guestsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('wish_message', 'like', "%{$search}%");
            });
        }

        $guests = $guestsQuery->get();

        $allGuests = $event->guests()->get();
        $stats = [
            'total' => $allGuests->count(),
            'attending' => $allGuests->where('rsvp_status', 'attending')->count(),
            'attending_pax' => (int) $allGuests->where('rsvp_status', 'attending')->sum('pax'),
            'declined' => $allGuests->where('rsvp_status', 'declined')->count(),
            'pending' => $allGuests->where('rsvp_status', 'pending')->count(),
            'wishes' => $allGuests->filter(fn (Guest $g) => filled($g->wish_message))->count(),
        ];

        return view('admin.events.guests', [
            'event' => $event,
            'guests' => $guests,
            'stats' => $stats,
            'filter' => $filter,
            'search' => $search,
        ]);
    }

    /**
     * Add a single guest to the event.
     */
    public function store(Request $request, Event $event): RedirectResponse
    {
        abort_unless($event->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'pax' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        Guest::create([
            'event_id' => $event->id,
            'name' => trim($validated['name']),
            'phone' => isset($validated['phone']) ? trim($validated['phone']) : null,
            'rsvp_status' => 'pending',
            'pax' => (int) ($validated['pax'] ?? 1),
        ]);

        return redirect()
            ->route('admin.events.guests.index', $event)
            ->with('status', __('Guest added successfully.'));
    }

    /**
     * Bulk import guest names (supports "Name" or "Name, Phone" per line).
     */
    public function import(Request $request, Event $event): RedirectResponse
    {
        abort_unless($event->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'guest_lines' => ['required', 'string', 'max:20000'],
        ]);

        $lines = preg_split('/\r\n|\r|\n/', $validated['guest_lines']) ?: [];
        $existingNames = $event->guests()
            ->pluck('name')
            ->map(fn (string $name) => mb_strtolower(trim($name)))
            ->all();

        $importedCount = 0;

        foreach ($lines as $rawLine) {
            $line = trim($rawLine);
            if ($line === '') {
                continue;
            }

            $parts = preg_split('/\s*[,|]\s*/', $line, 2);
            $name = trim((string) ($parts[0] ?? ''));
            $phone = isset($parts[1]) && trim($parts[1]) !== '' ? trim($parts[1]) : null;

            if ($name === '') {
                continue;
            }

            $normalized = mb_strtolower($name);
            if (in_array($normalized, $existingNames, true)) {
                continue;
            }

            Guest::create([
                'event_id' => $event->id,
                'name' => $name,
                'phone' => $phone,
                'rsvp_status' => 'pending',
                'pax' => 1,
            ]);

            $existingNames[] = $normalized;
            $importedCount++;
        }

        return redirect()
            ->route('admin.events.guests.index', $event)
            ->with('status', "Imported {$importedCount} guest(s) successfully.");
    }

    /**
     * Remove a guest record.
     */
    public function destroy(Event $event, Guest $guest): RedirectResponse
    {
        abort_unless($event->user_id === Auth::id() && $guest->event_id === $event->id, 403);

        $guest->delete();

        return redirect()
            ->route('admin.events.guests.index', $event)
            ->with('status', __('Guest removed.'));
    }
}
