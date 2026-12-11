<?php
/**
 * Blogs page: the articles, and the page numbers below them.
 *
 * @package triztek
 */

global $wp_query;
?>
<section class="blogs-list section container" aria-labelledby="blogs-list-title">
	<h2 class="screen-reader-text" id="blogs-list-title"><?php esc_html_e( 'Articles', 'triztek' ); ?></h2>

	<?php if ( have_posts() ) : ?>
		<ul class="blog__list">
			<?php
			while ( have_posts() ) {
				the_post();

				// The first row is on screen straight away, so its photos load first.
				get_template_part( 'template-parts/post-card', null, array( 'loading' => $wp_query->current_post < 3 ? 'eager' : 'lazy' ) );
			}
			?>
		</ul>

		<?php get_template_part( 'template-parts/blogs-pagination' ); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'There are no articles yet.', 'triztek' ); ?></p>
	<?php endif; ?>
</section>
