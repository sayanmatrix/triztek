<?php
/**
 * Template Name: About Us
 *
 * About Us page: who Triz Tech is, and why to choose them.
 *
 * @package triztek
 */

get_header();

// Each section is a file in template-parts/, loaded here in page order.
get_template_part( 'template-parts/about-us-hero' );
get_template_part( 'template-parts/about-us-statement' );
get_template_part( 'template-parts/why-us' );
get_template_part( 'template-parts/about-us-panel' );

get_footer();
