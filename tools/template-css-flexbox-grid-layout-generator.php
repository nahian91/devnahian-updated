<?php
/**
 * Template Name: Tool - CSS Flexbox & Grid Layout Generator
 * Description: Client-side CSS Flexbox and Grid layout generator with accurate gap math, auto-fit responsive mode, mobile @media query generator, layout presets, live preview items, CSS/HTML output toggle, .CSS download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'CSS Flexbox & Grid Layout Generator', 'devnahian' );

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
			'description'         => 'Free online CSS Flexbox & Grid Layout Generator. Visually configure columns, auto-fit responsive tracks, row/column gaps, alignment, and mobile media queries with live preview, CSS & HTML snippets, and .CSS export locally in your browser.',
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
				'Generates CSS Grid (fixed repeat and auto-fit minmax responsive tracks) rules',
				'Generates CSS Flexbox wrapping layouts with exact calc() gap math',
				'Optional mobile @media (max-width: 768px) stacking rules and HTML + CSS snippet toggle',
				'Live visual item preview, quick layout presets, one-click copy, and .CSS file export',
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
					'name'           => 'When should I choose CSS Grid over Flexbox?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'CSS Grid works best for structured two-dimensional column layouts and card grids, while Flexbox is ideal for single rows, navbars, toolbars, or flexible wrapping items.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What is the difference between Fixed Columns and Auto-Fit Responsive Grid?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Fixed columns use repeat(N, minmax(0, 1fr)) for an exact column count, whereas Auto-Fit uses repeat(auto-fit, minmax(220px, 1fr)) so cards wrap automatically across screen sizes without extra media queries.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does the Columns control affect Grid vs Flexbox?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'In Grid mode it configures grid-template-columns; in Flexbox mode it calculates flex-basis accounting for column gap so items align cleanly.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my layout settings stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Layout preview and CSS/HTML generation run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom responsive layouts or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom layouts, WordPress themes, or web tools.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-fgl-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-fgl-wrap { padding: 20px 0 68px; } }
		.dnth-fgl-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-fgl-card { padding: 16px; border-radius: 20px; } }
		.dnth-fgl-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-fgl-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-fgl-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
			line-height: 1.2;
		}
		.dnth-fgl-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-fgl-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-fgl-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-fgl-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Mode Bar */
		.dnth-fgl-bar {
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
		@media (max-width: 640px) { .dnth-fgl-bar { padding: 12px; border-radius: 14px; } }
		.dnth-fgl-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) { .dnth-fgl-modes { width: auto; } }
		.dnth-fgl-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 16px;
			min-height: 40px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}
		@media (max-width: 640px) { .dnth-fgl-mode-btn { flex: 1 1 auto; padding: 8px 12px; } }
		.dnth-fgl-mode-btn:hover,
		.dnth-fgl-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-fgl-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}
		.dnth-fgl-presets {
			display: flex;
			align-items: center;
			gap: 6px;
			flex-wrap: wrap;
		}
		.dnth-fgl-preset-chip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 11px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.14s ease;
		}
		.dnth-fgl-preset-chip:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}

		/* Grid */
		.dnth-fgl-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-fgl-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-fgl-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-fgl-panel { padding: 15px; border-radius: 16px; } }
		.dnth-fgl-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-fgl-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-fgl-row-2 { grid-template-columns: 1fr; } }
		.dnth-fgl-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 11px 13px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-fgl-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-fgl-input,
		.dnth-fgl-select {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			padding: 0 11px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 700;
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-fgl-input:focus, .dnth-fgl-select:focus, .dnth-fgl-code:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-fgl-check-row {
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 12.5px;
			font-weight: 700;
			color: #334155;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 13px;
			cursor: pointer;
		}
		.dnth-fgl-check-row input { accent-color: #0284c7; width: 15px; height: 15px; }

		.dnth-fgl-item-btns { display: flex; gap: 7px; flex-wrap: wrap; }
		.dnth-fgl-mini-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 11px;
			min-height: 34px;
			border-radius: 9px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-fgl-mini-btn:hover,
		.dnth-fgl-mini-btn.is-active {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}

		/* Preview & Output */
		.dnth-fgl-stage {
			background: repeating-conic-gradient(#f8fafc 0% 25%, #ffffff 0% 50%) 50% / 16px 16px;
			border: 1px solid #cbd5e1;
			border-radius: 14px;
			padding: 14px;
			min-height: 118px;
			min-width: 0;
			overflow: hidden;
		}
		.dnth-fgl-box {
			background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
			border: 1px solid #7dd3fc;
			color: #0369a1;
			border-radius: 10px;
			padding: 12px 10px;
			text-align: center;
			font-size: 12.5px;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			min-width: 0;
			box-sizing: border-box;
		}
		.dnth-fgl-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-fgl-out-btns { display: inline-flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-fgl-sec-btn {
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
		.dnth-fgl-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-fgl-sec-btn.is-active { background: #0f172a; border-color: #0f172a; color: #ffffff; }

		.dnth-fgl-copy {
			padding: 9px 14px;
			min-height: 38px;
			border-radius: 11px;
			border: none;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			box-shadow: 0 6px 14px rgba(2, 132, 199, 0.22);
			transition: all 0.15s ease;
		}
		.dnth-fgl-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-fgl-copy.is-copied { background: #15803d; }

		.dnth-fgl-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 185px;
			padding: 14px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-fgl-code { min-height: 155px; padding: 12px; font-size: 12px; } }
		.dnth-fgl-code:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* SEO & FAQ */
		.dnth-fgl-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-fgl-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-fgl-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-fgl-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-fgl-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-fgl-seo-card p, .dnth-fgl-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-fgl-seo-card p { margin: 0 0 12px; }
		.dnth-fgl-seo-card ol, .dnth-fgl-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-fgl-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-fgfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-fgfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-fgfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-fgfaq-item summary {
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
		@media (max-width: 600px) { .dnth-fgfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-fgfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-fgfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-fgfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #f0f9ff;
			color: #0369a1;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-fgfaq-item[open] .dnth-fgfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-fgfaq-chevron {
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
		.dnth-fgfaq-item[open] .dnth-fgfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-fgfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-fgfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-fgfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-fgfaq-cta-box {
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
		.dnth-fgfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-fgfaq-cta-btn {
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
		.dnth-fgfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Configure columns, auto-fit tracks, row/column gaps, alignment, and responsive media queries to generate clean CSS Grid or Flexbox layouts locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-fgl-wrap">
		<div class="dnth-container">
			<div class="dnth-fgl-card">
				<div class="dnth-fgl-topbar">
					<div class="dnth-fgl-pills">
						<span class="dnth-fgl-pill"><?php esc_html_e( 'CSS Grid & Flexbox Pro', 'devnahian' ); ?></span>
						<span class="dnth-fgl-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-fgl-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-fgl-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-fgl-note"><?php esc_html_e( 'Columns, auto-fit, row/column gap & mobile @media rules', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-fgl-bar">
					<div class="dnth-fgl-modes" role="group" aria-label="<?php esc_attr_e( 'Layout mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-fgl-mode-btn is-active" data-lmode="grid"><?php esc_html_e( 'CSS Grid', 'devnahian' ); ?></button>
						<button type="button" class="dnth-fgl-mode-btn" data-lmode="flex"><?php esc_html_e( 'CSS Flexbox', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-fgl-presets" aria-label="<?php esc_attr_e( 'Quick layout presets', 'devnahian' ); ?>">
						<button type="button" class="dnth-fgl-preset-chip" data-lpreset="cards3"><?php esc_html_e( '3-Card Grid', 'devnahian' ); ?></button>
						<button type="button" class="dnth-fgl-preset-chip" data-lpreset="autofit"><?php esc_html_e( 'Auto-Fit Cards', 'devnahian' ); ?></button>
						<button type="button" class="dnth-fgl-preset-chip" data-lpreset="feat4"><?php esc_html_e( '4-Col Feature', 'devnahian' ); ?></button>
						<button type="button" class="dnth-fgl-preset-chip" data-lpreset="flexrow"><?php esc_html_e( 'Centered Flex Row', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-fgl-grid">
					<div class="dnth-fgl-panel">
						<h2><?php esc_html_e( 'Layout Controls', 'devnahian' ); ?></h2>

						<div class="dnth-fgl-row-2">
							<div class="dnth-fgl-field">
								<label for="dnth-l-cols"><?php esc_html_e( 'Columns / Track Mode', 'devnahian' ); ?></label>
								<select id="dnth-l-cols" class="dnth-fgl-select">
									<option value="1">1 Column</option>
									<option value="2">2 Columns</option>
									<option value="3" selected>3 Columns</option>
									<option value="4">4 Columns</option>
									<option value="6">6 Columns</option>
									<option value="auto-fit">Auto-Fit (minmax 220px)</option>
								</select>
							</div>
							<div class="dnth-fgl-field">
								<label for="dnth-l-gap"><?php esc_html_e( 'Column Gap (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-l-gap" class="dnth-fgl-input" min="0" max="80" value="16" />
							</div>
						</div>

						<div class="dnth-fgl-row-2">
							<div class="dnth-fgl-field">
								<label for="dnth-l-rgap"><?php esc_html_e( 'Row Gap (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-l-rgap" class="dnth-fgl-input" min="0" max="80" value="16" />
							</div>
							<div class="dnth-fgl-field">
								<label for="dnth-l-justify"><?php esc_html_e( 'Justify Content', 'devnahian' ); ?></label>
								<select id="dnth-l-justify" class="dnth-fgl-select">
									<option value="stretch" selected>stretch</option>
									<option value="start">start</option>
									<option value="center">center</option>
									<option value="space-between">space-between</option>
								</select>
							</div>
						</div>

						<div class="dnth-fgl-row-2">
							<div class="dnth-fgl-field">
								<label for="dnth-l-align"><?php esc_html_e( 'Align Items', 'devnahian' ); ?></label>
								<select id="dnth-l-align" class="dnth-fgl-select">
									<option value="stretch" selected>stretch</option>
									<option value="start">start</option>
									<option value="center">center</option>
									<option value="end">end</option>
								</select>
							</div>
							<div class="dnth-fgl-field">
								<label><?php esc_html_e( 'Preview Item Count', 'devnahian' ); ?></label>
								<div class="dnth-fgl-item-btns" role="group" aria-label="<?php esc_attr_e( 'Preview item count', 'devnahian' ); ?>">
									<button type="button" class="dnth-fgl-mini-btn" data-icount="3">3</button>
									<button type="button" class="dnth-fgl-mini-btn" data-icount="4">4</button>
									<button type="button" class="dnth-fgl-mini-btn is-active" data-icount="6">6</button>
									<button type="button" class="dnth-fgl-mini-btn" data-icount="8">8</button>
								</div>
							</div>
						</div>

						<label class="dnth-fgl-check-row">
							<input type="checkbox" id="dnth-l-responsive-check" checked />
							<span><?php esc_html_e( 'Include mobile @media (max-width: 768px) stacking rule', 'devnahian' ); ?></span>
						</label>
					</div>

					<div class="dnth-fgl-panel">
						<div class="dnth-fgl-out-head">
							<h2><?php esc_html_e( 'Live Preview & Code', 'devnahian' ); ?></h2>
							<div class="dnth-fgl-out-btns">
								<button type="button" class="dnth-fgl-sec-btn is-active" id="dnth-l-tab-css"><?php esc_html_e( 'CSS Only', 'devnahian' ); ?></button>
								<button type="button" class="dnth-fgl-sec-btn" id="dnth-l-tab-html"><?php esc_html_e( 'HTML + CSS', 'devnahian' ); ?></button>
								<button type="button" class="dnth-fgl-copy" id="dnth-l-copy-btn">
									<span id="dnth-l-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-fgl-sec-btn" id="dnth-l-dl-btn"><?php esc_html_e( '.CSS', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-fgl-stage" id="dnth-l-stage"></div>

						<textarea id="dnth-l-code" class="dnth-fgl-code" aria-label="<?php esc_attr_e( 'Generated CSS layout snippet', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-fgl-seo">
				<div class="dnth-fgl-seo-grid">
					<div class="dnth-fgl-seo-card">
						<h2><?php esc_html_e( 'How to Generate Grid & Flexbox Code', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick CSS Grid, Flexbox, or a Quick Preset:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Switch layout modes in the top bar or load a ready-made responsive card preset.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Adjust Columns, Auto-Fit & Gaps:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Set fixed column counts or Auto-Fit tracks, customize row/column spacing, and toggle mobile media queries.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy CSS/HTML or Download .CSS:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Switch between CSS Only and HTML + CSS output, then copy or download your stylesheet.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-fgl-seo-card">
						<h2><?php esc_html_e( 'Responsive Layout Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Use minmax(0, 1fr) in Grids:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Preventing column overflow helps grid tracks stay clean when items contain wide text or code.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Auto-Fit vs. Media Queries:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use repeat(auto-fit, minmax(220px, 1fr)) for fluid card grids, or enable the 768px breakpoint for strict mobile stacking.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Use gap for Even Spacing:', 'devnahian' ); ?></strong> <?php esc_html_e( 'The gap property avoids outer margin edge cases between rows and columns.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-fgl-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-fgfaq-list" id="dnth-fgl-faq">
						<details class="dnth-fgfaq-item" open>
							<summary>
								<span class="dnth-fgfaq-q-left">
									<span class="dnth-fgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
									</span>
									<span><?php esc_html_e( 'When should I choose CSS Grid over Flexbox?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-fgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-fgfaq-answer">
								<p><?php esc_html_e( 'Use CSS Grid for two-dimensional column grids and Flexbox for single-row alignment or wrapping item groups.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-fgfaq-item">
							<summary>
								<span class="dnth-fgfaq-q-left">
									<span class="dnth-fgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'What is the difference between Fixed Columns and Auto-Fit Responsive Grid?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-fgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-fgfaq-answer">
								<p><?php esc_html_e( 'Fixed columns lock an exact track count per row (with an optional mobile @media collapse), whereas Auto-Fit uses repeat(auto-fit, minmax(220px, 1fr)) to wrap cards fluidly as viewport width changes.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-fgfaq-item">
							<summary>
								<span class="dnth-fgfaq-q-left">
									<span class="dnth-fgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the Columns control affect Grid vs Flexbox?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-fgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-fgfaq-answer">
								<p><?php esc_html_e( 'It sets repeat(N, minmax(0, 1fr)) in Grid mode and calculates flex-basis accounting for column gap in Flexbox mode.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-fgfaq-item">
							<summary>
								<span class="dnth-fgfaq-q-left">
									<span class="dnth-fgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my layout settings stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-fgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-fgfaq-answer">
								<p><?php esc_html_e( 'No. Layout generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-fgfaq-item">
							<summary>
								<span class="dnth-fgfaq-q-left">
									<span class="dnth-fgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom responsive layouts or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-fgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-fgfaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom layouts, WordPress themes, or web tools.', 'devnahian' ); ?></p>
								<div class="dnth-fgfaq-cta-box">
									<span class="dnth-fgfaq-cta-text"><?php esc_html_e( 'Need custom layouts or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-fgfaq-cta-btn">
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

			var modeBtns = document.querySelectorAll('.dnth-fgl-mode-btn');
			var presetChips = document.querySelectorAll('.dnth-fgl-preset-chip');
			var itemCountBtns = document.querySelectorAll('.dnth-fgl-mini-btn');

			var colsEl = document.getElementById('dnth-l-cols');
			var gapEl = document.getElementById('dnth-l-gap');
			var rgapEl = document.getElementById('dnth-l-rgap');
			var justifyEl = document.getElementById('dnth-l-justify');
			var alignEl = document.getElementById('dnth-l-align');
			var respCheck = document.getElementById('dnth-l-responsive-check');

			var tabCssBtn = document.getElementById('dnth-l-tab-css');
			var tabHtmlBtn = document.getElementById('dnth-l-tab-html');
			var dlBtn = document.getElementById('dnth-l-dl-btn');
			var stageEl = document.getElementById('dnth-l-stage');
			var codeEl = document.getElementById('dnth-l-code');
			var copyBtn = document.getElementById('dnth-l-copy-btn');
			var copyLabel = document.getElementById('dnth-l-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-fgl-faq details.dnth-fgfaq-item');

			var currentMode = 'grid';
			var outTab = 'css';
			var itemCount = 6;

			var layoutPresets = {
				cards3: { mode: 'grid', cols: '3', gap: 20, rgap: 20, justify: 'stretch', align: 'stretch', items: 6 },
				autofit: { mode: 'grid', cols: 'auto-fit', gap: 18, rgap: 18, justify: 'stretch', align: 'stretch', items: 6 },
				feat4: { mode: 'grid', cols: '4', gap: 14, rgap: 14, justify: 'stretch', align: 'center', items: 4 },
				flexrow: { mode: 'flex', cols: '3', gap: 16, rgap: 16, justify: 'center', align: 'center', items: 3 }
			};

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function syncStageItems() {
				if (!stageEl) return;
				var frag = document.createDocumentFragment();
				for (var i = 1; i <= itemCount; i++) {
					var box = document.createElement('div');
					box.className = 'dnth-fgl-box';
					box.textContent = String(i);
					frag.appendChild(box);
				}
				stageEl.innerHTML = '';
				stageEl.appendChild(frag);
			}

			function formatGapRule(rGap, cGap) {
				return rGap === cGap ? (cGap + 'px') : (rGap + 'px ' + cGap + 'px');
			}

			function buildHtmlMarkup() {
				var items = [];
				for (var i = 1; i <= itemCount; i++) {
					items.push('  <div class="layout-item">Item ' + i + '</div>');
				}
				return '<div class="layout-container">\n' + items.join('\n') + '\n</div>';
			}

			function renderLayout(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var rawCols = colsEl ? colsEl.value : '3';
				var isAutoFit = (rawCols === 'auto-fit');
				var cols = isAutoFit ? 3 : Math.max(1, Math.min(6, parseInt(rawCols, 10) || 3));
				var cGap = Math.max(0, Math.min(80, parseInt(gapEl ? gapEl.value : 16, 10) || 0));
				var rGap = Math.max(0, Math.min(80, parseInt(rgapEl ? rgapEl.value : 16, 10) || 0));
				var justify = (justifyEl ? justifyEl.value : 'stretch') || 'stretch';
				var align = (alignEl ? alignEl.value : 'stretch') || 'stretch';
				var includeResp = respCheck ? respCheck.checked : true;

				syncStageItems();

				var boxes = stageEl ? stageEl.querySelectorAll('.dnth-fgl-box') : [];
				var flexJustify = justify === 'stretch' ? 'flex-start' : justify;
				var flexAlign = align === 'stretch' ? 'stretch' : (align === 'start' ? 'flex-start' : (align === 'end' ? 'flex-end' : align));
				var gapStr = formatGapRule(rGap, cGap);
				var cssLines = [];

				if (currentMode === 'flex') {
					var basis = isAutoFit
						? '220px'
						: (cols === 1 ? '100%' : 'calc((100% - ' + ((cols - 1) * cGap) + 'px) / ' + cols + ')');
					var flexProp = isAutoFit ? ('1 1 ' + basis) : ('0 0 ' + basis);

					if (stageEl) {
						stageEl.style.display = 'flex';
						stageEl.style.flexWrap = 'wrap';
						stageEl.style.gridTemplateColumns = '';
						stageEl.style.gap = gapStr;
						stageEl.style.justifyContent = flexJustify;
						stageEl.style.alignItems = flexAlign;
					}

					boxes.forEach(function(b) {
						b.style.flex = flexProp;
						b.style.width = isAutoFit ? '' : basis;
					});

					cssLines = [
						'.layout-container {',
						'  display: flex;',
						'  flex-wrap: wrap;',
						'  gap: ' + gapStr + ';',
						'  justify-content: ' + flexJustify + ';',
						'  align-items: ' + flexAlign + ';',
						'}',
						'.layout-item {',
						'  flex: ' + flexProp + ';',
						'}'
					];

					if (includeResp && !isAutoFit && cols > 1) {
						cssLines.push(
							'',
							'@media (max-width: 768px) {',
							'  .layout-item {',
							'    flex: 0 0 100%;',
							'  }',
							'}'
						);
					}
				} else {
					var tplCols = isAutoFit
						? 'repeat(auto-fit, minmax(220px, 1fr))'
						: 'repeat(' + cols + ', minmax(0, 1fr))';

					if (stageEl) {
						stageEl.style.display = 'grid';
						stageEl.style.flexWrap = '';
						stageEl.style.gridTemplateColumns = isAutoFit ? 'repeat(auto-fit, minmax(120px, 1fr))' : tplCols;
						stageEl.style.gap = gapStr;
						stageEl.style.justifyContent = justify;
						stageEl.style.alignItems = align;
					}

					boxes.forEach(function(b) {
						b.style.flex = '';
						b.style.width = '';
					});

					cssLines = [
						'.layout-container {',
						'  display: grid;',
						'  grid-template-columns: ' + tplCols + ';',
						'  gap: ' + gapStr + ';',
						'  justify-content: ' + justify + ';',
						'  align-items: ' + align + ';',
						'}'
					];

					if (includeResp && !isAutoFit && cols > 1) {
						cssLines.push(
							'',
							'@media (max-width: 768px) {',
							'  .layout-container {',
							'    grid-template-columns: minmax(0, 1fr);',
							'  }',
							'}'
						);
					}
				}

				var cssOutput = cssLines.join('\n');
				if (codeEl) {
					if (outTab === 'html') {
						codeEl.value = buildHtmlMarkup() + '\n\n<style>\n' + cssOutput + '\n</style>';
					} else {
						codeEl.value = cssOutput;
					}
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentMode = btn.getAttribute('data-lmode') || 'grid';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					renderLayout(true);
				});
			});

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var key = chip.getAttribute('data-lpreset') || 'cards3';
					var p = layoutPresets[key];
					if (!p) return;
					currentMode = p.mode;
					modeBtns.forEach(function(b) {
						b.classList.toggle('is-active', b.getAttribute('data-lmode') === currentMode);
					});
					if (colsEl) colsEl.value = p.cols;
					if (gapEl) gapEl.value = String(p.gap);
					if (rgapEl) rgapEl.value = String(p.rgap);
					if (justifyEl) justifyEl.value = p.justify;
					if (alignEl) alignEl.value = p.align;
					itemCount = p.items;
					itemCountBtns.forEach(function(b) {
						b.classList.toggle('is-active', parseInt(b.getAttribute('data-icount') || '0', 10) === itemCount);
					});
					renderLayout(true);
				});
			});

			itemCountBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var cnt = parseInt(btn.getAttribute('data-icount') || '6', 10);
					if ([3, 4, 6, 8].indexOf(cnt) === -1) return;
					itemCount = cnt;
					itemCountBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					renderLayout(true);
				});
			});

			if (tabCssBtn && tabHtmlBtn) {
				tabCssBtn.addEventListener('click', function() {
					outTab = 'css';
					tabCssBtn.classList.add('is-active');
					tabHtmlBtn.classList.remove('is-active');
					if (copyLabel) copyLabel.textContent = 'Copy CSS';
					renderLayout(true);
				});
				tabHtmlBtn.addEventListener('click', function() {
					outTab = 'html';
					tabHtmlBtn.classList.add('is-active');
					tabCssBtn.classList.remove('is-active');
					if (copyLabel) copyLabel.textContent = 'Copy Code';
					renderLayout(true);
				});
			}

			[colsEl, gapEl, rgapEl, justifyEl, alignEl, respCheck].forEach(function(el) {
				if (!el) return;
				var evt = (el.tagName === 'SELECT' || el.type === 'checkbox') ? 'change' : 'input';
				el.addEventListener(evt, function() { renderLayout(true); });
			});

			if (dlBtn && codeEl) {
				dlBtn.addEventListener('click', function() {
					if (!codeEl.value.trim()) return;
					recordToolUsage();
					var ext = outTab === 'html' ? 'html' : 'css';
					var mime = outTab === 'html' ? 'text/html;charset=utf-8' : 'text/css;charset=utf-8';
					var blob = new Blob([codeEl.value + '\n'], { type: mime });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = currentMode + '-layout.' + ext;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			if (copyBtn && codeEl) {
				copyBtn.addEventListener('click', function() {
					if (!codeEl.value.trim()) return;
					recordToolUsage();
					var resetText = outTab === 'html' ? 'Copy Code' : 'Copy CSS';
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = resetText;
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(codeEl.value).then(done).catch(function() {
							codeEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						codeEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			renderLayout(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();