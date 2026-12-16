<?php
/**
 * Template Name: Tool - CSS Gradient, Mesh & Border-Radius Generator
 * Description: Client-side CSS linear, radial, conic gradient, soft mesh glow, and border-radius studio with 3 color stops, palette randomizer, live text contrast indicator, light/dark stage toggle, .CSS export, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'CSS Gradient, Mesh & Border-Radius Generator', 'devnahian' );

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
			'description'         => 'Free online CSS Gradient, Mesh & Border-Radius Generator. Build linear, radial, conic, and soft mesh gradients with multi-stop colors, palette randomizer, live text contrast preview, light/dark stage, and .CSS export locally in your browser.',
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
				'Linear, radial, conic, and soft mesh CSS gradient builder with multi-stop color and angle controls',
				'Corner border-radius adjuster with light/dark preview stage and live text contrast badge',
				'Curated gradient presets, palette randomizer, one-click CSS copy, and .CSS file export',
				'Zero server upload browser-only frontend design tool',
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
					'name'           => 'How do I use the generated CSS gradient and border-radius code?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Copy the generated CSS declarations or download the .CSS snippet and apply them to your container, hero banner, or card component.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'When should I use a linear gradient vs. a radial, conic, or mesh gradient?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Linear gradients transition along a straight angle for headers or buttons, conic gradients sweep angles around a center point, and radial or soft mesh gradients create organic multi-point depth.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Do CSS gradients affect page load speed?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'CSS gradients render directly in the browser engine without requiring extra image downloads, saving network requests compared to large background images.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my color choices or designs saved on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Gradient rendering, contrast checking, and CSS output generation run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom UI styling or WordPress theme design?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom frontend styling, theme UI components, or WordPress development.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-grd-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(124, 58, 237, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-grd-wrap { padding: 20px 0 68px; } }
		.dnth-grd-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-grd-card { padding: 16px; border-radius: 20px; } }
		.dnth-grd-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-grd-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-grd-pill {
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
		.dnth-grd-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-grd-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-grd-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-grd-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Presets */
		.dnth-grd-presets {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) { .dnth-grd-presets { padding: 12px; border-radius: 14px; } }
		.dnth-grd-preset-group { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-grd-plabel {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-right: 2px;
		}
		.dnth-grd-preset-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 12px;
			min-height: 36px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-grd-preset-btn:hover,
		.dnth-grd-preset-btn:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-grd-right-tools { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
		.dnth-grd-theme-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 13px;
			min-height: 36px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-grd-theme-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		/* Grid */
		.dnth-grd-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-grd-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-grd-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-grd-panel { padding: 15px; border-radius: 16px; gap: 13px; } }

		.dnth-grd-stage {
			min-height: 235px;
			border: 1px solid #cbd5e1;
			border-radius: 16px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 10px;
			background: #ffffff;
			min-width: 0;
			overflow: hidden;
			transition: background 0.2s ease, border-color 0.2s ease;
		}
		.dnth-grd-stage.is-dark { background: #0f172a; border-color: #1e293b; }
		@media (max-width: 640px) { .dnth-grd-stage { min-height: 190px; padding: 15px; } }

		.dnth-grd-shape {
			width: min(260px, 100%);
			height: 152px;
			background: linear-gradient(135deg, #0284c7, #7c3aed);
			border-radius: 24px;
			box-shadow: 0 18px 36px rgba(15, 23, 42, 0.18);
			transition: border-radius 0.15s ease, background 0.15s ease;
			display: flex;
			align-items: center;
			justify-content: center;
			font-weight: 800;
			font-size: 13.5px;
			padding: 12px;
			text-align: center;
			flex-shrink: 0;
		}
		@media (max-width: 480px) { .dnth-grd-shape { height: 128px; } }

		.dnth-grd-contrast-bar {
			font-size: 11.5px;
			font-weight: 700;
			color: #475569;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-grd-stage.is-dark .dnth-grd-contrast-bar { color: #94a3b8; }

		.dnth-grd-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-grd-row-2 { grid-template-columns: 1fr; } }

		.dnth-grd-field {
			display: flex;
			flex-direction: column;
			gap: 7px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 12px 14px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-grd-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
		}
		.dnth-grd-hex-tag {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11.5px;
			color: #475569;
			font-weight: 700;
		}
		.dnth-grd-select {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 700;
			padding: 0 11px;
		}
		.dnth-grd-color {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			border: 1px solid #cbd5e1;
			border-radius: 10px;
			padding: 2px;
			background: #ffffff;
			cursor: pointer;
		}
		.dnth-grd-color:disabled { opacity: 0.45; cursor: not-allowed; }
		.dnth-grd-slider {
			width: 100%;
			max-width: 100%;
			accent-color: #0284c7;
			cursor: pointer;
			min-height: 28px;
		}

		.dnth-grd-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-grd-out-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-grd-out-btns { display: inline-flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-grd-sec-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 12px;
			min-height: 38px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-grd-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-grd-sec-btn.is-active { background: #0f172a; border-color: #0f172a; color: #ffffff; }

		.dnth-grd-copy {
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
		@media (max-width: 480px) { .dnth-grd-copy { width: 100%; } }
		.dnth-grd-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-grd-copy.is-copied { background: #15803d; }

		.dnth-grd-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 195px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-grd-code { min-height: 165px; padding: 13px; font-size: 12px; } }
		.dnth-grd-code:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* SEO & FAQ */
		.dnth-grd-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-grd-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-grd-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-grd-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-grd-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-grd-seo-card p, .dnth-grd-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-grd-seo-card p { margin: 0 0 12px; }
		.dnth-grd-seo-card ol, .dnth-grd-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-grd-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-gfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-gfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-gfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-gfaq-item summary {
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
		@media (max-width: 600px) { .dnth-gfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-gfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-gfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-gfaq-q-icon {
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
		.dnth-gfaq-item[open] .dnth-gfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-gfaq-chevron {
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
		.dnth-gfaq-item[open] .dnth-gfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-gfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-gfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-gfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-gfaq-cta-box {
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
		.dnth-gfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-gfaq-cta-btn {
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
		.dnth-gfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Create linear, radial, conic, or soft mesh CSS gradients and border-radius shapes with live preview, contrast check, and instant code copy.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-grd-wrap">
		<div class="dnth-container">
			<div class="dnth-grd-card">
				<div class="dnth-grd-topbar">
					<div class="dnth-grd-pills">
						<span class="dnth-grd-pill"><?php esc_html_e( 'Gradient & Radius Studio Pro', 'devnahian' ); ?></span>
						<span class="dnth-grd-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-grd-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-grd-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-grd-note"><?php esc_html_e( 'Live visual preview, text contrast & copy-ready CSS', 'devnahian' ); ?></span>
				</div>

				<!-- Presets & Stage Toggle -->
				<div class="dnth-grd-presets">
					<div class="dnth-grd-preset-group" role="group" aria-label="<?php esc_attr_e( 'Gradient presets', 'devnahian' ); ?>">
						<span class="dnth-grd-plabel"><?php esc_html_e( 'Presets:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-grd-preset-btn" data-c1="#0284c7" data-c2="#7c3aed" data-c3="#06b6d4" data-ang="135" data-rad="24">Ocean Violet</button>
						<button type="button" class="dnth-grd-preset-btn" data-c1="#059669" data-c2="#0284c7" data-c3="#10b981" data-ang="120" data-rad="32">Emerald Sky</button>
						<button type="button" class="dnth-grd-preset-btn" data-c1="#e11d48" data-c2="#f59e0b" data-c3="#ec4899" data-ang="45" data-rad="48">Sunset Glow</button>
					</div>

					<div class="dnth-grd-right-tools">
						<button type="button" class="dnth-grd-theme-btn" id="dnth-g-rand-btn">&#10024; <?php esc_html_e( 'Random Palette', 'devnahian' ); ?></button>
						<button type="button" class="dnth-grd-theme-btn" id="dnth-g-stage-btn"><?php esc_html_e( 'Dark Stage', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-grd-grid">
					<div class="dnth-grd-panel">
						<div class="dnth-grd-stage" id="dnth-g-stage">
							<div class="dnth-grd-shape" id="dnth-g-shape">Sample Label</div>
							<div class="dnth-grd-contrast-bar" id="dnth-g-contrast">Contrast vs White: —</div>
						</div>

						<div class="dnth-grd-row-2">
							<div class="dnth-grd-field">
								<label for="dnth-g-type"><?php esc_html_e( 'Gradient Type', 'devnahian' ); ?></label>
								<select id="dnth-g-type" class="dnth-grd-select">
									<option value="linear" selected>Linear Gradient</option>
									<option value="radial">Radial Gradient</option>
									<option value="conic">Conic Gradient</option>
									<option value="mesh">Soft Mesh Blend</option>
								</select>
							</div>
							<div class="dnth-grd-field">
								<label for="dnth-g-angle"><span><?php esc_html_e( 'Angle (deg)', 'devnahian' ); ?></span><span class="dnth-grd-hex-tag" id="dnth-g-angle-val">135°</span></label>
								<input type="range" id="dnth-g-angle" class="dnth-grd-slider" min="0" max="360" value="135" />
							</div>
						</div>

						<div class="dnth-grd-row-2">
							<div class="dnth-grd-field">
								<label for="dnth-g-c1"><span><?php esc_html_e( 'Start Color', 'devnahian' ); ?></span><span class="dnth-grd-hex-tag" id="dnth-g-c1-hex">#0284C7</span></label>
								<input type="color" id="dnth-g-c1" class="dnth-grd-color" value="#0284c7" />
							</div>
							<div class="dnth-grd-field">
								<label for="dnth-g-c2"><span><?php esc_html_e( 'End Color', 'devnahian' ); ?></span><span class="dnth-grd-hex-tag" id="dnth-g-c2-hex">#7C3AED</span></label>
								<input type="color" id="dnth-g-c2" class="dnth-grd-color" value="#7c3aed" />
							</div>
						</div>

						<div class="dnth-grd-row-2">
							<div class="dnth-grd-field">
								<label for="dnth-g-c3">
									<span><input type="checkbox" id="dnth-g-use-c3" style="accent-color:#0284c7;margin-right:4px;" /> <?php esc_html_e( '3rd Stop', 'devnahian' ); ?></span>
									<span class="dnth-grd-hex-tag" id="dnth-g-c3-hex">#06B6D4</span>
								</label>
								<input type="color" id="dnth-g-c3" class="dnth-grd-color" value="#06b6d4" disabled />
							</div>
							<div class="dnth-grd-field">
								<label for="dnth-g-radius"><span><?php esc_html_e( 'Border Radius (px)', 'devnahian' ); ?></span><span class="dnth-grd-hex-tag" id="dnth-g-rad-val">24px</span></label>
								<input type="range" id="dnth-g-radius" class="dnth-grd-slider" min="0" max="96" value="24" />
							</div>
						</div>
					</div>

					<div class="dnth-grd-panel">
						<div class="dnth-grd-out-head">
							<h2><?php esc_html_e( 'Generated CSS', 'devnahian' ); ?></h2>
							<div class="dnth-grd-out-btns">
								<button type="button" class="dnth-grd-sec-btn is-active" id="dnth-g-fmt-std"><?php esc_html_e( 'Standard', 'devnahian' ); ?></button>
								<button type="button" class="dnth-grd-sec-btn" id="dnth-g-fmt-var"><?php esc_html_e( 'CSS Vars', 'devnahian' ); ?></button>
								<button type="button" class="dnth-grd-copy" id="dnth-g-copy-btn">
									<span id="dnth-g-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-grd-sec-btn" id="dnth-g-dl-btn"><?php esc_html_e( '.CSS', 'devnahian' ); ?></button>
							</div>
						</div>
						<textarea id="dnth-g-output" class="dnth-grd-code" aria-label="<?php esc_attr_e( 'Generated CSS code', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-grd-seo">
				<div class="dnth-grd-seo-grid">
					<div class="dnth-grd-seo-card">
						<h2><?php esc_html_e( 'How to Craft Clean CSS Gradients & Radii', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Colors & Gradient Style:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose start, end, and optional third stop colors, then switch between linear, radial, conic, or soft mesh gradients.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Adjust Angle, Border Radius & Contrast:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Tune angle and corner radius while checking live text contrast on the preview card.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Download Into Your Stylesheet:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy standard rules or CSS custom variables, or download a .CSS file.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-grd-seo-card">
						<h2><?php esc_html_e( 'UI Styling Tips for Readability', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Ensure Text Contrast Over Gradients:', 'devnahian' ); ?></strong> <?php esc_html_e( 'If placing text over a gradient, check the live contrast indicator and add a subtle text shadow or overlay if needed.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Corner Radii Consistent:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Matching radii across cards, buttons, and containers creates visual cohesion.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Favor Subtle Transitions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Harmonious hues and optional third-stop accents create depth without visual noise.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-grd-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-gfaq-list" id="dnth-grd-faq">
						<details class="dnth-gfaq-item" open>
							<summary>
								<span class="dnth-gfaq-q-left">
									<span class="dnth-gfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I use the generated CSS gradient and border-radius code?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gfaq-answer">
								<p><?php esc_html_e( 'Copy the generated CSS declarations or download the .CSS snippet and paste them into your stylesheet or component styles.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gfaq-item">
							<summary>
								<span class="dnth-gfaq-q-left">
									<span class="dnth-gfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>
									</span>
									<span><?php esc_html_e( 'When should I use a linear gradient vs. a radial, conic, or mesh gradient?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gfaq-answer">
								<p><?php esc_html_e( 'Linear gradients follow a straight angle for banners or buttons, conic gradients sweep angles around a center point, and radial or soft mesh gradients create organic multi-point depth.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gfaq-item">
							<summary>
								<span class="dnth-gfaq-q-left">
									<span class="dnth-gfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
									</span>
									<span><?php esc_html_e( 'Do CSS gradients affect page load speed?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gfaq-answer">
								<p><?php esc_html_e( 'CSS gradients render natively in the browser engine without requiring separate background image files.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gfaq-item">
							<summary>
								<span class="dnth-gfaq-q-left">
									<span class="dnth-gfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my color choices or designs saved on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gfaq-answer">
								<p><?php esc_html_e( 'No. Everything runs locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-gfaq-item">
							<summary>
								<span class="dnth-gfaq-q-left">
									<span class="dnth-gfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom UI styling or WordPress theme design?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-gfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-gfaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom frontend styling, theme UI components, or WordPress development.', 'devnahian' ); ?></p>
								<div class="dnth-gfaq-cta-box">
									<span class="dnth-gfaq-cta-text"><?php esc_html_e( 'Need custom UI components or WordPress theme styling?', 'devnahian' ); ?></span>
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

			var stageEl = document.getElementById('dnth-g-stage');
			var stageBtn = document.getElementById('dnth-g-stage-btn');
			var randBtn = document.getElementById('dnth-g-rand-btn');
			var shapeEl = document.getElementById('dnth-g-shape');
			var contrastEl = document.getElementById('dnth-g-contrast');

			var typeEl = document.getElementById('dnth-g-type');
			var angleEl = document.getElementById('dnth-g-angle');
			var angleVal = document.getElementById('dnth-g-angle-val');
			var c1El = document.getElementById('dnth-g-c1');
			var c2El = document.getElementById('dnth-g-c2');
			var c3El = document.getElementById('dnth-g-c3');
			var useC3El = document.getElementById('dnth-g-use-c3');
			var c1Hex = document.getElementById('dnth-g-c1-hex');
			var c2Hex = document.getElementById('dnth-g-c2-hex');
			var c3Hex = document.getElementById('dnth-g-c3-hex');
			var radEl = document.getElementById('dnth-g-radius');
			var radVal = document.getElementById('dnth-g-rad-val');

			var fmtStdBtn = document.getElementById('dnth-g-fmt-std');
			var fmtVarBtn = document.getElementById('dnth-g-fmt-var');
			var outEl = document.getElementById('dnth-g-output');
			var copyBtn = document.getElementById('dnth-g-copy-btn');
			var copyLabel = document.getElementById('dnth-g-copy-label');
			var dlBtn = document.getElementById('dnth-g-dl-btn');

			var presetBtns = document.querySelectorAll('.dnth-grd-preset-btn');
			var faqDetails = document.querySelectorAll('#dnth-grd-faq details.dnth-gfaq-item');

			var isDarkStage = false;
			var codeFormat = 'std';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function hexToRgb(hex) {
				var clean = String(hex || '#0284c7').replace('#', '');
				if (clean.length === 3) {
					clean = clean[0] + clean[0] + clean[1] + clean[1] + clean[2] + clean[2];
				}
				var n = parseInt(clean, 16);
				if (isNaN(n)) return { r: 2, g: 132, b: 199 };
				return { r: (n >> 16) & 255, g: (n >> 8) & 255, b: n & 255 };
			}

			function relLuminance(rgb) {
				var chan = [rgb.r, rgb.g, rgb.b].map(function(v) {
					var s = v / 255;
					return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
				});
				return 0.2126 * chan[0] + 0.7152 * chan[1] + 0.0722 * chan[2];
			}

			function contrastRatio(lum1, lum2) {
				var lighter = Math.max(lum1, lum2);
				var darker = Math.min(lum1, lum2);
				return (lighter + 0.05) / (darker + 0.05);
			}

			function updateContrastBadge(c1, c2, hasC3, c3) {
				if (!contrastEl || !shapeEl) return;
				var l1 = relLuminance(hexToRgb(c1));
				var l2 = relLuminance(hexToRgb(c2));
				var avgLum = hasC3 ? ((l1 + l2 + relLuminance(hexToRgb(c3))) / 3) : ((l1 + l2) / 2);

				var whiteRatio = contrastRatio(1.0, avgLum);
				var darkRatio = contrastRatio(avgLum, relLuminance({ r: 15, g: 23, b: 42 }));

				if (whiteRatio >= darkRatio) {
					shapeEl.style.color = '#ffffff';
					shapeEl.style.textShadow = '0 1px 3px rgba(15, 23, 42, 0.35)';
					contrastEl.textContent = 'White text contrast: ' + whiteRatio.toFixed(1) + ':1' + (whiteRatio >= 4.5 ? ' (AA Pass)' : ' (Large/Bold)');
				} else {
					shapeEl.style.color = '#0f172a';
					shapeEl.style.textShadow = '0 1px 2px rgba(255, 255, 255, 0.45)';
					contrastEl.textContent = 'Dark text contrast: ' + darkRatio.toFixed(1) + ':1' + (darkRatio >= 4.5 ? ' (AA Pass)' : ' (Large/Bold)');
				}
			}

			if (stageBtn && stageEl) {
				stageBtn.addEventListener('click', function() {
					isDarkStage = !isDarkStage;
					stageEl.classList.toggle('is-dark', isDarkStage);
					stageBtn.textContent = isDarkStage ? 'Light Stage' : 'Dark Stage';
				});
			}

			if (randBtn) {
				randBtn.addEventListener('click', function() {
					var h1 = Math.floor(Math.random() * 360);
					var h2 = (h1 + 45 + Math.floor(Math.random() * 110)) % 360;
					var h3 = (h2 + 50 + Math.floor(Math.random() * 90)) % 360;

					function hslToHex(h, s, l) {
						s /= 100; l /= 100;
						var k = function(n) { return (n + h / 30) % 12; };
						var a = s * Math.min(l, 1 - l);
						var f = function(n) {
							var val = l - a * Math.max(-1, Math.min(k(n) - 3, Math.min(9 - k(n), 1)));
							return Math.round(255 * val).toString(16).padStart(2, '0');
						};
						return '#' + f(0) + f(8) + f(4);
					}

					if (c1El) c1El.value = hslToHex(h1, 82, 48);
					if (c2El) c2El.value = hslToHex(h2, 78, 52);
					if (c3El) c3El.value = hslToHex(h3, 80, 50);
					if (angleEl) angleEl.value = String(Math.floor(Math.random() * 360));
					updateGradient(true);
				});
			}

			function updateGradient(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var gType = typeEl ? typeEl.value : 'linear';
				var ang = angleEl ? parseInt(angleEl.value, 10) || 135 : 135;
				var c1 = (c1El ? c1El.value : '#0284c7').toUpperCase();
				var c2 = (c2El ? c2El.value : '#7c3aed').toUpperCase();
				var c3 = (c3El ? c3El.value : '#06b6d4').toUpperCase();
				var hasC3 = useC3El ? useC3El.checked : false;
				var rad = radEl ? parseInt(radEl.value, 10) || 24 : 24;

				if (c3El) c3El.disabled = !hasC3;
				if (angleVal) angleVal.textContent = ang + '°';
				if (c1Hex) c1Hex.textContent = c1;
				if (c2Hex) c2Hex.textContent = c2;
				if (c3Hex) c3Hex.textContent = c3;
				if (radVal) radVal.textContent = rad + 'px';
				if (angleEl) angleEl.disabled = (gType === 'radial');

				var stops = hasC3 ? (c1 + ', ' + c3 + ', ' + c2) : (c1 + ', ' + c2);
				var bgCss = '';

				if (gType === 'radial') {
					bgCss = 'radial-gradient(circle at 30% 25%, ' + stops + ')';
				} else if (gType === 'conic') {
					var cStops = hasC3 ? (c1 + ', ' + c3 + ', ' + c2 + ', ' + c1) : (c1 + ', ' + c2 + ', ' + c1);
					bgCss = 'conic-gradient(from ' + ang + 'deg, ' + cStops + ')';
				} else if (gType === 'mesh') {
					var m3 = hasC3 ? (', radial-gradient(circle at 55% 20%, ' + c3 + ' 0%, transparent 52%)') : '';
					bgCss = 'radial-gradient(circle at 18% 22%, ' + c1 + ' 0%, transparent 58%), radial-gradient(circle at 82% 78%, ' + c2 + ' 0%, transparent 60%)' + m3 + ', linear-gradient(' + ang + 'deg, ' + stops + ')';
				} else {
					bgCss = 'linear-gradient(' + ang + 'deg, ' + stops + ')';
				}

				if (shapeEl) {
					shapeEl.style.background = bgCss;
					shapeEl.style.borderRadius = rad + 'px';
				}
				updateContrastBadge(c1, c2, hasC3, c3);

				if (outEl) {
					if (codeFormat === 'var') {
						outEl.value = [
							':root {',
							'  --surface-gradient: ' + bgCss + ';',
							'  --surface-radius: ' + rad + 'px;',
							'}',
							'.gradient-box {',
							'  background: var(--surface-gradient);',
							'  border-radius: var(--surface-radius);',
							'}'
						].join('\n');
					} else {
						outEl.value = 'background: ' + bgCss + ';\nborder-radius: ' + rad + 'px;';
					}
				}
			}

			if (fmtStdBtn && fmtVarBtn) {
				fmtStdBtn.addEventListener('click', function() {
					codeFormat = 'std';
					fmtStdBtn.classList.add('is-active');
					fmtVarBtn.classList.remove('is-active');
					updateGradient(true);
				});
				fmtVarBtn.addEventListener('click', function() {
					codeFormat = 'var';
					fmtVarBtn.classList.add('is-active');
					fmtStdBtn.classList.remove('is-active');
					updateGradient(true);
				});
			}

			[typeEl, angleEl, c1El, c2El, c3El, useC3El, radEl].forEach(function(el) {
				if (!el) return;
				var evt = (el.tagName === 'SELECT' || el.type === 'checkbox') ? 'change' : 'input';
				el.addEventListener(evt, function() { updateGradient(true); });
			});

			presetBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					if (c1El) c1El.value = btn.getAttribute('data-c1') || '#0284c7';
					if (c2El) c2El.value = btn.getAttribute('data-c2') || '#7c3aed';
					if (c3El) c3El.value = btn.getAttribute('data-c3') || '#06b6d4';
					if (angleEl) angleEl.value = btn.getAttribute('data-ang') || '135';
					if (radEl) radEl.value = btn.getAttribute('data-rad') || '24';
					updateGradient(true);
				});
			});

			if (dlBtn && outEl) {
				dlBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
					var blob = new Blob([outEl.value + '\n'], { type: 'text/css;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'gradient-style.css';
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

			updateGradient(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();