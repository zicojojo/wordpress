<?php
/** Explicit, repeatable WooCommerce CSV import command. */
defined( 'ABSPATH' ) || exit;
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

/**
 * Import the scraped CSV without changing the source file.
 *
 * ## OPTIONS
 *
 * --file=<path>
 * : Absolute path to data/products.csv, accessible inside WordPress.
 *
 * [--media-dir=<path>]
 * : Directory containing the scraped local image files.
 *
 * [--dry-run]
 * : Validate the entire CSV and images without database or media writes.
 *
 * ## EXAMPLES
 *
 *     wp site-two import-products --file=/data/products.csv --media-dir=/data/media --dry-run
 */
function site_two_import_products( $args, $assoc ) {
	if ( ! class_exists( 'WC_Product_Simple' ) ) {
		WP_CLI::error( 'Activate WooCommerce before importing.' );
	}
	$file = isset( $assoc['file'] ) ? realpath( $assoc['file'] ) : false;
	if ( ! $file || ! is_readable( $file ) ) {
		WP_CLI::error( 'Provide a readable CSV using --file.' );
	}
	$media = isset( $assoc['media-dir'] ) ? realpath( $assoc['media-dir'] ) : false;
	$dry = isset( $assoc['dry-run'] );
	$fh = new SplFileObject( $file, 'r' );
	if ( false === $fh ) {
		WP_CLI::error( 'Cannot open CSV.' );
	}
	$header = $fh->fgetcsv( ',', '"', '' );
	if ( ! $header ) {
		unset( $fh );
		WP_CLI::error( 'CSV header is missing.' );
	}
	$header[0] = preg_replace( '/^\xEF\xBB\xBF/', '', $header[0] );
	$required = array( 'handle', 'title', 'url', 'description_text', 'price_min', 'price_max', 'skus', 'in_stock', 'images', 'collections', 'tags', 'seo_title', 'meta_description' );
	if ( array_diff( $required, $header ) || count( $header ) !== count( array_unique( $header ) ) ) {
		unset( $fh );
		WP_CLI::error( 'CSV columns do not match the scraped product schema.' );
	}
	$rows = array();
	$line = 1;
	while ( ! $fh->eof() ) {
		$values = $fh->fgetcsv( ',', '"', '' );
		if ( false === $values ) { continue; }
		++$line;
		if ( array( null ) === $values ) {
			continue;
		}
		if ( count( $values ) !== count( $header ) ) {
			WP_CLI::error( 'Column mismatch on line ' . $line );
		}
		$row = array_combine( $header, $values );
		if ( ! trim( $row['handle'] ) || ! trim( $row['title'] ) || ! is_numeric( $row['price_min'] ) || ! is_numeric( $row['price_max'] ) || (float) $row['price_min'] < 0 || (float) $row['price_max'] < 0 || ! in_array( $row['in_stock'], array( '0', '1' ), true ) ) {
			WP_CLI::error( 'Invalid identity, price or stock on line ' . $line );
		}
		$row['_images'] = array();
		foreach ( array_filter( array_map( 'trim', explode( ', ', $row['images'] ) ) ) as $image ) {
			$path = $media ? realpath( $media . DIRECTORY_SEPARATOR . basename( $image ) ) : false;
			if ( ! $path || strpos( $path, $media . DIRECTORY_SEPARATOR ) !== 0 || ! is_readable( $path ) || ! wp_get_image_mime( $path ) ) {
				WP_CLI::error( 'Missing or invalid local image on line ' . $line . '. Supply --media-dir.' );
			}
			$row['_images'][] = $path;
		}
		$rows[ $row['handle'] ] = $row;
	}
	unset( $fh );
	if ( ! $rows ) {
		WP_CLI::error( 'CSV contains no products; finish the scrape before importing.' );
	}
	if ( $dry ) {
		WP_CLI::success( count( $rows ) . ' unique products validated. No changes made.' );
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	// Generate the two listing sizes; galleries retain the full original image.
	$site_two_sizes = static function ( $sizes ) {
		return array_intersect_key( $sizes, array_flip( array( 'site-two-card', 'woocommerce_thumbnail' ) ) );
	};
	add_filter( 'intermediate_image_sizes_advanced', $site_two_sizes );
	$count = 0;
	foreach ( $rows as $row ) {
		try {
			$matches = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'meta_key' => '_site_two_source_handle', 'meta_value' => $row['handle'], 'fields' => 'ids', 'posts_per_page' => 1 ) );
			$id = $matches ? (int) $matches[0] : ( $row['skus'] ? wc_get_product_id_by_sku( $row['skus'] ) : 0 );
			$product = $id ? wc_get_product( $id ) : new WC_Product_Simple();
			if ( ! $product || ! $product->is_type( 'simple' ) ) {
				throw new RuntimeException( 'Existing product is not a simple product.' );
			}
			$product->set_name( sanitize_text_field( $row['title'] ) );
			$product->set_slug( sanitize_title( $row['handle'] ) );
			$product->set_description( wp_kses_post( $row['description_text'] ) );
			$product->set_sku( sanitize_text_field( $row['skus'] ) );
			$regular = max( (float) $row['price_min'], (float) $row['price_max'] );
			$product->set_regular_price( wc_format_decimal( $regular ) );
			$product->set_sale_price( (float) $row['price_min'] < $regular ? wc_format_decimal( $row['price_min'] ) : '' );
			$product->set_stock_status( '1' === $row['in_stock'] ? 'instock' : 'outofstock' );
			$product->set_status( 'publish' );
			foreach ( array( 'collections' => 'product_cat', 'tags' => 'product_tag' ) as $field => $taxonomy ) {
				$ids = array();
				foreach ( array_filter( array_map( 'trim', explode( ', ', $row[ $field ] ) ) ) as $term ) {
					$existing = term_exists( $term, $taxonomy );
					$existing = $existing ? $existing : wp_insert_term( $term, $taxonomy );
					if ( is_wp_error( $existing ) ) {
						throw new RuntimeException( $existing->get_error_message() );
					}
					$ids[] = (int) ( is_array( $existing ) ? $existing['term_id'] : $existing );
				}
				if ( 'collections' === $field ) {
					$product->set_category_ids( $ids );
				} else {
					$product->set_tag_ids( $ids );
				}
			}
			$product->update_meta_data( '_site_two_source_handle', $row['handle'] );
			$product->update_meta_data( '_site_two_source_url', esc_url_raw( $row['url'] ) );
			$product->update_meta_data( '_yoast_wpseo_title', sanitize_text_field( $row['seo_title'] ) );
			$product->update_meta_data( '_yoast_wpseo_metadesc', sanitize_text_field( $row['meta_description'] ) );
			$id = $product->save();
			$images = array();
			foreach ( $row['_images'] as $image ) {
				$key = hash_file( 'sha256', $image );
				$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_site_two_image_hash', 'meta_value' => $key, 'fields' => 'ids', 'posts_per_page' => 1 ) );
				$attachment = $found ? (int) $found[0] : 0;
				if ( ! $attachment ) {
					$temp = wp_tempnam( basename( $image ) );
					if ( ! $temp || ! copy( $image, $temp ) ) {
						throw new RuntimeException( 'Unable to copy source image.' );
					}
					$attachment = media_handle_sideload( array( 'name' => basename( $image ), 'tmp_name' => $temp ), $id, $row['title'] );
					if ( is_wp_error( $attachment ) ) {
						wp_delete_file( $temp );
						throw new RuntimeException( $attachment->get_error_message() );
					}
					update_post_meta( $attachment, '_site_two_image_hash', $key );
					update_post_meta( $attachment, '_wp_attachment_image_alt', sanitize_text_field( $row['title'] ) );
				}
				$images[] = $attachment;
			}
			if ( $images ) {
				$product->set_image_id( array_shift( $images ) );
				$product->set_gallery_image_ids( $images );
				$product->save();
			}
			// Preserve explicitly unassigned source categories; WooCommerce otherwise adds its default.
			if ( '' === trim( $row['collections'] ) ) {
				$callback = array( 'WC_Post_Data', 'force_default_term' );
				$priority = has_action( 'set_object_terms', $callback );
				if ( false !== $priority ) { remove_action( 'set_object_terms', $callback, $priority ); }
				wp_set_object_terms( $id, array(), 'product_cat' );
				if ( false !== $priority ) { add_action( 'set_object_terms', $callback, $priority, 5 ); }
			}
			++$count;
			if ( 0 === $count % 50 ) {
				WP_CLI::log( sprintf( 'Imported %d/%d products.', $count, count( $rows ) ) );
				wp_cache_flush();
			}
		} catch ( Throwable $error ) {
			WP_CLI::error( $row['handle'] . ': ' . $error->getMessage() . ' Earlier products may be saved; rerun safely after fixing the cause.' );
		}
	}
	remove_filter( 'intermediate_image_sizes_advanced', $site_two_sizes );
	WP_CLI::success( $count . ' products imported or updated.' );
}
WP_CLI::add_command( 'site-two import-products', 'site_two_import_products' );
