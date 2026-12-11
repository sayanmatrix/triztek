<?php
/**
 * Blogs page: heading.
 *
 * @package triztek
 */

// On the Blogs page, WordPress is looking at the articles, so the fields have to be asked for by the page's ID.
$blogs_page = (int) get_option( 'page_for_posts' );
$heading    = get_field( 'blogs_hero_heading', $blogs_page );

// The heading is required, so this only hides the section if it was emptied some other way.
if ( ! $heading ) {
	return;
}

$tag     = get_field( 'blogs_hero_tag', $blogs_page );
$heading = triztek_highlight( $heading, get_field( 'blogs_hero_heading_red', $blogs_page ) );
$intro   = get_field( 'blogs_hero_intro', $blogs_page );
?>
<section class="blogs-hero container" aria-labelledby="blogs-hero-title">
	<?php if ( $tag ) : ?>
		<p class="tag"><?php echo esc_html( $tag ); ?></p>
	<?php endif; ?>

	<h1 class="blogs-hero__title" id="blogs-hero-title"><?php echo wp_kses_post( $heading ); ?></h1>

	<?php if ( $intro ) : ?>
		<p class="blogs-hero__intro"><?php echo esc_html( $intro ); ?></p>
	<?php endif; ?>
</section>
