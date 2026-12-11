<?php
/**
 * Contact section: heading and enquiry form.
 *
 * @package triztek
 */

// Other pages can pass 'post_id' to show the home page's heading and intro.
$post_id = $args['post_id'] ?? false;

// Leaving the heading empty hides the section.
if ( ! get_field( 'contact_heading', $post_id ) ) {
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
			'post_id' => $post_id,
		)
	);

	get_template_part( 'template-parts/enquiry-form' );
	?>
</section>
