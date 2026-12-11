<?php
/**
 * Analytics Tracking, Googlebot Detection, Cron Audit & REST API
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get current UNIX timestamp aligned to WordPress site timezone.
 *
 * @return int
 */
function devnahian_analytics_now_ts() {
	return (int) wp_date( 'U' );
}

/**
 * Format a Y-m-d date key in WordPress site timezone.
 *
 * @param string $modifier Relative date offset (e.g. 'now', '-1 days', '-7 days').
 * @return string
 */
function devnahian_analytics_date_key( $modifier = 'now' ) {
	$tz = wp_timezone();
	$dt = new DateTimeImmutable( 'now', $tz );
	if ( 'now' !== $modifier && '' !== trim( (string) $modifier ) ) {
		$dt = $dt->modify( (string) $modifier );
	}
	return $dt->format( 'Y-m-d' );
}

/**
 * Register "Analytics" submenu page under Posts.
 */
function devnahian_register_post_analytics_submenu() {
	add_posts_page(
		esc_html__( 'Post Analytics', 'devnahian' ),
		esc_html__( 'Analytics', 'devnahian' ),
		'edit_posts',
		'devnahian-post-analytics',
		'devnahian_render_post_analytics_page'
	);
}
add_action( 'admin_menu', 'devnahian_register_post_analytics_submenu' );

/**
 * Schedule hourly background auto-audit for search/index readiness.
 */
function devnahian_schedule_auto_index_audit() {
	if ( ! wp_next_scheduled( DNTH_AUTO_INDEX_CRON_HOOK ) ) {
		wp_schedule_event( time() + 120, 'hourly', DNTH_AUTO_INDEX_CRON_HOOK );
	}
}
add_action( 'init', 'devnahian_schedule_auto_index_audit' );

/**
 * Automatically detect Googlebot / Google-InspectionTool crawls on published posts
 * without inflating human view counts.
 */
function devnahian_auto_detect_googlebot_crawl() {
	if ( is_admin() || ! is_singular( 'post' ) ) {
		return;
	}

	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	if ( '' === $ua || ! preg_match( '/(Googlebot|Google-InspectionTool|Storebot-Google|AdsBot-Google)/i', $ua ) ) {
		return;
	}

	$post_id = (int) get_queried_object_id();
	if ( $post_id <= 0 || 'publish' !== get_post_status( $post_id ) ) {
		return;
	}

	$today = devnahian_analytics_date_key( 'now' );
	$last  = (string) get_post_meta( $post_id, '_dnth_googlebot_last_crawl', true );

	if ( $last !== $today ) {
		update_post_meta( $post_id, '_dnth_googlebot_last_crawl', $today );
		$crawls = absint( get_post_meta( $post_id, '_dnth_googlebot_crawls', true ) ) + 1;
		update_post_meta( $post_id, '_dnth_googlebot_crawls', $crawls );
		delete_transient( DNTH_ANALYTICS_CACHE_KEY );
	}
}
add_action( 'template_redirect', 'devnahian_auto_detect_googlebot_crawl', 5 );

/**
 * Background batch auto-checker: verifies live HTTP 200 status & X-Robots-Tag headers
 * for posts that haven't been checked recently.
 *
 * @param int $batch_size Number of posts to check per run.
 * @return int Number of checked posts.
 */
function devnahian_run_auto_index_batch_audit( $batch_size = 25 ) {
	$batch_size = max( 1, min( 100, (int) $batch_size ) );
	$today      = devnahian_analytics_date_key( 'now' );

	$posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => $batch_size,
			'orderby'        => 'rand',
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	if ( empty( $posts ) || ! is_array( $posts ) ) {
		return 0;
	}

	$checked = 0;
	foreach ( $posts as $pid ) {
		$pid = absint( $pid );
		if ( $pid <= 0 ) {
			continue;
		}

		$permalink = get_permalink( $pid );
		if ( ! is_string( $permalink ) || '' === $permalink ) {
			continue;
		}

		$res = wp_remote_head(
			$permalink,
			array(
				'timeout'     => 4,
				'redirection' => 2,
				'user-agent'  => 'WordPress-AutoIndexAudit/1.0',
			)
		);

		$http_code = 0;
		$blocked   = 0;

		if ( ! is_wp_error( $res ) ) {
			$http_code = (int) wp_remote_retrieve_response_code( $res );
			$x_robots  = wp_remote_retrieve_header( $res, 'x-robots-tag' );
			if ( is_array( $x_robots ) ) {
				$x_robots = implode( ',', $x_robots );
			}
			if ( is_string( $x_robots ) && false !== stripos( $x_robots, 'noindex' ) ) {
				$blocked = 1;
			}
		}

		update_post_meta( $pid, '_dnth_auto_http_code', $http_code );
		update_post_meta( $pid, '_dnth_auto_header_noindex', $blocked );
		update_post_meta( $pid, '_dnth_auto_last_checked', $today );
		++$checked;
	}

	update_option( 'dnth_auto_index_last_run', wp_date( 'Y-m-d H:i:s' ), false );
	delete_transient( DNTH_ANALYTICS_CACHE_KEY );

	return $checked;
}
add_action( DNTH_AUTO_INDEX_CRON_HOOK, 'devnahian_run_auto_index_batch_audit' );

