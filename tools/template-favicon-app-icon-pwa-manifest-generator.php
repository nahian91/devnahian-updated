<?php
/**
 * Template Name: Tool - Favicon, App Icon & PWA Manifest Generator
 * Description: Client-side favicon (16x16, 32x32, 180x180, 192x192, 512x512 PNG), HTML head link tags, and site.webmanifest generator with maskable icon support, custom asset path, source resolution check, single-file ZIP download, contain/cover fit, copy actions, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Favicon, App Icon & PWA Manifest Generator', 'devnahian' );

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

$contact_page_url  = home_url( '/contact/' );
$usage_count       = function_exists( 'devnahian_get_tool_usage_count' )
	? devnahian_get_tool_usage_count( $current_page_id )
	: absint( get_post_meta( $current_page_id, '_dnth_tool_usage_count', true ) );
$usage_endpoint    = esc_url_raw( rest_url( 'dnth/v1/tool-use' ) );

$site_name_default = trim( (string) get_bloginfo( 'name' ) );
if ( '' === $site_name_default ) {
	$site_name_default = wp_parse_url( home_url( '/' ), PHP_URL_HOST ) ?: 'Website';
}

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'WebApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'description'         => 'Free online Favicon, App Icon & PWA Manifest Generator. Generate 16x16, 32x32, 180x180 Apple touch icon, 192x192, and 512x512 PNG icons plus site.webmanifest and HTML head tags with single-file ZIP download locally in your browser.',
			'applicationCategory' => 'DesignApplication',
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
				'Generates 16x16, 32x32, 180x180 Apple touch icon, 192x192, and 512x512 PWA icon PNGs',
				'Builds site.webmanifest JSON with maskable icon purpose, theme color, and custom asset path',
				'Outputs HTML head link tags, manifest JSON, source image check, and single-file ZIP download',
				'Zero server upload browser-only icon pack utility',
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
					'name'           => 'What image resolution should I upload to generate crisp favicons?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Start with a square image of at least 512x512 pixels with a clear mark or letter so smaller icons like 16x16 and 32x32 and larger 512x512 PWA icons remain sharp.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Where should I place the generated icon files and site.webmanifest?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Place the icon PNG files and site.webmanifest in your site root (/) or custom asset folder (/assets/icons/), and paste the generated link tags into your site head.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why include an Apple Touch Icon (180x180) and maskable PWA icons?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'iOS and iPadOS devices use the 180x180 apple-touch-icon when saving a webpage to a home screen, while maskable 192x192 and 512x512 icons adapt cleanly to Android adaptive icon shapes.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my uploaded logos or brand colors stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Icon resizing, ZIP bundling, and manifest generation run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom brand assets or WordPress theme setup?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web design, brand assets, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-fav-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-fav-wrap { padding: 20px 0 68px; } }
		.dnth-fav-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-fav-card { padding: 16px; border-radius: 20px; } }
		.dnth-fav-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-fav-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-fav-pill {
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
		.dnth-fav-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-fav-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-fav-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-fav-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Grid */
		.dnth-fav-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) { .dnth-fav-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-fav-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-fav-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-fav-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-fav-field {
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
		.dnth-fav-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-fav-input,
		.dnth-fav-select {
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
		.dnth-fav-file { padding: 7px 10px; line-height: 1.4; }
		.dnth-fav-input:focus, .dnth-fav-select:focus, .dnth-fav-code:focus {
			outline: none;
			border-color: #0284c7;
			background: #ffffff;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-fav-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
		@media (max-width: 560px) { .dnth-fav-row-2 { grid-template-columns: 1fr; } }

		.dnth-fav-color {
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

		.dnth-fav-audit-strip {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			border-radius: 12px;
			padding: 8px 12px;
			font-size: 11.5px;
			font-weight: 700;
			color: #0369a1;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-fav-audit-strip.is-warn {
			background: #fef3c7;
			border-color: #fcd34d;
			color: #92400e;
		}

		.dnth-fav-previews {
			display: flex;
			align-items: center;
			justify-content: space-around;
			gap: 14px;
			flex-wrap: wrap;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 15px;
		}
		.dnth-fav-prev-box {
			display: flex;
			flex-direction: column;
			align-items: center;
			gap: 6px;
			font-size: 11.5px;
			font-weight: 700;
			color: #475569;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-fav-prev-box img {
			border: 1px solid #cbd5e1;
			border-radius: 10px;
			background: repeating-conic-gradient(#e2e8f0 0% 25%, #ffffff 0% 50%) 50% / 10px 10px;
			object-fit: contain;
		}

		.dnth-fav-actions { display: flex; gap: 10px; flex-wrap: wrap; }
		.dnth-fav-btn-dark {
			padding: 10px 16px;
			min-height: 42px;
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
		@media (max-width: 480px) { .dnth-fav-btn-dark, .dnth-fav-btn-light { flex: 1 1 auto; text-align: center; } }
		.dnth-fav-btn-dark:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-fav-btn-dark.is-copied,
		.dnth-fav-btn-light.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }
		.dnth-fav-btn-light {
			padding: 8px 13px;
			min-height: 38px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-fav-btn-light:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		.dnth-fav-code-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-fav-code-label { font-size: 12px; font-weight: 800; color: #475569; }
		.dnth-fav-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			padding: 14px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.62;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-fav-code { padding: 12px; font-size: 11.8px; } }
		.dnth-fav-code:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* SEO & FAQ */
		.dnth-fav-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-fav-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-fav-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-fav-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-fav-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-fav-seo-card p, .dnth-fav-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-fav-seo-card p { margin: 0 0 12px; }
		.dnth-fav-seo-card ol, .dnth-fav-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-fav-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-ffaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-ffaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-ffaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-ffaq-item summary {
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
		@media (max-width: 600px) { .dnth-ffaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-ffaq-item summary::-webkit-details-marker { display: none; }
		.dnth-ffaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-ffaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #f0f9ff;
			color: #0369a1;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-ffaq-item[open] .dnth-ffaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-ffaq-chevron {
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
		.dnth-ffaq-item[open] .dnth-ffaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-ffaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-ffaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-ffaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-ffaq-cta-box {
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
		.dnth-ffaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-ffaq-cta-btn {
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
		.dnth-ffaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Create favicon sizes, Apple touch icons, PWA web manifest JSON, and HTML head tags locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-fav-wrap">
		<div class="dnth-container">
			<div class="dnth-fav-card">
				<div class="dnth-fav-topbar">
					<div class="dnth-fav-pills">
						<span class="dnth-fav-pill"><?php esc_html_e( 'Favicon & PWA Pack Pro', 'devnahian' ); ?></span>
						<span class="dnth-fav-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-fav-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-fav-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-fav-note"><?php esc_html_e( 'Exports 5 PNG sizes + site.webmanifest ZIP', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-fav-grid">
					<div class="dnth-fav-panel">
						<h2><?php esc_html_e( 'Source Icon & Manifest Settings', 'devnahian' ); ?></h2>

						<div class="dnth-fav-field">
							<label for="dnth-f-file"><?php esc_html_e( 'Upload Logo / Square Artwork (PNG, JPG, WebP, SVG)', 'devnahian' ); ?></label>
							<input type="file" id="dnth-f-file" class="dnth-fav-input dnth-fav-file" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" />
						</div>

						<div class="dnth-fav-audit-strip" id="dnth-f-audit">
							<span>Source: Generated Brand Mark (512&times;512)</span>
							<span>5 PNGs + Manifest</span>
						</div>

						<div class="dnth-fav-row-2">
							<div class="dnth-fav-field">
								<label for="dnth-f-appname"><?php esc_html_e( 'App / Site Name', 'devnahian' ); ?></label>
								<input type="text" id="dnth-f-appname" class="dnth-fav-input" value="<?php echo esc_attr( $site_name_default ); ?>" />
							</div>
							<div class="dnth-fav-field">
								<label for="dnth-f-fit"><?php esc_html_e( 'Artwork Fit', 'devnahian' ); ?></label>
								<select id="dnth-f-fit" class="dnth-fav-select">
									<option value="contain" selected><?php esc_html_e( 'Contain (No Clipping)', 'devnahian' ); ?></option>
									<option value="cover"><?php esc_html_e( 'Cover (Fill Square)', 'devnahian' ); ?></option>
								</select>
							</div>
						</div>

						<div class="dnth-fav-row-2">
							<div class="dnth-fav-field">
								<label for="dnth-f-theme"><?php esc_html_e( 'Theme Color', 'devnahian' ); ?></label>
								<input type="color" id="dnth-f-theme" class="dnth-fav-color" value="#0284c7" />
							</div>
							<div class="dnth-fav-field">
								<label for="dnth-f-bg"><?php esc_html_e( 'Manifest Background', 'devnahian' ); ?></label>
								<input type="color" id="dnth-f-bg" class="dnth-fav-color" value="#ffffff" />
							</div>
						</div>

						<div class="dnth-fav-field">
							<label for="dnth-f-path"><?php esc_html_e( 'Icon & Manifest Base Path', 'devnahian' ); ?></label>
							<select id="dnth-f-path" class="dnth-fav-select">
								<option value="/" selected>/ (Site Root — Recommended)</option>
								<option value="/assets/icons/">/assets/icons/ (Subfolder)</option>
							</select>
						</div>

						<div class="dnth-fav-previews" id="dnth-f-previews">
							<div class="dnth-fav-prev-box">
								<img id="dnth-fp-32" src="" alt="32x32 preview" width="32" height="32" />
								<span>32&times;32</span>
							</div>
							<div class="dnth-fav-prev-box">
								<img id="dnth-fp-180" src="" alt="180x180 preview" width="60" height="60" />
								<span>180&times;180</span>
							</div>
							<div class="dnth-fav-prev-box">
								<img id="dnth-fp-512" src="" alt="512x512 preview" width="76" height="76" />
								<span>512&times;512</span>
							</div>
						</div>

						<div class="dnth-fav-actions">
							<button type="button" class="dnth-fav-btn-dark" id="dnth-f-dl-zip"><?php esc_html_e( 'Download Icon Pack (.ZIP)', 'devnahian' ); ?></button>
						</div>
					</div>

					<div class="dnth-fav-panel">
						<h2><?php esc_html_e( 'HTML & site.webmanifest Snippets', 'devnahian' ); ?></h2>

						<div class="dnth-fav-code-head">
							<span class="dnth-fav-code-label"><?php esc_html_e( 'HTML Head Tags', 'devnahian' ); ?></span>
							<button type="button" class="dnth-fav-btn-light" id="dnth-f-copy-html">
								<span id="dnth-f-copy-html-lbl"><?php esc_html_e( 'Copy HTML Tags', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-f-html-tags" class="dnth-fav-code" style="min-height:140px;" aria-label="<?php esc_attr_e( 'Generated HTML favicon tags', 'devnahian' ); ?>"></textarea>

						<div class="dnth-fav-code-head">
							<span class="dnth-fav-code-label"><?php esc_html_e( 'site.webmanifest JSON', 'devnahian' ); ?></span>
							<button type="button" class="dnth-fav-btn-light" id="dnth-f-copy-manifest">
								<span id="dnth-f-copy-manifest-lbl"><?php esc_html_e( 'Copy Manifest', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-f-manifest" class="dnth-fav-code" style="min-height:195px;" aria-label="<?php esc_attr_e( 'Generated site.webmanifest JSON', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-fav-seo">
				<div class="dnth-fav-seo-grid">
					<div class="dnth-fav-seo-card">
						<h2><?php esc_html_e( 'How to Generate Favicons & PWA Icons', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Upload a Square Source Image:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select a clean square logo or icon image (or use the default mark to test).', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Set Site Name, Fit, Path & Colors:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Customize your app name, contain/cover fit, asset path, theme color, and manifest background color.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Download ZIP & Add Head Tags:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Download the generated PNG icons and manifest inside a ZIP file and paste the link tags into your head.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-fav-seo-card">
						<h2><?php esc_html_e( 'Tips for Crisp Browser & Mobile Icons', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Tiny Icons Simple:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Fine text or thin lines can turn muddy at 16x16 pixels, so bold simple marks work best.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Start With 512&times;512 Square Artwork:', 'devnahian' ); ?></strong> <?php esc_html_e( 'A 512&times;512 square source prevents upscaling blur on high-DPI PWA icons.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Match Paths to Your Setup:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose root (/) or subfolder (/assets/icons/) so HTML links and site.webmanifest stay aligned.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-fav-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-ffaq-list" id="dnth-fav-faq">
						<details class="dnth-ffaq-item" open>
							<summary>
								<span class="dnth-ffaq-q-left">
									<span class="dnth-ffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'What image resolution should I upload to generate crisp favicons?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ffaq-answer">
								<p><?php esc_html_e( 'Start with a square image of at least 512x512 pixels so smaller sizes like 16x16 and 32x32 and larger 512x512 PWA icons stay clear.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ffaq-item">
							<summary>
								<span class="dnth-ffaq-q-left">
									<span class="dnth-ffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Where should I place the generated icon files and site.webmanifest?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ffaq-answer">
								<p><?php esc_html_e( 'Place the icon PNGs and site.webmanifest in your site root (/) or chosen asset folder and add the link tags in your head.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ffaq-item">
							<summary>
								<span class="dnth-ffaq-q-left">
									<span class="dnth-ffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'Why include an Apple Touch Icon (180x180) and maskable PWA icons?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ffaq-answer">
								<p><?php esc_html_e( 'iOS and iPadOS devices use the 180x180 apple-touch-icon when saving a page to a home screen, while maskable 192x192 and 512x512 icons adapt cleanly to Android adaptive icon shapes.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ffaq-item">
							<summary>
								<span class="dnth-ffaq-q-left">
									<span class="dnth-ffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my uploaded logos or brand colors stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ffaq-answer">
								<p><?php esc_html_e( 'No. Icon resizing, ZIP bundling, and manifest generation run locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ffaq-item">
							<summary>
								<span class="dnth-ffaq-q-left">
									<span class="dnth-ffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom brand assets or WordPress theme setup?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ffaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web design, brand assets, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-ffaq-cta-box">
									<span class="dnth-ffaq-cta-text"><?php esc_html_e( 'Need custom WordPress setup or brand design help?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-ffaq-cta-btn">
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

			var fileInput = document.getElementById('dnth-f-file');
			var auditEl = document.getElementById('dnth-f-audit');
			var appNameInput = document.getElementById('dnth-f-appname');
			var fitSelect = document.getElementById('dnth-f-fit');
			var themeInput = document.getElementById('dnth-f-theme');
			var bgInput = document.getElementById('dnth-f-bg');
			var pathSelect = document.getElementById('dnth-f-path');

			var p32 = document.getElementById('dnth-fp-32');
			var p180 = document.getElementById('dnth-fp-180');
			var p512 = document.getElementById('dnth-fp-512');

			var htmlTagsEl = document.getElementById('dnth-f-html-tags');
			var manifestEl = document.getElementById('dnth-f-manifest');
			var copyHtmlBtn = document.getElementById('dnth-f-copy-html');
			var copyHtmlLbl = document.getElementById('dnth-f-copy-html-lbl');
			var copyManifestBtn = document.getElementById('dnth-f-copy-manifest');
			var copyManifestLbl = document.getElementById('dnth-f-copy-manifest-lbl');
			var dlZipBtn = document.getElementById('dnth-f-dl-zip');
			var faqDetails = document.querySelectorAll('#dnth-fav-faq details.dnth-ffaq-item');

			var activeImg = null;
			var activeUploadUrl = '';
			var previewUrls = [];

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function revokePreviewUrls() {
				previewUrls.forEach(function(u) {
					try { URL.revokeObjectURL(u); } catch (e) {}
				});
				previewUrls = [];
			}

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

			function createDefaultMarkImage() {
				var c = document.createElement('canvas');
				c.width = 512;
				c.height = 512;
				var ctx = c.getContext('2d');
				var color = (themeInput && themeInput.value) || '#0284c7';
				ctx.fillStyle = color;
				ctx.beginPath();
				if (ctx.roundRect) {
					ctx.roundRect(0, 0, 512, 512, 96);
				} else {
					ctx.rect(0, 0, 512, 512);
				}
				ctx.fill();
				ctx.fillStyle = '#ffffff';
				ctx.font = 'bold 200px system-ui, -apple-system, sans-serif';
				ctx.textAlign = 'center';
				ctx.textBaseline = 'middle';
				var rawName = ((appNameInput && appNameInput.value) || 'WP').trim();
				var initials = rawName.slice(0, 2).toUpperCase() || 'WP';
				ctx.fillText(initials, 256, 264);
				var img = new Image();
				img.src = c.toDataURL('image/png');
				return img;
			}

			function renderSizedBlob(img, size) {
				return new Promise(function(resolve) {
					var c = document.createElement('canvas');
					c.width = size;
					c.height = size;
					var ctx = c.getContext('2d');
					ctx.imageSmoothingEnabled = true;
					ctx.imageSmoothingQuality = 'high';

					var iw = img.naturalWidth || img.width || size;
					var ih = img.naturalHeight || img.height || size;
					var mode = (fitSelect && fitSelect.value) || 'contain';

					var dx = 0, dy = 0, dw = size, dh = size;
					if (mode === 'cover') {
						var scaleCover = Math.max(size / iw, size / ih);
						dw = iw * scaleCover;
						dh = ih * scaleCover;
						dx = (size - dw) / 2;
						dy = (size - dh) / 2;
					} else {
						var scaleContain = Math.min(size / iw, size / ih);
						dw = iw * scaleContain;
						dh = ih * scaleContain;
						dx = (size - dw) / 2;
						dy = (size - dh) / 2;
					}

					ctx.drawImage(img, dx, dy, dw, dh);
					c.toBlob(function(blob) { resolve(blob); }, 'image/png');
				});
			}

			function updateAuditBadge(img) {
				if (!auditEl) return;
				if (!activeImg) {
					auditEl.classList.remove('is-warn');
					auditEl.innerHTML = '<span>Source: Brand Mark (512&times;512)</span><span>5 PNGs + Manifest</span>';
					return;
				}
				var iw = img.naturalWidth || img.width || 0;
				var ih = img.naturalHeight || img.height || 0;
				var isSquare = Math.abs(iw - ih) <= 2;
				var isSharp = iw >= 512 && ih >= 512;

				if (isSharp && isSquare) {
					auditEl.classList.remove('is-warn');
					auditEl.innerHTML = '<span>✓ Source: ' + iw + '&times;' + ih + ' px (Optimal)</span><span>5 PNGs + Manifest</span>';
				} else {
					auditEl.classList.add('is-warn');
					var note = !isSquare ? 'Non-square (' + iw + '×' + ih + ')' : ('Below 512px (' + iw + '×' + ih + ')');
					auditEl.innerHTML = '<span>⚠ ' + note + '</span><span>Use Contain or 512&times;512</span>';
				}
			}

			function refreshSnippets() {
				var name = (appNameInput && appNameInput.value.trim()) || 'Website';
				var theme = (themeInput && themeInput.value) || '#0284c7';
				var bg = (bgInput && bgInput.value) || '#ffffff';
				var basePath = (pathSelect && pathSelect.value) || '/';
				if (basePath.charAt(basePath.length - 1) !== '/') basePath += '/';

				if (htmlTagsEl) {
					htmlTagsEl.value = [
						'<link rel="icon" type="image/png" sizes="32x32" href="' + basePath + 'favicon-32x32.png">',
						'<link rel="icon" type="image/png" sizes="16x16" href="' + basePath + 'favicon-16x16.png">',
						'<link rel="apple-touch-icon" sizes="180x180" href="' + basePath + 'apple-touch-icon.png">',
						'<link rel="manifest" href="' + basePath + 'site.webmanifest">',
						'<meta name="theme-color" content="' + theme + '">'
					].join('\n');
				}

				if (manifestEl) {
					manifestEl.value = JSON.stringify({
						name: name,
						short_name: name.slice(0, 12) || name,
						icons: [
							{ src: basePath + 'icon-192.png', sizes: '192x192', type: 'image/png', purpose: 'any maskable' },
							{ src: basePath + 'icon-512.png', sizes: '512x512', type: 'image/png', purpose: 'any maskable' }
						],
						theme_color: theme,
						background_color: bg,
						display: 'standalone'
					}, null, 2);
				}
			}

			function refreshPreviews(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				var srcImg = activeImg || createDefaultMarkImage();
				var run = function() {
					updateAuditBadge(srcImg);
					Promise.all([
						renderSizedBlob(srcImg, 32),
						renderSizedBlob(srcImg, 180),
						renderSizedBlob(srcImg, 512)
					]).then(function(blobs) {
						revokePreviewUrls();
						if (blobs[0] && p32) {
							var u32 = URL.createObjectURL(blobs[0]);
							previewUrls.push(u32);
							p32.src = u32;
						}
						if (blobs[1] && p180) {
							var u180 = URL.createObjectURL(blobs[1]);
							previewUrls.push(u180);
							p180.src = u180;
						}
						if (blobs[2] && p512) {
							var u512 = URL.createObjectURL(blobs[2]);
							previewUrls.push(u512);
							p512.src = u512;
						}
					});
				};
				if (srcImg.complete && srcImg.naturalWidth) run();
				else srcImg.onload = run;
				refreshSnippets();
			}

			function copyText(text, btn, lbl, defaultText) {
				if (!text) return;
				recordToolUsage();
				var done = function() {
					if (!btn) return;
					btn.classList.add('is-copied');
					if (lbl) lbl.textContent = 'Copied!';
					setTimeout(function() {
						btn.classList.remove('is-copied');
						if (lbl) lbl.textContent = defaultText;
					}, 1500);
				};
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(text).then(done).catch(function() {
						var ta = document.createElement('textarea');
						ta.value = text;
						document.body.appendChild(ta);
						ta.select();
						try { document.execCommand('copy'); } catch (e) {}
						document.body.removeChild(ta);
						done();
					});
				} else {
					done();
				}
			}

			if (fileInput) {
				fileInput.addEventListener('change', function() {
					var f = fileInput.files && fileInput.files[0];
					if (!f) return;
					if (activeUploadUrl) {
						try { URL.revokeObjectURL(activeUploadUrl); } catch (e) {}
					}
					activeUploadUrl = URL.createObjectURL(f);
					var img = new Image();
					img.onload = function() {
						activeImg = img;
						refreshPreviews(true);
					};
					img.src = activeUploadUrl;
				});
			}

			[appNameInput, fitSelect, themeInput, bgInput, pathSelect].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', function() {
					refreshPreviews(true);
				});
			});

			if (copyHtmlBtn && htmlTagsEl) {
				copyHtmlBtn.addEventListener('click', function() {
					copyText(htmlTagsEl.value, copyHtmlBtn, copyHtmlLbl, 'Copy HTML Tags');
				});
			}

			if (copyManifestBtn && manifestEl) {
				copyManifestBtn.addEventListener('click', function() {
					copyText(manifestEl.value, copyManifestBtn, copyManifestLbl, 'Copy Manifest');
				});
			}

			if (dlZipBtn) {
				dlZipBtn.addEventListener('click', function() {
					recordToolUsage();
					var srcImg = activeImg || createDefaultMarkImage();
					var buildPack = function() {
						Promise.all([
							renderSizedBlob(srcImg, 16),
							renderSizedBlob(srcImg, 32),
							renderSizedBlob(srcImg, 180),
							renderSizedBlob(srcImg, 192),
							renderSizedBlob(srcImg, 512)
						]).then(function(blobs) {
							var names = ['favicon-16x16.png', 'favicon-32x32.png', 'apple-touch-icon.png', 'icon-192.png', 'icon-512.png'];
							return Promise.all(blobs.map(function(b, idx) {
								return b.arrayBuffer().then(function(buf) {
									return { name: names[idx], bytes: new Uint8Array(buf) };
								});
							}));
						}).then(function(entries) {
							var enc = new TextEncoder();
							entries.push({ name: 'site.webmanifest', bytes: enc.encode(manifestEl ? manifestEl.value : '{}') });
							var zipBlob = makeZip(entries);
							var u = URL.createObjectURL(zipBlob);
							var a = document.createElement('a');
							a.href = u;
							a.download = 'favicon-pwa-pack.zip';
							document.body.appendChild(a);
							a.click();
							document.body.removeChild(a);
							setTimeout(function() { URL.revokeObjectURL(u); }, 1500);
						});
					};
					if (srcImg.complete && srcImg.naturalWidth) buildPack();
					else srcImg.onload = buildPack;
				});
			}

			refreshPreviews(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();