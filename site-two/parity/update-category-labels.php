<?php
$labels = json_decode( '[{"slug": "uncategorized", "name": "Uncategorized"}, {"slug": "alibarbar", "name": "ALIBARBAR"}, {"slug": "chacha", "name": "CHACHA"}, {"slug": "coils", "name": "Coils"}, {"slug": "geek-bar", "name": "GEEK BAR"}, {"slug": "iget", "name": "IGET"}, {"slug": "iget-b5000", "name": "iGET B5000"}, {"slug": "iget-bar", "name": "iGET BAR"}, {"slug": "iget-bar-plus", "name": "iGET BAR PLUS"}, {"slug": "iget-bar-plus-s3-pods", "name": "IGET BAR PLUS S3 PODS"}, {"slug": "iget-goat", "name": "iGET GOAT"}, {"slug": "iget-hot", "name": "IGET HOT"}, {"slug": "iget-king", "name": "iGET KING"}, {"slug": "iget-legend", "name": "iGET LEGEND"}, {"slug": "iget-max", "name": "iGET MAX"}, {"slug": "iget-moon", "name": "IGET MOON"}, {"slug": "iget-xxl", "name": "iGET XXL"}, {"slug": "ingot", "name": "INGOT"}, {"slug": "ingot-9000", "name": "INGOT 9000"}, {"slug": "mods", "name": "Mods"}, {"slug": "mr-elf-12mg", "name": "MR ELF 12MG"}, {"slug": "pandora", "name": "PANDORA"}, {"slug": "pods", "name": "Pods"}, {"slug": "pulse-9000", "name": "PULSE 9000"}, {"slug": "snus-pouch", "name": "SNUS Pouch"}, {"slug": "swags", "name": "Swags"}, {"slug": "tanks", "name": "Tanks"}, {"slug": "waka", "name": "WAKA"}, {"slug": "waka-smash", "name": "WAKA Smash"}, {"slug": "wave", "name": "WAVE"}, {"slug": "yoone", "name": "YOONE"}]', true );
$updated = 0;
foreach ( $labels as $label ) {
 $term = get_term_by( 'slug', $label['slug'], 'product_cat' );
 if ( $term && $term->name !== $label['name'] ) {
  $result = wp_update_term( $term->term_id, 'product_cat', array( 'name' => $label['name'] ) );
  if ( is_wp_error( $result ) ) { WP_CLI::error( $result->get_error_message() ); }
  $updated++;
 }
}
WP_CLI::success( 'Updated ' . $updated . ' source category labels; product assignments unchanged.' );
