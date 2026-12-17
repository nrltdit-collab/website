<?php

namespace App\Support\Concerns;

use Spatie\Responsecache\Facades\ResponseCache;

trait FlushesResponseCache
{
    /**
     * Flush the whole response cache whenever a model row is written or
     * removed, so public pages never serve stale content after dashboard
     * edits or seeding.
     */
    public static function bootFlushesResponseCache(): void
    {
        static::saved(static fn () => ResponseCache::clear());
        static::deleted(static fn () => ResponseCache::clear());
    }
}
