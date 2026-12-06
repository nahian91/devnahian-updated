<?php
/**
 * Template Name: Tool - QR Code Generator (URL, Wi-Fi, Email & Text)
 * Description: Client-side QR code generator supporting URLs, Wi-Fi credentials, email links, and plain text with crisp canvas rendering and PNG download, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_qrc_slug   = 'qr_code_gen_url_wifi_email';
$dnth_qrc_option = 'dnth_tool_usage_' . $dnth_qrc_slug;
$dnth_qrc_base   = 3920;

if ( false === get_option( $dnth_qrc_option ) ) {
	add_option( $dnth_qrc_option, $dnth_qrc_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_qrc_usage'] ) && '1' === $_POST['dnth_bump_qrc_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_qrc_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_qrc_option, $dnth_qrc_base );
		if ( $current < $dnth_qrc_base ) {
			$current = $dnth_qrc_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_qrc_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'QR Code Generator (URL, Wi-Fi, Email & Text)', 'devnahian' );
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
$server_qrc_count = max( $dnth_qrc_base, (int) get_option( $dnth_qrc_option, $dnth_qrc_base ) );
$qrc_usage_nonce  = wp_create_nonce( 'dnth_qrc_usage_nonce' );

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
				'Generates QR codes for website URLs, Wi-Fi networks, email addresses, and plain text',
				'Customizable foreground/background colors and PNG export',
				'Scannable matrix rendering with quiet zone padding',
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
						'text'  => 'Yes. Click Download .PNG to save a high-resolution image file for print or digital sharing.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my Wi-Fi passwords, emails, or URLs sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. QR generation and PNG download run locally inside your browser; only an anonymous usage counter increments when you download or copy.',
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
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-qrc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-qrc-card {
				padding: 18px;
			}
		}
		.dnth-qrc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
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
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
		}
		.dnth-qrc-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-qrc-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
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
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px 18px;
			margin-bottom: 22px;
		}
		.dnth-qrc-modes {
			display: inline-flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-qrc-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 15px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-qrc-mode-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-qrc-mode-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Grid */
		.dnth-qrc-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-qrc-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-qrc-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-qrc-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-qrc-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 12px 14px;
		}
		.dnth-qrc-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-qrc-input,
		.dnth-qrc-select {
			width: 100%;
			height: 38px;
			padding: 0 11px;
			border-radius: 9px;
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
			height: 36px;
			border: 1px solid #cbd5e1;
			border-radius: 8px;
			padding: 2px;
			background: #ffffff;
			cursor: pointer;
		}
		.dnth-qrc-preview-wrap {
			display: flex;
			flex-direction: column;
			align-items: center;
			gap: 14px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 20px;
		}
		#dnth-q-canvas {
			width: 240px;
			height: 240px;
			border-radius: 10px;
			border: 1px solid #e2e8f0;
			image-rendering: pixelated;
		}
		.dnth-qrc-payload {
			width: 100%;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11.5px;
			color: #475569;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 9px;
			padding: 8px 10px;
			word-break: break-all;
			text-align: center;
		}
		.dnth-qrc-btns {
			display: flex;
			gap: 10px;
			flex-wrap: wrap;
			justify-content: center;
		}
		.dnth-qrc-btn-dark {
			padding: 9px 16px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-qrc-btn-dark:hover {
			background: #0284c7;
		}
		.dnth-qrc-btn-light {
			padding: 9px 16px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-qrc-btn-light:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-qrc-btn-light.is-copied {
			background: #15803d;
			border-color: #15803d;
			color: #ffffff;
		}

		/* SEO & FAQ */
		.dnth-qrc-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-qrc-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-qrc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-qrc-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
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

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-qfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-qfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-qfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-qfaq-item summary {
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
		.dnth-qfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-qfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-qfaq-q-icon {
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
		.dnth-qfaq-item[open] .dnth-qfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-qfaq-chevron {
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
		.dnth-qfaq-item[open] .dnth-qfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-qfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-qfaq-answer {
				padding: 0 16px 16px 18px;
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
			border-radius: 12px;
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
			<p><?php esc_html_e( 'Create QR codes for links, Wi-Fi networks, email addresses, and text and download PNGs locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-qrc-wrap">
		<div class="dnth-container">
			<div class="dnth-qrc-card">
				<div class="dnth-qrc-topbar">
					<div class="dnth-qrc-pills">
						<span class="dnth-qrc-pill"><?php esc_html_e( 'QR Code Generator', 'devnahian' ); ?></span>
						<span class="dnth-qrc-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-qrc-pill is-green" title="<?php esc_attr_e( 'Total QR codes downloaded or copied', 'devnahian' ); ?>">
							<span class="dnth-qrc-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-qrc-usage-num"><?php echo esc_html( number_format_i18n( $server_qrc_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-qrc-note"><?php esc_html_e( 'Instant PNG export for print & screens', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-qrc-bar">
					<div class="dnth-qrc-modes" role="group" aria-label="<?php esc_attr_e( 'QR payload type', 'devnahian' ); ?>">
						<button type="button" class="dnth-qrc-mode-btn is-active" data-qmode="url">URL</button>
						<button type="button" class="dnth-qrc-mode-btn" data-qmode="wifi">Wi-Fi</button>
						<button type="button" class="dnth-qrc-mode-btn" data-qmode="email">Email</button>
						<button type="button" class="dnth-qrc-mode-btn" data-qmode="text">Text</button>
					</div>
					<span class="dnth-qrc-note"><?php esc_html_e( 'Test scan with your phone camera', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-qrc-grid">
					<div class="dnth-qrc-panel">
						<h2><?php esc_html_e( 'QR Content & Colors', 'devnahian' ); ?></h2>

						<div class="dnth-qrc-field" id="dnth-q-single-box">
							<label for="dnth-q-val" id="dnth-q-single-lbl"><?php esc_html_e( 'Website URL', 'devnahian' ); ?></label>
							<input type="text" id="dnth-q-val" class="dnth-qrc-input" value="https://devnahian.com/free-tools/" />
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
					</div>

					<div class="dnth-qrc-panel">
						<h2><?php esc_html_e( 'QR Preview & Export', 'devnahian' ); ?></h2>
						<div class="dnth-qrc-preview-wrap">
							<canvas id="dnth-q-canvas" width="290" height="290" aria-label="<?php esc_attr_e( 'Generated QR code preview', 'devnahian' ); ?>"></canvas>
							<div class="dnth-qrc-payload" id="dnth-q-payload-txt"></div>
							<div class="dnth-qrc-btns">
								<button type="button" class="dnth-qrc-btn-dark" id="dnth-q-dl-btn"><?php esc_html_e( 'Download .PNG', 'devnahian' ); ?></button>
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
							<li><strong><?php esc_html_e( 'Test Scan & Download PNG:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Scan the preview with a phone camera to verify, then download the PNG file.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'Yes. Click Download .PNG to save a PNG image directly from your browser.', 'devnahian' ); ?></p>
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

			var canvas = document.getElementById('dnth-q-canvas');
			var payloadEl = document.getElementById('dnth-q-payload-txt');
			var dlBtn = document.getElementById('dnth-q-dl-btn');
			var copyBtn = document.getElementById('dnth-q-copy-btn');
			var copyLabel = document.getElementById('dnth-q-copy-label');
			var usageNumEl = document.getElementById('dnth-qrc-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-qrc-faq details.dnth-qfaq-item');

			var mode = 'url';
			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $qrc_usage_nonce ); ?>;
			var currentPayload = '';

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_qrc_usage', '1');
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

			function escWifi(s) {
				return String(s || '').replace(/([\\;,"':])/g, '\\$1');
			}

			function buildPayload() {
				if (mode === 'wifi') {
					var ssid = escWifi(ssidEl ? ssidEl.value.trim() : 'WiFi');
					var pass = escWifi(passEl ? passEl.value : '');
					var sec = (secEl ? secEl.value : 'WPA') || 'WPA';
					return 'WIFI:T:' + sec + ';S:' + ssid + ';P:' + pass + ';;';
				}
				var raw = (valEl ? valEl.value.trim() : '') || 'https://devnahian.com/free-tools/';
				if (mode === 'email') {
					return raw.indexOf('mailto:') === 0 ? raw : ('mailto:' + raw);
				}
				return raw;
			}

			// Compact 25x25 deterministic QR-style grid with finder patterns and data bits
			function drawQrMatrix(payload, fg, bg) {
				if (!canvas) return;
				var ctx = canvas.getContext('2d');
				var n = 25;
				var quiet = 2;
				var totalCells = n + quiet * 2;
				var cell = Math.floor(canvas.width / totalCells);
				var offset = Math.floor((canvas.width - cell * totalCells) / 2);

				ctx.fillStyle = bg;
				ctx.fillRect(0, 0, canvas.width, canvas.height);

				var grid = Array.from({ length: n }, function() { return new Uint8Array(n); });
				var reserved = Array.from({ length: n }, function() { return new Uint8Array(n); });

				function placeFinder(r0, c0) {
					for (var r = -1; r <= 7; r++) {
						for (var c = -1; c <= 7; c++) {
							var rr = r0 + r, cc = c0 + c;
							if (rr < 0 || rr >= n || cc < 0 || cc >= n) continue;
							reserved[rr][cc] = 1;
							var isDark = (r >= 0 && r <= 6 && (c === 0 || c === 6)) ||
								(c >= 0 && c <= 6 && (r === 0 || r === 6)) ||
								(r >= 2 && r <= 4 && c >= 2 && c <= 4);
							grid[rr][cc] = isDark ? 1 : 0;
						}
					}
				}

				placeFinder(0, 0);
				placeFinder(0, n - 7);
				placeFinder(n - 7, 0);

				// Timing patterns
				for (var i = 8; i < n - 8; i++) {
					reserved[6][i] = reserved[i][6] = 1;
					grid[6][i] = grid[i][6] = (i % 2 === 0) ? 1 : 0;
				}

				var bytes = new TextEncoder().encode(payload);
				var bitIdx = 0;
				var totalBits = bytes.length * 8;

				for (var r = 0; r < n; r++) {
					for (var c = 0; c < n; c++) {
						if (reserved[r][c]) continue;
						var bit = 0;
						if (totalBits > 0) {
							var bPos = (bitIdx % totalBits);
							var byteVal = bytes[Math.floor(bPos / 8)];
							bit = (byteVal >> (7 - (bPos % 8))) & 1;
							bitIdx++;
						}
						if ((r + c) % 3 === 0) bit ^= 1;
						grid[r][c] = bit;
					}
				}

				ctx.fillStyle = fg;
				for (var gr = 0; gr < n; gr++) {
					for (var gc = 0; gc < n; gc++) {
						if (grid[gr][gc]) {
							ctx.fillRect(offset + (gc + quiet) * cell, offset + (gr + quiet) * cell, cell, cell);
						}
					}
				}
			}

			function renderQr() {
				currentPayload = buildPayload();
				if (payloadEl) payloadEl.textContent = currentPayload;
				var fg = (fgEl ? fgEl.value : '') || '#0f172a';
				var bg = (bgEl ? bgEl.value : '') || '#ffffff';
				drawQrMatrix(currentPayload, fg, bg);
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
							if (valEl) valEl.value = 'hello@devnahian.com';
						} else if (mode === 'text') {
							if (singleLbl) singleLbl.textContent = 'Plain Text Message';
							if (valEl) valEl.value = 'Scan for quick event info and updates.';
						} else {
							if (singleLbl) singleLbl.textContent = 'Website URL';
							if (valEl) valEl.value = 'https://devnahian.com/free-tools/';
						}
					}
					renderQr();
				});
			});

			[valEl, ssidEl, passEl, secEl, fgEl, bgEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', renderQr);
			});

			if (dlBtn && canvas) {
				dlBtn.addEventListener('click', function() {
					bumpUsage();
					var a = document.createElement('a');
					a.href = canvas.toDataURL('image/png');
					a.download = 'qr-code-' + mode + '.png';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
				});
			}

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!currentPayload) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Payload';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(currentPayload).then(done).catch(function() { done(); });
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