/**
 * Trigger an immediate background batch check when user clicks "Run Auto-Audit Batch Now".
 */
function devnahian_handle_instant_auto_index_run() {
	if ( ! is_admin() || ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	if ( ! isset( $_GET['page'], $_GET['dnth_run_auto_check'], $_GET['_wpnonce'] ) ) {
		return;
	}
	if ( 'devnahian-post-analytics' !== sanitize_key( wp_unslash( $_GET['page'] ) ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'dnth_run_auto_check' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'devnahian' ) );
	}

	devnahian_run_auto_index_batch_audit( 30 );
	$redirect_url = remove_query_arg( array( 'dnth_run_auto_check', '_wpnonce' ) );
	wp_safe_redirect( $redirect_url );
	exit;
}
add_action( 'admin_init', 'devnahian_handle_instant_auto_index_run' );

/**
 * Get all public non-post post types (Pages + Custom Post Types), excluding attachments and all lesson CPTs.
 *
 * @return array<int,string>
 */
function devnahian_get_tracked_page_and_cpt_types() {
	$types = get_post_types(
		array(
			'public' => true,
		),
		'names'
	);

	if ( ! is_array( $types ) ) {
		return array( 'page' );
	}

	$excluded_exact = array(
		'post',
		'attachment',
		'lesson',
		'lessons',
		'sfwd-lessons',
		'lp_lesson',
		'tutor_lesson',
		'stm-lessons',
		'llms_lesson',
	);

	$filtered = array();
	foreach ( $types as $pt ) {
		$pt_clean = sanitize_key( (string) $pt );
		if ( in_array( $pt_clean, $excluded_exact, true ) ) {
			continue;
		}
		if ( false !== strpos( $pt_clean, 'lesson' ) ) {
			continue;
		}
		$filtered[] = $pt_clean;
	}

	return $filtered;
}

/**
 * Register lightweight REST API endpoint for cache-proof, bot-free view tracking.
 */
function devnahian_register_analytics_rest_route() {
	register_rest_route(
		'dnth/v1',
		'/track-view',
		array(
			'methods'             => 'POST',
			'callback'            => 'devnahian_rest_record_accurate_view',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'devnahian_register_analytics_rest_route' );

/**
 * Enqueue tiny non-blocking JS tracker on singular posts, pages, and tracked CPTs.
 */
function devnahian_enqueue_accurate_view_tracker() {
	if ( is_admin() || is_preview() || current_user_can( 'edit_posts' ) ) {
		return;
	}

	$tracked_types = array_merge( array( 'post' ), devnahian_get_tracked_page_and_cpt_types() );
	if ( ! is_singular( $tracked_types ) ) {
		return;
	}

	$obj_id = (int) get_queried_object_id();
	if ( $obj_id <= 0 || 'publish' !== get_post_status( $obj_id ) ) {
		return;
	}

	$endpoint = esc_url_raw( rest_url( 'dnth/v1/track-view' ) );
	$script   = sprintf(
		'(function(){
			if(navigator.webdriver) return;
			if(document.visibilityState === "prerender") return;
			var pid = %d;
			var ref = document.referrer || "";
			var key = "dnth_v_" + pid;
			var now = Date.now();
			try {
				var last = parseInt(localStorage.getItem(key) || "0", 10);
				if (last && (now - last) < 1800000) return;
				localStorage.setItem(key, String(now));
			} catch(e) {}
			setTimeout(function(){
				fetch(%s, {
					method: "POST",
					headers: { "Content-Type": "application/json" },
					body: JSON.stringify({ post_id: pid, referrer: ref }),
					keepalive: true
				}).catch(function(){});
			}, 1200);
		})();',
		$obj_id,
		wp_json_encode( $endpoint )
	);

	wp_register_script( 'dnth-accurate-tracker', '', array(), '1.2.0', true );
	wp_enqueue_script( 'dnth-accurate-tracker' );
	wp_add_inline_script( 'dnth-accurate-tracker', $script );
}
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_accurate_view_tracker' );

