<?php
/**
 * Sample content for WordPress Playground.
 *
 * tests/blueprint.json runs this once WordPress, Secure Custom Fields and Contact Form 7
 * are installed and the theme is active. It creates the pages, menus, sample articles,
 * placeholder images and SCF values that the templates need to render like the real site.
 *
 * Only for Playground: it never runs on the local Studio site or on a server.
 *
 * To seed a new section, add its values to the matching page below (or to the options
 * list for Site Settings). Field names come from acf-json/, so save the field group JSON
 * first, then seed it here.
 *
 * @package triztek
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Load WordPress before this file.' );
}

if ( ! function_exists( 'update_field' ) ) {
	exit( "Secure Custom Fields is not active, so nothing was seeded.\n" );
}

require_once ABSPATH . 'wp-admin/includes/image.php';

/**
 * Maps each top-level field name in acf-json/ to its field key.
 *
 * update_field() is called with keys, because a name such as "phone" is used by two groups.
 * The saved-enquiry group is skipped, since nothing on the site shows it.
 *
 * @return array
 */
function triztek_seed_field_keys() {
	$keys = array();

	foreach ( glob( get_theme_file_path( 'acf-json/*.json' ) ) as $file ) {
		if ( false !== strpos( $file, 'group_triztek_enquiry.json' ) ) {
			continue;
		}

		$group = json_decode( file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		foreach ( $group['fields'] as $field ) {
			if ( '' !== $field['name'] ) {
				$keys[ $field['name'] ] = $field['key'];
			}
		}
	}

	return $keys;
}

/**
 * Saves SCF values by field name.
 *
 * @param array      $values  Field name => value.
 * @param int|string $post_id Post ID, or 'option' for Site Settings.
 */
function triztek_seed_fields( $values, $post_id ) {
	static $keys = null;

	if ( null === $keys ) {
		$keys = triztek_seed_field_keys();
	}

	foreach ( $values as $name => $value ) {
		if ( ! isset( $keys[ $name ] ) ) {
			echo "Skipped unknown field {$name}\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			continue;
		}

		update_field( $keys[ $name ], $value, $post_id );
	}
}

/**
 * Adds a file to the media library and returns its attachment ID.
 *
 * @param string $path  Full path of the file to copy.
 * @param string $title Attachment title and alt text.
 * @return int
 */
function triztek_seed_attach( $path, $title ) {
	$uploads = wp_upload_dir();
	$target  = trailingslashit( $uploads['path'] ) . wp_unique_filename( $uploads['path'], basename( $path ) );

	copy( $path, $target );

	$type = wp_check_filetype( $target );
	$id   = wp_insert_attachment(
		array(
			'post_title'     => $title,
			'post_mime_type' => $type['type'],
			'post_status'    => 'inherit',
		),
		$target
	);

	update_post_meta( $id, '_wp_attachment_image_alt', $title );

	if ( 'image/svg+xml' === $type['type'] ) {
		// WordPress can't measure an SVG, so record its size from the viewBox.
		$svg    = file_get_contents( $target ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$width  = 200;
		$height = 60;

		if ( preg_match( '/viewBox="[\d.]+ [\d.]+ ([\d.]+) ([\d.]+)"/', $svg, $m ) ) {
			$width  = (int) round( $m[1] );
			$height = (int) round( $m[2] );
		}

		$file = _wp_relative_upload_path( $target );
		wp_update_attachment_metadata(
			$id,
			array(
				'width'  => $width,
				'height' => $height,
				'file'   => $file,
				'sizes'  => array(
					'full' => array(
						'file'      => basename( $target ),
						'width'     => $width,
						'height'    => $height,
						'mime-type' => 'image/svg+xml',
					),
				),
			)
		);
	} else {
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $target ) );
	}

	return $id;
}

/**
 * Makes a flat placeholder photo, so cards and sections that need an image still render.
 *
 * @param string $title  Text on the image, and its alt text.
 * @param int    $width  Width in pixels.
 * @param int    $height Height in pixels.
 * @return int Attachment ID, or 0 if GD isn't available.
 */
function triztek_seed_photo( $title, $width = 1200, $height = 800 ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return 0;
	}

	$image = imagecreatetruecolor( $width, $height );
	imagefill( $image, 0, 0, imagecolorallocate( $image, 34, 49, 72 ) );
	imagefilledrectangle( $image, 0, (int) ( $height * 0.7 ), $width, $height, imagecolorallocate( $image, 196, 30, 58 ) );
	imagestring( $image, 5, 24, 24, $title, imagecolorallocate( $image, 255, 255, 255 ) );

	$path = get_temp_dir() . sanitize_file_name( strtolower( $title ) ) . '.png';
	imagepng( $image, $path );
	imagedestroy( $image );

	return triztek_seed_attach( $path, $title );
}

/**
 * Creates a page, or returns the existing one with that slug.
 *
 * @param string $title    Page title.
 * @param string $slug     Page slug.
 * @param string $template Page template, or '' for the default.
 * @param string $content  Page content.
 * @return int
 */
function triztek_seed_page( $title, $slug, $template = '', $content = '' ) {
	$page = get_page_by_path( $slug );

	$id = $page ? $page->ID : wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $content,
		)
	);

	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}

	return $id;
}

/**
 * Builds a menu from a list of items and puts it in a theme location.
 *
 * @param string $name     Menu name.
 * @param string $location Theme location.
 * @param array  $items    Each item: title, url, and optionally children (same shape).
 */
function triztek_seed_menu( $name, $location, $items ) {
	$existing = wp_get_nav_menu_object( $name );
	$menu_id  = $existing ? $existing->term_id : wp_create_nav_menu( $name );

	if ( ! $existing ) {
		$add = static function ( $items, $parent ) use ( &$add, $menu_id ) {
			foreach ( $items as $item ) {
				$id = wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $item['title'],
						'menu-item-url'       => home_url( $item['url'] ),
						'menu-item-status'    => 'publish',
						'menu-item-parent-id' => $parent,
					)
				);

				if ( ! empty( $item['children'] ) ) {
					$add( $item['children'], $id );
				}
			}
		};
		$add( $items, 0 );
	}

	$locations              = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Returns a link field value.
 *
 * @param string $title Link text.
 * @param string $url   Path on this site, or a full address.
 * @return array
 */
