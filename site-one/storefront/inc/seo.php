<?php
/**
 * SEO metadata, Open Graph, Twitter Cards, canonical links, robots hygiene, and JSON-LD schema.
 *
 * @package vapestore-au
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Tailor WordPress core canonical URL for singular pages and suppress it on non-indexable pages. */
function vapestore_au_filter_singular_canonical( $canonical_url ) {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		return false;
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() ) {
		return false;
	}
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		return false;
	}
	return $canonical_url;
}
add_filter( 'get_canonical_url', 'vapestore_au_filter_singular_canonical' );

/** Normalize text for titles, meta descriptions, and schema. */
function vapestore_au_seo_clean_text( string $text ): string {
	$decoded = html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$decoded = preg_replace( '/\s+/u', ' ', $decoded ) ?? $decoded;
	return trim( $decoded );
}

/** Trim description text cleanly on a word boundary. */
function vapestore_au_seo_trim_words( string $text, int $max_chars = 158 ): string {
	$clean = vapestore_au_seo_clean_text( $text );
	if ( function_exists( 'mb_strlen' ) ? mb_strlen( $clean, 'UTF-8' ) <= $max_chars : strlen( $clean ) <= $max_chars ) {
		return $clean;
	}
	$slice = function_exists( 'mb_substr' ) ? mb_substr( $clean, 0, $max_chars - 1, 'UTF-8' ) : substr( $clean, 0, $max_chars - 1 );
	$slice = preg_replace( '/\s+\S*$/u', '', $slice ) ?? $slice;
	return rtrim( $slice, " \t\n\r.,;:-" ) . '…';
}

/** Clean up product display name by removing repetitive catalog suffixes for SEO output. */
function vapestore_au_seo_product_name( string $title ): string {
	$clean = vapestore_au_seo_clean_text( $title );
	$clean = preg_replace( '/\s*[–—-]\s*VapeStore\s+AU(\s+Catalog)?$/iu', '', $clean ) ?? $clean;
	return trim( $clean );
}

