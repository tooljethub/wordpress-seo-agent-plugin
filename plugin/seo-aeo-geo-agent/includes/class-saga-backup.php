<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Backup / verify / rollback placeholders.
 * Rule: no fix runs without a dated backup and owner approval.
 * No API keys are stored by this plugin.
 */
class SAGA_Backup {

	public static function create_backup( $label ) {
		$label = sanitize_key( $label );
		$id    = 'saga_backup_' . gmdate( 'Ymd_His' ) . '_' . $label;
		$data  = array(
			'created_at' => current_time( 'mysql' ),
			'label'      => $label,
			'settings'   => get_option( 'saga_settings', array() ),
			'last_scan'  => get_option( 'saga_last_scan', array() ),
			'note'       => 'Placeholder snapshot. Full file/DB backup via host before real fixes.',
		);
		update_option( $id, $data, false );
		return array( 'backup_id' => $id, 'created_at' => $data['created_at'] );
	}

	public static function rollback( $backup_id ) {
		$backup_id = sanitize_key( $backup_id );
		if ( 0 !== strpos( $backup_id, 'saga_backup_' ) ) {
			return new WP_Error( 'saga_bad_backup', 'Invalid backup id.', array( 'status' => 400 ) );
		}
		$data = get_option( $backup_id, null );
		if ( ! is_array( $data ) ) {
			return new WP_Error( 'saga_no_backup', 'Backup not found.', array( 'status' => 404 ) );
		}
		if ( isset( $data['settings'] ) ) {
			update_option( 'saga_settings', $data['settings'], false );
		}
		return array( 'rolled_back' => $backup_id );
	}

	public static function fix_issue( $module, $issue ) {
		// Placeholder: real fixes are added one by one, each with
		// backup -> approval -> fix -> live verify -> rollback path.
		return array(
			'module' => sanitize_key( $module ),
			'issue'  => sanitize_text_field( $issue ),
			'status' => 'not_implemented',
			'note'   => 'Backup and owner approval required before any fix.',
		);
	}
}
