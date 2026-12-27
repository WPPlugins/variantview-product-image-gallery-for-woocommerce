<?php
/**
 * Removes the plugin's own data. Gallery settings and variation images are kept on purpose.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Clean up the current site.
 */
function techbella_gallery_uninstall_site() {
	global $wpdb;

	delete_option( 'techbella_installed' );
	delete_option( 'techbella_plugin_review' );
	delete_transient( 'techbella-review-later' );

	foreach ( array( 'techbella_product_variation_' ) as $techbella_prefix ) {
		$wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
				$wpdb->esc_like( '_transient_' . $techbella_prefix ) . '%',
				$wpdb->esc_like( '_transient_timeout_' . $techbella_prefix ) . '%'
			)
		);
	}
}

if ( is_multisite() ) {
	$techbella_sites = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $techbella_sites as $techbella_site ) {
		switch_to_blog( $techbella_site );
		techbella_gallery_uninstall_site();
		restore_current_blog();
	}
} else {
	techbella_gallery_uninstall_site();
}
