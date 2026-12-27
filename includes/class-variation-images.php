<?php

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Techbella_Variation_Images' ) ) {

	class Techbella_Variation_Images {

		public function init_actions() {
			add_action( 'woocommerce_product_options_general_product_data', array( $this, 'add_csf' ), 10, 3 );
			add_action( 'woocommerce_variation_options', array( $this, 'variation_image_option_field' ), 10, 3 );
			add_action( 'woocommerce_save_product_variation', array( $this, 'save_variation_images' ), 10, 2 );
			add_filter( 'woocommerce_available_variation', array( $this, 'variation_field_data' ) );

			add_action( 'admin_enqueue_scripts', array( $this, 'techbella_load_custom_admin_js' ) );
		}

		public function techbella_load_custom_admin_js() {
			$screen = get_current_screen();
			// Enqueue the JavaScript file only in the admin area
			if ( $screen && 'product' === $screen->id ) {
				Techbella::$enqueue = true;
				Techbella::add_admin_enqueue_scripts();
				wp_enqueue_script( 'techbella-admin', TECHBELLA_ROOT_URL . 'assets/js/admin.js', array( 'jquery', 'techbella' ), TECHBELLA_VERSION, true );
			}
		}

		/**
		 * Gallery markup of the product itself, shown again when the shopper clears the variation choice.
		 *
		 * @param int $product_id Product ID.
		 * @return array|null Markup under key 0, or null when the product has no variations.
		 */
		public function get_variation_data( $product_id ) {
			$product = wc_get_product( $product_id );

			// Extensions such as variable subscriptions extend this class too.
			if ( ! $product instanceof \WC_Product_Variable ) {
				return null;
			}

			return array( $this->html_markup( $product->get_image_id(), implode( ',', $product->get_gallery_image_ids() ) ) );
		}

		/**
		 * Quick hack for load Techbella anywhere
		 *
		 * @return void
		 */
		public function add_csf() {
			Techbella::$enqueue = true;
			Techbella::add_admin_enqueue_scripts();
		}
		/**
		 * @param $variations
		 * @return mixed
		 */
		public function variation_field_data( $variations ) {
			$variations['techbella_variation_image_ids'] = get_post_meta( $variations['variation_id'], 'techbella_variation_image_ids', true );

			return $variations;
		}
		/**
		 * @param $variation_id
		 * @param $i
		 */
		public function save_variation_images( $variation_id, $i ) {
			if ( ! current_user_can( 'edit_post', $variation_id ) ) {
				return;
			}

			// Variations are saved either with AJAX ("save-variations" nonce) or with the product form ("woocommerce_save_data" nonce).
			$ajax_nonce = isset( $_POST['security'] ) ? sanitize_text_field( wp_unslash( $_POST['security'] ) ) : '';
			$form_nonce = isset( $_POST['woocommerce_meta_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['woocommerce_meta_nonce'] ) ) : '';
			if ( ! wp_verify_nonce( $ajax_nonce, 'save-variations' ) && ! wp_verify_nonce( $form_nonce, 'woocommerce_save_data' ) ) {
				return;
			}

			$i = absint( $i );
			if ( ! isset( $_POST['techbella_variation_image_ids'][ $i ] ) ) {
				return;
			}

			// A comma-separated list of attachment IDs.
			$raw_ids = sanitize_text_field( wp_unslash( $_POST['techbella_variation_image_ids'][ $i ] ) );
			$ids     = array_filter( array_map( 'absint', explode( ',', $raw_ids ) ) );

			update_post_meta( $variation_id, 'techbella_variation_image_ids', implode( ',', $ids ) );
		}
		/**
		 * @param $loop
		 * @param $variation_data
		 * @param $variation
		 */
		function variation_image_option_field( $loop, $variation_data, $variation ) {

			echo '<div class="techbella-onload techbella-variaiton-wrapper" style="margin-left: -25px;">';

			Techbella::field(
				array(
					'id'          => $loop,
					'type'        => 'gallery',
					'title'       => __( 'Additional Images', 'variantview-product-image-gallery-for-woocommerce' ),
					'add_title'   => __( 'Add Images', 'variantview-product-image-gallery-for-woocommerce' ),
					'edit_title'  => __( 'Edit Images', 'variantview-product-image-gallery-for-woocommerce' ),
					'clear_title' => __( 'Remove Images', 'variantview-product-image-gallery-for-woocommerce' ),
				),
				get_post_meta( $variation->ID, 'techbella_variation_image_ids', true ),
				'techbella_variation_image_ids'
			);

			echo '</div>';
		}

		/**
		 * @param $id
		 */
		public function html_markup( $post_thumbnail_id, $thumbnails = '' ) {

			$attachment_ids = explode( ',', $thumbnails );
			if ( empty( $thumbnails ) ) {
				$attachment_ids = array();
			}

			$slider_rtl = ( is_rtl() ) ? 'true' : 'false';
			ob_start();

			?>
			<div class="woocommerce-product-gallery images techbella-wrapper <?php echo esc_attr( apply_filters( 'techbella_wrapper_add_classes', '', $attachment_ids ) ); ?>" style="opacity:0">

				<div class="techbella-for" <?php echo esc_attr( 'true' == $slider_rtl ? 'dir=rtl' : '' ); ?> >

				<?php
				if ( $post_thumbnail_id ) {

								$html = techbella_get_image_gallery_html( $post_thumbnail_id, true );
					if ( apply_filters( 'techbella_show_featured_image_in_gallery', true ) ) {
						echo wp_kses( apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, $post_thumbnail_id ), techbella_gallery_allowed_html() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core hook.
					}
				}

				if ( apply_filters( 'techbella_carousel_mode', true ) ) {
					if ( ! empty( $attachment_ids ) ) {
						foreach ( $attachment_ids as $attachment_id ) {
							$html = techbella_get_image_gallery_html( $attachment_id );
							echo wp_kses( apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, $attachment_id ), techbella_gallery_allowed_html() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core hook.
						}
					}
				}

				?>

				</div>


				<div class="techbella-nav" <?php echo esc_attr( 'true' == $slider_rtl ? 'dir=rtl' : '' ); ?>>
				<?php

				if ( $post_thumbnail_id && ! empty( $attachment_ids ) ) {
					$html = techbella_get_image_gallery_thumb_html( $post_thumbnail_id, false );
					if ( apply_filters( 'techbella_show_featured_image_in_gallery', true ) && apply_filters( 'techbella_carousel_mode', true ) ) {
						echo wp_kses( apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, $post_thumbnail_id ), techbella_gallery_allowed_html() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core hook.
					}
				}

				if ( ! empty( $attachment_ids ) ) {
					foreach ( $attachment_ids as $attachment_id ) {
						$html = techbella_get_image_gallery_thumb_html( $attachment_id );
						echo wp_kses( apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, $attachment_id ), techbella_gallery_allowed_html() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core hook.
					}
				}
				?>
				</div>

			</div>
			<?php

			return ob_get_clean();
		}
	}

}
