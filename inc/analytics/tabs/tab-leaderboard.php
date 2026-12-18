<?php
/**
 * Tab: Leaderboard (Period Filter, Category Filter, Post Search, Words, Quality /10, Focus Modal, Published, Last Updated, Column Toggles & Table)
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
if ( ! in_array( $orderby, array( 'title', 'views', 'words', 'quality', 'focus', 'published', 'rating', 'updated' ), true ) ) {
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
$under_800_words = ( isset( $_GET['under_800'] ) && 1 === absint( wp_unslash( $_GET['under_800'] ) ) ) ? 1 : 0;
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
	 * Get word count for a post safely (including dnth/theme-collection blocks when present).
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
		$parts   = array( wp_strip_all_tags( strip_shortcodes( $content ) ) );

		if ( function_exists( 'parse_blocks' ) && false !== strpos( $content, 'wp:dnth/theme-collection' ) ) {
			$blocks = parse_blocks( $content );
			$walker = static function ( $items ) use ( &$walker, &$parts ) {
				foreach ( (array) $items as $blk ) {
					if ( 'dnth/theme-collection' === ( $blk['blockName'] ?? '' ) && ! empty( $blk['attrs'] ) ) {
						$attrs = $blk['attrs'];
						foreach ( array( 'title', 'description' ) as $k ) {
							if ( ! empty( $attrs[ $k ] ) ) {
								$parts[] = (string) $attrs[ $k ];
							}
						}
						foreach ( (array) ( $attrs['features'] ?? array() ) as $feat ) {
							if ( ! empty( $feat['feature_title'] ) ) {
								$parts[] = (string) $feat['feature_title'];
							}
						}
					}
					if ( ! empty( $blk['innerBlocks'] ) ) {
						$walker( $blk['innerBlocks'] );
					}
				}
			};
			$walker( $blocks );
		}

		$plain = html_entity_decode( implode( ' ', $parts ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		$plain = trim( preg_replace( '/https?:\/\/\S+/u', ' ', (string) $plain ) );
		if ( '' === $plain ) {
			return 0;
		}
		$count = preg_match_all( '/[\p{L}\p{N}]+(?:[\'\x{2019}-][\p{L}\p{N}]+)*/u', $plain );
		return is_int( $count ) ? $count : 0;
	}
}

if ( ! function_exists( 'devnahian_calculate_post_quality_out_of_10' ) ) {
	/**
	 * Calculate a 0-10 post quality score from word count, engagement proxy, and freshness.
	 *
	 * @param int  $word_count   Total word count.
	 * @param int  $avg_duration Average duration in seconds.
	 * @param bool $is_stale_6m  Whether post hasn't been updated in 6+ months.
	 * @return array{score:float,needs_improvement:bool,hint:string}
	 */
	function devnahian_calculate_post_quality_out_of_10( $word_count, $avg_duration, $is_stale_6m ) {
		$word_count   = max( 0, (int) $word_count );
		$avg_duration = max( 0, (int) $avg_duration );

		if ( $word_count >= 1500 ) {
			$depth_pts = 4.5;
		} elseif ( $word_count >= 900 ) {
			$depth_pts = 3.5;
		} elseif ( $word_count >= 800 ) {
			$depth_pts = 3.0;
		} elseif ( $word_count >= 500 ) {
			$depth_pts = 2.5;
		} elseif ( $word_count >= 250 ) {
			$depth_pts = 1.5;
		} else {
			$depth_pts = 0.5;
		}

		if ( $avg_duration >= 120 ) {
			$eng_pts = 3.5;
		} elseif ( $avg_duration >= 60 ) {
			$eng_pts = 2.5;
		} elseif ( $avg_duration >= 25 ) {
			$eng_pts = 1.5;
		} else {
			$eng_pts = 0.5;
		}

		$fresh_pts = $is_stale_6m ? 0.5 : 2.0;
		$score     = round( min( 10.0, max( 1.0, $depth_pts + $eng_pts + $fresh_pts ) ), 1 );

		$hints = array();
		if ( $word_count < 800 ) {
			$hints[] = __( 'add more detailed content', 'devnahian' );
		}
		if ( $is_stale_6m ) {
			$hints[] = __( 'refresh outdated info', 'devnahian' );
		}

		return array(
			'score'             => $score,
			'needs_improvement' => ( $score < 7.0 || ! empty( $hints ) ),
			'hint'              => ! empty( $hints )
				? ucfirst( implode( ', ', $hints ) )
				: __( 'Strong depth & freshness', 'devnahian' ),
		);
	}
}

