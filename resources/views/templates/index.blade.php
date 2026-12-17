@extends('layouts.app')

@section('title', __('nav.templates') . ' • E-Theap')

@section('content')
@php
    $isKm = app()->getLocale() === 'km';
    $templatesData = $templates->map(fn ($t) => [
        'id' => $t->id,
        'name' => $t->name,
        'slug' => $t->slug,
        'category' => $t->category,
        'price' => (float) $t->price,
        'badge' => $t->badge,
        'accent_color' => $t->accent_color ?: '#6B0F1A',
        'preview_url' => $t->preview_url,
        'live_url' => route('templates.preview', $t->slug),
        'description_km' => $t->description_km,
        'description_en' => $t->description_en,
    ])->values();
@endphp

<div x-data="{
        orderModal: false,
        selectedPlan: 'Professional Plan ($29)',
        previewModal: false,
        previewUrl: '',
        previewTitle: '',
        category: @js($initialCategory),
        search: '',
        sortBy: 'featured',
        templates: @js($templatesData),
        get filteredTemplates() {
            let list = this.templates.filter(t => {
                const catMatch = this.category === 'all' || t.category === this.category;
                const q = this.search.trim().toLowerCase();
                const textMatch = !q
                    || t.name.toLowerCase().includes(q)
                    || (t.description_en || '').toLowerCase().includes(q)
                    || (t.description_km || '').toLowerCase().includes(q)
                    || (t.badge || '').toLowerCase().includes(q);
                return catMatch && textMatch;
            });
            if (this.sortBy === 'price_asc') {
                list = [...list].sort((a, b) => a.price - b.price);
            } else if (this.sortBy === 'price_desc') {
                list = [...list].sort((a, b) => b.price - a.price);
            }
            return list;
        },
        openPreview(t) {
            this.previewTitle = t.name;
            this.previewUrl = t.live_url;
            this.previewModal = true;
        }
    }"
     class="min-h-screen flex flex-col bg-[#FCF9F4] text-stone-900">

    @include('partials.navbar', ['templateCount' => $templates->count(), 'featuredEvent' => $featuredEvent])

    <main class="flex-1">
        <!-- Header -->
        <section class="py-10 sm:py-14 bg-gradient-to-b from-white to-[#FCF9F4] border-b border-amber-200/60">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
                <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs text-stone-500 font-medium">
                    <a href="{{ route('home') }}" class="hover:text-[#6B0F1A]">{{ __('nav.home') }}</a>
                    <span>/</span>
                    <span class="text-[#6B0F1A] font-semibold">{{ __('nav.templates') }}</span>
                </nav>

                <h1 class="{{ $isKm ? 'font-moul text-2xl sm:text-4xl leading-[1.75]' : 'font-display text-3xl sm:text-5xl font-bold' }} text-[#5E111B]">
                    {{ __('templates.title') }}
                </h1>
                <p class="text-sm sm:text-base text-stone-600 max-w-2xl mx-auto">
                    {{ $isKm
                        ? 'ជ្រើសរើសពីគំរូធៀបអញ្ជើញជាង ១២ ម៉ូត សម្រាប់ពិធីមង្គលការ ភ្ជាប់ពាក្យ ខួបកំណើត និងពិធីបុណ្យផ្សេងៗ'
                        : 'Browse 12 handcrafted responsive templates for Cambodian Weddings, Engagements, Birthdays, and Ceremonies.' }}
                </p>
            </div>
        </section>

        <!-- Filter Bar & Grid -->
        <section class="py-10 sm:py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="bg-white rounded-2xl border border-amber-200/80 p-4 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Category Tabs -->
                    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                        @foreach ([
                            'all' => __('cat.all') . ' (' . $categoryCounts['all'] . ')',
                            'wedding' => __('cat.wedding') . ' (' . $categoryCounts['wedding'] . ')',
                            'engagement' => __('cat.engagement') . ' (' . $categoryCounts['engagement'] . ')',
                            'birthday' => __('cat.birthday') . ' (' . $categoryCounts['birthday'] . ')',
                            'ceremony' => __('cat.ceremony') . ' (' . $categoryCounts['ceremony'] . ')',
                        ] as $key => $label)
                            <button type="button"
                                    @click="category = '{{ $key }}'"
                                    :class="category === '{{ $key }}' ? 'bg-[#6B0F1A] text-amber-100 shadow-sm' : 'bg-stone-100 text-stone-700 hover:bg-amber-50'"
                                    class="px-3.5 py-2 rounded-full transition">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Search & Sort -->
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        <input type="text" x-model="search"
                               aria-label="Search templates"
                               placeholder="{{ $isKm ? 'ស្វែងរកគំរូធៀប...' : 'Search templates...' }}"
                               class="rounded-xl border border-stone-300 px-3.5 py-2 text-xs sm:w-52 focus:border-[#6B0F1A] outline-none">
                        <select x-model="sortBy" aria-label="Sort templates"
                                class="rounded-xl border border-stone-300 px-3 py-2 text-xs bg-white focus:border-[#6B0F1A] outline-none">
                            <option value="featured">{{ $isKm ? 'លេចធ្លោ' : 'Featured' }}</option>
                            <option value="price_asc">{{ $isKm ? 'តម្លៃ៖ ទាប → ខ្ពស់' : 'Price: Low to High' }}</option>
                            <option value="price_desc">{{ $isKm ? 'តម្លៃ៖ ខ្ពស់ → ទាប' : 'Price: High to Low' }}</option>
                        </select>
                    </div>
                </div>

                <!-- 12 Templates Responsive Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <template x-for="tpl in filteredTemplates" :key="tpl.slug">
                        <div class="group rounded-3xl bg-white border border-amber-200/80 overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col">
                            <div class="aspect-[5/7] bg-stone-100 overflow-hidden relative cursor-pointer" @click="openPreview(tpl)">
                                <img :src="tpl.preview_url" :alt="tpl.name"
                                     class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-500">
                                <span x-show="tpl.badge"
                                      class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#6B0F1A]/90 text-amber-100 text-[10px] font-bold shadow"
                                      x-text="tpl.badge"></span>
                                <span class="absolute top-3 right-3 px-3 py-1 rounded-full bg-white/95 text-[#6B0F1A] text-xs font-extrabold shadow"
                                      x-text="'$' + Math.round(tpl.price)"></span>
                            </div>

                            <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10px] uppercase tracking-wider font-bold text-amber-700" x-text="tpl.category"></span>
                                        <span class="w-3.5 h-3.5 rounded-full border border-stone-300" :style="'background:' + tpl.accent_color"></span>
                                    </div>
                                    <h3 class="font-bold text-base text-stone-900 mt-1" x-text="tpl.name"></h3>
                                    <p class="text-xs text-stone-500 mt-1 leading-relaxed"
                                       x-text="@js($isKm) ? (tpl.description_km || tpl.description_en) : (tpl.description_en || tpl.description_km)"></p>
                                </div>

                                <div class="space-y-2">
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="openPreview(tpl)"
                                                class="flex-1 py-2 px-3 rounded-xl bg-[#6B0F1A] hover:bg-[#520A13] text-amber-100 text-xs font-semibold transition">
                                            {{ $isKm ? 'មើលលើទូរស័ព្ទ' : 'Quick Preview' }}
                                        </button>
                                        <a :href="tpl.live_url" target="_blank"
                                           class="py-2 px-3 rounded-xl border border-stone-200 text-stone-700 hover:bg-stone-100 text-xs font-semibold transition">
                                            ↗
                                        </a>
                                    </div>
                                    <button type="button"
                                            @click="selectedPlan = tpl.name + ' ($' + Math.round(tpl.price) + ')'; orderModal = true"
                                            class="w-full py-2 px-3 rounded-xl border border-amber-400 text-[#6B0F1A] hover:bg-amber-50 text-xs font-semibold transition">
                                        {{ __('nav.order_now') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="filteredTemplates.length === 0" x-cloak class="bg-white rounded-3xl border border-amber-200 p-12 text-center text-sm text-stone-500">
                    {{ $isKm ? 'មិនមានគំរូធៀបត្រូវនឹងការស្វែងរករបស់អ្នកទេ។' : 'No templates match your filter.' }}
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')
    @include('partials.order-modal')
    @include('partials.preview-modal')
</div>
@endsection
