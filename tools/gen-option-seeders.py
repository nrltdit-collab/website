"""Generate FundingOptionSeeder / IndustrySeeder from the Setting::schema defaults."""

import json
import re

import subprocess as _sp
src = _sp.run(['git', 'show', 'HEAD:app/Models/Setting.php'], capture_output=True, text=True).stdout

# pull every 'key' => [... 'default' => '...' ...] entry from schema()
entries = {}
for m in re.finditer(r"'([a-z0-9_]+)' => \[\s*'label' => '(?:[^'\\]|\\.)*',(?:\s*'help' => '(?:[^'\\]|\\.)*',)?\s*'type' => '[a-z]+',\s*'default' => ('(?:[^'\\]|\\.)*')", src):
    key = m.group(1)
    raw = m.group(2)[1:-1]
    entries[key] = raw.replace("\\'", "'").replace('\\\\', '\\')

def php_unesc(s):
    return s.replace("\\'", "'").replace('\\\\', '\\')

def default(key):
    return entries.get(key, '')

FUND = [
    # slug, name, group prefix, card index (0 = none), rels [(slug, name)]
    ('working-capital-loan', 'Working Capital Loan', 'fo_working_capital_loan', 1,
     [('merchant_cash_advance', 'Merchant Cash Advance'), ('business_line_of_credit', 'Business Line of Credit'), ('equipment_financing', 'Equipment Financing')]),
    ('merchant-cash-advance', 'Merchant Cash Advance', 'fo_merchant_cash_advance', 2,
     [('working_capital_loan', 'Working Capital Loan'), ('business_line_of_credit', 'Business Line of Credit'), ('equipment_financing', 'Equipment Financing')]),
    ('business-line-of-credit', 'Business Line of Credit', 'fo_business_line_of_credit', 3,
     [('working_capital_loan', 'Working Capital Loan'), ('merchant_cash_advance', 'Merchant Cash Advance'), ('equipment_financing', 'Equipment Financing')]),
    ('equipment-financing', 'Equipment Financing', 'fo_equipment_financing', 4,
     [('working_capital_loan', 'Working Capital Loan'), ('merchant_cash_advance', 'Merchant Cash Advance'), ('business_line_of_credit', 'Business Line of Credit')]),
    ('long-term-business-loans', 'Long-Term Business Loans', 'fo_long_term_business_loans', 5,
     [('working_capital_loan', 'Working Capital Loan'), ('merchant_cash_advance', 'Merchant Cash Advance'), ('business_line_of_credit', 'Business Line of Credit')]),
    ('sba-loans', 'SBA Loan Programs', 'fo_sba_loans', 6,
     [('working_capital_loan', 'Working Capital Loan'), ('merchant_cash_advance', 'Merchant Cash Advance'), ('business_line_of_credit', 'Business Line of Credit')]),
]

CARD_ICONS = {1: 'briefcase', 2: 'trending-up', 3: 'layers', 4: 'truck', 5: 'landmark', 6: 'shield-check'}

# rows in homepage card order; icons match the original grid
IND = [
    ('restaurants', 'Restaurants', 'ind_restaurants', 'utensils', ['construction', 'healthcare', 'retail', 'transportation']),
    ('construction', 'Construction', 'ind_construction', 'hard-hat', ['restaurants', 'healthcare', 'retail', 'transportation']),
    ('healthcare', 'Healthcare', 'ind_healthcare', 'heart-pulse', ['restaurants', 'construction', 'retail', 'transportation']),
    ('retail', 'Retail', 'ind_retail', 'shopping-bag', ['restaurants', 'construction', 'healthcare', 'transportation']),
    ('transportation', 'Transportation', 'ind_transportation', 'truck', ['restaurants', 'construction', 'healthcare', 'retail']),
    ('consulting', 'Consulting', 'ind_consulting', 'briefcase', ['restaurants', 'construction', 'healthcare', 'retail']),
    ('landscaping', 'Landscaping', 'ind_landscaping', 'trees', ['restaurants', 'construction', 'healthcare', 'retail']),
    ('auto-gas', 'Auto & Gas', 'ind_auto_gas', 'fuel', ['restaurants', 'construction', 'healthcare', 'retail']),
]

CONTENT_RE = re.compile(r"^(s\d+|faq_q\d+|faq_a\d+)$")

