<?php
/**
 * Post card used on the front page and the blog index.
 *
 * @package Qahwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article <?php post_class( 'card' ); ?>>
	<a class="card-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php the_post_thumbnail( 'qahwa-card', array( 'loading' => 'lazy' ) ); ?>
		<?php endif; ?>
	</a>
	<div class="card-body">
		<span class="card-meta"><?php echo esc_html( get_the_date() ); ?></span>
		<h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="card-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="card-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read the post', 'qahwa' ); ?> &rarr;</a>
	</div>
</article>
