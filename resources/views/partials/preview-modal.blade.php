@php
    $isKm = app()->getLocale() === 'km';
@endphp

<div x-show="previewModal" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6 bg-black/75 backdrop-blur-sm"
     @keydown.escape.window="previewModal = false; previewUrl = ''">
    <div @click.away="previewModal = false; previewUrl = ''"
         class="w-full max-w-[440px] rounded-3xl bg-stone-900 border border-amber-400/40 shadow-2xl overflow-hidden flex flex-col max-h-[92vh]">
        <div class="px-4 py-3 bg-stone-950 border-b border-white/10 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[10px] uppercase tracking-wider text-amber-400 font-bold">Mobile 480px Preview</p>
                <p class="text-sm font-semibold text-white truncate" x-text="previewTitle"></p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a :href="previewUrl" target="_blank"
                   class="px-3 py-1.5 rounded-lg bg-amber-400 text-stone-950 text-xs font-bold hover:bg-amber-300 transition">
                    {{ $isKm ? 'បើកពេញ ↗' : 'Full Page ↗' }}
                </a>
                <button type="button" @click="previewModal = false; previewUrl = ''"
                        class="w-8 h-8 rounded-lg bg-white/10 text-white hover:bg-white/20 text-lg leading-none flex items-center justify-center">
                    ×
                </button>
            </div>
        </div>

        <div class="bg-stone-950 flex-1 overflow-hidden">
            <template x-if="previewModal && previewUrl">
                <iframe :src="previewUrl" title="Template Live Preview" class="w-full h-[74vh] border-0 bg-white"></iframe>
            </template>
        </div>
    </div>
</div>
