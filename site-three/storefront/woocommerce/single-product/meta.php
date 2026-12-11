<?php
/**
 * Theme wrapper for Product information. Delegates markup and hooks to installed WooCommerce.
 * No version-pinned vendor markup is copied into this theme.
 */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'WC' ) ) {
	return;
}
$site_three_template = WC()->plugin_path() . '/templates/single-product/meta.php';
if ( is_readable( $site_three_template ) ) {
	echo '<div class="site-three-wc-section">';
	include $site_three_template;
	echo '</div>';
}
