<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: slider
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'Techbella_Field_slider' ) ) {
  class Techbella_Field_slider extends Techbella_Fields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $args = wp_parse_args( $this->field, array(
        'max'  => 100,
        'min'  => 0,
        'step' => 1,
        'unit' => '',
      ) );

      $is_unit = ( ! empty( $args['unit'] ) ) ? ' techbella--is-unit' : '';

      echo wp_kses( $this->field_before(), techbella_allowed_html() );

      echo '<div class="techbella--wrap">';
      echo '<div class="techbella-slider-ui"></div>';
      echo '<div class="techbella--input">';
      echo wp_kses( '<input type="number" name="'. esc_attr( $this->field_name() ) .'" value="'. esc_attr( $this->value ) .'"'. $this->field_attributes( array( 'class' => 'techbella-input-number'. esc_attr( $is_unit ) ) ) .' data-min="'. esc_attr( $args['min'] ) .'" data-max="'. esc_attr( $args['max'] ) .'" data-step="'. esc_attr( $args['step'] ) .'" step="any" />', techbella_allowed_html() );
      echo ( ! empty( $args['unit'] ) ) ? '<span class="techbella--unit">'. esc_attr( $args['unit'] ) .'</span>' : '';
      echo '</div>';
      echo '</div>';

      echo wp_kses( $this->field_after(), techbella_allowed_html() );

    }

    public function enqueue() {

      if ( ! wp_script_is( 'jquery-ui-slider' ) ) {
        wp_enqueue_script( 'jquery-ui-slider' );
      }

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
