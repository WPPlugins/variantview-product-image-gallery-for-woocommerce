<?php

namespace Techbella_Product_Gallery;

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Bootstrap {
	/**
	 * Initializes a singleton instance
	 *
	 * @return $instance
	 */
	public static function get_instance() {

		/**
		 * @var mixed
		 */
		static $instance = false;
		if ( ! $instance ) {
			$instance = new self();
		}
		return $instance;
	}
	private function __construct() {
		Product::get_instance();
		Options::get_instance();

		if ( time() > strtotime( get_option( 'techbella_installed' ) . ' + 5 Days' ) ) {
			add_action( 'admin_notices', array( $this, 'review' ), 10 );
		}
		add_action( 'techbella_options_before', array( $this, 'update_notice_ltd' ) );
		add_action( 'admin_init', array( $this, 'techbella_param_check' ), 10 );
	}
	// notice for option page
	/**
	 * @return null
	 */
	function update_notice_ltd() {
		$currentScreen = get_current_screen();

		// The screen id starts with the translated menu title, so only its end is compared.
		if ( ! $currentScreen || false === strpos( (string) $currentScreen->id, 'techbella-gallery-settings' ) ) {
			return;
		}
		techbella_divi_theme_bannar();
	}
	/**
	 * Leave Review Notice
	 *
	 * @return void
	 */
	public function review() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		// Only where the plugin is managed, not on every admin page.
		$screen = get_current_screen();
		if ( ! $screen || ( 'plugins' !== $screen->id && false === strpos( (string) $screen->id, 'techbella-gallery-settings' ) ) ) {
			return;
		}
		$dismiss_url = wp_nonce_url( add_query_arg( array( 'techbella-review-dismiss' => '1' ) ), 'techbella_review_notice', 'techbella_nonce' );
		$later_url   = wp_nonce_url( add_query_arg( array( 'techbella-later-dismiss' => '1' ) ), 'techbella_review_notice', 'techbella_nonce' );

		if ( get_option( 'techbella_plugin_review' ) || get_transient( 'techbella-review-later' ) ) {
			return;
		}
		?>
		<div class="notice techbella-plugin-review">
		<p><strong style="font-size: 19px; margin-bottom: 5px; display: inline-block;" ><?php echo esc_html__( 'Thanks for using VariantView – Product Image Gallery for WooCommerce.', 'variantview-product-image-gallery-for-woocommerce' ); ?></strong><br> <?php esc_html_e( 'If you can spare a minute, please help us by leaving a review on WordPress.org.', 'variantview-product-image-gallery-for-woocommerce' ); ?></p>
		<p class="techbella-message-actions">
			<a style="margin-right:5px;" href="https://wordpress.org/support/plugin/variantview-product-image-gallery-for-woocommerce/reviews/#new-post" target="_blank" rel="noopener" class="button button-primary button-primary"><?php esc_html_e( 'Happy To Help', 'variantview-product-image-gallery-for-woocommerce' ); ?></a>
			<a style="margin-right:5px;" href="<?php echo esc_url( $later_url ); ?>" class="button button-alt"><?php esc_html_e( 'Maybe later', 'variantview-product-image-gallery-for-woocommerce' ); ?></a>
			<a href="<?php echo esc_url( $dismiss_url ); ?>" class="techbella-button-notice-dismiss button button-link"><?php esc_html_e( 'Hide Notification', 'variantview-product-image-gallery-for-woocommerce' ); ?></a>
		</p>
		</div>
		<?php
	}


	/**
	 * simple dismissable logic
	 *
	 * @return void
	 */
	public function techbella_param_check() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( ! isset( $_GET['techbella_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['techbella_nonce'] ) ), 'techbella_review_notice' ) ) {
			return;
		}
		if ( isset( $_GET['techbella-review-dismiss'] ) ) {
			update_option( 'techbella_plugin_review', 1 );
		}
		if ( isset( $_GET['techbella-later-dismiss'] ) ) {
			set_transient( 'techbella-review-later', 1, 4 * DAY_IN_SECONDS );
		}
	}
}
