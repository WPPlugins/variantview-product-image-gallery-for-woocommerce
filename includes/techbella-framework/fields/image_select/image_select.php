<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: image_select
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'Techbella_Field_image_select' ) ) {
  class Techbella_Field_image_select extends Techbella_Fields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $args = wp_parse_args( $this->field, array(
        'multiple' => false,
        'inline'   => false,
        'options'  => array(),
      ) );

      $inline = ( $args['inline'] ) ? ' techbella--inline-list' : '';

      $value = ( is_array( $this->value ) ) ? $this->value : array_filter( (array) $this->value );

      echo wp_kses( $this->field_before(), techbella_allowed_html() );

      if ( ! empty( $args['options'] ) ) {

        echo '<div class="techbella-siblings techbella--image-group'. esc_attr( $inline ) .'" data-multiple="'. esc_attr( $args['multiple'] ) .'">';

        $num = 1;

        foreach ( $args['options'] as $key => $option ) {

          $type    = ( $args['multiple'] ) ? 'checkbox' : 'radio';
          $extra   = ( $args['multiple'] ) ? '[]' : '';
          $active  = ( in_array( $key, $value ) ) ? ' techbella--active' : '';
          $checked = ( in_array( $key, $value ) ) ? ' checked' : '';

          echo '<div class="techbella--sibling techbella--image'. esc_attr( $active ) .'">';
            echo '<figure>';
              echo '<img src="'. esc_url( $option ) .'" alt="img-'. esc_attr( $num++ ) .'" />';
              echo wp_kses( '<input type="'. esc_attr( $type ) .'" name="'. esc_attr( $this->field_name( $extra ) ) .'" value="'. esc_attr( $key ) .'"'. $this->field_attributes() . esc_attr( $checked ) .'/>', techbella_allowed_html() );
            echo '</figure>';
          echo '</div>';

        }

        echo '</div>';

      }

      echo wp_kses( $this->field_after(), techbella_allowed_html() );

    }

    public function output() {

      $output    = '';
      $bg_image  = array();
      $important = ( ! empty( $this->field['output_important'] ) ) ? '!important' : '';
      $elements  = techbella_sanitize_css_selector( $this->field['output'] );
      $image_url = ( is_scalar( $this->value ) ) ? esc_url_raw( (string) $this->value, array( 'http', 'https' ) ) : '';

      // Only plain http(s) URLs without characters that could close url() are allowed.
      if ( ! empty( $elements ) && $image_url !== '' && ! preg_match( '/[\\s\'"()\\\\;{}]/', $image_url ) ) {
        $output = $elements .'{background-image:url('. $image_url .')'. $important .';}';
      }

      $this->parent->output_css .= $output;

      return $output;

    }

  }
}
