<?php
/**
 * A whole Service, Solution, Industry or Service Area page: banner, the sections the editor added,
 * then the home page's enquiry form.
 *
 * @package triztek
 */

get_header();

while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/landing-hero' );
	get_template_part( 'template-parts/landing-sections' );
}

get_template_part( 'template-parts/contact', null, array( 'post_id' => (int) get_option( 'page_on_front' ) ) );

get_footer();
