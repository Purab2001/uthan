<?php
/**
 * What shoppers see: options, live drawing and price.
 *
 * @package UthanConfigurator
 */

defined( 'ABSPATH' ) || exit;

/**
 * Product page and shop listing output.
 */
class Uthan_Configurator_Product_Page {

	/**
	 * Hooks everything up.
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ), 15 );
		add_filter( 'body_class', array( __CLASS__, 'body_class' ) );
		add_action( 'woocommerce_before_add_to_cart_button', array( __CLASS__, 'options' ) );
		add_action( 'woocommerce_after_add_to_cart_button', array( __CLASS__, 'close' ) );
		add_filter( 'wc_get_template', array( __CLASS__, 'preview_template' ), 10, 2 );

		add_filter( 'woocommerce_get_price_html', array( __CLASS__, 'from_price' ), 10, 2 );
		add_filter( 'woocommerce_product_supports', array( __CLASS__, 'no_ajax' ), 10, 3 );
		add_filter( 'woocommerce_product_has_options', array( __CLASS__, 'has_options' ), 10, 2 );
		add_filter( 'woocommerce_product_add_to_cart_url', array( __CLASS__, 'listing_url' ), 10, 2 );
		add_filter( 'woocommerce_product_add_to_cart_text', array( __CLASS__, 'listing_text' ), 10, 2 );
	}

	/**
	 * The product being viewed, when it can be configured.
	 *
	 * @return WC_Product|null
	 */
	private static function current() {
		$product = is_product() ? wc_get_product( get_queried_object_id() ) : null;
		return $product && Uthan_Configurator_Options::has( $product ) ? $product : null;
	}

