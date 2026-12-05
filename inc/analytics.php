<?php
/**
 * High-Accuracy Cache-Proof Post & Page/CPT Analytics (v19)
 * Features: REST API Tracking (Bypasses Page Cache), 30-Min Unique Session Deduplication,
 * Bot/Prefetch Filtering, Site-Timezone Midnight Reset (12:00 AM BD Time),
 * Organic Google Referrer Signal Detection,
 * Post Milestones (+N Today) + Today Top 20 Cards with Overall Rank & Movement Sign,
 * Leaderboard with Period Top 20, Category Filter, Post Search Box & 7-Day Trending List,
 * Pages & CPT Views (excluding lessons, sorted by Today Views),
 * 30-Day Daily Views with Total, Post & Page/CPT Day-over-Day Comparison,
 * and API-Free Search & Index Status Tab (Google Search Signal, noindex Check, Thin Content Audit & 1-Click site: Check).
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

define( 'DNTH_ANALYTICS_CACHE_KEY', 'dnth_admin_post_analytics_v19' );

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
 * Handle manual "Mark Indexed / Unmark" toggle in the Search & Index Status tab.
 */
function devnahian_handle_manual_index_toggle() {
	if ( ! is_admin() || ! current_user_can( 'edit_posts' ) ) {
		return;
	}
	if ( ! isset( $_GET['page'], $_GET['dnth_toggle_index'], $_GET['_wpnonce'] ) ) {
		return;
	}
	if ( 'devnahian-post-analytics' !== sanitize_key( wp_unslash( $_GET['page'] ) ) ) {
		return;
	}

	$post_id = absint( wp_unslash( $_GET['dnth_toggle_index'] ) );
	if ( $post_id <= 0 ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'dnth_toggle_index_' . $post_id ) ) {
		wp_die( esc_html__( 'Security check failed.', 'devnahian' ) );
	}

	$current = (int) get_post_meta( $post_id, '_dnth_manual_indexed', true );
	if ( 1 === $current ) {
		delete_post_meta( $post_id, '_dnth_manual_indexed' );
	} else {
		update_post_meta( $post_id, '_dnth_manual_indexed', 1 );
	}

	delete_transient( DNTH_ANALYTICS_CACHE_KEY );

	$redirect_url = remove_query_arg( array( 'dnth_toggle_index', '_wpnonce' ) );
	wp_safe_redirect( $redirect_url );
	exit;
}
add_action( 'admin_init', 'devnahian_handle_manual_index_toggle' );

/**
 * Define supported milestone thresholds (0 = exact 0 views, others = N+).
 *
 * @return array<int,int>
 */
function devnahian_get_analytics_milestones() {
	return array(
		0,
		5,
		10,
		20,
		30,
		40,
		50,
		60,
		70,
		80,
		90,
		100,
		200,
		300,
		400,
		500,
		600,
		700,
		800,
		1000,
	);
}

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
 * Also passes document.referrer so organic Google Search clicks are detected accurately.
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

	wp_register_script( 'dnth-accurate-tracker', '', array(), '1.1.0', true );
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

	// Block browser prefetch / purpose headers.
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

	// Server-side 30-minute unique visitor deduplication per post/page.
	$ip_raw   = isset( $_SERVER['HTTP_CF_CONNECTING_IP'] )
		? sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) )
		: ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
	$dedup_id = 'dnth_hit_' . md5( $post_id . '|' . $ip_raw . '|' . $ua );

	if ( false !== get_transient( $dedup_id ) ) {
		return new WP_REST_Response( array( 'counted' => false, 'reason' => 'duplicate_session' ), 200 );
	}
	set_transient( $dedup_id, 1, 30 * MINUTE_IN_SECONDS );

	// Use WordPress site timezone so daily buckets reset at 12:00 AM local time.
	$today_date = devnahian_analytics_date_key( 'now' );

	// Track organic Google Search referrer hits as an API-free index verification signal.
	if ( devnahian_is_google_search_referrer( $referrer ) ) {
		$g_hits = absint( get_post_meta( $post_id, '_dnth_google_search_hits', true ) ) + 1;
		update_post_meta( $post_id, '_dnth_google_search_hits', $g_hits );
		update_post_meta( $post_id, '_dnth_last_google_visit', $today_date );
	}

	// Record Page or CPT view.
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

	// Record standard Post view.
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

	// Prune logs older than 35 days only when more than 35 date buckets exist.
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
 * Retrieve today's total post views count in site timezone.
 *
 * @return array{date:string,views:int}
 */
function devnahian_get_today_post_views_summary() {
	$today_date = devnahian_analytics_date_key( 'now' );
	$daily_data = get_option( 'dnth_today_post_views', array() );

	if ( ! is_array( $daily_data ) || ( $daily_data['date'] ?? '' ) !== $today_date ) {
		return array(
			'date'  => $today_date,
			'views' => 0,
		);
	}

	return array(
		'date'  => $today_date,
		'views' => absint( $daily_data['views'] ?? 0 ),
	);
}

/**
 * Aggregate per-post views for a date window in site timezone.
 *
 * @param int $days        Number of days in window (1, 7, or 15).
 * @param int $offset_days Days back to shift window end (0 = ending today, 1 = yesterday).
 * @return array<int,int> Map of post_id => view_count.
 */
function devnahian_get_window_post_views( $days, $offset_days = 0 ) {
	$days        = max( 1, (int) $days );
	$offset_days = max( 0, (int) $offset_days );
	$history     = get_option( 'dnth_daily_post_view_log', array() );
	if ( ! is_array( $history ) ) {
		$history = array();
	}

	$today_str = devnahian_analytics_date_key( 'now' );
	$today_opt = get_option( 'dnth_today_post_views', array() );
	if ( is_array( $today_opt ) && ( $today_opt['date'] ?? '' ) === $today_str && ! empty( $today_opt['post_ids'] ) && is_array( $today_opt['post_ids'] ) ) {
		if ( empty( $history[ $today_str ] ) ) {
			$history[ $today_str ] = $today_opt['post_ids'];
		}
	}

	$totals = array();

	for ( $i = 0; $i < $days; $i++ ) {
		$day_offset = $offset_days + $i;
		$date_key   = devnahian_analytics_date_key( '-' . $day_offset . ' days' );
		if ( empty( $history[ $date_key ] ) || ! is_array( $history[ $date_key ] ) ) {
			continue;
		}
		foreach ( $history[ $date_key ] as $pid => $cnt ) {
			$pid = absint( $pid );
			if ( $pid > 0 ) {
				$totals[ $pid ] = absint( $totals[ $pid ] ?? 0 ) + absint( $cnt );
			}
		}
	}

	return $totals;
}

/**
 * Build last 30 days (plus 1 prior reference day for Day 30 comparison) per-day breakdown
 * for Total Views, Post Views, and Page/CPT Views.
 *
 * @return array<int,array<string,mixed>> Rows ordered from most recent day (Today) to 30 days ago.
 */
function devnahian_get_last_30_days_comparison_rows() {
	$post_history = get_option( 'dnth_daily_post_view_log', array() );
	if ( ! is_array( $post_history ) ) {
		$post_history = array();
	}

	$today_str = devnahian_analytics_date_key( 'now' );
	$today_opt = get_option( 'dnth_today_post_views', array() );
	if ( is_array( $today_opt ) && ( $today_opt['date'] ?? '' ) === $today_str ) {
		$opt_views = absint( $today_opt['views'] ?? 0 );
		$log_views = 0;
		if ( ! empty( $post_history[ $today_str ] ) && is_array( $post_history[ $today_str ] ) ) {
			foreach ( $post_history[ $today_str ] as $c ) {
				$log_views += absint( $c );
			}
		}
		if ( $opt_views > $log_views && ! empty( $today_opt['post_ids'] ) && is_array( $today_opt['post_ids'] ) ) {
			$post_history[ $today_str ] = $today_opt['post_ids'];
		}
	}

	$page_history = get_option( 'dnth_daily_page_view_log', array() );
	if ( ! is_array( $page_history ) ) {
		$page_history = array();
	}

	$page_today_opt = get_option( 'dnth_today_page_views', array() );
	if ( is_array( $page_today_opt ) && ( $page_today_opt['date'] ?? '' ) === $today_str && ! empty( $page_today_opt['page_ids'] ) && is_array( $page_today_opt['page_ids'] ) ) {
		if ( empty( $page_history[ $today_str ] ) ) {
			$page_history[ $today_str ] = $page_today_opt['page_ids'];
		}
	}

	$day_totals = array();
	for ( $offset = 0; $offset <= 30; $offset++ ) {
		$date_key = devnahian_analytics_date_key( '-' . $offset . ' days' );

		$p_views = 0;
		if ( ! empty( $post_history[ $date_key ] ) && is_array( $post_history[ $date_key ] ) ) {
			foreach ( $post_history[ $date_key ] as $cnt ) {
				$p_views += absint( $cnt );
			}
		}

		$pg_views = 0;
		if ( ! empty( $page_history[ $date_key ] ) && is_array( $page_history[ $date_key ] ) ) {
			foreach ( $page_history[ $date_key ] as $cnt ) {
				$pg_views += absint( $cnt );
			}
		}

		$day_totals[ $offset ] = array(
			'date_key'   => $date_key,
			'post_views' => $p_views,
			'page_views' => $pg_views,
			'total_view' => $p_views + $pg_views,
		);
	}

	$rows = array();
	for ( $i = 0; $i < 30; $i++ ) {
		$curr = $day_totals[ $i ];
		$prev = $day_totals[ $i + 1 ];

		$total_curr = (int) $curr['total_view'];
		$total_prev = (int) $prev['total_view'];
		$total_diff = $total_curr - $total_prev;

		$post_curr = (int) $curr['post_views'];
		$post_prev = (int) $prev['post_views'];
		$post_diff = $post_curr - $post_prev;

		$page_curr = (int) $curr['page_views'];
		$page_prev = (int) $prev['page_views'];
		$page_diff = $page_curr - $page_prev;

		$pct_change = null;
		if ( $total_prev > 0 ) {
			$pct_change = round( ( $total_diff / $total_prev ) * 100, 1 );
		} elseif ( $total_curr > 0 ) {
			$pct_change = 100.0;
		}

		$rows[] = array(
			'day_num'     => $i + 1,
			'date_key'    => (string) $curr['date_key'],
			'is_today'    => ( 0 === $i ),
			'total_views' => $total_curr,
			'total_diff'  => $total_diff,
			'post_views'  => $post_curr,
			'post_diff'   => $post_diff,
			'page_views'  => $page_curr,
			'page_diff'   => $page_diff,
			'prev_total'  => $total_prev,
			'pct_change'  => $pct_change,
		);
	}

	return $rows;
}

/**
 * Render day-over-day comparison delta badge for a metric.
 *
 * @param int $diff Difference vs previous day.
 * @return string HTML markup.
 */
function devnahian_render_day_diff_badge( $diff ) {
	$diff = (int) $diff;
	if ( $diff > 0 ) {
		return sprintf(
			'<span class="dnth-day-delta is-up">&#9650; +%s</span>',
			esc_html( number_format_i18n( $diff ) )
		);
	}
	if ( $diff < 0 ) {
		return sprintf(
			'<span class="dnth-day-delta is-down">&#9660; %s</span>',
			esc_html( number_format_i18n( $diff ) )
		);
	}
	return '<span class="dnth-day-delta is-flat">&#8212; 0</span>';
}

/**
 * Get per-post view map for a selected Leaderboard period ('all', 'today', 'yesterday', '7days', '15days').
 *
 * @param string $range_key Range key.
 * @return array<int,int>
 */
function devnahian_get_leaderboard_period_map( $range_key ) {
	$range_key = sanitize_key( (string) $range_key );
	if ( 'today' === $range_key ) {
		return devnahian_get_window_post_views( 1, 0 );
	}
	if ( 'yesterday' === $range_key ) {
		return devnahian_get_window_post_views( 1, 1 );
	}
	if ( '7days' === $range_key ) {
		return devnahian_get_window_post_views( 7, 0 );
	}
	if ( '15days' === $range_key ) {
		return devnahian_get_window_post_views( 15, 0 );
	}
	return array();
}

/**
 * Fetch all published WordPress Pages & Custom Post Types (excluding lessons),
 * ordered by Today Views DESC, then Total Views DESC.
 *
 * @return array<int,array<string,mixed>>
 */
function devnahian_get_page_views_rows() {
	global $wpdb;

	$cpt_types = devnahian_get_tracked_page_and_cpt_types();
	if ( empty( $cpt_types ) ) {
		return array();
	}

	$today_date = devnahian_analytics_date_key( 'now' );
	$page_daily = get_option( 'dnth_today_page_views', array() );
	$today_map  = ( is_array( $page_daily ) && ( $page_daily['date'] ?? '' ) === $today_date && ! empty( $page_daily['page_ids'] ) && is_array( $page_daily['page_ids'] ) )
		? $page_daily['page_ids']
		: array();

	$placeholders = implode( ',', array_fill( 0, count( $cpt_types ), '%s' ) );
	$sql          = $wpdb->prepare(
		"SELECT
			p.ID,
			p.post_title,
			p.post_type,
			p.post_modified,
			COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_page_views' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS total_views
		FROM {$wpdb->posts} p
		LEFT JOIN {$wpdb->postmeta} pm
			ON p.ID = pm.post_id
			AND pm.meta_key = '_dnth_page_views'
		WHERE p.post_type IN ({$placeholders})
			AND p.post_status = 'publish'
		GROUP BY p.ID, p.post_title, p.post_type, p.post_modified",
		...$cpt_types
	);

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.NotPrepared
	$rows = $wpdb->get_results( $sql );

	$list = array();
	if ( is_array( $rows ) ) {
		foreach ( $rows as $r ) {
			$pid       = absint( $r->ID );
			$ptype_key = sanitize_key( (string) $r->post_type );
			$pt_obj    = get_post_type_object( $ptype_key );
			$pt_label  = ( $pt_obj && ! empty( $pt_obj->labels->singular_name ) )
				? (string) $pt_obj->labels->singular_name
				: strtoupper( $ptype_key );
			$title     = '' !== trim( (string) $r->post_title ) ? (string) $r->post_title : __( '(No Title)', 'devnahian' );

			$list[] = array(
				'id'          => $pid,
				'title'       => $title,
				'title_sort'  => strtolower( $title ),
				'post_type'   => $ptype_key,
				'type_label'  => $pt_label,
				'views'       => absint( $r->total_views ),
				'today_views' => absint( $today_map[ $pid ] ?? 0 ),
				'updated_raw' => (string) $r->post_modified,
				'edit_url'    => (string) get_edit_post_link( $pid ),
				'view_url'    => (string) get_permalink( $pid ),
			);
		}
	}

	usort(
		$list,
		function ( $a, $b ) {
			$cmp = ( (int) ( $b['today_views'] ?? 0 ) ) <=> ( (int) ( $a['today_views'] ?? 0 ) );
			if ( 0 !== $cmp ) {
				return $cmp;
			}
			$cmp_views = ( (int) ( $b['views'] ?? 0 ) ) <=> ( (int) ( $a['views'] ?? 0 ) );
			if ( 0 !== $cmp_views ) {
				return $cmp_views;
			}
			return strcmp( (string) ( $a['title_sort'] ?? '' ), (string) ( $b['title_sort'] ?? '' ) );
		}
	);

	return $list;
}

