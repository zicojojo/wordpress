0. assets/css/tokens.css — every property from site.config.json, :root only
1. theme.json — palette, fonts, type scale, spacing, layout widths, WC blocks
2. style.css header block + screenshot.png
3. functions.php — enqueues, supports, nav locations, image sizes, WC supports
4. parts/header.html, parts/footer.html
5. templates/index.html, archive.html, search.html
6. templates/single-product.html + parts/product-card.html
7. templates/page.html, 404.html, single.html
8. assets/css/{base,layout,components}.css
9. patterns/hero.php, patterns/category-rail.php
10. woocommerce/ overrides — cart, checkout, notices, single-product parts
11. inc/import-products.php — WP-CLI command reading data/products.csv
12. PARITY.md sweep — every unchecked row
13. Build every unchecked row in content/MANIFEST.md, then run check-manifest.py
