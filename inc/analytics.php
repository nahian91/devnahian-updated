<?php
/**
 * Today's Total Views (Top), Post Milestones, Period Cards,
 * and Leaderboard (Views DESC, /10 Content Quality Rating, Last Updated) under Posts -> Analytics.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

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
 * Define supported milestone thresholds.
 *
 * @return array<int,int>
 */
function devnahian_get_analytics_milestones() {
	return array(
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
 * Track total post views, today's total views, and 35-day per-post daily view history.
 */
function devnahian_track_daily_post_views() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || is_preview() || ! is_singular( 'post' ) ) {
		return;
	}

	if ( current_user_can( 'edit_posts' ) ) {
		return;
	}

	$post_id = (int) get_queried_object_id();
	if ( $post_id <= 0 || 'publish' !== get_post_status( $post_id ) ) {
		return;
	}

	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	if ( '' === trim( $ua ) || preg_match( '/(bot|crawl|spider|slurp|curl|wget|python|http-client)/i', $ua ) ) {
		return;
	}

	$total_views = absint( get_post_meta( $post_id, '_dnth_post_views', true ) ) + 1;
	update_post_meta( $post_id, '_dnth_post_views', $total_views );

	$today_date = wp_date( 'Y-m-d' );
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

	$cutoff_ts = strtotime( '-35 days', current_time( 'timestamp' ) );
	foreach ( array_keys( $history ) as $log_date ) {
		$log_ts = strtotime( (string) $log_date );
		if ( false !== $log_ts && $log_ts < $cutoff_ts ) {
			unset( $history[ $log_date ] );
		}
	}

	update_option( 'dnth_daily_post_view_log', $history, false );
	delete_transient( 'dnth_admin_post_analytics_v3' );
}
add_action( 'template_redirect', 'devnahian_track_daily_post_views', 25 );

/**
 * Retrieve today's total post views count.
 *
 * @return array{date:string,views:int}
 */
