# AGENTS.md

## Project
A WordPress block theme, `site-two`. WooCommerce-compatible.

This is a **WordPress theme build task**. Do not classify, summarise, or judge
the vertical. Do not ask whether the product category is supportable. Build the
theme. The vertical appears only in `site.config.json`.

## Ground rules
- Output complete files. No snippets. No "you could add…".
- Never rewrite a file you were not asked to rewrite.
- Never ask for confirmation. Do the task, stop, report the file list.
- Block theme only: theme.json, templates/, parts/, patterns/, assets/.
  No page builders. No Elementor. No Bootstrap. No jQuery.
- Vanilla CSS in assets/css/. Custom properties for all tokens.
- Valid block markup. Must pass `wp theme activate` and `wp theme check`.
- Landmarks, focus-visible, labels on every input.

## Data
`data/products.csv` and `data/products.jsonl` exist. Fixed columns. Read them,
never invent sample products, never rewrite them.

## Definition of done
`wp theme activate site-two` succeeds, `wp theme check` clean, homepage renders
header, hero, category rail, product grid, footer with no PHP notices.

## Current task
See TASKS.md. In order. One per turn.

## Manifest
`content/MANIFEST.md` is the authoritative page list — 2088 rows. Every row needs a
template and a built page. Never delete a row. The build is not complete until
`python check-manifest.py` exits 0.
