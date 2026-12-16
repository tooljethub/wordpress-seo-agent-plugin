<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Backup / verify / rollback for allowlisted fixes.
 * Rule: no fix runs without a dated backup and owner approval.
 * No API keys are stored by this plugin.
 */
class SAGA_Backup {

	public static function create_backup( $label, $snapshot = array() ) {
		$label = sanitize_key( $label );
		$id    = 'saga_backup_' . gmdate( 'Ymd_His' ) . '_' . $label;
		$data  = array(
			'created_at' => current_time( 'mysql' ),
			'label'      => $label,
			'settings'   => get_option( 'saga_settings', array() ),
			'last_scan'  => get_option( 'saga_last_scan', array() ),
			'snapshot'   => is_array( $snapshot ) ? $snapshot : array(),
			'note'       => 'Before-values snapshot for one allowlisted fix. Full file/DB backup via host still recommended.',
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
		$restored = array();
		$snapshot = isset( $data['snapshot'] ) && is_array( $data['snapshot'] ) ? $data['snapshot'] : array();
		$before   = isset( $snapshot['before'] ) && is_array( $snapshot['before'] ) ? $snapshot['before'] : array();
		// Restore only the allowlisted option keys a fix may have touched.
		foreach ( array( 'blog_public', 'permalink_structure', 'blogdescription', 'wp_page_for_privacy_policy' ) as $key ) {
			if ( array_key_exists( $key, $before ) ) {
				update_option( $key, $before[ $key ] );
				$restored[] = $key;
			}
		}
		if ( in_array( 'permalink_structure', $restored, true ) ) {
			flush_rewrite_rules( false );
		}
		$trashed = array();
		$created = isset( $snapshot['created_pages'] ) && is_array( $snapshot['created_pages'] ) ? $snapshot['created_pages'] : array();
		foreach ( $created as $page_id ) {
			$page_id = (int) $page_id;
			// Only trash drafts this plugin created and nobody published.
			if ( $page_id && 'draft' === get_post_status( $page_id ) && get_post_meta( $page_id, '_saga_created_draft', true ) ) {
				wp_trash_post( $page_id );
				$trashed[] = $page_id;
			}
		}
		return array( 'rolled_back' => $backup_id, 'restored_options' => $restored, 'trashed_drafts' => $trashed );
	}

	public static function record_created_pages( $backup_id, $page_ids ) {
		$backup_id = sanitize_key( $backup_id );
		$data      = get_option( $backup_id, null );
		if ( is_array( $data ) ) {
			$data['snapshot']['created_pages'] = array_map( 'intval', (array) $page_ids );
			update_option( $backup_id, $data, false );
		}
	}

	/** Back-compat shim: real fixes live in SAGA_Fixes (allowlist). */
	public static function fix_issue( $fix_id, $value = '' ) {
		return SAGA_Fixes::apply( sanitize_key( $fix_id ), $value );
	}
}
