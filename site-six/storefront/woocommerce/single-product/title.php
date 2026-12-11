<?php
/**
 * Theme wrapper for Product title. Delegates markup and hooks to installed WooCommerce.
 */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'WC' ) ) {
	return;
}
$site_six_template = WC()->plugin_path() . '/templates/single-product/title.php';
if ( is_readable( $site_six_template ) ) {
	echo '<div class="site-six-wc-section site-six-wc-title">';
	include $site_six_template;
	echo '</div>';
}
