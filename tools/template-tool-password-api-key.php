<?php
/**
 * Template Name: Tool - Strong Password & API Key Generator
 * Description: Client-side strong password, WordPress salt, and API key generator using Web Crypto API with strength meter, batch output, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Strong Password & API Key Generator', 'devnahian' );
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

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'SecurityApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Cryptographically random password and API key generator',
				'Customizable length, character pools, and prefix formats',
				'Entropy estimation and one-click copy or export',
				'Zero server upload local browser generation',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How are passwords and API keys generated in this tool?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Keys and passwords are generated locally in your browser using the Web Crypto API (crypto.getRandomValues) rather than predictable pseudo-random math.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are generated passwords or API keys sent to or stored on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Generation, strength calculation, and copying happen completely on your device with no server storage or logging.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How should I store generated API keys and passwords safely?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Store passwords in a reputable password manager and keep secret API keys in environment variables or server configuration—never commit secret keys to public repositories or expose them in public frontend code.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What length is recommended for strong passwords and tokens?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Using 16 or more characters for passwords and 32 or more characters for API keys or secret tokens provides strong resistance against guessing and brute-force attempts.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help with WordPress security hardening or custom tools?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need WordPress security configuration, custom development, or tailored browser utilities, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-pk-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-pk-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 22px;
			padding: 28px;
			box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
		}
		.dnth-pk-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-pk-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-pk-pill {
			display: inline-flex;
			align-items: center;
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #fff1f2;
			border: 1px solid #fecdd3;
			color: #be123c;
		}
		.dnth-pk-pill.is-blue {
			background: #f0f9ff;
			border-color: #bae6fd;
			color: #0369a1;
		}
		.dnth-pk-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode & Quick Action Bar */
		.dnth-pk-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px 18px;
			margin-bottom: 22px;
		}
		.dnth-pk-modes {
			display: inline-flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-pk-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 16px;
			border-radius: 999px;
			font-size: 13px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-pk-mode-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-pk-mode-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-pk-regen-btn {
			appearance: none;
			border: none;
			background: #0284c7;
			color: #ffffff;
			padding: 8px 16px;
			border-radius: 10px;
			font-size: 13px;
			font-weight: 700;
			cursor: pointer;
			transition: background 0.15s ease;
		}
		.dnth-pk-regen-btn:hover {
			background: #0369a1;
		}

		/* Main Workspace */
		.dnth-pk-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-pk-grid {
				grid-template-columns: 1fr;
			}
		}

		.dnth-pk-controls {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 15px;
		}
		.dnth-pk-slider-row {
			display: flex;
			flex-direction: column;
			gap: 7px;
		}
		.dnth-pk-slider-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-pk-val-badge {
			font-family: monospace;
			font-size: 12px;
			font-weight: 800;
			background: #e0f2fe;
			color: #0369a1;
			padding: 2px 9px;
			border-radius: 999px;
		}
		.dnth-pk-range {
			width: 100%;
			accent-color: #0284c7;
			cursor: pointer;
		}
		.dnth-pk-checks {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 10px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 13px 14px;
		}
		@media (max-width: 520px) {
			.dnth-pk-checks {
				grid-template-columns: 1fr;
			}
		}
		.dnth-pk-check {
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 12.8px;
			font-weight: 600;
			color: #334155;
			cursor: pointer;
		}
		.dnth-pk-check input {
			accent-color: #0284c7;
			width: 15px;
			height: 15px;
			cursor: pointer;
		}
		.dnth-pk-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.dnth-pk-field label {
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-pk-input,
		.dnth-pk-select {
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
		.dnth-pk-input:focus,
		.dnth-pk-select:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-pk-row-2 {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 12px;
		}
		@media (max-width: 520px) {
			.dnth-pk-row-2 {
				grid-template-columns: 1fr;
			}
		}

		/* Results Panel */
		.dnth-pk-results {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-pk-strength-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
		}
		.dnth-pk-strength-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			margin-bottom: 8px;
			font-size: 13px;
			font-weight: 800;
		}
		.dnth-pk-meter {
			width: 100%;
			height: 8px;
			border-radius: 999px;
			background: #e2e8f0;
			overflow: hidden;
		}
		.dnth-pk-meter-fill {
			height: 100%;
			width: 85%;
			border-radius: 999px;
			background: #16a34a;
			transition: width 0.2s ease, background 0.2s ease;
		}
		.dnth-pk-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-pk-out-head h2 {
			margin: 0;
			font-size: 1.05rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-pk-out-btns {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-pk-copy-all {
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
		.dnth-pk-copy-all:hover {
			background: #0284c7;
		}
		.dnth-pk-dl-btn {
			padding: 8px 13px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-pk-dl-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-pk-list {
			display: flex;
			flex-direction: column;
			gap: 9px;
		}
		.dnth-pk-item {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 13px;
		}
		.dnth-pk-secret {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 13px;
			font-weight: 700;
			color: #0f172a;
			word-break: break-all;
			flex: 1;
		}
		.dnth-pk-item-copy {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			padding: 5px 11px;
			border-radius: 8px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			flex-shrink: 0;
		}
		.dnth-pk-item-copy:hover {
			border-color: #0284c7;
			color: #0284c7;
		}

		/* SEO Section Below Tool */
		.dnth-pk-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-pk-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-pk-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-pk-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-pk-seo-card p,
		.dnth-pk-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-pk-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-pk-seo-card ol,
		.dnth-pk-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-pk-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-pkfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-pkfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-pkfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-pkfaq-item summary {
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
		.dnth-pkfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-pkfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-pkfaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #fff1f2;
			color: #be123c;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-pkfaq-item[open] .dnth-pkfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-pkfaq-chevron {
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
		.dnth-pkfaq-item[open] .dnth-pkfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-pkfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-pkfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-pkfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-pkfaq-cta-box {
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
		.dnth-pkfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-pkfaq-cta-btn {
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
		.dnth-pkfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Generate strong passwords, tokens, and API keys locally in your browser using cryptographic randomness.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-pk-wrap">
		<div class="dnth-container">
			<div class="dnth-pk-card">
				<div class="dnth-pk-topbar">
					<div class="dnth-pk-pills">
						<span class="dnth-pk-pill"><?php esc_html_e( 'Web Crypto Generator', 'devnahian' ); ?></span>
						<span class="dnth-pk-pill is-blue"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-pk-note"><?php esc_html_e( 'Generated locally with crypto.getRandomValues()', 'devnahian' ); ?></span>
				</div>

				<!-- Mode & Regenerate Bar -->
				<div class="dnth-pk-bar">
					<div class="dnth-pk-modes" role="group" aria-label="<?php esc_attr_e( 'Generator mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-pk-mode-btn is-active" data-pkmode="password"><?php esc_html_e( 'Strong Password', 'devnahian' ); ?></button>
						<button type="button" class="dnth-pk-mode-btn" data-pkmode="apikey"><?php esc_html_e( 'API Key / Token', 'devnahian' ); ?></button>
					</div>
					<button type="button" class="dnth-pk-regen-btn" id="dnth-pk-regen-btn"><?php esc_html_e( 'Generate New', 'devnahian' ); ?></button>
				</div>

				<!-- Workspace -->
				<div class="dnth-pk-grid">
					<div class="dnth-pk-controls">
						<div class="dnth-pk-slider-row">
							<div class="dnth-pk-slider-top">
								<label for="dnth-pk-length"><?php esc_html_e( 'Random Body Length', 'devnahian' ); ?></label>
								<span class="dnth-pk-val-badge" id="dnth-pk-length-val">20</span>
							</div>
							<input type="range" id="dnth-pk-length" class="dnth-pk-range" min="8" max="64" step="1" value="20" />
						</div>

						<!-- Password Character Options -->
						<div class="dnth-pk-checks" id="dnth-pk-char-checks">
							<label class="dnth-pk-check">
								<input type="checkbox" id="dnth-pk-upper" checked />
								<span><?php esc_html_e( 'Uppercase (A-Z)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-pk-check">
								<input type="checkbox" id="dnth-pk-lower" checked />
								<span><?php esc_html_e( 'Lowercase (a-z)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-pk-check">
								<input type="checkbox" id="dnth-pk-digits" checked />
								<span><?php esc_html_e( 'Numbers (0-9)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-pk-check">
								<input type="checkbox" id="dnth-pk-symbols" checked />
								<span><?php esc_html_e( 'Symbols (!@#$*)', 'devnahian' ); ?></span>
							</label>
						</div>

						<!-- API Key Options -->
						<div class="dnth-pk-row-2" id="dnth-pk-api-opts" style="display:none;">
							<div class="dnth-pk-field">
								<label for="dnth-pk-prefix"><?php esc_html_e( 'Key Prefix (Optional)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-pk-prefix" class="dnth-pk-input" value="dnth_live_" placeholder="e.g. sk_live_, api_" />
							</div>
							<div class="dnth-pk-field">
								<label for="dnth-pk-charset"><?php esc_html_e( 'Token Alphabet', 'devnahian' ); ?></label>
								<select id="dnth-pk-charset" class="dnth-pk-select">
									<option value="alnum" selected><?php esc_html_e( 'Alphanumeric (A-Z, a-z, 0-9)', 'devnahian' ); ?></option>
									<option value="hex"><?php esc_html_e( 'Hexadecimal (0-9, a-f)', 'devnahian' ); ?></option>
									<option value="lower_num"><?php esc_html_e( 'Lowercase + Numbers', 'devnahian' ); ?></option>
								</select>
							</div>
						</div>

						<div class="dnth-pk-row-2">
							<div class="dnth-pk-field">
								<label for="dnth-pk-count"><?php esc_html_e( 'Batch Quantity', 'devnahian' ); ?></label>
								<select id="dnth-pk-count" class="dnth-pk-select">
									<option value="1">1 item</option>
									<option value="5" selected>5 items</option>
									<option value="10">10 items</option>
								</select>
							</div>
							<div class="dnth-pk-field">
								<label for="dnth-pk-exclude-amb"><?php esc_html_e( 'Readability Filter', 'devnahian' ); ?></label>
								<div class="dnth-pk-checks" style="padding:8px 11px;">
									<label class="dnth-pk-check">
										<input type="checkbox" id="dnth-pk-exclude-amb" />
										<span><?php esc_html_e( 'Skip 0/O & 1/l/I', 'devnahian' ); ?></span>
									</label>
								</div>
							</div>
						</div>
					</div>

					<!-- Generated Output -->
					<div class="dnth-pk-results">
						<div class="dnth-pk-strength-box">
							<div class="dnth-pk-strength-top">
								<span id="dnth-pk-strength-label"><?php esc_html_e( 'Strength: Very Strong', 'devnahian' ); ?></span>
								<span id="dnth-pk-entropy-label" class="dnth-pk-note">~120 bits entropy</span>
							</div>
							<div class="dnth-pk-meter">
								<div class="dnth-pk-meter-fill" id="dnth-pk-meter-fill"></div>
							</div>
						</div>

						<div class="dnth-pk-out-head">
							<h2><?php esc_html_e( 'Generated Keys / Passwords', 'devnahian' ); ?></h2>
							<div class="dnth-pk-out-btns">
								<button type="button" class="dnth-pk-copy-all" id="dnth-pk-copy-all">
									<span id="dnth-pk-copy-all-label"><?php esc_html_e( 'Copy All', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-pk-dl-btn" id="dnth-pk-dl-btn"><?php esc_html_e( 'Download .TXT', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-pk-list" id="dnth-pk-list"></div>
					</div>
				</div>
			</div>

			<!-- SEO & Security Guide -->
			<div class="dnth-pk-seo">
				<div class="dnth-pk-seo-grid">
					<div class="dnth-pk-seo-card">
						<h2><?php esc_html_e( 'How to Generate Strong Passwords & API Keys', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Select Password or API Key Mode:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose Strong Password for login credentials or API Key / Token when generating keys or secret tokens with a prefix.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Adjust Length & Character Sets:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Longer strings with diverse character pools increase entropy and make guessing far harder.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy and Store Securely:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy any generated item immediately and save it in your password manager or secure configuration store.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-pk-seo-card">
						<h2><?php esc_html_e( 'Key & Password Security Best Practices', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Never Reuse Passwords Across Accounts:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Give every critical account—especially hosting, admin panels, and databases—its own unique credential.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Secret API Keys Off Public Frontend Code:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Private or secret keys should stay on the server or in environment variables, never exposed in public HTML or browser JavaScript.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Rotate Keys When Compromised or Needed:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Generate a fresh key and revoke old credentials whenever a team member leaves or exposure is suspected.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-pk-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-pkfaq-list" id="dnth-pk-faq">
						<details class="dnth-pkfaq-item" open>
							<summary>
								<span class="dnth-pkfaq-q-left">
									<span class="dnth-pkfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/></svg>
									</span>
									<span><?php esc_html_e( 'How are passwords and API keys generated in this tool?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pkfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pkfaq-answer">
								<p><?php esc_html_e( 'They are generated locally in your browser using the Web Crypto API (crypto.getRandomValues) with rejection sampling to avoid modulo bias.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pkfaq-item">
							<summary>
								<span class="dnth-pkfaq-q-left">
									<span class="dnth-pkfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are generated passwords or API keys sent to or stored on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pkfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pkfaq-answer">
								<p><?php esc_html_e( 'No. Everything runs locally on your device with zero server storage or logging.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pkfaq-item">
							<summary>
								<span class="dnth-pkfaq-q-left">
									<span class="dnth-pkfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
									</span>
									<span><?php esc_html_e( 'How should I store generated API keys and passwords safely?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pkfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pkfaq-answer">
								<p><?php esc_html_e( 'Use a trusted password manager for passwords and keep secret API keys in protected environment or server settings rather than public code.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pkfaq-item">
							<summary>
								<span class="dnth-pkfaq-q-left">
									<span class="dnth-pkfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="14" y2="12"/><line x1="4" y1="18" x2="18" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'What length is recommended for strong passwords and tokens?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pkfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pkfaq-answer">
								<p><?php esc_html_e( 'Aim for 16 or more characters for passwords and 32 or more characters for API keys or secret tokens.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pkfaq-item">
							<summary>
								<span class="dnth-pkfaq-q-left">
									<span class="dnth-pkfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help with WordPress security hardening or custom tools?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pkfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pkfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need WordPress security configuration, custom development, or tailored browser utilities, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-pkfaq-cta-box">
									<span class="dnth-pkfaq-cta-text"><?php esc_html_e( 'Need WordPress security help, custom builds, or a tailored tool?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-pkfaq-cta-btn">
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
			var modeBtns = document.querySelectorAll('.dnth-pk-mode-btn');
			var regenBtn = document.getElementById('dnth-pk-regen-btn');
			var lengthEl = document.getElementById('dnth-pk-length');
			var lengthVal = document.getElementById('dnth-pk-length-val');
			var charChecksWrap = document.getElementById('dnth-pk-char-checks');
			var apiOptsWrap = document.getElementById('dnth-pk-api-opts');

			var upperEl = document.getElementById('dnth-pk-upper');
			var lowerEl = document.getElementById('dnth-pk-lower');
			var digitsEl = document.getElementById('dnth-pk-digits');
			var symbolsEl = document.getElementById('dnth-pk-symbols');
			var prefixEl = document.getElementById('dnth-pk-prefix');
			var charsetEl = document.getElementById('dnth-pk-charset');
			var countEl = document.getElementById('dnth-pk-count');
			var excludeAmbEl = document.getElementById('dnth-pk-exclude-amb');

			var strengthLabel = document.getElementById('dnth-pk-strength-label');
			var entropyLabel = document.getElementById('dnth-pk-entropy-label');
			var meterFill = document.getElementById('dnth-pk-meter-fill');
			var listWrap = document.getElementById('dnth-pk-list');
			var copyAllBtn = document.getElementById('dnth-pk-copy-all');
			var copyAllLabel = document.getElementById('dnth-pk-copy-all-label');
			var dlBtn = document.getElementById('dnth-pk-dl-btn');
			var faqDetails = document.querySelectorAll('#dnth-pk-faq details.dnth-pkfaq-item');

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

			var activeMode = 'password';
			var generatedItems = [];

			function escapeHtml(str) {
				return String(str || '')
					.replace(/&/g, '&amp;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;');
			}

			function filterAmbiguous(chars) {
				if (!excludeAmbEl || !excludeAmbEl.checked) return chars;
				return chars.replace(/[0O1lI]/g, '');
			}

			function getPool() {
				if (activeMode === 'apikey') {
					var kind = charsetEl ? charsetEl.value : 'alnum';
					var pool = '';
					if (kind === 'hex') {
						pool = '0123456789abcdef';
					} else if (kind === 'lower_num') {
						pool = 'abcdefghijklmnopqrstuvwxyz0123456789';
					} else {
						pool = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
					}
					return filterAmbiguous(pool);
				}

				var parts = [];
				if (upperEl && upperEl.checked) parts.push('ABCDEFGHIJKLMNOPQRSTUVWXYZ');
				if (lowerEl && lowerEl.checked) parts.push('abcdefghijklmnopqrstuvwxyz');
				if (digitsEl && digitsEl.checked) parts.push('0123456789');
				if (symbolsEl && symbolsEl.checked) parts.push('!@#$%^&*()-_=+[]{}');

				if (!parts.length) {
					if (lowerEl) lowerEl.checked = true;
					parts.push('abcdefghijklmnopqrstuvwxyz');
				}
				return filterAmbiguous(parts.join(''));
			}

			function randomIntBelow(max) {
				if (max <= 0) return 0;
				if (window.crypto && typeof window.crypto.getRandomValues === 'function') {
					var maxUint = 0xffffffff;
					var limit = maxUint - (maxUint % max);
					var arr = new Uint32Array(1);
					var val = 0;
					do {
						window.crypto.getRandomValues(arr);
						val = arr[0];
					} while (val >= limit);
					return val % max;
				}
				return Math.floor(Math.random() * max);
			}

			function generateSingleSecret(pool, len) {
				var safePool = pool || 'abcdefghijklmnopqrstuvwxyz0123456789';
				var body = '';
				for (var i = 0; i < len; i++) {
					body += safePool.charAt(randomIntBelow(safePool.length));
				}
				if (activeMode === 'apikey') {
					var pfx = prefixEl ? prefixEl.value.trim() : '';
					return pfx + body;
				}
				return body;
			}

			function updateStrength(poolSize, len) {
				var bits = poolSize > 1 ? Math.round(len * (Math.log(poolSize) / Math.LN2)) : 0;
				var pct = Math.min(100, Math.max(12, Math.round((bits / 140) * 100)));
				var label = 'Moderate';
				var color = '#d97706';

				if (bits >= 100) {
					label = 'Very Strong';
					color = '#16a34a';
				} else if (bits >= 70) {
					label = 'Strong';
					color = '#0284c7';
				} else if (bits < 48) {
					label = 'Weak';
					color = '#dc2626';
				}

				if (strengthLabel) strengthLabel.textContent = 'Strength: ' + label;
				if (entropyLabel) entropyLabel.textContent = '~' + bits + ' bits entropy';
				if (meterFill) {
					meterFill.style.width = pct + '%';
					meterFill.style.background = color;
				}
			}

			function regenerateBatch() {
				var len = lengthEl ? (parseInt(lengthEl.value, 10) || 20) : 20;
				if (lengthVal) lengthVal.textContent = String(len);

				var count = countEl ? (parseInt(countEl.value, 10) || 5) : 5;
				var pool = getPool();

				generatedItems = [];
				for (var i = 0; i < count; i++) {
					generatedItems.push(generateSingleSecret(pool, len));
				}

				updateStrength(pool.length, len);

				if (listWrap) {
					listWrap.innerHTML = generatedItems.map(function(secret, idx) {
						return '<div class="dnth-pk-item">' +
							'<span class="dnth-pk-secret">' + escapeHtml(secret) + '</span>' +
							'<button type="button" class="dnth-pk-item-copy js-pk-copy" data-pidx="' + idx + '">Copy</button>' +
							'</div>';
					}).join('');
				}
			}

			function copyTextToClipboard(text, onSuccess) {
				if (!text) return;
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(text).then(onSuccess).catch(function() {
						onSuccess();
					});
				} else {
					var ta = document.createElement('textarea');
					ta.value = text;
					ta.setAttribute('readonly', '');
					ta.style.position = 'absolute';
					ta.style.left = '-9999px';
					document.body.appendChild(ta);
					ta.select();
					document.execCommand('copy');
					document.body.removeChild(ta);
					onSuccess();
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					activeMode = btn.getAttribute('data-pkmode') || 'password';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');

					var isApi = activeMode === 'apikey';
					if (charChecksWrap) charChecksWrap.style.display = isApi ? 'none' : 'grid';
					if (apiOptsWrap) apiOptsWrap.style.display = isApi ? 'grid' : 'none';
					if (lengthEl && !isApi && parseInt(lengthEl.value, 10) > 32) {
						lengthEl.value = '20';
					} else if (lengthEl && isApi && parseInt(lengthEl.value, 10) < 24) {
						lengthEl.value = '32';
					}
					regenerateBatch();
				});
			});

			if (regenBtn) {
				regenBtn.addEventListener('click', regenerateBatch);
			}

			[lengthEl, upperEl, lowerEl, digitsEl, symbolsEl, prefixEl, charsetEl, countEl, excludeAmbEl].forEach(function(el) {
				if (!el) return;
				var evt = (el.tagName === 'SELECT' || el.type === 'checkbox') ? 'change' : 'input';
				el.addEventListener(evt, regenerateBatch);
			});

			if (listWrap) {
				listWrap.addEventListener('click', function(e) {
					var btn = e.target.closest('.js-pk-copy');
					if (!btn) return;
					var idx = parseInt(btn.getAttribute('data-pidx'), 10);
					var secret = generatedItems[idx];
					copyTextToClipboard(secret, function() {
						btn.textContent = 'Copied';
						setTimeout(function() { btn.textContent = 'Copy'; }, 1400);
					});
				});
			}

			if (copyAllBtn) {
				copyAllBtn.addEventListener('click', function() {
					var joined = generatedItems.join('\n');
					copyTextToClipboard(joined, function() {
						if (copyAllLabel) copyAllLabel.textContent = 'Copied!';
						setTimeout(function() {
							if (copyAllLabel) copyAllLabel.textContent = 'Copy All';
						}, 1500);
					});
				});
			}

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					var joined = generatedItems.join('\n');
					if (!joined) return;
					var blob = new Blob([joined + '\n'], { type: 'text/plain;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = activeMode === 'apikey' ? 'generated-api-keys.txt' : 'generated-passwords.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(url);
				});
			}

			regenerateBatch();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();