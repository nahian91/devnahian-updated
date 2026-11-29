<?php
/**
 * Post view analytics helpers, tabbed Top 20 Posts view, and clear
 * improvement suggestions with pagination under the Posts menu.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register "Analytics" submenu under the Posts admin menu.
 */
function devnahian_register_posts_analytics_submenu() {
	add_submenu_page(
		'edit.php',
		esc_html__( 'Post Analytics', 'devnahian' ),
		esc_html__( 'Analytics', 'devnahian' ),
		'edit_posts',
		'devnahian-post-analytics',
		'devnahian_render_top10_posts_card_on_analytics_page'
	);
}
add_action( 'admin_menu', 'devnahian_register_posts_analytics_submenu' );

/**
 * Read numeric post meta safely across candidate keys.
 *
 * @param int      $post_id Post ID.
 * @param string[] $keys    Meta keys to check.
 * @return int
 */
function devnahian_get_meta_int( $post_id, $keys ) {
	foreach ( $keys as $key ) {
		$val = get_post_meta( $post_id, $key, true );
		if ( '' !== $val && is_numeric( $val ) ) {
			return max( 0, (int) $val );
		}
	}
	return 0;
}

/**
 * Sum daily post view meta keys (`dn_views_Y_m_d`) across a day offset range.
 *
 * @param int $post_id    Post ID.
 * @param int $start_days Inclusive start day offset (0 = today).
 * @param int $end_days   Inclusive end day offset.
 * @return int
 */
function devnahian_sum_daily_views_range( $post_id, $start_days, $end_days ) {
	$total = 0;
	$now   = current_time( 'timestamp' );

	for ( $i = $start_days; $i <= $end_days; $i++ ) {
		$day_str = wp_date( 'Y_m_d', $now - ( $i * DAY_IN_SECONDS ) );
		$total  += devnahian_get_meta_int( $post_id, array( 'dn_views_' . $day_str ) );
	}

	return $total;
}

/**
 * Calculate percentage improvement/demotion between current and previous period values.
 *
 * @param int $current Current period views.
 * @param int $prev    Previous period views.
 * @return float|null
 */
function devnahian_calc_change_pct( $current, $prev ) {
	if ( $prev > 0 ) {
		return round( ( ( $current - $prev ) / $prev ) * 100, 1 );
	}
	if ( $current > 0 ) {
		return 100.0;
	}
	return null;
}

/**
 * Compute Today, Last 7 Days, and Last 15 Days view metrics + improvement % for a post.
 *
 * @param int $post_id Post ID.
 * @return array{
 *     today_total:int,
 *     prev_today:int,
 *     today_pct:float|null,
 *     last_7_days:int,
 *     prev_7_days:int,
 *     pct_7d:float|null,
 *     last_15_days:int,
 *     prev_15_days:int,
 *     pct_15d:float|null
 * }
 */
function devnahian_get_post_view_metrics( $post_id ) {
	$now           = current_time( 'timestamp' );
	$today_key     = 'dn_views_' . wp_date( 'Y_m_d', $now );
	$yesterday_key = 'dn_views_' . wp_date( 'Y_m_d', $now - DAY_IN_SECONDS );

	$today_total = devnahian_get_meta_int(
		$post_id,
		array(
			$today_key,
			'today_views',
			'_today_views',
		)
	);

	$prev_today = devnahian_get_meta_int(
		$post_id,
		array(
			$yesterday_key,
			'yesterday_views',
			'_yesterday_views',
		)
	);

	$last_7_days = devnahian_get_meta_int(
		$post_id,
		array(
			'views_last_7_days',
			'_views_last_7_days',
			'dn_views_7d',
		)
	);

	if ( 0 === $last_7_days ) {
		$sum_7d = devnahian_sum_daily_views_range( $post_id, 0, 6 );
		if ( $sum_7d > 0 ) {
			$last_7_days = $sum_7d;
		}
	}

	$prev_7_days = devnahian_get_meta_int(
		$post_id,
		array(
			'views_prev_7_days',
			'_views_prev_7_days',
		)
	);

	if ( 0 === $prev_7_days ) {
		$sum_prev_7d = devnahian_sum_daily_views_range( $post_id, 7, 13 );
		if ( $sum_prev_7d > 0 ) {
			$prev_7_days = $sum_prev_7d;
		}
	}

	$last_15_days = devnahian_get_meta_int(
		$post_id,
		array(
			'views_last_15_days',
			'_views_last_15_days',
			'dn_views_15d',
		)
	);

	if ( 0 === $last_15_days ) {
		$sum_15d = devnahian_sum_daily_views_range( $post_id, 0, 14 );
		if ( $sum_15d > 0 ) {
			$last_15_days = $sum_15d;
		}
	}

	$prev_15_days = devnahian_get_meta_int(
		$post_id,
		array(
			'views_prev_15_days',
			'_views_prev_15_days',
		)
	);

	if ( 0 === $prev_15_days ) {
		$sum_prev_15d = devnahian_sum_daily_views_range( $post_id, 15, 29 );
		if ( $sum_prev_15d > 0 ) {
			$prev_15_days = $sum_prev_15d;
		}
	}

	$all_time_total = devnahian_get_meta_int(
		$post_id,
		array(
			'post_views_count',
			'views',
			'_post_views',
			'dn_post_views',
		)
	);

	if ( 0 === $last_7_days && $all_time_total > 0 ) {
		$last_7_days = $all_time_total;
	}

	if ( 0 === $last_15_days && $all_time_total > 0 ) {
		$last_15_days = $all_time_total;
	}

	if ( 0 === $today_total && $all_time_total > 0 ) {
		$today_total = $all_time_total;
	}

	return array(
		'today_total'  => $today_total,
		'prev_today'   => $prev_today,
		'today_pct'    => devnahian_calc_change_pct( $today_total, $prev_today ),
		'last_7_days'  => $last_7_days,
		'prev_7_days'  => $prev_7_days,
		'pct_7d'       => devnahian_calc_change_pct( $last_7_days, $prev_7_days ),
		'last_15_days' => $last_15_days,
		'prev_15_days' => $prev_15_days,
		'pct_15d'      => devnahian_calc_change_pct( $last_15_days, $prev_15_days ),
	);
}

