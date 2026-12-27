<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Export
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_export' ) ) {
  function techbella_export() {

    if ( ! current_user_can( 'manage_options' ) ) {
      die( esc_html__( 'Error: You do not have permission to do that.', 'variantview-product-image-gallery-for-woocommerce' ) );
    }

    $nonce  = ( ! empty( $_GET[ 'nonce' ] ) ) ? sanitize_text_field( wp_unslash( $_GET[ 'nonce' ] ) ) : '';
    $unique = ( ! empty( $_GET[ 'unique' ] ) ) ? sanitize_text_field( wp_unslash( $_GET[ 'unique' ] ) ) : '';

    if ( ! wp_verify_nonce( $nonce, 'techbella_backup_nonce' ) ) {
      die( esc_html__( 'Error: Invalid nonce verification.', 'variantview-product-image-gallery-for-woocommerce' ) );
    }

    if ( ! isset( Techbella::$args['admin_options'][ $unique ] ) ) {
      die( esc_html__( 'Error: Invalid key.', 'variantview-product-image-gallery-for-woocommerce' ) );
    }

    // Export
    header('Content-Type: application/json');
    header('Content-disposition: attachment; filename=backup-'. gmdate( 'd-m-Y' ) .'.json');
    header('Content-Transfer-Encoding: binary');
    header('Pragma: no-cache');
    header('Expires: 0');

    echo wp_json_encode( get_option( $unique ) );

    die();

  }
  add_action( 'wp_ajax_techbella-export', 'techbella_export' );
}

/**
 *
 * Import Ajax
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_import_ajax' ) ) {
  function techbella_import_ajax() {

    if ( ! current_user_can( 'manage_options' ) ) {
      wp_send_json_error( array( 'error' => esc_html__( 'Error: You do not have permission to do that.', 'variantview-product-image-gallery-for-woocommerce' ) ) );
    }

    $nonce = ( ! empty( $_POST[ 'nonce' ] ) ) ? sanitize_text_field( wp_unslash( $_POST[ 'nonce' ] ) ) : '';

    if ( ! wp_verify_nonce( $nonce, 'techbella_backup_nonce' ) ) {
      wp_send_json_error( array( 'error' => esc_html__( 'Error: Invalid nonce verification.', 'variantview-product-image-gallery-for-woocommerce' ) ) );
    }

    $unique = ( ! empty( $_POST[ 'unique' ] ) ) ? sanitize_key( wp_unslash( $_POST[ 'unique' ] ) ) : '';

    if ( ! isset( Techbella::$args['admin_options'][ $unique ] ) || empty( Techbella_Options::$instances[ $unique ] ) ) {
      wp_send_json_error( array( 'error' => esc_html__( 'Error: Invalid key.', 'variantview-product-image-gallery-for-woocommerce' ) ) );
    }

    // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON string: decoded on the next line, then every value is sanitized with its field sanitizer.
    $raw     = ( ! empty( $_POST[ 'data' ] ) && is_string( $_POST[ 'data' ] ) ) ? trim( wp_unslash( $_POST[ 'data' ] ) ) : '';
    $decoded = ( '' !== $raw ) ? json_decode( $raw, true ) : null;

    if ( empty( $decoded ) || ! is_array( $decoded ) ) {
      wp_send_json_error( array( 'error' => esc_html__( 'Error: The response is not a valid JSON response.', 'variantview-product-image-gallery-for-woocommerce' ) ) );
    }

    // Keep only known settings and sanitize each one with its own field sanitizer.
    $data = Techbella_Options::$instances[ $unique ]->sanitize_options( $decoded );

    if ( empty( $data ) ) {
      wp_send_json_error( array( 'error' => esc_html__( 'Error: The response is not a valid JSON response.', 'variantview-product-image-gallery-for-woocommerce' ) ) );
    }

    // Settings missing from the file keep their current value.
    $data = wp_parse_args( $data, (array) get_option( $unique, array() ) );

    // Success
    update_option( $unique, $data );

    wp_send_json_success();

  }
  add_action( 'wp_ajax_techbella-import', 'techbella_import_ajax' );
}

/**
 *
 * Reset Ajax
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! function_exists( 'techbella_reset_ajax' ) ) {
  function techbella_reset_ajax() {

    if ( ! current_user_can( 'manage_options' ) ) {
      wp_send_json_error( array( 'error' => esc_html__( 'Error: You do not have permission to do that.', 'variantview-product-image-gallery-for-woocommerce' ) ) );
    }

    $nonce  = ( ! empty( $_POST[ 'nonce' ] ) ) ? sanitize_text_field( wp_unslash( $_POST[ 'nonce' ] ) ) : '';
    $unique = ( ! empty( $_POST[ 'unique' ] ) ) ? sanitize_text_field( wp_unslash( $_POST[ 'unique' ] ) ) : '';

    if ( ! wp_verify_nonce( $nonce, 'techbella_backup_nonce' ) ) {
      wp_send_json_error( array( 'error' => esc_html__( 'Error: Invalid nonce verification.', 'variantview-product-image-gallery-for-woocommerce' ) ) );
    }

    if ( ! isset( Techbella::$args['admin_options'][ $unique ] ) ) {
      wp_send_json_error( array( 'error' => esc_html__( 'Error: Invalid key.', 'variantview-product-image-gallery-for-woocommerce' ) ) );
    }

    // Success
    delete_option( $unique );

    wp_send_json_success();

  }
  add_action( 'wp_ajax_techbella-reset', 'techbella_reset_ajax' );
}
