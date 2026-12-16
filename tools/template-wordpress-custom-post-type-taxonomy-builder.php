<?php
/**
 * Template Name: Tool - WordPress CPT & Taxonomy Snippet Builder
 * Description: Client-side WordPress Custom Post Type (register_post_type) and Custom Taxonomy (register_taxonomy) PHP snippet builder with live code output, presets, one-click copy, .PHP download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'WordPress CPT & Taxonomy Snippet Builder', 'devnahian' );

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
$site_home_url    = trailingslashit( home_url( '/' ) );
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
			'description'         => 'Free online WordPress CPT & Taxonomy Snippet Builder. Generate clean register_post_type() and register_taxonomy() PHP code with REST API support, rewrite slugs, presets, one-click copy, and .PHP download locally in your browser.',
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
				'Generates register_post_type() PHP snippets hooked to init',
				'Generates register_taxonomy() PHP snippets for hierarchical or tag taxonomies',
				'Supports REST API exposure, archive slugs, presets, one-click copy, and .PHP download',
				'Zero server upload browser-only WordPress code generator',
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
					'name'           => 'How do I switch between a Custom Post Type and a Custom Taxonomy snippet?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Select Custom Post Type or Custom Taxonomy in the mode bar at the top of the generator.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Where should I add the generated PHP snippet in WordPress?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Place it in a custom site-specific plugin or a child theme functions.php file, then visit Settings → Permalinks once to flush rewrite rules.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What is the difference between Hierarchical and Non-Hierarchical taxonomies?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Hierarchical taxonomies behave like Categories with parent/child terms, while non-hierarchical taxonomies behave like Tags.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my post type keys, slugs, or labels stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Snippet generation runs locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom WordPress CPT architecture or plugin development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom post types, taxonomies, or full WordPress plugin/theme development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-cpt-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-cpt-wrap { padding: 20px 0 68px; } }
		.dnth-cpt-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-cpt-card { padding: 16px; border-radius: 20px; } }
		.dnth-cpt-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-cpt-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-cpt-pill {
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
		.dnth-cpt-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-cpt-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-cpt-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-cpt-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Mode Bar */
		.dnth-cpt-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) { .dnth-cpt-bar { padding: 12px; border-radius: 14px; } }
		.dnth-cpt-modes { display: flex; gap: 8px; flex-wrap: wrap; width: 100%; }
		@media (min-width: 641px) { .dnth-cpt-modes { width: auto; } }
		.dnth-cpt-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 16px;
			min-height: 40px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) { .dnth-cpt-mode-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-cpt-mode-btn:hover,
		.dnth-cpt-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-cpt-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}
		.dnth-cpt-presets { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
		.dnth-cpt-pchip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 5px 10px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-cpt-pchip:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		/* Grid */
		.dnth-cpt-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-cpt-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-cpt-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-cpt-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-cpt-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }

		.dnth-cpt-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 11px; }
		@media (max-width: 560px) { .dnth-cpt-row-2 { grid-template-columns: 1fr; } }

		.dnth-cpt-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 11px 13px;
			min-width: 0;
		}
		.dnth-cpt-field label { font-size: 12px; font-weight: 800; color: #0f172a; }
		.dnth-cpt-input,
		.dnth-cpt-select {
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
		.dnth-cpt-input:focus, .dnth-cpt-select:focus, .dnth-cpt-code:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-cpt-check {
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
		.dnth-cpt-check input { width: 16px; height: 16px; accent-color: #0284c7; flex-shrink: 0; }

		.dnth-cpt-url-strip {
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			border-radius: 12px;
			padding: 9px 12px;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11.5px;
			font-weight: 700;
			color: #0369a1;
			word-break: break-all;
		}

		.dnth-cpt-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-cpt-out-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-cpt-out-actions { width: 100%; } }
		.dnth-cpt-sec-btn {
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
		.dnth-cpt-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-cpt-copy {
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
		@media (max-width: 480px) { .dnth-cpt-sec-btn, .dnth-cpt-copy { flex: 1 1 auto; } }
		.dnth-cpt-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-cpt-copy.is-copied { background: #15803d; }

		.dnth-cpt-code {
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
			font-size: 12.2px;
			line-height: 1.62;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-cpt-code { min-height: 270px; padding: 13px; font-size: 12px; } }
		.dnth-cpt-code:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* SEO & FAQ */
		.dnth-cpt-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-cpt-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-cpt-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-cpt-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-cpt-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-cpt-seo-card p, .dnth-cpt-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-cpt-seo-card p { margin: 0 0 12px; }
		.dnth-cpt-seo-card ol, .dnth-cpt-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-cpt-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-cpfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-cpfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-cpfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-cpfaq-item summary {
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
		@media (max-width: 600px) { .dnth-cpfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-cpfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-cpfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-cpfaq-q-icon {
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
		.dnth-cpfaq-item[open] .dnth-cpfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-cpfaq-chevron {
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
		.dnth-cpfaq-item[open] .dnth-cpfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-cpfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-cpfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-cpfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-cpfaq-cta-box {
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
		.dnth-cpfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-cpfaq-cta-btn {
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
		.dnth-cpfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Generate clean WordPress register_post_type() and register_taxonomy() PHP snippets locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-cpt-wrap">
		<div class="dnth-container">
			<div class="dnth-cpt-card">
				<div class="dnth-cpt-topbar">
					<div class="dnth-cpt-pills">
						<span class="dnth-cpt-pill"><?php esc_html_e( 'WP CPT & Taxonomy Pro', 'devnahian' ); ?></span>
						<span class="dnth-cpt-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-cpt-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-cpt-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-cpt-note"><?php esc_html_e( 'register_post_type, register_taxonomy & .PHP export', 'devnahian' ); ?></span>
				</div>

				<!-- Mode & Presets Bar -->
				<div class="dnth-cpt-bar">
					<div class="dnth-cpt-modes" role="group" aria-label="<?php esc_attr_e( 'Snippet type', 'devnahian' ); ?>">
						<button type="button" class="dnth-cpt-mode-btn is-active" data-pmode="cpt">Custom Post Type</button>
						<button type="button" class="dnth-cpt-mode-btn" data-pmode="tax">Custom Taxonomy</button>
					</div>

					<div class="dnth-cpt-presets" aria-label="<?php esc_attr_e( 'CPT presets', 'devnahian' ); ?>">
						<button type="button" class="dnth-cpt-pchip" data-cpreset="case">Case Study</button>
						<button type="button" class="dnth-cpt-pchip" data-cpreset="product">Product</button>
						<button type="button" class="dnth-cpt-pchip" data-cpreset="event">Event</button>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-cpt-grid">
					<div class="dnth-cpt-panel">
						<h2><?php esc_html_e( 'Registration Settings', 'devnahian' ); ?></h2>

						<div class="dnth-cpt-row-2">
							<div class="dnth-cpt-field">
								<label for="dnth-p-singular"><?php esc_html_e( 'Singular Label', 'devnahian' ); ?></label>
								<input type="text" id="dnth-p-singular" class="dnth-cpt-input" value="Case Study" />
							</div>
							<div class="dnth-cpt-field">
								<label for="dnth-p-plural"><?php esc_html_e( 'Plural Label', 'devnahian' ); ?></label>
								<input type="text" id="dnth-p-plural" class="dnth-cpt-input" value="Case Studies" />
							</div>
						</div>

						<div class="dnth-cpt-row-2">
							<div class="dnth-cpt-field">
								<label for="dnth-p-key"><?php esc_html_e( 'Post Type / Taxonomy Key', 'devnahian' ); ?></label>
								<input type="text" id="dnth-p-key" class="dnth-cpt-input" value="case_study" />
							</div>
							<div class="dnth-cpt-field">
								<label for="dnth-p-slug"><?php esc_html_e( 'Rewrite Slug', 'devnahian' ); ?></label>
								<input type="text" id="dnth-p-slug" class="dnth-cpt-input" value="case-studies" />
							</div>
						</div>

						<!-- CPT Options -->
						<div id="dnth-p-cpt-opts" style="display:flex;flex-direction:column;gap:10px;">
							<div class="dnth-cpt-field">
								<label for="dnth-p-icon"><?php esc_html_e( 'Dashicon', 'devnahian' ); ?></label>
								<input type="text" id="dnth-p-icon" class="dnth-cpt-input" value="dashicons-portfolio" />
							</div>
							<label class="dnth-cpt-check">
								<input type="checkbox" id="dnth-p-archive" checked />
								<span><?php esc_html_e( 'Enable archive page (has_archive => true)', 'devnahian' ); ?></span>
							</label>
						</div>

						<!-- Taxonomy Options -->
						<div id="dnth-p-tax-opts" style="display:none;flex-direction:column;gap:10px;">
							<div class="dnth-cpt-field">
								<label for="dnth-p-post-types"><?php esc_html_e( 'Attach to Post Types (Comma Separated)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-p-post-types" class="dnth-cpt-input" value="case_study, post" />
							</div>
							<label class="dnth-cpt-check">
								<input type="checkbox" id="dnth-p-hier" checked />
								<span><?php esc_html_e( 'Hierarchical like Categories (false = like Tags)', 'devnahian' ); ?></span>
							</label>
						</div>

						<label class="dnth-cpt-check">
							<input type="checkbox" id="dnth-p-rest" checked />
							<span><?php esc_html_e( 'Expose in REST API & Block Editor (show_in_rest => true)', 'devnahian' ); ?></span>
						</label>

						<div class="dnth-cpt-url-strip" id="dnth-p-url-preview"></div>
					</div>

					<div class="dnth-cpt-panel">
						<div class="dnth-cpt-out-head">
							<h2><?php esc_html_e( 'Generated PHP Code', 'devnahian' ); ?></h2>
							<div class="dnth-cpt-out-actions">
								<button type="button" class="dnth-cpt-copy" id="dnth-p-copy-btn">
									<span id="dnth-p-copy-label"><?php esc_html_e( 'Copy PHP', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-cpt-sec-btn" id="dnth-p-dl-btn"><?php esc_html_e( '.PHP', 'devnahian' ); ?></button>
							</div>
						</div>
						<textarea id="dnth-p-code" class="dnth-cpt-code" aria-label="<?php esc_attr_e( 'Generated WordPress CPT or Taxonomy PHP code', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-cpt-seo">
				<div class="dnth-cpt-seo-grid">
					<div class="dnth-cpt-seo-card">
						<h2><?php esc_html_e( 'How to Generate CPT & Taxonomy Code', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Post Type or Taxonomy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Switch between Custom Post Type and Custom Taxonomy in the top bar or load a preset.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Set Labels, Key & Slug:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter singular/plural names, a lowercase key, and a clean URL rewrite slug.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Download & Flush Permalinks:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Paste into a custom plugin or child theme functions.php, then save Permalinks once.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-cpt-seo-card">
						<h2><?php esc_html_e( 'CPT & Taxonomy Best Practices', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Keys Concise & Lowercase:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use short, lowercase letters and underscores for post type and taxonomy keys.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Enable REST for Block Editor:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Keep show_in_rest enabled when editing entries in the WordPress block editor.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Put Registration in a Plugin:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Registering content types in a site plugin keeps your data available across theme changes.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-cpt-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-cpfaq-list" id="dnth-cpt-faq">
						<details class="dnth-cpfaq-item" open>
							<summary>
								<span class="dnth-cpfaq-q-left">
									<span class="dnth-cpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I switch between a Custom Post Type and a Custom Taxonomy snippet?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cpfaq-answer">
								<p><?php esc_html_e( 'Click Custom Post Type or Custom Taxonomy in the mode bar at the top.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cpfaq-item">
							<summary>
								<span class="dnth-cpfaq-q-left">
									<span class="dnth-cpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
									</span>
									<span><?php esc_html_e( 'Where should I add the generated PHP snippet in WordPress?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cpfaq-answer">
								<p><?php esc_html_e( 'Place it in a custom plugin or child theme functions.php, then visit Settings → Permalinks once.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cpfaq-item">
							<summary>
								<span class="dnth-cpfaq-q-left">
									<span class="dnth-cpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'What is the difference between Hierarchical and Non-Hierarchical taxonomies?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cpfaq-answer">
								<p><?php esc_html_e( 'Hierarchical taxonomies act like Categories, while non-hierarchical taxonomies act like Tags.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cpfaq-item">
							<summary>
								<span class="dnth-cpfaq-q-left">
									<span class="dnth-cpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my post type keys, slugs, or labels stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cpfaq-answer">
								<p><?php esc_html_e( 'No. Snippet generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cpfaq-item">
							<summary>
								<span class="dnth-cpfaq-q-left">
									<span class="dnth-cpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom WordPress CPT architecture or plugin development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cpfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom post types, taxonomies, or full WordPress plugin/theme development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-cpfaq-cta-box">
									<span class="dnth-cpfaq-cta-text"><?php esc_html_e( 'Need custom WordPress architecture or development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-cpfaq-cta-btn">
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

			var modeBtns = document.querySelectorAll('.dnth-cpt-mode-btn');
			var presetChips = document.querySelectorAll('.dnth-cpt-pchip');
			var modeNoteEl = document.getElementById('dnth-p-mode-note');

			var singEl = document.getElementById('dnth-p-singular');
			var plurEl = document.getElementById('dnth-p-plural');
			var keyEl = document.getElementById('dnth-p-key');
			var slugEl = document.getElementById('dnth-p-slug');

			var cptOpts = document.getElementById('dnth-p-cpt-opts');
			var taxOpts = document.getElementById('dnth-p-tax-opts');
			var iconEl = document.getElementById('dnth-p-icon');
			var archiveEl = document.getElementById('dnth-p-archive');
			var postTypesEl = document.getElementById('dnth-p-post-types');
			var hierEl = document.getElementById('dnth-p-hier');
			var restEl = document.getElementById('dnth-p-rest');

			var urlPreviewEl = document.getElementById('dnth-p-url-preview');
			var codeEl = document.getElementById('dnth-p-code');
			var copyBtn = document.getElementById('dnth-p-copy-btn');
			var copyLabel = document.getElementById('dnth-p-copy-label');
			var dlBtn = document.getElementById('dnth-p-dl-btn');
			var faqDetails = document.querySelectorAll('#dnth-cpt-faq details.dnth-cpfaq-item');

			var siteHomeUrl = <?php echo wp_json_encode( $site_home_url ); ?>;
			var currentMode = 'cpt';

			var cptPresets = {
				case: { singular: 'Case Study', plural: 'Case Studies', key: 'case_study', slug: 'case-studies', icon: 'dashicons-portfolio' },
				product: { singular: 'Product', plural: 'Products', key: 'product_item', slug: 'products', icon: 'dashicons-cart' },
				event: { singular: 'Event', plural: 'Events', key: 'event_item', slug: 'events', icon: 'dashicons-calendar-alt' }
			};

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function cleanKey(raw, fallback) {
				var s = String(raw || '').toLowerCase().replace(/[^a-z0-9_]+/g, '_').replace(/^_+|_+$/g, '');
				return s || fallback;
			}

			function cleanSlug(raw, fallback) {
				var s = String(raw || '').toLowerCase().replace(/[^a-z0-9-]+/g, '-').replace(/^-+|-+$/g, '');
				return s || fallback;
			}

			function escPhp(str) {
				return String(str || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
			}

			function renderCode(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (!codeEl) return;

				var rawSing = (singEl ? singEl.value.trim() : '') || 'Case Study';
				var rawPlur = (plurEl ? plurEl.value.trim() : '') || 'Case Studies';
				var sing = escPhp(rawSing);
				var plur = escPhp(rawPlur);
				var rest = restEl && restEl.checked ? 'true' : 'false';

				if (currentMode === 'tax') {
					if (modeNoteEl) modeNoteEl.textContent = 'Custom taxonomy via register_taxonomy()';
					var rawTKey = cleanKey(keyEl ? keyEl.value : 'topic', 'topic');
					var rawTSlug = cleanSlug(slugEl ? slugEl.value : 'topics', 'topics');
					var tKey = escPhp(rawTKey);
					var tSlug = escPhp(rawTSlug);
					var hier = hierEl && hierEl.checked ? 'true' : 'false';
					var pts = (postTypesEl ? postTypesEl.value : 'post')
						.split(',')
						.map(function(p) { return cleanKey(p, ''); })
						.filter(Boolean);
					if (!pts.length) pts = ['post'];
					var ptsPhp = 'array( ' + pts.map(function(p) { return '\'' + escPhp(p) + '\''; }).join(', ') + ' )';

					if (urlPreviewEl) {
						urlPreviewEl.textContent = 'Term URL: ' + siteHomeUrl + rawTSlug + '/sample-term/ • Key: ' + rawTKey;
					}

					codeEl.value = [
						'add_action( \'init\', function() {',
						'\t$labels = array(',
						'\t\t\'name\'          => _x( \'' + plur + '\', \'taxonomy general name\', \'devnahian\' ),',
						'\t\t\'singular_name\' => _x( \'' + sing + '\', \'taxonomy singular name\', \'devnahian\' ),',
						'\t\t\'menu_name\'     => __( \'' + plur + '\', \'devnahian\' ),',
						'\t);',
						'',
						'\tregister_taxonomy( \'' + tKey + '\', ' + ptsPhp + ', array(',
						'\t\t\'labels\'            => $labels,',
						'\t\t\'hierarchical\'      => ' + hier + ',',
						'\t\t\'public\'            => true,',
						'\t\t\'show_admin_column\' => true,',
						'\t\t\'show_in_rest\'      => ' + rest + ',',
						'\t\t\'rewrite\'           => array( \'slug\' => \'' + tSlug + '\' ),',
						'\t) );',
						'} );'
					].join('\n');
				} else {
					if (modeNoteEl) modeNoteEl.textContent = 'Custom post type via register_post_type()';
					var rawPKey = cleanKey(keyEl ? keyEl.value : 'case_study', 'case_study');
					var rawPSlug = cleanSlug(slugEl ? slugEl.value : 'case-studies', 'case-studies');
					var pKey = escPhp(rawPKey);
					var pSlug = escPhp(rawPSlug);
					var icon = escPhp((iconEl ? iconEl.value.trim() : '') || 'dashicons-portfolio');
					var hasArch = archiveEl && archiveEl.checked ? 'true' : 'false';

					if (urlPreviewEl) {
						urlPreviewEl.textContent = 'Archive URL: ' + siteHomeUrl + rawPSlug + '/ • Key: ' + rawPKey;
					}

					codeEl.value = [
						'add_action( \'init\', function() {',
						'\t$labels = array(',
						'\t\t\'name\'          => _x( \'' + plur + '\', \'Post type general name\', \'devnahian\' ),',
						'\t\t\'singular_name\' => _x( \'' + sing + '\', \'Post type singular name\', \'devnahian\' ),',
						'\t\t\'menu_name\'     => __( \'' + plur + '\', \'devnahian\' ),',
						'\t);',
						'',
						'\tregister_post_type( \'' + pKey + '\', array(',
						'\t\t\'labels\'        => $labels,',
						'\t\t\'public\'        => true,',
						'\t\t\'has_archive\'   => ' + hasArch + ',',
						'\t\t\'menu_icon\'     => \'' + icon + '\',',
						'\t\t\'show_in_rest\'  => ' + rest + ',',
						'\t\t\'supports\'      => array( \'title\', \'editor\', \'thumbnail\', \'excerpt\' ),',
						'\t\t\'rewrite\'       => array( \'slug\' => \'' + pSlug + '\' ),',
						'\t) );',
						'} );'
					].join('\n');
				}
			}

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var pr = cptPresets[chip.getAttribute('data-cpreset') || 'case'];
					if (!pr) return;
					if (singEl) singEl.value = pr.singular;
					if (plurEl) plurEl.value = pr.plural;
					if (keyEl) keyEl.value = pr.key;
					if (slugEl) slugEl.value = pr.slug;
					if (iconEl) iconEl.value = pr.icon;
					renderCode(true);
				});
			});

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentMode = btn.getAttribute('data-pmode') || 'cpt';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					if (cptOpts) cptOpts.style.display = currentMode === 'cpt' ? 'flex' : 'none';
					if (taxOpts) taxOpts.style.display = currentMode === 'tax' ? 'flex' : 'none';
					renderCode(true);
				});
			});

			[singEl, plurEl, keyEl, slugEl, iconEl, archiveEl, postTypesEl, hierEl, restEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.type === 'checkbox' ? 'change' : 'input', function() { renderCode(true); });
			});

			if (dlBtn && codeEl) {
				dlBtn.addEventListener('click', function() {
					if (!codeEl.value.trim()) return;
					recordToolUsage();
					var slug = cleanSlug(slugEl ? slugEl.value : 'cpt', 'cpt');
					var phpOut = '<?php\n' + codeEl.value + '\n';
					var blob = new Blob([phpOut], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'wp-' + slug + '.php';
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
							if (copyLabel) copyLabel.textContent = 'Copy PHP';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(codeEl.value).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			renderCode(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();