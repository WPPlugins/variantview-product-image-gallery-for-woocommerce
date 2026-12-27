<?php

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Techbella_Product_Gallery\Product;

if ( ! function_exists( 'techbella_get_wp_image_sizes' ) ) {
	/**
	 * Get all registered image sizes with details.
	 *
	 * @return array
	 */
	function techbella_get_wp_image_sizes() {
		global $_wp_additional_image_sizes;
		$sizes = array();

		foreach ( get_intermediate_image_sizes() as $_size ) {
			if ( in_array( $_size, array( 'thumbnail', 'medium', 'medium_large', 'large' ), true ) ) {
				$width           = get_option( "{$_size}_size_w" );
				$height          = get_option( "{$_size}_size_h" );
				$crop            = (bool) get_option( "{$_size}_crop" ) ? 'hard' : 'soft';
				$sizes[ $_size ] = ucfirst( "{$_size} - $crop:{$width}x{$height}" );
			} elseif ( isset( $_wp_additional_image_sizes[ $_size ] ) ) {
				$width           = $_wp_additional_image_sizes[ $_size ]['width'];
				$height          = $_wp_additional_image_sizes[ $_size ]['height'];
				$crop            = $_wp_additional_image_sizes[ $_size ]['crop'] ? 'hard' : 'soft';
				$sizes[ $_size ] = ucfirst( "{$_size} - $crop:{$width}X{$height}" );
			}
		}
		return $sizes;
	}
}

if ( ! function_exists( 'techbella_get_option' ) ) {
	/**
	 * Get plugin option from settings.
	 *
	 * @param string $option
	 * @param mixed  $default
	 * @return mixed
	 */
	function techbella_get_option( $option, $default = '' ) {
		$options = get_option( 'techbella_form' );
		if ( isset( $options[ $option ] ) ) {
			return $options[ $option ];
		}
		return $default;
	}
}



add_filter( 'plugin_row_meta', 'techbella_plugin_meta_links', 10, 2 );
/**
 * Add links to plugin's description in plugins table.
 *
 * @param array  $links Initial list of links.
 * @param string $file  Basename of current plugin.
 * @return array
 */
function techbella_plugin_meta_links( $links, $file ) {
	if ( defined( 'TECHBELLA_PLUGIN_BASE' ) && TECHBELLA_PLUGIN_BASE === $file ) {
		$support_link = '<a style="color:red;" target="_blank" rel="noopener" href="https://wordpress.org/support/plugin/variantview-product-image-gallery-for-woocommerce/" title="' . esc_attr__( 'Get help', 'variantview-product-image-gallery-for-woocommerce' ) . '">' . esc_html__( 'Help & Support', 'variantview-product-image-gallery-for-woocommerce' ) . '</a>';
		$rate_twist   = '<a target="_blank" href="https://wordpress.org/support/plugin/variantview-product-image-gallery-for-woocommerce/reviews/">' . esc_html__( 'Rate this plugin »', 'variantview-product-image-gallery-for-woocommerce' ) . '</a>';
		$links[]      = $support_link;
		$links[]      = $rate_twist;
	}
	return $links;
}

add_filter( 'wc_get_template', 'techbella_get_template', 10, 5 );

if ( ! function_exists( 'techbella_get_template' ) ) {
	/**
	 * Override WooCommerce template location.
	 *
	 * @param string $located
	 * @param string $template_name
	 * @param array  $args
	 * @param string $template_path
	 * @param string $default_path
	 * @return string
	 */
	function techbella_get_template( $located, $template_name, $args, $template_path, $default_path ) {
		if ( 'single-product/product-image.php' === $template_name && defined( 'TECHBELLA_INC' ) ) {
			$located = TECHBELLA_INC . 'product-image.php';
		}
		return $located;
	}
}

