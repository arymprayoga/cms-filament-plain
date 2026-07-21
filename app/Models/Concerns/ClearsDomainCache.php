<?php

namespace App\Models\Concerns;

use Illuminate\Cache\TaggableStore;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

trait ClearsDomainCache
{
    /**
     * Boot the trait and register model event listeners.
     */
    public static function bootClearsDomainCache(): void
    {
        static::saved(function (self $model): void {
            $model->clearDomainCache();
        });

        static::deleted(function (self $model): void {
            $model->clearDomainCache();
        });

        $dispatcher = static::getEventDispatcher();
        if ($dispatcher) {
            $dispatcher->listen('eloquent.restored: '.static::class, function (self $model): void {
                $model->clearDomainCache();
            });
        }
    }

    /**
     * Clear the cache tags associated with this model's domain.
     */
    public function clearDomainCache(): void
    {
        if (! Cache::getStore() instanceof TaggableStore) {
            return;
        }

        $domainSlug = $this->domain_slug;

        if (! $domainSlug) {
            return;
        }

        $tags = property_exists(static::class, 'cacheTags') && is_array(static::$cacheTags ?? null)
            ? static::$cacheTags
            : [static::getCacheTag()];

        foreach ($tags as $tag) {
            Cache::tags(["api:v1:{$domainSlug}:{$tag}"])->flush();
        }
    }

    /**
     * Get the default cache tag for this model.
     */
    public static function getCacheTag(): string
    {
        if (property_exists(static::class, 'cacheTags') && count(static::$cacheTags) > 0) {
            return static::$cacheTags[0];
        }

        return Str::snake(Str::plural(class_basename(static::class)));
    }
}
