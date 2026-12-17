<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Template extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'category',
        'blade_view',
        'price',
        'badge',
        'accent_color',
        'preview_image',
        'description_km',
        'description_en',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    /**
     * Events using this template.
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Resolve a displayable URL for the template preview image.
     */
    public function getPreviewUrlAttribute(): string
    {
        if (! $this->preview_image) {
            return '/images/templates/royal-khmer.svg';
        }

        if (Str::startsWith($this->preview_image, ['http://', 'https://', '/'])) {
            return $this->preview_image;
        }

        return Storage::url($this->preview_image);
    }
}
