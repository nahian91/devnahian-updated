<?php
/**
 * Tab: Leaderboard (Period Filter, Category Filter, Post Search, Avg. Duration, Words, Quality /10, SEO Score, Column Toggles & Table)
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$lb_range = isset( $_GET['range'] ) ? sanitize_key( wp_unslash( $_GET['range'] ) ) : 'all';
if ( ! in_array( $lb_range, array( 'all', 'today', 'yesterday', '7days', '15days' ), true ) ) {
	$lb_range = 'all';
}

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'views';
if ( ! in_array( $orderby, array( 'title', 'views', 'duration', 'words', 'quality', 'seo', 'rating', 'updated' ), true ) ) {
	$orderby = 'views';
}

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$order = isset( $_GET['order'] ) ? strtolower( sanitize_key( wp_unslash( $_GET['order'] ) ) ) : 'desc';
if ( ! in_array( $order, array( 'asc', 'desc' ), true ) ) {
	$order = 'desc';
}

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$show_trending_tab = ( isset( $_GET['trending'] ) && 1 === absint( wp_unslash( $_GET['trending'] ) ) ) ? 1 : 0;
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$stale_filter = ( isset( $_GET['stale_6m'] ) && 1 === absint( wp_unslash( $_GET['stale_6m'] ) ) ) ? 1 : 0;
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$cat_filter   = isset( $_GET['cat'] ) ? absint( wp_unslash( $_GET['cat'] ) ) : 0;
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$search_query = isset( $_GET['s'] ) ? trim( sanitize_text_field( wp_unslash( $_GET['s'] ) ) ) : '';
// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$current_page = isset( $_GET['paged'] ) ? max( 1, absint( wp_unslash( $_GET['paged'] ) ) ) : 1;
$per_page     = 20;

$stale_count = (int) ( $bundle['stale_count'] ?? 0 );
$leaderboard = $bundle['leaderboard'] ?? array();

if ( ! function_exists( 'devnahian_get_post_word_count_cached' ) ) {
	/**
	 * Get word count for a post safely.
	 *
	 * @param int $post_id Post ID.
	 * @return int
	 */
	function devnahian_get_post_word_count_cached( $post_id ) {
		$post_id = absint( $post_id );
		if ( $post_id <= 0 ) {
			return 0;
		}
		$content = (string) get_post_field( 'post_content', $post_id );
		$plain   = trim( wp_strip_all_tags( strip_shortcodes( $content ) ) );
		if ( '' === $plain ) {
			return 0;
		}
		$words = preg_split( '/\s+/u', $plain, -1, PREG_SPLIT_NO_EMPTY );
		return is_array( $words ) ? count( $words ) : 0;
	}
}

if ( ! function_exists( 'devnahian_calculate_post_quality_out_of_10' ) ) {
	/**
	 * Calculate a 0-10 post quality score from word count, average read duration, and freshness.
	 *
	 * @param int  $word_count   Total word count.
	 * @param int  $avg_duration Average duration in seconds.
	 * @param bool $is_stale_6m  Whether post hasn't been updated in 6+ months.
	 * @return array{score:float,needs_improvement:bool,hint:string}
	 */
	function devnahian_calculate_post_quality_out_of_10( $word_count, $avg_duration, $is_stale_6m ) {
		$word_count   = max( 0, (int) $word_count );
		$avg_duration = max( 0, (int) $avg_duration );

		// 1. Depth / Word count (up to 4.5 pts)
		if ( $word_count >= 1500 ) {
			$depth_pts = 4.5;
		} elseif ( $word_count >= 900 ) {
			$depth_pts = 3.5;
		} elseif ( $word_count >= 500 ) {
			$depth_pts = 2.5;
		} elseif ( $word_count >= 250 ) {
			$depth_pts = 1.5;
		} else {
			$depth_pts = 0.5;
		}

		// 2. Engagement / Avg duration (up to 3.5 pts)
		if ( $avg_duration >= 120 ) {
			$eng_pts = 3.5;
		} elseif ( $avg_duration >= 60 ) {
			$eng_pts = 2.5;
		} elseif ( $avg_duration >= 25 ) {
			$eng_pts = 1.5;
		} else {
			$eng_pts = 0.5;
		}

		// 3. Freshness (up to 2.0 pts)
		$fresh_pts = $is_stale_6m ? 0.5 : 2.0;

		$score = round( min( 10.0, max( 1.0, $depth_pts + $eng_pts + $fresh_pts ) ), 1 );

		$hints = array();
		if ( $word_count < 600 ) {
			$hints[] = __( 'add more detailed content', 'devnahian' );
		}
		if ( $avg_duration < 45 ) {
			$hints[] = __( 'improve readability & retention', 'devnahian' );
		}
		if ( $is_stale_6m ) {
			$hints[] = __( 'refresh outdated info', 'devnahian' );
		}

		return array(
			'score'             => $score,
			'needs_improvement' => ( $score < 7.0 || ! empty( $hints ) ),
			'hint'              => ! empty( $hints )
				? ucfirst( implode( ', ', $hints ) )
				: __( 'Strong depth, engagement & freshness', 'devnahian' ),
		);
	}
}

