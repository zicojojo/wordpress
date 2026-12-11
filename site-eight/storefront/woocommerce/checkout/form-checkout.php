<?php
/**
 * Theme wrapper for Checkout. Delegates markup and hooks to installed WooCommerce.
 * No version-pinned vendor markup is copied into this theme.
 */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'WC' ) ) {
	return;
}
$site_seven_template = WC()->plugin_path() . '/templates/checkout/form-checkout.php';
if ( is_readable( $site_seven_template ) ) {
	echo '<div class="site-eight-wc-section site-eight-wc-checkout-form-checkout">';
	include $site_seven_template;
	echo '</div>';
}
