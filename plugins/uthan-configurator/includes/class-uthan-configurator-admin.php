<?php
/**
 * The "Configurator" tab on the product edit screen.
 *
 * @package UthanConfigurator
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lets shop staff manage options without code.
 */
class Uthan_Configurator_Admin {

	/**
	 * Hooks everything up.
	 */
	public static function init() {
		add_filter( 'woocommerce_product_data_tabs', array( __CLASS__, 'tab' ) );
		add_action( 'woocommerce_product_data_panels', array( __CLASS__, 'panel' ) );
		add_action( 'woocommerce_admin_process_product_object', array( __CLASS__, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
	}

	/**
	 * Adds the tab.
	 *
	 * @param array $tabs Tabs.
	 * @return array
	 */
	public static function tab( $tabs ) {
		$tabs['uthan_configurator'] = array(
			'label'    => __( 'Configurator', 'uthan-configurator' ),
			'target'   => 'uthan_configurator_panel',
			'class'    => array( 'show_if_simple' ),
			'priority' => 65,
		);
		return $tabs;
	}

	/**
	 * Loads the editor on product screens only.
	 */
	public static function assets() {
		$screen = get_current_screen();
		if ( ! $screen || 'product' !== $screen->id ) {
			return;
		}
		wp_enqueue_style( 'uthan-configurator-admin', plugins_url( 'assets/admin.css', UTHAN_CONFIGURATOR_FILE ), array(), UTHAN_CONFIGURATOR_VERSION );
		wp_enqueue_script( 'uthan-configurator-admin', plugins_url( 'assets/admin.js', UTHAN_CONFIGURATOR_FILE ), array( 'wp-i18n' ), UTHAN_CONFIGURATOR_VERSION, true );
		wp_set_script_translations( 'uthan-configurator-admin', 'uthan-configurator' );
	}

	/**
	 * Prints the panel. The script builds the rows from the saved data.
	 */
	public static function panel() {
		global $product_object;
		$config = Uthan_Configurator_Options::get( $product_object );
		?>
		<div id="uthan_configurator_panel" class="panel woocommerce_options_panel hidden">
			<p class="uthan-admin-intro"><?php esc_html_e( 'Shoppers pick one option from each group. Extra prices are added to the product’s regular or sale price.', 'uthan-configurator' ); ?></p>
			<?php
			woocommerce_wp_select(
				array(
					'id'          => 'uthan_configurator_preview',
					'label'       => __( 'Live drawing', 'uthan-configurator' ),
					'options'     => Uthan_Configurator_Options::previews(),
					'value'       => $config['preview'],
					'desc_tip'    => true,
					'description' => __( 'Replaces the product photos on the product page.', 'uthan-configurator' ),
				)
			);
			?>
			<div id="uthan-configurator-groups"></div>
			<p><button type="button" class="button" id="uthan-configurator-add"><?php esc_html_e( 'Add a group', 'uthan-configurator' ); ?></button></p>
			<input type="hidden" name="uthan_configurator_groups" id="uthan_configurator_groups" value="<?php echo esc_attr( wp_json_encode( $config['groups'] ) ); ?>">
		</div>
		<?php
	}

	/**
	 * Saves the options. WooCommerce has already checked the nonce and the user's permission.
	 *
	 * @param WC_Product $product Product being saved.
	 */
	public static function save( $product ) {
		if ( ! isset( $_POST['uthan_configurator_groups'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			return;
		}
		$groups = json_decode( wp_unslash( $_POST['uthan_configurator_groups'] ), true ); // phpcs:ignore WordPress.Security
		if ( ! is_array( $groups ) ) {
			return; // Broken data: keep what was saved before.
		}
		$config = Uthan_Configurator_Options::sanitize(
			array(
				'preview' => isset( $_POST['uthan_configurator_preview'] ) ? sanitize_key( wp_unslash( $_POST['uthan_configurator_preview'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
				'groups'  => $groups,
			)
		);
		if ( $config['groups'] ) {
			$product->update_meta_data( Uthan_Configurator_Options::META, $config );
		} else {
			$product->delete_meta_data( Uthan_Configurator_Options::META );
		}
	}
}
