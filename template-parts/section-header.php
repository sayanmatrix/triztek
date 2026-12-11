<?php
/**
 * Tag, heading and intro at the top of a section.
 *
 * Needs the start of the section's field names. Can also take an extra class, and the part of the heading to show in red. For example:
 * get_template_part( 'template-parts/section-header', null, array( 'section' => 'why_us', 'class' => 'section-header--left' ) );
 *
 * @package triztek
 */

$section = $args['section'];
$class   = trim( 'section-header ' . ( $args['class'] ?? '' ) );
$tag     = get_field( "{$section}_tag" );
$heading = triztek_highlight( get_field( "{$section}_heading" ), $args['red'] ?? '' );
$intro   = get_field( "{$section}_intro" );
?>
<div class="<?php echo esc_attr( $class ); ?>">
	<?php if ( $tag ) : ?>
		<p class="tag"><?php echo esc_html( $tag ); ?></p>
	<?php endif; ?>

	<h2 id="<?php echo esc_attr( str_replace( '_', '-', $section ) ); ?>-title"><?php echo wp_kses_post( $heading ); ?></h2>

	<?php if ( $intro ) : ?>
		<div><?php echo wp_kses_post( $intro ); ?></div>
	<?php endif; ?>
</div>