/**
 * Fast 1.0 - 10.0 content quality & user-friendliness rating without heavy DOM/post queries.
 *
 * @param string $title       Post title.
 * @param int    $content_len Approximate content length in chars/bytes.
 * @param bool   $has_excerpt Whether excerpt is non-empty.
 * @param int    $reactions   Total emoji reactions.
 * @param bool   $has_thumb   Whether featured image meta exists.
 * @return array{score:float,label:string,tone:string}
 */
function devnahian_evaluate_post_content_quality_fast( $title, $content_len, $has_excerpt, $reactions, $has_thumb ) {
	$title_len = function_exists( 'mb_strlen' )
		? mb_strlen( trim( (string) $title ) )
		: strlen( trim( (string) $title ) );

	$points = 4.0;

	if ( $title_len >= 20 && $title_len <= 85 ) {
		$points += 1.0;
	} elseif ( $title_len > 0 ) {
		$points += 0.5;
	}

	if ( $content_len >= 2800 ) {
		$points += 2.2;
	} elseif ( $content_len >= 1200 ) {
		$points += 1.6;
	} elseif ( $content_len >= 450 ) {
		$points += 1.0;
	} elseif ( $content_len > 0 ) {
		$points += 0.4;
	}

	if ( $has_excerpt ) {
		$points += 0.8;
	}
	if ( $has_thumb ) {
		$points += 0.7;
	}

	if ( $reactions >= 20 ) {
		$points += 1.3;
	} elseif ( $reactions >= 5 ) {
		$points += 0.8;
	} elseif ( $reactions > 0 ) {
		$points += 0.4;
	}

	$score = max( 1.0, min( 10.0, round( $points, 1 ) ) );

	if ( $score >= 8.0 ) {
		$label = __( 'Great & User-Friendly', 'devnahian' );
		$tone  = 'good';
	} elseif ( $score >= 6.0 ) {
		$label = __( 'Good, Clear Structure', 'devnahian' );
		$tone  = 'mid';
	} else {
		$label = __( 'Needs Depth / UX Polish', 'devnahian' );
		$tone  = 'low';
	}

	return array(
		'score' => $score,
		'label' => $label,
		'tone'  => $tone,
	);
}

/**
 * Determine whether a post was last updated 6 or more months ago.
 *
 * @param string $modified_raw      MySQL datetime string (post_modified).
 * @param int    $six_months_ago_ts Cached timestamp threshold (-6 months).
 * @return bool
 */
function devnahian_is_updated_six_months_ago_or_more( $modified_raw, $six_months_ago_ts ) {
	$modified_raw = trim( (string) $modified_raw );
	if ( '' === $modified_raw || '0000-00-00 00:00:00' === $modified_raw ) {
		return true;
	}

	$mod_ts = strtotime( $modified_raw );
	if ( false === $mod_ts ) {
		return true;
	}

	return $mod_ts <= $six_months_ago_ts;
}

/**
 * Fetch post -> category IDs map in a single query for fast filtering at 5,000+ posts.
 *
 * @return array<int,array<int,int>> Map of post_id => array of category term_ids.
 */
function devnahian_get_post_category_map_fast() {
	global $wpdb;

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
	$rel_rows = $wpdb->get_results(
		"SELECT tr.object_id, tt.term_id
		FROM {$wpdb->term_relationships} tr
		INNER JOIN {$wpdb->term_taxonomy} tt
			ON tr.term_taxonomy_id = tt.term_taxonomy_id
		INNER JOIN {$wpdb->posts} p
			ON tr.object_id = p.ID
		WHERE tt.taxonomy = 'category'
			AND p.post_type = 'post'
			AND p.post_status = 'publish'"
	);

	$map = array();
	if ( is_array( $rel_rows ) ) {
		foreach ( $rel_rows as $r ) {
			$pid = absint( $r->object_id );
			$tid = absint( $r->term_id );
			if ( $pid > 0 && $tid > 0 ) {
				if ( ! isset( $map[ $pid ] ) ) {
					$map[ $pid ] = array();
				}
				$map[ $pid ][ $tid ] = $tid;
			}
		}
	}

	return $map;
}

/**
 * Fetch published posts analytics in a single lean SQL query with SEO/Search readiness signals
 * (Google Search referrer hits, manual index flag, noindex meta check, and content length).
 *
 * @return array{total_posts:int,counts:array<int,int>,today_gains:array<int,int>,leaderboard:array<int,array<string,mixed>>,stale_count:int,search_summary:array<string,int>}
 */
