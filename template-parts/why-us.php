<?php
/**
 * Why Choose Us section.
 *
 * @package triztek
 */

// Leaving the heading empty hides the section.
if ( ! get_field( 'why_us_heading' ) ) {
	return;
}

$images  = get_theme_file_uri( 'assets/images' );
$reasons = get_field( 'why_us_reasons' );
?>
<section class="why-us section container" aria-labelledby="why-us-title">
	<div>
		<?php
		get_template_part(
			'template-parts/section-header',
			null,
			array(
				'section' => 'why_us',
				'class'   => 'section-header--left',
			)
		);

		triztek_link( get_field( 'why_us_button' ), 'button why-us__button' );
		?>
	</div>

	<?php if ( $reasons ) : ?>
		<ul class="why-us__list">
			<?php foreach ( $reasons as $reason ) : ?>
				<li>
					<div class="why-us__icon"><img src="<?php echo esc_url( "{$images}/icon-{$reason['icon']}.svg" ); ?>" alt=""></div>
					<h3 class="card-title"><?php echo esc_html( $reason['title'] ); ?></h3>
					<p><?php echo esc_html( $reason['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
