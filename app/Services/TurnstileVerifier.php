<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TurnstileVerifier
{
    /**
     * Determine whether Cloudflare Turnstile verification is enabled.
     */
    public function isEnabled(): bool
    {
        $siteKey = config('services.turnstile.site_key');
        $secretKey = config('services.turnstile.secret_key');

        return is_string($siteKey) && $siteKey !== ''
            && is_string($secretKey) && $secretKey !== '';
    }

    /**
     * Verify a Cloudflare Turnstile response token.
     */
    public function verify(?string $token, ?string $ipAddress = null): bool
    {
        if (! $this->isEnabled()) {
            return true;
        }

        if (! is_string($token) || trim($token) === '') {
            return false;
        }

        try {
            $payload = [
                'secret' => config('services.turnstile.secret_key'),
                'response' => $token,
            ];

            if (is_string($ipAddress) && $ipAddress !== '') {
                $payload['remoteip'] = $ipAddress;
            }

            $response = Http::asForm()
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', $payload);

            if ($response->failed()) {
                Log::warning('Cloudflare Turnstile verification HTTP failure.', [
                    'status' => $response->status(),
                ]);

                return false;
            }

            return (bool) $response->json('success', false);
        } catch (Throwable $exception) {
            Log::warning('Cloudflare Turnstile verification threw an exception.', [
                'message' => $exception->getMessage(),
            ]);

            return false;
        }
    }
}
