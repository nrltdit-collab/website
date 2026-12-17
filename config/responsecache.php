<?php

use App\Support\ResponseCacheProfile;

return [
    /*
     * Determine if the response cache should be enabled.
     */
    'enabled' => env('RESPONSECACHE_ENABLED', true),

    /*
     * The cache store where the response cache will be saved. Set to null to
     * use the application's default cache store.
     */
    'cache_store' => env('RESPONSECACHE_CACHE_STORE'),

    /*
     * The number of seconds until a cached response expires. Content edits
     * flush the cache automatically (see App\Support\Concerns\FlushesResponseCache),
     * so a long lifetime is safe.
     */
    'cache_lifetime_seconds' => env('RESPONSECACHE_CACHE_LIFETIME', 60 * 60 * 24),

    /*
     * This cache profile determines which requests should be cached. The app
     * profile only caches anonymous GET requests and skips unit tests.
     */
    'cache_profile' => ResponseCacheProfile::class,

    /*
     * This cache profile can be used to skip caching for specific routes.
     */
    'cache_profile_overrides' => [],

    /*
     * Set to false so browsers always revalidate: edits become visible on
     * reload as soon as the server-side cache is flushed.
     */
    'use_cache_headers' => false,

    /*
     * Add a `X-ResponseCache` header with the cache status (HIT/MISS).
     */
    'add_cache_time_header' => env('RESPONSECACHE_DEBUG_HEADER', false),

    /*
     * Flush the entire response cache when a user logs in or out.
     */
    'clear_on_login' => true,
];
