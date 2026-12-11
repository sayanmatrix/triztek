<?php
/**
 * Client logos, in a row that scrolls by itself.
 *
 * @package triztek
 */

$logos = get_field( 'hero_clients' );

if ( ! $logos ) {
	return;
}
?>
<div class="client-logos container">
	<div class="client-logos__strip">
		<ul class="client-logos__list" aria-label="<?php esc_attr_e( 'Our clients', 'triztek' ); ?>">
			<?php foreach ( $logos as $logo ) : ?>
				<li><?php echo wp_get_attachment_image( $logo, 'medium' ); ?></li>
			<?php endforeach; ?>
		</ul>

		<?php // A copy that follows the first list, so the row never runs out. Screen readers skip it. ?>
		<ul class="client-logos__list" aria-hidden="true">
			<?php foreach ( $logos as $logo ) : ?>
				<li><?php echo wp_get_attachment_image( $logo, 'medium', false, array( 'alt' => '' ) ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>

	<button class="client-logos__pause" type="button" aria-pressed="false" hidden><?php esc_html_e( 'Pause client logos', 'triztek' ); ?></button>
</div>