if ( ! function_exists( 'devnahian_calculate_post_seo_score' ) ) {
	/**
	 * Calculate an on-page SEO score (0-100) for a post.
	 *
	 * @param int    $post_id    Post ID.
	 * @param string $title      Post title.
	 * @param int    $word_count Total word count.
	 * @return array{score:int,hint:string}
	 */
	function devnahian_calculate_post_seo_score( $post_id, $title, $word_count ) {
		$post_id    = absint( $post_id );
		$word_count = max( 0, (int) $word_count );
		$title_len  = function_exists( 'mb_strlen' ) ? mb_strlen( trim( (string) $title ) ) : strlen( trim( (string) $title ) );
		$excerpt    = trim( (string) get_post_field( 'post_excerpt', $post_id ) );
		$raw_html   = (string) get_post_field( 'post_content', $post_id );
		$has_thumb  = has_post_thumbnail( $post_id );
		$has_links  = ( false !== stripos( $raw_html, '<a ' ) || false !== stripos( $raw_html, 'href=' ) );

		$score   = 0;
		$missing = array();

		// 1. Title length (20 pts)
		if ( $title_len >= 25 && $title_len <= 70 ) {
			$score += 20;
		} elseif ( $title_len > 0 ) {
			$score += 10;
			$missing[] = __( 'tune title length', 'devnahian' );
		} else {
			$missing[] = __( 'add title', 'devnahian' );
		}

		// 2. Content word depth (30 pts)
		if ( $word_count >= 800 ) {
			$score += 30;
		} elseif ( $word_count >= 400 ) {
			$score += 20;
			$missing[] = __( 'expand word count', 'devnahian' );
		} elseif ( $word_count >= 150 ) {
			$score += 10;
			$missing[] = __( 'add more body text', 'devnahian' );
		} else {
			$missing[] = __( 'thin content', 'devnahian' );
		}

		// 3. Excerpt / Meta summary (20 pts)
		if ( '' !== $excerpt ) {
			$score += 20;
		} else {
			$missing[] = __( 'add excerpt', 'devnahian' );
		}

		// 4. Featured image (15 pts)
		if ( $has_thumb ) {
			$score += 15;
		} else {
			$missing[] = __( 'set featured image', 'devnahian' );
		}

		// 5. Internal / external links (15 pts)
		if ( $has_links ) {
			$score += 15;
		} else {
			$missing[] = __( 'add helpful links', 'devnahian' );
		}

		$score = max( 0, min( 100, $score ) );

		return array(
			'score' => $score,
			'hint'  => ! empty( $missing )
				? ucfirst( implode( ', ', $missing, ) )
				: __( 'SEO ready', 'devnahian' ),
		);
	}
}

foreach ( $leaderboard as &$lb_item ) {
	$pid_tmp        = (int) ( $lb_item['id'] ?? 0 );
	$title_tmp      = (string) ( $lb_item['title'] ?? '' );
	$w_cnt          = isset( $lb_item['word_count'] ) ? (int) $lb_item['word_count'] : devnahian_get_post_word_count_cached( $pid_tmp );
	$dur_tmp        = (int) ( $lb_item['avg_duration'] ?? 0 );
	$stale_tmp      = ! empty( $lb_item['is_stale_6m'] );
	$q_info         = devnahian_calculate_post_quality_out_of_10( $w_cnt, $dur_tmp, $stale_tmp );
	$seo_info       = devnahian_calculate_post_seo_score( $pid_tmp, $title_tmp, $w_cnt );

	$lb_item['word_count']        = $w_cnt;
	$lb_item['post_quality_10']   = $q_info['score'];
	$lb_item['needs_improvement'] = $q_info['needs_improvement'];
	$lb_item['quality_hint']      = $q_info['hint'];
	$lb_item['seo_score']         = $seo_info['score'];
	$lb_item['seo_hint']          = $seo_info['hint'];
}
unset( $lb_item );

