<?php
/**
 * Template Name: Tool - AI Prompt Builder (Text, Image & Video)
 * Description: Client-side structured AI prompt builder for text assistants, image generators, and video scenes with role/persona controls, natural vs structured Markdown output, aspect ratio & camera chips, prompt quality meter, local saved library, shareable URL, TXT download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'AI Prompt Builder (Text, Image & Video)', 'devnahian' );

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
			'description'         => 'Free online AI Prompt Builder for Text, Image & Video generators. Build structured Markdown or natural prompts with AI personas, aspect ratios, camera motion presets, quality scoring, saved prompt library, and TXT export locally in your browser.',
			'applicationCategory' => 'UtilitiesApplication',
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
				'Structured prompt builder for Text, Image, and Video AI models',
				'Supports both Natural Paragraph and Structured Markdown prompt formats',
				'Includes AI Role/Persona presets, aspect ratio chips, and camera/pacing controls',
				'Live prompt specificity meter, word/character/token counter, and local saved prompt library',
				'Shareable URL parameters, TXT export, and one-click copy running locally in browser',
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
					'name'           => 'How does this AI prompt builder help if I do not want to write code?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'You fill in clear fields like subject or goal, role or visual style, framing or format, and optional exclusions, then copy a structured prompt ready for your AI tool.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What is the difference between Natural and Structured Markdown output?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Natural mode combines your inputs into clean flowing sentences, while Structured Markdown organizes them into labeled sections (Role, Task, Style, Format, Constraints) that complex LLMs follow reliably.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I use the same builder for text, image, and video prompts?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Switch between Text Prompt, Image Prompt, and Video Prompt at the top to tailor fields, presets, aspect ratios, and camera motion options for each format.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my prompt ideas or saved prompts stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Prompts are assembled locally inside your browser, and saved prompts stay exclusively in your browser local storage.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom web tools or WordPress solutions?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom web tools, content workflows, or WordPress development.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-prb-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-prb-wrap { padding: 20px 0 68px; } }
		.dnth-prb-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-prb-card { padding: 16px; border-radius: 20px; } }
		.dnth-prb-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-prb-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-prb-pill {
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
		.dnth-prb-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-prb-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-prb-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-prb-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Mode Bar */
		.dnth-prb-bar {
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
		@media (max-width: 640px) { .dnth-prb-bar { padding: 12px; border-radius: 14px; } }
		.dnth-prb-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) { .dnth-prb-modes { width: auto; } }
		.dnth-prb-mode-btn {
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
			transition: all 0.16s ease;
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}
		@media (max-width: 640px) { .dnth-prb-mode-btn { flex: 1 1 auto; padding: 8px 12px; } }
		.dnth-prb-mode-btn:hover,
		.dnth-prb-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-prb-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}
		.dnth-prb-format-switch {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #cbd5e1;
			border-radius: 11px;
			padding: 3px;
		}
		.dnth-prb-fmt-btn {
			appearance: none;
			border: none;
			background: transparent;
			color: #475569;
			padding: 6px 11px;
			border-radius: 8px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-prb-fmt-btn.is-active {
			background: #0284c7;
			color: #ffffff;
		}

		/* Grid */
		.dnth-prb-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-prb-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-prb-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-prb-panel { padding: 15px; border-radius: 16px; gap: 13px; } }
		.dnth-prb-presets { display: flex; gap: 7px; flex-wrap: wrap; }
		.dnth-prb-chip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 12px;
			min-height: 34px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-prb-chip:hover,
		.dnth-prb-chip:focus-visible,
		.dnth-prb-chip.is-active {
			border-color: #0284c7;
			color: #ffffff;
			background: #0284c7;
			outline: none;
		}
		.dnth-prb-quick-modifiers {
			display: flex;
			align-items: center;
			gap: 6px;
			flex-wrap: wrap;
		}
		.dnth-prb-mod-lbl {
			font-size: 11.5px;
			font-weight: 700;
			color: #64748b;
		}
		.dnth-prb-mod-chip {
			appearance: none;
			border: 1px solid #e2e8f0;
			background: #f8fafc;
			color: #334155;
			padding: 4px 9px;
			border-radius: 8px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.14s ease;
		}
		.dnth-prb-mod-chip:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}
		.dnth-prb-field { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
		.dnth-prb-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-prb-input {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 42px;
			padding: 0 12px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13.5px;
			font-weight: 600;
			transition: border-color 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-prb-input:focus,
		.dnth-prb-textarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-prb-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-prb-out-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-prb-out-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-prb-out-actions { width: 100%; } }
		.dnth-prb-sec-btn {
			padding: 8px 12px;
			min-height: 38px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-prb-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-prb-sec-btn.is-saved { border-color: #15803d; color: #15803d; background: #ecfdf5; }
		.dnth-prb-copy {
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
		@media (max-width: 480px) { .dnth-prb-sec-btn, .dnth-prb-copy { flex: 1 1 auto; } }
		.dnth-prb-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-prb-copy.is-copied { background: #15803d; }

		.dnth-prb-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 250px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: inherit;
			font-size: 13.8px;
			line-height: 1.68;
			resize: vertical;
			box-shadow: inset 0 1px 3px rgba(15, 23, 42, 0.03);
		}
		@media (max-width: 640px) { .dnth-prb-textarea { min-height: 215px; padding: 13px; font-size: 13.2px; } }
		.dnth-prb-meta {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
		}
		.dnth-prb-quality-badge {
			padding: 3px 10px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 800;
			background: #dcfce7;
			color: #15803d;
			border: 1px solid #86efac;
		}
		.dnth-prb-quality-badge.is-mid {
			background: #fef3c7;
			color: #92400e;
			border-color: #fcd34d;
		}

		/* Saved Prompts Strip */
		.dnth-prb-saved-box {
			border-top: 1px dashed #cbd5e1;
			padding-top: 12px;
			display: none;
			flex-direction: column;
			gap: 8px;
		}
		.dnth-prb-saved-box.has-items { display: flex; }
		.dnth-prb-saved-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			font-size: 12px;
			font-weight: 800;
			color: #334155;
		}
		.dnth-prb-saved-list {
			display: flex;
			flex-wrap: wrap;
			gap: 7px;
		}
		.dnth-prb-saved-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			background: #f1f5f9;
			border: 1px solid #cbd5e1;
			border-radius: 999px;
			padding: 4px 10px;
			font-size: 11.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-prb-saved-load {
			appearance: none;
			border: none;
			background: transparent;
			color: #0369a1;
			font-weight: 800;
			cursor: pointer;
			padding: 0;
		}
		.dnth-prb-saved-del {
			appearance: none;
			border: none;
			background: transparent;
			color: #94a3b8;
			font-weight: 800;
			cursor: pointer;
			padding: 0 2px;
		}
		.dnth-prb-saved-del:hover { color: #dc2626; }

		/* SEO & FAQ */
		.dnth-prb-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-prb-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-prb-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-prb-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-prb-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-prb-seo-card p, .dnth-prb-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-prb-seo-card p { margin: 0 0 12px; }
		.dnth-prb-seo-card ol, .dnth-prb-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-prb-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-pfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-pfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-pfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-pfaq-item summary {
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
		@media (max-width: 600px) { .dnth-pfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-pfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-pfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-pfaq-q-icon {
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
		.dnth-pfaq-item[open] .dnth-pfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-pfaq-chevron {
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
		.dnth-pfaq-item[open] .dnth-pfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-pfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-pfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-pfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-pfaq-cta-box {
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
		.dnth-pfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-pfaq-cta-btn {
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
		.dnth-pfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Build clear natural or structured Markdown prompts for text tasks, image scenes, and video shots—with presets, quality checks, and a local saved library.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-prb-wrap">
		<div class="dnth-container">
			<div class="dnth-prb-card">
				<div class="dnth-prb-topbar">
					<div class="dnth-prb-pills">
						<span class="dnth-prb-pill"><?php esc_html_e( 'AI Prompt Builder Pro', 'devnahian' ); ?></span>
						<span class="dnth-prb-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-prb-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-prb-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-prb-note"><?php esc_html_e( 'Natural & Structured Markdown Prompts • Saved Library', 'devnahian' ); ?></span>
				</div>

				<!-- Mode & Format Switcher Bar -->
				<div class="dnth-prb-bar">
					<div class="dnth-prb-modes" role="group" aria-label="<?php esc_attr_e( 'Prompt category', 'devnahian' ); ?>">
						<button type="button" class="dnth-prb-mode-btn is-active" data-pmode="text"><?php esc_html_e( 'Text Prompt', 'devnahian' ); ?></button>
						<button type="button" class="dnth-prb-mode-btn" data-pmode="image"><?php esc_html_e( 'Image Prompt', 'devnahian' ); ?></button>
						<button type="button" class="dnth-prb-mode-btn" data-pmode="video"><?php esc_html_e( 'Video Prompt', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-prb-format-switch" role="group" aria-label="<?php esc_attr_e( 'Output structure format', 'devnahian' ); ?>">
						<button type="button" class="dnth-prb-fmt-btn is-active" data-pfmt="natural"><?php esc_html_e( 'Natural Prose', 'devnahian' ); ?></button>
						<button type="button" class="dnth-prb-fmt-btn" data-pfmt="markdown"><?php esc_html_e( 'Structured Markdown', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-prb-grid">
					<div class="dnth-prb-panel">
						<div class="dnth-prb-presets" id="dnth-p-presets" aria-label="<?php esc_attr_e( 'Quick presets', 'devnahian' ); ?>"></div>

						<div class="dnth-prb-field">
							<label for="dnth-p-role" id="dnth-p-lbl-0"><?php esc_html_e( 'AI Role / Persona (Optional)', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-role" class="dnth-prb-input" placeholder="<?php esc_attr_e( 'e.g., Senior Technical Writer, UI Designer...', 'devnahian' ); ?>" />
						</div>

						<div class="dnth-prb-field">
							<label for="dnth-p-subject" id="dnth-p-lbl-1"><?php esc_html_e( 'Topic or Task', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-subject" class="dnth-prb-input" />
						</div>

						<div class="dnth-prb-field">
							<label for="dnth-p-style" id="dnth-p-lbl-2"><?php esc_html_e( 'Tone or Style', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-style" class="dnth-prb-input" />
						</div>

						<div class="dnth-prb-field">
							<label for="dnth-p-extra" id="dnth-p-lbl-3"><?php esc_html_e( 'Output Format & Audience', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-extra" class="dnth-prb-input" />
							<div class="dnth-prb-quick-modifiers" id="dnth-p-modifiers"></div>
						</div>

						<div class="dnth-prb-field">
							<label for="dnth-p-avoid" id="dnth-p-lbl-4"><?php esc_html_e( 'Things to Avoid (Optional)', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-avoid" class="dnth-prb-input" />
						</div>
					</div>

					<div class="dnth-prb-panel">
						<div class="dnth-prb-out-head">
							<h2><?php esc_html_e( 'Generated Prompt', 'devnahian' ); ?></h2>
							<div class="dnth-prb-out-actions">
								<button type="button" class="dnth-prb-copy" id="dnth-p-copy-btn">
									<span id="dnth-p-copy-label"><?php esc_html_e( 'Copy Prompt', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-prb-sec-btn" id="dnth-p-save-btn">
									<span id="dnth-p-save-label"><?php esc_html_e( 'Save', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-prb-sec-btn" id="dnth-p-share-btn">
									<span id="dnth-p-share-label"><?php esc_html_e( 'Share', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-prb-sec-btn" id="dnth-p-dl-btn"><?php esc_html_e( '.TXT', 'devnahian' ); ?></button>
								<button type="button" class="dnth-prb-sec-btn" id="dnth-p-reset-btn"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
							</div>
						</div>

						<textarea id="dnth-p-output" class="dnth-prb-textarea" aria-label="<?php esc_attr_e( 'Generated AI prompt', 'devnahian' ); ?>"></textarea>

						<div class="dnth-prb-meta">
							<span id="dnth-p-stats">0 words • 0 chars • ~0 tokens</span>
							<span class="dnth-prb-quality-badge" id="dnth-p-quality"><?php esc_html_e( 'Rich & Specific', 'devnahian' ); ?></span>
						</div>

						<div class="dnth-prb-saved-box" id="dnth-p-saved-box">
							<div class="dnth-prb-saved-head">
								<span><?php esc_html_e( 'Saved Prompts (Browser Local):', 'devnahian' ); ?></span>
							</div>
							<div class="dnth-prb-saved-list" id="dnth-p-saved-list"></div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-prb-seo">
				<div class="dnth-prb-seo-grid">
					<div class="dnth-prb-seo-card">
						<h2><?php esc_html_e( 'How to Build Better Prompts Quickly', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Text, Image, or Video & Output Style:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select your target AI medium and choose between Natural Prose or Structured Markdown sections.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Fill in Role, Subject, Style & Constraints:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use presets or quick aspect-ratio and format chips to eliminate vague instructions.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy, Save to Library, or Share:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the prompt in one click, save reusable templates locally, or share a pre-filled URL.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-prb-seo-card">
						<h2><?php esc_html_e( 'Practical Prompting Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Use Structured Markdown for Complex Tasks:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Separating Role, Task, Format, and Constraints helps text assistants follow multi-step rules accurately.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Specify Framing & Motion for Visual AI:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Adding aspect ratios (16:9, 9:16) and camera movement (slow push-in, dolly pan) keeps scenes consistent.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Review & Edit Outputs:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Always verify facts, brand voice, and visual details before publishing.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-prb-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-pfaq-list" id="dnth-prb-faq">
						<details class="dnth-pfaq-item" open>
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'How does this AI prompt builder help if I do not want to write code?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'You fill in simple guided fields and copy a structured prompt ready to paste directly into your AI assistant, image generator, or video model.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'What is the difference between Natural Prose and Structured Markdown?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Natural Prose outputs smooth, readable sentences ideal for image and video generators, while Structured Markdown organizes instructions into clear headings (Role, Task, Style, Format, Constraints) for complex text tasks.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I use the same builder for text, image, and video prompts?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Yes. Switch between Text Prompt, Image Prompt, and Video Prompt anytime—each mode adapts its presets, field labels, and quick modifier chips automatically.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my prompt ideas or saved prompts stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'No. Prompts are built locally in your browser, and any saved prompts remain strictly inside your browser local storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom web tools or WordPress solutions?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom web tools, content workflows, or WordPress development.', 'devnahian' ); ?></p>
								<div class="dnth-pfaq-cta-box">
									<span class="dnth-pfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-pfaq-cta-btn">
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

			var modeBtns = document.querySelectorAll('.dnth-prb-mode-btn');
			var fmtBtns = document.querySelectorAll('.dnth-prb-fmt-btn');
			var presetsWrap = document.getElementById('dnth-p-presets');
			var modifiersWrap = document.getElementById('dnth-p-modifiers');

			var lbl0 = document.getElementById('dnth-p-lbl-0');
			var lbl1 = document.getElementById('dnth-p-lbl-1');
			var lbl2 = document.getElementById('dnth-p-lbl-2');
			var lbl3 = document.getElementById('dnth-p-lbl-3');
			var lbl4 = document.getElementById('dnth-p-lbl-4');

			var roleEl = document.getElementById('dnth-p-role');
			var subjEl = document.getElementById('dnth-p-subject');
			var styleEl = document.getElementById('dnth-p-style');
			var extraEl = document.getElementById('dnth-p-extra');
			var avoidEl = document.getElementById('dnth-p-avoid');
			var outEl = document.getElementById('dnth-p-output');

			var resetBtn = document.getElementById('dnth-p-reset-btn');
			var copyBtn = document.getElementById('dnth-p-copy-btn');
			var copyLabel = document.getElementById('dnth-p-copy-label');
			var saveBtn = document.getElementById('dnth-p-save-btn');
			var saveLabel = document.getElementById('dnth-p-save-label');
			var shareBtn = document.getElementById('dnth-p-share-btn');
			var shareLabel = document.getElementById('dnth-p-share-label');
			var dlBtn = document.getElementById('dnth-p-dl-btn');

			var statsEl = document.getElementById('dnth-p-stats');
			var qualityEl = document.getElementById('dnth-p-quality');
			var savedBox = document.getElementById('dnth-p-saved-box');
			var savedList = document.getElementById('dnth-p-saved-list');
			var faqDetails = document.querySelectorAll('#dnth-prb-faq details.dnth-pfaq-item');

			var storageKey = 'dnth_saved_prompts_v1';
			var presetsByMode = {
				text: [
					{
						label: 'Newsletter Outline',
						role: 'Senior Content Strategist',
						subject: 'Weekly newsletter outline on practical productivity habits',
						style: 'clear, concise, and encouraging',
						extra: 'bulleted sections with actionable takeaways for busy creators',
						avoid: 'fluff, generic cliches, and overly long intros'
					},
					{
						label: 'Product Comparison',
						role: 'Technical Solutions Architect',
						subject: 'Side-by-side comparison of two static site hosting workflows',
						style: 'objective, technical, and easy to scan',
						extra: 'markdown table followed by a short recommendation summary',
						avoid: 'marketing hype or unverified claims'
					},
					{
						label: 'SEO Blog Brief',
						role: 'SEO Editorial Lead',
						subject: 'Comprehensive article outline on Core Web Vitals optimization for WordPress',
						style: 'authoritative, practical, and developer-friendly',
						extra: 'H2/H3 heading structure with target intent and key takeaways',
						avoid: 'keyword stuffing or surface-level filler'
					}
				],
				image: [
					{
						label: 'Editorial Desk',
						role: 'Commercial Architectural Photographer',
						subject: 'Minimalist wooden desk setup beside a sunlit window with a laptop and ceramic cup',
						style: 'warm natural daylight, editorial architectural photography',
						extra: 'medium wide framing, 16:9 aspect ratio, sharp focus',
						avoid: 'clutter, harsh flash, text overlays, watermarks'
					},
					{
						label: '3D Isometric Icon',
						role: '3D Product Illustrator',
						subject: 'Clean isometric 3D studio render of a code editor window and cloud sync badge',
						style: 'soft studio lighting, matte clay and glass textures, pastel sky backdrop',
						extra: 'centered composition, 1:1 square, generous margin',
						avoid: 'busy background noise, distorted geometry, low-res artifacts'
					},
					{
						label: 'Product Hero Shot',
						role: 'Studio Advertising Photographer',
						subject: 'Matte black wireless headphones resting on dark slate stone with subtle rim reflection',
						style: 'dramatic low-key studio lighting, crisp specular highlights',
						extra: 'eye-level macro framing, 4:5 portrait, shallow depth of field',
						avoid: 'plastic glare, crooked horizon, messy reflections'
					}
				],
				video: [
					{
						label: 'Cafe Pour Shot',
						role: 'Commercial Cinematographer',
						subject: 'Barista pouring steamed milk into a stoneware cup on a quiet morning counter',
						style: 'soft golden morning sunlight, calm atmospheric mood',
						extra: 'slow push-in camera movement, 5s duration, 24fps pacing',
						avoid: 'jerky handheld shake, sudden jump cuts, harsh shadows'
					},
					{
						label: 'Tech Workspace',
						role: 'Brand Film Director',
						subject: 'Close-up of hands typing on a mechanical keyboard beside a glowing monitor at dusk',
						style: 'cool ambient rim light with warm desk lamp accent',
						extra: 'smooth lateral dolly pan, 24fps cinematic pacing, 16:9',
						avoid: 'motion blur smear, flickering lights, text distortion'
					},
					{
						label: 'Aerial Coastline',
						role: 'Aerial Drone Operator',
						subject: 'Turquoise ocean waves gently rolling onto a quiet rocky coastline at sunrise',
						style: 'misty golden hour light, serene natural color grade',
						extra: 'slow forward aerial glide, 10s duration, steady horizon',
						avoid: 'fast whips, over-saturated colors, compression artifacts'
					}
				]
			};

			var modifiersByMode = {
				text: ['Markdown Table', 'Bullet Points', 'Step-by-Step Guide', 'Under 300 Words'],
				image: ['16:9 Widescreen', '1:1 Square', '9:16 Vertical', '85mm Lens, Shallow DOF'],
				video: ['Slow Push-In', 'Lateral Dolly Pan', '5s • 24fps', '10s • 60fps Smooth']
			};

			var mode = 'text';
			var outFormat = 'natural';
			var activePresetIdx = 0;

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function renderPresets() {
				if (!presetsWrap) return;
				presetsWrap.innerHTML = '';
				var list = presetsByMode[mode] || presetsByMode.text;
				list.forEach(function(item, idx) {
					var btn = document.createElement('button');
					btn.type = 'button';
					btn.className = 'dnth-prb-chip' + (idx === activePresetIdx ? ' is-active' : '');
					btn.textContent = item.label;
					btn.addEventListener('click', function() {
						activePresetIdx = idx;
						if (roleEl) roleEl.value = item.role || '';
						if (subjEl) subjEl.value = item.subject || '';
						if (styleEl) styleEl.value = item.style || '';
						if (extraEl) extraEl.value = item.extra || '';
						if (avoidEl) avoidEl.value = item.avoid || '';
						renderPresets();
						buildPrompt(true);
					});
					presetsWrap.appendChild(btn);
				});
			}

			function renderModifiers() {
				if (!modifiersWrap) return;
				modifiersWrap.innerHTML = '';
				var lbl = document.createElement('span');
				lbl.className = 'dnth-prb-mod-lbl';
				lbl.textContent = 'Quick add:';
				modifiersWrap.appendChild(lbl);

				var mods = modifiersByMode[mode] || [];
				mods.forEach(function(modText) {
					var chip = document.createElement('button');
					chip.type = 'button';
					chip.className = 'dnth-prb-mod-chip';
					chip.textContent = '+ ' + modText;
					chip.addEventListener('click', function() {
						if (!extraEl) return;
						var cur = extraEl.value.trim();
						if (cur.toLowerCase().indexOf(modText.toLowerCase()) === -1) {
							extraEl.value = cur ? (cur + ', ' + modText) : modText;
							activePresetIdx = -1;
							renderPresets();
							buildPrompt(true);
						}
					});
					modifiersWrap.appendChild(chip);
				});
			}

			function updateFieldLabels() {
				if (mode === 'image') {
					if (lbl0) lbl0.textContent = 'Visual Perspective / Role (Optional)';
					if (lbl1) lbl1.textContent = 'Main Subject & Setting';
					if (lbl2) lbl2.textContent = 'Visual Style & Lighting';
					if (lbl3) lbl3.textContent = 'Framing, Lens & Aspect Ratio';
					if (lbl4) lbl4.textContent = 'Exclude / Negative Details (Optional)';
				} else if (mode === 'video') {
					if (lbl0) lbl0.textContent = 'Director / Cinematography Style (Optional)';
					if (lbl1) lbl1.textContent = 'Scene Action & Setting';
					if (lbl2) lbl2.textContent = 'Mood & Lighting';
					if (lbl3) lbl3.textContent = 'Camera Motion, Duration & Pacing';
					if (lbl4) lbl4.textContent = 'Avoid in Shot (Optional)';
				} else {
					if (lbl0) lbl0.textContent = 'AI Role / Persona (Optional)';
					if (lbl1) lbl1.textContent = 'Topic or Task';
					if (lbl2) lbl2.textContent = 'Tone or Style';
					if (lbl3) lbl3.textContent = 'Output Format & Audience';
					if (lbl4) lbl4.textContent = 'Constraints / Avoid (Optional)';
				}
			}

			function applyModeDefaults(isUserInteraction) {
				activePresetIdx = 0;
				var list = presetsByMode[mode] || presetsByMode.text;
				var first = list[0];
				if (first) {
					if (roleEl) roleEl.value = first.role || '';
					if (subjEl) subjEl.value = first.subject || '';
					if (styleEl) styleEl.value = first.style || '';
					if (extraEl) extraEl.value = first.extra || '';
					if (avoidEl) avoidEl.value = first.avoid || '';
				}
				updateFieldLabels();
				renderPresets();
				renderModifiers();
				buildPrompt(isUserInteraction);
			}

			function updateQualityMeter() {
				if (!qualityEl) return;
				var filled = 0;
				if (roleEl && roleEl.value.trim()) filled++;
				if (subjEl && subjEl.value.trim().length > 8) filled++;
				if (styleEl && styleEl.value.trim()) filled++;
				if (extraEl && extraEl.value.trim()) filled++;
				if (avoidEl && avoidEl.value.trim()) filled++;

				if (filled >= 4) {
					qualityEl.textContent = '✓ Rich & Specific (' + filled + '/5 fields)';
					qualityEl.classList.remove('is-mid');
				} else {
					qualityEl.textContent = 'Basic (' + filled + '/5 fields)';
					qualityEl.classList.add('is-mid');
				}
			}

			function buildPrompt(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var rl = roleEl ? roleEl.value.trim() : '';
				var s = (subjEl ? subjEl.value.trim() : '') || 'your subject';
				var st = (styleEl ? styleEl.value.trim() : '') || 'clear and natural';
				var ex = (extraEl ? extraEl.value.trim() : '') || 'clean structure';
				var av = avoidEl ? avoidEl.value.trim() : '';
				var promptText = '';

				if (outFormat === 'markdown') {
					var sections = [];
					if (rl) sections.push('## Role\nAct as a ' + rl + '.');
					if (mode === 'image') {
						sections.push('## Subject & Scene\n' + s);
						sections.push('## Visual Style & Lighting\n' + st);
						sections.push('## Composition & Aspect Ratio\n' + ex);
					} else if (mode === 'video') {
						sections.push('## Scene Action\n' + s);
						sections.push('## Mood & Lighting\n' + st);
						sections.push('## Camera Motion & Pacing\n' + ex);
					} else {
						sections.push('## Task\nCreate ' + s + '.');
						sections.push('## Tone & Style\n' + st);
						sections.push('## Output Format & Audience\n' + ex);
					}
					if (av) sections.push('## Constraints & Exclusions\nAvoid: ' + av);
					promptText = sections.join('\n\n');
				} else {
					if (mode === 'image') {
						promptText = (rl ? ('Shot from the perspective of a ' + rl + ': ') : '') +
							s + '. Style and lighting: ' + st + '. Composition and format: ' + ex + '.';
						if (av) promptText += ' Avoid: ' + av + '.';
					} else if (mode === 'video') {
						promptText = (rl ? ('Directed by a ' + rl + ': ') : '') +
							'Video clip of ' + s + '. Mood and lighting: ' + st + '. Camera motion and pacing: ' + ex + '.';
						if (av) promptText += ' Avoid: ' + av + '.';
					} else {
						promptText = (rl ? ('Act as a ' + rl + '. ') : '') +
							'Create ' + s + '. Use a ' + st + ' tone and present the output as ' + ex + '.';
						if (av) promptText += ' Avoid ' + av + '.';
					}
				}

				if (outEl) outEl.value = promptText;
				updateStatsFromText(promptText);
				updateQualityMeter();
			}

			function updateStatsFromText(txt) {
				if (!statsEl) return;
				var words = txt.trim() ? txt.trim().split(/\s+/).length : 0;
				var estTokens = Math.max(0, Math.round(txt.length / 4));
				statsEl.textContent = words + ' words • ' + txt.length + ' chars • ~' + estTokens + ' tokens';
			}

			function loadSavedLibrary() {
				if (!savedBox || !savedList) return;
				var items = [];
				try {
					items = JSON.parse(localStorage.getItem(storageKey) || '[]');
				} catch (e) { items = []; }

				savedList.innerHTML = '';
				if (!Array.isArray(items) || !items.length) {
					savedBox.classList.remove('has-items');
					return;
				}
				savedBox.classList.add('has-items');

				items.forEach(function(item, idx) {
					var pill = document.createElement('span');
					pill.className = 'dnth-prb-saved-pill';

					var loadBtn = document.createElement('button');
					loadBtn.type = 'button';
					loadBtn.className = 'dnth-prb-saved-load';
					loadBtn.textContent = item.title || ('Saved #' + (idx + 1));
					loadBtn.addEventListener('click', function() {
						mode = item.mode || 'text';
						outFormat = item.outFormat || 'natural';
						modeBtns.forEach(function(b) {
							b.classList.toggle('is-active', b.getAttribute('data-pmode') === mode);
						});
						fmtBtns.forEach(function(b) {
							b.classList.toggle('is-active', b.getAttribute('data-pfmt') === outFormat);
						});
						if (roleEl) roleEl.value = item.role || '';
						if (subjEl) subjEl.value = item.subject || '';
						if (styleEl) styleEl.value = item.style || '';
						if (extraEl) extraEl.value = item.extra || '';
						if (avoidEl) avoidEl.value = item.avoid || '';
						activePresetIdx = -1;
						updateFieldLabels();
						renderPresets();
						renderModifiers();
						buildPrompt(true);
					});

					var delBtn = document.createElement('button');
					delBtn.type = 'button';
					delBtn.className = 'dnth-prb-saved-del';
					delBtn.setAttribute('aria-label', 'Remove saved prompt');
					delBtn.textContent = '×';
					delBtn.addEventListener('click', function() {
						items.splice(idx, 1);
						try { localStorage.setItem(storageKey, JSON.stringify(items)); } catch (e) {}
						loadSavedLibrary();
					});

					pill.appendChild(loadBtn);
					pill.appendChild(delBtn);
					savedList.appendChild(pill);
				});
			}

			function initFromUrlOrDefaults() {
				var params = new URLSearchParams(window.location.search);
				var qMode = params.get('mode');
				var qFmt = params.get('fmt');
				if (qMode && ['text', 'image', 'video'].indexOf(qMode) !== -1) {
					mode = qMode;
					modeBtns.forEach(function(b) {
						b.classList.toggle('is-active', b.getAttribute('data-pmode') === mode);
					});
				}
				if (qFmt && ['natural', 'markdown'].indexOf(qFmt) !== -1) {
					outFormat = qFmt;
					fmtBtns.forEach(function(b) {
						b.classList.toggle('is-active', b.getAttribute('data-pfmt') === outFormat);
					});
				}

				if (params.has('s')) {
					activePresetIdx = -1;
					if (roleEl) roleEl.value = params.get('r') || '';
					if (subjEl) subjEl.value = params.get('s') || '';
					if (styleEl) styleEl.value = params.get('st') || '';
					if (extraEl) extraEl.value = params.get('ex') || '';
					if (avoidEl) avoidEl.value = params.get('av') || '';
					updateFieldLabels();
					renderPresets();
					renderModifiers();
					buildPrompt(false);
					return;
				}

				applyModeDefaults(false);
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-pmode') || 'text';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					applyModeDefaults(true);
				});
			});

			fmtBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					outFormat = btn.getAttribute('data-pfmt') || 'natural';
					fmtBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					buildPrompt(true);
				});
			});

			[roleEl, subjEl, styleEl, extraEl, avoidEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener('input', function() {
					activePresetIdx = -1;
					renderPresets();
					buildPrompt(true);
				});
			});

			if (outEl) {
				outEl.addEventListener('input', function() {
					updateStatsFromText(outEl.value);
				});
			}

			if (resetBtn) {
				resetBtn.addEventListener('click', function() {
					activePresetIdx = -1;
					renderPresets();
					if (roleEl) roleEl.value = '';
					if (subjEl) subjEl.value = '';
					if (styleEl) styleEl.value = '';
					if (extraEl) extraEl.value = '';
					if (avoidEl) avoidEl.value = '';
					if (outEl) outEl.value = '';
					updateStatsFromText('');
					updateQualityMeter();
					if (subjEl) subjEl.focus();
				});
			}

			if (saveBtn) {
				saveBtn.addEventListener('click', function() {
					recordToolUsage();
					var items = [];
					try {
						items = JSON.parse(localStorage.getItem(storageKey) || '[]');
					} catch (e) { items = []; }

					var shortTitle = (subjEl && subjEl.value.trim())
						? subjEl.value.trim().slice(0, 26) + (subjEl.value.trim().length > 26 ? '...' : '')
						: (mode.toUpperCase() + ' Prompt');

					items.unshift({
						title: '[' + mode.toUpperCase() + '] ' + shortTitle,
						mode: mode,
						outFormat: outFormat,
						role: roleEl ? roleEl.value : '',
						subject: subjEl ? subjEl.value : '',
						style: styleEl ? styleEl.value : '',
						extra: extraEl ? extraEl.value : '',
						avoid: avoidEl ? avoidEl.value : ''
					});
					items = items.slice(0, 8);
					try { localStorage.setItem(storageKey, JSON.stringify(items)); } catch (e) {}
					loadSavedLibrary();

					saveBtn.classList.add('is-saved');
					if (saveLabel) saveLabel.textContent = 'Saved!';
					setTimeout(function() {
						saveBtn.classList.remove('is-saved');
						if (saveLabel) saveLabel.textContent = 'Save';
					}, 1400);
				});
			}

			if (shareBtn) {
				shareBtn.addEventListener('click', function() {
					recordToolUsage();
					var url = new URL(window.location.href.split('?')[0]);
					url.searchParams.set('mode', mode);
					url.searchParams.set('fmt', outFormat);
					if (roleEl && roleEl.value.trim()) url.searchParams.set('r', roleEl.value.trim());
					if (subjEl && subjEl.value.trim()) url.searchParams.set('s', subjEl.value.trim());
					if (styleEl && styleEl.value.trim()) url.searchParams.set('st', styleEl.value.trim());
					if (extraEl && extraEl.value.trim()) url.searchParams.set('ex', extraEl.value.trim());
					if (avoidEl && avoidEl.value.trim()) url.searchParams.set('av', avoidEl.value.trim());

					var done = function() {
						shareBtn.classList.add('is-saved');
						if (shareLabel) shareLabel.textContent = 'Copied!';
						setTimeout(function() {
							shareBtn.classList.remove('is-saved');
							if (shareLabel) shareLabel.textContent = 'Share';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(url.toString()).then(done).catch(function() { done(); });
					} else { done(); }
				});
			}

			if (dlBtn && outEl) {
				dlBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
					var blob = new Blob([outEl.value + '\n'], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'ai-' + mode + '-prompt.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Prompt';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(outEl.value).then(done).catch(function() {
							outEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						outEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			initFromUrlOrDefaults();
			loadSavedLibrary();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();