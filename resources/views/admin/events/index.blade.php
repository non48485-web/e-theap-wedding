@extends('layouts.admin')

@section('title', 'Events • E-Theap Admin')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">{{ __('admin.events') }}</h1>
        <a href="{{ route('admin.events.create') }}"
           class="px-4 py-2.5 rounded-xl bg-[#6B0F1A] hover:bg-[#520A13] text-amber-100 text-sm font-semibold">
            + {{ __('admin.new_event') }}
        </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($events as $event)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between gap-4 shadow-sm">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-amber-800 bg-amber-50 border border-amber-200 px-2.5 py-0.5 rounded-full">
                            {{ $event->template?->name }}
                        </span>
                        <span class="text-xs {{ $event->is_published ? 'text-emerald-700' : 'text-slate-400' }}">
                            {{ $event->is_published ? '● Published' : '○ Draft' }}
                        </span>
                    </div>
                    <h2 class="font-bold text-lg text-slate-900 mt-3">{{ $event->groom_name }} &amp; {{ $event->bride_name }}</h2>
                    <p class="text-xs text-slate-500 mt-1">{{ $event->title_en }}</p>
                    <p class="text-xs text-slate-600 mt-2">{{ $event->event_date->format('d M Y, h:i A') }}</p>
                    <p class="text-xs font-mono text-amber-700 mt-1">/{{ $event->slug }}</p>
                </div>

                <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-2">
                    <a href="{{ route('admin.events.edit', $event) }}" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-semibold">Edit</a>
                    <a href="{{ route('admin.events.guests.index', $event) }}" class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold">
                        Guests ({{ $event->guests_count }})
                    </a>
                    <a href="{{ $event->publicUrl() }}" target="_blank" class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 text-xs font-medium">Preview ↗</a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                No events found. Create one to get started!
            </div>
        @endforelse
    </div>
</div>
@endsection
