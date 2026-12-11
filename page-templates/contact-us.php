<?php
/**
 * Template Name: Contact Us
 *
 * Contact Us page: contact details, enquiry form and map.
 *
 * @package triztek
 */

get_header();

// Each section is a file in template-parts/, loaded here in page order.
get_template_part( 'template-parts/contact-us-hero' );
get_template_part( 'template-parts/contact-us-map' );

get_footer();
