<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Guest;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the protected admin overview dashboard.
     */
    public function index(): View
    {
        $events = Event::with('template')
            ->withCount([
                'guests',
                'guests as attending_count' => fn ($q) => $q->where('rsvp_status', 'attending'),
                'guests as declined_count' => fn ($q) => $q->where('rsvp_status', 'declined'),
                'guests as wishes_count' => fn ($q) => $q->whereNotNull('wish_message')->where('wish_message', '!=', ''),
            ])
            ->where('user_id', Auth::id())
            ->latest('id')
            ->get();

        $eventIds = $events->pluck('id');

        $stats = [
            'total_events' => $events->count(),
            'published_events' => $events->where('is_published', true)->count(),
            'total_guests' => Guest::whereIn('event_id', $eventIds)->count(),
            'attending_pax' => (int) Guest::whereIn('event_id', $eventIds)
                ->where('rsvp_status', 'attending')
                ->sum('pax'),
            'wishes_count' => Guest::whereIn('event_id', $eventIds)
                ->whereNotNull('wish_message')
                ->where('wish_message', '!=', '')
                ->count(),
        ];

        return view('admin.dashboard', [
            'events' => $events,
            'stats' => $stats,
        ]);
    }
}
