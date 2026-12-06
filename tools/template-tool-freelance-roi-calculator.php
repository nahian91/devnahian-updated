<?php
/**
 * Template Name: Tool - Freelance Rate & Website ROI Calculator
 * Description: Client-side Freelance Hourly Rate, Fixed Project Quote calculator and Website Conversion/Speed ROI estimator with multi-currency support, visual breakdown bars, live usage counter, 5-item single-open FAQ, contact CTA, copy/download summary, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Self-contained Usage Counter Storage & Lightweight AJAX Handler
 */
$dnth_tool_slug  = 'freelance_roi_calculator';
$dnth_option_key = 'dnth_tool_usage_' . $dnth_tool_slug;
$dnth_base_count = 2140;

if ( false === get_option( $dnth_option_key ) ) {
	add_option( $dnth_option_key, $dnth_base_count, '', 'no' );
}

if ( isset( $_POST['dnth_track_tool_usage'] ) && $_POST['dnth_track_tool_usage'] === $dnth_tool_slug ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_usage_' . $dnth_tool_slug ) ) {
		$current = (int) get_option( $dnth_option_key, $dnth_base_count );
		$updated = $current + 1;
		update_option( $dnth_option_key, $updated, 'no' );
		wp_send_json_success( array( 'count' => $updated ) );
	}
	wp_send_json_error();
}

