# Parity checklist — site-eight

Source: https://Synedicauk.co.uk
Local target: http://localhost:8087

Static sweep: tasks 1 to 11 built from the site's own `assets/css/tokens.css` and `site.config.json`, with no token values substituted.

## Static checks

- [x] theme.json parses; palette, type scale, spacing, radii, content and shell widths copied from tokens.css.
- [x] HTML block markup balanced; header, footer and card parts resolve.
- [x] Every template has a main landmark with `id="main-content"` and the header carries a skip link.
- [x] Every input has a label: search blocks, catalogue search and WooCommerce checkout fields.
- [x] Theme CSS references only declared custom properties and theme.json palette slugs.
- [x] Import command is WP-CLI-only and has a validation-only `--dry-run`.
- [x] content/MANIFEST.md rows all map to a template and local evidence; `check-manifest.py` exits 0.

## Runtime sweep (Docker socket unavailable in this session)

- [ ] `wp theme activate site-eight` and `wp theme check site-eight`.
- [ ] Homepage renders header, hero, category rail, product grid, footer with no PHP notices.
- [ ] Source and build compared at 390, 768 and 1440.
- [ ] Product import dry run and repeat import.
- [ ] Cart, checkout, notices and single-product wrapper review.
