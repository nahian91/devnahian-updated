<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_get_category_cover_palette' ) ) {
	/**
	 * Resolve a deterministic visual color palette for a post's primary category.
	 *
	 * @param WP_Term|null $category Primary category term object.
	 * @return array{key:string,label:string,bg:string,accent:string,pill_bg:string,pill_border:string,pill_text:string}
	 */
	function devnahian_get_category_cover_palette( $category ) {
		$palettes = array(
			'wordpress'  => array(
				'key'         => 'wordpress',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(56, 189, 248, 0.30), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(14, 165, 233, 0.24), transparent 65%), linear-gradient(145deg, #071324 0%, #0c2d48 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%)',
				'pill_bg'     => 'rgba(56, 189, 248, 0.18)',
				'pill_border' => 'rgba(56, 189, 248, 0.45)',
				'pill_text'   => '#7dd3fc',
			),
			'css'        => array(
				'key'         => 'css',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(236, 72, 153, 0.28), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(168, 85, 247, 0.24), transparent 65%), linear-gradient(145deg, #1a0b2e 0%, #3b0764 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #f472b6 0%, #c084fc 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(244, 114, 182, 0.18)',
				'pill_border' => 'rgba(244, 114, 182, 0.45)',
				'pill_text'   => '#f9a8d4',
			),
			'javascript' => array(
				'key'         => 'javascript',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(250, 204, 21, 0.26), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(245, 158, 11, 0.22), transparent 65%), linear-gradient(145deg, #1c1917 0%, #422006 58%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #facc15 0%, #fb923c 55%, #fde047 100%)',
				'pill_bg'     => 'rgba(250, 204, 21, 0.18)',
				'pill_border' => 'rgba(250, 204, 21, 0.45)',
				'pill_text'   => '#fde047',
			),
			'php'        => array(
				'key'         => 'php',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(129, 140, 248, 0.30), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(99, 102, 241, 0.25), transparent 65%), linear-gradient(145deg, #111633 0%, #1e1b4b 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #818cf8 0%, #a78bfa 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(129, 140, 248, 0.18)',
				'pill_border' => 'rgba(129, 140, 248, 0.45)',
				'pill_text'   => '#a5b4fc',
			),
			'tutorial'   => array(
				'key'         => 'tutorial',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(52, 211, 153, 0.28), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(16, 185, 129, 0.22), transparent 65%), linear-gradient(145deg, #06221c 0%, #064e3b 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #34d399 0%, #2dd4bf 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(52, 211, 153, 0.18)',
				'pill_border' => 'rgba(52, 211, 153, 0.45)',
				'pill_text'   => '#6ee7b7',
			),
			'html'       => array(
				'key'         => 'html',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(251, 113, 133, 0.28), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(249, 115, 22, 0.22), transparent 65%), linear-gradient(145deg, #270e14 0%, #4c0519 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #fb7185 0%, #fb923c 55%, #facc15 100%)',
				'pill_bg'     => 'rgba(251, 113, 133, 0.18)',
				'pill_border' => 'rgba(251, 113, 133, 0.45)',
				'pill_text'   => '#fda4af',
			),
		);

		$fallback_list = array_values( $palettes );
		$label         = ( $category && ! empty( $category->name ) ) ? (string) $category->name : __( 'Article', 'devnahian' );
		$slug          = ( $category && ! empty( $category->slug ) ) ? strtolower( (string) $category->slug ) : '';

		if ( 'js' === $slug || false !== strpos( $slug, 'javascript' ) || false !== strpos( $slug, 'js' ) ) {
			$chosen = $palettes['javascript'];
		} elseif ( false !== strpos( $slug, 'css' ) || false !== strpos( $slug, 'tailwind' ) || false !== strpos( $slug, 'sass' ) ) {
			$chosen = $palettes['css'];
		} elseif ( false !== strpos( $slug, 'wordpress' ) || 'wp' === $slug || false !== strpos( $slug, 'plugin' ) || false !== strpos( $slug, 'gutenberg' ) ) {
			$chosen = $palettes['wordpress'];
		} elseif ( false !== strpos( $slug, 'php' ) || false !== strpos( $slug, 'laravel' ) || false !== strpos( $slug, 'mysql' ) ) {
			$chosen = $palettes['php'];
		} elseif ( false !== strpos( $slug, 'html' ) ) {
			$chosen = $palettes['html'];
		} elseif ( false !== strpos( $slug, 'tutorial' ) || false !== strpos( $slug, 'guide' ) || false !== strpos( $slug, 'video' ) ) {
			$chosen = $palettes['tutorial'];
		} else {
			$hash_source = '' !== $slug ? $slug : $label;
			$idx         = abs( (int) crc32( $hash_source ) ) % count( $fallback_list );
			$chosen      = $fallback_list[ $idx ];
		}

		$chosen['label'] = $label;
		return $chosen;
	}
}

