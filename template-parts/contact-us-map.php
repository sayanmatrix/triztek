<?php
/**
 * Contact Us page: a Google map, from edge to edge above the footer.
 *
 * @package triztek
 */

$location = get_field( 'contact_us_map_location' );

// Leaving the location empty hides the map.
if ( ! $location ) {
	return;
}

// Google's map of a search, which needs no API key. Zoom 17 shows about as much as the map in Figma.
$map_url = 'https://www.google.com/maps?output=embed&z=17&q=' . rawurlencode( $location );

/* translators: %s: address or place name shown on the map. */
$map_title = sprintf( __( 'Map of %s', 'triztek' ), $location );
?>
<div class="contact-us-map">
	<iframe src="<?php echo esc_url( $map_url ); ?>" title="<?php echo esc_attr( $map_title ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
</div>
