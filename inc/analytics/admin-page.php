<?php
/**
 * Main Admin Dashboard Shell & Tab Router
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_get_today_combined_views_comparison' ) ) {
	/**
	 * Calculate today's combined (Posts + Pages/CPTs) views and compare against yesterday.
	 *
	 * @return array{today_total:int,today_posts:int,today_pages:int,yesterday_total:int,diff:int,pct:float|null}
	 */
	function devnahian_get_today_combined_views_comparison() {
		$today_key     = function_exists( 'devnahian_analytics_date_key' ) ? devnahian_analytics_date_key( 'now' ) : wp_date( 'Y-m-d' );
		$yesterday_key = function_exists( 'devnahian_analytics_date_key' ) ? devnahian_analytics_date_key( '-1 days' ) : wp_date( 'Y-m-d', strtotime( '-1 day' ) );

		// 1. Today's Post Views.
		$today_post_views = 0;
		$today_post_opt   = get_option( 'dnth_today_post_views', array() );
		if ( is_array( $today_post_opt ) && ( $today_post_opt['date'] ?? '' ) === $today_key ) {
			$today_post_views = absint( $today_post_opt['views'] ?? 0 );
		}

		// 2. Today's Page & CPT Views.
		$today_page_views = 0;
		$today_page_opt   = get_option( 'dnth_today_page_views', array() );
		if ( is_array( $today_page_opt ) && ( $today_page_opt['date'] ?? '' ) === $today_key && ! empty( $today_page_opt['page_ids'] ) && is_array( $today_page_opt['page_ids'] ) ) {
			foreach ( $today_page_opt['page_ids'] as $cnt ) {
				$today_page_views += absint( $cnt );
			}
		}

		// Fallback check against daily logs so counts never under-report.
		$post_log = get_option( 'dnth_daily_post_view_log', array() );
		if ( is_array( $post_log ) && ! empty( $post_log[ $today_key ] ) && is_array( $post_log[ $today_key ] ) ) {
			$log_today_posts = 0;
			foreach ( $post_log[ $today_key ] as $cnt ) {
				$log_today_posts += absint( $cnt );
			}
			if ( $log_today_posts > $today_post_views ) {
				$today_post_views = $log_today_posts;
			}
		}

		$page_log = get_option( 'dnth_daily_page_view_log', array() );
		if ( is_array( $page_log ) && ! empty( $page_log[ $today_key ] ) && is_array( $page_log[ $today_key ] ) ) {
			$log_today_pages = 0;
			foreach ( $page_log[ $today_key ] as $cnt ) {
				$log_today_pages += absint( $cnt );
			}
			if ( $log_today_pages > $today_page_views ) {
				$today_page_views = $log_today_pages;
			}
		}

		// 3. Yesterday's Combined Views (Posts + Pages/CPTs).
		$yesterday_post_views = 0;
		if ( is_array( $post_log ) && ! empty( $post_log[ $yesterday_key ] ) && is_array( $post_log[ $yesterday_key ] ) ) {
			foreach ( $post_log[ $yesterday_key ] as $cnt ) {
				$yesterday_post_views += absint( $cnt );
			}
		}

		$yesterday_page_views = 0;
		if ( is_array( $page_log ) && ! empty( $page_log[ $yesterday_key ] ) && is_array( $page_log[ $yesterday_key ] ) ) {
			foreach ( $page_log[ $yesterday_key ] as $cnt ) {
				$yesterday_page_views += absint( $cnt );
			}
		}

		$today_total     = $today_post_views + $today_page_views;
		$yesterday_total = $yesterday_post_views + $yesterday_page_views;
		$diff            = $today_total - $yesterday_total;

		$pct = null;
		if ( $yesterday_total > 0 ) {
			$pct = round( ( $diff / $yesterday_total ) * 100, 1 );
		} elseif ( $today_total > 0 ) {
			$pct = 100.0;
		}

		return array(
			'today_total'     => $today_total,
			'today_posts'     => $today_post_views,
			'today_pages'     => $today_page_views,
			'yesterday_total' => $yesterday_total,
			'diff'            => $diff,
			'pct'             => $pct,
		);
	}
}

