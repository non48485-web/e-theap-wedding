@extends('layouts.admin')

@section('title', 'Guests & RSVPs • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs text-slate-500 hover:text-slate-900">← Back to Dashboard</a>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">
                {{ $event->groom_name }} &amp; {{ $event->bride_name }} — Guests &amp; RSVPs
            </h1>
            <p class="text-xs text-slate-500 font-mono mt-0.5">{{ $event->publicUrl() }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('invitations.event.generate', $event->slug) }}" target="_blank"
               class="px-4 py-2 rounded-xl border border-amber-200 bg-amber-50 text-xs font-semibold text-amber-900 hover:bg-amber-100">
                🔗 Link Generator
            </a>
            <a href="{{ $event->publicUrl() }}" target="_blank"
               class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Open Invitation ↗
            </a>
            <a href="{{ route('admin.events.edit', $event) }}"
               class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-700">
                Edit Event
            </a>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-[11px] font-medium text-slate-500">Total Guests</p>
            <p class="text-2xl font-bold text-slate-900 mt-0.5">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200 p-4">
            <p class="text-[11px] font-medium text-emerald-700">Attending</p>
            <p class="text-2xl font-bold text-emerald-700 mt-0.5">{{ $stats['attending'] }} <span class="text-xs font-normal">({{ $stats['attending_pax'] }} pax)</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-rose-200 p-4">
            <p class="text-[11px] font-medium text-rose-700">Declined</p>
            <p class="text-2xl font-bold text-rose-700 mt-0.5">{{ $stats['declined'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-[11px] font-medium text-slate-500">Pending</p>
            <p class="text-2xl font-bold text-slate-700 mt-0.5">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-amber-200 p-4">
            <p class="text-[11px] font-medium text-amber-700">Wishes</p>
            <p class="text-2xl font-bold text-amber-700 mt-0.5">{{ $stats['wishes'] }}</p>
        </div>
    </div>

    <!-- Add Single Guest & Bulk Import -->
    <div class="grid lg:grid-cols-2 gap-6">
        <form method="POST" action="{{ route('admin.events.guests.store', $event) }}"
              class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 shadow-sm">
            @csrf
            <h2 class="font-bold text-sm text-slate-900">Quick Add Guest</h2>
            <div class="grid sm:grid-cols-3 gap-3">
                <input type="text" name="name" required placeholder="Guest full name (e.g. លោក សុខា)"
                       class="sm:col-span-2 rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                <input type="text" name="phone" placeholder="Phone (optional)"
                       class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
            </div>
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 text-xs text-slate-600">
                    <span>Expected Pax:</span>
                    <input type="number" name="pax" value="1" min="1" max="20"
                           class="w-16 rounded-lg border border-slate-300 px-2 py-1 text-xs">
                </div>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-700 text-white text-xs font-semibold">
                    + Add Guest
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.events.guests.import', $event) }}"
              class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 shadow-sm">
            @csrf
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-sm text-slate-900">Bulk Import Guest Names</h2>
                <span class="text-[11px] text-slate-400">One per line (Name or Name, Phone)</span>
            </div>
            <textarea name="guest_lines" rows="3" required
                      placeholder="លោក សុខ សំណាង&#10;លោកស្រី កែវ ចន្ទ្រា, 012 333 444&#10;Mr. David Kim, 015 888 999"
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs"></textarea>
            <div class="flex justify-end">
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#6B0F1A] hover:bg-[#520A13] text-amber-100 text-xs font-semibold">
                    Import Guest List
                </button>
            </div>
        </form>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1.5 text-xs font-semibold">
                @foreach (['all' => 'All', 'attending' => 'Attending', 'pending' => 'Pending', 'declined' => 'Declined', 'wishes' => 'With Wishes'] as $key => $label)
                    <a href="{{ route('admin.events.guests.index', ['event' => $event, 'filter' => $key, 'q' => $search]) }}"
                       class="px-3 py-1.5 rounded-lg transition {{ $filter === $key ? 'bg-[#6B0F1A] text-amber-100' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.events.guests.index', $event) }}" class="flex items-center gap-2">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <input type="text" name="q" value="{{ $search }}" placeholder="Search guest or wish..."
                       class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs w-52">
                <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700">
                    Search
                </button>
            </form>
        </div>

        @if ($guests->isEmpty())
            <div class="p-10 text-center text-sm text-slate-500">
                No guests match this filter yet.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3">Guest</th>
                            <th class="px-5 py-3">RSVP</th>
                            <th class="px-5 py-3">Pax</th>
                            <th class="px-5 py-3">Wish Message</th>
                            <th class="px-5 py-3 text-right">Personalized Link</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach ($guests as $guest)
                            @php
                                $personalLink = $guest->invitationUrl();
                            @endphp
                            <tr x-data="{ copied: false }" class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-slate-900">{{ $guest->name }}</div>
                                    @if ($guest->phone)
                                        <div class="text-xs text-slate-500">{{ $guest->phone }}</div>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    @if ($guest->rsvp_status === 'attending')
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Attending</span>
                                    @elseif ($guest->rsvp_status === 'declined')
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Declined</span>
                                    @else
                                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">Pending</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-xs font-semibold text-slate-700">
                                    {{ $guest->pax }}
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600 max-w-xs">
                                    {{ $guest->wish_message ?: '—' }}
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button"
                                                @click="navigator.clipboard.writeText(@js($personalLink)); copied = true; setTimeout(() => copied = false, 2000)"
                                                class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 hover:bg-amber-100 text-xs font-semibold text-amber-900 transition">
                                            <span x-show="!copied">📋 Copy Link</span>
                                            <span x-show="copied" x-cloak class="text-emerald-700">✓ Copied!</span>
                                        </button>
                                        <a href="{{ $personalLink }}" target="_blank"
                                           class="px-2.5 py-1.5 rounded-lg border border-slate-200 text-xs font-medium text-slate-700 hover:bg-slate-100">
                                            Open ↗
                                        </a>
                                        <form method="POST" action="{{ route('admin.events.guests.destroy', [$event, $guest]) }}"
                                              onsubmit="return confirm('Remove this guest?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1.5 text-xs text-rose-600 hover:text-rose-800">✕</button>
                                        </form>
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
