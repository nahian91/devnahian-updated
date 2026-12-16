<?php
/**
 * Template Name: Tool - Core Web Vitals & PageSpeed HTML Bloat Analyzer
 * Description: Client-side HTML source and Core Web Vitals bloat analyzer inspecting DOM node count, max nesting depth, render-blocking scripts, LCP hero lazy-load & fetchpriority, images missing dimensions, third-party domains, inline payload weight, and heading structure with live usage counter, TXT/JSON export, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Core Web Vitals & PageSpeed HTML Bloat Analyzer', 'devnahian' );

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

$contact_page_url = home_url( '/contact/' );
$usage_count      = function_exists( 'devnahian_get_tool_usage_count' )
	? devnahian_get_tool_usage_count( $current_page_id )
	: absint( get_post_meta( $current_page_id, '_dnth_tool_usage_count', true ) );
$usage_endpoint   = esc_url_raw( rest_url( 'dnth/v1/tool-use' ) );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'WebApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'description'         => 'Free online Core Web Vitals & PageSpeed HTML Bloat Analyzer. Audit DOM nodes, nesting depth, render-blocking head scripts, LCP hero image attributes, CLS width/height tags, third-party domains, and inline asset weight locally in your browser.',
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
				'DOM element count, nesting depth, and HTML payload size analyzer',
				'Render-blocking <head> script detector (missing defer/async)',
				'LCP hero image lazy-loading anti-pattern and fetchpriority check plus CLS width/height audit',
				'Third-party external domain counter and inline JS/CSS payload size breakdown',
				'Actionable TXT and JSON diagnostic report export with zero server upload',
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
					'name'           => 'How does this HTML bloat analyzer help Core Web Vitals?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It inspects your HTML markup locally in the browser to flag heavy DOM nesting, render-blocking head scripts, images missing explicit dimensions, hero images with loading="lazy", and excess third-party assets.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why should the first hero image avoid loading="lazy"?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Lazy-loading above-the-fold hero images delays browser discovery and hurts Largest Contentful Paint (LCP). Keep hero images eager with fetchpriority="high" and apply loading="lazy" only to below-the-fold images.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does this tool replace Google PageSpeed Insights or Lighthouse?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. It gives fast, private HTML-level structural diagnostics in your browser, while PageSpeed Insights and real-user Search Console metrics measure live network and field performance.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is my pasted HTML code sent to or stored on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All HTML parsing and diagnostics happen locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help optimizing a slow WordPress site?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for WordPress speed optimization, asset cleanup, or custom theme performance work.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-cwv-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-cwv-wrap { padding: 20px 0 68px; } }
		.dnth-cwv-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-cwv-card { padding: 16px; border-radius: 20px; } }
		.dnth-cwv-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-cwv-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-cwv-pill {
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
		.dnth-cwv-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-cwv-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-cwv-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-cwv-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Action Bar */
		.dnth-cwv-bar {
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
		@media (max-width: 640px) { .dnth-cwv-bar { padding: 12px; border-radius: 14px; } }
		.dnth-cwv-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
		@media (max-width: 640px) { .dnth-cwv-actions { width: 100%; } }
		.dnth-cwv-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 13px;
			min-height: 38px;
			border-radius: 10px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) { .dnth-cwv-btn { flex: 1 1 calc(50% - 4px); text-align: center; } }
		.dnth-cwv-btn:hover,
		.dnth-cwv-btn:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-cwv-btn.is-primary {
			background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(15, 23, 42, 0.16);
		}
		.dnth-cwv-btn.is-primary:hover {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
		}
		.dnth-cwv-btn.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }

		/* Metric Cards */
		.dnth-cwv-metrics {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 14px;
			margin-bottom: 22px;
		}
		@media (max-width: 860px) { .dnth-cwv-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; } }
		.dnth-cwv-mcard {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 15px 16px;
			min-width: 0;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
		}
		.dnth-cwv-mcard span {
			display: block;
			font-size: 11px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-bottom: 6px;
		}
		.dnth-cwv-mcard strong {
			display: block;
			font-size: 21px;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			color: #0f172a;
		}
		@media (max-width: 480px) {
			.dnth-cwv-mcard { padding: 12px 13px; }
			.dnth-cwv-mcard strong { font-size: 17px; }
		}

		/* Two-Column Grid */
		.dnth-cwv-grid {
			display: grid;
			grid-template-columns: 1.05fr 1.15fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-cwv-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-cwv-pane {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-cwv-pane { padding: 15px; border-radius: 16px; } }
		.dnth-cwv-pane h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-cwv-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 380px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.62;
			resize: vertical;
			transition: border-color 0.15s ease, box-shadow 0.15s ease;
		}
		@media (max-width: 640px) { .dnth-cwv-textarea { min-height: 250px; padding: 13px; font-size: 12px; } }
		.dnth-cwv-textarea:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* Findings List */
		.dnth-cwv-findings { display: flex; flex-direction: column; gap: 10px; }
		.dnth-cwv-item {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 13px 15px;
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 12px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-cwv-item-body { min-width: 0; flex: 1 1 auto; }
		.dnth-cwv-item-title { font-size: 13.5px; font-weight: 800; color: #0f172a; margin: 0 0 4px; }
		.dnth-cwv-item-desc { font-size: 12.5px; line-height: 1.55; color: #475569; margin: 0; }
		.dnth-cwv-tag {
			padding: 4px 10px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 800;
			flex-shrink: 0;
			white-space: nowrap;
		}
		.dnth-cwv-tag.is-good { background: #dcfce7; color: #15803d; }
		.dnth-cwv-tag.is-warn { background: #fef3c7; color: #92400e; }
		.dnth-cwv-tag.is-bad { background: #fee2e2; color: #b91c1c; }

		/* SEO & FAQ */
		.dnth-cwv-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-cwv-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-cwv-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-cwv-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-cwv-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-cwv-seo-card p, .dnth-cwv-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-cwv-seo-card p { margin: 0 0 12px; }
		.dnth-cwv-seo-card ol, .dnth-cwv-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-cwv-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-cfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-cfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-cfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-cfaq-item summary {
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
		@media (max-width: 600px) { .dnth-cfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-cfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-cfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-cfaq-q-icon {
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
		.dnth-cfaq-item[open] .dnth-cfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-cfaq-chevron {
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
		.dnth-cfaq-item[open] .dnth-cfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-cfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-cfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-cfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-cfaq-cta-box {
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
		.dnth-cfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-cfaq-cta-btn {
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
		.dnth-cfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Audit HTML markup for DOM weight, nesting depth, render-blocking head scripts, LCP/CLS image attributes, third-party domains, and inline asset bloat in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-cwv-wrap">
		<div class="dnth-container">
			<div class="dnth-cwv-card">
				<div class="dnth-cwv-topbar">
					<div class="dnth-cwv-pills">
						<span class="dnth-cwv-pill"><?php esc_html_e( 'HTML & Speed Audit Pro', 'devnahian' ); ?></span>
						<span class="dnth-cwv-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-cwv-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-cwv-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-cwv-note"><?php esc_html_e( 'DOM • Render-Blocking JS • LCP/CLS Images • 3rd-Party Hosts', 'devnahian' ); ?></span>
				</div>

				<!-- Toolbar -->
				<div class="dnth-cwv-bar">
					<div class="dnth-cwv-actions">
						<button type="button" class="dnth-cwv-btn is-primary" id="dnth-cwv-run-btn"><?php esc_html_e( 'Analyze HTML', 'devnahian' ); ?></button>
						<button type="button" class="dnth-cwv-btn" id="dnth-cwv-upload-btn"><?php esc_html_e( 'Upload .HTML', 'devnahian' ); ?></button>
						<input type="file" id="dnth-cwv-file" accept=".html,.htm,text/html" hidden />
						<button type="button" class="dnth-cwv-btn" id="dnth-cwv-sample-btn"><?php esc_html_e( 'Load Sample HTML', 'devnahian' ); ?></button>
						<button type="button" class="dnth-cwv-btn" id="dnth-cwv-clear-btn"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-cwv-actions">
						<button type="button" class="dnth-cwv-btn" id="dnth-cwv-copy-btn">
							<span id="dnth-cwv-copy-label"><?php esc_html_e( 'Copy Report', 'devnahian' ); ?></span>
						</button>
						<button type="button" class="dnth-cwv-btn" id="dnth-cwv-dl-btn"><?php esc_html_e( '.TXT', 'devnahian' ); ?></button>
						<button type="button" class="dnth-cwv-btn" id="dnth-cwv-dl-json-btn"><?php esc_html_e( '.JSON', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Summary Metrics -->
				<div class="dnth-cwv-metrics">
					<div class="dnth-cwv-mcard">
						<span><?php esc_html_e( 'Markup Health Score', 'devnahian' ); ?></span>
						<strong id="dnth-cwv-score">0 / 100</strong>
					</div>
					<div class="dnth-cwv-mcard">
						<span><?php esc_html_e( 'DOM Elements / Depth', 'devnahian' ); ?></span>
						<strong id="dnth-cwv-dom-cnt">0</strong>
					</div>
					<div class="dnth-cwv-mcard">
						<span><?php esc_html_e( 'HTML / Inline Weight', 'devnahian' ); ?></span>
						<strong id="dnth-cwv-html-kb">0 KB</strong>
					</div>
					<div class="dnth-cwv-mcard">
						<span><?php esc_html_e( 'External JS / CSS / Hosts', 'devnahian' ); ?></span>
						<strong id="dnth-cwv-assets-cnt">0 / 0 / 0</strong>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-cwv-grid">
					<div class="dnth-cwv-pane">
						<h2><?php esc_html_e( 'HTML Source Input', 'devnahian' ); ?></h2>
						<textarea id="dnth-cwv-input" class="dnth-cwv-textarea" aria-label="<?php esc_attr_e( 'HTML source input', 'devnahian' ); ?>"></textarea>
					</div>

					<div class="dnth-cwv-pane">
						<h2><?php esc_html_e( 'Diagnostic Findings', 'devnahian' ); ?></h2>
						<div class="dnth-cwv-findings" id="dnth-cwv-findings"></div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-cwv-seo">
				<div class="dnth-cwv-seo-grid">
					<div class="dnth-cwv-seo-card">
						<h2><?php esc_html_e( 'How to Spot & Fix HTML Page Bloat', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste HTML or Upload a File:', 'devnahian' ); ?></strong> <?php esc_html_e( 'View page source in your browser, copy the HTML, or upload an .html file into the left box.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check DOM, Render-Blocking Scripts & Images:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Review element counts, nesting depth, blocking head scripts, hero image lazy-loading, and third-party external hosts.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Export TXT or JSON & Fix High-Impact Items:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy or download the diagnostic report and tackle render-blocking scripts and images first.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-cwv-seo-card">
						<h2><?php esc_html_e( 'Common Speed Bottlenecks on WordPress Sites', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Render-Blocking Head Scripts:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Scripts inside <head> without defer or async pause HTML parsing and delay First Contentful Paint.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Lazy-Loading the Hero LCP Image:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Adding loading="lazy" to the first above-the-fold image delays LCP discovery; keep hero images eager.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Excessive DOM Depth & Node Count:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Deeply nested wrapper divs slow down style calculation and layout updates on mobile devices.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-cwv-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-cfaq-list" id="dnth-cwv-faq">
						<details class="dnth-cfaq-item" open>
							<summary>
								<span class="dnth-cfaq-q-left">
									<span class="dnth-cfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
									</span>
									<span><?php esc_html_e( 'How does this HTML bloat analyzer help Core Web Vitals?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cfaq-answer">
								<p><?php esc_html_e( 'It inspects your HTML markup locally in the browser to flag heavy DOM counts, deep nesting, render-blocking head scripts, images missing dimensions, and third-party external hosts.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cfaq-item">
							<summary>
								<span class="dnth-cfaq-q-left">
									<span class="dnth-cfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 9h6v6H9z"/></svg>
									</span>
									<span><?php esc_html_e( 'Why should the first hero image avoid loading="lazy"?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cfaq-answer">
								<p><?php esc_html_e( 'Lazy-loading above-the-fold hero images delays browser discovery and can worsen Largest Contentful Paint (LCP). Keep the primary hero image eager and apply loading="lazy" only to below-the-fold images.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cfaq-item">
							<summary>
								<span class="dnth-cfaq-q-left">
									<span class="dnth-cfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
									</span>
									<span><?php esc_html_e( 'Does this tool replace Google PageSpeed Insights or Lighthouse?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cfaq-answer">
								<p><?php esc_html_e( 'No. It gives fast HTML-level structural checks in your browser, while PageSpeed Insights and Search Console measure live network and real-user performance.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cfaq-item">
							<summary>
								<span class="dnth-cfaq-q-left">
									<span class="dnth-cfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Is my pasted HTML code sent to or stored on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cfaq-answer">
								<p><?php esc_html_e( 'No. All HTML parsing and diagnostics happen locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cfaq-item">
							<summary>
								<span class="dnth-cfaq-q-left">
									<span class="dnth-cfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help optimizing a slow WordPress site?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cfaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for WordPress speed optimization, asset cleanup, or custom theme performance work.', 'devnahian' ); ?></p>
								<div class="dnth-cfaq-cta-box">
									<span class="dnth-cfaq-cta-text"><?php esc_html_e( 'Need WordPress speed optimization or a custom tool?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-cfaq-cta-btn">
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

			var inputEl = document.getElementById('dnth-cwv-input');
			var runBtn = document.getElementById('dnth-cwv-run-btn');
			var uploadBtn = document.getElementById('dnth-cwv-upload-btn');
			var fileInput = document.getElementById('dnth-cwv-file');
			var sampleBtn = document.getElementById('dnth-cwv-sample-btn');
			var clearBtn = document.getElementById('dnth-cwv-clear-btn');
			var copyBtn = document.getElementById('dnth-cwv-copy-btn');
			var copyLabel = document.getElementById('dnth-cwv-copy-label');
			var dlBtn = document.getElementById('dnth-cwv-dl-btn');
			var dlJsonBtn = document.getElementById('dnth-cwv-dl-json-btn');

			var scoreEl = document.getElementById('dnth-cwv-score');
			var domCntEl = document.getElementById('dnth-cwv-dom-cnt');
			var htmlKbEl = document.getElementById('dnth-cwv-html-kb');
			var assetsCntEl = document.getElementById('dnth-cwv-assets-cnt');
			var findingsWrap = document.getElementById('dnth-cwv-findings');
			var faqDetails = document.querySelectorAll('#dnth-cwv-faq details.dnth-cfaq-item');

			var latestReportText = '';
			var latestReportJson = '';

			var sampleHtml = [
				'<!DOCTYPE html>',
				'<html lang="en">',
				'<head>',
				'  <title>Sample WordPress Page</title>',
				'  <link rel="stylesheet" href="/wp-content/themes/theme/style.css">',
				'  <script src="/wp-content/plugins/slider/slider.js"><\/script>',
				'</head>',
				'<body>',
				'  <h1>Fast WordPress Engineering Guide</h1>',
				'  <img src="/wp-content/uploads/hero.webp" width="1200" height="630" alt="Hero preview">',
				'  <img src="/wp-content/uploads/gallery-1.webp" alt="Gallery photo">',
				'  <script src="https://cdn.example-analytics.com/tracker.js" defer><\/script>',
				'</body>',
				'</html>'
			].join('\n');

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

			function getMaxDomDepth(rootEl) {
				if (!rootEl) return 0;
				var maxDepth = 0;
				function walk(el, depth) {
					if (depth > maxDepth) maxDepth = depth;
					var children = el.children || [];
					for (var i = 0; i < children.length; i++) {
						walk(children[i], depth + 1);
					}
				}
				walk(rootEl, 1);
				return maxDepth;
			}

			function analyzeMarkup(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var raw = inputEl ? inputEl.value : '';
				if (!raw.trim()) {
					if (scoreEl) scoreEl.textContent = '0 / 100';
					if (domCntEl) domCntEl.textContent = '0';
					if (htmlKbEl) htmlKbEl.textContent = '0 KB';
					if (assetsCntEl) assetsCntEl.textContent = '0 / 0 / 0';
					if (findingsWrap) {
						findingsWrap.innerHTML = '<div class="dnth-cwv-item"><div class="dnth-cwv-item-body"><p class="dnth-cwv-item-title">No HTML to analyze</p><p class="dnth-cwv-item-desc">Paste HTML source code, upload an .html file, or load the sample to run an audit.</p></div><span class="dnth-cwv-tag is-warn">Idle</span></div>';
					}
					latestReportText = '';
					latestReportJson = '';
					return;
				}

				var bytes = new Blob([raw]).size;
				var kbNum = (bytes / 1024).toFixed(1);

				var parser = new DOMParser();
				var doc = parser.parseFromString(raw, 'text/html');
				var allNodes = doc.querySelectorAll('*');
				var domCount = allNodes.length;
				var maxDepth = getMaxDomDepth(doc.body || doc.documentElement);

				var extScriptEls = Array.prototype.slice.call(doc.querySelectorAll('script[src]'));
				var extScripts = extScriptEls.length;
				var blockingHeadScripts = Array.prototype.slice.call(doc.querySelectorAll('head script[src]')).filter(function(s) {
					var typeAttr = (s.getAttribute('type') || '').toLowerCase();
					if (typeAttr === 'module' || typeAttr === 'application/ld+json') return false;
					return !s.hasAttribute('defer') && !s.hasAttribute('async');
				}).length;

				var inlineScriptEls = Array.prototype.slice.call(doc.querySelectorAll('script:not([src])'));
				var inlineStyleEls = Array.prototype.slice.call(doc.querySelectorAll('style'));
				var inlineBytes = 0;
				inlineScriptEls.forEach(function(el) { inlineBytes += (el.textContent || '').length; });
				inlineStyleEls.forEach(function(el) { inlineBytes += (el.textContent || '').length; });
				var inlineKb = (inlineBytes / 1024).toFixed(1);

				var extStyleEls = Array.prototype.slice.call(doc.querySelectorAll('link[rel="stylesheet"]'));
				var extStyles = extStyleEls.length;

				// Detect unique external third-party hosts
				var hostSet = {};
				extScriptEls.concat(extStyleEls).forEach(function(el) {
					var urlAttr = el.getAttribute('src') || el.getAttribute('href') || '';
					if (/^https?:\/\//i.test(urlAttr)) {
						try {
							var h = new URL(urlAttr).hostname;
							if (h) hostSet[h] = true;
						} catch (e) {}
					}
				});
				var externalHosts = Object.keys(hostSet);

				var imgs = Array.prototype.slice.call(doc.querySelectorAll('img'));
				var imgsMissingDims = imgs.filter(function(img) {
					return !img.getAttribute('width') || !img.getAttribute('height');
				}).length;
				var firstImgLazy = (imgs.length > 0 && imgs[0].getAttribute('loading') === 'lazy');
				var imgsNoLazy = imgs.filter(function(img, i) {
					return i > 0 && img.getAttribute('loading') !== 'lazy';
				}).length;
				var h1Count = doc.querySelectorAll('h1').length;

				var score = 100;
				var checks = [];

				if (blockingHeadScripts > 0) {
					score -= Math.min(20, blockingHeadScripts * 8);
					checks.push({
						status: 'bad',
						tag: 'Render-Blocking',
						title: blockingHeadScripts + ' render-blocking <script> in <head>',
						desc: 'Add defer or async to non-critical head scripts so HTML parsing is not blocked.'
					});
				} else {
					checks.push({
						status: 'good',
						tag: 'FCP Good',
						title: 'No render-blocking <head> scripts detected',
						desc: 'External scripts use defer/async or load outside <head>.'
					});
				}

				if (domCount > 1500) {
					score -= 20;
					checks.push({ status: 'bad', tag: 'High DOM', title: domCount + ' DOM elements detected', desc: 'Large DOM trees (1,500+ nodes) slow down layout and style recalculation.' });
				} else if (domCount > 800) {
					score -= 10;
					checks.push({ status: 'warn', tag: 'Moderate', title: domCount + ' DOM elements detected', desc: 'Keep DOM complexity lean as your page grows.' });
				} else {
					checks.push({ status: 'good', tag: 'Good', title: domCount + ' DOM elements (lean structure)', desc: 'Element count is well within lightweight performance guidelines.' });
				}

				if (maxDepth > 24) {
					score -= 10;
					checks.push({ status: 'warn', tag: 'Deep Nesting', title: 'Max DOM nesting depth: ' + maxDepth + ' levels', desc: 'Flatten nested container wrappers where possible to reduce layout overhead.' });
				} else {
					checks.push({ status: 'good', tag: 'Good', title: 'Max DOM nesting depth: ' + maxDepth + ' levels', desc: 'Nesting depth stays within a healthy range.' });
				}

				if (firstImgLazy) {
					score -= 12;
					checks.push({
						status: 'warn',
						tag: 'LCP Risk',
						title: 'First/Hero image uses loading="lazy"',
						desc: 'Remove loading="lazy" from the primary above-the-fold image and consider fetchpriority="high".'
					});
				}

				if (imgsMissingDims > 0) {
					score -= 15;
					checks.push({ status: 'warn', tag: 'CLS Risk', title: imgsMissingDims + ' image(s) missing width or height', desc: 'Add explicit width and height attributes to prevent layout shifts.' });
				} else if (imgs.length > 0) {
					checks.push({ status: 'good', tag: 'CLS Good', title: 'All ' + imgs.length + ' image(s) specify width & height', desc: 'Explicit dimensions help reserve space before images load.' });
				}

				if (imgsNoLazy > 0) {
					score -= 8;
					checks.push({ status: 'warn', tag: 'Tip', title: imgsNoLazy + ' below-the-fold image(s) without loading="lazy"', desc: 'Consider lazy-loading offscreen images to save initial bandwidth.' });
				}

				if (extScripts > 12 || extStyles > 8 || externalHosts.length > 5) {
					score -= 15;
					checks.push({
						status: 'bad',
						tag: 'Asset Bloat',
						title: extScripts + ' JS, ' + extStyles + ' CSS across ' + externalHosts.length + ' external host(s)',
						desc: 'Consolidate or defer unused plugin scripts, stylesheets, and third-party domains.'
					});
				} else {
					checks.push({
						status: 'good',
						tag: 'Assets OK',
						title: extScripts + ' external JS, ' + extStyles + ' CSS (' + inlineKb + ' KB inline code)',
						desc: 'External asset count and inline script/style payload look lightweight.'
					});
				}

				if (h1Count === 1) {
					checks.push({ status: 'good', tag: 'SEO OK', title: 'Single H1 heading found', desc: 'Clear primary heading structure.' });
				} else if (h1Count === 0) {
					score -= 10;
					checks.push({ status: 'warn', tag: 'SEO Tip', title: 'No <h1> tag found', desc: 'Include a clear primary <h1> heading for document structure.' });
				} else {
					score -= 8;
					checks.push({ status: 'warn', tag: 'SEO Tip', title: h1Count + ' <h1> tags found', desc: 'Usually one primary <h1> per page is clearest for structure.' });
				}

				score = Math.max(10, Math.min(100, score));

				if (scoreEl) scoreEl.textContent = score + ' / 100';
				if (domCntEl) domCntEl.textContent = domCount.toLocaleString() + ' / ' + maxDepth + 'd';
				if (htmlKbEl) htmlKbEl.textContent = kbNum + ' / ' + inlineKb + ' KB';
				if (assetsCntEl) assetsCntEl.textContent = extScripts + ' / ' + extStyles + ' / ' + externalHosts.length;

				if (findingsWrap) {
					findingsWrap.innerHTML = checks.map(function(c) {
						var cls = c.status === 'good' ? 'is-good' : (c.status === 'bad' ? 'is-bad' : 'is-warn');
						return '<div class="dnth-cwv-item"><div class="dnth-cwv-item-body"><p class="dnth-cwv-item-title">' + esc(c.title) + '</p><p class="dnth-cwv-item-desc">' + esc(c.desc) + '</p></div><span class="dnth-cwv-tag ' + cls + '">' + esc(c.tag) + '</span></div>';
					}).join('');
				}

				latestReportText = [
					'Core Web Vitals & HTML Bloat Audit Report',
					'Health Score: ' + score + ' / 100',
					'DOM Elements: ' + domCount + ' (Max Depth: ' + maxDepth + ')',
					'HTML Size: ' + kbNum + ' KB (Inline JS/CSS: ' + inlineKb + ' KB)',
					'External JS / CSS / Hosts: ' + extScripts + ' / ' + extStyles + ' / ' + externalHosts.length,
					'Blocking Head Scripts: ' + blockingHeadScripts,
					'',
					'Findings:',
					checks.map(function(c) { return '- [' + c.tag + '] ' + c.title + ': ' + c.desc; }).join('\n')
				].join('\n');

				latestReportJson = JSON.stringify(
					{
						score: score,
						metrics: {
							dom_elements: domCount,
							max_dom_depth: maxDepth,
							html_kb: parseFloat(kbNum),
							inline_kb: parseFloat(inlineKb),
							external_scripts: extScripts,
							blocking_head_scripts: blockingHeadScripts,
							external_stylesheets: extStyles,
							external_hosts: externalHosts,
							images_total: imgs.length,
							images_missing_dimensions: imgsMissingDims,
							first_image_lazy: firstImgLazy,
							h1_count: h1Count
						},
						findings: checks
					},
					null,
					2
				);
			}

			if (runBtn) runBtn.addEventListener('click', function() { analyzeMarkup(true); });
			if (inputEl) inputEl.addEventListener('input', function() { analyzeMarkup(true); });

			if (sampleBtn && inputEl) {
				sampleBtn.addEventListener('click', function() {
					inputEl.value = sampleHtml;
					analyzeMarkup(true);
				});
			}

			if (clearBtn && inputEl) {
				clearBtn.addEventListener('click', function() {
					inputEl.value = '';
					analyzeMarkup(false);
				});
			}

			if (uploadBtn && fileInput) {
				uploadBtn.addEventListener('click', function() { fileInput.click(); });
				fileInput.addEventListener('change', function() {
					var f = fileInput.files && fileInput.files[0];
					if (!f) return;
					var reader = new FileReader();
					reader.onload = function(ev) {
						if (inputEl) inputEl.value = String(ev.target.result || '');
						analyzeMarkup(true);
					};
					reader.readAsText(f);
					fileInput.value = '';
				});
			}

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!latestReportText) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Report';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(latestReportText).then(done).catch(function() {
							var ta = document.createElement('textarea');
							ta.value = latestReportText;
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

			function downloadFile(filename, content, mime) {
				if (!content) return;
				recordToolUsage();
				var blob = new Blob([content + '\n'], { type: mime });
				var u = URL.createObjectURL(blob);
				var a = document.createElement('a');
				a.href = u;
				a.download = filename;
				document.body.appendChild(a);
				a.click();
				document.body.removeChild(a);
				URL.revokeObjectURL(u);
			}

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					downloadFile('html-bloat-audit.txt', latestReportText, 'text/plain;charset=utf-8');
				});
			}

			if (dlJsonBtn) {
				dlJsonBtn.addEventListener('click', function() {
					downloadFile('html-bloat-audit.json', latestReportJson, 'application/json;charset=utf-8');
				});
			}

			if (inputEl && !inputEl.value) {
				inputEl.value = sampleHtml;
			}
			analyzeMarkup(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();