# meta comes from the route SEO fallbacks (original page meta)
import subprocess
routes = subprocess.run(['git', 'show', 'HEAD:routes/web.php'], capture_output=True, text=True).stdout
ROUTE_META = {}
for m in re.finditer(r"Route::view\('/(?:funding-options|industries)/([a-z-]+)', '[^']+', \['seoTitle' => '((?:[^'\\]|\\.)*)', 'seoDescription' => ((?:'(?:[^'\\]|\\.)*'|\"(?:[^\"\\]|\\.)*\"))", routes):
    desc = m.group(3)
    if desc.startswith(chr(34)):
        desc = desc[1:-1].replace('\\"', chr(34)).replace('\\\\', '\\')
    else:
        desc = php_unesc(desc[1:-1])
    ROUTE_META[m.group(1)] = (php_unesc(m.group(2)), desc)


def build_content(prefix, rels, with_names):
    content = {}
    for key, val in entries.items():
        if not key.startswith(prefix + '_'):
            continue
        suffix = key[len(prefix) + 1:]
        if CONTENT_RE.match(suffix):
            content[suffix] = val
    for i, rel in enumerate(rels, start=1):
        content[f'rel_key{i}'] = rel[0]
        if with_names:
            content[f'rel_name{i}'] = rel[1]
    return dict(sorted(content.items()))


def seeder(class_name, model, rows):
    body = []
    for row in rows:
        body.append("            [\n"
                    "                'slug' => " + q(row['slug']) + ",\n"
                    "                'name' => " + q(row['name']) + ",\n"
                    "                'meta_title' => " + q(row['meta_title']) + ",\n"
                    "                'meta_description' => " + q(row['meta_description']) + ",\n"
                    + ("                'card' => json_decode(<<<'JSON'\n" + json.dumps(row['card'], ensure_ascii=False) + "\nJSON, true),\n" if 'card' in row else "")
                    + "                'content' => json_decode(<<<'JSON'\n" + json.dumps(row['content'], ensure_ascii=False, indent=2) + "\nJSON, true),\n"
                    "                'published' => true,\n"
                    "            ],")
    return f"""<?php

namespace Database\\Seeders;

use App\\Models\\{model};
use Illuminate\\Database\\Console\\Seeds\\WithoutModelEvents;
use Illuminate\\Database\\Seeder;

class {class_name} extends Seeder
{{
    use WithoutModelEvents;

    /**
     * Seed the starter pages (content migrated from the original static pages).
     */
    public function run(): void
    {{
        $rows = [
{chr(10).join(body)}
        ];

        foreach ($rows as $row) {{
            {model}::query()->updateOrCreate(['slug' => $row['slug']], $row);
        }}
    }}
}}
"""


def q(v):
    return "'" + str(v).replace("\\", "\\\\").replace("'", "\\'") + "'"


fund_rows = []
for slug, name, prefix, card_idx, rels in FUND:
    row = {
        'slug': slug,
        'name': name,
        'meta_title': ROUTE_META[slug][0],
        'meta_description': ROUTE_META[slug][1],
        'content': build_content(prefix, rels, True),
    }
    if card_idx:
        n = card_idx
        row['card'] = {
            'icon': CARD_ICONS[n],
            'badge': default(f'fund_card_{n}_badge'),
            'title': default(f'fund_card_{n}_title'),
            'desc': default(f'fund_card_{n}_desc'),
            'b1': default(f'fund_card_{n}_b1'),
            'b2': default(f'fund_card_{n}_b2'),
            'b3': default(f'fund_card_{n}_b3'),
        }
    fund_rows.append(row)

# industry homepage cards (ind_card_N_* settings), in grid order
IND_CARD_INDEX = {'restaurants': 1, 'construction': 2, 'healthcare': 3, 'retail': 4,
                  'transportation': 5, 'consulting': 6, 'landscaping': 7, 'auto-gas': 8}

ind_rows = []
for slug, name, prefix, icon, rels in IND:
    n = IND_CARD_INDEX[slug]
    ind_rows.append({
        'slug': slug,
        'name': name,
        'meta_title': ROUTE_META[slug][0],
        'meta_description': ROUTE_META[slug][1],
        'card': {
            'icon': icon,
            'title': default(f'ind_card_{n}_title'),
            'desc': default(f'ind_card_{n}_desc'),
        },
        'content': build_content(prefix, [(r, None) for r in rels], False),
    })

open('database/seeders/FundingOptionSeeder.php', 'w', encoding='utf-8').write(
    seeder('FundingOptionSeeder', 'FundingOption', fund_rows))
open('database/seeders/IndustrySeeder.php', 'w', encoding='utf-8').write(
    seeder('IndustrySeeder', 'Industry', ind_rows))

print('funding rows:', [(r['slug'], len(r['content'])) for r in fund_rows])
print('industry rows:', [(r['slug'], len(r['content'])) for r in ind_rows])
print('sample meta:', fund_rows[0]['meta_title'][:60], '|', fund_rows[0]['meta_description'][:60])
