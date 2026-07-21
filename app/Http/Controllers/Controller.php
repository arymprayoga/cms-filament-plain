<?php

namespace App\Http\Controllers;

use Illuminate\Cache\TaggableStore;
use Illuminate\Support\Facades\Cache;

abstract class Controller
{
    /**
     * Cache a value using cache tags if the store supports it,
     * otherwise fall back to plain cache.
     *
     * @param  array<int, string>  $tags
     * @param  int  $ttl  Time-to-live in seconds
     */
    protected function rememberWithTags(string $key, array $tags, int $ttl, \Closure $callback): mixed
    {
        if (Cache::getStore() instanceof TaggableStore) {
            return Cache::tags($tags)->remember($key, $ttl, $callback);
        }

        return Cache::remember($key, $ttl, $callback);
    }

    /**
     * Flush cache entries by tags if the store supports it.
     *
     * @param  array<int, string>  $tags
     */
    protected function forgetTags(array $tags): void
    {
        if (Cache::getStore() instanceof TaggableStore) {
            Cache::tags($tags)->flush();
        }
    }
}
