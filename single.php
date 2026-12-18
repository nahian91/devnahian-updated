<?php
/**
 * The template for displaying all single posts.
 *
 * Optimized for:
 * - Centered single-column editorial reading layout (no sidebar)
 * - SEO & JSON-LD BlogPosting + BreadcrumbList schema
 * - Unique / daily post views tracking & reading time
 * - Pro links, soft-bordered tables, blockquotes, code blocks & mobile-first UI/UX
 * - Related posts
 * - Emoji post ratings (percentage) & social share card with safe emoji/SVG fallbacks
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_enqueue_single_post_pro_styles_inline' ) ) {
	/**
	 * Enqueue centered single-column layout and pro styles for links, tables, and blocks inside single posts.
	 */
	function devnahian_enqueue_single_post_pro_styles_inline() {
		if ( is_admin() || ! is_singular( 'post' ) ) {
			return;
		}

		$handle = 'devnahian-single-pro';
		$ver    = defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.9';
		$deps   = array();

		if ( wp_style_is( 'devnahian-theme-style', 'enqueued' ) ) {
			$deps[] = 'devnahian-theme-style';
		} elseif ( wp_style_is( 'devnahian-style', 'enqueued' ) ) {
			$deps[] = 'devnahian-style';
		}

		wp_register_style( $handle, false, $deps, $ver );
		wp_enqueue_style( $handle );

		$css = '
			/* ==========================================================================
			   SINGLE POST PRO UI/UX (LIGHT + DARK, MOBILE-FIRST, SMOOTH POLISH)
			   ========================================================================== */
			.single-post {
				--dnth-sp-surface: var(--dnth-bg-surface, #ffffff);
				--dnth-sp-subtle: var(--dnth-bg-subtle, #f8fafc);
				--dnth-sp-border: var(--dnth-border, #e2e8f0);
				--dnth-sp-heading: var(--dnth-text-heading, #0f172a);
				--dnth-sp-body: var(--dnth-text-body, #1e293b);
				--dnth-sp-muted: var(--dnth-text-muted, #64748b);
				--dnth-sp-accent: #0284c7;
				--dnth-sp-accent-hover: #0369a1;
				--dnth-sp-accent-soft: rgba(2, 132, 199, 0.08);
				--dnth-sp-ring: rgba(14, 165, 233, 0.28);
				--dnth-sp-tbl-border: rgba(14, 165, 233, 0.30);
				--dnth-sp-tbl-glow: rgba(14, 165, 233, 0.16);
				--dnth-sp-tbl-cell-b: rgba(125, 211, 252, 0.32);
				--dnth-sp-tbl-cell-r: rgba(148, 163, 184, 0.20);
				--dnth-sp-tbl-stripe: rgba(240, 249, 255, 0.72);
				--dnth-sp-tbl-hover: rgba(14, 165, 233, 0.09);
			}

			[data-dnth-theme="dark"].single-post,
			.single-post [data-dnth-theme="dark"] {
				--dnth-sp-surface: #0f172a;
				--dnth-sp-subtle: #111827;
				--dnth-sp-border: rgba(148, 163, 184, 0.2);
				--dnth-sp-heading: #f8fafc;
				--dnth-sp-body: #cbd5e1;
				--dnth-sp-muted: #94a3b8;
				--dnth-sp-accent: #38bdf8;
				--dnth-sp-accent-hover: #7dd3fc;
				--dnth-sp-accent-soft: rgba(56, 189, 248, 0.14);
				--dnth-sp-ring: rgba(56, 189, 248, 0.35);
				--dnth-sp-tbl-border: rgba(56, 189, 248, 0.30);
				--dnth-sp-tbl-glow: rgba(2, 132, 199, 0.30);
				--dnth-sp-tbl-cell-b: rgba(56, 189, 248, 0.18);
				--dnth-sp-tbl-cell-r: rgba(148, 163, 184, 0.14);
				--dnth-sp-tbl-stripe: rgba(30, 41, 59, 0.52);
				--dnth-sp-tbl-hover: rgba(56, 189, 248, 0.13);
			}

			/* Centered Single-Column Editorial Layout (No Sidebar) */
			.single-post .dnth-single-hero-inner.is-centered {
				max-width: 860px;
				margin-left: auto;
				margin-right: auto;
				text-align: center;
			}
			.single-post .dnth-single-hero-inner.is-centered .dnth-breadcrumb {
				justify-content: center;
				flex-wrap: wrap;
				gap: 6px;
			}
			.single-post .dnth-single-hero-inner.is-centered .dnth-single-title {
				max-width: 820px;
				margin-left: auto;
				margin-right: auto;
				letter-spacing: -0.025em;
			}
			.single-post .dnth-single-hero-inner.is-centered .dnth-single-meta {
				justify-content: center;
				flex-wrap: wrap;
				gap: 8px 12px;
			}

			.single-post .dnth-single-layout.is-centered-single {
				display: block;
				max-width: 860px;
				width: 100%;
				margin: 0 auto;
			}

			.single-post .dnth-single-layout.is-centered-single .dnth-article-card {
				width: 100%;
				background: var(--dnth-sp-surface);
				border: 1px solid var(--dnth-sp-border);
				border-radius: 22px;
				box-shadow: 0 16px 40px -18px rgba(15, 23, 42, 0.12);
				overflow: hidden;
			}

			.single-post .dnth-single-layout.is-centered-single .dnth-article-cover {
				position: relative;
				max-height: 490px;
				overflow: hidden;
				background: var(--dnth-sp-subtle);
				border-bottom: 1px solid var(--dnth-sp-border);
			}
			.single-post .dnth-single-layout.is-centered-single .dnth-article-cover img {
				width: 100%;
				height: auto;
				max-height: 490px;
				object-fit: cover;
				display: block;
			}

			.single-post .dnth-single-layout.is-centered-single .dnth-article-body {
				padding: clamp(20px, 4.5vw, 48px);
				font-size: clamp(16px, 1.08vw, 17.5px);
				line-height: 1.82;
				color: var(--dnth-sp-body);
				overflow-wrap: anywhere;
			}
			.single-post .dnth-single-layout.is-centered-single .dnth-article-body > :first-child {
				margin-top: 0;
			}
			.single-post .dnth-single-layout.is-centered-single .dnth-article-body > :last-child {
				margin-bottom: 0;
			}

			/* Headings & Rhythm */
			.single-post .dnth-article-body h2 {
				position: relative;
				margin: 2.15em 0 0.7em;
				padding-bottom: 0.35em;
				font-size: clamp(21px, 2.2vw, 27px);
				font-weight: 800;
				line-height: 1.28;
				letter-spacing: -0.02em;
				color: var(--dnth-sp-heading);
				border-bottom: 1px solid var(--dnth-sp-border);
			}
			.single-post .dnth-article-body h3 {
				margin: 1.7em 0 0.55em;
				font-size: clamp(18px, 1.7vw, 21px);
				font-weight: 700;
				line-height: 1.38;
				color: var(--dnth-sp-heading);
			}
			.single-post .dnth-article-body p {
				margin: 0 0 1.2em;
			}
			.single-post .dnth-article-body ul,
			.single-post .dnth-article-body ol {
				margin: 0 0 1.35em;
				padding-left: 1.45em;
			}
			.single-post .dnth-article-body li {
				margin-bottom: 0.5em;
			}
			.single-post .dnth-article-body li::marker {
				color: var(--dnth-sp-accent);
				font-weight: 700;
			}

			/* Blockquotes & Separators */
			.single-post .dnth-article-body blockquote,
			.single-post .dnth-article-body .wp-block-quote {
				margin: 26px 0;
				padding: 18px 22px;
				border-left: 4px solid var(--dnth-sp-accent);
				border-radius: 0 14px 14px 0;
				background: var(--dnth-sp-subtle);
				color: var(--dnth-sp-heading);
				font-size: 1.02em;
			}
			.single-post .dnth-article-body blockquote p:last-child {
				margin-bottom: 0;
			}
			.single-post .dnth-article-body hr,
			.single-post .dnth-article-body .wp-block-separator {
				margin: 34px auto;
				border: 0;
				height: 1px;
				max-width: 72%;
				background: linear-gradient(90deg, transparent, var(--dnth-sp-border), transparent);
			}

			/* Media, Figures & Code Blocks */
			.single-post .dnth-article-body figure {
				margin: 26px 0;
				max-width: 100%;
			}
			.single-post .dnth-article-body img {
				max-width: 100%;
				height: auto;
				border-radius: 14px;
			}
			.single-post .dnth-article-body figcaption,
			.single-post .dnth-article-body .wp-element-caption {
				margin-top: 10px;
				font-size: 13px;
				color: var(--dnth-sp-muted);
				text-align: center;
			}
			.single-post .dnth-article-body :not(pre) > code {
				padding: 2px 6px;
				border-radius: 6px;
				background: var(--dnth-sp-accent-soft);
				color: var(--dnth-sp-accent-hover);
				font-size: 0.88em;
				font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			}
			.single-post .dnth-article-body pre,
			.single-post .dnth-article-body .wp-block-code {
				margin: 24px 0;
				padding: 18px 20px;
				border-radius: 14px;
				border: 1px solid rgba(148, 163, 184, 0.22);
				background: #0b1120;
				color: #e2e8f0;
				overflow-x: auto;
				-webkit-overflow-scrolling: touch;
				font-size: 13.5px;
				line-height: 1.65;
			}

			/* Links inside single post content */
			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) a:not([class*="btn"]):not([class*="button"]):not(.dnth-toc-link):not(.dnth-share-btn):not(.dnth-related-cat) {
				color: var(--dnth-sp-accent);
				font-weight: 600;
				text-decoration: none;
				background-image: linear-gradient(currentColor, currentColor);
				background-position: 0 100%;
				background-repeat: no-repeat;
				background-size: 0% 1.5px;
				padding: 1px 2px;
				border-radius: 4px;
				transition: color 0.18s ease, background-size 0.24s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.18s ease;
			}
			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) a:not([class*="btn"]):not([class*="button"]):not(.dnth-toc-link):not(.dnth-share-btn):not(.dnth-related-cat):hover {
				color: var(--dnth-sp-accent-hover);
				background-size: 100% 1.5px;
				background-color: var(--dnth-sp-accent-soft);
			}
			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) a:not([class*="btn"]):not([class*="button"]):not(.dnth-toc-link):not(.dnth-share-btn):not(.dnth-related-cat):focus-visible {
				outline: 2px solid var(--dnth-sp-accent);
				outline-offset: 2px;
				box-shadow: 0 0 0 4px var(--dnth-sp-ring);
			}
			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) a[target="_blank"]:not([class*="btn"]):not([class*="button"]):not(.dnth-share-btn)::after {
				content: " \2197";
				font-size: 0.8em;
				font-weight: 700;
				opacity: 0.78;
				vertical-align: super;
				line-height: 0;
			}

			/* Tables & WordPress Table Blocks (High-Priority Soft Eye-Catchy Borders) */
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) .wp-block-table {
				margin: 28px 0;
				width: 100%;
				overflow-x: auto;
				-webkit-overflow-scrolling: touch;
				scrollbar-gutter: stable;
				border-radius: 16px;
				border: 1.5px solid var(--dnth-sp-tbl-border) !important;
				background: var(--dnth-sp-surface);
				box-shadow: 0 12px 30px -14px var(--dnth-sp-tbl-glow);
				scrollbar-color: rgba(14, 165, 233, 0.42) transparent;
				scrollbar-width: thin;
			}
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) .wp-block-table table,
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) table {
				width: 100%;
				min-width: 560px;
				border-collapse: separate !important;
				border-spacing: 0 !important;
				margin: 0 !important;
				background: var(--dnth-sp-surface);
				border: 0 !important;
				border-radius: 16px;
				overflow: hidden;
				font-size: 14px;
				line-height: 1.58;
			}
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) > table:not(.wp-block-table table) {
				margin: 28px 0 !important;
				border: 1.5px solid var(--dnth-sp-tbl-border) !important;
				box-shadow: 0 12px 30px -14px var(--dnth-sp-tbl-glow);
			}
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) thead {
				background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 120%) !important;
			}
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) th {
				color: #f8fafc !important;
				font-weight: 700;
				font-size: 12px;
				letter-spacing: 0.04em;
				text-transform: uppercase;
				text-align: left;
				padding: 13px 16px !important;
				border: 0 !important;
				border-bottom: 1.5px solid rgba(186, 230, 253, 0.36) !important;
				border-right: 1px solid rgba(224, 242, 254, 0.18) !important;
			}
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) th:last-child {
				border-right: 0 !important;
			}
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) td {
				padding: 13px 16px !important;
				color: var(--dnth-sp-body) !important;
				border: 0 !important;
				border-bottom: 1px solid var(--dnth-sp-tbl-cell-b) !important;
				border-right: 1px solid var(--dnth-sp-tbl-cell-r) !important;
				vertical-align: top;
				transition: background-color 0.2s ease, border-color 0.2s ease;
			}
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) td:last-child {
				border-right: 0 !important;
			}
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) tbody tr:nth-child(even) td {
				background: var(--dnth-sp-tbl-stripe);
			}
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) tbody tr:hover td {
				background: var(--dnth-sp-tbl-hover);
			}
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) tbody tr:last-child td {
				border-bottom: 0 !important;
			}
			.single-post :is(.entry-content, .post-content, .dnth-article-body, .dnth-single-article) caption {
				caption-side: bottom;
				padding: 10px 14px;
				font-size: 12px;
				font-weight: 600;
				color: var(--dnth-sp-muted);
				text-align: center;
			}

			/* Engagement Cards (Emoji Rating + Share) */
			.single-post .dnth-post-engagement {
				display: grid;
				grid-template-columns: 1fr;
				gap: 18px;
				margin-top: 38px;
				padding-top: 28px;
				border-top: 1px solid var(--dnth-sp-border);
			}
			.single-post .dnth-engagement-card {
				background: var(--dnth-sp-subtle);
				border: 1px solid var(--dnth-sp-border);
				border-radius: 16px;
				padding: 18px 20px;
			}
			.single-post .dnth-engagement-head {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 10px;
				margin-bottom: 14px;
			}
			.single-post .dnth-engagement-title {
				font-size: 13px;
				font-weight: 800;
				letter-spacing: 0.03em;
				text-transform: uppercase;
				color: var(--dnth-sp-heading);
			}
			.single-post .dnth-rating-feedback {
				font-size: 12.5px;
				font-weight: 600;
				color: var(--dnth-sp-accent);
			}
			.single-post .dnth-emoji-list {
				display: grid;
				grid-template-columns: repeat(5, minmax(0, 1fr));
				gap: 10px;
			}
			.single-post .dnth-emoji-btn {
				display: flex;
				flex-direction: column;
				align-items: center;
				justify-content: center;
				gap: 4px;
				min-height: 76px;
				padding: 10px 8px;
				border-radius: 14px;
				border: 1px solid var(--dnth-sp-border);
				background: var(--dnth-sp-surface);
				color: var(--dnth-sp-heading);
				cursor: pointer;
				transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
			}
			.single-post .dnth-emoji-btn:hover,
			.single-post .dnth-emoji-btn.is-active {
				transform: translateY(-2px);
				border-color: var(--dnth-sp-accent);
				box-shadow: 0 8px 20px -10px var(--dnth-sp-ring);
			}
			.single-post .dnth-emoji-icon {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				font-size: 22px;
				line-height: 1;
				font-family: "Apple Color Emoji", "Segoe UI Emoji", "Noto Color Emoji", "Android Emoji", sans-serif;
				font-variant-emoji: emoji;
			}
			.single-post .dnth-emoji-label {
				font-size: 12px;
				font-weight: 700;
			}
			.single-post .dnth-emoji-count {
				font-size: 11px;
				font-weight: 700;
				color: var(--dnth-sp-muted);
				font-variant-numeric: tabular-nums;
			}
			.single-post .dnth-share-buttons {
				display: flex;
				flex-wrap: wrap;
				gap: 10px;
			}
			.single-post .dnth-share-btn {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				gap: 7px;
				min-height: 40px;
				padding: 8px 14px;
				border-radius: 11px;
				border: 1px solid var(--dnth-sp-border);
				background: var(--dnth-sp-surface);
				color: var(--dnth-sp-heading);
				font-size: 13px;
				font-weight: 600;
				text-decoration: none;
				cursor: pointer;
				transition: transform 0.18s ease, border-color 0.18s ease, background-color 0.18s ease;
			}
			.single-post .dnth-share-btn:hover {
				transform: translateY(-1px);
				border-color: var(--dnth-sp-accent);
				background: var(--dnth-sp-accent-soft);
			}
			.single-post .dnth-share-btn svg,
			.single-post .dnth-emoji-btn svg {
				display: inline-block !important;
				width: 15px !important;
				height: 15px !important;
				min-width: 15px;
				flex-shrink: 0;
				opacity: 1 !important;
				visibility: visible !important;
			}
			.single-post .dnth-share-btn svg[fill="currentColor"] {
				fill: currentColor !important;
			}

			/* Pagination Links */
			.single-post .dnth-page-links {
				display: flex;
				flex-wrap: wrap;
				align-items: center;
				gap: 8px;
				margin: 26px 0 6px;
				padding: 12px 16px;
				border-radius: 12px;
				background: var(--dnth-sp-subtle);
				border: 1px solid var(--dnth-sp-border);
				font-size: 13.5px;
				font-weight: 700;
			}

			/* Related Posts Grid Alignment inside Centered Container */
			.single-post .dnth-single-layout.is-centered-single .dnth-related-box {
				margin-top: 36px;
			}
			.single-post .dnth-single-layout.is-centered-single .dnth-related-heading {
				color: var(--dnth-sp-heading);
				margin-bottom: 16px;
			}
			.single-post .dnth-single-layout.is-centered-single .dnth-related-grid {
				display: grid;
				grid-template-columns: repeat(2, minmax(0, 1fr));
				gap: 20px;
			}
			.single-post .dnth-single-layout.is-centered-single .dnth-related-card {
				border-radius: 18px;
				overflow: hidden;
				border: 1px solid var(--dnth-sp-border);
				background: var(--dnth-sp-surface);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}
			.single-post .dnth-single-layout.is-centered-single .dnth-related-card:hover {
				transform: translateY(-3px);
				box-shadow: 0 14px 28px -14px rgba(15, 23, 42, 0.2);
			}

			/* Mobile Breakpoints */
			@media (max-width: 640px) {
				.single-post .dnth-single-layout.is-centered-single .dnth-article-card {
					border-radius: 16px;
				}
				.single-post .dnth-emoji-list {
					grid-template-columns: repeat(2, minmax(0, 1fr));
				}
				.single-post .dnth-emoji-list .dnth-emoji-btn:last-child:nth-child(odd) {
					grid-column: 1 / -1;
				}
				.single-post .dnth-share-buttons .dnth-share-btn {
					flex: 1 1 calc(50% - 5px);
				}
				.single-post .dnth-single-layout.is-centered-single .dnth-related-grid {
					grid-template-columns: 1fr;
					gap: 16px;
				}
			}

			@media (prefers-reduced-motion: reduce) {
				.single-post * {
					transition: none !important;
					animation: none !important;
				}
			}
		';

		wp_add_inline_style( $handle, $css );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_single_post_pro_styles_inline', 99 );

