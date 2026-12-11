<?php
/**
 * Template Name: Tool - QR Code Generator (URL, Wi-Fi, Email & Text)
 * Description: Client-side scannable ISO-18004 QR code generator supporting URLs, Wi-Fi credentials, email links, and plain text with crisp PNG/SVG download, size & dot style options, contrast check, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'QR Code Generator (URL, Wi-Fi, Email & Text)', 'devnahian' );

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
$default_url_val  = $tools_hub_url;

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
				'Generates scannable QR codes for website URLs, Wi-Fi networks, email addresses, and plain text',
				'Customizable foreground/background colors, module shape, and high-res PNG or SVG export',
				'Automatic Reed-Solomon error correction and quiet zone padding',
				'Zero server upload browser-only QR code generator',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How does the Wi-Fi QR code option work?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It formats your network SSID, password, and security type into a standard WIFI QR payload that compatible phone cameras can scan to join a network.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What makes a QR code easy for phone cameras to scan?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Keep strong contrast between dark modules and a light background, leave white margin around the code, and avoid overly long URLs when short links work.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I download the generated QR code as an image?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Click Download .PNG or Download .SVG to save a crisp high-resolution file for print or digital sharing.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my Wi-Fi passwords, emails, or URLs sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. QR generation and PNG/SVG download run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom web tools or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, landing pages, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-qrc-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-qrc-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-qrc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-qrc-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-qrc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-qrc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-qrc-pill {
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
		.dnth-qrc-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-qrc-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode Bar */
		.dnth-qrc-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) {
			.dnth-qrc-bar {
				padding: 12px;
				border-radius: 14px;
			}
		}
		.dnth-qrc-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) {
			.dnth-qrc-modes {
				width: auto;
			}
		}
		.dnth-qrc-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 16px;
			min-height: 40px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) {
			.dnth-qrc-mode-btn {
				flex: 1 1 calc(50% - 8px);
				text-align: center;
			}
		}
		.dnth-qrc-mode-btn:hover,
		.dnth-qrc-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-qrc-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Grid */
		.dnth-qrc-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-qrc-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-qrc-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) {
			.dnth-qrc-panel {
				padding: 15px;
				border-radius: 16px;
				gap: 12px;
			}
		}
		.dnth-qrc-panel h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-qrc-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 12px 14px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-qrc-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-qrc-input,
		.dnth-qrc-select {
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
			font-weight: 600;
		}
		.dnth-qrc-input:focus,
		.dnth-qrc-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-qrc-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-qrc-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-qrc-color {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			border: 1px solid #cbd5e1;
			border-radius: 10px;
			padding: 2px;
			background: #ffffff;
			cursor: pointer;
		}
		.dnth-qrc-warn {
			display: none;
			font-size: 12px;
			font-weight: 700;
			color: #b45309;
			background: #fffbeb;
			border: 1px solid #fde68a;
			border-radius: 10px;
			padding: 8px 12px;
		}
		.dnth-qrc-preview-wrap {
			display: flex;
			flex-direction: column;
			align-items: center;
			gap: 14px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 20px;
			min-width: 0;
		}
		@media (max-width: 640px) {
			.dnth-qrc-preview-wrap {
				padding: 15px;
			}
		}
		#dnth-q-canvas {
			width: 230px;
			height: 230px;
			max-width: 100%;
			border-radius: 12px;
			border: 1px solid #e2e8f0;
			box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
		}
		.dnth-qrc-payload {
			width: 100%;
			max-width: 100%;
			box-sizing: border-box;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11.8px;
			color: #334155;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			padding: 9px 11px;
			word-break: break-all;
			text-align: center;
		}
		.dnth-qrc-btns {
			display: flex;
			gap: 9px;
			flex-wrap: wrap;
			justify-content: center;
			width: 100%;
		}
		.dnth-qrc-btn-dark {
			padding: 10px 16px;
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
		@media (max-width: 480px) {
			.dnth-qrc-btn-dark,
			.dnth-qrc-btn-light {
				flex: 1 1 auto;
				text-align: center;
			}
		}
		.dnth-qrc-btn-dark:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-qrc-btn-light {
			padding: 9px 15px;
			min-height: 40px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-qrc-btn-light:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}
		.dnth-qrc-btn-light.is-copied {
			background: #15803d;
			border-color: #15803d;
			color: #ffffff;
		}

		/* SEO & FAQ */
		.dnth-qrc-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-qrc-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-qrc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-qrc-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-qrc-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-qrc-seo-card p,
		.dnth-qrc-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-qrc-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-qrc-seo-card ol,
		.dnth-qrc-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-qrc-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-qfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-qfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-qfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-qfaq-item summary {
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
		@media (max-width: 600px) {
			.dnth-qfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-qfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-qfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-qfaq-q-icon {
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
		.dnth-qfaq-item[open] .dnth-qfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-qfaq-chevron {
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
		.dnth-qfaq-item[open] .dnth-qfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-qfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-qfaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-qfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-qfaq-cta-box {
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
		.dnth-qfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-qfaq-cta-btn {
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
		.dnth-qfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Create scannable QR codes for links, Wi-Fi networks, email addresses, and text and download PNG or SVG files locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-qrc-wrap">
		<div class="dnth-container">
			<div class="dnth-qrc-card">
				<div class="dnth-qrc-topbar">
					<div class="dnth-qrc-pills">
						<span class="dnth-qrc-pill"><?php esc_html_e( 'QR Code Generator Pro', 'devnahian' ); ?></span>
						<span class="dnth-qrc-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-qrc-note"><?php esc_html_e( 'Instant PNG & SVG export for print & screens', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-qrc-bar">
					<div class="dnth-qrc-modes" role="group" aria-label="<?php esc_attr_e( 'QR payload type', 'devnahian' ); ?>">
						<button type="button" class="dnth-qrc-mode-btn is-active" data-qmode="url"><?php esc_html_e( 'URL', 'devnahian' ); ?></button>
						<button type="button" class="dnth-qrc-mode-btn" data-qmode="wifi"><?php esc_html_e( 'Wi-Fi', 'devnahian' ); ?></button>
						<button type="button" class="dnth-qrc-mode-btn" data-qmode="email"><?php esc_html_e( 'Email', 'devnahian' ); ?></button>
						<button type="button" class="dnth-qrc-mode-btn" data-qmode="text"><?php esc_html_e( 'Text', 'devnahian' ); ?></button>
					</div>
					<span class="dnth-qrc-note"><?php esc_html_e( 'Standard ISO-18004 scannable QR output', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-qrc-grid">
					<div class="dnth-qrc-panel">
						<h2><?php esc_html_e( 'QR Content & Style', 'devnahian' ); ?></h2>

						<div class="dnth-qrc-field" id="dnth-q-single-box">
							<label for="dnth-q-val" id="dnth-q-single-lbl"><?php esc_html_e( 'Website URL', 'devnahian' ); ?></label>
							<input type="text" id="dnth-q-val" class="dnth-qrc-input" value="<?php echo esc_attr( $default_url_val ); ?>" />
						</div>

						<div id="dnth-q-wifi-box" style="display:none;flex-direction:column;gap:12px;">
							<div class="dnth-qrc-field">
								<label for="dnth-q-ssid"><?php esc_html_e( 'Wi-Fi Network Name (SSID)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-q-ssid" class="dnth-qrc-input" value="StudioGuestWiFi" />
							</div>
							<div class="dnth-qrc-row-2">
								<div class="dnth-qrc-field">
									<label for="dnth-q-pass"><?php esc_html_e( 'Password', 'devnahian' ); ?></label>
									<input type="text" id="dnth-q-pass" class="dnth-qrc-input" value="Welcome2026" />
								</div>
								<div class="dnth-qrc-field">
									<label for="dnth-q-sec"><?php esc_html_e( 'Security', 'devnahian' ); ?></label>
									<select id="dnth-q-sec" class="dnth-qrc-select">
										<option value="WPA" selected>WPA / WPA2</option>
										<option value="WEP">WEP</option>
										<option value="nopass">None (Open)</option>
									</select>
								</div>
							</div>
						</div>

						<div class="dnth-qrc-row-2">
							<div class="dnth-qrc-field">
								<label for="dnth-q-fg"><?php esc_html_e( 'QR Color', 'devnahian' ); ?></label>
								<input type="color" id="dnth-q-fg" class="dnth-qrc-color" value="#0f172a" />
							</div>
							<div class="dnth-qrc-field">
								<label for="dnth-q-bg"><?php esc_html_e( 'Background Color', 'devnahian' ); ?></label>
								<input type="color" id="dnth-q-bg" class="dnth-qrc-color" value="#ffffff" />
							</div>
						</div>

						<div class="dnth-qrc-row-2">
							<div class="dnth-qrc-field">
								<label for="dnth-q-style"><?php esc_html_e( 'Module Shape', 'devnahian' ); ?></label>
								<select id="dnth-q-style" class="dnth-qrc-select">
									<option value="square" selected><?php esc_html_e( 'Classic Square', 'devnahian' ); ?></option>
									<option value="dots"><?php esc_html_e( 'Rounded Dots', 'devnahian' ); ?></option>
								</select>
							</div>
							<div class="dnth-qrc-field">
								<label for="dnth-q-size"><?php esc_html_e( 'PNG Export Size', 'devnahian' ); ?></label>
								<select id="dnth-q-size" class="dnth-qrc-select">
									<option value="512" selected>512 &times; 512 px</option>
									<option value="1024">1024 &times; 1024 px</option>
									<option value="2048">2048 &times; 2048 px</option>
								</select>
							</div>
						</div>

						<div class="dnth-qrc-warn" id="dnth-q-warn" role="status">
							<?php esc_html_e( 'Low contrast between QR and background colors may reduce phone camera scan reliability.', 'devnahian' ); ?>
						</div>
					</div>

					<div class="dnth-qrc-panel">
						<h2><?php esc_html_e( 'QR Preview & Export', 'devnahian' ); ?></h2>
						<div class="dnth-qrc-preview-wrap">
							<canvas id="dnth-q-canvas" width="512" height="512" aria-label="<?php esc_attr_e( 'Generated QR code preview', 'devnahian' ); ?>"></canvas>
							<div class="dnth-qrc-payload" id="dnth-q-payload-txt"></div>
							<div class="dnth-qrc-btns">
								<button type="button" class="dnth-qrc-btn-dark" id="dnth-q-dl-btn"><?php esc_html_e( 'Download .PNG', 'devnahian' ); ?></button>
								<button type="button" class="dnth-qrc-btn-light" id="dnth-q-svg-btn"><?php esc_html_e( 'Download .SVG', 'devnahian' ); ?></button>
								<button type="button" class="dnth-qrc-btn-light" id="dnth-q-copy-btn">
									<span id="dnth-q-copy-label"><?php esc_html_e( 'Copy Payload', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-qrc-seo">
				<div class="dnth-qrc-seo-grid">
					<div class="dnth-qrc-seo-card">
						<h2><?php esc_html_e( 'How to Generate & Download a QR Code', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose URL, Wi-Fi, Email, or Text:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select the type of information you want people to open or connect to.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Enter Details & Pick Colors:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Fill in your link, network credentials, or message and choose high-contrast colors.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Scan & Download PNG or SVG:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Scan the preview with a phone camera to verify, then download the PNG or vector SVG file.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-qrc-seo-card">
						<h2><?php esc_html_e( 'Reliable QR Scanning Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Strong Contrast:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Dark QR modules over a light background scan fastest across different lighting conditions.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Preserve Quiet Margins:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Avoid crowding text or borders right up against the edges of the code.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Always Scan Before Printing:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Test on iOS and Android cameras before printing flyers, packaging, or table cards.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-qrc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-qfaq-list" id="dnth-qrc-faq">
						<details class="dnth-qfaq-item" open>
							<summary>
								<span class="dnth-qfaq-q-left">
									<span class="dnth-qfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the Wi-Fi QR code option work?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-qfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-qfaq-answer">
								<p><?php esc_html_e( 'It encodes your SSID, password, and security type into a WIFI QR format that modern phone cameras can scan.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-qfaq-item">
							<summary>
								<span class="dnth-qfaq-q-left">
									<span class="dnth-qfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
									</span>
									<span><?php esc_html_e( 'What makes a QR code easy for phone cameras to scan?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-qfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-qfaq-answer">
								<p><?php esc_html_e( 'Use high contrast between dark modules and a light background and keep clear margin around the code.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-qfaq-item">
							<summary>
								<span class="dnth-qfaq-q-left">
									<span class="dnth-qfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I download the generated QR code as an image?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-qfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-qfaq-answer">
								<p><?php esc_html_e( 'Yes. Click Download .PNG or Download .SVG to save a crisp image directly from your browser.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-qfaq-item">
							<summary>
								<span class="dnth-qfaq-q-left">
									<span class="dnth-qfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my Wi-Fi passwords, emails, or URLs sent to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-qfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-qfaq-answer">
								<p><?php esc_html_e( 'No. QR rendering runs locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-qfaq-item">
							<summary>
								<span class="dnth-qfaq-q-left">
									<span class="dnth-qfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom web tools or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-qfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-qfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, landing pages, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-qfaq-cta-box">
									<span class="dnth-qfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-qfaq-cta-btn">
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
			var modeBtns = document.querySelectorAll('.dnth-qrc-mode-btn');
			var singleBox = document.getElementById('dnth-q-single-box');
			var singleLbl = document.getElementById('dnth-q-single-lbl');
			var wifiBox = document.getElementById('dnth-q-wifi-box');

			var valEl = document.getElementById('dnth-q-val');
			var ssidEl = document.getElementById('dnth-q-ssid');
			var passEl = document.getElementById('dnth-q-pass');
			var secEl = document.getElementById('dnth-q-sec');
			var fgEl = document.getElementById('dnth-q-fg');
			var bgEl = document.getElementById('dnth-q-bg');
			var styleEl = document.getElementById('dnth-q-style');
			var sizeEl = document.getElementById('dnth-q-size');
			var warnEl = document.getElementById('dnth-q-warn');

			var canvas = document.getElementById('dnth-q-canvas');
			var payloadEl = document.getElementById('dnth-q-payload-txt');
			var dlBtn = document.getElementById('dnth-q-dl-btn');
			var svgBtn = document.getElementById('dnth-q-svg-btn');
			var copyBtn = document.getElementById('dnth-q-copy-btn');
			var copyLabel = document.getElementById('dnth-q-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-qrc-faq details.dnth-qfaq-item');

			var defaultUrl = <?php echo wp_json_encode( $default_url_val ); ?>;
			var mode = 'url';
			var currentPayload = '';
			var lastMatrix = null;

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			// ISO/IEC 18004 Byte-mode QR Encoder (Versions 1..10, ECC Level M)
			var QR_M_CAP = [0, 14, 26, 42, 62, 84, 106, 122, 152, 180, 213];
			var QR_M_BLOCKS = [
				null,
				{ total: 26, dc: 16, ecPerBlock: 10, blocks: 1 },
				{ total: 44, dc: 28, ecPerBlock: 16, blocks: 1 },
				{ total: 70, dc: 44, ecPerBlock: 26, blocks: 1 },
				{ total: 100, dc: 64, ecPerBlock: 18, blocks: 2 },
				{ total: 134, dc: 86, ecPerBlock: 24, blocks: 2 },
				{ total: 172, dc: 108, ecPerBlock: 16, blocks: 4 },
				{ total: 196, dc: 124, ecPerBlock: 18, blocks: 4 },
				{ total: 242, dc: 154, ecPerBlock: 22, blocks: 4 },
				{ total: 292, dc: 182, ecPerBlock: 22, blocks: 5 },
				{ total: 346, dc: 216, ecPerBlock: 26, blocks: 5 }
			];
			var ALIGN_POS = [
				[],
				[],
				[6, 18],
				[6, 22],
				[6, 26],
				[6, 30],
				[6, 34],
				[6, 22, 38],
				[6, 24, 42],
				[6, 26, 46],
				[6, 28, 50]
			];
			var FORMAT_M_BITS = [
				0x5412, 0x5125, 0x5E7C, 0x5B4B, 0x45F9, 0x40CE, 0x4F97, 0x4AA0
			];
			var VERSION_BITS = {
				7: 0x07C94,
				8: 0x085BC,
				9: 0x09A99,
				10: 0x0A4D3
			};

			var GF_EXP = new Uint8Array(512);
			var GF_LOG = new Uint8Array(256);
			(function() {
				var x = 1;
				for (var i = 0; i < 255; i++) {
					GF_EXP[i] = x;
					GF_LOG[x] = i;
					x <<= 1;
					if (x & 0x100) x ^= 0x11D;
				}
				for (var j = 255; j < 512; j++) {
					GF_EXP[j] = GF_EXP[j - 255];
				}
			})();

			function gfMul(a, b) {
				if (a === 0 || b === 0) return 0;
				return GF_EXP[GF_LOG[a] + GF_LOG[b]];
			}

			function rsGeneratorPoly(deg) {
				var poly = [1];
				for (var i = 0; i < deg; i++) {
					var next = new Array(poly.length + 1).fill(0);
					var factor = GF_EXP[i];
					for (var j = 0; j < poly.length; j++) {
						next[j] ^= poly[j];
						next[j + 1] ^= gfMul(poly[j], factor);
					}
					poly = next;
				}
				return poly;
			}

			function rsComputeEC(dataBytes, ecLen) {
				var gen = rsGeneratorPoly(ecLen);
				var rem = new Uint8Array(ecLen);
				for (var i = 0; i < dataBytes.length; i++) {
					var factor = dataBytes[i] ^ rem[0];
					for (var j = 0; j < ecLen - 1; j++) {
						rem[j] = rem[j + 1] ^ gfMul(gen[j + 1], factor);
					}
					rem[ecLen - 1] = gfMul(gen[ecLen], factor);
				}
				return rem;
			}

			function encodeQrMatrix(text) {
				var rawBytes = new TextEncoder().encode(text);
				var ver = 1;
				while (ver <= 10 && rawBytes.length > QR_M_CAP[ver]) {
					ver++;
				}
				if (ver > 10) {
					rawBytes = rawBytes.slice(0, QR_M_CAP[10]);
					ver = 10;
				}

				var spec = QR_M_BLOCKS[ver];
				var bits = [];
				function pushBits(val, len) {
					for (var i = len - 1; i >= 0; i--) {
						bits.push((val >> i) & 1);
					}
				}

				// Byte mode indicator 0100 + length
				pushBits(0x4, 4);
				pushBits(rawBytes.length, ver <= 9 ? 8 : 16);
				for (var b = 0; b < rawBytes.length; b++) {
					pushBits(rawBytes[b], 8);
				}
				var maxDataBits = spec.dc * 8;
				var termLen = Math.min(4, maxDataBits - bits.length);
				pushBits(0, termLen);
				while (bits.length % 8 !== 0) bits.push(0);

				var dataCodewords = [];
				for (var i = 0; i < bits.length; i += 8) {
					var byteVal = 0;
					for (var k = 0; k < 8; k++) byteVal = (byteVal << 1) | bits[i + k];
					dataCodewords.push(byteVal);
				}
				var padBytes = [0xEC, 0x11];
				var padIdx = 0;
				while (dataCodewords.length < spec.dc) {
					dataCodewords.push(padBytes[padIdx % 2]);
					padIdx++;
				}

				// Split into RS blocks
				var numBlocks = spec.blocks;
				var shortLen = Math.floor(spec.dc / numBlocks);
				var numLong = spec.dc % numBlocks;
				var dataBlocks = [];
				var ecBlocks = [];
				var cursor = 0;

				for (var blk = 0; blk < numBlocks; blk++) {
					var bLen = shortLen + (blk >= numBlocks - numLong ? 1 : 0);
					var slice = dataCodewords.slice(cursor, cursor + bLen);
					cursor += bLen;
					dataBlocks.push(slice);
					ecBlocks.push(rsComputeEC(slice, spec.ecPerBlock));
				}

				var interleaved = [];
				var maxBlkLen = shortLen + (numLong > 0 ? 1 : 0);
				for (var c = 0; c < maxBlkLen; c++) {
					for (var blk = 0; blk < numBlocks; blk++) {
						if (c < dataBlocks[blk].length) interleaved.push(dataBlocks[blk][c]);
					}
				}
				for (var e = 0; e < spec.ecPerBlock; e++) {
					for (var blk = 0; blk < numBlocks; blk++) {
						interleaved.push(ecBlocks[blk][e]);
					}
				}

				var size = ver * 4 + 17;
				var mod = Array.from({ length: size }, function() { return new Int8Array(size); });
				var isFunc = Array.from({ length: size }, function() { return new Uint8Array(size); });

				function setFunc(r, c, dark) {
					if (r >= 0 && r < size && c >= 0 && c < size) {
						mod[r][c] = dark ? 1 : 0;
						isFunc[r][c] = 1;
					}
				}

				function drawFinder(r0, c0) {
					for (var r = -1; r <= 7; r++) {
						for (var c = -1; c <= 7; c++) {
							var dark = (r >= 0 && r <= 6 && (c === 0 || c === 6)) ||
								(c >= 0 && c <= 6 && (r === 0 || r === 6)) ||
								(r >= 2 && r <= 4 && c >= 2 && c <= 4);
							setFunc(r0 + r, c0 + c, dark);
						}
					}
				}

				drawFinder(0, 0);
				drawFinder(0, size - 7);
				drawFinder(size - 7, 0);

				var ap = ALIGN_POS[ver];
				for (var i = 0; i < ap.length; i++) {
					for (var j = 0; j < ap.length; j++) {
						if ((i === 0 && j === 0) || (i === 0 && j === ap.length - 1) || (i === ap.length - 1 && j === 0)) {
							continue;
						}
						var ar = ap[i], ac = ap[j];
						for (var dr = -2; dr <= 2; dr++) {
							for (var dc = -2; dc <= 2; dc++) {
								var dark = Math.max(Math.abs(dr), Math.abs(dc)) !== 1;
								setFunc(ar + dr, ac + dc, dark);
							}
						}
					}
				}

				for (var i = 8; i < size - 8; i++) {
					setFunc(6, i, i % 2 === 0);
					setFunc(i, 6, i % 2 === 0);
				}

				// Reserve format & version areas
				for (var i = 0; i <= 8; i++) {
					if (i !== 6) {
						setFunc(8, i, false);
						setFunc(i, 8, false);
					}
				}
				for (var i = 0; i < 8; i++) {
					setFunc(8, size - 1 - i, false);
					if (i < 7) setFunc(size - 1 - i, 8, false);
				}
				setFunc(size - 8, 8, true);

				if (ver >= 7 && VERSION_BITS[ver]) {
					var vBits = VERSION_BITS[ver];
					for (var i = 0; i < 18; i++) {
						var bit = ((vBits >> i) & 1) === 1;
						var a = Math.floor(i / 3);
						var b = i % 3;
						setFunc(a, size - 11 + b, bit);
						setFunc(size - 11 + b, a, bit);
					}
				}

				// Place data bits in zig-zag
				var streamBits = [];
				for (var i = 0; i < interleaved.length; i++) {
					for (var b = 7; b >= 0; b--) {
						streamBits.push((interleaved[i] >> b) & 1);
					}
				}
				var bitPtr = 0;
				var upward = true;
				for (var right = size - 1; right >= 1; right -= 2) {
					if (right === 6) right = 5;
					for (var step = 0; step < size; step++) {
						var r = upward ? (size - 1 - step) : step;
						for (var dx = 0; dx < 2; dx++) {
							var c = right - dx;
							if (!isFunc[r][c]) {
								var bit = bitPtr < streamBits.length ? streamBits[bitPtr++] : 0;
								mod[r][c] = bit;
							}
						}
					}
					upward = !upward;
				}

				// Mask 0 ((r + c) % 2 === 0)
				var maskId = 0;
				for (var r = 0; r < size; r++) {
					for (var c = 0; c < size; c++) {
						if (!isFunc[r][c] && ((r + c) % 2 === 0)) {
							mod[r][c] ^= 1;
						}
					}
				}

				// Write Format info for ECC M + mask 0
				var fmt = FORMAT_M_BITS[maskId];
				for (var i = 0; i <= 5; i++) setFunc(8, i, ((fmt >> i) & 1) === 1);
				setFunc(8, 7, ((fmt >> 6) & 1) === 1);
				setFunc(8, 8, ((fmt >> 7) & 1) === 1);
				setFunc(7, 8, ((fmt >> 8) & 1) === 1);
				for (var i = 9; i < 15; i++) setFunc(14 - i, 8, ((fmt >> i) & 1) === 1);

				for (var i = 0; i < 8; i++) setFunc(size - 1 - i, 8, ((fmt >> i) & 1) === 1);
				for (var i = 8; i < 15; i++) setFunc(8, size - 15 + i, ((fmt >> i) & 1) === 1);
				setFunc(size - 8, 8, true);

				return mod;
			}

			function hexLuminance(hex) {
				var clean = String(hex || '#000000').replace('#', '');
				if (clean.length !== 6) return 0;
				var r = parseInt(clean.slice(0, 2), 16) / 255;
				var g = parseInt(clean.slice(2, 4), 16) / 255;
				var b = parseInt(clean.slice(4, 6), 16) / 255;
				var f = function(v) { return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); };
				return 0.2126 * f(r) + 0.7152 * f(g) + 0.0722 * f(b);
			}

			function escWifi(s) {
				return String(s || '').replace(/([\\;,"':])/g, '\\$1');
			}

			function buildPayload() {
				if (mode === 'wifi') {
					var ssid = escWifi((ssidEl && ssidEl.value.trim()) || 'WiFi');
					var pass = escWifi(passEl ? passEl.value : '');
					var sec = (secEl && secEl.value) || 'WPA';
					return 'WIFI:T:' + sec + ';S:' + ssid + ';P:' + pass + ';;';
				}
				var raw = (valEl && valEl.value.trim()) || defaultUrl;
				if (mode === 'email') {
					return raw.indexOf('mailto:') === 0 ? raw : ('mailto:' + raw);
				}
				return raw;
			}

			function drawQrMatrix(matrix, fg, bg, dotStyle, outPx) {
				if (!canvas || !matrix) return;
				canvas.width = outPx;
				canvas.height = outPx;
				var ctx = canvas.getContext('2d');
				var n = matrix.length;
				var quiet = 4;
				var totalCells = n + quiet * 2;
				var cell = outPx / totalCells;

				ctx.fillStyle = bg;
				ctx.fillRect(0, 0, outPx, outPx);
				ctx.fillStyle = fg;

				for (var r = 0; r < n; r++) {
					for (var c = 0; c < n; c++) {
						if (!matrix[r][c]) continue;
						var x = (c + quiet) * cell;
						var y = (r + quiet) * cell;
						var isFinderCorner = (r < 7 && c < 7) || (r < 7 && c >= n - 7) || (r >= n - 7 && c < 7);
						if (dotStyle === 'dots' && !isFinderCorner) {
							ctx.beginPath();
							ctx.arc(x + cell / 2, y + cell / 2, cell * 0.42, 0, Math.PI * 2);
							ctx.fill();
						} else {
							ctx.fillRect(Math.floor(x), Math.floor(y), Math.ceil(cell), Math.ceil(cell));
						}
					}
				}
			}

			function buildSvgString(matrix, fg, bg, dotStyle) {
				var n = matrix.length;
				var quiet = 4;
				var total = n + quiet * 2;
				var shapes = [];
				for (var r = 0; r < n; r++) {
					for (var c = 0; c < n; c++) {
						if (!matrix[r][c]) continue;
						var x = c + quiet;
						var y = r + quiet;
						var isFinderCorner = (r < 7 && c < 7) || (r < 7 && c >= n - 7) || (r >= n - 7 && c < 7);
						if (dotStyle === 'dots' && !isFinderCorner) {
							shapes.push('<circle cx="' + (x + 0.5) + '" cy="' + (y + 0.5) + '" r="0.42" fill="' + fg + '"/>');
						} else {
							shapes.push('<rect x="' + x + '" y="' + y + '" width="1" height="1" fill="' + fg + '"/>');
						}
					}
				}
				return [
					'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + total + ' ' + total + '" width="512" height="512" shape-rendering="geometricPrecision">',
					'<rect width="' + total + '" height="' + total + '" fill="' + bg + '"/>',
					shapes.join(''),
					'</svg>'
				].join('');
			}

			function renderQr() {
				currentPayload = buildPayload();
				if (payloadEl) payloadEl.textContent = currentPayload;
				var fg = (fgEl && fgEl.value) || '#0f172a';
				var bg = (bgEl && bgEl.value) || '#ffffff';
				var dotStyle = (styleEl && styleEl.value) || 'square';
				var outPx = parseInt((sizeEl && sizeEl.value) || '512', 10) || 512;

				var l1 = hexLuminance(fg);
				var l2 = hexLuminance(bg);
				var ratio = (Math.max(l1, l2) + 0.05) / (Math.min(l1, l2) + 0.05);
				if (warnEl) {
					warnEl.style.display = ratio < 3.5 ? 'block' : 'none';
				}

				lastMatrix = encodeQrMatrix(currentPayload);
				drawQrMatrix(lastMatrix, fg, bg, dotStyle, outPx);
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-qmode') || 'url';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');

					if (mode === 'wifi') {
						if (singleBox) singleBox.style.display = 'none';
						if (wifiBox) wifiBox.style.display = 'flex';
					} else {
						if (wifiBox) wifiBox.style.display = 'none';
						if (singleBox) singleBox.style.display = 'flex';
						if (mode === 'email') {
							if (singleLbl) singleLbl.textContent = 'Email Address';
							if (valEl) valEl.value = 'hello@example.com';
						} else if (mode === 'text') {
							if (singleLbl) singleLbl.textContent = 'Plain Text Message';
							if (valEl) valEl.value = 'Scan for quick event info and updates.';
						} else {
							if (singleLbl) singleLbl.textContent = 'Website URL';
							if (valEl) valEl.value = defaultUrl;
						}
					}
					renderQr();
				});
			});

			[valEl, ssidEl, passEl, secEl, fgEl, bgEl, styleEl, sizeEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', renderQr);
			});

			if (dlBtn && canvas) {
				dlBtn.addEventListener('click', function() {
					var a = document.createElement('a');
					a.href = canvas.toDataURL('image/png');
					a.download = 'qr-code-' + mode + '.png';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
				});
			}

			if (svgBtn) {
				svgBtn.addEventListener('click', function() {
					if (!lastMatrix) return;
					var fg = (fgEl && fgEl.value) || '#0f172a';
					var bg = (bgEl && bgEl.value) || '#ffffff';
					var dotStyle = (styleEl && styleEl.value) || 'square';
					var svg = buildSvgString(lastMatrix, fg, bg, dotStyle);
					var blob = new Blob([svg], { type: 'image/svg+xml;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'qr-code-' + mode + '.svg';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(u); }, 1500);
				});
			}

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!currentPayload) return;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Payload';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(currentPayload).then(done).catch(function() {
							var ta = document.createElement('textarea');
							ta.value = currentPayload;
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

			renderQr();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();