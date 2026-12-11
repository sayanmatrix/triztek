<?php
/**
 * Article page: other articles to read next.
 *
 * @package triztek
 */

$articles = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_queried_object_id() ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

if ( ! $articles->have_posts() ) {
	return;
}

$blogs_page = (int) get_option( 'page_for_posts' );
?>
<section class="blogs-more section container" aria-labelledby="blogs-more-title">
	<div class="section-top">
		<div class="section-header section-header--left">
			<h2 id="blogs-more-title"><?php esc_html_e( 'More Articles', 'triztek' ); ?></h2>
		</div>

		<?php if ( $blogs_page ) : ?>
			<a class="blog__all" href="<?php echo esc_url( get_permalink( $blogs_page ) ); ?>"><?php esc_html_e( 'View All Articles', 'triztek' ); ?></a>
		<?php endif; ?>
	</div>

	<ul class="blog__list">
		<?php
		while ( $articles->have_posts() ) {
			$articles->the_post();
			get_template_part( 'template-parts/post-card' );
		}

		wp_reset_postdata();
		?>
	</ul>
</section>
