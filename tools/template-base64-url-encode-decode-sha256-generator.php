<?php
/**
 * Template Name: Tool - Base64, URL Encode/Decode & SHA-256 Hash Generator
 * Description: Client-side UTF-8 safe Base64 (standard & URL-safe), JWT payload decoder, URL encode/decode, local file checksum/Base64 encoder, and Web Crypto SHA-256 / SHA-512 / HMAC-SHA256 generator with uppercase toggle, TXT download, live usage counter, and full SEO schema.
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
			'description'         => 'Free online Base64, URL Encode/Decode, JWT Inspector & SHA-256 / SHA-512 / HMAC Hash Generator. Encode UTF-8 strings or local files, verify checksums, and decode tokens locally in your browser.',
			'applicationCategory' => 'DeveloperApplication',
			'browserRequirements' => 'Requires JavaScript and Web Crypto API. Works in all modern browsers.',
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
				'UTF-8 safe Base64 and URL-safe Base64 encoding and decoding',
				'JWT token header and payload decoder',
				'URL component encoding and decoding',
				'Web Crypto API SHA-256, SHA-512, and HMAC-SHA256 digest generator with uppercase toggle',
				'Local file SHA-256 checksum and Base64 converter with zero server upload',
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
					'name'           => 'Is Base64 encoding an encryption method?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Base64 is a reversible text encoding scheme rather than encryption or hashing, so anyone can decode a Base64 string without a secret key.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I verify the SHA-256 checksum of a local file?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Click Select File to compute the exact SHA-256, SHA-512, or Base64 output of any local file directly inside your browser without uploading it.',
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
						'text'  => 'Yes. It encodes and decodes UTF-8 byte sequences as well as URL-safe Base64 and JWT payloads so Unicode characters are handled accurately.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my strings, secret keys, or files sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All encoding, decoding, file reading, and cryptographic hashing run locally inside your browser with zero server upload.',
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
		@media (max-width: 640px) { .dnth-enc-wrap { padding: 20px 0 68px; } }
		.dnth-enc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-enc-card { padding: 16px; border-radius: 20px; } }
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
		.dnth-enc-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-enc-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-enc-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-enc-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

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
			margin-bottom: 18px;
		}
		@media (max-width: 640px) { .dnth-enc-bar { padding: 12px; border-radius: 14px; } }
		.dnth-enc-acts {
			display: flex;
			align-items: center;
			gap: 7px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) { .dnth-enc-acts { width: auto; } }
		.dnth-enc-act-btn {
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
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) { .dnth-enc-act-btn { flex: 1 1 calc(50% - 4px); text-align: center; } }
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
			gap: 7px;
			flex-wrap: wrap;
		}
		.dnth-enc-util-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 11px;
			min-height: 36px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
			display: inline-flex;
			align-items: center;
			gap: 5px;
		}
		.dnth-enc-util-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-enc-util-btn.is-active { background: #0284c7; border-color: #0284c7; color: #ffffff; }

		/* HMAC Secret Key Bar */
		.dnth-enc-hmac-bar {
			display: none;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			border-radius: 14px;
			padding: 10px 14px;
			margin-bottom: 18px;
		}
		.dnth-enc-hmac-bar.is-visible { display: flex; }
		.dnth-enc-hmac-bar label { font-size: 12.5px; font-weight: 800; color: #0369a1; }
		.dnth-enc-hmac-input {
			flex: 1 1 220px;
			min-width: 0;
			height: 38px;
			padding: 0 12px;
			border-radius: 10px;
			border: 1px solid #7dd3fc;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
		}

		/* Grid */
		.dnth-enc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
		@media (max-width: 900px) { .dnth-enc-grid { grid-template-columns: 1fr; gap: 18px; } }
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
		@media (max-width: 640px) { .dnth-enc-pane { padding: 15px; border-radius: 16px; } }
		.dnth-enc-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-enc-pane-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-enc-head-btns { display: inline-flex; align-items: center; gap: 7px; flex-wrap: wrap; }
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
		.dnth-enc-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); }
		.dnth-enc-copy.is-copied { background: #15803d; }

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
		@media (max-width: 640px) { .dnth-enc-textarea { min-height: 210px; padding: 13px; font-size: 12.2px; } }
		.dnth-enc-textarea:focus { outline: none; border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14); }
		.dnth-enc-pane-foot {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			min-height: 20px;
		}
		.dnth-enc-stat { font-size: 12px; font-weight: 700; color: #64748b; }
		.dnth-enc-err { margin: 0; font-size: 12.5px; font-weight: 700; color: #dc2626; }

		/* SEO & FAQ */
		.dnth-enc-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-enc-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-enc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-enc-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-enc-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-enc-seo-card p, .dnth-enc-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-enc-seo-card p { margin: 0 0 12px; }
		.dnth-enc-seo-card ol, .dnth-enc-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-enc-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-efaq-list { display: flex; flex-direction: column; gap: 12px; }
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
		@media (max-width: 600px) { .dnth-efaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-efaq-item summary::-webkit-details-marker { display: none; }
		.dnth-efaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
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
		.dnth-efaq-item[open] .dnth-efaq-q-icon { background: #0284c7; color: #ffffff; }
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
		.dnth-efaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-efaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-efaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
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
		.dnth-efaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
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
		.dnth-efaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Encode or decode UTF-8 & URL-safe Base64, inspect JWT tokens, verify local file checksums, and generate SHA-256, SHA-512 & HMAC digests locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-enc-wrap">
		<div class="dnth-container">
			<div class="dnth-enc-card">
				<div class="dnth-enc-topbar">
					<div class="dnth-enc-pills">
						<span class="dnth-enc-pill"><?php esc_html_e( 'Encoder & Hash Pro', 'devnahian' ); ?></span>
						<span class="dnth-enc-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-enc-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-enc-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-enc-note"><?php esc_html_e( 'UTF-8 & URL-Safe Base64 • JWT • File Checksums • Web Crypto SHA/HMAC', 'devnahian' ); ?></span>
				</div>

				<!-- Actions -->
				<div class="dnth-enc-bar">
					<div class="dnth-enc-acts" role="group" aria-label="<?php esc_attr_e( 'Encoding and hashing actions', 'devnahian' ); ?>">
						<button type="button" class="dnth-enc-act-btn is-primary" data-eact="b64-enc">Base64 Encode</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="b64-url">URL-Safe Base64</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="b64-dec">Base64 Decode</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="jwt-dec">JWT Decode</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="url-enc">URL Encode</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="url-dec">URL Decode</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="sha-256">SHA-256</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="sha-512">SHA-512</button>
						<button type="button" class="dnth-enc-act-btn" data-eact="hmac-256">HMAC-SHA256</button>
					</div>

					<div class="dnth-enc-utils">
						<button type="button" class="dnth-enc-util-btn" id="dnth-e-case-btn" title="<?php esc_attr_e( 'Toggle uppercase/lowercase hex digests', 'devnahian' ); ?>">AA</button>
						<button type="button" class="dnth-enc-util-btn" id="dnth-e-swap-btn">⇄ <?php esc_html_e( 'Swap', 'devnahian' ); ?></button>
						<button type="button" class="dnth-enc-util-btn" id="dnth-e-clear-btn"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Optional HMAC Secret Key Bar -->
				<div class="dnth-enc-hmac-bar" id="dnth-e-hmac-bar">
					<label for="dnth-e-secret"><?php esc_html_e( 'HMAC Secret Key:', 'devnahian' ); ?></label>
					<input type="text" id="dnth-e-secret" class="dnth-enc-hmac-input" value="my-webhook-secret-key" placeholder="<?php esc_attr_e( 'Enter HMAC signing secret...', 'devnahian' ); ?>" />
				</div>

				<!-- Input / Output -->
				<div class="dnth-enc-grid">
					<div class="dnth-enc-pane">
						<div class="dnth-enc-pane-head">
							<h2><?php esc_html_e( 'Input', 'devnahian' ); ?></h2>
							<div class="dnth-enc-head-btns">
								<label class="dnth-enc-util-btn" for="dnth-e-file-input" style="cursor:pointer;" title="<?php esc_attr_e( 'Hash or Base64 encode a local file in browser', 'devnahian' ); ?>">
									&#128193; <span id="dnth-e-file-lbl"><?php esc_html_e( 'Hash / Encode File', 'devnahian' ); ?></span>
									<input type="file" id="dnth-e-file-input" style="display:none;" />
								</label>
								<button type="button" class="dnth-enc-util-btn" id="dnth-e-sample-btn"><?php esc_html_e( 'Sample', 'devnahian' ); ?></button>
							</div>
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
							<div class="dnth-enc-head-btns">
								<button type="button" class="dnth-enc-copy" id="dnth-e-copy-btn">
									<span id="dnth-e-copy-label"><?php esc_html_e( 'Copy Output', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-enc-util-btn" id="dnth-e-dl-btn"><?php esc_html_e( '.TXT', 'devnahian' ); ?></button>
							</div>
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
						<h2><?php esc_html_e( 'How to Encode, Decode & Hash Strings or Files', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Text, Paste a Token, or Select a Local File:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Type or paste your payload, or choose any local file to compute its checksum or Base64 string without uploading.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Select an Operation:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Switch between Base64, URL-Safe Base64, JWT Decode, URL Encode/Decode, SHA-256, SHA-512, or HMAC-SHA256.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy, Toggle Case, or Export:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the output in one click, toggle uppercase hex digests (AA), swap reversible values, or download a .TXT file.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-enc-seo-card">
						<h2><?php esc_html_e( 'Encoding, JWT & Cryptographic Hashing Notes', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Standard vs. URL-Safe Base64:', 'devnahian' ); ?></strong> <?php esc_html_e( 'URL-Safe Base64 replaces + and / with - and _ and strips = padding so tokens travel safely in URLs and JWTs.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Hashing & HMAC Integrity:', 'devnahian' ); ?></strong> <?php esc_html_e( 'SHA-256 and SHA-512 verify file integrity, while HMAC-SHA256 authenticates API payloads using a shared secret key.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( '100% Local Web Crypto Execution:', 'devnahian' ); ?></strong> <?php esc_html_e( 'All digests and token inspections use your browser native Web Crypto API with zero server transmission.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'No. Base64 is reversible encoding, not encryption, so encoded strings and JWT payloads can be decoded by anyone.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-efaq-item">
							<summary>
								<span class="dnth-efaq-q-left">
									<span class="dnth-efaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I verify the SHA-256 checksum of a local file?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-efaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-efaq-answer">
								<p><?php esc_html_e( 'Yes. Click Hash / Encode File to select any file on your device—its exact SHA-256, SHA-512, or Base64 string is computed locally in your browser without uploading.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'Yes. It uses UTF-8 byte encoding and decoding so non-ASCII characters, emojis, and Bengali/Unicode text work cleanly.', 'devnahian' ); ?></p>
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

			var inputEl = document.getElementById('dnth-e-input');
			var outEl = document.getElementById('dnth-e-output');
			var outTitle = document.getElementById('dnth-e-out-title');
			var inStatEl = document.getElementById('dnth-e-in-stat');
			var outStatEl = document.getElementById('dnth-e-out-stat');
			var errEl = document.getElementById('dnth-e-err');

			var hmacBar = document.getElementById('dnth-e-hmac-bar');
			var secretEl = document.getElementById('dnth-e-secret');
			var caseBtn = document.getElementById('dnth-e-case-btn');
			var swapBtn = document.getElementById('dnth-e-swap-btn');
			var clearBtn = document.getElementById('dnth-e-clear-btn');
			var sampleBtn = document.getElementById('dnth-e-sample-btn');
			var fileInput = document.getElementById('dnth-e-file-input');
			var fileLbl = document.getElementById('dnth-e-file-lbl');
			var dlBtn = document.getElementById('dnth-e-dl-btn');
			var copyBtn = document.getElementById('dnth-e-copy-btn');
			var copyLabel = document.getElementById('dnth-e-copy-label');

			var actBtns = document.querySelectorAll('.dnth-enc-act-btn');
			var faqDetails = document.querySelectorAll('#dnth-enc-faq details.dnth-efaq-item');

			var currentAct = 'b64-enc';
			var isUppercase = false;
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
					inStatEl.textContent = inVal.length.toLocaleString() + ' chars • ' + encoder.encode(inVal).length.toLocaleString() + ' bytes';
				}
				if (outStatEl) {
					outStatEl.textContent = outVal.length.toLocaleString() + ' chars • ' + encoder.encode(outVal).length.toLocaleString() + ' bytes';
				}
			}

			function bytesToBase64(bytes) {
				var bin = '';
				var chunk = 0x8000;
				for (var i = 0; i < bytes.length; i += chunk) {
					bin += String.fromCharCode.apply(null, bytes.subarray(i, i + chunk));
				}
				return btoa(bin);
			}

			function encodeBase64Utf8(str) {
				return bytesToBase64(encoder.encode(str));
			}

			function encodeUrlSafeBase64Utf8(str) {
				return encodeBase64Utf8(str).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
			}

			function decodeBase64Utf8(b64) {
				var clean = b64.replace(/\s+/g, '').replace(/-/g, '+').replace(/_/g, '/');
				while (clean.length % 4 !== 0) {
					clean += '=';
				}
				var bin = atob(clean);
				var bytes = new Uint8Array(bin.length);
				for (var i = 0; i < bin.length; i++) bytes[i] = bin.charCodeAt(i);
				return new TextDecoder().decode(bytes);
			}

			function decodeJwtToken(token) {
				var parts = token.trim().split('.');
				if (parts.length < 2) {
					throw new Error('Invalid JWT format. Expected header.payload[.signature]');
				}
				var headerObj = JSON.parse(decodeBase64Utf8(parts[0]));
				var payloadObj = JSON.parse(decodeBase64Utf8(parts[1]));
				return JSON.stringify(
					{
						header: headerObj,
						payload: payloadObj,
						signature_present: Boolean(parts[2])
					},
					null,
					2
				);
			}

			function bufferToHex(buf) {
				var arr = Array.from(new Uint8Array(buf));
				var hex = arr.map(function(b) { return b.toString(16).padStart(2, '0'); }).join('');
				return isUppercase ? hex.toUpperCase() : hex;
			}

			function digestHex(algo, bufferOrStr) {
				if (!window.crypto || !window.crypto.subtle) {
					return Promise.reject(new Error('Web Crypto is unavailable in this browser context.'));
				}
				var data = typeof bufferOrStr === 'string' ? encoder.encode(bufferOrStr) : bufferOrStr;
				return window.crypto.subtle.digest(algo, data).then(bufferToHex);
			}

			function hmacSha256Hex(secret, message) {
				if (!window.crypto || !window.crypto.subtle) {
					return Promise.reject(new Error('Web Crypto is unavailable in this browser context.'));
				}
				return window.crypto.subtle.importKey(
					'raw',
					encoder.encode(secret),
					{ name: 'HMAC', hash: 'SHA-256' },
					false,
					['sign']
				).then(function(key) {
					return window.crypto.subtle.sign('HMAC', key, encoder.encode(message));
				}).then(bufferToHex);
			}

			function runAction(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (!inputEl || !outEl) return;
				if (errEl) errEl.textContent = '';

				if (hmacBar) {
					hmacBar.classList.toggle('is-visible', currentAct === 'hmac-256');
				}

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
					} else if (currentAct === 'b64-url') {
						if (outTitle) outTitle.textContent = 'URL-Safe Base64';
						outEl.value = encodeUrlSafeBase64Utf8(src);
						updateStats();
					} else if (currentAct === 'b64-dec') {
						if (outTitle) outTitle.textContent = 'Base64 Decoded';
						outEl.value = decodeBase64Utf8(src);
						updateStats();
					} else if (currentAct === 'jwt-dec') {
						if (outTitle) outTitle.textContent = 'Decoded JWT Header & Payload';
						outEl.value = decodeJwtToken(src);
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
					} else if (currentAct === 'hmac-256') {
						var sec = secretEl ? secretEl.value : '';
						if (outTitle) outTitle.textContent = 'HMAC-SHA256 Signature';
						hmacSha256Hex(sec, src).then(function(hex) {
							outEl.value = hex;
							updateStats();
						}).catch(function(e) {
							if (errEl) errEl.textContent = e.message;
							updateStats();
						});
					}
				} catch (err) {
					if (errEl) errEl.textContent = err && err.message ? err.message : 'Invalid input for selected operation.';
					updateStats();
				}
			}

			actBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentAct = btn.getAttribute('data-eact') || 'b64-enc';
					actBtns.forEach(function(b) { b.classList.remove('is-primary'); });
					btn.classList.add('is-primary');
					runAction(true);
				});
			});

			if (caseBtn) {
				caseBtn.addEventListener('click', function() {
					isUppercase = !isUppercase;
					caseBtn.classList.toggle('is-active', isUppercase);
					runAction(true);
				});
			}

			if (secretEl) {
				secretEl.addEventListener('input', function() {
					if (currentAct === 'hmac-256') runAction(true);
				});
			}

			if (sampleBtn && inputEl) {
				sampleBtn.addEventListener('click', function() {
					if (currentAct === 'jwt-dec') {
						inputEl.value = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkFiZHVsbGFoIE5haGlhbiIsInJvbGUiOiJkZXZlbG9wZXIiLCJpYXQiOjE3MzUwMDAwMDB9.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c';
					} else if (currentAct === 'b64-dec') {
						inputEl.value = 'SGVsbG8gV29ybGQhIOKAnCBVVEYtOCBCYXNlNjQgVGVzdA==';
					} else if (currentAct === 'url-dec') {
						inputEl.value = 'https%3A%2F%2Fdevnahian.com%2Ffree-tools%2F%3Ftool%3Dbase64%26lang%3Dbn';
					} else {
						inputEl.value = '{"user":"devnahian","plan":"pro","tags":["seo","wordpress","ai"]}';
					}
					runAction(true);
				});
			}

			if (fileInput) {
				fileInput.addEventListener('change', function() {
					var file = fileInput.files && fileInput.files[0];
					if (!file) return;
					recordToolUsage();
					if (fileLbl) fileLbl.textContent = file.name.slice(0, 18) + (file.name.length > 18 ? '...' : '');

					var reader = new FileReader();
					reader.onload = function(ev) {
						var buf = ev.target && ev.target.result;
						if (!buf) return;
						var u8 = new Uint8Array(buf);
						if (inputEl) {
							inputEl.value = '[Local File: ' + file.name + ' • ' + u8.length.toLocaleString() + ' bytes]';
						}
						if (errEl) errEl.textContent = '';

						if (currentAct === 'sha-512') {
							if (outTitle) outTitle.textContent = 'File SHA-512 Checksum';
							digestHex('SHA-512', u8).then(function(hex) {
								if (outEl) outEl.value = hex;
								updateStats();
							});
						} else if (currentAct === 'b64-enc' || currentAct === 'b64-url') {
							if (outTitle) outTitle.textContent = 'File Base64 Output';
							var b64 = bytesToBase64(u8);
							if (outEl) outEl.value = currentAct === 'b64-url' ? b64.replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '') : b64;
							updateStats();
						} else {
							currentAct = 'sha-256';
							actBtns.forEach(function(b) {
								b.classList.toggle('is-primary', b.getAttribute('data-eact') === 'sha-256');
							});
							if (outTitle) outTitle.textContent = 'File SHA-256 Checksum';
							digestHex('SHA-256', u8).then(function(hex) {
								if (outEl) outEl.value = hex;
								updateStats();
							});
						}
					};
					reader.readAsArrayBuffer(file);
				});
			}

			if (swapBtn && inputEl && outEl) {
				swapBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					if (currentAct === 'b64-enc' || currentAct === 'b64-url') {
						currentAct = 'b64-dec';
					} else if (currentAct === 'b64-dec') {
						currentAct = 'b64-enc';
					} else if (currentAct === 'url-enc') {
						currentAct = 'url-dec';
					} else if (currentAct === 'url-dec') {
						currentAct = 'url-enc';
					}
					actBtns.forEach(function(b) {
						b.classList.toggle('is-primary', b.getAttribute('data-eact') === currentAct);
					});
					inputEl.value = outEl.value;
					runAction(true);
				});
			}

			if (clearBtn && inputEl && outEl) {
				clearBtn.addEventListener('click', function() {
					inputEl.value = '';
					outEl.value = '';
					if (errEl) errEl.textContent = '';
					if (fileLbl) fileLbl.textContent = 'Hash / Encode File';
					updateStats();
					inputEl.focus();
				});
			}

			if (inputEl) inputEl.addEventListener('input', function() { runAction(true); });

			if (dlBtn && outEl) {
				dlBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
					var blob = new Blob([outEl.value + '\n'], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = currentAct + '-output.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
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

			runAction(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();