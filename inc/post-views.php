<?php
/**
 * Post Views & Watch-Time Tracking
 *
 * Tracks unique daily views, total views, and average watch time,
 * and displays sortable metrics in the Posts list table and Dashboard widget.
 *
 * @package devnahian
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ==========================================================================
   1. CORE HELPER FUNCTIONS
   ========================================================================== */

if ( ! function_exists( 'infinity_get_user_ip' ) ) {
	/**
	 * Retrieve and validate the current visitor's IP address.
	 *
	 * @return string
	 */
	function infinity_get_user_ip() {
		$ip = '';

		if ( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CLIENT_IP'] ) );
		} elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
			$forwarded = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) );
			$parts     = explode( ',', $forwarded );
			$ip        = trim( $parts[0] );
		} elseif ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		}

		$validated_ip = filter_var( $ip, FILTER_VALIDATE_IP );

		return $validated_ip ? $validated_ip : '0.0.0.0';
	}
}

if ( ! function_exists( 'infinity_is_bot' ) ) {
	/**
	 * Detect common search engine and crawler bots via User-Agent.
	 *
	 * @return bool
	 */
	function infinity_is_bot() {
		$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] )
			? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) )
			: '';

		if ( empty( $user_agent ) ) {
			return false;
		}

		$bots = array( 'bot', 'crawl', 'slurp', 'spider', 'mediapartners', 'lighthouse' );
		foreach ( $bots as $bot ) {
			if ( false !== strpos( $user_agent, $bot ) ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'devnahian_format_watch_time' ) ) {
	/**
	 * Format seconds into HH:MM:SS or MM:SS.
	 *
	 * @param int|float $seconds Duration in seconds.
	 * @return string
	 */
	function devnahian_format_watch_time( $seconds ) {
		$seconds = (int) round( $seconds );
		$hours   = (int) floor( $seconds / 3600 );
		$minutes = (int) floor( ( $seconds % 3600 ) / 60 );
		$secs    = $seconds % 60;

		return $hours > 0
			? sprintf( '%02d:%02d:%02d', $hours, $minutes, $secs )
			: sprintf( '%02d:%02d', $minutes, $secs );
	}
}

if ( ! function_exists( 'devnahian_get_post_views' ) ) {
	/**
	 * Get total post views count.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function devnahian_get_post_views( $post_id ) {
		$count = (int) get_post_meta( $post_id, 'post_views_count', true );
		return $count ? $count : 0;
	}
}

if ( ! function_exists( 'devnahian_get_total_views_by_meta' ) ) {
	/**
	 * Sum all daily unique views stored in post meta.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function devnahian_get_total_views_by_meta( $post_id ) {
		$keys = get_post_custom_keys( $post_id );
		if ( ! $keys ) {
			return 0;
		}

		$total = 0;
		foreach ( $keys as $key ) {
			if ( 0 === strpos( $key, '_infinity_unique_views_' ) ) {
				$views = get_post_meta( $post_id, $key, true );
				if ( is_array( $views ) ) {
					$total += count( $views );
				}
			}
		}

		return $total;
	}
}

if ( ! function_exists( 'devnahian_get_total_views_by_date' ) ) {
	/**
	 * Sum cumulative unique views up to a given Y-m-d date.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $date    Date string (Y-m-d).
	 * @return int
	 */
	function devnahian_get_total_views_by_date( $post_id, $date ) {
		$keys = get_post_custom_keys( $post_id );
		if ( ! $keys ) {
			return 0;
		}

		$total = 0;
		foreach ( $keys as $key ) {
			if ( 0 === strpos( $key, '_infinity_unique_views_' ) ) {
				$key_date = str_replace( '_infinity_unique_views_', '', $key );
				if ( $key_date <= $date ) {
					$views = get_post_meta( $post_id, $key, true );
					if ( is_array( $views ) ) {
						$total += count( $views );
					}
				}
			}
		}

		return $total;
	}
}

