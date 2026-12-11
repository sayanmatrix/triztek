<?php
/**
 * Home page.
 *
 * @package triztek
 */

get_header();

// Each section is a file in template-parts/, loaded here in page order.
get_template_part( 'template-parts/hero' );
get_template_part( 'template-parts/stats' );
get_template_part( 'template-parts/why-sap' );
get_template_part( 'template-parts/what-we-do' );
get_template_part( 'template-parts/why-us' );
get_template_part( 'template-parts/industries' );
get_template_part( 'template-parts/blog' );
get_template_part( 'template-parts/testimonials' );
get_template_part( 'template-parts/contact' );

get_footer();
