<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Options Class
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'Techbella_Options' ) ) {
  class Techbella_Options extends Techbella_Abstract {

    // constans
    public $unique       = '';
    public $notice       = '';
    public $abstract     = 'options';
    public $sections     = array();
    public $options      = array();
    public $errors       = array();
    public $pre_tabs     = array();
    public $pre_fields   = array();
    public $pre_sections = array();
    public $args         = array(

      // framework title
      'framework_title'         => 'Techbella Framework <small>by Techbella</small>',
      'framework_class'         => '',

      // menu settings
      'menu_title'              => '',
      'menu_slug'               => '',
      'menu_type'               => 'menu',
      'menu_capability'         => 'manage_options',
      'menu_icon'               => null,
      'menu_position'           => null,
      'menu_hidden'             => false,
      'menu_parent'             => '',
      'sub_menu_title'          => '',

      // menu extras
      'show_bar_menu'           => true,
      'show_sub_menu'           => true,
      'show_in_network'         => true,
      'show_in_customizer'      => false,

      'show_search'             => true,
      'show_reset_all'          => true,
      'show_reset_section'      => true,
      'show_footer'             => true,
      'show_all_options'        => true,
      'show_form_warning'       => true,
      'sticky_header'           => true,
      'save_defaults'           => true,
      'ajax_save'               => true,
      'form_action'             => '',

      // admin bar menu settings
      'admin_bar_menu_icon'     => '',
      'admin_bar_menu_priority' => 50,

      // footer
      'footer_text'             => 'Thank you for creating with Techbella Framework',
      'footer_after'            => '',
      'footer_credit'           => '',

      // database model
      'database'                => '', // options, transient, theme_mod, network
      'transient_time'          => 0,

      // contextual help
      'contextual_help'         => array(),
      'contextual_help_sidebar' => '',

      // others
      'output_css'              => true,

      // theme
      'nav'                     => 'normal',
      'theme'                   => 'dark',
      'class'                   => '',

      // external default values
      'defaults'                => array(),

    );

    // Tab address of a section. It stays the same when the title is translated.
    public function section_slug( $section ) {
      return sanitize_title( ! empty( $section['slug'] ) ? $section['slug'] : $section['title'] );
    }

    // run framework construct
    public function __construct( $key, $params = array() ) {

      $this->unique   = $key;
      $this->args     = apply_filters( "techbella_{$this->unique}_args", wp_parse_args( $params['args'], $this->args ), $this );
      $this->sections = apply_filters( "techbella_{$this->unique}_sections", $params['sections'], $this );

      // run only is admin panel options, avoid performance loss
      $this->pre_tabs     = $this->pre_tabs( $this->sections );
      $this->pre_fields   = $this->pre_fields( $this->sections );
      $this->pre_sections = $this->pre_sections( $this->sections );

      $this->get_options();
      $this->set_options();
      $this->save_defaults();

      add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
      add_action( 'admin_bar_menu', array( $this, 'add_admin_bar_menu' ), $this->args['admin_bar_menu_priority'] );
      add_action( 'wp_ajax_techbella_'. $this->unique .'_ajax_save', array( $this, 'ajax_save' ) );

      if ( $this->args['database'] === 'network' && ! empty( $this->args['show_in_network'] ) ) {
        add_action( 'network_admin_menu', array( $this, 'add_admin_menu' ) );
      }

      // collect the output css
      parent::__construct();

    }

    // instance
    public static function instance( $key, $params = array() ) {
      self::$instances[ $key ] = new self( $key, $params );
      return self::$instances[ $key ];
    }

    // Created settings pages, by option name.
    public static $instances = array();

    // add admin bar menu
    public function add_admin_bar_menu( $wp_admin_bar ) {

      if ( ! current_user_can( $this->args['menu_capability'] ) ) {
        return;
      }

      if ( is_network_admin() && ( $this->args['database'] !== 'network' || $this->args['show_in_network'] !== true ) ) {
        return;
      }

      if ( ! empty( $this->args['show_bar_menu'] ) && empty( $this->args['menu_hidden'] ) ) {

        global $submenu;

        $menu_slug = $this->args['menu_slug'];
        $menu_icon = ( ! empty( $this->args['admin_bar_menu_icon'] ) ) ? '<span class="techbella-ab-icon ab-icon '. esc_attr( $this->args['admin_bar_menu_icon'] ) .'"></span>' : '';

        $wp_admin_bar->add_node( array(
          'id'    => $menu_slug,
          'title' => $menu_icon . esc_attr( $this->args['menu_title'] ),
          'href'  => esc_url( ( is_network_admin() ) ? network_admin_url( 'admin.php?page='. $menu_slug ) : admin_url( 'admin.php?page='. $menu_slug ) ),
        ) );

        if ( ! empty( $submenu[$menu_slug] ) ) {
          foreach ( $submenu[$menu_slug] as $menu_key => $menu_value ) {
            $wp_admin_bar->add_node( array(
              'parent' => $menu_slug,
              'id'     => $menu_slug .'-'. $menu_key,
              'title'  => $menu_value[0],
              'href'   => esc_url( ( is_network_admin() ) ? network_admin_url( 'admin.php?page='. $menu_value[2] ) : admin_url( 'admin.php?page='. $menu_value[2] ) ),
            ) );
          }
        }

      }

    }

    public function ajax_save() {

      $result = $this->set_options( true );

      if ( ! $result ) {
        wp_send_json_error( array( 'error' => esc_html__( 'Error while saving the changes.', 'variantview-product-image-gallery-for-woocommerce' ) ) );
      } else {
        wp_send_json_success( array( 'notice' => $this->notice, 'errors' => $this->errors ) );
      }

    }

    // get default value
    public function get_default( $field ) {

      $default = ( isset( $field['default'] ) ) ? $field['default'] : '';
      $default = ( isset( $this->args['defaults'][$field['id']] ) ) ? $this->args['defaults'][$field['id']] : $default;

      return $default;

    }

    // save defaults and set new fields value to main options
    public function save_defaults() {

      $tmp_options = $this->options;

      foreach ( $this->pre_fields as $field ) {
        if ( ! empty( $field['id'] ) ) {
          $this->options[$field['id']] = ( isset( $this->options[$field['id']] ) ) ? $this->options[$field['id']] : $this->get_default( $field );
        }
      }

      if ( $this->args['save_defaults'] && empty( $tmp_options ) ) {
        $this->save_options( $this->options );
      }

    }

    /**
     * Sanitize one setting with the sanitizer of its field.
     * The value is validated against the field type; raw values are never stored.
     */
    public function sanitize_field_value( $field, $value ) {

      if ( ! empty( $field['sanitize'] ) && is_callable( $field['sanitize'] ) ) {
        return call_user_func( $field['sanitize'], $value );
      }

      $type = ( ! empty( $field['type'] ) ) ? $field['type'] : '';

      switch ( $type ) {

        // An empty color is allowed (no CSS is printed), an invalid one falls back to the default.
        case 'color':
          $color = techbella_sanitize_css_color( $value );
          return ( $color === '' && $value !== '' ) ? $this->get_default( $field ) : $color;

        // Numbers only, kept inside the limits of the field.
        case 'number':
        case 'slider':
          $number = techbella_sanitize_css_number( $value );
          if ( $number === '' ) {
            return $this->get_default( $field );
          }
          if ( isset( $field['min'] ) && is_numeric( $field['min'] ) ) {
            $number = max( $field['min'], $number );
          }
          if ( isset( $field['max'] ) && is_numeric( $field['max'] ) ) {
            $number = min( $field['max'], $number );
          }
          return (string) $number;

        case 'switcher':
          return ( is_scalar( $value ) && wp_validate_boolean( $value ) ) ? '1' : '0';

        // Only the choices offered by the field.
        case 'radio':
        case 'select':
        case 'image_select':
          if ( isset( $field['options'] ) && is_array( $field['options'] ) && empty( $field['multiple'] ) ) {
            $allowed = array_map( 'strval', array_keys( $field['options'] ) );
            return ( is_scalar( $value ) && in_array( (string) $value, $allowed, true ) ) ? (string) $value : $this->get_default( $field );
          }
          break;

      }

      return is_array( $value ) ? map_deep( $value, 'sanitize_text_field' ) : sanitize_text_field( (string) $value );

    }

    /**
     * Sanitize the settings array: keep only known fields and sanitize each one.
     */
    public function sanitize_options( $options ) {

      $clean   = array();
      $options = is_array( $options ) ? $options : array();

      foreach ( $this->pre_fields as $field ) {
        if ( ! empty( $field['id'] ) && isset( $options[ $field['id'] ] ) ) {
          $clean[ $field['id'] ] = $this->sanitize_field_value( $field, $options[ $field['id'] ] );
        }
      }

      return $clean;

    }

    /**
     * Sanitize a decoded request. The settings go through their field sanitizers,
     * every other value (nonce, transient flags) through sanitize_text_field().
     */
    public function sanitize_request( $request ) {

      $clean = array();

      if ( ! is_array( $request ) ) {
        return $clean;
      }

      foreach ( $request as $key => $value ) {
        $key = sanitize_key( $key );
        if ( $key === sanitize_key( $this->unique ) ) {
          $clean[ $this->unique ] = $this->sanitize_options( $value );
        } else {
          $clean[ $key ] = map_deep( $value, 'sanitize_text_field' );
        }
      }

      return $clean;

    }

    // set options
    public function set_options( $ajax = false ) {

      // Nothing was submitted, so there is nothing to save.
      if ( empty( $_POST ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- only checks whether a request was sent; the nonce is verified below.
        return false;
      }

      // Only users who can open the settings page may change the settings.
      if ( ! current_user_can( $this->args['menu_capability'] ) ) {
        return false;
      }

      $noncekey = 'techbella_options_nonce'. $this->unique;

      if ( $ajax ) {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON string: decoded and sanitized by sanitize_request() right below; the nonce inside it is verified further down.
        $raw      = ( isset( $_POST['data'] ) && is_string( $_POST['data'] ) ) ? trim( wp_unslash( $_POST['data'] ) ) : '';
        $decoded  = ( '' !== $raw ) ? json_decode( $raw, true ) : array();
        $response = is_array( $decoded ) ? $this->sanitize_request( $decoded ) : array();
      } else {
        // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized by sanitize_request(); the nonce is verified below.
        $post     = wp_unslash( $_POST );
        $response = $this->sanitize_request( array_diff_key( $post, array( 'techbella_import_data' => '' ) ) );
      }

      // Set variables.
      $data      = array();
      $nonce     = ( ! empty( $response[$noncekey] ) && is_string( $response[$noncekey] ) ) ? sanitize_text_field( $response[$noncekey] ) : '';
      $options   = ( ! empty( $response[$this->unique] ) && is_array( $response[$this->unique] ) ) ? $response[$this->unique] : array();
      $transient = ( ! empty( $response['techbella_transient'] ) && is_array( $response['techbella_transient'] ) ) ? map_deep( $response['techbella_transient'], 'sanitize_text_field' ) : array();

      if ( wp_verify_nonce( $nonce, 'techbella_options_nonce' ) ) {

        $importing  = false;
        $section_id = ( ! empty( $transient['section'] ) ) ? absint( $transient['section'] ) : '';

        if ( ! $ajax && ! empty( $post['techbella_import_data'] ) && is_string( $post['techbella_import_data'] ) ) {

          // The JSON is decoded first and every value is sanitized right after.
          $import_data  = json_decode( trim( $post['techbella_import_data'] ), true );
          $options      = ( is_array( $import_data ) && ! empty( $import_data ) ) ? $this->sanitize_options( $import_data ) : array();
          $importing    = true;
          $this->notice = esc_html__( 'Settings successfully imported.', 'variantview-product-image-gallery-for-woocommerce' );

        }

        if ( ! empty( $transient['reset'] ) ) {

          foreach ( $this->pre_fields as $field ) {
            if ( ! empty( $field['id'] ) ) {
              $data[$field['id']] = $this->get_default( $field );
            }
          }

          $this->notice = esc_html__( 'Default settings restored.', 'variantview-product-image-gallery-for-woocommerce' );

        } else if ( ! empty( $transient['reset_section'] ) && ! empty( $section_id ) ) {

          if ( ! empty( $this->pre_sections[$section_id-1]['fields'] ) ) {

            foreach ( $this->pre_sections[$section_id-1]['fields'] as $field ) {
              if ( ! empty( $field['id'] ) ) {
                $data[$field['id']] = $this->get_default( $field );
              }
            }

          }

          $data = wp_parse_args( $data, $this->options );

          $this->notice = esc_html__( 'Default settings restored.', 'variantview-product-image-gallery-for-woocommerce' );

        } else {

          // sanitize and validate
          foreach ( $this->pre_fields as $field ) {

            if ( ! empty( $field['id'] ) ) {

              $field_id    = $field['id'];

              // Values were unslashed and sanitized per field in sanitize_request().
              $field_value     = isset( $options[$field_id] ) ? $options[$field_id] : '';
              $data[$field_id] = $field_value;

              // Validate "post" request of field.
              if ( isset( $field['validate'] ) && is_callable( $field['validate'] ) ) {

                $has_validated = call_user_func( $field['validate'], $field_value );

                if ( ! empty( $has_validated ) ) {

                  $data[$field_id] = ( isset( $this->options[$field_id] ) ) ? $this->options[$field_id] : '';
                  $this->errors[$field_id] = $has_validated;

                }

              }

            }

          }

        }

        $data = apply_filters( "techbella_{$this->unique}_save", $data, $this );

        do_action( "techbella_{$this->unique}_save_before", $data, $this );

        $this->options = $data;

        $this->save_options( $data );

        do_action( "techbella_{$this->unique}_save_after", $data, $this );

        if ( empty( $this->notice ) ) {
          $this->notice = esc_html__( 'Settings saved.', 'variantview-product-image-gallery-for-woocommerce' );
        }

        return true;

      }

      return false;

    }

    // save options database
    public function save_options( $data ) {

      if ( $this->args['database'] === 'transient' ) {
        set_transient( $this->unique, $data, $this->args['transient_time'] );
      } else if ( $this->args['database'] === 'theme_mod' ) {
        set_theme_mod( $this->unique, $data );
      } else if ( $this->args['database'] === 'network' ) {
        update_site_option( $this->unique, $data );
      } else {
        update_option( $this->unique, $data );
      }

      do_action( "techbella_{$this->unique}_saved", $data, $this );

    }

    // get options from database
    public function get_options() {

      if ( $this->args['database'] === 'transient' ) {
        $this->options = get_transient( $this->unique );
      } else if ( $this->args['database'] === 'theme_mod' ) {
        $this->options = get_theme_mod( $this->unique );
      } else if ( $this->args['database'] === 'network' ) {
        $this->options = get_site_option( $this->unique );
      } else {
        $this->options = get_option( $this->unique );
      }

      if ( empty( $this->options ) ) {
        $this->options = array();
      }

      return $this->options;

    }

    // admin menu
    public function add_admin_menu() {

      $menu_title      = $this->args['menu_title'];
      $menu_slug       = $this->args['menu_slug'];
      $menu_capability = $this->args['menu_capability'];
      $menu_icon       = $this->args['menu_icon'];
      $menu_position   = $this->args['menu_position'];
      $menu_parent     = $this->args['menu_parent'];
      $sub_menu_title  = $this->args['sub_menu_title'];

      if ( $this->args['menu_type'] === 'submenu' ) {

        $menu_page = call_user_func( 'add_submenu_page', $menu_parent, esc_attr( $menu_title ), esc_attr( $menu_title ), $menu_capability, $menu_slug, array( $this, 'add_options_html' ) );

      } else {

        $menu_page = call_user_func( 'add_menu_page', esc_attr( $menu_title ), esc_attr( $menu_title ), $menu_capability, $menu_slug, array( $this, 'add_options_html' ), $menu_icon, $menu_position );

        if ( ! empty( $sub_menu_title ) ) {
          call_user_func( 'add_submenu_page', $menu_slug, esc_attr( $sub_menu_title ), esc_attr( $sub_menu_title ), $menu_capability, $menu_slug, array( $this, 'add_options_html' ) );
        }

        if ( ! empty( $this->args['show_sub_menu'] ) && count( $this->pre_tabs ) > 1 ) {

          // create submenus
          foreach ( $this->pre_tabs as $section ) {
            call_user_func( 'add_submenu_page', $menu_slug, esc_attr( $section['title'] ),  esc_attr( $section['title'] ), $menu_capability, $menu_slug .'#tab='. $this->section_slug( $section ), '__return_null' );
          }

          remove_submenu_page( $menu_slug, $menu_slug );

        }

        if ( ! empty( $this->args['menu_hidden'] ) ) {
          remove_menu_page( $menu_slug );
        }

      }

      add_action( 'load-'. $menu_page, array( $this, 'add_page_on_load' ) );

    }

    public function add_page_on_load() {

      if ( ! empty( $this->args['contextual_help'] ) ) {

        $screen = get_current_screen();

        foreach ( $this->args['contextual_help'] as $tab ) {
          $screen->add_help_tab( $tab );
        }

        if ( ! empty( $this->args['contextual_help_sidebar'] ) ) {
          $screen->set_help_sidebar( $this->args['contextual_help_sidebar'] );
        }

      }

      if ( ! empty( $this->args['footer_credit'] ) ) {
        add_filter( 'admin_footer_text', array( $this, 'add_admin_footer_text' ) );
      }

    }

    public function add_admin_footer_text() {
      echo wp_kses_post( $this->args['footer_credit'] );
    }

    public function error_check( $sections, $err = '' ) {

      if ( ! $this->args['ajax_save'] ) {

        if ( ! empty( $sections['fields'] ) ) {
          foreach ( $sections['fields'] as $field ) {
            if ( ! empty( $field['id'] ) ) {
              if ( array_key_exists( $field['id'], $this->errors ) ) {
                $err = '<span class="techbella-label-error">!</span>';
              }
            }
          }
        }

        if ( ! empty( $sections['subs'] ) ) {
          foreach ( $sections['subs'] as $sub ) {
            $err = $this->error_check( $sub, $err );
          }
        }

        if ( ! empty( $sections['id'] ) && array_key_exists( $sections['id'], $this->errors ) ) {
          $err = $this->errors[$sections['id']];
        }

      }

      return $err;
    }

    // option page html output
    public function add_options_html() {

      $has_nav       = ( count( $this->pre_tabs ) > 1 ) ? true : false;
      $show_all      = ( ! $has_nav ) ? ' techbella-show-all' : '';
      $ajax_class    = ( $this->args['ajax_save'] ) ? ' techbella-save-ajax' : '';
      $sticky_class  = ( $this->args['sticky_header'] ) ? ' techbella-sticky-header' : '';
      $wrapper_class = ( $this->args['framework_class'] ) ? ' '. $this->args['framework_class'] : '';
      $theme         = ( $this->args['theme'] ) ? ' techbella-theme-'. $this->args['theme'] : '';
      $class         = ( $this->args['class'] ) ? ' '. $this->args['class'] : '';
      $nav_type      = ( $this->args['nav'] === 'inline' ) ? 'inline' : 'normal';
      $form_action   = ( $this->args['form_action'] ) ? $this->args['form_action'] : '';

      do_action( 'techbella_options_before' );

      echo '<div class="techbella techbella-options'. esc_attr( $theme . $class . $wrapper_class ) .'" data-slug="'. esc_attr( $this->args['menu_slug'] ) .'" data-unique="'. esc_attr( $this->unique ) .'">';

        echo '<div class="techbella-container">';

        echo '<form method="post" action="'. esc_attr( $form_action ) .'" enctype="multipart/form-data" id="techbella-form" autocomplete="off" novalidate="novalidate">';

        echo '<input type="hidden" class="techbella-section-id" name="techbella_transient[section]" value="1">';

        wp_nonce_field( 'techbella_options_nonce', 'techbella_options_nonce'. $this->unique );

        echo '<div class="techbella-header'. esc_attr( $sticky_class ) .'">';
        echo '<div class="techbella-header-inner">';

          echo '<div class="techbella-header-left">';
          echo wp_kses( '<h1>'. $this->args['framework_title'] .'</h1>', techbella_allowed_html() );
          echo '</div>';

          echo '<div class="techbella-header-right">';

            $notice_class = ( ! empty( $this->notice ) ) ? 'techbella-form-show' : '';
            $notice_text  = ( ! empty( $this->notice ) ) ? $this->notice : '';

            echo wp_kses( '<div class="techbella-form-result techbella-form-success '. esc_attr( $notice_class ) .'">'. $notice_text .'</div>', techbella_allowed_html() );

            echo ( $this->args['show_form_warning'] ) ? '<div class="techbella-form-result techbella-form-warning">'. esc_html__( 'You have unsaved changes, save your changes!', 'variantview-product-image-gallery-for-woocommerce' ) .'</div>' : '';

            echo ( $has_nav && $this->args['show_all_options'] ) ? '<div class="techbella-expand-all" title="'. esc_html__( 'show all settings', 'variantview-product-image-gallery-for-woocommerce' ) .'"><i class="fas fa-outdent"></i></div>' : '';

            echo ( $this->args['show_search'] ) ? '<div class="techbella-search"><input type="text" name="techbella-search" placeholder="'. esc_html__( 'Search...', 'variantview-product-image-gallery-for-woocommerce' ) .'" autocomplete="off" /></div>' : '';

            echo '<div class="techbella-buttons">';
            echo '<input type="submit" name="'. esc_attr( $this->unique ) .'[_nonce][save]" class="button button-primary techbella-top-save techbella-save'. esc_attr( $ajax_class ) .'" value="'. esc_html__( 'Save', 'variantview-product-image-gallery-for-woocommerce' ) .'" data-save="'. esc_html__( 'Saving...', 'variantview-product-image-gallery-for-woocommerce' ) .'">';
            echo ( $this->args['show_reset_section'] ) ? '<input type="submit" name="techbella_transient[reset_section]" class="button button-secondary techbella-reset-section techbella-confirm" value="'. esc_html__( 'Reset Section', 'variantview-product-image-gallery-for-woocommerce' ) .'" data-confirm="'. esc_html__( 'Are you sure to reset this section options?', 'variantview-product-image-gallery-for-woocommerce' ) .'">' : '';
            echo ( $this->args['show_reset_all'] ) ? '<input type="submit" name="techbella_transient[reset]" class="button techbella-warning-primary techbella-reset-all techbella-confirm" value="'. ( ( $this->args['show_reset_section'] ) ? esc_html__( 'Reset All', 'variantview-product-image-gallery-for-woocommerce' ) : esc_html__( 'Reset', 'variantview-product-image-gallery-for-woocommerce' ) ) .'" data-confirm="'. esc_html__( 'Are you sure you want to reset all settings to default values?', 'variantview-product-image-gallery-for-woocommerce' ) .'">' : '';
            echo '</div>';

          echo '</div>';

          echo '<div class="clear"></div>';
          echo '</div>';
        echo '</div>';

        echo '<div class="techbella-wrapper'. esc_attr( $show_all ) .'">';

          if ( $has_nav ) {

            echo '<div class="techbella-nav techbella-nav-'. esc_attr( $nav_type ) .' techbella-nav-options">';

              echo '<ul>';

              foreach ( $this->pre_tabs as $tab ) {

                $tab_id    = $this->section_slug( $tab );
                $tab_error = $this->error_check( $tab );
                $tab_icon  = ( ! empty( $tab['icon'] ) ) ? '<i class="techbella-tab-icon '. esc_attr( $tab['icon'] ) .'"></i>' : '';

                if ( ! empty( $tab['subs'] ) ) {

                  echo '<li class="techbella-tab-item">';

                    echo wp_kses( '<a href="#tab='. esc_attr( $tab_id ) .'" data-tab-id="'. esc_attr( $tab_id ) .'" class="techbella-arrow">'. $tab_icon . $tab['title'] . $tab_error .'</a>', techbella_allowed_html() );

                    echo '<ul>';

                    foreach ( $tab['subs'] as $sub ) {

                      $sub_id    = $tab_id .'/'. $this->section_slug( $sub );
                      $sub_error = $this->error_check( $sub );
                      $sub_icon  = ( ! empty( $sub['icon'] ) ) ? '<i class="techbella-tab-icon '. esc_attr( $sub['icon'] ) .'"></i>' : '';

                      echo wp_kses( '<li><a href="#tab='. esc_attr( $sub_id ) .'" data-tab-id="'. esc_attr( $sub_id ) .'">'. $sub_icon . $sub['title'] . $sub_error .'</a></li>', techbella_allowed_html() );

                    }

                    echo '</ul>';

                  echo '</li>';

                } else {

                  echo wp_kses( '<li class="techbella-tab-item"><a href="#tab='. esc_attr( $tab_id ) .'" data-tab-id="'. esc_attr( $tab_id ) .'">'. $tab_icon . $tab['title'] . $tab_error .'</a></li>', techbella_allowed_html() );

                }

              }

              echo '</ul>';

            echo '</div>';

          }

          echo '<div class="techbella-content">';

            echo '<div class="techbella-sections">';

            foreach ( $this->pre_sections as $section ) {

              $section_onload = ( ! $has_nav ) ? ' techbella-onload' : '';
              $section_class  = ( ! empty( $section['class'] ) ) ? ' '. $section['class'] : '';
              $section_icon   = ( ! empty( $section['icon'] ) ) ? '<i class="techbella-section-icon '. esc_attr( $section['icon'] ) .'"></i>' : '';
              $section_title  = ( ! empty( $section['title'] ) ) ? $section['title'] : '';
              $section_parent = ( ! empty( $section['ptitle'] ) ) ? $this->section_slug( array( 'slug' => isset( $section['pslug'] ) ? $section['pslug'] : '', 'title' => $section['ptitle'] ) ) .'/' : '';
              $section_slug   = ( ! empty( $section['title'] ) ) ? $this->section_slug( $section ) : '';

              echo '<div class="techbella-section hidden'. esc_attr( $section_onload . $section_class ) .'" data-section-id="'. esc_attr( $section_parent . $section_slug ) .'">';
              echo wp_kses( ( $has_nav ) ? '<div class="techbella-section-title"><h3>'. $section_icon . $section_title .'</h3></div>' : '', techbella_allowed_html() );
              echo wp_kses( ( ! empty( $section['description'] ) ) ? '<div class="techbella-field techbella-section-description">'. $section['description'] .'</div>' : '', techbella_allowed_html() );

              if ( ! empty( $section['fields'] ) ) {

                foreach ( $section['fields'] as $field ) {

                  $is_field_error = $this->error_check( $field );

                  if ( ! empty( $is_field_error ) ) {
                    $field['_error'] = $is_field_error;
                  }

                  if ( ! empty( $field['id'] ) ) {
                    $field['default'] = $this->get_default( $field );
                  }

                  $value = ( ! empty( $field['id'] ) && isset( $this->options[$field['id']] ) ) ? $this->options[$field['id']] : '';

                  Techbella::field( $field, $value, $this->unique, 'options' );

                }

              } else {

                echo '<div class="techbella-no-option">'. esc_html__( 'No data available.', 'variantview-product-image-gallery-for-woocommerce' ) .'</div>';

              }

              echo '</div>';

            }

            echo '</div>';

            echo '<div class="clear"></div>';

          echo '</div>';

          echo ( $has_nav && $nav_type === 'normal' ) ? '<div class="techbella-nav-background"></div>' : '';

        echo '</div>';

        if ( ! empty( $this->args['show_footer'] ) ) {

          echo '<div class="techbella-footer">';

          echo '<div class="techbella-buttons">';
          echo '<input type="submit" name="techbella_transient[save]" class="button button-primary techbella-save'. esc_attr( $ajax_class ) .'" value="'. esc_html__( 'Save', 'variantview-product-image-gallery-for-woocommerce' ) .'" data-save="'. esc_html__( 'Saving...', 'variantview-product-image-gallery-for-woocommerce' ) .'">';
          echo ( $this->args['show_reset_section'] ) ? '<input type="submit" name="techbella_transient[reset_section]" class="button button-secondary techbella-reset-section techbella-confirm" value="'. esc_html__( 'Reset Section', 'variantview-product-image-gallery-for-woocommerce' ) .'" data-confirm="'. esc_html__( 'Are you sure to reset this section options?', 'variantview-product-image-gallery-for-woocommerce' ) .'">' : '';
          echo ( $this->args['show_reset_all'] ) ? '<input type="submit" name="techbella_transient[reset]" class="button techbella-warning-primary techbella-reset-all techbella-confirm" value="'. ( ( $this->args['show_reset_section'] ) ? esc_html__( 'Reset All', 'variantview-product-image-gallery-for-woocommerce' ) : esc_html__( 'Reset', 'variantview-product-image-gallery-for-woocommerce' ) ) .'" data-confirm="'. esc_html__( 'Are you sure you want to reset all settings to default values?', 'variantview-product-image-gallery-for-woocommerce' ) .'">' : '';
          echo '</div>';

          echo wp_kses( ( ! empty( $this->args['footer_text'] ) ) ? '<div class="techbella-copyright">'. $this->args['footer_text'] .'</div>' : '', techbella_allowed_html() );

          echo '<div class="clear"></div>';
          echo '</div>';

        }

        echo '</form>';

        echo '</div>';

        echo '<div class="clear"></div>';

        echo wp_kses( ( ! empty( $this->args['footer_after'] ) ) ? $this->args['footer_after'] : '', techbella_allowed_html() );

      echo '</div>';

      do_action( 'techbella_options_after' );

    }
  }
}
