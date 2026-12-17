<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Support\Concerns\FlushesResponseCache;

#[Fillable([
    'key',
    'value',
    'group',
    'type',
])]
class Setting extends Model
{
    use FlushesResponseCache;

    /**
     * Per-request key/value cache so pages only query the table once.
     *
     * @var array<string, string|null>|null
     */
    protected static ?array $store = null;

    /**
     * Schema of every managed setting: group label plus field metadata.
     *
     * Each field supports: label, type (text|textarea|editor|url|email|image),
     * default, help, required, and max.
     *
     * @return array<string, array{label: string, fields: array<string, array<string, mixed>>}>
     */
    public static function schema(): array
    {
        return [
            'branding' => [
                'label' => 'Branding & Header',
                'desc' => 'Logo, favicon, and brand name shown in the header and footer of the website.',
                'fields' => [
                    'site_name' => [
                        'label' => 'Site Name',
                        'type' => 'text',
                        'default' => 'Trust Bridge Funding',
                        'required' => true,
                        'max' => 120,
                        'help' => 'Used as the logo alt text, browser identity, and structured data name.',
                    ],
                    'tagline' => [
                        'label' => 'Logo Tagline',
                        'type' => 'text',
                        'default' => 'Funding',
                        'max' => 60,
                        'help' => 'Small caps line shown under the brand when no logo image is uploaded.',
                    ],
                    'header_logo' => [
                        'label' => 'Header Logo',
                        'type' => 'image',
                        'default' => null,
                        'help' => 'Replaces the “Trust Bridge Funding” text + icon in the site header. PNG, JPG or WebP, up to 2 MB.',
                    ],
                    'footer_logo' => [
                        'label' => 'Footer Logo',
                        'type' => 'image',
                        'default' => null,
                        'help' => 'Shown in the site footer. Falls back to the header logo, then the default brand mark.',
                    ],
                    'favicon' => [
                        'label' => 'Favicon',
                        'type' => 'image',
                        'default' => null,
                        'help' => 'Browser tab icon. Recommended size: 48×48 px PNG.',
                    ],
                    'announcement' => [
                        'label' => 'Top Utility Bar Message',
                        'type' => 'text',
                        'default' => 'Same-day funding decisions — **Soft credit pull only**',
                        'max' => 300,
                        'help' => 'Wrap text in **double asterisks** to bold it.',
                    ],
                    'trust_note' => [
                        'label' => 'Header Trust Note',
                        'type' => 'text',
                        'default' => 'Secure eligibility check · Soft inquiry',
                        'max' => 200,
                    ],
                ],
            ],
            'contact' => [
                'label' => 'Contact & Social',
                'desc' => 'Phone, email, office address, and social links used across the whole site.',
                'fields' => [
                    'phone' => [
                        'label' => 'Phone Number',
                        'type' => 'text',
                        'default' => '(844) 501-8662',
                        'required' => true,
                        'max' => 40,
                        'help' => 'Displayed across the site; the tap-to-call link is derived automatically.',
                    ],
                    'email' => [
                        'label' => 'Email Address',
                        'type' => 'email',
                        'default' => 'funding@trustbridgefunding.com',
                        'required' => true,
                        'max' => 180,
                    ],
                    'address' => [
                        'label' => 'Corporate Office Address',
                        'type' => 'textarea',
                        'default' => '270 Madison Ave, Suite 1406, New York, NY 10016',
                        'max' => 500,
                    ],
                    'facebook' => [
                        'label' => 'Facebook URL',
                        'type' => 'url',
                        'default' => null,
                        'max' => 500,
                    ],
                    'linkedin' => [
                        'label' => 'LinkedIn URL',
                        'type' => 'url',
                        'default' => null,
                        'max' => 500,
                    ],
                    'twitter' => [
                        'label' => 'X / Twitter URL',
                        'type' => 'url',
                        'default' => null,
                        'max' => 500,
                    ],
                    'instagram' => [
                        'label' => 'Instagram URL',
                        'type' => 'url',
                        'default' => null,
                        'max' => 500,
                    ],
                ],
            ],
            'footer' => [
                'label' => 'Footer',
                'desc' => 'Footer copy, disclaimer, and copyright line.',
                'fields' => [
                    'about' => [
                        'label' => 'Footer About Text',
                        'type' => 'editor',
                        'default' => 'Streamlined commercial financing solutions designed for small and mid-sized U.S. businesses. Fast underwriting, transparent terms, and dedicated capital specialists.',
                        'max' => 2000,
                    ],
                    'disclosure' => [
                        'label' => 'Footer Disclaimer',
                        'type' => 'editor',
                        'default' => 'Trust Bridge Funding provides direct commercial financing solutions and access to a curated network of institutional funding partners. Submitting a pre-qualification request involves a soft credit inquiry only and will not impact your personal credit score. Final approval amounts, repayment structures, and commercial terms are subject to formal underwriting verification of business bank statements and entity standing.',
                        'max' => 5000,
                    ],
                    'copyright' => [
                        'label' => 'Copyright Line',
                        'type' => 'text',
                        'default' => '© 2026 Trust Bridge Funding LLC. All Rights Reserved.',
                        'max' => 300,
                    ],
                    'minimal_disclaimer' => [
                        'label' => 'Minimal Footer Disclaimer',
                        'type' => 'editor',
                        'default' => 'Eligibility and estimated timing are not guarantees. Any financing is subject to verification, underwriting, partner requirements, and final written agreements.',
                        'max' => 2000,
                        'help' => 'Shown under the slim footer used on the Offers page.',
                    ],
                ],
            ],
            'seo' => [
                'label' => 'SEO Defaults',
                'desc' => 'Fallback meta title and description for pages without their own.',
                'fields' => [
                    'default_title' => [
                        'label' => 'Default Meta Title',
                        'type' => 'text',
                        'default' => 'Trust Bridge Funding | Business Funding Options',
                        'max' => 200,
                        'help' => 'Fallback title for pages that do not define their own.',
                    ],
                    'default_description' => [
                        'label' => 'Default Meta Description',
                        'type' => 'textarea',
                        'default' => 'Explore tailored business funding options with Trust Bridge Funding. Start with a soft-inquiry eligibility check.',
                        'max' => 500,
                    ],
                ],
            ],
            'home' => [
                'label' => 'Homepage',
                'desc' => 'All headline copy, stats, FAQs, and section text on the homepage.',
                'fields' => [
                    'seo_title' => [
                        'label' => 'Homepage Meta Title',
                        'type' => 'text',
                        'default' => 'Trust Bridge Funding | 60-Second Business Funding Pre-Qualification ($5K–$600K)',
                        'max' => 200,
                    ],
                    'seo_description' => [
                        'label' => 'Homepage Meta Description',
                        'type' => 'textarea',
                        'default' => 'Get pre-qualified for $5K–$600K in business funding in 60 seconds. Soft credit pull only, decisions in as little as 2 hours, same-day wire funding.',
                        'max' => 500,
                    ],
                    'hero_badge' => [
                        'label' => 'Hero Badge',
                        'type' => 'text',
                        'default' => 'Direct Capital & Institutional Funding Network',
                        'max' => 200,
                    ],
                    'hero_title' => [
                        'label' => 'Hero Headline',
                        'type' => 'text',
                        'default' => 'Get Pre-Qualified for [[$5K – $600K]] in 60 Seconds.',
                        'max' => 300,
                        'required' => true,
                        'help' => 'Wrap the highlighted part in [[double brackets]] to render it as a gradient.',
                    ],
                    'hero_subtitle' => [
                        'label' => 'Hero Subheadline',
                        'type' => 'editor',
                        'default' => 'Answer 7 quick questions about your business cash flow. Receive custom-underwritten commercial funding offers in as little as 2 hours—with **zero obligation** and **no hard credit pull**.',
                        'max' => 1000,
                        'help' => 'Use the toolbar to bold key phrases.',
                    ],
                    'trust_heading' => [
                        'label' => 'Trust Box Heading',
                        'type' => 'text',
                        'default' => 'Why Business Owners Choose Trust Bridge',
                        'max' => 200,
                    ],
                    'trust_item_1' => [
                        'label' => 'Trust Item 1',
                        'type' => 'text',
                        'default' => '6+ Months in Business',
                        'max' => 120,
                    ],
                    'trust_item_2' => [
                        'label' => 'Trust Item 2',
                        'type' => 'text',
                        'default' => '$15,000+ Monthly Revenue',
                        'max' => 120,
                    ],
                    'trust_item_3' => [
                        'label' => 'Trust Item 3',
                        'type' => 'text',
                        'default' => 'No Collateral Required',
                        'max' => 120,
                    ],
                    'trust_item_4' => [
                        'label' => 'Trust Item 4',
                        'type' => 'text',
                        'default' => 'Same-Day Wire Funding',
                        'max' => 120,
                    ],
                    'stat_1_value' => [
                        'label' => 'Stat 1 — Value',
                        'type' => 'text',
                        'default' => '4.9 / 5',
                        'max' => 60,
                    ],
                    'stat_1_label' => [
                        'label' => 'Stat 1 — Label',
                        'type' => 'text',
                        'default' => 'Verified Client Rating',
                        'max' => 120,
                    ],
                    'stat_2_value' => [
                        'label' => 'Stat 2 — Value',
                        'type' => 'text',
                        'default' => '$3B+',
                        'max' => 60,
                    ],
                    'stat_2_label' => [
                        'label' => 'Stat 2 — Label',
                        'type' => 'text',
                        'default' => 'Capital Facilitated',
                        'max' => 120,
                    ],
                    'stat_3_value' => [
                        'label' => 'Stat 3 — Value',
                        'type' => 'text',
                        'default' => '2 Hrs',
                        'max' => 60,
                    ],
                    'stat_3_label' => [
                        'label' => 'Stat 3 — Label',
                        'type' => 'text',
                        'default' => 'Approval Decisions',
                        'max' => 120,
                    ],
                    'band_eyebrow' => [
                        'label' => 'Image Band — Eyebrow',
                        'type' => 'text',
                        'default' => 'Business owners, at work',
                        'max' => 120,
                    ],
                    'band_title' => [
                        'label' => 'Image Band — Heading',
                        'type' => 'text',
                        'default' => 'A small-business owner reviewing the day’s operations',
                        'max' => 200,
                    ],
                    'band_desc' => [
                        'label' => 'Image Band — Text',
                        'type' => 'editor',
                        'default' => 'The best funding conversations start with understanding the people and plans behind the business.',
                        'max' => 500,
                    ],
                    'band_cta' => [
                        'label' => 'Image Band — Link Text',
                        'type' => 'text',
                        'default' => 'How we work',
                        'max' => 80,
                    ],
                    'proof_line' => [
                        'label' => 'Trust Strip — Main Line',
                        'type' => 'text',
                        'default' => 'Trusted by 55,000+ Small Businesses & Institutional Partners',
                        'max' => 200,
                    ],
                    'proof_badge_1' => [
                        'label' => 'Trust Strip — Badge 1',
                        'type' => 'text',
                        'default' => 'AICPA SOC 2',
                        'max' => 80,
                    ],
                    'proof_badge_2' => [
                        'label' => 'Trust Strip — Badge 2',
                        'type' => 'text',
                        'default' => 'BBB Accredited A+',
                        'max' => 80,
                    ],
                    'proof_badge_3' => [
                        'label' => 'Trust Strip — Badge 3',
                        'type' => 'text',
                        'default' => '$3B+ Funded',
                        'max' => 80,
                    ],
                    'proof_badge_4' => [
                        'label' => 'Trust Strip — Badge 4',
                        'type' => 'text',
                        'default' => 'Bank-Grade Security',
                        'max' => 80,
                    ],
                    'how_eyebrow' => [
                        'label' => 'How It Works — Eyebrow',
                        'type' => 'text',
                        'default' => 'Streamlined Underwriting',
                        'max' => 120,
                    ],
                    'how_title' => [
                        'label' => 'How It Works — Heading',
                        'type' => 'text',
                        'default' => 'From 60-Second Form to Funded Account in 3 Steps',
                        'max' => 200,
                    ],
                    'how_intro' => [
                        'label' => 'How It Works — Intro',
                        'type' => 'editor',
                        'default' => 'When traditional banks slow you down with months of paperwork, Trust Bridge Funding blends real-time cash-flow data with dedicated advisors.',
                        'max' => 500,
                    ],
                    'how_step_1_title' => [
                        'label' => 'Step 1 — Title',
                        'type' => 'text',
                        'default' => 'Complete the 60-Second Form',
                        'max' => 160,
                    ],
                    'how_step_1_desc' => [
                        'label' => 'Step 1 — Description',
                        'type' => 'editor',
                        'default' => 'Answer 7 quick questions about your revenue and capital goals. Checking your eligibility utilizes a soft credit inquiry only—zero impact on your FICO score.',
                        'max' => 600,
                    ],
                    'how_step_2_title' => [
                        'label' => 'Step 2 — Title',
                        'type' => 'text',
                        'default' => 'Compare Custom Offers in ~2 Hours',
                        'max' => 160,
                    ],
                    'how_step_2_desc' => [
                        'label' => 'Step 2 — Description',
                        'type' => 'editor',
                        'default' => 'A senior funding specialist reviews your last 3 months of business bank statements and walks you through tailored term sheets with full transparency.',
                        'max' => 600,
                    ],
                    'how_step_3_title' => [
                        'label' => 'Step 3 — Title',
                        'type' => 'text',
                        'default' => 'Receive Funds Same Day',
                        'max' => 160,
                    ],
                    'how_step_3_desc' => [
                        'label' => 'Step 3 — Description',
                        'type' => 'editor',
                        'default' => 'Sign your digital closing agreement and receive capital via direct ACH or FedWire into your business checking account—often the very same business day.',
                        'max' => 600,
                    ],
                    'fund_eyebrow' => [
                        'label' => 'Funding Options — Eyebrow',
                        'type' => 'text',
                        'default' => 'Tailored Capital Programs',
                        'max' => 120,
                    ],
                    'fund_title' => [
                        'label' => 'Funding Options — Heading',
                        'type' => 'text',
                        'default' => 'The Right Funding Option for Every Stage of Growth',
                        'max' => 200,
                    ],
                    'fund_intro' => [
                        'label' => 'Funding Options — Intro',
                        'type' => 'editor',
                        'default' => 'Select any financing program below to pre-load your 60-second eligibility check with custom terms built around your business deposits.',
                        'max' => 500,
                    ],
                    'calc_eyebrow' => [
                        'label' => 'Estimator — Eyebrow',
                        'type' => 'text',
                        'default' => 'Cash-Flow Underwriting Model',
                        'max' => 120,
                    ],
                    'calc_title' => [
                        'label' => 'Estimator — Heading',
                        'type' => 'text',
                        'default' => 'Estimate Your Business Borrowing Capacity',
                        'max' => 200,
                    ],
                    'calc_desc' => [
                        'label' => 'Estimator — Description',
                        'type' => 'editor',
                        'default' => 'Unlike traditional banks that rely solely on rigid credit formulas, we evaluate your gross monthly deposits and operational momentum. Adjust your figures to preview your estimated funding range—with zero generic rates guessed upfront.',
                        'max' => 700,
                    ],
                    'ind_eyebrow' => [
                        'label' => 'Industries — Eyebrow',
                        'type' => 'text',
                        'default' => 'Sector Expertise',
                        'max' => 120,
                    ],
                    'ind_title' => [
                        'label' => 'Industries — Heading',
                        'type' => 'text',
                        'default' => 'Built for 1,000+ Small Business Industries',
                        'max' => 200,
                    ],
                    'test_eyebrow' => [
                        'label' => 'Testimonials — Eyebrow',
                        'type' => 'text',
                        'default' => 'Funded Business Stories',
                        'max' => 120,
                    ],
                    'test_title' => [
                        'label' => 'Testimonials — Heading',
                        'type' => 'text',
                        'default' => 'Trusted by Growth-Focused Business Owners',
                        'max' => 200,
                    ],
                    'faq_eyebrow' => [
                        'label' => 'FAQ — Eyebrow',
                        'type' => 'text',
                        'default' => 'Common Questions',
                        'max' => 120,
                    ],
                    'faq_title' => [
                        'label' => 'FAQ — Heading',
                        'type' => 'text',
                        'default' => 'Frequently Asked Questions',
                        'max' => 200,
                    ],
                    'faq_1_q' => [
                        'label' => 'FAQ 1 — Question',
                        'type' => 'text',
                        'default' => 'Will checking my eligibility in the 60-second form affect my credit score?',
                        'max' => 300,
                    ],
                    'faq_1_a' => [
                        'label' => 'FAQ 1 — Answer',
                        'type' => 'editor',
                        'default' => 'No. Submitting your initial pre-qualification request uses a soft credit inquiry only, which has zero impact on your personal or business FICO® score.',
                        'max' => 1000,
                    ],
                    'faq_2_q' => [
                        'label' => 'FAQ 2 — Question',
                        'type' => 'text',
                        'default' => 'How are my financing terms and pricing determined?',
                        'max' => 300,
                    ],
                    'faq_2_a' => [
                        'label' => 'FAQ 2 — Answer',
                        'type' => 'editor',
                        'default' => 'Rather than quoting generic placeholder numbers upfront, our underwriting team evaluates your actual monthly deposit consistency, time in business, industry profile, and requested capital amount. You receive customized, transparent written offers to review with no obligation to accept.',
                        'max' => 1500,
                    ],
                    'faq_3_q' => [
                        'label' => 'FAQ 3 — Question',
                        'type' => 'text',
                        'default' => 'What are the minimum requirements to qualify?',
                        'max' => 300,
                    ],
                    'faq_3_a' => [
                        'label' => 'FAQ 3 — Answer',
                        'type' => 'editor',
                        'default' => 'Most programs require at least 6 months of active U.S. business operations, $15,000 or more in average monthly gross deposits into a business bank account, and a personal credit score starting around 500+.',
                        'max' => 1000,
                    ],
                    'faq_4_q' => [
                        'label' => 'FAQ 4 — Question',
                        'type' => 'text',
                        'default' => 'How quickly can funds be deposited once approved?',
                        'max' => 300,
                    ],
                    'faq_4_a' => [
                        'label' => 'FAQ 4 — Answer',
                        'type' => 'editor',
                        'default' => 'Pre-qualification decisions are commonly issued within 2 business hours. Once you select an offer and complete digital closing verification, funds can be wired to your business checking account the same day or within 24 hours.',
                        'max' => 1500,
                    ],
                    'faq_5_q' => [
                        'label' => 'FAQ 5 — Question',
                        'type' => 'text',
                        'default' => 'What documents do I need to apply?',
                        'max' => 300,
                    ],
                    'faq_5_a' => [
                        'label' => 'FAQ 5 — Answer',
                        'type' => 'editor',
                        'default' => 'The 60-second form is all you need to start. For final underwriting we typically review your last 3 months of business bank statements and a valid ID. Larger allocations may require 4 months of statements and a YTD profit & loss.',
                        'max' => 1500,
                    ],
                    'faq_6_q' => [
                        'label' => 'FAQ 6 — Question',
                        'type' => 'text',
                        'default' => 'How much funding can my business qualify for?',
                        'max' => 300,
                    ],
                    'faq_6_a' => [
                        'label' => 'FAQ 6 — Answer',
                        'type' => 'editor',
                        'default' => 'Approvals range from $5,000 to $600,000 depending on your monthly deposits, time in business, and the program selected. Use our estimator for a preliminary range, then complete the 60-second check for a tailored offer.',
                        'max' => 1500,
                    ],
                    'faq_7_q' => [
                        'label' => 'FAQ 7 — Question',
                        'type' => 'text',
                        'default' => 'What if my credit score is below 620?',
                        'max' => 300,
                    ],
                    'faq_7_a' => [
                        'label' => 'FAQ 7 — Answer',
                        'type' => 'editor',
                        'default' => 'Many of our programs underwrite primarily on cash flow rather than credit score, with personal scores starting around 500+. Your deposit history often matters more than your FICO®.',
                        'max' => 1500,
                    ],
                    'faq_8_q' => [
                        'label' => 'FAQ 8 — Question',
                        'type' => 'text',
                        'default' => 'Is there a fee to apply or check eligibility?',
                        'max' => 300,
                    ],
                    'faq_8_a' => [
                        'label' => 'FAQ 8 — Answer',
                        'type' => 'editor',
                        'default' => 'No. Checking eligibility and receiving offers is completely free. You only pay if you accept and close on a funding offer.',
                        'max' => 1000,
                    ],
                    'faq_9_q' => [
                        'label' => 'FAQ 9 — Question',
                        'type' => 'text',
                        'default' => 'Can startups or businesses under 6 months old apply?',
                        'max' => 300,
                    ],
                    'faq_9_a' => [
                        'label' => 'FAQ 9 — Answer',
                        'type' => 'editor',
                        'default' => 'Most direct programs require at least 6 months of operations. If you\'re earlier-stage, complete the form anyway — our partner network may have options for you.',
                        'max' => 1000,
                    ],
                    'faq_10_q' => [
                        'label' => 'FAQ 10 — Question',
                        'type' => 'text',
                        'default' => 'How do I repay the funding?',
                        'max' => 300,
                    ],
                    'faq_10_a' => [
                        'label' => 'FAQ 10 — Answer',
                        'type' => 'editor',
                        'default' => 'Repayment structures vary by program: daily or weekly remittances for working capital and MCA products, monthly schedules for term loans, and draw-based repayment for lines of credit. Your advisor will detail the exact structure on your written offer.',
                        'max' => 1500,
                    ],
                    'contact_eyebrow' => [
                        'label' => 'Contact Section — Eyebrow',
                        'type' => 'text',
                        'default' => 'Direct Underwriting Desk',
                        'max' => 120,
                    ],
                    'contact_title' => [
                        'label' => 'Contact Section — Heading',
                        'type' => 'text',
                        'default' => 'Prefer to Speak With a Funding Specialist First?',
                        'max' => 200,
                    ],
                    'contact_desc' => [
                        'label' => 'Contact Section — Text',
                        'type' => 'editor',
                        'default' => 'Our commercial capital advisors are available Monday–Friday, 8:30 AM – 7:00 PM EST to help structure the right financing solution for your business.',
                        'max' => 600,
                    ],
                ],
            ],
            'cards' => [
                'label' => 'Homepage Cards & Grids',
                'desc' => 'Funding cards, industry grid, testimonials, and calculator copy on the homepage.',
                'fields' => [
                    'ind_card_1_title' => [
                        'label' => 'Industry Card 1 — Title',
                        'type' => 'text',
                        'default' => 'Restaurants',
                        'max' => 80,
                    ],
                    'ind_card_1_desc' => [
                        'label' => 'Industry Card 1 — Description',
                        'type' => 'textarea',
                        'default' => 'Kitchen upgrades, seasonal staffing, and multi-location build-outs.',
                        'max' => 300,
                    ],
                    'ind_card_2_title' => [
                        'label' => 'Industry Card 2 — Title',
                        'type' => 'text',
                        'default' => 'Construction',
                        'max' => 80,
                    ],
                    'ind_card_2_desc' => [
                        'label' => 'Industry Card 2 — Description',
                        'type' => 'textarea',
                        'default' => 'Bridge mobilization costs and material purchases ahead of draw payouts.',
                        'max' => 300,
                    ],
                    'ind_card_3_title' => [
                        'label' => 'Industry Card 3 — Title',
                        'type' => 'text',
                        'default' => 'Healthcare',
                        'max' => 80,
                    ],
                    'ind_card_3_desc' => [
                        'label' => 'Industry Card 3 — Description',
                        'type' => 'textarea',
                        'default' => 'Diagnostic equipment, clinic expansion, and insurance cycle bridging.',
                        'max' => 300,
                    ],
                    'ind_card_4_title' => [
                        'label' => 'Industry Card 4 — Title',
                        'type' => 'text',
                        'default' => 'Retail & E-Com',
                        'max' => 80,
                    ],
                    'ind_card_4_desc' => [
                        'label' => 'Industry Card 4 — Description',
                        'type' => 'textarea',
                        'default' => 'Peak-season inventory stocking and omnichannel storefront growth.',
                        'max' => 300,
                    ],
                    'ind_card_5_title' => [
                        'label' => 'Industry Card 5 — Title',
                        'type' => 'text',
                        'default' => 'Transportation',
                        'max' => 80,
                    ],
                    'ind_card_5_desc' => [
                        'label' => 'Industry Card 5 — Description',
                        'type' => 'textarea',
                        'default' => 'Fleet additions, commercial repairs, fuel reserves, and freight ops.',
                        'max' => 300,
                    ],
                    'ind_card_6_title' => [
                        'label' => 'Industry Card 6 — Title',
                        'type' => 'text',
                        'default' => 'Consulting & B2B',
                        'max' => 80,
                    ],
                    'ind_card_6_desc' => [
                        'label' => 'Industry Card 6 — Description',
                        'type' => 'textarea',
                        'default' => 'Payroll scaling and enterprise contract fulfillment without equity dilution.',
                        'max' => 300,
                    ],
                    'ind_card_7_title' => [
                        'label' => 'Industry Card 7 — Title',
                        'type' => 'text',
                        'default' => 'Landscaping',
                        'max' => 80,
                    ],
                    'ind_card_7_desc' => [
                        'label' => 'Industry Card 7 — Description',
                        'type' => 'textarea',
                        'default' => 'Commercial mowers, crew expansion, and spring-to-fall cash flow.',
                        'max' => 300,
                    ],
                    'ind_card_8_title' => [
                        'label' => 'Industry Card 8 — Title',
                        'type' => 'text',
                        'default' => 'Auto & Gas',
                        'max' => 80,
                    ],
                    'ind_card_8_desc' => [
                        'label' => 'Industry Card 8 — Description',
                        'type' => 'textarea',
                        'default' => 'Bay lifts, POS upgrades, fuel inventory, and convenience store expansion.',
                        'max' => 300,
                    ],
                    'ind_view_all' => [
                        'label' => 'Industries — View All Link',
                        'type' => 'text',
                        'default' => 'View All Industries',
                        'max' => 80,
                    ],
                    'test_1_badge' => [
                        'label' => 'Testimonial 1 — Funded Badge',
                        'type' => 'text',
                        'default' => '$185,000 Funded',
                        'max' => 80,
                    ],
                    'test_1_sector' => [
                        'label' => 'Testimonial 1 — Sector',
                        'type' => 'text',
                        'default' => 'Construction',
                        'max' => 80,
                    ],
                    'test_1_quote' => [
                        'label' => 'Testimonial 1 — Quote',
                        'type' => 'editor',
                        'default' => '"Our traditional bank wanted 6 weeks of tax audits just to bridge a commercial project draw. Trust Bridge reviewed our bank statements in under two hours and wired capital the same afternoon."',
                        'max' => 1000,
                    ],
                    'test_1_name' => [
                        'label' => 'Testimonial 1 — Name',
                        'type' => 'text',
                        'default' => 'Marcus Delgado',
                        'max' => 120,
                    ],
                    'test_1_role' => [
                        'label' => 'Testimonial 1 — Role',
                        'type' => 'text',
                        'default' => 'Managing Partner, Delgado Civil Builders',
                        'max' => 160,
                    ],
                    'test_2_badge' => [
                        'label' => 'Testimonial 2 — Funded Badge',
                        'type' => 'text',
                        'default' => '$95,000 Funded',
                        'max' => 80,
                    ],
                    'test_2_sector' => [
                        'label' => 'Testimonial 2 — Sector',
                        'type' => 'text',
                        'default' => 'Healthcare',
                        'max' => 80,
                    ],
                    'test_2_quote' => [
                        'label' => 'Testimonial 2 — Quote',
                        'type' => 'editor',
                        'default' => '"The 60-second form was effortless, and our advisor laid out two clear options tailored to our insurance reimbursement cycle without impacting our personal credit."',
                        'max' => 1000,
                    ],
                    'test_2_name' => [
                        'label' => 'Testimonial 2 — Name',
                        'type' => 'text',
                        'default' => 'Dr. Elena Rostova',
                        'max' => 120,
                    ],
                    'test_2_role' => [
                        'label' => 'Testimonial 2 — Role',
                        'type' => 'text',
                        'default' => 'Founder, ClearView Dental & Diagnostics',
                        'max' => 160,
                    ],
                    'test_3_badge' => [
                        'label' => 'Testimonial 3 — Funded Badge',
                        'type' => 'text',
                        'default' => '$240,000 Funded',
                        'max' => 80,
                    ],
                    'test_3_sector' => [
                        'label' => 'Testimonial 3 — Sector',
                        'type' => 'text',
                        'default' => 'Logistics',
                        'max' => 80,
                    ],
                    'test_3_quote' => [
                        'label' => 'Testimonial 3 — Quote',
                        'type' => 'editor',
                        'default' => '"We needed two additional freight units ahead of Q4 peak contracts. Having direct access to equipment and working capital options under one roof saved us weeks."',
                        'max' => 1000,
                    ],
                    'test_3_name' => [
                        'label' => 'Testimonial 3 — Name',
                        'type' => 'text',
                        'default' => 'Devon Brooks',
                        'max' => 120,
                    ],
                    'test_3_role' => [
                        'label' => 'Testimonial 3 — Role',
                        'type' => 'text',
                        'default' => 'CEO, Heartland Freight & Transport LLC',
                        'max' => 160,
                    ],
                    'calc_note_title' => [
                        'label' => 'Estimator Note — Title',
                        'type' => 'text',
                        'default' => 'Why don\'t we post generic rates?',
                        'max' => 200,
                    ],
                    'calc_note_desc' => [
                        'label' => 'Estimator Note — Text',
                        'type' => 'editor',
                        'default' => 'Every business has unique deposit frequency, seasonality, and industry margins. Our underwriters review your actual cash flow so you receive a tailored offer rather than an inflated advertised estimate.',
                        'max' => 600,
                    ],
                    'calc_btn' => [
                        'label' => 'Estimator — Start Button',
                        'type' => 'text',
                        'default' => 'Start 60-Sec Check →',
                        'max' => 80,
                    ],
                    'fund_card_cta' => [
                        'label' => 'Funding Cards — CTA Label',
                        'type' => 'text',
                        'default' => 'Check Eligibility',
                        'max' => 80,
                        'help' => 'Shared by all six funding option cards.',
                    ],
                    'fund_card_details' => [
                        'label' => 'Funding Cards — Details Link',
                        'type' => 'text',
                        'default' => 'Details',
                        'max' => 40,
                    ],

                ],
            ],
            'trust' => [
                'label' => 'Trust Strip (Site-wide)',
                'desc' => 'The social-proof strip with the star rating and accreditation badges, shown on most pages of the website.',
                'fields' => [
                    'trust_line' => [
                        'label' => 'Main Line',
                        'type' => 'text',
                        'default' => 'Trusted by 55,000+ Small Businesses & Institutional Partners',
                        'max' => 200,
                    ],
                    'trust_badge_1' => [
                        'label' => 'Badge 1',
                        'type' => 'text',
                        'default' => 'AICPA SOC 2',
                        'max' => 60,
                    ],
                    'trust_badge_2' => [
                        'label' => 'Badge 2',
                        'type' => 'text',
                        'default' => 'BBB Accredited A+',
                        'max' => 60,
                    ],
                    'trust_badge_3' => [
                        'label' => 'Badge 3',
                        'type' => 'text',
                        'default' => '$3B+ Funded',
                        'max' => 60,
                    ],
                    'trust_badge_4' => [
                        'label' => 'Badge 4',
                        'type' => 'text',
                        'default' => 'Bank-Grade Security',
                        'max' => 60,
                    ],
                ],
            ],
            'cta' => [
                'label' => 'CTA Band (Site-wide)',
                'desc' => 'The gradient call-to-action band shown at the bottom of several pages. One edit updates every page that uses it.',
                'fields' => [
                    'cta_badge' => [
                        'label' => 'Badge',
                        'type' => 'text',
                        'default' => 'Capital Acceleration Offer',
                        'max' => 80,
                    ],
                    'cta_title' => [
                        'label' => 'Title',
                        'type' => 'text',
                        'default' => 'Priority Same-Day Underwriting + Dedicated Advisor Review',
                        'max' => 200,
                    ],
                    'cta_desc' => [
                        'label' => 'Description',
                        'type' => 'textarea',
                        'default' => 'Complete the 60-second form today to unlock expedited 2-hour underwriting and a side-by-side comparison of tailored commercial funding options.',
                        'max' => 400,
                    ],
                    'cta_btn1' => [
                        'label' => 'Primary Button',
                        'type' => 'text',
                        'default' => 'Start 60-Second Check',
                        'max' => 80,
                    ],
                    'cta_btn2' => [
                        'label' => 'Phone Button',
                        'type' => 'text',
                        'default' => 'Call (844) 501-8662',
                        'max' => 80,
                    ],
                ],
            ],
            'page_contact' => [
                'page' => true,
                'label' => 'Contact Page',
                'desc' => 'Everything shown on /contact — hero, contact cards, and form. Phone and email come from the Contact & Social tab, the four FAQs from the Homepage tab, and the bottom CTA band from the CTA Band tab.',
                'fields' => [
                    'page_contact_meta_title' => [
                        'label' => 'Meta Title',
                        'type' => 'text',
                        'default' => 'Contact Us | Trust Bridge Funding',
                        'max' => 160,
                    ],
                    'page_contact_meta_desc' => [
                        'label' => 'Meta Description',
                        'type' => 'textarea',
                        'default' => 'Contact Trust Bridge Funding\'s underwriting desk at (844) 501-8662 or funding@trustbridgefunding.com. Advisors available Mon–Fri, 8:30 AM – 7:00 PM EST.',
                        'max' => 500,
                    ],
                    'page_contact_hero_badge' => [
                        'label' => 'Hero — Badge',
                        'type' => 'text',
                        'default' => 'Direct Underwriting Desk',
                        'max' => 80,
                    ],
                    'page_contact_hero_title' => [
                        'label' => 'Hero — Title',
                        'help' => 'Wrap the highlighted part in [[double brackets]].',
                        'type' => 'text',
                        'default' => 'Speak With a [[Funding Specialist]]',
                        'max' => 160,
                    ],
                    'page_contact_hero_desc' => [
                        'label' => 'Hero — Description',
                        'type' => 'textarea',
                        'default' => 'Our commercial capital advisors are available Monday–Friday, 8:30 AM – 7:00 PM EST. Call, email, or send the form below and a senior specialist will respond within one business hour.',
                        'max' => 500,
                    ],
                    'page_contact_band_eyebrow' => [
                        'label' => 'Image Band — Eyebrow',
                        'type' => 'text',
                        'default' => 'Business owners, at work',
                        'max' => 80,
                    ],
                    'page_contact_band_title' => [
                        'label' => 'Image Band — Title',
                        'type' => 'text',
                        'default' => 'Independent healthcare business owners at work',
                        'max' => 160,
                    ],
                    'page_contact_band_desc' => [
                        'label' => 'Image Band — Description',
                        'type' => 'textarea',
                        'default' => 'Connect with a funding specialist to discuss your business goals and questions.',
                        'max' => 300,
                    ],
                    'page_contact_band_link' => [
                        'label' => 'Image Band — Link Text',
                        'type' => 'text',
                        'default' => 'How we work',
                        'max' => 60,
                    ],
                    'page_contact_call_title' => [
                        'label' => 'Call Card — Title',
                        'type' => 'text',
                        'default' => 'Call Us',
                        'max' => 60,
                    ],
                    'page_contact_call_hours' => [
                        'label' => 'Call Card — Hours Line',
                        'type' => 'text',
                        'default' => 'Mon–Fri, 8:30 AM – 7:00 PM EST',
                        'max' => 80,
                    ],
                    'page_contact_email_title' => [
                        'label' => 'Email Card — Title',
                        'type' => 'text',
                        'default' => 'Email',
                        'max' => 60,
                    ],
                    'page_contact_email_note' => [
                        'label' => 'Email Card — Note',
                        'type' => 'text',
                        'default' => 'Response within one business hour',
                        'max' => 120,
                    ],
                    'page_contact_hours_title' => [
                        'label' => 'Advisor Hours Card — Title',
                        'type' => 'text',
                        'default' => 'Advisor Hours',
                        'max' => 60,
                    ],
                    'page_contact_hours_days' => [
                        'label' => 'Advisor Hours Card — Days',
                        'type' => 'text',
                        'default' => 'Monday – Friday',
                        'max' => 60,
                    ],
                    'page_contact_hours_time' => [
                        'label' => 'Advisor Hours Card — Time',
                        'type' => 'text',
                        'default' => '8:30 AM – 7:00 PM EST',
                        'max' => 60,
                    ],
                    'page_contact_promo_title' => [
                        'label' => 'Form Promo — Title',
                        'type' => 'text',
                        'default' => 'Faster? Use the 60-Second Form',
                        'max' => 120,
                    ],
                    'page_contact_promo_desc' => [
                        'label' => 'Form Promo — Description',
                        'type' => 'textarea',
                        'default' => 'The pre-qualification form routes your file straight to the underwriting desk — decisions in as little as 2 hours.',
                        'max' => 300,
                    ],
                    'page_contact_promo_btn' => [
                        'label' => 'Form Promo — Button',
                        'type' => 'text',
                        'default' => 'Launch 60-Second Form',
                        'max' => 60,
                    ],
                    'page_contact_form_title' => [
                        'label' => 'Form — Heading',
                        'type' => 'text',
                        'default' => 'Send Us a Message',
                        'max' => 100,
                    ],
                    'page_contact_form_label_name' => [
                        'label' => 'Form — Name Label',
                        'type' => 'text',
                        'default' => 'Full Name *',
                        'max' => 60,
                    ],
                    'page_contact_form_label_phone' => [
                        'label' => 'Form — Phone Label',
                        'type' => 'text',
                        'default' => 'Phone',
                        'max' => 60,
                    ],
                    'page_contact_form_label_email' => [
                        'label' => 'Form — Email Label',
                        'type' => 'text',
                        'default' => 'Email *',
                        'max' => 60,
                    ],
                    'page_contact_form_label_message' => [
                        'label' => 'Form — Message Label',
                        'type' => 'text',
                        'default' => 'How can we help? *',
                        'max' => 80,
                    ],
                    'page_contact_form_ph_name' => [
                        'label' => 'Form — Name Placeholder',
                        'type' => 'text',
                        'default' => 'Jordan Vance',
                        'max' => 80,
                    ],
                    'page_contact_form_ph_phone' => [
                        'label' => 'Form — Phone Placeholder',
                        'type' => 'text',
                        'default' => '(555) 234-5678',
                        'max' => 40,
                    ],
                    'page_contact_form_ph_email' => [
                        'label' => 'Form — Email Placeholder',
                        'type' => 'text',
                        'default' => 'jordan@company.com',
                        'max' => 120,
                    ],
                    'page_contact_form_ph_message' => [
                        'label' => 'Form — Message Placeholder',
                        'type' => 'text',
                        'default' => 'Tell us about your business and the funding you\'re looking for...',
                        'max' => 300,
                    ],
                    'page_contact_form_btn' => [
                        'label' => 'Form — Submit Button',
                        'type' => 'text',
                        'default' => 'Send Message',
                        'max' => 60,
                    ],
                    'page_contact_form_ssl' => [
                        'label' => 'Form — SSL Note',
                        'type' => 'text',
                        'default' => '256-bit SSL encrypted • Your information is never sold',
                        'max' => 160,
                    ],
                    'page_contact_success_title' => [
                        'label' => 'Form Success — Title',
                        'type' => 'text',
                        'default' => 'Message Received',
                        'max' => 80,
                    ],
                    'page_contact_success_reset' => [
                        'label' => 'Form Success — Reset Link',
                        'type' => 'text',
                        'default' => 'Send another message',
                        'max' => 60,
                    ],
                ],
            ],
            'page_faq' => [
                'page' => true,
                'label' => 'FAQ Page',
                'desc' => 'Hero and section copy on /faq. All ten Q&As are edited on the Homepage tab (FAQ 1–10); the bottom CTA band comes from the CTA Band tab; the 60-second form is shared with the homepage.',
                'fields' => [
                    'page_faq_meta_title' => [
                        'label' => 'Meta Title',
                        'type' => 'text',
                        'default' => 'Frequently Asked Questions | Trust Bridge Funding',
                        'max' => 160,
                    ],
                    'page_faq_meta_desc' => [
                        'label' => 'Meta Description',
                        'type' => 'textarea',
                        'default' => 'Answers about eligibility, soft credit pulls, required documents, funding timelines, and how Trust Bridge cash-flow underwriting works.',
                        'max' => 500,
                    ],
                    'page_faq_hero_badge' => [
                        'label' => 'Hero — Badge',
                        'type' => 'text',
                        'default' => 'Underwriting FAQ',
                        'max' => 80,
                    ],
                    'page_faq_hero_title' => [
                        'label' => 'Hero — Title',
                        'help' => 'Wrap the highlighted part in [[double brackets]].',
                        'type' => 'text',
                        'default' => 'Answers, [[Before You Apply]]',
                        'max' => 160,
                    ],
                    'page_faq_hero_desc' => [
                        'label' => 'Hero — Description',
                        'type' => 'textarea',
                        'default' => 'Everything business owners ask us before completing the 60-second check — eligibility, credit pulls, documents, timelines, and how our cash-flow underwriting actually works.',
                        'max' => 500,
                    ],
                    'page_faq_chip1_label' => [
                        'label' => 'Hero Chip 1 — Label',
                        'help' => 'The value is the live FAQ count.',
                        'type' => 'text',
                        'default' => 'Questions Answered',
                        'max' => 60,
                    ],
                    'page_faq_chip2_label' => [
                        'label' => 'Hero Chip 2 — Label',
                        'type' => 'text',
                        'default' => 'Avg. Decision',
                        'max' => 60,
                    ],
                    'page_faq_chip2_value' => [
                        'label' => 'Hero Chip 2 — Value',
                        'type' => 'text',
                        'default' => '~2 Hours',
                        'max' => 40,
                    ],
                    'page_faq_chip3_label' => [
                        'label' => 'Hero Chip 3 — Label',
                        'type' => 'text',
                        'default' => 'Credit Impact',
                        'max' => 60,
                    ],
                    'page_faq_chip3_value' => [
                        'label' => 'Hero Chip 3 — Value',
                        'type' => 'text',
                        'default' => 'None — Soft Pull',
                        'max' => 40,
                    ],
                    'page_faq_hero_btn' => [
                        'label' => 'Hero — Primary Button',
                        'type' => 'text',
                        'default' => 'Check Eligibility Now',
                        'max' => 80,
                    ],
                    'page_faq_stat1_value' => [
                        'label' => 'Hero Stat 1 — Value',
                        'type' => 'text',
                        'default' => '4.9 / 5',
                        'max' => 40,
                    ],
                    'page_faq_stat1_label' => [
                        'label' => 'Hero Stat 1 — Label',
                        'type' => 'text',
                        'default' => 'Verified Client Rating',
                        'max' => 80,
                    ],
                    'page_faq_stat2_value' => [
                        'label' => 'Hero Stat 2 — Value',
                        'type' => 'text',
                        'default' => '$3B+',
                        'max' => 40,
                    ],
                    'page_faq_stat2_label' => [
                        'label' => 'Hero Stat 2 — Label',
                        'type' => 'text',
                        'default' => 'Capital Facilitated',
                        'max' => 80,
                    ],
                    'page_faq_stat3_value' => [
                        'label' => 'Hero Stat 3 — Value',
                        'type' => 'text',
                        'default' => '2 Hrs',
                        'max' => 40,
                    ],
                    'page_faq_stat3_label' => [
                        'label' => 'Hero Stat 3 — Label',
                        'type' => 'text',
                        'default' => 'Approval Decisions',
                        'max' => 80,
                    ],
                    'page_faq_band_eyebrow' => [
                        'label' => 'Image Band — Eyebrow',
                        'type' => 'text',
                        'default' => 'Business owners, at work',
                        'max' => 80,
                    ],
                    'page_faq_band_title' => [
                        'label' => 'Image Band — Title',
                        'type' => 'text',
                        'default' => 'A business owner reviewing cash-flow records',
                        'max' => 160,
                    ],
                    'page_faq_band_desc' => [
                        'label' => 'Image Band — Description',
                        'type' => 'textarea',
                        'default' => 'Clear answers help owners compare options and decide what makes sense for their next step.',
                        'max' => 300,
                    ],
                    'page_faq_band_link' => [
                        'label' => 'Image Band — Link Text',
                        'type' => 'text',
                        'default' => 'How we work',
                        'max' => 60,
                    ],
                    'page_faq_list_eyebrow' => [
                        'label' => 'Accordion — Eyebrow',
                        'type' => 'text',
                        'default' => 'Complete FAQ',
                        'max' => 60,
                    ],
                    'page_faq_list_title' => [
                        'label' => 'Accordion — Title',
                        'type' => 'text',
                        'default' => 'All Frequently Asked Questions',
                        'max' => 160,
                    ],
                ],
            ],
            'page_blog' => [
                'page' => true,
                'label' => 'Blog Page',
                'desc' => 'Hero, section copy, and the bottom CTA band on /blog. Individual articles are managed from the Blog Posts screen.',
                'fields' => [
                    'page_blog_meta_title' => [
                        'label' => 'Meta Title',
                        'type' => 'text',
                        'default' => 'Business Funding Blog | Trust Bridge Funding',
                        'max' => 200,
                    ],
                    'page_blog_meta_desc' => [
                        'label' => 'Meta Description',
                        'type' => 'textarea',
                        'default' => 'Business owner guides on cash flow planning, working capital, equipment financing, and funding preparation.',
                        'max' => 500,
                    ],
                    'page_blog_hero_badge' => [
                        'label' => 'Hero — Badge',
                        'type' => 'text',
                        'default' => 'Business Owner Resources',
                        'max' => 80,
                    ],
                    'page_blog_hero_title' => [
                        'label' => 'Hero — Title',
                        'help' => 'Wrap the highlighted part in [[double brackets]].',
                        'type' => 'text',
                        'default' => 'Ideas for your next business move.',
                        'max' => 200,
                    ],
                    'page_blog_hero_desc' => [
                        'label' => 'Hero — Description',
                        'type' => 'editor',
                        'default' => 'Straightforward guides on cash flow, funding, equipment, and preparing for growth—made for the people building businesses every day.',
                        'max' => 1000,
                    ],
                    'page_blog_hero_cta' => [
                        'label' => 'Hero — Button Text',
                        'type' => 'text',
                        'default' => 'Explore the latest',
                        'max' => 80,
                    ],
                    'page_blog_eyebrow' => [
                        'label' => 'Articles — Eyebrow',
                        'type' => 'text',
                        'default' => 'The Trust Bridge Journal',
                        'max' => 80,
                    ],
                    'page_blog_title' => [
                        'label' => 'Articles — Title',
                        'type' => 'text',
                        'default' => 'Latest insights',
                        'max' => 160,
                    ],
                    'page_blog_intro' => [
                        'label' => 'Articles — Intro',
                        'type' => 'editor',
                        'default' => 'Practical reads to help you plan, compare, and make confident decisions for your business.',
                        'max' => 1000,
                    ],
                    'page_blog_cta_eyebrow' => [
                        'label' => 'CTA Band — Eyebrow',
                        'type' => 'text',
                        'default' => 'Need a second opinion?',
                        'max' => 80,
                    ],
                    'page_blog_cta_title' => [
                        'label' => 'CTA Band — Title',
                        'type' => 'text',
                        'default' => 'Talk through your next step with a funding specialist.',
                        'max' => 200,
                    ],
                    'page_blog_cta_btn' => [
                        'label' => 'CTA Band — Button Text',
                        'type' => 'text',
                        'default' => 'Contact Trust Bridge',
                        'max' => 80,
                    ],
                ],
            ],

            'page_about' => [
                'page' => true,
                'label' => 'About Page',
                'desc' => 'All copy and images on the /about page.',
                'fields' => [
                    'page_about_meta_title' => [
                        'label' => 'Meta Title',
                        'type' => 'text',
                        'default' => 'About Us | Trust Bridge Funding',
                        'max' => 250,
                    ],
                    'page_about_meta_desc' => [
                        'label' => 'Meta Description',
                        'type' => 'textarea',
                        'default' => 'Learn how Trust Bridge Funding underwrites commercial capital on cash flow — $3B+ facilitated for 55,000+ U.S. businesses with decisions in as little as 2 hours.',
                        'max' => 600,
                    ],
                    'page_about_faq_q1' => [
                        'label' => 'FAQ 1 — Question',
                        'type' => 'text',
                        'default' => 'Will checking my eligibility in the 60-second form affect my credit score?',
                        'max' => 300,
                    ],
                    'page_about_faq_a1' => [
                        'label' => 'FAQ 1 — Answer',
                        'type' => 'editor',
                        'default' => 'No. Submitting your initial pre-qualification request uses a soft credit inquiry only, which has zero impact on your personal or business FICO® score.',
                        'max' => 1500,
                    ],
                    'page_about_faq_q2' => [
                        'label' => 'FAQ 2 — Question',
                        'type' => 'text',
                        'default' => 'How are my financing terms and pricing determined?',
                        'max' => 300,
                    ],
                    'page_about_faq_a2' => [
                        'label' => 'FAQ 2 — Answer',
                        'type' => 'editor',
                        'default' => 'Rather than quoting generic placeholder numbers upfront, our underwriting team evaluates your actual monthly deposit consistency, time in business, industry profile, and requested capital amount. You receive customized, transparent written offers to review with no obligation to accept.',
                        'max' => 1500,
                    ],
                    'page_about_faq_q3' => [
                        'label' => 'FAQ 3 — Question',
                        'type' => 'text',
                        'default' => 'What are the minimum requirements to qualify?',
                        'max' => 300,
                    ],
                    'page_about_faq_a3' => [
                        'label' => 'FAQ 3 — Answer',
                        'type' => 'editor',
                        'default' => 'Most programs require at least 6 months of active U.S. business operations, $15,000 or more in average monthly gross deposits into a business bank account, and a personal credit score starting around 500+.',
                        'max' => 1500,
                    ],
                    'page_about_faq_q4' => [
                        'label' => 'FAQ 4 — Question',
                        'type' => 'text',
                        'default' => 'How quickly can funds be deposited once approved?',
                        'max' => 300,
                    ],
                    'page_about_faq_a4' => [
                        'label' => 'FAQ 4 — Answer',
                        'type' => 'editor',
                        'default' => 'Pre-qualification decisions are commonly issued within 2 business hours. Once you select an offer and complete digital closing verification, funds can be wired to your business checking account the same day or within 24 hours.',
                        'max' => 1500,
                    ],
                    'page_about_s001' => [
                        'label' => 'Image path — blog-owner-construction.jpg',
                        'help' => 'Path under the public folder, e.g. images/hero.jpg',
                        'type' => 'text',
                        'default' => 'images/blog-owner-construction.jpg',
                        'max' => 300,
                    ],
                    'page_about_s002' => [
                        'label' => 'Copy — "Home"',
                        'type' => 'text',
                        'default' => 'Home',
                        'max' => 400,
                    ],
                    'page_about_s003' => [
                        'label' => 'Icon (Lucide) — chevron-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'chevron-right',
                        'max' => 60,
                    ],
                    'page_about_s004' => [
                        'label' => 'Copy — "About Us"',
                        'type' => 'text',
                        'default' => 'About Us',
                        'max' => 400,
                    ],
                    'page_about_s005' => [
                        'label' => 'Copy — "About Trust Bridge Funding"',
                        'type' => 'text',
                        'default' => 'About Trust Bridge Funding',
                        'max' => 400,
                    ],
                    'page_about_s006' => [
                        'label' => 'Copy — "Capital Built on"',
                        'type' => 'text',
                        'default' => '
              Capital Built on ',
                        'max' => 400,
                    ],
                    'page_about_s007' => [
                        'label' => 'Copy — "Trust, Speed & Cash Flow"',
                        'type' => 'text',
                        'default' => 'Trust, Speed & Cash Flow',
                        'max' => 400,
                    ],
                    'page_about_s008' => [
                        'label' => 'Copy — "We built Trust Bridge Funding to close the gap between small business..."',
                        'type' => 'editor',
                        'default' => '
              We built Trust Bridge Funding to close the gap between small businesses and institutional capital — replacing months of bank paperwork with a 60-second check, a 2-hour decision, and same-day funding.
            ',
                        'max' => 2500,
                    ],
                    'page_about_s009' => [
                        'label' => 'Icon (Lucide) — building-2',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'building-2',
                        'max' => 60,
                    ],
                    'page_about_s010' => [
                        'label' => 'Copy — "Capital Facilitated"',
                        'type' => 'text',
                        'default' => ' Capital Facilitated
                ',
                        'max' => 400,
                    ],
                    'page_about_s011' => [
                        'label' => 'Copy — "$3B+"',
                        'type' => 'text',
                        'default' => '$3B+',
                        'max' => 400,
                    ],
                    'page_about_s012' => [
                        'label' => 'Icon (Lucide) — users',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'users',
                        'max' => 60,
                    ],
                    'page_about_s013' => [
                        'label' => 'Copy — "Businesses Served"',
                        'type' => 'text',
                        'default' => ' Businesses Served
                ',
                        'max' => 400,
                    ],
                    'page_about_s014' => [
                        'label' => 'Copy — "55,000+"',
                        'type' => 'text',
                        'default' => '55,000+',
                        'max' => 400,
                    ],
                    'page_about_s015' => [
                        'label' => 'Icon (Lucide) — star',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'star',
                        'max' => 60,
                    ],
                    'page_about_s016' => [
                        'label' => 'Copy — "Client Rating"',
                        'type' => 'text',
                        'default' => ' Client Rating
                ',
                        'max' => 400,
                    ],
                    'page_about_s017' => [
                        'label' => 'Copy — "4.9 / 5"',
                        'type' => 'text',
                        'default' => '4.9 / 5',
                        'max' => 400,
                    ],
                    'page_about_s018' => [
                        'label' => 'Copy — "Check Eligibility Now"',
                        'type' => 'text',
                        'default' => 'Check Eligibility Now',
                        'max' => 400,
                    ],
                    'page_about_s019' => [
                        'label' => 'Icon (Lucide) — arrow-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-right',
                        'max' => 60,
                    ],
                    'page_about_s020' => [
                        'label' => 'Icon (Lucide) — phone',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'phone',
                        'max' => 60,
                    ],
                    'page_about_s021' => [
                        'label' => 'Copy — "(844) 501-8662"',
                        'type' => 'text',
                        'default' => '
                (844) 501-8662
              ',
                        'max' => 400,
                    ],
                    'page_about_s022' => [
                        'label' => 'Copy — "4.9 / 5"',
                        'type' => 'text',
                        'default' => '4.9 / 5',
                        'max' => 400,
                    ],
                    'page_about_s023' => [
                        'label' => 'Copy — "Verified Client Rating"',
                        'type' => 'text',
                        'default' => 'Verified Client Rating',
                        'max' => 400,
                    ],
                    'page_about_s024' => [
                        'label' => 'Copy — "$3B+"',
                        'type' => 'text',
                        'default' => '$3B+',
                        'max' => 400,
                    ],
                    'page_about_s025' => [
                        'label' => 'Copy — "Capital Facilitated"',
                        'type' => 'text',
                        'default' => 'Capital Facilitated',
                        'max' => 400,
                    ],
                    'page_about_s026' => [
                        'label' => 'Copy — "2 Hrs"',
                        'type' => 'text',
                        'default' => '2 Hrs',
                        'max' => 400,
                    ],
                    'page_about_s027' => [
                        'label' => 'Copy — "Approval Decisions"',
                        'type' => 'text',
                        'default' => 'Approval Decisions',
                        'max' => 400,
                    ],
                    'page_about_s028' => [
                        'label' => 'Icon (Lucide) — arrow-left',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-left',
                        'max' => 60,
                    ],
                    'page_about_s029' => [
                        'label' => 'Copy — "Back"',
                        'type' => 'text',
                        'default' => 'Back',
                        'max' => 400,
                    ],
                    'page_about_s030' => [
                        'label' => 'Icon (Lucide) — zap',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'zap',
                        'max' => 60,
                    ],
                    'page_about_s031' => [
                        'label' => 'Copy — "60-Second Eligibility Check"',
                        'type' => 'text',
                        'default' => '60-Second Eligibility Check',
                        'max' => 400,
                    ],
                    'page_about_s032' => [
                        'label' => 'Copy — "Step"',
                        'type' => 'text',
                        'default' => '
                    Step ',
                        'max' => 400,
                    ],
                    'page_about_s033' => [
                        'label' => 'Copy — "of 8 •"',
                        'type' => 'text',
                        'default' => ' of 8 •
                    ',
                        'max' => 400,
                    ],
                    'page_about_s034' => [
                        'label' => 'Copy — "Question 1 of 7"',
                        'type' => 'text',
                        'default' => 'Question 1 of 7',
                        'max' => 400,
                    ],
                    'page_about_s035' => [
                        'label' => 'Copy — "How much business funding do you need?"',
                        'type' => 'text',
                        'default' => '
                  How much business funding do you need?
                ',
                        'max' => 400,
                    ],
                    'page_about_s036' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_about_s037' => [
                        'label' => 'Copy — "Question 2 of 7"',
                        'type' => 'text',
                        'default' => 'Question 2 of 7',
                        'max' => 400,
                    ],
                    'page_about_s038' => [
                        'label' => 'Copy — "What is the primary purpose of this capital?"',
                        'type' => 'text',
                        'default' => '
                  What is the primary purpose of this capital?
                ',
                        'max' => 400,
                    ],
                    'page_about_s039' => [
                        'label' => 'Icon (Lucide) — opt.icon',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'opt.icon',
                        'max' => 60,
                    ],
                    'page_about_s040' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_about_s041' => [
                        'label' => 'Copy — "Question 3 of 7"',
                        'type' => 'text',
                        'default' => 'Question 3 of 7',
                        'max' => 400,
                    ],
                    'page_about_s042' => [
                        'label' => 'Copy — "How long has your business been operating?"',
                        'type' => 'text',
                        'default' => '
                  How long has your business been operating?
                ',
                        'max' => 400,
                    ],
                    'page_about_s043' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_about_s044' => [
                        'label' => 'Copy — "Question 4 of 7"',
                        'type' => 'text',
                        'default' => 'Question 4 of 7',
                        'max' => 400,
                    ],
                    'page_about_s045' => [
                        'label' => 'Copy — "What is your average monthly gross revenue?"',
                        'type' => 'text',
                        'default' => '
                  What is your average monthly gross revenue?
                ',
                        'max' => 400,
                    ],
                    'page_about_s046' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_about_s047' => [
                        'label' => 'Copy — "Question 5 of 7"',
                        'type' => 'text',
                        'default' => 'Question 5 of 7',
                        'max' => 400,
                    ],
                    'page_about_s048' => [
                        'label' => 'Copy — "What is your estimated personal credit score?"',
                        'type' => 'text',
                        'default' => '
                  What is your estimated personal credit score?
                ',
                        'max' => 400,
                    ],
                    'page_about_s049' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_about_s050' => [
                        'label' => 'Copy — "Question 6 of 7"',
                        'type' => 'text',
                        'default' => 'Question 6 of 7',
                        'max' => 400,
                    ],
                    'page_about_s051' => [
                        'label' => 'Copy — "What is your business entity structure?"',
                        'type' => 'text',
                        'default' => '
                  What is your business entity structure?
                ',
                        'max' => 400,
                    ],
                    'page_about_s052' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_about_s053' => [
                        'label' => 'Copy — "Question 7 of 7"',
                        'type' => 'text',
                        'default' => 'Question 7 of 7',
                        'max' => 400,
                    ],
                    'page_about_s054' => [
                        'label' => 'Copy — "Which industry best describes your business?"',
                        'type' => 'text',
                        'default' => '
                  Which industry best describes your business?
                ',
                        'max' => 400,
                    ],
                    'page_about_s055' => [
                        'label' => 'Icon (Lucide) — opt.icon',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'opt.icon',
                        'max' => 60,
                    ],
                    'page_about_s056' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_about_s057' => [
                        'label' => 'Icon (Lucide) — check-circle-2',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check-circle-2',
                        'max' => 60,
                    ],
                    'page_about_s058' => [
                        'label' => 'Copy — "Profile Complete — Final Step"',
                        'type' => 'text',
                        'default' => 'Profile Complete — Final Step',
                        'max' => 400,
                    ],
                    'page_about_s059' => [
                        'label' => 'Copy — "Where should we send your custom funding offers?"',
                        'type' => 'text',
                        'default' => '
                  Where should we send your custom funding offers?
                ',
                        'max' => 400,
                    ],
                    'page_about_s060' => [
                        'label' => 'Copy — "Reviewing"',
                        'type' => 'text',
                        'default' => '
                  Reviewing ',
                        'max' => 400,
                    ],
                    'page_about_s061' => [
                        'label' => 'Copy — "for"',
                        'type' => 'text',
                        'default' => ' for ',
                        'max' => 400,
                    ],
                    'page_about_s062' => [
                        'label' => 'Copy — "Matching you with direct capital & lending partners..."',
                        'type' => 'text',
                        'default' => 'Matching you with direct capital & lending partners...',
                        'max' => 400,
                    ],
                    'page_about_s063' => [
                        'label' => 'Copy — "Calibrating programs for"',
                        'type' => 'text',
                        'default' => '
                  Calibrating programs for ',
                        'max' => 400,
                    ],
                    'page_about_s064' => [
                        'label' => 'Copy — "based on cash-flow profile."',
                        'type' => 'text',
                        'default' => ' based on cash-flow profile.
                ',
                        'max' => 400,
                    ],
                    'page_about_s065' => [
                        'label' => 'Icon (Lucide) — check-circle-2',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check-circle-2',
                        'max' => 60,
                    ],
                    'page_about_s066' => [
                        'label' => 'Copy — "Pre-Qualification Profile Verified"',
                        'type' => 'text',
                        'default' => '
                      Pre-Qualification Profile Verified
                    ',
                        'max' => 400,
                    ],
                    'page_about_s067' => [
                        'label' => 'Copy — "You\'re Pre-Qualified,"',
                        'type' => 'text',
                        'default' => '
                      You\'re Pre-Qualified, ',
                        'max' => 400,
                    ],
                    'page_about_s068' => [
                        'label' => 'Copy — "Edit Answers"',
                        'type' => 'text',
                        'default' => '
                    Edit Answers
                  ',
                        'max' => 400,
                    ],
                    'page_about_s069' => [
                        'label' => 'Copy — "Estimated Approval Range"',
                        'type' => 'text',
                        'default' => 'Estimated Approval Range',
                        'max' => 400,
                    ],
                    'page_about_s070' => [
                        'label' => 'Copy — "As fast as 2 hours"',
                        'type' => 'text',
                        'default' => 'As fast as 2 hours',
                        'max' => 400,
                    ],
                    'page_about_s071' => [
                        'label' => 'Copy — "Best Program Match:"',
                        'type' => 'text',
                        'default' => '
                    Best Program Match: ',
                        'max' => 400,
                    ],
                    'page_about_s072' => [
                        'label' => 'Copy — "Business Entity"',
                        'type' => 'text',
                        'default' => 'Business Entity',
                        'max' => 400,
                    ],
                    'page_about_s073' => [
                        'label' => 'Copy — "Industry & Tenure"',
                        'type' => 'text',
                        'default' => 'Industry & Tenure',
                        'max' => 400,
                    ],
                    'page_about_s074' => [
                        'label' => 'Copy — "Monthly Revenue"',
                        'type' => 'text',
                        'default' => 'Monthly Revenue',
                        'max' => 400,
                    ],
                    'page_about_s075' => [
                        'label' => 'Copy — "Selected Use"',
                        'type' => 'text',
                        'default' => 'Selected Use',
                        'max' => 400,
                    ],
                    'page_about_s076' => [
                        'label' => 'Copy — "A senior funding specialist has received your profile and will reach ..."',
                        'type' => 'text',
                        'default' => '
                  A senior funding specialist has received your profile and will reach out to ',
                        'max' => 400,
                    ],
                    'page_about_s077' => [
                        'label' => 'Copy — "and"',
                        'type' => 'text',
                        'default' => ' and ',
                        'max' => 400,
                    ],
                    'page_about_s078' => [
                        'label' => 'Copy — "with tailored written term sheets."',
                        'type' => 'text',
                        'default' => ' with tailored written term sheets.
                ',
                        'max' => 400,
                    ],
                    'page_about_s079' => [
                        'label' => 'Icon (Lucide) — lock',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'lock',
                        'max' => 60,
                    ],
                    'page_about_s080' => [
                        'label' => 'Copy — "Soft pull only • Won\'t affect your credit score • 256-bit SSL encrypted"',
                        'type' => 'text',
                        'default' => 'Soft pull only • Won\'t affect your credit score • 256-bit SSL encrypted',
                        'max' => 400,
                    ],
                    'page_about_s081' => [
                        'label' => 'Media text — "A business owner checking plans with her team"',
                        'type' => 'text',
                        'default' => 'A business owner checking plans with her team',
                        'max' => 300,
                    ],
                    'page_about_s082' => [
                        'label' => 'Copy — "Business owners, at work"',
                        'type' => 'text',
                        'default' => 'Business owners, at work',
                        'max' => 400,
                    ],
                    'page_about_s083' => [
                        'label' => 'Copy — "A business owner checking plans with her team"',
                        'type' => 'text',
                        'default' => 'A business owner checking plans with her team',
                        'max' => 400,
                    ],
                    'page_about_s084' => [
                        'label' => 'Copy — "We take time to understand your goals, cash flow, and the realities o..."',
                        'type' => 'text',
                        'default' => 'We take time to understand your goals, cash flow, and the realities of running a growing company.',
                        'max' => 400,
                    ],
                    'page_about_s085' => [
                        'label' => 'Copy — "How we work"',
                        'type' => 'text',
                        'default' => 'How we work ',
                        'max' => 400,
                    ],
                    'page_about_s086' => [
                        'label' => 'Icon (Lucide) — arrow-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-right',
                        'max' => 60,
                    ],
                    'page_about_s087' => [
                        'label' => 'Copy — "Our Story"',
                        'type' => 'text',
                        'default' => 'Our Story',
                        'max' => 400,
                    ],
                    'page_about_s088' => [
                        'label' => 'Copy — "Why We Exist"',
                        'type' => 'text',
                        'default' => '
              Why We Exist
            ',
                        'max' => 400,
                    ],
                    'page_about_s089' => [
                        'label' => 'Copy — "Traditional banks were built for a different economy. Their underwrit..."',
                        'type' => 'editor',
                        'default' => '
                Traditional banks were built for a different economy. Their underwriting committees move slowly, their checklists ignore the realities of modern small business cash flow, and their decisions arrive weeks after the opportunity has passed. Meanwhile, the businesses that power the U.S. economy — restaurants, builders, clinics, carriers, retailers — are told to wait.
              ',
                        'max' => 2500,
                    ],
                    'page_about_s090' => [
                        'label' => 'Copy — "Trust Bridge Funding was founded to fix that. We pair real-time cash-..."',
                        'type' => 'editor',
                        'default' => '
                Trust Bridge Funding was founded to fix that. We pair real-time cash-flow underwriting with a curated network of direct capital and institutional lending partners, so a business owner can go from application to funded account in a single day. Every file is reviewed by a senior advisor who understands your industry — not a faceless algorithm.
              ',
                        'max' => 2500,
                    ],
                    'page_about_s091' => [
                        'label' => 'Copy — "Today, we have facilitated more than $3 billion in commercial capital..."',
                        'type' => 'editor',
                        'default' => '
                Today, we have facilitated more than $3 billion in commercial capital for over 55,000 small and mid-sized businesses across 1,000+ industries, with our corporate office in New York.
              ',
                        'max' => 2500,
                    ],
                    'page_about_s092' => [
                        'label' => 'Copy — "By the Numbers"',
                        'type' => 'text',
                        'default' => 'By the Numbers',
                        'max' => 400,
                    ],
                    'page_about_s093' => [
                        'label' => 'Copy — "Capital Facilitated"',
                        'type' => 'text',
                        'default' => 'Capital Facilitated',
                        'max' => 400,
                    ],
                    'page_about_s094' => [
                        'label' => 'Copy — "$3B+"',
                        'type' => 'text',
                        'default' => '$3B+',
                        'max' => 400,
                    ],
                    'page_about_s095' => [
                        'label' => 'Copy — "Businesses Served"',
                        'type' => 'text',
                        'default' => 'Businesses Served',
                        'max' => 400,
                    ],
                    'page_about_s096' => [
                        'label' => 'Copy — "55,000+"',
                        'type' => 'text',
                        'default' => '55,000+',
                        'max' => 400,
                    ],
                    'page_about_s097' => [
                        'label' => 'Copy — "Industries Covered"',
                        'type' => 'text',
                        'default' => 'Industries Covered',
                        'max' => 400,
                    ],
                    'page_about_s098' => [
                        'label' => 'Copy — "1,000+"',
                        'type' => 'text',
                        'default' => '1,000+',
                        'max' => 400,
                    ],
                    'page_about_s099' => [
                        'label' => 'Copy — "Average Decision Time"',
                        'type' => 'text',
                        'default' => 'Average Decision Time',
                        'max' => 400,
                    ],
                    'page_about_s100' => [
                        'label' => 'Copy — "~2 Hours"',
                        'type' => 'text',
                        'default' => '~2 Hours',
                        'max' => 400,
                    ],
                    'page_about_s101' => [
                        'label' => 'Copy — "Verified Client Rating"',
                        'type' => 'text',
                        'default' => 'Verified Client Rating',
                        'max' => 400,
                    ],
                    'page_about_s102' => [
                        'label' => 'Copy — "4.9 / 5"',
                        'type' => 'text',
                        'default' => '4.9 / 5',
                        'max' => 400,
                    ],
                    'page_about_s103' => [
                        'label' => 'Copy — "What We Stand For"',
                        'type' => 'text',
                        'default' => 'What We Stand For',
                        'max' => 400,
                    ],
                    'page_about_s104' => [
                        'label' => 'Copy — "Our Core Values"',
                        'type' => 'text',
                        'default' => '
            Our Core Values
          ',
                        'max' => 400,
                    ],
                    'page_about_s105' => [
                        'label' => 'Icon (Lucide) — trending-up',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'trending-up',
                        'max' => 60,
                    ],
                    'page_about_s106' => [
                        'label' => 'Copy — "Cash-Flow First Underwriting"',
                        'type' => 'text',
                        'default' => 'Cash-Flow First Underwriting',
                        'max' => 400,
                    ],
                    'page_about_s107' => [
                        'label' => 'Copy — "We underwrite on your actual deposit history — the truest measure of ..."',
                        'type' => 'editor',
                        'default' => 'We underwrite on your actual deposit history — the truest measure of a business\'s health — not on rigid credit formulas designed for a different era.',
                        'max' => 2500,
                    ],
                    'page_about_s108' => [
                        'label' => 'Icon (Lucide) — eye',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'eye',
                        'max' => 60,
                    ],
                    'page_about_s109' => [
                        'label' => 'Copy — "Radical Transparency"',
                        'type' => 'text',
                        'default' => 'Radical Transparency',
                        'max' => 400,
                    ],
                    'page_about_s110' => [
                        'label' => 'Copy — "No generic rate tables, no hidden fees, no bait-and-switch. You recei..."',
                        'type' => 'editor',
                        'default' => 'No generic rate tables, no hidden fees, no bait-and-switch. You receive tailored written offers you can review with zero obligation.',
                        'max' => 2500,
                    ],
                    'page_about_s111' => [
                        'label' => 'Icon (Lucide) — zap',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'zap',
                        'max' => 60,
                    ],
                    'page_about_s112' => [
                        'label' => 'Copy — "Speed With Accountability"',
                        'type' => 'text',
                        'default' => 'Speed With Accountability',
                        'max' => 400,
                    ],
                    'page_about_s113' => [
                        'label' => 'Copy — "Decisions in as little as 2 hours, funded the same day — but never at..."',
                        'type' => 'editor',
                        'default' => 'Decisions in as little as 2 hours, funded the same day — but never at the expense of a structure your business can sustain.',
                        'max' => 2500,
                    ],
                    'page_about_s114' => [
                        'label' => 'Icon (Lucide) — user-check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'user-check',
                        'max' => 60,
                    ],
                    'page_about_s115' => [
                        'label' => 'Copy — "Advisor-Led, Not Algorithm-Only"',
                        'type' => 'text',
                        'default' => 'Advisor-Led, Not Algorithm-Only',
                        'max' => 400,
                    ],
                    'page_about_s116' => [
                        'label' => 'Copy — "Every file is reviewed by a senior funding specialist who knows your ..."',
                        'type' => 'text',
                        'default' => 'Every file is reviewed by a senior funding specialist who knows your industry and walks you through every option.',
                        'max' => 400,
                    ],
                    'page_about_s117' => [
                        'label' => 'Copy — "Streamlined Underwriting"',
                        'type' => 'text',
                        'default' => 'Streamlined Underwriting',
                        'max' => 400,
                    ],
                    'page_about_s118' => [
                        'label' => 'Copy — "From 60-Second Form to Funded Account in 3 Steps"',
                        'type' => 'text',
                        'default' => '
              From 60-Second Form to Funded Account in 3 Steps
            ',
                        'max' => 400,
                    ],
                    'page_about_s119' => [
                        'label' => 'Copy — "When traditional banks slow you down with months of paperwork, Trust ..."',
                        'type' => 'editor',
                        'default' => '
            When traditional banks slow you down with months of paperwork, Trust Bridge Funding blends real-time cash-flow data with dedicated advisors.
          ',
                        'max' => 2500,
                    ],
                    'page_about_s120' => [
                        'label' => 'Copy — "Complete the 60-Second Form"',
                        'type' => 'text',
                        'default' => 'Complete the 60-Second Form',
                        'max' => 400,
                    ],
                    'page_about_s121' => [
                        'label' => 'Copy — "Answer 7 quick questions about your revenue and capital goals. Checki..."',
                        'type' => 'editor',
                        'default' => '
              Answer 7 quick questions about your revenue and capital goals. Checking your eligibility utilizes a soft credit inquiry only—zero impact on your FICO score.
            ',
                        'max' => 2500,
                    ],
                    'page_about_s122' => [
                        'label' => 'Copy — "Compare Custom Offers in ~2 Hours"',
                        'type' => 'text',
                        'default' => 'Compare Custom Offers in ~2 Hours',
                        'max' => 400,
                    ],
                    'page_about_s123' => [
                        'label' => 'Copy — "A senior funding specialist reviews your last 3 months of business ba..."',
                        'type' => 'editor',
                        'default' => '
              A senior funding specialist reviews your last 3 months of business bank statements and walks you through tailored term sheets with full transparency.
            ',
                        'max' => 2500,
                    ],
                    'page_about_s124' => [
                        'label' => 'Copy — "Receive Funds Same Day"',
                        'type' => 'text',
                        'default' => 'Receive Funds Same Day',
                        'max' => 400,
                    ],
                    'page_about_s125' => [
                        'label' => 'Copy — "Sign your digital closing agreement and receive capital via direct AC..."',
                        'type' => 'editor',
                        'default' => '
              Sign your digital closing agreement and receive capital via direct ACH or FedWire into your business checking account—often the very same business day.
            ',
                        'max' => 2500,
                    ],
                    'page_about_s126' => [
                        'label' => 'Copy — "Where We Work"',
                        'type' => 'text',
                        'default' => 'Where We Work',
                        'max' => 400,
                    ],
                    'page_about_s127' => [
                        'label' => 'Copy — "Corporate Office"',
                        'type' => 'text',
                        'default' => '
            Corporate Office
          ',
                        'max' => 400,
                    ],
                    'page_about_s128' => [
                        'label' => 'Icon (Lucide) — building-2',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'building-2',
                        'max' => 60,
                    ],
                    'page_about_s129' => [
                        'label' => 'Copy — "New York"',
                        'type' => 'text',
                        'default' => 'New York',
                        'max' => 400,
                    ],
                    'page_about_s130' => [
                        'label' => 'Copy — "270 Madison Ave, Suite 1406"',
                        'type' => 'text',
                        'default' => '270 Madison Ave, Suite 1406',
                        'max' => 400,
                    ],
                    'page_about_s131' => [
                        'label' => 'Copy — "New York, NY 10016"',
                        'type' => 'text',
                        'default' => 'New York, NY 10016',
                        'max' => 400,
                    ],
                    'page_about_s132' => [
                        'label' => 'Copy — "Capital Acceleration Offer"',
                        'type' => 'text',
                        'default' => '
              Capital Acceleration Offer
            ',
                        'max' => 400,
                    ],
                    'page_about_s133' => [
                        'label' => 'Copy — "Priority Same-Day Underwriting + Dedicated Advisor Review"',
                        'type' => 'text',
                        'default' => '
              Priority Same-Day Underwriting + Dedicated Advisor Review
            ',
                        'max' => 400,
                    ],
                    'page_about_s134' => [
                        'label' => 'Copy — "Complete the 60-second form today to unlock expedited 2-hour underwri..."',
                        'type' => 'editor',
                        'default' => '
              Complete the 60-second form today to unlock expedited 2-hour underwriting and a side-by-side comparison of tailored commercial funding options.
            ',
                        'max' => 2500,
                    ],
                    'page_about_s135' => [
                        'label' => 'Copy — "Start 60-Second Check"',
                        'type' => 'text',
                        'default' => '
              Start 60-Second Check
            ',
                        'max' => 400,
                    ],
                    'page_about_s136' => [
                        'label' => 'Copy — "Call (844) 501-8662"',
                        'type' => 'text',
                        'default' => '
              Call (844) 501-8662
            ',
                        'max' => 400,
                    ],
                ],
            ],
            'page_privacy' => [
                'page' => true,
                'label' => 'Privacy Page',
                'desc' => 'All copy on the /privacy page.',
                'fields' => [
                    'page_privacy_meta_title' => [
                        'label' => 'Meta Title',
                        'type' => 'text',
                        'default' => 'Privacy Policy | Trust Bridge Funding',
                        'max' => 250,
                    ],
                    'page_privacy_meta_desc' => [
                        'label' => 'Meta Description',
                        'type' => 'textarea',
                        'default' => 'How Trust Bridge Funding collects, uses, safeguards, and shares information submitted through this website.',
                        'max' => 600,
                    ],
                    'page_privacy_faq_q1' => [
                        'label' => 'FAQ 1 — Question',
                        'type' => 'text',
                        'default' => '',
                        'max' => 300,
                    ],
                    'page_privacy_faq_a1' => [
                        'label' => 'FAQ 1 — Answer',
                        'type' => 'editor',
                        'default' => '',
                        'max' => 1500,
                    ],
                    'page_privacy_faq_q2' => [
                        'label' => 'FAQ 2 — Question',
                        'type' => 'text',
                        'default' => '',
                        'max' => 300,
                    ],
                    'page_privacy_faq_a2' => [
                        'label' => 'FAQ 2 — Answer',
                        'type' => 'editor',
                        'default' => '',
                        'max' => 1500,
                    ],
                    'page_privacy_s001' => [
                        'label' => 'Image path — blog-cashflow-planning.jpg',
                        'help' => 'Path under the public folder, e.g. images/hero.jpg',
                        'type' => 'text',
                        'default' => 'images/blog-cashflow-planning.jpg',
                        'max' => 300,
                    ],
                    'page_privacy_s002' => [
                        'label' => 'Copy — "Home"',
                        'type' => 'text',
                        'default' => 'Home',
                        'max' => 400,
                    ],
                    'page_privacy_s003' => [
                        'label' => 'Icon (Lucide) — chevron-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'chevron-right',
                        'max' => 60,
                    ],
                    'page_privacy_s004' => [
                        'label' => 'Copy — "Privacy Policy"',
                        'type' => 'text',
                        'default' => 'Privacy Policy',
                        'max' => 400,
                    ],
                    'page_privacy_s005' => [
                        'label' => 'Icon (Lucide) — scale',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'scale',
                        'max' => 60,
                    ],
                    'page_privacy_s006' => [
                        'label' => 'Copy — "Legal & Compliance"',
                        'type' => 'text',
                        'default' => ' Legal & Compliance',
                        'max' => 400,
                    ],
                    'page_privacy_s007' => [
                        'label' => 'Copy — "Privacy Policy"',
                        'type' => 'text',
                        'default' => 'Privacy Policy',
                        'max' => 400,
                    ],
                    'page_privacy_s008' => [
                        'label' => 'Copy — "How Trust Bridge Funding collects, uses, safeguards, and shares infor..."',
                        'type' => 'text',
                        'default' => 'How Trust Bridge Funding collects, uses, safeguards, and shares information submitted through this website.',
                        'max' => 400,
                    ],
                    'page_privacy_s009' => [
                        'label' => 'Media text — "A business owner organizing important records"',
                        'type' => 'text',
                        'default' => 'A business owner organizing important records',
                        'max' => 300,
                    ],
                    'page_privacy_s010' => [
                        'label' => 'Copy — "Business owners, at work"',
                        'type' => 'text',
                        'default' => 'Business owners, at work',
                        'max' => 400,
                    ],
                    'page_privacy_s011' => [
                        'label' => 'Copy — "A business owner organizing important records"',
                        'type' => 'text',
                        'default' => 'A business owner organizing important records',
                        'max' => 400,
                    ],
                    'page_privacy_s012' => [
                        'label' => 'Copy — "We treat the information shared during a business inquiry with care a..."',
                        'type' => 'text',
                        'default' => 'We treat the information shared during a business inquiry with care and explain how it may be used.',
                        'max' => 400,
                    ],
                    'page_privacy_s013' => [
                        'label' => 'Copy — "How we work"',
                        'type' => 'text',
                        'default' => 'How we work ',
                        'max' => 400,
                    ],
                    'page_privacy_s014' => [
                        'label' => 'Icon (Lucide) — arrow-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-right',
                        'max' => 60,
                    ],
                    'page_privacy_s015' => [
                        'label' => 'Copy — "Information we collect"',
                        'type' => 'text',
                        'default' => 'Information we collect',
                        'max' => 400,
                    ],
                    'page_privacy_s016' => [
                        'label' => 'Copy — "When you use the website or request a business-funding review, you ma..."',
                        'type' => 'editor',
                        'default' => 'When you use the website or request a business-funding review, you may provide contact details, business and ownership information, revenue ranges, requested funding details, and information about how you intend to use funds. We may also receive technical information such as browser, device, and site-usage data.',
                        'max' => 2500,
                    ],
                    'page_privacy_s017' => [
                        'label' => 'Copy — "How we use information"',
                        'type' => 'text',
                        'default' => 'How we use information',
                        'max' => 400,
                    ],
                    'page_privacy_s018' => [
                        'label' => 'Copy — "Information may be used to respond to inquiries, evaluate and adminis..."',
                        'type' => 'editor',
                        'default' => 'Information may be used to respond to inquiries, evaluate and administer a requested commercial financing review, communicate about products or applications, maintain website security, improve the site, comply with legal obligations, and prevent fraud.',
                        'max' => 2500,
                    ],
                    'page_privacy_s019' => [
                        'label' => 'Copy — "Sharing"',
                        'type' => 'text',
                        'default' => 'Sharing',
                        'max' => 400,
                    ],
                    'page_privacy_s020' => [
                        'label' => 'Copy — "To respond to a request, we may share relevant information with affil..."',
                        'type' => 'editor',
                        'default' => 'To respond to a request, we may share relevant information with affiliated entities, funding or lending partners, service providers supporting our operations, and professional advisers, subject to applicable law and appropriate safeguards. We do not sell personal information for money. Any sharing treated as a sale, targeted advertising, or a regulated disclosure under applicable state law must be handled in accordance with that law.',
                        'max' => 2500,
                    ],
                    'page_privacy_s021' => [
                        'label' => 'Copy — "Credit inquiries"',
                        'type' => 'text',
                        'default' => 'Credit inquiries',
                        'max' => 400,
                    ],
                    'page_privacy_s022' => [
                        'label' => 'Copy — "The website describes the initial eligibility review as involving a s..."',
                        'type' => 'editor',
                        'default' => 'The website describes the initial eligibility review as involving a soft credit inquiry. A soft inquiry generally does not affect a credit score. Any later credit check, if applicable, should be disclosed and authorized separately before it occurs. The exact process depends on the product and partner.',
                        'max' => 2500,
                    ],
                    'page_privacy_s023' => [
                        'label' => 'Copy — "Security and retention"',
                        'type' => 'text',
                        'default' => 'Security and retention',
                        'max' => 400,
                    ],
                    'page_privacy_s024' => [
                        'label' => 'Copy — "We use reasonable administrative, technical, and organizational safeg..."',
                        'type' => 'editor',
                        'default' => 'We use reasonable administrative, technical, and organizational safeguards designed to protect information. No method of transmission or storage is completely secure. Information is retained as needed for the purposes described here, legal requirements, dispute resolution, and recordkeeping.',
                        'max' => 2500,
                    ],
                    'page_privacy_s025' => [
                        'label' => 'Copy — "Your choices and rights"',
                        'type' => 'text',
                        'default' => 'Your choices and rights',
                        'max' => 400,
                    ],
                    'page_privacy_s026' => [
                        'label' => 'Copy — "Depending on your location, you may have rights to access, correct, d..."',
                        'type' => 'editor',
                        'default' => 'Depending on your location, you may have rights to access, correct, delete, or limit certain processing of personal information. Contact us using the details below to submit a request. We may need to verify your identity and may retain information where permitted or required by law.',
                        'max' => 2500,
                    ],
                    'page_privacy_s027' => [
                        'label' => 'Copy — "Cookies and analytics"',
                        'type' => 'text',
                        'default' => 'Cookies and analytics',
                        'max' => 400,
                    ],
                    'page_privacy_s028' => [
                        'label' => 'Copy — "This site may use essential storage and similar technologies for func..."',
                        'type' => 'editor',
                        'default' => 'This site may use essential storage and similar technologies for functionality, security, analytics, or remembering your display preference. Browser settings may allow you to control some cookies. Disabling them may affect functionality.',
                        'max' => 2500,
                    ],
                    'page_privacy_s029' => [
                        'label' => 'Copy — "Children"',
                        'type' => 'text',
                        'default' => 'Children',
                        'max' => 400,
                    ],
                    'page_privacy_s030' => [
                        'label' => 'Copy — "This website is intended for business owners and is not directed to c..."',
                        'type' => 'editor',
                        'default' => 'This website is intended for business owners and is not directed to children under 13. Do not knowingly submit a child’s personal information.',
                        'max' => 2500,
                    ],
                    'page_privacy_s031' => [
                        'label' => 'Copy — "Changes and contact"',
                        'type' => 'text',
                        'default' => 'Changes and contact',
                        'max' => 400,
                    ],
                    'page_privacy_s032' => [
                        'label' => 'Copy — "We may update this notice as our practices or legal obligations chang..."',
                        'type' => 'text',
                        'default' => 'We may update this notice as our practices or legal obligations change. For privacy questions or requests, email ',
                        'max' => 400,
                    ],
                    'page_privacy_s033' => [
                        'label' => 'Copy — "funding"',
                        'type' => 'text',
                        'default' => 'funding',
                        'max' => 400,
                    ],
                    'page_privacy_s034' => [
                        'label' => 'Copy — ".com"',
                        'type' => 'text',
                        'default' => '.com',
                        'max' => 400,
                    ],
                    'page_privacy_s035' => [
                        'label' => 'Copy — ". This policy is a template and must be reviewed against actual data ..."',
                        'type' => 'text',
                        'default' => '. This policy is a template and must be reviewed against actual data practices and applicable law before publication.',
                        'max' => 400,
                    ],
                    'page_privacy_s036' => [
                        'label' => 'Icon (Lucide) — arrow-left',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-left',
                        'max' => 60,
                    ],
                    'page_privacy_s037' => [
                        'label' => 'Copy — "Back to Home"',
                        'type' => 'text',
                        'default' => ' Back to Home',
                        'max' => 400,
                    ],
                    'page_privacy_s038' => [
                        'label' => 'Copy — "Questions? Contact us"',
                        'type' => 'text',
                        'default' => 'Questions? Contact us ',
                        'max' => 400,
                    ],
                    'page_privacy_s039' => [
                        'label' => 'Icon (Lucide) — arrow-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-right',
                        'max' => 60,
                    ],
                ],
            ],
            'page_terms' => [
                'page' => true,
                'label' => 'Terms Page',
                'desc' => 'All copy on the /terms page.',
                'fields' => [
                    'page_terms_meta_title' => [
                        'label' => 'Meta Title',
                        'type' => 'text',
                        'default' => 'Website Terms of Use | Trust Bridge Funding',
                        'max' => 250,
                    ],
                    'page_terms_meta_desc' => [
                        'label' => 'Meta Description',
                        'type' => 'textarea',
                        'default' => 'Terms that apply when you visit or use the Trust Bridge Funding website.',
                        'max' => 600,
                    ],
                    'page_terms_faq_q1' => [
                        'label' => 'FAQ 1 — Question',
                        'type' => 'text',
                        'default' => '',
                        'max' => 300,
                    ],
                    'page_terms_faq_a1' => [
                        'label' => 'FAQ 1 — Answer',
                        'type' => 'editor',
                        'default' => '',
                        'max' => 1500,
                    ],
                    'page_terms_faq_q2' => [
                        'label' => 'FAQ 2 — Question',
                        'type' => 'text',
                        'default' => '',
                        'max' => 300,
                    ],
                    'page_terms_faq_a2' => [
                        'label' => 'FAQ 2 — Answer',
                        'type' => 'editor',
                        'default' => '',
                        'max' => 1500,
                    ],
                    'page_terms_s001' => [
                        'label' => 'Image path — blog-owner-shop.jpg',
                        'help' => 'Path under the public folder, e.g. images/hero.jpg',
                        'type' => 'text',
                        'default' => 'images/blog-owner-shop.jpg',
                        'max' => 300,
                    ],
                    'page_terms_s002' => [
                        'label' => 'Copy — "Home"',
                        'type' => 'text',
                        'default' => 'Home',
                        'max' => 400,
                    ],
                    'page_terms_s003' => [
                        'label' => 'Icon (Lucide) — chevron-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'chevron-right',
                        'max' => 60,
                    ],
                    'page_terms_s004' => [
                        'label' => 'Copy — "Website Terms of Use"',
                        'type' => 'text',
                        'default' => 'Website Terms of Use',
                        'max' => 400,
                    ],
                    'page_terms_s005' => [
                        'label' => 'Icon (Lucide) — scale',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'scale',
                        'max' => 60,
                    ],
                    'page_terms_s006' => [
                        'label' => 'Copy — "Legal & Compliance"',
                        'type' => 'text',
                        'default' => ' Legal & Compliance',
                        'max' => 400,
                    ],
                    'page_terms_s007' => [
                        'label' => 'Copy — "Website Terms of Use"',
                        'type' => 'text',
                        'default' => 'Website Terms of Use',
                        'max' => 400,
                    ],
                    'page_terms_s008' => [
                        'label' => 'Copy — "Terms that apply when you visit or use the Trust Bridge Funding website."',
                        'type' => 'text',
                        'default' => 'Terms that apply when you visit or use the Trust Bridge Funding website.',
                        'max' => 400,
                    ],
                    'page_terms_s009' => [
                        'label' => 'Media text — "An independent business owner working at her shop"',
                        'type' => 'text',
                        'default' => 'An independent business owner working at her shop',
                        'max' => 300,
                    ],
                    'page_terms_s010' => [
                        'label' => 'Copy — "Business owners, at work"',
                        'type' => 'text',
                        'default' => 'Business owners, at work',
                        'max' => 400,
                    ],
                    'page_terms_s011' => [
                        'label' => 'Copy — "An independent business owner working at her shop"',
                        'type' => 'text',
                        'default' => 'An independent business owner working at her shop',
                        'max' => 400,
                    ],
                    'page_terms_s012' => [
                        'label' => 'Copy — "Understand how this website works and what preliminary information ca..."',
                        'type' => 'text',
                        'default' => 'Understand how this website works and what preliminary information can—and cannot—promise.',
                        'max' => 400,
                    ],
                    'page_terms_s013' => [
                        'label' => 'Copy — "How we work"',
                        'type' => 'text',
                        'default' => 'How we work ',
                        'max' => 400,
                    ],
                    'page_terms_s014' => [
                        'label' => 'Icon (Lucide) — arrow-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-right',
                        'max' => 60,
                    ],
                    'page_terms_s015' => [
                        'label' => 'Copy — "Website use"',
                        'type' => 'text',
                        'default' => 'Website use',
                        'max' => 400,
                    ],
                    'page_terms_s016' => [
                        'label' => 'Copy — "These terms govern access to this website. By using it, you agree to ..."',
                        'type' => 'editor',
                        'default' => 'These terms govern access to this website. By using it, you agree to use the site lawfully and not interfere with its security, operation, or other users’ access. If you do not agree, do not use the site.',
                        'max' => 2500,
                    ],
                    'page_terms_s017' => [
                        'label' => 'Copy — "Informational content only"',
                        'type' => 'text',
                        'default' => 'Informational content only',
                        'max' => 400,
                    ],
                    'page_terms_s018' => [
                        'label' => 'Copy — "Website content is for general informational purposes. It is not an o..."',
                        'type' => 'editor',
                        'default' => 'Website content is for general informational purposes. It is not an offer, commitment to lend, financial, legal, tax, or accounting advice, or a guarantee of eligibility, approval, amount, timing, or terms. Funding availability and any final terms depend on product-specific underwriting, verification, partner requirements, and signed agreements.',
                        'max' => 2500,
                    ],
                    'page_terms_s019' => [
                        'label' => 'Copy — "Applications and communications"',
                        'type' => 'text',
                        'default' => 'Applications and communications',
                        'max' => 400,
                    ],
                    'page_terms_s020' => [
                        'label' => 'Copy — "Submitting a form is a request for contact or an initial review, not ..."',
                        'type' => 'editor',
                        'default' => 'Submitting a form is a request for contact or an initial review, not an application approval or contract. Please provide accurate information and do not submit information you are not authorized to provide. A separate consent may be requested for calls, texts, credit inquiries, or electronic records where required.',
                        'max' => 2500,
                    ],
                    'page_terms_s021' => [
                        'label' => 'Copy — "Third-party partners and links"',
                        'type' => 'text',
                        'default' => 'Third-party partners and links',
                        'max' => 400,
                    ],
                    'page_terms_s022' => [
                        'label' => 'Copy — "The site may describe or link to products, partners, or services prov..."',
                        'type' => 'editor',
                        'default' => 'The site may describe or link to products, partners, or services provided by others. Their terms and privacy practices apply to their services. We are not responsible for third-party content or systems, except where applicable law provides otherwise.',
                        'max' => 2500,
                    ],
                    'page_terms_s023' => [
                        'label' => 'Copy — "Intellectual property"',
                        'type' => 'text',
                        'default' => 'Intellectual property',
                        'max' => 400,
                    ],
                    'page_terms_s024' => [
                        'label' => 'Copy — "Site design, text, marks, and other content are owned by or licensed ..."',
                        'type' => 'editor',
                        'default' => 'Site design, text, marks, and other content are owned by or licensed to their respective owners and may not be copied or reused beyond applicable law without permission.',
                        'max' => 2500,
                    ],
                    'page_terms_s025' => [
                        'label' => 'Copy — "Disclaimers and liability"',
                        'type' => 'text',
                        'default' => 'Disclaimers and liability',
                        'max' => 400,
                    ],
                    'page_terms_s026' => [
                        'label' => 'Copy — "The website is provided on an “as is” and “as available” basis to the..."',
                        'type' => 'editor',
                        'default' => 'The website is provided on an “as is” and “as available” basis to the extent permitted by law. Nothing in these terms excludes rights or remedies that cannot lawfully be excluded. To the extent permitted by law, we disclaim implied warranties and are not liable for indirect or consequential loss arising from site use.',
                        'max' => 2500,
                    ],
                    'page_terms_s027' => [
                        'label' => 'Copy — "Changes; governing law"',
                        'type' => 'text',
                        'default' => 'Changes; governing law',
                        'max' => 400,
                    ],
                    'page_terms_s028' => [
                        'label' => 'Copy — "We may update the site or these terms. The governing law, venue, and ..."',
                        'type' => 'editor',
                        'default' => 'We may update the site or these terms. The governing law, venue, and any dispute-resolution provisions must be set by the business and reviewed by counsel before publication; no jurisdiction is specified in this template.',
                        'max' => 2500,
                    ],
                    'page_terms_s029' => [
                        'label' => 'Copy — "Contact"',
                        'type' => 'text',
                        'default' => 'Contact',
                        'max' => 400,
                    ],
                    'page_terms_s030' => [
                        'label' => 'Copy — "Questions about these terms:"',
                        'type' => 'text',
                        'default' => 'Questions about these terms: ',
                        'max' => 400,
                    ],
                    'page_terms_s031' => [
                        'label' => 'Copy — "funding"',
                        'type' => 'text',
                        'default' => 'funding',
                        'max' => 400,
                    ],
                    'page_terms_s032' => [
                        'label' => 'Copy — ".com"',
                        'type' => 'text',
                        'default' => '.com',
                        'max' => 400,
                    ],
                    'page_terms_s033' => [
                        'label' => 'Icon (Lucide) — arrow-left',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-left',
                        'max' => 60,
                    ],
                    'page_terms_s034' => [
                        'label' => 'Copy — "Back to Home"',
                        'type' => 'text',
                        'default' => ' Back to Home',
                        'max' => 400,
                    ],
                    'page_terms_s035' => [
                        'label' => 'Copy — "Questions? Contact us"',
                        'type' => 'text',
                        'default' => 'Questions? Contact us ',
                        'max' => 400,
                    ],
                    'page_terms_s036' => [
                        'label' => 'Icon (Lucide) — arrow-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-right',
                        'max' => 60,
                    ],
                ],
            ],
            'page_estimator' => [
                'page' => true,
                'label' => 'Estimator Page',
                'desc' => 'All copy and images on the /estimator page (the tool itself stays fixed).',
                'fields' => [
                    'page_estimator_meta_title' => [
                        'label' => 'Meta Title',
                        'type' => 'text',
                        'default' => 'Funding Capacity Estimator | Trust Bridge Funding',
                        'max' => 250,
                    ],
                    'page_estimator_meta_desc' => [
                        'label' => 'Meta Description',
                        'type' => 'textarea',
                        'default' => 'Estimate your business borrowing capacity from monthly revenue and time in business. Cash-flow based ranges with no generic rates — get a tailored offer in ~2 hours.',
                        'max' => 600,
                    ],
                    'page_estimator_faq_q1' => [
                        'label' => 'FAQ 1 — Question',
                        'type' => 'text',
                        'default' => 'How does the estimator calculate my range?',
                        'max' => 300,
                    ],
                    'page_estimator_faq_a1' => [
                        'label' => 'FAQ 1 — Answer',
                        'type' => 'editor',
                        'default' => 'The estimator uses a cash-flow model based on your monthly gross deposits and time in business. It produces a preliminary range — your final offer is tailored by an underwriter reviewing your actual bank statements.',
                        'max' => 1500,
                    ],
                    'page_estimator_faq_q2' => [
                        'label' => 'FAQ 2 — Question',
                        'type' => 'text',
                        'default' => 'Why doesn\'t the estimator show rates or APRs?',
                        'max' => 300,
                    ],
                    'page_estimator_faq_a2' => [
                        'label' => 'FAQ 2 — Answer',
                        'type' => 'editor',
                        'default' => 'Because every business has unique deposit frequency, seasonality, and margins. We provide tailored written offers instead of generic estimates that rarely match reality.',
                        'max' => 1500,
                    ],
                    'page_estimator_faq_q3' => [
                        'label' => 'FAQ 3 — Question',
                        'type' => 'text',
                        'default' => 'How accurate is the estimate?',
                        'max' => 300,
                    ],
                    'page_estimator_faq_a3' => [
                        'label' => 'FAQ 3 — Answer',
                        'type' => 'editor',
                        'default' => 'It\'s a directional guide. Completing the 60-second check gives you a precise, underwritten range within about 2 business hours.',
                        'max' => 1500,
                    ],
                    'page_estimator_s001' => [
                        'label' => 'Image path — blog-cashflow-planning.jpg',
                        'help' => 'Path under the public folder, e.g. images/hero.jpg',
                        'type' => 'text',
                        'default' => 'images/blog-cashflow-planning.jpg',
                        'max' => 300,
                    ],
                    'page_estimator_s002' => [
                        'label' => 'Copy — "Home"',
                        'type' => 'text',
                        'default' => 'Home',
                        'max' => 400,
                    ],
                    'page_estimator_s003' => [
                        'label' => 'Icon (Lucide) — chevron-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'chevron-right',
                        'max' => 60,
                    ],
                    'page_estimator_s004' => [
                        'label' => 'Copy — "Estimator"',
                        'type' => 'text',
                        'default' => 'Estimator',
                        'max' => 400,
                    ],
                    'page_estimator_s005' => [
                        'label' => 'Copy — "Cash-Flow Underwriting Model"',
                        'type' => 'text',
                        'default' => 'Cash-Flow Underwriting Model',
                        'max' => 400,
                    ],
                    'page_estimator_s006' => [
                        'label' => 'Copy — "Estimate Your"',
                        'type' => 'text',
                        'default' => '
            Estimate Your ',
                        'max' => 400,
                    ],
                    'page_estimator_s007' => [
                        'label' => 'Copy — "Borrowing Capacity"',
                        'type' => 'text',
                        'default' => 'Borrowing Capacity',
                        'max' => 400,
                    ],
                    'page_estimator_s008' => [
                        'label' => 'Copy — "Adjust the sliders below to preview your estimated funding range. Unl..."',
                        'type' => 'editor',
                        'default' => '
            Adjust the sliders below to preview your estimated funding range. Unlike traditional banks that rely on rigid credit formulas, we evaluate your gross monthly deposits and operational momentum — with zero generic rates guessed upfront.
          ',
                        'max' => 2500,
                    ],
                    'page_estimator_s009' => [
                        'label' => 'Media text — "A small-business owner planning cash flow"',
                        'type' => 'text',
                        'default' => 'A small-business owner planning cash flow',
                        'max' => 300,
                    ],
                    'page_estimator_s010' => [
                        'label' => 'Copy — "Business owners, at work"',
                        'type' => 'text',
                        'default' => 'Business owners, at work',
                        'max' => 400,
                    ],
                    'page_estimator_s011' => [
                        'label' => 'Copy — "A small-business owner planning cash flow"',
                        'type' => 'text',
                        'default' => 'A small-business owner planning cash flow',
                        'max' => 400,
                    ],
                    'page_estimator_s012' => [
                        'label' => 'Copy — "Use a directional estimate as a starting point, then review your real..."',
                        'type' => 'text',
                        'default' => 'Use a directional estimate as a starting point, then review your real business needs with a specialist.',
                        'max' => 400,
                    ],
                    'page_estimator_s013' => [
                        'label' => 'Copy — "How we work"',
                        'type' => 'text',
                        'default' => 'How we work ',
                        'max' => 400,
                    ],
                    'page_estimator_s014' => [
                        'label' => 'Icon (Lucide) — arrow-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-right',
                        'max' => 60,
                    ],
                    'page_estimator_s015' => [
                        'label' => 'Copy — "Cash-Flow Underwriting Model"',
                        'type' => 'text',
                        'default' => 'Cash-Flow Underwriting Model',
                        'max' => 400,
                    ],
                    'page_estimator_s016' => [
                        'label' => 'Copy — "Estimate Your Business Borrowing Capacity"',
                        'type' => 'text',
                        'default' => '
              Estimate Your Business Borrowing Capacity
            ',
                        'max' => 400,
                    ],
                    'page_estimator_s017' => [
                        'label' => 'Copy — "Unlike traditional banks that rely solely on rigid credit formulas, w..."',
                        'type' => 'editor',
                        'default' => '
              Unlike traditional banks that rely solely on rigid credit formulas, we evaluate your gross monthly deposits and operational momentum. Adjust your figures to preview your estimated funding range—with zero generic rates guessed upfront.
            ',
                        'max' => 2500,
                    ],
                    'page_estimator_s018' => [
                        'label' => 'Icon (Lucide) — info',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'info',
                        'max' => 60,
                    ],
                    'page_estimator_s019' => [
                        'label' => 'Copy — "Why don\'t we post generic rates?"',
                        'type' => 'text',
                        'default' => 'Why don\'t we post generic rates?',
                        'max' => 400,
                    ],
                    'page_estimator_s020' => [
                        'label' => 'Copy — "Every business has unique deposit frequency, seasonality, and industr..."',
                        'type' => 'editor',
                        'default' => ' Every business has unique deposit frequency, seasonality, and industry margins. Our underwriters review your actual cash flow so you receive a tailored offer rather than an inflated advertised estimate.
              ',
                        'max' => 2500,
                    ],
                    'page_estimator_s021' => [
                        'label' => 'Copy — "Average Monthly Gross Revenue"',
                        'type' => 'text',
                        'default' => 'Average Monthly Gross Revenue',
                        'max' => 400,
                    ],
                    'page_estimator_s022' => [
                        'label' => 'Copy — "$15,000/mo"',
                        'type' => 'text',
                        'default' => '$15,000/mo',
                        'max' => 400,
                    ],
                    'page_estimator_s023' => [
                        'label' => 'Copy — "$200,000/mo"',
                        'type' => 'text',
                        'default' => '$200,000/mo',
                        'max' => 400,
                    ],
                    'page_estimator_s024' => [
                        'label' => 'Copy — "$400,000+/mo"',
                        'type' => 'text',
                        'default' => '$400,000+/mo',
                        'max' => 400,
                    ],
                    'page_estimator_s025' => [
                        'label' => 'Copy — "Time in Business"',
                        'type' => 'text',
                        'default' => 'Time in Business',
                        'max' => 400,
                    ],
                    'page_estimator_s026' => [
                        'label' => 'Copy — "6 Months"',
                        'type' => 'text',
                        'default' => '6 Months',
                        'max' => 400,
                    ],
                    'page_estimator_s027' => [
                        'label' => 'Copy — "2.5 Years"',
                        'type' => 'text',
                        'default' => '2.5 Years',
                        'max' => 400,
                    ],
                    'page_estimator_s028' => [
                        'label' => 'Copy — "5+ Years"',
                        'type' => 'text',
                        'default' => '5+ Years',
                        'max' => 400,
                    ],
                    'page_estimator_s029' => [
                        'label' => 'Copy — "Primary Use of Capital"',
                        'type' => 'text',
                        'default' => 'Primary Use of Capital',
                        'max' => 400,
                    ],
                    'page_estimator_s030' => [
                        'label' => 'Copy — "Expansion"',
                        'type' => 'text',
                        'default' => 'Expansion',
                        'max' => 400,
                    ],
                    'page_estimator_s031' => [
                        'label' => 'Copy — "Inventory"',
                        'type' => 'text',
                        'default' => 'Inventory',
                        'max' => 400,
                    ],
                    'page_estimator_s032' => [
                        'label' => 'Copy — "Equipment"',
                        'type' => 'text',
                        'default' => 'Equipment',
                        'max' => 400,
                    ],
                    'page_estimator_s033' => [
                        'label' => 'Copy — "Cash Flow"',
                        'type' => 'text',
                        'default' => 'Cash Flow',
                        'max' => 400,
                    ],
                    'page_estimator_s034' => [
                        'label' => 'Copy — "Estimated Qualification Range"',
                        'type' => 'text',
                        'default' => 'Estimated Qualification Range',
                        'max' => 400,
                    ],
                    'page_estimator_s035' => [
                        'label' => 'Copy — "Start 60-Sec Check →"',
                        'type' => 'text',
                        'default' => '
                    Start 60-Sec Check →
                  ',
                        'max' => 400,
                    ],
                    'page_estimator_s036' => [
                        'label' => 'Icon (Lucide) — file-text',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'file-text',
                        'max' => 60,
                    ],
                    'page_estimator_s037' => [
                        'label' => 'Copy — "Docs:"',
                        'type' => 'text',
                        'default' => 'Docs:',
                        'max' => 400,
                    ],
                    'page_estimator_s038' => [
                        'label' => 'Icon (Lucide) — clock',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'clock',
                        'max' => 60,
                    ],
                    'page_estimator_s039' => [
                        'label' => 'Copy — "Decision:"',
                        'type' => 'text',
                        'default' => 'Decision:',
                        'max' => 400,
                    ],
                    'page_estimator_s040' => [
                        'label' => 'Copy — "Under 2 business hours"',
                        'type' => 'text',
                        'default' => ' Under 2 business hours',
                        'max' => 400,
                    ],
                    'page_estimator_s041' => [
                        'label' => 'Copy — "Under the Hood"',
                        'type' => 'text',
                        'default' => 'Under the Hood',
                        'max' => 400,
                    ],
                    'page_estimator_s042' => [
                        'label' => 'Copy — "How Our Cash-Flow Model Works"',
                        'type' => 'text',
                        'default' => '
            How Our Cash-Flow Model Works
          ',
                        'max' => 400,
                    ],
                    'page_estimator_s043' => [
                        'label' => 'Copy — "Deposits Drive Capacity"',
                        'type' => 'text',
                        'default' => 'Deposits Drive Capacity',
                        'max' => 400,
                    ],
                    'page_estimator_s044' => [
                        'label' => 'Copy — "Your average monthly gross deposits are the primary input. Consistent..."',
                        'type' => 'editor',
                        'default' => 'Your average monthly gross deposits are the primary input. Consistent, growing deposits translate directly into higher qualification ranges.',
                        'max' => 2500,
                    ],
                    'page_estimator_s045' => [
                        'label' => 'Copy — "Tenure Multiplies It"',
                        'type' => 'text',
                        'default' => 'Tenure Multiplies It',
                        'max' => 400,
                    ],
                    'page_estimator_s046' => [
                        'label' => 'Copy — "Businesses with 12+ months of operating history unlock higher multipl..."',
                        'type' => 'text',
                        'default' => 'Businesses with 12+ months of operating history unlock higher multipliers and access to larger, longer-horizon programs.',
                        'max' => 400,
                    ],
                    'page_estimator_s047' => [
                        'label' => 'Copy — "Advisors Tailor the Offer"',
                        'type' => 'text',
                        'default' => 'Advisors Tailor the Offer',
                        'max' => 400,
                    ],
                    'page_estimator_s048' => [
                        'label' => 'Copy — "The estimator gives a directional range. A senior underwriter then re..."',
                        'type' => 'editor',
                        'default' => 'The estimator gives a directional range. A senior underwriter then reviews your actual bank statements for a precise, written offer.',
                        'max' => 2500,
                    ],
                    'page_estimator_s049' => [
                        'label' => 'Copy — "Estimator FAQ"',
                        'type' => 'text',
                        'default' => 'Estimator FAQ',
                        'max' => 400,
                    ],
                    'page_estimator_s050' => [
                        'label' => 'Copy — "Questions About the Estimator"',
                        'type' => 'text',
                        'default' => '
            Questions About the Estimator
          ',
                        'max' => 400,
                    ],
                    'page_estimator_s051' => [
                        'label' => 'Icon (Lucide) — chevron-down',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'chevron-down',
                        'max' => 60,
                    ],
                    'page_estimator_s052' => [
                        'label' => 'Copy — "Capital Acceleration Offer"',
                        'type' => 'text',
                        'default' => '
              Capital Acceleration Offer
            ',
                        'max' => 400,
                    ],
                    'page_estimator_s053' => [
                        'label' => 'Copy — "Priority Same-Day Underwriting + Dedicated Advisor Review"',
                        'type' => 'text',
                        'default' => '
              Priority Same-Day Underwriting + Dedicated Advisor Review
            ',
                        'max' => 400,
                    ],
                    'page_estimator_s054' => [
                        'label' => 'Copy — "Complete the 60-second form today to unlock expedited 2-hour underwri..."',
                        'type' => 'editor',
                        'default' => '
              Complete the 60-second form today to unlock expedited 2-hour underwriting and a side-by-side comparison of tailored commercial funding options.
            ',
                        'max' => 2500,
                    ],
                    'page_estimator_s055' => [
                        'label' => 'Copy — "Start 60-Second Check"',
                        'type' => 'text',
                        'default' => '
              Start 60-Second Check
            ',
                        'max' => 400,
                    ],
                    'page_estimator_s056' => [
                        'label' => 'Copy — "Call (844) 501-8662"',
                        'type' => 'text',
                        'default' => '
              Call (844) 501-8662
            ',
                        'max' => 400,
                    ],
                ],
            ],
            'page_offers' => [
                'page' => true,
                'label' => 'Offers Page',
                'desc' => 'All copy and images on the /offers page.',
                'fields' => [
                    'page_offers_meta_title' => [
                        'label' => 'Meta Title',
                        'type' => 'text',
                        'default' => 'Priority Funding Review | Trust Bridge Funding',
                        'max' => 250,
                    ],
                    'page_offers_meta_desc' => [
                        'label' => 'Meta Description',
                        'type' => 'textarea',
                        'default' => 'Request a priority business funding review and compare tailored funding options. Free eligibility check, soft inquiry, no obligation to accept.',
                        'max' => 600,
                    ],
                    'page_offers_faq_q1' => [
                        'label' => 'FAQ 1 — Question',
                        'type' => 'text',
                        'default' => 'Will checking my eligibility in the 60-second form affect my credit score?',
                        'max' => 300,
                    ],
                    'page_offers_faq_a1' => [
                        'label' => 'FAQ 1 — Answer',
                        'type' => 'editor',
                        'default' => 'No. Submitting your initial pre-qualification request uses a soft credit inquiry only, which has zero impact on your personal or business FICO® score.',
                        'max' => 1500,
                    ],
                    'page_offers_faq_q2' => [
                        'label' => 'FAQ 2 — Question',
                        'type' => 'text',
                        'default' => 'How are my financing terms and pricing determined?',
                        'max' => 300,
                    ],
                    'page_offers_faq_a2' => [
                        'label' => 'FAQ 2 — Answer',
                        'type' => 'editor',
                        'default' => 'Rather than quoting generic placeholder numbers upfront, our underwriting team evaluates your actual monthly deposit consistency, time in business, industry profile, and requested capital amount. You receive customized, transparent written offers to review with no obligation to accept.',
                        'max' => 1500,
                    ],
                    'page_offers_faq_q3' => [
                        'label' => 'FAQ 3 — Question',
                        'type' => 'text',
                        'default' => 'What are the minimum requirements to qualify?',
                        'max' => 300,
                    ],
                    'page_offers_faq_a3' => [
                        'label' => 'FAQ 3 — Answer',
                        'type' => 'editor',
                        'default' => 'Most programs require at least 6 months of active U.S. business operations, $15,000 or more in average monthly gross deposits into a business bank account, and a personal credit score starting around 500+.',
                        'max' => 1500,
                    ],
                    'page_offers_faq_q4' => [
                        'label' => 'FAQ 4 — Question',
                        'type' => 'text',
                        'default' => 'How quickly can funds be deposited once approved?',
                        'max' => 300,
                    ],
                    'page_offers_faq_a4' => [
                        'label' => 'FAQ 4 — Answer',
                        'type' => 'editor',
                        'default' => 'Pre-qualification decisions are commonly issued within 2 business hours. Once you select an offer and complete digital closing verification, funds can be wired to your business checking account the same day or within 24 hours.',
                        'max' => 1500,
                    ],
                    'page_offers_s001' => [
                        'label' => 'Image path — blog-owner-transport.jpg',
                        'help' => 'Path under the public folder, e.g. images/hero.jpg',
                        'type' => 'text',
                        'default' => 'images/blog-owner-transport.jpg',
                        'max' => 300,
                    ],
                    'page_offers_s002' => [
                        'label' => 'Copy — "Capital Acceleration Offers"',
                        'type' => 'text',
                        'default' => 'Capital Acceleration Offers',
                        'max' => 400,
                    ],
                    'page_offers_s003' => [
                        'label' => 'Copy — "A Clear Path to"',
                        'type' => 'text',
                        'default' => '
              A Clear Path to ',
                        'max' => 400,
                    ],
                    'page_offers_s004' => [
                        'label' => 'Copy — "Tailored Offers"',
                        'type' => 'text',
                        'default' => 'Tailored Offers',
                        'max' => 400,
                    ],
                    'page_offers_s005' => [
                        'label' => 'Copy — "Complete the quick eligibility check to request a priority review and..."',
                        'type' => 'editor',
                        'default' => '
              Complete the quick eligibility check to request a priority review and compare tailored commercial funding options. Checking is free, and you are under no obligation to accept an offer.
            ',
                        'max' => 2500,
                    ],
                    'page_offers_s006' => [
                        'label' => 'Icon (Lucide) — zap',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'zap',
                        'max' => 60,
                    ],
                    'page_offers_s007' => [
                        'label' => 'Copy — "Decision Speed"',
                        'type' => 'text',
                        'default' => ' Decision Speed
                ',
                        'max' => 400,
                    ],
                    'page_offers_s008' => [
                        'label' => 'Copy — "~2 Hours"',
                        'type' => 'text',
                        'default' => '~2 Hours',
                        'max' => 400,
                    ],
                    'page_offers_s009' => [
                        'label' => 'Icon (Lucide) — shield-check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'shield-check',
                        'max' => 60,
                    ],
                    'page_offers_s010' => [
                        'label' => 'Copy — "Credit Impact"',
                        'type' => 'text',
                        'default' => ' Credit Impact
                ',
                        'max' => 400,
                    ],
                    'page_offers_s011' => [
                        'label' => 'Copy — "None — Soft Pull"',
                        'type' => 'text',
                        'default' => 'None — Soft Pull',
                        'max' => 400,
                    ],
                    'page_offers_s012' => [
                        'label' => 'Icon (Lucide) — wallet',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'wallet',
                        'max' => 60,
                    ],
                    'page_offers_s013' => [
                        'label' => 'Copy — "Funding Range"',
                        'type' => 'text',
                        'default' => ' Funding Range
                ',
                        'max' => 400,
                    ],
                    'page_offers_s014' => [
                        'label' => 'Copy — "$5K – $600K"',
                        'type' => 'text',
                        'default' => '$5K – $600K',
                        'max' => 400,
                    ],
                    'page_offers_s015' => [
                        'label' => 'Copy — "Check Eligibility Now"',
                        'type' => 'text',
                        'default' => 'Check Eligibility Now',
                        'max' => 400,
                    ],
                    'page_offers_s016' => [
                        'label' => 'Icon (Lucide) — arrow-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-right',
                        'max' => 60,
                    ],
                    'page_offers_s017' => [
                        'label' => 'Icon (Lucide) — phone',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'phone',
                        'max' => 60,
                    ],
                    'page_offers_s018' => [
                        'label' => 'Copy — "(844) 501-8662"',
                        'type' => 'text',
                        'default' => '
                (844) 501-8662
              ',
                        'max' => 400,
                    ],
                    'page_offers_s019' => [
                        'label' => 'Copy — "4.9 / 5"',
                        'type' => 'text',
                        'default' => '4.9 / 5',
                        'max' => 400,
                    ],
                    'page_offers_s020' => [
                        'label' => 'Copy — "Verified Client Rating"',
                        'type' => 'text',
                        'default' => 'Verified Client Rating',
                        'max' => 400,
                    ],
                    'page_offers_s021' => [
                        'label' => 'Copy — "$3B+"',
                        'type' => 'text',
                        'default' => '$3B+',
                        'max' => 400,
                    ],
                    'page_offers_s022' => [
                        'label' => 'Copy — "Capital Facilitated"',
                        'type' => 'text',
                        'default' => 'Capital Facilitated',
                        'max' => 400,
                    ],
                    'page_offers_s023' => [
                        'label' => 'Copy — "2 Hrs"',
                        'type' => 'text',
                        'default' => '2 Hrs',
                        'max' => 400,
                    ],
                    'page_offers_s024' => [
                        'label' => 'Copy — "Approval Decisions"',
                        'type' => 'text',
                        'default' => 'Approval Decisions',
                        'max' => 400,
                    ],
                    'page_offers_s025' => [
                        'label' => 'Icon (Lucide) — arrow-left',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-left',
                        'max' => 60,
                    ],
                    'page_offers_s026' => [
                        'label' => 'Copy — "Back"',
                        'type' => 'text',
                        'default' => 'Back',
                        'max' => 400,
                    ],
                    'page_offers_s027' => [
                        'label' => 'Icon (Lucide) — zap',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'zap',
                        'max' => 60,
                    ],
                    'page_offers_s028' => [
                        'label' => 'Copy — "60-Second Eligibility Check"',
                        'type' => 'text',
                        'default' => '60-Second Eligibility Check',
                        'max' => 400,
                    ],
                    'page_offers_s029' => [
                        'label' => 'Copy — "Step"',
                        'type' => 'text',
                        'default' => '
                    Step ',
                        'max' => 400,
                    ],
                    'page_offers_s030' => [
                        'label' => 'Copy — "of 8 •"',
                        'type' => 'text',
                        'default' => ' of 8 •
                    ',
                        'max' => 400,
                    ],
                    'page_offers_s031' => [
                        'label' => 'Copy — "Question 1 of 7"',
                        'type' => 'text',
                        'default' => 'Question 1 of 7',
                        'max' => 400,
                    ],
                    'page_offers_s032' => [
                        'label' => 'Copy — "How much business funding do you need?"',
                        'type' => 'text',
                        'default' => '
                  How much business funding do you need?
                ',
                        'max' => 400,
                    ],
                    'page_offers_s033' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_offers_s034' => [
                        'label' => 'Copy — "Question 2 of 7"',
                        'type' => 'text',
                        'default' => 'Question 2 of 7',
                        'max' => 400,
                    ],
                    'page_offers_s035' => [
                        'label' => 'Copy — "What is the primary purpose of this capital?"',
                        'type' => 'text',
                        'default' => '
                  What is the primary purpose of this capital?
                ',
                        'max' => 400,
                    ],
                    'page_offers_s036' => [
                        'label' => 'Icon (Lucide) — opt.icon',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'opt.icon',
                        'max' => 60,
                    ],
                    'page_offers_s037' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_offers_s038' => [
                        'label' => 'Copy — "Question 3 of 7"',
                        'type' => 'text',
                        'default' => 'Question 3 of 7',
                        'max' => 400,
                    ],
                    'page_offers_s039' => [
                        'label' => 'Copy — "How long has your business been operating?"',
                        'type' => 'text',
                        'default' => '
                  How long has your business been operating?
                ',
                        'max' => 400,
                    ],
                    'page_offers_s040' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_offers_s041' => [
                        'label' => 'Copy — "Question 4 of 7"',
                        'type' => 'text',
                        'default' => 'Question 4 of 7',
                        'max' => 400,
                    ],
                    'page_offers_s042' => [
                        'label' => 'Copy — "What is your average monthly gross revenue?"',
                        'type' => 'text',
                        'default' => '
                  What is your average monthly gross revenue?
                ',
                        'max' => 400,
                    ],
                    'page_offers_s043' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_offers_s044' => [
                        'label' => 'Copy — "Question 5 of 7"',
                        'type' => 'text',
                        'default' => 'Question 5 of 7',
                        'max' => 400,
                    ],
                    'page_offers_s045' => [
                        'label' => 'Copy — "What is your estimated personal credit score?"',
                        'type' => 'text',
                        'default' => '
                  What is your estimated personal credit score?
                ',
                        'max' => 400,
                    ],
                    'page_offers_s046' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_offers_s047' => [
                        'label' => 'Copy — "Question 6 of 7"',
                        'type' => 'text',
                        'default' => 'Question 6 of 7',
                        'max' => 400,
                    ],
                    'page_offers_s048' => [
                        'label' => 'Copy — "What is your business entity structure?"',
                        'type' => 'text',
                        'default' => '
                  What is your business entity structure?
                ',
                        'max' => 400,
                    ],
                    'page_offers_s049' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_offers_s050' => [
                        'label' => 'Copy — "Question 7 of 7"',
                        'type' => 'text',
                        'default' => 'Question 7 of 7',
                        'max' => 400,
                    ],
                    'page_offers_s051' => [
                        'label' => 'Copy — "Which industry best describes your business?"',
                        'type' => 'text',
                        'default' => '
                  Which industry best describes your business?
                ',
                        'max' => 400,
                    ],
                    'page_offers_s052' => [
                        'label' => 'Icon (Lucide) — opt.icon',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'opt.icon',
                        'max' => 60,
                    ],
                    'page_offers_s053' => [
                        'label' => 'Icon (Lucide) — check',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check',
                        'max' => 60,
                    ],
                    'page_offers_s054' => [
                        'label' => 'Icon (Lucide) — check-circle-2',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check-circle-2',
                        'max' => 60,
                    ],
                    'page_offers_s055' => [
                        'label' => 'Copy — "Profile Complete — Final Step"',
                        'type' => 'text',
                        'default' => 'Profile Complete — Final Step',
                        'max' => 400,
                    ],
                    'page_offers_s056' => [
                        'label' => 'Copy — "Where should we send your custom funding offers?"',
                        'type' => 'text',
                        'default' => '
                  Where should we send your custom funding offers?
                ',
                        'max' => 400,
                    ],
                    'page_offers_s057' => [
                        'label' => 'Copy — "Reviewing"',
                        'type' => 'text',
                        'default' => '
                  Reviewing ',
                        'max' => 400,
                    ],
                    'page_offers_s058' => [
                        'label' => 'Copy — "for"',
                        'type' => 'text',
                        'default' => ' for ',
                        'max' => 400,
                    ],
                    'page_offers_s059' => [
                        'label' => 'Copy — "Matching you with direct capital & lending partners..."',
                        'type' => 'text',
                        'default' => 'Matching you with direct capital & lending partners...',
                        'max' => 400,
                    ],
                    'page_offers_s060' => [
                        'label' => 'Copy — "Calibrating programs for"',
                        'type' => 'text',
                        'default' => '
                  Calibrating programs for ',
                        'max' => 400,
                    ],
                    'page_offers_s061' => [
                        'label' => 'Copy — "based on cash-flow profile."',
                        'type' => 'text',
                        'default' => ' based on cash-flow profile.
                ',
                        'max' => 400,
                    ],
                    'page_offers_s062' => [
                        'label' => 'Icon (Lucide) — check-circle-2',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'check-circle-2',
                        'max' => 60,
                    ],
                    'page_offers_s063' => [
                        'label' => 'Copy — "Pre-Qualification Profile Verified"',
                        'type' => 'text',
                        'default' => '
                      Pre-Qualification Profile Verified
                    ',
                        'max' => 400,
                    ],
                    'page_offers_s064' => [
                        'label' => 'Copy — "You\'re Pre-Qualified,"',
                        'type' => 'text',
                        'default' => '
                      You\'re Pre-Qualified, ',
                        'max' => 400,
                    ],
                    'page_offers_s065' => [
                        'label' => 'Copy — "Edit Answers"',
                        'type' => 'text',
                        'default' => '
                    Edit Answers
                  ',
                        'max' => 400,
                    ],
                    'page_offers_s066' => [
                        'label' => 'Copy — "Estimated Approval Range"',
                        'type' => 'text',
                        'default' => 'Estimated Approval Range',
                        'max' => 400,
                    ],
                    'page_offers_s067' => [
                        'label' => 'Copy — "As fast as 2 hours"',
                        'type' => 'text',
                        'default' => 'As fast as 2 hours',
                        'max' => 400,
                    ],
                    'page_offers_s068' => [
                        'label' => 'Copy — "Best Program Match:"',
                        'type' => 'text',
                        'default' => '
                    Best Program Match: ',
                        'max' => 400,
                    ],
                    'page_offers_s069' => [
                        'label' => 'Copy — "Business Entity"',
                        'type' => 'text',
                        'default' => 'Business Entity',
                        'max' => 400,
                    ],
                    'page_offers_s070' => [
                        'label' => 'Copy — "Industry & Tenure"',
                        'type' => 'text',
                        'default' => 'Industry & Tenure',
                        'max' => 400,
                    ],
                    'page_offers_s071' => [
                        'label' => 'Copy — "Monthly Revenue"',
                        'type' => 'text',
                        'default' => 'Monthly Revenue',
                        'max' => 400,
                    ],
                    'page_offers_s072' => [
                        'label' => 'Copy — "Selected Use"',
                        'type' => 'text',
                        'default' => 'Selected Use',
                        'max' => 400,
                    ],
                    'page_offers_s073' => [
                        'label' => 'Copy — "A senior funding specialist has received your profile and will reach ..."',
                        'type' => 'text',
                        'default' => '
                  A senior funding specialist has received your profile and will reach out to ',
                        'max' => 400,
                    ],
                    'page_offers_s074' => [
                        'label' => 'Copy — "and"',
                        'type' => 'text',
                        'default' => ' and ',
                        'max' => 400,
                    ],
                    'page_offers_s075' => [
                        'label' => 'Copy — "with tailored written term sheets."',
                        'type' => 'text',
                        'default' => ' with tailored written term sheets.
                ',
                        'max' => 400,
                    ],
                    'page_offers_s076' => [
                        'label' => 'Icon (Lucide) — lock',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'lock',
                        'max' => 60,
                    ],
                    'page_offers_s077' => [
                        'label' => 'Copy — "Soft pull only • Won\'t affect your credit score • 256-bit SSL encrypted"',
                        'type' => 'text',
                        'default' => 'Soft pull only • Won\'t affect your credit score • 256-bit SSL encrypted',
                        'max' => 400,
                    ],
                    'page_offers_s078' => [
                        'label' => 'Media text — "A small-business owner planning operations beside a commercial truck"',
                        'type' => 'text',
                        'default' => 'A small-business owner planning operations beside a commercial truck',
                        'max' => 300,
                    ],
                    'page_offers_s079' => [
                        'label' => 'Copy — "Built around your business"',
                        'type' => 'text',
                        'default' => 'Built around your business',
                        'max' => 400,
                    ],
                    'page_offers_s080' => [
                        'label' => 'Copy — "One simple check. A focused funding review."',
                        'type' => 'text',
                        'default' => 'One simple check. A focused funding review.',
                        'max' => 400,
                    ],
                    'page_offers_s081' => [
                        'label' => 'Copy — "Share a few basics about your business. A funding specialist can revi..."',
                        'type' => 'editor',
                        'default' => 'Share a few basics about your business. A funding specialist can review your goals and discuss options that may fit your cash flow.',
                        'max' => 2500,
                    ],
                    'page_offers_s082' => [
                        'label' => 'Copy — "Start my eligibility check"',
                        'type' => 'text',
                        'default' => 'Start my eligibility check ',
                        'max' => 400,
                    ],
                    'page_offers_s083' => [
                        'label' => 'Icon (Lucide) — arrow-right',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-right',
                        'max' => 60,
                    ],
                    'page_offers_s084' => [
                        'label' => 'Copy — "What to expect"',
                        'type' => 'text',
                        'default' => 'What to expect',
                        'max' => 400,
                    ],
                    'page_offers_s085' => [
                        'label' => 'Copy — "A straightforward review, built around your needs"',
                        'type' => 'text',
                        'default' => 'A straightforward review, built around your needs',
                        'max' => 400,
                    ],
                    'page_offers_s086' => [
                        'label' => 'Copy — "No generic rate tables or obligation to move forward. Review any writ..."',
                        'type' => 'text',
                        'default' => 'No generic rate tables or obligation to move forward. Review any written offer before making a decision.',
                        'max' => 400,
                    ],
                    'page_offers_s087' => [
                        'label' => 'Icon (Lucide) — timer',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'timer',
                        'max' => 60,
                    ],
                    'page_offers_s088' => [
                        'label' => 'Copy — "Quick eligibility check"',
                        'type' => 'text',
                        'default' => 'Quick eligibility check',
                        'max' => 400,
                    ],
                    'page_offers_s089' => [
                        'label' => 'Copy — "Answer a few questions about your business. The initial check is desc..."',
                        'type' => 'editor',
                        'default' => 'Answer a few questions about your business. The initial check is described as a soft inquiry and does not affect your credit score.',
                        'max' => 2500,
                    ],
                    'page_offers_s090' => [
                        'label' => 'Icon (Lucide) — messages-square',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'messages-square',
                        'max' => 60,
                    ],
                    'page_offers_s091' => [
                        'label' => 'Copy — "Dedicated specialist review"',
                        'type' => 'text',
                        'default' => 'Dedicated specialist review',
                        'max' => 400,
                    ],
                    'page_offers_s092' => [
                        'label' => 'Copy — "Discuss your funding goal, cash flow, and questions with a specialist..."',
                        'type' => 'text',
                        'default' => 'Discuss your funding goal, cash flow, and questions with a specialist—without pressure to accept an offer.',
                        'max' => 400,
                    ],
                    'page_offers_s093' => [
                        'label' => 'Icon (Lucide) — file-check-2',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'file-check-2',
                        'max' => 60,
                    ],
                    'page_offers_s094' => [
                        'label' => 'Copy — "Clear written terms"',
                        'type' => 'text',
                        'default' => 'Clear written terms',
                        'max' => 400,
                    ],
                    'page_offers_s095' => [
                        'label' => 'Copy — "Compare any proposed amount, payment schedule, total obligation, fees..."',
                        'type' => 'text',
                        'default' => 'Compare any proposed amount, payment schedule, total obligation, fees, and conditions before deciding.',
                        'max' => 400,
                    ],
                    'page_offers_s096' => [
                        'label' => 'Copy — "Simple process"',
                        'type' => 'text',
                        'default' => 'Simple process',
                        'max' => 400,
                    ],
                    'page_offers_s097' => [
                        'label' => 'Copy — "What happens after you start"',
                        'type' => 'text',
                        'default' => 'What happens after you start',
                        'max' => 400,
                    ],
                    'page_offers_s098' => [
                        'label' => 'Copy — "Share the basics"',
                        'type' => 'text',
                        'default' => 'Share the basics',
                        'max' => 400,
                    ],
                    'page_offers_s099' => [
                        'label' => 'Copy — "Complete the short eligibility form—about a minute for most business ..."',
                        'type' => 'text',
                        'default' => 'Complete the short eligibility form—about a minute for most business owners.',
                        'max' => 400,
                    ],
                    'page_offers_s100' => [
                        'label' => 'Copy — "Review your profile"',
                        'type' => 'text',
                        'default' => 'Review your profile',
                        'max' => 400,
                    ],
                    'page_offers_s101' => [
                        'label' => 'Copy — "A specialist may follow up to clarify your goals and required documents."',
                        'type' => 'text',
                        'default' => 'A specialist may follow up to clarify your goals and required documents.',
                        'max' => 400,
                    ],
                    'page_offers_s102' => [
                        'label' => 'Copy — "Compare before deciding"',
                        'type' => 'text',
                        'default' => 'Compare before deciding',
                        'max' => 400,
                    ],
                    'page_offers_s103' => [
                        'label' => 'Copy — "Review the written terms carefully. There is no obligation to accept ..."',
                        'type' => 'text',
                        'default' => 'Review the written terms carefully. There is no obligation to accept an offer.',
                        'max' => 400,
                    ],
                    'page_offers_s104' => [
                        'label' => 'Copy — "Start the eligibility check"',
                        'type' => 'text',
                        'default' => 'Start the eligibility check ',
                        'max' => 400,
                    ],
                    'page_offers_s105' => [
                        'label' => 'Icon (Lucide) — arrow-up',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'arrow-up',
                        'max' => 60,
                    ],
                    'page_offers_s106' => [
                        'label' => 'Copy — "Questions before you begin"',
                        'type' => 'text',
                        'default' => 'Questions before you begin',
                        'max' => 400,
                    ],
                    'page_offers_s107' => [
                        'label' => 'Copy — "Frequently asked questions"',
                        'type' => 'text',
                        'default' => 'Frequently asked questions',
                        'max' => 400,
                    ],
                    'page_offers_s108' => [
                        'label' => 'Icon (Lucide) — chevron-down',
                        'help' => 'Icon name from lucide.dev, e.g. wallet or truck',
                        'type' => 'text',
                        'default' => 'chevron-down',
                        'max' => 60,
                    ],
                    'page_offers_s109' => [
                        'label' => 'Copy — "Ready to check eligibility? Start here ↑"',
                        'type' => 'text',
                        'default' => 'Ready to check eligibility? Start here ↑',
                        'max' => 400,
                    ],
                ],
            ],














        ];
    }

    /**
     * Flatten the schema into key => field metadata.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function fields(): array
    {
        $flat = [];

        foreach (static::schema() as $group => $config) {
            foreach ($config['fields'] as $key => $field) {
                $field['group'] = $group;
                $flat[$key] = $field;
            }
        }

        return $flat;
    }

    /**
     * Keys that hold uploaded image paths.
     *
     * @return list<string>
     */
    public static function imageKeys(): array
    {
        return array_keys(array_filter(
            static::fields(),
            fn (array $field): bool => ($field['type'] ?? 'text') === 'image',
        ));
    }

    /**
     * Get a setting value, falling back to the caller default, then the schema default.
     */
    public static function value(string $key, ?string $default = null): ?string
    {
        $value = static::store()[$key] ?? null;

        if ($value === null || $value === '') {
            if ($default !== null) {
                return $default;
            }

            return static::fields()[$key]['default'] ?? null;
        }

        return $value;
    }

    /**
     * Persist a setting value and refresh the per-request cache.
     */
    public static function setValue(string $key, ?string $value): void
    {
        $field = static::fields()[$key] ?? [];

        static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $field['group'] ?? 'general',
                'type' => $field['type'] ?? 'text',
            ],
        );

        static::$store = null;
    }

    /**
     * Resolve a stored image path to a public URL, or null when unset.
     */
    public static function imageUrl(string $key): ?string
    {
        $path = static::value($key);

        if (! is_string($path) || $path === '') {
            return null;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Digits-only href for tel: links derived from the phone setting.
     */
    public static function phoneHref(): string
    {
        return 'tel:'.preg_replace('/[^0-9+]/', '', (string) static::value('contact.phone', ''));
    }

    /**
     * Full brand name for alt text, titles, and structured data.
     */
    public static function brandName(): string
    {
        return (string) (static::value('branding.site_name') ?? 'Trust Bridge Funding');
    }

    /**
     * Two-line fallback wordmark: [primary line, tagline line].
     *
     * @return array{0: string, 1: string}
     */
    public static function brandLines(): array
    {
        $name = static::brandName();
        $tagline = (string) (static::value('branding.tagline') ?? '');
        $lineOne = $name;

        if ($tagline !== '' && str_ends_with(strtolower($name), strtolower($tagline))) {
            $lineOne = trim(substr($name, 0, -strlen($tagline)));
        }

        return [$lineOne !== '' ? $lineOne : $name, $tagline];
    }

    /**
     * Render a headline where [[highlighted]] segments become a gradient span.
     */
    public static function titleWithHighlight(string $value): string
    {
        $escaped = e($value);

        return (string) preg_replace(
            '/\[\[(.+?)\]\]/u',
            '<span class="text-transparent bg-clip-text bg-gradient-to-r from-royal-700 to-royal-500">$1</span>',
            $escaped,
        );
    }

    /**
     * Render body copy where **bolded** segments become strong tags.
     */
    public static function boldText(string $value, string $strongClass = 'text-navy-950 font-semibold'): string
    {
        $escaped = e($value);

        return (string) preg_replace(
            '/\*\*(.+?)\*\*/u',
            '<strong class="'.$strongClass.'">$1</strong>',
            $escaped,
        );
    }

    /**
     * Render an editor (rich HTML) setting value safely.
     *
     * Values saved through the HugeRTE editor are sanitized inline HTML;
     * legacy plain-text values fall back to the **bold** markup renderer.
     */
    public static function richHtml(?string $value, string $strongClass = 'text-navy-950 font-semibold'): string
    {
        if ($value === null || trim($value) === '') {
            return '';
        }

        if (! preg_match('/<[a-z][a-z0-9]*\b/i', $value)) {
            return static::boldText($value, $strongClass);
        }

        return static::sanitizeHtml($value, $strongClass);
    }

    /**
     * Reduce an editor value to plain text (meta, JSON-LD, notifications).
     */
    public static function plainText(?string $value): string
    {
        return html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Allowlist sanitizer for editor HTML output.
     *
     * Keeps inline formatting only (bold, italic, underline, strikethrough,
     * line breaks and links); every other tag or attribute is dropped. Pass
     * $blocks = true to also keep paragraph/heading/list markup for long
     * rich-text bodies (blog posts).
     */
    public static function sanitizeHtml(string $html, string $strongClass = 'text-navy-950 font-semibold', bool $blocks = false): string
    {
        $html = (string) preg_replace(
            '#<(script|style|iframe|object|embed|form|input|textarea|select|button|link|meta|base|svg|math)\b[^>]*>.*?</\1>#is',
            '',
            $html,
        );

        $allowed = '<b><strong><i><em><u><s><br><a>';

        if ($blocks) {
            $allowed .= '<p><h2><h3><h4><ul><ol><li><blockquote>';
        }

        $html = strip_tags($html, $allowed);

        $strongOpen = $strongClass !== '' ? '<strong class="'.$strongClass.'">' : '<strong>';

        return (string) preg_replace_callback(
            '#<(/?)(a|b|strong|i|em|u|s|br|p|h2|h3|h4|ul|ol|li|blockquote)\b([^>]*)>#i',
            function (array $matches) use ($strongOpen): string {
                $closing = $matches[1];
                $tag = strtolower($matches[2]);
                $attrs = $matches[3];

                if ($closing === '/') {
                    return $tag === 'b' ? '</strong>' : '</'.$tag.'>';
                }

                if ($tag === 'br') {
                    return '<br>';
                }

                if ($tag === 'b' || $tag === 'strong') {
                    return $strongOpen;
                }

                if ($tag === 'a') {
                    $href = '';

                    if (preg_match('/href\s*=\s*("([^"]*)"|\'([^\']*)\'|([^\s>]+))/i', $attrs, $match)) {
                        $href = trim($match[2] !== '' ? $match[2] : ($match[3] !== '' ? $match[3] : ($match[4] ?? '')));
                    }

                    if (! preg_match('#^(https?:|mailto:|tel:|/)#i', $href)) {
                        return '<a>';
                    }

                    $target = '';

                    if (preg_match('/target\s*=\s*("|\')?_blank/i', $attrs)) {
                        $target = ' target="_blank"';
                    }

                    return '<a href="'.e($href).'" class="text-royal-600 underline underline-offset-2" rel="noopener noreferrer"'.$target.'>';
                }

                return '<'.$tag.'>';
            },
            $html,
        );
    }

    /**
     * Optional in-page section heading for large settings groups.
     *
     * Fields that share a consecutive section label are rendered under
     * one sub-heading on the settings section screens.
     */
    public static function fieldSection(string $group, string $key): ?string
    {
        if ($group === 'cards') {
            if (preg_match('/^fund_card_(\\d)_/', $key, $m)) {
                return 'Funding Card '.$m[1];
            }

            if (str_starts_with($key, 'fund_card_')) {
                return 'Card Buttons';
            }

            if (str_starts_with($key, 'ind_card_')) {
                return 'Industry Cards';
            }

            if (preg_match('/^test_(\\d)_/', $key, $m)) {
                return 'Testimonial '.$m[1];
            }

            if (str_starts_with($key, 'calc_')) {
                return 'Calculator';
            }

            return null;
        }

        if ($group === 'home') {
            return match (true) {
                str_starts_with($key, 'seo_') => 'SEO',
                str_starts_with($key, 'hero_') => 'Hero',
                str_starts_with($key, 'trust_') => 'Trust Items',
                str_starts_with($key, 'stat_') => 'Stats',
                str_starts_with($key, 'band_') => 'Image Band',
                str_starts_with($key, 'proof_') => 'Proof Strip',
                str_starts_with($key, 'how_') => 'How It Works',
                str_starts_with($key, 'fund_') => 'Funding Section',
                str_starts_with($key, 'calc_') => 'Calculator',
                str_starts_with($key, 'ind_') => 'Industries Section',
                str_starts_with($key, 'test_') => 'Testimonials',
                str_starts_with($key, 'cta_') => 'Calls to Action',
                str_starts_with($key, 'faq_') => 'FAQ',
                str_starts_with($key, 'contact_') => 'Contact Section',
                default => null,
            };
        }

        return null;
    }

    /**
     * Icon shown for a settings group on the hub and section screens.
     */
    public static function groupIcon(string $group): string
    {
        return match ($group) {
            'branding' => 'palette',
            'contact' => 'phone',
            'footer' => 'layout-template',
            'seo' => 'search',
            'home' => 'home',
            'cards' => 'layout-grid',
            'trust' => 'shield-check',
            'cta' => 'badge-percent',
            'page_contact' => 'message-square',
            'page_faq' => 'help-circle',
            'page_blog' => 'newspaper',
            'page_about' => 'building-2',
            'page_privacy' => 'shield',
            'page_terms' => 'scroll-text',
            'page_estimator' => 'calculator',
            'page_offers' => 'sparkles',
            default => str_starts_with($group, 'fo_') ? 'banknote'
                : (str_starts_with($group, 'ind_') ? 'store' : 'file-text'),
        };
    }

    /**
     * Forget the per-request cache (used by writes and test setup).
     */
    public static function flush(): void
    {
        static::$store = null;
    }

    /**
     * Load all settings once per request.
     *
     * Fails open to schema defaults when the settings table has not been
     * migrated yet, so the marketing site never goes down over it.
     *
     * @return array<string, string|null>
     */
    protected static function store(): array
    {
        if (static::$store === null) {
            try {
                static::$store = static::query()->pluck('value', 'key')->all();
            } catch (\Throwable) {
                static::$store = [];
            }
        }

        return static::$store;
    }
}
