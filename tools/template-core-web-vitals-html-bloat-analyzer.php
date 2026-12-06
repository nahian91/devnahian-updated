<?php
/**
 * Template Name: Tool - Core Web Vitals & PageSpeed HTML Bloat Analyzer
 * Description: Client-side HTML source and Core Web Vitals bloat analyzer inspecting DOM node count, images missing dimensions or lazy loading, render-blocking scripts/styles, H1 structure, and optimization opportunities with live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_cwv_slug   = 'cwv_html_bloat_analyzer';
$dnth_cwv_option = 'dnth_tool_usage_' . $dnth_cwv_slug;
$dnth_cwv_base   = 3760;

if ( false === get_option( $dnth_cwv_option ) ) {
	add_option( $dnth_cwv_option, $dnth_cwv_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_cwv_usage'] ) && '1' === $_POST['dnth_bump_cwv_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_cwv_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_cwv_option, $dnth_cwv_base );
		if ( $current < $dnth_cwv_base ) {
			$current = $dnth_cwv_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_cwv_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Core Web Vitals & PageSpeed HTML Bloat Analyzer', 'devnahian' );
$page_permalink  = get_permalink( $current_page_id );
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
$server_cwv_count  = max( $dnth_cwv_base, (int) get_option( $dnth_cwv_option, $dnth_cwv_base ) );
$cwv_usage_nonce   = wp_create_nonce( 'dnth_cwv_usage_nonce' );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'DeveloperApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'DOM element count and HTML payload weight analyzer',
				'Image width/height and lazy-loading audit for CLS and LCP',
				'External script, stylesheet, and inline style/script bloat detector',
				'Actionable report export and zero server upload privacy',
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
						'text'  => 'It inspects your HTML markup locally in the browser to flag heavy DOM nesting, images missing explicit dimensions or lazy loading, and excess scripts or stylesheets that can slow rendering.',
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
					'name'           => 'Why are explicit width and height attributes on images important?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Defining width and height helps browsers reserve layout space before images finish loading, reducing unexpected layout shifts (CLS).',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is my pasted HTML code sent to or stored on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All HTML parsing and diagnostics happen locally inside your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help optimizing a slow WordPress site?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need WordPress speed optimization, asset cleanup, or custom theme performance work, reach out via the contact page.',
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
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-cwv-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-cwv-card {
				padding: 18px;
			}
		}
		.dnth-cwv-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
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
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #eff6ff;
			border: 1px solid #bfdbfe;
			color: #1d4ed8;
		}
		.dnth-cwv-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-cwv-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-cwv-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Action Bar */
		.dnth-cwv-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px 18px;
			margin-bottom: 22px;
		}
		.dnth-cwv-actions {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-cwv-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 14px;
			border-radius: 10px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-cwv-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-cwv-btn.is-primary {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-cwv-btn.is-primary:hover {
			background: #0284c7;
			border-color: #0284c7;
			color: #ffffff;
		}
		.dnth-cwv-btn.is-copied {
			background: #15803d;
			border-color: #15803d;
			color: #ffffff;
		}

		/* Metric Cards */
		.dnth-cwv-metrics {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 14px;
			margin-bottom: 22px;
		}
		@media (max-width: 860px) {
			.dnth-cwv-metrics {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
		}
		.dnth-cwv-mcard {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 15px 18px;
		}
		.dnth-cwv-mcard span {
			display: block;
			font-size: 11px;
			font-weight: 800;
			text-transform: uppercase;
			color: #64748b;
			margin-bottom: 5px;
		}
		.dnth-cwv-mcard strong {
			display: block;
			font-size: 22px;
			font-weight: 800;
			color: #0f172a;
		}

		/* Two-Column Grid */
		.dnth-cwv-grid {
			display: grid;
			grid-template-columns: 1.05fr 1.15fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-cwv-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-cwv-pane {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-cwv-pane h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cwv-textarea {
			width: 100%;
			min-height: 360px;
			padding: 14px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.6;
			resize: vertical;
		}
		.dnth-cwv-textarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		/* Findings List */
		.dnth-cwv-findings {
			display: flex;
			flex-direction: column;
			gap: 10px;
		}
		.dnth-cwv-item {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 13px;
			padding: 12px 15px;
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 12px;
		}
		.dnth-cwv-item-title {
			font-size: 13.5px;
			font-weight: 800;
			color: #0f172a;
			margin: 0 0 3px;
		}
		.dnth-cwv-item-desc {
			font-size: 12.5px;
			line-height: 1.5;
			color: #475569;
			margin: 0;
		}
		.dnth-cwv-tag {
			padding: 3px 9px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 800;
			flex-shrink: 0;
		}
		.dnth-cwv-tag.is-good {
			background: #dcfce7;
			color: #15803d;
		}
		.dnth-cwv-tag.is-warn {
			background: #fef3c7;
			color: #92400e;
		}
		.dnth-cwv-tag.is-bad {
			background: #fee2e2;
			color: #b91c1c;
		}

		/* SEO & FAQ */
		.dnth-cwv-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-cwv-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-cwv-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-cwv-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cwv-seo-card p,
		.dnth-cwv-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-cwv-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-cwv-seo-card ol,
		.dnth-cwv-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-cwv-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-cfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-cfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-cfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-cfaq-item summary {
			list-style: none;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			padding: 15px 18px;
			font-size: 14.5px;
			font-weight: 800;
			color: #0f172a;
			cursor: pointer;
			user-select: none;
		}
		.dnth-cfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-cfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-cfaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #eff6ff;
			color: #1d4ed8;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-cfaq-item[open] .dnth-cfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-cfaq-chevron {
			width: 28px;
			height: 28px;
			border-radius: 8px;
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
		.dnth-cfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-cfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-cfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-cfaq-cta-box {
			margin-top: 14px;
			padding: 15px 18px;
			border-radius: 12px;
			background: linear-gradient(135deg, #f0f9ff 0%, #eff6ff 100%);
			border: 1px solid #bae6fd;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
		}
		.dnth-cfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-cfaq-cta-btn {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			padding: 9px 16px;
			border-radius: 10px;
			background: #0284c7;
			color: #ffffff;
			font-size: 13px;
			font-weight: 700;
			text-decoration: none;
			transition: background 0.16s ease, transform 0.16s ease;
		}
		.dnth-cfaq-cta-btn:hover {
			background: #0369a1;
			color: #ffffff;
			transform: translateY(-1px);
		}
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
			<p><?php esc_html_e( 'Audit HTML markup for DOM weight, image dimensions/lazy-loading, external script/style bloat, and heading structure in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-cwv-wrap">
		<div class="dnth-container">
			<div class="dnth-cwv-card">
				<div class="dnth-cwv-topbar">
					<div class="dnth-cwv-pills">
						<span class="dnth-cwv-pill"><?php esc_html_e( 'HTML & Speed Audit', 'devnahian' ); ?></span>
						<span class="dnth-cwv-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-cwv-pill is-green" title="<?php esc_attr_e( 'Total HTML bloat audits run', 'devnahian' ); ?>">
							<span class="dnth-cwv-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-cwv-usage-num"><?php echo esc_html( number_format_i18n( $server_cwv_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-cwv-note"><?php esc_html_e( 'Paste HTML source or upload an .html file', 'devnahian' ); ?></span>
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
							<span id="dnth-cwv-copy-label"><?php esc_html_e( 'Copy Audit Report', 'devnahian' ); ?></span>
						</button>
						<button type="button" class="dnth-cwv-btn" id="dnth-cwv-dl-btn"><?php esc_html_e( 'Download .TXT', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Summary Metrics -->
				<div class="dnth-cwv-metrics">
					<div class="dnth-cwv-mcard">
						<span><?php esc_html_e( 'Markup Health Score', 'devnahian' ); ?></span>
						<strong id="dnth-cwv-score">0 / 100</strong>
					</div>
					<div class="dnth-cwv-mcard">
						<span><?php esc_html_e( 'DOM Elements', 'devnahian' ); ?></span>
						<strong id="dnth-cwv-dom-cnt">0</strong>
					</div>
					<div class="dnth-cwv-mcard">
						<span><?php esc_html_e( 'HTML Size', 'devnahian' ); ?></span>
						<strong id="dnth-cwv-html-kb">0 KB</strong>
					</div>
					<div class="dnth-cwv-mcard">
						<span><?php esc_html_e( 'External JS / CSS', 'devnahian' ); ?></span>
						<strong id="dnth-cwv-assets-cnt">0 / 0</strong>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-cwv-grid">
					<div class="dnth-cwv-pane">
						<h2><?php esc_html_e( 'HTML Source Input', 'devnahian' ); ?></h2>
						<textarea id="dnth-cwv-input" class="dnth-cwv-textarea" aria-label="<?php esc_attr_e( 'HTML source input', 'devnahian' ); ?>"><!DOCTYPE html>
<html lang="en">
<head>
  <title>Sample WordPress Page</title>
  <link rel="stylesheet" href="/wp-content/themes/theme/style.css">
  <script src="/wp-content/plugins/slider/slider.js"></script>
</head>
<body>
  <h1>Fast WordPress Engineering Guide</h1>
  <img src="/wp-content/uploads/hero.webp" width="1200" height="630" alt="Hero preview">
  <img src="/wp-content/uploads/gallery-1.webp" alt="Gallery photo">
  <script src="/wp-content/plugins/popup/popup.js"></script>
</body>
</html></textarea>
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
							<li><strong><?php esc_html_e( 'Check DOM, Images & Scripts:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Review element counts, images missing width/height or lazy loading, and external script or stylesheet loads.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Export & Fix High-Impact Items:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy or download the diagnostic report and tackle images and heavy scripts first.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-cwv-seo-card">
						<h2><?php esc_html_e( 'Common Speed Bottlenecks on WordPress Sites', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Unnecessary Plugin Scripts Sitewide:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Slider, form, or popup assets loading on pages where they are not used add extra network requests and parsing work.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Missing Image Dimensions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Omitting width and height attributes can cause layout shifts as images load.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'It inspects your HTML markup locally in the browser to flag heavy DOM counts, images missing dimensions or lazy loading, and excess scripts or stylesheets.', 'devnahian' ); ?></p>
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
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 9h6v6H9z"/></svg>
									</span>
									<span><?php esc_html_e( 'Why are explicit width and height attributes on images important?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cfaq-answer">
								<p><?php esc_html_e( 'Defining width and height helps browsers reserve layout space before images finish loading, reducing layout shifts (CLS).', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'No. All HTML parsing and diagnostics happen locally inside your browser.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'Yes. If you need WordPress speed optimization, asset cleanup, or custom theme performance work, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-cfaq-cta-box">
									<span class="dnth-cfaq-cta-text"><?php esc_html_e( 'Need WordPress speed optimization or a custom tool?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-faq-cta-btn">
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
			var inputEl = document.getElementById('dnth-cwv-input');
			var runBtn = document.getElementById('dnth-cwv-run-btn');
			var uploadBtn = document.getElementById('dnth-cwv-upload-btn');
			var fileInput = document.getElementById('dnth-cwv-file');
			var sampleBtn = document.getElementById('dnth-cwv-sample-btn');
			var clearBtn = document.getElementById('dnth-cwv-clear-btn');
			var copyBtn = document.getElementById('dnth-cwv-copy-btn');
			var copyLabel = document.getElementById('dnth-cwv-copy-label');
			var dlBtn = document.getElementById('dnth-cwv-dl-btn');

			var scoreEl = document.getElementById('dnth-cwv-score');
			var domCntEl = document.getElementById('dnth-cwv-dom-cnt');
			var htmlKbEl = document.getElementById('dnth-cwv-html-kb');
			var assetsCntEl = document.getElementById('dnth-cwv-assets-cnt');
			var findingsWrap = document.getElementById('dnth-cwv-findings');
			var usageNumEl = document.getElementById('dnth-cwv-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-cwv-faq details.dnth-cfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $cwv_usage_nonce ); ?>;
			var latestReportText = '';

			var sampleHtml = '<!DOCTYPE html>\n<html lang="en">\n<head>\n  <title>Sample WordPress Page</title>\n  <link rel="stylesheet" href="/wp-content/themes/theme/style.css">\n  <script src="/wp-content/plugins/slider/slider.js"><\/script>\n</head>\n<body>\n  <h1>Fast WordPress Engineering Guide</h1>\n  <img src="/wp-content/uploads/hero.webp" width="1200" height="630" alt="Hero preview">\n  <img src="/wp-content/uploads/gallery-1.webp" alt="Gallery photo">\n  <script src="/wp-content/plugins/popup/popup.js"><\/script>\n</body>\n</html>';

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_cwv_usage', '1');
				fd.append('nonce', trackNonce);
				fd.append('added', '1');
				fetch(trackUrl, {
					method: 'POST',
					credentials: 'same-origin',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					body: fd.toString()
				}).then(function(r) { return r.json(); }).then(function(d) {
					if (d && d.success && d.data && typeof d.data.total === 'number' && usageNumEl) {
						usageNumEl.textContent = d.data.total.toLocaleString() + '+';
					}
				}).catch(function() {});
			}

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

			function analyzeMarkup(isUserAction) {
				var raw = inputEl ? inputEl.value : '';
				if (!raw.trim()) {
					if (scoreEl) scoreEl.textContent = '0 / 100';
					if (domCntEl) domCntEl.textContent = '0';
					if (htmlKbEl) htmlKbEl.textContent = '0 KB';
					if (assetsCntEl) assetsCntEl.textContent = '0 / 0';
					if (findingsWrap) findingsWrap.innerHTML = '<div class="dnth-cwv-item"><div><p class="dnth-cwv-item-title">No HTML to analyze</p><p class="dnth-cwv-item-desc">Paste HTML source code or load the sample to run an audit.</p></div><span class="dnth-cwv-tag is-warn">Idle</span></div>';
					latestReportText = '';
					return;
				}

				if (isUserAction) bumpUsage();

				var bytes = new Blob([raw]).size;
				var kb = (bytes / 1024).toFixed(1) + ' KB';

				var parser = new DOMParser();
				var doc = parser.parseFromString(raw, 'text/html');
				var allNodes = doc.querySelectorAll('*');
				var domCount = allNodes.length;

				var extScripts = doc.querySelectorAll('script[src]').length;
				var extStyles = doc.querySelectorAll('link[rel="stylesheet"]').length;
				var imgs = Array.prototype.slice.call(doc.querySelectorAll('img'));
				var imgsMissingDims = imgs.filter(function(img) {
					return !img.getAttribute('width') || !img.getAttribute('height');
				}).length;
				var imgsNoLazy = imgs.filter(function(img, i) {
					return i > 0 && img.getAttribute('loading') !== 'lazy';
				}).length;
				var h1Count = doc.querySelectorAll('h1').length;

				var score = 100;
				var checks = [];

				if (domCount > 1500) {
					score -= 20;
					checks.push({ status: 'bad', tag: 'High DOM', title: domCount + ' DOM elements detected', desc: 'Large DOM trees (1,500+ nodes) slow down layout and style recalculation.' });
				} else if (domCount > 800) {
					score -= 10;
					checks.push({ status: 'warn', tag: 'Moderate', title: domCount + ' DOM elements detected', desc: 'Keep DOM complexity lean as your page grows.' });
				} else {
					checks.push({ status: 'good', tag: 'Good', title: domCount + ' DOM elements (lean structure)', desc: 'Element count is well within lightweight performance guidelines.' });
				}

				if (imgsMissingDims > 0) {
					score -= 15;
					checks.push({ status: 'warn', tag: 'CLS Risk', title: imgsMissingDims + ' image(s) missing width or height', desc: 'Add explicit width and height attributes to prevent layout shifts.' });
				} else if (imgs.length > 0) {
					checks.push({ status: 'good', tag: 'Good', title: 'All ' + imgs.length + ' image(s) specify width & height', desc: 'Explicit dimensions help reserve space before images load.' });
				}

				if (imgsNoLazy > 0) {
					score -= 10;
					checks.push({ status: 'warn', tag: 'Tip', title: imgsNoLazy + ' below-the-fold image(s) without loading="lazy"', desc: 'Consider lazy-loading non-hero images to save initial bandwidth.' });
				}

				if (extScripts > 12 || extStyles > 8) {
					score -= 15;
					checks.push({ status: 'bad', tag: 'Bloat', title: extScripts + ' scripts & ' + extStyles + ' stylesheets linked', desc: 'Consolidate or defer unused plugin scripts and stylesheets.' });
				} else {
					checks.push({ status: 'good', tag: 'Good', title: extScripts + ' external JS & ' + extStyles + ' CSS files', desc: 'External asset count looks reasonable.' });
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
				if (domCntEl) domCntEl.textContent = domCount.toLocaleString();
				if (htmlKbEl) htmlKbEl.textContent = kb;
				if (assetsCntEl) assetsCntEl.textContent = extScripts + ' / ' + extStyles;

				if (findingsWrap) {
					findingsWrap.innerHTML = checks.map(function(c) {
						var cls = c.status === 'good' ? 'is-good' : (c.status === 'bad' ? 'is-bad' : 'is-warn');
						return '<div class="dnth-cwv-item"><div><p class="dnth-cwv-item-title">' + esc(c.title) + '</p><p class="dnth-cwv-item-desc">' + esc(c.desc) + '</p></div><span class="dnth-cwv-tag ' + cls + '">' + esc(c.tag) + '</span></div>';
					}).join('');
				}

				latestReportText = [
					'Core Web Vitals & HTML Bloat Audit Report',
					'Health Score: ' + score + ' / 100',
					'DOM Elements: ' + domCount,
					'HTML Size: ' + kb,
					'External JS / CSS: ' + extScripts + ' / ' + extStyles,
					'',
					'Findings:',
					checks.map(function(c) { return '- [' + c.tag + '] ' + c.title + ': ' + c.desc; }).join('\n')
				].join('\n');
			}

			if (runBtn) runBtn.addEventListener('click', function() { analyzeMarkup(true); });
			if (inputEl) inputEl.addEventListener('input', function() { analyzeMarkup(false); });

			if (sampleBtn && inputEl) {
				sampleBtn.addEventListener('click', function() {
					inputEl.value = sampleHtml;
					analyzeMarkup(false);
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
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Audit Report';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(latestReportText).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					if (!latestReportText) return;
					bumpUsage();
					var blob = new Blob([latestReportText], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'html-bloat-audit.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			analyzeMarkup(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();