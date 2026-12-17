<?php

use App\Support\ResponseCacheProfile;
use Spatie\ResponseCache\Hasher\DefaultHasher;
use Spatie\ResponseCache\Replacers\CsrfTokenReplacer;
use Spatie\ResponseCache\Serializers\JsonSerializer;

return [
    /*
     * Determine if the response cache should be enabled.
     */
    'enabled' => env('RESPONSE_CACHE_ENABLED', true),

    /*
     * The cache store used for responses + cache lifetime. Content edits
     * flush the cache automatically (App\Support\Concerns\FlushesResponseCache),
     * so a long lifetime is safe.
     */
    'cache' => [
        'store' => env('RESPONSE_CACHE_DRIVER', 'file'),
        'lifetime_in_seconds' => (int) env('RESPONSE_CACHE_LIFETIME', 60 * 60 * 24),
        'tag' => env('RESPONSE_CACHE_TAG', ''),
    ],

    /*
     * A page is cached after this many requests (per cache key).
     */
    'minimum_requests' => [
        'count' => (int) env('RESPONSE_CACHE_MINIMUM_REQUESTS', 1),
        'lifetime_in_seconds' => (int) env('RESPONSE_CACHE_MINIMUM_REQUESTS_LIFETIME', 60 * 60 * 24),
        'store' => env('RESPONSE_CACHE_MINIMUM_REQUESTS_STORE'),
    ],

    /*
     * Requests containing these headers/values bypass the cache entirely.
     */
    'bypass' => [
        'header_name' => env('CACHE_BYPASS_HEADER_NAME'),
        'header_value' => env('CACHE_BYPASS_HEADER_VALUE'),
    ],

    /*
     * Debug headers showing cache status.
     */
    'debug' => [
        'enabled' => env('APP_DEBUG', false),
        'cache_time_header_name' => 'X-Cache-Time',
        'cache_status_header_name' => 'X-Cache-Status',
        'cache_age_header_name' => 'X-Cache-Age',
        'cache_key_header_name' => 'X-Cache-Key',
    ],

    /*
     * Tracking query parameters that do not create separate cache entries.
     */
    'ignored_query_parameters' => [
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
        'gclid',
        'fbclid',
    ],

    /*
     * Requests containing any of these headers bypass cache reads and writes.
     */
    'excluded_request_headers' => [
        'X-Livewire',
        'X-Livewire-Navigate',
        'X-Inertia',
    ],

    /*
     * The custom app profile caches anonymous page views only: no logged-in
     * users, no tests, only clean GET/HEAD responses.
     */
    'cache_profile' => ResponseCacheProfile::class,

    'hasher' => DefaultHasher::class,

    'serializer' => JsonSerializer::class,

    /*
     * Cached pages get per-visitor CSRF tokens replaced on the way out.
     */
    'replacers' => [
        CsrfTokenReplacer::class,
    ],
];
