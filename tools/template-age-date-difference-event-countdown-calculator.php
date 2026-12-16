<?php
/**
 * Template Name: Tool - Age, Date Difference & Event Countdown Calculator
 * Description: Client-side age, date-to-date difference, business days, milestone tracker, zodiac sign, and live event countdown calculator with real-time cache-proof usage counter, shareable URL, TXT export, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Age, Date Difference & Event Countdown Calculator', 'devnahian' );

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
			'description'         => 'Free online Age, Date Difference & Event Countdown Calculator. Compute exact calendar years, months, days, business days, weekends, total hours, minutes, day milestones, zodiac sign, and live event countdowns locally in your browser.',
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
				'Calculates exact age or date span in calendar years, months, and days',
				'Breaks down working business days (Monday-Friday) versus weekend days',
				'Displays live real-time ticking countdown for future target dates',
				'Calculates next round-number day milestone (e.g., 10,000th day) and zodiac sign',
				'Supports shareable URL parameters, TXT export, date swap, and one-click summary copy',
				'Runs locally in browser with zero server upload',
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
					'name'           => 'How do I calculate age versus time until an upcoming event?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Set Start / Birth Date to a birth date and Target / End Date to today or a future date to calculate exact age; set Start Date to today and Target Date to an event date for a live countdown.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How are business days and weekend days counted?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'The calculator counts every Monday through Friday between the two dates as business days and every Saturday and Sunday as weekend days.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What is the Next Day Milestone feature?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Based on your start date, it calculates the exact calendar date when you or your project will reach the next major day milestone such as 1,000, 5,000, 10,000, or 15,000 days.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my dates stored or uploaded to any server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All date calculations run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I share a specific date calculation or request custom WordPress tools?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Use the Share Link button to copy a direct link preloaded with your selected dates, or contact us for custom calculators and WordPress development.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-adc-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 38%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-adc-wrap { padding: 20px 0 68px; }
		}
		.dnth-adc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-adc-card { padding: 16px; border-radius: 20px; }
		}
		.dnth-adc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 24px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-adc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-adc-pill {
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
		.dnth-adc-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-adc-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-adc-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-adc-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}
		.dnth-adc-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-adc-grid { grid-template-columns: 1fr; gap: 18px; }
		}
		.dnth-adc-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 16px;
			min-width: 0;
		}
		@media (max-width: 640px) {
			.dnth-adc-panel { padding: 15px; border-radius: 16px; gap: 14px; }
		}
		.dnth-adc-panel h2 {
			margin: 0;
			font-size: 1.1rem;
			font-weight: 800;
			color: #0f172a;
			letter-spacing: -0.01em;
		}
		.dnth-adc-presets {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-adc-preset-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 14px;
			min-height: 38px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.16s ease;
			display: inline-flex;
			align-items: center;
		}
		.dnth-adc-preset-btn:hover,
		.dnth-adc-preset-btn:focus-visible,
		.dnth-adc-preset-btn.is-active {
			border-color: #0284c7;
			color: #ffffff;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			box-shadow: 0 6px 14px rgba(2, 132, 199, 0.22);
			outline: none;
		}
		.dnth-adc-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-adc-row-2 { grid-template-columns: 1fr; }
		}
		.dnth-adc-field {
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
		.dnth-adc-field-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
		}
		.dnth-adc-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-adc-weekday-tag {
			font-size: 11px;
			font-weight: 700;
			color: #0369a1;
			background: #f0f9ff;
			padding: 2px 8px;
			border-radius: 999px;
		}
		.dnth-adc-input {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 44px;
			padding: 0 12px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 14px;
			font-weight: 700;
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-adc-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-adc-offset-row {
			display: flex;
			align-items: center;
			gap: 6px;
			flex-wrap: wrap;
		}
		.dnth-adc-offset-label {
			font-size: 11.5px;
			font-weight: 700;
			color: #64748b;
			margin-right: 2px;
		}
		.dnth-adc-offset-chip {
			appearance: none;
			border: 1px solid #e2e8f0;
			background: #f8fafc;
			color: #334155;
			padding: 4px 10px;
			border-radius: 8px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.14s ease;
		}
		.dnth-adc-offset-chip:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}
		.dnth-adc-actions-bar {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}
		@media (max-width: 420px) {
			.dnth-adc-actions-bar { grid-template-columns: 1fr; }
		}
		.dnth-adc-ghost-btn {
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
		.dnth-adc-ghost-btn:hover,
		.dnth-adc-ghost-btn:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-adc-hero-stat {
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			color: #ffffff;
			border-radius: 16px;
			padding: 16px 18px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			box-shadow: 0 10px 24px -6px rgba(15, 23, 42, 0.28);
		}
		.dnth-adc-hero-stat-label {
			font-size: 11px;
			text-transform: uppercase;
			letter-spacing: 0.06em;
			color: #93c5fd;
			font-weight: 800;
			margin-bottom: 3px;
		}
		.dnth-adc-hero-stat-val {
			font-size: 1.35rem;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			color: #ffffff;
		}
		@media (max-width: 480px) {
			.dnth-adc-hero-stat-val { font-size: 1.15rem; }
		}
		.dnth-adc-hero-stat-sub {
			font-size: 12px;
			color: #e0f2fe;
			background: rgba(255, 255, 255, 0.1);
			border: 1px solid rgba(255, 255, 255, 0.16);
			padding: 5px 10px;
			border-radius: 999px;
			font-weight: 700;
		}
		.dnth-adc-live-ticker {
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			border-radius: 13px;
			padding: 10px 14px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-adc-live-ticker-lbl {
			font-size: 12px;
			font-weight: 800;
			color: #0369a1;
			display: inline-flex;
			align-items: center;
			gap: 6px;
		}
		.dnth-adc-live-ticker-val {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-adc-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-adc-export-group {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			flex-wrap: wrap;
		}
		.dnth-adc-copy {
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
			transition: background 0.15s ease, transform 0.15s ease;
		}
		.dnth-adc-copy:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-adc-copy.is-copied { background: #15803d; }
		.dnth-adc-sec-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 12px;
			min-height: 38px;
			border-radius: 11px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-adc-sec-btn:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}
		.dnth-adc-sec-btn.is-copied {
			border-color: #15803d;
			color: #15803d;
			background: #ecfdf5;
		}
		.dnth-adc-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 8px 16px;
			display: flex;
			flex-direction: column;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
		}
		.dnth-adc-rrow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			font-size: 13.5px;
			padding: 10px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-adc-rrow:last-child { border-bottom: none; }
		.dnth-adc-rrow span { color: #475569; font-weight: 600; }
		.dnth-adc-rrow strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			text-align: right;
		}

		/* SEO & FAQ */
		.dnth-adc-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-adc-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-adc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-adc-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-adc-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-adc-seo-card p, .dnth-adc-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-adc-seo-card p { margin: 0 0 12px; }
		.dnth-adc-seo-card ol, .dnth-adc-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-adc-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-adfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-adfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-adfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-adfaq-item summary {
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
		@media (max-width: 600px) { .dnth-adfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-adfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-adfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-adfaq-q-icon {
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
		.dnth-adfaq-item[open] .dnth-adfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-adfaq-chevron {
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
		.dnth-adfaq-item[open] .dnth-adfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-adfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-adfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-adfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-adfaq-cta-box {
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
		.dnth-adfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-adfaq-cta-btn {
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
		.dnth-adfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Calculate exact age, date differences, working business days, day milestones, zodiac sign, and live event countdowns locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-adc-wrap">
		<div class="dnth-container">
			<div class="dnth-adc-card">
				<div class="dnth-adc-topbar">
					<div class="dnth-adc-pills">
						<span class="dnth-adc-pill"><?php esc_html_e( 'Age & Countdown Pro', 'devnahian' ); ?></span>
						<span class="dnth-adc-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-adc-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-adc-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-adc-note"><?php esc_html_e( 'Calendar Y/M/D • Business Days • Milestones • Live Clock', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-adc-grid">
					<div class="dnth-adc-panel">
						<h2><?php esc_html_e( 'Select Dates or Quick Preset', 'devnahian' ); ?></h2>

						<div class="dnth-adc-presets">
							<button type="button" class="dnth-adc-preset-btn is-active" id="dnth-d-preset-countdown"><?php esc_html_e( 'Next New Year', 'devnahian' ); ?></button>
							<button type="button" class="dnth-adc-preset-btn" id="dnth-d-preset-age"><?php esc_html_e( 'Age (2000 → Today)', 'devnahian' ); ?></button>
							<button type="button" class="dnth-adc-preset-btn" id="dnth-d-preset-90d"><?php esc_html_e( 'Next 90 Days', 'devnahian' ); ?></button>
						</div>

						<div class="dnth-adc-row-2">
							<div class="dnth-adc-field">
								<div class="dnth-adc-field-head">
									<label for="dnth-d-start"><?php esc_html_e( 'Start / Birth Date', 'devnahian' ); ?></label>
									<span class="dnth-adc-weekday-tag" id="dnth-d-start-day">—</span>
								</div>
								<input type="date" id="dnth-d-start" class="dnth-adc-input" />
							</div>
							<div class="dnth-adc-field">
								<div class="dnth-adc-field-head">
									<label for="dnth-d-end"><?php esc_html_e( 'Target / End Date', 'devnahian' ); ?></label>
									<span class="dnth-adc-weekday-tag" id="dnth-d-end-day">—</span>
								</div>
								<input type="date" id="dnth-d-end" class="dnth-adc-input" />
							</div>
						</div>

						<div class="dnth-adc-offset-row" aria-label="<?php esc_attr_e( 'Quickly add time to target date', 'devnahian' ); ?>">
							<span class="dnth-adc-offset-label"><?php esc_html_e( 'Add to Target:', 'devnahian' ); ?></span>
							<button type="button" class="dnth-adc-offset-chip" data-add-days="7">+7 Days</button>
							<button type="button" class="dnth-adc-offset-chip" data-add-days="30">+30 Days</button>
							<button type="button" class="dnth-adc-offset-chip" data-add-months="6">+6 Months</button>
							<button type="button" class="dnth-adc-offset-chip" data-add-years="1">+1 Year</button>
						</div>

						<div class="dnth-adc-actions-bar">
							<button type="button" class="dnth-adc-ghost-btn" id="dnth-d-swap-btn">⇄ <?php esc_html_e( 'Swap Dates', 'devnahian' ); ?></button>
							<button type="button" class="dnth-adc-ghost-btn" id="dnth-d-today-btn">⏱ <?php esc_html_e( 'Set End to Today', 'devnahian' ); ?></button>
						</div>
					</div>

					<div class="dnth-adc-panel">
						<div class="dnth-adc-out-head">
							<h2><?php esc_html_e( 'Calculated Breakdown', 'devnahian' ); ?></h2>
							<div class="dnth-adc-export-group">
								<button type="button" class="dnth-adc-copy" id="dnth-d-copy-btn">
									<span id="dnth-d-copy-label"><?php esc_html_e( 'Copy Summary', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-adc-sec-btn" id="dnth-d-share-btn" title="<?php esc_attr_e( 'Copy shareable URL with selected dates', 'devnahian' ); ?>">
									<span id="dnth-d-share-label"><?php esc_html_e( 'Share Link', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-adc-sec-btn" id="dnth-d-download-btn" title="<?php esc_attr_e( 'Download report as TXT file', 'devnahian' ); ?>">
									<?php esc_html_e( '.TXT', 'devnahian' ); ?>
								</button>
							</div>
						</div>

						<div class="dnth-adc-hero-stat">
							<div>
								<div class="dnth-adc-hero-stat-label"><?php esc_html_e( 'Exact Span', 'devnahian' ); ?></div>
								<div class="dnth-adc-hero-stat-val" id="dnth-d-ymd">—</div>
							</div>
							<div class="dnth-adc-hero-stat-sub" id="dnth-d-dir">—</div>
						</div>

						<div class="dnth-adc-live-ticker" id="dnth-d-ticker-box">
							<span class="dnth-adc-live-ticker-lbl">&#9201; <?php esc_html_e( 'Live Countdown to Target:', 'devnahian' ); ?></span>
							<span class="dnth-adc-live-ticker-val" id="dnth-d-live-clock">—</span>
						</div>

						<div class="dnth-adc-box">
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Total Days', 'devnahian' ); ?></span><strong id="dnth-d-days">—</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Business Days (Mon–Fri)', 'devnahian' ); ?></span><strong id="dnth-d-bizdays">—</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Weekend Days (Sat–Sun)', 'devnahian' ); ?></span><strong id="dnth-d-weekends">—</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Approximate Weeks', 'devnahian' ); ?></span><strong id="dnth-d-weeks">—</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Total Hours / Minutes', 'devnahian' ); ?></span><strong id="dnth-d-hours">—</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Next Annual Occurrence', 'devnahian' ); ?></span><strong id="dnth-d-next-anniv">—</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Next Day Milestone', 'devnahian' ); ?></span><strong id="dnth-d-milestone">—</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Start Date Zodiac Sign', 'devnahian' ); ?></span><strong id="dnth-d-zodiac">—</strong></div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-adc-seo">
				<div class="dnth-adc-seo-grid">
					<div class="dnth-adc-seo-card">
						<h2><?php esc_html_e( 'How to Calculate Age, Workdays or Event Countdowns', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose Dates or a Quick Preset:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter your Start / Birth Date and Target / End Date, or use one-click presets and offset chips (+7d, +30d, +1y).', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Inspect Calendar, Workdays & Milestones:', 'devnahian' ); ?></strong> <?php esc_html_e( 'View exact years, months, and days alongside business days, weekend days, next 1,000/10,000-day milestone, zodiac sign, and a live ticking countdown.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy, Share Link, or Export:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy a formatted text summary, share a pre-filled URL with teammates, or download a .TXT report.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-adc-seo-card">
						<h2><?php esc_html_e( 'Practical Date & Sprint Planning Notes', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Calendar Span vs. Day Count:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Years, months, and days follow true calendar month lengths (including leap years), while total days measure exact 24-hour intervals.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Business Days vs. Weekends:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Separate Monday–Friday working days from Saturday–Sunday weekends to estimate project delivery windows and SLA timelines.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Milestone & Anniversary Tracking:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Automatically see the exact date of your next 1,000-day or 10,000-day milestone alongside your next annual anniversary.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-adc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-adfaq-list" id="dnth-adc-faq">
						<details class="dnth-adfaq-item" open>
							<summary>
								<span class="dnth-adfaq-q-left">
									<span class="dnth-adfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I calculate age versus time until an upcoming event?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-adfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-adfaq-answer">
								<p><?php esc_html_e( 'Set Start / Birth Date to a birth date and Target / End Date to today or a target date for age; set Start Date to today and Target Date to an event date for a live countdown.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-adfaq-item">
							<summary>
								<span class="dnth-adfaq-q-left">
									<span class="dnth-adfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'How are business days and weekend days counted?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-adfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-adfaq-answer">
								<p><?php esc_html_e( 'The calculator evaluates each calendar day between the earlier and later dates, separating Monday–Friday working weekdays from Saturday–Sunday weekend days.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-adfaq-item">
							<summary>
								<span class="dnth-adfaq-q-left">
									<span class="dnth-adfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'What is the Next Day Milestone feature?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-adfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-adfaq-answer">
								<p><?php esc_html_e( 'It automatically finds the next major round day count (such as 100, 500, 1,000, 5,000, 10,000, or 15,000 days) from your start date and displays the exact date and days remaining.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-adfaq-item">
							<summary>
								<span class="dnth-adfaq-q-left">
									<span class="dnth-adfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my dates stored or sent to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-adfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-adfaq-answer">
								<p><?php esc_html_e( 'No. Calculations run locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-adfaq-item">
							<summary>
								<span class="dnth-adfaq-q-left">
									<span class="dnth-adfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom calculators or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-adfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-adfaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom calculators, web utilities, or WordPress development.', 'devnahian' ); ?></p>
								<div class="dnth-adfaq-cta-box">
									<span class="dnth-adfaq-cta-text"><?php esc_html_e( 'Need custom calculators or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-adfaq-cta-btn">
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

			var startEl = document.getElementById('dnth-d-start');
			var endEl = document.getElementById('dnth-d-end');
			var startDayEl = document.getElementById('dnth-d-start-day');
			var endDayEl = document.getElementById('dnth-d-end-day');

			var presetCdBtn = document.getElementById('dnth-d-preset-countdown');
			var presetAgeBtn = document.getElementById('dnth-d-preset-age');
			var preset90Btn = document.getElementById('dnth-d-preset-90d');
			var presetBtns = [presetCdBtn, presetAgeBtn, preset90Btn];
			var offsetBtns = document.querySelectorAll('.dnth-adc-offset-chip');
			var swapBtn = document.getElementById('dnth-d-swap-btn');
			var todayBtn = document.getElementById('dnth-d-today-btn');

			var ymdEl = document.getElementById('dnth-d-ymd');
			var daysEl = document.getElementById('dnth-d-days');
			var bizDaysEl = document.getElementById('dnth-d-bizdays');
			var weekendsEl = document.getElementById('dnth-d-weekends');
			var weeksEl = document.getElementById('dnth-d-weeks');
			var hoursEl = document.getElementById('dnth-d-hours');
			var nextAnnivEl = document.getElementById('dnth-d-next-anniv');
			var milestoneEl = document.getElementById('dnth-d-milestone');
			var zodiacEl = document.getElementById('dnth-d-zodiac');
			var dirEl = document.getElementById('dnth-d-dir');

			var tickerBox = document.getElementById('dnth-d-ticker-box');
			var liveClockEl = document.getElementById('dnth-d-live-clock');

			var copyBtn = document.getElementById('dnth-d-copy-btn');
			var copyLabel = document.getElementById('dnth-d-copy-label');
			var shareBtn = document.getElementById('dnth-d-share-btn');
			var shareLabel = document.getElementById('dnth-d-share-label');
			var downloadBtn = document.getElementById('dnth-d-download-btn');
			var faqDetails = document.querySelectorAll('#dnth-adc-faq details.dnth-adfaq-item');

			var weekdayNames = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
			var summaryStr = '';
			var tickerInterval = null;

			function setActivePreset(activeBtn) {
				presetBtns.forEach(function(btn) {
					if (!btn) return;
					if (btn === activeBtn) btn.classList.add('is-active');
					else btn.classList.remove('is-active');
				});
			}

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function getLocalTodayUtc() {
				var now = new Date();
				return new Date(Date.UTC(now.getFullYear(), now.getMonth(), now.getDate()));
			}

			function parseIsoDate(str) {
				var parts = String(str || '').split('-');
				if (parts.length !== 3) return null;
				var y = parseInt(parts[0], 10);
				var m = parseInt(parts[1], 10) - 1;
				var d = parseInt(parts[2], 10);
				if (isNaN(y) || isNaN(m) || isNaN(d)) return null;
				var dt = new Date(Date.UTC(y, m, d));
				if (dt.getUTCFullYear() !== y || dt.getUTCMonth() !== m || dt.getUTCDate() !== d) return null;
				return dt;
			}

			function formatIsoDate(dt) {
				var y = dt.getUTCFullYear();
				var m = String(dt.getUTCMonth() + 1).padStart(2, '0');
				var d = String(dt.getUTCDate()).padStart(2, '0');
				return y + '-' + m + '-' + d;
			}

			function clampDayInMonth(year, monthIndex, day) {
				var maxDay = new Date(Date.UTC(year, monthIndex + 1, 0)).getUTCDate();
				return Math.min(day, maxDay);
			}

			function diffYmd(a, b) {
				var ay = a.getUTCFullYear(), am = a.getUTCMonth(), ad = a.getUTCDate();
				var by = b.getUTCFullYear(), bm = b.getUTCMonth(), bd = b.getUTCDate();
				var years = by - ay;
				var months = bm - am;
				var days = bd - ad;

				if (days < 0) {
					months -= 1;
					var prevMonthDays = new Date(Date.UTC(by, bm, 0)).getUTCDate();
					days += prevMonthDays;
				}
				if (months < 0) {
					years -= 1;
					months += 12;
				}
				return { y: Math.max(0, years), m: Math.max(0, months), d: Math.max(0, days) };
			}

			function countBusinessAndWeekendDays(earlierUtc, laterUtc) {
				var totalDays = Math.round((laterUtc.getTime() - earlierUtc.getTime()) / 86400000);
				if (totalDays <= 0) return { business: 0, weekend: 0 };
				var fullWeeks = Math.floor(totalDays / 7);
				var remDays = totalDays % 7;
				var business = fullWeeks * 5;
				var weekend = fullWeeks * 2;
				var startDow = earlierUtc.getUTCDay();

				for (var i = 0; i < remDays; i++) {
					var dow = (startDow + i) % 7;
					if (dow === 0 || dow === 6) weekend += 1;
					else business += 1;
				}
				return { business: business, weekend: weekend };
			}

			function getNextAnnualOccurrence(startDt, refDt) {
				var m = startDt.getUTCMonth();
				var d = startDt.getUTCDate();
				var candidateYear = refDt.getUTCFullYear();
				var candidate = new Date(Date.UTC(candidateYear, m, clampDayInMonth(candidateYear, m, d)));

				if (candidate.getTime() < refDt.getTime()) {
					candidateYear += 1;
					candidate = new Date(Date.UTC(candidateYear, m, clampDayInMonth(candidateYear, m, d)));
				}

				var daysAway = Math.round((candidate.getTime() - refDt.getTime()) / 86400000);
				if (daysAway === 0) return formatIsoDate(candidate) + ' (Today)';
				return formatIsoDate(candidate) + ' (' + daysAway.toLocaleString() + 'd)';
			}

			function getNextDayMilestone(startDt, refDt) {
				var elapsed = Math.max(0, Math.round((refDt.getTime() - startDt.getTime()) / 86400000));
				var milestones = [100, 250, 500, 1000, 2000, 2500, 5000, 7500, 10000, 12500, 15000, 20000, 25000, 30000];
				var nextMs = null;
				for (var i = 0; i < milestones.length; i++) {
					if (milestones[i] > elapsed) {
						nextMs = milestones[i];
						break;
					}
				}
				if (!nextMs) {
					nextMs = (Math.floor(elapsed / 5000) + 1) * 5000;
				}
				var msDate = new Date(startDt.getTime() + (nextMs * 86400000));
				var rem = nextMs - elapsed;
				return nextMs.toLocaleString() + 'd on ' + formatIsoDate(msDate) + ' (in ' + rem.toLocaleString() + 'd)';
			}

			function getZodiacSign(dt) {
				var m = dt.getUTCMonth() + 1;
				var d = dt.getUTCDate();
				if ((m === 3 && d >= 21) || (m === 4 && d <= 19)) return 'Aries';
				if ((m === 4 && d >= 20) || (m === 5 && d <= 20)) return 'Taurus';
				if ((m === 5 && d >= 21) || (m === 6 && d <= 20)) return 'Gemini';
				if ((m === 6 && d >= 21) || (m === 7 && d <= 22)) return 'Cancer';
				if ((m === 7 && d >= 23) || (m === 8 && d <= 22)) return 'Leo';
				if ((m === 8 && d >= 23) || (m === 9 && d <= 22)) return 'Virgo';
				if ((m === 9 && d >= 23) || (m === 10 && d <= 22)) return 'Libra';
				if ((m === 10 && d >= 23) || (m === 11 && d <= 21)) return 'Scorpio';
				if ((m === 11 && d >= 22) || (m === 12 && d <= 21)) return 'Sagittarius';
				if ((m === 12 && d >= 22) || (m === 1 && d <= 19)) return 'Capricorn';
				if ((m === 1 && d >= 20) || (m === 2 && d <= 18)) return 'Aquarius';
				return 'Pisces';
			}

			function updateLiveTicker(targetUtc) {
				if (tickerInterval) {
					clearInterval(tickerInterval);
					tickerInterval = null;
				}
				if (!tickerBox || !liveClockEl || !targetUtc) return;

				var targetLocal = new Date(targetUtc.getUTCFullYear(), targetUtc.getUTCMonth(), targetUtc.getUTCDate(), 0, 0, 0);

				function tick() {
					var now = new Date();
					var diff = targetLocal.getTime() - now.getTime();
					if (diff <= 0) {
						liveClockEl.textContent = 'Target date reached / in past';
						return;
					}
					var secTotal = Math.floor(diff / 1000);
					var d = Math.floor(secTotal / 86400);
					var h = Math.floor((secTotal % 86400) / 3600);
					var m = Math.floor((secTotal % 3600) / 60);
					var s = secTotal % 60;
					liveClockEl.textContent = d.toLocaleString() + 'd : ' +
						String(h).padStart(2, '0') + 'h : ' +
						String(m).padStart(2, '0') + 'm : ' +
						String(s).padStart(2, '0') + 's';
				}

				tick();
				tickerInterval = setInterval(tick, 1000);
			}

			function calcDates(isUserInteraction) {
				var sDt = parseIsoDate(startEl ? startEl.value : '');
				var eDt = parseIsoDate(endEl ? endEl.value : '');
				if (!sDt || !eDt) return;

				if (isUserInteraction) {
					recordToolUsage();
				}

				if (startDayEl) startDayEl.textContent = weekdayNames[sDt.getUTCDay()];
				if (endDayEl) endDayEl.textContent = weekdayNames[eDt.getUTCDay()];

				var msPerDay = 86400000;
				var diffMs = eDt.getTime() - sDt.getTime();
				var totalDays = Math.round(Math.abs(diffMs) / msPerDay);
				var weeks = totalDays / 7;
				var totalHours = totalDays * 24;
				var totalMinutes = totalHours * 60;

				var earlier = diffMs <= 0 ? eDt : sDt;
				var later = diffMs <= 0 ? sDt : eDt;
				var ymd = diffYmd(earlier, later);
				var workSplit = countBusinessAndWeekendDays(earlier, later);

				var dirLabel = 'Same date';
				if (diffMs > 0) dirLabel = 'Target is after Start';
				else if (diffMs < 0) dirLabel = 'Target is before Start';

				var ymdTxt = ymd.y + 'y ' + ymd.m + 'm ' + ymd.d + 'd';
				var daysTxt = totalDays.toLocaleString() + (totalDays === 1 ? ' day' : ' days');
				var bizTxt = workSplit.business.toLocaleString() + (workSplit.business === 1 ? ' workday' : ' workdays');
				var wkndTxt = workSplit.weekend.toLocaleString() + (workSplit.weekend === 1 ? ' day' : ' days');
				var weeksTxt = weeks.toFixed(1) + ' weeks';
				var hoursTxt = totalHours.toLocaleString() + ' hrs / ' + totalMinutes.toLocaleString() + ' mins';
				var nextAnnivTxt = getNextAnnualOccurrence(sDt, eDt);
				var milestoneTxt = getNextDayMilestone(earlier, later);
				var zodiacTxt = getZodiacSign(sDt);

				if (ymdEl) ymdEl.textContent = ymdTxt;
				if (daysEl) daysEl.textContent = daysTxt;
				if (bizDaysEl) bizDaysEl.textContent = bizTxt;
				if (weekendsEl) weekendsEl.textContent = wkndTxt;
				if (weeksEl) weeksEl.textContent = weeksTxt;
				if (hoursEl) hoursEl.textContent = hoursTxt;
				if (nextAnnivEl) nextAnnivEl.textContent = nextAnnivTxt;
				if (milestoneEl) milestoneEl.textContent = milestoneTxt;
				if (zodiacEl) zodiacEl.textContent = zodiacTxt;
				if (dirEl) dirEl.textContent = dirLabel;

				updateLiveTicker(eDt);

				summaryStr = [
					'Start / Birth Date: ' + formatIsoDate(sDt) + ' (' + weekdayNames[sDt.getUTCDay()] + ' • ' + zodiacTxt + ')',
					'Target / End Date: ' + formatIsoDate(eDt) + ' (' + weekdayNames[eDt.getUTCDay()] + ')',
					'Exact Span: ' + ymdTxt,
					'Total Days: ' + daysTxt + ' (~' + weeksTxt + ')',
					'Business Days (Mon-Fri): ' + bizTxt,
					'Weekend Days (Sat-Sun): ' + wkndTxt,
					'Total Hours / Minutes: ' + hoursTxt,
					'Next Annual Occurrence: ' + nextAnnivTxt,
					'Next Day Milestone: ' + milestoneTxt,
					'Direction: ' + dirLabel
				].join('\n');
			}

			function initFromUrlOrDefault() {
				var params = new URLSearchParams(window.location.search);
				var qStart = parseIsoDate(params.get('start'));
				var qEnd = parseIsoDate(params.get('end'));

				if (qStart && qEnd) {
					if (startEl) startEl.value = formatIsoDate(qStart);
					if (endEl) endEl.value = formatIsoDate(qEnd);
					setActivePreset(null);
					calcDates(false);
					return;
				}

				var today = getLocalTodayUtc();
				var nextYear = new Date(Date.UTC(today.getUTCFullYear() + 1, 0, 1));
				if (startEl) startEl.value = formatIsoDate(today);
				if (endEl) endEl.value = formatIsoDate(nextYear);
				setActivePreset(presetCdBtn);
				calcDates(false);
			}

			if (presetCdBtn) {
				presetCdBtn.addEventListener('click', function() {
					var today = getLocalTodayUtc();
					var nextYear = new Date(Date.UTC(today.getUTCFullYear() + 1, 0, 1));
					if (startEl) startEl.value = formatIsoDate(today);
					if (endEl) endEl.value = formatIsoDate(nextYear);
					setActivePreset(presetCdBtn);
					calcDates(true);
				});
			}

			if (presetAgeBtn) {
				presetAgeBtn.addEventListener('click', function() {
					var today = getLocalTodayUtc();
					if (startEl) startEl.value = '2000-01-01';
					if (endEl) endEl.value = formatIsoDate(today);
					setActivePreset(presetAgeBtn);
					calcDates(true);
				});
			}

			if (preset90Btn) {
				preset90Btn.addEventListener('click', function() {
					var today = getLocalTodayUtc();
					var future = new Date(today.getTime() + (90 * 86400000));
					if (startEl) startEl.value = formatIsoDate(today);
					if (endEl) endEl.value = formatIsoDate(future);
					setActivePreset(preset90Btn);
					calcDates(true);
				});
			}

			offsetBtns.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var base = parseIsoDate(endEl ? endEl.value : '') || getLocalTodayUtc();
					var addDays = parseInt(chip.getAttribute('data-add-days') || '0', 10);
					var addMonths = parseInt(chip.getAttribute('data-add-months') || '0', 10);
					var addYears = parseInt(chip.getAttribute('data-add-years') || '0', 10);

					var nextDt = new Date(base.getTime());
					if (addDays) nextDt = new Date(nextDt.getTime() + (addDays * 86400000));
					if (addMonths) {
						var ny = nextDt.getUTCFullYear();
						var nm = nextDt.getUTCMonth() + addMonths;
						var nd = clampDayInMonth(ny + Math.floor(nm / 12), ((nm % 12) + 12) % 12, nextDt.getUTCDate());
						nextDt = new Date(Date.UTC(ny, nm, nd));
					}
					if (addYears) {
						var targetY = nextDt.getUTCFullYear() + addYears;
						var targetM = nextDt.getUTCMonth();
						var targetD = clampDayInMonth(targetY, targetM, nextDt.getUTCDate());
						nextDt = new Date(Date.UTC(targetY, targetM, targetD));
					}

					if (endEl) endEl.value = formatIsoDate(nextDt);
					setActivePreset(null);
					calcDates(true);
				});
			});

			if (swapBtn) {
				swapBtn.addEventListener('click', function() {
					if (!startEl || !endEl) return;
					var temp = startEl.value;
					startEl.value = endEl.value;
					endEl.value = temp;
					setActivePreset(null);
					calcDates(true);
				});
			}

			if (todayBtn) {
				todayBtn.addEventListener('click', function() {
					if (!endEl) return;
					endEl.value = formatIsoDate(getLocalTodayUtc());
					setActivePreset(null);
					calcDates(true);
				});
			}

			[startEl, endEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener('change', function() {
					setActivePreset(null);
					calcDates(true);
				});
			});

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!summaryStr) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Summary';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(summaryStr).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			if (shareBtn) {
				shareBtn.addEventListener('click', function() {
					recordToolUsage();
					var url = new URL(window.location.href.split('?')[0]);
					if (startEl && startEl.value) url.searchParams.set('start', startEl.value);
					if (endEl && endEl.value) url.searchParams.set('end', endEl.value);
					var shareUrl = url.toString();

					var done = function() {
						shareBtn.classList.add('is-copied');
						if (shareLabel) shareLabel.textContent = 'Link Copied!';
						setTimeout(function() {
							shareBtn.classList.remove('is-copied');
							if (shareLabel) shareLabel.textContent = 'Share Link';
						}, 1600);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(shareUrl).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			if (downloadBtn) {
				downloadBtn.addEventListener('click', function() {
					if (!summaryStr) return;
					recordToolUsage();
					var blob = new Blob([summaryStr + '\n'], { type: 'text/plain;charset=utf-8' });
					var a = document.createElement('a');
					a.href = URL.createObjectURL(blob);
					a.download = 'date-countdown-summary.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(a.href);
				});
			}

			initFromUrlOrDefault();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();