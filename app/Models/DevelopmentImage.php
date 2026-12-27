<?php

namespace App\Models;

use App\Support\ImageStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DevelopmentImage extends Model
{
    protected $fillable = [
        'development_id',
        'path',
        'position',
    ];

    protected function casts(): array
    {
        return ['position' => 'integer'];
    }

    public function development(): BelongsTo
    {
        return $this->belongsTo(Development::class);
    }

    public function url(): ?string
    {
        return app(ImageStore::class)->url($this->path);
    }
}
