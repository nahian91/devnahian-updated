<?php
/**
 * Template Name: Tool - AI llms.txt & ai.txt Generator
 * Description: Client-side AI llms.txt, llms-full.txt, and ai.txt generator for ChatGPT, Claude, Perplexity, and AI crawlers with existing llms.txt parser/importer, live spec validator, token estimator, bot-level permissions, WordPress content importer, real-time usage counter, and SEO schema.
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

$contact_page_url  = home_url( '/contact/' );
$usage_count       = function_exists( 'devnahian_get_tool_usage_count' )
	? devnahian_get_tool_usage_count( $current_page_id )
	: absint( get_post_meta( $current_page_id, '_dnth_tool_usage_count', true ) );
$usage_endpoint    = esc_url_raw( rest_url( 'dnth/v1/tool-use' ) );

$site_name_default = trim( (string) get_bloginfo( 'name' ) );
if ( '' === $site_name_default ) {
	$site_name_default = wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ?: 'Website';
}

$site_tagline_def = trim( (string) get_bloginfo( 'description' ) );
if ( '' === $site_tagline_def ) {
	$site_tagline_def = 'Clear resources, guides, and tools structured for human readers and AI assistants.';
}

$site_home_default = home_url( '/' );
$site_sitemap_def  = home_url( '/wp-sitemap.xml' );

// Gather real published pages & posts for one-click import.
$wp_content_items = array();
$recent_query     = new WP_Query(
	array(
		'post_type'              => array( 'page', 'post' ),
		'post_status'            => 'publish',
		'posts_per_page'         => 15,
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
			'@type'               => 'WebApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'description'         => 'Free online AI llms.txt, llms-full.txt & ai.txt Generator. Build Lighthouse-compliant Markdown discovery files, parse existing llms.txt files, and configure granular AI crawler policies for ChatGPT, Claude, Perplexity, and Google-Extended locally in your browser.',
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
				'Generates spec-compliant llms.txt, llms-full.txt, and ai.txt files',
				'Parses and imports existing llms.txt Markdown files directly into editable form fields',
				'Real-time H1 header, summary blockquote, and Markdown link validator',
				'Granular bot controls for GPTBot, ClaudeBot, PerplexityBot, and Google-Extended',
				'Live LLM token count estimator and one-click WordPress content importer',
				'Instant copy, individual download, and multi-file export running locally in browser',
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
					'name'           => 'What is llms.txt and why do websites use it?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'llms.txt is a clean Markdown file placed at the root of a website to help large language models and AI search assistants discover key pages, documentation, and concise site context.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I edit or upgrade an existing llms.txt file with this tool?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Click Parse Existing llms.txt, paste your current file content, and the tool will automatically extract the H1 title, summary blockquote, Markdown links, and sitemap into the form fields.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What makes an llms.txt file pass Lighthouse and spec checks?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'A valid llms.txt file must use plain Markdown containing at least one H1 title (# Site Name), a concise summary blockquote (> Summary), and formatted Markdown links ([Title](URL)).',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Where should I upload llms.txt on a WordPress site?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Upload llms.txt to your domain root directory (such as public_html/llms.txt) or serve it dynamically at https://yourdomain.com/llms.txt with text/plain UTF-8 headers.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my site details saved on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. File generation, parsing, validation, token estimation, and copying run locally inside your browser with zero data stored on any server.',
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
		@media (max-width: 640px) { .dnth-llms-wrap { padding: 20px 0 68px; } }
		.dnth-llms-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-llms-card { padding: 16px; border-radius: 20px; } }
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
		.dnth-llms-pill.is-blue { background: #f0f9ff; border-color: #bae6fd; color: #0369a1; }
		.dnth-llms-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-llms-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-llms-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-llms-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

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
		@media (max-width: 640px) { .dnth-llms-modebar { padding: 12px; border-radius: 14px; } }
		.dnth-llms-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) { .dnth-llms-modes { width: auto; } }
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
		@media (max-width: 640px) { .dnth-llms-mode-btn { flex: 1 1 auto; padding: 8px 12px; } }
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
		.dnth-llms-toolbar-right {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-llms-parse-toggle {
			appearance: none;
			border: 1px solid #bae6fd;
			background: #f0f9ff;
			color: #0369a1;
			padding: 7px 13px;
			min-height: 36px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-llms-parse-toggle:hover {
			background: #0284c7;
			border-color: #0284c7;
			color: #ffffff;
		}
		.dnth-llms-reset-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #475569;
			padding: 7px 13px;
			min-height: 36px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-llms-reset-btn:hover {
			border-color: #dc2626;
			color: #b91c1c;
			background: #fef2f2;
		}

		/* Collapsible Import Existing llms.txt Drawer */
		.dnth-llms-import-drawer {
			display: none;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			border-radius: 16px;
			padding: 16px;
			margin-bottom: 20px;
			flex-direction: column;
			gap: 10px;
		}
		.dnth-llms-import-drawer.is-open {
			display: flex;
		}
		.dnth-llms-import-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-llms-import-head strong {
			font-size: 13.5px;
			color: #0f172a;
		}
		.dnth-llms-import-actions {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-llms-parse-apply {
			appearance: none;
			border: none;
			background: #0284c7;
			color: #ffffff;
			padding: 8px 14px;
			border-radius: 10px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-llms-parse-apply:hover {
			background: #0369a1;
		}

		/* Main Grid */
		.dnth-llms-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-llms-grid { grid-template-columns: 1fr; gap: 18px; } }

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
		@media (max-width: 640px) { .dnth-llms-form { padding: 15px; border-radius: 16px; gap: 13px; } }
		.dnth-lfield { display: flex; flex-direction: column; gap: 6px; min-width: 0; }
		.dnth-lfield-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; }
		.dnth-lfield label { font-size: 13px; font-weight: 800; color: #0f172a; }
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
		.dnth-linput, .dnth-lselect { height: 42px; padding: 0 12px; }
		.dnth-ltextarea {
			padding: 10px 12px;
			line-height: 1.55;
			resize: vertical;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
		}
		.dnth-linput:focus, .dnth-ltextarea:focus, .dnth-lselect:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-lrow-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 580px) { .dnth-lrow-2 { grid-template-columns: 1fr; } }

		/* Granular AI Bot Pills */
		.dnth-lbots-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 12px 14px;
			display: flex;
			flex-direction: column;
			gap: 9px;
		}
		.dnth-lbots-title { font-size: 12px; font-weight: 800; color: #334155; }
		.dnth-lbots-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; }
		@media (max-width: 480px) { .dnth-lbots-grid { grid-template-columns: 1fr; } }
		.dnth-lbot-chip {
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 12px;
			font-weight: 700;
			color: #0f172a;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			padding: 7px 10px;
			border-radius: 10px;
			cursor: pointer;
		}
		.dnth-lbot-chip input { accent-color: #0284c7; width: 15px; height: 15px; }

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
		.dnth-lcheck input { accent-color: #0284c7; width: 16px; height: 16px; margin-top: 2px; flex-shrink: 0; }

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
		@media (max-width: 640px) { .dnth-llms-out { padding: 15px; border-radius: 16px; } }
		.dnth-llms-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-llms-out-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-llms-btns { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-llms-btns { width: 100%; } }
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
		@media (max-width: 480px) { .dnth-llms-copy, .dnth-llms-dl { flex: 1 1 auto; justify-content: center; } }
		.dnth-llms-copy:hover { background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); }
		.dnth-llms-copy.is-copied { background: #15803d; }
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
		.dnth-llms-dl:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		/* Live Spec Compliance Bar */
		.dnth-llms-checks {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 8px 12px;
		}
		.dnth-lchk-pill {
			display: inline-flex;
			align-items: center;
			gap: 4px;
			padding: 3px 9px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 800;
			background: #dcfce7;
			color: #15803d;
			border: 1px solid #86efac;
		}
		.dnth-lchk-pill.is-warn {
			background: #fef3c7;
			color: #92400e;
			border-color: #fcd34d;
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
		@media (max-width: 640px) { .dnth-llms-code { min-height: 300px; padding: 13px; font-size: 12px; } }
		.dnth-llms-code:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }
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
		.dnth-llms-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-llms-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-llms-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-llms-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-llms-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-llms-seo-card p, .dnth-llms-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-llms-seo-card p { margin: 0 0 12px; }
		.dnth-llms-seo-card ol, .dnth-llms-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-llms-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-lfaq-list { display: flex; flex-direction: column; gap: 12px; }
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
		@media (max-width: 600px) { .dnth-lfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-lfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-lfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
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
		.dnth-lfaq-item[open] .dnth-lfaq-q-icon { background: #0284c7; color: #ffffff; }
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
		.dnth-lfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-lfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-lfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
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
		.dnth-lfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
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
		.dnth-lfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Generate Lighthouse-compliant llms.txt, llms-full.txt, and ai.txt files—or parse and upgrade an existing llms.txt—with live spec validation and token estimates.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-llms-wrap">
		<div class="dnth-container">
			<div class="dnth-llms-card">
				<div class="dnth-llms-topbar">
					<div class="dnth-llms-pills">
						<span class="dnth-llms-pill"><?php esc_html_e( 'AI Discovery & GEO', 'devnahian' ); ?></span>
						<span class="dnth-llms-pill is-blue"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-llms-pill is-green"><?php esc_html_e( 'Spec & Lighthouse Ready', 'devnahian' ); ?></span>
						<span class="dnth-llms-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-llms-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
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
					<div class="dnth-llms-toolbar-right">
						<button type="button" class="dnth-llms-parse-toggle" id="dnth-l-parse-toggle-btn">&#8645; <?php esc_html_e( 'Import Existing llms.txt', 'devnahian' ); ?></button>
						<button type="button" class="dnth-llms-reset-btn" id="dnth-l-reset-btn">&#8634; <?php esc_html_e( 'Reset Defaults', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Existing llms.txt Parser Drawer -->
				<div class="dnth-llms-import-drawer" id="dnth-l-import-drawer">
					<div class="dnth-llms-import-head">
						<strong><?php esc_html_e( 'Paste Existing llms.txt Markdown to Populate Form Fields', 'devnahian' ); ?></strong>
						<div class="dnth-llms-import-actions">
							<button type="button" class="dnth-llms-parse-apply" id="dnth-l-parse-apply-btn"><?php esc_html_e( 'Parse & Load into Form', 'devnahian' ); ?></button>
							<button type="button" class="dnth-llms-reset-btn" id="dnth-l-parse-close-btn"><?php esc_html_e( 'Close', 'devnahian' ); ?></button>
						</div>
					</div>
					<textarea id="dnth-l-parse-raw" class="dnth-ltextarea" rows="5" placeholder="# My Website&#10;&#10;> Concise description of the site.&#10;&#10;## Key Pages&#10;- [Docs](https://example.com/docs/): Main documentation"></textarea>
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
								<label for="dnth-l-policy"><?php esc_html_e( 'Default AI Crawler Policy', 'devnahian' ); ?></label>
								<select id="dnth-l-policy" class="dnth-lselect">
									<option value="allow" selected><?php esc_html_e( 'Allow AI Discovery & Indexing', 'devnahian' ); ?></option>
									<option value="attribution"><?php esc_html_e( 'Allow With Source Attribution', 'devnahian' ); ?></option>
									<option value="disallow"><?php esc_html_e( 'Disallow Automated AI Crawlers', 'devnahian' ); ?></option>
								</select>
							</div>
						</div>

						<div class="dnth-lbots-box">
							<span class="dnth-lbots-title"><?php esc_html_e( 'Allowed AI User-Agents (for ai.txt & Extended Profile):', 'devnahian' ); ?></span>
							<div class="dnth-lbots-grid">
								<label class="dnth-lbot-chip"><input type="checkbox" class="dnth-lbot-cb" value="GPTBot" checked /> <span>GPTBot (OpenAI)</span></label>
								<label class="dnth-lbot-chip"><input type="checkbox" class="dnth-lbot-cb" value="ClaudeBot" checked /> <span>ClaudeBot (Anthropic)</span></label>
								<label class="dnth-lbot-chip"><input type="checkbox" class="dnth-lbot-cb" value="PerplexityBot" checked /> <span>PerplexityBot</span></label>
								<label class="dnth-lbot-chip"><input type="checkbox" class="dnth-lbot-cb" value="Google-Extended" checked /> <span>Google-Extended</span></label>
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
							<textarea id="dnth-l-notes" class="dnth-ltextarea" rows="2"><?php echo esc_textarea( 'Prefer canonical URLs and factual summaries from primary documentation and published pages.' ); ?></textarea>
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
								<button type="button" class="dnth-llms-dl" id="dnth-l-dl-all-btn" title="<?php esc_attr_e( 'Download llms.txt, llms-full.txt, and ai.txt', 'devnahian' ); ?>"><?php esc_html_e( 'Download All (3)', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-llms-checks" id="dnth-l-checks" aria-label="<?php esc_attr_e( 'Specification compliance checks', 'devnahian' ); ?>">
							<span class="dnth-lchk-pill" id="dnth-chk-h1">&#10003; H1 Title</span>
							<span class="dnth-lchk-pill" id="dnth-chk-quote">&#10003; Summary Blockquote</span>
							<span class="dnth-lchk-pill" id="dnth-chk-links">&#10003; Markdown Links</span>
						</div>

						<textarea id="dnth-l-output" class="dnth-llms-code" aria-label="<?php esc_attr_e( 'Generated llms.txt content', 'devnahian' ); ?>"></textarea>

						<div class="dnth-llms-foot">
							<span id="dnth-l-stats">0 lines • 0 words • ~0 tokens</span>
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
							<li><strong><?php esc_html_e( 'Add Site Identity or Parse Existing File:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter your site name, URL, and concise summary—or click Import Existing llms.txt to load and edit an existing Markdown file.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'List Priority Pages & Verify Spec Checks:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Add key pages or import published WordPress links and confirm that H1 Title, Summary Blockquote, and Markdown Links checks are green.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Download & Upload to Root:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Save as llms.txt (or download all three files) and upload them to your site root directory.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-llms-seo-card">
						<h2><?php esc_html_e( 'Practical Tips for AI Readability', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Token Context Focused:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Aim for a concise llms.txt (~300–1,500 tokens) with your highest-value canonical URLs so LLMs parse it cleanly.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Include Required Markdown Structure:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Start with an H1 heading (# Site Name), follow with a blockquote (> Summary), and list links using [Title](URL) syntax.', 'devnahian' ); ?></li>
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
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I edit or upgrade an existing llms.txt file with this tool?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'Yes. Click Import Existing llms.txt, paste your existing file content, and click Parse & Load into Form to populate the site title, summary, Markdown links, and sitemap automatically.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lfaq-item">
							<summary>
								<span class="dnth-lfaq-q-left">
									<span class="dnth-lfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'What makes an llms.txt file pass Lighthouse and spec checks?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'A valid llms.txt file must be plain Markdown containing at least one H1 header (# Site Name), a concise summary blockquote (> Summary), and properly formatted Markdown links ([Title](URL)).', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'Upload it to your root folder (such as public_html/llms.txt) or serve it dynamically via WordPress rewrite rules so it loads at https://yourdomain.com/llms.txt.', 'devnahian' ); ?></p>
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

			var defaults = {
				name: <?php echo wp_json_encode( $site_name_default ); ?>,
				url: <?php echo wp_json_encode( $site_home_default ); ?>,
				summary: <?php echo wp_json_encode( $site_tagline_def ); ?>,
				sitemap: <?php echo wp_json_encode( $site_sitemap_def ); ?>,
				links: <?php echo wp_json_encode( implode( "\n", $default_links_lines ) ); ?>,
				notes: 'Prefer canonical URLs and factual summaries from primary documentation and published pages.'
			};

			var modeBtns = document.querySelectorAll('.dnth-llms-mode-btn');
			var resetBtn = document.getElementById('dnth-l-reset-btn');
			var parseToggleBtn = document.getElementById('dnth-l-parse-toggle-btn');
			var importDrawer = document.getElementById('dnth-l-import-drawer');
			var parseRawArea = document.getElementById('dnth-l-parse-raw');
			var parseApplyBtn = document.getElementById('dnth-l-parse-apply-btn');
			var parseCloseBtn = document.getElementById('dnth-l-parse-close-btn');

			var nameInput = document.getElementById('dnth-l-name');
			var urlInput = document.getElementById('dnth-l-url');
			var summaryInput = document.getElementById('dnth-l-summary');
			var sitemapInput = document.getElementById('dnth-l-sitemap');
			var policySelect = document.getElementById('dnth-l-policy');
			var botCheckboxes = document.querySelectorAll('.dnth-lbot-cb');
			var linksInput = document.getElementById('dnth-l-links');
			var notesInput = document.getElementById('dnth-l-notes');
			var includeMetaCheck = document.getElementById('dnth-l-include-meta');
			var importWpBtn = document.getElementById('dnth-l-import-wp');

			var outTitle = document.getElementById('dnth-l-out-title');
			var outArea = document.getElementById('dnth-l-output');
			var copyBtn = document.getElementById('dnth-l-copy-btn');
			var copyLabel = document.getElementById('dnth-l-copy-label');
			var dlBtn = document.getElementById('dnth-l-dl-btn');
			var dlAllBtn = document.getElementById('dnth-l-dl-all-btn');
			var statsEl = document.getElementById('dnth-l-stats');
			var badgeEl = document.getElementById('dnth-l-badge');

			var chkH1 = document.getElementById('dnth-chk-h1');
			var chkQuote = document.getElementById('dnth-chk-quote');
			var chkLinks = document.getElementById('dnth-chk-links');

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

			function parseExistingLlmsMarkdown(mdText) {
				var lines = String(mdText || '').split(/\r?\n/);
				var foundH1 = '';
				var foundQuote = '';
				var foundSitemap = '';
				var foundLinks = [];
				var firstLinkOrigin = '';

				lines.forEach(function(line) {
					var trimmed = line.trim();
					if (!trimmed) return;

					if (!foundH1 && /^#\s+(.+)$/.test(trimmed)) {
						foundH1 = trimmed.replace(/^#\s+/, '').trim();
						return;
					}
					if (!foundQuote && /^>\s+(.+)$/.test(trimmed)) {
						foundQuote = trimmed.replace(/^>\s+/, '').trim();
						return;
					}

					var linkMatch = trimmed.match(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)(?::\s*(.+))?/i);
					if (linkMatch) {
						var lTitle = linkMatch[1].trim();
						var lUrl = sanitizeHttpUrl(linkMatch[2].trim());
						var lNote = (linkMatch[3] || '').trim();

						if (lUrl) {
							if (!firstLinkOrigin) {
								try {
									firstLinkOrigin = new URL(lUrl).origin + '/';
								} catch (e) {}
							}
							if (/sitemap/i.test(lTitle) || /sitemap.*\.xml/i.test(lUrl)) {
								foundSitemap = lUrl;
							} else {
								foundLinks.push(lTitle + ' | ' + lUrl + (lNote ? ' | ' + lNote : ''));
							}
						}
					}
				});

				if (foundH1 && nameInput) nameInput.value = foundH1;
				if (firstLinkOrigin && urlInput) urlInput.value = firstLinkOrigin;
				if (foundQuote && summaryInput) summaryInput.value = foundQuote;
				if (foundSitemap && sitemapInput) sitemapInput.value = foundSitemap;
				if (foundLinks.length && linksInput) linksInput.value = foundLinks.join('\n');
			}

			if (parseToggleBtn && importDrawer) {
				parseToggleBtn.addEventListener('click', function() {
					importDrawer.classList.toggle('is-open');
					if (importDrawer.classList.contains('is-open') && parseRawArea) {
						parseRawArea.focus();
					}
				});
			}

			if (parseCloseBtn && importDrawer) {
				parseCloseBtn.addEventListener('click', function() {
					importDrawer.classList.remove('is-open');
				});
			}

			if (parseApplyBtn && parseRawArea) {
				parseApplyBtn.addEventListener('click', function() {
					if (!parseRawArea.value.trim()) return;
					parseExistingLlmsMarkdown(parseRawArea.value);
					if (importDrawer) importDrawer.classList.remove('is-open');
					updateOutput(true);
				});
			}

			function getPolicyLabel(val) {
				if (val === 'disallow') return 'disallow';
				if (val === 'attribution') return 'allow-with-attribution';
				return 'allow';
			}

			function getSelectedBots() {
				var allowed = [];
				var disallowed = [];
				botCheckboxes.forEach(function(cb) {
					if (cb.checked) allowed.push(cb.value);
					else disallowed.push(cb.value);
				});
				return { allowed: allowed, disallowed: disallowed };
			}

			function buildContentForMode(targetMode) {
				var name = (nameInput ? nameInput.value.trim() : '') || 'Website';
				var homeUrl = sanitizeHttpUrl(urlInput ? urlInput.value : '') || 'https://example.com/';
				var summary = (summaryInput ? summaryInput.value.trim() : '') || 'Website overview and resources.';
				var sitemap = sanitizeHttpUrl(sitemapInput ? sitemapInput.value : '');
				var policy = policySelect ? getPolicyLabel(policySelect.value) : 'allow';
				var bots = getSelectedBots();
				var notes = notesInput ? notesInput.value.trim() : '';
				var includeMeta = includeMetaCheck ? includeMetaCheck.checked : true;
				var links = parseLinks(linksInput ? linksInput.value : '');
				var normalizedRoot = homeUrl.replace(/\/+$/, '');

				if (targetMode === 'ai') {
					var aiLines = [
						'# ai.txt — AI Crawler & Assistant Guidance',
						'Site: ' + name,
						'URL: ' + homeUrl,
						'Default-Policy: ' + policy,
						'LLMs-Index: ' + normalizedRoot + '/llms.txt'
					];
					if (bots.allowed.length) aiLines.push('Allowed-Agents: ' + bots.allowed.join(', '));
					if (bots.disallowed.length) aiLines.push('Disallowed-Agents: ' + bots.disallowed.join(', '));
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
				if (targetMode === 'full') {
					md.push(
						'',
						'## Extended Site Profile',
						'- Primary Domain: ' + homeUrl,
						'- AI Crawler Policy: ' + policy
					);
					if (bots.allowed.length) md.push('- Preferred AI Agents: ' + bots.allowed.join(', '));
					if (includeMeta) md.push('- Generated Date: ' + new Date().toISOString().slice(0, 10));
				}
				return md.join('\n');
			}

			function getFileName(targetMode) {
				if (targetMode === 'full') return 'llms-full.txt';
				if (targetMode === 'ai') return 'ai.txt';
				return 'llms.txt';
			}

			function updateSpecChecks(text) {
				var hasH1 = /^#\s+\S+/m.test(text);
				var hasQuote = /^>\s+\S+/m.test(text);
				var hasLinks = /\[[^\]]+\]\(https?:\/\/[^\s)]+\)/i.test(text);

				if (chkH1) {
					chkH1.textContent = (hasH1 ? '✓ ' : '⚠ ') + 'H1 Title';
					chkH1.classList.toggle('is-warn', !hasH1);
				}
				if (chkQuote) {
					chkQuote.textContent = (hasQuote ? '✓ ' : '⚠ ') + 'Summary Blockquote';
					chkQuote.classList.toggle('is-warn', !hasQuote);
				}
				if (chkLinks) {
					chkLinks.textContent = (hasLinks ? '✓ ' : '⚠ ') + 'Markdown Links';
					chkLinks.classList.toggle('is-warn', !hasLinks);
				}
			}

			function updateOutput(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				var text = buildContentForMode(mode);
				var fname = getFileName(mode);
				if (outArea) outArea.value = text;
				if (outTitle) outTitle.textContent = 'Generated ' + fname;
				if (badgeEl) badgeEl.textContent = fname;
				updateSpecChecks(text);

				if (statsEl) {
					var lines = text ? text.split(/\r?\n/).length : 0;
					var words = text.trim() ? text.trim().split(/\s+/).length : 0;
					var estTokens = Math.max(1, Math.round(text.length / 4));
					statsEl.textContent = lines + ' lines • ' + words + ' words • ~' + estTokens.toLocaleString() + ' tokens';
				}
			}

			function triggerDownload(filename, content) {
				var blob = new Blob([content + '\n'], { type: 'text/plain;charset=utf-8' });
				var u = URL.createObjectURL(blob);
				var a = document.createElement('a');
				a.href = u;
				a.download = filename;
				document.body.appendChild(a);
				a.click();
				document.body.removeChild(a);
				URL.revokeObjectURL(u);
			}

			if (importWpBtn && linksInput && Array.isArray(wpItems) && wpItems.length) {
				importWpBtn.addEventListener('click', function() {
					var existing = linksInput.value.trim();
					var additions = [];
					wpItems.forEach(function(item) {
						var row = item.title + ' | ' + item.url + ' | ' + item.note;
						if (existing.indexOf(item.url) === -1) additions.push(row);
					});
					if (additions.length) {
						linksInput.value = existing ? (existing + '\n' + additions.join('\n')) : additions.join('\n');
						updateOutput(true);
					}
				});
			}

			if (resetBtn) {
				resetBtn.addEventListener('click', function() {
					if (nameInput) nameInput.value = defaults.name;
					if (urlInput) urlInput.value = defaults.url;
					if (summaryInput) summaryInput.value = defaults.summary;
					if (sitemapInput) sitemapInput.value = defaults.sitemap;
					if (policySelect) policySelect.value = 'allow';
					if (linksInput) linksInput.value = defaults.links;
					if (notesInput) notesInput.value = defaults.notes;
					if (includeMetaCheck) includeMetaCheck.checked = true;
					botCheckboxes.forEach(function(cb) { cb.checked = true; });
					updateOutput(true);
				});
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-lmode') || 'llms';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					updateOutput(true);
				});
			});

			[nameInput, urlInput, summaryInput, sitemapInput, policySelect, linksInput, notesInput, includeMetaCheck].forEach(function(el) {
				if (!el) return;
				var evt = (el.type === 'checkbox' || el.tagName === 'SELECT') ? 'change' : 'input';
				el.addEventListener(evt, function() { updateOutput(true); });
			});

			botCheckboxes.forEach(function(cb) {
				cb.addEventListener('change', function() { updateOutput(true); });
			});

			if (outArea) {
				outArea.addEventListener('input', function() {
					updateSpecChecks(outArea.value);
				});
			}

			if (copyBtn && outArea) {
				copyBtn.addEventListener('click', function() {
					if (!outArea.value) return;
					recordToolUsage();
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
					recordToolUsage();
					triggerDownload(getFileName(mode), outArea.value);
				});
			}

			if (dlAllBtn) {
				dlAllBtn.addEventListener('click', function() {
					recordToolUsage();
					['llms', 'full', 'ai'].forEach(function(m, idx) {
						setTimeout(function() {
							triggerDownload(getFileName(m), buildContentForMode(m));
						}, idx * 220);
					});
				});
			}

			updateOutput(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();