<?php
/**
 * Not found.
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
		<span class="card-meta">404</span>
		<h1><?php esc_html_e( 'This cup is empty.', 'qahwa' ); ?></h1>
		<p><?php esc_html_e( 'The page you asked for is not here. Try the menu, or search the blog.', 'qahwa' ); ?></p>
		<?php get_search_form(); ?>
		<p style="margin-top: 26px;"><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to the home page', 'qahwa' ); ?></a></p>
	</div>
</section>
<?php
get_footer();
