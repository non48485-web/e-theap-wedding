@extends('layouts.admin')

@section('title', 'Dashboard • E-Theap Admin')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ __('admin.dashboard') }}</h1>
            <p class="text-sm text-slate-500 mt-1">Manage digital invitations, KHQR &amp; gallery assets, guest lists, and RSVPs.</p>
        </div>
        <a href="{{ route('admin.events.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#6B0F1A] hover:bg-[#520A13] text-amber-100 text-sm font-semibold shadow-sm transition">
            <span>+ {{ __('admin.new_event') }}</span>
        </a>
    </div>

    <!-- Metric Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Total Events</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['total_events'] }}</p>
            <p class="text-xs text-emerald-700 mt-1">{{ $stats['published_events'] }} published</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Invited Guests</p>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['total_guests'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Across all events</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Confirmed Pax</p>
            <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $stats['attending_pax'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Attending seats</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs font-medium text-slate-500">Wedding Wishes</p>
            <p class="text-3xl font-bold text-amber-700 mt-1">{{ $stats['wishes_count'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Guestbook messages</p>
        </div>
    </div>

    <!-- Events Table -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-bold text-slate-900">{{ __('admin.events') }}</h2>
        </div>

        @if ($events->isEmpty())
            <div class="p-10 text-center space-y-3">
                <p class="text-slate-500 text-sm">You have not created any e-invitations yet.</p>
                <a href="{{ route('admin.events.create') }}" class="inline-block px-4 py-2 rounded-xl bg-amber-600 text-white text-xs font-semibold">
                    Create Your First Event
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3">Event</th>
                            <th class="px-6 py-3">Template</th>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Guests / Wishes</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($events as $event)
                            <tr x-data="{ copied: false }" class="hover:bg-slate-50/70">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $event->groom_name }} &amp; {{ $event->bride_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $event->title_en }}</div>
                                    <div class="text-[11px] font-mono text-amber-700 mt-0.5">/{{ $event->slug }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-600 text-xs">
                                    {{ $event->template?->name ?? 'Royal Khmer Gold' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600 text-xs whitespace-nowrap">
                                    {{ $event->event_date->format('d M Y, h:i A') }}
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <span class="font-semibold text-slate-800">{{ $event->guests_count }}</span> guests
                                    <span class="text-emerald-700 ml-1">({{ $event->attending_count }} attending)</span>
                                    <div class="text-amber-700 mt-0.5">{{ $event->wishes_count }} wishes</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($event->is_published)
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Published</span>
                                    @else
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">Draft</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                                @click="navigator.clipboard.writeText('{{ $event->publicUrl() }}'); copied = true; setTimeout(() => copied = false, 1800)"
                                                class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-100">
                                            <span x-show="!copied">Copy Link</span>
                                            <span x-show="copied" x-cloak class="text-emerald-700 font-semibold">Copied!</span>
                                        </button>
                                        <a href="{{ $event->publicUrl() }}" target="_blank"
                                           class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-100">
                                            Preview ↗
                                        </a>
                                        <a href="{{ route('admin.events.guests.index', $event) }}"
                                           class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-900 hover:bg-amber-100">
                                            Guests &amp; RSVPs
                                        </a>
                                        <a href="{{ route('admin.events.edit', $event) }}"
                                           class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-700">
                                            Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
