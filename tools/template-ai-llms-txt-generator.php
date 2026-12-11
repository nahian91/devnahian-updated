<?php
/**
 * Template Name: Tool - AI llms.txt & ai.txt Generator
 * Description: Client-side AI llms.txt, llms-full.txt, and ai.txt generator for ChatGPT, Claude, Perplexity, and AI crawlers with WordPress content importer, copy/download actions, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'AI llms.txt & ai.txt Generator', 'devnahian' );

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

$contact_page_url   = home_url( '/contact/' );
$site_name_default  = trim( (string) get_bloginfo( 'name' ) );
if ( '' === $site_name_default ) {
	$site_name_default = wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ?: 'Website';
}

$site_tagline_def = trim( (string) get_bloginfo( 'description' ) );
if ( '' === $site_tagline_def ) {
	$site_tagline_def = 'Clear resources, guides, and tools structured for human readers and AI assistants.';
}

$site_home_default = home_url( '/' );
$site_sitemap_def  = home_url( '/wp-sitemap.xml' );

// Gather real published pages & posts for optional one-click import.
$wp_content_items = array();
$recent_query     = new WP_Query(
	array(
		'post_type'              => array( 'page', 'post' ),
		'post_status'            => 'publish',
		'posts_per_page'         => 12,
		'post__not_in'           => $current_page_id > 0 ? array( $current_page_id ) : array(),
		'orderby'                => 'date',
		'order'                  => 'DESC',
		'no_found_rows'          => true,
		'update_post_term_cache' => false,
		'update_post_meta_cache' => false,
	)
);

if ( $recent_query->have_posts() ) {
	foreach ( $recent_query->posts as $wp_item ) {
		if ( ! ( $wp_item instanceof WP_Post ) ) {
			continue;
		}
		$item_url = get_permalink( $wp_item->ID );
		if ( ! is_string( $item_url ) || '' === $item_url ) {
			continue;
		}
		$item_title = get_the_title( $wp_item->ID );
		$item_title = '' !== trim( (string) $item_title ) ? wp_strip_all_tags( $item_title ) : ucfirst( $wp_item->post_type );
		$item_type  = 'page' === $wp_item->post_type ? 'Page' : 'Article';

		$wp_content_items[] = array(
			'title' => $item_title,
			'url'   => $item_url,
			'note'  => 'Published ' . $item_type,
		);
	}
}
wp_reset_postdata();

$default_links_lines = array(
	'Free Tools Hub | ' . $tools_hub_url . ' | Browser-based SEO, AI, and developer utilities',
	'Contact & Support | ' . $contact_page_url . ' | Inquiries, collaboration, and custom development',
);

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
				'Markdown-structured llms.txt generator for AI crawlers and assistants',
				'Detailed llms-full.txt and AI crawler policy ai.txt builder',
				'One-click import of published WordPress pages and posts',
				'Instant copy and file download running 100% locally in browser',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'What is llms.txt and why do websites use it?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'llms.txt is a clean Markdown file placed at the root of a website to help large language models and AI search assistants discover key pages, documentation, and concise site context.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Where should I upload llms.txt on a WordPress site?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Upload llms.txt to your domain root directory (such as public_html/llms.txt) so it is accessible at https://yourdomain.com/llms.txt.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does llms.txt replace robots.txt or XML sitemaps?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. llms.txt complements robots.txt and XML sitemaps by offering a curated, LLM-friendly overview of important pages and resources.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my site details saved on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. File generation, content import formatting, and copying run locally inside your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help with WordPress SEO or custom web tools?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress setup, technical SEO support, or tailored browser utilities, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-llms-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 10% 8%, rgba(124, 58, 237, 0.08), transparent 42%),
				radial-gradient(circle at 90% 16%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-llms-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-llms-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-llms-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-llms-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-llms-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-llms-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f5f3ff;
			border: 1px solid #ddd6fe;
			color: #5b21b6;
			line-height: 1.2;
		}
		.dnth-llms-pill.is-blue {
			background: #f0f9ff;
			border-color: #bae6fd;
			color: #0369a1;
		}
		.dnth-llms-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-llms-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Format Switcher Bar */
		.dnth-llms-modebar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) {
			.dnth-llms-modebar {
				padding: 12px;
				border-radius: 14px;
			}
		}
		.dnth-llms-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) {
			.dnth-llms-modes {
				width: auto;
			}
		}
		.dnth-llms-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 8px 16px;
			min-height: 40px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.16s ease;
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}
		@media (max-width: 640px) {
			.dnth-llms-mode-btn {
				flex: 1 1 auto;
				padding: 8px 12px;
			}
		}
		.dnth-llms-mode-btn:hover,
		.dnth-llms-mode-btn:focus-visible {
			border-color: #6d28d9;
			color: #5b21b6;
			background: #f5f3ff;
			outline: none;
		}
		.dnth-llms-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Main Grid */
		.dnth-llms-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-llms-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}

		.dnth-llms-form {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 15px;
			min-width: 0;
		}
		@media (max-width: 640px) {
			.dnth-llms-form {
				padding: 15px;
				border-radius: 16px;
				gap: 13px;
			}
		}
		.dnth-lfield {
			display: flex;
			flex-direction: column;
			gap: 6px;
			min-width: 0;
		}
		.dnth-lfield-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-lfield label {
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-lmini-btn {
			appearance: none;
			border: 1px solid #ddd6fe;
			background: #f5f3ff;
			color: #5b21b6;
			padding: 4px 10px;
			min-height: 30px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-lmini-btn:hover,
		.dnth-lmini-btn:focus-visible {
			background: #6d28d9;
			border-color: #6d28d9;
			color: #ffffff;
			outline: none;
		}
		.dnth-linput,
		.dnth-ltextarea,
		.dnth-lselect {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			border-radius: 12px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13.5px;
			font-family: inherit;
			transition: border-color 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-linput,
		.dnth-lselect {
			height: 42px;
			padding: 0 12px;
		}
		.dnth-ltextarea {
			padding: 10px 12px;
			line-height: 1.55;
			resize: vertical;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
		}
		.dnth-linput:focus,
		.dnth-ltextarea:focus,
		.dnth-lselect:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-lrow-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 580px) {
			.dnth-lrow-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-lcheck {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			font-size: 13px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
			line-height: 1.45;
			padding: 10px 12px;
			border-radius: 12px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
		}
		.dnth-lcheck input {
			accent-color: #0284c7;
			width: 16px;
			height: 16px;
			margin-top: 2px;
			flex-shrink: 0;
		}

		/* Output Panel */
		.dnth-llms-out {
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
			.dnth-llms-out {
				padding: 15px;
				border-radius: 16px;
			}
		}
		.dnth-llms-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-llms-out-head h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-llms-btns {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		@media (max-width: 480px) {
			.dnth-llms-btns {
				width: 100%;
			}
		}
		.dnth-llms-copy {
			padding: 9px 15px;
			min-height: 40px;
			border-radius: 11px;
			border: none;
			background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) {
			.dnth-llms-copy,
			.dnth-llms-dl {
				flex: 1 1 auto;
				justify-content: center;
			}
		}
		.dnth-llms-copy:hover {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
		}
		.dnth-llms-copy.is-copied {
			background: #15803d;
		}
		.dnth-llms-dl {
			padding: 9px 14px;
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
		.dnth-llms-dl:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}
		.dnth-llms-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 390px;
			padding: 16px;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) {
			.dnth-llms-code {
				min-height: 300px;
				padding: 13px;
				font-size: 12px;
			}
		}
		.dnth-llms-code:focus {
			outline: none;
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}
		.dnth-llms-foot {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
		}
		.dnth-llms-badge {
			padding: 4px 11px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 800;
			background: #ede9fe;
			color: #5b21b6;
		}

		/* SEO & FAQ */
		.dnth-llms-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-llms-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-llms-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-llms-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-llms-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-llms-seo-card p,
		.dnth-llms-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-llms-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-llms-seo-card ol,
		.dnth-llms-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-llms-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-lfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-lfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-lfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-lfaq-item summary {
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
			.dnth-lfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-lfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-lfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-lfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #f5f3ff;
			color: #5b21b6;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-lfaq-item[open] .dnth-lfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-lfaq-chevron {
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
		.dnth-lfaq-item[open] .dnth-lfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-lfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-lfaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-lfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-lfaq-cta-box {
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
		.dnth-lfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-lfaq-cta-btn {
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
		.dnth-lfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Generate structured llms.txt, llms-full.txt, and ai.txt files so AI assistants and crawlers understand your site clearly.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-llms-wrap">
		<div class="dnth-container">
			<div class="dnth-llms-card">
				<div class="dnth-llms-topbar">
					<div class="dnth-llms-pills">
						<span class="dnth-llms-pill"><?php esc_html_e( 'AI Discovery & GEO', 'devnahian' ); ?></span>
						<span class="dnth-llms-pill is-blue"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-llms-pill is-green"><?php esc_html_e( 'Live WordPress Context', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-llms-note"><?php esc_html_e( 'Ready for ChatGPT, Claude, Perplexity & AI Search', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Switcher -->
				<div class="dnth-llms-modebar">
					<div class="dnth-llms-modes" role="group" aria-label="<?php esc_attr_e( 'Output file format', 'devnahian' ); ?>">
						<button type="button" class="dnth-llms-mode-btn is-active" data-lmode="llms">llms.txt</button>
						<button type="button" class="dnth-llms-mode-btn" data-lmode="full">llms-full.txt</button>
						<button type="button" class="dnth-llms-mode-btn" data-lmode="ai">ai.txt</button>
					</div>
					<span class="dnth-llms-note"><?php esc_html_e( 'Upload generated file to your domain root', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-llms-grid">
					<div class="dnth-llms-form">
						<div class="dnth-lrow-2">
							<div class="dnth-lfield">
								<label for="dnth-l-name"><?php esc_html_e( 'Site / Project Name', 'devnahian' ); ?></label>
								<input type="text" id="dnth-l-name" class="dnth-linput" value="<?php echo esc_attr( $site_name_default ); ?>" />
							</div>
							<div class="dnth-lfield">
								<label for="dnth-l-url"><?php esc_html_e( 'Homepage URL', 'devnahian' ); ?></label>
								<input type="url" id="dnth-l-url" class="dnth-linput" value="<?php echo esc_attr( $site_home_default ); ?>" />
							</div>
						</div>

						<div class="dnth-lfield">
							<label for="dnth-l-summary"><?php esc_html_e( 'Concise Site Summary (> blockquote)', 'devnahian' ); ?></label>
							<textarea id="dnth-l-summary" class="dnth-ltextarea" rows="2"><?php echo esc_textarea( $site_tagline_def ); ?></textarea>
						</div>

						<div class="dnth-lrow-2">
							<div class="dnth-lfield">
								<label for="dnth-l-sitemap"><?php esc_html_e( 'XML Sitemap URL', 'devnahian' ); ?></label>
								<input type="url" id="dnth-l-sitemap" class="dnth-linput" value="<?php echo esc_attr( $site_sitemap_def ); ?>" />
							</div>
							<div class="dnth-lfield">
								<label for="dnth-l-policy"><?php esc_html_e( 'AI Crawler Policy', 'devnahian' ); ?></label>
								<select id="dnth-l-policy" class="dnth-lselect">
									<option value="allow" selected><?php esc_html_e( 'Allow AI Discovery & Indexing', 'devnahian' ); ?></option>
									<option value="attribution"><?php esc_html_e( 'Allow With Source Attribution', 'devnahian' ); ?></option>
									<option value="disallow"><?php esc_html_e( 'Disallow Automated AI Crawlers', 'devnahian' ); ?></option>
								</select>
							</div>
						</div>

						<div class="dnth-lfield">
							<div class="dnth-lfield-top">
								<label for="dnth-l-links"><?php esc_html_e( 'Key Pages (Title | URL | Note — one per line)', 'devnahian' ); ?></label>
								<?php if ( ! empty( $wp_content_items ) ) : ?>
									<button type="button" class="dnth-lmini-btn" id="dnth-l-import-wp">+ <?php esc_html_e( 'Import Published WP Links', 'devnahian' ); ?></button>
								<?php endif; ?>
							</div>
							<textarea id="dnth-l-links" class="dnth-ltextarea" rows="4"><?php echo esc_textarea( implode( "\n", $default_links_lines ) ); ?></textarea>
						</div>

						<div class="dnth-lfield">
							<label for="dnth-l-notes"><?php esc_html_e( 'Additional Context / Notes for AI Assistants', 'devnahian' ); ?></label>
							<textarea id="dnth-l-notes" class="dnth-ltextarea" rows="2"><?php esc_textarea( 'Prefer canonical URLs and factual summaries from primary documentation and published pages.' ); ?></textarea>
						</div>

						<label class="dnth-lcheck">
							<input type="checkbox" id="dnth-l-include-meta" checked />
							<span><?php esc_html_e( 'Include generated date and site domain metadata in extended sections', 'devnahian' ); ?></span>
						</label>
					</div>

					<div class="dnth-llms-out">
						<div class="dnth-llms-out-head">
							<h2 id="dnth-l-out-title"><?php esc_html_e( 'Generated llms.txt', 'devnahian' ); ?></h2>
							<div class="dnth-llms-btns">
								<button type="button" class="dnth-llms-copy" id="dnth-l-copy-btn">
									<span id="dnth-l-copy-label"><?php esc_html_e( 'Copy File', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-llms-dl" id="dnth-l-dl-btn"><?php esc_html_e( 'Download', 'devnahian' ); ?></button>
							</div>
						</div>

						<textarea id="dnth-l-output" class="dnth-llms-code" aria-label="<?php esc_attr_e( 'Generated llms.txt content', 'devnahian' ); ?>"></textarea>

						<div class="dnth-llms-foot">
							<span id="dnth-l-stats">0 lines • 0 chars</span>
							<span class="dnth-llms-badge" id="dnth-l-badge">llms.txt</span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-llms-seo">
				<div class="dnth-llms-seo-grid">
					<div class="dnth-llms-seo-card">
						<h2><?php esc_html_e( 'How to Create & Publish llms.txt', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Add Site Identity & Summary:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter your site name, URL, and a clear one-sentence description of what your website covers.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'List Priority Pages & Sitemap:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Add key pages or import published WordPress links so AI models prioritize accurate URLs.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Download & Upload to Root:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Save the file as llms.txt (or llms-full.txt / ai.txt) and upload it to your site root directory.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-llms-seo-card">
						<h2><?php esc_html_e( 'Practical Tips for AI Readability', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Descriptions Accurate:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Write factual, plain-language summaries rather than keyword stuffing.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Update When Major Pages Change:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Refresh your llms.txt file whenever you launch new tools, pillars, or documentation sections.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Pair With Clean HTML & Schema:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Structured headings, canonical tags, and JSON-LD schema help both search engines and AI answers.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-llms-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-lfaq-list" id="dnth-llms-faq">
						<details class="dnth-lfaq-item" open>
							<summary>
								<span class="dnth-lfaq-q-left">
									<span class="dnth-lfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
									</span>
									<span><?php esc_html_e( 'What is llms.txt and why do websites use it?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'llms.txt is a Markdown file placed at your site root to give AI crawlers and assistants a clean index of key pages and context.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lfaq-item">
							<summary>
								<span class="dnth-lfaq-q-left">
									<span class="dnth-lfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Where should I upload llms.txt on a WordPress site?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'Upload it to your root folder (such as public_html/llms.txt) so it loads directly at https://yourdomain.com/llms.txt.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lfaq-item">
							<summary>
								<span class="dnth-lfaq-q-left">
									<span class="dnth-lfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
									</span>
									<span><?php esc_html_e( 'Does llms.txt replace robots.txt or XML sitemaps?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'No. It works alongside robots.txt and XML sitemaps as a structured overview tailored for AI systems.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lfaq-item">
							<summary>
								<span class="dnth-lfaq-q-left">
									<span class="dnth-lfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my site details saved on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'No. File assembly and copying happen locally inside your browser.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lfaq-item">
							<summary>
								<span class="dnth-lfaq-q-left">
									<span class="dnth-lfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help with WordPress SEO or custom web tools?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress setup, technical SEO support, or tailored browser utilities, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-lfaq-cta-box">
									<span class="dnth-lfaq-cta-text"><?php esc_html_e( 'Need WordPress SEO help or a custom web tool?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-lfaq-cta-btn">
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
			var modeBtns = document.querySelectorAll('.dnth-llms-mode-btn');
			var nameInput = document.getElementById('dnth-l-name');
			var urlInput = document.getElementById('dnth-l-url');
			var summaryInput = document.getElementById('dnth-l-summary');
			var sitemapInput = document.getElementById('dnth-l-sitemap');
			var policySelect = document.getElementById('dnth-l-policy');
			var linksInput = document.getElementById('dnth-l-links');
			var notesInput = document.getElementById('dnth-l-notes');
			var includeMetaCheck = document.getElementById('dnth-l-include-meta');
			var importWpBtn = document.getElementById('dnth-l-import-wp');

			var outTitle = document.getElementById('dnth-l-out-title');
			var outArea = document.getElementById('dnth-l-output');
			var copyBtn = document.getElementById('dnth-l-copy-btn');
			var copyLabel = document.getElementById('dnth-l-copy-label');
			var dlBtn = document.getElementById('dnth-l-dl-btn');
			var statsEl = document.getElementById('dnth-l-stats');
			var badgeEl = document.getElementById('dnth-l-badge');
			var faqDetails = document.querySelectorAll('#dnth-llms-faq details.dnth-lfaq-item');

			var wpItems = <?php echo wp_json_encode( $wp_content_items, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>;
			var mode = 'llms';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function sanitizeHttpUrl(rawUrl) {
				var val = String(rawUrl || '').trim();
				if (!val) return '';
				if (/^(javascript|data|vbscript):/i.test(val)) return '';
				return val;
			}

			function parseLinks(raw) {
				var out = [];
				var seen = {};
				String(raw || '').split(/\r?\n/).forEach(function(line) {
					var t = line.trim();
					if (!t) return;
					var parts = t.split('|').map(function(p) { return p.trim(); });
					var cleanUrl = sanitizeHttpUrl(parts[1] || '');
					if (cleanUrl && !seen[cleanUrl]) {
						seen[cleanUrl] = true;
						out.push({
							title: (parts[0] || cleanUrl).replace(/[\[\]]/g, ''),
							url: cleanUrl,
							note: parts[2] || ''
						});
					}
				});
				return out;
			}

			function getPolicyLabel(val) {
				if (val === 'disallow') return 'disallow';
				if (val === 'attribution') return 'allow-with-attribution';
				return 'allow';
			}

			function buildContent() {
				var name = (nameInput ? nameInput.value.trim() : '') || 'Website';
				var homeUrl = sanitizeHttpUrl(urlInput ? urlInput.value : '') || 'https://example.com/';
				var summary = (summaryInput ? summaryInput.value.trim() : '') || 'Website overview and resources.';
				var sitemap = sanitizeHttpUrl(sitemapInput ? sitemapInput.value : '');
				var policy = policySelect ? getPolicyLabel(policySelect.value) : 'allow';
				var notes = notesInput ? notesInput.value.trim() : '';
				var includeMeta = includeMetaCheck ? includeMetaCheck.checked : true;
				var links = parseLinks(linksInput ? linksInput.value : '');
				var normalizedRoot = homeUrl.replace(/\/+$/, '');

				if (mode === 'ai') {
					var aiLines = [
						'# ai.txt — AI Crawler & Assistant Guidance',
						'Site: ' + name,
						'URL: ' + homeUrl,
						'Policy: ' + policy,
						'LLMs-Index: ' + normalizedRoot + '/llms.txt'
					];
					if (sitemap) aiLines.push('Sitemap: ' + sitemap);
					if (notes) aiLines.push('Notes: ' + notes);
					return aiLines.join('\n');
				}

				var md = ['# ' + name, '', '> ' + summary];
				if (links.length) {
					md.push('', '## Key Pages');
					links.forEach(function(item) {
						var line = '- [' + item.title + '](' + item.url + ')';
						if (item.note) line += ': ' + item.note;
						md.push(line);
					});
				}
				if (sitemap) {
					md.push('', '## Sitemap', '- [XML Sitemap](' + sitemap + ')');
				}
				if (notes) {
					md.push('', '## Usage Context', notes);
				}
				if (mode === 'full') {
					md.push(
						'',
						'## Extended Site Profile',
						'- Primary Domain: ' + homeUrl,
						'- AI Crawler Policy: ' + policy
					);
					if (includeMeta) {
						md.push('- Generated Date: ' + new Date().toISOString().slice(0, 10));
					}
				}
				return md.join('\n');
			}

			function getFileName() {
				if (mode === 'full') return 'llms-full.txt';
				if (mode === 'ai') return 'ai.txt';
				return 'llms.txt';
			}

			function updateOutput() {
				var text = buildContent();
				var fname = getFileName();
				if (outArea) outArea.value = text;
				if (outTitle) outTitle.textContent = 'Generated ' + fname;
				if (badgeEl) badgeEl.textContent = fname;
				if (statsEl) {
					var lines = text ? text.split(/\r?\n/).length : 0;
					var words = text.trim() ? text.trim().split(/\s+/).length : 0;
					statsEl.textContent = lines + ' lines • ' + words + ' words • ' + text.length + ' chars';
				}
			}

			if (importWpBtn && linksInput && Array.isArray(wpItems) && wpItems.length) {
				importWpBtn.addEventListener('click', function() {
					var existing = linksInput.value.trim();
					var additions = [];
					wpItems.forEach(function(item) {
						var row = item.title + ' | ' + item.url + ' | ' + item.note;
						if (existing.indexOf(item.url) === -1) {
							additions.push(row);
						}
					});
					if (additions.length) {
						linksInput.value = existing ? (existing + '\n' + additions.join('\n')) : additions.join('\n');
						updateOutput();
					}
				});
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-lmode') || 'llms';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					updateOutput();
				});
			});

			[nameInput, urlInput, summaryInput, sitemapInput, policySelect, linksInput, notesInput, includeMetaCheck].forEach(function(el) {
				if (!el) return;
				var evt = (el.type === 'checkbox' || el.tagName === 'SELECT') ? 'change' : 'input';
				el.addEventListener(evt, updateOutput);
			});

			if (copyBtn && outArea) {
				copyBtn.addEventListener('click', function() {
					if (!outArea.value) return;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy File';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(outArea.value).then(done).catch(function() {
							outArea.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						outArea.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			if (dlBtn && outArea) {
				dlBtn.addEventListener('click', function() {
					if (!outArea.value) return;
					var blob = new Blob([outArea.value], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = getFileName();
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			updateOutput();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();