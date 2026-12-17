@extends('layouts.app')

@section('title', __('pricing.title') . ' • E-Theap')

@section('content')
@php
    $isKm = app()->getLocale() === 'km';
    $demoUrl = $featuredEvent
        ? $featuredEvent->publicUrl($isKm ? 'ឯកឧត្តម និងលោកជំទាវ' : 'Distinguished Guest')
        : route('templates.preview', 'royal-khmer');
@endphp

<div x-data="{ orderModal: false, selectedPlan: 'Professional Plan ($29)', currency: 'usd', openFaq: 0 }"
     class="min-h-screen flex flex-col bg-[#FCF9F4] text-stone-900">

    @include('partials.navbar', ['templateCount' => $templatesCount, 'featuredEvent' => $featuredEvent])

    <main class="flex-1">
        <!-- Breadcrumb & Hero -->
        <section class="py-10 sm:py-14 border-b border-amber-200/60 bg-gradient-to-b from-white to-[#FCF9F4]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
                <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs text-stone-500 font-medium">
                    <a href="{{ route('home') }}" class="hover:text-[#6B0F1A]">{{ __('nav.home') }}</a>
                    <span>/</span>
                    <span class="text-[#6B0F1A] font-semibold">{{ __('nav.pricing') }}</span>
                </nav>

                <h1 class="{{ $isKm ? 'font-moul text-2xl sm:text-4xl leading-[1.75]' : 'font-display text-3xl sm:text-5xl font-bold' }} text-[#5E111B]">
                    {{ __('pricing.title') }}
                </h1>

                <p class="text-sm sm:text-base text-stone-600 max-w-2xl mx-auto leading-relaxed">
                    {{ __('pricing.subtitle') }}
                </p>

                <!-- Currency Toggle (USD / KHR) -->
                <div class="pt-2 flex justify-center">
                    <div class="inline-flex items-center rounded-full border border-amber-300 bg-white p-1 shadow-sm text-xs font-bold">
                        <button type="button" @click="currency = 'usd'"
                                :class="currency === 'usd' ? 'bg-[#6B0F1A] text-amber-100 shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                                class="px-4 py-1.5 rounded-full transition">
                            USD ($)
                        </button>
                        <button type="button" @click="currency = 'khr'"
                                :class="currency === 'khr' ? 'bg-[#6B0F1A] text-amber-100 shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                                class="px-4 py-1.5 rounded-full transition">
                            KHR (៛)
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4 Plan Cards -->
        <section class="py-12 sm:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 items-stretch">
                    @foreach ($plans as $plan)
                        @php $popular = $plan['popular']; @endphp
                        <div class="rounded-3xl p-6 sm:p-7 flex flex-col justify-between transition {{ $popular ? 'bg-[#5E111B] text-white shadow-2xl ring-2 ring-amber-400 xl:-translate-y-2' : 'bg-white text-stone-900 border border-amber-200/80 shadow-sm hover:shadow-lg' }}">
                            <div>
                                <div class="flex items-center justify-between gap-2 min-h-[26px]">
                                    <span class="text-xs font-bold uppercase tracking-wider {{ $popular ? 'text-amber-300' : 'text-amber-700' }}">
                                        {{ $isKm ? $plan['name_km'] : $plan['name_en'] }}
                                    </span>
                                    @if ($popular)
                                        <span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-[#4A0912] text-[10px] font-extrabold uppercase">
                                            {{ $isKm ? 'ពេញនិយម' : 'Most Popular' }}
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-4 flex items-baseline gap-1.5">
                                    <span x-show="currency === 'usd'" class="text-4xl font-extrabold {{ $popular ? 'text-amber-200' : 'text-[#5E111B]' }}">
                                        ${{ $plan['price_usd'] }}
                                    </span>
                                    <span x-show="currency === 'khr'" x-cloak class="text-3xl font-extrabold {{ $popular ? 'text-amber-200' : 'text-[#5E111B]' }}">
                                        {{ $plan['price_khr'] }}
                                    </span>
                                    <span class="text-xs {{ $popular ? 'text-amber-100/70' : 'text-stone-500' }}">
                                        / {{ $isKm ? 'កម្មវិធី' : 'event' }}
                                    </span>
                                </div>

                                <p class="mt-2.5 text-xs leading-relaxed {{ $popular ? 'text-amber-50/85' : 'text-stone-600' }}">
                                    {{ $isKm ? $plan['tagline_km'] : $plan['tagline_en'] }}
                                </p>

                                <ul class="mt-6 space-y-3 text-xs sm:text-sm {{ $popular ? 'text-amber-50/95' : 'text-stone-700' }}">
                                    @foreach ($isKm ? $plan['features_km'] : $plan['features_en'] as $item)
                                        <li class="flex items-start gap-2">
                                            <span class="text-amber-400 font-bold shrink-0 mt-0.5">✓</span>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-8">
                                @if ($plan['key'] === 'free')
                                    <a href="{{ $demoUrl }}"
                                       class="block w-full text-center py-3 rounded-full border border-[#6B0F1A] text-[#6B0F1A] hover:bg-amber-50 font-semibold text-sm transition">
                                        {{ $isKm ? $plan['cta_km'] : $plan['cta_en'] }} →
                                    </a>
                                @else
                                    <button type="button"
                                            @click="selectedPlan = '{{ $plan['name_en'] }} ($' + {{ $plan['price_usd'] }} + ')'; orderModal = true"
                                            class="w-full py-3 rounded-full font-semibold text-sm transition {{ $popular ? 'khmer-gold-gradient text-[#4A0912] shadow-lg' : 'bg-[#6B0F1A] hover:bg-[#520A13] text-amber-100' }}">
                                        {{ $isKm ? $plan['cta_km'] : $plan['cta_en'] }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- 3-Item Trust & Guarantee Strip -->
                <div class="mt-12 max-w-5xl mx-auto pt-8 border-t border-amber-200/70 grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="flex items-center justify-center md:justify-start gap-3 text-xs sm:text-sm text-stone-700">
                        <span class="w-9 h-9 rounded-full bg-amber-100 text-[#6B0F1A] flex items-center justify-center shrink-0 font-bold">✓</span>
                        <span class="font-medium">{{ $isKm ? 'មើលគំរូធៀបឌីជីថលបានភ្លាមៗ' : 'Instant digital invitation preview' }}</span>
                    </div>
                    <div class="flex items-center justify-center gap-3 text-xs sm:text-sm text-stone-700">
                        <span class="w-9 h-9 rounded-full bg-amber-100 text-[#6B0F1A] flex items-center justify-center shrink-0 font-bold">🛡</span>
                        <span class="font-medium">{{ $isKm ? 'ទូទាត់សុវត្ថិភាព និងដំណើរការភ្លាម' : 'Secure payment & instant activation' }}</span>
                    </div>
                    <div class="flex items-center justify-center md:justify-end gap-3 text-xs sm:text-sm text-stone-700">
                        <span class="w-9 h-9 rounded-full bg-amber-100 text-[#6B0F1A] flex items-center justify-center shrink-0 font-bold">💬</span>
                        <span class="font-medium">{{ $isKm ? 'គាំទ្រភាសាខ្មែរ និងអង់គ្លេស ២៤/៧' : 'Dedicated Khmer & English support' }}</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Compare Plans & Features Matrix -->
        <section class="py-14 bg-white border-y border-amber-200/60">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <h2 class="{{ $isKm ? 'font-moul text-xl sm:text-2xl leading-[1.75]' : 'font-display text-2xl sm:text-4xl font-bold' }} text-[#5E111B]">
                        {{ __('pricing.compare_title') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-stone-500 mt-2">
                        {{ $isKm ? 'អូសទៅឆ្វេង/ស្តាំលើទូរស័ព្ទដើម្បីមើលតារាងប្រៀបធៀបពេញលេញ' : 'Full side-by-side comparison across all 4 packages' }}
                    </p>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-stone-200 shadow-sm">
                    <table class="min-w-[680px] w-full text-xs sm:text-sm divide-y divide-stone-200">
                        <thead class="bg-[#5E111B] text-amber-100">
                            <tr>
                                <th class="sticky left-0 z-10 bg-[#5E111B] text-left px-4 sm:px-6 py-4 font-bold">
                                    {{ $isKm ? 'មុខងារពិសេស' : 'Feature' }}
                                </th>
                                <th class="px-4 py-4 text-center font-semibold">Free ($0)</th>
                                <th class="px-4 py-4 text-center font-semibold">Essential ($19)</th>
                                <th class="px-4 py-4 text-center font-bold bg-[#751623] text-amber-300">Professional ($29)</th>
                                <th class="px-4 py-4 text-center font-semibold">Royal VIP ($49)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-200 bg-white">
                            @foreach ($comparisonRows as $row)
                                <tr class="hover:bg-amber-50/40">
                                    <td class="sticky left-0 z-10 bg-white px-4 sm:px-6 py-3.5 font-medium text-stone-800 border-r border-stone-100">
                                        {{ $isKm ? $row['label_km'] : $row['label_en'] }}
                                    </td>
                                    @foreach (['free', 'essential', 'professional', 'vip'] as $col)
                                        @php $val = $row[$col]; @endphp
                                        <td class="px-4 py-3.5 text-center {{ $col === 'professional' ? 'bg-amber-50/50 font-semibold' : '' }}">
                                            @if ($val === true)
                                                <span class="inline-flex w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 items-center justify-center font-bold text-xs">✓</span>
                                            @elseif ($val === false)
                                                <span class="text-stone-300 font-bold">—</span>
                                            @else
                                                <span class="text-xs font-semibold text-[#5E111B]">{{ $val }}</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- FAQ Accordion -->
        <section class="py-14 sm:py-16">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-10">
                    <h2 class="{{ $isKm ? 'font-moul text-xl sm:text-2xl leading-[1.75]' : 'font-display text-2xl sm:text-4xl font-bold' }} text-[#5E111B]">
                        {{ __('pricing.faq_title') }}
                    </h2>
                </div>

                <div class="space-y-3">
                    @foreach ($faqs as $idx => $faq)
                        <div class="rounded-2xl bg-white border border-amber-200/80 overflow-hidden shadow-sm">
                            <button type="button"
                                    @click="openFaq = openFaq === {{ $idx }} ? null : {{ $idx }}"
                                    class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 font-semibold text-sm text-stone-900 hover:bg-amber-50/50 transition">
                                <span>{{ $isKm ? $faq['q_km'] : $faq['q_en'] }}</span>
                                <span class="text-amber-700 text-lg shrink-0" x-text="openFaq === {{ $idx }} ? '−' : '+'">+</span>
                            </button>
                            <div x-show="openFaq === {{ $idx }}" x-cloak x-transition
                                 class="px-5 pb-4 text-xs sm:text-sm text-stone-600 leading-relaxed border-t border-stone-100 pt-3">
                                {{ $isKm ? $faq['a_km'] : $faq['a_en'] }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10 rounded-3xl bg-[#5E111B] text-white p-6 sm:p-8 text-center space-y-4 shadow-xl">
                    <h3 class="{{ $isKm ? 'font-moul text-lg leading-[1.75]' : 'font-display text-2xl font-bold' }} text-amber-200">
                        {{ $isKm ? 'ត្រៀមរួចរាល់ក្នុងការបង្កើតធៀបការហើយឬនៅ?' : 'Ready to Launch Your Digital Invitation?' }}
                    </h3>
                    <div class="flex flex-wrap justify-center gap-3">
                        <a href="{{ route('templates.index') }}"
                           class="px-6 py-3 rounded-full khmer-gold-gradient text-[#4A0912] font-bold text-sm shadow">
                            {{ __('templates.view_all') }}
                        </a>
                        <button type="button"
                                @click="selectedPlan = 'Professional Plan ($29)'; orderModal = true"
                                class="px-6 py-3 rounded-full bg-white/10 hover:bg-white/20 text-white font-semibold text-sm border border-amber-300/40">
                            {{ __('nav.order_now') }}
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')
    @include('partials.order-modal')
</div>
@endsection
