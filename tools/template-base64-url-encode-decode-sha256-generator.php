<?php
/**
 * Template Name: Tool - Base64, URL Encode/Decode & SHA-256 Hash Generator
 * Description: Client-side UTF-8 safe Base64 encode/decode, URL encode/decode, and Web Crypto SHA-256 / SHA-512 hash generator with swap/clear controls, byte/char stats, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Base64, URL Encode/Decode & SHA-256 Hash Generator', 'devnahian' );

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

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'DeveloperApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'UTF-8 safe Base64 encoding and decoding',
				'URL component and full URI encoding and decoding',
				'Web Crypto API SHA-256 and SHA-512 hash generator',
				'Zero server upload browser-only developer utility',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'Is Base64 encoding an encryption method?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Base64 is a reversible text encoding scheme rather than encryption or hashing, so anyone can decode a Base64 string without a secret key.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I hash passwords with SHA-256?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Fast general-purpose hashes like SHA-256 are not designed for password storage on their own; use dedicated password hashing algorithms such as bcrypt or Argon2 on the server for passwords.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does this Base64 tool support non-ASCII and Unicode characters?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. It encodes and decodes UTF-8 byte sequences so accented letters and Unicode characters are handled safely.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my strings or tokens sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All encoding, decoding, and cryptographic hashing run locally in your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom API integrations or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom integrations, developer utilities, or WordPress engineering.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-enc-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-enc-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-enc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-enc-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-enc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-enc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-enc-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #eff6ff;
			border: 1px solid #bfdbfe;
			color: #1d4ed8;
			line-height: 1.2;
		}
		.dnth-enc-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-enc-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Action Bar */
		.dnth-enc-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) {
			.dnth-enc-bar {
				padding: 12px;
				border-radius: 14px;
			}
		}
		.dnth-enc-acts {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) {
			.dnth-enc-acts {
				width: auto;
			}
		}
		.dnth-enc-act-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 14px;
			min-height: 38px;
			border-radius: 10px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) {
			.dnth-enc-act-btn {
				flex: 1 1 calc(50% - 4px);
				text-align: center;
			}
		}
		.dnth-enc-act-btn:hover,
		.dnth-enc-act-btn:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-enc-act-btn.is-primary {
			background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(15, 23, 42, 0.16);
		}
		.dnth-enc-act-btn.is-primary:hover {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
		}
		.dnth-enc-utils {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-enc-util-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 12px;
			min-height: 36px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-enc-util-btn:hover {
			border-color: #0f172a;
			color: #0f172a;
		}

		/* Grid */
		.dnth-enc-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 22px;
		}
		@media (max-width: 900px) {
			.dnth-enc-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-enc-pane {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) {
			.dnth-enc-pane {
				padding: 15px;
				border-radius: 16px;
			}
		}
		.dnth-enc-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-enc-pane-head h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-enc-copy {
			padding: 8px 14px;
			min-height: 38px;
			border-radius: 10px;
			border: none;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			color: #ffffff;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
			transition: all 0.15s ease;
		}
		.dnth-enc-copy:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
		}
		.dnth-enc-copy.is-copied {
			background: #15803d;
		}
		.dnth-enc-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 270px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.8px;
			line-height: 1.62;
			resize: vertical;
			transition: border-color 0.15s ease, box-shadow 0.15s ease;
		}
		@media (max-width: 640px) {
			.dnth-enc-textarea {
				min-height: 210px;
				padding: 13px;
				font-size: 12.2px;
			}
		}
		.dnth-enc-textarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-enc-pane-foot {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			min-height: 20px;
		}
		.dnth-enc-stat {
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
		}
		.dnth-enc-err {
			margin: 0;
			font-size: 12.5px;
			font-weight: 700;
			color: #dc2626;
		}

		/* SEO & FAQ */
		.dnth-enc-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-enc-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-enc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-enc-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-enc-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-enc-seo-card p,
		.dnth-enc-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-enc-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-enc-seo-card ol,
		.dnth-enc-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-enc-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-efaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-efaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-efaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-efaq-item summary {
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
			.dnth-efaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-efaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-efaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-efaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #eff6ff;
			color: #1d4ed8;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-efaq-item[open] .dnth-efaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-efaq-chevron {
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
		.dnth-efaq-item[open] .dnth-efaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-efaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-efaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-efaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-efaq-cta-box {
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
		.dnth-efaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-efaq-cta-btn {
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
		.dnth-efaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Encode or decode UTF-8 Base64 and URL strings, and generate SHA-256 or SHA-512 hashes locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-enc-wrap">
		<div class="dnth-container">
			<div class="dnth-enc-card">
				<div class="dnth-enc-topbar">
					<div class="dnth-enc-pills">
						<span class="dnth-enc-pill"><?php esc_html_e( 'Encoder & Hash Pro', 'devnahian' ); ?></span>
						<span class="dnth-enc-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-enc-note"><?php esc_html_e( 'UTF-8 Base64, URL & Web Crypto SHA digests', 'devnahian' ); ?></span>
				</div>

				<!-- Actions -->
				<div class="dnth-enc-bar">
					<div class="dnth-enc-acts" role="group" aria-label="<?php esc_attr_e( 'Encoding and hashing actions', 'devnahian' ); ?>">
						<button type="button" class="dnth-enc-act-btn is-primary" data-eact="b64-enc">Base64 Encode</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="b64-dec">Base64 Decode</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="url-enc">URL Encode</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="url-dec">URL Decode</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="sha-256">SHA-256</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="sha-512">SHA-512</button>
					</div>

					<div class="dnth-enc-utils">
						<button type="button" class="dnth-enc-util-btn" id="dnth-e-swap-btn">⇄ <?php esc_html_e( 'Swap', 'devnahian' ); ?></button>
						<button type="button" class="dnth-enc-util-btn" id="dnth-e-clear-btn"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Input / Output -->
				<div class="dnth-enc-grid">
					<div class="dnth-enc-pane">
						<div class="dnth-enc-pane-head">
							<h2><?php esc_html_e( 'Input', 'devnahian' ); ?></h2>
						</div>
						<textarea id="dnth-e-input" class="dnth-enc-textarea" aria-label="<?php esc_attr_e( 'Input text', 'devnahian' ); ?>">https://devnahian.com/free-tools/?ref=header&utm_medium=web</textarea>
						<div class="dnth-enc-pane-foot">
							<span class="dnth-enc-stat" id="dnth-e-in-stat">0 chars • 0 bytes</span>
							<p class="dnth-enc-err" id="dnth-e-err" role="alert"></p>
						</div>
					</div>

					<div class="dnth-enc-pane">
						<div class="dnth-enc-pane-head">
							<h2 id="dnth-e-out-title"><?php esc_html_e( 'Output', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-enc-copy" id="dnth-e-copy-btn">
								<span id="dnth-e-copy-label"><?php esc_html_e( 'Copy Output', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-e-output" class="dnth-enc-textarea" aria-label="<?php esc_attr_e( 'Encoded or hashed output', 'devnahian' ); ?>"></textarea>
						<div class="dnth-enc-pane-foot">
							<span class="dnth-enc-stat" id="dnth-e-out-stat">0 chars • 0 bytes</span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-enc-seo">
				<div class="dnth-enc-seo-grid">
					<div class="dnth-enc-seo-card">
						<h2><?php esc_html_e( 'How to Encode, Decode & Hash Strings', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Your Source Text or URL:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Paste a query string, token, or text payload into the left editor.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Select an Operation:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose Base64 Encode/Decode, URL Encode/Decode, or SHA-256 / SHA-512 hashing.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Swap Results:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Copy Output to grab the result, or swap text for reversible operations.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-enc-seo-card">
						<h2><?php esc_html_e( 'Encoding vs. Hashing at a Glance', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Encoding Is Reversible:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Base64 and URL encoding transform representations so data travels safely without losing the original content.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Hashing Is One-Way:', 'devnahian' ); ?></strong> <?php esc_html_e( 'SHA-256 and SHA-512 produce fixed-length digests and cannot be reversed back to the input.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Use URL Encoding for Query Values:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Properly escaping dynamic strings prevents broken URL query parameters.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-enc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-efaq-list" id="dnth-enc-faq">
						<details class="dnth-efaq-item" open>
							<summary>
								<span class="dnth-efaq-q-left">
									<span class="dnth-efaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Is Base64 encoding an encryption method?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-efaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-efaq-answer">
								<p><?php esc_html_e( 'No. Base64 is reversible encoding, not encryption, so encoded strings can be decoded by anyone.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-efaq-item">
							<summary>
								<span class="dnth-efaq-q-left">
									<span class="dnth-efaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I hash passwords with SHA-256?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-efaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-efaq-answer">
								<p><?php esc_html_e( 'Use dedicated password hashing such as bcrypt or Argon2 on the server for passwords rather than raw SHA-256.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-efaq-item">
							<summary>
								<span class="dnth-efaq-q-left">
									<span class="dnth-efaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Does this Base64 tool support non-ASCII and Unicode characters?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-efaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-efaq-answer">
								<p><?php esc_html_e( 'Yes. It uses UTF-8 byte encoding and decoding so non-ASCII characters work cleanly.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-efaq-item">
							<summary>
								<span class="dnth-efaq-q-left">
									<span class="dnth-efaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my strings or tokens sent to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-efaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-efaq-answer">
								<p><?php esc_html_e( 'No. All operations run locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-efaq-item">
							<summary>
								<span class="dnth-efaq-q-left">
									<span class="dnth-efaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom API integrations or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-efaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-efaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom integrations, developer utilities, or WordPress engineering, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-efaq-cta-box">
									<span class="dnth-efaq-cta-text"><?php esc_html_e( 'Need custom integrations or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-efaq-cta-btn">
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
			var inputEl = document.getElementById('dnth-e-input');
			var outEl = document.getElementById('dnth-e-output');
			var outTitle = document.getElementById('dnth-e-out-title');
			var inStatEl = document.getElementById('dnth-e-in-stat');
			var outStatEl = document.getElementById('dnth-e-out-stat');
			var errEl = document.getElementById('dnth-e-err');
			var swapBtn = document.getElementById('dnth-e-swap-btn');
			var clearBtn = document.getElementById('dnth-e-clear-btn');
			var copyBtn = document.getElementById('dnth-e-copy-btn');
			var copyLabel = document.getElementById('dnth-e-copy-label');
			var actBtns = document.querySelectorAll('.dnth-enc-act-btn');
			var faqDetails = document.querySelectorAll('#dnth-enc-faq details.dnth-efaq-item');

			var currentAct = 'b64-enc';
			var encoder = new TextEncoder();

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function updateStats() {
				var inVal = inputEl ? inputEl.value : '';
				var outVal = outEl ? outEl.value : '';
				if (inStatEl) {
					inStatEl.textContent = inVal.length + ' chars • ' + encoder.encode(inVal).length + ' bytes';
				}
				if (outStatEl) {
					outStatEl.textContent = outVal.length + ' chars • ' + encoder.encode(outVal).length + ' bytes';
				}
			}

			function encodeBase64Utf8(str) {
				var bytes = encoder.encode(str);
				var bin = '';
				for (var i = 0; i < bytes.length; i++) bin += String.fromCharCode(bytes[i]);
				return btoa(bin);
			}

			function decodeBase64Utf8(b64) {
				var bin = atob(b64.replace(/\s+/g, ''));
				var bytes = new Uint8Array(bin.length);
				for (var i = 0; i < bin.length; i++) bytes[i] = bin.charCodeAt(i);
				return new TextDecoder().decode(bytes);
			}

			function digestHex(algo, str) {
				if (!window.crypto || !window.crypto.subtle) {
					return Promise.reject(new Error('Web Crypto is unavailable in this browser context.'));
				}
				var data = encoder.encode(str);
				return window.crypto.subtle.digest(algo, data).then(function(buf) {
					var arr = Array.from(new Uint8Array(buf));
					return arr.map(function(b) { return b.toString(16).padStart(2, '0'); }).join('');
				});
			}

			function runAction() {
				if (!inputEl || !outEl) return;
				if (errEl) errEl.textContent = '';
				var src = inputEl.value;

				if (!src) {
					outEl.value = '';
					updateStats();
					return;
				}

				try {
					if (currentAct === 'b64-enc') {
						if (outTitle) outTitle.textContent = 'Base64 Encoded';
						outEl.value = encodeBase64Utf8(src);
						updateStats();
					} else if (currentAct === 'b64-dec') {
						if (outTitle) outTitle.textContent = 'Base64 Decoded';
						outEl.value = decodeBase64Utf8(src);
						updateStats();
					} else if (currentAct === 'url-enc') {
						if (outTitle) outTitle.textContent = 'URL Encoded';
						outEl.value = encodeURIComponent(src);
						updateStats();
					} else if (currentAct === 'url-dec') {
						if (outTitle) outTitle.textContent = 'URL Decoded';
						outEl.value = decodeURIComponent(src);
						updateStats();
					} else if (currentAct === 'sha-256' || currentAct === 'sha-512') {
						var algo = currentAct === 'sha-512' ? 'SHA-512' : 'SHA-256';
						if (outTitle) outTitle.textContent = algo + ' Digest';
						digestHex(algo, src).then(function(hex) {
							outEl.value = hex;
							updateStats();
						}).catch(function(e) {
							if (errEl) errEl.textContent = e.message;
							updateStats();
						});
					}
				} catch (err) {
					if (errEl) errEl.textContent = 'Invalid input for selected operation.';
					updateStats();
				}
			}

			actBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentAct = btn.getAttribute('data-eact') || 'b64-enc';
					actBtns.forEach(function(b) { b.classList.remove('is-primary'); });
					btn.classList.add('is-primary');
					runAction();
				});
			});

			if (swapBtn && inputEl && outEl) {
				swapBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					if (currentAct === 'b64-enc') {
						currentAct = 'b64-dec';
					} else if (currentAct === 'b64-dec') {
						currentAct = 'b64-enc';
					} else if (currentAct === 'url-enc') {
						currentAct = 'url-dec';
					} else if (currentAct === 'url-dec') {
						currentAct = 'url-enc';
					}
					actBtns.forEach(function(b) {
						if (b.getAttribute('data-eact') === currentAct) b.classList.add('is-primary');
						else b.classList.remove('is-primary');
					});
					inputEl.value = outEl.value;
					runAction();
				});
			}

			if (clearBtn && inputEl && outEl) {
				clearBtn.addEventListener('click', function() {
					inputEl.value = '';
					outEl.value = '';
					if (errEl) errEl.textContent = '';
					updateStats();
					inputEl.focus();
				});
			}

			if (inputEl) inputEl.addEventListener('input', runAction);

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Output';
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

			runAction();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();