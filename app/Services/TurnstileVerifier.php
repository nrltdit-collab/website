<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TurnstileVerifier
{
    private ?string $lastFailure = null;

    /**
     * Machine-readable reason of the last failed verification:
     * no-token | unreachable | rejected:<error-codes> | siteverify-http-<status>
     */
    public function lastFailure(): ?string
    {
        return $this->lastFailure;
    }

    /**
     * Human-readable message for the last failed verification.
     */
    public function failureMessage(): string
    {
        $reason = (string) $this->lastFailure;

        return match (true) {
            $reason === 'no-token' => 'Please complete the Cloudflare Turnstile check and try again.',
            $reason === 'unreachable' => 'The security check could not reach Cloudflare. Please try again in a moment.',
            str_starts_with($reason, 'rejected:') => 'Cloudflare rejected the security check (code: '.substr($reason, 9).'). Site owner: make sure this exact domain is listed in the Turnstile widget and the secret key matches the site key.',
            default => 'Security verification failed. Please try again.',
        };
    }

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
        $this->lastFailure = null;

        if (! $this->isEnabled()) {
            return true;
        }

        if (! is_string($token) || trim($token) === '') {
            $this->lastFailure = 'no-token';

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
                $this->lastFailure = 'siteverify-http-'.$response->status();

                return false;
            }

            $ok = (bool) $response->json('success', false);
            if (! $ok) {
                $codes = implode(',', array_map('strval', (array) $response->json('error-codes', [])));
                Log::warning('Cloudflare Turnstile rejected the token.', ['error_codes' => $codes]);
                $this->lastFailure = $codes !== '' ? 'rejected:'.$codes : 'rejected';
            }

            return $ok;
        } catch (Throwable $exception) {
            Log::warning('Cloudflare Turnstile verification threw an exception.', [
                'message' => $exception->getMessage(),
            ]);
            $this->lastFailure = 'unreachable';

            return false;
        }
    }
}
