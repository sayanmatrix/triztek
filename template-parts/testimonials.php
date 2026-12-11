<?php
/**
 * Testimonials section: one client story at a time.
 *
 * @package triztek
 */

$testimonials = get_field( 'testimonials_items' );
$button       = get_field( 'testimonials_button' );

// The section is hidden if there are no testimonials, or if its heading is empty.
if ( ! $testimonials || ! get_field( 'testimonials_heading' ) ) {
	return;
}
?>
<section class="testimonials section container" aria-labelledby="testimonials-title">
	<div class="section-top">
		<?php
		get_template_part(
			'template-parts/section-header',
			null,
			array(
				'section' => 'testimonials',
				'class'   => 'section-header--left',
			)
		);
		?>

		<div class="slider-arrows" hidden>
			<button type="button" aria-label="<?php esc_attr_e( 'Previous testimonial', 'triztek' ); ?>"></button>
			<button type="button" aria-label="<?php esc_attr_e( 'Next testimonial', 'triztek' ); ?>"></button>
		</div>
	</div>

	<ul class="slider">
		<?php foreach ( $testimonials as $testimonial ) : ?>
			<?php $poster = wp_get_attachment_image_url( $testimonial['photo'], 'large' ); ?>
			<li class="testimonial">
				<figure class="testimonial__text">
					<h3><?php echo esc_html( $testimonial['title'] ); ?></h3>
					<blockquote><?php echo wp_kses_post( $testimonial['quote'] ); ?></blockquote>
					<figcaption>
						<strong>— <?php echo esc_html( $testimonial['name'] . ( $testimonial['role'] ? ',' : '' ) ); ?></strong>
						<?php echo esc_html( $testimonial['role'] ); ?>
					</figcaption>
				</figure>

				<?php if ( $testimonial['video'] ) : ?>
					<?php /* translators: %s: name of the person in the video. */ ?>
					<video class="testimonial__photo" src="<?php echo esc_url( $testimonial['video'] ); ?>"<?php echo $poster ? ' poster="' . esc_url( $poster ) . '"' : ''; ?> aria-label="<?php echo esc_attr( sprintf( __( 'Video of %s', 'triztek' ), $testimonial['name'] ) ); ?>" controls playsinline preload="metadata"></video>
				<?php else : ?>
					<?php
					echo wp_get_attachment_image(
						$testimonial['photo'],
						'large',
						false,
						array(
							'class'   => 'testimonial__photo',
							'sizes'   => '(min-width: 1024px) 44vw, 85vw',
							'loading' => 'lazy',
						)
					);
					?>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>

	<?php if ( $button ) : ?>
		<p class="testimonials__more"><?php triztek_link( $button, 'button' ); ?></p>
	<?php endif; ?>
</section>
