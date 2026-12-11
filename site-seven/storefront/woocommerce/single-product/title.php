<?php
/**
 * Theme wrapper for Product title. Delegates markup and hooks to installed WooCommerce.
 * No version-pinned vendor markup is copied into this theme.
 */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'WC' ) ) {
	return;
}
$site_seven_template = WC()->plugin_path() . '/templates/single-product/title.php';
if ( is_readable( $site_seven_template ) ) {
	echo '<div class="site-seven-wc-section site-seven-wc-single-product-title">';
	include $site_seven_template;
	echo '</div>';
}
