<?php
/**
 * Post Milestones & Today's Total Views Admin Page under Posts -> Analytics.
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
 * Track total post views and today's total post views on single post front-end visits.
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

	// Increment post lifetime view count.
	$total_views = absint( get_post_meta( $post_id, '_dnth_post_views', true ) ) + 1;
	update_post_meta( $post_id, '_dnth_post_views', $total_views );

	// Increment today's site-wide post views counter (automatically resets when date changes).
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
	delete_transient( 'dnth_admin_post_analytics_v2' );
}
add_action( 'template_redirect', 'devnahian_track_daily_post_views', 25 );

/**
 * Retrieve today's total post views and distinct viewed posts count.
 *
 * @return array{date:string,views:int,unique_posts:int}
 */
function devnahian_get_today_post_views_summary() {
	$today_date = wp_date( 'Y-m-d' );
	$daily_data = get_option( 'dnth_today_post_views', array() );

	if ( ! is_array( $daily_data ) || ( $daily_data['date'] ?? '' ) !== $today_date ) {
		return array(
			'date'         => $today_date,
			'views'        => 0,
			'unique_posts' => 0,
		);
	}

	$unique_posts = ( isset( $daily_data['post_ids'] ) && is_array( $daily_data['post_ids'] ) )
		? count( $daily_data['post_ids'] )
		: 0;

	return array(
		'date'         => $today_date,
		'views'        => absint( $daily_data['views'] ?? 0 ),
		'unique_posts' => $unique_posts,
	);
}

/**
 * Calculate milestone counts across all published posts in one query.
 *
 * @return array{total_posts:int,counts:array<int,int>}
 */
function devnahian_get_milestone_counts_summary() {
	global $wpdb;

	$cache_key = 'dnth_admin_post_analytics_v2';
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) && isset( $cached['counts'] ) ) {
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
		GROUP BY p.ID"
	);

	$total_posts = 0;
	if ( is_array( $rows ) ) {
		$total_posts = count( $rows );
		foreach ( $rows as $row ) {
			$reactions = absint( $row->reaction_total );
			$views     = absint( $row->view_total );
			$score     = $views + $reactions;

			foreach ( $milestones as $ms ) {
				if ( $score >= $ms ) {
					++$counts[ $ms ];
				}
			}
		}
	}

	$summary = array(
		'total_posts' => $total_posts,
		'counts'      => $counts,
	);

	set_transient( $cache_key, $summary, 5 * MINUTE_IN_SECONDS );
	return $summary;
}

/**
 * Flush analytics cache when post or reaction updates.
 */
