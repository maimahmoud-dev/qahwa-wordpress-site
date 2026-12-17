<?php
/**
 * Menu item post type and menu section taxonomy.
 *
 * @package Qahwa_Menu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the qahwa_item post type.
 */
function qahwa_menu_register_post_type() {
	$labels = array(
		'name'               => _x( 'Menu items', 'post type general name', 'qahwa-menu' ),
		'singular_name'      => _x( 'Menu item', 'post type singular name', 'qahwa-menu' ),
		'add_new_item'       => __( 'Add new menu item', 'qahwa-menu' ),
		'edit_item'          => __( 'Edit menu item', 'qahwa-menu' ),
		'new_item'           => __( 'New menu item', 'qahwa-menu' ),
		'view_item'          => __( 'View menu item', 'qahwa-menu' ),
		'search_items'       => __( 'Search menu items', 'qahwa-menu' ),
		'not_found'          => __( 'No menu items yet.', 'qahwa-menu' ),
		'not_found_in_trash' => __( 'No menu items in the bin.', 'qahwa-menu' ),
		'menu_name'          => __( 'Cafe menu', 'qahwa-menu' ),
	);

	register_post_type(
		'qahwa_item',
		array(
			'labels'        => $labels,
			'public'        => true,
			'has_archive'   => false,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-coffee',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'rewrite'       => array( 'slug' => 'menu-item' ),
		)
	);
}
add_action( 'init', 'qahwa_menu_register_post_type' );

/**
 * Register the qahwa_section taxonomy used to group the menu.
 */
function qahwa_menu_register_taxonomy() {
	register_taxonomy(
		'qahwa_section',
		'qahwa_item',
		array(
			'labels'            => array(
				'name'          => __( 'Menu sections', 'qahwa-menu' ),
				'singular_name' => __( 'Menu section', 'qahwa-menu' ),
				'add_new_item'  => __( 'Add menu section', 'qahwa-menu' ),
				'edit_item'     => __( 'Edit menu section', 'qahwa-menu' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'menu-section' ),
		)
	);
}
add_action( 'init', 'qahwa_menu_register_taxonomy' );