function triztek_seed_link( $title, $url ) {
	return array(
		'title'  => $title,
		'url'    => 0 === strpos( $url, 'http' ) ? $url : home_url( $url ),
		'target' => '',
	);
}

/**
 * Creates a Service, Solution or Industry, or updates the existing one with that slug, and saves its fields.
 *
 * @param string $type   Post type.
 * @param string $title  Title.
 * @param string $slug   Slug.
 * @param int    $order  Position on the listing page.
 * @param array  $fields Field name => value.
 * @return int
 */
function triztek_seed_entry( $type, $title, $slug, $order, $fields ) {
	$existing = get_page_by_path( $slug, OBJECT, $type );

	$id = $existing ? $existing->ID : wp_insert_post(
		array(
			'post_type'   => $type,
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => $slug,
			'menu_order'  => $order,
		)
	);

	triztek_seed_fields( $fields, $id );

	return $id;
}

/**
 * Returns short, plain sections for an entry whose real copy isn't in the Figma file yet.
 *
 * @param string $title  The entry's title.
 * @param string $kind   service, solution, industry or area.
 * @param array  $images Hero photo, card icons and reason icons.
 * @return array Field name => value.
 */
function triztek_seed_basic_entry( $title, $kind, $images ) {
	$labels = array(
		'service'  => 'SAP Business One Partner',
		'solution' => 'SAP Business One Solution',
		'industry' => 'Industry | SAP Business One',
		'area'     => 'Service Area | SAP Business One',
	);

	$heading = 'area' === $kind ? "SAP Business One Partner in {$title}" : "{$title} with SAP Business One";
	$about   = 'area' === $kind ? "SAP Business One in {$title}" : "{$title} SAP Business One";

	return array(
		'landing_hero_tag'     => $labels[ $kind ],
		'landing_hero_heading' => $heading,
		'landing_hero_red'     => 'SAP Business One',
		'landing_hero_intro'   => 'area' === $kind ? "Triz Technologies implements and supports SAP Business One for growing businesses in {$title}." : "Triz Technologies plans, sets up and supports {$title} for growing businesses, so your teams work from one accurate system.",
		'landing_hero_image'   => $images['photo'],
		'landing_sections'     => array(
			array(
				'acf_fc_layout' => 'overview',
				'heading'       => $about,
				'red'           => 'SAP Business One',
				'text'          => "<p>Sample text for the {$title} page. Replace it with the page's real copy in the editor.</p>",
			),
			array(
				'acf_fc_layout' => 'cards',
				'tag'           => 'Key benefits',
				'heading'       => 'area' === $kind ? 'Key Benefits of Working with Triz Technologies' : "Key Benefits of {$title} from Triz Technologies",
				'red'           => 'Triz Technologies',
				'columns'       => '3',
				'items'         => array(
					array( 'icon' => $images['cards'][0], 'title' => 'One connected system', 'text' => 'Sales, stock and finance share the same live data.' ),
					array( 'icon' => $images['cards'][1], 'title' => 'Set up for you', 'text' => 'Configured around how your teams already work.' ),
					array( 'icon' => $images['cards'][2], 'title' => 'Support after go-live', 'text' => 'Certified consultants help you as you grow.' ),
				),
			),
		),
	);
}

$lorem = 'Triz Tech helps growing manufacturers, distributors and service businesses run on one connected system, from the first quote to the final invoice.';

// Site, permalinks and reading settings.
update_option( 'blogname', 'Triz Tech' );
update_option( 'blogdescription', 'SAP Business One partner' );
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'posts_per_page', 6 );

// Images.
$theme_images = get_theme_file_path( 'assets/images' );
$logo         = triztek_seed_attach( "{$theme_images}/logo-white.svg", 'Triz Tech' );
$partner      = triztek_seed_attach( "{$theme_images}/sap-partner.svg", 'SAP Partner' );
$hero_image   = triztek_seed_attach( "{$theme_images}/hero-network.svg", 'Connected business network' );
$contact_art  = triztek_seed_attach( "{$theme_images}/contact-art.svg", 'Contact illustration' );
$photos       = array();
foreach ( array( 'Manufacturing', 'Distribution', 'Healthcare', 'Retail', 'Implementation', 'Support', 'Training', 'Team' ) as $label ) {
	$photos[ $label ] = triztek_seed_photo( $label );
}
$clients = array();
for ( $i = 1; $i <= 6; $i++ ) {
	$clients[] = triztek_seed_photo( "Client {$i}", 320, 120 );
}
$clients = array_filter( $clients );

// Pages.
$home     = triztek_seed_page( 'Home', 'home' );
$about    = triztek_seed_page( 'About Us', 'about-us', 'page-templates/about-us.php' );
$contact  = triztek_seed_page( 'Contact Us', 'contact-us', 'page-templates/contact-us.php' );
$blogs    = triztek_seed_page( 'Blogs', 'blogs' );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $blogs );

// Sample articles, so the home page blog section and the Blogs page have something to list.
foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $slug => $type ) {
	$default = get_page_by_path( $slug, OBJECT, $type );
	if ( $default ) {
		wp_delete_post( $default->ID, true );
	}
}

if ( count( get_posts( array( 'numberposts' => 2 ) ) ) < 2 ) {
	$articles = array(
		'Five signs your business has outgrown spreadsheets',
		'How SAP Business One connects sales, stock and finance',
		'Planning a smooth ERP go-live: a checklist',
		'What manufacturers gain from real-time inventory',
		'Choosing the right SAP partner for your growth',
		'Making month-end close faster with automation',
	);
	foreach ( $articles as $n => $title ) {
		$post_id = wp_insert_post(
			array(
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_excerpt' => $lorem,
				'post_content' => str_repeat( "<!-- wp:paragraph --><p>{$lorem}</p><!-- /wp:paragraph -->\n", 6 ),
				'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( $n * 9 ) . ' days' ) ),
			)
		);
		$photo = array_values( $photos )[ $n % count( $photos ) ];
		if ( $photo ) {
			set_post_thumbnail( $post_id, $photo );
		}
	}
}

