<?php
/**
 * Search form.
 *
 * @package Qahwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="qahwa-search"><?php esc_html_e( 'Search this site', 'qahwa' ); ?></label>
	<input id="qahwa-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search the blog', 'qahwa' ); ?>">
	<button type="submit" class="btn btn-primary"><?php esc_html_e( 'Search', 'qahwa' ); ?></button>
</form>
