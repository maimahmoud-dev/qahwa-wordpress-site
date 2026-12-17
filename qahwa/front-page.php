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
	<div class="wrap hero-grid">
		<div>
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
		<div class="hero-visual" aria-hidden="true">
			<svg viewBox="0 0 320 320" fill="none">
				<circle cx="160" cy="160" r="126" stroke="#c2673f" stroke-opacity=".35" stroke-width="1.5"/>
				<circle cx="160" cy="160" r="96" stroke="#e9c9b6" stroke-opacity=".18" stroke-width="1.5"/>
				<path d="M112 128h74v34a37 37 0 0 1-37 37h0a37 37 0 0 1-37-37v-34Z" fill="#e9c9b6" fill-opacity=".12" stroke="#f4e7db" stroke-width="3" stroke-linejoin="round"/>
				<path d="M186 136h14a17 17 0 0 1 0 34h-14" stroke="#f4e7db" stroke-width="3" stroke-linecap="round"/>
				<path d="M128 108c0 8 8 9 8 17M148 104c0 8 8 9 8 17M168 108c0 8 8 9 8 17" stroke="#c2673f" stroke-width="3" stroke-linecap="round"/>
				<path d="M104 214h112" stroke="#f4e7db" stroke-opacity=".4" stroke-width="2" stroke-linecap="round"/>
				<circle cx="86" cy="232" r="7" fill="#5d6a45"/>
				<circle cx="238" cy="96" r="5" fill="#b8552f"/>
			</svg>
			<span class="hero-badge"><span><?php esc_html_e( 'Open today', 'qahwa' ); ?></span><strong><?php esc_html_e( '8:00 - 23:00', 'qahwa' ); ?></strong></span>
		</div>
	</div>
</section>

<section class="section" id="menu">
	<div class="wrap">
		<div class="section-head">
			<div>
				<span class="eyebrow"><?php esc_html_e( 'The menu', 'qahwa' ); ?></span>
				<h2><?php esc_html_e( 'Six things done well', 'qahwa' ); ?></h2>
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
				<span class="eyebrow"><?php esc_html_e( 'How we work', 'qahwa' ); ?></span>
				<h2><?php esc_html_e( 'Small batches, one bar, no shortcuts', 'qahwa' ); ?></h2>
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
				<span class="eyebrow"><?php esc_html_e( 'Journal', 'qahwa' ); ?></span>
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
