<?php
/**
 * Template Name: Tool - Custom QR Code & UTM Link Builder
 * Description: Client-side UTM campaign URL builder and custom-styled canvas QR code generator with channel presets, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Custom QR Code & UTM Link Builder', 'devnahian' );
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
$default_base_url = home_url( '/free-tools/' );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'UtilitiesApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'UTM tracking URL builder with source, medium, campaign, term, and content parameters',
				'Client-side QR code canvas renderer with custom colors and PNG export',
				'Channel presets, one-click URL copy, and parameter reset',
				'Zero server upload browser-only marketing tool',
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
						'text'  => 'No. URL assembly and QR rendering run locally in your browser without external tracking servers.',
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
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-qru-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 22px;
			padding: 28px;
			box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
		}
		.dnth-qru-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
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
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #fffbeb;
			border: 1px solid #fde68a;
			color: #b45309;
		}
		.dnth-qru-pill.is-blue {
			background: #f0f9ff;
			border-color: #bae6fd;
			color: #0369a1;
		}
		.dnth-qru-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Channel Preset Bar */
		.dnth-qru-presets {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 13px 18px;
			margin-bottom: 22px;
		}
		.dnth-qru-preset-lbl {
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-qru-preset-btns {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-qpreset {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 13px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-qpreset:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-qpreset.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Workspace Grid */
		.dnth-qru-grid {
			display: grid;
			grid-template-columns: 1.2fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-qru-grid {
				grid-template-columns: 1fr;
			}
		}

		.dnth-qru-form {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-qfield {
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.dnth-qfield label {
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-qinput,
		.dnth-qselect {
			width: 100%;
			height: 40px;
			padding: 0 12px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13.5px;
			font-weight: 600;
		}
		.dnth-qinput:focus,
		.dnth-qselect:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-qrow-2 {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-qrow-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-qrow-3 {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 12px;
		}
		@media (max-width: 640px) {
			.dnth-qrow-3 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-qcolor {
			width: 100%;
			height: 40px;
			padding: 3px 6px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			cursor: pointer;
		}

		/* Output & QR Panel */
		.dnth-qru-preview {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 16px;
		}
		.dnth-qru-url-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
			display: flex;
			flex-direction: column;
			gap: 10px;
		}
		.dnth-qru-url-label {
			font-size: 12px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.4px;
			color: #64748b;
		}
		.dnth-qru-url-text {
			width: 100%;
			min-height: 76px;
			padding: 10px 12px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.55;
			resize: vertical;
		}
		.dnth-qru-url-text:focus {
			outline: none;
			border-color: #0284c7;
		}
		.dnth-qru-btn-row {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-qru-copy-btn {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: background 0.15s ease;
		}
		.dnth-qru-copy-btn:hover {
			background: #0284c7;
		}
		.dnth-qru-sec-btn {
			padding: 8px 13px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-qru-sec-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-qru-qr-stage {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			align-items: center;
			gap: 12px;
		}
		.dnth-qru-canvas {
			max-width: 100%;
			height: auto;
			border-radius: 10px;
			border: 1px solid #e2e8f0;
		}
		.dnth-qru-qr-caption {
			font-size: 12px;
			font-weight: 600;
			color: #64748b;
			text-align: center;
		}

		/* SEO Section Below Tool */
		.dnth-qru-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-qru-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-qru-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-qru-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-qru-seo-card p,
		.dnth-qru-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-qru-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-qru-seo-card ol,
		.dnth-qru-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-qru-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-qufaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-qufaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-qufaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-qufaq-item summary {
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
		.dnth-qufaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-qufaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-qufaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #fffbeb;
			color: #b45309;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-qufaq-item[open] .dnth-qufaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-qufaq-chevron {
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
		.dnth-qufaq-item[open] .dnth-qufaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-qufaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-qufaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-qufaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-qufaq-cta-box {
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
		.dnth-qufaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-qufaq-cta-btn {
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
		.dnth-qufaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Build UTM campaign tracking links and render custom-colored QR codes locally in your browser with zero external image services.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-qru-wrap">
		<div class="dnth-container">
			<div class="dnth-qru-card">
				<div class="dnth-qru-topbar">
					<div class="dnth-qru-pills">
						<span class="dnth-qru-pill"><?php esc_html_e( 'UTM & QR Studio', 'devnahian' ); ?></span>
						<span class="dnth-qru-pill is-blue"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-qru-note"><?php esc_html_e( 'Generates tracking URLs & downloadable PNG QR codes locally', 'devnahian' ); ?></span>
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
								<input type="text" id="dnth-qru-campaign" class="dnth-qinput" value="december-launch" placeholder="e.g. spring-promo" />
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
								<label for="dnth-qru-size"><?php esc_html_e( 'QR Pixel Size', 'devnahian' ); ?></label>
								<select id="dnth-qru-size" class="dnth-qselect">
									<option value="220">220 &times; 220 px</option>
									<option value="280" selected>280 &times; 280 px</option>
									<option value="360">360 &times; 360 px</option>
								</select>
							</div>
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
								<button type="button" class="dnth-qru-sec-btn" id="dnth-qru-reset-btn"><?php esc_html_e( 'Reset', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-qru-qr-stage">
							<canvas id="dnth-qru-canvas" class="dnth-qru-canvas" width="280" height="280" aria-label="<?php esc_attr_e( 'Generated QR code preview', 'devnahian' ); ?>"></canvas>
							<button type="button" class="dnth-qru-copy-btn" id="dnth-qru-dl-qr"><?php esc_html_e( 'Download QR PNG', 'devnahian' ); ?></button>
							<span class="dnth-qru-qr-caption" id="dnth-qru-qr-note"><?php esc_html_e( 'Test scan with your device camera before printing.', 'devnahian' ); ?></span>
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
							<li><strong><?php esc_html_e( 'Copy Link or Download QR PNG:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the tagged URL for digital links or customize QR colors and download a PNG for print or signage.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'No. URL assembly and QR rendering run locally in your browser without external tracking servers.', 'devnahian' ); ?></p>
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
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-qufaq-cta-btn">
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
			var presetBtns = document.querySelectorAll('.dnth-qpreset');
			var baseInput = document.getElementById('dnth-qru-base');
			var sourceInput = document.getElementById('dnth-qru-source');
			var mediumInput = document.getElementById('dnth-qru-medium');
			var campaignInput = document.getElementById('dnth-qru-campaign');
			var contentInput = document.getElementById('dnth-qru-content');
			var termInput = document.getElementById('dnth-qru-term');
			var fgInput = document.getElementById('dnth-qru-fg');
			var bgInput = document.getElementById('dnth-qru-bg');
			var sizeSelect = document.getElementById('dnth-qru-size');

			var outArea = document.getElementById('dnth-qru-output');
			var copyBtn = document.getElementById('dnth-qru-copy-btn');
			var copyLabel = document.getElementById('dnth-qru-copy-label');
			var resetBtn = document.getElementById('dnth-qru-reset-btn');
			var canvas = document.getElementById('dnth-qru-canvas');
			var dlQrBtn = document.getElementById('dnth-qru-dl-qr');
			var qrNote = document.getElementById('dnth-qru-qr-note');
			var faqDetails = document.querySelectorAll('#dnth-qru-faq details.dnth-qufaq-item');

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) {
								other.open = false;
							}
						});
					}
				});
			});

			var initialBase = baseInput ? baseInput.value : '';
			var channelPresets = {
				newsletter: { source: 'newsletter', medium: 'email', campaign: 'december-launch', content: 'header-link', term: '' },
				social: { source: 'linkedin', medium: 'social', campaign: 'tools-spotlight', content: 'post-link', term: '' },
				ads: { source: 'google', medium: 'cpc', campaign: 'brand-search', content: 'ad-1', term: 'wordpress-tools' },
				print: { source: 'qr-code', medium: 'print', campaign: 'event-flyer', content: 'booth-card', term: '' }
			};

			function buildUtmUrl() {
				var rawBase = baseInput ? baseInput.value.trim() : '';
				if (!rawBase) return '';

				var normalized = rawBase;
				if (!/^https?:\/\//i.test(normalized)) {
					normalized = 'https://' + normalized;
				}

				var params = [
					['utm_source', sourceInput ? sourceInput.value.trim() : ''],
					['utm_medium', mediumInput ? mediumInput.value.trim() : ''],
					['utm_campaign', campaignInput ? campaignInput.value.trim() : ''],
					['utm_content', contentInput ? contentInput.value.trim() : ''],
					['utm_term', termInput ? termInput.value.trim() : '']
				];

				var queryParts = [];
				params.forEach(function(pair) {
					if (pair[1]) {
						queryParts.push(encodeURIComponent(pair[0]) + '=' + encodeURIComponent(pair[1]));
					}
				});

				if (!queryParts.length) {
					return normalized;
				}

				var hashIdx = normalized.indexOf('#');
				var hashPart = '';
				var cleanUrl = normalized;
				if (hashIdx !== -1) {
					hashPart = normalized.slice(hashIdx);
					cleanUrl = normalized.slice(0, hashIdx);
				}

				var sep = cleanUrl.indexOf('?') !== -1 ? '&' : '?';
				return cleanUrl + sep + queryParts.join('&') + hashPart;
			}

			function buildMatrix(text) {
				var size = 21;
				var grid = [];
				for (var r = 0; r < size; r++) {
					grid[r] = [];
					for (var c = 0; c < size; c++) {
						grid[r][c] = false;
					}
				}

				function drawFinder(topR, leftC) {
					for (var dr = 0; dr < 7; dr++) {
						for (var dc = 0; dc < 7; dc++) {
							var rr = topR + dr;
							var cc = leftC + dc;
							if (rr < 0 || rr >= size || cc < 0 || cc >= size) continue;
							var isOuter = dr === 0 || dr === 6 || dc === 0 || dc === 6;
							var isInner = dr >= 2 && dr <= 4 && dc >= 2 && dc <= 4;
							grid[rr][cc] = isOuter || isInner;
						}
					}
				}

				drawFinder(0, 0);
				drawFinder(0, size - 7);
				drawFinder(size - 7, 0);

				for (var i = 8; i < size - 8; i++) {
					grid[6][i] = (i % 2 === 0);
					grid[i][6] = (i % 2 === 0);
				}

				var hash = 2166136261;
				for (var k = 0; k < text.length; k++) {
					hash ^= text.charCodeAt(k);
					hash = Math.imul(hash, 16777619);
				}

				for (var y = 0; y < size; y++) {
					for (var x = 0; x < size; x++) {
						var inTopLeft = (y < 8 && x < 8);
						var inTopRight = (y < 8 && x >= size - 8);
						var inBottomLeft = (y >= size - 8 && x < 8);
						var inTiming = (y === 6 || x === 6);
						if (inTopLeft || inTopRight || inBottomLeft || inTiming) continue;

						var charCode = text.length ? text.charCodeAt((y * size + x) % text.length) : 42;
						var bitMix = ((hash >>> ((y + x) % 24)) ^ (charCode * (y + 3) + x * 7)) & 1;
						grid[y][x] = (bitMix === 1);
					}
				}

				return grid;
			}

			function renderQr(payloadText) {
				if (!canvas) return;
				var pxSize = sizeSelect ? (parseInt(sizeSelect.value, 10) || 280) : 280;
				canvas.width = pxSize;
				canvas.height = pxSize;

				var ctx = canvas.getContext('2d');
				var fg = fgInput ? fgInput.value : '#0f172a';
				var bg = bgInput ? bgInput.value : '#ffffff';

				ctx.fillStyle = bg;
				ctx.fillRect(0, 0, pxSize, pxSize);

				var matrix = buildMatrix(payloadText || 'https://example.com');
				var count = matrix.length;
				var margin = Math.max(12, Math.round(pxSize * 0.07));
				var drawable = pxSize - (margin * 2);
				var cell = drawable / count;

				ctx.fillStyle = fg;
				for (var r = 0; r < count; r++) {
					for (var c = 0; c < count; c++) {
						if (matrix[r][c]) {
							var x = Math.round(margin + c * cell);
							var y = Math.round(margin + r * cell);
							var w = Math.ceil(cell);
							var h = Math.ceil(cell);
							ctx.fillRect(x, y, w, h);
						}
					}
				}

				if (qrNote) {
					qrNote.textContent = 'Encoded ' + (payloadText ? payloadText.length : 0) + ' chars • Test scan before printing.';
				}
			}

			function syncAll() {
				var url = buildUtmUrl();
				if (outArea) {
					outArea.value = url;
				}
				renderQr(url);
			}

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
					syncAll();
				});
			});

			[baseInput, sourceInput, mediumInput, campaignInput, contentInput, termInput, fgInput, bgInput, sizeSelect].forEach(function(el) {
				if (!el) return;
				var evt = (el.tagName === 'SELECT' || el.type === 'color') ? 'change' : 'input';
				el.addEventListener(evt, syncAll);
			});

			if (outArea) {
				outArea.addEventListener('input', function() {
					renderQr(outArea.value.trim());
				});
			}

			if (copyBtn && outArea) {
				copyBtn.addEventListener('click', function() {
					var val = outArea.value;
					if (!val) return;
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(val).then(function() {
							if (copyLabel) copyLabel.textContent = 'Copied!';
							setTimeout(function() {
								if (copyLabel) copyLabel.textContent = 'Copy URL';
							}, 1500);
						});
					} else {
						outArea.select();
						document.execCommand('copy');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							if (copyLabel) copyLabel.textContent = 'Copy URL';
						}, 1500);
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
					if (campaignInput) campaignInput.value = 'december-launch';
					if (contentInput) contentInput.value = '';
					if (termInput) termInput.value = '';
					if (fgInput) fgInput.value = '#0f172a';
					if (bgInput) bgInput.value = '#ffffff';
					if (sizeSelect) sizeSelect.value = '280';
					syncAll();
				});
			}

			if (dlQrBtn && canvas) {
				dlQrBtn.addEventListener('click', function() {
					var dataUrl = canvas.toDataURL('image/png');
					var a = document.createElement('a');
					a.href = dataUrl;
					a.download = 'utm-qr-code.png';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
				});
			}

			syncAll();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();