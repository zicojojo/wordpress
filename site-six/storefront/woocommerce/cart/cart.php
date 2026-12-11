<?php
/**
 * Theme wrapper for Shopping cart. Delegates markup and hooks to installed WooCommerce.
 * No version-pinned vendor markup is copied into this theme.
 */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'WC' ) ) {
	return;
}
$site_six_template = WC()->plugin_path() . '/templates/cart/cart.php';
if ( is_readable( $site_six_template ) ) {
	echo '<div class="site-six-wc-section site-six-wc-cart">';
	include $site_six_template;
	echo '</div>';
}
