<?php
/**
 * Demo content seeder: `wp qahwa-menu demo`.
 *
 * Creates the pages, posts, menu sections and menu items the demo site needs,
 * then points WordPress at them. Safe to run twice: existing slugs are reused.
 *
 * @package Qahwa_Menu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Attach a bundled image to a post.
 *
 * @param int    $post_id  Post to attach the image to.
 * @param string $filename File name inside assets/demo.
 * @return int Attachment ID, or 0 on failure.
 */
function qahwa_menu_demo_image( $post_id, $filename ) {
	$path = QAHWA_MENU_PATH . 'assets/demo/' . $filename;

	if ( ! file_exists( $path ) ) {
		return 0;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_qahwa_demo_file',
			'meta_value'     => $filename,
		)
	);

	if ( ! empty( $existing ) ) {
		set_post_thumbnail( $post_id, (int) $existing[0] );
		return (int) $existing[0];
	}

	$upload = wp_upload_bits( $filename, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/png',
			'post_title'     => sanitize_file_name( $filename ),
			'post_status'    => 'inherit',
		),
		$upload['file'],
		$post_id
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$metadata = wp_generate_attachment_metadata( $attachment_id, $upload['file'] );
	wp_update_attachment_metadata( $attachment_id, $metadata );
	update_post_meta( $attachment_id, '_qahwa_demo_file', $filename );
	set_post_thumbnail( $post_id, $attachment_id );

	return (int) $attachment_id;
}

/**
 * Create a page once, keyed by slug.
 *
 * @param string $slug     Page slug.
 * @param string $title    Page title.
 * @param string $content  Page content.
 * @param string $template Optional page template file.
 * @return int Page ID.
 */
function qahwa_menu_demo_page( $slug, $title, $content, $template = '' ) {
	$page = get_page_by_path( $slug );

	if ( $page ) {
		$page_id = (int) $page->ID;
	} else {
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => $content,
				'post_author'  => 1,
			)
		);
	}

	if ( $template && $page_id && ! is_wp_error( $page_id ) ) {
		update_post_meta( $page_id, '_wp_page_template', $template );
	}

	return (int) $page_id;
}

/**
 * Create a blog post once, keyed by slug.
 *
 * @param string $slug    Post slug.
 * @param string $title   Post title.
 * @param string $content Post content.
 * @param string $image   Bundled image file name.
 * @param string $date    Post date.
 * @return int Post ID.
 */
function qahwa_menu_demo_post( $slug, $title, $content, $image, $date ) {
	$existing = get_posts(
		array(
			'post_type'      => 'post',
			'name'           => $slug,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post_status'    => 'any',
		)
	);

	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	$post_id = wp_insert_post(
		array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $title,
			'post_name'     => $slug,
			'post_content'  => $content,
			'post_date'     => $date,
			'post_author'   => 1,
			'post_category' => array( 1 ),
		)
	);

	if ( $post_id && ! is_wp_error( $post_id ) && $image ) {
		qahwa_menu_demo_image( (int) $post_id, $image );
	}

	return (int) $post_id;
}

/**
 * Seed the demo site.
 *
 * ## EXAMPLES
 *
 *     wp qahwa-menu demo
 *
 * @param array $args       Positional arguments.
 * @param array $assoc_args Flags.
 */
