<?php
/**
 * Enquiries: registers the Enquiries post type and its admin list.
 *
 * Submissions are saved by Contact Form 7 — see inc/cf7-enquiry-store.php.
 *
 * @package triztek
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds an Enquiries list to the admin menu.
 */
function triztek_register_enquiries() {
	register_post_type(
		'triztek_enquiry',
		array(
			'labels'          => array(
				'name'               => __( 'Enquiries', 'triztek' ),
				'singular_name'      => __( 'Enquiry', 'triztek' ),
				'edit_item'          => __( 'Enquiry', 'triztek' ),
				'search_items'       => __( 'Search enquiries', 'triztek' ),
				'not_found'          => __( 'No enquiries yet.', 'triztek' ),
				'not_found_in_trash' => __( 'No enquiries in the trash.', 'triztek' ),
			),
			'public'          => false, // Never shown on the site.
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-email',
			'menu_position'   => 26,
			'supports'        => array( 'title' ),
			'capability_type' => 'page', // Only editors and administrators can see them.
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'triztek_register_enquiries' );

/**
 * Sets the columns of the Enquiries list.
 *
 * @param array $columns WordPress's usual columns.
 * @return array
 */
function triztek_enquiry_columns( $columns ) {
	return array(
		'cb'       => $columns['cb'],
		'title'    => __( 'Name', 'triztek' ),
		'email'    => __( 'Email', 'triztek' ),
		'phone'    => __( 'Mobile', 'triztek' ),
		'industry' => __( 'Industry', 'triztek' ),
		'date'     => $columns['date'],
	);
}
add_filter( 'manage_triztek_enquiry_posts_columns', 'triztek_enquiry_columns' );

/**
 * Fills in the columns of the Enquiries list.
 *
 * @param string $column  Column name.
 * @param int    $post_id Enquiry ID.
 */
function triztek_show_enquiry_column( $column, $post_id ) {
	echo esc_html( get_post_meta( $post_id, $column, true ) );
}
add_action( 'manage_triztek_enquiry_posts_custom_column', 'triztek_show_enquiry_column', 10, 2 );
