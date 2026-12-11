<?php
/** Validate a repeat import against one already imported product. */
$source = new SplFileObject( '/site-data/products.csv', 'r' );
$header = $source->fgetcsv( ',', '"', '' );
$row = $source->fgetcsv( ',', '"', '' );
$record = array_combine( $header, $row );
$find = static function () use ( $record ) {
	$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'meta_key' => '_site_two_source_handle', 'meta_value' => $record['handle'], 'fields' => 'ids', 'posts_per_page' => 2 ) );
	if ( 1 !== count( $ids ) ) { WP_CLI::error( 'Expected exactly one product before/after repeat import.' ); }
	$p = wc_get_product( $ids[0] );
	return array( 'id' => $p->get_id(), 'image' => $p->get_image_id(), 'gallery' => $p->get_gallery_image_ids(), 'price' => $p->get_price(), 'categories' => $p->get_category_ids() );
};
$before = $find();
$file = wp_tempnam( 'site-two-import-repeat.csv' );
$csv = new SplFileObject( $file, 'w' ); $csv->fputcsv( $header, ',', '"', '' ); $csv->fputcsv( $row, ',', '"', '' ); unset( $csv );
site_two_import_products( array(), array( 'file' => $file, 'media-dir' => '/site-media', 'dry-run' => true ) );
site_two_import_products( array(), array( 'file' => $file, 'media-dir' => '/site-media' ) );
wp_delete_file( $file );
wp_cache_flush(); $after = $find();
if ( $before !== $after ) { WP_CLI::error( 'Repeat import changed identity, image IDs or price.' ); }
WP_CLI::success( 'Repeat import retained the same product, gallery IDs and price.' );
