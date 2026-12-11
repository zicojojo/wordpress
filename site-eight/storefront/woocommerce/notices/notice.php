<?php
/**
 * Theme wrapper for Information notices. Delegates markup and hooks to installed WooCommerce.
 * No version-pinned vendor markup is copied into this theme.
 */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'WC' ) ) {
	return;
}
$site_seven_template = WC()->plugin_path() . '/templates/notices/notice.php';
if ( is_readable( $site_seven_template ) ) {
	echo '<div class="site-eight-wc-section site-eight-wc-notices-notice">';
	include $site_seven_template;
	echo '</div>';
}
