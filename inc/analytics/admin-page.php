<?php
/**
 * Main Admin Dashboard Shell & Tab Router
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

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
			'compare' => __( 'Top 20 period filter + Category filter + Post Search + 7-Day Trending List', 'devnahian' ),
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
			'compare' => __( '100% Automatic: Google Search visits + Googlebot crawls + Background HTTP/SEO readiness audit', 'devnahian' ),
			'empty'   => __( 'No posts match the current auto-index filter.', 'devnahian' ),
			'file'    => 'tab-search-idx.php',
		),
	);

	if ( ! isset( $allowed_tabs[ $active_period ] ) ) {
		$active_period = 'milestones';
	}

	$bundle        = devnahian_get_posts_analytics_bundle();
	$total_posts   = (int) $bundle['total_posts'];
	$today_summary = devnahian_get_today_post_views_summary();
	$base_url      = admin_url( 'edit.php?page=devnahian-post-analytics' );
	?>
	<div class="wrap dnth-analytics-wrap">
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
						esc_html__( 'Tracking performance across %s published posts.', 'devnahian' ),
						'<strong>' . esc_html( number_format_i18n( $total_posts ) ) . '</strong>'
					);
					?>
				</p>
			</div>
		</div>

		<div class="dnth-top-section">
			<div class="dnth-top-tabs-row">
				<div class="dnth-top-tabs" role="tablist">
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

			<?php
			$tab_file_path = DNTH_ANALYTICS_DIR . 'tabs/' . $allowed_tabs[ $active_period ]['file'];
			if ( file_exists( $tab_file_path ) ) {
				include $tab_file_path;
			}
			?>
		</div>
	</div>
	<?php
}