<?php
/**
 * Template Name: Tool - SVG Optimizer, Minifier & React/JSX Converter
 * Description: Client-side SVG optimizer, minifier, live multi-background previewer, and React JSX / CSS Data-URI converter with currentColor toggle, size savings stats, local auto-save, one-click copy, download, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'SVG Optimizer, Minifier & React/JSX Converter', 'devnahian' );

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
			'description'         => 'Free online SVG Optimizer, Minifier & React/JSX Converter. Clean SVG markup, check byte savings on grid/light/dark surfaces, and convert to React JSX or CSS Data-URI locally in your browser with zero server upload.',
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
				'SVG cleanup removing comments, XML prolog, and editor metadata',
				'Live SVG visual preview on checkerboard, light, or dark surfaces with byte savings indicator',
				'React JSX component and CSS background Data-URI export',
				'Local auto-save and zero server upload browser-only developer utility',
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
					'name'           => 'How does this SVG optimizer reduce file size?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It strips XML declarations, comments, redundant whitespace, and non-essential editor attributes locally in your browser while preserving vector paths and viewBox proportions.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why convert SVG attributes for React JSX?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'React JSX uses camelCase attributes such as strokeWidth, fillRule, and clipPath instead of hyphenated HTML/SVG attributes to avoid warnings and syntax issues.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'When is CSS Data-URI SVG output useful?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Embedding a small, clean SVG as a CSS background-image data URI reduces extra icon image requests in stylesheets.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is my SVG code sent to or stored on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All optimization, auto-save, previewing, and code conversion run locally in your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom frontend components or WordPress tools?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress UI components, clean frontend code, or tailored browser utilities, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-svg-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-svg-wrap { padding: 20px 0 68px; } }
		.dnth-svg-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-svg-card { padding: 16px; border-radius: 20px; } }
		.dnth-svg-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-svg-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-svg-pill {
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
		.dnth-svg-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-svg-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-svg-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-svg-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Toolbar */
		.dnth-svg-bar {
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
		@media (max-width: 640px) { .dnth-svg-bar { padding: 12px; border-radius: 14px; } }
		.dnth-svg-modes { display: flex; gap: 8px; flex-wrap: wrap; width: 100%; }
		@media (min-width: 680px) { .dnth-svg-modes { width: auto; } }
		.dnth-svg-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 8px 16px;
			min-height: 40px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) {
			.dnth-svg-mode-btn {
				flex: 1 1 auto;
				text-align: center;
				padding: 8px 12px;
			}
		}
		.dnth-svg-mode-btn:hover,
		.dnth-svg-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-svg-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}
		.dnth-svg-opts { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
		.dnth-svg-check {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			font-size: 12.5px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
		}
		.dnth-svg-check input {
			accent-color: #0284c7;
			width: 16px;
			height: 16px;
			flex-shrink: 0;
			cursor: pointer;
		}

		/* Grid */
		.dnth-svg-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 22px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-svg-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-svg-pane {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-svg-pane { padding: 15px; border-radius: 16px; } }
		.dnth-svg-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-svg-pane-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-svg-mini-btns { display: flex; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-svg-mini-btns { width: 100%; } }
		.dnth-svg-mini-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 12px;
			min-height: 36px;
			border-radius: 9px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-svg-mini-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-svg-mini-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-svg-mini-btn.is-dark {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
		}
		.dnth-svg-mini-btn.is-dark:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); border-color: #0f172a; color: #ffffff; }
		.dnth-svg-mini-btn.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }

		.dnth-svg-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 315px;
			padding: 14px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.62;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-svg-textarea { min-height: 220px; padding: 13px; font-size: 11.8px; } }
		.dnth-svg-textarea:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		.dnth-svg-prev-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-svg-prev-lbl {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
		}
		.dnth-svg-bg-swatches { display: inline-flex; gap: 5px; }
		.dnth-svg-bg-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #475569;
			padding: 3px 9px;
			min-height: 28px;
			border-radius: 7px;
			font-size: 11px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-svg-bg-btn.is-active {
			border-color: #0284c7;
			background: #e0f2fe;
			color: #0369a1;
		}
		.dnth-svg-preview-box {
			background: repeating-conic-gradient(#e2e8f0 0% 25%, #ffffff 0% 50%) 50% / 16px 16px;
			border: 1px solid #cbd5e1;
			border-radius: 14px;
			min-height: 150px;
			padding: 18px;
			display: flex;
			align-items: center;
			justify-content: center;
			overflow: hidden;
			color: #0f172a;
			transition: background 0.15s ease, color 0.15s ease;
		}
		.dnth-svg-preview-box.is-light { background: #ffffff; color: #0f172a; }
		.dnth-svg-preview-box.is-dark { background: #0f172a; color: #f8fafc; }
		.dnth-svg-preview-box svg { max-width: 112px; max-height: 112px; width: auto; height: auto; }

		.dnth-svg-foot {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-svg-saved-badge {
			padding: 4px 10px;
			border-radius: 999px;
			background: #dcfce7;
			color: #15803d;
			font-size: 11.5px;
			font-weight: 800;
		}

		/* SEO & FAQ */
		.dnth-svg-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-svg-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-svg-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-svg-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-svg-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-svg-seo-card p, .dnth-svg-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-svg-seo-card p { margin: 0 0 12px; }
		.dnth-svg-seo-card ol, .dnth-svg-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-svg-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-sfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-sfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-sfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-sfaq-item summary {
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
		@media (max-width: 600px) { .dnth-sfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-sfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-sfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-sfaq-q-icon {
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
		.dnth-sfaq-item[open] .dnth-sfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-sfaq-chevron {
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
		.dnth-sfaq-item[open] .dnth-sfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-sfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-sfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-sfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-sfaq-cta-box {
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
		.dnth-sfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-sfaq-cta-btn {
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
		.dnth-sfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Clean SVG markup, shrink byte size, preview live graphics, and convert to React JSX or CSS Data-URI locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-svg-wrap">
		<div class="dnth-container">
			<div class="dnth-svg-card">
				<div class="dnth-svg-topbar">
					<div class="dnth-svg-pills">
						<span class="dnth-svg-pill"><?php esc_html_e( 'SVG & JSX Studio Pro', 'devnahian' ); ?></span>
						<span class="dnth-svg-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-svg-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-svg-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-svg-note"><?php esc_html_e( 'Strips bloat, converts JSX & auto-saves locally', 'devnahian' ); ?></span>
				</div>

				<!-- Toolbar -->
				<div class="dnth-svg-bar">
					<div class="dnth-svg-modes" role="group" aria-label="<?php esc_attr_e( 'Output mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-svg-mode-btn is-active" data-smode="svg"><?php esc_html_e( 'Clean SVG', 'devnahian' ); ?></button>
						<button type="button" class="dnth-svg-mode-btn" data-smode="jsx"><?php esc_html_e( 'React JSX', 'devnahian' ); ?></button>
						<button type="button" class="dnth-svg-mode-btn" data-smode="uri"><?php esc_html_e( 'CSS Data-URI', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-svg-opts">
						<label class="dnth-svg-check">
							<input type="checkbox" id="dnth-svg-minify" />
							<span><?php esc_html_e( 'Minify Whitespace', 'devnahian' ); ?></span>
						</label>
						<label class="dnth-svg-check">
							<input type="checkbox" id="dnth-svg-strip-dims" />
							<span><?php esc_html_e( 'Remove fixed width/height', 'devnahian' ); ?></span>
						</label>
						<label class="dnth-svg-check">
							<input type="checkbox" id="dnth-svg-current-color" />
							<span><?php esc_html_e( 'Use currentColor', 'devnahian' ); ?></span>
						</label>
					</div>
				</div>

				<!-- Grid -->
				<div class="dnth-svg-grid">
					<div class="dnth-svg-pane">
						<div class="dnth-svg-pane-head">
							<h2><?php esc_html_e( 'Source SVG', 'devnahian' ); ?></h2>
							<div class="dnth-svg-mini-btns">
								<button type="button" class="dnth-svg-mini-btn" id="dnth-svg-upload-btn"><?php esc_html_e( 'Upload .SVG', 'devnahian' ); ?></button>
								<input type="file" id="dnth-svg-file" accept=".svg,image/svg+xml" hidden />
								<button type="button" class="dnth-svg-mini-btn" id="dnth-svg-sample-btn"><?php esc_html_e( 'Sample', 'devnahian' ); ?></button>
								<button type="button" class="dnth-svg-mini-btn" id="dnth-svg-clear-btn"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
							</div>
						</div>
						<textarea id="dnth-svg-input" class="dnth-svg-textarea" aria-label="<?php esc_attr_e( 'Source SVG code', 'devnahian' ); ?>"><?php echo esc_textarea( "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<!-- Generator: Design Tool -->\n<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"64\" height=\"64\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"#0284c7\" stroke-width=\"2\">\n  <circle cx=\"12\" cy=\"12\" r=\"9\" />\n  <path d=\"M9 12l2 2 4-4\" />\n</svg>" ); ?></textarea>
					</div>

					<div class="dnth-svg-pane">
						<div class="dnth-svg-pane-head">
							<h2 id="dnth-svg-out-title"><?php esc_html_e( 'Optimized SVG & Preview', 'devnahian' ); ?></h2>
							<div class="dnth-svg-mini-btns">
								<button type="button" class="dnth-svg-mini-btn" id="dnth-svg-dl-btn"><?php esc_html_e( 'Download', 'devnahian' ); ?></button>
								<button type="button" class="dnth-svg-mini-btn is-dark" id="dnth-svg-copy-btn">
									<span id="dnth-svg-copy-label"><?php esc_html_e( 'Copy Code', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>

						<div class="dnth-svg-prev-bar">
							<span class="dnth-svg-prev-lbl"><?php esc_html_e( 'Live Preview Surface', 'devnahian' ); ?></span>
							<div class="dnth-svg-bg-swatches" role="group" aria-label="<?php esc_attr_e( 'Preview background', 'devnahian' ); ?>">
								<button type="button" class="dnth-svg-bg-btn is-active" data-pbg="grid"><?php esc_html_e( 'Grid', 'devnahian' ); ?></button>
								<button type="button" class="dnth-svg-bg-btn" data-pbg="light"><?php esc_html_e( 'Light', 'devnahian' ); ?></button>
								<button type="button" class="dnth-svg-bg-btn" data-pbg="dark"><?php esc_html_e( 'Dark', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-svg-preview-box" id="dnth-svg-preview"></div>

						<textarea id="dnth-svg-output" class="dnth-svg-textarea" style="min-height:175px;" aria-label="<?php esc_attr_e( 'Converted SVG output', 'devnahian' ); ?>"></textarea>

						<div class="dnth-svg-foot">
							<span id="dnth-svg-size-info">0 B &rarr; 0 B</span>
							<span class="dnth-svg-saved-badge" id="dnth-svg-saved-badge">0% smaller</span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-svg-seo">
				<div class="dnth-svg-seo-grid">
					<div class="dnth-svg-seo-card">
						<h2><?php esc_html_e( 'How to Optimize SVGs & Convert to JSX', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste or Upload an SVG:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Drop or paste your SVG markup into the left editor.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Choose Output Format & Options:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select Clean SVG, React JSX, or CSS Data-URI, and toggle whitespace minification, width/height removal, or currentColor.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Preview, Copy & Download:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Verify the live visual render across surfaces, check byte savings, and copy or download the result.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-svg-seo-card">
						<h2><?php esc_html_e( 'Tips for Clean, Scalable Vector Graphics', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep viewBox Intact:', 'devnahian' ); ?></strong> <?php esc_html_e( 'A clean viewBox ensures the vector scales smoothly across cards, icons, and responsive layouts.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Strip Editor Clutter:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Removing XML headers, comments, and editor metadata keeps markup lean.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test JSX Attributes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'When using SVG in React components, camelCase attributes help avoid console warnings.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-svg-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-sfaq-list" id="dnth-svg-faq">
						<details class="dnth-sfaq-item" open>
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
									</span>
									<span><?php esc_html_e( 'How does this SVG optimizer reduce file size?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'It strips XML declarations, comments, redundant whitespace, and non-essential editor attributes locally in your browser.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Why convert SVG attributes for React JSX?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'React JSX uses camelCase attributes such as strokeWidth and fillRule instead of hyphenated names.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 9h6v6H9z"/></svg>
									</span>
									<span><?php esc_html_e( 'When is CSS Data-URI SVG output useful?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'Small, clean SVGs can be embedded in CSS background-image data URIs to avoid extra icon requests.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Is my SVG code sent to or stored on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'No. Everything runs locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom frontend components or WordPress tools?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress UI components, clean frontend code, or tailored browser utilities, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-sfaq-cta-box">
									<span class="dnth-sfaq-cta-text"><?php esc_html_e( 'Need custom WordPress UI components or a tailored tool?', 'devnahian' ); ?></span>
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

			var inputEl = document.getElementById('dnth-svg-input');
			var outputEl = document.getElementById('dnth-svg-output');
			var previewBox = document.getElementById('dnth-svg-preview');
			var outTitle = document.getElementById('dnth-svg-out-title');
			var modeBtns = document.querySelectorAll('.dnth-svg-mode-btn');
			var bgBtns = document.querySelectorAll('.dnth-svg-bg-btn');
			var minifyCheck = document.getElementById('dnth-svg-minify');
			var stripDimsCheck = document.getElementById('dnth-svg-strip-dims');
			var curColorCheck = document.getElementById('dnth-svg-current-color');
			var uploadBtn = document.getElementById('dnth-svg-upload-btn');
			var fileInput = document.getElementById('dnth-svg-file');
			var sampleBtn = document.getElementById('dnth-svg-sample-btn');
			var clearBtn = document.getElementById('dnth-svg-clear-btn');
			var copyBtn = document.getElementById('dnth-svg-copy-btn');
			var copyLabel = document.getElementById('dnth-svg-copy-label');
			var dlBtn = document.getElementById('dnth-svg-dl-btn');
			var sizeInfoEl = document.getElementById('dnth-svg-size-info');
			var savedBadgeEl = document.getElementById('dnth-svg-saved-badge');
			var faqDetails = document.querySelectorAll('#dnth-svg-faq details.dnth-sfaq-item');

			var draftKey = 'dnth_svg_optimizer_v1';
			var sampleSvg = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<!-- Generator: Design Tool -->\n<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"64\" height=\"64\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"#0284c7\" stroke-width=\"2\">\n  <circle cx=\"12\" cy=\"12\" r=\"9\" />\n  <path d=\"M9 12l2 2 4-4\" />\n</svg>";
			var currentMode = 'svg';
			var currentBg = 'grid';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function saveLocalState() {
				try {
					localStorage.setItem(draftKey, JSON.stringify({
						svg: inputEl ? inputEl.value : '',
						mode: currentMode,
						bg: currentBg,
						minify: !!(minifyCheck && minifyCheck.checked),
						stripDims: !!(stripDimsCheck && stripDimsCheck.checked),
						curColor: !!(curColorCheck && curColorCheck.checked)
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(draftKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (inputEl && typeof st.svg === 'string') inputEl.value = st.svg;
					if (typeof st.mode === 'string') currentMode = st.mode;
					if (typeof st.bg === 'string') currentBg = st.bg;
					if (minifyCheck && typeof st.minify === 'boolean') minifyCheck.checked = st.minify;
					if (stripDimsCheck && typeof st.stripDims === 'boolean') stripDimsCheck.checked = st.stripDims;
					if (curColorCheck && typeof st.curColor === 'boolean') curColorCheck.checked = st.curColor;
				} catch (e) {}
			}

			function syncUiControls() {
				modeBtns.forEach(function(b) {
					b.classList.toggle('is-active', (b.getAttribute('data-smode') || 'svg') === currentMode);
				});
				bgBtns.forEach(function(b) {
					b.classList.toggle('is-active', (b.getAttribute('data-pbg') || 'grid') === currentBg);
				});
				if (previewBox) {
					previewBox.classList.remove('is-light', 'is-dark');
					if (currentBg === 'light') previewBox.classList.add('is-light');
					if (currentBg === 'dark') previewBox.classList.add('is-dark');
				}
			}

			function sanitizePreviewSvg(svgStr) {
				return String(svgStr || '')
					.replace(/<script[\s\S]*?<\/script>/gi, '')
					.replace(/\son[a-z]+\s*=\s*("[^"]*"|'[^']*'|[^\s>]+)/gi, '');
			}

			function cleanSvgString(raw) {
				var s = String(raw || '')
					.replace(/<\?xml[\s\S]*?\?>/gi, '')
					.replace(/<!DOCTYPE[\s\S]*?>/gi, '')
					.replace(/<!--[\s\S]*?-->/g, '')
					.replace(/\s+data-[a-z0-9-]+="[^"]*"/gi, '')
					.trim();

				if (stripDimsCheck && stripDimsCheck.checked) {
					s = s.replace(/<svg\b([^>]*)>/i, function(_, attrs) {
						var cleanedAttrs = attrs.replace(/\s+(width|height)=["'][^"']*["']/gi, '');
						return '<svg' + cleanedAttrs + '>';
					});
				}

				if (curColorCheck && curColorCheck.checked) {
					s = s.replace(/\b(stroke|fill)=["'](?!none|transparent|currentColor)[^"']*["']/gi, '$1="currentColor"');
				}

				if (minifyCheck && minifyCheck.checked) {
					s = s.replace(/>\s+</g, '><').replace(/\s{2,}/g, ' ').trim();
				}
				return s;
			}

			function toJsx(svgStr) {
				var converted = svgStr.replace(/<([a-zA-Z0-9:-]+)([^>]*)>/g, function(_, tag, attrs) {
					var newAttrs = attrs.replace(/\b([a-z]+[:\-][a-z0-9-]+)\s*=/gi, function(__, attr) {
						var parts = attr.toLowerCase().split(/[:\-]/);
						var camel = parts[0] + parts.slice(1).map(function(p) {
							return p.charAt(0).toUpperCase() + p.slice(1);
						}).join('');
						return camel + '=';
					});
					newAttrs = newAttrs.replace(/\bclass=/gi, 'className=');
					newAttrs = newAttrs.replace(/\btabindex=/gi, 'tabIndex=');
					return '<' + tag + newAttrs + '>';
				});
				return converted.replace(/<svg\b([^>]*)>/i, '<svg$1 {...props}>');
			}

			function toCssUri(svgStr) {
				var compact = svgStr.replace(/>\s+</g, '><').replace(/\s{2,}/g, ' ').trim();
				var encoded = encodeURIComponent(compact)
					.replace(/'/g, '%27')
					.replace(/\(/g, '%28')
					.replace(/\)/g, '%29');
				return 'background-image: url("data:image/svg+xml,' + encoded + '");';
			}

			function updateSvgTool(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var raw = inputEl ? inputEl.value : '';
				var cleaned = cleanSvgString(raw);

				if (previewBox) {
					var safeSvg = sanitizePreviewSvg(cleaned);
					previewBox.innerHTML = safeSvg && /<svg[\s\S]*<\/svg>/i.test(safeSvg)
						? safeSvg
						: '<span style="color:#64748b;font-size:12.5px;font-weight:700;">Paste or upload valid &lt;svg&gt; markup to preview</span>';
				}

				var finalOut = cleaned;
				if (currentMode === 'jsx') {
					finalOut = 'export function IconSvg(props) {\n  return (\n    ' + toJsx(cleaned).replace(/\n/g, '\n    ') + '\n  );\n}';
					if (outTitle) outTitle.textContent = 'React JSX Component';
				} else if (currentMode === 'uri') {
					finalOut = toCssUri(cleaned);
					if (outTitle) outTitle.textContent = 'CSS Data-URI';
				} else {
					if (outTitle) outTitle.textContent = 'Optimized SVG & Preview';
				}

				if (outputEl) outputEl.value = finalOut;

				var inBytes = new Blob([raw]).size;
				var outBytes = new Blob([currentMode === 'svg' ? cleaned : finalOut]).size;
				if (sizeInfoEl) sizeInfoEl.textContent = inBytes + ' B \u2192 ' + outBytes + ' B';
				if (savedBadgeEl) {
					if (inBytes > 0 && outBytes < inBytes) {
						var pct = Math.round(((inBytes - outBytes) / inBytes) * 100);
						savedBadgeEl.textContent = '-' + pct + '% smaller';
					} else {
						savedBadgeEl.textContent = 'Ready';
					}
				}

				saveLocalState();
			}

			loadLocalState();
			syncUiControls();

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentMode = btn.getAttribute('data-smode') || 'svg';
					syncUiControls();
					updateSvgTool(true);
				});
			});

			bgBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentBg = btn.getAttribute('data-pbg') || 'grid';
					syncUiControls();
					saveLocalState();
				});
			});

			[inputEl, minifyCheck, stripDimsCheck, curColorCheck].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.type === 'checkbox' ? 'change' : 'input', function() { updateSvgTool(true); });
			});

			if (uploadBtn && fileInput) {
				uploadBtn.addEventListener('click', function() { fileInput.click(); });
				fileInput.addEventListener('change', function() {
					var f = fileInput.files && fileInput.files[0];
					if (!f) return;
					var r = new FileReader();
					r.onload = function(ev) {
						if (inputEl) inputEl.value = String(ev.target.result || '');
						updateSvgTool(true);
					};
					r.readAsText(f);
					fileInput.value = '';
				});
			}

			if (sampleBtn && inputEl) {
				sampleBtn.addEventListener('click', function() {
					inputEl.value = sampleSvg;
					updateSvgTool(true);
				});
			}

			if (clearBtn && inputEl) {
				clearBtn.addEventListener('click', function() {
					inputEl.value = '';
					updateSvgTool(false);
				});
			}

			if (copyBtn && outputEl) {
				copyBtn.addEventListener('click', function() {
					if (!outputEl.value) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Code';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(outputEl.value).then(done).catch(function() {
							outputEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						outputEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			if (dlBtn && outputEl) {
				dlBtn.addEventListener('click', function() {
					if (!outputEl.value) return;
					recordToolUsage();
					var ext = currentMode === 'jsx' ? 'jsx' : (currentMode === 'uri' ? 'css' : 'svg');
					var blob = new Blob([outputEl.value], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'optimized-icon.' + ext;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(u); }, 1500);
				});
			}

			updateSvgTool(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();