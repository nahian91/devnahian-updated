<?php
/**
 * Template Name: Tool - WooCommerce Cart Notice, SKU & Minimum Order Builder
 * Description: Client-side WooCommerce functions.php snippet builder for cart notices (notice/success/error), product SKU display under titles, and minimum order subtotal validation with presets, local auto-save, one-click copy, .PHP download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'WooCommerce Cart Notice, SKU & Minimum Order Builder', 'devnahian' );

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
			'description'         => 'Free online WooCommerce Cart Notice, SKU & Minimum Order Builder. Generate clean WooCommerce PHP snippets for cart notices, product SKU display under titles, and minimum order subtotal validation with presets, local auto-save, one-click copy, and .PHP download locally in your browser.',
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
				'Custom WooCommerce cart notice snippet builder with notice, success, and error types',
				'Product SKU display under single product titles snippet',
				'Minimum order subtotal check before checkout',
				'Presets, local auto-save, one-click copy, and .PHP download with zero server upload',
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
					'name'           => 'Where should I add these WooCommerce PHP snippets?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Add the code to a child theme functions.php file or a custom code plugin while WooCommerce is active.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does the minimum order subtotal snippet behave at checkout?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'When not on the cart page and the cart subtotal is below your configured minimum, it adds a WooCommerce notice informing shoppers of the required minimum.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Will SKU appear if a product does not have an SKU set?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. The snippet checks that $product->get_sku() is non-empty before rendering the SKU line.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my notice text or minimum order settings stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Snippets are generated and auto-saved locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom WooCommerce features or store development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WooCommerce functionality, store tuning, or theme development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-wcn-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(124, 58, 237, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-wcn-wrap { padding: 20px 0 68px; } }
		.dnth-wcn-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-wcn-card { padding: 16px; border-radius: 20px; } }
		.dnth-wcn-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-wcn-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wcn-pill {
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
		.dnth-wcn-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-wcn-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wcn-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-wcn-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Presets Strip */
		.dnth-wcn-presets {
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
		.dnth-wcn-preset-group { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-wcn-plabel {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
		}
		.dnth-wcn-pchip {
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
		.dnth-wcn-pchip:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		/* Grid */
		.dnth-wcn-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-wcn-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-wcn-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-wcn-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-wcn-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }

		.dnth-wcn-checks {
			display: flex;
			flex-direction: column;
			gap: 9px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 13px 15px;
		}
		.dnth-wcn-check {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			font-size: 12.8px;
			line-height: 1.45;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
		}
		.dnth-wcn-check input {
			margin-top: 2px;
			accent-color: #0284c7;
			width: 16px;
			height: 16px;
			flex-shrink: 0;
			cursor: pointer;
		}

		.dnth-wcn-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 11px; }
		@media (max-width: 560px) { .dnth-wcn-row-2 { grid-template-columns: 1fr; } }

		.dnth-wcn-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 11px 13px;
			min-width: 0;
		}
		.dnth-wcn-field label { font-size: 12px; font-weight: 800; color: #0f172a; }
		.dnth-wcn-input,
		.dnth-wcn-select {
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
			font-weight: 600;
		}
		.dnth-wcn-input:focus, .dnth-wcn-select:focus, .dnth-wcn-code:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-wcn-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-wcn-btns { display: inline-flex; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-wcn-btns { width: 100%; } }
		.dnth-wcn-copy {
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
		@media (max-width: 480px) { .dnth-wcn-copy, .dnth-wcn-dl { flex: 1 1 auto; text-align: center; } }
		.dnth-wcn-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-wcn-copy.is-copied { background: #15803d; }
		.dnth-wcn-dl {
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
		.dnth-wcn-dl:hover { border-color: #0284c7; color: #0284c7; background: #f0f9ff; }

		.dnth-wcn-code {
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
		@media (max-width: 640px) { .dnth-wcn-code { min-height: 300px; padding: 13px; font-size: 12px; } }
		.dnth-wcn-code:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		.dnth-wcn-foot {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
		}
		.dnth-wcn-badge {
			padding: 3px 10px;
			border-radius: 999px;
			background: #ede9fe;
			color: #5b21b6;
			font-size: 11.5px;
			font-weight: 800;
		}

		/* SEO & FAQ */
		.dnth-wcn-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-wcn-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-wcn-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-wcn-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-wcn-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-wcn-seo-card p, .dnth-wcn-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-wcn-seo-card p { margin: 0 0 12px; }
		.dnth-wcn-seo-card ol, .dnth-wcn-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-wcn-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-wnfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-wnfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-wnfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-wnfaq-item summary {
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
		@media (max-width: 600px) { .dnth-wnfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-wnfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-wnfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-wnfaq-q-icon {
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
		.dnth-wnfaq-item[open] .dnth-wnfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-wnfaq-chevron {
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
		.dnth-wnfaq-item[open] .dnth-wnfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-wnfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-wnfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-wnfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-wnfaq-cta-box {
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
		.dnth-wnfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-wnfaq-cta-btn {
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
		.dnth-wnfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Build WooCommerce snippets for cart messages, product SKU display, and minimum order subtotal notices locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-wcn-wrap">
		<div class="dnth-container">
			<div class="dnth-wcn-card">
				<div class="dnth-wcn-topbar">
					<div class="dnth-wcn-pills">
						<span class="dnth-wcn-pill"><?php esc_html_e( 'WooCommerce Snippets Pro', 'devnahian' ); ?></span>
						<span class="dnth-wcn-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-wcn-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-wcn-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-wcn-note"><?php esc_html_e( 'Cart notice, SKU display, min subtotal & auto-save', 'devnahian' ); ?></span>
				</div>

				<!-- Presets Strip -->
				<div class="dnth-wcn-presets">
					<div class="dnth-wcn-preset-group" role="group" aria-label="<?php esc_attr_e( 'Store presets', 'devnahian' ); ?>">
						<span class="dnth-wcn-plabel"><?php esc_html_e( 'Presets:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-wcn-pchip" data-wpreset="all"><?php esc_html_e( 'All Enabled', 'devnahian' ); ?></button>
						<button type="button" class="dnth-wcn-pchip" data-wpreset="catalog"><?php esc_html_e( 'Cart + SKU Only', 'devnahian' ); ?></button>
						<button type="button" class="dnth-wcn-pchip" data-wpreset="none"><?php esc_html_e( 'Uncheck All', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-wcn-grid">
					<div class="dnth-wcn-panel">
						<h2><?php esc_html_e( 'Select Store Tweaks', 'devnahian' ); ?></h2>

						<div class="dnth-wcn-checks">
							<label class="dnth-wcn-check">
								<input type="checkbox" id="dnth-n-notice-chk" checked />
								<span><?php esc_html_e( 'Show custom notice on cart page (woocommerce_before_cart)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wcn-check">
								<input type="checkbox" id="dnth-n-sku-chk" checked />
								<span><?php esc_html_e( 'Display product SKU under single product title', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wcn-check">
								<input type="checkbox" id="dnth-n-min-chk" />
								<span><?php esc_html_e( 'Add minimum cart subtotal notice before checkout', 'devnahian' ); ?></span>
							</label>
						</div>

						<div class="dnth-wcn-row-2">
							<div class="dnth-wcn-field">
								<label for="dnth-n-notice-txt"><?php esc_html_e( 'Cart Notice Text', 'devnahian' ); ?></label>
								<input type="text" id="dnth-n-notice-txt" class="dnth-wcn-input" value="Orders placed before 4 PM ship the same business day." />
							</div>
							<div class="dnth-wcn-field">
								<label for="dnth-n-notice-type"><?php esc_html_e( 'Cart Notice Style', 'devnahian' ); ?></label>
								<select id="dnth-n-notice-type" class="dnth-wcn-select">
									<option value="notice" selected>Info / Default (notice)</option>
									<option value="success">Success (success)</option>
									<option value="error">Warning / Error (error)</option>
								</select>
							</div>
						</div>

						<div class="dnth-wcn-field">
							<label for="dnth-n-min-val"><?php esc_html_e( 'Minimum Order Subtotal', 'devnahian' ); ?></label>
							<input type="number" id="dnth-n-min-val" class="dnth-wcn-input" min="1" value="50" />
						</div>
					</div>

					<div class="dnth-wcn-panel">
						<div class="dnth-wcn-out-head">
							<h2><?php esc_html_e( 'Generated WooCommerce PHP', 'devnahian' ); ?></h2>
							<div class="dnth-wcn-btns">
								<button type="button" class="dnth-wcn-copy" id="dnth-n-copy-btn">
									<span id="dnth-n-copy-label"><?php esc_html_e( 'Copy PHP', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-wcn-dl" id="dnth-n-dl-btn"><?php esc_html_e( 'Download .PHP', 'devnahian' ); ?></button>
							</div>
						</div>

						<textarea id="dnth-n-output" class="dnth-wcn-code" aria-label="<?php esc_attr_e( 'Generated WooCommerce PHP code', 'devnahian' ); ?>"></textarea>

						<div class="dnth-wcn-foot">
							<span id="dnth-n-stats">0 hooks active</span>
							<span class="dnth-wcn-badge">WooCommerce Ready</span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-wcn-seo">
				<div class="dnth-wcn-seo-grid">
					<div class="dnth-wcn-seo-card">
						<h2><?php esc_html_e( 'How to Add Store Notices & Rules Safely', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose Options & Messages:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Toggle cart notices, SKU display, or minimum subtotal alerts and enter your values or pick a preset.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Paste or Download Into Child Theme / Plugin:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Place the code in a child theme functions.php or custom plugin so updates keep it intact.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Verify Product & Cart Pages:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check a product with an SKU and test cart/checkout notices on your site.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-wcn-seo-card">
						<h2><?php esc_html_e( 'Store Merchandising Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Cart Notices Concise:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Short shipping or order notes are easier to read on mobile screens.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Show SKUs When Helpful:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Displaying SKUs helps customers and support teams reference exact items or variants.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Edge Cases:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Verify empty carts and subtotals right around your minimum threshold.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-wcn-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-wnfaq-list" id="dnth-wcn-faq">
						<details class="dnth-wnfaq-item" open>
							<summary>
								<span class="dnth-wnfaq-q-left">
									<span class="dnth-wnfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Where should I add these WooCommerce PHP snippets?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wnfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wnfaq-answer">
								<p><?php esc_html_e( 'Add the PHP to a child theme functions.php or a custom plugin while WooCommerce is active.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wnfaq-item">
							<summary>
								<span class="dnth-wnfaq-q-left">
									<span class="dnth-wnfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the minimum order subtotal snippet behave at checkout?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wnfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wnfaq-answer">
								<p><?php esc_html_e( 'Outside the cart page, if the subtotal is below your minimum, it displays a WooCommerce notice with the required minimum amount.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wnfaq-item">
							<summary>
								<span class="dnth-wnfaq-q-left">
									<span class="dnth-wnfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="9" x2="17" y2="9"/><line x1="7" y1="13" x2="13" y2="13"/></svg>
									</span>
									<span><?php esc_html_e( 'Will SKU appear if a product does not have an SKU set?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wnfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wnfaq-answer">
								<p><?php esc_html_e( 'No. It checks that an SKU value exists before outputting the SKU label.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wnfaq-item">
							<summary>
								<span class="dnth-wnfaq-q-left">
									<span class="dnth-wnfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my notice text or minimum order settings stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wnfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wnfaq-answer">
								<p><?php esc_html_e( 'No. Snippets are generated and auto-saved locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wnfaq-item">
							<summary>
								<span class="dnth-wnfaq-q-left">
									<span class="dnth-wnfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom WooCommerce features or store development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wnfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wnfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WooCommerce functionality, store tuning, or theme development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-wnfaq-cta-box">
									<span class="dnth-wnfaq-cta-text"><?php esc_html_e( 'Need custom WooCommerce features or store development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-wnfaq-cta-btn">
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

			var presetChips = document.querySelectorAll('.dnth-wcn-pchip');
			var noticeChk = document.getElementById('dnth-n-notice-chk');
			var skuChk = document.getElementById('dnth-n-sku-chk');
			var minChk = document.getElementById('dnth-n-min-chk');
			var noticeTxtEl = document.getElementById('dnth-n-notice-txt');
			var noticeTypeEl = document.getElementById('dnth-n-notice-type');
			var minValEl = document.getElementById('dnth-n-min-val');

			var outEl = document.getElementById('dnth-n-output');
			var copyBtn = document.getElementById('dnth-n-copy-btn');
			var copyLabel = document.getElementById('dnth-n-copy-label');
			var dlBtn = document.getElementById('dnth-n-dl-btn');
			var statsEl = document.getElementById('dnth-n-stats');
			var faqDetails = document.querySelectorAll('#dnth-wcn-faq details.dnth-wnfaq-item');

			var draftKey = 'dnth_woo_notice_sku_v1';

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
						notice: !!(noticeChk && noticeChk.checked),
						sku: !!(skuChk && skuChk.checked),
						min: !!(minChk && minChk.checked),
						noticeTxt: noticeTxtEl ? noticeTxtEl.value : '',
						noticeType: noticeTypeEl ? noticeTypeEl.value : 'notice',
						minVal: minValEl ? minValEl.value : '50'
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(draftKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (noticeChk && typeof st.notice === 'boolean') noticeChk.checked = st.notice;
					if (skuChk && typeof st.sku === 'boolean') skuChk.checked = st.sku;
					if (minChk && typeof st.min === 'boolean') minChk.checked = st.min;
					if (noticeTxtEl && typeof st.noticeTxt === 'string') noticeTxtEl.value = st.noticeTxt;
					if (noticeTypeEl && typeof st.noticeType === 'string') noticeTypeEl.value = st.noticeType;
					if (minValEl && typeof st.minVal === 'string') minValEl.value = st.minVal;
				} catch (e) {}
			}

			function buildNoticePhp(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var blocks = ['<?php'];
				var count = 0;

				if (noticeChk && noticeChk.checked) {
					count++;
					var msg = escPhpSingle((noticeTxtEl ? noticeTxtEl.value.trim() : '') || 'Thank you for shopping with us.');
					var ntype = escPhpSingle((noticeTypeEl && noticeTypeEl.value) || 'notice');
					blocks.push([
						'// Display custom cart notice',
						"add_action( 'woocommerce_before_cart', function() {",
						"  wc_print_notice( '" + msg + "', '" + ntype + "' );",
						'} );'
					].join('\n'));
				}

				if (skuChk && skuChk.checked) {
					count++;
					blocks.push([
						'// Display SKU below single product title',
						"add_action( 'woocommerce_single_product_summary', function() {",
						'  global $product;',
						'  if ( ! is_a( $product, \'WC_Product\' ) ) { return; }',
						'  $sku = $product->get_sku();',
						'  if ( $sku ) {',
						"    echo '<p class=\"dnth-sku\">SKU: ' . esc_html( \$sku ) . '</p>';",
						'  }',
						'}, 6 );'
					].join('\n'));
				}

				if (minChk && minChk.checked) {
					count++;
					var minSub = Math.max(1, parseFloat(minValEl ? minValEl.value : 50) || 50);
					blocks.push([
						'// Minimum cart subtotal notice before checkout',
						"add_action( 'woocommerce_checkout_before_customer_details', function() {",
						'  if ( is_cart() || ! WC()->cart ) { return; }',
						'  $minimum = ' + minSub + ';',
						'  if ( (float) WC()->cart->get_subtotal() < $minimum ) {',
						"    wc_print_notice( sprintf( 'A minimum order subtotal of %s is required.', wc_price( \$minimum ) ), 'error' );",
						'  }',
						'} );'
					].join('\n'));
				}

				if (outEl) {
					outEl.value = count > 0 ? blocks.join('\n\n') : '<?php\n// Select at least one option on the left.';
				}
				if (statsEl) {
					statsEl.textContent = count + (count === 1 ? ' hook active' : ' hooks active');
				}
				saveLocalState();
			}

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var key = chip.getAttribute('data-wpreset') || 'all';
					if (key === 'catalog') {
						if (noticeChk) noticeChk.checked = true;
						if (skuChk) skuChk.checked = true;
						if (minChk) minChk.checked = false;
					} else if (key === 'none') {
						if (noticeChk) noticeChk.checked = false;
						if (skuChk) skuChk.checked = false;
						if (minChk) minChk.checked = false;
					} else {
						if (noticeChk) noticeChk.checked = true;
						if (skuChk) skuChk.checked = true;
						if (minChk) minChk.checked = true;
					}
					buildNoticePhp(true);
				});
			});

			loadLocalState();

			[noticeChk, skuChk, minChk, noticeTxtEl, noticeTypeEl, minValEl].forEach(function(el) {
				if (!el) return;
				var evt = (el.type === 'checkbox' || el.tagName === 'SELECT') ? 'change' : 'input';
				el.addEventListener(evt, function() { buildNoticePhp(true); });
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
					a.download = 'woo-cart-sku-snippets.php';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			buildNoticePhp(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();