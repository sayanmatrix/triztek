<?php
/**
 * About Us page: who Triz Tech is, with a phone number and a button.
 *
 * @package triztek
 */

$text = get_field( 'about_us_statement_text' );

// Leaving the main text empty hides the section.
if ( ! $text ) {
	return;
}

$images   = get_theme_file_uri( 'assets/images' );
$phone    = get_field( 'phone', 'option' );
$examples = get_field( 'about_us_statement_examples' );
$more     = get_field( 'about_us_statement_more' );
?>
<section class="about-us-statement section container" aria-label="<?php esc_attr_e( 'Who we are', 'triztek' ); ?>">
	<?php if ( $examples ) : ?>
		<ul class="about-us-statement__examples">
			<?php foreach ( $examples as $example ) : ?>
				<li><img src="<?php echo esc_url( "{$images}/icon-{$example['icon']}.svg" ); ?>" alt="" width="20" height="20"><?php echo esc_html( $example['text'] ); ?></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<p class="about-us-statement__text"><?php echo esc_html( $text ); ?></p>

	<?php if ( $more ) : ?>
		<p class="about-us-statement__more"><?php echo esc_html( $more ); ?></p>
	<?php endif; ?>

	<div class="about-us-statement__actions">
		<?php if ( $phone ) : ?>
			<div class="phone-pill">
				<a class="phone-pill__link" href="<?php echo esc_url( triztek_phone_url( $phone ) ); ?>">
					<img src="<?php echo esc_url( $images . '/icon-call.svg' ); ?>" alt="" width="34" height="34">
					<span><?php echo esc_html( get_field( 'about_us_statement_phone_label' ) ); ?> <strong><?php echo esc_html( $phone ); ?></strong></span>
				</a>
				<button class="phone-pill__copy" type="button" data-copy="<?php echo esc_attr( $phone ); ?>" data-copied="<?php esc_attr_e( 'Copied', 'triztek' ); ?>">
					<img src="<?php echo esc_url( $images . '/icon-copy.svg' ); ?>" alt="" width="20" height="20">
					<span aria-live="polite"><?php esc_html_e( 'Copy', 'triztek' ); ?></span>
				</button>
			</div>
		<?php endif; ?>

		<?php triztek_link( get_field( 'about_us_statement_button' ), 'button button--red' ); ?>
	</div>
</section>
