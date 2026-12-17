@extends('layouts.app')

@section('title', 'Guest Link Generator • ' . $event->groom_name . ' & ' . $event->bride_name)

@section('content')
@php
    $isKm = app()->getLocale() === 'km';
    $baseRoot = url('/');
    $baseEvent = url('/' . $event->slug);
@endphp

<div x-data="{
        guestName: 'លោកបងធ្មេញស្អាត Yen Vannon',
        copiedKey: '',
        formatSegment(name) {
            return (name || '').trim().replace(/\s+/g, '_');
        },
        get rootLink() {
            const seg = this.formatSegment(this.guestName);
            const origin = typeof window !== 'undefined' ? window.location.origin : @js($baseRoot);
            return seg ? origin + '/' + encodeURIComponent(seg) : origin + '/' + @js($event->slug);
        },
        get eventLink() {
            const seg = this.formatSegment(this.guestName);
            const origin = typeof window !== 'undefined' ? window.location.origin : @js($baseRoot);
            const base = origin + '/' + @js($event->slug);
            return seg ? base + '/' + encodeURIComponent(seg) : base;
        },
        copy(key, text) {
            navigator.clipboard.writeText(text);
            this.copiedKey = key;
            setTimeout(() => { this.copiedKey = ''; }, 2000);
        }
    }"
     class="min-h-screen flex flex-col bg-[#FCF9F4] text-stone-900">

    <header class="bg-white border-b border-amber-200/70">
        <div class="max-w-3xl mx-auto px-4 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl khmer-gold-gradient flex items-center justify-center text-white font-moul text-sm">ធ</span>
                <span class="font-bold text-[#5E111B]">E-Theap</span>
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('locale.switch', $isKm ? 'en' : 'km') }}"
                   class="px-3 py-1.5 rounded-full border border-stone-200 text-xs font-bold text-stone-700 hover:bg-stone-100">
                    {{ $isKm ? 'EN' : 'KM' }}
                </a>
                <a href="{{ $event->publicUrl() }}" class="px-3.5 py-1.5 rounded-full bg-[#6B0F1A] text-amber-100 text-xs font-semibold">
                    {{ $isKm ? 'បើកធៀប' : 'Open Card' }}
                </a>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-xl bg-white rounded-3xl shadow-xl border border-amber-200/80 p-6 sm:p-8 space-y-6">
            <div class="text-center space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-amber-700">
                    {{ $event->groom_name }} &amp; {{ $event->bride_name }}
                </p>
                <h1 class="{{ $isKm ? 'font-moul text-xl sm:text-2xl leading-[1.75]' : 'font-display text-2xl sm:text-3xl font-bold' }} text-[#5E111B]">
                    {{ $isKm ? '🔗 កម្មវិធីបង្កើតតំណភ្ញៀវ' : '🔗 Guest Link Generator' }}
                </h1>
                <p class="text-xs sm:text-sm text-stone-500">
                    {{ $isKm
                        ? 'សូមបញ្ចូលឈ្មោះភ្ញៀវរបស់អ្នក (អាចប្រើអក្សរខ្មែរ ឬអង់គ្លេស) ដើម្បីបង្កើតតំណផ្ទាល់ខ្លួន'
                        : 'Enter any Khmer or English guest name to generate a personalized invitation link' }}
                </p>
            </div>

            <div>
                <label for="guest_name_input" class="block text-xs font-semibold text-stone-700 mb-1.5">
                    {{ $isKm ? 'ឈ្មោះភ្ញៀវកិត្តិយស' : 'Guest Name' }}
                </label>
                <input id="guest_name_input" type="text" x-model="guestName"
                       placeholder="ឧទាហរណ៍៖ លោកបងធ្មេញស្អាត Yen Vannon"
                       class="w-full rounded-2xl border border-amber-300 px-4 py-3 text-sm focus:border-[#6B0F1A] focus:ring-2 focus:ring-amber-200 outline-none">
            </div>

            <!-- Short Root Link (like vl-the-wedding-22.vercel.app/Name_Here) -->
            <div class="rounded-2xl bg-[#FDF8EE] border border-amber-200 p-4 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-[#6B0F1A]">
                        {{ $isKm ? 'តំណខ្លីផ្ទាល់ខ្លួន (Short Root Link)' : 'Short Personalized URL' }}
                    </span>
                    <button type="button" @click="copy('root', rootLink)"
                            class="px-3 py-1 rounded-lg bg-[#6B0F1A] text-amber-100 text-xs font-semibold hover:bg-[#520A13] transition">
                        <span x-show="copiedKey !== 'root'">{{ $isKm ? 'ចម្លងតំណ' : 'Copy Link' }}</span>
                        <span x-show="copiedKey === 'root'" x-cloak>✓ {{ $isKm ? 'បានចម្លង!' : 'Copied!' }}</span>
                    </button>
                </div>
                <p class="text-xs font-mono text-stone-700 break-all" x-text="rootLink"></p>
            </div>

            <!-- Event Scoped Link -->
            <div class="rounded-2xl bg-stone-50 border border-stone-200 p-4 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-stone-700">
                        {{ $isKm ? 'តំណតាមឈ្មោះកម្មវិធី' : 'Event-Scoped URL' }}
                    </span>
                    <button type="button" @click="copy('event', eventLink)"
                            class="px-3 py-1 rounded-lg border border-stone-300 bg-white text-stone-700 text-xs font-semibold hover:bg-stone-100 transition">
                        <span x-show="copiedKey !== 'event'">{{ $isKm ? 'ចម្លង' : 'Copy' }}</span>
                        <span x-show="copiedKey === 'event'" x-cloak class="text-emerald-700">✓ {{ $isKm ? 'បានចម្លង!' : 'Copied!' }}</span>
                    </button>
                </div>
                <p class="text-xs font-mono text-stone-600 break-all" x-text="eventLink"></p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <a :href="rootLink" target="_blank"
                   class="flex-1 text-center py-3 px-5 rounded-full khmer-gold-gradient text-[#4A0912] font-bold text-sm shadow hover:opacity-95 transition">
                    {{ $isKm ? 'បើកមើលធៀបភ្ញៀវនេះ ↗' : 'Open Invitation Preview ↗' }}
                </a>
                <a :href="'https://t.me/share/url?url=' + encodeURIComponent(rootLink)" target="_blank" rel="noopener noreferrer"
                   class="py-3 px-5 rounded-full border border-sky-300 bg-sky-50 text-sky-800 font-semibold text-sm text-center hover:bg-sky-100 transition">
                    Telegram Share
                </a>
            </div>
        </div>
    </main>
</div>
@endsection
