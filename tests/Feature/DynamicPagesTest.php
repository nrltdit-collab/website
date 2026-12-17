<?php

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Setting::flush();
    Setting::query()->delete();
});

it('renders every dynamic page from its data-driven view', function () {
    foreach (['/about', '/privacy', '/terms', '/estimator', '/offers'] as $path) {
        $this->get($path)->assertOk();
    }

    foreach (['business-line-of-credit', 'equipment-financing', 'long-term-business-loans', 'merchant-cash-advance', 'sba-loans', 'working-capital-loan'] as $slug) {
        \App\Models\FundingOption::create([
            'slug' => $slug,
            'name' => ucwords(str_replace('-', ' ', $slug)),
            'content' => [],
            'published' => true,
        ]);
        $this->get("/funding-options/{$slug}")->assertOk();
    }

    foreach (['auto-gas', 'construction', 'consulting', 'healthcare', 'landscaping', 'restaurants', 'retail', 'transportation'] as $slug) {
        \App\Models\Industry::create([
            'slug' => $slug,
            'name' => ucwords(str_replace('-', ' ', $slug)),
            'content' => [],
            'published' => true,
        ]);
        $this->get("/industries/{$slug}")->assertOk();
    }
});

it('renders shared-template copy from the per-page models', function () {
    \App\Models\FundingOption::create([
        'slug' => 'sba-loans',
        'name' => 'SBA Loan Programs',
        'content' => ['badge' => 'Partner Network'],
        'published' => true,
    ]);

    $this->get('/funding-options/sba-loans')
        ->assertOk()
        ->assertSee('SBA Loan Programs')
        ->assertSee('Partner Network');

    $this->get('/about')
        ->assertOk()
        ->assertSee('Our Story');
});

it('renders funding pages from the model and its related links', function () {
    \App\Models\FundingOption::create([
        'slug' => 'working-capital-loan',
        'name' => 'Working Capital Loan',
        'meta_title' => 'Working Capital Loan | Fresh Meta Title',
        'meta_description' => 'Fresh description.',
        'content' => [
            'hero_title' => 'Custom hero title',
            'badge' => 'Fresh Partner Badge',
            'rel_key1' => 'merchant-cash-advance',
            'rel_name1' => 'Merchant Cash Advance',
        ],
        'published' => true,
    ]);

    $this->get('/funding-options/working-capital-loan')
        ->assertOk()
        ->assertSee('Custom hero title')
        ->assertSee('Fresh Partner Badge')
        ->assertSee('Fresh Meta Title')
        ->assertSee('/funding-options/merchant-cash-advance', false);
});

it('hides unpublished funding pages', function () {
    \App\Models\FundingOption::create([
        'slug' => 'working-capital-loan',
        'name' => 'Working Capital Loan',
        'content' => [],
        'published' => false,
    ]);

    $this->get('/funding-options/working-capital-loan')->assertNotFound();
});

it('renders industry pages from the model and its related links', function () {
    \App\Models\Industry::create([
        'slug' => 'restaurants',
        'name' => 'Restaurants',
        'meta_title' => 'Restaurants | Fresh Meta Title',
        'meta_description' => 'Fresh description.',
        'content' => [
            'hero_title' => 'Fresh Restaurants Copy',
            'rel_key1' => 'construction',
        ],
        'published' => true,
    ]);

    $this->get('/industries/restaurants')
        ->assertOk()
        ->assertSee('Fresh Restaurants Copy')
        ->assertSee('Fresh Meta Title')
        ->assertSee('/industries/construction', false);
});

it('creates and publishes a funding option from the dashboard form', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('funding-options.store'), [
            'published' => 1,
            'data' => [
                'name' => 'Invoice Financing',
                'slug' => 'invoice-financing',
                'meta_title' => 'Invoice Financing | Trust Bridge Funding',
                'meta_desc' => 'Turn invoices into working capital.',
                'card_title' => 'Invoice Financing',
                'hero_title' => 'Invoice hero title',
            ],
        ])
        ->assertRedirect(route('funding-options.edit', \App\Models\FundingOption::query()->where('slug', 'invoice-financing')->firstOrFail()))
        ->assertSessionMissing('errors');

    $this->get('/funding-options/invoice-financing')
        ->assertOk()
        ->assertSee('Invoice hero title')
        ->assertSee('Invoice Financing | Trust Bridge Funding');
});

it('renders the sectioned create forms with correctly named fields', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('funding-options.create'))
        ->assertOk()
        ->assertSee('name="data[name]"', false)
        ->assertSee('name="data[slug]"', false)
        ->assertSee('name="data[s008]"', false)
        ->assertSee('name="data[faq_q1]"', false);

    $this->actingAs($user)->get(route('industries.create'))
        ->assertOk()
        ->assertSee('name="data[name]"', false)
        ->assertSee('name="data[card_title]"', false)
        ->assertSee('name="data[rel_key1]"', false);
});

it('creates and publishes an industry from the dashboard form', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('industries.store'), [
            'published' => 1,
            'data' => [
                'name' => 'Fitness Studios',
                'slug' => 'fitness-studios',
                'meta_title' => 'Fitness Studios | Trust Bridge Funding',
                'meta_desc' => 'Growth capital for gyms.',
                'card_title' => 'Fitness',
                'hero_title' => 'Fitness hero title',
            ],
        ])
        ->assertRedirect(route('industries.edit', \App\Models\Industry::query()->where('slug', 'fitness-studios')->firstOrFail()))
        ->assertSessionMissing('errors');

    $this->get('/industries/fitness-studios')
        ->assertOk()
        ->assertSee('Fitness hero title')
        ->assertSee('Fitness Studios | Trust Bridge Funding');
});

it('reflects edited unique-page settings on the page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'group' => 'page_privacy',
            'settings' => settingsPayload([
                'page_privacy_meta_title' => 'Privacy | Fresh Title',
            ]),
        ])
        ->assertRedirect(route('settings.group', 'page_privacy'))
        ->assertSessionMissing('errors');

    $this->get('/privacy')
        ->assertOk()
        ->assertSee('Privacy | Fresh Title');
});

it('keeps the prequal form area of funding pages static', function () {
    $this->get('/funding-options/sba-loans')
        ->assertOk()
        ->assertSee('Business Legal Name', false)
        ->assertSee('name="_token"', false);
});
