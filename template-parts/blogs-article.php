<?php
/**
 * Article page: the article. Use inside the loop.
 *
 * @package triztek
 */

$blogs_page = (int) get_option( 'page_for_posts' );
?>
<article <?php post_class( 'article' ); ?>>
	<header class="article__header container">
		<?php if ( $blogs_page ) : ?>
			<a class="tag" href="<?php echo esc_url( get_permalink( $blogs_page ) ); ?>"><?php echo esc_html( get_the_title( $blogs_page ) ); ?></a>
		<?php endif; ?>

		<h1 class="article__title"><?php echo wp_kses_post( get_the_title() ); ?></h1>

		<time class="post-card__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="article__photo container">
			<?php
			the_post_thumbnail(
				'full',
				array(
					'sizes'         => '(min-width: 1024px) 52vw, 90vw',
					'loading'       => 'eager',
					'fetchpriority' => 'high',
				)
			);
			?>
		</div>
	<?php endif; ?>

	<div class="article__text container">
		<?php
		the_content();

		// Page numbers, for an article that is split up with page breaks.
		wp_link_pages(
			array(
				'before'   => '<nav class="pagination" aria-label="' . esc_attr__( 'Article pages', 'triztek' ) . '">',
				'after'    => '</nav>',
				'pagelink' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'triztek' ) . ' </span>%',
			)
		);
		?>
	</div>
</article>
