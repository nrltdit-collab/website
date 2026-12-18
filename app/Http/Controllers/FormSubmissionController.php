<?php

namespace App\Http\Controllers;

use App\Models\ContactSubmission;
use App\Models\PreQualificationSubmission;
use App\Services\SlackNotifier;
use App\Services\TurnstileVerifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FormSubmissionController extends Controller
{
    public function __construct(
        public SlackNotifier $slackNotifier,
        public TurnstileVerifier $turnstileVerifier,
    ) {}

    /**
     * Turnstile rejection with a reason the site owner can act on.
     */
    private function turnstileRejected(): JsonResponse
    {
        $reason = (string) $this->turnstileVerifier->lastFailure();
        $message = match (true) {
            $reason === 'no-token' => 'Please complete the Cloudflare Turnstile check and try again.',
            $reason === 'unreachable' => 'The security check could not reach Cloudflare. Please try again in a moment.',
            str_starts_with($reason, 'rejected:') => 'Cloudflare rejected the security check (code: '.substr($reason, 9).'). Site owner: make sure this exact domain is listed in the Turnstile widget and the secret key matches the site key.',
            default => 'Security verification failed. Please try again.',
        };

        return response()->json([
            'message' => $message,
            'errors' => [
                'cf-turnstile-response' => [$message],
            ],
        ], 422);
    }

    /**
     * Store a 60-second eligibility check submission and notify Slack.
     */
    public function storePreQualification(Request $request): JsonResponse
    {
        if (! $this->turnstileVerifier->verify($request->input('cf-turnstile-response'), $request->ip())) {
            return $this->turnstileRejected();
        }

        $validated = $request->validate([
            'amount' => ['required', 'string', 'max:120'],
            'purpose' => ['required', 'string', 'max:120'],
            'time_in_business' => ['required', 'string', 'max:120'],
            'monthly_revenue' => ['required', 'string', 'max:120'],
            'credit_score' => ['required', 'string', 'max:120'],
            'entity_type' => ['required', 'string', 'max:120'],
            'industry' => ['required', 'string', 'max:120'],
            'business_name' => ['required', 'string', 'max:180'],
            'full_name' => ['required', 'string', 'max:180'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['required', 'string', 'max:40'],
            'estimated_range' => ['nullable', 'string', 'max:180'],
            'recommended_program' => ['nullable', 'string', 'max:180'],
            'source_url' => ['nullable', 'url', 'max:500'],
        ]);

        $sanitized = $this->sanitizeStrings($validated);

        $submission = PreQualificationSubmission::create([
            ...$sanitized,
            'ip_address' => $request->ip(),
        ]);

        $this->slackNotifier->sendPreQualification($submission);

        return response()->json([
            'success' => true,
            'id' => $submission->id,
        ], 201);
    }

    /**
     * Store a contact form submission and notify Slack.
     */
    public function storeContact(Request $request): JsonResponse
    {
        if (! $this->turnstileVerifier->verify($request->input('cf-turnstile-response'), $request->ip())) {
            return $this->turnstileRejected();
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
            'source_url' => ['nullable', 'url', 'max:500'],
        ]);

        $sanitized = $this->sanitizeStrings($validated);

        $submission = ContactSubmission::create([
            ...$sanitized,
            'ip_address' => $request->ip(),
        ]);

        $this->slackNotifier->sendContact($submission);

        return response()->json([
            'success' => true,
            'id' => $submission->id,
        ], 201);
    }

    /**
     * Strip HTML tags and trim string fields before persistence.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function sanitizeStrings(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim(strip_tags($value));
            }
        }

        return $data;
    }
}
