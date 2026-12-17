<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\Responsecache\CacheProfiles\CacheProfile;

class ResponseCacheProfile implements CacheProfile
{
    /**
     * Only cache anonymous GET/HEAD page views. Logged-in users always see
     * fresh pages, and tests are never cached so they cannot leak between
     * test cases.
     */
    public function shouldCacheRequest(Request $request): bool
    {
        if (app()->runningUnitTests()) {
            return false;
        }

        if (! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return false;
        }

        if ($request->user() !== null) {
            return false;
        }

        if ($request->ajax() || $request->wantsJson()) {
            return false;
        }

        if ($request->hasSession() && $request->session()->has('status')) {
            return false;
        }

        return true;
    }

    /**
     * Only cache clean, successful page responses.
     */
    public function shouldCacheResponse(Response $response): bool
    {
        if (! $response->isSuccessful()) {
            return false;
        }

        return ! $response->headers->has('Set-Cookie');
    }

    /**
     * One shared cache for all anonymous visitors.
     */
    public function useCacheNameSuffix(Request $request): string
    {
        return '';
    }
}