// Menus. The Services, Solutions, Industries and Service Areas lists are filled in below, once those entries exist.
// Contact Form 7 forms. These approximate the real forms on the Studio site: copy the real
// form templates here (Contact > Enquiry > Form) if the screenshots need to match exactly.
if ( class_exists( 'WPCF7_ContactForm' ) ) {
	$forms = array(
		'Enquiry'    => implode(
			"\n",
			array(
				'<div class="field">[text* first_name id:first_name autocomplete:name]<label for="first_name">Full name*</label></div>',
				'<div class="field">[text company id:company autocomplete:organization]<label for="company">Company name</label></div>',
				'<div class="field">[email* email id:email autocomplete:email]<label for="email">Email address*</label></div>',
				'<div class="field">[tel* phone id:phone autocomplete:tel]<label for="phone">Mobile number*</label></div>',
				'<div class="field">[select industry first_as_label "Select your industry" "Manufacturing" "Distribution" "Healthcare" "Retail"]</div>',
				'<div class="field">[textarea message id:message]<label for="message">Your message</label></div>',
				'<p class="contact-form__consent">[acceptance consent] I agree to be contacted about my enquiry. [/acceptance]</p>',
				'[submit class:contact-form__submit "Send enquiry"]',
			)
		),
		'Newsletter' => '[email* email placeholder "Your email address"] [submit "Subscribe"]',
	);

	foreach ( $forms as $title => $body ) {
		if ( get_posts( array( 'post_type' => 'wpcf7_contact_form', 'title' => $title, 'numberposts' => 1 ) ) ) {
			continue;
		}
		$form = WPCF7_ContactForm::get_template( array( 'title' => $title ) );
		$form->set_properties(
			array(
				'form'                => $body,
				'additional_settings' => 'skip_mail: on',
			)
		);
		$form->save();
	}
}

// Site Settings (options page): header, footer, stats band and enquiry form.
triztek_seed_fields(
	array(
		'logo'               => $logo,
		'phone'              => '+91 98765 43210',
		'whatsapp'           => '+91 98765 43210',
		'partner_badge'      => $partner,
		'enquire_link'       => triztek_seed_link( 'Enquire Now', '/contact-us/#enquiry' ),
		'footer_logo'        => $logo,
		'footer_title'       => 'Ready to run your business on one system?',
		'footer_button'      => triztek_seed_link( 'Talk to an expert', '/contact-us/' ),
		'footer_address'     => "4th Floor, Example Tower\nSalt Lake Sector V\nKolkata 700091",
		'footer_phone'       => '+91 98765 43210',
		'footer_email'       => 'hello@example.com',
		'newsletter_heading' => 'Stay in the loop',
		'newsletter_text'    => 'SAP Business One tips and news, once a month.',
		'newsletter_thanks'  => 'Thanks for subscribing.',
		'social_facebook'    => 'https://example.com/facebook',
		'social_x'           => 'https://example.com/x',
		'social_linkedin'    => 'https://example.com/linkedin',
		'social_instagram'   => 'https://example.com/instagram',
		'footer_copyright'   => 'Triz Tech. All rights reserved.',
		'stats'              => array(
			array( 'number' => '150+', 'label' => 'Projects delivered', 'description' => 'Across India and the Middle East' ),
			array( 'number' => '12', 'label' => 'Years of experience', 'description' => 'With SAP Business One' ),
			array( 'number' => '98%', 'label' => 'Client retention', 'description' => 'Year on year' ),
			array( 'number' => '24/7', 'label' => 'Support', 'description' => 'From certified consultants' ),
		),
		'enquiry_email'      => 'hello@example.com',
		'enquiry_industries' => "Manufacturing\nDistribution\nHealthcare\nRetail",
		'enquiry_consent'    => 'I agree to be contacted about my enquiry.',
		'enquiry_button'     => 'Send enquiry',
		'enquiry_thanks'     => 'Thank you. We will be in touch within one working day.',
	),
	'option'
);

// Sections shared by the home page and About Us.
$why_us = array(
	'why_us_tag'     => 'Why choose us',
	'why_us_heading' => 'A partner that stays with you after go-live',
	'why_us_intro'   => "<p>{$lorem}</p>",
	'why_us_button'  => triztek_seed_link( 'About Triz Tech', '/about-us/' ),
	'why_us_reasons' => array(
		array( 'icon' => 'handshake', 'title' => 'Long-term partnership', 'text' => 'One team from planning to support.' ),
		array( 'icon' => 'support', 'title' => 'Local support', 'text' => 'Consultants in your time zone.' ),
		array( 'icon' => 'settings', 'title' => 'Built to fit', 'text' => 'Set up around how you work.' ),
		array( 'icon' => 'shield', 'title' => 'Secure by default', 'text' => 'Access and data kept under control.' ),
		array( 'icon' => 'award', 'title' => 'Certified team', 'text' => 'SAP-certified consultants.' ),
	),
);

