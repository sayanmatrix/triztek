<?php
/**
 * Listing page for Services, Solutions or Industries: a banner, then a card for each entry.
 * The cards use the home page's industry card styles (industries.css).
 *
 * The banner text is in Site Settings > Listing Pages.
 *
 * @package triztek
 */

$type    = get_post_type_object( get_query_var( 'post_type' ) );
$slug    = $type->rewrite['slug'];
$tag     = get_field( "listing_{$slug}_tag", 'option' );
$heading = get_field( "listing_{$slug}_heading", 'option' );
$heading = $heading ? $heading : $type->labels->name;
$intro   = get_field( "listing_{$slug}_intro", 'option' );
?>
<section class="landing-hero landing-hero--listing" aria-labelledby="landing-hero-title">
	<div class="landing-hero__main container">
		<div class="landing-hero__text">
			<?php if ( $tag ) : ?>
				<p class="tag"><?php echo esc_html( $tag ); ?></p>
			<?php endif; ?>

			<h1 class="landing-hero__title" id="landing-hero-title"><?php echo wp_kses_post( triztek_highlight( $heading, get_field( "listing_{$slug}_red", 'option' ) ) ); ?></h1>

			<?php if ( $intro ) : ?>
				<p class="landing-hero__intro"><?php echo esc_html( $intro ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="landing-archive section container" aria-label="<?php echo esc_attr( $type->labels->all_items ); ?>">
	<?php if ( have_posts() ) : ?>
		<ul class="landing-archive__list">
			<?php
			while ( have_posts() ) :
				the_post();
				$image   = get_post_thumbnail_id();
				$image   = $image ? $image : get_field( 'landing_hero_image' );
				$summary = has_excerpt() ? get_the_excerpt() : get_field( 'landing_hero_intro' );
				?>
				<li class="industry-card">
					<div class="industry-card__photo">
						<?php
						echo wp_get_attachment_image(
							$image,
							'large',
							false,
							array(
								'sizes'   => '(min-width: 1024px) 30vw, (min-width: 640px) 45vw, 90vw',
								'loading' => 'lazy',
								'alt'     => '',
							)
						);
						?>
					</div>
					<div class="industry-card__text">
						<h2 class="card-title"><a class="card-link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php if ( $summary ) : ?>
							<p><?php echo esc_html( wp_trim_words( $summary, 28 ) ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endwhile; ?>
		</ul>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing here yet.', 'triztek' ); ?></p>
	<?php endif; ?>
</section>
