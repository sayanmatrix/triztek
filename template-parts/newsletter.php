<?php
/**
 * Newsletter form (Contact Form 7).
 *
 * The heading and text are edited in Site Settings; the email box and Subscribe button are the
 * "Newsletter" CF7 form. Subscribers are stored (de-duplicated) via inc/newsletter.php, and the
 * thank-you / error wording is managed under Contact > Newsletter > Messages.
 * Leaving the heading empty hides the whole block.
 *
 * @package triztek
 */

$heading = get_field( 'newsletter_heading', 'option' );
$text    = get_field( 'newsletter_text', 'option' );

// Leaving the heading empty hides the newsletter.
if ( ! $heading ) {
	return;
}
?>
<div class="newsletter" id="newsletter">
	<div>
		<h3 class="newsletter__title"><?php echo esc_html( $heading ); ?></h3>
		<?php if ( $text ) : ?>
			<p><?php echo esc_html( $text ); ?></p>
		<?php endif; ?>
	</div>

	<?php
	if ( shortcode_exists( 'contact-form-7' ) ) {
		echo do_shortcode( '[contact-form-7 title="Newsletter" html_class="newsletter__form"]' );
	}
	?>
</div>
