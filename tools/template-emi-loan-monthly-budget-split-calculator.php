<?php
/**
 * Template Name: Tool - EMI, Loan & Monthly Budget Split Calculator
 * Description: Client-side monthly loan EMI, total interest, and total repayment calculator paired with a 50/30/20 monthly budget split helper, one-click copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_emi_slug   = 'emi_loan_budget_split_calc';
$dnth_emi_option = 'dnth_tool_usage_' . $dnth_emi_slug;
$dnth_emi_base   = 4120;

if ( false === get_option( $dnth_emi_option ) ) {
	add_option( $dnth_emi_option, $dnth_emi_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_emi_usage'] ) && '1' === $_POST['dnth_bump_emi_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_emi_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_emi_option, $dnth_emi_base );
		if ( $current < $dnth_emi_base ) {
			$current = $dnth_emi_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_emi_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'EMI, Loan & Monthly Budget Split Calculator', 'devnahian' );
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
$server_emi_count = max( $dnth_emi_base, (int) get_option( $dnth_emi_option, $dnth_emi_base ) );
$emi_usage_nonce  = wp_create_nonce( 'dnth_emi_usage_nonce' );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'FinanceApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Calculates monthly EMI, total interest, and total repayment from principal, rate, and tenure',
				'Splits monthly net income into Needs (50%), Wants (30%), and Savings/Debt (20%)',
				'One-click summary copy with zero server upload',
				'Browser-only personal loan and budget calculator',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How is monthly EMI calculated from loan amount, interest rate, and months?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'For a positive monthly interest rate r, EMI is P * r * (1 + r)^n / ((1 + r)^n - 1), where P is principal and n is total monthly installments; if interest rate is 0%, EMI is simply P / n.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What is the 50/30/20 monthly budget split shown on the right?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It divides monthly income into 50% for essential needs, 30% for wants or lifestyle, and 20% for savings or debt payoff as a simple starting framework.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does this calculator account for lender processing fees or taxes?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. It computes standard amortization and budget percentages from the numbers you enter, so add any separate fees or insurance separately when planning.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my loan or income figures stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All calculations run locally inside your browser; only an anonymous usage counter increments when you copy.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom calculators or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom calculators, interactive tools, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-emi-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-emi-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-emi-card {
				padding: 18px;
			}
		}
		.dnth-emi-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-emi-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-emi-pill {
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
		.dnth-emi-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-emi-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-emi-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-emi-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-emi-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-emi-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-emi-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-emi-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-emi-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-emi-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 12px 14px;
		}
		.dnth-emi-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-emi-input {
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
		.dnth-emi-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-emi-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-emi-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-emi-copy:hover {
			background: #0284c7;
		}
		.dnth-emi-copy.is-copied {
			background: #15803d;
		}
		.dnth-emi-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
			display: flex;
			flex-direction: column;
			gap: 8px;
		}
		.dnth-emi-rrow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			font-size: 13px;
			padding: 5px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-emi-rrow:last-child {
			border-bottom: none;
		}
		.dnth-emi-rrow span {
			color: #475569;
			font-weight: 600;
		}
		.dnth-emi-rrow strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* SEO & FAQ */
		.dnth-emi-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-emi-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-emi-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-emi-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-emi-seo-card p,
		.dnth-emi-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-emi-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-emi-seo-card ol,
		.dnth-emi-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-emi-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-mbfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-mbfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-mbfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-mbfaq-item summary {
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
		.dnth-mbfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-mbfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-mbfaq-q-icon {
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
		.dnth-mbfaq-item[open] .dnth-mbfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-mbfaq-chevron {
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
		.dnth-mbfaq-item[open] .dnth-mbfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-mbfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-mbfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-mbfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-mbfaq-cta-box {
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
		.dnth-mbfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-mbfaq-cta-btn {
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
		.dnth-mbfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Estimate monthly loan EMI, total interest, and a 50/30/20 monthly budget split locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-emi-wrap">
		<div class="dnth-container">
			<div class="dnth-emi-card">
				<div class="dnth-emi-topbar">
					<div class="dnth-emi-pills">
						<span class="dnth-emi-pill"><?php esc_html_e( 'EMI & Budget Calc', 'devnahian' ); ?></span>
						<span class="dnth-emi-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-emi-pill is-green" title="<?php esc_attr_e( 'Total EMI and budget summaries copied', 'devnahian' ); ?>">
							<span class="dnth-emi-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-emi-usage-num"><?php echo esc_html( number_format_i18n( $server_emi_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-emi-note"><?php esc_html_e( 'Loan installment + 50/30/20 split', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-emi-grid">
					<div class="dnth-emi-panel">
						<h2><?php esc_html_e( 'Loan & Income Inputs', 'devnahian' ); ?></h2>

						<div class="dnth-emi-row-2">
							<div class="dnth-emi-field">
								<label for="dnth-m-principal"><?php esc_html_e( 'Loan Principal', 'devnahian' ); ?></label>
								<input type="number" id="dnth-m-principal" class="dnth-emi-input" min="0" step="100" value="15000" />
							</div>
							<div class="dnth-emi-field">
								<label for="dnth-m-rate"><?php esc_html_e( 'Annual Interest (%)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-m-rate" class="dnth-emi-input" min="0" max="60" step="0.1" value="8.5" />
							</div>
						</div>

						<div class="dnth-emi-row-2">
							<div class="dnth-emi-field">
								<label for="dnth-m-months"><?php esc_html_e( 'Tenure (Months)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-m-months" class="dnth-emi-input" min="1" max="480" value="24" />
							</div>
							<div class="dnth-emi-field">
								<label for="dnth-m-income"><?php esc_html_e( 'Monthly Net Income', 'devnahian' ); ?></label>
								<input type="number" id="dnth-m-income" class="dnth-emi-input" min="0" step="50" value="3200" />
							</div>
						</div>
					</div>

					<div class="dnth-emi-panel">
						<div class="dnth-emi-out-head">
							<h2><?php esc_html_e( 'EMI & Budget Breakdown', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-emi-copy" id="dnth-m-copy-btn">
								<span id="dnth-m-copy-label"><?php esc_html_e( 'Copy Summary', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-emi-box">
							<div class="dnth-emi-rrow"><span><?php esc_html_e( 'Monthly EMI', 'devnahian' ); ?></span><strong id="dnth-m-emi">$681.75</strong></div>
							<div class="dnth-emi-rrow"><span><?php esc_html_e( 'Total Interest', 'devnahian' ); ?></span><strong id="dnth-m-int">$1,362.00</strong></div>
							<div class="dnth-emi-rrow"><span><?php esc_html_e( 'Total Repayment', 'devnahian' ); ?></span><strong id="dnth-m-tot">$16,362.00</strong></div>
							<div class="dnth-emi-rrow"><span><?php esc_html_e( 'Needs (50%)', 'devnahian' ); ?></span><strong id="dnth-m-needs">$1,600.00</strong></div>
							<div class="dnth-emi-rrow"><span><?php esc_html_e( 'Wants (30%)', 'devnahian' ); ?></span><strong id="dnth-m-wants">$960.00</strong></div>
							<div class="dnth-emi-rrow"><span><?php esc_html_e( 'Savings / Debt (20%)', 'devnahian' ); ?></span><strong id="dnth-m-sav">$640.00</strong></div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-emi-seo">
				<div class="dnth-emi-seo-grid">
					<div class="dnth-emi-seo-card">
						<h2><?php esc_html_e( 'How to Plan EMI & Monthly Budget', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Loan Principal, Rate & Tenure:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Input the loan amount, annual interest rate, and repayment term in months.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Add Monthly Net Income:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter monthly take-home pay to see a 50/30/20 budget split alongside your EMI.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Compare & Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check how the monthly installment fits your budget and copy the summary.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-emi-seo-card">
						<h2><?php esc_html_e( 'Borrowing & Budgeting Habits', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Test Shorter vs. Longer Tenures:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Shorter terms usually reduce total interest while raising monthly installments.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Leave Cushion in Monthly Needs:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Avoid stretching monthly obligations so tight that minor surprises strain cash flow.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Confirm Full Loan Terms:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check your lender schedule for any origination or insurance charges.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-emi-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-mbfaq-list" id="dnth-emi-faq">
						<details class="dnth-mbfaq-item" open>
							<summary>
								<span class="dnth-mbfaq-q-left">
									<span class="dnth-mbfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
									</span>
									<span><?php esc_html_e( 'How is monthly EMI calculated from loan amount, interest rate, and months?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-mbfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-mbfaq-answer">
								<p><?php esc_html_e( 'It uses standard monthly amortization: P * r * (1 + r)^n / ((1 + r)^n - 1), or P / n when interest is 0%.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-mbfaq-item">
							<summary>
								<span class="dnth-mbfaq-q-left">
									<span class="dnth-mbfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
									</span>
									<span><?php esc_html_e( 'What is the 50/30/20 monthly budget split shown on the right?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-mbfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-mbfaq-answer">
								<p><?php esc_html_e( 'It allocates 50% to needs, 30% to wants, and 20% to savings or debt repayment as a simple baseline.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-mbfaq-item">
							<summary>
								<span class="dnth-mbfaq-q-left">
									<span class="dnth-mbfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Does this calculator account for lender processing fees or taxes?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-mbfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-mbfaq-answer">
								<p><?php esc_html_e( 'No. It calculates principal and interest amortization, so factor in any separate fees or insurance separately.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-mbfaq-item">
							<summary>
								<span class="dnth-mbfaq-q-left">
									<span class="dnth-mbfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my loan or income figures stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-mbfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-mbfaq-answer">
								<p><?php esc_html_e( 'No. All calculations run locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-mbfaq-item">
							<summary>
								<span class="dnth-mbfaq-q-left">
									<span class="dnth-mbfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom calculators or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-mbfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-mfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom calculators, interactive tools, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-mfaq-cta-box">
									<span class="dnth-mfaq-cta-text"><?php esc_html_e( 'Need custom calculators or WordPress development?', 'devnahian' ); ?></span>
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
			var pEl = document.getElementById('dnth-m-principal');
			var rEl = document.getElementById('dnth-m-rate');
			var nEl = document.getElementById('dnth-m-months');
			var incEl = document.getElementById('dnth-m-income');

			var emiEl = document.getElementById('dnth-m-emi');
			var intEl = document.getElementById('dnth-m-int');
			var totEl = document.getElementById('dnth-m-tot');
			var needsEl = document.getElementById('dnth-m-needs');
			var wantsEl = document.getElementById('dnth-m-wants');
			var savEl = document.getElementById('dnth-m-sav');

			var copyBtn = document.getElementById('dnth-m-copy-btn');
			var copyLabel = document.getElementById('dnth-m-copy-label');
			var usageNumEl = document.getElementById('dnth-emi-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-emi-faq details.dnth-mbfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $emi_usage_nonce ); ?>;
			var summaryStr = '';

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_emi_usage', '1');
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

			function fmt(n) {
				return '$' + Number(n || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
			}

			function calcEmiAndBudget() {
				var P = Math.max(0, parseFloat(pEl ? pEl.value : 0) || 0);
				var annualRate = Math.max(0, parseFloat(rEl ? rEl.value : 0) || 0);
				var n = Math.max(1, parseInt(nEl ? nEl.value : 1, 10) || 1);
				var inc = Math.max(0, parseFloat(incEl ? incEl.value : 0) || 0);

				var r = (annualRate / 100) / 12;
				var emi = 0;
				if (P > 0) {
					if (r > 0) {
						var factor = Math.pow(1 + r, n);
						emi = (P * r * factor) / (factor - 1);
					} else {
						emi = P / n;
					}
				}
				var totalRepay = emi * n;
				var totalInterest = Math.max(0, totalRepay - P);

				var needs = inc * 0.5;
				var wants = inc * 0.3;
				var savings = inc * 0.2;

				if (emiEl) emiEl.textContent = fmt(emi);
				if (intEl) intEl.textContent = fmt(totalInterest);
				if (totEl) totEl.textContent = fmt(totalRepay);
				if (needsEl) needsEl.textContent = fmt(needs);
				if (wantsEl) wantsEl.textContent = fmt(wants);
				if (savEl) savEl.textContent = fmt(savings);

				summaryStr = [
					'Monthly EMI: ' + fmt(emi),
					'Total Interest: ' + fmt(totalInterest),
					'Total Repayment: ' + fmt(totalRepay),
					'Monthly Budget (50/30/20): Needs ' + fmt(needs) + ' | Wants ' + fmt(wants) + ' | Savings/Debt ' + fmt(savings)
				].join('\n');
			}

			[pEl, rEl, nEl, incEl].forEach(function(el) {
				if (el) el.addEventListener('input', calcEmiAndBudget);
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

			calcEmiAndBudget();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();