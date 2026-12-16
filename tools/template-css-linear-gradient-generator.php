<?php
/**
 * Template Name: Tool - CSS Linear Gradient Generator
 * Description: Client-side CSS linear-gradient generator with color pickers, hex inputs, start/end color stop positions, angle slider/number, swap action, randomizer, gradient & angle presets, live contrast & preview, one-click CSS copy, .CSS export, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'CSS Linear Gradient Generator', 'devnahian' );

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
			'description'         => 'Free online CSS Linear Gradient Generator. Build smooth linear-gradient() backgrounds with color pickers, hex inputs, start/end stop positions, angle slider & presets, swap control, randomizer, live contrast preview, and .CSS export locally in your browser.',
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
				'Generates CSS linear-gradient() rules with two colors, angle, and start/end stop percentages',
				'Syncs visual color pickers with hex inputs, swap button, randomizer, and preset palettes',
				'Live visual preview box with text contrast indicator, class/property toggle, one-click copy, and .CSS export',
				'Zero server upload browser-only CSS linear gradient tool',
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
					'name'           => 'How do I control the direction of a CSS linear gradient?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Adjust the Angle slider or number input (0deg to 360deg) or click an angle preset like 90deg or 135deg.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I enter hex color codes directly as well as using the color picker?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Each color has a visual picker paired with a hex input field so both stay synced.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How do color stop percentages affect a linear gradient?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Start Stop (%) and End Stop (%) control where each color reaches full saturation along the gradient line, letting you create wider smooth blends or sharper transitions.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my chosen colors or gradient settings stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Gradient generation and contrast checks run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom UI styling or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom frontend components, WordPress themes, or web tools.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-lgg-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-lgg-wrap { padding: 20px 0 68px; } }
		.dnth-lgg-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-lgg-card { padding: 16px; border-radius: 20px; } }
		.dnth-lgg-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-lgg-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-lgg-pill {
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
		.dnth-lgg-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-lgg-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-lgg-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-lgg-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Palette Bar */
		.dnth-lgg-palbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 12px 15px;
			margin-bottom: 20px;
		}
		.dnth-lgg-pal-list { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-lgg-pal-lbl {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-right: 2px;
		}
		.dnth-lgg-pal-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 6px 12px;
			min-height: 34px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.14s ease;
		}
		.dnth-lgg-pal-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		/* Grid */
		.dnth-lgg-grid {
			display: grid;
			grid-template-columns: 1fr 1.05fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-lgg-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-lgg-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-lgg-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-lgg-panel-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-lgg-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-lgg-head-actions { display: inline-flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-lgg-swap-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #1e293b;
			padding: 6px 11px;
			min-height: 34px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-lgg-swap-btn:hover,
		.dnth-lgg-swap-btn:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}

		.dnth-lgg-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-lgg-row-2 { grid-template-columns: 1fr; } }

		.dnth-lgg-field {
			display: flex;
			flex-direction: column;
			gap: 7px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 12px 14px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-lgg-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
		}
		.dnth-lgg-val-tag {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11.5px;
			color: #475569;
			font-weight: 700;
		}
		.dnth-lgg-color-row { display: flex; align-items: center; gap: 8px; min-width: 0; }
		.dnth-lgg-color {
			width: 42px;
			height: 40px;
			padding: 2px;
			border: 1px solid #cbd5e1;
			border-radius: 10px;
			background: #ffffff;
			cursor: pointer;
			flex-shrink: 0;
		}
		.dnth-lgg-input {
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
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-lgg-input:focus, .dnth-lgg-code:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-lgg-range {
			width: 100%;
			max-width: 100%;
			accent-color: #0284c7;
			cursor: pointer;
			min-height: 28px;
		}
		.dnth-lgg-presets { display: flex; flex-wrap: wrap; gap: 7px; }
		.dnth-lgg-preset {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 6px 12px;
			min-height: 36px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-lgg-preset:hover,
		.dnth-lgg-preset:focus-visible,
		.dnth-lgg-preset.is-active {
			border-color: #0284c7;
			color: #ffffff;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			outline: none;
		}

		/* Preview & Output */
		.dnth-lgg-preview {
			width: 100%;
			max-width: 100%;
			box-sizing: border-box;
			min-height: 185px;
			border-radius: 16px;
			border: 1px solid #cbd5e1;
			background: linear-gradient(135deg, #0284c7, #0f172a);
			padding: 18px;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			gap: 12px;
			box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2);
		}
		@media (max-width: 640px) { .dnth-lgg-preview { min-height: 155px; padding: 14px; } }
		.dnth-lgg-preview-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-lgg-preview-badge {
			background: rgba(15, 23, 42, 0.5);
			backdrop-filter: blur(6px);
			color: #ffffff;
			border: 1px solid rgba(255, 255, 255, 0.22);
			padding: 4px 10px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-lgg-preview-sample {
			color: #ffffff;
			text-shadow: 0 1px 8px rgba(15, 23, 42, 0.45);
		}
		.dnth-lgg-preview-sample strong { display: block; font-size: 1.05rem; font-weight: 800; margin-bottom: 2px; }
		.dnth-lgg-preview-sample span { font-size: 12.5px; opacity: 0.92; }

		.dnth-lgg-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-lgg-out-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-lgg-out-btns { display: inline-flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-lgg-sec-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 11px;
			min-height: 38px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-lgg-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-lgg-sec-btn.is-active { background: #0f172a; border-color: #0f172a; color: #ffffff; }

		.dnth-lgg-copy {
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
		@media (max-width: 480px) { .dnth-lgg-copy { width: 100%; } }
		.dnth-lgg-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-lgg-copy.is-copied { background: #15803d; }

		.dnth-lgg-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 135px;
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
		@media (max-width: 640px) { .dnth-lgg-code { min-height: 115px; padding: 12px; font-size: 12px; } }
		.dnth-lgg-code:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* SEO & FAQ */
		.dnth-lgg-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-lgg-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-lgg-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-lgg-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-lgg-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-lgg-seo-card p, .dnth-lgg-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-lgg-seo-card p { margin: 0 0 12px; }
		.dnth-lgg-seo-card ol, .dnth-lgg-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-lgg-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-lgfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-lgfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-lgfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-lgfaq-item summary {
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
		@media (max-width: 600px) { .dnth-lgfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-lgfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-lgfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-lgfaq-q-icon {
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
		.dnth-lgfaq-item[open] .dnth-lgfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-lgfaq-chevron {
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
		.dnth-lgfaq-item[open] .dnth-lgfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-lgfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-lgfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-lgfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-lgfaq-cta-box {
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
		.dnth-lgfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-lgfaq-cta-btn {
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
		.dnth-lgfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Pick two colors, angle, and color stops to generate smooth CSS linear-gradient background rules locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-lgg-wrap">
		<div class="dnth-container">
			<div class="dnth-lgg-card">
				<div class="dnth-lgg-topbar">
					<div class="dnth-lgg-pills">
						<span class="dnth-lgg-pill"><?php esc_html_e( 'CSS Linear Gradient Pro', 'devnahian' ); ?></span>
						<span class="dnth-lgg-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-lgg-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-lgg-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-lgg-note"><?php esc_html_e( '2 stops, start/end percentages, angle presets & contrast check', 'devnahian' ); ?></span>
				</div>

				<!-- Palette Presets Bar -->
				<div class="dnth-lgg-palbar">
					<div class="dnth-lgg-pal-list" role="group" aria-label="<?php esc_attr_e( 'Color presets', 'devnahian' ); ?>">
						<span class="dnth-lgg-pal-lbl"><?php esc_html_e( 'Palettes:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-lgg-pal-btn" data-c1="#0284c7" data-c2="#0f172a" data-ang="135">Sky Navy</button>
						<button type="button" class="dnth-lgg-pal-btn" data-c1="#059669" data-c2="#0f766e" data-ang="120">Emerald Teal</button>
						<button type="button" class="dnth-lgg-pal-btn" data-c1="#4f46e5" data-c2="#9333ea" data-ang="135">Indigo Violet</button>
						<button type="button" class="dnth-lgg-pal-btn" data-c1="#ea580c" data-c2="#be123c" data-ang="90">Amber Rose</button>
					</div>
					<button type="button" class="dnth-lgg-swap-btn" id="dnth-g-rand-btn">&#10024; <?php esc_html_e( 'Random', 'devnahian' ); ?></button>
				</div>

				<!-- Workspace -->
				<div class="dnth-lgg-grid">
					<div class="dnth-lgg-panel">
						<div class="dnth-lgg-panel-head">
							<h2><?php esc_html_e( 'Colors & Angle', 'devnahian' ); ?></h2>
							<div class="dnth-lgg-head-actions">
								<button type="button" class="dnth-lgg-swap-btn" id="dnth-g-swap-btn">⇄ <?php esc_html_e( 'Swap Colors', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-lgg-row-2">
							<div class="dnth-lgg-field">
								<label for="dnth-g-c1-hex"><?php esc_html_e( 'Start Color', 'devnahian' ); ?></label>
								<div class="dnth-lgg-color-row">
									<input type="color" id="dnth-g-c1-pick" class="dnth-lgg-color" value="#0284c7" aria-label="<?php esc_attr_e( 'Start color picker', 'devnahian' ); ?>" />
									<input type="text" id="dnth-g-c1-hex" class="dnth-lgg-input" value="#0284c7" maxlength="7" />
								</div>
							</div>
							<div class="dnth-lgg-field">
								<label for="dnth-g-c2-hex"><?php esc_html_e( 'End Color', 'devnahian' ); ?></label>
								<div class="dnth-lgg-color-row">
									<input type="color" id="dnth-g-c2-pick" class="dnth-lgg-color" value="#0f172a" aria-label="<?php esc_attr_e( 'End color picker', 'devnahian' ); ?>" />
									<input type="text" id="dnth-g-c2-hex" class="dnth-lgg-input" value="#0f172a" maxlength="7" />
								</div>
							</div>
						</div>

						<div class="dnth-lgg-field">
							<label for="dnth-g-angle-num"><span><?php esc_html_e( 'Angle (deg)', 'devnahian' ); ?></span><span class="dnth-lgg-val-tag" id="dnth-g-ang-tag">135deg</span></label>
							<input type="range" id="dnth-g-angle-range" class="dnth-lgg-range" min="0" max="360" value="135" />
							<input type="number" id="dnth-g-angle-num" class="dnth-lgg-input" min="0" max="360" value="135" />
						</div>

						<div class="dnth-lgg-row-2">
							<div class="dnth-lgg-field">
								<label for="dnth-g-start-stop"><span><?php esc_html_e( 'Start Stop (%)', 'devnahian' ); ?></span><span class="dnth-lgg-val-tag" id="dnth-g-start-tag">0%</span></label>
								<input type="range" id="dnth-g-start-stop" class="dnth-lgg-range" min="0" max="70" value="0" />
							</div>
							<div class="dnth-lgg-field">
								<label for="dnth-g-mid"><span><?php esc_html_e( 'End Stop (%)', 'devnahian' ); ?></span><span class="dnth-lgg-val-tag" id="dnth-g-mid-tag">100%</span></label>
								<input type="range" id="dnth-g-mid" class="dnth-lgg-range" min="25" max="100" value="100" />
							</div>
						</div>

						<div class="dnth-lgg-presets" role="group" aria-label="<?php esc_attr_e( 'Angle presets', 'devnahian' ); ?>">
							<button type="button" class="dnth-lgg-preset" data-ang="0">0deg</button>
							<button type="button" class="dnth-lgg-preset" data-ang="90">90deg</button>
							<button type="button" class="dnth-lgg-preset is-active" data-ang="135">135deg</button>
							<button type="button" class="dnth-lgg-preset" data-ang="180">180deg</button>
						</div>
					</div>

					<div class="dnth-lgg-panel">
						<div class="dnth-lgg-out-head">
							<h2><?php esc_html_e( 'Live Preview & CSS', 'devnahian' ); ?></h2>
							<div class="dnth-lgg-out-btns">
								<button type="button" class="dnth-lgg-sec-btn is-active" id="dnth-g-fmt-prop"><?php esc_html_e( 'Property', 'devnahian' ); ?></button>
								<button type="button" class="dnth-lgg-sec-btn" id="dnth-g-fmt-cls"><?php esc_html_e( '.banner Class', 'devnahian' ); ?></button>
								<button type="button" class="dnth-lgg-copy" id="dnth-g-copy-btn">
									<span id="dnth-g-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-lgg-sec-btn" id="dnth-g-dl-btn"><?php esc_html_e( '.CSS', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-lgg-preview" id="dnth-g-preview">
							<div class="dnth-lgg-preview-top">
								<span class="dnth-lgg-preview-badge" id="dnth-g-badge">linear-gradient(135deg, #0284c7, #0f172a)</span>
								<span class="dnth-lgg-preview-badge" id="dnth-g-contrast">Contrast: —</span>
							</div>
							<div class="dnth-lgg-preview-sample">
								<strong><?php esc_html_e( 'Surface Preview', 'devnahian' ); ?></strong>
								<span><?php esc_html_e( 'Check contrast and flow across both gradient stops.', 'devnahian' ); ?></span>
							</div>
						</div>

						<textarea id="dnth-g-code" class="dnth-lgg-code" aria-label="<?php esc_attr_e( 'Generated CSS linear-gradient rule', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-lgg-seo">
				<div class="dnth-lgg-seo-grid">
					<div class="dnth-lgg-seo-card">
						<h2><?php esc_html_e( 'How to Create a CSS Linear Gradient', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Start & End Colors or a Palette:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use the color pickers, enter 6-digit hex values, or select a preset palette or Random button.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Set Angle & Stop Positions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Drag the angle slider, type a degree value, pick a preset angle, and tune Start/End stop percentages.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Preview, Copy or Download CSS:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check contrast on the preview card and copy or download the property or .banner class rule.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-lgg-seo-card">
						<h2><?php esc_html_e( 'Gradient Design Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Contrast High Over Text:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check the live contrast badge so headings or buttons placed over the gradient stay legible across both ends.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Pair Complementary or Analogous Hues:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Subtle shifts in hue or lightness often feel cleaner than harsh color jumps.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Match Angle to Layout Flow:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Diagonal angles like 135deg add subtle depth to cards and hero panels.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-lgg-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-lgfaq-list" id="dnth-lgg-faq">
						<details class="dnth-lgfaq-item" open>
							<summary>
								<span class="dnth-lgfaq-q-left">
									<span class="dnth-lgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a10 10 0 0 1 0 20V2z"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I control the direction of a CSS linear gradient?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lgfaq-answer">
								<p><?php esc_html_e( 'Adjust the Angle slider or input (0–360deg) or click a quick preset like 90deg or 135deg.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lgfaq-item">
							<summary>
								<span class="dnth-lgfaq-q-left">
									<span class="dnth-lgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I enter hex color codes directly as well as using the color picker?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lgfaq-answer">
								<p><?php esc_html_e( 'Yes. Each stop has both a color picker and a hex text input that stay in sync.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lgfaq-item">
							<summary>
								<span class="dnth-lgfaq-q-left">
									<span class="dnth-lgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'How do color stop percentages affect a linear gradient?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lgfaq-answer">
								<p><?php esc_html_e( 'Start Stop (%) and End Stop (%) control where each color reaches full intensity along the gradient axis.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lgfaq-item">
							<summary>
								<span class="dnth-lgfaq-q-left">
									<span class="dnth-lgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my chosen colors or gradient settings stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lgfaq-answer">
								<p><?php esc_html_e( 'No. Gradient generation and contrast checks run locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lgfaq-item">
							<summary>
								<span class="dnth-lgfaq-q-left">
									<span class="dnth-lgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom UI styling or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lgfaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom frontend components, WordPress themes, or web tools.', 'devnahian' ); ?></p>
								<div class="dnth-lgfaq-cta-box">
									<span class="dnth-lgfaq-cta-text"><?php esc_html_e( 'Need custom UI or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-lgfaq-cta-btn">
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

			var c1Pick = document.getElementById('dnth-g-c1-pick');
			var c1Hex = document.getElementById('dnth-g-c1-hex');
			var c2Pick = document.getElementById('dnth-g-c2-pick');
			var c2Hex = document.getElementById('dnth-g-c2-hex');
			var swapBtn = document.getElementById('dnth-g-swap-btn');
			var randBtn = document.getElementById('dnth-g-rand-btn');

			var angRange = document.getElementById('dnth-g-angle-range');
			var angNum = document.getElementById('dnth-g-angle-num');
			var angTag = document.getElementById('dnth-g-ang-tag');
			var startStopEl = document.getElementById('dnth-g-start-stop');
			var startTag = document.getElementById('dnth-g-start-tag');
			var midRange = document.getElementById('dnth-g-mid');
			var midTag = document.getElementById('dnth-g-mid-tag');

			var previewEl = document.getElementById('dnth-g-preview');
			var badgeEl = document.getElementById('dnth-g-badge');
			var contrastEl = document.getElementById('dnth-g-contrast');
			var fmtPropBtn = document.getElementById('dnth-g-fmt-prop');
			var fmtClsBtn = document.getElementById('dnth-g-fmt-cls');
			var codeEl = document.getElementById('dnth-g-code');
			var copyBtn = document.getElementById('dnth-g-copy-btn');
			var copyLabel = document.getElementById('dnth-g-copy-label');
			var dlBtn = document.getElementById('dnth-g-dl-btn');

			var presets = document.querySelectorAll('.dnth-lgg-preset');
			var palBtns = document.querySelectorAll('.dnth-lgg-pal-btn');
			var faqDetails = document.querySelectorAll('#dnth-lgg-faq details.dnth-lgfaq-item');

			var codeMode = 'prop';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function normHex(val, fallback) {
				var s = String(val || '').trim();
				if (/^#[0-9a-fA-F]{6}$/.test(s)) return s.toLowerCase();
				if (/^[0-9a-fA-F]{6}$/.test(s)) return '#' + s.toLowerCase();
				return fallback;
			}

			function hexToRgb(hex) {
				var clean = hex.replace('#', '');
				var n = parseInt(clean, 16);
				return { r: (n >> 16) & 255, g: (n >> 8) & 255, b: n & 255 };
			}

			function relLuminance(rgb) {
				var chan = [rgb.r, rgb.g, rgb.b].map(function(v) {
					var s = v / 255;
					return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
				});
				return 0.2126 * chan[0] + 0.7152 * chan[1] + 0.0722 * chan[2];
			}

			function updateContrast(c1, c2) {
				if (!contrastEl) return;
				var avgLum = (relLuminance(hexToRgb(c1)) + relLuminance(hexToRgb(c2))) / 2;
				var ratio = (1.05) / (avgLum + 0.05);
				contrastEl.textContent = 'White Contrast: ' + ratio.toFixed(1) + ':1';
			}

			function syncPresetButtons(deg) {
				presets.forEach(function(btn) {
					var pAng = parseInt(btn.getAttribute('data-ang') || '-1', 10);
					btn.classList.toggle('is-active', pAng === deg);
				});
			}

			function renderGradient(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var c1 = normHex(c1Hex ? c1Hex.value : (c1Pick ? c1Pick.value : '#0284c7'), '#0284c7');
				var c2 = normHex(c2Hex ? c2Hex.value : (c2Pick ? c2Pick.value : '#0f172a'), '#0f172a');
				var rawAng = angNum ? parseInt(angNum.value, 10) : (angRange ? parseInt(angRange.value, 10) : 135);
				var deg = isNaN(rawAng) ? 135 : Math.max(0, Math.min(360, rawAng));
				var sStop = startStopEl ? Math.max(0, Math.min(70, parseInt(startStopEl.value, 10) || 0)) : 0;
				var mid = midRange ? Math.max(25, Math.min(100, parseInt(midRange.value, 10) || 100)) : 100;

				if (c1Pick) c1Pick.value = c1;
				if (c2Pick) c2Pick.value = c2;
				if (c1Hex && document.activeElement !== c1Hex) c1Hex.value = c1;
				if (c2Hex && document.activeElement !== c2Hex) c2Hex.value = c2;
				if (angRange) angRange.value = String(deg);
				if (angNum && document.activeElement !== angNum) angNum.value = String(deg);

				if (angTag) angTag.textContent = deg + 'deg';
				if (startTag) startTag.textContent = sStop + '%';
				if (midTag) midTag.textContent = mid + '%';

				syncPresetButtons(deg);

				var stop1 = sStop > 0 ? (c1 + ' ' + sStop + '%') : c1;
				var stop2 = mid < 100 ? (c2 + ' ' + mid + '%') : c2;
				var gradFn = 'linear-gradient(' + deg + 'deg, ' + stop1 + ', ' + stop2 + ')';

				if (previewEl) previewEl.style.background = gradFn;
				if (badgeEl) badgeEl.textContent = gradFn;
				updateContrast(c1, c2);

				if (codeEl) {
					if (codeMode === 'cls') {
						codeEl.value = '.linear-banner {\n  background: ' + gradFn + ';\n}';
					} else {
						codeEl.value = 'background: ' + gradFn + ';';
					}
				}
			}

			if (c1Pick && c1Hex) {
				c1Pick.addEventListener('input', function() {
					c1Hex.value = c1Pick.value;
					renderGradient(true);
				});
				c1Hex.addEventListener('input', function() {
					if (/^#?[0-9a-fA-F]{6}$/.test(c1Hex.value.trim())) {
						c1Pick.value = normHex(c1Hex.value, '#0284c7');
						renderGradient(true);
					}
				});
				c1Hex.addEventListener('blur', function() {
					c1Hex.value = normHex(c1Hex.value, '#0284c7');
					renderGradient(false);
				});
			}

			if (c2Pick && c2Hex) {
				c2Pick.addEventListener('input', function() {
					c2Hex.value = c2Pick.value;
					renderGradient(true);
				});
				c2Hex.addEventListener('input', function() {
					if (/^#?[0-9a-fA-F]{6}$/.test(c2Hex.value.trim())) {
						c2Pick.value = normHex(c2Hex.value, '#0f172a');
						renderGradient(true);
					}
				});
				c2Hex.addEventListener('blur', function() {
					c2Hex.value = normHex(c2Hex.value, '#0f172a');
					renderGradient(false);
				});
			}

			if (swapBtn && c1Pick && c2Pick && c1Hex && c2Hex) {
				swapBtn.addEventListener('click', function() {
					var temp = c1Pick.value;
					c1Pick.value = c2Pick.value;
					c2Pick.value = temp;
					c1Hex.value = c1Pick.value;
					c2Hex.value = c2Pick.value;
					renderGradient(true);
				});
			}

			if (randBtn) {
				randBtn.addEventListener('click', function() {
					var h1 = Math.floor(Math.random() * 360);
					var h2 = (h1 + 35 + Math.floor(Math.random() * 120)) % 360;
					function hslToHex(h, s, l) {
						s /= 100; l /= 100;
						var k = function(n) { return (n + h / 30) % 12; };
						var a = s * Math.min(l, 1 - l);
						var f = function(n) {
							var val = l - a * Math.max(-1, Math.min(k(n) - 3, Math.min(9 - k(n), 1)));
							return Math.round(255 * val).toString(16).padStart(2, '0');
						};
						return '#' + f(0) + f(8) + f(4);
					}
					if (c1Pick && c1Hex) {
						var hexA = hslToHex(h1, 80, 44);
						c1Pick.value = hexA;
						c1Hex.value = hexA;
					}
					if (c2Pick && c2Hex) {
						var hexB = hslToHex(h2, 75, 22);
						c2Pick.value = hexB;
						c2Hex.value = hexB;
					}
					var rndAng = Math.floor(Math.random() * 361);
					if (angRange) angRange.value = String(rndAng);
					if (angNum) angNum.value = String(rndAng);
					renderGradient(true);
				});
			}

			palBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var p1 = btn.getAttribute('data-c1') || '#0284c7';
					var p2 = btn.getAttribute('data-c2') || '#0f172a';
					var pAng = btn.getAttribute('data-ang') || '135';
					if (c1Pick && c1Hex) { c1Pick.value = p1; c1Hex.value = p1; }
					if (c2Pick && c2Hex) { c2Pick.value = p2; c2Hex.value = p2; }
					if (angRange) angRange.value = pAng;
					if (angNum) angNum.value = pAng;
					renderGradient(true);
				});
			});

			if (angRange && angNum) {
				angRange.addEventListener('input', function() {
					angNum.value = angRange.value;
					renderGradient(true);
				});
				angNum.addEventListener('input', function() { renderGradient(true); });
				angNum.addEventListener('blur', function() { renderGradient(false); });
			}

			if (startStopEl) {
				startStopEl.addEventListener('input', function() { renderGradient(true); });
			}

			if (midRange) {
				midRange.addEventListener('input', function() { renderGradient(true); });
			}

			presets.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var targetDeg = parseInt(btn.getAttribute('data-ang') || '135', 10);
					if (angNum) angNum.value = String(targetDeg);
					if (angRange) angRange.value = String(targetDeg);
					renderGradient(true);
				});
			});

			if (fmtPropBtn && fmtClsBtn) {
				fmtPropBtn.addEventListener('click', function() {
					codeMode = 'prop';
					fmtPropBtn.classList.add('is-active');
					fmtClsBtn.classList.remove('is-active');
					renderGradient(true);
				});
				fmtClsBtn.addEventListener('click', function() {
					codeMode = 'cls';
					fmtClsBtn.classList.add('is-active');
					fmtPropBtn.classList.remove('is-active');
					renderGradient(true);
				});
			}

			if (dlBtn && codeEl) {
				dlBtn.addEventListener('click', function() {
					if (!codeEl.value.trim()) return;
					recordToolUsage();
					var blob = new Blob([codeEl.value + '\n'], { type: 'text/css;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'linear-gradient.css';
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
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy CSS';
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

			renderGradient(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();