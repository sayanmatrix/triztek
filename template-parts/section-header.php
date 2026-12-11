<?php
/**
 * Tag, heading and intro at the top of a section.
 *
 * Needs the start of the section's field names. Can also take an extra class, and the part of the heading to show in red. For example:
 * get_template_part( 'template-parts/section-header', null, array( 'section' => 'why_us', 'class' => 'section-header--left' ) );
 *
 * Can also take 'post_id' to read the fields from another page, or 'values' (tag, heading, red, intro)
 * to show values that were already read, such as one row of a flexible content field. With 'values',
 * 'section' only names the heading's id.
 *
 * @package triztek
 */

$section = $args['section'];
$class   = trim( 'section-header ' . ( $args['class'] ?? '' ) );
$post_id = $args['post_id'] ?? false;
$values  = $args['values'] ?? array(
	'tag'     => get_field( "{$section}_tag", $post_id ),
	'heading' => get_field( "{$section}_heading", $post_id ),
	'red'     => $args['red'] ?? '',
	'intro'   => get_field( "{$section}_intro", $post_id ),
);
$tag     = $values['tag'] ?? '';
$heading = triztek_highlight( $values['heading'] ?? '', $values['red'] ?? '' );
$intro   = $values['intro'] ?? '';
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
