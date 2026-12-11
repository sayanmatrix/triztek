<?php
/**
 * Benefits that open one at a time, with the open one's image on the right.
 *
 * Uses the same markup as the home page's What We Do list, so it shares its styles (what-we-do.css) and script.
 *
 * @package triztek
 */

$section = $args['section'];
$items   = $section['items'];
?>
<section class="landing-tabs section container" aria-labelledby="<?php echo esc_attr( $args['id'] ); ?>-title">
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
		<div class="services">
			<?php foreach ( $items as $number => $item ) : ?>
				<details class="services__item" name="<?php echo esc_attr( $args['id'] ); ?>"<?php echo 0 === $number ? ' open' : ''; ?>>
					<summary><h3><?php echo esc_html( $item['title'] ); ?></h3></summary>
					<div class="services__text"><?php echo wp_kses_post( $item['text'] ); ?></div>
					<div class="services__media">
						<?php
						echo wp_get_attachment_image(
							$item['image'],
							'full',
							false,
							array(
								'sizes'   => '(min-width: 1024px) 50vw, 90vw',
								'loading' => 'lazy',
							)
						);
						?>
					</div>
				</details>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
