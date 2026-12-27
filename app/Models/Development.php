<?php

namespace App\Models;

use App\Support\ImageStore;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Development extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'developer',
        'tagline',
        'hero_description',
        'nav_description',
        'card_image',
        'hero_image',
        'is_active',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'position' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('position')->orderBy('id');
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function images(): HasMany
    {
        return $this->hasMany(DevelopmentImage::class)->orderBy('position')->orderBy('id');
    }

    public function cardImageUrl(): ?string
    {
        return app(ImageStore::class)->url($this->card_image);
    }

    public function heroImageUrl(): ?string
    {
        return app(ImageStore::class)->url($this->hero_image) ?? $this->cardImageUrl();
    }
}