// Home page.
triztek_seed_fields(
	array_merge(
		array(
			'hero_tag'                => 'SAP Business One partner',
			'hero_heading'            => 'Run your whole business on one connected system',
			'hero_heading_red'        => 'one connected system',
			'hero_intro'              => $lorem,
			'hero_button'             => triztek_seed_link( 'Book a demo', '/contact-us/' ),
			'hero_button_2'           => triztek_seed_link( 'Our services', '/services/' ),
			'hero_image'              => $hero_image,
			'hero_clients'            => array_values( $clients ),
			'why_sap_tag'             => 'Why SAP Business One',
			'why_sap_heading'         => 'Built for growing businesses',
			'why_sap_heading_red'     => 'growing businesses',
			'why_sap_intro'           => "<p>{$lorem}</p>",
			'why_sap_eyebrow'         => 'One system',
			'why_sap_subheading'      => 'Everything in one place',
			'why_sap_note'            => 'Trusted by more than 80,000 companies worldwide.',
			'why_sap_fact_image'      => $photos['Team'],
			'why_sap_fact_heading'    => 'Did you know?',
			'why_sap_fact_text'       => '<p>Companies on SAP Business One close their books up to 50% faster.</p>',
			'why_sap_fact_text_red'   => '50% faster',
			'why_sap_figures'         => array(
				array( 'number' => '80,000+', 'label' => 'Customers' ),
				array( 'number' => '170', 'label' => 'Countries' ),
			),
			'why_sap_examples'        => array(
				array( 'icon' => 'gear', 'text' => 'Manufacturing' ),
				array( 'icon' => 'hospital', 'text' => 'Healthcare' ),
				array( 'icon' => 'recycle', 'text' => 'Recycling' ),
			),
			'why_sap_statement'       => '<p>Whatever you make or sell, we set up SAP Business One around your business.</p>',
			'why_sap_statement_red'   => 'around your business',
			'why_sap_phone_label'     => 'Call us',
			'why_sap_button'          => triztek_seed_link( 'Talk to an expert', '/contact-us/' ),
			'why_sap_cards'           => array(
				array( 'icon' => 'structure', 'title' => 'One source of truth', 'text' => 'Sales, stock and finance share the same data.', 'point' => 'No double entry' ),
				array( 'icon' => 'factory', 'title' => 'Production planning', 'text' => 'Plan materials and capacity with confidence.', 'point' => 'Fewer stock-outs' ),
				array( 'icon' => 'link', 'title' => 'Connected apps', 'text' => 'Link e-commerce, banking and CRM.', 'point' => 'Open integrations' ),
			),
			'what_we_do_tag'          => 'What we do',
			'what_we_do_heading'      => 'Services for every stage',
			'what_we_do_intro'        => "<p>{$lorem}</p>",
			'what_we_do_services'     => array(
				array( 'title' => 'Implementation', 'text' => $lorem, 'image' => $photos['Implementation'], 'link' => triztek_seed_link( 'Learn more', '/services/implementation/' ) ),
				array( 'title' => 'Maintenance', 'text' => $lorem, 'image' => $photos['Support'], 'link' => triztek_seed_link( 'Learn more', '/services/maintenance/' ) ),
				array( 'title' => 'Crystal Reports', 'text' => $lorem, 'image' => $photos['Training'], 'link' => triztek_seed_link( 'Learn more', '/services/crystal-reports/' ) ),
			),
			'industries_tag'          => 'Industries',
			'industries_heading'      => 'Experience across industries',
			'industries_intro'        => "<p>{$lorem}</p>",
			'industries_cards'        => array(
				array( 'title' => 'Process Manufacturing', 'text' => 'Production, quality and costing in one place.', 'photo' => $photos['Manufacturing'], 'link' => home_url( '/industries/process-manufacturing/' ) ),
				array( 'title' => 'Distribution', 'text' => 'Stock, warehouses and deliveries under control.', 'photo' => $photos['Distribution'], 'link' => home_url( '/industries/distribution/' ) ),
				array( 'title' => 'Pharmaceuticals', 'text' => 'Batches, expiry and compliance made simple.', 'photo' => $photos['Healthcare'], 'link' => home_url( '/industries/pharmaceuticals/' ) ),
				array( 'title' => 'Retail', 'text' => 'Stores, e-commerce and accounts connected.', 'photo' => $photos['Retail'], 'link' => '' ),
			),
			'blog_tag'                => 'Blog',
			'blog_heading'            => 'Insights from our consultants',
			'blog_intro'              => '<p>Practical advice on ERP, finance and operations.</p>',
			'blog_link'               => triztek_seed_link( 'View all articles', '/blogs/' ),
			'testimonials_tag'        => 'Testimonials',
			'testimonials_heading'    => 'What our clients say',
			'testimonials_intro'      => '<p>Hear from businesses that run on SAP Business One with us.</p>',
			'testimonials_items'      => array(
				array( 'title' => 'A smooth go-live', 'quote' => "<p>{$lorem}</p>", 'name' => 'Priya Sharma', 'role' => 'Finance Director, Example Industries', 'photo' => $photos['Team'], 'video' => '' ),
				array( 'title' => 'Support we can count on', 'quote' => "<p>{$lorem}</p>", 'name' => 'Rahul Mehta', 'role' => 'COO, Sample Distributors', 'photo' => $photos['Team'], 'video' => '' ),
				array( 'title' => 'Real-time numbers', 'quote' => "<p>{$lorem}</p>", 'name' => 'Ananya Rao', 'role' => 'CEO, Demo Healthcare', 'photo' => $photos['Team'], 'video' => '' ),
			),
			'testimonials_button'     => triztek_seed_link( 'Read more stories', '/blogs/' ),
			'contact_tag'             => 'Contact',
			'contact_heading'         => 'Let us talk about your business',
			'contact_intro'           => '<p>Tell us what you need and a consultant will call you back.</p>',
		),
		$why_us
	),
	$home
);

// About Us.
triztek_seed_fields(
	array_merge(
		array(
			'about_us_hero_tag'              => 'About us',
			'about_us_hero_heading'          => 'We help businesses grow on SAP Business One',
			'about_us_hero_intro'            => $lorem,
			'about_us_hero_image'            => $photos['Team'],
			'about_us_statement_examples'    => array(
				array( 'icon' => 'gear', 'text' => 'Manufacturing' ),
				array( 'icon' => 'hospital', 'text' => 'Healthcare' ),
				array( 'icon' => 'recycle', 'text' => 'Recycling' ),
			),
			'about_us_statement_text'        => $lorem,
			'about_us_statement_more'        => $lorem,
			'about_us_statement_phone_label' => 'Call us',
			'about_us_statement_button'      => triztek_seed_link( 'Contact us', '/contact-us/' ),
			'about_us_panel_heading'         => 'Our mission',
			'about_us_panel_text'            => "<p>{$lorem}</p>",
			'about_us_panel_heading_2'       => 'Our vision',
			'about_us_panel_text_2'          => "<p>{$lorem}</p>",
		),
		$why_us
	),
	$about
);

