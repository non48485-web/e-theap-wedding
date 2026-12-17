@php
    $initialLang = app()->getLocale() === 'en' ? 'en' : 'km';
    $displayGuestKm = $guestName !== '' ? $guestName : 'ភ្ញៀវកិត្តិយស';
    $displayGuestEn = $guestName !== '' ? $guestName : 'Distinguished Guest';
    $emblem = $theme['emblem'] ?? '✦';
    $scheduleItems = is_array($event->schedule_json) ? $event->schedule_json : [];
    $galleryUrls = $event->gallery_urls;
    $musicSrc = $event->music_source_url;
    $khqrSrc = $event->khqr_url;
    $ogTitle = trim($event->title_km . ' ' . $event->groom_name . ' & ' . $event->bride_name);
    $ogDesc = ($guestName !== '' ? "សូមគោរពអញ្ជើញ {$guestName} • " : '') . 'សិរីមង្គលអាពាហ៍ពិពាហ៍ • ' . $event->event_date->format('d M Y') . ' • ' . $event->location_name;
    $wishesPayload = $wishes->map(fn ($w) => [
        'id' => $w->id,
        'name' => $w->name,
        'rsvp_status' => $w->rsvp_status,
        'pax' => $w->pax,
        'wish_message' => $w->wish_message,
        'created_at_human' => $w->updated_at?->diffForHumans() ?? 'Recently',
    ])->values();
@endphp

@push('head')
    <meta name="description" content="{{ $ogDesc }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="km_KH">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDesc }}">
    <meta property="og:url" content="{{ request()->fullUrl() }}">
    <meta property="og:image" content="{{ url($event->template?->preview_url ?? '/images/templates/royal-khmer.svg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $ogDesc }}">
@endpush