if ( ! function_exists( 'devnahian_get_todays_views' ) ) {
	/**
	 * Get unique views count for today.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function devnahian_get_todays_views( $post_id ) {
		$today = wp_date( 'Y-m-d' );
		$views = get_post_meta( $post_id, '_infinity_unique_views_' . $today, true );

		return is_array( $views ) ? count( $views ) : 0;
	}
}

if ( ! function_exists( 'devnahian_get_yesterdays_views' ) ) {
	/**
	 * Get unique views count for yesterday.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function devnahian_get_yesterdays_views( $post_id ) {
		$yesterday = wp_date( 'Y-m-d', strtotime( '-1 day' ) );
		$views     = get_post_meta( $post_id, '_infinity_unique_views_' . $yesterday, true );

		return is_array( $views ) ? count( $views ) : 0;
	}
}

if ( ! function_exists( 'devnahian_get_last_7_days_views' ) ) {
	/**
	 * Get unique views count for the last 7 days on a single post.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function devnahian_get_last_7_days_views( $post_id ) {
		$total = 0;
		for ( $i = 0; $i < 7; $i++ ) {
			$date  = wp_date( 'Y-m-d', strtotime( "-{$i} days" ) );
			$views = get_post_meta( $post_id, '_infinity_unique_views_' . $date, true );
			if ( is_array( $views ) ) {
				$total += count( $views );
			}
		}

		return $total;
	}
}

if ( ! function_exists( 'devnahian_sync_post_sortable_view_meta' ) ) {
	/**
	 * Sync numeric view meta keys on a post so WP_List_Table SQL sorting works accurately.
	 *
	 * @param int $post_id Post ID.
	 */
	function devnahian_sync_post_sortable_view_meta( $post_id ) {
		$today_count = devnahian_get_todays_views( $post_id );
		$week_count  = devnahian_get_last_7_days_views( $post_id );

		update_post_meta( $post_id, '_infinity_today_views_count', $today_count );
		update_post_meta( $post_id, '_infinity_7days_views_count', $week_count );

		if ( '' === get_post_meta( $post_id, 'post_views_count', true ) ) {
			update_post_meta( $post_id, 'post_views_count', devnahian_get_total_views_by_meta( $post_id ) );
		}
	}
}

if ( ! function_exists( 'devnahian_get_post_avg_watch_time' ) ) {
	/**
	 * Calculate average watch time in seconds for a post on a given date.
	 *
	 * @param int    $post_id Post ID.
	 * @param string $date    Optional. Date string (Y-m-d). Defaults to today.
	 * @return int
	 */
	function devnahian_get_post_avg_watch_time( $post_id, $date = '' ) {
		$date     = $date ? $date : wp_date( 'Y-m-d' );
		$watchers = get_post_meta( $post_id, '_infinity_watch_time_' . $date, true );

		if ( ! is_array( $watchers ) || empty( $watchers ) ) {
			return 0;
		}

		$total  = array_sum( $watchers );
		$unique = count( $watchers );

		return $unique ? (int) round( $total / $unique ) : 0;
	}
}

if ( ! function_exists( 'devnahian_get_site_views_summary' ) ) {
	/**
	 * Calculate site-wide Today Total, Yesterday Total, Last 7 Days Total, and Avg Watch Time.
	 *
	 * Cached for 5 minutes via transient for fast admin loads.
	 *
	 * @return array
	 */
	function devnahian_get_site_views_summary() {
		$cache_key = 'devnahian_site_views_summary';
		$summary   = get_transient( $cache_key );

		if ( false !== $summary && is_array( $summary ) ) {
			return $summary;
		}

		$today       = wp_date( 'Y-m-d' );
		$yesterday   = wp_date( 'Y-m-d', strtotime( '-1 day' ) );
		$today_total = 0;
		$yest_total  = 0;
		$week_total  = 0;
		$watch_total = 0;

		$post_ids = get_posts(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 500,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);

		foreach ( $post_ids as $pid ) {
			$t_views      = get_post_meta( $pid, '_infinity_unique_views_' . $today, true );
			$today_total += is_array( $t_views ) ? count( $t_views ) : 0;

			$y_views     = get_post_meta( $pid, '_infinity_unique_views_' . $yesterday, true );
			$yest_total += is_array( $y_views ) ? count( $y_views ) : 0;

			$watch_meta = get_post_meta( $pid, '_infinity_watch_time_' . $today, true );
			if ( is_array( $watch_meta ) ) {
				foreach ( $watch_meta as $sec ) {
					$watch_total += min( absint( $sec ), 3600 );
				}
			}

			for ( $i = 0; $i < 7; $i++ ) {
				$date        = wp_date( 'Y-m-d', strtotime( "-{$i} days" ) );
				$d_views     = get_post_meta( $pid, '_infinity_unique_views_' . $date, true );
				$week_total += is_array( $d_views ) ? count( $d_views ) : 0;
			}
		}

		$avg_watch = $today_total ? (int) round( $watch_total / $today_total ) : 0;

		$summary = array(
			'today_total' => $today_total,
			'yest_total'  => $yest_total,
			'week_total'  => $week_total,
			'avg_watch'   => $avg_watch,
		);

		set_transient( $cache_key, $summary, 5 * MINUTE_IN_SECONDS );

		return $summary;
	}
}

