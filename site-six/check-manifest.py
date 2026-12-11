#!/usr/bin/env python3
"""Require a template and verified local WordPress entity for every manifest row."""
import json
import re
import sys
from pathlib import Path
from urllib.parse import urlparse

root = Path(__file__).resolve().parent
manifest = root / 'content/MANIFEST.md'
coverage = root / 'content/built-pages.json'
if not manifest.is_file():
    sys.exit('no manifest')
if not coverage.is_file():
    sys.exit('no verified local entity map; run the Task 13 WordPress verifier')
try:
    result = json.loads(coverage.read_text())
except (ValueError, OSError) as error:
    sys.exit(f'invalid local entity map: {error}')
records = result.get('records', [])
indexed = {r['row']: r for r in records}
errors = []
rows = []
if len(indexed) != len(records):
    errors.append('duplicate row IDs in local entity map')
for line in manifest.read_text().splitlines():
    if not re.match(r'^\| \d+ \|', line):
        continue
    cells = [value.strip().replace('\x00', '|') for value in line.replace('\\|', '\x00').strip('|').split('|')]
    if len(cells) != 8:
        errors.append(f'malformed manifest row: {line}')
        continue
    number, kind, path, slug, template, _, _, built = cells
    number = int(number)
    path, slug = path.strip('`'), slug.strip('`')
    rows.append(number)
    if not re.fullmatch(r'[a-z0-9-]+', template) or not (root / 'storefront/templates' / f'{template}.html').is_file():
        errors.append(f'{number}: template missing or invalid: {template}')
    evidence = root / 'content' / ('posts' if kind == 'post' else 'pages') / f'{kind}-{slug}.json'
    if not evidence.is_file():
        errors.append(f'{number}: source evidence missing')
    local = indexed.get(number, {})
    expected = {'kind': kind, 'slug': slug, 'path': path, 'template': template}
    if not local.get('verified') or not local.get('entity_id') or any(local.get(k) != v for k, v in expected.items()):
        errors.append(f'{number}: no matching verified local entity')
    if urlparse(local.get('url', '')).path.rstrip('/') != path.rstrip('/'):
        errors.append(f'{number}: local URL differs from source path')
    if built != '[x]':
        errors.append(f'{number}: not marked built after verification')
if len(rows) != len(set(rows)):
    errors.append('duplicate manifest row IDs')
if set(rows) != set(indexed) or result.get('verified_rows') != len(rows):
    errors.append('manifest and verified local entity map have different coverage')
if errors:
    print('\n'.join(errors))
    sys.exit(1)
print(f'all {len(rows)} rows have templates and verified local WordPress entities')