/** Resolve current request SEO context (title, description, canonical, image, type, noindex). */
function vapestore_au_seo_context(): array {
	static $cached = null;
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$brand      = 'Vape Store Australia';
	$short_brand = 'VapeStore AU';
	$default_img = get_theme_file_uri( 'assets/images/hero/iget-one.jpg' );
	$site_icon   = get_site_icon_url( 512 );
	if ( ! $default_img ) {
		$default_img = $site_icon ?: get_theme_file_uri( 'assets/images/logo.png' );
	}

	$ctx = array(
		'title'       => $brand . ' | Vapes, Cigarettes & Accessories',
		'description' => 'Shop Vape Store Australia for IGET One, Alibarbar Ingot, Picco, Punkapes and OZZI vapes, cigarette cartons, bongs, rolling papers and filters. Free shipping $120+.',
		'canonical'   => home_url( '/' ),
		'og_type'     => 'website',
		'image'       => $default_img,
		'noindex'     => false,
		'prev'        => '',
		'next'        => '',
	);

	if ( is_404() ) {
		$ctx['title']     = 'Page Not Found | ' . $short_brand;
		$ctx['noindex']   = true;
		$ctx['canonical'] = '';
	} elseif ( is_search() ) {
		$q = vapestore_au_seo_clean_text( get_search_query( false ) );
		$ctx['title']       = ( '' !== $q ? 'Search: ' . $q : 'Search Products' ) . ' | ' . $short_brand;
		$ctx['description'] = 'Search vapes, cigarette cartons, bongs, rolling papers and accessories at ' . $brand . '.';
		$ctx['noindex']     = true;
		$ctx['canonical']   = '';
	} elseif ( function_exists( 'is_cart' ) && is_cart() ) {
		$ctx['title']       = 'Shopping Cart | ' . $short_brand;
		$ctx['description'] = '';
		$ctx['noindex']     = true;
		$ctx['canonical']   = wc_get_cart_url();
	} elseif ( function_exists( 'is_checkout' ) && is_checkout() ) {
		$ctx['title']       = 'Checkout | ' . $short_brand;
		$ctx['description'] = '';
		$ctx['noindex']     = true;
		$ctx['canonical']   = wc_get_checkout_url();
	} elseif ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$ctx['title']       = 'My Account | ' . $short_brand;
		$ctx['description'] = '';
		$ctx['noindex']     = true;
		$ctx['canonical']   = wc_get_page_permalink( 'myaccount' );
	} elseif ( is_front_page() ) {
		// Default context values already tailored for homepage.
		$ctx['canonical'] = home_url( '/' );
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$paged              = max( 1, (int) get_query_var( 'paged' ) );
		$base_url           = get_permalink( wc_get_page_id( 'shop' ) );
		$ctx['title']       = 'All Products — Vapes, Cigarettes & Accessories | ' . $short_brand . ( $paged > 1 ? ' (Page ' . $paged . ')' : '' );
		$ctx['description'] = 'Browse 158 vapes, cigarette cartons, glass bongs, shisha, rolling papers and filters at ' . $brand . ' with live AUD pricing and fast delivery.';
		$ctx['canonical'] = $paged > 1 ? get_pagenum_link( $paged ) : $base_url;
	} elseif ( is_tax( 'product_cat' ) ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$paged    = max( 1, (int) get_query_var( 'paged' ) );
			$cat_name = vapestore_au_seo_clean_text( $term->name );
			$suffix   = false !== stripos( $cat_name, 'Australia' ) ? 'Shop Online' : 'Australia — Shop Online';
			$ctx['title'] = $cat_name . ' ' . $suffix . ' | ' . $short_brand . ( $paged > 1 ? ' (Page ' . $paged . ')' : '' );
			$raw_desc = trim( (string) $term->description );
			$ctx['description'] = '' !== $raw_desc
				? vapestore_au_seo_trim_words( $raw_desc, 158 )
				: vapestore_au_seo_trim_words( 'Shop ' . $cat_name . ' products online in Australia at ' . $brand . '. Compare flavours, packs and prices with free shipping over $120.', 158 );
			$term_link = get_term_link( $term );
			if ( ! is_wp_error( $term_link ) ) {
				$ctx['canonical'] = $paged > 1 ? get_pagenum_link( $paged ) : $term_link;
			}
			$ctx['image'] = $default_img;
		}
	} elseif ( function_exists( 'is_product' ) && is_product() ) {
		global $post;
		$product = $post ? wc_get_product( $post->ID ) : null;
		if ( $product instanceof WC_Product ) {
			$raw_seo_title = (string) get_post_meta( $product->get_id(), '_vapestore_seo_title', true );
			$prod_name     = vapestore_au_seo_product_name( '' !== $raw_seo_title ? $raw_seo_title : $product->get_name() );
			$ctx['title']  = $prod_name . ' | ' . $short_brand;

			$raw_meta_desc = (string) get_post_meta( $product->get_id(), '_vapestore_meta_description', true );
			if ( '' === trim( $raw_meta_desc ) ) {
				$raw_meta_desc = $product->get_short_description() ?: $product->get_description();
			}
			$raw_meta_desc = preg_replace( '/^(Flavour\s+Overview|Overview)\s+/iu', '', trim( $raw_meta_desc ) ) ?? $raw_meta_desc;
			$price_num     = $product->get_price();
			$price_str = '' !== $price_num ? 'A$' . number_format( (float) $price_num, 2 ) : '';
			$fallback  = $prod_name . ( $price_str ? ' (' . $price_str . ')' : '' ) . ' in stock at ' . $brand . '. Fast Australian dispatch, free shipping on orders over $120.';
			$ctx['description'] = '' !== trim( $raw_meta_desc )
				? vapestore_au_seo_trim_words( $raw_meta_desc, 158 )
				: vapestore_au_seo_trim_words( $fallback, 158 );

			$ctx['canonical'] = get_permalink( $product->get_id() );
			$ctx['og_type']   = 'product';
			$img_id           = $product->get_image_id();
			if ( $img_id ) {
				$img_url = wp_get_attachment_image_url( $img_id, 'large' );
				if ( $img_url ) {
					$ctx['image'] = $img_url;
				}
			}
		}
	} elseif ( is_home() ) {
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		$posts_page_id = (int) get_option( 'page_for_posts' );
		$ctx['title'] = 'Vape & Tobacco Guides Australia | ' . $short_brand . ( $paged > 1 ? ' (Page ' . $paged . ')' : '' );
		$ctx['description'] = 'Compare IGET, Alibarbar, Picco and Punkapes vapes, Australian tobacco age rules, carton pricing and device care in our VapeStore AU editorial guides.';
		$ctx['canonical']   = $posts_page_id ? ( $paged > 1 ? get_pagenum_link( $paged ) : get_permalink( $posts_page_id ) ) : home_url( '/blogs/' );
	} elseif ( is_singular( 'post' ) ) {
		global $post;
		if ( $post instanceof WP_Post ) {
			$ctx['title']       = vapestore_au_seo_clean_text( get_the_title( $post ) ) . ' | ' . $short_brand;
			$raw_desc           = $post->post_excerpt ?: $post->post_content;
			$ctx['description'] = vapestore_au_seo_trim_words( $raw_desc, 158 );
			$ctx['canonical']   = get_permalink( $post );
			$ctx['og_type']     = 'article';
			$thumb_url          = get_the_post_thumbnail_url( $post, 'large' );
			if ( $thumb_url ) {
				$ctx['image'] = $thumb_url;
			}
		}
	} elseif ( is_page() ) {
		global $post;
		if ( $post instanceof WP_Post ) {
			$slug       = $post->post_name;
			$page_title = vapestore_au_seo_clean_text( get_the_title( $post ) );
			$ctx['title']     = $page_title . ' | ' . $brand;
			$ctx['canonical'] = get_permalink( $post );
			$page_descs       = array(
				'about-us'             => 'Learn about ' . $brand . ', stocking IGET One, Alibarbar Ingot, Picco, Punkapes, OZZI Full Tank vapes, cigarette cartons, bongs, rolling papers and filters.',
				'terms'                => 'Read ' . $brand . ' Terms and Conditions covering age verification, ordering, shipping and customer support (+61 468 120 335).',
				'privacy'              => 'Read the ' . $brand . ' Privacy Policy explaining how customer order details and personal information are handled and protected.',
				'return-refund-policy' => 'Review the ' . $brand . ' Return & Refund Policy under Australian Consumer Law for faulty, damaged or incorrect items.',
				'cookie-policy'        => 'Manage necessary cart and checkout cookies or optional analytics preferences at ' . $brand . '.',
			);
			$ctx['description'] = $page_descs[ $slug ] ?? vapestore_au_seo_trim_words( $post->post_content, 158 );
		}
	} elseif ( is_archive() ) {
		$paged = max( 1, (int) get_query_var( 'paged' ) );
		$ctx['title']       = vapestore_au_seo_clean_text( get_the_archive_title() ) . ' | ' . $short_brand;
		$ctx['description'] = vapestore_au_seo_trim_words( get_the_archive_description() ?: ( 'Browse articles and products at ' . $brand . '.' ), 158 );
		$ctx['canonical']   = get_pagenum_link( $paged );
	}

	// Pagination prev/next links for paginated archives.
	global $wp_query;
	if ( isset( $wp_query ) && $wp_query instanceof WP_Query && ! is_singular() && ! $ctx['noindex'] ) {
		$paged     = max( 1, (int) get_query_var( 'paged' ) );
		$max_pages = (int) $wp_query->max_num_pages;
		if ( $paged > 1 ) {
			$ctx['prev'] = get_pagenum_link( $paged - 1 );
		}
		if ( $max_pages > 1 && $paged < $max_pages ) {
			$ctx['next'] = get_pagenum_link( $paged + 1 );
		}
	}

	$cached = $ctx;
	return $cached;
}

