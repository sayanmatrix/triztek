<?php
/**
 * Newsletter: registers the Subscribers post type and stores Contact Form 7 subscriptions.
 *
 * @package triztek
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds a Subscribers list to the admin menu.
 */
function triztek_register_subscribers() {
	register_post_type(
		'triztek_subscriber',
		array(
			'labels'          => array(
				'name'               => __( 'Subscribers', 'triztek' ),
				'singular_name'      => __( 'Subscriber', 'triztek' ),
				'edit_item'          => __( 'Subscriber', 'triztek' ),
				'search_items'       => __( 'Search subscribers', 'triztek' ),
				'not_found'          => __( 'No subscribers yet.', 'triztek' ),
				'not_found_in_trash' => __( 'No subscribers in the trash.', 'triztek' ),
			),
			'public'          => false, // Never shown on the site.
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-groups',
			'menu_position'   => 27,
			'supports'        => array( 'title' ),
			'capability_type' => 'page', // Only editors and administrators can see them.
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'triztek_register_subscribers' );

/**
 * Saves a "Newsletter" Contact Form 7 submission as a de-duplicated triztek_subscriber post.
 * Spam caught by the honeypot never reaches this hook, so it is dropped as before.
 *
 * @param WPCF7_ContactForm $contact_form The submitted form.
 * @param bool              $abort        Whether sending is being aborted (unused).
 * @param WPCF7_Submission  $submission   The submission.
 */
function triztek_cf7_store_subscriber( $contact_form, $abort, $submission ) {
	if ( 'Newsletter' !== $contact_form->title() ) {
		return;
	}

	$data  = $submission->get_posted_data();
	$value = isset( $data['email'] ) ? ( is_array( $data['email'] ) ? reset( $data['email'] ) : $data['email'] ) : '';
	$email = sanitize_email( (string) $value );

	if ( ! is_email( $email ) ) {
		return;
	}

	$email = strtolower( $email );

	$existing = get_posts(
		array(
			'post_type'   => 'triztek_subscriber',
			'title'       => $email,
			'numberposts' => 1,
			'post_status' => 'any',
		)
	);

	if ( $existing ) {
		return; // Already subscribed.
	}

	wp_insert_post(
		wp_slash(
			array(
				'post_type'   => 'triztek_subscriber',
				'post_status' => 'publish',
				'post_title'  => $email,
			)
		)
	);
}
add_action( 'wpcf7_before_send_mail', 'triztek_cf7_store_subscriber', 10, 3 );
