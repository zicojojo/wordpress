<?php
/**
 * Title: Category rail
 * Slug: site-seven/category-rail
 * Categories: woocommerce
 */

$categories = array(
	'fatloss-weight-management'        => 'Fatloss & Weight Management',
	'anti-aging-longevity'             => 'Anti-Aging & Longevity',
	'growth-hormone'                   => 'Growth Hormone',
	'bundles'                          => 'Bundles',
	'sexual-well-being'                => 'Sexual & Well Being',
	'anti-estrogen-post-cycle-section' => 'Anti Estrogen / post cycle section',
	'injectable-oils'                  => 'Injectable Oils',
	'optimum-biotech'                  => 'Optimum Biotech Oils',
	'adelphi-oils'                     => 'Adelphi Oils',
	'viogen-oils'                      => 'Viogen Oils',
	'rohm-labs-injectables'            => 'Rohm Labs Oils',
	'orals'                            => 'Orals',
	'optimum-biotech-orals'            => 'Optimum Biotech Orals',
	'adelphi-orals'                    => 'Adelphi Orals',
	'viogen-orals'                     => 'Viogen Orals',
	'rohm-labs-orals'                  => 'Rohm Labs Orals',
);

$brands = array(
	'remedium-research'        => 'Remedium Research',
	'synedica'                 => 'Synedica',
	'alluvi-healthcare'        => 'Alluvi Healthcare',
	'optimum-biotech'          => 'Optimum Biotech',
	'hygen-pharmaceuticals'    => 'Hygen Pharmaceuticals',
	'vitality-life-science'    => 'Vitality Life Science VLS',
	'genova-medical'           => 'Genova Medical',
	'adelphi-research'         => 'Adelphi Research',
	'viogen-pharmaceuticals'   => 'Viogen Pharmaceuticals',
	'rohm-labs'                => 'Rohm Labs',
	'2k-tropin'                => '2K Tropin',
	'genx'                     => 'GenX',
	'careclub'                 => 'CareClub',
	'gufic'                    => 'Gufic',
	'zycare-life-science'      => 'Zycare Life Science',
	'cinnatropin'              => 'Cinnatropin',
	'pfizer'                   => 'Pfizer',
);

$link_item = static function ( $slug, $label, $taxonomy ) {
	$term = get_term_by( 'slug', $slug, $taxonomy );
	$count = ( $term && ! is_wp_error( $term ) ) ? (int) $term->count : 0;
	$url = $term && ! is_wp_error( $term ) ? get_term_link( $term ) : home_url( '/product-category/' . $slug . '/' );
	if ( is_wp_error( $url ) ) {
		$url = home_url( '/shop/' );
	}
	$suffix = $count ? ' (' . $count . ')' : '';
	return '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label . $suffix ) . '</a></li>';
};
?>
<!-- wp:html -->
<div class="nav-wrap">
  <button type="button" class="nav-header" id="navTrigger" aria-expanded="false" aria-controls="navPanel">
    <span class="nav-title">Browse Options</span>
    <span class="nav-icon" id="navIcon" aria-hidden="true"><span></span><span></span><span></span></span>
  </button>
  <div class="nav-panel" id="navPanel" hidden>
    <button type="button" class="accordion-title" aria-expanded="false">
      <span>Choose By Categories</span>
      <span class="symbol" aria-hidden="true"></span>
    </button>
    <ul class="accordion-list">
      <?php
		foreach ( $categories as $slug => $label ) {
			echo $link_item( $slug, $label, 'product_cat' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
      <li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">All Categories</a></li>
    </ul>
    <button type="button" class="accordion-title" aria-expanded="false">
      <span>Choose By Brands</span>
      <span class="symbol" aria-hidden="true"></span>
    </button>
    <ul class="accordion-list">
      <?php
		foreach ( $brands as $slug => $label ) {
			$term = get_term_by( 'slug', $slug, 'product_tag' );
			if ( ! $term ) {
				$term = get_term_by( 'slug', $slug, 'product_cat' );
			}
			$tax = ( $term && ! is_wp_error( $term ) ) ? $term->taxonomy : 'product_tag';
			echo $link_item( $slug, $label, $tax ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
    </ul>
    <a class="direct-link" href="<?php echo esc_url( home_url( '/product-category/bundles/' ) ); ?>">Bundle Options</a>
    <a class="direct-link" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Click Here for USA Delivery</a>
    <a class="direct-link" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a>
    <a class="direct-link" href="<?php echo esc_url( home_url( '/delivery-information/' ) ); ?>">Delivery Info</a>
    <a class="direct-link" href="<?php echo esc_url( home_url( '/faq-biopro-store-bps/' ) ); ?>">FAQs</a>
  </div>
</div>
<!-- /wp:html -->