/** Override document title tag cleanly for SERP optimization. */
function vapestore_au_seo_document_title( $title ) {
	$ctx = vapestore_au_seo_context();
	return ! empty( $ctx['title'] ) ? $ctx['title'] : $title;
}
add_filter( 'pre_get_document_title', 'vapestore_au_seo_document_title', 20 );

/** Output meta description, robots, canonical, prev/next, Open Graph, and Twitter Card tags. */
function vapestore_au_seo_head_tags() {
	$ctx = vapestore_au_seo_context();

	if ( $ctx['noindex'] ) {
		echo '<meta name="robots" content="noindex, follow" />' . "\n";
	} else {
		echo '<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />' . "\n";
	}

	if ( ! empty( $ctx['description'] ) ) {
		echo '<meta name="description" content="' . esc_attr( $ctx['description'] ) . '" />' . "\n";
	}

	if ( ! is_singular() && ! empty( $ctx['canonical'] ) ) {
		echo '<link rel="canonical" href="' . esc_url( $ctx['canonical'] ) . '" />' . "\n";
	}
	if ( ! empty( $ctx['prev'] ) ) {
		echo '<link rel="prev" href="' . esc_url( $ctx['prev'] ) . '" />' . "\n";
	}
	if ( ! empty( $ctx['next'] ) ) {
		echo '<link rel="next" href="' . esc_url( $ctx['next'] ) . '" />' . "\n";
	}

	if ( $ctx['noindex'] ) {
		return;
	}

	// Open Graph & Twitter Card tags.
	echo '<meta property="og:locale" content="en_AU" />' . "\n";
	echo '<meta property="og:site_name" content="Vape Store Australia" />' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $ctx['og_type'] ) . '" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $ctx['title'] ) . '" />' . "\n";
	if ( ! empty( $ctx['description'] ) ) {
		echo '<meta property="og:description" content="' . esc_attr( $ctx['description'] ) . '" />' . "\n";
	}
	if ( ! empty( $ctx['canonical'] ) ) {
		echo '<meta property="og:url" content="' . esc_url( $ctx['canonical'] ) . '" />' . "\n";
	}
	if ( ! empty( $ctx['image'] ) ) {
		echo '<meta property="og:image" content="' . esc_url( $ctx['image'] ) . '" />' . "\n";
	}

	if ( 'product' === $ctx['og_type'] && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( get_the_ID() );
		if ( $product instanceof WC_Product && '' !== $product->get_price() ) {
			echo '<meta property="product:price:amount" content="' . esc_attr( number_format( (float) $product->get_price(), 2, '.', '' ) ) . '" />' . "\n";
			echo '<meta property="product:price:currency" content="AUD" />' . "\n";
			echo '<meta property="product:availability" content="' . ( $product->is_in_stock() ? 'in stock' : 'out of stock' ) . '" />' . "\n";
		}
	} elseif ( 'article' === $ctx['og_type'] ) {
		echo '<meta property="article:published_time" content="' . esc_attr( get_the_date( DATE_W3C ) ) . '" />' . "\n";
		echo '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( DATE_W3C ) ) . '" />' . "\n";
	}

	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $ctx['title'] ) . '" />' . "\n";
	if ( ! empty( $ctx['description'] ) ) {
		echo '<meta name="twitter:description" content="' . esc_attr( $ctx['description'] ) . '" />' . "\n";
	}
	if ( ! empty( $ctx['image'] ) ) {
		echo '<meta name="twitter:image" content="' . esc_url( $ctx['image'] ) . '" />' . "\n";
	}
}
add_action( 'wp_head', 'vapestore_au_seo_head_tags', 1 );

