<?php
/**
 * Title: Category rail
 * Slug: vapestore-au/category-rail
 * Inserter: no
 */
?>
<!-- wp:html -->
<section class="site-category-rail site-home-section" aria-labelledby="category-rail-title">
 <div class="site-section-head">
  <div class="site-section-head-copy">
   <p class="site-section-eyebrow">Categories</p>
   <h2 id="category-rail-title">Shop by category</h2>
  </div>
  <a class="site-section-link" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">All products</a>
 </div>
 <div class="site-category-cards">
<?php
$categories = array(
 array( 'iget-vapes', 'iget.jpg', 'IGET', 'IGET One 12K and the rest of the IGET range.' ),
 array( 'alibarbar-vapes', 'alibarbar.jpg', 'Alibarbar', 'Ingot 9K flavours, including named blends.' ),
 array( 'picco-vapes', 'picco.jpg', 'Picco', 'Break 30K and Star 40K, kept as separate models.' ),
 array( 'punkapes-vapes', 'punkapes.jpg', 'Punkapes', 'Ultra 6K and Ultra Pro 12K.' ),
 array( 'ozzi-full-tank-vapes-australia', 'ozzi.jpg', 'OZZI Full Tank', 'Full Tank and 3D Curved 18K ranges.' ),
 array( 'tobacco-cigarettes-australia', 'cigarette.jpg', 'Cigarette', 'Cigarette cartons listed for Australia-wide delivery.' ),
 array( 'bongs-australia', 'bong.jpg', 'Bongs', 'Glass bongs listed in the shop.' ),
 array( 'ehuka-shisha-australia', 'shisha.jpg', 'Ehuka Shisha', 'Ehuka e-hookah and shisha.' ),
 array( 'paper-filters-tobacco-australia', 'paper.jpg', 'Paper Filter Tobacco', 'Rolling papers and filters.' ),
 array( 'royal-honey', 'honey.jpg', 'Royal Honey, Sachets & Capsules Australia', 'Sachets and capsules listed with the vape ranges.' ),
);
foreach ( $categories as $cat ) : ?>
  <a class="site-category-card" href="<?php echo esc_url( home_url( '/product-category/' . $cat[0] . '/' ) ); ?>">
   <span class="site-category-card-media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/tiles/' . $cat[1] ) ); ?>" alt="" width="480" height="360" loading="lazy"></span>
   <span class="site-category-card-body">
    <strong class="site-category-card-title"><?php echo esc_html( $cat[2] ); ?></strong>
    <span class="site-category-card-desc"><?php echo esc_html( $cat[3] ); ?></span>
    <span class="site-category-card-cta">Shop range</span>
   </span>
  </a>
<?php endforeach; ?>
 </div>
</section>
<!-- /wp:html -->