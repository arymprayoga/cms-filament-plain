<?php

namespace App\Models;

use App\Models\Concerns\BelongsToDomain;
use App\Models\Concerns\ClearsDomainCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Milestone extends Model implements HasMedia
{
    use BelongsToDomain, ClearsDomainCache, HasFactory, InteractsWithMedia;

    protected static array $cacheTags = ['milestones', 'search'];

    protected $fillable = [
        'domain_slug',
        'title',
        'slug',
        'year',
        'description',
        'featured',
    ];

    protected $casts = [
        'featured' => 'bool',
        'year' => 'int',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (Milestone $milestone) {
            if ($milestone->featured && $milestone->isDirty('featured')) {
                static::where('id', '!=', $milestone->id)
                    ->where('featured', true)
                    ->where('domain_slug', $milestone->domain_slug)
                    ->update(['featured' => false]);
            }
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Contain, 150, 150);
    }

    public function getFeaturedImageUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('featured_image');
    }
}
