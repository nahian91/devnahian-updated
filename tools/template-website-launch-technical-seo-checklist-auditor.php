<?php
/**
 * Template Name: Tool - Website Launch & Technical SEO Checklist Auditor
 * Description: Client-side website launch and technical SEO readiness checklist with live completion progress, filter tabs, target site label, local auto-save, reset/export report actions, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Website Launch & Technical SEO Checklist Auditor', 'devnahian' );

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
			'description'         => 'Free online Website Launch & Technical SEO Checklist Auditor. Audit HTTPS, canonicals, indexing, XML sitemaps, meta tags, redirects, mobile UX, and backups with live progress, filters, local auto-save, one-click copy, and .TXT report download locally in your browser.',
			'applicationCategory' => 'UtilitiesApplication',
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
				'Interactive website launch and technical SEO readiness checklist',
				'Real-time completion percentage, progress bar, and pending/completed filters',
				'Local auto-save, one-click checklist report copy, and .TXT download',
				'Zero server upload browser-only audit checklist',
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
					'name'           => 'Why use a launch checklist before publishing or migrating a site?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'A structured checklist helps catch common launch oversights such as blocked indexing, missing canonicals, broken redirects, or unverified analytics before traffic arrives.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I save or export my completed checklist status?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Progress auto-saves locally in your browser, and you can copy a formatted status summary or download a .txt report with completed and remaining items.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Do I have to complete every single item on the list?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Adapt items to your site type—for example, a landing page or blog may not need e-commerce schema, while SSL, indexing, and mobile layout matter broadly.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is my checklist progress stored on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Checklist toggles, local auto-save, and report exports happen locally in your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help with a WordPress launch or SEO audit?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need pre-launch WordPress checks, technical SEO auditing, or migration support, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-chk-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-chk-wrap { padding: 20px 0 68px; } }
		.dnth-chk-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-chk-card { padding: 16px; border-radius: 20px; } }
		.dnth-chk-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-chk-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-chk-pill {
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
		.dnth-chk-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-chk-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-chk-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-chk-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Progress & Controls */
		.dnth-chk-prog-box {
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 18px 20px;
			margin-bottom: 18px;
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		@media (max-width: 640px) { .dnth-chk-prog-box { padding: 14px; border-radius: 14px; } }
		.dnth-chk-prog-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
		}
		.dnth-chk-prog-label { font-size: 14px; font-weight: 800; color: #0f172a; }
		.dnth-chk-prog-btns { display: flex; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-chk-prog-btns { width: 100%; } }
		.dnth-chk-btn {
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
		@media (max-width: 480px) { .dnth-chk-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-chk-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-chk-btn.is-dark {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
		}
		.dnth-chk-btn.is-dark:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); border-color: #0f172a; color: #ffffff; }
		.dnth-chk-btn.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }

		.dnth-chk-track {
			width: 100%;
			height: 10px;
			border-radius: 999px;
			background: #e2e8f0;
			overflow: hidden;
		}
		.dnth-chk-fill {
			height: 100%;
			width: 0%;
			border-radius: 999px;
			background: linear-gradient(90deg, #0284c7, #10b981);
			transition: width 0.2s ease;
		}

		.dnth-chk-toolbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			margin-bottom: 16px;
		}
		.dnth-chk-filters { display: inline-flex; gap: 7px; flex-wrap: wrap; }
		.dnth-chk-fbtn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 13px;
			min-height: 35px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-chk-fbtn:hover,
		.dnth-chk-fbtn.is-active {
			border-color: #0284c7;
			color: #ffffff;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
		}
		.dnth-chk-site-input {
			width: 100%;
			max-width: 280px;
			height: 36px;
			padding: 0 11px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 600;
			box-sizing: border-box;
		}
		@media (max-width: 640px) { .dnth-chk-site-input { max-width: 100%; } }
		.dnth-chk-site-input:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		/* Checklist Items */
		.dnth-chk-list { display: flex; flex-direction: column; gap: 10px; }
		.dnth-chk-row {
			display: flex;
			align-items: flex-start;
			gap: 11px;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 13px 16px;
			cursor: pointer;
			transition: border-color 0.15s ease, background 0.15s ease;
		}
		.dnth-chk-row:hover { border-color: #7dd3fc; background: #ffffff; }
		.dnth-chk-row.is-done { background: #f0fdf4; border-color: #bbf7d0; }
		.dnth-chk-row input {
			margin-top: 2px;
			width: 16px;
			height: 16px;
			accent-color: #0284c7;
			flex-shrink: 0;
			cursor: pointer;
		}
		.dnth-chk-title { display: block; font-size: 13.8px; font-weight: 800; color: #0f172a; }
		.dnth-chk-sub { display: block; font-size: 12.5px; color: #475569; margin-top: 2px; }

		/* SEO & FAQ */
		.dnth-chk-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-chk-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-chk-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-chk-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-chk-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-chk-seo-card p, .dnth-chk-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-chk-seo-card p { margin: 0 0 12px; }
		.dnth-chk-seo-card ol, .dnth-chk-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-chk-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-kfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-kfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-kfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-kfaq-item summary {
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
		@media (max-width: 600px) { .dnth-kfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-kfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-kfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-kfaq-q-icon {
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
		.dnth-kfaq-item[open] .dnth-kfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-kfaq-chevron {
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
		.dnth-kfaq-item[open] .dnth-kfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-kfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-kfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-kfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-kfaq-cta-box {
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
		.dnth-kfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-kfaq-cta-btn {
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
		.dnth-kfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Verify essential launch and technical SEO checks before going live, track progress, and export a summary report locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-chk-wrap">
		<div class="dnth-container">
			<div class="dnth-chk-card">
				<div class="dnth-chk-topbar">
					<div class="dnth-chk-pills">
						<span class="dnth-chk-pill"><?php esc_html_e( 'Launch & SEO Audit Pro', 'devnahian' ); ?></span>
						<span class="dnth-chk-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-chk-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-chk-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-chk-note"><?php esc_html_e( 'Pre-launch SEO, filters, auto-save & .TXT export', 'devnahian' ); ?></span>
				</div>

				<!-- Progress Bar & Actions -->
				<div class="dnth-chk-prog-box">
					<div class="dnth-chk-prog-top">
						<span class="dnth-chk-prog-label" id="dnth-c-prog-label">0 / 8 completed (0%)</span>
						<div class="dnth-chk-prog-btns">
							<button type="button" class="dnth-chk-btn" id="dnth-c-reset-btn"><?php esc_html_e( 'Reset', 'devnahian' ); ?></button>
							<button type="button" class="dnth-chk-btn" id="dnth-c-dl-btn"><?php esc_html_e( 'Download .TXT', 'devnahian' ); ?></button>
							<button type="button" class="dnth-chk-btn is-dark" id="dnth-c-copy-btn">
								<span id="dnth-c-copy-label"><?php esc_html_e( 'Copy Report', 'devnahian' ); ?></span>
							</button>
						</div>
					</div>
					<div class="dnth-chk-track">
						<div class="dnth-chk-fill" id="dnth-c-prog-fill"></div>
					</div>
				</div>

				<!-- Filter & Target Site Toolbar -->
				<div class="dnth-chk-toolbar">
					<div class="dnth-chk-filters" role="group" aria-label="<?php esc_attr_e( 'Filter checklist items', 'devnahian' ); ?>">
						<button type="button" class="dnth-chk-fbtn is-active" data-cfilter="all"><?php esc_html_e( 'All', 'devnahian' ); ?></button>
						<button type="button" class="dnth-chk-fbtn" data-cfilter="pending"><?php esc_html_e( 'Pending', 'devnahian' ); ?></button>
						<button type="button" class="dnth-chk-fbtn" data-cfilter="done"><?php esc_html_e( 'Completed', 'devnahian' ); ?></button>
					</div>
					<input type="text" id="dnth-c-site" class="dnth-chk-site-input" placeholder="<?php esc_attr_e( 'Target site / URL (optional)', 'devnahian' ); ?>" aria-label="<?php esc_attr_e( 'Target site or URL', 'devnahian' ); ?>" />
				</div>

				<!-- Checklist -->
				<div class="dnth-chk-list" id="dnth-c-list">
					<label class="dnth-chk-row">
						<input type="checkbox" class="js-launch-chk" data-item="HTTPS & Canonical URLs verified" />
						<span>
							<span class="dnth-chk-title"><?php esc_html_e( 'HTTPS & Canonical URLs verified', 'devnahian' ); ?></span>
							<span class="dnth-chk-sub"><?php esc_html_e( 'Confirm SSL loads cleanly without mixed content and self-referencing canonicals point to the preferred URL.', 'devnahian' ); ?></span>
						</span>
					</label>

					<label class="dnth-chk-row">
						<input type="checkbox" class="js-launch-chk" data-item="Search engine indexing is allowed" />
						<span>
							<span class="dnth-chk-title"><?php esc_html_e( 'Search engine indexing is allowed', 'devnahian' ); ?></span>
							<span class="dnth-chk-sub"><?php esc_html_e( 'Ensure staging noindex flags are removed and robots.txt does not block key sections.', 'devnahian' ); ?></span>
						</span>
					</label>

					<label class="dnth-chk-row">
						<input type="checkbox" class="js-launch-chk" data-item="XML sitemap submitted and reachable" />
						<span>
							<span class="dnth-chk-title"><?php esc_html_e( 'XML sitemap submitted and reachable', 'devnahian' ); ?></span>
							<span class="dnth-chk-sub"><?php esc_html_e( 'Verify the sitemap returns HTTP 200 and lists active canonical pages.', 'devnahian' ); ?></span>
						</span>
					</label>

					<label class="dnth-chk-row">
						<input type="checkbox" class="js-launch-chk" data-item="Unique titles, meta descriptions & Open Graph tags" />
						<span>
							<span class="dnth-chk-title"><?php esc_html_e( 'Unique titles, meta descriptions & Open Graph tags', 'devnahian' ); ?></span>
							<span class="dnth-chk-sub"><?php esc_html_e( 'Check important pages for clear titles, descriptions, and social preview images.', 'devnahian' ); ?></span>
						</span>
					</label>

					<label class="dnth-chk-row">
						<input type="checkbox" class="js-launch-chk" data-item="Images optimized & sized properly" />
						<span>
							<span class="dnth-chk-title"><?php esc_html_e( 'Images optimized & sized properly', 'devnahian' ); ?></span>
							<span class="dnth-chk-sub"><?php esc_html_e( 'Compress heavy images and verify dimensions across desktop and mobile.', 'devnahian' ); ?></span>
						</span>
					</label>

					<label class="dnth-chk-row">
						<input type="checkbox" class="js-launch-chk" data-item="Old URL redirects & 404 handling checked" />
						<span>
							<span class="dnth-chk-title"><?php esc_html_e( 'Old URL redirects & 404 handling checked', 'devnahian' ); ?></span>
							<span class="dnth-chk-sub"><?php esc_html_e( 'Test migrated paths for clean 301 redirects without redirect chains or loops.', 'devnahian' ); ?></span>
						</span>
					</label>

					<label class="dnth-chk-row">
						<input type="checkbox" class="js-launch-chk" data-item="Forms, navigation & mobile layout tested" />
						<span>
							<span class="dnth-chk-title"><?php esc_html_e( 'Forms, navigation & mobile layout tested', 'devnahian' ); ?></span>
							<span class="dnth-chk-sub"><?php esc_html_e( 'Submit contact/lead forms and inspect menus and buttons on small screens.', 'devnahian' ); ?></span>
						</span>
					</label>

					<label class="dnth-chk-row">
						<input type="checkbox" class="js-launch-chk" data-item="Analytics & recent backup verified" />
						<span>
							<span class="dnth-chk-title"><?php esc_html_e( 'Analytics & recent backup verified', 'devnahian' ); ?></span>
							<span class="dnth-chk-sub"><?php esc_html_e( 'Confirm tracking events fire and a clean backup exists before final rollout.', 'devnahian' ); ?></span>
						</span>
					</label>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-chk-seo">
				<div class="dnth-chk-seo-grid">
					<div class="dnth-chk-seo-card">
						<h2><?php esc_html_e( 'How to Run a Pre-Launch SEO Check', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Audit Core Technical Foundations:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check SSL, indexing rules, canonicals, and redirects first.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Verify Content, Media & UX:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Review titles, social tags, image weights, forms, and mobile responsiveness.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Download Your Checklist:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Export a status summary to share with teammates or keep as launch documentation.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-chk-seo-card">
						<h2><?php esc_html_e( 'Post-Launch Monitoring Habits', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Watch Search Console Coverage:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Monitor indexed pages, crawl errors, and sitemap processing in the days after launch.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Fix Broken Links Promptly:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Address 404 reports and unexpected redirect chains early.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Updates Backed Up:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Maintain regular backups before major theme, plugin, or content changes.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-chk-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-kfaq-list" id="dnth-chk-faq">
						<details class="dnth-kfaq-item" open>
							<summary>
								<span class="dnth-kfaq-q-left">
									<span class="dnth-kfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
									</span>
									<span><?php esc_html_e( 'Why use a launch checklist before publishing or migrating a site?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-kfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-kfaq-answer">
								<p><?php esc_html_e( 'It helps catch launch oversights like blocked indexing, missing canonicals, or broken redirects early.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-kfaq-item">
							<summary>
								<span class="dnth-kfaq-q-left">
									<span class="dnth-kfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I save or export my completed checklist status?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-kfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-kfaq-answer">
								<p><?php esc_html_e( 'Yes. Progress auto-saves locally in your browser, and you can copy a formatted report or download it as a .txt file.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-kfaq-item">
							<summary>
								<span class="dnth-kfaq-q-left">
									<span class="dnth-kfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Do I have to complete every single item on the list?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-kfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-kfaq-answer">
								<p><?php esc_html_e( 'Tailor items to your project scope, while prioritizing SSL, indexing, and mobile usability.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-kfaq-item">
							<summary>
								<span class="dnth-kfaq-q-left">
									<span class="dnth-kfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Is my checklist progress stored on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-kfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-kfaq-answer">
								<p><?php esc_html_e( 'No. Everything runs locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-kfaq-item">
							<summary>
								<span class="dnth-kfaq-q-left">
									<span class="dnth-kfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help with a WordPress launch or SEO audit?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-kfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-kfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need pre-launch WordPress checks, technical SEO auditing, or migration support, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-kfaq-cta-box">
									<span class="dnth-kfaq-cta-text"><?php esc_html_e( 'Need WordPress launch support or a technical SEO audit?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-kfaq-cta-btn">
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

			var boxes = Array.prototype.slice.call(document.querySelectorAll('.js-launch-chk'));
			var progLabel = document.getElementById('dnth-c-prog-label');
			var progFill = document.getElementById('dnth-c-prog-fill');
			var filterBtns = document.querySelectorAll('.dnth-chk-fbtn');
			var siteInput = document.getElementById('dnth-c-site');

			var resetBtn = document.getElementById('dnth-c-reset-btn');
			var dlBtn = document.getElementById('dnth-c-dl-btn');
			var copyBtn = document.getElementById('dnth-c-copy-btn');
			var copyLabel = document.getElementById('dnth-c-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-chk-faq details.dnth-kfaq-item');

			var storageKey = 'dnth_launch_seo_checklist_v1';
			var activeFilter = 'all';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function saveLocalState() {
				try {
					var states = boxes.map(function(b) { return !!b.checked; });
					localStorage.setItem(storageKey, JSON.stringify({
						states: states,
						site: siteInput ? siteInput.value : ''
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(storageKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (Array.isArray(st.states)) {
						st.states.forEach(function(val, idx) {
							if (boxes[idx] && typeof val === 'boolean') boxes[idx].checked = val;
						});
					}
					if (siteInput && typeof st.site === 'string') {
						siteInput.value = st.site;
					}
				} catch (e) {}
			}

			function applyFilterVisibility() {
				boxes.forEach(function(b) {
					var row = b.closest('.dnth-chk-row');
					if (!row) return;
					row.classList.toggle('is-done', !!b.checked);
					if (activeFilter === 'pending') {
						row.style.display = b.checked ? 'none' : '';
					} else if (activeFilter === 'done') {
						row.style.display = b.checked ? '' : 'none';
					} else {
						row.style.display = '';
					}
				});
			}

			function updateProgress(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var total = boxes.length;
				var done = boxes.filter(function(b) { return b.checked; }).length;
				var pct = total > 0 ? Math.round((done / total) * 100) : 0;
				if (progLabel) progLabel.textContent = done + ' / ' + total + ' completed (' + pct + '%)';
				if (progFill) progFill.style.width = pct + '%';

				applyFilterVisibility();
				saveLocalState();
			}

			function buildReportText() {
				var siteVal = (siteInput && siteInput.value.trim()) || '';
				var total = boxes.length;
				var done = boxes.filter(function(b) { return b.checked; }).length;
				var pct = total > 0 ? Math.round((done / total) * 100) : 0;

				var lines = ['Website Launch & Technical SEO Checklist Report'];
				if (siteVal) lines.push('Target Site: ' + siteVal);
				lines.push('Readiness: ' + done + ' / ' + total + ' (' + pct + '%)', '');

				boxes.forEach(function(b) {
					var label = b.getAttribute('data-item') || '';
					lines.push((b.checked ? '[x] ' : '[ ] ') + label);
				});
				return lines.join('\n');
			}

			loadLocalState();

			filterBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					activeFilter = btn.getAttribute('data-cfilter') || 'all';
					filterBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					applyFilterVisibility();
				});
			});

			if (siteInput) {
				siteInput.addEventListener('input', function() {
					saveLocalState();
				});
			}

			boxes.forEach(function(b) {
				b.addEventListener('change', function() { updateProgress(true); });
			});

			if (resetBtn) {
				resetBtn.addEventListener('click', function() {
					boxes.forEach(function(b) { b.checked = false; });
					updateProgress(true);
				});
			}

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					var txt = buildReportText();
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Report';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(txt).then(done).catch(function() {
							var ta = document.createElement('textarea');
							ta.value = txt;
							document.body.appendChild(ta);
							ta.select();
							try { document.execCommand('copy'); } catch (e) {}
							document.body.removeChild(ta);
							done();
						});
					} else {
						done();
					}
				});
			}

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					recordToolUsage();
					var blob = new Blob([buildReportText() + '\n'], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'launch-seo-checklist.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			updateProgress(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();