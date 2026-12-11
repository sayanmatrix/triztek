<?php
/**
 * Contact section: heading and enquiry form.
 *
 * @package triztek
 */

// Leaving the heading empty hides the section.
if ( ! get_field( 'contact_heading' ) ) {
	return;
}
?>
<section class="contact section container" aria-labelledby="contact-title">
	<?php
	get_template_part(
		'template-parts/section-header',
		null,
		array(
			'section' => 'contact',
			'class'   => 'section-header--left',
		)
	);

	get_template_part( 'template-parts/enquiry-form' );
	?>
</section>
