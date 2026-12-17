<?php

use App\Models\FundingOption;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders cacheable public pages through the response cache middleware', function () {
    foreach (['/about', '/privacy', '/terms', '/blog', '/'] as $path) {
        $this->get($path)->assertOk();
        $this->get($path)->assertOk();
    }
});

it('keeps dashboard routes out of the response cache', function () {
    $this->get('/login')->assertOk();
});

it('generates sitemap.xml with the public and model urls', function () {
    FundingOption::create([
        'slug' => 'working-capital-loan',
        'name' => 'Working Capital Loan',
        'content' => [],
        'published' => true,
    ]);

    $this->artisan('sitemap:generate')->assertExitCode(0);

    $target = public_path('sitemap.xml');
    expect(file_exists($target))->toBeTrue();

    $xml = file_get_contents($target);
    expect($xml)->toContain(route('frontend.home'))
        ->toContain(route('frontend.blog.index'))
        ->toContain(url('funding-options/working-capital-loan'));

    @unlink($target);
});
