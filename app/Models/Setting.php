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
     * Each field supports: label, type (text|textarea|url|email|image),
     * default, help, required, and max.
     *
     * @return array<string, array{label: string, fields: array<string, array<string, mixed>>}>
     */
    public static function schema(): array
    {
        return [
            'branding' => [
                'label' => 'Branding & Header',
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
                'fields' => [
                    'about' => [
                        'label' => 'Footer About Text',
                        'type' => 'textarea',
                        'default' => 'Streamlined commercial financing solutions designed for small and mid-sized U.S. businesses. Fast underwriting, transparent terms, and dedicated capital specialists.',
                        'max' => 2000,
                    ],
                    'disclosure' => [
                        'label' => 'Commercial Financing Disclosure',
                        'type' => 'textarea',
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
                        'type' => 'textarea',
                        'default' => 'Eligibility and estimated timing are not guarantees. Any financing is subject to verification, underwriting, partner requirements, and final written agreements.',
                        'max' => 2000,
                        'help' => 'Shown under the slim footer used on the Offers page.',
                    ],
                ],
            ],
            'seo' => [
                'label' => 'SEO Defaults',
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
                        'type' => 'textarea',
                        'default' => 'Answer 7 quick questions about your business cash flow. Receive custom-underwritten commercial funding offers in as little as 2 hours—with **zero obligation** and **no hard credit pull**.',
                        'max' => 1000,
                        'help' => 'Wrap text in **double asterisks** to bold it.',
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
                        'type' => 'textarea',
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
                        'type' => 'textarea',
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
                        'type' => 'textarea',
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
                        'type' => 'textarea',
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
                        'type' => 'textarea',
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
                        'type' => 'textarea',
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
                        'type' => 'textarea',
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
                    'cta_badge' => [
                        'label' => 'CTA Band — Badge',
                        'type' => 'text',
                        'default' => 'Capital Acceleration Offer',
                        'max' => 120,
                    ],
                    'cta_title' => [
                        'label' => 'CTA Band — Heading',
                        'type' => 'text',
                        'default' => 'Priority Same-Day Underwriting + Dedicated Advisor Review',
                        'max' => 250,
                    ],
                    'cta_desc' => [
                        'label' => 'CTA Band — Text',
                        'type' => 'textarea',
                        'default' => 'Complete the 60-second form today to unlock expedited 2-hour underwriting and a side-by-side comparison of tailored commercial funding options.',
                        'max' => 600,
                    ],
                    'cta_btn_primary' => [
                        'label' => 'CTA Band — Primary Button',
                        'type' => 'text',
                        'default' => 'Start 60-Second Check',
                        'max' => 80,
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
                        'type' => 'textarea',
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
                        'type' => 'textarea',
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
                        'type' => 'textarea',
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
                        'type' => 'textarea',
                        'default' => 'Pre-qualification decisions are commonly issued within 2 business hours. Once you select an offer and complete digital closing verification, funds can be wired to your business checking account the same day or within 24 hours.',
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
                        'type' => 'textarea',
                        'default' => 'Our commercial capital advisors are available Monday–Friday, 8:30 AM – 7:00 PM EST to help structure the right financing solution for your business.',
                        'max' => 600,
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
