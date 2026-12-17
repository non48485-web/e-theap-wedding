<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'template_id',
        'slug',
        'title_km',
        'title_en',
        'event_date',
        'groom_name',
        'bride_name',
        'parents_json',
        'schedule_json',
        'location_name',
        'map_url',
        'music_url',
        'khqr_image',
        'gallery_json',
        'is_published',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'parents_json' => 'array',
            'schedule_json' => 'array',
            'gallery_json' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Event owner.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Invitation visual template.
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    /**
     * Invited guests and RSVPs.
     */
    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    /**
     * Resolve a public URL for any stored or external asset path.
     */
    public static function resolveAssetUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return Storage::url($path);
    }

    /**
     * Public URL for the KHQR image.
     */
    public function getKhqrUrlAttribute(): ?string
    {
        return self::resolveAssetUrl($this->khqr_image);
    }

    /**
     * Public URLs for all gallery images.
     *
     * @return list<string>
     */
    public function getGalleryUrlsAttribute(): array
    {
        $items = is_array($this->gallery_json) ? $this->gallery_json : [];

        return array_values(array_filter(array_map(
            fn (?string $path) => self::resolveAssetUrl($path),
            $items
        )));
    }

    /**
     * Public URL for background music audio.
     */
    public function getMusicSourceUrlAttribute(): ?string
    {
        return self::resolveAssetUrl($this->music_url);
    }

    /**
     * English groom name with fallback to primary groom_name.
     */
    public function getGroomNameEnAttribute(): string
    {
        $parents = is_array($this->parents_json) ? $this->parents_json : [];

        return trim((string) ($parents['groom_name_en'] ?? '')) ?: $this->groom_name;
    }

    /**
     * English bride name with fallback to primary bride_name.
     */
    public function getBrideNameEnAttribute(): string
    {
        $parents = is_array($this->parents_json) ? $this->parents_json : [];

        return trim((string) ($parents['bride_name_en'] ?? '')) ?: $this->bride_name;
    }

    /**
     * English location name with fallback to primary location_name.
     */
    public function getLocationNameEnAttribute(): string
    {
        $parents = is_array($this->parents_json) ? $this->parents_json : [];

        return trim((string) ($parents['location_name_en'] ?? '')) ?: $this->location_name;
    }

    /**
     * Bilingual parent field helper.
     */
    public function parentValue(string $key, string $fallback = ''): string
    {
        $parents = is_array($this->parents_json) ? $this->parents_json : [];

        return trim((string) ($parents[$key] ?? '')) ?: $fallback;
    }

    /**
     * Convert a guest name to a URL-friendly underscore segment.
     */
    public static function formatGuestSegment(string $name): string
    {
        return (string) preg_replace('/\s+/u', '_', trim($name));
    }

    /**
     * Decode an underscore/percent-encoded guest segment back to a display name.
     */
    public static function decodeGuestSegment(string $segment): string
    {
        return trim((string) preg_replace('/_+/u', ' ', rawurldecode($segment)));
    }

    /**
     * Public invitation base URL or event-scoped path-based guest URL.
     */
    public function publicUrl(?string $guestName = null): string
    {
        $base = url('/' . $this->slug);

        if ($guestName !== null && trim($guestName) !== '') {
            return $base . '/' . rawurlencode(self::formatGuestSegment($guestName));
        }

        return $base;
    }

    /**
     * Short root path guest URL (e.g. /លោកបងធ្មេញស្អាត_Yen_Vannon).
     */
    public function shortRootGuestUrl(string $guestName): string
    {
        return url('/' . rawurlencode(self::formatGuestSegment($guestName)));
    }

    /**
     * Google Calendar "Save the Date" URL.
     */
    public function googleCalendarUrl(): string
    {
        $start = $this->event_date->copy()->utc()->format('Ymd\THis\Z');
        $end = $this->event_date->copy()->addHours(4)->utc()->format('Ymd\THis\Z');
        $text = trim($this->title_km . ' ' . $this->groom_name . ' & ' . $this->bride_name);

        return 'https://calendar.google.com/calendar/render?' . http_build_query([
            'action' => 'TEMPLATE',
            'text' => $text,
            'dates' => "{$start}/{$end}",
            'location' => $this->location_name,
        ]);
    }
}
