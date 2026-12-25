<?php
/**
 * Analytics Tab: Post Performance Ranking (Views/Day + 7d/15d/30d Trends)
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$sort_by    = isset( $_GET['rank_sort'] ) ? sanitize_key( wp_unslash( $_GET['rank_sort'] ) ) : 'velocity';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$search_q   = isset( $_GET['rank_s'] ) ? sanitize_text_field( wp_unslash( $_GET['rank_s'] ) ) : '';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$age_filter = isset( $_GET['rank_age'] ) ? sanitize_key( wp_unslash( $_GET['rank_age'] ) ) : 'all';

$allowed_sorts = array(
	'velocity' => __( 'Views / Day (Best Velocity)', 'devnahian' ),
	'v7'       => __( 'Last 7 Days Views', 'devnahian' ),
	'v15'      => __( 'Last 15 Days Views', 'devnahian' ),
	'v30'      => __( 'Last 30 Days Views', 'devnahian' ),
	'trend'    => __( 'Biggest Growth (Trend %)', 'devnahian' ),
	'total'    => __( 'Total Views (All-Time)', 'devnahian' ),
	'newest'   => __( 'Newest Published', 'devnahian' ),
);
if ( ! isset( $allowed_sorts[ $sort_by ] ) ) {
	$sort_by = 'velocity';
}

// Helper: Fetch total views for a post (checks common theme/bundle sources).
if ( ! function_exists( 'devnahian_ranking_get_post_views' ) ) {
	function devnahian_ranking_get_post_views( $post_id, $bundle = array() ) {
		// 1. Check if already present in analytics bundle.
		if ( ! empty( $bundle['posts'] ) && is_array( $bundle['posts'] ) ) {
			foreach ( $bundle['posts'] as $bp ) {
				if ( is_array( $bp ) && (int) ( $bp['ID'] ?? $bp['id'] ?? 0 ) === (int) $post_id ) {
					if ( isset( $bp['views'] ) ) {
						return absint( $bp['views'] );
					}
					if ( isset( $bp['total_views'] ) ) {
						return absint( $bp['total_views'] );
					}
				}
			}
		}

		// 2. Fallback to common post meta keys.
		$meta_keys = array(
			'dnth_post_views',
			'devnahian_post_views',
			'post_views_count',
			'views',
		);
		foreach ( $meta_keys as $key ) {
			$val = get_post_meta( $post_id, $key, true );
			if ( '' !== $val && is_numeric( $val ) ) {
				return absint( $val );
			}
		}

		// 3. Filter hook so you can plug in your exact view counter function if needed.
		return absint( apply_filters( 'devnahian_ranking_post_views', 0, $post_id ) );
	}
}

// Helper: Precompute date keys for fast rolling window lookups.
$get_date_key = function ( $offset_days ) {
	if ( function_exists( 'devnahian_analytics_date_key' ) ) {
		return devnahian_analytics_date_key( 0 === $offset_days ? 'now' : '-' . absint( $offset_days ) . ' days' );
	}
	return wp_date( 'Y-m-d', strtotime( '-' . absint( $offset_days ) . ' days', current_time( 'timestamp' ) ) );
};

$post_log       = get_option( 'dnth_daily_post_view_log', array() );
$post_log       = is_array( $post_log ) ? $post_log : array();

$keys_last_7    = array();
$keys_prev_7    = array(); // Days 7..13 ago (to compare Last 7d vs Previous 7d)
$keys_last_15   = array();
$keys_last_30   = array();

for ( $i = 0; $i < 30; $i++ ) {
	$dk = $get_date_key( $i );
	$keys_last_30[] = $dk;
	if ( $i < 15 ) {
		$keys_last_15[] = $dk;
	}
	if ( $i < 7 ) {
		$keys_last_7[] = $dk;
	}
	if ( $i >= 7 && $i < 14 ) {
		$keys_prev_7[] = $dk;
	}
}

// Build post query args.
$query_args = array(
	'post_type'      => 'post',
	'post_status'    => 'publish',
	'posts_per_page' => -1,
	'no_found_rows'  => true,
);

if ( '' !== $search_q ) {
	$query_args['s'] = $search_q;
}

if ( '7d' === $age_filter ) {
	$query_args['date_query'] = array( array( 'after' => '7 days ago' ) );
} elseif ( '30d' === $age_filter ) {
	$query_args['date_query'] = array( array( 'after' => '30 days ago' ) );
} elseif ( '90d' === $age_filter ) {
	$query_args['date_query'] = array( array( 'after' => '90 days ago' ) );
}

$all_posts = get_posts( $query_args );
$now_ts    = current_time( 'timestamp' );
$rows      = array();

foreach ( $all_posts as $p ) {
	$pid      = (int) $p->ID;
	$pub_ts   = (int) get_post_time( 'U', false, $p );
	$diff_sec = max( 0, $now_ts - $pub_ts );
	$age_days = max( 1, (int) ceil( $diff_sec / DAY_IN_SECONDS ) );

	$views         = devnahian_ranking_get_post_views( $pid, isset( $bundle ) ? $bundle : array() );
	$views_per_day = round( $views / $age_days, 2 );

	// Calculate Last 7d, Prev 7d, Last 15d, Last 30d from daily log.
	$v7 = 0;
	foreach ( $keys_last_7 as $dk ) {
		$v7 += absint( $post_log[ $dk ][ $pid ] ?? 0 );
	}
	$prev_v7 = 0;
	foreach ( $keys_prev_7 as $dk ) {
		$prev_v7 += absint( $post_log[ $dk ][ $pid ] ?? 0 );
	}
	$v15 = 0;
	foreach ( $keys_last_15 as $dk ) {
		$v15 += absint( $post_log[ $dk ][ $pid ] ?? 0 );
	}
	$v30 = 0;
	foreach ( $keys_last_30 as $dk ) {
		$v30 += absint( $post_log[ $dk ][ $pid ] ?? 0 );
	}

	// Trend calculation: Last 7 days vs Previous 7 days.
	$trend_diff = $v7 - $prev_v7;
	$trend_pct  = null;
	if ( $prev_v7 > 0 ) {
		$trend_pct = round( ( $trend_diff / $prev_v7 ) * 100, 1 );
	} elseif ( $v7 > 0 ) {
		$trend_pct = 100.0;
	}

	// Human readable age text.
	if ( $age_days <= 1 ) {
		$age_label = __( 'Today', 'devnahian' );
	} elseif ( $age_days < 30 ) {
		/* translators: %d: number of days */
		$age_label = sprintf( _n( '%d day ago', '%d days ago', $age_days, 'devnahian' ), $age_days );
	} elseif ( $age_days < 365 ) {
		$months    = (int) floor( $age_days / 30 );
		/* translators: %d: number of months */
		$age_label = sprintf( _n( '%d month ago', '%d months ago', $months, 'devnahian' ), $months );
	} else {
		$years     = round( $age_days / 365, 1 );
		/* translators: %s: number of years */
		$age_label = sprintf( __( '%s yrs ago', 'devnahian' ), $years );
	}

	$rows[] = array(
		'ID'            => $pid,
		'title'         => get_the_title( $p ),
		'permalink'     => get_permalink( $p ),
		'edit_link'     => get_edit_post_link( $pid ),
		'pub_date'      => get_the_date( 'M j, Y', $p ),
		'pub_ts'        => $pub_ts,
		'age_days'      => $age_days,
		'age_label'     => $age_label,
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

// Sort rows based on selected option.
usort(
	$rows,
	function ( $a, $b ) use ( $sort_by ) {
		switch ( $sort_by ) {
			case 'total':
				return $b['views'] <=> $a['views'];
			case 'v7':
				return $b['v7'] <=> $a['v7'];
			case 'v15':
				return $b['v15'] <=> $a['v15'];
			case 'v30':
				return $b['v30'] <=> $a['v30'];
			case 'trend':
				$ap = null === $a['trend_pct'] ? -999999 : (float) $a['trend_pct'];
				$bp = null === $b['trend_pct'] ? -999999 : (float) $b['trend_pct'];
				if ( $bp === $ap ) {
					return $b['v7'] <=> $a['v7'];
				}
				return $bp <=> $ap;
			case 'newest':
				return $b['pub_ts'] <=> $a['pub_ts'];
			case 'velocity':
			default:
				if ( $b['views_per_day'] === $a['views_per_day'] ) {
					return $b['views'] <=> $a['views'];
				}
				return $b['views_per_day'] <=> $a['views_per_day'];
		}
	}
);

// Summary stats for the top highlight cards.
$total_count = count( $rows );
$avg_vpd     = 0;
if ( $total_count > 0 ) {
	$sum_vpd = array_sum( array_column( $rows, 'views_per_day' ) );
	$avg_vpd = round( $sum_vpd / $total_count, 2 );
}
$top_performer = ! empty( $rows ) ? $rows[0] : null;
$sum_7d        = array_sum( array_column( $rows, 'v7' ) );
$sum_prev_7d   = array_sum( array_column( $rows, 'prev_v7' ) );
$site_diff_7d  = $sum_7d - $sum_prev_7d;
$form_base_url = admin_url( 'edit.php' );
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
	.dnth-rank-table th { background: #f8fafc; text-align: left; padding: 12px 12px; font-size: 11.5px; font-weight: 700; color: #475569; border-bottom: 1px solid #e2e8f0; text-transform: uppercase; letter-spacing: 0.03em; white-space: nowrap; }
	.dnth-rank-table td { padding: 12px 12px; border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #1e293b; vertical-align: middle; }
	.dnth-rank-table tr:last-child td { border-bottom: none; }
	.dnth-rank-table tr:hover td { background: #f8fafc; }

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
</style>

<div class="dnth-rank-summary">
	<div class="dnth-rank-card">
		<span><?php esc_html_e( 'Ranked Posts', 'devnahian' ); ?></span>
		<strong><?php echo esc_html( number_format_i18n( $total_count ) ); ?></strong>
		<small><?php esc_html_e( 'Published posts analyzed', 'devnahian' ); ?></small>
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

		<select name="rank_age" onchange="this.form.submit()">
			<option value="all" <?php selected( $age_filter, 'all' ); ?>><?php esc_html_e( 'All Time', 'devnahian' ); ?></option>
			<option value="7d" <?php selected( $age_filter, '7d' ); ?>><?php esc_html_e( 'Published Last 7 Days', 'devnahian' ); ?></option>
			<option value="30d" <?php selected( $age_filter, '30d' ); ?>><?php esc_html_e( 'Published Last 30 Days', 'devnahian' ); ?></option>
			<option value="90d" <?php selected( $age_filter, '90d' ); ?>><?php esc_html_e( 'Published Last 90 Days', 'devnahian' ); ?></option>
		</select>

		<input type="search" name="rank_s" value="<?php echo esc_attr( $search_q ); ?>" placeholder="<?php esc_attr_e( 'Search post title...', 'devnahian' ); ?>" />
		<button type="submit" class="button button-primary"><?php esc_html_e( 'Filter', 'devnahian' ); ?></button>
	</form>
</div>

<div class="dnth-rank-table-wrap">
	<?php if ( empty( $rows ) ) : ?>
		<p style="padding:24px;margin:0;color:#64748b;text-align:center;">
			<?php esc_html_e( 'No published posts found matching your filter.', 'devnahian' ); ?>
		</p>
	<?php else : ?>
		<?php
		$max_vpd = max( array_column( $rows, 'views_per_day' ) );
		if ( $max_vpd <= 0 ) {
			$max_vpd = 1;
		}
		?>
		<table class="dnth-rank-table">
			<thead>
				<tr>
					<th style="width:52px;"><?php esc_html_e( 'Rank', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Post Title', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Published', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Total', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Last 7 Days', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Last 15 Days', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Last 30 Days', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Trend (7d vs Prev 7d)', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Views / Day', 'devnahian' ); ?></th>
					<th><?php esc_html_e( 'Status', 'devnahian' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $idx => $row ) : ?>
					<?php
					$rank      = $idx + 1;
					$rank_cls  = $rank <= 3 ? 'is-top-' . $rank : '';
					$vpd       = (float) $row['views_per_day'];
					$bar_width = min( 100, round( ( $vpd / $max_vpd ) * 100 ) );

					// Trend pill (Up / Down / Flat).
					$t_diff = (int) $row['trend_diff'];
					$t_pct  = $row['trend_pct'];

					// Determine performance badge relative to site average.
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
					?>
					<tr>
						<td>
							<span class="dnth-rank-num <?php echo esc_attr( $rank_cls ); ?>">
								<?php echo esc_html( $rank ); ?>
							</span>
						</td>
						<td style="min-width:220px;">
							<a href="<?php echo esc_url( $row['permalink'] ); ?>" target="_blank" rel="noopener noreferrer" style="font-weight:600;text-decoration:none;color:#0f172a;">
								<?php echo esc_html( $row['title'] ); ?>
							</a>
							<?php if ( $row['edit_link'] ) : ?>
								<div style="margin-top:3px;font-size:11.5px;">
									<a href="<?php echo esc_url( $row['edit_link'] ); ?>" style="color:#64748b;text-decoration:none;">
										<?php esc_html_e( 'Edit Post', 'devnahian' ); ?>
									</a>
								</div>
							<?php endif; ?>
						</td>
						<td style="white-space:nowrap;">
							<strong><?php echo esc_html( $row['age_label'] ); ?></strong>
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