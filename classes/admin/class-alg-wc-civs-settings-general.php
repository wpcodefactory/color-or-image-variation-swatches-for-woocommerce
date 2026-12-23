<?php
/**
 * Color or Image Variation Swatches for WooCommerce - General Section Settings
 *
 * @version 1.2.3
 * @since   1.0.0
 * @author  WPFactory.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

if ( ! class_exists( 'Alg_WC_CIVS_Settings_General' ) ) {

	class Alg_WC_CIVS_Settings_General extends Alg_WC_CIVS_Settings_Section {

		const OPTION_ENABLE_PLUGIN = 'alg_wc_civs_enable';
		const OPTION_METABOX_PRO = 'alg_wc_civs_cmb_pro';
		const OPTION_SCRIPTS_ON_PRODUCT_PAGE = 'alg_wc_civs_scripts_on_product_page';
		const OPTION_SHAPE = 'alg_wc_civs_shape';
		const OPTION_SIZE = 'alg_wc_civs_size';
		const OPTION_FULL_COLOR = 'alg_wc_civs_full_color';
		const OPTION_TOOLTIP = 'alg_wc_civs_tooltip';
		const OPTION_SELECTED_NAME = 'alg_wc_civs_selected_name';
		const OPTION_AUTO_LABELS = 'alg_wc_civs_auto_labels';
		const OPTION_BLOCK_FORM = 'alg_wc_civs_block_form';

		/**
		 * Constructor.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		function __construct( $handle_autoload = true ) {
			$this->id   = '';
			$this->desc = __( 'General', 'color-or-image-variation-swatches-for-woocommerce' );
			parent::__construct( $handle_autoload );
		}

		/**
		 * get_settings.
		 *
		 * @version 1.2.3
		 * @since   1.0.0
		 */
		function get_settings( $settings = null ) {

			$new_settings = array(
				array(
					'title' => __( 'General options', 'color-or-image-variation-swatches-for-woocommerce' ),
					'type'  => 'title',
					'id'    => 'alg_wc_civs_opt',
				),
				array(
					'title'   => __( 'Enable Plugin', 'color-or-image-variation-swatches-for-woocommerce' ),
					'desc'    => __( 'Enable "Color or Image Variation Swatches for WooCommerce" plugin', 'color-or-image-variation-swatches-for-woocommerce' ),
					'id'      => self::OPTION_ENABLE_PLUGIN,
					'default' => 'yes',
					'type'    => 'checkbox',
				),
				array(
					'title'   => __( 'Scripts Only on Product Page', 'color-or-image-variation-swatches-for-woocommerce' ),
					'desc'    => __( 'Enable', 'color-or-image-variation-swatches-for-woocommerce' ),
					'desc_tip'=> __( 'Load Javascript and CSS on Product Page only.', 'color-or-image-variation-swatches-for-woocommerce' ),
					'id'      => self::OPTION_SCRIPTS_ON_PRODUCT_PAGE,
					'default' => 'yes',
					'type'    => 'checkbox',
				),
				array(
					'type' => 'sectionend',
					'id'   => 'alg_wc_civs_opt',
				),
			);

			return parent::get_settings( array_merge( (array) $settings, $new_settings, $this->get_style_settings(), $this->get_place_settings() ) );
		}

		/**
		 * Gets a row that shows what is in the Pro version. It has no id, so it is never saved.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param string $title Title.
		 * @param string $desc  Description.
		 * @param string $value Text in the locked list, or empty for a switch.
		 *
		 * @return array
		 */
		protected function get_pro_row( $title, $desc, $value = '' ) {
			return array(
				'type'  => 'alg_wc_civs_pro_row',
				'title' => $title,
				'desc'  => $desc,
				'value' => $value,
			);
		}

		/**
		 * Gets the settings for unavailable values.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return array
		 */
		protected function get_unavailable_settings() {
			return array(
				$this->get_pro_row(
					__( 'Unavailable values', 'color-or-image-variation-swatches-for-woocommerce' ),
					__( 'Cross them out or hide them.', 'color-or-image-variation-swatches-for-woocommerce' ),
					__( 'Fade', 'color-or-image-variation-swatches-for-woocommerce' )
				),
			);
		}

		/**
		 * Gets the settings for full colors. Pro always shows full colors.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return array
		 */
		protected function get_full_color_settings() {
			return array(
				array(
					'title'   => __( 'Full colors', 'color-or-image-variation-swatches-for-woocommerce' ),
					'desc'    => __( 'Show swatches in full color before they are chosen', 'color-or-image-variation-swatches-for-woocommerce' ),
					'id'      => self::OPTION_FULL_COLOR,
					'default' => 'no',
					'type'    => 'checkbox',
				),
			);
		}

		/**
		 * Gets the swatch style settings.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return array
		 */
		protected function get_style_settings() {
			return array_merge(
				array(
					array(
						'title' => __( 'Swatch style', 'color-or-image-variation-swatches-for-woocommerce' ),
						'type'  => 'title',
						'id'    => 'alg_wc_civs_style_options',
					),
					array(
						'title'   => __( 'Shape', 'color-or-image-variation-swatches-for-woocommerce' ),
						'id'      => self::OPTION_SHAPE,
						'default' => 'square',
						'type'    => 'select',
						'options' => array(
							'square'  => __( 'Square', 'color-or-image-variation-swatches-for-woocommerce' ),
							'rounded' => __( 'Rounded', 'color-or-image-variation-swatches-for-woocommerce' ),
							'circle'  => __( 'Circle', 'color-or-image-variation-swatches-for-woocommerce' ),
						),
					),
					array(
						'title'             => __( 'Size', 'color-or-image-variation-swatches-for-woocommerce' ),
						'desc'              => __( 'Height in pixels, from 16 to 200. The usual size is 36.', 'color-or-image-variation-swatches-for-woocommerce' ),
						'id'                => self::OPTION_SIZE,
						'default'           => '36',
						'type'              => 'number',
						'custom_attributes' => array(
							'min'  => '16',
							'max'  => '200',
							'step' => '1',
						),
					),
				),
				$this->get_full_color_settings(),
				array(
					array(
						'title'   => __( 'Tooltip', 'color-or-image-variation-swatches-for-woocommerce' ),
						'desc'    => __( 'Show the name when the mouse is over a swatch', 'color-or-image-variation-swatches-for-woocommerce' ),
						'id'      => self::OPTION_TOOLTIP,
						'default' => 'no',
						'type'    => 'checkbox',
					),
					array(
						'title'   => __( 'Chosen name', 'color-or-image-variation-swatches-for-woocommerce' ),
						'desc'    => __( 'Show the chosen name next to the attribute, for example "Color: Navy"', 'color-or-image-variation-swatches-for-woocommerce' ),
						'id'      => self::OPTION_SELECTED_NAME,
						'default' => 'no',
						'type'    => 'checkbox',
					),
				),
				$this->get_unavailable_settings(),
				array(
					array(
						'type' => 'sectionend',
						'id'   => 'alg_wc_civs_style_options',
					),
				)
			);
		}

		/**
		 * Gets the settings that are only in the Pro version, for the places section.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return array
		 */
		protected function get_pro_place_settings() {
			return array(
				$this->get_pro_row(
					__( 'Shop page', 'color-or-image-variation-swatches-for-woocommerce' ),
					__( 'Show swatches under each product, and change the product picture on click', 'color-or-image-variation-swatches-for-woocommerce' )
				),
				$this->get_pro_row(
					__( 'Variation pictures', 'color-or-image-variation-swatches-for-woocommerce' ),
					__( 'Use the picture of the variation as the swatch', 'color-or-image-variation-swatches-for-woocommerce' ),
					__( 'Never', 'color-or-image-variation-swatches-for-woocommerce' )
				),
			);
		}

		/**
		 * Gets the settings for where swatches are used.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return array
		 */
		protected function get_place_settings() {
			return array_merge(
				array(
					array(
						'title' => __( 'Where to use swatches', 'color-or-image-variation-swatches-for-woocommerce' ),
						'type'  => 'title',
						'id'    => 'alg_wc_civs_place_options',
					),
					array(
						'title'    => __( 'Other dropdowns', 'color-or-image-variation-swatches-for-woocommerce' ),
						'desc'     => __( 'Show the other variation dropdowns as labels too', 'color-or-image-variation-swatches-for-woocommerce' ),
						'desc_tip' => __( 'For attributes with the type "Text", and for attributes added on the product itself.', 'color-or-image-variation-swatches-for-woocommerce' ),
						'id'       => self::OPTION_AUTO_LABELS,
						'default'  => 'no',
						'type'     => 'checkbox',
					),
					array(
						'title'    => __( 'New product form', 'color-or-image-variation-swatches-for-woocommerce' ),
						'desc'     => __( 'Show colors and pictures in the "Add to Cart + Options" block', 'color-or-image-variation-swatches-for-woocommerce' ),
						'desc_tip' => __( 'Only for shops that use this WooCommerce block in the product template.', 'color-or-image-variation-swatches-for-woocommerce' ),
						'id'       => self::OPTION_BLOCK_FORM,
						'default'  => 'no',
						'type'     => 'checkbox',
					),
				),
				$this->get_pro_place_settings(),
				array(
					array(
						'type' => 'sectionend',
						'id'   => 'alg_wc_civs_place_options',
					),
				)
			);
		}
	}
}