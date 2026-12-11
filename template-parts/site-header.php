<?php
/**
 * Site header and the Enquire Now tab.
 *
 * The menu is edited under Appearance > Menus, and everything else under Site Settings.
 *
 * @package triztek
 */

$logo     = get_field( 'logo', 'option' );
$phone    = get_field( 'phone', 'option' );
$whatsapp = get_field( 'whatsapp', 'option' );
$badge    = get_field( 'partner_badge', 'option' );
$images   = get_theme_file_uri( 'assets/images' );
?>
<header class="site-header">
	<div class="site-header__bar container">
		<a class="site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php
			if ( $logo ) {
				echo wp_get_attachment_image(
					$logo,
					'full',
					false,
					array(
						'alt'           => get_bloginfo( 'name' ),
						'sizes'         => '174px',
						'fetchpriority' => 'auto', // Stops WordPress loading the logo ahead of the page's main image.
					)
				);
			} else {
				echo esc_html( get_bloginfo( 'name' ) );
			}
			?>
		</a>

		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-menu">
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'triztek' ); ?></span>
				<span class="menu-toggle__icon" aria-hidden="true"></span>
			</button>

			<nav class="site-nav" id="site-menu" aria-label="<?php esc_attr_e( 'Main', 'triztek' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'depth'          => 2,
					)
				);
				?>
			</nav>
		<?php endif; ?>

		<div class="site-header__contact">
			<?php if ( $phone ) : ?>
				<a class="site-header__phone" href="<?php echo esc_url( triztek_phone_url( $phone ) ); ?>">
					<img src="<?php echo esc_url( $images . '/icon-phone.svg' ); ?>" alt="<?php esc_attr_e( 'Call', 'triztek' ); ?>" width="18" height="18">
					<span><?php echo esc_html( $phone ); ?></span>
				</a>
			<?php endif; ?>

			<?php if ( $whatsapp ) : ?>
				<a class="site-header__whatsapp" href="<?php echo esc_url( triztek_whatsapp_url( $whatsapp ) ); ?>">
					<img src="<?php echo esc_url( $images . '/icon-whatsapp.svg' ); ?>" alt="<?php esc_attr_e( 'Chat on WhatsApp', 'triztek' ); ?>" width="48" height="48">
				</a>
			<?php endif; ?>

			<?php if ( $badge ) : ?>
				<?php echo wp_get_attachment_image( $badge, 'medium', false, array( 'class' => 'site-header__partner' ) ); ?>
			<?php else : ?>
				<img class="site-header__partner" src="<?php echo esc_url( $images . '/sap-partner.svg' ); ?>" alt="SAP Partner" width="106" height="62">
			<?php endif; ?>
		</div>
	</div>
</header>

<?php triztek_link( get_field( 'enquire_link', 'option' ), 'enquire-tab' ); ?>
