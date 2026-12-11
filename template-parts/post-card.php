<?php
/**
 * Article card. Use inside the loop, in a list.
 *
 * Photos load as they come near the screen, unless it is given array( 'loading' => 'eager' ).
 *
 * @package triztek
 */

?>
<li class="post-card">
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="post-card__photo">
			<?php
			the_post_thumbnail(
				'large',
				array(
					'sizes'   => '(min-width: 1024px) 30vw, (min-width: 640px) 40vw, 90vw',
					'loading' => $args['loading'] ?? 'lazy',
				)
			);
			?>
		</div>
	<?php endif; ?>
	<div class="post-card__text">
		<time class="post-card__date" datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		<h3 class="card-title"><a class="card-link" href="<?php echo esc_url( get_permalink() ); ?>"><?php echo wp_kses_post( get_the_title() ); ?></a></h3>
		<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) ); ?></p>
		<p class="post-card__more" aria-hidden="true"><?php esc_html_e( 'Read more', 'triztek' ); ?></p>
	</div>
</li>
