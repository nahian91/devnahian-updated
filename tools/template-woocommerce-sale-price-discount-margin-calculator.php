<?php
/**
 * Template Name: Tool - WooCommerce Sale Price, Discount & Margin Calculator
 * Description: Client-side WooCommerce sale price, discount savings, net profit, gross margin, markup, and break-even discount calculator with currency selector, discount presets, CSV export, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'WooCommerce Sale Price, Discount & Margin Calculator', 'devnahian' );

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
				'Calculates WooCommerce sale price, discount savings, and break-even discount limit',
				'Computes unit and batch profit, gross margin, and markup after product cost and payment fees',
				'Supports currency selection, discount presets, one-click summary copy, and CSV export',
				'Zero server upload browser-only store pricing calculator',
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
					'name'           => 'How is gross margin different from markup on a WooCommerce product?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Gross margin is profit divided by sale price (revenue), whereas markup is profit divided by cost price.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why include payment fee percentage when planning store sales?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Percentage transaction fees apply to the final charged sale price, so discounting too deeply can shrink your net margin faster than expected.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I export the calculated pricing numbers for a product sheet?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Use Copy Summary or Download .CSV to save the calculated pricing and margin figures.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my product prices or cost figures saved on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All pricing math runs locally in your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom WooCommerce pricing tools or store development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WooCommerce tools, bulk pricing workflows, or store engineering, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-wcs-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-wcs-wrap { padding: 20px 0 68px; } }
		.dnth-wcs-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-wcs-card { padding: 16px; border-radius: 20px; } }
		.dnth-wcs-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-wcs-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wcs-pill {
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
		.dnth-wcs-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-wcs-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wcs-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-wcs-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Presets Strip */
		.dnth-wcs-presets {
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
		.dnth-wcs-preset-group { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-wcs-plabel {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
		}
		.dnth-wcs-pchip {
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
		.dnth-wcs-pchip:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		/* Grid */
		.dnth-wcs-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-wcs-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-wcs-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-wcs-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-wcs-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }

		.dnth-wcs-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 11px; }
		@media (max-width: 560px) { .dnth-wcs-row-2 { grid-template-columns: 1fr; } }

		.dnth-wcs-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 11px 13px;
			min-width: 0;
		}
		.dnth-wcs-field label { font-size: 12px; font-weight: 800; color: #0f172a; }
		.dnth-wcs-input,
		.dnth-wcs-select {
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
		.dnth-wcs-input:focus, .dnth-wcs-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-wcs-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-wcs-btns { display: inline-flex; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-wcs-btns { width: 100%; } }
		.dnth-wcs-btn {
			padding: 8px 13px;
			min-height: 38px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-wcs-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-wcs-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-wcs-btn.is-dark {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(2, 132, 199, 0.22);
		}
		.dnth-wcs-btn.is-dark:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); border-color: #0f172a; color: #ffffff; }
		.dnth-wcs-btn.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }

		.dnth-wcs-rows {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 10px 16px;
			display: flex;
			flex-direction: column;
		}
		.dnth-wcs-rrow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			font-size: 13px;
			padding: 9px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-wcs-rrow:last-child { border-bottom: none; }
		.dnth-wcs-rrow span { color: #475569; font-weight: 600; }
		.dnth-wcs-rrow strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			text-align: right;
		}
		.dnth-wcs-rrow strong.is-loss { color: #b91c1c; }
		.dnth-wcs-rrow strong.is-gain { color: #047857; }

		/* SEO & FAQ */
		.dnth-wcs-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-wcs-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-wcs-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-wcs-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-wcs-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-wcs-seo-card p, .dnth-wcs-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-wcs-seo-card p { margin: 0 0 12px; }
		.dnth-wcs-seo-card ol, .dnth-wcs-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-wcs-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-wsfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-wsfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-wsfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-wsfaq-item summary {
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
		@media (max-width: 600px) { .dnth-wsfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-wsfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-wsfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-wsfaq-q-icon {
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
		.dnth-wsfaq-item[open] .dnth-wsfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-wsfaq-chevron {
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
		.dnth-wsfaq-item[open] .dnth-wsfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-wsfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-wsfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-wsfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-wsfaq-cta-box {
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
		.dnth-wsfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-wsfaq-cta-btn {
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
		.dnth-wsfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Calculate sale prices, discount amounts, net profit, gross margin, markup, and break-even discount limits locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-wcs-wrap">
		<div class="dnth-container">
			<div class="dnth-wcs-card">
				<div class="dnth-wcs-topbar">
					<div class="dnth-wcs-pills">
						<span class="dnth-wcs-pill"><?php esc_html_e( 'Store Pricing & Margin Pro', 'devnahian' ); ?></span>
						<span class="dnth-wcs-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-wcs-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-wcs-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-wcs-note"><?php esc_html_e( 'Includes unit & batch profit, markup & break-even discount', 'devnahian' ); ?></span>
				</div>

				<!-- Discount Presets Strip -->
				<div class="dnth-wcs-presets">
					<div class="dnth-wcs-preset-group" role="group" aria-label="<?php esc_attr_e( 'Discount presets', 'devnahian' ); ?>">
						<span class="dnth-wcs-plabel"><?php esc_html_e( 'Discount:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-wcs-pchip" data-disc="10">10% Off</button>
						<button type="button" class="dnth-wcs-pchip" data-disc="20">20% Off</button>
						<button type="button" class="dnth-wcs-pchip" data-disc="30">30% Off</button>
						<button type="button" class="dnth-wcs-pchip" data-disc="50">50% Off</button>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-wcs-grid">
					<div class="dnth-wcs-panel">
						<h2><?php esc_html_e( 'Product Cost & Sale Inputs', 'devnahian' ); ?></h2>

						<div class="dnth-wcs-row-2">
							<div class="dnth-wcs-field">
								<label for="dnth-s-reg"><?php esc_html_e( 'Regular Price', 'devnahian' ); ?></label>
								<input type="number" id="dnth-s-reg" class="dnth-wcs-input" min="0" step="0.01" value="80" />
							</div>
							<div class="dnth-wcs-field">
								<label for="dnth-s-disc"><?php esc_html_e( 'Discount (%)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-s-disc" class="dnth-wcs-input" min="0" max="95" step="0.5" value="20" />
							</div>
						</div>

						<div class="dnth-wcs-row-2">
							<div class="dnth-wcs-field">
								<label for="dnth-s-cost"><?php esc_html_e( 'Unit Cost', 'devnahian' ); ?></label>
								<input type="number" id="dnth-s-cost" class="dnth-wcs-input" min="0" step="0.01" value="35" />
							</div>
							<div class="dnth-wcs-field">
								<label for="dnth-s-fee"><?php esc_html_e( 'Payment Fee (%)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-s-fee" class="dnth-wcs-input" min="0" max="50" step="0.1" value="2.9" />
							</div>
						</div>

						<div class="dnth-wcs-row-2">
							<div class="dnth-wcs-field">
								<label for="dnth-s-qty"><?php esc_html_e( 'Estimated Quantity', 'devnahian' ); ?></label>
								<input type="number" id="dnth-s-qty" class="dnth-wcs-input" min="1" value="10" />
							</div>
							<div class="dnth-wcs-field">
								<label for="dnth-s-curr"><?php esc_html_e( 'Currency', 'devnahian' ); ?></label>
								<select id="dnth-s-curr" class="dnth-wcs-select">
									<option value="$" selected>$ (USD)</option>
									<option value="৳">৳ (BDT)</option>
									<option value="€">€ (EUR)</option>
									<option value="£">£ (GBP)</option>
								</select>
							</div>
						</div>
					</div>

					<div class="dnth-wcs-panel">
						<div class="dnth-wcs-out-head">
							<h2><?php esc_html_e( 'Pricing & Margin Breakdown', 'devnahian' ); ?></h2>
							<div class="dnth-wcs-btns">
								<button type="button" class="dnth-wcs-btn" id="dnth-s-dl-btn"><?php esc_html_e( 'Download .CSV', 'devnahian' ); ?></button>
								<button type="button" class="dnth-wcs-btn is-dark" id="dnth-s-copy-btn">
									<span id="dnth-s-copy-label"><?php esc_html_e( 'Copy Summary', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>

						<div class="dnth-wcs-rows">
							<div class="dnth-wcs-rrow">
								<span><?php esc_html_e( 'Sale Price per Unit', 'devnahian' ); ?></span>
								<strong id="dnth-s-sale-price">$64.00</strong>
							</div>
							<div class="dnth-wcs-rrow">
								<span><?php esc_html_e( 'Discount per Unit', 'devnahian' ); ?></span>
								<strong id="dnth-s-disc-amt">$16.00</strong>
							</div>
							<div class="dnth-wcs-rrow">
								<span><?php esc_html_e( 'Net Profit per Unit', 'devnahian' ); ?></span>
								<strong id="dnth-s-unit-profit" class="is-gain">$27.14</strong>
							</div>
							<div class="dnth-wcs-rrow">
								<span><?php esc_html_e( 'Gross Margin / Markup', 'devnahian' ); ?></span>
								<strong id="dnth-s-margin">42.4% / 77.6%</strong>
							</div>
							<div class="dnth-wcs-rrow">
								<span><?php esc_html_e( 'Max Break-Even Discount', 'devnahian' ); ?></span>
								<strong id="dnth-s-breakeven">54.9%</strong>
							</div>
							<div class="dnth-wcs-rrow">
								<span><?php esc_html_e( 'Total Batch Net Profit', 'devnahian' ); ?></span>
								<strong id="dnth-s-batch-profit" class="is-gain">$271.44</strong>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-wcs-seo">
				<div class="dnth-wcs-seo-grid">
					<div class="dnth-wcs-seo-card">
						<h2><?php esc_html_e( 'How to Check Sale Margins Before Running Promotions', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Regular Price & Discount:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Set your standard product price and proposed sale discount percentage or preset.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Add Product Cost, Fee & Quantity:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Include unit cost, transaction fee percentage, and expected order volume.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Review & Export Numbers:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check net profit per unit, gross margin, markup, break-even discount, and total batch profit, then copy or export CSV.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-wcs-seo-card">
						<h2><?php esc_html_e( 'Store Discounting Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Protect Minimum Margin Floors:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Verify that sale pricing still covers product cost, payment fees, and fulfillment.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Compare Unit vs. Batch Profit:', 'devnahian' ); ?></strong> <?php esc_html_e( 'A lower per-unit margin can still work if volume increases cleanly without extra overhead.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Regular Prices Consistent:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Ensure promotional pricing reflects genuine savings over normal store pricing.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-wcs-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-wsfaq-list" id="dnth-wcs-faq">
						<details class="dnth-wsfaq-item" open>
							<summary>
								<span class="dnth-wsfaq-q-left">
									<span class="dnth-wsfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
									</span>
									<span><?php esc_html_e( 'How is gross margin different from markup on a WooCommerce product?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wsfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wsfaq-answer">
								<p><?php esc_html_e( 'Gross margin is profit divided by sale price, whereas markup is profit divided by cost price.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wsfaq-item">
							<summary>
								<span class="dnth-wsfaq-q-left">
									<span class="dnth-wsfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
									</span>
									<span><?php esc_html_e( 'Why include payment fee percentage when planning store sales?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wsfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wsfaq-answer">
								<p><?php esc_html_e( 'Percentage fees apply to the charged sale price, so discounts reduce net profit faster than the headline discount percentage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wsfaq-item">
							<summary>
								<span class="dnth-wsfaq-q-left">
									<span class="dnth-wsfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I export the calculated pricing numbers for a product sheet?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wsfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wsfaq-answer">
								<p><?php esc_html_e( 'Yes. Copy the summary or download a .csv file with your calculated pricing metrics.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wsfaq-item">
							<summary>
								<span class="dnth-wsfaq-q-left">
									<span class="dnth-wsfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my product prices or cost figures saved on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wsfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wsfaq-answer">
								<p><?php esc_html_e( 'No. All calculations happen locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wsfaq-item">
							<summary>
								<span class="dnth-wsfaq-q-left">
									<span class="dnth-wsfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom WooCommerce pricing tools or store development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wsfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wsfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WooCommerce tools, bulk pricing workflows, or store engineering, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-wsfaq-cta-box">
									<span class="dnth-wsfaq-cta-text"><?php esc_html_e( 'Need custom WooCommerce tools or store engineering?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-wsfaq-cta-btn">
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

			var discChips = document.querySelectorAll('.dnth-wcs-pchip');
			var regEl = document.getElementById('dnth-s-reg');
			var discEl = document.getElementById('dnth-s-disc');
			var costEl = document.getElementById('dnth-s-cost');
			var feeEl = document.getElementById('dnth-s-fee');
			var qtyEl = document.getElementById('dnth-s-qty');
			var currEl = document.getElementById('dnth-s-curr');

			var salePriceEl = document.getElementById('dnth-s-sale-price');
			var discAmtEl = document.getElementById('dnth-s-disc-amt');
			var unitProfitEl = document.getElementById('dnth-s-unit-profit');
			var marginEl = document.getElementById('dnth-s-margin');
			var breakevenEl = document.getElementById('dnth-s-breakeven');
			var batchProfitEl = document.getElementById('dnth-s-batch-profit');

			var copyBtn = document.getElementById('dnth-s-copy-btn');
			var copyLabel = document.getElementById('dnth-s-copy-label');
			var dlBtn = document.getElementById('dnth-s-dl-btn');
			var faqDetails = document.querySelectorAll('#dnth-wcs-faq details.dnth-wsfaq-item');

			var latestData = null;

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
				var v = Number(n || 0);
				var neg = v < 0;
				return (neg ? '-' : '') + sym + Math.abs(v).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
			}

			function calcSaleMargin(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var sym = getSym();
				var reg = Math.max(0, parseFloat(regEl ? regEl.value : 0) || 0);
				var disc = Math.max(0, Math.min(99, parseFloat(discEl ? discEl.value : 0) || 0));
				var cost = Math.max(0, parseFloat(costEl ? costEl.value : 0) || 0);
				var fee = Math.max(0, Math.min(80, parseFloat(feeEl ? feeEl.value : 0) || 0));
				var qty = Math.max(1, parseInt(qtyEl ? qtyEl.value : 1, 10) || 1);

				var discAmt = reg * (disc / 100);
				var salePrice = Math.max(0, reg - discAmt);
				var feeCost = salePrice * (fee / 100);
				var unitProfit = salePrice - cost - feeCost;
				var marginPct = salePrice > 0 ? (unitProfit / salePrice) * 100 : 0;
				var markupPct = cost > 0 ? (unitProfit / cost) * 100 : 0;
				var batchProfit = unitProfit * qty;

				// Break-even sale price: P_be * (1 - fee/100) = cost
				var netFactor = 1 - (fee / 100);
				var breakEvenSale = (netFactor > 0) ? (cost / netFactor) : cost;
				var maxDiscountPct = (reg > 0) ? Math.max(0, (1 - (breakEvenSale / reg)) * 100) : 0;

				if (salePriceEl) salePriceEl.textContent = fmtMoney(salePrice, sym);
				if (discAmtEl) discAmtEl.textContent = fmtMoney(discAmt, sym);
				if (unitProfitEl) {
					unitProfitEl.textContent = fmtMoney(unitProfit, sym);
					unitProfitEl.classList.toggle('is-loss', unitProfit < 0);
					unitProfitEl.classList.toggle('is-gain', unitProfit >= 0);
				}
				if (marginEl) marginEl.textContent = marginPct.toFixed(1) + '% / ' + markupPct.toFixed(1) + '%';
				if (breakevenEl) breakevenEl.textContent = maxDiscountPct.toFixed(1) + '%';
				if (batchProfitEl) {
					batchProfitEl.textContent = fmtMoney(batchProfit, sym);
					batchProfitEl.classList.toggle('is-loss', batchProfit < 0);
					batchProfitEl.classList.toggle('is-gain', batchProfit >= 0);
				}

				latestData = {
					currency: sym,
					regular_price: reg.toFixed(2),
					discount_pct: disc.toFixed(1),
					sale_price: salePrice.toFixed(2),
					discount_amount: discAmt.toFixed(2),
					unit_cost: cost.toFixed(2),
					fee_pct: fee.toFixed(1),
					quantity: qty,
					unit_profit: unitProfit.toFixed(2),
					gross_margin_pct: marginPct.toFixed(1),
					markup_pct: markupPct.toFixed(1),
					max_breakeven_discount_pct: maxDiscountPct.toFixed(1),
					batch_profit: batchProfit.toFixed(2)
				};
			}

			discChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var dv = chip.getAttribute('data-disc') || '20';
					if (discEl) discEl.value = dv;
					calcSaleMargin(true);
				});
			});

			[regEl, discEl, costEl, feeEl, qtyEl].forEach(function(el) {
				if (el) el.addEventListener('input', function() { calcSaleMargin(true); });
			});

			if (currEl) {
				currEl.addEventListener('change', function() { calcSaleMargin(true); });
			}

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!latestData) return;
					recordToolUsage();
					var sym = latestData.currency;
					var txt = [
						'Sale Price per Unit: ' + sym + latestData.sale_price,
						'Discount per Unit: ' + sym + latestData.discount_amount + ' (' + latestData.discount_pct + '%)',
						'Net Profit per Unit: ' + sym + latestData.unit_profit,
						'Gross Margin / Markup: ' + latestData.gross_margin_pct + '% / ' + latestData.markup_pct + '%',
						'Max Break-Even Discount: ' + latestData.max_breakeven_discount_pct + '%',
						'Total Batch Net Profit (' + latestData.quantity + ' units): ' + sym + latestData.batch_profit
					].join('\n');
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Summary';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(txt).then(done).catch(function() {
							var ta = document.createElement('textarea');
							ta.value = txt;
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

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					if (!latestData) return;
					recordToolUsage();
					var headers = Object.keys(latestData).join(',');
					var vals = Object.keys(latestData).map(function(k) { return '"' + String(latestData[k]).replace(/"/g, '""') + '"'; }).join(',');
					var blob = new Blob([headers + '\n' + vals + '\n'], { type: 'text/csv;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'woo-sale-margin-summary.csv';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			calcSaleMargin(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();