/** Emit JSON-LD structured data for Store/Organization, WebSite, Product, Article, and CollectionPage. */
function vapestore_au_seo_schema_jsonld() {
	$ctx = vapestore_au_seo_context();
	if ( $ctx['noindex'] ) {
		return;
	}

	$home     = home_url( '/' );
	$logo_url = get_theme_file_uri( 'assets/images/logo.png' );
	$org_id   = $home . '#organization';
	$site_id  = $home . '#website';

	$graph = array();

	if ( is_front_page() ) {
		$graph[] = array(
			'@type'       => array( 'Organization', 'OnlineStore' ),
			'@id'         => $org_id,
			'name'        => 'Vape Store Australia',
			'alternateName' => 'VapeStore AU',
			'url'         => $home,
			'logo'        => array(
				'@type' => 'ImageObject',
				'url'   => $logo_url,
			),
			'telephone'   => '+61 468 120 335',
			'areaServed'  => array(
				'@type' => 'Country',
				'name'  => 'Australia',
			),
			'sameAs'      => array(
				'https://www.instagram.com/vapestoreau.com3/',
				'https://www.facebook.com/profile.php?id=61582261294404',
				'https://www.tiktok.com/@vapestore_au.com',
				'https://au.pinterest.com/vapestore_au/',
			),
		);
		$graph[] = array(
			'@type'           => 'WebSite',
			'@id'             => $site_id,
			'name'            => 'Vape Store Australia',
			'url'             => $home,
			'publisher'       => array( '@id' => $org_id ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => $home . '?s={search_term_string}&post_type=product',
				'query-input' => 'required name=search_term_string',
			),
		);
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_the_ID() );
		if ( $product instanceof WC_Product ) {
			$images = array();
			if ( $product->get_image_id() ) {
				$main_img = wp_get_attachment_image_url( $product->get_image_id(), 'large' );
				if ( $main_img ) {
					$images[] = $main_img;
				}
			}
			foreach ( $product->get_gallery_image_ids() as $gid ) {
				$gurl = wp_get_attachment_image_url( $gid, 'large' );
				if ( $gurl ) {
					$images[] = $gurl;
				}
			}

			$brand_name = vapestore_au_seo_clean_text( (string) $product->get_attribute( 'brand' ) );
			if ( '' === $brand_name ) {
				$terms = get_the_terms( $product->get_id(), 'product_cat' );
				if ( is_array( $terms ) && ! empty( $terms ) ) {
					$brand_name = vapestore_au_seo_clean_text( $terms[0]->name );
				} else {
					$brand_name = 'VapeStore AU';
				}
			}

			$price_raw = $product->get_price();
			$offer     = array(
				'@type'         => 'Offer',
				'url'           => get_permalink( $product->get_id() ),
				'priceCurrency' => 'AUD',
				'price'         => '' !== $price_raw ? number_format( (float) $price_raw, 2, '.', '' ) : '0.00',
				'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
				'itemCondition' => 'https://schema.org/NewCondition',
				'seller'        => array(
					'@type' => 'Organization',
					'name'  => 'Vape Store Australia',
					'url'   => $home,
				),
			);

			$schema_product = array(
				'@type'       => 'Product',
				'@id'         => get_permalink( $product->get_id() ) . '#product',
				'name'        => vapestore_au_seo_product_name( $product->get_name() ),
				'description' => $ctx['description'],
				'url'         => get_permalink( $product->get_id() ),
				'brand'       => array(
					'@type' => 'Brand',
					'name'  => $brand_name,
				),
				'offers'      => $offer,
			);
			if ( $product->get_sku() ) {
				$schema_product['sku'] = $product->get_sku();
			}
			if ( ! empty( $images ) ) {
				$schema_product['image'] = $images;
			}
			$graph[] = $schema_product;
		}
	} elseif ( is_singular( 'post' ) ) {
		global $post;
		if ( $post instanceof WP_Post ) {
			$graph[] = array(
				'@type'            => 'BlogPosting',
				'@id'              => get_permalink( $post ) . '#article',
				'headline'         => vapestore_au_seo_clean_text( get_the_title( $post ) ),
				'description'      => $ctx['description'],
				'datePublished'    => get_the_date( DATE_W3C, $post ),
				'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
				'mainEntityOfPage' => get_permalink( $post ),
				'image'            => $ctx['image'] ? array( $ctx['image'] ) : array(),
				'author'           => array(
					'@type' => 'Organization',
					'name'  => 'VapeStore AU Editorial',
					'url'   => $home,
				),
				'publisher'        => array(
					'@type' => 'Organization',
					'name'  => 'Vape Store Australia',
					'logo'  => array(
						'@type' => 'ImageObject',
						'url'   => $logo_url,
					),
				),
			);
		}
	} elseif ( is_tax( 'product_cat' ) || ( function_exists( 'is_shop' ) && is_shop() ) || is_home() ) {
		$graph[] = array(
			'@type'       => 'CollectionPage',
			'name'        => $ctx['title'],
			'description' => $ctx['description'],
			'url'         => $ctx['canonical'],
			'isPartOf'    => array( '@id' => $site_id ),
		);
	}

	if ( empty( $graph ) ) {
		return;
	}

	$payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'vapestore_au_seo_schema_jsonld', 5 );

