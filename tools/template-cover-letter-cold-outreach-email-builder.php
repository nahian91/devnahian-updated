<?php
/**
 * Template Name: Tool - Cover Letter & Cold Outreach Email Builder
 * Description: Client-side cover letter, cold outreach email, and follow-up message builder with scenario presets, tone selector, portfolio link support, live editable draft preview, reading time estimator, Open in Mail button, TXT download, local saved drafts, real-time usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Cover Letter & Cold Outreach Email Builder', 'devnahian' );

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
			'description'         => 'Free online Cover Letter, Cold Outreach & Follow-Up Email Builder. Generate personalized job application letters and concise outreach emails with scenario presets, tone controls, reading time estimation, one-click Mail launch, and TXT download locally in your browser.',
			'applicationCategory' => 'BusinessApplication',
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
				'Generates tailored job application cover letters, cold outreach emails, and follow-up messages',
				'Includes scenario presets, tone selector, portfolio URL sign-off, and reading time estimator',
				'Directly editable live draft output with one-click copy, TXT download, and Mail app launch',
				'Browser local saved drafts library with zero server upload',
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
					'name'           => 'How do I switch between a Cover Letter, Cold Outreach Email, and Follow-Up?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Select Cover Letter, Cold Outreach Email, or Follow-Up Email in the mode bar at the top of the builder.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I edit the generated draft or open it directly in my email client?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. The output box is directly editable, and you can copy the text, download a .TXT file, or click Open in Mail to launch your default email app with the subject and message pre-filled.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What makes a strong proof or value highlight?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Mention a concrete project, measurable result, or relevant skill tied directly to the recipient instead of generic claims.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my names, links, or draft messages stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Drafting runs locally inside your browser with zero server upload, and saved templates stay exclusively in your browser local storage.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom web tools or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom web tools, interactive utilities, or WordPress development.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-cle-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-cle-wrap { padding: 20px 0 68px; } }
		.dnth-cle-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-cle-card { padding: 16px; border-radius: 20px; } }
		.dnth-cle-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-cle-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-cle-pill {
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
		.dnth-cle-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-cle-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-cle-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-cle-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Mode Bar */
		.dnth-cle-bar {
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
		@media (max-width: 640px) { .dnth-cle-bar { padding: 12px; border-radius: 14px; } }
		.dnth-cle-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) { .dnth-cle-modes { width: auto; } }
		.dnth-cle-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 15px;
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
		@media (max-width: 640px) { .dnth-cle-mode-btn { flex: 1 1 auto; padding: 8px 12px; } }
		.dnth-cle-mode-btn:hover,
		.dnth-cle-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-cle-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}
		.dnth-cle-presets {
			display: flex;
			align-items: center;
			gap: 6px;
			flex-wrap: wrap;
		}
		.dnth-cle-preset-chip {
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
		.dnth-cle-preset-chip:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}

		/* Grid */
		.dnth-cle-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-cle-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-cle-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-cle-panel { padding: 15px; border-radius: 16px; } }
		.dnth-cle-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-cle-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-cle-row-2 { grid-template-columns: 1fr; } }
		.dnth-cle-field {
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
		.dnth-cle-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-cle-input,
		.dnth-cle-select,
		.dnth-cle-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
			font-family: inherit;
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-cle-input, .dnth-cle-select { height: 40px; padding: 0 11px; }
		.dnth-cle-textarea { min-height: 78px; padding: 10px 12px; line-height: 1.55; resize: vertical; }
		.dnth-cle-input:focus, .dnth-cle-select:focus, .dnth-cle-textarea:focus, .dnth-cle-out-area:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-cle-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-cle-out-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-cle-out-actions { width: 100%; } }
		.dnth-cle-sec-btn {
			padding: 8px 12px;
			min-height: 38px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			text-decoration: none;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			transition: all 0.15s ease;
		}
		.dnth-cle-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-cle-sec-btn.is-saved { border-color: #15803d; color: #15803d; background: #ecfdf5; }
		.dnth-cle-copy {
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
		@media (max-width: 480px) { .dnth-cle-sec-btn, .dnth-cle-copy { flex: 1 1 auto; } }
		.dnth-cle-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-cle-copy.is-copied { background: #15803d; }

		.dnth-cle-out-area {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 330px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: inherit;
			font-size: 13.5px;
			line-height: 1.68;
			resize: vertical;
			box-shadow: inset 0 1px 3px rgba(15, 23, 42, 0.03);
		}
		@media (max-width: 640px) { .dnth-cle-out-area { min-height: 260px; padding: 13px; font-size: 13px; } }
		.dnth-cle-meta {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
		}

		/* Saved Drafts Strip */
		.dnth-cle-saved-box {
			border-top: 1px dashed #cbd5e1;
			padding-top: 11px;
			display: none;
			flex-direction: column;
			gap: 8px;
		}
		.dnth-cle-saved-box.has-items { display: flex; }
		.dnth-cle-saved-title { font-size: 12px; font-weight: 800; color: #334155; }
		.dnth-cle-saved-list { display: flex; flex-wrap: wrap; gap: 7px; }
		.dnth-cle-saved-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			background: #f1f5f9;
			border: 1px solid #cbd5e1;
			border-radius: 999px;
			padding: 4px 10px;
			font-size: 11.5px;
			font-weight: 700;
		}
		.dnth-cle-saved-load {
			appearance: none;
			border: none;
			background: transparent;
			color: #0369a1;
			font-weight: 800;
			cursor: pointer;
			padding: 0;
		}
		.dnth-cle-saved-del {
			appearance: none;
			border: none;
			background: transparent;
			color: #94a3b8;
			font-weight: 800;
			cursor: pointer;
			padding: 0 2px;
		}
		.dnth-cle-saved-del:hover { color: #dc2626; }

		/* SEO & FAQ */
		.dnth-cle-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-cle-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-cle-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-cle-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-cle-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-cle-seo-card p, .dnth-cle-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-cle-seo-card p { margin: 0 0 12px; }
		.dnth-cle-seo-card ol, .dnth-cle-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-cle-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-clfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-clfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-clfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-clfaq-item summary {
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
		@media (max-width: 600px) { .dnth-clfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-clfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-clfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-clfaq-q-icon {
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
		.dnth-clfaq-item[open] .dnth-clfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-clfaq-chevron {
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
		.dnth-clfaq-item[open] .dnth-clfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-clfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-clfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-clfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-clfaq-cta-box {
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
		.dnth-clfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-clfaq-cta-btn {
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
		.dnth-clfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Draft tailored cover letters, cold outreach emails, and follow-up notes locally in your browser—with presets, reading time, and one-click Mail launch.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-cle-wrap">
		<div class="dnth-container">
			<div class="dnth-cle-card">
				<div class="dnth-cle-topbar">
					<div class="dnth-cle-pills">
						<span class="dnth-cle-pill"><?php esc_html_e( 'Outreach & Cover Letter Pro', 'devnahian' ); ?></span>
						<span class="dnth-cle-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-cle-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-cle-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-cle-note"><?php esc_html_e( 'Cover letter, cold email & follow-up drafts', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-cle-bar">
					<div class="dnth-cle-modes" role="group" aria-label="<?php esc_attr_e( 'Message type', 'devnahian' ); ?>">
						<button type="button" class="dnth-cle-mode-btn is-active" data-cmode="cover"><?php esc_html_e( 'Cover Letter', 'devnahian' ); ?></button>
						<button type="button" class="dnth-cle-mode-btn" data-cmode="cold"><?php esc_html_e( 'Cold Outreach Email', 'devnahian' ); ?></button>
						<button type="button" class="dnth-cle-mode-btn" data-cmode="followup"><?php esc_html_e( 'Follow-Up Email', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-cle-presets" aria-label="<?php esc_attr_e( 'Quick scenario presets', 'devnahian' ); ?>">
						<button type="button" class="dnth-cle-preset-chip" data-cpreset="dev"><?php esc_html_e( 'Developer Role', 'devnahian' ); ?></button>
						<button type="button" class="dnth-cle-preset-chip" data-cpreset="freelance"><?php esc_html_e( 'Freelance Pitch', 'devnahian' ); ?></button>
						<button type="button" class="dnth-cle-preset-chip" data-cpreset="agency"><?php esc_html_e( 'Agency Partner', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-cle-grid">
					<div class="dnth-cle-panel">
						<h2><?php esc_html_e( 'Details & Context', 'devnahian' ); ?></h2>

						<div class="dnth-cle-row-2">
							<div class="dnth-cle-field">
								<label for="dnth-l-sender"><?php esc_html_e( 'Your Name', 'devnahian' ); ?></label>
								<input type="text" id="dnth-l-sender" class="dnth-cle-input" value="Nahian Rahman" />
							</div>
							<div class="dnth-cle-field">
								<label for="dnth-l-recipient"><?php esc_html_e( 'Recipient / Hiring Team', 'devnahian' ); ?></label>
								<input type="text" id="dnth-l-recipient" class="dnth-cle-input" value="Hiring Team" />
							</div>
						</div>

						<div class="dnth-cle-row-2">
							<div class="dnth-cle-field">
								<label for="dnth-l-company"><?php esc_html_e( 'Company / Brand', 'devnahian' ); ?></label>
								<input type="text" id="dnth-l-company" class="dnth-cle-input" value="Northstar Digital" />
							</div>
							<div class="dnth-cle-field">
								<label for="dnth-l-role"><?php esc_html_e( 'Role or Offer Focus', 'devnahian' ); ?></label>
								<input type="text" id="dnth-l-role" class="dnth-cle-input" value="Frontend & WordPress Developer" />
							</div>
						</div>

						<div class="dnth-cle-row-2">
							<div class="dnth-cle-field">
								<label for="dnth-l-tone"><?php esc_html_e( 'Message Tone', 'devnahian' ); ?></label>
								<select id="dnth-l-tone" class="dnth-cle-select">
									<option value="warm" selected><?php esc_html_e( 'Warm & Collaborative', 'devnahian' ); ?></option>
									<option value="concise"><?php esc_html_e( 'Concise & Direct', 'devnahian' ); ?></option>
									<option value="formal"><?php esc_html_e( 'Clear & Formal', 'devnahian' ); ?></option>
								</select>
							</div>
							<div class="dnth-cle-field">
								<label for="dnth-l-portfolio"><?php esc_html_e( 'Portfolio / Website Link (Optional)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-l-portfolio" class="dnth-cle-input" value="<?php echo esc_attr( home_url( '/' ) ); ?>" />
							</div>
						</div>

						<div class="dnth-cle-field">
							<label for="dnth-l-proof"><?php esc_html_e( 'Relevant Experience / Proof', 'devnahian' ); ?></label>
							<textarea id="dnth-l-proof" class="dnth-cle-textarea" aria-label="<?php esc_attr_e( 'Relevant experience or proof', 'devnahian' ); ?>">I build clean, fast, mobile-friendly websites and custom WordPress templates with attention to layout structure and performance.</textarea>
						</div>

						<div class="dnth-cle-field">
							<label for="dnth-l-cta"><?php esc_html_e( 'Closing / Next Step', 'devnahian' ); ?></label>
							<input type="text" id="dnth-l-cta" class="dnth-cle-input" value="Happy to share relevant work samples or hop on a brief call this week." />
						</div>
					</div>

					<div class="dnth-cle-panel">
						<div class="dnth-cle-out-head">
							<h2><?php esc_html_e( 'Draft Output (Editable)', 'devnahian' ); ?></h2>
							<div class="dnth-cle-out-actions">
								<button type="button" class="dnth-cle-copy" id="dnth-l-copy-btn">
									<span id="dnth-l-copy-label"><?php esc_html_e( 'Copy Draft', 'devnahian' ); ?></span>
								</button>
								<a href="#" class="dnth-cle-sec-btn" id="dnth-l-mailto-btn" title="<?php esc_attr_e( 'Open draft in your default email client', 'devnahian' ); ?>">
									<?php esc_html_e( 'Open in Mail', 'devnahian' ); ?>
								</a>
								<button type="button" class="dnth-cle-sec-btn" id="dnth-l-save-btn">
									<span id="dnth-l-save-label"><?php esc_html_e( 'Save', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-cle-sec-btn" id="dnth-l-dl-btn"><?php esc_html_e( '.TXT', 'devnahian' ); ?></button>
								<button type="button" class="dnth-cle-sec-btn" id="dnth-l-regen-btn"><?php esc_html_e( 'Rebuild', 'devnahian' ); ?></button>
							</div>
						</div>

						<textarea id="dnth-l-output" class="dnth-cle-out-area" aria-label="<?php esc_attr_e( 'Generated cover letter or cold email draft', 'devnahian' ); ?>"></textarea>

						<div class="dnth-cle-meta">
							<span id="dnth-l-stats">0 words • 0 chars • ~0s read</span>
							<span id="dnth-l-draft-badge"><?php esc_html_e( 'Mode: Cover Letter', 'devnahian' ); ?></span>
						</div>

						<div class="dnth-cle-saved-box" id="dnth-l-saved-box">
							<span class="dnth-cle-saved-title"><?php esc_html_e( 'Saved Templates (Browser Local):', 'devnahian' ); ?></span>
							<div class="dnth-cle-saved-list" id="dnth-l-saved-list"></div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-cle-seo">
				<div class="dnth-cle-seo-grid">
					<div class="dnth-cle-seo-card">
						<h2><?php esc_html_e( 'How to Draft a Cover Letter or Cold Email', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose Message Type or Scenario Preset:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pick Cover Letter, Cold Outreach Email, or Follow-Up Email, or click a quick scenario preset.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Add Specific Context, Portfolio Link & Tone:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Fill in names, company, role or offer focus, relevant proof, and a clear next step.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Polish, Copy, or Launch Email App:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Edit any line directly in the draft box, then copy, save locally, download .TXT, or open in your email client.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-cle-seo-card">
						<h2><?php esc_html_e( 'Effective Outreach Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Lead with Relevance, Not Fluff:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Show why your background fits their team or project early in the note.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Cold Emails Under 30 Seconds Read Time:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Short, scannable paragraphs (~75–120 words) are easier to read on busy inboxes and mobile screens.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Make the Next Step Easy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Ask for a small, clear action rather than a heavy commitment on the first touch.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-cle-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-clfaq-list" id="dnth-cle-faq">
						<details class="dnth-clfaq-item" open>
							<summary>
								<span class="dnth-clfaq-q-left">
									<span class="dnth-clfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I switch between a Cover Letter, Cold Outreach Email, and Follow-Up?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-clfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-clfaq-answer">
								<p><?php esc_html_e( 'Click Cover Letter, Cold Outreach Email, or Follow-Up Email in the mode bar at the top.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-clfaq-item">
							<summary>
								<span class="dnth-clfaq-q-left">
									<span class="dnth-clfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I edit the generated draft or open it directly in my email client?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-clfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-clfaq-answer">
								<p><?php esc_html_e( 'Yes. You can edit directly inside the Draft Output box, copy the text, download a .TXT file, or click Open in Mail to open your default email client with the subject line and message pre-filled.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-clfaq-item">
							<summary>
								<span class="dnth-clfaq-q-left">
									<span class="dnth-clfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'What makes a strong proof or value highlight?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-clfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-clfaq-answer">
								<p><?php esc_html_e( 'Specific projects, relevant skills, or clear results tied to what the recipient cares about.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-clfaq-item">
							<summary>
								<span class="dnth-clfaq-q-left">
									<span class="dnth-clfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my names, links, or draft messages stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-clfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-clfaq-answer">
								<p><?php esc_html_e( 'No. Drafting runs locally inside your browser with zero server upload, and saved templates remain strictly in your browser local storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-clfaq-item">
							<summary>
								<span class="dnth-clfaq-q-left">
									<span class="dnth-clfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom web tools or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-clfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-clfaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom web tools, interactive utilities, or WordPress development.', 'devnahian' ); ?></p>
								<div class="dnth-clfaq-cta-box">
									<span class="dnth-clfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-clfaq-cta-btn">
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

			var modeBtns = document.querySelectorAll('.dnth-cle-mode-btn');
			var presetChips = document.querySelectorAll('.dnth-cle-preset-chip');
			var senderEl = document.getElementById('dnth-l-sender');
			var recipientEl = document.getElementById('dnth-l-recipient');
			var companyEl = document.getElementById('dnth-l-company');
			var roleEl = document.getElementById('dnth-l-role');
			var toneEl = document.getElementById('dnth-l-tone');
			var portfolioEl = document.getElementById('dnth-l-portfolio');
			var proofEl = document.getElementById('dnth-l-proof');
			var ctaEl = document.getElementById('dnth-l-cta');

			var regenBtn = document.getElementById('dnth-l-regen-btn');
			var outEl = document.getElementById('dnth-l-output');
			var copyBtn = document.getElementById('dnth-l-copy-btn');
			var copyLabel = document.getElementById('dnth-l-copy-label');
			var mailtoBtn = document.getElementById('dnth-l-mailto-btn');
			var saveBtn = document.getElementById('dnth-l-save-btn');
			var saveLabel = document.getElementById('dnth-l-save-label');
			var dlBtn = document.getElementById('dnth-l-dl-btn');

			var statsEl = document.getElementById('dnth-l-stats');
			var badgeEl = document.getElementById('dnth-l-draft-badge');
			var savedBox = document.getElementById('dnth-l-saved-box');
			var savedList = document.getElementById('dnth-l-saved-list');
			var faqDetails = document.querySelectorAll('#dnth-cle-faq details.dnth-clfaq-item');

			var storageKey = 'dnth_saved_outreach_v1';
			var currentMode = 'cover';

			var scenarios = {
				dev: {
					mode: 'cover',
					recipient: 'Hiring Team',
					company: 'Northstar Digital',
					role: 'Frontend & WordPress Developer',
					tone: 'warm',
					proof: 'I build clean, fast, mobile-friendly websites and custom WordPress templates with attention to layout structure, Core Web Vitals, and maintainable PHP/JS code.',
					cta: 'Happy to share relevant work samples or hop on a brief call this week.'
				},
				freelance: {
					mode: 'cold',
					recipient: 'Sarah',
					company: 'Brightline Studio',
					role: 'WordPress Speed & Custom Tool Engineering',
					tone: 'concise',
					proof: 'I noticed your site loads several heavy scripts on landing pages. Recently, I helped a content platform cut mobile page weight by 55% and ship custom interactive calculators.',
					cta: 'Would you be open to a 2-minute Loom teardown with a few quick wins?'
				},
				agency: {
					mode: 'cold',
					recipient: 'Alex',
					company: 'Apex Creative',
					role: 'White-Label WordPress Development Partner',
					tone: 'formal',
					proof: 'I partner with design and SEO agencies to turn Figma designs into fast, accessible custom WordPress themes on reliable turnaround schedules.',
					cta: 'If you ever need overflow development capacity, I would glad to send over recent builds.'
				}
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

			function updateMailtoHref(text) {
				if (!mailtoBtn) return;
				var lines = String(text || '').split(/\r?\n/);
				var subj = '';
				var bodyLines = lines;
				if (lines[0] && /^Subject:\s*/i.test(lines[0])) {
					subj = lines[0].replace(/^Subject:\s*/i, '').trim();
					bodyLines = lines.slice(2);
				} else {
					var role = (roleEl ? roleEl.value.trim() : '') || 'Application';
					var sender = (senderEl ? senderEl.value.trim() : '') || '';
					subj = role + (sender ? (' — ' + sender) : '');
				}
				mailtoBtn.href = 'mailto:?subject=' + encodeURIComponent(subj) + '&body=' + encodeURIComponent(bodyLines.join('\n'));
			}

			function updateDraftStats(text) {
				if (!statsEl) return;
				var val = String(text || '');
				var words = val.trim() ? val.trim().split(/\s+/).length : 0;
				var readSec = words > 0 ? Math.max(5, Math.round((words / 200) * 60)) : 0;
				statsEl.textContent = words + ' words • ' + val.length + ' chars • ~' + readSec + 's read';
				updateMailtoHref(val);
			}

			function buildDraft(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (!outEl) return;

				var sender = (senderEl ? senderEl.value.trim() : '') || 'Your Name';
				var recipient = (recipientEl ? recipientEl.value.trim() : '') || 'Hiring Team';
				var company = (companyEl ? companyEl.value.trim() : '') || 'your team';
				var role = (roleEl ? roleEl.value.trim() : '') || 'this role';
				var tone = toneEl ? toneEl.value : 'warm';
				var portfolio = portfolioEl ? portfolioEl.value.trim() : '';
				var proof = (proofEl ? proofEl.value.trim() : '') || 'I bring practical experience and reliable execution.';
				var cta = (ctaEl ? ctaEl.value.trim() : '') || 'I would welcome the chance to connect.';

				var signOffBlock = sender + (portfolio ? ('\n' + portfolio) : '');
				var draftText = '';

				if (currentMode === 'cold') {
					if (badgeEl) badgeEl.textContent = 'Mode: Cold Outreach Email';

					var subjectLine = 'Subject: Quick idea for ' + company + ' (' + role + ')';
					var greeting = 'Hi ' + recipient + ',';
					var opening = 'I have been following ' + company + ' and wanted to reach out regarding ' + role + '.';
					var signOff = 'Best,\n' + signOffBlock;

					if (tone === 'concise') {
						subjectLine = 'Subject: ' + role + ' at ' + company;
						opening = 'Reaching out briefly about ' + role + ' with ' + company + '.';
						signOff = 'Thanks,\n' + signOffBlock;
					} else if (tone === 'formal') {
						subjectLine = 'Subject: Introduction regarding ' + role + ' — ' + company;
						greeting = 'Hello ' + recipient + ',';
						opening = 'I am reaching out to introduce my work in relation to ' + role + ' at ' + company + '.';
						signOff = 'Sincerely,\n' + signOffBlock;
					}

					draftText = [subjectLine, '', greeting, '', opening, '', proof, '', cta, '', signOff].join('\n');
				} else if (currentMode === 'followup') {
					if (badgeEl) badgeEl.textContent = 'Mode: Follow-Up Email';

					var fuSubject = 'Subject: Following up: ' + role + ' at ' + company;
					var fuGreeting = 'Hi ' + recipient + ',';
					var fuOpening = 'I wanted to briefly follow up on my previous note regarding ' + role + ' at ' + company + '.';
					var fuSignOff = 'Best regards,\n' + signOffBlock;

					if (tone === 'concise') {
						fuSubject = 'Subject: Quick bump — ' + role;
						fuOpening = 'Just bumping my earlier note about ' + role + ' for ' + company + ' in case it got buried.';
						fuSignOff = 'Thanks,\n' + signOffBlock;
					} else if (tone === 'formal') {
						fuSubject = 'Subject: Follow-up regarding ' + role + ' — ' + company;
						fuOpening = 'I am writing to follow up on my earlier message concerning the ' + role + ' opportunity with ' + company + '.';
						fuSignOff = 'Sincerely,\n' + signOffBlock;
					}

					draftText = [fuSubject, '', fuGreeting, '', fuOpening, '', 'As a quick recap: ' + proof, '', cta, '', fuSignOff].join('\n');
				} else {
					if (badgeEl) badgeEl.textContent = 'Mode: Cover Letter';

					var letterGreeting = 'Dear ' + recipient + ',';
					var letterOpening = 'I am writing to express my interest in the ' + role + ' role at ' + company + '.';
					var fitLine = 'I value clear communication, structured execution, and practical outcomes that help ' + company + ' move forward.';
					var letterSignOff = 'Sincerely,\n' + signOffBlock;

					if (tone === 'concise') {
						letterGreeting = 'Hi ' + recipient + ',';
						letterOpening = 'I would like to apply for the ' + role + ' role at ' + company + '.';
						fitLine = 'My focus is delivering dependable work that aligns directly with ' + company + '.';
						letterSignOff = 'Best regards,\n' + signOffBlock;
					} else if (tone === 'formal') {
						letterGreeting = 'Dear ' + recipient + ',';
						letterOpening = 'Please accept this note as my application for the ' + role + ' position with ' + company + '.';
						fitLine = 'I am committed to high standards, steady collaboration, and measurable results for ' + company + '.';
						letterSignOff = 'Respectfully,\n' + signOffBlock;
					}

					draftText = [letterGreeting, '', letterOpening, '', proof + ' ' + fitLine, '', cta, '', letterSignOff].join('\n');
				}

				outEl.value = draftText;
				updateDraftStats(draftText);
			}

			function loadSavedTemplates() {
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
					pill.className = 'dnth-cle-saved-pill';

					var loadBtn = document.createElement('button');
					loadBtn.type = 'button';
					loadBtn.className = 'dnth-cle-saved-load';
					loadBtn.textContent = item.label || ('Draft #' + (idx + 1));
					loadBtn.addEventListener('click', function() {
						currentMode = item.mode || 'cover';
						modeBtns.forEach(function(b) {
							b.classList.toggle('is-active', b.getAttribute('data-cmode') === currentMode);
						});
						if (senderEl) senderEl.value = item.sender || '';
						if (recipientEl) recipientEl.value = item.recipient || '';
						if (companyEl) companyEl.value = item.company || '';
						if (roleEl) roleEl.value = item.role || '';
						if (toneEl) toneEl.value = item.tone || 'warm';
						if (portfolioEl) portfolioEl.value = item.portfolio || '';
						if (proofEl) proofEl.value = item.proof || '';
						if (ctaEl) ctaEl.value = item.cta || '';
						buildDraft(true);
					});

					var delBtn = document.createElement('button');
					delBtn.type = 'button';
					delBtn.className = 'dnth-cle-saved-del';
					delBtn.setAttribute('aria-label', 'Remove saved draft');
					delBtn.textContent = '×';
					delBtn.addEventListener('click', function() {
						items.splice(idx, 1);
						try { localStorage.setItem(storageKey, JSON.stringify(items)); } catch (e) {}
						loadSavedTemplates();
					});

					pill.appendChild(loadBtn);
					pill.appendChild(delBtn);
					savedList.appendChild(pill);
				});
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentMode = btn.getAttribute('data-cmode') || 'cover';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					buildDraft(true);
				});
			});

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var key = chip.getAttribute('data-cpreset') || 'dev';
					var sc = scenarios[key];
					if (!sc) return;
					currentMode = sc.mode;
					modeBtns.forEach(function(b) {
						b.classList.toggle('is-active', b.getAttribute('data-cmode') === currentMode);
					});
					if (recipientEl) recipientEl.value = sc.recipient;
					if (companyEl) companyEl.value = sc.company;
					if (roleEl) roleEl.value = sc.role;
					if (toneEl) toneEl.value = sc.tone;
					if (proofEl) proofEl.value = sc.proof;
					if (ctaEl) ctaEl.value = sc.cta;
					buildDraft(true);
				});
			});

			[senderEl, recipientEl, companyEl, roleEl, toneEl, portfolioEl, proofEl, ctaEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', function() { buildDraft(true); });
			});

			if (regenBtn) {
				regenBtn.addEventListener('click', function() { buildDraft(true); });
			}

			if (outEl) {
				outEl.addEventListener('input', function() {
					updateDraftStats(outEl.value);
				});
			}

			if (mailtoBtn) {
				mailtoBtn.addEventListener('click', function() {
					recordToolUsage();
				});
			}

			if (saveBtn) {
				saveBtn.addEventListener('click', function() {
					recordToolUsage();
					var items = [];
					try {
						items = JSON.parse(localStorage.getItem(storageKey) || '[]');
					} catch (e) { items = []; }

					var comp = (companyEl && companyEl.value.trim()) ? companyEl.value.trim() : 'Draft';
					items.unshift({
						label: '[' + currentMode.toUpperCase() + '] ' + comp,
						mode: currentMode,
						sender: senderEl ? senderEl.value : '',
						recipient: recipientEl ? recipientEl.value : '',
						company: companyEl ? companyEl.value : '',
						role: roleEl ? roleEl.value : '',
						tone: toneEl ? toneEl.value : 'warm',
						portfolio: portfolioEl ? portfolioEl.value : '',
						proof: proofEl ? proofEl.value : '',
						cta: ctaEl ? ctaEl.value : ''
					});
					items = items.slice(0, 8);
					try { localStorage.setItem(storageKey, JSON.stringify(items)); } catch (e) {}
					loadSavedTemplates();

					saveBtn.classList.add('is-saved');
					if (saveLabel) saveLabel.textContent = 'Saved!';
					setTimeout(function() {
						saveBtn.classList.remove('is-saved');
						if (saveLabel) saveLabel.textContent = 'Save';
					}, 1400);
				});
			}

			if (dlBtn && outEl) {
				dlBtn.addEventListener('click', function() {
					if (!outEl.value.trim()) return;
					recordToolUsage();
					var blob = new Blob([outEl.value + '\n'], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = currentMode + '-draft.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value.trim()) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Draft';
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

			buildDraft(false);
			loadSavedTemplates();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();