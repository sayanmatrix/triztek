<?php
/**
 * Services, Solutions and Industries: each is its own post type, with a listing page
 * (/services/, /solutions/, /industries/) and one page per entry, all built from custom fields.
 *
 * @package triztek
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the theme's landing-page post types: name => settings.
 *
 * @return array
 */
function triztek_landing_post_types() {
	return array(
		'triztek_service'  => array(
			'slug'     => 'services',
			'plural'   => __( 'Services', 'triztek' ),
			'singular' => __( 'Service', 'triztek' ),
			'icon'     => 'dashicons-admin-tools',
		),
		'triztek_solution' => array(
			'slug'     => 'solutions',
			'plural'   => __( 'Solutions', 'triztek' ),
			'singular' => __( 'Solution', 'triztek' ),
			'icon'     => 'dashicons-cloud',
		),
		'triztek_industry' => array(
			'slug'     => 'industries',
			'plural'   => __( 'Industries', 'triztek' ),
			'singular' => __( 'Industry', 'triztek' ),
			'icon'     => 'dashicons-building',
		),
	);
}

/**
 * Registers the Services, Solutions and Industries post types.
 */
function triztek_register_landing_post_types() {
	foreach ( triztek_landing_post_types() as $type => $settings ) {
		register_post_type(
			$type,
			array(
				'labels'        => array(
					'name'          => $settings['plural'],
					'singular_name' => $settings['singular'],
					/* translators: %s: Service, Solution or Industry. */
					'add_new_item'  => sprintf( __( 'Add New %s', 'triztek' ), $settings['singular'] ),
					/* translators: %s: Service, Solution or Industry. */
					'edit_item'     => sprintf( __( 'Edit %s', 'triztek' ), $settings['singular'] ),
					/* translators: %s: Services, Solutions or Industries. */
					'all_items'     => sprintf( __( 'All %s', 'triztek' ), $settings['plural'] ),
				),
				'public'        => true,
				'has_archive'   => $settings['slug'],
				'rewrite'       => array(
					'slug'       => $settings['slug'],
					'with_front' => false,
				),
				'menu_icon'     => $settings['icon'],
				'menu_position' => 21,
				'show_in_rest'  => true,
				// No content editor: each page is built from the custom fields below the title.
				'supports'      => array( 'title', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			)
		);
	}
}
add_action( 'init', 'triztek_register_landing_post_types' );

/**
 * Lists each post type's entries in menu order on its listing page, all on one page.
 *
 * @param WP_Query $query The main query.
 */
function triztek_order_landing_archives( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( array_keys( triztek_landing_post_types() ) ) ) {
		return;
	}

	$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
	$query->set( 'posts_per_page', -1 );
}
add_action( 'pre_get_posts', 'triztek_order_landing_archives' );

/**
 * Refreshes the permalinks when the theme is switched on, so /services/ and the rest work at once.
 */
function triztek_flush_landing_rewrites() {
	triztek_register_landing_post_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'triztek_flush_landing_rewrites' );
