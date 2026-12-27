<?php
namespace Techbella_Product_Gallery;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

class Options {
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
	public function __construct() {
		// On init, before the framework builds the page (priority 10), so the labels can be translated.
		add_action( 'init', array( $this, 'pluginOptions' ), 5 );
	}
	public function pluginOptions() {

		// Set a unique slug-like ID
		$prefix = 'techbella_form';

		\Techbella::createOptions(
			$prefix,
			array(
				'menu_title'      => __( 'Gallery Settings', 'variantview-product-image-gallery-for-woocommerce' ),
				'menu_slug'       => 'techbella-gallery-settings',
				'menu_type'       => 'submenu',
				'menu_parent'     => 'techbella',
				'menu_capability' => 'manage_woocommerce',
				'framework_title' => 'VariantView <small>v' . TECHBELLA_VERSION . '</small><br><a href="https://wordpress.org/support/plugin/variantview-product-image-gallery-for-woocommerce/" target="_blank" rel="noopener" class="button button-primary">' . esc_html__( 'Help & Support', 'variantview-product-image-gallery-for-woocommerce' ) . '</a>',
				'show_footer'     => true,
				'show_bar_menu'   => false,
				'save_defaults'   => true,
				'footer_credit'   => '',
				'footer_text'     => '',

			)
		);

		//
		// Create a section
		\Techbella::createSection(
			$prefix,
			array(
				'title'  => __( 'Slider Setup', 'variantview-product-image-gallery-for-woocommerce' ),
				'slug'   => 'slider-setup',
				'icon'   => 'dashicons dashicons-admin-settings',
				'fields' => array(

					array(
						'id'      => 'slider_animation',
						'type'    => 'radio',
						'title'   => __( 'Transition Effect', 'variantview-product-image-gallery-for-woocommerce' ),
						'inline'  => true,

						'desc'    => __( 'How the gallery moves from one product image to the next.', 'variantview-product-image-gallery-for-woocommerce' ),
						'options' => array(
							'false' => __( 'Slide', 'variantview-product-image-gallery-for-woocommerce' ),
							'true'  => __( 'Fade', 'variantview-product-image-gallery-for-woocommerce' ),
						),
						'default' => 'true',

					),
					array(
						'id'      => 'gallery_animation_speed',
						'type'    => 'slider',
						'title'   => __( 'Transition Speed', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'How long the slide or fade takes, in milliseconds.', 'variantview-product-image-gallery-for-woocommerce' ),
						'min'     => 100,
						'max'     => 900,
						'step'    => 100,
						'default' => 400,
						'unit'    => 'ms',

					),
					array(
						'id'    => 'slider_infinity',
						'type'  => 'switcher',
						'title' => __( 'Loop Images', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'  => __( 'Go back to the first image after the last one.', 'variantview-product-image-gallery-for-woocommerce' ),
					),
					array(
						'id'      => 'slider_adaptiveHeight',
						'type'    => 'switcher',
						'title'   => __( 'Auto-Fit Height', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => true,
						'desc'    => __( 'Adjust the gallery height to match each image.', 'variantview-product-image-gallery-for-woocommerce' ),
					),

					array(
						'id'    => 'slider_dragging',
						'type'  => 'switcher',
						'title' => __( 'Drag to Slide', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'  => __( 'Let visitors drag the image with the mouse to change slides.', 'variantview-product-image-gallery-for-woocommerce' ),
					),
					array(
						'id'    => 'slider_autoplay',
						'type'  => 'switcher',
						'title' => __( 'Autoplay', 'variantview-product-image-gallery-for-woocommerce' ),

					),
					array(
						'id'         => 'slider_autoplay_pause',
						'type'       => 'switcher',
						'title'      => __( 'Pause on Hover', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'       => __( 'Stop autoplay while the mouse is over the image or dots.', 'variantview-product-image-gallery-for-woocommerce' ),
						'dependency' => array( 'slider_autoplay', '==', 'true' ),
						'default'    => true,
					),
					array(

						'id'         => 'autoplay_timeout',
						'type'       => 'slider',
						'title'      => __( 'Autoplay Delay', 'variantview-product-image-gallery-for-woocommerce' ),
						'min'        => 1000,
						'max'        => 10000,
						'step'       => 1000,
						'unit'       => 'ms',
						'default'    => 4000,
						'desc'       => __( 'Time between slides. 1000 ms = 1 second.', 'variantview-product-image-gallery-for-woocommerce' ),

						'dependency' => array( 'slider_autoplay', '==', 'true' ),
					),
					array(
						'id'    => 'dots',
						'type'  => 'switcher',
						'title' => __( 'Dot Indicators', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'  => __( 'Show small dots under the image to mark the current slide.', 'variantview-product-image-gallery-for-woocommerce' ),
					),
					array(
						'id'      => 'slider_nav',
						'type'    => 'switcher',
						'title'   => __( 'Next / Previous Arrows', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'Show arrow buttons on the main product image.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => true,
					),

					array(
						'id'          => 'slider_nav_color',
						'type'        => 'color',
						'title'       => __( 'Arrow Color', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'        => __( 'Color of the arrow icons.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default'     => '#000',
						'output_mode' => 'color',
						'output'      => '.techbella-for .slick-arrow::before,.techbella-nav .slick-prev::before, .techbella-nav .slick-next::before',
						'dependency'  => array( 'slider_nav', '==', 'true' ),
					),
					array(
						'id'      => 'slider_img_srcset',
						'type'    => 'switcher',
						'title'   => __( 'Responsive Images (srcset)', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'Let the browser pick the best image size for the featured image.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => true,
					),

				),
			)
		);

		//
		// Create a section
		\Techbella::createSection(
			$prefix,
			array(
				'title'  => __( 'Lightbox Popup', 'variantview-product-image-gallery-for-woocommerce' ),
				'slug'   => 'lightbox-popup',
				'icon'   => 'dashicons dashicons-editor-expand',
				'fields' => array(

					array(
						'id'      => 'lightbox_picker',
						'type'    => 'switcher',
						'default' => true,
						'desc'    => __( 'Click a product image to view it full size in a popup.', 'variantview-product-image-gallery-for-woocommerce' ),
						'title'   => __( 'Open Images in Lightbox', 'variantview-product-image-gallery-for-woocommerce' ),
					),

					array(
						'id'          => 'lightbox_bg',
						'type'        => 'color',
						'title'       => __( 'Lightbox Background', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'        => __( 'Color behind the lightbox image.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default'     => 'rgba(10,0,0,0.75)',
						'output_mode' => 'background-color',
						'output'      => '.fancybox-bg',
						'dependency'  => array( 'lightbox_picker', '==', 'true' ),
					),
					array(
						'id'          => 'lightbox_txt_color',
						'type'        => 'color',
						'title'       => __( 'Lightbox Text Color', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'        => __( 'Color of the caption and image counter.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default'     => '#fff',
						'output_mode' => 'color',
						'output'      => '.fancybox-caption,.fancybox-infobar',
						'dependency'  => array( 'lightbox_picker', '==', 'true' ),
					),
					array(
						'id'         => 'lightbox_img_count',
						'type'       => 'switcher',
						'default'    => true,
						'title'      => __( 'Show Image Counter', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'       => __( 'Show the current image number (for example 2 / 6) in the top corner.', 'variantview-product-image-gallery-for-woocommerce' ),
						'dependency' => array( 'lightbox_picker', '==', 'true' ),
					),

					array(
						'id'          => 'lightbox_icon_color',
						'type'        => 'color',
						'title'       => __( 'Button Icon Color', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'        => __( 'Color of the lightbox buttons (close, zoom, play).', 'variantview-product-image-gallery-for-woocommerce' ),
						'default'     => '#fff',
						'output_mode' => 'color',
						'output'      => '.fancybox-container .fancybox-button',
						'dependency'  => array( 'lightbox_picker', '==', 'true' ),
					),
					array(
						'id'          => 'lightbox_icon_bg_color',
						'type'        => 'color',
						'title'       => __( 'Button Background', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'        => __( 'Background color of the lightbox buttons.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default'     => '#000',
						'output_mode' => 'background-color',
						'output'      => '.fancybox-container .fancybox-button',
						'dependency'  => array( 'lightbox_picker', '==', 'true' ),
					),

				),
			)
		);
		// Create a section
		\Techbella::createSection(
			$prefix,
			array(
				'title'  => __( 'Image Zoom', 'variantview-product-image-gallery-for-woocommerce' ),
				'slug'   => 'image-zoom',
				'icon'   => 'dashicons dashicons-search',
				'fields' => array(

					// A textarea field
					array(
						'id'      => 'image_zoom',
						'type'    => 'switcher',
						'default' => true,
						'title'   => __( 'Hover Zoom', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'Magnify the image when the mouse moves over it.', 'variantview-product-image-gallery-for-woocommerce' ),

					),

				),
			)
		);
		// Create a top-tab
		\Techbella::createSection(
			$prefix,
			array(
				'id'    => 'thumbnail_tab', // Set a unique slug-like ID
				'title' => __( 'Thumbnail Strip', 'variantview-product-image-gallery-for-woocommerce' ),
				'slug'  => 'thumbnail-strip',
				'icon'  => 'dashicons dashicons-format-image',
			)
		);
		// Create a section
		\Techbella::createSection(
			$prefix,
			array(
				'parent' => 'thumbnail_tab', // The slug id of the parent section
				'title'  => __( 'Desktop', 'variantview-product-image-gallery-for-woocommerce' ),
				'slug'   => 'desktop',
				'fields' => array(

					array(
						'id'      => 'thumb_to_show',
						'type'    => 'number',
						'title'   => __( 'Visible Thumbnails', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'How many thumbnails are shown at once.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => 4,

					),
					array(
						'id'      => 'thumb_scroll_by',
						'type'    => 'number',
						'title'   => __( 'Thumbnails per Scroll', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'How many thumbnails move when a thumbnail arrow is clicked.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => 1,

					),

					array(
						'id'      => 'thumb_nav',
						'type'    => 'switcher',
						'default' => true,
						'title'   => __( 'Thumbnail Arrows', 'variantview-product-image-gallery-for-woocommerce' ),

						'desc'    => __( 'Show previous / next arrows on the thumbnail strip.', 'variantview-product-image-gallery-for-woocommerce' ),

					),
					array(
						'id'      => 'thumbnails_layout',
						'type'    => 'image_select',
						'title'   => __( 'Thumbnail Style', 'variantview-product-image-gallery-for-woocommerce' ),
						'class'   => 'image_picker_image',
						'options' => array(

							'border' => TECHBELLA_ROOT_URL . '/assets/img/border.png',

						),
						'default' => 'border',

					),

					array(
						'id'      => 'thumb_border_non_active_color',
						'type'    => 'color',
						'title'   => __( 'Inactive Thumbnail Border', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'Border color of thumbnails that are not selected.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => 'transparent',
						'output'  => array( 'border-color' => '.techbella-nav .slick-slide' ),

					),
					array(
						'id'      => 'thumb_border_active_color',
						'type'    => 'color',
						'title'   => __( 'Active Thumbnail Border', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'Border color of the selected thumbnail.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => '#000',
						'output'  => array( 'border-color' => '.techbella-nav .slick-current' ),

					),

				),
			)
		);
		\Techbella::createSection(
			$prefix,
			array(
				'parent' => 'thumbnail_tab', // The slug id of the parent section
				'title'  => __( 'Tablet', 'variantview-product-image-gallery-for-woocommerce' ),
				'slug'   => 'tablet',
				'fields' => array(
					array(
						'type'    => 'heading',
						'content' => __( 'Tablet: screens from 768px to 1024px wide', 'variantview-product-image-gallery-for-woocommerce' ),
					),

					array(
						'id'      => 'thumbnails_tabs_thumb_to_show',
						'type'    => 'number',
						'title'   => __( 'Visible Thumbnails', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'How many thumbnails are shown at once.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => 4,

					),
					array(
						'id'      => 'thumbnails_tabs_thumb_scroll_by',
						'type'    => 'number',
						'title'   => __( 'Thumbnails per Scroll', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'How many thumbnails move when a thumbnail arrow is clicked.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => 1,

					),

				),
			)
		);
		\Techbella::createSection(
			$prefix,
			array(
				'parent' => 'thumbnail_tab', // The slug id of the parent section
				'title'  => __( 'Mobile', 'variantview-product-image-gallery-for-woocommerce' ),
				'slug'   => 'mobile',
				'fields' => array(
					array(
						'type'    => 'heading',
						'content' => __( 'Mobile: screens narrower than 768px', 'variantview-product-image-gallery-for-woocommerce' ),
					),

					array(
						'id'      => 'thumbnails_mobile_thumb_to_show',
						'type'    => 'number',
						'title'   => __( 'Visible Thumbnails', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'How many thumbnails are shown at once.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => 4,

					),
					array(
						'id'      => 'thumbnails_mobile_thumb_scroll_by',
						'type'    => 'number',
						'title'   => __( 'Thumbnails per Scroll', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'How many thumbnails move when a thumbnail arrow is clicked.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => 1,

					),

				),
			)
		);
		// Create a section
		\Techbella::createSection(
			$prefix,
			array(
				'title'  => __( 'Tools', 'variantview-product-image-gallery-for-woocommerce' ),
				'slug'   => 'tools',
				'icon'   => 'dashicons dashicons-admin-generic',
				'fields' => array(
					array(
						'id'    => 'check_divi_builder',
						'type'  => 'switcher',
						'title' => __( 'Divi Compatibility', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'  => __( 'Turn on if your product page was built with the Divi page builder.', 'variantview-product-image-gallery-for-woocommerce' ),
					),
					array(
						'id'         => 'gallery_shortcode',
						'type'       => 'text',
						'title'      => __( 'Page Builder Shortcode', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'       => __( 'If you\'re using the Elementor, Divi or any other page Builders, paste this shortcode into your product page layout to show the gallery.', 'variantview-product-image-gallery-for-woocommerce' ),
						'default'    => '[techbella_product_gallery_slider]',
						'attributes' => array(
							'readonly' => 'readonly',
						),
					),
					array(
						'id'      => 'additional_gallery_load',
						'type'    => 'select',
						'title'   => __( 'Variation Image Loading', 'variantview-product-image-gallery-for-woocommerce' ),
						'desc'    => __( 'Choose when the gallery reloads (via AJAX) after a variation is selected.<br>-Only if variation has additional images: AJAX will trigger only when the selected variation includes extra gallery images<br>-Always trigger gallery on variation change: AJAX will run every time a variation is changed, even if that variation doesn\'t have gallery images.', 'variantview-product-image-gallery-for-woocommerce' ),
						'options' => array(
							'if_have_gallery'     => __( 'Only if variation has additional Images', 'variantview-product-image-gallery-for-woocommerce' ),
							'always_load_gallery' => __( 'Always trigger gallery on variation change', 'variantview-product-image-gallery-for-woocommerce' ),
						),
						'default' => 'if_have_gallery',
					),
					array(
						'id'      => 'slider_image_size',
						'type'    => 'image_sizes',
						'title'   => __( 'Main Image Size', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => 'woocommerce_single',
					),
					array(
						'id'      => 'thumbnail_image_size',
						'type'    => 'image_sizes',
						'title'   => __( 'Thumbnail Image Size', 'variantview-product-image-gallery-for-woocommerce' ),
						'default' => 'woocommerce_gallery_thumbnail',
					),
					array(
						'type'    => 'submessage',
						'style'   => 'info',
						'content' => __( 'If the image size is not loading correctly on the single product page, because the image size you selected is not available for the product images. <br> To solve this problem download this plugin <a target="_blank" href="https://wordpress.org/plugins/regenerate-thumbnails/">Regenerate Thumbnails</a> and regenerate all images from "Tools > Regenerate Thumbnails" Menu', 'variantview-product-image-gallery-for-woocommerce' ),
					),

				),
			)
		);
		// Capability first
		if ( current_user_can( 'manage_options' ) ) {
			\Techbella::createSection(
				$prefix,
				array(
					'title'  => __( 'Import / Export', 'variantview-product-image-gallery-for-woocommerce' ),
					'slug'   => 'import-export',
					'icon'   => 'dashicons dashicons-update',
					'fields' => array(

						array(
							'type' => 'backup',
						),

					),
				)
			);
		}
	}
}
