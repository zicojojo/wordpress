# site-three parity checklist

Source: https://supervapeshop.com
Local target: http://localhost:8082

Tasks 0-11 were written in sequence. Task 12 remains in progress.
The theme chooser image is a scaffold preview, not a running WordPress capture.
No Docker commands or product imports have been run.

## Static validation

- [x] Theme JSON parses and maps this site's extracted colours and typography.
- [x] Source body values and available source custom properties are preserved in tokens.css.
- [x] Layout width uses source computed max-width when available, otherwise the configured width.
- [x] 17 block files have balanced block names and valid JSON attributes.
- [x] Template part and pattern references exist.
- [x] Every page template has its main landmark and skip-link target.
- [x] Theme stylesheet variable references resolve.
- [x] No site-two identifiers remain in theme source.
- [x] Original product data files were not rewritten.

## Runtime and source parity: pending

- [ ] PHP lint; no PHP executable is available in this environment.
- [ ] Activate theme and run WordPress Theme Check.
- [ ] Render with WooCommerce active and inactive and inspect PHP logs.
- [ ] Compare source/build captures at 390, 768 and 1440 widths.
- [ ] Compare header, footer, hero, category rail, product cards and product details.
- [ ] Check font loading, colours, spacing, radii and responsive content widths.
- [ ] Test keyboard access, focus visibility, navigation, skip link and labelled search.
- [ ] Test archives, search, pagination, empty results, pages, posts and 404.
- [ ] Test gallery, variations, prices, stock, notices and add-to-cart.
- [ ] Test cart, coupons, checkout validation and mini-cart.
- [ ] Dry-run the import against the finished CSV and local media, then test repeat-run behaviour in a disposable database.
- [ ] Verify imported product prices, descriptions, images and categories against source.

## Blocking dependencies

A running WordPress/WooCommerce site is required for runtime parity.
The CSV currently has 2110 data rows; scrape completion and data quality have not been certified here.
content/MANIFEST.md is absent. No manifest pages have been marked built.
Config spacing/radii/type scale fill gaps in source tokens under the existing approval.
External font families are preserved; self-hosted font files have not been supplied.

Task 13 has not started: it follows completion of Task 12 and requires the source content manifest.
