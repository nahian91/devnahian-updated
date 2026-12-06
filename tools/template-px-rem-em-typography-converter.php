<?php
/**
 * Template Name: Tool - PX to REM / EM Typography Converter
 * Description: Client-side PX to REM and EM typography unit converter with base font size, parent font size for EM, live scale reference list, one-click CSS copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_prm_slug   = 'px_rem_em_typography_converter';
$dnth_prm_option = 'dnth_tool_usage_' . $dnth_prm_slug;
$dnth_prm_base   = 2840;

if ( false === get_option( $dnth_prm_option ) ) {
	add_option( $dnth_prm_option, $dnth_prm_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_prm_usage'] ) && '1' === $_POST['dnth_bump_prm_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_prm_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_prm_option, $dnth_prm_base );
		if ( $current < $dnth_prm_base ) {
			$current = $dnth_prm_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_prm_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'PX to REM / EM Typography Converter', 'devnahian' );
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
$server_prm_count = max( $dnth_prm_base, (int) get_option( $dnth_prm_option, $dnth_prm_base ) );
$prm_usage_nonce  = wp_create_nonce( 'dnth_prm_usage_nonce' );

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
				'Converts PX values to REM using root font size and EM using parent font size',
				'Provides quick preset font sizes and a live reference scale',
				'Generates clean CSS font-size declarations with one-click copy',
				'Zero server upload browser-only typography unit converter',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'What is the difference between REM and EM in CSS typography?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'REM is relative to the root element (html) font size, while EM is relative to the computed font size of the element or its parent container.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why does EM sometimes compound on nested elements?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Because EM inherits from the parent element\'s font size, nesting elements with EM font sizes multiplies the scale at each level.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What root font size should I use if my site uses 16px?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Keep Root Font Size at 16px so 1rem equals 16px and every conversion matches standard browser defaults.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my font size inputs or conversions stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All calculations run locally inside your browser; only an anonymous usage counter increments when you copy CSS.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom frontend or WordPress design system work?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom CSS architecture, WordPress themes, or web tools, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-prm-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-prm-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-prm-card {
				padding: 18px;
			}
		}
		.dnth-prm-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-prm-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-prm-pill {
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
		.dnth-prm-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-prm-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-prm-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-prm-grid {
			display: grid;
			grid-template-columns: 1fr 1.05fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-prm-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-prm-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-prm-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-prm-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}
		@media (max-width: 560px) {
			.dnth-prm-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-prm-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 12px;
		}
		.dnth-prm-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-prm-input {
			width: 100%;
			height: 36px;
			padding: 0 10px;
			border-radius: 8px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 700;
		}
		.dnth-prm-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-prm-presets {
			display: flex;
			flex-wrap: wrap;
			gap: 7px;
		}
		.dnth-prm-preset {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 5px 11px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-prm-preset:hover {
			border-color: #0284c7;
			color: #0284c7;
		}

		/* Results & CSS */
		.dnth-prm-res-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		.dnth-prm-res-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 13px;
			padding: 14px;
		}
		.dnth-prm-res-label {
			font-size: 11.5px;
			font-weight: 700;
			color: #64748b;
			text-transform: uppercase;
			letter-spacing: 0.04em;
		}
		.dnth-prm-res-val {
			margin-top: 4px;
			font-size: 1.32rem;
			font-weight: 900;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-prm-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-prm-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-prm-copy:hover {
			background: #0284c7;
		}
		.dnth-prm-copy.is-copied {
			background: #15803d;
		}
		.dnth-prm-code {
			width: 100%;
			min-height: 82px;
			padding: 12px;
			border-radius: 12px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.4px;
			line-height: 1.6;
			resize: vertical;
		}
		.dnth-prm-scale {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 13px;
			padding: 12px 14px;
			font-size: 12.2px;
			color: #334155;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			line-height: 1.7;
		}

		/* SEO & FAQ */
		.dnth-prm-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-prm-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-prm-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-prm-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-prm-seo-card p,
		.dnth-prm-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-prm-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-prm-seo-card ol,
		.dnth-prm-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-prm-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-prfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-prfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-prfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-prfaq-item summary {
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
		.dnth-prfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-prfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-prfaq-q-icon {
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
		.dnth-prfaq-item[open] .dnth-prfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-prfaq-chevron {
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
		.dnth-prfaq-item[open] .dnth-prfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-prfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-prfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-prfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-prfaq-cta-box {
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
		.dnth-prfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-prfaq-cta-btn {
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
		.dnth-prfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Convert PX font sizes to REM and EM units with root and parent size controls locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-prm-wrap">
		<div class="dnth-container">
			<div class="dnth-prm-card">
				<div class="dnth-prm-topbar">
					<div class="dnth-prm-pills">
						<span class="dnth-prm-pill"><?php esc_html_e( 'PX ↔ REM / EM', 'devnahian' ); ?></span>
						<span class="dnth-prm-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-prm-pill is-green" title="<?php esc_attr_e( 'Total CSS snippets copied', 'devnahian' ); ?>">
							<span class="dnth-prm-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-prm-usage-num"><?php echo esc_html( number_format_i18n( $server_prm_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-prm-note"><?php esc_html_e( 'Root font-size for REM • Parent size for EM', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-prm-grid">
					<div class="dnth-prm-panel">
						<h2><?php esc_html_e( 'Size Inputs', 'devnahian' ); ?></h2>

						<div class="dnth-prm-field">
							<label for="dnth-m-px"><?php esc_html_e( 'Target Size (px)', 'devnahian' ); ?></label>
							<input type="number" id="dnth-m-px" class="dnth-prm-input" min="1" max="500" step="0.5" value="24" />
						</div>

						<div class="dnth-prm-row-2">
							<div class="dnth-prm-field">
								<label for="dnth-m-root"><?php esc_html_e( 'Root Font Size (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-m-root" class="dnth-prm-input" min="4" max="120" step="0.5" value="16" />
							</div>
							<div class="dnth-prm-field">
								<label for="dnth-m-parent"><?php esc_html_e( 'Parent Size for EM (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-m-parent" class="dnth-prm-input" min="4" max="200" step="0.5" value="16" />
							</div>
						</div>

						<div class="dnth-prm-presets" role="group" aria-label="<?php esc_attr_e( 'Common pixel presets', 'devnahian' ); ?>">
							<button type="button" class="dnth-prm-preset" data-px="12">12px</button>
							<button type="button" class="dnth-prm-preset" data-px="14">14px</button>
							<button type="button" class="dnth-prm-preset" data-px="16">16px</button>
							<button type="button" class="dnth-prm-preset" data-px="20">20px</button>
							<button type="button" class="dnth-prm-preset" data-px="24">24px</button>
							<button type="button" class="dnth-prm-preset" data-px="32">32px</button>
							<button type="button" class="dnth-prm-preset" data-px="48">48px</button>
						</div>
					</div>

					<div class="dnth-prm-panel">
						<div class="dnth-prm-out-head">
							<h2><?php esc_html_e( 'Converted Values & CSS', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-prm-copy" id="dnth-m-copy-btn">
								<span id="dnth-m-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-prm-res-grid">
							<div class="dnth-prm-res-box">
								<div class="dnth-prm-res-label"><?php esc_html_e( 'REM (Root)', 'devnahian' ); ?></div>
								<div class="dnth-prm-res-val" id="dnth-m-rem-val">1.5rem</div>
							</div>
							<div class="dnth-prm-res-box">
								<div class="dnth-prm-res-label"><?php esc_html_e( 'EM (Parent)', 'devnahian' ); ?></div>
								<div class="dnth-prm-res-val" id="dnth-m-em-val">1.5em</div>
							</div>
						</div>

						<textarea id="dnth-m-css" class="dnth-prm-code" aria-label="<?php esc_attr_e( 'Generated CSS font-size snippet', 'devnahian' ); ?>"></textarea>

						<div class="dnth-prm-scale" id="dnth-m-scale"></div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-prm-seo">
				<div class="dnth-prm-seo-grid">
					<div class="dnth-prm-seo-card">
						<h2><?php esc_html_e( 'How to Convert PX to REM & EM', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Pixel & Base Sizes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Set your target PX size, root font size (typically 16px), and parent size for EM.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Inspect REM, EM & Scale:', 'devnahian' ); ?></strong> <?php esc_html_e( 'View converted REM and EM values along with common reference sizes.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy CSS:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Copy CSS to grab the font-size declaration for your stylesheet.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-prm-seo-card">
						<h2><?php esc_html_e( 'Typography Unit Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Prefer REM for Consistent Scales:', 'devnahian' ); ?></strong> <?php esc_html_e( 'REM stays predictable across nested components because it always references the root element.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Use EM When Scaling Locally:', 'devnahian' ); ?></strong> <?php esc_html_e( 'EM is helpful for spacing or icons that should scale with a local element\'s font size.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Base Sizes Accessible:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Respect user font-size preferences by avoiding rigid overrides where relative units work cleanly.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-prm-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-prfaq-list" id="dnth-prm-faq">
						<details class="dnth-prfaq-item" open>
							<summary>
								<span class="dnth-prfaq-q-left">
									<span class="dnth-prfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 7 4 4 20 4 20 7"/><line x1="9" y1="20" x2="15" y2="20"/><line x1="12" y1="4" x2="12" y2="20"/></svg>
									</span>
									<span><?php esc_html_e( 'What is the difference between REM and EM in CSS typography?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-prfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-prfaq-answer">
								<p><?php esc_html_e( 'REM is relative to the root (html) font size, whereas EM is relative to the element or parent font size.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-prfaq-item">
							<summary>
								<span class="dnth-prfaq-q-left">
									<span class="dnth-prfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Why does EM sometimes compound on nested elements?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-prfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-prfaq-answer">
								<p><?php esc_html_e( 'Nested elements with EM font sizes inherit from their parent, which can multiply the size across levels.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-prfaq-item">
							<summary>
								<span class="dnth-prfaq-q-left">
									<span class="dnth-prfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
									</span>
									<span><?php esc_html_e( 'What root font size should I use if my site uses 16px?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-prfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-prfaq-answer">
								<p><?php esc_html_e( 'Keep Root Font Size at 16px so 1rem equals 16px.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-prfaq-item">
							<summary>
								<span class="dnth-prfaq-q-left">
									<span class="dnth-prfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my font size inputs or conversions stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-prfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-prfaq-answer">
								<p><?php esc_html_e( 'No. All calculations run locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-prfaq-item">
							<summary>
								<span class="dnth-prfaq-q-left">
									<span class="dnth-prfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom frontend or WordPress design system work?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-prfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-prfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom CSS architecture, WordPress themes, or web tools, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-prfaq-cta-box">
									<span class="dnth-prfaq-cta-text"><?php esc_html_e( 'Need custom frontend or WordPress work?', 'devnahian' ); ?></span>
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
			var pxEl = document.getElementById('dnth-m-px');
			var rootEl = document.getElementById('dnth-m-root');
			var parentEl = document.getElementById('dnth-m-parent');
			var remValEl = document.getElementById('dnth-m-rem-val');
			var emValEl = document.getElementById('dnth-m-em-val');
			var cssEl = document.getElementById('dnth-m-css');
			var scaleEl = document.getElementById('dnth-m-scale');
			var copyBtn = document.getElementById('dnth-m-copy-btn');
			var copyLabel = document.getElementById('dnth-m-copy-label');
			var usageNumEl = document.getElementById('dnth-prm-usage-num');
			var presets = document.querySelectorAll('.dnth-prm-preset');
			var faqDetails = document.querySelectorAll('#dnth-prm-faq details.dnth-prfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $prm_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_prm_usage', '1');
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

			function fmtUnit(num, unit) {
				var rounded = Math.round(num * 10000) / 10000;
				return rounded + unit;
			}

			function renderUnits() {
				var px = Math.max(0.5, parseFloat(pxEl ? pxEl.value : 24) || 24);
				var root = Math.max(1, parseFloat(rootEl ? rootEl.value : 16) || 16);
				var parent = Math.max(1, parseFloat(parentEl ? parentEl.value : 16) || 16);

				var remStr = fmtUnit(px / root, 'rem');
				var emStr = fmtUnit(px / parent, 'em');

				if (remValEl) remValEl.textContent = remStr;
				if (emValEl) emValEl.textContent = emStr;
				if (cssEl) {
					cssEl.value = 'font-size: ' + remStr + '; /* ' + px + 'px @ ' + root + 'px root | ' + emStr + ' @ ' + parent + 'px parent */';
				}

				if (scaleEl) {
					var refPx = [12, 14, 16, 20, 24, 32];
					scaleEl.innerHTML = refPx.map(function(p) {
						return p + 'px = ' + fmtUnit(p / root, 'rem') + ' (root ' + root + 'px)';
					}).join(' &nbsp;•&nbsp; ');
				}
			}

			presets.forEach(function(btn) {
				btn.addEventListener('click', function() {
					if (pxEl) {
						pxEl.value = btn.getAttribute('data-px') || '16';
						renderUnits();
					}
				});
			});

			[pxEl, rootEl, parentEl].forEach(function(el) {
				if (el) el.addEventListener('input', renderUnits);
			});

			if (copyBtn && cssEl) {
				copyBtn.addEventListener('click', function() {
					if (!cssEl.value.trim()) return;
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
						navigator.clipboard.writeText(cssEl.value).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			renderUnits();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();