// Contact Us.
triztek_seed_fields(
	array(
		'contact_us_hero_tag'      => 'Contact us',
		'contact_us_hero_heading'  => 'Talk to an SAP Business One expert',
		'contact_us_hero_intro'    => 'Send us a message and we will reply within one working day.',
		'contact_us_hero_address'  => "4th Floor, Example Tower\nSalt Lake Sector V\nKolkata 700091",
		'contact_us_hero_phone'    => '+91 98765 43210',
		'contact_us_hero_email'    => 'hello@example.com',
		'contact_us_map_location'  => 'Salt Lake Sector V, Kolkata',
	),
	$contact
);

// Blogs page.
triztek_seed_fields(
	array(
		'blogs_hero_tag'         => 'Blogs',
		'blogs_hero_heading'     => 'Ideas for running a better business',
		'blogs_hero_heading_red' => 'better business',
		'blogs_hero_intro'       => 'Guides and news from the Triz Tech team.',
	),
	$blogs
);

$services_menu   = array();
$solutions_menu  = array();
$industries_menu = array();
$areas_menu      = array();

// Services, Solutions, Industries and Service Areas.
$icons = array();
foreach ( array( 'structure', 'factory', 'link', 'shield', 'settings', 'chart', 'support' ) as $name ) {
	$icons[ $name ] = triztek_seed_attach( "{$theme_images}/icon-{$name}.svg", '' );
}
$card_icons = array( $icons['structure'], $icons['factory'], $icons['link'] );
$entry_photos = array();
foreach ( array( 'Crystal Reports', 'Reporting challenges', 'SAP Business One Cloud', 'Financial management', 'Sales and customers', 'Purchase and inventory', 'Business intelligence', 'Cloud challenges', 'Process Manufacturing', 'Greater efficiency', 'Employee management', 'Invoice management', 'Inventory management', 'Customer satisfaction', 'Service' ) as $label ) {
	$entry_photos[ $label ] = triztek_seed_photo( $label, 1760, 880 );
}
$basic_images = array(
	'photo' => $entry_photos['Service'],
	'cards' => $card_icons,
);
$contact_button = triztek_seed_link( 'Book a Discovery Call', '/contact-us/' );

// Steps shown in Why Choose Us on Solution and Industry pages, from the Process Manufacturing frame.
$steps = array(
	array( 'icon' => 'chart', 'title' => 'Initial assessment', 'text' => 'We start by studying your business processes, so the ERP is planned around how you work.' ),
	array( 'icon' => 'settings', 'title' => 'Planning', 'text' => 'We create a blueprint of the entire plan, so you can see what you will be offered.' ),
	array( 'icon' => 'handshake', 'title' => 'Implementation', 'text' => 'We implement the ERP solution as per your business requirements.' ),
	array( 'icon' => 'shield', 'title' => 'Testing', 'text' => 'We rigorously test the application to make sure it is free of bugs.' ),
	array( 'icon' => 'award', 'title' => 'Go-live', 'text' => 'The ERP solution goes live, and we monitor it closely so it performs as it should.' ),
	array( 'icon' => 'support', 'title' => 'Continuous Technical Support', 'text' => 'Our support team provides ongoing help, system updates and troubleshooting.' ),
);

// Services. Crystal Reports has the copy from its Figma frame; the others have short sample copy.
$service_titles = array(
	'crystal-reports'      => 'Crystal Reports',
	'smart-data-analytics' => 'Smart Data Analytics',
	'maintenance'          => 'Maintenance',
	'customization'        => 'Customization',
	'implementation'       => 'Implementation',
	'iot-integration'      => 'IoT Integration',
);
$order = 0;
foreach ( $service_titles as $slug => $title ) {
	$fields = triztek_seed_basic_entry( $title, 'service', $basic_images );

	if ( 'crystal-reports' === $slug ) {
		$fields = array(
			'landing_hero_tag'     => 'SAP Business One Partner',
			'landing_hero_heading' => 'Crystal Report SAP Business One.',
			'landing_hero_red'     => 'SAP Business One.',
			'landing_hero_intro'   => 'Create professional, pixel-perfect reports from any data source, designed and set up by SAP Business One experts.',
			'landing_hero_button'  => $contact_button,
			'landing_hero_image'   => $entry_photos['Crystal Reports'],
			'landing_sections'     => array(
				array(
					'acf_fc_layout' => 'overview',
					'heading'       => 'Crystal Reports SAP Business One',
					'red'           => 'SAP Business One',
					'text'          => '<p>No longer happy with your traditional reporting tool? Willing to try out something extra? Now you can leverage the power of Crystal Reports with Triz Technologies and generate highly advanced reports for your business. Crystal Reports For SAP Business One is a complete business reporting solution used to create professional reports of all kinds.</p><p>The business intelligence tool offers a user-friendly interface and a wide range of visualization options to create customized reports from any data source available to you.</p>',
				),
				array(
					'acf_fc_layout' => 'text',
					'heading'       => 'Make the Most Out of Your Available Data With Crystal Reports Implementation from Triz Technologies:',
					'red'           => 'Triz Technologies:',
					'intro'         => '<p>Creating professional reports using Crystal Reports requires you to have an in-depth understanding of the different functions and features associated with the tool. So, a better option for you would be to delegate the task to Triz Technologies and allow us to help you out with the report-generation process.</p><p>With Triz Technologies, you will be able to make maximum use of the plethora of features that Crystal Reports has got to offer. We will also help you to design tailor-made reports that cater to your unique business needs.</p>',
				),
				array(
					'acf_fc_layout' => 'challenges',
					'heading'       => 'Challenges',
					'points'        => "Traditional reporting solutions do not have adequate customization options.\nNavigating the reports becomes difficult.\nConnecting multiple data sources on a single platform is again a challenge.",
					'text'          => '<p>Our experts will help you bring an end to all these challenges by integrating Crystal Reports with improved customization options, easy navigation features, and access to multiple data sources. You will also be offered ongoing support and maintenance services to meet your evolving reporting needs.</p>',
					'image'         => $entry_photos['Reporting challenges'],
				),
				array(
					'acf_fc_layout' => 'cards',
					'heading'       => 'Key Benefits of Implementing Crystal Reports from Triz Technologies',
					'red'           => 'Triz Technologies',
					'columns'       => '3',
					'items'         => array(
						array( 'icon' => $icons['structure'], 'title' => 'Flexible Reporting Option', 'text' => 'Our SAP Business One experts will allow you to add high flexibility to your reports. We will make use of various parameters and product wizards to create unique reports for your business.' ),
						array( 'icon' => $icons['factory'], 'title' => 'Pixel-Perfect Documents', 'text' => 'We will help you generate pixel-perfect forms and documents using Crystal Reports. With us, you can also export your data in any format you want to without any trouble.' ),
						array( 'icon' => $icons['link'], 'title' => 'Embedding barcodes and images', 'text' => 'Go beyond the traditional reporting methods and embed dynamic images, charts, and barcodes into your report.' ),
					),
				),
			),
		);
	}

	$services_menu[] = array(
		'title' => $title,
		'url'   => '/services/' . $slug . '/',
	);
	triztek_seed_entry( 'triztek_service', $title, $slug, $order++, $fields );
}

