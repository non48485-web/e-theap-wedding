@php
    $isKm = app()->getLocale() === 'km';
@endphp

<footer class="bg-[#2B060B] text-amber-100/80 border-t border-amber-400/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <div class="space-y-3">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl khmer-gold-gradient flex items-center justify-center text-white font-moul text-sm">ធ</span>
                <span class="font-bold text-lg text-amber-200">E-Theap</span>
            </div>
            <p class="text-xs leading-relaxed text-amber-100/70">
                {{ $isKm
                    ? 'វេទិកាធៀបការឌីជីថលឈានមុខគេនៅកម្ពុជា សម្រាប់ពិធីមង្គលការ ភ្ជាប់ពាក្យ ខួបកំណើត និងពិធីបុណ្យផ្សេងៗ។'
                    : 'Transform your special occasions into unforgettable experiences with stunning Khmer & English digital invitations.' }}
            </p>
        </div>

        <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-amber-300 mb-3">
                {{ $isKm ? 'ប្រភេទធៀបអញ្ជើញ' : 'Invitation Types' }}
            </h4>
            <ul class="space-y-2 text-xs">
                <li><a href="{{ route('templates.index', ['category' => 'wedding']) }}" class="hover:text-white transition">{{ __('cat.wedding') }}</a></li>
                <li><a href="{{ route('templates.index', ['category' => 'engagement']) }}" class="hover:text-white transition">{{ __('cat.engagement') }}</a></li>
                <li><a href="{{ route('templates.index', ['category' => 'birthday']) }}" class="hover:text-white transition">{{ __('cat.birthday') }}</a></li>
                <li><a href="{{ route('templates.index', ['category' => 'ceremony']) }}" class="hover:text-white transition">{{ __('cat.ceremony') }}</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-amber-300 mb-3">
                {{ $isKm ? 'តំណភ្ជាប់រហ័ស' : 'Quick Links' }}
            </h4>
            <ul class="space-y-2 text-xs">
                <li><a href="{{ route('home') }}" class="hover:text-white transition">{{ __('nav.home') }}</a></li>
                <li><a href="{{ route('templates.index') }}" class="hover:text-white transition">{{ __('nav.templates') }} (12)</a></li>
                <li><a href="{{ route('pricing') }}" class="hover:text-white transition">{{ __('nav.pricing') }}</a></li>
                <li><a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="hover:text-white transition">{{ __('nav.admin') }}</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-xs font-bold uppercase tracking-wider text-amber-300 mb-3">
                {{ $isKm ? 'ទំនាក់ទំនង' : 'Contact Us' }}
            </h4>
            <ul class="space-y-2 text-xs text-amber-100/75">
                <li>Phnom Penh, Cambodia</li>
                <li>Telegram / Tel: +855 12 345 678</li>
                <li>Email: hello@etheap.test</li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10 py-5 px-4 text-center text-[11px] text-amber-100/60">
        {{ __('footer.rights') }} © {{ date('Y') }}
    </div>
</footer>
