<?php
/**
 * Color or Image Variation Swatches for WooCommerce - Frontend
 *
 * Shows the swatches on the product page
 *
 * @version 2.0.0
 * @since   1.0.0
 * @author  WPFactory.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

if ( ! class_exists( 'Alg_WC_CIVS_Frontend' ) ) {

	class Alg_WC_CIVS_Frontend {

		/**
		 * Constructor.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 */
		function __construct() {
			add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ), 11 );
			add_action( 'wp_enqueue_scripts', array( $this, 'add_style_options' ), 12 );
			add_filter( 'woocommerce_dropdown_variation_attribute_options_html', array( $this, 'woocommerce_dropdown_variation_attribute_options_html', ), 999, 2 );
		}

		/**
		 * Checks a yes or no option.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param string $option Option name.
		 *
		 * @return bool
		 */
		public function is_on( $option ) {
			return 'yes' === get_option( $option, 'no' );
		}

		/**
		 * Gets the swatch size in pixels.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return int
		 */
		public function get_size() {
			$size = absint( get_option( Alg_WC_CIVS_Settings_General::OPTION_SIZE, 36 ) );
			return $size ? min( 200, max( 16, $size ) ) : 36;
		}

		/**
		 * Gets the CSS classes that change the look.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return array
		 */
		public function get_style_classes() {
			$classes = array();
			$shape   = get_option( Alg_WC_CIVS_Settings_General::OPTION_SHAPE, 'square' );
			if ( in_array( $shape, array( 'rounded', 'circle' ), true ) ) {
				$classes[] = 'is-' . $shape;
			}
			if ( $this->is_on( Alg_WC_CIVS_Settings_General::OPTION_FULL_COLOR ) ) {
				$classes[] = 'is-full-color';
			}
			if ( $this->is_on( Alg_WC_CIVS_Settings_General::OPTION_TOOLTIP ) ) {
				$classes[] = 'has-tooltip';
			}
			$unavailable = apply_filters( 'alg_wc_civs_unavailable_style', 'fade' );
			if ( 'fade' !== $unavailable ) {
				$classes[] = 'unavailable-' . $unavailable;
			}
			return $classes;
		}

		/**
		 * Adds the Html for the new attributes
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 */
		public function woocommerce_dropdown_variation_attribute_options_html( $html, $args ) {
			$attribute = $args['attribute'];
			if ( empty( $attribute ) || empty( $args['product'] ) || ! is_a( $args['product'], 'WC_Product' ) ) {
				return $html;
			}

			$attr_taxonomy = color_or_image_variation_swatches_for_wc()->get_wc_functions()->get_attribute_taxonomy_by_attribute( $attribute );
			$custom_html   = '';

			if ( ! empty( $attr_taxonomy ) && $attr_taxonomy->valid ) {
				switch ( $attr_taxonomy->attribute_type ) {
					case 'alg_wc_civs_color':
						$custom_html = $this->get_color_html( $args, $attr_taxonomy );
						break;
					case 'alg_wc_civs_label':
						$custom_html = $this->get_label_html( $args, $attr_taxonomy );
						break;
					case 'alg_wc_civs_image':
						$custom_html = $this->get_image_html( $args, $attr_taxonomy );
						break;
				}
			} elseif ( $this->is_on( Alg_WC_CIVS_Settings_General::OPTION_AUTO_LABELS ) ) {
				$custom_html = $this->get_swatches_html( 'auto', $args );
			}

			// Without swatches the dropdown must stay visible.
			if ( '' === $custom_html ) {
				return $html;
			}

			return '<div data-attribute="' . esc_attr( $attribute ) . '" class="alg-wc-civs-original-select">' . $html . '</div>' . $custom_html;
		}

		/**
		 * Creates the color type attribute
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 */
		function get_color_html( $args, $attr_taxonomy ) {
			return $this->get_swatches_html( 'color', $args );
		}

		/**
		 * Creates the label type attribute
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 */
		function get_label_html( $args, $attr_taxonomy ) {
			return $this->get_swatches_html( 'label', $args );
		}

		/**
		 * Creates the image type attribute
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 */
		function get_image_html( $args, $attr_taxonomy ) {
			return $this->get_swatches_html( 'image', $args );
		}

		/**
		 * Gets the values of an attribute that a product uses.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param WC_Product $product   Product.
		 * @param string     $attribute Attribute name.
		 * @param array      $options   Values in use, or an empty array for all variation values.
		 *
		 * @return array Items with "value", "name" and "term" (null for an attribute made on the product itself).
		 */
		public function get_items( $product, $attribute, $options = array() ) {
			if ( empty( $options ) && is_callable( array( $product, 'get_variation_attributes' ) ) ) {
				$attributes = $product->get_variation_attributes();
				$options    = isset( $attributes[ $attribute ] ) ? $attributes[ $attribute ] : array();
			}
			$options = array_map( 'strval', (array) $options );
			$items   = array();

			if ( taxonomy_exists( $attribute ) ) {
				foreach ( wc_get_product_terms( $product->get_id(), $attribute, array( 'fields' => 'all' ) ) as $term ) {
					if ( in_array( $term->slug, $options, true ) ) {
						$items[] = array(
							'value' => $term->slug,
							'name'  => apply_filters( 'woocommerce_variation_option_name', $term->name, $term, $attribute, $product ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce hook.
							'term'  => $term,
						);
					}
				}
			} else {
				foreach ( $options as $option ) {
					$items[] = array(
						'value' => $option,
						'name'  => apply_filters( 'woocommerce_variation_option_name', $option, null, $attribute, $product ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce hook.
						'term'  => null,
					);
				}
			}

			return $items;
		}

		/**
		 * Gets what to draw for one value.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param string     $type      "color", "image", "label" or "auto".
		 * @param array      $item      Item from `get_items()`.
		 * @param WC_Product $product   Product.
		 * @param string     $attribute Attribute name.
		 *
		 * @return array "type", "style" (CSS) and "text". Without a color or picture it is the name as a label.
		 */
		public function get_visual( $type, $item, $product, $attribute ) {
			$term    = $item['term'];
			$color   = '';
			$image   = 0;
			$label   = '';
			$term_id = $term ? $term->term_id : 0;

			if ( $term_id ) {
				switch ( $type ) {
					case 'color':
						$color = get_term_meta( $term_id, 'alg_wc_civs_term_color_color', true );
						break;
					case 'image':
						$image = get_term_meta( $term_id, 'alg_wc_civs_term_image_image_id', true );
						break;
					case 'label':
						$label = get_term_meta( $term_id, 'alg_wc_civs_term_label_label', true );
						break;
					case 'auto':
						// Values of WooCommerce's own "Color / image" attribute type.
						if ( $this->is_wc_visual( $attribute ) ) {
							$color = sanitize_hex_color( get_term_meta( $term_id, 'color', true ) );
							$image = absint( get_term_meta( $term_id, 'image', true ) );
						}
						break;
				}
			}

			if ( 'image' === $type ) {
				$image = apply_filters( 'alg_wc_civs_image_id', absint( $image ), $item, $product, $attribute );
			}

			if ( $image ) {
				$size = $this->get_size();
				$src  = wp_get_attachment_image_src( $image, array( $size, $size ) );
				if ( ! empty( $src[0] ) ) {
					return array(
						'type'  => 'image',
						'style' => 'background-image: url(' . $src[0] . ')',
						'text'  => '',
					);
				}
			}

			if ( $color ) {
				return array(
					'type'  => 'color',
					'style' => apply_filters( 'alg_wc_civs_color_style', 'background-color:' . $color, $color, $term ),
					'text'  => '',
				);
			}

			return array(
				'type'  => 'label',
				'style' => '',
				'text'  => ( '' !== (string) $label ? $label : $item['name'] ),
			);
		}

		/**
		 * Checks if an attribute has WooCommerce's own "Color / image" type.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param string $attribute Attribute name.
		 *
		 * @return bool
		 */
		public function is_wc_visual( $attribute ) {
			$attr_taxonomy = color_or_image_variation_swatches_for_wc()->get_wc_functions()->get_attribute_taxonomy_by_attribute( $attribute );
			return ! empty( $attr_taxonomy ) && 'wc-visual' === $attr_taxonomy->attribute_type;
		}

		/**
		 * Gets the swatches of one attribute.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param string $type "color", "image", "label" or "auto".
		 * @param array  $args Arguments of WooCommerce's dropdown.
		 *
		 * @return string Empty if there is nothing to show.
		 */
		public function get_swatches_html( $type, $args ) {
			$attribute = $args['attribute'];
			$product   = $args['product'];
			$selected  = isset( $args['selected'] ) ? (string) $args['selected'] : '';
			$html      = '';

			foreach ( $this->get_items( $product, $attribute, $args['options'] ) as $item ) {
				$visual    = $this->get_visual( $type, $item, $product, $attribute );
				$is_active = $selected === $item['value'] || sanitize_title( $selected ) === $item['value'];

				$html .= '<span data-attribute="' . esc_attr( $attribute ) . '"' .
					( '' !== $visual['style'] ? ' style="' . esc_attr( $visual['style'] ) . '"' : '' ) .
					' class="alg-wc-civs-term ' . esc_attr( $visual['type'] ) . '"' .
					' data-value="' . esc_attr( $item['value'] ) . '"' .
					' role="radio" tabindex="-1" aria-checked="' . ( $is_active ? 'true' : 'false' ) . '"' .
					' aria-label="' . esc_attr( wp_strip_all_tags( $item['name'] ) ) . '"' .
					selected( $is_active, true, false ) . '>' .
					esc_html( $visual['text'] ) .
				'</span>';
			}

			if ( '' === $html ) {
				return '';
			}

			$classes = array_merge(
				array( 'alg-wc-civs-attribute', ( 'auto' === $type ? 'label' : $type ), ( taxonomy_exists( $attribute ) ? $attribute : sanitize_title( $attribute ) ) ),
				$this->get_style_classes()
			);

			return '<div data-attribute="' . esc_attr( $attribute ) . '" class="' . esc_attr( implode( ' ', $classes ) ) . '"' .
				' role="radiogroup" aria-label="' . esc_attr( wp_strip_all_tags( wc_attribute_label( $attribute, $product ) ) ) . '"' .
				( $this->is_on( Alg_WC_CIVS_Settings_General::OPTION_SELECTED_NAME ) ? ' data-selected-name="1"' : '' ) . '>' .
				$html .
			'</div>';
		}

		/**
		 * Load scripts and styles
		 *
		 * @version 1.2.3
		 * @since   1.0.0
		 */
		function enqueue_scripts() {
			if (
				'yes' === get_option( Alg_WC_CIVS_Settings_General::OPTION_SCRIPTS_ON_PRODUCT_PAGE, 'yes' ) &&
				! is_product()
			) {
				return;
			}
			$suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

			// Main js file
			$js_file = 'assets/js/alg-wc-civs' . $suffix . '.js';
			$js_ver  = gmdate( 'ymd-Gis', filemtime( ALG_WC_CIVS_DIR . $js_file ) );
			wp_register_script( 'alg-wc-civs', ALG_WC_CIVS_URL . $js_file, array( 'jquery' ), $js_ver, true );
			wp_enqueue_script( 'alg-wc-civs' );

			// Main css file
			$css_file = 'assets/css/alg-wc-civs' . $suffix . '.css';
			$css_ver  = gmdate( 'ymd-Gis', filemtime( ALG_WC_CIVS_DIR . $css_file ) );
			wp_register_style( 'alg-wc-civs', ALG_WC_CIVS_URL . $css_file, array(), $css_ver );
			wp_enqueue_style( 'alg-wc-civs' );
		}

		/**
		 * Adds the swatch size. Nothing is printed for the default size.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		function add_style_options() {
			$size = $this->get_size();
			if ( 36 === $size || ! wp_style_is( 'alg-wc-civs', 'enqueued' ) ) {
				return;
			}
			wp_add_inline_style(
				'alg-wc-civs',
				sprintf(
					'.alg-wc-civs-attribute .alg-wc-civs-term{min-width:%1$dpx;height:%1$dpx;line-height:%2$dpx}.alg-wc-civs-attribute .alg-wc-civs-term.label{font-size:%3$dpx}',
					$size,
					$size - 5,
					max( 11, min( 24, (int) round( $size * 0.47 ) ) )
				)
			);
		}
	}
}
