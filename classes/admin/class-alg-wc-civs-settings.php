<?php
/**
 * Color or Image Variation Swatches for WooCommerce - Settings
 *
 * @version 1.2.3
 * @since   1.0.0
 * @author  WPFactory.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

if ( ! class_exists( 'Alg_WC_CIVS_Settings' ) ) :

	class Alg_WC_CIVS_Settings extends WC_Settings_Page {

		/**
		 * Constructor.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		function __construct() {
			$this->id    = 'alg_wc_civs';
			$this->label = __( 'Variation swatches', 'color-or-image-variation-swatches-for-woocommerce' );
			parent::__construct();

			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_style' ) );
			add_action( 'woocommerce_admin_field_alg_wc_civs_card_start', array( $this, 'output_card_start' ) );
			add_action( 'woocommerce_admin_field_alg_wc_civs_card_end', array( $this, 'output_card_end' ) );
			add_action( 'woocommerce_admin_field_alg_wc_civs_pro_row', array( $this, 'output_pro_row' ) );
		}

		/**
		 * Loads the style of the settings tab, on this tab only.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		function enqueue_admin_style() {
			if ( ! isset( $_GET['tab'] ) || $this->id !== sanitize_text_field( wp_unslash( $_GET['tab'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only picks the screen.
				return;
			}
			$file = 'assets/css/alg-wc-civs-admin.css';
			wp_enqueue_style( 'alg-wc-civs-admin', ALG_WC_CIVS_URL . $file, array(), gmdate( 'ymd-Gis', filemtime( ALG_WC_CIVS_DIR . $file ) ) );
		}

		/**
		 * Outputs the header bar. WooCommerce prints the section links of a tab here, this tab has only one section.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		function output_sections() {
			// The Pro version shows its own name and version.
			$plugin = get_file_data(
				apply_filters( 'alg_wc_civs_header_file', ALG_WC_CIVS_FILE_PATH ),
				array(
					'name'    => 'Plugin Name',
					'version' => 'Version',
				)
			);
			?>
			<div class="alg-wc-civs-header">
				<img src="<?php echo esc_url( ALG_WC_CIVS_URL . 'assets/images/icon.png' ); ?>" alt="" width="40" height="40">
				<div class="alg-wc-civs-header__name">
					<h1><?php echo esc_html( $plugin['name'] ); ?></h1>
					<span>
						<?php
						/* translators: %s: Version number. */
						echo esc_html( sprintf( __( 'Version %s', 'color-or-image-variation-swatches-for-woocommerce' ), $plugin['version'] ) );
						?>
					</span>
				</div>
				<div class="alg-wc-civs-header__links">
					<a href="https://wpfactory.com/docs/variation-swatches-color-image/" target="_blank"><?php esc_html_e( 'Documentation', 'color-or-image-variation-swatches-for-woocommerce' ); ?></a>
					<a href="https://wpfactory.com/contact-us/" target="_blank"><?php esc_html_e( 'Support', 'color-or-image-variation-swatches-for-woocommerce' ); ?></a>
				</div>
			</div>
			<hr class="wp-header-end">
			<?php
		}

		/**
		 * Outputs the settings, each section as a card. The settings themselves are not changed.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		function output() {
			$fields = array();
			foreach ( $this->get_settings() as $field ) {
				if ( 'title' === $field['type'] ) {
					$fields[] = array( 'type' => 'alg_wc_civs_card_start' );
				}
				$fields[] = $field;
				if ( 'sectionend' === $field['type'] ) {
					$fields[] = array( 'type' => 'alg_wc_civs_card_end' );
				}
			}

			$pro_box = apply_filters( 'alg_wc_civs_settings', $this->get_pro_box_html() );

			echo '<div class="alg-wc-civs-settings' . ( '' !== $pro_box ? ' has-pro-box' : '' ) . '">';
			echo wp_kses_post( $pro_box );
			echo '<div class="alg-wc-civs-main">';
			$this->output_how_to_start();
			WC_Admin_Settings::output_fields( $fields );
			echo '</div></div>';
		}

		/**
		 * Outputs the first steps, until an attribute uses swatches.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		protected function output_how_to_start() {
			foreach ( wc_get_attribute_taxonomies() as $attribute ) {
				if ( 0 === strpos( $attribute->attribute_type, 'alg_wc_civs_' ) ) {
					return;
				}
			}
			?>
			<div class="alg-wc-civs-card alg-wc-civs-start">
				<h2><?php esc_html_e( 'How to start', 'color-or-image-variation-swatches-for-woocommerce' ); ?></h2>
				<ol>
					<li><?php esc_html_e( 'Go to Products > Attributes and edit an attribute, for example Color.', 'color-or-image-variation-swatches-for-woocommerce' ); ?></li>
					<li><?php esc_html_e( 'Set its type to Color, Image or Label, and save.', 'color-or-image-variation-swatches-for-woocommerce' ); ?></li>
					<li><?php esc_html_e( 'Open "Configure terms" and choose a color, picture or label for each value.', 'color-or-image-variation-swatches-for-woocommerce' ); ?></li>
				</ol>
				<p><a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=product&page=product_attributes' ) ); ?>"><?php esc_html_e( 'Open attributes', 'color-or-image-variation-swatches-for-woocommerce' ); ?></a></p>
			</div>
			<?php
		}

		/**
		 * Outputs card start.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		function output_card_start() {
			echo '<div class="alg-wc-civs-card">';
		}

		/**
		 * Outputs card end.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		function output_card_end() {
			echo '</div>';
		}

		/**
		 * Gets the URL of the Pro version.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return string
		 */
		function get_pro_url() {
			return 'https://wpfactory.com/item/color-or-image-variation-swatches-for-woocommerce/';
		}

		/**
		 * Gets the "Do more with Pro" box.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @return string
		 */
		function get_pro_box_html() {
			$features = array(
				__( 'Swatches on the shop page', 'color-or-image-variation-swatches-for-woocommerce' ),
				__( 'Pictures of your variations as swatches', 'color-or-image-variation-swatches-for-woocommerce' ),
				__( 'Two colors in one swatch', 'color-or-image-variation-swatches-for-woocommerce' ),
				__( 'Cross out or hide unavailable values', 'color-or-image-variation-swatches-for-woocommerce' ),
				__( 'Attribute pictures in the product gallery', 'color-or-image-variation-swatches-for-woocommerce' ),
				__( 'A searchable dropdown for long lists', 'color-or-image-variation-swatches-for-woocommerce' ),
			);
			return '<div class="alg-wc-civs-card alg-wc-civs-pro-box">' .
				'<h2>' . esc_html__( 'Do more with Pro', 'color-or-image-variation-swatches-for-woocommerce' ) . '</h2>' .
				'<ul><li>' . implode( '</li><li>', array_map( 'esc_html', $features ) ) . '</li></ul>' .
				'<a class="button button-primary" target="_blank" href="' . esc_url( $this->get_pro_url() ) . '">' . esc_html__( 'Get the Pro version', 'color-or-image-variation-swatches-for-woocommerce' ) . '</a>' .
			'</div>';
		}

		/**
		 * Outputs a row that is only in the Pro version. It has no name, so it is never sent or saved.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param array $field Field.
		 */
		function output_pro_row( $field ) {
			$is_list = ( '' !== $field['value'] );
			?>
			<tr>
				<th scope="row" class="titledesc">
					<?php echo esc_html( $field['title'] ); ?>
					<a class="alg-wc-civs-pro-badge" target="_blank" href="<?php echo esc_url( $this->get_pro_url() ); ?>"><?php esc_html_e( 'Pro', 'color-or-image-variation-swatches-for-woocommerce' ); ?></a>
				</th>
				<td class="forminp <?php echo $is_list ? 'forminp-select' : 'forminp-checkbox'; ?>">
					<?php if ( $is_list ) : ?>
						<select disabled aria-label="<?php echo esc_attr( $field['title'] ); ?>"><option><?php echo esc_html( $field['value'] ); ?></option></select>
						<p class="description"><?php echo esc_html( $field['desc'] ); ?></p>
					<?php else : ?>
						<label><input type="checkbox" disabled> <?php echo esc_html( $field['desc'] ); ?></label>
					<?php endif; ?>
				</td>
			</tr>
			<?php
		}

		/**
		 * get_settings.
		 *
		 * @version 1.2.3
		 * @since   1.0.0
		 */
		function get_settings() {
			global $current_section;
			return apply_filters( 'alg_wc_civs_get_settings_' . $current_section, array() );
		}

	}

endif;