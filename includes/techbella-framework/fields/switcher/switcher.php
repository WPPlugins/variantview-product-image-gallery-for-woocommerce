<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: switcher
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'Techbella_Field_switcher' ) ) {
  class Techbella_Field_switcher extends Techbella_Fields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $active     = ( ! empty( $this->value ) ) ? ' techbella--active' : '';
      $text_on    = ( ! empty( $this->field['text_on'] ) ) ? $this->field['text_on'] : esc_html__( 'On', 'variantview-product-image-gallery-for-woocommerce' );
      $text_off   = ( ! empty( $this->field['text_off'] ) ) ? $this->field['text_off'] : esc_html__( 'Off', 'variantview-product-image-gallery-for-woocommerce' );
      $text_width = ( ! empty( $this->field['text_width'] ) ) ? ' style="width: '. esc_attr( $this->field['text_width'] ) .'px;"': '';

      echo wp_kses( $this->field_before(), techbella_allowed_html() );

      echo wp_kses( '<div class="techbella--switcher'. esc_attr( $active ) .'"'. $text_width .'>', techbella_allowed_html() );
      echo '<span class="techbella--on">'. esc_attr( $text_on ) .'</span>';
      echo '<span class="techbella--off">'. esc_attr( $text_off ) .'</span>';
      echo '<span class="techbella--ball"></span>';
      echo wp_kses( '<input type="hidden" name="'. esc_attr( $this->field_name() ) .'" value="'. esc_attr( $this->value ) .'"'. $this->field_attributes() .' />', techbella_allowed_html() );
      echo '</div>';

      echo ( ! empty( $this->field['label'] ) ) ? '<span class="techbella--label">'. esc_attr( $this->field['label'] ) . '</span>' : '';

      echo wp_kses( $this->field_after(), techbella_allowed_html() );

    }

  }
}
