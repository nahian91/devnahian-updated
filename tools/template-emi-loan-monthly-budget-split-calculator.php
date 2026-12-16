<?php
/**
 * Template Name: Tool - EMI, Loan & Monthly Budget Split Calculator
 * Description: Client-side monthly loan EMI, total interest, extra prepayment savings, principal-to-interest visual bar, early amortization schedule preview, and 50/30/20 monthly budget split calculator with currency selector, TXT export, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'EMI, Loan & Monthly Budget Split Calculator', 'devnahian' );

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
			'description'         => 'Free online EMI, Loan & Monthly Budget Split Calculator. Calculate monthly loan EMI, total interest, extra prepayment interest/time savings, principal vs. interest ratio, and a 50/30/20 monthly budget split locally in your browser.',
			'applicationCategory' => 'FinanceApplication',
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
				'Calculates monthly EMI, total interest, total repayment, and EMI-to-income ratio',
				'Models extra monthly prepayment savings in months and interest',
				'Splits monthly net income into Needs (50%), Wants (30%), and Savings/Debt (20%)',
				'Displays principal vs. interest bar, early amortization schedule, one-click copy, and TXT download',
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
					'name'           => 'How is monthly EMI calculated from loan amount, interest rate, and months?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'For a positive monthly interest rate r, EMI is P * r * (1 + r)^n / ((1 + r)^n - 1), where P is principal and n is total monthly installments; if interest rate is 0%, EMI is simply P / n.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does Extra Monthly Payment reduce total interest and payoff time?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Any extra monthly payment goes directly toward reducing the remaining principal balance, which lowers monthly interest accrual and shortens the loan payoff timeline.',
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
					'name'           => 'Are my loan or income figures stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All EMI, prepayment, and budget calculations run locally inside your browser with zero server upload.',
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
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-emi-wrap { padding: 20px 0 68px; } }
		.dnth-emi-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-emi-card { padding: 16px; border-radius: 20px; } }
		.dnth-emi-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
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
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
			line-height: 1.2;
		}
		.dnth-emi-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-emi-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-emi-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-emi-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Grid */
		.dnth-emi-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-emi-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-emi-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-emi-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-emi-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-emi-presets { display: flex; gap: 7px; flex-wrap: wrap; }
		.dnth-emi-chip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 12px;
			min-height: 35px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-emi-chip:hover,
		.dnth-emi-chip.is-active {
			border-color: #0284c7;
			color: #ffffff;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
		}

		.dnth-emi-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-emi-row-2 { grid-template-columns: 1fr; } }

		.dnth-emi-field {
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
		.dnth-emi-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-emi-input,
		.dnth-emi-select {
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
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-emi-input:focus, .dnth-emi-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-emi-hero-stat {
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			color: #ffffff;
			border-radius: 16px;
			padding: 15px 17px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			box-shadow: 0 10px 24px -6px rgba(15, 23, 42, 0.25);
		}
		.dnth-emi-hero-label {
			font-size: 11px;
			text-transform: uppercase;
			letter-spacing: 0.06em;
			color: #93c5fd;
			font-weight: 800;
			margin-bottom: 3px;
		}
		.dnth-emi-hero-val {
			font-size: 1.35rem;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			color: #ffffff;
		}
		.dnth-emi-hero-badge {
			font-size: 12px;
			color: #e0f2fe;
			background: rgba(255, 255, 255, 0.12);
			border: 1px solid rgba(255, 255, 255, 0.18);
			padding: 5px 10px;
			border-radius: 999px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* Principal vs Interest Bar */
		.dnth-emi-ratio-wrap { display: flex; flex-direction: column; gap: 5px; }
		.dnth-emi-ratio-labels {
			display: flex;
			justify-content: space-between;
			font-size: 11.5px;
			font-weight: 700;
			color: #475569;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-emi-ratio-bar {
			height: 9px;
			background: #fecaca;
			border-radius: 999px;
			overflow: hidden;
		}
		.dnth-emi-ratio-prin {
			height: 100%;
			width: 90%;
			background: #0284c7;
			transition: width 0.2s ease;
		}

		.dnth-emi-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-emi-out-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-emi-out-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-emi-out-actions { width: 100%; } }
		.dnth-emi-reset {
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
		.dnth-emi-reset:hover { border-color: #0f172a; color: #0f172a; }
		.dnth-emi-copy {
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
		@media (max-width: 480px) { .dnth-emi-reset, .dnth-emi-copy { flex: 1 1 auto; } }
		.dnth-emi-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-emi-copy.is-copied { background: #15803d; }

		.dnth-emi-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 8px 16px;
			display: flex;
			flex-direction: column;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.02);
		}
		.dnth-emi-rrow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			font-size: 13px;
			padding: 9px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-emi-rrow:last-child { border-bottom: none; }
		.dnth-emi-rrow span { color: #475569; font-weight: 600; }
		.dnth-emi-rrow strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			text-align: right;
		}

		/* Amortization Preview */
		.dnth-emi-sched-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 10px 14px;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11.5px;
			color: #334155;
			line-height: 1.55;
			max-height: 135px;
			overflow-y: auto;
		}

		/* SEO & FAQ */
		.dnth-emi-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-emi-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-emi-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-emi-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-emi-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-emi-seo-card p, .dnth-emi-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-emi-seo-card p { margin: 0 0 12px; }
		.dnth-emi-seo-card ol, .dnth-emi-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-emi-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-mbfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-mbfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-mbfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-mbfaq-item summary {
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
		@media (max-width: 600px) { .dnth-mbfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-mbfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-mbfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-mbfaq-q-icon {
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
		.dnth-mbfaq-item[open] .dnth-mbfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-mbfaq-chevron {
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
		.dnth-mbfaq-item[open] .dnth-mbfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-mbfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-mbfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-mbfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-mbfaq-cta-box {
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
		.dnth-mbfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-mbfaq-cta-btn {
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
		.dnth-mbfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Estimate monthly loan EMI, total interest, extra prepayment savings, and a 50/30/20 monthly budget split locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-emi-wrap">
		<div class="dnth-container">
			<div class="dnth-emi-card">
				<div class="dnth-emi-topbar">
					<div class="dnth-emi-pills">
						<span class="dnth-emi-pill"><?php esc_html_e( 'EMI & Budget Calc Pro', 'devnahian' ); ?></span>
						<span class="dnth-emi-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-emi-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-emi-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-emi-note"><?php esc_html_e( 'Loan EMI, prepayment savings & 50/30/20 budget split', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-emi-grid">
					<div class="dnth-emi-panel">
						<h2><?php esc_html_e( 'Loan & Income Inputs', 'devnahian' ); ?></h2>

						<div class="dnth-emi-presets" role="group" aria-label="<?php esc_attr_e( 'Tenure presets', 'devnahian' ); ?>">
							<button type="button" class="dnth-emi-chip" data-months="12">12m</button>
							<button type="button" class="dnth-emi-chip is-active" data-months="24">24m</button>
							<button type="button" class="dnth-emi-chip" data-months="36">36m</button>
							<button type="button" class="dnth-emi-chip" data-months="60">60m</button>
						</div>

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

						<div class="dnth-emi-row-2">
							<div class="dnth-emi-field">
								<label for="dnth-m-extra"><?php esc_html_e( 'Extra Monthly Payment (Optional)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-m-extra" class="dnth-emi-input" min="0" step="25" value="0" />
							</div>
							<div class="dnth-emi-field">
								<label for="dnth-m-currency"><?php esc_html_e( 'Currency Symbol', 'devnahian' ); ?></label>
								<select id="dnth-m-currency" class="dnth-emi-select">
									<option value="$" selected>$ (USD)</option>
									<option value="৳">৳ (BDT)</option>
									<option value="€">€ (EUR)</option>
									<option value="£">£ (GBP)</option>
								</select>
							</div>
						</div>
					</div>

					<div class="dnth-emi-panel">
						<div class="dnth-emi-out-head">
							<h2><?php esc_html_e( 'EMI & Budget Breakdown', 'devnahian' ); ?></h2>
							<div class="dnth-emi-out-actions">
								<button type="button" class="dnth-emi-copy" id="dnth-m-copy-btn">
									<span id="dnth-m-copy-label"><?php esc_html_e( 'Copy Summary', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-emi-reset" id="dnth-m-dl-btn"><?php esc_html_e( '.TXT', 'devnahian' ); ?></button>
								<button type="button" class="dnth-emi-reset" id="dnth-m-reset-btn"><?php esc_html_e( 'Reset', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-emi-hero-stat">
							<div>
								<div class="dnth-emi-hero-label"><?php esc_html_e( 'Monthly EMI', 'devnahian' ); ?></div>
								<div class="dnth-emi-hero-val" id="dnth-m-emi">$681.75</div>
							</div>
							<div class="dnth-emi-hero-badge" id="dnth-m-emi-share">21.3% of income</div>
						</div>

						<div class="dnth-emi-ratio-wrap">
							<div class="dnth-emi-ratio-labels">
								<span id="dnth-m-prin-pct">Principal: 91.7%</span>
								<span id="dnth-m-int-pct">Interest: 8.3%</span>
							</div>
							<div class="dnth-emi-ratio-bar">
								<div class="dnth-emi-ratio-prin" id="dnth-m-prin-bar"></div>
							</div>
						</div>

						<div class="dnth-emi-box">
							<div class="dnth-emi-rrow"><span><?php esc_html_e( 'Total Interest', 'devnahian' ); ?></span><strong id="dnth-m-int">$1,362.00</strong></div>
							<div class="dnth-emi-rrow"><span><?php esc_html_e( 'Total Repayment', 'devnahian' ); ?></span><strong id="dnth-m-tot">$16,362.00</strong></div>
							<div class="dnth-emi-rrow"><span><?php esc_html_e( 'Prepayment Savings', 'devnahian' ); ?></span><strong id="dnth-m-prepay">$0.00 (0m saved)</strong></div>
							<div class="dnth-emi-rrow"><span><?php esc_html_e( 'Needs (50%) / Wants (30%)', 'devnahian' ); ?></span><strong id="dnth-m-nw">$1,600 / $960</strong></div>
							<div class="dnth-emi-rrow"><span><?php esc_html_e( 'Savings / Debt (20%)', 'devnahian' ); ?></span><strong id="dnth-m-sav">$640.00</strong></div>
						</div>

						<div class="dnth-emi-sched-box" id="dnth-m-sched"></div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-emi-seo">
				<div class="dnth-emi-seo-grid">
					<div class="dnth-emi-seo-card">
						<h2><?php esc_html_e( 'How to Plan EMI & Monthly Budget', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Loan Principal, Rate & Tenure:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Input the loan amount, annual interest rate, and repayment term in months or pick a preset, plus optional extra monthly payments.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Add Monthly Net Income:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter monthly take-home pay to see a 50/30/20 budget split and EMI share.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Inspect Schedule, Copy or Download:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check principal vs. interest split and early months, then copy or download a .TXT summary.', 'devnahian' ); ?></li>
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
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'How does Extra Monthly Payment reduce total interest and payoff time?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-mbfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-mbfaq-answer">
								<p><?php esc_html_e( 'Extra payments go directly toward reducing principal, lowering future interest charges and helping you pay off the balance earlier.', 'devnahian' ); ?></p>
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
							<div class="dnth-mbfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom calculators, interactive tools, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-mbfaq-cta-box">
									<span class="dnth-mbfaq-cta-text"><?php esc_html_e( 'Need custom calculators or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-mbfaq-cta-btn">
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

			var tenureChips = document.querySelectorAll('.dnth-emi-chip');
			var pEl = document.getElementById('dnth-m-principal');
			var rEl = document.getElementById('dnth-m-rate');
			var nEl = document.getElementById('dnth-m-months');
			var incEl = document.getElementById('dnth-m-income');
			var extraEl = document.getElementById('dnth-m-extra');
			var currEl = document.getElementById('dnth-m-currency');

			var emiEl = document.getElementById('dnth-m-emi');
			var shareEl = document.getElementById('dnth-m-emi-share');
			var prinPctEl = document.getElementById('dnth-m-prin-pct');
			var intPctEl = document.getElementById('dnth-m-int-pct');
			var prinBarEl = document.getElementById('dnth-m-prin-bar');

			var intEl = document.getElementById('dnth-m-int');
			var totEl = document.getElementById('dnth-m-tot');
			var prepayEl = document.getElementById('dnth-m-prepay');
			var nwEl = document.getElementById('dnth-m-nw');
			var savEl = document.getElementById('dnth-m-sav');
			var schedEl = document.getElementById('dnth-m-sched');

			var resetBtn = document.getElementById('dnth-m-reset-btn');
			var dlBtn = document.getElementById('dnth-m-dl-btn');
			var copyBtn = document.getElementById('dnth-m-copy-btn');
			var copyLabel = document.getElementById('dnth-m-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-emi-faq details.dnth-mbfaq-item');

			var summaryStr = '';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function getSymbol() {
				return (currEl && currEl.value) ? currEl.value : '$';
			}

			function fmt(n, sym) {
				return sym + Number(n || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
			}

			function syncTenureChips(months) {
				tenureChips.forEach(function(chip) {
					var val = parseInt(chip.getAttribute('data-months') || '0', 10);
					chip.classList.toggle('is-active', val === months);
				});
			}

			function calcEmiAndBudget(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var sym = getSymbol();
				var P = Math.max(0, parseFloat(pEl ? pEl.value : 0) || 0);
				var annualRate = Math.max(0, parseFloat(rEl ? rEl.value : 0) || 0);
				var n = Math.max(1, parseInt(nEl ? nEl.value : 1, 10) || 1);
				var inc = Math.max(0, parseFloat(incEl ? incEl.value : 0) || 0);
				var extra = Math.max(0, parseFloat(extraEl ? extraEl.value : 0) || 0);

				syncTenureChips(n);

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

				var prinRatio = totalRepay > 0 ? Math.min(100, Math.max(0, (P / totalRepay) * 100)) : 100;
				var intRatio = (100 - prinRatio);

				if (prinPctEl) prinPctEl.textContent = 'Principal: ' + prinRatio.toFixed(1) + '%';
				if (intPctEl) intPctEl.textContent = 'Interest: ' + intRatio.toFixed(1) + '%';
				if (prinBarEl) prinBarEl.style.width = prinRatio.toFixed(1) + '%';

				// Simulate prepayment & early amortization rows
				var bal = P;
				var accelInterest = 0;
				var accelMonths = 0;
				var schedLines = [];

				for (var m = 1; m <= n && bal > 0.005; m++) {
					var interestPart = bal * r;
					var principalPart = Math.min(bal, (emi - interestPart) + extra);
					if (principalPart < 0) principalPart = 0;
					bal = Math.max(0, bal - principalPart);
					accelInterest += interestPart;
					accelMonths = m;

					if (m <= 6) {
						schedLines.push('M' + m + ': Prin ' + fmt(principalPart, sym) + ' | Int ' + fmt(interestPart, sym) + ' | Bal ' + fmt(bal, sym));
					}
				}

				var savedInt = Math.max(0, totalInterest - accelInterest);
				var savedMonths = Math.max(0, n - accelMonths);
				var prepayText = extra > 0
					? (fmt(savedInt, sym) + ' (' + savedMonths + 'm saved)')
					: (fmt(0, sym) + ' (0m saved)');

				var needs = inc * 0.5;
				var wants = inc * 0.3;
				var savings = inc * 0.2;
				var sharePct = inc > 0 ? ((emi / inc) * 100).toFixed(1) + '% of income' : '0.0% of income';

				if (emiEl) emiEl.textContent = fmt(emi, sym);
				if (shareEl) shareEl.textContent = sharePct;
				if (intEl) intEl.textContent = fmt(totalInterest, sym);
				if (totEl) totEl.textContent = fmt(totalRepay, sym);
				if (prepayEl) prepayEl.textContent = prepayText;
				if (nwEl) nwEl.textContent = fmt(needs, sym) + ' / ' + fmt(wants, sym);
				if (savEl) savEl.textContent = fmt(savings, sym);

				if (schedEl) {
					schedEl.innerHTML = schedLines.length
						? schedLines.map(function(ln) { return '<div>' + ln + '</div>'; }).join('')
						: '<div>Enter a loan principal above 0 to view schedule.</div>';
				}

				summaryStr = [
					'Monthly EMI: ' + fmt(emi, sym) + ' (' + sharePct + ')',
					'Principal vs Interest: ' + prinRatio.toFixed(1) + '% / ' + intRatio.toFixed(1) + '%',
					'Total Interest: ' + fmt(totalInterest, sym),
					'Total Repayment: ' + fmt(totalRepay, sym),
					'Extra Monthly Payment: ' + fmt(extra, sym) + ' -> Savings: ' + prepayText,
					'Monthly Budget (50/30/20): Needs ' + fmt(needs, sym) + ' | Wants ' + fmt(wants, sym) + ' | Savings/Debt ' + fmt(savings, sym),
					'',
					'Early Amortization (First 6 Months):',
					schedLines.join('\n')
				].join('\n');
			}

			tenureChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var val = parseInt(chip.getAttribute('data-months') || '24', 10);
					if (nEl) nEl.value = String(val);
					calcEmiAndBudget(true);
				});
			});

			[pEl, rEl, nEl, incEl, extraEl].forEach(function(el) {
				if (el) el.addEventListener('input', function() { calcEmiAndBudget(true); });
			});

			if (currEl) {
				currEl.addEventListener('change', function() { calcEmiAndBudget(true); });
			}

			if (resetBtn) {
				resetBtn.addEventListener('click', function() {
					if (pEl) pEl.value = '15000';
					if (rEl) rEl.value = '8.5';
					if (nEl) nEl.value = '24';
					if (incEl) incEl.value = '3200';
					if (extraEl) extraEl.value = '0';
					if (currEl) currEl.value = '$';
					calcEmiAndBudget(true);
				});
			}

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					if (!summaryStr) return;
					recordToolUsage();
					var blob = new Blob([summaryStr + '\n'], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'emi-budget-summary.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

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
						navigator.clipboard.writeText(summaryStr).then(done).catch(function() {
							var ta = document.createElement('textarea');
							ta.value = summaryStr;
							document.body.appendChild(ta);
							ta.select();
							try { document.execCommand('copy'); } catch (e) {}
							document.body.removeChild(ta);
							done();
						});
					} else {
						done();
					}
				});
			}

			calcEmiAndBudget(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();