function devnahian_flush_post_analytics_cache() {
	delete_transient( 'dnth_admin_post_analytics_v2' );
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

	$milestones    = devnahian_get_analytics_milestones();
	$summary       = devnahian_get_milestone_counts_summary();
	$counts        = $summary['counts'];
	$total_posts   = (int) $summary['total_posts'];
	$today_summary = devnahian_get_today_post_views_summary();
	$refresh_url   = add_query_arg( 'dnth_refresh', 1, admin_url( 'edit.php?page=devnahian-post-analytics' ) );
	?>
	<div class="wrap dnth-analytics-wrap">
		<div class="dnth-analytics-topbar">
			<div>
				<h1><?php esc_html_e( 'Post Analytics & Milestones', 'devnahian' ); ?></h1>
				<p class="description">
					<?php
					printf(
						/* translators: %s: Total published posts count. */
						esc_html__( 'Milestone overview across %s published posts.', 'devnahian' ),
						esc_html( number_format_i18n( $total_posts ) )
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
				max-width: 1240px;
			}
			.dnth-analytics-topbar {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 16px;
				flex-wrap: wrap;
				margin: 12px 0 22px;
			}
			.dnth-analytics-topbar h1 {
				margin: 0 0 4px;
				font-size: 23px;
				font-weight: 700;
				color: #0f172a;
			}
			.dnth-milestone-grid {
				display: grid;
				grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
				gap: 16px;
				margin-bottom: 28px;
			}
			.dnth-milestone-card {
				position: relative;
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-radius: 14px;
				padding: 20px 18px;
				box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 10px;
				overflow: hidden;
			}
			.dnth-milestone-card::before {
				content: "";
				position: absolute;
				top: 0;
				left: 0;
				right: 0;
				height: 3.5px;
				background: linear-gradient(90deg, #0ea5e9 0%, #6366f1 100%);
			}
			.dnth-milestone-card.is-high::before {
				background: linear-gradient(90deg, #10b981 0%, #0ea5e9 100%);
			}
			.dnth-milestone-tier {
				display: inline-flex;
				align-items: center;
				align-self: flex-start;
				padding: 3px 10px;
				border-radius: 999px;
				font-size: 12px;
				font-weight: 700;
				letter-spacing: 0.3px;
				background: #f1f5f9;
				color: #334155;
			}
			.dnth-milestone-number {
				font-size: 32px;
				font-weight: 800;
				line-height: 1.1;
				color: #0f172a;
				letter-spacing: -0.5px;
			}
			.dnth-milestone-caption {
				font-size: 12.5px;
				color: #64748b;
				font-weight: 500;
			}
			.dnth-today-card {
				background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, #0c4a6e 100%);
				color: #f8fafc;
				border-radius: 16px;
				padding: 26px 28px;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 24px;
				flex-wrap: wrap;
				box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
			}
			.dnth-today-eyebrow {
				display: inline-flex;
				align-items: center;
				gap: 7px;
				padding: 4px 11px;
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
				font-size: 20px;
				font-weight: 700;
				color: #ffffff;
			}
			.dnth-today-copy p {
				margin: 0;
				font-size: 13.5px;
				color: #cbd5e1;
			}
			.dnth-today-metrics {
				display: flex;
				align-items: center;
				gap: 18px;
				flex-wrap: wrap;
			}
			.dnth-today-stat {
				background: rgba(255, 255, 255, 0.08);
				border: 1px solid rgba(255, 255, 255, 0.14);
				border-radius: 12px;
				padding: 16px 22px;
				min-width: 160px;
			}
			.dnth-today-stat strong {
				display: block;
				font-size: 34px;
				font-weight: 800;
				line-height: 1.1;
				color: #38bdf8;
			}
			.dnth-today-stat span {
				display: block;
				margin-top: 6px;
				font-size: 12.5px;
				color: #e2e8f0;
				font-weight: 600;
			}
		</style>

		<div class="dnth-milestone-grid">
			<?php foreach ( $milestones as $ms ) : ?>
				<?php
				$post_count = isset( $counts[ $ms ] ) ? (int) $counts[ $ms ] : 0;
				$is_high    = $ms >= 200;
				?>
				<div class="dnth-milestone-card <?php echo $is_high ? 'is-high' : ''; ?>">
					<span class="dnth-milestone-tier"><?php echo esc_html( number_format_i18n( $ms ) . '+' ); ?></span>
					<div class="dnth-milestone-number"><?php echo esc_html( number_format_i18n( $post_count ) ); ?></div>
					<span class="dnth-milestone-caption">
						<?php
						echo esc_html(
							_n( 'Post crossed this milestone', 'Posts crossed this milestone', $post_count, 'devnahian' )
						);
						?>
					</span>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="dnth-today-card">
			<div class="dnth-today-copy">
				<span class="dnth-today-eyebrow">
					<span class="dnth-today-eyebrow-dot" aria-hidden="true"></span>
					<span><?php echo esc_html( wp_date( get_option( 'date_format' ) ) ); ?></span>
				</span>
				<h2><?php esc_html_e( "Today's Total Post Views", 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Live count of total blog post views recorded today across your site.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-today-metrics">
				<div class="dnth-today-stat">
					<strong><?php echo esc_html( number_format_i18n( (int) $today_summary['views'] ) ); ?></strong>
					<span><?php esc_html_e( 'Total Views Today', 'devnahian' ); ?></span>
				</div>
				<div class="dnth-today-stat">
					<strong><?php echo esc_html( number_format_i18n( (int) $today_summary['unique_posts'] ) ); ?></strong>
					<span><?php esc_html_e( 'Posts Viewed Today', 'devnahian' ); ?></span>
				</div>
			</div>
		</div>
	</div>
	<?php
}