$categories_list = get_categories(
	array(
		'taxonomy'   => 'category',
		'hide_empty' => true,
		'orderby'    => 'name',
		'order'      => 'ASC',
	)
);

if ( $cat_filter > 0 ) {
	$leaderboard = array_values(
		array_filter(
			$leaderboard,
			function ( $row ) use ( $cat_filter ) {
				return in_array( $cat_filter, (array) ( $row['categories'] ?? array() ), true );
			}
		)
	);
}

if ( 1 === $stale_filter ) {
	$leaderboard = array_values(
		array_filter(
			$leaderboard,
			function ( $row ) {
				return ! empty( $row['is_stale_6m'] );
			}
		)
	);
}

if ( '' !== $search_query ) {
	$needle_lower = function_exists( 'mb_strtolower' ) ? mb_strtolower( $search_query ) : strtolower( $search_query );
	$needle_id    = ctype_digit( $search_query ) ? absint( $search_query ) : 0;

	$leaderboard = array_values(
		array_filter(
			$leaderboard,
			function ( $row ) use ( $needle_lower, $needle_id ) {
				$title_hay = function_exists( 'mb_strtolower' )
					? mb_strtolower( (string) ( $row['title'] ?? '' ) )
					: strtolower( (string) ( $row['title'] ?? '' ) );
				$id_match  = ( $needle_id > 0 && (int) ( $row['id'] ?? 0 ) === $needle_id );

				return $id_match || ( false !== strpos( $title_hay, $needle_lower ) );
			}
		)
	);
}

// Only render 7-day trending block when explicitly requested via trending=1.
$trending_list_html = ( 1 === $show_trending_tab && function_exists( 'devnahian_render_7day_trending_list' ) )
	? devnahian_render_7day_trending_list( $leaderboard )
	: '';

if ( 'all' !== $lb_range ) {
	$period_map = function_exists( 'devnahian_get_leaderboard_period_map' )
		? devnahian_get_leaderboard_period_map( $lb_range )
		: array();
	$filtered   = array();
	foreach ( $leaderboard as $row ) {
		$pid   = (int) $row['id'];
		$p_val = absint( $period_map[ $pid ] ?? 0 );
		if ( $p_val > 0 ) {
			$row['display_views'] = $p_val;
			$filtered[]           = $row;
		}
	}
	usort(
		$filtered,
		function ( $a, $b ) {
			$cmp = ( (int) ( $b['display_views'] ?? 0 ) ) <=> ( (int) ( $a['display_views'] ?? 0 ) );
			if ( 0 !== $cmp ) {
				return $cmp;
			}
			return ( (int) ( $b['views'] ?? 0 ) ) <=> ( (int) ( $a['views'] ?? 0 ) );
		}
	);
	$leaderboard = array_slice( $filtered, 0, 20 );
} else {
	foreach ( $leaderboard as &$row ) {
		$row['display_views'] = (int) ( $row['views'] ?? 0 );
	}
	unset( $row );
}

if ( ! ( 'views' === $orderby && 'desc' === $order ) ) {
	usort(
		$leaderboard,
		function ( $a, $b ) use ( $orderby, $order ) {
			$cmp = 0;
			if ( 'title' === $orderby ) {
				$cmp = strcmp( (string) ( $a['title_sort'] ?? '' ), (string) ( $b['title_sort'] ?? '' ) );
			} elseif ( 'duration' === $orderby ) {
				$cmp = ( (int) ( $a['avg_duration'] ?? 0 ) ) <=> ( (int) ( $b['avg_duration'] ?? 0 ) );
			} elseif ( 'words' === $orderby ) {
				$cmp = ( (int) ( $a['word_count'] ?? 0 ) ) <=> ( (int) ( $b['word_count'] ?? 0 ) );
			} elseif ( 'quality' === $orderby ) {
				$cmp = ( (float) ( $a['post_quality_10'] ?? 0 ) ) <=> ( (float) ( $b['post_quality_10'] ?? 0 ) );
			} elseif ( 'seo' === $orderby ) {
				$cmp = ( (int) ( $a['seo_score'] ?? 0 ) ) <=> ( (int) ( $b['seo_score'] ?? 0 ) );
			} elseif ( 'rating' === $orderby ) {
				$cmp = ( (float) ( $a['quality_score'] ?? 0 ) ) <=> ( (float) ( $b['quality_score'] ?? 0 ) );
			} elseif ( 'updated' === $orderby ) {
				$cmp = ( (int) ( $a['last_updated_ts'] ?? 0 ) ) <=> ( (int) ( $b['last_updated_ts'] ?? 0 ) );
			} else {
				$cmp = ( (int) ( $a['display_views'] ?? 0 ) ) <=> ( (int) ( $b['display_views'] ?? 0 ) );
			}

			if ( 0 === $cmp ) {
				$cmp = ( (int) ( $a['id'] ?? 0 ) ) <=> ( (int) ( $b['id'] ?? 0 ) );
			}

			return 'asc' === $order ? $cmp : -$cmp;
		}
	);
}

