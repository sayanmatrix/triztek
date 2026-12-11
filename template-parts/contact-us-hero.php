<?php
/**
 * Contact Us page: heading, contact details and the enquiry form.
 *
 * @package triztek
 */

$heading = get_field( 'contact_us_hero_heading' );

// The heading is required, so this only hides the section if it was emptied some other way.
if ( ! $heading ) {
	return;
}

$tag     = get_field( 'contact_us_hero_tag' );
$intro   = get_field( 'contact_us_hero_intro' );
$address = get_field( 'contact_us_hero_address' );
$phone   = get_field( 'contact_us_hero_phone' );
$email   = get_field( 'contact_us_hero_email' );
?>
<section class="contact-us-hero" aria-labelledby="contact-us-hero-title">
	<div class="contact-us-hero__main container">
		<div class="contact-us-hero__text">
			<?php if ( $tag ) : ?>
				<p class="tag"><?php echo esc_html( $tag ); ?></p>
			<?php endif; ?>

			<h1 class="contact-us-hero__title" id="contact-us-hero-title"><?php echo esc_html( $heading ); ?></h1>

			<?php if ( $intro ) : ?>
				<p class="contact-us-hero__intro"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>

			<?php if ( $address || $phone || $email ) : ?>
				<div class="contact-us-hero__details">
					<?php if ( $address ) : ?>
						<div>
							<h2 class="card-title"><?php esc_html_e( 'Address', 'triztek' ); ?></h2>
							<p><?php echo wp_kses_post( $address ); ?></p>
						</div>
					<?php endif; ?>

					<?php if ( $phone ) : ?>
						<div>
							<h2 class="card-title"><?php esc_html_e( 'Call Us', 'triztek' ); ?></h2>
							<p class="contact-us-hero__phone"><a href="<?php echo esc_url( triztek_phone_url( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
						</div>
					<?php endif; ?>

					<?php if ( $email ) : ?>
						<div>
							<h2 class="card-title"><?php esc_html_e( 'Email Us', 'triztek' ); ?></h2>
							<p><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a></p>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'template-parts/enquiry-form' ); ?>
	</div>
</section>
