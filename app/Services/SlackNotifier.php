<?php

namespace App\Services;

use App\Models\ContactSubmission;
use App\Models\PreQualificationSubmission;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SlackNotifier
{
    /**
     * Send a pre-qualification submission notification to Slack.
     */
    public function sendPreQualification(PreQualificationSubmission $submission): bool
    {
        $lines = [
            '*New 60-Second Eligibility Check Submission*',
            '• *Name:* '.$this->escapeMrkdwn($submission->full_name),
            '• *Business:* '.$this->escapeMrkdwn($submission->business_name).' ('.$this->escapeMrkdwn($submission->entity_type).')',
            '• *Email:* '.$this->escapeMrkdwn($submission->email),
            '• *Phone:* '.$this->escapeMrkdwn($submission->phone),
            '• *Funding Needed:* '.$this->escapeMrkdwn($submission->amount),
            '• *Purpose:* '.$this->escapeMrkdwn($submission->purpose),
            '• *Monthly Revenue:* '.$this->escapeMrkdwn($submission->monthly_revenue),
            '• *Time in Business:* '.$this->escapeMrkdwn($submission->time_in_business),
            '• *Credit Score:* '.$this->escapeMrkdwn($submission->credit_score),
            '• *Industry:* '.$this->escapeMrkdwn($submission->industry),
        ];

        if ($submission->estimated_range) {
            $lines[] = '• *Estimated Range:* '.$this->escapeMrkdwn($submission->estimated_range);
        }

        if ($submission->recommended_program) {
            $lines[] = '• *Recommended Program:* '.$this->escapeMrkdwn($submission->recommended_program);
        }

        if ($submission->source_url) {
            $lines[] = '• *Source Page:* '.$this->escapeMrkdwn($submission->source_url);
        }

        return $this->postPayload([
            'text' => implode("\n", $lines),
        ]);
    }

    /**
     * Send a contact form submission notification to Slack.
     */
    public function sendContact(ContactSubmission $submission): bool
    {
        $lines = [
            '*New Contact Form Message*',
            '• *Name:* '.$this->escapeMrkdwn($submission->name),
            '• *Email:* '.$this->escapeMrkdwn($submission->email),
            '• *Phone:* '.$this->escapeMrkdwn($submission->phone ?: 'N/A'),
            '• *Message:* '.$this->escapeMrkdwn($submission->message),
        ];

        if ($submission->source_url) {
            $lines[] = '• *Source Page:* '.$this->escapeMrkdwn($submission->source_url);
        }

        return $this->postPayload([
            'text' => implode("\n", $lines),
        ]);
    }

    /**
     * Escape Slack mrkdwn control characters in user-supplied text.
     */
    protected function escapeMrkdwn(string $value): string
    {
        return str_replace(['&', '<', '>'], ['&amp;', '&lt;', '&gt;'], $value);
    }

    /**
     * Post a JSON payload to the configured Slack incoming webhook.
     *
     * @param  array<string, mixed>  $payload
     */
    protected function postPayload(array $payload): bool
    {
        $webhookUrl = config('services.slack.webhook_url');

        if (! is_string($webhookUrl) || $webhookUrl === '') {
            return false;
        }

        try {
            $response = Http::timeout(5)->post($webhookUrl, $payload);

            if ($response->failed()) {
                Log::warning('Slack webhook request failed.', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (Throwable $exception) {
            Log::warning('Slack webhook request threw an exception.', [
                'message' => $exception->getMessage(),
            ]);

            return false;
        }
    }
}
