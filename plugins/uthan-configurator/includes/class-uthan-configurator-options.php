<?php
/**
 * The options a product offers, and the rules for choosing and pricing them.
 *
 * @package UthanConfigurator
 */

defined( 'ABSPATH' ) || exit;

/**
 * Reads, cleans and prices a product's options.
 */
class Uthan_Configurator_Options {

	const META = '_uthan_configurator';

	/**
	 * Drawings that ship with the plugin.
	 *
	 * @return array<string, string> Drawing id => label.
	 */
	public static function previews() {
		return array(
			''      => __( 'None: keep the product photos', 'uthan-configurator' ),
			'chair' => __( 'Lounge chair', 'uthan-configurator' ),
			'table' => __( 'Round table', 'uthan-configurator' ),
			'shelf' => __( 'Open shelf', 'uthan-configurator' ),
		);
	}

	/**
	 * Gets a product's options.
	 *
	 * @param WC_Product|int $product Product or its id.
	 * @return array{preview: string, groups: array} Groups are empty when the product isn't configurable.
	 */
	public static function get( $product ) {
		$product = is_numeric( $product ) ? wc_get_product( $product ) : $product;
		$empty   = array(
			'preview' => '',
			'groups'  => array(),
		);
		if ( ! $product instanceof WC_Product || ! $product->is_type( 'simple' ) ) {
			return $empty;
		}
		$saved = $product->get_meta( self::META );
		return is_array( $saved ) && ! empty( $saved['groups'] ) ? array_merge( $empty, $saved ) : $empty;
	}

	/**
	 * Whether shoppers can configure this product.
	 *
	 * @param WC_Product|int $product Product or its id.
	 * @return bool
	 */
	public static function has( $product ) {
		return (bool) self::get( $product )['groups'];
	}

	/**
	 * Cleans options coming from the admin screen or a script. Unusable rows are dropped.
	 *
	 * @param mixed $raw Untrusted data.
	 * @return array{preview: string, groups: array}
	 */
	public static function sanitize( $raw ) {
		$raw     = is_array( $raw ) ? $raw : array();
		$preview = isset( $raw['preview'] ) && is_string( $raw['preview'] ) ? $raw['preview'] : '';
		$clean   = array(
			'preview' => array_key_exists( $preview, self::previews() ) ? $preview : '',
			'groups'  => array(),
		);

		$group_ids = array();
		foreach ( isset( $raw['groups'] ) && is_array( $raw['groups'] ) ? $raw['groups'] : array() as $group ) {
			$label = self::text( $group, 'label' );
			if ( '' === $label ) {
				continue;
			}
			$options    = array();
			$option_ids = array();
			foreach ( isset( $group['options'] ) && is_array( $group['options'] ) ? $group['options'] : array() as $option ) {
				$name = self::text( $option, 'label' );
				if ( '' === $name ) {
					continue;
				}
				$item = array(
					'id'    => self::unique_id( self::text( $option, 'id' ), $name, $option_ids ),
					'label' => $name,
					'price' => max( 0, (float) wc_format_decimal( self::text( $option, 'price' ) ) ),
					'color' => (string) sanitize_hex_color( self::text( $option, 'color' ) ),
				);
				foreach ( array( 'width', 'depth', 'height' ) as $side ) {
					$item[ $side ] = max( 0, (float) wc_format_decimal( self::text( $option, $side ) ) );
				}
				$options[] = $item;
			}
			if ( ! $options ) {
				continue;
			}
			$group_id = self::unique_id( self::text( $group, 'id' ), $label, $group_ids );
			$default  = self::text( $group, 'default' );

			$clean['groups'][] = array(
				'id'      => $group_id,
				'label'   => $label,
				'default' => in_array( $default, $option_ids, true ) ? $default : $option_ids[0],
				'options' => $options,
			);
		}
		return $clean;
	}

	/**
	 * Checks a shopper's choices. Every group needs exactly one option that still exists.
	 *
	 * @param array $config    The product's options.
	 * @param mixed $selection Untrusted choices, as group id => option id.
	 * @return array|null Clean choices, or null when something is missing or unknown.
	 */
	public static function validate( $config, $selection ) {
		if ( ! is_array( $selection ) || ! $config['groups'] ) {
			return null;
		}
		$clean = array();
		foreach ( $config['groups'] as $group ) {
			$choice = isset( $selection[ $group['id'] ] ) ? $selection[ $group['id'] ] : null;
			if ( ! is_string( $choice ) || ! in_array( $choice, array_column( $group['options'], 'id' ), true ) ) {
				return null;
			}
			$clean[ $group['id'] ] = $choice;
		}
		return $clean;
	}

	/**
	 * The choices shown before the shopper changes anything.
	 *
	 * @param array $config The product's options.
	 * @return array
	 */
	public static function defaults( $config ) {
		return array_column( $config['groups'], 'default', 'id' );
	}

	/**
	 * Lists the chosen options in display order.
	 *
	 * @param array $config    The product's options.
	 * @param array $selection Validated choices.
	 * @return array[] Each with 'group' and 'option'.
	 */
	public static function chosen( $config, $selection ) {
		$chosen = array();
		foreach ( $config['groups'] as $group ) {
			foreach ( $group['options'] as $option ) {
				if ( isset( $selection[ $group['id'] ] ) && $selection[ $group['id'] ] === $option['id'] ) {
					$chosen[] = array(
						'group'  => $group,
						'option' => $option,
					);
				}
			}
		}
		return $chosen;
	}

	/**
	 * Adds up what the chosen options cost on top of the product's own price.
	 *
	 * @param array $config    The product's options.
	 * @param array $selection Validated choices.
	 * @return float
	 */
	public static function extra( $config, $selection ) {
		$extra = 0.0;
		foreach ( self::chosen( $config, $selection ) as $row ) {
			$extra += $row['option']['price'];
		}
		return $extra;
	}

	/**
	 * Reads a scalar field as trimmed plain text.
	 *
	 * @param mixed  $row Row.
	 * @param string $key Field.
	 * @return string
	 */
	private static function text( $row, $key ) {
		return is_array( $row ) && isset( $row[ $key ] ) && is_scalar( $row[ $key ] ) ? sanitize_text_field( (string) $row[ $key ] ) : '';
	}

	/**
	 * Keeps an existing id, or makes one from the label, without repeats.
	 *
	 * @param string   $id    Existing id, if any.
	 * @param string   $label Label to fall back on.
	 * @param string[] $used  Ids taken so far. The new one is added.
	 * @return string
	 */
	private static function unique_id( $id, $label, &$used ) {
		$base = sanitize_key( $id );
		$base = $base ? $base : sanitize_key( sanitize_title( $label ) );
		$base = $base ? $base : 'option';
		$next = $base;
		for ( $n = 2; in_array( $next, $used, true ); $n++ ) {
			$next = $base . '-' . $n;
		}
		$used[] = $next;
		return $next;
	}
}
