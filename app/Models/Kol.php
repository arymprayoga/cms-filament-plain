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

class Kol extends Model implements HasMedia
{
    use BelongsToDomain, ClearsDomainCache, HasFactory, InteractsWithMedia;

    protected static array $cacheTags = ['kols', 'search'];

    protected $fillable = [
        'domain_slug',
        'judul',
        'slug',
        'video',
        'caption',
        'featured',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'featured' => 'bool',
        'is_active' => 'bool',
        'sort_order' => 'int',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (Kol $kol): void {
            if ($kol->featured && $kol->isDirty('featured')) {
                $featuredCount = static::where('id', '!=', $kol->id)
                    ->where('featured', true)
                    ->where('domain_slug', $kol->domain_slug)
                    ->count();

                if ($featuredCount >= 4) {
                    $oldestFeatured = static::where('id', '!=', $kol->id)
                        ->where('featured', true)
                        ->where('domain_slug', $kol->domain_slug)
                        ->oldest()
                        ->first();

                    if ($oldestFeatured) {
                        $oldestFeatured->update(['featured' => false]);
                    }
                }
            }
        });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('thumbnail')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif']);

        $this->addMediaCollection('video')
            ->singleFile()
            ->acceptsMimeTypes(['video/mp4', 'video/webm', 'video/avi', 'video/quicktime', 'image/gif']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->fit(Fit::Contain, 150, 150)
            ->performOnCollections('thumbnail');
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('thumbnail');
    }

    public function getVideoFileUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('video');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
