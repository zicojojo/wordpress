<?php
/**
 * Theme wrapper for Success notices. Delegates markup and hooks to installed WooCommerce.
 * No version-pinned vendor markup is copied into this theme.
 */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'WC' ) ) {
	return;
}
$site_seven_template = WC()->plugin_path() . '/templates/notices/success.php';
if ( is_readable( $site_seven_template ) ) {
	echo '<div class="site-seven-wc-section site-seven-wc-notices-success">';
	include $site_seven_template;
	echo '</div>';
}
