<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Array search key & value
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_array_search' ) ) {
  function techbella_array_search( $array, $key, $value ) {

    $results = array();

    if ( is_array( $array ) ) {
      if ( isset( $array[$key] ) && $array[$key] == $value ) {
        $results[] = $array;
      }

      foreach ( $array as $sub_array ) {
        $results = array_merge( $results, techbella_array_search( $sub_array, $key, $value ) );
      }

    }

    return $results;

  }
}

/**
 *
 * Between Microtime
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_timeout' ) ) {
  function techbella_timeout( $timenow, $starttime, $timeout = 30 ) {
    return ( ( $timenow - $starttime ) < $timeout ) ? true : false;
  }
}

/**
 *
 * Check for wp editor api
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_wp_editor_api' ) ) {
  function techbella_wp_editor_api() {
    global $wp_version;
    return version_compare( $wp_version, '4.8', '>=' );
  }
}

/**
 * Allowed HTML for the settings framework output.
 *
 * The framework builds its own form markup, so this list covers the elements and
 * attributes of those form fields (inputs, selects, textareas, labels, links and text).
 *
 * @return array
 */
if ( ! function_exists( 'techbella_allowed_html' ) ) {
  function techbella_allowed_html() {

    $common = array(
      'class'  => true,
      'id'     => true,
      'style'  => true,
      'title'  => true,
      'hidden' => true,
      'role'   => true,
      'data-*' => true,
      'aria-*' => true,
    );

    $tags = array(
      'a'        => array( 'href' => true, 'target' => true, 'rel' => true ),
      'br'       => array(),
      'code'     => array(),
      'div'      => array(),
      'em'       => array(),
      'h1'       => array(),
      'h2'       => array(),
      'h3'       => array(),
      'h4'       => array(),
      'i'        => array(),
      'img'      => array( 'src' => true, 'alt' => true, 'width' => true, 'height' => true ),
      'input'    => array( 'type' => true, 'name' => true, 'value' => true, 'checked' => true, 'disabled' => true, 'readonly' => true, 'placeholder' => true, 'min' => true, 'max' => true, 'step' => true, 'size' => true, 'maxlength' => true, 'autocomplete' => true ),
      'label'    => array( 'for' => true ),
      'li'       => array(),
      'ol'       => array(),
      'optgroup' => array( 'label' => true, 'disabled' => true ),
      'option'   => array( 'value' => true, 'selected' => true, 'disabled' => true ),
      'p'        => array(),
      'select'   => array( 'name' => true, 'multiple' => true, 'disabled' => true, 'placeholder' => true, 'size' => true ),
      'small'    => array(),
      'span'     => array(),
      'strong'   => array(),
      'textarea' => array( 'name' => true, 'rows' => true, 'cols' => true, 'placeholder' => true, 'disabled' => true, 'readonly' => true ),
      'ul'       => array(),
    );

    foreach ( $tags as $tag => $attributes ) {
      $tags[ $tag ] = array_merge( $common, $attributes );
    }

    return $tags;

  }
}
