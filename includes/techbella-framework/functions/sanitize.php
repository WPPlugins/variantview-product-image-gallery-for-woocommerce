<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Sanitize
 * Replace letter a to letter b
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_sanitize_replace_a_to_b' ) ) {
  function techbella_sanitize_replace_a_to_b( $value ) {
    return str_replace( 'a', 'b', $value );
  }
}

/**
 *
 * Sanitize title
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_sanitize_title' ) ) {
  function techbella_sanitize_title( $value ) {
    return sanitize_title( $value );
  }
}

/**
 *
 * Sanitize a CSS color value.
 * Accepts only hex, rgb(), rgba(), hsl(), hsla() and a plain color keyword.
 * Anything else returns an empty string, so nothing can escape the declaration.
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_sanitize_css_color' ) ) {
  function techbella_sanitize_css_color( $value ) {

    if ( ! is_scalar( $value ) ) {
      return '';
    }

    $value = trim( (string) $value );

    if ( $value === '' ) {
      return '';
    }

    // Hex: #rgb, #rgba, #rrggbb, #rrggbbaa.
    if ( preg_match( '/^#(?:[0-9a-fA-F]{3,4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/D', $value ) ) {
      return strtolower( $value );
    }

    // Functional notation with numbers, percentages, dots, commas, slashes and spaces only.
    if ( preg_match( '/^(?:rgb|rgba|hsl|hsla)\(\s*[0-9.]+(?:deg|%)?(?:\s*[,\s\/]\s*[0-9.]+%?){2,3}\s*\)$/iD', $value ) ) {
      return strtolower( $value );
    }

    // Color keywords such as transparent, black, red.
    if ( preg_match( '/^[a-zA-Z]{3,24}$/D', $value ) ) {
      return strtolower( $value );
    }

    return '';

  }
}

/**
 *
 * Sanitize a numeric value used in generated CSS.
 * Returns an empty string for anything that is not a plain number.
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_sanitize_css_number' ) ) {
  function techbella_sanitize_css_number( $value ) {

    if ( is_scalar( $value ) && is_numeric( $value ) ) {
      return (string) ( 0 + $value );
    }

    return '';

  }
}

/**
 *
 * Sanitize a CSS unit. Only known units are accepted, "px" is the fallback.
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_sanitize_css_unit' ) ) {
  function techbella_sanitize_css_unit( $value ) {

    $units = array( 'px', 'em', 'rem', '%', 'vw', 'vh', 'pt', 'ch', 'ex', 'cm', 'mm', 'in' );
    $value = is_scalar( $value ) ? strtolower( trim( (string) $value ) ) : '';

    return in_array( $value, $units, true ) ? $value : 'px';

  }
}

/**
 *
 * Sanitize a CSS property name (letters and hyphens only).
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_sanitize_css_property' ) ) {
  function techbella_sanitize_css_property( $value ) {

    $value = is_scalar( $value ) ? strtolower( trim( (string) $value ) ) : '';

    return preg_match( '/^-?[a-z]+(?:-[a-z]+)*$/D', $value ) ? $value : '';

  }
}

/**
 *
 * Sanitize a CSS selector list written by the plugin author.
 * Allows class/id/tag names, combinators, pseudo-classes/elements, attribute-free selectors and commas.
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_sanitize_css_selector' ) ) {
  function techbella_sanitize_css_selector( $value ) {

    if ( is_array( $value ) ) {
      $value = implode( ',', array_map( 'techbella_sanitize_css_selector', $value ) );
    }

    $value = is_scalar( $value ) ? trim( (string) $value ) : '';

    // Drop every character that cannot be part of a simple selector (braces, quotes, semicolons, slashes, angle brackets except ">").
    $value = preg_replace( '/[^a-zA-Z0-9_\-\.\#\s,>\+~:\*\(\)]/', '', $value );

    return trim( (string) $value, " ,\t\n\r" );

  }
}

/**
 *
 * Final check for the generated stylesheet, run right before it is printed.
 * The CSS is rebuilt from scratch: only "selector{property:value}" rules whose value is
 * a valid color or a number with a known unit are kept, everything else is dropped.
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_sanitize_generated_css' ) ) {
  function techbella_sanitize_generated_css( $css ) {

    $clean = '';

    if ( ! is_string( $css ) || ! preg_match_all( '/([^{}]+)\{([^{}:;]+):([^{};]+);?\}/', $css, $rules, PREG_SET_ORDER ) ) {
      return $clean;
    }

    foreach ( $rules as $rule ) {

      $selector  = techbella_sanitize_css_selector( $rule[1] );
      $property  = techbella_sanitize_css_property( $rule[2] );
      $value     = trim( $rule[3] );
      $important = '';

      if ( substr( $value, -10 ) === '!important' ) {
        $important = '!important';
        $value     = trim( substr( $value, 0, -10 ) );
      }

      if ( preg_match( '/^(-?[0-9]*\.?[0-9]+)(px|em|rem|%|vw|vh|pt|ch|ex|cm|mm|in)$/D', $value, $number ) ) {
        $value = techbella_sanitize_css_number( $number[1] ) . $number[2];
      } else {
        $value = techbella_sanitize_css_color( $value );
      }

      if ( $selector !== '' && $property !== '' && $value !== '' ) {
        $clean .= $selector .'{'. $property .':'. $value . $important .';}';
      }

    }

    return $clean;

  }
}
