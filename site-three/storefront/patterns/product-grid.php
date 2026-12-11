<?php
/**
 * Title: Product grid
 * Slug: site-three/product-grid
 * Categories: woocommerce
 */
?>
<!-- wp:query {"namespace":"site-three/product-grid","query":{"perPage":12,"pages":0,"offset":0,"postType":"product","order":"desc","orderBy":"date","inherit":false,"taxQuery":{}},"align":"wide"} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:template-part {"slug":"product-card"} /-->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph --><p>No products found.</p><!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
