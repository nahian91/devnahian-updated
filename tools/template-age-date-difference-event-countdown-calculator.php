<?php
/**
 * Template Name: Tool - Age, Date Difference & Event Countdown Calculator
 * Description: Client-side age, date-to-date difference, and event countdown calculator showing years, months, days, total days, and weeks with one-click copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_adc_slug   = 'age_date_diff_countdown_calc';
$dnth_adc_option = 'dnth_tool_usage_' . $dnth_adc_slug;
$dnth_adc_base   = 3560;

if ( false === get_option( $dnth_adc_option ) ) {
	add_option( $dnth_adc_option, $dnth_adc_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_adc_usage'] ) && '1' === $_POST['dnth_bump_adc_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_adc_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_adc_option, $dnth_adc_base );
		if ( $current < $dnth_adc_base ) {
			$current = $dnth_adc_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_adc_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Age, Date Difference & Event Countdown Calculator', 'devnahian' );
$page_permalink  = get_permalink( $current_page_id );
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
$server_adc_count = max( $dnth_adc_base, (int) get_option( $dnth_adc_option, $dnth_adc_base ) );
$adc_usage_nonce  = wp_create_nonce( 'dnth_adc_usage_nonce' );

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
				'Displays total elapsed or remaining days and approximate weeks',
				'Supports upcoming event countdowns from today to a target date',
				'One-click summary copy with zero server upload',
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
						'text'  => 'For age, set Start Date to a birth date and Target Date to today or another date; for a countdown, set Start Date to today and Target Date to your event date.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What if Target Date is earlier than Start Date?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'The calculator automatically measures the span between the two dates in chronological order and notes whether the target date is in the past or future relative to the start date.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How are months and days calculated between calendar dates?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It steps through full calendar years and months first, then counts remaining days, alongside total calendar days and weeks.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my dates stored or sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All date calculations run locally inside your browser; only an anonymous usage counter increments when you copy.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom calculators or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom calculators, web utilities, or WordPress development, reach out via the contact page.',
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
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-adc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-adc-card {
				padding: 18px;
			}
		}
		.dnth-adc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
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
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
		}
		.dnth-adc-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-adc-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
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
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-adc-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-adc-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-adc-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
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
			padding: 6px 13px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-adc-preset-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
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
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 12px 14px;
		}
		.dnth-adc-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-adc-input {
			width: 100%;
			height: 36px;
			padding: 0 10px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 700;
		}
		.dnth-adc-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-adc-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-adc-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-adc-copy:hover {
			background: #0284c7;
		}
		.dnth-adc-copy.is-copied {
			background: #15803d;
		}
		.dnth-adc-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
			display: flex;
			flex-direction: column;
			gap: 8px;
		}
		.dnth-adc-rrow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			font-size: 13px;
			padding: 5px 0;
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
		}

		/* SEO & FAQ */
		.dnth-adc-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-adc-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-adc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-adc-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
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

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-adfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-adfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-adfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-adfaq-item summary {
			list-style: none;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			padding: 15px 18px;
			font-size: 14.5px;
			font-weight: 800;
			color: #0f172a;
			cursor: pointer;
			user-select: none;
		}
		.dnth-adfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-adfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-adfaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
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
			width: 28px;
			height: 28px;
			border-radius: 8px;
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
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-adfaq-answer {
				padding: 0 16px 16px 18px;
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
			border-radius: 12px;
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
			gap: 7px;
			padding: 9px 16px;
			border-radius: 10px;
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
			<p><?php esc_html_e( 'Calculate age, date differences, and event countdowns in years, months, days, and weeks locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-adc-wrap">
		<div class="dnth-container">
			<div class="dnth-adc-card">
				<div class="dnth-adc-topbar">
					<div class="dnth-adc-pills">
						<span class="dnth-adc-pill"><?php esc_html_e( 'Age & Countdown Calc', 'devnahian' ); ?></span>
						<span class="dnth-adc-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-adc-pill is-green" title="<?php esc_attr_e( 'Total date summaries copied', 'devnahian' ); ?>">
							<span class="dnth-adc-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-adc-usage-num"><?php echo esc_html( number_format_i18n( $server_adc_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-adc-note"><?php esc_html_e( 'Years, months, days & total days', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-adc-grid">
					<div class="dnth-adc-panel">
						<h2><?php esc_html_e( 'Select Dates or Quick Preset', 'devnahian' ); ?></h2>

						<div class="dnth-adc-presets">
							<button type="button" class="dnth-adc-preset-btn" id="dnth-d-preset-countdown">Countdown to New Year</button>
							<button type="button" class="dnth-adc-preset-btn" id="dnth-d-preset-age">Sample Age (2000 → Today)</button>
						</div>

						<div class="dnth-adc-row-2">
							<div class="dnth-adc-field">
								<label for="dnth-d-start"><?php esc_html_e( 'Start / Birth Date', 'devnahian' ); ?></label>
								<input type="date" id="dnth-d-start" class="dnth-adc-input" value="2026-12-06" />
							</div>
							<div class="dnth-adc-field">
								<label for="dnth-d-end"><?php esc_html_e( 'Target / End Date', 'devnahian' ); ?></label>
								<input type="date" id="dnth-d-end" class="dnth-adc-input" value="2027-01-01" />
							</div>
						</div>
					</div>

					<div class="dnth-adc-panel">
						<div class="dnth-adc-out-head">
							<h2><?php esc_html_e( 'Calculated Span', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-adc-copy" id="dnth-d-copy-btn">
								<span id="dnth-d-copy-label"><?php esc_html_e( 'Copy Summary', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-adc-box">
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Years, Months, Days', 'devnahian' ); ?></span><strong id="dnth-d-ymd">0y 0m 26d</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Total Days', 'devnahian' ); ?></span><strong id="dnth-d-days">26 days</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Approximate Weeks', 'devnahian' ); ?></span><strong id="dnth-d-weeks">3.7 weeks</strong></div>
							<div class="dnth-adc-rrow"><span><?php esc_html_e( 'Direction', 'devnahian' ); ?></span><strong id="dnth-d-dir">Target is after Start Date</strong></div>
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
							<li><strong><?php esc_html_e( 'Pick a Preset or Enter Dates:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose Start / Birth Date and Target / End Date using the date pickers.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Read Years, Months & Days:', 'devnahian' ); ?></strong> <?php esc_html_e( 'View the calendar breakdown alongside total days and approximate weeks.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy Summary:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Copy Summary to paste the calculated span into notes or messages.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-adc-seo-card">
						<h2><?php esc_html_e( 'Helpful Date Planning Notes', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Check Inclusive vs. Exclusive Days:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Date differences measure the elapsed interval between two calendar dates.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Use Total Days for Milestones:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Total days or weeks are handy for sprints, launches, and event countdowns.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Verify Time Zones for Deadlines:', 'devnahian' ); ?></strong> <?php esc_html_e( 'When scheduling launches or events across regions, confirm the exact local time zone too.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'Set Start Date to a birth date for age, or set Start Date to today and Target Date to your event for a countdown.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'It calculates the span between the two dates in order and notes whether the target date is before or after the start date.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'It counts full years and months first and then remaining days, alongside total days and approximate weeks.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'Yes. If you need custom calculators, web utilities, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-adfaq-cta-box">
									<span class="dnth-adfaq-cta-text"><?php esc_html_e( 'Need custom calculators or WordPress development?', 'devnahian' ); ?></span>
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
			var startEl = document.getElementById('dnth-d-start');
			var endEl = document.getElementById('dnth-d-end');
			var presetCdBtn = document.getElementById('dnth-d-preset-countdown');
			var presetAgeBtn = document.getElementById('dnth-d-preset-age');

			var ymdEl = document.getElementById('dnth-d-ymd');
			var daysEl = document.getElementById('dnth-d-days');
			var weeksEl = document.getElementById('dnth-d-weeks');
			var dirEl = document.getElementById('dnth-d-dir');

			var copyBtn = document.getElementById('dnth-d-copy-btn');
			var copyLabel = document.getElementById('dnth-d-copy-label');
			var usageNumEl = document.getElementById('dnth-adc-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-adc-faq details.dnth-adfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $adc_usage_nonce ); ?>;
			var summaryStr = '';

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_adc_usage', '1');
				fd.append('nonce', trackNonce);
				fd.append('added', '1');
				fetch(trackUrl, {
					method: 'POST',
					credentials: 'same-origin',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					body: fd.toString()
				}).then(function(r) { return r.json(); }).then(function(d) {
					if (d && d.success && d.data && typeof d.data.total === 'number' && usageNumEl) {
						usageNumEl.textContent = d.data.total.toLocaleString() + '+';
					}
				}).catch(function() {});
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

			function parseIsoDate(str) {
				var parts = String(str || '').split('-');
				if (parts.length !== 3) return null;
				var y = parseInt(parts[0], 10);
				var m = parseInt(parts[1], 10) - 1;
				var d = parseInt(parts[2], 10);
				if (isNaN(y) || isNaN(m) || isNaN(d)) return null;
				return new Date(Date.UTC(y, m, d));
			}

			function formatIsoDate(dt) {
				var y = dt.getUTCFullYear();
				var m = String(dt.getUTCMonth() + 1).padStart(2, '0');
				var d = String(dt.getUTCDate()).padStart(2, '0');
				return y + '-' + m + '-' + d;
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

			function calcDates() {
				var sDt = parseIsoDate(startEl ? startEl.value : '');
				var eDt = parseIsoDate(endEl ? endEl.value : '');
				if (!sDt || !eDt) return;

				var msPerDay = 86400000;
				var diffMs = eDt.getTime() - sDt.getTime();
				var totalDays = Math.round(Math.abs(diffMs) / msPerDay);
				var weeks = totalDays / 7;

				var earlier = diffMs <= 0 ? eDt : sDt;
				var later = diffMs <= 0 ? sDt : eDt;
				var ymd = diffYmd(earlier, later);

				var dirLabel = 'Same date';
				if (diffMs > 0) dirLabel = 'Target is after Start Date';
				else if (diffMs < 0) dirLabel = 'Target is before Start Date';

				var ymdTxt = ymd.y + 'y ' + ymd.m + 'm ' + ymd.d + 'd';
				var daysTxt = totalDays.toLocaleString() + (totalDays === 1 ? ' day' : ' days');
				var weeksTxt = weeks.toFixed(1) + ' weeks';

				if (ymdEl) ymdEl.textContent = ymdTxt;
				if (daysEl) daysEl.textContent = daysTxt;
				if (weeksEl) weeksEl.textContent = weeksTxt;
				if (dirEl) dirEl.textContent = dirLabel;

				summaryStr = [
					'Start Date: ' + formatIsoDate(sDt),
					'Target Date: ' + formatIsoDate(eDt),
					'Span: ' + ymdTxt + ' (' + daysTxt + ', ~' + weeksTxt + ')',
					'Direction: ' + dirLabel
				].join('\n');
			}

			if (presetCdBtn) {
				presetCdBtn.addEventListener('click', function() {
					var now = new Date();
					var today = new Date(Date.UTC(now.getFullYear(), now.getMonth(), now.getDate()));
					var nextYear = new Date(Date.UTC(today.getUTCFullYear() + 1, 0, 1));
					if (startEl) startEl.value = formatIsoDate(today);
					if (endEl) endEl.value = formatIsoDate(nextYear);
					calcDates();
				});
			}

			if (presetAgeBtn) {
				presetAgeBtn.addEventListener('click', function() {
					var now = new Date();
					var today = new Date(Date.UTC(now.getFullYear(), now.getMonth(), now.getDate()));
					if (startEl) startEl.value = '2000-01-01';
					if (endEl) endEl.value = formatIsoDate(today);
					calcDates();
				});
			}

			[startEl, endEl].forEach(function(el) {
				if (el) el.addEventListener('change', calcDates);
			});

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!summaryStr) return;
					bumpUsage();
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

			calcDates();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();