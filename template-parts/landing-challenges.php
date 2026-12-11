<?php
/**
 * Challenges: a heading and a list of points with arrows, text below them, and an image on the right.
 *
 * @package triztek
 */

$section = $args['section'];
$points  = array_filter( array_map( 'trim', explode( "\n", (string) $section['points'] ) ) );
?>
<section class="landing-challenges section container" aria-labelledby="<?php echo esc_attr( $args['id'] ); ?>-title">
	<div class="landing-challenges__text">
		<h2 id="<?php echo esc_attr( $args['id'] ); ?>-title"><?php echo wp_kses_post( triztek_highlight( $section['heading'], $section['red'] ) ); ?></h2>

		<?php if ( $points ) : ?>
			<ul class="landing-challenges__points">
				<?php foreach ( $points as $point ) : ?>
					<li><?php echo esc_html( $point ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( $section['text'] ) : ?>
			<div class="landing-challenges__more"><?php echo wp_kses_post( $section['text'] ); ?></div>
		<?php endif; ?>
	</div>

	<?php
	echo wp_get_attachment_image(
		$section['image'],
		'full',
		false,
		array(
			'class'   => 'landing-challenges__image',
			'sizes'   => '(min-width: 1024px) 45vw, 90vw',
			'loading' => 'lazy',
		)
	);
	?>
</section>
