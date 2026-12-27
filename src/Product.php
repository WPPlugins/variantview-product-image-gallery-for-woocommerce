<?php

namespace Techbella_Product_Gallery;

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Product {
	/**
	 * @var mixed
	 */
	private $techbella_variation_images;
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
		add_action( 'wp_enqueue_scripts', array( $this, 'frontend_scripts' ), 90 );
		add_action( 'after_setup_theme', array( $this, 'remove_default_gallery_support' ), 100 );
		add_filter( 'woocommerce_get_script_data', array( $this, 'disable_wc_gallery_scripts' ), 99, 2 );
		add_action( 'wp_enqueue_scripts', array( $this, 'hide_wc_gallery_trigger' ), 99 );
		$this->hooks();
		add_shortcode( 'techbella_product_gallery_slider', array( $this, 'shortcode_render' ) );
		$this->techbella_variation_images = new \Techbella_Variation_Images();
		$this->techbella_variation_images->init_actions();
		add_action( 'wp_ajax_techbella_variation_ajax', array( $this, 'product_variation' ) );
		add_action( 'wp_ajax_nopriv_techbella_variation_ajax', array( $this, 'product_variation' ) );
	}
	/**
	 * @return mixed
	 */
	public function shortcode_render() {
		ob_start();
		if ( is_product() ) {
			wc_get_template( 'single-product/product-image.php' );
		}

		$output = ob_get_clean();
		return $output;
	}
	/**
	 * Get the value of a settings field
	 *
	 * @param  string $option  settings field name
	 * @param  string $default default text if it's not found
	 * @return mixed
	 */
	public static function option( $option, $default = '' ) {
		$options = get_option( 'techbella_form' );

		if ( isset( $options[ $option ] ) ) {
			return $options[ $option ];
		}

		return $default;
	}

	/**
	 * Get a settings field that must be a positive whole number.
	 *
	 * @param  string $option  settings field name
	 * @param  int    $default value used when the setting is empty or not a number
	 * @return int
	 */
	public static function number_option( $option, $default ) {
		$value = self::option( $option, $default );
		$value = is_numeric( $value ) ? absint( $value ) : 0;

		return $value > 0 ? $value : $default;
	}

	/**
	 * Block themes (and some classic themes) re-enable WooCommerce's own gallery (FlexSlider, zoom, PhotoSwipe)
	 * after our setup runs. Turn it off on the front end so it never fights with this gallery.
	 */
	public function disable_wc_gallery_scripts( $params, $handle ) {
		if ( 'wc-single-product' === $handle && is_array( $params ) ) {
			$params['flexslider_enabled'] = false;
			$params['zoom_enabled']       = false;
			$params['photoswipe_enabled'] = false;
		}
		return $params;
	}

	public function hide_wc_gallery_trigger() {
		if ( function_exists( 'is_product' ) && is_product() ) {
			wp_register_style( 'techbella-hide-wc-trigger', false, array(), TECHBELLA_VERSION );
			wp_enqueue_style( 'techbella-hide-wc-trigger' );
			wp_add_inline_style( 'techbella-hide-wc-trigger', '.techbella-wrapper .woocommerce-product-gallery__trigger{display:none!important}' );
		}
	}
	public function remove_default_gallery_support() {

		remove_theme_support( 'wc-product-gallery-zoom' );
		remove_theme_support( 'wc-product-gallery-lightbox' );
		remove_theme_support( 'wc-product-gallery-slider' );
		if ( function_exists( 'woostify_version' ) || techbella_get_option( 'check_divi_builder' ) == '1' ) {
			remove_action( 'woocommerce_before_single_product_summary', array( $this, 'techbella_product_image' ), 20 );
		}
		add_filter( 'astra_addon_override_single_product_layout', '__return_false' );
		add_filter( 'yith_wccl_enable_handle_variation_gallery', '__return_false', 99 );
	}

	/**
	 * @return mixed
	 */
	public function hooks() {

		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
		remove_action( 'woocommerce_product_thumbnails', 'woocommerce_show_product_thumbnails', 20 );
		add_action( 'woocommerce_before_single_product_summary', array( $this, 'techbella_product_image' ), 20 );

		add_filter(
			'woocommerce_gallery_image_size',
			function ( $size ) {
				return self::option( 'slider_image_size', 'woocommerce_single' );
			}
		);
	}

	// Output the product image before the single product summary.
	public function techbella_product_image() {
		if ( self::theme_places_gallery_block() ) {
			return;
		}
		// A page builder (Divi, Elementor, ...) or the editor placed the gallery shortcode in the product content: don't output a second gallery.
		if ( self::builder_places_gallery() ) {
			return;
		}
		echo wp_kses( self::shortcode_render(), techbella_gallery_allowed_html() );
	}

	/**
	 * True when the product's own content (Gutenberg, Divi, Elementor ...) already contains the gallery,
	 * so the automatic one must not be added a second time.
	 */
	public static function builder_places_gallery() {
		$current = get_post();
		if ( ! $current ) {
			return false;
		}
		$content = (string) $current->post_content;
		if ( false !== strpos( $content, 'techbella_product_gallery_slider' ) ) {
			return true; // shortcode, also when a builder keeps it inside its own module markup.
		}
		// Elementor keeps its own copy of the page content.
		$elementor = get_post_meta( $current->ID, '_elementor_data', true );

		return is_string( $elementor ) && false !== strpos( $elementor, 'techbella_product_gallery_slider' );
	}

	public static function theme_places_gallery_block() {
		if ( ! function_exists( 'wp_is_block_theme' ) || ! wp_is_block_theme() ) {
			return false;
		}
		$content = isset( $GLOBALS['_wp_current_template_content'] ) ? (string) $GLOBALS['_wp_current_template_content'] : '';

		return false !== strpos( $content, 'woocommerce/product-image-gallery' );
	}
	public function product_variation() {
		if ( ! wp_doing_ajax() ) {
			wp_die();
		}

		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'wcavi_nonce' ) ) {
			// A page cache can serve a page older than its nonce: send a new one, the script tries once more.
			wp_send_json_error( array( 'nonce' => wp_create_nonce( 'wcavi_nonce' ) ), 403 );
		}

		$product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;

		$product   = $product_id ? wc_get_product( $product_id ) : false;
		$variation = $variation_id ? wc_get_product( $variation_id ) : false;

		if ( ! $product || ! $variation || (int) $variation->get_parent_id() !== (int) $product->get_id() ) {
			wp_send_json_error( 'Invalid product', 400 );
		}
		if ( 'publish' !== get_post_status( $product_id ) && ! current_user_can( 'edit_post', $product_id ) ) {
			wp_send_json_error( 'Not allowed', 403 );
		}

		$variation_images   = (string) get_post_meta( $variation_id, 'techbella_variation_image_ids', true );
		$variation_image_id = $variation->get_image_id();
		$thumbnails         = implode( ',', $product->get_gallery_image_ids() );

		if ( '' !== $variation_images ) {
			$variation_markup = $this->techbella_variation_images->html_markup( $variation_image_id, $variation_images );
		} elseif ( $product->get_image_id() != $variation_image_id ) {
			$variation_markup = $this->techbella_variation_images->html_markup( $variation_image_id, $thumbnails );
		} else {
			$variation_markup = $this->techbella_variation_images->html_markup( $product->get_image_id(), $thumbnails );
		}

		wp_send_json_success( array( 'variation_images' => $variation_markup ) );
	}

	/**
	 * Frontend styles/scripts
	 *
	 * @return void
	 */
	public function frontend_scripts() {
		$techbella_load_assets = ( apply_filters( 'techbella_load_entrie_site', false ) ) ? true : is_product();
		$product_id            = apply_filters( 'techbella_product_id', get_the_ID() );
		global $post;
		if ( $post && has_shortcode( $post->post_content, 'product_page' ) ) {
			// The page has the 'product_page' shortcode
			/**
			 * Extracts the product ID from the post content if a shortcode is being used.
			 *
			 * @param WP_Post $post The post object.
			 * @return void
			 */
			$pattern = '/\[product_page[^\]]*\bid=["\']?(\d+)/';
			preg_match( $pattern, $post->post_content, $matches );
			if ( isset( $matches[1] ) ) {

				$product_id = apply_filters( 'techbella_product_id', $matches[1] );
				// A page built with [product_page id="..."] (common with page builders) also needs the gallery assets.
				$techbella_load_assets = true;
			}
		}

		if ( ! $techbella_load_assets || 'product' !== get_post_type( $product_id ) ) {

			return;
		}

		$twist_product  = new \WC_Product( $product_id );
		$attachment_ids = $twist_product->get_gallery_image_ids();

		/* Plugin Options */
		$slider_rtl                        = ( is_rtl() ) ? 'true' : 'false';
		$slider_dragging                   = ( self::option( 'slider_dragging' ) == 1 ) ? 'true' : 'false';
		$slider_infinity                   = ( self::option( 'slider_infinity' ) == 1 ) ? 'true' : 'false';
		$slider_adaptiveHeight             = ( self::option( 'slider_adaptiveHeight' ) == 1 ) ? 'true' : 'false';
		$slider_nav                        = ( self::option( 'slider_nav' ) == 1 ) ? 'true' : 'false';
		$slider_animation                  = ( self::option( 'slider_animation' ) );
		$slider_animation_speed            = self::number_option( 'gallery_animation_speed', 500 );
		$thumbnail_animation_speed         = self::number_option( 'thumbnail_animation_speed', 500 );
		$slider_autoplay                   = ( self::option( 'slider_autoplay' ) == 1 ) ? 'true' : 'false';
		$slider_autoplay_time              = self::number_option( 'autoplay_timeout', 4000 );
		$slider_autoplay_pause_on_hover    = ( self::option( 'slider_autoplay_pause' ) == 1 ) ? 'true' : 'false';
		$thumbnails_active                 = ( self::option( 'thumbnails' ) == 1 ) ? 'true' : 'false';
		$thumbnails_id                     = ( 'true' == $thumbnails_active ? '\'.techbella-thumb\'' : 'false' );
		$thumb_to_show                     = self::number_option( 'thumb_to_show', 4 );
		$thumb_scroll_by                   = self::number_option( 'thumb_scroll_by', 1 );
		$thumbnails_mobile_thumb_to_show   = self::number_option( 'thumbnails_mobile_thumb_to_show', 4 );
		$thumbnails_mobile_thumb_scroll_by = self::number_option( 'thumbnails_mobile_thumb_scroll_by', 1 );
		$thumbnails_tabs_thumb_to_show     = self::number_option( 'thumbnails_tabs_thumb_to_show', 4 );
		$thumbnails_tabs_thumb_scroll_by   = self::number_option( 'thumbnails_tabs_thumb_scroll_by', 1 );
		$slider_dots                       = ( self::option( 'dots' ) == 1 ) ? 'true' : 'false';
		wp_dequeue_script( 'photoswipe-ui-default' );
		wp_dequeue_script( 'photoswipe' );
		wp_dequeue_style( 'photoswipe' );
		wp_dequeue_style( 'photoswipe-default-skin' );

		wp_enqueue_script( 'slick', TECHBELLA_ASSETS . '/js/slick.min.js', array( 'jquery' ), TECHBELLA_VERSION, true );
		if ( '1' == self::option( 'image_zoom' ) ) {
			wp_enqueue_script( 'imagezoom', TECHBELLA_ASSETS . '/js/imagezoom.js', array( 'jquery' ), TECHBELLA_VERSION, true );
		}
		wp_enqueue_script( 'fancybox', TECHBELLA_ASSETS . '/js/jquery.fancybox.min.js', array( 'jquery' ), TECHBELLA_VERSION, true );

		wp_enqueue_script( 'techbella-public', TECHBELLA_ASSETS . '/js/techbella.js', array( 'jquery', 'fancybox', 'slick' ), TECHBELLA_VERSION, true );
		$variableWidth = false;
		$centerMode    = false;
		if ( is_product() || $techbella_load_assets ) {
			if ( count( $attachment_ids ) + 1 > 2 && count( $attachment_ids ) + 1 < $thumb_to_show - 1 ) {
				$thumb_to_show = count( $attachment_ids ) + 1;

				// $variableWidth = true;
				// $centerMode    = true;
			}
		}
		// Localize the script with new data
		$techbella_js_data = array(
			'zoom'                              => self::option( 'image_zoom', 0 ),
			'ajax_url'                          => admin_url( 'admin-ajax.php', 'relative' ),
			'ajax_nonce'                        => wp_create_nonce( 'wcavi_nonce' ),
			'product_id'                        => $product_id,
			'slider_animation'                  => $slider_animation,
			'thumbnails_id'                     => $thumbnails_id,
			'slider_adaptiveHeight'             => $slider_adaptiveHeight,
			'slider_dots'                       => $slider_dots,
			'slider_rtl'                        => $slider_rtl,
			'slider_infinity'                   => $slider_infinity,
			'slider_dragging'                   => $slider_dragging,
			'slider_nav'                        => $slider_nav,
			'slider_img_srcset'                 => self::option( 'slider_img_srcset', 0 ),
			'slider_animation_speed'            => $slider_animation_speed,
			'slider_autoplay'                   => $slider_autoplay,
			'slider_autoplay_pause_on_hover'    => $slider_autoplay_pause_on_hover,
			'slider_autoplay_time'              => $slider_autoplay_time,
			'thumb_to_show'                     => $thumb_to_show,
			'thumb_scroll_by'                   => $thumb_scroll_by,
			'variableWidth'                     => apply_filters( 'techbella_variable_width', $variableWidth ),
			'thumbnails_nav'                    => self::option( 'thumb_nav' ),
			'thumbnail_animation_speed'         => $thumbnail_animation_speed,
			'centerMode'                        => $centerMode,
			'thumbnails_tabs_thumb_to_show'     => $thumbnails_tabs_thumb_to_show,
			'thumbnails_tabs_thumb_scroll_by'   => $thumbnails_tabs_thumb_scroll_by,
			'thumbnails_mobile_thumb_to_show'   => $thumbnails_mobile_thumb_to_show,
			'thumbnails_mobile_thumb_scroll_by' => $thumbnails_mobile_thumb_scroll_by,
			'variation_data'                    => $this->techbella_variation_images->get_variation_data( $product_id ),
			'i18n'                              => array(
				'prev' => __( 'Previous image', 'variantview-product-image-gallery-for-woocommerce' ),
				'next' => __( 'Next image', 'variantview-product-image-gallery-for-woocommerce' ),
			),
			'gallery_count'                     => count( $attachment_ids ),
			'additional_ajax_trigger'           => self::option( 'additional_gallery_load', 'if_have_gallery' ),

		);
		wp_localize_script( 'techbella-public', 'techbella_js_data', $techbella_js_data );
		wp_enqueue_style( 'slick', TECHBELLA_ASSETS . '/css/slick.css', null, TECHBELLA_VERSION );
		wp_enqueue_style( 'fancybox', TECHBELLA_ASSETS . '/css/jquery.fancybox.min.css', null, TECHBELLA_VERSION );

		// Layout rules generated from the plugin settings (no user-supplied CSS).
		$custom_css = '';

		if ( is_product() || $techbella_load_assets ) {
			$twist_product  = new \WC_Product( $product_id );
			$attachment_ids = $twist_product->get_gallery_image_ids();

			if ( count( $attachment_ids ) + 1 <= $thumb_to_show ) {
				$custom_css .= '
					.techbella-nav .slick-track {
						transform: inherit !important;
					}
				';
			}
			if ( empty( $attachment_ids ) ) {
				$custom_css .= '
					.techbella-dots {
						display:none;
					}
				';

			}
		}
		if ( '1' == self::option( 'lightbox_picker' ) ) {
			$custom_css .= '.techbella-for .slick-slide{cursor:pointer;}';
		} else {
			$custom_css .= '.techbella-for .slick-slide{cursor: default;}';
		}

		wp_add_inline_style( 'fancybox', $custom_css );
	}
}
