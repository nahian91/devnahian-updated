<?php
/**
 * Template Name: Tool - WooCommerce Shipping & Volumetric Weight Calculator
 * Description: Client-side WooCommerce volumetric weight calculator, billable weight comparator, carrier divisor presets, currency selector, and free-shipping threshold progress/shortfall calculator with one-click copy, TXT download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'WooCommerce Shipping & Volumetric Weight Calculator', 'devnahian' );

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
				'Volumetric weight calculation from package dimensions and carrier divisor',
				'Comparison of actual dead weight vs. volumetric weight for billable shipping weight',
				'Free-shipping threshold shortfall, progress bar, and currency support',
				'One-click summary copy, TXT export, and zero server upload browser-only store calculator',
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
						'text'  => 'No. All shipping and threshold calculations run locally inside your browser with zero server upload.',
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
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-wcw-wrap { padding: 20px 0 68px; } }
		.dnth-wcw-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-wcw-card { padding: 16px; border-radius: 20px; } }
		.dnth-wcw-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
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
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
			line-height: 1.2;
		}
		.dnth-wcw-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-wcw-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wcw-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-wcw-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Presets Strip */
		.dnth-wcw-presets {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 12px 15px;
			margin-bottom: 20px;
		}
		.dnth-wcw-preset-group { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-wcw-plabel {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
		}
		.dnth-wcw-pchip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 6px 12px;
			min-height: 34px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-wcw-pchip:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		/* Grid */
		.dnth-wcw-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-wcw-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-wcw-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-wcw-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-wcw-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }

		.dnth-wcw-row-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
		.dnth-wcw-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 11px; }
		@media (max-width: 560px) {
			.dnth-wcw-row-3,
			.dnth-wcw-row-2 { grid-template-columns: 1fr; }
		}

		.dnth-wcw-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 11px 13px;
			min-width: 0;
		}
		.dnth-wcw-field label { font-size: 12px; font-weight: 800; color: #0f172a; }
		.dnth-wcw-input,
		.dnth-wcw-select {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 38px;
			padding: 0 11px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wcw-input:focus, .dnth-wcw-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-wcw-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-wcw-out-actions { display: inline-flex; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-wcw-out-actions { width: 100%; } }
		.dnth-wcw-sec-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 12px;
			min-height: 38px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-wcw-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-wcw-copy {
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
		}
		@media (max-width: 480px) { .dnth-wcw-sec-btn, .dnth-wcw-copy { flex: 1 1 auto; } }
		.dnth-wcw-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-wcw-copy.is-copied { background: #15803d; }

		.dnth-wcw-prog-wrap { display: flex; flex-direction: column; gap: 5px; }
		.dnth-wcw-prog-meta {
			display: flex;
			justify-content: space-between;
			font-size: 11.5px;
			font-weight: 700;
			color: #475569;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wcw-prog-track {
			height: 9px;
			background: #e2e8f0;
			border-radius: 999px;
			overflow: hidden;
		}
		.dnth-wcw-prog-fill {
			height: 100%;
			width: 75%;
			background: linear-gradient(90deg, #0284c7, #10b981);
			transition: width 0.2s ease;
		}

		.dnth-wcw-rows {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 10px 16px;
			display: flex;
			flex-direction: column;
		}
		.dnth-wcw-rrow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			font-size: 13px;
			padding: 9px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-wcw-rrow:last-child { border-bottom: none; }
		.dnth-wcw-rrow span { color: #475569; font-weight: 600; }
		.dnth-wcw-rrow strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			text-align: right;
		}

		/* SEO & FAQ */
		.dnth-wcw-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-wcw-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-wcw-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-wcw-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-wcw-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-wcw-seo-card p, .dnth-wcw-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-wcw-seo-card p { margin: 0 0 12px; }
		.dnth-wcw-seo-card ol, .dnth-wcw-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-wcw-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-wwfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-wwfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-wwfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-wwfaq-item summary {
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
		@media (max-width: 600px) { .dnth-wwfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-wwfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-wwfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-wwfaq-q-icon {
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
		.dnth-wwfaq-item[open] .dnth-wwfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-wwfaq-chevron {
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
		.dnth-wwfaq-item[open] .dnth-wwfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-wwfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-wwfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-wwfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-wwfaq-cta-box {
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
		.dnth-wwfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-wwfaq-cta-btn {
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
		.dnth-wwfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
						<span class="dnth-wcw-pill"><?php esc_html_e( 'Shipping & Weight Calc Pro', 'devnahian' ); ?></span>
						<span class="dnth-wcw-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-wcw-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-wcw-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-wcw-note"><?php esc_html_e( 'Volumetric weight, presets & free-shipping tracker', 'devnahian' ); ?></span>
				</div>

				<!-- Divisor Presets -->
				<div class="dnth-wcw-presets">
					<div class="dnth-wcw-preset-group" role="group" aria-label="<?php esc_attr_e( 'Carrier divisor presets', 'devnahian' ); ?>">
						<span class="dnth-wcw-plabel"><?php esc_html_e( 'Divisor:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-wcw-pchip" data-div="5000">5000 (Standard)</button>
						<button type="button" class="dnth-wcw-pchip" data-div="4000">4000 (Express/LTL)</button>
						<button type="button" class="dnth-wcw-pchip" data-div="6000">6000 (Regional)</button>
					</div>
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

						<div class="dnth-wcw-row-3">
							<div class="dnth-wcw-field">
								<label for="dnth-w-sub"><?php esc_html_e( 'Cart Subtotal', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-sub" class="dnth-wcw-input" min="0" step="0.01" value="75" />
							</div>
							<div class="dnth-wcw-field">
								<label for="dnth-w-free"><?php esc_html_e( 'Free Shipping Min', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-free" class="dnth-wcw-input" min="0" step="0.01" value="100" />
							</div>
							<div class="dnth-wcw-field">
								<label for="dnth-w-curr"><?php esc_html_e( 'Currency', 'devnahian' ); ?></label>
								<select id="dnth-w-curr" class="dnth-wcw-select">
									<option value="$" selected>$ (USD)</option>
									<option value="৳">৳ (BDT)</option>
									<option value="€">€ (EUR)</option>
									<option value="£">£ (GBP)</option>
								</select>
							</div>
						</div>
					</div>

					<div class="dnth-wcw-panel">
						<div class="dnth-wcw-out-head">
							<h2><?php esc_html_e( 'Weight & Threshold Summary', 'devnahian' ); ?></h2>
							<div class="dnth-wcw-out-actions">
								<button type="button" class="dnth-wcw-copy" id="dnth-w-copy-btn">
									<span id="dnth-w-copy-label"><?php esc_html_e( 'Copy Summary', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-wcw-sec-btn" id="dnth-w-dl-btn"><?php esc_html_e( '.TXT', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-wcw-prog-wrap">
							<div class="dnth-wcw-prog-meta">
								<span><?php esc_html_e( 'Free Shipping Progress', 'devnahian' ); ?></span>
								<span id="dnth-w-prog-pct">75%</span>
							</div>
							<div class="dnth-wcw-prog-track">
								<div class="dnth-wcw-prog-fill" id="dnth-w-prog-fill"></div>
							</div>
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
							<li><strong><?php esc_html_e( 'Enter Box Dimensions & Weight:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Input length, width, height, actual weight, and your carrier dimensional divisor or preset.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Free-Shipping Threshold:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter a sample cart subtotal and free-shipping minimum to see progress and shortfall.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Download & Verify Store Rules:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy or download the .TXT summary and double-check your WooCommerce shipping zone settings.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'No. All calculations happen locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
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

			var divChips = document.querySelectorAll('.dnth-wcw-pchip');
			var lEl = document.getElementById('dnth-w-l');
			var wEl = document.getElementById('dnth-w-w');
			var hEl = document.getElementById('dnth-w-h');
			var actEl = document.getElementById('dnth-w-actual');
			var divEl = document.getElementById('dnth-w-div');
			var subEl = document.getElementById('dnth-w-sub');
			var freeEl = document.getElementById('dnth-w-free');
			var currEl = document.getElementById('dnth-w-curr');

			var progPctEl = document.getElementById('dnth-w-prog-pct');
			var progFillEl = document.getElementById('dnth-w-prog-fill');
			var volEl = document.getElementById('dnth-w-vol');
			var billEl = document.getElementById('dnth-w-bill');
			var shipMsgEl = document.getElementById('dnth-w-ship-msg');

			var copyBtn = document.getElementById('dnth-w-copy-btn');
			var copyLabel = document.getElementById('dnth-w-copy-label');
			var dlBtn = document.getElementById('dnth-w-dl-btn');
			var faqDetails = document.querySelectorAll('#dnth-wcw-faq details.dnth-wwfaq-item');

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

			function getSym() {
				return (currEl && currEl.value) ? currEl.value : '$';
			}

			function fmtMoney(n, sym) {
				return sym + Number(n || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
			}

			function calcShipping(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var sym = getSym();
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
				var shipText = freeMin <= 0 ? 'No threshold set' : (rem <= 0 ? 'Free shipping unlocked' : ('Add ' + fmtMoney(rem, sym) + ' more'));

				var pct = freeMin > 0 ? Math.min(100, Math.round((sub / freeMin) * 100)) : 100;
				if (progPctEl) progPctEl.textContent = pct + '%';
				if (progFillEl) progFillEl.style.width = pct + '%';

				if (volEl) volEl.textContent = vol.toFixed(2) + ' kg';
				if (billEl) billEl.textContent = bill.toFixed(2) + ' kg';
				if (shipMsgEl) shipMsgEl.textContent = shipText;

				summaryStr = [
					'Dimensions: ' + l + ' x ' + w + ' x ' + h + ' cm (Divisor: ' + div + ')',
					'Actual Weight: ' + actual.toFixed(2) + ' kg',
					'Volumetric Weight: ' + vol.toFixed(2) + ' kg',
					'Billable Weight: ' + bill.toFixed(2) + ' kg',
					'Free Shipping Status: ' + shipText + ' (' + pct + '%)'
				].join('\n');
			}

			divChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var dv = chip.getAttribute('data-div') || '5000';
					if (divEl) divEl.value = dv;
					calcShipping(true);
				});
			});

			[lEl, wEl, hEl, actEl, divEl, subEl, freeEl].forEach(function(el) {
				if (el) el.addEventListener('input', function() { calcShipping(true); });
			});

			if (currEl) {
				currEl.addEventListener('change', function() { calcShipping(true); });
			}

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					if (!summaryStr) return;
					recordToolUsage();
					var blob = new Blob([summaryStr + '\n'], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'shipping-weight-summary.txt';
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

			calcShipping(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();