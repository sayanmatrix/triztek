<?php
/**
 * The listing page with every Industry.
 *
 * @package triztek
 */

get_header();
get_template_part( 'template-parts/landing-archive' );
get_template_part( 'template-parts/contact', null, array( 'post_id' => (int) get_option( 'page_on_front' ) ) );
get_footer();
