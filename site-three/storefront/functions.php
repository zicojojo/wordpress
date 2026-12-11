<?php
/** Theme setup and assets. */
defined( 'ABSPATH' ) || exit;

function site_three_setup() {
	load_theme_textdomain( 'site-three', get_template_directory() . '/languages' );
	foreach ( array( 'title-tag', 'automatic-feed-links', 'post-thumbnails', 'wp-block-styles', 'align-wide', 'responsive-embeds', 'editor-styles', 'woocommerce', 'wc-product-gallery-zoom', 'wc-product-gallery-lightbox', 'wc-product-gallery-slider' ) as $feature ) {
		add_theme_support( $feature );
	}
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Primary navigation', 'site-three' ), 'footer' => __( 'Footer navigation', 'site-three' ) ) );
	add_image_size( 'site-three-card', 480, 480, true );
	add_image_size( 'site-three-feature', 1440, 960, false );
	add_editor_style( array( 'assets/css/tokens.css', 'assets/css/base.css', 'assets/css/layout.css', 'assets/css/components.css' ) );
}
add_action( 'after_setup_theme', 'site_three_setup' );

function site_three_assets() {
	$previous = array();
	foreach ( array( 'tokens', 'base', 'layout', 'components' ) as $name ) {
		$file = '/assets/css/' . $name . '.css';
		if ( ! file_exists( get_theme_file_path( $file ) ) ) {
			continue;
		}
		$handle = 'site-three-' . $name;
		wp_enqueue_style( $handle, get_theme_file_uri( $file ), $previous, (string) filemtime( get_theme_file_path( $file ) ) );
		$previous = array( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'site_three_assets' );

function site_three_category_rail() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return '';
	}
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0 ) );
	if ( is_wp_error( $terms ) || ! $terms ) {
		return '';
	}
	$html = '<nav class="category-rail" aria-label="' . esc_attr__( 'Product categories', 'site-three' ) . '"><ul>';
	foreach ( $terms as $term ) {
		$link = get_term_link( $term );
		if ( ! is_wp_error( $link ) ) {
			$html .= '<li><a href="' . esc_url( $link ) . '">' . esc_html( $term->name ) . '</a></li>';
		}
	}
	return $html . '</ul></nav>';
}
function site_three_blocks() {
	register_block_type( 'site-three/category-rail', array( 'api_version' => 3, 'render_callback' => 'site_three_category_rail' ) );
}
add_action( 'init', 'site_three_blocks' );

/** Keep catalog-hidden products out of the homepage product query. */
function site_three_product_query( $query, $block ) {
	if ( 'site-three/product-grid' !== ( $block->parsed_block['attrs']['namespace'] ?? '' ) || ! function_exists( 'wc_get_product_visibility_term_ids' ) ) {
		return $query;
	}
	$visibility = wc_get_product_visibility_term_ids();
	$excluded = array_filter( array( $visibility['exclude-from-catalog'] ?? 0 ) );
	if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
		$excluded[] = $visibility['outofstock'] ?? 0;
	}
	$excluded = array_filter( $excluded );
	if ( $excluded ) {
		$original = $query['tax_query'] ?? array();
		$query['tax_query'] = array( 'relation' => 'AND', array( 'taxonomy' => 'product_visibility', 'field' => 'term_taxonomy_id', 'terms' => $excluded, 'operator' => 'NOT IN' ) );
		if ( $original ) {
			$query['tax_query'][] = $original;
		}
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'site_three_product_query', 10, 2 );

if ( defined( 'WP_CLI' ) && WP_CLI && file_exists( __DIR__ . '/inc/import-products.php' ) ) {
	require_once __DIR__ . '/inc/import-products.php';
}
