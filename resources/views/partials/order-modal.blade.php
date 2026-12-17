@php
    $isKm = app()->getLocale() === 'km';
@endphp

<div x-show="orderModal" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
     @keydown.escape.window="orderModal = false">
    <div @click.away="orderModal = false"
         class="w-full max-w-md rounded-3xl bg-white p-6 sm:p-8 shadow-2xl border border-amber-200 space-y-5">
        <div class="flex items-start justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-amber-700">
                    {{ $isKm ? 'កម្ម៉ង់ធៀបការឌីជីថល' : 'Order E-Invitation' }}
                </span>
                <h3 class="text-xl font-bold text-[#5E111B] mt-1" x-text="selectedPlan"></h3>
            </div>
            <button type="button" @click="orderModal = false" class="text-stone-400 hover:text-stone-700 text-2xl leading-none">×</button>
        </div>

        <p class="text-sm text-stone-600 leading-relaxed">
            {{ $isKm
                ? 'លោកអ្នកអាចចាប់ផ្តើមបង្កើតធៀបការភ្លាមៗនៅក្នុងផ្ទាំងគ្រប់គ្រង ឬទាក់ទងក្រុមការងាររបស់យើងតាម Telegram ដើម្បីរៀបចំជូន។'
                : 'Create and customize your digital invitation immediately in our Admin Studio, or message our team on Telegram for full concierge setup.' }}
        </p>

        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 text-xs text-amber-950 space-y-1">
            <p class="font-bold">Telegram / Hotline: +855 12 345 678</p>
            <p>Demo Admin Login: <span class="font-mono">admin@etheap.test</span> / <span class="font-mono">password</span></p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ auth()->check() ? route('admin.events.create') : route('login') }}"
               class="flex-1 text-center py-3 px-4 rounded-xl bg-[#6B0F1A] text-amber-100 font-semibold text-sm hover:bg-[#520A13] transition">
                {{ $isKm ? 'បើកផ្ទាំងគ្រប់គ្រង' : 'Open Admin Studio' }}
            </a>
            <button type="button" @click="orderModal = false"
                    class="py-3 px-4 rounded-xl border border-stone-200 text-stone-700 text-sm font-semibold hover:bg-stone-100 transition">
                {{ $isKm ? 'បិទ' : 'Close' }}
            </button>
        </div>
    </div>
</div>
