<?php
/**
 * Carries a shopper's choices from the product page to the order.
 *
 * @package UthanConfigurator
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cart, checkout and order handling. Only option ids are stored, never prices.
 */
class Uthan_Configurator_Cart {

	const KEY        = 'uthan_config';
	const ORDER_META = '_uthan_config';

	/**
	 * Hooks everything up.
	 */
	public static function init() {
		add_filter( 'woocommerce_add_to_cart_validation', array( __CLASS__, 'validate' ), 10, 6 );
		add_filter( 'woocommerce_add_cart_item_data', array( __CLASS__, 'add_item_data' ), 10, 2 );
		add_action( 'woocommerce_cart_loaded_from_session', array( __CLASS__, 'drop_outdated' ), 5 );
		add_action( 'woocommerce_before_calculate_totals', array( __CLASS__, 'set_prices' ), 20 );
		add_filter( 'woocommerce_get_item_data', array( __CLASS__, 'show_choices' ), 10, 2 );
		add_action( 'woocommerce_checkout_create_order_line_item', array( __CLASS__, 'save_to_order' ), 10, 3 );
		add_filter( 'woocommerce_order_again_cart_item_data', array( __CLASS__, 'order_again' ), 10, 2 );
	}

	/**
	 * Reads the choices sent by the product form.
	 *
	 * @return mixed Untrusted.
	 */
	private static function posted() {
		// Adding to the cart is public and carries no nonce in WooCommerce. The values are checked against the product's own options.
		return isset( $_POST[ self::KEY ] ) ? wp_unslash( $_POST[ self::KEY ] ) : null; // phpcs:ignore WordPress.Security
	}

	/**
	 * Refuses a configurable product without a complete, known set of choices.
	 * WooCommerce runs this for the product form, ?add-to-cart links and the Store API.
	 *
	 * @param bool  $passed       Result so far.
	 * @param int   $product_id   Product.
	 * @param int   $quantity     Quantity.
	 * @param int   $variation_id Unused.
	 * @param array $variations   Unused.
	 * @param array $item_data    Set when a past order is being repeated.
	 * @return bool
	 */
	public static function validate( $passed, $product_id, $quantity = 1, $variation_id = 0, $variations = array(), $item_data = array() ) {
		$config = Uthan_Configurator_Options::get( $product_id );
		if ( ! $passed || ! $config['groups'] ) {
			return $passed;
		}
		$selection = isset( $item_data[ self::KEY ] ) ? $item_data[ self::KEY ] : self::posted();
		if ( null === Uthan_Configurator_Options::validate( $config, $selection ) ) {
			/* translators: %s: product name. */
			wc_add_notice( sprintf( __( 'Please choose the options for “%s” before adding it to your cart.', 'uthan-configurator' ), get_the_title( $product_id ) ), 'error' );
			return false;
		}
		return true;
	}

	/**
	 * Attaches the choices to the cart item. Different choices become separate cart lines.
	 *
	 * @param array $item_data  Cart item data.
	 * @param int   $product_id Product.
	 * @return array
	 */
	public static function add_item_data( $item_data, $product_id ) {
		$config = Uthan_Configurator_Options::get( $product_id );
		if ( ! $config['groups'] ) {
			return $item_data;
		}
		$source    = isset( $item_data[ self::KEY ] ) ? $item_data[ self::KEY ] : self::posted();
		$selection = Uthan_Configurator_Options::validate( $config, $source );
		if ( $selection ) {
			$item_data[ self::KEY ] = $selection;
		}
		return $item_data;
	}

	/**
	 * Removes saved items whose options have since changed, so nobody pays for something no longer offered.
	 *
	 * @param WC_Cart $cart Cart.
	 */
	public static function drop_outdated( $cart ) {
		foreach ( $cart->get_cart() as $key => $item ) {
			$config = Uthan_Configurator_Options::get( $item['data'] );
			if ( ! $config['groups'] && ! isset( $item[ self::KEY ] ) ) {
				continue;
			}
			if ( null === Uthan_Configurator_Options::validate( $config, isset( $item[ self::KEY ] ) ? $item[ self::KEY ] : null ) ) {
				unset( $cart->cart_contents[ $key ] );
				/* translators: %s: product name. */
				$message = sprintf( __( 'The options for “%s” have changed, so we took it out of your cart. Please choose again.', 'uthan-configurator' ), $item['data']->get_name() );
				if ( ! wc_has_notice( $message, 'notice' ) ) {
					wc_add_notice( $message, 'notice' );
				}
			}
		}
	}

	/**
	 * Prices each configured item from the product's current options.
	 *
	 * @param WC_Cart $cart Cart.
	 */
	public static function set_prices( $cart ) {
		foreach ( $cart->get_cart() as $item ) {
			if ( empty( $item[ self::KEY ] ) ) {
				continue;
			}
			$config = Uthan_Configurator_Options::get( $item['data'] );
			// get_data() holds the saved price, without the change made here, so running twice never adds the extras twice.
			$saved = $item['data']->get_data();
			$item['data']->set_price( (float) $saved['price'] + Uthan_Configurator_Options::extra( $config, $item[ self::KEY ] ) );
		}
	}

	/**
	 * Lists the choices under the item in the cart and checkout.
	 *
	 * @param array $data Rows to show.
	 * @param array $item Cart item.
	 * @return array
	 */
	public static function show_choices( $data, $item ) {
		if ( ! empty( $item[ self::KEY ] ) ) {
			foreach ( Uthan_Configurator_Options::chosen( Uthan_Configurator_Options::get( $item['data'] ), $item[ self::KEY ] ) as $row ) {
				$data[] = array(
					'key'   => $row['group']['label'],
					'value' => $row['option']['label'],
				);
			}
		}
		return $data;
	}

	/**
	 * Writes the choices on the order: readable for people, and ids for ordering again.
	 *
	 * @param WC_Order_Item_Product $order_item Order line.
	 * @param string                $key        Cart item key.
	 * @param array                 $item       Cart item.
	 */
	public static function save_to_order( $order_item, $key, $item ) {
		if ( empty( $item[ self::KEY ] ) ) {
			return;
		}
		foreach ( Uthan_Configurator_Options::chosen( Uthan_Configurator_Options::get( $item['data'] ), $item[ self::KEY ] ) as $row ) {
			$order_item->add_meta_data( $row['group']['label'], $row['option']['label'] );
		}
		$order_item->add_meta_data( self::ORDER_META, $item[ self::KEY ], true );
	}

	/**
	 * Restores the choices when a shopper repeats an order.
	 *
	 * @param array                 $item_data  Cart item data.
	 * @param WC_Order_Item_Product $order_item Past order line.
	 * @return array
	 */
	public static function order_again( $item_data, $order_item ) {
		$selection = $order_item->get_meta( self::ORDER_META );
		if ( is_array( $selection ) ) {
			$item_data[ self::KEY ] = $selection;
		}
		return $item_data;
	}
}
