<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Property extends Model
{
    protected $fillable = [
        'development_id',
        'title',
        'slug',
        'description',
        'price',
        'address',
        'city',
        'unit_type',
        'status',
        'bedrooms',
        'bathrooms',
        'square_feet',
        'size_sqm',
        'year_built',
        'completion_date',
        'payment_plan',
        'brochure_url',
        'video_url',
        'key_features',
        'featured',
        'is_featured_development',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'bathrooms' => 'decimal:1',
        'size_sqm' => 'decimal:2',
        'featured' => 'boolean',
        'is_featured_development' => 'boolean',
    ];

    protected function keyFeatures(): Attribute
    {
        return Attribute::make(
            get: fn ($value): array => $this->parseKeyFeatures($value),
            set: function ($value): ?string {
                $features = $this->parseKeyFeatures($value);

                return $features === []
                    ? null
                    : json_encode($features, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            },
        );
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($property) {
            if (empty($property->slug)) {
                $property->slug = static::generateUniqueSlug($property->title);
            }
        });

        static::updating(function ($property) {
            if ($property->isDirty('title') && empty($property->slug)) {
                $property->slug = static::generateUniqueSlug($property->title);
            }
        });
    }

    protected static function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function development(): BelongsTo
    {
        return $this->belongsTo(Development::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('position')->orderBy('id');
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }

    public function primaryImage()
    {
        return $this->images()->first();
    }

    public function displayImageUrl(): ?string
    {
        $first = $this->relationLoaded('images')
            ? $this->images->first()
            : $this->images()->first();

        if ($first) {
            return $first->url();
        }

        return $this->fallbackImageUrl();
    }

    /**
     * Deterministic fallback from the development gallery, matching the original
     * property-card behaviour for listings without their own uploaded images.
     */
    public function fallbackImageUrl(): ?string
    {
        $development = $this->relationLoaded('development')
            ? $this->development
            : $this->development()->with('images')->first();

        $images = $development?->images ?? collect();

        if ($images->isEmpty()) {
            return null;
        }

        return $images[$this->id % $images->count()]->url();
    }

    /**
     * Normalises both legacy pipe/comma strings and stored JSON into a clean list.
     *
     * @return list<string>
     */
    private function parseKeyFeatures(mixed $value): array
    {
        if (is_array($value)) {
            $items = $value;
        } elseif (is_string($value) && trim($value) !== '') {
            $decoded = json_decode($value, true);
            $items = (json_last_error() === JSON_ERROR_NONE && is_array($decoded))
                ? $decoded
                : (preg_split('/[\r\n,|]+/', $value) ?: []);
        } else {
            $items = [];
        }

        $features = [];
        foreach ($items as $item) {
            if (! is_scalar($item)) {
                continue;
            }
            $item = trim((string) $item);
            if ($item !== '') {
                $features[] = $item;
            }
        }

        return array_values(array_unique($features));
    }
}
