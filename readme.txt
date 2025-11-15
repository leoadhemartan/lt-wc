=== LT WC ===
Contributors: ltan.dev
Tags: woocommerce, payment gateway, custom payment, fees, ecommerce
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 8.4
Stable tag: 0.1
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Don't be too impressed with the AI generated descriptions. This is just mostly just theme functions.php code snippets that I decided to migrate to a plugin.
== Description ==

LT WC provides enhanced payment gateway functionality for WooCommerce with flexible fee structures and custom messaging capabilities.

= Features =

* **Custom Order Payment Gateway** - Flexible payment method based on BACS gateway
* **Configurable Frontend Name** - Customize payment method title for customers
* **Custom Success Messages** - Personalized order confirmation messages
* **Flexible Fee System**:
  * Fixed amount fees
  * Percentage-based fees (up to 2 decimal places)
  * Custom fee names for frontend display
  * Optional fee taxation
* **HPOS Compatible** - Fully compatible with High-Performance Order Storage
* **Developer Friendly** - Extensible with filters and actions

= Use Cases =

* Add payment processing fees to specific payment methods
* Create custom payment workflows with personalized messaging
* Implement percentage-based service charges
* Build custom checkout experiences

= Developer Documentation =

Visit the plugin's GitHub repository or README.md for detailed developer documentation including available hooks, filters, and code examples.

== Installation ==

1. Upload the `lt-wc` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to WooCommerce > Settings > Payments
4. Enable and configure "Custom Order Payment"

== Frequently Asked Questions ==

= Does this work with WooCommerce Blocks? =

The current version works with the classic checkout. Block-based checkout support may be added in future versions.

= Can I use multiple payment gateways from this plugin? =

Yes, future versions may include additional payment gateway types.

= Is this HPOS compatible? =

Yes, the plugin fully supports WooCommerce High-Performance Order Storage (HPOS).

= Can I translate this plugin? =

Yes, the plugin is translation-ready with full i18n support. Use the provided .pot file in the /languages directory.

== Screenshots ==

1. Payment gateway settings page
2. Checkout page with custom payment method
3. Fee configuration options
4. Order received page with custom success message

== Changelog ==

= 0.1 - 2025-11-15 =
* Initial release
* Custom Order Payment Gateway
* Configurable fees (fixed and percentage)
* Custom success messages and instructions
* HPOS compatibility
* Developer hooks and filters

== Upgrade Notice ==

= 0.1 =
Initial release of LT WC plugin.

== Developer Notes ==

= Available Filters =

* `lt_wc_custom_order_icon` - Modify gateway icon URL
* `lt_wc_custom_order_process_payment_order_status` - Change default order status
* `lt_wc_custom_order_is_available` - Control gateway availability

= Available Actions =

* Payment gateway lifecycle hooks from WooCommerce core

See README.md for detailed code examples.

== Credits ==

Developed by ltan.dev

Based on WooCommerce payment gateway architecture and best practices.
