<?php

/**
 * @wordpress-plugin
 * Plugin Name:       VariantView – Product Image Gallery for WooCommerce
 * Plugin URI:        https://wordpress.org/plugins/variantview-product-image-gallery-for-woocommerce/
 * Description:       Turn the WooCommerce product gallery into a responsive image slider with thumbnails, lightbox, zoom and unlimited extra images for each variation.
 * Version:           1.0.0
 * Author:            malun728
 * Author URI:        https://profiles.wordpress.org/malun728/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       variantview-product-image-gallery-for-woocommerce
 * Domain Path:       /languages
 * Requires at least: 6.0
 * WC requires at least: 6.0
 * WC tested up to: 11.3
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}
add_action(
	'before_woocommerce_init',
	function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
		}
		if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);
if ( Defined( 'TECHBELLA_GALLERY_SLIDER' ) ) {
	return;
}
require __DIR__ . '/includes/autoload.php';


define( 'TECHBELLA_NAME', 'VariantView – Product Image Gallery for WooCommerce' );
define( 'TECHBELLA_INC', plugin_dir_path( __FILE__ ) . 'includes/' );
define( 'TECHBELLA_ROOT', plugin_dir_path( __FILE__ ) . '' );
define( 'TECHBELLA_ROOT_URL', plugin_dir_url( __FILE__ ) . '' );
define( 'TECHBELLA_INC_URL', plugin_dir_url( __FILE__ ) . 'includes/' );
define( 'TECHBELLA_PLUGIN_BASE', plugin_basename( __FILE__ ) );





final class Techbella_Gallery_Slider {


	private function __construct() {

		register_activation_hook( __FILE__, array( $this, 'activation' ) );
		register_deactivation_hook( __FILE__, array( $this, 'deactivation' ) );

		$this->define_constants();
		add_action( 'woocommerce_loaded', array( $this, 'init_plugin' ), 30 );
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ) . '', array( $this, 'techbella_plugin_row_meta' ) );
	}
	public function core_files() {
		require_once TECHBELLA_ROOT . 'includes/functions.php';
		require_once TECHBELLA_ROOT . 'includes/techbella-framework/techbella-framework.php';
		require_once TECHBELLA_ROOT . 'includes/core.php';
		require_once TECHBELLA_ROOT . 'includes/class-image-sizes.php';
		require_once TECHBELLA_ROOT . 'includes/class-variation-images.php';
	}
	/**
	 * Add a Settings link to the plugin row
	 *
	 * @param  array $links Existing links.
	 * @return array
	 */
	public function techbella_plugin_row_meta( $links ) {
		$row_meta = array(
			'settings' => '<a href="' . esc_url( admin_url( 'admin.php?page=techbella-gallery-settings' ) ) . '">' . esc_html__( 'Settings', 'variantview-product-image-gallery-for-woocommerce' ) . '</a>',
		);

		return array_merge( $links, $row_meta );
	}

	/**
	 * Initialize the plugin
	 *
	 * @return void
	 */
	public function init_plugin() {
		$this->core_files();
		\Techbella_Product_Gallery\Bootstrap::get_instance();
	}

	/**
	 * Run Codes on Plugin activation
	 *
	 * @return void
	 */
	public function activation() {
		$installed = get_option( 'techbella_installed' );

		if ( ! $installed ) {
			update_option( 'techbella_installed', gmdate( 'Y/m/d' ) );
		}
	}
	public function deactivation(): void {
	}
	/**
	 * Define the required plugin constants
	 *
	 * @return void
	 */
	public function define_constants() {
		define( 'TECHBELLA_VERSION', get_file_data( __FILE__, array( 'Version' => 'Version' ) )['Version'] );
		define( 'TECHBELLA_FILE', __FILE__ );
		define( 'TECHBELLA_PATH', __DIR__ );
		define( 'TECHBELLA_URL', plugins_url( '', TECHBELLA_FILE ) );
		define( 'TECHBELLA_ASSETS', TECHBELLA_URL . '/assets' );
	}

	/**
	 * Initializes a singleton instance
	 *
	 * @return $instance
	 */
	public static function init() {
		/**
		 * @var mixed
		 */
		static $instance = false;

		if ( ! $instance ) {
			$instance = new self();
		}

		return $instance;
	}
}

// kick-off the plugin
Techbella_Gallery_Slider::init();
