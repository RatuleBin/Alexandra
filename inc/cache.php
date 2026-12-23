<?php
/**
 * Automatic cache management.
 *
 * 1. Asset fingerprinting — bumps the CSS/JS version string on its own
 *    whenever a theme asset file changes, so visitors always fetch fresh
 *    styles without anyone editing ALEXANDRA_VERSION by hand.
 * 2. Content-change purging — clears page caches held by popular caching
 *    plugins whenever content, comments, menus or the Customizer change.
 * 3. Nightly clean-up — a daily WP-Cron sweep that deletes expired
 *    transients and refreshes page and object caches.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Static files that make up the theme's front-end assets.
 *
 * @return string[]
 */
function ara_cache_asset_files() {
	$dir = get_template_directory();
	return array(
		$dir . '/assets/css/theme.css',
		$dir . '/assets/css/motion.css',
		$dir . '/assets/js/nav.js',
		$dir . '/assets/js/legal.js',
		$dir . '/assets/js/motion.js',
	);
}

/**
 * Automatic cache-busting version for enqueued theme assets.
 *
 * Combines the theme version with a short fingerprint of every asset
 * file's modification time and size. The version changes on its own the
 * moment a CSS or JS file is edited, which makes browsers drop their
 * cached copy and load the new one — no manual version bump required.
 *
 * @return string
 */
function ara_asset_version() {
	static $version = null;

	if ( null === $version ) {
		$parts = array();
		foreach ( ara_cache_asset_files() as $file ) {
			$parts[] = is_readable( $file ) ? filemtime( $file ) . '-' . filesize( $file ) : 'missing';
		}
		$version = ALEXANDRA_VERSION . '.' . substr( md5( implode( '|', $parts ) ), 0, 8 );
	}

	return apply_filters( 'ara_asset_version', $version );
}

/**
 * Clear page caches held by known caching plugins and CDNs.
 *
 * Every call is guarded, so this is safe whether or not a given plugin is
 * active — unknown plugins are simply skipped. Third-party code can hook
 * into `ara_purge_page_caches` to add its own purger. Runs at most once
 * per request.
 *
 * @return void
 */
function ara_purge_page_caches() {
	static $purged = false;

	if ( $purged ) {
		return;
	}
	$purged = true;

	// WP Super Cache.
	if ( function_exists( 'wp_cache_clear_cache' ) ) {
		wp_cache_clear_cache();
	}

	// W3 Total Cache.
	if ( function_exists( 'w3tc_pgcache_flush' ) ) {
		w3tc_pgcache_flush();
	}
	if ( function_exists( 'w3tc_objectcache_flush' ) ) {
		w3tc_objectcache_flush();
	}

	// WP Rocket.
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
	}

	// LiteSpeed Cache (current and legacy API class names).
	if ( has_action( 'litespeed_purge_all' ) ) {
		do_action( 'litespeed_purge_all' );
	} elseif ( is_callable( array( 'LiteSpeed_Cache_API', 'purge_all' ) ) ) {
		LiteSpeed_Cache_API::purge_all();
	} elseif ( is_callable( array( 'LiteSpeed_Cache', 'purge_all' ) ) ) {
		LiteSpeed_Cache::purge_all();
	}

	// Cache Enabler.
	if ( is_callable( array( 'Cache_Enabler', 'clear_complete_cache' ) ) ) {
		Cache_Enabler::clear_complete_cache();
	}

	// WP Fastest Cache.
	if ( function_exists( 'wpfc_clear_all_cache' ) ) {
		wpfc_clear_all_cache();
	}

	// Cloudflare (official plugin).
	if ( function_exists( 'cloudflare_purge_everything' ) ) {
		cloudflare_purge_everything();
	}

	// Breeze.
	if ( function_exists( 'breeze_clear_cache' ) ) {
		breeze_clear_cache();
	}

	do_action( 'ara_purge_page_caches' );
}

/**
 * Whether automatic purging is enabled (filterable).
 *
 * @return bool
 */
function ara_auto_purge_enabled() {
	return (bool) apply_filters( 'ara_auto_purge_enabled', true );
}

/**
 * Purge page caches after a post is saved.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function ara_cache_purge_on_save( $post_id ) {
	if ( ! ara_auto_purge_enabled() ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	ara_purge_page_caches();
}
add_action( 'save_post', 'ara_cache_purge_on_save', 20 );

/**
 * Purge page caches after a post is trashed or deleted.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function ara_cache_purge_on_delete( $post_id ) {
	if ( ara_auto_purge_enabled() ) {
		ara_purge_page_caches();
	}
}
add_action( 'wp_trash_post', 'ara_cache_purge_on_delete', 20 );
add_action( 'deleted_post', 'ara_cache_purge_on_delete', 20 );

/**
 * Purge page caches after a comment is submitted.
 *
 * @param int $comment_id     Comment ID.
 * @param int $comment_approved Comment approval state.
 * @return void
 */
function ara_cache_purge_on_comment( $comment_id, $comment_approved = 0 ) {
	if ( ara_auto_purge_enabled() ) {
		ara_purge_page_caches();
	}
}
add_action( 'comment_post', 'ara_cache_purge_on_comment', 20, 2 );

/**
 * Purge page caches after a navigation menu is updated.
 *
 * @return void
 */
function ara_cache_purge_on_menu() {
	if ( ara_auto_purge_enabled() ) {
		ara_purge_page_caches();
	}
}
add_action( 'wp_update_nav_menu', 'ara_cache_purge_on_menu', 20 );

