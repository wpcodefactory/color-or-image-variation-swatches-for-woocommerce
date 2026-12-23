<?php
/**
 * Color or Image Variation Swatches for WooCommerce - Core Class
 *
 * @version 1.2.3
 * @since   1.0.0
 * @author  WPFactory.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

if ( ! class_exists( 'Alg_WC_CIVS_Core' ) ) {

	class Alg_WC_CIVS_Core {

		public $admin;

		public $wc_functions;

		/**
		 * Frontend.
		 *
		 * @var   Alg_WC_CIVS_Frontend
		 * @since 2.0.0
		 */
		public $frontend;

		/**
		 * Plugin version.
		 *
		 * @var   string
		 * @since 1.0.0
		 */
		public $version = '1.2.0';

		/**
		 * @var   Alg_WC_CIVS_Core The single instance of the class
		 * @since 1.0.0
		 */
		protected static $_instance = null;

		/**
		 * Main Alg_WC_CIVS_Core Instance
		 *
		 * Ensures only one instance of Alg_WC_CIVS_Core is loaded or can be loaded.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 * @static
		 * @return  Alg_WC_CIVS_Core - Main instance
		 */
		public static function instance() {
			if ( is_null( self::$_instance ) ) {
				self::$_instance = new self();
			}

			return self::$_instance;
		}

		/**
		 * Constructor.
		 *
		 * @version 1.2.3
		 * @since   1.0.0
		 */
		function __construct() {
			// Set up localization
			add_action( 'init', array( $this, 'handle_localization' ) );

			// Init admin part. Deferred to 'init' so translations are already loaded
			// when the admin classes (which use __()) are instantiated.
			if ( is_admin() ) {
				add_action( 'init', array( $this, 'init_admin' ) );
			}

			if ( true === filter_var( get_option( Alg_WC_CIVS_Settings_General::OPTION_ENABLE_PLUGIN, true ), FILTER_VALIDATE_BOOLEAN ) ) {
				if ( ! is_admin() ) {
					$this->init_frontend();
				} elseif ( defined( 'DOING_AJAX' ) && DOING_AJAX && 'yes' !== get_option( Alg_WC_CIVS_Settings_General::OPTION_SCRIPTS_ON_PRODUCT_PAGE, 'yes' ) ) {
					// Quick view popups that load the product form through admin-ajax.php.
					$this->init_frontend();
				}
			}

			// Attribute types. They are needed outside the admin too: WooCommerce turns an unknown type into "select" on REST API updates.
			add_filter( 'product_attributes_type_selector', array( $this, 'add_attribute_types' ) );

			// HPOS compatibility.
			add_action( 'before_woocommerce_init', array( $this, 'declare_hpos_compatibility' ) );
		}

		/**
		 * Adds the attribute types.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @param array $types Attribute types.
		 *
		 * @return array
		 */
		public function add_attribute_types( $types ) {
			return $this->get_admin()->add_wc_attribute_types( $types );
		}

		/**
		 * Starts new shops with the full look. Shops that update keep the look they have.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 */
		protected function maybe_set_new_install_options() {
			if ( '' !== get_option( 'alg_wc_civs_version', '' ) || false !== get_option( Alg_WC_CIVS_Settings_General::OPTION_ENABLE_PLUGIN ) ) {
				return;
			}
			// A shop that already has swatches is not new, even if no version was saved.
			foreach ( wc_get_attribute_taxonomies() as $attribute ) {
				if ( 0 === strpos( $attribute->attribute_type, 'alg_wc_civs_' ) ) {
					return;
				}
			}
			$options = array(
				Alg_WC_CIVS_Settings_General::OPTION_TOOLTIP,
				Alg_WC_CIVS_Settings_General::OPTION_SELECTED_NAME,
				Alg_WC_CIVS_Settings_General::OPTION_FULL_COLOR,
				Alg_WC_CIVS_Settings_General::OPTION_AUTO_LABELS,
				Alg_WC_CIVS_Settings_General::OPTION_BLOCK_FORM,
			);
			foreach ( $options as $option ) {
				add_option( $option, 'yes' );
			}
		}

		/**
		 * HPOS compatibility.
		 *
		 * @version 1.1.9
		 * @since   1.1.9
		 *
		 * @return void
		 */
		function declare_hpos_compatibility() {
			if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
				\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', ALG_WC_CIVS_FILE_PATH, true );
			}
		}

		/**
		 * Initialize frontend
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		protected function init_frontend() {
			$this->frontend = new Alg_WC_CIVS_Frontend();
			new Alg_WC_CIVS_Blocks( $this->frontend );
		}

		/**
		 * Handle Localization
		 *
		 * @version 1.2.3
		 * @since   1.0.0
		 */
		public function handle_localization() {
			load_plugin_textdomain( 'color-or-image-variation-swatches-for-woocommerce', false, dirname( ALG_WC_CIVS_BASENAME ) . '/languages/' );
		}

		/**
		 * Create custom settings fields
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		protected function create_custom_settings_fields() {
			WCCSO_Metabox::get_instance();
		}

		/**
		 * Init admin fields
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		public function init_admin() {
			// Creates settings tabs
			add_filter( 'woocommerce_get_settings_pages', array( $this, 'add_woocommerce_settings_tab' ) );

			// Creates action links on plugins page
			add_filter( 'plugin_action_links_' . ALG_WC_CIVS_BASENAME, array( $this, 'action_links' ) );

			// New shops
			$this->maybe_set_new_install_options();

			// Admin setting options inside WooCommerce
			new Alg_WC_CIVS_Settings_General();

			// Update version
			if ( is_admin() && get_option( 'alg_wc_civs_version', '' ) !== $this->version ) {
				update_option( 'alg_wc_civs_version', $this->version );
			}

			// Handles the admin part of the new WooCommerce variation types
			$this->admin = $this->get_admin();
			$this->admin->init();
		}

		/**
		 * move_wc_settings_tab_to_wpfactory_submenu.
		 *
		 * @version 1.2.3
		 * @since   2.0.0
		 *
		 * @return  void
		 */
		function move_wc_settings_tab_to_wpfactory_menu() {
			if ( ! class_exists( '\WPFactory\WPFactory_Admin_Menu\WPFactory_Admin_Menu' ) ) {
				return;
			}

			$wpf_admin_menu = \WPFactory\WPFactory_Admin_Menu\WPFactory_Admin_Menu::get_instance();
			if ( method_exists( $wpf_admin_menu, 'move_wc_settings_tab_to_wpfactory_menu' ) ) {
				$wpf_admin_menu->move_wc_settings_tab_to_wpfactory_menu(
					array(
						'wc_settings_tab_id' => 'alg_wc_civs',
						'menu_title'         => __( 'Variation Swatches', 'color-or-image-variation-swatches-for-woocommerce' ),
						'page_title'         => __( 'Variation Swatches for WooCommerce – Color & Image Swatches', 'color-or-image-variation-swatches-for-woocommerce' ),
						'plugin_icon'        => array(
							'get_url_method'    => 'wporg_plugins_api',
							'wporg_plugin_slug' => 'color-or-image-variation-swatches-for-woocommerce',
						),
					)
				);
			}
		}

		/**
		 * Get admin part
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 *
		 * @param $smart
		 *
		 * @return Alg_WC_CIVS_Admin_Types
		 */
		function get_admin( $smart = true ) {
			if ( $smart ) {
				if ( empty( $this->admin ) ) {
					$this->admin = new Alg_WC_CIVS_Admin_Types();
				}
			}

			return $this->admin;
		}

		/**
		 * Get WooCommerce functions
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 *
		 * @param $smart
		 *
		 * @return Alg_WC_CIVS_WooCommerce
		 */
		function get_wc_functions( $smart = true ) {
			if ( $smart ) {
				if ( empty( $this->wc_functions ) ) {
					$this->wc_functions = new Alg_WC_CIVS_WooCommerce();
				}
			}

			return $this->wc_functions;
		}

		/**
		 * Add settings tab to WooCommerce settings.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 */
		function add_woocommerce_settings_tab( $settings ) {
			$settings[] = new Alg_WC_CIVS_Settings();

			return $settings;
		}

		/**
		 * Show action links on the plugin screen
		 *
		 * @version 1.2.3
		 * @since   1.0.0
		 *
		 * @param   mixed $links
		 *
		 * @return  array
		 */
		function action_links( $links ) {
			$custom_links = array( '<a href="' . admin_url( 'admin.php?page=wc-settings&tab=alg_wc_civs' ) . '">' . __( 'Settings', 'color-or-image-variation-swatches-for-woocommerce' ) . '</a>' );

			return array_merge( $custom_links, $links );
		}
	}
}
