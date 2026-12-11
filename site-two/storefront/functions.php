<?php
/** Theme setup and assets. */
defined( 'ABSPATH' ) || exit;

function site_two_setup() {
	load_theme_textdomain( 'site-two', get_template_directory() . '/languages' );
	foreach ( array( 'title-tag', 'automatic-feed-links', 'post-thumbnails', 'wp-block-styles', 'align-wide', 'responsive-embeds', 'editor-styles', 'woocommerce', 'wc-product-gallery-zoom', 'wc-product-gallery-lightbox', 'wc-product-gallery-slider' ) as $feature ) {
		add_theme_support( $feature );
	}
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Primary navigation', 'site-two' ), 'footer' => __( 'Footer navigation', 'site-two' ) ) );
	add_image_size( 'site-two-card', 480, 480, true );
	add_image_size( 'site-two-feature', 1440, 960, false );
	// Block templates already supply the page's main landmark and layout.
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
	add_editor_style( array( 'assets/css/fonts.css', 'assets/css/tokens.css', 'assets/css/base.css', 'assets/css/layout.css', 'assets/css/components.css', 'assets/css/source-parity.css' ) );
}
add_action( 'after_setup_theme', 'site_two_setup' );

function site_two_assets() {
	$previous = array();
	foreach ( array( 'fonts', 'tokens', 'base', 'layout', 'components', 'source-parity', 'source-reviews', 'source-native' ) as $name ) {
		$file = '/assets/css/' . $name . '.css';
		if ( ! file_exists( get_theme_file_path( $file ) ) ) {
			continue;
		}
		$handle = 'site-two-' . $name;
		wp_enqueue_style( $handle, get_theme_file_uri( $file ), $previous, (string) filemtime( get_theme_file_path( $file ) ) );
		$previous = array( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'site_two_assets' );

/** Omit the product loop cleanly when WooCommerce is inactive. */
function site_two_optional_product_grid( $pre_render, $block ) {
	if ( 'core/query' === ( $block['blockName'] ?? '' ) && 'site-two/product-grid' === ( $block['attrs']['namespace'] ?? '' ) && ! class_exists( 'WooCommerce' ) ) {
		return '';
	}
	return $pre_render;
}
add_filter( 'pre_render_block', 'site_two_optional_product_grid', 10, 2 );

/** Keep catalog-hidden products out of the homepage product query. */
function site_two_product_query( $query, $block ) {
	if ( 'site-two/product-grid' !== ( $block->parsed_block['attrs']['namespace'] ?? '' ) || ! function_exists( 'wc_get_product_visibility_term_ids' ) ) {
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
add_filter( 'query_loop_block_query_vars', 'site_two_product_query', 10, 2 );

if ( defined( 'WP_CLI' ) && WP_CLI && file_exists( __DIR__ . '/inc/import-products.php' ) ) {
	require_once __DIR__ . '/inc/import-products.php';
}

/** Small native controls; no source page-builder or third-party widget runtime. */
function site_two_source_controls() {
 wp_enqueue_script( 'site-two-source-interactions', get_theme_file_uri( '/assets/js/source-interactions.js' ), array(), (string) filemtime( get_theme_file_path( '/assets/js/source-interactions.js' ) ), true );
}
add_action( 'wp_enqueue_scripts', 'site_two_source_controls' );

/** Source page-title band, using the local queried entity and breadcrumbs. */
function site_two_source_banner( $content, $block ) {
 if ( 'core/group' !== ( $block['blockName'] ?? '' ) || 'source-page-banner' !== ( $block['attrs']['className'] ?? '' ) ) {
  return $content;
 }
 $title = get_the_title( get_queried_object_id() );
 if ( function_exists( 'is_shop' ) && is_shop() ) {
  $title = get_the_title( wc_get_page_id( 'shop' ) );
 } elseif ( is_tax() || is_category() || is_tag() ) {
  $title = single_term_title( '', false );
 }
 ob_start();
 if ( function_exists( 'woocommerce_breadcrumb' ) ) {
  woocommerce_breadcrumb();
 }
 $breadcrumb = ob_get_clean();
 return '<div class="source-page-banner"><div class="source-container"><h1>' . esc_html( $title ) . '</h1>' . $breadcrumb . '</div></div>';
}
add_filter( 'render_block', 'site_two_source_banner', 10, 2 );
add_filter( 'woocommerce_show_page_title', '__return_false' );

function site_two_source_page_classes( $classes ) {
 if ( is_page() ) {
  $classes[] = 'page-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
 }
 return $classes;
}
add_filter( 'body_class', 'site_two_source_page_classes' );

/** Keep the source floating badge synchronized with the local cart. */
function site_two_source_cart_badge( $content, $block ) {
 if ( 'core/html' === ( $block['blockName'] ?? '' ) && str_contains( $content, 'source-floating-cart-count' ) && function_exists( 'WC' ) && WC()->cart ) {
  $content = str_replace( '<span class="source-floating-cart-count">0</span>', '<span class="source-floating-cart-count">' . absint( WC()->cart->get_cart_contents_count() ) . '</span>', $content );
 }
 return $content;
}
add_filter( 'render_block', 'site_two_source_cart_badge', 10, 2 );
