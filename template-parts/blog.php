<?php
/**
 * Latest blog articles section.
 *
 * @package triztek
 */

$articles = new WP_Query(
	array(
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

// The section is hidden if there are no articles, or if its heading is empty.
if ( ! $articles->have_posts() || ! get_field( 'blog_heading' ) ) {
	return;
}
?>
<section class="blog section container" aria-labelledby="blog-title">
	<div class="section-top">
		<?php
		get_template_part(
			'template-parts/section-header',
			null,
			array(
				'section' => 'blog',
				'class'   => 'section-header--left',
			)
		);

		triztek_link( get_field( 'blog_link' ), 'blog__all' );
		?>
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
