<?php
/**
 * Title: Store homepage lower sections
 * Slug: vapestore-au/home-sections
 * Inserter: no
 */
?>
<!-- wp:html -->
<div class="site-home-container">
 <section class="site-home-section site-reviews-section" aria-label="Customer reviews">
  <div class="site-section-head">
   <div class="site-section-head-copy">
    <p class="site-section-eyebrow">Reviews</p>
    <h2 class="site-section-title">Customers rate us 5 stars</h2>
   </div>
   <p class="site-reviews-summary">5.0 &middot; 5 reviews</p>
  </div>
  <div class="site-reviews-grid">
<?php
$reviews = array(
 array( 'ML', '#ddd6fe', 'Miss L B', 'Great quality products, well packaged and speedy delivery!', 'Switched to Vapestore a few months ago. Great range of products, good prices and fast delivery. I had encountered issues from a different supplier receiving liquids with broken seals. Every item I have purchased from Vapestore has been well packaged, seals intact and brilliant quality. Would absolutely recommend!', 'Verified · 11 November 2026' ),
 array( 'VI', '#e9d5ff', 'Vic', 'One of the best', "Easy and fast checkout, quick reliable delivery. Has the most competitive prices on the net and has a great variation of products to suit everyone’s needs. Highly recommend vapers to check it out and judge for themselves.", 'Verified · 15 November 2026' ),
 array( 'OS', '#fed7aa', 'Owen Scoffield', 'Easy order no fuss', "Easy order no fuss. Flavour isn’t as intense as I’m looking for but by no means unpleasant it’s a personal choice. I’ll be ordering again until I find a stronger vanilla flavoured liquid. Give it a shot, you might enjoy it.", 'Verified · 14 November 2026' ),
 array( 'PW', '#bbf7d0', 'Patrick williams', 'What make a great company', 'What make a great company? Well some look good and some sound wonderful. You can only really tell how good they are when something goes wrong. Vapestore have been exceptional in the way they dealt with a faulty goods. Efficient, friendly and understood the issue quickly. Excellent company - no need to go anywhere else.', '10 November 2026' ),
 array( 'D.', '#fef08a', 'D.Howes', '5* Company & Customer Support', "Have used Vapestore for a good couple of years and have always been surprised by how quickly their delivery’s are.\n\nToday I encountered a fault with a vape I purchased within the last 30 days, so I contacted their customer support and spoke with Paul Tweed who resolved the issued by arranging a replacement on next day delivery.\n\nI can’t fault the company or support whatsoever and will continue to recommend them to friends and family who also vape.", '' ),
);
foreach ( $reviews as $rev ) : ?>
   <article class="site-review-card">
    <div class="site-review-author">
     <span class="site-review-avatar" style="background-color:<?php echo esc_attr( $rev[1] ); ?>"><?php echo esc_html( $rev[0] ); ?></span>
     <div>
      <span class="site-review-name"><?php echo esc_html( $rev[2] ); ?></span>
      <span class="site-review-stars" aria-label="5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
     </div>
    </div>
    <h3 class="site-review-heading"><?php echo esc_html( $rev[3] ); ?></h3>
    <p class="site-review-body"><?php echo nl2br( esc_html( $rev[4] ) ); ?></p>
    <?php if ( '' !== $rev[5] ) : ?>
    <p class="site-review-date"><?php echo esc_html( $rev[5] ); ?></p>
    <?php endif; ?>
   </article>
