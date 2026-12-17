<?php
/**
 * Plugin Name:       Qahwa Menu
 * Plugin URI:        https://github.com/maimahmoud-dev/qahwa-menu
 * Description:       Adds a menu item post type with prices and sections, plus a [qahwa_menu] shortcode that prints the menu. Companion plugin for the Qahwa theme.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Mai Mahmoud
 * Author URI:        https://maimahmoud-dev.github.io/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       qahwa-menu
 *
 * @package Qahwa_Menu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QAHWA_MENU_VERSION', '1.0.0' );
define( 'QAHWA_MENU_PATH', plugin_dir_path( __FILE__ ) );
define( 'QAHWA_MENU_URL', plugin_dir_url( __FILE__ ) );

require_once QAHWA_MENU_PATH . 'includes/post-type.php';
require_once QAHWA_MENU_PATH . 'includes/meta-box.php';
require_once QAHWA_MENU_PATH . 'includes/shortcode.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once QAHWA_MENU_PATH . 'includes/demo.php';
}

/**
 * Register the post type, then flush the rewrite rules.
 */
function qahwa_menu_activate() {
	qahwa_menu_register_post_type();
	qahwa_menu_register_taxonomy();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'qahwa_menu_activate' );

/**
 * Remove the rewrite rules on deactivation.
 */
function qahwa_menu_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'qahwa_menu_deactivate' );
