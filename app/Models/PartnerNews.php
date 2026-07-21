<?php

namespace App\Models;

use App\Models\Concerns\BelongsToDomain;
use App\Models\Concerns\ClearsDomainCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PartnerNews extends Model implements HasMedia
{
    use BelongsToDomain, ClearsDomainCache, HasFactory, InteractsWithMedia;

    protected static array $cacheTags = ['partner-news', 'search'];

    protected $fillable = [
        'domain_slug',
        'company_name',
        'title',
        'subtitle',
        'slug',
        'content',
        'status',
        'published_at',
        'featured',
        'user_id',
    ];

    protected $casts = [
        'status' => 'string',
        'published_at' => 'datetime',
        'featured' => 'bool',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (PartnerNews $partnerNews) {
            if ($partnerNews->featured && $partnerNews->isDirty('featured')) {
                static::where('id', '!=', $partnerNews->id)
                    ->where('featured', true)
                    ->where('domain_slug', $partnerNews->domain_slug)
                    ->update(['featured' => false]);
            }
        });
    }

    public static function setFeatured(int $id): void
    {
        DB::transaction(function () use ($id) {
            $partnerNews = static::find($id);
            if (! $partnerNews) {
                return;
            }
            static::where('domain_slug', $partnerNews->domain_slug)->update(['featured' => false]);
            static::where('id', $id)->update(['featured' => true]);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
