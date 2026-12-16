<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormSubmissionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;
use Spatie\Honeypot\ProtectAgainstSpam;

/*
|--------------------------------------------------------------------------
| Trust Bridge Funding frontend routes
|--------------------------------------------------------------------------
| All frontend endpoints use clean, extension-free URLs.
*/
Route::view('/', 'frontend.index')->name('frontend.home');

Route::view('/about', 'frontend.about', ['seoTitle' => 'About Us | Trust Bridge Funding', 'seoDescription' => 'Learn how Trust Bridge Funding underwrites commercial capital on cash flow — $3B+ facilitated for 55,000+ U.S. businesses with decisions in as little as 2 hours.'])->name('frontend.about');
Route::view('/commercial-financing-disclosure', 'frontend.commercial-financing-disclosure', ['seoTitle' => 'Commercial Financing Disclosure | Trust Bridge Funding', 'seoDescription' => 'General information about commercial financing reviews, offers, and final terms.'])->name('frontend.commercial_financing_disclosure');
Route::view('/compliance', 'frontend.compliance', ['seoTitle' => 'Compliance & Legal | Trust Bridge Funding', 'seoDescription' => 'Privacy, website terms, commercial financing disclosures, and state notices.'])->name('frontend.compliance');
Route::view('/contact', 'frontend.contact', ['seoTitle' => 'Contact Us | Trust Bridge Funding', 'seoDescription' => "Contact Trust Bridge Funding's underwriting desk at (844) 501-8662 or funding@trustbridgefunding.com. Advisors available Mon–Fri, 8:30 AM – 7:00 PM EST."])->name('frontend.contact');
Route::view('/estimator', 'frontend.estimator', ['seoTitle' => 'Funding Capacity Estimator | Trust Bridge Funding', 'seoDescription' => 'Estimate your business borrowing capacity from monthly revenue and time in business. Cash-flow based ranges with no generic rates — get a tailored offer in ~2 hours.'])->name('frontend.estimator');
Route::view('/faq', 'frontend.faq', ['seoTitle' => 'Frequently Asked Questions | Trust Bridge Funding', 'seoDescription' => 'Answers about eligibility, soft credit pulls, required documents, funding timelines, and how Trust Bridge cash-flow underwriting works.'])->name('frontend.faq');
Route::view('/offers', 'frontend.offers', ['seoTitle' => 'Priority Funding Review | Trust Bridge Funding', 'seoDescription' => 'Request a priority business funding review and compare tailored funding options. Free eligibility check, soft inquiry, no obligation to accept.', 'minimalChrome' => true])->name('frontend.offers');
Route::view('/privacy', 'frontend.privacy', ['seoTitle' => 'Privacy Policy | Trust Bridge Funding', 'seoDescription' => 'How Trust Bridge Funding collects, uses, safeguards, and shares information submitted through this website.'])->name('frontend.privacy');
Route::view('/state-disclosures', 'frontend.state-disclosures', ['seoTitle' => 'State Disclosures | Trust Bridge Funding', 'seoDescription' => 'Important state-specific commercial financing notices and licensing information.'])->name('frontend.state_disclosures');
Route::view('/terms', 'frontend.terms', ['seoTitle' => 'Website Terms of Use | Trust Bridge Funding', 'seoDescription' => 'Terms that apply when you visit or use the Trust Bridge Funding website.'])->name('frontend.terms');
Route::view('/funding-options/business-line-of-credit', 'frontend.funding-options.business-line-of-credit', ['seoTitle' => 'Business Line of Credit | Trust Bridge Funding', 'seoDescription' => 'Qualify once for a revolving credit facility up to $300,000. Draw capital whenever an expense arises and pay only on the funds you utilize. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.funding_options.business_line_of_credit');
Route::view('/funding-options/equipment-financing', 'frontend.funding-options.equipment-financing', ['seoTitle' => 'Equipment Financing | Trust Bridge Funding', 'seoDescription' => 'Purchase or upgrade commercial machinery, vehicles, medical systems, or restaurant equipment without draining your operating cash reserves. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.funding_options.equipment_financing');
Route::view('/funding-options/long-term-business-loans', 'frontend.funding-options.long-term-business-loans', ['seoTitle' => 'Long-Term Business Loans | Trust Bridge Funding', 'seoDescription' => 'Built for established businesses with strong operating histories seeking multi-year capital for location build-outs, acquisitions, or major expansion. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.funding_options.long_term_business_loans');
Route::view('/funding-options/merchant-cash-advance', 'frontend.funding-options.merchant-cash-advance', ['seoTitle' => 'Merchant Cash Advance | Trust Bridge Funding', 'seoDescription' => 'Ideal for seasonal businesses or fluctuating card sales. Remittances flex naturally with your daily revenue so slower weeks never strain liquidity. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.funding_options.merchant_cash_advance');
Route::view('/funding-options/sba-loans', 'frontend.funding-options.sba-loans', ['seoTitle' => 'SBA Loan Programs | Trust Bridge Funding', 'seoDescription' => 'Streamlined access to SBA-backed financing through our institutional lending partners, helping qualified owners secure long-horizon capital. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.funding_options.sba_loans');
Route::view('/funding-options/working-capital-loan', 'frontend.funding-options.working-capital-loan', ['seoTitle' => 'Working Capital Loan | Trust Bridge Funding', 'seoDescription' => 'Fast lump-sum financing designed to stabilize cash flow, purchase bulk inventory, launch marketing, or cover immediate operational opportunities. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.funding_options.working_capital_loan');
Route::view('/industries/auto-gas', 'frontend.industries.auto-gas', ['seoTitle' => 'Business Funding for Auto & Gas | Trust Bridge Funding', 'seoDescription' => 'Auto repair shops and gas stations run on equipment and inventory — lifts, diagnostic tools, fuel, and convenience-store stock. Trust Bridge funding keeps your bays full and your pumps stocked. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.industries.auto_gas');
Route::view('/industries/construction', 'frontend.industries.construction', ['seoTitle' => 'Business Funding for Construction | Trust Bridge Funding', 'seoDescription' => 'Construction runs on timing — materials must be ordered before draws are released, and crews must be paid before milestones are billed. Trust Bridge funding bridges those gaps so projects never stall waiting on cash. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.industries.construction');
Route::view('/industries/consulting', 'frontend.industries.consulting', ['seoTitle' => 'Business Funding for Consulting & B2B | Trust Bridge Funding', 'seoDescription' => 'Consulting and B2B firms grow by hiring ahead of contract revenue. Trust Bridge funding lets you scale payroll, software, and delivery capacity while keeping full ownership of your business. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.industries.consulting');
Route::view('/industries/healthcare', 'frontend.industries.healthcare', ['seoTitle' => 'Business Funding for Healthcare | Trust Bridge Funding', 'seoDescription' => 'Healthcare businesses wait weeks for insurance reimbursements while payroll and supply costs hit weekly. Our funding structures bridge that cycle — and finance the diagnostic equipment that grows your practice. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.industries.healthcare');
Route::view('/industries/landscaping', 'frontend.industries.landscaping', ['seoTitle' => 'Business Funding for Landscaping | Trust Bridge Funding', 'seoDescription' => 'Landscaping revenue surges in spring and summer, then drops sharply in winter. Our funding helps you buy equipment and hire crews for the season, with structures that flex through the off-months. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.industries.landscaping');
Route::view('/industries/restaurants', 'frontend.industries.restaurants', ['seoTitle' => 'Business Funding for Restaurants | Trust Bridge Funding', 'seoDescription' => "Restaurants operate on thin margins and unpredictable daily revenue. Our cash-flow underwriting understands that — approving based on your actual deposits so you can fund equipment, build-outs, and seasonal staffing without a bank's rigid checklist. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours."])->name('frontend.industries.restaurants');
Route::view('/industries/retail', 'frontend.industries.retail', ['seoTitle' => 'Business Funding for Retail & E-Com | Trust Bridge Funding', 'seoDescription' => 'Retail lives and dies by inventory timing. Trust Bridge helps you stock up ahead of peak seasons, fund the marketing that drives traffic, and keep cash flowing through the quiet months in between. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.industries.retail');
Route::view('/industries/transportation', 'frontend.industries.transportation', ['seoTitle' => 'Business Funding for Transportation | Trust Bridge Funding', 'seoDescription' => 'From owner-operators to regional carriers, transportation businesses need capital that moves fast — for trucks, repairs, and the fuel reserves that keep loads moving. Our underwriting is built for freight cash flow. Get pre-qualified in 60 seconds with a soft credit pull only. Decisions in as little as 2 hours.'])->name('frontend.industries.transportation');
Route::view('/blog/business-funding-documents', 'frontend.blog.business-funding-documents', ['seoTitle' => 'Documents to Prepare for a Business Funding Review | Trust Bridge Funding Blog', 'seoDescription' => 'Get organized with a straightforward checklist before you speak with a funding specialist.'])->name('frontend.blog.business_funding_documents');
Route::view('/blog/cash-flow-planning', 'frontend.blog.cash-flow-planning', ['seoTitle' => 'Cash Flow Planning for Small Businesses | Trust Bridge Funding Blog', 'seoDescription' => 'A practical way to plan for uneven revenue, upcoming expenses, and the next stage of growth.'])->name('frontend.blog.cash_flow_planning');
Route::view('/blog/equipment-financing-guide', 'frontend.blog.equipment-financing-guide', ['seoTitle' => 'A Guide to Financing Business Equipment | Trust Bridge Funding Blog', 'seoDescription' => 'A practical checklist for assessing equipment purchases, financing structure, and operating impact.'])->name('frontend.blog.equipment_financing_guide');
Route::view('/blog', 'frontend.blog.index', ['seoTitle' => 'Business Funding Blog | Trust Bridge Funding', 'seoDescription' => 'Business owner guides on cash flow planning, working capital, equipment financing, and funding preparation.'])->name('frontend.blog.index');
Route::view('/blog/working-capital', 'frontend.blog.working-capital', ['seoTitle' => 'Working Capital: What Business Owners Should Know | Trust Bridge Funding Blog', 'seoDescription' => 'Learn what working capital can cover and how to prepare for a responsible funding review.'])->name('frontend.blog.working_capital');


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
});

require __DIR__.'/auth.php';
