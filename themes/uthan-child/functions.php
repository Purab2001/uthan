<?php
/**
 * Uthan child theme setup.
 *
 * @package Uthan
 */

defined( 'ABSPATH' ) || exit;

/**
 * Loads the child stylesheet after the parent's and WooCommerce's.
 */
function uthan_enqueue_styles() {
	wp_enqueue_style(
		'uthan-style',
		get_stylesheet_uri(),
		array( 'twentytwentyfive-style' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'uthan_enqueue_styles', 20 );

/**
 * Shows the same styles in the editor and turns on the product gallery features.
 */
function uthan_setup() {
	add_editor_style( 'style.css' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'uthan_setup', 20 );

/**
 * Groups the theme's patterns together in the inserter.
 */
function uthan_register_pattern_category() {
	register_block_pattern_category( 'uthan', array( 'label' => __( 'Uthan', 'uthan' ) ) );
}
add_action( 'init', 'uthan_register_pattern_category' );

/**
 * Keeps WooCommerce from adding an account icon to the header: the store uses guest checkout.
 *
 * @param string[] $blocks Names of the blocks about to be inserted.
 * @return string[]
 */
function uthan_remove_account_icon( $blocks ) {
	return array_values( array_diff( $blocks, array( 'woocommerce/customer-account' ) ) );
}
add_filter( 'hooked_block_types', 'uthan_remove_account_icon', 99 );

/**
 * Labels each measurement on the product page, so buyers don't have to guess the order.
 *
 * @param string $text       Formatted dimensions.
 * @param array  $dimensions Length (depth), width and height.
 * @return string
 */
function uthan_label_dimensions( $text, $dimensions ) {
	if ( is_admin() || empty( $dimensions['length'] ) || empty( $dimensions['width'] ) || empty( $dimensions['height'] ) ) {
		return $text;
	}
	return sprintf(
		/* translators: 1: width, 2: depth, 3: height, 4: unit. */
		__( 'W %1$s × D %2$s × H %3$s %4$s', 'uthan' ),
		wc_format_localized_decimal( $dimensions['width'] ),
		wc_format_localized_decimal( $dimensions['length'] ),
		wc_format_localized_decimal( $dimensions['height'] ),
		get_option( 'woocommerce_dimension_unit' )
	);
}
add_filter( 'woocommerce_format_dimensions', 'uthan_label_dimensions', 10, 2 );

/**
 * Shows the lead time beside the configurator's total.
 *
 * @return string
 */
function uthan_configurator_note() {
	return __( 'Made to order in 5 to 6 weeks', 'uthan' );
}
add_filter( 'uthan_configurator_note', 'uthan_configurator_note' );

/**
 * Loads the theme's styles after the configurator's defaults, so the theme's colours win.
 */
function uthan_style_after_configurator() {
	$style = wp_styles()->query( 'uthan-style' );
	if ( $style && wp_style_is( 'uthan-configurator', 'enqueued' ) ) {
		$style->deps[] = 'uthan-configurator';
	}
}
add_action( 'wp_enqueue_scripts', 'uthan_style_after_configurator', 30 );
