@extends('layouts.admin')

@section('title', ($isEdit ? 'Edit Event' : 'Create Event') . ' • E-Theap Admin')

@section('content')
@php
    $parents = is_array($event->parents_json) ? $event->parents_json : [];
    $scheduleRows = old('schedule', is_array($event->schedule_json) ? $event->schedule_json : []);
    if (empty($scheduleRows)) {
        $scheduleRows = [['time' => '07:00 AM', 'title_km' => '', 'title_en' => '', 'desc_km' => '', 'desc_en' => '']];
    }
@endphp

<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs text-slate-500 hover:text-slate-900">← Back to Dashboard</a>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">
                {{ $isEdit ? 'Edit Invitation: ' . $event->groom_name . ' & ' . $event->bride_name : __('admin.new_event') }}
            </h1>
        </div>

        @if ($isEdit)
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.events.guests.index', $event) }}"
                   class="px-4 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold hover:bg-amber-100">
                    Manage Guests &amp; RSVPs
                </a>
                <a href="{{ $event->publicUrl() }}" target="_blank"
                   class="px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-700">
                    Open Invitation ↗
                </a>
            </div>
        @endif
    </div>

    <form method="POST"
          action="{{ $isEdit ? route('admin.events.update', $event) : route('admin.events.store') }}"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <!-- Basic Info & Template -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5 shadow-sm">
            <h2 class="font-bold text-base text-slate-900 border-b border-slate-100 pb-3">1. Event &amp; Template Details</h2>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-2">Choose Invitation Template ({{ $templates->count() }} Designs) *</label>
                @php
                    $selectedTemplateId = old('template_id', $event->template_id ?? $templates->first()?->id);
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 max-h-80 overflow-y-auto pr-1">
                    @foreach ($templates as $template)
                        <label class="cursor-pointer group relative rounded-xl border p-2 transition hover:border-amber-400 has-[:checked]:border-[#6B0F1A] has-[:checked]:ring-2 has-[:checked]:ring-amber-300 bg-slate-50">
                            <input type="radio" name="template_id" value="{{ $template->id }}"
                                   @checked($selectedTemplateId == $template->id) required class="sr-only">
                            <div class="aspect-[5/6] rounded-lg overflow-hidden bg-white mb-2">
                                <img src="{{ $template->preview_url }}" alt="{{ $template->name }}" class="w-full h-full object-cover">
                            </div>
                            <p class="text-xs font-bold text-slate-900 truncate">{{ $template->name }}</p>
                            <div class="flex items-center justify-between text-[10px] text-slate-500 mt-0.5">
                                <span class="uppercase">{{ $template->category }}</span>
                                <span class="font-bold text-[#6B0F1A]">${{ number_format((float) $template->price, 0) }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">URL Slug (e.g. sokha-weds-dara)</label>
                    <input type="text" name="slug" value="{{ old('slug', $event->slug) }}" placeholder="auto-generated if blank"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Title (Khmer) *</label>
                    <input type="text" name="title_km" value="{{ old('title_km', $event->title_km) }}" required
                           placeholder="សិរីសួស្តីពិធីមង្គលអាពាហ៍ពិពាហ៍"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Title (English) *</label>
                    <input type="text" name="title_en" value="{{ old('title_en', $event->title_en) }}" required
                           placeholder="The Wedding Celebration of ..."
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Event Date &amp; Time *</label>
                    <input type="datetime-local" name="event_date"
                           value="{{ old('event_date', $event->event_date?->format('Y-m-d\TH:i')) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $event->is_published ?? true))
                               class="w-4 h-4 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                        <span class="text-sm font-semibold text-slate-800">Published (Visible to public guests)</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Couple & Parents -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5 shadow-sm">
            <h2 class="font-bold text-base text-slate-900 border-b border-slate-100 pb-3">2. Couple &amp; Parents (Khmer &amp; English)</h2>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Groom Name (Khmer) *</label>
                    <input type="text" name="groom_name" value="{{ old('groom_name', $event->groom_name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Groom Name (English)</label>
                    <input type="text" name="parents[groom_name_en]" value="{{ old('parents.groom_name_en', $parents['groom_name_en'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bride Name (Khmer) *</label>
                    <input type="text" name="bride_name" value="{{ old('bride_name', $event->bride_name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bride Name (English)</label>
                    <input type="text" name="parents[bride_name_en]" value="{{ old('parents.bride_name_en', $parents['bride_name_en'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Groom's Father (KM)</label>
                    <input type="text" name="parents[groom_father_km]" value="{{ old('parents.groom_father_km', $parents['groom_father_km'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Groom's Father (EN)</label>
                    <input type="text" name="parents[groom_father_en]" value="{{ old('parents.groom_father_en', $parents['groom_father_en'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Groom's Mother (KM)</label>
                    <input type="text" name="parents[groom_mother_km]" value="{{ old('parents.groom_mother_km', $parents['groom_mother_km'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Groom's Mother (EN)</label>
                    <input type="text" name="parents[groom_mother_en]" value="{{ old('parents.groom_mother_en', $parents['groom_mother_en'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bride's Father (KM)</label>
                    <input type="text" name="parents[bride_father_km]" value="{{ old('parents.bride_father_km', $parents['bride_father_km'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bride's Father (EN)</label>
                    <input type="text" name="parents[bride_father_en]" value="{{ old('parents.bride_father_en', $parents['bride_father_en'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bride's Mother (KM)</label>
                    <input type="text" name="parents[bride_mother_km]" value="{{ old('parents.bride_mother_km', $parents['bride_mother_km'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bride's Mother (EN)</label>
                    <input type="text" name="parents[bride_mother_en]" value="{{ old('parents.bride_mother_en', $parents['bride_mother_en'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>
            </div>
        </div>

        <!-- Schedule Timeline Builder -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 shadow-sm"
             x-data="{
                rows: @js(array_values($scheduleRows)),
                addRow() {
                    this.rows.push({ time: '', title_km: '', title_en: '', desc_km: '', desc_en: '' });
                },
                removeRow(index) {
                    if (this.rows.length > 1) this.rows.splice(index, 1);
                }
             }">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="font-bold text-base text-slate-900">3. Wedding Schedule Timeline</h2>
                <button type="button" @click="addRow()"
                        class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-900 hover:bg-amber-100">
                    + Add Agenda Item
                </button>
            </div>

            <div class="space-y-4">
                <template x-for="(row, idx) in rows" :key="idx">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-500" x-text="'Item #' + (idx + 1)"></span>
                            <button type="button" @click="removeRow(idx)" x-show="rows.length > 1"
                                    class="text-xs text-rose-600 hover:text-rose-800 font-medium">Remove</button>
                        </div>
                        <div class="grid sm:grid-cols-3 gap-3">
                            <input type="text" :name="`schedule[${idx}][time]`" x-model="row.time" placeholder="08:00 AM"
                                   class="rounded-lg border border-slate-300 px-3 py-2 text-xs bg-white">
                            <input type="text" :name="`schedule[${idx}][title_km]`" x-model="row.title_km" placeholder="Title (Khmer)"
                                   class="rounded-lg border border-slate-300 px-3 py-2 text-xs bg-white">
                            <input type="text" :name="`schedule[${idx}][title_en]`" x-model="row.title_en" placeholder="Title (English)"
                                   class="rounded-lg border border-slate-300 px-3 py-2 text-xs bg-white">
                        </div>
                        <div class="grid sm:grid-cols-2 gap-3">
                            <input type="text" :name="`schedule[${idx}][desc_km]`" x-model="row.desc_km" placeholder="Description (Khmer)"
                                   class="rounded-lg border border-slate-300 px-3 py-2 text-xs bg-white">
                            <input type="text" :name="`schedule[${idx}][desc_en]`" x-model="row.desc_en" placeholder="Description (English)"
                                   class="rounded-lg border border-slate-300 px-3 py-2 text-xs bg-white">
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Location, Music, KHQR & Gallery -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5 shadow-sm">
            <h2 class="font-bold text-base text-slate-900 border-b border-slate-100 pb-3">4. Venue, Music, KHQR &amp; Gallery Uploads</h2>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Venue / Location Name (Khmer) *</label>
                    <input type="text" name="location_name" value="{{ old('location_name', $event->location_name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Venue / Location Name (English)</label>
                    <input type="text" name="parents[location_name_en]" value="{{ old('parents.location_name_en', $parents['location_name_en'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Google Maps URL</label>
                    <input type="url" name="map_url" value="{{ old('map_url', $event->map_url) }}" placeholder="https://maps.google.com/?q=..."
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Music URL or Upload Audio</label>
                    <input type="text" name="music_url" value="{{ old('music_url', $event->music_url) }}" placeholder="/audio/khmer-wedding-melody.wav"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm mb-2">
                    <input type="file" name="music_upload" accept=".mp3,.wav,.ogg,.m4a" class="text-xs text-slate-600">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-6 pt-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">KHQR Image Upload (PNG/JPG/WEBP/SVG)</label>
                    <input type="file" name="khqr_upload" accept=".jpg,.jpeg,.png,.webp,.svg"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-amber-50 file:text-amber-900 file:font-semibold">
                    @if ($event->khqr_url)
                        <div class="mt-3 flex items-center gap-4">
                            <img src="{{ $event->khqr_url }}" alt="KHQR" class="w-24 h-28 object-contain rounded-xl border border-slate-200 bg-white p-1">
                            <label class="text-xs text-rose-600 flex items-center gap-1.5 cursor-pointer">
                                <input type="checkbox" name="remove_khqr" value="1">
                                <span>Remove current KHQR</span>
                            </label>
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Gallery Photos (Multiple)</label>
                    <input type="file" name="gallery_uploads[]" multiple accept=".jpg,.jpeg,.png,.webp,.svg"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-800 file:font-semibold">
                    @if (!empty($event->gallery_json))
                        <div class="mt-3 grid grid-cols-3 gap-2">
                            @foreach ($event->gallery_json as $path)
                                <div class="relative rounded-lg overflow-hidden border border-slate-200 bg-slate-50 p-1">
                                    <img src="{{ \App\Models\Event::resolveAssetUrl($path) }}" alt="Gallery" class="w-full h-20 object-cover rounded">
                                    <label class="mt-1 flex items-center gap-1 text-[11px] text-rose-700 cursor-pointer">
                                        <input type="checkbox" name="remove_gallery[]" value="{{ $path }}">
                                        <span>Delete</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between gap-4">
            <button type="submit"
                    class="px-7 py-3 rounded-xl bg-[#6B0F1A] hover:bg-[#520A13] text-amber-100 font-semibold text-sm shadow transition">
                {{ $isEdit ? 'Save Changes' : 'Create E-Invitation' }}
            </button>
        </div>
    </form>

    @if ($isEdit)
        <form method="POST" action="{{ route('admin.events.destroy', $event) }}"
              onsubmit="return confirm('Delete this event and all its guests?');"
              class="pt-4 border-t border-slate-200 flex justify-end">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">
                Delete Event Permanently
            </button>
        </form>
    @endif
</div>
@endsection
