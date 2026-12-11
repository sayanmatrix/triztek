<?php
/**
 * The sections an editor added to a Service, Solution, Industry or Service Area page, in their order.
 *
 * Each layout of the Sections field has its own file: template-parts/landing-<layout>.php.
 *
 * @package triztek
 */

$sections = get_field( 'landing_sections' );

if ( ! $sections ) {
	return;
}

$layouts = array( 'overview', 'text', 'challenges', 'panel', 'tabs', 'cards', 'why' );

foreach ( $sections as $number => $section ) {
	if ( in_array( $section['acf_fc_layout'], $layouts, true ) && ! empty( $section['heading'] ) ) {
		get_template_part(
			'template-parts/landing-' . $section['acf_fc_layout'],
			null,
			array(
				'section' => $section,
				'id'      => 'section-' . ( $number + 1 ), // Unique on the page, for the heading's id.
			)
		);
	}
}
