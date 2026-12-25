<?php
/**
 * Checks pricing, validation and orders against a real WooCommerce cart.
 * Makes its own product and order, then deletes them. Run with: npm test
 *
 * @package UthanConfigurator
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$failed = 0;
$check  = function ( $name, $actual, $expected ) use ( &$failed ) {
	$ok = $actual === $expected;
	$failed += $ok ? 0 : 1;
	WP_CLI::log( ( $ok ? 'ok    ' : 'FAIL  ' ) . $name . ( $ok ? '' : ' (got ' . wp_json_encode( $actual ) . ', wanted ' . wp_json_encode( $expected ) . ')' ) );
};
$raw = array(
	'preview' => 'chair',
	'groups'  => array(
		array(
			'id'      => 'size',
			'label'   => 'Size',
			'options' => array(
				array( 'id' => 'small', 'label' => 'Small' ),
				array( 'id' => 'big', 'label' => 'Big', 'price' => '260' ),
			),
		),
		array(
			'label'   => 'Wood',
			'default' => 'teak',
			'options' => array(
				array( 'label' => 'Mahogany', 'color' => '#A9583A' ),
				array( 'label' => 'Teak', 'price' => '90.50', 'color' => 'red;}<script>' ),
				array( 'label' => 'Teak', 'price' => '-50' ),
				array( 'label' => '' ),
			),
		),
		array( 'label' => 'Empty', 'options' => array() ),
	),
);

/* Cleaning */
$config = Uthan_Configurator_Options::sanitize( $raw );
$check( 'groups without options are dropped', count( $config['groups'] ), 2 );
$check( 'ids come from labels and never repeat', array_column( $config['groups'][1]['options'], 'id' ), array( 'mahogany', 'teak', 'teak-2' ) );
$check( 'bad colours are removed', $config['groups'][1]['options'][1]['color'], '' );
$check( 'negative prices become zero', (float) $config['groups'][1]['options'][2]['price'], 0.0 );
$check( 'unknown drawings are refused', Uthan_Configurator_Options::sanitize( array( 'preview' => '../../wp-config' ) )['preview'], '' );
$check( 'cleaning twice changes nothing', Uthan_Configurator_Options::sanitize( $config ), $config );
$check( 'defaults', Uthan_Configurator_Options::defaults( $config ), array( 'size' => 'small', 'wood' => 'teak' ) );

$product = new WC_Product_Simple();
$product->set_name( 'Configurator test' );
$product->set_regular_price( '420' );
$product->update_meta_data( Uthan_Configurator_Options::META, $config );
$id    = $product->save();
$order = null;

try {
	wc_load_cart();
	$cart = WC()->cart;
	$cart->empty_cart();
	$add = function ( $selection, $extra = array() ) use ( $cart, $id ) {
		$_POST = array_merge( null === $selection ? array() : array( 'uthan_config' => $selection ), $extra );
		wc_clear_notices();
		$passed = apply_filters( 'woocommerce_add_to_cart_validation', true, $id, 1 );
		$key    = $passed ? $cart->add_to_cart( $id, 1 ) : false;
		$_POST  = array();
		return $key;
	};

	/* Refusals */
	$check( 'no choices is refused', $add( null ), false );
	$check( 'a missing group is refused', $add( array( 'size' => 'big' ) ), false );
	$check( 'an unknown option is refused', $add( array( 'size' => 'big', 'wood' => 'gold' ) ), false );
	$check( 'nested values are refused', $add( array( 'size' => array( 'big' ), 'wood' => 'teak' ) ), false );
	$check( 'a refusal explains itself', wc_notice_count( 'error' ), 1 );

	/* Prices */
	$key = $add( array( 'size' => 'big', 'wood' => 'teak' ), array( 'price' => '1', 'uthan_price' => '1' ) );
	$cart->calculate_totals();
	$check( 'server price ignores posted prices', (float) $cart->get_cart_item( $key )['data']->get_price(), 770.5 );
	$cart->calculate_totals();
	$cart->calculate_totals();
	$check( 'recalculating never adds extras twice', (float) $cart->get_cart_item( $key )['data']->get_price(), 770.5 );
	$check( 'same choices share a line', $add( array( 'size' => 'big', 'wood' => 'teak' ) ), $key );
	$check( 'different choices get their own line', $add( array( 'size' => 'small', 'wood' => 'mahogany' ) ) !== $key, true );
	$cart->calculate_totals();
	$check( 'cart subtotal', (float) $cart->get_subtotal(), 1961.0 );
	$check( 'choices are listed in the cart', wp_list_pluck( apply_filters( 'woocommerce_get_item_data', array(), $cart->get_cart_item( $key ) ), 'value' ), array( 'Big', 'Teak' ) );

	/* Order */
	$order = wc_create_order();
	WC()->checkout()->create_order_line_items( $order, $cart );
	$order->save();
	$line = current( $order->get_items() );
	$check( 'order line total', (float) $line->get_total(), 1541.0 );
	$check( 'order shows the choices', array( $line->get_meta( 'Size' ), $line->get_meta( 'Wood' ) ), array( 'Big', 'Teak' ) );
	$again = apply_filters( 'woocommerce_order_again_cart_item_data', array(), $line, $order );
	$check( 'ordering again keeps the choices', $again, array( 'uthan_config' => array( 'size' => 'big', 'wood' => 'teak' ) ) );
	$check( 'ordering again passes the check', apply_filters( 'woocommerce_add_to_cart_validation', true, $id, 1, 0, array(), $again ), true );

	/* Options change while something is in the cart */
	array_splice( $config['groups'][0]['options'], 1, 1 );
	$product->update_meta_data( Uthan_Configurator_Options::META, $config );
	$product->save();
	foreach ( $cart->cart_contents as $k => $item ) {
		$cart->cart_contents[ $k ]['data'] = wc_get_product( $id );
	}
	do_action( 'woocommerce_cart_loaded_from_session', $cart );
	$check( 'items with a withdrawn option leave the cart', count( $cart->get_cart() ), 1 );

	/* Store API */
	$request = new WP_REST_Request( 'POST', '/wc/store/v1/cart/add-item' );
	$request->set_header( 'Nonce', wp_create_nonce( 'wc_store_api' ) );
	$request->set_body_params( array( 'id' => $id, 'quantity' => 1 ) );
	$response = rest_do_request( $request );
	$check( 'Store API cannot skip the choices', array( $response->get_status(), count( $cart->get_cart() ) ), array( 400, 1 ) );
} finally {
	WC()->cart->empty_cart();
	if ( $order ) {
		$order->delete( true );
	}
	wp_delete_post( $id, true );
}

$failed ? WP_CLI::error( "$failed checks failed." ) : WP_CLI::success( 'All checks passed.' );