// Solutions. SAP Business One Cloud has the copy from its Figma frame.
$solution_titles = array(
	'sap-business-one-on-premise' => 'SAP Business One On Premise',
	'sap-business-one-hana'       => 'SAP Business One HANA',
	'sap-business-one-cloud'      => 'SAP Business One Cloud',
	'sap-business-one-hybrid'     => 'SAP Business One Hybrid',
	'mobility'                    => 'Mobility',
	'e-invoicing'                 => 'E-invoicing',
	'sap-b1-apparel'              => 'SAP B1 Apparel',
);
$order = 0;
foreach ( $solution_titles as $slug => $title ) {
	$fields = triztek_seed_basic_entry( $title, 'solution', $basic_images );

	if ( 'sap-business-one-cloud' === $slug ) {
		$fields = array(
			'landing_hero_tag'     => 'SAP Business One Cloud',
			'landing_hero_heading' => 'SAP Business One. Cloud',
			'landing_hero_red'     => 'SAP Business One.',
			'landing_hero_intro'   => 'SAP Business One is a robust enterprise resource planning (ERP) solution for small and mid-level businesses operating on stringent budgets and Choose Right Partner for SAP Business One.',
			'landing_hero_button'  => $contact_button,
			'landing_hero_image'   => $entry_photos['SAP Business One Cloud'],
			'landing_sections'     => array(
				array(
					'acf_fc_layout' => 'overview',
					'heading'       => 'The Ideal Duo for Modern-day Business Management Solution',
					'red'           => 'Business Management Solution',
					'text'          => '<p>SAP Business One is a robust enterprise resource planning (ERP) solution for small and mid-level businesses operating on stringent budgets and Choose Right Partner for SAP Business One. It empowers companies with myriad capabilities to improve productivity, scalability and streamline workflows.</p>',
					'side_heading'  => 'An Overview of SAP Business One Cloud Solution',
					'side_red'      => 'SAP Business One Cloud',
					'side_points'   => "You can purchase it, and Triz Technologies will host the application in the data centre.\nYou can rent the SAP B1 cloud solution every month.",
				),
				array(
					'acf_fc_layout' => 'tabs',
					'tag'           => 'SAP Business ONE Cloud',
					'heading'       => 'Leverage the Benefits of SAP Business Cloud With Triz Technologies',
					'red'           => 'Triz Technologies',
					'intro'         => '<p>Choose Triz Technologies as a Right Partner for SAP Business One which is empowered by the best SAP experts from different industries. We help you enjoy the benefits of the ERP at affordable implementation costs.</p>',
					'items'         => array(
						array( 'title' => 'Financial management', 'text' => '<p>The cloud ERP helps reduce errors, improve profit margins, drive data-based decisions, and enhance financial reporting.</p>', 'image' => $entry_photos['Financial management'] ),
						array( 'title' => 'Sales and customer management', 'text' => '<p>Track every lead, quote and order in one place, and give customers faster answers.</p>', 'image' => $entry_photos['Sales and customers'] ),
						array( 'title' => 'Purchase and inventory management', 'text' => '<p>Keep stock levels right and automate purchasing across warehouses.</p>', 'image' => $entry_photos['Purchase and inventory'] ),
						array( 'title' => 'Business intelligence', 'text' => '<p>Real-time dashboards and reports help you make decisions from accurate numbers.</p>', 'image' => $entry_photos['Business intelligence'] ),
					),
				),
				array(
					'acf_fc_layout' => 'panel',
					'tag'           => 'Cloud implementation',
					'heading'       => 'Challenges of SAP Business One Cloud implementation',
					'red'           => 'SAP Business One Cloud',
					'items'         => array(
						array( 'icon' => $icons['shield'], 'title' => 'Security and compliance', 'text' => 'Most clients struggle to adopt robust security measures and adhere to industry regulations to protect sensitive data.' ),
						array( 'icon' => $icons['chart'], 'title' => 'Data migration', 'text' => 'Accurate and secure data transfer from legacy or on-premise systems while maintaining data integrity is challenging.' ),
						array( 'icon' => $icons['support'], 'title' => 'Downtime and service disruptions', 'text' => 'Unplanned migration or implementation processes can lead to downtime or service disruptions and impact business operations.' ),
						array( 'icon' => $icons['settings'], 'title' => 'Customization and configuration', 'text' => 'Organizations with unique business processes need advanced customization and configuration, which can be complex and time-consuming.' ),
					),
					'image'         => $entry_photos['Cloud challenges'],
				),
				array(
					'acf_fc_layout' => 'why',
					'tag'           => 'Why CHOOSE Triz Tech?',
					'heading'       => 'Why choose Triz Technologies when switching to SAP Business One Cloud solution?',
					'red'           => 'Triz Technologies',
					'items'         => array(
						array( 'icon' => 'settings', 'title' => 'Zero hardware management', 'text' => 'We will host the software on a third-party server, so you do not have to purchase or maintain any hardware.' ),
						array( 'icon' => 'chart', 'title' => 'Faster deployment', 'text' => 'We follow a detailed road map for the cloud installation, reducing delays and downtime.' ),
						array( 'icon' => 'handshake', 'title' => 'Optimum resource utilisation', 'text' => 'We look after the software, so in-house teams and IT staff can focus on value-adding tasks.' ),
						array( 'icon' => 'shield', 'title' => 'Proper data migration', 'text' => 'Our deployment blueprint includes a well-structured and secure data migration plan.' ),
						array( 'icon' => 'award', 'title' => 'Aligned customization', 'text' => 'We customize the ERP solution to align with your immediate and long-term goals.' ),
						array( 'icon' => 'support', 'title' => 'Continuous Technical Support', 'text' => 'Our dedicated support team provides ongoing assistance, system updates and troubleshooting.' ),
					),
				),
			),
		);
	}

	$solutions_menu[] = array(
		'title' => $title,
		'url'   => '/solutions/' . $slug . '/',
	);
	triztek_seed_entry( 'triztek_solution', $title, $slug, $order++, $fields );
}

