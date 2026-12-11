<?php
/**
 * WP-CLI catalogue importer reading data/products.csv (or data/out/products.csv).
 *
 * @package vapestore-au
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

/**
 * Import Vapestore AU catalogue data into WooCommerce.
 */
class Vapestore_AU_Import_Command {

	/**
	 * Category hierarchy map (child slug => parent slug).
	 *
	 * @var array<string,string>
	 */
	private array $parent_map = array(
		'alibarbar-ingot-9k-vapes-australia'     => 'alibarbar-vapes',
		'bong-set-bongs'                         => 'bongs-australia',
		'designer-bong-bongs'                    => 'bongs-australia',
		'ehuka-vape-oil'                         => 'ehuka-shisha-australia',
		'ehuka-x1-shisha'                        => 'ehuka-shisha-australia',
		'iget-one-12k-vapes-australia'           => 'iget-vapes',
		'ranch-filters-australia'                => 'paper-filters-tobacco-australia',
		'raw-rolling-paper'                      => 'paper-filters-tobacco-australia',
		'tally-ho-paper'                         => 'paper-filters-tobacco-australia',
		'ventti-paper'                           => 'paper-filters-tobacco-australia',
		'picco-break-30k-vapes-australia'        => 'picco-vapes',
		'picco-star-40k-vapes-australia'         => 'picco-vapes',
		'punkapes-ultra-6k-vapes-australia'      => 'punkapes-vapes',
		'punkapes-ultra-pro-12k-vapes-australia' => 'punkapes-vapes',
	);

