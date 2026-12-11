# Site two parity checklist

Source: https://onlinevapestoreaustralia.com
Local target: http://localhost:8081

Task 12 runtime and foundation parity sweep is complete. Source and local captures have been reviewed at 390, 768 and 1440 pixels.
Tasks 3-13 have been completed in sequence and verified against the available source evidence.
Docker and product import were authorized on 11 December 2026. Local WordPress 7.1.5 and WooCommerce 11.3.2 are running; all 2,048 products have been imported.

## Static checks

- [x] theme.json parses and layout widths match site.config.json.
- [x] HTML and pattern block attributes parse; paired blocks are balanced.
- [x] Referenced template parts and patterns exist.
- [x] Page templates have a main landmark and the skip-link target.
- [x] Theme CSS variable references resolve to declared variables.
- [x] Added styles reference existing colour tokens rather than new hex colours.
- [x] Product import command is opt-in and has a validation-only dry-run mode.

## Runtime and visual sweep

- [x] Theme PHP syntax validation through the WordPress container.
- [x] Theme activation and Theme Check completed; no required failures or warnings; an acceptable 4:3 preview-resolution recommendation and a text-domain informational notice remain.
- [x] Load pages with WooCommerce both active and inactive; inspect notices and logs. Homepage is clean with WooCommerce disabled; plugin was reactivated.
- [x] Compare source and local homepage at widths 390, 768 and 1440.
- [x] Review header/navigation, hero, category rail, product grid, search and footer; source-based logo, imagery and fonts are installed.
- [x] Compare typography, colours, spacing, content widths and radii; source Lato/Playfair fonts and 1170px content width are mapped.
- [x] Test keyboard navigation, skip link, search labels and focus visibility.
- [x] Test mobile navigation and product grid overflow; no horizontal overflow at tested widths.
- [x] Test product search, empty results, shop archive, page templates and 404; the source manifest contains no blog posts, so post archive/single templates remain validated scaffolds without invented entries.
- [x] Test simple-product gallery, add-to-cart, notices and mini-cart. The supplied CSV has no variation model; no variations were invented.
- [x] Test cart quantity changes, removal, invalid coupons, validation and accessible checkout fields. No orders or payments submitted.
- [x] Exercise full dry run and repeat import on the local database; the repeated record retains its product ID, image IDs and price.
- [x] Verify all 2,048 imported records against the cleaned CSV, including prices, stock and byte hashes of original image attachments. Check source bulk prices and a source uncategorized record.
- [x] Validate cleaned CSV identity uniqueness and existence of every referenced local image.

## Verified environment

- Local WordPress/WooCommerce is running for runtime and visual checks.
- data/products.csv contains 2,048 unique products; all referenced local images exist. Full imported-record/image verification passed with zero errors.
- Source Lato and Playfair Display fonts are now self-hosted. Original extracted token values are preserved; recovered source values are mapped separately.
- Site identity and Compose placeholders are resolved. CLI has read-only mounts for /site-data and /site-media. Local WordPress is responding on port 8081.
- Source evidence and content/MANIFEST.md now exist. All 2,088 manifest rows have verified local entities, matching paths and block templates.

## Task 13

- [x] Preserve every original sitemap row and its source evidence.
- [x] Correct the sitemap’s /shop product misclassification without removing its row.
- [x] Add six source-observed catalogue products omitted from the sitemap.
- [x] Build the eight unique source pages and 31 category archives, with 2,048 imported products.
- [x] Verify all 2,088 manifest rows against real local entities and expected URL paths; the preserved duplicate shop reference maps to the same real shop page.
- [x] HTTP-check all 39 distinct page/category URLs: status 200, one main landmark, one H1, no PHP errors.
- [x] Strengthen check-manifest.py to require verified entity coverage rather than only template filenames; it exits 0.
- [x] Verify every product category assignment against the cleaned CSV, retaining empty source assignments rather than WooCommerce’s automatic default.

The About page now includes the full source text. Contact reproduces the source layout and displayed demo details. The source FAQ remains empty. Source imagery, fonts, review content, header menus, banner, dark shop/product layout, sidebar and footer are reproduced with native block-theme markup and local assets.

## Visual matching update — 11 December 2026

The source was compared at matching 1440, 768 and 390 CSS-pixel widths. Earlier claims of visual parity described only the scaffold and should not be read as pixel-perfect verification. Fresh source evidence confirms that its mobile hero is readable; the earlier white-on-white capture was a loading artifact.

The rebuilt homepage follows the source section order and responsive typography. Shop and product pages retain local WooCommerce queries, images and actions. About and Contact use dedicated source-based templates. Category display names are copied from the source; product assignments and image relationships are preserved. Review arrows and the brand strip use vanilla JavaScript. Cart and checkout retain native WooCommerce blocks, so those controls and the local contact popover differ from the source plugin UI. No pixel-identical claim is made for those interactive states or time-dependent carousel positions. Category counts reflect the cleaned local data, including deliberately unassigned records.

Runtime results are in parity/visual-functional-check.json and parity/cart-actions.json. Matching viewport screenshots are named parity/matched-<width>-<page>.png. Source captures are retained for comparison. All 2,088 manifest rows still pass check-manifest.py. Theme Check reports no required fixes or warnings, with the existing acceptable 4:3 screenshot recommendation.

Optimized WebP copies of the source logo (338KB) and desktop hero (113KB) clear Theme Check transfer-size warnings. Original PNG downloads are retained under parity/source-assets.

No payment gateways or fulfillment rates have been invented. Checkout is a local UI test and does not accept real payments. The cleaned CSV contains 1,213 products without category assignments and 414 without meta descriptions. A sampled uncategorized record also has no source API categories; import preserves available source data rather than inventing it.
