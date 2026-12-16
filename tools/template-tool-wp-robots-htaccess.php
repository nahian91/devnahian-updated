<?php
/**
 * Template Name: Tool - WordPress robots.txt & .htaccess Builder
 * Description: Client-side WordPress robots.txt and Apache .htaccess snippet generator with AI bot controls, XML-RPC & security headers, presets, local auto-save, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'WordPress robots.txt & .htaccess Builder', 'devnahian' );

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
$default_sitemap  = home_url( '/sitemap_index.xml' );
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
			'description'         => 'Free online WordPress robots.txt & .htaccess Builder. Generate clean WordPress robots.txt directives with XML sitemap and AI crawler controls, or Apache .htaccess rules for HTTPS, GZIP, browser caching, XML-RPC protection, and security headers locally in your browser.',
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
				'WordPress robots.txt generator with XML sitemap and AI crawler controls',
				'Apache .htaccess generator for HTTPS, GZIP, browser caching, XML-RPC block, and security headers',
				'Presets, local auto-save, one-click copy, and direct robots.txt or .htaccess download',
				'Zero server upload browser-only builder',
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
					'name'           => 'Where are robots.txt and .htaccess placed in WordPress?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Both files belong in the root directory of your WordPress installation (such as public_html), alongside wp-config.php and the wp-content folder.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does robots.txt block pages from being indexed by Google?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'robots.txt controls crawling rather than guaranteeing de-indexing. URLs disallowed in robots.txt may still appear in search results if linked externally, whereas noindex directives control indexing.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Will .htaccess work if my WordPress host uses Nginx?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. .htaccess is an Apache web server configuration file; Nginx servers use server block rules instead.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Should I back up my existing .htaccess file before editing it?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Always keep a backup copy of your working .htaccess file so you can restore it immediately if a server rule conflicts with your hosting environment.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help with WordPress server setup or technical SEO?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need WordPress server tuning, redirect rules, or technical SEO support, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-wprh-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(79, 70, 229, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-wprh-wrap { padding: 20px 0 68px; } }
		.dnth-wprh-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-wprh-card { padding: 16px; border-radius: 20px; } }
		.dnth-wprh-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-wprh-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wprh-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #eef2ff;
			border: 1px solid #c7d2fe;
			color: #3730a3;
			line-height: 1.2;
		}
		.dnth-wprh-pill.is-blue {
			background: #f0f9ff;
			border-color: #bae6fd;
			color: #0369a1;
		}
		.dnth-wprh-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-wprh-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode Switcher & Preset Bar */
		.dnth-wprh-modebar {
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
		@media (max-width: 640px) { .dnth-wprh-modebar { padding: 12px; border-radius: 14px; } }
		.dnth-wprh-modes { display: flex; gap: 8px; flex-wrap: wrap; width: 100%; }
		@media (min-width: 641px) { .dnth-wprh-modes { width: auto; } }
		.dnth-wprh-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 16px;
			min-height: 38px;
			border-radius: 999px;
			font-size: 13px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) { .dnth-wprh-mode-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-wprh-mode-btn:hover,
		.dnth-wprh-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-wprh-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}
		.dnth-wprh-presets {
			display: flex;
			align-items: center;
			gap: 7px;
			flex-wrap: wrap;
		}
		.dnth-wprh-preset-btn {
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
		.dnth-wprh-preset-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		/* Builder Grid */
		.dnth-wprh-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-wprh-grid { grid-template-columns: 1fr; gap: 18px; } }

		.dnth-wprh-form {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-wprh-form { padding: 15px; border-radius: 16px; } }
		.dnth-wprh-field { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
		.dnth-wprh-field-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
		}
		.dnth-wprh-field label.dnth-flabel {
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wprh-mini-reset {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #475569;
			padding: 4px 10px;
			border-radius: 8px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-wprh-mini-reset:hover { border-color: #0284c7; color: #0284c7; }

		.dnth-wprh-input,
		.dnth-wprh-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13.5px;
			font-family: inherit;
		}
		.dnth-wprh-input {
			height: 40px;
			padding: 0 12px;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.8px;
		}
		.dnth-wprh-textarea {
			padding: 10px 12px;
			line-height: 1.55;
			resize: vertical;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
		}
		.dnth-wprh-input:focus, .dnth-wprh-textarea:focus, .dnth-wprh-code:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-wprh-checks {
			display: flex;
			flex-direction: column;
			gap: 9px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 13px 14px;
		}
		.dnth-wprh-check {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			font-size: 13px;
			line-height: 1.45;
			font-weight: 600;
			color: #334155;
			cursor: pointer;
		}
		.dnth-wprh-check input {
			margin-top: 2px;
			accent-color: #0284c7;
			width: 16px;
			height: 16px;
			flex-shrink: 0;
			cursor: pointer;
		}

		/* Output Panel */
		.dnth-wprh-out {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-wprh-out { padding: 15px; border-radius: 16px; } }
		.dnth-wprh-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-wprh-out-head h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wprh-out-btns {
			display: flex;
			align-items: center;
			gap: 7px;
			flex-wrap: wrap;
		}
		@media (max-width: 480px) { .dnth-wprh-out-btns { width: 100%; } }
		.dnth-wprh-copy {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			padding: 9px 15px;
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
		@media (max-width: 480px) { .dnth-wprh-copy, .dnth-wprh-dl { flex: 1 1 auto; } }
		.dnth-wprh-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-wprh-copy.is-copied { background: #15803d; }
		.dnth-wprh-dl {
			padding: 8px 13px;
			min-height: 38px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-wprh-dl:hover { border-color: #0284c7; color: #0284c7; background: #f0f9ff; }

		.dnth-wprh-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 380px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.4px;
			line-height: 1.62;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-wprh-code { min-height: 280px; padding: 13px; font-size: 12px; } }
		.dnth-wprh-code:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		.dnth-wprh-out-foot {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 600;
			color: #64748b;
		}
		.dnth-wprh-badge {
			padding: 3px 10px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 800;
			background: #dcfce7;
			color: #15803d;
		}

		/* SEO Content & FAQ */
		.dnth-wprh-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-wprh-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-wprh-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-wprh-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-wprh-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-wprh-seo-card p, .dnth-wprh-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-wprh-seo-card p { margin: 0 0 12px; }
		.dnth-wprh-seo-card ol, .dnth-wprh-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-wprh-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-rhfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-rhfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-rhfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-rhfaq-item summary {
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
		@media (max-width: 600px) { .dnth-rhfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-rhfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-rhfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-rhfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #eef2ff;
			color: #3730a3;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-rhfaq-item[open] .dnth-rhfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-rhfaq-chevron {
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
		.dnth-rhfaq-item[open] .dnth-rhfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-rhfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-rhfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-rhfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-rhfaq-cta-box {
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
		.dnth-rhfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-rhfaq-cta-btn {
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
		.dnth-rhfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Build clean WordPress robots.txt directives and Apache .htaccess rules for crawling, AI bots, caching, redirects, and server protection.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-wprh-wrap">
		<div class="dnth-container">
			<div class="dnth-wprh-card">
				<div class="dnth-wprh-topbar">
					<div class="dnth-wprh-pills">
						<span class="dnth-wprh-pill"><?php esc_html_e( 'WordPress Server Config Pro', 'devnahian' ); ?></span>
						<span class="dnth-wprh-pill is-blue"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-wprh-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-wprh-note"><?php esc_html_e( 'Test server config changes on staging or keep a backup', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Switcher & Preset Bar -->
				<div class="dnth-wprh-modebar">
					<div class="dnth-wprh-modes" role="group" aria-label="<?php esc_attr_e( 'File type mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-wprh-mode-btn is-active" data-mode="robots">robots.txt</button>
						<button type="button" class="dnth-wprh-mode-btn" data-mode="htaccess">.htaccess</button>
					</div>

					<div class="dnth-wprh-presets">
						<span class="dnth-wprh-note"><?php esc_html_e( 'Presets:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-wprh-preset-btn" id="dnth-preset-recommended"><?php esc_html_e( 'Recommended WP', 'devnahian' ); ?></button>
						<button type="button" class="dnth-wprh-preset-btn" id="dnth-preset-aihard"><?php esc_html_e( 'AI-Hardened', 'devnahian' ); ?></button>
						<button type="button" class="dnth-wprh-preset-btn" id="dnth-preset-minimal"><?php esc_html_e( 'Minimal Clean', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Builder Workspace -->
				<div class="dnth-wprh-grid">
					<!-- robots.txt Controls -->
					<div class="dnth-wprh-form" id="dnth-panel-robots">
						<div class="dnth-wprh-field">
							<div class="dnth-wprh-field-top">
								<label for="dnth-rob-sitemap" class="dnth-flabel"><?php esc_html_e( 'XML Sitemap URL', 'devnahian' ); ?></label>
								<button type="button" class="dnth-wprh-mini-reset" id="dnth-rob-reset-sitemap"><?php esc_html_e( 'Reset Sitemap', 'devnahian' ); ?></button>
							</div>
							<input type="url" id="dnth-rob-sitemap" class="dnth-wprh-input" value="<?php echo esc_attr( $default_sitemap ); ?>" placeholder="https://example.com/sitemap_index.xml" />
						</div>

						<div class="dnth-wprh-checks">
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-rob-wpadmin" checked />
								<span><?php esc_html_e( 'Disallow /wp-admin/ while allowing /wp-admin/admin-ajax.php', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-rob-readme" checked />
								<span><?php esc_html_e( 'Block /readme.html and /license.txt exposure', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-rob-searchparam" checked />
								<span><?php esc_html_e( 'Disallow internal search result URLs (/?s= & /search/)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-rob-allow-assets" checked />
								<span><?php esc_html_e( 'Explicitly allow CSS and JS assets in /wp-content/themes/ & /wp-content/plugins/', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-rob-block-ai" />
								<span><?php esc_html_e( 'Block AI training scrapers (GPTBot, CCBot, ClaudeBot, Google-Extended)', 'devnahian' ); ?></span>
							</label>
						</div>

						<div class="dnth-wprh-field">
							<label for="dnth-rob-custom" class="dnth-flabel"><?php esc_html_e( 'Additional Custom Disallow / Allow Paths (One per line)', 'devnahian' ); ?></label>
							<textarea id="dnth-rob-custom" class="dnth-wprh-textarea" rows="3" placeholder="/draft-preview/&#10;/internal-tool/"></textarea>
						</div>
					</div>

					<!-- .htaccess Controls -->
					<div class="dnth-wprh-form" id="dnth-panel-htaccess" style="display:none;">
						<div class="dnth-wprh-checks">
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-hta-wpblock" checked />
								<span><?php esc_html_e( 'Include standard WordPress permalink rewrite rules (BEGIN WordPress)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-hta-https" checked />
								<span><?php esc_html_e( 'Force HTTPS (301 redirect from HTTP to HTTPS)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-hta-gzip" checked />
								<span><?php esc_html_e( 'Enable GZIP / Deflate compression for text, CSS, JS, and SVG', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-hta-cache" checked />
								<span><?php esc_html_e( 'Add browser cache expiration rules for WebP, AVIF, fonts, CSS & JS', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-hta-protect" checked />
								<span><?php esc_html_e( 'Protect wp-config.php, .htaccess & disable directory browsing', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-hta-xmlrpc" checked />
								<span><?php esc_html_e( 'Block xmlrpc.php to prevent brute-force & DDoS amplification', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wprh-check">
								<input type="checkbox" id="dnth-hta-headers" checked />
								<span><?php esc_html_e( 'Add essential HTTP security headers (X-Frame-Options, nosniff, Referrer-Policy)', 'devnahian' ); ?></span>
							</label>
						</div>
					</div>

					<!-- Output Panel -->
					<div class="dnth-wprh-out">
						<div class="dnth-wprh-out-head">
							<h2 id="dnth-wprh-out-title"><?php esc_html_e( 'Generated robots.txt', 'devnahian' ); ?></h2>
							<div class="dnth-wprh-out-btns">
								<button type="button" class="dnth-wprh-copy" id="dnth-wprh-copy-btn">
									<span id="dnth-wprh-copy-label"><?php esc_html_e( 'Copy Code', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-wprh-dl" id="dnth-wprh-dl-btn"><?php esc_html_e( 'Download File', 'devnahian' ); ?></button>
							</div>
						</div>

						<textarea id="dnth-wprh-output" class="dnth-wprh-code" aria-label="<?php esc_attr_e( 'Generated configuration output', 'devnahian' ); ?>"></textarea>

						<div class="dnth-wprh-out-foot">
							<span id="dnth-wprh-lines-info">0 lines</span>
							<span class="dnth-wprh-badge" id="dnth-wprh-file-badge">robots.txt</span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & Server Configuration Guide -->
			<div class="dnth-wprh-seo">
				<div class="dnth-wprh-seo-grid">
					<div class="dnth-wprh-seo-card">
						<h2><?php esc_html_e( 'How to Use robots.txt & .htaccess Safely', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose Your Configuration File:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select robots.txt to guide search engine crawlers and declare your sitemap, or select .htaccess for Apache redirects, compression, security headers, and caching.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Essential WordPress Paths Accessible:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Avoid blocking stylesheets, scripts, or AJAX endpoints that search engines and plugins rely on to render pages properly.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Upload to Your Site Root & Verify:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Place the file in your WordPress root folder and check how URLs behave in Google Search Console and your live site.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-wprh-seo-card">
						<h2><?php esc_html_e( 'Important Notes for WordPress Sites', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Crawling vs. Indexing:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Disallowing a path in robots.txt stops bots from crawling it, whereas noindex directives control whether a crawled page is indexed.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Web Server Compatibility:', 'devnahian' ); ?></strong> <?php esc_html_e( '.htaccess applies to Apache (and LiteSpeed when supported); Nginx setups require separate server configuration.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Back Up First:', 'devnahian' ); ?></strong> <?php esc_html_e( 'A single typo in .htaccess can trigger a 500 Internal Server Error, so always keep a clean backup handy.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-wprh-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-rhfaq-list" id="dnth-wprh-faq">
						<details class="dnth-rhfaq-item" open>
							<summary>
								<span class="dnth-rhfaq-q-left">
									<span class="dnth-rhfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Where are robots.txt and .htaccess placed in WordPress?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rhfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rhfaq-answer">
								<p><?php esc_html_e( 'Both files belong in the root directory of your WordPress installation alongside wp-config.php and wp-content.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rhfaq-item">
							<summary>
								<span class="dnth-rhfaq-q-left">
									<span class="dnth-rhfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
									</span>
									<span><?php esc_html_e( 'Does robots.txt block pages from being indexed by Google?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rhfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rhfaq-answer">
								<p><?php esc_html_e( 'robots.txt prevents crawling, not necessarily indexing if external links point to the URL. Use noindex tags or headers when you want a page excluded from search results.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rhfaq-item">
							<summary>
								<span class="dnth-rhfaq-q-left">
									<span class="dnth-rhfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
									</span>
									<span><?php esc_html_e( 'Will .htaccess work if my WordPress host uses Nginx?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rhfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rhfaq-answer">
								<p><?php esc_html_e( 'No. .htaccess is an Apache configuration file; Nginx uses its own server configuration blocks.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rhfaq-item">
							<summary>
								<span class="dnth-rhfaq-q-left">
									<span class="dnth-rhfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
									</span>
									<span><?php esc_html_e( 'Should I back up my existing .htaccess file before editing it?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rhfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rhfaq-answer">
								<p><?php esc_html_e( 'Yes. Always keep a backup copy of your working .htaccess file so you can restore it immediately if a server rule conflicts with your hosting environment.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rhfaq-item">
							<summary>
								<span class="dnth-rhfaq-q-left">
									<span class="dnth-rhfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help with WordPress server setup or technical SEO?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rhfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rhfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need WordPress server tuning, redirect rules, or technical SEO support, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-rhfaq-cta-box">
									<span class="dnth-rhfaq-cta-text"><?php esc_html_e( 'Need WordPress server tuning, SEO setup, or a custom tool?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-rhfaq-cta-btn">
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

			var modeBtns = document.querySelectorAll('.dnth-wprh-mode-btn');
			var panelRobots = document.getElementById('dnth-panel-robots');
			var panelHtaccess = document.getElementById('dnth-panel-htaccess');
			var outTitle = document.getElementById('dnth-wprh-out-title');
			var outputArea = document.getElementById('dnth-wprh-output');
			var copyBtn = document.getElementById('dnth-wprh-copy-btn');
			var copyLabel = document.getElementById('dnth-wprh-copy-label');
			var dlBtn = document.getElementById('dnth-wprh-dl-btn');
			var linesInfo = document.getElementById('dnth-wprh-lines-info');
			var fileBadge = document.getElementById('dnth-wprh-file-badge');

			var recBtn = document.getElementById('dnth-preset-recommended');
			var aiHardBtn = document.getElementById('dnth-preset-aihard');
			var minBtn = document.getElementById('dnth-preset-minimal');
			var faqDetails = document.querySelectorAll('#dnth-wprh-faq details.dnth-rhfaq-item');

			var defaultSitemapUrl = <?php echo wp_json_encode( $default_sitemap ); ?>;
			var robSitemap = document.getElementById('dnth-rob-sitemap');
			var robResetSitemapBtn = document.getElementById('dnth-rob-reset-sitemap');
			var robWpAdmin = document.getElementById('dnth-rob-wpadmin');
			var robReadme = document.getElementById('dnth-rob-readme');
			var robSearch = document.getElementById('dnth-rob-searchparam');
			var robAssets = document.getElementById('dnth-rob-allow-assets');
			var robBlockAi = document.getElementById('dnth-rob-block-ai');
			var robCustom = document.getElementById('dnth-rob-custom');

			var htaWpBlock = document.getElementById('dnth-hta-wpblock');
			var htaHttps = document.getElementById('dnth-hta-https');
			var htaGzip = document.getElementById('dnth-hta-gzip');
			var htaCache = document.getElementById('dnth-hta-cache');
			var htaProtect = document.getElementById('dnth-hta-protect');
			var htaXmlrpc = document.getElementById('dnth-hta-xmlrpc');
			var htaHeaders = document.getElementById('dnth-hta-headers');

			var draftKey = 'dnth_wp_robots_htaccess_v1';
			var activeMode = 'robots';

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
						mode: activeMode,
						sitemap: robSitemap ? robSitemap.value : defaultSitemapUrl,
						wpAdmin: !!(robWpAdmin && robWpAdmin.checked),
						readme: !!(robReadme && robReadme.checked),
						search: !!(robSearch && robSearch.checked),
						assets: !!(robAssets && robAssets.checked),
						blockAi: !!(robBlockAi && robBlockAi.checked),
						custom: robCustom ? robCustom.value : '',
						htaWpBlock: !!(htaWpBlock && htaWpBlock.checked),
						htaHttps: !!(htaHttps && htaHttps.checked),
						htaGzip: !!(htaGzip && htaGzip.checked),
						htaCache: !!(htaCache && htaCache.checked),
						htaProtect: !!(htaProtect && htaProtect.checked),
						htaXmlrpc: !!(htaXmlrpc && htaXmlrpc.checked),
						htaHeaders: !!(htaHeaders && htaHeaders.checked)
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(draftKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (st.mode === 'htaccess' || st.mode === 'robots') activeMode = st.mode;
					if (robSitemap && typeof st.sitemap === 'string') robSitemap.value = st.sitemap;
					if (robWpAdmin && typeof st.wpAdmin === 'boolean') robWpAdmin.checked = st.wpAdmin;
					if (robReadme && typeof st.readme === 'boolean') robReadme.checked = st.readme;
					if (robSearch && typeof st.search === 'boolean') robSearch.checked = st.search;
					if (robAssets && typeof st.assets === 'boolean') robAssets.checked = st.assets;
					if (robBlockAi && typeof st.blockAi === 'boolean') robBlockAi.checked = st.blockAi;
					if (robCustom && typeof st.custom === 'string') robCustom.value = st.custom;
					if (htaWpBlock && typeof st.htaWpBlock === 'boolean') htaWpBlock.checked = st.htaWpBlock;
					if (htaHttps && typeof st.htaHttps === 'boolean') htaHttps.checked = st.htaHttps;
					if (htaGzip && typeof st.htaGzip === 'boolean') htaGzip.checked = st.htaGzip;
					if (htaCache && typeof st.htaCache === 'boolean') htaCache.checked = st.htaCache;
					if (htaProtect && typeof st.htaProtect === 'boolean') htaProtect.checked = st.htaProtect;
					if (htaXmlrpc && typeof st.htaXmlrpc === 'boolean') htaXmlrpc.checked = st.htaXmlrpc;
					if (htaHeaders && typeof st.htaHeaders === 'boolean') htaHeaders.checked = st.htaHeaders;
				} catch (e) {}
			}

			function syncModePanels() {
				modeBtns.forEach(function(b) {
					b.classList.toggle('is-active', (b.getAttribute('data-mode') || 'robots') === activeMode);
				});
				if (panelRobots) panelRobots.style.display = activeMode === 'robots' ? 'flex' : 'none';
				if (panelHtaccess) panelHtaccess.style.display = activeMode === 'htaccess' ? 'flex' : 'none';
			}

			function buildRobotsTxt() {
				var lines = ['User-agent: *'];

				if (robAssets && robAssets.checked) {
					lines.push('Allow: /wp-content/themes/*.css');
					lines.push('Allow: /wp-content/themes/*.js');
					lines.push('Allow: /wp-content/plugins/*.css');
					lines.push('Allow: /wp-content/plugins/*.js');
				}

				if (robWpAdmin && robWpAdmin.checked) {
					lines.push('Disallow: /wp-admin/');
					lines.push('Allow: /wp-admin/admin-ajax.php');
				}

				if (robReadme && robReadme.checked) {
					lines.push('Disallow: /readme.html');
					lines.push('Disallow: /license.txt');
				}

				if (robSearch && robSearch.checked) {
					lines.push('Disallow: /?s=');
					lines.push('Disallow: /search/');
				}

				if (robCustom && robCustom.value.trim()) {
					robCustom.value.split(/\r?\n/).forEach(function(rawLine) {
						var clean = rawLine.trim();
						if (!clean) return;
						if (/^(allow|disallow):/i.test(clean)) {
							lines.push(clean);
						} else {
							var path = clean.charAt(0) === '/' ? clean : '/' + clean;
							lines.push('Disallow: ' + path);
						}
					});
				}

				if (robBlockAi && robBlockAi.checked) {
					lines.push('');
					lines.push('# Block AI Training Scrapers');
					['GPTBot', 'CCBot', 'ClaudeBot', 'Google-Extended'].forEach(function(bot) {
						lines.push('User-agent: ' + bot);
						lines.push('Disallow: /');
					});
				}

				var sm = robSitemap ? robSitemap.value.trim() : '';
				if (sm) {
					lines.push('');
					lines.push('Sitemap: ' + sm);
				}

				return lines.join('\n');
			}

			function buildHtaccess() {
				var blocks = [];

				if (htaProtect && htaProtect.checked) {
					blocks.push([
						'# Protect Sensitive Files & Disable Directory Listing',
						'<FilesMatch "^(wp-config\\.php|\\.htaccess|readme\\.html|license\\.txt)$">',
						'  Require all denied',
						'</FilesMatch>',
						'Options -Indexes'
					].join('\n'));
				}

				if (htaXmlrpc && htaXmlrpc.checked) {
					blocks.push([
						'# Block XML-RPC Brute Force',
						'<Files "xmlrpc.php">',
						'  Require all denied',
						'</Files>'
					].join('\n'));
				}

				if (htaHeaders && htaHeaders.checked) {
					blocks.push([
						'# Security Headers',
						'<IfModule mod_headers.c>',
						'  Header always set X-Content-Type-Options "nosniff"',
						'  Header always set X-Frame-Options "SAMEORIGIN"',
						'  Header always set Referrer-Policy "strict-origin-when-cross-origin"',
						'</IfModule>'
					].join('\n'));
				}

				if (htaHttps && htaHttps.checked) {
					blocks.push([
						'# Force HTTPS',
						'<IfModule mod_rewrite.c>',
						'  RewriteEngine On',
						'  RewriteCond %{HTTPS} !=on',
						'  RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]',
						'</IfModule>'
					].join('\n'));
				}

				if (htaGzip && htaGzip.checked) {
					blocks.push([
						'# Enable GZIP Compression',
						'<IfModule mod_deflate.c>',
						'  AddOutputFilterByType DEFLATE text/plain text/html text/xml text/css application/javascript application/json image/svg+xml',
						'</IfModule>'
					].join('\n'));
				}

				if (htaCache && htaCache.checked) {
					blocks.push([
						'# Browser Cache Control',
						'<IfModule mod_expires.c>',
						'  ExpiresActive On',
						'  ExpiresByType image/webp "access plus 1 year"',
						'  ExpiresByType image/avif "access plus 1 year"',
						'  ExpiresByType image/jpeg "access plus 1 year"',
						'  ExpiresByType image/png "access plus 1 year"',
						'  ExpiresByType image/svg+xml "access plus 1 month"',
						'  ExpiresByType font/woff2 "access plus 1 year"',
						'  ExpiresByType text/css "access plus 1 month"',
						'  ExpiresByType application/javascript "access plus 1 month"',
						'</IfModule>'
					].join('\n'));
				}

				if (htaWpBlock && htaWpBlock.checked) {
					blocks.push([
						'# BEGIN WordPress',
						'<IfModule mod_rewrite.c>',
						'  RewriteEngine On',
						'  RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]',
						'  RewriteBase /',
						'  RewriteRule ^index\\.php$ - [L]',
						'  RewriteCond %{REQUEST_FILENAME} !-f',
						'  RewriteCond %{REQUEST_FILENAME} !-d',
						'  RewriteRule . /index.php [L]',
						'</IfModule>',
						'# END WordPress'
					].join('\n'));
				}

				return blocks.join('\n\n') || '# Select options on the left to generate .htaccess rules.';
			}

			function updateOutput(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				var content = activeMode === 'robots' ? buildRobotsTxt() : buildHtaccess();
				if (outputArea) outputArea.value = content;
				if (outTitle) outTitle.textContent = activeMode === 'robots' ? 'Generated robots.txt' : 'Generated .htaccess';
				if (fileBadge) fileBadge.textContent = activeMode === 'robots' ? 'robots.txt' : '.htaccess';
				if (linesInfo) {
					var lineCount = content ? content.split(/\r?\n/).length : 0;
					linesInfo.textContent = lineCount + (lineCount === 1 ? ' line' : ' lines');
				}
				saveLocalState();
			}

			function applyPreset(modeType) {
				var isRec = modeType === 'recommended' || modeType === 'aihard';
				var isAi = modeType === 'aihard';

				if (activeMode === 'robots') {
					if (robWpAdmin) robWpAdmin.checked = isRec;
					if (robReadme) robReadme.checked = isRec;
					if (robSearch) robSearch.checked = isRec;
					if (robAssets) robAssets.checked = isRec;
					if (robBlockAi) robBlockAi.checked = isAi;
				} else {
					if (htaWpBlock) htaWpBlock.checked = true;
					if (htaHttps) htaHttps.checked = isRec;
					if (htaGzip) htaGzip.checked = isRec;
					if (htaCache) htaCache.checked = isRec;
					if (htaProtect) htaProtect.checked = isRec;
					if (htaXmlrpc) htaXmlrpc.checked = isRec;
					if (htaHeaders) htaHeaders.checked = isRec;
				}
				updateOutput(true);
			}

			loadLocalState();
			syncModePanels();

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					activeMode = btn.getAttribute('data-mode') || 'robots';
					syncModePanels();
					updateOutput(true);
				});
			});

			if (robResetSitemapBtn && robSitemap) {
				robResetSitemapBtn.addEventListener('click', function() {
					robSitemap.value = defaultSitemapUrl;
					updateOutput(true);
				});
			}

			if (recBtn) recBtn.addEventListener('click', function() { applyPreset('recommended'); });
			if (aiHardBtn) aiHardBtn.addEventListener('click', function() { applyPreset('aihard'); });
			if (minBtn) minBtn.addEventListener('click', function() { applyPreset('minimal'); });

			[robSitemap, robWpAdmin, robReadme, robSearch, robAssets, robBlockAi, robCustom, htaWpBlock, htaHttps, htaGzip, htaCache, htaProtect, htaXmlrpc, htaHeaders].forEach(function(el) {
				if (!el) return;
				var evt = (el.type === 'checkbox') ? 'change' : 'input';
				el.addEventListener(evt, function() { updateOutput(true); });
			});

			if (copyBtn && outputArea) {
				copyBtn.addEventListener('click', function() {
					var val = outputArea.value;
					if (!val) return;
					recordToolUsage();

					var onCopied = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Code';
						}, 1500);
					};

					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(val).then(onCopied).catch(function() {
							outputArea.select();
							try { document.execCommand('copy'); } catch (e) {}
							onCopied();
						});
					} else {
						outputArea.select();
						try { document.execCommand('copy'); } catch (e) {}
						onCopied();
					}
				});
			}

			if (dlBtn && outputArea) {
				dlBtn.addEventListener('click', function() {
					recordToolUsage();
					var filename = activeMode === 'robots' ? 'robots.txt' : '.htaccess';
					var blob = new Blob([outputArea.value], { type: 'text/plain;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = filename;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(url);
				});
			}

			updateOutput(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();