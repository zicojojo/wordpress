=== site-six ===
Contributors: site-six
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

== Description ==
A WooCommerce-compatible block theme for site-six.

== Copyright ==
Copyright (C) 2026 site-six contributors.
Theme code is licensed under the GNU General Public License, version 2 or later.
Product data and source-site media are not included in this code licence.

== Installation ==
Activate the theme in Appearance, then configure navigation in the Site Editor.
WooCommerce provides product, cart, checkout and account functionality.

== Local import ==
The WP-CLI command is explicit and never runs on frontend requests:
wp site-six import-products --file=/site-data/products.csv --media-dir=/site-media --dry-run
Remove --dry-run only after validation. Source CSV and media are read-only.
Category terms are created from source collections with the source breadcrumb label.
Imported listing thumbnails are generated; galleries retain full original images.

== Changelog ==
= 0.1.0 =
Initial block-theme implementation.

== Assets ==
Logo artwork is a local placeholder rendering of the site name. Product imagery
originates from the configured source site and is imported from the media directory.
