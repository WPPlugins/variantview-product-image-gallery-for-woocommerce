<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: submessage
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'Techbella_Field_submessage' ) ) {
  class Techbella_Field_submessage extends Techbella_Fields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $style = ( ! empty( $this->field['style'] ) ) ? $this->field['style'] : 'normal';

      echo wp_kses( '<div class="techbella-submessage techbella-submessage-'. esc_attr( $style ) .'">'. $this->field['content'] .'</div>', techbella_allowed_html() );

    }

  }
}
