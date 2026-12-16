<?php
/**
 * Template Name: Tool - Meta Tag, Open Graph & Social Card Previewer
 * Description: Client-side SEO meta tag and Open Graph social card previewer with Google Desktop/Mobile SERP, Facebook/LinkedIn & X/Twitter previews, image dimension & aspect-ratio detector, local auto-save, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Meta Tag, Open Graph & Social Card Previewer', 'devnahian' );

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
$site_name_val    = (string) get_bloginfo( 'name' );
$default_og_img   = home_url( '/wp-content/uploads/og-preview.webp' );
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
			'description'         => 'Free online Meta Tag, Open Graph & Social Card Previewer. Preview Google Search snippets and Facebook, LinkedIn & X share cards with image dimension checks, local auto-save, and one-click HTML meta tag copy or download.',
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
				'Live Google Desktop & Mobile Search snippet preview',
				'Facebook, LinkedIn, and X (Twitter) Open Graph card simulator',
				'OG image resolution and aspect-ratio checker',
				'Meta title and meta description length status indicators',
				'One-click HTML meta, canonical, robots, and Open Graph tag generator with local auto-save and zero server upload',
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
					'name'           => 'What are Open Graph (og:) meta tags used for?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Open Graph tags help social platforms and messaging apps display a structured title, summary, and preview image when a URL is shared.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does Google always show the exact meta description I write?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Not always. A clear, accurate meta description helps summarize your page, while Google may generate a different snippet based on the user query and page content.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What aspect ratio works well for Open Graph share images?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'A landscape 1.91:1 image (such as 1200x630 px) with clean focal framing and minimal edge text works well across most social link previews.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my draft titles, URLs, or preview images uploaded to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All previews, auto-save, and tag generation run locally in your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help with technical SEO or custom WordPress templates?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you want technical SEO implementation, WordPress theme customization, or tailored browser tools, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-og-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-og-wrap { padding: 20px 0 68px; } }
		.dnth-og-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-og-card { padding: 16px; border-radius: 20px; } }
		.dnth-og-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-og-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-og-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
			line-height: 1.2;
		}
		.dnth-og-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-og-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-og-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-og-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Main Grid */
		.dnth-og-grid {
			display: grid;
			grid-template-columns: 1.05fr 1.15fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-og-grid { grid-template-columns: 1fr; gap: 18px; } }

		.dnth-og-form {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-og-form { padding: 15px; border-radius: 16px; } }
		.dnth-ofield { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
		.dnth-ofield-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-ofield label { font-size: 13px; font-weight: 800; color: #0f172a; }
		.dnth-ocount {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11.5px;
			font-weight: 700;
			padding: 2px 8px;
			border-radius: 999px;
			background: #dcfce7;
			color: #15803d;
		}
		.dnth-ocount.is-warn { background: #fef3c7; color: #92400e; }
		.dnth-ocount.is-over { background: #fee2e2; color: #b91c1c; }

		.dnth-oinput,
		.dnth-oselect,
		.dnth-otextarea {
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
		.dnth-oinput,
		.dnth-oselect { height: 40px; padding: 0 12px; }
		.dnth-otextarea { padding: 10px 12px; line-height: 1.55; resize: vertical; }
		.dnth-oinput:focus, .dnth-oselect:focus, .dnth-otextarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-ofield-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-ofield-row-2 { grid-template-columns: 1fr; } }
		.dnth-oimg-row { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
		.dnth-oimg-row .dnth-oinput { flex: 1 1 180px; }
		.dnth-oupload-btn {
			height: 40px;
			padding: 0 14px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-oupload-btn { width: 100%; } }
		.dnth-oupload-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-oimg-meta { font-size: 11.8px; font-weight: 600; color: #64748b; }

		/* Preview + Tags Stack */
		.dnth-og-right-stack { display: flex; flex-direction: column; gap: 18px; min-width: 0; }
		.dnth-og-preview-box {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 16px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-og-preview-box { padding: 14px; border-radius: 16px; } }
		.dnth-og-serp {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 16px 18px;
			max-width: 100%;
			box-sizing: border-box;
			transition: max-width 0.2s ease;
		}
		.dnth-og-serp.is-mobile { max-width: 375px; }
		.dnth-og-serp-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
			margin-bottom: 8px;
		}
		.dnth-og-serp-tag {
			font-size: 11px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
		}
		.dnth-mini-switch {
			display: inline-flex;
			background: #f1f5f9;
			padding: 2px;
			border-radius: 8px;
			gap: 2px;
		}
		.dnth-mini-sw-btn {
			border: none;
			background: transparent;
			color: #475569;
			font-size: 11px;
			font-weight: 700;
			padding: 3px 9px;
			min-height: 26px;
			border-radius: 6px;
			cursor: pointer;
		}
		.dnth-mini-sw-btn.is-active {
			background: #ffffff;
			color: #0f172a;
			box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
		}
		.dnth-og-serp-url { font-size: 12.5px; color: #475569; margin: 0 0 4px; word-break: break-all; }
		.dnth-og-serp-title {
			margin: 0 0 6px;
			font-size: 18px;
			font-weight: 700;
			line-height: 1.32;
			color: #1a0dab;
			word-break: break-word;
		}
		.dnth-og-serp-desc { margin: 0; font-size: 13.5px; line-height: 1.55; color: #4d5156; word-break: break-word; }

		/* Social Card Preview */
		.dnth-og-social {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			overflow: hidden;
			min-width: 0;
		}
		.dnth-og-social.is-x { border-radius: 16px; }
		.dnth-og-social-img-wrap {
			position: relative;
			aspect-ratio: 1200 / 630;
			background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0284c7 100%);
			overflow: hidden;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.dnth-og-social-img-wrap img { display: block; width: 100%; height: 100%; object-fit: cover; }
		.dnth-og-img-fallback {
			display: none;
			flex-direction: column;
			align-items: center;
			gap: 6px;
			color: #f8fafc;
			text-align: center;
			padding: 20px;
		}
		.dnth-og-img-fallback strong { font-size: 14px; font-weight: 800; }
		.dnth-og-img-fallback span { font-size: 12px; opacity: 0.85; }
		.dnth-og-social-body {
			padding: 14px 16px;
			background: #f8fafc;
			border-top: 1px solid #e2e8f0;
			min-width: 0;
		}
		.dnth-og-social.is-x .dnth-og-social-body { background: #ffffff; }
		.dnth-og-social-host { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #64748b; margin: 0; }
		.dnth-og-social.is-x .dnth-og-social-host { text-transform: lowercase; }
		.dnth-og-social-title {
			margin: 0 0 5px;
			font-size: 15px;
			font-weight: 800;
			color: #0f172a;
			line-height: 1.35;
			word-break: break-word;
		}
		.dnth-og-social-desc { margin: 0; font-size: 12.5px; line-height: 1.5; color: #475569; word-break: break-word; }

		/* Generated Meta Tags Box */
		.dnth-og-code-box {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 18px 20px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-og-code-box { padding: 15px; border-radius: 16px; } }
		.dnth-og-code-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-og-code-head h2 { margin: 0; font-size: 1.06rem; font-weight: 800; color: #0f172a; }
		.dnth-og-code-btns { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
		@media (max-width: 480px) {
			.dnth-og-code-btns { width: 100%; }
			.dnth-og-copy-btn,
			.dnth-og-dl-btn { flex: 1 1 auto; text-align: center; }
		}
		.dnth-og-copy-btn {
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
		.dnth-og-copy-btn:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); }
		.dnth-og-copy-btn.is-copied { background: #15803d; }
		.dnth-og-dl-btn {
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
		.dnth-og-dl-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-og-code-area {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 245px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.62;
			resize: vertical;
		}
		.dnth-og-code-area:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* SEO Content & FAQ */
		.dnth-og-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-og-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-og-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-og-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-og-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-og-seo-card p, .dnth-og-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-og-seo-card p { margin: 0 0 12px; }
		.dnth-og-seo-card ol, .dnth-og-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-og-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-ofaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-ofaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-ofaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-ofaq-item summary {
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
		@media (max-width: 600px) { .dnth-ofaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-ofaq-item summary::-webkit-details-marker { display: none; }
		.dnth-ofaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-ofaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #e0f2fe;
			color: #0284c7;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-ofaq-item[open] .dnth-ofaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-ofaq-chevron {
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
		.dnth-ofaq-item[open] .dnth-ofaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-ofaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-ofaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-ofaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-ofaq-cta-box {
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
		.dnth-ofaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-ofaq-cta-btn {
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
		.dnth-ofaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Preview Google Search snippets and Facebook, LinkedIn & X social cards while generating clean HTML meta tags in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-og-wrap">
		<div class="dnth-container">
			<div class="dnth-og-card">
				<div class="dnth-og-topbar">
					<div class="dnth-og-pills">
						<span class="dnth-og-pill"><?php esc_html_e( 'Meta & Open Graph Studio Pro', 'devnahian' ); ?></span>
						<span class="dnth-og-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-og-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-og-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-og-note"><?php esc_html_e( 'Live SERP, Social Card, Image Check & Auto-Save', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-og-grid">
					<!-- Input Form -->
					<div class="dnth-og-form">
						<div class="dnth-ofield">
							<div class="dnth-ofield-top">
								<label for="dnth-og-title"><?php esc_html_e( 'SEO / Page Title', 'devnahian' ); ?></label>
								<span class="dnth-ocount" id="dnth-og-title-cnt">0 / 60</span>
							</div>
							<input type="text" id="dnth-og-title" class="dnth-oinput" value="Fast Client-Side WordPress Tools & SEO Utilities" />
						</div>

						<div class="dnth-ofield">
							<div class="dnth-ofield-top">
								<label for="dnth-og-desc"><?php esc_html_e( 'Meta Description', 'devnahian' ); ?></label>
								<span class="dnth-ocount" id="dnth-og-desc-cnt">0 / 160</span>
							</div>
							<textarea id="dnth-og-desc" class="dnth-otextarea" rows="3">Lightweight, browser-based WordPress and web tools for image optimization, schema generation, text cleanup, and developer workflows.</textarea>
						</div>

						<div class="dnth-ofield">
							<label for="dnth-og-url"><?php esc_html_e( 'Canonical Page URL', 'devnahian' ); ?></label>
							<input type="url" id="dnth-og-url" class="dnth-oinput" value="<?php echo esc_attr( $page_permalink ); ?>" />
						</div>

						<div class="dnth-ofield-row-2">
							<div class="dnth-ofield">
								<label for="dnth-og-site"><?php esc_html_e( 'Site / Brand Name', 'devnahian' ); ?></label>
								<input type="text" id="dnth-og-site" class="dnth-oinput" value="<?php echo esc_attr( $site_name_val ); ?>" />
							</div>
							<div class="dnth-ofield">
								<label for="dnth-og-twitter"><?php esc_html_e( 'X / Twitter Handle (Optional)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-og-twitter" class="dnth-oinput" placeholder="@brandhandle" />
							</div>
						</div>

						<div class="dnth-ofield">
							<label for="dnth-og-robots"><?php esc_html_e( 'Search Engine Indexing (Robots)', 'devnahian' ); ?></label>
							<select id="dnth-og-robots" class="dnth-oselect">
								<option value="index, follow" selected><?php esc_html_e( 'index, follow (Recommended for public pages)', 'devnahian' ); ?></option>
								<option value="noindex, follow"><?php esc_html_e( 'noindex, follow (Hide from search, follow links)', 'devnahian' ); ?></option>
								<option value="noindex, nofollow"><?php esc_html_e( 'noindex, nofollow (Private / staging page)', 'devnahian' ); ?></option>
							</select>
						</div>

						<div class="dnth-ofield">
							<label for="dnth-og-img"><?php esc_html_e( 'Share Image URL (or Test Local Image)', 'devnahian' ); ?></label>
							<div class="dnth-oimg-row">
								<input type="text" id="dnth-og-img" class="dnth-oinput" value="<?php echo esc_attr( $default_og_img ); ?>" placeholder="https://example.com/share-image.webp" />
								<button type="button" class="dnth-oupload-btn" id="dnth-og-upload-btn"><?php esc_html_e( 'Test Image', 'devnahian' ); ?></button>
								<input type="file" id="dnth-og-file" accept="image/png,image/jpeg,image/jpg,image/webp" hidden />
							</div>
							<span class="dnth-oimg-meta" id="dnth-og-img-meta"><?php esc_html_e( 'Recommended: 1200 × 630 px (1.91:1 landscape)', 'devnahian' ); ?></span>
						</div>
					</div>

					<!-- Live Previews + Generated HTML Tags -->
					<div class="dnth-og-right-stack">
						<div class="dnth-og-preview-box">
							<div class="dnth-og-serp" id="dnth-og-serp-box">
								<div class="dnth-og-serp-head">
									<span class="dnth-og-serp-tag"><?php esc_html_e( 'Google Search Snippet', 'devnahian' ); ?></span>
									<div class="dnth-mini-switch" role="group" aria-label="<?php esc_attr_e( 'SERP device mode', 'devnahian' ); ?>">
										<button type="button" class="dnth-mini-sw-btn is-active" data-serp="desktop">Desktop</button>
										<button type="button" class="dnth-mini-sw-btn" data-serp="mobile">Mobile</button>
									</div>
								</div>
								<p class="dnth-og-serp-url" id="dnth-prev-serp-url"></p>
								<h2 class="dnth-og-serp-title" id="dnth-prev-serp-title"></h2>
								<p class="dnth-og-serp-desc" id="dnth-prev-serp-desc"></p>
							</div>

							<div class="dnth-og-social" id="dnth-og-social-card">
								<div class="dnth-og-social-img-wrap">
									<img id="dnth-prev-og-img" src="<?php echo esc_attr( $default_og_img ); ?>" alt="<?php esc_attr_e( 'Social share card image preview', 'devnahian' ); ?>" />
									<div class="dnth-og-img-fallback" id="dnth-og-img-fallback">
										<strong>1200 &times; 630 Open Graph Preview</strong>
										<span>Enter a valid image URL or click "Test Image" to preview local artwork</span>
									</div>
								</div>
								<div class="dnth-og-social-body">
									<div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:4px;flex-wrap:wrap;">
										<p class="dnth-og-social-host" id="dnth-prev-og-host"></p>
										<div class="dnth-mini-switch" role="group" aria-label="<?php esc_attr_e( 'Social platform card', 'devnahian' ); ?>">
											<button type="button" class="dnth-mini-sw-btn is-active" data-social="fb">FB / LinkedIn</button>
											<button type="button" class="dnth-mini-sw-btn" data-social="x">X / Twitter</button>
										</div>
									</div>
									<h3 class="dnth-og-social-title" id="dnth-prev-og-title"></h3>
									<p class="dnth-og-social-desc" id="dnth-prev-og-desc"></p>
								</div>
							</div>
						</div>

						<div class="dnth-og-code-box">
							<div class="dnth-og-code-head">
								<h2><?php esc_html_e( 'Generated Meta & Open Graph Tags', 'devnahian' ); ?></h2>
								<div class="dnth-og-code-btns">
									<button type="button" class="dnth-og-copy-btn" id="dnth-og-copy">
										<span id="dnth-og-copy-label"><?php esc_html_e( 'Copy Tags', 'devnahian' ); ?></span>
									</button>
									<button type="button" class="dnth-og-dl-btn" id="dnth-og-dl"><?php esc_html_e( 'Download .HTML', 'devnahian' ); ?></button>
									<button type="button" class="dnth-og-dl-btn" id="dnth-og-reset"><?php esc_html_e( 'Reset', 'devnahian' ); ?></button>
								</div>
							</div>
							<textarea id="dnth-og-code" class="dnth-og-code-area" readonly aria-label="<?php esc_attr_e( 'Generated HTML meta tags', 'devnahian' ); ?>"></textarea>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & Social Sharing Guide -->
			<div class="dnth-og-seo">
				<div class="dnth-og-seo-grid">
					<div class="dnth-og-seo-card">
						<h2><?php esc_html_e( 'How to Optimize Meta & Open Graph Tags', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Write a Clear, Specific Title:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Put the primary topic near the start and keep titles under 60 characters so they do not truncate in search results.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Summarize Value in the Description:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Describe what the page actually offers in plain language around 140–160 characters without keyword stuffing.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Verify Canonical URL & Share Artwork:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use the preferred canonical URL and a clean 1200×630 share image so social cards look sharp when shared.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-og-seo-card">
						<h2><?php esc_html_e( 'Common Sharing & Metadata Mistakes', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Duplicate or Generic Descriptions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Reusing the exact same meta description across every page misses an easy opportunity to clarify each page’s specific topic.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Broken or Relative Image Paths:', 'devnahian' ); ?></strong> <?php esc_html_e( 'In generated og:image tags, use a full public https:// URL rather than a local file preview path.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Ignoring Mobile Framing:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Place key text and subjects near the center of share images so edges do not clip awkwardly on mobile cards.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-og-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-ofaq-list" id="dnth-og-faq">
						<details class="dnth-ofaq-item" open>
							<summary>
								<span class="dnth-ofaq-q-left">
									<span class="dnth-ofaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
									</span>
									<span><?php esc_html_e( 'What are Open Graph (og:) meta tags used for?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ofaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ofaq-answer">
								<p><?php esc_html_e( 'Open Graph tags help social platforms and messaging apps display a structured title, summary, and preview image when a URL is shared.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ofaq-item">
							<summary>
								<span class="dnth-ofaq-q-left">
									<span class="dnth-ofaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
									</span>
									<span><?php esc_html_e( 'Does Google always show the exact meta description I write?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ofaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ofaq-answer">
								<p><?php esc_html_e( 'Not always. A clear, accurate meta description helps summarize your page, while Google may generate a different snippet based on the user query and page content.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ofaq-item">
							<summary>
								<span class="dnth-ofaq-q-left">
									<span class="dnth-ofaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
									</span>
									<span><?php esc_html_e( 'What aspect ratio works well for Open Graph share images?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ofaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ofaq-answer">
								<p><?php esc_html_e( 'A landscape 1.91:1 image (such as 1200x630 px) with clean focal framing and minimal edge text works well across most social link previews.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ofaq-item">
							<summary>
								<span class="dnth-ofaq-q-left">
									<span class="dnth-ofaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my draft titles, URLs, or preview images uploaded to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ofaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ofaq-answer">
								<p><?php esc_html_e( 'No. All previews, auto-save, and tag generation run locally in your browser with zero server storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ofaq-item">
							<summary>
								<span class="dnth-ofaq-q-left">
									<span class="dnth-ofaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help with technical SEO or custom WordPress templates?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ofaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ofaq-answer">
								<p><?php esc_html_e( 'Yes. If you want technical SEO implementation, WordPress theme customization, or tailored browser tools, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-ofaq-cta-box">
									<span class="dnth-ofaq-cta-text"><?php esc_html_e( 'Need WordPress SEO setup, custom templates, or a tailored tool?', 'devnahian' ); ?></span>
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

			var titleInput = document.getElementById('dnth-og-title');
			var descInput = document.getElementById('dnth-og-desc');
			var urlInput = document.getElementById('dnth-og-url');
			var siteInput = document.getElementById('dnth-og-site');
			var twitterInput = document.getElementById('dnth-og-twitter');
			var robotsSelect = document.getElementById('dnth-og-robots');
			var imgInput = document.getElementById('dnth-og-img');
			var imgMetaEl = document.getElementById('dnth-og-img-meta');
			var uploadBtn = document.getElementById('dnth-og-upload-btn');
			var fileInput = document.getElementById('dnth-og-file');

			var titleCnt = document.getElementById('dnth-og-title-cnt');
			var descCnt = document.getElementById('dnth-og-desc-cnt');

			var serpBox = document.getElementById('dnth-og-serp-box');
			var serpUrlEl = document.getElementById('dnth-prev-serp-url');
			var serpTitleEl = document.getElementById('dnth-prev-serp-title');
			var serpDescEl = document.getElementById('dnth-prev-serp-desc');

			var socialCard = document.getElementById('dnth-og-social-card');
			var ogImgEl = document.getElementById('dnth-prev-og-img');
			var ogFallbackEl = document.getElementById('dnth-og-img-fallback');
			var ogHostEl = document.getElementById('dnth-prev-og-host');
			var ogTitleEl = document.getElementById('dnth-prev-og-title');
			var ogDescEl = document.getElementById('dnth-prev-og-desc');

			var codeOut = document.getElementById('dnth-og-code');
			var copyBtn = document.getElementById('dnth-og-copy');
			var copyLabel = document.getElementById('dnth-og-copy-label');
			var dlBtn = document.getElementById('dnth-og-dl');
			var resetBtn = document.getElementById('dnth-og-reset');
			var serpBtns = document.querySelectorAll('[data-serp]');
			var socialBtns = document.querySelectorAll('[data-social]');
			var faqDetails = document.querySelectorAll('#dnth-og-faq details.dnth-ofaq-item');

			var draftKey = 'dnth_meta_og_previewer_v1';
			var defaults = {
				title: 'Fast Client-Side WordPress Tools & SEO Utilities',
				desc: 'Lightweight, browser-based WordPress and web tools for image optimization, schema generation, text cleanup, and developer workflows.',
				url: <?php echo wp_json_encode( $page_permalink ); ?>,
				site: <?php echo wp_json_encode( $site_name_val ); ?>,
				img: <?php echo wp_json_encode( $default_og_img ); ?>
			};

			var localBlobUrl = '';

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
						title: titleInput ? titleInput.value : '',
						desc: descInput ? descInput.value : '',
						url: urlInput ? urlInput.value : '',
						site: siteInput ? siteInput.value : '',
						twitter: twitterInput ? twitterInput.value : '',
						robots: robotsSelect ? robotsSelect.value : 'index, follow',
						img: imgInput ? imgInput.value : ''
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(draftKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (titleInput && typeof st.title === 'string') titleInput.value = st.title;
					if (descInput && typeof st.desc === 'string') descInput.value = st.desc;
					if (urlInput && typeof st.url === 'string') urlInput.value = st.url;
					if (siteInput && typeof st.site === 'string') siteInput.value = st.site;
					if (twitterInput && typeof st.twitter === 'string') twitterInput.value = st.twitter;
					if (robotsSelect && typeof st.robots === 'string') robotsSelect.value = st.robots;
					if (imgInput && typeof st.img === 'string') imgInput.value = st.img;
				} catch (e) {}
			}

			function escapeAttr(str) {
				return String(str || '')
					.replace(/&/g, '&amp;')
					.replace(/"/g, '&quot;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;');
			}

			function escapeHtml(str) {
				return String(str || '')
					.replace(/&/g, '&amp;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;');
			}

			function extractHost(rawUrl) {
				try {
					var u = new URL(rawUrl);
					return u.hostname || rawUrl;
				} catch (err) {
					return rawUrl || 'example.com';
				}
			}

			function truncateText(text, max) {
				if (text.length <= max) return text;
				return text.slice(0, max - 1).trim() + '…';
			}

			if (ogImgEl) {
				ogImgEl.addEventListener('load', function() {
					ogImgEl.style.display = 'block';
					if (ogFallbackEl) ogFallbackEl.style.display = 'none';
					if (imgMetaEl && ogImgEl.naturalWidth && ogImgEl.naturalHeight) {
						var ratioNum = ogImgEl.naturalWidth / ogImgEl.naturalHeight;
						var ratio = ratioNum.toFixed(2);
						var fitNote = Math.abs(ratioNum - 1.91) < 0.35
							? ' (ideal ~1.91:1 OG ratio)'
							: ' (1.91:1 landscape recommended)';
						imgMetaEl.textContent = 'Detected: ' + ogImgEl.naturalWidth + ' × ' + ogImgEl.naturalHeight + ' px (' + ratio + ':1)' + fitNote;
					}
				});
				ogImgEl.addEventListener('error', function() {
					ogImgEl.style.display = 'none';
					if (ogFallbackEl) ogFallbackEl.style.display = 'flex';
					if (imgMetaEl) imgMetaEl.textContent = 'Image preview unavailable — enter a public URL or click "Test Image"';
				});
			}

			function syncPreviewAndTags(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var t = titleInput ? titleInput.value.trim() : '';
				var d = descInput ? descInput.value.trim() : '';
				var u = urlInput ? urlInput.value.trim() : '';
				var s = siteInput ? siteInput.value.trim() : '';
				var tw = twitterInput ? twitterInput.value.trim() : '';
				var robots = robotsSelect ? robotsSelect.value : 'index, follow';
				var img = imgInput ? imgInput.value.trim() : '';

				if (tw && tw.charAt(0) !== '@') tw = '@' + tw;

				if (titleCnt) {
					titleCnt.textContent = t.length + ' / 60';
					titleCnt.classList.remove('is-warn', 'is-over');
					if (t.length > 60) titleCnt.classList.add('is-over');
					else if (t.length > 0 && t.length < 30) titleCnt.classList.add('is-warn');
				}
				if (descCnt) {
					descCnt.textContent = d.length + ' / 160';
					descCnt.classList.remove('is-warn', 'is-over');
					if (d.length > 160) descCnt.classList.add('is-over');
					else if (d.length > 0 && d.length < 70) descCnt.classList.add('is-warn');
				}

				if (serpUrlEl) serpUrlEl.textContent = u || 'https://example.com/';
				if (serpTitleEl) serpTitleEl.textContent = t ? truncateText(t, 62) : 'Page Title Preview';
				if (serpDescEl) serpDescEl.textContent = d ? truncateText(d, 160) : 'Add a meta description to preview how your snippet appears in search results.';

				if (ogHostEl) ogHostEl.textContent = extractHost(u);
				if (ogTitleEl) ogTitleEl.textContent = t || 'Page Title Preview';
				if (ogDescEl) ogDescEl.textContent = d || 'Social share description preview.';

				if (ogImgEl && !localBlobUrl && img) {
					if (ogImgEl.getAttribute('src') !== img) {
						ogImgEl.src = img;
					}
				}

				var safeImgForTag = /^https?:\/\//i.test(img) ? img : defaults.img;
				var lines = [
					'<title>' + escapeHtml(t) + '</title>',
					'<meta name="description" content="' + escapeAttr(d) + '" />',
					'<meta name="robots" content="' + escapeAttr(robots) + '" />',
					'<link rel="canonical" href="' + escapeAttr(u) + '" />',
					'<meta property="og:type" content="website" />',
					'<meta property="og:title" content="' + escapeAttr(t) + '" />',
					'<meta property="og:description" content="' + escapeAttr(d) + '" />',
					'<meta property="og:url" content="' + escapeAttr(u) + '" />',
					'<meta property="og:site_name" content="' + escapeAttr(s) + '" />',
					'<meta property="og:image" content="' + escapeAttr(safeImgForTag) + '" />',
					'<meta name="twitter:card" content="summary_large_image" />',
					'<meta name="twitter:title" content="' + escapeAttr(t) + '" />',
					'<meta name="twitter:description" content="' + escapeAttr(d) + '" />',
					'<meta name="twitter:image" content="' + escapeAttr(safeImgForTag) + '" />'
				];
				if (tw) {
					lines.push('<meta name="twitter:site" content="' + escapeAttr(tw) + '" />');
				}

				if (codeOut) codeOut.value = lines.join('\n');
				saveLocalState();
			}

			loadLocalState();

			serpBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					serpBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					var mode = btn.getAttribute('data-serp');
					if (serpBox) serpBox.classList.toggle('is-mobile', mode === 'mobile');
				});
			});

			socialBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					socialBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					var mode = btn.getAttribute('data-social');
					if (socialCard) socialCard.classList.toggle('is-x', mode === 'x');
				});
			});

			if (imgInput) {
				imgInput.addEventListener('input', function() {
					if (localBlobUrl) {
						URL.revokeObjectURL(localBlobUrl);
						localBlobUrl = '';
					}
					syncPreviewAndTags(true);
				});
			}

			[titleInput, descInput, urlInput, siteInput, twitterInput].forEach(function(el) {
				if (el) el.addEventListener('input', function() { syncPreviewAndTags(true); });
			});
			if (robotsSelect) {
				robotsSelect.addEventListener('change', function() { syncPreviewAndTags(true); });
			}

			if (uploadBtn && fileInput) {
				uploadBtn.addEventListener('click', function() { fileInput.click(); });
				fileInput.addEventListener('change', function() {
					var f = fileInput.files && fileInput.files[0];
					if (!f) return;
					if (localBlobUrl) URL.revokeObjectURL(localBlobUrl);
					localBlobUrl = URL.createObjectURL(f);
					if (ogImgEl) ogImgEl.src = localBlobUrl;
					recordToolUsage();
					fileInput.value = '';
				});
			}

			if (resetBtn) {
				resetBtn.addEventListener('click', function() {
					if (localBlobUrl) {
						URL.revokeObjectURL(localBlobUrl);
						localBlobUrl = '';
					}
					if (titleInput) titleInput.value = defaults.title;
					if (descInput) descInput.value = defaults.desc;
					if (urlInput) urlInput.value = defaults.url;
					if (siteInput) siteInput.value = defaults.site;
					if (twitterInput) twitterInput.value = '';
					if (robotsSelect) robotsSelect.value = 'index, follow';
					if (imgInput) imgInput.value = defaults.img;
					if (ogImgEl) ogImgEl.src = defaults.img;
					syncPreviewAndTags(true);
				});
			}

			if (copyBtn && codeOut) {
				copyBtn.addEventListener('click', function() {
					var val = codeOut.value;
					if (!val) return;
					recordToolUsage();

					var onCopied = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Tags';
						}, 1500);
					};

					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(val).then(onCopied).catch(function() {
							codeOut.select();
							try { document.execCommand('copy'); } catch (e) {}
							onCopied();
						});
					} else {
						codeOut.select();
						try { document.execCommand('copy'); } catch (e) {}
						onCopied();
					}
				});
			}

			if (dlBtn && codeOut) {
				dlBtn.addEventListener('click', function() {
					recordToolUsage();
					var blob = new Blob([codeOut.value + '\n'], { type: 'text/html;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = 'meta-open-graph-tags.html';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
				});
			}

			syncPreviewAndTags(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();