if ( ! function_exists( 'techbella_get_image_gallery_html' ) ) {
	/**
	 * Get gallery image HTML.
	 *
	 * @param int  $attachment_id
	 * @param bool $main_image
	 * @return string
	 */
	function techbella_get_image_gallery_html( $attachment_id, $main_image = false ) {
		$size                      = apply_filters( 'techbella_new_main_img_size', Product::option( 'slider_image_size' ) );
		$lightbox                  = ( Product::option( 'lightbox_picker' ) == 1 ) ? 'true' : 'false';
		$img_caption               = '';
		$zoom_image_size           = Product::option( 'zoom_image_size', 'large' );
		$lightbox_animation        = 'fade';
		$lightbox_slides_animation = 'fade';
		$lightbox_img_count        = ( Product::option( 'lightbox_img_count' ) == 1 ) ? 'true' : 'false';
		$gallery_first_item_class  = 'woocommerce-product-gallery__image';
		$gallery__image            = $main_image ? 'class="' . esc_attr( $gallery_first_item_class ) . ' techbella_image"' : 'class="techbella_image"';
		$img_lightbox_url          = esc_url( wp_get_attachment_image_url( $attachment_id, apply_filters( 'techbella_gallery_slider_lightbox_image_size', 'full' ) ) );
		$image                     = wp_get_attachment_image(
			$attachment_id,
			$size,
			false,
			array(
				'alt'              => trim( wp_strip_all_tags( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) ),
				'class'            => esc_attr( $main_image ? 'wp-post-image img-attr ' . apply_filters( 'techbella_add_img_class', '' ) : 'img-attr ' . apply_filters( 'techbella_add_img_class', '' ) ),
				'src'              => esc_url( apply_filters( 'techbella_lazyload_src', wp_get_attachment_image_url( $attachment_id, $size ) ) ),
				'data-lazy'        => esc_url( wp_get_attachment_image_url( $attachment_id, $size ) ),
				'data-o_img'       => esc_url( wp_get_attachment_image_url( $attachment_id, $size ) ),
				'data-large_image' => esc_url( wp_get_attachment_image_url( $attachment_id, apply_filters( 'techbella_gallery_slider_zoom_image_size', $zoom_image_size ) ) ),
				'data-zoom-image'  => esc_url( wp_get_attachment_image_url( $attachment_id, apply_filters( 'techbella_gallery_slider_zoom_image_size', $zoom_image_size ) ) ),
				'data-caption'     => esc_attr( $img_caption ),
			),
			$attachment_id,
			$main_image
		);

		if ( 'true' === $lightbox ) {
			$markup = '<div ' . $gallery__image . ' data-attachment-id="' . esc_attr( $attachment_id ) . '"><a aria-label="' . esc_attr__( 'Open image in lightbox', 'variantview-product-image-gallery-for-woocommerce' ) . '" href="' . $img_lightbox_url . '" data-elementor-open-lightbox="no" data-caption="' . esc_attr( $img_caption ) . '" data-thumb="' . esc_url( wp_get_attachment_image_url( $attachment_id, apply_filters( 'techbella_new_thumb_img_size', 'woocommerce_gallery_thumbnail' ) ) ) . '" data-fancybox="techbella" data-large_image="' . esc_url( wp_get_attachment_image_url( $attachment_id, apply_filters( 'techbella_gallery_slider_zoom_image_size', $zoom_image_size ) ) ) . '" data-animation-effect="' . esc_attr( $lightbox_animation ) . '" data-transition-effect="' . esc_attr( $lightbox_slides_animation ) . '" data-infobar="' . esc_attr( $lightbox_img_count ) . '" data-loop="true" data-hash="false" data-click-slide="close" data-options=\'{"buttons": ' . ( 1 == Product::option( 'image_zoom' ) ? '["zoom","slideShow","fullScreen","close"]' : '["slideShow","fullScreen","close"]' ) . ' }\'>' . $image . '</a>' . '</div>';
			return $markup;
		} else {
			$markup = '<div ' . $gallery__image . ' data-attachment-id="' . esc_attr( $attachment_id ) . '">' . $image . '</div>';
			return $markup;
		}
	}
}

