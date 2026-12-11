<?php
/**
 * Fallback for any page without a template of its own.
 *
 * @package triztek
 */

get_header();

if ( have_posts() ) {
	while ( have_posts() ) {
		the_post();
		?>
		<article <?php post_class(); ?>>
			<?php if ( is_singular() ) : ?>
				<h1><?php echo wp_kses_post( get_the_title() ); ?></h1>
				<?php the_content(); ?>
			<?php else : ?>
				<h2><a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo wp_kses_post( get_the_title() ); ?></a></h2>
				<?php the_excerpt(); ?>
			<?php endif; ?>
		</article>
		<?php
	}

	the_posts_pagination();
} else {
	?>
	<h1><?php esc_html_e( 'Nothing found', 'triztek' ); ?></h1>
	<?php
}

get_footer();
