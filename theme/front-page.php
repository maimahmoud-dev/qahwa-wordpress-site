<?php
/**
 * Front page: hero, menu, story and latest posts.
 *
 * @package Qahwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<section class="hero">
	<div class="wrap">
		<span class="hero-eyebrow"><?php esc_html_e( 'Specialty coffee - Mansoura', 'qahwa' ); ?></span>
		<h1><?php esc_html_e( 'Slow coffee, roasted a few streets away.', 'qahwa' ); ?></h1>
		<p>
			<?php esc_html_e( 'We roast in small batches every Tuesday, brew on a hand-poured bar and keep a short menu of things we actually drink. Come for the espresso, stay for the quiet.', 'qahwa' ); ?>
		</p>
		<div class="hero-actions">
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/menu/' ) ); ?>"><?php esc_html_e( 'See the menu', 'qahwa' ); ?></a>
			<a class="btn btn-ghost" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Our story', 'qahwa' ); ?></a>
		</div>
	</div>
</section>

<section class="section" id="menu">
	<div class="wrap">
		<div class="section-head">
			<div>
				<h2><?php esc_html_e( 'The menu', 'qahwa' ); ?></h2>
				<p><?php esc_html_e( 'Six things done well. Prices in Egyptian pounds, milk of choice included.', 'qahwa' ); ?></p>
			</div>
		</div>

		<?php
		if ( shortcode_exists( 'qahwa_menu' ) ) {
			echo do_shortcode( '[qahwa_menu]' );
		} else {
			printf(
				'<p>%s</p>',
				esc_html__( 'Install and activate the Qahwa Menu plugin to render the menu here.', 'qahwa' )
			);
		}
		?>
	</div>
</section>

<section class="section section-alt">
	<div class="wrap">
		<div class="section-head">
			<div>
				<h2><?php esc_html_e( 'How we work', 'qahwa' ); ?></h2>
			</div>
		</div>
		<div class="features">
			<div class="feature">
				<span class="feature-num">01</span>
				<h3><?php esc_html_e( 'Roasted locally', 'qahwa' ); ?></h3>
				<p><?php esc_html_e( 'Green beans from two importers, roasted in 6 kg batches a ten minute walk from the bar.', 'qahwa' ); ?></p>
			</div>
			<div class="feature">
				<span class="feature-num">02</span>
				<h3><?php esc_html_e( 'One grinder per brew', 'qahwa' ); ?></h3>
				<p><?php esc_html_e( 'Filter and espresso never share a burr, so the V60 tastes like the V60.', 'qahwa' ); ?></p>
			</div>
			<div class="feature">
				<span class="feature-num">03</span>
				<h3><?php esc_html_e( 'Cash and cards', 'qahwa' ); ?></h3>
				<p><?php esc_html_e( 'No minimums, no service charge, and the tap water is free and cold.', 'qahwa' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="section-head">
			<div>
				<h2><?php esc_html_e( 'From the bar', 'qahwa' ); ?></h2>
				<p><?php esc_html_e( 'Notes on beans, brewing and the shop.', 'qahwa' ); ?></p>
			</div>
			<a class="btn btn-ghost" style="border-color: var(--line); color: var(--ink);" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'All posts', 'qahwa' ); ?></a>
		</div>

		<?php
		$qahwa_posts = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => 3,
				'ignore_sticky_posts' => true,
			)
		);

		if ( $qahwa_posts->have_posts() ) :
			?>
			<div class="post-grid">
				<?php
				while ( $qahwa_posts->have_posts() ) :
					$qahwa_posts->the_post();
					get_template_part( 'template-parts/card' );
				endwhile;
				?>
			</div>
			<?php
			wp_reset_postdata();
		else :
			?>
			<p><?php esc_html_e( 'No posts yet.', 'qahwa' ); ?></p>
			<?php
		endif;
		?>
	</div>
</section>

<?php
get_footer();
