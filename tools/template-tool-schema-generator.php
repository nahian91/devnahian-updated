<?php
/**
 * Template Name: Tool - JSON-LD Schema Markup Generator
 * Description: Client-side JSON-LD structured data generator for FAQPage, Article, LocalBusiness, Product, BreadcrumbList, and HowTo schemas with live validation, Rich Results tester links, local auto-save, live usage counter, 5-item single-open FAQ with CTA, and theme-matched breadcrumb.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'JSON-LD Schema Markup Generator', 'devnahian' );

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
$site_home_url    = trailingslashit( home_url( '/' ) );
$site_name_val    = (string) get_bloginfo( 'name' );
$default_today    = wp_date( 'Y-m-d' );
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
			'description'         => 'Free online JSON-LD Schema Markup Generator. Build validated FAQPage, Article, LocalBusiness, Product, BreadcrumbList, and HowTo structured data with dynamic repeaters, live JSON check, local auto-save, and one-click script/JSON/JSONLD export.',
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
				'FAQPage, Article, LocalBusiness, Product, BreadcrumbList, and HowTo JSON-LD builder',
				'Dynamic question/answer, step, and breadcrumb repeater rows',
				'Live JSON syntax validation, local auto-save, and direct Google Rich Results Test links',
				'One-click script tag copy, raw JSON copy, and .jsonld download with zero server upload',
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
					'name'           => 'Where should I paste generated JSON-LD schema on a website?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'You can place the script type="application/ld+json" block inside the head or body section of the specific page it describes, or inject it cleanly via your theme or SEO plugin.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does JSON-LD schema guarantee rich results in Google Search?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Valid structured data helps search engines understand page entities and eligibility, but displaying rich snippets remains at Google’s discretion based on content quality and policy compliance.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How do I test my generated JSON-LD code before publishing?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Paste your code into Google’s Rich Results Test and the Schema.org validator to check for syntax errors or missing recommended fields.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my business or product details stored on this website?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All JSON-LD generation, auto-save, and validation run locally in your browser with zero server storage.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help with custom schema markup or WordPress SEO setup?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom structured data, WordPress template integration, or technical SEO support, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-schema-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(79, 70, 229, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-schema-wrap { padding: 20px 0 68px; } }
		.dnth-schema-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-schema-card { padding: 16px; border-radius: 20px; } }
		.dnth-schema-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-schema-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-schema-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #eef2ff;
			border: 1px solid #c7d2fe;
			color: #3730a3;
			line-height: 1.2;
		}
		.dnth-schema-pill.is-blue {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-schema-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-schema-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-schema-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Type Switcher Bar */
		.dnth-schema-types-bar {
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
		@media (max-width: 640px) { .dnth-schema-types-bar { padding: 12px; border-radius: 14px; } }
		.dnth-schema-types-label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-schema-types { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-stype-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 14px;
			min-height: 36px;
			border-radius: 999px;
			font-size: 12.2px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-stype-btn:hover,
		.dnth-stype-btn:focus-visible {
			border-color: #4f46e5;
			color: #4338ca;
			background: #eef2ff;
			outline: none;
		}
		.dnth-stype-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Builder Grid */
		.dnth-schema-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-schema-grid { grid-template-columns: 1fr; gap: 18px; } }

		.dnth-sform-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-sform-panel { padding: 15px; border-radius: 16px; } }
		.dnth-schema-form-group {
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		.dnth-sfield { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
		.dnth-sfield label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-sinput,
		.dnth-sselect,
		.dnth-stextarea {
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
			transition: border-color 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-sinput,
		.dnth-sselect { height: 40px; padding: 0 12px; }
		.dnth-stextarea { padding: 10px 12px; line-height: 1.55; resize: vertical; }
		.dnth-sinput:focus, .dnth-sselect:focus, .dnth-stextarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-srow-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
		@media (max-width: 600px) { .dnth-srow-2 { grid-template-columns: 1fr; } }

		/* Repeater Rows */
		.dnth-faq-builder-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-faq-entry {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px;
			display: flex;
			flex-direction: column;
			gap: 10px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-faq-entry-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			font-size: 12px;
			font-weight: 800;
			color: #475569;
		}
		.dnth-faq-remove-btn {
			appearance: none;
			border: 1px solid #e2e8f0;
			background: #f8fafc;
			color: #dc2626;
			padding: 4px 10px;
			min-height: 30px;
			border-radius: 8px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-faq-remove-btn:hover { border-color: #fca5a5; background: #fef2f2; }
		.dnth-faq-add-btn {
			appearance: none;
			align-self: flex-start;
			border: 1.5px dashed #0284c7;
			background: #f0f9ff;
			color: #0369a1;
			padding: 9px 15px;
			min-height: 38px;
			border-radius: 11px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-faq-add-btn { width: 100%; text-align: center; } }
		.dnth-faq-add-btn:hover { background: #0284c7; color: #ffffff; }

		/* Output Panel */
		.dnth-sout-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-sout-panel { padding: 15px; border-radius: 16px; } }
		.dnth-sout-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-sout-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-sout-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-sout-actions { width: 100%; } }
		.dnth-sbtn-copy {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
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
			transition: background 0.15s ease;
		}
		.dnth-sbtn-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); }
		.dnth-sbtn-copy.is-copied { background: #15803d; }
		.dnth-sbtn-secondary {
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
		@media (max-width: 480px) {
			.dnth-sbtn-copy,
			.dnth-sbtn-secondary { flex: 1 1 auto; text-align: center; }
		}
		.dnth-sbtn-secondary:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-schema-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 385px;
			padding: 16px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.4px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-schema-code { min-height: 280px; padding: 13px; font-size: 12px; } }
		.dnth-schema-code:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }
		.dnth-stest-links {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
			padding-top: 2px;
		}
		.dnth-stest-label { font-size: 12px; font-weight: 700; color: #475569; }
		.dnth-stest-btns { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
		.dnth-stest-link {
			display: inline-flex;
			align-items: center;
			gap: 4px;
			padding: 6px 11px;
			min-height: 34px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 11.8px;
			font-weight: 700;
			text-decoration: none;
			transition: all 0.15s ease;
		}
		.dnth-stest-link:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-sout-foot {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-valid-badge {
			padding: 4px 11px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 800;
			background: #dcfce7;
			color: #15803d;
		}
		.dnth-valid-badge.is-warn { background: #fef3c7; color: #92400e; }

		/* SEO Guide & FAQ */
		.dnth-schema-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-schema-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-schema-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-schema-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-schema-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-schema-seo-card p, .dnth-schema-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-schema-seo-card p { margin: 0 0 12px; }
		.dnth-schema-seo-card ol, .dnth-schema-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-schema-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-sfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-sfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-sfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-sfaq-item summary {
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
		@media (max-width: 600px) { .dnth-sfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-sfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-sfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-sfaq-q-icon {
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
		.dnth-sfaq-item[open] .dnth-sfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-sfaq-chevron {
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
		.dnth-sfaq-item[open] .dnth-sfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-sfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-sfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-sfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-sfaq-cta-box {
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
		.dnth-sfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-sfaq-cta-btn {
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
		.dnth-sfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Generate clean, validated JSON-LD structured data for FAQPage, Article, LocalBusiness, Product, BreadcrumbList, and HowTo pages.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-schema-wrap">
		<div class="dnth-container">
			<div class="dnth-schema-card">
				<div class="dnth-schema-topbar">
					<div class="dnth-schema-pills">
						<span class="dnth-schema-pill"><?php esc_html_e( 'Schema.org JSON-LD Builder Pro', 'devnahian' ); ?></span>
						<span class="dnth-schema-pill is-blue"><?php esc_html_e( 'Client-Side • Live JSON Check', 'devnahian' ); ?></span>
						<span class="dnth-schema-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-schema-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-schema-note"><?php esc_html_e( 'Outputs valid application/ld+json markup + auto-save', 'devnahian' ); ?></span>
				</div>

				<!-- Schema Type Selector -->
				<div class="dnth-schema-types-bar">
					<span class="dnth-schema-types-label"><?php esc_html_e( 'Schema Type:', 'devnahian' ); ?></span>
					<div class="dnth-schema-types" role="group" aria-label="<?php esc_attr_e( 'Select schema type', 'devnahian' ); ?>">
						<button type="button" class="dnth-stype-btn is-active" data-stype="FAQPage">FAQPage</button>
						<button type="button" class="dnth-stype-btn" data-stype="Article">Article</button>
						<button type="button" class="dnth-stype-btn" data-stype="LocalBusiness">LocalBusiness</button>
						<button type="button" class="dnth-stype-btn" data-stype="Product">Product</button>
						<button type="button" class="dnth-stype-btn" data-stype="BreadcrumbList">BreadcrumbList</button>
						<button type="button" class="dnth-stype-btn" data-stype="HowTo">HowTo</button>
					</div>
				</div>

				<!-- Builder Workspace -->
				<div class="dnth-schema-grid">
					<div class="dnth-sform-panel">
						<!-- FAQPage Form -->
						<div id="dnth-form-FAQPage" class="dnth-schema-form-group">
							<div class="dnth-faq-builder-list" id="dnth-faq-entries"></div>
							<button type="button" class="dnth-faq-add-btn" id="dnth-add-faq-btn">+ <?php esc_html_e( 'Add Question & Answer', 'devnahian' ); ?></button>
						</div>

						<!-- Article Form -->
						<div id="dnth-form-Article" class="dnth-schema-form-group" style="display:none;">
							<div class="dnth-sfield">
								<label for="dnth-art-headline"><?php esc_html_e( 'Article Headline', 'devnahian' ); ?></label>
								<input type="text" id="dnth-art-headline" class="dnth-sinput" value="How to Speed Up WordPress Core Web Vitals" />
							</div>
							<div class="dnth-sfield">
								<label for="dnth-art-desc"><?php esc_html_e( 'Short Description', 'devnahian' ); ?></label>
								<textarea id="dnth-art-desc" class="dnth-stextarea" rows="2">Actionable techniques to improve LCP, INP, and CLS scores in WordPress without heavy plugins.</textarea>
							</div>
							<div class="dnth-sfield">
								<label for="dnth-art-url"><?php esc_html_e( 'Article URL', 'devnahian' ); ?></label>
								<input type="url" id="dnth-art-url" class="dnth-sinput" value="<?php echo esc_attr( $site_home_url . 'wordpress-core-web-vitals/' ); ?>" />
							</div>
							<div class="dnth-srow-2">
								<div class="dnth-sfield">
									<label for="dnth-art-author"><?php esc_html_e( 'Author Name', 'devnahian' ); ?></label>
									<input type="text" id="dnth-art-author" class="dnth-sinput" value="<?php echo esc_attr( $site_name_val ); ?>" />
								</div>
								<div class="dnth-sfield">
									<label for="dnth-art-publisher"><?php esc_html_e( 'Publisher / Organization', 'devnahian' ); ?></label>
									<input type="text" id="dnth-art-publisher" class="dnth-sinput" value="<?php echo esc_attr( $site_name_val ); ?>" />
								</div>
							</div>
							<div class="dnth-srow-2">
								<div class="dnth-sfield">
									<label for="dnth-art-date"><?php esc_html_e( 'Date Published', 'devnahian' ); ?></label>
									<input type="date" id="dnth-art-date" class="dnth-sinput" value="<?php echo esc_attr( $default_today ); ?>" />
								</div>
								<div class="dnth-sfield">
									<label for="dnth-art-mod"><?php esc_html_e( 'Date Modified', 'devnahian' ); ?></label>
									<input type="date" id="dnth-art-mod" class="dnth-sinput" value="<?php echo esc_attr( $default_today ); ?>" />
								</div>
							</div>
							<div class="dnth-sfield">
								<label for="dnth-art-image"><?php esc_html_e( 'Featured Image URL', 'devnahian' ); ?></label>
								<input type="url" id="dnth-art-image" class="dnth-sinput" value="<?php echo esc_attr( $site_home_url . 'wp-content/uploads/article-cover.webp' ); ?>" />
							</div>
						</div>

						<!-- LocalBusiness Form -->
						<div id="dnth-form-LocalBusiness" class="dnth-schema-form-group" style="display:none;">
							<div class="dnth-sfield">
								<label for="dnth-lb-name"><?php esc_html_e( 'Business Name', 'devnahian' ); ?></label>
								<input type="text" id="dnth-lb-name" class="dnth-sinput" value="<?php echo esc_attr( $site_name_val ); ?>" />
							</div>
							<div class="dnth-srow-2">
								<div class="dnth-sfield">
									<label for="dnth-lb-url"><?php esc_html_e( 'Website URL', 'devnahian' ); ?></label>
									<input type="url" id="dnth-lb-url" class="dnth-sinput" value="<?php echo esc_attr( $site_home_url ); ?>" />
								</div>
								<div class="dnth-sfield">
									<label for="dnth-lb-phone"><?php esc_html_e( 'Telephone', 'devnahian' ); ?></label>
									<input type="text" id="dnth-lb-phone" class="dnth-sinput" value="+880-1700-000000" />
								</div>
							</div>
							<div class="dnth-sfield">
								<label for="dnth-lb-street"><?php esc_html_e( 'Street Address', 'devnahian' ); ?></label>
								<input type="text" id="dnth-lb-street" class="dnth-sinput" value="Zindabazar Main Road" />
							</div>
							<div class="dnth-srow-2">
								<div class="dnth-sfield">
									<label for="dnth-lb-city"><?php esc_html_e( 'City', 'devnahian' ); ?></label>
									<input type="text" id="dnth-lb-city" class="dnth-sinput" value="Sylhet" />
								</div>
								<div class="dnth-sfield">
									<label for="dnth-lb-zip"><?php esc_html_e( 'Postal Code', 'devnahian' ); ?></label>
									<input type="text" id="dnth-lb-zip" class="dnth-sinput" value="3100" />
								</div>
							</div>
							<div class="dnth-srow-2">
								<div class="dnth-sfield">
									<label for="dnth-lb-country"><?php esc_html_e( 'Country Code', 'devnahian' ); ?></label>
									<input type="text" id="dnth-lb-country" class="dnth-sinput" value="BD" />
								</div>
								<div class="dnth-sfield">
									<label for="dnth-lb-price"><?php esc_html_e( 'Price Range', 'devnahian' ); ?></label>
									<input type="text" id="dnth-lb-price" class="dnth-sinput" value="$$" />
								</div>
							</div>
						</div>

						<!-- Product Form -->
						<div id="dnth-form-Product" class="dnth-schema-form-group" style="display:none;">
							<div class="dnth-srow-2">
								<div class="dnth-sfield">
									<label for="dnth-prd-name"><?php esc_html_e( 'Product Name', 'devnahian' ); ?></label>
									<input type="text" id="dnth-prd-name" class="dnth-sinput" value="Custom WordPress Theme Package" />
								</div>
								<div class="dnth-sfield">
									<label for="dnth-prd-brand"><?php esc_html_e( 'Brand Name', 'devnahian' ); ?></label>
									<input type="text" id="dnth-prd-brand" class="dnth-sinput" value="<?php echo esc_attr( $site_name_val ); ?>" />
								</div>
							</div>
							<div class="dnth-sfield">
								<label for="dnth-prd-desc"><?php esc_html_e( 'Short Description', 'devnahian' ); ?></label>
								<textarea id="dnth-prd-desc" class="dnth-stextarea" rows="2">Clean, speed-focused WordPress theme build tailored for custom layouts and SEO structure.</textarea>
							</div>
							<div class="dnth-srow-2">
								<div class="dnth-sfield">
									<label for="dnth-prd-price"><?php esc_html_e( 'Price', 'devnahian' ); ?></label>
									<input type="text" id="dnth-prd-price" class="dnth-sinput" value="299.00" />
								</div>
								<div class="dnth-sfield">
									<label for="dnth-prd-currency"><?php esc_html_e( 'Currency (ISO 4217)', 'devnahian' ); ?></label>
									<input type="text" id="dnth-prd-currency" class="dnth-sinput" value="USD" />
								</div>
							</div>
							<div class="dnth-srow-2">
								<div class="dnth-sfield">
									<label for="dnth-prd-avail"><?php esc_html_e( 'Stock Availability', 'devnahian' ); ?></label>
									<select id="dnth-prd-avail" class="dnth-sselect">
										<option value="https://schema.org/InStock" selected>In Stock</option>
										<option value="https://schema.org/PreOrder">Pre-Order</option>
										<option value="https://schema.org/OutOfStock">Out of Stock</option>
									</select>
								</div>
								<div class="dnth-sfield">
									<label for="dnth-prd-url"><?php esc_html_e( 'Product URL', 'devnahian' ); ?></label>
									<input type="url" id="dnth-prd-url" class="dnth-sinput" value="<?php echo esc_attr( $site_home_url . 'themes/' ); ?>" />
								</div>
							</div>
							<div class="dnth-srow-2">
								<div class="dnth-sfield">
									<label for="dnth-prd-rating"><?php esc_html_e( 'Rating Value (1–5)', 'devnahian' ); ?></label>
									<input type="text" id="dnth-prd-rating" class="dnth-sinput" value="4.9" placeholder="e.g. 4.9" />
								</div>
								<div class="dnth-sfield">
									<label for="dnth-prd-reviews"><?php esc_html_e( 'Review Count', 'devnahian' ); ?></label>
									<input type="text" id="dnth-prd-reviews" class="dnth-sinput" value="48" placeholder="e.g. 48" />
								</div>
							</div>
						</div>

						<!-- BreadcrumbList Form -->
						<div id="dnth-form-BreadcrumbList" class="dnth-schema-form-group" style="display:none;">
							<div class="dnth-faq-builder-list" id="dnth-bc-entries"></div>
							<button type="button" class="dnth-faq-add-btn" id="dnth-add-bc-btn">+ <?php esc_html_e( 'Add Breadcrumb Level', 'devnahian' ); ?></button>
						</div>

						<!-- HowTo Form -->
						<div id="dnth-form-HowTo" class="dnth-schema-form-group" style="display:none;">
							<div class="dnth-srow-2">
								<div class="dnth-sfield">
									<label for="dnth-ht-name"><?php esc_html_e( 'How-To Guide Title', 'devnahian' ); ?></label>
									<input type="text" id="dnth-ht-name" class="dnth-sinput" value="How to Add Custom JSON-LD Schema in WordPress" />
								</div>
								<div class="dnth-sfield">
									<label for="dnth-ht-time"><?php esc_html_e( 'Total Time (ISO Duration)', 'devnahian' ); ?></label>
									<input type="text" id="dnth-ht-time" class="dnth-sinput" value="PT10M" placeholder="e.g. PT10M" />
								</div>
							</div>
							<div class="dnth-faq-builder-list" id="dnth-ht-entries"></div>
							<button type="button" class="dnth-faq-add-btn" id="dnth-add-ht-btn">+ <?php esc_html_e( 'Add Step', 'devnahian' ); ?></button>
						</div>
					</div>

					<!-- JSON-LD Output Panel -->
					<div class="dnth-sout-panel">
						<div class="dnth-sout-head">
							<h2><?php esc_html_e( 'Generated JSON-LD Output', 'devnahian' ); ?></h2>
							<div class="dnth-sout-actions">
								<button type="button" class="dnth-sbtn-copy" id="dnth-s-copy-btn">
									<span id="dnth-s-copy-label"><?php esc_html_e( 'Copy Script Tag', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-sbtn-secondary" id="dnth-s-copy-json-btn">
									<span id="dnth-s-copy-json-label"><?php esc_html_e( 'Copy Raw JSON', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-sbtn-secondary" id="dnth-s-dl-btn"><?php esc_html_e( 'Download .JSONLD', 'devnahian' ); ?></button>
							</div>
						</div>

						<textarea id="dnth-schema-output" class="dnth-schema-code" aria-label="<?php esc_attr_e( 'Generated JSON-LD code', 'devnahian' ); ?>"></textarea>

						<div class="dnth-stest-links">
							<span class="dnth-stest-label"><?php esc_html_e( 'Verify generated markup:', 'devnahian' ); ?></span>
							<div class="dnth-stest-btns">
								<a href="https://search.google.com/test/rich-results" target="_blank" rel="noopener noreferrer" class="dnth-stest-link">Google Rich Results Test &#8599;</a>
								<a href="https://validator.schema.org/" target="_blank" rel="noopener noreferrer" class="dnth-stest-link">Schema.org Validator &#8599;</a>
							</div>
						</div>

						<div class="dnth-sout-foot">
							<span id="dnth-s-byte-info">0 bytes</span>
							<span class="dnth-valid-badge" id="dnth-s-valid-badge">Valid JSON-LD</span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & Structured Data Guide -->
			<div class="dnth-schema-seo">
				<div class="dnth-schema-seo-grid">
					<div class="dnth-schema-seo-card">
						<h2><?php esc_html_e( 'How to Implement JSON-LD Schema', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose the Matching Schema Type:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pick FAQPage for Q&A sections, Article for blog posts, LocalBusiness for a physical location or service area, Product for an item with pricing, or BreadcrumbList / HowTo.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Match Visible Page Content:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Ensure the headline, answers, business details, or product information in your JSON-LD matches what visitors see on the page.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Before & After Publishing:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Validate the markup using Google’s Rich Results Test and Schema.org validator, then monitor Search Console reports.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-schema-seo-card">
						<h2><?php esc_html_e( 'Common JSON-LD Mistakes to Avoid', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Trailing Commas or Broken Quotes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Standard JSON does not allow trailing commas after the last item in an object or array, and smart quotes can break parsers.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Marking Up Hidden or Unrelated Content:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Structured data should accurately describe the primary page content rather than adding misleading claims.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Inconsistent Business Details:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Keep business names, addresses, and phone numbers consistent across your site and listings.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-schema-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-sfaq-list" id="dnth-schema-faq">
						<details class="dnth-sfaq-item" open>
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Where should I paste generated JSON-LD schema on a website?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'You can place the script type="application/ld+json" tag inside the head or body of the target page, or output it through your theme template or SEO setup.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
									</span>
									<span><?php esc_html_e( 'Does JSON-LD schema guarantee rich results in Google Search?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'No. Valid JSON-LD makes your page eligible for rich result features, while Google determines when and how rich snippets appear.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I test my generated JSON-LD code before publishing?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'Paste your code into Google’s Rich Results Test and the Schema.org validator to check for syntax issues or missing recommended properties.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my business or product details stored on this website?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'No. Everything runs locally in your browser with zero server storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help with custom schema markup or WordPress SEO setup?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom structured data, WordPress template integration, or technical SEO support, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-sfaq-cta-box">
									<span class="dnth-sfaq-cta-text"><?php esc_html_e( 'Need custom WordPress schema, SEO setup, or a tailored tool?', 'devnahian' ); ?></span>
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

			var typeBtns = document.querySelectorAll('.dnth-stype-btn');
			var formGroups = document.querySelectorAll('.dnth-schema-form-group');
			var faqEntriesWrap = document.getElementById('dnth-faq-entries');
			var addFaqBtn = document.getElementById('dnth-add-faq-btn');
			var bcEntriesWrap = document.getElementById('dnth-bc-entries');
			var addBcBtn = document.getElementById('dnth-add-bc-btn');
			var htEntriesWrap = document.getElementById('dnth-ht-entries');
			var addHtBtn = document.getElementById('dnth-add-ht-btn');

			var outputArea = document.getElementById('dnth-schema-output');
			var copyBtn = document.getElementById('dnth-s-copy-btn');
			var copyLabel = document.getElementById('dnth-s-copy-label');
			var copyJsonBtn = document.getElementById('dnth-s-copy-json-btn');
			var copyJsonLabel = document.getElementById('dnth-s-copy-json-label');
			var dlBtn = document.getElementById('dnth-s-dl-btn');
			var byteInfo = document.getElementById('dnth-s-byte-info');
			var validBadge = document.getElementById('dnth-s-valid-badge');
			var faqDetails = document.querySelectorAll('#dnth-schema-faq details.dnth-sfaq-item');

			var siteHomeUrl = <?php echo wp_json_encode( $site_home_url ); ?>;
			var toolsHubUrl = <?php echo wp_json_encode( $tools_hub_url ); ?>;
			var pagePermalink = <?php echo wp_json_encode( $page_permalink ); ?>;
			var draftKey = 'dnth_jsonld_schema_v1';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			var currentType = 'FAQPage';
			var faqItems = [
				{
					q: 'How fast is this client-side tool?',
					a: 'It runs directly in your browser using JavaScript with zero server round-trips.'
				},
				{
					q: 'Can I customize the generated JSON-LD before copying?',
					a: 'Yes. Update any field on the left or edit the generated JSON-LD output directly on the right.'
				}
			];

			var bcItems = [
				{ name: 'Home', url: siteHomeUrl },
				{ name: 'Free Tools', url: toolsHubUrl },
				{ name: 'JSON-LD Schema Generator', url: pagePermalink }
			];

			var htItems = [
				{ title: 'Generate JSON-LD Code', text: 'Select your schema type and fill in the page details.' },
				{ title: 'Validate Markup', text: 'Test the output using Google Rich Results Test to ensure zero syntax warnings.' },
				{ title: 'Paste into Page Head', text: 'Add the script tag to your WordPress header or custom template.' }
			];

			function saveLocalState() {
				try {
					var fields = {};
					document.querySelectorAll('.dnth-schema-form-group input, .dnth-schema-form-group textarea, .dnth-schema-form-group select').forEach(function(el) {
						if (!el.id) return;
						if (el.closest('#dnth-faq-entries') || el.closest('#dnth-bc-entries') || el.closest('#dnth-ht-entries')) return;
						fields[el.id] = el.value;
					});
					localStorage.setItem(draftKey, JSON.stringify({
						type: currentType,
						faqItems: faqItems,
						bcItems: bcItems,
						htItems: htItems,
						fields: fields
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(draftKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (typeof st.type === 'string') currentType = st.type;
					if (Array.isArray(st.faqItems) && st.faqItems.length) faqItems = st.faqItems;
					if (Array.isArray(st.bcItems) && st.bcItems.length) bcItems = st.bcItems;
					if (Array.isArray(st.htItems) && st.htItems.length) htItems = st.htItems;
					if (st.fields && typeof st.fields === 'object') {
						Object.keys(st.fields).forEach(function(id) {
							var el = document.getElementById(id);
							if (el && typeof st.fields[id] === 'string') el.value = st.fields[id];
						});
					}
				} catch (e) {}
			}

			function syncTypeUi() {
				typeBtns.forEach(function(b) {
					b.classList.toggle('is-active', (b.getAttribute('data-stype') || 'FAQPage') === currentType);
				});
				formGroups.forEach(function(fg) {
					fg.style.display = (fg.id === 'dnth-form-' + currentType) ? 'flex' : 'none';
				});
			}

			function escapeAttr(str) {
				return String(str || '').replace(/"/g, '&quot;').replace(/</g, '&lt;');
			}

			function renderFaqInputs() {
				if (!faqEntriesWrap) return;
				var html = '';
				faqItems.forEach(function(item, idx) {
					html += '<div class="dnth-faq-entry" data-fidx="' + idx + '">';
					html += '<div class="dnth-faq-entry-head">';
					html += '<span>Question #' + (idx + 1) + '</span>';
					if (faqItems.length > 1) {
						html += '<button type="button" class="dnth-faq-remove-btn js-rem-faq" data-fidx="' + idx + '">Remove</button>';
					}
					html += '</div>';
					html += '<div class="dnth-sfield"><label>Question</label><input type="text" class="dnth-sinput js-faq-q" data-fidx="' + idx + '" value="' + escapeAttr(item.q) + '" placeholder="Enter a question..." /></div>';
					html += '<div class="dnth-sfield"><label>Answer</label><textarea class="dnth-stextarea js-faq-a" data-fidx="' + idx + '" rows="2" placeholder="Enter the answer...">' + escapeAttr(item.a) + '</textarea></div>';
					html += '</div>';
				});
				faqEntriesWrap.innerHTML = html;
			}

			function renderBcInputs() {
				if (!bcEntriesWrap) return;
				var html = '';
				bcItems.forEach(function(item, idx) {
					html += '<div class="dnth-faq-entry">';
					html += '<div class="dnth-faq-entry-head"><span>Level #' + (idx + 1) + '</span>';
					if (bcItems.length > 1) {
						html += '<button type="button" class="dnth-faq-remove-btn js-rem-bc" data-bidx="' + idx + '">Remove</button>';
					}
					html += '</div>';
					html += '<div class="dnth-srow-2">';
					html += '<div class="dnth-sfield"><label>Label</label><input type="text" class="dnth-sinput js-bc-name" data-bidx="' + idx + '" value="' + escapeAttr(item.name) + '" /></div>';
					html += '<div class="dnth-sfield"><label>URL</label><input type="url" class="dnth-sinput js-bc-url" data-bidx="' + idx + '" value="' + escapeAttr(item.url) + '" /></div>';
					html += '</div></div>';
				});
				bcEntriesWrap.innerHTML = html;
			}

			function renderHtInputs() {
				if (!htEntriesWrap) return;
				var html = '';
				htItems.forEach(function(item, idx) {
					html += '<div class="dnth-faq-entry">';
					html += '<div class="dnth-faq-entry-head"><span>Step #' + (idx + 1) + '</span>';
					if (htItems.length > 1) {
						html += '<button type="button" class="dnth-faq-remove-btn js-rem-ht" data-hidx="' + idx + '">Remove</button>';
					}
					html += '</div>';
					html += '<div class="dnth-sfield"><label>Step Title</label><input type="text" class="dnth-sinput js-ht-title" data-hidx="' + idx + '" value="' + escapeAttr(item.title) + '" /></div>';
					html += '<div class="dnth-sfield"><label>Instructions</label><textarea class="dnth-stextarea js-ht-text" data-hidx="' + idx + '" rows="2">' + escapeAttr(item.text) + '</textarea></div>';
					html += '</div>';
				});
				htEntriesWrap.innerHTML = html;
			}

			function buildSchemaObject() {
				if (currentType === 'FAQPage') {
					var entities = faqItems
						.filter(function(it) { return (it.q || '').trim() && (it.a || '').trim(); })
						.map(function(it) {
							return {
								'@type': 'Question',
								'name': it.q.trim(),
								'acceptedAnswer': {
									'@type': 'Answer',
									'text': it.a.trim()
								}
							};
						});

					return {
						'@context': 'https://schema.org',
						'@type': 'FAQPage',
						'mainEntity': entities
					};
				}

				if (currentType === 'Article') {
					var headline = (document.getElementById('dnth-art-headline').value || '').trim();
					var artDesc = (document.getElementById('dnth-art-desc').value || '').trim();
					var artUrl = (document.getElementById('dnth-art-url').value || '').trim();
					var author = (document.getElementById('dnth-art-author').value || '').trim();
					var publisher = (document.getElementById('dnth-art-publisher').value || '').trim();
					var datePub = (document.getElementById('dnth-art-date').value || '').trim();
					var dateMod = (document.getElementById('dnth-art-mod').value || '').trim();
					var imgUrl = (document.getElementById('dnth-art-image').value || '').trim();

					var artObj = {
						'@context': 'https://schema.org',
						'@type': 'Article',
						'headline': headline
					};
					if (artDesc) artObj.description = artDesc;
					if (artUrl) artObj.mainEntityOfPage = artUrl;
					if (author) artObj.author = { '@type': 'Person', 'name': author };
					if (publisher) artObj.publisher = { '@type': 'Organization', 'name': publisher };
					if (datePub) artObj.datePublished = datePub;
					if (dateMod) artObj.dateModified = dateMod;
					if (imgUrl) artObj.image = [imgUrl];
					return artObj;
				}

				if (currentType === 'LocalBusiness') {
					var bName = (document.getElementById('dnth-lb-name').value || '').trim();
					var bUrl = (document.getElementById('dnth-lb-url').value || '').trim();
					var bPhone = (document.getElementById('dnth-lb-phone').value || '').trim();
					var bStreet = (document.getElementById('dnth-lb-street').value || '').trim();
					var bCity = (document.getElementById('dnth-lb-city').value || '').trim();
					var bZip = (document.getElementById('dnth-lb-zip').value || '').trim();
					var bCountry = (document.getElementById('dnth-lb-country').value || '').trim();
					var bPrice = (document.getElementById('dnth-lb-price').value || '').trim();

					var lbObj = {
						'@context': 'https://schema.org',
						'@type': 'LocalBusiness',
						'name': bName
					};
					if (bUrl) lbObj.url = bUrl;
					if (bPhone) lbObj.telephone = bPhone;
					if (bPrice) lbObj.priceRange = bPrice;
					if (bStreet || bCity || bCountry || bZip) {
						lbObj.address = {
							'@type': 'PostalAddress',
							'streetAddress': bStreet,
							'addressLocality': bCity,
							'postalCode': bZip,
							'addressCountry': bCountry
						};
					}
					return lbObj;
				}

				if (currentType === 'BreadcrumbList') {
					var listItems = bcItems
						.filter(function(it) { return (it.name || '').trim() && (it.url || '').trim(); })
						.map(function(it, i) {
							return {
								'@type': 'ListItem',
								'position': i + 1,
								'name': it.name.trim(),
								'item': it.url.trim()
							};
						});
					return {
						'@context': 'https://schema.org',
						'@type': 'BreadcrumbList',
						'itemListElement': listItems
					};
				}

				if (currentType === 'HowTo') {
					var htName = (document.getElementById('dnth-ht-name').value || '').trim();
					var htTime = (document.getElementById('dnth-ht-time').value || '').trim();
					var steps = htItems
						.filter(function(it) { return (it.title || '').trim() || (it.text || '').trim(); })
						.map(function(it, i) {
							return {
								'@type': 'HowToStep',
								'position': i + 1,
								'name': (it.title || '').trim(),
								'text': (it.text || '').trim()
							};
						});
					var htObj = {
						'@context': 'https://schema.org',
						'@type': 'HowTo',
						'name': htName
					};
					if (htTime) htObj.totalTime = htTime;
					htObj.step = steps;
					return htObj;
				}

				var pName = (document.getElementById('dnth-prd-name').value || '').trim();
				var pBrand = (document.getElementById('dnth-prd-brand').value || '').trim();
				var pDesc = (document.getElementById('dnth-prd-desc').value || '').trim();
				var pPrice = (document.getElementById('dnth-prd-price').value || '').trim();
				var pCurr = (document.getElementById('dnth-prd-currency').value || 'USD').trim();
				var pAvail = (document.getElementById('dnth-prd-avail').value || 'https://schema.org/InStock').trim();
				var pRating = (document.getElementById('dnth-prd-rating').value || '').trim();
				var pReviews = (document.getElementById('dnth-prd-reviews').value || '').trim();
				var pUrl = (document.getElementById('dnth-prd-url').value || '').trim();

				var prdObj = {
					'@context': 'https://schema.org',
					'@type': 'Product',
					'name': pName,
					'description': pDesc
				};
				if (pBrand) prdObj.brand = { '@type': 'Brand', 'name': pBrand };
				if (pUrl) prdObj.url = pUrl;
				if (pPrice) {
					prdObj.offers = {
						'@type': 'Offer',
						'price': pPrice,
						'priceCurrency': pCurr || 'USD',
						'availability': pAvail
					};
				}
				if (pRating && pReviews) {
					prdObj.aggregateRating = {
						'@type': 'AggregateRating',
						'ratingValue': pRating,
						'reviewCount': pReviews
					};
				}
				return prdObj;
			}

			function extractJsonCandidate(rawText) {
				var trimmed = String(rawText || '').trim();
				var openMatch = trimmed.match(/^<script[^>]*>/i);
				var closeMatch = trimmed.match(/<\/script>$/i);
				if (openMatch && closeMatch) {
					return trimmed.slice(openMatch[0].length, trimmed.length - closeMatch[0].length).trim();
				}
				return trimmed;
			}

			function validateOutputText(rawText) {
				var trimmed = String(rawText || '').trim();
				var jsonCandidate = extractJsonCandidate(trimmed);

				try {
					JSON.parse(jsonCandidate);
					if (validBadge) {
						validBadge.textContent = 'Valid JSON-LD';
						validBadge.classList.remove('is-warn');
					}
				} catch (err) {
					if (validBadge) {
						validBadge.textContent = 'Check JSON Syntax';
						validBadge.classList.add('is-warn');
					}
				}

				if (byteInfo) {
					var bytes = new Blob([trimmed]).size;
					byteInfo.textContent = bytes + ' bytes';
				}
			}

			function updateSchemaOutput(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				var obj = buildSchemaObject();
				var pretty = JSON.stringify(obj, null, 2).replace(/<\//g, '<\\/');
				var wrapped = '<script type="application/ld+json">\n' + pretty + '\n<\/script>';
				if (outputArea) {
					outputArea.value = wrapped;
				}
				validateOutputText(wrapped);
				saveLocalState();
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

			function copyToClipboard(text, onDone) {
				if (!text) return;
				recordToolUsage();
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(text).then(onDone).catch(function() {
						fallbackCopy(text);
						onDone();
					});
				} else {
					fallbackCopy(text);
					onDone();
				}
			}

			loadLocalState();
			syncTypeUi();

			typeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentType = btn.getAttribute('data-stype') || 'FAQPage';
					syncTypeUi();
					updateSchemaOutput(true);
				});
			});

			if (faqEntriesWrap) {
				faqEntriesWrap.addEventListener('input', function(e) {
					var qInput = e.target.closest('.js-faq-q');
					if (qInput) {
						var idx = parseInt(qInput.getAttribute('data-fidx'), 10);
						if (faqItems[idx]) faqItems[idx].q = qInput.value;
						updateSchemaOutput(true);
						return;
					}
					var aInput = e.target.closest('.js-faq-a');
					if (aInput) {
						var aIdx = parseInt(aInput.getAttribute('data-fidx'), 10);
						if (faqItems[aIdx]) faqItems[aIdx].a = aInput.value;
						updateSchemaOutput(true);
					}
				});

				faqEntriesWrap.addEventListener('click', function(e) {
					var remBtn = e.target.closest('.js-rem-faq');
					if (!remBtn) return;
					var rIdx = parseInt(remBtn.getAttribute('data-fidx'), 10);
					if (faqItems.length > 1 && faqItems[rIdx]) {
						faqItems.splice(rIdx, 1);
						renderFaqInputs();
						updateSchemaOutput(true);
					}
				});
			}

			if (addFaqBtn) {
				addFaqBtn.addEventListener('click', function() {
					faqItems.push({ q: '', a: '' });
					renderFaqInputs();
					updateSchemaOutput(true);
				});
			}

			if (bcEntriesWrap) {
				bcEntriesWrap.addEventListener('input', function(e) {
					var nIn = e.target.closest('.js-bc-name');
					if (nIn) {
						var idx = parseInt(nIn.getAttribute('data-bidx'), 10);
						if (bcItems[idx]) bcItems[idx].name = nIn.value;
						updateSchemaOutput(true);
						return;
					}
					var uIn = e.target.closest('.js-bc-url');
					if (uIn) {
						var uIdx = parseInt(uIn.getAttribute('data-bidx'), 10);
						if (bcItems[uIdx]) bcItems[uIdx].url = uIn.value;
						updateSchemaOutput(true);
					}
				});
				bcEntriesWrap.addEventListener('click', function(e) {
					var remBtn = e.target.closest('.js-rem-bc');
					if (!remBtn) return;
					var idx = parseInt(remBtn.getAttribute('data-bidx'), 10);
					if (bcItems.length > 1 && bcItems[idx]) {
						bcItems.splice(idx, 1);
						renderBcInputs();
						updateSchemaOutput(true);
					}
				});
			}
			if (addBcBtn) {
				addBcBtn.addEventListener('click', function() {
					bcItems.push({ name: '', url: '' });
					renderBcInputs();
					updateSchemaOutput(true);
				});
			}

			if (htEntriesWrap) {
				htEntriesWrap.addEventListener('input', function(e) {
					var tIn = e.target.closest('.js-ht-title');
					if (tIn) {
						var idx = parseInt(tIn.getAttribute('data-hidx'), 10);
						if (htItems[idx]) htItems[idx].title = tIn.value;
						updateSchemaOutput(true);
						return;
					}
					var txtIn = e.target.closest('.js-ht-text');
					if (txtIn) {
						var idx2 = parseInt(txtIn.getAttribute('data-hidx'), 10);
						if (htItems[idx2]) htItems[idx2].text = txtIn.value;
						updateSchemaOutput(true);
					}
				});
				htEntriesWrap.addEventListener('click', function(e) {
					var remBtn = e.target.closest('.js-rem-ht');
					if (!remBtn) return;
					var idx = parseInt(remBtn.getAttribute('data-hidx'), 10);
					if (htItems.length > 1 && htItems[idx]) {
						htItems.splice(idx, 1);
						renderHtInputs();
						updateSchemaOutput(true);
					}
				});
			}
			if (addHtBtn) {
				addHtBtn.addEventListener('click', function() {
					htItems.push({ title: '', text: '' });
					renderHtInputs();
					updateSchemaOutput(true);
				});
			}

			document.querySelectorAll('.dnth-schema-form-group input, .dnth-schema-form-group textarea, .dnth-schema-form-group select').forEach(function(el) {
				if (el.closest('#dnth-faq-entries') || el.closest('#dnth-bc-entries') || el.closest('#dnth-ht-entries')) return;
				el.addEventListener('input', function() { updateSchemaOutput(true); });
				el.addEventListener('change', function() { updateSchemaOutput(true); });
			});

			if (outputArea) {
				outputArea.addEventListener('input', function() {
					validateOutputText(outputArea.value);
				});
			}

			if (copyBtn && outputArea) {
				copyBtn.addEventListener('click', function() {
					copyToClipboard(outputArea.value, function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Script Tag';
						}, 1500);
					});
				});
			}

			if (copyJsonBtn && outputArea) {
				copyJsonBtn.addEventListener('click', function() {
					var rawJson = extractJsonCandidate(outputArea.value);
					copyToClipboard(rawJson, function() {
						if (copyJsonLabel) copyJsonLabel.textContent = 'Copied!';
						setTimeout(function() {
							if (copyJsonLabel) copyJsonLabel.textContent = 'Copy Raw JSON';
						}, 1500);
					});
				});
			}

			if (dlBtn && outputArea) {
				dlBtn.addEventListener('click', function() {
					recordToolUsage();
					var cleanJson = extractJsonCandidate(outputArea.value);
					var blob = new Blob([cleanJson], { type: 'application/json' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = currentType.toLowerCase() + '-schema.jsonld';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
				});
			}

			renderFaqInputs();
			renderBcInputs();
			renderHtInputs();
			updateSchemaOutput(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();