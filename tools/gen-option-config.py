"""Generate app/Support/OptionForms.php from /tmp/option-form-maps.json."""

import json

maps = json.load(open('/tmp/option-form-maps.json'))

TYPE_BY_KIND = {'text': 'text', 'editor': 'textarea', 'image': 'text'}


def ftype(meta):
    if meta['kind'].startswith('attr:'):
        return 'text'
    return TYPE_BY_KIND.get(meta['kind'], 'text')


def php(v):
    return "'" + str(v).replace("\\", "\\\\").replace("'", "\\'") + "'"


ORDER_FUNDING = [
    'Hero & breadcrumbs', 'Overview', 'Key benefits', 'Common uses',
    'Requirements', 'How it works (3 steps)', 'FAQ', 'Related programs',
    'CTA band',
]

ORDER_INDUSTRY = [
    'Hero & breadcrumbs', 'Industry challenges', 'Funding uses',
    'How it works (3 steps)', 'FAQ', 'Related industries', 'CTA band',
]


def build(family):
    data = maps[family]['sections']
    order = ORDER_FUNDING if family == 'funding' else ORDER_INDUSTRY
    out = []

    identity = [
        ('name', 'Admin list name (product / industry name)', 'text'),
        ('slug', 'URL slug (e.g. sba-loans)', 'text'),
        ('meta_title', 'Meta title (browser tab)', 'text'),
        ('meta_desc', 'Meta description (search results)', 'textarea'),
    ]
    out.append(('Identity & SEO', identity))

    if family == 'funding':
        out.append(('Homepage card', [
            ('card_icon', 'Card icon (Lucide name)', 'text'),
            ('card_badge', 'Badge (small label above the title)', 'text'),
            ('card_title', 'Card title', 'text'),
            ('card_desc', 'Card description', 'textarea'),
            ('card_b1', 'Bullet 1', 'text'),
            ('card_b2', 'Bullet 2', 'text'),
            ('card_b3', 'Bullet 3', 'text'),
        ]))
    else:
        out.append(('Homepage card', [
            ('card_icon', 'Card icon (Lucide name)', 'text'),
            ('card_title', 'Card title', 'text'),
            ('card_desc', 'Card description', 'textarea'),
        ]))

    faq_keys = []
    for sname in order:
        items = data.get(sname)
        if not items:
            continue
        fields = []
        for key, meta in items:
            key = key.lstrip('_')
            if key in ('meta_title', 'meta_desc'):
                continue
            if key.startswith('faq_'):
                if key not in faq_keys:
                    faq_keys.append(key)
                continue
            if key.startswith('rel_'):
                continue
            fields.append((key, meta['role'], ftype(meta)))
        if sname == 'FAQ':
            n = 1
            while f'faq_q{n}' in faq_keys or f'faq_q{n}' in [k for k, _, _ in fields]:
                fields.append((f'faq_q{n}', f'Question {n}', 'text'))
                fields.append((f'faq_a{n}', f'Answer {n}', 'textarea'))
                n += 1
        if sname.startswith('Related'):
            rels = 3 if family == 'funding' else 4
            for i in range(1, rels + 1):
                fields.append((f'rel_key{i}', f'Related item {i} - URL slug of the target page', 'text'))
                if family == 'funding':
                    fields.append((f'rel_name{i}', f'Related item {i} - product name (Select button)', 'text'))
        out.append((sname, fields))
    return out


def emit(rows):
    chunks = []
    for sname, fields in rows:
        frows = ",\n".join(
            "                " + php(k) + " => [" + php(l) + ", " + php(t) + "]"
            for k, l, t in fields
        )
        chunks.append("            " + php(sname) + " => [\n" + frows + "\n            ],")
    return "\n".join(chunks)


funding = build('funding')
industry = build('industry')

tpl = """<?php

namespace App\\Support;

/**
 * Section maps for the Funding Option / Industry admin forms.
 *
 * Each section is a fieldset on the form; each field entry is
 * [key, label, type] where type is text or textarea.
 */
class OptionForms
{
    /**
     * Funding option form sections, in template order.
     *
     * @return array<string, array<int, array{0: string, 1: string, 2: string}>>
     */
    public static function funding(): array
    {
        return [
%s
        ];
    }

    /**
     * Industry form sections, in template order.
     *
     * @return array<string, array<int, array{0: string, 1: string, 2: string}>>
     */
    public static function industry(): array
    {
        return [
%s
        ];
    }

    /**
     * Flat key => [label, type] lookup built from a sections map.
     *
     * @return array<string, array{0: string, 1: string}>
     */
    public static function fields(array $sections): array
    {
        $out = [];
        foreach ($sections as $fields) {
            foreach ($fields as [$key, $label, $type]) {
                $out[$key] = [$label, $type];
            }
        }

        return $out;
    }
}
"""

open('app/Support/OptionForms.php', 'w').write(tpl % (emit(funding), emit(industry)))

for fam, secs in [('funding', funding), ('industry', industry)]:
    total = sum(len(f) for _, f in secs)
    print(fam, ':', len(secs), 'sections,', total, 'fields')
    for sname, fields in secs:
        print('   ', sname, len(fields))
