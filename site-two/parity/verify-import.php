<?php
/** Read-only verification of every imported CSV record and its attached image bytes. */
$source = new SplFileObject( '/site-data/products.csv', 'r' );
$header = $source->fgetcsv( ',', '"', '' );
$seen = array();
$errors = array();
$count = 0;
while ( ! $source->eof() ) {
	$values = $source->fgetcsv( ',', '"', '' );
	if ( ! $values || array( null ) === $values ) { continue; }
	$row = array_combine( $header, $values );
	$ids = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'meta_key' => '_site_two_source_handle', 'meta_value' => $row['handle'], 'fields' => 'ids', 'posts_per_page' => 2 ) );
	if ( count( $ids ) !== 1 ) { $errors[] = $row['handle'] . ': missing or duplicated'; continue; }
	$product = wc_get_product( $ids[0] );
	if ( ! $product || (float) $product->get_price() !== (float) $row['price_min'] || (float) $product->get_regular_price() !== max( (float) $row['price_min'], (float) $row['price_max'] ) ) { $errors[] = $row['handle'] . ': price mismatch'; }
	if ( $product->is_in_stock() !== ( '1' === $row['in_stock'] ) ) { $errors[] = $row['handle'] . ': stock mismatch'; }
	$expected = array();
	foreach ( array_filter( explode( ', ', $row['images'] ) ) as $image ) { $expected[] = hash_file( 'sha256', '/site-media/' . basename( $image ) ); }
	$actual = array();
	foreach ( array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() ) as $image_id ) {
		if ( ! $image_id ) { continue; }
		$file = get_attached_file( $image_id );
		if ( ! $file || ! is_readable( $file ) ) { $errors[] = $row['handle'] . ': missing attachment'; continue; }
		$original = wp_get_original_image_path( $image_id );
		$actual[] = hash_file( 'sha256', $original ? $original : $file );
	}
	$expected = array_values( array_unique( $expected ) ); $actual = array_values( array_unique( $actual ) ); sort( $expected ); sort( $actual );
	if ( $actual !== $expected ) { $errors[] = $row['handle'] . ': image content mismatch'; }
	$seen[] = $ids[0]; ++$count;
	if ( 0 === $count % 50 ) { wp_cache_flush(); }
}
$total = (int) wp_count_posts( 'product' )->publish;
echo wp_json_encode( array( 'verified' => $count, 'published' => $total, 'errors' => $errors ), JSON_PRETTY_PRINT ) . PHP_EOL;
if ( $errors || 2048 !== $count || 2048 !== $total ) { WP_CLI::error( 'Import verification failed.' ); }
WP_CLI::success( 'Every product price, stock status and attached image content matches the cleaned CSV.' );
