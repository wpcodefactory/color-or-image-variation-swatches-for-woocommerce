<?php
/**
 * Color or Image Variation Swatches for WooCommerce - Blocks
 *
 * Shows the swatches in WooCommerce's "Add to Cart + Options" block
 *
 * @version 2.0.0
 * @since   2.0.0
 * @author  WPFactory.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

if ( ! class_exists( 'Alg_WC_CIVS_Blocks' ) ) {

	class Alg_WC_CIVS_Blocks {

		/**
		 * Frontend.
		 *
		 * @var   Alg_WC_CIVS_Frontend
		 * @since 2.0.0
		 */
		protected $frontend;

		/**
		 * Number of button groups on the page.
		 *
		 * @var   int
		 * @since 2.0.0
		 */
		protected $groups = 0;

		/**
		 * Constructor.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param Alg_WC_CIVS_Frontend $frontend Frontend.
		 */
		function __construct( $frontend ) {
			$this->frontend = $frontend;
			if ( $frontend->is_on( Alg_WC_CIVS_Settings_General::OPTION_BLOCK_FORM ) ) {
				add_filter( 'render_block_woocommerce/product-filter-chips', array( $this, 'add_swatches' ), 10, 3 );
			}
		}

		/**
		 * Adds the colors and pictures to the buttons of the block.
		 *
		 * The block draws its buttons again in the browser, so the look is set with CSS on the button ids, not in the HTML.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param string   $html         Block HTML.
		 * @param array    $parsed_block Parsed block.
		 * @param WP_Block $block        Block.
		 *
		 * @return string
		 */
		public function add_swatches( $html, $parsed_block, $block = null ) {
			global $product;

			$context = ( is_object( $block ) && isset( $block->context ) ) ? $block->context : array();
			if (
				'' === trim( $html ) ||
				! is_a( $product, 'WC_Product' ) ||
				empty( $context['woocommerce/selectableItems']['items'] ) ||
				! isset( $context['woocommerce/selectableItems']['storeNamespace'] ) ||
				'woocommerce/add-to-cart-with-options' !== $context['woocommerce/selectableItems']['storeNamespace']
			) {
				return $html;
			}

			$items    = $context['woocommerce/selectableItems']['items'];
			$prefix   = 'attribute_';
			$css      = '';
			$group    = 'alg-wc-civs-block-' . ( ++$this->groups );
			$by_value = array();
			$first_id = (string) $items[0]['id'];

			// The attribute of these buttons.
			$attribute = '';
			$type      = '';
			foreach ( array_keys( $product->get_attributes() ) as $key ) {
				$attr_taxonomy = color_or_image_variation_swatches_for_wc()->get_wc_functions()->get_attribute_taxonomy_by_attribute( rawurldecode( $key ) );
				if (
					! empty( $attr_taxonomy ) && $attr_taxonomy->valid &&
					sanitize_title( $prefix . $key ) . '-' . sanitize_title( $items[0]['value'] ) === $first_id
				) {
					$attribute = rawurldecode( $key );
					$type      = str_replace( 'alg_wc_civs_', '', $attr_taxonomy->attribute_type );
					break;
				}
			}
			if ( '' === $attribute || 'label' === $type ) {
				return $html;
			}

			foreach ( $this->frontend->get_items( $product, wc_attribute_taxonomy_name( substr( $attribute, 3 ) ), wp_list_pluck( $items, 'value' ) ) as $item ) {
				$by_value[ $item['value'] ] = $item;
			}

			$size  = $this->frontend->get_size();
			$shape = get_option( Alg_WC_CIVS_Settings_General::OPTION_SHAPE, 'square' );
			foreach ( $items as $item ) {
				if ( ! isset( $by_value[ $item['value'] ] ) ) {
					continue;
				}
				$visual = $this->frontend->get_visual( $type, $by_value[ $item['value'] ], $product, $attribute );
				if ( '' === $visual['style'] ) {
					continue;
				}
				$button = '.' . $group . ' button[id="' . str_replace( array( '\\', '"', '<' ), '', $item['id'] ) . '"]';
				$css   .= $button . '{' . str_replace( array( '<', '{', '}' ), '', $visual['style'] ) . ';background-size:cover;background-position:center;' .
					'width:' . $size . 'px;min-width:' . $size . 'px;height:' . $size . 'px;padding:0;' .
					'border-radius:' . ( 'circle' === $shape ? '50%' : ( 'rounded' === $shape ? '6px' : '0' ) ) . '}' .
					$button . '[aria-checked="true"]{box-shadow:0 0 0 2px #fff,0 0 0 4px #1e1e1e}' .
					$button . '>*{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%)}';
				if ( $this->frontend->is_on( Alg_WC_CIVS_Settings_General::OPTION_TOOLTIP ) ) {
					$css .= $button . '{position:relative}' . $button . ':hover::after,' . $button . ':focus-visible::after{content:attr(aria-label);' . $this->get_tooltip_css() . '}';
				}
			}

			return '' === $css ? $html : '<div class="' . esc_attr( $group ) . '"><style>' . $css . '</style>' . $html . '</div>';
		}

		/**
		 * Gets the CSS of the tooltip.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return string
		 */
		protected function get_tooltip_css() {
			return 'position:absolute;z-index:10;bottom:calc(100% + 8px);left:50%;transform:translateX(-50%);padding:4px 8px;border-radius:4px;background:#1e1e1e;color:#fff;font-size:12px;font-weight:400;line-height:1.4;white-space:nowrap;pointer-events:none';
		}
	}
}
