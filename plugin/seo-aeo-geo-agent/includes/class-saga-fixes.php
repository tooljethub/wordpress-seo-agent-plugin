<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Real, safe fixes. Allowlist only — no arbitrary option writes.
 *
 * Every fix follows: preview (dry run) -> dated backup of before-values
 * -> owner confirmation -> apply -> verify by re-reading -> rollback path.
 * Legal pages are created as DRAFTS only; a human reviews and publishes.
 * No API keys are stored or required.
 */
class SAGA_Fixes {

	public static function registry() {
		return array(
			'enable_search_visibility' => array(
				'title'       => 'Allow search engines to index this site',
				'description' => 'Sets blog_public to 1 when search engines are currently discouraged.',
				'needs_value' => false,
			),
			'set_pretty_permalinks' => array(
				'title'       => 'Use pretty permalinks (/%postname%/)',
				'description' => 'Sets the permalink structure only when it is currently plain/empty, then flushes rewrite rules.',
				'needs_value' => false,
			),
			'set_tagline' => array(
				'title'       => 'Set a descriptive site tagline',
				'description' => 'Replaces an empty or default tagline with the owner-supplied value (max 160 chars).',
				'needs_value' => true,
			),
			'create_legal_page_drafts' => array(
				'title'       => 'Create missing legal pages as drafts',
				'description' => 'Creates draft Privacy Policy / Terms / Disclaimer / Cookie Policy pages that do not exist yet. Never publishes.',
				'needs_value' => false,
			),
			'set_privacy_policy_page' => array(
				'title'       => 'Link the Privacy Policy page in Settings',
				'description' => 'Sets wp_page_for_privacy_policy when a published privacy-policy page exists and none is linked.',
				'needs_value' => false,
			),
		);
	}

	public static function is_allowed( $fix_id ) {
		return isset( self::registry()[ $fix_id ] );
	}

	/** Read-only preview. Returns what would change, writes nothing. */
	public static function preview( $fix_id, $value = '' ) {
		if ( ! self::is_allowed( $fix_id ) ) {
			return new WP_Error( 'saga_unknown_fix', 'Unknown fix id.', array( 'status' => 400 ) );
		}
		switch ( $fix_id ) {
			case 'enable_search_visibility':
				$before = (int) get_option( 'blog_public', 1 );
				return self::plan( $fix_id, array( 'blog_public' => $before ), array( 'blog_public' => 1 ), 1 !== $before );
			case 'set_pretty_permalinks':
				$before = (string) get_option( 'permalink_structure', '' );
				return self::plan( $fix_id, array( 'permalink_structure' => $before ), array( 'permalink_structure' => '/%postname%/' ), '' === $before );
			case 'set_tagline':
				$before = (string) get_option( 'blogdescription', '' );
				$after  = self::clean_tagline( $value );
				$needed = ( '' === trim( $before ) || 'Just another WordPress site' === $before ) && '' !== $after;
				return self::plan( $fix_id, array( 'blogdescription' => $before ), array( 'blogdescription' => $after ), $needed );
			case 'create_legal_page_drafts':
				$missing = array();
				foreach ( self::legal_pages() as $slug => $title ) {
					if ( ! get_page_by_path( $slug ) ) {
						$missing[] = $slug;
					}
				}
				return self::plan( $fix_id, array( 'missing_legal_pages' => $missing ), array( 'create_drafts' => $missing ), ! empty( $missing ) );
			case 'set_privacy_policy_page':
				$page   = get_page_by_path( 'privacy-policy' );
				$before = (int) get_option( 'wp_page_for_privacy_policy', 0 );
				$after  = $page ? (int) $page->ID : 0;
				$needed = $page && 'publish' === $page->post_status && 0 === $before;
				return self::plan( $fix_id, array( 'wp_page_for_privacy_policy' => $before ), array( 'wp_page_for_privacy_policy' => $after ), $needed );
		}
		return new WP_Error( 'saga_unknown_fix', 'Unknown fix id.', array( 'status' => 400 ) );
	}

	/**
	 * Apply one allowlisted fix. Caller must have manage_options and
	 * explicit owner confirmation; this method still backs up first.
	 */
	public static function apply( $fix_id, $value = '' ) {
		$plan = self::preview( $fix_id, $value );
		if ( is_wp_error( $plan ) ) {
			return $plan;
		}
		if ( empty( $plan['needed'] ) ) {
			return array( 'fix_id' => $fix_id, 'status' => 'already_ok', 'plan' => $plan );
		}
		$backup = SAGA_Backup::create_backup( $fix_id, array(
			'fix_id'        => $fix_id,
			'before'        => $plan['before'],
			'created_pages' => array(),
		) );

		$created = array();
		switch ( $fix_id ) {
			case 'enable_search_visibility':
				update_option( 'blog_public', 1 );
				break;
			case 'set_pretty_permalinks':
				update_option( 'permalink_structure', '/%postname%/' );
				flush_rewrite_rules( false );
				break;
			case 'set_tagline':
				update_option( 'blogdescription', self::clean_tagline( $value ) );
				break;
			case 'create_legal_page_drafts':
				foreach ( self::legal_pages() as $slug => $title ) {
					if ( get_page_by_path( $slug ) ) {
						continue;
					}
					$page_id = wp_insert_post( array(
						'post_type'    => 'page',
						'post_status'  => 'draft',
						'post_name'    => $slug,
						'post_title'   => $title,
						'post_content' => '<p><strong>Draft created by SEO AEO GEO Agent.</strong> Replace this placeholder with your reviewed ' . esc_html( $title ) . ' text, then publish manually. Do not publish placeholder legal text.</p>',
					), true );
					if ( ! is_wp_error( $page_id ) && $page_id ) {
						update_post_meta( $page_id, '_saga_created_draft', 1 );
						$created[] = (int) $page_id;
					}
				}
				SAGA_Backup::record_created_pages( $backup['backup_id'], $created );
				break;
			case 'set_privacy_policy_page':
				$page = get_page_by_path( 'privacy-policy' );
				if ( $page ) {
					update_option( 'wp_page_for_privacy_policy', (int) $page->ID );
				}
				break;
		}

		$verify = self::preview( $fix_id, $value );
		$ok     = is_array( $verify ) && empty( $verify['needed'] );
		return array(
			'fix_id'        => $fix_id,
			'status'        => $ok ? 'applied_verified' : 'applied_unverified',
			'backup'        => $backup,
			'created_pages' => $created,
			'plan'          => $plan,
			'verify'        => $verify,
		);
	}

	private static function plan( $fix_id, $before, $after, $needed ) {
		return array(
			'fix_id' => $fix_id,
			'title'  => self::registry()[ $fix_id ]['title'],
			'before' => $before,
			'after'  => $after,
			'needed' => (bool) $needed,
		);
	}

	private static function clean_tagline( $value ) {
		$value = sanitize_text_field( (string) $value );
		return mb_substr( $value, 0, 160 );
	}

	private static function legal_pages() {
		return array(
			'privacy-policy'       => 'Privacy Policy',
			'terms-and-conditions' => 'Terms and Conditions',
			'disclaimer'           => 'Disclaimer',
			'cookie-policy'        => 'Cookie Policy',
		);
	}
}
