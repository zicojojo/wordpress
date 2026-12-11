<?php
/**
 * Title: Footer content
 * Slug: vapestore-au/footer-content
 * Inserter: no
 */
?>
<!-- wp:html -->
<div class="site-footer-frame">
	<span class="site-footer-line site-footer-line-top" aria-hidden="true"></span>
	<div class="site-footer-inner">
		<div class="site-footer-left">
			<section class="site-footer-newsletter" aria-labelledby="footer-newsletter-heading">
				<h2 id="footer-newsletter-heading" class="site-footer-heading">NEWSLETTER</h2>
				<p class="site-footer-muted site-footer-desc">Subscribe for store updates and discounts.</p>
				<form class="site-newsletter-form" novalidate>
					<label class="screen-reader-text" for="footer-newsletter-email">Email address</label>
					<input id="footer-newsletter-email" class="site-newsletter-input" type="email" placeholder="Enter your e-mail" required>
					<button class="site-newsletter-submit" type="submit" aria-label="Subscribe">
						<svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" height="1em" width="1em" xmlns="http://www.w3.org/2000/svg"><line x1="7" y1="17" x2="17" y2="7"></line><polyline points="7 7 17 7 17 17"></polyline></svg>
					</button>
				</form>
				<p class="site-newsletter-feedback" hidden></p>
				<p class="site-footer-terms site-footer-muted">By clicking subscribe, you agree to the <a class="site-footer-underline" href="<?php echo esc_url( home_url( '/terms/' ) ); ?>">Terms of Service</a> and <a class="site-footer-underline" href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">Privacy Policy</a>.</p>
			</section>
		</div>
		<div class="site-footer-vline" aria-hidden="true"></div>
		<div class="site-footer-right">
			<div class="site-footer-widget">
				<h2 class="site-footer-heading">Location:</h2>
				<ul class="site-footer-menu-list">
					<li><a href="https://maps.app.goo.gl/SiYm9Lg52bnHRCvW9" target="_blank" rel="noopener noreferrer">Sydney Warehouse</a></li>
					<li><a href="https://maps.app.goo.gl/WAdsTWDbrFfvNZw46" target="_blank" rel="noopener noreferrer">Melbourne Warehouse</a></li>
					<li><a href="https://maps.app.goo.gl/4BT5X1SQ65RVaUXS6" target="_blank" rel="noopener noreferrer">Brisbane Warehouse</a></li>
				</ul>
			</div>
			<div class="site-footer-widget">
				<h2 class="site-footer-heading">Links</h2>
				<ul class="site-footer-menu-list">
					<li><a href="tel:+61468120335">Call us</a></li>
					<li><a href="<?php echo esc_url( home_url( '/wp-sitemap.xml' ) ); ?>">Sitemap</a></li>
					<li><a href="<?php echo esc_url( home_url( '/return-refund-policy/' ) ); ?>">Return Policy</a></li>
				</ul>
			</div>
			<section class="site-footer-widget site-footer-support" aria-label="Customer support">
				<h2 class="site-footer-heading">OUR STORE</h2>
				<p class="site-footer-muted site-footer-support-label">24/7 Support Center:</p>
				<a class="site-footer-phone" href="tel:+61468120335">+61 468 120 335</a>
			</section>
			<section class="site-footer-store" aria-label="About Vape Store Australia">
				<div class="site-footer-rich">
					<p>VapeStore AU brings together vape collections, flavour-led model pages, rolling papers, filters, bongs, shisha, dry herb vaporisers and store accessories in one broad catalog.</p>
					<p>Browse <a href="<?php echo esc_url( home_url( '/product-category/iget-one-12k-vapes-australia/' ) ); ?>">IGET One vapes</a>, <a href="<?php echo esc_url( home_url( '/product-category/alibarbar-ingot-9k-vapes-australia/' ) ); ?>">Alibarbar Ingot vapes</a>, <a href="<?php echo esc_url( home_url( '/product-category/bongs-australia/' ) ); ?>">bongs</a>, or visit <a href="https://justvapeaustralia.com" target="_blank" rel="noopener noreferrer">JustVape Australia</a> for a vape-focused brand catalog.</p>
				</div>
				<ul class="site-socials">
					<li><a target="_blank" rel="noreferrer" aria-label="Instagram" class="site-social-link" href="https://www.instagram.com/vapestoreau.com3/"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512" aria-hidden="true" height="20" width="20" xmlns="http://www.w3.org/2000/svg"><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"></path></svg></a></li>
					<li><a target="_blank" rel="noreferrer" aria-label="Facebook" class="site-social-link" href="https://www.facebook.com/profile.php?id=61582261294404"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 320 512" aria-hidden="true" height="20" width="20" xmlns="http://www.w3.org/2000/svg"><path d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z"></path></svg></a></li>
					<li><a target="_blank" rel="noreferrer" aria-label="TikTok" class="site-social-link" href="https://www.tiktok.com/@vapestore_au.com"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 448 512" aria-hidden="true" height="20" width="20" xmlns="http://www.w3.org/2000/svg"><path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"></path></svg></a></li>
					<li><a target="_blank" rel="noreferrer" aria-label="Pinterest" class="site-social-link" href="https://au.pinterest.com/vapestore_au/"><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 384 512" aria-hidden="true" height="20" width="20" xmlns="http://www.w3.org/2000/svg"><path d="M204 6.5C101.4 6.5 0 74.9 0 185.6 0 256 39.6 296 63.6 296c9.9 0 15.6-27.6 15.6-35.4 0-9.3-23.7-29.1-23.7-67.8 0-80.4 61.2-137.4 140.4-137.4 68.1 0 118.5 38.7 118.5 109.8 0 53.1-21.3 152.7-90.3 152.7-24.9 0-46.2-18-46.2-43.8 0-37.8 26.4-74.4 26.4-113.4 0-66.2-93.9-54.2-93.9 25.8 0 16.8 2.1 35.4 9.6 50.7-13.8 59.4-42 147.9-42 209.1 0 18.9 2.7 37.5 4.5 56.4 3.4 3.8 1.7 3.4 6.9 1.5 50.4-69 48.6-82.5 71.4-172.8 12.3 23.4 44.1 36 69.3 36 106.2 0 153.9-103.5 153.9-196.8C384 71.3 298.2 6.5 204 6.5z"></path></svg></a></li>
				</ul>
			</section>
		</div>
	</div>
	<div class="site-footer-bottom-wrap">
		<span class="site-footer-line site-footer-line-top" aria-hidden="true"></span>
		<div class="site-footer-bottom">
			<p class="site-footer-copyright">&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Vape Store Australia</p>
			<ul class="site-payments" aria-label="Payment methods">
				<?php foreach ( array( 'visa' => 'Visa', 'master-card' => 'Mastercard', 'amex' => 'American Express', 'water' => 'Water', 'discover' => 'Discover' ) as $file => $label ) : ?>
				<li><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/payment/' . $file . '.svg' ) ); ?>" alt="<?php echo esc_attr( $label ); ?>" width="38" height="24"></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</div>
<!-- /wp:html -->