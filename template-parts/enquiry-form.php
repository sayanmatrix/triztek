<?php
/**
 * Enquiry form.
 *
 * Renders the "Enquiry" Contact Form 7 form, used on the home page contact section and
 * the Contact Us page. What happens on submit — saving the triztek_enquiry post, the
 * phone-number check — is in inc/cf7-enquiry-store.php; the recipient, email and messages
 * are managed in the CF7 admin (Contact > Enquiry). The thank-you panel shown in place of
 * the form is in assets/js/main.js.
 *
 * @package triztek
 */

if ( ! shortcode_exists( 'contact-form-7' ) ) {
	return; // Contact Form 7 is not active.
}

// html_id keeps the #enquiry anchor; html_class applies the theme's form styles.
echo do_shortcode( '[contact-form-7 title="Enquiry" html_id="enquiry" html_class="contact-form"]' );
