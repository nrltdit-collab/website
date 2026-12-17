<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the four starter blog articles.
     */
    public function run(): void
    {
        $posts = [
            [
                'slug' => 'cash-flow-planning',
                'title' => 'Cash Flow Planning for Small Businesses',
                'excerpt' => 'A practical way to plan for uneven revenue, upcoming expenses, and the next stage of growth.',
                'category' => 'Cash Flow',
                'read_time' => '5 min read',
                'image' => 'images/blog-cashflow-planning.webp',
                'body' => <<<'BODY'
<p>A clear view of cash flow helps owners make decisions before a tight week becomes an urgent problem. A simple forecast does not need to be complicated: start with the money expected in, the bills due out, and the timing between them.</p><h2>Build a short rolling forecast</h2><p>Map expected deposits and essential expenses across the next 8 to 13 weeks. Update the forecast weekly with actual results, and flag periods where payroll, inventory, rent, or vendor payments arrive before customer receipts.</p><h2>Plan for seasonality and timing gaps</h2><p>Look back at prior busy and slow periods. Identify recurring peaks, delayed receivables, and large annual costs. A timing gap is different from a business that is consistently unprofitable; understanding which one you face helps shape a sensible next step.</p><h2>Keep a cash cushion and prioritize</h2><p>Set a minimum operating reserve based on your regular expenses. Rank planned purchases by urgency and likely return, and avoid committing to a payment schedule that leaves too little room for ordinary fluctuations.</p><h2>When outside capital may help</h2><p>Financing may help bridge a temporary cycle or support an investment, but it adds an obligation. Compare the full written terms, payment timing, total repayment, and any fees against a realistic cash-flow forecast before accepting an offer.</p>
BODY,
                'takeaways' => 'Build a short rolling forecast
Plan for seasonality and timing gaps
Keep a cash cushion and prioritize',
                'seo_title' => 'Cash Flow Planning for Small Businesses | Trust Bridge Funding Blog',
                'seo_description' => 'A practical way to plan for uneven revenue, upcoming expenses, and the next stage of growth.',
                'published' => true,
            ],
            [
                'slug' => 'working-capital',
                'title' => 'Working Capital: What Business Owners Should Know',
                'excerpt' => 'Learn what working capital can cover and how to prepare for a responsible funding review.',
                'category' => 'Funding Basics',
                'read_time' => '5 min read',
                'image' => 'images/blog-owner-shop.webp',
                'body' => <<<'BODY'
<p>Working capital is the money available to support day-to-day operations. It can help a business manage the timing of payroll, inventory, vendor bills, and customer payments—but the right approach depends on the reason for the need and the company’s ability to repay.</p><h2>Start with the specific need</h2><p>Estimate the amount required and when it is needed. Separate one-time growth costs from recurring operating shortfalls, and identify how the use of funds is expected to support the business.</p><h2>Understand the trade-offs</h2><p>Different products have different payment schedules, costs, security requirements, and legal structures. A lower payment is not the whole story; review the total obligation, term, fees, frequency, and any reconciliation or prepayment provisions.</p><h2>Prepare for underwriting</h2><p>Owners are commonly asked for recent business bank statements, entity details, identification, and information about the requested use. Requirements vary by product and provider; only submit information through channels you trust.</p><h2>Make an informed choice</h2><p>Compare written offers side by side and ask questions before signing. A preliminary range or eligibility check is not a final approval or a commitment to provide funds.</p>
BODY,
                'takeaways' => 'Start with the specific need
Understand the trade-offs
Prepare for underwriting',
                'seo_title' => 'Working Capital: What Business Owners Should Know | Trust Bridge Funding Blog',
                'seo_description' => 'Learn what working capital can cover and how to prepare for a responsible funding review.',
                'published' => true,
            ],
            [
                'slug' => 'equipment-financing-guide',
                'title' => 'A Guide to Financing Business Equipment',
                'excerpt' => 'A practical checklist for assessing equipment purchases, financing structure, and operating impact.',
                'category' => 'Growth & Equipment',
                'read_time' => '5 min read',
                'image' => 'images/blog-owner-construction.webp',
                'body' => <<<'BODY'
<p>Equipment can expand capacity, improve productivity, or replace an asset that is holding operations back. Before moving forward, connect the purchase to a business need and assess the complete cost—not only the sticker price or estimated payment.</p><h2>Assess the asset and its useful life</h2><p>Confirm the equipment meets operational requirements, check the vendor and warranty, and estimate installation, maintenance, insurance, and downtime costs. Match the expected useful life with the financing horizon where possible.</p><h2>Model the business impact</h2><p>Estimate how the asset may affect revenue, cost savings, staffing, and capacity. Use conservative assumptions and consider what happens if the equipment takes longer than expected to generate value.</p><h2>Compare the written structure</h2><p>Ask whether the arrangement is a loan, lease, or another structure; determine who owns the asset, what security is involved, and what happens at the end of the term. Review fees, down payment, payment frequency, and early payoff terms.</p><h2>Coordinate closing and delivery</h2><p>Check that vendor quotes, serial numbers, delivery timing, and insurance requirements are accurate. Do not rely on a preliminary estimate as a binding offer.</p>
BODY,
                'takeaways' => 'Assess the asset and its useful life
Model the business impact
Compare the written structure',
                'seo_title' => 'A Guide to Financing Business Equipment | Trust Bridge Funding Blog',
                'seo_description' => 'A practical checklist for assessing equipment purchases, financing structure, and operating impact.',
                'published' => true,
            ],
            [
                'slug' => 'business-funding-documents',
                'title' => 'Documents to Prepare for a Business Funding Review',
                'excerpt' => 'Get organized with a straightforward checklist before you speak with a funding specialist.',
                'category' => 'Application Checklist',
                'read_time' => '5 min read',
                'image' => 'images/blog-cashflow-planning.webp',
                'body' => <<<'BODY'
<p>Being prepared can make a business funding review clearer and more efficient. Exact documentation varies by product, amount, company structure, and provider, so use this list as a starting point rather than a guarantee of approval.</p><h2>Business bank statements</h2><p>Recent statements help reviewers understand deposits, balances, and cash-flow patterns. Confirm the files are complete and belong to the correct business account.</p><h2>Business and ownership details</h2><p>Have the legal business name, entity type, operating address, time in business, ownership information, and a clear description of the requested use available.</p><h2>Financial records for larger requests</h2><p>Some reviews may request a year-to-date profit-and-loss statement, balance sheet, tax returns, invoices, or accounts-receivable information. Ask which items are required before sending sensitive documents.</p><h2>Protect your information</h2><p>Use a secure submission method and verify who will receive the records. Read privacy notices and ask whether information may be shared with lending or funding partners.</p>
BODY,
                'takeaways' => 'Business bank statements
Business and ownership details
Financial records for larger requests',
                'seo_title' => 'Documents to Prepare for a Business Funding Review | Trust Bridge Funding Blog',
                'seo_description' => 'Get organized with a straightforward checklist before you speak with a funding specialist.',
                'published' => true,
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::query()->updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
