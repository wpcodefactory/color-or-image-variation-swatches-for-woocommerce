=== Variation Swatches for WooCommerce: Color, Image & Label Swatches ===
Contributors: wpcodefactory, omardabbas, karzin, anbinder, kousikmukherjeeli
Tags: woocommerce,variation,swatches,color,image
Requires at least: 4.4
Tested up to: 7.2
Stable tag: 2.0.0
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Show product variations as colors, pictures and labels instead of dropdowns.

== Description ==

Shoppers see your variations as colors, pictures and labels, not as dropdown lists. You set the look once per attribute, and every product that uses it follows.

**What you get:**

* Three attribute types: **Color**, **Image** and **Label**
* Square, rounded or round swatches, in the size you want
* The name in a tooltip, and the chosen name next to the attribute
* Other dropdowns as labels too, also for attributes added on the product itself
* Colors and pictures in WooCommerce's new "Add to Cart + Options" block
* Works with the keyboard and with screen readers

= Getting started =

1. Go to **Products > Attributes** and edit an attribute, for example Color.
2. Set its type to Color, Image or Label, and save.
3. Open "Configure terms" and choose a color, picture or label for each value.

= Pro version =

[Variation Swatches Pro](https://wpfactory.com/item/color-or-image-variation-swatches-for-woocommerce/) adds:

* Swatches on the shop page, with the product picture changing on click
* Pictures of your variations as swatches
* Two colors in one swatch
* Unavailable values crossed out or hidden
* Attribute pictures in the product gallery
* A dropdown with a search field for long lists

== Frequently Asked Questions ==

= Will the look of my shop change when I update? =
No. The new options are off in shops that already use the plugin. Turn them on in **WPFactory > Variation Swatches**. One thing does change: a value without a color or picture now shows its name instead of an empty square.

= Does it work with attributes that I add on the product itself? =
Yes. Turn on "Other dropdowns" and they show as labels.

= Does it work with block themes? =
Yes, with the classic product form and with the "Add to Cart + Options" block. For the block, turn on "New product form".

= Can I use the free and the Pro version together? =
You only need Pro. When both are active, the free version stays idle.

== Installation ==

1. Upload the entire 'color-or-image-variation-swatches-for-woocommerce' folder to the '/wp-content/plugins/' directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Start by visiting plugin settings at WPFactory > Variation Swatches.

== Screenshots ==

1. Display appealing attributes on frontend instead of the default select from WooCommerce
2. Create a color type attribute
3. Create a label type attribute
4. Create a image type attribute
5. Use the new type attributes (color, label and image) at your disposal

== Changelog ==

= 2.0.0 - 24/12/2026 =
* Fix - Attributes no longer disappear from a product after "Save attributes" and "Update".
* Fix - Changing an attribute through the WooCommerce REST API no longer turns its type into a dropdown.
* Fix - Swatches work for attributes with names in Cyrillic, Greek and other alphabets.
* Fix - A value without a color or picture shows its name, not an empty square.
* Fix - Quick view popups show swatches when "Scripts Only on Product Page" is off.
* Fix - No PHP error when the free version is activated while Pro is active.
* New - Shape, size, full colors, tooltip and chosen name.
* New - Other dropdowns as labels, also for attributes added on the product itself.
* New - Colors and pictures in the "Add to Cart + Options" block.
* Improved - Swatches work with the keyboard and with screen readers.
* Improved - Clearer settings page, and faster attribute value lists on products with many values.
* WC tested up to: 11.4.
* Tested up to: 7.2.

= 1.2.4 - 23/11/2026 =
* WC tested up to: 11.3.

= 1.2.3 - 19/10/2026 =
* Fix - Translation loading was triggered too early on WordPress 6.7+.
* Dev - Code clean up for WordPress Plugin Check (escaping, sanitization and nonce verification).
* Dev - Moved WooCommerce settings tab to WPFactory admin menu.
* Dev - Removed unused compressed archive from build assets.
* Dev - Replaced Gulp build with npm scripts (Dart Sass + esbuild) and reorganized asset folders.
* WC tested up to: 11.2.
* Tested up to: 7.1.

= 1.2.2 - 24/05/2026 =
* Tested up to: 7.0.
* WC tested up to: 10.7.

= 1.2.1 - 11/09/2025 =
* Updated CMB2 library.
* WC tested up to: 10.1.
* Tested up to: 6.8.

= 1.2.0 - 03/03/2025 =
* Fix - Translation loading domain was triggered too early.
* WC tested up to: 9.7.
* Tested up to: 6.7.

= 1.1.9 - 09/10/2024 =
* Dev - Add compatibility with HPOS.
* Fix - Fix php warning.
* WC tested up to: 9.3.

= 1.1.8 - 31/07/2024 =
* WC tested up to: 9.1.
* Tested up to: 6.6.

= 1.1.7 - 22/09/2023 =
* WC tested up to: 8.1.
* Tested up to: 6.3.

= 1.1.6 - 18/06/2023 =
* WC tested up to: 7.8.
* Tested up to: 6.2.

= 1.1.5 - 01/02/2023 =
* Tested up to: 6.1.
* WC tested up to: 7.3.

= 1.1.4 - 17/04/2021 =
* Update composer setup.
* Update deploy process.

= 1.1.3 - 16/04/2021 =
* Tested up to: 5.7.
* WC tested up to: 5.2.
* Update CMB2.

= 1.1.2 - 16/01/2020 =
* WC tested up to: 3.8
* Tested up to: 5.3
* Add option to load scripts only on product page
* Update CMB2
* Config auto deploy with travis

= 1.1.1 - 26/03/2019 =
* Improve function that displays attributes on product edit page
* Tested up to: 5.1

= 1.1.0 - 21/02/2019 =
* Update WC tested up to: 3.5
* Update WordPress Tested up to: 5.0

= 1.0.9 - 23/10/2018 =
* Update CMB2
* Fix 'woocommerce_update_variation_values' js event trigger
* Replace td.value by td on main.js avoiding possible conflicts
* Update CMB2 library address

= 1.0.8 - 27/08/2018 =
* Improve plugin's description

= 1.0.7 - 27/08/2018 =
* Fix php warning
* Update tested up to
* Add WooCommerce requirements
* Improve plugin's description

= 1.0.6 - 17/07/2018 =
* Fix click on Safari
* Improve the detection mechanism of the original variations dropdown
* Remove package-lock.json

= 1.0.5 - 15/01/2018 =
* Update CMB2
* Fix jQuery conflict

= 1.0.4 - 04/12/2017 =
* Improve javascript
* Improve JS replacing parent() by closest, making it compatible with themes like Avada

= 1.0.3 - 06/09/2017 =
* Improve term click (Now it works even when reinserted to DOM)

= 1.0.2 - 31/08/2017 =
* Improve function to clean invalid attributes

= 1.0.1 - 12/04/2017 =
* Replace term name by term id on product edit page because of WooCommerce 3.0
* Remove warning from old version of WooCommerce where product id was being called incorrectly
* Disable plugin if Pro is enabled
* Better documentation for JS
* Add data-attribute on custom terms
* Better readme

= 1.0.0 - 03/04/2017 =
* Initial Release.

== Upgrade Notice ==

= 1.1.2 =
* WC tested up to: 3.8
* Tested up to: 5.3
* Add option to load scripts only on product page
* Update CMB2
* Config auto deploy with travis
