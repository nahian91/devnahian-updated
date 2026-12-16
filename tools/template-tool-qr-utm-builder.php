<?php
/**
 * Template Name: Tool - Custom QR Code & UTM Link Builder
 * Description: Client-side UTM campaign URL builder and ISO-compliant scannable QR code generator with Reed-Solomon error correction, square/dot modules, live contrast check, local auto-save, PNG/SVG export, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Custom QR Code & UTM Link Builder', 'devnahian' );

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
$default_base_url = $tools_hub_url;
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
			'description'         => 'Free online Custom QR Code & UTM Link Builder. Generate campaign UTM URLs and ISO-18004 scannable QR codes with channel presets, live contrast check, local auto-save, one-click URL copy, and PNG or SVG export.',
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
				'UTM tracking URL builder with source, medium, campaign, term, and content parameters',
				'ISO-compliant scannable QR code renderer with Reed-Solomon error correction',
				'Custom QR colors, live contrast safety check, and high-res PNG or SVG export',
				'Channel presets, local auto-save, one-click URL copy, and zero server upload',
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
					'name'           => 'What are UTM parameters used for in campaign links?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'UTM parameters (such as utm_source, utm_medium, and utm_campaign) attach campaign tags to URLs so analytics tools can attribute traffic sources and campaigns accurately.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Should I use UTM tags on internal links within my own site?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Generally no. Adding UTM parameters to internal links can overwrite original traffic source attribution in analytics reports; use them for external campaigns, newsletters, ads, and QR touchpoints.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How do I keep a custom-colored QR code easy to scan?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Maintain strong contrast between dark modules and a light background, keep quiet-zone margins around the code, and test scanning with a phone camera before printing.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my campaign URLs or QR codes sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. URL assembly, auto-save, and QR rendering run locally in your browser without external tracking servers.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help setting up campaign tracking or custom marketing tools?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need analytics tracking setup, WordPress landing pages, or custom browser tools for your campaigns, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-qru-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(245, 158, 11, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-qru-wrap { padding: 20px 0 68px; } }
		.dnth-qru-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-qru-card { padding: 16px; border-radius: 20px; } }
		.dnth-qru-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-qru-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-qru-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #fffbeb;
			border: 1px solid #fde68a;
			color: #b45309;
			line-height: 1.2;
		}
		.dnth-qru-pill.is-blue {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-qru-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-qru-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-qru-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Channel Preset Bar */
		.dnth-qru-presets {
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
		@media (max-width: 640px) { .dnth-qru-presets { padding: 12px; border-radius: 14px; } }
		.dnth-qru-preset-lbl { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-qru-preset-btns { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-qpreset {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 13px;
			min-height: 36px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-qpreset:hover,
		.dnth-qpreset:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-qpreset.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Workspace Grid */
		.dnth-qru-grid {
			display: grid;
			grid-template-columns: 1.18fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-qru-grid { grid-template-columns: 1fr; gap: 18px; } }

		.dnth-qru-form {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-qru-form { padding: 15px; border-radius: 16px; } }
		.dnth-qfield { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
		.dnth-qfield label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-qinput,
		.dnth-qselect {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			padding: 0 12px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
		}
		.dnth-qinput:focus, .dnth-qselect:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-qrow-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
		@media (max-width: 560px) { .dnth-qrow-2 { grid-template-columns: 1fr; } }
		.dnth-qrow-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
		@media (max-width: 640px) { .dnth-qrow-3 { grid-template-columns: 1fr; } }
		.dnth-qcolor {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			padding: 3px 6px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			cursor: pointer;
		}
		.dnth-qcheck-row {
			display: flex;
			align-items: center;
			gap: 9px;
			font-size: 12.8px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
			padding: 10px 12px;
			border-radius: 12px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
		}
		.dnth-qcheck-row input {
			accent-color: #0284c7;
			width: 16px;
			height: 16px;
			flex-shrink: 0;
			cursor: pointer;
		}

		/* Output & QR Panel */
		.dnth-qru-preview {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 16px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-qru-preview { padding: 15px; border-radius: 16px; } }
		.dnth-qru-url-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 14px 16px;
			display: flex;
			flex-direction: column;
			gap: 10px;
			min-width: 0;
		}
		.dnth-qru-url-label {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
		}
		.dnth-qru-url-text {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 82px;
			padding: 12px;
			border-radius: 12px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.4px;
			line-height: 1.58;
			resize: vertical;
		}
		.dnth-qru-url-text:focus {
			outline: none;
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}
		.dnth-qru-btn-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
		@media (max-width: 480px) {
			.dnth-qru-btn-row { width: 100%; }
			.dnth-qru-copy-btn,
			.dnth-qru-sec-btn { flex: 1 1 auto; text-align: center; }
		}
		.dnth-qru-copy-btn {
			padding: 9px 15px;
			min-height: 40px;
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
		.dnth-qru-copy-btn:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); }
		.dnth-qru-copy-btn.is-copied { background: #15803d; }
		.dnth-qru-sec-btn {
			padding: 8px 13px;
			min-height: 40px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-qru-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		.dnth-qru-qr-stage {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			align-items: center;
			gap: 12px;
			min-width: 0;
		}
		.dnth-qru-canvas {
			width: 240px;
			height: 240px;
			max-width: 100%;
			border-radius: 12px;
			border: 1px solid #e2e8f0;
			box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
		}
		.dnth-qru-contrast-pill {
			font-size: 11.5px;
			font-weight: 800;
			padding: 4px 10px;
			border-radius: 999px;
			background: #ecfdf5;
			color: #047857;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-qru-contrast-pill.is-low {
			background: #fef2f2;
			color: #b91c1c;
		}
		.dnth-qru-qr-warn {
			display: none;
			font-size: 12px;
			font-weight: 700;
			color: #b45309;
			background: #fffbeb;
			border: 1px solid #fde68a;
			padding: 7px 12px;
			border-radius: 10px;
			text-align: center;
			width: 100%;
			box-sizing: border-box;
		}
		.dnth-qru-qr-caption {
			font-size: 12px;
			font-weight: 600;
			color: #64748b;
			text-align: center;
		}

		/* SEO Section Below Tool */
		.dnth-qru-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-qru-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-qru-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-qru-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-qru-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-qru-seo-card p, .dnth-qru-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-qru-seo-card p { margin: 0 0 12px; }
		.dnth-qru-seo-card ol, .dnth-qru-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-qru-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-qufaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-qufaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-qufaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-qufaq-item summary {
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
		@media (max-width: 600px) { .dnth-qufaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-qufaq-item summary::-webkit-details-marker { display: none; }
		.dnth-qufaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-qufaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #fffbeb;
			color: #b45309;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-qufaq-item[open] .dnth-qufaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-qufaq-chevron {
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
		.dnth-qufaq-item[open] .dnth-qufaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-qufaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-qufaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-qufaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-qufaq-cta-box {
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
		.dnth-qufaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-qufaq-cta-btn {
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
		.dnth-qufaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Build UTM campaign tracking links and render scannable custom QR codes locally in your browser with PNG & SVG export.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-qru-wrap">
		<div class="dnth-container">
			<div class="dnth-qru-card">
				<div class="dnth-qru-topbar">
					<div class="dnth-qru-pills">
						<span class="dnth-qru-pill"><?php esc_html_e( 'UTM & QR Studio Pro', 'devnahian' ); ?></span>
						<span class="dnth-qru-pill is-blue"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-qru-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-qru-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-qru-note"><?php esc_html_e( 'ISO-18004 QR codes, UTM builder & auto-save', 'devnahian' ); ?></span>
				</div>

				<!-- Channel Presets -->
				<div class="dnth-qru-presets">
					<span class="dnth-qru-preset-lbl"><?php esc_html_e( 'Channel Presets:', 'devnahian' ); ?></span>
					<div class="dnth-qru-preset-btns" role="group" aria-label="<?php esc_attr_e( 'UTM channel presets', 'devnahian' ); ?>">
						<button type="button" class="dnth-qpreset is-active" data-qpreset="newsletter"><?php esc_html_e( 'Newsletter', 'devnahian' ); ?></button>
						<button type="button" class="dnth-qpreset" data-qpreset="social"><?php esc_html_e( 'Social Post', 'devnahian' ); ?></button>
						<button type="button" class="dnth-qpreset" data-qpreset="ads"><?php esc_html_e( 'Paid Ads', 'devnahian' ); ?></button>
						<button type="button" class="dnth-qpreset" data-qpreset="print"><?php esc_html_e( 'Print QR', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-qru-grid">
					<!-- UTM & QR Settings Form -->
					<div class="dnth-qru-form">
						<div class="dnth-qfield">
							<label for="dnth-qru-base"><?php esc_html_e( 'Destination Website URL', 'devnahian' ); ?></label>
							<input type="url" id="dnth-qru-base" class="dnth-qinput" value="<?php echo esc_attr( $default_base_url ); ?>" placeholder="https://example.com/landing-page/" />
						</div>

						<div class="dnth-qrow-2">
							<div class="dnth-qfield">
								<label for="dnth-qru-source"><?php esc_html_e( 'Campaign Source (utm_source)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-qru-source" class="dnth-qinput" value="newsletter" placeholder="e.g. newsletter, linkedin, qr" />
							</div>
							<div class="dnth-qfield">
								<label for="dnth-qru-medium"><?php esc_html_e( 'Campaign Medium (utm_medium)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-qru-medium" class="dnth-qinput" value="email" placeholder="e.g. email, social, cpc, print" />
							</div>
						</div>

						<div class="dnth-qrow-2">
							<div class="dnth-qfield">
								<label for="dnth-qru-campaign"><?php esc_html_e( 'Campaign Name (utm_campaign)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-qru-campaign" class="dnth-qinput" value="launch-promo" placeholder="e.g. spring-promo" />
							</div>
							<div class="dnth-qfield">
								<label for="dnth-qru-content"><?php esc_html_e( 'Ad / Link Content (utm_content)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-qru-content" class="dnth-qinput" value="" placeholder="Optional (e.g. top-cta)" />
							</div>
						</div>

						<div class="dnth-qfield">
							<label for="dnth-qru-term"><?php esc_html_e( 'Campaign Term (utm_term)', 'devnahian' ); ?></label>
							<input type="text" id="dnth-qru-term" class="dnth-qinput" value="" placeholder="Optional keyword or segment" />
						</div>

						<label class="dnth-qcheck-row">
							<input type="checkbox" id="dnth-qru-clean-case" checked />
							<span><?php esc_html_e( 'Auto-lowercase & convert spaces to hyphens in UTM tags', 'devnahian' ); ?></span>
						</label>

						<div class="dnth-qrow-3">
							<div class="dnth-qfield">
								<label for="dnth-qru-fg"><?php esc_html_e( 'QR Dark Color', 'devnahian' ); ?></label>
								<input type="color" id="dnth-qru-fg" class="dnth-qcolor" value="#0f172a" />
							</div>
							<div class="dnth-qfield">
								<label for="dnth-qru-bg"><?php esc_html_e( 'QR Light Color', 'devnahian' ); ?></label>
								<input type="color" id="dnth-qru-bg" class="dnth-qcolor" value="#ffffff" />
							</div>
							<div class="dnth-qfield">
								<label for="dnth-qru-dot-style"><?php esc_html_e( 'Module Style', 'devnahian' ); ?></label>
								<select id="dnth-qru-dot-style" class="dnth-qselect">
									<option value="square" selected><?php esc_html_e( 'Classic Square', 'devnahian' ); ?></option>
									<option value="dots"><?php esc_html_e( 'Rounded Dots', 'devnahian' ); ?></option>
								</select>
							</div>
						</div>

						<div class="dnth-qfield">
							<label for="dnth-qru-size"><?php esc_html_e( 'PNG Export Resolution', 'devnahian' ); ?></label>
							<select id="dnth-qru-size" class="dnth-qselect">
								<option value="300">300 &times; 300 px (Web)</option>
								<option value="512" selected>512 &times; 512 px (Standard)</option>
								<option value="1024">1024 &times; 1024 px (Print HD)</option>
							</select>
						</div>
					</div>

					<!-- Generated URL & QR Preview -->
					<div class="dnth-qru-preview">
						<div class="dnth-qru-url-box">
							<span class="dnth-qru-url-label"><?php esc_html_e( 'Generated Campaign URL', 'devnahian' ); ?></span>
							<textarea id="dnth-qru-output" class="dnth-qru-url-text" aria-label="<?php esc_attr_e( 'Generated UTM tracking URL', 'devnahian' ); ?>"></textarea>
							<div class="dnth-qru-btn-row">
								<button type="button" class="dnth-qru-copy-btn" id="dnth-qru-copy-btn">
									<span id="dnth-qru-copy-label"><?php esc_html_e( 'Copy URL', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-qru-sec-btn" id="dnth-qru-open-btn"><?php esc_html_e( 'Test Link', 'devnahian' ); ?> &#8599;</button>
								<button type="button" class="dnth-qru-sec-btn" id="dnth-qru-reset-btn"><?php esc_html_e( 'Reset', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-qru-qr-stage">
							<canvas id="dnth-qru-canvas" class="dnth-qru-canvas" width="260" height="260" aria-label="<?php esc_attr_e( 'Generated QR code preview', 'devnahian' ); ?>"></canvas>
							<span class="dnth-qru-contrast-pill" id="dnth-qru-contrast-pill">Contrast 21.0:1</span>
							<div class="dnth-qru-qr-warn" id="dnth-qru-qr-warn"><?php esc_html_e( 'Low color contrast: Use a darker foreground and lighter background for reliable scanning.', 'devnahian' ); ?></div>
							<div class="dnth-qru-btn-row">
								<button type="button" class="dnth-qru-copy-btn" id="dnth-qru-dl-qr"><?php esc_html_e( 'Download PNG', 'devnahian' ); ?></button>
								<button type="button" class="dnth-qru-sec-btn" id="dnth-qru-dl-svg"><?php esc_html_e( 'Download SVG', 'devnahian' ); ?></button>
							</div>
							<span class="dnth-qru-qr-caption" id="dnth-qru-qr-note"><?php esc_html_e( 'ISO-18004 scannable QR • Test scan with your phone camera.', 'devnahian' ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & Marketing Guide -->
			<div class="dnth-qru-seo">
				<div class="dnth-qru-seo-grid">
					<div class="dnth-qru-seo-card">
						<h2><?php esc_html_e( 'How to Build Campaign URLs & QR Codes', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Your Destination URL:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Paste the full target page URL including https://.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Fill Core UTM Parameters:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Set utm_source (where traffic comes from), utm_medium (channel type), and utm_campaign (campaign name).', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy Link or Download PNG / SVG:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the tagged URL for digital links or download a high-resolution PNG or vector SVG for print and signage.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-qru-seo-card">
						<h2><?php esc_html_e( 'Tracking & QR Scannability Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Naming Consistent:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use lowercase letters and hyphens consistently so analytics reports do not split identical channels into separate rows.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Avoid UTM Tags on Internal Links:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Do not tag internal navigation or internal post links with UTM parameters, as doing so can distort referral attribution.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Preserve High Contrast:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Always pair a dark QR foreground with a light background and leave clean margin around the code.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-qru-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-qufaq-list" id="dnth-qru-faq">
						<details class="dnth-qufaq-item" open>
							<summary>
								<span class="dnth-qufaq-q-left">
									<span class="dnth-qufaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
									</span>
									<span><?php esc_html_e( 'What are UTM parameters used for in campaign links?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-qufaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-qufaq-answer">
								<p><?php esc_html_e( 'UTM tags attach structured source, medium, and campaign parameters to a URL so analytics platforms can measure campaign traffic.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-qufaq-item">
							<summary>
								<span class="dnth-qufaq-q-left">
									<span class="dnth-qufaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Should I use UTM tags on internal links within my own site?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-qufaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-qufaq-answer">
								<p><?php esc_html_e( 'No. Use UTM parameters for external traffic sources and campaigns rather than internal site-to-site links.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-qufaq-item">
							<summary>
								<span class="dnth-qufaq-q-left">
									<span class="dnth-qufaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I keep a custom-colored QR code easy to scan?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-qufaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-qufaq-answer">
								<p><?php esc_html_e( 'Use high contrast between dark and light colors, keep surrounding margin clear, and scan-test the downloaded image before publishing.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-qufaq-item">
							<summary>
								<span class="dnth-qufaq-q-left">
									<span class="dnth-qufaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my campaign URLs or QR codes sent to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-qufaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-qufaq-answer">
								<p><?php esc_html_e( 'No. URL assembly, auto-save, and QR rendering run locally in your browser without external tracking servers.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-qufaq-item">
							<summary>
								<span class="dnth-qufaq-q-left">
									<span class="dnth-qufaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help setting up campaign tracking or custom marketing tools?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-qufaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-qufaq-answer">
								<p><?php esc_html_e( 'Yes. If you need analytics tracking setup, WordPress landing pages, or custom browser tools for your campaigns, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-qufaq-cta-box">
									<span class="dnth-qufaq-cta-text"><?php esc_html_e( 'Need campaign landing pages, tracking setup, or a custom tool?', 'devnahian' ); ?></span>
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

			var presetBtns = document.querySelectorAll('.dnth-qpreset');
			var baseInput = document.getElementById('dnth-qru-base');
			var sourceInput = document.getElementById('dnth-qru-source');
			var mediumInput = document.getElementById('dnth-qru-medium');
			var campaignInput = document.getElementById('dnth-qru-campaign');
			var contentInput = document.getElementById('dnth-qru-content');
			var termInput = document.getElementById('dnth-qru-term');
			var cleanCaseCheck = document.getElementById('dnth-qru-clean-case');
			var fgInput = document.getElementById('dnth-qru-fg');
			var bgInput = document.getElementById('dnth-qru-bg');
			var dotStyleSelect = document.getElementById('dnth-qru-dot-style');
			var sizeSelect = document.getElementById('dnth-qru-size');

			var outArea = document.getElementById('dnth-qru-output');
			var copyBtn = document.getElementById('dnth-qru-copy-btn');
			var copyLabel = document.getElementById('dnth-qru-copy-label');
			var openBtn = document.getElementById('dnth-qru-open-btn');
			var resetBtn = document.getElementById('dnth-qru-reset-btn');
			var canvas = document.getElementById('dnth-qru-canvas');
			var dlQrBtn = document.getElementById('dnth-qru-dl-qr');
			var dlSvgBtn = document.getElementById('dnth-qru-dl-svg');
			var contrastPill = document.getElementById('dnth-qru-contrast-pill');
			var qrWarn = document.getElementById('dnth-qru-qr-warn');
			var qrNote = document.getElementById('dnth-qru-qr-note');
			var faqDetails = document.querySelectorAll('#dnth-qru-faq details.dnth-qufaq-item');

			var draftKey = 'dnth_qr_utm_builder_v1';
			var latestMatrix = null;

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function saveLocalState() {
				try {
					localStorage.setItem(draftKey, JSON.stringify({
						base: baseInput ? baseInput.value : '',
						source: sourceInput ? sourceInput.value : '',
						medium: mediumInput ? mediumInput.value : '',
						campaign: campaignInput ? campaignInput.value : '',
						content: contentInput ? contentInput.value : '',
						term: termInput ? termInput.value : '',
						cleanCase: !!(cleanCaseCheck && cleanCaseCheck.checked),
						fg: fgInput ? fgInput.value : '#0f172a',
						bg: bgInput ? bgInput.value : '#ffffff',
						dotStyle: dotStyleSelect ? dotStyleSelect.value : 'square',
						size: sizeSelect ? sizeSelect.value : '512'
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(draftKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (baseInput && typeof st.base === 'string') baseInput.value = st.base;
					if (sourceInput && typeof st.source === 'string') sourceInput.value = st.source;
					if (mediumInput && typeof st.medium === 'string') mediumInput.value = st.medium;
					if (campaignInput && typeof st.campaign === 'string') campaignInput.value = st.campaign;
					if (contentInput && typeof st.content === 'string') contentInput.value = st.content;
					if (termInput && typeof st.term === 'string') termInput.value = st.term;
					if (cleanCaseCheck && typeof st.cleanCase === 'boolean') cleanCaseCheck.checked = st.cleanCase;
					if (fgInput && typeof st.fg === 'string') fgInput.value = st.fg;
					if (bgInput && typeof st.bg === 'string') bgInput.value = st.bg;
					if (dotStyleSelect && typeof st.dotStyle === 'string') dotStyleSelect.value = st.dotStyle;
					if (sizeSelect && typeof st.size === 'string') sizeSelect.value = st.size;
				} catch (e) {}
			}

			/* ==========================================================================
			   ISO/IEC 18004 Compliant QR Code Generator (Versions 1-12, Byte Mode, ECC L)
			   ========================================================================== */
			var QRCodeGen = (function() {
				var EXP = new Array(256);
				var LOG = new Array(256);
				for (var i = 0; i < 8; i++) EXP[i] = 1 << i;
				for (var i = 8; i < 256; i++) EXP[i] = EXP[i - 4] ^ EXP[i - 5] ^ EXP[i - 6] ^ EXP[i - 8];
				for (var i = 0; i < 255; i++) LOG[EXP[i]] = i;

				function glog(n) { return LOG[n]; }
				function gexp(n) {
					while (n < 0) n += 255;
					while (n >= 256) n -= 255;
					return EXP[n];
				}

				function Poly(num, shift) {
					var offset = 0;
					while (offset < num.length && num[offset] === 0) offset++;
					this.num = new Array(num.length - offset + shift);
					for (var i = 0; i < num.length - offset; i++) this.num[i] = num[i + offset];
					for (var j = num.length - offset; j < this.num.length; j++) this.num[j] = 0;
				}
				Poly.prototype.get = function(i) { return this.num[i]; };
				Poly.prototype.getLength = function() { return this.num.length; };
				Poly.prototype.multiply = function(e) {
					var num = new Array(this.getLength() + e.getLength() - 1).fill(0);
					for (var i = 0; i < this.getLength(); i++) {
						for (var j = 0; j < e.getLength(); j++) {
							num[i + j] ^= gexp(glog(this.get(i)) + glog(e.get(j)));
						}
					}
					return new Poly(num, 0);
				};
				Poly.prototype.mod = function(e) {
					if (this.getLength() - e.getLength() < 0) return this;
					var ratio = glog(this.get(0)) - glog(e.get(0));
					var num = this.num.slice();
					for (var i = 0; i < e.getLength(); i++) {
						num[i] ^= gexp(glog(e.get(i)) + ratio);
					}
					return new Poly(num, 0).mod(e);
				};

				function getErrorCorrectPolynomial(ecLength) {
					var a = new Poly([1], 0);
					for (var i = 0; i < ecLength; i++) {
						a = a.multiply(new Poly([1, gexp(i)], 0));
					}
					return a;
				}

				var RS_BLOCKS_L = [
					null,
					[[1, 26, 19]],
					[[1, 44, 34]],
					[[1, 70, 55]],
					[[1, 100, 80]],
					[[1, 134, 108]],
					[[2, 86, 68]],
					[[2, 98, 78]],
					[[2, 121, 97]],
					[[2, 146, 116]],
					[[2, 86, 68], [2, 87, 69]],
					[[4, 101, 81]],
					[[2, 116, 92], [2, 117, 93]]
				];

				var ALIGNMENT_POS = [
					[], [], [6, 18], [6, 22], [6, 26], [6, 30], [6, 34],
					[6, 22, 38], [6, 24, 42], [6, 26, 46], [6, 28, 50], [6, 30, 54], [6, 32, 58]
				];

				function getBCHDigit(data) {
					var digit = 0;
					while (data !== 0) { digit++; data >>>= 1; }
					return digit;
				}
				function getBCHTypeInfo(data) {
					var d = data << 10;
					while (getBCHDigit(d) - getBCHDigit(0x537) >= 0) {
						d ^= (0x537 << (getBCHDigit(d) - getBCHDigit(0x537)));
					}
					return ((data << 10) | d) ^ 0x5412;
				}
				function getBCHTypeNumber(data) {
					var d = data << 12;
					while (getBCHDigit(d) - getBCHDigit(0x1f25) >= 0) {
						d ^= (0x1f25 << (getBCHDigit(d) - getBCHDigit(0x1f25)));
					}
					return (data << 12) | d;
				}

				function generate(text) {
					var bytes = [];
					for (var i = 0; i < text.length; i++) {
						var code = text.charCodeAt(i);
						if (code < 0x80) bytes.push(code);
						else if (code < 0x800) {
							bytes.push(0xc0 | (code >> 6), 0x80 | (code & 0x3f));
						} else {
							bytes.push(0xe0 | (code >> 12), 0x80 | ((code >> 6) & 0x3f), 0x80 | (code & 0x3f));
						}
					}

					var version = 1;
					for (var v = 1; v <= 12; v++) {
						var blocks = RS_BLOCKS_L[v];
						var cap = 0;
						blocks.forEach(function(b) { cap += b[0] * b[2]; });
						var headerBytes = v >= 10 ? 3 : 2;
						if (bytes.length + headerBytes <= cap) {
							version = v;
							break;
						}
						if (v === 12) version = 12;
					}

					var rsBlocks = [];
					RS_BLOCKS_L[version].forEach(function(b) {
						for (var c = 0; c < b[0]; c++) rsBlocks.push({ total: b[1], data: b[2] });
					});

					var totalDataCount = rsBlocks.reduce(function(acc, b) { return acc + b.data; }, 0);
					var buffer = [];
					function putBits(num, len) {
						for (var i = 0; i < len; i++) {
							buffer.push(((num >>> (len - i - 1)) & 1) === 1);
						}
					}

					putBits(4, 4);
					putBits(Math.min(bytes.length, totalDataCount - 3), version >= 10 ? 16 : 8);
					for (var i = 0; i < bytes.length && buffer.length + 8 <= totalDataCount * 8; i++) {
						putBits(bytes[i], 8);
					}
					if (buffer.length + 4 <= totalDataCount * 8) putBits(0, 4);
					while (buffer.length % 8 !== 0) buffer.push(false);
					var padToggle = true;
					while (buffer.length < totalDataCount * 8) {
						putBits(padToggle ? 0xec : 0x11, 8);
						padToggle = !padToggle;
					}

					var dataBytes = [];
					for (var i = 0; i < buffer.length; i += 8) {
						var b = 0;
						for (var j = 0; j < 8; j++) if (buffer[i + j]) b |= (1 << (7 - j));
						dataBytes.push(b);
					}

					var offset = 0;
					var maxDc = 0, maxEc = 0;
					var dcdata = [], ecdata = [];
					for (var r = 0; r < rsBlocks.length; r++) {
						var dcCount = rsBlocks[r].data;
						var ecCount = rsBlocks[r].total - dcCount;
						maxDc = Math.max(maxDc, dcCount);
						maxEc = Math.max(maxEc, ecCount);
						dcdata[r] = dataBytes.slice(offset, offset + dcCount);
						offset += dcCount;

						var rsPoly = getErrorCorrectPolynomial(ecCount);
						var rawPoly = new Poly(dcdata[r], rsPoly.getLength() - 1);
						var modPoly = rawPoly.mod(rsPoly);
						ecdata[r] = new Array(rsPoly.getLength() - 1);
						for (var i = 0; i < ecdata[r].length; i++) {
							var modIndex = i + modPoly.getLength() - ecdata[r].length;
							ecdata[r][i] = modIndex >= 0 ? modPoly.get(modIndex) : 0;
						}
					}

					var finalBytes = [];
					for (var i = 0; i < maxDc; i++) {
						for (var r = 0; r < rsBlocks.length; r++) {
							if (i < dcdata[r].length) finalBytes.push(dcdata[r][i]);
						}
					}
					for (var i = 0; i < maxEc; i++) {
						for (var r = 0; r < rsBlocks.length; r++) {
							if (i < ecdata[r].length) finalBytes.push(ecdata[r][i]);
						}
					}

					var moduleCount = version * 4 + 17;
					var modules = Array.from({ length: moduleCount }, function() { return new Array(moduleCount).fill(null); });

					function setupFinder(row, col) {
						for (var r = -1; r <= 7; r++) {
							if (row + r <= -1 || moduleCount <= row + r) continue;
							for (var c = -1; c <= 7; c++) {
								if (col + c <= -1 || moduleCount <= col + c) continue;
								var on = (0 <= r && r <= 6 && (c === 0 || c === 6)) ||
										 (0 <= c && c <= 6 && (r === 0 || r === 6)) ||
										 (2 <= r && r <= 4 && 2 <= c && c <= 4);
								modules[row + r][col + c] = on;
							}
						}
					}
					setupFinder(0, 0);
					setupFinder(moduleCount - 7, 0);
					setupFinder(0, moduleCount - 7);

					var alignPos = ALIGNMENT_POS[version];
					for (var i = 0; i < alignPos.length; i++) {
						for (var j = 0; j < alignPos.length; j++) {
							var row = alignPos[i], col = alignPos[j];
							if (modules[row][col] !== null) continue;
							for (var r = -2; r <= 2; r++) {
								for (var c = -2; c <= 2; c++) {
									modules[row + r][col + c] = (r === -2 || r === 2 || c === -2 || c === 2 || (r === 0 && c === 0));
								}
							}
						}
					}

					for (var r = 8; r < moduleCount - 8; r++) {
						if (modules[r][6] === null) modules[r][6] = (r % 2 === 0);
					}
					for (var c = 8; c < moduleCount - 8; c++) {
						if (modules[6][c] === null) modules[6][c] = (c % 2 === 0);
					}

					var typeBits = getBCHTypeInfo((1 << 3) | 0);
					for (var i = 0; i < 15; i++) {
						var mod = ((typeBits >> i) & 1) === 1;
						if (i < 6) modules[i][8] = mod;
						else if (i < 8) modules[i + 1][8] = mod;
						else modules[moduleCount - 15 + i][8] = mod;

						if (i < 8) modules[8][moduleCount - i - 1] = mod;
						else if (i < 9) modules[8][15 - i - 1 + 1] = mod;
						else modules[8][15 - i - 1] = mod;
					}
					modules[moduleCount - 8][8] = true;

					if (version >= 7) {
						var vBits = getBCHTypeNumber(version);
						for (var i = 0; i < 18; i++) {
							var mod = ((vBits >> i) & 1) === 1;
							modules[Math.floor(i / 3)][i % 3 + moduleCount - 8 - 3] = mod;
							modules[i % 3 + moduleCount - 8 - 3][Math.floor(i / 3)] = mod;
						}
					}

					var inc = -1;
					var row = moduleCount - 1;
					var bitIndex = 7;
					var byteIndex = 0;
					for (var col = moduleCount - 1; col > 0; col -= 2) {
						if (col === 6) col--;
						while (true) {
							for (var c = 0; c < 2; c++) {
								if (modules[row][col - c] === null) {
									var dark = false;
									if (byteIndex < finalBytes.length) {
										dark = (((finalBytes[byteIndex] >>> bitIndex) & 1) === 1);
									}
									if ((row + col - c) % 2 === 0) dark = !dark;
									modules[row][col - c] = dark;
									bitIndex--;
									if (bitIndex === -1) { byteIndex++; bitIndex = 7; }
								}
							}
							row += inc;
							if (row < 0 || moduleCount <= row) {
								row -= inc;
								inc = -inc;
								break;
							}
						}
					}
					return modules;
				}

				return { generate: generate };
			})();

			var initialBase = <?php echo wp_json_encode( $default_base_url ); ?>;
			var channelPresets = {
				newsletter: { source: 'newsletter', medium: 'email', campaign: 'launch-promo', content: 'header-link', term: '' },
				social: { source: 'linkedin', medium: 'social', campaign: 'tools-spotlight', content: 'post-link', term: '' },
				ads: { source: 'google', medium: 'cpc', campaign: 'brand-search', content: 'ad-1', term: 'wordpress-tools' },
				print: { source: 'qr-code', medium: 'print', campaign: 'event-flyer', content: 'booth-card', term: '' }
			};

			function cleanParam(val) {
				var s = String(val || '').trim();
				if (cleanCaseCheck && cleanCaseCheck.checked) {
					s = s.toLowerCase().replace(/\s+/g, '-');
				}
				return s;
			}

			function buildUtmUrl() {
				var rawBase = baseInput ? baseInput.value.trim() : '';
				if (!rawBase) return '';

				var normalized = rawBase;
				if (!/^https?:\/\//i.test(normalized)) {
					normalized = 'https://' + normalized;
				}

				var params = [
					['utm_source', cleanParam(sourceInput ? sourceInput.value : '')],
					['utm_medium', cleanParam(mediumInput ? mediumInput.value : '')],
					['utm_campaign', cleanParam(campaignInput ? campaignInput.value : '')],
					['utm_content', cleanParam(contentInput ? contentInput.value : '')],
					['utm_term', cleanParam(termInput ? termInput.value : '')]
				];

				var hashIdx = normalized.indexOf('#');
				var hashPart = '';
				var cleanUrl = normalized;
				if (hashIdx !== -1) {
					hashPart = normalized.slice(hashIdx);
					cleanUrl = normalized.slice(0, hashIdx);
				}

				var qIdx = cleanUrl.indexOf('?');
				var pathPart = qIdx !== -1 ? cleanUrl.slice(0, qIdx) : cleanUrl;
				var existingQuery = qIdx !== -1 ? cleanUrl.slice(qIdx + 1) : '';

				var keptPairs = [];
				if (existingQuery) {
					var utmKeys = { utm_source: 1, utm_medium: 1, utm_campaign: 1, utm_content: 1, utm_term: 1 };
					existingQuery.split('&').forEach(function(seg) {
						if (!seg) return;
						var eq = seg.indexOf('=');
						var k = eq !== -1 ? decodeURIComponent(seg.slice(0, eq)) : decodeURIComponent(seg);
						if (!utmKeys[k]) keptPairs.push(seg);
					});
				}

				params.forEach(function(pair) {
					if (pair[1]) {
						keptPairs.push(encodeURIComponent(pair[0]) + '=' + encodeURIComponent(pair[1]));
					}
				});

				if (!keptPairs.length) return pathPart + hashPart;
				return pathPart + '?' + keptPairs.join('&') + hashPart;
			}

			function hexLum(hex) {
				var c = String(hex || '#000000').replace('#', '');
				var r = parseInt(c.slice(0, 2), 16) / 255;
				var g = parseInt(c.slice(2, 4), 16) / 255;
				var b = parseInt(c.slice(4, 6), 16) / 255;
				var arr = [r, g, b].map(function(v) { return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); });
				return 0.2126 * arr[0] + 0.7152 * arr[1] + 0.0722 * arr[2];
			}

			function isFinderModule(r, c, count) {
				return (r < 7 && c < 7) || (r < 7 && c >= count - 7) || (r >= count - 7 && c < 7);
			}

			function drawMatrixOnCanvas(targetCanvas, matrix, pxSize, fg, bg, dotStyle) {
				targetCanvas.width = pxSize;
				targetCanvas.height = pxSize;
				var ctx = targetCanvas.getContext('2d');
				ctx.fillStyle = bg;
				ctx.fillRect(0, 0, pxSize, pxSize);

				var count = matrix.length;
				var quietModules = 4;
				var totalModules = count + quietModules * 2;
				var cell = pxSize / totalModules;

				ctx.fillStyle = fg;
				for (var r = 0; r < count; r++) {
					for (var c = 0; c < count; c++) {
						if (!matrix[r][c]) continue;
						var x = (c + quietModules) * cell;
						var y = (r + quietModules) * cell;
						if (dotStyle === 'dots' && !isFinderModule(r, c, count)) {
							ctx.beginPath();
							ctx.arc(x + cell / 2, y + cell / 2, cell * 0.42, 0, Math.PI * 2);
							ctx.fill();
						} else {
							ctx.fillRect(Math.floor(x), Math.floor(y), Math.ceil(cell), Math.ceil(cell));
						}
					}
				}
			}

			function renderQr(payloadText) {
				if (!canvas) return;
				var fg = fgInput ? fgInput.value : '#0f172a';
				var bg = bgInput ? bgInput.value : '#ffffff';
				var dotStyle = dotStyleSelect ? dotStyleSelect.value : 'square';

				var l1 = hexLum(fg);
				var l2 = hexLum(bg);
				var ratio = (Math.max(l1, l2) + 0.05) / (Math.min(l1, l2) + 0.05);
				var isLow = (ratio < 3.0 || l1 > l2);

				if (contrastPill) {
					contrastPill.textContent = 'Contrast ' + ratio.toFixed(1) + ':1';
					contrastPill.classList.toggle('is-low', isLow);
				}
				if (qrWarn) {
					qrWarn.style.display = isLow ? 'block' : 'none';
				}

				var matrix = QRCodeGen.generate(payloadText || 'https://example.com');
				latestMatrix = matrix;
				drawMatrixOnCanvas(canvas, matrix, 260, fg, bg, dotStyle);

				if (qrNote) {
					qrNote.textContent = 'Encoded ' + (payloadText ? payloadText.length : 0) + ' chars • ISO-18004 Scannable QR';
				}
			}

			function syncAll(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				var url = buildUtmUrl();
				if (outArea) outArea.value = url;
				renderQr(url);
				saveLocalState();
			}

			loadLocalState();

			presetBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var key = btn.getAttribute('data-qpreset');
					var p = channelPresets[key];
					if (!p) return;
					presetBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');

					if (sourceInput) sourceInput.value = p.source;
					if (mediumInput) mediumInput.value = p.medium;
					if (campaignInput) campaignInput.value = p.campaign;
					if (contentInput) contentInput.value = p.content;
					if (termInput) termInput.value = p.term;
					syncAll(true);
				});
			});

			[baseInput, sourceInput, mediumInput, campaignInput, contentInput, termInput, cleanCaseCheck, fgInput, bgInput, dotStyleSelect, sizeSelect].forEach(function(el) {
				if (!el) return;
				var evt = (el.type === 'color' || el.type === 'checkbox' || el.tagName === 'SELECT') ? 'change' : 'input';
				el.addEventListener(evt, function() { syncAll(true); });
			});

			if (outArea) {
				outArea.addEventListener('input', function() {
					renderQr(outArea.value.trim());
				});
			}

			if (openBtn && outArea) {
				openBtn.addEventListener('click', function() {
					var val = outArea.value.trim();
					if (val && /^https?:\/\//i.test(val)) {
						recordToolUsage();
						window.open(val, '_blank', 'noopener,noreferrer');
					}
				});
			}

			if (copyBtn && outArea) {
				copyBtn.addEventListener('click', function() {
					var val = outArea.value;
					if (!val) return;
					recordToolUsage();

					var onCopied = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy URL';
						}, 1500);
					};

					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(val).then(onCopied).catch(function() {
							outArea.select();
							try { document.execCommand('copy'); } catch (e) {}
							onCopied();
						});
					} else {
						outArea.select();
						try { document.execCommand('copy'); } catch (e) {}
						onCopied();
					}
				});
			}

			if (resetBtn) {
				resetBtn.addEventListener('click', function() {
					if (baseInput) baseInput.value = initialBase;
					var firstPreset = document.querySelector('.dnth-qpreset[data-qpreset="newsletter"]');
					if (firstPreset) {
						presetBtns.forEach(function(b) { b.classList.remove('is-active'); });
						firstPreset.classList.add('is-active');
					}
					if (sourceInput) sourceInput.value = 'newsletter';
					if (mediumInput) mediumInput.value = 'email';
					if (campaignInput) campaignInput.value = 'launch-promo';
					if (contentInput) contentInput.value = '';
					if (termInput) termInput.value = '';
					if (cleanCaseCheck) cleanCaseCheck.checked = true;
					if (fgInput) fgInput.value = '#0f172a';
					if (bgInput) bgInput.value = '#ffffff';
					if (dotStyleSelect) dotStyleSelect.value = 'square';
					if (sizeSelect) sizeSelect.value = '512';
					syncAll(true);
				});
			}

			if (dlQrBtn) {
				dlQrBtn.addEventListener('click', function() {
					if (!latestMatrix) return;
					recordToolUsage();
					var exportSize = sizeSelect ? (parseInt(sizeSelect.value, 10) || 512) : 512;
					var fg = fgInput ? fgInput.value : '#0f172a';
					var bg = bgInput ? bgInput.value : '#ffffff';
					var dotStyle = dotStyleSelect ? dotStyleSelect.value : 'square';

					var exportCanvas = document.createElement('canvas');
					drawMatrixOnCanvas(exportCanvas, latestMatrix, exportSize, fg, bg, dotStyle);

					var dataUrl = exportCanvas.toDataURL('image/png');
					var a = document.createElement('a');
					a.href = dataUrl;
					a.download = 'utm-qr-code-' + exportSize + 'px.png';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
				});
			}

			if (dlSvgBtn) {
				dlSvgBtn.addEventListener('click', function() {
					if (!latestMatrix) return;
					recordToolUsage();
					var fg = fgInput ? fgInput.value : '#0f172a';
					var bg = bgInput ? bgInput.value : '#ffffff';
					var dotStyle = dotStyleSelect ? dotStyleSelect.value : 'square';
					var count = latestMatrix.length;
					var quiet = 4;
					var total = count + quiet * 2;
					var shapes = [];
					for (var r = 0; r < count; r++) {
						for (var c = 0; c < count; c++) {
							if (!latestMatrix[r][c]) continue;
							var x = c + quiet;
							var y = r + quiet;
							if (dotStyle === 'dots' && !isFinderModule(r, c, count)) {
								shapes.push('<circle cx="' + (x + 0.5).toFixed(2) + '" cy="' + (y + 0.5).toFixed(2) + '" r="0.42" />');
							} else {
								shapes.push('<rect x="' + x + '" y="' + y + '" width="1" height="1" />');
							}
						}
					}
					var svgContent = [
						'<?xml version="1.0" encoding="UTF-8"?>',
						'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + total + ' ' + total + '" shape-rendering="geometricPrecision">',
						'<rect width="100%" height="100%" fill="' + bg + '" />',
						'<g fill="' + fg + '">',
						shapes.join(''),
						'</g>',
						'</svg>'
					].join('\n');

					var blob = new Blob([svgContent], { type: 'image/svg+xml;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = 'utm-qr-code.svg';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
				});
			}

			syncAll(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();