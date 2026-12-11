<?php
/**
 * Site footer.
 *
 * The links are edited under Appearance > Menus, and everything else under Site Settings.
 *
 * @package triztek
 */

$images   = get_theme_file_uri( 'assets/images' );
$logo     = get_field( 'footer_logo', 'option' );
$title    = get_field( 'footer_title', 'option' );
$address  = get_field( 'footer_address', 'option' );
$phone    = get_field( 'footer_phone', 'option' );
$email    = get_field( 'footer_email', 'option' );
$whatsapp = get_field( 'whatsapp', 'option' );

// Icons without a link are left out.
$social = array_filter(
	array(
		'Facebook'  => get_field( 'social_facebook', 'option' ),
		'X'         => get_field( 'social_x', 'option' ),
		'LinkedIn'  => get_field( 'social_linkedin', 'option' ),
		'Instagram' => get_field( 'social_instagram', 'option' ),
		'WhatsApp'  => $whatsapp ? triztek_whatsapp_url( $whatsapp ) : '',
	)
);
?>
<footer class="site-footer">
	<div class="container">
		<div class="site-footer__top">
			<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( $logo ) : ?>
					<?php
					echo wp_get_attachment_image(
						$logo,
						'medium',
						false,
						array(
							'alt'     => get_bloginfo( 'name' ),
							'loading' => 'lazy',
						)
					);
					?>
				<?php else : ?>
					<img src="<?php echo esc_url( $images . '/logo-white.svg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="174" height="80" loading="lazy">
				<?php endif; ?>
			</a>

			<?php if ( $title ) : ?>
				<h2 class="site-footer__title"><?php echo esc_html( $title ); ?></h2>
			<?php endif; ?>

			<?php triztek_link( get_field( 'footer_button', 'option' ), 'button button--white' ); ?>
		</div>

		<div class="site-footer__columns">
			<ul class="site-footer__contact">
				<?php if ( $address ) : ?>
					<li>
						<img src="<?php echo esc_url( $images . '/footer-address.svg' ); ?>" alt="" width="58" height="58" loading="lazy">
						<div>
							<h3><?php esc_html_e( 'Address', 'triztek' ); ?></h3>
							<p><?php echo wp_kses_post( $address ); ?></p>
						</div>
					</li>
				<?php endif; ?>

				<?php if ( $phone ) : ?>
					<li>
						<img src="<?php echo esc_url( $images . '/footer-phone.svg' ); ?>" alt="" width="58" height="58" loading="lazy">
						<div>
							<h3><?php esc_html_e( 'Contact Us', 'triztek' ); ?></h3>
							<a class="site-footer__phone" href="<?php echo esc_url( triztek_phone_url( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
						</div>
					</li>
				<?php endif; ?>

				<?php if ( $email ) : ?>
					<li>
						<img src="<?php echo esc_url( $images . '/footer-email.svg' ); ?>" alt="" width="58" height="61" loading="lazy">
						<div>
							<h3><?php esc_html_e( 'Email', 'triztek' ); ?></h3>
							<a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
						</div>
					</li>
				<?php endif; ?>
			</ul>

			<?php foreach ( array( 'footer_1', 'footer_2', 'footer_3' ) as $location ) : ?>
				<?php if ( has_nav_menu( $location ) ) : ?>
					<nav class="site-footer__links" aria-label="<?php echo esc_attr( wp_get_nav_menu_name( $location ) ); ?>">
						<h3><?php echo esc_html( wp_get_nav_menu_name( $location ) ); ?></h3>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => $location,
								'container'      => false,
								'menu_class'     => 'site-footer__menu',
								'depth'          => 1,
							)
						);
						?>
					</nav>
				<?php endif; ?>
			<?php endforeach; ?>

			<?php get_template_part( 'template-parts/newsletter' ); ?>
		</div>

		<div class="site-footer__bottom">
			<p><?php echo esc_html( wp_date( 'Y' ) . ' ' . get_field( 'footer_copyright', 'option' ) ); ?></p>

			<?php
			if ( has_nav_menu( 'footer_bottom' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'footer_bottom',
						'container'      => false,
						'menu_class'     => 'site-footer__legal',
						'depth'          => 1,
					)
				);
			}
			?>

			<?php if ( $social ) : ?>
				<ul class="site-footer__social">
					<?php foreach ( $social as $name => $url ) : ?>
						<li>
							<a href="<?php echo esc_url( $url ); ?>">
								<img src="<?php echo esc_url( $images . '/social-' . strtolower( $name ) . '.svg' ); ?>" alt="<?php echo esc_attr( $name ); ?>" width="50" height="50" loading="lazy">
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</footer>