// Industries. Process Manufacturing has the copy from its Figma frame; the live site lists about 39 industries.
$industry_titles = array(
	'process-manufacturing'  => 'Process Manufacturing',
	'discrete-manufacturing' => 'Discrete Manufacturing',
	'pharmaceuticals'        => 'Pharmaceuticals',
	'chemicals'              => 'Chemicals',
	'food-and-beverages'     => 'Food and Beverages',
	'oil-and-lubricants'     => 'Oil and Lubricants',
	'apparel-and-textiles'   => 'Apparel and Textiles',
	'distribution'           => 'Distribution',
);
$modules = array(
	array( 'Accounting and Financials', 'All your business’s accounting and financial activities can be carried out in a streamlined manner.' ),
	array( 'TDS, TCS, GST, E-Invoice & E-Way Bill', 'Our ERP solution will help you simplify the taxation process so that you can save yourself from paying unnecessary taxes.' ),
	array( 'CRM & Marketing', 'You can build an enhanced marketing strategy for your business and also offer your customers an extraordinary experience.' ),
	array( 'Sales and Distributions', 'You can easily gain more customers for your business by improving your sales orders, deliveries, receivables, etc.' ),
	array( 'Purchasing and Operations', 'The procurement process can be easily automated, bringing operational efficiency to your business.' ),
	array( 'Batch Production & MRP', 'With ERP services for process manufacturing, activities like Batch Production and Materials Requirement Planning can be improved.' ),
	array( 'Sub-Contracting/Job Work', 'Our ERP solutions are also capable of handling sub-contracting and job work. This further streamlines business operations.' ),
	array( 'Formulation & Packaging', 'SAP Business One takes care of formulation and packing, allowing your business to comply with industry requirements.' ),
	array( 'QC / QA – Quality Control/Assurance', 'You can easily manage production quality and delivery performance by using the SAP Business One production module.' ),
	array( 'Inventory and Warehousing', 'With SAP Business One, you can obtain real-time information on inventory levels and batch movement.' ),
	array( 'Export & Import', 'The product information is maintained on a centralized database to streamline your import/export activities.' ),
	array( 'Mobility & Analytics', 'Now, you can use the analytical power of SAP Business One on your mobile phones to make well-researched decisions.' ),
	array( 'Service Management', 'Manual service tasks are automated, so you need a smaller in-house service management team.' ),
	array( 'Barcoding & Scanning', 'Stock counting and inventory management are more accurate with the barcoding and scanning modules of SAP Business One.' ),
	array( 'Customer/Dealer/ Vendor/ Employee Portal', 'You can manage your customers, dealers, vendors, and employees from a single platform itself.' ),
	array( 'Administration and Management', 'The administration and management work can be handled by the ERP software solution.' ),
);
$module_cards = array();
foreach ( $modules as $n => $module ) {
	$module_cards[] = array(
		'icon'  => $card_icons[ $n % 3 ],
		'title' => $module[0],
		'text'  => $module[1],
	);
}
$order = 0;
foreach ( $industry_titles as $slug => $title ) {
	$fields = triztek_seed_basic_entry( $title, 'industry', $basic_images );

	if ( 'process-manufacturing' === $slug ) {
		$fields = array(
			'landing_hero_tag'     => 'Process Manufacturing | SAP Business One Cloud',
			'landing_hero_heading' => 'SAP Business One Cloud for Process Manufacturing',
			'landing_hero_red'     => 'SAP Business One',
			'landing_hero_intro'   => 'Accelerate production, streamline supply chains, and optimize quality control with an ERP built for precision engineering and agile manufacturing.',
			'landing_hero_button'  => $contact_button,
			'landing_hero_image'   => $entry_photos['Process Manufacturing'],
			'landing_sections'     => array(
				array(
					'acf_fc_layout' => 'overview',
					'heading'       => 'Precision Control for Formula & Batch-Driven Production',
					'red'           => 'Batch-Driven Production',
					'text'          => '<p>SAP Business One eliminates disconnected spreadsheet silos, enforces strict recipe accuracy across every production shift, and tracks yields, co-products, and by-products in real time, giving plant leaders complete operational command.</p>',
					'side_heading'  => 'End-to-End Process Manufacturing Capabilities',
					'side_red'      => 'Capabilities',
					'side_points'   => "Multi-level recipe, formula & active ingredient potency management.\nAutomated batch & lot traceability from raw material receipt to dispatch.\nIntegrated QC/QA testing and Certificate of Analysis (CoA) at every production stage.",
				),
				array(
					'acf_fc_layout' => 'tabs',
					'tag'           => 'SAP Business One Benefits',
					'heading'       => 'Benefits of Implementing SAP ERP for Manufacturing Company with Triz Technologies',
					'red'           => 'Triz Technologies',
					'intro'         => '<p>Partner with Triz Technologies, an authorized SAP Partner, to streamline batch operations, eliminate production bottlenecks, and maximize plant profitability.</p>',
					'items'         => array(
						array( 'title' => 'Greater efficiency', 'text' => '<p>By implementing SAP Business One with Triz Technologies, process manufacturing companies will easily be able to increase their operational efficiency.</p>', 'image' => $entry_photos['Greater efficiency'] ),
						array( 'title' => 'Easier employee management', 'text' => '<p>Shifts, roles and approvals are managed in one system, so teams spend less time on paperwork.</p>', 'image' => $entry_photos['Employee management'] ),
						array( 'title' => 'Accurate invoice management', 'text' => '<p>Invoices are created from orders and deliveries automatically, with taxes calculated correctly.</p>', 'image' => $entry_photos['Invoice management'] ),
						array( 'title' => 'Better inventory management', 'text' => '<p>Real-time stock and batch levels help you avoid shortages and waste.</p>', 'image' => $entry_photos['Inventory management'] ),
						array( 'title' => 'Improved customer satisfaction', 'text' => '<p>Accurate orders and on-time deliveries keep customers coming back.</p>', 'image' => $entry_photos['Customer satisfaction'] ),
					),
				),
				array(
					'acf_fc_layout' => 'cards',
					'tag'           => 'Core ERP Architecture',
					'heading'       => 'Key Modules of SAP Business One: ERP for Process Manufacturing',
					'red'           => 'ERP for Process Manufacturing',
					'columns'       => '4',
					'items'         => $module_cards,
				),
				array(
					'acf_fc_layout' => 'why',
					'tag'           => 'Why CHOOSE Triz Tech?',
					'heading'       => 'Why choose Triz Technologies for Process Manufacturing ERP?',
					'red'           => 'Triz Technologies',
					'intro'         => '<p>Every requirement for an ERP arises out of a need to resolve business process management issues. Our functional team comprises business leaders, strategy makers and software technology experts who know exactly what businesses want out of their ERP implementation.</p>',
					'items'         => $steps,
				),
			),
		);
	} else {
		$fields['landing_sections'][] = array(
			'acf_fc_layout' => 'why',
			'tag'           => 'Why CHOOSE Triz Tech?',
			'heading'       => "Why choose Triz Technologies for {$title} ERP?",
			'red'           => 'Triz Technologies',
			'items'         => $steps,
		);
	}

	$industries_menu[] = array(
		'title' => $title,
		'url'   => '/industries/' . $slug . '/',
	);
	triztek_seed_entry( 'triztek_industry', $title, $slug, $order++, $fields );
}

