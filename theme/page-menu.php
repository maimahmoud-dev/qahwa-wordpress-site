<?php
/**
 * Template Name: Menu page
 * Description: Page template that prints the page content and then the full menu.
 *
 * @package Qahwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<header class="entry-header">
			<div class="wrap">
				<span class="card-meta"><?php esc_html_e( 'Menu', 'qahwa' ); ?></span>
				<h1><?php the_title(); ?></h1>
			</div>
		</header>
		<div class="wrap" style="padding-bottom: 80px;">
			<div class="entry-content" style="max-width: 720px;">
				<?php the_content(); ?>
			</div>
			<?php
			if ( shortcode_exists( 'qahwa_menu' ) ) {
				echo do_shortcode( '[qahwa_menu]' );
			}
			?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
