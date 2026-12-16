<?php
/**
 * Template Name: Tool - WooCommerce Cart & Checkout Snippet Generator
 * Description: Client-side WooCommerce functions.php snippet generator for checkout button label customization, free-shipping progress notice, optional phone/company/address-2 fields, and order button text with presets, local auto-save, one-click copy, .PHP download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'WooCommerce Cart & Checkout Snippet Generator', 'devnahian' );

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
			'description'         => 'Free online WooCommerce Cart & Checkout Snippet Generator. Generate clean WooCommerce PHP code for place-order button labels, cart free-shipping threshold notices, and optional billing fields with presets, local auto-save, one-click copy, and .PHP download locally in your browser.',
			'applicationCategory' => 'DeveloperApplication',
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
				'WooCommerce place-order button label customization snippet',
				'Cart free-shipping threshold notice snippet builder',
				'Optional billing phone, company, and address-2 field toggles for checkout',
				'Presets, local auto-save, one-click copy, and .PHP snippet download with zero server upload',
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
					'name'           => 'Where should I paste these WooCommerce snippets?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Add the code to a child theme functions.php file or a custom code plugin while WooCommerce is active.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Will these snippets work with WooCommerce blocks and classic shortcodes?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Classic shortcode cart and checkout hooks (such as woocommerce_order_button_text and woocommerce_checkout_fields) apply directly to classic templates; if you use Cart/Checkout blocks, test on staging as block checkout uses different extension points.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does making billing phone or company optional remove checkout errors?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Setting required => false on those fields removes mandatory validation for them, though always test checkout end-to-end with your payment gateways.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my store values or snippet settings sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Snippet code is generated and auto-saved locally in your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom WooCommerce checkout or store development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WooCommerce workflows, checkout tuning, or store performance optimization, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-wcc-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(124, 58, 237, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-wcc-wrap { padding: 20px 0 68px; } }
		.dnth-wcc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-wcc-card { padding: 16px; border-radius: 20px; } }
		.dnth-wcc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-wcc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wcc-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f5f3ff;
			border: 1px solid #ddd6fe;
			color: #5b21b6;
			line-height: 1.2;
		}
		.dnth-wcc-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-wcc-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wcc-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-wcc-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Presets Strip */
		.dnth-wcc-presets {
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
		.dnth-wcc-preset-group { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-wcc-plabel {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
		}
		.dnth-wcc-pchip {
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
		.dnth-wcc-pchip:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		/* Grid */
		.dnth-wcc-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-wcc-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-wcc-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-wcc-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-wcc-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }

		.dnth-wcc-checks {
			display: flex;
			flex-direction: column;
			gap: 9px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 13px 15px;
		}
		.dnth-wcc-check {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			font-size: 12.8px;
			line-height: 1.45;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
		}
		.dnth-wcc-check input {
			margin-top: 2px;
			accent-color: #0284c7;
			width: 16px;
			height: 16px;
			flex-shrink: 0;
			cursor: pointer;
		}

		.dnth-wcc-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 11px; }
		@media (max-width: 560px) { .dnth-wcc-row-2 { grid-template-columns: 1fr; } }

		.dnth-wcc-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 11px 13px;
			min-width: 0;
		}
		.dnth-wcc-field label { font-size: 12px; font-weight: 800; color: #0f172a; }
		.dnth-wcc-input {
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
		.dnth-wcc-input:focus, .dnth-wcc-code:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		/* Output */
		.dnth-wcc-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-wcc-btns { display: inline-flex; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-wcc-btns { width: 100%; } }
		.dnth-wcc-copy {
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
		@media (max-width: 480px) { .dnth-wcc-copy, .dnth-wcc-dl { flex: 1 1 auto; text-align: center; } }
		.dnth-wcc-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-wcc-copy.is-copied { background: #15803d; }
		.dnth-wcc-dl {
			padding: 8px 13px;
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
		.dnth-wcc-dl:hover { border-color: #0284c7; color: #0284c7; background: #f0f9ff; }

		.dnth-wcc-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 410px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.62;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-wcc-code { min-height: 300px; padding: 13px; font-size: 12px; } }
		.dnth-wcc-code:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		.dnth-wcc-foot {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
		}
		.dnth-wcc-badge {
			padding: 3px 10px;
			border-radius: 999px;
			background: #ede9fe;
			color: #5b21b6;
			font-size: 11.5px;
			font-weight: 800;
		}

		/* SEO & FAQ */
		.dnth-wcc-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-wcc-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-wcc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-wcc-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-wcc-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-wcc-seo-card p, .dnth-wcc-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-wcc-seo-card p { margin: 0 0 12px; }
		.dnth-wcc-seo-card ol, .dnth-wcc-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-wcc-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-wcfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-wcfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-wcfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-wcfaq-item summary {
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
		@media (max-width: 600px) { .dnth-wcfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-wcfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-wcfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-wcfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #f5f3ff;
			color: #5b21b6;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-wcfaq-item[open] .dnth-wcfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-wcfaq-chevron {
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
		.dnth-wcfaq-item[open] .dnth-wcfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-wcfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-wcfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-wcfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-wcfaq-cta-box {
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
		.dnth-wcfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-wcfaq-cta-btn {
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
		.dnth-wcfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Generate clean WooCommerce PHP snippets for order button text, cart shipping reminders, and optional checkout fields locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-wcc-wrap">
		<div class="dnth-container">
			<div class="dnth-wcc-card">
				<div class="dnth-wcc-topbar">
					<div class="dnth-wcc-pills">
						<span class="dnth-wcc-pill"><?php esc_html_e( 'WooCommerce Hooks Pro', 'devnahian' ); ?></span>
						<span class="dnth-wcc-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-wcc-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-wcc-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-wcc-note"><?php esc_html_e( 'Order button, shipping bar, fields & auto-save', 'devnahian' ); ?></span>
				</div>

				<!-- Presets Strip -->
				<div class="dnth-wcc-presets">
					<div class="dnth-wcc-preset-group" role="group" aria-label="<?php esc_attr_e( 'Checkout presets', 'devnahian' ); ?>">
						<span class="dnth-wcc-plabel"><?php esc_html_e( 'Presets:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-wcc-pchip" data-ccpreset="all"><?php esc_html_e( 'All Enabled', 'devnahian' ); ?></button>
						<button type="button" class="dnth-wcc-pchip" data-ccpreset="lean"><?php esc_html_e( 'Lean Checkout', 'devnahian' ); ?></button>
						<button type="button" class="dnth-wcc-pchip" data-ccpreset="none"><?php esc_html_e( 'Uncheck All', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-wcc-grid">
					<div class="dnth-wcc-panel">
						<h2><?php esc_html_e( 'Configure Cart & Checkout Tweaks', 'devnahian' ); ?></h2>

						<div class="dnth-wcc-checks">
							<label class="dnth-wcc-check">
								<input type="checkbox" id="dnth-wc-btn-chk" checked />
								<span><?php esc_html_e( 'Customize Place Order button label (woocommerce_order_button_text)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wcc-check">
								<input type="checkbox" id="dnth-wc-ship-chk" checked />
								<span><?php esc_html_e( 'Show free-shipping threshold notice on cart page (woocommerce_before_cart)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wcc-check">
								<input type="checkbox" id="dnth-wc-opt-fields-chk" />
								<span><?php esc_html_e( 'Make billing phone and company fields optional on checkout', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wcc-check">
								<input type="checkbox" id="dnth-wc-opt-addr2-chk" />
								<span><?php esc_html_e( 'Make billing address line 2 (apartment/suite) optional on checkout', 'devnahian' ); ?></span>
							</label>
						</div>

						<div class="dnth-wcc-row-2">
							<div class="dnth-wcc-field">
								<label for="dnth-wc-btn-txt"><?php esc_html_e( 'Order Button Text', 'devnahian' ); ?></label>
								<input type="text" id="dnth-wc-btn-txt" class="dnth-wcc-input" value="Complete Order" />
							</div>
							<div class="dnth-wcc-field">
								<label for="dnth-wc-min-amt"><?php esc_html_e( 'Free Shipping Threshold', 'devnahian' ); ?></label>
								<input type="number" id="dnth-wc-min-amt" class="dnth-wcc-input" min="1" value="100" />
							</div>
						</div>
					</div>

					<div class="dnth-wcc-panel">
						<div class="dnth-wcc-out-head">
							<h2><?php esc_html_e( 'Generated WooCommerce PHP', 'devnahian' ); ?></h2>
							<div class="dnth-wcc-btns">
								<button type="button" class="dnth-wcc-copy" id="dnth-wc-copy-btn">
									<span id="dnth-wc-copy-label"><?php esc_html_e( 'Copy PHP', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-wcc-dl" id="dnth-wc-dl-btn"><?php esc_html_e( 'Download .PHP', 'devnahian' ); ?></button>
							</div>
						</div>

						<textarea id="dnth-wc-output" class="dnth-wcc-code" aria-label="<?php esc_attr_e( 'Generated WooCommerce PHP snippet', 'devnahian' ); ?>"></textarea>

						<div class="dnth-wcc-foot">
							<span id="dnth-wc-stats">0 hooks selected</span>
							<span class="dnth-wcc-badge">WooCommerce Ready</span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-wcc-seo">
				<div class="dnth-wcc-seo-grid">
					<div class="dnth-wcc-seo-card">
						<h2><?php esc_html_e( 'How to Apply WooCommerce Snippets Safely', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Select Cart & Checkout Adjustments:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Toggle the button text, cart shipping reminder, or optional checkout fields and set your values or pick a preset.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Add to Child Theme or Snippet Plugin:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Paste or download into a child theme functions.php or a custom site plugin so updates do not erase your rules.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Cart & Checkout Flow:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check the cart reminder and checkout form fields in a browser session before announcing changes.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-wcc-seo-card">
						<h2><?php esc_html_e( 'Checkout & Cart UX Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Checkout Fields Lean:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Removing unnecessary required fields reduces friction on mobile checkouts.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Surface Shipping Rules Early:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Clear threshold messages on the cart page help shoppers see how shipping is calculated.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Copy Clear & Direct:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Short button labels that match the action—such as Complete Order—set clear expectations.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-wcc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-wcfaq-list" id="dnth-wc-faq">
						<details class="dnth-wcfaq-item" open>
							<summary>
								<span class="dnth-wcfaq-q-left">
									<span class="dnth-wcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Where should I paste these WooCommerce snippets?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wcfaq-answer">
								<p><?php esc_html_e( 'Add the PHP to a child theme functions.php or a custom site plugin while WooCommerce is active.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wcfaq-item">
							<summary>
								<span class="dnth-wcfaq-q-left">
									<span class="dnth-wcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
									</span>
									<span><?php esc_html_e( 'Will these snippets work with WooCommerce blocks and classic shortcodes?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wcfaq-answer">
								<p><?php esc_html_e( 'These hooks target classic shortcode cart and checkout templates; test on staging if you use WooCommerce block checkout.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wcfaq-item">
							<summary>
								<span class="dnth-wcfaq-q-left">
									<span class="dnth-wcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'Does making billing phone or company optional remove checkout errors?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wcfaq-answer">
								<p><?php esc_html_e( 'Marking those fields not required prevents mandatory validation errors on them, though always test checkout end-to-end.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wcfaq-item">
							<summary>
								<span class="dnth-wcfaq-q-left">
									<span class="dnth-wcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my store values or snippet settings sent to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wcfaq-answer">
								<p><?php esc_html_e( 'No. Snippets are generated and auto-saved locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wcfaq-item">
							<summary>
								<span class="dnth-wcfaq-q-left">
									<span class="dnth-wcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom WooCommerce checkout or store development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wcfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WooCommerce workflows, checkout tuning, or store performance optimization, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-wcfaq-cta-box">
									<span class="dnth-wcfaq-cta-text"><?php esc_html_e( 'Need custom WooCommerce tuning or store development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-wcfaq-cta-btn">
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

			var presetChips = document.querySelectorAll('.dnth-wcc-pchip');
			var btnChk = document.getElementById('dnth-wc-btn-chk');
			var shipChk = document.getElementById('dnth-wc-ship-chk');
			var optFieldsChk = document.getElementById('dnth-wc-opt-fields-chk');
			var optAddr2Chk = document.getElementById('dnth-wc-opt-addr2-chk');
			var btnTxtEl = document.getElementById('dnth-wc-btn-txt');
			var minAmtEl = document.getElementById('dnth-wc-min-amt');

			var outEl = document.getElementById('dnth-wc-output');
			var copyBtn = document.getElementById('dnth-wc-copy-btn');
			var copyLabel = document.getElementById('dnth-wc-copy-label');
			var dlBtn = document.getElementById('dnth-wc-dl-btn');
			var statsEl = document.getElementById('dnth-wc-stats');
			var faqDetails = document.querySelectorAll('#dnth-wc-faq details.dnth-wcfaq-item');

			var draftKey = 'dnth_woo_cart_checkout_v1';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function escPhpSingle(s) {
				return String(s || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
			}

			function saveLocalState() {
				try {
					localStorage.setItem(draftKey, JSON.stringify({
						btnChk: !!(btnChk && btnChk.checked),
						shipChk: !!(shipChk && shipChk.checked),
						optFields: !!(optFieldsChk && optFieldsChk.checked),
						optAddr2: !!(optAddr2Chk && optAddr2Chk.checked),
						btnTxt: btnTxtEl ? btnTxtEl.value : 'Complete Order',
						minAmt: minAmtEl ? minAmtEl.value : '100'
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(draftKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (btnChk && typeof st.btnChk === 'boolean') btnChk.checked = st.btnChk;
					if (shipChk && typeof st.shipChk === 'boolean') shipChk.checked = st.shipChk;
					if (optFieldsChk && typeof st.optFields === 'boolean') optFieldsChk.checked = st.optFields;
					if (optAddr2Chk && typeof st.optAddr2 === 'boolean') optAddr2Chk.checked = st.optAddr2;
					if (btnTxtEl && typeof st.btnTxt === 'string') btnTxtEl.value = st.btnTxt;
					if (minAmtEl && typeof st.minAmt === 'string') minAmtEl.value = st.minAmt;
				} catch (e) {}
			}

			function buildWooPhp(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var blocks = ['<?php'];
				var count = 0;

				if (btnChk && btnChk.checked) {
					count++;
					var labelVal = escPhpSingle((btnTxtEl ? btnTxtEl.value.trim() : '') || 'Complete Order');
					blocks.push([
						'// Customize WooCommerce Place Order button text',
						"add_filter( 'woocommerce_order_button_text', function() {",
						"  return '" + labelVal + "';",
						'} );'
					].join('\n'));
				}

				if (shipChk && shipChk.checked) {
					count++;
					var threshold = Math.max(1, parseFloat(minAmtEl ? minAmtEl.value : 100) || 100);
					blocks.push([
						'// Display free-shipping threshold notice on cart',
						"add_action( 'woocommerce_before_cart', function() {",
						'  if ( ! WC()->cart ) { return; }',
						'  $minimum   = ' + threshold + ';',
						'  $subtotal  = (float) WC()->cart->get_subtotal();',
						'  if ( $subtotal < $minimum ) {',
						'    $remaining = wc_price( $minimum - $subtotal );',
						"    wc_print_notice( sprintf( 'Add %s more to qualify for free shipping.', \$remaining ), 'notice' );",
						'  }',
						'} );'
					].join('\n'));
				}

				var optPhoneComp = !!(optFieldsChk && optFieldsChk.checked);
				var optAddr2 = !!(optAddr2Chk && optAddr2Chk.checked);

				if (optPhoneComp || optAddr2) {
					count++;
					var fieldLines = ["add_filter( 'woocommerce_checkout_fields', function( \$fields ) {"];
					if (optPhoneComp) {
						fieldLines.push(
							"  if ( isset( \$fields['billing']['billing_phone'] ) ) {",
							"    \$fields['billing']['billing_phone']['required'] = false;",
							'  }',
							"  if ( isset( \$fields['billing']['billing_company'] ) ) {",
							"    \$fields['billing']['billing_company']['required'] = false;",
							'  }'
						);
					}
					if (optAddr2) {
						fieldLines.push(
							"  if ( isset( \$fields['billing']['billing_address_2'] ) ) {",
							"    \$fields['billing']['billing_address_2']['required'] = false;",
							'  }'
						);
					}
					fieldLines.push('  return $fields;', '} );');
					blocks.push('// Make selected checkout fields optional\n' + fieldLines.join('\n'));
				}

				if (outEl) {
					outEl.value = count > 0 ? blocks.join('\n\n') : '<?php\n// Select at least one WooCommerce option on the left.';
				}
				if (statsEl) {
					statsEl.textContent = count + (count === 1 ? ' hook active' : ' hooks active');
				}
				saveLocalState();
			}

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var key = chip.getAttribute('data-ccpreset') || 'all';
					if (key === 'lean') {
						if (btnChk) btnChk.checked = true;
						if (shipChk) shipChk.checked = false;
						if (optFieldsChk) optFieldsChk.checked = true;
						if (optAddr2Chk) optAddr2Chk.checked = true;
					} else if (key === 'none') {
						if (btnChk) btnChk.checked = false;
						if (shipChk) shipChk.checked = false;
						if (optFieldsChk) optFieldsChk.checked = false;
						if (optAddr2Chk) optAddr2Chk.checked = false;
					} else {
						if (btnChk) btnChk.checked = true;
						if (shipChk) shipChk.checked = true;
						if (optFieldsChk) optFieldsChk.checked = true;
						if (optAddr2Chk) optAddr2Chk.checked = false;
					}
					buildWooPhp(true);
				});
			});

			loadLocalState();

			[btnChk, shipChk, optFieldsChk, optAddr2Chk, btnTxtEl, minAmtEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.type === 'checkbox' ? 'change' : 'input', function() { buildWooPhp(true); });
			});

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy PHP';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(outEl.value).then(done).catch(function() {
							outEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						outEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			if (dlBtn && outEl) {
				dlBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
					var blob = new Blob([outEl.value + '\n'], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'woo-cart-checkout-snippets.php';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			buildWooPhp(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();