<?php
/**
 * Devnahian functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'DEVNAHIAN_VERSION' ) ) {
	define( 'DEVNAHIAN_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function devnahian_setup() {
	load_theme_textdomain( 'devnahian', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );

	add_theme_support( 'post-thumbnails', array( 'post', 'tutorial', 'themes', 'plugins', 'projects' ) );

	register_nav_menus(
		array(
			'menu-1'   => esc_html__( 'Primary', 'devnahian' ),
			'footer-1' => esc_html__( 'Footer 1', 'devnahian' ),
			'footer-2' => esc_html__( 'Footer 2', 'devnahian' ),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	add_theme_support(
		'custom-background',
		apply_filters(
			'devnahian_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'devnahian_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * @global int $content_width
 */
function devnahian_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'devnahian_content_width', 640 );
}
add_action( 'after_setup_theme', 'devnahian_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function devnahian_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'devnahian' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'devnahian' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'devnahian_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function devnahian_scripts() {
	wp_enqueue_style(
		'devnahian-theme-style',
		get_template_directory_uri() . '/assets/css/style.css',
		array(),
		DEVNAHIAN_VERSION,
		'all'
	);

	// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style(
		'devnahian-google-font',
		'https://fonts.googleapis.com/css?family=Muli:300,400,500,600,700,800,900&display=swap',
		array(),
		null,
		'all'
	);

	wp_enqueue_script(
		'devnahian-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array( 'jquery' ),
		DEVNAHIAN_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_scripts' );

/**
 * Universal Live Tool Usage Counter (Cache-Proof GET + POST REST API with Today & Overall Stats)
 */
if ( ! function_exists( 'devnahian_get_tool_usage_count' ) ) {
	function devnahian_get_tool_usage_count( $post_id ) {
		return absint( get_post_meta( absint( $post_id ), '_dnth_tool_usage_count', true ) );
	}
}

if ( ! function_exists( 'devnahian_get_tool_today_count' ) ) {
	function devnahian_get_tool_today_count( $post_id ) {
		$post_id = absint( $post_id );
		if ( $post_id <= 0 ) {
			return 0;
		}
		$today_key = wp_date( 'Y-m-d' );
		$daily_map = get_post_meta( $post_id, '_dnth_tool_daily_usage', true );
		if ( ! is_array( $daily_map ) ) {
			return 0;
		}
		return isset( $daily_map[ $today_key ] ) ? absint( $daily_map[ $today_key ] ) : 0;
	}
}

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'dnth/v1',
			'/tool-use',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => function ( WP_REST_Request $request ) {
						$post_id = absint( $request->get_param( 'post_id' ) );
						if ( $post_id <= 0 || 'publish' !== get_post_status( $post_id ) ) {
							return new WP_REST_Response( array( 'ok' => false ), 200 );
						}
						return new WP_REST_Response(
							array(
								'ok'    => true,
								'today' => devnahian_get_tool_today_count( $post_id ),
								'count' => devnahian_get_tool_usage_count( $post_id ),
							),
							200
						);
					},
					'permission_callback' => '__return_true',
				),
				array(
					'methods'             => 'POST',
					'callback'            => function ( WP_REST_Request $request ) {
						$params  = $request->get_json_params();
						$post_id = isset( $params['post_id'] ) ? absint( $params['post_id'] ) : 0;

						if ( $post_id <= 0 || 'publish' !== get_post_status( $post_id ) ) {
							return new WP_REST_Response( array( 'ok' => false ), 200 );
						}

						$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
						if ( '' === trim( $ua ) || preg_match( '/(bot|crawl|spider|slurp|curl|wget|python|headless|lighthouse)/i', $ua ) ) {
							return new WP_REST_Response( array( 'ok' => false ), 200 );
						}

						$ip_raw  = isset( $_SERVER['HTTP_CF_CONNECTING_IP'] )
							? sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_CONNECTING_IP'] ) )
							: ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' );
						$dedup   = 'dnth_tu_' . md5( $post_id . '|' . $ip_raw . '|' . $ua );
						$overall = absint( get_post_meta( $post_id, '_dnth_tool_usage_count', true ) );
						$today_k = wp_date( 'Y-m-d' );
						$today_c = devnahian_get_tool_today_count( $post_id );

						if ( false === get_transient( $dedup ) ) {
							set_transient( $dedup, 1, 10 * MINUTE_IN_SECONDS );
							++$overall;
							++$today_c;
							update_post_meta( $post_id, '_dnth_tool_usage_count', $overall );
							update_post_meta( $post_id, '_dnth_tool_daily_usage', array( $today_k => $today_c ) );
							delete_transient( 'dnth_tools_summary_' . $today_k );
						}

						return new WP_REST_Response(
							array(
								'ok'    => true,
								'today' => $today_c,
								'count' => $overall,
							),
							200
						);
					},
					'permission_callback' => '__return_true',
				),
			)
		);
	}
);

