<?php
/**
 * Template Name: Tool - CSS Glassmorphism & Shadow Studio
 * Description: Client-side CSS glassmorphism and layered box-shadow generator with light/dark glass tint, saturation control, live backdrop scenes, Tailwind & Vanilla CSS output, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Self-contained Usage Counter Storage & Lightweight AJAX Handler
 */
$dnth_tool_slug  = 'css_glass_studio';
$dnth_option_key = 'dnth_tool_usage_' . $dnth_tool_slug;
$dnth_base_count = 1560;

if ( false === get_option( $dnth_option_key ) ) {
	add_option( $dnth_option_key, $dnth_base_count, '', 'no' );
}

if ( isset( $_POST['dnth_track_tool_usage'] ) && $_POST['dnth_track_tool_usage'] === $dnth_tool_slug ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_usage_' . $dnth_tool_slug ) ) {
		$current = (int) get_option( $dnth_option_key, $dnth_base_count );
		$updated = $current + 1;
		update_option( $dnth_option_key, $updated, 'no' );
		wp_send_json_success( array( 'count' => $updated ) );
	}
	wp_send_json_error();
}

$usage_count = (int) get_option( $dnth_option_key, $dnth_base_count );
$usage_nonce = wp_create_nonce( 'dnth_usage_' . $dnth_tool_slug );

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'CSS Glassmorphism & Shadow Studio', 'devnahian' );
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
				'Live glassmorphism blur, saturation, opacity, and border generator',
				'Light and dark frosted glass tint modes with live backdrop scenes',
				'Layered CSS box-shadow controls with X/Y offset and blur',
				'Vanilla CSS and Tailwind CSS utility output with one-click copy',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How does CSS glassmorphism work in modern browsers?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Glassmorphism pairs a semi-transparent background color with backdrop-filter blur and saturation plus a subtle translucent border so underlying shapes soften behind the surface.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why include -webkit-backdrop-filter alongside backdrop-filter?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Including both properties helps maintain consistent frosted-glass rendering across Safari and WebKit-based browsers.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What should I watch out for with text over glass cards?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Keep background opacity high enough and choose dark or high-contrast text so body copy and labels remain easy to read over busy gradients or images.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my styles or settings saved on the server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All CSS generation and live previews run locally inside your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom frontend components or WordPress styling?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress UI components, responsive layouts, or tailored browser utilities, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-glass-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-glass-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 22px;
			padding: 28px;
			box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-glass-card {
				padding: 18px;
			}
		}
		.dnth-glass-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-glass-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-glass-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f5f3ff;
			border: 1px solid #ddd6fe;
			color: #5b21b6;
		}
		.dnth-glass-pill.is-blue {
			background: #f0f9ff;
			border-color: #bae6fd;
			color: #0369a1;
		}
		.dnth-glass-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 50%;
			background: #10b981;
			display: inline-block;
		}
		.dnth-glass-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Presets & Backdrop Bar */
		.dnth-glass-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px 18px;
			margin-bottom: 22px;
		}
		.dnth-glass-group {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-glass-lbl {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
			margin-right: 2px;
		}
		.dnth-gchip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 13px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-gchip:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-gchip.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Main Workspace */
		.dnth-glass-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-glass-grid {
				grid-template-columns: 1fr;
			}
		}

		.dnth-gcontrols {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-gtop-inputs {
			display: grid;
			grid-template-columns: 1fr auto;
			gap: 12px;
			padding-bottom: 12px;
			border-bottom: 1px solid #e2e8f0;
			align-items: end;
		}
		.dnth-gclass-row {
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.dnth-gclass-row label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-gclass-input {
			height: 38px;
			padding: 0 12px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 13px;
			font-weight: 700;
			width: 100%;
		}
		.dnth-gclass-input:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-gtint-picker {
			width: 46px;
			height: 38px;
			padding: 2px 4px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			cursor: pointer;
		}
		.dnth-gslider-item {
			display: flex;
			flex-direction: column;
			gap: 5px;
		}
		.dnth-gslider-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			font-size: 13px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-gslider-val {
			font-family: monospace;
			font-size: 12px;
			font-weight: 800;
			color: #0369a1;
			background: #e0f2fe;
			padding: 2px 8px;
			border-radius: 999px;
		}
		.dnth-grange {
			width: 100%;
			accent-color: #0284c7;
			cursor: pointer;
		}
		.dnth-gslider-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 520px) {
			.dnth-gslider-row-2 {
				grid-template-columns: 1fr;
			}
		}

		/* Preview + Code Stack */
		.dnth-gpreview-stack {
			display: flex;
			flex-direction: column;
			gap: 18px;
		}
		.dnth-gstage {
			position: relative;
			min-height: 300px;
			border-radius: 20px;
			padding: 28px;
			display: flex;
			align-items: center;
			justify-content: center;
			overflow: hidden;
			border: 1px solid #e2e8f0;
			background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 50%, #fae8ff 100%);
			transition: background 0.25s ease;
		}
		.dnth-gstage.is-sunset {
			background: linear-gradient(135deg, #ffedd5 0%, #fecdd3 52%, #e0f2fe 100%);
		}
		.dnth-gstage.is-mint {
			background: linear-gradient(135deg, #d1fae5 0%, #e0f2fe 55%, #ede9fe 100%);
		}
		.dnth-gstage.is-midnight {
			background: linear-gradient(135deg, #090d16 0%, #1e1b4b 50%, #0f172a 100%);
		}
		.dnth-gblob-a {
			position: absolute;
			width: 155px;
			height: 155px;
			border-radius: 999px;
			background: rgba(2, 132, 199, 0.38);
			top: 22px;
			left: 28px;
			pointer-events: none;
		}
		.dnth-gblob-b {
			position: absolute;
			width: 175px;
			height: 175px;
			border-radius: 999px;
			background: rgba(124, 58, 237, 0.34);
			bottom: 18px;
			right: 26px;
			pointer-events: none;
		}
		.dnth-gsample-card {
			position: relative;
			z-index: 1;
			max-width: 370px;
			width: 100%;
			padding: 24px 26px;
			color: #0f172a;
			transition: color 0.15s ease;
		}
		.dnth-gsample-card h3 {
			margin: 0 0 8px;
			font-size: 1.18rem;
			font-weight: 800;
			color: inherit;
		}
		.dnth-gsample-card p {
			margin: 0 0 16px;
			font-size: 0.91rem;
			line-height: 1.6;
			color: inherit;
			opacity: 0.88;
		}
		.dnth-gsample-chip {
			display: inline-block;
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 800;
			background: #0284c7;
			color: #ffffff;
		}

		/* CSS Code Box */
		.dnth-gcode-box {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 18px 20px;
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-gcode-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-gcode-head h2 {
			margin: 0;
			font-size: 1.04rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-gmode-tabs {
			display: inline-flex;
			background: #e2e8f0;
			padding: 3px;
			border-radius: 9px;
			gap: 2px;
		}
		.dnth-gmode-tab {
			border: none;
			background: transparent;
			color: #475569;
			font-size: 11.5px;
			font-weight: 700;
			padding: 4px 10px;
			border-radius: 7px;
			cursor: pointer;
		}
		.dnth-gmode-tab.is-active {
			background: #ffffff;
			color: #0f172a;
			box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
		}
		.dnth-gcode-btns {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-gcopy-btn {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: background 0.15s ease;
		}
		.dnth-gcopy-btn:hover {
			background: #0284c7;
		}
		.dnth-gcopy-btn.is-copied {
			background: #15803d;
		}
		.dnth-gdl-btn {
			padding: 8px 13px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-gdl-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-gcode-area {
			width: 100%;
			min-height: 215px;
			padding: 14px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.62;
			resize: vertical;
		}
		.dnth-gcode-area:focus {
			outline: none;
			border-color: #0284c7;
		}

		/* SEO Content & FAQ */
		.dnth-glass-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-glass-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-glass-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-glass-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-glass-seo-card p,
		.dnth-glass-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-glass-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-glass-seo-card ol,
		.dnth-glass-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-glass-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-gfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-gfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-gfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-gfaq-item summary {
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
		.dnth-gfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-gfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-gfaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #f5f3ff;
			color: #5b21b6;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-gfaq-item[open] .dnth-gfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-gfaq-chevron {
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
		.dnth-gfaq-item[open] .dnth-gfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-gfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-gfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-gfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-gfaq-cta-box {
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
		.dnth-gfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-gfaq-cta-btn {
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
		.dnth-gfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Craft frosted-glass UI cards and layered box-shadows with light/dark glass modes, live preview, and clean CSS or Tailwind output.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-glass-wrap">
		<div class="dnth-container">
			<div class="dnth-glass-card">
				<div class="dnth-glass-topbar">
					<div class="dnth-glass-pills">
						<span class="dnth-glass-pill"><?php esc_html_e( 'Glass & Shadow Studio', 'devnahian' ); ?></span>
						<span class="dnth-glass-pill is-blue"><?php esc_html_e( '100% Client-Side • Live CSS', 'devnahian' ); ?></span>
						<span class="dnth-glass-pill is-green" title="<?php esc_attr_e( 'Total CSS glass styles generated by visitors', 'devnahian' ); ?>">
							<span class="dnth-usage-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-usage-counter"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-glass-note"><?php esc_html_e( 'Adjust sliders to preview blur, saturation, borders & shadows in real time', 'devnahian' ); ?></span>
				</div>

				<!-- Presets & Backdrop Switcher -->
				<div class="dnth-glass-bar">
					<div class="dnth-glass-group" role="group" aria-label="<?php esc_attr_e( 'Style presets', 'devnahian' ); ?>">
						<span class="dnth-glass-lbl"><?php esc_html_e( 'Presets:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-gchip is-active" data-gpreset="frosted"><?php esc_html_e( 'Frosted Light', 'devnahian' ); ?></button>
						<button type="button" class="dnth-gchip" data-gpreset="darkglass"><?php esc_html_e( 'Dark Glass', 'devnahian' ); ?></button>
						<button type="button" class="dnth-gchip" data-gpreset="elevated"><?php esc_html_e( 'Soft Elevation', 'devnahian' ); ?></button>
						<button type="button" class="dnth-gchip" data-gpreset="crisp"><?php esc_html_e( 'Crisp Border', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-glass-group" role="group" aria-label="<?php esc_attr_e( 'Preview backdrop', 'devnahian' ); ?>">
						<span class="dnth-glass-lbl"><?php esc_html_e( 'Backdrop:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-gchip is-active" data-scene="sky"><?php esc_html_e( 'Sky & Indigo', 'devnahian' ); ?></button>
						<button type="button" class="dnth-gchip" data-scene="sunset"><?php esc_html_e( 'Warm Peach', 'devnahian' ); ?></button>
						<button type="button" class="dnth-gchip" data-scene="mint"><?php esc_html_e( 'Mint & Sky', 'devnahian' ); ?></button>
						<button type="button" class="dnth-gchip" data-scene="midnight"><?php esc_html_e( 'Midnight Dark', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Studio Grid -->
				<div class="dnth-glass-grid">
					<!-- Sliders -->
					<div class="dnth-gcontrols">
						<div class="dnth-gtop-inputs">
							<div class="dnth-gclass-row">
								<label for="dnth-g-selector"><?php esc_html_e( 'CSS Class Name', 'devnahian' ); ?></label>
								<input type="text" id="dnth-g-selector" class="dnth-gclass-input" value="glass-card" maxlength="60" />
							</div>
							<div class="dnth-gclass-row">
								<label for="dnth-g-tint"><?php esc_html_e( 'Glass Tint', 'devnahian' ); ?></label>
								<input type="color" id="dnth-g-tint" class="dnth-gtint-picker" value="#ffffff" title="<?php esc_attr_e( 'Choose light or dark glass base tint', 'devnahian' ); ?>" />
							</div>
						</div>

						<div class="dnth-gslider-row-2">
							<div class="dnth-gslider-item">
								<div class="dnth-gslider-top">
									<label for="dnth-g-blur"><?php esc_html_e( 'Backdrop Blur', 'devnahian' ); ?></label>
									<span class="dnth-gslider-val" id="dnth-g-blur-val">14px</span>
								</div>
								<input type="range" id="dnth-g-blur" class="dnth-grange" min="0" max="32" step="1" value="14" />
							</div>

							<div class="dnth-gslider-item">
								<div class="dnth-gslider-top">
									<label for="dnth-g-sat"><?php esc_html_e( 'Saturation', 'devnahian' ); ?></label>
									<span class="dnth-gslider-val" id="dnth-g-sat-val">140%</span>
								</div>
								<input type="range" id="dnth-g-sat" class="dnth-grange" min="100" max="220" step="5" value="140" />
							</div>
						</div>

						<div class="dnth-gslider-item">
							<div class="dnth-gslider-top">
								<label for="dnth-g-opacity"><?php esc_html_e( 'Surface Fill Opacity', 'devnahian' ); ?></label>
								<span class="dnth-gslider-val" id="dnth-g-opacity-val">72%</span>
							</div>
							<input type="range" id="dnth-g-opacity" class="dnth-grange" min="10" max="98" step="1" value="72" />
						</div>

						<div class="dnth-gslider-row-2">
							<div class="dnth-gslider-item">
								<div class="dnth-gslider-top">
									<label for="dnth-g-radius"><?php esc_html_e( 'Border Radius', 'devnahian' ); ?></label>
									<span class="dnth-gslider-val" id="dnth-g-radius-val">18px</span>
								</div>
								<input type="range" id="dnth-g-radius" class="dnth-grange" min="0" max="36" step="1" value="18" />
							</div>

							<div class="dnth-gslider-item">
								<div class="dnth-gslider-top">
									<label for="dnth-g-border"><?php esc_html_e( 'Border Opacity', 'devnahian' ); ?></label>
									<span class="dnth-gslider-val" id="dnth-g-border-val">75%</span>
								</div>
								<input type="range" id="dnth-g-border" class="dnth-grange" min="0" max="100" step="5" value="75" />
							</div>
						</div>

						<div class="dnth-gslider-row-2">
							<div class="dnth-gslider-item">
								<div class="dnth-gslider-top">
									<label for="dnth-g-shadow-x"><?php esc_html_e( 'Shadow Offset X', 'devnahian' ); ?></label>
									<span class="dnth-gslider-val" id="dnth-g-shadow-x-val">0px</span>
								</div>
								<input type="range" id="dnth-g-shadow-x" class="dnth-grange" min="-24" max="24" step="2" value="0" />
							</div>

							<div class="dnth-gslider-item">
								<div class="dnth-gslider-top">
									<label for="dnth-g-shadow-y"><?php esc_html_e( 'Shadow Offset Y', 'devnahian' ); ?></label>
									<span class="dnth-gslider-val" id="dnth-g-shadow-y-val">16px</span>
								</div>
								<input type="range" id="dnth-g-shadow-y" class="dnth-grange" min="0" max="48" step="2" value="16" />
							</div>
						</div>

						<div class="dnth-gslider-row-2">
							<div class="dnth-gslider-item">
								<div class="dnth-gslider-top">
									<label for="dnth-g-shadow-blur"><?php esc_html_e( 'Shadow Blur', 'devnahian' ); ?></label>
									<span class="dnth-gslider-val" id="dnth-g-shadow-blur-val">36px</span>
								</div>
								<input type="range" id="dnth-g-shadow-blur" class="dnth-grange" min="0" max="80" step="2" value="36" />
							</div>

							<div class="dnth-gslider-item">
								<div class="dnth-gslider-top">
									<label for="dnth-g-shadow-alpha"><?php esc_html_e( 'Shadow Opacity', 'devnahian' ); ?></label>
									<span class="dnth-gslider-val" id="dnth-g-shadow-alpha-val">12%</span>
								</div>
								<input type="range" id="dnth-g-shadow-alpha" class="dnth-grange" min="0" max="45" step="1" value="12" />
							</div>
						</div>
					</div>

					<!-- Preview & CSS Code -->
					<div class="dnth-gpreview-stack">
						<div class="dnth-gstage" id="dnth-gstage">
							<div class="dnth-gblob-a" aria-hidden="true"></div>
							<div class="dnth-gblob-b" aria-hidden="true"></div>
							<div class="dnth-gsample-card" id="dnth-gsample-card">
								<h3><?php esc_html_e( 'Glass & Shadow Preview', 'devnahian' ); ?></h3>
								<p><?php esc_html_e( 'Layered translucency, saturation, and soft elevation help UI panels stand out cleanly over rich backdrops.', 'devnahian' ); ?></p>
								<span class="dnth-gsample-chip"><?php esc_html_e( 'Live Component', 'devnahian' ); ?></span>
							</div>
						</div>

						<div class="dnth-gcode-box">
							<div class="dnth-gcode-head">
								<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
									<h2><?php esc_html_e( 'Generated Code', 'devnahian' ); ?></h2>
									<div class="dnth-gmode-tabs" role="group" aria-label="<?php esc_attr_e( 'Output format', 'devnahian' ); ?>">
										<button type="button" class="dnth-gmode-tab is-active" data-gmode="css">Vanilla CSS</button>
										<button type="button" class="dnth-gmode-tab" data-gmode="tailwind">Tailwind Classes</button>
									</div>
								</div>
								<div class="dnth-gcode-btns">
									<button type="button" class="dnth-gcopy-btn" id="dnth-g-copy-btn">
										<span id="dnth-g-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
									</button>
									<button type="button" class="dnth-gdl-btn" id="dnth-g-dl-btn"><?php esc_html_e( 'Download .CSS', 'devnahian' ); ?></button>
									<button type="button" class="dnth-gdl-btn" id="dnth-g-reset-btn"><?php esc_html_e( 'Reset', 'devnahian' ); ?></button>
								</div>
							</div>
							<textarea id="dnth-gcode-output" class="dnth-gcode-area" readonly aria-label="<?php esc_attr_e( 'Generated CSS code', 'devnahian' ); ?>"></textarea>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & UI Design Guide -->
			<div class="dnth-glass-seo">
				<div class="dnth-glass-seo-grid">
					<div class="dnth-glass-seo-card">
						<h2><?php esc_html_e( 'How to Design Clean Glass & Shadow Surfaces', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Start With a Preset or Backdrop:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pick Frosted Light or Dark Glass and switch backdrop scenes to test how the card interacts with colors underneath.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Tune Blur, Saturation & Fill Opacity:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Boosting backdrop saturation slightly (130%–160%) gives frosted panels a vibrant Apple-style glass depth while keeping text crisp.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy Vanilla CSS or Tailwind Classes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Set your preferred selector name and copy or download the generated CSS directly into your project.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-glass-seo-card">
						<h2><?php esc_html_e( 'Accessibility & Performance Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Maintain Strong Text Contrast:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Very transparent cards over bright or multicolored backgrounds can reduce contrast; raise fill opacity if body text looks faint.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Use Blur Intentionally:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Applying heavy backdrop blur to dozens of overlapping elements at once can make scrolling feel heavier on lower-powered devices.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Shadows Subtle:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Low-opacity, soft vertical shadows usually look cleaner than dark, harsh drop shadows.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-glass-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-gfaq-list" id="dnth-glass-faq">
						<details class="dnth-gfaq-item" open>
							<summary>
								<span class="dnth-gfaq-q-left">
									<span class="dnth-gfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="3"/><path d="M7 8h10"/></svg>
									</span>
									<span><?php esc_html_e( 'How does CSS glassmorphism work in modern browsers?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gfaq-answer">
								<p><?php esc_html_e( 'It combines a translucent background color with backdrop-filter blur and saturation plus a subtle border so background content softens behind the element.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gfaq-item">
							<summary>
								<span class="dnth-gfaq-q-left">
									<span class="dnth-gfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Why include -webkit-backdrop-filter alongside backdrop-filter?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gfaq-answer">
								<p><?php esc_html_e( 'Including -webkit-backdrop-filter helps ensure consistent glass rendering in Safari and WebKit-based browsers.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gfaq-item">
							<summary>
								<span class="dnth-gfaq-q-left">
									<span class="dnth-gfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/></svg>
									</span>
									<span><?php esc_html_e( 'What should I watch out for with text over glass cards?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gfaq-answer">
								<p><?php esc_html_e( 'Keep background opacity high enough and choose dark or high-contrast text so body copy and labels remain easy to read over busy gradients or images.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gfaq-item">
							<summary>
								<span class="dnth-gfaq-q-left">
									<span class="dnth-gfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my styles or settings saved on the server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gfaq-answer">
								<p><?php esc_html_e( 'No. Everything runs locally inside your browser with zero server storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gfaq-item">
							<summary>
								<span class="dnth-gfaq-q-left">
									<span class="dnth-gfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom frontend components or WordPress styling?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress UI components, responsive layouts, or tailored browser utilities, reach out directly.', 'devnahian' ); ?></p>
								<div class="dnth-gfaq-cta-box">
									<span class="dnth-gfaq-cta-text"><?php esc_html_e( 'Need custom WordPress frontend work or a tailored tool?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-gfaq-cta-btn">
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
			var selectorEl = document.getElementById('dnth-g-selector');
			var tintEl = document.getElementById('dnth-g-tint');
			var blurEl = document.getElementById('dnth-g-blur');
			var satEl = document.getElementById('dnth-g-sat');
			var opacityEl = document.getElementById('dnth-g-opacity');
			var radiusEl = document.getElementById('dnth-g-radius');
			var borderEl = document.getElementById('dnth-g-border');
			var shadowXEl = document.getElementById('dnth-g-shadow-x');
			var shadowYEl = document.getElementById('dnth-g-shadow-y');
			var shadowBlurEl = document.getElementById('dnth-g-shadow-blur');
			var shadowAlphaEl = document.getElementById('dnth-g-shadow-alpha');

			var blurVal = document.getElementById('dnth-g-blur-val');
			var satVal = document.getElementById('dnth-g-sat-val');
			var opacityVal = document.getElementById('dnth-g-opacity-val');
			var radiusVal = document.getElementById('dnth-g-radius-val');
			var borderVal = document.getElementById('dnth-g-border-val');
			var shadowXVal = document.getElementById('dnth-g-shadow-x-val');
			var shadowYVal = document.getElementById('dnth-g-shadow-y-val');
			var shadowBlurVal = document.getElementById('dnth-g-shadow-blur-val');
			var shadowAlphaVal = document.getElementById('dnth-g-shadow-alpha-val');

			var stageEl = document.getElementById('dnth-gstage');
			var sampleCard = document.getElementById('dnth-gsample-card');
			var codeOut = document.getElementById('dnth-gcode-output');
			var copyBtn = document.getElementById('dnth-g-copy-btn');
			var copyLabel = document.getElementById('dnth-g-copy-label');
			var dlBtn = document.getElementById('dnth-g-dl-btn');
			var resetBtn = document.getElementById('dnth-g-reset-btn');
			var usageCounterEl = document.getElementById('dnth-usage-counter');

			var presetBtns = document.querySelectorAll('[data-gpreset]');
			var sceneBtns = document.querySelectorAll('[data-scene]');
			var modeTabs = document.querySelectorAll('.dnth-gmode-tab');
			var faqDetails = document.querySelectorAll('#dnth-glass-faq details.dnth-gfaq-item');

			var currentCodeMode = 'css';
			var usageTrackedThisSession = false;
			var trackingConfig = {
				url: <?php echo wp_json_encode( $page_permalink ); ?>,
				slug: <?php echo wp_json_encode( $dnth_tool_slug ); ?>,
				nonce: <?php echo wp_json_encode( $usage_nonce ); ?>
			};

			function trackToolUsage() {
				if (usageTrackedThisSession) return;
				usageTrackedThisSession = true;

				var formData = new URLSearchParams();
				formData.append('dnth_track_tool_usage', trackingConfig.slug);
				formData.append('nonce', trackingConfig.nonce);

				fetch(trackingConfig.url, {
					method: 'POST',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					body: formData.toString()
				})
				.then(function(res) { return res.json(); })
				.then(function(data) {
					if (data && data.success && data.data && data.data.count && usageCounterEl) {
						usageCounterEl.textContent = Number(data.data.count).toLocaleString() + '+';
					}
				})
				.catch(function() {});
			}

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) {
								other.open = false;
							}
						});
					}
				});
			});

			var presets = {
				frosted: { tint: '#ffffff', blur: 14, sat: 140, opacity: 72, radius: 18, border: 75, sx: 0, sy: 16, sb: 36, sa: 12, scene: 'sky' },
				darkglass: { tint: '#0f172a', blur: 16, sat: 160, opacity: 62, radius: 18, border: 25, sx: 0, sy: 20, sb: 40, sa: 35, scene: 'midnight' },
				elevated: { tint: '#ffffff', blur: 8, sat: 120, opacity: 92, radius: 16, border: 50, sx: 0, sy: 20, sb: 44, sa: 14, scene: 'sky' },
				crisp: { tint: '#ffffff', blur: 10, sat: 130, opacity: 80, radius: 14, border: 95, sx: 0, sy: 8, sb: 20, sa: 8, scene: 'mint' }
			};

			function hexToRgbObj(hex) {
				var clean = String(hex || '#ffffff').replace('#', '');
				if (clean.length === 3) clean = clean[0]+clean[0]+clean[1]+clean[1]+clean[2]+clean[2];
				return {
					r: parseInt(clean.slice(0, 2), 16) || 255,
					g: parseInt(clean.slice(2, 4), 16) || 255,
					b: parseInt(clean.slice(4, 6), 16) || 255
				};
			}

			function sanitizeClassName(raw) {
				var clean = String(raw || '')
					.trim()
					.replace(/^\.+/, '')
					.replace(/[^a-zA-Z0-9_-]+/g, '-')
					.replace(/^-+|-+$/g, '');
				return clean || 'glass-card';
			}

			function updateGlass() {
				var className = sanitizeClassName(selectorEl ? selectorEl.value : 'glass-card');
				var tintHex = tintEl ? tintEl.value : '#ffffff';
				var rgb = hexToRgbObj(tintHex);
				var isDarkTint = (0.299 * rgb.r + 0.587 * rgb.g + 0.114 * rgb.b) < 130;

				var blur = parseInt(blurEl.value, 10) || 0;
				var sat = parseInt(satEl.value, 10) || 100;
				var opPct = parseInt(opacityEl.value, 10) || 0;
				var radius = parseInt(radiusEl.value, 10) || 0;
				var brPct = parseInt(borderEl.value, 10) || 0;
				var sx = parseInt(shadowXEl.value, 10) || 0;
				var sy = parseInt(shadowYEl.value, 10) || 0;
				var sb = parseInt(shadowBlurEl.value, 10) || 0;
				var saPct = parseInt(shadowAlphaEl.value, 10) || 0;

				var fillAlpha = (opPct / 100).toFixed(2);
				var borderAlpha = (brPct / 100).toFixed(2);
				var shadowAlpha = (saPct / 100).toFixed(2);

				if (blurVal) blurVal.textContent = blur + 'px';
				if (satVal) satVal.textContent = sat + '%';
				if (opacityVal) opacityVal.textContent = opPct + '%';
				if (radiusVal) radiusVal.textContent = radius + 'px';
				if (borderVal) borderVal.textContent = brPct + '%';
				if (shadowXVal) shadowXVal.textContent = sx + 'px';
				if (shadowYVal) shadowYVal.textContent = sy + 'px';
				if (shadowBlurVal) shadowBlurVal.textContent = sb + 'px';
				if (shadowAlphaVal) shadowAlphaVal.textContent = saPct + '%';

				var bgRgba = 'rgba(' + rgb.r + ', ' + rgb.g + ', ' + rgb.b + ', ' + fillAlpha + ')';
				var borderRgba = 'rgba(255, 255, 255, ' + borderAlpha + ')';
				var shadowCss = sx + 'px ' + sy + 'px ' + sb + 'px rgba(15, 23, 42, ' + shadowAlpha + ')';
				var filterCss = 'blur(' + blur + 'px) saturate(' + sat + '%)';

				if (sampleCard) {
					sampleCard.style.background = bgRgba;
					sampleCard.style.border = '1px solid ' + borderRgba;
					sampleCard.style.borderRadius = radius + 'px';
					sampleCard.style.boxShadow = shadowCss;
					sampleCard.style.backdropFilter = filterCss;
					sampleCard.style.webkitBackdropFilter = filterCss;
					sampleCard.style.color = isDarkTint ? '#f8fafc' : '#0f172a';
				}

				if (currentCodeMode === 'tailwind') {
					var twClasses = [
						'bg-[' + tintHex + ']/' + opPct,
						'backdrop-blur-[' + blur + 'px]',
						'backdrop-saturate-[' + sat + '%]',
						'border',
						'border-white/' + brPct,
						'rounded-[' + radius + 'px]',
						'shadow-[' + sx + 'px_' + sy + 'px_' + sb + 'px_rgba(15,23,42,' + shadowAlpha + ')]'
					].join(' ');
					if (codeOut) {
						codeOut.value = '<!-- Tailwind CSS Utility Classes -->\n<div class="' + twClasses + '">\n  <!-- Your content -->\n</div>';
					}
				} else {
					var cssText = [
						'.' + className + ' {',
						'  background: ' + bgRgba + ';',
						'  backdrop-filter: ' + filterCss + ';',
						'  -webkit-backdrop-filter: ' + filterCss + ';',
						'  border: 1px solid ' + borderRgba + ';',
						'  border-radius: ' + radius + 'px;',
						'  box-shadow: ' + shadowCss + ';',
						'}'
					].join('\n');

					if (codeOut) {
						codeOut.value = cssText;
					}
				}
			}

			modeTabs.forEach(function(tab) {
				tab.addEventListener('click', function() {
					modeTabs.forEach(function(t) { t.classList.remove('is-active'); });
					tab.classList.add('is-active');
					currentCodeMode = tab.getAttribute('data-gmode') || 'css';
					if (copyLabel) copyLabel.textContent = currentCodeMode === 'tailwind' ? 'Copy Classes' : 'Copy CSS';
					updateGlass();
				});
			});

			presetBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var key = btn.getAttribute('data-gpreset');
					var p = presets[key];
					if (!p) return;
					presetBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');

					if (tintEl) tintEl.value = p.tint;
					blurEl.value = p.blur;
					satEl.value = p.sat;
					opacityEl.value = p.opacity;
					radiusEl.value = p.radius;
					borderEl.value = p.border;
					shadowXEl.value = p.sx;
					shadowYEl.value = p.sy;
					shadowBlurEl.value = p.sb;
					shadowAlphaEl.value = p.sa;

					if (p.scene) {
						var targetSceneBtn = document.querySelector('[data-scene="' + p.scene + '"]');
						if (targetSceneBtn) targetSceneBtn.click();
					}
					trackToolUsage();
					updateGlass();
				});
			});

			sceneBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var scene = btn.getAttribute('data-scene') || 'sky';
					sceneBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					if (stageEl) {
						stageEl.classList.remove('is-sunset', 'is-mint', 'is-midnight');
						if (scene === 'sunset') stageEl.classList.add('is-sunset');
						if (scene === 'mint') stageEl.classList.add('is-mint');
						if (scene === 'midnight') stageEl.classList.add('is-midnight');
					}
				});
			});

			[selectorEl, tintEl, blurEl, satEl, opacityEl, radiusEl, borderEl, shadowXEl, shadowYEl, shadowBlurEl, shadowAlphaEl].forEach(function(el) {
				if (el) el.addEventListener('input', updateGlass);
			});

			if (resetBtn) {
				resetBtn.addEventListener('click', function() {
					if (selectorEl) selectorEl.value = 'glass-card';
					var firstPreset = document.querySelector('[data-gpreset="frosted"]');
					if (firstPreset) firstPreset.click();
					else updateGlass();
				});
			}

			if (copyBtn && codeOut) {
				copyBtn.addEventListener('click', function() {
					var val = codeOut.value;
					if (!val) return;
					trackToolUsage();

					var onCopied = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = currentCodeMode === 'tailwind' ? 'Copy Classes' : 'Copy CSS';
						}, 1500);
					};

					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(val).then(onCopied).catch(function() {
							codeOut.select();
							try { document.execCommand('copy'); } catch (e) {}
							onCopied();
						});
					} else {
						codeOut.select();
						try { document.execCommand('copy'); } catch (e) {}
						onCopied();
					}
				});
			}

			if (dlBtn && codeOut) {
				dlBtn.addEventListener('click', function() {
					trackToolUsage();
					var ext = currentCodeMode === 'tailwind' ? 'html' : 'css';
					var blob = new Blob([codeOut.value], { type: 'text/plain;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = sanitizeClassName(selectorEl ? selectorEl.value : 'glass-shadow-card') + '.' + ext;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(url);
				});
			}

			updateGlass();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();