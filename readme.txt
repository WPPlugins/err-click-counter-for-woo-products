=== Click Counter for Woo Products ===
Contributors:       nmtnguyen56
Donate link:        https://chout.id.vn/donate
Tags:               Woowoocommerce, click counter, product clicks, tracking, external product
Requires at least:  5.2
Tested up to:       7.2
Requires PHP:       7.4
Stable tag:         1.27.3
License:            GPLv2 or later
License URI:        https://www.gnu.org/licenses/gpl-2.0.html

Tracks and displays the number of clicks on WooCommerce product buttons (e.g., 'Add to cart', external product links).

== Description ==

"Click Counter for Woo Products" is a powerful and easy-to-use WordPress plugin designed to help you track and display the number of clicks (or downloads for external/affiliate products) on your WooCommerce products.

This plugin provides an intuitive way to assess customer engagement and interest in each product. The click count will be displayed on the product detail page and in the product list in the admin area.

**Key Features:**

* **Click Tracking:** Automatically counts every time a customer clicks the "Add to cart" button (for simple, variable, grouped products) or the external/affiliate product button.
* **Display on Product Page:** Shows the click/download count directly on the product detail page, below the add to cart/product button.
* **Admin Column & Manual Editing:** Adds a sortable "Clicks" column to the WooCommerce product list, and allows Administrators and Shop Managers to edit or reset click counts directly from Product Quick Edit or the Product Edit screen.
* **Customizable Labels:**
    * Choose between "Clicks" or "Downloads" labels for external/affiliate products.
    * Customize the label displayed before the count for regular products (simple, variable, grouped), e.g., "Added to cart:", "Interest:", etc.
* **AJAX Updates:** Click counts are updated using AJAX, ensuring a smooth user experience without page reloads.
* **AJAX Settings Save:** The settings page uses AJAX to save changes, complete with convenient notifications.
* **Easy Configuration:** A simple settings page located in the WordPress "Settings" menu.
* **Clean and Optimized Code:** Developed following WordPress best practices.
* **Translation Ready:** Includes a `.pot` file for easy translation into other languages.
* **Quick Settings Link:** Adds a "Settings" link directly to the plugin list for quick access.

This plugin is a useful tool for WooCommerce store owners who want to better understand customer behavior and identify their most popular products.

== Installation ==

1.  **Via WordPress Admin:**
    * Navigate to `Plugins > Add New`.
    * Click `Upload Plugin`.
    * Choose the `err-click-counter-for-woo-products.zip` file from your computer.
    * Click `Install Now`.
    * Activate the plugin through the 'Plugins' menu in WordPress.

2.  **Via FTP:**
    * Extract the `err-click-counter-for-woo-products.zip` file.
    * Upload the `err-click-counter-for-woo-products` folder to the `/wp-content/plugins/` directory on your server.
    * Activate the plugin through the 'Plugins' menu in WordPress.

3.  **Configuration:**
    * After activation, go to `Settings > Click Counter` to customize the display labels.
    * Alternatively, click the "Settings" link below the plugin name in the plugin list.

== Frequently Asked Questions ==

= What does this plugin do? =

This plugin tracks the number of clicks on the "Add to cart" button for WooCommerce products (simple, variable, grouped) and the button for external/affiliate products. It displays this click count on the product page and in the product admin column.

= How are clicks counted? =

A click is recorded each time a user clicks the main action button of a product (e.g., "Add to cart", external/affiliate product button) on the shop page, category pages, or single product page. To prevent accidental double-clicks and spam on external/affiliate products, repeated clicks on the same product from the same visitor have a 3-second cooldown (customizable via filter).

= Can I customize the display label? =

Yes. You can go to `Settings > Click Counter` to:
* Choose between "Clicks" or "Downloads" as the label for external/affiliate products.
* Set a custom label for regular products (e.g., "Viewed:", "Purchases:", etc.).

= Where is the click count displayed? =

