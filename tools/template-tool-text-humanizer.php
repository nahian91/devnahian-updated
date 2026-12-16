<?php
/**
 * Template Name: Tool - AI Text Humanizer & Readability Polisher
 * Description: Client-side draft readability analyzer and text polisher that tightens AI clichés and wordiness, splits long sentences, calculates readability score, word trim delta & reading time, with local auto-save, live usage counter, 5-item single-open FAQ, contact CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'AI Text Humanizer & Readability Polisher', 'devnahian' );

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
			'description'         => 'Free online AI Text Humanizer & Readability Polisher. Tighten wordy AI filler phrases, split dense sentences, track word reduction, and measure readability grade and reading time locally in your browser.',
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
				'AI cliché and wordiness reduction with automatic sentence capitalization',
				'All-in-one readability polish pass and long-sentence splitter',
				'Live readability grade, reading time, word trim delta, and average sentence-length metrics',
				'Local draft auto-save and zero server upload browser-only writing utility',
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
					'name'           => 'What does this readability polisher actually do to my text?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It applies deterministic text-cleaning rules in your browser—such as trimming common wordy filler phrases, splitting overly long sentences at conjunctions, and normalizing spacing—while keeping your core meaning intact.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can this tool bypass AI detection or guarantee ranking improvements?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No tool can guarantee search rankings or AI-detector scores. Clear, helpful, accurate writing tailored to real readers is what matters most for usability and search quality.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Should I review the polished output before publishing?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Always read through the polished text to verify tone, nuance, technical accuracy, and formatting before publishing.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my drafts sent to or stored on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All text polishing, auto-save, and readability calculations happen locally in your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom editorial rules or WordPress content tools?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom publishing tools, content workflows, or WordPress development support, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-th-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(124, 58, 237, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-th-wrap { padding: 20px 0 68px; } }
		.dnth-th-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-th-card { padding: 16px; border-radius: 20px; } }
		.dnth-th-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-th-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-th-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f5f3ff;
			border: 1px solid #ddd6fe;
			color: #5b21b6;
			line-height: 1.2;
		}
		.dnth-th-pill.is-blue { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-th-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-th-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-th-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Action Bar */
		.dnth-th-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 20px;
		}
		@media (max-width: 640px) { .dnth-th-bar { padding: 12px; border-radius: 14px; } }
		.dnth-th-modes { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		.dnth-th-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 14px;
			min-height: 36px;
			border-radius: 10px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-th-mode-btn:hover,
		.dnth-th-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-th-mode-btn.is-primary {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
		}
		.dnth-th-mode-btn.is-primary:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-th-thresh-wrap {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			font-size: 12.2px;
			font-weight: 700;
			color: #334155;
		}
		.dnth-th-select {
			height: 36px;
			padding: 0 10px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.2px;
			font-weight: 700;
		}

		/* Metrics Strip */
		.dnth-th-metrics {
			display: grid;
			grid-template-columns: repeat(5, minmax(0, 1fr));
			gap: 12px;
			margin-bottom: 22px;
		}
		@media (max-width: 960px) { .dnth-th-metrics { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
		@media (max-width: 600px) { .dnth-th-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 9px; } }
		.dnth-th-mcard {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 13px 14px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-th-mcard span {
			display: block;
			font-size: 10.5px;
			font-weight: 800;
			text-transform: uppercase;
			color: #64748b;
			margin-bottom: 4px;
		}
		.dnth-th-mcard strong {
			display: block;
			font-size: 16.5px;
			font-weight: 800;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* Two-Column Editor */
		.dnth-th-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 22px;
		}
		@media (max-width: 900px) { .dnth-th-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-th-pane {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-th-pane { padding: 15px; border-radius: 16px; } }
		.dnth-th-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-th-pane-head h2 { margin: 0; font-size: 1.06rem; font-weight: 800; color: #0f172a; }
		.dnth-th-mini-btns { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-th-mini-btns { width: 100%; } }
		.dnth-th-mini-btn {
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
		@media (max-width: 480px) { .dnth-th-mini-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-th-mini-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-th-mini-btn.is-dark {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
		}
		.dnth-th-mini-btn.is-dark:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); border-color: #0f172a; color: #ffffff; }
		.dnth-th-mini-btn.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }

		.dnth-th-textarea {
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
			font-size: 13.5px;
			line-height: 1.65;
			font-family: inherit;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-th-textarea { min-height: 220px; padding: 13px; font-size: 13px; } }
		.dnth-th-textarea:focus { outline: none; border-color: #0284c7; box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14); }
		.dnth-th-textarea.is-out { border-color: #1e293b; background: #0f172a; color: #f8fafc; }
		.dnth-th-textarea.is-out:focus { border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		.dnth-th-foot {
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

		/* SEO Content & FAQ */
		.dnth-th-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-th-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-th-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-th-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-th-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-th-seo-card p, .dnth-th-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-th-seo-card p { margin: 0 0 12px; }
		.dnth-th-seo-card ol, .dnth-th-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-th-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-thfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-thfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-thfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-thfaq-item summary {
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
		@media (max-width: 600px) { .dnth-thfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-thfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-thfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-thfaq-q-icon {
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
		.dnth-thfaq-item[open] .dnth-thfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-thfaq-chevron {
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
		.dnth-thfaq-item[open] .dnth-thfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-thfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-thfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-thfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-thfaq-cta-box {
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
		.dnth-thfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-thfaq-cta-btn {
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
		.dnth-thfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Tighten wordy drafts, remove AI clichés, break up long sentences, and inspect readability metrics directly in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-th-wrap">
		<div class="dnth-container">
			<div class="dnth-th-card">
				<div class="dnth-th-topbar">
					<div class="dnth-th-pills">
						<span class="dnth-th-pill"><?php esc_html_e( 'Readability & Draft Polisher Pro', 'devnahian' ); ?></span>
						<span class="dnth-th-pill is-blue"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-th-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-th-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-th-note"><?php esc_html_e( 'Trims filler, checks sentence length & auto-saves locally', 'devnahian' ); ?></span>
				</div>

				<!-- Polish Modes -->
				<div class="dnth-th-bar">
					<div class="dnth-th-modes" role="group" aria-label="<?php esc_attr_e( 'Readability polish actions', 'devnahian' ); ?>">
						<button type="button" class="dnth-th-mode-btn is-primary" data-pmode="full"><?php esc_html_e( 'Full Polish (All-in-One)', 'devnahian' ); ?></button>
						<button type="button" class="dnth-th-mode-btn" data-pmode="clear"><?php esc_html_e( 'Cut Filler & Clichés', 'devnahian' ); ?></button>
						<button type="button" class="dnth-th-mode-btn" data-pmode="shorten-sentences"><?php esc_html_e( 'Break Long Sentences', 'devnahian' ); ?></button>
						<button type="button" class="dnth-th-mode-btn" data-pmode="dedup-lines"><?php esc_html_e( 'Remove Duplicate Lines', 'devnahian' ); ?></button>
						<button type="button" class="dnth-th-mode-btn" data-pmode="spacing"><?php esc_html_e( 'Tidy Paragraph Spacing', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-th-thresh-wrap">
						<label for="dnth-th-thresh"><?php esc_html_e( 'Long Sentence:', 'devnahian' ); ?></label>
						<select id="dnth-th-thresh" class="dnth-th-select">
							<option value="18">18+ words</option>
							<option value="22" selected>22+ words</option>
							<option value="28">28+ words</option>
						</select>
					</div>
				</div>

				<!-- Live Readability Metrics -->
				<div class="dnth-th-metrics">
					<div class="dnth-th-mcard">
						<span><?php esc_html_e( 'Words (Output)', 'devnahian' ); ?></span>
						<strong id="dnth-th-words">0</strong>
					</div>
					<div class="dnth-th-mcard">
						<span><?php esc_html_e( 'Sentences', 'devnahian' ); ?></span>
						<strong id="dnth-th-sentences">0</strong>
					</div>
					<div class="dnth-th-mcard">
						<span><?php esc_html_e( 'Avg. Words / Sent.', 'devnahian' ); ?></span>
						<strong id="dnth-th-avg-len">0.0</strong>
					</div>
					<div class="dnth-th-mcard">
						<span id="dnth-th-long-lbl"><?php esc_html_e( 'Long Sentences (22+ w)', 'devnahian' ); ?></span>
						<strong id="dnth-th-long-cnt">0</strong>
					</div>
					<div class="dnth-th-mcard">
						<span><?php esc_html_e( 'Readability & Time', 'devnahian' ); ?></span>
						<strong id="dnth-th-grade">Clear • ~10s</strong>
					</div>
				</div>

				<!-- Input / Output Panes -->
				<div class="dnth-th-grid">
					<div class="dnth-th-pane">
						<div class="dnth-th-pane-head">
							<h2><?php esc_html_e( 'Draft Input', 'devnahian' ); ?></h2>
							<div class="dnth-th-mini-btns">
								<button type="button" class="dnth-th-mini-btn" id="dnth-th-reset-in"><?php esc_html_e( 'Reset Sample', 'devnahian' ); ?></button>
								<button type="button" class="dnth-th-mini-btn" id="dnth-th-clear-in"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
							</div>
						</div>
						<textarea id="dnth-th-input" class="dnth-th-textarea" aria-label="<?php esc_attr_e( 'Draft text input', 'devnahian' ); ?>"><?php echo esc_textarea( 'In order to make your website load faster for visitors on mobile devices, it is important to note that large images and cluttered layouts can slow down rendering, and furthermore they hurt user engagement over time.' ); ?></textarea>
						<div class="dnth-th-foot">
							<span id="dnth-th-in-info">0 chars</span>
						</div>
					</div>

					<div class="dnth-th-pane">
						<div class="dnth-th-pane-head">
							<h2><?php esc_html_e( 'Polished Draft', 'devnahian' ); ?></h2>
							<div class="dnth-th-mini-btns">
								<button type="button" class="dnth-th-mini-btn" id="dnth-th-use-out"><?php esc_html_e( 'Use as Input', 'devnahian' ); ?></button>
								<button type="button" class="dnth-th-mini-btn" id="dnth-th-dl"><?php esc_html_e( 'Download .TXT', 'devnahian' ); ?></button>
								<button type="button" class="dnth-th-mini-btn is-dark" id="dnth-th-copy">
									<span id="dnth-th-copy-label"><?php esc_html_e( 'Copy Draft', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
						<textarea id="dnth-th-output" class="dnth-th-textarea is-out" aria-label="<?php esc_attr_e( 'Polished text output', 'devnahian' ); ?>"></textarea>
						<div class="dnth-th-foot">
							<span id="dnth-th-out-info">0 chars</span>
							<span id="dnth-th-status-lbl"><?php esc_html_e( 'Ready', 'devnahian' ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & Writing Clarity Guide -->
			<div class="dnth-th-seo">
				<div class="dnth-th-seo-grid">
					<div class="dnth-th-seo-card">
						<h2><?php esc_html_e( 'How to Polish Drafts for Clear Readability', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste Your Working Draft:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Add rough notes, article paragraphs, or AI-generated copy into the left box.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Apply Full Polish or Targeted Passes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use Full Polish (All-in-One) to cut wordy AI filler and split dense multi-clause sentences automatically.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Read Aloud & Refine:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check the average words per sentence and read through before copying or exporting.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-th-seo-card">
						<h2><?php esc_html_e( 'What Makes Writing Easy to Scan and Trust', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Concrete Specifics Over Filler:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Specific steps, numbers, and real examples help readers much more than repetitive throat-clearing phrases.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Varied Sentence Rhythm:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Short, direct sentences paired with clear transitions keep readers moving without fatigue.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Human Fact-Checking:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Always verify technical claims, statistics, and instructions yourself before publishing.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-th-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-thfaq-list" id="dnth-th-faq">
						<details class="dnth-thfaq-item" open>
							<summary>
								<span class="dnth-thfaq-q-left">
									<span class="dnth-thfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'What does this readability polisher actually do to my text?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-thfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-thfaq-answer">
								<p><?php esc_html_e( 'It trims common wordy filler phrases, splits long sentences where helpful, fixes sentence capitalization, and normalizes spacing directly in your browser.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-thfaq-item">
							<summary>
								<span class="dnth-thfaq-q-left">
									<span class="dnth-thfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Can this tool bypass AI detection or guarantee ranking improvements?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-thfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-thfaq-answer">
								<p><?php esc_html_e( 'No. Focus on clear, accurate, reader-first writing rather than trying to game detectors or search algorithms.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-thfaq-item">
							<summary>
								<span class="dnth-thfaq-q-left">
									<span class="dnth-thfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
									</span>
									<span><?php esc_html_e( 'Should I review the polished output before publishing?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-thfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-thfaq-answer">
								<p><?php esc_html_e( 'Yes. Always read through the polished text to verify tone, nuance, technical accuracy, and formatting before publishing.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-thfaq-item">
							<summary>
								<span class="dnth-thfaq-q-left">
									<span class="dnth-thfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my drafts sent to or stored on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-thfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-thfaq-answer">
								<p><?php esc_html_e( 'No. Every calculation, auto-save, and edit runs locally inside your browser with zero server storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-thfaq-item">
							<summary>
								<span class="dnth-thfaq-q-left">
									<span class="dnth-thfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom editorial rules or WordPress content tools?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-thfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-thfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom publishing tools, content workflows, or WordPress development support, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-thfaq-cta-box">
									<span class="dnth-thfaq-cta-text"><?php esc_html_e( 'Need custom WordPress content tools or editorial support?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-thfaq-cta-btn">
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

			var inputEl = document.getElementById('dnth-th-input');
			var outputEl = document.getElementById('dnth-th-output');
			var modeBtns = document.querySelectorAll('.dnth-th-mode-btn');
			var threshEl = document.getElementById('dnth-th-thresh');
			var resetInBtn = document.getElementById('dnth-th-reset-in');
			var clearInBtn = document.getElementById('dnth-th-clear-in');
			var useOutBtn = document.getElementById('dnth-th-use-out');
			var copyBtn = document.getElementById('dnth-th-copy');
			var copyLabel = document.getElementById('dnth-th-copy-label');
			var dlBtn = document.getElementById('dnth-th-dl');

			var wordsEl = document.getElementById('dnth-th-words');
			var sentencesEl = document.getElementById('dnth-th-sentences');
			var avgLenEl = document.getElementById('dnth-th-avg-len');
			var longLblEl = document.getElementById('dnth-th-long-lbl');
			var longCntEl = document.getElementById('dnth-th-long-cnt');
			var gradeEl = document.getElementById('dnth-th-grade');
			var inInfoEl = document.getElementById('dnth-th-in-info');
			var outInfoEl = document.getElementById('dnth-th-out-info');
			var statusLbl = document.getElementById('dnth-th-status-lbl');
			var faqDetails = document.querySelectorAll('#dnth-th-faq details.dnth-thfaq-item');

			var draftKey = 'dnth_ai_polisher_draft_v1';
			var sampleDraft = 'In order to make your website load faster for visitors on mobile devices, it is important to note that large images and cluttered layouts can slow down rendering, and furthermore they hurt user engagement over time.';
			var currentMode = 'full';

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
						thresh: threshEl ? threshEl.value : '22',
						mode: currentMode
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
					if (threshEl && typeof st.thresh === 'string') threshEl.value = st.thresh;
					if (typeof st.mode === 'string') {
						currentMode = st.mode;
						modeBtns.forEach(function(b) {
							b.classList.toggle('is-primary', (b.getAttribute('data-pmode') || 'full') === currentMode);
						});
					}
				} catch (e) {}
			}

			function getThreshold() {
				return threshEl ? (parseInt(threshEl.value, 10) || 22) : 22;
			}

			function countWords(str) {
				var m = String(str || '').trim().match(/\S+/g);
				return m ? m.length : 0;
			}

			function fixSentenceCaps(text) {
				return String(text || '').replace(/(^\s*|[.!?]\s+)([a-z])/g, function(_, prefix, ch) {
					return prefix + ch.toUpperCase();
				});
			}

			function updateMetrics() {
				var inText = inputEl ? inputEl.value : '';
				var outText = outputEl ? outputEl.value : '';
				var thresh = getThreshold();
				var inWords = countWords(inText);
				var totalWords = countWords(outText);
				var trimmed = inWords - totalWords;

				if (inInfoEl) {
					inInfoEl.textContent = inText.length + ' chars • ' + inWords + ' words';
				}
				if (outInfoEl) {
					var trimNote = trimmed > 0 ? (' • -' + trimmed + ' words trimmed') : '';
					outInfoEl.textContent = outText.length + ' chars' + trimNote;
				}
				if (longLblEl) {
					longLblEl.textContent = 'Long Sentences (' + thresh + '+ w)';
				}

				var rawSentences = String(outText || '')
					.split(/[.!?]+(?=\s|$)/)
					.map(function(s) { return s.trim(); })
					.filter(Boolean);

				var sCount = rawSentences.length;
				var longCount = 0;
				rawSentences.forEach(function(sent) {
					if (countWords(sent) >= thresh) {
						longCount++;
					}
				});

				var avgNum = sCount > 0 ? (totalWords / sCount) : 0;
				var avg = avgNum.toFixed(1);
				var readSecs = Math.max(1, Math.round((totalWords / 220) * 60));
				var readTimeStr = readSecs >= 60 ? (Math.ceil(readSecs / 60) + 'm read') : (readSecs + 's read');
				var levelStr = avgNum === 0 ? 'Empty' : (avgNum <= 16 ? 'Easy' : (avgNum <= 22 ? 'Clear' : 'Dense'));

				if (wordsEl) wordsEl.textContent = String(totalWords);
				if (sentencesEl) sentencesEl.textContent = String(sCount);
				if (avgLenEl) avgLenEl.textContent = avg;
				if (longCntEl) longCntEl.textContent = String(longCount);
				if (gradeEl) gradeEl.textContent = levelStr + ' • ~' + readTimeStr;
			}

			function polishClearNatural(raw) {
				var text = String(raw || '');
				var replacements = [
					[/\bin order to\b/gi, 'to'],
					[/\bit is important to note that\b/gi, ''],
					[/\bit is worth noting that\b/gi, ''],
					[/\bit goes without saying that\b/gi, ''],
					[/\bneedless to say,?\s*/gi, ''],
					[/\bas a matter of fact,?\s*/gi, ''],
					[/\bin conclusion,?\s*/gi, ''],
					[/\blast but not least,?\s*/gi, ''],
					[/\bit is crucial to\b/gi, ''],
					[/\bplays a pivotal role in\b/gi, 'helps'],
					[/\bdue to the fact that\b/gi, 'because'],
					[/\bat this point in time\b/gi, 'now'],
					[/\bin the event that\b/gi, 'if'],
					[/\ba large number of\b/gi, 'many'],
					[/\bhas the ability to\b/gi, 'can'],
					[/\bfor the purpose of\b/gi, 'to'],
					[/\bwith regard to\b/gi, 'about'],
					[/\bin today['’]s fast[- ]paced world,?\s*/gi, ''],
					[/\bdelve into\b/gi, 'explore'],
					[/\butilize\b/gi, 'use'],
					[/\bfurthermore,?\s*/gi, 'also, '],
					[/\bmoreover,?\s*/gi, 'plus, ']
				];

				replacements.forEach(function(pair) {
					text = text.replace(pair[0], pair[1]);
				});

				text = text
					.replace(/[ \t]{2,}/g, ' ')
					.replace(/ ([.,!?;:])/g, '$1')
					.replace(/,\s*,/g, ',')
					.replace(/\n{3,}/g, '\n\n')
					.trim();

				return fixSentenceCaps(text);
			}

			function breakLongSentences(raw) {
				var thresh = getThreshold();
				var paragraphs = String(raw || '').split(/\n\s*\n/);
				var res = paragraphs.map(function(para) {
					var parts = para.split(/([.!?]+(?:\s+|$))/);
					var out = '';
					for (var i = 0; i < parts.length; i += 2) {
						var sent = (parts[i] || '').trim();
						var punct = parts[i + 1] || '';
						if (!sent) continue;
						var wCount = countWords(sent);
						if (wCount >= thresh) {
							var splitCandidate = sent.replace(/,\s+(and|but|so|yet|while|whereas|which)\s+/gi, function(_, conj) {
								var starter = conj.toLowerCase() === 'which' ? 'This' : (conj.charAt(0).toUpperCase() + conj.slice(1));
								return '. ' + starter + ' ';
							});
							out += splitCandidate + punct;
						} else {
							out += sent + punct;
						}
					}
					return out.trim();
				}).filter(Boolean).join('\n\n');

				return fixSentenceCaps(res);
			}

			function dedupLines(raw) {
				var seen = {};
				var lines = [];
				String(raw || '').split(/\r?\n/).forEach(function(ln) {
					var key = ln.trim().toLowerCase();
					if (!key) {
						lines.push('');
						return;
					}
					if (!seen[key]) {
						seen[key] = true;
						lines.push(ln.trim());
					}
				});
				return lines.join('\n').replace(/\n{3,}/g, '\n\n').trim();
			}

			function tidySpacing(raw) {
				return String(raw || '')
					.split(/\r?\n/)
					.map(function(ln) { return ln.replace(/[ \t]+/g, ' ').trim(); })
					.filter(Boolean)
					.join('\n\n');
			}

			function runPolish(mode, isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (mode) currentMode = mode;
				if (!inputEl || !outputEl) return;

				var src = inputEl.value;
				var res = '';
				var lbl = 'Full Polish (All-in-One)';

				if (currentMode === 'full') {
					res = breakLongSentences(polishClearNatural(src));
					lbl = 'Full Polish (All-in-One)';
				} else if (currentMode === 'shorten-sentences') {
					res = breakLongSentences(src);
					lbl = 'Break Long Sentences';
				} else if (currentMode === 'dedup-lines') {
					res = dedupLines(src);
					lbl = 'Remove Duplicate Lines';
				} else if (currentMode === 'spacing') {
					res = tidySpacing(src);
					lbl = 'Tidy Paragraph Spacing';
				} else {
					res = polishClearNatural(src);
					lbl = 'Cut Filler & Clichés';
				}

				outputEl.value = res;
				if (statusLbl) statusLbl.textContent = 'Mode: ' + lbl;
				updateMetrics();
				saveLocalState();
			}

			loadLocalState();

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					modeBtns.forEach(function(b) { b.classList.remove('is-primary'); });
					btn.classList.add('is-primary');
					runPolish(btn.getAttribute('data-pmode') || 'full', true);
				});
			});

			if (threshEl) {
				threshEl.addEventListener('change', function() { runPolish(null, true); });
			}

			if (inputEl) {
				inputEl.addEventListener('input', function() { runPolish(null, true); });
			}
			if (outputEl) {
				outputEl.addEventListener('input', updateMetrics);
			}

			if (resetInBtn && inputEl) {
				resetInBtn.addEventListener('click', function() {
					inputEl.value = sampleDraft;
					runPolish(null, true);
				});
			}

			if (clearInBtn && inputEl) {
				clearInBtn.addEventListener('click', function() {
					inputEl.value = '';
					if (outputEl) outputEl.value = '';
					if (statusLbl) statusLbl.textContent = 'Cleared';
					updateMetrics();
					saveLocalState();
				});
			}

			if (useOutBtn && inputEl && outputEl) {
				useOutBtn.addEventListener('click', function() {
					if (!outputEl.value) return;
					inputEl.value = outputEl.value;
					runPolish(null, true);
				});
			}

			if (copyBtn && outputEl) {
				copyBtn.addEventListener('click', function() {
					var val = outputEl.value;
					if (!val) return;
					recordToolUsage();

					var onCopied = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Draft';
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

			if (dlBtn && outputEl) {
				dlBtn.addEventListener('click', function() {
					var val = outputEl.value;
					if (!val) return;
					recordToolUsage();
					var blob = new Blob([val], { type: 'text/plain;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = 'polished-draft.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
				});
			}

			runPolish(currentMode, false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();