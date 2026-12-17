<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * List all events belonging to the authenticated user.
     */
    public function index(): View
    {
        $events = Event::with('template')
            ->withCount('guests')
            ->where('user_id', Auth::id())
            ->latest('id')
            ->get();

        return view('admin.events.index', [
            'events' => $events,
        ]);
    }

    /**
     * Show the form to create a new event.
     */
    public function create(): View
    {
        $templates = Template::orderBy('price')->get();

        return view('admin.events.form', [
            'event' => new Event([
                'is_published' => true,
                'music_url' => '/audio/khmer-wedding-melody.wav',
                'event_date' => now()->addMonths(2)->setTime(17, 0),
                'schedule_json' => [
                    [
                        'time' => '07:00 AM',
                        'title_km' => 'ពិធីហែជំនួន',
                        'title_en' => "Groom's Procession",
                        'desc_km' => 'ជួបជុំភ្ញៀវកិត្តិយស',
                        'desc_en' => 'Family and guest gathering.',
                    ],
                    [
                        'time' => '05:00 PM',
                        'title_km' => 'ពិធីពិសាភោជនាហារ',
                        'title_en' => 'Evening Wedding Banquet',
                        'desc_km' => 'ពិសាភោជនាហារពេលល្ងាច',
                        'desc_en' => 'Dinner reception & celebration.',
                    ],
                ],
            ]),
            'templates' => $templates,
            'isEdit' => false,
        ]);
    }

    /**
     * Store a newly created event.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateEvent($request);
        $data['user_id'] = Auth::id();
        $data['slug'] = $this->resolveSlug($data['slug'] ?? null, $data['title_en']);
        $data['parents_json'] = $this->extractParents($request);
        $data['schedule_json'] = $this->extractSchedule($request);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('khqr_upload')) {
            $data['khqr_image'] = $request->file('khqr_upload')->store('events/khqr', 'public');
        }

        if ($request->hasFile('music_upload')) {
            $data['music_url'] = $request->file('music_upload')->store('events/audio', 'public');
        }

        $gallery = [];
        if ($request->hasFile('gallery_uploads')) {
            foreach ($request->file('gallery_uploads') as $file) {
                $gallery[] = $file->store('events/gallery', 'public');
            }
        }
        $data['gallery_json'] = $gallery;

        $event = Event::create($data);

        return redirect()
            ->route('admin.events.edit', $event)
            ->with('status', __('Event created successfully!'));
    }

    /**
     * Show the form to edit an existing event.
     */
    public function edit(Event $event): View
    {
        abort_unless($event->user_id === Auth::id(), 403);

        $templates = Template::orderBy('price')->get();

        return view('admin.events.form', [
            'event' => $event,
            'templates' => $templates,
            'isEdit' => true,
        ]);
    }

    /**
     * Update an existing event.
     */
    public function update(Request $request, Event $event): RedirectResponse
    {
        abort_unless($event->user_id === Auth::id(), 403);

        $data = $this->validateEvent($request, $event);
        $data['slug'] = $this->resolveSlug($data['slug'] ?? null, $data['title_en'], $event->id);
        $data['parents_json'] = $this->extractParents($request);
        $data['schedule_json'] = $this->extractSchedule($request);
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('khqr_upload')) {
            $this->deleteStoredFileIfLocal($event->khqr_image);
            $data['khqr_image'] = $request->file('khqr_upload')->store('events/khqr', 'public');
        } elseif ($request->boolean('remove_khqr')) {
            $this->deleteStoredFileIfLocal($event->khqr_image);
            $data['khqr_image'] = null;
        }

        if ($request->hasFile('music_upload')) {
            $this->deleteStoredFileIfLocal($event->music_url);
            $data['music_url'] = $request->file('music_upload')->store('events/audio', 'public');
        }

        $existingGallery = is_array($event->gallery_json) ? $event->gallery_json : [];
        $toRemove = $request->input('remove_gallery', []);
        if (is_array($toRemove) && count($toRemove) > 0) {
            foreach ($toRemove as $removePath) {
                if (is_string($removePath)) {
                    $this->deleteStoredFileIfLocal($removePath);
                }
            }
            $existingGallery = array_values(array_diff($existingGallery, $toRemove));
        }

        if ($request->hasFile('gallery_uploads')) {
            foreach ($request->file('gallery_uploads') as $file) {
                $existingGallery[] = $file->store('events/gallery', 'public');
            }
        }

        $data['gallery_json'] = array_values($existingGallery);

        $event->update($data);

        return redirect()
            ->route('admin.events.edit', $event)
            ->with('status', __('Event updated successfully!'));
    }

    /**
     * Delete an event and its uploaded local files.
     */
    public function destroy(Event $event): RedirectResponse
    {
        abort_unless($event->user_id === Auth::id(), 403);

        $this->deleteStoredFileIfLocal($event->khqr_image);
        $this->deleteStoredFileIfLocal($event->music_url);
        foreach ((array) $event->gallery_json as $galleryItem) {
            if (is_string($galleryItem)) {
                $this->deleteStoredFileIfLocal($galleryItem);
            }
        }

        $event->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', __('Event deleted.'));
    }

    /**
     * Validate request fields for creating or updating an event.
     *
     * @return array<string, mixed>
     */
    private function validateEvent(Request $request, ?Event $event = null): array
    {
        return $request->validate([
            'template_id' => ['required', 'exists:templates,id'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('events', 'slug')->ignore($event?->id),
            ],
            'title_km' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'groom_name' => ['required', 'string', 'max:255'],
            'bride_name' => ['required', 'string', 'max:255'],
            'location_name' => ['required', 'string', 'max:255'],
            'map_url' => ['nullable', 'string', 'max:1000'],
            'music_url' => ['nullable', 'string', 'max:1000'],
            'khqr_upload' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
            'music_upload' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a', 'max:15360'],
            'gallery_uploads' => ['nullable', 'array'],
            'gallery_uploads.*' => ['file', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
        ]);
    }

    /**
     * Build the parents_json payload from form inputs.
     *
     * @return array<string, string>
     */
    private function extractParents(Request $request): array
    {
        $fields = [
            'groom_name_en',
            'bride_name_en',
            'location_name_en',
            'groom_father_km',
            'groom_father_en',
            'groom_mother_km',
            'groom_mother_en',
            'bride_father_km',
            'bride_father_en',
            'bride_mother_km',
            'bride_mother_en',
        ];

        $parents = [];
        $input = $request->input('parents', []);

        foreach ($fields as $field) {
            $parents[$field] = is_array($input) ? trim((string) ($input[$field] ?? '')) : '';
        }

        return $parents;
    }

    /**
     * Build clean schedule_json entries from dynamic form rows.
     *
     * @return list<array<string, string>>
     */
    private function extractSchedule(Request $request): array
    {
        $rows = $request->input('schedule', []);
        if (! is_array($rows)) {
            return [];
        }

        $cleaned = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $time = trim((string) ($row['time'] ?? ''));
            $titleKm = trim((string) ($row['title_km'] ?? ''));
            $titleEn = trim((string) ($row['title_en'] ?? ''));
            $descKm = trim((string) ($row['desc_km'] ?? ''));
            $descEn = trim((string) ($row['desc_en'] ?? ''));

            if ($time === '' && $titleKm === '' && $titleEn === '') {
                continue;
            }

            $cleaned[] = [
                'time' => $time ?: 'TBD',
                'title_km' => $titleKm ?: $titleEn,
                'title_en' => $titleEn ?: $titleKm,
                'desc_km' => $descKm,
                'desc_en' => $descEn,
            ];
        }

        return $cleaned;
    }

    /**
     * Generate a unique URL slug if none was explicitly provided.
     */
    private function resolveSlug(?string $providedSlug, string $fallbackTitle, ?int $ignoreId = null): string
    {
        $base = trim((string) $providedSlug) !== ''
            ? Str::slug($providedSlug)
            : Str::slug($fallbackTitle);

        if ($base === '') {
            $base = 'wedding-' . Str::lower(Str::random(6));
        }

        $candidate = $base;
        $counter = 2;

        while (
            Event::where('slug', $candidate)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base . '-' . $counter;
            $counter++;
        }

        return $candidate;
    }

    /**
     * Delete a file stored on the public disk without touching static /images or /audio samples.
     */
    private function deleteStoredFileIfLocal(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://', '/'])) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
