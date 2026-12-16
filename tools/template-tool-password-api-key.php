<?php
/**
 * Template Name: Tool - Strong Password & API Key Generator
 * Description: Client-side strong password, memorable passphrase, API key, and WordPress wp-config.php salts generator using Web Crypto API with entropy & crack-time meter, quick presets, local preferences auto-save, batch output, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Strong Password & API Key Generator', 'devnahian' );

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
			'description'         => 'Free online Strong Password & API Key Generator. Generate cryptographically random passwords, passphrases, API keys, and WordPress wp-config.php salts locally in your browser using Web Crypto with entropy scoring, one-click copy, and .TXT export.',
			'applicationCategory' => 'SecurityApplication',
			'browserRequirements' => 'Requires JavaScript and Web Crypto API. Works in all modern desktop and mobile browsers.',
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
				'Cryptographically random password, passphrase, and API key generator',
				'WordPress wp-config.php security salts generator',
				'Customizable length, character pools, and prefix formats',
				'Entropy and crack-time estimation with one-click copy or .TXT export with zero server upload',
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
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(225, 29, 72, 0.07), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-pk-wrap { padding: 20px 0 68px; } }
		.dnth-pk-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-pk-card { padding: 16px; border-radius: 20px; } }
		.dnth-pk-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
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
			gap: 5px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #fff1f2;
			border: 1px solid #fecdd3;
			color: #be123c;
			line-height: 1.2;
		}
		.dnth-pk-pill.is-blue {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-pk-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-pk-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-pk-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Mode & Quick Action Bar */
		.dnth-pk-bar {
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
		@media (max-width: 640px) { .dnth-pk-bar { padding: 12px; border-radius: 14px; } }
		.dnth-pk-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 720px) { .dnth-pk-modes { width: auto; } }
		.dnth-pk-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 8px 15px;
			min-height: 40px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) {
			.dnth-pk-mode-btn {
				flex: 1 1 calc(50% - 8px);
				text-align: center;
				padding: 8px 10px;
			}
		}
		.dnth-pk-mode-btn:hover,
		.dnth-pk-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-pk-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}
		.dnth-pk-regen-btn {
			appearance: none;
			border: none;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			color: #ffffff;
			padding: 9px 18px;
			min-height: 40px;
			border-radius: 11px;
			font-size: 13px;
			font-weight: 700;
			cursor: pointer;
			box-shadow: 0 6px 14px rgba(2, 132, 199, 0.22);
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) { .dnth-pk-regen-btn { width: 100%; } }
		.dnth-pk-regen-btn:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); }

		/* Main Workspace */
		.dnth-pk-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-pk-grid { grid-template-columns: 1fr; gap: 18px; } }

		.dnth-pk-controls {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-pk-controls { padding: 15px; border-radius: 16px; } }
		.dnth-pk-slider-row {
			display: flex;
			flex-direction: column;
			gap: 8px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 13px 14px;
		}
		.dnth-pk-slider-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-pk-val-badge {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12px;
			font-weight: 800;
			background: #e0f2fe;
			color: #0369a1;
			padding: 2px 9px;
			border-radius: 999px;
		}
		.dnth-pk-range {
			width: 100%;
			max-width: 100%;
			accent-color: #0284c7;
			cursor: pointer;
			min-height: 26px;
		}
		.dnth-pk-len-presets { display: flex; gap: 6px; flex-wrap: wrap; }
		.dnth-pk-lpreset {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #334155;
			padding: 5px 10px;
			min-height: 30px;
			border-radius: 8px;
			font-size: 11.5px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			cursor: pointer;
		}
		.dnth-pk-lpreset:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-pk-checks {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 10px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 13px 14px;
		}
		@media (max-width: 520px) { .dnth-pk-checks { grid-template-columns: 1fr; } }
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
			width: 16px;
			height: 16px;
			flex-shrink: 0;
			cursor: pointer;
		}
		.dnth-pk-field { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
		.dnth-pk-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-pk-input,
		.dnth-pk-select {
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
		.dnth-pk-input:focus, .dnth-pk-select:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-pk-row-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
		@media (max-width: 520px) { .dnth-pk-row-2 { grid-template-columns: 1fr; } }

		/* Results Panel */
		.dnth-pk-results {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-pk-results { padding: 15px; border-radius: 16px; } }
		.dnth-pk-strength-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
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
			flex-wrap: wrap;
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
		.dnth-pk-out-head h2 { margin: 0; font-size: 1.06rem; font-weight: 800; color: #0f172a; }
		.dnth-pk-out-btns { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
		@media (max-width: 480px) {
			.dnth-pk-out-btns { width: 100%; }
			.dnth-pk-copy-all,
			.dnth-pk-dl-btn { flex: 1 1 auto; text-align: center; }
		}
		.dnth-pk-copy-all {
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
		.dnth-pk-copy-all:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); }
		.dnth-pk-copy-all.is-copied { background: #15803d; }
		.dnth-pk-dl-btn {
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
		.dnth-pk-dl-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-pk-list { display: flex; flex-direction: column; gap: 9px; }
		.dnth-pk-item {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			background: #0f172a;
			border: 1px solid #1e293b;
			border-radius: 13px;
			padding: 11px 14px;
			min-width: 0;
		}
		.dnth-pk-secret {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.8px;
			font-weight: 700;
			color: #f8fafc;
			word-break: break-all;
			flex: 1;
			min-width: 0;
		}
		.dnth-pk-item-copy {
			appearance: none;
			border: 1px solid #334155;
			background: #1e293b;
			color: #f8fafc;
			padding: 6px 12px;
			min-height: 34px;
			border-radius: 9px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			flex-shrink: 0;
		}
		.dnth-pk-item-copy:hover { border-color: #38bdf8; background: #0284c7; color: #ffffff; }
		.dnth-pk-salts-area {
			display: none;
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 235px;
			padding: 14px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12px;
			line-height: 1.65;
			resize: vertical;
		}

		/* SEO Section Below Tool */
		.dnth-pk-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-pk-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-pk-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-pk-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-pk-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-pk-seo-card p, .dnth-pk-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-pk-seo-card p { margin: 0 0 12px; }
		.dnth-pk-seo-card ol, .dnth-pk-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-pk-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-pkfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-pkfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-pkfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-pkfaq-item summary {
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
		@media (max-width: 600px) { .dnth-pkfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-pkfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-pkfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-pkfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #fff1f2;
			color: #be123c;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-pkfaq-item[open] .dnth-pkfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-pkfaq-chevron {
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
		.dnth-pkfaq-item[open] .dnth-pkfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-pkfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-pkfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-pkfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-pkfaq-cta-box {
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
		.dnth-pkfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-pkfaq-cta-btn {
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
		.dnth-pkfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Generate strong passwords, memorable passphrases, API keys, and WordPress security salts locally in your browser using Web Crypto.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-pk-wrap">
		<div class="dnth-container">
			<div class="dnth-pk-card">
				<div class="dnth-pk-topbar">
					<div class="dnth-pk-pills">
						<span class="dnth-pk-pill"><?php esc_html_e( 'Web Crypto Generator Pro', 'devnahian' ); ?></span>
						<span class="dnth-pk-pill is-blue"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-pk-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-pk-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-pk-note"><?php esc_html_e( 'Generated locally with crypto.getRandomValues()', 'devnahian' ); ?></span>
				</div>

				<!-- Mode & Regenerate Bar -->
				<div class="dnth-pk-bar">
					<div class="dnth-pk-modes" role="group" aria-label="<?php esc_attr_e( 'Generator mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-pk-mode-btn is-active" data-pkmode="password"><?php esc_html_e( 'Strong Password', 'devnahian' ); ?></button>
						<button type="button" class="dnth-pk-mode-btn" data-pkmode="passphrase"><?php esc_html_e( 'Passphrase', 'devnahian' ); ?></button>
						<button type="button" class="dnth-pk-mode-btn" data-pkmode="apikey"><?php esc_html_e( 'API Key / Token', 'devnahian' ); ?></button>
						<button type="button" class="dnth-pk-mode-btn" data-pkmode="wpsalts"><?php esc_html_e( 'WP Config Salts', 'devnahian' ); ?></button>
					</div>
					<button type="button" class="dnth-pk-regen-btn" id="dnth-pk-regen-btn"><?php esc_html_e( 'Generate New', 'devnahian' ); ?></button>
				</div>

				<!-- Workspace -->
				<div class="dnth-pk-grid">
					<div class="dnth-pk-controls">
						<div class="dnth-pk-slider-row" id="dnth-pk-len-wrap">
							<div class="dnth-pk-slider-top">
								<label for="dnth-pk-length" id="dnth-pk-len-title"><?php esc_html_e( 'Password Length', 'devnahian' ); ?></label>
								<span class="dnth-pk-val-badge" id="dnth-pk-length-val">20</span>
							</div>
							<input type="range" id="dnth-pk-length" class="dnth-pk-range" min="8" max="64" step="1" value="20" />
							<div class="dnth-pk-len-presets" id="dnth-pk-len-presets">
								<button type="button" class="dnth-pk-lpreset" data-plen="16">16</button>
								<button type="button" class="dnth-pk-lpreset" data-plen="24">24</button>
								<button type="button" class="dnth-pk-lpreset" data-plen="32">32</button>
								<button type="button" class="dnth-pk-lpreset" data-plen="48">48</button>
							</div>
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

						<!-- Passphrase Options -->
						<div class="dnth-pk-row-2" id="dnth-pk-phrase-opts" style="display:none;">
							<div class="dnth-pk-field">
								<label for="dnth-pk-sep"><?php esc_html_e( 'Word Separator', 'devnahian' ); ?></label>
								<select id="dnth-pk-sep" class="dnth-pk-select">
									<option value="-" selected><?php esc_html_e( 'Hyphen (word-word)', 'devnahian' ); ?></option>
									<option value="_"><?php esc_html_e( 'Underscore (word_word)', 'devnahian' ); ?></option>
									<option value="."><?php esc_html_e( 'Dot (word.word)', 'devnahian' ); ?></option>
								</select>
							</div>
							<div class="dnth-pk-field">
								<label for="dnth-pk-phrase-num"><?php esc_html_e( 'Formatting Options', 'devnahian' ); ?></label>
								<div class="dnth-pk-checks" style="padding:8px 11px;grid-template-columns:1fr;gap:6px;">
									<label class="dnth-pk-check">
										<input type="checkbox" id="dnth-pk-phrase-num" checked />
										<span><?php esc_html_e( 'Add 2-digit suffix', 'devnahian' ); ?></span>
									</label>
									<label class="dnth-pk-check">
										<input type="checkbox" id="dnth-pk-phrase-cap" />
										<span><?php esc_html_e( 'Capitalize words', 'devnahian' ); ?></span>
									</label>
								</div>
							</div>
						</div>

						<!-- API Key Options -->
						<div class="dnth-pk-row-2" id="dnth-pk-api-opts" style="display:none;">
							<div class="dnth-pk-field">
								<label for="dnth-pk-prefix"><?php esc_html_e( 'Key Prefix (Optional)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-pk-prefix" class="dnth-pk-input" value="key_live_" placeholder="e.g. sk_live_, api_" />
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

						<div class="dnth-pk-row-2" id="dnth-pk-batch-row">
							<div class="dnth-pk-field">
								<label for="dnth-pk-count"><?php esc_html_e( 'Batch Quantity', 'devnahian' ); ?></label>
								<select id="dnth-pk-count" class="dnth-pk-select">
									<option value="1">1 item</option>
									<option value="5" selected>5 items</option>
									<option value="10">10 items</option>
								</select>
							</div>
							<div class="dnth-pk-field" id="dnth-pk-amb-wrap">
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
								<span id="dnth-pk-entropy-label" class="dnth-pk-note">~131 bits • Crack time: Centuries</span>
							</div>
							<div class="dnth-pk-meter">
								<div class="dnth-pk-meter-fill" id="dnth-pk-meter-fill"></div>
							</div>
						</div>

						<div class="dnth-pk-out-head">
							<h2 id="dnth-pk-out-title"><?php esc_html_e( 'Generated Strong Passwords', 'devnahian' ); ?></h2>
							<div class="dnth-pk-out-btns">
								<button type="button" class="dnth-pk-copy-all" id="dnth-pk-copy-all">
									<span id="dnth-pk-copy-all-label"><?php esc_html_e( 'Copy All', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-pk-dl-btn" id="dnth-pk-dl-btn"><?php esc_html_e( 'Download .TXT', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-pk-list" id="dnth-pk-list"></div>
						<textarea id="dnth-pk-salts-area" class="dnth-pk-salts-area" readonly aria-label="<?php esc_attr_e( 'Generated WordPress salts', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & Security Guide -->
			<div class="dnth-pk-seo">
				<div class="dnth-pk-seo-grid">
					<div class="dnth-pk-seo-card">
						<h2><?php esc_html_e( 'How to Generate Strong Passwords & API Keys', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Select Generator Mode:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose Strong Password, Passphrase, API Key / Token, or WP Config Salts depending on your workflow.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Adjust Length & Character Sets:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Longer strings with diverse character pools increase entropy and make guessing far harder.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy and Store Securely:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy any generated item immediately and save it in your password manager or secure configuration store.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-pk-seo-card">
						<h2><?php esc_html_e( 'Key & Password Security Best Practices', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Never Reuse Passwords Across Accounts:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Give every critical account—especially hosting, admin panels, and databases—its own unique credential.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Secret API Keys Off Public Frontend Code:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Private or secret keys should stay on the server or in environment variables, never exposed in public HTML or browser JavaScript.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Rotate Keys & WP Salts Periodically:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Generate fresh salts or API keys whenever a team member leaves or exposure is suspected.', 'devnahian' ); ?></li>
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

			var modeBtns = document.querySelectorAll('.dnth-pk-mode-btn');
			var regenBtn = document.getElementById('dnth-pk-regen-btn');
			var lenWrap = document.getElementById('dnth-pk-len-wrap');
			var lenTitle = document.getElementById('dnth-pk-len-title');
			var lengthEl = document.getElementById('dnth-pk-length');
			var lengthVal = document.getElementById('dnth-pk-length-val');
			var lenPresetsWrap = document.getElementById('dnth-pk-len-presets');
			var charChecksWrap = document.getElementById('dnth-pk-char-checks');
			var phraseOptsWrap = document.getElementById('dnth-pk-phrase-opts');
			var apiOptsWrap = document.getElementById('dnth-pk-api-opts');
			var batchRow = document.getElementById('dnth-pk-batch-row');
			var ambWrap = document.getElementById('dnth-pk-amb-wrap');

			var upperEl = document.getElementById('dnth-pk-upper');
			var lowerEl = document.getElementById('dnth-pk-lower');
			var digitsEl = document.getElementById('dnth-pk-digits');
			var symbolsEl = document.getElementById('dnth-pk-symbols');
			var sepEl = document.getElementById('dnth-pk-sep');
			var phraseNumEl = document.getElementById('dnth-pk-phrase-num');
			var phraseCapEl = document.getElementById('dnth-pk-phrase-cap');
			var prefixEl = document.getElementById('dnth-pk-prefix');
			var charsetEl = document.getElementById('dnth-pk-charset');
			var countEl = document.getElementById('dnth-pk-count');
			var excludeAmbEl = document.getElementById('dnth-pk-exclude-amb');

			var strengthLabel = document.getElementById('dnth-pk-strength-label');
			var entropyLabel = document.getElementById('dnth-pk-entropy-label');
			var meterFill = document.getElementById('dnth-pk-meter-fill');
			var outTitle = document.getElementById('dnth-pk-out-title');
			var listWrap = document.getElementById('dnth-pk-list');
			var saltsArea = document.getElementById('dnth-pk-salts-area');
			var copyAllBtn = document.getElementById('dnth-pk-copy-all');
			var copyAllLabel = document.getElementById('dnth-pk-copy-all-label');
			var dlBtn = document.getElementById('dnth-pk-dl-btn');
			var faqDetails = document.querySelectorAll('#dnth-pk-faq details.dnth-pkfaq-item');

			var prefsKey = 'dnth_pass_key_prefs_v1';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			var wordBank = [
				'amber','anchor','atlas','aurora','bamboo','beacon','breeze','canyon','cedar','cipher',
				'cobalt','comet','compass','coral','cosmos','crystal','delta','dynamo','ember','falcon',
				'fjord','forest','galaxy','glacier','granite','harbor','horizon','indigo','island','jasper',
				'jungle','kestrel','lagoon','lantern','lotus','magnet','marble','meadow','meteor','mirage',
				'monarch','nebula','nectar','oasis','obsidian','olive','onyx','oracle','orchid','osprey',
				'panther','pebble','phoenix','pioneer','planet','plasma','prism','quartz','raven','redwood',
				'ripple','river','rocket','saffron','sapphire','saturn','sequoia','shadow','sierra','silver',
				'solstice','sparrow','spectrum','sphinx','spruce','summit','sunrise','thunder','timber','topaz',
				'tornado','trident','tundra','velvet','vertex','voyager','walnut','whisper','willow','zephyr'
			];

			var activeMode = 'password';
			var generatedItems = [];

			function savePrefs() {
				try {
					localStorage.setItem(prefsKey, JSON.stringify({
						mode: activeMode,
						length: lengthEl ? lengthEl.value : '20',
						upper: !!(upperEl && upperEl.checked),
						lower: !!(lowerEl && lowerEl.checked),
						digits: !!(digitsEl && digitsEl.checked),
						symbols: !!(symbolsEl && symbolsEl.checked),
						sep: sepEl ? sepEl.value : '-',
						phraseNum: !!(phraseNumEl && phraseNumEl.checked),
						phraseCap: !!(phraseCapEl && phraseCapEl.checked),
						prefix: prefixEl ? prefixEl.value : 'key_live_',
						charset: charsetEl ? charsetEl.value : 'alnum',
						count: countEl ? countEl.value : '5',
						excludeAmb: !!(excludeAmbEl && excludeAmbEl.checked)
					}));
				} catch (e) {}
			}

			function loadPrefs() {
				try {
					var raw = localStorage.getItem(prefsKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (typeof st.mode === 'string') activeMode = st.mode;
					if (upperEl && typeof st.upper === 'boolean') upperEl.checked = st.upper;
					if (lowerEl && typeof st.lower === 'boolean') lowerEl.checked = st.lower;
					if (digitsEl && typeof st.digits === 'boolean') digitsEl.checked = st.digits;
					if (symbolsEl && typeof st.symbols === 'boolean') symbolsEl.checked = st.symbols;
					if (sepEl && typeof st.sep === 'string') sepEl.value = st.sep;
					if (phraseNumEl && typeof st.phraseNum === 'boolean') phraseNumEl.checked = st.phraseNum;
					if (phraseCapEl && typeof st.phraseCap === 'boolean') phraseCapEl.checked = st.phraseCap;
					if (prefixEl && typeof st.prefix === 'string') prefixEl.value = st.prefix;
					if (charsetEl && typeof st.charset === 'string') charsetEl.value = st.charset;
					if (countEl && typeof st.count === 'string') countEl.value = st.count;
					if (excludeAmbEl && typeof st.excludeAmb === 'boolean') excludeAmbEl.checked = st.excludeAmb;
					if (lengthEl && typeof st.length === 'string') {
						applyModeRangeBounds(activeMode, false);
						var minV = parseInt(lengthEl.min, 10) || 8;
						var maxV = parseInt(lengthEl.max, 10) || 64;
						var parsed = parseInt(st.length, 10);
						if (!isNaN(parsed)) {
							lengthEl.value = String(Math.max(minV, Math.min(maxV, parsed)));
						}
					}
				} catch (e) {}
			}

			function applyModeRangeBounds(mode, resetLength) {
				if (lenWrap) lenWrap.style.display = mode === 'wpsalts' ? 'none' : 'flex';
				if (lenPresetsWrap) lenPresetsWrap.style.display = mode === 'passphrase' ? 'none' : 'flex';
				if (charChecksWrap) charChecksWrap.style.display = mode === 'password' ? 'grid' : 'none';
				if (phraseOptsWrap) phraseOptsWrap.style.display = mode === 'passphrase' ? 'grid' : 'none';
				if (apiOptsWrap) apiOptsWrap.style.display = mode === 'apikey' ? 'grid' : 'none';
				if (batchRow) batchRow.style.display = mode === 'wpsalts' ? 'none' : 'grid';
				if (ambWrap) ambWrap.style.display = mode === 'passphrase' ? 'none' : 'flex';

				if (outTitle) {
					if (mode === 'wpsalts') outTitle.textContent = 'wp-config.php Security Salts';
					else if (mode === 'passphrase') outTitle.textContent = 'Generated Passphrases';
					else if (mode === 'apikey') outTitle.textContent = 'Generated API Keys / Tokens';
					else outTitle.textContent = 'Generated Strong Passwords';
				}

				if (lengthEl && lenTitle) {
					if (mode === 'passphrase') {
						lenTitle.textContent = 'Word Count';
						lengthEl.min = '3';
						lengthEl.max = '10';
						if (resetLength) lengthEl.value = '5';
					} else if (mode === 'apikey') {
						lenTitle.textContent = 'Token Body Length';
						lengthEl.min = '16';
						lengthEl.max = '64';
						if (resetLength) lengthEl.value = '32';
					} else {
						lenTitle.textContent = 'Password Length';
						lengthEl.min = '8';
						lengthEl.max = '64';
						if (resetLength) lengthEl.value = '20';
					}
				}
			}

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

			function getEnabledPools() {
				var pools = [];
				if (upperEl && upperEl.checked) pools.push(filterAmbiguous('ABCDEFGHIJKLMNOPQRSTUVWXYZ'));
				if (lowerEl && lowerEl.checked) pools.push(filterAmbiguous('abcdefghijklmnopqrstuvwxyz'));
				if (digitsEl && digitsEl.checked) pools.push(filterAmbiguous('0123456789'));
				if (symbolsEl && symbolsEl.checked) pools.push('!@#$%^&*()-_=+[]{}');

				if (!pools.length) {
					if (lowerEl) lowerEl.checked = true;
					pools.push(filterAmbiguous('abcdefghijklmnopqrstuvwxyz'));
				}
				return pools;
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
				return getEnabledPools().join('');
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
				if (activeMode === 'passphrase') {
					var sep = sepEl ? sepEl.value : '-';
					var cap = !!(phraseCapEl && phraseCapEl.checked);
					var words = [];
					for (var w = 0; w < len; w++) {
						var wrd = wordBank[randomIntBelow(wordBank.length)];
						if (cap && wrd.length > 0) {
							wrd = wrd.charAt(0).toUpperCase() + wrd.slice(1);
						}
						words.push(wrd);
					}
					var phrase = words.join(sep);
					if (phraseNumEl && phraseNumEl.checked) {
						phrase += sep + String(10 + randomIntBelow(90));
					}
					return phrase;
				}

				if (activeMode === 'apikey') {
					var safePool = pool || 'abcdefghijklmnopqrstuvwxyz0123456789';
					var body = '';
					for (var i = 0; i < len; i++) {
						body += safePool.charAt(randomIntBelow(safePool.length));
					}
					var pfx = prefixEl ? prefixEl.value.trim() : '';
					return pfx + body;
				}

				var enabledPools = getEnabledPools();
				var combined = enabledPools.join('');
				var chars = [];
				enabledPools.forEach(function(p) {
					if (chars.length < len && p.length > 0) {
						chars.push(p.charAt(randomIntBelow(p.length)));
					}
				});
				while (chars.length < len) {
					chars.push(combined.charAt(randomIntBelow(combined.length)));
				}
				for (var j = chars.length - 1; j > 0; j--) {
					var k = randomIntBelow(j + 1);
					var tmp = chars[j];
					chars[j] = chars[k];
					chars[k] = tmp;
				}
				return chars.join('');
			}

			function generateWpSalts() {
				var keys = [
					'AUTH_KEY',
					'SECURE_AUTH_KEY',
					'LOGGED_IN_KEY',
					'NONCE_KEY',
					'AUTH_SALT',
					'SECURE_AUTH_SALT',
					'LOGGED_IN_SALT',
					'NONCE_SALT'
				];
				var saltChars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*()-_=+[]{}|;:,.<>?';
				return keys.map(function(keyName) {
					var val = '';
					for (var i = 0; i < 64; i++) {
						val += saltChars.charAt(randomIntBelow(saltChars.length));
					}
					var pad = ' '.repeat(Math.max(1, 18 - keyName.length));
					return "define( '" + keyName + "'," + pad + "'" + val + "' );";
				}).join('\n');
			}

			function updateStrength(bits) {
				var pct = Math.min(100, Math.max(12, Math.round((bits / 140) * 100)));
				var label = 'Moderate';
				var crack = 'Months to Years';
				var color = '#d97706';

				if (bits >= 120) {
					label = 'Military-Grade / Very Strong';
					crack = 'Trillions of Years';
					color = '#16a34a';
				} else if (bits >= 85) {
					label = 'Very Strong';
					crack = 'Centuries';
					color = '#16a34a';
				} else if (bits >= 65) {
					label = 'Strong';
					crack = 'Decades';
					color = '#0284c7';
				} else if (bits < 48) {
					label = 'Weak';
					crack = 'Minutes to Days';
					color = '#dc2626';
				}

				if (strengthLabel) strengthLabel.textContent = 'Strength: ' + label;
				if (entropyLabel) entropyLabel.textContent = '~' + bits + ' bits • Crack time: ' + crack;
				if (meterFill) {
					meterFill.style.width = pct + '%';
					meterFill.style.background = color;
				}
			}

			function regenerateBatch(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				if (activeMode === 'wpsalts') {
					var saltsText = generateWpSalts();
					generatedItems = [saltsText];
					updateStrength(418);
					if (listWrap) listWrap.style.display = 'none';
					if (saltsArea) {
						saltsArea.style.display = 'block';
						saltsArea.value = saltsText;
					}
					savePrefs();
					return;
				}

				if (listWrap) listWrap.style.display = 'flex';
				if (saltsArea) saltsArea.style.display = 'none';

				var len = lengthEl ? (parseInt(lengthEl.value, 10) || 20) : 20;
				if (lengthVal) lengthVal.textContent = activeMode === 'passphrase' ? (len + ' words') : String(len);

				var count = countEl ? (parseInt(countEl.value, 10) || 5) : 5;
				var pool = getPool();

				generatedItems = [];
				for (var i = 0; i < count; i++) {
					generatedItems.push(generateSingleSecret(pool, len));
				}

				var bits = 0;
				if (activeMode === 'passphrase') {
					bits = Math.round(len * (Math.log(wordBank.length) / Math.LN2)) + (phraseNumEl && phraseNumEl.checked ? 7 : 0);
				} else {
					bits = pool.length > 1 ? Math.round(len * (Math.log(pool.length) / Math.LN2)) : 0;
				}

				updateStrength(bits);

				if (listWrap) {
					listWrap.innerHTML = generatedItems.map(function(secret, idx) {
						return '<div class="dnth-pk-item">' +
							'<span class="dnth-pk-secret">' + escapeHtml(secret) + '</span>' +
							'<button type="button" class="dnth-pk-item-copy js-pk-copy" data-pidx="' + idx + '">Copy</button>' +
							'</div>';
					}).join('');
				}

				savePrefs();
			}

			function fallbackCopy(text) {
				var ta = document.createElement('textarea');
				ta.value = text;
				ta.setAttribute('readonly', '');
				ta.style.position = 'fixed';
				ta.style.left = '-9999px';
				document.body.appendChild(ta);
				ta.select();
				try { document.execCommand('copy'); } catch (e) {}
				document.body.removeChild(ta);
			}

			function copyTextToClipboard(text, onSuccess) {
				if (!text) return;
				recordToolUsage();

				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(text).then(onSuccess).catch(function() {
						fallbackCopy(text);
						onSuccess();
					});
				} else {
					fallbackCopy(text);
					onSuccess();
				}
			}

			loadPrefs();
			modeBtns.forEach(function(b) {
				b.classList.toggle('is-active', (b.getAttribute('data-pkmode') || 'password') === activeMode);
			});
			applyModeRangeBounds(activeMode, false);

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					activeMode = btn.getAttribute('data-pkmode') || 'password';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					applyModeRangeBounds(activeMode, true);
					regenerateBatch(true);
				});
			});

			document.querySelectorAll('[data-plen]').forEach(function(pBtn) {
				pBtn.addEventListener('click', function() {
					if (!lengthEl) return;
					var val = parseInt(pBtn.getAttribute('data-plen') || '20', 10) || 20;
					var minV = parseInt(lengthEl.min, 10) || 8;
					var maxV = parseInt(lengthEl.max, 10) || 64;
					lengthEl.value = String(Math.max(minV, Math.min(maxV, val)));
					regenerateBatch(true);
				});
			});

			if (regenBtn) {
				regenBtn.addEventListener('click', function() { regenerateBatch(true); });
			}

			[lengthEl, upperEl, lowerEl, digitsEl, symbolsEl, sepEl, phraseNumEl, phraseCapEl, prefixEl, charsetEl, countEl, excludeAmbEl].forEach(function(el) {
				if (!el) return;
				var evt = (el.tagName === 'SELECT' || el.type === 'checkbox') ? 'change' : 'input';
				el.addEventListener(evt, function() { regenerateBatch(true); });
			});

			if (listWrap) {
				listWrap.addEventListener('click', function(e) {
					var btn = e.target.closest('.js-pk-copy');
					if (!btn) return;
					var idx = parseInt(btn.getAttribute('data-pidx'), 10);
					var secret = generatedItems[idx];
					copyTextToClipboard(secret, function() {
						btn.textContent = 'Copied!';
						setTimeout(function() { btn.textContent = 'Copy'; }, 1400);
					});
				});
			}

			if (copyAllBtn) {
				copyAllBtn.addEventListener('click', function() {
					var joined = generatedItems.join('\n');
					copyTextToClipboard(joined, function() {
						copyAllBtn.classList.add('is-copied');
						if (copyAllLabel) copyAllLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyAllBtn.classList.remove('is-copied');
							if (copyAllLabel) copyAllLabel.textContent = 'Copy All';
						}, 1500);
					});
				});
			}

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					var joined = generatedItems.join('\n');
					if (!joined) return;
					recordToolUsage();
					var fname = activeMode === 'wpsalts' ? 'wp-config-salts.php.txt' : (activeMode === 'apikey' ? 'generated-api-keys.txt' : 'generated-passwords.txt');
					var blob = new Blob([joined + '\n'], { type: 'text/plain;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = fname;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
				});
			}

			regenerateBatch(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();