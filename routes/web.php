<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormSubmissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;
use Spatie\Honeypot\ProtectAgainstSpam;
use Spatie\ResponseCache\Middlewares\CacheResponse;

/*
|--------------------------------------------------------------------------
| Trust Bridge Funding frontend routes
|--------------------------------------------------------------------------
| All frontend endpoints use clean, extension-free URLs.
*/
Route::view('/', 'frontend.index')->name('frontend.home')->middleware(CacheResponse::class);

Route::view('/about', 'frontend.about', ['seoTitle' => 'About Us | Trust Bridge Funding', 'seoDescription' => 'Learn how Trust Bridge Funding underwrites commercial capital on cash flow — $3B+ facilitated for 55,000+ U.S. businesses with decisions in as little as 2 hours.'])->name('frontend.about')->middleware(CacheResponse::class);

Route::view('/contact', 'frontend.contact', ['seoTitle' => 'Contact Us | Trust Bridge Funding', 'seoDescription' => "Contact Trust Bridge Funding's underwriting desk at (844) 501-8662 or funding@trustbridgefunding.com. Advisors available Mon–Fri, 8:30 AM – 7:00 PM EST."])->name('frontend.contact')->middleware(CacheResponse::class);
Route::view('/estimator', 'frontend.estimator', ['seoTitle' => 'Funding Capacity Estimator | Trust Bridge Funding', 'seoDescription' => 'Estimate your business borrowing capacity from monthly revenue and time in business. Cash-flow based ranges with no generic rates — get a tailored offer in ~2 hours.'])->name('frontend.estimator')->middleware(CacheResponse::class);
Route::view('/faq', 'frontend.faq', ['seoTitle' => 'Frequently Asked Questions | Trust Bridge Funding', 'seoDescription' => 'Answers about eligibility, soft credit pulls, required documents, funding timelines, and how Trust Bridge cash-flow underwriting works.'])->name('frontend.faq')->middleware(CacheResponse::class);
Route::view('/offers', 'frontend.offers', ['seoTitle' => 'Priority Funding Review | Trust Bridge Funding', 'seoDescription' => 'Request a priority business funding review and compare tailored funding options. Free eligibility check, soft inquiry, no obligation to accept.', 'minimalChrome' => true])->name('frontend.offers')->middleware(CacheResponse::class);
Route::view('/privacy', 'frontend.privacy', ['seoTitle' => 'Privacy Policy | Trust Bridge Funding', 'seoDescription' => 'How Trust Bridge Funding collects, uses, safeguards, and shares information submitted through this website.'])->name('frontend.privacy')->middleware(CacheResponse::class);
Route::view('/terms', 'frontend.terms', ['seoTitle' => 'Website Terms of Use | Trust Bridge Funding', 'seoDescription' => 'Terms that apply when you visit or use the Trust Bridge Funding website.'])->name('frontend.terms')->middleware(CacheResponse::class);
Route::get('/funding-options/{slug}', [\App\Http\Controllers\FundingOptionPageController::class, 'show'])->name('frontend.funding_options.show')->middleware(CacheResponse::class);
Route::get('/industries/{slug}', [\App\Http\Controllers\IndustryPageController::class, 'show'])->name('frontend.industries.show')->middleware(CacheResponse::class);
Route::get('/blog', [BlogController::class, 'index'])->name('frontend.blog.index')->middleware(CacheResponse::class);
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('frontend.blog.show')->middleware(CacheResponse::class);


Route::post('/prequal-submit', [FormSubmissionController::class, 'storePreQualification'])
    ->middleware([ProtectAgainstSpam::class, 'throttle:10,1'])
    ->name('frontend.prequal.store');
Route::post('/contact-submit', [FormSubmissionController::class, 'storeContact'])
    ->middleware([ProtectAgainstSpam::class, 'throttle:10,1'])
    ->name('frontend.contact.store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::get('/dashboard/settings/{group}', [SettingsController::class, 'show'])->name('settings.group');
    Route::post('/dashboard/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/dashboard/settings/clear-cache', [SettingsController::class, 'clearCache'])->name('settings.clear-cache');
    Route::post('/dashboard/settings/update-sitemap', [SettingsController::class, 'updateSitemap'])->name('settings.update-sitemap');

    Route::get('/dashboard/funding-options', [\App\Http\Controllers\FundingOptionController::class, 'index'])->name('funding-options.index');
    Route::get('/dashboard/funding-options/create', [\App\Http\Controllers\FundingOptionController::class, 'create'])->name('funding-options.create');
    Route::post('/dashboard/funding-options', [\App\Http\Controllers\FundingOptionController::class, 'store'])->name('funding-options.store');
    Route::get('/dashboard/funding-options/{fundingOption}/edit', [\App\Http\Controllers\FundingOptionController::class, 'edit'])->name('funding-options.edit');
    Route::put('/dashboard/funding-options/{fundingOption}', [\App\Http\Controllers\FundingOptionController::class, 'update'])->name('funding-options.update');
    Route::delete('/dashboard/funding-options/{fundingOption}', [\App\Http\Controllers\FundingOptionController::class, 'destroy'])->name('funding-options.destroy');
    Route::get('/dashboard/industries', [\App\Http\Controllers\IndustryController::class, 'index'])->name('industries.index');
    Route::get('/dashboard/industries/create', [\App\Http\Controllers\IndustryController::class, 'create'])->name('industries.create');
    Route::post('/dashboard/industries', [\App\Http\Controllers\IndustryController::class, 'store'])->name('industries.store');
    Route::get('/dashboard/industries/{industry}/edit', [\App\Http\Controllers\IndustryController::class, 'edit'])->name('industries.edit');
    Route::put('/dashboard/industries/{industry}', [\App\Http\Controllers\IndustryController::class, 'update'])->name('industries.update');
    Route::delete('/dashboard/industries/{industry}', [\App\Http\Controllers\IndustryController::class, 'destroy'])->name('industries.destroy');
    Route::get('/dashboard/blog', [BlogPostController::class, 'index'])->name('blog.index');
    Route::get('/dashboard/blog/create', [BlogPostController::class, 'create'])->name('blog.create');
    Route::post('/dashboard/blog', [BlogPostController::class, 'store'])->name('blog.store');
    Route::get('/dashboard/blog/{blogPost}/edit', [BlogPostController::class, 'edit'])->name('blog.edit');
    Route::put('/dashboard/blog/{blogPost}', [BlogPostController::class, 'update'])->name('blog.update');
    Route::delete('/dashboard/blog/{blogPost}', [BlogPostController::class, 'destroy'])->name('blog.destroy');
});

require __DIR__.'/auth.php';
