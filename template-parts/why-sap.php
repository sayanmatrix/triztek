<?php
/**
 * Why Choose SAP Business One section.
 *
 * @package triztek
 */

// Leaving the heading empty hides the section.
if ( ! get_field( 'why_sap_heading' ) ) {
	return;
}

$images     = get_theme_file_uri( 'assets/images' );
$phone      = get_field( 'phone', 'option' );
$eyebrow    = get_field( 'why_sap_eyebrow' );
$subheading = get_field( 'why_sap_subheading' );
$note       = get_field( 'why_sap_note' );
$fact       = triztek_highlight( get_field( 'why_sap_fact_text' ), get_field( 'why_sap_fact_text_red' ) );
$figures    = get_field( 'why_sap_figures' );
$examples   = get_field( 'why_sap_examples' );
$statement  = triztek_highlight( get_field( 'why_sap_statement' ), get_field( 'why_sap_statement_red' ) );
$cards      = get_field( 'why_sap_cards' );
?>
<section class="why-sap section container" aria-labelledby="why-sap-title">
	<?php
	get_template_part(
		'template-parts/section-header',
		null,
		array(
			'section' => 'why_sap',
			'red'     => get_field( 'why_sap_heading_red' ),
		)
	);
	?>

	<?php if ( $subheading ) : ?>
		<div class="why-sap__subheader">
			<div>
				<?php if ( $eyebrow ) : ?>
					<p class="why-sap__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<h3 class="why-sap__subtitle"><?php echo esc_html( $subheading ); ?></h3>
			</div>
			<?php if ( $note ) : ?>
				<p><?php echo esc_html( $note ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $fact ) : ?>
		<div class="why-sap__fact">
			<?php
			echo wp_get_attachment_image(
				get_field( 'why_sap_fact_image' ),
				'full',
				false,
				array(
					'sizes'   => '(min-width: 1440px) 52vw, (min-width: 1024px) 42vw, 85vw',
					'loading' => 'lazy',
				)
			);
			?>

			<div>
				<h4 class="why-sap__fact-title"><?php echo esc_html( get_field( 'why_sap_fact_heading' ) ); ?></h4>
				<div class="why-sap__fact-text"><?php echo wp_kses_post( $fact ); ?></div>

				<?php if ( $figures ) : ?>
					<ul class="why-sap__figures">
						<?php foreach ( $figures as $figure ) : ?>
							<li><strong><?php echo esc_html( $figure['number'] ); ?></strong> <?php echo esc_html( $figure['label'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $statement ) : ?>
		<div class="why-sap__panel">
			<?php if ( $examples ) : ?>
				<ul class="why-sap__examples">
					<?php foreach ( $examples as $example ) : ?>
						<li><img src="<?php echo esc_url( "{$images}/icon-{$example['icon']}.svg" ); ?>" alt="" width="20" height="20"><?php echo esc_html( $example['text'] ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<div class="why-sap__statement"><?php echo wp_kses_post( $statement ); ?></div>

			<div class="why-sap__actions">
				<?php if ( $phone ) : ?>
					<div class="phone-pill">
						<a class="phone-pill__link" href="<?php echo esc_url( triztek_phone_url( $phone ) ); ?>">
							<img src="<?php echo esc_url( $images . '/icon-call.svg' ); ?>" alt="" width="34" height="34">
							<span><?php echo esc_html( get_field( 'why_sap_phone_label' ) ); ?> <strong><?php echo esc_html( $phone ); ?></strong></span>
						</a>
						<button class="phone-pill__copy" type="button" data-copy="<?php echo esc_attr( $phone ); ?>" data-copied="<?php esc_attr_e( 'Copied', 'triztek' ); ?>">
							<img src="<?php echo esc_url( $images . '/icon-copy.svg' ); ?>" alt="" width="20" height="20">
							<span aria-live="polite"><?php esc_html_e( 'Copy', 'triztek' ); ?></span>
						</button>
					</div>
				<?php endif; ?>

				<?php triztek_link( get_field( 'why_sap_button' ), 'button button--red' ); ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $cards ) : ?>
		<ul class="why-sap__cards">
			<?php foreach ( $cards as $card ) : ?>
				<li class="why-sap__card">
					<img src="<?php echo esc_url( "{$images}/icon-{$card['icon']}.svg" ); ?>" alt="" width="48" height="48">
					<h4 class="card-title"><?php echo esc_html( $card['title'] ); ?></h4>
					<p><?php echo esc_html( $card['text'] ); ?></p>
					<?php if ( $card['point'] ) : ?>
						<p class="why-sap__point"><?php echo esc_html( $card['point'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
