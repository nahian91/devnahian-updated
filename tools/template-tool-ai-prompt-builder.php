<?php
/**
 * Template Name: Tool - AI Prompt Architect & Enhancer
 * Description: Client-side AI Prompt Architect & Enhancer that structures rough ideas into Role, Context, Task, Constraints, Few-Shot Examples, and Output Format prompts with dynamic {{variable}} inputs, local auto-save, direct AI launchers, quality scoring, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'AI Prompt Architect & Enhancer', 'devnahian' );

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
			'description'         => 'Free online AI Prompt Architect & Enhancer. Structure rough ideas into Role, Context, Task, Constraints, Examples, and Output Format prompts with dynamic {{variable}} inputs, local auto-save, quality scoring, and one-click AI launchers.',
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
				'Role, Context, Task, Constraints, Examples, and Format prompt builder',
				'Dynamic {{variable}} filler inputs for reusable prompt templates',
				'Markdown, XML, and Plain Text prompt structure modes',
				'Direct launch in ChatGPT, Claude, Gemini, and Perplexity',
				'Real-time prompt quality score, token estimator, local auto-save, and .md/.xml/.txt download',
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
					'name'           => 'How does the AI Prompt Architect improve AI responses?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Large language models give much clearer, more accurate answers when given a specific role, relevant background context, explicit boundaries, and a defined output format instead of a single vague sentence.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Which AI models can I use the generated prompts with?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'The structured Markdown, XML, and plain-text prompts work across ChatGPT, Claude, Gemini, Perplexity, and other text-based AI assistants.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my prompts or project notes saved on the website?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Everything runs locally inside your browser with no server storage or external API calls.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'When should I ask the AI clarifying questions first?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Enabling the clarifying-questions constraint is helpful when a task has multiple valid directions, ambiguous requirements, or missing technical details.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request a custom prompt workflow or browser tool for my team?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you want custom WordPress tools, tailored internal utilities, or workflow support for your site or team, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-prompt-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(124, 58, 237, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-prompt-wrap { padding: 20px 0 68px; } }
		.dnth-prompt-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-prompt-card { padding: 16px; border-radius: 20px; } }
		.dnth-prompt-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-prompt-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-prompt-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f5f3ff;
			border: 1px solid #ddd6fe;
			color: #5b21b6;
			line-height: 1.2;
		}
		.dnth-prompt-pill.is-blue { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-prompt-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-prompt-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-prompt-meta-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Preset Strip */
		.dnth-prompt-presets-bar {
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
		@media (max-width: 640px) { .dnth-prompt-presets-bar { padding: 12px; border-radius: 14px; } }
		.dnth-prompt-presets-label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-prompt-presets { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-preset-chip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 13px;
			min-height: 36px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-preset-chip:hover,
		.dnth-preset-chip:focus-visible {
			border-color: #7c3aed;
			color: #6d28d9;
			background: #f5f3ff;
			outline: none;
		}
		.dnth-preset-chip.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Two-Column Builder Layout */
		.dnth-prompt-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-prompt-grid { grid-template-columns: 1fr; gap: 18px; } }

		.dnth-prompt-form-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-prompt-form-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-pfield { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
		.dnth-pfield label {
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-field-hint { font-size: 11px; font-weight: 600; color: #64748b; }
		.dnth-pinput,
		.dnth-pselect,
		.dnth-ptextarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13.5px;
			font-family: inherit;
			transition: border-color 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-pinput,
		.dnth-pselect { height: 40px; padding: 0 12px; }
		.dnth-ptextarea { padding: 11px 13px; line-height: 1.55; resize: vertical; }
		.dnth-pinput:focus, .dnth-pselect:focus, .dnth-ptextarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-pfield-row-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
		@media (max-width: 600px) { .dnth-pfield-row-2 { grid-template-columns: 1fr; } }

		.dnth-vars-box {
			display: none;
			flex-direction: column;
			gap: 8px;
			background: #f5f3ff;
			border: 1px solid #ddd6fe;
			border-radius: 13px;
			padding: 12px 14px;
		}
		.dnth-vars-box.is-visible { display: flex; }
		.dnth-vars-title { font-size: 12px; font-weight: 800; color: #5b21b6; }
		.dnth-vars-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 8px; }

		.dnth-pchecks { display: flex; flex-direction: column; gap: 8px; padding-top: 4px; }
		.dnth-pcheck-label {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			font-size: 13px;
			font-weight: 600;
			color: #334155;
			cursor: pointer;
			line-height: 1.45;
		}
		.dnth-pcheck-label input {
			accent-color: #0284c7;
			width: 16px;
			height: 16px;
			margin-top: 2px;
			flex-shrink: 0;
			cursor: pointer;
		}

		/* Output Panel */
		.dnth-prompt-out-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-prompt-out-panel { padding: 15px; border-radius: 16px; } }
		.dnth-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-out-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-syntax-tabs {
			display: inline-flex;
			background: #e2e8f0;
			padding: 3px;
			border-radius: 10px;
			gap: 2px;
		}
		.dnth-syntax-tab {
			border: none;
			background: transparent;
			color: #475569;
			font-size: 11.5px;
			font-weight: 700;
			padding: 6px 10px;
			min-height: 32px;
			border-radius: 8px;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-syntax-tab.is-active {
			background: #ffffff;
			color: #0f172a;
			box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
		}
		.dnth-out-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-out-actions { width: 100%; } }
		.dnth-btn-copy {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			padding: 9px 15px;
			min-height: 40px;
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
		@media (max-width: 480px) {
			.dnth-btn-copy,
			.dnth-btn-reset { flex: 1 1 auto; text-align: center; }
		}
		.dnth-btn-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); }
		.dnth-btn-copy.is-copied { background: #15803d; }
		.dnth-btn-reset {
			padding: 8px 13px;
			min-height: 40px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #475569;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-btn-reset:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		.dnth-prompt-output {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 335px;
			padding: 16px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.8px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-prompt-output { min-height: 250px; padding: 13px; font-size: 12.2px; } }
		.dnth-prompt-output:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* Quality Bar & Direct AI Launchers */
		.dnth-quality-wrap {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 13px;
			padding: 11px 14px;
		}
		.dnth-quality-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #334155;
		}
		.dnth-quality-bar-bg {
			width: 100%;
			height: 6px;
			border-radius: 999px;
			background: #e2e8f0;
			overflow: hidden;
		}
		.dnth-quality-bar-fill {
			height: 100%;
			width: 100%;
			background: #10b981;
			border-radius: 999px;
			transition: width 0.25s ease, background 0.25s ease;
		}
		.dnth-ai-launchers {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
			padding-top: 2px;
		}
		.dnth-ai-launch-label { font-size: 12px; font-weight: 700; color: #475569; }
		.dnth-ai-launch-btns { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-ai-launch-btns { width: 100%; } }
		.dnth-ai-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 5px;
			padding: 7px 12px;
			min-height: 36px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12px;
			font-weight: 700;
			text-decoration: none;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-ai-btn { flex: 1 1 calc(50% - 6px); } }
		.dnth-ai-btn:hover { border-color: #0f172a; background: #0f172a; color: #ffffff; }

		.dnth-out-footer {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 600;
			color: #64748b;
		}
		.dnth-readiness-badge {
			padding: 4px 10px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 800;
			background: #dcfce7;
			color: #15803d;
		}
		.dnth-readiness-badge.is-partial { background: #fef3c7; color: #92400e; }

		/* SEO Section Below Tool */
		.dnth-prompt-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-prompt-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-prompt-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-prompt-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-prompt-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-prompt-seo-card p, .dnth-prompt-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-prompt-seo-card p { margin: 0 0 12px; }
		.dnth-prompt-seo-card ol, .dnth-prompt-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-prompt-seo-card li + li { margin-top: 8px; }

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
			background: #ede9fe;
			color: #6d28d9;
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
			<p><?php esc_html_e( 'Turn rough thoughts into clear, well-structured prompts with role, context, constraints, and output formatting for better AI results.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-prompt-wrap">
		<div class="dnth-container">
			<div class="dnth-prompt-card">
				<div class="dnth-prompt-topbar">
					<div class="dnth-prompt-pills">
						<span class="dnth-prompt-pill"><?php esc_html_e( 'Structured Prompt Builder Pro', 'devnahian' ); ?></span>
						<span class="dnth-prompt-pill is-blue"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-prompt-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-prompt-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-prompt-meta-note"><?php esc_html_e( 'ChatGPT, Claude, Gemini, {{variables}} & Auto-Save', 'devnahian' ); ?></span>
				</div>

				<!-- Quick Presets -->
				<div class="dnth-prompt-presets-bar">
					<span class="dnth-prompt-presets-label"><?php esc_html_e( 'Quick Presets:', 'devnahian' ); ?></span>
					<div class="dnth-prompt-presets" role="group" aria-label="<?php esc_attr_e( 'Prompt presets', 'devnahian' ); ?>">
						<button type="button" class="dnth-preset-chip is-active" data-preset="wp-debug"><?php esc_html_e( 'WP / PHP Debug', 'devnahian' ); ?></button>
						<button type="button" class="dnth-preset-chip" data-preset="seo-article"><?php esc_html_e( 'SEO Article Outline', 'devnahian' ); ?></button>
						<button type="button" class="dnth-preset-chip" data-preset="landing-copy"><?php esc_html_e( 'Landing Page Copy', 'devnahian' ); ?></button>
						<button type="button" class="dnth-preset-chip" data-preset="code-review"><?php esc_html_e( 'Code Refactor', 'devnahian' ); ?></button>
						<button type="button" class="dnth-preset-chip" data-preset="data-analysis"><?php esc_html_e( 'Data & SQL Insights', 'devnahian' ); ?></button>
						<button type="button" class="dnth-preset-chip" data-preset="email-outreach"><?php esc_html_e( 'Client Proposal', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Builder Workspace -->
				<div class="dnth-prompt-grid">
					<div class="dnth-prompt-form-panel">
						<div class="dnth-pfield">
							<label for="dnth-p-role">
								<span><?php esc_html_e( '1. AI Role / Expertise', 'devnahian' ); ?></span>
								<span class="dnth-field-hint"><?php esc_html_e( 'Sets domain persona', 'devnahian' ); ?></span>
							</label>
							<input type="text" id="dnth-p-role" class="dnth-pinput" value="Senior WordPress & PHP Engineer" placeholder="e.g., Technical SEO Strategist, Senior Frontend Developer" />
						</div>

						<div class="dnth-pfield">
							<label for="dnth-p-task">
								<span><?php esc_html_e( '2. Main Task / Objective', 'devnahian' ); ?></span>
								<span class="dnth-field-hint"><?php esc_html_e( 'Core goal', 'devnahian' ); ?></span>
							</label>
							<textarea id="dnth-p-task" class="dnth-ptextarea" rows="3" placeholder="What do you want the AI to accomplish?">Diagnose why a custom WordPress query or REST endpoint is running slowly and provide a clean, safe fix.</textarea>
						</div>

						<div class="dnth-pfield">
							<label for="dnth-p-context">
								<span><?php esc_html_e( '3. Context, Stack & Target Audience', 'devnahian' ); ?></span>
								<span class="dnth-field-hint"><?php esc_html_e( 'Supports {{variables}}', 'devnahian' ); ?></span>
							</label>
							<textarea id="dnth-p-context" class="dnth-ptextarea" rows="3" placeholder="Share stack details, audience level, current behavior, or sample data...">WordPress 6.x, PHP 8.2, custom theme with thousands of posts and page caching enabled. Audience is a technical site owner.</textarea>
						</div>

						<!-- Auto-Detected {{variables}} Box -->
						<div class="dnth-vars-box" id="dnth-p-vars-box">
							<span class="dnth-vars-title"><?php esc_html_e( 'Detected Template Variables ({{...}})', 'devnahian' ); ?></span>
							<div class="dnth-vars-grid" id="dnth-p-vars-grid"></div>
						</div>

						<div class="dnth-pfield-row-2">
							<div class="dnth-pfield">
								<label for="dnth-p-tone"><?php esc_html_e( '4. Tone & Style', 'devnahian' ); ?></label>
								<select id="dnth-p-tone" class="dnth-pselect">
									<option value="clear, practical, and technical" selected><?php esc_html_e( 'Clear & Technical', 'devnahian' ); ?></option>
									<option value="concise and direct"><?php esc_html_e( 'Concise & Direct', 'devnahian' ); ?></option>
									<option value="friendly and easy to follow"><?php esc_html_e( 'Friendly & Beginner-Clear', 'devnahian' ); ?></option>
									<option value="persuasive and conversion-focused"><?php esc_html_e( 'Persuasive & Conversion-Focused', 'devnahian' ); ?></option>
									<option value="analytical and objective"><?php esc_html_e( 'Analytical & Data-Driven', 'devnahian' ); ?></option>
								</select>
							</div>

							<div class="dnth-pfield">
								<label for="dnth-p-format"><?php esc_html_e( '5. Output Format', 'devnahian' ); ?></label>
								<select id="dnth-p-format" class="dnth-pselect">
									<option value="structured sections with clear headings and code blocks" selected><?php esc_html_e( 'Sections + Code Blocks', 'devnahian' ); ?></option>
									<option value="numbered step-by-step action plan"><?php esc_html_e( 'Step-by-Step Plan', 'devnahian' ); ?></option>
									<option value="concise bullet points with short explanations"><?php esc_html_e( 'Structured Bullet Points', 'devnahian' ); ?></option>
									<option value="comparison table followed by a short recommendation"><?php esc_html_e( 'Comparison Table + Summary', 'devnahian' ); ?></option>
									<option value="valid JSON object matching the requested fields only"><?php esc_html_e( 'Strict JSON Output', 'devnahian' ); ?></option>
								</select>
							</div>
						</div>

						<div class="dnth-pfield">
							<label for="dnth-p-constraints"><?php esc_html_e( '6. Rules & Constraints', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-constraints" class="dnth-pinput" value="Avoid external plugins unless necessary; explain any trade-offs clearly." placeholder="What should the AI avoid or strictly follow?" />
						</div>

						<div class="dnth-pfield">
							<label for="dnth-p-examples"><?php esc_html_e( '7. Example Input / Output (Optional Few-Shot)', 'devnahian' ); ?></label>
							<textarea id="dnth-p-examples" class="dnth-ptextarea" rows="2" placeholder="Paste an example of desired style or input/output format to guide the AI..."></textarea>
						</div>

						<div class="dnth-pchecks">
							<label class="dnth-pcheck-label">
								<input type="checkbox" id="dnth-p-ask-first" checked />
								<span><?php esc_html_e( 'Ask brief clarifying questions first if critical details are missing', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-pcheck-label">
								<input type="checkbox" id="dnth-p-no-fluff" checked />
								<span><?php esc_html_e( 'Skip generic filler and get straight to useful specifics', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-pcheck-label">
								<input type="checkbox" id="dnth-p-step-reason" />
								<span><?php esc_html_e( 'Think step-by-step and verify edge cases before answering', 'devnahian' ); ?></span>
							</label>
						</div>
					</div>

					<!-- Assembled Prompt Output -->
					<div class="dnth-prompt-out-panel">
						<div class="dnth-out-head">
							<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
								<h2><?php esc_html_e( 'Generated Prompt', 'devnahian' ); ?></h2>
								<div class="dnth-syntax-tabs" role="group" aria-label="<?php esc_attr_e( 'Prompt syntax style', 'devnahian' ); ?>">
									<button type="button" class="dnth-syntax-tab is-active" data-syntax="markdown">Markdown</button>
									<button type="button" class="dnth-syntax-tab" data-syntax="xml">XML (Claude)</button>
									<button type="button" class="dnth-syntax-tab" data-syntax="plain">Plain</button>
								</div>
							</div>
							<div class="dnth-out-actions">
								<button type="button" class="dnth-btn-copy" id="dnth-p-copy-btn">
									<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
									<span id="dnth-p-copy-label"><?php esc_html_e( 'Copy Prompt', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-btn-reset" id="dnth-p-dl-btn"><?php esc_html_e( 'Download', 'devnahian' ); ?></button>
								<button type="button" class="dnth-btn-reset" id="dnth-p-clear-btn"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
							</div>
						</div>

						<!-- Prompt Quality Meter -->
						<div class="dnth-quality-wrap">
							<div class="dnth-quality-top">
								<span><?php esc_html_e( 'Prompt Strength Score', 'devnahian' ); ?></span>
								<span id="dnth-p-score-text">100% — Optimal</span>
							</div>
							<div class="dnth-quality-bar-bg">
								<div class="dnth-quality-bar-fill" id="dnth-p-score-bar"></div>
							</div>
						</div>

						<textarea id="dnth-prompt-output" class="dnth-prompt-output" aria-label="<?php esc_attr_e( 'Assembled AI prompt output', 'devnahian' ); ?>"></textarea>

						<!-- Direct Launch in AI Tools -->
						<div class="dnth-ai-launchers">
							<span class="dnth-ai-launch-label"><?php esc_html_e( 'Copy & open in:', 'devnahian' ); ?></span>
							<div class="dnth-ai-launch-btns">
								<button type="button" class="dnth-ai-btn" data-ai="chatgpt">ChatGPT &#8599;</button>
								<button type="button" class="dnth-ai-btn" data-ai="claude">Claude &#8599;</button>
								<button type="button" class="dnth-ai-btn" data-ai="gemini">Gemini &#8599;</button>
								<button type="button" class="dnth-ai-btn" data-ai="perplexity">Perplexity &#8599;</button>
							</div>
						</div>

						<div class="dnth-out-footer">
							<span id="dnth-p-stats">0 words • 0 chars • ~0 tokens</span>
							<span class="dnth-readiness-badge" id="dnth-p-readiness">Complete Structure</span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & Prompt Engineering Guide -->
			<div class="dnth-prompt-seo">
				<div class="dnth-prompt-seo-grid">
					<div class="dnth-prompt-seo-card">
						<h2><?php esc_html_e( 'How to Write Clear, Reliable AI Prompts', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Start With a Specific Task:', 'devnahian' ); ?></strong> <?php esc_html_e( 'State clearly what outcome you want—such as debugging a function, structuring an article, or summarizing trade-offs.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Provide Real Context:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Include relevant versions, constraints, or target readers so the model does not guess your environment.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Specify Format & Boundaries:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Tell the AI how to organize the answer and what assumptions or edge cases to flag.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-prompt-seo-card">
						<h2><?php esc_html_e( 'Common Prompt Pitfalls to Avoid', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Vague One-Liners:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Phrases like "fix my site" or "write about SEO" leave too much ambiguity about goals and depth.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Conflicting Instructions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Asking for an exhaustive deep dive while also demanding a two-sentence summary forces inconsistent output.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Blindly Trusting Unverified Facts:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Always review code, dates, APIs, and technical claims before shipping them to production.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-prompt-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-pfaq-list" id="dnth-prompt-faq">
						<details class="dnth-pfaq-item" open>
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the AI Prompt Architect improve AI responses?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Structuring a prompt around role, task, context, formatting, and constraints gives the AI clearer parameters so responses are more focused and easier to use.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Which AI models can I use the generated prompts with?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'You can paste or launch the generated prompt directly into ChatGPT, Claude, Gemini, Perplexity, or any other chat interface that accepts plain text, XML, or Markdown.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my prompts or project notes saved on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'No. Prompt assembly, auto-save, word counting, and copying happen completely in your browser with zero server logging of your prompt text.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
									</span>
									<span><?php esc_html_e( 'When should I ask the AI clarifying questions first?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Enabling the clarifying-questions constraint is helpful when a task has multiple valid directions, ambiguous requirements, or missing technical details.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request a custom prompt workflow or browser tool for my team?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Yes. If you want custom WordPress tools, tailored internal utilities, or workflow support for your site or team, reach out directly.', 'devnahian' ); ?></p>
								<div class="dnth-pfaq-cta-box">
									<span class="dnth-pfaq-cta-text"><?php esc_html_e( 'Need custom WordPress features or a tailored browser tool?', 'devnahian' ); ?></span>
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

			var presetChips = document.querySelectorAll('.dnth-preset-chip');
			var syntaxTabs = document.querySelectorAll('.dnth-syntax-tab');
			var aiBtns = document.querySelectorAll('.dnth-ai-btn');
			var roleInput = document.getElementById('dnth-p-role');
			var taskInput = document.getElementById('dnth-p-task');
			var contextInput = document.getElementById('dnth-p-context');
			var varsBox = document.getElementById('dnth-p-vars-box');
			var varsGrid = document.getElementById('dnth-p-vars-grid');
			var toneSelect = document.getElementById('dnth-p-tone');
			var formatSelect = document.getElementById('dnth-p-format');
			var constraintsInput = document.getElementById('dnth-p-constraints');
			var examplesInput = document.getElementById('dnth-p-examples');
			var askFirstCheck = document.getElementById('dnth-p-ask-first');
			var noFluffCheck = document.getElementById('dnth-p-no-fluff');
			var stepReasonCheck = document.getElementById('dnth-p-step-reason');
			var outputArea = document.getElementById('dnth-prompt-output');
			var copyBtn = document.getElementById('dnth-p-copy-btn');
			var copyLabel = document.getElementById('dnth-p-copy-label');
			var dlBtn = document.getElementById('dnth-p-dl-btn');
			var clearBtn = document.getElementById('dnth-p-clear-btn');
			var statsEl = document.getElementById('dnth-p-stats');
			var readinessEl = document.getElementById('dnth-p-readiness');
			var scoreTextEl = document.getElementById('dnth-p-score-text');
			var scoreBarEl = document.getElementById('dnth-p-score-bar');
			var faqDetails = document.querySelectorAll('#dnth-prompt-faq details.dnth-pfaq-item');

			var draftKey = 'dnth_prompt_architect_v1';
			var currentSyntax = 'markdown';
			var varValues = {};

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
						syntax: currentSyntax,
						role: roleInput ? roleInput.value : '',
						task: taskInput ? taskInput.value : '',
						context: contextInput ? contextInput.value : '',
						tone: toneSelect ? toneSelect.value : '',
						format: formatSelect ? formatSelect.value : '',
						constraints: constraintsInput ? constraintsInput.value : '',
						examples: examplesInput ? examplesInput.value : '',
						askFirst: !!(askFirstCheck && askFirstCheck.checked),
						noFluff: !!(noFluffCheck && noFluffCheck.checked),
						stepReason: !!(stepReasonCheck && stepReasonCheck.checked),
						varValues: varValues
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(draftKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (typeof st.syntax === 'string') {
						currentSyntax = st.syntax;
						syntaxTabs.forEach(function(t) {
							t.classList.toggle('is-active', (t.getAttribute('data-syntax') || 'markdown') === currentSyntax);
						});
					}
					if (roleInput && typeof st.role === 'string') roleInput.value = st.role;
					if (taskInput && typeof st.task === 'string') taskInput.value = st.task;
					if (contextInput && typeof st.context === 'string') contextInput.value = st.context;
					if (toneSelect && typeof st.tone === 'string') toneSelect.value = st.tone;
					if (formatSelect && typeof st.format === 'string') formatSelect.value = st.format;
					if (constraintsInput && typeof st.constraints === 'string') constraintsInput.value = st.constraints;
					if (examplesInput && typeof st.examples === 'string') examplesInput.value = st.examples;
					if (askFirstCheck && typeof st.askFirst === 'boolean') askFirstCheck.checked = st.askFirst;
					if (noFluffCheck && typeof st.noFluff === 'boolean') noFluffCheck.checked = st.noFluff;
					if (stepReasonCheck && typeof st.stepReason === 'boolean') stepReasonCheck.checked = st.stepReason;
					if (st.varValues && typeof st.varValues === 'object') varValues = st.varValues;
				} catch (e) {}
			}

			var presets = {
				'wp-debug': {
					role: 'Senior WordPress & PHP Engineer',
					task: 'Diagnose why a custom WordPress query or REST endpoint is running slowly and provide a clean, safe fix.',
					context: 'WordPress 6.x, PHP 8.2, custom theme with thousands of posts and page caching enabled. Audience is a technical site owner.',
					tone: 'clear, practical, and technical',
					format: 'structured sections with clear headings and code blocks',
					constraints: 'Avoid external plugins unless necessary; explain any trade-offs clearly.',
					examples: '',
					askFirst: true,
					noFluff: true,
					stepReason: true
				},
				'seo-article': {
					role: 'Technical SEO Content Strategist',
					task: 'Create a comprehensive, search-intent-aligned article outline on {{topic}} with clear H2/H3 sections, key points to cover, and practical examples.',
					context: 'Targeting {{audience}} searching for actionable how-to guidance with no fluff or keyword stuffing.',
					tone: 'friendly and easy to follow',
					format: 'structured sections with clear headings and code blocks',
					constraints: 'Focus on helpful explanations, realistic examples, and accurate terminology.',
					examples: '',
					askFirst: true,
					noFluff: true,
					stepReason: false
				},
				'landing-copy': {
					role: 'Conversion Copywriter & UX Editor',
					task: 'Draft clear, benefit-driven landing page copy including headline options, subheadline, value pillars, and call-to-action text.',
					context: 'B2B or creator software/service page aimed at busy users who want fast clarity and trust.',
					tone: 'persuasive and conversion-focused',
					format: 'concise bullet points with short explanations',
					constraints: 'Keep claims grounded and avoid exaggerated hype or hollow buzzwords.',
					examples: '',
					askFirst: false,
					noFluff: true,
					stepReason: false
				},
				'code-review': {
					role: 'Staff Frontend & JavaScript Architect',
					task: 'Review the provided code for edge cases, readability, performance issues, and maintainability, then suggest an improved version.',
					context: 'Vanilla JavaScript / CSS running in modern desktop and mobile browsers without heavy frameworks.',
					tone: 'concise and direct',
					format: 'numbered step-by-step action plan',
					constraints: 'Preserve existing behavior and highlight any breaking changes explicitly.',
					examples: '',
					askFirst: true,
					noFluff: true,
					stepReason: true
				},
				'data-analysis': {
					role: 'Senior Data Analyst & SQL Specialist',
					task: 'Analyze the dataset or query logic, identify key anomalies or bottlenecks, and recommend high-impact optimizations.',
					context: 'MySQL / PostgreSQL production schema with millions of rows; executive stakeholders need clear takeaways.',
					tone: 'analytical and objective',
					format: 'comparison table followed by a short recommendation',
					constraints: 'State any assumptions about missing indexes or data distributions upfront.',
					examples: '',
					askFirst: true,
					noFluff: true,
					stepReason: true
				},
				'email-outreach': {
					role: 'B2B Solutions Consultant',
					task: 'Write a concise, personalized project proposal email addressing the client’s pain point, proposed scope, timeline, and next step.',
					context: 'Sending to a busy founder or product manager who receives dozens of generic pitches daily.',
					tone: 'concise and direct',
					format: 'concise bullet points with short explanations',
					constraints: 'Keep under 180 words; focus on measurable outcomes rather than self-praise.',
					examples: '',
					askFirst: false,
					noFluff: true,
					stepReason: false
				}
			};

			function detectVariables(combinedText) {
				var found = [];
				var seen = {};
				var re = /\{\{\s*([a-zA-Z0-9_-]+)\s*\}\}/g;
				var m;
				while ((m = re.exec(combinedText)) !== null) {
					var name = m[1];
					if (!seen[name]) {
						seen[name] = true;
						found.push(name);
					}
				}
				return found;
			}

			function syncVariablesUI(varNames) {
				if (!varsBox || !varsGrid) return;
				if (!varNames.length) {
					varsBox.classList.remove('is-visible');
					varsGrid.innerHTML = '';
					return;
				}
				varsBox.classList.add('is-visible');
				var existingKeys = Array.prototype.map.call(varsGrid.querySelectorAll('input[data-varname]'), function(inp) {
					return inp.getAttribute('data-varname');
				}).join(',');
				if (existingKeys === varNames.join(',')) return;

				varsGrid.innerHTML = '';
				varNames.forEach(function(vName) {
					var inp = document.createElement('input');
					inp.type = 'text';
					inp.className = 'dnth-pinput';
					inp.setAttribute('data-varname', vName);
					inp.placeholder = '{{' + vName + '}} value';
					inp.value = varValues[vName] || '';
					inp.addEventListener('input', function() {
						varValues[vName] = inp.value;
						buildPromptText(true);
					});
					varsGrid.appendChild(inp);
				});
			}

			function substituteVars(str) {
				return String(str || '').replace(/\{\{\s*([a-zA-Z0-9_-]+)\s*\}\}/g, function(full, key) {
					var val = (varValues[key] || '').trim();
					return val ? val : full;
				});
			}

			function buildPromptText(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var rawRole = (roleInput ? roleInput.value : '').trim();
				var rawTask = (taskInput ? taskInput.value : '').trim();
				var rawContext = (contextInput ? contextInput.value : '').trim();
				var rawConstraints = (constraintsInput ? constraintsInput.value : '').trim();
				var rawExamples = (examplesInput ? examplesInput.value : '').trim();

				var varNames = detectVariables([rawRole, rawTask, rawContext, rawConstraints, rawExamples].join('\n'));
				syncVariablesUI(varNames);

				var role = substituteVars(rawRole);
				var task = substituteVars(rawTask);
				var context = substituteVars(rawContext);
				var tone = toneSelect ? toneSelect.value : '';
				var format = formatSelect ? formatSelect.value : '';
				var constraints = substituteVars(rawConstraints);
				var examples = substituteVars(rawExamples);
				var askFirst = askFirstCheck ? askFirstCheck.checked : false;
				var noFluff = noFluffCheck ? noFluffCheck.checked : false;
				var stepReason = stepReasonCheck ? stepReasonCheck.checked : false;

				var rules = [];
				if (tone) rules.push('Use a ' + tone + ' tone.');
				if (format) rules.push('Structure the response as ' + format + '.');
				if (constraints) rules.push(constraints);
				if (noFluff) rules.push('Be direct and skip generic filler or unnecessary preamble.');
				if (stepReason) rules.push('Think step-by-step and double-check edge cases before finalizing.');
				if (askFirst) rules.push('If critical information is missing or ambiguous, ask up to 3 brief clarifying questions before giving the final answer.');

				var assembled = '';

				if (currentSyntax === 'xml') {
					var xmlParts = [];
					if (role) xmlParts.push('<role>\nAct as a ' + role + '.\n</role>');
					if (task) xmlParts.push('<task>\n' + task + '\n</task>');
					if (context) xmlParts.push('<context>\n' + context + '\n</context>');
					if (examples) xmlParts.push('<examples>\n' + examples + '\n</examples>');
					if (rules.length) {
						xmlParts.push('<constraints>\n' + rules.map(function(r) { return '- ' + r; }).join('\n') + '\n</constraints>');
					}
					assembled = xmlParts.join('\n\n').trim();
				} else if (currentSyntax === 'markdown') {
					var mdLines = [];
					if (role) mdLines.push('### Role\nAct as a **' + role + '**.');
					if (task) mdLines.push('### Task\n' + task);
					if (context) mdLines.push('### Context\n' + context);
					if (examples) mdLines.push('### Reference Examples\n' + examples);
					if (rules.length) {
						mdLines.push('### Requirements & Constraints\n' + rules.map(function(r) { return '- ' + r; }).join('\n'));
					}
					assembled = mdLines.join('\n\n').trim();
				} else {
					var plainLines = [];
					if (role) plainLines.push('Role: Act as a ' + role + '.');
					if (task) plainLines.push('\nTask:\n' + task);
					if (context) plainLines.push('\nContext:\n' + context);
					if (examples) plainLines.push('\nExamples:\n' + examples);
					if (rules.length) {
						plainLines.push('\nRequirements & Constraints:\n' + rules.map(function(r) { return '- ' + r; }).join('\n'));
					}
					assembled = plainLines.join('\n').trim();
				}

				if (outputArea) outputArea.value = assembled;

				var words = assembled ? assembled.split(/\s+/).filter(Boolean).length : 0;
				var chars = assembled.length;
				var estTokens = Math.ceil(chars / 4);
				if (statsEl) {
					statsEl.textContent = words + ' words • ' + chars + ' chars • ~' + estTokens + ' tokens';
				}

				var score = 0;
				if (role) score += 20;
				if (task) score += 30;
				if (context) score += 25;
				if (constraints) score += 15;
				if (examples || askFirst || stepReason) score += 10;

				if (scoreBarEl && scoreTextEl) {
					scoreBarEl.style.width = score + '%';
					if (score >= 85) {
						scoreBarEl.style.background = '#10b981';
						scoreTextEl.textContent = score + '% — Optimal';
					} else if (score >= 50) {
						scoreBarEl.style.background = '#f59e0b';
						scoreTextEl.textContent = score + '% — Good (Add Context)';
					} else {
						scoreBarEl.style.background = '#ef4444';
						scoreTextEl.textContent = score + '% — Basic';
					}
				}

				var filledParts = [role, task, context, constraints].filter(Boolean).length;
				if (readinessEl) {
					if (task && filledParts >= 3) {
						readinessEl.textContent = 'Complete Structure';
						readinessEl.classList.remove('is-partial');
					} else if (task || role) {
						readinessEl.textContent = 'Add More Context';
						readinessEl.classList.add('is-partial');
					} else {
						readinessEl.textContent = 'Empty Prompt';
						readinessEl.classList.add('is-partial');
					}
				}

				saveLocalState();
			}

			loadLocalState();

			syntaxTabs.forEach(function(tab) {
				tab.addEventListener('click', function() {
					syntaxTabs.forEach(function(t) { t.classList.remove('is-active'); });
					tab.classList.add('is-active');
					currentSyntax = tab.getAttribute('data-syntax') || 'markdown';
					buildPromptText(true);
				});
			});

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var key = chip.getAttribute('data-preset');
					var data = presets[key];
					if (!data) return;

					presetChips.forEach(function(c) { c.classList.remove('is-active'); });
					chip.classList.add('is-active');

					if (roleInput) roleInput.value = data.role;
					if (taskInput) taskInput.value = data.task;
					if (contextInput) contextInput.value = data.context;
					if (toneSelect) toneSelect.value = data.tone;
					if (formatSelect) formatSelect.value = data.format;
					if (constraintsInput) constraintsInput.value = data.constraints;
					if (examplesInput) examplesInput.value = data.examples || '';
					if (askFirstCheck) askFirstCheck.checked = data.askFirst;
					if (noFluffCheck) noFluffCheck.checked = data.noFluff;
					if (stepReasonCheck) stepReasonCheck.checked = !!data.stepReason;

					buildPromptText(true);
				});
			});

			[roleInput, taskInput, contextInput, toneSelect, formatSelect, constraintsInput, examplesInput, askFirstCheck, noFluffCheck, stepReasonCheck].forEach(function(el) {
				if (!el) return;
				var evt = (el.tagName === 'SELECT' || el.type === 'checkbox') ? 'change' : 'input';
				el.addEventListener(evt, function() { buildPromptText(true); });
			});

			function copyTextSilently(text, onDone) {
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(text).then(onDone).catch(function() {
						outputArea.select();
						try { document.execCommand('copy'); } catch (e) {}
						onDone();
					});
				} else {
					outputArea.select();
					try { document.execCommand('copy'); } catch (e) {}
					onDone();
				}
			}

			if (copyBtn && outputArea) {
				copyBtn.addEventListener('click', function() {
					var text = outputArea.value;
					if (!text) return;
					recordToolUsage();

					copyTextSilently(text, function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Prompt';
						}, 1600);
					});
				});
			}

			aiBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var text = outputArea ? outputArea.value : '';
					if (!text) return;
					recordToolUsage();

					var ai = btn.getAttribute('data-ai');
					var encoded = encodeURIComponent(text);
					var targetUrl = 'https://chatgpt.com/?q=' + encoded;

					if (ai === 'claude') {
						targetUrl = 'https://claude.ai/new?q=' + encoded;
					} else if (ai === 'gemini') {
						targetUrl = 'https://gemini.google.com/app';
					} else if (ai === 'perplexity') {
						targetUrl = 'https://www.perplexity.ai/search?q=' + encoded;
					}

					copyTextSilently(text, function() {
						window.open(targetUrl, '_blank', 'noopener,noreferrer');
					});
				});
			});

			if (dlBtn && outputArea) {
				dlBtn.addEventListener('click', function() {
					var text = outputArea.value;
					if (!text) return;
					recordToolUsage();

					var ext = currentSyntax === 'markdown' ? 'md' : (currentSyntax === 'xml' ? 'xml' : 'txt');
					var blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = 'structured-ai-prompt.' + ext;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
				});
			}

			if (clearBtn) {
				clearBtn.addEventListener('click', function() {
					presetChips.forEach(function(c) { c.classList.remove('is-active'); });
					varValues = {};
					if (roleInput) roleInput.value = '';
					if (taskInput) taskInput.value = '';
					if (contextInput) contextInput.value = '';
					if (constraintsInput) constraintsInput.value = '';
					if (examplesInput) examplesInput.value = '';
					if (askFirstCheck) askFirstCheck.checked = false;
					if (noFluffCheck) noFluffCheck.checked = false;
					if (stepReasonCheck) stepReasonCheck.checked = false;
					buildPromptText(false);
				});
			}

			buildPromptText(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();