if ( ! function_exists( 'devnahian_get_tools_usage_summary_list' ) ) {
	/**
	 * Fast, timeout-safe helper to collect Today & Overall usage stats for all tool pages.
	 *
	 * @return array{
	 *   rows: array<int, array{id: int, title: string, tool_name: string, url: string, today: int, overall: int}>,
	 *   total_today: int,
	 *   total_overall: int
	 * }
	 */
	function devnahian_get_tools_usage_summary_list() {
		$today_key = wp_date( 'Y-m-d' );
		$cache_key = 'dnth_tools_summary_' . $today_key;
		$cached    = get_transient( $cache_key );

		if ( is_array( $cached ) && isset( $cached['rows'], $cached['total_today'], $cached['total_overall'] ) ) {
			return $cached;
		}

		$theme         = wp_get_theme();
		$templates_map = method_exists( $theme, 'get_page_templates' ) ? (array) $theme->get_page_templates() : array();

		$tool_template_files = array();
		foreach ( $templates_map as $tpl_file => $tpl_label ) {
			if ( 0 === stripos( trim( (string) $tpl_label ), 'Tool -' ) ) {
				$tool_template_files[] = (string) $tpl_file;
			}
		}

		$meta_query = array(
			array(
				'key'     => '_dnth_tool_usage_count',
				'compare' => 'EXISTS',
			),
		);

		if ( ! empty( $tool_template_files ) ) {
			$meta_query = array(
				'relation' => 'OR',
				array(
					'key'     => '_dnth_tool_usage_count',
					'compare' => 'EXISTS',
				),
				array(
					'key'     => '_wp_page_template',
					'value'   => $tool_template_files,
					'compare' => 'IN',
				),
			);
		}

		$posts = get_posts(
			array(
				'post_type'              => array( 'page', 'post' ),
				'post_status'            => 'publish',
				'posts_per_page'         => 100,
				'orderby'                => 'ID',
				'order'                  => 'ASC',
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'suppress_filters'       => false,
				'meta_query'             => $meta_query,
			)
		);

		$rows          = array();
		$total_today   = 0;
		$total_overall = 0;

		if ( is_array( $posts ) ) {
			foreach ( $posts as $post_obj ) {
				if ( ! ( $post_obj instanceof WP_Post ) ) {
					continue;
				}
				$pid        = (int) $post_obj->ID;
				$tpl_file   = (string) get_post_meta( $pid, '_wp_page_template', true );
				$tpl_label  = ( '' !== $tpl_file && isset( $templates_map[ $tpl_file ] ) ) ? (string) $templates_map[ $tpl_file ] : '';
				$clean_name = '' !== $tpl_label ? trim( (string) preg_replace( '/^Tool\s*-\s*/i', '', $tpl_label ) ) : '';
				$title      = get_the_title( $pid );

				$today_val   = devnahian_get_tool_today_count( $pid );
				$overall_val = devnahian_get_tool_usage_count( $pid );

				$total_today   += $today_val;
				$total_overall += $overall_val;

				$rows[] = array(
					'id'        => $pid,
					'title'     => $title,
					'tool_name' => '' !== $clean_name ? $clean_name : $title,
					'url'       => (string) get_permalink( $pid ),
					'today'     => $today_val,
					'overall'   => $overall_val,
				);
			}
		}

		usort(
			$rows,
			static function ( $a, $b ) {
				if ( $b['overall'] !== $a['overall'] ) {
					return $b['overall'] <=> $a['overall'];
				}
				return $b['today'] <=> $a['today'];
			}
		);

		$result = array(
			'rows'          => $rows,
			'total_today'   => $total_today,
			'total_overall' => $total_overall,
		);

		set_transient( $cache_key, $result, 2 * MINUTE_IN_SECONDS );

		return $result;
	}
}