/** Ensure WooCommerce BreadcrumbList JSON-LD names are cleanly entity-decoded. */
function vapestore_au_clean_wc_breadcrumb_jsonld( $markup ) {
	if ( ! empty( $markup['itemListElement'] ) && is_array( $markup['itemListElement'] ) ) {
		foreach ( $markup['itemListElement'] as $idx => $item ) {
			if ( isset( $item['item']['name'] ) ) {
				$markup['itemListElement'][ $idx ]['item']['name'] = vapestore_au_seo_clean_text( (string) $item['item']['name'] );
			}
		}
	}
	return $markup;
}
add_filter( 'woocommerce_structured_data_breadcrumblist', 'vapestore_au_clean_wc_breadcrumb_jsonld' );

/** Strengthen robots.txt rules for WooCommerce non-indexable endpoints. */
function vapestore_au_robots_txt( string $output ): string {
	$extra  = "\nDisallow: /cart/\n";
	$extra .= "Disallow: /checkout/\n";
	$extra .= "Disallow: /my-account/\n";
	$extra .= "Disallow: /*?s=\n";
	$extra .= "Disallow: /*?in_stock=\n";
	$extra .= "Disallow: /*?orderby=\n";
	if ( false === stripos( $output, 'Sitemap:' ) ) {
		$extra .= "\nSitemap: " . esc_url_raw( home_url( '/wp-sitemap.xml' ) ) . "\n";
	}
	return $output . $extra;
}
add_filter( 'robots_txt', 'vapestore_au_robots_txt', 20 );
