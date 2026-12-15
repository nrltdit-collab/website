<?php

use App\Models\ContactSubmission;
use App\Models\PreQualificationSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

it('saves pre-qualification submission to database and sends slack webhook', function () {
    Config::set('honeypot.enabled', false);
    Config::set('services.slack.webhook_url', 'https://hooks.slack.com/services/T000/B000/XXX');
    Http::fake(['*' => Http::response('ok', 200)]);

    $payload = [
        'amount' => '$50,000 – $100,000',
        'purpose' => 'Working Capital & Cash Flow',
        'time_in_business' => '2 – 5 Years',
        'monthly_revenue' => '$50,000 – $100,000',
        'credit_score' => '680 – 719',
        'entity_type' => 'LLC',
        'industry' => 'Retail & E-Commerce',
        'business_name' => '<b>Apex Logistics LLC</b>',
        'full_name' => 'Jordan Vance',
        'email' => 'jordan@apex.test',
        'phone' => '(555) 234-5678',
        'estimated_range' => '$50,000 – $250,000',
        'recommended_program' => 'Working Capital Loan / Line of Credit',
        'source_url' => 'http://localhost:8000/',
    ];

    $response = $this->postJson(route('frontend.prequal.store'), $payload);

    $response->assertCreated()
        ->assertJson(['success' => true]);

    $this->assertDatabaseHas('pre_qualification_submissions', [
        'business_name' => 'Apex Logistics LLC',
        'full_name' => 'Jordan Vance',
        'email' => 'jordan@apex.test',
        'amount' => '$50,000 – $100,000',
    ]);

    Http::assertSent(function ($request) {
        return $request->url() === 'https://hooks.slack.com/services/T000/B000/XXX'
            && str_contains($request['text'] ?? '', 'Apex Logistics LLC')
            && str_contains($request['text'] ?? '', 'Jordan Vance');
    });
});

it('validates pre-qualification submission payload', function () {
    Config::set('honeypot.enabled', false);

    $response = $this->postJson(route('frontend.prequal.store'), []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors([
            'amount',
            'purpose',
            'time_in_business',
            'monthly_revenue',
            'credit_score',
            'entity_type',
            'industry',
            'business_name',
            'full_name',
            'email',
            'phone',
        ]);
});

it('blocks spam submissions via spatie honeypot', function () {
    Config::set('honeypot.enabled', true);
    Config::set('honeypot.randomize_name_field_name', false);
    Http::fake();

    $response = $this->postJson(route('frontend.contact.store'), [
        'my_name' => 'bot-filled-this',
        'name' => 'Spam Bot',
        'email' => 'spam@bot.test',
        'message' => 'Buy cheap links',
    ]);

    $response->assertOk();
    expect($response->getContent())->toBe('');
    expect(ContactSubmission::count())->toBe(0);
    Http::assertNothingSent();
});

it('enforces cloudflare turnstile when configured', function () {
    Config::set('honeypot.enabled', false);
    Config::set('services.turnstile.site_key', 'site-key-123');
    Config::set('services.turnstile.secret_key', 'secret-key-456');
    Config::set('services.slack.webhook_url', 'https://hooks.slack.com/services/T000/B000/XXX');

    Http::fake([
        'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::sequence()
            ->push(['success' => false], 200)
            ->push(['success' => true], 200),
        'https://hooks.slack.com/*' => Http::response('ok', 200),
    ]);

    $payload = [
        'name' => 'Samira Rahman',
        'email' => 'samira@example.com',
        'message' => 'Checking Turnstile verification.',
    ];

    $this->postJson(route('frontend.contact.store'), [
        ...$payload,
        'cf-turnstile-response' => 'invalid-token',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['cf-turnstile-response']);

    expect(ContactSubmission::count())->toBe(0);

    $this->postJson(route('frontend.contact.store'), [
        ...$payload,
        'cf-turnstile-response' => 'valid-token',
    ])->assertCreated()
        ->assertJson(['success' => true]);

    expect(ContactSubmission::count())->toBe(1);
});

it('saves contact form submission to database and sends slack webhook', function () {
    Config::set('honeypot.enabled', false);
    Config::set('services.slack.webhook_url', 'https://hooks.slack.com/services/T000/B000/XXX');
    Http::fake(['*' => Http::response('ok', 200)]);

    $response = $this->postJson(route('frontend.contact.store'), [
        'name' => 'Samira Rahman',
        'phone' => '(555) 987-6543',
        'email' => 'samira@example.com',
        'message' => 'Interested in equipment financing options.',
        'source_url' => 'http://localhost:8000/contact',
    ]);

    $response->assertCreated()
        ->assertJson(['success' => true]);

    $this->assertDatabaseHas('contact_submissions', [
        'name' => 'Samira Rahman',
        'email' => 'samira@example.com',
    ]);

    Http::assertSent(function ($request) {
        return $request->url() === 'https://hooks.slack.com/services/T000/B000/XXX'
            && str_contains($request['text'] ?? '', 'Samira Rahman')
            && str_contains($request['text'] ?? '', 'Interested in equipment financing options.');
    });
});

it('disables public registration routes', function () {
    $this->get('/register')->assertNotFound();
    $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertNotFound();
});

it('includes security headers on responses', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
});

it('redirects unauthenticated users away from dashboard', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});

it('allows authenticated users to view saved submissions on dashboard', function () {
    $user = User::factory()->create();

    PreQualificationSubmission::create([
        'amount' => '$100,000+',
        'purpose' => 'Expansion & Marketing',
        'time_in_business' => '5+ Years',
        'monthly_revenue' => '$100,000+',
        'credit_score' => '720+',
        'entity_type' => 'S-Corp',
        'industry' => 'Construction',
        'business_name' => 'Summit Builders Inc',
        'full_name' => 'Alex Rivera',
        'email' => 'alex@summit.test',
        'phone' => '(555) 111-2222',
        'estimated_range' => '$100,000 – $600,000',
        'recommended_program' => 'Working Capital / Long-Term Business Loan',
    ]);

    ContactSubmission::create([
        'name' => 'Taylor Brooks',
        'phone' => '(555) 333-4444',
        'email' => 'taylor@brooks.test',
        'message' => 'Please call me regarding SBA loans.',
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Summit Builders Inc')
        ->assertSee('Alex Rivera')
        ->assertSee('Taylor Brooks')
        ->assertSee('Please call me regarding SBA loans.');
});
