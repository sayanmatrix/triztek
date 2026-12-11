<?php
/**
 * About Us page: heading, image and the stats band.
 *
 * @package triztek
 */

$heading = get_field( 'about_us_hero_heading' );

// The heading is required, so this only hides the section if it was emptied some other way.
if ( ! $heading ) {
	return;
}

$tag   = get_field( 'about_us_hero_tag' );
$intro = get_field( 'about_us_hero_intro' );
?>
<section class="about-us-hero" aria-labelledby="about-us-hero-title">
	<div class="about-us-hero__main container">
		<div class="about-us-hero__text">
			<?php if ( $tag ) : ?>
				<p class="tag"><?php echo esc_html( $tag ); ?></p>
			<?php endif; ?>

			<h1 class="about-us-hero__title" id="about-us-hero-title"><?php echo esc_html( $heading ); ?></h1>

			<?php if ( $intro ) : ?>
				<p class="about-us-hero__intro"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</div>

		<?php
		echo wp_get_attachment_image(
			get_field( 'about_us_hero_image' ),
			'full',
			false,
			array(
				'class'         => 'about-us-hero__image',
				'sizes'         => '(min-width: 1024px) 42vw, 90vw',
				'fetchpriority' => 'high',
			)
		);
		?>
	</div>

	<?php get_template_part( 'template-parts/stats' ); ?>
</section>
