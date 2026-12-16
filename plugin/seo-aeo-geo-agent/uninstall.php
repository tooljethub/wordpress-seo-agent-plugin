<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'saga_settings' );
delete_option( 'saga_last_scan' );
global $wpdb;
// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- uninstall cleanup, prepared.
$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", 'saga_backup_%' ) );
