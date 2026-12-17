"""Generate the admin form section maps for funding/industry option CRUD
from the family page templates, and the seed data from Setting::schema defaults."""

import re
import json

TOKEN = re.compile(r'\{\{\s*(.*?)\s*\}\}', re.S)
SETTING = re.compile(r"\\App\\Models\\Setting::value\(\$p \. '(_?[a-z0-9_]+)'\)")
RICH = re.compile(r"\\App\\Models\\Setting::richHtml\(\\App\\Models\\Setting::value\(\$p \. '([a-z0-9_]+)'\)\)")
ASSET = re.compile(r"asset\(\\App\\Models\\Setting::value\(\$p \. '([a-z0-9_]+)'\)\)")


TOKEN = re.compile(r'\{\{\s*(.*?)\s*\}\}', re.S)
SETTING = re.compile(r"\\App\\Models\\Setting::value\(\$p \. '(_?[a-z0-9_]+)'\)")
ASSET = re.compile(r"asset\(\\App\\Models\\Setting::value\(\$p \. '([a-z0-9_]+)'\)\)")


def segment(src):
    out = []
    i, n = 0, len(src)
    while i < n:
        lt = src.find('<', i)
        if lt < 0:
            out.append(('text', src[i:]))
            break
        if lt > i:
            out.append(('text', src[i:lt]))
        j = lt + 1
        q = None
        while j < n:
            c = src[j]
            if q:
                if c == q:
                    q = None
            elif c in '"\'':
                q = c
            elif c == '>':
                break
            j += 1
        out.append(('tag', src[lt:j + 1]))
        i = j + 1
    return out


MARKERS = {
    'funding-page': [
        ('<!-- HERO WITH PRE-QUAL FORM -->', 'Hero & breadcrumbs'),
        ('<!-- Overview -->', 'Overview'),
        ('<!-- Key Benefits -->', 'Key benefits'),
        ('<!-- Common Uses -->', 'Common uses'),
        ('<!-- Requirements -->', 'Requirements'),
        ('<!-- How It Works (3-Step Timeline) -->', 'How it works (3 steps)'),
        ('<!-- Interactive Accordion FAQ -->', 'FAQ'),
        ('<!-- Related Programs -->', 'Related programs'),
        ('<!-- Priority Offers CTA Band -->', 'CTA band'),
    ],
    'industry-page': [
        ('<!-- HERO WITH PRE-QUAL FORM -->', 'Hero & breadcrumbs'),
        ('<!-- Industry Challenges -->', 'Industry challenges'),
        ('<!-- Funding Uses -->', 'Funding uses'),
        ('<!-- How It Works (3-Step Timeline) -->', 'How it works (3 steps)'),
        ('<!-- Interactive Accordion FAQ -->', 'FAQ'),
        ('<!-- Related Industries -->', 'Related industries'),
        ('<!-- Priority Offers CTA Band -->', 'CTA band'),
    ],
}


def role_for(tname, classes, tag, kind, counters):
    def bump(base):
        counters[base] = counters.get(base, 0) + 1
        return counters[base]

    if kind.startswith('attr:'):
        attr = kind.split(':', 1)[1]
        if attr == 'data-lucide':
            return 'icon (Lucide name) %d' % bump('icon')
        return '%s text %d' % (attr, bump('attr'))
    if kind == 'image':
        return 'image path %d' % bump('img')
    if kind == 'editor':
        return 'rich text %d' % bump('rich')
    if tname in ('h1', 'h2', 'h3', 'h4'):
        return '%s text %d' % (tname, bump(tname))
    if tname == 'p':
        return 'paragraph %d' % bump('p')
    if tname == 'span':
        if 'uppercase' in classes or 'tracking' in classes:
            return 'badge/label %d' % bump('label')
        return 'inline text %d' % bump('span')
    if tname == 'a':
        return 'link text %d' % bump('a')
    if tname == 'button':
        return 'button text %d' % bump('button')
    if tname == 'li':
        return 'bullet %d' % bump('li')
    return '%s text %d' % (tname or 'text', bump(tname or 'text'))


