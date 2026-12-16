<?php
/**
 * Template Name: Tool - YouTube Thumbnail & Title CTR Checker
 * Description: Client-side YouTube thumbnail extractor, direct resolution downloader, Light/Dark & Desktop/Mobile feed previewer, title presets, local auto-save, and title CTR score analyzer with live usage counter and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'YouTube Thumbnail & Title CTR Checker', 'devnahian' );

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
			'description'         => 'Free online YouTube Thumbnail & Title CTR Checker. Extract and download YouTube thumbnail resolutions, test custom thumbnails in Light/Dark and Desktop/Mobile feed previews, and score title CTR structure locally in your browser.',
			'applicationCategory' => 'MultimediaApplication',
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
				'YouTube video ID and thumbnail resolution extractor with direct download',
				'Custom thumbnail upload and Light/Dark YouTube feed preview',
				'Desktop and Mobile feed layout simulator with custom channel name and duration',
				'Client-side title length, presets, local auto-save, and CTR hook analyzer',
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
					'name'           => 'How do I grab a YouTube video thumbnail with this tool?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Paste any standard YouTube link, youtu.be link, Shorts URL, or 11-character video ID into the input box and click Load Video to preview and download available thumbnail resolutions.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I test a custom thumbnail before uploading to YouTube?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Use the Custom Image button to preview your design alongside your draft title and CTR score before publishing.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What is a good video title length for YouTube click-through rate?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Titles around 40 to 65 characters tend to stay clear and readable across desktop and mobile feeds without getting cut off awkwardly.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does this CTR checker use real YouTube Studio channel analytics?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. It evaluates structural copy signals (length, clarity, numbers, hook words) and visual feed presentation in your browser, while actual impression CTR comes from YouTube Studio.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request a custom creator tool or WordPress web build?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, landing pages, or WordPress development support, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-yt-ctr-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(239, 68, 68, 0.07), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-yt-ctr-wrap { padding: 20px 0 68px; } }
		.dnth-yt-ctr-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-yt-ctr-card { padding: 16px; border-radius: 20px; } }
		.dnth-yt-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-yt-pill-row {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-yt-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #fef2f2;
			border: 1px solid #fecaca;
			color: #b91c1c;
			line-height: 1.2;
		}
		.dnth-yt-pill.is-blue {
			background: #f0f9ff;
			border-color: #bae6fd;
			color: #0369a1;
		}
		.dnth-yt-pill.is-usage {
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
		.dnth-yt-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Input Grid */
		.dnth-yt-input-grid {
			display: grid;
			grid-template-columns: 1.25fr 1fr;
			gap: 18px;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			margin-bottom: 24px;
		}
		@media (max-width: 900px) { .dnth-yt-input-grid { grid-template-columns: 1fr; padding: 15px; } }
		.dnth-yt-field {
			display: flex;
			flex-direction: column;
			gap: 8px;
			min-width: 0;
		}
		.dnth-yt-field label {
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-yt-url-row {
			display: flex;
			gap: 9px;
			flex-wrap: wrap;
		}
		.dnth-yt-title-meta-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-yt-preset-strip {
			display: flex;
			align-items: center;
			gap: 6px;
			flex-wrap: wrap;
		}
		.dnth-yt-pchip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 4px 10px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-yt-pchip:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-yt-mini-copy {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 5px 11px;
			border-radius: 8px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-yt-mini-copy:hover { border-color: #0284c7; color: #0284c7; }
		.dnth-yt-input {
			flex: 1;
			min-width: 170px;
			height: 40px;
			padding: 0 13px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13.5px;
			box-sizing: border-box;
		}
		.dnth-yt-input:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-yt-btn-dark {
			height: 40px;
			padding: 0 16px;
			border-radius: 11px;
			border: none;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			color: #ffffff;
			font-size: 13px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-yt-btn-dark:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); }
		.dnth-yt-btn-light {
			height: 40px;
			padding: 0 14px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-yt-btn-light:hover { border-color: #0284c7; color: #0284c7; background: #f0f9ff; }
		.dnth-yt-err {
			margin: 0;
			font-size: 12px;
			font-weight: 700;
			color: #dc2626;
			min-height: 16px;
		}

		/* Workspace Split: Feed Preview + CTR Score */
		.dnth-yt-workspace {
			display: grid;
			grid-template-columns: 1.25fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-yt-workspace { grid-template-columns: 1fr; gap: 18px; } }

		/* Feed Preview Card */
		.dnth-yt-preview-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			transition: background 0.2s ease, border-color 0.2s ease;
			min-width: 0;
		}
		.dnth-yt-preview-panel.is-dark-stage {
			background: #0f0f0f;
			border-color: #27272a;
		}
		.dnth-yt-preview-panel.is-dark-stage .dnth-yt-panel-head h2 { color: #f8fafc; }
		.dnth-yt-panel-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			margin-bottom: 14px;
		}
		.dnth-yt-panel-head h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-yt-toggles-wrap {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-yt-view-toggle {
			display: inline-flex;
			background: #e2e8f0;
			padding: 3px;
			border-radius: 10px;
			gap: 3px;
		}
		.dnth-yt-view-btn,
		.dnth-yt-theme-btn {
			appearance: none;
			border: none;
			background: transparent;
			color: #475569;
			padding: 5px 10px;
			border-radius: 8px;
			font-size: 11.8px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-yt-view-btn.is-active,
		.dnth-yt-theme-btn.is-active {
			background: #ffffff;
			color: #0f172a;
			box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
		}

		.dnth-yt-feed-card {
			max-width: 440px;
			margin: 0 auto;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			overflow: hidden;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
			transition: max-width 0.2s ease, background 0.2s ease, border-color 0.2s ease;
		}
		.dnth-yt-preview-panel.is-dark-stage .dnth-yt-feed-card {
			background: #18181b;
			border-color: #27272a;
		}
		.dnth-yt-feed-card.is-mobile { max-width: 340px; }
		.dnth-yt-thumb-box {
			position: relative;
			aspect-ratio: 16 / 9;
			background: #1e293b;
			overflow: hidden;
		}
		.dnth-yt-thumb-box img {
			display: block;
			width: 100%;
			height: 100%;
			object-fit: cover;
		}
		.dnth-yt-duration-badge {
			position: absolute;
			right: 8px;
			bottom: 8px;
			padding: 2px 7px;
			border-radius: 6px;
			background: rgba(15, 23, 42, 0.88);
			color: #ffffff;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11px;
			font-weight: 700;
		}
		.dnth-yt-feed-meta {
			display: flex;
			gap: 12px;
			padding: 14px 16px 16px;
			align-items: flex-start;
		}
		.dnth-yt-avatar {
			width: 36px;
			height: 36px;
			border-radius: 999px;
			background: #e0f2fe;
			color: #0369a1;
			font-size: 13px;
			font-weight: 800;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-yt-feed-title {
			margin: 0 0 5px;
			font-size: 15px;
			font-weight: 800;
			line-height: 1.38;
			color: #0f172a;
			word-break: break-word;
		}
		.dnth-yt-preview-panel.is-dark-stage .dnth-yt-feed-title { color: #f8fafc; }
		.dnth-yt-feed-sub {
			margin: 0;
			font-size: 12px;
			font-weight: 600;
			color: #64748b;
		}
		.dnth-yt-preview-panel.is-dark-stage .dnth-yt-feed-sub { color: #a1a1aa; }

		/* Custom Channel & Duration Strip */
		.dnth-yt-meta-edit {
			display: grid;
			grid-template-columns: 1fr 110px;
			gap: 10px;
			margin-top: 14px;
		}
		@media (max-width: 480px) { .dnth-yt-meta-edit { grid-template-columns: 1fr; } }
		.dnth-yt-small-input {
			height: 36px;
			padding: 0 11px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 600;
			width: 100%;
			box-sizing: border-box;
		}

		/* Resolution Downloads */
		.dnth-yt-res-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 10px;
			margin-top: 14px;
		}
		@media (max-width: 480px) { .dnth-yt-res-grid { grid-template-columns: 1fr; } }
		.dnth-yt-res-link {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			padding: 9px 12px;
			border-radius: 11px;
			border: 1px solid #e2e8f0;
			background: #ffffff;
			color: #0f172a;
			text-decoration: none;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: border-color 0.15s ease, color 0.15s ease;
		}
		.dnth-yt-res-link:hover { border-color: #0284c7; color: #0284c7; }
		.dnth-yt-res-link span.is-dim {
			color: #64748b;
			font-weight: 600;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* CTR Score Analyzer Panel */
		.dnth-yt-score-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			min-width: 0;
		}
		.dnth-yt-score-hero {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 16px 18px;
			margin-bottom: 14px;
		}
		.dnth-yt-score-num {
			font-size: 30px;
			font-weight: 900;
			line-height: 1;
			color: #0284c7;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-yt-score-verdict {
			margin: 5px 0 0;
			font-size: 13px;
			font-weight: 700;
			color: #334155;
		}
		.dnth-yt-meter {
			width: 100%;
			height: 9px;
			border-radius: 999px;
			background: #e2e8f0;
			overflow: hidden;
			margin-bottom: 14px;
		}
		.dnth-yt-meter-fill {
			height: 100%;
			width: 65%;
			border-radius: 999px;
			background: #0284c7;
			transition: width 0.2s ease, background 0.2s ease;
		}
		.dnth-yt-checks {
			list-style: none;
			margin: 0 0 14px;
			padding: 0;
			display: flex;
			flex-direction: column;
			gap: 8px;
		}
		.dnth-yt-check-item {
			display: flex;
			align-items: flex-start;
			gap: 8px;
			font-size: 13px;
			line-height: 1.5;
			color: #334155;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 10px;
			padding: 9px 12px;
		}
		.dnth-yt-check-tag {
			font-weight: 800;
			font-size: 11px;
			padding: 2px 7px;
			border-radius: 999px;
			flex-shrink: 0;
		}
		.dnth-yt-check-tag.is-pass { background: #dcfce7; color: #15803d; }
		.dnth-yt-check-tag.is-tip { background: #fef3c7; color: #92400e; }
		.dnth-yt-disclaimer {
			margin: 0;
			font-size: 12px;
			line-height: 1.55;
			color: #64748b;
		}

		/* SEO Section Below Tool */
		.dnth-yt-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-yt-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-yt-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-yt-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-yt-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-yt-seo-card p, .dnth-yt-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-yt-seo-card p { margin: 0 0 12px; }
		.dnth-yt-seo-card ol, .dnth-yt-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-yt-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-yt-faq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-yt-faq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-yt-faq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-yt-faq-item summary {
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
		@media (max-width: 600px) { .dnth-yt-faq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-yt-faq-item summary::-webkit-details-marker { display: none; }
		.dnth-yt-faq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-yt-faq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #fef2f2;
			color: #b91c1c;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-yt-faq-item[open] .dnth-yt-faq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-yt-faq-chevron {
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
		.dnth-yt-faq-item[open] .dnth-yt-faq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-yt-faq-answer { padding: 0 18px 16px 59px; }
		@media (max-width: 600px) { .dnth-yt-faq-answer { padding: 0 15px 15px 15px; } }
		.dnth-yt-faq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-yt-faq-cta-box {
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
		.dnth-yt-faq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-yt-faq-cta-btn {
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
		.dnth-yt-faq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Preview YouTube thumbnails in Light & Dark feed modes, download HD resolutions directly, and check title structure for stronger click-through appeal.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-yt-ctr-wrap">
		<div class="dnth-container">
			<div class="dnth-yt-ctr-card">
				<div class="dnth-yt-topbar">
					<div class="dnth-yt-pill-row">
						<span class="dnth-yt-pill"><?php esc_html_e( 'Thumbnail & CTR Studio Pro', 'devnahian' ); ?></span>
						<span class="dnth-yt-pill is-blue"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-yt-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-yt-note"><?php esc_html_e( 'YouTube URLs, Shorts, IDs, Custom Artwork & CTR Score', 'devnahian' ); ?></span>
				</div>

				<!-- Inputs -->
				<div class="dnth-yt-input-grid">
					<div class="dnth-yt-field">
						<label for="dnth-yt-url-input"><?php esc_html_e( 'YouTube Video URL or ID', 'devnahian' ); ?></label>
						<div class="dnth-yt-url-row">
							<input
								type="text"
								id="dnth-yt-url-input"
								class="dnth-yt-input"
								placeholder="<?php esc_attr_e( 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'devnahian' ); ?>"
							/>
							<button type="button" id="dnth-yt-load-btn" class="dnth-yt-btn-dark"><?php esc_html_e( 'Load Video', 'devnahian' ); ?></button>
							<button type="button" id="dnth-yt-upload-btn" class="dnth-yt-btn-light"><?php esc_html_e( 'Custom Image', 'devnahian' ); ?></button>
							<input type="file" id="dnth-yt-file-input" accept="image/png,image/jpeg,image/jpg,image/webp" hidden />
						</div>
						<p class="dnth-yt-err" id="dnth-yt-err"></p>
					</div>

					<div class="dnth-yt-field">
						<label for="dnth-yt-title-input"><?php esc_html_e( 'Video Title to Test CTR & Hook', 'devnahian' ); ?></label>
						<input
							type="text"
							id="dnth-yt-title-input"
							class="dnth-yt-input"
							value="<?php esc_attr_e( '7 WordPress Speed Fixes That Cut Page Load Time in Half', 'devnahian' ); ?>"
							placeholder="<?php esc_attr_e( 'Enter your draft or existing video title...', 'devnahian' ); ?>"
						/>
						<div class="dnth-yt-title-meta-row">
							<div class="dnth-yt-preset-strip">
								<button type="button" class="dnth-yt-pchip" data-tpreset="speed">Speed List</button>
								<button type="button" class="dnth-yt-pchip" data-tpreset="compare">Comparison</button>
								<button type="button" class="dnth-yt-pchip" data-tpreset="mistakes">Mistakes</button>
							</div>
							<div style="display:flex;align-items:center;gap:8px;">
								<span class="dnth-yt-note" id="dnth-yt-char-count">0 chars</span>
								<button type="button" class="dnth-yt-mini-copy" id="dnth-yt-copy-title">
									<span id="dnth-yt-copy-title-label"><?php esc_html_e( 'Copy Title', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-yt-workspace">
					<!-- Feed Preview + Resolution Links -->
					<div class="dnth-yt-preview-panel" id="dnth-yt-preview-panel">
						<div class="dnth-yt-panel-head">
							<h2><?php esc_html_e( 'Feed Card Preview', 'devnahian' ); ?></h2>
							<div class="dnth-yt-toggles-wrap">
								<div class="dnth-yt-view-toggle" role="group" aria-label="<?php esc_attr_e( 'Feed theme mode', 'devnahian' ); ?>">
									<button type="button" class="dnth-yt-theme-btn is-active" data-feedtheme="light"><?php esc_html_e( 'Light', 'devnahian' ); ?></button>
									<button type="button" class="dnth-yt-theme-btn" data-feedtheme="dark"><?php esc_html_e( 'Dark', 'devnahian' ); ?></button>
								</div>
								<div class="dnth-yt-view-toggle" role="group" aria-label="<?php esc_attr_e( 'Preview layout mode', 'devnahian' ); ?>">
									<button type="button" class="dnth-yt-view-btn is-active" data-mode="desktop"><?php esc_html_e( 'Desktop', 'devnahian' ); ?></button>
									<button type="button" class="dnth-yt-view-btn" data-mode="mobile"><?php esc_html_e( 'Mobile', 'devnahian' ); ?></button>
								</div>
							</div>
						</div>

						<div class="dnth-yt-feed-card" id="dnth-yt-feed-card">
							<div class="dnth-yt-thumb-box">
								<img id="dnth-yt-preview-img" src="https://img.youtube.com/vi/dQw4w9WgXcQ/hqdefault.jpg" alt="<?php esc_attr_e( 'YouTube thumbnail preview', 'devnahian' ); ?>" />
								<span class="dnth-yt-duration-badge" id="dnth-yt-dur-badge">12:40</span>
							</div>
							<div class="dnth-yt-feed-meta">
								<span class="dnth-yt-avatar" id="dnth-yt-avatar" aria-hidden="true">DN</span>
								<div>
									<h3 class="dnth-yt-feed-title" id="dnth-yt-feed-title">7 WordPress Speed Fixes That Cut Page Load Time in Half</h3>
									<p class="dnth-yt-feed-sub" id="dnth-yt-feed-sub"><?php esc_html_e( 'DevNahian • 14K views • 3 days ago', 'devnahian' ); ?></p>
								</div>
							</div>
						</div>

						<div class="dnth-yt-meta-edit">
							<input type="text" id="dnth-yt-channel-input" class="dnth-yt-small-input" value="DevNahian" placeholder="<?php esc_attr_e( 'Channel Name', 'devnahian' ); ?>" aria-label="<?php esc_attr_e( 'Channel Name', 'devnahian' ); ?>" />
							<input type="text" id="dnth-yt-dur-input" class="dnth-yt-small-input" value="12:40" placeholder="12:40" aria-label="<?php esc_attr_e( 'Video Duration', 'devnahian' ); ?>" />
						</div>

						<div class="dnth-yt-res-grid" id="dnth-yt-res-grid">
							<button type="button" class="dnth-yt-res-link js-dl-thumb" data-res="maxresdefault">
								<span>Download MaxRes HD</span>
								<span class="is-dim">1280&times;720</span>
							</button>
							<button type="button" class="dnth-yt-res-link js-dl-thumb" data-res="sddefault">
								<span>Download Standard</span>
								<span class="is-dim">640&times;480</span>
							</button>
							<button type="button" class="dnth-yt-res-link js-dl-thumb" data-res="hqdefault">
								<span>Download High Quality</span>
								<span class="is-dim">480&times;360</span>
							</button>
							<button type="button" class="dnth-yt-res-link js-dl-thumb" data-res="mqdefault">
								<span>Download Medium</span>
								<span class="is-dim">320&times;180</span>
							</button>
						</div>
					</div>

					<!-- Title CTR Heuristic Checker -->
					<div class="dnth-yt-score-panel">
						<div class="dnth-yt-panel-head">
							<h2><?php esc_html_e( 'Title CTR Heuristic Score', 'devnahian' ); ?></h2>
						</div>

						<div class="dnth-yt-score-hero">
							<div>
								<div class="dnth-yt-score-num" id="dnth-yt-score-num">0 / 100</div>
								<p class="dnth-yt-score-verdict" id="dnth-yt-score-verdict"><?php esc_html_e( 'Analyzing title...', 'devnahian' ); ?></p>
							</div>
						</div>

						<div class="dnth-yt-meter">
							<div class="dnth-yt-meter-fill" id="dnth-yt-meter-fill"></div>
						</div>

						<ul class="dnth-yt-checks" id="dnth-yt-checks"></ul>

						<p class="dnth-yt-disclaimer">
							<?php esc_html_e( 'Note: This score evaluates title structure and clarity in your browser. Real impression click-through rate depends on your audience, niche, and thumbnail contrast.', 'devnahian' ); ?>
						</p>
					</div>
				</div>
			</div>

			<!-- SEO & Creator Guide -->
			<div class="dnth-yt-seo">
				<div class="dnth-yt-seo-grid">
					<div class="dnth-yt-seo-card">
						<h2><?php esc_html_e( 'How to Use This Thumbnail & Title Checker', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste a Link or Upload Artwork:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter a YouTube URL or video ID to download existing thumbnail sizes, or upload a custom thumbnail image to test before publishing.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Refine Your Title or Pick a Preset:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Type your video title or try a preset to watch the live feed card and CTR checklist update immediately.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Desktop, Mobile & Dark Mode:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Switch between Light/Dark and Desktop/Mobile preview modes to make sure text and focal subjects pop on every screen.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-yt-seo-card">
						<h2><?php esc_html_e( 'Tips for Higher Click-Through Rate (CTR)', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Avoid Repeating the Thumbnail Word-for-Word:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Let the thumbnail carry visual curiosity or a short focal phrase while the title adds clear context.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Titles Focused:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Aim for clear, specific phrasing around 40–65 characters so viewers grasp the value right away.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Watch the Bottom-Right Timestamp:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Keep key faces or text out of the bottom-right corner where YouTube overlays the video duration badge.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-yt-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-yt-faq-list" id="dnth-yt-faq">
						<details class="dnth-yt-faq-item" open>
							<summary>
								<span class="dnth-yt-faq-q-left">
									<span class="dnth-yt-faq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I grab a YouTube video thumbnail with this tool?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-yt-faq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-yt-faq-answer">
								<p><?php esc_html_e( 'Paste any standard YouTube link, youtu.be link, Shorts URL, or 11-character video ID into the input box and click Load Video to preview and download available thumbnail resolutions.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-yt-faq-item">
							<summary>
								<span class="dnth-yt-faq-q-left">
									<span class="dnth-yt-faq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I test a custom thumbnail before uploading to YouTube?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-yt-faq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-yt-faq-answer">
								<p><?php esc_html_e( 'Yes. Click Custom Image to load a local PNG, JPG, or WebP file and preview it alongside your title in both desktop and mobile card sizes.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-yt-faq-item">
							<summary>
								<span class="dnth-yt-faq-q-left">
									<span class="dnth-yt-faq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
									</span>
									<span><?php esc_html_e( 'What is a good video title length for YouTube click-through rate?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-yt-faq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-yt-faq-answer">
								<p><?php esc_html_e( 'Titles around 40 to 65 characters tend to stay clear and readable across desktop and mobile feeds without getting cut off awkwardly.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-yt-faq-item">
							<summary>
								<span class="dnth-yt-faq-q-left">
									<span class="dnth-yt-faq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Does this CTR checker use real YouTube Studio channel analytics?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-yt-faq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-yt-faq-answer">
								<p><?php esc_html_e( 'No. It evaluates structural copy signals and visual feed presentation in your browser without connecting to external APIs or uploading your files.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-yt-faq-item">
							<summary>
								<span class="dnth-yt-faq-q-left">
									<span class="dnth-yt-faq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request a custom creator tool or WordPress web build?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-yt-faq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-yt-faq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, landing pages, or WordPress development support, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-yt-faq-cta-box">
									<span class="dnth-yt-faq-cta-text"><?php esc_html_e( 'Need custom creator tools, landing pages, or WordPress support?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-yt-faq-cta-btn">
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

			var urlInput = document.getElementById('dnth-yt-url-input');
			var loadBtn = document.getElementById('dnth-yt-load-btn');
			var uploadBtn = document.getElementById('dnth-yt-upload-btn');
			var fileInput = document.getElementById('dnth-yt-file-input');
			var errEl = document.getElementById('dnth-yt-err');

			var titleInput = document.getElementById('dnth-yt-title-input');
			var presetChips = document.querySelectorAll('.dnth-yt-pchip');
			var charCountEl = document.getElementById('dnth-yt-char-count');
			var copyTitleBtn = document.getElementById('dnth-yt-copy-title');
			var copyTitleLabel = document.getElementById('dnth-yt-copy-title-label');

			var previewPanel = document.getElementById('dnth-yt-preview-panel');
			var feedCard = document.getElementById('dnth-yt-feed-card');
			var previewImg = document.getElementById('dnth-yt-preview-img');
			var feedTitle = document.getElementById('dnth-yt-feed-title');
			var feedSub = document.getElementById('dnth-yt-feed-sub');
			var avatarEl = document.getElementById('dnth-yt-avatar');
			var durBadge = document.getElementById('dnth-yt-dur-badge');
			var channelInput = document.getElementById('dnth-yt-channel-input');
			var durInput = document.getElementById('dnth-yt-dur-input');

			var viewBtns = document.querySelectorAll('.dnth-yt-view-btn');
			var themeBtns = document.querySelectorAll('.dnth-yt-theme-btn');
			var dlThumbBtns = document.querySelectorAll('.js-dl-thumb');
			var faqDetails = document.querySelectorAll('#dnth-yt-faq details.dnth-yt-faq-item');

			var scoreNumEl = document.getElementById('dnth-yt-score-num');
			var verdictEl = document.getElementById('dnth-yt-score-verdict');
			var meterFill = document.getElementById('dnth-yt-meter-fill');
			var checksList = document.getElementById('dnth-yt-checks');

			var currentVideoId = 'dQw4w9WgXcQ';
			var customBlobUrl = '';
			var draftKey = 'dnth_yt_ctr_studio_v1';

			var titlePresets = {
				speed: '7 WordPress Speed Fixes That Cut Page Load Time in Half',
				compare: 'REST API vs AJAX in WordPress: Which Is Faster for Tools?',
				mistakes: '5 Common WordPress Mistakes That Slow Down Your Site'
			};

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function saveLocalDraft() {
				try {
					localStorage.setItem(draftKey, JSON.stringify({
						title: titleInput ? titleInput.value : '',
						channel: channelInput ? channelInput.value : 'DevNahian',
						dur: durInput ? durInput.value : '12:40'
					}));
				} catch (e) {}
			}

			function loadLocalDraft() {
				try {
					var raw = localStorage.getItem(draftKey);
					if (!raw) return;
					var d = JSON.parse(raw);
					if (!d || typeof d !== 'object') return;
					if (titleInput && typeof d.title === 'string') titleInput.value = d.title;
					if (channelInput && typeof d.channel === 'string') channelInput.value = d.channel;
					if (durInput && typeof d.dur === 'string') durInput.value = d.dur;
				} catch (e) {}
			}

			function extractVideoId(raw) {
				var str = String(raw || '').trim();
				if (!str) return '';
				if (/^[a-zA-Z0-9_-]{11}$/.test(str)) return str;
				var match = str.match(/(?:v=|\/v\/|\/embed\/|youtu\.be\/|\/shorts\/|\/live\/)([a-zA-Z0-9_-]{11})/);
				return match ? match[1] : '';
			}

			function setThumbnailsForId(vid) {
				currentVideoId = vid;
				if (customBlobUrl) {
					URL.revokeObjectURL(customBlobUrl);
					customBlobUrl = '';
				}
				var maxUrl = 'https://img.youtube.com/vi/' + vid + '/maxresdefault.jpg';
				var hqUrl = 'https://img.youtube.com/vi/' + vid + '/hqdefault.jpg';

				previewImg.src = hqUrl;
				var highProbe = new Image();
				highProbe.onload = function() {
					if (highProbe.naturalWidth > 120) {
						previewImg.src = maxUrl;
					}
				};
				highProbe.src = maxUrl;
			}

			dlThumbBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var resKey = btn.getAttribute('data-res') || 'hqdefault';
					var targetUrl = customBlobUrl ? customBlobUrl : ('https://img.youtube.com/vi/' + currentVideoId + '/' + resKey + '.jpg');
					recordToolUsage();

					fetch(targetUrl)
						.then(function(r) { return r.blob(); })
						.then(function(blob) {
							var bUrl = URL.createObjectURL(blob);
							var a = document.createElement('a');
							a.href = bUrl;
							a.download = 'youtube-thumbnail-' + currentVideoId + '-' + resKey + '.jpg';
							document.body.appendChild(a);
							a.click();
							document.body.removeChild(a);
							setTimeout(function() { URL.revokeObjectURL(bUrl); }, 1500);
						})
						.catch(function() {
							window.open(targetUrl, '_blank', 'noopener,noreferrer');
						});
				});
			});

			function syncChannelMeta(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				var ch = (channelInput ? channelInput.value.trim() : '') || 'Your Channel';
				var dur = (durInput ? durInput.value.trim() : '') || '12:40';
				if (feedSub) feedSub.textContent = ch + ' • 14K views • 3 days ago';
				if (durBadge) durBadge.textContent = dur;
				if (avatarEl) {
					var initials = ch.split(/\s+/).map(function(w) { return w[0] || ''; }).join('').toUpperCase().slice(0, 2);
					avatarEl.textContent = initials || 'YT';
				}
				saveLocalDraft();
			}

			function evaluateTitle(rawTitle, isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				var t = String(rawTitle || '').trim();
				if (feedTitle) feedTitle.textContent = t || 'Untitled Video';
				if (charCountEl) charCountEl.textContent = t.length + ' chars';

				if (!t) {
					if (scoreNumEl) scoreNumEl.textContent = '0 / 100';
					if (verdictEl) verdictEl.textContent = 'Enter a title to check CTR factors';
					if (meterFill) meterFill.style.width = '0%';
					if (checksList) checksList.innerHTML = '<li class="dnth-yt-check-item"><span class="dnth-yt-check-tag is-tip">Tip</span><span>Add a clear, specific video title above.</span></li>';
					saveLocalDraft();
					return;
				}

				var score = 45;
				var checks = [];

				if (t.length >= 35 && t.length <= 68) {
					score += 20;
					checks.push({ pass: true, text: 'Ideal length (' + t.length + ' chars) for readability without heavy truncation.' });
				} else if (t.length < 35) {
					score += 8;
					checks.push({ pass: false, text: 'Short title (' + t.length + ' chars) — consider adding specific context or outcome.' });
				} else {
					score += 6;
					checks.push({ pass: false, text: 'Long title (' + t.length + ' chars) — may get trimmed on smaller screens.' });
				}

				if (/\d+/.test(t)) {
					score += 12;
					checks.push({ pass: true, text: 'Includes a number or list count, which often sets clear expectations.' });
				} else {
					checks.push({ pass: false, text: 'No number detected — concrete counts or metrics can help set expectations.' });
				}

				if (/\b(how|why|guide|fix|mistake|secret|best|vs|tips|tutorial|step|faster|easy|free|2026)\b/i.test(t)) {
					score += 13;
					checks.push({ pass: true, text: 'Uses action or curiosity framing that clarifies viewer value.' });
				} else {
					checks.push({ pass: false, text: 'Consider adding a clear action verb or outcome phrase (e.g., how, guide, tips).' });
				}

				var upperWords = t.split(/\s+/).filter(function(w) {
					return w.length > 2 && w === w.toUpperCase() && /[A-Z]/.test(w);
				});
				if (upperWords.length <= 2) {
					score += 10;
					checks.push({ pass: true, text: 'Balanced capitalization avoids ALL-CAPS fatigue.' });
				} else {
					checks.push({ pass: false, text: 'Multiple ALL-CAPS words detected — keep emphasis selective.' });
				}

				score = Math.max(0, Math.min(100, score));
				if (scoreNumEl) scoreNumEl.textContent = score + ' / 100';
				if (meterFill) meterFill.style.width = score + '%';

				if (score >= 80) {
					if (verdictEl) verdictEl.textContent = 'Strong CTR structure';
					if (meterFill) meterFill.style.background = '#16a34a';
				} else if (score >= 60) {
					if (verdictEl) verdictEl.textContent = 'Solid start — room to sharpen';
					if (meterFill) meterFill.style.background = '#0284c7';
				} else {
					if (verdictEl) verdictEl.textContent = 'Needs tighter focus or hook';
					if (meterFill) meterFill.style.background = '#d97706';
				}

				if (checksList) {
					checksList.innerHTML = checks.map(function(c) {
						var cls = c.pass ? 'is-pass' : 'is-tip';
						var lbl = c.pass ? 'Good' : 'Tip';
						return '<li class="dnth-yt-check-item"><span class="dnth-yt-check-tag ' + cls + '">' + lbl + '</span><span>' + c.text.replace(/</g, '&lt;') + '</span></li>';
					}).join('');
				}

				saveLocalDraft();
			}

			loadLocalDraft();

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var pr = titlePresets[chip.getAttribute('data-tpreset') || 'speed'];
					if (pr && titleInput) {
						titleInput.value = pr;
						evaluateTitle(titleInput.value, true);
					}
				});
			});

			if (loadBtn && urlInput) {
				loadBtn.addEventListener('click', function() {
					if (errEl) errEl.textContent = '';
					var vid = extractVideoId(urlInput.value);
					if (!vid) {
						if (errEl) errEl.textContent = 'Please enter a valid YouTube URL or 11-character video ID.';
						return;
					}
					recordToolUsage();
					setThumbnailsForId(vid);
				});

				urlInput.addEventListener('keydown', function(e) {
					if (e.key === 'Enter') {
						e.preventDefault();
						loadBtn.click();
					}
				});
			}

			if (uploadBtn && fileInput) {
				uploadBtn.addEventListener('click', function() { fileInput.click(); });
				fileInput.addEventListener('change', function() {
					var file = fileInput.files && fileInput.files[0];
					if (!file) return;
					if (customBlobUrl) URL.revokeObjectURL(customBlobUrl);
					customBlobUrl = URL.createObjectURL(file);
					if (previewImg) previewImg.src = customBlobUrl;
					if (errEl) errEl.textContent = '';
					recordToolUsage();
					fileInput.value = '';
				});
			}

			if (copyTitleBtn && titleInput) {
				copyTitleBtn.addEventListener('click', function() {
					var t = titleInput.value.trim();
					if (!t) return;
					recordToolUsage();
					var onDone = function() {
						if (copyTitleLabel) copyTitleLabel.textContent = 'Copied!';
						setTimeout(function() {
							if (copyTitleLabel) copyTitleLabel.textContent = 'Copy Title';
						}, 1400);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(t).then(onDone).catch(function() {
							titleInput.select();
							try { document.execCommand('copy'); } catch (e) {}
							onDone();
						});
					} else {
						titleInput.select();
						try { document.execCommand('copy'); } catch (e) {}
						onDone();
					}
				});
			}

			if (channelInput) channelInput.addEventListener('input', function() { syncChannelMeta(true); });
			if (durInput) durInput.addEventListener('input', function() { syncChannelMeta(true); });

			if (titleInput) {
				titleInput.addEventListener('input', function() { evaluateTitle(titleInput.value, true); });
				evaluateTitle(titleInput.value, false);
			}

			viewBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					viewBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					var mode = btn.getAttribute('data-mode');
					if (feedCard) feedCard.classList.toggle('is-mobile', mode === 'mobile');
				});
			});

			themeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					themeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					var theme = btn.getAttribute('data-feedtheme');
					if (previewPanel) previewPanel.classList.toggle('is-dark-stage', theme === 'dark');
				});
			});

			syncChannelMeta(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();