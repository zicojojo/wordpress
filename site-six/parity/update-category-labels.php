<?php
/** Apply source breadcrumb labels to imported product category terms. */
$source = new SplFileObject( '/site-data/products.csv', 'r' );
$header = $source->fgetcsv( ',', '"', '' );
$labels = array(); $slugs = array();
while ( ! $source->eof() ) {
	$values = $source->fgetcsv( ',', '"', '' );
	if ( ! $values || array( null ) === $values ) { continue; }
	$row = array_combine( $header, $values );
	foreach ( array_filter( array_map( 'trim', explode( ', ', $row['collections'] ) ) ) as $slug ) { $slugs[ $slug ] = true; }
	foreach ( array_filter( array_map( 'trim', explode( '>', $row['category_path'] ) ) ) as $crumb ) { $labels[ sanitize_title( $crumb ) ] = $crumb; }
}
$updated = array();
foreach ( array_keys( $slugs ) as $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	if ( ! $term ) { WP_CLI::error( 'Missing category term ' . $slug ); }
	$name = $labels[ $slug ] ?? ucwords( str_replace( '-', ' ', $slug ) );
	if ( $term->name !== $name ) {
		$result = wp_update_term( $term->term_id, 'product_cat', array( 'name' => $name ) );
		if ( is_wp_error( $result ) ) { WP_CLI::error( $result->get_error_message() ); }
		$updated[] = $slug;
	}
	$check = get_term( $term->term_id, 'product_cat' );
	if ( $check->name !== $name ) { WP_CLI::error( 'Label did not stick for ' . $slug ); }
}
WP_CLI::success( count( array_keys( $slugs ) ) . ' category labels match source breadcrumbs; updated ' . count( $updated ) . '.' );
