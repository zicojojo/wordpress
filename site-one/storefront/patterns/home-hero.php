<?php
/**
 * Title: Store homepage hero
 * Slug: vapestore-au/home-hero
 * Inserter: no
 */
?>
<!-- wp:html -->
<section class="site-hero" aria-labelledby="store-hero-title">
 <div class="site-hero-inner">
 <div class="site-hero-copy"><p class="site-hero-eyebrow">Australia-wide dispatch</p><h1 id="store-hero-title">Vapes, Cigarettes and Accessories, shipped across Australia</h1><p class="site-hero-description">Shop IGET, Alibarbar, Picco, Punkapes and OZZI by model, then check the live price on each product. Free shipping on orders over $120.</p><div class="site-hero-actions"><a class="site-button" href="<?php echo esc_url( home_url( '/product-category/iget-vapes/' ) ); ?>">Shop IGET</a><a class="site-button site-button-outline" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">Browse all products</a></div></div>
 <div class="site-hero-models">
<?php
$models = array(
 array( 'iget', 'IGET One', 'iget-one-12k-vapes-australia' ),
 array( 'alibarbar', 'Alibarbar Ingot', 'alibarbar-ingot-9k-vapes-australia' ),
 array( 'ozzi', 'OZZI Full Tank', 'ozzi-full-tank-vapes-australia' ),
 array( 'picco-star', 'Picco Star', 'picco-star-40k-vapes-australia' ),
 array( 'picco-break', 'Picco Break', 'picco-break-30k-vapes-australia' ),
 array( 'punkapes', 'Punkapes', 'punkapes-ultra-pro-12k-vapes-australia' ),
);
foreach ( $models as $model ) : ?>
<a href="<?php echo esc_url( home_url( '/product-category/' . $model[2] . '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero/' . $model[0] . '.jpg' ) ); ?>" alt="" width="240" height="240"><span><?php echo esc_html( $model[1] ); ?></span></a>
<?php endforeach; ?>
 </div>
 </div>
</section>
<div class="site-service-strip">
 <ul aria-label="Store services">
  <li><p class="site-service-label">Free shipping</p><p class="site-service-value">On orders over $120</p></li>
  <li><p class="site-service-label">AusPost</p><p class="site-service-value">Tracked after dispatch</p></li>
  <li><p class="site-service-label">Support</p><p class="site-service-value">+61 468 120 335, 24/7</p></li>
  <li><p class="site-service-label">Bulk discount</p><p class="site-service-value">Special prices on larger orders</p></li>
 </ul>
</div>
<!-- /wp:html -->