/**
 * Inspect content structure (words, headings, internal links, media/code) for depth analysis.
 *
 * @param string $html Post content HTML.
 * @return array{
 *     words:int,
 *     headings:int,
 *     internal_links:int,
 *     media_or_code:int
 * }
 */
function devnahian_analyze_post_content_depth( $html ) {
	$raw_html     = (string) $html;
	$plain_text   = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $raw_html ) ) );
	$words        = ( '' === $plain_text ) ? 0 : str_word_count( $plain_text );
	$headings     = preg_match_all( '/<h[2-4][^>]*>/i', $raw_html, $h_matches );
	$media_code   = preg_match_all( '/<(img|video|iframe|pre|code)\b[^>]*>/i', $raw_html, $m_matches );
	$home_host    = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
	$internal_cnt = 0;

	if ( preg_match_all( '/<a\b[^>]*href=["\']([^"\']+)["\']/i', $raw_html, $a_matches ) ) {
		foreach ( $a_matches[1] as $href ) {
			$href = trim( (string) $href );
			if ( '' === $href || 0 === strpos( $href, '#' ) || 0 === strpos( $href, 'mailto:' ) || 0 === strpos( $href, 'tel:' ) ) {
				continue;
			}
			$link_host = wp_parse_url( $href, PHP_URL_HOST );
			if ( null === $link_host || ( $home_host && strtolower( (string) $link_host ) === strtolower( (string) $home_host ) ) ) {
				$internal_cnt++;
			}
		}
	}

	return array(
		'words'          => $words,
		'headings'       => (int) $headings,
		'internal_links' => (int) $internal_cnt,
		'media_or_code'  => (int) $media_code,
	);
}

/**
 * Build clear, structured improvement & focus suggestions for a post.
 *
 * @param WP_Post $post_obj       Post object.
 * @param array   $metrics        View metrics from devnahian_get_post_view_metrics().
 * @param float   $avg_15d_views  Average 15-day views across published posts.
 * @return array{
 *     priority:int,
 *     focus_score:int,
 *     level_label:string,
 *     level_class:string,
 *     category:string,
 *     category_label:string,
 *     severity:string,
 *     summary:string,
 *     badges:string[],
 *     checklist:string[],
 *     stats:array{words:int,headings:int,internal_links:int}
 * }|null
 */
function devnahian_build_post_improvement_suggestion( $post_obj, $metrics, $avg_15d_views = 0.0 ) {
	$post_id        = $post_obj->ID;
	$badges         = array();
	$summaries      = array();
	$checks         = array();
	$priority       = 0;
	$category       = 'content';
	$category_label = __( 'Content & SEO', 'devnahian' );
	$severity       = 'is-info';

	$pct_7d       = $metrics['pct_7d'];
	$pct_15d      = $metrics['pct_15d'];
	$last_7_days  = (int) $metrics['last_7_days'];
	$last_15_days = (int) $metrics['last_15_days'];

	$depth     = devnahian_analyze_post_content_depth( (string) $post_obj->post_content );
	$title     = trim( wp_strip_all_tags( get_the_title( $post_id ) ) );
	$title_len = mb_strlen( $title );

	// 1. Traffic drop detection.
	$worst_drop = null;
	if ( null !== $pct_7d && $pct_7d < -10 ) {
		$worst_drop = $pct_7d;
	}
	if ( null !== $pct_15d && $pct_15d < -10 ) {
		$worst_drop = ( null === $worst_drop ) ? $pct_15d : min( $worst_drop, $pct_15d );
	}

	if ( null !== $worst_drop ) {
		$priority      += 100 + min( 80, abs( (int) round( $worst_drop ) ) );
		$category       = 'drops';
		$category_label = __( 'Traffic Drop', 'devnahian' );
		$severity       = 'is-down';
		$badges[]       = sprintf( __( 'Views %s%%', 'devnahian' ), $worst_drop );
		$summaries[]    = __( 'Recent traffic slipped compared to the previous period.', 'devnahian' );
		$checks[]       = __( 'Refresh outdated steps or examples and tighten the opening hook.', 'devnahian' );
		$checks[]       = __( 'Add internal links from your top-performing recent posts.', 'devnahian' );
	}

	// 2. Low / below-average reach focus.
	$below_avg = ( $avg_15d_views > 5 && $last_15_days < ( $avg_15d_views * 0.35 ) );
	if ( ( $last_15_days <= 5 && $last_7_days <= 3 ) || $below_avg ) {
		$priority += 50;
		if ( 'drops' !== $category ) {
			$category       = 'reach';
			$category_label = __( 'Needs Reach', 'devnahian' );
			$severity       = 'is-warn';
		}
		$badges[]    = __( 'Low Reach', 'devnahian' );
		$summaries[] = __( 'This post is getting fewer views than typical posts on your site.', 'devnahian' );
		$checks[]    = __( 'Make the title match a clear question or problem readers search for.', 'devnahian' );
		$checks[]    = __( 'Share the link on YouTube, social channels, or related guides.', 'devnahian' );
	}

	// 3. Content depth & structural signals.
	if ( $depth['words'] < 400 ) {
		$priority  += ( $depth['words'] < 200 ) ? 35 : 22;
		$badges[]   = sprintf( __( '%d words', 'devnahian' ), $depth['words'] );
		$summaries[] = __( 'The article is fairly short and could go deeper on the topic.', 'devnahian' );
		$checks[]   = __( 'Expand explanations with real code snippets, step-by-step details, or common pitfalls.', 'devnahian' );
	}

	if ( $depth['words'] >= 350 && $depth['headings'] < 2 ) {
		$priority += 16;
		$badges[]  = sprintf( __( '%d headings', 'devnahian' ), $depth['headings'] );
		$checks[]  = __( 'Add clear H2/H3 subheadings so readers can scan sections easily.', 'devnahian' );
	}

	if ( $depth['internal_links'] < 2 ) {
		$priority += 14;
		$badges[]  = sprintf( __( '%d internal links', 'devnahian' ), $depth['internal_links'] );
		$checks[]  = __( 'Link to at least 2 related posts, tutorials, or plugins on your site.', 'devnahian' );
	}

	if ( $depth['words'] >= 300 && $depth['media_or_code'] < 1 ) {
		$priority += 10;
		$badges[]  = __( 'No code/media', 'devnahian' );
		$checks[]  = __( 'Add a screenshot, diagram, or code block to illustrate the steps.', 'devnahian' );
	}

	if ( '' === trim( (string) $post_obj->post_excerpt ) ) {
		$priority += 12;
		$badges[]  = __( 'No Excerpt', 'devnahian' );
		$checks[]  = __( 'Add a short 1–2 sentence excerpt summarizing what the reader will learn.', 'devnahian' );
	}

	if ( ! has_post_thumbnail( $post_id ) ) {
		$priority += 12;
		$badges[]  = __( 'No Thumbnail', 'devnahian' );
		$checks[]  = __( 'Set a featured image for cleaner cards and social previews.', 'devnahian' );
	}

	if ( $title_len < 15 || $title_len > 70 ) {
		$priority += 10;
		$badges[]  = sprintf( __( 'Title %d chars', 'devnahian' ), $title_len );
		$checks[]  = __( 'Keep the title around 15–70 characters so it stays clear and readable.', 'devnahian' );
	}

	if ( 0 === $priority ) {
		return null;
	}

	$focus_score = min( 100, $priority );

	if ( $focus_score >= 90 ) {
		$level_label = __( 'High Priority', 'devnahian' );
		$level_class = 'is-high';
	} elseif ( $focus_score >= 45 ) {
		$level_label = __( 'Medium Focus', 'devnahian' );
		$level_class = 'is-mid';
	} else {
		$level_label = __( 'Quick Polish', 'devnahian' );
		$level_class = 'is-low';
	}

	$summary_text = ! empty( $summaries )
		? $summaries[0]
		: __( 'Adding a bit more depth or polish can help this post perform better.', 'devnahian' );

	return array(
		'priority'       => $priority,
		'focus_score'    => $focus_score,
		'level_label'    => $level_label,
		'level_class'    => $level_class,
		'category'       => $category,
		'category_label' => $category_label,
		'severity'       => $severity,
		'summary'        => $summary_text,
		'badges'         => array_slice( $badges, 0, 4 ),
		'checklist'      => array_slice( array_values( array_unique( $checks ) ), 0, 3 ),
		'stats'          => array(
			'words'          => $depth['words'],
			'headings'       => $depth['headings'],
			'internal_links' => $depth['internal_links'],
		),
	);
}

