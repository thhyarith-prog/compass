<?php
/**
 * Uninstall: removes Compass's settings and tables. Per-post SEO fields are kept, so
 * reinstalling Compass (or importing them elsewhere) loses nothing.
 *
 * @package Compass
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

// The shared Prasat Digital dashboard's data (Premium key, last check, plan) goes with the last plugin of the family.
$prasat_others = array_filter(
	array_diff( array( 'bastion-security', 'lifeboat-backup', 'slipstream', 'compass', 'featherweight' ), array( basename( __DIR__ ) ) ),
	function ( $slug ) {
		return is_dir( WP_PLUGIN_DIR . '/' . $slug );
	}
);
if ( ! $prasat_others ) {
	foreach ( is_multisite() ? get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) : array( 0 ) as $prasat_site ) {
		if ( $prasat_site ) {
			switch_to_blog( $prasat_site );
		}
		foreach ( array( 'prasat_premium_key', 'prasat_ai_plan', 'prasat_ai_fixes', 'prasat_site_check', 'prasat_late' ) as $prasat_option ) {
			delete_option( $prasat_option );
		}
		if ( $prasat_site ) {
			restore_current_blog();
		}
	}
}

function compass_uninstall_site() {
	global $wpdb;
	foreach ( array( 'compass_settings', 'compass_version', 'compass_redirect_map', 'compass_indexnow_key', 'compass_indexnow_queue', 'compass_indexnow_last' ) as $compass_option ) {
		delete_option( $compass_option );
	}
	$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}compass_redirects" ); // phpcs:ignore
	$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}compass_404" ); // phpcs:ignore
	wp_clear_scheduled_hook( 'compass_indexnow_ping' );
}

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $compass_site ) {
		switch_to_blog( $compass_site );
		compass_uninstall_site();
		restore_current_blog();
	}
} else {
	compass_uninstall_site();
}
