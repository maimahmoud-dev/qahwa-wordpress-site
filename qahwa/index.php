<?php
/**
 * Blog index.
 *
 * @package Qahwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="entry-header">
	<div class="wrap">
		<span class="card-meta"><?php esc_html_e( 'The blog', 'qahwa' ); ?></span>
		<h1>
			<?php
			if ( is_home() && get_option( 'page_for_posts' ) ) {
				echo esc_html( get_the_title( get_option( 'page_for_posts' ) ) );
			} else {
				esc_html_e( 'Notes from the bar', 'qahwa' );
			}
			?>
		</h1>
	</div>
</section>

<div class="wrap" style="padding-bottom: 80px;">
	<?php if ( have_posts() ) : ?>
		<div class="post-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/card' );
			endwhile;
			?>
		</div>
		<div class="pagination">
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => esc_html__( 'Newer', 'qahwa' ),
					'next_text' => esc_html__( 'Older', 'qahwa' ),
				)
			);
			?>
		</div>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing here yet. Check back soon.', 'qahwa' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
