<?php
/**
 * Analytics Data Queries, Aggregations & Quality Evaluation
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_get_analytics_milestones' ) ) {
	/**
	 * Define supported milestone thresholds (0 = exact 0 views, others = N+).
	 *
	 * @return array<int,int>
	 */
	function devnahian_get_analytics_milestones() {
		return array(
			0, 5, 10, 20, 30, 40, 50, 60, 70, 80, 90,
			100, 200, 300, 400, 500, 600, 700, 800, 1000,
		);
	}
}

if ( ! function_exists( 'devnahian_is_allowed_page_or_cpt_id' ) ) {
	/**
	 * Check whether a given post ID belongs to an allowed CPT (excluding products/courses/lessons)
	 * or a Page assigned to a custom page template (_wp_page_template != 'default').
	 *
	 * @param int $post_id Post or Page ID.
	 * @return bool
	 */
	function devnahian_is_allowed_page_or_cpt_id( $post_id ) {
		$post_id = absint( $post_id );
		if ( $post_id <= 0 || 'publish' !== get_post_status( $post_id ) ) {
			return false;
		}

		$ptype = sanitize_key( (string) get_post_type( $post_id ) );
		if ( '' === $ptype || 'post' === $ptype ) {
			return false;
		}

		$allowed_types = function_exists( 'devnahian_get_tracked_page_and_cpt_types' )
			? devnahian_get_tracked_page_and_cpt_types()
			: array( 'page' );

		if ( ! in_array( $ptype, $allowed_types, true ) ) {
			return false;
		}

		if ( 'page' === $ptype ) {
			$tpl_slug = trim( (string) get_post_meta( $post_id, '_wp_page_template', true ) );
			if ( '' === $tpl_slug || 'default' === $tpl_slug ) {
				return false;
			}
		}

		return true;
	}
}

if ( ! function_exists( 'devnahian_get_today_post_views_summary' ) ) {
	/**
	 * Retrieve today's total post views and average active read duration in site timezone.
	 *
	 * @return array{date:string,views:int,avg_duration:int}
	 */
	function devnahian_get_today_post_views_summary() {
		$today_date = devnahian_analytics_date_key( 'now' );
		$daily_data = get_option( 'dnth_today_post_views', array() );

		if ( ! is_array( $daily_data ) || ( $daily_data['date'] ?? '' ) !== $today_date ) {
			return array(
				'date'         => $today_date,
				'views'        => 0,
				'avg_duration' => 0,
			);
		}

		$dur_sec  = absint( $daily_data['duration_sec'] ?? 0 );
		$dur_sess = absint( $daily_data['duration_sessions'] ?? 0 );
		$avg_dur  = $dur_sess > 0 ? (int) round( $dur_sec / $dur_sess ) : 0;

		return array(
			'date'         => $today_date,
			'views'        => absint( $daily_data['views'] ?? 0 ),
			'avg_duration' => $avg_dur,
		);
	}
}

if ( ! function_exists( 'devnahian_get_window_post_views' ) ) {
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
}

