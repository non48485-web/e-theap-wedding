@php
    $isKm = app()->getLocale() === 'km';
    $navDemoUrl = isset($featuredEvent) && $featuredEvent
        ? $featuredEvent->publicUrl($isKm ? 'ឯកឧត្តម និងលោកជំទាវ' : 'Distinguished Guest')
        : route('templates.preview', 'royal-khmer');
    $navTemplateCount = $templateCount ?? \App\Models\Template::count();
@endphp

<header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-stone-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
            <span class="w-9 h-9 rounded-xl khmer-gold-gradient flex items-center justify-center text-white font-moul text-sm shadow-sm">ធ</span>
            <div class="leading-tight">
                <span class="font-bold text-lg tracking-tight text-[#5E111B]">E-Theap</span>
                <span class="hidden sm:block text-[10px] text-amber-700 font-medium tracking-wider uppercase">Digital Invitation</span>
            </div>
        </a>

        <!-- Desktop Navigation -->
        <nav aria-label="Main navigation" class="hidden lg:flex items-center gap-1 text-sm font-medium">
            <a href="{{ route('home') }}"
               class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'bg-amber-50 text-[#6B0F1A] font-semibold' : 'text-stone-700 hover:bg-stone-100' }}">
                {{ __('nav.home') }}
            </a>
            <a href="{{ route('templates.index') }}"
               class="px-3.5 py-2 rounded-lg transition inline-flex items-center gap-1.5 {{ request()->routeIs('templates.*') ? 'bg-amber-50 text-[#6B0F1A] font-semibold' : 'text-stone-700 hover:bg-stone-100' }}">
                <span>{{ __('nav.templates') }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-[#6B0F1A] text-amber-100">{{ $navTemplateCount }}</span>
            </a>
            <a href="{{ route('pricing') }}"
               class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('pricing') ? 'bg-amber-50 text-[#6B0F1A] font-semibold' : 'text-stone-700 hover:bg-stone-100' }}">
                {{ __('nav.pricing') }}
            </a>
            <a href="{{ route('invitations.generate') }}"
               class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('invitations.generate') ? 'bg-amber-50 text-[#6B0F1A] font-semibold' : 'text-stone-700 hover:bg-stone-100' }}">
                {{ $isKm ? 'បង្កើតតំណភ្ញៀវ' : 'Link Generator' }}
            </a>
            <a href="{{ $navDemoUrl }}"
               class="px-3.5 py-2 rounded-lg text-stone-700 hover:bg-stone-100 transition">
                {{ __('nav.demo') }}
            </a>
        </nav>

        <!-- Right Controls + Mobile Menu Button -->
        <div class="flex items-center gap-2 sm:gap-2.5">
            <div class="inline-flex rounded-full border border-stone-200 bg-stone-100 p-0.5 text-xs font-semibold">
                <a href="{{ route('locale.switch', 'km') }}"
                   class="px-2.5 py-1 rounded-full transition {{ $isKm ? 'bg-[#6B0F1A] text-amber-100 shadow-sm' : 'text-stone-600 hover:text-stone-900' }}">KM</a>
                <a href="{{ route('locale.switch', 'en') }}"
                   class="px-2.5 py-1 rounded-full transition {{ !$isKm ? 'bg-[#6B0F1A] text-amber-100 shadow-sm' : 'text-stone-600 hover:text-stone-900' }}">EN</a>
            </div>

            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
               class="hidden sm:inline-flex px-3.5 py-2 rounded-full text-xs font-semibold border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 transition">
                {{ __('nav.admin') }}
            </a>

            <button type="button"
                    @click="selectedPlan = 'Professional Plan ($29)'; orderModal = true"
                    class="hidden sm:inline-flex px-4 py-2 rounded-full text-xs sm:text-sm font-semibold text-white khmer-gold-gradient shadow hover:opacity-95 transition">
                {{ __('nav.order_now') }}
            </button>

            <button type="button"
                    @click="mobileOpen = !mobileOpen"
                    aria-label="Toggle Menu"
                    class="lg:hidden w-9 h-9 rounded-xl border border-stone-200 bg-white flex items-center justify-center text-stone-700 hover:bg-stone-100">
                <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Slide-Down Drawer -->
    <div x-show="mobileOpen" x-cloak x-transition
         class="lg:hidden border-t border-stone-200 bg-white px-4 py-4 space-y-2 shadow-lg">
        <a href="{{ route('home') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('home') ? 'bg-amber-50 text-[#6B0F1A] font-semibold' : 'text-stone-700' }}">
            {{ __('nav.home') }}
        </a>
        <a href="{{ route('templates.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('templates.*') ? 'bg-amber-50 text-[#6B0F1A] font-semibold' : 'text-stone-700' }}">
            <span>{{ __('nav.templates') }}</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-[#6B0F1A] text-amber-100">{{ $navTemplateCount }}</span>
        </a>
        <a href="{{ route('pricing') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('pricing') ? 'bg-amber-50 text-[#6B0F1A] font-semibold' : 'text-stone-700' }}">
            {{ __('nav.pricing') }}
        </a>
        <a href="{{ route('invitations.generate') }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium text-stone-700">
            {{ $isKm ? 'បង្កើតតំណភ្ញៀវ' : 'Link Generator' }}
        </a>
        <a href="{{ $navDemoUrl }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium text-stone-700">
            {{ __('nav.demo') }}
        </a>
        <div class="pt-2 border-t border-stone-100 flex items-center gap-2">
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
               class="flex-1 text-center py-2.5 rounded-xl border border-stone-300 text-xs font-semibold text-stone-700">
                {{ __('nav.admin') }}
            </a>
            <button type="button"
                    @click="mobileOpen = false; selectedPlan = 'Professional Plan ($29)'; orderModal = true"
                    class="flex-1 py-2.5 rounded-xl khmer-gold-gradient text-white text-xs font-semibold shadow">
                {{ __('nav.order_now') }}
            </button>
        </div>
    </div>
</header>
