<?php
/**
 * Plugin Name: Uthan Configurator
 * Description: Lets shoppers choose a product's size and materials, with a live drawing and price. Prices are always worked out on the server.
 * Version: 0.1.0
 * Author: Abir Shahadat Purab
 * Author URI: https://abirshahadatpurab.me
 * Requires at least: 7.1
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: uthan-configurator
 *
 * @package UthanConfigurator
 */

defined( 'ABSPATH' ) || exit;

define( 'UTHAN_CONFIGURATOR_VERSION', '0.1.0' );
define( 'UTHAN_CONFIGURATOR_FILE', __FILE__ );
define( 'UTHAN_CONFIGURATOR_DIR', __DIR__ );

add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

add_action(
	'plugins_loaded',
	function () {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}
		require_once __DIR__ . '/includes/class-uthan-configurator-options.php';
		require_once __DIR__ . '/includes/class-uthan-configurator-cart.php';
		require_once __DIR__ . '/includes/class-uthan-configurator-product-page.php';

		Uthan_Configurator_Cart::init();
		Uthan_Configurator_Product_Page::init();

		if ( is_admin() ) {
			require_once __DIR__ . '/includes/class-uthan-configurator-admin.php';
			Uthan_Configurator_Admin::init();
		}
	}
);
