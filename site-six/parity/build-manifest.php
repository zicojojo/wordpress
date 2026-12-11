<?php
/** Build source-evidenced pages and verify manifest entity/template coverage. */
$input = '/site-content';
$pages = json_decode( file_get_contents( $input . '/native-pages.json' ), true );
$built_pages = array();
foreach ( $pages as $page ) {
	$existing = get_page_by_path( $page['slug'], OBJECT, 'page' );
	$post = array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $page['slug'], 'post_title' => $page['title'], 'post_content' => $page['content'] );
	if ( $existing ) { $post['ID'] = $existing->ID; }
	$id = wp_insert_post( $post, true );
	if ( is_wp_error( $id ) ) { WP_CLI::error( $id->get_error_message() ); }
	$built_pages[ $page['slug'] ] = (int) $id;
	if ( 'home' === $page['slug'] ) { update_option( 'show_on_front', 'page' ); update_option( 'page_on_front', $id ); }
}
// Point WooCommerce at the built commerce pages instead of install-time placeholders.
foreach ( array( 'shop' => 'woocommerce_shop_page_id', 'cart' => 'woocommerce_cart_page_id', 'checkout' => 'woocommerce_checkout_page_id' ) as $slug => $option ) {
	if ( ! empty( $built_pages[ $slug ] ) ) { update_option( $option, $built_pages[ $slug ] ); }
}
$account = get_page_by_path( 'my-account', OBJECT, 'page' );
if ( $account ) { update_option( 'woocommerce_myaccount_page_id', $account->ID ); }
$products = array();
global $wpdb;
foreach ( $wpdb->get_results( "SELECT p.ID, p.post_name, m.meta_value AS source_handle FROM {$wpdb->posts} p JOIN {$wpdb->postmeta} m ON m.post_id=p.ID AND m.meta_key='_site_six_source_handle' WHERE p.post_type='product' AND p.post_status='publish'" ) as $product ) {
	if ( isset( $products[ $product->source_handle ] ) ) { WP_CLI::error( 'Duplicate product source identity.' ); }
	$products[ $product->source_handle ] = (int) $product->ID;
}
$results = array(); $errors = array();
$lines = file( $input . '/MANIFEST.md', FILE_IGNORE_NEW_LINES );
foreach ( $lines as $line ) {
	if ( ! preg_match( '/^\| \d+ \|/', $line ) ) { continue; }
	$cols = array_map( 'trim', explode( '|', trim( str_replace( '\\|', "\x00", $line ), '|' ) ) );
	$cols = array_map( static function ( $value ) { return str_replace( "\x00", '|', $value ); }, $cols );
	list( $number, $kind, $path, $slug, $template ) = $cols;
	$slug = trim( $slug, '`' ); $path = trim( $path, '`' ); $id = 0; $url = '';
	$evidence_file = $input . '/pages/' . $kind . '-' . $slug . '.json';
	if ( ! is_readable( $evidence_file ) ) { $errors[] = $number . ': source evidence missing'; continue; }
	$evidence = json_decode( file_get_contents( $evidence_file ), true );
	if ( 'product' === $kind ) {
		$id = $products[ $slug ] ?? 0;
		$url = $id ? get_permalink( $id ) : '';
	} else {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( ! $page ) {
			$page = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $evidence['title'] ?? ucfirst( $slug ) ), true );
			if ( is_wp_error( $page ) ) { $errors[] = $number . ': ' . $page->get_error_message(); continue; }
			$page = get_post( $page );
		}
		$id = $page->ID; $url = get_permalink( $id );
		update_post_meta( $id, '_site_six_source_url', $evidence['url'] ?? '' );
		foreach ( array( 'seo_title' => '_yoast_wpseo_title', 'meta_description' => '_yoast_wpseo_metadesc' ) as $key => $meta ) {
			// The source checkout evidence is an empty-cart redirect; retain the real checkout title.
			if ( 'checkout' !== $slug && ! empty( $evidence[ $key ] ) ) { update_post_meta( $id, $meta, sanitize_text_field( $evidence[ $key ] ) ); }
		}
	}
	$template_file = get_theme_file_path( '/templates/' . $template . '.html' );
	$local_path = $url && ! is_wp_error( $url ) ? ( wp_parse_url( $url, PHP_URL_PATH ) ?: '/' ) : '';
	if ( ! $id || ! is_readable( $template_file ) || rtrim( $local_path, '/' ) !== rtrim( $path, '/' ) ) {
		$errors[] = $number . ': entity, template or path mismatch (' . $path . ' => ' . $local_path . ')'; continue;
	}
	$results[] = array( 'row' => (int) $number, 'kind' => $kind, 'slug' => $slug, 'path' => $path, 'template' => $template, 'entity_id' => (int) $id, 'url' => $url, 'verified' => true );
	if ( 0 === count( $results ) % 100 ) { wp_cache_flush(); }
}
if ( $errors ) { echo wp_json_encode( $errors, JSON_PRETTY_PRINT ) . PHP_EOL; WP_CLI::error( 'Manifest verification failed.' ); }
flush_rewrite_rules();
echo wp_json_encode( array( 'verified_rows' => count( $results ), 'records' => $results ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . PHP_EOL;
