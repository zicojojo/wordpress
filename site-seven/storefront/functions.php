<?php
/** Theme setup and assets. */
defined( 'ABSPATH' ) || exit;

function site_seven_setup() {
	load_theme_textdomain( 'site-seven', get_template_directory() . '/languages' );
	foreach ( array( 'title-tag', 'automatic-feed-links', 'post-thumbnails', 'wp-block-styles', 'align-wide', 'responsive-embeds', 'editor-styles', 'woocommerce', 'wc-product-gallery-zoom', 'wc-product-gallery-lightbox', 'wc-product-gallery-slider' ) as $feature ) {
		add_theme_support( $feature );
	}
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Primary navigation', 'site-seven' ), 'footer' => __( 'Footer navigation', 'site-seven' ) ) );
	add_image_size( 'site-seven-card', 480, 480, true );
	add_image_size( 'site-seven-feature', 1440, 960, false );
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
	remove_action( 'wp_footer', 'the_block_template_skip_link' );
	add_editor_style( array( 'assets/css/tokens.css', 'assets/css/base.css', 'assets/css/layout.css', 'assets/css/components.css' ) );
}
add_action( 'after_setup_theme', 'site_seven_setup' );

function site_seven_optional_product_grid( $pre_render, $block ) {
	if ( 'core/query' === ( $block['blockName'] ?? '' ) && 'site-seven/product-grid' === ( $block['attrs']['namespace'] ?? '' ) && ! class_exists( 'WooCommerce' ) ) {
		return '';
	}
	return $pre_render;
}
add_filter( 'pre_render_block', 'site_seven_optional_product_grid', 10, 2 );

function site_seven_assets() {
	wp_enqueue_style( 'site-seven-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap', array(), null );
	$previous = array( 'site-seven-fonts' );
	foreach ( array( 'tokens', 'base', 'layout', 'components' ) as $name ) {
		$file = '/assets/css/' . $name . '.css';
		if ( ! file_exists( get_theme_file_path( $file ) ) ) {
			continue;
		}
		$handle = 'site-seven-' . $name;
		wp_enqueue_style( $handle, get_theme_file_uri( $file ), $previous, (string) filemtime( get_theme_file_path( $file ) ) );
		$previous = array( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'site_seven_assets' );

function site_seven_variant_assets() {
	if ( ! is_singular( 'product' ) ) {
		return;
	}
	wp_enqueue_script( 'site-seven-variants', get_theme_file_uri( '/assets/js/variants.js' ), array(), (string) filemtime( get_theme_file_path( '/assets/js/variants.js' ) ), true );
}
add_action( 'wp_enqueue_scripts', 'site_seven_variant_assets' );

/** Keep catalog-hidden products out of the homepage product query. */
function site_seven_product_query( $query, $block ) {
	if ( 'site-seven/product-grid' !== ( $block->parsed_block['attrs']['namespace'] ?? '' ) || ! function_exists( 'wc_get_product_visibility_term_ids' ) ) {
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
add_filter( 'query_loop_block_query_vars', 'site_seven_product_query', 10, 2 );

if ( defined( 'WP_CLI' ) && WP_CLI && file_exists( __DIR__ . '/inc/import-products.php' ) ) {
	require_once __DIR__ . '/inc/import-products.php';
}

/**
 * Variant rail: siblings sharing the product's first category, matched on the
 * handle stem so near-duplicate doses stay one click apart.
 */
function site_seven_variant_nav( $content, $block ) {
	if ( 'core/group' !== ( $block['blockName'] ?? '' ) || 'product-variants' !== ( $block['attrs']['className'] ?? '' ) || ! is_singular( 'product' ) ) {
		return $content;
	}
	$id = get_queried_object_id();
	$terms = get_the_terms( $id, 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return $content;
	}
	$term = $terms[0];
	$siblings = get_posts( array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 24,
		'exclude'        => array( $id ),
		'orderby'        => 'title',
		'order'          => 'ASC',
		'tax_query'      => array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $term->term_id ) ),
	) );
	if ( ! $siblings ) {
		return $content;
	}
	$data = array();
	foreach ( $siblings as $sibling ) {
		$data[] = array( 'title' => get_the_title( $sibling ), 'url' => get_permalink( $sibling ), 'handle' => $sibling->post_name );
	}
	$json = wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP );
	return '<section class="product-variants" data-current="' . esc_attr( get_post_field( 'post_name', $id ) ) . '" aria-label="' . esc_attr__( 'Other versions', 'site-seven' ) . '">'
		. '<h2 class="product-variants__title">Other versions</h2>'
		. '<script type="application/json" class="product-variants__data">' . $json . '</script>'
		. '<noscript><ul class="product-variants__list">' . implode( '', array_map( static function ( $row ) {
			return '<li><a href="' . esc_url( $row['url'] ) . '">' . esc_html( $row['title'] ) . '</a></li>';
		}, $data ) ) . '</ul></noscript>'
		. '</section>';
}
add_filter( 'render_block', 'site_seven_variant_nav', 10, 2 );
