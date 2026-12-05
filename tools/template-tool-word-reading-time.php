<?php
/**
 * Template Name: Tool - Word, Character & Reading Time Counter
 * Description: Client-side word counter, character counter, reading and speaking time estimator, and keyword frequency checker with 5-item single-open FAQ, contact CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Word, Character & Reading Time Counter', 'devnahian' );
$page_permalink  = get_permalink( $current_page_id );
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

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'UtilitiesApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Real-time word, character, sentence, and paragraph counter',
				'Estimated reading time and speaking time calculator',
				'Top keyword frequency breakdown and space cleanup',
				'Zero server upload browser-only writing utility',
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
						'text'  => 'Reading time is estimated from your total word count using an average reading speed of about 225 words per minute, rounded up to at least 1 minute for non-empty text.',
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
						'text'  => 'No. Every count and keyword calculation runs locally inside your browser.',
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
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-wc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 22px;
			padding: 28px;
			box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
		}
		.dnth-wc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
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
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #eff6ff;
			border: 1px solid #bfdbfe;
			color: #1d4ed8;
		}
		.dnth-wc-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-wc-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Primary Stats Grid */
		.dnth-wc-stats {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 14px;
			margin-bottom: 22px;
		}
		@media (max-width: 860px) {
			.dnth-wc-stats {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
		}
		.dnth-wc-stat-box {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 16px 18px;
		}
		.dnth-wc-stat-label {
			display: block;
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.4px;
			color: #64748b;
			margin-bottom: 6px;
		}
		.dnth-wc-stat-val {
			display: block;
			font-size: 26px;
			font-weight: 800;
			color: #0f172a;
			line-height: 1.1;
		}

		/* Editor + Side Breakdown */
		.dnth-wc-grid {
			display: grid;
			grid-template-columns: 1.35fr 0.85fr;
			gap: 22px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-wc-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-wc-editor-pane {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-wc-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-wc-pane-head h2 {
			margin: 0;
			font-size: 1.04rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wc-btns {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wc-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 12px;
			border-radius: 8px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-wc-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-wc-btn.is-dark {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-wc-btn.is-dark:hover {
			background: #0284c7;
			border-color: #0284c7;
		}
		.dnth-wc-textarea {
			width: 100%;
			min-height: 300px;
			padding: 15px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13.8px;
			line-height: 1.65;
			font-family: inherit;
			resize: vertical;
		}
		.dnth-wc-textarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		/* Details & Top Words Panel */
		.dnth-wc-side {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 16px;
		}
		.dnth-wc-side h2 {
			margin: 0;
			font-size: 1.04rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wc-rows {
			display: flex;
			flex-direction: column;
			gap: 9px;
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
			font-size: 13px;
			padding: 4px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-wc-row:last-child {
			border-bottom: none;
		}
		.dnth-wc-row span {
			color: #475569;
			font-weight: 600;
		}
		.dnth-wc-row strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-wc-keywords {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
		}
		.dnth-wc-keywords-title {
			font-size: 12px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.4px;
			color: #64748b;
			margin-bottom: 10px;
		}
		.dnth-wc-kw-list {
			display: flex;
			flex-wrap: wrap;
			gap: 7px;
		}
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
		.dnth-wc-kw-chip span {
			color: #0284c7;
			font-family: monospace;
		}

		/* SEO Content & FAQ */
		.dnth-wc-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-wc-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-wc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-wc-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wc-seo-card p,
		.dnth-wc-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-wc-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-wc-seo-card ol,
		.dnth-wc-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-wc-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-wfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-wfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-wfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-wfaq-item summary {
			list-style: none;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			padding: 15px 18px;
			font-size: 14.5px;
			font-weight: 800;
			color: #0f172a;
			cursor: pointer;
			user-select: none;
		}
		.dnth-wfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-wfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-wfaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #eff6ff;
			color: #1d4ed8;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-wfaq-item[open] .dnth-wfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-wfaq-chevron {
			width: 28px;
			height: 28px;
			border-radius: 8px;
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
		.dnth-wfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-wfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-wfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-wfaq-cta-box {
			margin-top: 14px;
			padding: 15px 18px;
			border-radius: 12px;
			background: linear-gradient(135deg, #f0f9ff 0%, #eff6ff 100%);
			border: 1px solid #bae6fd;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
		}
		.dnth-wfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-wfaq-cta-btn {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			padding: 9px 16px;
			border-radius: 10px;
			background: #0284c7;
			color: #ffffff;
			font-size: 13px;
			font-weight: 700;
			text-decoration: none;
			transition: background 0.16s ease, transform 0.16s ease;
		}
		.dnth-wfaq-cta-btn:hover {
			background: #0369a1;
			color: #ffffff;
			transform: translateY(-1px);
		}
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
			<p><?php esc_html_e( 'Count words, characters, sentences, paragraphs, and reading or speaking time live inside your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-wc-wrap">
		<div class="dnth-container">
			<div class="dnth-wc-card">
				<div class="dnth-wc-topbar">
					<div class="dnth-wc-pills">
						<span class="dnth-wc-pill"><?php esc_html_e( 'Text & Time Analyzer', 'devnahian' ); ?></span>
						<span class="dnth-wc-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-wc-note"><?php esc_html_e( '225 WPM reading pace • 130 WPM speaking pace', 'devnahian' ); ?></span>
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

				<!-- Editor + Detailed Breakdown -->
				<div class="dnth-wc-grid">
					<div class="dnth-wc-editor-pane">
						<div class="dnth-wc-pane-head">
							<h2><?php esc_html_e( 'Your Text', 'devnahian' ); ?></h2>
							<div class="dnth-wc-btns">
								<button type="button" class="dnth-wc-btn" id="dnth-wc-clean-spaces"><?php esc_html_e( 'Trim Spaces', 'devnahian' ); ?></button>
								<button type="button" class="dnth-wc-btn" id="dnth-wc-reset"><?php esc_html_e( 'Reset Sample', 'devnahian' ); ?></button>
								<button type="button" class="dnth-wc-btn" id="dnth-wc-clear"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
								<button type="button" class="dnth-wc-btn is-dark" id="dnth-wc-copy">
									<span id="dnth-wc-copy-label"><?php esc_html_e( 'Copy Text', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
						<textarea id="dnth-wc-input" class="dnth-wc-textarea" aria-label="<?php esc_attr_e( 'Text input for word and character counting', 'devnahian' ); ?>">Fast client-side tools help creators, writers, and developers work without waiting on slow server uploads. Keep paragraphs focused, check reading length before publishing, and edit with clarity.</textarea>
					</div>

					<div class="dnth-wc-side">
						<h2><?php esc_html_e( 'Detailed Breakdown', 'devnahian' ); ?></h2>
						<div class="dnth-wc-rows">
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
						</div>

						<div class="dnth-wc-keywords">
							<div class="dnth-wc-keywords-title"><?php esc_html_e( 'Frequent Words (4+ letters)', 'devnahian' ); ?></div>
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
							<li><strong><?php esc_html_e( 'Review Counts & Pacing:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check word count, character length, sentence count, and estimated reading or speaking duration.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Trim Spaces & Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Clean extra whitespace if needed and copy your text directly.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'It estimates reading time from your word count at roughly 225 words per minute, showing 1 min for short non-empty drafts.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'No. All counting and word-frequency analysis run locally inside your browser.', 'devnahian' ); ?></p>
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
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-faq-cta-btn">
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
			var inputEl = document.getElementById('dnth-wc-input');
			var wordsEl = document.getElementById('dnth-wc-words');
			var charsEl = document.getElementById('dnth-wc-chars');
			var charsNoSpaceEl = document.getElementById('dnth-wc-chars-no-space');
			var sentencesEl = document.getElementById('dnth-wc-sentences');
			var paragraphsEl = document.getElementById('dnth-wc-paragraphs');
			var avgWpsEl = document.getElementById('dnth-wc-avg-wps');
			var readTimeEl = document.getElementById('dnth-wc-read-time');
			var speakTimeEl = document.getElementById('dnth-wc-speak-time');
			var kwListEl = document.getElementById('dnth-wc-kw-list');

			var cleanSpacesBtn = document.getElementById('dnth-wc-clean-spaces');
			var resetBtn = document.getElementById('dnth-wc-reset');
			var clearBtn = document.getElementById('dnth-wc-clear');
			var copyBtn = document.getElementById('dnth-wc-copy');
			var copyLabel = document.getElementById('dnth-wc-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-wc-faq details.dnth-wfaq-item');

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

			var sampleText = 'Fast client-side tools help creators, writers, and developers work without waiting on slow server uploads. Keep paragraphs focused, check reading length before publishing, and edit with clarity.';

			function formatMinutes(words, wpm) {
				if (!words) return '0 min';
				var mins = Math.max(1, Math.ceil(words / wpm));
				return mins + (mins === 1 ? ' min' : ' mins');
			}

			function escapeHtml(str) {
				return String(str || '')
					.replace(/&/g, '&amp;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;');
			}

			function updateCounts() {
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

				if (wordsEl) wordsEl.textContent = wordCount.toLocaleString();
				if (charsEl) charsEl.textContent = charTotal.toLocaleString();
				if (charsNoSpaceEl) charsNoSpaceEl.textContent = charNoSpace.toLocaleString();
				if (sentencesEl) sentencesEl.textContent = sentenceCount.toLocaleString();
				if (paragraphsEl) paragraphsEl.textContent = paragraphCount.toLocaleString();
				if (avgWpsEl) avgWpsEl.textContent = avgWps;
				if (readTimeEl) readTimeEl.textContent = formatMinutes(wordCount, 225);
				if (speakTimeEl) speakTimeEl.textContent = formatMinutes(wordCount, 130);

				if (kwListEl) {
					var tokens = raw.toLowerCase().match(/[a-z]{4,}/g) || [];
					var freq = {};
					tokens.forEach(function(tok) {
						freq[tok] = (freq[tok] || 0) + 1;
					});
					var sorted = Object.keys(freq)
						.map(function(k) { return { word: k, count: freq[k] }; })
						.sort(function(a, b) { return b.count - a.count; })
						.slice(0, 8);

					if (!sorted.length) {
						kwListEl.innerHTML = '<span class="dnth-wc-note">Add 4+ letter words to see frequency.</span>';
					} else {
						kwListEl.innerHTML = sorted.map(function(item) {
							return '<span class="dnth-wc-kw-chip">' + escapeHtml(item.word) + ' <span>' + item.count + '</span></span>';
						}).join('');
					}
				}
			}

			if (inputEl) {
				inputEl.addEventListener('input', updateCounts);
			}

			if (cleanSpacesBtn && inputEl) {
				cleanSpacesBtn.addEventListener('click', function() {
					inputEl.value = inputEl.value
						.replace(/[ \t]+/g, ' ')
						.replace(/\n{3,}/g, '\n\n')
						.trim();
					updateCounts();
				});
			}

			if (resetBtn && inputEl) {
				resetBtn.addEventListener('click', function() {
					inputEl.value = sampleText;
					updateCounts();
				});
			}

			if (clearBtn && inputEl) {
				clearBtn.addEventListener('click', function() {
					inputEl.value = '';
					updateCounts();
				});
			}

			if (copyBtn && inputEl) {
				copyBtn.addEventListener('click', function() {
					var val = inputEl.value;
					if (!val) return;
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(val).then(function() {
							if (copyLabel) copyLabel.textContent = 'Copied!';
							setTimeout(function() {
								if (copyLabel) copyLabel.textContent = 'Copy Text';
							}, 1500);
						});
					} else {
						inputEl.select();
						document.execCommand('copy');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							if (copyLabel) copyLabel.textContent = 'Copy Text';
						}, 1500);
					}
				});
			}

			updateCounts();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();