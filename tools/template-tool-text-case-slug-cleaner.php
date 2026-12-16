<?php
/**
 * Template Name: Tool - Text Case, Slug & Line Cleaner
 * Description: Client-side text case converter, bulk SEO URL slug generator, find & replace, line prefix/suffix wrapper, and duplicate/whitespace line cleaner with live metrics, local auto-save, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Text Case, Slug & Line Cleaner', 'devnahian' );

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
			'description'         => 'Free online Text Case, Slug & Line Cleaner. Convert text case, generate bulk SEO URL slugs, deduplicate or sort lines, strip HTML tags, run Find & Replace, and wrap lines locally in your browser.',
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
				'Title case, sentence case, uppercase, lowercase, camelCase, PascalCase, CONSTANT_CASE, and snake_case conversion',
				'Single and bulk line-by-line SEO URL slug generator',
				'Duplicate line removal, HTML tag stripper, whitespace cleanup, and A-Z sorting',
				'Instant Find & Replace, line prefix/suffix wrapper, local auto-save, and zero server upload',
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
					'name'           => 'What makes a good SEO-friendly URL slug?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'A clean URL slug is typically lowercase, uses hyphens rather than underscores or spaces, removes unnecessary punctuation, and stays concise and descriptive.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I apply multiple transformations in a row?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. After running a transform, click Use Output as Input to chain additional case or line-cleaning actions.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does line deduplication preserve original order?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Removing duplicate lines keeps the first occurrence of each unique line in its original order.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is my pasted text sent to any server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All text conversions, auto-save, and cleaning operations execute locally in your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request a custom text utility or WordPress tool?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom content formatting rules, bulk text processing, or WordPress tools tailored to your workflow, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-tc-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(16, 185, 129, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-tc-wrap { padding: 20px 0 68px; } }
		.dnth-tc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-tc-card { padding: 16px; border-radius: 20px; } }
		.dnth-tc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-tc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-tc-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #ecfdf5;
			border: 1px solid #a7f3d0;
			color: #047857;
			line-height: 1.2;
		}
		.dnth-tc-pill.is-blue {
			background: #f0f9ff;
			border-color: #bae6fd;
			color: #0369a1;
		}
		.dnth-tc-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-tc-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-tc-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Action Buttons Toolbar */
		.dnth-tc-actions-box {
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 16px;
			margin-bottom: 22px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-tc-actions-box { padding: 12px; border-radius: 14px; } }
		.dnth-tc-btn-group { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-tc-group-label {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-right: 4px;
			min-width: 52px;
		}
		.dnth-tc-act-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 13px;
			min-height: 36px;
			border-radius: 10px;
			font-size: 12.2px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-tc-act-btn:hover,
		.dnth-tc-act-btn:focus-visible {
			border-color: #0284c7;
			background: #f0f9ff;
			color: #0369a1;
			outline: none;
		}
		.dnth-tc-act-btn.is-primary {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
		}
		.dnth-tc-act-btn.is-primary:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Find & Replace + Prefix/Suffix Bar */
		.dnth-tc-extra-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-top: 12px;
			border-top: 1px solid #e2e8f0;
		}
		.dnth-tc-inline-form {
			display: flex;
			align-items: center;
			gap: 7px;
			flex-wrap: wrap;
			flex: 1 1 280px;
			min-width: 0;
		}
		.dnth-tc-small-input {
			height: 38px;
			padding: 0 10px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 600;
			flex: 1 1 120px;
			min-width: 0;
			max-width: 100%;
			box-sizing: border-box;
		}
		.dnth-tc-small-input:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-tc-check {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			font-size: 12.2px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
		}
		.dnth-tc-check input {
			accent-color: #0284c7;
			width: 15px;
			height: 15px;
			flex-shrink: 0;
			cursor: pointer;
		}

		/* Two-Pane Text Area Grid */
		.dnth-tc-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 22px; }
		@media (max-width: 900px) { .dnth-tc-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-tc-pane {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-tc-pane { padding: 15px; border-radius: 16px; } }
		.dnth-tc-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-tc-pane-head h2 { margin: 0; font-size: 1.06rem; font-weight: 800; color: #0f172a; }
		.dnth-tc-pane-tools { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-tc-pane-tools { width: 100%; } }
		.dnth-tc-mini-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 11px;
			min-height: 36px;
			border-radius: 9px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-tc-mini-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-tc-mini-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-tc-mini-btn.is-dark {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
		}
		.dnth-tc-mini-btn.is-dark:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); border-color: #0f172a; color: #ffffff; }
		.dnth-tc-mini-btn.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }

		.dnth-tc-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 295px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13.2px;
			line-height: 1.62;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-tc-textarea { min-height: 220px; padding: 13px; font-size: 12.4px; } }
		.dnth-tc-textarea:focus { outline: none; border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14); }
		.dnth-tc-textarea.is-out { border-color: #1e293b; background: #0f172a; color: #f8fafc; }
		.dnth-tc-textarea.is-out:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		.dnth-tc-metrics {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* SEO Section Below Tool */
		.dnth-tc-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-tc-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-tc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-tc-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-tc-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-tc-seo-card p, .dnth-tc-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-tc-seo-card p { margin: 0 0 12px; }
		.dnth-tc-seo-card ol, .dnth-tc-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-tc-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-tcfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-tcfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-tcfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-tcfaq-item summary {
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
		@media (max-width: 600px) { .dnth-tcfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-tcfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-tcfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-tcfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #ecfdf5;
			color: #047857;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-tcfaq-item[open] .dnth-tcfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-tcfaq-chevron {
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
		.dnth-tcfaq-item[open] .dnth-tcfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-tcfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-tcfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-tcfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-tcfaq-cta-box {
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
		.dnth-tcfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-tcfaq-cta-btn {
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
		.dnth-tcfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Convert text cases, generate bulk SEO URL slugs, remove duplicate lines, strip HTML tags, and tidy spacing in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-tc-wrap">
		<div class="dnth-container">
			<div class="dnth-tc-card">
				<div class="dnth-tc-topbar">
					<div class="dnth-tc-pills">
						<span class="dnth-tc-pill"><?php esc_html_e( 'Case, Slug & Line Utility Pro', 'devnahian' ); ?></span>
						<span class="dnth-tc-pill is-blue"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-tc-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-tc-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-tc-note"><?php esc_html_e( 'Case, slugs, line cleaner & auto-save', 'devnahian' ); ?></span>
				</div>

				<!-- Transformation Controls -->
				<div class="dnth-tc-actions-box">
					<div class="dnth-tc-btn-group" role="group" aria-label="<?php esc_attr_e( 'Case conversions', 'devnahian' ); ?>">
						<span class="dnth-tc-group-label"><?php esc_html_e( 'Case:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-tc-act-btn is-primary" data-transform="slug"><?php esc_html_e( 'SEO URL Slug', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="title"><?php esc_html_e( 'Title Case', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="sentence"><?php esc_html_e( 'Sentence case', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="upper"><?php esc_html_e( 'UPPERCASE', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="lower"><?php esc_html_e( 'lowercase', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="camel"><?php esc_html_e( 'camelCase', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="pascal"><?php esc_html_e( 'PascalCase', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="snake"><?php esc_html_e( 'snake_case', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="constant"><?php esc_html_e( 'CONSTANT_CASE', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-tc-btn-group" role="group" aria-label="<?php esc_attr_e( 'Line cleaning actions', 'devnahian' ); ?>">
						<span class="dnth-tc-group-label"><?php esc_html_e( 'Clean:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-tc-act-btn" data-transform="dedup"><?php esc_html_e( 'Remove Duplicate Lines', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="clean-spaces"><?php esc_html_e( 'Clean Spaces & Blanks', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="strip-html"><?php esc_html_e( 'Strip HTML Tags', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="sort-asc"><?php esc_html_e( 'Sort A–Z', 'devnahian' ); ?></button>
						<button type="button" class="dnth-tc-act-btn" data-transform="reverse-lines"><?php esc_html_e( 'Reverse Lines', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-tc-extra-bar">
						<div class="dnth-tc-inline-form">
							<input type="text" id="dnth-tc-find" class="dnth-tc-small-input" placeholder="<?php esc_attr_e( 'Find text...', 'devnahian' ); ?>" />
							<input type="text" id="dnth-tc-replace" class="dnth-tc-small-input" placeholder="<?php esc_attr_e( 'Replace with...', 'devnahian' ); ?>" />
							<label class="dnth-tc-check">
								<input type="checkbox" id="dnth-tc-case-sens" />
								<span><?php esc_html_e( 'Match case', 'devnahian' ); ?></span>
							</label>
							<button type="button" class="dnth-tc-act-btn" id="dnth-tc-replace-btn"><?php esc_html_e( 'Replace All', 'devnahian' ); ?></button>
						</div>

						<label class="dnth-tc-check">
							<input type="checkbox" id="dnth-tc-per-line" checked />
							<span><?php esc_html_e( 'Bulk Line-by-Line Mode', 'devnahian' ); ?></span>
						</label>
					</div>

					<div class="dnth-tc-extra-bar">
						<div class="dnth-tc-inline-form">
							<input type="text" id="dnth-tc-prefix" class="dnth-tc-small-input" placeholder="<?php esc_attr_e( 'Line prefix (e.g. - )', 'devnahian' ); ?>" />
							<input type="text" id="dnth-tc-suffix" class="dnth-tc-small-input" placeholder="<?php esc_attr_e( 'Line suffix (e.g. ;)', 'devnahian' ); ?>" />
							<button type="button" class="dnth-tc-act-btn" id="dnth-tc-wrap-btn"><?php esc_html_e( 'Wrap Lines', 'devnahian' ); ?></button>
						</div>
					</div>
				</div>

				<!-- Input / Output Panes -->
				<div class="dnth-tc-grid">
					<div class="dnth-tc-pane">
						<div class="dnth-tc-pane-head">
							<h2><?php esc_html_e( 'Input Text', 'devnahian' ); ?></h2>
							<div class="dnth-tc-pane-tools">
								<button type="button" class="dnth-tc-mini-btn" id="dnth-tc-sample-in"><?php esc_html_e( 'Sample', 'devnahian' ); ?></button>
								<button type="button" class="dnth-tc-mini-btn" id="dnth-tc-clear-in"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
							</div>
						</div>
						<textarea id="dnth-tc-input" class="dnth-tc-textarea" aria-label="<?php esc_attr_e( 'Input text', 'devnahian' ); ?>"><?php echo esc_textarea( "How to Build Fast, SEO-Friendly WordPress Tools Without Plugins!\nBest Client-Side Web Utilities for Developers" ); ?></textarea>
						<div class="dnth-tc-metrics">
							<span id="dnth-tc-in-metrics">0 words • 0 chars • 2 lines</span>
						</div>
					</div>

					<div class="dnth-tc-pane">
						<div class="dnth-tc-pane-head">
							<h2><?php esc_html_e( 'Result Output', 'devnahian' ); ?></h2>
							<div class="dnth-tc-pane-tools">
								<button type="button" class="dnth-tc-mini-btn" id="dnth-tc-use-out"><?php esc_html_e( 'Use as Input', 'devnahian' ); ?></button>
								<button type="button" class="dnth-tc-mini-btn" id="dnth-tc-dl-out"><?php esc_html_e( 'Download .TXT', 'devnahian' ); ?></button>
								<button type="button" class="dnth-tc-mini-btn is-dark" id="dnth-tc-copy-out">
									<span id="dnth-tc-copy-label"><?php esc_html_e( 'Copy Result', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
						<textarea id="dnth-tc-output" class="dnth-tc-textarea is-out" aria-label="<?php esc_attr_e( 'Converted text output', 'devnahian' ); ?>"></textarea>
						<div class="dnth-tc-metrics">
							<span id="dnth-tc-out-metrics">0 words • 0 chars • 2 lines</span>
							<span id="dnth-tc-last-action"><?php esc_html_e( 'Ready', 'devnahian' ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & Formatting Guide -->
			<div class="dnth-tc-seo">
				<div class="dnth-tc-seo-grid">
					<div class="dnth-tc-seo-card">
						<h2><?php esc_html_e( 'How to Format Text & URL Slugs Effectively', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste Single or Multiple Lines:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Add one headline or dozens of titles, URLs, or code identifiers into the left input box.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Pick a Case or Line Action:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click SEO URL Slug for clean hyphenated paths (with Bulk Line-by-Line mode), Title Case for headings, or Remove Duplicate Lines to tidy lists.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Chain, Download, or Copy Output:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the result directly, download a .txt file, or click Use as Input to apply another step.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-tc-seo-card">
						<h2><?php esc_html_e( 'Best Practices for Clean Slugs & Lists', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Prefer Hyphens in Web Slugs:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Hyphens separate words clearly in URLs and are widely recommended over spaces or special characters.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Slugs Concise:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Short, descriptive slugs focused on the core topic are easier to read and share.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Deduplicate Before Importing:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Removing duplicate lines and extra blank lines helps prevent messy lists in spreadsheets, sitemaps, or batch tasks.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-tc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-tcfaq-list" id="dnth-tc-faq">
						<details class="dnth-tcfaq-item" open>
							<summary>
								<span class="dnth-tcfaq-q-left">
									<span class="dnth-tcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
									</span>
									<span><?php esc_html_e( 'What makes a good SEO-friendly URL slug?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-tcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-tcfaq-answer">
								<p><?php esc_html_e( 'A clean URL slug uses lowercase letters, separates words with hyphens, strips extra punctuation, and stays clear and concise.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-tcfaq-item">
							<summary>
								<span class="dnth-tcfaq-q-left">
									<span class="dnth-tcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="17 1 21 5 17 9"/><path d="M3 11V9a4 4 0 0 1 4-4h14"/><polyline points="7 23 3 19 7 15"/><path d="M21 13v2a4 4 0 0 1-4 4H3"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I apply multiple transformations in a row?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-tcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-tcfaq-answer">
								<p><?php esc_html_e( 'Yes. Click Use as Input on the output pane to move the transformed text back into the input box and run another action.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-tcfaq-item">
							<summary>
								<span class="dnth-tcfaq-q-left">
									<span class="dnth-tcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'Does line deduplication preserve original order?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-tcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-tcfaq-answer">
								<p><?php esc_html_e( 'Yes. Removing duplicate lines keeps the first occurrence of each unique line in its original order.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-tcfaq-item">
							<summary>
								<span class="dnth-tcfaq-q-left">
									<span class="dnth-tcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Is my pasted text sent to any server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-tcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-tcfaq-answer">
								<p><?php esc_html_e( 'No. Every conversion runs locally inside your browser with zero server storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-tcfaq-item">
							<summary>
								<span class="dnth-tcfaq-q-left">
									<span class="dnth-tcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request a custom text utility or WordPress tool?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-tcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-tcfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom content formatting rules, bulk text processing, or WordPress tools tailored to your workflow, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-tcfaq-cta-box">
									<span class="dnth-tcfaq-cta-text"><?php esc_html_e( 'Need custom WordPress utilities or workflow automation?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-tcfaq-cta-btn">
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

			var inputEl = document.getElementById('dnth-tc-input');
			var outputEl = document.getElementById('dnth-tc-output');
			var actionBtns = document.querySelectorAll('.dnth-tc-act-btn[data-transform]');
			var perLineCheck = document.getElementById('dnth-tc-per-line');
			var findInput = document.getElementById('dnth-tc-find');
			var replaceInput = document.getElementById('dnth-tc-replace');
			var caseSensCheck = document.getElementById('dnth-tc-case-sens');
			var replaceBtn = document.getElementById('dnth-tc-replace-btn');
			var prefixInput = document.getElementById('dnth-tc-prefix');
			var suffixInput = document.getElementById('dnth-tc-suffix');
			var wrapBtn = document.getElementById('dnth-tc-wrap-btn');
			var sampleInBtn = document.getElementById('dnth-tc-sample-in');
			var clearInBtn = document.getElementById('dnth-tc-clear-in');
			var useOutBtn = document.getElementById('dnth-tc-use-out');
			var dlOutBtn = document.getElementById('dnth-tc-dl-out');
			var copyOutBtn = document.getElementById('dnth-tc-copy-out');
			var copyLabel = document.getElementById('dnth-tc-copy-label');
			var inMetrics = document.getElementById('dnth-tc-in-metrics');
			var outMetrics = document.getElementById('dnth-tc-out-metrics');
			var lastActionEl = document.getElementById('dnth-tc-last-action');
			var faqDetails = document.querySelectorAll('#dnth-tc-faq details.dnth-tcfaq-item');

			var draftKey = 'dnth_text_case_slug_v1';
			var sampleText = "How to Build Fast, SEO-Friendly WordPress Tools Without Plugins!\nBest Client-Side Web Utilities for Developers";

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
					localStorage.setItem(draftKey, JSON.stringify({
						text: inputEl ? inputEl.value : '',
						find: findInput ? findInput.value : '',
						replace: replaceInput ? replaceInput.value : '',
						prefix: prefixInput ? prefixInput.value : '',
						suffix: suffixInput ? suffixInput.value : ''
					}));
				} catch (e) {}
			}

			function loadLocalState() {
				try {
					var raw = localStorage.getItem(draftKey);
					if (!raw) return;
					var st = JSON.parse(raw);
					if (!st || typeof st !== 'object') return;
					if (inputEl && typeof st.text === 'string') inputEl.value = st.text;
					if (findInput && typeof st.find === 'string') findInput.value = st.find;
					if (replaceInput && typeof st.replace === 'string') replaceInput.value = st.replace;
					if (prefixInput && typeof st.prefix === 'string') prefixInput.value = st.prefix;
					if (suffixInput && typeof st.suffix === 'string') suffixInput.value = st.suffix;
				} catch (e) {}
			}

			function formatMetrics(str) {
				var text = String(str || '');
				var trimmed = text.trim();
				var words = trimmed ? trimmed.split(/\s+/).filter(Boolean).length : 0;
				var chars = text.length;
				var lines = text ? text.split(/\r?\n/).length : 0;
				return words + (words === 1 ? ' word • ' : ' words • ') + chars + (chars === 1 ? ' char • ' : ' chars • ') + lines + (lines === 1 ? ' line' : ' lines');
			}

			function updateMetrics() {
				if (inMetrics && inputEl) inMetrics.textContent = formatMetrics(inputEl.value);
				if (outMetrics && outputEl) outMetrics.textContent = formatMetrics(outputEl.value);
			}

			function toSlug(str) {
				var normalized = String(str || '');
				if (typeof normalized.normalize === 'function') {
					normalized = normalized.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
				}
				return normalized
					.toLowerCase()
					.replace(/[^a-z0-9]+/g, '-')
					.replace(/-+/g, '-')
					.replace(/^-+|-+$/g, '');
			}

			function toTitleCase(str) {
				var minor = { a: 1, an: 1, and: 1, as: 1, at: 1, but: 1, by: 1, for: 1, in: 1, nor: 1, of: 1, on: 1, or: 1, so: 1, the: 1, to: 1, up: 1, yet: 1 };
				return String(str || '').replace(/([^\s:\-–—]+)|(\s+)/g, function(word, match, space, offset, full) {
					if (space) return space;
					var lower = match.toLowerCase();
					var isFirst = offset === 0;
					var isLast = (offset + match.length) === full.length;
					if (!isFirst && !isLast && minor[lower]) {
						return lower;
					}
					return lower.charAt(0).toUpperCase() + lower.slice(1);
				});
			}

			function toSentenceCase(str) {
				var lower = String(str || '').toLowerCase();
				return lower.replace(/(^\s*|[.!?]\s+)([a-z])/g, function(_, prefix, ch) {
					return prefix + ch.toUpperCase();
				});
			}

			function splitWords(str) {
				var normalized = String(str || '');
				if (typeof normalized.normalize === 'function') {
					normalized = normalized.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
				}
				return normalized.match(/[A-Za-z0-9]+/g) || [];
			}

			function toCamelCase(str) {
				var words = splitWords(str);
				if (!words.length) return '';
				return words.map(function(w, idx) {
					var lw = w.toLowerCase();
					if (idx === 0) return lw;
					return lw.charAt(0).toUpperCase() + lw.slice(1);
				}).join('');
			}

			function toPascalCase(str) {
				var words = splitWords(str);
				if (!words.length) return '';
				return words.map(function(w) {
					var lw = w.toLowerCase();
					return lw.charAt(0).toUpperCase() + lw.slice(1);
				}).join('');
			}

			function toSnakeCase(str) {
				return splitWords(str).map(function(w) { return w.toLowerCase(); }).join('_');
			}

			function toConstantCase(str) {
				return splitWords(str).map(function(w) { return w.toUpperCase(); }).join('_');
			}

			function mapPerLineIfEnabled(src, fn) {
				if (perLineCheck && perLineCheck.checked) {
					return String(src || '').split(/\r?\n/).map(function(line) {
						return line.trim() ? fn(line) : '';
					}).join('\n');
				}
				return fn(src);
			}

			function removeDuplicateLines(str) {
				var seen = {};
				var out = [];
				String(str || '').split(/\r?\n/).forEach(function(line) {
					var cleanLine = line.trim();
					if (!cleanLine) return;
					if (!Object.prototype.hasOwnProperty.call(seen, cleanLine)) {
						seen[cleanLine] = true;
						out.push(cleanLine);
					}
				});
				return out.join('\n');
			}

			function cleanSpacesAndBlanks(str) {
				return String(str || '')
					.split(/\r?\n/)
					.map(function(line) { return line.replace(/[ \t]+/g, ' ').trim(); })
					.filter(function(line) { return line.length > 0; })
					.join('\n');
			}

			function stripHtmlTags(str) {
				var div = document.createElement('div');
				div.innerHTML = String(str || '');
				return div.textContent || div.innerText || '';
			}

			function sortLinesAsc(str) {
				var lines = String(str || '').split(/\r?\n/).filter(function(line) {
					return line.trim().length > 0;
				});
				lines.sort(function(a, b) {
					return a.localeCompare(b, undefined, { sensitivity: 'base' });
				});
				return lines.join('\n');
			}

			function reverseLines(str) {
				return String(str || '').split(/\r?\n/).reverse().join('\n');
			}

			function applyTransform(key, labelText, isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (!inputEl || !outputEl) return;
				var src = inputEl.value;
				var res = src;

				if (key === 'slug') res = mapPerLineIfEnabled(src, toSlug);
				else if (key === 'title') res = toTitleCase(src);
				else if (key === 'sentence') res = toSentenceCase(src);
				else if (key === 'upper') res = src.toUpperCase();
				else if (key === 'lower') res = src.toLowerCase();
				else if (key === 'camel') res = mapPerLineIfEnabled(src, toCamelCase);
				else if (key === 'pascal') res = mapPerLineIfEnabled(src, toPascalCase);
				else if (key === 'snake') res = mapPerLineIfEnabled(src, toSnakeCase);
				else if (key === 'constant') res = mapPerLineIfEnabled(src, toConstantCase);
				else if (key === 'dedup') res = removeDuplicateLines(src);
				else if (key === 'clean-spaces') res = cleanSpacesAndBlanks(src);
				else if (key === 'strip-html') res = stripHtmlTags(src);
				else if (key === 'sort-asc') res = sortLinesAsc(src);
				else if (key === 'reverse-lines') res = reverseLines(src);

				outputEl.value = res;
				if (lastActionEl) lastActionEl.textContent = 'Applied: ' + labelText;
				updateMetrics();
				saveLocalState();
			}

			function escapeRegex(s) {
				return String(s || '').replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
			}

			loadLocalState();

			actionBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					actionBtns.forEach(function(b) { b.classList.remove('is-primary'); });
					btn.classList.add('is-primary');
					var key = btn.getAttribute('data-transform') || '';
					var lbl = btn.textContent ? btn.textContent.trim() : key;
					applyTransform(key, lbl, true);
				});
			});

			if (replaceBtn && inputEl && outputEl) {
				replaceBtn.addEventListener('click', function() {
					var findVal = findInput ? findInput.value : '';
					var repVal = replaceInput ? replaceInput.value : '';
					if (!findVal) return;
					recordToolUsage();
					var flags = (caseSensCheck && caseSensCheck.checked) ? 'g' : 'gi';
					var re = new RegExp(escapeRegex(findVal), flags);
					outputEl.value = inputEl.value.replace(re, repVal);
					if (lastActionEl) lastActionEl.textContent = 'Replaced "' + findVal + '"';
					updateMetrics();
					saveLocalState();
				});
			}

			if (wrapBtn && inputEl && outputEl) {
				wrapBtn.addEventListener('click', function() {
					recordToolUsage();
					var pfx = prefixInput ? prefixInput.value : '';
					var sfx = suffixInput ? suffixInput.value : '';
					outputEl.value = String(inputEl.value || '').split(/\r?\n/).map(function(line) {
						return pfx + line + sfx;
					}).join('\n');
					if (lastActionEl) lastActionEl.textContent = 'Wrapped lines';
					updateMetrics();
					saveLocalState();
				});
			}

			[inputEl, findInput, replaceInput, prefixInput, suffixInput].forEach(function(el) {
				if (el) {
					el.addEventListener('input', function() {
						updateMetrics();
						saveLocalState();
					});
				}
			});
			if (outputEl) {
				outputEl.addEventListener('input', updateMetrics);
			}

			if (sampleInBtn && inputEl) {
				sampleInBtn.addEventListener('click', function() {
					inputEl.value = sampleText;
					applyTransform('slug', 'SEO URL Slug', true);
				});
			}

			if (clearInBtn && inputEl) {
				clearInBtn.addEventListener('click', function() {
					inputEl.value = '';
					if (outputEl) outputEl.value = '';
					if (lastActionEl) lastActionEl.textContent = 'Cleared';
					updateMetrics();
					saveLocalState();
				});
			}

			if (useOutBtn && inputEl && outputEl) {
				useOutBtn.addEventListener('click', function() {
					inputEl.value = outputEl.value;
					if (lastActionEl) lastActionEl.textContent = 'Moved output to input';
					updateMetrics();
					saveLocalState();
				});
			}

			if (dlOutBtn && outputEl) {
				dlOutBtn.addEventListener('click', function() {
					var val = outputEl.value;
					if (!val) return;
					recordToolUsage();
					var blob = new Blob([val], { type: 'text/plain;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = 'cleaned-text.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
				});
			}

			if (copyOutBtn && outputEl) {
				copyOutBtn.addEventListener('click', function() {
					var val = outputEl.value;
					if (!val) return;
					recordToolUsage();

					var onCopied = function() {
						copyOutBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyOutBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Result';
						}, 1500);
					};

					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(val).then(onCopied).catch(function() {
							outputEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							onCopied();
						});
					} else {
						outputEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						onCopied();
					}
				});
			}

			applyTransform('slug', 'SEO URL Slug', false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();