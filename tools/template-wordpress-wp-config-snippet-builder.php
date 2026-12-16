<?php
/**
 * Template Name: Tool - WordPress wp-config.php Snippet Builder
 * Description: Client-side WordPress wp-config.php constant snippet generator for debugging, memory limits, revisions, autosave, trash retention, and file-editor hardening with environment presets, live warning badge, one-click copy, .PHP download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'WordPress wp-config.php Snippet Builder', 'devnahian' );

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
			'applicationCategory' => 'DeveloperApplication',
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
				'Generates WP_DEBUG, WP_DEBUG_LOG, WP_DEBUG_DISPLAY, and SCRIPT_DEBUG constants safely',
				'Configures WP_MEMORY_LIMIT, WP_MAX_MEMORY_LIMIT, WP_POST_REVISIONS, AUTOSAVE_INTERVAL, and EMPTY_TRASH_DAYS',
				'Includes environment presets, live warning indicator, one-click copy, and .PHP snippet download',
				'Zero server upload browser-only WordPress configuration snippet builder',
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
					'name'           => 'Where in wp-config.php should I paste these constants?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Paste them above the /* That\'s all, stop editing! Happy publishing. */ line and below the database credentials.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Should WP_DEBUG_DISPLAY stay enabled on a live production site?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Usually no. On live sites it is safer to log errors to wp-content/debug.log rather than displaying errors on screen.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can increasing WP_MEMORY_LIMIT override hosting limits?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It raises WordPress\'s requested PHP memory up to the maximum allowed by your server or PHP configuration.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my wp-config.php settings stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Snippet generation runs locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom WordPress maintenance or development help?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress configuration, performance tuning, or development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-wpc-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-wpc-wrap { padding: 20px 0 68px; } }
		.dnth-wpc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-wpc-card { padding: 16px; border-radius: 20px; } }
		.dnth-wpc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-wpc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wpc-pill {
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
		.dnth-wpc-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-wpc-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wpc-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-wpc-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Presets Bar */
		.dnth-wpc-presets {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 12px 15px;
			margin-bottom: 20px;
		}
		.dnth-wpc-preset-group { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-wpc-plabel {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-right: 2px;
		}
		.dnth-wpc-pchip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 6px 12px;
			min-height: 34px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.14s ease;
		}
		.dnth-wpc-pchip:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-wpc-warn-badge {
			font-size: 11.5px;
			font-weight: 800;
			padding: 4px 10px;
			border-radius: 999px;
			background: #dcfce7;
			color: #15803d;
		}
		.dnth-wpc-warn-badge.is-alert {
			background: #fee2e2;
			color: #b91c1c;
		}

		/* Grid */
		.dnth-wpc-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-wpc-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-wpc-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-wpc-panel { padding: 15px; border-radius: 16px; } }
		.dnth-wpc-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }

		.dnth-wpc-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 11px; }
		@media (max-width: 560px) { .dnth-wpc-row-2 { grid-template-columns: 1fr; } }

		.dnth-wpc-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 11px 13px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-wpc-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wpc-input,
		.dnth-wpc-select {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 38px;
			padding: 0 11px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wpc-input:focus, .dnth-wpc-select:focus, .dnth-wpc-code:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-wpc-check {
			display: flex;
			align-items: center;
			gap: 9px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 13px;
			font-size: 12.6px;
			font-weight: 700;
			color: #0f172a;
			cursor: pointer;
		}
		.dnth-wpc-check input { width: 16px; height: 16px; accent-color: #0284c7; flex-shrink: 0; }

		.dnth-wpc-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-wpc-out-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-wpc-out-actions { width: 100%; } }
		.dnth-wpc-sec-btn {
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
		.dnth-wpc-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-wpc-copy {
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
		@media (max-width: 480px) { .dnth-wpc-sec-btn, .dnth-wpc-copy { flex: 1 1 auto; } }
		.dnth-wpc-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-wpc-copy.is-copied { background: #15803d; }

		.dnth-wpc-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 350px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.4px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-wpc-code { min-height: 270px; padding: 13px; font-size: 12px; } }
		.dnth-wpc-code:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* SEO & FAQ */
		.dnth-wpc-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-wpc-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-wpc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-wpc-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-wpc-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-wpc-seo-card p, .dnth-wpc-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-wpc-seo-card p { margin: 0 0 12px; }
		.dnth-wpc-seo-card ol, .dnth-wpc-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-wpc-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-wpfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-wpfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-wpfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-wpfaq-item summary {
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
		@media (max-width: 600px) { .dnth-wpfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-wpfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-wpfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-wpfaq-q-icon {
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
		.dnth-wpfaq-item[open] .dnth-wpfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-wpfaq-chevron {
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
		.dnth-wpfaq-item[open] .dnth-wpfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-wpfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-wpfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-wpfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-wpfaq-cta-box {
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
		.dnth-wpfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-wpfaq-cta-btn {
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
		.dnth-wpfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Generate wp-config.php constants for debugging, memory limits, revisions, autosave, and security locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-wpc-wrap">
		<div class="dnth-container">
			<div class="dnth-wpc-card">
				<div class="dnth-wpc-topbar">
					<div class="dnth-wpc-pills">
						<span class="dnth-wpc-pill"><?php esc_html_e( 'wp-config.php Constants Pro', 'devnahian' ); ?></span>
						<span class="dnth-wpc-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-wpc-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-wpc-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-wpc-note"><?php esc_html_e( 'Debug, memory, revisions, autosave & presets', 'devnahian' ); ?></span>
				</div>

				<!-- Presets Bar -->
				<div class="dnth-wpc-presets">
					<div class="dnth-wpc-preset-group" role="group" aria-label="<?php esc_attr_e( 'Environment presets', 'devnahian' ); ?>">
						<span class="dnth-wpc-plabel"><?php esc_html_e( 'Presets:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-wpc-pchip" data-wpreset="prod"><?php esc_html_e( 'Production Safe', 'devnahian' ); ?></button>
						<button type="button" class="dnth-wpc-pchip" data-wpreset="debug"><?php esc_html_e( 'Debug Mode', 'devnahian' ); ?></button>
						<button type="button" class="dnth-wpc-pchip" data-wpreset="heavy"><?php esc_html_e( 'High Memory / Lean DB', 'devnahian' ); ?></button>
					</div>
					<span class="dnth-wpc-warn-badge" id="dnth-wpc-warn">✓ Screen Display Off</span>
				</div>

				<!-- Workspace -->
				<div class="dnth-wpc-grid">
					<div class="dnth-wpc-panel">
						<h2><?php esc_html_e( 'Configuration Options', 'devnahian' ); ?></h2>

						<div class="dnth-wpc-row-2">
							<div class="dnth-wpc-field">
								<label for="dnth-w-mem"><?php esc_html_e( 'WP_MEMORY_LIMIT', 'devnahian' ); ?></label>
								<select id="dnth-w-mem" class="dnth-wpc-select">
									<option value="128M">128M</option>
									<option value="256M" selected>256M</option>
									<option value="512M">512M</option>
								</select>
							</div>
							<div class="dnth-wpc-field">
								<label for="dnth-w-maxmem"><?php esc_html_e( 'WP_MAX_MEMORY_LIMIT', 'devnahian' ); ?></label>
								<select id="dnth-w-maxmem" class="dnth-wpc-select">
									<option value="256M">256M</option>
									<option value="512M" selected>512M</option>
									<option value="1024M">1024M</option>
								</select>
							</div>
						</div>

						<div class="dnth-wpc-row-2">
							<div class="dnth-wpc-field">
								<label for="dnth-w-rev"><?php esc_html_e( 'WP_POST_REVISIONS', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-rev" class="dnth-wpc-input" min="0" max="100" value="5" />
							</div>
							<div class="dnth-wpc-field">
								<label for="dnth-w-auto"><?php esc_html_e( 'AUTOSAVE_INTERVAL (s)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-auto" class="dnth-wpc-input" min="15" max="3600" value="120" />
							</div>
						</div>

						<div class="dnth-wpc-field">
							<label for="dnth-w-trash"><?php esc_html_e( 'EMPTY_TRASH_DAYS', 'devnahian' ); ?></label>
							<input type="number" id="dnth-w-trash" class="dnth-wpc-input" min="0" max="365" value="14" />
						</div>

						<label class="dnth-wpc-check">
							<input type="checkbox" id="dnth-w-debug" />
							<span><?php esc_html_e( 'Enable WP_DEBUG (true)', 'devnahian' ); ?></span>
						</label>

						<label class="dnth-wpc-check">
							<input type="checkbox" id="dnth-w-debug-log" checked />
							<span><?php esc_html_e( 'Log errors to wp-content/debug.log (WP_DEBUG_LOG)', 'devnahian' ); ?></span>
						</label>

						<label class="dnth-wpc-check">
							<input type="checkbox" id="dnth-w-debug-disp" />
							<span><?php esc_html_e( 'Display errors on screen (WP_DEBUG_DISPLAY)', 'devnahian' ); ?></span>
						</label>

						<label class="dnth-wpc-check">
							<input type="checkbox" id="dnth-w-file-edit" />
							<span><?php esc_html_e( 'Disable theme/plugin file editor (DISALLOW_FILE_EDIT)', 'devnahian' ); ?></span>
						</label>

						<label class="dnth-wpc-check">
							<input type="checkbox" id="dnth-w-script-dbg" />
							<span><?php esc_html_e( 'Load unminified core scripts/styles (SCRIPT_DEBUG)', 'devnahian' ); ?></span>
						</label>
					</div>

					<div class="dnth-wpc-panel">
						<div class="dnth-wpc-out-head">
							<h2><?php esc_html_e( 'Generated wp-config.php Snippet', 'devnahian' ); ?></h2>
							<div class="dnth-wpc-out-actions">
								<button type="button" class="dnth-wpc-copy" id="dnth-w-copy-btn">
									<span id="dnth-w-copy-label"><?php esc_html_e( 'Copy Snippet', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-wpc-sec-btn" id="dnth-w-dl-btn"><?php esc_html_e( '.PHP', 'devnahian' ); ?></button>
							</div>
						</div>
						<textarea id="dnth-w-code" class="dnth-wpc-code" aria-label="<?php esc_attr_e( 'Generated wp-config.php PHP constants', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-wpc-seo">
				<div class="dnth-wpc-seo-grid">
					<div class="dnth-wpc-seo-card">
						<h2><?php esc_html_e( 'How to Use wp-config.php Constants', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Select Limits, Revisions & Preset:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose memory limit, post revision count, autosave interval, and trash days or pick a preset.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Set Debug & Security Flags Safely:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Toggle WP_DEBUG, WP_DEBUG_LOG, WP_DEBUG_DISPLAY, and file editor hardening based on your environment.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Backup & Paste Carefully:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Back up wp-config.php first, then paste above the "stop editing" comment or download the .PHP snippet.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-wpc-seo-card">
						<h2><?php esc_html_e( 'wp-config.php Safety Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Always Keep a Backup First:', 'devnahian' ); ?></strong> <?php esc_html_e( 'A syntax typo in wp-config.php can affect site loading, so back up before editing.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Avoid Duplicate define() Keys:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check if a constant is already defined further up in wp-config.php before adding it.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Turn Off Verbose Debug After Fixes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Disable debugging flags once troubleshooting is complete.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-wpc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-wpfaq-list" id="dnth-wpc-faq">
						<details class="dnth-wpfaq-item" open>
							<summary>
								<span class="dnth-wpfaq-q-left">
									<span class="dnth-wpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Where in wp-config.php should I paste these constants?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wpfaq-answer">
								<p><?php esc_html_e( 'Paste them above the /* That\'s all, stop editing! Happy publishing. */ line.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wpfaq-item">
							<summary>
								<span class="dnth-wpfaq-q-left">
									<span class="dnth-wpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Should WP_DEBUG_DISPLAY stay enabled on a live production site?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wpfaq-answer">
								<p><?php esc_html_e( 'Generally no. Logging to debug.log is safer on live sites than showing errors on screen.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wpfaq-item">
							<summary>
								<span class="dnth-wpfaq-q-left">
									<span class="dnth-wpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/></svg>
									</span>
									<span><?php esc_html_e( 'Can increasing WP_MEMORY_LIMIT override hosting limits?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wpfaq-answer">
								<p><?php esc_html_e( 'It requests more memory for WordPress up to the maximum allowed by your server setup.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wpfaq-item">
							<summary>
								<span class="dnth-wpfaq-q-left">
									<span class="dnth-wpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my wp-config.php settings stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wpfaq-answer">
								<p><?php esc_html_e( 'No. Snippet generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wpfaq-item">
							<summary>
								<span class="dnth-wpfaq-q-left">
									<span class="dnth-wpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom WordPress maintenance or development help?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wpfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress configuration, performance tuning, or development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-wpfaq-cta-box">
									<span class="dnth-wpfaq-cta-text"><?php esc_html_e( 'Need custom WordPress setup or tuning?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-wpfaq-cta-btn">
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

			var presetChips = document.querySelectorAll('.dnth-wpc-pchip');
			var warnBadge = document.getElementById('dnth-wpc-warn');

			var memEl = document.getElementById('dnth-w-mem');
			var maxMemEl = document.getElementById('dnth-w-maxmem');
			var revEl = document.getElementById('dnth-w-rev');
			var autoEl = document.getElementById('dnth-w-auto');
			var trashEl = document.getElementById('dnth-w-trash');

			var debugEl = document.getElementById('dnth-w-debug');
			var debugLogEl = document.getElementById('dnth-w-debug-log');
			var debugDispEl = document.getElementById('dnth-w-debug-disp');
			var fileEditEl = document.getElementById('dnth-w-file-edit');
			var scriptDbgEl = document.getElementById('dnth-w-script-dbg');

			var codeEl = document.getElementById('dnth-w-code');
			var copyBtn = document.getElementById('dnth-w-copy-btn');
			var copyLabel = document.getElementById('dnth-w-copy-label');
			var dlBtn = document.getElementById('dnth-w-dl-btn');
			var faqDetails = document.querySelectorAll('#dnth-wpc-faq details.dnth-wpfaq-item');

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function renderConfig(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (!codeEl) return;

				var mem = (memEl ? memEl.value : '256M') || '256M';
				var maxMem = (maxMemEl ? maxMemEl.value : '512M') || '512M';
				var rev = Math.max(0, parseInt(revEl ? revEl.value : 5, 10) || 0);
				var auto = Math.max(15, parseInt(autoEl ? autoEl.value : 120, 10) || 120);
				var trash = Math.max(0, parseInt(trashEl ? trashEl.value : 14, 10) || 0);

				var dbg = debugEl && debugEl.checked ? 'true' : 'false';
				var dbgLog = debugLogEl && debugLogEl.checked ? 'true' : 'false';
				var dbgDisp = debugDispEl && debugDispEl.checked ? 'true' : 'false';
				var fileEdit = fileEditEl && fileEditEl.checked ? 'true' : 'false';
				var scriptDbg = scriptDbgEl && scriptDbgEl.checked ? 'true' : 'false';

				if (warnBadge) {
					if (dbgDisp === 'true') {
						warnBadge.textContent = '⚠ Screen Display ON (Avoid on Live)';
						warnBadge.classList.add('is-alert');
					} else {
						warnBadge.textContent = '✓ Screen Display Off';
						warnBadge.classList.remove('is-alert');
					}
				}

				var lines = [
					"define( 'WP_MEMORY_LIMIT', '" + mem + "' );",
					"define( 'WP_MAX_MEMORY_LIMIT', '" + maxMem + "' );",
					"define( 'WP_POST_REVISIONS', " + rev + " );",
					"define( 'AUTOSAVE_INTERVAL', " + auto + " );",
					"define( 'EMPTY_TRASH_DAYS', " + trash + " );",
					"define( 'WP_DEBUG', " + dbg + " );",
					"define( 'WP_DEBUG_LOG', " + dbgLog + " );",
					"define( 'WP_DEBUG_DISPLAY', " + dbgDisp + " );"
				];

				if (fileEdit === 'true') {
					lines.push("define( 'DISALLOW_FILE_EDIT', true );");
				}
				if (scriptDbg === 'true') {
					lines.push("define( 'SCRIPT_DEBUG', true );");
				}

				codeEl.value = lines.join('\n');
			}

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var key = chip.getAttribute('data-wpreset') || 'prod';
					if (key === 'debug') {
						if (debugEl) debugEl.checked = true;
						if (debugLogEl) debugLogEl.checked = true;
						if (debugDispEl) debugDispEl.checked = false;
						if (scriptDbgEl) scriptDbgEl.checked = true;
					} else if (key === 'heavy') {
						if (memEl) memEl.value = '512M';
						if (maxMemEl) maxMemEl.value = '1024M';
						if (revEl) revEl.value = '3';
						if (autoEl) autoEl.value = '180';
						if (trashEl) trashEl.value = '7';
					} else {
						if (memEl) memEl.value = '256M';
						if (maxMemEl) maxMemEl.value = '512M';
						if (revEl) revEl.value = '5';
						if (autoEl) autoEl.value = '120';
						if (trashEl) trashEl.value = '14';
						if (debugEl) debugEl.checked = false;
						if (debugLogEl) debugLogEl.checked = true;
						if (debugDispEl) debugDispEl.checked = false;
						if (fileEditEl) fileEditEl.checked = true;
						if (scriptDbgEl) scriptDbgEl.checked = false;
					}
					renderConfig(true);
				});
			});

			[memEl, maxMemEl, revEl, autoEl, trashEl, debugEl, debugLogEl, debugDispEl, fileEditEl, scriptDbgEl].forEach(function(el) {
				if (!el) return;
				var evt = (el.tagName === 'SELECT' || el.type === 'checkbox') ? 'change' : 'input';
				el.addEventListener(evt, function() { renderConfig(true); });
			});

			if (dlBtn && codeEl) {
				dlBtn.addEventListener('click', function() {
					if (!codeEl.value.trim()) return;
					recordToolUsage();
					var phpFile = '<?php\n' + codeEl.value + '\n';
					var blob = new Blob([phpFile], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'wp-config-constants.php';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			if (copyBtn && codeEl) {
				copyBtn.addEventListener('click', function() {
					if (!codeEl.value.trim()) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Snippet';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(codeEl.value).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			renderConfig(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();