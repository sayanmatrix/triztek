<?php
/**
 * Article page.
 *
 * @package triztek
 */

get_header();

while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/blogs-article' );
}

get_template_part( 'template-parts/blogs-more' );

get_footer();
