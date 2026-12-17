<?php
/**
 * Qahwa theme functions.
 *
 * @package Qahwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QAHWA_VERSION', '1.0.0' );

/**
 * Theme supports, menus and image sizes.
 */
function qahwa_setup() {
	load_theme_textdomain( 'qahwa', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 220,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'qahwa' ),
			'footer'  => __( 'Footer menu', 'qahwa' ),
		)
	);

	add_image_size( 'qahwa-card', 720, 480, true );
}
add_action( 'after_setup_theme', 'qahwa_setup' );

/**
 * Front-end styles and scripts.
 */
function qahwa_assets() {
	wp_enqueue_style( 'qahwa-style', get_stylesheet_uri(), array(), QAHWA_VERSION );
	wp_enqueue_script( 'qahwa-nav', get_template_directory_uri() . '/assets/js/nav.js', array(), QAHWA_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'qahwa_assets' );

/**
 * Sidebar for the blog.
 */
function qahwa_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog sidebar', 'qahwa' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Shown next to the blog index.', 'qahwa' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'qahwa_widgets_init' );

/**
 * Shorter excerpts for the card grid.
 *
 * @param int $length Current length.
 * @return int
 */
function qahwa_excerpt_length( $length ) {
	return 26;
}
add_filter( 'excerpt_length', 'qahwa_excerpt_length' );

/**
 * Excerpt ellipsis.
 *
 * @return string
 */
function qahwa_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'qahwa_excerpt_more' );

/**
 * Fallback menu until a menu is assigned in Appearance > Menus.
 */
function qahwa_nav_fallback() {
	echo '<ul>';
	foreach ( array( 'menu', 'about', 'blog' ) as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			printf(
				'<li><a href="%1$s">%2$s</a></li>',
				esc_url( get_permalink( $page ) ),
				esc_html( get_the_title( $page ) )
			);
		}
	}
	echo '</ul>';
}

/**
 * Small helper used in the footer.
 *
 * @return string
 */
function qahwa_open_status() {
	$hour = (int) current_time( 'G' );
	return ( $hour >= 8 && $hour < 23 )
		? __( 'Open now until 11 PM', 'qahwa' )
		: __( 'Closed now, open at 8 AM', 'qahwa' );
}
