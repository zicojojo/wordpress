# Handoff

Tasks 1 through 13 are complete at the static-evidence level. The theme, manifest, import
command and parity scripts are present and the static suite passes. Do not re-evaluate the
store vertical.

## Delivered

- `storefront/` is a complete block theme: `theme.json`, 12 templates (including the account template), header/footer/card
  parts, three patterns, WooCommerce wrappers, `functions.php`, CSS, logo and variant script.
- `content/MANIFEST.md` has 462 rows (5 pages, 457 products). Every row is marked built and
  has matching local evidence in `content/pages/`; `content/built-pages.json` records a
  verified local entity, path and template for every row.
- `check-manifest.py` enforces template, evidence, verified-entity, URL and `[x]` coverage.
  It exits 0.
- `storefront/inc/import-products.php` is a WP-CLI-only command with a validation-only
  `--dry-run`; category terms are created with source breadcrumb labels.
  `parity/verify-import.php`, `verify-repeat-import.php` and `verify-categories.php` check
  imported price/stock/image bytes, repeat-import identity, source category assignments and
  source category labels.
- `parity/build-manifest.php` creates the five native pages, points WooCommerce at the shop/cart/checkout/account pages and writes the verified entity map.
- `docker-compose.yml` resolves the site name, port 8085 and theme mount; the CLI has
  read-only `/site-data`, `/site-media` and `/site-content` mounts.
- `parity/static-check.py` covers JSON, palette/type/spacing/width parity, block balance,
  part/pattern resolution, CSS variable resolution, labels, landmarks, CSV/evidence parity,
  import schema and manifest coverage. It exits 0.
- `site-six.zip` is refreshed from the current tree.

## Not executed

Docker is installed but its socket is unreadable in this session and PHP is not on the host.
The runtime items in `PARITY.md` remain unchecked: theme activation, Theme Check, rendered
page/PHP-notice inspection, viewport comparison, live import/dry run and WooCommerce flow
review. Run them with `docker compose` when the socket is available.

## Data notes

457 unique products and 850 referenced images. 17 collection slugs carry breadcrumb names (2 fall back to title-case: `other-products`, `vapes-disposable`); five breadcrumb-only slugs (`mdma-edibles`, `buy-molly`, `dmt-carts`, `dmt-microdose`, `dmt-pre-roll`) are not assignments and are not created. Two products have empty source categories and
348 have empty meta descriptions; neither is invented. All products are in stock and no SKUs
are supplied.
