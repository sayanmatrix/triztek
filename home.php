<?php
/**
 * Blogs page: every article, newest first, a page at a time.
 *
 * WordPress uses this for the Posts page chosen under Settings > Reading, which also sets how many articles fit on a page.
 *
 * @package triztek
 */

get_header();

// Each section is a file in template-parts/, loaded here in page order.
get_template_part( 'template-parts/blogs-hero' );
get_template_part( 'template-parts/blogs-list' );

get_footer();
