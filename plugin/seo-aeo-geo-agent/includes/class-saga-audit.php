<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read-only audit modules. Each returns score /100, status, checks.
 * No module writes to the site. Fixes live behind backup + approval.
 */
class SAGA_Audit {

	public static function modules() {
		return array(
			'technical', 'on_page', 'aeo', 'geo', 'aio', 'sxo',
			'schema', 'internal_links', 'content', 'speed',
			'agent_ready', 'legal_trust', 'social',
		);
	}

	public static function run() {
		$results = array();
		$total   = 0;
		foreach ( self::modules() as $module ) {
			$method            = 'check_' . $module;
			$results[ $module ] = method_exists( __CLASS__, $method )
				? self::$method()
				: self::placeholder( $module );
			$total            += (int) $results[ $module ]['score'];
		}
		$overall = (int) round( $total / max( 1, count( $results ) ) );
		$report  = array(
			'overall'    => $overall,
			'modules'    => $results,
			'scanned_at' => current_time( 'mysql' ),
			'version'    => SAGA_VERSION,
		);
		update_option( 'saga_last_scan', $report, false );
		return $report;
	}

	private static function result( $score, $checks ) {
		$score = max( 0, min( 100, (int) $score ) );
		return array(
			'score'  => $score,
			'status' => $score >= 80 ? 'pass' : ( $score >= 50 ? 'warn' : 'fail' ),
			'checks' => $checks,
		);
	}

	private static function placeholder( $module ) {
		return self::result( 50, array( array(
			'label' => sprintf( '%s module placeholder', $module ),
			'pass'  => false,
			'fix'   => 'Connect data source in server brain; no score gaming.',
		) ) );
	}

	private static function check_technical() {
		$checks = array();
		$score  = 0;
		$public = (bool) get_option( 'blog_public', 1 );
		$checks[] = array( 'label' => 'Search engines allowed', 'pass' => $public, 'fix' => 'Settings > Reading: uncheck discourage search engines.' );
		$score   += $public ? 40 : 0;
		$pretty   = (bool) get_option( 'permalink_structure' );
		$checks[] = array( 'label' => 'Pretty permalinks', 'pass' => $pretty, 'fix' => 'Settings > Permalinks: choose Post name.' );
		$score   += $pretty ? 30 : 0;
		$https    = 0 === strpos( home_url(), 'https://' );
		$checks[] = array( 'label' => 'HTTPS home URL', 'pass' => $https, 'fix' => 'Serve site over HTTPS with valid certificate.' );
		$score   += $https ? 30 : 0;
		return self::result( $score, $checks );
	}

	private static function check_on_page() {
		$title = get_bloginfo( 'name' );
		$desc  = get_bloginfo( 'description' );
		$score = ( $title ? 50 : 0 ) + ( $desc ? 50 : 0 );
		return self::result( $score, array(
			array( 'label' => 'Site title set', 'pass' => (bool) $title, 'fix' => 'Set a keyword-clear site title.' ),
			array( 'label' => 'Tagline set', 'pass' => (bool) $desc, 'fix' => 'Set a descriptive tagline, not the default.' ),
		) );
	}

	private static function check_content() {
		$posts = (int) wp_count_posts( 'post' )->publish;
		$pages = (int) wp_count_posts( 'page' )->publish;
		$score = min( 100, $posts * 5 + $pages * 2 );
		return self::result( $score, array(
			array( 'label' => sprintf( '%d published posts, %d pages', $posts, $pages ), 'pass' => $posts >= 10, 'fix' => 'Publish helpful, human-written articles per hub/cluster.' ),
		) );
	}

	private static function check_legal_trust() {
		$found = array();
		foreach ( array( 'privacy-policy', 'terms-and-conditions', 'disclaimer', 'cookie-policy' ) as $slug ) {
			$found[ $slug ] = (bool) get_page_by_path( $slug );
		}
		$score = (int) round( 100 * count( array_filter( $found ) ) / 4 );
		$checks = array();
		foreach ( $found as $slug => $ok ) {
			$checks[] = array( 'label' => $slug, 'pass' => $ok, 'fix' => 'Create and review this legal page.' );
		}
		return self::result( $score, $checks );
	}

	private static function check_agent_ready() {
		// Presence checks only; server brain verifies live endpoints.
		return self::result( 50, array(
			array( 'label' => 'llms.txt / Markdown / WebMCP / MCP card', 'pass' => false, 'fix' => 'Verify live via server brain scan; fix with backup first.' ),
		) );
	}
}
