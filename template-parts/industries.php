<?php
/**
 * Industries section.
 *
 * @package triztek
 */

// Leaving the heading empty hides the section.
if ( ! get_field( 'industries_heading' ) ) {
	return;
}

$industries = get_field( 'industries_cards' );
?>
<section class="industries section" aria-labelledby="industries-title">
	<div class="container">
		<?php get_template_part( 'template-parts/section-header', null, array( 'section' => 'industries' ) ); ?>

		<?php if ( $industries ) : ?>
			<ul class="industries__list">
				<?php foreach ( $industries as $industry ) : ?>
					<li class="industry-card">
						<div class="industry-card__photo">
							<?php
							echo wp_get_attachment_image(
								$industry['photo'],
								'large',
								false,
								array(
									'sizes'   => '(min-width: 1024px) 20vw, (min-width: 640px) 42vw, 82vw',
									'loading' => 'lazy',
								)
							);
							?>
						</div>
						<div class="industry-card__text">
							<h3 class="card-title">
								<?php if ( $industry['link'] ) : ?>
									<a class="card-link" href="<?php echo esc_url( $industry['link'] ); ?>"><?php echo esc_html( $industry['title'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( $industry['title'] ); ?>
								<?php endif; ?>
							</h3>
							<p><?php echo esc_html( $industry['text'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
