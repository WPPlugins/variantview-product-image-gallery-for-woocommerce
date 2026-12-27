<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: number
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'Techbella_Field_number' ) ) {
  class Techbella_Field_number extends Techbella_Fields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $args = wp_parse_args( $this->field, array(
        'min'  => 'any',
        'max'  => 'any',
        'step' => 'any',
        'unit' => '',
      ) );

      echo wp_kses( $this->field_before(), techbella_allowed_html() );
      echo '<div class="techbella--wrap">';
      echo wp_kses( '<input type="number" name="'. esc_attr( $this->field_name() ) .'" value="'. esc_attr( $this->value ) .'"'. $this->field_attributes() .' min="'. esc_attr( $args['min'] ) .'" max="'. esc_attr( $args['max'] ) .'" step="'. esc_attr( $args['step'] ) .'"/>', techbella_allowed_html() );
      echo ( ! empty( $args['unit'] ) ) ? '<span class="techbella--unit">'. esc_attr( $args['unit'] ) .'</span>' : '';
      echo '</div>';
      echo wp_kses( $this->field_after(), techbella_allowed_html() );

    }

    public function output() {

      $output    = '';
      $elements  = ( is_array( $this->field['output'] ) ) ? $this->field['output'] : array_filter( (array) $this->field['output'] );
      $important = ( ! empty( $this->field['output_important'] ) ) ? '!important' : '';
      $mode      = ( ! empty( $this->field['output_mode'] ) ) ? techbella_sanitize_css_property( $this->field['output_mode'] ) : 'width';
      $unit      = ( ! empty( $this->field['unit'] ) ) ? techbella_sanitize_css_unit( $this->field['unit'] ) : 'px';
      $value     = techbella_sanitize_css_number( $this->value );

      if ( ! empty( $elements ) && $value !== '' ) {
        foreach ( $elements as $key_property => $element ) {
          if ( is_numeric( $key_property ) ) {
            if ( $mode ) {
              $output = techbella_sanitize_css_selector( $elements ) .'{'. $mode .':'. $value . $unit . $important .';}';
            }
            break;
          } else {
            $property = techbella_sanitize_css_property( $key_property );
            if ( $property !== '' ) {
              $output .= techbella_sanitize_css_selector( $element ) .'{'. $property .':'. $value . $unit . $important .'}';
            }
          }
        }
      }

      $this->parent->output_css .= $output;

      return $output;

    }

  }
}
