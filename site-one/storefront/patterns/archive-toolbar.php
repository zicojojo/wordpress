<?php
/**
 * Title: Archive & search toolbar with filters drawer
 * Slug: vapestore-au/archive-toolbar
 * Inserter: no
 */

$in_stock_only = isset( $_GET['in_stock'] ) && '1' === sanitize_text_field( wp_unslash( $_GET['in_stock'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$categories    = taxonomy_exists( 'product_cat' ) ? get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
		'orderby'    => 'name',
	)
) : array();
?>
<!-- wp:group {"align":"wide","className":"site-archive-controls","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide site-archive-controls">
	<!-- wp:group {"className":"site-archive-controls-left","layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group site-archive-controls-left">
		<!-- wp:html -->
		<button type="button" class="site-filters-btn" aria-expanded="false" aria-controls="vapestore-filters-drawer">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><line x1="4" y1="6" x2="20" y2="6"/><line x1="7" y1="12" x2="17" y2="12"/><line x1="10" y1="18" x2="14" y2="18"/></svg>
			<span><?php esc_html_e( 'Filters', 'vapestore-au' ); ?></span>
		</button>
		<!-- /wp:html -->
		<!-- wp:woocommerce/product-results-count /-->
	</div>
	<!-- /wp:group -->
	<!-- wp:group {"className":"site-archive-controls-right","layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group site-archive-controls-right">
		<!-- wp:html -->
		<div class="site-view-toggle" role="group" aria-label="<?php esc_attr_e( 'Product layout', 'vapestore-au' ); ?>">
			<button type="button" class="site-view-btn is-active" data-view="grid" aria-label="<?php esc_attr_e( 'Grid view', 'vapestore-au' ); ?>" aria-pressed="true">
				<svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="6" height="6" rx="1"/><rect x="11" y="3" width="6" height="6" rx="1"/><rect x="3" y="11" width="6" height="6" rx="1"/><rect x="11" y="11" width="6" height="6" rx="1"/></svg>
			</button>
			<button type="button" class="site-view-btn" data-view="list" aria-label="<?php esc_attr_e( 'List view', 'vapestore-au' ); ?>" aria-pressed="false">
				<svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><line x1="3" y1="5" x2="17" y2="5"/><line x1="3" y1="10" x2="17" y2="10"/><line x1="3" y1="15" x2="17" y2="15"/></svg>
			</button>
		</div>
		<span class="site-sort-prefix"><?php esc_html_e( 'Sort by:', 'vapestore-au' ); ?></span>
		<!-- /wp:html -->
		<!-- wp:woocommerce/catalog-sorting /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:html -->
<div id="vapestore-filters-drawer" class="site-filters-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Product filters', 'vapestore-au' ); ?>" hidden>
	<div class="site-filters-scrim" data-filters-close></div>
	<div class="site-filters-panel">
		<div class="site-filters-head">
			<h2><?php esc_html_e( 'Filters', 'vapestore-au' ); ?></h2>
			<button type="button" class="site-filters-close" data-filters-close aria-label="<?php esc_attr_e( 'Close filters', 'vapestore-au' ); ?>">&times;</button>
		</div>
		<div class="site-filters-body">
			<div class="site-filters-section">
				<h3><?php esc_html_e( 'Availability', 'vapestore-au' ); ?></h3>
				<div class="site-filters-chips">
					<a class="site-filter-chip<?php echo ! $in_stock_only ? ' is-active' : ''; ?>" href="<?php echo esc_url( remove_query_arg( 'in_stock' ) ); ?>"><?php esc_html_e( 'All items', 'vapestore-au' ); ?></a>
					<a class="site-filter-chip<?php echo $in_stock_only ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'in_stock', '1' ) ); ?>"><?php esc_html_e( 'In stock only', 'vapestore-au' ); ?></a>
				</div>
			</div>
			<?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
			<div class="site-filters-section">
				<h3><?php esc_html_e( 'Collections', 'vapestore-au' ); ?></h3>
				<ul class="site-filters-list">
					<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'All Products', 'vapestore-au' ); ?></a></li>
					<?php foreach ( $categories as $cat ) : ?>
					<li><a href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><span><?php echo esc_html( $cat->name ); ?></span><span class="site-filter-count"><?php echo esc_html( (string) $cat->count ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>
<!-- /wp:html -->