/**
 * Render WordPress-styled pagination links for the analytics page.
 *
 * @param int    $current_page Current page number (1-based).
 * @param int    $total_pages  Total number of pages.
 * @param string $base_url     Base admin URL.
 * @param array  $query_args   Extra query args to preserve.
 */
function devnahian_render_analytics_pagination( $current_page, $total_pages, $base_url, $query_args = array() ) {
	if ( $total_pages <= 1 ) {
		return;
	}

	$format_url = add_query_arg(
		array_merge(
			$query_args,
			array( 'paged' => '%#%' )
		),
		$base_url
	);

	$links = paginate_links(
		array(
			'base'      => $format_url,
			'format'    => '',
			'current'   => max( 1, (int) $current_page ),
			'total'     => max( 1, (int) $total_pages ),
			'prev_text' => '&laquo; ' . __( 'Previous', 'devnahian' ),
			'next_text' => __( 'Next', 'devnahian' ) . ' &raquo;',
			'type'      => 'array',
		)
	);

	if ( empty( $links ) ) {
		return;
	}
	?>
	<nav class="dnth-analytics-pagination" aria-label="<?php esc_attr_e( 'Analytics Pagination', 'devnahian' ); ?>">
		<?php foreach ( $links as $link_html ) : ?>
			<?php echo wp_kses_post( $link_html ); ?>
		<?php endforeach; ?>
	</nav>
	<?php
}

/**
 * Output inline CSS for the tabbed Top 20 Posts analytics, clear Suggestions cards, and pagination.
 */
