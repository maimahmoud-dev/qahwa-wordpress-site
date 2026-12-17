<?php
/**
 * The [qahwa_menu] shortcode.
 *
 * @package Qahwa_Menu
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Currency label printed next to prices.
 *
 * @return string
 */
function qahwa_menu_currency() {
	return (string) apply_filters( 'qahwa_menu_currency', __( 'EGP', 'qahwa-menu' ) );
}

/**
 * Format a stored price for display.
 *
 * @param string $price Raw price meta.
 * @return string
 */
function qahwa_menu_format_price( $price ) {
	$formatted = number_format_i18n( (float) $price, 0 );
	return trim( $formatted . ' ' . qahwa_menu_currency() );
}

/**
 * Render the menu, grouped by section.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function qahwa_menu_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'section' => '',
			'notes'   => 'yes',
		),
		$atts,
		'qahwa_menu'
	);

	$sections = get_terms(
		array(
			'taxonomy'   => 'qahwa_section',
			'hide_empty' => true,
			'orderby'    => 'term_id',
			'order'      => 'ASC',
		)
	);

	if ( is_wp_error( $sections ) || empty( $sections ) ) {
		return '';
	}

	$html = '<div class="qahwa-menu">';

	foreach ( $sections as $section ) {
		if ( '' !== $atts['section'] && $atts['section'] !== $section->slug ) {
			continue;
		}

		$items = new WP_Query(
			array(
				'post_type'      => 'qahwa_item',
				'posts_per_page' => 50,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
				'no_found_rows'  => true,
				'tax_query'      => array(
					array(
						'taxonomy' => 'qahwa_section',
						'field'    => 'term_id',
						'terms'    => $section->term_id,
					),
				),
			)
		);

		if ( ! $items->have_posts() ) {
			continue;
		}

		$html .= '<div class="qahwa-menu-section">';
		$html .= '<h3>' . esc_html( $section->name ) . '</h3>';

		if ( '' !== $section->description ) {
			$html .= '<p class="qahwa-menu-desc">' . esc_html( $section->description ) . '</p>';
		}

		$html .= '<ul class="qahwa-menu-list">';

		while ( $items->have_posts() ) {
			$items->the_post();
			$price = get_post_meta( get_the_ID(), '_qahwa_price', true );
			$note  = get_post_meta( get_the_ID(), '_qahwa_note', true );

			$html .= '<li class="qahwa-menu-item">';
			$html .= '<div class="qahwa-menu-row">';
			$html .= '<span class="qahwa-menu-name">' . esc_html( get_the_title() ) . '</span>';
			$html .= '<span class="qahwa-menu-dots" aria-hidden="true"></span>';
			$html .= '<span class="qahwa-menu-price">' . esc_html( '' !== $price ? qahwa_menu_format_price( $price ) : '' ) . '</span>';
			$html .= '</div>';

			$excerpt = get_the_excerpt();
			if ( '' !== $excerpt ) {
				$html .= '<p class="qahwa-menu-desc">' . esc_html( $excerpt ) . '</p>';
			}

			if ( 'yes' === $atts['notes'] && '' !== $note ) {
				$html .= '<span class="qahwa-menu-note">' . esc_html( $note ) . '</span>';
			}

			$html .= '</li>';
		}

		$html .= '</ul></div>';
		wp_reset_postdata();
	}

	$html .= '</div>';

	return $html;
}
add_shortcode( 'qahwa_menu', 'qahwa_menu_shortcode' );
