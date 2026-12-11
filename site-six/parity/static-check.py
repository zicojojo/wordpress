#!/usr/bin/env python3
"""Static build sweep that needs no WordPress runtime."""
import csv
import glob
import json
import re
import subprocess
import sys
from pathlib import Path

root = Path(__file__).resolve().parent.parent
os_chdir = __import__('os').chdir
os_chdir(root)
errors = []


def fail(message):
    errors.append(message)


for filename in glob.glob('**/*.json', recursive=True):
    try:
        json.load(open(filename))
    except (ValueError, OSError) as error:
        fail(f'json {filename}: {error}')

theme = json.load(open('storefront/theme.json'))
config = json.load(open('site.config.json'))
palette = {entry['slug']: entry['color'] for entry in theme['settings']['color']['palette']}
if palette.get('base') != config['tokens']['site-bg'] or palette.get('text') != config['tokens']['site-text']:
    fail('theme palette base/text')
if [int(entry['size'].rstrip('px')) for entry in theme['settings']['typography']['fontSizes']] != config['type_scale']:
    fail('theme font scale')
if [int(entry['size'].rstrip('px')) for entry in theme['settings']['spacing']['spacingSizes']] != config['spacing_scale']:
    fail('theme spacing scale')
if theme['settings']['layout'] != {'contentSize': config['content_max'], 'wideSize': config['shell_max']}:
    fail('theme layout widths')
if theme['settings']['custom']['radii'] != config['radii']:
    fail('theme radii')
declared_templates = {path.stem for path in Path('storefront/templates').glob('*.html')}
for entry in theme.get('customTemplates', []):
    if entry.get('name') not in declared_templates:
        fail(f"customTemplates entry {entry.get('name')} has no template")
for name, area in (('header', 'header'), ('footer', 'footer')):
    if {'name': name, 'title': name.title(), 'area': area} not in theme.get('templateParts', []):
        fail(f'template part {name} not declared in theme.json')

block_files = glob.glob('storefront/**/*.html', recursive=True) + glob.glob('storefront/patterns/*.php')
for filename in block_files:
    text = open(filename).read()
    stack = []
    for match in re.finditer(r'<!--\s*(/)?wp:([a-z0-9/-]+)(.*?)(/)?-->', text, re.S):
        close, name, _, self_closing = match.groups()
        if close:
            if not stack or stack.pop() != name:
                fail(f'unbalanced block {name} in {filename}')
        elif not self_closing:
            stack.append(name)
    if stack:
        fail(f'unclosed blocks {stack} in {filename}')
    for part in re.findall(r'wp:template-part \{"slug":"([a-z0-9-]+)"', text):
        if not Path(f'storefront/parts/{part}.html').is_file():
            fail(f'missing part {part} in {filename}')
    for pattern in re.findall(r'"slug":"site-six/([a-z0-9-]+)"', text):
        if not Path(f'storefront/patterns/{pattern}.php').is_file():
            fail(f'missing pattern {pattern} in {filename}')
    for slug in re.findall(r'var:preset\|color\|([a-z0-9-]+)', text):
        if slug not in palette:
            fail(f'unknown palette {slug} in {filename}')
    for match in re.findall(r'<!-- wp:search (\{.*?\}) /-->', text):
        if '"label"' not in match:
            fail(f'unlabelled search in {filename}')

declared = set(re.findall(r'(--[a-z0-9-]+)\s*:', open('storefront/assets/css/tokens.css').read()))
declared |= set(re.findall(r'(--[a-z0-9-]+)\s*:', open('storefront/assets/css/base.css').read()))
palette_vars = {'--wp--preset--color--' + slug for slug in palette}
for filename in glob.glob('storefront/assets/css/*.css'):
    for name in re.findall(r'var\((--[a-z0-9-]+)', open(filename).read()):
        if name not in declared | palette_vars:
            fail(f'undeclared {name} in {filename}')

tokens = open('storefront/assets/css/tokens.css').read()
if tokens.count(':root') != 1:
    fail('tokens.css must contain one :root')
for name, value in config['tokens'].items():
    expected = f'--token-{name}:' + (f' {value};' if value else ' ;')
    if expected not in tokens:
        fail(f'token {name} missing or changed')

for filename in glob.glob('storefront/templates/*.html'):
    text = open(filename).read()
    if 'id="main-content"' not in text:
        fail(f'no main landmark in {filename}')
    if '{"slug":"header","tagName":"header"}' not in text:
        fail(f'no header part in {filename}')
header = open('storefront/parts/header.html').read()
if 'skip-link' not in header or '#main-content' not in header:
    fail('header skip link')