function devnahian_post_analytics_admin_css() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'posts_page_devnahian-post-analytics' !== $screen->id ) {
		return;
	}
	?>
	<style>
		.dnth-analytics-wrap {
			max-width: 1380px;
			margin: 18px 20px 28px 0;
		}
		.dnth-analytics-tophead {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			margin-bottom: 18px;
		}
		.dnth-analytics-title-group h1 {
			margin: 4px 0 0;
			padding: 0;
			font-size: 23px;
			font-weight: 700;
			color: #0f172a;
			letter-spacing: -0.02em;
		}
		.dnth-analytics-kicker {
			display: inline-block;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.06em;
			color: #0284c7;
			background: #e0f2fe;
			border: 1px solid #bae6fd;
			padding: 3px 9px;
			border-radius: 999px;
		}
		.dnth-analytics-pill-tabs {
			display: inline-flex;
			flex-wrap: wrap;
			gap: 6px;
			padding: 5px;
			background: #e2e8f0;
			border-radius: 12px;
		}
		.dnth-pill-tab {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 8px 16px;
			border-radius: 9px;
			font-size: 13px;
			font-weight: 600;
			color: #334155;
			text-decoration: none;
			transition: background-color 0.16s ease, color 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-pill-tab:hover {
			color: #0f172a;
			background: rgba(255, 255, 255, 0.55);
		}
		.dnth-pill-tab.is-active {
			background: #ffffff;
			color: #0284c7;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
		}
		.dnth-analytics-kpi-strip {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
			gap: 12px;
			margin-bottom: 18px;
		}
		.dnth-kpi-tile {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 14px 16px;
			box-shadow: 0 4px 14px -10px rgba(15, 23, 42, 0.22);
		}
		.dnth-kpi-tile small {
			display: block;
			font-size: 11px;
			font-weight: 600;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-bottom: 4px;
		}
		.dnth-kpi-tile strong {
			font-size: 20px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-kpi-tile.is-up strong {
			color: #15803d;
		}
		.dnth-kpi-tile.is-down strong {
			color: #b91c1c;
		}
		.dnth-top10-posts-card {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #cbd5e1;
			border-radius: 14px;
			padding: 20px 22px;
			box-shadow: 0 10px 28px -18px rgba(15, 23, 42, 0.25);
		}
		.dnth-top10-header {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			margin-bottom: 16px;
			padding-bottom: 14px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-top10-header h2 {
			margin: 0;
			font-size: 15px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-top10-sub {
			margin: 3px 0 0;
			font-size: 12px;
			color: #64748b;
		}
		.dnth-suggest-filters {
			display: inline-flex;
			flex-wrap: wrap;
			gap: 6px;
		}
		.dnth-filter-chip {
			display: inline-flex;
			align-items: center;
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 600;
			background: #f1f5f9;
			color: #334155;
			border: 1px solid #cbd5e1;
			text-decoration: none;
			transition: all 0.15s ease;
		}
		.dnth-filter-chip:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-filter-chip.is-active {
			background: #0284c7;
			border-color: #0284c7;
			color: #ffffff;
		}
		.dnth-top10-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
			gap: 12px;
		}
		.dnth-top10-item {
			display: flex;
			align-items: flex-start;
			gap: 12px;
			padding: 13px 15px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
		}
		.dnth-top10-item:hover {
			transform: translateY(-2px);
			border-color: #38bdf8;
			box-shadow: 0 10px 20px -14px rgba(2, 132, 199, 0.35);
		}
		.dnth-top10-rank {
			flex: 0 0 auto;
			min-width: 32px;
			text-align: center;
			font-weight: 700;
			font-size: 12px;
			color: #334155;
			background: #f1f5f9;
			border: 1px solid #e2e8f0;
			padding: 5px 7px;
			border-radius: 9px;
		}
		.dnth-top10-rank.is-podium.rank-1 {
			color: #92400e;
			background: #fef3c7;
			border-color: #fcd34d;
		}
		.dnth-top10-rank.is-podium.rank-2 {
			color: #1e3a8a;
			background: #dbeafe;
			border-color: #93c5fd;
		}
		.dnth-top10-rank.is-podium.rank-3 {
			color: #065f46;
			background: #d1fae5;
			border-color: #6ee7b7;
		}
		.dnth-top10-main {
			min-width: 0;
			flex: 1;
		}
		.dnth-top10-title {
			font-size: 13px;
			font-weight: 600;
			line-height: 1.35;
			margin-bottom: 6px;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
		.dnth-top10-title a {
			text-decoration: none;
			color: #0f172a;
		}
		.dnth-top10-title a:hover {
			color: #0284c7;
		}
		.dnth-top10-bar {
			height: 4px;
			width: 100%;
			background: #f1f5f9;
			border-radius: 999px;
			overflow: hidden;
			margin-bottom: 9px;
		}
		.dnth-top10-bar-fill {
			height: 100%;
			background: linear-gradient(90deg, #0ea5e9, #2563eb);
			border-radius: 999px;
		}
		.dnth-top10-metrics {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 6px;
			font-size: 11px;
		}
		.dnth-top10-stat {
			display: inline-flex;
			align-items: center;
			gap: 4px;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 7px;
			padding: 3px 8px;
			color: #334155;
		}
		.dnth-top10-stat small {
			font-size: 10px;
			color: #64748b;
			text-transform: uppercase;
		}
		.dnth-top10-stat.is-primary {
			background: #e0f2fe;
			border-color: #bae6fd;
			color: #0369a1;
		}
		.dnth-top10-stat.is-primary small {
			color: #0284c7;
		}
		.dnth-top10-delta {
			display: inline-flex;
			align-items: center;
			gap: 3px;
			padding: 3px 8px;
			border-radius: 7px;
			font-weight: 700;
		}
		.dnth-top10-delta.is-up {
			background: #dcfce7;
			color: #15803d;
		}
		.dnth-top10-delta.is-down {
			background: #fee2e2;
			color: #b91c1c;
		}
		.dnth-top10-delta.is-warn {
			background: #fef3c7;
			color: #92400e;
		}
		.dnth-top10-delta.is-info {
			background: #e0f2fe;
			color: #0369a1;
		}
		.dnth-top10-delta.is-neutral {
			background: #f1f5f9;
			color: #475569;
		}

		/* Clear, easy-to-scan Suggestions cards */
		.dnth-suggest-list {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
			gap: 14px;
		}
		.dnth-suggest-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 13px;
			padding: 16px 18px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
		}
		.dnth-suggest-card:hover {
			transform: translateY(-2px);
			border-color: #38bdf8;
			box-shadow: 0 10px 20px -14px rgba(2, 132, 199, 0.28);
		}
		.dnth-suggest-toprow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
		}
		.dnth-suggest-cat {
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #475569;
		}
		.dnth-focus-pill {
			font-size: 11px;
			font-weight: 700;
			padding: 3px 9px;
			border-radius: 999px;
			border: 1px solid transparent;
		}
		.dnth-focus-pill.is-high {
			background: #fee2e2;
			color: #b91c1c;
			border-color: #fca5a5;
		}
		.dnth-focus-pill.is-mid {
			background: #fef3c7;
			color: #92400e;
			border-color: #fcd34d;
		}
		.dnth-focus-pill.is-low {
			background: #e0f2fe;
			color: #0369a1;
			border-color: #bae6fd;
		}
		.dnth-suggest-title {
			font-size: 14px;
			font-weight: 700;
			line-height: 1.35;
			color: #0f172a;
			margin: 0;
		}
		.dnth-suggest-title a {
			color: inherit;
			text-decoration: none;
		}
		.dnth-suggest-title a:hover {
			color: #0284c7;
		}
		.dnth-suggest-why {
			margin: 0;
			padding: 9px 11px;
			border-radius: 9px;
			background: #f8fafc;
			border-left: 3px solid #0ea5e9;
			font-size: 12.5px;
			line-height: 1.45;
			color: #1e293b;
		}
		.dnth-suggest-badges {
			display: flex;
			flex-wrap: wrap;
			gap: 6px;
		}
		.dnth-suggest-steps-box {
			background: #fcfcfd;
			border: 1px solid #eef2f6;
			border-radius: 10px;
			padding: 10px 12px;
		}
		.dnth-suggest-steps-label {
			display: block;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-bottom: 6px;
		}
		.dnth-suggest-checklist {
			margin: 0;
			padding-left: 16px;
			font-size: 12.5px;
			line-height: 1.45;
			color: #334155;
		}
		.dnth-suggest-checklist li {
			margin-bottom: 4px;
		}
		.dnth-suggest-checklist li:last-child {
			margin-bottom: 0;
		}
		.dnth-suggest-foot {
			margin-top: auto;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			padding-top: 10px;
			border-top: 1px solid #e2e8f0;
			font-size: 11.5px;
			color: #64748b;
		}
		.dnth-suggest-edit {
			display: inline-flex;
			align-items: center;
			padding: 5px 10px;
			border-radius: 7px;
			background: #eff6ff;
			font-weight: 600;
			color: #0284c7;
			text-decoration: none;
			white-space: nowrap;
		}
		.dnth-suggest-edit:hover {
			background: #dbeafe;
			color: #0369a1;
		}

		/* Pagination */
		.dnth-analytics-pagination {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: flex-end;
			gap: 6px;
			margin-top: 18px;
			padding-top: 14px;
			border-top: 1px solid #e2e8f0;
		}
		.dnth-analytics-pagination .page-numbers {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			min-width: 34px;
			height: 34px;
			padding: 0 10px;
			border-radius: 8px;
			background: #ffffff;
			border: 1px solid #cbd5e1;
			color: #334155;
			font-size: 12.5px;
			font-weight: 600;
			text-decoration: none;
		}
		.dnth-analytics-pagination a.page-numbers:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-analytics-pagination .page-numbers.current {
			background: #0284c7;
			border-color: #0284c7;
			color: #ffffff;
		}
		.dnth-top10-empty {
			margin: 0;
			color: #64748b;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'devnahian_post_analytics_admin_css' );

/**
 * Render Top 20 Posts view with tabs (Today's, Last 7 Days, Last 15 Days,
 * Suggestions) and pagination under Posts -> Analytics.
 */
function devnahian_render_top10_posts_card_on_analytics_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$raw_tab    = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '7d';
	$active_tab = in_array( $raw_tab, array( 'today', '7d', '15d', 'suggestions' ), true ) ? $raw_tab : '7d';

	$raw_filter    = isset( $_GET['focus'] ) ? sanitize_key( wp_unslash( $_GET['focus'] ) ) : 'all';
	$active_filter = in_array( $raw_filter, array( 'all', 'drops', 'reach', 'content' ), true ) ? $raw_filter : 'all';

	$current_page = isset( $_GET['paged'] ) ? max( 1, absint( wp_unslash( $_GET['paged'] ) ) ) : 1;

	$tab_config = array(
		'today'       => array(
			'label'      => __( "Today's", 'devnahian' ),
			'heading'    => __( "Top 20 Posts — Today's Views", 'devnahian' ),
			'subtitle'   => __( 'Ranked by today’s views and compared against yesterday.', 'devnahian' ),
			'views_key'  => 'today_total',
			'prev_key'   => 'prev_today',
			'pct_key'    => 'today_pct',
			'stat_label' => __( 'Today', 'devnahian' ),
			'prev_label' => __( 'Yesterday', 'devnahian' ),
			'per_page'   => 10,
		),
		'7d'          => array(
			'label'      => __( 'Last 7 Days', 'devnahian' ),
			'heading'    => __( 'Top 20 Posts — Last 7 Days Views', 'devnahian' ),
			'subtitle'   => __( 'Ranked by views over the last 7 days vs. the prior 7-day window.', 'devnahian' ),
			'views_key'  => 'last_7_days',
			'prev_key'   => 'prev_7_days',
			'pct_key'    => 'pct_7d',
			'stat_label' => __( '7d Views', 'devnahian' ),
			'prev_label' => __( 'Prev 7d', 'devnahian' ),
			'per_page'   => 10,
		),
		'15d'         => array(
			'label'      => __( 'Last 15 Days', 'devnahian' ),
			'heading'    => __( 'Top 20 Posts — Last 15 Days Views', 'devnahian' ),
			'subtitle'   => __( 'Ranked by views over the last 15 days vs. the prior 15-day window.', 'devnahian' ),
			'views_key'  => 'last_15_days',
			'prev_key'   => 'prev_15_days',
			'pct_key'    => 'pct_15d',
			'stat_label' => __( '15d Views', 'devnahian' ),
			'prev_label' => __( 'Prev 15d', 'devnahian' ),
			'per_page'   => 10,
		),
		'suggestions' => array(
			'label'    => __( 'Suggestions', 'devnahian' ),
			'heading'  => __( 'Posts to Improve or Give More Focus', 'devnahian' ),
			'subtitle' => __( 'Clear action items based on recent traffic trends, reach, word count, structure, and links.', 'devnahian' ),
			'per_page' => 9,
		),
	);

	$current_cfg = $tab_config[ $active_tab ];
	$base_url    = admin_url( 'edit.php?page=devnahian-post-analytics' );

	$query = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 300,
			'no_found_rows'  => true,
		)
	);

	$items       = array();
	$raw_records = array();
	$sum_15d_all = 0;
	$post_total  = 0;

	if ( $query->have_posts() ) {
		foreach ( $query->posts as $post_obj ) {
			$metrics  = devnahian_get_post_view_metrics( $post_obj->ID );
			$title    = get_the_title( $post_obj->ID );
			$edit_url = get_edit_post_link( $post_obj->ID );

			$sum_15d_all += (int) $metrics['last_15_days'];
			$post_total++;

			$items[] = array(
				'ID'           => $post_obj->ID,
				'title'        => $title,
				'edit_link'    => $edit_url,
				'today_total'  => $metrics['today_total'],
				'prev_today'   => $metrics['prev_today'],
				'today_pct'    => $metrics['today_pct'],
				'last_7_days'  => $metrics['last_7_days'],
				'prev_7_days'  => $metrics['prev_7_days'],
				'pct_7d'       => $metrics['pct_7d'],
				'last_15_days' => $metrics['last_15_days'],
				'prev_15_days' => $metrics['prev_15_days'],
				'pct_15d'      => $metrics['pct_15d'],
			);

			$raw_records[] = array(
				'post'     => $post_obj,
				'metrics'  => $metrics,
				'title'    => $title ? $title : __( '(no title)', 'devnahian' ),
				'edit_url' => $edit_url,
			);
		}
	}

	$avg_15d_views = $post_total > 0 ? ( $sum_15d_all / $post_total ) : 0.0;
	$suggestions   = array();

	foreach ( $raw_records as $rec ) {
		$suggestion = devnahian_build_post_improvement_suggestion( $rec['post'], $rec['metrics'], $avg_15d_views );
		if ( null !== $suggestion ) {
			$suggestions[] = array(
				'ID'             => $rec['post']->ID,
				'title'          => $rec['title'],
				'edit_link'      => $rec['edit_url'],
				'last_7_days'    => $rec['metrics']['last_7_days'],
				'last_15_days'   => $rec['metrics']['last_15_days'],
				'priority'       => $suggestion['priority'],
				'focus_score'    => $suggestion['focus_score'],
				'level_label'    => $suggestion['level_label'],
				'level_class'    => $suggestion['level_class'],
				'category'       => $suggestion['category'],
				'category_label' => $suggestion['category_label'],
				'severity'       => $suggestion['severity'],
				'summary'        => $suggestion['summary'],
				'badges'         => $suggestion['badges'],
				'checklist'      => $suggestion['checklist'],
				'stats'          => $suggestion['stats'],
			);
		}
	}

	usort(
		$suggestions,
		function ( $a, $b ) {
			if ( $a['priority'] === $b['priority'] ) {
				return $a['last_15_days'] <=> $b['last_15_days'];
			}
			return $b['priority'] <=> $a['priority'];
		}
	);
	?>
	<div class="wrap dnth-analytics-wrap">
		<div class="dnth-analytics-tophead">
			<div class="dnth-analytics-title-group">
				<span class="dnth-analytics-kicker"><?php esc_html_e( 'Posts Insights', 'devnahian' ); ?></span>
				<h1><?php esc_html_e( 'Post Analytics', 'devnahian' ); ?></h1>
			</div>

			<div class="dnth-analytics-pill-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Analytics Timeframes', 'devnahian' ); ?>">
				<?php foreach ( $tab_config as $slug => $cfg ) : ?>
					<?php
					$tab_url   = add_query_arg( 'tab', $slug, $base_url );
					$tab_class = ( $active_tab === $slug ) ? 'dnth-pill-tab is-active' : 'dnth-pill-tab';
					?>
					<a href="<?php echo esc_url( $tab_url ); ?>" class="<?php echo esc_attr( $tab_class ); ?>">
						<?php echo esc_html( $cfg['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>

		<?php if ( 'suggestions' === $active_tab ) : ?>
			<?php
			$drop_count    = 0;
			$reach_count   = 0;
			$content_count = 0;
			foreach ( $suggestions as $s_item ) {
				if ( 'drops' === $s_item['category'] ) {
					$drop_count++;
				} elseif ( 'reach' === $s_item['category'] ) {
					$reach_count++;
				} else {
					$content_count++;
				}
			}

			$filtered_suggestions = ( 'all' === $active_filter )
				? $suggestions
				: array_values(
					array_filter(
						$suggestions,
						function ( $row ) use ( $active_filter ) {
							return $row['category'] === $active_filter;
						}
					)
				);

			$per_page      = (int) $current_cfg['per_page'];
			$total_items   = count( $filtered_suggestions );
			$total_pages   = max( 1, (int) ceil( $total_items / $per_page ) );
			$page_num      = min( $current_page, $total_pages );
			$offset        = ( $page_num - 1 ) * $per_page;
			$paged_suggest = array_slice( $filtered_suggestions, $offset, $per_page );

			$filter_options = array(
				'all'     => sprintf( __( 'All (%d)', 'devnahian' ), count( $suggestions ) ),
				'drops'   => sprintf( __( 'Traffic Drops (%d)', 'devnahian' ), $drop_count ),
				'reach'   => sprintf( __( 'Low Reach (%d)', 'devnahian' ), $reach_count ),
				'content' => sprintf( __( 'Content & SEO (%d)', 'devnahian' ), $content_count ),
			);
			?>
			<div class="dnth-analytics-kpi-strip">
				<div class="dnth-kpi-tile">
					<small><?php esc_html_e( 'Posts Needing Focus', 'devnahian' ); ?></small>
					<strong><?php echo esc_html( number_format_i18n( count( $suggestions ) ) ); ?></strong>
				</div>
				<div class="dnth-kpi-tile is-down">
					<small><?php esc_html_e( 'Traffic Drops (>10%)', 'devnahian' ); ?></small>
					<strong><?php echo esc_html( number_format_i18n( $drop_count ) ); ?></strong>
				</div>
				<div class="dnth-kpi-tile">
					<small><?php esc_html_e( 'Avg 15d Views / Post', 'devnahian' ); ?></small>
					<strong><?php echo esc_html( number_format_i18n( round( $avg_15d_views, 1 ) ) ); ?></strong>
				</div>
			</div>

			<div class="dnth-top10-posts-card">
				<div class="dnth-top10-header">
					<div>
						<h2><?php echo esc_html( $current_cfg['heading'] ); ?></h2>
						<p class="dnth-top10-sub"><?php echo esc_html( $current_cfg['subtitle'] ); ?></p>
					</div>

					<div class="dnth-suggest-filters">
						<?php foreach ( $filter_options as $f_slug => $f_label ) : ?>
							<?php
							$f_url = add_query_arg(
								array(
									'tab'   => 'suggestions',
									'focus' => $f_slug,
								),
								$base_url
							);
							$f_cls = ( $active_filter === $f_slug ) ? 'dnth-filter-chip is-active' : 'dnth-filter-chip';
							?>
							<a href="<?php echo esc_url( $f_url ); ?>" class="<?php echo esc_attr( $f_cls ); ?>">
								<?php echo esc_html( $f_label ); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>

				<?php if ( ! empty( $paged_suggest ) ) : ?>
					<div class="dnth-suggest-list">
						<?php foreach ( $paged_suggest as $s_item ) : ?>
							<div class="dnth-suggest-card">
								<div class="dnth-suggest-toprow">
									<span class="dnth-suggest-cat"><?php echo esc_html( $s_item['category_label'] ); ?></span>
									<span class="dnth-focus-pill <?php echo esc_attr( $s_item['level_class'] ); ?>">
										<?php echo esc_html( $s_item['level_label'] ); ?> • <?php echo (int) $s_item['focus_score']; ?>
									</span>
								</div>

								<h3 class="dnth-suggest-title">
									<?php if ( $s_item['edit_link'] ) : ?>
										<a href="<?php echo esc_url( $s_item['edit_link'] ); ?>"><?php echo esc_html( $s_item['title'] ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $s_item['title'] ); ?>
									<?php endif; ?>
								</h3>

								<p class="dnth-suggest-why"><?php echo esc_html( $s_item['summary'] ); ?></p>

								<div class="dnth-suggest-badges">
									<?php foreach ( $s_item['badges'] as $b_idx => $badge_text ) : ?>
										<?php $badge_cls = ( 0 === $b_idx ) ? $s_item['severity'] : 'is-info'; ?>
										<span class="dnth-top10-delta <?php echo esc_attr( $badge_cls ); ?>">
											<?php echo esc_html( $badge_text ); ?>
										</span>
									<?php endforeach; ?>
								</div>

								<?php if ( ! empty( $s_item['checklist'] ) ) : ?>
									<div class="dnth-suggest-steps-box">
										<span class="dnth-suggest-steps-label"><?php esc_html_e( 'Recommended Next Steps', 'devnahian' ); ?></span>
										<ul class="dnth-suggest-checklist">
											<?php foreach ( $s_item['checklist'] as $c_text ) : ?>
												<li><?php echo esc_html( $c_text ); ?></li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>

								<div class="dnth-suggest-foot">
									<span>
										<?php
										echo esc_html(
											sprintf(
												/* translators: 1: 7d views, 2: 15d views, 3: word count. */
												__( '7d: %1$s • 15d: %2$s • %3$s words', 'devnahian' ),
												number_format_i18n( $s_item['last_7_days'] ),
												number_format_i18n( $s_item['last_15_days'] ),
												number_format_i18n( $s_item['stats']['words'] )
											)
										);
										?>
									</span>
									<?php if ( $s_item['edit_link'] ) : ?>
										<a href="<?php echo esc_url( $s_item['edit_link'] ); ?>" class="dnth-suggest-edit">
											<?php esc_html_e( 'Edit Post →', 'devnahian' ); ?>
										</a>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>

					<?php
					devnahian_render_analytics_pagination(
						$page_num,
						$total_pages,
						$base_url,
						array(
							'tab'   => 'suggestions',
							'focus' => $active_filter,
						)
					);
					?>
				<?php else : ?>
					<p class="dnth-top10-empty"><?php esc_html_e( 'No posts match this filter right now.', 'devnahian' ); ?></p>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<?php
			$sort_key = $current_cfg['views_key'];
			usort(
				$items,
				function ( $a, $b ) use ( $sort_key ) {
					if ( $a[ $sort_key ] === $b[ $sort_key ] ) {
						return $b['last_7_days'] <=> $a['last_7_days'];
					}
					return $b[ $sort_key ] <=> $a[ $sort_key ];
				}
			);

			$top20     = array_slice( $items, 0, 20 );
			$sum_views = 0;
			$sum_prev  = 0;
			$max_views = 0;

			foreach ( $top20 as $entry ) {
				$val        = (int) $entry[ $current_cfg['views_key'] ];
				$sum_views += $val;
				$sum_prev  += (int) $entry[ $current_cfg['prev_key'] ];
				if ( $val > $max_views ) {
					$max_views = $val;
				}
			}

			$per_page    = (int) $current_cfg['per_page'];
			$total_items = count( $top20 );
			$total_pages = max( 1, (int) ceil( $total_items / $per_page ) );
			$page_num    = min( $current_page, $total_pages );
			$offset      = ( $page_num - 1 ) * $per_page;
			$paged_top20 = array_slice( $top20, $offset, $per_page );

			$overall_pct   = devnahian_calc_change_pct( $sum_views, $sum_prev );
			$overall_str   = ( null === $overall_pct ) ? '—' : ( ( $overall_pct >= 0 ? '+' : '' ) . $overall_pct . '%' );
			$overall_class = ( null === $overall_pct ) ? '' : ( $overall_pct >= 0 ? 'is-up' : 'is-down' );
			?>
			<div class="dnth-analytics-kpi-strip">
				<div class="dnth-kpi-tile">
					<small><?php echo esc_html( sprintf( __( 'Top 20 %s Views', 'devnahian' ), $current_cfg['label'] ) ); ?></small>
					<strong><?php echo esc_html( number_format_i18n( $sum_views ) ); ?></strong>
				</div>
				<div class="dnth-kpi-tile">
					<small><?php echo esc_html( $current_cfg['prev_label'] ); ?></small>
					<strong><?php echo esc_html( number_format_i18n( $sum_prev ) ); ?></strong>
				</div>
				<div class="dnth-kpi-tile <?php echo esc_attr( $overall_class ); ?>">
					<small><?php esc_html_e( 'Period Change', 'devnahian' ); ?></small>
					<strong><?php echo esc_html( $overall_str ); ?></strong>
				</div>
			</div>

			<div class="dnth-top10-posts-card">
				<div class="dnth-top10-header">
					<div>
						<h2><?php echo esc_html( $current_cfg['heading'] ); ?></h2>
						<p class="dnth-top10-sub"><?php echo esc_html( $current_cfg['subtitle'] ); ?></p>
					</div>
				</div>

				<?php if ( ! empty( $paged_top20 ) ) : ?>
					<div class="dnth-top10-grid">
						<?php foreach ( $paged_top20 as $idx => $entry ) : ?>
							<?php
							$rank       = $offset + $idx + 1;
							$views_val  = (int) $entry[ $current_cfg['views_key'] ];
							$prev_val   = (int) $entry[ $current_cfg['prev_key'] ];
							$pct        = $entry[ $current_cfg['pct_key'] ];
							$is_pos     = ( null !== $pct && $pct >= 0 );
							$arrow      = ( null === $pct ) ? '' : ( $is_pos ? '▲ ' : '▼ ' );
							$pct_label  = ( null === $pct ) ? '—' : ( $arrow . ( $is_pos ? '+' : '' ) . $pct . '%' );
							$pct_class  = ( null === $pct ) ? 'is-neutral' : ( $is_pos ? 'is-up' : 'is-down' );
							$rank_class = ( $rank <= 3 ) ? 'is-podium rank-' . $rank : '';
							$post_title = $entry['title'] ? $entry['title'] : __( '(no title)', 'devnahian' );
							$bar_width  = $max_views > 0 ? max( 4, min( 100, round( ( $views_val / $max_views ) * 100, 1 ) ) ) : 0;
							?>
							<div class="dnth-top10-item">
								<div class="dnth-top10-rank <?php echo esc_attr( $rank_class ); ?>">#<?php echo (int) $rank; ?></div>
								<div class="dnth-top10-main">
									<div class="dnth-top10-title" title="<?php echo esc_attr( $post_title ); ?>">
										<?php if ( $entry['edit_link'] ) : ?>
											<a href="<?php echo esc_url( $entry['edit_link'] ); ?>"><?php echo esc_html( $post_title ); ?></a>
										<?php else : ?>
											<?php echo esc_html( $post_title ); ?>
										<?php endif; ?>
									</div>
									<div class="dnth-top10-bar" aria-hidden="true">
										<div class="dnth-top10-bar-fill" style="width: <?php echo esc_attr( $bar_width ); ?>%;"></div>
									</div>
									<div class="dnth-top10-metrics">
										<span class="dnth-top10-stat is-primary">
											<small><?php echo esc_html( $current_cfg['stat_label'] ); ?></small>
											<strong><?php echo esc_html( number_format_i18n( $views_val ) ); ?></strong>
										</span>
										<span class="dnth-top10-stat">
											<small><?php echo esc_html( $current_cfg['prev_label'] ); ?></small>
											<strong><?php echo esc_html( number_format_i18n( $prev_val ) ); ?></strong>
										</span>
										<span class="dnth-top10-delta <?php echo esc_attr( $pct_class ); ?>" title="<?php esc_attr_e( 'Improvement / Demotion %', 'devnahian' ); ?>">
											<?php echo esc_html( $pct_label ); ?>
										</span>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>

					<?php
					devnahian_render_analytics_pagination(
						$page_num,
						$total_pages,
						$base_url,
						array( 'tab' => $active_tab )
					);
					?>
				<?php else : ?>
					<p class="dnth-top10-empty"><?php esc_html_e( 'No published posts found.', 'devnahian' ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Count Gutenberg blocks in post content, including dnth/theme-collection usage.
 *
 * @param string $content Post content HTML.
 * @return array{total:int, collection:int}
 */
function devnahian_count_gutenberg_blocks( $content ) {
	$raw_content = (string) $content;
	if ( '' === $raw_content ) {
		return array(
			'total'      => 0,
			'collection' => 0,
		);
	}

	if ( function_exists( 'parse_blocks' ) ) {
		$blocks           = parse_blocks( $raw_content );
		$total_count      = 0;
		$collection_count = 0;

		$walk_blocks = static function ( $items ) use ( &$walk_blocks, &$total_count, &$collection_count ) {
			foreach ( (array) $items as $block ) {
				if ( ! is_array( $block ) ) {
					continue;
				}
				$block_name = isset( $block['blockName'] ) ? (string) $block['blockName'] : '';
				if ( '' !== $block_name ) {
					$total_count++;
					if ( 'dnth/theme-collection' === $block_name ) {
						$collection_count++;
					}
				}
				if ( ! empty( $block['innerBlocks'] ) ) {
					$walk_blocks( $block['innerBlocks'] );
				}
			}
		};

		$walk_blocks( $blocks );

		return array(
			'total'      => $total_count,
			'collection' => $collection_count,
		);
	}

	// Fallback if parse_blocks() is unavailable.
	preg_match_all( '/<!--\s+wp:([a-z0-9_-]+\/)?[a-z0-9_-]+(?:\s|\s*\/-->)/i', $raw_content, $matches );
	$total = isset( $matches[0] ) ? count( $matches[0] ) : 0;

	preg_match_all( '/<!--\s+wp:dnth\/theme-collection(?:\s|\s*\/-->)/i', $raw_content, $col_matches );
	$collection = isset( $col_matches[0] ) ? count( $col_matches[0] ) : 0;

	return array(
		'total'      => $total,
		'collection' => $collection,
	);
}

/**
 * Add "GB Blocks" column to All Posts list table.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function devnahian_add_gutenberg_blocks_column( $columns ) {
	$new_columns = array();

	foreach ( $columns as $key => $label ) {
		$new_columns[ $key ] = $label;
		if ( 'title' === $key ) {
			$new_columns['dnth_gb_blocks'] = __( 'GB Blocks', 'devnahian' );
		}
	}

	if ( ! isset( $new_columns['dnth_gb_blocks'] ) ) {
		$new_columns['dnth_gb_blocks'] = __( 'GB Blocks', 'devnahian' );
	}

	return $new_columns;
}
add_filter( 'manage_post_posts_columns', 'devnahian_add_gutenberg_blocks_column' );

/**
 * Render Gutenberg block count in the All Posts column.
 *
 * @param string $column_name Column slug.
 * @param int    $post_id     Post ID.
 */
function devnahian_render_gutenberg_blocks_column( $column_name, $post_id ) {
	if ( 'dnth_gb_blocks' !== $column_name ) {
		return;
	}

	$post_obj = get_post( $post_id );
	$counts   = devnahian_count_gutenberg_blocks( $post_obj ? $post_obj->post_content : '' );
	$total    = (int) $counts['total'];
	$col_cnt  = (int) $counts['collection'];

	if ( $total <= 0 ) {
		echo '<span style="color:#64748b;">0</span>';
		return;
	}

	$title_attr = sprintf(
		/* translators: 1: total blocks, 2: collection blocks */
		__( 'Total Gutenberg blocks: %1$d (Theme Collection: %2$d)', 'devnahian' ),
		$total,
		$col_cnt
	);

	echo '<span title="' . esc_attr( $title_attr ) . '" style="display:inline-flex;align-items:center;gap:6px;font-weight:600;">';
	echo '<span>' . esc_html( number_format_i18n( $total ) ) . '</span>';
	if ( $col_cnt > 0 ) {
		echo '<span style="font-size:11px;font-weight:600;padding:1px 6px;border-radius:999px;background:#e0f2fe;color:#0369a1;">' . esc_html( sprintf( __( '%d col', 'devnahian' ), $col_cnt ) ) . '</span>';
	}
	echo '</span>';
}
add_action( 'manage_post_posts_custom_column', 'devnahian_render_gutenberg_blocks_column', 10, 2 );

/**
 * Keep the new column compact on the All Posts screen.
 */
function devnahian_gutenberg_blocks_column_css() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-post' !== $screen->id ) {
		return;
	}
	?>
	<style>
		.wp-list-table .column-dnth_gb_blocks {
			width: 110px;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'devnahian_gutenberg_blocks_column_css' );