$total_lb_items = count( $leaderboard );
$total_pages    = max( 1, (int) ceil( $total_lb_items / $per_page ) );
if ( $current_page > $total_pages ) {
	$current_page = $total_pages;
}
$offset       = ( $current_page - 1 ) * $per_page;
$paged_leader = array_slice( $leaderboard, $offset, $per_page );

$lb_filter_base = add_query_arg(
	array(
		'period'   => 'leaderboard',
		'range'    => $lb_range,
		'orderby'  => $orderby,
		'order'    => $order,
		'stale_6m' => $stale_filter,
		'cat'      => $cat_filter,
		's'        => $search_query,
		'trending' => $show_trending_tab,
	),
	$base_url
);

$trending_toggle_url = add_query_arg(
	array(
		'period'   => 'leaderboard',
		'range'    => $lb_range,
		'cat'      => $cat_filter,
		'stale_6m' => $stale_filter,
		's'        => $search_query,
		'trending' => ( 1 === $show_trending_tab ? 0 : 1 ),
		'paged'    => 1,
	),
	$base_url
);

$table_columns = array(
	'rank'     => __( 'Rank', 'devnahian' ),
	'title'    => __( 'Post Title', 'devnahian' ),
	'views'    => 'all' === $lb_range ? __( 'Views', 'devnahian' ) : __( 'Period Views', 'devnahian' ),
	'duration' => __( 'Avg. Duration', 'devnahian' ),
	'words'    => __( 'Words', 'devnahian' ),
	'quality'  => __( 'Post Quality (/10)', 'devnahian' ),
	'seo'      => __( 'SEO Score', 'devnahian' ),
	'updated'  => __( 'Last Updated', 'devnahian' ),
);
?>

<style>
	.dnth-q10-wrap {
		display: flex;
		flex-direction: column;
		gap: 4px;
	}
	.dnth-q10-badge {
		display: inline-flex;
		align-items: center;
		gap: 4px;
		padding: 3px 9px;
		border-radius: 999px;
		font-size: 12px;
		font-weight: 800;
		font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		width: fit-content;
	}
	.dnth-q10-badge.is-strong {
		background: #dcfce7;
		color: #15803d;
		border: 1px solid #86efac;
	}
	.dnth-q10-badge.is-improve {
		background: #fef3c7;
		color: #b45309;
		border: 1px solid #fde68a;
	}
	.dnth-q10-badge.is-poor {
		background: #fee2e2;
		color: #b91c1c;
		border: 1px solid #fecaca;
	}
	.dnth-q10-hint {
		font-size: 11px;
		line-height: 1.35;
		color: #64748b;
	}
	.dnth-words-pill {
		font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		font-size: 12.5px;
		font-weight: 700;
		color: #0f172a;
	}
	.dnth-col-opt-box {
		position: relative;
		display: inline-block;
	}
	.dnth-col-opt-btn {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 6px 12px;
		border-radius: 8px;
		border: 1px solid #cbd5e1;
		background: #ffffff;
		color: #0f172a;
		font-size: 12px;
		font-weight: 700;
		cursor: pointer;
	}
	.dnth-col-opt-btn:hover {
		background: #f8fafc;
		border-color: #94a3b8;
	}
	.dnth-col-opt-popover {
		display: none;
		margin-top: 10px;
		margin-bottom: 14px;
		padding: 14px 16px;
		background: #ffffff;
		border: 1px solid #cbd5e1;
		border-radius: 12px;
		box-shadow: 0 8px 20px -8px rgba(15, 23, 42, 0.12);
	}
	.dnth-col-opt-popover.is-open {
		display: block;
	}
	.dnth-col-opt-head {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 10px;
		margin-bottom: 10px;
		font-size: 12px;
		font-weight: 800;
		color: #334155;
	}
	.dnth-col-opt-grid {
		display: flex;
		flex-wrap: wrap;
		gap: 12px 18px;
	}
	.dnth-col-opt-item {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		font-size: 12.5px;
		font-weight: 600;
		color: #0f172a;
		cursor: pointer;
	}
	.dnth-col-hidden {
		display: none !important;
	}
