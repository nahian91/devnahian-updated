<?php
/**
 * Template Name: Tool - Bulk Image to WebP Converter
 * Description: 10/10 client-side Bulk Image & Folder to WebP Converter with filename deduplication, per-item controls, rich SEO & Core Web Vitals guide, and JSON-LD schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Bulk Image to WebP Converter', 'devnahian' );
$page_permalink  = get_permalink( $current_page_id );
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

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'MultimediaApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Bulk PNG and JPG to WebP conversion',
				'Drag and drop folder and subfolder scanning',
				'Compression quality slider and presets',
				'Optional max width resizing',
				'Zero server upload client-side privacy',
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
						'text'  => 'No. All image decoding, resizing, and WebP encoding run locally inside your browser using HTML5 Canvas. Your files never leave your device.',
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
					'name'           => 'Can I drop an entire folder with subfolders into the converter?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Drag and drop a folder or click Select Folder to scan nested subfolders automatically and convert all supported images to WebP.',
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
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-pro10-webp {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-pro10-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 22px;
			padding: 28px;
			box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
		}
		.dnth-pro10-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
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
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
		}
		.dnth-pro10-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}

		/* Controls */
		.dnth-pro10-controls {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 18px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 16px 20px;
			margin-bottom: 22px;
		}
		.dnth-pro10-qwrap {
			display: flex;
			align-items: center;
			gap: 12px;
			flex-wrap: wrap;
			flex: 1;
			min-width: 260px;
		}
		.dnth-pro10-label {
			font-size: 13.5px;
			font-weight: 800;
			color: #0f172a;
			white-space: nowrap;
		}
		.dnth-pro10-qbadge {
			padding: 3px 10px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 800;
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-pro10-slider {
			width: 145px;
			accent-color: #0284c7;
			cursor: pointer;
		}
		.dnth-pro10-presets {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			flex-wrap: wrap;
		}
		.dnth-pro10-preset {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #475569;
			padding: 5px 11px;
			border-radius: 9px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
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
		.dnth-pro10-rwrap {
			display: inline-flex;
			align-items: center;
			gap: 10px;
		}
		.dnth-pro10-select {
			height: 38px;
			padding: 0 12px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
		}

		/* Dropzone */
		.dnth-pro10-dropzone {
			border: 2px dashed #7dd3fc;
			border-radius: 20px;
			padding: 44px 24px;
			text-align: center;
			background: linear-gradient(180deg, #f0f9ff 0%, #ffffff 100%);
			cursor: pointer;
			transition: all 0.2s ease;
		}
		.dnth-pro10-dropzone:hover,
		.dnth-pro10-dropzone.is-dragover {
			border-color: #0284c7;
			background: #e0f2fe;
			transform: translateY(-2px);
		}
		.dnth-pro10-dropicon {
			width: 58px;
			height: 58px;
			margin: 0 auto 14px;
			border-radius: 17px;
			background: #0284c7;
			color: #ffffff;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.24);
		}
		.dnth-pro10-dropzone h2 {
			margin: 0 0 6px;
			font-size: 1.3rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-pro10-dropzone p {
			margin: 0 0 18px;
			font-size: 0.94rem;
			color: #475569;
		}
		.dnth-pro10-btn-row {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 12px;
			flex-wrap: wrap;
		}
		.dnth-pro10-btn-main {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 11px 22px;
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
		.dnth-pro10-btn-folder {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 11px 20px;
			border-radius: 12px;
			border: 1.5px solid #0284c7;
			background: #ffffff;
			color: #0284c7;
			font-size: 14px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.16s ease;
		}
		.dnth-pro10-btn-folder:hover {
			background: #0284c7;
			color: #ffffff;
		}

		/* Status */
		.dnth-pro10-status {
			display: none;
			margin-top: 18px;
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
			background: #0f172a;
			color: #ffffff;
			border-radius: 16px;
			padding: 16px 22px;
			margin-top: 24px;
		}
		.dnth-pro10-summary.is-visible {
			display: flex;
		}
		.dnth-pro10-stats {
			display: flex;
			align-items: center;
			gap: 22px;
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
			color: #94a3b8;
		}
		.dnth-pro10-stat strong {
			font-size: 16px;
			font-weight: 800;
			color: #ffffff;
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
		.dnth-pro10-dl-all {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 10px 20px;
			border-radius: 11px;
			border: none;
			background: #38bdf8;
			color: #04101c;
			font-size: 14px;
			font-weight: 800;
			cursor: pointer;
			transition: background 0.16s ease;
		}
		.dnth-pro10-dl-all:hover {
			background: #7dd3fc;
		}
		.dnth-pro10-clear {
			padding: 10px 15px;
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
			border-radius: 14px;
			padding: 12px 16px;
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
			background: #f1f5f9;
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
		.dnth-pro10-folder-tag {
			display: inline-block;
			padding: 1px 7px;
			border-radius: 6px;
			background: #f1f5f9;
			color: #334155;
			font-size: 11px;
			margin-right: 6px;
		}
		.dnth-pro10-row-right {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-pro10-sizes {
			font-size: 12.5px;
			font-weight: 700;
			color: #0f172a;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			padding: 5px 11px;
			border-radius: 9px;
		}
		.dnth-pro10-sizes del {
			color: #94a3b8;
			margin-right: 4px;
		}
		.dnth-pro10-saved-pill {
			padding: 4px 10px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 800;
			background: #dcfce7;
			color: #15803d;
		}
		.dnth-pro10-saved-pill.is-flat {
			background: #f1f5f9;
			color: #475569;
		}
		.dnth-pro10-small-btn {
			display: inline-flex;
			align-items: center;
			padding: 7px 11px;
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
			gap: 6px;
			padding: 8px 15px;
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

		/* SEO Content & Comparison Section */
		.dnth-seo-section {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-seo-grid-2 {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.25rem;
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
			padding: 12px 14px;
			text-align: left;
			border-bottom: 1px solid #e2e8f0;
			color: #334155;
		}
		.dnth-seo-table th {
			background: #f8fafc;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-faq-stack {
			display: flex;
			flex-direction: column;
			gap: 10px;
		}
		.dnth-faq-box {
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 13px 16px;
			background: #f8fafc;
		}
		.dnth-faq-box summary {
			font-size: 14px;
			font-weight: 700;
			color: #0f172a;
			cursor: pointer;
		}
		.dnth-faq-box p {
			margin: 8px 0 0;
			font-size: 13.5px;
			line-height: 1.65;
			color: #475569;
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
			<p><?php esc_html_e( 'Convert bulk images or entire folders from PNG, JPG, and JPEG to fast WebP format in your browser—built for speed, SEO, and privacy.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-pro10-webp">
		<div class="dnth-container">
			<div class="dnth-pro10-card">
				<div class="dnth-pro10-topbar">
					<div class="dnth-pro10-pill-row">
						<span class="dnth-pro10-pill"><?php esc_html_e( 'Bulk + Folder Batch Ready', 'devnahian' ); ?></span>
						<span class="dnth-pro10-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-pro10-meta"><?php esc_html_e( 'Ideal for WordPress, Core Web Vitals & Fast Load Times', 'devnahian' ); ?></span>
				</div>

				<!-- Controls -->
				<div class="dnth-pro10-controls">
					<div class="dnth-pro10-qwrap">
						<span class="dnth-pro10-label"><?php esc_html_e( 'Quality:', 'devnahian' ); ?></span>
						<span class="dnth-pro10-qbadge" id="dnth-webp-quality-label">82%</span>
						<input type="range" id="dnth-webp-quality" class="dnth-pro10-slider" min="10" max="100" step="2" value="82" aria-label="<?php esc_attr_e( 'WebP Quality', 'devnahian' ); ?>" />
						<div class="dnth-pro10-presets">
							<button type="button" class="dnth-pro10-preset" data-q="65"><?php esc_html_e( 'Small Size', 'devnahian' ); ?></button>
							<button type="button" class="dnth-pro10-preset is-active" data-q="82"><?php esc_html_e( 'Recommended', 'devnahian' ); ?></button>
							<button type="button" class="dnth-pro10-preset" data-q="94"><?php esc_html_e( 'High Quality', 'devnahian' ); ?></button>
						</div>
					</div>

					<div class="dnth-pro10-rwrap">
						<label for="dnth-webp-maxwidth" class="dnth-pro10-label"><?php esc_html_e( 'Max Width:', 'devnahian' ); ?></label>
						<select id="dnth-webp-maxwidth" class="dnth-pro10-select">
							<option value="0"><?php esc_html_e( 'Original Size', 'devnahian' ); ?></option>
							<option value="1920">1920px (Hero / HD)</option>
							<option value="1280">1280px (Blog Cover)</option>
							<option value="800">800px (Content Card)</option>
						</select>
					</div>
				</div>

				<!-- Dropzone -->
				<div class="dnth-pro10-dropzone" id="dnth-webp-dropzone" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Drop images or a folder here', 'devnahian' ); ?>">
					<input type="file" id="dnth-webp-input" accept="image/png,image/jpeg,image/jpg,image/gif,image/bmp" multiple hidden />
					<input type="file" id="dnth-folder-input" webkitdirectory directory multiple hidden />

					<div class="dnth-pro10-dropicon">
						<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
							<line x1="12" y1="11" x2="12" y2="17"/>
							<polyline points="9 14 12 11 15 14"/>
						</svg>
					</div>

					<h2><?php esc_html_e( 'Drop Images or an Entire Folder Here', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Automatically scans subfolders, avoids duplicate filenames, and converts PNG, JPG, and JPEG files into WebP.', 'devnahian' ); ?></p>

					<div class="dnth-pro10-btn-row">
						<button type="button" class="dnth-pro10-btn-main" id="dnth-webp-browse-btn">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
							<span><?php esc_html_e( 'Select Images', 'devnahian' ); ?></span>
						</button>
						<button type="button" class="dnth-pro10-btn-folder" id="dnth-webp-folder-btn">
							<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
							<span><?php esc_html_e( 'Select Folder', 'devnahian' ); ?></span>
						</button>
					</div>
				</div>

				<!-- Status -->
				<div class="dnth-pro10-status" id="dnth-pro10-status"></div>

				<!-- Summary -->
				<div class="dnth-pro10-summary" id="dnth-webp-summary">
					<div class="dnth-pro10-stats">
						<div class="dnth-pro10-stat">
							<span><?php esc_html_e( 'Converted', 'devnahian' ); ?></span>
							<strong id="dnth-stat-count">0</strong>
						</div>
						<div class="dnth-pro10-stat">
							<span><?php esc_html_e( 'Before', 'devnahian' ); ?></span>
							<strong id="dnth-stat-orig">0 KB</strong>
						</div>
						<div class="dnth-pro10-stat">
							<span><?php esc_html_e( 'After (WebP)', 'devnahian' ); ?></span>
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
							<span><?php esc_html_e( 'Download All WebP', 'devnahian' ); ?></span>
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
					<h2><?php esc_html_e( 'How to Use the Bulk Image to WebP Converter', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Large, unoptimized PNG and JPEG images are one of the most common reasons websites load slowly on mobile and desktop. This browser-based WebP converter lets you compress single images, multiple files, or entire folders in three simple steps without uploading anything to a remote server.', 'devnahian' ); ?></p>
					<ol>
						<li><strong><?php esc_html_e( 'Pick Quality & Optional Width:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Keep the Recommended 82% quality for a strong balance of clarity and file size, or choose a max display width such as 1280px for blog images or 1920px for wide banners.', 'devnahian' ); ?></li>
						<li><strong><?php esc_html_e( 'Drop Files or an Entire Folder:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Drag and drop images or a folder directly onto the drop box—subfolders are scanned automatically and duplicate filenames are numbered cleanly so nothing gets overwritten.', 'devnahian' ); ?></li>
						<li><strong><?php esc_html_e( 'Copy or Download WebP:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Download individual WebP files, copy a converted image directly to your clipboard, or click Download All WebP for batch savings.', 'devnahian' ); ?></li>
					</ol>
				</div>

				<div class="dnth-seo-grid-2">
					<div class="dnth-seo-card">
						<h2><?php esc_html_e( 'Why WebP Matters for SEO & Core Web Vitals', 'devnahian' ); ?></h2>
						<p><?php esc_html_e( 'Page speed directly shapes user engagement and search visibility. On many pages, a hero banner or featured image is the Largest Contentful Paint (LCP) element—the main metric measuring how quickly primary content appears on screen.', 'devnahian' ); ?></p>
						<p><?php esc_html_e( 'Smaller WebP files travel faster over mobile networks, helping keep LCP well within Google’s 2.5-second good threshold while lowering bandwidth costs and bounce rates.', 'devnahian' ); ?></p>
						<h3><?php esc_html_e( 'Best Practices After Converting to WebP', 'devnahian' ); ?></h3>
						<ul>
							<li><?php esc_html_e( 'Always include explicit width and height attributes (or matching aspect ratio) in HTML/CSS to prevent Cumulative Layout Shift (CLS).', 'devnahian' ); ?></li>
							<li><?php esc_html_e( 'Do not lazy-load above-the-fold hero or LCP images; keep eager loading or high priority on key initial visuals.', 'devnahian' ); ?></li>
							<li><?php esc_html_e( 'Use descriptive file names and clear alt text so Google Images and search crawlers understand the context of each graphic.', 'devnahian' ); ?></li>
						</ul>
					</div>

					<div class="dnth-seo-card">
						<h2><?php esc_html_e( 'Image Format Comparison: WebP vs. PNG vs. JPEG', 'devnahian' ); ?></h2>
						<p><?php esc_html_e( 'Choosing the right format depends on whether you need photographic compression, crisp UI graphics, or transparency:', 'devnahian' ); ?></p>
						<div class="dnth-seo-table-wrap">
							<table class="dnth-seo-table">
								<thead>
									<tr>
										<th><?php esc_html_e( 'Format', 'devnahian' ); ?></th>
										<th><?php esc_html_e( 'Best Use Case', 'devnahian' ); ?></th>
										<th><?php esc_html_e( 'Web Speed Note', 'devnahian' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td><strong>WebP</strong></td>
										<td><?php esc_html_e( 'Web photos, banners, UI & transparent graphics', 'devnahian' ); ?></td>
										<td><?php esc_html_e( 'Much smaller than PNG/JPEG with wide browser support', 'devnahian' ); ?></td>
									</tr>
									<tr>
										<td><strong>JPEG / JPG</strong></td>
										<td><?php esc_html_e( 'Legacy fallbacks & standard camera photos', 'devnahian' ); ?></td>
										<td><?php esc_html_e( 'Larger files than WebP at similar visual quality', 'devnahian' ); ?></td>
									</tr>
									<tr>
										<td><strong>PNG</strong></td>
										<td><?php esc_html_e( 'Source graphics or lossless diagrams', 'devnahian' ); ?></td>
										<td><?php esc_html_e( 'Often heavy for photos; convert to WebP for faster pages', 'devnahian' ); ?></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<div class="dnth-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-faq-stack">
						<details class="dnth-faq-box" open>
							<summary><?php esc_html_e( 'Are my images uploaded to a server when using this WebP converter?', 'devnahian' ); ?></summary>
							<p><?php esc_html_e( 'No. Every image is read, resized, and encoded into WebP locally inside your browser using HTML5 Canvas. Nothing is sent to or stored on any external server.', 'devnahian' ); ?></p>
						</details>
						<details class="dnth-faq-box">
							<summary><?php esc_html_e( 'Why should I convert PNG and JPG images to WebP for SEO?', 'devnahian' ); ?></summary>
							<p><?php esc_html_e( 'Converting heavy PNG and JPEG files to WebP reduces image byte size significantly, helping pages load faster on mobile connections and supporting strong Largest Contentful Paint (LCP) scores.', 'devnahian' ); ?></p>
						</details>
						<details class="dnth-faq-box">
							<summary><?php esc_html_e( 'Can I drop an entire folder with subfolders into the converter?', 'devnahian' ); ?></summary>
							<p><?php esc_html_e( 'Yes. Drag and drop a folder directly onto the drop area—or click Select Folder—to scan nested subfolders and convert all supported images automatically.', 'devnahian' ); ?></p>
						</details>
						<details class="dnth-faq-box">
							<summary><?php esc_html_e( 'What WebP quality setting is best for websites and WordPress?', 'devnahian' ); ?></summary>
							<p><?php esc_html_e( 'For most websites, 75% to 85% quality (82% Recommended) provides clean visual detail while cutting file weight substantially. Use 94% for fine graphic details or 65% for maximum size savings.', 'devnahian' ); ?></p>
						</details>
					</div>
				</div>
			</div>
		</div>
	</section>

	<script type="application/ld+json"><?php echo wp_json_encode( $schema_data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

	<script>
		(function() {
			var dropzone = document.getElementById('dnth-webp-dropzone');
			var fileInput = document.getElementById('dnth-webp-input');
			var folderInput = document.getElementById('dnth-folder-input');
			var browseBtn = document.getElementById('dnth-webp-browse-btn');
			var folderBtn = document.getElementById('dnth-webp-folder-btn');
			var qualityInput = document.getElementById('dnth-webp-quality');
			var qualityLabel = document.getElementById('dnth-webp-quality-label');
			var presetBtns = document.querySelectorAll('.dnth-pro10-preset');
			var maxWidthSelect = document.getElementById('dnth-webp-maxwidth');
			var statusBox = document.getElementById('dnth-pro10-status');
			var summaryBar = document.getElementById('dnth-webp-summary');
			var listWrap = document.getElementById('dnth-webp-list');
			var statCount = document.getElementById('dnth-stat-count');
			var statOrig = document.getElementById('dnth-stat-orig');
			var statNew = document.getElementById('dnth-stat-new');
			var statSaved = document.getElementById('dnth-stat-saved');
			var dlAllBtn = document.getElementById('dnth-webp-dl-all');
			var clearAllBtn = document.getElementById('dnth-webp-clear-all');

			var items = [];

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

			function sanitizeBaseName(origName) {
				var rawBase = String(origName || 'image').replace(/\.[^/.]+$/, '');
				var clean = rawBase
					.toLowerCase()
					.replace(/[^a-z0-9-_]+/g, '-')
					.replace(/-+/g, '-')
					.replace(/^-+|-+$/g, '');
				return clean || 'image';
			}

			function buildUniqueOutputName(origName, currentIndex, allItems) {
				var base = sanitizeBaseName(origName);
				var candidate = base + '.webp';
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
				while (used[(base + '-' + counter + '.webp').toLowerCase()]) {
					counter++;
				}
				return base + '-' + counter + '.webp';
			}

			function isSupportedImage(file) {
				if (!file) return false;
				if (file.type && /^image\/(png|jpeg|jpg|gif|bmp|webp)$/i.test(file.type)) {
					return true;
				}
				return /\.(png|jpe?g|gif|bmp)$/i.test(file.name || '');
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
					var maxW = parseInt(maxWidthSelect.value, 10) || 0;

					var targetW = entry.origWidth;
					var targetH = entry.origHeight;

					if (maxW > 0 && targetW > maxW) {
						var ratio = maxW / targetW;
						targetW = maxW;
						targetH = Math.round(targetH * ratio);
					}

					var canvas = document.createElement('canvas');
					canvas.width = targetW;
					canvas.height = targetH;
					var ctx = canvas.getContext('2d');
					ctx.imageSmoothingEnabled = true;
					ctx.imageSmoothingQuality = 'high';
					ctx.drawImage(entry.img, 0, 0, targetW, targetH);

					canvas.toBlob(function(blob) {
						if (entry.blobUrl) {
							URL.revokeObjectURL(entry.blobUrl);
						}
						entry.webpBlob = blob;
						entry.webpSize = blob ? blob.size : 0;
						entry.blobUrl = blob ? URL.createObjectURL(blob) : '';
						entry.outWidth = targetW;
						entry.outHeight = targetH;
						entry.outName = buildUniqueOutputName(entry.file.name, index, items);
						resolve();
					}, 'image/webp', quality);
				});
			}

			function renderAll() {
				if (!items.length) {
					summaryBar.classList.remove('is-visible');
					listWrap.innerHTML = '';
					return;
				}

				summaryBar.classList.add('is-visible');
				var totalOrig = 0;
				var totalNew = 0;
				var html = '';

				items.forEach(function(item, idx) {
					totalOrig += item.file.size;
					totalNew += item.webpSize;
					var diff = item.file.size - item.webpSize;
					var pct = item.file.size > 0 ? Math.round((diff / item.file.size) * 100) : 0;
					var badgeCls = pct > 0 ? '' : 'is-flat';
					var badgeText = pct > 0 ? ('-' + pct + '% smaller') : 'Same size';

					html += '<div class="dnth-pro10-row">';
					html += '<div class="dnth-pro10-row-left">';
					html += '<img class="dnth-pro10-thumb" src="' + escapeHtml(item.blobUrl) + '" alt="" loading="lazy" />';
					html += '<div>';
					html += '<p class="dnth-pro10-name">' + escapeHtml(item.outName) + '</p>';
					html += '<div class="dnth-pro10-meta">';
					if (item.folderPath) {
						html += '<span class="dnth-pro10-folder-tag">' + escapeHtml(item.folderPath) + '</span>';
					}
					html += '<span>' + item.outWidth + ' &times; ' + item.outHeight + ' px</span>';
					html += '</div>';
					html += '</div>';
					html += '</div>';

					html += '<div class="dnth-pro10-row-right">';
					html += '<div class="dnth-pro10-sizes"><del>' + formatBytes(item.file.size) + '</del> &rarr; ' + formatBytes(item.webpSize) + '</div>';
					html += '<span class="dnth-pro10-saved-pill ' + badgeCls + '">' + escapeHtml(badgeText) + '</span>';
					html += '<button type="button" class="dnth-pro10-small-btn js-copy-webp" data-idx="' + idx + '">Copy</button>';
					html += '<a class="dnth-pro10-dl-one" href="' + escapeHtml(item.blobUrl) + '" download="' + escapeHtml(item.outName) + '">Download</a>';
					html += '<button type="button" class="dnth-pro10-small-btn is-remove js-remove-webp" data-idx="' + idx + '" aria-label="Remove item">&times;</button>';
					html += '</div>';
					html += '</div>';
				});

				listWrap.innerHTML = html;

				var totalDiff = totalOrig - totalNew;
				var totalPct = totalOrig > 0 ? Math.max(0, Math.round((totalDiff / totalOrig) * 100)) : 0;

				statCount.textContent = items.length;
				statOrig.textContent = formatBytes(totalOrig);
				statNew.textContent = formatBytes(totalNew);
				statSaved.textContent = totalPct + '% (' + formatBytes(Math.max(0, totalDiff)) + ')';
			}

			function reprocessAll() {
				if (!items.length) return;
				showStatus('Updating ' + items.length + ' image(s)...');
				Promise.all(items.map(function(entry, idx) {
					return convertSingleEntry(entry, idx);
				})).then(function() {
					showStatus('');
					renderAll();
				});
			}

			function processFileRecords(records) {
				var valid = records.filter(function(rec) {
					return isSupportedImage(rec.file);
				});

				if (!valid.length) {
					showStatus('No supported PNG or JPG images found in selection.');
					setTimeout(function() { showStatus(''); }, 3000);
					return;
				}

				showStatus('Converting ' + valid.length + ' image(s) to WebP...');

				var loaders = valid.map(function(rec) {
					return new Promise(function(resolve) {
						var reader = new FileReader();
						reader.onload = function(ev) {
							var img = new Image();
							img.onload = function() {
								var entry = {
									file: rec.file,
									folderPath: rec.folderPath || '',
									img: img,
									origWidth: img.naturalWidth || img.width,
									origHeight: img.naturalHeight || img.height,
									webpBlob: null,
									webpSize: 0,
									blobUrl: '',
									outWidth: 0,
									outHeight: 0,
									outName: ''
								};
								items.push(entry);
								var idx = items.length - 1;
								convertSingleEntry(entry, idx).then(resolve);
							};
							img.onerror = function() { resolve(); };
							img.src = ev.target.result;
						};
						reader.onerror = function() { resolve(); };
						reader.readAsDataURL(rec.file);
					});
				});

				Promise.all(loaders).then(function() {
					showStatus('');
					renderAll();
				});
			}

			function handleFileList(fileList) {
				var files = Array.prototype.slice.call(fileList || []);
				var records = files.map(function(f) {
					var rel = f.webkitRelativePath || '';
					var folder = '';
					if (rel && rel.indexOf('/') !== -1) {
						folder = rel.substring(0, rel.lastIndexOf('/'));
					}
					return { file: f, folderPath: folder };
				});
				processFileRecords(records);
			}

			function readEntryRecursively(entry, pathPrefix) {
				return new Promise(function(resolve) {
					if (!entry) {
						resolve([]);
						return;
					}
					if (entry.isFile) {
						entry.file(function(file) {
							resolve([{ file: file, folderPath: pathPrefix }]);
						}, function() {
							resolve([]);
						});
					} else if (entry.isDirectory) {
						var reader = entry.createReader();
						var allEntries = [];
						var readBatch = function() {
							reader.readEntries(function(batch) {
								if (!batch || !batch.length) {
									var nextPrefix = pathPrefix ? (pathPrefix + '/' + entry.name) : entry.name;
									Promise.all(allEntries.map(function(child) {
										return readEntryRecursively(child, nextPrefix);
									})).then(function(nested) {
										resolve([].concat.apply([], nested));
									});
								} else {
									allEntries = allEntries.concat(Array.prototype.slice.call(batch));
									readBatch();
								}
							}, function() {
								resolve([]);
							});
						};
						readBatch();
					} else {
						resolve([]);
					}
				});
			}

			if (listWrap) {
				listWrap.addEventListener('click', function(e) {
					var copyBtn = e.target.closest('.js-copy-webp');
					if (copyBtn) {
						var cIdx = parseInt(copyBtn.getAttribute('data-idx'), 10);
						var target = items[cIdx];
						if (target && target.webpBlob && navigator.clipboard && window.ClipboardItem) {
							navigator.clipboard.write([
								new ClipboardItem({ 'image/webp': target.webpBlob })
							]).then(function() {
								copyBtn.textContent = 'Copied';
								setTimeout(function() { copyBtn.textContent = 'Copy'; }, 1400);
							}).catch(function() {
								copyBtn.textContent = 'Saved';
								setTimeout(function() { copyBtn.textContent = 'Copy'; }, 1400);
							});
						}
						return;
					}

					var remBtn = e.target.closest('.js-remove-webp');
					if (remBtn) {
						var rIdx = parseInt(remBtn.getAttribute('data-idx'), 10);
						if (items[rIdx] && items[rIdx].blobUrl) {
							URL.revokeObjectURL(items[rIdx].blobUrl);
						}
						items.splice(rIdx, 1);
						reprocessAll();
						if (!items.length) {
							renderAll();
						}
					}
				});
			}

			presetBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var q = btn.getAttribute('data-q');
					qualityInput.value = q;
					qualityLabel.textContent = q + '%';
					syncPresetButtons(q);
					reprocessAll();
				});
			});

			if (qualityInput && qualityLabel) {
				qualityInput.addEventListener('input', function() {
					qualityLabel.textContent = qualityInput.value + '%';
					syncPresetButtons(qualityInput.value);
				});
				qualityInput.addEventListener('change', reprocessAll);
			}

			if (maxWidthSelect) {
				maxWidthSelect.addEventListener('change', reprocessAll);
			}

			if (browseBtn && fileInput) {
				browseBtn.addEventListener('click', function(e) {
					e.stopPropagation();
					fileInput.click();
				});
			}

			if (folderBtn && folderInput) {
				folderBtn.addEventListener('click', function(e) {
					e.stopPropagation();
					folderInput.click();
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

					var dt = e.dataTransfer;
					if (dt && dt.items && dt.items.length && typeof dt.items[0].webkitGetAsEntry === 'function') {
						showStatus('Scanning dropped files & folders...');
						var entryPromises = [];
						for (var i = 0; i < dt.items.length; i++) {
							var entry = dt.items[i].webkitGetAsEntry();
							if (entry) {
								entryPromises.push(readEntryRecursively(entry, ''));
							}
						}
						Promise.all(entryPromises).then(function(results) {
							var flatRecords = [].concat.apply([], results);
							processFileRecords(flatRecords);
						});
					} else if (dt && dt.files) {
						handleFileList(dt.files);
					}
				});

				fileInput.addEventListener('change', function() {
					if (fileInput.files) {
						handleFileList(fileInput.files);
						fileInput.value = '';
					}
				});
			}

			if (folderInput) {
				folderInput.addEventListener('change', function() {
					if (folderInput.files) {
						handleFileList(folderInput.files);
						folderInput.value = '';
					}
				});
			}

			if (dlAllBtn) {
				dlAllBtn.addEventListener('click', function() {
					items.forEach(function(item, idx) {
						if (!item.blobUrl) return;
						setTimeout(function() {
							var a = document.createElement('a');
							a.href = item.blobUrl;
							a.download = item.outName;
							document.body.appendChild(a);
							a.click();
							document.body.removeChild(a);
						}, idx * 180);
					});
				});
			}

			if (clearAllBtn) {
				clearAllBtn.addEventListener('click', function() {
					items.forEach(function(item) {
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