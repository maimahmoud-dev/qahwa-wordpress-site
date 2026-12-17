=== Qahwa Menu ===
Contributors: maimahmoud-dev
Tags: menu, custom post type, shortcode, restaurant
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A small menu plugin for cafes: a menu item post type with a price, a section taxonomy and a [qahwa_menu] shortcode.

== Description ==

Qahwa Menu adds a "Cafe menu" section to the WordPress admin where each item has a title, an optional description, a price and a short note ("Vegan", "Contains nuts"). Items are grouped by menu section, and the `[qahwa_menu]` shortcode prints the whole menu as clean, escaped HTML.

Shortcode attributes:

* `section` - print one section only, by slug. Example: `[qahwa_menu section="espresso"]`
* `notes` - `yes` (default) or `no`, to hide the small note badges.

The price is stored as post meta (`_qahwa_price`) and formatted with `number_format_i18n()`. The currency label comes from the `qahwa_menu_currency` filter.

== Demo content ==

With WP-CLI:

    wp qahwa-menu demo

This creates the Home, Menu, About and Blog pages, three posts with featured images, three menu sections, seven menu items, the primary navigation and the front page settings.

== Changelog ==

= 1.0.0 =
* First release.
