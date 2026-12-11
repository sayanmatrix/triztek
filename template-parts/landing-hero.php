<?php
/**
 * Banner at the top of a Service, Solution, Industry or Service Area page.
 *
 * @package triztek
 */

$heading = get_field( 'landing_hero_heading' );
$heading = $heading ? $heading : get_the_title();
$tag     = get_field( 'landing_hero_tag' );
$intro   = get_field( 'landing_hero_intro' );
?>
<section class="landing-hero" aria-labelledby="landing-hero-title">
	<div class="landing-hero__main container">
		<div class="landing-hero__text">
			<?php if ( $tag ) : ?>
				<p class="tag"><?php echo esc_html( $tag ); ?></p>
			<?php endif; ?>

			<h1 class="landing-hero__title" id="landing-hero-title"><?php echo wp_kses_post( triztek_highlight( $heading, get_field( 'landing_hero_red' ) ) ); ?></h1>

			<?php if ( $intro ) : ?>
				<p class="landing-hero__intro"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>

			<?php triztek_link( get_field( 'landing_hero_button' ), 'button button--primary landing-hero__button' ); ?>
		</div>

		<?php
		echo wp_get_attachment_image(
			get_field( 'landing_hero_image' ),
			'full',
			false,
			array(
				'class'         => 'landing-hero__image',
				'sizes'         => '(min-width: 1024px) 46vw, 90vw',
				'fetchpriority' => 'high',
			)
		);
		?>
	</div>
</section>