/**
 * Check if a referrer URL belongs to Google Search.
 *
 * @param string $referrer Referrer URL string.
 * @return bool
 */
function devnahian_is_google_search_referrer( $referrer ) {
	$referrer = trim( (string) $referrer );
	if ( '' === $referrer ) {
		return false;
	}
	$host = wp_parse_url( $referrer, PHP_URL_HOST );
	if ( ! is_string( $host ) || '' === $host ) {
		return false;
	}
	$host = strtolower( $host );
	return (bool) preg_match( '/(^|\.)google\.[a-z.]{2,}$/i', $host );
}

/**
 * Process REST API view hit with server-side IP/UA 30-minute deduplication & bot filtering.
 *
 * @param WP_REST_Request $request Incoming REST request.
 * @return WP_REST_Response
 */
function devnahian_rest_record_accurate_view( WP_REST_Request $request ) {
	if ( current_user_can( 'edit_posts' ) ) {
		return new WP_REST_Response( array( 'counted' => false, 'reason' => 'editor' ), 200 );
	}

	$purpose = isset( $_SERVER['HTTP_PURPOSE'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_PURPOSE'] ) ) ) : '';
	$sec_pur = isset( $_SERVER['HTTP_SEC_PURPOSE'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_SEC_PURPOSE'] ) ) ) : '';
	if ( false !== strpos( $purpose, 'prefetch' ) || false !== strpos( $sec_pur, 'prefetch' ) || false !== strpos( $sec_pur, 'preview' ) ) {
		return new WP_REST_Response( array( 'counted' => false, 'reason' => 'prefetch' ), 200 );
	}

	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	if ( '' === trim( $ua ) || preg_match( '/(bot|crawl|spider|slurp|curl|wget|python|http-client|headless|lighthouse|gtmetrix|pingdom|pagespeed)/i', $ua ) ) {
		return new WP_REST_Response( array( 'counted' => false, 'reason' => 'bot' ), 200 );
	}

	$params   = $request->get_json_params();
	$post_id  = isset( $params['post_id'] ) ? absint( $params['post_id'] ) : 0;
	$referrer = isset( $params['referrer'] ) ? esc_url_raw( (string) $params['referrer'] ) : '';

	if ( $post_id <= 0 || 'publish' !== get_post_status( $post_id ) ) {
		return new WP_REST_Response( array( 'counted' => false, 'reason' => 'invalid_post' ), 200 );
	}

	$post_type     = (string) get_post_type( $post_id );
	$allowed_types = array_merge( array( 'post' ), devnahian_get_tracked_page_and_cpt_types() );
	if ( ! in_array( $post_type, $allowed_types, true ) ) {
		return new WP_REST_Response( array( 'counted' => false, 'reason' => 'excluded_type' ), 200 );
	}

	$ip_raw   = isset( $_SERVER['HTTP_CF_CONNECTING_IP'] )
		? sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) )
		: ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$dedup_id = 'dnth_hit_' . md5( $post_id . '|' . $ip_raw . '|' . $ua );

	if ( false !== get_transient( $dedup_id ) ) {
		return new WP_REST_Response( array( 'counted' => false, 'reason' => 'duplicate_session' ), 200 );
	}
	set_transient( $dedup_id, 1, 30 * MINUTE_IN_SECONDS );

	$today_date = devnahian_analytics_date_key( 'now' );

	if ( devnahian_is_google_search_referrer( $referrer ) ) {
		$g_hits = absint( get_post_meta( $post_id, '_dnth_google_search_hits', true ) ) + 1;
		update_post_meta( $post_id, '_dnth_google_search_hits', $g_hits );
		update_post_meta( $post_id, '_dnth_last_google_visit', $today_date );
	}

	if ( 'post' !== $post_type ) {
		$page_views = absint( get_post_meta( $post_id, '_dnth_page_views', true ) ) + 1;
		update_post_meta( $post_id, '_dnth_page_views', $page_views );

		$page_daily = get_option( 'dnth_today_page_views', array() );
		if ( ! is_array( $page_daily ) || ( $page_daily['date'] ?? '' ) !== $today_date ) {
			$page_daily = array(
				'date'     => $today_date,
				'page_ids' => array( $post_id => 1 ),
			);
		} else {
			if ( ! isset( $page_daily['page_ids'] ) || ! is_array( $page_daily['page_ids'] ) ) {
				$page_daily['page_ids'] = array();
			}
			$page_daily['page_ids'][ $post_id ] = absint( $page_daily['page_ids'][ $post_id ] ?? 0 ) + 1;
		}
		update_option( 'dnth_today_page_views', $page_daily, false );

		$page_history = get_option( 'dnth_daily_page_view_log', array() );
		if ( ! is_array( $page_history ) ) {
			$page_history = array();
		}
		if ( ! isset( $page_history[ $today_date ] ) || ! is_array( $page_history[ $today_date ] ) ) {
			$page_history[ $today_date ] = array();
		}
		$page_history[ $today_date ][ $post_id ] = absint( $page_history[ $today_date ][ $post_id ] ?? 0 ) + 1;

		if ( count( $page_history ) > 35 ) {
			$cutoff_key = devnahian_analytics_date_key( '-35 days' );
			foreach ( array_keys( $page_history ) as $log_date ) {
				if ( (string) $log_date < $cutoff_key ) {
					unset( $page_history[ $log_date ] );
				}
			}
		}
		update_option( 'dnth_daily_page_view_log', $page_history, false );

		return new WP_REST_Response( array( 'counted' => true, 'type' => $post_type ), 200 );
	}

	$total_views = absint( get_post_meta( $post_id, '_dnth_post_views', true ) ) + 1;
	update_post_meta( $post_id, '_dnth_post_views', $total_views );

	$daily_data = get_option( 'dnth_today_post_views', array() );
	if ( ! is_array( $daily_data ) || ( $daily_data['date'] ?? '' ) !== $today_date ) {
		$daily_data = array(
			'date'     => $today_date,
			'views'    => 1,
			'post_ids' => array( $post_id => 1 ),
		);
	} else {
		$daily_data['views'] = absint( $daily_data['views'] ?? 0 ) + 1;
		if ( ! isset( $daily_data['post_ids'] ) || ! is_array( $daily_data['post_ids'] ) ) {
			$daily_data['post_ids'] = array();
		}
		$daily_data['post_ids'][ $post_id ] = absint( $daily_data['post_ids'][ $post_id ] ?? 0 ) + 1;
	}
	update_option( 'dnth_today_post_views', $daily_data, false );

	$history = get_option( 'dnth_daily_post_view_log', array() );
	if ( ! is_array( $history ) ) {
		$history = array();
	}

	if ( ! isset( $history[ $today_date ] ) || ! is_array( $history[ $today_date ] ) ) {
		$history[ $today_date ] = array();
	}
	$history[ $today_date ][ $post_id ] = absint( $history[ $today_date ][ $post_id ] ?? 0 ) + 1;

	if ( count( $history ) > 35 ) {
		$cutoff_key = devnahian_analytics_date_key( '-35 days' );
		foreach ( array_keys( $history ) as $log_date ) {
			if ( (string) $log_date < $cutoff_key ) {
				unset( $history[ $log_date ] );
			}
		}
	}

	update_option( 'dnth_daily_post_view_log', $history, false );

	return new WP_REST_Response( array( 'counted' => true, 'type' => 'post' ), 200 );
}

/**
 * Flush analytics cache on reaction update.
 */
function devnahian_flush_post_analytics_cache() {
	delete_transient( DNTH_ANALYTICS_CACHE_KEY );
}
add_action( 'wp_ajax_dnth_rate_post', 'devnahian_flush_post_analytics_cache', 1 );
add_action( 'wp_ajax_nopriv_dnth_rate_post', 'devnahian_flush_post_analytics_cache', 1 );