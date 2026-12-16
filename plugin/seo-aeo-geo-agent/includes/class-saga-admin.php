<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Admin dashboard: Run scan -> report -> Fix (backup first) -> verify -> rollback. */
class SAGA_Admin {

	public static function register() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_post_saga_run_scan', array( __CLASS__, 'handle_scan' ) );
		add_action( 'admin_post_saga_apply_fix', array( __CLASS__, 'handle_fix' ) );
		add_action( 'admin_post_saga_rollback', array( __CLASS__, 'handle_rollback' ) );
	}

	public static function menu() {
		add_menu_page(
			__( 'SEO AEO GEO Agent', 'seo-aeo-geo-agent' ),
			__( 'SEO Agent', 'seo-aeo-geo-agent' ),
			SAGA_CAPABILITY,
			'seo-aeo-geo-agent',
			array( __CLASS__, 'page' ),
			'dashicons-chart-line',
			58
		);
	}

	public static function handle_scan() {
		if ( ! current_user_can( SAGA_CAPABILITY ) ) {
			wp_die( esc_html__( 'Not allowed.', 'seo-aeo-geo-agent' ) );
		}
		check_admin_referer( 'saga_run_scan' );
		SAGA_Audit::run();
		wp_safe_redirect( admin_url( 'admin.php?page=seo-aeo-geo-agent&scanned=1' ) );
		exit;
	}

	public static function handle_fix() {
		if ( ! current_user_can( SAGA_CAPABILITY ) ) {
			wp_die( esc_html__( 'Not allowed.', 'seo-aeo-geo-agent' ) );
		}
		check_admin_referer( 'saga_apply_fix' );
		$fix_id = isset( $_POST['fix_id'] ) ? sanitize_key( wp_unslash( $_POST['fix_id'] ) ) : '';
		$value  = isset( $_POST['value'] ) ? sanitize_text_field( wp_unslash( $_POST['value'] ) ) : '';
		// Submitting this nonce-protected form is the owner confirmation.
		$result = SAGA_Fixes::apply( $fix_id, $value );
		$status = is_wp_error( $result ) ? 'error' : $result['status'];
		$backup = ! is_wp_error( $result ) && isset( $result['backup']['backup_id'] ) ? $result['backup']['backup_id'] : '';
		wp_safe_redirect( admin_url( 'admin.php?page=seo-aeo-geo-agent&fix=' . rawurlencode( $status ) . '&backup=' . rawurlencode( $backup ) ) );
		exit;
	}

	public static function handle_rollback() {
		if ( ! current_user_can( SAGA_CAPABILITY ) ) {
			wp_die( esc_html__( 'Not allowed.', 'seo-aeo-geo-agent' ) );
		}
		check_admin_referer( 'saga_rollback' );
		$backup_id = isset( $_POST['backup_id'] ) ? sanitize_key( wp_unslash( $_POST['backup_id'] ) ) : '';
		$result    = SAGA_Backup::rollback( $backup_id );
		$status    = is_wp_error( $result ) ? 'error' : 'rolled_back';
		wp_safe_redirect( admin_url( 'admin.php?page=seo-aeo-geo-agent&fix=' . rawurlencode( $status ) ) );
		exit;
	}

	public static function page() {
		if ( ! current_user_can( SAGA_CAPABILITY ) ) {
			return;
		}
		$report = get_option( 'saga_last_scan', array() );
		echo '<div class="wrap"><h1>' . esc_html__( 'SEO AEO GEO Agent', 'seo-aeo-geo-agent' ) . '</h1>';
		echo '<p>' . esc_html__( 'Run a scan, read the report, fix one issue at a time. Every fix backs up first and can roll back. No API keys are stored in this plugin.', 'seo-aeo-geo-agent' ) . '</p>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		echo '<input type="hidden" name="action" value="saga_run_scan">';
		wp_nonce_field( 'saga_run_scan' );
		submit_button( __( 'Run scan', 'seo-aeo-geo-agent' ) );
		echo '</form>';
		if ( ! empty( $report['modules'] ) ) {
			echo '<h2>' . esc_html( sprintf( 'Overall score: %d/100', (int) $report['overall'] ) ) . '</h2>';
			echo '<table class="widefat striped"><thead><tr><th>Module</th><th>Score</th><th>Status</th><th>Checks</th></tr></thead><tbody>';
			foreach ( $report['modules'] as $name => $module ) {
				echo '<tr><td>' . esc_html( $name ) . '</td><td>' . esc_html( (int) $module['score'] ) . '</td><td>' . esc_html( $module['status'] ) . '</td><td>';
				foreach ( $module['checks'] as $check ) {
					echo esc_html( ( $check['pass'] ? '✓ ' : '✗ ' ) . $check['label'] ) . '<br>';
				}
				echo '</td></tr>';
			}
			echo '</tbody></table>';
		}
		echo '<h2>' . esc_html__( 'Safe fixes (backup first, verify after, rollback always)', 'seo-aeo-geo-agent' ) . '</h2>';
		foreach ( SAGA_Fixes::registry() as $fix_id => $fix ) {
			$plan = SAGA_Fixes::preview( $fix_id );
			$needed = is_array( $plan ) && ! empty( $plan['needed'] );
			echo '<div class="card" style="max-width:800px"><h3>' . esc_html( $fix['title'] ) . '</h3>';
			echo '<p>' . esc_html( $fix['description'] ) . '</p>';
			echo '<p>' . esc_html( $needed ? 'Status: fix needed.' : 'Status: already OK (or value required).' ) . '</p>';
			echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
			echo '<input type="hidden" name="action" value="saga_apply_fix">';
			echo '<input type="hidden" name="fix_id" value="' . esc_attr( $fix_id ) . '">';
			if ( ! empty( $fix['needs_value'] ) ) {
				echo '<input type="text" name="value" maxlength="160" placeholder="New tagline" required> ';
			}
			wp_nonce_field( 'saga_apply_fix' );
			submit_button( __( 'Apply fix (backs up first)', 'seo-aeo-geo-agent' ), 'secondary', 'submit', false );
			echo '</form></div>';
		}
		echo '<h2>' . esc_html__( 'Rollback', 'seo-aeo-geo-agent' ) . '</h2>';
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
		echo '<input type="hidden" name="action" value="saga_rollback">';
		echo '<input type="text" name="backup_id" placeholder="saga_backup_..." required> ';
		wp_nonce_field( 'saga_rollback' );
		submit_button( __( 'Roll back', 'seo-aeo-geo-agent' ), 'secondary', 'submit', false );
		echo '</form>';
		echo '</div>';
	}
}
