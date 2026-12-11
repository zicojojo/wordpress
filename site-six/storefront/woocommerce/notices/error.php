<?php
/**
 * Theme wrapper for Error notices. Delegates markup and hooks to installed WooCommerce.
 */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'WC' ) ) {
	return;
}
$site_six_template = WC()->plugin_path() . '/templates/notices/error.php';
if ( is_readable( $site_six_template ) ) {
	echo '<div class="site-six-wc-section site-six-wc-notice is-error">';
	include $site_six_template;
	echo '</div>';
}