// Modular theme includes.
require get_template_directory() . '/inc/custom-post.php';
require get_template_directory() . '/inc/theme-collection-block.php';
require get_template_directory() . '/inc/php-code-highlighter.php';
require get_template_directory() . '/inc/asset-trimmer.php';
require get_template_directory() . '/inc/analytics.php';

if ( ! function_exists( 'devnahian_get_today_combined_views_comparison' ) ) {
	/**
	 * Calculate today's combined (Posts + Pages/CPTs) views and compare against yesterday.
	 *
	 * @return array{today_total:int,today_posts:int,today_pages:int,yesterday_total:int,diff:int,pct:float|null}
	 */
	function devnahian_get_today_combined_views_comparison() {
		$today_key     = function_exists( 'devnahian_analytics_date_key' ) ? devnahian_analytics_date_key( 'now' ) : wp_date( 'Y-m-d' );
		$yesterday_key = function_exists( 'devnahian_analytics_date_key' ) ? devnahian_analytics_date_key( '-1 days' ) : wp_date( 'Y-m-d', strtotime( '-1 day' ) );

		$today_post_views = 0;
		$today_post_opt   = get_option( 'dnth_today_post_views', array() );
		if ( is_array( $today_post_opt ) && ( $today_post_opt['date'] ?? '' ) === $today_key ) {
			$today_post_views = absint( $today_post_opt['views'] ?? 0 );
		}

		$today_page_views = 0;
		$today_page_opt   = get_option( 'dnth_today_page_views', array() );
		if ( is_array( $today_page_opt ) && ( $today_page_opt['date'] ?? '' ) === $today_key && ! empty( $today_page_opt['page_ids'] ) && is_array( $today_page_opt['page_ids'] ) ) {
			foreach ( $today_page_opt['page_ids'] as $cnt ) {
				$today_page_views += absint( $cnt );
			}
		}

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

/**
 * Block obvious bad scraper/CLI User-Agents on front-end requests.
 */
function devnahian_block_obvious_bad_bots() {
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || is_robots() ) {
		return;
	}

	$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';
	if ( '' === trim( $ua ) ) {
		wp_die(
			esc_html__( 'Forbidden', 'devnahian' ),
			esc_html__( 'Forbidden', 'devnahian' ),
			array( 'response' => 403 )
		);
	}

	if ( preg_match( '/(Googlebot|bingbot|DuckDuckBot|Slurp)/i', $ua ) ) {
		return;
	}

	$blocked_patterns = array(
		'Bytespider',
		'GPTBot',
		'ClaudeBot',
		'CCBot',
		'AhrefsBot',
		'SemrushBot',
		'MJ12bot',
		'DotBot',
		'python-requests',
		'Go-http-client',
		'curl/',
		'Wget/',
	);

	foreach ( $blocked_patterns as $pattern ) {
		if ( false !== stripos( $ua, $pattern ) ) {
			wp_die(
				esc_html__( 'Forbidden', 'devnahian' ),
				esc_html__( 'Forbidden', 'devnahian' ),
				array( 'response' => 403 )
			);
		}
	}
}
add_action( 'template_redirect', 'devnahian_block_obvious_bad_bots', 1 );

/**
 * Restrict username registration containing "blogspot".
 *
 * @param string $user_login Username being registered.
 * @return string
 */
function devnahian_restrict_username_registration( $user_login ) {
	if ( preg_match( '/blogspot/i', (string) $user_login ) ) {
		wp_die(
			esc_html__( 'Registration failed: Usernames containing "blogspot" are not allowed.', 'devnahian' ),
			esc_html__( 'Username Restriction Error', 'devnahian' ),
			array( 'back_link' => true )
		);
	}
	return $user_login;
}
add_filter( 'pre_user_login', 'devnahian_restrict_username_registration' );

/**
 * Allow WebP uploads.
 *
 * @param array<string,string> $mime_types Allowed mime types.
 * @return array<string,string>
 */
function devnahian_allow_webp_uploads( $mime_types ) {
	$mime_types['webp'] = 'image/webp';
	return $mime_types;
}
add_filter( 'upload_mimes', 'devnahian_allow_webp_uploads' );

/**
 * Calculate estimated post reading time in minutes.
 *
 * @param int|null $post_id Optional. Post ID. Defaults to current post.
 * @return int
 */
function devnahian_get_post_reading_time( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$content      = (string) get_post_field( 'post_content', $post_id );
	$word_count   = str_word_count( wp_strip_all_tags( $content ) );
	$reading_time = max( 1, (int) ceil( $word_count / 200 ) );

	return $reading_time;
}

/**
 * Get a clean post excerpt, falling back to post content when empty.
 *
 * @param int|WP_Post|null $post   Post ID or object.
 * @param int              $length Word limit fallback.
 * @return string
 */
function devnahian_get_clean_excerpt( $post = null, $length = 28 ) {
	$post_obj = get_post( $post );
	if ( ! $post_obj ) {
		return '';
	}

	$raw_excerpt = trim( (string) $post_obj->post_excerpt );
	if ( '' !== $raw_excerpt ) {
		$text = wp_strip_all_tags( strip_shortcodes( $raw_excerpt ) );
	} else {
		$text = wp_strip_all_tags( strip_shortcodes( (string) $post_obj->post_content ) );
	}

	$text = (string) preg_replace( '/\s+/', ' ', $text );
	if ( '' === $text ) {
		return '';
	}

	return wp_trim_words( $text, max( 1, (int) $length ), '...' );
}

/**
 * Check if a post with a matching title or slug already exists.
 *
 * @param string $topic Proposed topic or title.
 * @return bool
 */
function devnahian_post_topic_exists( $topic ) {
	global $wpdb;

	$clean_topic = trim( wp_strip_all_tags( (string) $topic ) );
	if ( '' === $clean_topic ) {
		return false;
	}

	$slug = sanitize_title( $clean_topic );
	if ( '' !== $slug ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$slug_exists = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_name = %s LIMIT 1",
				$slug
			)
		);
		if ( $slug_exists ) {
			return true;
		}
	}

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
	$title_exists = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status IN ('publish','draft','pending','future') AND post_title = %s LIMIT 1",
			$clean_topic
		)
	);

	return (bool) $title_exists;
}

