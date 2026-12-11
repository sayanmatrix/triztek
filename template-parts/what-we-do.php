<?php
/**
 * What We Do section: a list of services that open one at a time.
 *
 * @package triztek
 */

// Leaving the heading empty hides the section.
if ( ! get_field( 'what_we_do_heading' ) ) {
	return;
}

$services = get_field( 'what_we_do_services' );
?>
<section class="what-we-do section container" aria-labelledby="what-we-do-title">
	<?php get_template_part( 'template-parts/section-header', null, array( 'section' => 'what_we_do' ) ); ?>

	<?php if ( $services ) : ?>
		<div class="services">
			<?php foreach ( $services as $number => $service ) : ?>
				<details class="services__item" name="services"<?php echo 0 === $number ? ' open' : ''; ?>>
					<summary><h3><?php echo esc_html( $service['title'] ); ?></h3></summary>
					<div class="services__text"><?php echo wp_kses_post( $service['text'] ); ?></div>
					<div class="services__media">
						<?php
						echo wp_get_attachment_image(
							$service['image'],
							'full',
							false,
							array(
								'sizes'   => '(min-width: 1024px) 50vw, 90vw',
								'loading' => 'lazy',
							)
						);

						triztek_link( $service['link'], 'button' );
						?>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