/* ==========================================================================
   2. TRACKING & DATA COLLECTION
   ========================================================================== */

if ( ! function_exists( 'infinity_track_unique_post_views' ) ) {
	/**
	 * Track unique daily post views using IP and cookie deduplication.
	 */
	function infinity_track_unique_post_views() {
		if ( ! is_single() || infinity_is_bot() ) {
			return;
		}

		$post_id = get_queried_object_id();
		if ( ! $post_id ) {
			return;
		}

		$today       = wp_date( 'Y-m-d' );
		$meta_key    = '_infinity_unique_views_' . $today;
		$user_ip     = infinity_get_user_ip();
		$cookie_name = 'infinity_post_' . $post_id;

		$viewers = get_post_meta( $post_id, $meta_key, true );
		if ( ! is_array( $viewers ) ) {
			$viewers = array();
		}

		$ips = array_column( $viewers, 'ip' );
		if ( ! in_array( $user_ip, $ips, true ) && ! isset( $_COOKIE[ $cookie_name ] ) ) {
			$viewers[] = array(
				'ip'   => $user_ip,
				'time' => wp_date( 'Y-m-d H:i:s' ),
			);
			update_post_meta( $post_id, $meta_key, $viewers );
			devnahian_sync_post_sortable_view_meta( $post_id );

			$end_of_day = strtotime( 'tomorrow' ) - 1;
			setcookie( $cookie_name, 'true', $end_of_day, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
			$_COOKIE[ $cookie_name ] = 'true';
		}
	}
}
add_action( 'template_redirect', 'infinity_track_unique_post_views', 20 );

if ( ! function_exists( 'infinity_track_total_post_views' ) ) {
	/**
	 * Increment total post views counter with a 1-hour cookie cooldown.
	 */
	function infinity_track_total_post_views() {
		if ( ! is_single() || infinity_is_bot() ) {
			return;
		}

		$post_id = get_queried_object_id();
		if ( ! $post_id ) {
			return;
		}

		$cookie_name = 'viewed_post_' . $post_id;

		if ( ! isset( $_COOKIE[ $cookie_name ] ) ) {
			$count_key = 'post_views_count';
			$count     = (int) get_post_meta( $post_id, $count_key, true );
			update_post_meta( $post_id, $count_key, $count + 1 );

			setcookie( $cookie_name, 'true', time() + HOUR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
			$_COOKIE[ $cookie_name ] = 'true';
		}
	}
}
add_action( 'template_redirect', 'infinity_track_total_post_views', 20 );

if ( ! function_exists( 'infinity_enqueue_watchtime_script' ) ) {
	/**
	 * Output sendBeacon watch-time tracker script in footer on single posts.
	 */
	function infinity_enqueue_watchtime_script() {
		if ( ! is_single() || infinity_is_bot() ) {
			return;
		}

		$post_id = get_queried_object_id();
		if ( ! $post_id ) {
			return;
		}

		$nonce = wp_create_nonce( 'infinity_watchtime_nonce' );
		?>
		<script>
		(function() {
			var startTime = Date.now();
			window.addEventListener( 'beforeunload', function() {
				try {
					var watchTime = Math.floor( ( Date.now() - startTime ) / 1000 );
					var data = new URLSearchParams();
					data.append( 'action', 'infinity_save_watchtime' );
					data.append( 'post_id', '<?php echo absint( $post_id ); ?>' );
					data.append( 'watch_time', watchTime );
					data.append( 'security', '<?php echo esc_js( $nonce ); ?>' );

					navigator.sendBeacon( '<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', data );
				} catch ( e ) {}
			} );
		})();
		</script>
		<?php
	}
}
add_action( 'wp_footer', 'infinity_enqueue_watchtime_script' );

if ( ! function_exists( 'infinity_save_watchtime_ajax' ) ) {
	/**
	 * Handle AJAX watch-time tracking payload.
	 */
	function infinity_save_watchtime_ajax() {
		check_ajax_referer( 'infinity_watchtime_nonce', 'security' );

		$post_id    = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
		$watch_time = isset( $_POST['watch_time'] ) ? absint( $_POST['watch_time'] ) : 0;

		if ( ! $post_id || $watch_time <= 0 || infinity_is_bot() ) {
			wp_send_json_error( 'invalid' );
		}

		$max_daily_watch = 3600;
		$today           = wp_date( 'Y-m-d' );
		$watch_key       = '_infinity_watch_time_' . $today;

		$watchers = get_post_meta( $post_id, $watch_key, true );
		if ( ! is_array( $watchers ) ) {
			$watchers = array();
		}

		$user_ip              = infinity_get_user_ip();
		$current              = isset( $watchers[ $user_ip ] ) ? absint( $watchers[ $user_ip ] ) : 0;
		$watchers[ $user_ip ] = min( $current + $watch_time, $max_daily_watch );

		update_post_meta( $post_id, $watch_key, $watchers );

		wp_send_json_success();
	}
}
add_action( 'wp_ajax_infinity_save_watchtime', 'infinity_save_watchtime_ajax' );
add_action( 'wp_ajax_nopriv_infinity_save_watchtime', 'infinity_save_watchtime_ajax' );


/* ==========================================================================
   3. ADMIN COLUMNS (WITH SORTING ARROWS) & SUMMARY BAR / DASHBOARD WIDGET
   ========================================================================== */

if ( ! function_exists( 'infinity_add_post_views_column' ) ) {
	/**
	 * Add view metric columns to the Posts admin list table.
	 *
	 * @param array $columns Existing columns.
	 * @return array
	 */
	function infinity_add_post_views_column( $columns ) {
		$columns['infinity_total_views']  = esc_html__( 'Total Views', 'devnahian' );
		$columns['infinity_today_unique'] = esc_html__( "Today's Views", 'devnahian' );
		$columns['infinity_7days_views']  = esc_html__( 'Last 7 Days', 'devnahian' );
		$columns['infinity_avg_watch']    = esc_html__( 'Avg Watch Time', 'devnahian' );

		return $columns;
	}
}
add_filter( 'manage_post_posts_columns', 'infinity_add_post_views_column' );

if ( ! function_exists( 'devnahian_sortable_post_views_columns' ) ) {
	/**
	 * Register view columns as sortable in the Posts admin table (displays sort arrows).
	 *
	 * @param array $columns Sortable columns.
	 * @return array
	 */
	function devnahian_sortable_post_views_columns( $columns ) {
		$columns['infinity_total_views']  = array( 'infinity_total_views', true );
		$columns['infinity_today_unique'] = array( 'infinity_today_unique', true );
		$columns['infinity_7days_views']  = array( 'infinity_7days_views', true );

		return $columns;
	}
}
add_filter( 'manage_edit-post_sortable_columns', 'devnahian_sortable_post_views_columns' );

if ( ! function_exists( 'devnahian_sort_posts_by_view_columns' ) ) {
	/**
	 * Sort the Posts admin query when clicking the Total Views, Today's Views, or Last 7 Days arrows.
	 *
	 * @param WP_Query $query Current query instance.
	 */
	function devnahian_sort_posts_by_view_columns( $query ) {
		if ( ! is_admin() || ! $query->is_main_query() || 'post' !== $query->get( 'post_type' ) ) {
			return;
		}

		$orderby = $query->get( 'orderby' );
		$map     = array(
			'infinity_total_views'  => 'post_views_count',
			'infinity_today_unique' => '_infinity_today_views_count',
			'infinity_7days_views'  => '_infinity_7days_views_count',
		);

		if ( isset( $map[ $orderby ] ) ) {
			$sync_flag = 'devnahian_views_meta_synced_' . wp_date( 'Y-m-d' );
			if ( ! get_transient( $sync_flag ) ) {
				$post_ids = get_posts(
					array(
						'post_type'      => 'post',
						'post_status'    => 'any',
						'posts_per_page' => 500,
						'fields'         => 'ids',
						'no_found_rows'  => true,
					)
				);
				foreach ( $post_ids as $pid ) {
					devnahian_sync_post_sortable_view_meta( $pid );
				}
				set_transient( $sync_flag, 1, HOUR_IN_SECONDS );
			}

			$meta_key = $map[ $orderby ];
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			$query->set(
				'meta_query',
				array(
					'relation' => 'OR',
					array(
						'key'     => $meta_key,
						'compare' => 'EXISTS',
					),
					array(
						'key'     => $meta_key,
						'compare' => 'NOT EXISTS',
					),
				)
			);
			$query->set( 'orderby', 'meta_value_num' );
		}
	}
}
add_action( 'pre_get_posts', 'devnahian_sort_posts_by_view_columns' );

if ( ! function_exists( 'infinity_show_post_views_column' ) ) {
	/**
	 * Render view metric column values on the Posts admin list table.
	 *
	 * @param string $column  Column key.
	 * @param int    $post_id Post ID.
	 */
	function infinity_show_post_views_column( $column, $post_id ) {
		if ( 'infinity_total_views' === $column ) {
			$total = get_post_meta( $post_id, 'post_views_count', true );
			echo esc_html( number_format_i18n( $total ? absint( $total ) : 0 ) );
		}

		if ( 'infinity_today_unique' === $column ) {
			echo esc_html( number_format_i18n( devnahian_get_todays_views( $post_id ) ) );
		}

		if ( 'infinity_7days_views' === $column ) {
			echo esc_html( number_format_i18n( devnahian_get_last_7_days_views( $post_id ) ) );
		}

		if ( 'infinity_avg_watch' === $column ) {
			echo esc_html( devnahian_format_watch_time( devnahian_get_post_avg_watch_time( $post_id ) ) );
		}
	}
}
add_action( 'manage_post_posts_custom_column', 'infinity_show_post_views_column', 10, 2 );

if ( ! function_exists( 'devnahian_render_views_kpi_cards' ) ) {
	/**
	 * Render modern KPI metric cards for post views summary.
	 *
	 * @param bool $compact Optional. Compact 2x2 layout for dashboard widget. Default false.
	 */
	function devnahian_render_views_kpi_cards( $compact = false ) {
		$summary     = devnahian_get_site_views_summary();
		$today_total = (int) $summary['today_total'];
		$yest_total  = (int) $summary['yest_total'];

		if ( 0 === $today_total && 0 === $yest_total ) {
			$trend_text  = '0%';
			$trend_bg    = '#f1f5f9';
			$trend_color = '#64748b';
		} elseif ( $yest_total > 0 ) {
			$pct         = round( ( ( $today_total - $yest_total ) / $yest_total ) * 100, 1 );
			$is_up       = $pct >= 0;
			$trend_text  = ( $is_up ? '▲ +' : '▼ -' ) . abs( $pct ) . '%';
			$trend_bg    = $is_up ? '#dcfce7' : '#fee2e2';
			$trend_color = $is_up ? '#15803d' : '#b91c1c';
		} else {
			$trend_text  = '▲ +100%';
			$trend_bg    = '#dcfce7';
			$trend_color = '#15803d';
		}

		$cards = array(
			array(
				'label'   => __( 'Today Total Views', 'devnahian' ),
				'value'   => number_format_i18n( $today_total ),
				'icon'    => 'dashicons-visibility',
				'accent'  => '#2271b1',
				'icon_bg' => '#eff6ff',
				'badge'   => array(
					'text'  => $trend_text,
					'bg'    => $trend_bg,
					'color' => $trend_color,
				),
			),
			array(
				'label'   => __( 'Yesterday Views', 'devnahian' ),
				'value'   => number_format_i18n( $yest_total ),
				'icon'    => 'dashicons-calendar-alt',
				'accent'  => '#d97706',
				'icon_bg' => '#fef3c7',
				'badge'   => null,
			),
			array(
				'label'   => __( 'Last 7 Days Views', 'devnahian' ),
				'value'   => number_format_i18n( $summary['week_total'] ),
				'icon'    => 'dashicons-chart-bar',
				'accent'  => '#0d9488',
				'icon_bg' => '#ccfbf1',
				'badge'   => null,
			),
			array(
				'label'   => __( "Today's Avg Watch", 'devnahian' ),
				'value'   => devnahian_format_watch_time( $summary['avg_watch'] ),
				'icon'    => 'dashicons-clock',
				'accent'  => '#7c3aed',
				'icon_bg' => '#f3e8ff',
				'badge'   => null,
			),
		);

		$grid_cols = $compact ? 'repeat(2, minmax(0, 1fr))' : 'repeat(auto-fit, minmax(210px, 1fr))';
		$margin    = $compact ? '0' : '14px 20px 6px 0';
		?>
		<div class="dn-views-kpi-grid" style="display:grid;grid-template-columns:<?php echo esc_attr( $grid_cols ); ?>;gap:14px;margin:<?php echo esc_attr( $margin ); ?>;">
			<?php foreach ( $cards as $card ) : ?>
				<div style="background:#fff;border:1px solid #e2e8f0;border-left:4px solid <?php echo esc_attr( $card['accent'] ); ?>;border-radius:10px;padding:14px 16px;box-shadow:0 1px 3px rgba(15,23,42,0.05);display:flex;align-items:center;justify-content:space-between;gap:12px;">
					<div>
						<div style="font-size:12px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.4px;">
							<?php echo esc_html( $card['label'] ); ?>
						</div>
						<div style="display:flex;align-items:center;gap:8px;margin-top:6px;">
							<span style="font-size:22px;font-weight:700;color:#0f172a;line-height:1.1;">
								<?php echo esc_html( $card['value'] ); ?>
							</span>
							<?php if ( ! empty( $card['badge'] ) ) : ?>
								<span style="font-size:11px;font-weight:700;padding:2px 7px;border-radius:999px;background:<?php echo esc_attr( $card['badge']['bg'] ); ?>;color:<?php echo esc_attr( $card['badge']['color'] ); ?>;">
									<?php echo esc_html( $card['badge']['text'] ); ?>
								</span>
							<?php endif; ?>
						</div>
					</div>
					<div style="width:40px;height:40px;border-radius:10px;background:<?php echo esc_attr( $card['icon_bg'] ); ?>;color:<?php echo esc_attr( $card['accent'] ); ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
						<span class="dashicons <?php echo esc_attr( $card['icon'] ); ?>" style="font-size:20px;width:20px;height:20px;" aria-hidden="true"></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
}

if ( ! function_exists( 'devnahian_posts_screen_views_notice' ) ) {
	/**
	 * Display modern KPI cards at the top of the All Posts screen.
	 */
	function devnahian_posts_screen_views_notice() {
		$screen = get_current_screen();
		if ( ! $screen || 'edit-post' !== $screen->id ) {
			return;
		}

		devnahian_render_views_kpi_cards( false );
	}
}
add_action( 'admin_notices', 'devnahian_posts_screen_views_notice' );

if ( ! function_exists( 'devnahian_register_views_dashboard_widget' ) ) {
	/**
	 * Register compact Post Views summary widget on the WordPress Admin Dashboard.
	 */
	function devnahian_register_views_dashboard_widget() {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return;
		}

		wp_add_dashboard_widget(
			'devnahian_post_views_summary_widget',
			esc_html__( 'Post Views Summary', 'devnahian' ),
			'devnahian_render_views_dashboard_widget'
		);
	}
}
add_action( 'wp_dashboard_setup', 'devnahian_register_views_dashboard_widget' );

if ( ! function_exists( 'devnahian_render_views_dashboard_widget' ) ) {
	/**
	 * Render the Post Views Summary dashboard widget.
	 */
	function devnahian_render_views_dashboard_widget() {
		devnahian_render_views_kpi_cards( true );
	}
}