if ( ! function_exists( 'devnahian_render_post_analytics_page' ) ) {
	/**
	 * Render Posts -> Analytics admin page and load the active tab template.
	 */
	function devnahian_render_post_analytics_page() {
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'devnahian' ) );
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$active_period = isset( $_GET['period'] ) ? sanitize_key( wp_unslash( $_GET['period'] ) ) : 'milestones';
		$allowed_tabs  = array(
			'milestones'  => array(
				'label'   => __( 'Post Milestones', 'devnahian' ),
				'compare' => __( 'Milestone share across all published posts • +N = newly crossed today • Today Top 20 cards below', 'devnahian' ),
				'empty'   => __( 'No published posts found.', 'devnahian' ),
				'file'    => 'tab-milestones.php',
			),
			'leaderboard' => array(
				'label'   => __( 'Leaderboard', 'devnahian' ),
				'compare' => __( 'Top 20 period filter + Category filter + Post Search + Avg. View Duration + 7-Day Trending List', 'devnahian' ),
				'empty'   => __( 'No published posts match the current view.', 'devnahian' ),
				'file'    => 'tab-leaderboard.php',
			),
			'pages'       => array(
				'label'   => __( 'Page & CPT Views', 'devnahian' ),
				'compare' => __( 'Ordered by Today Views • Pages & Custom Post Types (lessons excluded)', 'devnahian' ),
				'empty'   => __( 'No published pages or custom post types found.', 'devnahian' ),
				'file'    => 'tab-pages.php',
			),
			'days30'      => array(
				'label'   => __( '30-Day Daily Views', 'devnahian' ),
				'compare' => __( 'Per-day Total Views, Post Views & Page/CPT Views compared against previous day', 'devnahian' ),
				'empty'   => __( 'No daily view data recorded yet.', 'devnahian' ),
				'file'    => 'tab-days30.php',
			),
			'search_idx'  => array(
				'label'   => __( 'Auto Index Status', 'devnahian' ),
				'compare' => __( 'Automatic: Google Search visits + Googlebot crawls + Background HTTP/SEO readiness audit', 'devnahian' ),
				'empty'   => __( 'No posts match the current auto-index filter.', 'devnahian' ),
				'file'    => 'tab-search-idx.php',
			),
			'tools'       => array(
				'label'   => __( 'Tools', 'devnahian' ),
				'compare' => __( 'Individual Today Used and Overall Used counts across all browser tools', 'devnahian' ),
				'empty'   => __( 'No tools found.', 'devnahian' ),
				'file'    => 'tab-tools.php',
			),
		);

		if ( ! isset( $allowed_tabs[ $active_period ] ) ) {
			$active_period = 'milestones';
		}

		$analytics_dir  = defined( 'DNTH_ANALYTICS_DIR' ) ? DNTH_ANALYTICS_DIR : trailingslashit( get_template_directory() ) . 'inc/analytics/';
		$bundle         = function_exists( 'devnahian_get_posts_analytics_bundle' )
			? devnahian_get_posts_analytics_bundle()
			: array( 'total_posts' => 0 );
		$total_posts    = (int) ( $bundle['total_posts'] ?? 0 );
		$today_summary  = function_exists( 'devnahian_get_today_post_views_summary' )
			? devnahian_get_today_post_views_summary()
			: array( 'views' => 0, 'avg_duration' => 0 );
		$today_avg_sec  = (int) ( $today_summary['avg_duration'] ?? 0 );
		$today_avg_text = function_exists( 'devnahian_format_duration_seconds' )
			? devnahian_format_duration_seconds( $today_avg_sec )
			: ( $today_avg_sec > 0 ? $today_avg_sec . 's' : '—' );

		$combined       = devnahian_get_today_combined_views_comparison();
		$comb_total     = (int) $combined['today_total'];
		$comb_posts     = (int) $combined['today_posts'];
		$comb_pages     = (int) $combined['today_pages'];
		$comb_yest      = (int) $combined['yesterday_total'];
		$comb_diff      = (int) $combined['diff'];
		$comb_pct       = $combined['pct'];

		$base_url       = admin_url( 'edit.php?page=devnahian-post-analytics' );
		?>
		<div class="wrap dnth-analytics-wrap">
			<div class="dnth-today-card">
				<div class="dnth-today-copy">
					<span class="dnth-today-eyebrow">
						<span class="dnth-today-eyebrow-dot" aria-hidden="true"></span>
						<span><?php echo esc_html( wp_date( get_option( 'date_format' ) ) ); ?></span>
					</span>
					<h2><?php esc_html_e( "Today's Total Site Views (Posts + Pages)", 'devnahian' ); ?></h2>
					<p>
						<?php
						printf(
							/* translators: 1: Today post views, 2: Today page/CPT views, 3: Yesterday combined views. */
							esc_html__( 'Posts: %1$s • Pages & CPTs: %2$s • Yesterday Total: %3$s (resets at 12:00 AM site time)', 'devnahian' ),
							'<strong>' . esc_html( number_format_i18n( $comb_posts ) ) . '</strong>',
							'<strong>' . esc_html( number_format_i18n( $comb_pages ) ) . '</strong>',
							'<strong>' . esc_html( number_format_i18n( $comb_yest ) ) . '</strong>'
						);
						?>
					</p>
				</div>

				<div style="display:flex;align-items:stretch;gap:14px;flex-wrap:wrap;">
					<div class="dnth-today-stat">
						<strong><?php echo esc_html( number_format_i18n( $comb_total ) ); ?></strong>
						<span><?php esc_html_e( 'Total Views Today', 'devnahian' ); ?></span>

						<div style="margin-top:8px;">
							<?php if ( null === $comb_pct ) : ?>
								<span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:700;background:rgba(148,163,184,0.18);color:#cbd5e1;border:1px solid rgba(148,163,184,0.35);">
									&#8212; <?php esc_html_e( 'No data yesterday', 'devnahian' ); ?>
								</span>
							<?php elseif ( $comb_diff > 0 ) : ?>
								<span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:800;background:rgba(16,185,129,0.22);color:#6ee7b7;border:1px solid rgba(52,211,153,0.45);">
									&#9650; +<?php echo esc_html( number_format_i18n( (float) $comb_pct, 1 ) ); ?>% (+<?php echo esc_html( number_format_i18n( $comb_diff ) ); ?> <?php esc_html_e( 'vs yesterday', 'devnahian' ); ?>)
								</span>
							<?php elseif ( $comb_diff < 0 ) : ?>
								<span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:800;background:rgba(239,68,68,0.22);color:#fca5a5;border:1px solid rgba(248,113,113,0.45);">
									&#9660; <?php echo esc_html( number_format_i18n( (float) $comb_pct, 1 ) ); ?>% (<?php echo esc_html( number_format_i18n( $comb_diff ) ); ?> <?php esc_html_e( 'vs yesterday', 'devnahian' ); ?>)
								</span>
							<?php else : ?>
								<span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:999px;font-size:11.5px;font-weight:800;background:rgba(148,163,184,0.18);color:#e2e8f0;border:1px solid rgba(148,163,184,0.35);">
									&#8212; 0.0% (<?php esc_html_e( 'same as yesterday', 'devnahian' ); ?>)
								</span>
							<?php endif; ?>
						</div>
					</div>

					<div class="dnth-today-stat" style="display:flex;flex-direction:column;justify-content:center;">
						<strong style="color:#34d399;"><?php echo esc_html( $today_avg_text ); ?></strong>
						<span><?php esc_html_e( 'Avg. Read Time Today', 'devnahian' ); ?></span>
					</div>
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

			<div class="dnth-top-section">
				<div class="dnth-top-tabs-row">
					<nav class="dnth-top-tabs" aria-label="<?php esc_attr_e( 'Analytics Sections', 'devnahian' ); ?>">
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
							<a href="<?php echo esc_url( $tab_url ); ?>" class="dnth-top-tab-btn <?php echo $is_current ? 'is-active' : ''; ?>" <?php echo $is_current ? 'aria-current="page"' : ''; ?>>
								<?php echo esc_html( $tab_info['label'] ); ?>
							</a>
						<?php endforeach; ?>
					</nav>

					<span class="dnth-top-compare-note">
						<?php echo esc_html( $allowed_tabs[ $active_period ]['compare'] ); ?>
					</span>
				</div>

				<?php
				$tab_file_name = (string) ( $allowed_tabs[ $active_period ]['file'] ?? '' );
				if ( '' !== $tab_file_name ) {
					if ( 'tab-tools.php' === $tab_file_name && 'tools' !== $active_period ) {
						// Do not render Tools tab when another tab is active.
					} else {
						$tab_file_path = $analytics_dir . 'tabs/' . $tab_file_name;
						if ( file_exists( $tab_file_path ) ) {
							include $tab_file_path;
						}
					}
				}
				?>
			</div>
		</div>
		<?php
	}
}