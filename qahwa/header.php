<?php
/**
 * Site header.
 *
 * @package Qahwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'qahwa' ); ?></a>

<header class="site-header">
	<div class="wrap header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<svg class="brand-mark" viewBox="0 0 40 40" aria-hidden="true" focusable="false">
					<path d="M7 13h20v9a10 10 0 0 1-10 10h0A10 10 0 0 1 7 22v-9Z" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/>
					<path d="M27 15h3.5a4.5 4.5 0 0 1 0 9H27" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
					<path d="M12 6.5c0 1.6 1.6 1.8 1.6 3.4M17 6.5c0 1.6 1.6 1.8 1.6 3.4M22 6.5c0 1.6 1.6 1.8 1.6 3.4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
				</svg>
				<span>
					<span class="brand-name"><?php bloginfo( 'name' ); ?></span>
					<span class="brand-tag"><?php bloginfo( 'description' ); ?></span>
				</span>
			<?php endif; ?>
		</a>

		<button class="nav-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">
			<span aria-hidden="true">&#9776;</span>
			<?php esc_html_e( 'Menu', 'qahwa' ); ?>
		</button>

		<nav class="main-nav" id="site-navigation" aria-label="<?php esc_attr_e( 'Primary menu', 'qahwa' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'fallback_cb'    => 'qahwa_nav_fallback',
					'depth'          => 1,
				)
			);
			?>
		</nav>
	</div>
</header>

<main id="main">