// Service Areas: pages with the Service Area template, under a Service Areas page.
$areas_page = triztek_seed_page( 'Service Areas', 'service-areas', 'page-templates/service-area.php' );
triztek_seed_fields(
	array(
		'landing_hero_tag'     => 'Service Areas',
		'landing_hero_heading' => 'SAP Business One partner across Eastern India',
		'landing_hero_red'     => 'across Eastern India',
		'landing_hero_intro'   => 'Our consultants implement and support SAP Business One for businesses in Bihar, Assam, Jharkhand and Odisha.',
		'landing_hero_image'   => $entry_photos['Service'],
		'landing_sections'     => array(
			array(
				'acf_fc_layout' => 'why',
				'tag'           => 'Why CHOOSE Triz Tech?',
				'heading'       => 'One partner wherever you work',
				'red'           => 'wherever you work',
				'items'         => $steps,
			),
		),
	),
	$areas_page
);
foreach ( array( 'Bihar', 'Assam', 'Jharkhand', 'Odisha' ) as $area ) {
	$slug    = sanitize_title( $area );
	$area_id = triztek_seed_page( $area, $slug, 'page-templates/service-area.php' );
	wp_update_post(
		array(
			'ID'          => $area_id,
			'post_parent' => $areas_page,
		)
	);
	triztek_seed_fields( triztek_seed_basic_entry( $area, 'area', $basic_images ), $area_id );
	$areas_menu[] = array(
		'title' => $area,
		'url'   => "/service-areas/{$slug}/",
	);
}

// Menus, in the Figma header's order.
triztek_seed_menu(
	'Header',
	'primary',
	array(
		array( 'title' => 'Home', 'url' => '/' ),
		array( 'title' => 'About Us', 'url' => '/about-us/' ),
		array( 'title' => 'Services', 'url' => '/services/', 'children' => $services_menu ),
		array( 'title' => 'Solutions', 'url' => '/solutions/', 'children' => $solutions_menu ),
		array( 'title' => 'Industries', 'url' => '/industries/', 'children' => $industries_menu ),
		array( 'title' => 'Service Areas', 'url' => '/service-areas/', 'children' => $areas_menu ),
		array( 'title' => 'Contact Us', 'url' => '/contact-us/' ),
		array( 'title' => 'Blogs', 'url' => '/blogs/' ),
	)
);
triztek_seed_menu(
	'Quick Links',
	'footer_1',
	array(
		array( 'title' => 'About Us', 'url' => '/about-us/' ),
		array( 'title' => 'Blogs', 'url' => '/blogs/' ),
		array( 'title' => 'SAP B1 Apparel', 'url' => '/solutions/sap-b1-apparel/' ),
		array( 'title' => 'E-invoicing', 'url' => '/solutions/e-invoicing/' ),
	)
);
triztek_seed_menu( 'Our Services', 'footer_2', $services_menu );
triztek_seed_menu( 'Solution', 'footer_3', array_slice( $solutions_menu, 0, 5 ) );
triztek_seed_menu(
	'Footer bottom',
	'footer_bottom',
	array(
		array( 'title' => 'Privacy Policy', 'url' => '/privacy-policy/' ),
		array( 'title' => 'Terms & Conditions', 'url' => '/terms/' ),
	)
);

// Listing pages' banners (Site Settings > Listing Pages).
triztek_seed_fields(
	array(
		'listing_services_tag'       => 'Our Services',
		'listing_services_heading'   => 'SAP Business One Services',
		'listing_services_red'       => 'Services',
		'listing_services_intro'     => 'From implementation to reports and support, everything you need to get the most out of SAP Business One.',
		'listing_solutions_tag'      => 'Solutions',
		'listing_solutions_heading'  => 'SAP Business One Solutions',
		'listing_solutions_red'      => 'Solutions',
		'listing_solutions_intro'    => 'On premise, on HANA, in the cloud or on the move: choose the setup that fits your business.',
		'listing_industries_tag'     => 'Industries',
		'listing_industries_heading' => 'ERP for Every Industry',
		'listing_industries_red'     => 'Every Industry',
		'listing_industries_intro'   => 'SAP Business One set up for the way your industry works.',
	),
	'option'
);

flush_rewrite_rules();

echo "Triz Tech sample content seeded.\n";