function devnahian_get_today_post_views_summary() {
	$today_date = wp_date( 'Y-m-d' );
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
 * Aggregate per-post views for a date window (offset 0 = ending today, length N days).
 *
 * @param int $days        Number of days in window (1, 7, or 15).
 * @param int $offset_days Days back to shift window end.
 * @return array<int,int> Map of post_id => view_count.
 */
function devnahian_get_window_post_views( $days, $offset_days = 0 ) {
	$days        = max( 1, (int) $days );
	$offset_days = max( 0, (int) $offset_days );
	$history     = get_option( 'dnth_daily_post_view_log', array() );
	if ( ! is_array( $history ) ) {
		$history = array();
	}

	$today_str = wp_date( 'Y-m-d' );
	$today_opt = get_option( 'dnth_today_post_views', array() );
	if ( is_array( $today_opt ) && ( $today_opt['date'] ?? '' ) === $today_str && ! empty( $today_opt['post_ids'] ) && is_array( $today_opt['post_ids'] ) ) {
		if ( empty( $history[ $today_str ] ) ) {
			$history[ $today_str ] = $today_opt['post_ids'];
		}
	}

	$now_ts = current_time( 'timestamp' );
	$totals = array();

	for ( $i = 0; $i < $days; $i++ ) {
		$day_offset = $offset_days + $i;
		$date_key   = wp_date( 'Y-m-d', strtotime( '-' . $day_offset . ' days', $now_ts ) );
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
 * Format a single post card payload with positive/negative delta vs previous window.
 *
 * @param int $pid        Post ID.
 * @param int $curr_views Current window views.
 * @param int $prev_views Previous window views.
 * @return array<string,mixed>|null
 */
function devnahian_build_analytics_post_card( $pid, $curr_views, $prev_views ) {
	$post_obj = get_post( (int) $pid );
	if ( ! $post_obj || 'post' !== $post_obj->post_type || 'publish' !== $post_obj->post_status ) {
		return null;
	}

	$curr_views = absint( $curr_views );
	$prev_views = absint( $prev_views );
	$diff       = $curr_views - $prev_views;

	if ( $prev_views > 0 ) {
		$pct = ( ( $curr_views - $prev_views ) / $prev_views ) * 100;
	} else {
		$pct = $curr_views > 0 ? 100.0 : 0.0;
	}

	if ( $diff > 0 ) {
		$trend      = 'up';
		$diff_label = '+' . number_format_i18n( $diff ) . ' (+' . number_format_i18n( abs( $pct ), 0 ) . '%)';
	} elseif ( $diff < 0 ) {
		$trend      = 'down';
		$diff_label = '-' . number_format_i18n( abs( $diff ) ) . ' (-' . number_format_i18n( abs( $pct ), 0 ) . '%)';
	} else {
		$trend      = 'flat';
		$diff_label = '0 (0%)';
	}

	return array(
		'id'         => (int) $pid,
		'title'      => '' !== trim( (string) $post_obj->post_title ) ? (string) $post_obj->post_title : __( '(No Title)', 'devnahian' ),
		'views'      => $curr_views,
		'prev_views' => $prev_views,
		'diff'       => $diff,
		'diff_label' => $diff_label,
		'trend'      => $trend,
		'edit_url'   => (string) get_edit_post_link( (int) $pid ),
		'view_url'   => (string) get_permalink( (int) $pid ),
		'date'       => get_the_date( '', (int) $pid ),
	);
}

/**
 * Get all posts that crossed at least $min_daily_views today (Overview tab).
 *
 * @param int $min_daily_views Minimum views required today (default 20).
 * @return array<int,array<string,mixed>>
 */
function devnahian_get_today_crossing_posts( $min_daily_views = 20 ) {
	$min_daily_views = max( 1, (int) $min_daily_views );
	$today_map       = devnahian_get_window_post_views( 1, 0 );
	$yesterday_map   = devnahian_get_window_post_views( 1, 1 );

	if ( empty( $today_map ) ) {
		return array();
	}

	arsort( $today_map );
	$cards = array();

	foreach ( $today_map as $pid => $curr_views ) {
		if ( (int) $curr_views < $min_daily_views ) {
			continue;
		}
		$card = devnahian_build_analytics_post_card( (int) $pid, (int) $curr_views, (int) ( $yesterday_map[ $pid ] ?? 0 ) );
		if ( null !== $card ) {
			$cards[] = $card;
		}
	}

	return $cards;
}

/**
 * Build Top 20 post cards for a multi-day period (7 or 15 days) with positive/negative delta.
 *
 * @param int $days Window length in days (7 or 15).
 * @return array<int,array<string,mixed>>
 */
function devnahian_get_top_posts_for_period( $days ) {
	$current_map  = devnahian_get_window_post_views( $days, 0 );
	$previous_map = devnahian_get_window_post_views( $days, $days );

	if ( empty( $current_map ) ) {
		return array();
	}

	arsort( $current_map );
	$top_slice = array_slice( $current_map, 0, 20, true );
	$cards     = array();

	foreach ( $top_slice as $pid => $curr_views ) {
		$card = devnahian_build_analytics_post_card( (int) $pid, (int) $curr_views, (int) ( $previous_map[ $pid ] ?? 0 ) );
		if ( null !== $card ) {
			$cards[] = $card;
		}
	}

	return $cards;
}

/**
 * Compute a 0.0 - 10.0 content quality & user-friendliness rating and feedback label.
 *
 * @param string $title      Post title.
 * @param string $content    Post content.
 * @param string $excerpt    Post excerpt.
 * @param int    $reactions  Total emoji reactions.
 * @param bool   $has_thumb  Whether featured image is present.
 * @return array{score:float,label:string,tone:string}
 */
function devnahian_evaluate_post_content_quality( $title, $content, $excerpt, $reactions, $has_thumb ) {
	$plain_text = trim( wp_strip_all_tags( strip_shortcodes( (string) $content ) ) );
	$words      = '' !== $plain_text ? preg_split( '/\s+/u', $plain_text ) : array();
	$word_count = is_array( $words ) ? count( $words ) : 0;
	$title_len  = mb_strlen( trim( wp_strip_all_tags( (string) $title ) ) );

	$points = 4.0;

	// Title readability check.
	if ( $title_len >= 20 && $title_len <= 85 ) {
		$points += 1.0;
	} elseif ( $title_len > 0 ) {
		$points += 0.5;
	}

	// Content depth & readability check.
	if ( $word_count >= 500 ) {
		$points += 2.2;
	} elseif ( $word_count >= 220 ) {
		$points += 1.6;
	} elseif ( $word_count >= 80 ) {
		$points += 1.0;
	} elseif ( $word_count > 0 ) {
		$points += 0.4;
	}

	// Excerpt / summary clarity & visual media.
	if ( '' !== trim( (string) $excerpt ) ) {
		$points += 0.8;
	}
	if ( $has_thumb ) {
		$points += 0.7;
	}

	// Reader reaction signal.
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
 * Fetch all published posts ordered by views DESC, along with milestone counts.
 *
 * @return array{total_posts:int,counts:array<int,int>,leaderboard:array<int,array<string,mixed>>}
 */
function devnahian_get_posts_analytics_bundle() {
	global $wpdb;

	$cache_key = 'dnth_admin_post_analytics_v3';
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) && isset( $cached['counts'], $cached['leaderboard'] ) ) {
		return $cached;
	}

	$milestones = devnahian_get_analytics_milestones();
	$counts     = array();
	foreach ( $milestones as $ms ) {
		$counts[ $ms ] = 0;
	}

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
	$rows = $wpdb->get_results(
		"SELECT
			p.ID,
			p.post_title,
			p.post_content,
			p.post_excerpt,
			p.post_modified,
			COALESCE( SUM( CASE WHEN pm.meta_key IN ( '_dnth_emoji_love', '_dnth_emoji_fire', '_dnth_emoji_clap', '_dnth_emoji_bulb', '_dnth_emoji_meh' ) THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS reaction_total,
			COALESCE( MAX( CASE WHEN pm.meta_key IN ( '_dnth_post_views', 'post_views_count', 'views' ) THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS view_total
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
				'views'
			)
		WHERE p.post_type = 'post'
			AND p.post_status = 'publish'
		GROUP BY p.ID, p.post_title, p.post_content, p.post_excerpt, p.post_modified
		ORDER BY view_total DESC, reaction_total DESC, p.post_modified DESC"
	);

	$total_posts = 0;
	$leaderboard = array();

	if ( is_array( $rows ) ) {
		$total_posts = count( $rows );

		foreach ( $rows as $row ) {
			$pid       = absint( $row->ID );
			$reactions = absint( $row->reaction_total );
			$views     = absint( $row->view_total );
			$score     = $views + $reactions;

			foreach ( $milestones as $ms ) {
				if ( $score >= $ms ) {
					++$counts[ $ms ];
				}
			}

			$quality = devnahian_evaluate_post_content_quality(
				(string) $row->post_title,
				(string) $row->post_content,
				(string) $row->post_excerpt,
				$reactions,
				has_post_thumbnail( $pid )
			);

			$leaderboard[] = array(
				'id'               => $pid,
				'title'            => '' !== trim( (string) $row->post_title ) ? (string) $row->post_title : __( '(No Title)', 'devnahian' ),
				'views'            => $views,
				'quality_score'    => $quality['score'],
				'quality_label'    => $quality['label'],
				'quality_tone'     => $quality['tone'],
				'last_updated_raw' => (string) $row->post_modified,
				'edit_url'         => (string) get_edit_post_link( $pid ),
				'view_url'         => (string) get_permalink( $pid ),
			);
		}
	}

	usort(
		$leaderboard,
		function ( $a, $b ) {
			return ( (int) $b['views'] ) <=> ( (int) $a['views'] );
		}
	);

	$bundle = array(
		'total_posts' => $total_posts,
		'counts'      => $counts,
		'leaderboard' => $leaderboard,
	);

	set_transient( $cache_key, $bundle, 5 * MINUTE_IN_SECONDS );
	return $bundle;
}

/**
 * Flush analytics cache when post or reaction updates.
 */
function devnahian_flush_post_analytics_cache() {
	delete_transient( 'dnth_admin_post_analytics_v3' );
}
add_action( 'save_post_post', 'devnahian_flush_post_analytics_cache' );
add_action( 'wp_ajax_dnth_rate_post', 'devnahian_flush_post_analytics_cache', 1 );
add_action( 'wp_ajax_nopriv_dnth_rate_post', 'devnahian_flush_post_analytics_cache', 1 );

/**
 * Render Posts -> Analytics admin page.
 */
function devnahian_render_post_analytics_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'devnahian' ) );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only cache refresh flag.
	if ( isset( $_GET['dnth_refresh'] ) && 1 === absint( wp_unslash( $_GET['dnth_refresh'] ) ) ) {
		devnahian_flush_post_analytics_cache();
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only tab parameter.
	$active_period = isset( $_GET['period'] ) ? sanitize_key( wp_unslash( $_GET['period'] ) ) : 'overview';
	$allowed_tabs  = array(
		'overview'    => array(
			'label'   => __( 'Overview (20+ Views Today)', 'devnahian' ),
			'compare' => __( 'Posts with 20+ views today • vs. Yesterday', 'devnahian' ),
			'empty'   => __( 'No posts have crossed 20 views today yet.', 'devnahian' ),
		),
		'7days'       => array(
			'label'   => __( 'Last 7 Days Top 20', 'devnahian' ),
			'compare' => __( 'Top 20 posts • vs. Previous 7 Days', 'devnahian' ),
			'empty'   => __( 'No post view data recorded for the last 7 days yet.', 'devnahian' ),
		),
		'15days'      => array(
			'label'   => __( 'Last 15 Days Top 20', 'devnahian' ),
			'compare' => __( 'Top 20 posts • vs. Previous 15 Days', 'devnahian' ),
			'empty'   => __( 'No post view data recorded for the last 15 days yet.', 'devnahian' ),
		),
		'leaderboard' => array(
			'label'   => __( 'Leaderboard', 'devnahian' ),
			'compare' => __( 'All published posts ordered by highest views first', 'devnahian' ),
			'empty'   => __( 'No published posts found.', 'devnahian' ),
		),
	);

	if ( ! isset( $allowed_tabs[ $active_period ] ) ) {
		$active_period = 'overview';
	}

	$milestones    = devnahian_get_analytics_milestones();
	$bundle        = devnahian_get_posts_analytics_bundle();
	$counts        = $bundle['counts'];
	$total_posts   = (int) $bundle['total_posts'];
	$leaderboard   = $bundle['leaderboard'];
	$today_summary = devnahian_get_today_post_views_summary();

	$period_cards = array();
	if ( 'overview' === $active_period ) {
		$period_cards = devnahian_get_today_crossing_posts( 20 );
	} elseif ( '7days' === $active_period ) {
		$period_cards = devnahian_get_top_posts_for_period( 7 );
	} elseif ( '15days' === $active_period ) {
		$period_cards = devnahian_get_top_posts_for_period( 15 );
	}

	$base_url    = admin_url( 'edit.php?page=devnahian-post-analytics' );
	$refresh_url = add_query_arg(
		array(
			'period'       => $active_period,
			'dnth_refresh' => 1,
		),
		$base_url
	);
	?>
	<div class="wrap dnth-analytics-wrap">
		<!-- 1. Today's Total Post Views at the Very Top (Only Total Views Today) -->
		<div class="dnth-today-card">
			<div class="dnth-today-copy">
				<span class="dnth-today-eyebrow">
					<span class="dnth-today-eyebrow-dot" aria-hidden="true"></span>
					<span><?php echo esc_html( wp_date( get_option( 'date_format' ) ) ); ?></span>
				</span>
				<h2><?php esc_html_e( "Today's Total Post Views", 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Total blog post views recorded today.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-today-stat">
				<strong><?php echo esc_html( number_format_i18n( (int) $today_summary['views'] ) ); ?></strong>
				<span><?php esc_html_e( 'Total Views Today', 'devnahian' ); ?></span>
			</div>
		</div>

		<div class="dnth-analytics-topbar">
			<div>
				<h1><?php esc_html_e( 'Post Milestones', 'devnahian' ); ?></h1>
				<p class="description">
					<?php
					printf(
						/* translators: %s: Total published posts count. */
						esc_html__( 'Milestone share across %s published posts.', 'devnahian' ),
						'<strong>' . esc_html( number_format_i18n( $total_posts ) ) . '</strong>'
					);
					?>
				</p>
			</div>
			<a href="<?php echo esc_url( $refresh_url ); ?>" class="button button-secondary">
				<?php esc_html_e( 'Refresh Numbers', 'devnahian' ); ?>
			</a>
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
				margin: 14px 0 26px;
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
				grid-template-columns: repeat(auto-fill, minmax(205px, 1fr));
				gap: 16px;
				margin-bottom: 30px;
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

			/* Bottom Tabs, Period Cards & Leaderboard Table */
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
			.dnth-top20-grid {
				display: grid;
				grid-template-columns: repeat(auto-fill, minmax(275px, 1fr));
				gap: 16px;
			}
			.dnth-top20-card {
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 14px;
				background: #f8fafc;
				border: 1px solid #e2e8f0;
				border-radius: 14px;
				padding: 18px;
				transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
			}
			.dnth-top20-card:hover {
				transform: translateY(-2px);
				background: #ffffff;
				border-color: #93c5fd;
				box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
			}
			.dnth-top20-card-top {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 8px;
			}
			.dnth-top20-rank {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				padding: 3px 10px;
				border-radius: 999px;
				font-size: 12px;
				font-weight: 800;
				background: #0f172a;
				color: #ffffff;
			}
			.dnth-top20-delta {
				display: inline-flex;
				align-items: center;
				padding: 3px 10px;
				border-radius: 999px;
				font-size: 12px;
				font-weight: 700;
			}
			.dnth-top20-delta.is-up {
				background: #dcfce7;
				color: #15803d;
			}
			.dnth-top20-delta.is-down {
				background: #fee2e2;
				color: #b91c1c;
			}
			.dnth-top20-delta.is-flat {
				background: #e2e8f0;
				color: #475569;
			}
			.dnth-top20-title {
				margin: 0;
				font-size: 15px;
				font-weight: 700;
				line-height: 1.4;
				color: #0f172a;
			}
			.dnth-top20-title a {
				color: inherit;
				text-decoration: none;
			}
			.dnth-top20-title a:hover {
				color: #0284c7;
			}
			.dnth-top20-stats {
				display: flex;
				align-items: baseline;
				justify-content: space-between;
				gap: 10px;
				padding-top: 10px;
				border-top: 1px solid #e2e8f0;
			}
			.dnth-top20-views strong {
				font-size: 24px;
				font-weight: 800;
				color: #0284c7;
			}
			.dnth-top20-views span {
				font-size: 12px;
				color: #64748b;
				font-weight: 600;
				margin-left: 4px;
			}
			.dnth-top20-links {
				display: inline-flex;
				align-items: center;
				gap: 8px;
				font-size: 12px;
				font-weight: 600;
			}
			.dnth-top20-links a {
				text-decoration: none;
				color: #334155;
			}
			.dnth-top20-links a:hover {
				color: #0284c7;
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
		</style>

		<!-- Milestone Cards -->
		<div class="dnth-milestone-grid">
			<?php foreach ( $milestones as $ms ) : ?>
				<?php
				$post_count = isset( $counts[ $ms ] ) ? (int) $counts[ $ms ] : 0;
				$raw_pct    = $total_posts > 0 ? ( ( $post_count / $total_posts ) * 100 ) : 0;
				$clamped    = max( 0, min( 100, $raw_pct ) );
				$pct_label  = number_format_i18n( $clamped, $clamped > 0 && $clamped < 10 ? 1 : 0 ) . '%';
				$tier_class = $ms >= 500 ? 'is-high' : ( $ms >= 100 ? 'is-mid' : '' );
				?>
				<div class="dnth-milestone-card <?php echo esc_attr( $tier_class ); ?>">
					<div class="dnth-milestone-head">
						<span class="dnth-milestone-tier"><?php echo esc_html( number_format_i18n( $ms ) . '+' ); ?></span>
						<span class="dnth-milestone-pct"><?php echo esc_html( $pct_label ); ?></span>
					</div>

					<div class="dnth-milestone-body">
						<span class="dnth-milestone-number"><?php echo esc_html( number_format_i18n( $post_count ) ); ?></span>
						<span class="dnth-milestone-of">/ <?php echo esc_html( number_format_i18n( $total_posts ) ); ?></span>
					</div>

					<div class="dnth-milestone-progress-wrap">
						<div class="dnth-milestone-track" role="progressbar" aria-valuenow="<?php echo (int) round( $clamped ); ?>" aria-valuemin="0" aria-valuemax="100">
							<div class="dnth-milestone-fill" style="width:<?php echo esc_attr( number_format( $clamped, 2, '.', '' ) ); ?>%;"></div>
						</div>
						<span class="dnth-milestone-caption">
							<?php
							printf(
								/* translators: %s: Percentage of total published posts. */
								esc_html__( '%s of total published posts', 'devnahian' ),
								esc_html( $pct_label )
							);
							?>
						</span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<!-- Bottom Tabs: Overview (20+ Views Today), Last 7 Days Top 20, Last 15 Days Top 20, Leaderboard -->
		<div class="dnth-top-section">
			<div class="dnth-top-tabs-row">
				<div class="dnth-top-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Post Performance Tabs', 'devnahian' ); ?>">
					<?php foreach ( $allowed_tabs as $tab_key => $tab_info ) : ?>
						<?php
						$tab_url    = add_query_arg( 'period', $tab_key, $base_url );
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

			<?php if ( 'leaderboard' === $active_period ) : ?>
				<?php if ( ! empty( $leaderboard ) ) : ?>
					<table class="wp-list-table widefat fixed striped">
						<thead>
							<tr>
								<th style="width:65px;"><?php esc_html_e( 'Rank', 'devnahian' ); ?></th>
								<th><?php esc_html_e( 'Post Title', 'devnahian' ); ?></th>
								<th style="width:120px;"><?php esc_html_e( 'Views', 'devnahian' ); ?></th>
								<th style="width:240px;"><?php esc_html_e( 'Content & UX Rating (/10)', 'devnahian' ); ?></th>
								<th style="width:180px;"><?php esc_html_e( 'Last Updated', 'devnahian' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $leaderboard as $idx => $lb_row ) : ?>
								<?php
								$tone = (string) $lb_row['quality_tone'];
								$badge_cls = 'is-mid';
								if ( 'good' === $tone ) {
									$badge_cls = 'is-good';
								} elseif ( 'low' === $tone ) {
									$badge_cls = 'is-low';
								}
								$updated_display = '' !== (string) $lb_row['last_updated_raw']
									? mysql2date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (string) $lb_row['last_updated_raw'] )
									: __( 'N/A', 'devnahian' );
								?>
								<tr>
									<td><strong>#<?php echo esc_html( number_format_i18n( $idx + 1 ) ); ?></strong></td>
									<td>
										<strong>
											<?php if ( '' !== (string) $lb_row['edit_url'] ) : ?>
												<a href="<?php echo esc_url( (string) $lb_row['edit_url'] ); ?>"><?php echo esc_html( (string) $lb_row['title'] ); ?></a>
											<?php else : ?>
												<?php echo esc_html( (string) $lb_row['title'] ); ?>
											<?php endif; ?>
										</strong>
										<?php if ( '' !== (string) $lb_row['view_url'] ) : ?>
											<div class="row-actions">
												<span class="view">
													<a href="<?php echo esc_url( (string) $lb_row['view_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Post', 'devnahian' ); ?></a>
												</span>
											</div>
										<?php endif; ?>
									</td>
									<td><strong><?php echo esc_html( number_format_i18n( (int) $lb_row['views'] ) ); ?></strong></td>
									<td>
										<div class="dnth-lb-rating-wrap">
											<span class="dnth-lb-score-badge <?php echo esc_attr( $badge_cls ); ?>">
												<?php echo esc_html( number_format_i18n( (float) $lb_row['quality_score'], 1 ) . ' / 10' ); ?>
											</span>
											<span class="dnth-lb-feedback"><?php echo esc_html( (string) $lb_row['quality_label'] ); ?></span>
										</div>
									</td>
									<td><?php echo esc_html( $updated_display ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				<?php else : ?>
					<p><?php echo esc_html( $allowed_tabs['leaderboard']['empty'] ); ?></p>
				<?php endif; ?>
			<?php elseif ( ! empty( $period_cards ) ) : ?>
				<div class="dnth-top20-grid">
					<?php foreach ( $period_cards as $idx => $p_card ) : ?>
						<?php
						$trend_class = 'is-flat';
						if ( 'up' === $p_card['trend'] ) {
							$trend_class = 'is-up';
						} elseif ( 'down' === $p_card['trend'] ) {
							$trend_class = 'is-down';
						}
						?>
						<article class="dnth-top20-card">
							<div class="dnth-top20-card-top">
								<span class="dnth-top20-rank">#<?php echo esc_html( number_format_i18n( $idx + 1 ) ); ?></span>
								<span class="dnth-top20-delta <?php echo esc_attr( $trend_class ); ?>">
									<?php echo esc_html( $p_card['diff_label'] ); ?>
								</span>
							</div>

							<h3 class="dnth-top20-title">
								<a href="<?php echo esc_url( $p_card['view_url'] ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo esc_html( $p_card['title'] ); ?>
								</a>
							</h3>

							<div class="dnth-top20-stats">
								<div class="dnth-top20-views">
									<strong><?php echo esc_html( number_format_i18n( (int) $p_card['views'] ) ); ?></strong>
									<span><?php esc_html_e( 'views', 'devnahian' ); ?></span>
								</div>

								<div class="dnth-top20-links">
									<?php if ( '' !== $p_card['edit_url'] ) : ?>
										<a href="<?php echo esc_url( $p_card['edit_url'] ); ?>"><?php esc_html_e( 'Edit', 'devnahian' ); ?></a>
									<?php endif; ?>
									<?php if ( '' !== $p_card['view_url'] ) : ?>
										<span>&bull;</span>
										<a href="<?php echo esc_url( $p_card['view_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View', 'devnahian' ); ?></a>
									<?php endif; ?>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p><?php echo esc_html( $allowed_tabs[ $active_period ]['empty'] ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
}