if ( ! function_exists( 'techbella_get_image_gallery_thumb_html' ) ) {
	/**
	 * Get gallery thumbnail HTML.
	 *
	 * @param int  $attachment_id
	 * @param bool $main_image
	 * @return string
	 */
	function techbella_get_image_gallery_thumb_html( $attachment_id, $main_image = false ) {
		$size                = apply_filters( 'techbella_new_thumb_img_size', Product::option( 'thumbnail_image_size' ) );
		$gallery_thumb_image = $main_image ? 'class="gallery_thumbnail_first thumbnail_image"' : 'class="thumbnail_image"';
		$image               = wp_get_attachment_image(
			$attachment_id,
			$size,
			false,
			array(
				'alt'        => trim( wp_strip_all_tags( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) ),
				'class'      => esc_attr( $main_image ? 'wp-post-image img-attr ' . apply_filters( 'techbella_add_img_class', '' ) : 'img-attr ' . apply_filters( 'techbella_add_img_class', '' ) ),
				'src'        => esc_url( apply_filters( 'techbella_lazyload_src', wp_get_attachment_image_url( $attachment_id, $size ) ) ),
				'data-lazy'  => esc_url( wp_get_attachment_image_url( $attachment_id, $size ) ),
				'data-thumb' => esc_url( wp_get_attachment_image_url( $attachment_id, $size ) ),
			)
		);

		return '<div ' . $gallery_thumb_image . '>' . $image . '</div>';
	}
}

// Remove the Phlox theme shop plugin lightbox filter to avoid conflicts.
remove_filter( 'woocommerce_single_product_image_thumbnail_html', 'auxin_single_product_lightbox', 10, 2 );

function techbella_divi_theme_bannar() {
	if ( ! defined( 'ET_CORE_VERSION' ) || ! empty( techbella_get_option( 'check_divi_builder' ) ) ) {
		return;
	}
	echo '<div class="notice notice-warning is-dismissible"><p><strong>' . esc_html__( 'You are using the Divi theme.', 'variantview-product-image-gallery-for-woocommerce' ) . '</strong> ';
	echo esc_html__( 'If your product page was built with the Divi builder, turn on "Divi Compatibility" in the "Tools" section. Otherwise the gallery will not display correctly.', 'variantview-product-image-gallery-for-woocommerce' );
	echo '</p></div>';
}

if ( ! function_exists( 'techbella_gallery_allowed_html' ) ) {
	/**
	 * HTML allowed in the gallery markup: post HTML plus the image, link and
	 * data attributes the slider, lightbox and zoom scripts need.
	 *
	 * @return array
	 */
	function techbella_gallery_allowed_html() {
		$allowed = wp_kses_allowed_html( 'post' );
		$extra   = array(
			'div'    => array( 'class', 'id', 'dir', 'style', 'role', 'aria-label', 'aria-hidden', 'tabindex', 'data-*' ),
			'a'      => array( 'class', 'href', 'title', 'target', 'rel', 'role', 'aria-label', 'tabindex', 'data-*' ),
			'img'    => array( 'class', 'src', 'srcset', 'sizes', 'alt', 'title', 'width', 'height', 'loading', 'decoding', 'fetchpriority', 'style', 'data-*' ),
			'span'   => array( 'class', 'style', 'aria-hidden', 'data-*' ),
			'i'      => array( 'class', 'aria-hidden' ),
			'button' => array( 'class', 'type', 'aria-label', 'data-*' ),
		);
		foreach ( $extra as $tag => $attributes ) {
			$allowed[ $tag ] = isset( $allowed[ $tag ] ) ? $allowed[ $tag ] : array();
			foreach ( $attributes as $attribute ) {
				$allowed[ $tag ][ $attribute ] = true;
			}
		}
		return apply_filters( 'techbella_gallery_allowed_html', $allowed );
	}
}