if ( ! function_exists( 'devnahian_get_last_30_days_comparison_rows' ) ) {
	/**
	 * Build last 30 days per-day breakdown for Total Views, Post Views, and Template Page/CPT Views.
	 *
	 * @return array<int,array<string,mixed>>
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

		$allowed_cache = array();
		$day_totals    = array();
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
				foreach ( $page_history[ $date_key ] as $pg_id => $cnt ) {
					$pg_id = absint( $pg_id );
					if ( ! isset( $allowed_cache[ $pg_id ] ) ) {
						$allowed_cache[ $pg_id ] = devnahian_is_allowed_page_or_cpt_id( $pg_id );
					}
					if ( $allowed_cache[ $pg_id ] ) {
						$pg_views += absint( $cnt );
					}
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
}

if ( ! function_exists( 'devnahian_get_leaderboard_period_map' ) ) {
	/**
	 * Get per-post view map for a selected Leaderboard period.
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
}

if ( ! function_exists( 'devnahian_get_page_views_rows' ) ) {
	/**
	 * Fetch published Custom Post Types (excluding products, LMS courses & lessons)
	 * and ONLY Pages that use a custom page template (_wp_page_template != 'default').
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
				COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_page_views' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS total_views,
				MAX( CASE WHEN pm.meta_key = '_wp_page_template' THEN pm.meta_value ELSE '' END ) AS page_template
			FROM {$wpdb->posts} p
			LEFT JOIN {$wpdb->postmeta} pm
				ON p.ID = pm.post_id
				AND pm.meta_key IN ( '_dnth_page_views', '_wp_page_template' )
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
				$tpl_slug  = trim( (string) ( $r->page_template ?? '' ) );

				// Include ONLY custom template pages when post_type is 'page'.
				if ( 'page' === $ptype_key && ( '' === $tpl_slug || 'default' === $tpl_slug ) ) {
					continue;
				}

				$pt_obj   = get_post_type_object( $ptype_key );
				$pt_label = ( $pt_obj && ! empty( $pt_obj->labels->singular_name ) )
					? (string) $pt_obj->labels->singular_name
					: strtoupper( $ptype_key );

				if ( 'page' === $ptype_key ) {
					$pt_label = __( 'Template Page', 'devnahian' );
				}

				$title = '' !== trim( (string) $r->post_title ) ? (string) $r->post_title : __( '(No Title)', 'devnahian' );

				$list[] = array(
					'id'          => $pid,
					'title'       => $title,
					'title_sort'  => strtolower( $title ),
					'post_type'   => $ptype_key,
					'type_label'  => $pt_label,
					'template'    => $tpl_slug,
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
}

if ( ! function_exists( 'devnahian_evaluate_post_content_quality_fast' ) ) {
	/**
	 * Fast 1.0 - 10.0 content quality & user-friendliness rating.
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
}

if ( ! function_exists( 'devnahian_is_updated_six_months_ago_or_more' ) ) {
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
}

if ( ! function_exists( 'devnahian_get_post_category_map_fast' ) ) {
	/**
	 * Fetch post -> category IDs map in a single query.
	 *
	 * @return array<int,array<int,int>>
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
}

if ( ! function_exists( 'devnahian_get_posts_analytics_bundle' ) ) {
	/**
	 * Fetch published posts analytics (including average active view duration) in a single lean SQL query.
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
				COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_total_duration' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS total_duration,
				COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_duration_sessions' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS duration_sessions,
				MAX( CASE WHEN pm.meta_key = '_thumbnail_id' AND pm.meta_value <> '' AND pm.meta_value <> '0' THEN 1 ELSE 0 END ) AS has_thumb,
				COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_google_search_hits' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS google_hits,
				COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_googlebot_crawls' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS googlebot_crawls,
				MAX( CASE WHEN pm.meta_key = '_dnth_googlebot_last_crawl' THEN pm.meta_value ELSE '' END ) AS googlebot_last,
				MAX( CASE WHEN pm.meta_key = '_dnth_last_google_visit' THEN pm.meta_value ELSE '' END ) AS google_visit_last,
				COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_auto_header_noindex' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS header_noindex,
				MAX( CASE WHEN pm.meta_key IN ( '_yoast_wpseo_meta-robots-noindex', '_aioseo_noindex' ) AND pm.meta_value = '1' THEN 1 ELSE 0 END ) AS is_noindex_flag,
				MAX( CASE WHEN pm.meta_key = 'rank_math_robots' AND pm.meta_value LIKE '%noindex%' THEN 1 ELSE 0 END ) AS is_rm_noindex
			FROM {$wpdb->posts} p
			LEFT JOIN {$wpdb->postmeta} pm
				ON p.ID = pm.post_id
				AND pm.meta_key IN (
					'_dnth_emoji_love', '_dnth_emoji_fire', '_dnth_emoji_clap', '_dnth_emoji_bulb', '_dnth_emoji_meh',
					'_dnth_post_views', 'post_views_count', 'views',
					'_dnth_total_duration', '_dnth_duration_sessions', '_thumbnail_id',
					'_dnth_google_search_hits', '_dnth_googlebot_crawls', '_dnth_googlebot_last_crawl',
					'_dnth_last_google_visit', '_dnth_auto_header_noindex',
					'_yoast_wpseo_meta-robots-noindex', '_aioseo_noindex', 'rank_math_robots'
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
			'indexed' => 0,
			'crawled' => 0,
			'ready'   => 0,
			'blocked' => 0,
		);

		$blog_public = ( '0' !== (string) get_option( 'blog_public', '1' ) );

		if ( is_array( $rows ) ) {
			$total_posts = count( $rows );

			foreach ( $rows as $row ) {
				$pid              = absint( $row->ID );
				$reactions        = absint( $row->reaction_total );
				$views            = absint( $row->view_total );
				$total_dur        = absint( $row->total_duration );
				$dur_sessions     = absint( $row->duration_sessions );
				$avg_duration     = $dur_sessions > 0 ? (int) round( $total_dur / $dur_sessions ) : 0;
				$score            = $views + $reactions;
				$today_v          = absint( $today_views_map[ $pid ] ?? 0 );
				$views_7d         = absint( $last7_views_map[ $pid ] ?? 0 );
				$prev_7d          = absint( $prev7_views_map[ $pid ] ?? 0 );
				$trend_7d         = $views_7d - $prev_7d;
				$prev_views       = max( 0, $views - $today_v );
				$prev_score       = max( 0, $score - $today_v );
				$content_len      = absint( $row->content_len );
				$has_excerpt      = ! empty( $row->has_excerpt );
				$has_thumb        = ! empty( $row->has_thumb );
				$google_hits      = absint( $row->google_hits );
				$googlebot_crawls = absint( $row->googlebot_crawls );
				$googlebot_last   = (string) ( $row->googlebot_last ?? '' );
				$google_visit_lst = (string) ( $row->google_visit_last ?? '' );
				$is_noindex       = ( ! $blog_public || ! empty( $row->is_noindex_flag ) || ! empty( $row->is_rm_noindex ) || ! empty( $row->header_noindex ) );
				$is_thin          = ( $content_len < 1500 );

				if ( $is_noindex ) {
					$index_state = 'blocked';
					++$search_summary['blocked'];
				} elseif ( $google_hits > 0 ) {
					$index_state = 'indexed';
					++$search_summary['indexed'];
				} elseif ( $googlebot_crawls > 0 ) {
					$index_state = 'crawled';
					++$search_summary['crawled'];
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
					'id'                => $pid,
					'title'             => $title_clean,
					'title_sort'        => strtolower( $title_clean ),
					'categories'        => isset( $cat_map[ $pid ] ) ? array_values( $cat_map[ $pid ] ) : array(),
					'views'             => $views,
					'today_views'       => $today_v,
					'views_7d'          => $views_7d,
					'trend_7d'          => $trend_7d,
					'avg_duration'      => $avg_duration,
					'duration_sessions' => $dur_sessions,
					'view_move'         => $view_move,
					'view_diff'         => $view_diff,
					'quality_score'     => $quality['score'],
					'quality_label'     => $quality['label'],
					'quality_tone'      => $quality['tone'],
					'last_updated_raw'  => $mod_raw,
					'last_updated_ts'   => false !== $mod_ts ? (int) $mod_ts : 0,
					'is_stale_6m'       => $is_stale,
					'google_hits'       => $google_hits,
					'googlebot_crawls'  => $googlebot_crawls,
					'googlebot_last'    => $googlebot_last,
					'google_visit_last' => $google_visit_lst,
					'is_noindex'        => $is_noindex,
					'is_thin'           => $is_thin,
					'index_state'       => $index_state,
				);
			}
		}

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

		// Update baseline snapshots once per day so rank/view movement persists throughout the day.
		$today_snap_key = devnahian_analytics_date_key( 'now' );
		$last_snap_date = (string) get_option( 'dnth_leaderboard_snapshot_date', '' );
		if ( $last_snap_date !== $today_snap_key ) {
			update_option( 'dnth_leaderboard_prev_rank', $next_rank_snapshot, false );
			update_option( 'dnth_leaderboard_prev_views', $next_snapshot, false );
			update_option( 'dnth_leaderboard_snapshot_date', $today_snap_key, false );
		}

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
}

if ( ! function_exists( 'devnahian_get_auto_index_status_bundle' ) ) {
	/**
	 * Fetch Auto Index Status rows and summary across Posts, Custom Template Pages, and allowed CPTs.
	 *
	 * @return array{total:int,summary:array{indexed:int,crawled:int,ready:int,blocked:int},rows:array<int,array<string,mixed>>}
	 */
	function devnahian_get_auto_index_status_bundle() {
		global $wpdb;

		$cache_key = DNTH_ANALYTICS_CACHE_KEY . '_idx_all';
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) && isset( $cached['summary'], $cached['rows'], $cached['total'] ) ) {
			return $cached;
		}

		$tracked_types = function_exists( 'devnahian_get_indexable_tracked_types' )
			? devnahian_get_indexable_tracked_types()
			: ( function_exists( 'devnahian_get_tracked_page_and_cpt_types' )
				? array_values( array_unique( array_merge( array( 'post' ), devnahian_get_tracked_page_and_cpt_types() ) ) )
				: array( 'post', 'page' ) );

		$placeholders = implode( ',', array_fill( 0, count( $tracked_types ), '%s' ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching,WordPress.DB.PreparedSQL.NotPrepared
		$raw_rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT
					p.ID,
					p.post_title,
					p.post_type,
					p.post_date,
					MAX( CASE WHEN pm.meta_key = '_wp_page_template' THEN pm.meta_value ELSE '' END ) AS page_template,
					COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_google_search_hits' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS google_hits,
					COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_googlebot_crawls' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS googlebot_crawls,
					MAX( CASE WHEN pm.meta_key = '_dnth_googlebot_last_crawl' THEN pm.meta_value ELSE '' END ) AS googlebot_last,
					MAX( CASE WHEN pm.meta_key = '_dnth_last_google_visit' THEN pm.meta_value ELSE '' END ) AS google_visit_last,
					COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_auto_http_code' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS auto_http_code,
					MAX( CASE WHEN pm.meta_key = '_dnth_auto_last_checked' THEN pm.meta_value ELSE '' END ) AS auto_last_checked,
					COALESCE( MAX( CASE WHEN pm.meta_key = '_dnth_auto_header_noindex' THEN CAST( pm.meta_value AS UNSIGNED ) ELSE 0 END ), 0 ) AS header_noindex,
					MAX( CASE WHEN pm.meta_key IN ( '_yoast_wpseo_meta-robots-noindex', '_aioseo_noindex' ) AND pm.meta_value = '1' THEN 1 ELSE 0 END ) AS is_noindex_flag,
					MAX( CASE WHEN pm.meta_key = 'rank_math_robots' AND pm.meta_value LIKE '%noindex%' THEN 1 ELSE 0 END ) AS is_rm_noindex
				FROM {$wpdb->posts} p
				LEFT JOIN {$wpdb->postmeta} pm
					ON p.ID = pm.post_id
					AND pm.meta_key IN (
						'_wp_page_template',
						'_dnth_google_search_hits', '_dnth_googlebot_crawls', '_dnth_googlebot_last_crawl',
						'_dnth_last_google_visit', '_dnth_auto_http_code', '_dnth_auto_last_checked',
						'_dnth_auto_header_noindex', '_yoast_wpseo_meta-robots-noindex', '_aioseo_noindex', 'rank_math_robots'
					)
				WHERE p.post_type IN ({$placeholders})
					AND p.post_status = 'publish'
				GROUP BY p.ID, p.post_title, p.post_type, p.post_date
				ORDER BY p.post_date DESC",
				...$tracked_types
			)
		);

		$blog_public = ( '0' !== (string) get_option( 'blog_public', '1' ) );
		$summary     = array(
			'indexed' => 0,
			'crawled' => 0,
			'ready'   => 0,
			'blocked' => 0,
		);
		$items       = array();

		if ( is_array( $raw_rows ) ) {
			foreach ( $raw_rows as $r ) {
				$pid       = absint( $r->ID );
				$ptype_key = sanitize_key( (string) $r->post_type );
				$tpl_slug  = trim( (string) ( $r->page_template ?? '' ) );

				// Include ONLY custom template pages when post_type is 'page'.
				if ( 'page' === $ptype_key && ( '' === $tpl_slug || 'default' === $tpl_slug ) ) {
					continue;
				}

				$pt_obj   = get_post_type_object( $ptype_key );
				$pt_label = ( $pt_obj && ! empty( $pt_obj->labels->singular_name ) )
					? (string) $pt_obj->labels->singular_name
					: strtoupper( $ptype_key );
				if ( 'page' === $ptype_key ) {
					$pt_label = __( 'Template Page', 'devnahian' );
				}

				$g_hits     = absint( $r->google_hits );
				$bot_crawls = absint( $r->googlebot_crawls );
				$http_code  = absint( $r->auto_http_code );
				$is_noindex = (
					! $blog_public ||
					! empty( $r->is_noindex_flag ) ||
					! empty( $r->is_rm_noindex ) ||
					! empty( $r->header_noindex ) ||
					( $http_code >= 400 )
				);

				if ( $is_noindex ) {
					$state = 'blocked';
					++$summary['blocked'];
				} elseif ( $g_hits > 0 ) {
					$state = 'indexed';
					++$summary['indexed'];
				} elseif ( $bot_crawls > 0 ) {
					$state = 'crawled';
					++$summary['crawled'];
				} else {
					$state = 'ready';
					++$summary['ready'];
				}

				$title_clean = '' !== trim( (string) $r->post_title ) ? (string) $r->post_title : __( '(No Title)', 'devnahian' );

				$items[] = array(
					'id'                => $pid,
					'title'             => $title_clean,
					'post_type'         => $ptype_key,
					'type_label'        => $pt_label,
					'index_state'       => $state,
					'google_hits'       => $g_hits,
					'google_visit_last' => (string) ( $r->google_visit_last ?? '' ),
					'googlebot_crawls'  => $bot_crawls,
					'googlebot_last'    => (string) ( $r->googlebot_last ?? '' ),
					'http_code'         => $http_code,
					'last_checked'      => (string) ( $r->auto_last_checked ?? '' ),
				);
			}
		}

		// Prioritize Indexed -> Crawled -> Ready -> Blocked.
		$order_weight = array(
			'indexed' => 1,
			'crawled' => 2,
			'ready'   => 3,
			'blocked' => 4,
		);
		usort(
			$items,
			function ( $a, $b ) use ( $order_weight ) {
				$wa = $order_weight[ $a['index_state'] ] ?? 9;
				$wb = $order_weight[ $b['index_state'] ] ?? 9;
				if ( $wa !== $wb ) {
					return $wa <=> $wb;
				}
				return ( (int) $b['google_hits'] + (int) $b['googlebot_crawls'] ) <=> ( (int) $a['google_hits'] + (int) $a['googlebot_crawls'] );
			}
		);

		$result = array(
			'total'   => count( $items ),
			'summary' => $summary,
			'rows'    => $items,
		);

		set_transient( $cache_key, $result, 5 * MINUTE_IN_SECONDS );
		return $result;
	}
}