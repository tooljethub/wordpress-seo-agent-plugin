<?php
/**
 * Plugin Name: SEO AEO GEO Agent
 * Description: Free audit, score and owner-approved fix workflow for SEO, AEO, GEO, AIO and SXO. Backup first, verify after, rollback always.
 * Version: 0.2.0
 * Author: ToolJet Hub
 * Author URI: https://tooljethub.com
 * License: MIT
 * Text Domain: seo-aeo-geo-agent
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SAGA_VERSION', '0.2.0' );
define( 'SAGA_PATH', plugin_dir_path( __FILE__ ) );
define( 'SAGA_URL', plugin_dir_url( __FILE__ ) );
define( 'SAGA_CAPABILITY', 'manage_options' );

require_once SAGA_PATH . 'includes/class-saga-audit.php';
require_once SAGA_PATH . 'includes/class-saga-backup.php';
require_once SAGA_PATH . 'includes/class-saga-fixes.php';
require_once SAGA_PATH . 'includes/class-saga-rest.php';
require_once SAGA_PATH . 'includes/class-saga-admin.php';

add_action( 'plugins_loaded', static function () {
	load_plugin_textdomain( 'seo-aeo-geo-agent', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	SAGA_REST::register();
	SAGA_Admin::register();
} );

register_activation_hook( __FILE__, static function () {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	add_option( 'saga_settings', array( 'weekly_report' => 0 ), '', false );
	add_option( 'saga_last_scan', array(), '', false );
} );

register_deactivation_hook( __FILE__, static function () {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	wp_clear_scheduled_hook( 'saga_weekly_report' );
} );