$usage_count = (int) get_option( $dnth_option_key, $dnth_base_count );
$usage_nonce = wp_create_nonce( 'dnth_usage_' . $dnth_tool_slug );

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Freelance Rate & Website ROI Calculator', 'devnahian' );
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

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Freelance hourly rate and fixed-price project quote calculator',
				'Website conversion and speed improvement ROI estimator',
				'Multi-currency support (USD, EUR, GBP, BDT, INR)',
				'Visual revenue breakdown and one-click summary export',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'Why do freelancers need to track billable hours instead of all working hours?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Non-billable tasks such as client communication, proposals, invoicing, learning, and administration reduce how many hours can be directly billed. Pricing across realistic billable hours prevents undercharging.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How is Website ROI estimated in this calculator?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It compares current conversions against projected conversions after an uplift in conversion rate, multiplies additional conversions by average order or lead value, and compares the gain against your estimated project cost.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are the numbers I enter saved or sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All calculations happen locally in your browser with zero server storage.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is this calculator financial or tax advice?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. It is a planning and estimation utility; consult a qualified accountant or financial advisor for formal tax or investment decisions.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help planning a WordPress build or speed optimization project?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you want a tailored WordPress website, performance tuning, or custom web tool scope, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-roi-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-roi-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 22px;
			padding: 28px;
			box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-roi-card {
				padding: 18px;
			}
		}
		.dnth-roi-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-roi-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-roi-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #ecfdf5;
			border: 1px solid #a7f3d0;
			color: #047857;
		}
		.dnth-roi-pill.is-blue {
			background: #f0f9ff;
			border-color: #bae6fd;
			color: #0369a1;
		}
		.dnth-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 50%;
			background: #10b981;
			display: inline-block;
		}
		.dnth-roi-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode Switcher */
		.dnth-roi-modebar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px 18px;
			margin-bottom: 22px;
		}
		.dnth-roi-modes {
			display: inline-flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-roi-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 16px;
			border-radius: 999px;
			font-size: 13px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-roi-mode-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-roi-mode-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-roi-actions {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-roi-curr-select {
			height: 34px;
			padding: 0 10px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-roi-copy-btn {
			appearance: none;
			border: none;
			background: #0f172a;
			color: #ffffff;
			padding: 7px 14px;
			border-radius: 9px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: background 0.15s ease;
		}
		.dnth-roi-copy-btn:hover {
			background: #0284c7;
		}
		.dnth-roi-copy-btn.is-copied {
			background: #15803d;
		}
		.dnth-roi-reset-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #475569;
			padding: 6px 13px;
			border-radius: 9px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-roi-reset-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}

		/* Grid Layout */
		.dnth-roi-grid {
			display: grid;
			grid-template-columns: 1.1fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-roi-grid {
				grid-template-columns: 1fr;
			}
		}

		.dnth-roi-form {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 15px;
		}
		.dnth-rfield {
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.dnth-rfield label {
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-rinput {
			width: 100%;
			height: 41px;
			padding: 0 12px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13.5px;
			font-weight: 600;
		}
		.dnth-rinput:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-rrow-2 {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 12px;
		}
		@media (max-width: 600px) {
			.dnth-rrow-2 {
				grid-template-columns: 1fr;
			}
		}

		/* Results Panel */
		.dnth-roi-results {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-roi-hero-stat {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 18px 20px;
		}
		.dnth-roi-hero-label {
			font-size: 12px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.4px;
			color: #64748b;
			margin-bottom: 6px;
		}
		.dnth-roi-hero-val {
			font-size: 34px;
			font-weight: 800;
			line-height: 1.1;
			color: #0284c7;
		}
		.dnth-roi-hero-sub {
			margin: 6px 0 0;
			font-size: 13px;
			font-weight: 600;
			color: #475569;
		}

		/* Visual Breakdown Bar */
		.dnth-roi-bar-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 13px;
			padding: 13px 16px;
			display: flex;
			flex-direction: column;
			gap: 8px;
		}
		.dnth-roi-bar-track {
			display: flex;
			width: 100%;
			height: 10px;
			border-radius: 999px;
			overflow: hidden;
			background: #e2e8f0;
		}
		.dnth-roi-bar-seg {
			height: 100%;
			transition: width 0.25s ease;
		}
		.dnth-roi-bar-legend {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
			font-size: 11.5px;
			font-weight: 700;
			color: #475569;
		}
		.dnth-legend-item {
			display: inline-flex;
			align-items: center;
			gap: 5px;
		}
		.dnth-legend-dot {
			width: 8px;
			height: 8px;
			border-radius: 50%;
		}

		.dnth-roi-metrics-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 12px;
		}
		@media (max-width: 520px) {
			.dnth-roi-metrics-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-roi-mcard {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 13px;
			padding: 14px 16px;
		}
		.dnth-roi-mcard span {
			display: block;
			font-size: 11.5px;
			font-weight: 700;
			color: #64748b;
			margin-bottom: 4px;
		}
		.dnth-roi-mcard strong {
			display: block;
			font-size: 17px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-roi-mcard strong.is-pos {
			color: #15803d;
		}
		.dnth-roi-mcard strong.is-neg {
			color: #b91c1c;
		}
		.dnth-roi-disclaimer {
			margin: 0;
			font-size: 12px;
			line-height: 1.55;
			color: #64748b;
		}

		/* SEO Section Below Tool */
		.dnth-roi-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-roi-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-roi-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-roi-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-roi-seo-card p,
		.dnth-roi-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-roi-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-roi-seo-card ol,
		.dnth-roi-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-roi-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-rfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-rfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-rfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-rfaq-item summary {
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
		.dnth-rfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-rfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-rfaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #ecfdf5;
			color: #047857;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-rfaq-item[open] .dnth-rfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-rfaq-chevron {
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
		.dnth-rfaq-item[open] .dnth-rfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-rfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-rfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-rfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-rfaq-cta-box {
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
		.dnth-rfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-rfaq-cta-btn {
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
		.dnth-rfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Calculate a sustainable freelance hourly rate, fixed project quote, or website conversion optimization ROI in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-roi-wrap">
		<div class="dnth-container">
			<div class="dnth-roi-card">
				<div class="dnth-roi-topbar">
					<div class="dnth-roi-pills">
						<span class="dnth-roi-pill"><?php esc_html_e( 'Rate & ROI Estimator', 'devnahian' ); ?></span>
						<span class="dnth-roi-pill is-blue"><?php esc_html_e( '100% Client-Side • Instant Math', 'devnahian' ); ?></span>
						<span class="dnth-roi-pill" title="<?php esc_attr_e( 'Total rate & ROI estimates run by visitors', 'devnahian' ); ?>">
							<span class="dnth-usage-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-usage-counter"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-roi-note"><?php esc_html_e( 'Planning estimates only — not financial or tax advice', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Switcher -->
				<div class="dnth-roi-modebar">
					<div class="dnth-roi-modes" role="group" aria-label="<?php esc_attr_e( 'Calculator mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-roi-mode-btn is-active" data-rmode="rate"><?php esc_html_e( 'Freelance Rate & Quote', 'devnahian' ); ?></button>
						<button type="button" class="dnth-roi-mode-btn" data-rmode="roi"><?php esc_html_e( 'Website ROI Estimator', 'devnahian' ); ?></button>
					</div>
					<div class="dnth-roi-actions">
						<select id="dnth-roi-currency" class="dnth-roi-curr-select" aria-label="<?php esc_attr_e( 'Select currency', 'devnahian' ); ?>">
							<option value="$" selected>$ USD</option>
							<option value="€">€ EUR</option>
							<option value="£">£ GBP</option>
							<option value="৳">৳ BDT</option>
							<option value="₹">₹ INR</option>
						</select>
						<button type="button" class="dnth-roi-copy-btn" id="dnth-roi-copy">
							<span id="dnth-roi-copy-label"><?php esc_html_e( 'Copy Summary', 'devnahian' ); ?></span>
						</button>
						<button type="button" class="dnth-roi-reset-btn" id="dnth-roi-dl"><?php esc_html_e( 'Download .TXT', 'devnahian' ); ?></button>
						<button type="button" class="dnth-roi-reset-btn" id="dnth-roi-reset"><?php esc_html_e( 'Reset', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Calculator Grid -->
				<div class="dnth-roi-grid">
					<!-- Freelance Rate Form -->
					<div class="dnth-roi-form" id="dnth-form-rate">
						<div class="dnth-rrow-2">
							<div class="dnth-rfield">
								<label for="dnth-fr-income"><?php esc_html_e( 'Target Annual Take-Home', 'devnahian' ); ?></label>
								<input type="number" id="dnth-fr-income" class="dnth-rinput" min="0" step="1000" value="60000" />
							</div>
							<div class="dnth-rfield">
								<label for="dnth-fr-expenses"><?php esc_html_e( 'Annual Tools & Overhead', 'devnahian' ); ?></label>
								<input type="number" id="dnth-fr-expenses" class="dnth-rinput" min="0" step="250" value="6000" />
							</div>
						</div>

						<div class="dnth-rrow-2">
							<div class="dnth-rfield">
								<label for="dnth-fr-tax"><?php esc_html_e( 'Tax & Buffer Reserve (%)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-fr-tax" class="dnth-rinput" min="0" max="75" step="1" value="20" />
							</div>
							<div class="dnth-rfield">
								<label for="dnth-fr-weeks"><?php esc_html_e( 'Billable Weeks / Year', 'devnahian' ); ?></label>
								<input type="number" id="dnth-fr-weeks" class="dnth-rinput" min="1" max="52" step="1" value="46" />
							</div>
						</div>

						<div class="dnth-rrow-2">
							<div class="dnth-rfield">
								<label for="dnth-fr-hours"><?php esc_html_e( 'Billable Hours / Week', 'devnahian' ); ?></label>
								<input type="number" id="dnth-fr-hours" class="dnth-rinput" min="1" max="80" step="1" value="25" />
							</div>
							<div class="dnth-rfield">
								<label for="dnth-fr-proj-hrs"><?php esc_html_e( 'Est. Project Hours (For Quote)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-fr-proj-hrs" class="dnth-rinput" min="1" max="2000" step="1" value="40" />
							</div>
						</div>
					</div>

					<!-- Website ROI Form -->
					<div class="dnth-roi-form" id="dnth-form-roi" style="display:none;">
						<div class="dnth-rrow-2">
							<div class="dnth-rfield">
								<label for="dnth-wr-visitors"><?php esc_html_e( 'Monthly Visitors', 'devnahian' ); ?></label>
								<input type="number" id="dnth-wr-visitors" class="dnth-rinput" min="0" step="100" value="15000" />
							</div>
							<div class="dnth-rfield">
								<label for="dnth-wr-value"><?php esc_html_e( 'Avg. Order / Lead Value', 'devnahian' ); ?></label>
								<input type="number" id="dnth-wr-value" class="dnth-rinput" min="0" step="10" value="120" />
							</div>
						</div>

						<div class="dnth-rrow-2">
							<div class="dnth-rfield">
								<label for="dnth-wr-curr-cr"><?php esc_html_e( 'Current Conversion Rate (%)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-wr-curr-cr" class="dnth-rinput" min="0" max="100" step="0.1" value="1.8" />
							</div>
							<div class="dnth-rfield">
								<label for="dnth-wr-new-cr"><?php esc_html_e( 'Target Conversion Rate (%)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-wr-new-cr" class="dnth-rinput" min="0" max="100" step="0.1" value="2.5" />
							</div>
						</div>

						<div class="dnth-rfield">
							<label for="dnth-wr-cost"><?php esc_html_e( 'Estimated Project / Optimization Cost', 'devnahian' ); ?></label>
							<input type="number" id="dnth-wr-cost" class="dnth-rinput" min="0" step="100" value="2500" />
						</div>
					</div>

					<!-- Results Panel -->
					<div class="dnth-roi-results">
						<div class="dnth-roi-hero-stat">
							<div class="dnth-roi-hero-label" id="dnth-res-hero-label"><?php esc_html_e( 'Recommended Hourly Rate', 'devnahian' ); ?></div>
							<div class="dnth-roi-hero-val" id="dnth-res-hero-val">$0/hr</div>
							<p class="dnth-roi-hero-sub" id="dnth-res-hero-sub"></p>
						</div>

						<!-- Visual Breakdown Bar -->
						<div class="dnth-roi-bar-box" id="dnth-roi-bar-box">
							<div class="dnth-roi-bar-track" id="dnth-roi-bar-track"></div>
							<div class="dnth-roi-bar-legend" id="dnth-roi-bar-legend"></div>
						</div>

						<div class="dnth-roi-metrics-grid" id="dnth-res-metrics"></div>

						<p class="dnth-roi-disclaimer">
							<?php esc_html_e( 'Figures are estimates based on your inputs and do not guarantee future income or conversion gains.', 'devnahian' ); ?>
						</p>
					</div>
				</div>
			</div>

			<!-- SEO & Planning Guide -->
			<div class="dnth-roi-seo">
				<div class="dnth-roi-seo-grid">
					<div class="dnth-roi-seo-card">
						<h2><?php esc_html_e( 'How to Price Freelance Work & Estimate ROI', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Count Realistic Billable Hours:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Most freelancers spend part of each week on sales, admin, and non-billable tasks—20 to 30 billable hours per week is a common planning benchmark.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Include Expenses, Taxes & Scope Buffer:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Software, hosting, equipment, and tax buffers come out of gross revenue before your personal take-home pay, while fixed quotes benefit from a 20% buffer.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Model Conservative Website Gains:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Test realistic conversion rate improvements alongside your project investment to check payback time.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-roi-seo-card">
						<h2><?php esc_html_e( 'Factors That Shape Rates & Website Returns', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Scope Clarity & Risk:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Fixed-scope projects carry scope-creep risk unless requirements and revisions are clearly defined upfront.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Traffic Quality & Offer Fit:', 'devnahian' ); ?></strong> <?php esc_html_e( 'A faster page and clearer call-to-action convert better when paired with relevant traffic and a strong offer.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Ongoing Measurement:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Track actual conversions and analytics events after launch rather than relying solely on initial projections.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-roi-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-rfaq-list" id="dnth-roi-faq">
						<details class="dnth-rfaq-item" open>
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
									</span>
									<span><?php esc_html_e( 'Why do freelancers need to track billable hours instead of all working hours?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'Non-billable tasks such as client communication, proposals, invoicing, learning, and administration reduce how many hours can be directly billed. Pricing across realistic billable hours prevents undercharging.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
									</span>
									<span><?php esc_html_e( 'How is Website ROI estimated in this calculator?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'It compares current conversions against projected conversions after an uplift in conversion rate, multiplies additional conversions by average order or lead value, and compares the gain against your estimated project cost.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are the numbers I enter saved or sent to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'No. All calculations happen locally in your browser with zero server storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Is this calculator financial or tax advice?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'No. It is a planning and estimation utility; consult a qualified accountant or financial advisor for formal tax or investment decisions.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help planning a WordPress build or speed optimization project?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'Yes. If you want a tailored WordPress website, performance tuning, or custom web tool scope, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-rfaq-cta-box">
									<span class="dnth-rfaq-cta-text"><?php esc_html_e( 'Planning a WordPress build, speed audit, or custom tool?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-rfaq-cta-btn">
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
			var modeBtns = document.querySelectorAll('.dnth-roi-mode-btn');
			var formRate = document.getElementById('dnth-form-rate');
			var formRoi = document.getElementById('dnth-form-roi');
			var currencySelect = document.getElementById('dnth-roi-currency');
			var copyBtn = document.getElementById('dnth-roi-copy');
			var copyLabel = document.getElementById('dnth-roi-copy-label');
			var dlBtn = document.getElementById('dnth-roi-dl');
			var resetBtn = document.getElementById('dnth-roi-reset');
			var usageCounterEl = document.getElementById('dnth-usage-counter');

			var heroLabel = document.getElementById('dnth-res-hero-label');
			var heroVal = document.getElementById('dnth-res-hero-val');
			var heroSub = document.getElementById('dnth-res-hero-sub');
			var barTrack = document.getElementById('dnth-roi-bar-track');
			var barLegend = document.getElementById('dnth-roi-bar-legend');
			var metricsGrid = document.getElementById('dnth-res-metrics');
			var faqDetails = document.querySelectorAll('#dnth-roi-faq details.dnth-rfaq-item');

			var usageTrackedThisSession = false;
			var trackingConfig = {
				url: <?php echo wp_json_encode( $page_permalink ); ?>,
				slug: <?php echo wp_json_encode( $dnth_tool_slug ); ?>,
				nonce: <?php echo wp_json_encode( $usage_nonce ); ?>
			};

			function trackToolUsage() {
				if (usageTrackedThisSession) return;
				usageTrackedThisSession = true;

				var formData = new URLSearchParams();
				formData.append('dnth_track_tool_usage', trackingConfig.slug);
				formData.append('nonce', trackingConfig.nonce);

				fetch(trackingConfig.url, {
					method: 'POST',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					body: formData.toString()
				})
				.then(function(res) { return res.json(); })
				.then(function(data) {
					if (data && data.success && data.data && data.data.count && usageCounterEl) {
						usageCounterEl.textContent = Number(data.data.count).toLocaleString() + '+';
					}
				})
				.catch(function() {});
			}

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) {
								other.open = false;
							}
						});
					}
				});
			});

			var frIncome = document.getElementById('dnth-fr-income');
			var frExpenses = document.getElementById('dnth-fr-expenses');
			var frTax = document.getElementById('dnth-fr-tax');
			var frWeeks = document.getElementById('dnth-fr-weeks');
			var frHours = document.getElementById('dnth-fr-hours');
			var frProjHrs = document.getElementById('dnth-fr-proj-hrs');

			var wrVisitors = document.getElementById('dnth-wr-visitors');
			var wrValue = document.getElementById('dnth-wr-value');
			var wrCurrCr = document.getElementById('dnth-wr-curr-cr');
			var wrNewCr = document.getElementById('dnth-wr-new-cr');
			var wrCost = document.getElementById('dnth-wr-cost');

			var activeMode = 'rate';
			var latestSummaryText = '';

			function getCurr() {
				return currencySelect ? currencySelect.value : '$';
			}

			function num(el) {
				if (!el) return 0;
				var v = parseFloat(el.value);
				return isNaN(v) ? 0 : Math.max(0, v);
			}

			function fmtMoney(val) {
				var sym = getCurr();
				var sign = val < 0 ? '-' : '';
				var abs = Math.abs(val);
				return sign + sym + abs.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 0 });
			}

			function renderRateMode() {
				var income = num(frIncome);
				var expenses = num(frExpenses);
				var taxPct = Math.min(75, num(frTax));
				var weeks = Math.max(1, num(frWeeks));
				var hours = Math.max(1, num(frHours));
				var projHrs = Math.max(1, num(frProjHrs));

				var netAfterTaxFactor = Math.max(0.25, 1 - (taxPct / 100));
				var grossNeeded = ((income + expenses) / netAfterTaxFactor);
				var taxAmount = Math.max(0, grossNeeded - income - expenses);
				var totalHours = weeks * hours;
				var hourly = totalHours > 0 ? (grossNeeded / totalHours) : 0;
				var dayRate = hourly * 8;
				var fixedQuote = hourly * projHrs * 1.20; // Includes 20% fixed-scope risk buffer

				if (heroLabel) heroLabel.textContent = 'Recommended Hourly Rate';
				if (heroVal) heroVal.textContent = fmtMoney(hourly) + '/hr';
				if (heroSub) heroSub.textContent = 'Based on ' + totalHours.toLocaleString() + ' billable hrs/yr to cover ' + fmtMoney(grossNeeded) + ' gross target.';

				if (barTrack && barLegend && grossNeeded > 0) {
					var incPct = Math.round((income / grossNeeded) * 100);
					var expPct = Math.round((expenses / grossNeeded) * 100);
					var txPct = Math.max(0, 100 - incPct - expPct);

					barTrack.innerHTML =
						'<div class="dnth-roi-bar-seg" style="width:' + incPct + '%;background:#10b981;"></div>' +
						'<div class="dnth-roi-bar-seg" style="width:' + expPct + '%;background:#0284c7;"></div>' +
						'<div class="dnth-roi-bar-seg" style="width:' + txPct + '%;background:#f59e0b;"></div>';

					barLegend.innerHTML =
						'<span class="dnth-legend-item"><span class="dnth-legend-dot" style="background:#10b981;"></span>Take-Home (' + incPct + '%)</span>' +
						'<span class="dnth-legend-item"><span class="dnth-legend-dot" style="background:#0284c7;"></span>Overhead (' + expPct + '%)</span>' +
						'<span class="dnth-legend-item"><span class="dnth-legend-dot" style="background:#f59e0b;"></span>Tax Reserve (' + txPct + '%)</span>';
				}

				if (metricsGrid) {
					metricsGrid.innerHTML = [
						'<div class="dnth-roi-mcard"><span>Fixed Project Quote (' + projHrs + 'h +20%)</span><strong class="is-pos">' + fmtMoney(fixedQuote) + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>Estimated Day Rate (8h)</span><strong>' + fmtMoney(dayRate) + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>Gross Revenue Needed / Yr</span><strong>' + fmtMoney(grossNeeded) + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>Annual Billable Hours</span><strong>' + totalHours.toLocaleString() + ' hrs</strong></div>'
					].join('');
				}

				latestSummaryText = [
					'Freelance Rate & Project Quote Estimate',
					'Recommended Hourly Rate: ' + fmtMoney(hourly) + '/hr',
					'Fixed Project Quote (' + projHrs + 'h + 20% buffer): ' + fmtMoney(fixedQuote),
					'Estimated Day Rate (8h): ' + fmtMoney(dayRate),
					'Gross Revenue Needed / Yr: ' + fmtMoney(grossNeeded),
					'Annual Billable Hours: ' + totalHours.toLocaleString() + ' hrs'
				].join('\n');
			}

			function renderRoiMode() {
				var visitors = num(wrVisitors);
				var avgVal = num(wrValue);
				var currCr = Math.min(100, num(wrCurrCr));
				var newCr = Math.min(100, num(wrNewCr));
				var cost = num(wrCost);

				var baseConv = visitors * (currCr / 100);
				var targetConv = visitors * (newCr / 100);
				var extraConv = Math.max(0, targetConv - baseConv);
				var extraMonthlyRev = extraConv * avgVal;
				var extraAnnualRev = extraMonthlyRev * 12;
				var netFirstYear = extraAnnualRev - cost;
				var roiPct = cost > 0 ? ((netFirstYear / cost) * 100) : 0;
				var paybackMonths = extraMonthlyRev > 0 && cost > 0 ? (cost / extraMonthlyRev) : 0;

				var netCls = netFirstYear >= 0 ? 'is-pos' : 'is-neg';

				if (heroLabel) heroLabel.textContent = 'Estimated Added Monthly Revenue';
				if (heroVal) heroVal.textContent = '+' + fmtMoney(extraMonthlyRev) + '/mo';
				if (heroSub) heroSub.textContent = '+' + extraConv.toFixed(1) + ' extra conversions/mo at ' + fmtMoney(avgVal) + ' avg value.';

				if (barTrack && barLegend) {
					var totalBar = Math.max(1, extraAnnualRev + cost);
					var costPct = Math.min(100, Math.round((cost / totalBar) * 100));
					var gainPct = Math.max(0, 100 - costPct);

					barTrack.innerHTML =
						'<div class="dnth-roi-bar-seg" style="width:' + costPct + '%;background:#64748b;"></div>' +
						'<div class="dnth-roi-bar-seg" style="width:' + gainPct + '%;background:#10b981;"></div>';

					barLegend.innerHTML =
						'<span class="dnth-legend-item"><span class="dnth-legend-dot" style="background:#64748b;"></span>Project Cost (' + fmtMoney(cost) + ')</span>' +
						'<span class="dnth-legend-item"><span class="dnth-legend-dot" style="background:#10b981;"></span>1st-Yr Added Revenue (+' + fmtMoney(extraAnnualRev) + ')</span>';
				}

				if (metricsGrid) {
					metricsGrid.innerHTML = [
						'<div class="dnth-roi-mcard"><span>Added Annual Revenue</span><strong class="is-pos">+' + fmtMoney(extraAnnualRev) + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>1st-Year Net After Cost</span><strong class="' + netCls + '">' + fmtMoney(netFirstYear) + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>Estimated 1st-Year ROI</span><strong class="' + netCls + '">' + (cost > 0 ? roiPct.toFixed(0) + '%' : 'N/A') + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>Est. Payback Period</span><strong>' + (paybackMonths > 0 ? paybackMonths.toFixed(1) + ' mos' : 'N/A') + '</strong></div>'
					].join('');
				}

				latestSummaryText = [
					'Website ROI Estimate',
					'Added Monthly Revenue: +' + fmtMoney(extraMonthlyRev) + '/mo',
					'Added Annual Revenue: +' + fmtMoney(extraAnnualRev),
					'1st-Year Net After Cost: ' + fmtMoney(netFirstYear),
					'Estimated 1st-Year ROI: ' + (cost > 0 ? roiPct.toFixed(0) + '%' : 'N/A'),
					'Est. Payback Period: ' + (paybackMonths > 0 ? paybackMonths.toFixed(1) + ' mos' : 'N/A')
				].join('\n');
			}

			function updateCalculator() {
				if (activeMode === 'rate') {
					renderRateMode();
				} else {
					renderRoiMode();
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					activeMode = btn.getAttribute('data-rmode') || 'rate';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					if (formRate) formRate.style.display = activeMode === 'rate' ? 'flex' : 'none';
					if (formRoi) formRoi.style.display = activeMode === 'roi' ? 'flex' : 'none';
					trackToolUsage();
					updateCalculator();
				});
			});

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!latestSummaryText) return;
					trackToolUsage();

					var onCopied = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Summary';
						}, 1500);
					};

					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(latestSummaryText).then(onCopied).catch(function() {
							var tmp = document.createElement('textarea');
							tmp.value = latestSummaryText;
							document.body.appendChild(tmp);
							tmp.select();
							try { document.execCommand('copy'); } catch (e) {}
							document.body.removeChild(tmp);
							onCopied();
						});
					} else {
						var tmp = document.createElement('textarea');
						tmp.value = latestSummaryText;
						document.body.appendChild(tmp);
						tmp.select();
						try { document.execCommand('copy'); } catch (e) {}
						document.body.removeChild(tmp);
						onCopied();
					}
				});
			}

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					if (!latestSummaryText) return;
					trackToolUsage();
					var blob = new Blob([latestSummaryText], { type: 'text/plain;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = activeMode === 'rate' ? 'freelance-rate-estimate.txt' : 'website-roi-estimate.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(url);
				});
			}

			if (resetBtn) {
				resetBtn.addEventListener('click', function() {
					if (frIncome) frIncome.value = '60000';
					if (frExpenses) frExpenses.value = '6000';
					if (frTax) frTax.value = '20';
					if (frWeeks) frWeeks.value = '46';
					if (frHours) frHours.value = '25';
					if (frProjHrs) frProjHrs.value = '40';

					if (wrVisitors) wrVisitors.value = '15000';
					if (wrValue) wrValue.value = '120';
					if (wrCurrCr) wrCurrCr.value = '1.8';
					if (wrNewCr) wrNewCr.value = '2.5';
					if (wrCost) wrCost.value = '2500';

					updateCalculator();
				});
			}

			if (currencySelect) {
				currencySelect.addEventListener('change', updateCalculator);
			}

			[frIncome, frExpenses, frTax, frWeeks, frHours, frProjHrs, wrVisitors, wrValue, wrCurrCr, wrNewCr, wrCost].forEach(function(el) {
				if (el) el.addEventListener('input', updateCalculator);
			});

			updateCalculator();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();