	/**
	 * Loads the script and styles, only where needed.
	 */
	public static function assets() {
		if ( ! self::current() ) {
			return;
		}
		wp_enqueue_style( 'uthan-configurator', plugins_url( 'assets/configurator.css', UTHAN_CONFIGURATOR_FILE ), array(), UTHAN_CONFIGURATOR_VERSION );
		wp_enqueue_script(
			'uthan-configurator',
			plugins_url( 'assets/configurator.js', UTHAN_CONFIGURATOR_FILE ),
			array(),
			UTHAN_CONFIGURATOR_VERSION,
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}

	/**
	 * Lets themes style configurable products.
	 *
	 * @param string[] $classes Body classes.
	 * @return string[]
	 */
	public static function body_class( $classes ) {
		if ( self::current() ) {
			$classes[] = 'uthan-configurable';
		}
		return $classes;
	}

	/**
	 * The choices to show first: what was just submitted, else the defaults.
	 *
	 * @param array $config The product's options.
	 * @return array
	 */
	private static function selection( $config ) {
		$posted = isset( $_POST[ Uthan_Configurator_Cart::KEY ] ) ? wp_unslash( $_POST[ Uthan_Configurator_Cart::KEY ] ) : null; // phpcs:ignore WordPress.Security
		$posted = Uthan_Configurator_Options::validate( $config, $posted );
		return $posted ? $posted : Uthan_Configurator_Options::defaults( $config );
	}

	/**
	 * An amount as shoppers should see it, following the store's tax display.
	 *
	 * @param WC_Product $product Product.
	 * @param float      $amount  Amount.
	 * @return float
	 */
	private static function display( $product, $amount ) {
		return $amount ? (float) wc_get_price_to_display( $product, array( 'price' => $amount ) ) : 0.0;
	}

	/**
	 * Prints the options inside WooCommerce's own form, so they work without JavaScript.
	 */
	public static function options() {
		global $product;
		$config = Uthan_Configurator_Options::get( $product );
		if ( ! $config['groups'] ) {
			return;
		}
		$selection = self::selection( $config );
		$base      = self::display( $product, (float) $product->get_price() );
		$total     = $base;
		$parts     = array();
		$money     = array(
			'format'   => get_woocommerce_price_format(),
			'symbol'   => html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ),
			'decimals' => wc_get_price_decimals(),
			'point'    => wc_get_price_decimal_separator(),
			'comma'    => wc_get_price_thousand_separator(),
		);
		foreach ( Uthan_Configurator_Options::chosen( $config, $selection ) as $row ) {
			$extra  = self::display( $product, $row['option']['price'] );
			$total += $extra;
			if ( $extra ) {
				$parts[] = $row['group']['label'] . ' ' . self::plain_price( $extra );
			}
		}
		?>
		<div class="uthan-config" data-base="<?php echo esc_attr( $base ); ?>" data-money="<?php echo esc_attr( wp_json_encode( $money ) ); ?>" data-included="<?php esc_attr_e( 'Included', 'uthan-configurator' ); ?>" data-base-label="<?php esc_attr_e( 'Base', 'uthan-configurator' ); ?>">
			<?php foreach ( $config['groups'] as $group ) : ?>
				<fieldset class="uthan-config__group" data-group="<?php echo esc_attr( $group['id'] ); ?>" data-label="<?php echo esc_attr( $group['label'] ); ?>">
					<legend><?php echo esc_html( $group['label'] ); ?><span class="uthan-config__extra" aria-hidden="true"></span></legend>
					<div class="uthan-config__options">
						<?php
						foreach ( $group['options'] as $option ) :
							$extra = self::display( $product, $option['price'] );
							$size  = $option['width'] && $option['depth'] && $option['height'] ? wc_format_dimensions(
								array(
									'length' => $option['depth'],
									'width'  => $option['width'],
									'height' => $option['height'],
								)
							) : '';
							?>
							<label class="uthan-config__option">
								<input type="radio" required
									name="<?php echo esc_attr( Uthan_Configurator_Cart::KEY . '[' . $group['id'] . ']' ); ?>"
									value="<?php echo esc_attr( $option['id'] ); ?>"
									data-price="<?php echo esc_attr( $extra ); ?>"
									data-color="<?php echo esc_attr( $option['color'] ); ?>"
									data-size="<?php echo esc_attr( html_entity_decode( $size, ENT_QUOTES, 'UTF-8' ) ); ?>"
									<?php checked( $selection[ $group['id'] ], $option['id'] ); ?>>
								<?php if ( $option['color'] ) : ?>
									<span class="uthan-config__swatch" style="background:<?php echo esc_attr( $option['color'] ); ?>"></span>
								<?php endif; ?>
								<span><?php echo esc_html( $option['label'] ); ?></span>
								<?php if ( $extra ) : ?>
									<span class="uthan-config__price"><?php echo esc_html( '+' . self::plain_price( $extra ) ); ?></span>
								<?php endif; ?>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>
			<?php endforeach; ?>
		</div>
		<div class="uthan-config-buy">
			<div class="uthan-config-buy__top">
				<output class="uthan-config-buy__total" aria-live="polite"><?php echo esc_html( self::plain_price( $total ) ); ?></output>
				<?php
				/**
				 * Filters the short note beside the total, such as a lead time.
				 *
				 * @param string     $note    Note. Empty by default.
				 * @param WC_Product $product Product.
				 */
				$note = apply_filters( 'uthan_configurator_note', '', $product );
				if ( $note ) {
					echo '<span>' . esc_html( $note ) . '</span>';
				}
				?>
			</div>
			<p class="uthan-config-buy__sum"><?php echo esc_html( implode( ' + ', array_merge( array( __( 'Base', 'uthan-configurator' ) . ' ' . self::plain_price( $base ) ), $parts ) ) ); ?></p>
			<div class="uthan-config-buy__add">
		<?php
	}

	/**
	 * Closes the price panel after the add to cart button.
	 */
	public static function close() {
		global $product;
		if ( Uthan_Configurator_Options::has( $product ) ) {
			echo '</div></div>';
		}
	}