/**
 * Remove unnecessary fields from WooCommerce checkout.
 *
 * @param array<string,mixed> $fields Checkout fields.
 * @return array<string,mixed>
 */
function devnahian_remove_checkout_fields( $fields ) {
	unset( $fields['billing']['billing_company'] );
	unset( $fields['billing']['billing_country'] );
	unset( $fields['billing']['billing_address_1'] );
	unset( $fields['billing']['billing_address_2'] );
	unset( $fields['billing']['billing_city'] );
	unset( $fields['billing']['billing_district'] );
	unset( $fields['billing']['billing_postcode'] );
	unset( $fields['order']['order_comments'] );

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'devnahian_remove_checkout_fields' );

/**
 * Handle course retake action safely on template_redirect.
 */
function devnahian_handle_course_retake_action() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Nonce verified below when _wpnonce is present.
	if ( ! isset( $_GET['action'] ) || 'retake_course' !== sanitize_text_field( wp_unslash( $_GET['action'] ) ) ) {
		return;
	}

	if ( ! is_user_logged_in() || ! function_exists( 'tutor_utils' ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['_wpnonce'] ) && ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'devnahian_retake_course' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'devnahian' ) );
	}

	$course_id = (int) get_queried_object_id();
	$user_id   = (int) get_current_user_id();

	if ( $course_id > 0 && $user_id > 0 ) {
		tutor_utils()->delete_course_progress( $user_id, $course_id );
		wp_safe_redirect( get_permalink( $course_id ) );
		exit;
	}
}
add_action( 'template_redirect', 'devnahian_handle_course_retake_action' );

