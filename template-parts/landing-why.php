<?php
/**
 * Why choose us: heading on the left and reasons with red icon tiles.
 *
 * Uses the same markup as the home page's Why Choose Us section, so it shares its styles (why-us.css).
 *
 * @package triztek
 */

$section = $args['section'];
$items   = $section['items'];
$images  = get_theme_file_uri( 'assets/images' );
?>
<section class="why-us section container" aria-labelledby="<?php echo esc_attr( $args['id'] ); ?>-title">
	<div>
		<?php
		get_template_part(
			'template-parts/section-header',
			null,
			array(
				'section' => $args['id'],
				'class'   => 'section-header--left',
				'values'  => array(
					'tag'     => $section['tag'],
					'heading' => $section['heading'],
					'red'     => $section['red'],
					'intro'   => $section['intro'],
				),
			)
		);

		triztek_link( $section['button'], 'button why-us__button' );
		?>
	</div>

	<?php if ( $items ) : ?>
		<ul class="why-us__list">
			<?php foreach ( $items as $item ) : ?>
				<li>
					<div class="why-us__icon"><img src="<?php echo esc_url( "{$images}/icon-{$item['icon']}.svg" ); ?>" alt=""></div>
					<h3 class="card-title"><?php echo esc_html( $item['title'] ); ?></h3>
					<?php if ( $item['text'] ) : ?>
						<p><?php echo esc_html( $item['text'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
