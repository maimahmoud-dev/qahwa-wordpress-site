<?php
/**
 * Site footer.
 *
 * @package Qahwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div>
				<h3><?php esc_html_e( 'Find us', 'qahwa' ); ?></h3>
				<p>
					<?php esc_html_e( '18 El Geish Street, Mansoura, Egypt', 'qahwa' ); ?><br>
					<a href="tel:+205012345678">+20 50 1234 5678</a><br>
					<a href="mailto:hello@qahwa.example">hello@qahwa.example</a>
				</p>
			</div>
			<div>
				<h3><?php esc_html_e( 'Opening hours', 'qahwa' ); ?></h3>
				<p>
					<?php esc_html_e( 'Saturday to Thursday: 8:00 - 23:00', 'qahwa' ); ?><br>
					<?php esc_html_e( 'Friday: 13:00 - 23:00', 'qahwa' ); ?>
				</p>
			</div>
			<div>
				<h3><?php esc_html_e( 'The site', 'qahwa' ); ?></h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => 'qahwa_nav_fallback',
						'depth'          => 1,
					)
				);
				?>
			</div>
		</div>
		<div class="footer-bottom">
			<span>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
				<?php esc_html_e( 'Hand-coded WordPress theme, no page builders.', 'qahwa' ); ?>
			</span>
			<span><?php echo esc_html( qahwa_open_status() ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
