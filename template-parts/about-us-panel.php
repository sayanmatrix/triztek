<?php
/**
 * About Us page: the closing message, on a tinted panel.
 *
 * @package triztek
 */

$heading = get_field( 'about_us_panel_heading' );

// Leaving the heading empty hides the section.
if ( ! $heading ) {
	return;
}

$heading_2 = get_field( 'about_us_panel_heading_2' );
?>
<section class="about-us-panel section container" aria-labelledby="about-us-panel-title">
	<div class="about-us-panel__column">
		<h2 id="about-us-panel-title"><?php echo esc_html( $heading ); ?></h2>
		<div class="about-us-panel__text"><?php echo wp_kses_post( get_field( 'about_us_panel_text' ) ); ?></div>
	</div>

	<?php if ( $heading_2 ) : ?>
		<div class="about-us-panel__column">
			<h2><?php echo esc_html( $heading_2 ); ?></h2>
			<div class="about-us-panel__text"><?php echo wp_kses_post( get_field( 'about_us_panel_text_2' ) ); ?></div>
		</div>
	<?php endif; ?>
</section>
