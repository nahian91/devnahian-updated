<?php
/**
 * Template Name: Tool - Aspect Ratio & Responsive Image Size Calculator
 * Description: Client-side aspect ratio calculator, proportional width/height scaler, and responsive image size helper with live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_asp_slug   = 'aspect_ratio_image_calc';
$dnth_asp_option = 'dnth_tool_usage_' . $dnth_asp_slug;
$dnth_asp_base   = 2380;

if ( false === get_option( $dnth_asp_option ) ) {
	add_option( $dnth_asp_option, $dnth_asp_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_asp_usage'] ) && '1' === $_POST['dnth_bump_asp_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_asp_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_asp_option, $dnth_asp_base );
		if ( $current < $dnth_asp_base ) {
			$current = $dnth_asp_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_asp_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Aspect Ratio & Responsive Image Size Calculator', 'devnahian' );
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

$contact_page_url = home_url( '/contact/' );
$server_asp_count = max( $dnth_asp_base, (int) get_option( $dnth_asp_option, $dnth_asp_base ) );
$asp_usage_nonce  = wp_create_nonce( 'dnth_asp_usage_nonce' );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'DesignApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Aspect ratio calculator with GCD simplification and common presets (16:9, 4:3, 1:1)',
				'Proportional width and height scaling for responsive containers',
				'CSS aspect-ratio snippet generator with one-click copy',
				'Zero server upload browser-only design and frontend calculator',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How does the aspect ratio calculator compute scaled dimensions?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It derives the ratio from your base width and height (or a chosen preset) and scales the opposite dimension proportionally when you enter a target width or height.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why match image aspect ratios to their container boxes?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Matching container and image ratios prevents excessive cropping or distortion and helps avoid unnecessary byte transfers.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How do I use the generated CSS aspect-ratio rule?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Copy the CSS aspect-ratio declaration and apply it to your image wrapper or card container so layout space stays consistent across screen sizes.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my dimensions or layouts stored on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All calculations run locally inside your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom responsive UI or WordPress theme work?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need responsive frontend engineering, custom layouts, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-asp-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-asp-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-asp-card {
				padding: 18px;
			}
		}
		.dnth-asp-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-asp-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-asp-pill {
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
		.dnth-asp-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-asp-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-asp-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Presets Bar */
		.dnth-asp-presets {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px 18px;
			margin-bottom: 22px;
		}
		.dnth-asp-plabel {
			font-size: 12px;
			font-weight: 800;
			text-transform: uppercase;
			color: #64748b;
			margin-right: 4px;
		}
		.dnth-asp-preset-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 6px 13px;
			border-radius: 9px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-asp-preset-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}

		/* Grid */
		.dnth-asp-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-asp-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-asp-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-asp-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-asp-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-asp-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 12px 14px;
		}
		.dnth-asp-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-asp-input {
			width: 100%;
			height: 38px;
			padding: 0 11px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13.5px;
			font-weight: 700;
		}
		.dnth-asp-input:focus {
			outline: none;
			border-color: #0284c7;
			background: #ffffff;
		}

		/* Result Box */
		.dnth-asp-result-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 16px;
			display: flex;
			flex-direction: column;
			gap: 10px;
		}
		.dnth-asp-rrow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			font-size: 13px;
			padding: 5px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-asp-rrow:last-child {
			border-bottom: none;
		}
		.dnth-asp-rrow span {
			color: #475569;
			font-weight: 600;
		}
		.dnth-asp-rrow strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-asp-copy-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			background: #ffffff;
			border: 1px solid #cbd5e1;
			border-radius: 12px;
			padding: 10px 14px;
		}
		.dnth-asp-css-code {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			font-weight: 700;
			color: #0f172a;
			word-break: break-all;
		}
		.dnth-asp-copy-btn {
			padding: 7px 14px;
			border-radius: 9px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			flex-shrink: 0;
		}
		.dnth-asp-copy-btn:hover {
			background: #0284c7;
		}
		.dnth-asp-copy-btn.is-copied {
			background: #15803d;
		}

		/* SEO & FAQ */
		.dnth-asp-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-asp-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-asp-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-asp-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-asp-seo-card p,
		.dnth-asp-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-asp-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-asp-seo-card ol,
		.dnth-asp-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-asp-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-afaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-afaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-afaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-afaq-item summary {
			list-style: none;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			padding: 15px 18px;
			font-size: 14.5px;
			font-weight: 800;
			color: #0f172a;
			cursor: pointer;
			user-select: none;
		}
		.dnth-afaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-afaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-afaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #f0f9ff;
			color: #0369a1;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-afaq-item[open] .dnth-afaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-afaq-chevron {
			width: 28px;
			height: 28px;
			border-radius: 8px;
			background: #ffffff;
			border: 1px solid #cbd5e1;
			color: #475569;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
			transition: transform 0.2s ease, background 0.16s ease, color 0.16s ease, border-color 0.16s ease;
		}
		.dnth-afaq-item[open] .dnth-afaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-afaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-afaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-afaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-afaq-cta-box {
			margin-top: 14px;
			padding: 15px 18px;
			border-radius: 12px;
			background: linear-gradient(135deg, #f0f9ff 0%, #eff6ff 100%);
			border: 1px solid #bae6fd;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
		}
		.dnth-afaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-afaq-cta-btn {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			padding: 9px 16px;
			border-radius: 10px;
			background: #0284c7;
			color: #ffffff;
			font-size: 13px;
			font-weight: 700;
			text-decoration: none;
			transition: background 0.16s ease, transform 0.16s ease;
		}
		.dnth-afaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Calculate aspect ratios, scale image dimensions proportionally, and copy responsive CSS aspect-ratio rules locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-asp-wrap">
		<div class="dnth-container">
			<div class="dnth-asp-card">
				<div class="dnth-asp-topbar">
					<div class="dnth-asp-pills">
						<span class="dnth-asp-pill"><?php esc_html_e( 'Ratio & Scaling Calc', 'devnahian' ); ?></span>
						<span class="dnth-asp-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-asp-pill is-green" title="<?php esc_attr_e( 'Total ratio calculations copied', 'devnahian' ); ?>">
							<span class="dnth-asp-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-asp-usage-num"><?php echo esc_html( number_format_i18n( $server_asp_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-asp-note"><?php esc_html_e( 'Instant proportional sizing for UI & media', 'devnahian' ); ?></span>
				</div>

				<!-- Presets -->
				<div class="dnth-asp-presets" role="group" aria-label="<?php esc_attr_e( 'Common aspect ratio presets', 'devnahian' ); ?>">
					<span class="dnth-asp-plabel"><?php esc_html_e( 'Presets:', 'devnahian' ); ?></span>
					<button type="button" class="dnth-asp-preset-btn" data-w="1920" data-h="1080">16:9 (1920&times;1080)</button>
					<button type="button" class="dnth-asp-preset-btn" data-w="1200" data-h="900">4:3 (1200&times;900)</button>
					<button type="button" class="dnth-asp-preset-btn" data-w="1080" data-h="1080">1:1 (1080&times;1080)</button>
					<button type="button" class="dnth-asp-preset-btn" data-w="1080" data-h="1350">4:5 (1080&times;1350)</button>
				</div>

				<!-- Workspace -->
				<div class="dnth-asp-grid">
					<div class="dnth-asp-panel">
						<div class="dnth-asp-row-2">
							<div class="dnth-asp-field">
								<label for="dnth-a-w"><?php esc_html_e( 'Source Width (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-a-w" class="dnth-asp-input" min="1" value="1200" />
							</div>
							<div class="dnth-asp-field">
								<label for="dnth-a-h"><?php esc_html_e( 'Source Height (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-a-h" class="dnth-asp-input" min="1" value="630" />
							</div>
						</div>

						<div class="dnth-asp-row-2">
							<div class="dnth-asp-field">
								<label for="dnth-a-tw"><?php esc_html_e( 'Target Width (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-a-tw" class="dnth-asp-input" min="1" value="800" />
							</div>
							<div class="dnth-asp-field">
								<label for="dnth-a-th"><?php esc_html_e( 'Scaled Height (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-a-th" class="dnth-asp-input" min="1" value="420" readonly />
							</div>
						</div>
					</div>

					<div class="dnth-asp-panel">
						<div class="dnth-asp-result-card">
							<div class="dnth-asp-rrow">
								<span><?php esc_html_e( 'Simplified Ratio', 'devnahian' ); ?></span>
								<strong id="dnth-a-ratio">40 : 21</strong>
							</div>
							<div class="dnth-asp-rrow">
								<span><?php esc_html_e( 'Decimal Ratio', 'devnahian' ); ?></span>
								<strong id="dnth-a-dec">1.905</strong>
							</div>
							<div class="dnth-asp-rrow">
								<span><?php esc_html_e( 'Scaled Dimensions', 'devnahian' ); ?></span>
								<strong id="dnth-a-scaled">800 &times; 420 px</strong>
							</div>
						</div>

						<div class="dnth-asp-copy-row">
							<code class="dnth-asp-css-code" id="dnth-a-css">aspect-ratio: 1200 / 630;</code>
							<button type="button" class="dnth-asp-copy-btn" id="dnth-a-copy-btn">
								<span id="dnth-a-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
							</button>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-asp-seo">
				<div class="dnth-asp-seo-grid">
					<div class="dnth-asp-seo-card">
						<h2><?php esc_html_e( 'How to Calculate Proportional Image Sizes', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Source Dimensions or Pick a Preset:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Input your original width and height, or click a common ratio preset.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Set Target Width:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter the desired display width to compute the matching height automatically.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy CSS Aspect Ratio:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the CSS aspect-ratio snippet for responsive containers.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-asp-seo-card">
						<h2><?php esc_html_e( 'Responsive Media Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Avoid Oversized Assets:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Serve dimensions close to actual layout size rather than huge raw files.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Prevent Layout Shifts:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Consistent aspect ratios help keep layouts steady as media loads.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Mobile & Desktop Frames:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check how cards and banners frame across viewport sizes.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-asp-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-afaq-list" id="dnth-asp-faq">
						<details class="dnth-afaq-item" open>
							<summary>
								<span class="dnth-afaq-q-left">
									<span class="dnth-afaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the aspect ratio calculator compute scaled dimensions?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-afaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-afaq-answer">
								<p><?php esc_html_e( 'It scales height proportionally from your source width and height based on your target width.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-afaq-item">
							<summary>
								<span class="dnth-afaq-q-left">
									<span class="dnth-afaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 3H3v18h18V3z"/></svg>
									</span>
									<span><?php esc_html_e( 'Why match image aspect ratios to their container boxes?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-afaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-afaq-answer">
								<p><?php esc_html_e( 'Matching ratios avoids awkward cropping or distortion across viewports.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-afaq-item">
							<summary>
								<span class="dnth-afaq-q-left">
									<span class="dnth-afaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I use the generated CSS aspect-ratio rule?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-afaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-afaq-answer">
								<p><?php esc_html_e( 'Copy the CSS rule and apply it to your container or image wrapper.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-afaq-item">
							<summary>
								<span class="dnth-afaq-q-left">
									<span class="dnth-afaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my dimensions or layouts stored on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-afaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-afaq-answer">
								<p><?php esc_html_e( 'No. Calculations run locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-afaq-item">
							<summary>
								<span class="dnth-afaq-q-left">
									<span class="dnth-afaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom responsive UI or WordPress theme work?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-afaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-afaq-answer">
								<p><?php esc_html_e( 'Yes. If you need responsive frontend engineering, custom layouts, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-afaq-cta-box">
									<span class="dnth-afaq-cta-text"><?php esc_html_e( 'Need responsive UI work or WordPress development?', 'devnahian' ); ?></span>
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
			var wEl = document.getElementById('dnth-a-w');
			var hEl = document.getElementById('dnth-a-h');
			var twEl = document.getElementById('dnth-a-tw');
			var thEl = document.getElementById('dnth-a-th');
			var ratioEl = document.getElementById('dnth-a-ratio');
			var decEl = document.getElementById('dnth-a-dec');
			var scaledEl = document.getElementById('dnth-a-scaled');
			var cssEl = document.getElementById('dnth-a-css');
			var copyBtn = document.getElementById('dnth-a-copy-btn');
			var copyLabel = document.getElementById('dnth-a-copy-label');
			var presetBtns = document.querySelectorAll('.dnth-asp-preset-btn');
			var usageNumEl = document.getElementById('dnth-asp-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-asp-faq details.dnth-afaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $asp_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_asp_usage', '1');
				fd.append('nonce', trackNonce);
				fd.append('added', '1');
				fetch(trackUrl, {
					method: 'POST',
					credentials: 'same-origin',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					body: fd.toString()
				}).then(function(r) { return r.json(); }).then(function(d) {
					if (d && d.success && d.data && typeof d.data.total === 'number' && usageNumEl) {
						usageNumEl.textContent = d.data.total.toLocaleString() + '+';
					}
				}).catch(function() {});
			}

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function gcd(a, b) {
				var x = Math.abs(Math.round(a));
				var y = Math.abs(Math.round(b));
				while (y !== 0) {
					var t = y;
					y = x % y;
					x = t;
				}
				return x || 1;
			}

			function calcRatio() {
				var w = Math.max(1, parseInt(wEl ? wEl.value : 1200, 10) || 1200);
				var h = Math.max(1, parseInt(hEl ? hEl.value : 630, 10) || 630);
				var tw = Math.max(1, parseInt(twEl ? twEl.value : 800, 10) || 800);
				var th = Math.max(1, Math.round((tw * h) / w));

				var g = gcd(w, h);
				var rw = Math.round(w / g);
				var rh = Math.round(h / g);

				if (thEl) thEl.value = String(th);
				if (ratioEl) ratioEl.textContent = rw + ' : ' + rh;
				if (decEl) decEl.textContent = (w / h).toFixed(3);
				if (scaledEl) scaledEl.textContent = tw + ' \u00D7 ' + th + ' px';
				if (cssEl) cssEl.textContent = 'aspect-ratio: ' + w + ' / ' + h + ';';
			}

			[wEl, hEl, twEl].forEach(function(el) {
				if (el) el.addEventListener('input', calcRatio);
			});

			presetBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					if (wEl) wEl.value = btn.getAttribute('data-w') || '1920';
					if (hEl) hEl.value = btn.getAttribute('data-h') || '1080';
					calcRatio();
				});
			});

			if (copyBtn && cssEl) {
				copyBtn.addEventListener('click', function() {
					var txt = cssEl.textContent || '';
					if (!txt) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy CSS';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(txt).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			calcRatio();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();