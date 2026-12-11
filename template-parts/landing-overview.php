<?php
/**
 * Overview panel: a tinted box with a centered heading and text, or two columns when the second one is filled in.
 *
 * @package triztek
 */

$section = $args['section'];
$points  = array_filter( array_map( 'trim', explode( "\n", (string) $section['side_points'] ) ) );
$split   = '' !== (string) $section['side_heading'];
?>
<section class="landing-overview section container" aria-labelledby="<?php echo esc_attr( $args['id'] ); ?>-title">
	<div class="landing-overview__panel<?php echo $split ? ' landing-overview__panel--split' : ''; ?>">
		<div class="landing-overview__column">
			<h2 id="<?php echo esc_attr( $args['id'] ); ?>-title"><?php echo wp_kses_post( triztek_highlight( $section['heading'], $section['red'] ) ); ?></h2>
			<?php if ( $section['text'] ) : ?>
				<div class="landing-overview__text"><?php echo wp_kses_post( $section['text'] ); ?></div>
			<?php endif; ?>
		</div>

		<?php if ( $split ) : ?>
			<div class="landing-overview__column">
				<h2><?php echo wp_kses_post( triztek_highlight( $section['side_heading'], $section['side_red'] ) ); ?></h2>
				<?php if ( $points ) : ?>
					<ul class="landing-overview__points">
						<?php foreach ( $points as $point ) : ?>
							<li><?php echo esc_html( $point ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
