<?php
/**
 * Template Name: Tool - JSON Formatter, Validator & Minifier
 * Description: Client-side JSON formatter, syntax validator, auto-repairer, interactive collapsible tree viewer with Expand/Collapse All and JSONPath copy, string escaper, and minifier with file upload, local auto-save, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'JSON Formatter, Validator & Minifier', 'devnahian' );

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
			'description'         => 'Free online JSON Formatter, Validator & Minifier. Format, validate, auto-repair, inspect as an interactive tree with JSONPath copy, and minify JSON payloads locally in your browser with zero server upload.',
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
				'JSON beautifier with 2-space, 4-space, and tab indentation',
				'One-click JSON syntax auto-repair for trailing commas and single quotes',
				'Interactive collapsible JSON tree viewer with Expand/Collapse All and JSONPath copy',
				'JSON minifier, string escape/unescape, and alphabetical key sorting',
				'Local .json file upload, local auto-save, and .json download with zero server upload',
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
					'name'           => 'How does this JSON formatter and validator work?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It parses and formats your JSON directly inside your browser using native JavaScript JSON.parse and JSON.stringify, reporting syntax errors immediately without sending data to a server.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why is standard JSON strict about quotes and commas?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'RFC 8259 JSON requires double quotes around property names and strings and does not allow trailing commas after the last element in an object or array.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'When should I minify JSON instead of beautifying it?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Beautifying makes JSON easier for humans to read and debug, while minifying removes extra whitespace to reduce payload size during API responses or configuration storage.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is my JSON payload stored or logged on this website?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All JSON validation, auto-save, formatting, and minification occur locally in your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help with custom WordPress APIs or developer tools?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress endpoints, theme development, or tailored browser utilities, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-jf-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(124, 58, 237, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-jf-wrap { padding: 20px 0 68px; } }
		.dnth-jf-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-jf-card { padding: 16px; border-radius: 20px; } }
		.dnth-jf-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-jf-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-jf-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
			line-height: 1.2;
		}
		.dnth-jf-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-jf-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-jf-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-jf-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Action Toolbar */
		.dnth-jf-toolbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 20px;
		}
		@media (max-width: 640px) { .dnth-jf-toolbar { padding: 12px; border-radius: 14px; } }
		.dnth-jf-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 640px) { .dnth-jf-actions { width: 100%; } }
		.dnth-jf-btn {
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
		@media (max-width: 640px) { .dnth-jf-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-jf-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-jf-btn.is-primary {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
		}
		.dnth-jf-btn.is-primary:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); border-color: #0f172a; color: #ffffff; }
		.dnth-jf-toolbar-right { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
		.dnth-jf-check {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			font-size: 12.5px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
		}
		.dnth-jf-check input { accent-color: #0284c7; width: 16px; height: 16px; cursor: pointer; }
		.dnth-jf-indent-wrap {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			font-size: 12.5px;
			font-weight: 700;
			color: #334155;
		}
		.dnth-jf-select {
			height: 38px;
			padding: 0 10px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 700;
		}

		/* Status Banner */
		.dnth-jf-status {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding: 12px 16px;
			border-radius: 13px;
			margin-bottom: 18px;
			font-size: 13px;
			font-weight: 700;
			background: #dcfce7;
			border: 1px solid #86efac;
			color: #166534;
		}
		.dnth-jf-status.is-error { background: #fef2f2; border-color: #fecaca; color: #b91c1c; }
		.dnth-jf-status.is-empty { background: #f1f5f9; border-color: #cbd5e1; color: #475569; }
		.dnth-jf-repair-btn {
			appearance: none;
			border: none;
			background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);
			color: #ffffff;
			padding: 6px 13px;
			min-height: 34px;
			border-radius: 9px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			display: none;
			box-shadow: 0 4px 10px rgba(124, 58, 237, 0.24);
		}
		.dnth-jf-repair-btn.is-visible { display: inline-flex; align-items: center; gap: 5px; }
		.dnth-jf-repair-btn:hover { background: #5b21b6; }

		/* Two-Column Editor */
		.dnth-jf-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; }
		@media (max-width: 900px) { .dnth-jf-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-jf-pane {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-jf-pane { padding: 15px; border-radius: 16px; } }
		.dnth-jf-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-jf-pane-head h2 { margin: 0; font-size: 1.06rem; font-weight: 800; color: #0f172a; }
		.dnth-jf-view-tabs {
			display: inline-flex;
			background: #e2e8f0;
			padding: 3px;
			border-radius: 9px;
			gap: 2px;
		}
		.dnth-jf-view-tab {
			border: none;
			background: transparent;
			color: #475569;
			font-size: 11.5px;
			font-weight: 700;
			padding: 4px 10px;
			min-height: 28px;
			border-radius: 7px;
			cursor: pointer;
		}
		.dnth-jf-view-tab.is-active {
			background: #ffffff;
			color: #0f172a;
			box-shadow: 0 1px 2px rgba(15, 23, 42, 0.1);
		}
		.dnth-jf-mini-btns { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-jf-mini-btns { width: 100%; } }
		.dnth-jf-mini-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 11px;
			min-height: 36px;
			border-radius: 9px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-jf-mini-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-jf-mini-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-jf-mini-btn.is-dark {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
		}
		.dnth-jf-mini-btn.is-dark:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); border-color: #0f172a; color: #ffffff; }
		.dnth-jf-mini-btn.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }

		.dnth-jf-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 350px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.6px;
			line-height: 1.62;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-jf-textarea { min-height: 240px; padding: 13px; font-size: 12px; } }
		.dnth-jf-textarea:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* Tree Viewer */
		.dnth-jf-tree-wrap { display: none; flex-direction: column; gap: 8px; min-width: 0; }
		.dnth-jf-tree-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-jf-tree-hint { font-size: 11.5px; font-weight: 700; color: #64748b; }
		.dnth-jf-tree {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 315px;
			max-height: 440px;
			overflow: auto;
			padding: 14px;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.68;
		}
		.dnth-tree-node { padding-left: 16px; border-left: 1px dashed #cbd5e1; margin-left: 4px; }
		.dnth-tree-row { display: flex; align-items: baseline; gap: 6px; padding: 1px 0; }
		.dnth-tree-toggle {
			cursor: pointer;
			user-select: none;
			font-weight: 800;
			color: #0284c7;
			background: none;
			border: none;
			padding: 0 4px;
			min-width: 22px;
			min-height: 22px;
			font-family: inherit;
		}
		.dnth-tree-key { color: #6d28d9; font-weight: 700; cursor: pointer; }
		.dnth-tree-key:hover { text-decoration: underline; }
		.dnth-tree-str { color: #15803d; }
		.dnth-tree-num { color: #0369a1; font-weight: 700; }
		.dnth-tree-bool { color: #b45309; font-weight: 700; }
		.dnth-tree-null { color: #94a3b8; font-style: italic; }

		.dnth-jf-meta {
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

		/* SEO Content & FAQ */
		.dnth-jf-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-jf-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-jf-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-jf-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-jf-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-jf-seo-card p, .dnth-jf-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-jf-seo-card p { margin: 0 0 12px; }
		.dnth-jf-seo-card ol, .dnth-jf-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-jf-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-jfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-jfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-jfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-jfaq-item summary {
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
		@media (max-width: 600px) { .dnth-jfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-jfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-jfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-jfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #e0f2fe;
			color: #0284c7;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-jfaq-item[open] .dnth-jfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-jfaq-chevron {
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
		.dnth-jfaq-item[open] .dnth-jfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-jfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-jfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-jfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-jfaq-cta-box {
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
		.dnth-jfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-jfaq-cta-btn {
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
		.dnth-jfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Format, validate, auto-repair, inspect as a tree, and minify JSON payloads instantly inside your browser with zero server upload.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-jf-wrap">
		<div class="dnth-container">
			<div class="dnth-jf-card">
				<div class="dnth-jf-topbar">
					<div class="dnth-jf-pills">
						<span class="dnth-jf-pill"><?php esc_html_e( 'JSON Formatter & Validator Pro', 'devnahian' ); ?></span>
						<span class="dnth-jf-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-jf-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-jf-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-jf-note"><?php esc_html_e( 'RFC 8259 JSON validation, Auto-Repair, Tree & Auto-Save', 'devnahian' ); ?></span>
				</div>

				<!-- Action Toolbar -->
				<div class="dnth-jf-toolbar">
					<div class="dnth-jf-actions">
						<button type="button" class="dnth-jf-btn is-primary" id="dnth-jf-beautify"><?php esc_html_e( 'Beautify / Format', 'devnahian' ); ?></button>
						<button type="button" class="dnth-jf-btn" id="dnth-jf-minify"><?php esc_html_e( 'Minify', 'devnahian' ); ?></button>
						<button type="button" class="dnth-jf-btn" id="dnth-jf-escape"><?php esc_html_e( 'Escape String', 'devnahian' ); ?></button>
						<button type="button" class="dnth-jf-btn" id="dnth-jf-unescape"><?php esc_html_e( 'Unescape', 'devnahian' ); ?></button>
						<button type="button" class="dnth-jf-btn" id="dnth-jf-sample"><?php esc_html_e( 'Load Sample', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-jf-toolbar-right">
						<label class="dnth-jf-check">
							<input type="checkbox" id="dnth-jf-sort-keys" />
							<span><?php esc_html_e( 'Sort Keys (A–Z)', 'devnahian' ); ?></span>
						</label>

						<div class="dnth-jf-indent-wrap">
							<label for="dnth-jf-indent"><?php esc_html_e( 'Indent:', 'devnahian' ); ?></label>
							<select id="dnth-jf-indent" class="dnth-jf-select">
								<option value="2" selected><?php esc_html_e( '2 Spaces', 'devnahian' ); ?></option>
								<option value="4"><?php esc_html_e( '4 Spaces', 'devnahian' ); ?></option>
								<option value="tab"><?php esc_html_e( 'Tab', 'devnahian' ); ?></option>
							</select>
						</div>
					</div>
				</div>

				<!-- Validation Status Banner -->
				<div class="dnth-jf-status" id="dnth-jf-status" role="status" aria-live="polite">
					<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
						<span id="dnth-jf-status-msg"><?php esc_html_e( 'Valid JSON', 'devnahian' ); ?></span>
						<button type="button" class="dnth-jf-repair-btn" id="dnth-jf-repair-btn"><?php esc_html_e( 'Auto-Fix Syntax', 'devnahian' ); ?></button>
					</div>
					<span id="dnth-jf-root-kind"></span>
				</div>

				<!-- Input / Output Editor -->
				<div class="dnth-jf-grid">
					<div class="dnth-jf-pane">
						<div class="dnth-jf-pane-head">
							<h2><?php esc_html_e( 'Raw JSON Input', 'devnahian' ); ?></h2>
							<div class="dnth-jf-mini-btns">
								<input type="file" id="dnth-jf-file-input" accept=".json,.txt,application/json" style="display:none;" />
								<button type="button" class="dnth-jf-mini-btn" id="dnth-jf-upload-btn"><?php esc_html_e( 'Upload .JSON', 'devnahian' ); ?></button>
								<button type="button" class="dnth-jf-mini-btn" id="dnth-jf-clear"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
							</div>
						</div>
						<textarea id="dnth-jf-input" class="dnth-jf-textarea" aria-label="<?php esc_attr_e( 'Raw JSON input', 'devnahian' ); ?>">{
  "site": "example.com",
  "tool": "JSON Formatter",
  "clientSide": true,
  "features": ["beautify", "validate", "auto-repair", "tree-view", "minify"]
}</textarea>
						<div class="dnth-jf-meta">
							<span id="dnth-jf-in-size">0 B • 0 lines</span>
						</div>
					</div>

					<div class="dnth-jf-pane">
						<div class="dnth-jf-pane-head">
							<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
								<h2><?php esc_html_e( 'Output', 'devnahian' ); ?></h2>
								<div class="dnth-jf-view-tabs" role="group" aria-label="<?php esc_attr_e( 'Output view mode', 'devnahian' ); ?>">
									<button type="button" class="dnth-jf-view-tab is-active" data-jfview="code">Code</button>
									<button type="button" class="dnth-jf-view-tab" data-jfview="tree">Tree View</button>
								</div>
							</div>
							<div class="dnth-jf-mini-btns">
								<button type="button" class="dnth-jf-mini-btn" id="dnth-jf-use-out"><?php esc_html_e( 'Use as Input', 'devnahian' ); ?></button>
								<button type="button" class="dnth-jf-mini-btn" id="dnth-jf-dl"><?php esc_html_e( 'Download .JSON', 'devnahian' ); ?></button>
								<button type="button" class="dnth-jf-mini-btn is-dark" id="dnth-jf-copy">
									<span id="dnth-jf-copy-label"><?php esc_html_e( 'Copy Output', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
						<textarea id="dnth-jf-output" class="dnth-jf-textarea" aria-label="<?php esc_attr_e( 'Formatted or minified JSON output', 'devnahian' ); ?>"></textarea>
						<div class="dnth-jf-tree-wrap" id="dnth-jf-tree-wrap">
							<div class="dnth-jf-tree-bar">
								<span class="dnth-jf-tree-hint"><?php esc_html_e( 'Tap any key to copy its JSONPath', 'devnahian' ); ?></span>
								<div class="dnth-jf-mini-btns">
									<button type="button" class="dnth-jf-mini-btn" id="dnth-jf-expand-all"><?php esc_html_e( 'Expand All', 'devnahian' ); ?></button>
									<button type="button" class="dnth-jf-mini-btn" id="dnth-jf-collapse-all"><?php esc_html_e( 'Collapse All', 'devnahian' ); ?></button>
								</div>
							</div>
							<div id="dnth-jf-tree" class="dnth-jf-tree" aria-label="<?php esc_attr_e( 'Interactive JSON tree view', 'devnahian' ); ?>"></div>
						</div>
						<div class="dnth-jf-meta">
							<span id="dnth-jf-out-size">0 B • 0 lines</span>
							<span id="dnth-jf-diff-label"></span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & Developer Guide -->
			<div class="dnth-jf-seo">
				<div class="dnth-jf-seo-grid">
					<div class="dnth-jf-seo-card">
						<h2><?php esc_html_e( 'How to Format, Validate & Minify JSON', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste or Upload Your JSON Payload:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter an API response or upload a .json file into the left editor—validation runs automatically as you type.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Auto-Repair, Beautify, or Inspect Tree:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use Auto-Fix Syntax to clean up trailing commas or single quotes, switch to Tree View to collapse nested objects, or click Minify.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Download:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the result to your clipboard or download a .json file directly from your browser.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-jf-seo-card">
						<h2><?php esc_html_e( 'Common JSON Syntax Errors to Watch For', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Trailing Commas:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Leaving a comma after the last property in an object or last item in an array is valid in JavaScript objects but invalid in JSON.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Single Quotes or Unquoted Keys:', 'devnahian' ); ?></strong> <?php esc_html_e( 'JSON keys and string values must use standard double quotes (").', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Comments or Escaped Payloads:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use the Unescape button if your JSON is wrapped inside an escaped string literal from logs or APIs.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-jf-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-jfaq-list" id="dnth-json-faq">
						<details class="dnth-jfaq-item" open>
							<summary>
								<span class="dnth-jfaq-q-left">
									<span class="dnth-jfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'How does this JSON formatter and validator work?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-jfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-jfaq-answer">
								<p><?php esc_html_e( 'It validates and formats your input locally in your browser using JavaScript without sending any data to a remote server.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-jfaq-item">
							<summary>
								<span class="dnth-jfaq-q-left">
									<span class="dnth-jfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Why is standard JSON strict about quotes and commas?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-jfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-jfaq-answer">
								<p><?php esc_html_e( 'Standard JSON follows RFC 8259 rules, requiring double quotes for keys and strings and disallowing trailing commas.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-jfaq-item">
							<summary>
								<span class="dnth-jfaq-q-left">
									<span class="dnth-jfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="14" y2="12"/><line x1="4" y1="18" x2="18" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'When should I minify JSON instead of beautifying it?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-jfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-jfaq-answer">
								<p><?php esc_html_e( 'Beautifying makes JSON easier for humans to read and debug, while minifying removes extra whitespace to reduce payload size during API responses or configuration storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-jfaq-item">
							<summary>
								<span class="dnth-jfaq-q-left">
									<span class="dnth-jfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Is my JSON payload stored or logged on this website?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-jfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-jfaq-answer">
								<p><?php esc_html_e( 'No. Everything happens client-side in your browser with zero server storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-jfaq-item">
							<summary>
								<span class="dnth-jfaq-q-left">
									<span class="dnth-jfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help with custom WordPress APIs or developer tools?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-jfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-jfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress endpoints, theme development, or tailored browser utilities, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-jfaq-cta-box">
									<span class="dnth-jfaq-cta-text"><?php esc_html_e( 'Need custom WordPress APIs or a tailored developer tool?', 'devnahian' ); ?></span>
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

			var inputEl = document.getElementById('dnth-jf-input');
			var outputEl = document.getElementById('dnth-jf-output');
			var treeWrapEl = document.getElementById('dnth-jf-tree-wrap');
			var treeEl = document.getElementById('dnth-jf-tree');
			var expandAllBtn = document.getElementById('dnth-jf-expand-all');
			var collapseAllBtn = document.getElementById('dnth-jf-collapse-all');
			var beautifyBtn = document.getElementById('dnth-jf-beautify');
			var minifyBtn = document.getElementById('dnth-jf-minify');
			var escapeBtn = document.getElementById('dnth-jf-escape');
			var unescapeBtn = document.getElementById('dnth-jf-unescape');
			var sampleBtn = document.getElementById('dnth-jf-sample');
			var repairBtn = document.getElementById('dnth-jf-repair-btn');
			var sortKeysEl = document.getElementById('dnth-jf-sort-keys');
			var indentEl = document.getElementById('dnth-jf-indent');
			var uploadBtn = document.getElementById('dnth-jf-upload-btn');
			var fileInput = document.getElementById('dnth-jf-file-input');
			var clearBtn = document.getElementById('dnth-jf-clear');
			var useOutBtn = document.getElementById('dnth-jf-use-out');
			var dlBtn = document.getElementById('dnth-jf-dl');
			var copyBtn = document.getElementById('dnth-jf-copy');
			var copyLabel = document.getElementById('dnth-jf-copy-label');
			var viewTabs = document.querySelectorAll('.dnth-jf-view-tab');

			var statusBox = document.getElementById('dnth-jf-status');
			var statusMsg = document.getElementById('dnth-jf-status-msg');
			var rootKind = document.getElementById('dnth-jf-root-kind');
			var inSizeEl = document.getElementById('dnth-jf-in-size');
			var outSizeEl = document.getElementById('dnth-jf-out-size');
			var diffLabel = document.getElementById('dnth-jf-diff-label');
			var faqDetails = document.querySelectorAll('#dnth-json-faq details.dnth-jfaq-item');

			var draftKey = 'dnth_json_formatter_draft_v1';
			var latestParsedData = null;
			var currentViewMode = 'code';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			var samplePayload = {
				id: 104,
				project: 'Free Tools Hub',
				active: true,
				metrics: {
					clientSide: true,
					serverQueries: 0
				},
				tags: ['wordpress', 'json', 'developer']
			};

			function saveLocalState() {
				try {
					localStorage.setItem(draftKey, JSON.stringify({
						text: inputEl ? inputEl.value : '',
						sortKeys: !!(sortKeysEl && sortKeysEl.checked),
						indent: indentEl ? indentEl.value : '2'
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(draftKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (inputEl && typeof st.text === 'string') inputEl.value = st.text;
					if (sortKeysEl && typeof st.sortKeys === 'boolean') sortKeysEl.checked = st.sortKeys;
					if (indentEl && typeof st.indent === 'string') indentEl.value = st.indent;
				} catch (e) {}
			}

			function copyTextSilently(text) {
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(text).catch(function() {});
				} else {
					var ta = document.createElement('textarea');
					ta.value = text;
					document.body.appendChild(ta);
					ta.select();
					try { document.execCommand('copy'); } catch (e) {}
					document.body.removeChild(ta);
				}
			}

			function sortObjectKeys(val) {
				if (Array.isArray(val)) {
					return val.map(sortObjectKeys);
				}
				if (val !== null && typeof val === 'object') {
					var sorted = {};
					Object.keys(val).sort().forEach(function(k) {
						sorted[k] = sortObjectKeys(val[k]);
					});
					return sorted;
				}
				return val;
			}

			function formatBytes(bytes) {
				if (!bytes || bytes <= 0) return '0 B';
				if (bytes < 1024) return bytes + ' B';
				return (bytes / 1024).toFixed(1) + ' KB';
			}

			function getIndentValue() {
				if (!indentEl) return 2;
				if (indentEl.value === 'tab') return '\t';
				var n = parseInt(indentEl.value, 10);
				return isNaN(n) ? 2 : n;
			}

			function updateSizeStats() {
				var rawIn = inputEl ? inputEl.value : '';
				var rawOut = outputEl ? outputEl.value : '';
				var inBytes = new Blob([rawIn]).size;
				var outBytes = new Blob([rawOut]).size;
				var inLines = rawIn ? rawIn.split(/\r?\n/).length : 0;
				var outLines = rawOut ? rawOut.split(/\r?\n/).length : 0;

				if (inSizeEl) {
					inSizeEl.textContent = formatBytes(inBytes) + ' • ' + inLines + (inLines === 1 ? ' line' : ' lines');
				}
				if (outSizeEl) {
					outSizeEl.textContent = formatBytes(outBytes) + ' • ' + outLines + (outLines === 1 ? ' line' : ' lines');
				}
				if (diffLabel) {
					if (inBytes > 0 && outBytes > 0) {
						var delta = outBytes - inBytes;
						if (delta < 0) {
							var savedPct = Math.round((Math.abs(delta) / inBytes) * 100);
							diffLabel.textContent = '-' + savedPct + '% size vs input';
						} else if (delta > 0) {
							diffLabel.textContent = '+' + formatBytes(delta) + ' formatted spacing';
						} else {
							diffLabel.textContent = 'Same byte size';
						}
					} else {
						diffLabel.textContent = '';
					}
				}
			}

			function setStatus(state, message, kindText) {
				if (!statusBox) return;
				statusBox.classList.remove('is-error', 'is-empty');
				if (repairBtn) repairBtn.classList.remove('is-visible');

				if (state === 'error') {
					statusBox.classList.add('is-error');
					if (repairBtn) repairBtn.classList.add('is-visible');
				}
				if (state === 'empty') statusBox.classList.add('is-empty');
				if (statusMsg) statusMsg.textContent = message;
				if (rootKind) rootKind.textContent = kindText || '';
			}

			function renderTreeNode(data, keyName, path) {
				var container = document.createElement('div');
				var row = document.createElement('div');
				row.className = 'dnth-tree-row';

				var isObj = data !== null && typeof data === 'object';
				var isArr = Array.isArray(data);

				if (isObj) {
					var keys = Object.keys(data);
					var toggleBtn = document.createElement('button');
					toggleBtn.type = 'button';
					toggleBtn.className = 'dnth-tree-toggle';
					toggleBtn.textContent = '▼';
					row.appendChild(toggleBtn);

					if (keyName !== null) {
						var kSpan = document.createElement('span');
						kSpan.className = 'dnth-tree-key';
						kSpan.textContent = '"' + keyName + '": ';
						kSpan.title = 'Tap to copy path: ' + path;
						kSpan.addEventListener('click', function() {
							copyTextSilently(path);
							if (diffLabel) {
								var prev = diffLabel.textContent;
								diffLabel.textContent = 'Copied path: ' + path;
								setTimeout(function() { diffLabel.textContent = prev; }, 1500);
							}
						});
						row.appendChild(kSpan);
					}

					var summarySpan = document.createElement('span');
					summarySpan.style.color = '#64748b';
					summarySpan.textContent = isArr ? 'Array[' + keys.length + ']' : 'Object{' + keys.length + '}';
					row.appendChild(summarySpan);
					container.appendChild(row);

					var childrenWrap = document.createElement('div');
					childrenWrap.className = 'dnth-tree-node';
					keys.forEach(function(k) {
						var childPath = isArr ? (path + '[' + k + ']') : (path + '.' + k);
						childrenWrap.appendChild(renderTreeNode(data[k], isArr ? null : k, childPath));
					});
					container.appendChild(childrenWrap);

					toggleBtn.addEventListener('click', function() {
						var hidden = childrenWrap.style.display === 'none';
						childrenWrap.style.display = hidden ? 'block' : 'none';
						toggleBtn.textContent = hidden ? '▼' : '▶';
					});
				} else {
					var spacer = document.createElement('span');
					spacer.style.width = '22px';
					spacer.style.display = 'inline-block';
					row.appendChild(spacer);

					if (keyName !== null) {
						var kLeaf = document.createElement('span');
						kLeaf.className = 'dnth-tree-key';
						kLeaf.textContent = '"' + keyName + '": ';
						kLeaf.title = 'Tap to copy path: ' + path;
						kLeaf.addEventListener('click', function() {
							copyTextSilently(path);
							if (diffLabel) {
								var prev = diffLabel.textContent;
								diffLabel.textContent = 'Copied path: ' + path;
								setTimeout(function() { diffLabel.textContent = prev; }, 1500);
							}
						});
						row.appendChild(kLeaf);
					}

					var valSpan = document.createElement('span');
					if (typeof data === 'string') {
						valSpan.className = 'dnth-tree-str';
						valSpan.textContent = '"' + data + '"';
					} else if (typeof data === 'number') {
						valSpan.className = 'dnth-tree-num';
						valSpan.textContent = String(data);
					} else if (typeof data === 'boolean') {
						valSpan.className = 'dnth-tree-bool';
						valSpan.textContent = String(data);
					} else {
						valSpan.className = 'dnth-tree-null';
						valSpan.textContent = 'null';
					}
					row.appendChild(valSpan);
					container.appendChild(row);
				}

				return container;
			}

			function rebuildTreeView() {
				if (!treeEl) return;
				treeEl.innerHTML = '';
				if (latestParsedData !== null) {
					treeEl.appendChild(renderTreeNode(latestParsedData, null, '$'));
				} else {
					treeEl.innerHTML = '<span style="color:#64748b;">Provide valid JSON to inspect interactive tree view.</span>';
				}
			}

			if (expandAllBtn && treeEl) {
				expandAllBtn.addEventListener('click', function() {
					treeEl.querySelectorAll('.dnth-tree-node').forEach(function(n) { n.style.display = 'block'; });
					treeEl.querySelectorAll('.dnth-tree-toggle').forEach(function(t) { t.textContent = '▼'; });
				});
			}

			if (collapseAllBtn && treeEl) {
				collapseAllBtn.addEventListener('click', function() {
					treeEl.querySelectorAll('.dnth-tree-node').forEach(function(n) { n.style.display = 'none'; });
					treeEl.querySelectorAll('.dnth-tree-toggle').forEach(function(t) { t.textContent = '▶'; });
				});
			}

			function runTransform(mode, isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				var raw = inputEl ? inputEl.value : '';
				if (!raw.trim()) {
					latestParsedData = null;
					if (outputEl) outputEl.value = '';
					setStatus('empty', 'Paste JSON on the left to validate, format, or minify.', '');
					rebuildTreeView();
					updateSizeStats();
					saveLocalState();
					return;
				}

				try {
					var parsed = JSON.parse(raw);
					if (sortKeysEl && sortKeysEl.checked) {
						parsed = sortObjectKeys(parsed);
					}
					latestParsedData = parsed;
					var kind = Array.isArray(parsed) ? 'Root: Array (' + parsed.length + ' items)' : (parsed !== null && typeof parsed === 'object' ? 'Root: Object (' + Object.keys(parsed).length + ' keys)' : 'Root: ' + typeof parsed);
					var formatted = mode === 'minify'
						? JSON.stringify(parsed)
						: JSON.stringify(parsed, null, getIndentValue());

					if (outputEl) outputEl.value = formatted;
					setStatus('valid', mode === 'minify' ? 'Valid JSON • Minified successfully' : 'Valid JSON • Formatted cleanly', kind);
				} catch (err) {
					latestParsedData = null;
					setStatus('error', 'Invalid JSON: ' + (err && err.message ? err.message : 'Syntax error'), '');
				}

				rebuildTreeView();
				updateSizeStats();
				saveLocalState();
			}

			function attemptJsonRepair(raw) {
				return raw
					.replace(/\/\*[\s\S]*?\*\/|\/\/.*/g, '')
					.replace(/([{,]\s*)'([^']+?)'\s*:/g, '$1"$2":')
					.replace(/:\s*'([^']*?)'(\s*[,}\]])/g, ': "$1"$2')
					.replace(/([{,]\s*)([a-zA-Z0-9_$]+)\s*:/g, '$1"$2":')
					.replace(/,\s*([}\]])/g, '$1');
			}

			loadLocalState();

			if (repairBtn && inputEl) {
				repairBtn.addEventListener('click', function() {
					var repaired = attemptJsonRepair(inputEl.value);
					try {
						var parsed = JSON.parse(repaired);
						inputEl.value = JSON.stringify(parsed, null, getIndentValue());
						runTransform('beautify', true);
					} catch (e) {
						setStatus('error', 'Could not auto-fix automatically: ' + (e.message || 'Check brackets & quotes.'), '');
					}
				});
			}

			viewTabs.forEach(function(tab) {
				tab.addEventListener('click', function() {
					viewTabs.forEach(function(t) { t.classList.remove('is-active'); });
					tab.classList.add('is-active');
					currentViewMode = tab.getAttribute('data-jfview') || 'code';
					if (outputEl) outputEl.style.display = currentViewMode === 'code' ? 'block' : 'none';
					if (treeWrapEl) treeWrapEl.style.display = currentViewMode === 'tree' ? 'flex' : 'none';
				});
			});

			if (beautifyBtn) beautifyBtn.addEventListener('click', function() { runTransform('beautify', true); });
			if (minifyBtn) minifyBtn.addEventListener('click', function() { runTransform('minify', true); });

			if (escapeBtn && inputEl && outputEl) {
				escapeBtn.addEventListener('click', function() {
					if (!inputEl.value.trim()) return;
					recordToolUsage();
					outputEl.value = JSON.stringify(inputEl.value);
					updateSizeStats();
				});
			}
			if (unescapeBtn && inputEl && outputEl) {
				unescapeBtn.addEventListener('click', function() {
					var raw = inputEl.value.trim();
					if (!raw) return;
					try {
						var unescaped = JSON.parse(raw);
						if (typeof unescaped === 'string') {
							recordToolUsage();
							inputEl.value = unescaped;
							runTransform('beautify', true);
						}
					} catch (e) {
						setStatus('error', 'Input is not a valid escaped JSON string.', '');
					}
				});
			}
			if (sampleBtn && inputEl) {
				sampleBtn.addEventListener('click', function() {
					inputEl.value = JSON.stringify(samplePayload, null, 2);
					runTransform('beautify', true);
				});
			}
			if (sortKeysEl) sortKeysEl.addEventListener('change', function() { runTransform('beautify', true); });
			if (indentEl) indentEl.addEventListener('change', function() { runTransform('beautify', true); });
			if (inputEl) inputEl.addEventListener('input', function() { runTransform('beautify', true); });
			if (outputEl) outputEl.addEventListener('input', updateSizeStats);

			if (uploadBtn && fileInput) {
				uploadBtn.addEventListener('click', function() { fileInput.click(); });
				fileInput.addEventListener('change', function(e) {
					var file = e.target.files && e.target.files[0];
					if (!file) return;
					var reader = new FileReader();
					reader.onload = function(ev) {
						if (inputEl) inputEl.value = String(ev.target.result || '');
						runTransform('beautify', true);
					};
					reader.readAsText(file);
					fileInput.value = '';
				});
			}

			if (clearBtn && inputEl) {
				clearBtn.addEventListener('click', function() {
					latestParsedData = null;
					inputEl.value = '';
					if (outputEl) outputEl.value = '';
					setStatus('empty', 'Paste JSON on the left to validate, format, or minify.', '');
					rebuildTreeView();
					updateSizeStats();
					saveLocalState();
				});
			}

			if (useOutBtn && inputEl && outputEl) {
				useOutBtn.addEventListener('click', function() {
					if (!outputEl.value) return;
					inputEl.value = outputEl.value;
					runTransform('beautify', true);
				});
			}

			if (copyBtn && outputEl) {
				copyBtn.addEventListener('click', function() {
					var text = outputEl.value;
					if (!text) return;
					recordToolUsage();

					var onCopied = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Output';
						}, 1500);
					};

					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(text).then(onCopied).catch(function() {
							outputEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							onCopied();
						});
					} else {
						outputEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						onCopied();
					}
				});
			}

			if (dlBtn && outputEl) {
				dlBtn.addEventListener('click', function() {
					var text = outputEl.value;
					if (!text) return;
					recordToolUsage();
					var blob = new Blob([text], { type: 'application/json;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = 'formatted-data.json';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
				});
			}

			runTransform('beautify', false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();