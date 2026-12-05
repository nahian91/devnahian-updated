<?php
/**
 * Template Name: Tool - Freelance Rate & Website ROI Calculator
 * Description: Client-side Freelance Hourly Rate calculator and Website Conversion/Speed ROI estimator with theme-matched breadcrumb and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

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
				'Freelance hourly rate calculator with overhead, tax buffer, and billable hours',
				'Website conversion and speed improvement ROI estimator',
				'Instant client-side calculation with zero server upload',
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
		.dnth-rfaq-list {
			display: flex;
			flex-direction: column;
			gap: 10px;
		}
		.dnth-rfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 13px 16px;
			background: #f8fafc;
		}
		.dnth-rfaq-item summary {
			font-size: 14px;
			font-weight: 700;
			color: #0f172a;
			cursor: pointer;
		}
		.dnth-rfaq-item p {
			margin: 8px 0 0;
			font-size: 13.5px;
			line-height: 1.65;
			color: #475569;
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
			<p><?php esc_html_e( 'Calculate a sustainable freelance hourly rate or estimate website conversion and optimization ROI in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-roi-wrap">
		<div class="dnth-container">
			<div class="dnth-roi-card">
				<div class="dnth-roi-topbar">
					<div class="dnth-roi-pills">
						<span class="dnth-roi-pill"><?php esc_html_e( 'Rate & ROI Estimator', 'devnahian' ); ?></span>
						<span class="dnth-roi-pill is-blue"><?php esc_html_e( '100% Client-Side • Instant Math', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-roi-note"><?php esc_html_e( 'Planning estimates only — not financial or tax advice', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Switcher -->
				<div class="dnth-roi-modebar">
					<div class="dnth-roi-modes" role="group" aria-label="<?php esc_attr_e( 'Calculator mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-roi-mode-btn is-active" data-rmode="rate"><?php esc_html_e( 'Freelance Hourly Rate', 'devnahian' ); ?></button>
						<button type="button" class="dnth-roi-mode-btn" data-rmode="roi"><?php esc_html_e( 'Website ROI Estimator', 'devnahian' ); ?></button>
					</div>
					<button type="button" class="dnth-roi-reset-btn" id="dnth-roi-reset"><?php esc_html_e( 'Reset Defaults', 'devnahian' ); ?></button>
				</div>

				<!-- Calculator Grid -->
				<div class="dnth-roi-grid">
					<!-- Freelance Rate Form -->
					<div class="dnth-roi-form" id="dnth-form-rate">
						<div class="dnth-rrow-2">
							<div class="dnth-rfield">
								<label for="dnth-fr-income"><?php esc_html_e( 'Target Annual Take-Home ($)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-fr-income" class="dnth-rinput" min="0" step="1000" value="60000" />
							</div>
							<div class="dnth-rfield">
								<label for="dnth-fr-expenses"><?php esc_html_e( 'Annual Tools & Overhead ($)', 'devnahian' ); ?></label>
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

						<div class="dnth-rfield">
							<label for="dnth-fr-hours"><?php esc_html_e( 'Billable Hours / Week', 'devnahian' ); ?></label>
							<input type="number" id="dnth-fr-hours" class="dnth-rinput" min="1" max="80" step="1" value="25" />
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
								<label for="dnth-wr-value"><?php esc_html_e( 'Avg. Order / Lead Value ($)', 'devnahian' ); ?></label>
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
							<label for="dnth-wr-cost"><?php esc_html_e( 'Estimated Project / Optimization Cost ($)', 'devnahian' ); ?></label>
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
							<li><strong><?php esc_html_e( 'Include Expenses and Tax Reserves:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Software, hosting, equipment, and tax buffers come out of gross revenue before your personal take-home pay.', 'devnahian' ); ?></li>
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

				<div class="dnth-roi-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-rfaq-list">
						<details class="dnth-rfaq-item" open>
							<summary><?php esc_html_e( 'Why do freelancers track billable hours instead of all working hours?', 'devnahian' ); ?></summary>
							<p><?php esc_html_e( 'Client communication, proposals, invoicing, and maintenance take time without direct billing. Basing your rate on billable hours helps cover unbilled time.', 'devnahian' ); ?></p>
						</details>
						<details class="dnth-rfaq-item">
							<summary><?php esc_html_e( 'How is Website ROI estimated in this calculator?', 'devnahian' ); ?></summary>
							<p><?php esc_html_e( 'It calculates extra monthly conversions from your conversion rate delta, multiplies them by your average value per conversion, and compares the return against project cost.', 'devnahian' ); ?></p>
						</details>
						<details class="dnth-rfaq-item">
							<summary><?php esc_html_e( 'Is this calculator financial or tax advice?', 'devnahian' ); ?></summary>
							<p><?php esc_html_e( 'No. It provides estimates for planning purposes only and is not financial, legal, or tax advice.', 'devnahian' ); ?></p>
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
			var resetBtn = document.getElementById('dnth-roi-reset');

			var heroLabel = document.getElementById('dnth-res-hero-label');
			var heroVal = document.getElementById('dnth-res-hero-val');
			var heroSub = document.getElementById('dnth-res-hero-sub');
			var metricsGrid = document.getElementById('dnth-res-metrics');

			var frIncome = document.getElementById('dnth-fr-income');
			var frExpenses = document.getElementById('dnth-fr-expenses');
			var frTax = document.getElementById('dnth-fr-tax');
			var frWeeks = document.getElementById('dnth-fr-weeks');
			var frHours = document.getElementById('dnth-fr-hours');

			var wrVisitors = document.getElementById('dnth-wr-visitors');
			var wrValue = document.getElementById('dnth-wr-value');
			var wrCurrCr = document.getElementById('dnth-wr-curr-cr');
			var wrNewCr = document.getElementById('dnth-wr-new-cr');
			var wrCost = document.getElementById('dnth-wr-cost');

			var activeMode = 'rate';

			function num(el) {
				if (!el) return 0;
				var v = parseFloat(el.value);
				return isNaN(v) ? 0 : Math.max(0, v);
			}

			function fmtMoney(val) {
				var sign = val < 0 ? '-' : '';
				var abs = Math.abs(val);
				return sign + '$' + abs.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 0 });
			}

			function renderRateMode() {
				var income = num(frIncome);
				var expenses = num(frExpenses);
				var taxPct = Math.min(75, num(frTax));
				var weeks = Math.max(1, num(frWeeks));
				var hours = Math.max(1, num(frHours));

				var netAfterTaxFactor = Math.max(0.25, 1 - (taxPct / 100));
				var grossNeeded = ((income + expenses) / netAfterTaxFactor);
				var totalHours = weeks * hours;
				var hourly = totalHours > 0 ? (grossNeeded / totalHours) : 0;
				var dayRate = hourly * 8;
				var monthlyGross = grossNeeded / 12;

				if (heroLabel) heroLabel.textContent = 'Recommended Hourly Rate';
				if (heroVal) heroVal.textContent = fmtMoney(hourly) + '/hr';
				if (heroSub) heroSub.textContent = 'Based on ' + totalHours.toLocaleString() + ' billable hrs/yr to cover ' + fmtMoney(grossNeeded) + ' gross target.';

				if (metricsGrid) {
					metricsGrid.innerHTML = [
						'<div class="dnth-roi-mcard"><span>Estimated Day Rate (8h)</span><strong>' + fmtMoney(dayRate) + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>Gross Revenue Needed / Yr</span><strong>' + fmtMoney(grossNeeded) + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>Avg. Gross / Month</span><strong>' + fmtMoney(monthlyGross) + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>Annual Billable Hours</span><strong>' + totalHours.toLocaleString() + ' hrs</strong></div>'
					].join('');
				}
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

				if (metricsGrid) {
					metricsGrid.innerHTML = [
						'<div class="dnth-roi-mcard"><span>Added Annual Revenue</span><strong class="is-pos">+' + fmtMoney(extraAnnualRev) + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>1st-Year Net After Cost</span><strong class="' + netCls + '">' + fmtMoney(netFirstYear) + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>Estimated 1st-Year ROI</span><strong class="' + netCls + '">' + (cost > 0 ? roiPct.toFixed(0) + '%' : 'N/A') + '</strong></div>',
						'<div class="dnth-roi-mcard"><span>Est. Payback Period</span><strong>' + (paybackMonths > 0 ? paybackMonths.toFixed(1) + ' mos' : 'N/A') + '</strong></div>'
					].join('');
				}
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
					updateCalculator();
				});
			});

			if (resetBtn) {
				resetBtn.addEventListener('click', function() {
					if (frIncome) frIncome.value = '60000';
					if (frExpenses) frExpenses.value = '6000';
					if (frTax) frTax.value = '20';
					if (frWeeks) frWeeks.value = '46';
					if (frHours) frHours.value = '25';

					if (wrVisitors) wrVisitors.value = '15000';
					if (wrValue) wrValue.value = '120';
					if (wrCurrCr) wrCurrCr.value = '1.8';
					if (wrNewCr) wrNewCr.value = '2.5';
					if (wrCost) wrCost.value = '2500';

					updateCalculator();
				});
			}

			[frIncome, frExpenses, frTax, frWeeks, frHours, wrVisitors, wrValue, wrCurrCr, wrNewCr, wrCost].forEach(function(el) {
				if (el) el.addEventListener('input', updateCalculator);
			});

			updateCalculator();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();