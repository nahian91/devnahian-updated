<?php
/**
 * Template Name: Tool - Age, Date Difference & Event Countdown Calculator
 * Description: Client-side age, date-to-date difference, and event countdown calculator showing years, months, days, total days, hours, weeks, and next annual occurrence with one-click copy, mobile-first UI, accordion FAQ, and SEO schema.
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

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'UtilitiesApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Calculates exact age or span between two dates in years, months, and days',
				'Shows total days, total hours, approximate weeks, and next annual anniversary countdown',
				'Includes one-click date swap, today preset, and instant summary copy',
				'Runs 100% locally in browser with zero server upload',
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
						'text'  => 'Set Start / Birth Date to a birth date and Target / End Date to today or a future date to calculate age; set Start Date to today and Target Date to an event date for a countdown.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What happens if Target Date is earlier than Start Date?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'The calculator computes the exact span between both dates and clearly indicates whether the target date is before or after the start date, plus lets you swap dates in one click.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How are years, months, and days calculated?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It resolves full calendar years and months first, then counts remaining calendar days while also providing total days, hours, weeks, and next annual occurrence.',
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
					'name'           => 'Can I request custom calculators or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom calculators, interactive web tools, or tailored WordPress solutions.',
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
			.dnth-adc-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-adc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-adc-card {
				padding: 16px;
				border-radius: 20px;
			}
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
		.dnth-adc-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-adc-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-adc-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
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
			.dnth-adc-panel {
				padding: 15px;
				border-radius: 16px;
				gap: 14px;
			}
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
			.dnth-adc-row-2 {
				grid-template-columns: 1fr;
			}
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
		.dnth-adc-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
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
		.dnth-adc-actions-bar {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}
		@media (max-width: 420px) {
			.dnth-adc-actions-bar {
				grid-template-columns: 1fr;
			}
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
			.dnth-adc-hero-stat-val {
				font-size: 1.15rem;
			}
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
		.dnth-adc-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-adc-copy {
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
			transition: background 0.15s ease, transform 0.15s ease;
		}
		.dnth-adc-copy:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-adc-copy.is-copied {
			background: #15803d;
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
			padding: 11px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-adc-rrow:last-child {
			border-bottom: none;
		}
		.dnth-adc-rrow span {
			color: #475569;
			font-weight: 600;
		}
		.dnth-adc-rrow strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			text-align: right;
		}

		/* SEO & FAQ */
		.dnth-adc-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-adc-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-adc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-adc-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-adc-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-adc-seo-card p,
		.dnth-adc-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-adc-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-adc-seo-card ol,
		.dnth-adc-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-adc-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-adfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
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
		@media (max-width: 600px) {
			.dnth-adfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-adfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-adfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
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
		.dnth-adfaq-item[open] .dnth-adfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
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
		.dnth-adfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-adfaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-adfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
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
		.dnth-adfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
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
		.dnth-adfaq-cta-btn:hover {
			background: #0369a1;
			color: #ffffff;
			transform: translateY(-1px);
		}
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
			<p><?php esc_html_e( 'Calculate exact age, date differences, hours, weeks, and event countdowns locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-adc-wrap">
		<div class="dnth-container">
			<div class="dnth-adc-card">
				<div class="dnth-adc-topbar">
					<div class="dnth-adc-pills">
						<span class="dnth-adc-pill"><?php esc_html_e( 'Age & Countdown Pro', 'devnahian' ); ?></span>
						<span class="dnth-adc-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-adc-note"><?php esc_html_e( 'Calendar Y/M/D • Total Days • Hours • Milestone', 'devnahian' ); ?></span>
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
								<label for="dnth-d-start"><?php esc_html_e( 'Start / Birth Date', 'devnahian' ); ?></label>
								<input type="date" id="dnth-d-start" class="dnth-adc-input" />
							</div>
							<div class="dnth-adc-field">
								<label for="dnth-d-end"><?php esc_html_e( 'Target / End Date', 'devnahian' ); ?></label>
								<input type="date" id="dnth-d-end" class="dnth-adc-input" />
							</div>
						</div>

						<div class="dnth-adc-actions-bar">
							<button type="button" class="dnth-adc-ghost-btn" id="dnth-d-swap-btn">⇄ <?php esc_html_e( 'Swap Dates', 'devnahian' ); ?></button>
							<button type="button" class="dnth-adc-ghost-btn" id="dnth-d-today-btn">⏱ <?php esc_html_e( 'Set End to Today', 'devnahian' ); ?></button>
						</div>
					</div>

					<div class="dnth-adc-panel">
						<div class="dnth-adc-out-head">
							<h2><?php esc_html_e( 'Calculated Breakdown', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-adc-copy" id="dnth-d-copy-btn">
								<span id="dnth-d-copy-label"><?php esc_html_e( 'Copy Summary', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-adc-hero-stat">
							<div>
								<div class="dnth-adc-hero-stat-label"><?php esc_html_e( 'Exact Span', 'devnahian' ); ?></div>
								<div class="dnth-adc-hero-stat-val" id="dnth-d-ymd">—</div>
							</div>
							<div class="dnth-adc-hero-stat-sub" id="dnth-d-dir">—</div>
						</div>

						<div class="dnth-adc-box">
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Total Days', 'devnahian' ); ?></span><strong id="dnth-d-days">—</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Approximate Weeks', 'devnahian' ); ?></span><strong id="dnth-d-weeks">—</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Total Hours', 'devnahian' ); ?></span><strong id="dnth-d-hours">—</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Next Annual Occurrence', 'devnahian' ); ?></span><strong id="dnth-d-next-anniv">—</strong></div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-adc-seo">
				<div class="dnth-adc-seo-grid">
					<div class="dnth-adc-seo-card">
						<h2><?php esc_html_e( 'How to Calculate Age or Event Countdowns', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose Dates or a Preset:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter your Start / Birth Date and Target / End Date, or pick a quick preset.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Inspect Full Breakdown:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check exact years, months, and days alongside total days, weeks, hours, and the next annual date.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Swap or Copy Instantly:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Swap start and target dates with one click or copy a clean text summary.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-adc-seo-card">
						<h2><?php esc_html_e( 'Practical Date Planning Notes', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Calendar Span vs. Day Count:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Years, months, and days follow calendar boundaries, while total days measure exact 24-hour day intervals.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Milestones & Countdowns:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use total days and weeks to track project sprints, product launches, and upcoming events.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Time Zone Awareness:', 'devnahian' ); ?></strong> <?php esc_html_e( 'For exact hour-level deadlines across time zones, confirm the local time zone of the event.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'Set Start / Birth Date to a birth date and Target / End Date to today or a target date for age; set Start Date to today and Target Date to an event date for a countdown.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-adfaq-item">
							<summary>
								<span class="dnth-adfaq-q-left">
									<span class="dnth-adfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'What if Target Date is earlier than Start Date?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-adfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-adfaq-answer">
								<p><?php esc_html_e( 'The tool calculates the span between both dates and shows whether the target date is before or after the start date, plus lets you swap dates anytime.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-adfaq-item">
							<summary>
								<span class="dnth-adfaq-q-left">
									<span class="dnth-adfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'How are months and days calculated between calendar dates?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-adfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-adfaq-answer">
								<p><?php esc_html_e( 'It steps through full calendar years and months first and counts remaining days, alongside total days, hours, weeks, and the next annual occurrence.', 'devnahian' ); ?></p>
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
			var startEl = document.getElementById('dnth-d-start');
			var endEl = document.getElementById('dnth-d-end');
			var presetCdBtn = document.getElementById('dnth-d-preset-countdown');
			var presetAgeBtn = document.getElementById('dnth-d-preset-age');
			var preset90Btn = document.getElementById('dnth-d-preset-90d');
			var presetBtns = [presetCdBtn, presetAgeBtn, preset90Btn];
			var swapBtn = document.getElementById('dnth-d-swap-btn');
			var todayBtn = document.getElementById('dnth-d-today-btn');

			var ymdEl = document.getElementById('dnth-d-ymd');
			var daysEl = document.getElementById('dnth-d-days');
			var weeksEl = document.getElementById('dnth-d-weeks');
			var hoursEl = document.getElementById('dnth-d-hours');
			var nextAnnivEl = document.getElementById('dnth-d-next-anniv');
			var dirEl = document.getElementById('dnth-d-dir');

			var copyBtn = document.getElementById('dnth-d-copy-btn');
			var copyLabel = document.getElementById('dnth-d-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-adc-faq details.dnth-adfaq-item');

			var summaryStr = '';

			function setActivePreset(activeBtn) {
				presetBtns.forEach(function(btn) {
					if (!btn) return;
					if (btn === activeBtn) {
						btn.classList.add('is-active');
					} else {
						btn.classList.remove('is-active');
					}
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
				if (dt.getUTCFullYear() !== y || dt.getUTCMonth() !== m || dt.getUTCDate() !== d) {
					return null;
				}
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
				return {
					y: Math.max(0, years),
					m: Math.max(0, months),
					d: Math.max(0, days)
				};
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
				if (daysAway === 0) {
					return formatIsoDate(candidate) + ' (Today)';
				}
				return formatIsoDate(candidate) + ' (' + daysAway.toLocaleString() + 'd)';
			}

			function calcDates() {
				var sDt = parseIsoDate(startEl ? startEl.value : '');
				var eDt = parseIsoDate(endEl ? endEl.value : '');
				if (!sDt || !eDt) return;

				var msPerDay = 86400000;
				var diffMs = eDt.getTime() - sDt.getTime();
				var totalDays = Math.round(Math.abs(diffMs) / msPerDay);
				var weeks = totalDays / 7;
				var totalHours = totalDays * 24;

				var earlier = diffMs <= 0 ? eDt : sDt;
				var later = diffMs <= 0 ? sDt : eDt;
				var ymd = diffYmd(earlier, later);

				var dirLabel = 'Same date';
				if (diffMs > 0) dirLabel = 'Target is after Start';
				else if (diffMs < 0) dirLabel = 'Target is before Start';

				var ymdTxt = ymd.y + 'y ' + ymd.m + 'm ' + ymd.d + 'd';
				var daysTxt = totalDays.toLocaleString() + (totalDays === 1 ? ' day' : ' days');
				var weeksTxt = weeks.toFixed(1) + ' weeks';
				var hoursTxt = totalHours.toLocaleString() + (totalHours === 1 ? ' hour' : ' hours');
				var nextAnnivTxt = getNextAnnualOccurrence(sDt, eDt);

				if (ymdEl) ymdEl.textContent = ymdTxt;
				if (daysEl) daysEl.textContent = daysTxt;
				if (weeksEl) weeksEl.textContent = weeksTxt;
				if (hoursEl) hoursEl.textContent = hoursTxt;
				if (nextAnnivEl) nextAnnivEl.textContent = nextAnnivTxt;
				if (dirEl) dirEl.textContent = dirLabel;

				summaryStr = [
					'Start / Birth Date: ' + formatIsoDate(sDt),
					'Target / End Date: ' + formatIsoDate(eDt),
					'Exact Span: ' + ymdTxt,
					'Total Days: ' + daysTxt + ' (~' + weeksTxt + ', ' + hoursTxt + ')',
					'Next Annual Occurrence: ' + nextAnnivTxt,
					'Direction: ' + dirLabel
				].join('\n');
			}

			function setDefaultCountdown() {
				var today = getLocalTodayUtc();
				var nextYear = new Date(Date.UTC(today.getUTCFullYear() + 1, 0, 1));
				if (startEl) startEl.value = formatIsoDate(today);
				if (endEl) endEl.value = formatIsoDate(nextYear);
				setActivePreset(presetCdBtn);
				calcDates();
			}

			if (presetCdBtn) {
				presetCdBtn.addEventListener('click', function() {
					var today = getLocalTodayUtc();
					var nextYear = new Date(Date.UTC(today.getUTCFullYear() + 1, 0, 1));
					if (startEl) startEl.value = formatIsoDate(today);
					if (endEl) endEl.value = formatIsoDate(nextYear);
					setActivePreset(presetCdBtn);
					calcDates();
				});
			}

			if (presetAgeBtn) {
				presetAgeBtn.addEventListener('click', function() {
					var today = getLocalTodayUtc();
					if (startEl) startEl.value = '2000-01-01';
					if (endEl) endEl.value = formatIsoDate(today);
					setActivePreset(presetAgeBtn);
					calcDates();
				});
			}

			if (preset90Btn) {
				preset90Btn.addEventListener('click', function() {
					var today = getLocalTodayUtc();
					var future = new Date(today.getTime() + (90 * 86400000));
					if (startEl) startEl.value = formatIsoDate(today);
					if (endEl) endEl.value = formatIsoDate(future);
					setActivePreset(preset90Btn);
					calcDates();
				});
			}

			if (swapBtn) {
				swapBtn.addEventListener('click', function() {
					if (!startEl || !endEl) return;
					var temp = startEl.value;
					startEl.value = endEl.value;
					endEl.value = temp;
					setActivePreset(null);
					calcDates();
				});
			}

			if (todayBtn) {
				todayBtn.addEventListener('click', function() {
					if (!endEl) return;
					endEl.value = formatIsoDate(getLocalTodayUtc());
					setActivePreset(null);
					calcDates();
				});
			}

			[startEl, endEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener('change', function() {
					setActivePreset(null);
					calcDates();
				});
			});

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!summaryStr) return;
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

			setDefaultCountdown();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();