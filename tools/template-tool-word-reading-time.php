<?php
/**
 * Template Name: Tool - Word, Character & Reading Time Counter
 * Description: Client-side word counter, character counter, platform limit trackers (Google/Social), customizable reading speed & word goal tracker, stop-word filtered keyword density checker, local auto-save, live usage counter, 5-item single-open FAQ, contact CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Word, Character & Reading Time Counter', 'devnahian' );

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
			'description'         => 'Free online Word, Character & Reading Time Counter. Count words, characters with and without spaces, sentences, paragraphs, SEO/social character limits, keyword density, and reading/speaking time with word goals, local auto-save, and .TXT export in your browser.',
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
				'Real-time word, character, sentence, and paragraph counter',
				'Platform character limit meters for Google Meta Title, Description, and X/Twitter',
				'Estimated reading time with selectable WPM pace and speaking time calculator',
				'Stop-word filtered keyword frequency and density breakdown',
				'Custom word count goal tracker, local auto-save, and .txt export with zero server upload',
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
					'name'           => 'How is reading time calculated in this counter?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Reading time is estimated from your total word count using an average reading speed of about 225 words per minute (adjustable), rounded up to at least 1 minute for non-empty text.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does the tool count characters with and without spaces separately?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. It displays total characters including spaces alongside character count excluding whitespace.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why check top keyword frequency in a draft?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Checking frequent terms helps spot repetitive phrasing early so you can vary vocabulary naturally.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is my text sent to or saved on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Every count, auto-save, and keyword calculation runs locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request a custom writing or WordPress utility?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom content tools, WordPress features, or tailored web development support, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-wc-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-wc-wrap { padding: 20px 0 68px; } }
		.dnth-wc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-wc-card { padding: 16px; border-radius: 20px; } }
		.dnth-wc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-wc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wc-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #eff6ff;
			border: 1px solid #bfdbfe;
			color: #1d4ed8;
			line-height: 1.2;
		}
		.dnth-wc-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-wc-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wc-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-wc-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Primary Stats Grid */
		.dnth-wc-stats {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 14px;
			margin-bottom: 18px;
		}
		@media (max-width: 860px) {
			.dnth-wc-stats {
				grid-template-columns: repeat(2, minmax(0, 1fr));
				gap: 10px;
			}
		}
		.dnth-wc-stat-box {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 16px 18px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		@media (max-width: 640px) { .dnth-wc-stat-box { padding: 13px 14px; border-radius: 14px; } }
		.dnth-wc-stat-label {
			display: block;
			font-size: 11px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-bottom: 6px;
		}
		.dnth-wc-stat-val {
			display: block;
			font-size: 25px;
			font-weight: 900;
			color: #0f172a;
			line-height: 1.1;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		@media (max-width: 480px) { .dnth-wc-stat-val { font-size: 21px; } }

		/* Word Goal Bar */
		.dnth-wc-goal-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 12px 16px;
			margin-bottom: 22px;
		}
		.dnth-wc-goal-left {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wc-goal-input {
			width: 88px;
			height: 36px;
			padding: 0 9px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wc-gpreset {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 5px 10px;
			min-height: 32px;
			border-radius: 8px;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-wc-gpreset:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-wc-goal-track-wrap {
			flex: 1 1 180px;
			display: flex;
			align-items: center;
			gap: 10px;
			min-width: 0;
		}
		.dnth-wc-goal-track {
			flex: 1;
			height: 9px;
			border-radius: 999px;
			background: #e2e8f0;
			overflow: hidden;
		}
		.dnth-wc-goal-fill {
			height: 100%;
			width: 0%;
			background: #0284c7;
			border-radius: 999px;
			transition: width 0.2s ease, background 0.2s ease;
		}
		.dnth-wc-goal-pct {
			font-size: 12px;
			font-weight: 800;
			color: #475569;
			min-width: 48px;
			text-align: right;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* Editor + Side Breakdown */
		.dnth-wc-grid {
			display: grid;
			grid-template-columns: 1.32fr 0.88fr;
			gap: 22px;
			align-items: start;
		}
		@media (max-width: 960px) { .dnth-wc-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-wc-editor-pane {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-wc-editor-pane { padding: 15px; border-radius: 16px; } }
		.dnth-wc-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-wc-pane-head h2 { margin: 0; font-size: 1.06rem; font-weight: 800; color: #0f172a; }
		.dnth-wc-btns { display: flex; align-items: center; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-wc-btns { width: 100%; } }
		.dnth-wc-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 12px;
			min-height: 36px;
			border-radius: 9px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-wc-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-wc-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-wc-btn.is-dark {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
		}
		.dnth-wc-btn.is-dark:hover { background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%); border-color: #0f172a; color: #ffffff; }
		.dnth-wc-btn.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }

		.dnth-wc-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 340px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-size: 13.8px;
			line-height: 1.66;
			font-family: inherit;
			resize: vertical;
		}
		@media (max-width: 640px) { .dnth-wc-textarea { min-height: 230px; padding: 13px; font-size: 13.5px; } }
		.dnth-wc-textarea:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		/* Details & Top Words Panel */
		.dnth-wc-side {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-wc-side { padding: 15px; border-radius: 16px; } }
		.dnth-wc-side h2 { margin: 0; font-size: 1.06rem; font-weight: 800; color: #0f172a; }
		.dnth-wc-rows {
			display: flex;
			flex-direction: column;
			gap: 8px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
		}
		.dnth-wc-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			font-size: 12.8px;
			padding: 5px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-wc-row:last-child { border-bottom: none; }
		.dnth-wc-row span { color: #475569; font-weight: 600; }
		.dnth-wc-row strong,
		.dnth-wc-select {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wc-select {
			height: 30px;
			padding: 0 8px;
			border-radius: 7px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			font-size: 12px;
		}
		.dnth-wc-row strong.is-over { color: #dc2626; }
		.dnth-wc-row strong.is-ok { color: #15803d; }

		.dnth-wc-keywords {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
		}
		.dnth-wc-keywords-title {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-bottom: 10px;
		}
		.dnth-wc-kw-list { display: flex; flex-wrap: wrap; gap: 7px; }
		.dnth-wc-kw-chip {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 4px 10px;
			border-radius: 999px;
			background: #f1f5f9;
			color: #0f172a;
			font-size: 12px;
			font-weight: 700;
		}
		.dnth-wc-kw-chip span { color: #0284c7; font-family: monospace; }

		/* SEO Content & FAQ */
		.dnth-wc-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-wc-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-wc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-wc-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-wc-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-wc-seo-card p, .dnth-wc-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-wc-seo-card p { margin: 0 0 12px; }
		.dnth-wc-seo-card ol, .dnth-wc-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-wc-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-wfaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-wfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-wfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-wfaq-item summary {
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
		@media (max-width: 600px) { .dnth-wfaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-wfaq-item summary::-webkit-details-marker { display: none; }
		.dnth-wfaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-wfaq-q-icon {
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
		.dnth-wfaq-item[open] .dnth-wfaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-wfaq-chevron {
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
		.dnth-wfaq-item[open] .dnth-wfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-wfaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-wfaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-wfaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-wfaq-cta-box {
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
		.dnth-wfaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-wfaq-cta-btn {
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
		.dnth-wfaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Count words, characters, sentences, paragraphs, keyword density, and reading or speaking time live inside your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-wc-wrap">
		<div class="dnth-container">
			<div class="dnth-wc-card">
				<div class="dnth-wc-topbar">
					<div class="dnth-wc-pills">
						<span class="dnth-wc-pill"><?php esc_html_e( 'Text & Time Analyzer Pro', 'devnahian' ); ?></span>
						<span class="dnth-wc-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-wc-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-wc-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-wc-note"><?php esc_html_e( 'Configurable reading WPM • 130 WPM speaking pace', 'devnahian' ); ?></span>
				</div>

				<!-- Top 4 Metrics -->
				<div class="dnth-wc-stats">
					<div class="dnth-wc-stat-box">
						<span class="dnth-wc-stat-label"><?php esc_html_e( 'Words', 'devnahian' ); ?></span>
						<strong class="dnth-wc-stat-val" id="dnth-wc-words">0</strong>
					</div>
					<div class="dnth-wc-stat-box">
						<span class="dnth-wc-stat-label"><?php esc_html_e( 'Characters', 'devnahian' ); ?></span>
						<strong class="dnth-wc-stat-val" id="dnth-wc-chars">0</strong>
					</div>
					<div class="dnth-wc-stat-box">
						<span class="dnth-wc-stat-label"><?php esc_html_e( 'Reading Time', 'devnahian' ); ?></span>
						<strong class="dnth-wc-stat-val" id="dnth-wc-read-time">0 min</strong>
					</div>
					<div class="dnth-wc-stat-box">
						<span class="dnth-wc-stat-label"><?php esc_html_e( 'Speaking Time', 'devnahian' ); ?></span>
						<strong class="dnth-wc-stat-val" id="dnth-wc-speak-time">0 min</strong>
					</div>
				</div>

				<!-- Word Count Goal Tracker -->
				<div class="dnth-wc-goal-bar">
					<div class="dnth-wc-goal-left">
						<label for="dnth-wc-goal-target"><?php esc_html_e( 'Target Word Goal:', 'devnahian' ); ?></label>
						<input type="number" id="dnth-wc-goal-target" class="dnth-wc-goal-input" min="10" max="100000" step="50" value="300" />
						<button type="button" class="dnth-wc-gpreset" data-wgoal="300">300w</button>
						<button type="button" class="dnth-wc-gpreset" data-wgoal="800">800w</button>
						<button type="button" class="dnth-wc-gpreset" data-wgoal="1500">1,500w</button>
					</div>
					<div class="dnth-wc-goal-track-wrap">
						<div class="dnth-wc-goal-track">
							<div class="dnth-wc-goal-fill" id="dnth-wc-goal-fill"></div>
						</div>
						<span class="dnth-wc-goal-pct" id="dnth-wc-goal-pct">0%</span>
					</div>
				</div>

				<!-- Editor + Detailed Breakdown -->
				<div class="dnth-wc-grid">
					<div class="dnth-wc-editor-pane">
						<div class="dnth-wc-pane-head">
							<h2><?php esc_html_e( 'Your Text', 'devnahian' ); ?></h2>
							<div class="dnth-wc-btns">
								<button type="button" class="dnth-wc-btn" id="dnth-wc-clean-spaces"><?php esc_html_e( 'Trim Spaces', 'devnahian' ); ?></button>
								<button type="button" class="dnth-wc-btn" id="dnth-wc-dl"><?php esc_html_e( 'Download .TXT', 'devnahian' ); ?></button>
								<button type="button" class="dnth-wc-btn" id="dnth-wc-reset"><?php esc_html_e( 'Reset', 'devnahian' ); ?></button>
								<button type="button" class="dnth-wc-btn" id="dnth-wc-clear"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
								<button type="button" class="dnth-wc-btn is-dark" id="dnth-wc-copy">
									<span id="dnth-wc-copy-label"><?php esc_html_e( 'Copy Text', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
						<textarea id="dnth-wc-input" class="dnth-wc-textarea" aria-label="<?php esc_attr_e( 'Text input for word and character counting', 'devnahian' ); ?>"><?php echo esc_textarea( "Fast client-side tools help creators, writers, and developers work without waiting on slow server uploads. Keep paragraphs focused, check reading length before publishing, and edit with clarity." ); ?></textarea>
					</div>

					<div class="dnth-wc-side">
						<h2><?php esc_html_e( 'Detailed Breakdown', 'devnahian' ); ?></h2>
						<div class="dnth-wc-rows">
							<div class="dnth-wc-row">
								<span><?php esc_html_e( 'Reading Pace', 'devnahian' ); ?></span>
								<select id="dnth-wc-wpm" class="dnth-wc-select" aria-label="<?php esc_attr_e( 'Reading speed in words per minute', 'devnahian' ); ?>">
									<option value="150">150 WPM (Slow)</option>
									<option value="225" selected>225 WPM (Average)</option>
									<option value="300">300 WPM (Fast)</option>
								</select>
							</div>
							<div class="dnth-wc-row">
								<span><?php esc_html_e( 'Characters (no spaces)', 'devnahian' ); ?></span>
								<strong id="dnth-wc-chars-no-space">0</strong>
							</div>
							<div class="dnth-wc-row">
								<span><?php esc_html_e( 'Sentences', 'devnahian' ); ?></span>
								<strong id="dnth-wc-sentences">0</strong>
							</div>
							<div class="dnth-wc-row">
								<span><?php esc_html_e( 'Paragraphs', 'devnahian' ); ?></span>
								<strong id="dnth-wc-paragraphs">0</strong>
							</div>
							<div class="dnth-wc-row">
								<span><?php esc_html_e( 'Avg. Words / Sentence', 'devnahian' ); ?></span>
								<strong id="dnth-wc-avg-wps">0.0</strong>
							</div>
							<div class="dnth-wc-row">
								<span><?php esc_html_e( 'Google Meta Title (60)', 'devnahian' ); ?></span>
								<strong id="dnth-wc-lim-title">0 / 60</strong>
							</div>
							<div class="dnth-wc-row">
								<span><?php esc_html_e( 'Meta Description (160)', 'devnahian' ); ?></span>
								<strong id="dnth-wc-lim-desc">0 / 160</strong>
							</div>
							<div class="dnth-wc-row">
								<span><?php esc_html_e( 'X / Twitter Post (280)', 'devnahian' ); ?></span>
								<strong id="dnth-wc-lim-x">0 / 280</strong>
							</div>
						</div>

						<div class="dnth-wc-keywords">
							<div class="dnth-wc-keywords-title"><?php esc_html_e( 'Top Keywords & Density', 'devnahian' ); ?></div>
							<div class="dnth-wc-kw-list" id="dnth-wc-kw-list"></div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & Writing Guide -->
			<div class="dnth-wc-seo">
				<div class="dnth-wc-seo-grid">
					<div class="dnth-wc-seo-card">
						<h2><?php esc_html_e( 'How to Use Word & Reading Time Counters', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste or Type Your Draft:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Add article sections, scripts, captions, or meta copy into the text area.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Review Counts, Limits & Pacing:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check word count, SEO/social character limits, keyword density, and estimated reading or speaking duration.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Trim Spaces & Export:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Clean extra whitespace if needed and copy or download your text as a .txt file.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-wc-seo-card">
						<h2><?php esc_html_e( 'Practical Length & Readability Guidelines', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Write for the Goal, Not an Arbitrary Quota:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Aim for thoroughness and clarity rather than padding text just to hit a specific word number.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Watch Character Limits Where Relevant:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Social posts, ad headlines, and UI labels often have tight character limits where spaces count.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Paragraphs Scannable:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Short paragraphs and clear subheadings make longer articles easier to read on mobile screens.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-wc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-wfaq-list" id="dnth-wc-faq">
						<details class="dnth-wfaq-item" open>
							<summary>
								<span class="dnth-wfaq-q-left">
									<span class="dnth-wfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
									</span>
									<span><?php esc_html_e( 'How is reading time calculated in this counter?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wfaq-answer">
								<p><?php esc_html_e( 'It estimates reading time from your word count using your selected reading speed (default 225 words per minute), showing 1 min for short non-empty drafts.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wfaq-item">
							<summary>
								<span class="dnth-wfaq-q-left">
									<span class="dnth-wfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
									</span>
									<span><?php esc_html_e( 'Does the tool count characters with and without spaces separately?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wfaq-answer">
								<p><?php esc_html_e( 'Yes. Both total characters and characters excluding whitespace are displayed.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wfaq-item">
							<summary>
								<span class="dnth-wfaq-q-left">
									<span class="dnth-wfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
									</span>
									<span><?php esc_html_e( 'Why check top keyword frequency in a draft?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wfaq-answer">
								<p><?php esc_html_e( 'Checking frequent terms helps spot repetitive phrasing early so you can vary vocabulary naturally.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wfaq-item">
							<summary>
								<span class="dnth-wfaq-q-left">
									<span class="dnth-wfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Is my text sent to or saved on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wfaq-answer">
								<p><?php esc_html_e( 'No. All counting, auto-save, and word-frequency analysis run locally inside your browser.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wfaq-item">
							<summary>
								<span class="dnth-wfaq-q-left">
									<span class="dnth-wfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request a custom writing or WordPress utility?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom content tools, WordPress features, or tailored web development support, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-wfaq-cta-box">
									<span class="dnth-wfaq-cta-text"><?php esc_html_e( 'Need custom WordPress tools or editorial utilities?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-wfaq-cta-btn">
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

			var inputEl = document.getElementById('dnth-wc-input');
			var wordsEl = document.getElementById('dnth-wc-words');
			var charsEl = document.getElementById('dnth-wc-chars');
			var charsNoSpaceEl = document.getElementById('dnth-wc-chars-no-space');
			var sentencesEl = document.getElementById('dnth-wc-sentences');
			var paragraphsEl = document.getElementById('dnth-wc-paragraphs');
			var avgWpsEl = document.getElementById('dnth-wc-avg-wps');
			var readTimeEl = document.getElementById('dnth-wc-read-time');
			var speakTimeEl = document.getElementById('dnth-wc-speak-time');
			var wpmSelect = document.getElementById('dnth-wc-wpm');
			var kwListEl = document.getElementById('dnth-wc-kw-list');

			var goalTargetInput = document.getElementById('dnth-wc-goal-target');
			var goalPresets = document.querySelectorAll('.dnth-wc-gpreset');
			var goalFill = document.getElementById('dnth-wc-goal-fill');
			var goalPct = document.getElementById('dnth-wc-goal-pct');
			var limTitleEl = document.getElementById('dnth-wc-lim-title');
			var limDescEl = document.getElementById('dnth-wc-lim-desc');
			var limXEl = document.getElementById('dnth-wc-lim-x');

			var cleanSpacesBtn = document.getElementById('dnth-wc-clean-spaces');
			var dlBtn = document.getElementById('dnth-wc-dl');
			var resetBtn = document.getElementById('dnth-wc-reset');
			var clearBtn = document.getElementById('dnth-wc-clear');
			var copyBtn = document.getElementById('dnth-wc-copy');
			var copyLabel = document.getElementById('dnth-wc-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-wc-faq details.dnth-wfaq-item');

			var draftKey = 'dnth_word_counter_pro_v1';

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

			var stopWords = {
				that:1, with:1, have:1, this:1, will:1, your:1, from:1, they:1, been:1,
				were:1, what:1, when:1, where:1, which:1, their:1, there:1, about:1,
				would:1, could:1, should:1, into:1, than:1, them:1, these:1, those:1,
				more:1, some:1, such:1, only:1, other:1, over:1, also:1, after:1, before:1
			};

			var sampleText = 'Fast client-side tools help creators, writers, and developers work without waiting on slow server uploads. Keep paragraphs focused, check reading length before publishing, and edit with clarity.';

			function saveLocalState() {
				try {
					localStorage.setItem(draftKey, JSON.stringify({
						text: inputEl ? inputEl.value : '',
						goal: goalTargetInput ? goalTargetInput.value : '300',
						wpm: wpmSelect ? wpmSelect.value : '225'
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
					if (goalTargetInput && typeof st.goal === 'string') goalTargetInput.value = st.goal;
					if (wpmSelect && typeof st.wpm === 'string') wpmSelect.value = st.wpm;
				} catch (e) {}
			}

			function formatMinutes(words, wpm) {
				if (!words) return '0 min';
				var pace = Math.max(50, parseInt(wpm, 10) || 225);
				var mins = Math.max(1, Math.ceil(words / pace));
				return mins + (mins === 1 ? ' min' : ' mins');
			}

			function escapeHtml(str) {
				return String(str || '')
					.replace(/&/g, '&amp;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;');
			}

			function updateLimitRow(el, count, max) {
				if (!el) return;
				el.textContent = count + ' / ' + max;
				el.classList.remove('is-over', 'is-ok');
				if (count > max) el.classList.add('is-over');
				else if (count > 0) el.classList.add('is-ok');
			}

			function updateCounts(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (!inputEl) return;

				var raw = inputEl.value;
				var charTotal = raw.length;
				var charNoSpace = raw.replace(/\s+/g, '').length;

				var wordMatches = raw.trim().match(/\S+/g);
				var wordCount = wordMatches ? wordMatches.length : 0;

				var sentenceMatches = raw
					.split(/[.!?]+(?=\s|$)/)
					.map(function(s) { return s.trim(); })
					.filter(Boolean);
				var sentenceCount = sentenceMatches.length;

				var paragraphMatches = raw
					.split(/\n\s*\n/)
					.map(function(p) { return p.trim(); })
					.filter(Boolean);
				var paragraphCount = paragraphMatches.length;

				var avgWps = sentenceCount > 0 ? (wordCount / sentenceCount).toFixed(1) : '0.0';
				var readWpm = wpmSelect ? (parseInt(wpmSelect.value, 10) || 225) : 225;

				if (wordsEl) wordsEl.textContent = wordCount.toLocaleString();
				if (charsEl) charsEl.textContent = charTotal.toLocaleString();
				if (charsNoSpaceEl) charsNoSpaceEl.textContent = charNoSpace.toLocaleString();
				if (sentencesEl) sentencesEl.textContent = sentenceCount.toLocaleString();
				if (paragraphsEl) paragraphsEl.textContent = paragraphCount.toLocaleString();
				if (avgWpsEl) avgWpsEl.textContent = avgWps;
				if (readTimeEl) readTimeEl.textContent = formatMinutes(wordCount, readWpm);
				if (speakTimeEl) speakTimeEl.textContent = formatMinutes(wordCount, 130);

				updateLimitRow(limTitleEl, charTotal, 60);
				updateLimitRow(limDescEl, charTotal, 160);
				updateLimitRow(limXEl, charTotal, 280);

				if (goalTargetInput && goalFill && goalPct) {
					var target = Math.max(1, parseInt(goalTargetInput.value, 10) || 300);
					var pct = Math.min(100, Math.round((wordCount / target) * 100));
					goalFill.style.width = pct + '%';
					goalFill.style.background = wordCount >= target ? '#10b981' : '#0284c7';
					goalPct.textContent = pct + '%';
				}

				if (kwListEl) {
					var tokens = raw.toLowerCase().match(/[a-z]{4,}/g) || [];
					var freq = {};
					tokens.forEach(function(tok) {
						if (!stopWords[tok]) {
							freq[tok] = (freq[tok] || 0) + 1;
						}
					});
					var sorted = Object.keys(freq)
						.map(function(k) { return { word: k, count: freq[k] }; })
						.sort(function(a, b) { return b.count - a.count; })
						.slice(0, 8);

					if (!sorted.length) {
						kwListEl.innerHTML = '<span class="dnth-wc-note">Type more words to see keyword density.</span>';
					} else {
						kwListEl.innerHTML = sorted.map(function(item) {
							var density = wordCount > 0 ? ((item.count / wordCount) * 100).toFixed(1) + '%' : '0%';
							return '<span class="dnth-wc-kw-chip">' + escapeHtml(item.word) + ' <span>' + item.count + ' (' + density + ')</span></span>';
						}).join('');
					}
				}

				saveLocalState();
			}

			loadLocalState();

			if (inputEl) {
				inputEl.addEventListener('input', function() { updateCounts(true); });
			}
			if (goalTargetInput) {
				goalTargetInput.addEventListener('input', function() { updateCounts(true); });
			}
			if (wpmSelect) {
				wpmSelect.addEventListener('change', function() { updateCounts(true); });
			}

			goalPresets.forEach(function(btn) {
				btn.addEventListener('click', function() {
					if (goalTargetInput) {
						goalTargetInput.value = btn.getAttribute('data-wgoal') || '300';
						updateCounts(true);
					}
				});
			});

			if (cleanSpacesBtn && inputEl) {
				cleanSpacesBtn.addEventListener('click', function() {
					inputEl.value = inputEl.value
						.replace(/[ \t]+/g, ' ')
						.replace(/\n{3,}/g, '\n\n')
						.trim();
					updateCounts(true);
				});
			}

			if (dlBtn && inputEl) {
				dlBtn.addEventListener('click', function() {
					var val = inputEl.value;
					if (!val) return;
					recordToolUsage();
					var blob = new Blob([val], { type: 'text/plain;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = 'draft-document.txt';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
				});
			}

			if (resetBtn && inputEl) {
				resetBtn.addEventListener('click', function() {
					inputEl.value = sampleText;
					updateCounts(true);
				});
			}

			if (clearBtn && inputEl) {
				clearBtn.addEventListener('click', function() {
					inputEl.value = '';
					updateCounts(false);
				});
			}

			if (copyBtn && inputEl) {
				copyBtn.addEventListener('click', function() {
					var val = inputEl.value;
					if (!val) return;
					recordToolUsage();

					var onCopied = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Text';
						}, 1500);
					};

					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(val).then(onCopied).catch(function() {
							inputEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							onCopied();
						});
					} else {
						inputEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						onCopied();
					}
				});
			}

			updateCounts(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();