<?php

/**
 * Single Product Image
 *
 * @package WooCommerce\Templates
 * @version 12.0.0
 */

defined( 'ABSPATH' ) || exit;

// Note: `wc_get_gallery_image_html` was added in WC 3.3.2 and did not exist prior. This check protects against theme overrides being used on older versions of WC.
if ( ! function_exists( 'wc_get_gallery_image_html' ) || ! apply_filters( 'techbella_default_gallery_hook', true ) ) {
	return;
}

global $product;
$techbella_post_thumbnail_id = $product->get_image_id();
$techbella_html              = '';
$techbella_wrapper_classes   = apply_filters(
	'woocommerce_single_product_image_gallery_classes', // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core hook.
	array(
		'variantview-product-image-gallery-for-woocommerce',
		'woocommerce-product-gallery',
		'techbella--' . ( has_post_thumbnail() ? 'with-images' : 'without-images' ),
		'images',

	)
);

$techbella_slider_rtl         = ( is_rtl() ) ? 'true' : 'false';
$techbella_lightbox_img_count = ( '1' == techbella_get_option( 'lightbox_img_count' ) ) ? 'true' : 'false';

do_action( 'techbella_before_image_gallery' );

?>

<div class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $techbella_wrapper_classes ) ) ); ?>" <?php echo esc_attr( 'true' == $techbella_slider_rtl ? 'dir=rtl' : '' ); ?> >

		<?php

		echo '<div class="techbella-for">';
		if ( has_post_thumbnail() ) {

			$techbella_image = wp_get_attachment_image(
				$techbella_post_thumbnail_id,
				techbella_get_option( 'slider_image_size' ),
				true,
				array(
					'class'            => 'woocommerce-product-gallery__image attachment-shop_single size-shop_single wp-post-image',
					'data-zoom_src'    => wp_get_attachment_image_url( $techbella_post_thumbnail_id, apply_filters( 'techbella_gallery_slider_zoom_image_size', 'full' ) ),
					'data-large_image' => wp_get_attachment_image_url( $techbella_post_thumbnail_id, apply_filters( 'techbella_gallery_slider_zoom_image_size', 'full' ) ),
					'alt'              => trim( wp_strip_all_tags( get_post_meta( $techbella_post_thumbnail_id, '_wp_attachment_image_alt', true ) ) ),
					'data-o_img'       => wp_get_attachment_image_url( $techbella_post_thumbnail_id, apply_filters( 'techbella_new_main_img_size', techbella_get_option( 'slider_image_size' ) ) ),
					'data-zoom-image'  => wp_get_attachment_image_url( $techbella_post_thumbnail_id, apply_filters( 'techbella_gallery_slider_zoom_image_size', 'large' ) ),
				)
			);
		} else {
			$techbella_placeholder_id = get_option( 'woocommerce_placeholder_image', 0 );
			$techbella_image          = wp_get_attachment_image(
				$techbella_placeholder_id,
				techbella_get_option( 'slider_image_size' ),
				true,
				array(
					'class'            => 'attachment-shop_single size-shop_single wp-post-image',
					'data-zoom_src'    => wp_get_attachment_image_url( $techbella_placeholder_id, apply_filters( 'techbella_gallery_slider_zoom_image_size', 'full' ) ),
					'data-large_image' => wp_get_attachment_image_url( $techbella_placeholder_id, apply_filters( 'techbella_gallery_slider_zoom_image_size', 'full' ) ),
					'alt'              => trim( wp_strip_all_tags( get_post_meta( $techbella_placeholder_id, '_wp_attachment_image_alt', true ) ) ),
					'data-o_img'       => wp_get_attachment_image_url( $techbella_placeholder_id, apply_filters( 'techbella_new_main_img_size', techbella_get_option( 'slider_image_size' ) ) ),
					'data-zoom-image'  => wp_get_attachment_image_url( $techbella_placeholder_id, apply_filters( 'techbella_gallery_slider_zoom_image_size', 'large' ) ),
				)
			);
		}
			$techbella_attachment_ids = $product->get_gallery_image_ids();

			$techbella_lightbox_src = wc_get_product_attachment_props( $techbella_post_thumbnail_id );

			$techbella_img_caption = esc_attr( wp_strip_all_tags( get_the_title( $techbella_post_thumbnail_id ) ) );
		if ( apply_filters( 'techbella_show_featured_image_in_gallery', true ) ) {

			if ( '1' == techbella_get_option( 'lightbox_picker' ) ) {
				$techbella_html .= '<div class="woocommerce-product-gallery__image single-product-main-image">';
				$techbella_html .= '<a class="techbella-lightbox-icon" data-caption="' . $techbella_img_caption . '" data-fancybox="techbella-lightbox"  href="' . esc_url( $techbella_lightbox_src['url'] ) . '"     data-mobile=["clickContent:close","clickSlide:close"] 	data-click-slide="close" 	data-animation-effect="fade" 	data-loop="true"     data-infobar="' . esc_attr( $techbella_lightbox_img_count ) . '"     data-hash="false" >' . $techbella_image . '</a></div>';

			} else {
				$techbella_html .= '<div class="woocommerce-product-gallery__image single-product-main-image">' . $techbella_image . '</div>';

			}
		}

			echo wp_kses( apply_filters( 'woocommerce_single_product_image_thumbnail_html', $techbella_html, $techbella_post_thumbnail_id ), techbella_gallery_allowed_html() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core hook.


		if ( $techbella_attachment_ids ) {
			foreach ( $techbella_attachment_ids as $techbella_attachment_id ) {
				$techbella_zoom_image      = wp_get_attachment_image_src( $techbella_attachment_id, apply_filters( 'techbella_gallery_slider_zoom_image_size', 'full' ) );
				$techbella_zoom_url        = $techbella_zoom_image ? $techbella_zoom_image[0] : '';
				$techbella_thumbnail_image = wp_get_attachment_image(
					$techbella_attachment_id,
					techbella_get_option( 'slider_image_size' ),
					true,
					array(
						'class'            => 'attachment-shop_single',
						'data-zoom_src'    => $techbella_zoom_url,
						'data-large_image' => $techbella_zoom_url,
						'alt'              => trim( wp_strip_all_tags( get_post_meta( $techbella_attachment_id, '_wp_attachment_image_alt', true ) ) ),
					)
				);
				$techbella_lightbox_src    = wc_get_product_attachment_props( $techbella_attachment_id );

				$techbella_img_caption     = esc_attr( wp_strip_all_tags( get_the_title( $techbella_attachment_id ) ) );
				$techbella_attachment_html = '';
				if ( '1' == techbella_get_option( 'lightbox_picker' ) ) {
					$techbella_attachment_html .= '<div><a class="techbella-lightbox-icon" data-fancybox="techbella-lightbox"                 data-caption="' . $techbella_img_caption . '"                 href="' . esc_url( $techbella_lightbox_src['url'] ) . '" data-mobile=["clickContent:close","clickSlide:close"] 				data-click-slide="close" 				data-animation-effect="fade" 				data-loop="true"                 data-hash="false"                 data-infobar="' . esc_attr( $techbella_lightbox_img_count ) . '"                 >' . $techbella_thumbnail_image . '</a></div>';

				} else {
					$techbella_attachment_html .= '<div>' . $techbella_thumbnail_image . '</div>';
				}

				echo wp_kses( apply_filters( 'woocommerce_single_product_image_thumbnail_html', $techbella_attachment_html, $techbella_post_thumbnail_id ), techbella_gallery_allowed_html() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core hook.

			}
		}
			echo '</div>';


			do_action( 'woocommerce_product_thumbnails' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core hook.

			$techbella_attachment_ids         = $product->get_gallery_image_ids();
			$techbella_gallery_thumbnail_size = techbella_get_option( 'thumbnail_image_size' );

		if ( $techbella_attachment_ids ) {
			echo '<div class="techbella-nav">';
			if ( has_post_thumbnail() ) {

				$techbella_image = wp_get_attachment_image(
					$techbella_post_thumbnail_id,
					$techbella_gallery_thumbnail_size,
					true,
					array(
						'class' => 'woocommerce-product-gallery__image gallery_thumbnail_first ',
						'alt'   => trim( wp_strip_all_tags( get_post_meta( $techbella_post_thumbnail_id, '_wp_attachment_image_alt', true ) ) ),
					)
				);
			} else {
				$techbella_placeholder_id = get_option( 'woocommerce_placeholder_image', 0 );
				$techbella_image          = wp_get_attachment_image(
					$techbella_placeholder_id,
					$techbella_gallery_thumbnail_size,
					true,
					array(
						'class' => 'techbella-thumb-main-image',
						'alt'   => trim( wp_strip_all_tags( get_post_meta( $techbella_placeholder_id, '_wp_attachment_image_alt', true ) ) ),
					)
				);

			}
			if ( apply_filters( 'techbella_show_featured_image_in_gallery', true ) ) {
						echo '<div>' . wp_kses( $techbella_image, techbella_gallery_allowed_html() ) . '</div>';
			}
			foreach ( $techbella_attachment_ids as $techbella_attachment_id ) {
				$techbella_thumbnail_image = wp_get_attachment_image(
					$techbella_attachment_id,
					$techbella_gallery_thumbnail_size,
					true,
					array(
						'alt' => trim( wp_strip_all_tags( get_post_meta( $techbella_attachment_id, '_wp_attachment_image_alt', true ) ) ),
					)
				);
				echo '<div>' . wp_kses( $techbella_thumbnail_image, techbella_gallery_allowed_html() ) . '</div>';
			}
			echo '</div>';
		}
			do_action( 'techbella_after_image_gallery' );

		?>

</div>
