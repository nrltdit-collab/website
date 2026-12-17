<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'key',
    'value',
    'group',
    'type',
])]
class Setting extends Model
{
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
                    'fund_card_1_badge' => [
                        'label' => 'Funding Card 1 — Badge',
                        'type' => 'text',
                        'default' => 'Direct Capital',
                        'max' => 80,
                    ],
                    'fund_card_1_title' => [
                        'label' => 'Funding Card 1 — Title',
                        'type' => 'text',
                        'default' => 'Working Capital Loan',
                        'max' => 160,
                    ],
                    'fund_card_1_desc' => [
                        'label' => 'Funding Card 1 — Description',
                        'type' => 'textarea',
                        'default' => 'Fast lump-sum financing designed to stabilize cash flow, purchase bulk inventory, launch marketing, or cover immediate operational opportunities.',
                        'max' => 600,
                    ],
                    'fund_card_1_b1' => [
                        'label' => 'Funding Card 1 — Bullet 1',
                        'type' => 'text',
                        'default' => 'Funding from $5,000 to $600,000',
                        'max' => 160,
                    ],
                    'fund_card_1_b2' => [
                        'label' => 'Funding Card 1 — Bullet 2',
                        'type' => 'text',
                        'default' => 'Daily, weekly, or monthly schedules',
                        'max' => 160,
                    ],
                    'fund_card_1_b3' => [
                        'label' => 'Funding Card 1 — Bullet 3',
                        'type' => 'text',
                        'default' => 'Approvals in as little as 2 hours',
                        'max' => 160,
                    ],
                    'fund_card_2_badge' => [
                        'label' => 'Funding Card 2 — Badge',
                        'type' => 'text',
                        'default' => 'Direct Capital',
                        'max' => 80,
                    ],
                    'fund_card_2_title' => [
                        'label' => 'Funding Card 2 — Title',
                        'type' => 'text',
                        'default' => 'Merchant Cash Advance',
                        'max' => 160,
                    ],
                    'fund_card_2_desc' => [
                        'label' => 'Funding Card 2 — Description',
                        'type' => 'textarea',
                        'default' => 'Ideal for seasonal businesses or fluctuating card sales. Remittances flex naturally with your daily revenue so slower weeks never strain liquidity.',
                        'max' => 600,
                    ],
                    'fund_card_2_b1' => [
                        'label' => 'Funding Card 2 — Bullet 1',
                        'type' => 'text',
                        'default' => 'Evaluated on gross sales, not just FICO',
                        'max' => 160,
                    ],
                    'fund_card_2_b2' => [
                        'label' => 'Funding Card 2 — Bullet 2',
                        'type' => 'text',
                        'default' => 'No hard collateral requirements',
                        'max' => 160,
                    ],
                    'fund_card_2_b3' => [
                        'label' => 'Funding Card 2 — Bullet 3',
                        'type' => 'text',
                        'default' => 'Same-day wire funding available',
                        'max' => 160,
                    ],
                    'fund_card_3_badge' => [
                        'label' => 'Funding Card 3 — Badge',
                        'type' => 'text',
                        'default' => 'Revolving Credit',
                        'max' => 80,
                    ],
                    'fund_card_3_title' => [
                        'label' => 'Funding Card 3 — Title',
                        'type' => 'text',
                        'default' => 'Business Line of Credit',
                        'max' => 160,
                    ],
                    'fund_card_3_desc' => [
                        'label' => 'Funding Card 3 — Description',
                        'type' => 'textarea',
                        'default' => 'Qualify once for a revolving credit facility up to $300,000. Draw capital whenever an expense arises and pay only on the funds you utilize.',
                        'max' => 600,
                    ],
                    'fund_card_3_b1' => [
                        'label' => 'Funding Card 3 — Bullet 1',
                        'type' => 'text',
                        'default' => 'Credit lines up to $300,000',
                        'max' => 160,
                    ],
                    'fund_card_3_b2' => [
                        'label' => 'Funding Card 3 — Bullet 2',
                        'type' => 'text',
                        'default' => 'Replenishes automatically as you repay',
                        'max' => 160,
                    ],
                    'fund_card_3_b3' => [
                        'label' => 'Funding Card 3 — Bullet 3',
                        'type' => 'text',
                        'default' => 'On-demand ACH draws',
                        'max' => 160,
                    ],
                    'fund_card_4_badge' => [
                        'label' => 'Funding Card 4 — Badge',
                        'type' => 'text',
                        'default' => 'Asset-Backed',
                        'max' => 80,
                    ],
                    'fund_card_4_title' => [
                        'label' => 'Funding Card 4 — Title',
                        'type' => 'text',
                        'default' => 'Equipment Financing',
                        'max' => 160,
                    ],
                    'fund_card_4_desc' => [
                        'label' => 'Funding Card 4 — Description',
                        'type' => 'textarea',
                        'default' => 'Purchase or upgrade commercial machinery, vehicles, medical systems, or restaurant equipment without draining your operating cash reserves.',
                        'max' => 600,
                    ],
                    'fund_card_4_b1' => [
                        'label' => 'Funding Card 4 — Bullet 1',
                        'type' => 'text',
                        'default' => 'Equipment acts as built-in collateral',
                        'max' => 160,
                    ],
                    'fund_card_4_b2' => [
                        'label' => 'Funding Card 4 — Bullet 2',
                        'type' => 'text',
                        'default' => 'New and used commercial gear eligible',
                        'max' => 160,
                    ],
                    'fund_card_4_b3' => [
                        'label' => 'Funding Card 4 — Bullet 3',
                        'type' => 'text',
                        'default' => 'Preserves existing bank credit lines',
                        'max' => 160,
                    ],
                    'fund_card_5_badge' => [
                        'label' => 'Funding Card 5 — Badge',
                        'type' => 'text',
                        'default' => 'Growth Capital',
                        'max' => 80,
                    ],
                    'fund_card_5_title' => [
                        'label' => 'Funding Card 5 — Title',
                        'type' => 'text',
                        'default' => 'Long-Term Business Loans',
                        'max' => 160,
                    ],
                    'fund_card_5_desc' => [
                        'label' => 'Funding Card 5 — Description',
                        'type' => 'textarea',
                        'default' => 'Built for established businesses with strong operating histories seeking multi-year capital for location build-outs, acquisitions, or major expansion.',
                        'max' => 600,
                    ],
                    'fund_card_5_b1' => [
                        'label' => 'Funding Card 5 — Bullet 1',
                        'type' => 'text',
                        'default' => 'Predictable fixed monthly schedules',
                        'max' => 160,
                    ],
                    'fund_card_5_b2' => [
                        'label' => 'Funding Card 5 — Bullet 2',
                        'type' => 'text',
                        'default' => 'Larger capital allocations available',
                        'max' => 160,
                    ],
                    'fund_card_5_b3' => [
                        'label' => 'Funding Card 5 — Bullet 3',
                        'type' => 'text',
                        'default' => 'Dedicated underwriting advisor',
                        'max' => 160,
                    ],
                    'fund_card_6_badge' => [
                        'label' => 'Funding Card 6 — Badge',
                        'type' => 'text',
                        'default' => 'Partner Network',
                        'max' => 80,
                    ],
                    'fund_card_6_title' => [
                        'label' => 'Funding Card 6 — Title',
                        'type' => 'text',
                        'default' => 'SBA Loan Programs',
                        'max' => 160,
                    ],
                    'fund_card_6_desc' => [
                        'label' => 'Funding Card 6 — Description',
                        'type' => 'textarea',
                        'default' => 'Streamlined access to SBA-backed financing through our institutional lending partners, helping qualified owners secure long-horizon capital.',
                        'max' => 600,
                    ],
                    'fund_card_6_b1' => [
                        'label' => 'Funding Card 6 — Bullet 1',
                        'type' => 'text',
                        'default' => 'Guided packaging & document prep',
                        'max' => 160,
                    ],
                    'fund_card_6_b2' => [
                        'label' => 'Funding Card 6 — Bullet 2',
                        'type' => 'text',
                        'default' => 'Commercial real estate & expansion use',
                        'max' => 160,
                    ],
                    'fund_card_6_b3' => [
                        'label' => 'Funding Card 6 — Bullet 3',
                        'type' => 'text',
                        'default' => 'Extended repayment horizons',
                        'max' => 160,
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
            default => 'file-text',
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