	/**
	 * A price as plain text.
	 *
	 * @param float $amount Amount.
	 * @return string
	 */
	private static function plain_price( $amount ) {
		return html_entity_decode( wp_strip_all_tags( wc_price( $amount ) ), ENT_QUOTES, 'UTF-8' );
	}

	/**
	 * Shows the live drawing in place of the photos, when the product has one.
	 *
	 * @param string $template      Template file.
	 * @param string $template_name Template name.
	 * @return string
	 */
	public static function preview_template( $template, $template_name ) {
		global $product;
		if ( 'single-product/product-image.php' !== $template_name || ! is_product() || ! $product instanceof WC_Product ) {
			return $template;
		}
		$config = Uthan_Configurator_Options::get( $product );
		return $config['groups'] && $config['preview'] ? UTHAN_CONFIGURATOR_DIR . '/previews/preview.php' : $template;
	}

	/**
	 * Prints attributes that show a drawing layer only for one option.
	 *
	 * @param string $group     Group id.
	 * @param string $option    Option id.
	 * @param array  $selection Current choices.
	 * @param bool   $show      True to show for that option, false to hide for it.
	 */
	public static function layer( $group, $option, $selection, $show = true ) {
		$match = isset( $selection[ $group ] ) && $selection[ $group ] === $option;
		printf( ' data-%s="%s"%s', $show ? 'show' : 'hide', esc_attr( $group . ':' . $option ), $match === $show ? '' : ' style="display:none"' );
	}

	/**
	 * Data for the drawing template.
	 *
	 * @param WC_Product $product Product.
	 * @return array{preview: string, selection: array, style: string}
	 */
	public static function preview_data( $product ) {
		$config    = Uthan_Configurator_Options::get( $product );
		$selection = self::selection( $config );
		$style     = '';
		foreach ( Uthan_Configurator_Options::chosen( $config, $selection ) as $row ) {
			if ( $row['option']['color'] ) {
				$style .= '--uc-' . $row['group']['id'] . ':' . $row['option']['color'] . ';';
			}
		}
		return array(
			'preview'   => $config['preview'],
			'selection' => $selection,
			'style'     => $style,
		);
	}

	/**
	 * Adds "From" where the final price depends on the choices.
	 *
	 * @param string     $html    Price.
	 * @param WC_Product $product Product.
	 * @return string
	 */
	public static function from_price( $html, $product ) {
		if ( '' === $html || is_admin() || ! Uthan_Configurator_Options::has( $product ) ) {
			return $html;
		}
		/* translators: %s: lowest price. */
		return sprintf( __( 'From %s', 'uthan-configurator' ), $html );
	}

	/**
	 * Sends shoppers to the product page instead of adding straight from a listing.
	 *
	 * @param bool       $supports Result so far.
	 * @param string     $feature  Feature.
	 * @param WC_Product $product  Product.
	 * @return bool
	 */
	public static function no_ajax( $supports, $feature, $product ) {
		return 'ajax_add_to_cart' === $feature && $supports ? ! Uthan_Configurator_Options::has( $product ) : $supports;
	}

	/**
	 * Tells WooCommerce that choices are needed.
	 *
	 * @param bool       $has     Result so far.
	 * @param WC_Product $product Product.
	 * @return bool
	 */
	public static function has_options( $has, $product ) {
		return $has || Uthan_Configurator_Options::has( $product );
	}

	/**
	 * Links listing buttons to the product page.
	 *
	 * @param string     $url     URL.
	 * @param WC_Product $product Product.
	 * @return string
	 */
	public static function listing_url( $url, $product ) {
		return Uthan_Configurator_Options::has( $product ) ? $product->get_permalink() : $url;
	}

	/**
	 * Labels listing buttons.
	 *
	 * @param string     $text    Label.
	 * @param WC_Product $product Product.
	 * @return string
	 */
	public static function listing_text( $text, $product ) {
		return $product->is_purchasable() && $product->is_in_stock() && Uthan_Configurator_Options::has( $product ) ? __( 'Customise', 'uthan-configurator' ) : $text;
	}
}
