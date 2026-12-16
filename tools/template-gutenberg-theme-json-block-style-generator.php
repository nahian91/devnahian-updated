<?php
/**
 * Template Name: Tool - Gutenberg theme.json & Block Style Generator
 * Description: Client-side Gutenberg theme.json palette/layout/appearanceTools generator and register_block_style PHP snippet builder with live palette swatches, JSON status indicator, optional inline style, one-click copy, file download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Gutenberg theme.json & Block Style Generator', 'devnahian' );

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

$theme_domain_def = wp_get_theme()->get( 'TextDomain' );
if ( ! is_string( $theme_domain_def ) || '' === trim( $theme_domain_def ) ) {
	$theme_domain_def = 'devnahian';
}

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'WebApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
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
				'Generates WordPress theme.json v3 color palette, layout widths, and appearanceTools settings',
				'Builds register_block_style PHP and inline_style snippets for Gutenberg blocks',
				'Live palette swatches, JSON validity badge, one-click copy, and theme.json / .php download',
				'Zero server upload browser-only Gutenberg configuration generator',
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
					'name'           => 'Where does theme.json go in a WordPress theme?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Place theme.json in the root directory of your theme or child theme so WordPress reads its editor settings, color palette, layout sizes, and appearance tools.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does register_block_style appear in the Gutenberg editor?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Once registered in PHP and loaded in your theme or plugin, the style appears under the Styles panel for the targeted block (such as core/group, core/button, or core/paragraph).',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I switch between generating theme.json and a block style snippet?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Use the mode toggle at the top of the workspace to generate either theme.json or a register_block_style PHP snippet.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my colors, widths, or snippet values saved on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All code generation happens locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom block themes or Gutenberg development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom Gutenberg blocks, block theme architecture, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-gtj-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(124, 58, 237, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-gtj-wrap { padding: 20px 0 68px; } }
		.dnth-gtj-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-gtj-card { padding: 16px; border-radius: 20px; } }
		.dnth-gtj-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-gtj-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-gtj-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f5f3ff;
			border: 1px solid #ddd6fe;
			color: #5b21b6;
			line-height: 1.2;
		}
		.dnth-gtj-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-gtj-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-gtj-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-gtj-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Mode Bar */
		.dnth-gtj-bar {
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
		@media (max-width: 640px) { .dnth-gtj-bar { padding: 12px; border-radius: 14px; } }
		.dnth-gtj-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) { .dnth-gtj-modes { width: auto; } }
		.dnth-gtj-mode-btn {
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
		@media (max-width: 640px) { .dnth-gtj-mode-btn { flex: 1 1 auto; padding: 8px 12px; } }
		.dnth-gtj-mode-btn:hover,
		.dnth-gtj-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-gtj-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Grid */
		.dnth-gtj-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-gtj-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-gtj-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-gtj-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-gtj-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-gtj-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-gtj-row-2 { grid-template-columns: 1fr; } }
		.dnth-gtj-field {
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
		.dnth-gtj-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-gtj-input,
		.dnth-gtj-select {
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
		}
		.dnth-gtj-color {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			border: 1px solid #cbd5e1;
			border-radius: 10px;
			padding: 2px;
			background: #ffffff;
			cursor: pointer;
		}
		.dnth-gtj-swatches {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 9px 12px;
		}
		.dnth-gtj-sw-chip {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			font-size: 11.5px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			color: #334155;
		}
		.dnth-gtj-sw-dot {
			width: 14px;
			height: 14px;
			border-radius: 4px;
			border: 1px solid rgba(15, 23, 42, 0.2);
			display: inline-block;
		}
		.dnth-gtj-check {
			display: flex;
			align-items: center;
			gap: 9px;
			font-size: 13px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
			padding: 10px 12px;
			border-radius: 12px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
		}
		.dnth-gtj-check input { accent-color: #0284c7; width: 16px; height: 16px; flex-shrink: 0; }
		.dnth-gtj-input:focus, .dnth-gtj-select:focus, .dnth-gtj-code:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-gtj-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-gtj-out-title-wrap { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
		.dnth-gtj-status-pill {
			padding: 3px 9px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 800;
			background: #dcfce7;
			color: #15803d;
			border: 1px solid #86efac;
		}
		.dnth-gtj-btns { display: flex; gap: 8px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-gtj-btns { width: 100%; } }
		.dnth-gtj-btn {
			padding: 8px 14px;
			min-height: 40px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-gtj-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-gtj-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-gtj-btn.is-dark {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
		}
		.dnth-gtj-btn.is-dark:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); border-color: #0f172a; color: #ffffff; }
		.dnth-gtj-btn.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }

		.dnth-gtj-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 340px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-gtj-code { min-height: 265px; padding: 13px; font-size: 12px; } }
		.dnth-gtj-code:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* SEO & FAQ */
		.dnth-gtj-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-gtj-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-gtj-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-gtj-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-gtj-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-gtj-seo-card p, .dnth-gtj-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-gtj-seo-card p { margin: 0 0 12px; }
		.dnth-gtj-seo-card ol, .dnth-gtj-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-gtj-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-gbfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-gbfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-gbfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-gbfaq-item summary {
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
		@media (max-width: 600px) { .dnth-gbfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-gbfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-gbfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-gbfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #f5f3ff;
			color: #5b21b6;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-gbfaq-item[open] .dnth-gbfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-gbfaq-chevron {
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
		.dnth-gbfaq-item[open] .dnth-gbfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-gbfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-gbfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-gbfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-gbfaq-cta-box {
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
		.dnth-gbfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-gbfaq-cta-btn {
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
		.dnth-gbfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Generate WordPress theme.json settings or Gutenberg register_block_style PHP snippets locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-gtj-wrap">
		<div class="dnth-container">
			<div class="dnth-gtj-card">
				<div class="dnth-gtj-topbar">
					<div class="dnth-gtj-pills">
						<span class="dnth-gtj-pill"><?php esc_html_e( 'Gutenberg & theme.json Pro', 'devnahian' ); ?></span>
						<span class="dnth-gtj-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-gtj-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-gtj-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-gtj-note"><?php esc_html_e( 'Schema v3 theme.json & block style helper', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-gtj-bar">
					<div class="dnth-gtj-modes" role="group" aria-label="<?php esc_attr_e( 'Generator mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-gtj-mode-btn is-active" data-gmode="themejson"><?php esc_html_e( 'theme.json', 'devnahian' ); ?></button>
						<button type="button" class="dnth-gtj-mode-btn" data-gmode="blockstyle"><?php esc_html_e( 'Block Style (PHP)', 'devnahian' ); ?></button>
					</div>
					<span class="dnth-gtj-note" id="dnth-t-mode-hint"><?php esc_html_e( 'Generates color palette & layout widths', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-gtj-grid">
					<div class="dnth-gtj-panel" id="dnth-t-panel-json">
						<h2><?php esc_html_e( 'theme.json Settings', 'devnahian' ); ?></h2>

						<div class="dnth-gtj-row-2">
							<div class="dnth-gtj-field">
								<label for="dnth-t-content-w"><?php esc_html_e( 'Content Width', 'devnahian' ); ?></label>
								<input type="text" id="dnth-t-content-w" class="dnth-gtj-input" value="780px" />
							</div>
							<div class="dnth-gtj-field">
								<label for="dnth-t-wide-w"><?php esc_html_e( 'Wide Width', 'devnahian' ); ?></label>
								<input type="text" id="dnth-t-wide-w" class="dnth-gtj-input" value="1240px" />
							</div>
						</div>

						<div class="dnth-gtj-row-2">
							<div class="dnth-gtj-field">
								<label for="dnth-t-primary"><?php esc_html_e( 'Primary Color', 'devnahian' ); ?></label>
								<input type="color" id="dnth-t-primary" class="dnth-gtj-color" value="#0284c7" />
							</div>
							<div class="dnth-gtj-field">
								<label for="dnth-t-accent"><?php esc_html_e( 'Accent Color', 'devnahian' ); ?></label>
								<input type="color" id="dnth-t-accent" class="dnth-gtj-color" value="#0f172a" />
							</div>
						</div>

						<div class="dnth-gtj-swatches" id="dnth-t-swatches"></div>

						<label class="dnth-gtj-check">
							<input type="checkbox" id="dnth-t-app-tools" checked />
							<span><?php esc_html_e( 'Enable appearanceTools (border, padding, margin & blockGap controls)', 'devnahian' ); ?></span>
						</label>
					</div>

					<div class="dnth-gtj-panel" id="dnth-t-panel-style" style="display:none;">
						<h2><?php esc_html_e( 'Block Style Settings', 'devnahian' ); ?></h2>

						<div class="dnth-gtj-row-2">
							<div class="dnth-gtj-field">
								<label for="dnth-t-block-name"><?php esc_html_e( 'Target Block', 'devnahian' ); ?></label>
								<select id="dnth-t-block-name" class="dnth-gtj-select">
									<option value="core/group" selected>core/group</option>
									<option value="core/button">core/button</option>
									<option value="core/paragraph">core/paragraph</option>
								</select>
							</div>
							<div class="dnth-gtj-field">
								<label for="dnth-t-style-label"><?php esc_html_e( 'Style Label', 'devnahian' ); ?></label>
								<input type="text" id="dnth-t-style-label" class="dnth-gtj-input" value="Soft Card" />
							</div>
						</div>

						<div class="dnth-gtj-row-2">
							<div class="dnth-gtj-field">
								<label for="dnth-t-style-slug"><?php esc_html_e( 'Style Slug', 'devnahian' ); ?></label>
								<input type="text" id="dnth-t-style-slug" class="dnth-gtj-input" value="soft-card" />
							</div>
							<div class="dnth-gtj-field">
								<label for="dnth-t-domain"><?php esc_html_e( 'Text Domain', 'devnahian' ); ?></label>
								<input type="text" id="dnth-t-domain" class="dnth-gtj-input" value="<?php echo esc_attr( $theme_domain_def ); ?>" />
							</div>
						</div>

						<label class="dnth-gtj-check">
							<input type="checkbox" id="dnth-t-inline-css" checked />
							<span><?php esc_html_e( 'Include starter inline_style rule for the block variation', 'devnahian' ); ?></span>
						</label>
					</div>

					<div class="dnth-gtj-panel">
						<div class="dnth-gtj-out-head">
							<div class="dnth-gtj-out-title-wrap">
								<h2 id="dnth-t-out-title"><?php esc_html_e( 'Generated theme.json', 'devnahian' ); ?></h2>
								<span class="dnth-gtj-status-pill" id="dnth-t-status-pill">✓ Valid Schema v3</span>
							</div>
							<div class="dnth-gtj-btns">
								<button type="button" class="dnth-gtj-btn" id="dnth-t-dl-btn"><?php esc_html_e( 'Download', 'devnahian' ); ?></button>
								<button type="button" class="dnth-gtj-btn is-dark" id="dnth-t-copy-btn">
									<span id="dnth-t-copy-label"><?php esc_html_e( 'Copy Code', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
						<textarea id="dnth-t-output" class="dnth-gtj-code" aria-label="<?php esc_attr_e( 'Generated Gutenberg code', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-gtj-seo">
				<div class="dnth-gtj-seo-grid">
					<div class="dnth-gtj-seo-card">
						<h2><?php esc_html_e( 'How to Use theme.json & Block Styles', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick theme.json or Block Style:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Configure layout widths, palette colors, and appearanceTools for theme.json, or choose a block and style label for register_block_style.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Place in Theme or Plugin:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Save theme.json at the theme root or add the PHP snippet to functions.php / a custom plugin.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test in the Block Editor:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Open the editor to verify your color presets, widths, or block style option.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-gtj-seo-card">
						<h2><?php esc_html_e( 'Gutenberg Configuration Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Slugs Lowercase & Hyphenated:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use clean slugs like soft-card so generated CSS class names remain predictable.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Centralize Palette Tokens:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Defining core colors in theme.json keeps editor swatches aligned with your design system.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Front & Editor Views:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Always confirm styles render cleanly on both the live post and the block canvas.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-gtj-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-gbfaq-list" id="dnth-gtj-faq">
						<details class="dnth-gbfaq-item" open>
							<summary>
								<span class="dnth-gbfaq-q-left">
									<span class="dnth-gbfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Where does theme.json go in a WordPress theme?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gbfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gbfaq-answer">
								<p><?php esc_html_e( 'Place theme.json in the root folder of your theme or child theme.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gbfaq-item">
							<summary>
								<span class="dnth-gbfaq-q-left">
									<span class="dnth-gbfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'How does register_block_style appear in the Gutenberg editor?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gbfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gbfaq-answer">
								<p><?php esc_html_e( 'It adds a selectable style variation under the Styles panel for that block in the editor.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gbfaq-item">
							<summary>
								<span class="dnth-gbfaq-q-left">
									<span class="dnth-gbfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I switch between generating theme.json and a block style snippet?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gbfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gbfaq-answer">
								<p><?php esc_html_e( 'Yes. Toggle between theme.json and Block Style (PHP) anytime above the editor.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gbfaq-item">
							<summary>
								<span class="dnth-gbfaq-q-left">
									<span class="dnth-gbfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my colors, widths, or snippet values saved on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gbfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gbfaq-answer">
								<p><?php esc_html_e( 'No. Generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gbfaq-item">
							<summary>
								<span class="dnth-gbfaq-q-left">
									<span class="dnth-gbfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom block themes or Gutenberg development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gbfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gbfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom Gutenberg blocks, block theme architecture, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-gbfaq-cta-box">
									<span class="dnth-gbfaq-cta-text"><?php esc_html_e( 'Need custom Gutenberg blocks or theme development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-gbfaq-cta-btn">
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

			var modeBtns = document.querySelectorAll('.dnth-gtj-mode-btn');
			var panelJson = document.getElementById('dnth-t-panel-json');
			var panelStyle = document.getElementById('dnth-t-panel-style');
			var hintEl = document.getElementById('dnth-t-mode-hint');
			var statusPill = document.getElementById('dnth-t-status-pill');
			var swatchesEl = document.getElementById('dnth-t-swatches');
			var outTitle = document.getElementById('dnth-t-out-title');
			var outEl = document.getElementById('dnth-t-output');
			var copyBtn = document.getElementById('dnth-t-copy-btn');
			var copyLabel = document.getElementById('dnth-t-copy-label');
			var dlBtn = document.getElementById('dnth-t-dl-btn');

			var contentW = document.getElementById('dnth-t-content-w');
			var wideW = document.getElementById('dnth-t-wide-w');
			var priEl = document.getElementById('dnth-t-primary');
			var accEl = document.getElementById('dnth-t-accent');
			var appToolsChk = document.getElementById('dnth-t-app-tools');

			var blockNameEl = document.getElementById('dnth-t-block-name');
			var styleLabelEl = document.getElementById('dnth-t-style-label');
			var styleSlugEl = document.getElementById('dnth-t-style-slug');
			var domainEl = document.getElementById('dnth-t-domain');
			var inlineCssChk = document.getElementById('dnth-t-inline-css');

			var faqDetails = document.querySelectorAll('#dnth-gtj-faq details.dnth-gbfaq-item');
			var mode = 'themejson';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function escPhp(s) {
				return String(s || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
			}

			function sanitizeSlug(s) {
				return String(s || 'custom-style')
					.toLowerCase()
					.replace(/[^a-z0-9-]+/g, '-')
					.replace(/^-+|-+$/g, '') || 'custom-style';
			}

			function renderSwatches(pCol, aCol) {
				if (!swatchesEl) return;
				var list = [
					{ label: 'Primary', col: pCol },
					{ label: 'Accent', col: aCol },
					{ label: 'Surface', col: '#F8FAFC' }
				];
				swatchesEl.innerHTML = list.map(function(item) {
					return '<span class="dnth-gtj-sw-chip"><span class="dnth-gtj-sw-dot" style="background:' + item.col + ';"></span><span>' + item.label + ': ' + item.col.toUpperCase() + '</span></span>';
				}).join('');
			}

			function buildGutenbergOutput(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (!outEl) return;

				var pCol = (priEl && priEl.value) || '#0284c7';
				var aCol = (accEl && accEl.value) || '#0f172a';
				renderSwatches(pCol, aCol);

				if (mode === 'blockstyle') {
					if (outTitle) outTitle.textContent = 'Generated Block Style PHP';
					if (hintEl) hintEl.textContent = 'Registers a block style variation via register_block_style';
					if (statusPill) statusPill.textContent = '✓ WP 6.6+ Hook Ready';

					var bName = (blockNameEl && blockNameEl.value) || 'core/group';
					var sLabel = (styleLabelEl && styleLabelEl.value.trim()) || 'Soft Card';
					var sSlug = sanitizeSlug(styleSlugEl ? styleSlugEl.value : 'soft-card');
					var domain = sanitizeSlug(domainEl ? domainEl.value : 'devnahian');
					var withInline = !!(inlineCssChk && inlineCssChk.checked);

					var lines = [
						'<?php',
						"add_action( 'init', function() {",
						"  register_block_style( '" + escPhp(bName) + "', array(",
						"    'name'  => '" + escPhp(sSlug) + "',",
						"    'label' => __( '" + escPhp(sLabel) + "', '" + escPhp(domain) + "' ),"
					];

					if (withInline) {
						lines.push("    'inline_style' => '.wp-block-" + bName.replace(/^core\//, '') + ".is-style-" + escPhp(sSlug) + " { border-radius: 14px; border: 1px solid " + escPhp(pCol) + "; }',");
					}

					lines.push('  ) );', '} );');
					outEl.value = lines.join('\n');
				} else {
					if (outTitle) outTitle.textContent = 'Generated theme.json';
					if (hintEl) hintEl.textContent = 'Generates color palette, layout widths & appearanceTools';
					if (statusPill) statusPill.textContent = '✓ Valid Schema v3';

					var cw = (contentW && contentW.value.trim()) || '780px';
					var ww = (wideW && wideW.value.trim()) || '1240px';
					var enableAppTools = !!(appToolsChk && appToolsChk.checked);

					var settingsObj = {
						color: {
							palette: [
								{ slug: 'primary', color: pCol, name: 'Primary' },
								{ slug: 'accent', color: aCol, name: 'Accent' },
								{ slug: 'surface', color: '#f8fafc', name: 'Surface' }
							]
						},
						layout: {
							contentSize: cw,
							wideSize: ww
						}
					};
					if (enableAppTools) {
						settingsObj.appearanceTools = true;
					}

					outEl.value = JSON.stringify({
						$schema: 'https://schemas.wp.org/wp/6.6/theme.json',
						version: 3,
						settings: settingsObj
					}, null, 2);
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-gmode') || 'themejson';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					if (panelJson) panelJson.style.display = mode === 'themejson' ? '' : 'none';
					if (panelStyle) panelStyle.style.display = mode === 'blockstyle' ? '' : 'none';
					buildGutenbergOutput(true);
				});
			});

			if (styleLabelEl && styleSlugEl) {
				styleLabelEl.addEventListener('input', function() {
					styleSlugEl.value = sanitizeSlug(styleLabelEl.value);
				});
			}

			[contentW, wideW, priEl, accEl, appToolsChk, blockNameEl, styleLabelEl, styleSlugEl, domainEl, inlineCssChk].forEach(function(el) {
				if (!el) return;
				var evt = (el.type === 'checkbox' || el.tagName === 'SELECT') ? 'change' : 'input';
				el.addEventListener(evt, function() { buildGutenbergOutput(true); });
			});

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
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

			if (dlBtn && outEl) {
				dlBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
					var fname = mode === 'blockstyle' ? 'gutenberg-block-style.php' : 'theme.json';
					var blob = new Blob([outEl.value], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = fname;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			buildGutenbergOutput(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();