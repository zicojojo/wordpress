<?php
/**
 * Theme wrapper for Information. Delegates markup and hooks to installed WooCommerce.
 * No version-pinned vendor markup is copied into this theme.
 */
defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'WC' ) ) {
	return;
}
$site_nine_template = WC()->plugin_path() . '/templates/notices/notice.php';
if ( is_readable( $site_nine_template ) ) {
	echo '<div class="site-nine-wc-section">';
	include $site_nine_template;
	echo '</div>';
}
