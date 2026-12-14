<?php
/**
 * Reusable Analytics UI Component Renderers
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_format_duration_seconds' ) ) {
	/**
	 * Format seconds into a compact human-readable duration (e.g. "45s" or "2m 15s").
	 *
	 * @param int $seconds Duration in seconds.
	 * @return string
	 */
	function devnahian_format_duration_seconds( $seconds ) {
		$seconds = max( 0, (int) $seconds );
		if ( $seconds <= 0 ) {
			return '—';
		}
		if ( $seconds < 60 ) {
			return $seconds . 's';
		}
		$mins = (int) floor( $seconds / 60 );
		$secs = $seconds % 60;
		return $secs > 0 ? sprintf( '%dm %ds', $mins, $secs ) : sprintf( '%dm', $mins );
	}
}

if ( ! function_exists( 'devnahian_render_day_diff_badge' ) ) {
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
}

if ( ! function_exists( 'devnahian_render_today_top20_cards' ) ) {
	/**
	 * Render Today Top 20 Posts as clean cards below Post Milestones.
	 *
	 * @param array<int,array<string,mixed>> $rows        Full leaderboard rows.
	 * @param int                            $total_posts Total published posts count.
	 * @return string HTML markup.
	 */
	function devnahian_render_today_top20_cards( $rows, $total_posts = 0 ) {
		$today_map = function_exists( 'devnahian_get_window_post_views' ) ? devnahian_get_window_post_views( 1, 0 ) : array();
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
					<p><?php esc_html_e( 'Top 20 posts today with overall post ranking, rank movement, and average read duration.', 'devnahian' ); ?></p>
				</div>
				<span class="dnth-today20-pill">
					<?php
					printf(
						/* translators: %s: Number of top posts today. */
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
						$avg_dur      = (int) ( $post_item['avg_duration'] ?? 0 );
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
											/* translators: 1: Overall rank, 2: Total published posts. */
											esc_html__( 'Overall Rank: #%1$s / %2$s', 'devnahian' ),
											esc_html( number_format_i18n( $overall_rank ) ),
											esc_html( number_format_i18n( $total_cnt ) )
										);
									}
									?>
								</span>

								<?php if ( 'up' === $rank_move && $rank_delta > 0 ) : ?>
									<span class="dnth-rank-sign is-up">&#9650; +<?php echo esc_html( number_format_i18n( $rank_delta ) ); ?></span>
								<?php elseif ( 'down' === $rank_move && $rank_delta < 0 ) : ?>
									<span class="dnth-rank-sign is-down">&#9660; <?php echo esc_html( number_format_i18n( $rank_delta ) ); ?></span>
								<?php elseif ( 'new' === $rank_move ) : ?>
									<span class="dnth-rank-sign is-new">&#9733; NEW</span>
								<?php else : ?>
									<span class="dnth-rank-sign is-flat">&#8212; 0</span>
								<?php endif; ?>
							</div>

							<h4 class="dnth-today20-title">
								<?php if ( '' !== $target_url ) : ?>
									<a href="<?php echo esc_url( $target_url ); ?>"><?php echo esc_html( (string) $post_item['title'] ); ?></a>
								<?php else : ?>
									<?php echo esc_html( (string) $post_item['title'] ); ?>
								<?php endif; ?>
							</h4>

							<div class="dnth-today20-meta">
								<span class="dnth-today20-total">
									<?php
									printf(
										/* translators: %s: Total views count. */
										esc_html__( '%s total views', 'devnahian' ),
										esc_html( number_format_i18n( $all_views ) )
									);
									?>
									<?php if ( $avg_dur > 0 ) : ?>
										&bull; <strong><?php echo esc_html( devnahian_format_duration_seconds( $avg_dur ) ); ?></strong> <?php esc_html_e( 'avg', 'devnahian' ); ?>
									<?php endif; ?>
								</span>
								<span class="dnth-today20-score <?php echo esc_attr( $tone_cls ); ?>">
									<?php echo esc_html( number_format_i18n( $q_score, 1 ) . '/10' ); ?>
								</span>
							</div>

							<div class="dnth-today20-actions">
								<?php if ( '' !== $edit_url ) : ?>
									<a href="<?php echo esc_url( $edit_url ); ?>" class="dnth-today20-link"><?php esc_html_e( 'Edit Post', 'devnahian' ); ?></a>
								<?php endif; ?>
								<?php if ( '' !== $view_url ) : ?>
									<a href="<?php echo esc_url( $view_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-today20-link is-ghost"><?php esc_html_e( 'View Live', 'devnahian' ); ?> &rarr;</a>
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
}

if ( ! function_exists( 'devnahian_render_7day_trending_list' ) ) {
	/**
	 * Render a clean list card for top 7-day trending posts.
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
}

if ( ! function_exists( 'devnahian_render_leaderboard_sort_header' ) ) {
	/**
	 * Build clickable column header link for Leaderboard sorting/filtering.
	 *
	 * @param string $col_key      Column key.
	 * @param string $label        Visible column header label.
	 * @param string $curr_orderby Active orderby key.
	 * @param string $curr_order   Active order direction.
	 * @param string $base_url     Base admin URL.
	 * @return string HTML markup.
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
			'<a href="%1$s" class="dnth-sort-link %2$s"><span>%3$s</span><span class="dnth-sort-arrow" aria-hidden="true">%4$s</span></a>',
			esc_url( $url ),
			$is_current ? 'is-sorted' : '',
			esc_html( $label ),
			esc_html( $arrow )
		);
	}
}