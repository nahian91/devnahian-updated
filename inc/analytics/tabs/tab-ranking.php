<?php
/**
 * Analytics Tab: Lightweight Post Performance Ranking (Cached + Paginated + Column Sorting)
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

global $wpdb;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$sort_by       = isset( $_GET['rank_sort'] ) ? sanitize_key( wp_unslash( $_GET['rank_sort'] ) ) : 'velocity';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$sort_order    = isset( $_GET['rank_order'] ) ? strtolower( sanitize_key( wp_unslash( $_GET['rank_order'] ) ) ) : 'desc';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$search_q      = isset( $_GET['rank_s'] ) ? sanitize_text_field( wp_unslash( $_GET['rank_s'] ) ) : '';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$age_filter    = isset( $_GET['rank_age'] ) ? sanitize_key( wp_unslash( $_GET['rank_age'] ) ) : 'all';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$paged         = isset( $_GET['paged'] ) ? max( 1, absint( wp_unslash( $_GET['paged'] ) ) ) : 1;
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$force_refresh = isset( $_GET['rank_refresh'] ) && '1' === $_GET['rank_refresh'];

$sort_order = ( 'asc' === $sort_order ) ? 'asc' : 'desc';
$per_page   = 30;

$allowed_sorts = array(
	'velocity' => __( 'Views / Day (Best Velocity)', 'devnahian' ),
	'v7'       => __( 'Last 7 Days Views', 'devnahian' ),
	'v15'      => __( 'Last 15 Days Views', 'devnahian' ),
	'v30'      => __( 'Last 30 Days Views', 'devnahian' ),
	'trend'    => __( 'Biggest Growth (Trend %)', 'devnahian' ),
	'total'    => __( 'Total Views (All-Time)', 'devnahian' ),
	'newest'   => __( 'Published Date', 'devnahian' ),
	'title'    => __( 'Post Title', 'devnahian' ),
);
if ( ! isset( $allowed_sorts[ $sort_by ] ) ) {
	$sort_by = 'velocity';
}

// Cache key based on raw dataset so live server never recomputes on every refresh or sort.
$cache_key = 'dnth_rank_cache_v2';
if ( $force_refresh ) {
	delete_transient( $cache_key );
}

$cached_data = get_transient( $cache_key );

if ( false === $cached_data || ! is_array( $cached_data ) ) {
	// 1. Build fast O(1) lookup map from $bundle if available.
	$bundle_views_map = array();
	if ( isset( $bundle ) && ! empty( $bundle['posts'] ) && is_array( $bundle['posts'] ) ) {
		foreach ( $bundle['posts'] as $bp ) {
			if ( is_array( $bp ) ) {
				$bp_id = (int) ( $bp['ID'] ?? $bp['id'] ?? 0 );
				if ( $bp_id > 0 ) {
					$bundle_views_map[ $bp_id ] = absint( $bp['views'] ?? $bp['total_views'] ?? 0 );
				}
			}
		}
	}

	// 2. Single lightweight SQL query for all published posts (no full WP_Post objects).
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$raw_posts = $wpdb->get_results(
		"SELECT ID, post_title, post_date
		 FROM {$wpdb->posts}
		 WHERE post_type = 'post' AND post_status = 'publish'
		 ORDER BY post_date DESC",
		ARRAY_A
	);

	// 3. Batch-fetch meta views in ONE query instead of N get_post_meta() calls.
	$meta_views_map = array();
	$meta_keys      = array( 'dnth_post_views', 'devnahian_post_views', 'post_views_count', 'views' );
	$placeholders   = implode( ',', array_fill( 0, count( $meta_keys ), '%s' ) );
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$meta_rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key IN ($placeholders)",
			$meta_keys
		),
		ARRAY_A
	);
	if ( is_array( $meta_rows ) ) {
		foreach ( $meta_rows as $mr ) {
			$mpid = (int) $mr['post_id'];
			if ( ! isset( $meta_views_map[ $mpid ] ) && is_numeric( $mr['meta_value'] ) ) {
				$meta_views_map[ $mpid ] = absint( $mr['meta_value'] );
			}
		}
	}

	// 4. Precompute date keys once and aggregate 7d / prev7d / 15d / 30d in a single pass.
	$get_date_key = static function ( $offset_days ) {
		if ( function_exists( 'devnahian_analytics_date_key' ) ) {
			return devnahian_analytics_date_key( 0 === $offset_days ? 'now' : '-' . absint( $offset_days ) . ' days' );
		}
		return wp_date( 'Y-m-d', strtotime( '-' . absint( $offset_days ) . ' days', current_time( 'timestamp' ) ) );
	};

	$post_log = get_option( 'dnth_daily_post_view_log', array() );
	$post_log = is_array( $post_log ) ? $post_log : array();

	$log_v7      = array();
	$log_prev_v7 = array();
	$log_v15     = array();
	$log_v30     = array();

	for ( $i = 0; $i < 30; $i++ ) {
		$dk = $get_date_key( $i );
		if ( empty( $post_log[ $dk ] ) || ! is_array( $post_log[ $dk ] ) ) {
			continue;
		}
		foreach ( $post_log[ $dk ] as $pid => $cnt ) {
			$pid = (int) $pid;
			$cnt = absint( $cnt );
			if ( $cnt <= 0 ) {
				continue;
			}
			$log_v30[ $pid ] = ( $log_v30[ $pid ] ?? 0 ) + $cnt;
			if ( $i < 15 ) {
				$log_v15[ $pid ] = ( $log_v15[ $pid ] ?? 0 ) + $cnt;
			}
			if ( $i < 7 ) {
				$log_v7[ $pid ] = ( $log_v7[ $pid ] ?? 0 ) + $cnt;
			} elseif ( $i < 14 ) {
				$log_prev_v7[ $pid ] = ( $log_prev_v7[ $pid ] ?? 0 ) + $cnt;
			}
		}
	}

	unset( $post_log );

	$now_ts   = current_time( 'timestamp' );
	$all_rows = array();

	if ( is_array( $raw_posts ) ) {
		foreach ( $raw_posts as $rp ) {
			$pid      = (int) $rp['ID'];
			$pub_ts   = (int) strtotime( $rp['post_date'] );
			$diff_sec = max( 0, $now_ts - $pub_ts );
			$age_days = max( 1, (int) ceil( $diff_sec / DAY_IN_SECONDS ) );

			$views = $bundle_views_map[ $pid ] ?? $meta_views_map[ $pid ] ?? 0;
			if ( 0 === $views && has_filter( 'devnahian_ranking_post_views' ) ) {
				$views = absint( apply_filters( 'devnahian_ranking_post_views', 0, $pid ) );
			}

			$views_per_day = round( $views / $age_days, 2 );
			$v7            = $log_v7[ $pid ] ?? 0;
			$prev_v7       = $log_prev_v7[ $pid ] ?? 0;
			$v15           = $log_v15[ $pid ] ?? 0;
			$v30           = $log_v30[ $pid ] ?? 0;

			$trend_diff = $v7 - $prev_v7;
			$trend_pct  = null;
			if ( $prev_v7 > 0 ) {
				$trend_pct = round( ( $trend_diff / $prev_v7 ) * 100, 1 );
			} elseif ( $v7 > 0 ) {
				$trend_pct = 100.0;
			}

			$all_rows[] = array(
				'ID'            => $pid,
				'title'         => $rp['post_title'],
				'pub_date'      => date_i18n( 'M j, Y', $pub_ts ),
				'pub_ts'        => $pub_ts,
				'age_days'      => $age_days,
				'views'         => $views,
				'views_per_day' => $views_per_day,
				'v7'            => $v7,
				'prev_v7'       => $prev_v7,
				'v15'           => $v15,
				'v30'           => $v30,
				'trend_diff'    => $trend_diff,
				'trend_pct'     => $trend_pct,
			);
		}
	}

	$cached_data = $all_rows;
	set_transient( $cache_key, $cached_data, 10 * MINUTE_IN_SECONDS );
}

// Apply search & age filters in PHP memory.
$rows = $cached_data;
if ( '' !== $search_q || 'all' !== $age_filter ) {
	$now_ts   = current_time( 'timestamp' );
	$needle   = mb_strtolower( $search_q );
	$max_days = '7d' === $age_filter ? 7 : ( '30d' === $age_filter ? 30 : ( '90d' === $age_filter ? 90 : 0 ) );

	$rows = array_values(
		array_filter(
			$rows,
			static function ( $r ) use ( $needle, $max_days, $now_ts ) {
				if ( '' !== $needle && false === mb_stripos( $r['title'], $needle ) ) {
					return false;
				}
				if ( $max_days > 0 && ( $now_ts - $r['pub_ts'] ) > ( $max_days * DAY_IN_SECONDS ) ) {
					return false;
				}
				return true;
			}
		)
	);
}

// Sort rows (supports both Ascending and Descending).
usort(
	$rows,
	static function ( $a, $b ) use ( $sort_by, $sort_order ) {
		$cmp = 0;
		switch ( $sort_by ) {
			case 'title':
				$cmp = strcasecmp( (string) $a['title'], (string) $b['title'] );
				break;
			case 'total':
				$cmp = $a['views'] <=> $b['views'];
				break;
			case 'v7':
				$cmp = $a['v7'] <=> $b['v7'];
				break;
			case 'v15':
				$cmp = $a['v15'] <=> $b['v15'];
				break;
			case 'v30':
				$cmp = $a['v30'] <=> $b['v30'];
				break;
			case 'trend':
				$ap  = null === $a['trend_pct'] ? -999999 : (float) $a['trend_pct'];
				$bp  = null === $b['trend_pct'] ? -999999 : (float) $b['trend_pct'];
				$cmp = ( $ap === $bp ) ? ( $a['v7'] <=> $b['v7'] ) : ( $ap <=> $bp );
				break;
			case 'newest':
				$cmp = $a['pub_ts'] <=> $b['pub_ts'];
				break;
			case 'velocity':
			default:
				$cmp = ( $a['views_per_day'] === $b['views_per_day'] )
					? ( $a['views'] <=> $b['views'] )
					: ( $a['views_per_day'] <=> $b['views_per_day'] );
				break;
		}
		return ( 'asc' === $sort_order ) ? $cmp : -$cmp;
	}
);

// Summary stats.
$total_count = count( $rows );
$avg_vpd     = 0;
$max_vpd     = 1;
$sum_7d      = 0;
$sum_prev_7d = 0;

if ( $total_count > 0 ) {
	$sum_vpd = 0;
	foreach ( $rows as $r ) {
		$sum_vpd     += $r['views_per_day'];
		$sum_7d      += $r['v7'];
		$sum_prev_7d += $r['prev_v7'];
		if ( $r['views_per_day'] > $max_vpd ) {
			$max_vpd = $r['views_per_day'];
		}
	}
	$avg_vpd = round( $sum_vpd / $total_count, 2 );
}

$site_diff_7d  = $sum_7d - $sum_prev_7d;
$top_performer = ! empty( $rows ) ? $rows[0] : null;

// Pagination slice (renders only 30 rows per page).
$total_pages = max( 1, (int) ceil( $total_count / $per_page ) );
$paged       = min( $paged, $total_pages );
$offset      = ( $paged - 1 ) * $per_page;
$page_rows   = array_slice( $rows, $offset, $per_page );

$form_base_url = admin_url( 'edit.php' );

// Helper to render clickable sortable column header links.
$render_sort_th = static function ( $col_key, $label ) use ( $sort_by, $sort_order, $age_filter, $search_q, $form_base_url ) {
	$is_active  = ( $sort_by === $col_key );
	$next_order = ( $is_active && 'desc' === $sort_order ) ? 'asc' : 'desc';
	$url        = add_query_arg(
		array(
			'page'       => 'devnahian-post-analytics',
			'period'     => 'ranking',
			'rank_sort'  => $col_key,
			'rank_order' => $next_order,
			'rank_age'   => $age_filter,
			'rank_s'     => $search_q,
			'paged'      => 1,
		),
		$form_base_url
	);
	$indicator = $is_active
		? ( 'asc' === $sort_order ? '<span class="dnth-sort-arrow is-active">&#9650;</span>' : '<span class="dnth-sort-arrow is-active">&#9660;</span>' )
		: '<span class="dnth-sort-arrow">&#8693;</span>';

	return '<a href="' . esc_url( $url ) . '" class="dnth-sort-link ' . ( $is_active ? 'is-active' : '' ) . '">' . esc_html( $label ) . ' ' . $indicator . '</a>';
};

$refresh_url = add_query_arg(
	array(
		'page'         => 'devnahian-post-analytics',
		'period'       => 'ranking',
		'rank_sort'    => $sort_by,
		'rank_order'   => $sort_order,
		'rank_age'     => $age_filter,
		'rank_s'       => $search_q,
		'paged'        => $paged,
		'rank_refresh' => '1',
	),
	$form_base_url
);
?>

<style>
	.dnth-rank-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; margin: 18px 0; }
	.dnth-rank-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 18px; }
	.dnth-rank-card span { font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; letter-spacing: 0.03em; }
	.dnth-rank-card strong { display: block; margin-top: 6px; font-size: 22px; color: #0f172a; }
	.dnth-rank-card small { display: block; margin-top: 4px; color: #475569; font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

	.dnth-rank-toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between; margin: 16px 0; background: #f8fafc; padding: 12px 14px; border: 1px solid #e2e8f0; border-radius: 8px; }
	.dnth-rank-toolbar form { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin: 0; }

	.dnth-rank-table-wrap { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; overflow-x: auto; }
	.dnth-rank-table { width: 100%; border-collapse: collapse; min-width: 980px; }
	.dnth-rank-table th { background: #f8fafc; text-align: left; padding: 12px; font-size: 11.5px; font-weight: 700; color: #475569; border-bottom: 1px solid #e2e8f0; text-transform: uppercase; letter-spacing: 0.03em; white-space: nowrap; }
	.dnth-rank-table td { padding: 12px; border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #1e293b; vertical-align: middle; }
	.dnth-rank-table tr:last-child td { border-bottom: none; }
	.dnth-rank-table tr:hover td { background: #f8fafc; }

	.dnth-sort-link { color: #475569; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
	.dnth-sort-link:hover, .dnth-sort-link.is-active { color: #0f172a; }
	.dnth-sort-arrow { font-size: 10px; color: #94a3b8; }
	.dnth-sort-arrow.is-active { color: #2563eb; }

	.dnth-rank-num { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; font-weight: 700; font-size: 12px; background: #f1f5f9; color: #475569; }
	.dnth-rank-num.is-top-1 { background: #fef3c7; color: #b45309; }
	.dnth-rank-num.is-top-2 { background: #e2e8f0; color: #334155; }
	.dnth-rank-num.is-top-3 { background: #ffedd5; color: #c2410c; }

	.dnth-badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 11.5px; font-weight: 700; white-space: nowrap; }
	.dnth-badge-viral { background: #fee2e2; color: #b91c1c; }
	.dnth-badge-hot   { background: #dcfce7; color: #15803d; }
	.dnth-badge-good  { background: #e0f2fe; color: #0369a1; }
	.dnth-badge-avg   { background: #f1f5f9; color: #475569; }
	.dnth-badge-low   { background: #f8fafc; color: #94a3b8; border: 1px solid #e2e8f0; }

	.dnth-trend-pill { display: inline-flex; align-items: center; gap: 3px; padding: 3px 8px; border-radius: 999px; font-size: 11.5px; font-weight: 700; white-space: nowrap; }
	.dnth-trend-up   { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
	.dnth-trend-down { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
	.dnth-trend-flat { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }

	.dnth-vpd-bar { width: 80px; height: 6px; background: #e2e8f0; border-radius: 999px; overflow: hidden; margin-top: 4px; }
	.dnth-vpd-bar > span { display: block; height: 100%; background: #10b981; border-radius: 999px; }

	.dnth-rank-pagination { display: flex; justify-content: space-between; align-items: center; margin-top: 14px; font-size: 13px; color: #475569; flex-wrap: wrap; gap: 10px; }
</style>

<div class="dnth-rank-summary">
	<div class="dnth-rank-card">
		<span><?php esc_html_e( 'Ranked Posts', 'devnahian' ); ?></span>
		<strong><?php echo esc_html( number_format_i18n( $total_count ) ); ?></strong>
		<small><?php esc_html_e( 'Cached for 10 min (lightweight)', 'devnahian' ); ?></small>
	</div>
	<div class="dnth-rank-card">
		<span><?php esc_html_e( 'Last 7 Days Total', 'devnahian' ); ?></span>
		<strong><?php echo esc_html( number_format_i18n( $sum_7d ) ); ?></strong>
		<small>
			<?php
			if ( $site_diff_7d > 0 ) {
				echo '<span style="color:#15803d;font-weight:700;">&#9650; +' . esc_html( number_format_i18n( $site_diff_7d ) ) . ' vs prev 7d</span>';
			} elseif ( $site_diff_7d < 0 ) {
				echo '<span style="color:#b91c1c;font-weight:700;">&#9660; ' . esc_html( number_format_i18n( $site_diff_7d ) ) . ' vs prev 7d</span>';
			} else {
				esc_html_e( 'Same as previous 7 days', 'devnahian' );
			}
			?>
		</small>
	</div>
	<div class="dnth-rank-card">
		<span><?php esc_html_e( 'Site Avg. Views / Day', 'devnahian' ); ?></span>
		<strong><?php echo esc_html( number_format_i18n( $avg_vpd, 2 ) ); ?></strong>
		<small><?php esc_html_e( 'Benchmark per published post', 'devnahian' ); ?></small>
	</div>
	<div class="dnth-rank-card">
		<span><?php esc_html_e( '#1 In Current Sort', 'devnahian' ); ?></span>
		<strong>
			<?php
			echo $top_performer
				? esc_html( number_format_i18n( $top_performer['views_per_day'], 2 ) ) . ' / day'
				: '—';
			?>
		</strong>
		<small><?php echo $top_performer ? esc_html( $top_performer['title'] ) : esc_html__( 'No data yet', 'devnahian' ); ?></small>
	</div>
</div>

<div class="dnth-rank-toolbar">
	<form method="get" action="<?php echo esc_url( $form_base_url ); ?>">
		<input type="hidden" name="page" value="devnahian-post-analytics" />
		<input type="hidden" name="period" value="ranking" />

		<select name="rank_sort" onchange="this.form.submit()">
			<?php foreach ( $allowed_sorts as $s_key => $s_label ) : ?>
				<option value="<?php echo esc_attr( $s_key ); ?>" <?php selected( $sort_by, $s_key ); ?>>
					<?php echo esc_html( $s_label ); ?>
				</option>
			<?php endforeach; ?>
		</select>

		<select name="rank_order" onchange="this.form.submit()">
			<option value="desc" <?php selected( $sort_order, 'desc' ); ?>>&#9660; <?php esc_html_e( 'High to Low (DESC)', 'devnahian' ); ?></option>
			<option value="asc" <?php selected( $sort_order, 'asc' ); ?>>&#9650; <?php esc_html_e( 'Low to High (ASC)', 'devnahian' ); ?></option>
		</select>

		<select name="rank_age" onchange="this.form.submit()">
			<option value="all" <?php selected( $age_filter, 'all' ); ?>><?php esc_html_e( 'All Time', 'devnahian' ); ?></option>
			<option value="7d" <?php selected( $age_filter, '7d' ); ?>><?php esc_html_e( 'Published Last 7 Days', 'devnahian' ); ?></option>
			<option value="30d" <?php selected( $age_filter, '30d' ); ?>><?php esc_html_e( 'Published Last 30 Days', 'devnahian' ); ?></option>
			<option value="90d" <?php selected( $age_filter, '90d' ); ?>><?php esc_html_e( 'Published Last 90 Days', 'devnahian' ); ?></option>
		</select>

		<input type="search" name="rank_s" value="<?php echo esc_attr( $search_q ); ?>" placeholder="<?php esc_attr_e( 'Search post title...', 'devnahian' ); ?>" />
		<button type="submit" class="button button-primary"><?php esc_html_e( 'Filter', 'devnahian' ); ?></button>
	</form>

	<a href="<?php echo esc_url( $refresh_url ); ?>" class="button">
		&#8635; <?php esc_html_e( 'Refresh Cache', 'devnahian' ); ?>
	</a>
</div>

<div class="dnth-rank-table-wrap">
	<?php if ( empty( $page_rows ) ) : ?>
		<p style="padding:24px;margin:0;color:#64748b;text-align:center;">
			<?php esc_html_e( 'No published posts found matching your filter.', 'devnahian' ); ?>
		</p>
	<?php else : ?>
		<table class="dnth-rank-table">
			<thead>
				<tr>
					<th style="width:52px;"><?php esc_html_e( 'Rank', 'devnahian' ); ?></th>
					<th><?php echo $render_sort_th( 'title', __( 'Post Title', 'devnahian' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
					<th><?php echo $render_sort_th( 'newest', __( 'Published', 'devnahian' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
					<th><?php echo $render_sort_th( 'total', __( 'Total', 'devnahian' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
					<th><?php echo $render_sort_th( 'v7', __( 'Last 7 Days', 'devnahian' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
					<th><?php echo $render_sort_th( 'v15', __( 'Last 15 Days', 'devnahian' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
					<th><?php echo $render_sort_th( 'v30', __( 'Last 30 Days', 'devnahian' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
					<th><?php echo $render_sort_th( 'trend', __( 'Trend (7d vs Prev 7d)', 'devnahian' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
					<th><?php echo $render_sort_th( 'velocity', __( 'Views / Day', 'devnahian' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
					<th><?php esc_html_e( 'Status', 'devnahian' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $page_rows as $idx => $row ) : ?>
					<?php
					$rank      = $offset + $idx + 1;
					$rank_cls  = $rank <= 3 ? 'is-top-' . $rank : '';
					$vpd       = (float) $row['views_per_day'];
					$bar_width = min( 100, round( ( $vpd / $max_vpd ) * 100 ) );
					$age_days  = (int) $row['age_days'];

					if ( $age_days <= 1 ) {
						$age_label = __( 'Today', 'devnahian' );
					} elseif ( $age_days < 30 ) {
						$age_label = sprintf( _n( '%d day ago', '%d days ago', $age_days, 'devnahian' ), $age_days );
					} elseif ( $age_days < 365 ) {
						$months    = (int) floor( $age_days / 30 );
						$age_label = sprintf( _n( '%d month ago', '%d months ago', $months, 'devnahian' ), $months );
					} else {
						$age_label = sprintf( __( '%s yrs ago', 'devnahian' ), round( $age_days / 365, 1 ) );
					}

					$t_diff = (int) $row['trend_diff'];
					$t_pct  = $row['trend_pct'];

					if ( $vpd > 0 && $avg_vpd > 0 && $vpd >= ( $avg_vpd * 3 ) ) {
						$badge_text = '🔥 Viral';
						$badge_cls  = 'dnth-badge-viral';
					} elseif ( $vpd > 0 && $avg_vpd > 0 && $vpd >= ( $avg_vpd * 1.5 ) ) {
						$badge_text = '🚀 Trending';
						$badge_cls  = 'dnth-badge-hot';
					} elseif ( $vpd >= $avg_vpd && $vpd > 0 ) {
						$badge_text = '📈 Above Avg';
						$badge_cls  = 'dnth-badge-good';
					} elseif ( $vpd > 0 ) {
						$badge_text = 'Normal';
						$badge_cls  = 'dnth-badge-avg';
					} else {
						$badge_text = 'No Views';
						$badge_cls  = 'dnth-badge-low';
					}

					$permalink = get_permalink( $row['ID'] );
					$edit_link = get_edit_post_link( $row['ID'] );
					?>
					<tr>
						<td>
							<span class="dnth-rank-num <?php echo esc_attr( $rank_cls ); ?>">
								<?php echo esc_html( $rank ); ?>
							</span>
						</td>
						<td style="min-width:220px;">
							<a href="<?php echo esc_url( $permalink ); ?>" target="_blank" rel="noopener noreferrer" style="font-weight:600;text-decoration:none;color:#0f172a;">
								<?php echo esc_html( $row['title'] ); ?>
							</a>
							<?php if ( $edit_link ) : ?>
								<div style="margin-top:3px;font-size:11.5px;">
									<a href="<?php echo esc_url( $edit_link ); ?>" style="color:#64748b;text-decoration:none;">
										<?php esc_html_e( 'Edit Post', 'devnahian' ); ?>
									</a>
								</div>
							<?php endif; ?>
						</td>
						<td style="white-space:nowrap;">
							<strong><?php echo esc_html( $age_label ); ?></strong>
							<div style="font-size:11px;color:#64748b;"><?php echo esc_html( $row['pub_date'] ); ?></div>
						</td>
						<td><strong><?php echo esc_html( number_format_i18n( $row['views'] ) ); ?></strong></td>
						<td><strong><?php echo esc_html( number_format_i18n( $row['v7'] ) ); ?></strong></td>
						<td><?php echo esc_html( number_format_i18n( $row['v15'] ) ); ?></td>
						<td><?php echo esc_html( number_format_i18n( $row['v30'] ) ); ?></td>
						<td>
							<?php if ( null === $t_pct ) : ?>
								<span class="dnth-trend-pill dnth-trend-flat">&#8212; 0%</span>
							<?php elseif ( $t_diff > 0 ) : ?>
								<span class="dnth-trend-pill dnth-trend-up" title="<?php echo esc_attr( sprintf( 'Last 7d: %d | Prev 7d: %d', $row['v7'], $row['prev_v7'] ) ); ?>">
									&#9650; +<?php echo esc_html( number_format_i18n( (float) $t_pct, 1 ) ); ?>% (+<?php echo esc_html( number_format_i18n( $t_diff ) ); ?>)
								</span>
							<?php elseif ( $t_diff < 0 ) : ?>
								<span class="dnth-trend-pill dnth-trend-down" title="<?php echo esc_attr( sprintf( 'Last 7d: %d | Prev 7d: %d', $row['v7'], $row['prev_v7'] ) ); ?>">
									&#9660; <?php echo esc_html( number_format_i18n( (float) $t_pct, 1 ) ); ?>% (<?php echo esc_html( number_format_i18n( $t_diff ) ); ?>)
								</span>
							<?php else : ?>
								<span class="dnth-trend-pill dnth-trend-flat">&#8212; 0.0%</span>
							<?php endif; ?>
						</td>
						<td>
							<strong style="color:#059669;"><?php echo esc_html( number_format_i18n( $vpd, 2 ) ); ?></strong>
							<div class="dnth-vpd-bar">
								<span style="width:<?php echo esc_attr( $bar_width ); ?>%;"></span>
							</div>
						</td>
						<td>
							<span class="dnth-badge <?php echo esc_attr( $badge_cls ); ?>">
								<?php echo esc_html( $badge_text ); ?>
							</span>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
</div>

<?php if ( $total_pages > 1 ) : ?>
	<div class="dnth-rank-pagination">
		<span>
			<?php
			printf(
				/* translators: 1: current page, 2: total pages, 3: total posts */
				esc_html__( 'Page %1$d of %2$d (%3$d posts)', 'devnahian' ),
				(int) $paged,
				(int) $total_pages,
				(int) $total_count
			);
			?>
		</span>
		<div style="display:flex;gap:6px;">
			<?php if ( $paged > 1 ) : ?>
				<a class="button" href="<?php echo esc_url( add_query_arg( array( 'page' => 'devnahian-post-analytics', 'period' => 'ranking', 'rank_sort' => $sort_by, 'rank_order' => $sort_order, 'rank_age' => $age_filter, 'rank_s' => $search_q, 'paged' => $paged - 1 ), $form_base_url ) ); ?>">
					&laquo; <?php esc_html_e( 'Previous', 'devnahian' ); ?>
				</a>
			<?php endif; ?>
			<?php if ( $paged < $total_pages ) : ?>
				<a class="button" href="<?php echo esc_url( add_query_arg( array( 'page' => 'devnahian-post-analytics', 'period' => 'ranking', 'rank_sort' => $sort_by, 'rank_order' => $sort_order, 'rank_age' => $age_filter, 'rank_s' => $search_q, 'paged' => $paged + 1 ), $form_base_url ) ); ?>">
					<?php esc_html_e( 'Next', 'devnahian' ); ?> &raquo;
				</a>
			<?php endif; ?>
		</div>
	</div>
<?php endif; ?>