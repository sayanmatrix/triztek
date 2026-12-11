<?php
/**
 * Template Name: Services
 *
 * Services page. A placeholder until the page is built from its Figma frame: it shows the
 * page title and content so the page exists and can be screenshotted. Replace the body
 * with get_template_part() calls for the Services sections, as front-page.php does.
 *
 * @package triztek
 */

get_header();

while ( have_posts() ) {
	the_post();
	?>
	<section class="page-placeholder container">
		<h1><?php echo wp_kses_post( get_the_title() ); ?></h1>
		<?php the_content(); ?>
	</section>
	<?php
}

get_footer();
