<?php
/**
 * Template Name: Tool - Bulk Image to WebP Converter
 * Description: Client-side Bulk Image to WebP, AVIF & JPEG Converter with interactive split-slider Before/After visual inspector, Ctrl+V paste support, single-file ZIP export, custom width & suffix, local settings auto-save, live usage counter, rich SEO guide, 5-item single-open FAQ with CTA, and JSON-LD schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Bulk Image to WebP Converter', 'devnahian' );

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
			'description'         => 'Free online Bulk Image to WebP, AVIF & JPEG Converter. Compress and resize up to 100 images locally in your browser with interactive Before/After split comparison, Ctrl+V paste, custom width, filename suffix, and single-file ZIP download.',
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
				'Bulk PNG, JPG, and JPEG to WebP, AVIF, or JPEG conversion',
				'Interactive Before/After split-slider visual quality comparison inspector',
				'Clipboard Ctrl+V image paste support and one-click PNG clipboard copy',
				'Single-file ZIP batch download in browser',
				'Quality slider with fast presets, local settings auto-save, and custom max width resizing',
				'Zero server upload client-side privacy',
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
					'name'           => 'Are my images uploaded to a server when using this WebP converter?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Every image is decoded, resized, and encoded locally inside your browser using HTML5 Canvas. Your files never leave your device.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why should I convert PNG and JPG images to WebP for SEO?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'WebP files are typically much smaller than PNG and JPEG at similar visual quality, which helps reduce page weight, speed up Largest Contentful Paint (LCP), and improve mobile user experience for Core Web Vitals.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What WebP quality setting is best for websites and WordPress?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'A quality setting between 75% and 85% (such as 82% Recommended) offers a strong balance between visual clarity and small file size for most blog posts, landing pages, and product images.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I resize images to a custom width without distorting proportions?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. When you set a max width (preset or custom pixel value), height scales proportionally so your image never stretches.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request a custom WordPress optimization or tailored browser tool?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress speed optimization, bespoke client-side utilities, or dedicated web development support, get in touch through the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-pro10-webp {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-pro10-webp {
				padding: 20px 0 68px;
			}
		}
		.dnth-pro10-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-pro10-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-pro10-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-pro10-pill-row {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-pro10-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
			line-height: 1.2;
		}
		.dnth-pro10-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-pro10-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-pro10-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-pro10-meta {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Controls Grid */
		.dnth-pro10-controls {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(245px, 1fr));
			gap: 14px;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) {
			.dnth-pro10-controls {
				grid-template-columns: 1fr;
				padding: 12px;
				border-radius: 14px;
			}
		}
		.dnth-pro10-cbox {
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
		.dnth-pro10-qtop {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-pro10-label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-pro10-qbadge {
			padding: 3px 10px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 800;
			background: #0284c7;
			color: #ffffff;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-pro10-slider {
			width: 100%;
			max-width: 100%;
			accent-color: #0284c7;
			cursor: pointer;
			min-height: 26px;
		}
		.dnth-pro10-presets {
			display: flex;
			align-items: center;
			gap: 6px;
			flex-wrap: wrap;
		}
		.dnth-pro10-preset {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #475569;
			padding: 6px 10px;
			min-height: 34px;
			border-radius: 9px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) {
			.dnth-pro10-preset {
				flex: 1 1 auto;
				text-align: center;
			}
		}
		.dnth-pro10-preset:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-pro10-preset.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-pro10-inline-pair {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-pro10-select,
		.dnth-pro10-num-input,
		.dnth-pro10-text-input {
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
		.dnth-pro10-select:focus,
		.dnth-pro10-num-input:focus,
		.dnth-pro10-text-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-pro10-num-input {
			max-width: 115px;
		}

		/* Dropzone */
		.dnth-pro10-dropzone {
			border: 2px dashed #38bdf8;
			border-radius: 22px;
			padding: 36px 22px;
			text-align: center;
			background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);
			cursor: pointer;
			transition: all 0.2s ease;
		}
		@media (max-width: 640px) {
			.dnth-pro10-dropzone {
				padding: 26px 16px;
				border-radius: 16px;
			}
		}
		.dnth-pro10-dropzone:hover,
		.dnth-pro10-dropzone.is-dragover {
			border-color: #0284c7;
			background: #e0f2fe;
			transform: translateY(-2px);
		}
		.dnth-pro10-dropicon {
			width: 56px;
			height: 56px;
			margin: 0 auto 14px;
			border-radius: 16px;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			color: #ffffff;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.24);
		}
		.dnth-pro10-dropzone h2 {
			margin: 0 0 6px;
			font-size: 1.24rem;
			font-weight: 800;
			color: #0f172a;
		}
		@media (max-width: 640px) {
			.dnth-pro10-dropzone h2 {
				font-size: 1.08rem;
			}
		}
		.dnth-pro10-dropzone p {
			margin: 0 0 18px;
			font-size: 0.94rem;
			color: #475569;
		}
		.dnth-pro10-btn-main {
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
		.dnth-pro10-btn-main:hover {
			background: #0284c7;
		}

		/* Batch Action Strip */
		.dnth-pro10-batch-bar {
			display: none;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			border-radius: 16px;
			padding: 14px 18px;
			margin-top: 20px;
		}
		.dnth-pro10-batch-bar.is-visible {
			display: flex;
		}
		.dnth-pro10-batch-info {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-pro10-compress-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			padding: 11px 22px;
			min-height: 42px;
			border-radius: 11px;
			border: none;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			color: #ffffff;
			font-size: 14px;
			font-weight: 800;
			cursor: pointer;
			box-shadow: 0 6px 16px rgba(2, 132, 199, 0.24);
			transition: background 0.16s ease, transform 0.16s ease;
		}
		@media (max-width: 480px) {
			.dnth-pro10-compress-btn {
				width: 100%;
			}
		}
		.dnth-pro10-compress-btn:hover {
			background: #0369a1;
			transform: translateY(-1px);
		}
		.dnth-pro10-compress-btn:disabled {
			opacity: 0.65;
			cursor: not-allowed;
			transform: none;
		}

		/* Status */
		.dnth-pro10-status {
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
		.dnth-pro10-status.is-visible {
			display: block;
		}

		/* Summary Bar */
		.dnth-pro10-summary {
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
		.dnth-pro10-summary.is-visible {
			display: flex;
		}
		.dnth-pro10-stats {
			display: flex;
			align-items: center;
			gap: 20px;
			flex-wrap: wrap;
		}
		.dnth-pro10-stat {
			display: flex;
			flex-direction: column;
			gap: 2px;
		}
		.dnth-pro10-stat span {
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			color: #93c5fd;
		}
		.dnth-pro10-stat strong {
			font-size: 15.5px;
			font-weight: 800;
			color: #ffffff;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-pro10-stat strong.is-green {
			color: #34d399;
		}
		.dnth-pro10-summary-actions {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
		}
		@media (max-width: 480px) {
			.dnth-pro10-summary-actions {
				width: 100%;
			}
			.dnth-pro10-dl-all,
			.dnth-pro10-clear {
				flex: 1 1 auto;
				justify-content: center;
			}
		}
		.dnth-pro10-dl-all {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 10px 18px;
			min-height: 40px;
			border-radius: 11px;
			border: none;
			background: #38bdf8;
			color: #04101c;
			font-size: 13.5px;
			font-weight: 800;
			cursor: pointer;
			transition: background 0.16s ease;
		}
		.dnth-pro10-dl-all:hover {
			background: #7dd3fc;
		}
		.dnth-pro10-clear {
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
		.dnth-pro10-clear:hover {
			border-color: #f87171;
			color: #fca5a5;
		}

		/* Queue Items */
		.dnth-pro10-list {
			display: flex;
			flex-direction: column;
			gap: 10px;
			margin-top: 18px;
		}
		.dnth-pro10-row {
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
			transition: border-color 0.15s ease;
		}
		.dnth-pro10-row:hover {
			border-color: #7dd3fc;
		}
		.dnth-pro10-row-left {
			display: flex;
			align-items: center;
			gap: 12px;
			min-width: 220px;
			flex: 1;
		}
		.dnth-pro10-thumb {
			width: 52px;
			height: 52px;
			border-radius: 10px;
			object-fit: cover;
			border: 1px solid #e2e8f0;
			background: repeating-conic-gradient(#e2e8f0 0% 25%, #ffffff 0% 50%) 50% / 10px 10px;
			flex-shrink: 0;
		}
		.dnth-pro10-name {
			margin: 0 0 3px;
			font-size: 14px;
			font-weight: 800;
			color: #0f172a;
			word-break: break-word;
		}
		.dnth-pro10-meta {
			font-size: 12px;
			font-weight: 600;
			color: #64748b;
		}
		.dnth-pro10-row-right {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		@media (max-width: 600px) {
			.dnth-pro10-row-right {
				width: 100%;
			}
		}
		.dnth-pro10-sizes {
			font-size: 12.5px;
			font-weight: 700;
			color: #0f172a;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			padding: 6px 11px;
			border-radius: 9px;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-pro10-sizes del {
			color: #94a3b8;
			margin-right: 4px;
		}
		.dnth-pro10-saved-pill {
			padding: 5px 10px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 800;
			background: #dcfce7;
			color: #15803d;
		}
		.dnth-pro10-saved-pill.is-flat,
		.dnth-pro10-saved-pill.is-pending {
			background: #f1f5f9;
			color: #475569;
		}
		.dnth-pro10-small-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			padding: 8px 12px;
			min-height: 36px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-pro10-small-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-pro10-small-btn.is-remove:hover {
			border-color: #ef4444;
			color: #dc2626;
		}
		.dnth-pro10-dl-one {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			padding: 8px 15px;
			min-height: 36px;
			border-radius: 10px;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			text-decoration: none;
			transition: background 0.15s ease;
		}
		.dnth-pro10-dl-one:hover {
			background: #0284c7;
			color: #ffffff;
		}

		/* Interactive Split-Slider Compare Modal */
		.dnth-cmp-modal {
			display: none;
			position: fixed;
			inset: 0;
			z-index: 99999;
			background: rgba(15, 23, 42, 0.8);
			backdrop-filter: blur(4px);
			align-items: center;
			justify-content: center;
			padding: 16px;
		}
		.dnth-cmp-modal.is-open {
			display: flex;
		}
		.dnth-cmp-dialog {
			background: #ffffff;
			border-radius: 22px;
			max-width: 880px;
			width: 100%;
			max-height: 92vh;
			overflow: auto;
			padding: 20px;
			box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
		}
		.dnth-cmp-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding-bottom: 14px;
			margin-bottom: 14px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-cmp-head h3 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cmp-close {
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			padding: 7px 13px;
			min-height: 36px;
			border-radius: 9px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-cmp-stage {
			position: relative;
			width: 100%;
			max-height: 440px;
			overflow: hidden;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: repeating-conic-gradient(#e2e8f0 0% 25%, #ffffff 0% 50%) 50% / 16px 16px;
			user-select: none;
			touch-action: none;
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.dnth-cmp-stage img.is-base {
			display: block;
			max-width: 100%;
			max-height: 440px;
			width: auto;
			height: auto;
			object-fit: contain;
		}
		.dnth-cmp-overlay {
			position: absolute;
			inset: 0;
			overflow: hidden;
			clip-path: inset(0 50% 0 0);
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.dnth-cmp-overlay img {
			display: block;
			max-width: 100%;
			max-height: 440px;
			width: auto;
			height: auto;
			object-fit: contain;
		}
		.dnth-cmp-divider {
			position: absolute;
			top: 0;
			bottom: 0;
			left: 50%;
			width: 2px;
			background: #0284c7;
			box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.8);
			pointer-events: none;
		}
		.dnth-cmp-handle {
			position: absolute;
			top: 50%;
			left: 50%;
			transform: translate(-50%, -50%);
			width: 34px;
			height: 34px;
			border-radius: 999px;
			background: #0284c7;
			color: #ffffff;
			font-size: 12px;
			font-weight: 900;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.4);
		}
		.dnth-cmp-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			margin-top: 12px;
		}
		.dnth-cmp-cap {
			font-size: 12.5px;
			font-weight: 800;
			color: #334155;
		}
		.dnth-cmp-range {
			width: 100%;
			margin-top: 10px;
			accent-color: #0284c7;
			cursor: ew-resize;
		}

		/* SEO Content & Comparison Section */
		.dnth-seo-section {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-seo-grid-2 {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-seo-card h3 {
			margin: 18px 0 8px;
			font-size: 1.05rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-seo-card p,
		.dnth-seo-card li {
			font-size: 0.95rem;
			line-height: 1.72;
			color: #475569;
		}
		.dnth-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-seo-card ol,
		.dnth-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-seo-card li + li {
			margin-top: 8px;
		}
		.dnth-seo-table-wrap {
			overflow-x: auto;
			margin-top: 12px;
		}
		.dnth-seo-table {
			width: 100%;
			border-collapse: collapse;
			font-size: 13.5px;
		}
		.dnth-seo-table th,
		.dnth-seo-table td {
			padding: 11px 13px;
			text-align: left;
			border-bottom: 1px solid #e2e8f0;
			color: #334155;
		}
		.dnth-seo-table th {
			background: #f8fafc;
			font-weight: 800;
			color: #0f172a;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-faq-stack {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-faq-box {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-faq-box[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-faq-box summary {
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
			.dnth-faq-box summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-faq-box summary::-webkit-details-marker {
			display: none;
		}
		.dnth-faq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-faq-q-icon {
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
		.dnth-faq-box[open] .dnth-faq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-faq-chevron {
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
		.dnth-faq-box[open] .dnth-faq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-faq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-faq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-faq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-faq-cta-box {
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
		.dnth-faq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-faq-cta-btn {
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
		.dnth-faq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Bulk convert and compress PNG, JPG, and JPEG images to WebP, AVIF, or JPEG directly in your browser—built for speed, SEO, and privacy.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-pro10-webp">
		<div class="dnth-container">
			<div class="dnth-pro10-card">
				<div class="dnth-pro10-topbar">
					<div class="dnth-pro10-pill-row">
						<span class="dnth-pro10-pill"><?php esc_html_e( 'Bulk ZIP Export Ready', 'devnahian' ); ?></span>
						<span class="dnth-pro10-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-pro10-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-pro10-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-pro10-meta"><?php esc_html_e( 'Supports Drag & Drop, File Picker & Ctrl+V Clipboard Paste', 'devnahian' ); ?></span>
				</div>

				<!-- Controls -->
				<div class="dnth-pro10-controls">
					<div class="dnth-pro10-cbox">
						<div class="dnth-pro10-qtop">
							<span class="dnth-pro10-label"><?php esc_html_e( 'Compression Quality:', 'devnahian' ); ?></span>
							<span class="dnth-pro10-qbadge" id="dnth-webp-quality-label">82%</span>
						</div>
						<input type="range" id="dnth-webp-quality" class="dnth-pro10-slider" min="10" max="100" step="2" value="82" aria-label="<?php esc_attr_e( 'Compression Quality', 'devnahian' ); ?>" />
						<div class="dnth-pro10-presets">
							<button type="button" class="dnth-pro10-preset" data-q="65"><?php esc_html_e( 'Small Size', 'devnahian' ); ?></button>
							<button type="button" class="dnth-pro10-preset is-active" data-q="82"><?php esc_html_e( 'Recommended', 'devnahian' ); ?></button>
							<button type="button" class="dnth-pro10-preset" data-q="94"><?php esc_html_e( 'High Quality', 'devnahian' ); ?></button>
						</div>
					</div>

					<div class="dnth-pro10-cbox">
						<label for="dnth-webp-format" class="dnth-pro10-label"><?php esc_html_e( 'Output Format:', 'devnahian' ); ?></label>
						<select id="dnth-webp-format" class="dnth-pro10-select">
							<option value="image/webp" data-ext="webp" selected><?php esc_html_e( 'WebP (.webp — Best for Web & SEO)', 'devnahian' ); ?></option>
							<option value="image/avif" data-ext="avif"><?php esc_html_e( 'AVIF (.avif — Ultra-Light Next-Gen)', 'devnahian' ); ?></option>
							<option value="image/jpeg" data-ext="jpg"><?php esc_html_e( 'JPEG (.jpg — Standard Photo)', 'devnahian' ); ?></option>
						</select>

						<label for="dnth-webp-suffix" class="dnth-pro10-label"><?php esc_html_e( 'Filename Suffix (Optional):', 'devnahian' ); ?></label>
						<input type="text" id="dnth-webp-suffix" class="dnth-pro10-text-input" value="" placeholder="<?php esc_attr_e( 'e.g. -optimized or -web', 'devnahian' ); ?>" />
					</div>

					<div class="dnth-pro10-cbox">
						<label for="dnth-webp-maxwidth" class="dnth-pro10-label"><?php esc_html_e( 'Max Width Resize:', 'devnahian' ); ?></label>
						<select id="dnth-webp-maxwidth" class="dnth-pro10-select">
							<option value="0"><?php esc_html_e( 'Original Width', 'devnahian' ); ?></option>
							<option value="1920">1920px (Full HD / Banner)</option>
							<option value="1280">1280px (Blog & Article Cover)</option>
							<option value="800">800px (Inline & Card Image)</option>
							<option value="custom"><?php esc_html_e( 'Custom Width (px)...', 'devnahian' ); ?></option>
						</select>
						<div class="dnth-pro10-inline-pair" id="dnth-custom-width-wrap" style="display:none;">
							<input type="number" id="dnth-webp-custom-width" class="dnth-pro10-num-input" min="64" max="6000" step="10" value="1200" aria-label="<?php esc_attr_e( 'Custom max width in pixels', 'devnahian' ); ?>" />
							<span class="dnth-pro10-meta"><?php esc_html_e( 'px (aspect ratio locked)', 'devnahian' ); ?></span>
						</div>
					</div>
				</div>

				<!-- Dropzone -->
				<div class="dnth-pro10-dropzone" id="dnth-webp-dropzone" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Drop multiple images here', 'devnahian' ); ?>">
					<input type="file" id="dnth-webp-input" accept="image/png,image/jpeg,image/jpg,image/gif,image/bmp,image/webp,image/avif" multiple hidden />

					<div class="dnth-pro10-dropicon">
						<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<rect x="3" y="3" width="18" height="18" rx="3"/>
							<circle cx="8.5" cy="8.5" r="1.5"/>
							<path d="m21 15-5-5L5 21"/>
						</svg>
					</div>

					<h2><?php esc_html_e( 'Drop Multiple Images Here or Paste (Ctrl+V)', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Select, paste, or drag up to 100 PNG, JPG, or WebP images, then click Compress to process them locally in your browser.', 'devnahian' ); ?></p>

					<div class="dnth-pro10-btn-row">
						<button type="button" class="dnth-pro10-btn-main" id="dnth-webp-browse-btn">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
							<span><?php esc_html_e( 'Select Images', 'devnahian' ); ?></span>
						</button>
					</div>
				</div>

				<!-- Explicit Compress Trigger Bar -->
				<div class="dnth-pro10-batch-bar" id="dnth-webp-batch-bar">
					<span class="dnth-pro10-batch-info" id="dnth-webp-batch-info">0 image(s) queued</span>
					<button type="button" class="dnth-pro10-compress-btn" id="dnth-webp-compress-btn">
						<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
						<span><?php esc_html_e( 'Compress Images', 'devnahian' ); ?></span>
					</button>
				</div>

				<!-- Status -->
				<div class="dnth-pro10-status" id="dnth-pro10-status"></div>

				<!-- Summary -->
				<div class="dnth-pro10-summary" id="dnth-webp-summary">
					<div class="dnth-pro10-stats">
						<div class="dnth-pro10-stat">
							<span><?php esc_html_e( 'Compressed', 'devnahian' ); ?></span>
							<strong id="dnth-stat-count">0</strong>
						</div>
						<div class="dnth-pro10-stat">
							<span><?php esc_html_e( 'Original Size', 'devnahian' ); ?></span>
							<strong id="dnth-stat-orig">0 KB</strong>
						</div>
						<div class="dnth-pro10-stat">
							<span><?php esc_html_e( 'Compressed Size', 'devnahian' ); ?></span>
							<strong id="dnth-stat-new">0 KB</strong>
						</div>
						<div class="dnth-pro10-stat">
							<span><?php esc_html_e( 'Total Saved', 'devnahian' ); ?></span>
							<strong id="dnth-stat-saved" class="is-green">0%</strong>
						</div>
					</div>

					<div class="dnth-pro10-summary-actions">
						<button type="button" class="dnth-pro10-dl-all" id="dnth-webp-dl-all">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
							<span><?php esc_html_e( 'Download All (.ZIP)', 'devnahian' ); ?></span>
						</button>
						<button type="button" class="dnth-pro10-clear" id="dnth-webp-clear-all">
							<?php esc_html_e( 'Clear All', 'devnahian' ); ?>
						</button>
					</div>
				</div>

				<!-- Queue List -->
				<div class="dnth-pro10-list" id="dnth-webp-list"></div>
			</div>

			<!-- Rich SEO & Google Search Optimization Guide -->
			<div class="dnth-seo-section">
				<div class="dnth-seo-card">
					<h2><?php esc_html_e( 'How to Convert & Compress Images in Bulk for Faster Websites', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Oversized PNG and JPEG files slow down page rendering, consume extra mobile bandwidth, and hurt user experience. This bulk image converter runs 100% inside your browser so you can optimize multiple images at once without uploading private or client media to external servers.', 'devnahian' ); ?></p>
					<ol>
						<li><strong><?php esc_html_e( 'Choose Quality, Format & Width:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select WebP or AVIF for modern web speed or JPEG for standard photo compatibility, pick a quality preset (82% Recommended), and optionally set a max width such as 1280px or a custom pixel width.', 'devnahian' ); ?></li>
						<li><strong><?php esc_html_e( 'Queue Images & Click Compress:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select, drop, or paste (Ctrl+V) your PNG/JPG files, then click Compress Images to encode them locally.', 'devnahian' ); ?></li>
						<li><strong><?php esc_html_e( 'Inspect Quality or Download ZIP:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use the Before/After split slider to verify sharpness, copy to clipboard, download single files, or click Download All (.ZIP).', 'devnahian' ); ?></li>
					</ol>
				</div>

				<div class="dnth-seo-grid-2">
					<div class="dnth-seo-card">
						<h2><?php esc_html_e( 'Why WebP Optimization Helps SEO & Core Web Vitals', 'devnahian' ); ?></h2>
						<p><?php esc_html_e( 'Fast-loading pages keep visitors engaged and reduce abandonment—especially on mobile connections. When a hero banner or featured photo is the Largest Contentful Paint (LCP) element on a page, cutting its byte weight helps the main visual appear sooner.', 'devnahian' ); ?></p>
						<p><?php esc_html_e( 'Pair smaller WebP files with sensible dimensions so browsers do not download oversized images only to shrink them into a smaller container.', 'devnahian' ); ?></p>
						<h3><?php esc_html_e( 'Checklist for WordPress & Web Publishing', 'devnahian' ); ?></h3>
						<ul>
							<li><?php esc_html_e( 'Name files descriptively before uploading (for example, wordpress-speed-checklist.webp instead of IMG_4821.png).', 'devnahian' ); ?></li>
							<li><?php esc_html_e( 'Set explicit width and height attributes or aspect-ratio styling to avoid layout shifts (CLS).', 'devnahian' ); ?></li>
							<li><?php esc_html_e( 'Add concise, descriptive alt text tailored to each image’s role on the page.', 'devnahian' ); ?></li>
						</ul>
					</div>

					<div class="dnth-seo-card">
						<h2><?php esc_html_e( 'Format & Quality Guide for Web Projects', 'devnahian' ); ?></h2>
						<p><?php esc_html_e( 'Different pages and graphics benefit from different balance points between file size and visual sharpness:', 'devnahian' ); ?></p>
						<div class="dnth-seo-table-wrap">
							<table class="dnth-seo-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'Setting / Format', 'devnahian' ); ?></th>
										<th><?php esc_html_e( 'Best For', 'devnahian' ); ?></th>
										<th><?php esc_html_e( 'Practical Trade-Off', 'devnahian' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><strong>WebP @ 82%</strong></td>
										<td><?php esc_html_e( 'Blog images, UI cards, banners & general web assets', 'devnahian' ); ?></td>
										<td><?php esc_html_e( 'Strong size savings with crisp visual quality', 'devnahian' ); ?></td>
									</tr>
									<tr>
										<td><strong>WebP @ 65%</strong></td>
										<td><?php esc_html_e( 'Heavy image galleries & mobile-first pages', 'devnahian' ); ?></td>
										<td><?php esc_html_e( 'Smallest file size; check fine gradients closely', 'devnahian' ); ?></td>
									</tr>
									<tr>
										<td><strong>WebP @ 94%</strong></td>
										<td><?php esc_html_e( 'Detailed screenshots, diagrams & design showcases', 'devnahian' ); ?></td>
										<td><?php esc_html_e( 'Higher fidelity with moderate size reduction', 'devnahian' ); ?></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-faq-stack" id="dnth-webp-faq">
						<details class="dnth-faq-box" open>
							<summary>
								<span class="dnth-faq-q-left">
									<span class="dnth-faq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my images uploaded to a server when using this WebP converter?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-faq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-faq-answer">
								<p><?php esc_html_e( 'No. Every image is decoded, resized, and encoded locally inside your browser using HTML5 Canvas. Nothing is uploaded to a remote server.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-faq-box">
							<summary>
								<span class="dnth-faq-q-left">
									<span class="dnth-faq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
									</span>
									<span><?php esc_html_e( 'Why should I convert PNG and JPG images to WebP for SEO?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-faq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-faq-answer">
								<p><?php esc_html_e( 'WebP files are generally much lighter than PNG and JPEG at comparable visual quality, helping pages load faster on mobile networks and supporting healthier Core Web Vitals.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-faq-box">
							<summary>
								<span class="dnth-faq-q-left">
									<span class="dnth-faq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/></svg>
									</span>
									<span><?php esc_html_e( 'What WebP quality setting is best for websites and WordPress?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-faq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-faq-answer">
								<p><?php esc_html_e( 'A quality value around 80%–85% (82% Recommended) works well for most web pages, balancing sharp visuals with small byte size.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-faq-box">
							<summary>
								<span class="dnth-faq-q-left">
									<span class="dnth-faq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 3H3v18h18V3z"/><path d="M9 9h6v6H9z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I resize images to a custom width without distorting proportions?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-faq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-faq-answer">
								<p><?php esc_html_e( 'Yes. Choosing a preset width or entering a custom pixel width scales the height proportionally so your image never stretches.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-faq-box">
							<summary>
								<span class="dnth-faq-q-left">
									<span class="dnth-faq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request a custom WordPress optimization or tailored browser tool?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-faq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-faq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress speed optimization, bespoke client-side utilities, or dedicated web development support for your site, reach out directly.', 'devnahian' ); ?></p>
								<div class="dnth-faq-cta-box">
									<span class="dnth-faq-cta-text"><?php esc_html_e( 'Need custom WordPress speed tuning or a tailored tool?', 'devnahian' ); ?></span>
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

	<!-- Interactive Split-Slider Visual Compare Modal -->
	<div class="dnth-cmp-modal" id="dnth-cmp-modal" role="dialog" aria-modal="true" aria-labelledby="dnth-cmp-title">
		<div class="dnth-cmp-dialog">
			<div class="dnth-cmp-head">
				<h3 id="dnth-cmp-title"><?php esc_html_e( 'Before vs. After Visual Comparison', 'devnahian' ); ?></h3>
				<button type="button" class="dnth-cmp-close" id="dnth-cmp-close"><?php esc_html_e( 'Close', 'devnahian' ); ?></button>
			</div>
			<div class="dnth-cmp-stage" id="dnth-cmp-stage">
				<img class="is-base" id="dnth-cmp-new-img" src="" alt="Compressed preview" />
				<div class="dnth-cmp-overlay" id="dnth-cmp-overlay">
					<img id="dnth-cmp-orig-img" src="" alt="Original preview" />
				</div>
				<div class="dnth-cmp-divider" id="dnth-cmp-divider">
					<div class="dnth-cmp-handle">&#8596;</div>
				</div>
			</div>
			<input type="range" id="dnth-cmp-range" class="dnth-cmp-range" min="0" max="100" value="50" aria-label="<?php esc_attr_e( 'Before and after split slider', 'devnahian' ); ?>" />
			<div class="dnth-cmp-bar">
				<span class="dnth-cmp-cap" id="dnth-cmp-orig-cap">Left: Original</span>
				<span class="dnth-cmp-cap" id="dnth-cmp-new-cap">Right: Compressed</span>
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

			var dropzone = document.getElementById('dnth-webp-dropzone');
			var fileInput = document.getElementById('dnth-webp-input');
			var browseBtn = document.getElementById('dnth-webp-browse-btn');
			var qualityInput = document.getElementById('dnth-webp-quality');
			var qualityLabel = document.getElementById('dnth-webp-quality-label');
			var presetBtns = document.querySelectorAll('.dnth-pro10-preset');
			var formatSelect = document.getElementById('dnth-webp-format');
			var suffixInput = document.getElementById('dnth-webp-suffix');
			var maxWidthSelect = document.getElementById('dnth-webp-maxwidth');
			var customWidthWrap = document.getElementById('dnth-custom-width-wrap');
			var customWidthInput = document.getElementById('dnth-webp-custom-width');
			var batchBar = document.getElementById('dnth-webp-batch-bar');
			var batchInfo = document.getElementById('dnth-webp-batch-info');
			var compressBtn = document.getElementById('dnth-webp-compress-btn');
			var statusBox = document.getElementById('dnth-pro10-status');
			var summaryBar = document.getElementById('dnth-webp-summary');
			var listWrap = document.getElementById('dnth-webp-list');
			var statCount = document.getElementById('dnth-stat-count');
			var statOrig = document.getElementById('dnth-stat-orig');
			var statNew = document.getElementById('dnth-stat-new');
			var statSaved = document.getElementById('dnth-stat-saved');
			var dlAllBtn = document.getElementById('dnth-webp-dl-all');
			var clearAllBtn = document.getElementById('dnth-webp-clear-all');
			var faqDetails = document.querySelectorAll('#dnth-webp-faq details.dnth-faq-box');

			var cmpModal = document.getElementById('dnth-cmp-modal');
			var cmpClose = document.getElementById('dnth-cmp-close');
			var cmpStage = document.getElementById('dnth-cmp-stage');
			var cmpOverlay = document.getElementById('dnth-cmp-overlay');
			var cmpDivider = document.getElementById('dnth-cmp-divider');
			var cmpRange = document.getElementById('dnth-cmp-range');
			var cmpOrigImg = document.getElementById('dnth-cmp-orig-img');
			var cmpNewImg = document.getElementById('dnth-cmp-new-img');
			var cmpOrigCap = document.getElementById('dnth-cmp-orig-cap');
			var cmpNewCap = document.getElementById('dnth-cmp-new-cap');

			var settingsKey = 'dnth_bulk_webp_settings_v1';
			var MAX_BATCH_FILES = 100;
			var isCompressing = false;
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
						quality: qualityInput ? qualityInput.value : '82',
						format: formatSelect ? formatSelect.value : 'image/webp',
						suffix: suffixInput ? suffixInput.value : '',
						maxWidth: maxWidthSelect ? maxWidthSelect.value : '0',
						customWidth: customWidthInput ? customWidthInput.value : '1200'
					}));
				} catch (e) {}
			}

			function loadLocalSettings() {
				try {
					var raw = localStorage.getItem(settingsKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (qualityInput && typeof st.quality === 'string') {
						qualityInput.value = st.quality;
						if (qualityLabel) qualityLabel.textContent = st.quality + '%';
						syncPresetButtons(st.quality);
					}
					if (formatSelect && typeof st.format === 'string') formatSelect.value = st.format;
					if (suffixInput && typeof st.suffix === 'string') suffixInput.value = st.suffix;
					if (maxWidthSelect && typeof st.maxWidth === 'string') {
						maxWidthSelect.value = st.maxWidth;
						if (customWidthWrap) customWidthWrap.style.display = (st.maxWidth === 'custom') ? 'flex' : 'none';
					}
					if (customWidthInput && typeof st.customWidth === 'string') customWidthInput.value = st.customWidth;
				} catch (e) {}
			}

			function setSplitPos(pct) {
				var p = Math.max(0, Math.min(100, Number(pct) || 50));
				if (cmpOverlay) cmpOverlay.style.clipPath = 'inset(0 ' + (100 - p) + '% 0 0)';
				if (cmpDivider) cmpDivider.style.left = p + '%';
				if (cmpRange) cmpRange.value = String(p);
			}

			if (cmpRange) {
				cmpRange.addEventListener('input', function() {
					setSplitPos(cmpRange.value);
				});
			}

			if (cmpStage) {
				var moveSplit = function(clientX) {
					var rect = cmpStage.getBoundingClientRect();
					if (!rect.width) return;
					var pct = ((clientX - rect.left) / rect.width) * 100;
					setSplitPos(pct);
				};
				cmpStage.addEventListener('pointerdown', function(e) {
					moveSplit(e.clientX);
					var onMove = function(ev) { moveSplit(ev.clientX); };
					var onUp = function() {
						window.removeEventListener('pointermove', onMove);
						window.removeEventListener('pointerup', onUp);
					};
					window.addEventListener('pointermove', onMove);
					window.addEventListener('pointerup', onUp);
				});
			}

			// Pure client-side ZIP builder (STORE method with CRC-32)
			var crcTable = (function() {
				var table = new Uint32Array(256);
				for (var i = 0; i < 256; i++) {
					var c = i;
					for (var k = 0; k < 8; k++) {
						c = (c & 1) ? (0xedb88320 ^ (c >>> 1)) : (c >>> 1);
					}
					table[i] = c >>> 0;
				}
				return table;
			})();

			function computeCrc32(bytes) {
				var crc = 0xffffffff;
				for (var i = 0; i < bytes.length; i++) {
					crc = crcTable[(crc ^ bytes[i]) & 0xff] ^ (crc >>> 8);
				}
				return (crc ^ 0xffffffff) >>> 0;
			}

			function buildZipBlob(entries) {
				var encoder = new TextEncoder();
				var localChunks = [];
				var centralChunks = [];
				var offset = 0;

				entries.forEach(function(entry) {
					var nameBytes = encoder.encode(entry.name);
					var dataBytes = entry.bytes;
					var crc = computeCrc32(dataBytes);
					var size = dataBytes.length;

					var localHdr = new Uint8Array(30 + nameBytes.length);
					var lv = new DataView(localHdr.buffer);
					lv.setUint32(0, 0x04034b50, true);
					lv.setUint16(4, 20, true);
					lv.setUint16(6, 0x0800, true);
					lv.setUint16(8, 0, true);
					lv.setUint16(10, 0, true);
					lv.setUint16(12, 0, true);
					lv.setUint32(14, crc, true);
					lv.setUint32(18, size, true);
					lv.setUint32(22, size, true);
					lv.setUint16(26, nameBytes.length, true);
					lv.setUint16(28, 0, true);
					localHdr.set(nameBytes, 30);

					localChunks.push(localHdr);
					localChunks.push(dataBytes);

					var centralHdr = new Uint8Array(46 + nameBytes.length);
					var cv = new DataView(centralHdr.buffer);
					cv.setUint32(0, 0x02014b50, true);
					cv.setUint16(4, 20, true);
					cv.setUint16(6, 20, true);
					cv.setUint16(8, 0x0800, true);
					cv.setUint16(10, 0, true);
					cv.setUint16(12, 0, true);
					cv.setUint16(14, 0, true);
					cv.setUint32(16, crc, true);
					cv.setUint32(20, size, true);
					cv.setUint32(24, size, true);
					cv.setUint16(28, nameBytes.length, true);
					cv.setUint16(30, 0, true);
					cv.setUint16(32, 0, true);
					cv.setUint16(34, 0, true);
					cv.setUint16(36, 0, true);
					cv.setUint32(38, 0, true);
					cv.setUint32(42, offset, true);
					centralHdr.set(nameBytes, 46);

					centralChunks.push(centralHdr);
					offset += localHdr.length + dataBytes.length;
				});

				var centralSize = centralChunks.reduce(function(acc, arr) { return acc + arr.length; }, 0);
				var eocd = new Uint8Array(22);
				var ev = new DataView(eocd.buffer);
				ev.setUint32(0, 0x06054b50, true);
				ev.setUint16(4, 0, true);
				ev.setUint16(6, 0, true);
				ev.setUint16(8, entries.length, true);
				ev.setUint16(10, entries.length, true);
				ev.setUint32(12, centralSize, true);
				ev.setUint32(16, offset, true);
				ev.setUint16(20, 0, true);

				return new Blob(localChunks.concat(centralChunks, [eocd]), { type: 'application/zip' });
			}

			function getSelectedMime() {
				return formatSelect ? (formatSelect.value || 'image/webp') : 'image/webp';
			}

			function getSelectedExt() {
				if (!formatSelect || !formatSelect.options || formatSelect.selectedIndex < 0) {
					return 'webp';
				}
				var opt = formatSelect.options[formatSelect.selectedIndex];
				return (opt && opt.getAttribute('data-ext')) ? opt.getAttribute('data-ext') : 'webp';
			}

			function getTargetMaxWidth() {
				if (!maxWidthSelect) return 0;
				if (maxWidthSelect.value === 'custom') {
					var cw = customWidthInput ? parseInt(customWidthInput.value, 10) : 0;
					return (!isNaN(cw) && cw >= 32) ? cw : 0;
				}
				var pw = parseInt(maxWidthSelect.value, 10);
				return (!isNaN(pw) && pw > 0) ? pw : 0;
			}

			function escapeHtml(str) {
				return String(str || '')
					.replace(/&/g, '&amp;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;')
					.replace(/"/g, '&quot;');
			}

			function formatBytes(bytes) {
				if (!bytes || bytes <= 0) return '0 B';
				var k = 1024;
				var sizes = ['B', 'KB', 'MB', 'GB'];
				var i = Math.floor(Math.log(bytes) / Math.log(k));
				return parseFloat((bytes / Math.pow(k, i)).toFixed(i > 1 ? 2 : 1)) + ' ' + sizes[i];
			}

			function sanitizeSlugPart(raw) {
				return String(raw || '')
					.toLowerCase()
					.replace(/[^a-z0-9-_]+/g, '-')
					.replace(/-+/g, '-')
					.replace(/^-+|-+$/g, '');
			}

			function buildUniqueOutputName(origName, currentIndex, allItems) {
				var rawBase = String(origName || 'image').replace(/\.[^/.]+$/, '');
				var base = sanitizeSlugPart(rawBase) || 'image';
				var suffix = suffixInput ? sanitizeSlugPart(suffixInput.value) : '';
				var ext = getSelectedExt();
				var stem = suffix ? (base + '-' + suffix) : base;
				var candidate = stem + '.' + ext;
				var used = {};

				allItems.forEach(function(it, idx) {
					if (idx !== currentIndex && it.outName) {
						used[it.outName.toLowerCase()] = true;
					}
				});

				if (!used[candidate.toLowerCase()]) {
					return candidate;
				}

				var counter = 2;
				while (used[(stem + '-' + counter + '.' + ext).toLowerCase()]) {
					counter++;
				}
				return stem + '-' + counter + '.' + ext;
			}

			function isSupportedImage(file) {
				if (!file) return false;
				if (file.type && /^image\/(png|jpeg|jpg|gif|bmp|webp|avif)$/i.test(file.type)) {
					return true;
				}
				return /\.(png|jpe?g|gif|bmp|webp|avif)$/i.test(file.name || '');
			}

			function showStatus(msg) {
				if (!statusBox) return;
				if (!msg) {
					statusBox.classList.remove('is-visible');
					statusBox.textContent = '';
				} else {
					statusBox.textContent = msg;
					statusBox.classList.add('is-visible');
				}
			}

			function syncPresetButtons(val) {
				presetBtns.forEach(function(btn) {
					btn.classList.toggle('is-active', parseInt(btn.getAttribute('data-q'), 10) === parseInt(val, 10));
				});
			}

			function convertSingleEntry(entry, index) {
				return new Promise(function(resolve) {
					var quality = parseInt(qualityInput.value, 10) / 100;
					var maxW = getTargetMaxWidth();
					var mime = getSelectedMime();

					var targetW = entry.origWidth;
					var targetH = entry.origHeight;

					if (maxW > 0 && targetW > maxW) {
						var ratio = maxW / targetW;
						targetW = maxW;
						targetH = Math.max(1, Math.round(targetH * ratio));
					}

					var canvas = document.createElement('canvas');
					canvas.width = targetW;
					canvas.height = targetH;
					var ctx = canvas.getContext('2d');
					ctx.imageSmoothingEnabled = true;
					ctx.imageSmoothingQuality = 'high';

					if (mime === 'image/jpeg') {
						ctx.fillStyle = '#ffffff';
						ctx.fillRect(0, 0, targetW, targetH);
					}

					ctx.drawImage(entry.img, 0, 0, targetW, targetH);

					canvas.toBlob(function(blob) {
						if (!blob && mime === 'image/avif') {
							canvas.toBlob(function(fallbackBlob) {
								if (entry.blobUrl) URL.revokeObjectURL(entry.blobUrl);
								entry.outBlob = fallbackBlob;
								entry.outSize = fallbackBlob ? fallbackBlob.size : 0;
								entry.blobUrl = fallbackBlob ? URL.createObjectURL(fallbackBlob) : '';
								entry.outWidth = targetW;
								entry.outHeight = targetH;
								entry.outName = buildUniqueOutputName(entry.file.name, index, items).replace(/\.avif$/i, '.webp');
								resolve();
							}, 'image/webp', quality);
							return;
						}

						if (entry.blobUrl) {
							URL.revokeObjectURL(entry.blobUrl);
						}
						entry.outBlob = blob;
						entry.outSize = blob ? blob.size : 0;
						entry.blobUrl = blob ? URL.createObjectURL(blob) : '';
						entry.outWidth = targetW;
						entry.outHeight = targetH;
						entry.outName = buildUniqueOutputName(entry.file.name, index, items);
						resolve();
					}, mime, quality);
				});
			}

			function renderAll() {
				if (!items.length) {
					batchBar.classList.remove('is-visible');
					summaryBar.classList.remove('is-visible');
					listWrap.innerHTML = '';
					return;
				}

				batchBar.classList.add('is-visible');
				var pendingCount = items.filter(function(it) { return !it.outBlob; }).length;
				var doneItems = items.filter(function(it) { return !!it.outBlob; });

				if (batchInfo) {
					if (pendingCount > 0) {
						batchInfo.textContent = items.length + ' image(s) in queue (' + pendingCount + ' ready to compress)';
					} else {
						batchInfo.textContent = items.length + ' image(s) compressed and ready';
					}
				}
				if (compressBtn) {
					compressBtn.disabled = isCompressing || pendingCount === 0;
				}

				if (!doneItems.length) {
					summaryBar.classList.remove('is-visible');
				} else {
					summaryBar.classList.add('is-visible');
				}

				var totalOrig = 0;
				var totalNew = 0;
				var html = '';

				items.forEach(function(item, idx) {
					var isDone = !!item.outBlob;
					if (isDone) {
						totalOrig += item.file.size;
						totalNew += item.outSize;
					}

					var diff = isDone ? (item.file.size - item.outSize) : 0;
					var pct = (isDone && item.file.size > 0) ? Math.round((diff / item.file.size) * 100) : 0;
					var badgeCls = !isDone ? 'is-pending' : (pct > 0 ? '' : 'is-flat');
					var badgeText = !isDone ? 'Queued' : (pct > 0 ? ('-' + pct + '% smaller') : 'Same size');

					html += '<div class="dnth-pro10-row">';
					html += '<div class="dnth-pro10-row-left">';
					html += '<img class="dnth-pro10-thumb" src="' + escapeHtml(isDone ? item.blobUrl : item.previewUrl) + '" alt="" loading="lazy" />';
					html += '<div>';
					html += '<p class="dnth-pro10-name">' + escapeHtml(isDone ? item.outName : item.file.name) + '</p>';
					html += '<div class="dnth-pro10-meta">';
					if (isDone) {
						html += '<span>' + item.outWidth + ' &times; ' + item.outHeight + ' px • ' + escapeHtml(item.file.name) + '</span>';
					} else {
						html += '<span>' + item.origWidth + ' &times; ' + item.origHeight + ' px • ' + formatBytes(item.file.size) + '</span>';
					}
					html += '</div>';
					html += '</div>';
					html += '</div>';

					html += '<div class="dnth-pro10-row-right">';
					if (isDone) {
						html += '<div class="dnth-pro10-sizes"><del>' + formatBytes(item.file.size) + '</del> &rarr; ' + formatBytes(item.outSize) + '</div>';
					}
					html += '<span class="dnth-pro10-saved-pill ' + badgeCls + '">' + escapeHtml(badgeText) + '</span>';
					if (isDone) {
						html += '<button type="button" class="dnth-pro10-small-btn js-cmp-webp" data-idx="' + idx + '">Compare</button>';
						html += '<button type="button" class="dnth-pro10-small-btn js-copy-webp" data-idx="' + idx + '">Copy PNG</button>';
						html += '<a class="dnth-pro10-dl-one" href="' + escapeHtml(item.blobUrl) + '" download="' + escapeHtml(item.outName) + '">Download</a>';
					}
					html += '<button type="button" class="dnth-pro10-small-btn is-remove js-remove-webp" data-idx="' + idx + '" aria-label="Remove item">&times;</button>';
					html += '</div>';
					html += '</div>';
				});

				listWrap.innerHTML = html;

				var totalDiff = totalOrig - totalNew;
				var totalPct = totalOrig > 0 ? Math.max(0, Math.round((totalDiff / totalOrig) * 100)) : 0;

				statCount.textContent = doneItems.length;
				statOrig.textContent = formatBytes(totalOrig);
				statNew.textContent = formatBytes(totalNew);
				statSaved.textContent = totalPct + '% (' + formatBytes(Math.max(0, totalDiff)) + ')';
			}

			function recompressAlreadyConverted() {
				saveLocalSettings();
				var convertedIndices = [];
				items.forEach(function(it, idx) {
					if (it.outBlob) convertedIndices.push(idx);
				});
				if (!convertedIndices.length || isCompressing) return;

				isCompressing = true;
				if (compressBtn) compressBtn.disabled = true;
				showStatus('Updating ' + convertedIndices.length + ' compressed image(s)...');

				Promise.all(convertedIndices.map(function(idx) {
					return convertSingleEntry(items[idx], idx);
				})).then(function() {
					isCompressing = false;
					showStatus('');
					renderAll();
				});
			}

			function runCompressAction() {
				if (isCompressing || !items.length) return;
				var pendingIndices = [];
				items.forEach(function(it, idx) {
					if (!it.outBlob) pendingIndices.push(idx);
				});
				if (!pendingIndices.length) return;

				recordToolUsage();
				isCompressing = true;
				if (compressBtn) compressBtn.disabled = true;
				showStatus('Compressing ' + pendingIndices.length + ' image(s)...');

				Promise.all(pendingIndices.map(function(idx) {
					return convertSingleEntry(items[idx], idx);
				})).then(function() {
					isCompressing = false;
					showStatus('');
					renderAll();
				});
			}

			function queueFileList(fileList) {
				var rawFiles = Array.prototype.slice.call(fileList || []).filter(isSupportedImage);

				if (!rawFiles.length) {
					showStatus('No supported image files found. Please select PNG, JPG, or JPEG images.');
					setTimeout(function() { showStatus(''); }, 3000);
					return;
				}

				var slotsLeft = Math.max(0, MAX_BATCH_FILES - items.length);
				var files = rawFiles.slice(0, slotsLeft);
				var skipped = rawFiles.length - files.length;

				if (!files.length) {
					showStatus('Batch limit reached (' + MAX_BATCH_FILES + ' images). Clear or remove items first.');
					setTimeout(function() { showStatus(''); }, 3500);
					return;
				}

				showStatus('Loading ' + files.length + ' image(s) into queue...');

				var loaders = files.map(function(file) {
					return new Promise(function(resolve) {
						var objUrl = URL.createObjectURL(file);
						var img = new Image();
						img.onload = function() {
							items.push({
								file: file,
								previewUrl: objUrl,
								img: img,
								origWidth: img.naturalWidth || img.width,
								origHeight: img.naturalHeight || img.height,
								outBlob: null,
								outSize: 0,
								blobUrl: '',
								outWidth: 0,
								outHeight: 0,
								outName: ''
							});
							resolve();
						};
						img.onerror = function() {
							URL.revokeObjectURL(objUrl);
							resolve();
						};
						img.src = objUrl;
					});
				});

				Promise.all(loaders).then(function() {
					if (skipped > 0) {
						showStatus('Added ' + files.length + ' image(s) to queue (' + skipped + ' skipped due to ' + MAX_BATCH_FILES + '-image batch cap). Click Compress Images to process.');
					} else {
						showStatus(items.length + ' image(s) queued. Click "Compress Images" to convert.');
					}
					renderAll();
				});
			}

			loadLocalSettings();

			document.addEventListener('paste', function(e) {
				if (!e.clipboardData || !e.clipboardData.items) return;
				var pastedFiles = [];
				for (var i = 0; i < e.clipboardData.items.length; i++) {
					var item = e.clipboardData.items[i];
					if (item.type && item.type.indexOf('image/') === 0) {
						var f = item.getAsFile();
						if (f) pastedFiles.push(f);
					}
				}
				if (pastedFiles.length) {
					queueFileList(pastedFiles);
				}
			});

			if (compressBtn) {
				compressBtn.addEventListener('click', runCompressAction);
			}

			if (cmpClose && cmpModal) {
				cmpClose.addEventListener('click', function() { cmpModal.classList.remove('is-open'); });
				cmpModal.addEventListener('click', function(e) {
					if (e.target === cmpModal) cmpModal.classList.remove('is-open');
				});
				document.addEventListener('keydown', function(e) {
					if (e.key === 'Escape' && cmpModal.classList.contains('is-open')) {
						cmpModal.classList.remove('is-open');
					}
				});
			}

			if (listWrap) {
				listWrap.addEventListener('click', function(e) {
					var cmpBtn = e.target.closest('.js-cmp-webp');
					if (cmpBtn && cmpModal) {
						var idx = parseInt(cmpBtn.getAttribute('data-idx'), 10);
						var target = items[idx];
						if (target && target.outBlob) {
							if (cmpOrigImg) cmpOrigImg.src = target.previewUrl;
							if (cmpNewImg) cmpNewImg.src = target.blobUrl;
							if (cmpOrigCap) cmpOrigCap.textContent = 'Left: Original (' + formatBytes(target.file.size) + ' • ' + target.origWidth + '×' + target.origHeight + ')';
							if (cmpNewCap) cmpNewCap.textContent = 'Right: Compressed (' + formatBytes(target.outSize) + ' • ' + target.outWidth + '×' + target.outHeight + ')';
							setSplitPos(50);
							cmpModal.classList.add('is-open');
						}
						return;
					}

					var copyBtn = e.target.closest('.js-copy-webp');
					if (copyBtn) {
						var cIdx = parseInt(copyBtn.getAttribute('data-idx'), 10);
						var target = items[cIdx];
						if (target && target.outBlob && navigator.clipboard && window.ClipboardItem) {
							recordToolUsage();
							var tempImg = new Image();
							tempImg.onload = function() {
								var c = document.createElement('canvas');
								c.width = target.outWidth;
								c.height = target.outHeight;
								c.getContext('2d').drawImage(tempImg, 0, 0);
								c.toBlob(function(pngBlob) {
									if (!pngBlob) return;
									navigator.clipboard.write([
										new ClipboardItem({ 'image/png': pngBlob })
									]).then(function() {
										copyBtn.textContent = 'Copied!';
										setTimeout(function() { copyBtn.textContent = 'Copy PNG'; }, 1400);
									}).catch(function() {
										copyBtn.textContent = 'Unavailable';
										setTimeout(function() { copyBtn.textContent = 'Copy PNG'; }, 1400);
									});
								}, 'image/png');
							};
							tempImg.src = target.blobUrl;
						}
						return;
					}

					var remBtn = e.target.closest('.js-remove-webp');
					if (remBtn) {
						var rIdx = parseInt(remBtn.getAttribute('data-idx'), 10);
						if (items[rIdx]) {
							if (items[rIdx].previewUrl) URL.revokeObjectURL(items[rIdx].previewUrl);
							if (items[rIdx].blobUrl) URL.revokeObjectURL(items[rIdx].blobUrl);
						}
						items.splice(rIdx, 1);
						renderAll();
					}
				});
			}

			presetBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var q = btn.getAttribute('data-q');
					qualityInput.value = q;
					qualityLabel.textContent = q + '%';
					syncPresetButtons(q);
					recompressAlreadyConverted();
				});
			});

			if (qualityInput && qualityLabel) {
				qualityInput.addEventListener('input', function() {
					qualityLabel.textContent = qualityInput.value + '%';
					syncPresetButtons(qualityInput.value);
				});
				qualityInput.addEventListener('change', recompressAlreadyConverted);
			}

			if (formatSelect) {
				formatSelect.addEventListener('change', recompressAlreadyConverted);
			}

			if (suffixInput) {
				suffixInput.addEventListener('input', recompressAlreadyConverted);
			}

			if (maxWidthSelect) {
				maxWidthSelect.addEventListener('change', function() {
					if (customWidthWrap) {
						customWidthWrap.style.display = (maxWidthSelect.value === 'custom') ? 'flex' : 'none';
					}
					recompressAlreadyConverted();
				});
			}

			if (customWidthInput) {
				customWidthInput.addEventListener('change', recompressAlreadyConverted);
			}

			if (browseBtn && fileInput) {
				browseBtn.addEventListener('click', function(e) {
					e.stopPropagation();
					fileInput.click();
				});
			}

			if (dropzone && fileInput) {
				dropzone.addEventListener('click', function() {
					fileInput.click();
				});
				dropzone.addEventListener('keydown', function(e) {
					if (e.key === 'Enter' || e.key === ' ') {
						e.preventDefault();
						fileInput.click();
					}
				});
				dropzone.addEventListener('dragover', function(e) {
					e.preventDefault();
					dropzone.classList.add('is-dragover');
				});
				dropzone.addEventListener('dragleave', function() {
					dropzone.classList.remove('is-dragover');
				});
				dropzone.addEventListener('drop', function(e) {
					e.preventDefault();
					dropzone.classList.remove('is-dragover');
					if (e.dataTransfer && e.dataTransfer.files) {
						queueFileList(e.dataTransfer.files);
					}
				});

				fileInput.addEventListener('change', function() {
					if (fileInput.files) {
						queueFileList(fileInput.files);
						fileInput.value = '';
					}
				});
			}

			if (dlAllBtn) {
				dlAllBtn.addEventListener('click', function() {
					var readyItems = items.filter(function(it) { return !!it.outBlob; });
					if (!readyItems.length) return;

					recordToolUsage();
					showStatus('Building ZIP archive...');
					Promise.all(readyItems.map(function(item) {
						return item.outBlob.arrayBuffer().then(function(buf) {
							return {
								name: item.outName,
								bytes: new Uint8Array(buf)
							};
						});
					})).then(function(zipEntries) {
						var zipBlob = buildZipBlob(zipEntries);
						var zipUrl = URL.createObjectURL(zipBlob);
						var a = document.createElement('a');
						a.href = zipUrl;
						a.download = 'compressed-images.zip';
						document.body.appendChild(a);
						a.click();
						document.body.removeChild(a);
						setTimeout(function() { URL.revokeObjectURL(zipUrl); }, 2000);
						showStatus('');
					});
				});
			}

			if (clearAllBtn) {
				clearAllBtn.addEventListener('click', function() {
					items.forEach(function(item) {
						if (item.previewUrl) URL.revokeObjectURL(item.previewUrl);
						if (item.blobUrl) URL.revokeObjectURL(item.blobUrl);
					});
					items = [];
					showStatus('');
					renderAll();
				});
			}
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();