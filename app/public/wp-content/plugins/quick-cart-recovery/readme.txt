=== Quick Cart Recovery ===
Contributors: delwar5970
Tags: woocommerce, abandoned cart, recovery, whatsapp, cart recovery
Requires at least: 5.6
Tested up to: 6.9
Stable tag: 1.3.4
Requires PHP: 7.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Donate link: http://buymeacoffee.com/dukaan

Recover lost WooCommerce sales instantly via WhatsApp chat. A lightweight and powerful abandoned cart recovery tool.

== Description ==

**Quick Cart Recovery** helps you recover lost revenue by allowing you to contact customers who abandoned their checkout via WhatsApp. 

Most cart recovery plugins are complex and expensive. Quick Cart Recovery brings a premium, SaaS-like dashboard directly inside your WordPress admin for FREE.

With a single click, you can open a WhatsApp chat with the customer, pre-filled with a personalized message and their name.

### 🚀 Key Features

*   **Premium Dashboard:** View abandoned carts, potential revenue, and recovery stats in a modern card-based interface.
*   **One-Click Chat:** Open WhatsApp chat directly from the dashboard without saving numbers manually.
*   **Customizable Message:** Set your own default recovery message with dynamic `{name}` placeholder.
*   **Privacy Focused:** We do NOT store any customer data on external servers. Everything stays in your database.
*   **Lightweight:** Minimal code, no impact on site speed.

### 💼 Pro Features (Optional)

Unlock the full potential with [Quick Cart Recovery PRO](https://delwar.gumroad.com/l/quick-cart-recovery):
*   ⚡ **Live Cart Capture:** Capture email & phone as the user types (before submit).
*   🤖 **Auto-Recovery:** Automatically organize and mark carts as processed.
*   👥 **Multi-Agent Support:** Rotate chats between multiple support agents.
*   📊 **Advanced Analytics:** Graphical reports of your recovery performance.

== Installation ==

1. Upload the `quick-cart-recovery` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Go to **WooCommerce > Quick Recovery** to view abandoned carts.
4. Ensure WooCommerce is installed and active.

== Frequently Asked Questions ==

= Does this plugin send messages automatically? =
In the free version, you click the "Chat" button to open WhatsApp manually. Automatic organization is a Pro feature.

= What orders are considered abandoned? =
The plugin tracks orders with status: Pending Payment, Failed, or Cancelled.

= Is my data safe? =
Yes. We do not transmit your customer data to any third-party cloud. The WhatsApp link is generated locally on your browser.

== Screenshots ==

1. **Dashboard:** View all abandoned carts and potential lost revenue.
2. **Settings:** Customize your WhatsApp recovery message template.

== Changelog ==

= 1.3.4 =
* Fix: Moved inline CSS to external file (`assets/admin.css`) for better security and caching.
* Fix: Updated all function, class, and option prefixes to `quick_cart_recovery_` to strictly follow WordPress.org guidelines.
* Fix: Addressed escaping issues for better security.

= 1.3.3 =
* Fix: Addressed nonce verification warning for tab navigation.
* Improvement: Code cleanup for WordPress.org standards.

= 1.3.2 =
* Fix: Removed Author URI to comply with repository guidelines.

= 1.3.1 =
* Security: Updated variable escaping and sanitization.
* Update: Changed function prefixes to avoid conflicts.

= 1.3.0 =
* Update: Ownership verification and author details update.

= 1.2.0 =
* Feature: Added Pro version link.
* UI: Dashboard improvements.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.3.4 =
This update includes critical security improvements and code structure changes. Please update immediately.