rows = list(csv.DictReader(open('data/products.csv')))
handles = {row['handle'] for row in rows}
if len(rows) != 457 or len(handles) != len(rows):
    fail(f'CSV rows/uniqueness {len(rows)}/{len(handles)}')
for row in rows:
    if not row['images']:
        fail(f'no images for {row["handle"]}')
    for image in [part.strip() for part in row['images'].split(',') if part.strip()]:
        if not Path(image).is_file() or not Path(image).stat().st_size:
            fail(f'missing image {image}')
    evidence = json.load(open(f'content/pages/product-{row["handle"]}.json'))
    for key in ('price_min', 'price_max', 'images', 'collections'):
        if evidence.get(key) != row[key]:
            fail(f'evidence {row["handle"]} differs on {key}')

manifest_products = set()
seen_rows = set()
for line in open('content/MANIFEST.md'):
    if not re.match(r'^\| \d+ \|', line):
        continue
    cells = [value.strip().replace('\x00', '|') for value in line.replace('\\|', '\x00').strip().strip('|').split('|')]
    if len(cells) != 8:
        fail(f'malformed manifest row {line.strip()}')
        continue
    number, kind, path, slug, template, title, description, built = cells
    path, slug = path.strip('`'), slug.strip('`')
    if int(number) in seen_rows:
        fail(f'duplicate manifest row {number}')
    seen_rows.add(int(number))
    if built != '[x]':
        fail(f'unbuilt manifest row {number}')
    if not Path(f'storefront/templates/{template}.html').is_file():
        fail(f'missing template {template} for row {number}')
    evidence = json.load(open(f'content/pages/{kind}-{slug}.json'))
    for key, expected in (('kind', kind), ('path', path), ('slug', slug), ('template', template), ('title', title), ('meta_description', description)):
        if evidence.get(key) != expected:
            fail(f'evidence {number} differs on {key}')
    if kind == 'product':
        manifest_products.add(slug)
if manifest_products != handles:
    fail('manifest products do not match CSV handles')

coverage = json.load(open('content/built-pages.json'))
records = {record['row']: record for record in coverage['records']}
if len(records) != len(seen_rows) or coverage.get('verified_rows') != len(seen_rows):
    fail('verified entity coverage differs from manifest')
for number in seen_rows:
    record = records.get(number, {})
    if not record.get('verified') or record.get('url', '').replace('http://localhost:8085', '') != record.get('path'):
        fail(f'verified local entity missing for row {number}')

import_source = open('storefront/inc/import-products.php').read()
for column in ('handle', 'title', 'url', 'description_text', 'price_min', 'price_max', 'skus', 'in_stock', 'images', 'collections', 'tags', 'seo_title', 'meta_description', 'category_path'):
    if f"'{column}'" not in import_source:
        fail(f'import schema column {column}')
if 'site-six import-products' not in import_source or "'dry-run'" not in import_source:
    fail('import command or dry-run option')

templates = {path.stem for path in Path('storefront/templates').glob('*.html')}
for page in json.load(open('content/native-pages.json')):
    slug = page['slug']
    expected = {'home': 'front-page', 'shop': 'archive-product'}.get(slug, f'page-{slug}')
    if expected not in templates:
        fail(f'native page {slug} has no {expected} template')
    if slug in ('home', 'shop', 'cart', 'checkout', 'my-account'):
        if not any(re.match(r'^\| \d+ \| page \| `[^`]+` \| `' + slug + r'` \|', line) for line in open('content/MANIFEST.md')):
            fail(f'native page {slug} missing from manifest')
if 'category_path' not in open('data/products.csv').readline():
    fail('CSV lost category_path column')
compose = open('docker-compose.yml').read()
for mount in ('/site-data', '/site-media', '/site-content'):
    if mount not in compose:
        fail(f'cli mount {mount} missing')
label_script = open('parity/update-category-labels.php').read()
for token in ('category_path', 'wp_update_term', 'get_term_by'):
    if token not in label_script:
        fail(f'category label pass missing {token}')

manifest = subprocess.run([sys.executable, 'check-manifest.py'], capture_output=True, text=True)
if manifest.returncode:
    fail('check-manifest.py: ' + manifest.stdout.strip())

result = {
    'manifest_rows': len(seen_rows),
    'templates': len(glob.glob('storefront/templates/*.html')),
    'csv_products': len(rows),
    'media_files': len(glob.glob('media/*')),
    'errors': errors,
}
print(json.dumps(result, indent=2))
sys.exit(bool(errors))
