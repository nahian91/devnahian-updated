<?php
/**
 * Template Name: Tool - Unit Converter (Length, Weight, Temperature & Data)
 * Description: Client-side unit converter for length, weight, temperature, and digital data sizes (SI 1000 & binary 1024) with unit swap, quick value presets, one-click copy, TXT export, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Unit Converter (Length, Weight, Temperature & Data)', 'devnahian' );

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
			'description'         => 'Free online Unit Converter for Length, Weight, Temperature, and Digital Data. Convert cm, m, km, inch, ft, mi, g, kg, lb, oz, °C, °F, K, and KB/MB/GB/TB (base-1000 SI and base-1024 binary) with unit swap, quick presets, one-click copy, and TXT download locally in your browser.',
			'applicationCategory' => 'UtilitiesApplication',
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
				'Converts length units (cm, m, km, inch, ft, mi)',
				'Converts weight units (g, kg, lb, oz)',
				'Converts temperature scales (Celsius, Fahrenheit, Kelvin)',
				'Converts digital data sizes (KB, MB, GB, TB in base-1000 SI or base-1024 binary)',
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
					'name'           => 'How do I switch between length, weight, temperature, and data units?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Select the category tab at the top of the converter, then pick your From and To units or click Swap.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How are data sizes (KB, MB, GB, TB) calculated here?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Data conversions default to standard SI decimal powers of 1000 (1 KB = 1,000 bytes, 1 MB = 1,000 KB, 1 GB = 1,000 MB, 1 TB = 1,000 GB), with a 1024 binary option available in the Data tab.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I convert negative temperatures like Celsius or Fahrenheit below zero?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Enter negative numbers in the input box to convert sub-zero Celsius or Fahrenheit temperatures accurately.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my converted values stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All conversions run locally inside your browser with zero server upload.',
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
		.dnth-unc-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-unc-wrap { padding: 20px 0 68px; } }
		.dnth-unc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-unc-card { padding: 16px; border-radius: 20px; } }
		.dnth-unc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-unc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-unc-pill {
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
		.dnth-unc-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-unc-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-unc-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-unc-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Category Bar */
		.dnth-unc-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 13px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) { .dnth-unc-bar { padding: 12px; border-radius: 14px; } }
		.dnth-unc-cats { display: flex; gap: 7px; flex-wrap: wrap; width: 100%; }
		@media (min-width: 641px) { .dnth-unc-cats { width: auto; } }
		.dnth-unc-cat-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 15px;
			min-height: 38px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) { .dnth-unc-cat-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-unc-cat-btn:hover,
		.dnth-unc-cat-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-unc-cat-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Grid */
		.dnth-unc-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-unc-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-unc-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-unc-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-unc-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }

		.dnth-unc-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 11px; }
		@media (max-width: 560px) { .dnth-unc-row-2 { grid-template-columns: 1fr; } }

		.dnth-unc-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 11px 13px;
			min-width: 0;
		}
		.dnth-unc-field label { font-size: 12px; font-weight: 800; color: #0f172a; }
		.dnth-unc-input,
		.dnth-unc-select {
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
		.dnth-unc-input:focus, .dnth-unc-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-unc-helper-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-unc-qchips { display: inline-flex; gap: 5px; flex-wrap: wrap; }
		.dnth-unc-qchip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 4px 9px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			cursor: pointer;
		}
		.dnth-unc-qchip:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-unc-swap-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 5px 11px;
			border-radius: 9px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-unc-swap-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		.dnth-unc-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-unc-out-actions { display: inline-flex; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-unc-out-actions { width: 100%; } }
		.dnth-unc-sec-btn {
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
		.dnth-unc-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-unc-copy {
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
		@media (max-width: 480px) { .dnth-unc-sec-btn, .dnth-unc-copy { flex: 1 1 auto; } }
		.dnth-unc-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-unc-copy.is-copied { background: #15803d; }

		.dnth-unc-result-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.dnth-unc-res-val {
			font-size: 1.6rem;
			font-weight: 900;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			word-break: break-word;
		}
		.dnth-unc-res-sub { font-size: 12.5px; color: #475569; font-weight: 600; }

		/* SEO & FAQ */
		.dnth-unc-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-unc-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-unc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-unc-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-unc-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-unc-seo-card p, .dnth-unc-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-unc-seo-card p { margin: 0 0 12px; }
		.dnth-unc-seo-card ol, .dnth-unc-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-unc-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-ucfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-ucfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-ucfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-ucfaq-item summary {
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
		@media (max-width: 600px) { .dnth-ucfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-ucfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-ucfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-ucfaq-q-icon {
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
		.dnth-ucfaq-item[open] .dnth-ucfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-ucfaq-chevron {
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
		.dnth-ucfaq-item[open] .dnth-ucfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-ucfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-ucfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-ucfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-ucfaq-cta-box {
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
		.dnth-ucfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-ucfaq-cta-btn {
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
		.dnth-ucfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Convert length, weight, temperature, and digital data units locally in your browser without code.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-unc-wrap">
		<div class="dnth-container">
			<div class="dnth-unc-card">
				<div class="dnth-unc-topbar">
					<div class="dnth-unc-pills">
						<span class="dnth-unc-pill"><?php esc_html_e( 'Unit Converter Pro', 'devnahian' ); ?></span>
						<span class="dnth-unc-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-unc-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-unc-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-unc-note"><?php esc_html_e( 'Length, weight, temperature & data + swap', 'devnahian' ); ?></span>
				</div>

				<!-- Category Bar -->
				<div class="dnth-unc-bar">
					<div class="dnth-unc-cats" role="group" aria-label="<?php esc_attr_e( 'Unit category', 'devnahian' ); ?>">
						<button type="button" class="dnth-unc-cat-btn is-active" data-ucat="length">Length</button>
						<button type="button" class="dnth-unc-cat-btn" data-ucat="weight">Weight</button>
						<button type="button" class="dnth-unc-cat-btn" data-ucat="temp">Temperature</button>
						<button type="button" class="dnth-unc-cat-btn" data-ucat="data">Data</button>
					</div>
					<span class="dnth-unc-note" id="dnth-u-cat-note"><?php esc_html_e( 'Metric & imperial length units', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-unc-grid">
					<div class="dnth-unc-panel">
						<h2><?php esc_html_e( 'Value & Units', 'devnahian' ); ?></h2>

						<div class="dnth-unc-field">
							<div class="dnth-unc-helper-row">
								<label for="dnth-u-val"><?php esc_html_e( 'Input Value', 'devnahian' ); ?></label>
								<div class="dnth-unc-qchips">
									<button type="button" class="dnth-unc-qchip" data-qval="1">1</button>
									<button type="button" class="dnth-unc-qchip" data-qval="10">10</button>
									<button type="button" class="dnth-unc-qchip" data-qval="100">100</button>
									<button type="button" class="dnth-unc-qchip" data-qval="1000">1000</button>
								</div>
							</div>
							<input type="number" id="dnth-u-val" class="dnth-unc-input" step="any" value="10" />
						</div>

						<div class="dnth-unc-row-2">
							<div class="dnth-unc-field">
								<label for="dnth-u-from"><?php esc_html_e( 'From Unit', 'devnahian' ); ?></label>
								<select id="dnth-u-from" class="dnth-unc-select"></select>
							</div>
							<div class="dnth-unc-field">
								<label for="dnth-u-to"><?php esc_html_e( 'To Unit', 'devnahian' ); ?></label>
								<select id="dnth-u-to" class="dnth-unc-select"></select>
							</div>
						</div>

						<div class="dnth-unc-helper-row" id="dnth-u-data-base-wrap" style="display:none;">
							<label for="dnth-u-dbase" style="font-size:12px;font-weight:800;"><?php esc_html_e( 'Data Standard', 'devnahian' ); ?></label>
							<select id="dnth-u-dbase" class="dnth-unc-select" style="width:auto;">
								<option value="1000" selected>SI Decimal (1000)</option>
								<option value="1024">Binary (1024)</option>
							</select>
						</div>

						<div class="dnth-unc-helper-row">
							<button type="button" class="dnth-unc-swap-btn" id="dnth-u-swap-btn">⇄ <?php esc_html_e( 'Swap Units', 'devnahian' ); ?></button>
						</div>
					</div>

					<div class="dnth-unc-panel">
						<div class="dnth-unc-out-head">
							<h2><?php esc_html_e( 'Converted Result', 'devnahian' ); ?></h2>
							<div class="dnth-unc-out-actions">
								<button type="button" class="dnth-unc-copy" id="dnth-u-copy-btn">
									<span id="dnth-u-copy-label"><?php esc_html_e( 'Copy Result', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-unc-sec-btn" id="dnth-u-dl-btn"><?php esc_html_e( '.TXT', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-unc-result-box">
							<div class="dnth-unc-res-val" id="dnth-u-out">1000 cm</div>
							<div class="dnth-unc-res-sub" id="dnth-u-sub">10 m = 1000 cm</div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-unc-seo">
				<div class="dnth-unc-seo-grid">
					<div class="dnth-unc-seo-card">
						<h2><?php esc_html_e( 'How to Convert Units Quickly', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Select a Category:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose Length, Weight, Temperature, or Data above the converter.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Enter Value & Choose Units:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Type a number or pick a preset, then choose From/To units or click Swap Units.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Read, Copy or Download Result:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check the converted output and copy or download a .TXT note.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-unc-seo-card">
						<h2><?php esc_html_e( 'Everyday Conversion Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Watch Decimal vs. Binary Data Labels:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Storage drives and network speeds often use decimal (1,000) multiples, while some operating systems display binary (1,024) sizes.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Exact Precision Needed:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Keep more decimal places for measurements and round cleanly for everyday notes.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Verify Scale Context:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Double-check whether a number represents a temperature difference or a temperature reading.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-unc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-ucfaq-list" id="dnth-unc-faq">
						<details class="dnth-ucfaq-item" open>
							<summary>
								<span class="dnth-ucfaq-q-left">
									<span class="dnth-ucfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I switch between length, weight, temperature, and data units?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ucfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ucfaq-answer">
								<p><?php esc_html_e( 'Click Length, Weight, Temperature, or Data at the top, then select your From and To units.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ucfaq-item">
							<summary>
								<span class="dnth-ucfaq-q-left">
									<span class="dnth-ucfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'How are data sizes (KB, MB, GB, TB) calculated here?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ucfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ucfaq-answer">
								<p><?php esc_html_e( 'Data units default to decimal multiples of 1,000 (1 KB = 1,000 bytes, 1 MB = 1,000 KB, 1 GB = 1,000 MB, 1 TB = 1,000 GB), with a 1024 binary option in the Data tab.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ucfaq-item">
							<summary>
								<span class="dnth-ucfaq-q-left">
									<span class="dnth-ucfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I convert negative temperatures like Celsius or Fahrenheit below zero?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ucfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ucfaq-answer">
								<p><?php esc_html_e( 'Yes. Enter negative numbers in Input Value to convert below-zero Celsius or Fahrenheit readings.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ucfaq-item">
							<summary>
								<span class="dnth-ucfaq-q-left">
									<span class="dnth-ucfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my converted values stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ucfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ucfaq-answer">
								<p><?php esc_html_e( 'No. All conversions run locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ucfaq-item">
							<summary>
								<span class="dnth-ucfaq-q-left">
									<span class="dnth-ucfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom calculators or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ucfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ucfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom calculators, web utilities, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-ucfaq-cta-box">
									<span class="dnth-ucfaq-cta-text"><?php esc_html_e( 'Need custom calculators or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-ucfaq-cta-btn">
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

			var catBtns = document.querySelectorAll('.dnth-unc-cat-btn');
			var qChips = document.querySelectorAll('.dnth-unc-qchip');
			var catNoteEl = document.getElementById('dnth-u-cat-note');
			var valEl = document.getElementById('dnth-u-val');
			var fromEl = document.getElementById('dnth-u-from');
			var toEl = document.getElementById('dnth-u-to');
			var dataBaseWrap = document.getElementById('dnth-u-data-base-wrap');
			var dataBaseEl = document.getElementById('dnth-u-dbase');
			var swapBtn = document.getElementById('dnth-u-swap-btn');

			var outEl = document.getElementById('dnth-u-out');
			var subEl = document.getElementById('dnth-u-sub');
			var copyBtn = document.getElementById('dnth-u-copy-btn');
			var copyLabel = document.getElementById('dnth-u-copy-label');
			var dlBtn = document.getElementById('dnth-u-dl-btn');
			var faqDetails = document.querySelectorAll('#dnth-unc-faq details.dnth-ucfaq-item');

			var resultStr = '';
			var currentCat = 'length';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function getDataUnitMap() {
				var b = parseInt(dataBaseEl && dataBaseEl.value ? dataBaseEl.value : '1000', 10) || 1000;
				return {
					kb: { label: 'Kilobyte (KB)', toBase: function(v) { return v * b; }, fromBase: function(x) { return x / b; } },
					mb: { label: 'Megabyte (MB)', toBase: function(v) { return v * Math.pow(b, 2); }, fromBase: function(x) { return x / Math.pow(b, 2); } },
					gb: { label: 'Gigabyte (GB)', toBase: function(v) { return v * Math.pow(b, 3); }, fromBase: function(x) { return x / Math.pow(b, 3); } },
					tb: { label: 'Terabyte (TB)', toBase: function(v) { return v * Math.pow(b, 4); }, fromBase: function(x) { return x / Math.pow(b, 4); } }
				};
			}

			function getCategoryConfig(cat) {
				if (cat === 'weight') {
					return {
						note: 'Metric & avoirdupois weight units',
						units: {
							kg: { label: 'Kilogram (kg)', toBase: function(v) { return v; }, fromBase: function(x) { return x; } },
							g: { label: 'Gram (g)', toBase: function(v) { return v / 1000; }, fromBase: function(x) { return x * 1000; } },
							lb: { label: 'Pound (lb)', toBase: function(v) { return v * 0.45359237; }, fromBase: function(x) { return x / 0.45359237; } },
							oz: { label: 'Ounce (oz)', toBase: function(v) { return v * 0.028349523125; }, fromBase: function(x) { return x / 0.028349523125; } }
						},
						defFrom: 'kg',
						defTo: 'lb'
					};
				}
				if (cat === 'temp') {
					return {
						note: 'Celsius, Fahrenheit & Kelvin',
						units: {
							c: { label: 'Celsius (°C)', toBase: function(v) { return v; }, fromBase: function(x) { return x; } },
							f: { label: 'Fahrenheit (°F)', toBase: function(v) { return (v - 32) * (5 / 9); }, fromBase: function(x) { return (x * 9 / 5) + 32; } },
							k: { label: 'Kelvin (K)', toBase: function(v) { return v - 273.15; }, fromBase: function(x) { return x + 273.15; } }
						},
						defFrom: 'c',
						defTo: 'f'
					};
				}
				if (cat === 'data') {
					var b = parseInt(dataBaseEl && dataBaseEl.value ? dataBaseEl.value : '1000', 10) || 1000;
					return {
						note: b === 1024 ? 'Binary data units (base 1,024)' : 'SI decimal data units (base 1,000)',
						units: getDataUnitMap(),
						defFrom: 'gb',
						defTo: 'mb'
					};
				}
				return {
					note: 'Metric & imperial length units',
					units: {
						m: { label: 'Meter (m)', toBase: function(v) { return v; }, fromBase: function(x) { return x; } },
						cm: { label: 'Centimeter (cm)', toBase: function(v) { return v / 100; }, fromBase: function(x) { return x * 100; } },
						km: { label: 'Kilometer (km)', toBase: function(v) { return v * 1000; }, fromBase: function(x) { return x / 1000; } },
						in: { label: 'Inch (in)', toBase: function(v) { return v * 0.0254; }, fromBase: function(x) { return x / 0.0254; } },
						ft: { label: 'Foot (ft)', toBase: function(v) { return v * 0.3048; }, fromBase: function(x) { return x / 0.3048; } },
						mi: { label: 'Mile (mi)', toBase: function(v) { return v * 1609.344; }, fromBase: function(x) { return x / 1609.344; } }
					},
					defFrom: 'm',
					defTo: 'cm'
				};
			}

			function fmtNum(n) {
				if (!isFinite(n)) return '0';
				var rounded = Math.round(n * 1000000) / 1000000;
				return String(rounded);
			}

			function populateUnits(preserveSelection) {
				var cfg = getCategoryConfig(currentCat);
				if (dataBaseWrap) dataBaseWrap.style.display = currentCat === 'data' ? 'flex' : 'none';
				if (catNoteEl) catNoteEl.textContent = cfg.note;

				var prevFrom = preserveSelection && fromEl ? fromEl.value : '';
				var prevTo = preserveSelection && toEl ? toEl.value : '';

				var keys = Object.keys(cfg.units);
				var opts = keys.map(function(k) {
					return '<option value="' + k + '">' + cfg.units[k].label + '</option>';
				}).join('');

				if (fromEl) {
					fromEl.innerHTML = opts;
					fromEl.value = (prevFrom && cfg.units[prevFrom]) ? prevFrom : cfg.defFrom;
				}
				if (toEl) {
					toEl.innerHTML = opts;
					toEl.value = (prevTo && cfg.units[prevTo]) ? prevTo : cfg.defTo;
				}
			}

			function convertVal(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var cfg = getCategoryConfig(currentCat);
				var raw = parseFloat(valEl ? valEl.value : 0);
				var v = isNaN(raw) ? 0 : raw;
				var fKey = (fromEl ? fromEl.value : cfg.defFrom);
				var tKey = (toEl ? toEl.value : cfg.defTo);
				var fUnit = cfg.units[fKey] || cfg.units[cfg.defFrom];
				var tUnit = cfg.units[tKey] || cfg.units[cfg.defTo];

				var converted = tUnit.fromBase(fUnit.toBase(v));
				var fStr = fmtNum(converted);
				var iStr = fmtNum(v);

				if (outEl) outEl.textContent = fStr + ' ' + tKey;
				if (subEl) subEl.textContent = iStr + ' ' + fUnit.label + ' = ' + fStr + ' ' + tUnit.label;
				resultStr = iStr + ' ' + fUnit.label + ' = ' + fStr + ' ' + tUnit.label;
			}

			catBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentCat = btn.getAttribute('data-ucat') || 'length';
					catBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					populateUnits(false);
					convertVal(true);
				});
			});

			qChips.forEach(function(ch) {
				ch.addEventListener('click', function() {
					var qv = ch.getAttribute('data-qval') || '10';
					if (valEl) valEl.value = qv;
					convertVal(true);
				});
			});

			if (swapBtn && fromEl && toEl) {
				swapBtn.addEventListener('click', function() {
					var tmp = fromEl.value;
					fromEl.value = toEl.value;
					toEl.value = tmp;
					convertVal(true);
				});
			}

			if (dataBaseEl) {
				dataBaseEl.addEventListener('change', function() {
					populateUnits(true);
					convertVal(true);
				});
			}

			[valEl, fromEl, toEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', function() { convertVal(true); });
			});

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					if (!resultStr) return;
					recordToolUsage();
					var blob = new Blob([resultStr + '\n'], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'unit-conversion.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!resultStr) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Result';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(resultStr).then(done).catch(function() {
							var ta = document.createElement('textarea');
							ta.value = resultStr;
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

			populateUnits(false);
			convertVal(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();