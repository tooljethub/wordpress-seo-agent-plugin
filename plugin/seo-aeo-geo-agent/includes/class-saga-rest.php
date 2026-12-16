<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST routes. Every route requires manage_options.
 * Writes also require the X-WP-Nonce header (wp_rest nonce),
 * which WordPress verifies for cookie-authenticated requests.
 */
class SAGA_REST {

	public static function register() {
		add_action( 'rest_api_init', array( __CLASS__, 'routes' ) );
	}

	public static function permission() {
		return current_user_can( SAGA_CAPABILITY );
	}

	public static function routes() {
		$ns = 'seo-aeo-geo-agent/v1';
		register_rest_route( $ns, '/scan', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'scan' ),
			'permission_callback' => array( __CLASS__, 'permission' ),
		) );
		register_rest_route( $ns, '/report', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'report' ),
			'permission_callback' => array( __CLASS__, 'permission' ),
		) );
		register_rest_route( $ns, '/fix', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'fix' ),
			'permission_callback' => array( __CLASS__, 'permission' ),
			'args'                => array(
				'module' => array( 'required' => true, 'sanitize_callback' => 'sanitize_key' ),
				'issue'  => array( 'required' => true, 'sanitize_callback' => 'sanitize_text_field' ),
			),
		) );
		register_rest_route( $ns, '/rollback', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'rollback' ),
			'permission_callback' => array( __CLASS__, 'permission' ),
			'args'                => array(
				'backup_id' => array( 'required' => true, 'sanitize_callback' => 'sanitize_key' ),
			),
		) );
	}

	public static function scan() {
		return rest_ensure_response( SAGA_Audit::run() );
	}

	public static function report() {
		return rest_ensure_response( get_option( 'saga_last_scan', array() ) );
	}

	public static function fix( WP_REST_Request $request ) {
		$backup = SAGA_Backup::create_backup( $request->get_param( 'module' ) );
		$result = SAGA_Backup::fix_issue( $request->get_param( 'module' ), $request->get_param( 'issue' ) );
		$result['backup'] = $backup;
		return rest_ensure_response( $result );
	}

	public static function rollback( WP_REST_Request $request ) {
		$result = SAGA_Backup::rollback( $request->get_param( 'backup_id' ) );
		return is_wp_error( $result ) ? $result : rest_ensure_response( $result );
	}
}
