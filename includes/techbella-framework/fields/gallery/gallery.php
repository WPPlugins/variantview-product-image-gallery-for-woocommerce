<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: gallery
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'Techbella_Field_gallery' ) ) {
  class Techbella_Field_gallery extends Techbella_Fields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $args = wp_parse_args( $this->field, array(
        'add_title'   => esc_html__( 'Add Gallery', 'variantview-product-image-gallery-for-woocommerce' ),
        'edit_title'  => esc_html__( 'Edit Gallery', 'variantview-product-image-gallery-for-woocommerce' ),
        'clear_title' => esc_html__( 'Clear', 'variantview-product-image-gallery-for-woocommerce' ),
      ) );

      $hidden = ( empty( $this->value ) ) ? ' hidden' : '';

      echo wp_kses( $this->field_before(), techbella_allowed_html() );

      echo '<ul>';
      if ( ! empty( $this->value ) ) {

        $values = explode( ',', $this->value );

        foreach ( $values as $id ) {
          $attachment = wp_get_attachment_image_src( $id, 'thumbnail' );
          if ( $attachment ) {
            echo '<li><img src="'. esc_url( $attachment[0] ) .'" /></li>';
          }
        }

      }
      echo '</ul>';

      echo wp_kses( '<a href="#" class="button button-primary techbella-button">'. $args['add_title'] .'</a>', techbella_allowed_html() );
      echo wp_kses( '<a href="#" class="button techbella-edit-gallery'. esc_attr( $hidden ) .'">'. $args['edit_title'] .'</a>', techbella_allowed_html() );
      echo wp_kses( '<a href="#" class="button techbella-warning-primary techbella-clear-gallery'. esc_attr( $hidden ) .'">'. $args['clear_title'] .'</a>', techbella_allowed_html() );
      echo wp_kses( '<input type="hidden" name="'. esc_attr( $this->field_name() ) .'" value="'. esc_attr( $this->value ) .'"'. $this->field_attributes() .'/>', techbella_allowed_html() );

      echo wp_kses( $this->field_after(), techbella_allowed_html() );

    }

  }
}
