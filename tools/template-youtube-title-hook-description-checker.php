<?php
/**
 * Template Name: Tool - YouTube Title, Hook & Description Checker
 * Description: Client-side YouTube title length and clarity checker, opening hook analyzer with spoken duration estimate, and description length/summary auditor with presets, readiness score, one-click copy, TXT download, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'YouTube Title, Hook & Description Checker', 'devnahian' );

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
			'description'         => 'Free online YouTube Title, Hook & Description Checker. Check YouTube title length and truncation risk, opening hook word count and spoken duration, and description summary clarity with readiness scoring, presets, one-click copy, and TXT download locally in your browser.',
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
				'Checks YouTube title character count and mobile truncation risk',
				'Evaluates opening hook word count, spoken time, and clarity',
				'Tracks total description length and opening lines with readiness score',
				'Creator presets, one-click copy, TXT download, and zero server upload',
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
					'name'           => 'What is a good character length for a YouTube video title?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Titles around 45 to 65 characters often stay clear and readable across desktop and mobile feeds without getting heavily clipped.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why pay attention to the first two lines of a YouTube description?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Viewers see the opening lines before clicking show more, so putting the core takeaway or context up front helps clarity.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What makes an opening hook easy to follow?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'A strong opening hook states the problem, promise, or scenario plainly within the first one or two sentences (around 15 to 25 seconds of spoken delivery).',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my video titles, hooks, or descriptions sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All title, hook, and description checks run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom creator tools or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, creator workflows, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-yth-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(239, 68, 68, 0.07), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-yth-wrap { padding: 20px 0 68px; } }
		.dnth-yth-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-yth-card { padding: 16px; border-radius: 20px; } }
		.dnth-yth-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-yth-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-yth-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #fef2f2;
			border: 1px solid #fecaca;
			color: #b91c1c;
			line-height: 1.2;
		}
		.dnth-yth-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-yth-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-yth-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-yth-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Presets Bar */
		.dnth-yth-presets {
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
		.dnth-yth-preset-group { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-yth-plabel {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-right: 2px;
		}
		.dnth-yth-pchip {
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
		.dnth-yth-pchip:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }

		/* Grid */
		.dnth-yth-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-yth-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-yth-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 13px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-yth-panel { padding: 15px; border-radius: 16px; gap: 12px; } }
		.dnth-yth-panel h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }

		.dnth-yth-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 12px 14px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-yth-field-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-yth-field label { font-size: 12.5px; font-weight: 800; color: #0f172a; }
		.dnth-yth-cnt {
			font-size: 11.5px;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			color: #0369a1;
		}
		.dnth-yth-input,
		.dnth-yth-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
		}
		.dnth-yth-input { height: 40px; padding: 0 11px; }
		.dnth-yth-textarea {
			min-height: 105px;
			padding: 10px 12px;
			line-height: 1.55;
			resize: vertical;
			font-family: inherit;
		}
		.dnth-yth-input:focus, .dnth-yth-textarea:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		.dnth-yth-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-yth-out-actions { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-yth-out-actions { width: 100%; } }
		.dnth-yth-sec-btn {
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
		.dnth-yth-sec-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-yth-copy {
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
		@media (max-width: 480px) { .dnth-yth-sec-btn, .dnth-yth-copy { flex: 1 1 auto; } }
		.dnth-yth-copy:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); transform: translateY(-1px); }
		.dnth-yth-copy.is-copied { background: #15803d; }

		.dnth-yth-score-bar {
			background: #0f172a;
			color: #f8fafc;
			border-radius: 14px;
			padding: 11px 15px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			font-size: 12px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-yth-score-bar strong { color: #38bdf8; font-size: 13.5px; }

		.dnth-yth-preview-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.dnth-yth-prev-title { font-size: 15px; font-weight: 800; color: #0f172a; line-height: 1.4; }
		.dnth-yth-prev-sub { font-size: 12.5px; color: #475569; line-height: 1.5; }

		.dnth-yth-checks-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 13px 16px;
		}
		.dnth-yth-checks-list {
			margin: 0;
			padding-left: 18px;
			display: flex;
			flex-direction: column;
			gap: 7px;
			font-size: 13px;
			line-height: 1.55;
			color: #334155;
		}

		/* SEO & FAQ */
		.dnth-yth-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-yth-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-yth-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-yth-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-yth-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-yth-seo-card p, .dnth-yth-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-yth-seo-card p { margin: 0 0 12px; }
		.dnth-yth-seo-card ol, .dnth-yth-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-yth-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-ytfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-ytfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-ytfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-ytfaq-item summary {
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
		@media (max-width: 600px) { .dnth-ytfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-ytfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-ytfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-ytfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #fef2f2;
			color: #b91c1c;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-ytfaq-item[open] .dnth-ytfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-ytfaq-chevron {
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
		.dnth-ytfaq-item[open] .dnth-ytfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-ytfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-ytfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-ytfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-ytfaq-cta-box {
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
		.dnth-ytfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-ytfaq-cta-btn {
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
		.dnth-ytfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Check YouTube title length, opening hook clarity and spoken time, and description summary locally in your browser without code.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-yth-wrap">
		<div class="dnth-container">
			<div class="dnth-yth-card">
				<div class="dnth-yth-topbar">
					<div class="dnth-yth-pills">
						<span class="dnth-yth-pill"><?php esc_html_e( 'YouTube Copy Checker Pro', 'devnahian' ); ?></span>
						<span class="dnth-yth-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-yth-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-yth-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-yth-note"><?php esc_html_e( 'Title, hook & description readiness check', 'devnahian' ); ?></span>
				</div>

				<!-- Creator Presets Bar -->
				<div class="dnth-yth-presets">
					<div class="dnth-yth-preset-group" role="group" aria-label="<?php esc_attr_e( 'Creator presets', 'devnahian' ); ?>">
						<span class="dnth-yth-plabel"><?php esc_html_e( 'Presets:', 'devnahian' ); ?></span>
						<button type="button" class="dnth-yth-pchip" data-ypreset="habits"><?php esc_html_e( 'Habits / List', 'devnahian' ); ?></button>
						<button type="button" class="dnth-yth-pchip" data-ypreset="tutorial"><?php esc_html_e( 'How-To Guide', 'devnahian' ); ?></button>
						<button type="button" class="dnth-yth-pchip" data-ypreset="review"><?php esc_html_e( 'Comparison / Teardown', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-yth-grid">
					<div class="dnth-yth-panel">
						<h2><?php esc_html_e( 'Draft Title, Hook & Description', 'devnahian' ); ?></h2>

						<div class="dnth-yth-field">
							<div class="dnth-yth-field-top">
								<label for="dnth-y-title"><?php esc_html_e( 'Video Title', 'devnahian' ); ?></label>
								<span class="dnth-yth-cnt" id="dnth-y-tcnt">0 / 100</span>
							</div>
							<input type="text" id="dnth-y-title" class="dnth-yth-input" maxlength="100" value="7 Simple Habits That Save Hours Every Week" />
						</div>

						<div class="dnth-yth-field">
							<div class="dnth-yth-field-top">
								<label for="dnth-y-hook"><?php esc_html_e( 'Opening Hook (First 15–30s)', 'devnahian' ); ?></label>
								<span class="dnth-yth-cnt" id="dnth-y-hcnt">0 words (~0s)</span>
							</div>
							<textarea id="dnth-y-hook" class="dnth-yth-textarea" style="min-height:85px;" aria-label="<?php esc_attr_e( 'Opening hook script', 'devnahian' ); ?>">If your weekly schedule feels packed before Wednesday starts, these 7 repeatable habits help free up time without burning out.</textarea>
						</div>

						<div class="dnth-yth-field">
							<div class="dnth-yth-field-top">
								<label for="dnth-y-desc"><?php esc_html_e( 'Video Description', 'devnahian' ); ?></label>
								<span class="dnth-yth-cnt" id="dnth-y-dcnt">0 / 5000</span>
							</div>
							<textarea id="dnth-y-desc" class="dnth-yth-textarea" maxlength="5000" aria-label="<?php esc_attr_e( 'Video description', 'devnahian' ); ?>">In this video, we walk through practical time-saving routines you can start today, including batching tasks, setting clear daily priorities, and keeping your workspace focused.</textarea>
						</div>
					</div>

					<div class="dnth-yth-panel">
						<div class="dnth-yth-out-head">
							<h2><?php esc_html_e( 'Feedback & Ready Summary', 'devnahian' ); ?></h2>
							<div class="dnth-yth-out-actions">
								<button type="button" class="dnth-yth-copy" id="dnth-y-copy-btn">
									<span id="dnth-y-copy-label"><?php esc_html_e( 'Copy Package', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-yth-sec-btn" id="dnth-y-dl-btn"><?php esc_html_e( '.TXT', 'devnahian' ); ?></button>
							</div>
						</div>

						<div class="dnth-yth-score-bar">
							<span><?php esc_html_e( 'Packaging Readiness', 'devnahian' ); ?></span>
							<strong id="dnth-y-score">— / 100</strong>
						</div>

						<div class="dnth-yth-preview-card">
							<div class="dnth-yth-prev-title" id="dnth-y-prev-title"></div>
							<div class="dnth-yth-prev-sub" id="dnth-y-prev-lead"></div>
						</div>

						<div class="dnth-yth-checks-card">
							<ul class="dnth-yth-checks-list" id="dnth-y-feedback"></ul>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-yth-seo">
				<div class="dnth-yth-seo-grid">
					<div class="dnth-yth-seo-card">
						<h2><?php esc_html_e( 'How to Review Your Title, Hook & Description', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Your Draft Copy or Pick a Preset:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Paste your working video title, opening hook lines, and description, or load a sample preset.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Length, Spoken Time & Clarity Signals:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Review title length, hook word/spoken count, readiness score, and description opening lines.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Refine, Copy or Download:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Tighten any wordy phrasing and click Copy Package or download a .TXT draft.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-yth-seo-card">
						<h2><?php esc_html_e( 'Creator Packaging Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Match Title and Thumbnail:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Avoid repeating the exact same words in both so each adds clear value.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Get to the Point Early:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Viewers appreciate hooks that confirm the topic quickly without long throat-clearing.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Front-Load Key Context:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Put what the video covers in the first couple of description sentences.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-yth-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-ytfaq-list" id="dnth-yth-faq">
						<details class="dnth-ytfaq-item" open>
							<summary>
								<span class="dnth-ytfaq-q-left">
									<span class="dnth-ytfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"/></svg>
									</span>
									<span><?php esc_html_e( 'What is a good character length for a YouTube video title?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ytfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ytfaq-answer">
								<p><?php esc_html_e( 'Keeping titles roughly between 45 and 65 characters helps avoid heavy truncation on smaller screens.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ytfaq-item">
							<summary>
								<span class="dnth-ytfaq-q-left">
									<span class="dnth-ytfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="17" y1="10" x2="3" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/></svg>
									</span>
									<span><?php esc_html_e( 'Why pay attention to the first two lines of a YouTube description?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ytfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ytfaq-answer">
								<p><?php esc_html_e( 'Those opening lines appear before expanding the description, so make the video takeaway clear right away.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ytfaq-item">
							<summary>
								<span class="dnth-ytfaq-q-left">
									<span class="dnth-ytfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'What makes an opening hook easy to follow?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ytfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ytfaq-answer">
								<p><?php esc_html_e( 'A clear hook names the viewer situation or benefit directly within the first one or two sentences (around 15 to 25 seconds of spoken delivery).', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ytfaq-item">
							<summary>
								<span class="dnth-ytfaq-q-left">
									<span class="dnth-ytfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my video titles, hooks, or descriptions sent to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ytfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ytfaq-answer">
								<p><?php esc_html_e( 'No. Everything is checked locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ytfaq-item">
							<summary>
								<span class="dnth-ytfaq-q-left">
									<span class="dnth-ytfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom creator tools or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ytfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ytfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, creator workflows, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-ytfaq-cta-box">
									<span class="dnth-ytfaq-cta-text"><?php esc_html_e( 'Need custom creator tools or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-ytfaq-cta-btn">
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

			var presetChips = document.querySelectorAll('.dnth-yth-pchip');
			var titleEl = document.getElementById('dnth-y-title');
			var hookEl = document.getElementById('dnth-y-hook');
			var descEl = document.getElementById('dnth-y-desc');

			var tCntEl = document.getElementById('dnth-y-tcnt');
			var hCntEl = document.getElementById('dnth-y-hcnt');
			var dCntEl = document.getElementById('dnth-y-dcnt');

			var scoreEl = document.getElementById('dnth-y-score');
			var prevTitleEl = document.getElementById('dnth-y-prev-title');
			var prevLeadEl = document.getElementById('dnth-y-prev-lead');
			var feedbackEl = document.getElementById('dnth-y-feedback');

			var copyBtn = document.getElementById('dnth-y-copy-btn');
			var copyLabel = document.getElementById('dnth-y-copy-label');
			var dlBtn = document.getElementById('dnth-y-dl-btn');
			var faqDetails = document.querySelectorAll('#dnth-yth-faq details.dnth-ytfaq-item');

			var packageText = '';

			var ytPresets = {
				habits: {
					title: '7 Simple Habits That Save Hours Every Week',
					hook: 'If your weekly schedule feels packed before Wednesday starts, these 7 repeatable habits help free up time without burning out.',
					desc: 'In this video, we walk through practical time-saving routines you can start today, including batching tasks, setting clear daily priorities, and keeping your workspace focused.'
				},
				tutorial: {
					title: 'How to Speed Up a Slow WordPress Site (Step-by-Step)',
					hook: 'A slow WordPress page costs visitors before your hero even finishes loading. Here is a practical step-by-step checklist to trim bloat.',
					desc: 'Learn how to audit heavy assets, optimize images and fonts, and keep WordPress templates fast without breaking layout or functionality.'
				},
				review: {
					title: 'CSS Grid vs Flexbox: When to Use Which in 2026',
					hook: 'Both CSS Grid and Flexbox solve layout problems, but picking the wrong one creates extra wrappers. Here is when each shines.',
					desc: 'We compare real-world layout cases—card grids, navbars, and responsive toolbars—so you can choose CSS Grid or Flexbox with confidence.'
				}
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

			function esc(s) {
				return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
			}

			function countWords(s) {
				var m = String(s || '').trim().match(/\S+/g);
				return m ? m.length : 0;
			}

			function checkYouTubeCopy(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();

				var t = (titleEl ? titleEl.value : '').trim();
				var h = (hookEl ? hookEl.value : '').trim();
				var d = (descEl ? descEl.value : '').trim();

				var tLen = t.length;
				var hWords = countWords(h);
				var hSec = hWords > 0 ? Math.max(3, Math.round((hWords / 145) * 60)) : 0;
				var dLen = d.length;

				if (tCntEl) tCntEl.textContent = tLen + ' / 100';
				if (hCntEl) hCntEl.textContent = hWords + (hWords === 1 ? ' word' : ' words') + ' (~' + hSec + 's)';
				if (dCntEl) dCntEl.textContent = dLen + ' / 5000';

				if (prevTitleEl) prevTitleEl.textContent = t || 'Your Video Title';
				var firstLine = d.split(/\r?\n/)[0] || 'Your opening description summary appears here.';
				if (prevLeadEl) prevLeadEl.textContent = firstLine;

				var score = 0;
				var notes = [];

				if (!tLen) {
					notes.push('Add a clear title describing what viewers will get.');
				} else if (tLen > 70) {
					score += 20;
					notes.push('Title is ' + tLen + ' characters—consider trimming under 65–70 chars so it is less likely to clip.');
				} else if (tLen < 35) {
					score += 22;
					notes.push('Title is short (' + tLen + ' chars)—make sure it still communicates clear topic context.');
				} else {
					score += 35;
					notes.push('Title length (' + tLen + ' chars) sits in a strong range for readability.');
				}

				if (!hWords) {
					notes.push('Write an opening hook so viewers immediately understand why the video matters.');
				} else if (hWords > 65) {
					score += 20;
					notes.push('Opening hook is ' + hWords + ' words (~' + hSec + 's)—try tightening the first lines so it gets to the point faster.');
				} else {
					score += 35;
					notes.push('Opening hook is ' + hWords + ' words (~' + hSec + 's)—concise enough to state the core idea early.');
				}

				if (dLen < 80) {
					score += 12;
					notes.push('Description is brief (' + dLen + ' chars)—add a short summary of key points covered.');
				} else {
					score += 30;
					notes.push('Description includes ' + dLen + ' characters of context.');
				}

				if (scoreEl) {
					scoreEl.textContent = Math.min(100, score) + ' / 100';
				}

				if (feedbackEl) {
					feedbackEl.innerHTML = notes.map(function(n) { return '<li>' + esc(n) + '</li>'; }).join('');
				}

				packageText = [
					'Title: ' + (t || ''),
					'',
					'Opening Hook (~' + hSec + 's):',
					h || '',
					'',
					'Description:',
					d || ''
				].join('\n');
			}

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var key = chip.getAttribute('data-ypreset') || 'habits';
					var pr = ytPresets[key];
					if (!pr) return;
					if (titleEl) titleEl.value = pr.title;
					if (hookEl) hookEl.value = pr.hook;
					if (descEl) descEl.value = pr.desc;
					checkYouTubeCopy(true);
				});
			});

			[titleEl, hookEl, descEl].forEach(function(el) {
				if (el) el.addEventListener('input', function() { checkYouTubeCopy(true); });
			});

			if (dlBtn) {
				dlBtn.addEventListener('click', function() {
					if (!packageText.trim()) return;
					recordToolUsage();
					var blob = new Blob([packageText + '\n'], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'youtube-copy-package.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!packageText.trim()) return;
					recordToolUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Package';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(packageText).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			checkYouTubeCopy(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();