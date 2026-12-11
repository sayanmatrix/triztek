<?php
/**
 * Everything up to the start of the main content.
 *
 * @package triztek
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="preload" href="<?php echo esc_url( get_theme_file_uri( 'assets/fonts/plus-jakarta-sans-latin-wght-normal.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to main content', 'triztek' ); ?></a>

<?php get_template_part( 'template-parts/site-header' ); ?>

<main id="main" class="site-main">
