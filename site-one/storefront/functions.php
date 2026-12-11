<?php
/**
 * Theme setup and assets.
 *
 * @package vapestore-au
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Register theme features, navigation locations, and image sizes. */
function vapestore_au_setup() {
	load_theme_textdomain( 'vapestore-au', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 320, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 480, 'single_image_width' => 960, 'product_grid' => array( 'default_columns' => 4, 'min_columns' => 1, 'max_columns' => 6 ) ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'vapestore-au' ),
			'footer'  => __( 'Footer navigation', 'vapestore-au' ),
			'policy'  => __( 'Policy links', 'vapestore-au' ),
		)
	);

	add_image_size( 'vapestore-product-card', 480, 480, true );
	add_image_size( 'vapestore-category', 320, 320, true );
	add_image_size( 'vapestore-hero', 1920, 960, false );
}
add_action( 'after_setup_theme', 'vapestore_au_setup' );

/** Load the same ordered CSS layers on the front end and in block editors. */
function vapestore_au_enqueue_styles() {
	$dependency = array();
	foreach ( array( 'tokens', 'base', 'layout', 'components' ) as $layer ) {
		$relative = 'assets/css/' . $layer . '.css';
		$path     = get_theme_file_path( $relative );
		// Later build tasks add the remaining CSS layers.
		if ( ! is_readable( $path ) ) {
			continue;
		}
		$handle = 'vapestore-au-' . $layer;
		wp_enqueue_style( $handle, get_theme_file_uri( $relative ), $dependency, (string) filemtime( $path ) );
		$dependency = array( $handle );
	}
}
add_action( 'enqueue_block_assets', 'vapestore_au_enqueue_styles' );

/** Replace only the Mini-Cart icon, preserving WooCommerce's cart state and controls. */
function vapestore_au_mini_cart_icon( $block_content ) {
	if ( false === strpos( $block_content, 'wc-block-mini-cart__icon' ) ) {
		return $block_content;
	}

	// Geometry copied from the live source storefront's cart SVG.
	$icon = '<svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-current wc-block-mini-cart__icon" aria-hidden="true" focusable="false"><g clip-path="url(#clip0)"><path d="M19.7999 19.0172L18.5402 4.8319C18.5132 4.51697 18.2478 4.27853 17.9374 4.27853H15.3459C15.31 1.91207 13.3754 0 10.9999 0C8.62447 0 6.68991 1.91207 6.65392 4.27853H4.06251C3.74758 4.27853 3.48664 4.51697 3.45965 4.8319L2.19993 19.0172C2.19993 19.0352 2.19543 19.0532 2.19543 19.0712C2.19543 20.6863 3.6756 22 5.49768 22H16.5022C18.3243 22 19.8044 20.6863 19.8044 19.0712C19.8044 19.0532 19.8044 19.0352 19.7999 19.0172ZM10.9999 1.21472C12.705 1.21472 14.0952 2.58241 14.1312 4.27853H7.86864C7.90464 2.58241 9.29482 1.21472 10.9999 1.21472ZM16.5022 20.7853H5.49768C4.35494 20.7853 3.42815 20.0294 3.41016 19.0982L4.61588 5.49775H6.64942V7.34233C6.64942 7.67975 6.91936 7.94969 7.25678 7.94969C7.59421 7.94969 7.86415 7.67975 7.86415 7.34233V5.49775H14.1312V7.34233C14.1312 7.67975 14.4012 7.94969 14.7386 7.94969C15.076 7.94969 15.3459 7.67975 15.3459 7.34233V5.49775H17.3795L18.5897 19.0982C18.5717 20.0294 17.6404 20.7853 16.5022 20.7853Z" fill="#000000" stroke="#000000" stroke-width="0.1"></path></g><defs><clipPath id="clip0"><rect width="22" height="22" fill="white"></rect></clipPath></defs></svg>';
	$icon = str_replace( 'clip0', esc_attr( wp_unique_id( 'vapestore-cart-clip-' ) ), $icon );
	$result = preg_replace(
		'/<svg\b[^>]*class="[^"]*\bwc-block-mini-cart__icon\b[^"]*"[^>]*>.*?<\/svg>/s',
		$icon,
		$block_content,
		1
	);

	return null === $result ? $block_content : $result;
}
add_filter( 'render_block_woocommerce/mini-cart', 'vapestore_au_mini_cart_icon' );

