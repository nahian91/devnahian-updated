<?php
/**
 * Template Name: Tool - Aspect Ratio & Responsive Image Size Calculator
 * Description: Client-side aspect ratio calculator, local image dimension reader, bidirectional proportional width/height scaler, responsive breakpoint generator, visual ratio preview, HTML & CSS snippet copy, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Aspect Ratio & Responsive Image Size Calculator', 'devnahian' );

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
			'description'         => 'Free online Aspect Ratio & Responsive Image Size Calculator. Simplify GCD ratios, read local image dimensions without uploading, scale responsive breakpoints (320px to 2x Retina), and copy CLS-safe HTML & CSS snippets.',
			'applicationCategory' => 'DesignApplication',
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
				'Aspect ratio calculator with GCD simplification, nearest standard ratio, and megapixels',
				'Local image file dimension detector running 100% in browser without uploading',
				'Bidirectional proportional width/height scaler plus responsive breakpoint & 2x Retina table',
				'Live visual ratio frame preview with one-click CSS aspect-ratio and HTML img tag copy',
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
					'name'           => 'How does the aspect ratio calculator compute scaled dimensions?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It derives the exact ratio from your source width and height (or an uploaded local image) and scales either height or width proportionally whenever you update target dimensions.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I check the aspect ratio of an image file on my device?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Click Select Local Image to inspect any JPG, PNG, WebP, or SVG file directly in your browser—its width and height populate automatically with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why match image aspect ratios to their container boxes?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Matching container and image ratios prevents awkward cropping, avoids distortion, and eliminates Cumulative Layout Shift (CLS) as media loads.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How do I use the generated CSS aspect-ratio and HTML img snippets?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Copy the CSS aspect-ratio rule for responsive card or video wrappers, or copy the HTML img tag with explicit width and height attributes so browsers reserve exact layout space.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom responsive UI or WordPress theme work?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for responsive frontend engineering, custom layouts, or WordPress development.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-asp-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-asp-wrap { padding: 20px 0 68px; } }
		.dnth-asp-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-asp-card { padding: 16px; border-radius: 20px; } }
		.dnth-asp-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-asp-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-asp-pill {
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
		.dnth-asp-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-asp-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-asp-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-asp-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Presets Bar */
		.dnth-asp-presets {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) { .dnth-asp-presets { padding: 12px; border-radius: 14px; } }
		.dnth-asp-preset-list {
			display: flex;
			align-items: center;
			gap: 7px;
			flex-wrap: wrap;
		}
		.dnth-asp-plabel {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-right: 4px;
		}
		.dnth-asp-preset-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 12px;
			min-height: 36px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-asp-preset-btn:hover,
		.dnth-asp-preset-btn:focus-visible,
		.dnth-asp-preset-btn.is-active {
			border-color: #0284c7;
			color: #ffffff;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
			outline: none;
		}
		.dnth-asp-img-pick {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 7px 13px;
			min-height: 36px;
			border-radius: 10px;
			border: 1px dashed #0284c7;
			background: #f0f9ff;
			color: #0369a1;
			font-size: 12px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-asp-img-pick:hover {
			background: #0284c7;
			color: #ffffff;
		}

		/* Grid */
		.dnth-asp-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-asp-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-asp-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 15px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-asp-panel { padding: 15px; border-radius: 16px; gap: 13px; } }
		.dnth-asp-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-asp-row-2 { grid-template-columns: 1fr; } }
		.dnth-asp-field {
			display: flex;
			flex-direction: column;
			gap: 7px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 13px 14px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-asp-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-asp-input {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 42px;
			padding: 0 12px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13.5px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-asp-input:focus {
			outline: none;
			border-color: #0284c7;
			background: #ffffff;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-asp-swap-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #1e293b;
			padding: 9px 14px;
			min-height: 42px;
			border-radius: 12px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
		}
		.dnth-asp-swap-btn:hover,
		.dnth-asp-swap-btn:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}

		/* Responsive Breakpoints Box */
		.dnth-asp-bp-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 13px 15px;
			display: flex;
			flex-direction: column;
			gap: 9px;
		}
		.dnth-asp-bp-title {
			font-size: 12px;
			font-weight: 800;
			color: #334155;
		}
		.dnth-asp-bp-grid {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: 8px;
		}
		@media (max-width: 480px) { .dnth-asp-bp-grid { grid-template-columns: repeat(2, 1fr); } }
		.dnth-asp-bp-chip {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			padding: 7px 9px;
			display: flex;
			flex-direction: column;
			gap: 2px;
		}
		.dnth-asp-bp-chip small {
			font-size: 10.5px;
			font-weight: 700;
			color: #64748b;
		}
		.dnth-asp-bp-chip strong {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* Visual Frame Preview */
		.dnth-asp-preview-wrap {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px;
			display: flex;
			flex-direction: column;
			gap: 10px;
		}
		.dnth-asp-preview-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			font-size: 12px;
			font-weight: 800;
			color: #475569;
		}
		.dnth-asp-stage {
			min-height: 128px;
			background: repeating-conic-gradient(#f1f5f9 0% 25%, #ffffff 0% 50%) 50% / 16px 16px;
			border: 1px dashed #cbd5e1;
			border-radius: 12px;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 12px;
			overflow: hidden;
		}
		.dnth-asp-frame {
			background: linear-gradient(135deg, #0284c7 0%, #0f172a 100%);
			color: #ffffff;
			border-radius: 10px;
			display: flex;
			align-items: center;
			justify-content: center;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12px;
			font-weight: 800;
			text-align: center;
			padding: 6px 10px;
			box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
			transition: width 0.2s ease, height 0.2s ease;
		}

		/* Result Box */
		.dnth-asp-result-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 8px 16px;
			display: flex;
			flex-direction: column;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
		}
		.dnth-asp-rrow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			font-size: 13px;
			padding: 9px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-asp-rrow:last-child { border-bottom: none; }
		.dnth-asp-rrow span { color: #475569; font-weight: 600; }
		.dnth-asp-rrow strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			text-align: right;
		}
		.dnth-asp-copy-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			background: #0f172a;
			border: 1px solid #0f172a;
			border-radius: 14px;
			padding: 11px 14px;
		}
		.dnth-asp-css-code {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12px;
			font-weight: 700;
			color: #38bdf8;
			word-break: break-all;
			min-width: 0;
			flex: 1 1 180px;
		}
		.dnth-asp-copy-btn {
			padding: 8px 14px;
			min-height: 36px;
			border-radius: 10px;
			border: none;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			color: #ffffff;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			flex-shrink: 0;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-asp-copy-btn { width: 100%; } }
		.dnth-asp-copy-btn:hover { background: linear-gradient(135deg, #38bdf8 0%, #0284c7 100%); color: #0f172a; }
		.dnth-asp-copy-btn.is-copied { background: #15803d; color: #ffffff; }

		/* SEO & FAQ */
		.dnth-asp-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-asp-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-asp-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-asp-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-asp-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-asp-seo-card p, .dnth-asp-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-asp-seo-card p { margin: 0 0 12px; }
		.dnth-asp-seo-card ol, .dnth-asp-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-asp-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-afaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-afaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-afaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-afaq-item summary {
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
		@media (max-width: 600px) { .dnth-afaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-afaq-item summary::-webkit-details-marker { display: none; }
		.dnth-afaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-afaq-q-icon {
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
		.dnth-afaq-item[open] .dnth-afaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-afaq-chevron {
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
		.dnth-afaq-item[open] .dnth-afaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-afaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-afaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-afaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-afaq-cta-box {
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
		.dnth-afaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-afaq-cta-btn {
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
		.dnth-afaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Calculate aspect ratios, read local image dimensions, scale responsive breakpoints, and copy CLS-safe HTML & CSS snippets locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-asp-wrap">
		<div class="dnth-container">
			<div class="dnth-asp-card">
				<div class="dnth-asp-topbar">
					<div class="dnth-asp-pills">
						<span class="dnth-asp-pill"><?php esc_html_e( 'Ratio & Scaling Pro', 'devnahian' ); ?></span>
						<span class="dnth-asp-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-asp-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-asp-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-asp-note"><?php esc_html_e( 'Bidirectional scaling, responsive breakpoints, HTML & CSS output', 'devnahian' ); ?></span>
				</div>

				<!-- Presets + Local Image Reader -->
				<div class="dnth-asp-presets" role="group" aria-label="<?php esc_attr_e( 'Common aspect ratio presets', 'devnahian' ); ?>">
					<div class="dnth-asp-preset-list">
						<span class="dnth-asp-plabel"><?php esc_html_e( 'Presets:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-asp-preset-btn" data-w="1920" data-h="1080">16:9 (1920&times;1080)</button>
						<button type="button" class="dnth-asp-preset-btn" data-w="1200" data-h="630">OG 1.91:1 (1200&times;630)</button>
						<button type="button" class="dnth-asp-preset-btn" data-w="1200" data-h="900">4:3 (1200&times;900)</button>
						<button type="button" class="dnth-asp-preset-btn" data-w="1080" data-h="1080">1:1 (1080&times;1080)</button>
						<button type="button" class="dnth-asp-preset-btn" data-w="1080" data-h="1350">4:5 (1080&times;1350)</button>
						<button type="button" class="dnth-asp-preset-btn" data-w="1080" data-h="1920">9:16 (1080&times;1920)</button>
					</div>

					<label class="dnth-asp-img-pick" for="dnth-a-file-input" title="<?php esc_attr_e( 'Read width & height from a local image without uploading', 'devnahian' ); ?>">
						&#128247; <span id="dnth-a-file-label"><?php esc_html_e( 'Detect From Image', 'devnahian' ); ?></span>
						<input type="file" id="dnth-a-file-input" accept="image/*" style="display:none;" />
					</label>
				</div>

				<!-- Workspace -->
				<div class="dnth-asp-grid">
					<div class="dnth-asp-panel">
						<div class="dnth-asp-row-2">
							<div class="dnth-asp-field">
								<label for="dnth-a-w"><?php esc_html_e( 'Source Width (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-a-w" class="dnth-asp-input" min="1" max="20000" value="1200" />
							</div>
							<div class="dnth-asp-field">
								<label for="dnth-a-h"><?php esc_html_e( 'Source Height (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-a-h" class="dnth-asp-input" min="1" max="20000" value="630" />
							</div>
						</div>

						<div class="dnth-asp-row-2">
							<div class="dnth-asp-field">
								<label for="dnth-a-tw"><?php esc_html_e( 'Target Width (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-a-tw" class="dnth-asp-input" min="1" max="20000" value="800" />
							</div>
							<div class="dnth-asp-field">
								<label for="dnth-a-th"><?php esc_html_e( 'Target Height (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-a-th" class="dnth-asp-input" min="1" max="20000" value="420" />
							</div>
						</div>

						<button type="button" class="dnth-asp-swap-btn" id="dnth-a-swap-btn">⇄ <?php esc_html_e( 'Swap Source Width & Height', 'devnahian' ); ?></button>

						<div class="dnth-asp-bp-card">
							<span class="dnth-asp-bp-title"><?php esc_html_e( 'Responsive Breakpoint & Retina Sizes:', 'devnahian' ); ?></span>
							<div class="dnth-asp-bp-grid" id="dnth-a-bp-grid"></div>
						</div>
					</div>

					<div class="dnth-asp-panel">
						<div class="dnth-asp-preview-wrap">
							<div class="dnth-asp-preview-head">
								<span><?php esc_html_e( 'Proportional Frame Preview', 'devnahian' ); ?></span>
								<span id="dnth-a-orientation">Landscape</span>
							</div>
							<div class="dnth-asp-stage">
								<div class="dnth-asp-frame" id="dnth-a-frame">40 : 21</div>
							</div>
						</div>

						<div class="dnth-asp-result-card">
							<div class="dnth-asp-rrow">
								<span><?php esc_html_e( 'Simplified Ratio', 'devnahian' ); ?></span>
								<strong id="dnth-a-ratio">40 : 21</strong>
							</div>
							<div class="dnth-asp-rrow">
								<span><?php esc_html_e( 'Decimal & Standard Match', 'devnahian' ); ?></span>
								<strong id="dnth-a-dec">1.905 (~1.91:1 OG)</strong>
							</div>
							<div class="dnth-asp-rrow">
								<span><?php esc_html_e( 'Scaled Dimensions & Megapixels', 'devnahian' ); ?></span>
								<strong id="dnth-a-scaled">800 &times; 420 px (0.34 MP)</strong>
							</div>
							<div class="dnth-asp-rrow">
								<span><?php esc_html_e( 'Legacy Padding-Top Ratio', 'devnahian' ); ?></span>
								<strong id="dnth-a-padding">52.50%</strong>
							</div>
						</div>

						<div class="dnth-asp-copy-row">
							<code class="dnth-asp-css-code" id="dnth-a-css">aspect-ratio: 1200 / 630;</code>
							<button type="button" class="dnth-asp-copy-btn" id="dnth-a-copy-btn">
								<span id="dnth-a-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-asp-copy-row">
							<code class="dnth-asp-css-code" id="dnth-a-html">&lt;img src="image.webp" width="800" height="420" loading="lazy" alt=""&gt;</code>
							<button type="button" class="dnth-asp-copy-btn" id="dnth-a-copy-html-btn">
								<span id="dnth-a-copy-html-label"><?php esc_html_e( 'Copy HTML', 'devnahian' ); ?></span>
							</button>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-asp-seo">
				<div class="dnth-asp-seo-grid">
					<div class="dnth-asp-seo-card">
						<h2><?php esc_html_e( 'How to Calculate Proportional Image Sizes', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Dimensions, Pick a Preset, or Select an Image:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Input width and height, click a common ratio preset, or choose a local image file to auto-read its dimensions.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Adjust Target Width or Height:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Edit either target field or review the automatic responsive breakpoint and 2x Retina grid.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy CSS & CLS-Safe HTML Snippets:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the CSS aspect-ratio declaration or the HTML img tag with explicit width and height attributes.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-asp-seo-card">
						<h2><?php esc_html_e( 'Responsive Media & Core Web Vitals Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Eliminate Layout Shifts (CLS):', 'devnahian' ); ?></strong> <?php esc_html_e( 'Always include explicit width and height attributes on img elements alongside CSS aspect-ratio rules.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Export 2x Retina Assets:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use the 2x Retina size from the breakpoint grid when preparing crisp hero or logo graphics for HiDPI screens.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Mobile & Desktop Frames:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Verify portrait (4:5, 9:16) versus landscape (16:9, 1.91:1) framing before exporting.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-asp-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-afaq-list" id="dnth-asp-faq">
						<details class="dnth-afaq-item" open>
							<summary>
								<span class="dnth-afaq-q-left">
									<span class="dnth-afaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the aspect ratio calculator compute scaled dimensions?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-afaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-afaq-answer">
								<p><?php esc_html_e( 'It scales width or height proportionally from your source dimensions whenever you update a target value, while also calculating 2x Retina and mobile/desktop breakpoints.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-afaq-item">
							<summary>
								<span class="dnth-afaq-q-left">
									<span class="dnth-afaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I detect dimensions from an image file on my computer?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-afaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-afaq-answer">
								<p><?php esc_html_e( 'Yes. Click Detect From Image to select any local JPG, PNG, WebP, or SVG file—its natural pixel width and height load instantly inside your browser without uploading to any server.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-afaq-item">
							<summary>
								<span class="dnth-afaq-q-left">
									<span class="dnth-afaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I use the generated CSS aspect-ratio and HTML img snippets?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-afaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-afaq-answer">
								<p><?php esc_html_e( 'Apply the CSS aspect-ratio rule to your responsive wrapper or card container, and use the HTML img snippet with explicit width and height attributes to prevent Cumulative Layout Shift (CLS).', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-afaq-item">
							<summary>
								<span class="dnth-afaq-q-left">
									<span class="dnth-afaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my dimensions or image files stored on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-afaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-afaq-answer">
								<p><?php esc_html_e( 'No. Calculations and local image dimension checks run strictly inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-afaq-item">
							<summary>
								<span class="dnth-afaq-q-left">
									<span class="dnth-afaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom responsive UI or WordPress theme work?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-afaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-afaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for responsive frontend engineering, custom layouts, or WordPress development.', 'devnahian' ); ?></p>
								<div class="dnth-afaq-cta-box">
									<span class="dnth-afaq-cta-text"><?php esc_html_e( 'Need responsive UI work or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-afaq-cta-btn">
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

			var wEl = document.getElementById('dnth-a-w');
			var hEl = document.getElementById('dnth-a-h');
			var twEl = document.getElementById('dnth-a-tw');
			var thEl = document.getElementById('dnth-a-th');
			var swapBtn = document.getElementById('dnth-a-swap-btn');
			var fileInput = document.getElementById('dnth-a-file-input');
			var fileLabel = document.getElementById('dnth-a-file-label');
			var bpGrid = document.getElementById('dnth-a-bp-grid');

			var frameEl = document.getElementById('dnth-a-frame');
			var orientEl = document.getElementById('dnth-a-orientation');
			var ratioEl = document.getElementById('dnth-a-ratio');
			var decEl = document.getElementById('dnth-a-dec');
			var scaledEl = document.getElementById('dnth-a-scaled');
			var paddingEl = document.getElementById('dnth-a-padding');
			var cssEl = document.getElementById('dnth-a-css');
			var htmlEl = document.getElementById('dnth-a-html');

			var copyBtn = document.getElementById('dnth-a-copy-btn');
			var copyLabel = document.getElementById('dnth-a-copy-label');
			var copyHtmlBtn = document.getElementById('dnth-a-copy-html-btn');
			var copyHtmlLabel = document.getElementById('dnth-a-copy-html-label');

			var presetBtns = document.querySelectorAll('.dnth-asp-preset-btn');
			var faqDetails = document.querySelectorAll('#dnth-asp-faq details.dnth-afaq-item');

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function gcd(a, b) {
				var x = Math.abs(Math.round(a));
				var y = Math.abs(Math.round(b));
				while (y !== 0) {
					var t = y;
					y = x % y;
					x = t;
				}
				return x || 1;
			}

			function getNearestStandardRatio(dec) {
				var standards = [
					{ label: '21:9 Ultrawide', val: 21 / 9 },
					{ label: '1.91:1 OG / Social', val: 1.90476 },
					{ label: '16:9 HD / Video', val: 16 / 9 },
					{ label: '16:10 Display', val: 16 / 10 },
					{ label: '3:2 Photo', val: 3 / 2 },
					{ label: '4:3 Classic', val: 4 / 3 },
					{ label: '1:1 Square', val: 1 },
					{ label: '4:5 Social Portrait', val: 4 / 5 },
					{ label: '2:3 Vertical Photo', val: 2 / 3 },
					{ label: '9:16 Story / Reel', val: 9 / 16 }
				];
				var best = standards[0];
				var minDiff = Math.abs(dec - best.val);
				for (var i = 1; i < standards.length; i++) {
					var d = Math.abs(dec - standards[i].val);
					if (d < minDiff) {
						minDiff = d;
						best = standards[i];
					}
				}
				return minDiff < 0.03 ? best.label : ('~' + best.label);
			}

			function highlightPreset(w, h) {
				presetBtns.forEach(function(btn) {
					var pw = parseInt(btn.getAttribute('data-w') || '0', 10);
					var ph = parseInt(btn.getAttribute('data-h') || '0', 10);
					if (pw === w && ph === h) btn.classList.add('is-active');
					else btn.classList.remove('is-active');
				});
			}

			function updatePreviewFrame(w, h, ratioText) {
				if (!frameEl) return;
				var maxBoxW = 190;
				var maxBoxH = 112;
				var minBox = 44;
				var ratio = w / h;
				var fw = maxBoxW;
				var fh = Math.round(fw / ratio);

				if (fh > maxBoxH) {
					fh = maxBoxH;
					fw = Math.round(fh * ratio);
				}
				fw = Math.max(minBox, Math.min(maxBoxW, fw));
				fh = Math.max(minBox, Math.min(maxBoxH, fh));

				frameEl.style.width = fw + 'px';
				frameEl.style.height = fh + 'px';
				frameEl.textContent = ratioText;

				if (orientEl) {
					if (w > h) orientEl.textContent = 'Landscape';
					else if (h > w) orientEl.textContent = 'Portrait';
					else orientEl.textContent = 'Square';
				}
			}

			function renderBreakpoints(w, h, tw, th) {
				if (!bpGrid) return;
				var items = [
					{ name: '2x Retina (Target)', width: tw * 2 },
					{ name: 'Mobile (360w)', width: 360 },
					{ name: 'Small Tablet (640w)', width: 640 },
					{ name: 'Tablet (768w)', width: 768 },
					{ name: 'Laptop (1024w)', width: 1024 },
					{ name: 'Desktop (1280w)', width: 1280 }
				];

				bpGrid.innerHTML = '';
				items.forEach(function(bp) {
					var scaledH = Math.max(1, Math.round((bp.width * h) / w));
					var chip = document.createElement('div');
					chip.className = 'dnth-asp-bp-chip';
					chip.innerHTML = '<small>' + bp.name + '</small><strong>' + bp.width + ' &times; ' + scaledH + '</strong>';
					bpGrid.appendChild(chip);
				});
			}

			function syncFromWidth(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				var w = Math.max(1, parseInt(wEl ? wEl.value : 1200, 10) || 1200);
				var h = Math.max(1, parseInt(hEl ? hEl.value : 630, 10) || 630);
				var tw = Math.max(1, parseInt(twEl ? twEl.value : 800, 10) || 800);
				var th = Math.max(1, Math.round((tw * h) / w));

				if (thEl) thEl.value = String(th);
				renderStats(w, h, tw, th);
			}

			function syncFromHeight(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				var w = Math.max(1, parseInt(wEl ? wEl.value : 1200, 10) || 1200);
				var h = Math.max(1, parseInt(hEl ? hEl.value : 630, 10) || 630);
				var th = Math.max(1, parseInt(thEl ? thEl.value : 420, 10) || 420);
				var tw = Math.max(1, Math.round((th * w) / h));

				if (twEl) twEl.value = String(tw);
				renderStats(w, h, tw, th);
			}

			function renderStats(w, h, tw, th) {
				var g = gcd(w, h);
				var rw = Math.round(w / g);
				var rh = Math.round(h / g);
				var ratioStr = rw + ' : ' + rh;
				var dec = w / h;
				var mp = ((tw * th) / 1000000).toFixed(2);
				var padPct = ((h / w) * 100).toFixed(2) + '%';

				highlightPreset(w, h);
				updatePreviewFrame(w, h, ratioStr);
				renderBreakpoints(w, h, tw, th);

				if (ratioEl) ratioEl.textContent = ratioStr;
				if (decEl) decEl.textContent = dec.toFixed(3) + ' (' + getNearestStandardRatio(dec) + ')';
				if (scaledEl) scaledEl.textContent = tw + ' \u00D7 ' + th + ' px (' + mp + ' MP)';
				if (paddingEl) paddingEl.textContent = padPct;
				if (cssEl) cssEl.textContent = 'aspect-ratio: ' + w + ' / ' + h + ';';
				if (htmlEl) htmlEl.textContent = '<img src="image.webp" width="' + tw + '" height="' + th + '" loading="lazy" alt="">';
			}

			[wEl, hEl, twEl].forEach(function(el) {
				if (el) el.addEventListener('input', function() { syncFromWidth(true); });
			});

			if (thEl) {
				thEl.addEventListener('input', function() { syncFromHeight(true); });
			}

			if (swapBtn) {
				swapBtn.addEventListener('click', function() {
					if (!wEl || !hEl) return;
					var temp = wEl.value;
					wEl.value = hEl.value;
					hEl.value = temp;
					syncFromWidth(true);
				});
			}

			presetBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					if (wEl) wEl.value = btn.getAttribute('data-w') || '1920';
					if (hEl) hEl.value = btn.getAttribute('data-h') || '1080';
					syncFromWidth(true);
				});
			});

			if (fileInput) {
				fileInput.addEventListener('change', function() {
					var file = fileInput.files && fileInput.files[0];
					if (!file) return;
					var objUrl = URL.createObjectURL(file);
					var img = new Image();
					img.onload = function() {
						var natW = img.naturalWidth || 1200;
						var natH = img.naturalHeight || 630;
						if (wEl) wEl.value = String(natW);
						if (hEl) hEl.value = String(natH);
						if (fileLabel) fileLabel.textContent = natW + '×' + natH + ' Loaded';
						syncFromWidth(true);
						URL.revokeObjectURL(objUrl);
					};
					img.onerror = function() {
						URL.revokeObjectURL(objUrl);
					};
					img.src = objUrl;
				});
			}

			function bindCopyButton(btn, labelEl, sourceEl, defaultText) {
				if (!btn || !sourceEl) return;
				btn.addEventListener('click', function() {
					var txt = sourceEl.textContent || '';
					if (!txt) return;
					recordToolUsage();
					var done = function() {
						btn.classList.add('is-copied');
						if (labelEl) labelEl.textContent = 'Copied!';
						setTimeout(function() {
							btn.classList.remove('is-copied');
							if (labelEl) labelEl.textContent = defaultText;
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(txt).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			bindCopyButton(copyBtn, copyLabel, cssEl, 'Copy CSS');
			bindCopyButton(copyHtmlBtn, copyHtmlLabel, htmlEl, 'Copy HTML');

			syncFromWidth(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();