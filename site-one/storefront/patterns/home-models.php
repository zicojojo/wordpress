<?php
/**
 * Title: Shop a model
 * Slug: vapestore-au/home-models
 * Inserter: no
 */
?>
<!-- wp:html -->
<section class="site-home-section site-models-section" aria-labelledby="home-models-title">
 <div class="site-section-head">
  <div class="site-section-head-copy">
   <p class="site-section-eyebrow">Models</p>
   <h2 id="home-models-title" class="site-section-title">Shop a model</h2>
  </div>
 </div>
 <div class="site-models-grid">
<?php
$models = array(
 array( 'iget-one-12k-vapes-australia', 'iget-one-12k-vapes-australia.jpg', 'IGET One 12K', 'IGET' ),
 array( 'alibarbar-ingot-9k-vapes-australia', 'alibarbar-ingot-9k-vapes-australia.jpeg', 'Alibarbar Ingot 9K', 'Alibarbar' ),
 array( 'ozzi-full-tank-vapes-australia', 'ozzi-full-tank-vapes-australia.png', 'OZZI Full Tank 18K', 'OZZI' ),
 array( 'picco-break-30k-vapes-australia', 'picco-break-30k-vapes-australia.png', 'Picco Break 30K', 'Picco' ),
 array( 'picco-star-40k-vapes-australia', 'picco-star-40k-vapes-australia.png', 'Picco Star 40K', 'Picco' ),
 array( 'punkapes-ultra-pro-12k-vapes-australia', 'punkapes-ultra-pro-12k-vapes-australia.jpg', 'Punkapes Ultra Pro 12K', 'Punkapes' ),
);
foreach ( $models as $m ) : ?>
  <a class="site-model-card" href="<?php echo esc_url( home_url( '/product-category/' . $m[0] . '/' ) ); ?>">
   <span class="site-model-thumb"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/models/' . $m[1] ) ); ?>" alt="" width="128" height="128"></span>
   <strong class="site-model-name"><?php echo esc_html( $m[2] ); ?></strong>
   <span class="site-model-brand"><?php echo esc_html( $m[3] ); ?></span>
  </a>
<?php endforeach; ?>
 </div>
</section>
<!-- /wp:html -->