/**
 * Disable support for comments and trackbacks in post types.
 */
function devnahian_disable_all_comments() {
	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'page', 'comments' );
}
add_action( 'init', 'devnahian_disable_all_comments', 100 );

/**
 * Close comments and pings on the front-end.
 *
 * @return bool
 */
function devnahian_disable_comments_status() {
	return false;
}
add_filter( 'comments_open', 'devnahian_disable_comments_status', 20, 2 );
add_filter( 'pings_open', 'devnahian_disable_comments_status', 20, 2 );

/**
 * Hide existing comments.
 *
 * @param array<int,mixed> $comments Existing comments.
 * @return array<int,mixed>
 */
function devnahian_disable_comments_hide_existing( $comments ) {
	return array();
}
add_filter( 'comments_array', 'devnahian_disable_comments_hide_existing', 10, 2 );

/**
 * Add Featured Image column to the All Posts admin list.
 *
 * @param array<string,string> $columns   Existing admin columns.
 * @param string               $post_type Current post type slug.
 * @return array<string,string>
 */
function devnahian_add_post_admin_columns( $columns, $post_type = 'post' ) {
	if ( 'post' !== $post_type ) {
		return $columns;
	}

	$columns['devnahian_post_thumb'] = esc_html__( 'Featured Image', 'devnahian' );
	return $columns;
}
add_filter( 'manage_posts_columns', 'devnahian_add_post_admin_columns', 20, 2 );
add_filter( 'manage_edit-post_columns', 'devnahian_add_post_admin_columns', 20, 1 );

/**
 * Render Featured Image column content for Posts.
 *
 * @param string $column  Column identifier.
 * @param int    $post_id Current post ID.
 */
function devnahian_render_post_admin_columns( $column, $post_id ) {
	if ( 'devnahian_post_thumb' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo wp_kses_post( get_the_post_thumbnail( $post_id, array( 50, 50 ) ) );
		} else {
			esc_html_e( 'No Image', 'devnahian' );
		}
	}
}
add_action( 'manage_posts_custom_column', 'devnahian_render_post_admin_columns', 20, 2 );

/**
 * Output inline CSS for custom admin column on the Posts list screen.
 */
function devnahian_admin_column_css() {
	?>
	<style>
		.column-devnahian_post_thumb img {
			border-radius: 4px;
			border: 1px solid #ddd;
			max-width: 50px;
			height: auto;
		}
		.column-devnahian_post_thumb {
			width: 60px;
		}
	</style>
	<?php
}
add_action( 'admin_print_styles-edit.php', 'devnahian_admin_column_css' );

/**
 * Localize AJAX settings for single post emoji ratings.
 */
