<?php
/**
 * Title: Header content
 * Slug: vapestore-au/header-content
 * Inserter: no
 */
?>
<!-- wp:group {"align":"wide","className":"site-header-inner","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide site-header-inner">
<!-- wp:html -->
<a class="site-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Vape Store Australia home"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo.png' ) ); ?>" width="80" height="48" alt="Vape Store Australia" fetchpriority="high"></a>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"mobile","icon":"menu","ariaLabel":"Primary navigation","className":"site-primary-nav","layout":{"type":"flex","justifyContent":"left"}} -->
<!-- wp:navigation-link {"label":"Search","url":"/?s=&post_type=product","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"About Us","url":"/about-us/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"All Products","url":"/shop/","kind":"custom","className":"mobile-category"} /-->
<!-- wp:navigation-submenu {"label":"Alibarbar","url":"/product-category/alibarbar-vapes/","kind":"custom","className":"mobile-category"} -->
<!-- wp:navigation-link {"label":"Alibarbar Ingot","url":"/product-category/alibarbar-ingot-9k-vapes-australia/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- wp:navigation-submenu {"label":"Bongs","url":"/product-category/bongs-australia/","kind":"custom","className":"mobile-category"} -->
<!-- wp:navigation-link {"label":"Bong Set","url":"/product-category/bong-set-bongs/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Designer Bong","url":"/product-category/designer-bong-bongs/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- wp:navigation-link {"label":"Cigarette","url":"/product-category/tobacco-cigarettes-australia/","kind":"custom","className":"mobile-category"} /-->
<!-- wp:navigation-submenu {"label":"Ehuka Shisha","url":"/product-category/ehuka-shisha-australia/","kind":"custom","className":"mobile-category"} -->
<!-- wp:navigation-link {"label":"Ehuka Vape Oil","url":"/product-category/ehuka-vape-oil/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Ehuka X1","url":"/product-category/ehuka-x1-shisha/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- wp:navigation-submenu {"label":"IGET","url":"/product-category/iget-vapes/","kind":"custom","className":"mobile-category"} -->
<!-- wp:navigation-link {"label":"IGET One","url":"/product-category/iget-one-12k-vapes-australia/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- wp:navigation-link {"label":"OZZI Full Tank","url":"/product-category/ozzi-full-tank-vapes-australia/","kind":"custom","className":"mobile-category"} /-->
<!-- wp:navigation-submenu {"label":"Paper Filter Tobacco","url":"/product-category/paper-filters-tobacco-australia/","kind":"custom","className":"mobile-category"} -->
<!-- wp:navigation-link {"label":"Ranch Filters Australia","url":"/product-category/ranch-filters-australia/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"RAW","url":"/product-category/raw-rolling-paper/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Tally Ho","url":"/product-category/tally-ho-paper/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Ventti","url":"/product-category/ventti-paper/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- wp:navigation-submenu {"label":"Picco","url":"/product-category/picco-vapes/","kind":"custom","className":"mobile-category"} -->
<!-- wp:navigation-link {"label":"Picco Break","url":"/product-category/picco-break-30k-vapes-australia/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Picco Star","url":"/product-category/picco-star-40k-vapes-australia/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- wp:navigation-submenu {"label":"Punkapes","url":"/product-category/punkapes-vapes/","kind":"custom","className":"mobile-category"} -->
<!-- wp:navigation-link {"label":"Punkapes Ultra 6K","url":"/product-category/punkapes-ultra-6k-vapes-australia/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Punkapes Ultra Pro","url":"/product-category/punkapes-ultra-pro-12k-vapes-australia/","kind":"custom"} /-->
<!-- /wp:navigation-submenu -->
<!-- wp:navigation-link {"label":"Royal Honey, Sachets & Capsules Australia","url":"/product-category/royal-honey/","kind":"custom","className":"mobile-category"} /-->
<!-- /wp:navigation -->
<!-- wp:html -->
<form role="search" method="get" class="site-desktop-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="site-desktop-search-input"><?php esc_html_e( 'Search products', 'vapestore-au' ); ?></label>
	<input id="site-desktop-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search...', 'vapestore-au' ); ?>">
	<input type="hidden" name="post_type" value="product">
	<button type="button" class="site-desktop-search-clear" aria-label="<?php esc_attr_e( 'Clear search', 'vapestore-au' ); ?>" hidden>
		<svg width="16" height="16" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M15.656 4.343 4.343 15.657M4.343 4.343l11.313 11.314" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
	</button>
	<button type="submit" aria-label="<?php esc_attr_e( 'Search', 'vapestore-au' ); ?>">
		<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M19.0144 17.9256L13.759 12.6703C14.777 11.4129 15.3899 9.81507 15.3899 8.07486C15.3899 4.04156 12.1081 0.759766 8.07483 0.759766C4.04152 0.759766 0.759766 4.04152 0.759766 8.07483C0.759766 12.1081 4.04156 15.3899 8.07486 15.3899C9.81507 15.3899 11.4129 14.777 12.6703 13.759L17.9256 19.0144C18.0757 19.1645 18.2728 19.24 18.47 19.24C18.6671 19.24 18.8642 19.1645 19.0144 19.0144C19.3155 18.7133 19.3155 18.2266 19.0144 17.9256ZM8.07486 13.8499C4.89009 13.8499 2.2998 11.2596 2.2998 8.07483C2.2998 4.89006 4.89009 2.29976 8.07486 2.29976C11.2596 2.29976 13.8499 4.89006 13.8499 8.07483C13.8499 11.2596 11.2596 13.8499 8.07486 13.8499Z" fill="currentColor"></path></svg>
	</button>
</form>
<!-- /wp:html -->
<!-- wp:search {"label":"Search products","showLabel":false,"placeholder":"Search products","buttonText":"Search","buttonPosition":"button-only","buttonUseIcon":true,"query":{"post_type":"product"},"className":"site-header-search"} /-->
<!-- wp:group {"className":"site-cart-group","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group site-cart-group"><!-- wp:woocommerce/mini-cart {"miniCartIcon":"bag-alt","productCountColor":{"color":"#0757f3"},"iconColor":{"color":"#000000"},"hasHiddenPrice":true,"productCountVisibility":"always","cartAndCheckoutRenderStyle":"link","className":"site-cart"} /--><!-- wp:html -->
<button type="button" class="site-cart-label" aria-label="<?php esc_attr_e( 'Open shopping cart', 'vapestore-au' ); ?>">Cart</button>
<!-- /wp:html --></div>
<!-- /wp:group -->
<!-- wp:html -->
<a class="site-account" aria-label="Sign in" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="9" r="3"/><path d="M5 19c1-6 13-6 14 0"/></svg><span>Sign in</span></a>
<!-- /wp:html -->
</div>
<!-- /wp:group -->