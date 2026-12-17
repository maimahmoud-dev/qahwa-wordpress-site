<?php
/**
 * Single post.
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
				<span class="card-meta"><?php echo esc_html( get_the_date() ); ?> &middot; <?php the_category( ', ' ); ?></span>
				<h1><?php the_title(); ?></h1>
			</div>
		</header>

		<div class="wrap">
			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="entry-hero"><?php the_post_thumbnail( 'large' ); ?></figure>
			<?php endif; ?>
			<div class="entry-content">
				<?php the_content(); ?>
			</div>

			<nav class="post-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'qahwa' ); ?>">
				<div><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
				<div><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
			</nav>
		</div>
	</article>
	<?php
endwhile;

get_footer();
