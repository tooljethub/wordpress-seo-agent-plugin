<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Admin dashboard: Run scan -> report -> Fix (backup first) -> verify -> rollback. */
class SAGA_Admin {

	public static function register() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_post_saga_run_scan', array( __CLASS__, 'handle_scan' ) );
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
		echo '</div>';
	}
}