function qahwa_menu_demo_command( $args, $assoc_args ) { // phpcs:ignore VariableAnalysis.CodeAnalysis.VariableAnalysis.UnusedVariable
	$home_id = qahwa_menu_demo_page(
		'home',
		'Qahwa',
		''
	);

	$menu_id = qahwa_menu_demo_page(
		'menu',
		'The menu',
		'<p>Everything is made to order. Oat, almond and full-fat milk are all included in the price, and we keep a decaf grinder running all day.</p>',
		'page-menu.php'
	);

	$about_id = qahwa_menu_demo_page(
		'about',
		'Our story',
		'<p>Qahwa started in 2019 as a two-table corner shop with one espresso machine and a borrowed grinder. Six years later we still roast on the same street, still answer the phone ourselves, and still think a good cup should cost less than a sandwich.</p><p>We buy green coffee through two importers who publish their farm prices, and we pay our baristas above the local average. If you want to know where a bag came from, ask at the bar: there is a card behind every grinder with the farm, the altitude and the roast date.</p>'
	);

	$blog_id = qahwa_menu_demo_page(
		'blog',
		'Notes from the bar',
		''
	);

	$posts = array(
		array(
			'slug'    => 'why-we-roast-in-small-batches',
			'title'   => 'Why we roast in small batches',
			'image'   => 'post-roast.png',
			'date'    => '2026-11-04 09:00:00',
			'content' => '<p>A 6 kg drum gives us enough coffee for four days of service. That is short enough that nothing on the shelf is older than a week, and long enough that the roast profile stays repeatable.</p><h2>Fresh is not always better</h2><p>Coffee needs two to five days after roasting to settle. We rest every batch for three days before it goes near the espresso machine, and we write the roast date on the bag so you can decide for yourself.</p><blockquote>If a bag has no roast date on it, it is a decoration, not a coffee.</blockquote><p>Our Tuesday roast is open to anyone who wants to watch. Bring a notebook.</p>',
		),
		array(
			'slug'    => 'a-short-guide-to-our-v60',
			'title'   => 'A short guide to our V60',
			'image'   => 'post-v60.png',
			'date'    => '2026-11-19 10:30:00',
			'content' => '<p>Fifteen grams of coffee, 250 grams of water at 94 degrees, three pours. The whole thing takes two minutes and forty seconds and it is the cheapest way to taste what a coffee actually does.</p><h2>The three pours</h2><p>Bloom with 50 grams, wait forty seconds, then pour to 150, then to 250. Keep the bed flat and do not stir.</p><p>Ask for it at the bar and we will weigh it in front of you.</p>',
		),
		array(
			'slug'    => 'meet-the-beans-ethiopia-guji',
			'title'   => 'Meet the beans: Ethiopia Guji',
			'image'   => 'post-beans.png',
			'date'    => '2026-12-02 08:15:00',
			'content' => '<p>Guji sits south of Yirgacheffe and the lots we buy come from a washing station that pays by cherry weight, not by dry yield. That changes what the farmer picks.</p><p>In the cup: peach, jasmine, a long finish that stays sweet as it cools. We brew it as filter and, for one week a month, as espresso.</p>',
		),
	);

	foreach ( $posts as $post ) {
		qahwa_menu_demo_post( $post['slug'], $post['title'], $post['content'], $post['image'], $post['date'] );
	}

	$sections = array(
		'espresso' => array(
			'name'        => 'Espresso',
			'description' => 'Pulled on the Linea, 18 g in, 36 g out.',
			'items'       => array(
				array( 'Espresso', 45, 'Single origin, changes monthly', 'Two sips of the good stuff.' ),
				array( 'Cortado', 60, '', 'Equal parts espresso and steamed milk.' ),
				array( 'Flat white', 70, '', 'Two ristretto shots, thin microfoam.' ),
			),
		),
		'brew-bar' => array(
			'name'        => 'Brew bar',
			'description' => 'Hand poured, one cup at a time.',
			'items'       => array(
				array( 'V60 - Ethiopia Guji', 85, 'Filter', 'Peach, jasmine, long sweet finish.' ),
				array( 'Cold brew', 75, 'Overnight', 'Steeped 16 hours, served over one big cube.' ),
			),
		),
		'kitchen'  => array(
			'name'        => 'Kitchen',
			'description' => 'Baked next door every morning.',
			'items'       => array(
				array( 'Basbousa slice', 55, 'Contains nuts', 'Semolina, coconut, a little too much syrup.' ),
				array( 'Zaatar focaccia', 65, 'Vegan', 'Baked at 8, usually gone by 2.' ),
			),
		),
	);

	foreach ( $sections as $slug => $section ) {
		$term = term_exists( $slug, 'qahwa_section' );

		if ( ! $term ) {
			$term = wp_insert_term(
				$section['name'],
				'qahwa_section',
				array(
					'slug'        => $slug,
					'description' => $section['description'],
				)
			);
		}

		if ( is_wp_error( $term ) ) {
			continue;
		}

		$term_id = is_array( $term ) ? (int) $term['term_id'] : (int) $term;

		foreach ( $section['items'] as $index => $item ) {
			list( $title, $price, $note, $description ) = $item;

			$existing = get_posts(
				array(
					'post_type'      => 'qahwa_item',
					'title'          => $title,
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'post_status'    => 'any',
				)
			);

			if ( ! empty( $existing ) ) {
				continue;
			}

			$item_id = wp_insert_post(
				array(
					'post_type'    => 'qahwa_item',
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_excerpt' => $description,
					'post_content' => '',
					'menu_order'   => $index,
					'post_author'  => 1,
				)
			);

			if ( ! $item_id || is_wp_error( $item_id ) ) {
				continue;
			}

			update_post_meta( $item_id, '_qahwa_price', (string) $price );
			if ( '' !== $note ) {
				update_post_meta( $item_id, '_qahwa_note', $note );
			}
			wp_set_object_terms( $item_id, array( $term_id ), 'qahwa_section' );
		}
	}

	// Site settings.
	update_option( 'blogname', 'Qahwa' );
	update_option( 'blogdescription', 'Specialty coffee - Mansoura' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home_id );
	update_option( 'page_for_posts', $blog_id );
	update_option( 'permalink_structure', '/%postname%/' );
	update_option( 'timezone_string', 'Africa/Cairo' );

	// Primary navigation.
	$menu_name = 'Primary';
	$nav       = wp_get_nav_menu_object( $menu_name );

	if ( ! $nav ) {
		$nav_id = wp_create_nav_menu( $menu_name );
	} else {
		$nav_id = (int) $nav->term_id;
		foreach ( wp_get_nav_menu_items( $nav_id ) as $item ) {
			wp_delete_post( $item->ID, true );
		}
	}

	if ( ! is_wp_error( $nav_id ) ) {
		$links = array(
			array( 'Home', $home_id ),
			array( 'Menu', $menu_id ),
			array( 'Blog', $blog_id ),
			array( 'About', $about_id ),
		);

		foreach ( $links as $link ) {
			wp_update_nav_menu_item(
				$nav_id,
				0,
				array(
					'menu-item-title'     => $link[0],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $link[1],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				)
			);
		}

		$locations            = (array) get_theme_mod( 'nav_menu_locations' );
		$locations['primary'] = $nav_id;
		$locations['footer']  = $nav_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}


	// Remove the WordPress starter content so the demo opens clean.
	foreach ( array( 'hello-world' ) as $default_slug ) {
		$default_post = get_page_by_path( $default_slug, OBJECT, 'post' );
		if ( $default_post ) {
			wp_delete_post( $default_post->ID, true );
		}
	}

	$default_page = get_page_by_path( 'sample-page' );
	if ( $default_page ) {
		wp_delete_post( $default_page->ID, true );
	}

	flush_rewrite_rules();

	if ( class_exists( 'WP_CLI' ) ) {
		WP_CLI::success( 'Qahwa demo content is ready: pages, three posts, seven menu items and the primary menu.' );
	}
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'qahwa-menu demo', 'qahwa_menu_demo_command' );
}