if ( ! function_exists( 'devnahian_get_post_focus_recommendation' ) ) {
	/**
	 * Build an actionable focus recommendation plus detailed strong/weak/action lists for the modal.
	 *
	 * @param array $row Leaderboard row data.
	 * @return array{priority:int,tag:string,tone:string,note:string,strong:array<int,string>,weak:array<int,string>,actions:array<int,string>,age_days:int,trend_label:string,sessions_label:string}
	 */
	function devnahian_get_post_focus_recommendation( $row ) {
		$words      = (int) ( $row['word_count'] ?? 0 );
		$is_stale   = ! empty( $row['is_stale_6m'] );
		$view_move  = (string) ( $row['view_move'] ?? 'same' );
		$view_diff  = (int) ( $row['view_diff'] ?? 0 );
		$views      = (int) ( $row['views'] ?? 0 );
		$quality_10 = (float) ( $row['post_quality_10'] ?? 0 );
		$sessions   = (int) ( $row['duration_sessions'] ?? 0 );
		$upd_ts     = (int) ( $row['last_updated_ts'] ?? 0 );
		$pub_ts     = (int) ( $row['published_ts'] ?? 0 );
		$age_days   = $upd_ts > 0 ? max( 0, (int) floor( ( time() - $upd_ts ) / DAY_IN_SECONDS ) ) : 0;
		$pub_age_d  = $pub_ts > 0 ? max( 0, (int) floor( ( time() - $pub_ts ) / DAY_IN_SECONDS ) ) : 0;

		$strong  = array();
		$weak    = array();
		$actions = array();

		// 1. Depth / Word count audit
		if ( $words >= 1500 ) {
			$strong[] = sprintf( __( 'Comprehensive depth: %s words (hits 1,500+ pillar tier).', 'devnahian' ), number_format_i18n( $words ) );
		} elseif ( $words >= 800 ) {
			$strong[] = sprintf( __( 'Meets 800-word baseline (%s words; %s away from 1,500 pillar tier).', 'devnahian' ), number_format_i18n( $words ), number_format_i18n( 1500 - $words ) );
			$actions[] = sprintf( __( 'Add %s words (comparison table, FAQ, or real setup examples) to reach pillar depth.', 'devnahian' ), number_format_i18n( 1500 - $words ) );
		} else {
			$weak[]    = sprintf( __( 'Under 800-word standard: %s words (%s short of minimum).', 'devnahian' ), number_format_i18n( $words ), number_format_i18n( 800 - $words ) );
			$actions[] = sprintf( __( 'Expand content by at least %s words with structured H2/H3 sections.', 'devnahian' ), number_format_i18n( 800 - $words ) );
		}

		// 2. Traffic & momentum audit
		if ( $views >= 500 ) {
			$strong[] = sprintf( __( 'High cumulative reach: %s total views.', 'devnahian' ), number_format_i18n( $views ) );
		} elseif ( $views >= 100 ) {
			$strong[] = sprintf( __( 'Healthy traffic base: %s views.', 'devnahian' ), number_format_i18n( $views ) );
		} else {
			$weak[]    = sprintf( __( 'Limited traffic so far: %s total views.', 'devnahian' ), number_format_i18n( $views ) );
			$actions[] = __( 'Add 2–3 contextual internal links from your top-viewed posts.', 'devnahian' );
		}

		if ( 'up' === $view_move && $view_diff > 0 ) {
			$strong[]  = sprintf( __( 'Positive momentum: +%s views vs previous comparison window.', 'devnahian' ), number_format_i18n( abs( $view_diff ) ) );
			$actions[] = __( 'Capitalize on momentum: sharpen above-the-fold CTA and share on X/LinkedIn.', 'devnahian' );
		} elseif ( 'down' === $view_move && $view_diff < 0 ) {
			$weak[]    = sprintf( __( 'Recent view drop: -%s views vs previous window.', 'devnahian' ), number_format_i18n( abs( $view_diff ) ) );
			$actions[] = __( 'Audit title/meta CTR and refresh intro hook for search intent.', 'devnahian' );
		} else {
			$strong[] = __( 'Traffic delta is flat/steady with no sharp drop.', 'devnahian' );
		}

		// 3. Freshness & lifecycle audit
		if ( ! $is_stale ) {
			$strong[] = sprintf( __( 'Fresh update cycle: modified %s days ago (within 6-month window).', 'devnahian' ), number_format_i18n( $age_days ) );
		} else {
			$weak[]    = sprintf( __( 'Stale update: %s days since last edit (exceeds 6-month freshness mark).', 'devnahian' ), number_format_i18n( $age_days ) );
			$actions[] = __( 'Verify demos/links, update screenshots/year references, and republish.', 'devnahian' );
		}

		if ( $pub_age_d > 0 ) {
			$strong[] = sprintf( __( 'Post age: %s days since initial publish.', 'devnahian' ), number_format_i18n( $pub_age_d ) );
		}

		// 4. Quality score & session coverage
		if ( $quality_10 >= 7.5 ) {
			$strong[] = sprintf( __( 'Strong overall quality score: %s / 10.', 'devnahian' ), number_format_i18n( $quality_10, 1 ) );
		} elseif ( $quality_10 >= 5.0 ) {
			$weak[] = sprintf( __( 'Mid-tier quality score: %s / 10 (room to climb above 7.5).', 'devnahian' ), number_format_i18n( $quality_10, 1 ) );
		} else {
			$weak[] = sprintf( __( 'Low quality score: %s / 10 (needs depth & freshness work).', 'devnahian' ), number_format_i18n( $quality_10, 1 ) );
		}

		if ( $sessions > 0 ) {
			$strong[] = sprintf( __( 'Tracked engagement across %s active reading sessions.', 'devnahian' ), number_format_i18n( $sessions ) );
		} else {
			$weak[] = __( 'No active reading-session sample recorded yet.', 'devnahian' );
		}

		if ( empty( $actions ) ) {
			$actions[] = __( 'Keep as a reference hub; link newer posts here during publishing.', 'devnahian' );
		}

		if ( 'up' === $view_move && $view_diff >= 15 ) {
			$rec = array(
				'priority' => 95,
				'tag'      => __( 'Trending · Push Now', 'devnahian' ),
				'tone'     => 'is-trend',
				'note'     => __( 'Momentum is building—prioritize internal links, CTA clarity & distribution.', 'devnahian' ),
			);
		} elseif ( $words < 800 && $views >= 100 ) {
			$rec = array(
				'priority' => 90,
				'tag'      => __( 'Expand · High Upside', 'devnahian' ),
				'tone'     => 'is-urgent',
				'note'     => __( 'Already attracting readers—expanding past 800 words has strong ROI.', 'devnahian' ),
			);
		} elseif ( $is_stale && $views >= 80 ) {
			$rec = array(
				'priority' => 85,
				'tag'      => __( 'Refresh · 6M+ Old', 'devnahian' ),
				'tone'     => 'is-warn',
				'note'     => __( 'High-value older post—refreshing outdated info protects rankings.', 'devnahian' ),
			);
		} elseif ( $words < 800 ) {
			$rec = array(
				'priority' => 75,
				'tag'      => __( 'Draft Depth · <800w', 'devnahian' ),
				'tone'     => 'is-urgent',
				'note'     => __( 'Needs deeper walkthroughs, specs, or FAQs to clear the 800-word bar.', 'devnahian' ),
			);
		} elseif ( $is_stale ) {
			$rec = array(
				'priority' => 65,
				'tag'      => __( 'Stale · Light Refresh', 'devnahian' ),
				'tone'     => 'is-warn',
				'note'     => __( 'Word count is fine, but a quick freshness pass is recommended.', 'devnahian' ),
			);
		} elseif ( 'down' === $view_move && abs( $view_diff ) >= 20 ) {
			$rec = array(
				'priority' => 60,
				'tag'      => __( 'Dipping · Re-optimize', 'devnahian' ),
				'tone'     => 'is-warn',
				'note'     => __( 'Noticeable dip—re-check snippet, headings, and supporting links.', 'devnahian' ),
			);
		} elseif ( $quality_10 >= 7.5 && $words >= 800 && ! $is_stale ) {
			$rec = array(
				'priority' => 25,
				'tag'      => __( 'Maintain · Strong', 'devnahian' ),
				'tone'     => 'is-good',
				'note'     => __( 'In great shape across depth and freshness; maintain periodically.', 'devnahian' ),
			);
		} else {
			$rec = array(
				'priority' => 45,
				'tag'      => __( 'Monitor · Polish', 'devnahian' ),
				'tone'     => 'is-neutral',
				'note'     => __( 'Solid baseline—polish formatting and internal links as needed.', 'devnahian' ),
			);
		}

		$trend_label = '0';
		if ( 'up' === $view_move && $view_diff > 0 ) {
			$trend_label = '+' . number_format_i18n( abs( $view_diff ) );
		} elseif ( 'down' === $view_move && $view_diff < 0 ) {
			$trend_label = '-' . number_format_i18n( abs( $view_diff ) );
		}

		$rec['strong']         = $strong;
		$rec['weak']           = $weak;
		$rec['actions']        = $actions;
		$rec['age_days']       = $age_days;
		$rec['trend_label']    = $trend_label;
		$rec['sessions_label'] = number_format_i18n( $sessions );

		return $rec;
	}
}

