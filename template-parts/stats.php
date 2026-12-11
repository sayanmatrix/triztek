<?php
/**
 * Stats band. The figures are edited under Site Settings.
 *
 * @package triztek
 */

$stats = get_field( 'stats', 'option' );

if ( ! $stats ) {
	return;
}
?>
<section class="stats" aria-label="<?php esc_attr_e( 'Key figures', 'triztek' ); ?>">
	<ul class="stats__list container">
		<?php foreach ( $stats as $stat ) : ?>
			<li>
				<p class="stats__number"><?php echo esc_html( $stat['number'] ); ?></p>
				<p class="stats__label"><?php echo esc_html( $stat['label'] ); ?></p>
				<?php if ( $stat['description'] ) : ?>
					<p class="stats__description"><?php echo esc_html( $stat['description'] ); ?></p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
