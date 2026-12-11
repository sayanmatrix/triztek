<?php
/**
 * A centered tag, heading and text, with no box around it.
 *
 * @package triztek
 */

$section = $args['section'];
?>
<section class="landing-text section container" aria-labelledby="<?php echo esc_attr( $args['id'] ); ?>-title">
	<?php
	get_template_part(
		'template-parts/section-header',
		null,
		array(
			'section' => $args['id'],
			'class'   => 'landing-text__header',
			'values'  => array(
				'tag'     => $section['tag'],
				'heading' => $section['heading'],
				'red'     => $section['red'],
				'intro'   => $section['intro'],
			),
		)
	);
	?>
</section>
