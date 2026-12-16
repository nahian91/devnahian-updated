<?php
/**
 * Template Name: Tool - Diff Checker (Side-by-Side Text & Code Comparator)
 * Description: Client-side line-by-line text and code diff comparator with LCS alignment, line numbers, added/removed/unchanged line breakdown, trim whitespace, ignore case, changes-only filter, sample loader, swap/clear controls, .DIFF download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Diff Checker (Side-by-Side Text & Code Comparator)', 'devnahian' );

$page_permalink = get_permalink( $current_page_id );
if ( ! is_string( $page_permalink ) || '' === $page_permalink ) {
	$page_permalink = home_url( '/' );
}

$tools_hub_page = get_page_by_path( 'free-tools' );
if ( ! ( $tools_hub_page instanceof WP_Post ) ) {
	$tools_hub_page = get_page_by_path( 'tools' );
}
$tools_hub_url = ( $tools_hub_page instanceof WP_Post && 'publish' === $tools_hub_page->post_status )
	? (string) get_permalink( $tools_hub_page->ID )
	: home_url( '/free-tools/' );

$contact_page_url  = home_url( '/contact/' );
$sample_sitemap_ur = home_url( '/wp-sitemap.xml' );
$usage_count       = function_exists( 'devnahian_get_tool_usage_count' )
	? devnahian_get_tool_usage_count( $current_page_id )
	: absint( get_post_meta( $current_page_id, '_dnth_tool_usage_count', true ) );
$usage_endpoint    = esc_url_raw( rest_url( 'dnth/v1/tool-use' ) );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'WebApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'description'         => 'Free online Diff Checker & Side-by-Side Text/Code Comparator. Compare two versions of text, code, or configuration line by line using LCS alignment with line numbers, trim whitespace, ignore case, changes-only filter, and .DIFF export locally in your browser.',
			'applicationCategory' => 'DeveloperApplication',
			'browserRequirements' => 'Requires JavaScript. Works in all modern desktop and mobile browsers.',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'author'              => array(
				'@type' => 'Person',
				'name'  => 'Abdullah Nahian',
				'url'   => home_url( '/' ),
			),
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Line-by-line text and code comparison using LCS sequence alignment and line numbers',
				'Trim whitespace, ignore case, and changes-only filters',
				'Added, removed, and unchanged line counters with one-click copy and .DIFF file export',
				'Zero server upload browser-only comparison utility',
			),
		),
		array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'Home',
					'item'     => home_url( '/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'Free Tools',
					'item'     => $tools_hub_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => $display_title,
					'item'     => $page_permalink,
				),
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How does this diff checker compare two versions of text or code?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It splits both inputs into lines, aligns matching lines using longest-common-subsequence (LCS) logic with line numbers, and highlights lines removed from the original alongside lines added in the revised version.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'When should I enable Trim Whitespace or Ignore Case?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Enable Trim Whitespace when indentation or trailing spaces changed during copy-pasting, and enable Ignore Case when casing differences should not count as changes.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does the diff tool handle very large multi-thousand-line files?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It works best on typical snippets, configs, and drafts so browser memory and rendering stay responsive.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my code snippets or drafts uploaded to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Line comparison, filtering, and .DIFF export run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom developer tools or WordPress engineering?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom web tools, code reviews, or WordPress development.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-dif-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-dif-wrap { padding: 20px 0 68px; } }
		.dnth-dif-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-dif-card { padding: 16px; border-radius: 20px; } }
		.dnth-dif-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-dif-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-dif-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #eff6ff;
			border: 1px solid #bfdbfe;
			color: #1d4ed8;
			line-height: 1.2;
		}
		.dnth-dif-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-dif-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-dif-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-dif-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Action Bar */
		.dnth-dif-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) { .dnth-dif-bar { padding: 12px; border-radius: 14px; } }
		.dnth-dif-bar-left { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
		.dnth-dif-check {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			font-size: 12.5px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
		}
		.dnth-dif-check input { accent-color: #0284c7; width: 15px; height: 15px; }

		.dnth-dif-stats {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-dif-stat-add { padding: 4px 10px; border-radius: 999px; background: #dcfce7; color: #15803d; }
		.dnth-dif-stat-rem { padding: 4px 10px; border-radius: 999px; background: #fee2e2; color: #b91c1c; }
		.dnth-dif-stat-eq { padding: 4px 10px; border-radius: 999px; background: #e2e8f0; color: #334155; }

		.dnth-dif-bar-right { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-dif-bar-right { width: 100%; } }
		.dnth-dif-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 12px;
			min-height: 38px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-dif-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-dif-btn:hover,
		.dnth-dif-btn:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-dif-btn.is-primary {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
		}
		.dnth-dif-btn.is-primary:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-dif-btn.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }

		/* Input Grid */
		.dnth-dif-inputs {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 18px;
			margin-bottom: 22px;
		}
		@media (max-width: 900px) { .dnth-dif-inputs { grid-template-columns: 1fr; gap: 14px; } }
		.dnth-dif-pane {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 8px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-dif-pane { padding: 14px; border-radius: 16px; } }
		.dnth-dif-pane label { font-size: 13px; font-weight: 800; color: #0f172a; }
		.dnth-dif-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 200px;
			padding: 13px;
			border-radius: 13px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.6;
			resize: vertical;
			transition: border-color 0.15s ease, box-shadow 0.15s ease;
		}
		@media (max-width: 640px) { .dnth-dif-textarea { min-height: 165px; font-size: 12px; } }
		.dnth-dif-textarea:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* Diff Output */
		.dnth-dif-out-box {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-dif-out-box { padding: 14px; border-radius: 16px; } }
		.dnth-dif-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			margin-bottom: 12px;
		}
		.dnth-dif-out-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-dif-lines {
			background: #0f172a;
			border: 1px solid #1e293b;
			border-radius: 14px;
			padding: 12px;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.3px;
			line-height: 1.62;
			max-height: 360px;
			overflow: auto;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-dif-lines { font-size: 11.8px; padding: 10px; } }
		.dnth-dif-line {
			display: flex;
			gap: 10px;
			padding: 3px 8px;
			border-radius: 6px;
			white-space: pre-wrap;
			word-break: break-word;
		}
		.dnth-dif-lnum {
			color: #64748b;
			user-select: none;
			min-width: 58px;
			flex-shrink: 0;
			font-size: 11px;
		}
		.dnth-dif-line.is-add { background: rgba(34, 197, 94, 0.2); color: #86efac; }
		.dnth-dif-line.is-rem { background: rgba(239, 68, 68, 0.22); color: #fca5a5; }
		.dnth-dif-line.is-eq { color: #cbd5e1; }

		/* SEO & FAQ */
		.dnth-dif-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-dif-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-dif-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-dif-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-dif-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-dif-seo-card p, .dnth-dif-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-dif-seo-card p { margin: 0 0 12px; }
		.dnth-dif-seo-card ol, .dnth-dif-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-dif-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-dfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-dfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-dfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-dfaq-item summary {
			list-style: none;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding: 15px 16px;
			min-height: 52px;
			font-size: 14.5px;
			font-weight: 800;
			color: #0f172a;
			cursor: pointer;
			user-select: none;
		}
		@media (max-width: 600px) { .dnth-dfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-dfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-dfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-dfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #eff6ff;
			color: #1d4ed8;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-dfaq-item[open] .dnth-dfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-dfaq-chevron {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #ffffff;
			border: 1px solid #cbd5e1;
			color: #475569;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
			transition: transform 0.2s ease, background 0.16s ease, color 0.16s ease, border-color 0.16s ease;
		}
		.dnth-dfaq-item[open] .dnth-dfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-dfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-dfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-dfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-dfaq-cta-box {
			margin-top: 14px;
			padding: 15px 18px;
			border-radius: 14px;
			background: linear-gradient(135deg, #f0f9ff 0%, #eff6ff 100%);
			border: 1px solid #bae6fd;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
		}
		.dnth-dfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-dfaq-cta-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 7px;
			padding: 10px 16px;
			min-height: 40px;
			border-radius: 11px;
			background: #0284c7;
			color: #ffffff;
			font-size: 13px;
			font-weight: 700;
			text-decoration: none;
			transition: background 0.16s ease, transform 0.16s ease;
		}
		.dnth-dfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
	</style>

	<!-- Theme-Matched Hero & Breadcrumb -->
	<section class="dnth-projects-hero" aria-label="<?php esc_attr_e( 'Tool header and breadcrumb', 'devnahian' ); ?>">
		<div class="dnth-container dnth-projects-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<a href="<?php echo esc_url( $tools_hub_url ); ?>"><?php esc_html_e( 'Free Tools', 'devnahian' ); ?></a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current"><?php echo esc_html( $display_title ); ?></span>
			</nav>
			<h1><?php echo esc_html( $display_title ); ?></h1>
			<p><?php esc_html_e( 'Compare two versions of text, code, or configuration side by side with line numbers, filters, and .DIFF export locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-dif-wrap">
		<div class="dnth-container">
			<div class="dnth-dif-card">
				<div class="dnth-dif-topbar">
					<div class="dnth-dif-pills">
						<span class="dnth-dif-pill"><?php esc_html_e( 'Line Diff Pro', 'devnahian' ); ?></span>
						<span class="dnth-dif-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-dif-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-dif-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-dif-note"><?php esc_html_e( 'LCS alignment, line numbers, filters & .DIFF export', 'devnahian' ); ?></span>
				</div>

				<!-- Toolbar -->
				<div class="dnth-dif-bar">
					<div class="dnth-dif-bar-left">
						<label class="dnth-dif-check">
							<input type="checkbox" id="dnth-d-trim" />
							<span><?php esc_html_e( 'Trim Whitespace', 'devnahian' ); ?></span>
						</label>
						<label class="dnth-dif-check">
							<input type="checkbox" id="dnth-d-ignore-case" />
							<span><?php esc_html_e( 'Ignore Case', 'devnahian' ); ?></span>
						</label>
						<label class="dnth-dif-check">
							<input type="checkbox" id="dnth-d-changes-only" />
							<span><?php esc_html_e( 'Changes Only', 'devnahian' ); ?></span>
						</label>
						<div class="dnth-dif-stats">
							<span class="dnth-dif-stat-add" id="dnth-d-add-cnt">+0 added</span>
							<span class="dnth-dif-stat-rem" id="dnth-d-rem-cnt">-0 removed</span>
							<span class="dnth-dif-stat-eq" id="dnth-d-eq-cnt">0 unchanged</span>
						</div>
					</div>

					<div class="dnth-dif-bar-right">
						<button type="button" class="dnth-dif-btn" id="dnth-d-sample-btn"><?php esc_html_e( 'Sample', 'devnahian' ); ?></button>
						<button type="button" class="dnth-dif-btn" id="dnth-d-swap-btn">⇄ <?php esc_html_e( 'Swap', 'devnahian' ); ?></button>
						<button type="button" class="dnth-dif-btn" id="dnth-d-clear-btn"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
						<button type="button" class="dnth-dif-btn" id="dnth-d-dl-btn"><?php esc_html_e( '.DIFF', 'devnahian' ); ?></button>
						<button type="button" class="dnth-dif-btn is-primary" id="dnth-d-copy-btn">
							<span id="dnth-d-copy-label"><?php esc_html_e( 'Copy Diff', 'devnahian' ); ?></span>
						</button>
					</div>
				</div>

				<!-- Original & Revised Inputs -->
				<div class="dnth-dif-inputs">
					<div class="dnth-dif-pane">
						<label for="dnth-d-left"><?php esc_html_e( 'Original Text / Code', 'devnahian' ); ?></label>
						<textarea id="dnth-d-left" class="dnth-dif-textarea" aria-label="<?php esc_attr_e( 'Original text or code', 'devnahian' ); ?>"><?php echo esc_textarea( "User-agent: *\nDisallow: /wp-admin/\nDisallow: /drafts/" ); ?></textarea>
					</div>

					<div class="dnth-dif-pane">
						<label for="dnth-d-right"><?php esc_html_e( 'Revised Text / Code', 'devnahian' ); ?></label>
						<textarea id="dnth-d-right" class="dnth-dif-textarea" aria-label="<?php esc_attr_e( 'Revised text or code', 'devnahian' ); ?>"><?php echo esc_textarea( "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nSitemap: " . $sample_sitemap_ur ); ?></textarea>
					</div>
				</div>

				<!-- Diff Output -->
				<div class="dnth-dif-out-box">
					<div class="dnth-dif-out-head">
						<h2><?php esc_html_e( 'Comparison Output', 'devnahian' ); ?></h2>
					</div>
					<div class="dnth-dif-lines" id="dnth-d-lines"></div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-dif-seo">
				<div class="dnth-dif-seo-grid">
					<div class="dnth-dif-seo-card">
						<h2><?php esc_html_e( 'How to Compare Text & Code Changes', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste Original & Revised Versions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Put the earlier version on the left and the updated version on the right, or click Sample to test.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Toggle Whitespace, Case, or Changes Filter:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enable Trim Whitespace or Ignore Case to filter noise, or Changes Only to focus on added and removed lines.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Review, Copy or Download .DIFF:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Inspect line numbers and diff markers, then copy the diff or download a .DIFF patch file.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-dif-seo-card">
						<h2><?php esc_html_e( 'Best Practices for Reviewing Edits', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Inspect Config & Rule Changes Carefully:', 'devnahian' ); ?></strong> <?php esc_html_e( 'A single changed line in robots.txt, redirects, schema, or code can alter behavior noticeably.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Separate Formatting From Logic:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Trimming whitespace and ignoring case helps focus attention on actual value or logic edits.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Clean Backups:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Save a known-good copy or .DIFF file before applying edits to live files.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-dif-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-dfaq-list" id="dnth-dif-faq">
						<details class="dnth-dfaq-item" open>
							<summary>
								<span class="dnth-dfaq-q-left">
									<span class="dnth-dfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
									</span>
									<span><?php esc_html_e( 'How does this diff checker compare two versions of text or code?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dfaq-answer">
								<p><?php esc_html_e( 'It compares lines using longest-common-subsequence (LCS) sequence alignment with line numbers, highlighting removed lines in red and added lines in green.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dfaq-item">
							<summary>
								<span class="dnth-dfaq-q-left">
									<span class="dnth-dfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'When should I enable Trim Whitespace or Ignore Case?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dfaq-answer">
								<p><?php esc_html_e( 'Enable Trim Whitespace when spacing or indentation changes are not relevant to your review, and Ignore Case to treat uppercase and lowercase text as equal.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dfaq-item">
							<summary>
								<span class="dnth-dfaq-q-left">
									<span class="dnth-dfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Does the diff tool handle very large multi-thousand-line files?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dfaq-answer">
								<p><?php esc_html_e( 'It is designed for everyday snippets, configs, and drafts so browser rendering stays fast, with an automatic fast fallback for very large inputs.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dfaq-item">
							<summary>
								<span class="dnth-dfaq-q-left">
									<span class="dnth-dfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my code snippets or drafts uploaded to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dfaq-answer">
								<p><?php esc_html_e( 'No. Comparison runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dfaq-item">
							<summary>
								<span class="dnth-dfaq-q-left">
									<span class="dnth-dfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom developer tools or WordPress engineering?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dfaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom web tools, code reviews, or WordPress development.', 'devnahian' ); ?></p>
								<div class="dnth-dfaq-cta-box">
									<span class="dnth-dfaq-cta-text"><?php esc_html_e( 'Need custom developer tools or WordPress help?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-dfaq-cta-btn">
										<span><?php esc_html_e( 'Get in Touch', 'devnahian' ); ?></span>
										<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
									</a>
								</div>
							</div>
						</details>
					</div>
				</div>
			</div>
		</div>
	</section>

	<script type="application/ld+json"><?php echo wp_json_encode( $schema_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

	<script>
		(function() {
			var toolPostId = <?php echo (int) $current_page_id; ?>;
			var usageEndpoint = <?php echo wp_json_encode( $usage_endpoint ); ?>;
			var usageNumEl = document.getElementById('dnth-tool-usage-num');
			var usageTracked = false;

			// Sync latest usage count on page load to bypass full-page cache.
			if (toolPostId && usageEndpoint && usageNumEl) {
				fetch(usageEndpoint + '?post_id=' + encodeURIComponent(toolPostId), {
					method: 'GET',
					credentials: 'omit'
				})
				.then(function(r) { return r.json(); })
				.then(function(data) {
					if (data && data.ok && typeof data.count === 'number') {
						usageNumEl.textContent = data.count.toLocaleString();
					}
				})
				.catch(function() {});
			}

			function recordToolUsage() {
				if (usageTracked || !toolPostId || !usageEndpoint) return;
				usageTracked = true;
				fetch(usageEndpoint, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify({ post_id: toolPostId }),
					keepalive: true
				})
				.then(function(r) { return r.json(); })
				.then(function(data) {
					if (data && data.ok && typeof data.count === 'number' && usageNumEl) {
						usageNumEl.textContent = data.count.toLocaleString();
					}
				})
				.catch(function() {});
			}

			var leftEl = document.getElementById('dnth-d-left');
			var rightEl = document.getElementById('dnth-d-right');
			var trimChk = document.getElementById('dnth-d-trim');
			var ignoreCaseChk = document.getElementById('dnth-d-ignore-case');
			var changesOnlyChk = document.getElementById('dnth-d-changes-only');

			var addCntEl = document.getElementById('dnth-d-add-cnt');
			var remCntEl = document.getElementById('dnth-d-rem-cnt');
			var eqCntEl = document.getElementById('dnth-d-eq-cnt');

			var sampleBtn = document.getElementById('dnth-d-sample-btn');
			var swapBtn = document.getElementById('dnth-d-swap-btn');
			var clearBtn = document.getElementById('dnth-d-clear-btn');
			var dlBtn = document.getElementById('dnth-d-dl-btn');
			var linesBox = document.getElementById('dnth-d-lines');
			var copyBtn = document.getElementById('dnth-d-copy-btn');
			var copyLabel = document.getElementById('dnth-d-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-dif-faq details.dnth-dfaq-item');

			var sampleSitemapUrl = <?php echo wp_json_encode( $sample_sitemap_ur ); ?>;
			var plainDiffText = '';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function esc(s) {
				return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
			}

			function normalizeLine(line, trimWs, ignoreCase) {
				var out = String(line || '');
				if (trimWs) out = out.trim();
				if (ignoreCase) out = out.toLowerCase();
				return out;
			}

			function computeDiff(aLines, bLines, trimWs, ignoreCase) {
				var normA = aLines.map(function(l) { return normalizeLine(l, trimWs, ignoreCase); });
				var normB = bLines.map(function(l) { return normalizeLine(l, trimWs, ignoreCase); });
				var m = normA.length;
				var n = normB.length;

				if (m * n > 250000) {
					var maxLen = Math.max(m, n);
					var fallbackRows = [];
					var lNumA = 0, lNumB = 0;
					for (var k = 0; k < maxLen; k++) {
						var la = aLines[k];
						var lb = bLines[k];
						if (la !== undefined && lb !== undefined && normalizeLine(la, trimWs, ignoreCase) === normalizeLine(lb, trimWs, ignoreCase)) {
							lNumA++; lNumB++;
							fallbackRows.push({ type: 'eq', lNo: lNumA, rNo: lNumB, text: '  ' + lb });
						} else {
							if (la !== undefined) {
								lNumA++;
								fallbackRows.push({ type: 'rem', lNo: lNumA, rNo: null, text: '- ' + la });
							}
							if (lb !== undefined) {
								lNumB++;
								fallbackRows.push({ type: 'add', lNo: null, rNo: lNumB, text: '+ ' + lb });
							}
						}
					}
					return fallbackRows;
				}

				var dp = Array.from({ length: m + 1 }, function() { return new Int32Array(n + 1); });
				for (var i = m - 1; i >= 0; i--) {
					for (var j = n - 1; j >= 0; j--) {
						if (normA[i] === normB[j]) {
							dp[i][j] = 1 + dp[i + 1][j + 1];
						} else {
							dp[i][j] = dp[i + 1][j] >= dp[i][j + 1] ? dp[i + 1][j] : dp[i][j + 1];
						}
					}
				}

				var rows = [];
				var x = 0, y = 0, lineA = 0, lineB = 0;
				while (x < m && y < n) {
					if (normA[x] === normB[y]) {
						lineA++; lineB++;
						rows.push({ type: 'eq', lNo: lineA, rNo: lineB, text: '  ' + bLines[y] });
						x++; y++;
					} else if (dp[x + 1][y] >= dp[x][y + 1]) {
						lineA++;
						rows.push({ type: 'rem', lNo: lineA, rNo: null, text: '- ' + aLines[x] });
						x++;
					} else {
						lineB++;
						rows.push({ type: 'add', lNo: null, rNo: lineB, text: '+ ' + bLines[y] });
						y++;
					}
				}
				while (x < m) {
					lineA++;
					rows.push({ type: 'rem', lNo: lineA, rNo: null, text: '- ' + aLines[x] });
					x++;
				}
				while (y < n) {
					lineB++;
					rows.push({ type: 'add', lNo: null, rNo: lineB, text: '+ ' + bLines[y] });
					y++;
				}
				return rows;
			}

			function renderDiff(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (!leftEl || !rightEl || !linesBox) return;

				var aLines = leftEl.value ? leftEl.value.split(/\r?\n/) : [];
				var bLines = rightEl.value ? rightEl.value.split(/\r?\n/) : [];
				var trimWs = !!(trimChk && trimChk.checked);
				var ignCase = !!(ignoreCaseChk && ignoreCaseChk.checked);
				var changesOnly = !!(changesOnlyChk && changesOnlyChk.checked);

				var rows = computeDiff(aLines, bLines, trimWs, ignCase);

				var added = 0, removed = 0, unchanged = 0;
				rows.forEach(function(r) {
					if (r.type === 'add') added++;
					else if (r.type === 'rem') removed++;
					else unchanged++;
				});

				if (addCntEl) addCntEl.textContent = '+' + added + ' added';
				if (remCntEl) remCntEl.textContent = '-' + removed + ' removed';
				if (eqCntEl) eqCntEl.textContent = unchanged + ' unchanged';

				var visibleRows = changesOnly
					? rows.filter(function(r) { return r.type !== 'eq'; })
					: rows;

				plainDiffText = visibleRows.map(function(r) { return r.text; }).join('\n');

				if (!visibleRows.length) {
					linesBox.innerHTML = '<div class="dnth-dif-line is-eq"><span class="dnth-dif-lnum">—</span><span>' + esc(changesOnly ? 'No added or removed lines found.' : 'Both inputs are empty.') + '</span></div>';
					return;
				}

				linesBox.innerHTML = visibleRows.map(function(r) {
					var cls = r.type === 'add' ? 'is-add' : (r.type === 'rem' ? 'is-rem' : 'is-eq');
					var lStr = r.lNo ? r.lNo : '·';
					var rStr = r.rNo ? r.rNo : '·';
					return '<div class="dnth-dif-line ' + cls + '"><span class="dnth-dif-lnum">' + lStr + ' : ' + rStr + '</span><span>' + esc(r.text) + '</span></div>';
				}).join('');
			}

			[leftEl, rightEl, trimChk, ignoreCaseChk, changesOnlyChk].forEach(function(el) {
				if (!el) return;
				var evt = el.type === 'checkbox' ? 'change' : 'input';
				el.addEventListener(evt, function() { renderDiff(true); });
			});

			if (sampleBtn && leftEl && rightEl) {
				sampleBtn.addEventListener('click', function() {
					leftEl.value = "User-agent: *\nDisallow: /wp-admin/\nDisallow: /drafts/";
					rightEl.value = "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nSitemap: " + sampleSitemapUrl;
					renderDiff(true);
				});
			}

			if (swapBtn && leftEl && rightEl) {
				swapBtn.addEventListener('click', function() {
					var temp = leftEl.value;
					leftEl.value = rightEl.value;
					rightEl.value = temp;
					renderDiff(true);
				});
			}

			if (clearBtn && leftEl && rightEl) {
				clearBtn.addEventListener('click', function() {
					leftEl.value = '';
					rightEl.value = '';
					renderDiff(false);
				});
			}

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					if (!plainDiffText) return;
					recordToolUsage();
					var blob = new Blob([plainDiffText + '\n'], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'changes.diff';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!plainDiffText) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Diff';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(plainDiffText).then(done).catch(function() {
							var ta = document.createElement('textarea');
							ta.value = plainDiffText;
							document.body.appendChild(ta);
							ta.select();
							try { document.execCommand('copy'); } catch (e) {}
							document.body.removeChild(ta);
							done();
						});
					} else {
						done();
					}
				});
			}

			renderDiff(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();