<?php
/**
 * Template Name: Tool - Daily Focus & Task Priority Planner
 * Description: Client-side daily focus and task priority planner with top 3 priorities, focus block presets, built-in live focus timer, interactive task checklist with progress bar, localStorage persistence, Markdown/TXT download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Daily Focus & Task Priority Planner', 'devnahian' );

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
			'description'         => 'Free online Daily Focus & Task Priority Planner. Organize top 3 daily priorities, focus block minutes, a live focus countdown timer, an interactive task checklist with progress tracking, and guardrail notes locally in your browser.',
			'applicationCategory' => 'ProductivityApplication',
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
				'Plans top 3 daily priorities alongside focus block minutes, presets, and a live focus timer',
				'Interactive task checklist with completion progress bar and Markdown/TXT export',
				'Includes distraction/session guardrail notes, localStorage auto-save, and one-click copy',
				'Zero server upload browser-only daily planner',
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
					'name'           => 'Why limit Top Daily Priorities to three main items?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Focusing on a small set of high-impact priorities keeps your day realistic and helps ensure critical work actually gets finished.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does the built-in Focus Timer and interactive checklist work?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'You can start, pause, or reset a live countdown timer based on your focus block minutes, and check off priorities or supporting tasks to track daily completion progress.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I adjust the focus block length to fit my work style?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Enter any focus block duration in minutes (such as 25, 45, 60, or 90 minutes) or pick a preset to match your preferred rhythm.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my daily plans or tasks stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Planning, checklist tracking, and timer execution run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom productivity tools or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom web tools, productivity utilities, or WordPress development.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-dfp-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-dfp-wrap { padding: 20px 0 68px; } }
		.dnth-dfp-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-dfp-card { padding: 16px; border-radius: 20px; } }
		.dnth-dfp-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-dfp-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-dfp-pill {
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
		.dnth-dfp-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-dfp-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-dfp-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-dfp-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Grid */
		.dnth-dfp-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-dfp-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-dfp-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-dfp-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-dfp-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-dfp-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-dfp-row-2 { grid-template-columns: 1fr; } }
		.dnth-dfp-field {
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
		.dnth-dfp-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-dfp-presets { display: flex; gap: 7px; flex-wrap: wrap; }
		.dnth-dfp-chip {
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
		.dnth-dfp-chip:hover,
		.dnth-dfp-chip.is-active {
			border-color: #0284c7;
			color: #ffffff;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
		}
		.dnth-dfp-input,
		.dnth-dfp-textarea {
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
		.dnth-dfp-input { height: 40px; padding: 0 11px; }
		.dnth-dfp-textarea { min-height: 86px; padding: 10px 12px; line-height: 1.55; resize: vertical; }
		.dnth-dfp-input:focus, .dnth-dfp-textarea:focus, .dnth-dfp-out-area:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		/* Focus Timer Strip */
		.dnth-dfp-timer-box {
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			border-radius: 14px;
			padding: 11px 14px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-dfp-timer-clock {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 16px;
			font-weight: 800;
			color: #0369a1;
		}
		.dnth-dfp-timer-btns { display: inline-flex; align-items: center; gap: 6px; }
		.dnth-dfp-tbtn {
			appearance: none;
			border: 1px solid #0284c7;
			background: #0284c7;
			color: #ffffff;
			padding: 5px 11px;
			border-radius: 8px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-dfp-tbtn.is-sec {
			background: #ffffff;
			color: #0369a1;
		}

		/* Summary & Progress */
		.dnth-dfp-summary-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			background: #0f172a;
			color: #f8fafc;
			border-radius: 14px;
			padding: 11px 15px;
			font-size: 12px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-dfp-summary-bar span { color: #7dd3fc; }
		.dnth-dfp-prog-track {
			height: 7px;
			background: #e2e8f0;
			border-radius: 999px;
			overflow: hidden;
		}
		.dnth-dfp-prog-fill {
			height: 100%;
			width: 0%;
			background: linear-gradient(90deg, #0284c7, #10b981);
			transition: width 0.2s ease;
		}

		/* Interactive Checklist */
		.dnth-dfp-chk-list {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 10px 13px;
			display: flex;
			flex-direction: column;
			gap: 6px;
			max-height: 185px;
			overflow-y: auto;
		}
		.dnth-dfp-chk-item {
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 12.5px;
			font-weight: 600;
			color: #1e293b;
			cursor: pointer;
			padding: 3px 0;
		}
		.dnth-dfp-chk-item input { accent-color: #059669; width: 15px; height: 15px; flex-shrink: 0; }
		.dnth-dfp-chk-item.is-done span { text-decoration: line-through; color: #94a3b8; }

		.dnth-dfp-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-dfp-out-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-dfp-out-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-dfp-out-actions { width: 100%; } }
		.dnth-dfp-reset {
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
		.dnth-dfp-reset:hover { border-color: #0f172a; color: #0f172a; }
		.dnth-dfp-copy {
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
		@media (max-width: 480px) { .dnth-dfp-reset, .dnth-dfp-copy { flex: 1 1 auto; } }
		.dnth-dfp-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-dfp-copy.is-copied { background: #15803d; }

		.dnth-dfp-out-area {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 210px;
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
		@media (max-width: 640px) { .dnth-dfp-out-area { min-height: 185px; padding: 12px; font-size: 12px; } }
		.dnth-dfp-out-area:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* SEO & FAQ */
		.dnth-dfp-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-dfp-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-dfp-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-dfp-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-dfp-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-dfp-seo-card p, .dnth-dfp-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-dfp-seo-card p { margin: 0 0 12px; }
		.dnth-dfp-seo-card ol, .dnth-dfp-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-dfp-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-dffaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-dffaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-dffaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-dffaq-item summary {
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
		@media (max-width: 600px) { .dnth-dffaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-dffaq-item summary::-webkit-details-marker { display: none; }
		.dnth-dffaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-dffaq-q-icon {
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
		.dnth-dffaq-item[open] .dnth-dffaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-dffaq-chevron {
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
		.dnth-dffaq-item[open] .dnth-dffaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-dffaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-dffaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-dffaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-dffaq-cta-box {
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
		.dnth-dffaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-dffaq-cta-btn {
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
		.dnth-dffaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Plan top daily priorities, focus block minutes, a live focus timer, and an interactive task checklist locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-dfp-wrap">
		<div class="dnth-container">
			<div class="dnth-dfp-card">
				<div class="dnth-dfp-topbar">
					<div class="dnth-dfp-pills">
						<span class="dnth-dfp-pill"><?php esc_html_e( 'Focus & Priorities Pro', 'devnahian' ); ?></span>
						<span class="dnth-dfp-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-dfp-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-dfp-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-dfp-note"><?php esc_html_e( 'Top 3 priorities, live focus timer, checklist & auto-save', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-dfp-grid">
					<div class="dnth-dfp-panel">
						<h2><?php esc_html_e( 'Today’s Plan Inputs', 'devnahian' ); ?></h2>

						<div class="dnth-dfp-row-2">
							<div class="dnth-dfp-field">
								<label for="dnth-f-date"><?php esc_html_e( 'Day / Label', 'devnahian' ); ?></label>
								<input type="text" id="dnth-f-date" class="dnth-dfp-input" value="Today’s Focus Plan" />
							</div>
							<div class="dnth-dfp-field">
								<label for="dnth-f-mins"><?php esc_html_e( 'Focus Block (min)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-f-mins" class="dnth-dfp-input" min="5" max="240" value="45" />
							</div>
						</div>

						<div class="dnth-dfp-presets" role="group" aria-label="<?php esc_attr_e( 'Focus block presets', 'devnahian' ); ?>">
							<button type="button" class="dnth-dfp-chip" data-mins="25">25m Sprint</button>
							<button type="button" class="dnth-dfp-chip is-active" data-mins="45">45m Block</button>
							<button type="button" class="dnth-dfp-chip" data-mins="60">60m Deep</button>
							<button type="button" class="dnth-dfp-chip" data-mins="90">90m Session</button>
						</div>

						<div class="dnth-dfp-timer-box">
							<span class="dnth-dfp-timer-clock" id="dnth-f-timer-clock">45:00</span>
							<div class="dnth-dfp-timer-btns">
								<button type="button" class="dnth-dfp-tbtn" id="dnth-f-timer-toggle"><?php esc_html_e( 'Start Timer', 'devnahian' ); ?></button>
								<button type="button" class="dnth-dfp-tbtn is-sec" id="dnth-f-timer-reset"><?php esc_html_e( 'Reset', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-dfp-field">
							<label for="dnth-f-p1"><?php esc_html_e( 'Priority #1 (Must-Do)', 'devnahian' ); ?></label>
							<input type="text" id="dnth-f-p1" class="dnth-dfp-input" value="Ship core feature or main deliverable" />
						</div>

						<div class="dnth-dfp-field">
							<label for="dnth-f-p2"><?php esc_html_e( 'Priority #2', 'devnahian' ); ?></label>
							<input type="text" id="dnth-f-p2" class="dnth-dfp-input" value="Review open feedback and test edge cases" />
						</div>

						<div class="dnth-dfp-field">
							<label for="dnth-f-p3"><?php esc_html_e( 'Priority #3', 'devnahian' ); ?></label>
							<input type="text" id="dnth-f-p3" class="dnth-dfp-input" value="Clear inbox and prep tomorrow’s top task" />
						</div>

						<div class="dnth-dfp-field">
							<label for="dnth-f-tasks"><?php esc_html_e( 'Supporting Tasks (One Per Line)', 'devnahian' ); ?></label>
							<textarea id="dnth-f-tasks" class="dnth-dfp-textarea" aria-label="<?php esc_attr_e( 'Supporting tasks one per line', 'devnahian' ); ?>"><?php echo esc_textarea( "Update documentation notes\nCheck mobile layout spacing\nSend status update" ); ?></textarea>
						</div>

						<div class="dnth-dfp-field">
							<label for="dnth-f-note"><?php esc_html_e( 'Focus Note / Guardrail', 'devnahian' ); ?></label>
							<input type="text" id="dnth-f-note" class="dnth-dfp-input" value="Finish Priority #1 before opening non-urgent chats." />
						</div>
					</div>

					<div class="dnth-dfp-panel">
						<div class="dnth-dfp-out-head">
							<h2><?php esc_html_e( 'Checklist & Formatted Plan', 'devnahian' ); ?></h2>
							<div class="dnth-dfp-out-actions">
								<button type="button" class="dnth-dfp-copy" id="dnth-f-copy-btn">
									<span id="dnth-f-copy-label"><?php esc_html_e( 'Copy Plan', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-dfp-reset" id="dnth-f-dl-btn"><?php esc_html_e( '.MD', 'devnahian' ); ?></button>
								<button type="button" class="dnth-dfp-reset" id="dnth-f-reset-btn"><?php esc_html_e( 'Rebuild', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-dfp-summary-bar" id="dnth-f-summary-bar">
							<span>0 Priorities</span>
							<span>0 Tasks</span>
							<span>0% Done</span>
						</div>

						<div class="dnth-dfp-prog-track">
							<div class="dnth-dfp-prog-fill" id="dnth-f-prog-fill"></div>
						</div>

						<div class="dnth-dfp-chk-list" id="dnth-f-chk-list" aria-label="<?php esc_attr_e( 'Interactive task checklist', 'devnahian' ); ?>"></div>

						<textarea id="dnth-f-output" class="dnth-dfp-out-area" aria-label="<?php esc_attr_e( 'Formatted daily focus plan output', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-dfp-seo">
				<div class="dnth-dfp-seo-grid">
					<div class="dnth-dfp-seo-card">
						<h2><?php esc_html_e( 'How to Plan a Focused Day', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Top 3 Priorities & Focus Timer:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose your three main daily outcomes, set your focus block length, and start the live timer when you begin.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'List Supporting Tasks & Check Off Progress:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Add secondary tasks one per line and check items off in the interactive checklist as you complete them.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Download Your Plan:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the formatted plan or download it as a Markdown (.MD) checklist file.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-dfp-seo-card">
						<h2><?php esc_html_e( 'Prioritization & Focus Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Protect Your First Focus Block:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Give Priority #1 uninterrupted time early before reacting to messages.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Supporting Lists Manageable:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Move overflow items to another day rather than overloading a single schedule.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Write a Clear Guardrail:', 'devnahian' ); ?></strong> <?php esc_html_e( 'A short reminder helps you spot distractions when switching between tasks.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-dfp-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-dffaq-list" id="dnth-dfp-faq">
						<details class="dnth-dffaq-item" open>
							<summary>
								<span class="dnth-dffaq-q-left">
									<span class="dnth-dffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
									</span>
									<span><?php esc_html_e( 'Why limit Top Daily Priorities to three main items?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dffaq-answer">
								<p><?php esc_html_e( 'A focused set of priorities keeps your day realistic and helps ensure high-value work gets finished.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dffaq-item">
							<summary>
								<span class="dnth-dffaq-q-left">
									<span class="dnth-dffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the built-in Focus Timer and interactive checklist work?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dffaq-answer">
								<p><?php esc_html_e( 'Start, pause, or reset the countdown timer for your focus block, and tick items off in the checklist to update your completion percentage and formatted plan.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dffaq-item">
							<summary>
								<span class="dnth-dffaq-q-left">
									<span class="dnth-dffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I adjust the focus block length to fit my work style?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dffaq-answer">
								<p><?php esc_html_e( 'Yes. Enter any minute value in Focus Block or pick a preset to match your preferred session length.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dffaq-item">
							<summary>
								<span class="dnth-dffaq-q-left">
									<span class="dnth-dffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my daily plans or tasks stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dffaq-answer">
								<p><?php esc_html_e( 'No. Planning runs locally inside your browser with zero server upload, and auto-saved state stays in your browser local storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dffaq-item">
							<summary>
								<span class="dnth-dffaq-q-left">
									<span class="dnth-dffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom productivity tools or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dffaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom web tools, productivity utilities, or WordPress development.', 'devnahian' ); ?></p>
								<div class="dnth-dffaq-cta-box">
									<span class="dnth-dffaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-dffaq-cta-btn">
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

			var dateEl = document.getElementById('dnth-f-date');
			var minsEl = document.getElementById('dnth-f-mins');
			var presetChips = document.querySelectorAll('.dnth-dfp-chip');

			var timerClockEl = document.getElementById('dnth-f-timer-clock');
			var timerToggleBtn = document.getElementById('dnth-f-timer-toggle');
			var timerResetBtn = document.getElementById('dnth-f-timer-reset');

			var p1El = document.getElementById('dnth-f-p1');
			var p2El = document.getElementById('dnth-f-p2');
			var p3El = document.getElementById('dnth-f-p3');
			var tasksEl = document.getElementById('dnth-f-tasks');
			var noteEl = document.getElementById('dnth-f-note');

			var summaryBar = document.getElementById('dnth-f-summary-bar');
			var progFill = document.getElementById('dnth-f-prog-fill');
			var chkListEl = document.getElementById('dnth-f-chk-list');
			var resetBtn = document.getElementById('dnth-f-reset-btn');
			var dlBtn = document.getElementById('dnth-f-dl-btn');
			var outEl = document.getElementById('dnth-f-output');
			var copyBtn = document.getElementById('dnth-f-copy-btn');
			var copyLabel = document.getElementById('dnth-f-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-dfp-faq details.dnth-dffaq-item');

			var stateKey = 'dnth_focus_planner_v1';
			var doneMap = {};
			var timerSec = 45 * 60;
			var timerInterval = null;
			var isTimerRunning = false;

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function formatClock(sec) {
				var safe = Math.max(0, sec);
				var m = Math.floor(safe / 60);
				var s = safe % 60;
				return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
			}

			function resetTimerToMins(mins) {
				if (timerInterval) {
					clearInterval(timerInterval);
					timerInterval = null;
				}
				isTimerRunning = false;
				timerSec = mins * 60;
				if (timerClockEl) timerClockEl.textContent = formatClock(timerSec);
				if (timerToggleBtn) timerToggleBtn.textContent = 'Start Timer';
			}

			if (timerToggleBtn) {
				timerToggleBtn.addEventListener('click', function() {
					recordToolUsage();
					if (isTimerRunning) {
						clearInterval(timerInterval);
						timerInterval = null;
						isTimerRunning = false;
						timerToggleBtn.textContent = 'Resume';
					} else {
						if (timerSec <= 0) {
							var mVal = Math.max(5, Math.min(240, parseInt(minsEl ? minsEl.value : 45, 10) || 45));
							timerSec = mVal * 60;
						}
						isTimerRunning = true;
						timerToggleBtn.textContent = 'Pause';
						timerInterval = setInterval(function() {
							timerSec -= 1;
							if (timerClockEl) timerClockEl.textContent = formatClock(timerSec);
							if (timerSec <= 0) {
								clearInterval(timerInterval);
								timerInterval = null;
								isTimerRunning = false;
								if (timerToggleBtn) timerToggleBtn.textContent = 'Start Timer';
								if (timerClockEl) timerClockEl.textContent = 'Done!';
							}
						}, 1000);
					}
				});
			}

			if (timerResetBtn) {
				timerResetBtn.addEventListener('click', function() {
					var mVal = Math.max(5, Math.min(240, parseInt(minsEl ? minsEl.value : 45, 10) || 45));
					resetTimerToMins(mVal);
				});
			}

			function syncPresetButtons(mins) {
				presetChips.forEach(function(chip) {
					var val = parseInt(chip.getAttribute('data-mins') || '0', 10);
					chip.classList.toggle('is-active', val === mins);
				});
			}

			function saveLocalState() {
				try {
					localStorage.setItem(stateKey, JSON.stringify({
						heading: dateEl ? dateEl.value : '',
						mins: minsEl ? minsEl.value : '45',
						p1: p1El ? p1El.value : '',
						p2: p2El ? p2El.value : '',
						p3: p3El ? p3El.value : '',
						tasks: tasksEl ? tasksEl.value : '',
						note: noteEl ? noteEl.value : '',
						doneMap: doneMap
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(stateKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (typeof st.heading === 'string' && dateEl) dateEl.value = st.heading;
					if (typeof st.mins === 'string' && minsEl) minsEl.value = st.mins;
					if (typeof st.p1 === 'string' && p1El) p1El.value = st.p1;
					if (typeof st.p2 === 'string' && p2El) p2El.value = st.p2;
					if (typeof st.p3 === 'string' && p3El) p3El.value = st.p3;
					if (typeof st.tasks === 'string' && tasksEl) tasksEl.value = st.tasks;
					if (typeof st.note === 'string' && noteEl) noteEl.value = st.note;
					if (st.doneMap && typeof st.doneMap === 'object') doneMap = st.doneMap;
				} catch (e) {}
			}

			function renderPlan(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (!outEl) return;

				var heading = (dateEl ? dateEl.value.trim() : '') || 'Today’s Focus Plan';
				var mins = Math.max(5, Math.min(240, parseInt(minsEl ? minsEl.value : 45, 10) || 45));
				syncPresetButtons(mins);

				if (!isTimerRunning && timerSec === 45 * 60 && mins !== 45) {
					timerSec = mins * 60;
					if (timerClockEl) timerClockEl.textContent = formatClock(timerSec);
				}

				var priorities = [
					p1El ? p1El.value.trim() : '',
					p2El ? p2El.value.trim() : '',
					p3El ? p3El.value.trim() : ''
				].filter(Boolean);

				var tasks = (tasksEl ? tasksEl.value : '')
					.split(/\r?\n/)
					.map(function(l) { return l.trim().replace(/^[-*•\[\]xX\s]+/, ''); })
					.filter(Boolean);

				var note = (noteEl ? noteEl.value.trim() : '');
				var allItems = [];
				priorities.forEach(function(pr, idx) {
					allItems.push({ id: 'p_' + idx, text: 'P' + (idx + 1) + ': ' + pr, isPriority: true, index: idx });
				});
				tasks.forEach(function(tk, idx) {
					allItems.push({ id: 't_' + idx, text: tk, isPriority: false, index: idx });
				});

				var completedCount = 0;
				allItems.forEach(function(it) {
					if (doneMap[it.id]) completedCount++;
				});
				var pct = allItems.length ? Math.round((completedCount / allItems.length) * 100) : 0;

				if (summaryBar) {
					summaryBar.innerHTML =
						'<span>' + priorities.length + (priorities.length === 1 ? ' Priority' : ' Priorities') + '</span>' +
						'<span>' + tasks.length + (tasks.length === 1 ? ' Task' : ' Tasks') + '</span>' +
						'<span>' + pct + '% Done (' + completedCount + '/' + allItems.length + ')</span>';
				}
				if (progFill) progFill.style.width = pct + '%';

				if (chkListEl) {
					chkListEl.innerHTML = '';
					if (!allItems.length) {
						chkListEl.innerHTML = '<div style="font-size:12px;color:#64748b;">Add priorities or supporting tasks to build your checklist.</div>';
					} else {
						allItems.forEach(function(it) {
							var row = document.createElement('label');
							var checked = Boolean(doneMap[it.id]);
							row.className = 'dnth-dfp-chk-item' + (checked ? ' is-done' : '');

							var cb = document.createElement('input');
							cb.type = 'checkbox';
							cb.checked = checked;
							cb.addEventListener('change', function() {
								doneMap[it.id] = cb.checked;
								saveLocalState();
								renderPlan(true);
							});

							var span = document.createElement('span');
							span.textContent = it.text;

							row.appendChild(cb);
							row.appendChild(span);
							chkListEl.appendChild(row);
						});
					}
				}

				var lines = [
					'# ' + heading,
					'Focus Block: ' + mins + ' minutes',
					'',
					'## TOP PRIORITIES'
				];

				if (priorities.length) {
					priorities.forEach(function(pr, idx) {
						var mark = doneMap['p_' + idx] ? '[x]' : '[ ]';
						lines.push((idx + 1) + '. ' + mark + ' ' + pr);
					});
				} else {
					lines.push('1. [ ] Add your top priority');
				}

				lines.push('', '## SUPPORTING TASKS');
				if (tasks.length) {
					tasks.forEach(function(tk, idx) {
						var mark = doneMap['t_' + idx] ? '[x]' : '[ ]';
						lines.push('- ' + mark + ' ' + tk);
					});
				} else {
					lines.push('- [ ] None listed');
				}

				if (note) {
					lines.push('', '## GUARDRAIL / NOTE', note);
				}

				outEl.value = lines.join('\n');
				saveLocalState();
			}

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var val = parseInt(chip.getAttribute('data-mins') || '45', 10);
					if (minsEl) minsEl.value = String(val);
					resetTimerToMins(val);
					renderPlan(true);
				});
			});

			[dateEl, minsEl, p1El, p2El, p3El, tasksEl, noteEl].forEach(function(el) {
				if (el) {
					el.addEventListener('input', function() {
						if (el === minsEl && !isTimerRunning) {
							var mVal = Math.max(5, Math.min(240, parseInt(minsEl.value, 10) || 45));
							timerSec = mVal * 60;
							if (timerClockEl) timerClockEl.textContent = formatClock(timerSec);
						}
						renderPlan(true);
					});
				}
			});

			if (resetBtn) {
				resetBtn.addEventListener('click', function() { renderPlan(true); });
			}

			if (dlBtn && outEl) {
				dlBtn.addEventListener('click', function() {
					if (!outEl.value.trim()) return;
					recordToolUsage();
					var blob = new Blob([outEl.value + '\n'], { type: 'text/markdown;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'daily-focus-plan.md';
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
							if (copyLabel) copyLabel.textContent = 'Copy Plan';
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

			loadLocalState();
			var initMins = Math.max(5, Math.min(240, parseInt(minsEl ? minsEl.value : 45, 10) || 45));
			resetTimerToMins(initMins);
			renderPlan(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();