</style>

<div class="dnth-lb-toolbar">
	<div class="dnth-lb-quick-filters">
		<a
			href="<?php echo esc_url( add_query_arg( array( 'period' => 'leaderboard', 'range' => $lb_range, 'orderby' => $orderby, 'order' => $order, 'stale_6m' => 0, 'cat' => $cat_filter, 's' => $search_query, 'trending' => $show_trending_tab, 'paged' => 1 ), $base_url ) ); ?>"
			class="dnth-lb-filter-chip <?php echo 0 === $stale_filter ? 'is-active' : ''; ?>"
		>
			<?php
			printf(
				/* translators: %s: Total published posts count. */
				esc_html__( 'All Posts (%s)', 'devnahian' ),
				esc_html( number_format_i18n( $total_posts ) )
			);
			?>
		</a>
		<a
			href="<?php echo esc_url( add_query_arg( array( 'period' => 'leaderboard', 'range' => $lb_range, 'orderby' => $orderby, 'order' => $order, 'stale_6m' => 1, 'cat' => $cat_filter, 's' => $search_query, 'trending' => $show_trending_tab, 'paged' => 1 ), $base_url ) ); ?>"
			class="dnth-lb-filter-chip is-stale <?php echo 1 === $stale_filter ? 'is-active' : ''; ?>"
		>
			<?php
			printf(
				/* translators: %s: Count of posts not updated in 6+ months. */
				esc_html__( '6M+ Old Updates (%s)', 'devnahian' ),
				esc_html( number_format_i18n( $stale_count ) )
			);
			?>
		</a>

		<a
			href="<?php echo esc_url( $trending_toggle_url ); ?>"
			class="dnth-lb-filter-chip <?php echo 1 === $show_trending_tab ? 'is-active' : ''; ?>"
		>
			<?php echo 1 === $show_trending_tab ? esc_html__( 'Hide 7-Day Trending', 'devnahian' ) : esc_html__( '7-Day Trending', 'devnahian' ); ?>
		</a>

		<button type="button" id="dnth-toggle-col-popover" class="dnth-col-opt-btn" aria-expanded="false">
			<span><?php esc_html_e( 'Screen Options (Columns)', 'devnahian' ); ?></span>
		</button>

		<form method="get" action="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>" class="dnth-lb-cat-form">
			<input type="hidden" name="page" value="devnahian-post-analytics" />
			<input type="hidden" name="period" value="leaderboard" />
			<input type="hidden" name="range" value="<?php echo esc_attr( $lb_range ); ?>" />
			<input type="hidden" name="orderby" value="<?php echo esc_attr( $orderby ); ?>" />
			<input type="hidden" name="order" value="<?php echo esc_attr( $order ); ?>" />
			<input type="hidden" name="stale_6m" value="<?php echo esc_attr( (string) $stale_filter ); ?>" />
			<input type="hidden" name="trending" value="<?php echo esc_attr( (string) $show_trending_tab ); ?>" />
			<select id="dnth-cat-filter" name="cat" class="dnth-lb-cat-select" onchange="this.form.submit()">
				<option value="0"><?php esc_html_e( 'All Categories', 'devnahian' ); ?></option>
				<?php foreach ( $categories_list as $cat_obj ) : ?>
					<option value="<?php echo esc_attr( (string) $cat_obj->term_id ); ?>" <?php selected( $cat_filter, (int) $cat_obj->term_id ); ?>>
						<?php echo esc_html( $cat_obj->name . ' (' . number_format_i18n( (int) $cat_obj->count ) . ')' ); ?>
					</option>
				<?php endforeach; ?>
			</select>

			<input
				type="search"
				name="s"
				class="dnth-lb-search-input"
				value="<?php echo esc_attr( $search_query ); ?>"
				placeholder="<?php esc_attr_e( 'Search post title or ID...', 'devnahian' ); ?>"
			/>
			<button type="submit" class="button dnth-lb-search-btn"><?php esc_html_e( 'Search', 'devnahian' ); ?></button>
			<?php if ( '' !== $search_query ) : ?>
				<a href="<?php echo esc_url( add_query_arg( array( 'period' => 'leaderboard', 'range' => $lb_range, 'orderby' => $orderby, 'order' => $order, 'stale_6m' => $stale_filter, 'cat' => $cat_filter, 's' => '', 'trending' => $show_trending_tab, 'paged' => 1 ), $base_url ) ); ?>" class="dnth-lb-clear-btn">
					<?php esc_html_e( 'Clear', 'devnahian' ); ?>
				</a>
			<?php endif; ?>
		</form>
	</div>

	<span class="description">
		<?php
		printf(
			/* translators: 1: Current page, 2: Total pages, 3: Total matching posts. */
			esc_html__( 'Page %1$s of %2$s (%3$s posts)', 'devnahian' ),
			esc_html( number_format_i18n( $current_page ) ),
			esc_html( number_format_i18n( $total_pages ) ),
			esc_html( number_format_i18n( $total_lb_items ) )
		);
		?>
	</span>
