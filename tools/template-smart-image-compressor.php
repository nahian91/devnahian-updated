<?php
/**
 * Template Name: Tool - TinyPNG & TinyJPG Smart Image Compressor
 * Description: Client-side TinyPNG & TinyJPG style smart image compressor with alpha-preserving PNG color quantization, smart JPEG/WebP compression, optional max-width resize, local settings auto-save, Before/After comparison modal, Ctrl+V paste, single-file ZIP export, live usage counter, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'TinyPNG & TinyJPG Smart Image Compressor', 'devnahian' );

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
			'description'         => 'Free online TinyPNG & TinyJPG Smart Image Compressor. Shrink PNG, JPEG, and WebP images locally in your browser with alpha-preserving palette reduction, optional max-width resize, Before/After preview, and single-file ZIP export.',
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
				'Smart PNG color quantization preserving alpha transparency',
				'Smart JPEG and WebP lossy-balanced compression with optional max-width scaling',
				'Before and After visual comparison modal and local settings auto-save',
				'Single-file ZIP archive export in browser with zero server upload',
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
					'name'           => 'How does this tool shrink PNG files without uploading them?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'In Smart PNG mode, it groups similar RGB colors into a compact palette while preserving full alpha transparency directly inside your browser using HTML5 Canvas.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my PNG or JPEG images uploaded to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Every image is processed locally in your browser with zero server upload or external storage.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'When should I choose Smart PNG vs. Smart JPEG or WebP?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Use Smart PNG for UI graphics, icons, screenshots, and transparent images; use JPEG or WebP when optimizing photographs or heavy web assets.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Will compressing a photo distort its dimensions or aspect ratio?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Original dimensions are kept by default, and any optional max-width limit scales height proportionally.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom WordPress image optimization or tailored tools?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need WordPress performance optimization, custom media pipelines, or bespoke browser tools, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-tiny-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(16, 185, 129, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-tiny-wrap { padding: 20px 0 68px; } }
		.dnth-tiny-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-tiny-card { padding: 16px; border-radius: 20px; } }
		.dnth-tiny-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-tiny-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-tiny-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #ecfdf5;
			border: 1px solid #a7f3d0;
			color: #047857;
			line-height: 1.2;
		}
		.dnth-tiny-pill.is-blue {
			background: #f0f9ff;
			border-color: #bae6fd;
			color: #0369a1;
		}
		.dnth-tiny-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-tiny-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-tiny-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Controls */
		.dnth-tiny-controls {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
			gap: 14px;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) { .dnth-tiny-controls { grid-template-columns: 1fr; padding: 12px; border-radius: 14px; } }
		.dnth-tiny-cbox {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 13px 15px;
			display: flex;
			flex-direction: column;
			gap: 9px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-tiny-ctop {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-tiny-label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-tiny-badge {
			padding: 3px 10px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 800;
			background: #0284c7;
			color: #ffffff;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-tiny-slider {
			width: 100%;
			max-width: 100%;
			accent-color: #0284c7;
			cursor: pointer;
			min-height: 28px;
		}
		.dnth-tiny-presets { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
		.dnth-tiny-preset {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #475569;
			padding: 6px 11px;
			min-height: 34px;
			border-radius: 9px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-tiny-preset { flex: 1 1 auto; text-align: center; } }
		.dnth-tiny-preset:hover { border-color: #0284c7; color: #0284c7; }
		.dnth-tiny-preset.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-tiny-select,
		.dnth-tiny-input {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			padding: 0 11px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
		}
		.dnth-tiny-select:focus, .dnth-tiny-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		/* Dropzone */
		.dnth-tiny-dropzone {
			border: 2px dashed #34d399;
			border-radius: 22px;
			padding: 36px 22px;
			text-align: center;
			background: linear-gradient(180deg, #ecfdf5 0%, #ffffff 100%);
			cursor: pointer;
			transition: all 0.2s ease;
		}
		@media (max-width: 640px) { .dnth-tiny-dropzone { padding: 26px 16px; border-radius: 16px; } }
		.dnth-tiny-dropzone:hover,
		.dnth-tiny-dropzone.is-dragover {
			border-color: #059669;
			background: #d1fae5;
			transform: translateY(-2px);
		}
		.dnth-tiny-dropicon {
			width: 56px;
			height: 56px;
			margin: 0 auto 14px;
			border-radius: 16px;
			background: linear-gradient(135deg, #059669 0%, #047857 100%);
			color: #ffffff;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 8px 20px rgba(5, 150, 105, 0.24);
		}
		.dnth-tiny-dropzone h2 { margin: 0 0 6px; font-size: 1.24rem; font-weight: 800; color: #0f172a; }
		@media (max-width: 640px) { .dnth-tiny-dropzone h2 { font-size: 1.08rem; } }
		.dnth-tiny-dropzone p { margin: 0 0 18px; font-size: 0.94rem; color: #475569; }
		.dnth-tiny-btn-main {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			padding: 12px 24px;
			min-height: 44px;
			border-radius: 12px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 14px;
			font-weight: 700;
			cursor: pointer;
			transition: background 0.16s ease;
		}
		.dnth-tiny-btn-main:hover { background: #059669; }

		/* Batch Trigger Bar */
		.dnth-tiny-batch-bar {
			display: none;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			background: #f0fdf4;
			border: 1px solid #bbf7d0;
			border-radius: 16px;
			padding: 14px 18px;
			margin-top: 20px;
		}
		.dnth-tiny-batch-bar.is-visible { display: flex; }
		.dnth-tiny-batch-info { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-tiny-compress-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			padding: 11px 22px;
			min-height: 42px;
			border-radius: 11px;
			border: none;
			background: linear-gradient(135deg, #059669 0%, #047857 100%);
			color: #ffffff;
			font-size: 14px;
			font-weight: 800;
			cursor: pointer;
			box-shadow: 0 6px 16px rgba(5, 150, 105, 0.24);
			transition: background 0.16s ease, transform 0.16s ease;
		}
		@media (max-width: 480px) { .dnth-tiny-compress-btn { width: 100%; } }
		.dnth-tiny-compress-btn:hover { background: #047857; transform: translateY(-1px); }
		.dnth-tiny-compress-btn:disabled { opacity: 0.65; cursor: not-allowed; transform: none; }

		/* Status & Summary */
		.dnth-tiny-status {
			display: none;
			margin-top: 16px;
			padding: 12px 18px;
			border-radius: 12px;
			background: #eff6ff;
			border: 1px solid #bfdbfe;
			color: #1d4ed8;
			font-size: 13.5px;
			font-weight: 700;
			text-align: center;
		}
		.dnth-tiny-status.is-visible { display: block; }
		.dnth-tiny-summary {
			display: none;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			color: #ffffff;
			border-radius: 18px;
			padding: 16px 20px;
			margin-top: 20px;
		}
		.dnth-tiny-summary.is-visible { display: flex; }
		.dnth-tiny-stats { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
		.dnth-tiny-stat span {
			display: block;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			color: #93c5fd;
		}
		.dnth-tiny-stat strong {
			font-size: 15.5px;
			font-weight: 800;
			color: #ffffff;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-tiny-stat strong.is-green { color: #34d399; }
		.dnth-tiny-sum-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
		@media (max-width: 480px) {
			.dnth-tiny-sum-actions { width: 100%; }
			.dnth-tiny-dl-all,
			.dnth-tiny-clear { flex: 1 1 auto; justify-content: center; }
		}
		.dnth-tiny-dl-all {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 10px 18px;
			min-height: 40px;
			border-radius: 11px;
			border: none;
			background: #34d399;
			color: #064e3b;
			font-size: 13.5px;
			font-weight: 800;
			cursor: pointer;
		}
		.dnth-tiny-dl-all:hover { background: #6ee7b7; }
		.dnth-tiny-clear {
			padding: 10px 15px;
			min-height: 40px;
			border-radius: 11px;
			border: 1px solid rgba(148, 163, 184, 0.35);
			background: transparent;
			color: #e2e8f0;
			font-size: 13px;
			font-weight: 700;
			cursor: pointer;
		}

		/* Queue Items */
		.dnth-tiny-list { display: flex; flex-direction: column; gap: 10px; margin-top: 18px; }
		.dnth-tiny-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 12px 15px;
			min-width: 0;
		}
		.dnth-tiny-row-left { display: flex; align-items: center; gap: 12px; flex: 1 1 220px; min-width: 0; }
		.dnth-tiny-thumb {
			width: 52px;
			height: 52px;
			border-radius: 10px;
			object-fit: cover;
			border: 1px solid #e2e8f0;
			background: repeating-conic-gradient(#e2e8f0 0% 25%, #ffffff 0% 50%) 50% / 10px 10px;
			flex-shrink: 0;
		}
		.dnth-tiny-name { margin: 0 0 3px; font-size: 14px; font-weight: 800; color: #0f172a; word-break: break-word; }
		.dnth-tiny-meta { font-size: 12px; font-weight: 600; color: #64748b; }
		.dnth-tiny-row-right { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
		@media (max-width: 600px) { .dnth-tiny-row-right { width: 100%; } }
		.dnth-tiny-sizes {
			font-size: 12.5px;
			font-weight: 700;
			color: #0f172a;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			padding: 6px 11px;
			border-radius: 9px;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-tiny-sizes del { color: #94a3b8; margin-right: 4px; }
		.dnth-tiny-saved-pill {
			padding: 5px 10px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 800;
			background: #dcfce7;
			color: #15803d;
		}
		.dnth-tiny-saved-pill.is-pending,
		.dnth-tiny-saved-pill.is-flat { background: #f1f5f9; color: #475569; }
		.dnth-tiny-small-btn {
			padding: 8px 12px;
			min-height: 36px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-tiny-small-btn:hover { border-color: #0284c7; color: #0284c7; }
		.dnth-tiny-dl-one {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			padding: 8px 15px;
			min-height: 36px;
			border-radius: 10px;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			text-decoration: none;
		}
		.dnth-tiny-dl-one:hover { background: #059669; color: #ffffff; }

		/* Compare Modal */
		.dnth-tcmp-modal {
			display: none;
			position: fixed;
			inset: 0;
			z-index: 99999;
			background: rgba(15, 23, 42, 0.78);
			align-items: center;
			justify-content: center;
			padding: 16px;
		}
		.dnth-tcmp-modal.is-open { display: flex; }
		.dnth-tcmp-dialog {
			background: #ffffff;
			border-radius: 20px;
			max-width: 900px;
			width: 100%;
			max-height: 90vh;
			overflow: auto;
			padding: 20px;
		}
		.dnth-tcmp-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			padding-bottom: 12px;
			margin-bottom: 16px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-tcmp-head h3 { margin: 0; font-size: 1.06rem; font-weight: 800; }
		.dnth-tcmp-close {
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			padding: 7px 13px;
			min-height: 36px;
			border-radius: 9px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-tcmp-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
		@media (max-width: 680px) { .dnth-tcmp-grid { grid-template-columns: 1fr; } }
		.dnth-tcmp-pane {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 12px;
			text-align: center;
		}
		.dnth-tcmp-pane img {
			max-width: 100%;
			max-height: 350px;
			object-fit: contain;
			border-radius: 8px;
			background: repeating-conic-gradient(#e2e8f0 0% 25%, #ffffff 0% 50%) 50% / 16px 16px;
		}
		.dnth-tcmp-cap { margin-top: 8px; font-size: 12.5px; font-weight: 800; color: #334155; }

		/* SEO & FAQ */
		.dnth-tiny-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-tiny-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-tiny-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-tiny-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-tiny-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-tiny-seo-card p, .dnth-tiny-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-tiny-seo-card p { margin: 0 0 12px; }
		.dnth-tiny-seo-card ol, .dnth-tiny-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-tiny-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-tfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-tfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-tfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-tfaq-item summary {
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
		@media (max-width: 600px) { .dnth-tfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-tfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-tfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-tfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #ecfdf5;
			color: #047857;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-tfaq-item[open] .dnth-tfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-tfaq-chevron {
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
		.dnth-tfaq-item[open] .dnth-tfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-tfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-tfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-tfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-tfaq-cta-box {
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
		.dnth-tfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-tfaq-cta-btn {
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
		.dnth-tfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Shrink PNG, JPEG, and WebP file sizes smartly inside your browser with transparency-safe PNG palette reduction, Before/After preview, and one-click ZIP export.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-tiny-wrap">
		<div class="dnth-container">
			<div class="dnth-tiny-card">
				<div class="dnth-tiny-topbar">
					<div class="dnth-tiny-pills">
						<span class="dnth-tiny-pill"><?php esc_html_e( 'Smart PNG & JPG Engine Pro', 'devnahian' ); ?></span>
						<span class="dnth-tiny-pill is-blue"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-tiny-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-tiny-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-tiny-note"><?php esc_html_e( 'Drag & Drop, File Picker, Paste (Ctrl+V) & Auto-Save', 'devnahian' ); ?></span>
				</div>

				<!-- Controls -->
				<div class="dnth-tiny-controls">
					<div class="dnth-tiny-cbox">
						<label for="dnth-tiny-mode" class="dnth-tiny-label"><?php esc_html_e( 'Compression Mode:', 'devnahian' ); ?></label>
						<select id="dnth-tiny-mode" class="dnth-tiny-select">
							<option value="smart-png" data-ext="png" selected><?php esc_html_e( 'Smart PNG (Palette + Alpha)', 'devnahian' ); ?></option>
							<option value="jpeg" data-ext="jpg"><?php esc_html_e( 'Smart JPEG (.jpg — Photos)', 'devnahian' ); ?></option>
							<option value="webp" data-ext="webp"><?php esc_html_e( 'Next-Gen WebP (.webp — Web Speed)', 'devnahian' ); ?></option>
						</select>
						<span class="dnth-tiny-note" id="dnth-tiny-mode-hint"><?php esc_html_e( 'Reduces PNG colors while keeping smooth transparency.', 'devnahian' ); ?></span>
					</div>

					<div class="dnth-tiny-cbox">
						<div class="dnth-tiny-ctop">
							<span class="dnth-tiny-label" id="dnth-tiny-q-title"><?php esc_html_e( 'Color / Quality Level:', 'devnahian' ); ?></span>
							<span class="dnth-tiny-badge" id="dnth-tiny-q-badge">~205 Colors (80%)</span>
						</div>
						<input type="range" id="dnth-tiny-quality" class="dnth-tiny-slider" min="20" max="100" step="5" value="80" />
						<div class="dnth-tiny-presets">
							<button type="button" class="dnth-tiny-preset" data-q="55"><?php esc_html_e( 'Max Savings', 'devnahian' ); ?></button>
							<button type="button" class="dnth-tiny-preset is-active" data-q="80"><?php esc_html_e( 'Balanced', 'devnahian' ); ?></button>
							<button type="button" class="dnth-tiny-preset" data-q="95"><?php esc_html_e( 'Crisp', 'devnahian' ); ?></button>
						</div>
					</div>

					<div class="dnth-tiny-cbox">
						<label for="dnth-tiny-maxw" class="dnth-tiny-label"><?php esc_html_e( 'Max Width Resize (Optional):', 'devnahian' ); ?></label>
						<select id="dnth-tiny-maxw" class="dnth-tiny-select">
							<option value="0" selected><?php esc_html_e( 'Keep Original Dimensions', 'devnahian' ); ?></option>
							<option value="2560">2560 px (2K Display)</option>
							<option value="1920">1920 px (Full HD)</option>
							<option value="1280">1280 px (Blog / Hero)</option>
							<option value="800">800 px (Card / Content)</option>
						</select>
						<span class="dnth-tiny-note"><?php esc_html_e( 'Scales height proportionally; never upscales.', 'devnahian' ); ?></span>
					</div>

					<div class="dnth-tiny-cbox">
						<label for="dnth-tiny-suffix" class="dnth-tiny-label"><?php esc_html_e( 'Filename Suffix (Optional):', 'devnahian' ); ?></label>
						<input type="text" id="dnth-tiny-suffix" class="dnth-tiny-input" value="" placeholder="<?php esc_attr_e( 'e.g. -tiny or -min', 'devnahian' ); ?>" />
						<span class="dnth-tiny-note"><?php esc_html_e( 'Duplicate filenames get numbered automatically.', 'devnahian' ); ?></span>
					</div>
				</div>

				<!-- Dropzone -->
				<div class="dnth-tiny-dropzone" id="dnth-tiny-dropzone" role="button" tabindex="0">
					<input type="file" id="dnth-tiny-input" accept="image/png,image/jpeg,image/jpg,image/webp" multiple hidden />
					<div class="dnth-tiny-dropicon">
						<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
							<polyline points="17 8 12 3 7 8"/>
							<line x1="12" y1="3" x2="12" y2="15"/>
						</svg>
					</div>
					<h2><?php esc_html_e( 'Drop PNG, JPG, or WebP Files Here or Paste (Ctrl+V)', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Queue up to 100 images and click Compress Now to shrink file sizes locally in your browser.', 'devnahian' ); ?></p>
					<button type="button" class="dnth-tiny-btn-main" id="dnth-tiny-browse-btn"><?php esc_html_e( 'Select Images', 'devnahian' ); ?></button>
				</div>

				<!-- Explicit Compress Bar -->
				<div class="dnth-tiny-batch-bar" id="dnth-tiny-batch-bar">
					<span class="dnth-tiny-batch-info" id="dnth-tiny-batch-info">0 image(s) queued</span>
					<button type="button" class="dnth-tiny-compress-btn" id="dnth-tiny-compress-btn"><?php esc_html_e( 'Compress Now', 'devnahian' ); ?></button>
				</div>

				<div class="dnth-tiny-status" id="dnth-tiny-status"></div>

				<!-- Summary -->
				<div class="dnth-tiny-summary" id="dnth-tiny-summary">
					<div class="dnth-tiny-stats">
						<div class="dnth-tiny-stat">
							<span><?php esc_html_e( 'Processed', 'devnahian' ); ?></span>
							<strong id="dnth-tstat-count">0</strong>
						</div>
						<div class="dnth-tiny-stat">
							<span><?php esc_html_e( 'Before', 'devnahian' ); ?></span>
							<strong id="dnth-tstat-orig">0 KB</strong>
						</div>
						<div class="dnth-tiny-stat">
							<span><?php esc_html_e( 'After', 'devnahian' ); ?></span>
							<strong id="dnth-tstat-new">0 KB</strong>
						</div>
						<div class="dnth-tiny-stat">
							<span><?php esc_html_e( 'Saved', 'devnahian' ); ?></span>
							<strong id="dnth-tstat-saved" class="is-green">0%</strong>
						</div>
					</div>
					<div class="dnth-tiny-sum-actions">
						<button type="button" class="dnth-tiny-dl-all" id="dnth-tiny-dl-all"><?php esc_html_e( 'Download All (.ZIP)', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tiny-clear" id="dnth-tiny-clear-all"><?php esc_html_e( 'Clear All', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Queue List -->
				<div class="dnth-tiny-list" id="dnth-tiny-list"></div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-tiny-seo">
				<div class="dnth-tiny-seo-grid">
					<div class="dnth-tiny-seo-card">
						<h2><?php esc_html_e( 'How Smart PNG & JPEG Compression Works', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Your Mode, Quality & Optional Width:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use Smart PNG for graphics and transparent images, or JPEG/WebP for photos and web delivery.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Add Images & Click Compress Now:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Drag and drop, browse, or paste (Ctrl+V) images, then click Compress Now to process locally.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Compare & Download ZIP:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Inspect Before/After quality and download individual files or a single ZIP archive.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-tiny-seo-card">
						<h2><?php esc_html_e( 'Tips for Shrinking Images Without Losing Clarity', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Match Format to Content Type:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Flat UI graphics and logos compress well with palette reduction, while complex photos often benefit from WebP or JPEG.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Alpha Edges Clean:', 'devnahian' ); ?></strong> <?php esc_html_e( 'If a transparent graphic shows soft haloing at low palette settings, raise the level toward Balanced or Crisp.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Avoid Over-Large Dimensions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Resizing huge camera photos to actual display width saves far more bytes than aggressive compression alone.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-tiny-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-tfaq-list" id="dnth-tiny-faq">
						<details class="dnth-tfaq-item" open>
							<summary>
								<span class="dnth-tfaq-q-left">
									<span class="dnth-tfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
									</span>
									<span><?php esc_html_e( 'How does this tool shrink PNG files without uploading them?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-tfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-tfaq-answer">
								<p><?php esc_html_e( 'In Smart PNG mode, it groups similar colors into a compact palette while preserving transparency directly inside your browser.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-tfaq-item">
							<summary>
								<span class="dnth-tfaq-q-left">
									<span class="dnth-tfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my PNG or JPEG images uploaded to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-tfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-tfaq-answer">
								<p><?php esc_html_e( 'No. Every image is decoded and compressed locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-tfaq-item">
							<summary>
								<span class="dnth-tfaq-q-left">
									<span class="dnth-tfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
									</span>
									<span><?php esc_html_e( 'When should I choose Smart PNG vs. Smart JPEG or WebP?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-tfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-tfaq-answer">
								<p><?php esc_html_e( 'Use Smart PNG for UI graphics, icons, and transparent assets; use JPEG or WebP for rich photographs and fast web delivery.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-tfaq-item">
							<summary>
								<span class="dnth-tfaq-q-left">
									<span class="dnth-tfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'Will compressing a photo distort its dimensions or aspect ratio?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-tfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-tfaq-answer">
								<p><?php esc_html_e( 'No. Original pixel dimensions and aspect ratios are preserved unless you explicitly choose a max width limit.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-tfaq-item">
							<summary>
								<span class="dnth-tfaq-q-left">
									<span class="dnth-tfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom WordPress image optimization or tailored tools?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-tfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-tfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need WordPress performance optimization, custom media pipelines, or bespoke browser tools, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-tfaq-cta-box">
									<span class="dnth-tfaq-cta-text"><?php esc_html_e( 'Need WordPress speed optimization or a custom tool?', 'devnahian' ); ?></span>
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

	<!-- Before / After Comparison Modal -->
	<div class="dnth-tcmp-modal" id="dnth-tcmp-modal" role="dialog" aria-modal="true">
		<div class="dnth-tcmp-dialog">
			<div class="dnth-tcmp-head">
				<h3><?php esc_html_e( 'Before vs. After Compression Preview', 'devnahian' ); ?></h3>
				<button type="button" class="dnth-tcmp-close" id="dnth-tcmp-close"><?php esc_html_e( 'Close', 'devnahian' ); ?></button>
			</div>
			<div class="dnth-tcmp-grid">
				<div class="dnth-tcmp-pane">
					<img id="dnth-tcmp-orig" src="" alt="Original" />
					<div class="dnth-tcmp-cap" id="dnth-tcmp-orig-cap">Before</div>
				</div>
				<div class="dnth-tcmp-pane">
					<img id="dnth-tcmp-new" src="" alt="Compressed" />
					<div class="dnth-tcmp-cap" id="dnth-tcmp-new-cap">After</div>
				</div>
			</div>
		</div>
	</div>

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

			var dropzone = document.getElementById('dnth-tiny-dropzone');
			var fileInput = document.getElementById('dnth-tiny-input');
			var browseBtn = document.getElementById('dnth-tiny-browse-btn');
			var modeSelect = document.getElementById('dnth-tiny-mode');
			var modeHint = document.getElementById('dnth-tiny-mode-hint');
			var qualityInput = document.getElementById('dnth-tiny-quality');
			var qualityBadge = document.getElementById('dnth-tiny-q-badge');
			var presetBtns = document.querySelectorAll('.dnth-tiny-preset');
			var maxWSelect = document.getElementById('dnth-tiny-maxw');
			var suffixInput = document.getElementById('dnth-tiny-suffix');
			var batchBar = document.getElementById('dnth-tiny-batch-bar');
			var batchInfo = document.getElementById('dnth-tiny-batch-info');
			var compressBtn = document.getElementById('dnth-tiny-compress-btn');
			var statusBox = document.getElementById('dnth-tiny-status');
			var summaryBar = document.getElementById('dnth-tiny-summary');
			var listWrap = document.getElementById('dnth-tiny-list');
			var statCount = document.getElementById('dnth-tstat-count');
			var statOrig = document.getElementById('dnth-tstat-orig');
			var statNew = document.getElementById('dnth-tstat-new');
			var statSaved = document.getElementById('dnth-tstat-saved');
			var dlAllBtn = document.getElementById('dnth-tiny-dl-all');
			var clearAllBtn = document.getElementById('dnth-tiny-clear-all');
			var faqDetails = document.querySelectorAll('#dnth-tiny-faq details.dnth-tfaq-item');

			var cmpModal = document.getElementById('dnth-tcmp-modal');
			var cmpClose = document.getElementById('dnth-tcmp-close');
			var cmpOrig = document.getElementById('dnth-tcmp-orig');
			var cmpNew = document.getElementById('dnth-tcmp-new');
			var cmpOrigCap = document.getElementById('dnth-tcmp-orig-cap');
			var cmpNewCap = document.getElementById('dnth-tcmp-new-cap');

			var settingsKey = 'dnth_tiny_smart_compressor_v1';
			var MAX_BATCH = 100;
			var isBusy = false;
			var items = [];

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function saveLocalSettings() {
				try {
					localStorage.setItem(settingsKey, JSON.stringify({
						mode: modeSelect ? modeSelect.value : 'smart-png',
						quality: qualityInput ? qualityInput.value : '80',
						maxW: maxWSelect ? maxWSelect.value : '0',
						suffix: suffixInput ? suffixInput.value : ''
					}));
				} catch (e) {}
			}

			function loadLocalSettings() {
				try {
					var raw = localStorage.getItem(settingsKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (modeSelect && typeof st.mode === 'string') modeSelect.value = st.mode;
					if (qualityInput && typeof st.quality === 'string') qualityInput.value = st.quality;
					if (maxWSelect && typeof st.maxW === 'string') maxWSelect.value = st.maxW;
					if (suffixInput && typeof st.suffix === 'string') suffixInput.value = st.suffix;
				} catch (e) {}
			}

			// CRC-32 + ZIP Builder
			var crcTable = (function() {
				var t = new Uint32Array(256);
				for (var i = 0; i < 256; i++) {
					var c = i;
					for (var k = 0; k < 8; k++) c = (c & 1) ? (0xedb88320 ^ (c >>> 1)) : (c >>> 1);
					t[i] = c >>> 0;
				}
				return t;
			})();

			function crc32(bytes) {
				var c = 0xffffffff;
				for (var i = 0; i < bytes.length; i++) c = crcTable[(c ^ bytes[i]) & 0xff] ^ (c >>> 8);
				return (c ^ 0xffffffff) >>> 0;
			}

			function makeZip(entries) {
				var enc = new TextEncoder();
				var locals = [], centrals = [], offset = 0;
				entries.forEach(function(ent) {
					var nb = enc.encode(ent.name);
					var db = ent.bytes;
					var crc = crc32(db);
					var sz = db.length;

					var lh = new Uint8Array(30 + nb.length);
					var lv = new DataView(lh.buffer);
					lv.setUint32(0, 0x04034b50, true);
					lv.setUint16(4, 20, true);
					lv.setUint16(6, 0x0800, true);
					lv.setUint32(14, crc, true);
					lv.setUint32(18, sz, true);
					lv.setUint32(22, sz, true);
					lv.setUint16(26, nb.length, true);
					lh.set(nb, 30);
					locals.push(lh, db);

					var ch = new Uint8Array(46 + nb.length);
					var cv = new DataView(ch.buffer);
					cv.setUint32(0, 0x02014b50, true);
					cv.setUint16(4, 20, true);
					cv.setUint16(6, 20, true);
					cv.setUint16(8, 0x0800, true);
					cv.setUint32(16, crc, true);
					cv.setUint32(20, sz, true);
					cv.setUint32(24, sz, true);
					cv.setUint16(28, nb.length, true);
					cv.setUint32(42, offset, true);
					ch.set(nb, 46);
					centrals.push(ch);

					offset += lh.length + db.length;
				});
				var cSize = centrals.reduce(function(a, b) { return a + b.length; }, 0);
				var eocd = new Uint8Array(22);
				var ev = new DataView(eocd.buffer);
				ev.setUint32(0, 0x06054b50, true);
				ev.setUint16(8, entries.length, true);
				ev.setUint16(10, entries.length, true);
				ev.setUint32(12, cSize, true);
				ev.setUint32(16, offset, true);
				return new Blob(locals.concat(centrals, [eocd]), { type: 'application/zip' });
			}

			// Smart PNG Quantizer (reduces RGB palette while preserving alpha channel)
			function quantizeCanvasAlphaSafe(ctx, width, height, qPercent) {
				var imgData = ctx.getImageData(0, 0, width, height);
				var d = imgData.data;
				var step = Math.max(6, Math.round(52 - (qPercent * 0.45)));
				for (var i = 0; i < d.length; i += 4) {
					if (d[i + 3] < 16) {
						d[i] = 0; d[i + 1] = 0; d[i + 2] = 0; d[i + 3] = 0;
						continue;
					}
					d[i]     = Math.min(255, Math.round(d[i] / step) * step);
					d[i + 1] = Math.min(255, Math.round(d[i + 1] / step) * step);
					d[i + 2] = Math.min(255, Math.round(d[i + 2] / step) * step);
				}
				ctx.putImageData(imgData, 0, 0);
			}

			function syncQualityLabel() {
				var q = parseInt(qualityInput.value, 10) || 80;
				var mode = modeSelect ? modeSelect.value : 'smart-png';
				if (qualityBadge) {
					if (mode === 'smart-png') {
						var colors = Math.max(16, Math.min(256, Math.round((q / 100) * 256)));
						qualityBadge.textContent = '~' + colors + ' Colors (' + q + '%)';
					} else {
						qualityBadge.textContent = q + '% Quality';
					}
				}
				if (modeHint) {
					if (mode === 'smart-png') {
						modeHint.textContent = 'Palette reduction keeping smooth transparency.';
					} else if (mode === 'jpeg') {
						modeHint.textContent = 'Smart JPEG compression for photos and high-detail images.';
					} else {
						modeHint.textContent = 'Modern WebP format for fast web & WordPress delivery.';
					}
				}
				presetBtns.forEach(function(b) {
					b.classList.toggle('is-active', parseInt(b.getAttribute('data-q'), 10) === q);
				});
			}

			function sanitizePart(raw) {
				return String(raw || '').toLowerCase().replace(/[^a-z0-9-_]+/g, '-').replace(/-+/g, '-').replace(/^-+|-+$/g, '');
			}

			function buildOutName(origName, idx, forcedExt) {
				var base = sanitizePart(String(origName || 'image').replace(/\.[^/.]+$/, '')) || 'image';
				var sfx = suffixInput ? sanitizePart(suffixInput.value) : '';
				var opt = modeSelect && modeSelect.options[modeSelect.selectedIndex];
				var defaultExt = (opt && opt.getAttribute('data-ext')) ? opt.getAttribute('data-ext') : 'png';
				var ext = forcedExt || defaultExt;
				var stem = sfx ? (base + '-' + sfx) : (base + '-tiny');
				var cand = stem + '.' + ext;
				var used = {};
				items.forEach(function(it, i) { if (i !== idx && it.outName) used[it.outName.toLowerCase()] = true; });
				if (!used[cand.toLowerCase()]) return cand;
				var n = 2;
				while (used[(stem + '-' + n + '.' + ext).toLowerCase()]) n++;
				return stem + '-' + n + '.' + ext;
			}

			function fmtBytes(b) {
				if (!b || b <= 0) return '0 B';
				var k = 1024, s = ['B', 'KB', 'MB', 'GB'];
				var i = Math.floor(Math.log(b) / Math.log(k));
				return parseFloat((b / Math.pow(k, i)).toFixed(i > 1 ? 2 : 1)) + ' ' + s[i];
			}

			function esc(s) {
				return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
			}

			function setStatus(msg) {
				if (!statusBox) return;
				if (!msg) { statusBox.classList.remove('is-visible'); statusBox.textContent = ''; }
				else { statusBox.textContent = msg; statusBox.classList.add('is-visible'); }
			}

			function compressOne(entry, idx) {
				return new Promise(function(resolve) {
					var qPct = parseInt(qualityInput.value, 10) || 80;
					var mode = modeSelect ? modeSelect.value : 'smart-png';
					var maxW = maxWSelect ? (parseInt(maxWSelect.value, 10) || 0) : 0;

					var w = entry.origWidth;
					var h = entry.origHeight;
					if (maxW > 0 && w > maxW) {
						var ratio = maxW / w;
						w = maxW;
						h = Math.max(1, Math.round(h * ratio));
					}

					var canvas = document.createElement('canvas');
					canvas.width = w;
					canvas.height = h;
					var ctx = canvas.getContext('2d');
					ctx.imageSmoothingEnabled = true;
					ctx.imageSmoothingQuality = 'high';

					if (mode === 'jpeg') {
						ctx.fillStyle = '#ffffff';
						ctx.fillRect(0, 0, w, h);
					}
					ctx.drawImage(entry.img, 0, 0, w, h);

					var mime = 'image/png';
					if (mode === 'smart-png') {
						quantizeCanvasAlphaSafe(ctx, w, h, qPct);
						mime = 'image/png';
					} else if (mode === 'jpeg') {
						mime = 'image/jpeg';
					} else {
						mime = 'image/webp';
					}

					var qFloat = Math.max(0.15, Math.min(0.98, qPct / 100));
					canvas.toBlob(function(blob) {
						if (entry.blobUrl) {
							try { URL.revokeObjectURL(entry.blobUrl); } catch (e) {}
						}
						if (blob && blob.size >= entry.file.size && mode === 'smart-png') {
							canvas.toBlob(function(fallbackBlob) {
								var useFallback = fallbackBlob && fallbackBlob.size < blob.size;
								var chosen = useFallback ? fallbackBlob : blob;
								entry.outBlob = chosen;
								entry.outSize = chosen ? chosen.size : 0;
								entry.outWidth = w;
								entry.outHeight = h;
								entry.blobUrl = chosen ? URL.createObjectURL(chosen) : '';
								entry.outName = buildOutName(entry.file.name, idx, useFallback ? 'webp' : 'png');
								resolve();
							}, 'image/webp', qFloat);
							return;
						}
						entry.outBlob = blob;
						entry.outSize = blob ? blob.size : 0;
						entry.outWidth = w;
						entry.outHeight = h;
						entry.blobUrl = blob ? URL.createObjectURL(blob) : '';
						entry.outName = buildOutName(entry.file.name, idx);
						resolve();
					}, mime, qFloat);
				});
			}

			function renderQueue() {
				if (!items.length) {
					batchBar.classList.remove('is-visible');
					summaryBar.classList.remove('is-visible');
					listWrap.innerHTML = '';
					return;
				}
				batchBar.classList.add('is-visible');
				var pending = items.filter(function(i) { return !i.outBlob; }).length;
				var done = items.filter(function(i) { return !!i.outBlob; });

				batchInfo.textContent = pending > 0
					? (items.length + ' image(s) queued (' + pending + ' ready to compress)')
					: (items.length + ' image(s) compressed');
				if (compressBtn) compressBtn.disabled = isBusy || pending === 0;

				summaryBar.classList.toggle('is-visible', done.length > 0);

				var totOrig = 0, totNew = 0, html = '';
				items.forEach(function(it, idx) {
					var ok = !!it.outBlob;
					if (ok) { totOrig += it.file.size; totNew += it.outSize; }
					var savedBytes = ok ? (it.file.size - it.outSize) : 0;
					var pct = (ok && it.file.size > 0) ? Math.round((savedBytes / it.file.size) * 100) : 0;
					var pillCls = !ok ? 'is-pending' : (pct > 0 ? '' : 'is-flat');
					var pillTxt = !ok ? 'Queued' : (pct > 0 ? ('-' + pct + '% shrunk') : 'Optimized');
					var dimW = ok ? it.outWidth : it.origWidth;
					var dimH = ok ? it.outHeight : it.origHeight;

					html += '<div class="dnth-tiny-row">';
					html += '<div class="dnth-tiny-row-left">';
					html += '<img class="dnth-tiny-thumb" src="' + esc(ok ? it.blobUrl : it.previewUrl) + '" alt="" />';
					html += '<div><p class="dnth-tiny-name">' + esc(ok ? it.outName : it.file.name) + '</p>';
					html += '<div class="dnth-tiny-meta">' + dimW + '&times;' + dimH + ' px • ' + fmtBytes(it.file.size) + '</div></div>';
					html += '</div>';
					html += '<div class="dnth-tiny-row-right">';
					if (ok) {
						html += '<div class="dnth-tiny-sizes"><del>' + fmtBytes(it.file.size) + '</del> &rarr; ' + fmtBytes(it.outSize) + '</div>';
					}
					html += '<span class="dnth-tiny-saved-pill ' + pillCls + '">' + esc(pillTxt) + '</span>';
					if (ok) {
						html += '<button type="button" class="dnth-tiny-small-btn js-tcmp" data-idx="' + idx + '">Compare</button>';
						html += '<a class="dnth-tiny-dl-one js-tdl-one" href="' + esc(it.blobUrl) + '" download="' + esc(it.outName) + '">Download</a>';
					}
					html += '<button type="button" class="dnth-tiny-small-btn js-trem" data-idx="' + idx + '" aria-label="Remove">&times;</button>';
					html += '</div></div>';
				});
				listWrap.innerHTML = html;

				var diff = totOrig - totNew;
				var totPct = totOrig > 0 ? Math.max(0, Math.round((diff / totOrig) * 100)) : 0;
				statCount.textContent = String(done.length);
				statOrig.textContent = fmtBytes(totOrig);
				statNew.textContent = fmtBytes(totNew);
				statSaved.textContent = totPct + '% (' + fmtBytes(Math.max(0, diff)) + ')';
			}

			function runCompress() {
				if (isBusy || !items.length) return;
				var todo = [];
				items.forEach(function(it, i) { if (!it.outBlob) todo.push(i); });
				if (!todo.length) return;

				recordToolUsage();
				isBusy = true;
				if (compressBtn) compressBtn.disabled = true;
				setStatus('Compressing ' + todo.length + ' image(s) locally...');

				Promise.all(todo.map(function(i) {
					return compressOne(items[i], i);
				})).then(function() {
					isBusy = false;
					setStatus('');
					renderQueue();
				});
			}

			function recompressExisting(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				saveLocalSettings();
				var doneIdxs = [];
				items.forEach(function(it, i) { if (it.outBlob) doneIdxs.push(i); });
				if (!doneIdxs.length || isBusy) { renderQueue(); return; }
				isBusy = true;
				setStatus('Re-encoding with updated settings...');
				Promise.all(doneIdxs.map(function(i) { return compressOne(items[i], i); })).then(function() {
					isBusy = false;
					setStatus('');
					renderQueue();
				});
			}

			function addFiles(list) {
				var valid = Array.prototype.slice.call(list || []).filter(function(f) {
					return f && (/^image\/(png|jpe?g|webp)$/i.test(f.type || '') || /\.(png|jpe?g|webp)$/i.test(f.name || ''));
				});
				if (!valid.length) {
					setStatus('Please select PNG, JPG, or WebP images.');
					setTimeout(function() { setStatus(''); }, 2800);
					return;
				}
				var room = Math.max(0, MAX_BATCH - items.length);
				var slice = valid.slice(0, room);
				if (!slice.length) return;

				Promise.all(slice.map(function(file) {
					return new Promise(function(res) {
						var url = URL.createObjectURL(file);
						var img = new Image();
						img.onload = function() {
							items.push({
								file: file,
								previewUrl: url,
								img: img,
								origWidth: img.naturalWidth || img.width,
								origHeight: img.naturalHeight || img.height,
								outWidth: img.naturalWidth || img.width,
								outHeight: img.naturalHeight || img.height,
								outBlob: null,
								outSize: 0,
								blobUrl: '',
								outName: ''
							});
							res();
						};
						img.onerror = function() { URL.revokeObjectURL(url); res(); };
						img.src = url;
					});
				})).then(function() {
					setStatus(items.length + ' image(s) queued. Click "Compress Now" to process.');
					renderQueue();
				});
			}

			loadLocalSettings();

			document.addEventListener('paste', function(e) {
				if (!e.clipboardData || !e.clipboardData.items) return;
				var pf = [];
				for (var i = 0; i < e.clipboardData.items.length; i++) {
					var it = e.clipboardData.items[i];
					if (it.type && it.type.indexOf('image/') === 0) {
						var f = it.getAsFile();
						if (f) pf.push(f);
					}
				}
				if (pf.length) addFiles(pf);
			});

			if (browseBtn && fileInput) {
				browseBtn.addEventListener('click', function(e) { e.stopPropagation(); fileInput.click(); });
			}
			if (dropzone && fileInput) {
				dropzone.addEventListener('click', function() { fileInput.click(); });
				dropzone.addEventListener('keydown', function(e) {
					if (e.key === 'Enter' || e.key === ' ') {
						e.preventDefault();
						fileInput.click();
					}
				});
				dropzone.addEventListener('dragover', function(e) { e.preventDefault(); dropzone.classList.add('is-dragover'); });
				dropzone.addEventListener('dragleave', function() { dropzone.classList.remove('is-dragover'); });
				dropzone.addEventListener('drop', function(e) {
					e.preventDefault();
					dropzone.classList.remove('is-dragover');
					if (e.dataTransfer && e.dataTransfer.files) addFiles(e.dataTransfer.files);
				});
				fileInput.addEventListener('change', function() {
					if (fileInput.files) { addFiles(fileInput.files); fileInput.value = ''; }
				});
			}

			if (compressBtn) compressBtn.addEventListener('click', runCompress);
			if (modeSelect) modeSelect.addEventListener('change', function() { syncQualityLabel(); recompressExisting(true); });
			if (maxWSelect) maxWSelect.addEventListener('change', function() { recompressExisting(true); });
			if (qualityInput) {
				qualityInput.addEventListener('input', function() { syncQualityLabel(); saveLocalSettings(); });
				qualityInput.addEventListener('change', function() { recompressExisting(true); });
			}
			presetBtns.forEach(function(b) {
				b.addEventListener('click', function() {
					qualityInput.value = b.getAttribute('data-q');
					syncQualityLabel();
					recompressExisting(true);
				});
			});
			if (suffixInput) suffixInput.addEventListener('input', function() { recompressExisting(true); });

			if (cmpClose && cmpModal) {
				cmpClose.addEventListener('click', function() { cmpModal.classList.remove('is-open'); });
				cmpModal.addEventListener('click', function(e) { if (e.target === cmpModal) cmpModal.classList.remove('is-open'); });
				document.addEventListener('keydown', function(e) {
					if (e.key === 'Escape' && cmpModal.classList.contains('is-open')) {
						cmpModal.classList.remove('is-open');
					}
				});
			}

			if (listWrap) {
				listWrap.addEventListener('click', function(e) {
					var dlOne = e.target.closest('.js-tdl-one');
					if (dlOne) {
						recordToolUsage();
					}
					var cBtn = e.target.closest('.js-tcmp');
					if (cBtn && cmpModal) {
						var idx = parseInt(cBtn.getAttribute('data-idx'), 10);
						var it = items[idx];
						if (it && it.outBlob) {
							cmpOrig.src = it.previewUrl;
							cmpNew.src = it.blobUrl;
							cmpOrigCap.textContent = 'Before: ' + fmtBytes(it.file.size) + ' (' + it.origWidth + '×' + it.origHeight + ')';
							cmpNewCap.textContent = 'After: ' + fmtBytes(it.outSize) + ' (' + it.outWidth + '×' + it.outHeight + ')';
							cmpModal.classList.add('is-open');
						}
						return;
					}
					var rBtn = e.target.closest('.js-trem');
					if (rBtn) {
						var rIdx = parseInt(rBtn.getAttribute('data-idx'), 10);
						if (items[rIdx]) {
							if (items[rIdx].previewUrl) URL.revokeObjectURL(items[rIdx].previewUrl);
							if (items[rIdx].blobUrl) URL.revokeObjectURL(items[rIdx].blobUrl);
						}
						items.splice(rIdx, 1);
						renderQueue();
					}
				});
			}

			if (dlAllBtn) {
				dlAllBtn.addEventListener('click', function() {
					var ready = items.filter(function(i) { return !!i.outBlob; });
					if (!ready.length) return;
					recordToolUsage();
					setStatus('Creating ZIP archive...');
					Promise.all(ready.map(function(it) {
						return it.outBlob.arrayBuffer().then(function(buf) {
							return { name: it.outName, bytes: new Uint8Array(buf) };
						});
					})).then(function(entries) {
						var blob = makeZip(entries);
						var u = URL.createObjectURL(blob);
						var a = document.createElement('a');
						a.href = u;
						a.download = 'tiny-compressed-images.zip';
						document.body.appendChild(a);
						a.click();
						document.body.removeChild(a);
						setTimeout(function() { URL.revokeObjectURL(u); }, 1500);
						setStatus('');
					});
				});
			}

			if (clearAllBtn) {
				clearAllBtn.addEventListener('click', function() {
					items.forEach(function(it) {
						if (it.previewUrl) URL.revokeObjectURL(it.previewUrl);
						if (it.blobUrl) URL.revokeObjectURL(it.blobUrl);
					});
					items = [];
					setStatus('');
					renderQueue();
				});
			}

			syncQualityLabel();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();