	/**
	 * Import products, categories, attributes, and images from CSV.
	 *
	 * ## OPTIONS
	 *
	 * [--file=<path>]
	 * : Path to products.csv. Defaults to data/products.csv or data/out/products.csv.
	 *
	 * [--collections=<path>]
	 * : Path to collections.csv.
	 *
	 * [--collections-meta=<path>]
	 * : Path to collections_meta.json with titles and rich descriptions.
	 *
	 * [--details=<path>]
	 * : Path to product_details.json with rich descriptions and attributes.
	 *
	 * [--media-dir=<path>]
	 * : Directory containing pre-downloaded product images keyed by <handle>.<ext>.
	 *
	 * [--prune-empty-cats]
	 * : Delete empty product categories that are not in the imported collections.
	 *
	 * ## EXAMPLES
	 *
	 *     wp vapestore import-products --file=/tmp/vapestore-import/products.csv
	 *
	 * @when after_wp_load
	 */
	public function __invoke( $args, $assoc_args ) {
		if ( ! class_exists( 'WooCommerce' ) || ! class_exists( 'WC_Product_Simple' ) ) {
			WP_CLI::error( 'WooCommerce must be active to import products.' );
		}

		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$csv_path = $this->resolve_path(
			$assoc_args['file'] ?? '',
			array(
				ABSPATH . 'data/products.csv',
				ABSPATH . 'data/out/products.csv',
				dirname( ABSPATH ) . '/data/products.csv',
				dirname( ABSPATH ) . '/data/out/products.csv',
				get_template_directory() . '/data/products.csv',
			)
		);
		if ( ! $csv_path ) {
			WP_CLI::error( 'Could not locate products.csv. Pass --file=/path/to/products.csv.' );
		}

		$base_dir         = dirname( $csv_path );
		$collections_path = $this->resolve_path(
			$assoc_args['collections'] ?? '',
			array( $base_dir . '/collections.csv' )
		);
		$col_meta_path    = $this->resolve_path(
			$assoc_args['collections-meta'] ?? '',
			array( $base_dir . '/collections_meta.json' )
		);
		$details_path     = $this->resolve_path(
			$assoc_args['details'] ?? '',
			array( $base_dir . '/product_details.json' )
		);
		$media_dir        = ! empty( $assoc_args['media-dir'] ) && is_dir( $assoc_args['media-dir'] )
			? rtrim( $assoc_args['media-dir'], '/' )
			: ( is_dir( dirname( $base_dir ) . '/media' ) ? dirname( $base_dir ) . '/media' : '' );

		$details = $details_path ? json_decode( (string) file_get_contents( $details_path ), true ) : array();
		if ( ! is_array( $details ) ) {
			$details = array();
		}

		$cat_ids = $this->sync_categories( $collections_path, $col_meta_path );
		$rows    = $this->read_csv( $csv_path );

		WP_CLI::log( sprintf( 'Importing %d products from %s...', count( $rows ), $csv_path ) );

		$imported = 0;
		$errors   = 0;

		foreach ( $rows as $row ) {
			$handle = trim( $row['handle'] ?? '' );
			if ( '' === $handle ) {
				continue;
			}

			$product_id = $this->find_product_id( $handle );
			$product    = $product_id ? wc_get_product( $product_id ) : new WC_Product_Simple();
			if ( ! $product || ! ( $product instanceof WC_Product ) ) {
				$product = new WC_Product_Simple();
			}

			$title         = trim( $row['title'] ?? $handle );
			$meta_desc     = trim( $row['meta_description'] ?? '' );
			$desc_text     = trim( $row['description_text'] ?? '' );
			$detail        = $details[ $handle ] ?? array();
			$rich_desc     = ! empty( $detail['description_html'] )
				? $this->rewrite_internal_links( (string) $detail['description_html'] )
				: ( '' !== $desc_text ? wpautop( esc_html( $desc_text ) ) : wpautop( esc_html( $meta_desc ) ) );

			$regular_price = trim( $row['regular_price'] ?? '' );
			$sale_price    = trim( $row['sale_price'] ?? '' );
			$price_min     = trim( $row['price_min'] ?? '' );
			if ( '' === $regular_price ) {
				$regular_price = $price_min;
			}

			$skus = array_filter( array_map( 'trim', explode( '|', (string) ( $row['skus'] ?? '' ) ) ) );
			$sku  = $skus[0] ?? '';

			$in_stock_raw = strtolower( trim( (string) ( $row['in_stock'] ?? '' ) ) );
			$in_stock     = in_array( $in_stock_raw, array( 'true', '1', 'yes' ), true );

			$product->set_name( $title );
			$product->set_slug( $handle );
			$product->set_status( 'publish' );
			$product->set_catalog_visibility( 'visible' );
			$product->set_description( $rich_desc );
			$product->set_short_description( $meta_desc );

			if ( '' !== $sku ) {
				$existing_sku_id = wc_get_product_id_by_sku( $sku );
				if ( ! $existing_sku_id || (int) $existing_sku_id === (int) $product->get_id() ) {
					$product->set_sku( $sku );
				}
			}

			if ( '' !== $regular_price ) {
				$product->set_regular_price( $regular_price );
				if ( '' !== $sale_price && (float) $sale_price < (float) $regular_price ) {
					$product->set_sale_price( $sale_price );
					$product->set_price( $sale_price );
				} else {
					$product->set_sale_price( '' );
					$product->set_price( $regular_price );
				}
			}

			if ( isset( $detail['available'] ) && is_numeric( $detail['available'] ) ) {
				$qty = (int) $detail['available'];
				$product->set_manage_stock( true );
				$product->set_stock_quantity( $qty );
				$product->set_stock_status( $in_stock && $qty > 0 ? 'instock' : 'outofstock' );
			} else {
				$product->set_manage_stock( false );
				$product->set_stock_status( $in_stock ? 'instock' : 'outofstock' );
			}

			// Attributes from detail or CSV brand.
			$raw_attrs = ! empty( $detail['attributes'] ) && is_array( $detail['attributes'] )
				? $detail['attributes']
				: array();
			if ( empty( $raw_attrs ) && ! empty( $row['brand'] ) ) {
				$raw_attrs[] = array( 'name' => 'Brand', 'value' => trim( $row['brand'] ) );
			}
			if ( ! empty( $raw_attrs ) ) {
				$wc_attrs = array();
				foreach ( $raw_attrs as $pos => $attr ) {
					$aname = trim( (string) ( $attr['name'] ?? '' ) );
					$aval  = trim( (string) ( $attr['value'] ?? '' ) );
					if ( '' === $aname || '' === $aval ) {
						continue;
					}
					$obj = new WC_Product_Attribute();
					$obj->set_name( $aname );
					$obj->set_options( array( $aval ) );
					$obj->set_position( $pos );
					$obj->set_visible( true );
					$obj->set_variation( false );
					$wc_attrs[] = $obj;
				}
				$product->set_attributes( $wc_attrs );
			}

			// Categories from collections column.
			$col_slugs   = array_filter( array_map( 'trim', explode( '|', (string) ( $row['collections'] ?? '' ) ) ) );
			$term_id_set = array();
			foreach ( $col_slugs as $slug ) {
				if ( ! isset( $cat_ids[ $slug ] ) ) {
					$cat_ids[ $slug ] = $this->ensure_category( $slug, ucwords( str_replace( '-', ' ', $slug ) ), '' );
				}
				if ( ! empty( $cat_ids[ $slug ] ) ) {
					$term_id_set[] = (int) $cat_ids[ $slug ];
				}
			}
			if ( ! empty( $term_id_set ) ) {
				$product->set_category_ids( array_values( array_unique( $term_id_set ) ) );
			}

			// Tags.
			$tag_names = array_filter( array_map( 'trim', explode( '|', (string) ( $row['tags'] ?? '' ) ) ) );
			if ( ! empty( $tag_names ) ) {
				$tag_ids = array();
				foreach ( $tag_names as $tname ) {
					$t = term_exists( $tname, 'product_tag' );
					if ( ! $t ) {
						$t = wp_insert_term( $tname, 'product_tag' );
					}
					if ( ! is_wp_error( $t ) && isset( $t['term_id'] ) ) {
						$tag_ids[] = (int) $t['term_id'];
					}
				}
				if ( ! empty( $tag_ids ) ) {
					$product->set_tag_ids( $tag_ids );
				}
			}

			// Image attachment.
			$img_urls   = array_filter( array_map( 'trim', explode( '|', (string) ( $row['images'] ?? '' ) ) ) );
			$thumb_id   = $this->ensure_product_image( $handle, $title, $img_urls[0] ?? '', $media_dir );
			if ( $thumb_id ) {
				$product->set_image_id( $thumb_id );
			}

			$saved_id = $product->save();
			if ( ! $saved_id ) {
				++$errors;
				continue;
			}

			$stock_text = trim( (string) ( $detail['status_text'] ?? $row['stock_text'] ?? '' ) );
			update_post_meta( $saved_id, '_vapestore_stock_text', $stock_text );
			update_post_meta( $saved_id, '_vapestore_seo_title', trim( (string) ( $row['seo_title'] ?? '' ) ) );
			update_post_meta( $saved_id, '_vapestore_meta_description', $meta_desc );

			++$imported;
			if ( 0 === $imported % 25 ) {
				WP_CLI::log( sprintf( '  Imported %d/%d...', $imported, count( $rows ) ) );
			}
		}

		// Link parent hierarchy after all categories exist.
		foreach ( $this->parent_map as $child_slug => $parent_slug ) {
			if ( isset( $cat_ids[ $child_slug ], $cat_ids[ $parent_slug ] ) ) {
				wp_update_term( $cat_ids[ $child_slug ], 'product_cat', array( 'parent' => (int) $cat_ids[ $parent_slug ] ) );
			}
		}

		if ( isset( $assoc_args['prune-empty-cats'] ) ) {
			$all_cats = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
			if ( ! is_wp_error( $all_cats ) ) {
				foreach ( $all_cats as $cat ) {
					if ( 'uncategorized' === $cat->slug ) {
						continue;
					}
					if ( ! in_array( $cat->slug, array_keys( $cat_ids ), true ) && 0 === (int) $cat->count ) {
						wp_delete_term( $cat->term_id, 'product_cat' );
					}
				}
			}
		}

		// Recount taxonomy terms and refresh WooCommerce lookup tables.
		$all_term_ids = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'fields' => 'ids' ) );
		if ( ! is_wp_error( $all_term_ids ) && ! empty( $all_term_ids ) ) {
			wp_update_term_count_now( $all_term_ids, 'product_cat' );
		}
		if ( function_exists( 'wc_delete_product_transients' ) ) {
			wc_delete_product_transients();
		}
		if ( function_exists( 'wc_update_product_lookup_tables' ) ) {
			wc_update_product_lookup_tables();
		}

		WP_CLI::success( sprintf( 'Done. Imported: %d, Errors: %d, Categories: %d', $imported, $errors, count( $cat_ids ) ) );
	}

	/** Resolve first existing file path from candidate list. */
	private function resolve_path( string $explicit, array $candidates ): string {
		if ( '' !== $explicit && is_readable( $explicit ) ) {
			return $explicit;
		}
		foreach ( $candidates as $c ) {
			if ( is_readable( $c ) ) {
				return $c;
			}
		}
		return '';
	}

	/** Read CSV into associative rows using SplFileObject (no raw fopen). */
	private function read_csv( string $path ): array {
		$file = new SplFileObject( $path, 'r' );
		$file->setFlags( SplFileObject::READ_CSV | SplFileObject::READ_AHEAD | SplFileObject::SKIP_EMPTY );
		$headers = null;
		$rows    = array();
		foreach ( $file as $line ) {
			if ( ! is_array( $line ) || ( 1 === count( $line ) && null === $line[0] ) ) {
				continue;
			}
			if ( null === $headers ) {
				$headers = array_map( static fn( $h ) => trim( (string) $h ), $line );
				continue;
			}
			$assoc = array();
			foreach ( $headers as $idx => $key ) {
				$assoc[ $key ] = $line[ $idx ] ?? '';
			}
			$rows[] = $assoc;
		}
		return $rows;
	}

	/** Sync collections from collections.csv and collections_meta.json. */
	private function sync_categories( string $collections_path, string $meta_path ): array {
		$meta_map = array();
		if ( $meta_path ) {
			$meta_list = json_decode( (string) file_get_contents( $meta_path ), true );
			if ( is_array( $meta_list ) ) {
				foreach ( $meta_list as $item ) {
					if ( ! empty( $item['handle'] ) ) {
						$meta_map[ $item['handle'] ] = $item;
					}
				}
			}
		}

		$cat_ids = array();
		if ( $collections_path ) {
			foreach ( $this->read_csv( $collections_path ) as $crow ) {
				$slug = trim( $crow['handle'] ?? '' );
				if ( '' === $slug ) {
					continue;
				}
				$info  = $meta_map[ $slug ] ?? array();
				$title = trim( (string) ( $info['title'] ?? '' ) );
				if ( '' === $title ) {
					$title = ucwords( str_replace( '-', ' ', $slug ) );
				}
				$desc = trim( (string) ( $info['description_text'] ?? '' ) );
				$cat_ids[ $slug ] = $this->ensure_category( $slug, $title, $desc );
			}
		}
		foreach ( $meta_map as $slug => $info ) {
			if ( ! isset( $cat_ids[ $slug ] ) ) {
				$cat_ids[ $slug ] = $this->ensure_category(
					$slug,
					trim( (string) ( $info['title'] ?? $slug ) ),
					trim( (string) ( $info['description_text'] ?? '' ) )
				);
			}
		}
		return $cat_ids;
	}

	/** Create or update a product_cat term by slug. */
	private function ensure_category( string $slug, string $name, string $description ): int {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			wp_update_term(
				(int) $term->term_id,
				'product_cat',
				array(
					'name'        => $name,
					'description' => $description,
				)
			);
			return (int) $term->term_id;
		}
		$res = wp_insert_term(
			$name,
			'product_cat',
			array(
				'slug'        => $slug,
				'description' => $description,
			)
		);
		if ( is_wp_error( $res ) ) {
			return 0;
		}
		return (int) $res['term_id'];
	}

	/** Find existing product post ID by slug. */
	private function find_product_id( string $handle ): int {
		$post = get_page_by_path( $handle, OBJECT, 'product' );
		return $post ? (int) $post->ID : 0;
	}

	/** Rewrite source Next.js collection/product links to local WordPress permalinks. */
	private function rewrite_internal_links( string $html ): string {
		$html = preg_replace_callback(
			'#href=(["\'])/collections/([a-z0-9-]+)/*\1#i',
			static fn( $m ) => 'href="' . esc_url( home_url( '/product-category/' . $m[2] . '/' ) ) . '"',
			$html
		) ?? $html;
		$html = preg_replace_callback(
			'#href=(["\'])/products/([a-z0-9-]+)/*\1#i',
			static fn( $m ) => 'href="' . esc_url( home_url( '/product/' . $m[2] . '/' ) ) . '"',
			$html
		) ?? $html;
		return $html;
	}

	/** Attach pre-downloaded image or sideload remote image idempotently. */
	private function ensure_product_image( string $handle, string $title, string $remote_url, string $media_dir ): int {
		$existing = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_vapestore_source_handle',
				'meta_value'     => $handle,
			)
		);
		if ( ! empty( $existing ) ) {
			return (int) $existing[0];
		}

		$local_file = '';
		if ( '' !== $media_dir ) {
			$matches = glob( $media_dir . '/' . $handle . '.*' );
			if ( ! empty( $matches ) && is_readable( $matches[0] ) && filesize( $matches[0] ) > 0 ) {
				$local_file = $matches[0];
			}
		}

		if ( '' !== $local_file ) {
			$tmp_file = wp_tempnam( basename( $local_file ) );
			if ( copy( $local_file, $tmp_file ) ) {
				$file_array = array(
					'name'     => basename( $local_file ),
					'tmp_name' => $tmp_file,
				);
				$attach_id  = media_handle_sideload( $file_array, 0, $title );
				if ( ! is_wp_error( $attach_id ) ) {
					update_post_meta( (int) $attach_id, '_vapestore_source_handle', $handle );
					return (int) $attach_id;
				}
				wp_delete_file( $tmp_file );
			}
		}

		if ( '' !== $remote_url ) {
			$attach_id = media_sideload_image( $remote_url, 0, $title, 'id' );
			if ( ! is_wp_error( $attach_id ) ) {
				update_post_meta( (int) $attach_id, '_vapestore_source_handle', $handle );
				return (int) $attach_id;
			}
		}

		return 0;
	}
}

WP_CLI::add_command( 'vapestore import-products', 'Vapestore_AU_Import_Command' );