function devnahian_localize_post_rating_script() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	wp_localize_script(
		'devnahian-main',
		'dnthRatingAjax',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'thanks'  => esc_html__( 'Thanks for rating!', 'devnahian' ),
			'updated' => esc_html__( 'Rating updated!', 'devnahian' ),
			'copied'  => esc_html__( 'Link copied!', 'devnahian' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'devnahian_localize_post_rating_script', 20 );

/**
 * Handle AJAX emoji rating submissions on single posts with rate limiting.
 */
function devnahian_handle_emoji_rating() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified below.
	$post_id = isset( $_POST['post_id'] ) ? absint( wp_unslash( $_POST['post_id'] ) ) : 0;
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$reaction = isset( $_POST['reaction'] ) ? sanitize_key( wp_unslash( $_POST['reaction'] ) ) : '';
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$previous = isset( $_POST['previous'] ) ? sanitize_key( wp_unslash( $_POST['previous'] ) ) : '';
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

	if ( ! $post_id || ! wp_verify_nonce( $nonce, 'dnth_rate_post_' . $post_id ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Invalid request.', 'devnahian' ) ), 403 );
	}

	if ( 'publish' !== get_post_status( $post_id ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Invalid post.', 'devnahian' ) ), 400 );
	}

	$allowed = array( 'love', 'fire', 'clap', 'bulb', 'meh' );
	if ( ! in_array( $reaction, $allowed, true ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Invalid reaction.', 'devnahian' ) ), 400 );
	}

	$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$ip_hash = '' !== $ip ? md5( $ip . '|' . wp_salt( 'auth' ) ) : 'unknown';

	$limit_key   = 'dnth_rl_' . $post_id . '_' . $ip_hash;
	$use_obj_ext = wp_using_ext_object_cache();

	if ( $use_obj_ext ) {
		if ( false !== wp_cache_get( $limit_key, 'devnahian_rate' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Please wait a moment before rating again.', 'devnahian' ) ), 429 );
		}
		wp_cache_set( $limit_key, 1, 'devnahian_rate', 60 );
	} elseif ( false !== get_transient( $limit_key ) ) {
		wp_send_json_error( array( 'message' => esc_html__( 'Please wait a moment before rating again.', 'devnahian' ) ), 429 );
	} else {
		set_transient( $limit_key, 1, 60 );
	}

	if ( $previous && in_array( $previous, $allowed, true ) && $previous !== $reaction ) {
		$prev_meta  = '_dnth_emoji_' . $previous;
		$prev_count = max( 0, absint( get_post_meta( $post_id, $prev_meta, true ) ) - 1 );
		update_post_meta( $post_id, $prev_meta, $prev_count );
	}

	$meta_key  = '_dnth_emoji_' . $reaction;
	$new_count = absint( get_post_meta( $post_id, $meta_key, true ) ) + 1;
	update_post_meta( $post_id, $meta_key, $new_count );

	$counts = array();
	foreach ( $allowed as $key ) {
		$counts[ $key ] = absint( get_post_meta( $post_id, '_dnth_emoji_' . $key, true ) );
	}

	wp_send_json_success(
		array(
			'counts' => $counts,
		)
	);
}
add_action( 'wp_ajax_dnth_rate_post', 'devnahian_handle_emoji_rating' );
add_action( 'wp_ajax_nopriv_dnth_rate_post', 'devnahian_handle_emoji_rating' );

/**
 * Register rewrite tag and rule for /plugins/<slug>/.
 */
function devnahian_register_wporg_plugin_single_route() {
	add_rewrite_tag( '%dnth_wporg_plugin_slug%', '([a-z0-9-]+)' );
	add_rewrite_rule(
		'^plugins/([a-z0-9-]+)/?$',
		'index.php?dnth_wporg_plugin_slug=$matches[1]',
		'top'
	);
}
add_action( 'init', 'devnahian_register_wporg_plugin_single_route', 20 );

/**
 * Allow dnth_wporg_plugin_slug in public query vars.
 *
 * @param array<int,string> $vars Public query vars.
 * @return array<int,string>
 */
function devnahian_add_wporg_plugin_query_var( $vars ) {
	$vars[] = 'dnth_wporg_plugin_slug';
	return $vars;
}
add_filter( 'query_vars', 'devnahian_add_wporg_plugin_query_var' );

/**
 * Override 404 and serve single-plugins.php when a matching WP.org plugin slug is requested.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function devnahian_serve_wporg_plugin_single_template( $template ) {
	global $wp_query;

	$slug = (string) get_query_var( 'dnth_wporg_plugin_slug' );
	if ( '' === $slug && isset( $_SERVER['REQUEST_URI'] ) ) {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$req_path  = (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH );
		$home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		$rel_path  = trim( substr( $req_path, strlen( rtrim( $home_path, '/' ) ) ), '/' );

		if ( preg_match( '#^plugins/([a-z0-9-]+)/?$#i', $rel_path, $matches ) ) {
			$slug = $matches[1];
		}
	}

	$slug = sanitize_title( $slug );
	if ( '' === $slug ) {
		return $template;
	}

	$existing = get_page_by_path( $slug, OBJECT, 'plugins' );
	if ( $existing instanceof WP_Post ) {
		return $template;
	}

	$single_tpl = locate_template( 'single-plugins.php' );
	if ( '' === $single_tpl ) {
		return $template;
	}

	status_header( 200 );
	if ( $wp_query instanceof WP_Query ) {
		$wp_query->is_404     = false;
		$wp_query->is_singular = true;
		$wp_query->is_page     = false;
		$wp_query->is_archive  = false;
		$wp_query->is_home     = false;
	}

	return $single_tpl;
}
add_filter( 'template_include', 'devnahian_serve_wporg_plugin_single_template', 99 );

// ১. WordPress-এর নতুন ইউজার রেজিস্ট্রেশন অপশন নিষ্ক্রিয় রাখা
add_filter( 'pre_option_users_can_register', '__return_zero' );

// ২. স্টুডেন্ট রেজিস্ট্রেশন পেজে কেউ গেলে হোমপেজে রিডাইরেক্ট করা
add_action( 'template_redirect', function () {
	if ( is_admin() ) {
		return;
	}

	$req_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	if ( false !== stripos( $req_uri, 'student-registration' ) || ( function_exists( 'tutor_utils' ) && is_page( tutor_utils()->get_option( 'student_register_page' ) ) ) ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}
}, 1 );

// ৩. নতুন ইউজার তৈরি হওয়ার চেষ্টা আটকে দেওয়া (Tutor LMS / wp-login / REST সহ)
add_filter( 'registration_errors', function ( $errors ) {
	$errors->add( 'registration_disabled', __( 'Student registration is disabled on this site.', 'devnahian' ) );
	return $errors;
}, 999 );

add_filter( 'tutor_student_register_validation', function ( $validation ) {
	return new WP_Error( 'registration_disabled', __( 'Student registration is disabled.', 'devnahian' ) );
}, 999 );

/**
 * Add "Courses" column to WordPress Users table for Tutor LMS enrollments.
 *
 * @package devnahian
 */

/**
 * Count unique enrolled courses for a user in Tutor LMS.
 *
 * @param int $user_id WordPress User ID.
 * @return int Number of enrolled courses.
 */
function devnahian_get_user_course_count( $user_id ) {
	$user_id = absint( $user_id );
	if ( $user_id <= 0 ) {
		return 0;
	}

	$course_ids = array();

	// 1. Primary Tutor LMS query: tutor_enrolled posts have post_author = user_id and post_parent = course_id.
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
	$enrolled_rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT ID, post_parent, post_status
			FROM {$wpdb->posts}
			WHERE post_type = %s
				AND post_author = %d
				AND post_status NOT IN ( 'trash', 'auto-draft', 'draft' )",
			'tutor_enrolled',
			$user_id
		)
	);

	if ( is_array( $enrolled_rows ) && ! empty( $enrolled_rows ) ) {
		foreach ( $enrolled_rows as $row ) {
			$cid = absint( $row->post_parent );
			if ( $cid > 0 ) {
				$course_ids[ $cid ] = $cid;
			} elseif ( absint( $row->ID ) > 0 ) {
				$course_ids[ absint( $row->ID ) ] = absint( $row->ID );
			}
		}
	}

	// 2. Fallback to Tutor LMS helper if available and no rows found above.
	if ( empty( $course_ids ) && function_exists( 'tutor_utils' ) ) {
		$enrolled_courses = tutor_utils()->get_enrolled_courses_by_user( $user_id );
		if ( is_object( $enrolled_courses ) && ! empty( $enrolled_courses->posts ) && is_array( $enrolled_courses->posts ) ) {
			foreach ( $enrolled_courses->posts as $c_post ) {
				$cid = is_object( $c_post ) ? absint( $c_post->ID ) : absint( $c_post );
				if ( $cid > 0 ) {
					$course_ids[ $cid ] = $cid;
				}
			}
		} elseif ( is_array( $enrolled_courses ) && ! empty( $enrolled_courses ) ) {
			foreach ( $enrolled_courses as $c_post ) {
				$cid = is_object( $c_post ) ? absint( $c_post->ID ) : absint( $c_post );
				if ( $cid > 0 ) {
					$course_ids[ $cid ] = $cid;
				}
			}
		}
	}

	return count( $course_ids );
}

/**
 * Add "Courses" column to Users list table.
 *
 * @param array<string,string> $columns Existing columns.
 * @return array<string,string>
 */
function devnahian_add_users_courses_column( $columns ) {
	$new_columns = array();

	foreach ( $columns as $key => $label ) {
		$new_columns[ $key ] = $label;
		if ( 'email' === $key ) {
			$new_columns['dnth_courses'] = esc_html__( 'Courses', 'devnahian' );
		}
	}

	if ( ! isset( $new_columns['dnth_courses'] ) ) {
		$new_columns['dnth_courses'] = esc_html__( 'Courses', 'devnahian' );
	}

	return $new_columns;
}
add_filter( 'manage_users_columns', 'devnahian_add_users_courses_column' );

/**
 * Render clean number badge in the Users "Courses" column.
 *
 * @param string $output      Custom column output.
 * @param string $column_name Column slug.
 * @param int    $user_id     Current row user ID.
 * @return string
 */
function devnahian_render_users_courses_column( $output, $column_name, $user_id ) {
	if ( 'dnth_courses' !== $column_name ) {
		return $output;
	}

	$count = devnahian_get_user_course_count( $user_id );
	$cls   = $count > 0 ? 'dnth-course-pill has-courses' : 'dnth-course-pill is-zero';

	return sprintf(
		'<span class="%1$s">%2$s</span>',
		esc_attr( $cls ),
		esc_html( number_format_i18n( $count ) )
	);
}
add_filter( 'manage_users_custom_column', 'devnahian_render_users_courses_column', 10, 3 );

/**
 * Style the number badge cleanly on the Users admin screen.
 */
function devnahian_users_courses_column_styles() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'users' !== $screen->id ) {
		return;
	}
	?>
	<style>
		.column-dnth_courses {
			width: 95px;
			text-align: left;
		}
		.dnth-course-pill {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			min-width: 28px;
			height: 24px;
			padding: 0 9px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			line-height: 1;
		}
		.dnth-course-pill.has-courses {
			background: #dcfce7;
			color: #15803d;
			border: 1px solid #86efac;
		}
		.dnth-course-pill.is-zero {
			background: #f1f5f9;
			color: #64748b;
			border: 1px solid #cbd5e1;
		}
	</style>
	<?php
}
add_action( 'admin_head-users.php', 'devnahian_users_courses_column_styles' );