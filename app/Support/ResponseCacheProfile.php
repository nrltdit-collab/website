<?php

namespace App\Support;

use Illuminate\Http\Request;
use Spatie\ResponseCache\CacheProfiles\CacheProfile;
use Symfony\Component\HttpFoundation\Response;

class ResponseCacheProfile implements CacheProfile
{
    /**
     * Master switch from config/responsecache.php.
     */
    public function enabled(Request $request): bool
    {
        return (bool) config('responsecache.enabled', true);
    }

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
     * Cached response lifetime in seconds.
     */
    public function cacheLifetimeInSeconds(Request $request): int
    {
        return (int) config('responsecache.cache.lifetime_in_seconds', 60 * 60 * 24);
    }

    /**
     * One shared cache for all anonymous visitors.
     */
    public function useCacheNameSuffix(Request $request): string
    {
        // Bust the cache automatically whenever the built assets change (new
        // vite build = new manifest hash) or the dev-server marker flips, so
        // pages cached with stale asset URLs are never served again. The
        // Turnstile state is part of the key too: cached pages must never
        // carry a contact form from before the captcha was enabled/disabled.
        $suffix = is_file(public_path('hot')) ? 'dev' : 'built';

        $manifest = public_path('build/manifest.json');
        if (is_file($manifest)) {
            $suffix .= '-' . substr((string) md5_file($manifest), 0, 12);
        } else {
            $suffix .= '-nomanifest';
        }

        $suffix .= '-ts' . substr((string) md5((string) config('services.turnstile.site_key')), 0, 6);

        return $suffix;
    }
}
