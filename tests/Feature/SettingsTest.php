<?php

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

/*
|-----------------------------------------------------------------------
| Settings isolation
|--------------------------------------------------------------------------
| Clear the Setting model's per-request static cache and wipe any rows
| so each test starts from schema defaults, regardless of how the
| database connection behaves between tests.
*/

beforeEach(function () {
    Setting::flush();
    Setting::query()->delete();
});

/**
 * Build a payload containing every required text setting.
 *
 * @param  array<string, string>  $overrides
 * @return array<string, string>
 */
function settingsPayload(array $overrides = []): array
{
    $settings = [];

    foreach (Setting::fields() as $key => $field) {
        if (($field['type'] ?? 'text') === 'image') {
            continue;
        }

        if ($field['required'] ?? false) {
            $settings[$key] = (string) ($field['default'] ?? '');
        }
    }

    return array_merge($settings, $overrides);
}

it('redirects guests away from the settings screen', function () {
    $this->get(route('settings.edit'))->assertRedirect(route('login'));

    $this->post(route('settings.update'), ['settings' => []])->assertRedirect(route('login'));
});

it('renders the settings hub for authenticated users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('settings.edit'))
        ->assertOk()
        ->assertSee('Site Settings')
        ->assertSee('Global settings')
        ->assertSee('Page content')
        ->assertSee('Branding & Header')
        ->assertSee('Homepage');
});

it('renders a focused settings section for a known group', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('settings.group', 'branding'))
        ->assertOk()
        ->assertSee('Header Logo')
        ->assertSee('Favicon')
        ->assertSee('name="group"', false);
});

it('404s on an unknown settings group', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('settings.group', 'does-not-exist'))
        ->assertNotFound();
});

it('saves only the posted settings group', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'settings' => settingsPayload(['site_name' => 'First Brand Name']),
        ])
        ->assertRedirect(route('settings.edit'));

    expect(Setting::value('site_name'))->toBe('First Brand Name');

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'group' => 'contact',
            'settings' => settingsPayload(['phone' => '(555) 222-3333']),
        ])
        ->assertRedirect(route('settings.group', 'contact'));

    expect(Setting::value('phone'))->toBe('(555) 222-3333')
        ->and(Setting::value('site_name'))->toBe('First Brand Name');
});

it('falls back to schema defaults when no rows exist', function () {
    expect(Setting::value('site_name'))->toBe('Trust Bridge Funding')
        ->and(Setting::value('phone'))->toBe('(844) 501-8662')
        ->and(Setting::value('hero_title'))->toBe('Get Pre-Qualified for [[$5K – $600K]] in 60 Seconds.')
        ->and(Setting::imageUrl('header_logo'))->toBeNull();
});

it('persists updated settings and reflects them on the homepage', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'settings' => settingsPayload([
                'site_name' => 'Summit Capital Partners',
                'hero_title' => 'Fresh Hero Headline',
                'phone' => '(555) 100-2000',
            ]),
        ])
        ->assertRedirect(route('settings.edit'))
        ->assertSessionHas('status', 'settings-updated');

    \App\Models\FundingOption::create([
        'slug' => 'working-capital-loan',
        'name' => 'Working Capital Loan',
        'card' => ['icon' => 'briefcase', 'badge' => 'Fast', 'title' => 'Dynamic Working Capital', 'desc' => 'Card copy.', 'b1' => 'a', 'b2' => 'b', 'b3' => 'c'],
        'content' => [],
        'published' => true,
    ]);

    expect(Setting::value('site_name'))->toBe('Summit Capital Partners')
        ->and(Setting::value('hero_title'))->toBe('Fresh Hero Headline')
        ->and(Setting::value('phone'))->toBe('(555) 100-2000');

    $this->get('/')
        ->assertOk()
        ->assertSee('Fresh Hero Headline')
        ->assertSee('(555) 100-2000')
        ->assertSee('Dynamic Working Capital');
});

it('persists page settings and reflects them on the contact page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'settings' => settingsPayload([
                'page_contact_hero_title' => 'Talk to a [[Capital Advisor]]',
                'page_contact_form_title' => 'Send a Secure Message',
                'trust_line' => 'Trusted by 42,000+ operators',
            ]),
        ])
        ->assertRedirect(route('settings.edit'))
        ->assertSessionHas('status', 'settings-updated');

    $this->get('/contact')
        ->assertOk()
        ->assertSee('Talk to a')
        ->assertSee('Send a Secure Message')
        ->assertSee('Trusted by 42,000+ operators');
});

it('persists faq page settings and reflects them on the faq page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'settings' => settingsPayload([
                'page_faq_hero_title' => 'Quick [[Answers]]',
                'faq_5_q' => 'Do you fund restaurants?',
                'cta_badge' => 'Limited-Time Offer',
            ]),
        ])
        ->assertRedirect(route('settings.edit'))
        ->assertSessionHas('status', 'settings-updated');

    $this->get('/faq')
        ->assertOk()
        ->assertSee('Quick')
        ->assertSee('Do you fund restaurants?')
        ->assertSee('Limited-Time Offer');
});

it('requires the mandatory settings to be filled', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'settings' => [
                'site_name' => '',
                'phone' => '',
                'email' => '',
                'hero_title' => '',
            ],
        ])
        ->assertSessionHasErrors([
            'settings.site_name',
            'settings.phone',
            'settings.email',
            'settings.hero_title',
        ]);

    expect(Setting::value('site_name'))->toBe('Trust Bridge Funding');
});

it('validates social link fields as urls', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'settings' => settingsPayload(['facebook' => 'not-a-url']),
        ])
        ->assertSessionHasErrors('settings.facebook');
});

it('uploads a header logo and reflects it on the homepage', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'settings' => settingsPayload(),
            'files' => [
                'header_logo' => UploadedFile::fake()->image('logo.png', 200, 80),
            ],
        ])
        ->assertRedirect(route('settings.edit'))
        ->assertSessionMissing('errors');

    $path = Setting::value('header_logo');

    expect($path)->not->toBeNull();
    Storage::disk('public')->assertExists($path);

    $this->get('/')
        ->assertOk()
        ->assertSee('/storage/'.$path, false);
});

it('removes an uploaded logo when the remove flag is sent', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $path = UploadedFile::fake()->image('old.png')->store('logos', 'public');
    Setting::setValue('header_logo', $path);

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'settings' => settingsPayload(),
            'remove' => ['header_logo' => '1'],
        ])
        ->assertRedirect(route('settings.edit'))
        ->assertSessionMissing('errors');

    expect(Setting::value('header_logo'))->toBeNull();
    Storage::disk('public')->assertMissing($path);
});

it('rejects non-image logo uploads', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'settings' => settingsPayload(),
            'files' => [
                'favicon' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
            ],
        ])
        ->assertSessionHasErrors('files.favicon');

    expect(Setting::value('favicon'))->toBeNull();
});

it('renders the gradient highlight and bold markers in homepage copy', function () {
    expect(Setting::titleWithHighlight('Get [[$5K]] now'))
        ->toContain('<span class="text-transparent bg-clip-text')
        ->toContain('$5K');

    expect(Setting::boldText('with **zero obligation** today'))
        ->toContain('<strong class="text-navy-950 font-semibold">zero obligation</strong>');

    expect(Setting::boldText('<script>alert(1)</script>'))->not->toContain('<script>');
});