function devnahian_get_posts_analytics_bundle() {
	global $wpdb;

	$cached = get_transient( DNTH_ANALYTICS_CACHE_KEY );
	if ( is_array( $cached ) && isset( $cached['counts'], $cached['today_gains'], $cached['leaderboard'], $cached['search_summary'] ) ) {
		return $cached;
	}

	$milestones  = devnahian_get_analytics_milestones();
	$counts      = array();
	$today_gains = array();
	foreach ( $milestones as $ms ) {
		$counts[ $ms ]      = 0;
		$today_gains[ $ms ] = 0;
	}

	$today_views_map = devnahian_get_window_post_views( 1, 0 );
	$last7_views_map = devnahian_get_window_post_views( 7, 0 );
	$prev7_views_map = devnahian_get_window_post_views( 7, 7 );
	$cat_map         = devnahian_get_post_category_map_fast();

	// Single aggregated query including SEO/Search readiness meta keys.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
	$rows = $wpdb->get_results(
		"SELECT
			p.ID,
			p.post_title,
			CHAR_LENGTH(p.post_content) AS content_len,
			(CASE WHEN p.post_excerpt <> '' THEN 1 ELSE 0 END) AS has_excerpt,
			p.post_modified,
			COALESCE( SUM( CASE WHEN pm.meta_key IN ( '_dnth_emoji_love', '_dnth_emoji_fire', '_dnth_emoji_clap', '_dnth_emoji_bulb', '_dnth_emoji_meh' ) THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS reaction_total,
			COALESCE( MAX( CASE WHEN pm.meta_key IN ( '_dnth_post_views', 'post_views_count', 'views' ) THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS view_total,
			MAX( CASE WHEN pm.meta_key = '_thumbnail_id' AND pm.meta_value <> '' AND pm.meta_value <> '0' THEN 1 ELSE 0 END ) AS has_thumb,
			COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_google_search_hits' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS google_hits,
			COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_manual_indexed' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS manual_indexed,
			MAX( CASE WHEN pm.meta_key IN ( '_yoast_wpseo_meta-robots-noindex', '_aioseo_noindex' ) AND pm.meta_value = '1' THEN 1 ELSE 0 END ) AS is_noindex_flag,
			MAX( CASE WHEN pm.meta_key = 'rank_math_robots' AND pm.meta_value LIKE '%noindex%' THEN 1 ELSE 0 END ) AS is_rm_noindex
		FROM {$wpdb->posts} p
		LEFT JOIN {$wpdb->postmeta} pm
			ON p.ID = pm.post_id
			AND pm.meta_key IN (
				'_dnth_emoji_love',
				'_dnth_emoji_fire',
				'_dnth_emoji_clap',
				'_dnth_emoji_bulb',
				'_dnth_emoji_meh',
				'_dnth_post_views',
				'post_views_count',
				'views',
				'_thumbnail_id',
				'_dnth_google_search_hits',
				'_dnth_manual_indexed',
				'_yoast_wpseo_meta-robots-noindex',
				'_aioseo_noindex',
				'rank_math_robots'
			)
		WHERE p.post_type = 'post'
			AND p.post_status = 'publish'
		GROUP BY p.ID, p.post_title, p.post_content, p.post_excerpt, p.post_modified
		ORDER BY view_total DESC, reaction_total DESC, p.ID DESC"
	);

	$prev_snapshot = get_option( 'dnth_leaderboard_prev_views', array() );
	if ( ! is_array( $prev_snapshot ) ) {
		$prev_snapshot = array();
	}

	$six_months_ago_ts = (int) strtotime( '-6 months', devnahian_analytics_now_ts() );
	$next_snapshot     = array();
	$total_posts       = 0;
	$stale_count       = 0;
	$leaderboard       = array();

	$search_summary = array(
		'verified' => 0,
		'ready'    => 0,
		'thin'     => 0,
		'noindex'  => 0,
	);

	$blog_public = ( '0' !== (string) get_option( 'blog_public', '1' ) );

	if ( is_array( $rows ) ) {
		$total_posts = count( $rows );

		foreach ( $rows as $row ) {
			$pid          = absint( $row->ID );
			$reactions    = absint( $row->reaction_total );
			$views        = absint( $row->view_total );
			$score        = $views + $reactions;
			$today_v      = absint( $today_views_map[ $pid ] ?? 0 );
			$views_7d     = absint( $last7_views_map[ $pid ] ?? 0 );
			$prev_7d      = absint( $prev7_views_map[ $pid ] ?? 0 );
			$trend_7d     = $views_7d - $prev_7d;
			$prev_views   = max( 0, $views - $today_v );
			$prev_score   = max( 0, $score - $today_v );
			$content_len  = absint( $row->content_len );
			$has_excerpt  = ! empty( $row->has_excerpt );
			$has_thumb    = ! empty( $row->has_thumb );
			$google_hits  = absint( $row->google_hits );
			$manual_idx   = ! empty( $row->manual_indexed );
			$is_noindex   = ( ! $blog_public || ! empty( $row->is_noindex_flag ) || ! empty( $row->is_rm_noindex ) );
			$is_thin      = ( $content_len < 1500 ); // Roughly < 250-300 words.
			$is_verified  = ( $google_hits > 0 || $manual_idx );

			if ( $is_noindex ) {
				$index_state = 'noindex';
				++$search_summary['noindex'];
			} elseif ( $is_verified ) {
				$index_state = 'verified';
				++$search_summary['verified'];
			} elseif ( $is_thin ) {
				$index_state = 'thin';
				++$search_summary['thin'];
			} else {
				$index_state = 'ready';
				++$search_summary['ready'];
			}

			$next_snapshot[ $pid ] = $views;

			$view_move = 'same';
			$view_diff = 0;
			if ( array_key_exists( $pid, $prev_snapshot ) ) {
				$prev_v    = absint( $prev_snapshot[ $pid ] );
				$view_diff = $views - $prev_v;
				if ( $view_diff > 0 ) {
					$view_move = 'up';
				} elseif ( $view_diff < 0 ) {
					$view_move = 'down';
				}
			}

			foreach ( $milestones as $ms ) {
				if ( 0 === $ms ) {
					if ( 0 === $views ) {
						++$counts[0];
					} elseif ( $today_v > 0 && 0 === $prev_views ) {
						--$today_gains[0];
					}
				} elseif ( $score >= $ms ) {
					++$counts[ $ms ];
					if ( $today_v > 0 && $prev_score < $ms ) {
						++$today_gains[ $ms ];
					}
				}
			}

			$quality = devnahian_evaluate_post_content_quality_fast(
				(string) $row->post_title,
				$content_len,
				$has_excerpt,
				$reactions,
				$has_thumb
			);

			$mod_raw  = (string) $row->post_modified;
			$mod_ts   = strtotime( $mod_raw );
			$is_stale = devnahian_is_updated_six_months_ago_or_more( $mod_raw, $six_months_ago_ts );
			if ( $is_stale ) {
				++$stale_count;
			}

			$title_clean = '' !== trim( (string) $row->post_title ) ? (string) $row->post_title : __( '(No Title)', 'devnahian' );

			$leaderboard[] = array(
				'id'               => $pid,
				'title'            => $title_clean,
				'title_sort'       => strtolower( $title_clean ),
				'categories'       => isset( $cat_map[ $pid ] ) ? array_values( $cat_map[ $pid ] ) : array(),
				'views'            => $views,
				'today_views'      => $today_v,
				'views_7d'         => $views_7d,
				'trend_7d'         => $trend_7d,
				'view_move'        => $view_move,
				'view_diff'        => $view_diff,
				'quality_score'    => $quality['score'],
				'quality_label'    => $quality['label'],
				'quality_tone'     => $quality['tone'],
				'last_updated_raw' => $mod_raw,
				'last_updated_ts'  => false !== $mod_ts ? (int) $mod_ts : 0,
				'is_stale_6m'      => $is_stale,
				'google_hits'      => $google_hits,
				'manual_indexed'   => $manual_idx,
				'is_noindex'       => $is_noindex,
				'is_thin'          => $is_thin,
				'index_state'      => $index_state,
			);
		}
	}

	// Calculate overall rank across all published posts and compare with previous rank snapshot.
	$prev_rank_snapshot = get_option( 'dnth_leaderboard_prev_rank', array() );
	if ( ! is_array( $prev_rank_snapshot ) ) {
		$prev_rank_snapshot = array();
	}

	$next_rank_snapshot = array();
	foreach ( $leaderboard as $pos_idx => &$lb_entry ) {
		$curr_rank                        = $pos_idx + 1;
		$entry_pid                        = (int) $lb_entry['id'];
		$next_rank_snapshot[ $entry_pid ] = $curr_rank;

		$lb_entry['overall_rank'] = $curr_rank;
		$lb_entry['rank_move']    = 'same';
		$lb_entry['rank_delta']   = 0;

		if ( array_key_exists( $entry_pid, $prev_rank_snapshot ) ) {
			$old_rank = absint( $prev_rank_snapshot[ $entry_pid ] );
			if ( $old_rank > 0 ) {
				$delta                  = $old_rank - $curr_rank;
				$lb_entry['rank_delta'] = $delta;
				if ( $delta > 0 ) {
					$lb_entry['rank_move'] = 'up';
				} elseif ( $delta < 0 ) {
					$lb_entry['rank_move'] = 'down';
				}
			}
		} else {
			$lb_entry['rank_move'] = 'new';
		}
	}
	unset( $lb_entry );

	update_option( 'dnth_leaderboard_prev_rank', $next_rank_snapshot, false );
	update_option( 'dnth_leaderboard_prev_views', $next_snapshot, false );

	$bundle = array(
		'total_posts'    => $total_posts,
		'counts'         => $counts,
		'today_gains'    => $today_gains,
		'leaderboard'    => $leaderboard,
		'stale_count'    => $stale_count,
		'search_summary' => $search_summary,
	);

	set_transient( DNTH_ANALYTICS_CACHE_KEY, $bundle, 5 * MINUTE_IN_SECONDS );
	return $bundle;
}

/**
 * Flush analytics cache on reaction update.
 */
function devnahian_flush_post_analytics_cache() {
	delete_transient( DNTH_ANALYTICS_CACHE_KEY );
}
add_action( 'wp_ajax_dnth_rate_post', 'devnahian_flush_post_analytics_cache', 1 );
add_action( 'wp_ajax_nopriv_dnth_rate_post', 'devnahian_flush_post_analytics_cache', 1 );

/**
 * Render Today Top 20 Posts as clean cards below Post Milestones,
 * showing overall post rank and rank movement sign.
 *
 * @param array<int,array<string,mixed>> $rows        Full leaderboard rows.
 * @param int                            $total_posts Total published posts count.
 * @return string HTML markup.
 */
function devnahian_render_today_top20_cards( $rows, $total_posts = 0 ) {
	$today_map = devnahian_get_window_post_views( 1, 0 );
	$top_items = array();
	$total_cnt = $total_posts > 0 ? (int) $total_posts : ( is_array( $rows ) ? count( $rows ) : 0 );

	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			$pid     = (int) ( $row['id'] ?? 0 );
			$t_views = isset( $today_map[ $pid ] ) ? absint( $today_map[ $pid ] ) : absint( $row['today_views'] ?? 0 );
			if ( $t_views > 0 ) {
				$copy                = $row;
				$copy['today_views'] = $t_views;
				$top_items[]         = $copy;
			}
		}
	}

	usort(
		$top_items,
		function ( $a, $b ) {
			$cmp = ( (int) ( $b['today_views'] ?? 0 ) ) <=> ( (int) ( $a['today_views'] ?? 0 ) );
			if ( 0 !== $cmp ) {
				return $cmp;
			}
			return ( (int) ( $b['views'] ?? 0 ) ) <=> ( (int) ( $a['views'] ?? 0 ) );
		}
	);

	$top_items = array_slice( $top_items, 0, 20 );

	ob_start();
	?>
	<div class="dnth-today20-section">
		<div class="dnth-today20-header">
			<div>
				<h3><?php esc_html_e( 'Today Top 20 Posts', 'devnahian' ); ?></h3>
				<p><?php esc_html_e( 'Top 20 posts today with overall post ranking and rank movement indicator.', 'devnahian' ); ?></p>
			</div>
			<span class="dnth-today20-pill">
				<?php
				printf(
					/* translators: %s: Number of posts shown (up to 20). */
					esc_html__( 'Top %s Today', 'devnahian' ),
					esc_html( number_format_i18n( count( $top_items ) ) )
				);
				?>
			</span>
		</div>

		<?php if ( empty( $top_items ) ) : ?>
			<div class="dnth-today20-empty">
				<?php esc_html_e( 'No post views recorded yet for today.', 'devnahian' ); ?>
			</div>
		<?php else : ?>
			<div class="dnth-today20-grid">
				<?php foreach ( $top_items as $idx => $post_item ) : ?>
					<?php
					$pid          = (int) $post_item['id'];
					$today_rank   = $idx + 1;
					$overall_rank = (int) ( $post_item['overall_rank'] ?? 0 );
					$rank_move    = (string) ( $post_item['rank_move'] ?? 'same' );
					$rank_delta   = (int) ( $post_item['rank_delta'] ?? 0 );
					$t_views      = (int) ( $post_item['today_views'] ?? 0 );
					$all_views    = (int) ( $post_item['views'] ?? 0 );
					$q_score      = (float) ( $post_item['quality_score'] ?? 0 );
					$q_tone       = (string) ( $post_item['quality_tone'] ?? 'mid' );
					$edit_url     = (string) get_edit_post_link( $pid );
					$view_url     = (string) get_permalink( $pid );
					$target_url   = '' !== $edit_url ? $edit_url : $view_url;
					$rank_cls     = $today_rank <= 3 ? 'is-podium' : '';
					$tone_cls     = 'good' === $q_tone ? 'is-good' : ( 'low' === $q_tone ? 'is-low' : 'is-mid' );
					?>
					<article class="dnth-today20-card <?php echo esc_attr( $rank_cls ); ?>">
						<div class="dnth-today20-card-top">
							<span class="dnth-today20-rank <?php echo esc_attr( $rank_cls ); ?>">
								#<?php echo esc_html( number_format_i18n( $today_rank ) ); ?> <?php esc_html_e( 'Today', 'devnahian' ); ?>
							</span>
							<span class="dnth-today20-today-badge">
								<strong><?php echo esc_html( number_format_i18n( $t_views ) ); ?></strong>
								<span><?php esc_html_e( 'views', 'devnahian' ); ?></span>
							</span>
						</div>

						<div class="dnth-today20-rank-row">
							<span class="dnth-today20-overall">
								<?php
								if ( $overall_rank > 0 ) {
									printf(
										/* translators: 1: Post overall rank among all posts, 2: Total published posts. */
										esc_html__( 'Overall Rank: #%1$s / %2$s', 'devnahian' ),
										esc_html( number_format_i18n( $overall_rank ) ),
										esc_html( number_format_i18n( $total_cnt ) )
									);
								}
								?>
							</span>

							<?php if ( 'up' === $rank_move && $rank_delta > 0 ) : ?>
								<span class="dnth-rank-sign is-up" title="<?php esc_attr_e( 'Overall rank improved', 'devnahian' ); ?>">
									&#9650; +<?php echo esc_html( number_format_i18n( $rank_delta ) ); ?>
								</span>
							<?php elseif ( 'down' === $rank_move && $rank_delta < 0 ) : ?>
								<span class="dnth-rank-sign is-down" title="<?php esc_attr_e( 'Overall rank dropped', 'devnahian' ); ?>">
									&#9660; <?php echo esc_html( number_format_i18n( $rank_delta ) ); ?>
								</span>
							<?php elseif ( 'new' === $rank_move ) : ?>
								<span class="dnth-rank-sign is-new" title="<?php esc_attr_e( 'New to rank snapshot', 'devnahian' ); ?>">
									&#9733; NEW
								</span>
							<?php else : ?>
								<span class="dnth-rank-sign is-flat" title="<?php esc_attr_e( 'Overall rank unchanged', 'devnahian' ); ?>">
									&#8212; 0
								</span>
							<?php endif; ?>
						</div>

						<h4 class="dnth-today20-title">
							<?php if ( '' !== $target_url ) : ?>
								<a href="<?php echo esc_url( $target_url ); ?>">
									<?php echo esc_html( (string) $post_item['title'] ); ?>
								</a>
							<?php else : ?>
								<?php echo esc_html( (string) $post_item['title'] ); ?>
							<?php endif; ?>
						</h4>

						<div class="dnth-today20-meta">
							<span class="dnth-today20-total">
								<?php
								printf(
									/* translators: %s: Total all-time post views. */
									esc_html__( '%s total views', 'devnahian' ),
									esc_html( number_format_i18n( $all_views ) )
								);
								?>
							</span>
							<span class="dnth-today20-score <?php echo esc_attr( $tone_cls ); ?>">
								<?php echo esc_html( number_format_i18n( $q_score, 1 ) . '/10' ); ?>
							</span>
						</div>

						<div class="dnth-today20-actions">
							<?php if ( '' !== $edit_url ) : ?>
								<a href="<?php echo esc_url( $edit_url ); ?>" class="dnth-today20-link">
									<?php esc_html_e( 'Edit Post', 'devnahian' ); ?>
								</a>
							<?php endif; ?>
							<?php if ( '' !== $view_url ) : ?>
								<a href="<?php echo esc_url( $view_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-today20-link is-ghost">
									<?php esc_html_e( 'View Live', 'devnahian' ); ?> &rarr;
								</a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Render a clean, structured list card for top 7-day trending posts in the active Leaderboard filter.
 *
 * @param array<int,array<string,mixed>> $rows Filtered leaderboard rows.
 * @return string HTML markup.
 */
function devnahian_render_7day_trending_list( $rows ) {
	if ( empty( $rows ) ) {
		return '';
	}

	$trending = $rows;
	usort(
		$trending,
		function ( $a, $b ) {
			$cmp = ( (int) ( $b['views_7d'] ?? 0 ) ) <=> ( (int) ( $a['views_7d'] ?? 0 ) );
			if ( 0 !== $cmp ) {
				return $cmp;
			}
			return ( (int) ( $b['trend_7d'] ?? 0 ) ) <=> ( (int) ( $a['trend_7d'] ?? 0 ) );
		}
	);

	$trending = array_values(
		array_filter(
			$trending,
			function ( $r ) {
				return (int) ( $r['views_7d'] ?? 0 ) > 0;
			}
		)
	);

	$trending = array_slice( $trending, 0, 8 );

	if ( empty( $trending ) ) {
		return '<div class="dnth-trend-list-card"><div class="dnth-trend-header"><div><h3>' . esc_html__( 'Last 7 Days Trending Posts', 'devnahian' ) . '</h3><p>' . esc_html__( 'No 7-day view activity recorded yet for the active filter.', 'devnahian' ) . '</p></div></div></div>';
	}

	ob_start();
	?>
	<div class="dnth-trend-list-card">
		<div class="dnth-trend-header">
			<div>
				<h3><?php esc_html_e( 'Last 7 Days Trending Posts', 'devnahian' ); ?></h3>
				<p><?php esc_html_e( 'Top performing posts over the past 7 days in the active category/filter.', 'devnahian' ); ?></p>
			</div>
			<span class="dnth-trend-pill"><?php esc_html_e( '7-Day Hot List', 'devnahian' ); ?></span>
		</div>

		<ol class="dnth-trend-list">
			<?php foreach ( $trending as $i => $item ) : ?>
				<?php
				$pid         = (int) $item['id'];
				$v7          = (int) ( $item['views_7d'] ?? 0 );
				$delta7      = (int) ( $item['trend_7d'] ?? 0 );
				$edit_url    = (string) get_edit_post_link( $pid );
				$view_url    = (string) get_permalink( $pid );
				$delta_cls   = $delta7 > 0 ? 'is-up' : ( $delta7 < 0 ? 'is-down' : 'is-flat' );
				$delta_label = $delta7 > 0
					? '+' . number_format_i18n( $delta7 ) . ' vs prev 7d'
					: ( $delta7 < 0 ? number_format_i18n( $delta7 ) . ' vs prev 7d' : '0 vs prev 7d' );
				?>
				<li class="dnth-trend-item">
					<div class="dnth-trend-item-left">
						<span class="dnth-trend-rank <?php echo $i < 3 ? 'is-top3' : ''; ?>">#<?php echo esc_html( number_format_i18n( $i + 1 ) ); ?></span>
						<div class="dnth-trend-item-info">
							<a href="<?php echo esc_url( '' !== $edit_url ? $edit_url : $view_url ); ?>" class="dnth-trend-item-title">
								<?php echo esc_html( (string) $item['title'] ); ?>
							</a>
							<div class="dnth-trend-item-links">
								<?php if ( '' !== $edit_url ) : ?>
									<a href="<?php echo esc_url( $edit_url ); ?>"><?php esc_html_e( 'Edit', 'devnahian' ); ?></a>
								<?php endif; ?>
								<?php if ( '' !== $view_url ) : ?>
									<span>&bull;</span>
									<a href="<?php echo esc_url( $view_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View', 'devnahian' ); ?></a>
								<?php endif; ?>
							</div>
						</div>
					</div>

					<div class="dnth-trend-item-right">
						<span class="dnth-trend-delta <?php echo esc_attr( $delta_cls ); ?>"><?php echo esc_html( $delta_label ); ?></span>
						<span class="dnth-trend-views-badge">
							<strong><?php echo esc_html( number_format_i18n( $v7 ) ); ?></strong>
							<span><?php esc_html_e( 'views (7d)', 'devnahian' ); ?></span>
						</span>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Build clickable column header link for Leaderboard sorting/filtering.
 *
 * @param string $col_key      Column key ('title', 'views', 'rating', 'updated').
 * @param string $label        Visible column header label.
 * @param string $curr_orderby Active orderby key.
 * @param string $curr_order   Active order direction ('asc' or 'desc').
 * @param string $base_url     Base admin URL with period & filter preserved.
 * @return string HTML markup for header link.
 */
function devnahian_render_leaderboard_sort_header( $col_key, $label, $curr_orderby, $curr_order, $base_url ) {
	$is_current = ( $curr_orderby === $col_key );
	$next_order = ( $is_current && 'desc' === $curr_order ) ? 'asc' : 'desc';

	$url = add_query_arg(
		array(
			'orderby' => $col_key,
			'order'   => $next_order,
			'paged'   => 1,
		),
		$base_url
	);

	$arrow = '↕';
	if ( $is_current ) {
		$arrow = 'desc' === $curr_order ? '↓' : '↑';
	}

	return sprintf(
		'<a href="%1$s" class="dnth-sort-link %2$s" title="%3$s"><span>%4$s</span><span class="dnth-sort-arrow" aria-hidden="true">%5$s</span></a>',
		esc_url( $url ),
		$is_current ? 'is-sorted' : '',
		esc_attr__( 'Click heading to sort/filter', 'devnahian' ),
		esc_html( $label ),
		esc_html( $arrow )
	);
}

/**
 * Render Posts -> Analytics admin page.
 */
function devnahian_render_post_analytics_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'devnahian' ) );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only tab parameter.
	$active_period = isset( $_GET['period'] ) ? sanitize_key( wp_unslash( $_GET['period'] ) ) : 'milestones';
	$allowed_tabs  = array(
		'milestones'  => array(
			'label'   => __( 'Post Milestones', 'devnahian' ),
			'compare' => __( 'Milestone share across all published posts • +N = newly crossed today • Today Top 20 cards below', 'devnahian' ),
			'empty'   => __( 'No published posts found.', 'devnahian' ),
		),
		'leaderboard' => array(
			'label'   => __( 'Leaderboard', 'devnahian' ),
			'compare' => __( 'Top 20 period filter + Category filter + Post Search + 7-Day Trending List', 'devnahian' ),
			'empty'   => __( 'No published posts match the current view.', 'devnahian' ),
		),
		'pages'       => array(
			'label'   => __( 'Page & CPT Views', 'devnahian' ),
			'compare' => __( 'Ordered by Today Views • Pages & Custom Post Types (lessons excluded)', 'devnahian' ),
			'empty'   => __( 'No published pages or custom post types found.', 'devnahian' ),
		),
		'days30'      => array(
			'label'   => __( '30-Day Daily Views', 'devnahian' ),
			'compare' => __( 'Per-day Total Views, Post Views & Page/CPT Views compared against previous day', 'devnahian' ),
			'empty'   => __( 'No daily view data recorded yet.', 'devnahian' ),
		),
		'search_idx'  => array(
			'label'   => __( 'Search & Index Status', 'devnahian' ),
			'compare' => __( 'API-free Google Search signal, noindex check, thin content audit & 1-click site: Google check', 'devnahian' ),
			'empty'   => __( 'No posts match the current search/index filter.', 'devnahian' ),
		),
	);

	if ( ! isset( $allowed_tabs[ $active_period ] ) ) {
		$active_period = 'milestones';
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only range filter inside Leaderboard.
	$lb_range = isset( $_GET['range'] ) ? sanitize_key( wp_unslash( $_GET['range'] ) ) : 'all';
	if ( ! in_array( $lb_range, array( 'all', 'today', 'yesterday', '7days', '15days' ), true ) ) {
		$lb_range = 'all';
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only sorting & filter params.
	$orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'views';
	if ( ! in_array( $orderby, array( 'title', 'views', 'rating', 'updated' ), true ) ) {
		$orderby = 'views';
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$order = isset( $_GET['order'] ) ? strtolower( sanitize_key( wp_unslash( $_GET['order'] ) ) ) : 'desc';
	if ( ! in_array( $order, array( 'asc', 'desc' ), true ) ) {
		$order = 'desc';
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$stale_filter = ( isset( $_GET['stale_6m'] ) && 1 === absint( wp_unslash( $_GET['stale_6m'] ) ) ) ? 1 : 0;

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$cat_filter = isset( $_GET['cat'] ) ? absint( wp_unslash( $_GET['cat'] ) ) : 0;

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$search_query = isset( $_GET['s'] ) ? trim( sanitize_text_field( wp_unslash( $_GET['s'] ) ) ) : '';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$idx_filter = isset( $_GET['idx_state'] ) ? sanitize_key( wp_unslash( $_GET['idx_state'] ) ) : 'all';
	if ( ! in_array( $idx_filter, array( 'all', 'verified', 'ready', 'thin', 'noindex' ), true ) ) {
		$idx_filter = 'all';
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$current_page = isset( $_GET['paged'] ) ? max( 1, absint( wp_unslash( $_GET['paged'] ) ) ) : 1;
	$per_page     = 20;

	$milestones     = devnahian_get_analytics_milestones();
	$bundle         = devnahian_get_posts_analytics_bundle();
	$counts         = $bundle['counts'];
	$today_gains    = $bundle['today_gains'] ?? array();
	$total_posts    = (int) $bundle['total_posts'];
	$stale_count    = (int) ( $bundle['stale_count'] ?? 0 );
	$search_summary = $bundle['search_summary'] ?? array( 'verified' => 0, 'ready' => 0, 'thin' => 0, 'noindex' => 0 );
	$leaderboard    = $bundle['leaderboard'];
	$today_summary  = devnahian_get_today_post_views_summary();

	$categories_list = get_categories(
		array(
			'taxonomy'   => 'category',
			'hide_empty' => true,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	$trending_list_html = '';

	if ( 'leaderboard' === $active_period ) {
		if ( $cat_filter > 0 ) {
			$leaderboard = array_values(
				array_filter(
					$leaderboard,
					function ( $row ) use ( $cat_filter ) {
						return in_array( $cat_filter, (array) ( $row['categories'] ?? array() ), true );
					}
				)
			);
		}

		if ( 1 === $stale_filter ) {
			$leaderboard = array_values(
				array_filter(
					$leaderboard,
					function ( $row ) {
						return ! empty( $row['is_stale_6m'] );
					}
				)
			);
		}

		if ( '' !== $search_query ) {
			$needle_lower = function_exists( 'mb_strtolower' )
				? mb_strtolower( $search_query )
				: strtolower( $search_query );
			$needle_id    = ctype_digit( $search_query ) ? absint( $search_query ) : 0;

			$leaderboard = array_values(
				array_filter(
					$leaderboard,
					function ( $row ) use ( $needle_lower, $needle_id ) {
						$title_hay = function_exists( 'mb_strtolower' )
							? mb_strtolower( (string) ( $row['title'] ?? '' ) )
							: strtolower( (string) ( $row['title'] ?? '' ) );
						$id_match  = ( $needle_id > 0 && (int) ( $row['id'] ?? 0 ) === $needle_id );

						return $id_match || ( false !== strpos( $title_hay, $needle_lower ) );
					}
				)
			);
		}

		$trending_list_html = devnahian_render_7day_trending_list( $leaderboard );

		if ( 'all' !== $lb_range ) {
			$period_map = devnahian_get_leaderboard_period_map( $lb_range );
			$filtered   = array();
			foreach ( $leaderboard as $row ) {
				$pid   = (int) $row['id'];
				$p_val = absint( $period_map[ $pid ] ?? 0 );
				if ( $p_val > 0 ) {
					$row['display_views'] = $p_val;
					$filtered[]           = $row;
				}
			}
			usort(
				$filtered,
				function ( $a, $b ) {
					$cmp = ( (int) ( $b['display_views'] ?? 0 ) ) <=> ( (int) ( $a['display_views'] ?? 0 ) );
					if ( 0 !== $cmp ) {
						return $cmp;
					}
					return ( (int) ( $b['views'] ?? 0 ) ) <=> ( (int) ( $a['views'] ?? 0 ) );
				}
			);
			$leaderboard = array_slice( $filtered, 0, 20 );
		} else {
			foreach ( $leaderboard as &$row ) {
				$row['display_views'] = (int) ( $row['views'] ?? 0 );
			}
			unset( $row );

			if ( ! ( 'views' === $orderby && 'desc' === $order ) ) {
				usort(
					$leaderboard,
					function ( $a, $b ) use ( $orderby, $order ) {
						$cmp = 0;
						if ( 'title' === $orderby ) {
							$cmp = strcmp( (string) ( $a['title_sort'] ?? '' ), (string) ( $b['title_sort'] ?? '' ) );
						} elseif ( 'rating' === $orderby ) {
							$cmp = ( (float) ( $a['quality_score'] ?? 0 ) ) <=> ( (float) ( $b['quality_score'] ?? 0 ) );
						} elseif ( 'updated' === $orderby ) {
							$cmp = ( (int) ( $a['last_updated_ts'] ?? 0 ) ) <=> ( (int) ( $b['last_updated_ts'] ?? 0 ) );
						} else {
							$cmp = ( (int) ( $a['display_views'] ?? 0 ) ) <=> ( (int) ( $b['display_views'] ?? 0 ) );
						}

						if ( 0 === $cmp ) {
							$cmp = ( (int) ( $a['id'] ?? 0 ) ) <=> ( (int) ( $b['id'] ?? 0 ) );
						}

						return 'asc' === $order ? $cmp : -$cmp;
					}
				);
			}
		}
	} elseif ( 'search_idx' === $active_period ) {
		if ( 'all' !== $idx_filter ) {
			$leaderboard = array_values(
				array_filter(
					$leaderboard,
					function ( $row ) use ( $idx_filter ) {
						return (string) ( $row['index_state'] ?? 'ready' ) === $idx_filter;
					}
				)
			);
		}

		if ( '' !== $search_query ) {
			$needle_lower = function_exists( 'mb_strtolower' )
				? mb_strtolower( $search_query )
				: strtolower( $search_query );
			$needle_id    = ctype_digit( $search_query ) ? absint( $search_query ) : 0;

			$leaderboard = array_values(
				array_filter(
					$leaderboard,
					function ( $row ) use ( $needle_lower, $needle_id ) {
						$title_hay = function_exists( 'mb_strtolower' )
							? mb_strtolower( (string) ( $row['title'] ?? '' ) )
							: strtolower( (string) ( $row['title'] ?? '' ) );
						$id_match  = ( $needle_id > 0 && (int) ( $row['id'] ?? 0 ) === $needle_id );

						return $id_match || ( false !== strpos( $title_hay, $needle_lower ) );
					}
				)
			);
		}
	}

	$total_lb_items = count( $leaderboard );
	$total_pages    = max( 1, (int) ceil( $total_lb_items / $per_page ) );
	if ( $current_page > $total_pages ) {
		$current_page = $total_pages;
	}
	$offset       = ( $current_page - 1 ) * $per_page;
	$paged_leader = array_slice( $leaderboard, $offset, $per_page );

	$pages_rows = array();
	if ( 'pages' === $active_period ) {
		$pages_rows = devnahian_get_page_views_rows();
	}

	$days30_rows = array();
	$sum_30d_all = 0;
	$sum_30d_pst = 0;
	$sum_30d_pg  = 0;
	if ( 'days30' === $active_period ) {
		$days30_rows = devnahian_get_last_30_days_comparison_rows();
		foreach ( $days30_rows as $d_row ) {
			$sum_30d_all += (int) $d_row['total_views'];
			$sum_30d_pst += (int) $d_row['post_views'];
			$sum_30d_pg  += (int) $d_row['page_views'];
		}
	}

	$base_url = admin_url( 'edit.php?page=devnahian-post-analytics' );

	$lb_filter_base = add_query_arg(
		array(
			'period'   => 'leaderboard',
			'range'    => $lb_range,
			'orderby'  => $orderby,
			'order'    => $order,
			'stale_6m' => $stale_filter,
			'cat'      => $cat_filter,
			's'        => $search_query,
		),
		$base_url
	);

	$idx_filter_base = add_query_arg(
		array(
			'period'    => 'search_idx',
			'idx_state' => $idx_filter,
			's'         => $search_query,
		),
		$base_url
	);
	?>
	<div class="wrap dnth-analytics-wrap">
		<!-- 1. Today's Total Post Views at the Very Top -->
		<div class="dnth-today-card">
			<div class="dnth-today-copy">
				<span class="dnth-today-eyebrow">
					<span class="dnth-today-eyebrow-dot" aria-hidden="true"></span>
					<span><?php echo esc_html( wp_date( get_option( 'date_format' ) ) ); ?></span>
				</span>
				<h2><?php esc_html_e( "Today's Total Post Views", 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Total blog post views recorded today (unique session verified • resets at 12:00 AM site time).', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-today-stat">
				<strong><?php echo esc_html( number_format_i18n( (int) $today_summary['views'] ) ); ?></strong>
				<span><?php esc_html_e( 'Total Views Today', 'devnahian' ); ?></span>
			</div>
		</div>

		<div class="dnth-analytics-topbar">
			<div>
				<h1><?php esc_html_e( 'Post Analytics', 'devnahian' ); ?></h1>
				<p class="description">
					<?php
					printf(
						/* translators: %s: Total published posts count. */
						esc_html__( 'Tracking performance across %s published posts.', 'devnahian' ),
						'<strong>' . esc_html( number_format_i18n( $total_posts ) ) . '</strong>'
					);
					?>
				</p>
			</div>
		</div>

		<style>
			.dnth-analytics-wrap {
				max-width: 1280px;
			}
			.dnth-today-card {
				position: relative;
				background: radial-gradient(ellipse 80% 90% at 92% 15%, rgba(56, 189, 248, 0.24), transparent 60%), linear-gradient(135deg, #0f172a 0%, #1e293b 58%, #0c4a6e 100%);
				color: #f8fafc;
				border-radius: 18px;
				padding: 26px 32px;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 24px;
				flex-wrap: wrap;
				box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
				overflow: hidden;
				margin: 14px 0 22px;
			}
			.dnth-today-eyebrow {
				display: inline-flex;
				align-items: center;
				gap: 7px;
				padding: 4px 12px;
				border-radius: 999px;
				background: rgba(56, 189, 248, 0.18);
				border: 1px solid rgba(56, 189, 248, 0.4);
				color: #7dd3fc;
				font-size: 12px;
				font-weight: 700;
				margin-bottom: 10px;
			}
			.dnth-today-eyebrow-dot {
				width: 7px;
				height: 7px;
				border-radius: 999px;
				background: #38bdf8;
			}
			.dnth-today-copy h2 {
				margin: 0 0 6px;
				font-size: 21px;
				font-weight: 800;
				color: #ffffff;
			}
			.dnth-today-copy p {
				margin: 0;
				font-size: 13.5px;
				color: #cbd5e1;
			}
			.dnth-today-stat {
				background: rgba(255, 255, 255, 0.08);
				border: 1px solid rgba(255, 255, 255, 0.15);
				border-radius: 14px;
				padding: 18px 26px;
				min-width: 190px;
				text-align: right;
			}
			.dnth-today-stat strong {
				display: block;
				font-size: 38px;
				font-weight: 800;
				line-height: 1.05;
				color: #38bdf8;
				letter-spacing: -0.6px;
			}
			.dnth-today-stat span {
				display: block;
				margin-top: 6px;
				font-size: 12.5px;
				color: #e2e8f0;
				font-weight: 600;
			}
			.dnth-analytics-topbar {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 16px;
				flex-wrap: wrap;
				margin: 0 0 18px;
			}
			.dnth-analytics-topbar h1 {
				margin: 0 0 4px;
				font-size: 22px;
				font-weight: 800;
				color: #0f172a;
				letter-spacing: -0.3px;
			}
			.dnth-milestone-grid {
				display: grid;
				grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
				gap: 16px;
			}
			.dnth-milestone-card {
				position: relative;
				background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
				border: 1px solid #e2e8f0;
				border-radius: 16px;
				padding: 18px 18px 16px;
				box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 12px;
				overflow: hidden;
				transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
			}
			.dnth-milestone-card:hover {
				transform: translateY(-2px);
				border-color: #93c5fd;
				box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
			}
			.dnth-milestone-card::before {
				content: "";
				position: absolute;
				top: 0;
				left: 0;
				right: 0;
				height: 4px;
				background: linear-gradient(90deg, #0ea5e9 0%, #3b82f6 100%);
			}
			.dnth-milestone-card.is-zero::before {
				background: linear-gradient(90deg, #ef4444 0%, #f97316 100%);
			}
			.dnth-milestone-card.is-mid::before {
				background: linear-gradient(90deg, #6366f1 0%, #8b5cf6 100%);
			}
			.dnth-milestone-card.is-high::before {
				background: linear-gradient(90deg, #10b981 0%, #059669 100%);
			}
			.dnth-milestone-head {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 8px;
			}
			.dnth-milestone-tier {
				display: inline-flex;
				align-items: center;
				padding: 4px 10px;
				border-radius: 999px;
				font-size: 12px;
				font-weight: 800;
				letter-spacing: 0.3px;
				background: #e0f2fe;
				color: #0369a1;
			}
			.dnth-milestone-card.is-zero .dnth-milestone-tier {
				background: #fee2e2;
				color: #b91c1c;
			}
			.dnth-milestone-card.is-mid .dnth-milestone-tier {
				background: #eef2ff;
				color: #4338ca;
			}
			.dnth-milestone-card.is-high .dnth-milestone-tier {
				background: #dcfce7;
				color: #15803d;
			}
			.dnth-milestone-pct {
				display: inline-flex;
				align-items: center;
				padding: 3px 9px;
				border-radius: 999px;
				font-size: 12px;
				font-weight: 700;
				background: #f1f5f9;
				color: #0f172a;
				border: 1px solid #e2e8f0;
			}
			.dnth-milestone-body {
				display: flex;
				align-items: baseline;
				justify-content: space-between;
				gap: 8px;
				flex-wrap: wrap;
			}
			.dnth-milestone-count-group {
				display: inline-flex;
				align-items: baseline;
				gap: 6px;
			}
			.dnth-milestone-number {
				font-size: 34px;
				font-weight: 800;
				line-height: 1;
				color: #0f172a;
				letter-spacing: -0.8px;
			}
			.dnth-milestone-of {
				font-size: 13px;
				font-weight: 600;
				color: #64748b;
			}
			.dnth-milestone-gain-badge {
				display: inline-flex;
				align-items: center;
				gap: 3px;
				padding: 3px 9px;
				border-radius: 999px;
				font-size: 11.5px;
				font-weight: 800;
				background: #dcfce7;
				color: #15803d;
				border: 1px solid #86efac;
			}
			.dnth-milestone-gain-badge.is-zero-drop {
				background: #e0f2fe;
				color: #0369a1;
				border-color: #7dd3fc;
			}
			.dnth-milestone-progress-wrap {
				display: flex;
				flex-direction: column;
				gap: 6px;
			}
			.dnth-milestone-track {
				width: 100%;
				height: 7px;
				border-radius: 999px;
				background: #e2e8f0;
				overflow: hidden;
			}
			.dnth-milestone-fill {
				height: 100%;
				border-radius: 999px;
				background: linear-gradient(90deg, #0ea5e9 0%, #3b82f6 100%);
			}
			.dnth-milestone-card.is-zero .dnth-milestone-fill {
				background: linear-gradient(90deg, #ef4444 0%, #f97316 100%);
			}
			.dnth-milestone-card.is-mid .dnth-milestone-fill {
				background: linear-gradient(90deg, #6366f1 0%, #8b5cf6 100%);
			}
			.dnth-milestone-card.is-high .dnth-milestone-fill {
				background: linear-gradient(90deg, #10b981 0%, #059669 100%);
			}
			.dnth-milestone-caption {
				font-size: 12px;
				color: #64748b;
				font-weight: 500;
			}

			/* Today Top 20 Cards Below Milestones */
			.dnth-today20-section {
				margin-top: 28px;
				padding-top: 24px;
				border-top: 1px solid #e2e8f0;
			}
			.dnth-today20-header {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				flex-wrap: wrap;
				margin-bottom: 18px;
			}
			.dnth-today20-header h3 {
				margin: 0 0 4px;
				font-size: 18px;
				font-weight: 800;
				color: #0f172a;
			}
			.dnth-today20-header p {
				margin: 0;
				font-size: 13px;
				color: #64748b;
			}
			.dnth-today20-pill {
				display: inline-flex;
				align-items: center;
				padding: 5px 13px;
				border-radius: 999px;
				font-size: 12px;
				font-weight: 800;
				background: #e0f2fe;
				color: #0369a1;
				border: 1px solid #bae6fd;
			}
			.dnth-today20-grid {
				display: grid;
				grid-template-columns: repeat(auto-fill, minmax(265px, 1fr));
				gap: 16px;
			}
			.dnth-today20-card {
				position: relative;
				background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
				border: 1px solid #e2e8f0;
				border-radius: 16px;
				padding: 16px 18px;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 12px;
				box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
				transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
			}
			.dnth-today20-card:hover {
				transform: translateY(-2px);
				border-color: #7dd3fc;
				box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
			}
			.dnth-today20-card.is-podium {
				border-color: #bae6fd;
				background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);
			}
			.dnth-today20-card-top {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 8px;
			}
			.dnth-today20-rank {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				padding: 3px 10px;
				border-radius: 8px;
				font-size: 12px;
				font-weight: 800;
				background: #f1f5f9;
				color: #334155;
			}
			.dnth-today20-rank.is-podium {
				background: #0f172a;
				color: #38bdf8;
			}
			.dnth-today20-today-badge {
				display: inline-flex;
				align-items: baseline;
				gap: 4px;
				padding: 4px 10px;
				border-radius: 999px;
				font-size: 11.5px;
				font-weight: 800;
				background: #dcfce7;
				color: #15803d;
				border: 1px solid #86efac;
			}
			.dnth-today20-today-badge strong {
				font-size: 14px;
			}
			.dnth-today20-rank-row {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 8px;
				flex-wrap: wrap;
				background: #f8fafc;
				border: 1px solid #e2e8f0;
				border-radius: 10px;
				padding: 7px 10px;
			}
			.dnth-today20-overall {
				font-size: 12px;
				font-weight: 700;
				color: #0f172a;
			}
			.dnth-rank-sign {
				display: inline-flex;
				align-items: center;
				gap: 4px;
				padding: 2px 8px;
				border-radius: 999px;
				font-size: 11px;
				font-weight: 800;
			}
			.dnth-rank-sign.is-up {
				background: #dcfce7;
				color: #15803d;
				border: 1px solid #86efac;
			}
			.dnth-rank-sign.is-down {
				background: #fee2e2;
				color: #b91c1c;
				border: 1px solid #fca5a5;
			}
			.dnth-rank-sign.is-new {
				background: #e0f2fe;
				color: #0369a1;
				border: 1px solid #7dd3fc;
			}
			.dnth-rank-sign.is-flat {
				background: #f1f5f9;
				color: #475569;
				border: 1px solid #cbd5e1;
			}
			.dnth-today20-title {
				margin: 0;
				font-size: 14.5px;
				font-weight: 700;
				line-height: 1.42;
				color: #0f172a;
			}
			.dnth-today20-title a {
				color: #0f172a;
				text-decoration: none;
			}
			.dnth-today20-title a:hover {
				color: #0284c7;
			}
			.dnth-today20-meta {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 8px;
				font-size: 12px;
				color: #64748b;
				font-weight: 600;
			}
			.dnth-today20-score {
				display: inline-flex;
				align-items: center;
				padding: 2px 8px;
				border-radius: 999px;
				font-size: 11px;
				font-weight: 800;
			}
			.dnth-today20-score.is-good {
				background: #dcfce7;
				color: #15803d;
			}
			.dnth-today20-score.is-mid {
				background: #e0f2fe;
				color: #0369a1;
			}
			.dnth-today20-score.is-low {
				background: #fef3c7;
				color: #92400e;
			}
			.dnth-today20-actions {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 8px;
				padding-top: 10px;
				border-top: 1px solid #f1f5f9;
			}
			.dnth-today20-link {
				font-size: 12px;
				font-weight: 700;
				color: #0284c7;
				text-decoration: none;
			}
			.dnth-today20-link:hover {
				text-decoration: underline;
			}
			.dnth-today20-link.is-ghost {
				color: #475569;
			}
			.dnth-today20-empty {
				background: #f8fafc;
				border: 1px dashed #cbd5e1;
				border-radius: 14px;
				padding: 22px;
				text-align: center;
				font-size: 13.5px;
				color: #64748b;
			}

			/* Main Tabs Section */
			.dnth-top-section {
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-radius: 18px;
				padding: 24px 26px;
				box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
			}
			.dnth-top-tabs-row {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 14px;
				flex-wrap: wrap;
				padding-bottom: 18px;
				margin-bottom: 22px;
				border-bottom: 1px solid #e2e8f0;
			}
			.dnth-top-tabs {
				display: flex;
				flex-wrap: wrap;
				gap: 10px;
			}
			.dnth-top-tab-btn {
				display: inline-flex;
				align-items: center;
				padding: 9px 18px;
				border-radius: 999px;
				font-size: 13.5px;
				font-weight: 700;
				text-decoration: none;
				border: 1px solid #cbd5e1;
				color: #334155;
				background: #f8fafc;
				transition: all 0.15s ease;
			}
			.dnth-top-tab-btn:hover {
				border-color: #0284c7;
				color: #0284c7;
			}
			.dnth-top-tab-btn.is-active {
				background: #0f172a;
				color: #ffffff;
				border-color: #0f172a;
			}
			.dnth-top-compare-note {
				font-size: 12.5px;
				font-weight: 600;
				color: #64748b;
			}

			/* Leaderboard Toolbar, Period Top 20 Filter, Category Filter, Search Box, 7D Trending List & Pagination */
			.dnth-lb-toolbar {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				flex-wrap: wrap;
				margin-bottom: 14px;
			}
			.dnth-lb-quick-filters {
				display: flex;
				align-items: center;
				gap: 8px;
				flex-wrap: wrap;
			}
			.dnth-lb-filter-chip {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				padding: 6px 13px;
				border-radius: 999px;
				font-size: 12.5px;
				font-weight: 700;
				text-decoration: none;
				border: 1px solid #cbd5e1;
				background: #f8fafc;
				color: #334155;
			}
			.dnth-lb-filter-chip.is-active {
				background: #0284c7;
				border-color: #0284c7;
				color: #ffffff;
			}
			.dnth-lb-filter-chip.is-stale.is-active {
				background: #dc2626;
				border-color: #dc2626;
				color: #ffffff;
			}
			.dnth-lb-filter-bar {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				flex-wrap: wrap;
				background: #f8fafc;
				border: 1px solid #e2e8f0;
				border-radius: 12px;
				padding: 10px 14px;
				margin-bottom: 16px;
			}
			.dnth-lb-range-pills {
				display: flex;
				align-items: center;
				gap: 8px;
				flex-wrap: wrap;
			}
			.dnth-lb-range-pill {
				display: inline-flex;
				align-items: center;
				padding: 5px 12px;
				border-radius: 999px;
				font-size: 12px;
				font-weight: 700;
				text-decoration: none;
				border: 1px solid #cbd5e1;
				background: #ffffff;
				color: #334155;
			}
			.dnth-lb-range-pill.is-active {
				background: #0f172a;
				border-color: #0f172a;
				color: #ffffff;
			}
			.dnth-lb-cat-form {
				display: inline-flex;
				align-items: center;
				gap: 8px;
				flex-wrap: wrap;
			}
			.dnth-lb-cat-select {
				height: 32px;
				padding: 0 10px;
				border-radius: 8px;
				border: 1px solid #cbd5e1;
				background: #ffffff;
				color: #0f172a;
				font-size: 12.5px;
				font-weight: 600;
			}
			.dnth-lb-search-input {
				height: 32px;
				min-width: 210px;
				padding: 0 11px;
				border-radius: 8px;
				border: 1px solid #cbd5e1;
				background: #ffffff;
				color: #0f172a;
				font-size: 12.5px;
			}
			.dnth-lb-search-input:focus {
				border-color: #0284c7;
				outline: none;
				box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.15);
			}
			.dnth-lb-search-btn {
				height: 32px !important;
				line-height: 30px !important;
				padding: 0 12px !important;
				border-radius: 8px !important;
				font-weight: 700 !important;
				font-size: 12.5px !important;
			}
			.dnth-lb-clear-btn {
				font-size: 12px;
				font-weight: 700;
				color: #dc2626;
				text-decoration: none;
				padding: 4px 6px;
			}
			.dnth-lb-clear-btn:hover {
				text-decoration: underline;
			}

			/* Clean 7-Day Trending List Card */
			.dnth-trend-list-card {
				background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
				border: 1px solid #e2e8f0;
				border-radius: 16px;
				padding: 18px 22px;
				margin-bottom: 20px;
				box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
			}
			.dnth-trend-header {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				flex-wrap: wrap;
				padding-bottom: 12px;
				margin-bottom: 12px;
				border-bottom: 1px solid #e2e8f0;
			}
			.dnth-trend-header h3 {
				margin: 0 0 3px;
				font-size: 16px;
				font-weight: 800;
				color: #0f172a;
			}
			.dnth-trend-header p {
				margin: 0;
				font-size: 12.5px;
				color: #64748b;
			}
			.dnth-trend-pill {
				display: inline-flex;
				align-items: center;
				padding: 4px 12px;
				border-radius: 999px;
				font-size: 11.5px;
				font-weight: 800;
				background: #e0f2fe;
				color: #0369a1;
			}
			.dnth-trend-list {
				list-style: none;
				margin: 0;
				padding: 0;
				display: flex;
				flex-direction: column;
				gap: 8px;
			}
			.dnth-trend-item {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 14px;
				flex-wrap: wrap;
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-radius: 12px;
				padding: 10px 14px;
				transition: border-color 0.15s ease, box-shadow 0.15s ease;
			}
			.dnth-trend-item:hover {
				border-color: #93c5fd;
				box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
			}
			.dnth-trend-item-left {
				display: flex;
				align-items: center;
				gap: 12px;
				min-width: 240px;
				flex: 1;
			}
			.dnth-trend-rank {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				min-width: 34px;
				height: 28px;
				padding: 0 8px;
				border-radius: 8px;
				font-size: 12px;
				font-weight: 800;
				background: #f1f5f9;
				color: #334155;
			}
			.dnth-trend-rank.is-top3 {
				background: #0f172a;
				color: #38bdf8;
			}
			.dnth-trend-item-info {
				display: flex;
				flex-direction: column;
				gap: 2px;
			}
			.dnth-trend-item-title {
				font-size: 13.5px;
				font-weight: 700;
				color: #0f172a;
				text-decoration: none;
			}
			.dnth-trend-item-title:hover {
				color: #0284c7;
			}
			.dnth-trend-item-links {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				font-size: 11.5px;
				color: #64748b;
			}
			.dnth-trend-item-links a {
				color: #64748b;
				text-decoration: none;
			}
			.dnth-trend-item-links a:hover {
				color: #0284c7;
			}
			.dnth-trend-item-right {
				display: inline-flex;
				align-items: center;
				gap: 10px;
				flex-wrap: wrap;
			}
			.dnth-trend-delta {
				display: inline-flex;
				align-items: center;
				padding: 3px 10px;
				border-radius: 999px;
				font-size: 11.5px;
				font-weight: 700;
			}
			.dnth-trend-delta.is-up {
				background: #dcfce7;
				color: #15803d;
			}
			.dnth-trend-delta.is-down {
				background: #fee2e2;
				color: #b91c1c;
			}
			.dnth-trend-delta.is-flat {
				background: #f1f5f9;
				color: #475569;
			}
			.dnth-trend-views-badge {
				display: inline-flex;
				align-items: baseline;
				gap: 4px;
				padding: 4px 11px;
				border-radius: 999px;
				background: #e0f2fe;
				color: #0369a1;
				font-size: 12px;
			}
			.dnth-trend-views-badge strong {
				font-size: 13.5px;
				font-weight: 800;
			}

			.dnth-sort-link {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				color: #0f172a;
				text-decoration: none;
				font-weight: 700;
			}
			.dnth-sort-link:hover,
			.dnth-sort-link.is-sorted {
				color: #0284c7;
			}
			.dnth-sort-arrow {
				font-size: 12px;
				opacity: 0.85;
			}
			.dnth-lb-views-cell {
				display: inline-flex;
				align-items: center;
				gap: 7px;
				flex-wrap: wrap;
			}
			.dnth-lb-views-num {
				font-size: 14px;
				font-weight: 800;
				color: #0f172a;
			}
			.dnth-move-badge {
				display: inline-flex;
				align-items: center;
				gap: 3px;
				padding: 2px 8px;
				border-radius: 999px;
				font-size: 11px;
				font-weight: 800;
				line-height: 1.25;
			}
			.dnth-move-badge.is-promo {
				background: #dcfce7;
				color: #15803d;
				border: 1px solid #86efac;
			}
			.dnth-move-badge.is-demo {
				background: #fee2e2;
				color: #b91c1c;
				border: 1px solid #fca5a5;
			}
			.dnth-lb-rating-wrap {
				display: flex;
				flex-direction: column;
				gap: 4px;
			}
			.dnth-lb-score-badge {
				display: inline-flex;
				align-items: center;
				align-self: flex-start;
				padding: 3px 9px;
				border-radius: 999px;
				font-size: 12px;
				font-weight: 800;
			}
			.dnth-lb-score-badge.is-good {
				background: #dcfce7;
				color: #15803d;
			}
			.dnth-lb-score-badge.is-mid {
				background: #e0f2fe;
				color: #0369a1;
			}
			.dnth-lb-score-badge.is-low {
				background: #fef3c7;
				color: #92400e;
			}
			.dnth-lb-feedback {
				font-size: 12px;
				color: #475569;
				font-weight: 500;
			}
			.dnth-lb-updated-cell {
				display: flex;
				flex-direction: column;
				align-items: flex-start;
				gap: 6px;
			}
			.dnth-red-stale-badge {
				display: inline-flex;
				align-items: center;
				padding: 3px 9px;
				border-radius: 999px;
				font-size: 11px;
				font-weight: 800;
				background: #dc2626;
				color: #ffffff;
				letter-spacing: 0.2px;
			}
			.dnth-type-pill {
				display: inline-flex;
				align-items: center;
				padding: 2px 8px;
				border-radius: 999px;
				font-size: 10.5px;
				font-weight: 800;
				background: #f1f5f9;
				color: #334155;
				border: 1px solid #cbd5e1;
				margin-left: 6px;
				vertical-align: middle;
			}
			.dnth-today-hero-badge {
				display: inline-flex;
				align-items: baseline;
				gap: 5px;
				padding: 5px 12px;
				border-radius: 999px;
				font-size: 12.5px;
				font-weight: 800;
				background: #dcfce7;
				color: #15803d;
				border: 1px solid #86efac;
			}
			.dnth-today-hero-badge strong {
				font-size: 15px;
				font-weight: 800;
			}
			.dnth-today-hero-badge.is-zero {
				background: #f1f5f9;
				color: #64748b;
				border-color: #cbd5e1;
			}
			.dnth-lb-pagination {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				flex-wrap: wrap;
				margin-top: 18px;
				padding-top: 16px;
				border-top: 1px solid #e2e8f0;
			}
			.dnth-lb-page-links {
				display: flex;
				align-items: center;
				gap: 6px;
				flex-wrap: wrap;
			}
			.dnth-lb-page-btn {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				min-width: 34px;
				height: 34px;
				padding: 0 10px;
				border-radius: 8px;
				border: 1px solid #cbd5e1;
				background: #ffffff;
				color: #0f172a;
				font-weight: 700;
				font-size: 12.5px;
				text-decoration: none;
			}
			.dnth-lb-page-btn:hover {
				border-color: #0284c7;
				color: #0284c7;
			}
			.dnth-lb-page-btn.is-current {
				background: #0f172a;
				border-color: #0f172a;
				color: #ffffff;
			}

			/* 30-Day Daily Comparison Styles */
			.dnth-30d-summary {
				display: grid;
				grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
				gap: 14px;
				margin-bottom: 20px;
			}
			.dnth-30d-sum-card {
				background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
				border: 1px solid #e2e8f0;
				border-radius: 14px;
				padding: 16px 18px;
			}
			.dnth-30d-sum-card span {
				display: block;
				font-size: 12px;
				font-weight: 700;
				color: #64748b;
				margin-bottom: 6px;
			}
			.dnth-30d-sum-card strong {
				display: block;
				font-size: 26px;
				font-weight: 800;
				color: #0f172a;
				line-height: 1.1;
			}
			.dnth-day-metric {
				display: inline-flex;
				align-items: center;
				gap: 7px;
				flex-wrap: wrap;
			}
			.dnth-day-num {
				font-size: 14px;
				font-weight: 800;
				color: #0f172a;
			}
			.dnth-day-delta {
				display: inline-flex;
				align-items: center;
				gap: 3px;
				padding: 2px 8px;
				border-radius: 999px;
				font-size: 11px;
				font-weight: 800;
			}
			.dnth-day-delta.is-up {
				background: #dcfce7;
				color: #15803d;
				border: 1px solid #86efac;
			}
			.dnth-day-delta.is-down {
				background: #fee2e2;
				color: #b91c1c;
				border: 1px solid #fca5a5;
			}
			.dnth-day-delta.is-flat {
				background: #f1f5f9;
				color: #475569;
				border: 1px solid #cbd5e1;
			}
			.dnth-today-pill-tag {
				display: inline-flex;
				align-items: center;
				padding: 2px 8px;
				border-radius: 999px;
				font-size: 10.5px;
				font-weight: 800;
				background: #e0f2fe;
				color: #0369a1;
				margin-left: 6px;
			}

			/* Search & Index Readiness Tab Badges & Buttons */
			.dnth-idx-badge {
				display: inline-flex;
				align-items: center;
				gap: 5px;
				padding: 4px 10px;
				border-radius: 999px;
				font-size: 11.5px;
				font-weight: 800;
			}
			.dnth-idx-badge.is-verified {
				background: #dcfce7;
				color: #15803d;
				border: 1px solid #86efac;
			}
			.dnth-idx-badge.is-ready {
				background: #e0f2fe;
				color: #0369a1;
				border: 1px solid #7dd3fc;
			}
			.dnth-idx-badge.is-thin {
				background: #fef3c7;
				color: #92400e;
				border: 1px solid #fcd34d;
			}
			.dnth-idx-badge.is-noindex {
				background: #fee2e2;
				color: #b91c1c;
				border: 1px solid #fca5a5;
			}
			.dnth-idx-actions {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				flex-wrap: wrap;
			}
			.dnth-google-check-btn {
				display: inline-flex;
				align-items: center;
				gap: 4px;
				padding: 4px 10px;
				border-radius: 8px;
				font-size: 11.5px;
				font-weight: 700;
				background: #0f172a;
				color: #38bdf8;
				text-decoration: none;
			}
			.dnth-google-check-btn:hover {
				background: #1e293b;
				color: #7dd3fc;
			}
			.dnth-mark-idx-btn {
				display: inline-flex;
				align-items: center;
				padding: 4px 9px;
				border-radius: 8px;
				font-size: 11.5px;
				font-weight: 700;
				border: 1px solid #cbd5e1;
				background: #f8fafc;
				color: #334155;
				text-decoration: none;
			}
			.dnth-mark-idx-btn:hover {
				border-color: #16a34a;
				color: #15803d;
			}
		</style>

		<!-- Main Tabs -->
		<div class="dnth-top-section">
			<div class="dnth-top-tabs-row">
				<div class="dnth-top-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Post Performance Tabs', 'devnahian' ); ?>">
					<?php foreach ( $allowed_tabs as $tab_key => $tab_info ) : ?>
						<?php
						$tab_url    = add_query_arg(
							array(
								'period' => $tab_key,
								'paged'  => 1,
							),
							$base_url
						);
						$is_current = ( $active_period === $tab_key );
						?>
						<a href="<?php echo esc_url( $tab_url ); ?>" class="dnth-top-tab-btn <?php echo $is_current ? 'is-active' : ''; ?>">
							<?php echo esc_html( $tab_info['label'] ); ?>
						</a>
					<?php endforeach; ?>
				</div>

				<span class="dnth-top-compare-note">
					<?php echo esc_html( $allowed_tabs[ $active_period ]['compare'] ); ?>
				</span>
			</div>

			<?php if ( 'milestones' === $active_period ) : ?>
				<div class="dnth-milestone-grid">
					<?php foreach ( $milestones as $ms ) : ?>
						<?php
						$ms_int     = (int) $ms;
						$is_zero    = ( 0 === $ms_int );
						$post_count = isset( $counts[ $ms_int ] ) ? (int) $counts[ $ms_int ] : 0;
						$gain_today = isset( $today_gains[ $ms_int ] ) ? (int) $today_gains[ $ms_int ] : 0;
						$raw_pct    = $total_posts > 0 ? ( ( $post_count / $total_posts ) * 100 ) : 0;
						$clamped    = max( 0, min( 100, $raw_pct ) );
						$pct_label  = number_format_i18n( $clamped, $clamped > 0 && $clamped < 10 ? 1 : 0 ) . '%';
						$tier_class = $is_zero ? 'is-zero' : ( $ms_int >= 500 ? 'is-high' : ( $ms_int >= 100 ? 'is-mid' : '' ) );
						$tier_badge = $is_zero ? __( '0 Views', 'devnahian' ) : ( number_format_i18n( $ms_int ) . '+' );
						?>
						<div class="dnth-milestone-card <?php echo esc_attr( $tier_class ); ?>">
							<div class="dnth-milestone-head">
								<span class="dnth-milestone-tier"><?php echo esc_html( $tier_badge ); ?></span>
								<span class="dnth-milestone-pct"><?php echo esc_html( $pct_label ); ?></span>
							</div>

							<div class="dnth-milestone-body">
								<div class="dnth-milestone-count-group">
									<span class="dnth-milestone-number"><?php echo esc_html( number_format_i18n( $post_count ) ); ?></span>
									<span class="dnth-milestone-of">/ <?php echo esc_html( number_format_i18n( $total_posts ) ); ?></span>
								</div>

								<?php if ( ! $is_zero && $gain_today > 0 ) : ?>
									<span class="dnth-milestone-gain-badge" title="<?php esc_attr_e( 'Posts that newly crossed this milestone today', 'devnahian' ); ?>">
										+<?php echo esc_html( number_format_i18n( $gain_today ) ); ?> <?php esc_html_e( 'today', 'devnahian' ); ?>
									</span>
								<?php elseif ( $is_zero && $gain_today < 0 ) : ?>
									<span class="dnth-milestone-gain-badge is-zero-drop" title="<?php esc_attr_e( 'Zero-view posts that received their first view today', 'devnahian' ); ?>">
										<?php echo esc_html( number_format_i18n( $gain_today ) ); ?> <?php esc_html_e( 'today', 'devnahian' ); ?>
									</span>
								<?php endif; ?>
							</div>

							<div class="dnth-milestone-progress-wrap">
								<div class="dnth-milestone-track" role="progressbar" aria-valuenow="<?php echo (int) round( $clamped ); ?>" aria-valuemin="0" aria-valuemax="100">
									<div class="dnth-milestone-fill" style="width:<?php echo esc_attr( number_format( $clamped, 2, '.', '' ) ); ?>%;"></div>
								</div>
								<span class="dnth-milestone-caption">
									<?php
									if ( $is_zero ) {
										printf(
											/* translators: %s: Percentage of total published posts with 0 views. */
											esc_html__( '%s have 0 views', 'devnahian' ),
											esc_html( $pct_label )
										);
									} else {
										printf(
											/* translators: %s: Percentage of total published posts. */
											esc_html__( '%s of total published posts', 'devnahian' ),
											esc_html( $pct_label )
										);
									}
									?>
								</span>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<?php echo wp_kses_post( devnahian_render_today_top20_cards( $leaderboard, $total_posts ) ); ?>

			<?php elseif ( 'leaderboard' === $active_period ) : ?>
				<div class="dnth-lb-toolbar">
					<div class="dnth-lb-quick-filters">
						<a
							href="<?php echo esc_url( add_query_arg( array( 'period' => 'leaderboard', 'range' => $lb_range, 'orderby' => $orderby, 'order' => $order, 'stale_6m' => 0, 'cat' => $cat_filter, 's' => $search_query, 'paged' => 1 ), $base_url ) ); ?>"
							class="dnth-lb-filter-chip <?php echo 0 === $stale_filter ? 'is-active' : ''; ?>"
						>
							<?php
							printf(
								/* translators: %s: Total published posts count. */
								esc_html__( 'All Posts (%s)', 'devnahian' ),
								esc_html( number_format_i18n( $total_posts ) )
							);
							?>
						</a>
						<a
							href="<?php echo esc_url( add_query_arg( array( 'period' => 'leaderboard', 'range' => $lb_range, 'orderby' => $orderby, 'order' => $order, 'stale_6m' => 1, 'cat' => $cat_filter, 's' => $search_query, 'paged' => 1 ), $base_url ) ); ?>"
							class="dnth-lb-filter-chip is-stale <?php echo 1 === $stale_filter ? 'is-active' : ''; ?>"
						>
							<?php
							printf(
								/* translators: %s: Count of posts last updated 6 or more months ago. */
								esc_html__( '6M+ Old Updates (%s)', 'devnahian' ),
								esc_html( number_format_i18n( $stale_count ) )
							);
							?>
						</a>

						<form method="get" action="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>" class="dnth-lb-cat-form">
							<input type="hidden" name="page" value="devnahian-post-analytics" />
							<input type="hidden" name="period" value="leaderboard" />
							<input type="hidden" name="range" value="<?php echo esc_attr( $lb_range ); ?>" />
							<input type="hidden" name="orderby" value="<?php echo esc_attr( $orderby ); ?>" />
							<input type="hidden" name="order" value="<?php echo esc_attr( $order ); ?>" />
							<input type="hidden" name="stale_6m" value="<?php echo esc_attr( (string) $stale_filter ); ?>" />
							<label for="dnth-cat-filter" class="screen-reader-text"><?php esc_html_e( 'Filter by Category', 'devnahian' ); ?></label>
							<select id="dnth-cat-filter" name="cat" class="dnth-lb-cat-select" onchange="this.form.submit()">
								<option value="0"><?php esc_html_e( 'All Categories', 'devnahian' ); ?></option>
								<?php foreach ( $categories_list as $cat_obj ) : ?>
									<option value="<?php echo esc_attr( (string) $cat_obj->term_id ); ?>" <?php selected( $cat_filter, (int) $cat_obj->term_id ); ?>>
										<?php echo esc_html( $cat_obj->name . ' (' . number_format_i18n( (int) $cat_obj->count ) . ')' ); ?>
									</option>
								<?php endforeach; ?>
							</select>

							<label for="dnth-lb-search" class="screen-reader-text"><?php esc_html_e( 'Search Posts', 'devnahian' ); ?></label>
							<input
								type="search"
								id="dnth-lb-search"
								name="s"
								class="dnth-lb-search-input"
								value="<?php echo esc_attr( $search_query ); ?>"
								placeholder="<?php esc_attr_e( 'Search post title or ID...', 'devnahian' ); ?>"
							/>
							<button type="submit" class="button dnth-lb-search-btn"><?php esc_html_e( 'Search', 'devnahian' ); ?></button>
							<?php if ( '' !== $search_query ) : ?>
								<a
									href="<?php echo esc_url( add_query_arg( array( 'period' => 'leaderboard', 'range' => $lb_range, 'orderby' => $orderby, 'order' => $order, 'stale_6m' => $stale_filter, 'cat' => $cat_filter, 's' => '', 'paged' => 1 ), $base_url ) ); ?>"
									class="dnth-lb-clear-btn"
								>
									<?php esc_html_e( 'Clear', 'devnahian' ); ?>
								</a>
							<?php endif; ?>
						</form>
					</div>

					<span class="description">
						<?php
						printf(
							/* translators: 1: Current page number, 2: Total pages, 3: Total matching posts. */
							esc_html__( 'Page %1$s of %2$s (%3$s posts)', 'devnahian' ),
							esc_html( number_format_i18n( $current_page ) ),
							esc_html( number_format_i18n( $total_pages ) ),
							esc_html( number_format_i18n( $total_lb_items ) )
						);
						?>
					</span>
				</div>

				<!-- Top 20 Period Filter Bar inside Leaderboard -->
				<div class="dnth-lb-filter-bar">
					<div class="dnth-lb-range-pills">
						<?php
						$lb_ranges = array(
							'all'       => __( 'All Time', 'devnahian' ),
							'today'     => __( 'Today Top 20', 'devnahian' ),
							'yesterday' => __( 'Yesterday Top 20', 'devnahian' ),
							'7days'     => __( 'Last 7 Days Top 20', 'devnahian' ),
							'15days'    => __( 'Last 15 Days Top 20', 'devnahian' ),
						);
						foreach ( $lb_ranges as $r_key => $r_label ) :
							$r_url = add_query_arg(
								array(
									'period'   => 'leaderboard',
									'range'    => $r_key,
									'cat'      => $cat_filter,
									'stale_6m' => $stale_filter,
									's'        => $search_query,
									'paged'    => 1,
								),
								$base_url
							);
							?>
							<a href="<?php echo esc_url( $r_url ); ?>" class="dnth-lb-range-pill <?php echo $lb_range === $r_key ? 'is-active' : ''; ?>">
								<?php echo esc_html( $r_label ); ?>
							</a>
						<?php endforeach; ?>
					</div>

					<span class="description">
						<?php
						if ( 'all' === $lb_range ) {
							esc_html_e( 'Showing paginated leaderboard ranked by total views.', 'devnahian' );
						} else {
							esc_html_e( 'Showing Top 20 posts for selected period.', 'devnahian' );
						}
						?>
					</span>
				</div>

				<?php echo wp_kses_post( $trending_list_html ); ?>

				<?php if ( ! empty( $paged_leader ) ) : ?>
					<table class="wp-list-table widefat fixed striped">
						<thead>
							<tr>
								<th style="width:65px;"><?php esc_html_e( 'Rank', 'devnahian' ); ?></th>
								<th><?php echo wp_kses_post( devnahian_render_leaderboard_sort_header( 'title', __( 'Post Title', 'devnahian' ), $orderby, $order, $lb_filter_base ) ); ?></th>
								<th style="width:185px;"><?php echo wp_kses_post( devnahian_render_leaderboard_sort_header( 'views', 'all' === $lb_range ? __( 'Views', 'devnahian' ) : __( 'Period Views', 'devnahian' ), $orderby, $order, $lb_filter_base ) ); ?></th>
								<th style="width:245px;"><?php echo wp_kses_post( devnahian_render_leaderboard_sort_header( 'rating', __( 'Content & UX Rating (/10)', 'devnahian' ), $orderby, $order, $lb_filter_base ) ); ?></th>
								<th style="width:210px;"><?php echo wp_kses_post( devnahian_render_leaderboard_sort_header( 'updated', __( 'Last Updated', 'devnahian' ), $orderby, $order, $lb_filter_base ) ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $paged_leader as $idx => $lb_row ) : ?>
								<?php
								$row_pid      = (int) $lb_row['id'];
								$edit_url     = (string) get_edit_post_link( $row_pid );
								$view_url     = (string) get_permalink( $row_pid );
								$display_rank = $offset + $idx + 1;
								$tone         = (string) $lb_row['quality_tone'];
								$badge_cls    = 'is-mid';
								if ( 'good' === $tone ) {
									$badge_cls = 'is-good';
								} elseif ( 'low' === $tone ) {
									$badge_cls = 'is-low';
								}
								$updated_display = '' !== (string) $lb_row['last_updated_raw']
									? mysql2date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (string) $lb_row['last_updated_raw'] )
									: __( 'N/A', 'devnahian' );
								$is_stale_6m     = ! empty( $lb_row['is_stale_6m'] );
								$view_move       = (string) ( $lb_row['view_move'] ?? 'same' );
								$view_diff       = (int) ( $lb_row['view_diff'] ?? 0 );
								$shown_views     = (int) ( $lb_row['display_views'] ?? $lb_row['views'] ?? 0 );
								?>
								<tr>
									<td><strong>#<?php echo esc_html( number_format_i18n( $display_rank ) ); ?></strong></td>
									<td>
										<strong>
											<?php if ( '' !== $edit_url ) : ?>
												<a href="<?php echo esc_url( $edit_url ); ?>"><?php echo esc_html( (string) $lb_row['title'] ); ?></a>
											<?php else : ?>
												<?php echo esc_html( (string) $lb_row['title'] ); ?>
											<?php endif; ?>
										</strong>
										<?php if ( '' !== $view_url ) : ?>
											<div class="row-actions">
												<span class="view">
													<a href="<?php echo esc_url( $view_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Post', 'devnahian' ); ?></a>
												</span>
											</div>
										<?php endif; ?>
									</td>
									<td>
										<div class="dnth-lb-views-cell">
											<span class="dnth-lb-views-num"><?php echo esc_html( number_format_i18n( $shown_views ) ); ?></span>
											<?php if ( 'all' === $lb_range && 'up' === $view_move ) : ?>
												<span class="dnth-move-badge is-promo" title="<?php esc_attr_e( 'Improved views', 'devnahian' ); ?>">
													<span aria-hidden="true">&#9650;</span>
													<span>+<?php echo esc_html( number_format_i18n( abs( $view_diff ) ) ); ?></span>
												</span>
											<?php elseif ( 'all' === $lb_range && 'down' === $view_move ) : ?>
												<span class="dnth-move-badge is-demo" title="<?php esc_attr_e( 'Decreased views', 'devnahian' ); ?>">
													<span aria-hidden="true">&#9660;</span>
													<span>-<?php echo esc_html( number_format_i18n( abs( $view_diff ) ) ); ?></span>
												</span>
											<?php endif; ?>
										</div>
									</td>
									<td>
										<div class="dnth-lb-rating-wrap">
											<span class="dnth-lb-score-badge <?php echo esc_attr( $badge_cls ); ?>">
												<?php echo esc_html( number_format_i18n( (float) $lb_row['quality_score'], 1 ) . ' / 10' ); ?>
											</span>
											<span class="dnth-lb-feedback"><?php echo esc_html( (string) $lb_row['quality_label'] ); ?></span>
										</div>
									</td>
									<td>
										<div class="dnth-lb-updated-cell">
											<span><?php echo esc_html( $updated_display ); ?></span>
											<?php if ( $is_stale_6m ) : ?>
												<span class="dnth-red-stale-badge"><?php esc_html_e( '6M+ Old Update', 'devnahian' ); ?></span>
											<?php endif; ?>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>

					<?php if ( $total_pages > 1 ) : ?>
						<?php
						$window_radius = 2;
						$start_page    = max( 1, $current_page - $window_radius );
						$end_page      = min( $total_pages, $current_page + $window_radius );
						?>
						<div class="dnth-lb-pagination" aria-label="<?php esc_attr_e( 'Leaderboard Pagination', 'devnahian' ); ?>">
							<span class="description">
								<?php
								$from_item = $offset + 1;
								$to_item   = min( $total_lb_items, $offset + $per_page );
								printf(
									/* translators: 1: Start item index, 2: End item index, 3: Total items. */
									esc_html__( 'Showing %1$s–%2$s of %3$s', 'devnahian' ),
									esc_html( number_format_i18n( $from_item ) ),
									esc_html( number_format_i18n( $to_item ) ),
									esc_html( number_format_i18n( $total_lb_items ) )
								);
								?>
							</span>

							<div class="dnth-lb-page-links">
								<?php if ( $current_page > 1 ) : ?>
									<a href="<?php echo esc_url( add_query_arg( 'paged', 1, $lb_filter_base ) ); ?>" class="dnth-lb-page-btn">&laquo;</a>
									<a href="<?php echo esc_url( add_query_arg( 'paged', $current_page - 1, $lb_filter_base ) ); ?>" class="dnth-lb-page-btn">&lsaquo;</a>
								<?php endif; ?>

								<?php if ( $start_page > 1 ) : ?>
									<a href="<?php echo esc_url( add_query_arg( 'paged', 1, $lb_filter_base ) ); ?>" class="dnth-lb-page-btn">1</a>
									<?php if ( $start_page > 2 ) : ?>
										<span class="description">&hellip;</span>
									<?php endif; ?>
								<?php endif; ?>

								<?php for ( $p = $start_page; $p <= $end_page; $p++ ) : ?>
									<a
										href="<?php echo esc_url( add_query_arg( 'paged', $p, $lb_filter_base ) ); ?>"
										class="dnth-lb-page-btn <?php echo $p === $current_page ? 'is-current' : ''; ?>"
									>
										<?php echo esc_html( number_format_i18n( $p ) ); ?>
									</a>
								<?php endfor; ?>

								<?php if ( $end_page < $total_pages ) : ?>
									<?php if ( $end_page < $total_pages - 1 ) : ?>
										<span class="description">&hellip;</span>
									<?php endif; ?>
									<a href="<?php echo esc_url( add_query_arg( 'paged', $total_pages, $lb_filter_base ) ); ?>" class="dnth-lb-page-btn"><?php echo esc_html( number_format_i18n( $total_pages ) ); ?></a>
								<?php endif; ?>

								<?php if ( $current_page < $total_pages ) : ?>
									<a href="<?php echo esc_url( add_query_arg( 'paged', $current_page + 1, $lb_filter_base ) ); ?>" class="dnth-lb-page-btn">&rsaquo;</a>
									<a href="<?php echo esc_url( add_query_arg( 'paged', $total_pages, $lb_filter_base ) ); ?>" class="dnth-lb-page-btn">&raquo;</a>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<p><?php echo esc_html( $allowed_tabs['leaderboard']['empty'] ); ?></p>
				<?php endif; ?>

			<?php elseif ( 'pages' === $active_period ) : ?>
				<?php if ( ! empty( $pages_rows ) ) : ?>
					<table class="wp-list-table widefat fixed striped">
						<thead>
							<tr>
								<th style="width:165px;"><?php esc_html_e( 'Today Views', 'devnahian' ); ?></th>
								<th><?php esc_html_e( 'Page / CPT Title', 'devnahian' ); ?></th>
								<th style="width:160px;"><?php esc_html_e( 'Total Views', 'devnahian' ); ?></th>
								<th style="width:210px;"><?php esc_html_e( 'Last Updated', 'devnahian' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $pages_rows as $pg ) : ?>
								<?php
								$pg_today   = (int) ( $pg['today_views'] ?? 0 );
								$pg_updated = '' !== (string) $pg['updated_raw']
									? mysql2date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (string) $pg['updated_raw'] )
									: __( 'N/A', 'devnahian' );
								?>
								<tr>
									<td>
										<span class="dnth-today-hero-badge <?php echo $pg_today > 0 ? '' : 'is-zero'; ?>">
											<strong><?php echo esc_html( number_format_i18n( $pg_today ) ); ?></strong>
											<span><?php esc_html_e( 'today', 'devnahian' ); ?></span>
										</span>
									</td>
									<td>
										<strong>
											<?php if ( '' !== (string) $pg['edit_url'] ) : ?>
												<a href="<?php echo esc_url( (string) $pg['edit_url'] ); ?>"><?php echo esc_html( (string) $pg['title'] ); ?></a>
											<?php else : ?>
												<?php echo esc_html( (string) $pg['title'] ); ?>
											<?php endif; ?>
										</strong>
										<span class="dnth-type-pill"><?php echo esc_html( (string) $pg['type_label'] ); ?></span>
										<?php if ( '' !== (string) $pg['view_url'] ) : ?>
											<div class="row-actions">
												<span class="view">
													<a href="<?php echo esc_url( (string) $pg['view_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View', 'devnahian' ); ?></a>
												</span>
											</div>
										<?php endif; ?>
									</td>
									<td>
										<strong class="dnth-lb-views-num"><?php echo esc_html( number_format_i18n( (int) $pg['views'] ) ); ?></strong>
									</td>
									<td><?php echo esc_html( $pg_updated ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php else : ?>
					<p><?php echo esc_html( $allowed_tabs['pages']['empty'] ); ?></p>
				<?php endif; ?>

			<?php elseif ( 'days30' === $active_period ) : ?>
				<div class="dnth-30d-summary">
					<div class="dnth-30d-sum-card">
						<span><?php esc_html_e( '30-Day Total Views (All)', 'devnahian' ); ?></span>
						<strong><?php echo esc_html( number_format_i18n( $sum_30d_all ) ); ?></strong>
					</div>
					<div class="dnth-30d-sum-card">
						<span><?php esc_html_e( '30-Day Post Views', 'devnahian' ); ?></span>
						<strong><?php echo esc_html( number_format_i18n( $sum_30d_pst ) ); ?></strong>
					</div>
					<div class="dnth-30d-sum-card">
						<span><?php esc_html_e( '30-Day Page & CPT Views', 'devnahian' ); ?></span>
						<strong><?php echo esc_html( number_format_i18n( $sum_30d_pg ) ); ?></strong>
					</div>
				</div>

				<?php if ( ! empty( $days30_rows ) ) : ?>
					<table class="wp-list-table widefat fixed striped">
						<thead>
							<tr>
								<th style="width:190px;"><?php esc_html_e( 'Date', 'devnahian' ); ?></th>
								<th><?php esc_html_e( 'Total Views (vs Prev Day)', 'devnahian' ); ?></th>
								<th><?php esc_html_e( 'Post Views (vs Prev Day)', 'devnahian' ); ?></th>
								<th><?php esc_html_e( 'Page & CPT Views (vs Prev Day)', 'devnahian' ); ?></th>
								<th style="width:140px;"><?php esc_html_e( 'Total % Change', 'devnahian' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $days30_rows as $d_item ) : ?>
								<?php
								$d_key    = (string) $d_item['date_key'];
								$d_ts     = strtotime( $d_key );
								$d_label  = false !== $d_ts
									? date_i18n( get_option( 'date_format' ), $d_ts )
									: $d_key;
								$is_today = ! empty( $d_item['is_today'] );
								$pct_val  = $d_item['pct_change'];
								$t_diff   = (int) $d_item['total_diff'];
								$pct_cls  = $t_diff > 0 ? 'is-up' : ( $t_diff < 0 ? 'is-down' : 'is-flat' );
								?>
								<tr>
									<td>
										<strong><?php echo esc_html( $d_label ); ?></strong>
										<?php if ( $is_today ) : ?>
											<span class="dnth-today-pill-tag"><?php esc_html_e( 'Today', 'devnahian' ); ?></span>
										<?php endif; ?>
										<div class="row-actions">
											<span class="description"><?php echo esc_html( $d_key ); ?></span>
										</div>
									</td>
									<td>
										<div class="dnth-day-metric">
											<span class="dnth-day-num"><?php echo esc_html( number_format_i18n( (int) $d_item['total_views'] ) ); ?></span>
											<?php echo wp_kses_post( devnahian_render_day_diff_badge( (int) $d_item['total_diff'] ) ); ?>
										</div>
									</td>
									<td>
										<div class="dnth-day-metric">
											<span class="dnth-day-num"><?php echo esc_html( number_format_i18n( (int) $d_item['post_views'] ) ); ?></span>
											<?php echo wp_kses_post( devnahian_render_day_diff_badge( (int) $d_item['post_diff'] ) ); ?>
										</div>
									</td>
									<td>
										<div class="dnth-day-metric">
											<span class="dnth-day-num"><?php echo esc_html( number_format_i18n( (int) $d_item['page_views'] ) ); ?></span>
											<?php echo wp_kses_post( devnahian_render_day_diff_badge( (int) $d_item['page_diff'] ) ); ?>
										</div>
									</td>
									<td>
										<?php if ( null === $pct_val ) : ?>
											<span class="dnth-day-delta is-flat">&#8212;</span>
										<?php else : ?>
											<?php
											$pct_prefix = (float) $pct_val > 0 ? '+' : '';
											$pct_sign   = (float) $pct_val > 0 ? '&#9650; ' : ( (float) $pct_val < 0 ? '&#9660; ' : '' );
											?>
											<span class="dnth-day-delta <?php echo esc_attr( $pct_cls ); ?>">
												<?php echo wp_kses_post( $pct_sign ); ?><?php echo esc_html( $pct_prefix . number_format_i18n( (float) $pct_val, 1 ) . '%' ); ?>
											</span>
										<?php endif; ?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php else : ?>
					<p><?php echo esc_html( $allowed_tabs['days30']['empty'] ); ?></p>
				<?php endif; ?>

			<?php elseif ( 'search_idx' === $active_period ) : ?>
				<div class="dnth-30d-summary">
					<div class="dnth-30d-sum-card">
						<span><?php esc_html_e( 'Google Traffic / Verified Indexed', 'devnahian' ); ?></span>
						<strong style="color:#15803d;"><?php echo esc_html( number_format_i18n( (int) ( $search_summary['verified'] ?? 0 ) ) ); ?></strong>
					</div>
					<div class="dnth-30d-sum-card">
						<span><?php esc_html_e( 'Search Ready (Eligible)', 'devnahian' ); ?></span>
						<strong style="color:#0369a1;"><?php echo esc_html( number_format_i18n( (int) ( $search_summary['ready'] ?? 0 ) ) ); ?></strong>
					</div>
					<div class="dnth-30d-sum-card">
						<span><?php esc_html_e( 'Thin Content (<300 Words)', 'devnahian' ); ?></span>
						<strong style="color:#b45309;"><?php echo esc_html( number_format_i18n( (int) ( $search_summary['thin'] ?? 0 ) ) ); ?></strong>
					</div>
					<div class="dnth-30d-sum-card">
						<span><?php esc_html_e( 'Blocked (noindex)', 'devnahian' ); ?></span>
						<strong style="color:#b91c1c;"><?php echo esc_html( number_format_i18n( (int) ( $search_summary['noindex'] ?? 0 ) ) ); ?></strong>
					</div>
				</div>

				<div class="dnth-lb-toolbar">
					<div class="dnth-lb-quick-filters">
						<?php
						$idx_tabs = array(
							'all'      => sprintf( __( 'All (%s)', 'devnahian' ), number_format_i18n( $total_posts ) ),
							'verified' => sprintf( __( 'Google Verified (%s)', 'devnahian' ), number_format_i18n( (int) ( $search_summary['verified'] ?? 0 ) ) ),
							'ready'    => sprintf( __( 'Search Ready (%s)', 'devnahian' ), number_format_i18n( (int) ( $search_summary['ready'] ?? 0 ) ) ),
							'thin'     => sprintf( __( 'Thin Content (%s)', 'devnahian' ), number_format_i18n( (int) ( $search_summary['thin'] ?? 0 ) ) ),
							'noindex'  => sprintf( __( 'noindex Blocked (%s)', 'devnahian' ), number_format_i18n( (int) ( $search_summary['noindex'] ?? 0 ) ) ),
						);
						foreach ( $idx_tabs as $ik => $ilabel ) :
							$iurl = add_query_arg(
								array(
									'period'    => 'search_idx',
									'idx_state' => $ik,
									's'         => $search_query,
									'paged'     => 1,
								),
								$base_url
							);
							?>
							<a href="<?php echo esc_url( $iurl ); ?>" class="dnth-lb-filter-chip <?php echo $idx_filter === $ik ? 'is-active' : ''; ?>">
								<?php echo esc_html( $ilabel ); ?>
							</a>
						<?php endforeach; ?>

						<form method="get" action="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>" class="dnth-lb-cat-form">
							<input type="hidden" name="page" value="devnahian-post-analytics" />
							<input type="hidden" name="period" value="search_idx" />
							<input type="hidden" name="idx_state" value="<?php echo esc_attr( $idx_filter ); ?>" />
							<input
								type="search"
								name="s"
								class="dnth-lb-search-input"
								value="<?php echo esc_attr( $search_query ); ?>"
								placeholder="<?php esc_attr_e( 'Search post title or ID...', 'devnahian' ); ?>"
							/>
							<button type="submit" class="button dnth-lb-search-btn"><?php esc_html_e( 'Search', 'devnahian' ); ?></button>
							<?php if ( '' !== $search_query ) : ?>
								<a href="<?php echo esc_url( add_query_arg( array( 'period' => 'search_idx', 'idx_state' => $idx_filter, 's' => '', 'paged' => 1 ), $base_url ) ); ?>" class="dnth-lb-clear-btn">
									<?php esc_html_e( 'Clear', 'devnahian' ); ?>
								</a>
							<?php endif; ?>
						</form>
					</div>
				</div>

				<?php if ( ! empty( $paged_leader ) ) : ?>
					<table class="wp-list-table widefat fixed striped">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Post Title', 'devnahian' ); ?></th>
								<th style="width:215px;"><?php esc_html_e( 'Google & Index Status', 'devnahian' ); ?></th>
								<th style="width:145px;"><?php esc_html_e( 'Google Search Hits', 'devnahian' ); ?></th>
								<th style="width:240px;"><?php esc_html_e( 'Verify / Action', 'devnahian' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $paged_leader as $s_row ) : ?>
								<?php
								$spid       = (int) $s_row['id'];
								$s_state    = (string) ( $s_row['index_state'] ?? 'ready' );
								$g_hits     = (int) ( $s_row['google_hits'] ?? 0 );
								$m_idx      = ! empty( $s_row['manual_indexed'] );
								$edit_url   = (string) get_edit_post_link( $spid );
								$view_url   = (string) get_permalink( $spid );
								$google_url = 'https://www.google.com/search?q=' . rawurlencode( 'site:' . $view_url );
								$toggle_url = wp_nonce_url(
									add_query_arg(
										array(
											'period'            => 'search_idx',
											'idx_state'         => $idx_filter,
											's'                 => $search_query,
											'paged'             => $current_page,
											'dnth_toggle_index' => $spid,
										),
										$base_url
									),
									'dnth_toggle_index_' . $spid
								);
								?>
								<tr>
									<td>
										<strong>
											<?php if ( '' !== $edit_url ) : ?>
												<a href="<?php echo esc_url( $edit_url ); ?>"><?php echo esc_html( (string) $s_row['title'] ); ?></a>
											<?php else : ?>
												<?php echo esc_html( (string) $s_row['title'] ); ?>
											<?php endif; ?>
										</strong>
										<div class="row-actions">
											<span class="description"><?php echo esc_html( $view_url ); ?></span>
										</div>
									</td>
									<td>
										<?php if ( 'verified' === $s_state ) : ?>
											<span class="dnth-idx-badge is-verified">
												&#10003; <?php echo $g_hits > 0 ? esc_html__( 'Indexed (Google Traffic)', 'devnahian' ) : esc_html__( 'Indexed (Verified)', 'devnahian' ); ?>
											</span>
										<?php elseif ( 'noindex' === $s_state ) : ?>
											<span class="dnth-idx-badge is-noindex">
												&#10005; <?php esc_html_e( 'Blocked (noindex)', 'devnahian' ); ?>
											</span>
										<?php elseif ( 'thin' === $s_state ) : ?>
											<span class="dnth-idx-badge is-thin">
												&#9888; <?php esc_html_e( 'Thin Content (<300w)', 'devnahian' ); ?>
											</span>
										<?php else : ?>
											<span class="dnth-idx-badge is-ready">
												&#9679; <?php esc_html_e( 'Search Ready', 'devnahian' ); ?>
											</span>
										<?php endif; ?>
									</td>
									<td>
										<strong><?php echo esc_html( number_format_i18n( $g_hits ) ); ?></strong>
										<span class="description"> <?php esc_html_e( 'clicks', 'devnahian' ); ?></span>
									</td>
									<td>
										<div class="dnth-idx-actions">
											<a href="<?php echo esc_url( $google_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-google-check-btn">
												<?php esc_html_e( 'Check in Google', 'devnahian' ); ?> &nearr;
											</a>
											<a href="<?php echo esc_url( $toggle_url ); ?>" class="dnth-mark-idx-btn">
												<?php echo $m_idx ? esc_html__( 'Unmark', 'devnahian' ) : esc_html__( 'Mark Indexed', 'devnahian' ); ?>
											</a>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>

					<?php if ( $total_pages > 1 ) : ?>
						<?php
						$window_radius = 2;
						$start_page    = max( 1, $current_page - $window_radius );
						$end_page      = min( $total_pages, $current_page + $window_radius );
						?>
						<div class="dnth-lb-pagination">
							<span class="description">
								<?php
								$from_item = $offset + 1;
								$to_item   = min( $total_lb_items, $offset + $per_page );
								printf(
									esc_html__( 'Showing %1$s–%2$s of %3$s', 'devnahian' ),
									esc_html( number_format_i18n( $from_item ) ),
									esc_html( number_format_i18n( $to_item ) ),
									esc_html( number_format_i18n( $total_lb_items ) )
								);
								?>
							</span>
							<div class="dnth-lb-page-links">
								<?php for ( $p = $start_page; $p <= $end_page; $p++ ) : ?>
									<a
										href="<?php echo esc_url( add_query_arg( 'paged', $p, $idx_filter_base ) ); ?>"
										class="dnth-lb-page-btn <?php echo $p === $current_page ? 'is-current' : ''; ?>"
									>
										<?php echo esc_html( number_format_i18n( $p ) ); ?>
									</a>
								<?php endfor; ?>
							</div>
						</div>
					<?php endif; ?>
				<?php else : ?>
					<p><?php echo esc_html( $allowed_tabs['search_idx']['empty'] ); ?></p>
				<?php endif; ?>

			<?php else : ?>
				<p><?php echo esc_html( $allowed_tabs[ $active_period ]['empty'] ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}