/**
 * Purge page caches after the Customizer saves.
 *
 * @return void
 */
function ara_cache_purge_on_customize() {
	if ( ara_auto_purge_enabled() ) {
		ara_purge_page_caches();
	}
}
add_action( 'customize_save_after', 'ara_cache_purge_on_customize' );

/**
 * Schedule the nightly cache clean-up (idempotent).
 *
 * @return void
 */
function ara_cache_schedule_nightly() {
	if ( ! wp_next_scheduled( 'ara_daily_cache_clean' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'ara_daily_cache_clean' );
	}
}
add_action( 'init', 'ara_cache_schedule_nightly' );

/**
 * Nightly sweep: expired transients, page caches and the persistent
 * object cache. All three steps are filterable.
 *
 * @return void
 */
function ara_daily_cache_clean() {
	// Expired transients — core sweeps these too; this is a safety net
	// for sites where WP-Cron's own delete step has fallen behind.
	if ( function_exists( 'delete_expired_transients' ) ) {
		delete_expired_transients( true );
	}

	// Page caches.
	if ( apply_filters( 'ara_nightly_purge_page_caches', true ) ) {
		ara_purge_page_caches();
	}

	// Persistent object cache (no-op on sites that don't use one).
	if ( apply_filters( 'ara_nightly_flush_object_cache', true ) && wp_using_ext_object_cache() ) {
		wp_cache_flush();
	}
}
add_action( 'ara_daily_cache_clean', 'ara_daily_cache_clean' );

/**
 * Purge page caches after a plugin, theme or core upgrade completes.
 *
 * @param WP_Upgrader $upgrader   Upgrader instance.
 * @param array       $hook_extra Extra data passed to the hook.
 * @return void
 */
function ara_cache_purge_on_upgrade( $upgrader, $hook_extra = array() ) {
	if ( ! ara_auto_purge_enabled() ) {
		return;
	}
	$type = isset( $hook_extra['type'] ) ? $hook_extra['type'] : '';
	if ( in_array( $type, array( 'plugin', 'theme', 'core' ), true ) ) {
		ara_purge_page_caches();
	}
}
add_action( 'upgrader_process_complete', 'ara_cache_purge_on_upgrade', 10, 2 );

/**
 * Purge page caches when the active theme changes.
 *
 * @return void
 */
function ara_cache_purge_on_switch() {
	if ( ara_auto_purge_enabled() ) {
		ara_purge_page_caches();
	}
}
add_action( 'switch_theme', 'ara_cache_purge_on_switch' );

/**
 * Add a "Clear Cache" item to the WP admin bar (manual trigger).
 *
 * @param WP_Admin_Bar $bar Admin bar instance.
 * @return void
 */
function ara_cache_admin_bar_button( $bar ) {
	if ( ! is_admin_bar_showing() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$cleared = get_transient( 'ara_cache_cleared_' . get_current_user_id() );
	$bar->add_node(
		array(
			'id'     => 'ara-clear-cache',
			'title'  => $cleared ? '✓ Cache Cleared' : 'Clear Cache',
			'href'   => wp_nonce_url( admin_url( 'admin-post.php?action=ara_clear_cache' ), 'ara_clear_cache' ),
			'meta'   => array(
				'title' => $cleared ? 'Page caches were purged' : 'Purge all page caches now',
			),
		)
	);
	if ( $cleared ) {
		delete_transient( 'ara_cache_cleared_' . get_current_user_id() );
	}
}
add_action( 'admin_bar_menu', 'ara_cache_admin_bar_button', 100 );

/**
 * Handle the admin-bar "Clear Cache" click.
 *
 * @return void
 */
function ara_cache_handle_clear() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to clear caches.', 'alexandra' ), '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'ara_clear_cache' );

	ara_purge_page_caches();
	set_transient( 'ara_cache_cleared_' . get_current_user_id(), 1, 5 * MINUTE_IN_SECONDS );

	$redirect = wp_get_referer();
	if ( ! $redirect ) {
		$redirect = is_admin() ? admin_url() : home_url( '/' );
	}
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_ara_clear_cache', 'ara_cache_handle_clear' );

/** Detect direct deployments that bypass WordPress upgrader hooks. */
function ara_check_theme_deployment() {
	if ( ! ara_auto_purge_enabled() || get_transient( 'ara_deploy_checked' ) ) {
		return;
	}
	$dir   = get_template_directory();
	$files = array_merge(
		ara_cache_asset_files(),
		array( $dir . '/style.css' ),
		glob( $dir . '/*.php' ) ?: array(),
		glob( $dir . '/inc/*.php' ) ?: array(),
		glob( $dir . '/template-parts/*.php' ) ?: array()
	);
	$parts = array();
	foreach ( $files as $file ) {
		if ( ! is_readable( $file ) ) {
			return; // Retry after an incomplete upload.
		}
		$parts[ basename( dirname( $file ) ) . '/' . basename( $file ) ] = hash_file( 'sha256', $file );
	}
	$fingerprint = hash( 'sha256', wp_json_encode( $parts ) );
	if ( get_option( 'ara_deploy_fingerprint' ) !== $fingerprint ) {
		ara_purge_page_caches();
		update_option( 'ara_deploy_fingerprint', $fingerprint, false );
	}
	set_transient( 'ara_deploy_checked', 1, 5 * MINUTE_IN_SECONDS );
}
add_action( 'wp_loaded', 'ara_check_theme_deployment', 20 );
