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
		$llms   = file_exists( ABSPATH . 'llms.txt' );
		$robots = file_exists( ABSPATH . 'robots.txt' );
		$score  = ( $llms ? 60 : 0 ) + ( $robots ? 40 : 0 );
		return self::result( $score, array(
			array( 'label' => 'llms.txt present in site root', 'pass' => $llms, 'fix' => 'Publish llms.txt listing hubs/tools; verify live.' ),
			array( 'label' => 'robots.txt present (physical file)', 'pass' => $robots, 'fix' => 'WordPress virtual robots.txt may still work; verify live with AI crawlers allowed.' ),
		) );
	}

	/** Sample published posts once; heuristic checks are labelled as such. */
	private static function sample_posts() {
		return get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 20, 'no_found_rows' => true ) );
	}

	private static function check_internal_links() {
		$posts = self::sample_posts();
		if ( ! $posts ) {
			return self::result( 0, array( array( 'label' => 'No published posts to sample', 'pass' => false, 'fix' => 'Publish hub/cluster articles with descriptive internal links.' ) ) );
		}
		$host = wp_parse_url( home_url(), PHP_URL_HOST );
		$with = 0;
		foreach ( $posts as $post ) {
			if ( false !== strpos( $post->post_content, $host ) || false !== strpos( $post->post_content, 'href="/' ) ) {
				$with++;
			}
		}
		$score = (int) round( 100 * $with / count( $posts ) );
		return self::result( $score, array(
			array( 'label' => sprintf( 'Heuristic: %d/%d sampled posts contain an internal link', $with, count( $posts ) ), 'pass' => $score >= 80, 'fix' => 'Add 3-5 descriptive contextual links per article; no orphan pages.' ),
		) );
	}

	private static function check_schema() {
		$icon = (bool) get_option( 'site_icon' );
		$logo = (bool) get_theme_mod( 'custom_logo' );
		$score = ( $icon ? 50 : 0 ) + ( $logo ? 50 : 0 );
		return self::result( $score, array(
			array( 'label' => 'Site icon set (Organization logo signal)', 'pass' => $icon, 'fix' => 'Customizer > Site Identity: set a square site icon.' ),
			array( 'label' => 'Custom logo set', 'pass' => $logo, 'fix' => 'Set header logo; schema must match visible content.' ),
		) );
	}

	private static function check_social() {
		$icon = (bool) get_option( 'site_icon' );
		$desc = (bool) get_bloginfo( 'description' );
		$score = ( $icon ? 50 : 0 ) + ( $desc ? 50 : 0 );
		return self::result( $score, array(
			array( 'label' => 'Share image source (site icon) set', 'pass' => $icon, 'fix' => 'Set site icon + OG image 1200x630 in your SEO plugin.' ),
			array( 'label' => 'Tagline for social descriptions set', 'pass' => $desc, 'fix' => 'Set a descriptive tagline (safe fix available).' ),
		) );
	}

	private static function check_speed() {
		$cache = (bool) wp_using_ext_object_cache();
		$score = $cache ? 70 : 40;
		return self::result( $score, array(
			array( 'label' => 'Persistent object cache', 'pass' => $cache, 'fix' => 'Enable host page cache first; measure PageSpeed live, never claim a permanent score.' ),
			array( 'label' => 'Live PageSpeed measured externally', 'pass' => false, 'fix' => 'Run PageSpeed Insights on homepage + one tool page; record date.' ),
		) );
	}

	private static function answer_first_score() {
		$posts = self::sample_posts();
		if ( ! $posts ) {
			return array( 0, 0, 0 );
		}
		$good = 0;
		foreach ( $posts as $post ) {
			$text  = trim( wp_strip_all_tags( $post->post_content ) );
			$words = str_word_count( $text );
			// Heuristic only: substantial content with headings reads answer-ready.
			if ( $words >= 300 && false !== stripos( $post->post_content, '<h2' ) ) {
				$good++;
			}
		}
		return array( (int) round( 100 * $good / count( $posts ) ), $good, count( $posts ) );
	}

	private static function check_aeo() {
		list( $score, $good, $total ) = self::answer_first_score();
		return self::result( $score, array(
			array( 'label' => sprintf( 'Heuristic: %d/%d sampled posts are 300+ words with H2 sections', $good, $total ), 'pass' => $score >= 80, 'fix' => 'Open with a direct 40-60 word answer, then evidence, FAQ and internal links.' ),
		) );
	}

	private static function check_geo() {
		list( $score, $good, $total ) = self::answer_first_score();
		return self::result( $score, array(
			array( 'label' => sprintf( 'Heuristic citation-readiness: %d/%d sampled posts structured', $good, $total ), 'pass' => $score >= 80, 'fix' => 'Add quotable stats with primary sources, entity/schema consistency, fresh dates.' ),
		) );
	}

	private static function check_aio() {
		list( $score, $good, $total ) = self::answer_first_score();
		return self::result( $score, array(
			array( 'label' => sprintf( 'Heuristic AI-Overview readiness: %d/%d sampled posts structured', $good, $total ), 'pass' => $score >= 80, 'fix' => 'People-first, non-commodity content; no special AI markup or keyword stuffing.' ),
		) );
	}

	private static function check_sxo() {
		$posts = self::sample_posts();
		$score = $posts ? 60 : 0;
		return self::result( $score, array(
			array( 'label' => 'Published content exists for post-click intent', 'pass' => (bool) $posts, 'fix' => 'Match landing page promise to query; one clear next step, fast mobile layout.' ),
			array( 'label' => 'Conversion measured in analytics', 'pass' => false, 'fix' => 'Connect GA4/Search Console; measure clicks, not just rankings.' ),
		) );
	}
}
