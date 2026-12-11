<?php
/**
 * Theme wrapper for Shopping cart. Delegates markup and hooks to installed WooCommerce.
 * No version-pinned vendor markup is copied into this theme.
 */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'WC' ) ) {
	return;
}
$site_four_template = WC()->plugin_path() . '/templates/cart/cart.php';
if ( is_readable( $site_four_template ) ) {
	echo '<div class="site-four-wc-section">';
	include $site_four_template;
	echo '</div>';
}
