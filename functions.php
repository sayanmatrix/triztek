<?php
/**
 * Theme setup and assets.
 *
 * @package triztek
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_theme_file_path( 'inc/enquiries.php' );
require get_theme_file_path( 'inc/newsletter.php' );
require get_theme_file_path( 'inc/cf7-enquiry-store.php' );
require get_theme_file_path( 'inc/post-types.php' );

/**
 * Turns on theme features and registers menu locations.
 */
function triztek_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' ); // Videos in articles shrink to fit the screen
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );

	register_nav_menus(
		array(
			'primary'       => __( 'Header menu', 'triztek' ),
			'footer_1'      => __( 'Footer column 1', 'triztek' ),
			'footer_2'      => __( 'Footer column 2', 'triztek' ),
			'footer_3'      => __( 'Footer column 3', 'triztek' ),
			'footer_bottom' => __( 'Footer bottom links', 'triztek' ),
		)
	);
}
add_action( 'after_setup_theme', 'triztek_setup' );

/**
 * Returns a file's last-modified time, so browsers refetch it whenever it changes.
 *
 * @param string $file Path relative to the theme folder.
 * @return string
 */
function triztek_asset_version( $file ) {
	return (string) filemtime( get_theme_file_path( $file ) );
}

/**
 * Loads the theme's CSS and JS.
 */
function triztek_enqueue_assets() {
	// Each stylesheet loads after the one before it.
	$previous = array();
	foreach ( array( 'tokens', 'main', 'header', 'hero', 'client-logos', 'stats', 'why-sap', 'what-we-do', 'why-us', 'industries', 'blog', 'testimonials', 'contact', 'contact-us-hero', 'contact-us-map', 'about-us-hero', 'about-us-statement', 'about-us-why-us', 'about-us-panel', 'blogs-hero', 'blogs-list', 'blogs-article', 'landing-hero', 'landing-overview', 'landing-text', 'landing-challenges', 'landing-panel', 'landing-cards', 'landing-archive', 'footer' ) as $name ) {
		$file = "assets/css/{$name}.css";
		wp_enqueue_style( "triztek-{$name}", get_theme_file_uri( $file ), $previous, triztek_asset_version( $file ) );
		$previous = array( "triztek-{$name}" );
	}

	wp_enqueue_script(
		'triztek-main',
		get_theme_file_uri( 'assets/js/main.js' ),
		array(),
		triztek_asset_version( 'assets/js/main.js' ),
		array( 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'triztek_enqueue_assets' );

/**
 * Adds a Site Settings screen for content that appears on every page.
 */
function triztek_add_settings_page() {
	acf_add_options_page(
		array(
			'page_title' => __( 'Site Settings', 'triztek' ),
			'menu_slug'  => 'triztek-settings',
			'capability' => 'edit_theme_options',
			'autoload'   => true,
		)
	);
}
add_action( 'acf/init', 'triztek_add_settings_page' );

/**
 * Turns off the block editor on the home page, the Blogs page, and pages with these templates, which are edited through custom fields.
 *
 * @param bool    $use_block_editor Whether WordPress would use the block editor.
 * @param WP_Post $post             The post being edited.
 * @return bool
 */
function triztek_disable_home_block_editor( $use_block_editor, $post ) {
	$pages     = array( (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) );
	$templates = array( 'page-templates/contact-us.php', 'page-templates/about-us.php', 'page-templates/service-area.php' );

	if ( in_array( $post->ID, $pages, true ) || in_array( get_page_template_slug( $post ), $templates, true ) ) {
		return false;
	}

	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post', 'triztek_disable_home_block_editor', 10, 2 );

/**
 * Adds a dropdown button after each header menu item that has a submenu.
 *
 * @param string   $output The menu item's HTML.
 * @param WP_Post  $item   The menu item.
 * @param int      $depth  How deep the item is nested.
 * @param stdClass $args   The menu's settings.
 * @return string
 */
function triztek_add_dropdown_button( $output, $item, $depth, $args ) {
	if ( 'primary' !== $args->theme_location || ! in_array( 'menu-item-has-children', $item->classes, true ) ) {
		return $output;
	}

	/* translators: %s: menu item, such as Services. */
	$label = sprintf( __( '%s menu', 'triztek' ), wp_strip_all_tags( $item->title ) );

	return $output . '<button class="submenu-toggle" type="button" aria-expanded="false"><span class="screen-reader-text">' . esc_html( $label ) . '</span></button>';
}
add_filter( 'walker_nav_menu_start_el', 'triztek_add_dropdown_button', 10, 4 );

/**
 * Returns text as safe HTML, with part of it in red.
 *
 * @param string|null $text     Plain text or HTML.
 * @param string|null $red_part The part to show in red.
 * @return string
 */
function triztek_highlight( $text, $red_part ) {
	$text     = wp_kses_post( (string) $text );
	$red_part = wp_kses_post( (string) $red_part );

	if ( '' === $red_part ) {
		return $text;
	}

	// WordPress curls the quotes in editor fields but not in text fields, so look for both kinds.
	foreach ( array_unique( array( $red_part, wptexturize( $red_part ) ) ) as $part ) {
		$text = str_replace( $part, '<span class="highlight">' . $part . '</span>', $text );
	}

	return $text;
}

/**
 * Returns the link address that calls a phone number.
 *
 * @param string $phone Phone number, in any format.
 * @return string
 */
function triztek_phone_url( $phone ) {
	return 'tel:' . preg_replace( '/[^\d+]/', '', $phone );
}

/**
 * Returns the link address that opens a WhatsApp chat.
 *
 * @param string $number WhatsApp number, in any format.
 * @return string
 */
function triztek_whatsapp_url( $number ) {
	return 'https://wa.me/' . preg_replace( '/\D/', '', $number );
}

/**
 * Prints a link field, or nothing if the field is empty.
 *
 * @param array|null $link  Link field value: title, url and target.
 * @param string     $class CSS classes.
 */
function triztek_link( $link, $class ) {
	if ( ! $link ) {
		return;
	}

	printf(
		'<a class="%1$s" href="%2$s"%3$s>%4$s</a>',
		esc_attr( $class ),
		esc_url( $link['url'] ),
		$link['target'] ? ' target="_blank"' : '',
		esc_html( $link['title'] )
	);
}

/**
 * Gives every Contact Form 7 input and textarea a blank placeholder, so the floating-label
 * CSS (which keys off :placeholder-shown) behaves exactly like the original form markup.
 *
 * @param string $html The form's rendered HTML.
 * @return string
 */
function triztek_cf7_field_placeholder( $html ) {
	return preg_replace_callback(
		'/<(input|textarea)\b([^>]*)>/i',
		static function ( $m ) {
			return false !== stripos( $m[0], 'placeholder=' ) ? $m[0] : "<{$m[1]} placeholder=\" \"{$m[2]}>";
		},
		$html
	);
}
add_filter( 'wpcf7_form_elements', 'triztek_cf7_field_placeholder' );

// Stop Contact Form 7 wrapping fields in <p>/<br>; the form template supplies its own markup.
add_filter( 'wpcf7_autop_or_not', '__return_false' );