</div>

<div id="dnth-col-opt-popover" class="dnth-col-opt-popover" aria-label="<?php esc_attr_e( 'Toggle Table Columns', 'devnahian' ); ?>">
	<div class="dnth-col-opt-head">
		<span><?php esc_html_e( 'Show or Hide Columns', 'devnahian' ); ?></span>
		<button type="button" id="dnth-reset-cols-btn" class="button button-small"><?php esc_html_e( 'Show All', 'devnahian' ); ?></button>
	</div>
	<div class="dnth-col-opt-grid">
		<?php foreach ( $table_columns as $col_key => $col_label ) : ?>
			<label class="dnth-col-opt-item">
				<input type="checkbox" class="js-dnth-col-toggle" data-col="<?php echo esc_attr( $col_key ); ?>" checked />
				<span><?php echo esc_html( $col_label ); ?></span>
			</label>
		<?php endforeach; ?>
	</div>
</div>

<div class="dnth-lb-filter-bar">
	<div class="dnth-lb-range-pills">
		<?php
		$lb_ranges = array(
			'all'       => __( 'All Time', 'devnahian' ),
			'today'     => __( 'Today Top 20', 'devnahian' ),
			'yesterday' => __( 'Yesterday Top 20', 'devnahian' ),
			'7days'     => __( 'Last 7 Days Top 20', 'devnahian' ),
			'15days'    => __( 'Last 15 Days Top 20', 'devnahian' ),
		);
		foreach ( $lb_ranges as $r_key => $r_label ) :
			$r_url = add_query_arg(
				array(
					'period'   => 'leaderboard',
					'range'    => $r_key,
					'cat'      => $cat_filter,
					'stale_6m' => $stale_filter,
					's'        => $search_query,
					'trending' => $show_trending_tab,
					'paged'    => 1,
				),
				$base_url
			);
			?>
			<a href="<?php echo esc_url( $r_url ); ?>" class="dnth-lb-range-pill <?php echo $lb_range === $r_key ? 'is-active' : ''; ?>">
				<?php echo esc_html( $r_label ); ?>
			</a>
		<?php endforeach; ?>
	</div>
</div>

<?php if ( '' !== $trending_list_html ) : ?>
	<?php echo $trending_list_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside devnahian_render_7day_trending_list(). ?>
<?php endif; ?>

