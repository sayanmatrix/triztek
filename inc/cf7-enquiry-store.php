<?php
/**
 * Contact Form 7 → Enquiries.
 *
 * Stores each "Enquiry" submission as a triztek_enquiry post (same fields, columns and
 * emailed flag as the original form) and adds the "at least seven digits" mobile check.
 *
 * The triztek_enquiry post type, its admin columns and the saved-enquiry field group are
 * still registered in inc/enquiries.php; this file only feeds them from Contact Form 7.
 *
 * @package triztek
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remembers the enquiry post created for the current submission, so the mail-result hooks
 * can flag whether it was emailed. Pass an ID to store it; call with no argument to read it.
 *
 * @param int|null $set Post ID to store, or null to read the stored one.
 * @return int
 */
function triztek_cf7_current_enquiry( $set = null ) {
	static $id = 0;

	if ( null !== $set ) {
		$id = (int) $set;
	}

	return $id;
}

/**
 * Saves an "Enquiry" submission as a triztek_enquiry post before the email is sent, so
 * nothing is lost if the email fails. Spam (caught by the honeypot) and failed validation
 * never reach this hook, so they are dropped as before.
 *
 * @param WPCF7_ContactForm $contact_form The submitted form.
 * @param bool              $abort        Whether sending is being aborted (unused).
 * @param WPCF7_Submission  $submission   The submission.
 */
function triztek_cf7_store_enquiry( $contact_form, $abort, $submission ) {
	// Matched by title so it stays correct across environments (the form ID differs per site).
	if ( 'Enquiry' !== $contact_form->title() ) {
		return;
	}

	$data = $submission->get_posted_data();

	$clean = static function ( $key, $max, $textarea = false ) use ( $data ) {
		$raw = isset( $data[ $key ] ) ? $data[ $key ] : '';

		if ( is_array( $raw ) ) {
			$raw = implode( ', ', $raw );
		}

		$raw = $textarea ? sanitize_textarea_field( (string) $raw ) : sanitize_text_field( (string) $raw );

		return mb_substr( $raw, 0, $max );
	};

	$meta = array(
		'first_name' => $clean( 'first_name', 200 ),
		'company'    => $clean( 'company', 200 ),
		'email'      => $clean( 'email', 200 ),
		'phone'      => $clean( 'phone', 200 ),
		'industry'   => $clean( 'industry', 200 ),
		'message'    => $clean( 'message', 5000, true ),
	);

	$title = implode( ', ', array_filter( array( $meta['first_name'], $meta['company'] ) ) );

	$id = wp_insert_post(
		wp_slash(
			array(
				'post_type'   => 'triztek_enquiry',
				'post_status' => 'publish',
				'post_title'  => $title,
				'meta_input'  => array_merge( $meta, array( 'emailed' => 0 ) ),
			)
		)
	);

	if ( $id && ! is_wp_error( $id ) ) {
		triztek_cf7_current_enquiry( $id );
	}
}
add_action( 'wpcf7_before_send_mail', 'triztek_cf7_store_enquiry', 10, 3 );

/**
 * Flags the stored enquiry as emailed (or not) once Contact Form 7 reports the mail result.
 *
 * While mail is skipped (skip_mail: on, until Phase 8) CF7 reports submissions as "sent",
 * so this reads 1; it reflects real sending once mail is turned on.
 *
 * @param int $emailed 1 if the mail was sent, 0 if it failed.
 */
function triztek_cf7_flag_emailed( $emailed ) {
	$id = triztek_cf7_current_enquiry();

	if ( $id ) {
		update_post_meta( $id, 'emailed', (int) $emailed );
	}
}

/**
 * Marks the current enquiry as emailed.
 */
function triztek_cf7_mark_emailed() {
	triztek_cf7_flag_emailed( 1 );
}
add_action( 'wpcf7_mail_sent', 'triztek_cf7_mark_emailed' );

/**
 * Marks the current enquiry as not emailed.
 */
function triztek_cf7_mark_not_emailed() {
	triztek_cf7_flag_emailed( 0 );
}
add_action( 'wpcf7_mail_failed', 'triztek_cf7_mark_not_emailed' );

/**
 * Requires the mobile number to carry at least seven digits, however it is written — the
 * same rule the original form used. Empty values are left to the field's own "required" rule.
 *
 * @param WPCF7_Validation $result Validation result.
 * @param WPCF7_FormTag    $tag    The form tag being validated.
 * @return WPCF7_Validation
 */
function triztek_cf7_validate_phone( $result, $tag ) {
	if ( 'phone' !== $tag->name ) {
		return $result;
	}

	$value = function_exists( 'wpcf7_superglobal_post' )
		? (string) wpcf7_superglobal_post( $tag->name )
		: ( isset( $_POST[ $tag->name ] ) ? sanitize_text_field( wp_unslash( $_POST[ $tag->name ] ) ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification.Missing

	if ( '' !== $value && strlen( preg_replace( '/\D/', '', $value ) ) < 7 ) {
		$result->invalidate( $tag, __( 'Please enter a valid mobile number.', 'triztek' ) );
	}

	return $result;
}
add_filter( 'wpcf7_validate_tel', 'triztek_cf7_validate_phone', 20, 2 );
add_filter( 'wpcf7_validate_tel*', 'triztek_cf7_validate_phone', 20, 2 );
