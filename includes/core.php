<?php

// Prevent direct file access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// default codes for our plugins
if ( ! class_exists( 'Techbella_Plugin_Core' ) ) {
	class Techbella_Plugin_Core {

		public function __construct() {
			add_action( 'admin_enqueue_scripts', array( $this, 'techbella_admin_scripts' ) );
			add_action( 'admin_menu', array( $this, 'techbella_admin_menu' ) );
			add_action( 'admin_menu', array( $this, 'later' ), 99 );
		}

		public function techbella_admin_scripts( $hook = '' ) {
			if ( false === strpos( (string) $hook, 'techbella' ) && ! in_array( $hook, array( 'post.php', 'post-new.php', 'plugins.php' ), true ) ) {
				return;
			}
			wp_enqueue_style( 'techbella-admin', TECHBELLA_ASSETS . '/css/techbella-admin.css', array(), TECHBELLA_VERSION );
			// Settings page skin (design only).
			if ( false !== strpos( (string) $hook, 'techbella-gallery-settings' ) ) {
				wp_enqueue_style( 'techbella-settings', TECHBELLA_ASSETS . '/css/techbella-settings.css', array( 'techbella-admin' ), TECHBELLA_VERSION . '-' . filemtime( TECHBELLA_ROOT . 'assets/css/techbella-settings.css' ) );
			}
		}
		public function later() {
			/* === Remove TechBella Sub-Links === */
			remove_submenu_page( 'techbella', 'techbella' );
		}

		public function techbella_admin_menu() {
			// TechBella logo mark as a base64 SVG so WordPress recolours it with the admin colour scheme.
			$icon_file = TECHBELLA_ROOT . 'assets/img/techbella-menu-icon.svg';
			$menu_icon = is_readable( $icon_file )
				? 'data:image/svg+xml;base64,' . base64_encode( file_get_contents( $icon_file ) ) // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions, WordPress.WP.AlternativeFunctions
				: 'dashicons-format-gallery';
			add_menu_page( 'VariantView', 'VariantView', 'manage_woocommerce', 'techbella', null, $menu_icon, 60 );
			do_action( 'techbella_sub_menu' );
		}
	}
	new Techbella_Plugin_Core();
}