/** Include the brand only within the primary navigation modal. */
function vapestore_au_mobile_menu_brand( $content, $block ) {
	if ( ! in_array( 'site-primary-nav', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		return $content;
	}
	$brand = '<a class="mobile-menu-brand" href="' . esc_url( home_url( '/' ) ) . '" aria-label="' . esc_attr__( 'Vape Store Australia home', 'vapestore-au' ) . '"><img src="' . esc_url( get_theme_file_uri( 'assets/images/logo.png' ) ) . '" width="80" height="48" alt="' . esc_attr__( 'Vape Store Australia', 'vapestore-au' ) . '"></a>';
	return preg_replace( '/(<div\b[^>]*class="[^"]*wp-block-navigation__responsive-dialog[^"]*"[^>]*>)/', '$1' . $brand, $content, 1 ) ?? $content;
}
add_filter( 'render_block_core/navigation', 'vapestore_au_mobile_menu_brand', 10, 2 );

/** Retain core modal focus management while adding a mobile accordion. */
function vapestore_au_enqueue_mobile_menu() {
	$relative = 'assets/js/mobile-menu.js';
	wp_enqueue_script( 'vapestore-au-mobile-menu', get_theme_file_uri( $relative ), array(), (string) filemtime( get_theme_file_path( $relative ) ), true );
	$storefront_js = 'assets/js/storefront.js';
	if ( is_readable( get_theme_file_path( $storefront_js ) ) ) {
		wp_enqueue_script( 'vapestore-au-storefront', get_theme_file_uri( $storefront_js ), array(), (string) filemtime( get_theme_file_path( $storefront_js ) ), true );
	}
}
add_action( 'wp_enqueue_scripts', 'vapestore_au_enqueue_mobile_menu' );

/** Match the measured source icons while preserving core button attributes. */
function vapestore_au_navigation_icons( $content, $block ) {
 if ( ! in_array( 'site-primary-nav', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
  return $content;
 }
 $icons = array(
  'open' => '<svg aria-hidden="true" focusable="false" stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"  height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>',
  'close' => '<svg aria-hidden="true" focusable="false" width="20" height="20" viewBox="0 0 20 20" fill="none" ><path d="M17.071 15.6564L11.4143 9.9996L17.0712 4.3427C17.4614 3.95247 17.4614 3.31881 17.071 2.92845C16.6808 2.53821 16.0471 2.53821 15.6569 2.92845L10 8.58534L4.3431 2.92845C3.95286 2.53821 3.31921 2.53821 2.92898 2.92845C2.53861 3.31881 2.53861 3.95247 2.92885 4.3427L8.58574 9.9996L2.92898 15.6564C2.53861 16.0467 2.53861 16.6804 2.92885 17.0706C3.31921 17.461 3.95286 17.461 4.34323 17.0706L10 11.4139L15.6568 17.0706C16.0471 17.461 16.6808 17.461 17.0712 17.0706C17.4614 16.6804 17.4614 16.0467 17.071 15.6564Z" fill="currentColor" stroke="currentColor" stroke-width="0"></path></svg>',
 );
 foreach ( $icons as $kind => $svg ) {
  $content = preg_replace_callback(
   '/(<button\b[^>]*class="[^"]*wp-block-navigation__responsive-container-' . $kind . '[^"]*"[^>]*>)(.*?)(<\/button>)/s',
   static function ( $match ) use ( $svg ) {
    return $match[1] . preg_replace( '/<svg\b[^>]*>.*?<\/svg>/s', $svg, $match[2], 1 ) . $match[3];
   },
   $content
  ) ?? $content;
 }
 return $content;
}
add_filter( 'render_block_core/navigation', 'vapestore_au_navigation_icons', 10, 2 );

$vapestore_seo = get_theme_file_path( 'inc/seo.php' );
// Rank Math owns metadata, schema, canonical URLs, and robots when active.
if ( ! defined( 'RANK_MATH_VERSION' ) && is_readable( $vapestore_seo ) ) {
	require_once $vapestore_seo;
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	$vapestore_importer = get_theme_file_path( 'inc/import-products.php' );
	if ( is_readable( $vapestore_importer ) ) {
		require_once $vapestore_importer;
	}
}

/** Display AUD prices with the source A$ prefix. */
function vapestore_au_currency_symbol( $symbol, $currency ) {
	return 'AUD' === $currency ? 'A$' : $symbol;
}
add_filter( 'woocommerce_currency_symbol', 'vapestore_au_currency_symbol', 10, 2 );

/** Redirect legacy source paths (/collections/*, /products/*, /blogs/*, /search) to WordPress routes. */
function vapestore_au_source_redirects() {
	if ( is_admin() ) {
		return;
	}
	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$path        = (string) wp_parse_url( $request_uri, PHP_URL_PATH );
	$path        = trim( $path, '/' );
	if ( '' === $path ) {
		return;
	}
	if ( preg_match( '#^collections/([a-z0-9-]+)$#i', $path, $m ) ) {
		wp_safe_redirect( home_url( '/product-category/' . $m[1] . '/' ), 301 );
		exit;
	}
	if ( preg_match( '#^products/([a-z0-9-]+)$#i', $path, $m ) ) {
		wp_safe_redirect( home_url( '/product/' . $m[1] . '/' ), 301 );
		exit;
	}
	if ( preg_match( '#^blogs/tag/([a-z0-9-]+)$#i', $path, $m ) ) {
		wp_safe_redirect( home_url( '/tag/' . $m[1] . '/' ), 301 );
		exit;
	}
	if ( preg_match( '#^blogs/([a-z0-9-]+)$#i', $path, $m ) ) {
		wp_safe_redirect( home_url( '/' . $m[1] . '/' ), 301 );
		exit;
	}
	if ( 'sitemap.xml' === strtolower( $path ) ) {
		wp_safe_redirect( home_url( '/wp-sitemap.xml' ), 301 );
		exit;
	}
	if ( 'search' === strtolower( $path ) ) {
		$q = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		wp_safe_redirect( add_query_arg( array( 's' => $q, 'post_type' => 'product' ), home_url( '/' ) ), 302 );
		exit;
	}
}
add_action( 'template_redirect', 'vapestore_au_source_redirects' );

/** Format sale badge label to match source ("On sale"). */
function vapestore_au_sale_badge( $block_content ) {
	return str_replace( array( '>Sale<', '>SALE<' ), '>On sale<', $block_content );
}
add_filter( 'render_block_woocommerce/product-sale-badge', 'vapestore_au_sale_badge' );

/** Strip "SKU:" prefix on product SKUs while keeping .sku class for audit compatibility. */
function vapestore_au_card_sku( $block_content ) {
	if ( preg_match( '/<span\b[^>]*class="[^"]*\bsku\b[^"]*"[^>]*>.*?<\/span>/s', $block_content, $m ) ) {
		return $m[0];
	}
	return trim( str_ireplace( array( 'SKU:', 'SKU' ), '', $block_content ) );
}
add_filter( 'render_block_woocommerce/product-sku', 'vapestore_au_card_sku' );

/** Apply optional ?in_stock=1 query filter from archive/search Filters drawer. */
function vapestore_au_stock_filter_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( ( $query->is_search() || $query->is_post_type_archive( 'product' ) || $query->is_tax( 'product_cat' ) ) && isset( $_GET['in_stock'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['in_stock'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$meta_query   = (array) $query->get( 'meta_query', array() );
		$meta_query[] = array(
			'key'   => '_stock_status',
			'value' => 'instock',
		);
		$query->set( 'meta_query', $meta_query );
	}
}
add_action( 'pre_get_posts', 'vapestore_au_stock_filter_query' );

/** Expose product ID on card add-to-cart wrapper for live cart quantity stepper. */
function vapestore_au_card_stock_line( $block_content ) {
	$post_id = get_the_ID();
	if ( ! $post_id || 'product' !== get_post_type( $post_id ) ) {
		return $block_content;
	}
	$product = wc_get_product( $post_id );
	if ( ! $product ) {
		return $block_content;
	}
	$in_stock = $product->is_in_stock();
	$on_sale  = $product->is_on_sale();
	if ( ! $in_stock ) {
		$label = __( 'Out of stock', 'vapestore-au' );
		$class = 'vapestore-card-stock is-out';
	} elseif ( $on_sale ) {
		$label = __( 'On sale', 'vapestore-au' );
		$class = 'vapestore-card-stock is-sale';
	} else {
		$label = __( 'In stock', 'vapestore-au' );
		$class = 'vapestore-card-stock is-in';
	}
	$line = '<p class="' . esc_attr( $class ) . '"><span class="vapestore-stock-dot" aria-hidden="true"></span><span>' . esc_html( $label ) . '</span></p>';
	return $line . $block_content;
}
add_filter( 'render_block_woocommerce/product-button', 'vapestore_au_card_stock_line', 10, 1 );

/** Render the Cookie Preferences banner. */
function vapestore_au_floating_chrome() {
	?>
	<div id="vapestore-cookie-banner" class="site-cookie-banner" role="dialog" aria-live="polite" aria-label="<?php esc_attr_e( 'Cookie preferences', 'vapestore-au' ); ?>">
		<div class="site-cookie-card">
			<div class="site-cookie-copy">
				<p class="site-cookie-title"><?php esc_html_e( 'Cookie Preferences', 'vapestore-au' ); ?></p>
				<p class="site-cookie-desc"><?php esc_html_e( 'We use necessary cookies for login, cart, and checkout. Optional analytics cookies help improve search and ordering experience.', 'vapestore-au' ); ?></p>
				<a class="site-cookie-link" href="<?php echo esc_url( home_url( '/cookie-policy/' ) ); ?>"><?php esc_html_e( 'Read cookie policy', 'vapestore-au' ); ?></a>
			</div>
			<div class="site-cookie-actions">
				<button type="button" class="site-cookie-btn" data-cookie-choice="necessary"><?php esc_html_e( 'Reject optional', 'vapestore-au' ); ?></button>
				<button type="button" class="site-cookie-btn site-cookie-btn-primary" data-cookie-choice="all"><?php esc_html_e( 'Accept all', 'vapestore-au' ); ?></button>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'vapestore_au_floating_chrome' );

/** Render the source collection copy in its original position around the catalogue. */
function vapestore_au_collection_copy( $block_content, $block ) {
	if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
		return $block_content;
	}
	$is_body = 'core/group' === $block['blockName'] && in_array( 'site-collection-copy', explode( ' ', $block['attrs']['className'] ?? '' ), true );
	$is_intro = 'core/term-description' === $block['blockName'];
	if ( ! $is_body && ! $is_intro ) {
		return $block_content;
	}
	static $collections = null;
	if ( null === $collections ) {
		$path = get_theme_file_path( '/assets/data/collections.json' );
		$collections = file_exists( $path ) ? json_decode( file_get_contents( $path ), true ) : array();
	}
	$term = get_queried_object();
	$html = $collections[ $term->slug ][ $is_body ? 'body' : 'intro' ] ?? '';
	if ( ! $html ) {
		return $block_content;
	}
	$html = preg_replace_callback(
		'~href=(["\'])(?:https://(?:www\.)?vapestore-au\.com)?/(collections|products)/([^/"\'?#]+)([^"\']*)\1~i',
		function ( $match ) {
			$url = '';
			if ( 'collections' === $match[2] ) {
				$category = get_term_by( 'slug', $match[3], 'product_cat' );
				if ( $category ) {
					$link = get_term_link( $category );
					$url = is_wp_error( $link ) ? '' : $link;
				}
			} else {
				$product = get_page_by_path( $match[3], OBJECT, 'product' );
				if ( $product ) {
					$url = get_permalink( $product );
				}
			}
			if ( ! $url ) {
				$url = 'https://www.vapestore-au.com/' . $match[2] . '/' . $match[3];
			}
			return 'href="' . esc_url( $url . $match[4] ) . '"';
		},
		$html
	);
	return '<div class="wp-block-group alignwide collection-rich-text' . ( $is_body ? ' site-collection-copy' : '' ) . '">' . wp_kses_post( $html ) . '</div>';
}
add_filter( 'render_block', 'vapestore_au_collection_copy', 10, 2 );
