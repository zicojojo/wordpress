# Parity checklist — site-six

Source: https://dmtvapesforsale.com
Local target: http://localhost:8085

Static sweep: tasks 1 to 11 built from the site's own `assets/css/tokens.css` and `site.config.json`, with no token values substituted.

## Static checks

- [x] theme.json parses; palette, type scale, spacing, radii, content and shell widths copied from tokens.css.
- [x] HTML block markup balanced; header, footer and card parts resolve.
- [x] Every template has a main landmark with `id="main-content"` and the header carries a skip link.
- [x] Every input has a label: search blocks, catalogue search and WooCommerce checkout fields.
- [x] Theme CSS references only declared custom properties and theme.json palette slugs.
- [x] Import command is WP-CLI-only and has a validation-only `--dry-run`.
- [x] content/MANIFEST.md rows all map to a template and local evidence; `check-manifest.py` exits 0.
- [x] Five native pages exist as entities; WooCommerce shop/cart/checkout/account IDs are set by the build script.
- [x] 17 imported category terms carry source breadcrumb labels; 2 without a breadcrumb fall back to title-case.

Static evidence is reproducible with `python3 parity/static-check.py` and `python check-manifest.py`; both exit 0.

The static data audit records 457 unique products and 850 referenced image files. All 462 manifest rows are built, verified against local evidence and mapped to a block template. Prices and image lists in product evidence match the CSV. Source `category_path` supplies the display label; five breadcrumb-only slugs are not assignments and are not created. Two products have empty source categories and 348 have empty meta descriptions; neither is invented.

## Runtime sweep (Docker socket unavailable in this session)

- [ ] `wp theme activate site-six` and `wp theme check site-six`.
- [ ] Homepage renders header, hero, category rail, product grid, footer with no PHP notices.
- [ ] Source and build compared at 390, 768 and 1440.
- [ ] Product import dry run and repeat import.
- [ ] Cart, checkout, notices and single-product wrapper review.

## Runtime blockers

Docker is installed but `/var/run/docker.sock` is not readable in this session; PHP is unavailable on the host, so `parity/*.php` have been syntax-reviewed and balance-checked but not executed. `site-six.zip` is refreshed only after the static suite passes. No site-two screenshots are cited as site-six visual evidence.
