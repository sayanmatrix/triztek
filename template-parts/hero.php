<?php
/**
 * Home page hero.
 *
 * @package triztek
 */

$tag     = get_field( 'hero_tag' );
$heading = triztek_highlight( get_field( 'hero_heading' ), get_field( 'hero_heading_red' ) );
$intro   = get_field( 'hero_intro' );
?>
<section class="hero" aria-labelledby="hero-title">
	<div class="hero__main container">
		<div class="hero__text">
			<?php if ( $tag ) : ?>
				<p class="tag"><?php echo esc_html( $tag ); ?></p>
			<?php endif; ?>

			<h1 class="hero__title" id="hero-title"><?php echo wp_kses_post( $heading ); ?></h1>

			<?php if ( $intro ) : ?>
				<p class="hero__intro"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>

			<div class="hero__buttons">
				<?php
				triztek_link( get_field( 'hero_button' ), 'button button--primary' );
				triztek_link( get_field( 'hero_button_2' ), 'button' );
				?>
			</div>
		</div>

		<?php
		echo wp_get_attachment_image(
			get_field( 'hero_image' ),
			'full',
			false,
			array(
				'class'         => 'hero__diagram',
				'sizes'         => '(min-width: 1024px) 42vw, 100vw',
				'fetchpriority' => 'high',
			)
		);
		?>
	</div>

	<?php get_template_part( 'template-parts/client-logos' ); ?>
</section>
