<?php
/**
 * Template Name: Tool - CSS Linear Gradient Generator
 * Description: Client-side CSS linear-gradient generator with color pickers, hex inputs, angle slider/number, angle presets, live preview surface, one-click CSS copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_lgg_slug   = 'css_linear_gradient_generator';
$dnth_lgg_option = 'dnth_tool_usage_' . $dnth_lgg_slug;
$dnth_lgg_base   = 2980;

if ( false === get_option( $dnth_lgg_option ) ) {
	add_option( $dnth_lgg_option, $dnth_lgg_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_lgg_usage'] ) && '1' === $_POST['dnth_bump_lgg_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_lgg_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_lgg_option, $dnth_lgg_base );
		if ( $current < $dnth_lgg_base ) {
			$current = $dnth_lgg_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_lgg_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'CSS Linear Gradient Generator', 'devnahian' );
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
$server_lgg_count = max( $dnth_lgg_base, (int) get_option( $dnth_lgg_option, $dnth_lgg_base ) );
$lgg_usage_nonce  = wp_create_nonce( 'dnth_lgg_usage_nonce' );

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
				'Generates CSS linear-gradient() background rules with two colors and custom angle',
				'Syncs color pickers with hex inputs and quick angle presets',
				'Live visual preview box with one-click CSS copy',
				'Zero server upload browser-only CSS gradient generator',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How do I control the direction of a CSS linear gradient?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Adjust the Angle slider or number input (0deg to 360deg) or click an angle preset like 90deg or 135deg.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I enter hex color codes directly as well as using the color picker?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Each color has a visual picker paired with a hex input field so both stay synced.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Where can I use the generated background property?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Paste the background: linear-gradient(...) line into hero sections, buttons, cards, or banners in your CSS.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my chosen colors or gradient settings stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Gradient generation runs locally inside your browser; only an anonymous usage counter increments when you copy CSS.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom UI styling or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom frontend components, WordPress themes, or web tools, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-lgg-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-lgg-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-lgg-card {
				padding: 18px;
			}
		}
		.dnth-lgg-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-lgg-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-lgg-pill {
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
		.dnth-lgg-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-lgg-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-lgg-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-lgg-grid {
			display: grid;
			grid-template-columns: 1fr 1.05fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-lgg-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-lgg-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-lgg-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-lgg-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}
		@media (max-width: 560px) {
			.dnth-lgg-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-lgg-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 12px;
		}
		.dnth-lgg-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-lgg-color-row {
			display: flex;
			align-items: center;
			gap: 8px;
		}
		.dnth-lgg-color {
			width: 38px;
			height: 35px;
			padding: 2px;
			border: 1px solid #cbd5e1;
			border-radius: 8px;
			background: #ffffff;
			cursor: pointer;
		}
		.dnth-lgg-input {
			width: 100%;
			height: 35px;
			padding: 0 10px;
			border-radius: 8px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 12.8px;
			font-weight: 700;
		}
		.dnth-lgg-input:focus,
		.dnth-lgg-code:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-lgg-range {
			width: 100%;
			accent-color: #0284c7;
			cursor: pointer;
		}
		.dnth-lgg-presets {
			display: flex;
			flex-wrap: wrap;
			gap: 7px;
		}
		.dnth-lgg-preset {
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
		.dnth-lgg-preset:hover {
			border-color: #0284c7;
			color: #0284c7;
		}

		/* Preview & Output */
		.dnth-lgg-preview {
			width: 100%;
			height: 175px;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: linear-gradient(135deg, #0284c7, #0f172a);
		}
		.dnth-lgg-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-lgg-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-lgg-copy:hover {
			background: #0284c7;
		}
		.dnth-lgg-copy.is-copied {
			background: #15803d;
		}
		.dnth-lgg-code {
			width: 100%;
			min-height: 92px;
			padding: 13px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.62;
			resize: vertical;
		}

		/* SEO & FAQ */
		.dnth-lgg-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-lgg-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-lgg-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-lgg-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-lgg-seo-card p,
		.dnth-lgg-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-lgg-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-lgg-seo-card ol,
		.dnth-lgg-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-lgg-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-lgfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-lgfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-lgfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-lgfaq-item summary {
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
		.dnth-lgfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-lgfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-lgfaq-q-icon {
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
		.dnth-lgfaq-item[open] .dnth-lgfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-lgfaq-chevron {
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
		.dnth-lgfaq-item[open] .dnth-lgfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-lgfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-lgfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-lgfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-lgfaq-cta-box {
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
		.dnth-lgfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-lgfaq-cta-btn {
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
		.dnth-lgfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Pick two colors and an angle to generate smooth CSS linear-gradient background rules locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-lgg-wrap">
		<div class="dnth-container">
			<div class="dnth-lgg-card">
				<div class="dnth-lgg-topbar">
					<div class="dnth-lgg-pills">
						<span class="dnth-lgg-pill"><?php esc_html_e( 'CSS Linear Gradient', 'devnahian' ); ?></span>
						<span class="dnth-lgg-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-lgg-pill is-green" title="<?php esc_attr_e( 'Total CSS gradients copied', 'devnahian' ); ?>">
							<span class="dnth-lgg-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-lgg-usage-num"><?php echo esc_html( number_format_i18n( $server_lgg_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-lgg-note"><?php esc_html_e( '2 stops, angle presets & live preview', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-lgg-grid">
					<div class="dnth-lgg-panel">
						<h2><?php esc_html_e( 'Colors & Angle', 'devnahian' ); ?></h2>

						<div class="dnth-lgg-row-2">
							<div class="dnth-lgg-field">
								<label for="dnth-g-c1-hex"><?php esc_html_e( 'Start Color', 'devnahian' ); ?></label>
								<div class="dnth-lgg-color-row">
									<input type="color" id="dnth-g-c1-pick" class="dnth-lgg-color" value="#0284c7" aria-label="Start color picker" />
									<input type="text" id="dnth-g-c1-hex" class="dnth-lgg-input" value="#0284c7" maxlength="7" />
								</div>
							</div>
							<div class="dnth-lgg-field">
								<label for="dnth-g-c2-hex"><?php esc_html_e( 'End Color', 'devnahian' ); ?></label>
								<div class="dnth-lgg-color-row">
									<input type="color" id="dnth-g-c2-pick" class="dnth-lgg-color" value="#0f172a" aria-label="End color picker" />
									<input type="text" id="dnth-g-c2-hex" class="dnth-lgg-input" value="#0f172a" maxlength="7" />
								</div>
							</div>
						</div>

						<div class="dnth-lgg-field">
							<label for="dnth-g-angle-num"><?php esc_html_e( 'Angle (deg)', 'devnahian' ); ?></label>
							<input type="range" id="dnth-g-angle-range" class="dnth-lgg-range" min="0" max="360" value="135" />
							<input type="number" id="dnth-g-angle-num" class="dnth-lgg-input" min="0" max="360" value="135" />
						</div>

						<div class="dnth-lgg-presets" role="group" aria-label="<?php esc_attr_e( 'Angle presets', 'devnahian' ); ?>">
							<button type="button" class="dnth-lgg-preset" data-ang="0">0deg</button>
							<button type="button" class="dnth-lgg-preset" data-ang="90">90deg</button>
							<button type="button" class="dnth-lgg-preset" data-ang="135">135deg</button>
							<button type="button" class="dnth-lgg-preset" data-ang="180">180deg</button>
						</div>
					</div>

					<div class="dnth-lgg-panel">
						<div class="dnth-lgg-out-head">
							<h2><?php esc_html_e( 'Live Preview & CSS', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-lgg-copy" id="dnth-g-copy-btn">
								<span id="dnth-g-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-lgg-preview" id="dnth-g-preview"></div>
						<textarea id="dnth-g-code" class="dnth-lgg-code" aria-label="<?php esc_attr_e( 'Generated CSS linear-gradient rule', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-lgg-seo">
				<div class="dnth-lgg-seo-grid">
					<div class="dnth-lgg-seo-card">
						<h2><?php esc_html_e( 'How to Create a CSS Linear Gradient', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Start & End Colors:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use the color pickers or enter 6-digit hex values for both gradient stops.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Set the Angle:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Drag the slider, type a degree value, or pick a preset angle.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Preview & Copy CSS:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check the preview box and click Copy CSS to paste the background rule into your stylesheet.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-lgg-seo-card">
						<h2><?php esc_html_e( 'Gradient Design Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Contrast High Over Text:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Ensure headings or buttons placed on top of a gradient remain easy to read across both ends.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Pair Complementary or Analogous Hues:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Subtle shifts in hue or lightness often feel cleaner than harsh color jumps.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Match Angle to Layout Flow:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Diagonal angles like 135deg add subtle depth to cards and hero panels.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-lgg-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-lgfaq-list" id="dnth-lgg-faq">
						<details class="dnth-lgfaq-item" open>
							<summary>
								<span class="dnth-lgfaq-q-left">
									<span class="dnth-lgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a10 10 0 0 1 0 20V2z"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I control the direction of a CSS linear gradient?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lgfaq-answer">
								<p><?php esc_html_e( 'Adjust the Angle slider or input (0–360deg) or click a quick preset like 90deg or 135deg.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lgfaq-item">
							<summary>
								<span class="dnth-lgfaq-q-left">
									<span class="dnth-lgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I enter hex color codes directly as well as using the color picker?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lgfaq-answer">
								<p><?php esc_html_e( 'Yes. Each stop has both a color picker and a hex text input that stay in sync.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lgfaq-item">
							<summary>
								<span class="dnth-lgfaq-q-left">
									<span class="dnth-lgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Where can I use the generated background property?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lgfaq-answer">
								<p><?php esc_html_e( 'Paste the background: linear-gradient(...) declaration into sections, cards, or buttons in your CSS.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lgfaq-item">
							<summary>
								<span class="dnth-lgfaq-q-left">
									<span class="dnth-lgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my chosen colors or gradient settings stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lgfaq-answer">
								<p><?php esc_html_e( 'No. Gradient generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lgfaq-item">
							<summary>
								<span class="dnth-lgfaq-q-left">
									<span class="dnth-lgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom UI styling or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lgfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom frontend components, WordPress themes, or web tools, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-lgfaq-cta-box">
									<span class="dnth-lgfaq-cta-text"><?php esc_html_e( 'Need custom UI or WordPress development?', 'devnahian' ); ?></span>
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
			var c1Pick = document.getElementById('dnth-g-c1-pick');
			var c1Hex = document.getElementById('dnth-g-c1-hex');
			var c2Pick = document.getElementById('dnth-g-c2-pick');
			var c2Hex = document.getElementById('dnth-g-c2-hex');
			var angRange = document.getElementById('dnth-g-angle-range');
			var angNum = document.getElementById('dnth-g-angle-num');
			var previewEl = document.getElementById('dnth-g-preview');
			var codeEl = document.getElementById('dnth-g-code');
			var copyBtn = document.getElementById('dnth-g-copy-btn');
			var copyLabel = document.getElementById('dnth-g-copy-label');
			var usageNumEl = document.getElementById('dnth-lgg-usage-num');
			var presets = document.querySelectorAll('.dnth-lgg-preset');
			var faqDetails = document.querySelectorAll('#dnth-lgg-faq details.dnth-lgfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $lgg_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_lgg_usage', '1');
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

			function normHex(val, fallback) {
				var s = String(val || '').trim();
				if (/^#[0-9a-fA-F]{6}$/.test(s)) return s.toLowerCase();
				if (/^[0-9a-fA-F]{6}$/.test(s)) return '#' + s.toLowerCase();
				return fallback;
			}

			function renderGradient() {
				var c1 = normHex(c1Hex ? c1Hex.value : c1Pick.value, '#0284c7');
				var c2 = normHex(c2Hex ? c2Hex.value : c2Pick.value, '#0f172a');
				var deg = Math.max(0, Math.min(360, parseInt(angNum ? angNum.value : angRange.value, 10) || 0));

				if (c1Pick) c1Pick.value = c1;
				if (c2Pick) c2Pick.value = c2;
				if (angRange) angRange.value = String(deg);
				if (angNum) angNum.value = String(deg);

				var rule = 'linear-gradient(' + deg + 'deg, ' + c1 + ', ' + c2 + ')';
				if (previewEl) previewEl.style.background = rule;
				if (codeEl) codeEl.value = 'background: ' + rule + ';';
			}

			if (c1Pick && c1Hex) {
				c1Pick.addEventListener('input', function() { c1Hex.value = c1Pick.value; renderGradient(); });
				c1Hex.addEventListener('input', function() {
					if (/^#?[0-9a-fA-F]{6}$/.test(c1Hex.value.trim())) {
						c1Pick.value = normHex(c1Hex.value, '#0284c7');
						renderGradient();
					}
				});
			}

			if (c2Pick && c2Hex) {
				c2Pick.addEventListener('input', function() { c2Hex.value = c2Pick.value; renderGradient(); });
				c2Hex.addEventListener('input', function() {
					if (/^#?[0-9a-fA-F]{6}$/.test(c2Hex.value.trim())) {
						c2Pick.value = normHex(c2Hex.value, '#0f172a');
						renderGradient();
					}
				});
			}

			if (angRange && angNum) {
				angRange.addEventListener('input', function() { angNum.value = angRange.value; renderGradient(); });
				angNum.addEventListener('input', renderGradient);
			}

			presets.forEach(function(btn) {
				btn.addEventListener('click', function() {
					if (angNum) {
						angNum.value = btn.getAttribute('data-ang') || '135';
						renderGradient();
					}
				});
			});

			if (copyBtn && codeEl) {
				copyBtn.addEventListener('click', function() {
					if (!codeEl.value.trim()) return;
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
						navigator.clipboard.writeText(codeEl.value).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			renderGradient();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();