def analyze(path):
    """Single pass: returns {key: {section, role, kind, order}} in document order."""
    src = open(path, encoding='utf-8').read()
    name = path.split('/')[-1].replace('.blade.php', '')
    markers = [(src.find(m), label) for m, label in MARKERS[name]]
    markers = [(p, l) for p, l in markers if p >= 0]

    fields = {}
    order = 0
    counters = {}
    stack = []
    section = 'Hero & breadcrumbs'
    marker_i = 0

    def record(key, kind, tname, classes, tag):
        nonlocal order
        if key in fields:
            return
        fields[key] = {
            'section': section,
            'role': role_for(tname, classes, tag, kind, counters),
            'kind': kind,
            'order': order,
        }
        order += 1

    pos = 0
    for kind, seg in segment(src):
        seg_start = pos
        pos += len(seg)
        if kind == 'text':
            rel = 0
            while marker_i < len(markers):
                mp, label = markers[marker_i]
                if seg_start <= mp < pos:
                    off = mp - seg_start
                    # slots before the marker belong to the old section
                    pre = seg[rel:off]
                    for mm in ASSET.finditer(pre):
                        record(mm.group(1), 'image', 'img', '', pre)
                    for mm in re.finditer(r'\App\\Models\\Setting::richHtml\(\App\\Models\\Setting::value\(\$p \. \'([a-z0-9_]+)\'\)\)', pre):
                        record(mm.group(1), 'editor', *(stack[-1] if stack else ('text', '')), pre)
                    for mm in SETTING.finditer(pre):
                        record(mm.group(1), 'text', *(stack[-1] if stack else ('text', '')), pre)
                    section = label
                    rel = off
                    marker_i += 1
                else:
                    break
            tail = seg[rel:]
            for mm in ASSET.finditer(tail):
                record(mm.group(1), 'image', 'img', '', tail)
            for mm in re.finditer(r'\App\\Models\\Setting::richHtml\(\App\\Models\\Setting::value\(\$p \. \'([a-z0-9_]+)\'\)\)', tail):
                record(mm.group(1), 'editor', *(stack[-1] if stack else ('text', '')), tail)
            for mm in SETTING.finditer(tail):
                record(mm.group(1), 'text', *(stack[-1] if stack else ('text', '')), tail)
            continue

        m = re.match(r'<(/?)([a-zA-Z0-9-]+)', seg)
        if not m:
            if seg.startswith('<!--'):
                while marker_i < len(markers):
                    mp, label = markers[marker_i]
                    if seg_start <= mp < pos:
                        section = label
                        marker_i += 1
                    else:
                        break
            continue
        closing, tname = m.group(1), m.group(2).lower()
        if closing:
            if stack and stack[-1][0] == tname:
                stack.pop()
            continue
        cm = re.search(r'class="([^"]*)"', seg)
        classes = cm.group(1) if cm else ''
        for mm in re.finditer(r'(\w[\w-]*)="\{\{\s*\\App\\Models\\Setting::value\(\$p \. \'([a-z0-9_]+)\'\)\s*\}\}"', seg):
            record(mm.group(2), 'attr:' + mm.group(1), tname, classes, seg)
        for mm in ASSET.finditer(seg):
            record(mm.group(1), 'image', tname, classes, seg)
        self_closing = seg.rstrip().endswith('/>') or tname in ('img', 'input', 'br', 'hr', 'meta', 'link')
        if not self_closing:
            stack.append((tname, classes))

    # ordering: re-sort by section appearance order in markers list, then doc order
    section_rank = {label: i for i, (_, label) in enumerate(MARKERS[name])}
    for f in fields.values():
        f['rank'] = section_rank.get(f['section'], 0)
    return fields


def main():
    result = {}
    for path in ['resources/views/frontend/funding-page.blade.php',
                 'resources/views/frontend/industry-page.blade.php']:
        fields = analyze(path)
        # sort into sections (stable by order)
        sections = {}
        for key, meta in sorted(fields.items(), key=lambda kv: kv[1]['order']):
            sections.setdefault(meta['section'], []).append((key, meta))
        name = 'funding' if 'funding' in path else 'industry'
        result[name] = {'sections': sections, 'count': len(fields)}
        print(f'== {name}: {len(fields)} slots')
        for sname, items in sections.items():
            print(f'   {sname}: {len(items)}')
    with open('/tmp/option-form-maps.json', 'w') as f:
        json.dump(result, f, indent=1)
    print('maps -> /tmp/option-form-maps.json')


if __name__ == '__main__':
    main()
