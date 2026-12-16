<?php
/**
 * Template Name: Tool - Elementor Breakpoint & Fluid Heading Calculator
 * Description: Client-side Elementor responsive breakpoint scaler and CSS clamp() fluid heading & type-scale calculator with live viewport width simulator, heading presets, full H1-H4/body scale generator, CSS variables export, .CSS download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Elementor Breakpoint & Fluid Heading Size Calculator', 'devnahian' );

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
			'description'         => 'Free online Elementor Breakpoint & Fluid Heading Size Calculator. Generate responsive CSS clamp() heading sizes, live viewport width previews, Elementor breakpoint estimates, and full H1-H4/Body type scales or CSS custom properties locally in your browser.',
			'applicationCategory' => 'DesignApplication',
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
				'Fluid CSS clamp() heading font size generator across mobile and desktop viewports',
				'Interactive viewport width simulator (320px to 1920px) and Elementor breakpoint estimator',
				'Heading scale presets (H1, H2, H3) plus full H1-H4/Body scale and CSS variables export',
				'One-click CSS copy and .CSS download running locally in browser with zero server upload',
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
					'name'           => 'How does CSS clamp() help headings on Elementor pages?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'CSS clamp(min, preferred, max) scales heading sizes smoothly between mobile and desktop viewports while keeping readable minimum and maximum bounds.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Where can I paste the generated clamp() value in Elementor?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'You can paste clamp(...) into Elementor Custom CSS (using selector) or into your theme stylesheet / CSS variables to control responsive heading sizes.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What viewport range should I pick for fluid typography?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'A common range is 375px on mobile up to 1440px on desktop, matching typical phone and widescreen layouts.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my typography values or layout settings stored on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All clamp() math, viewport simulations, and scale exports run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom Elementor builds or WordPress frontend work?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for responsive Elementor sections, custom widgets, or WordPress development.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-elb-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(124, 58, 237, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-elb-wrap { padding: 20px 0 68px; } }
		.dnth-elb-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-elb-card { padding: 16px; border-radius: 20px; } }
		.dnth-elb-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-elb-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-elb-pill {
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
		.dnth-elb-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-elb-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-elb-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-elb-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Grid */
		.dnth-elb-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-elb-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-elb-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-elb-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-elb-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-elb-presets { display: flex; gap: 7px; flex-wrap: wrap; }
		.dnth-elb-chip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 12px;
			min-height: 35px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-elb-chip:hover,
		.dnth-elb-chip.is-active {
			border-color: #0284c7;
			color: #ffffff;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
		}

		.dnth-elb-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-elb-row-2 { grid-template-columns: 1fr; } }

		.dnth-elb-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 11px 13px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-elb-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-elb-input {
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
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-elb-input:focus, .dnth-elb-code:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-elb-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-elb-out-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-elb-out-btns { display: inline-flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-elb-sec-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 11px;
			min-height: 38px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-elb-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-elb-sec-btn.is-active { background: #0f172a; border-color: #0f172a; color: #ffffff; }

		.dnth-elb-copy {
			padding: 9px 14px;
			min-height: 38px;
			border-radius: 11px;
			border: none;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			box-shadow: 0 6px 14px rgba(2, 132, 199, 0.22);
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-elb-copy { width: 100%; } }
		.dnth-elb-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-elb-copy.is-copied { background: #15803d; }

		/* Sample & Viewport Simulator */
		.dnth-elb-sample-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
			min-width: 0;
			overflow: hidden;
			display: flex;
			flex-direction: column;
			gap: 8px;
		}
		.dnth-elb-sample-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-elb-sample-label {
			font-size: 11px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.05em;
			color: #64748b;
		}
		.dnth-elb-sim-live {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11.5px;
			font-weight: 800;
			color: #0369a1;
			background: #f0f9ff;
			padding: 2px 8px;
			border-radius: 999px;
		}
		.dnth-elb-sim-slider {
			width: 100%;
			accent-color: #0284c7;
			cursor: pointer;
		}
		.dnth-elb-sample-heading {
			margin: 2px 0 0;
			font-size: 1.35rem;
			font-weight: 800;
			line-height: 1.25;
			color: #0f172a;
			word-break: break-word;
		}

		.dnth-elb-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 165px;
			padding: 14px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-elb-code { min-height: 140px; padding: 12px; font-size: 12px; } }
		.dnth-elb-code:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		.dnth-elb-bp-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 8px 16px;
			display: flex;
			flex-direction: column;
		}
		.dnth-elb-bprow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			font-size: 13px;
			padding: 8px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-elb-bprow:last-child { border-bottom: none; }
		.dnth-elb-bprow span { color: #475569; font-weight: 600; }
		.dnth-elb-bprow strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* SEO & FAQ */
		.dnth-elb-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-elb-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-elb-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-elb-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-elb-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-elb-seo-card p, .dnth-elb-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-elb-seo-card p { margin: 0 0 12px; }
		.dnth-elb-seo-card ol, .dnth-elb-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-elb-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-efaq2-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-efaq2-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-efaq2-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-efaq2-item summary {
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
		@media (max-width: 600px) { .dnth-efaq2-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-efaq2-item summary::-webkit-details-marker { display: none; }
		.dnth-efaq2-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-efaq2-q-icon {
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
		.dnth-efaq2-item[open] .dnth-efaq2-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-efaq2-chevron {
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
		.dnth-efaq2-item[open] .dnth-efaq2-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-efaq2-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-efaq2-answer { padding: 0 15px 15px 15px; } }
		.dnth-efaq2-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-efaq2-cta-box {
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
		.dnth-efaq2-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-efaq2-cta-btn {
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
		.dnth-efaq2-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Compute fluid CSS clamp() heading sizes, simulate any viewport width, and export Elementor rules or full H1–H4 type scales locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-elb-wrap">
		<div class="dnth-container">
			<div class="dnth-elb-card">
				<div class="dnth-elb-topbar">
					<div class="dnth-elb-pills">
						<span class="dnth-elb-pill"><?php esc_html_e( 'Elementor & Fluid Type Pro', 'devnahian' ); ?></span>
						<span class="dnth-elb-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-elb-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-elb-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-elb-note"><?php esc_html_e( 'Smooth clamp() scaling, viewport simulator & full scale export', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-elb-grid">
					<div class="dnth-elb-panel">
						<h2><?php esc_html_e( 'Viewport & Heading Size Inputs', 'devnahian' ); ?></h2>

						<div class="dnth-elb-presets" role="group" aria-label="<?php esc_attr_e( 'Heading scale presets', 'devnahian' ); ?>">
							<button type="button" class="dnth-elb-chip is-active" data-min="28" data-max="48">H1 Hero (28→48px)</button>
							<button type="button" class="dnth-elb-chip" data-min="22" data-max="36">H2 Section (22→36px)</button>
							<button type="button" class="dnth-elb-chip" data-min="18" data-max="24">H3 Card (18→24px)</button>
							<button type="button" class="dnth-elb-chip" data-min="15" data-max="18">Body (15→18px)</button>
						</div>

						<div class="dnth-elb-row-2">
							<div class="dnth-elb-field">
								<label for="dnth-el-min-px"><?php esc_html_e( 'Min Size — Mobile (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-el-min-px" class="dnth-elb-input" min="10" max="120" value="28" />
							</div>
							<div class="dnth-elb-field">
								<label for="dnth-el-max-px"><?php esc_html_e( 'Max Size — Desktop (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-el-max-px" class="dnth-elb-input" min="14" max="160" value="48" />
							</div>
						</div>

						<div class="dnth-elb-row-2">
							<div class="dnth-elb-field">
								<label for="dnth-el-min-vw"><?php esc_html_e( 'Mobile Viewport (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-el-min-vw" class="dnth-elb-input" min="280" max="900" value="375" />
							</div>
							<div class="dnth-elb-field">
								<label for="dnth-el-max-vw"><?php esc_html_e( 'Desktop Viewport (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-el-max-vw" class="dnth-elb-input" min="768" max="2560" value="1440" />
							</div>
						</div>

						<div class="dnth-elb-bp-box">
							<div class="dnth-elb-bprow">
								<span><?php esc_html_e( 'Tablet (~768px) Preview', 'devnahian' ); ?></span>
								<strong id="dnth-el-tab-val">35.4px</strong>
							</div>
							<div class="dnth-elb-bprow">
								<span><?php esc_html_e( 'Laptop (~1024px) Preview', 'devnahian' ); ?></span>
								<strong id="dnth-el-lap-val">40.2px</strong>
							</div>
							<div class="dnth-elb-bprow">
								<span><?php esc_html_e( 'Readability Guardrail', 'devnahian' ); ?></span>
								<strong id="dnth-el-guard-val">✓ ≥ 14px Safe</strong>
							</div>
						</div>
					</div>

					<div class="dnth-elb-panel">
						<div class="dnth-elb-out-head">
							<h2><?php esc_html_e( 'Generated clamp() CSS', 'devnahian' ); ?></h2>
							<div class="dnth-elb-out-btns">
								<button type="button" class="dnth-elb-sec-btn is-active" id="dnth-el-mode-single"><?php esc_html_e( 'Elementor', 'devnahian' ); ?></button>
								<button type="button" class="dnth-elb-sec-btn" id="dnth-el-mode-scale"><?php esc_html_e( 'H1–H4 Scale', 'devnahian' ); ?></button>
								<button type="button" class="dnth-elb-sec-btn" id="dnth-el-mode-vars"><?php esc_html_e( 'CSS Vars', 'devnahian' ); ?></button>
								<button type="button" class="dnth-elb-copy" id="dnth-el-copy-btn">
									<span id="dnth-el-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-elb-sec-btn" id="dnth-el-dl-btn"><?php esc_html_e( '.CSS', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-elb-sample-box">
							<div class="dnth-elb-sample-top">
								<span class="dnth-elb-sample-label" id="dnth-el-sample-meta">Scale: 28px → 48px (1.71x)</span>
								<span class="dnth-elb-sim-live" id="dnth-el-sim-readout">At 1024px: 40.2px</span>
							</div>
							<input type="range" id="dnth-el-sim-slider" class="dnth-elb-sim-slider" min="320" max="1920" value="1024" aria-label="<?php esc_attr_e( 'Simulate viewport width in pixels', 'devnahian' ); ?>" />
							<p class="dnth-elb-sample-heading" id="dnth-el-sample-txt"><?php esc_html_e( 'Responsive Heading Scale Sample', 'devnahian' ); ?></p>
						</div>

						<textarea id="dnth-el-output" class="dnth-elb-code" aria-label="<?php esc_attr_e( 'Generated clamp CSS code', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-elb-seo">
				<div class="dnth-elb-seo-grid">
					<div class="dnth-elb-seo-card">
						<h2><?php esc_html_e( 'How to Generate Fluid Heading Sizes', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick a Preset or Set Min & Max Sizes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose an H1/H2/H3/Body preset or enter your mobile minimum and desktop maximum font sizes in pixels.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Simulate Viewports & Export Format:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Drag the viewport simulator slider (320px–1920px) and choose Elementor selector rules, full H1–H4 scale, or CSS variables.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Download .CSS:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the clamp() snippet or download a .CSS file for your theme or Elementor custom CSS.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-elb-seo-card">
						<h2><?php esc_html_e( 'Responsive Heading Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Mobile Headings Balanced:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Oversized H1 titles on small phones can wrap awkwardly or crowd above-the-fold space.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Maintain Clear H1–H4 Hierarchy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use the H1–H4 Scale mode to keep secondary headings proportional to your main display title.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Line Height Together:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pair larger display sizes with comfortable line-height (~1.15–1.3) so lines do not feel cramped.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-elb-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-efaq2-list" id="dnth-elb-faq">
						<details class="dnth-efaq2-item" open>
							<summary>
								<span class="dnth-efaq2-q-left">
									<span class="dnth-efaq2-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'How does CSS clamp() help headings on Elementor pages?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-efaq2-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-efaq2-answer">
								<p><?php esc_html_e( 'CSS clamp() smoothly scales font size between mobile and desktop viewports while enforcing minimum and maximum limits.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-efaq2-item">
							<summary>
								<span class="dnth-efaq2-q-left">
									<span class="dnth-efaq2-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'Where can I paste the generated clamp() value in Elementor?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-efaq2-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-efaq2-answer">
								<p><?php esc_html_e( 'Use it inside Elementor Custom CSS (with selector) or export H1–H4 rules and CSS variables for your theme stylesheet.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-efaq2-item">
							<summary>
								<span class="dnth-efaq2-q-left">
									<span class="dnth-efaq2-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/></svg>
									</span>
									<span><?php esc_html_e( 'What viewport range should I pick for fluid typography?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-efaq2-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-efaq2-answer">
								<p><?php esc_html_e( 'A range from 375px to 1440px covers common phone and desktop screen widths well—use the live slider above to inspect any width in between.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-efaq2-item">
							<summary>
								<span class="dnth-efaq2-q-left">
									<span class="dnth-efaq2-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my typography values or layout settings stored on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-efaq2-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-efaq2-answer">
								<p><?php esc_html_e( 'No. Calculations and viewport simulations run locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-efaq2-item">
							<summary>
								<span class="dnth-efaq2-q-left">
									<span class="dnth-efaq2-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom Elementor builds or WordPress frontend work?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-efaq2-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-efaq2-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for responsive Elementor sections, custom widgets, or WordPress development.', 'devnahian' ); ?></p>
								<div class="dnth-efaq2-cta-box">
									<span class="dnth-efaq2-cta-text"><?php esc_html_e( 'Need custom Elementor layouts or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-efaq2-cta-btn">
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

			var presetChips = document.querySelectorAll('.dnth-elb-chip');
			var minPxEl = document.getElementById('dnth-el-min-px');
			var maxPxEl = document.getElementById('dnth-el-max-px');
			var minVwEl = document.getElementById('dnth-el-min-vw');
			var maxVwEl = document.getElementById('dnth-el-max-vw');

			var tabValEl = document.getElementById('dnth-el-tab-val');
			var lapValEl = document.getElementById('dnth-el-lap-val');
			var guardValEl = document.getElementById('dnth-el-guard-val');

			var modeSingleBtn = document.getElementById('dnth-el-mode-single');
			var modeScaleBtn = document.getElementById('dnth-el-mode-scale');
			var modeVarsBtn = document.getElementById('dnth-el-mode-vars');

			var sampleMetaEl = document.getElementById('dnth-el-sample-meta');
			var simSlider = document.getElementById('dnth-el-sim-slider');
			var simReadout = document.getElementById('dnth-el-sim-readout');
			var sampleTxtEl = document.getElementById('dnth-el-sample-txt');

			var outEl = document.getElementById('dnth-el-output');
			var copyBtn = document.getElementById('dnth-el-copy-btn');
			var copyLabel = document.getElementById('dnth-el-copy-label');
			var dlBtn = document.getElementById('dnth-el-dl-btn');
			var faqDetails = document.querySelectorAll('#dnth-elb-faq details.dnth-efaq2-item');

			var exportMode = 'single';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function interpPx(vw, minPx, maxPx, minVw, maxVw) {
				if (maxVw <= minVw) return minPx;
				var t = Math.max(0, Math.min(1, (vw - minVw) / (maxVw - minVw)));
				return minPx + (maxPx - minPx) * t;
			}

			function buildClampExpr(minPx, maxPx, minVw, maxVw) {
				var safeMin = Math.max(10, Math.round(minPx * 10) / 10);
				var safeMax = Math.max(safeMin, Math.round(maxPx * 10) / 10);
				var slopePxPerVw = (safeMax - safeMin) / (maxVw - minVw);
				var vwCoeff = (slopePxPerVw * 100).toFixed(3);
				var baseRem = ((safeMin - slopePxPerVw * minVw) / 16).toFixed(3);
				return 'clamp(' + safeMin + 'px, ' + baseRem + 'rem + ' + vwCoeff + 'vw, ' + safeMax + 'px)';
			}

			function syncPresetButtons(minPx, maxPx) {
				presetChips.forEach(function(chip) {
					var pMin = parseInt(chip.getAttribute('data-min') || '0', 10);
					var pMax = parseInt(chip.getAttribute('data-max') || '0', 10);
					chip.classList.toggle('is-active', pMin === Math.round(minPx) && pMax === Math.round(maxPx));
				});
			}

			function updateClamp(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var minPx = Math.max(10, parseFloat(minPxEl ? minPxEl.value : 28) || 28);
				var maxPx = Math.max(minPx, parseFloat(maxPxEl ? maxPxEl.value : 48) || 48);
				var minVw = Math.max(240, parseFloat(minVwEl ? minVwEl.value : 375) || 375);
				var maxVw = Math.max(minVw + 100, parseFloat(maxVwEl ? maxVwEl.value : 1440) || 1440);
				var simVw = simSlider ? (parseInt(simSlider.value, 10) || 1024) : 1024;

				syncPresetButtons(minPx, maxPx);

				var clampExpr = buildClampExpr(minPx, maxPx, minVw, maxVw);
				var simPx = interpPx(simVw, minPx, maxPx, minVw, maxVw);

				if (tabValEl) tabValEl.textContent = interpPx(768, minPx, maxPx, minVw, maxVw).toFixed(1) + 'px';
				if (lapValEl) lapValEl.textContent = interpPx(1024, minPx, maxPx, minVw, maxVw).toFixed(1) + 'px';

				if (guardValEl) {
					if (minPx < 14) {
						guardValEl.textContent = '⚠ ' + minPx + 'px is small for mobile';
						guardValEl.style.color = '#b91c1c';
					} else {
						guardValEl.textContent = '✓ ' + minPx + 'px Mobile Legible';
						guardValEl.style.color = '#047857';
					}
				}

				if (sampleMetaEl) {
					var ratio = (maxPx / Math.max(1, minPx)).toFixed(2);
					sampleMetaEl.textContent = 'Scale: ' + minPx + 'px → ' + maxPx + 'px (' + ratio + 'x)';
				}
				if (simReadout) {
					simReadout.textContent = 'At ' + simVw + 'px: ' + simPx.toFixed(1) + 'px';
				}
				if (sampleTxtEl) {
					var previewPx = Math.max(16, Math.min(36, simPx));
					sampleTxtEl.style.fontSize = previewPx.toFixed(1) + 'px';
				}

				if (outEl) {
					if (exportMode === 'scale') {
						var h1c = buildClampExpr(minPx, maxPx, minVw, maxVw);
						var h2c = buildClampExpr(minPx * 0.78, maxPx * 0.75, minVw, maxVw);
						var h3c = buildClampExpr(minPx * 0.64, maxPx * 0.54, minVw, maxVw);
						var h4c = buildClampExpr(minPx * 0.56, maxPx * 0.42, minVw, maxVw);
						var bdy = buildClampExpr(15, 18, minVw, maxVw);
						outEl.value = [
							'h1 { font-size: ' + h1c + '; line-height: 1.18; }',
							'h2 { font-size: ' + h2c + '; line-height: 1.24; }',
							'h3 { font-size: ' + h3c + '; line-height: 1.3; }',
							'h4 { font-size: ' + h4c + '; line-height: 1.35; }',
							'body { font-size: ' + bdy + '; line-height: 1.65; }'
						].join('\n');
					} else if (exportMode === 'vars') {
						var v1 = buildClampExpr(minPx, maxPx, minVw, maxVw);
						var v2 = buildClampExpr(minPx * 0.78, maxPx * 0.75, minVw, maxVw);
						var v3 = buildClampExpr(minPx * 0.64, maxPx * 0.54, minVw, maxVw);
						outEl.value = [
							':root {',
							'  --fs-display: ' + v1 + ';',
							'  --fs-heading: ' + v2 + ';',
							'  --fs-subhead: ' + v3 + ';',
							'}'
						].join('\n');
					} else {
						outEl.value = 'selector h1,\n.dnth-fluid-heading {\n  font-size: ' + clampExpr + ';\n}';
					}
				}
			}

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					if (minPxEl) minPxEl.value = chip.getAttribute('data-min') || '28';
					if (maxPxEl) maxPxEl.value = chip.getAttribute('data-max') || '48';
					updateClamp(true);
				});
			});

			function setExportMode(m, activeBtn) {
				exportMode = m;
				[modeSingleBtn, modeScaleBtn, modeVarsBtn].forEach(function(b) {
					if (b) b.classList.toggle('is-active', b === activeBtn);
				});
				updateClamp(true);
			}

			if (modeSingleBtn) modeSingleBtn.addEventListener('click', function() { setExportMode('single', modeSingleBtn); });
			if (modeScaleBtn) modeScaleBtn.addEventListener('click', function() { setExportMode('scale', modeScaleBtn); });
			if (modeVarsBtn) modeVarsBtn.addEventListener('click', function() { setExportMode('vars', modeVarsBtn); });

			[minPxEl, maxPxEl, minVwEl, maxVwEl].forEach(function(el) {
				if (el) el.addEventListener('input', function() { updateClamp(true); });
			});

			if (simSlider) {
				simSlider.addEventListener('input', function() { updateClamp(true); });
			}

			if (dlBtn && outEl) {
				dlBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
					var blob = new Blob([outEl.value + '\n'], { type: 'text/css;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'fluid-typography.css';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy CSS';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(outEl.value).then(done).catch(function() {
							outEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						outEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			updateClamp(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();