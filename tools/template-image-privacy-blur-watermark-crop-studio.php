<?php
/**
 * Template Name: Tool - Image Privacy Blur, Watermark & Social Crop Studio
 * Description: Client-side image privacy pixelate/blur/solid mask tool, custom watermark overlay (including tiled mode) with position & opacity controls, full-resolution cropper (Original, 16:9, 3:2, 4:5, 1:1, 9:16), drag-and-drop & paste support, PNG/WebP export, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Image Privacy Blur, Watermark & Social Crop Studio', 'devnahian' );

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
			'description'         => 'Free online Image Privacy Blur, Watermark & Social Crop Studio. Mask sensitive details with pixelate, blur, or solid blocks, add custom or tiled watermarks, crop for social aspect ratios, and export full-resolution PNG or WebP locally in your browser.',
			'applicationCategory' => 'MultimediaApplication',
			'browserRequirements' => 'Requires JavaScript and HTML5 Canvas. Works in all modern browsers.',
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
				'Interactive drag-to-pixelate, blur, or solid mask privacy redaction on images and screenshots',
				'Custom text watermark with single position or diagonal tiled mode plus opacity control',
				'Full-resolution aspect-ratio cropping for Original, 16:9, 3:2, 4:5, 1:1, and 9:16 layouts',
				'PNG and WebP export with drag-and-drop and clipboard paste support and zero server upload',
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
					'name'           => 'How do I blur or pixelate sensitive areas on an image?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Upload, drag-and-drop, or paste (Ctrl+V) an image onto the canvas, then drag across any sensitive text, ID, or detail to apply a privacy mask locally in your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my screenshots or photos uploaded to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All image masking, watermarking, cropping, and full-resolution exporting happen locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I add a custom or tiled watermark and crop for social media?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Enter custom watermark text, adjust opacity and position (including Tiled Diagonal), and choose Original, 16:9, 3:2, 4:5, 1:1, or 9:16 framing before exporting.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Should I use PNG or WebP when exporting edited images?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Choose PNG for sharp UI screenshots or lossless edges, and WebP for smaller file sizes on websites and social posts.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request a custom media tool or WordPress feature?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom browser tools, WordPress media workflows, or frontend development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-priv-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-priv-wrap { padding: 20px 0 68px; } }
		.dnth-priv-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-priv-card { padding: 16px; border-radius: 20px; } }
		.dnth-priv-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-priv-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-priv-pill {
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
		.dnth-priv-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-priv-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-priv-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-priv-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Controls Bar */
		.dnth-priv-controls {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
			gap: 12px;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) { .dnth-priv-controls { grid-template-columns: 1fr; padding: 12px; border-radius: 14px; } }
		.dnth-priv-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 12px 14px;
			display: flex;
			flex-direction: column;
			gap: 7px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-priv-box label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
		}
		.dnth-priv-val-tag {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11.5px;
			color: #475569;
			font-weight: 700;
		}
		.dnth-priv-input,
		.dnth-priv-select {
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
		.dnth-priv-input:focus, .dnth-priv-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-priv-slider {
			width: 100%;
			max-width: 100%;
			accent-color: #0284c7;
			cursor: pointer;
			min-height: 28px;
		}

		/* Studio Stage */
		.dnth-priv-stage-wrap {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-priv-stage-wrap { padding: 14px; border-radius: 16px; } }
		.dnth-priv-stage-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			margin-bottom: 12px;
		}
		.dnth-priv-stage-btns { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
		@media (max-width: 640px) { .dnth-priv-stage-btns { width: 100%; } }
		.dnth-priv-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 13px;
			min-height: 40px;
			border-radius: 10px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) { .dnth-priv-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-priv-btn:hover,
		.dnth-priv-btn:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-priv-btn.is-primary {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(2, 132, 199, 0.22);
		}
		@media (max-width: 640px) { .dnth-priv-btn.is-primary { width: 100%; } }
		.dnth-priv-btn.is-primary:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-priv-btn.is-saved { background: #15803d; border-color: #15803d; color: #ffffff; }

		.dnth-priv-meta-strip {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #475569;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			margin-bottom: 10px;
		}

		.dnth-priv-canvas-box {
			position: relative;
			background: repeating-conic-gradient(#e2e8f0 0% 25%, #f8fafc 0% 50%) 50% / 18px 18px;
			border: 2px dashed #cbd5e1;
			border-radius: 16px;
			padding: 14px;
			text-align: center;
			overflow: hidden;
			min-width: 0;
			transition: border-color 0.15s ease, background 0.15s ease;
		}
		.dnth-priv-canvas-box.is-dragover {
			border-color: #0284c7;
			background: #f0f9ff;
		}
		@media (max-width: 640px) { .dnth-priv-canvas-box { padding: 10px; border-radius: 12px; } }
		.dnth-priv-canvas {
			display: block;
			margin: 0 auto;
			max-width: 100%;
			width: auto;
			height: auto;
			border-radius: 10px;
			cursor: crosshair;
			touch-action: none;
			box-shadow: 0 10px 26px rgba(15, 23, 42, 0.14);
			background: #ffffff;
		}
		.dnth-priv-help {
			margin: 12px 0 0;
			font-size: 12.5px;
			font-weight: 600;
			color: #475569;
			line-height: 1.5;
		}

		/* SEO & FAQ */
		.dnth-priv-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-priv-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-priv-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-priv-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-priv-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-priv-seo-card p, .dnth-priv-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-priv-seo-card p { margin: 0 0 12px; }
		.dnth-priv-seo-card ol, .dnth-priv-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-priv-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-pfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-pfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-pfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-pfaq-item summary {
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
		@media (max-width: 600px) { .dnth-pfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-pfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-pfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-pfaq-q-icon {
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
		.dnth-pfaq-item[open] .dnth-pfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-pfaq-chevron {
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
		.dnth-pfaq-item[open] .dnth-pfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-pfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-pfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-pfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-pfaq-cta-box {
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
		.dnth-pfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-pfaq-cta-btn {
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
		.dnth-pfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Mask sensitive details with pixelation, blur, or solid blocks, add a custom or tiled watermark, and crop images at full resolution locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-priv-wrap">
		<div class="dnth-container">
			<div class="dnth-priv-card">
				<div class="dnth-priv-topbar">
					<div class="dnth-priv-pills">
						<span class="dnth-priv-pill"><?php esc_html_e( 'Privacy & Crop Studio Pro', 'devnahian' ); ?></span>
						<span class="dnth-priv-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-priv-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-priv-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-priv-note"><?php esc_html_e( 'Drag on canvas to redact • Supports Drag & Drop + Ctrl+V paste', 'devnahian' ); ?></span>
				</div>

				<!-- Controls -->
				<div class="dnth-priv-controls">
					<div class="dnth-priv-box">
						<label for="dnth-priv-redact-style"><?php esc_html_e( 'Redaction Style', 'devnahian' ); ?></label>
						<select id="dnth-priv-redact-style" class="dnth-priv-select">
							<option value="pixelate" selected><?php esc_html_e( 'Pixelate Mosaic', 'devnahian' ); ?></option>
							<option value="blur"><?php esc_html_e( 'Soft Blur', 'devnahian' ); ?></option>
							<option value="solid"><?php esc_html_e( 'Solid Dark Mask', 'devnahian' ); ?></option>
						</select>
					</div>

					<div class="dnth-priv-box">
						<label for="dnth-priv-crop"><?php esc_html_e( 'Crop Aspect Ratio', 'devnahian' ); ?></label>
						<select id="dnth-priv-crop" class="dnth-priv-select">
							<option value="original" selected><?php esc_html_e( 'Original Aspect', 'devnahian' ); ?></option>
							<option value="16:9"><?php esc_html_e( '16:9 (YouTube / Banner)', 'devnahian' ); ?></option>
							<option value="3:2"><?php esc_html_e( '3:2 (Photo / Blog)', 'devnahian' ); ?></option>
							<option value="4:5"><?php esc_html_e( '4:5 (Social Portrait)', 'devnahian' ); ?></option>
							<option value="1:1"><?php esc_html_e( '1:1 (Square)', 'devnahian' ); ?></option>
							<option value="9:16"><?php esc_html_e( '9:16 (Story / Reel)', 'devnahian' ); ?></option>
						</select>
					</div>

					<div class="dnth-priv-box">
						<label for="dnth-priv-wm-text"><?php esc_html_e( 'Watermark Text (Optional)', 'devnahian' ); ?></label>
						<input type="text" id="dnth-priv-wm-text" class="dnth-priv-input" value="" placeholder="<?php esc_attr_e( 'e.g. yoursite.com', 'devnahian' ); ?>" />
					</div>

					<div class="dnth-priv-box">
						<label for="dnth-priv-wm-pos"><?php esc_html_e( 'Watermark Position', 'devnahian' ); ?></label>
						<select id="dnth-priv-wm-pos" class="dnth-priv-select">
							<option value="bottom-right" selected><?php esc_html_e( 'Bottom Right', 'devnahian' ); ?></option>
							<option value="bottom-left"><?php esc_html_e( 'Bottom Left', 'devnahian' ); ?></option>
							<option value="center"><?php esc_html_e( 'Center', 'devnahian' ); ?></option>
							<option value="tiled"><?php esc_html_e( 'Tiled Diagonal Pattern', 'devnahian' ); ?></option>
						</select>
					</div>

					<div class="dnth-priv-box">
						<label for="dnth-priv-wm-alpha"><span><?php esc_html_e( 'Watermark Opacity', 'devnahian' ); ?></span><span class="dnth-priv-val-tag" id="dnth-priv-alpha-tag">35%</span></label>
						<input type="range" id="dnth-priv-wm-alpha" class="dnth-priv-slider" min="10" max="80" step="5" value="35" />
					</div>

					<div class="dnth-priv-box">
						<label for="dnth-priv-export-fmt"><?php esc_html_e( 'Export Format', 'devnahian' ); ?></label>
						<select id="dnth-priv-export-fmt" class="dnth-priv-select">
							<option value="image/png" data-ext="png" selected><?php esc_html_e( 'PNG (.png)', 'devnahian' ); ?></option>
							<option value="image/webp" data-ext="webp"><?php esc_html_e( 'WebP (.webp)', 'devnahian' ); ?></option>
						</select>
					</div>
				</div>

				<!-- Stage -->
				<div class="dnth-priv-stage-wrap">
					<div class="dnth-priv-stage-head">
						<div class="dnth-priv-stage-btns">
							<button type="button" class="dnth-priv-btn" id="dnth-priv-upload-btn"><?php esc_html_e( 'Choose Image', 'devnahian' ); ?></button>
							<input type="file" id="dnth-priv-file" accept="image/png,image/jpeg,image/jpg,image/webp" hidden />
							<button type="button" class="dnth-priv-btn" id="dnth-priv-undo-btn"><?php esc_html_e( 'Undo Mask', 'devnahian' ); ?></button>
							<button type="button" class="dnth-priv-btn" id="dnth-priv-clear-masks-btn"><?php esc_html_e( 'Clear Masks', 'devnahian' ); ?></button>
							<button type="button" class="dnth-priv-btn" id="dnth-priv-reset-all-btn"><?php esc_html_e( 'Reset All', 'devnahian' ); ?></button>
						</div>

						<button type="button" class="dnth-priv-btn is-primary" id="dnth-priv-dl-btn">
							<span id="dnth-priv-dl-label"><?php esc_html_e( 'Download Edited Image', 'devnahian' ); ?></span>
						</button>
					</div>

					<div class="dnth-priv-meta-strip">
						<span id="dnth-priv-dims-info">No image loaded (Sample stage)</span>
						<span id="dnth-priv-masks-info">0 masks</span>
					</div>

					<div class="dnth-priv-canvas-box" id="dnth-priv-dropzone">
						<canvas id="dnth-priv-canvas" class="dnth-priv-canvas" width="760" height="420"></canvas>
					</div>

					<p class="dnth-priv-help"><?php esc_html_e( 'Click and drag across any area on the canvas to apply privacy redaction. Drag-and-drop or press Ctrl+V to load any image; exports at full cropped resolution.', 'devnahian' ); ?></p>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-priv-seo">
				<div class="dnth-priv-seo-grid">
					<div class="dnth-priv-seo-card">
						<h2><?php esc_html_e( 'How to Redact, Watermark & Crop Images', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Load an Image:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Choose Image, drag and drop onto the stage, or press Ctrl+V to paste a screenshot or photo.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Mask Sensitive Details:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Drag over private emails, IDs, or text using Pixelate Mosaic, Soft Blur, or Solid Dark Mask.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Set Ratio, Watermark & Export:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose a crop aspect ratio, optionally add a single or tiled watermark, and download at full resolution as PNG or WebP.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-priv-seo-card">
						<h2><?php esc_html_e( 'Privacy & Visual Sharing Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Cover Every Edge of Sensitive Text:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Make sure the entire region—including descenders and punctuation—is covered by your redaction box.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Watermarks Subtle & Legible:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Moderate opacity protects attribution without making the underlying image hard to view.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Center Framing When Cropping:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Center-cropping to 1:1, 4:5, or 9:16 trims outer edges, so verify key subjects stay inside the frame.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-priv-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-pfaq-list" id="dnth-priv-faq">
						<details class="dnth-pfaq-item" open>
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I blur or pixelate sensitive areas on an image?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Load, drop, or paste your image and drag across any area on the canvas to apply pixelation, blur, or a solid privacy mask.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my screenshots or photos uploaded to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'No. Everything runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 9h6v6H9z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I add a custom or tiled watermark and crop for social media?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Yes. Enter custom watermark text, adjust opacity and position (including Tiled Diagonal), and choose Original, 16:9, 3:2, 4:5, 1:1, or 9:16 framing before exporting.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
									</span>
									<span><?php esc_html_e( 'Should I use PNG or WebP when exporting edited images?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Use PNG for sharp UI screenshots or lossless edges, and WebP for smaller file sizes on websites and social posts.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request a custom media tool or WordPress feature?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom browser tools, WordPress media workflows, or frontend development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-pfaq-cta-box">
									<span class="dnth-pfaq-cta-text"><?php esc_html_e( 'Need custom WordPress features or a tailored media tool?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-pfaq-cta-btn">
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

			var dropzone = document.getElementById('dnth-priv-dropzone');
			var canvas = document.getElementById('dnth-priv-canvas');
			var ctx = canvas ? canvas.getContext('2d') : null;

			var dimsInfoEl = document.getElementById('dnth-priv-dims-info');
			var masksInfoEl = document.getElementById('dnth-priv-masks-info');

			var redactStyleSel = document.getElementById('dnth-priv-redact-style');
			var cropSel = document.getElementById('dnth-priv-crop');
			var wmTextInput = document.getElementById('dnth-priv-wm-text');
			var wmPosSel = document.getElementById('dnth-priv-wm-pos');
			var wmAlphaInput = document.getElementById('dnth-priv-wm-alpha');
			var alphaTag = document.getElementById('dnth-priv-alpha-tag');
			var exportFmtSel = document.getElementById('dnth-priv-export-fmt');

			var uploadBtn = document.getElementById('dnth-priv-upload-btn');
			var fileInput = document.getElementById('dnth-priv-file');
			var undoBtn = document.getElementById('dnth-priv-undo-btn');
			var clearMasksBtn = document.getElementById('dnth-priv-clear-masks-btn');
			var resetAllBtn = document.getElementById('dnth-priv-reset-all-btn');
			var dlBtn = document.getElementById('dnth-priv-dl-btn');
			var dlLabel = document.getElementById('dnth-priv-dl-label');
			var faqDetails = document.querySelectorAll('#dnth-priv-faq details.dnth-pfaq-item');

			var sourceImg = null;
			var sourceBlobUrl = '';
			var masks = [];
			var isDragging = false;
			var startPt = null;
			var activeDraftRect = null;

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function drawPlaceholder() {
				if (!ctx || !canvas) return;
				canvas.width = 760;
				canvas.height = 420;
				var grad = ctx.createLinearGradient(0, 0, 760, 420);
				grad.addColorStop(0, '#f0f9ff');
				grad.addColorStop(1, '#e0e7ff');
				ctx.fillStyle = grad;
				ctx.fillRect(0, 0, 760, 420);
				ctx.fillStyle = '#0f172a';
				ctx.font = 'bold 21px system-ui, -apple-system, sans-serif';
				ctx.textAlign = 'center';
				ctx.fillText('Upload, Drop, or Paste (Ctrl+V) an Image', 380, 196);
				ctx.fillStyle = '#475569';
				ctx.font = '14px system-ui, -apple-system, sans-serif';
				ctx.fillText('Drag across any area to pixelate, blur, or mask private info', 380, 228);
				if (dimsInfoEl) dimsInfoEl.textContent = 'No image loaded (Sample stage)';
				if (masksInfoEl) masksInfoEl.textContent = '0 masks';
			}

			function computeCropRect(imgW, imgH, ratioStr) {
				if (!ratioStr || ratioStr === 'original') {
					return { sx: 0, sy: 0, sw: imgW, sh: imgH };
				}
				var parts = ratioStr.split(':');
				var rw = parseFloat(parts[0]) || 1;
				var rh = parseFloat(parts[1]) || 1;
				var targetRatio = rw / rh;
				var currentRatio = imgW / imgH;

				if (currentRatio > targetRatio) {
					var sw = Math.round(imgH * targetRatio);
					return { sx: Math.round((imgW - sw) / 2), sy: 0, sw: sw, sh: imgH };
				} else {
					var sh = Math.round(imgW / targetRatio);
					return { sx: 0, sy: Math.round((imgH - sh) / 2), sw: imgW, sh: sh };
				}
			}

			function applyPixelateOn(targetCanvas, targetCtx, rx, ry, rw, rh, blockSize) {
				var x0 = Math.max(0, Math.floor(rx));
				var y0 = Math.max(0, Math.floor(ry));
				var x1 = Math.min(targetCanvas.width, Math.ceil(rx + rw));
				var y1 = Math.min(targetCanvas.height, Math.ceil(ry + rh));
				var w = x1 - x0;
				var h = y1 - y0;
				if (w <= 1 || h <= 1) return;

				var smallW = Math.max(1, Math.floor(w / blockSize));
				var smallH = Math.max(1, Math.floor(h / blockSize));
				var off = document.createElement('canvas');
				off.width = smallW;
				off.height = smallH;
				var octx = off.getContext('2d');
				octx.drawImage(targetCanvas, x0, y0, w, h, 0, 0, smallW, smallH);

				targetCtx.save();
				targetCtx.imageSmoothingEnabled = false;
				targetCtx.drawImage(off, 0, 0, smallW, smallH, x0, y0, w, h);
				targetCtx.restore();
			}

			function applySoftBlurOn(targetCanvas, targetCtx, rx, ry, rw, rh, blurPx) {
				var x0 = Math.max(0, Math.floor(rx));
				var y0 = Math.max(0, Math.floor(ry));
				var x1 = Math.min(targetCanvas.width, Math.ceil(rx + rw));
				var y1 = Math.min(targetCanvas.height, Math.ceil(ry + rh));
				var w = x1 - x0;
				var h = y1 - y0;
				if (w <= 1 || h <= 1) return;

				var off = document.createElement('canvas');
				off.width = targetCanvas.width;
				off.height = targetCanvas.height;
				var octx = off.getContext('2d');
				octx.drawImage(targetCanvas, 0, 0);

				targetCtx.save();
				targetCtx.beginPath();
				targetCtx.rect(x0, y0, w, h);
				targetCtx.clip();
				targetCtx.filter = 'blur(' + blurPx + 'px)';
				targetCtx.drawImage(off, 0, 0);
				targetCtx.restore();
			}

			function renderWatermarkOn(targetCanvas, targetCtx, wmText, pos, alphaPct) {
				if (!wmText) return;
				var alpha = alphaPct / 100;
				var fontSize = Math.max(16, Math.round(targetCanvas.width * 0.028));
				targetCtx.save();
				targetCtx.globalAlpha = alpha;
				targetCtx.font = 'bold ' + fontSize + 'px system-ui, -apple-system, sans-serif';
				targetCtx.fillStyle = '#ffffff';
				targetCtx.shadowColor = 'rgba(0,0,0,0.5)';
				targetCtx.shadowBlur = 4;

				if (pos === 'tiled') {
					targetCtx.textAlign = 'center';
					targetCtx.textBaseline = 'middle';
					var stepX = Math.max(180, fontSize * 9);
					var stepY = Math.max(110, fontSize * 5);
					for (var y = -targetCanvas.height; y < targetCanvas.height * 2; y += stepY) {
						for (var x = -targetCanvas.width; x < targetCanvas.width * 2; x += stepX) {
							targetCtx.save();
							targetCtx.translate(x, y);
							targetCtx.rotate(-0.42);
							targetCtx.fillText(wmText, 0, 0);
							targetCtx.restore();
						}
					}
				} else if (pos === 'bottom-left') {
					targetCtx.textAlign = 'left';
					targetCtx.textBaseline = 'bottom';
					targetCtx.fillText(wmText, 16, targetCanvas.height - 14);
				} else if (pos === 'center') {
					targetCtx.textAlign = 'center';
					targetCtx.textBaseline = 'middle';
					targetCtx.fillText(wmText, targetCanvas.width / 2, targetCanvas.height / 2);
				} else {
					targetCtx.textAlign = 'right';
					targetCtx.textBaseline = 'bottom';
					targetCtx.fillText(wmText, targetCanvas.width - 16, targetCanvas.height - 14);
				}
				targetCtx.restore();
			}

			function renderToTargetCanvas(targetCanvas, targetCtx, crop, includeDraft) {
				targetCtx.drawImage(sourceImg, crop.sx, crop.sy, crop.sw, crop.sh, 0, 0, targetCanvas.width, targetCanvas.height);

				var blockSz = Math.max(8, Math.round(targetCanvas.width / 68));
				var blurAmt = Math.max(8, Math.round(targetCanvas.width / 65));

				masks.forEach(function(m) {
					var x = m.x * targetCanvas.width;
					var y = m.y * targetCanvas.height;
					var w = m.w * targetCanvas.width;
					var h = m.h * targetCanvas.height;
					if (m.style === 'solid') {
						targetCtx.fillStyle = '#0f172a';
						targetCtx.fillRect(x, y, w, h);
					} else if (m.style === 'blur') {
						applySoftBlurOn(targetCanvas, targetCtx, x, y, w, h, blurAmt);
					} else {
						applyPixelateOn(targetCanvas, targetCtx, x, y, w, h, blockSz);
					}
				});

				if (includeDraft && activeDraftRect) {
					targetCtx.save();
					targetCtx.strokeStyle = '#0284c7';
					targetCtx.lineWidth = 2;
					targetCtx.setLineDash([6, 4]);
					targetCtx.strokeRect(activeDraftRect.x, activeDraftRect.y, activeDraftRect.w, activeDraftRect.h);
					targetCtx.restore();
				}

				var wmText = wmTextInput ? wmTextInput.value.trim() : '';
				var alphaPct = wmAlphaInput ? (parseInt(wmAlphaInput.value, 10) || 35) : 35;
				var pos = wmPosSel ? wmPosSel.value : 'bottom-right';
				renderWatermarkOn(targetCanvas, targetCtx, wmText, pos, alphaPct);
			}

			function renderCanvas() {
				var alphaPct = wmAlphaInput ? (parseInt(wmAlphaInput.value, 10) || 35) : 35;
				if (alphaTag) alphaTag.textContent = alphaPct + '%';

				if (!sourceImg || !ctx || !canvas) {
					drawPlaceholder();
					return;
				}

				var iw = sourceImg.naturalWidth || sourceImg.width;
				var ih = sourceImg.naturalHeight || sourceImg.height;
				var crop = computeCropRect(iw, ih, cropSel ? cropSel.value : 'original');

				if (dimsInfoEl) {
					dimsInfoEl.textContent = 'Output: ' + crop.sw + ' × ' + crop.sh + ' px (Full Res)';
				}
				if (masksInfoEl) {
					masksInfoEl.textContent = masks.length + (masks.length === 1 ? ' mask' : ' masks');
				}

				var maxDrawW = 820;
				var scale = crop.sw > maxDrawW ? (maxDrawW / crop.sw) : 1;
				canvas.width = Math.max(1, Math.round(crop.sw * scale));
				canvas.height = Math.max(1, Math.round(crop.sh * scale));

				renderToTargetCanvas(canvas, ctx, crop, true);
			}

			function getCanvasPt(evt) {
				var rect = canvas.getBoundingClientRect();
				var clientX = evt.touches && evt.touches[0] ? evt.touches[0].clientX : evt.clientX;
				var clientY = evt.touches && evt.touches[0] ? evt.touches[0].clientY : evt.clientY;
				var x = ((clientX - rect.left) / Math.max(1, rect.width)) * canvas.width;
				var y = ((clientY - rect.top) / Math.max(1, rect.height)) * canvas.height;
				return {
					x: Math.max(0, Math.min(canvas.width, x)),
					y: Math.max(0, Math.min(canvas.height, y))
				};
			}

			function loadImageFile(file) {
				if (!file || !/^image\//i.test(file.type || '')) return;
				recordToolUsage();
				if (sourceBlobUrl) {
					try { URL.revokeObjectURL(sourceBlobUrl); } catch (e) {}
				}
				sourceBlobUrl = URL.createObjectURL(file);
				var img = new Image();
				img.onload = function() {
					sourceImg = img;
					masks = [];
					renderCanvas();
				};
				img.src = sourceBlobUrl;
			}

			if (uploadBtn && fileInput) {
				uploadBtn.addEventListener('click', function() { fileInput.click(); });
				fileInput.addEventListener('change', function() {
					if (fileInput.files && fileInput.files[0]) {
						loadImageFile(fileInput.files[0]);
						fileInput.value = '';
					}
				});
			}

			if (dropzone) {
				['dragenter', 'dragover'].forEach(function(evtName) {
					dropzone.addEventListener(evtName, function(e) {
						e.preventDefault();
						dropzone.classList.add('is-dragover');
					});
				});
				['dragleave', 'drop'].forEach(function(evtName) {
					dropzone.addEventListener(evtName, function(e) {
						e.preventDefault();
						dropzone.classList.remove('is-dragover');
					});
				});
				dropzone.addEventListener('drop', function(e) {
					var dt = e.dataTransfer;
					if (dt && dt.files && dt.files[0]) {
						loadImageFile(dt.files[0]);
					}
				});
			}

			document.addEventListener('paste', function(e) {
				if (!e.clipboardData || !e.clipboardData.items) return;
				for (var i = 0; i < e.clipboardData.items.length; i++) {
					var it = e.clipboardData.items[i];
					if (it.type && it.type.indexOf('image/') === 0) {
						var f = it.getAsFile();
						if (f) { loadImageFile(f); break; }
					}
				}
			});

			if (canvas) {
				canvas.addEventListener('pointerdown', function(e) {
					if (!sourceImg) return;
					isDragging = true;
					startPt = getCanvasPt(e);
				});

				canvas.addEventListener('pointermove', function(e) {
					if (!isDragging || !startPt) return;
					var cur = getCanvasPt(e);
					activeDraftRect = {
						x: Math.min(startPt.x, cur.x),
						y: Math.min(startPt.y, cur.y),
						w: Math.abs(cur.x - startPt.x),
						h: Math.abs(cur.y - startPt.y)
					};
					renderCanvas();
				});

				window.addEventListener('pointerup', function() {
					if (!isDragging) return;
					isDragging = false;
					if (activeDraftRect && activeDraftRect.w > 6 && activeDraftRect.h > 6 && canvas.width > 0 && canvas.height > 0) {
						recordToolUsage();
						masks.push({
							x: activeDraftRect.x / canvas.width,
							y: activeDraftRect.y / canvas.height,
							w: activeDraftRect.w / canvas.width,
							h: activeDraftRect.h / canvas.height,
							style: redactStyleSel ? redactStyleSel.value : 'pixelate'
						});
					}
					activeDraftRect = null;
					startPt = null;
					renderCanvas();
				});
			}

			if (undoBtn) {
				undoBtn.addEventListener('click', function() {
					masks.pop();
					renderCanvas();
				});
			}

			if (clearMasksBtn) {
				clearMasksBtn.addEventListener('click', function() {
					masks = [];
					renderCanvas();
				});
			}

			if (resetAllBtn) {
				resetAllBtn.addEventListener('click', function() {
					masks = [];
					if (redactStyleSel) redactStyleSel.value = 'pixelate';
					if (cropSel) cropSel.value = 'original';
					if (wmTextInput) wmTextInput.value = '';
					if (wmPosSel) wmPosSel.value = 'bottom-right';
					if (wmAlphaInput) wmAlphaInput.value = '35';
					renderCanvas();
				});
			}

			[cropSel, wmTextInput, wmPosSel, wmAlphaInput, redactStyleSel].forEach(function(el) {
				if (!el) return;
				el.addEventListener('input', function() {
					renderCanvas();
					recordToolUsage();
				});
				el.addEventListener('change', function() {
					renderCanvas();
					recordToolUsage();
				});
			});

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					if (!sourceImg) return;
					recordToolUsage();
					var iw = sourceImg.naturalWidth || sourceImg.width;
					var ih = sourceImg.naturalHeight || sourceImg.height;
					var crop = computeCropRect(iw, ih, cropSel ? cropSel.value : 'original');

					var exportCanvas = document.createElement('canvas');
					exportCanvas.width = Math.max(1, crop.sw);
					exportCanvas.height = Math.max(1, crop.sh);
					var expCtx = exportCanvas.getContext('2d');
					renderToTargetCanvas(exportCanvas, expCtx, crop, false);

					var mime = (exportFmtSel && exportFmtSel.value) || 'image/png';
					var opt = exportFmtSel && exportFmtSel.options[exportFmtSel.selectedIndex];
					var ext = (opt && opt.getAttribute('data-ext')) ? opt.getAttribute('data-ext') : 'png';

					exportCanvas.toBlob(function(blob) {
						if (!blob) return;
						var u = URL.createObjectURL(blob);
						var a = document.createElement('a');
						a.href = u;
						a.download = 'edited-image.' + ext;
						document.body.appendChild(a);
						a.click();
						document.body.removeChild(a);
						setTimeout(function() { URL.revokeObjectURL(u); }, 1500);
						if (dlLabel) {
							dlLabel.textContent = 'Downloaded!';
							setTimeout(function() { dlLabel.textContent = 'Download Edited Image'; }, 1500);
						}
					}, mime, 0.9);
				});
			}

			drawPlaceholder();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();