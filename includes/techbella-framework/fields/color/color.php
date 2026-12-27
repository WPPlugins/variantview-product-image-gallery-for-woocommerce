<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: color
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'Techbella_Field_color' ) ) {
  class Techbella_Field_color extends Techbella_Fields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $default_attr = ( ! empty( $this->field['default'] ) ) ? ' data-default-color="'. esc_attr( $this->field['default'] ) .'"' : '';

      echo wp_kses( $this->field_before(), techbella_allowed_html() );
      echo wp_kses( '<input type="text" name="'. esc_attr( $this->field_name() ) .'" value="'. esc_attr( $this->value ) .'" class="techbella-color"'. $default_attr . $this->field_attributes() .'/>', techbella_allowed_html() );
      echo wp_kses( $this->field_after(), techbella_allowed_html() );

    }

    public function output() {

      $output    = '';
      $elements  = ( is_array( $this->field['output'] ) ) ? $this->field['output'] : array_filter( (array) $this->field['output'] );
      $important = ( ! empty( $this->field['output_important'] ) ) ? '!important' : '';
      $mode      = ( ! empty( $this->field['output_mode'] ) ) ? techbella_sanitize_css_property( $this->field['output_mode'] ) : 'color';
      $value     = techbella_sanitize_css_color( $this->value );

      if ( ! empty( $elements ) && $value !== '' && $mode !== '' ) {
        foreach ( $elements as $key_property => $element ) {
          if ( is_numeric( $key_property ) ) {
            $output = techbella_sanitize_css_selector( $elements ) .'{'. $mode .':'. $value . $important .';}';
            break;
          } else {
            $property = techbella_sanitize_css_property( $key_property );
            if ( $property !== '' ) {
              $output .= techbella_sanitize_css_selector( $element ) .'{'. $property .':'. $value . $important .'}';
            }
          }
        }
      }

      $this->parent->output_css .= $output;

      return $output;

    }

  }
}
