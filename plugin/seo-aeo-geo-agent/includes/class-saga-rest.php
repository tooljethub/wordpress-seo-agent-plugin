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
		register_rest_route( $ns, '/fixes', array(
			'methods'             => 'GET',
			'callback'            => array( __CLASS__, 'fixes' ),
			'permission_callback' => array( __CLASS__, 'permission' ),
		) );
		register_rest_route( $ns, '/fix', array(
			'methods'             => 'POST',
			'callback'            => array( __CLASS__, 'fix' ),
			'permission_callback' => array( __CLASS__, 'permission' ),
			'args'                => array(
				'fix_id'  => array( 'required' => true, 'sanitize_callback' => 'sanitize_key' ),
				'value'   => array( 'required' => false, 'sanitize_callback' => 'sanitize_text_field' ),
				'dry_run' => array( 'required' => false, 'sanitize_callback' => 'rest_sanitize_boolean' ),
				'confirm' => array( 'required' => false, 'sanitize_callback' => 'rest_sanitize_boolean' ),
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

	public static function fixes() {
		return rest_ensure_response( SAGA_Fixes::registry() );
	}

	public static function fix( WP_REST_Request $request ) {
		$fix_id = $request->get_param( 'fix_id' );
		$value  = (string) $request->get_param( 'value' );
		if ( $request->get_param( 'dry_run' ) ) {
			$plan = SAGA_Fixes::preview( $fix_id, $value );
			return is_wp_error( $plan ) ? $plan : rest_ensure_response( array( 'dry_run' => true, 'plan' => $plan ) );
		}
		if ( ! $request->get_param( 'confirm' ) ) {
			return new WP_Error( 'saga_confirm_required', 'Owner confirmation required: preview with dry_run first, then send confirm=true.', array( 'status' => 400 ) );
		}
		$result = SAGA_Fixes::apply( $fix_id, $value );
		return is_wp_error( $result ) ? $result : rest_ensure_response( $result );
	}

	public static function rollback( WP_REST_Request $request ) {
		$result = SAGA_Backup::rollback( $request->get_param( 'backup_id' ) );
		return is_wp_error( $result ) ? $result : rest_ensure_response( $result );
	}
}
