<?php
/**
 * Template Name: Tool - WooCommerce Shipping & Volumetric Weight Calculator
 * Description: Client-side WooCommerce volumetric weight calculator, billable weight comparator, and free-shipping threshold shortfall calculator with live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_wcw_slug   = 'woo_shipping_vol_weight_calc';
$dnth_wcw_option = 'dnth_tool_usage_' . $dnth_wcw_slug;
$dnth_wcw_base   = 2510;

if ( false === get_option( $dnth_wcw_option ) ) {
	add_option( $dnth_wcw_option, $dnth_wcw_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_wcw_usage'] ) && '1' === $_POST['dnth_bump_wcw_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_wcw_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_wcw_option, $dnth_wcw_base );
		if ( $current < $dnth_wcw_base ) {
			$current = $dnth_wcw_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_wcw_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'WooCommerce Shipping & Volumetric Weight Calculator', 'devnahian' );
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
$server_wcw_count = max( $dnth_wcw_base, (int) get_option( $dnth_wcw_option, $dnth_wcw_base ) );
$wcw_usage_nonce  = wp_create_nonce( 'dnth_wcw_usage_nonce' );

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
				'Volumetric weight calculation from package dimensions and carrier divisor',
				'Comparison of actual dead weight vs. volumetric weight for billable shipping weight',
				'Free-shipping threshold shortfall and progress calculation',
				'One-click summary copy with zero server upload browser-only store calculator',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'What is volumetric weight and why do carriers use it?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Volumetric weight estimates how much space a parcel occupies relative to its actual weight, calculated as (Length x Width x Height) divided by a carrier dimensional divisor.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How is billable shipping weight determined?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Carriers typically charge based on whichever is greater between the actual physical weight and the volumetric weight.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does the free-shipping shortfall calculator help store owners?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It shows how much more cart subtotal is needed to reach your free-shipping threshold so you can verify rule settings and order incentives.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my package dimensions or order totals saved on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All shipping and threshold calculations run locally inside your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom WooCommerce shipping logic or store development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom shipping rules, WooCommerce checkout adjustments, or store development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-wcw-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-wcw-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-wcw-card {
				padding: 18px;
			}
		}
		.dnth-wcw-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-wcw-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wcw-pill {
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
		.dnth-wcw-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-wcw-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-wcw-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-wcw-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-wcw-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-wcw-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-wcw-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wcw-row-3 {
			display: grid;
			grid-template-columns: repeat(3, 1fr);
			gap: 10px;
		}
		.dnth-wcw-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-wcw-row-3,
			.dnth-wcw-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-wcw-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 12px 14px;
		}
		.dnth-wcw-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wcw-input {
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
		.dnth-wcw-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-wcw-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-wcw-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-wcw-copy:hover {
			background: #0284c7;
		}
		.dnth-wcw-copy.is-copied {
			background: #15803d;
		}
		.dnth-wcw-rows {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
			display: flex;
			flex-direction: column;
			gap: 8px;
		}
		.dnth-wcw-rrow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			font-size: 13px;
			padding: 6px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-wcw-rrow:last-child {
			border-bottom: none;
		}
		.dnth-wcw-rrow span {
			color: #475569;
			font-weight: 600;
		}
		.dnth-wcw-rrow strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* SEO & FAQ */
		.dnth-wcw-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-wcw-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-wcw-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-wcw-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wcw-seo-card p,
		.dnth-wcw-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-wcw-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-wcw-seo-card ol,
		.dnth-wcw-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-wcw-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-wwfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-wwfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-wwfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-wwfaq-item summary {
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
		.dnth-wwfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-wwfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-wwfaq-q-icon {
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
		.dnth-wwfaq-item[open] .dnth-wwfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-wwfaq-chevron {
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
		.dnth-wwfaq-item[open] .dnth-wwfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-wwfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-wwfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-wwfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-wwfaq-cta-box {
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
		.dnth-wwfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-wwfaq-cta-btn {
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
		.dnth-wwfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Calculate volumetric weight, billable shipping weight, and free-shipping cart shortfall locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-wcw-wrap">
		<div class="dnth-container">
			<div class="dnth-wcw-card">
				<div class="dnth-wcw-topbar">
					<div class="dnth-wcw-pills">
						<span class="dnth-wcw-pill"><?php esc_html_e( 'Shipping & Weight Calc', 'devnahian' ); ?></span>
						<span class="dnth-wcw-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-wcw-pill is-green" title="<?php esc_attr_e( 'Total shipping calculations copied', 'devnahian' ); ?>">
							<span class="dnth-wcw-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-wcw-usage-num"><?php echo esc_html( number_format_i18n( $server_wcw_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-wcw-note"><?php esc_html_e( 'Volumetric weight & free-shipping helper', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-wcw-grid">
					<div class="dnth-wcw-panel">
						<h2><?php esc_html_e( 'Package & Cart Inputs', 'devnahian' ); ?></h2>

						<div class="dnth-wcw-row-3">
							<div class="dnth-wcw-field">
								<label for="dnth-w-l"><?php esc_html_e( 'Length (cm)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-l" class="dnth-wcw-input" min="1" value="40" />
							</div>
							<div class="dnth-wcw-field">
								<label for="dnth-w-w"><?php esc_html_e( 'Width (cm)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-w" class="dnth-wcw-input" min="1" value="30" />
							</div>
							<div class="dnth-wcw-field">
								<label for="dnth-w-h"><?php esc_html_e( 'Height (cm)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-h" class="dnth-wcw-input" min="1" value="20" />
							</div>
						</div>

						<div class="dnth-wcw-row-2">
							<div class="dnth-wcw-field">
								<label for="dnth-w-actual"><?php esc_html_e( 'Actual Weight (kg)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-actual" class="dnth-wcw-input" min="0" step="0.01" value="2.5" />
							</div>
							<div class="dnth-wcw-field">
								<label for="dnth-w-div"><?php esc_html_e( 'Volumetric Divisor', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-div" class="dnth-wcw-input" min="1" value="5000" />
							</div>
						</div>

						<div class="dnth-wcw-row-2">
							<div class="dnth-wcw-field">
								<label for="dnth-w-sub"><?php esc_html_e( 'Current Cart Subtotal', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-sub" class="dnth-wcw-input" min="0" step="0.01" value="75" />
							</div>
							<div class="dnth-wcw-field">
								<label for="dnth-w-free"><?php esc_html_e( 'Free Shipping Threshold', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-free" class="dnth-wcw-input" min="0" step="0.01" value="100" />
							</div>
						</div>
					</div>

					<div class="dnth-wcw-panel">
						<div class="dnth-wcw-out-head">
							<h2><?php esc_html_e( 'Weight & Threshold Summary', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-wcw-copy" id="dnth-w-copy-btn">
								<span id="dnth-w-copy-label"><?php esc_html_e( 'Copy Summary', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-wcw-rows">
							<div class="dnth-wcw-rrow">
								<span><?php esc_html_e( 'Volumetric Weight', 'devnahian' ); ?></span>
								<strong id="dnth-w-vol">4.80 kg</strong>
							</div>
							<div class="dnth-wcw-rrow">
								<span><?php esc_html_e( 'Billable Weight', 'devnahian' ); ?></span>
								<strong id="dnth-w-bill">4.80 kg</strong>
							</div>
							<div class="dnth-wcw-rrow">
								<span><?php esc_html_e( 'Free Shipping Status', 'devnahian' ); ?></span>
								<strong id="dnth-w-ship-msg">Add $25.00 more</strong>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-wcw-seo">
				<div class="dnth-wcw-seo-grid">
					<div class="dnth-wcw-seo-card">
						<h2><?php esc_html_e( 'How to Estimate Parcel & Shipping Thresholds', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Box Dimensions & Weight:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Input length, width, height, actual weight, and your carrier dimensional divisor.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Free-Shipping Threshold:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter a sample cart subtotal and free-shipping minimum to see how much more is needed.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy & Verify Store Rules:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the summary and double-check your WooCommerce shipping zone settings.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-wcw-seo-card">
						<h2><?php esc_html_e( 'Packaging & Shipping Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Avoid Oversized Boxes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Excess empty box space raises volumetric weight even for lightweight products.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Confirm Carrier Divisor:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Different couriers or service tiers may use different dimensional divisors.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Align Threshold With Margins:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Set free-shipping minimums where average order profit supports the shipping cost.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-wcw-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-wwfaq-list" id="dnth-wcw-faq">
						<details class="dnth-wwfaq-item" open>
							<summary>
								<span class="dnth-wwfaq-q-left">
									<span class="dnth-wwfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
									</span>
									<span><?php esc_html_e( 'What is volumetric weight and why do carriers use it?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wwfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wwfaq-answer">
								<p><?php esc_html_e( 'Volumetric weight reflects package volume divided by a carrier divisor so bulky light boxes are priced fairly.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wwfaq-item">
							<summary>
								<span class="dnth-wwfaq-q-left">
									<span class="dnth-wwfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
									</span>
									<span><?php esc_html_e( 'How is billable shipping weight determined?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wwfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wwfaq-answer">
								<p><?php esc_html_e( 'It is typically the greater of actual weight and volumetric weight.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wwfaq-item">
							<summary>
								<span class="dnth-wwfaq-q-left">
									<span class="dnth-wwfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the free-shipping shortfall calculator help store owners?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wwfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wwfaq-answer">
								<p><?php esc_html_e( 'It shows how much more subtotal is needed to reach your free-shipping rule.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wwfaq-item">
							<summary>
								<span class="dnth-wwfaq-q-left">
									<span class="dnth-wwfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my package dimensions or order totals saved on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wwfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wwfaq-answer">
								<p><?php esc_html_e( 'No. All calculations happen locally inside your browser.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wwfaq-item">
							<summary>
								<span class="dnth-wwfaq-q-left">
									<span class="dnth-wwfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom WooCommerce shipping logic or store development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wwfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wwfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom shipping rules, WooCommerce checkout adjustments, or store development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-wwfaq-cta-box">
									<span class="dnth-wwfaq-cta-text"><?php esc_html_e( 'Need custom WooCommerce shipping or store development?', 'devnahian' ); ?></span>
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
			var lEl = document.getElementById('dnth-w-l');
			var wEl = document.getElementById('dnth-w-w');
			var hEl = document.getElementById('dnth-w-h');
			var actEl = document.getElementById('dnth-w-actual');
			var divEl = document.getElementById('dnth-w-div');
			var subEl = document.getElementById('dnth-w-sub');
			var freeEl = document.getElementById('dnth-w-free');

			var volEl = document.getElementById('dnth-w-vol');
			var billEl = document.getElementById('dnth-w-bill');
			var shipMsgEl = document.getElementById('dnth-w-ship-msg');

			var copyBtn = document.getElementById('dnth-w-copy-btn');
			var copyLabel = document.getElementById('dnth-w-copy-label');
			var usageNumEl = document.getElementById('dnth-wcw-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-wcw-faq details.dnth-wwfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $wcw_usage_nonce ); ?>;
			var summaryStr = '';

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_wcw_usage', '1');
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

			function calcShipping() {
				var l = Math.max(0, parseFloat(lEl ? lEl.value : 0) || 0);
				var w = Math.max(0, parseFloat(wEl ? wEl.value : 0) || 0);
				var h = Math.max(0, parseFloat(hEl ? hEl.value : 0) || 0);
				var actual = Math.max(0, parseFloat(actEl ? actEl.value : 0) || 0);
				var div = Math.max(1, parseFloat(divEl ? divEl.value : 5000) || 5000);
				var sub = Math.max(0, parseFloat(subEl ? subEl.value : 0) || 0);
				var freeMin = Math.max(0, parseFloat(freeEl ? freeEl.value : 0) || 0);

				var vol = (l * w * h) / div;
				var bill = Math.max(actual, vol);
				var rem = Math.max(0, freeMin - sub);
				var shipText = rem <= 0 ? 'Free shipping unlocked' : ('Add $' + rem.toFixed(2) + ' more');

				if (volEl) volEl.textContent = vol.toFixed(2) + ' kg';
				if (billEl) billEl.textContent = bill.toFixed(2) + ' kg';
				if (shipMsgEl) shipMsgEl.textContent = shipText;

				summaryStr = [
					'Volumetric Weight: ' + vol.toFixed(2) + ' kg',
					'Billable Weight: ' + bill.toFixed(2) + ' kg',
					'Free Shipping Status: ' + shipText
				].join('\n');
			}

			[lEl, wEl, hEl, actEl, divEl, subEl, freeEl].forEach(function(el) {
				if (el) el.addEventListener('input', calcShipping);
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

			calcShipping();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();