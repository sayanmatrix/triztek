<?php
/**
 * Dark panel: a heading above a blue gradient box of items with icons, and an image on the right.
 *
 * @package triztek
 */

$section = $args['section'];
$items   = $section['items'];
?>
<section class="landing-panel section container" aria-labelledby="<?php echo esc_attr( $args['id'] ); ?>-title">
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

	<div class="landing-panel__box<?php echo $section['image'] ? ' landing-panel__box--image' : ''; ?>">
		<?php if ( $items ) : ?>
			<ul class="landing-panel__items">
				<?php foreach ( $items as $item ) : ?>
					<li>
						<?php echo wp_get_attachment_image( $item['icon'], 'thumbnail', false, array( 'class' => 'landing-panel__icon', 'alt' => '', 'loading' => 'lazy' ) ); ?>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<?php if ( $item['text'] ) : ?>
							<p><?php echo esc_html( $item['text'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php
		echo wp_get_attachment_image(
			$section['image'],
			'full',
			false,
			array(
				'class'   => 'landing-panel__image',
				'sizes'   => '(min-width: 1024px) 35vw, 90vw',
				'loading' => 'lazy',
			)
		);
		?>
	</div>
</section>