$under_800_count = 0;

foreach ( $leaderboard as &$lb_item ) {
	$pid_tmp   = (int) ( $lb_item['id'] ?? 0 );
	$w_cnt     = isset( $lb_item['word_count'] ) ? (int) $lb_item['word_count'] : devnahian_get_post_word_count_cached( $pid_tmp );
	$dur_tmp   = (int) ( $lb_item['avg_duration'] ?? 0 );
	$stale_tmp = ! empty( $lb_item['is_stale_6m'] );
	$q_info    = devnahian_calculate_post_quality_out_of_10( $w_cnt, $dur_tmp, $stale_tmp );

	if ( $w_cnt < 800 ) {
		++$under_800_count;
	}

	$lb_item['word_count']        = $w_cnt;
	$lb_item['post_quality_10']   = $q_info['score'];
	$lb_item['needs_improvement'] = $q_info['needs_improvement'];
	$lb_item['quality_hint']      = $q_info['hint'];

	$pub_ts = (int) ( $lb_item['published_ts'] ?? 0 );
	if ( $pub_ts <= 0 && $pid_tmp > 0 ) {
		$pub_ts = (int) get_post_timestamp( $pid_tmp );
	}
	$lb_item['published_ts'] = $pub_ts;

	$focus_info                   = devnahian_get_post_focus_recommendation( $lb_item );
	$lb_item['focus_priority']     = $focus_info['priority'];
	$lb_item['focus_tag']          = $focus_info['tag'];
	$lb_item['focus_tone']         = $focus_info['tone'];
	$lb_item['focus_note']         = $focus_info['note'];
	$lb_item['focus_strong']       = $focus_info['strong'];
	$lb_item['focus_weak']         = $focus_info['weak'];
	$lb_item['focus_actions']      = $focus_info['actions'];
	$lb_item['focus_age_days']     = $focus_info['age_days'];
	$lb_item['focus_trend_label']  = $focus_info['trend_label'];
	$lb_item['focus_sess_label']   = $focus_info['sessions_label'];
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

if ( 1 === $under_800_words ) {
	$leaderboard = array_values(
		array_filter(
			$leaderboard,
			function ( $row ) {
				return (int) ( $row['word_count'] ?? 0 ) < 800;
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
			} elseif ( 'words' === $orderby ) {
				$cmp = ( (int) ( $a['word_count'] ?? 0 ) ) <=> ( (int) ( $b['word_count'] ?? 0 ) );
			} elseif ( 'quality' === $orderby ) {
				$cmp = ( (float) ( $a['post_quality_10'] ?? 0 ) ) <=> ( (float) ( $b['post_quality_10'] ?? 0 ) );
			} elseif ( 'focus' === $orderby ) {
				$cmp = ( (int) ( $a['focus_priority'] ?? 0 ) ) <=> ( (int) ( $b['focus_priority'] ?? 0 ) );
			} elseif ( 'published' === $orderby ) {
				$cmp = ( (int) ( $a['published_ts'] ?? 0 ) ) <=> ( (int) ( $b['published_ts'] ?? 0 ) );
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
		'period'    => 'leaderboard',
		'range'     => $lb_range,
		'orderby'   => $orderby,
		'order'     => $order,
		'stale_6m'  => $stale_filter,
		'under_800' => $under_800_words,
		'cat'       => $cat_filter,
		's'         => $search_query,
		'trending'  => $show_trending_tab,
	),
	$base_url
);

$trending_toggle_url = add_query_arg(
	array(
		'period'    => 'leaderboard',
		'range'     => $lb_range,
		'cat'       => $cat_filter,
		'stale_6m'  => $stale_filter,
		'under_800' => $under_800_words,
		's'         => $search_query,
		'trending'  => ( 1 === $show_trending_tab ? 0 : 1 ),
		'paged'     => 1,
	),
	$base_url
);

$table_columns = array(
	'rank'      => __( 'Rank', 'devnahian' ),
	'title'     => __( 'Post Title', 'devnahian' ),
	'views'     => 'all' === $lb_range ? __( 'Views', 'devnahian' ) : __( 'Period Views', 'devnahian' ),
	'words'     => __( 'Words', 'devnahian' ),
	'quality'   => __( 'Quality (/10)', 'devnahian' ),
	'focus'     => __( 'Focus / Action', 'devnahian' ),
	'published' => __( 'Published', 'devnahian' ),
	'updated'   => __( 'Last Updated', 'devnahian' ),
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
		display: inline-flex;
		align-items: center;
		justify-content: center;
		padding: 3px 9px;
		border-radius: 999px;
		font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		font-size: 12px;
		font-weight: 800;
	}
	.dnth-words-pill.is-above-800 {
		background: #dcfce7;
		color: #15803d;
		border: 1px solid #86efac;
	}
	.dnth-words-pill.is-under-800 {
		background: #fee2e2;
		color: #b91c1c;
		border: 1px solid #fecaca;
	}
	.dnth-focus-badge {
		display: inline-flex;
		align-items: center;
		padding: 3px 9px;
		border-radius: 999px;
		font-size: 11.5px;
		font-weight: 700;
		width: fit-content;
		line-height: 1.25;
	}
	.dnth-focus-badge.is-trend {
		background: #e0f2fe;
		color: #0369a1;
		border: 1px solid #7dd3fc;
	}
	.dnth-focus-badge.is-urgent {
		background: #fee2e2;
		color: #b91c1c;
		border: 1px solid #fca5a5;
	}
	.dnth-focus-badge.is-warn {
		background: #fef3c7;
		color: #b45309;
		border: 1px solid #fcd34d;
	}
	.dnth-focus-badge.is-good {
		background: #dcfce7;
		color: #15803d;
		border: 1px solid #86efac;
	}
	.dnth-focus-badge.is-neutral {
		background: #f1f5f9;
		color: #334155;
		border: 1px solid #cbd5e1;
	}
	.dnth-focus-trigger {
		margin-top: 2px;
		padding: 2px 8px;
		font-size: 11px;
		font-weight: 700;
		border-radius: 6px;
		border: 1px solid #cbd5e1;
		background: #ffffff;
		color: #0f172a;
		cursor: pointer;
		width: fit-content;
	}
	.dnth-focus-trigger:hover {
		background: #f8fafc;
		border-color: #0284c7;
		color: #0284c7;
	}
	.dnth-date-stack {
		display: flex;
		flex-direction: column;
		gap: 3px;
		font-size: 12px;
		line-height: 1.35;
	}
	.dnth-col-opt-btn {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 5px 11px;
		border-radius: 8px;
		border: 1px solid #cbd5e1;
		background: #ffffff;
		color: #0f172a;
		font-size: 12px;
		font-weight: 700;
		cursor: pointer;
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

	/* Focus Audit Modal */
	.dnth-focus-modal-backdrop {
		position: fixed;
		inset: 0;
		background: rgba(15, 23, 42, 0.55);
		backdrop-filter: blur(2px);
		z-index: 99999;
		display: none;
		align-items: center;
		justify-content: center;
		padding: 18px;
	}
	.dnth-focus-modal-backdrop.is-open {
		display: flex;
	}
	.dnth-focus-modal {
		width: 100%;
		max-width: 720px;
		max-height: 88vh;
		display: flex;
		flex-direction: column;
		background: #ffffff;
		border-radius: 16px;
		border: 1px solid #e2e8f0;
		box-shadow: 0 24px 50px -12px rgba(15, 23, 42, 0.35);
		overflow: hidden;
	}
	.dnth-focus-modal-head {
		display: flex;
		align-items: flex-start;
		justify-content: space-between;
		gap: 12px;
		padding: 18px 22px;
		border-bottom: 1px solid #e2e8f0;
		background: #f8fafc;
	}
	.dnth-focus-modal-title {
		margin: 6px 0 0;
		font-size: 16px;
		font-weight: 800;
		color: #0f172a;
		line-height: 1.35;
	}
	.dnth-focus-modal-close {
		border: 1px solid #cbd5e1;
		background: #ffffff;
		color: #0f172a;
		border-radius: 8px;
		padding: 4px 10px;
		font-weight: 700;
		cursor: pointer;
	}
	.dnth-focus-modal-body {
		padding: 20px 22px;
		overflow-y: auto;
		display: flex;
		flex-direction: column;
		gap: 16px;
	}
	.dnth-focus-kpis {
		display: grid;
		grid-template-columns: repeat(6, minmax(0, 1fr));
		gap: 8px;
	}
	.dnth-focus-kpi {
		padding: 9px 10px;
		border-radius: 10px;
		background: #f8fafc;
		border: 1px solid #e2e8f0;
	}
	.dnth-focus-kpi-lbl {
		display: block;
		font-size: 10px;
		text-transform: uppercase;
		letter-spacing: 0.04em;
		color: #64748b;
		font-weight: 700;
	}
	.dnth-focus-kpi-val {
		display: block;
		margin-top: 3px;
		font-size: 14px;
		font-weight: 800;
		color: #0f172a;
		font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
	}
	.dnth-focus-lists {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 14px;
	}
	.dnth-focus-panel {
		padding: 14px 16px;
		border-radius: 12px;
		border: 1px solid #e2e8f0;
	}
	.dnth-focus-panel.is-strong {
		background: #f0fdf4;
		border-color: #bbf7d0;
	}
	.dnth-focus-panel.is-weak {
		background: #fef2f2;
		border-color: #fecaca;
	}
	.dnth-focus-panel.is-action {
		background: #f0f9ff;
		border-color: #bae6fd;
	}
	.dnth-focus-panel h4 {
		margin: 0 0 8px;
		font-size: 12px;
		font-weight: 800;
		text-transform: uppercase;
		letter-spacing: 0.03em;
	}
	.dnth-focus-panel.is-strong h4 { color: #15803d; }
	.dnth-focus-panel.is-weak h4 { color: #b91c1c; }
	.dnth-focus-panel.is-action h4 { color: #0369a1; }
	.dnth-focus-panel ul {
		margin: 0;
		padding-left: 18px;
		font-size: 12.5px;
		line-height: 1.55;
		color: #0f172a;
	}
	.dnth-focus-panel li + li {
		margin-top: 4px;
	}
	.dnth-focus-modal-foot {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		justify-content: space-between;
		gap: 10px;
		padding: 14px 22px;
		border-top: 1px solid #e2e8f0;
		background: #f8fafc;
	}
	.dnth-focus-foot-actions {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		gap: 8px;
	}
	@media (max-width: 720px) {
		.dnth-focus-kpis { grid-template-columns: repeat(3, minmax(0, 1fr)); }
		.dnth-focus-lists { grid-template-columns: 1fr; }
	}
	@media (max-width: 480px) {
		.dnth-focus-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
	}
</style>

<div class="dnth-lb-toolbar">
	<div class="dnth-lb-quick-filters">
		<a
			href="<?php echo esc_url( add_query_arg( array( 'period' => 'leaderboard', 'range' => $lb_range, 'orderby' => $orderby, 'order' => $order, 'stale_6m' => 0, 'under_800' => 0, 'cat' => $cat_filter, 's' => $search_query, 'trending' => $show_trending_tab, 'paged' => 1 ), $base_url ) ); ?>"
			class="dnth-lb-filter-chip <?php echo ( 0 === $stale_filter && 0 === $under_800_words ) ? 'is-active' : ''; ?>"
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
			href="<?php echo esc_url( add_query_arg( array( 'period' => 'leaderboard', 'range' => $lb_range, 'orderby' => $orderby, 'order' => $order, 'stale_6m' => 1, 'under_800' => $under_800_words, 'cat' => $cat_filter, 's' => $search_query, 'trending' => $show_trending_tab, 'paged' => 1 ), $base_url ) ); ?>"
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
			href="<?php echo esc_url( add_query_arg( array( 'period' => 'leaderboard', 'range' => $lb_range, 'orderby' => $orderby, 'order' => $order, 'stale_6m' => $stale_filter, 'under_800' => ( 1 === $under_800_words ? 0 : 1 ), 'cat' => $cat_filter, 's' => $search_query, 'trending' => $show_trending_tab, 'paged' => 1 ), $base_url ) ); ?>"
			class="dnth-lb-filter-chip is-stale <?php echo 1 === $under_800_words ? 'is-active' : ''; ?>"
		>
			<?php
			printf(
				/* translators: %s: Count of posts with under 800 words. */
				esc_html__( 'Under 800 Words (%s)', 'devnahian' ),
				esc_html( number_format_i18n( $under_800_count ) )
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
			<input type="hidden" name="under_800" value="<?php echo esc_attr( (string) $under_800_words ); ?>" />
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
				<a href="<?php echo esc_url( add_query_arg( array( 'period' => 'leaderboard', 'range' => $lb_range, 'orderby' => $orderby, 'order' => $order, 'stale_6m' => $stale_filter, 'under_800' => $under_800_words, 'cat' => $cat_filter, 's' => '', 'trending' => $show_trending_tab, 'paged' => 1 ), $base_url ) ); ?>" class="dnth-lb-clear-btn">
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
					'period'    => 'leaderboard',
					'range'     => $r_key,
					'cat'       => $cat_filter,
					'stale_6m'  => $stale_filter,
					'under_800' => $under_800_words,
					's'         => $search_query,
					'trending'  => $show_trending_tab,
					'paged'     => 1,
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
				<th data-col="views" style="width:150px;"><?php echo devnahian_render_leaderboard_sort_header( 'views', 'all' === $lb_range ? __( 'Views', 'devnahian' ) : __( 'Period Views', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
				<th data-col="words" style="width:115px;"><?php echo devnahian_render_leaderboard_sort_header( 'words', __( 'Words', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
				<th data-col="quality" style="width:155px;"><?php echo devnahian_render_leaderboard_sort_header( 'quality', __( 'Quality (/10)', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
				<th data-col="focus" style="width:240px;"><?php echo devnahian_render_leaderboard_sort_header( 'focus', __( 'Focus / Action', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
				<th data-col="published" style="width:155px;"><?php echo devnahian_render_leaderboard_sort_header( 'published', __( 'Published', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
				<th data-col="updated" style="width:170px;"><?php echo devnahian_render_leaderboard_sort_header( 'updated', __( 'Last Updated', 'devnahian' ), $orderby, $order, $lb_filter_base ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $paged_leader as $idx => $lb_row ) : ?>
				<?php
				$row_pid         = (int) $lb_row['id'];
				$edit_url        = (string) get_edit_post_link( $row_pid );
				$view_url        = (string) get_permalink( $row_pid );
				$display_rank    = $offset + $idx + 1;
				$date_fmt        = get_option( 'date_format' ) . ' ' . get_option( 'time_format' );
				$pub_ts          = (int) ( $lb_row['published_ts'] ?? 0 );
				$pub_display     = $pub_ts > 0 ? wp_date( $date_fmt, $pub_ts ) : (string) get_the_date( $date_fmt, $row_pid );
				$updated_display = '' !== (string) ( $lb_row['last_updated_raw'] ?? '' )
					? mysql2date( $date_fmt, (string) $lb_row['last_updated_raw'] )
					: __( 'N/A', 'devnahian' );
				$is_stale_6m     = ! empty( $lb_row['is_stale_6m'] );
				$view_move       = (string) ( $lb_row['view_move'] ?? 'same' );
				$view_diff       = (int) ( $lb_row['view_diff'] ?? 0 );
				$shown_views     = (int) ( $lb_row['display_views'] ?? $lb_row['views'] ?? 0 );
				$words_count     = (int) ( $lb_row['word_count'] ?? 0 );
				$words_badge_cls = $words_count >= 800 ? 'is-above-800' : 'is-under-800';
				$q10_score       = (float) ( $lb_row['post_quality_10'] ?? 0 );
				$q10_hint        = (string) ( $lb_row['quality_hint'] ?? '' );
				$q10_cls         = $q10_score >= 7.5 ? 'is-strong' : ( $q10_score >= 5.0 ? 'is-improve' : 'is-poor' );
				$focus_tag       = (string) ( $lb_row['focus_tag'] ?? '' );
				$focus_tone      = (string) ( $lb_row['focus_tone'] ?? 'is-neutral' );
				$focus_note      = (string) ( $lb_row['focus_note'] ?? '' );
				$focus_payload   = wp_json_encode(
					array(
						'id'        => $row_pid,
						'title'     => (string) ( $lb_row['title'] ?? '' ),
						'tag'       => $focus_tag,
						'tone'      => $focus_tone,
						'note'      => $focus_note,
						'views'     => number_format_i18n( $shown_views ),
						'words'     => number_format_i18n( $words_count ),
						'quality'   => number_format_i18n( $q10_score, 1 ) . ' / 10',
						'age_days'  => (int) ( $lb_row['focus_age_days'] ?? 0 ) . 'd',
						'trend'     => (string) ( $lb_row['focus_trend_label'] ?? '0' ),
						'sessions'  => (string) ( $lb_row['focus_sess_label'] ?? '0' ),
						'published' => $pub_display,
						'updated'   => $updated_display,
						'strong'    => (array) ( $lb_row['focus_strong'] ?? array() ),
						'weak'      => (array) ( $lb_row['focus_weak'] ?? array() ),
						'actions'   => (array) ( $lb_row['focus_actions'] ?? array() ),
						'edit_url'  => $edit_url,
						'view_url'  => $view_url,
					)
				);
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
					<td data-col="words">
						<span class="dnth-words-pill <?php echo esc_attr( $words_badge_cls ); ?>"><?php echo esc_html( number_format_i18n( $words_count ) ); ?></span>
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
					<td data-col="focus">
						<div class="dnth-q10-wrap">
							<span class="dnth-focus-badge <?php echo esc_attr( $focus_tone ); ?>">
								<?php echo esc_html( $focus_tag ); ?>
							</span>
							<?php if ( '' !== $focus_note ) : ?>
								<span class="dnth-q10-hint"><?php echo esc_html( $focus_note ); ?></span>
							<?php endif; ?>
							<button
								type="button"
								class="dnth-focus-trigger js-dnth-open-focus-modal"
								data-focus="<?php echo esc_attr( (string) $focus_payload ); ?>"
							>
								<?php esc_html_e( 'Audit Points', 'devnahian' ); ?>
							</button>
						</div>
					</td>
					<td data-col="published">
						<div class="dnth-date-stack">
							<span><?php echo esc_html( $pub_display ); ?></span>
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

<div id="dnth-focus-modal" class="dnth-focus-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="dnth-focus-modal-title">
	<div class="dnth-focus-modal">
		<div class="dnth-focus-modal-head">
			<div>
				<span id="dnth-focus-modal-tag" class="dnth-focus-badge is-neutral"></span>
				<h3 id="dnth-focus-modal-title" class="dnth-focus-modal-title"></h3>
				<div id="dnth-focus-modal-dates" class="dnth-q10-hint" style="margin-top:4px;"></div>
			</div>
			<button type="button" id="dnth-focus-modal-close" class="dnth-focus-modal-close">&times;</button>
		</div>
		<div class="dnth-focus-modal-body">
			<div class="dnth-focus-kpis">
				<div class="dnth-focus-kpi"><span class="dnth-focus-kpi-lbl"><?php esc_html_e( 'Words', 'devnahian' ); ?></span><span id="dnth-kpi-words" class="dnth-focus-kpi-val"></span></div>
				<div class="dnth-focus-kpi"><span class="dnth-focus-kpi-lbl"><?php esc_html_e( 'Views', 'devnahian' ); ?></span><span id="dnth-kpi-views" class="dnth-focus-kpi-val"></span></div>
				<div class="dnth-focus-kpi"><span class="dnth-focus-kpi-lbl"><?php esc_html_e( 'Trend', 'devnahian' ); ?></span><span id="dnth-kpi-trend" class="dnth-focus-kpi-val"></span></div>
				<div class="dnth-focus-kpi"><span class="dnth-focus-kpi-lbl"><?php esc_html_e( 'Quality', 'devnahian' ); ?></span><span id="dnth-kpi-quality" class="dnth-focus-kpi-val"></span></div>
				<div class="dnth-focus-kpi"><span class="dnth-focus-kpi-lbl"><?php esc_html_e( 'Age', 'devnahian' ); ?></span><span id="dnth-kpi-age" class="dnth-focus-kpi-val"></span></div>
				<div class="dnth-focus-kpi"><span class="dnth-focus-kpi-lbl"><?php esc_html_e( 'Sessions', 'devnahian' ); ?></span><span id="dnth-kpi-sessions" class="dnth-focus-kpi-val"></span></div>
			</div>
			<p id="dnth-focus-modal-note" class="dnth-q10-hint" style="margin:0;font-size:12.5px;"></p>
			<div class="dnth-focus-lists">
				<div class="dnth-focus-panel is-strong">
					<h4><?php esc_html_e( 'Strong Points', 'devnahian' ); ?></h4>
					<ul id="dnth-focus-strong-list"></ul>
				</div>
				<div class="dnth-focus-panel is-weak">
					<h4><?php esc_html_e( 'Weak Points / Gaps', 'devnahian' ); ?></h4>
					<ul id="dnth-focus-weak-list"></ul>
				</div>
			</div>
			<div class="dnth-focus-panel is-action">
				<h4><?php esc_html_e( 'Recommended Action Plan', 'devnahian' ); ?></h4>
				<ul id="dnth-focus-action-list"></ul>
			</div>
		</div>
		<div class="dnth-focus-modal-foot">
			<div class="dnth-focus-foot-actions">
				<button type="button" id="dnth-copy-audit-btn" class="button"><?php esc_html_e( 'Copy Audit Report', 'devnahian' ); ?></button>
				<span id="dnth-copy-audit-status" class="dnth-q10-hint" aria-live="polite"></span>
			</div>
			<div class="dnth-focus-foot-actions">
				<a id="dnth-focus-view-link" href="#" target="_blank" rel="noopener noreferrer" class="button"><?php esc_html_e( 'View Post', 'devnahian' ); ?></a>
				<a id="dnth-focus-edit-link" href="#" class="button button-primary"><?php esc_html_e( 'Edit Post', 'devnahian' ); ?></a>
			</div>
		</div>
	</div>
</div>

<script>
	(function() {
		var storageKey = 'dnth_lb_hidden_cols_v2';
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
				table.querySelectorAll('[data-col]').forEach(function(cell) {
					var colName = cell.getAttribute('data-col');
					cell.classList.toggle('dnth-col-hidden', hiddenSet.has(colName));
				});
			}
			checkboxes.forEach(function(cb) {
				cb.checked = !hiddenSet.has(cb.getAttribute('data-col'));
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

		// Focus Audit Modal
		var modal       = document.getElementById('dnth-focus-modal');
		var closeModal  = document.getElementById('dnth-focus-modal-close');
		var titleEl     = document.getElementById('dnth-focus-modal-title');
		var tagEl       = document.getElementById('dnth-focus-modal-tag');
		var datesEl     = document.getElementById('dnth-focus-modal-dates');
		var noteEl      = document.getElementById('dnth-focus-modal-note');
		var strongEl    = document.getElementById('dnth-focus-strong-list');
		var weakEl      = document.getElementById('dnth-focus-weak-list');
		var actionEl    = document.getElementById('dnth-focus-action-list');
		var kpiWords    = document.getElementById('dnth-kpi-words');
		var kpiViews    = document.getElementById('dnth-kpi-views');
		var kpiTrend    = document.getElementById('dnth-kpi-trend');
		var kpiQual     = document.getElementById('dnth-kpi-quality');
		var kpiAge      = document.getElementById('dnth-kpi-age');
		var kpiSess     = document.getElementById('dnth-kpi-sessions');
		var editLink    = document.getElementById('dnth-focus-edit-link');
		var viewLink    = document.getElementById('dnth-focus-view-link');
		var copyBtn     = document.getElementById('dnth-copy-audit-btn');
		var copyStatus  = document.getElementById('dnth-copy-audit-status');
		var activeAudit = null;

		function renderList(ul, items) {
			ul.innerHTML = '';
			(Array.isArray(items) ? items : []).forEach(function(txt) {
				var li = document.createElement('li');
				li.textContent = txt;
				ul.appendChild(li);
			});
		}

		document.querySelectorAll('.js-dnth-open-focus-modal').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var raw = btn.getAttribute('data-focus') || '{}';
				var data = {};
				try {
					data = JSON.parse(raw);
				} catch (e) {}

				activeAudit = data;
				if (copyStatus) copyStatus.textContent = '';

				if (titleEl) titleEl.textContent = data.title || '';
				if (tagEl) {
					tagEl.textContent = data.tag || '';
					tagEl.className = 'dnth-focus-badge ' + (data.tone || 'is-neutral');
				}
				if (datesEl) {
					datesEl.textContent = 'Published: ' + (data.published || '—') + '  ·  Updated: ' + (data.updated || '—');
				}
				if (noteEl) noteEl.textContent = data.note || '';
				if (kpiWords) kpiWords.textContent = data.words || '0';
				if (kpiViews) kpiViews.textContent = data.views || '0';
				if (kpiTrend) kpiTrend.textContent = data.trend || '0';
				if (kpiQual) kpiQual.textContent = data.quality || '0 / 10';
				if (kpiAge) kpiAge.textContent = data.age_days || '0d';
				if (kpiSess) kpiSess.textContent = data.sessions || '0';

				renderList(strongEl, data.strong);
				renderList(weakEl, data.weak);
				renderList(actionEl, data.actions);

				if (editLink) {
					editLink.href = data.edit_url || '#';
					editLink.style.display = data.edit_url ? '' : 'none';
				}
				if (viewLink) {
					viewLink.href = data.view_url || '#';
					viewLink.style.display = data.view_url ? '' : 'none';
				}

				if (modal) {
					modal.classList.add('is-open');
				}
			});
		});

		if (copyBtn) {
			copyBtn.addEventListener('click', function() {
				if (!activeAudit) return;
				var lines = [
					'Post Audit: ' + (activeAudit.title || ''),
					'Status: ' + (activeAudit.tag || '') + ' (' + (activeAudit.quality || '') + ')',
					'Metrics: Words ' + (activeAudit.words || '0') + ' | Views ' + (activeAudit.views || '0') + ' | Trend ' + (activeAudit.trend || '0') + ' | Age ' + (activeAudit.age_days || '0d') + ' | Sessions ' + (activeAudit.sessions || '0'),
					'Published: ' + (activeAudit.published || '—') + ' | Updated: ' + (activeAudit.updated || '—'),
					'',
					'Strong Points:',
					...(activeAudit.strong || []).map(function(x) { return '- ' + x; }),
					'',
					'Weak Points / Gaps:',
					...(activeAudit.weak || []).map(function(x) { return '- ' + x; }),
					'',
					'Recommended Action Plan:',
					...(activeAudit.actions || []).map(function(x) { return '- ' + x; })
				];
				var text = lines.join('\n');

				var done = function() {
					if (copyStatus) copyStatus.textContent = 'Copied!';
				};

				if (navigator.clipboard && window.isSecureContext) {
					navigator.clipboard.writeText(text).then(done).catch(function() {
						if (copyStatus) copyStatus.textContent = 'Copy failed.';
					});
				} else {
					var ta = document.createElement('textarea');
					ta.value = text;
					ta.style.position = 'fixed';
					ta.style.left = '-9999px';
					document.body.appendChild(ta);
					ta.select();
					try {
						document.execCommand('copy');
						done();
					} catch (e) {
						if (copyStatus) copyStatus.textContent = 'Copy failed.';
					}
					document.body.removeChild(ta);
				}
			});
		}

		if (closeModal && modal) {
			closeModal.addEventListener('click', function() {
				modal.classList.remove('is-open');
			});
			modal.addEventListener('click', function(e) {
				if (e.target === modal) {
					modal.classList.remove('is-open');
				}
			});
			document.addEventListener('keydown', function(e) {
				if ('Escape' === e.key && modal.classList.contains('is-open')) {
					modal.classList.remove('is-open');
				}
			});
		}
	})();
</script>