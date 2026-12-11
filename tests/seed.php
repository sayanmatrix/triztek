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
$services = triztek_seed_page(
	'Services',
	'services',
	'page-templates/services.php',
	"<!-- wp:paragraph --><p>{$lorem}</p><!-- /wp:paragraph -->"
);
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

// Menus.
$main_menu = array(
	array( 'title' => 'Home', 'url' => '/' ),
	array( 'title' => 'About Us', 'url' => '/about-us/' ),
	array(
		'title'    => 'Services',
		'url'      => '/services/',
		'children' => array(
			array( 'title' => 'Implementation', 'url' => '/services/#implementation' ),
			array( 'title' => 'Support', 'url' => '/services/#support' ),
			array( 'title' => 'Training', 'url' => '/services/#training' ),
		),
	),
	array( 'title' => 'Solutions', 'url' => '/#what-we-do' ),
	array( 'title' => 'Industries', 'url' => '/#industries' ),
	array( 'title' => 'Blogs', 'url' => '/blogs/' ),
	array( 'title' => 'Contact Us', 'url' => '/contact-us/' ),
);
triztek_seed_menu( 'Header', 'primary', $main_menu );
triztek_seed_menu(
	'Footer company',
	'footer_1',
	array(
		array( 'title' => 'About Us', 'url' => '/about-us/' ),
		array( 'title' => 'Blogs', 'url' => '/blogs/' ),
		array( 'title' => 'Contact Us', 'url' => '/contact-us/' ),
	)
);
triztek_seed_menu(
	'Footer services',
	'footer_2',
	array(
		array( 'title' => 'Implementation', 'url' => '/services/#implementation' ),
		array( 'title' => 'Support', 'url' => '/services/#support' ),
		array( 'title' => 'Training', 'url' => '/services/#training' ),
	)
);
triztek_seed_menu(
	'Footer industries',
	'footer_3',
	array(
		array( 'title' => 'Manufacturing', 'url' => '/#industries' ),
		array( 'title' => 'Distribution', 'url' => '/#industries' ),
		array( 'title' => 'Healthcare', 'url' => '/#industries' ),
	)
);
triztek_seed_menu(
	'Footer bottom',
	'footer_bottom',
	array(
		array( 'title' => 'Privacy Policy', 'url' => '/privacy-policy/' ),
		array( 'title' => 'Terms of Use', 'url' => '/terms/' ),
	)
);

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
				array( 'title' => 'Implementation', 'text' => $lorem, 'image' => $photos['Implementation'], 'link' => triztek_seed_link( 'Learn more', '/services/#implementation' ) ),
				array( 'title' => 'Support', 'text' => $lorem, 'image' => $photos['Support'], 'link' => triztek_seed_link( 'Learn more', '/services/#support' ) ),
				array( 'title' => 'Training', 'text' => $lorem, 'image' => $photos['Training'], 'link' => triztek_seed_link( 'Learn more', '/services/#training' ) ),
			),
			'industries_tag'          => 'Industries',
			'industries_heading'      => 'Experience across industries',
			'industries_intro'        => "<p>{$lorem}</p>",
			'industries_cards'        => array(
				array( 'title' => 'Manufacturing', 'text' => 'Production, quality and costing in one place.', 'photo' => $photos['Manufacturing'], 'link' => home_url( '/services/' ) ),
				array( 'title' => 'Distribution', 'text' => 'Stock, warehouses and deliveries under control.', 'photo' => $photos['Distribution'], 'link' => home_url( '/services/' ) ),
				array( 'title' => 'Healthcare', 'text' => 'Batches, expiry and compliance made simple.', 'photo' => $photos['Healthcare'], 'link' => home_url( '/services/' ) ),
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

// Services: add the Services field values here once its field groups exist in acf-json/.
triztek_seed_fields(
	array(),
	$services
);

flush_rewrite_rules();

echo "Triz Tech sample content seeded.\n";