<?php endforeach; ?>
  </div>
 </section>

 <section class="site-home-section site-guides-section" aria-labelledby="home-guides-title">
  <div class="site-section-head">
   <div class="site-section-head-copy">
    <p class="site-section-eyebrow">Guides</p>
    <h2 id="home-guides-title" class="site-section-title">Compare before you buy</h2>
   </div>
   <a class="site-section-link" href="<?php echo esc_url( home_url( '/blogs/' ) ); ?>">All guides</a>
  </div>
  <?php
  $guide_posts = get_posts(
   array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 4,
    'orderby'        => 'date',
    'order'          => 'DESC',
   )
  );
  if ( ! empty( $guide_posts ) ) :
   $featured = $guide_posts[0];
   $others   = array_slice( $guide_posts, 1 );
   ?>
  <div class="site-guides-grid">
   <article class="site-guide-featured">
    <p class="site-guide-date"><?php echo esc_html( get_the_date( 'j M Y', $featured ) ); ?></p>
    <h3><a href="<?php echo esc_url( get_permalink( $featured ) ); ?>"><?php echo esc_html( get_the_title( $featured ) ); ?></a></h3>
    <p class="site-guide-excerpt"><?php echo esc_html( get_the_excerpt( $featured ) ); ?></p>
    <a class="site-guide-btn" href="<?php echo esc_url( get_permalink( $featured ) ); ?>">Read guide</a>
   </article>
   <div class="site-guides-list">
    <?php foreach ( $others as $gpost ) : ?>
    <article class="site-guide-item">
     <p class="site-guide-date"><?php echo esc_html( get_the_date( 'j M Y', $gpost ) ); ?></p>
     <h3><a href="<?php echo esc_url( get_permalink( $gpost ) ); ?>"><?php echo esc_html( get_the_title( $gpost ) ); ?></a></h3>
    </article>
    <?php endforeach; ?>
   </div>
  </div>
  <?php endif; ?>
 </section>

 <section class="site-home-section site-faq-section" aria-labelledby="home-faq-title">
  <div class="site-faq-intro">
   <p class="site-section-eyebrow">The shop</p>
   <h2 id="home-faq-title" class="site-section-title">One catalogue, live prices</h2>
   <p class="site-faq-lead">Vape Store Australia brings together vape collections, flavour-led model pages, rolling papers, filters, bongs, shisha, dry herb vaporisers and shop accessories in one catalogue.</p>
  </div>
  <div class="site-faq-list">
   <details class="site-faq-item">
    <summary>Which ranges can I shop?<span class="site-faq-icon site-faq-plus" aria-hidden="true">+</span><span class="site-faq-icon site-faq-minus" aria-hidden="true">&ndash;</span></summary>
    <p>IGET, Alibarbar, Picco, Punkapes and OZZI are the main disposable ranges. Cigarettes, papers and other shop categories are listed separately.</p>
   </details>
   <details class="site-faq-item">
    <summary>How much is shipping?<span class="site-faq-icon site-faq-plus" aria-hidden="true">+</span><span class="site-faq-icon site-faq-minus" aria-hidden="true">&ndash;</span></summary>
    <p>Free shipping applies on orders over $120. Orders ship with AusPost.</p>
   </details>
   <details class="site-faq-item">
    <summary>How do I compare flavours?<span class="site-faq-icon site-faq-plus" aria-hidden="true">+</span><span class="site-faq-icon site-faq-minus" aria-hidden="true">&ndash;</span></summary>
    <p>Open the brand range first, then the model, then a flavour. The guides name the collection to start with for IGET One, Alibarbar Ingot, Picco and Punkapes.</p>
   </details>
   <details class="site-faq-item">
    <summary>How do I contact the shop?<span class="site-faq-icon site-faq-plus" aria-hidden="true">+</span><span class="site-faq-icon site-faq-minus" aria-hidden="true">&ndash;</span></summary>
    <p>Call +61 468 120 335. Support is available 24/7.</p>
   </details>
  </div>
 </section>

 <section class="site-order-cta" aria-labelledby="home-cta-title">
  <div>
   <h2 id="home-cta-title">Order today</h2>
   <p>Free shipping on orders over $120, sent with AusPost. Call +61 468 120 335 any time.</p>
  </div>
  <a class="site-order-cta-btn" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">Browse all products</a>
 </section>
</div>
<!-- /wp:html -->