if ( ! function_exists( 'devnahian_enqueue_index_cover_styles' ) ) {
	/**
	 * Enqueue 3-column full-width blog grid, modern glass search with live suggestions, and cover styles.
	 */
	function devnahian_enqueue_index_cover_styles() {
		if ( is_admin() ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-index-covers';
		if ( 'devnahian-index-covers' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			/* Ensure Hero Allows Search Suggestion Dropdown Overflow */
			.dnth-page-hero {
				overflow: visible !important;
			}
			.dnth-page-hero-inner {
				position: relative;
				z-index: 25;
			}

			/* Gorgeous Modern Live Search Box & Auto-Suggest */
			.dnth-blog-search-wrap {
				position: relative;
				margin-top: 26px;
				max-width: 680px;
				z-index: 40;
			}
			.dnth-blog-search-glow {
				position: relative;
				border-radius: 18px;
				padding: 1.5px;
				background: linear-gradient(135deg, rgba(56, 189, 248, 0.55) 0%, rgba(129, 140, 248, 0.35) 50%, rgba(52, 211, 153, 0.45) 100%);
				box-shadow: 0 18px 40px -12px rgba(2, 6, 23, 0.55), 0 0 24px rgba(56, 189, 248, 0.14);
				transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
			}
			.dnth-blog-search-glow:focus-within {
				transform: translateY(-1px);
				background: linear-gradient(135deg, #38bdf8 0%, #818cf8 50%, #34d399 100%);
				box-shadow: 0 22px 46px -10px rgba(2, 6, 23, 0.65), 0 0 0 4px rgba(56, 189, 248, 0.22);
			}
			.dnth-blog-search-form {
				display: flex;
				align-items: center;
				gap: 10px;
				background: rgba(9, 15, 29, 0.94);
				backdrop-filter: blur(14px);
				-webkit-backdrop-filter: blur(14px);
				border-radius: 16.5px;
				padding: 7px 8px 7px 16px;
			}
			.dnth-blog-search-icon {
				color: #38bdf8;
				flex-shrink: 0;
				display: inline-flex;
				align-items: center;
				justify-content: center;
			}
			.dnth-blog-search-input {
				flex: 1;
				min-width: 0;
				height: 42px;
				border: 0;
				background: transparent;
				color: #f8fafc;
				font-size: 15px;
				font-weight: 500;
				letter-spacing: -0.1px;
				outline: none;
			}
			.dnth-blog-search-input::placeholder {
				color: #94a3b8;
				font-weight: 400;
			}
			.dnth-blog-search-input::-webkit-search-cancel-button {
				-webkit-appearance: none;
				appearance: none;
			}
			.dnth-blog-search-kbd {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				height: 24px;
				min-width: 24px;
				padding: 0 7px;
				border-radius: 6px;
				font-family: "JetBrains Mono", monospace;
				font-size: 11px;
				font-weight: 700;
				color: #94a3b8;
				background: rgba(30, 41, 59, 0.9);
				border: 1px solid rgba(148, 163, 184, 0.25);
				pointer-events: none;
				flex-shrink: 0;
			}
			@media (max-width: 640px) {
				.dnth-blog-search-kbd {
					display: none;
				}
			}
			.dnth-blog-search-clear {
				display: none;
				width: 28px;
				height: 28px;
				border: 0;
				border-radius: 999px;
				background: rgba(148, 163, 184, 0.18);
				color: #e2e8f0;
				font-size: 16px;
				line-height: 1;
				cursor: pointer;
				align-items: center;
				justify-content: center;
				flex-shrink: 0;
				transition: background 0.15s ease, color 0.15s ease;
			}
			.dnth-blog-search-clear:hover {
				background: rgba(248, 113, 113, 0.25);
				color: #fca5a5;
			}
			.dnth-blog-search-submit {
				display: inline-flex;
				align-items: center;
				gap: 7px;
				height: 42px;
				padding: 0 20px;
				border: 0;
				border-radius: 12px;
				background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
				color: #ffffff;
				font-size: 14px;
				font-weight: 700;
				cursor: pointer;
				white-space: nowrap;
				box-shadow: 0 6px 16px rgba(14, 165, 233, 0.32);
				transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
			}
			.dnth-blog-search-submit:hover {
				filter: brightness(1.08);
				box-shadow: 0 8px 20px rgba(14, 165, 233, 0.45);
			}

			/* Live Auto-Suggest Dropdown */
			.dnth-search-suggestions {
				display: none;
				position: absolute;
				top: calc(100% + 10px);
				left: 0;
				right: 0;
				background: #ffffff;
				border: 1px solid #cbd5e1;
				border-radius: 18px;
				box-shadow: 0 24px 50px -12px rgba(15, 23, 42, 0.28);
				overflow: hidden;
				z-index: 99;
				text-align: left;
			}
			.dnth-search-suggestions.is-open {
				display: block;
				animation: dnthSuggestDrop 0.16s ease-out;
			}
			@keyframes dnthSuggestDrop {
				from { opacity: 0; transform: translateY(-6px); }
				to { opacity: 1; transform: translateY(0); }
			}
			.dnth-suggest-head {
				display: flex;
				align-items: center;
				justify-content: space-between;
				padding: 10px 16px;
				background: #f8fafc;
				border-bottom: 1px solid #e2e8f0;
				font-size: 11.5px;
				font-weight: 700;
				color: #64748b;
				text-transform: uppercase;
				letter-spacing: 0.4px;
			}
			.dnth-suggest-list {
				list-style: none;
				margin: 0;
				padding: 6px;
				max-height: 340px;
				overflow-y: auto;
			}
			.dnth-suggest-item a {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				padding: 10px 12px;
				border-radius: 12px;
				text-decoration: none;
				transition: background 0.14s ease;
			}
			.dnth-suggest-item a:hover,
			.dnth-suggest-item.is-selected a {
				background: #f0f9ff;
			}
			.dnth-suggest-item-main {
				min-width: 0;
				flex: 1;
			}
			.dnth-suggest-item-title {
				display: block;
				font-size: 14px;
				font-weight: 700;
				color: #0f172a;
				line-height: 1.35;
				white-space: nowrap;
				overflow: hidden;
				text-overflow: ellipsis;
			}
			.dnth-suggest-item-title mark {
				background: #bae6fd;
				color: #0369a1;
				padding: 0 3px;
				border-radius: 4px;
			}
			.dnth-suggest-item-meta {
				display: block;
				font-size: 12px;
				color: #64748b;
				margin-top: 2px;
			}
			.dnth-suggest-badge {
				flex-shrink: 0;
				font-family: "JetBrains Mono", monospace;
				font-size: 10.5px;
				font-weight: 700;
				padding: 3px 9px;
				border-radius: 999px;
				background: #e0f2fe;
				color: #0369a1;
			}
			.dnth-suggest-foot {
				display: block;
				padding: 11px 16px;
				background: #f8fafc;
				border-top: 1px solid #e2e8f0;
				font-size: 13px;
				font-weight: 700;
				color: #0284c7;
				text-align: center;
				text-decoration: none;
			}
			.dnth-suggest-foot:hover {
				background: #e0f2fe;
			}
			.dnth-suggest-empty {
				padding: 18px 16px;
				text-align: center;
				font-size: 13.5px;
				color: #64748b;
			}

			/* Full-Width 3-Column Layout (Sidebar Removed) */
			.dnth-index-section .dnth-index-layout.is-fullwidth {
				display: block;
				grid-template-columns: 1fr;
			}
			.dnth-index-section .dnth-index-grid.is-three-col {
				display: grid;
				grid-template-columns: repeat(3, minmax(0, 1fr));
				gap: 26px;
			}
			@media (max-width: 1024px) {
				.dnth-index-section .dnth-index-grid.is-three-col {
					grid-template-columns: repeat(2, minmax(0, 1fr));
				}
			}
			@media (max-width: 680px) {
				.dnth-index-section .dnth-index-grid.is-three-col {
					grid-template-columns: 1fr;
				}
			}
			.dnth-index-section .dnth-index-grid.is-three-col .dnth-pagination {
				grid-column: 1 / -1;
			}
			.dnth-index-card.is-filtered-out {
				display: none;
			}
			.dnth-blog-live-empty {
				display: none;
				grid-column: 1 / -1;
				text-align: center;
				padding: 40px 20px;
				background: #ffffff;
				border: 1px dashed #cbd5e1;
				border-radius: 16px;
				color: #475569;
				font-size: 15px;
			}

			/* Cover Styles */
			.dnth-index-section .dnth-index-cover {
				aspect-ratio: 16 / 10;
				min-height: 220px;
			}
			.dnth-index-section .dnth-index-cover-frame {
				height: 100%;
				min-height: 220px;
				padding: 20px 22px;
				gap: 12px;
				justify-content: space-between;
				background: var(--dnth-cover-bg, linear-gradient(145deg, #090e1a 0%, #111827 55%, #1e293b 100%));
				border-bottom: 0;
			}
			.dnth-index-section .dnth-index-cover-frame::after {
				height: 3.5px;
				background: var(--dnth-cover-accent, linear-gradient(90deg, #38bdf8 0%, #818cf8 55%, #34d399 100%));
			}
			.dnth-index-section .dnth-index-cover-pill {
				background: var(--dnth-cover-pill-bg, rgba(56, 189, 248, 0.16));
				border-color: var(--dnth-cover-pill-border, rgba(56, 189, 248, 0.35));
				color: var(--dnth-cover-pill-text, #7dd3fc);
			}
			.dnth-index-section .dnth-index-cover-headline {
				display: block;
				font-size: 19px;
				line-height: 1.3;
				letter-spacing: -0.4px;
				display: -webkit-box;
				-webkit-line-clamp: 3;
				-webkit-box-orient: vertical;
				overflow: hidden;
			}
			.dnth-index-section .dnth-index-cover-foot {
				font-size: 11px;
				padding-top: 10px;
				border-top-color: rgba(255, 255, 255, 0.16);
			}
		';

		wp_add_inline_style( $handle, $css );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_index_cover_styles', 30 );

get_header();

$devnahian_blog_title = ( is_home() && ! is_front_page() ) ? single_post_title( '', false ) : __( 'Blogs', 'devnahian' );
$blog_page_id         = (int) get_option( 'page_for_posts' );
$blog_base_url        = $blog_page_id > 0 ? get_permalink( $blog_page_id ) : home_url( '/' );
$paged                = max( 1, (int) get_query_var( 'paged' ) );
$schema_blog_items    = array();

// Lightweight cached index of published posts for instant auto-suggest across the entire blog.
$suggest_index = get_transient( 'dnth_blog_suggest_index_v1' );
if ( false === $suggest_index ) {
	$suggest_index = array();
	$all_pub_posts = get_posts(
		array(
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'posts_per_page'         => 150,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
		)
	);

	if ( ! empty( $all_pub_posts ) ) {
		foreach ( $all_pub_posts as $sp_item ) {
			$sp_cats = get_the_category( $sp_item->ID );
			$sp_cat  = ( ! empty( $sp_cats ) && ! is_wp_error( $sp_cats ) ) ? $sp_cats[0]->name : __( 'Article', 'devnahian' );
			$suggest_index[] = array(
				'title' => html_entity_decode( wp_strip_all_tags( get_the_title( $sp_item->ID ) ), ENT_QUOTES, 'UTF-8' ),
				'url'   => get_permalink( $sp_item->ID ),
				'cat'   => $sp_cat,
				'date'  => get_the_date( 'M j, Y', $sp_item->ID ),
			);
		}
	}
	set_transient( 'dnth_blog_suggest_index_v1', $suggest_index, 6 * HOUR_IN_SECONDS );
}
?>

<main id="primary" class="site-main">

	<section class="dnth-page-hero" aria-labelledby="dnth-blog-archive-title">
		<div class="dnth-container dnth-page-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current" aria-current="page"><?php echo esc_html( $devnahian_blog_title ); ?></span>
			</nav>
			<h1 id="dnth-blog-archive-title"><?php echo esc_html( $devnahian_blog_title ); ?></h1>
			<p><?php esc_html_e( 'Practical WordPress guides, plugin development tips, and full-stack web tutorials.', 'devnahian' ); ?></p>

			<!-- Gorgeous Live Search & Instant Suggestion Box -->
			<div class="dnth-blog-search-wrap" id="dnth-blog-search-wrap">
				<div class="dnth-blog-search-glow">
					<form role="search" method="get" class="dnth-blog-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" autocomplete="off">
						<span class="dnth-blog-search-icon" aria-hidden="true">
							<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
						</span>
						<label for="dnth-blog-filter-input" class="screen-reader-text"><?php esc_html_e( 'Search blog articles', 'devnahian' ); ?></label>
						<input
							type="search"
							id="dnth-blog-filter-input"
							class="dnth-blog-search-input"
							name="s"
							value="<?php echo esc_attr( get_search_query() ); ?>"
							placeholder="<?php esc_attr_e( 'Search articles, tutorials, WordPress hooks, CSS...', 'devnahian' ); ?>"
							aria-autocomplete="list"
							aria-controls="dnth-search-suggestions"
							aria-expanded="false"
						>
						<input type="hidden" name="post_type" value="post">
						<span class="dnth-blog-search-kbd" id="dnth-blog-search-kbd" title="<?php esc_attr_e( 'Press / to search', 'devnahian' ); ?>">/</span>
						<button type="button" id="dnth-blog-search-clear" class="dnth-blog-search-clear" aria-label="<?php esc_attr_e( 'Clear search', 'devnahian' ); ?>">&times;</button>
						<button type="submit" class="dnth-blog-search-submit">
							<span><?php esc_html_e( 'Search', 'devnahian' ); ?></span>
							<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
						</button>
					</form>
				</div>

				<!-- Instant Suggestion Dropdown -->
				<div class="dnth-search-suggestions" id="dnth-search-suggestions" role="region" aria-label="<?php esc_attr_e( 'Instant search suggestions', 'devnahian' ); ?>"></div>
			</div>
		</div>
	</section>

	<!-- blog-grid (Full-Width 3 Columns) -->
	<section class="dnth-index-section" aria-label="<?php esc_attr_e( 'Blog Articles', 'devnahian' ); ?>">
		<div class="dnth-container">
			<div class="dnth-index-layout is-fullwidth">
				<div class="dnth-index-grid is-three-col" id="dnth-blog-posts-grid">
					<?php
					if ( have_posts() ) :
						$per_page_count = (int) get_query_var( 'posts_per_page' );
						$position_idx   = ( $paged - 1 ) * ( $per_page_count > 0 ? $per_page_count : 10 );

						/* Start the Loop */
						while ( have_posts() ) :
							the_post();
							$position_idx++;
							$post_id      = get_the_ID();
							$post_title   = get_the_title( $post_id );
							$post_link    = get_permalink( $post_id );
							$has_thumb    = has_post_thumbnail( $post_id );
							$author_id    = get_the_author_meta( 'ID' );
							$author_name  = get_the_author();
							$author_link  = get_author_posts_url( $author_id );
							$word_count   = str_word_count( wp_strip_all_tags( get_the_content() ) );
							$read_mins    = max( 1, (int) ceil( $word_count / 200 ) );
							$excerpt_text = function_exists( 'devnahian_get_clean_excerpt' )
								? devnahian_get_clean_excerpt( $post_id, 24 )
								: wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 24, '...' );

							$post_cats   = get_the_category( $post_id );
							$primary_cat = ( ! empty( $post_cats ) && ! is_wp_error( $post_cats ) ) ? $post_cats[0] : null;
							$palette     = devnahian_get_category_cover_palette( $primary_cat );

							$cat_names_list = array();
							if ( ! empty( $post_cats ) && ! is_wp_error( $post_cats ) ) {
								foreach ( $post_cats as $c_obj ) {
									$cat_names_list[] = $c_obj->name;
								}
							}
							$search_haystack = strtolower( $post_title . ' ' . $excerpt_text . ' ' . implode( ' ', $cat_names_list ) );

							$blog_item_node = array(
								'@type'         => 'BlogPosting',
								'headline'      => wp_strip_all_tags( $post_title ),
								'description'   => wp_strip_all_tags( $excerpt_text ),
								'url'           => $post_link,
								'datePublished' => get_the_date( 'c', $post_id ),
								'dateModified'  => get_the_modified_date( 'c', $post_id ),
								'author'        => array(
									'@type' => 'Person',
									'name'  => wp_strip_all_tags( $author_name ),
									'url'   => $author_link,
								),
							);

							if ( $has_thumb ) {
								$thumb_full = get_the_post_thumbnail_url( $post_id, 'large' );
								if ( $thumb_full ) {
									$blog_item_node['image'] = $thumb_full;
								}
							}

							$schema_blog_items[] = array(
								'@type'    => 'ListItem',
								'position' => $position_idx,
								'item'     => $blog_item_node,
							);

							$cover_style = sprintf(
								'--dnth-cover-bg:%1$s;--dnth-cover-accent:%2$s;--dnth-cover-pill-bg:%3$s;--dnth-cover-pill-border:%4$s;--dnth-cover-pill-text:%5$s;',
								$palette['bg'],
								$palette['accent'],
								$palette['pill_bg'],
								$palette['pill_border'],
								$palette['pill_text']
							);
							?>
							<article
								id="post-<?php echo (int) $post_id; ?>"
								<?php post_class( 'dnth-index-card' ); ?>
								data-search="<?php echo esc_attr( $search_haystack ); ?>"
							>
								<div class="dnth-index-cover">
									<?php if ( $has_thumb ) : ?>
										<a href="<?php echo esc_url( $post_link ); ?>" aria-label="<?php echo esc_attr( $post_title ); ?>">
											<?php
											echo wp_kses_post(
												get_the_post_thumbnail(
													$post_id,
													'medium_large',
													array(
														'loading'  => 'lazy',
														'decoding' => 'async',
														'alt'      => $post_title,
													)
												)
											);
											?>
										</a>
									<?php else : ?>
										<a
											href="<?php echo esc_url( $post_link ); ?>"
											class="dnth-index-cover-frame"
											style="<?php echo esc_attr( $cover_style ); ?>"
											aria-label="<?php echo esc_attr( $post_title ); ?>"
										>
											<div class="dnth-index-cover-top">
												<span class="dnth-index-cover-dots" aria-hidden="true">
													<span></span><span></span><span></span>
												</span>
												<span class="dnth-index-cover-pill"><?php echo esc_html( $palette['label'] ); ?></span>
											</div>
											<span class="dnth-index-cover-headline"><?php the_title(); ?></span>
											<div class="dnth-index-cover-foot">
												<span><?php echo esc_html( $author_name ); ?></span>
												<span>
													<?php
													/* translators: %d: reading time in minutes */
													printf( esc_html( _n( '%d min read', '%d mins read', $read_mins, 'devnahian' ) ), (int) $read_mins );
													?>
												</span>
											</div>
										</a>
									<?php endif; ?>
								</div>

								<div class="dnth-index-body">
									<?php if ( ! $has_thumb && has_category() ) : ?>
										<div class="dnth-index-cats">
											<?php the_category( ' ' ); ?>
										</div>
									<?php endif; ?>

									<h2 class="dnth-index-title">
										<a href="<?php echo esc_url( $post_link ); ?>"><?php the_title(); ?></a>
									</h2>

									<div class="dnth-index-excerpt">
										<?php echo esc_html( $excerpt_text ); ?>
									</div>

									<div class="dnth-index-meta">
										<?php echo wp_kses_post( get_avatar( $author_id, 52, '', $author_name, array( 'decoding' => 'async' ) ) ); ?>
										<a href="<?php echo esc_url( $author_link ); ?>" rel="author">
											<?php echo esc_html( $author_name ); ?>
										</a>
										<span aria-hidden="true">&bull;</span>
										<time datetime="<?php echo esc_attr( get_the_date( 'c', $post_id ) ); ?>"><?php echo esc_html( get_the_date( '', $post_id ) ); ?></time>
									</div>
								</div>
							</article>
							<?php
						endwhile;
						?>
						<div class="dnth-blog-live-empty" id="dnth-blog-live-empty" role="status">
							<?php esc_html_e( 'No matching articles on this page. Press Search to search across all articles.', 'devnahian' ); ?>
						</div>
						<?php
					else :

						get_template_part( 'template-parts/content', 'none' );

					endif;
					?>

					<div class="dnth-pagination">
						<?php
						the_posts_pagination(
							array(
								'prev_text' => esc_html__( 'Previous', 'devnahian' ),
								'next_text' => esc_html__( 'Next', 'devnahian' ),
							)
						);
						?>
					</div>
				</div>
			</div>
		</div>
	</section><!--/-->

	<script>
		(function() {
			var wrap = document.getElementById('dnth-blog-search-wrap');
			var input = document.getElementById('dnth-blog-filter-input');
			var clearBtn = document.getElementById('dnth-blog-search-clear');
			var kbdHint = document.getElementById('dnth-blog-search-kbd');
			var suggestBox = document.getElementById('dnth-search-suggestions');
			var grid = document.getElementById('dnth-blog-posts-grid');
			var emptyMsg = document.getElementById('dnth-blog-live-empty');

			if (!input || !grid) return;

			var suggestPool = <?php echo wp_json_encode( $suggest_index, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?> || [];
			var homeSearchUrl = <?php echo wp_json_encode( home_url( '/' ) ); ?>;
			var cards = Array.prototype.slice.call(grid.querySelectorAll('.dnth-index-card'));
			var selectedIdx = -1;

			function escapeHtml(str) {
				return String(str)
					.replace(/&/g, '&amp;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;')
					.replace(/"/g, '&quot;');
			}

			function highlightMatch(text, query) {
				var safeText = escapeHtml(text);
				if (!query) return safeText;
				var escapedQ = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
				var regex = new RegExp('(' + escapedQ + ')', 'ig');
				return safeText.replace(regex, '<mark>$1</mark>');
			}

			function closeSuggestions() {
				if (!suggestBox) return;
				suggestBox.classList.remove('is-open');
				input.setAttribute('aria-expanded', 'false');
				selectedIdx = -1;
			}

			function renderSuggestions(rawQuery) {
				if (!suggestBox) return;
				var q = rawQuery.toLowerCase().trim();
				if (!q) {
					closeSuggestions();
					return;
				}

				var matches = suggestPool.filter(function(item) {
					return (item.title && item.title.toLowerCase().indexOf(q) !== -1) ||
						   (item.cat && item.cat.toLowerCase().indexOf(q) !== -1);
				});

				var topMatches = matches.slice(0, 6);
				var fullSearchHref = homeSearchUrl + '?s=' + encodeURIComponent(rawQuery.trim()) + '&post_type=post';

				if (topMatches.length === 0) {
					suggestBox.innerHTML =
						'<div class="dnth-suggest-empty">' +
							'No instant match for <strong>&ldquo;' + escapeHtml(rawQuery.trim()) + '&rdquo;</strong>' +
						'</div>' +
						'<a href="' + escapeHtml(fullSearchHref) + '" class="dnth-suggest-foot">' +
							'Search full content for &ldquo;' + escapeHtml(rawQuery.trim()) + '&rdquo; &rarr;' +
						'</a>';
					suggestBox.classList.add('is-open');
					input.setAttribute('aria-expanded', 'true');
					selectedIdx = -1;
					return;
				}

				var html = '<div class="dnth-suggest-head"><span>Suggested Articles</span><span>' + matches.length + ' found</span></div>';
				html += '<ul class="dnth-suggest-list" role="listbox">';
				topMatches.forEach(function(item, idx) {
					html += '<li class="dnth-suggest-item" role="option" data-idx="' + idx + '">' +
						'<a href="' + escapeHtml(item.url) + '">' +
							'<span class="dnth-suggest-item-main">' +
								'<span class="dnth-suggest-item-title">' + highlightMatch(item.title, rawQuery.trim()) + '</span>' +
								'<span class="dnth-suggest-item-meta">' + escapeHtml(item.date) + '</span>' +
							'</span>' +
							'<span class="dnth-suggest-badge">' + escapeHtml(item.cat) + '</span>' +
						'</a>' +
					'</li>';
				});
				html += '</ul>';
				html += '<a href="' + escapeHtml(fullSearchHref) + '" class="dnth-suggest-foot">' +
					'View all results for &ldquo;' + escapeHtml(rawQuery.trim()) + '&rdquo; &rarr;' +
				'</a>';

				suggestBox.innerHTML = html;
				suggestBox.classList.add('is-open');
				input.setAttribute('aria-expanded', 'true');
				selectedIdx = -1;
			}

			function filterVisibleCards() {
				var raw = input.value;
				var q = raw.toLowerCase().trim();

				if (clearBtn) {
					clearBtn.style.display = q ? 'inline-flex' : 'none';
				}
				if (kbdHint) {
					kbdHint.style.display = q ? 'none' : 'inline-flex';
				}

				var shown = 0;
				cards.forEach(function(card) {
					var hay = card.getAttribute('data-search') || '';
					var match = !q || hay.indexOf(q) !== -1;
					card.classList.toggle('is-filtered-out', !match);
					if (match) shown++;
				});

				if (emptyMsg) {
					emptyMsg.style.display = (cards.length > 0 && shown === 0) ? 'block' : 'none';
				}

				renderSuggestions(raw);
			}

			input.addEventListener('input', filterVisibleCards);

			input.addEventListener('focus', function() {
				if (input.value.trim()) {
					renderSuggestions(input.value);
				}
			});

			input.addEventListener('keydown', function(e) {
				if (!suggestBox || !suggestBox.classList.contains('is-open')) return;
				var items = suggestBox.querySelectorAll('.dnth-suggest-item');
				if (!items.length) return;

				if (e.key === 'ArrowDown') {
					e.preventDefault();
					selectedIdx = (selectedIdx + 1) % items.length;
				} else if (e.key === 'ArrowUp') {
					e.preventDefault();
					selectedIdx = (selectedIdx - 1 + items.length) % items.length;
				} else if (e.key === 'Enter' && selectedIdx >= 0 && items[selectedIdx]) {
					var link = items[selectedIdx].querySelector('a');
					if (link) {
						e.preventDefault();
						window.location.href = link.href;
					}
					return;
				} else if (e.key === 'Escape') {
					closeSuggestions();
					return;
				} else {
					return;
				}

				items.forEach(function(li, i) {
					li.classList.toggle('is-selected', i === selectedIdx);
				});
			});

			if (clearBtn) {
				clearBtn.addEventListener('click', function() {
					input.value = '';
					filterVisibleCards();
					closeSuggestions();
					input.focus();
				});
			}

			document.addEventListener('click', function(e) {
				if (wrap && !wrap.contains(e.target)) {
					closeSuggestions();
				}
			});

			document.addEventListener('keydown', function(e) {
				if (e.key === '/' && document.activeElement !== input && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
					e.preventDefault();
					input.focus();
				}
			});
		})();
	</script>

	<?php
	$current_blog_canonical = $paged > 1 ? get_pagenum_link( $paged ) : $blog_base_url;
	$blog_archive_schema    = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => array( 'CollectionPage', 'Blog' ),
				'@id'         => $current_blog_canonical . '#webpage',
				'name'        => wp_strip_all_tags( $devnahian_blog_title ),
				'url'         => $current_blog_canonical,
				'description' => __( 'Practical WordPress guides, plugin development tips, and full-stack web tutorials by Abdullah Nahian.', 'devnahian' ),
				'inLanguage'  => get_bloginfo( 'language' ),
			),
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $current_blog_canonical . '#breadcrumb',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => __( 'Home', 'devnahian' ),
						'item'     => home_url( '/' ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => wp_strip_all_tags( $devnahian_blog_title ),
						'item'     => $blog_base_url,
					),
				),
			),
		),
	);

	if ( ! empty( $schema_blog_items ) ) {
		$blog_archive_schema['@graph'][] = array(
			'@type'           => 'ItemList',
			'@id'             => $current_blog_canonical . '#itemlist',
			'numberOfItems'   => count( $schema_blog_items ),
			'itemListElement' => $schema_blog_items,
		);
	}
	?>
	<script type="application/ld+json"><?php echo wp_json_encode( $blog_archive_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

</main><!-- #main -->

<?php
get_footer();