* On the single product page, typically below the "Add to cart" button or external/affiliate product button.
* In the WooCommerce admin area, a new column named "Clicks" will be added to the product list (`WooCommerce > Products`). This column is sortable.

= Is the plugin compatible with all WooCommerce product types? =

The plugin is designed to work well with the following product types:
* **Simple product**
* **Variable product**
* **Grouped product**
* **External/Affiliate product**

= Will click tracking slow down my website? =

No. The plugin uses AJAX to update click counts asynchronously, meaning it doesn't block page loading or significantly impact website performance.

= Where is the click count data stored? =

Click counts are stored as post meta for each product, with the meta key `_product_click_count`.

= Can I reset or edit the click count for a product? =

Yes. Administrators and Shop Managers can edit or reset a product's click count directly from **Products > Quick Edit** or from the **Click Counter** meta box on the individual product edit screen (enter `0` to reset).

= Is the plugin available in my language? =

The plugin includes an `err-click-counter-for-woo-products.pot` file so you can translate it into any language.

== Screenshots ==

1.  **Plugin settings page:** Shows options to customize labels for external/affiliate and regular products.
2.  **Choose Label for External Product:** Select the label you want to display before the number of clicks on external products/links.
3.  **Click count display on product page (External/Affiliate product):** Example of how the click/download count appears on the detail page of an external/affiliate product.
4.  **Click count display on product page (Simple product):** Example of how the click count appears on the detail page of a simple product with a custom label.
5.  **"Clicks" column in the admin product list:** Shows the new column in the WooCommerce product list, displaying click counts and sortability.

== Changelog ==

= 1.27.3 =
* Feature: Allow Administrators and Shop Managers to edit or reset product click counts directly via Product Quick Edit and the Product Edit screen.
* Security Fix: Restrict public AJAX click tracking to published, non-password-protected external products to prevent IDOR and product ID enumeration.
* Security Fix: Validate parent-child relationship and publish status when tracking grouped product clicks via `woocommerce_add_to_cart`.
* Security Enhancement: Add per-client burst rate limiting and a 3-second per-product click cooldown (using anonymized IP hashing) to prevent click spam and database overload.
* Security Enhancement: Enforce an `http:`/`https:` URL allowlist, add `noopener,noreferrer` to `window.open()`, and sanitize product IDs before DOM selector interpolation in frontend JavaScript.
* Security Enhancement: Harden admin settings AJAX payload handling, add defense-in-depth capability and input type checks, escape translated UI labels, and clean up plugin transients on uninstall.
* Tested up to 7.2.

= 1.27.2 =
* Fixed: The plugin generated 3 characters of unexpected output during activation. If you notice “headers already sent” messages, problems with syndication feeds or other issues, try deactivating or removing this plugin.

= 1.27.1 =
* Tested up to WordPress 7.1.
* Fix: Resolve race condition where click counter did not update immediately on the first "Add to cart" action.
* Fix: Prevent unexpected page reloads and ensure instant click counter updates for External/Affiliate products.

= 1.27.0 =
* Security Fix: Resolve potential IDOR vulnerability in AJAX click counter.
* Fix: Optimize click counting mechanism to prevent race conditions and ensure accurate tracking.
* Fix: Prevent memory exhaustion issues during plugin uninstallation on large stores.

= 1.26.0 =
* Fix lỗi nhỏ.

= 1.25.2 =
* Change name ^^

= 1.25.0 =
* Initial release.

== Upgrade Notice ==

= 1.27.3 =
Recommended update: adds manual click count editing in Quick Edit and Product Edit for Administrators/Shop Managers, restricts public AJAX click tracking to published external products, adds anti-spam rate limiting with a 3-second per-product cooldown, and hardens frontend and admin security.

= 1.25.0 =
* This is the first version of the plugin.

== Support ==

If you have any questions or issues, please contact the author.

== Donate ==

If you find this plugin useful, please consider [donating](https://chout.id.vn/donate) to support future development. Thank you!