<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: backup
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'Techbella_Field_backup' ) ) {
  class Techbella_Field_backup extends Techbella_Fields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $unique = $this->unique;
      $nonce  = wp_create_nonce( 'techbella_backup_nonce' );
      $export = add_query_arg( array( 'action' => 'techbella-export', 'unique' => $unique, 'nonce' => $nonce ), admin_url( 'admin-ajax.php' ) );

      echo wp_kses( $this->field_before(), techbella_allowed_html() );

      echo '<textarea name="techbella_import_data" class="techbella-import-data"></textarea>';
      echo '<button type="submit" class="button button-primary techbella-confirm techbella-import" data-unique="'. esc_attr( $unique ) .'" data-nonce="'. esc_attr( $nonce ) .'">'. esc_html__( 'Import', 'variantview-product-image-gallery-for-woocommerce' ) .'</button>';
      echo '<hr />';
      echo '<textarea readonly="readonly" class="techbella-export-data">'. esc_textarea( wp_json_encode( get_option( $unique ) ) ) .'</textarea>';
      echo '<a href="'. esc_url( $export ) .'" class="button button-primary techbella-export" target="_blank">'. esc_html__( 'Export & Download', 'variantview-product-image-gallery-for-woocommerce' ) .'</a>';
      echo '<hr />';
      echo '<button type="submit" name="techbella_transient[reset]" value="reset" class="button techbella-warning-primary techbella-confirm techbella-reset" data-unique="'. esc_attr( $unique ) .'" data-nonce="'. esc_attr( $nonce ) .'">'. esc_html__( 'Reset', 'variantview-product-image-gallery-for-woocommerce' ) .'</button>';

      echo wp_kses( $this->field_after(), techbella_allowed_html() );

    }

  }
}
