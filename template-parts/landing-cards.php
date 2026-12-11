<?php
/**
 * Cards with icons, three or four to a row, such as key benefits or modules.
 *
 * @package triztek
 */

$section = $args['section'];
$items   = $section['items'];
$columns = '4' === (string) $section['columns'] ? 4 : 3;
?>
<section class="landing-cards section container" aria-labelledby="<?php echo esc_attr( $args['id'] ); ?>-title">
	<?php
	get_template_part(
		'template-parts/section-header',
		null,
		array(
			'section' => $args['id'],
			'values'  => array(
				'tag'     => $section['tag'],
				'heading' => $section['heading'],
				'red'     => $section['red'],
				'intro'   => $section['intro'],
			),
		)
	);
	?>

	<?php if ( $items ) : ?>
		<ul class="landing-cards__list landing-cards__list--<?php echo esc_attr( $columns ); ?>">
			<?php foreach ( $items as $item ) : ?>
				<li class="landing-cards__card">
					<?php echo wp_get_attachment_image( $item['icon'], 'thumbnail', false, array( 'class' => 'landing-cards__icon', 'alt' => '', 'loading' => 'lazy' ) ); ?>
					<h3 class="card-title"><?php echo esc_html( $item['title'] ); ?></h3>
					<?php if ( $item['text'] ) : ?>
						<p><?php echo esc_html( $item['text'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
