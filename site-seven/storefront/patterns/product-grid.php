<?php
/**
 * Title: Product grid
 * Slug: site-seven/product-grid
 * Categories: woocommerce
 */
?>
<!-- wp:query {"namespace":"site-seven/product-grid","query":{"perPage":16,"pages":0,"offset":0,"postType":"product","order":"desc","orderBy":"date","inherit":false,"taxQuery":{}},"align":"wide","className":"arrivals-query"} -->
<div class="wp-block-query alignwide arrivals-query"><!-- wp:post-template {"className":"arrivals-track","layout":{"type":"grid","columnCount":4}} -->
<!-- wp:template-part {"slug":"product-card"} /-->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph --><p>No products found.</p><!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
