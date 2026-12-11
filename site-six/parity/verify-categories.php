<?php
/** Preserve explicit source category assignments, including an empty assignment. */
$source = new SplFileObject( '/site-data/products.csv', 'r' ); $header = $source->fgetcsv( ',', '"', '' ); $rows = array();
while ( ! $source->eof() ) { $r = $source->fgetcsv( ',', '"', '' ); if ( $r && array( null ) !== $r ) { $rows[] = array_combine( $header, $r ); } }
global $wpdb; $ids = array();
foreach ( $wpdb->get_results( "SELECT post_id,meta_value FROM {$wpdb->postmeta} WHERE meta_key='_site_six_source_handle'" ) as $p ) { $ids[ $p->meta_value ] = $p->post_id; }
$callback = array( 'WC_Post_Data', 'force_default_term' );
$priority = has_action( 'set_object_terms', $callback );
if ( false !== $priority ) { remove_action( 'set_object_terms', $callback, $priority ); }
wp_defer_term_counting( true ); $corrected = 0;
foreach ( $rows as $row ) {
	$id = $ids[ $row['handle'] ] ?? 0;
	if ( ! $id ) { WP_CLI::error( 'Missing product ' . $row['handle'] ); }
	if ( '' === trim( $row['collections'] ) && wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'ids' ) ) ) { wp_set_object_terms( $id, array(), 'product_cat' ); ++$corrected; }
}
wp_defer_term_counting( false );
if ( false !== $priority ) { add_action( 'set_object_terms', $callback, $priority, 5 ); }
wp_cache_flush(); $errors = array();
foreach ( $rows as $row ) {
	$expected = array_filter( array_map( 'sanitize_title', explode( ', ', $row['collections'] ) ) );
	$actual = wp_get_post_terms( $ids[ $row['handle'] ], 'product_cat', array( 'fields' => 'slugs' ) );
	sort( $expected ); sort( $actual );
	if ( $actual !== $expected ) { $errors[] = $row['handle']; }
}
if ( $errors ) { WP_CLI::error( 'Category mismatches: ' . implode( ', ', array_slice( $errors, 0, 10 ) ) ); }
$labels = array();
foreach ( $rows as $row ) {
	foreach ( array_filter( array_map( 'trim', explode( '>', $row['category_path'] ) ) ) as $crumb ) { $labels[ sanitize_title( $crumb ) ] = $crumb; }
}
foreach ( array_keys( $ids ) as $handle ) {
	foreach ( wp_get_post_terms( $ids[ $handle ], 'product_cat' ) as $term ) {
		$expected = $labels[ $term->slug ] ?? ucwords( str_replace( '-', ' ', $term->slug ) );
		if ( $term->name !== $expected ) { $errors[] = $term->slug . ' label "' . $term->name . '" != "' . $expected . '"'; }
	}
}
if ( $errors ) { WP_CLI::error( 'Category assignment or label mismatches: ' . implode( ', ', array_slice( array_unique( $errors ), 0, 10 ) ) ); }
WP_CLI::success( count( $rows ) . ' assignments and ' . count( $labels ) . ' category labels match the CSV; removed ' . $corrected . ' automatic default assignments from source-uncategorized products.' );
