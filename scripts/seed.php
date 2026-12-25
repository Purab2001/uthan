<?php
/**
 * Fills a fresh install with Uthan's pages, products and demo checkout settings.
 * Safe to run again: it updates what it made before instead of adding copies.
 *
 * Run with: npm run seed. The Playground demo runs it too, after defining UTHAN_SEED.
 */

if ( ! defined( 'ABSPATH' ) || ! ( defined( 'WP_CLI' ) || defined( 'UTHAN_SEED' ) ) ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/image.php';

switch_theme( 'uthan-child' );

/* Store settings */
$options = array(
	'blogname'                               => 'Uthan',
	'blogdescription'                        => 'Made-to-order furniture in wood, cane and jute',
	'permalink_structure'                    => '/%postname%/',
	'woocommerce_coming_soon'                => 'no',
	'woocommerce_currency'                   => 'USD',
	'woocommerce_price_num_decimals'         => '0',
	'woocommerce_default_country'            => 'BD:BD-13',
	'woocommerce_store_city'                 => 'Dhaka',
	'woocommerce_dimension_unit'             => 'cm',
	'woocommerce_weight_unit'                => 'kg',
	'woocommerce_enable_guest_checkout'      => 'yes',
	'woocommerce_enable_reviews'             => 'no',
	'woocommerce_calc_taxes'                 => 'no',
	'woocommerce_default_catalog_orderby'    => 'menu_order',
	'woocommerce_onboarding_profile'         => array( 'skipped' => true ),
);
foreach ( $options as $key => $value ) {
	update_option( $key, $value );
}

/* Checkout: one clearly labelled demo payment method, one free delivery method */
update_option(
	'woocommerce_cod_settings',
	array(
		'enabled'            => 'yes',
		'title'              => 'Demo order (nothing to pay)',
		'description'        => 'Uthan is a concept store. Placing this order costs nothing and nothing will be delivered.',
		'instructions'       => 'This was a demo order. Nothing will be charged or delivered.',
		'enable_for_methods' => array(),
		'enable_for_virtual' => 'yes',
	)
);
$zone  = new WC_Shipping_Zone( 0 );
$found = false;
foreach ( $zone->get_shipping_methods() as $method ) {
	$found = $found || 'free_shipping' === $method->id;
}
if ( ! $found ) {
	$zone->add_shipping_method( 'free_shipping' );
}

/* Pages */
WC_Install::create_pages();

function uthan_blocks( array $parts ) {
	$html = '';
	foreach ( $parts as $part ) {
		if ( 0 === strpos( $part, '## ' ) ) {
			$html .= "<!-- wp:heading {\"fontSize\":\"x-large\"} -->\n<h2 class=\"wp-block-heading has-x-large-font-size\">" . substr( $part, 3 ) . "</h2>\n<!-- /wp:heading -->\n\n";
		} else {
			$html .= "<!-- wp:paragraph -->\n<p>" . $part . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	return trim( $html );
}

function uthan_page( $slug, $title, $content ) {
	$page = get_page_by_path( $slug );
	return wp_insert_post(
		wp_slash(
			array(
				'ID'           => $page ? $page->ID : 0,
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => $title,
				'post_content' => $content,
			)
		)
	);
}

$home = uthan_page( 'home', 'Home', '' );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );

uthan_page(
	'materials',
	'Materials',
	uthan_blocks(
		array(
			'Every piece uses solid wood with cane or jute. Here is how they differ, so you can pick what suits your room.',
			'## Wood',
			'Mahogany is reddish and even in grain. Jackfruit wood starts out golden and turns a warm brown over the years. Teak is the hardest of the three and copes best with damp rooms.',
			'## Cane',
			'Cane is split into thin strips and woven with gaps. Air passes through it, which makes it a good choice for seat backs.',
			'## Jute',
			'Jute cord is thicker and softer. The weave is closed, so it feels warmer and gives a little more when you sit.',
		)
	)
);
uthan_page(
	'custom-sizes',
	'Custom sizes',
	uthan_blocks(
		array(
			'If a standard size won’t fit, we can draw the piece around your space.',
			'## What to have ready',
			'The width, depth and height you have to work with, the width of your narrowest doorway, and a photo of the spot.',
			'## What happens next',
			'You get a drawing and a fixed price first. Work starts only after you agree to both.',
		)
	)
);
uthan_page(
	'care-guide',
	'Care guide',
	uthan_blocks(
		array(
			'Wood, cane and jute last a long time with very little attention.',
			'## Every week',
			'Brush dust out of the weave with a soft brush and wipe the wood with a dry cloth.',
			'## Twice a year',
			'Rub a little furniture oil into the wood, along the grain. Leave it for an hour and wipe off what is left.',
			'## Things to avoid',
			'Heavy rain, standing water and a spot right beside an air conditioner. Cane and jute loosen when soaked and turn brittle when too dry.',
		)
	)
);
uthan_page(
	'about',
	'About',
	uthan_blocks(
		array(
			'Uthan (উঠান) is the courtyard at the centre of a Bengali home: the shaded, open space where people sit, eat and talk.',
			'It is a concept store, designed and built by <a href="https://abirshahadatpurab.me">Abir Shahadat Purab</a> to show custom WordPress and WooCommerce work. The furniture is imagined, and orders are never charged or delivered.',
		)
	)
);
uthan_page(
	'contact',
	'Contact',
	uthan_blocks(
		array(
			'Uthan is a concept store, so there is no shop to visit.',
			'To talk about the site, or a WordPress project of your own, use the contact form at <a href="https://abirshahadatpurab.me">abirshahadatpurab.me</a>.',
		)
	)
);

/* Remove the sample content WordPress ships with, only while it is untouched */
foreach ( array( array( 'sample-page', 'page' ), array( 'hello-world', 'post' ) ) as $sample ) {
	$post = get_page_by_path( $sample[0], OBJECT, $sample[1] );
	if ( $post && $post->post_date === $post->post_modified ) {
		wp_trash_post( $post->ID );
	}
}

/* Products */
function uthan_image( $name, $alt ) {
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'meta_key'    => '_uthan_seed_image',
			'meta_value'  => $name,
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( $existing ) {
		// wp-env empties the uploads folder when .wp-env.json changes, so put missing files back.
		$file = get_attached_file( $existing[0] );
		if ( ! file_exists( $file ) ) {
			wp_mkdir_p( dirname( $file ) );
			copy( __DIR__ . "/images/$name.webp", $file );
			wp_update_attachment_metadata( $existing[0], wp_generate_attachment_metadata( $existing[0], $file ) );
		}
		return $existing[0];
	}
	$upload = wp_upload_bits( "uthan-$name.webp", null, file_get_contents( __DIR__ . "/images/$name.webp" ) );
	if ( ! empty( $upload['error'] ) ) {
		throw new RuntimeException( $upload['error'] );
	}
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/webp',
			'post_title'     => $alt,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_uthan_seed_image', $name );
	return $id;
}

function uthan_category( $name ) {
	$term = term_exists( $name, 'product_cat' );
	$term = $term ? $term : wp_insert_term( $name, 'product_cat' );
	return (int) $term['term_id'];
}

$weave = '<strong>Weekly:</strong> brush dust out of the weave and wipe the frame with a dry cloth.';
$oil   = '<strong>Twice a year:</strong> rub a little oil into the wood, along the grain.';
$cover = '<strong>Always:</strong> keep it under cover. Shade is fine, but heavy rain will loosen cane and jute.';
$wipe  = '<strong>Weekly:</strong> wipe with a dry cloth, and mop up spills straight away.';

// image, SKU, name, price, category, featured, summary, L x W x H, attributes, alt, care.
$products = array(
	array( 'chair', 'UTH-CHAIR', 'Dokkhin lounge chair', 420, 'Seating', true, 'A low, wide seat with a woven back that lets the breeze through.', array( 72, 68, 78 ), array( 'Seat height' => '40 cm', 'Narrowest doorway' => '74 cm' ), 'Lounge chair with a cane back and marigold cushion', array( $weave, $oil, $cover ) ),
	array( 'stool', 'UTH-MORA', 'Mora stool', 95, 'Seating', true, 'Hand-tied cane, light enough to move with one hand.', array( 38, 38, 45 ), array( 'Material' => 'Cane and mahogany' ), 'Round cane stool with a red seat', array( $weave, $cover ) ),
	array( 'table', 'UTH-ADDA', 'Adda table', 240, 'Tables and storage', true, 'A round top sized for tea, snacks and long talks.', array( 80, 80, 42 ), array( 'Top thickness' => '3 cm' ), 'Round wooden table on four slim legs', array( $wipe, $oil, '<strong>Always:</strong> use a mat under hot cups and pans.' ) ),
	array( 'shelf', 'UTH-TAAK', 'Taak shelf', 310, 'Tables and storage', true, 'Three open shelves for books, bowls and plants.', array( 32, 90, 120 ), array( 'Load per shelf' => '20 kg' ), 'Open wooden shelf holding books and pots', array( $wipe, $oil, '<strong>Always:</strong> fix it to the wall if children are around.' ) ),
	array( 'swing', 'UTH-DOLNA', 'Dolna swing', 380, 'Seating', false, 'A two-person swing on thick jute rope, for a veranda or a large room.', array( 60, 130, 55 ), array( 'Rope length' => '250 cm', 'Material' => 'Mahogany and jute rope' ), 'Wooden swing with a red cushion on jute ropes', array( '<strong>Monthly:</strong> check the ropes and ceiling hooks for wear.', $oil, $cover ) ),
	array( 'lowstool', 'UTH-PIRI', 'Piri low seat', 60, 'Seating', false, 'The kitchen classic: a flat wooden seat, close to the floor.', array( 30, 42, 14 ), array( 'Material' => 'Mahogany' ), 'Low flat wooden seat', array( $wipe, $oil ) ),
	array( 'mat', 'UTH-PATI', 'Pati floor mat', 75, 'Floor and small things', false, 'A cool woven mat in a diamond pattern, with a cotton border.', array( 180, 120, 1 ), array( 'Material' => 'Woven cane with cotton edging' ), 'Woven floor mat with a red and green diamond pattern', array( '<strong>Weekly:</strong> shake it out, then wipe along the weave with a damp cloth.', '<strong>Always:</strong> roll it to store it. Folding cracks the strips.' ) ),
	array( 'basket', 'UTH-JHURI', 'Jhuri basket', 45, 'Floor and small things', false, 'A deep handled basket for laundry, toys or firewood.', array( 40, 40, 38 ), array( 'Material' => 'Cane' ), 'Deep cane basket with a red band and a tall handle', array( $weave, $cover ) ),
);

/* Configurator options, by SKU. The ids match the drawings in the plugin. */
$woods    = array(
	'id'      => 'wood',
	'label'   => 'Wood',
	'default' => 'mahogany',
	'options' => array(
		array( 'id' => 'mahogany', 'label' => 'Mahogany', 'color' => '#A9583A' ),
		array( 'id' => 'jackfruit', 'label' => 'Jackfruit', 'color' => '#CB923F', 'price' => 40 ),
		array( 'id' => 'teak', 'label' => 'Teak', 'color' => '#8F6238', 'price' => 90 ),
	),
);
$configurators = array(
	'UTH-CHAIR' => array(
		'preview' => 'chair',
		'groups'  => array(
			array(
				'id'      => 'size',
				'label'   => 'Size',
				'options' => array(
					array( 'id' => 'one-seat', 'label' => 'One seat', 'width' => 68, 'depth' => 72, 'height' => 78 ),
					array( 'id' => 'two-seats', 'label' => 'Two seats', 'price' => 260, 'width' => 124, 'depth' => 72, 'height' => 78 ),
				),
			),
			$woods,
			array(
				'id'      => 'weave',
				'label'   => 'Weave',
				'options' => array(
					array( 'id' => 'cane', 'label' => 'Cane' ),
					array( 'id' => 'jute', 'label' => 'Jute', 'price' => 25 ),
				),
			),
			array(
				'id'      => 'cushion',
				'label'   => 'Cushion',
				'default' => 'marigold',
				'options' => array(
					array( 'id' => 'none', 'label' => 'None' ),
					array( 'id' => 'marigold', 'label' => 'Marigold', 'color' => '#E9B63B', 'price' => 45 ),
					array( 'id' => 'shutter', 'label' => 'Shutter', 'color' => '#17493C', 'price' => 45 ),
					array( 'id' => 'indigo', 'label' => 'Indigo', 'color' => '#2B3F73', 'price' => 45 ),
				),
			),
		),
	),
	'UTH-ADDA'  => array(
		'preview' => 'table',
		'groups'  => array(
			array(
				'id'      => 'size',
				'label'   => 'Size',
				'options' => array(
					array( 'id' => '80-cm', 'label' => '80 cm', 'width' => 80, 'depth' => 80, 'height' => 42 ),
					array( 'id' => '100-cm', 'label' => '100 cm', 'price' => 70, 'width' => 100, 'depth' => 100, 'height' => 42 ),
				),
			),
			$woods,
		),
	),
	'UTH-TAAK'  => array(
		'preview' => 'shelf',
		'groups'  => array(
			array(
				'id'      => 'size',
				'label'   => 'Size',
				'options' => array(
					array( 'id' => 'three-shelves', 'label' => 'Three shelves', 'width' => 90, 'depth' => 32, 'height' => 120 ),
					array( 'id' => 'four-shelves', 'label' => 'Four shelves', 'price' => 60, 'width' => 90, 'depth' => 32, 'height' => 155 ),
				),
			),
			$woods,
		),
	),
);

foreach ( $products as $order => $row ) {
	list( $image, $sku, $name, $price, $category, $featured, $summary, $size, $attributes, $alt, $care ) = $row;

	$product = wc_get_product( wc_get_product_id_by_sku( $sku ) );
	$product = $product ? $product : new WC_Product_Simple();
	$list    = array();
	foreach ( $attributes as $label => $value ) {
		$attribute = new WC_Product_Attribute();
		$attribute->set_name( $label );
		$attribute->set_options( array( $value ) );
		$attribute->set_visible( true );
		$list[] = $attribute;
	}
	$product->set_props(
		array(
			'name'              => $name,
			'sku'               => $sku,
			'status'            => 'publish',
			'regular_price'     => (string) $price,
			'featured'          => $featured,
			'short_description' => $summary,
			'description'       => uthan_blocks( $care ),
			'length'            => $size[0],
			'width'             => $size[1],
			'height'            => $size[2],
			'attributes'        => $list,
			'image_id'          => uthan_image( $image, $alt ),
			'category_ids'      => array( uthan_category( $category ) ),
			'menu_order'        => $order + 1,
			'reviews_allowed'   => false,
		)
	);
	if ( isset( $configurators[ $sku ] ) && class_exists( 'Uthan_Configurator_Options' ) ) {
		$product->update_meta_data( Uthan_Configurator_Options::META, Uthan_Configurator_Options::sanitize( $configurators[ $sku ] ) );
	}
	$product->save();
}

global $wp_rewrite;
$wp_rewrite->init();
$wp_rewrite->flush_rules( true );
wc_delete_product_transients();
delete_transient( '_wc_activation_redirect' );

echo 'Success: ' . count( $products ) . " products and the store pages are ready.\n";
