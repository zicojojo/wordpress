<?php
/**
 * One-time VapeStore -> Rank Math migration. Run from the WordPress directory:
 *   wp eval-file /absolute/path/migrate-rank-math.php
 *   wp db export /private/path/before-rank-math.sql
 *   wp eval-file /absolute/path/migrate-rank-math.php apply
 *
 * Default: dry run. Existing nonempty Rank Math fields are never overwritten.
 * Original metadata and catalogue content are never changed.
 * Products: copies stored custom SEO title/description (not generated fallbacks).
 * Categories: preserves the former theme's generated first-page title/description.
 * Scope excludes homepage, shop, posts, pages, schema, robots and plugin settings.
 * Activate Rank Math before applying. Keep this CLI-only file outside public_html.
 */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( "Run this file with WP-CLI.\n" );
}

( static function ( $arguments ) {
	$mode = $arguments[0] ?? 'dry-run';
	if ( count( $arguments ) > 1 || ! in_array( $mode, array( 'dry-run', 'apply' ), true ) ) {
		WP_CLI::error( 'Usage: wp eval-file migrate-rank-math.php [dry-run|apply]' );
	}
	$apply = 'apply' === $mode;
	if ( $apply && ! defined( 'RANK_MATH_VERSION' ) ) {
		WP_CLI::error( 'Activate Rank Math before applying this migration.' );
	}
	if ( ! post_type_exists( 'product' ) || ! taxonomy_exists( 'product_cat' ) ) {
		WP_CLI::error( 'WooCommerce products and categories must be registered.' );
	}
	$counts = array( 'planned' => 0, 'written' => 0, 'preserved' => 0, 'missing' => 0, 'failed' => 0 );
	$clean = static function ( $text ) {
		$text = html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		return trim( preg_replace( '/\s+/u', ' ', $text ) ?? $text );
	};
	$trim = static function ( $text ) use ( $clean ) {
		$text = $clean( $text );
		if ( mb_strlen( $text, 'UTF-8' ) <= 158 ) {
			return $text;
		}
		$slice = mb_substr( $text, 0, 157, 'UTF-8' );
		$slice = preg_replace( '/\s+\S*$/u', '', $slice ) ?? $slice;
		return rtrim( $slice, " \t\n\r.,;:-" ) . '…';
	};
	$save = static function ( $type, $id, $key, $value ) use ( $apply, &$counts ) {
		$current = get_metadata( $type, $id, $key, true );
		if ( ! is_scalar( $current ) || '' !== trim( (string) $current ) ) {
			++$counts['preserved'];
			return;
		}
		if ( '' === trim( $value ) ) {
			++$counts['missing'];
			return;
		}
		++$counts['planned'];
		WP_CLI::log( sprintf( '%s %s:%d %s = %s', $apply ? 'WRITE' : 'WOULD WRITE', $type, $id, $key, $value ) );
		if ( $apply ) {
			$result = update_metadata( $type, $id, $key, wp_slash( $value ) );
			if ( is_wp_error( $result ) || false === $result ) {
				++$counts['failed'];
				WP_CLI::warning( sprintf( 'Could not save %s:%d %s', $type, $id, $key ) );
			} else {
				++$counts['written'];
			}
		}
	};
	WP_CLI::log( 'Mode: ' . $mode . ' | Site: ' . home_url( '/' ) );
	$page = 1;
	do {
		$ids = get_posts( array(
			'post_type' => 'product', 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 100, 'paged' => $page++, 'fields' => 'ids', 'orderby' => 'ID', 'order' => 'ASC',
		) );
		foreach ( $ids as $id ) {
			$save( 'post', $id, 'rank_math_title', $clean( get_post_meta( $id, '_vapestore_seo_title', true ) ) );
			$save( 'post', $id, 'rank_math_description', $clean( get_post_meta( $id, '_vapestore_meta_description', true ) ) );
		}
	} while ( count( $ids ) === 100 );
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
	if ( is_wp_error( $terms ) ) {
		WP_CLI::error( $terms->get_error_message() );
	}
	foreach ( $terms as $term ) {
		$name = $clean( $term->name );
		$suffix = false !== stripos( $name, 'Australia' ) ? 'Shop Online' : 'Australia — Shop Online';
		$description = trim( $term->description );
		if ( '' === $description ) {
			$description = 'Shop ' . $name . ' products online in Australia at Vape Store Australia. Compare flavours, packs and prices with free shipping over $120.';
		}
		$save( 'term', $term->term_id, 'rank_math_title', $name . ' ' . $suffix . ' | VapeStore AU' );
		$save( 'term', $term->term_id, 'rank_math_description', $trim( $description ) );
	}
	WP_CLI::log( wp_json_encode( $counts ) );
	if ( $counts['failed'] ) {
		WP_CLI::error( 'Some fields failed. Fix the reported errors and rerun; completed fields will be preserved.' );
	}
	WP_CLI::success( $apply ? 'Migration complete. Rerunning preserves populated fields.' : 'Dry run complete. No database changes made. Back up the database before running with apply.' );
} )( $args ?? array() );