get_header();

while ( have_posts() ) :
	the_post();

	if ( function_exists( 'infinity_track_unique_post_views' ) ) {
		infinity_track_unique_post_views();
	}

	$post_id      = get_the_ID();
	$post_title   = get_the_title( $post_id );
	$post_url     = get_permalink( $post_id );
	$raw_content  = get_the_content();
	$word_count   = function_exists( 'devnahian_get_post_word_count_cached' )
		? (int) devnahian_get_post_word_count_cached( $post_id )
		: str_word_count( wp_strip_all_tags( strip_shortcodes( $raw_content ) ) );
	$reading_time = function_exists( 'devnahian_get_post_reading_time' )
		? devnahian_get_post_reading_time( $post_id )
		: max( 1, (int) ceil( $word_count / 200 ) );

	$categories   = get_the_category();
	$primary_cat  = ! empty( $categories ) ? $categories[0] : null;
	$author_id    = get_the_author_meta( 'ID' );
	$author_name  = get_the_author_meta( 'display_name', $author_id );
	$author_url   = get_author_posts_url( $author_id );
	$blog_url     = get_post_type_archive_link( 'post' ) ?: home_url( '/' );
	$has_thumb    = has_post_thumbnail( $post_id );
	$thumb_url    = $has_thumb ? get_the_post_thumbnail_url( $post_id, 'full' ) : '';
	$post_excerpt = has_excerpt( $post_id )
		? wp_strip_all_tags( get_the_excerpt( $post_id ) )
		: wp_trim_words( wp_strip_all_tags( strip_shortcodes( $raw_content ) ), 30, '...' );
	?>

	<main id="primary" class="site-main">

		<section class="dnth-single-hero" aria-labelledby="dnth-single-post-heading">
			<div class="dnth-container dnth-single-hero-inner is-centered">
				<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
					</a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( $blog_url ); ?>">
						<?php esc_html_e( 'Blog', 'devnahian' ); ?>
					</a>
					<?php if ( $primary_cat ) : ?>
						<span aria-hidden="true">/</span>
						<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>">
							<?php echo esc_html( $primary_cat->name ); ?>
						</a>
					<?php endif; ?>
					<span aria-hidden="true">/</span>
					<span aria-current="page"><?php the_title(); ?></span>
				</nav>

				<h1 id="dnth-single-post-heading" class="dnth-single-title"><?php the_title(); ?></h1>

				<div class="dnth-single-meta">
					<span class="dnth-single-author">
						<?php echo wp_kses_post( get_avatar( $author_id, 56, '', $author_name, array( 'decoding' => 'async' ) ) ); ?>
						<a href="<?php echo esc_url( $author_url ); ?>" rel="author">
							<?php echo esc_html( $author_name ); ?>
						</a>
					</span>
					<?php if ( $primary_cat ) : ?>
						<span aria-hidden="true">&bull;</span>
						<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>">
							<?php echo esc_html( $primary_cat->name ); ?>
						</a>
					<?php endif; ?>
					<span aria-hidden="true">&bull;</span>
					<span>
						<?php
						printf(
							/* translators: %s: Post last modified date. */
							esc_html__( 'Updated: %s', 'devnahian' ),
							'<time datetime="' . esc_attr( get_the_modified_date( 'c', $post_id ) ) . '">' . esc_html( get_the_modified_date( '', $post_id ) ) . '</time>'
						);
						?>
					</span>
					<span aria-hidden="true">&bull;</span>
					<span>
						<?php
						printf(
							/* translators: %d: Estimated reading time in minutes. */
							esc_html( _n( 'Reading Time: %d min', 'Reading Time: %d mins', $reading_time, 'devnahian' ) ),
							absint( $reading_time )
						);
						?>
					</span>
				</div>
			</div>
		</section>

		<!-- Centered Single-Column Post Content -->
		<section class="dnth-single-section">
			<div class="dnth-container">
				<div class="dnth-single-layout is-centered-single">
					<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-article-card' ); ?>>
						<div class="dnth-article-cover">
							<?php if ( $has_thumb ) : ?>
								<?php
								echo wp_kses_post(
									get_the_post_thumbnail(
										$post_id,
										'full',
										array(
											'loading'       => 'eager',
											'fetchpriority' => 'high',
											'decoding'      => 'async',
											'alt'           => $post_title,
										)
									)
								);
								?>
							<?php else : ?>
								<div class="dnth-index-cover-frame">
									<div class="dnth-index-cover-top">
										<span class="dnth-index-cover-dots" aria-hidden="true">
											<span></span><span></span><span></span>
										</span>
									</div>
									<span class="dnth-index-cover-headline"><?php the_title(); ?></span>
									<div class="dnth-index-cover-foot">
										<span><?php echo esc_html( $author_name ); ?></span>
										<span>
											<?php
											printf(
												/* translators: %d: Estimated reading time in minutes. */
												esc_html( _n( '%d min read', '%d mins read', $reading_time, 'devnahian' ) ),
												absint( $reading_time )
											);
											?>
										</span>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<div class="dnth-article-body entry-content">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<nav class="dnth-page-links" aria-label="' . esc_attr__( 'Article pages', 'devnahian' ) . '">' . esc_html__( 'Pages:', 'devnahian' ),
									'after'  => '</nav>',
								)
							);

							$share_url   = rawurlencode( $post_url );
							$share_title = rawurlencode( wp_strip_all_tags( $post_title ) );

							$reactions = array(
								'love' => array(
									'emoji' => html_entity_decode( '&#10084;&#65039;', ENT_QUOTES, 'UTF-8' ),
									'label' => __( 'Love', 'devnahian' ),
								),
								'fire' => array(
									'emoji' => html_entity_decode( '&#128293;', ENT_QUOTES, 'UTF-8' ),
									'label' => __( 'Helpful', 'devnahian' ),
								),
								'clap' => array(
									'emoji' => html_entity_decode( '&#128079;', ENT_QUOTES, 'UTF-8' ),
									'label' => __( 'Great', 'devnahian' ),
								),
								'bulb' => array(
									'emoji' => html_entity_decode( '&#128161;', ENT_QUOTES, 'UTF-8' ),
									'label' => __( 'Insightful', 'devnahian' ),
								),
								'meh'  => array(
									'emoji' => html_entity_decode( '&#128528;', ENT_QUOTES, 'UTF-8' ),
									'label' => __( 'Bad', 'devnahian' ),
								),
							);

							$reaction_counts = array();
							$total_reactions = 0;
							foreach ( $reactions as $key => $info ) {
								$cnt                     = max( 0, (int) get_post_meta( $post_id, '_dnth_emoji_' . $key, true ) );
								$reaction_counts[ $key ] = $cnt;
								$total_reactions        += $cnt;
							}
							?>

							<div class="dnth-post-engagement" data-post-id="<?php echo (int) $post_id; ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'dnth_rate_post_' . $post_id ) ); ?>">
								<!-- Emoji Rating Card (Percentage Share) -->
								<div class="dnth-engagement-card dnth-emoji-rating">
									<div class="dnth-engagement-head">
										<span class="dnth-engagement-title"><?php esc_html_e( 'Rate this post', 'devnahian' ); ?></span>
										<span class="dnth-rating-feedback" aria-live="polite"></span>
									</div>
									<div class="dnth-emoji-list" role="group" aria-label="<?php esc_attr_e( 'Post emoji reactions', 'devnahian' ); ?>">
										<?php
										foreach ( $reactions as $key => $info ) :
											$pct = $total_reactions > 0 ? (int) round( ( $reaction_counts[ $key ] / $total_reactions ) * 100 ) : 0;
											?>
											<button
												type="button"
												class="dnth-emoji-btn"
												data-reaction="<?php echo esc_attr( $key ); ?>"
												data-count="<?php echo (int) $reaction_counts[ $key ]; ?>"
												aria-label="<?php echo esc_attr( $info['label'] ); ?>"
												title="<?php echo esc_attr( $info['label'] ); ?>"
											>
												<span class="dnth-emoji-icon" aria-hidden="true"><?php echo esc_html( $info['emoji'] ); ?></span>
												<span class="dnth-emoji-label"><?php echo esc_html( $info['label'] ); ?></span>
												<span class="dnth-emoji-count"><?php echo esc_html( $pct . '%' ); ?></span>
											</button>
										<?php endforeach; ?>
									</div>
								</div>

								<!-- Social Share Card -->
								<div class="dnth-engagement-card dnth-share-card">
									<div class="dnth-engagement-head">
										<span class="dnth-engagement-title"><?php esc_html_e( 'Share this post', 'devnahian' ); ?></span>
									</div>
									<div class="dnth-share-buttons">
										<a
											href="<?php echo esc_url( 'https://x.com/intent/tweet?url=' . $share_url . '&text=' . $share_title ); ?>"
											target="_blank"
											rel="noopener noreferrer"
											class="dnth-share-btn"
										>
											<svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
											<span><?php esc_html_e( 'Share on X', 'devnahian' ); ?></span>
										</a>

										<a
											href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url ); ?>"
											target="_blank"
											rel="noopener noreferrer"
											class="dnth-share-btn"
										>
											<svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
											<span><?php esc_html_e( 'Facebook', 'devnahian' ); ?></span>
										</a>

										<a
											href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $share_url ); ?>"
											target="_blank"
											rel="noopener noreferrer"
											class="dnth-share-btn"
										>
											<svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg>
											<span><?php esc_html_e( 'LinkedIn', 'devnahian' ); ?></span>
										</a>

										<a
											href="<?php echo esc_url( 'https://api.whatsapp.com/send?text=' . $share_title . '%20' . $share_url ); ?>"
											target="_blank"
											rel="noopener noreferrer"
											class="dnth-share-btn"
										>
											<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
											<span><?php esc_html_e( 'WhatsApp', 'devnahian' ); ?></span>
										</a>

										<button type="button" class="dnth-share-btn dnth-copy-link-btn" data-url="<?php echo esc_url( $post_url ); ?>">
											<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
											<span class="dnth-copy-link-label"><?php esc_html_e( 'Copy Link', 'devnahian' ); ?></span>
										</button>
									</div>
								</div>
							</div>
						</div>
					</article><!-- #post-<?php echo (int) $post_id; ?> -->

					<?php
					$category_ids = wp_get_post_categories( $post_id );

					if ( ! empty( $category_ids ) ) :
						$related_query = new WP_Query(
							array(
								'post_type'           => 'post',
								'post_status'         => 'publish',
								'category__in'        => $category_ids,
								'posts_per_page'      => 5,
								'ignore_sticky_posts' => true,
								'no_found_rows'       => true,
							)
						);

						if ( $related_query->have_posts() ) :
							$shown_related = 0;
							ob_start();
							while ( $related_query->have_posts() && $shown_related < 4 ) :
								$related_query->the_post();
								$rel_post_id = get_the_ID();
								if ( $rel_post_id === $post_id ) {
									continue;
								}
								$shown_related++;
								$rel_title       = get_the_title( $rel_post_id );
								$rel_link        = get_permalink( $rel_post_id );
								$rel_has_thumb   = has_post_thumbnail( $rel_post_id );
								$rel_author_id   = (int) get_the_author_meta( 'ID' );
								$rel_author_name = get_the_author_meta( 'display_name', $rel_author_id );
								$rel_read_mins   = function_exists( 'devnahian_get_post_reading_time' )
									? devnahian_get_post_reading_time( $rel_post_id )
									: max( 1, (int) ceil( str_word_count( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ) ) / 200 ) );
								$post_categories = get_the_category();
								$first_cat       = ! empty( $post_categories ) ? $post_categories[0] : null;
								?>
								<article class="dnth-related-card">
									<div class="dnth-related-cover">
										<?php if ( $rel_has_thumb ) : ?>
											<a href="<?php echo esc_url( $rel_link ); ?>" aria-label="<?php echo esc_attr( $rel_title ); ?>">
												<?php
												echo wp_kses_post(
													get_the_post_thumbnail(
														$rel_post_id,
														'medium_large',
														array(
															'loading'  => 'lazy',
															'decoding' => 'async',
															'alt'      => $rel_title,
														)
													)
												);
												?>
											</a>
										<?php else : ?>
											<a href="<?php echo esc_url( $rel_link ); ?>" class="dnth-index-cover-frame" aria-label="<?php echo esc_attr( $rel_title ); ?>">
												<div class="dnth-index-cover-top">
													<span class="dnth-index-cover-dots" aria-hidden="true">
														<span></span><span></span><span></span>
													</span>
												</div>
												<span class="dnth-index-cover-headline"><?php the_title(); ?></span>
												<div class="dnth-index-cover-foot">
													<span><?php echo esc_html( $rel_author_name ); ?></span>
													<span>
														<?php
														printf(
															/* translators: %d: Estimated reading time in minutes. */
															esc_html( _n( '%d min read', '%d mins read', $rel_read_mins, 'devnahian' ) ),
															absint( $rel_read_mins )
														);
														?>
													</span>
												</div>
											</a>
										<?php endif; ?>
									</div>
									<div class="dnth-related-body">
										<?php if ( $first_cat ) : ?>
											<a class="dnth-related-cat" href="<?php echo esc_url( get_category_link( $first_cat->term_id ) ); ?>">
												<?php echo esc_html( $first_cat->name ); ?>
											</a>
										<?php endif; ?>
										<h3 class="dnth-related-title">
											<a href="<?php echo esc_url( $rel_link ); ?>"><?php the_title(); ?></a>
										</h3>
									</div>
								</article>
								<?php
							endwhile;
							$related_cards_html = ob_get_clean();
							wp_reset_postdata();

							if ( $shown_related > 0 ) :
								?>
								<aside class="dnth-related-box" aria-labelledby="dnth-related-posts-heading">
									<h2 id="dnth-related-posts-heading" class="dnth-related-heading"><?php esc_html_e( 'Related Posts', 'devnahian' ); ?></h2>
									<div class="dnth-related-grid">
										<?php echo $related_cards_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside related card loop. ?>
									</div>
								</aside>
								<?php
							endif;
						endif;
					endif;
					?>
				</div>
			</div>
		</section>

		<?php
		$breadcrumb_items = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => __( 'Home', 'devnahian' ),
				'item'     => home_url( '/' ),
			),
			array(
				'@type'    => 'ListItem',
				'position' => 2,
				'name'     => __( 'Blog', 'devnahian' ),
				'item'     => $blog_url,
			),
		);

		$bc_pos = 3;
		if ( $primary_cat ) {
			$breadcrumb_items[] = array(
				'@type'    => 'ListItem',
				'position' => $bc_pos++,
				'name'     => wp_strip_all_tags( $primary_cat->name ),
				'item'     => get_category_link( $primary_cat->term_id ),
			);
		}
		$breadcrumb_items[] = array(
			'@type'    => 'ListItem',
			'position' => $bc_pos,
			'name'     => wp_strip_all_tags( $post_title ),
			'item'     => $post_url,
		);

		$article_schema_node = array(
			'@type'            => 'BlogPosting',
			'@id'              => $post_url . '#article',
			'headline'         => wp_strip_all_tags( $post_title ),
			'description'      => $post_excerpt,
			'url'              => $post_url,
			'datePublished'    => get_the_date( 'c', $post_id ),
			'dateModified'     => get_the_modified_date( 'c', $post_id ),
			'wordCount'        => $word_count,
			'inLanguage'       => get_bloginfo( 'language' ),
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => $post_url,
			),
			'author'           => array(
				'@type' => 'Person',
				'name'  => wp_strip_all_tags( $author_name ),
				'url'   => $author_url,
			),
			'publisher'        => array(
				'@type' => 'Person',
				'name'  => 'Abdullah Nahian',
				'url'   => home_url( '/' ),
			),
		);

		if ( $primary_cat ) {
			$article_schema_node['articleSection'] = wp_strip_all_tags( $primary_cat->name );
		}
		if ( ! empty( $thumb_url ) ) {
			$article_schema_node['image'] = array(
				'@type' => 'ImageObject',
				'url'   => esc_url_raw( $thumb_url ),
			);
		}

		$single_post_schema = array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				$article_schema_node,
				array(
					'@type'           => 'BreadcrumbList',
					'@id'             => $post_url . '#breadcrumb',
					'itemListElement' => $breadcrumb_items,
				),
			),
		);
		?>
		<script type="application/ld+json"><?php echo wp_json_encode( $single_post_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

	</main><!-- #main -->

	<?php
endwhile;

get_footer();