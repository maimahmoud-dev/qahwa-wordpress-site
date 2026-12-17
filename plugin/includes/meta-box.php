<?php
/**
 * Price and note fields for menu items.
 *
 * @package Qahwa_Menu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add the details meta box.
 */
function qahwa_menu_add_meta_box() {
	add_meta_box(
		'qahwa-menu-details',
		__( 'Price and note', 'qahwa-menu' ),
		'qahwa_menu_render_meta_box',
		'qahwa_item',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'qahwa_menu_add_meta_box' );

/**
 * Render the meta box fields.
 *
 * @param WP_Post $post Current menu item.
 */
function qahwa_menu_render_meta_box( $post ) {
	wp_nonce_field( 'qahwa_menu_save_details', 'qahwa_menu_nonce' );

	$price = get_post_meta( $post->ID, '_qahwa_price', true );
	$note  = get_post_meta( $post->ID, '_qahwa_note', true );
	?>
	<p>
		<label for="qahwa-price"><strong><?php esc_html_e( 'Price', 'qahwa-menu' ); ?></strong></label>
		<input type="number" id="qahwa-price" name="qahwa_price" step="0.01" min="0"
			value="<?php echo esc_attr( $price ); ?>" class="widefat">
		<span class="description"><?php esc_html_e( 'Numbers only. The currency comes from the qahwa_menu_currency filter.', 'qahwa-menu' ); ?></span>
	</p>
	<p>
		<label for="qahwa-note"><strong><?php esc_html_e( 'Note', 'qahwa-menu' ); ?></strong></label>
		<input type="text" id="qahwa-note" name="qahwa_note" maxlength="40"
			value="<?php echo esc_attr( $note ); ?>" class="widefat"
			placeholder="<?php esc_attr_e( 'Vegan, contains nuts, seasonal', 'qahwa-menu' ); ?>">
	</p>
	<?php
}

/**
 * Turn a submitted price into a clean decimal string.
 *
 * @param string $raw Submitted value.
 * @return string Empty string when the value is not a number.
 */
function qahwa_menu_clean_price( $raw ) {
	$raw = str_replace( ',', '.', trim( $raw ) );
	if ( '' === $raw || ! is_numeric( $raw ) ) {
		return '';
	}
	return (string) round( (float) $raw, 2 );
}

/**
 * Save the price and note.
 *
 * @param int $post_id Menu item ID.
 */
function qahwa_menu_save_details( $post_id ) {
	if ( ! isset( $_POST['qahwa_menu_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['qahwa_menu_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'qahwa_menu_save_details' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['qahwa_price'] ) ) {
		$price = qahwa_menu_clean_price( sanitize_text_field( wp_unslash( $_POST['qahwa_price'] ) ) );
		if ( '' === $price ) {
			delete_post_meta( $post_id, '_qahwa_price' );
		} else {
			update_post_meta( $post_id, '_qahwa_price', $price );
		}
	}

	if ( isset( $_POST['qahwa_note'] ) ) {
		$note = sanitize_text_field( wp_unslash( $_POST['qahwa_note'] ) );
		if ( '' === $note ) {
			delete_post_meta( $post_id, '_qahwa_note' );
		} else {
			update_post_meta( $post_id, '_qahwa_note', $note );
		}
	}
}
add_action( 'save_post_qahwa_item', 'qahwa_menu_save_details' );

/**
 * Add a price column to the menu items list table.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function qahwa_menu_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['qahwa_price'] = __( 'Price', 'qahwa-menu' );
		}
	}
	return $new;
}
add_filter( 'manage_qahwa_item_posts_columns', 'qahwa_menu_columns' );

/**
 * Print the price column value.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function qahwa_menu_column_content( $column, $post_id ) {
	if ( 'qahwa_price' !== $column ) {
		return;
	}

	$price = get_post_meta( $post_id, '_qahwa_price', true );
	if ( '' === $price ) {
		echo '&mdash;';
		return;
	}

	echo esc_html( qahwa_menu_format_price( $price ) );
}
add_action( 'manage_qahwa_item_posts_custom_column', 'qahwa_menu_column_content', 10, 2 );