<div class="min-h-screen w-full {{ $theme['outer_bg'] }} flex justify-center">
    <div x-data="invitationApp({
            initialLang: @js($initialLang),
            eventDateIso: @js($event->event_date->toIso8601String()),
            rsvpUrl: @js($event->exists ? route('invitations.rsvp', $event->slug) : ''),
            csrfToken: @js(csrf_token()),
            initialGuestId: @js($matchedGuest?->id),
            initialName: @js($guestName !== '' ? $guestName : ($matchedGuest?->name ?? '')),
            initialPhone: @js($matchedGuest?->phone ?? ''),
            initialWishes: @js($wishesPayload),
            isPreview: @js($isTemplatePreview),
            hasMusic: @js((bool) $musicSrc),
            customGuest: @js($guestName)
        })"
         x-init="init()"
         :class="!isOpened ? 'h-screen overflow-hidden' : 'min-h-screen'"
         class="w-full max-w-[480px] relative shadow-2xl {{ $theme['frame_bg'] }} {{ $theme['frame_text'] }} overflow-x-hidden">

        @if ($musicSrc)
            <audio x-ref="bgMusic" src="{{ $musicSrc }}" preload="auto" loop></audio>
        @endif

        <!-- Top-Right EN / KM Language Toggle + Top-Left Music Toggle -->
        <div class="sticky top-0 z-40 pointer-events-none px-4 pt-4 flex items-center justify-between">
            <div>
                @if ($musicSrc)
                    <button type="button"
                            @click="toggleMusic()"
                            x-show="isOpened"
                            x-cloak
                            aria-label="Toggle Background Music"
                            class="pointer-events-auto w-10 h-10 rounded-full shadow-lg flex items-center justify-center border transition {{ $theme['floating_btn'] }}">
                        <svg x-show="isPlaying" class="w-5 h-5 animate-spin-slow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13"/>
                            <circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>
                        </svg>
                        <svg x-show="!isPlaying" x-cloak class="w-5 h-5 opacity-70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 18V5l12-2v13M3 3l18 18"/>
                        </svg>
                    </button>
                @endif
            </div>

            <div class="pointer-events-auto inline-flex rounded-full p-0.5 shadow-lg border {{ $theme['lang_pill_wrap'] }}">
                <button type="button" @click="setLang('km')"
                        :class="lang === 'km' ? '{{ $theme['lang_pill_active'] }}' : '{{ $theme['lang_pill_idle'] }}'"
                        class="px-3 py-1 rounded-full text-[11px] font-bold transition">
                    KM
                </button>
                <button type="button" @click="setLang('en')"
                        :class="lang === 'en' ? '{{ $theme['lang_pill_active'] }}' : '{{ $theme['lang_pill_idle'] }}'"
                        class="px-3 py-1 rounded-full text-[11px] font-bold transition">
                    EN
                </button>
            </div>
        </div>

        <!-- Floating Golden Butterflies Overlay (when opened) -->
        <div x-show="isOpened" x-cloak class="pointer-events-none fixed inset-y-0 left-1/2 -translate-x-1/2 w-full max-w-[480px] z-20 overflow-hidden">
            @foreach ([
                ['top' => '12%', 'left' => '8%', 'delay' => '0s', 'scale' => 'scale-90'],
                ['top' => '26%', 'left' => '84%', 'delay' => '1.1s', 'scale' => 'scale-75'],
                ['top' => '45%', 'left' => '10%', 'delay' => '2.2s', 'scale' => 'scale-75'],
                ['top' => '62%', 'left' => '86%', 'delay' => '0.6s', 'scale' => 'scale-90'],
                ['top' => '78%', 'left' => '14%', 'delay' => '1.7s', 'scale' => 'scale-75'],
                ['top' => '88%', 'left' => '82%', 'delay' => '2.8s', 'scale' => 'scale-90'],
            ] as $bf)
                <div class="absolute opacity-35 animate-float-gentle {{ $bf['scale'] }}"
                     style="top: {{ $bf['top'] }}; left: {{ $bf['left'] }}; animation-delay: {{ $bf['delay'] }};">
                    <svg class="w-5 h-5 text-amber-400 drop-shadow" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 10.5C10.5 6.5 6.5 4 3.5 5.5C1 6.8 1.5 11 4.5 12.8C2.5 14 2.5 17.5 5 18.8C7.2 20 10.2 17.8 11.5 14.5V20H12.5V14.5C13.8 17.8 16.8 20 19 18.8C21.5 17.5 21.5 14 19.5 12.8C22.5 11 23 6.8 20.5 5.5C17.5 4 13.5 6.5 12 10.5Z"/>
                    </svg>
                </div>
            @endforeach
        </div>

        <!-- Tap-To-Open Split-Door Animated Cover Screen -->
        <div x-show="!isOpened"
             x-transition:leave="transition ease-in-out duration-500"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-y-0 left-1/2 -translate-x-1/2 w-full max-w-[480px] z-30 overflow-hidden flex flex-col justify-between p-6 text-center {{ $theme['cover_text'] }}">

            <!-- Split Curtain Doors -->
            <div :class="isOpening ? '-translate-x-full' : 'translate-x-0'"
                 class="absolute inset-y-0 left-0 w-1/2 transition-transform duration-700 ease-in-out pointer-events-none {{ $theme['cover_bg'] }} border-r border-amber-300/35"></div>
            <div :class="isOpening ? 'translate-x-full' : 'translate-x-0'"
                 class="absolute inset-y-0 right-0 w-1/2 transition-transform duration-700 ease-in-out pointer-events-none {{ $theme['cover_bg'] }} border-l border-amber-300/35"></div>

            <!-- Ornamental Border -->
            <div :class="isOpening ? 'opacity-0 scale-105' : 'opacity-100 scale-100'"
                 class="absolute inset-3 rounded-[28px] border {{ $theme['cover_border'] }} pointer-events-none transition duration-500"></div>
            <div :class="isOpening ? 'opacity-0 scale-105' : 'opacity-100 scale-100'"
                 class="absolute inset-5 rounded-[22px] border {{ $theme['cover_inner_border'] }} pointer-events-none transition duration-500"></div>

            <div class="relative pt-10 space-y-3">
                <p class="text-[11px] uppercase tracking-[0.28em] {{ $theme['cover_accent'] }}"
                   x-text="lang === 'km' ? 'សិរីសួស្តីមង្គលអាពាហ៍ពិពាហ៍' : 'Wedding Invitation'"></p>

                <!-- Ornamental Kbach Divider -->
                <div class="flex items-center justify-center gap-3 py-1">
                    <span class="h-px w-10 {{ $theme['divider_line'] }}"></span>
                    <span class="text-sm {{ $theme['cover_accent'] }}">{{ $emblem }}</span>
                    <span class="h-px w-10 {{ $theme['divider_line'] }}"></span>
                </div>

                <h1 class="pt-2 {{ $theme['cover_title'] }}"
                    :class="lang === 'km' ? 'font-moul text-2xl leading-[1.8]' : 'font-display text-3xl font-bold leading-tight'">
                    <span x-text="lang === 'km' ? @js($event->groom_name) : @js($event->groom_name_en)">{{ $initialLang === 'km' ? $event->groom_name : $event->groom_name_en }}</span>
                    <span class="block text-sm my-1 font-sans opacity-80">&amp;</span>
                    <span x-text="lang === 'km' ? @js($event->bride_name) : @js($event->bride_name_en)">{{ $initialLang === 'km' ? $event->bride_name : $event->bride_name_en }}</span>
                </h1>

                <p class="text-xs tracking-wider opacity-85 pt-2">
                    {{ $event->event_date->format('d • m • Y') }}
                </p>
            </div>

            <!-- Personalized Guest Name Box -->
            <div class="relative mx-auto w-full max-w-[320px] rounded-2xl p-5 border backdrop-blur-sm {{ $theme['guest_box'] }}">
                <p class="text-xs {{ $theme['cover_accent'] }}"
                   x-text="lang === 'km' ? 'សូមគោរពអញ្ជើញ' : 'Cordially Invited'"></p>
                <p class="mt-2 text-lg font-bold tracking-wide leading-snug break-words"
                   x-text="guestDisplay(lang)">
                    {{ $guestName !== '' ? $guestName : $displayGuestKm }}
                </p>
            </div>

            <!-- Tap to Open CTA -->
            <div class="relative pb-8 space-y-3">
                <button type="button"
                        @click="openInvitation()"
                        class="w-full max-w-[260px] mx-auto py-3.5 px-6 rounded-full font-bold text-sm shadow-xl transition hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2 {{ $theme['open_btn'] }}">
                    <span>✉</span>
                    <span x-text="lang === 'km' ? 'បើកធៀបអញ្ជើញ' : 'Open Invitation'">{{ $initialLang === 'km' ? 'បើកធៀបអញ្ជើញ' : 'Open Invitation' }}</span>
                </button>
                <p class="text-[11px] opacity-70"
                   x-text="lang === 'km' ? 'ចុចដើម្បីបើកធៀប និងស្តាប់ភ្លេង' : 'Tap to open invitation & play music'"></p>
            </div>
        </div>

        <!-- Main Scrollable Invitation Body -->
        <main class="px-5 pb-16 pt-2 space-y-8">
            @if ($isTemplatePreview)
                <div class="rounded-xl px-3.5 py-2 text-[11px] text-center font-medium border {{ $theme['card_bg'] }} {{ $theme['card_border'] }}">
                    <span x-text="lang === 'km' ? 'កំពុងមើលគំរូធៀប៖ ' : 'Template Preview: '"></span>
                    <strong class="font-bold">{{ $event->template?->name }}</strong>
                </div>
            @endif

            <!-- 1. Couple Names & Parents Section -->
            <section class="rounded-3xl p-6 text-center border shadow-sm kbach-frame {{ $theme['card_bg'] }} {{ $theme['card_border'] }}">
                <p class="text-xs uppercase tracking-[0.22em] {{ $theme['accent_text'] }}"
                   x-text="lang === 'km' ? @js($event->title_km) : @js($event->title_en)">{{ $initialLang === 'km' ? $event->title_km : $event->title_en }}</p>

                <div class="mt-6 grid grid-cols-2 gap-4 text-xs leading-relaxed">
                    <div class="space-y-1">
                        <p class="font-bold {{ $theme['accent_text'] }}"
                           x-text="lang === 'km' ? 'មាតាបិតាខាងប្រុស' : 'Groom’s Parents'">{{ $initialLang === 'km' ? 'មាតាបិតាខាងប្រុស' : 'Groom’s Parents' }}</p>
                        <p class="font-medium"
                           x-text="lang === 'km' ? @js($event->parentValue('groom_father_km', 'លោក មាតាបិតា')) : @js($event->parentValue('groom_father_en', 'Mr. Father'))">{{ $initialLang === 'km' ? $event->parentValue('groom_father_km', 'លោក មាតាបិតា') : $event->parentValue('groom_father_en', 'Mr. Father') }}</p>
                        <p class="font-medium"
                           x-text="lang === 'km' ? @js($event->parentValue('groom_mother_km', 'លោកស្រី មាតា')) : @js($event->parentValue('groom_mother_en', 'Mrs. Mother'))">{{ $initialLang === 'km' ? $event->parentValue('groom_mother_km', 'លោកស្រី មាតា') : $event->parentValue('groom_mother_en', 'Mrs. Mother') }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="font-bold {{ $theme['accent_text'] }}"
                           x-text="lang === 'km' ? 'មាតាបិតាខាងស្រី' : 'Bride’s Parents'">{{ $initialLang === 'km' ? 'មាតាបិតាខាងស្រី' : 'Bride’s Parents' }}</p>
                        <p class="font-medium"
                           x-text="lang === 'km' ? @js($event->parentValue('bride_father_km', 'លោក មាតាបិតា')) : @js($event->parentValue('bride_father_en', 'Mr. Father'))">{{ $initialLang === 'km' ? $event->parentValue('bride_father_km', 'លោក មាតាបិតា') : $event->parentValue('bride_father_en', 'Mr. Father') }}</p>
                        <p class="font-medium"
                           x-text="lang === 'km' ? @js($event->parentValue('bride_mother_km', 'លោកស្រី មាតា')) : @js($event->parentValue('bride_mother_en', 'Mrs. Mother'))">{{ $initialLang === 'km' ? $event->parentValue('bride_mother_km', 'លោកស្រី មាតា') : $event->parentValue('bride_mother_en', 'Mrs. Mother') }}</p>
                    </div>
                </div>

                <div class="my-6 flex items-center justify-center gap-3">
                    <span class="h-px w-12 {{ $theme['divider_line'] }}"></span>
                    <span class="{{ $theme['accent_text'] }}">❦</span>
                    <span class="h-px w-12 {{ $theme['divider_line'] }}"></span>
                </div>

                <p class="text-xs opacity-80 leading-relaxed mb-5"
                   x-text="lang === 'km'
                        ? 'មានកិត្តិយសសូមគោរពអញ្ជើញ ឯកឧត្តម លោកឧកញ៉ា លោកជំទាវ លោក លោកស្រី អ្នកនាងកញ្ញា អញ្ជើញចូលរួមជាភ្ញៀវកិត្តិយសក្នុងពិធីមង្គលអាពាហ៍ពិពាហ៍កូនប្រុស-កូនស្រីរបស់យើងខ្ញុំ'
                        : 'Together with our families, we joyfully invite you to share in our happiness as we unite in marriage'"></p>

                <div class="space-y-2 py-3">
                    <h2 class="{{ $theme['heading_text'] }}"
                        :class="lang === 'km' ? 'font-moul text-2xl leading-[1.8]' : 'font-display text-3xl font-bold leading-tight'"
                        x-text="lang === 'km' ? @js($event->groom_name) : @js($event->groom_name_en)">{{ $initialLang === 'km' ? $event->groom_name : $event->groom_name_en }}</h2>
                    <div class="text-base font-bold {{ $theme['accent_text'] }}">&amp;</div>
                    <h2 class="{{ $theme['heading_text'] }}"
                        :class="lang === 'km' ? 'font-moul text-2xl leading-[1.8]' : 'font-display text-3xl font-bold leading-tight'"
                        x-text="lang === 'km' ? @js($event->bride_name) : @js($event->bride_name_en)">{{ $initialLang === 'km' ? $event->bride_name : $event->bride_name_en }}</h2>
                </div>

                <div class="mt-5 rounded-2xl p-4 border space-y-2.5 {{ $theme['soft_box'] }}">
                    <p class="text-xs font-semibold {{ $theme['accent_text'] }}"
                       x-text="lang === 'km' ? 'កាលបរិច្ឆេទ និងពេលវេលា' : 'Save the Date'"></p>
                    <p class="text-sm font-bold">{{ $event->event_date->format('l, d F Y') }}</p>
                    <p class="text-xs opacity-80">{{ $event->event_date->format('h:i A') }}</p>
                    <a href="{{ $event->googleCalendarUrl() }}" target="_blank" rel="noopener noreferrer"
                       class="mt-2 inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold border transition {{ $theme['primary_btn'] }}">
                        <span x-text="lang === 'km' ? 'កត់ទុកក្នុងប្រតិទិន 🗓️' : 'Save to Google Calendar 🗓️'">កត់ទុកក្នុងប្រតិទិន 🗓️</span>
                    </a>
                </div>
            </section>

            <!-- 2. Live JS Countdown Timer -->
            <section class="rounded-3xl p-6 text-center border shadow-sm {{ $theme['card_bg'] }} {{ $theme['card_border'] }}">
                <h3 class="{{ $theme['heading_text'] }} mb-4"
                    :class="lang === 'km' ? 'font-moul text-base leading-relaxed' : 'font-display text-xl font-bold'"
                    x-text="lang === 'km' ? 'រាប់ថយក្រោយដល់ថ្ងៃពិធី' : 'Counting Down to Our Big Day'"></h3>

                <div class="grid grid-cols-4 gap-2.5">
                    <div class="rounded-2xl py-3 px-2 border {{ $theme['soft_box'] }}">
                        <div class="text-2xl font-extrabold {{ $theme['heading_text'] }}" x-text="countdown.days">00</div>
                        <div class="text-[11px] opacity-80 mt-0.5" x-text="lang === 'km' ? 'ថ្ងៃ' : 'Days'"></div>
                    </div>
                    <div class="rounded-2xl py-3 px-2 border {{ $theme['soft_box'] }}">
                        <div class="text-2xl font-extrabold {{ $theme['heading_text'] }}" x-text="countdown.hours">00</div>
                        <div class="text-[11px] opacity-80 mt-0.5" x-text="lang === 'km' ? 'ម៉ោង' : 'Hours'"></div>
                    </div>
                    <div class="rounded-2xl py-3 px-2 border {{ $theme['soft_box'] }}">
                        <div class="text-2xl font-extrabold {{ $theme['heading_text'] }}" x-text="countdown.mins">00</div>
                        <div class="text-[11px] opacity-80 mt-0.5" x-text="lang === 'km' ? 'នាទី' : 'Mins'"></div>
                    </div>
                    <div class="rounded-2xl py-3 px-2 border {{ $theme['soft_box'] }}">
                        <div class="text-2xl font-extrabold {{ $theme['heading_text'] }}" x-text="countdown.secs">00</div>
                        <div class="text-[11px] opacity-80 mt-0.5" x-text="lang === 'km' ? 'វិនាទី' : 'Secs'"></div>
                    </div>
                </div>
            </section>

            <!-- 3. Ceremony Timeline / Schedule -->
            @if (count($scheduleItems) > 0)
                <section class="rounded-3xl p-6 border shadow-sm {{ $theme['card_bg'] }} {{ $theme['card_border'] }}">
                    <h3 class="text-center mb-6 {{ $theme['heading_text'] }}"
                        :class="lang === 'km' ? 'font-moul text-base leading-relaxed' : 'font-display text-xl font-bold'"
                        x-text="lang === 'km' ? 'កម្មវិធីពិធីមង្គលការ' : 'Wedding Schedule'"></h3>

                    <div class="space-y-4 relative before:content-[''] before:absolute before:left-[15px] before:top-2 before:bottom-2 before:w-0.5 {{ $theme['timeline_line'] }}">
                        @foreach ($scheduleItems as $item)
                            <div class="relative pl-10">
                                <span class="absolute left-2 top-1.5 w-3.5 h-3.5 rounded-full border-2 {{ $theme['timeline_dot'] }}"></span>
                                <div class="rounded-2xl p-3.5 border {{ $theme['soft_box'] }}">
                                    <span class="inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full mb-1 {{ $theme['badge'] }}">
                                        {{ $item['time'] ?? '' }}
                                    </span>
                                    <h4 class="font-bold text-sm {{ $theme['heading_text'] }}"
                                        x-text="lang === 'km' ? @js($item['title_km'] ?? '') : @js($item['title_en'] ?? '')">{{ $initialLang === 'km' ? ($item['title_km'] ?? '') : ($item['title_en'] ?? '') }}</h4>
                                    @if (!empty($item['desc_km']) || !empty($item['desc_en']))
                                        <p class="text-xs opacity-80 mt-1 leading-relaxed"
                                           x-text="lang === 'km' ? @js($item['desc_km'] ?? '') : @js($item['desc_en'] ?? '')">{{ $initialLang === 'km' ? ($item['desc_km'] ?? '') : ($item['desc_en'] ?? '') }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- 4. Photo Gallery + Lightbox -->
            @if (count($galleryUrls) > 0)
                <section class="rounded-3xl p-6 border shadow-sm {{ $theme['card_bg'] }} {{ $theme['card_border'] }}">
                    <h3 class="text-center mb-5 {{ $theme['heading_text'] }}"
                        :class="lang === 'km' ? 'font-moul text-base leading-relaxed' : 'font-display text-xl font-bold'"
                        x-text="lang === 'km' ? 'កម្រងរូបភាពអនុស្សាវរីយ៍' : 'Pre-Wedding Gallery'"></h3>

                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($galleryUrls as $photoUrl)
                            @php $isWide = $loop->index % 3 === 0; @endphp
                            <button type="button"
                                    @click="lightboxUrl = @js($photoUrl)"
                                    class="group relative {{ $isWide ? 'col-span-2 aspect-[4/3]' : 'col-span-1 aspect-[4/5]' }} rounded-2xl overflow-hidden border {{ $theme['card_border'] }} focus:outline-none">
                                <img src="{{ $photoUrl }}" alt="Wedding Gallery"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            </button>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- 5. Venue & Google Maps Link -->
            <section class="rounded-3xl p-6 text-center border shadow-sm {{ $theme['card_bg'] }} {{ $theme['card_border'] }}">
                <h3 class="{{ $theme['heading_text'] }} mb-3"
                    :class="lang === 'km' ? 'font-moul text-base leading-relaxed' : 'font-display text-xl font-bold'"
                    x-text="lang === 'km' ? 'ទីតាំងប្រារព្ធពិធី' : 'Venue & Directions'"></h3>

                <div class="rounded-2xl p-4 border mb-4 {{ $theme['soft_box'] }}">
                    <p class="text-sm font-semibold leading-relaxed"
                       x-text="lang === 'km' ? @js($event->location_name) : @js($event->location_name_en)">{{ $initialLang === 'km' ? $event->location_name : $event->location_name_en }}</p>
                </div>

                @if ($event->map_url)
                    <a href="{{ $event->map_url }}" target="_blank" rel="noopener noreferrer"
                       class="block max-w-[190px] mx-auto mb-4 rounded-2xl bg-white p-3 border border-stone-200 shadow-md hover:shadow-lg transition">
                        <svg viewBox="0 0 120 120" class="w-32 h-32 mx-auto text-stone-900" fill="currentColor" aria-hidden="true">
                            <rect x="6" y="6" width="32" height="32" rx="4" fill="none" stroke="currentColor" stroke-width="6"/>
                            <rect x="15" y="15" width="14" height="14"/>
                            <rect x="82" y="6" width="32" height="32" rx="4" fill="none" stroke="currentColor" stroke-width="6"/>
                            <rect x="91" y="15" width="14" height="14"/>
                            <rect x="6" y="82" width="32" height="32" rx="4" fill="none" stroke="currentColor" stroke-width="6"/>
                            <rect x="15" y="91" width="14" height="14"/>
                            <rect x="48" y="10" width="8" height="8"/><rect x="64" y="10" width="8" height="8"/><rect x="48" y="26" width="16" height="8"/>
                            <rect x="10" y="48" width="8" height="16"/><rect x="26" y="56" width="16" height="8"/><rect x="52" y="48" width="16" height="16" rx="3"/>
                            <rect x="76" y="50" width="12" height="8"/><rect x="96" y="48" width="14" height="14"/><rect x="48" y="76" width="12" height="12"/>
                            <rect x="70" y="74" width="16" height="8"/><rect x="96" y="76" width="14" height="14"/><rect x="66" y="96" width="18" height="12"/><rect x="94" y="98" width="16" height="10"/>
                        </svg>
                        <p class="mt-2 text-[11px] font-semibold text-stone-700"
                           x-text="lang === 'km' ? '📱 ស្កេនឬចុចដើម្បីមើលទីតាំង' : '📱 Scan or tap to view map'">📱 ស្កេនឬចុចដើម្បីមើលទីតាំង</p>
                    </a>

                    <a href="{{ $event->map_url }}" target="_blank" rel="noopener noreferrer"
                       class="w-full py-3.5 px-5 rounded-full font-bold text-sm shadow-md inline-flex items-center justify-center gap-2 transition {{ $theme['primary_btn'] }}">
                        <span>📍</span>
                        <span x-text="lang === 'km' ? 'បើកមើលផែនទី Google Maps' : 'Open Google Maps'"></span>
                    </a>
                @endif
            </section>

            <!-- 6. KHQR Digital Gift Section -->
            @if ($khqrSrc)
                <section class="rounded-3xl p-6 text-center border shadow-sm {{ $theme['card_bg'] }} {{ $theme['card_border'] }}">
                    <h3 class="{{ $theme['heading_text'] }} mb-2"
                        :class="lang === 'km' ? 'font-moul text-base leading-relaxed' : 'font-display text-xl font-bold'"
                        x-text="lang === 'km' ? 'ចងដៃតាមប្រព័ន្ធ KHQR' : 'Digital Gift via KHQR'"></h3>
                    <p class="text-xs opacity-80 mb-5 leading-relaxed"
                       x-text="lang === 'km'
                            ? 'លោកអ្នកអាចស្កេន KHQR ខាងក្រោមដើម្បីចងដៃ និងជូនពរគូស្វាមីភរិយាថ្មី'
                            : 'Scan the Bakong KHQR below to send your digital blessing gift to the couple'"></p>

                    <div class="max-w-[260px] mx-auto rounded-2xl overflow-hidden bg-white p-2 shadow-lg border border-stone-200">
                        <img src="{{ $khqrSrc }}" alt="KHQR Digital Gift" class="w-full h-auto rounded-xl">
                    </div>

                    <a href="{{ $khqrSrc }}" download
                       class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold underline {{ $theme['accent_text'] }}">
                        <span x-text="lang === 'km' ? 'ទាញយករូបភាព KHQR' : 'Save KHQR Image'"></span>
                    </a>
                </section>
            @endif

            <!-- 7. AJAX RSVP + Guestbook Wishes -->
            <section class="rounded-3xl p-6 border shadow-sm {{ $theme['card_bg'] }} {{ $theme['card_border'] }}">
                <h3 class="text-center mb-2 {{ $theme['heading_text'] }}"
                    :class="lang === 'km' ? 'font-moul text-base leading-relaxed' : 'font-display text-xl font-bold'"
                    x-text="lang === 'km' ? 'បញ្ជាក់ការចូលរួម និងជូនពរ' : 'RSVP & Guestbook Wishes'"></h3>
                <p class="text-center text-xs opacity-80 mb-5"
                   x-text="lang === 'km'
                        ? 'សូមមេត្តាបញ្ជាក់ការចូលរួម និងសរសេរពាក្យជូនពរជ័យ'
                        : 'Kindly confirm your attendance and leave a blessing message'"></p>

                <div x-show="rsvpSuccess" x-cloak
                     class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 p-3.5 text-xs font-medium"
                     x-text="rsvpSuccess"></div>

                <div x-show="rsvpError" x-cloak
                     class="mb-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 p-3.5 text-xs font-medium"
                     x-text="rsvpError"></div>

                <form @submit.prevent="submitRsvp()" class="space-y-4">
                    <div>
                        <label for="rsvp_name" class="block text-xs font-semibold mb-1"
                               x-text="lang === 'km' ? 'ឈ្មោះរបស់លោកអ្នក *' : 'Your Name *'">{{ $initialLang === 'km' ? 'ឈ្មោះរបស់លោកអ្នក *' : 'Your Name *' }}</label>
                        <input id="rsvp_name" name="name" type="text" x-model="form.name" required
                               class="w-full rounded-xl border px-3.5 py-2.5 text-sm outline-none {{ $theme['input_style'] }}">
                    </div>

                    <div>
                        <label for="rsvp_phone" class="block text-xs font-semibold mb-1"
                               x-text="lang === 'km' ? 'លេខទូរស័ព្ទ (មិនបង្ខំ)' : 'Phone Number (Optional)'">{{ $initialLang === 'km' ? 'លេខទូរស័ព្ទ (មិនបង្ខំ)' : 'Phone Number (Optional)' }}</label>
                        <input id="rsvp_phone" name="phone" type="text" x-model="form.phone"
                               class="w-full rounded-xl border px-3.5 py-2.5 text-sm outline-none {{ $theme['input_style'] }}">
                    </div>

                    <div>
                        <span class="block text-xs font-semibold mb-1.5"
                              x-text="lang === 'km' ? 'ការចូលរួម *' : 'Attendance *'">{{ $initialLang === 'km' ? 'ការចូលរួម *' : 'Attendance *' }}</span>
                        <div class="grid grid-cols-2 gap-2.5">
                            <button type="button" @click="form.rsvp_status = 'attending'"
                                    :class="form.rsvp_status === 'attending' ? '{{ $theme['primary_btn'] }}' : '{{ $theme['soft_box'] }}'"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-bold transition">
                                ✓ <span x-text="lang === 'km' ? 'ចូលរួម' : 'Will Attend'"></span>
                            </button>
                            <button type="button" @click="form.rsvp_status = 'declined'"
                                    :class="form.rsvp_status === 'declined' ? 'bg-rose-700 text-white border-rose-700' : '{{ $theme['soft_box'] }}'"
                                    class="py-2.5 px-3 rounded-xl border text-xs font-bold transition">
                                ✕ <span x-text="lang === 'km' ? 'មិនអាចចូលរួម' : 'Unable to Attend'"></span>
                            </button>
                        </div>
                    </div>

                    <div x-show="form.rsvp_status === 'attending'">
                        <label for="rsvp_pax" class="block text-xs font-semibold mb-1"
                               x-text="lang === 'km' ? 'ចំនួនភ្ញៀវ (នាក់)' : 'Number of Guests (Pax)'">{{ $initialLang === 'km' ? 'ចំនួនភ្ញៀវ (នាក់)' : 'Number of Guests (Pax)' }}</label>
                        <select id="rsvp_pax" name="pax" x-model.number="form.pax"
                                class="w-full rounded-xl border px-3.5 py-2.5 text-sm outline-none {{ $theme['input_style'] }}">
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
                    </div>

                    <div>
                        <label for="rsvp_wish" class="block text-xs font-semibold mb-1"
                               x-text="lang === 'km' ? 'ពាក្យជូនពរគូស្វាមីភរិយា' : 'Your Wedding Wish'">{{ $initialLang === 'km' ? 'ពាក្យជូនពរគូស្វាមីភរិយា' : 'Your Wedding Wish' }}</label>
                        <textarea id="rsvp_wish" name="wish_message" x-model="form.wish_message" rows="3"
                                  :placeholder="lang === 'km' ? 'សូមសរសេរពាក្យជូនពរ...' : 'Write your warm wishes...'"
                                  class="w-full rounded-xl border px-3.5 py-2.5 text-sm outline-none {{ $theme['input_style'] }}"></textarea>
                    </div>

                    <button type="submit" :disabled="submitting"
                            class="w-full py-3.5 rounded-full font-bold text-sm shadow-md transition disabled:opacity-50 {{ $theme['primary_btn'] }}">
                        <span x-show="!submitting" x-text="lang === 'km' ? 'ផ្ញើការបញ្ជាក់ និងពាក្យជូនពរ' : 'Send RSVP & Wish'"></span>
                        <span x-show="submitting" x-cloak x-text="lang === 'km' ? 'កំពុងផ្ញើ...' : 'Sending...'"></span>
                    </button>
                </form>

                <!-- Guestbook Wishes Wall -->
                <div class="mt-8 pt-6 border-t {{ $theme['card_border'] }}">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-bold text-sm {{ $theme['heading_text'] }}"
                            x-text="lang === 'km' ? 'ពាក្យជូនពរពីភ្ញៀវកិត្តិយស' : 'Wishes from Guests'"></h4>
                        <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold {{ $theme['badge'] }}"
                              x-text="wishes.length"></span>
                    </div>

                    <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                        <template x-if="wishes.length === 0">
                            <p class="text-xs text-center opacity-70 py-4"
                               x-text="lang === 'km' ? 'មិនទាន់មានពាក្យជូនពរនៅឡើយទេ។' : 'Be the first to leave a wedding wish!'"></p>
                        </template>

                        <template x-for="wish in wishes" :key="wish.id + '-' + wish.name">
                            <div class="rounded-2xl p-3.5 border {{ $theme['soft_box'] }}">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-xs {{ $theme['heading_text'] }}" x-text="wish.name"></span>
                                    <span class="text-[10px] opacity-65" x-text="wish.created_at_human"></span>
                                </div>
                                <p class="text-xs mt-1.5 leading-relaxed opacity-90" x-text="wish.wish_message"></p>
                            </div>
                        </template>
                    </div>
                </div>
            </section>

            <footer class="text-center text-[11px] opacity-70 pt-2">
                <p>E-Theap Digital E-Invitation</p>
            </footer>
        </main>

        <!-- Gallery Lightbox Modal -->
        <div x-show="lightboxUrl" x-cloak
             @click="lightboxUrl = null"
             @keydown.escape.window="lightboxUrl = null"
             class="fixed inset-0 z-50 bg-black/85 backdrop-blur-sm flex items-center justify-center p-4">
            <img :src="lightboxUrl" alt="Gallery Preview" class="max-h-[85vh] max-w-full rounded-2xl shadow-2xl">
        </div>
    </div>
</div>

<script>
    function invitationApp(config) {
        const edge = typeof window !== 'undefined' ? (window.__ETHEAP_EDGE__ || null) : null;
        const resolvedGuest = edge && typeof edge.guestName === 'string'
            ? edge.guestName
            : (config.customGuest || '');
        const resolvedName = edge && typeof edge.guestName === 'string'
            ? edge.guestName
            : (config.initialName || '');
        return {
            lang: config.initialLang || 'km',
            customGuest: resolvedGuest,
            isOpening: false,
            isOpened: false,
            isPlaying: false,
            lightboxUrl: null,
            countdown: { days: '00', hours: '00', mins: '00', secs: '00' },
            timerId: null,
            wishes: (edge && Array.isArray(edge.wishes)) ? edge.wishes : (config.initialWishes || []),
            submitting: false,
            rsvpSuccess: '',
            rsvpError: '',
            form: {
                guest_id: config.initialGuestId || null,
                name: resolvedName,
                phone: config.initialPhone || '',
                rsvp_status: 'attending',
                pax: 1,
                wish_message: '',
            },

            guestDisplay(locale) {
                if (this.customGuest && this.customGuest.trim() !== '') {
                    return this.customGuest;
                }
                return locale === 'km' ? 'ភ្ញៀវកិត្តិយស' : 'Distinguished Guest';
            },

            init() {
                this.updateCountdown();
                this.timerId = setInterval(() => this.updateCountdown(), 1000);
            },

            setLang(locale) {
                this.lang = locale;
                fetch('/lang/' + locale, {
                    headers: { 'Accept': 'application/json' }
                }).catch(() => {});
            },

            openInvitation() {
                if (this.isOpening || this.isOpened) return;
                this.isOpening = true;
                if (config.hasMusic && this.$refs.bgMusic) {
                    this.$refs.bgMusic.play()
                        .then(() => { this.isPlaying = true; })
                        .catch(() => { this.isPlaying = false; });
                }
                setTimeout(() => {
                    this.isOpened = true;
                }, 620);
            },

            toggleMusic() {
                if (!this.$refs.bgMusic) return;
                if (this.isPlaying) {
                    this.$refs.bgMusic.pause();
                    this.isPlaying = false;
                } else {
                    this.$refs.bgMusic.play()
                        .then(() => { this.isPlaying = true; })
                        .catch(() => { this.isPlaying = false; });
                }
            },

            updateCountdown() {
                const target = new Date(config.eventDateIso).getTime();
                const now = Date.now();
                const diff = Math.max(0, target - now);

                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                const mins = Math.floor((diff / (1000 * 60)) % 60);
                const secs = Math.floor((diff / 1000) % 60);

                this.countdown = {
                    days: String(days).padStart(2, '0'),
                    hours: String(hours).padStart(2, '0'),
                    mins: String(mins).padStart(2, '0'),
                    secs: String(secs).padStart(2, '0'),
                };
            },

            async submitRsvp() {
                this.rsvpSuccess = '';
                this.rsvpError = '';

                if (config.isPreview || !config.rsvpUrl) {
                    this.rsvpSuccess = this.lang === 'km'
                        ? 'នេះជាគំរូធៀប! ទិន្នន័យត្រូវបានសាកល្បងដោយជោគជ័យ។'
                        : 'Template preview mode: RSVP form verified!';
                    return;
                }

                this.submitting = true;
                try {
                    const res = await fetch(config.rsvpUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': config.csrfToken,
                        },
                        body: JSON.stringify(this.form),
                    });

                    const payload = await res.json();
                    if (!res.ok) {
                        throw new Error(payload.message || 'Unable to submit RSVP.');
                    }

                    this.rsvpSuccess = payload.message;
                    if (payload.guest && payload.guest.wish_message) {
                        const existingIdx = this.wishes.findIndex(w => w.id === payload.guest.id);
                        if (existingIdx >= 0) {
                            this.wishes.splice(existingIdx, 1);
                        }
                        this.wishes.unshift(payload.guest);
                    }
                    this.form.wish_message = '';
                } catch (err) {
                    this.rsvpError = err.message || 'Error submitting RSVP.';
                } finally {
                    this.submitting = false;
                }
            },
        };
    }
</script>
