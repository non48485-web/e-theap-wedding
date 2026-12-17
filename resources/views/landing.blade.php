@extends('layouts.app')

@section('title', 'E-Theap • Digital Khmer & English Wedding Invitations')

@section('content')
@php
    $isKm = app()->getLocale() === 'km';
    $demoUrl = $featuredEvent
        ? $featuredEvent->publicUrl($isKm ? 'ឯកឧត្តម និងលោកជំទាវ' : 'Distinguished Guest')
        : route('templates.preview', $templates->first()?->slug ?? 'royal-khmer');
    $templatesData = $templates->map(fn ($t) => [
        'name' => $t->name,
        'slug' => $t->slug,
        'category' => $t->category,
        'price' => (float) $t->price,
        'badge' => $t->badge,
        'preview_url' => $t->preview_url,
        'live_url' => route('templates.preview', $t->slug),
    ])->values();
@endphp

<div x-data="{
        orderModal: false,
        selectedPlan: 'Professional Plan ($29)',
        previewModal: false,
        previewUrl: '',
        previewTitle: '',
        activeCategory: 'all'
    }"
     class="min-h-screen flex flex-col bg-[#FCF9F4] text-stone-900">

    @include('partials.navbar', ['templateCount' => $templates->count(), 'featuredEvent' => $featuredEvent])

    <!-- Hero Section -->
    <section class="relative overflow-hidden py-12 sm:py-20">
        <div class="absolute inset-0 pointer-events-none opacity-30"
             style="background-image: radial-gradient(#d4af37 1px, transparent 1px); background-size: 26px 26px;"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-100/80 border border-amber-300 text-amber-900 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-[#8C1D2B]"></span>
                    <span>{{ __('hero.badge') }}</span>
                </div>

                <h1 class="{{ $isKm ? 'font-moul leading-[1.8] text-2xl sm:text-4xl lg:text-[40px]' : 'font-display font-bold leading-tight text-3xl sm:text-5xl lg:text-6xl' }} text-[#5E111B]">
                    {{ __('hero.title') }}
                </h1>

                <p class="text-sm sm:text-lg text-stone-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    {{ __('hero.subtitle') }}
                </p>

                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3 sm:gap-4 pt-2">
                    <a href="{{ $demoUrl }}"
                       class="px-6 sm:px-7 py-3.5 rounded-full bg-[#6B0F1A] hover:bg-[#520A13] text-amber-100 font-semibold text-sm sm:text-base shadow-lg shadow-rose-900/15 transition inline-flex items-center gap-2">
                        <span>{{ __('hero.cta_demo') }}</span>
                        <span>→</span>
                    </a>

                    <a href="{{ route('templates.index') }}"
                       class="px-6 sm:px-7 py-3.5 rounded-full bg-white hover:bg-amber-50 border border-amber-400 text-[#6B0F1A] font-semibold text-sm sm:text-base shadow-sm transition">
                        {{ __('templates.view_all') }}
                    </a>
                </div>

                <div class="pt-3 flex flex-wrap items-center justify-center lg:justify-start gap-5 text-xs text-stone-500 font-medium">
                    <span>✓ {{ $isKm ? 'គំរូធៀប ១២+ ម៉ូត' : '12+ Handcrafted Templates' }}</span>
                    <span>✓ {{ $isKm ? 'ឈ្មោះភ្ញៀវ (?guest=)' : 'Personalized Guest Links' }}</span>
                    <span>✓ {{ $isKm ? 'KHQR & Google Maps' : 'Bakong KHQR & Maps' }}</span>
                </div>
            </div>

            <!-- Phone Frame Live Preview Mockup -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-[280px] sm:w-[320px] rounded-[42px] p-3 bg-stone-900 shadow-2xl border-4 border-amber-400/50">
                    <div class="w-24 h-5 bg-stone-900 rounded-b-2xl mx-auto absolute top-3 left-1/2 -translate-x-1/2 z-10"></div>
                    <div class="rounded-[30px] overflow-hidden bg-[#5A0C16] text-white aspect-[9/16] relative flex flex-col justify-between p-6 text-center">
                        <div class="pt-5">
                            <p class="text-[10px] uppercase tracking-[0.25em] text-amber-300">សិរីសួស្តីមង្គលការ</p>
                            <h2 class="font-moul text-lg text-amber-100 mt-3 leading-[1.8]">
                                {{ $featuredEvent?->groom_name ?? 'សុខ វិសាល' }}
                            </h2>
                            <p class="text-xs text-amber-300 my-1">&amp;</p>
                            <h2 class="font-moul text-lg text-amber-100 leading-[1.8]">
                                {{ $featuredEvent?->bride_name ?? 'លី បុប្ផា' }}
                            </h2>
                        </div>

                        <div class="my-4 rounded-2xl bg-black/25 border border-amber-300/40 p-4">
                            <p class="text-[11px] text-amber-200">{{ __('invite.dear_guest') }}</p>
                            <p class="text-sm font-bold text-white mt-1">{{ $isKm ? 'ឯកឧត្តម និងលោកជំទាវ' : 'Distinguished Guest' }}</p>
                        </div>

                        <a href="{{ $demoUrl }}"
                           class="w-full py-2.5 rounded-full khmer-gold-gradient text-[#4A0912] font-bold text-xs shadow-md hover:opacity-95 transition">
                            {{ __('invite.open_btn') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-14 sm:py-16 bg-white border-y border-amber-200/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
                <h2 class="{{ $isKm ? 'font-moul text-xl sm:text-3xl leading-[1.75]' : 'font-display text-2xl sm:text-4xl font-bold' }} text-[#5E111B]">
                    {{ __('features.title') }}
                </h2>
                <p class="text-stone-600 mt-2 text-sm sm:text-base">{{ __('features.subtitle') }}</p>
            </div>

            @php
                $features = [
                    ['icon' => '💌', 'km' => 'ឈ្មោះភ្ញៀវនៅលើក្របធៀប', 'en' => 'Personalized Cover Screen', 'desc_km' => 'បង្ហាញឈ្មោះភ្ញៀវម្នាក់ៗនៅលើក្របធៀបជាមួយចលនាបើកធៀបដ៏ទាក់ទាញ។', 'desc_en' => 'Greet each guest by name via ?guest= URL with smooth tap-to-open animation.'],
                    ['icon' => '🌐', 'km' => 'ភាសាខ្មែរ និងអង់គ្លេស (KM/EN)', 'en' => 'Instant KM / EN Switch', 'desc_km' => 'ភ្ញៀវអាចប្តូរភាសាខ្មែរ និងអង់គ្លេសបានភ្លាមៗនៅជ្រុងខាងលើ។', 'desc_en' => 'Seamless Khmer (Moul & Kantumruy Pro) and English switching anytime.'],
                    ['icon' => '🎵', 'km' => 'ភ្លេងពិរោះៗ និងរាប់ថយក្រោយ', 'en' => 'Background Music & Countdown', 'desc_km' => 'ចាក់ភ្លេងដោយស្វ័យប្រវត្តិពេលបើកធៀប និងនាឡិការាប់ថយក្រោយដល់ថ្ងៃពិធី។', 'desc_en' => 'Floating play/pause music toggle with live days-hours-mins-secs countdown.'],
                    ['icon' => '📍', 'km' => 'ផែនទី Google Maps ផ្ទាល់', 'en' => 'One-Tap Google Maps', 'desc_km' => 'នាំផ្លូវភ្ញៀវទៅកាន់ទីតាំងប្រារព្ធពិធីដោយភាពងាយស្រួល។', 'desc_en' => 'Direct navigation button so guests arrive at the wedding hall effortlessly.'],
                    ['icon' => '💳', 'km' => 'ចងដៃតាមប្រព័ន្ធ KHQR', 'en' => 'Bakong KHQR Gift Box', 'desc_km' => 'បង្ហាញ KHQR របស់គូស្វាមីភរិយាសម្រាប់ភ្ញៀវចងដៃពីចម្ងាយ។', 'desc_en' => 'Built-in digital blessing QR card supporting KHR & USD bank apps.'],
                    ['icon' => '📝', 'km' => 'បញ្ជាក់ RSVP និងជូនពរ AJAX', 'en' => 'Live RSVP & Guestbook', 'desc_km' => 'ភ្ញៀវអាចបញ្ជាក់ការចូលរួម ចំនួននាក់ និងសរសេរពាក្យជូនពរភ្លាមៗ។', 'desc_en' => 'Instant AJAX attendance confirmation and live-updating guestbook wishes wall.'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @foreach ($features as $feature)
                    <div class="p-6 rounded-2xl bg-[#FCF9F4] border border-amber-200/70 hover:border-amber-400 transition">
                        <div class="w-11 h-11 rounded-xl bg-amber-100 flex items-center justify-center text-xl mb-4">{{ $feature['icon'] }}</div>
                        <h3 class="font-bold text-base sm:text-lg text-[#5E111B]">{{ $isKm ? $feature['km'] : $feature['en'] }}</h3>
                        <p class="text-xs sm:text-sm text-stone-600 mt-1.5 leading-relaxed">{{ $isKm ? $feature['desc_km'] : $feature['desc_en'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Templates Showcase Gallery (Filterable across all 12 templates) -->
    <section id="templates" class="py-14 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-8">
                <h2 class="{{ $isKm ? 'font-moul text-xl sm:text-3xl leading-[1.75]' : 'font-display text-2xl sm:text-4xl font-bold' }} text-[#5E111B]">
                    {{ __('templates.title') }}
                </h2>
                <p class="text-stone-600 mt-2 text-sm sm:text-base">{{ __('templates.subtitle') }}</p>
            </div>

            <!-- Category Filter Pills -->
            <div class="flex flex-wrap justify-center gap-2 mb-8 text-xs font-semibold">
                @foreach ([
                    'all' => __('cat.all') . ' (' . $categoryCounts['all'] . ')',
                    'wedding' => __('cat.wedding') . ' (' . $categoryCounts['wedding'] . ')',
                    'engagement' => __('cat.engagement') . ' (' . $categoryCounts['engagement'] . ')',
                    'birthday' => __('cat.birthday') . ' (' . $categoryCounts['birthday'] . ')',
                    'ceremony' => __('cat.ceremony') . ' (' . $categoryCounts['ceremony'] . ')',
                ] as $key => $label)
                    <button type="button" @click="activeCategory = '{{ $key }}'"
                            :class="activeCategory === '{{ $key }}' ? 'bg-[#6B0F1A] text-amber-100 shadow-sm' : 'bg-white border border-amber-200 text-stone-700 hover:bg-amber-50'"
                            class="px-4 py-2 rounded-full transition">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($templates as $template)
                    <div x-show="activeCategory === 'all' ? {{ $loop->index < 8 ? 'true' : 'false' }} : activeCategory === '{{ $template->category }}'"
                         class="group rounded-3xl bg-white border border-amber-200/80 overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col">
                        <div class="aspect-[5/7] bg-stone-100 overflow-hidden relative cursor-pointer"
                             @click="previewTitle = @js($template->name); previewUrl = @js(route('templates.preview', $template->slug)); previewModal = true">
                            <img src="{{ $template->preview_url }}" alt="{{ $template->name }}"
                                 class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-500">
                            @if ($template->badge)
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#6B0F1A]/90 text-amber-100 text-[10px] font-bold shadow">
                                    {{ $template->badge }}
                                </span>
                            @endif
                            <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-white/95 text-[#6B0F1A] text-xs font-bold shadow">
                                ${{ number_format((float) $template->price, 0) }}
                            </span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                            <div>
                                <h3 class="font-bold text-base text-stone-900">{{ $template->name }}</h3>
                                <p class="text-[11px] text-stone-500 mt-1">480px Mobile-First • KM/EN • RSVP</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('templates.preview', $template->slug) }}"
                                   class="flex-1 text-center py-2 px-3 rounded-xl bg-[#6B0F1A] hover:bg-[#520A13] text-amber-100 text-xs font-semibold transition">
                                    {{ __('templates.live_preview') }}
                                </a>
                                <button type="button"
                                        @click="selectedPlan = @js($template->name . ' ($' . number_format((float) $template->price, 0) . ')'); orderModal = true"
                                        class="py-2 px-3 rounded-xl border border-amber-400 text-[#6B0F1A] hover:bg-amber-50 text-xs font-semibold transition">
                                    {{ __('nav.order_now') }}
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('templates.index') }}"
                   class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-white border border-amber-400 text-[#6B0F1A] hover:bg-amber-50 font-semibold text-sm shadow-sm transition">
                    <span>{{ __('templates.view_all') }}</span>
                    <span>→</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Pricing Preview Section -->
    <section id="pricing" class="py-14 sm:py-16 bg-white border-t border-amber-200/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="{{ $isKm ? 'font-moul text-xl sm:text-3xl leading-[1.75]' : 'font-display text-2xl sm:text-4xl font-bold' }} text-[#5E111B]">
                    {{ __('pricing.title') }}
                </h2>
                <p class="text-stone-600 mt-2 text-sm sm:text-base">{{ __('pricing.subtitle') }}</p>
            </div>

            @php
                $tiers = [
                    [
                        'name' => 'Essential Plan',
                        'price' => '$19',
                        'popular' => false,
                        'features_km' => ['គំរូធៀបស្អាតទាន់សម័យ', 'ឈ្មោះភ្ញៀវផ្ទាល់ខ្លួន (?guest=)', 'ផែនទី Google Maps & Countdown', 'រូបភាព 6 សន្លឹក & ភ្លេង'],
                        'features_en' => ['Modern Clean Templates', 'Personalized Guest Links', 'Google Maps & Countdown', 'Up to 6 Gallery Photos & Music'],
                    ],
                    [
                        'name' => 'Professional Plan',
                        'price' => '$29',
                        'popular' => true,
                        'features_km' => ['គ្រប់មុខងារ Essential + ភាសា KM/EN', 'ប្រព័ន្ធ RSVP & ពាក្យជូនពរផ្ទាល់', 'បន្ថែម Bakong KHQR ចងដៃ', 'បញ្ចូលឈ្មោះភ្ញៀវច្រើននាក់ក្នុងពេលតែមួយ'],
                        'features_en' => ['Everything in Essential + KM/EN', 'Live AJAX RSVP & Guestbook', 'Bakong KHQR Gift Section', 'Bulk Guest Import & Link Copier'],
                    ],
                    [
                        'name' => 'Royal Prestige VIP',
                        'price' => '$49',
                        'popular' => false,
                        'features_km' => ['គំរូប្រណីតទាំង ១២ ម៉ូត VIP', 'Custom Slug ផ្ទាល់ខ្លួន', 'រូបភាព Gallery មិនកំណត់', 'ជំនួយការរៀបចំទិន្នន័យ ២៤/៧'],
                        'features_en' => ['All 12 Templates & VIP Themes', 'Priority Custom Event Slug', 'Unlimited Pre-Wedding Gallery', 'Dedicated Concierge Setup Support'],
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8 items-stretch">
                @foreach ($tiers as $tier)
                    <div class="rounded-3xl p-7 sm:p-8 flex flex-col justify-between {{ $tier['popular'] ? 'bg-[#5E111B] text-white shadow-2xl ring-2 ring-amber-400' : 'bg-[#FCF9F4] text-stone-900 border border-amber-200' }}">
                        <div>
                            @if ($tier['popular'])
                                <span class="inline-block px-3 py-1 rounded-full bg-amber-400 text-[#4A0912] text-[11px] font-bold uppercase tracking-wider mb-4">
                                    {{ $isKm ? 'ពេញនិយមបំផុត' : 'Most Popular' }}
                                </span>
                            @endif
                            <h3 class="font-bold text-xl">{{ $tier['name'] }}</h3>
                            <p class="text-4xl font-extrabold mt-3 {{ $tier['popular'] ? 'text-amber-300' : 'text-[#6B0F1A]' }}">{{ $tier['price'] }}</p>

                            <ul class="mt-6 space-y-3 text-sm {{ $tier['popular'] ? 'text-amber-50/90' : 'text-stone-600' }}">
                                @foreach ($isKm ? $tier['features_km'] : $tier['features_en'] as $item)
                                    <li class="flex items-start gap-2">
                                        <span class="text-amber-400 font-bold">✓</span>
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <button type="button"
                                @click="selectedPlan = '{{ $tier['name'] }} ({{ $tier['price'] }})'; orderModal = true"
                                class="mt-8 w-full py-3 rounded-full font-semibold text-sm transition {{ $tier['popular'] ? 'khmer-gold-gradient text-[#4A0912] shadow-md' : 'bg-[#6B0F1A] text-amber-100 hover:bg-[#520A13]' }}">
                            {{ __('pricing.order_btn') }}
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-10">
                <a href="{{ route('pricing') }}"
                   class="inline-flex items-center gap-2 text-sm font-bold text-[#6B0F1A] hover:underline">
                    <span>{{ __('pricing.compare_title') }}</span>
                    <span>→</span>
                </a>
            </div>
        </div>
    </section>

    @include('partials.footer')
    @include('partials.order-modal')
    @include('partials.preview-modal')
</div>
@endsection