<?php if ( ! empty( $paged_leader ) ) : ?>
	<table id="dnth-leaderboard-table" class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th data-col="rank" style="width:65px;"><?php esc_html_e( 'Rank', 'devnahian' ); ?></th>
				<th data-col="title"><?php echo devnahian_render_leaderboard_sort_header( 'title', __( 'Post Title', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
				<th data-col="views" style="width:145px;"><?php echo devnahian_render_leaderboard_sort_header( 'views', 'all' === $lb_range ? __( 'Views', 'devnahian' ) : __( 'Period Views', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
				<th data-col="duration" style="width:125px;"><?php echo devnahian_render_leaderboard_sort_header( 'duration', __( 'Avg. Duration', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
				<th data-col="words" style="width:105px;"><?php echo devnahian_render_leaderboard_sort_header( 'words', __( 'Words', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
				<th data-col="quality" style="width:175px;"><?php echo devnahian_render_leaderboard_sort_header( 'quality', __( 'Post Quality (/10)', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
				<th data-col="seo" style="width:165px;"><?php echo devnahian_render_leaderboard_sort_header( 'seo', __( 'SEO Score', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
				<th data-col="updated" style="width:180px;"><?php echo devnahian_render_leaderboard_sort_header( 'updated', __( 'Last Updated', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $paged_leader as $idx => $lb_row ) : ?>
				<?php
				$row_pid         = (int) $lb_row['id'];
				$edit_url        = (string) get_edit_post_link( $row_pid );
				$view_url        = (string) get_permalink( $row_pid );
				$display_rank    = $offset + $idx + 1;
				$updated_display = '' !== (string) $lb_row['last_updated_raw']
					? mysql2date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (string) $lb_row['last_updated_raw'] )
					: __( 'N/A', 'devnahian' );
				$is_stale_6m     = ! empty( $lb_row['is_stale_6m'] );
				$view_move       = (string) ( $lb_row['view_move'] ?? 'same' );
				$view_diff       = (int) ( $lb_row['view_diff'] ?? 0 );
				$shown_views     = (int) ( $lb_row['display_views'] ?? $lb_row['views'] ?? 0 );
				$avg_dur_sec     = (int) ( $lb_row['avg_duration'] ?? 0 );
				$dur_sessions    = (int) ( $lb_row['duration_sessions'] ?? 0 );
				$avg_dur_label   = function_exists( 'devnahian_format_duration_seconds' )
					? devnahian_format_duration_seconds( $avg_dur_sec )
					: ( $avg_dur_sec > 0 ? $avg_dur_sec . 's' : '—' );
				$words_count     = (int) ( $lb_row['word_count'] ?? 0 );
				$q10_score       = (float) ( $lb_row['post_quality_10'] ?? 0 );
				$q10_hint        = (string) ( $lb_row['quality_hint'] ?? '' );
				$q10_cls         = $q10_score >= 7.5 ? 'is-strong' : ( $q10_score >= 5.0 ? 'is-improve' : 'is-poor' );
				$seo_score       = (int) ( $lb_row['seo_score'] ?? 0 );
				$seo_hint        = (string) ( $lb_row['seo_hint'] ?? '' );
				$seo_cls         = $seo_score >= 75 ? 'is-strong' : ( $seo_score >= 50 ? 'is-improve' : 'is-poor' );
				?>
				<tr>
					<td data-col="rank"><strong>#<?php echo esc_html( number_format_i18n( $display_rank ) ); ?></strong></td>
					<td data-col="title">
						<strong>
							<?php if ( '' !== $edit_url ) : ?>
								<a href="<?php echo esc_url( $edit_url ); ?>"><?php echo esc_html( (string) $lb_row['title'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( (string) $lb_row['title'] ); ?>
							<?php endif; ?>
						</strong>
						<?php if ( '' !== $view_url ) : ?>
							<div class="row-actions">
								<span class="view">
									<a href="<?php echo esc_url( $view_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View Post', 'devnahian' ); ?></a>
								</span>
							</div>
						<?php endif; ?>
					</td>
					<td data-col="views">
						<div class="dnth-lb-views-cell">
							<span class="dnth-lb-views-num"><?php echo esc_html( number_format_i18n( $shown_views ) ); ?></span>
							<?php if ( 'all' === $lb_range && 'up' === $view_move ) : ?>
								<span class="dnth-move-badge is-promo">&#9650; +<?php echo esc_html( number_format_i18n( abs( $view_diff ) ) ); ?></span>
							<?php elseif ( 'all' === $lb_range && 'down' === $view_move ) : ?>
								<span class="dnth-move-badge is-demo">&#9660; -<?php echo esc_html( number_format_i18n( abs( $view_diff ) ) ); ?></span>
							<?php endif; ?>
						</div>
					</td>
					<td data-col="duration">
						<span class="dnth-today-hero-badge <?php echo $avg_dur_sec > 0 ? '' : 'is-zero'; ?>" title="<?php echo esc_attr( sprintf( __( 'Based on %d active reading sessions', 'devnahian' ), $dur_sessions ) ); ?>">
							<strong><?php echo esc_html( $avg_dur_label ); ?></strong>
						</span>
					</td>
					<td data-col="words">
						<span class="dnth-words-pill"><?php echo esc_html( number_format_i18n( $words_count ) ); ?></span>
					</td>
					<td data-col="quality">
						<div class="dnth-q10-wrap">
							<span class="dnth-q10-badge <?php echo esc_attr( $q10_cls ); ?>">
								<?php echo esc_html( number_format_i18n( $q10_score, 1 ) . ' / 10' ); ?>
							</span>
							<?php if ( '' !== $q10_hint ) : ?>
								<span class="dnth-q10-hint"><?php echo esc_html( $q10_hint ); ?></span>
							<?php endif; ?>
						</div>
					</td>
					<td data-col="seo">
						<div class="dnth-q10-wrap">
							<span class="dnth-q10-badge <?php echo esc_attr( $seo_cls ); ?>">
								<?php echo esc_html( number_format_i18n( $seo_score ) . ' / 100' ); ?>
							</span>
							<?php if ( '' !== $seo_hint ) : ?>
								<span class="dnth-q10-hint"><?php echo esc_html( $seo_hint ); ?></span>
							<?php endif; ?>
						</div>
					</td>
					<td data-col="updated">
						<div class="dnth-lb-updated-cell">
							<span><?php echo esc_html( $updated_display ); ?></span>
							<?php if ( $is_stale_6m ) : ?>
								<span class="dnth-red-stale-badge"><?php esc_html_e( '6M+ Old Update', 'devnahian' ); ?></span>
							<?php endif; ?>
						</div>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

	<?php if ( $total_pages > 1 ) : ?>
		<?php
		$window_radius = 2;
		$start_page    = max( 1, $current_page - $window_radius );
		$end_page      = min( $total_pages, $current_page + $window_radius );
		?>
		<div class="dnth-lb-pagination">
			<span class="description">
				<?php
				$from_item = $offset + 1;
				$to_item   = min( $total_lb_items, $offset + $per_page );
				printf(
					/* translators: 1: First item number, 2: Last item number, 3: Total items. */
					esc_html__( 'Showing %1$s–%2$s of %3$s', 'devnahian' ),
					esc_html( number_format_i18n( $from_item ) ),
					esc_html( number_format_i18n( $to_item ) ),
					esc_html( number_format_i18n( $total_lb_items ) )
				);
				?>
			</span>
			<div class="dnth-lb-page-links">
				<?php for ( $p = $start_page; $p <= $end_page; $p++ ) : ?>
					<a href="<?php echo esc_url( add_query_arg( 'paged', $p, $lb_filter_base ) ); ?>" class="dnth-lb-page-btn <?php echo $p === $current_page ? 'is-current' : ''; ?>">
						<?php echo esc_html( number_format_i18n( $p ) ); ?>
					</a>
				<?php endfor; ?>
			</div>
		</div>
	<?php endif; ?>
<?php else : ?>
	<p><?php echo esc_html( $allowed_tabs['leaderboard']['empty'] ?? __( 'No published posts match the current view.', 'devnahian' ) ); ?></p>
<?php endif; ?>

<script>
	(function() {
		var storageKey = 'dnth_lb_hidden_cols_v1';
		var toggleBtn  = document.getElementById('dnth-toggle-col-popover');
		var popover    = document.getElementById('dnth-col-opt-popover');
		var resetBtn   = document.getElementById('dnth-reset-cols-btn');
		var checkboxes = document.querySelectorAll('.js-dnth-col-toggle');
		var table      = document.getElementById('dnth-leaderboard-table');

		function loadHiddenCols() {
			try {
				var raw = window.localStorage.getItem(storageKey);
				var parsed = raw ? JSON.parse(raw) : [];
				return Array.isArray(parsed) ? parsed : [];
			} catch (e) {
				return [];
			}
		}

		function saveHiddenCols(hiddenList) {
			try {
				window.localStorage.setItem(storageKey, JSON.stringify(hiddenList));
			} catch (e) {}
		}

		function applyColumnVisibility(hiddenList) {
			var hiddenSet = new Set(hiddenList);
			if (table) {
				var cells = table.querySelectorAll('[data-col]');
				cells.forEach(function(cell) {
					var colName = cell.getAttribute('data-col');
					if (hiddenSet.has(colName)) {
						cell.classList.add('dnth-col-hidden');
					} else {
						cell.classList.remove('dnth-col-hidden');
					}
				});
			}
			checkboxes.forEach(function(cb) {
				var colName = cb.getAttribute('data-col');
				cb.checked = !hiddenSet.has(colName);
			});
		}

		if (toggleBtn && popover) {
			toggleBtn.addEventListener('click', function() {
				var isOpen = popover.classList.toggle('is-open');
				toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			});
		}

		checkboxes.forEach(function(cb) {
			cb.addEventListener('change', function() {
				var hiddenList = [];
				checkboxes.forEach(function(item) {
					if (!item.checked) {
						hiddenList.push(item.getAttribute('data-col'));
					}
				});
				saveHiddenCols(hiddenList);
				applyColumnVisibility(hiddenList);
			});
		});

		if (resetBtn) {
			resetBtn.addEventListener('click', function() {
				saveHiddenCols([]);
				applyColumnVisibility([]);
			});
		}

		applyColumnVisibility(loadHiddenCols());
	})();
</script>