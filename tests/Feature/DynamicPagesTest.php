<?php

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    Setting::flush();
    Setting::query()->delete();
});

it('renders every dynamic page from its settings-driven view', function () {
    foreach (['/about', '/privacy', '/terms', '/estimator', '/offers'] as $path) {
        $this->get($path)->assertOk();
    }

    foreach (['business-line-of-credit', 'equipment-financing', 'long-term-business-loans', 'merchant-cash-advance', 'sba-loans', 'working-capital-loan'] as $slug) {
        $this->get("/funding-options/{$slug}")->assertOk();
    }

    foreach (['auto-gas', 'construction', 'consulting', 'healthcare', 'landscaping', 'restaurants', 'retail', 'transportation'] as $slug) {
        $this->get("/industries/{$slug}")->assertOk();
    }
});

it('renders shared-template copy from the per-page settings groups', function () {
    $this->get('/funding-options/sba-loans')
        ->assertOk()
        ->assertSee('SBA Loan Programs')
        ->assertSee('Partner Network');

    $this->get('/about')
        ->assertOk()
        ->assertSee('Our Story');
});

it('reflects edited funding-page settings on the shared template', function () {
    $user = User::factory()->create();

    $key = collect(Setting::fields())
        ->search(fn (array $f, string $k): bool => str_starts_with($k, 'fo_sba_loans_')
            && ($f['type'] ?? 'text') === 'text'
            && str_contains((string) ($f['default'] ?? ''), 'Partner Network'));

    expect($key)->not->toBeFalse();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'group' => 'fo_sba_loans',
            'settings' => settingsPayload([
                $key => 'Fresh Partner Badge',
                'fo_sba_loans_meta_title' => 'SBA Loans | Fresh Meta Title',
            ]),
        ])
        ->assertRedirect(route('settings.group', 'fo_sba_loans'))
        ->assertSessionMissing('errors');

    $this->get('/funding-options/sba-loans')
        ->assertOk()
        ->assertSee('Fresh Partner Badge')
        ->assertSee('Fresh Meta Title');
});

it('reflects edited industry-page settings on the shared template', function () {
    $user = User::factory()->create();

    $key = collect(Setting::fields())
        ->search(fn (array $f, string $k): bool => str_starts_with($k, 'ind_restaurants_')
            && ($f['type'] ?? 'text') === 'text'
            && str_contains((string) ($f['default'] ?? ''), 'Restaurants'));

    expect($key)->not->toBeFalse();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'group' => 'ind_restaurants',
            'settings' => settingsPayload([
                $key => 'Fresh Restaurants Copy',
            ]),
        ])
        ->assertRedirect(route('settings.group', 'ind_restaurants'))
        ->assertSessionMissing('errors');

    $this->get('/industries/restaurants')
        ->assertOk()
        ->assertSee('Fresh Restaurants Copy');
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
