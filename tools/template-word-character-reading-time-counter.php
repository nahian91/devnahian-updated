<?php
/**
 * Template Name: Tool - Word, Character & Reading Time Counter
 * Description: Client-side word, character, sentence, paragraph, reading time, and speaking time counter with one-click summary copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_wcr_slug   = 'word_char_reading_time_cnt';
$dnth_wcr_option = 'dnth_tool_usage_' . $dnth_wcr_slug;
$dnth_wcr_base   = 4490;

if ( false === get_option( $dnth_wcr_option ) ) {
	add_option( $dnth_wcr_option, $dnth_wcr_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_wcr_usage'] ) && '1' === $_POST['dnth_bump_wcr_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_wcr_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_wcr_option, $dnth_wcr_base );
		if ( $current < $dnth_wcr_base ) {
			$current = $dnth_wcr_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_wcr_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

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
$server_wcr_count = max( $dnth_wcr_base, (int) get_option( $dnth_wcr_option, $dnth_wcr_base ) );
$wcr_usage_nonce  = wp_create_nonce( 'dnth_wcr_usage_nonce' );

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
				'Counts words, characters with/without spaces, sentences, and paragraphs live',
				'Estimates reading time (~200 WPM) and speaking time (~130 WPM)',
				'One-click stats summary copy with zero server upload',
				'Browser-only writing and editing counter',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How are reading time and speaking time estimated?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Reading time is estimated at roughly 200 words per minute and speaking time at roughly 130 words per minute, rounded up to at least 1 minute when words are present.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why check both characters with spaces and without spaces?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Some platforms or forms count every space toward character limits, while word or letter exercises sometimes inspect characters excluding spaces.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does the tool count sentences and paragraphs?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Sentences are split on punctuation endings (. ! ?), and paragraphs are counted from non-empty text blocks separated by line breaks.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is my draft text stored or sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Counting runs locally inside your browser; only an anonymous usage counter increments when you copy the summary.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom web tools or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, content workflows, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-wcr-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-wcr-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-wcr-card {
				padding: 18px;
			}
		}
		.dnth-wcr-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-wcr-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wcr-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
		}
		.dnth-wcr-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-wcr-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-wcr-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-wcr-grid {
			display: grid;
			grid-template-columns: 1.15fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-wcr-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-wcr-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-wcr-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wcr-textarea {
			width: 100%;
			min-height: 290px;
			padding: 14px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: inherit;
			font-size: 13.5px;
			line-height: 1.65;
			resize: vertical;
		}
		.dnth-wcr-textarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-wcr-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-wcr-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-wcr-copy:hover {
			background: #0284c7;
		}
		.dnth-wcr-copy.is-copied {
			background: #15803d;
		}
		.dnth-wcr-stats-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}
		@media (max-width: 500px) {
			.dnth-wcr-stats-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-wcr-stat-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 12px 14px;
			display: flex;
			flex-direction: column;
			gap: 4px;
		}
		.dnth-wcr-stat-card span {
			font-size: 11.5px;
			font-weight: 700;
			color: #64748b;
		}
		.dnth-wcr-stat-card strong {
			font-size: 1.15rem;
			font-weight: 900;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* SEO & FAQ */
		.dnth-wcr-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-wcr-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-wcr-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-wcr-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wcr-seo-card p,
		.dnth-wcr-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-wcr-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-wcr-seo-card ol,
		.dnth-wcr-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-wcr-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-wcfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-wcfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-wcfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-wcfaq-item summary {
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
		.dnth-wcfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-wcfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-wcfaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #f0f9ff;
			color: #0369a1;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-wcfaq-item[open] .dnth-wcfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-wcfaq-chevron {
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
		.dnth-wcfaq-item[open] .dnth-wcfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-wcfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-wcfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-wcfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-wcfaq-cta-box {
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
		.dnth-wcfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-wcfaq-cta-btn {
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
		.dnth-wcfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Count words, characters, sentences, paragraphs, and reading or speaking time locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-wcr-wrap">
		<div class="dnth-container">
			<div class="dnth-wcr-card">
				<div class="dnth-wcr-topbar">
					<div class="dnth-wcr-pills">
						<span class="dnth-wcr-pill"><?php esc_html_e( 'Word & Read Counter', 'devnahian' ); ?></span>
						<span class="dnth-wcr-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-wcr-pill is-green" title="<?php esc_attr_e( 'Total text summaries copied', 'devnahian' ); ?>">
							<span class="dnth-wcr-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-wcr-usage-num"><?php echo esc_html( number_format_i18n( $server_wcr_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-wcr-note"><?php esc_html_e( 'Words, chars, sentences & read time', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-wcr-grid">
					<div class="dnth-wcr-panel">
						<h2><?php esc_html_e( 'Your Text', 'devnahian' ); ?></h2>
						<textarea id="dnth-c-text" class="dnth-wcr-textarea" aria-label="<?php esc_attr_e( 'Text to count words and reading time', 'devnahian' ); ?>"><?php echo esc_textarea( "Good writing respects the reader's time. Clear structure and plain language make articles, scripts, and product pages much easier to follow.\n\nPaste or type any draft here to see word count, character counts, sentence and paragraph counts, and estimated reading or speaking time right away." ); ?></textarea>
					</div>

					<div class="dnth-wcr-panel">
						<div class="dnth-wcr-out-head">
							<h2><?php esc_html_e( 'Text Metrics', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-wcr-copy" id="dnth-c-copy-btn">
								<span id="dnth-c-copy-label"><?php esc_html_e( 'Copy Stats', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-wcr-stats-grid">
							<div class="dnth-wcr-stat-card"><span><?php esc_html_e( 'Words', 'devnahian' ); ?></span><strong id="dnth-c-words">0</strong></div>
							<div class="dnth-wcr-stat-card"><span><?php esc_html_e( 'Characters (w/ spaces)', 'devnahian' ); ?></span><strong id="dnth-c-chars">0</strong></div>
							<div class="dnth-wcr-stat-card"><span><?php esc_html_e( 'Characters (no spaces)', 'devnahian' ); ?></span><strong id="dnth-c-nospace">0</strong></div>
							<div class="dnth-wcr-stat-card"><span><?php esc_html_e( 'Sentences', 'devnahian' ); ?></span><strong id="dnth-c-sents">0</strong></div>
							<div class="dnth-wcr-stat-card"><span><?php esc_html_e( 'Paragraphs', 'devnahian' ); ?></span><strong id="dnth-c-paras">0</strong></div>
							<div class="dnth-wcr-stat-card"><span><?php esc_html_e( 'Read / Speak Time', 'devnahian' ); ?></span><strong id="dnth-c-times">0m / 0m</strong></div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-wcr-seo">
				<div class="dnth-wcr-seo-grid">
					<div class="dnth-wcr-seo-card">
						<h2><?php esc_html_e( 'How to Check Word Count & Reading Time', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste or Type Your Draft:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Add your article, email, script, or caption into the text box on the left.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Review Live Counts & Pace:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check words, characters, sentences, paragraphs, and estimated reading or speaking minutes.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy Stats Summary:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Copy Stats to share a quick breakdown with editors or teammates.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-wcr-seo-card">
						<h2><?php esc_html_e( 'Editing & Pacing Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Balance Sentence Length:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Mixing shorter sentences with longer ones keeps prose natural and easy to read.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Break Up Long Paragraphs:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Shorter paragraphs are especially helpful on screens and mobile devices.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Time Scripts Out Loud:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Speaking pace varies by person and topic, so test a spoken read-through for tight time slots.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-wcr-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-wcfaq-list" id="dnth-wcr-faq">
						<details class="dnth-wcfaq-item" open>
							<summary>
								<span class="dnth-wcfaq-q-left">
									<span class="dnth-wcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
									</span>
									<span><?php esc_html_e( 'How are reading time and speaking time estimated?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wcfaq-answer">
								<p><?php esc_html_e( 'Reading time uses ~200 words per minute and speaking time uses ~130 words per minute.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wcfaq-item">
							<summary>
								<span class="dnth-wcfaq-q-left">
									<span class="dnth-wcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="21" y1="10" x2="3" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/></svg>
									</span>
									<span><?php esc_html_e( 'Why check both characters with spaces and without spaces?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wcfaq-answer">
								<p><?php esc_html_e( 'Some limits count spaces as characters while other checks count non-whitespace characters.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wcfaq-item">
							<summary>
								<span class="dnth-wcfaq-q-left">
									<span class="dnth-wcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the tool count sentences and paragraphs?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wcfaq-answer">
								<p><?php esc_html_e( 'Sentences are counted from sentence-ending punctuation (. ! ?), and paragraphs from non-empty text blocks.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wcfaq-item">
							<summary>
								<span class="dnth-wcfaq-q-left">
									<span class="dnth-wcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Is my draft text stored or sent to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wcfaq-answer">
								<p><?php esc_html_e( 'No. Counting runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wcfaq-item">
							<summary>
								<span class="dnth-wcfaq-q-left">
									<span class="dnth-wcfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom web tools or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wcfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wcfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, content workflows, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-wcfaq-cta-box">
									<span class="dnth-wcfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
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
			var textEl = document.getElementById('dnth-c-text');
			var wordsEl = document.getElementById('dnth-c-words');
			var charsEl = document.getElementById('dnth-c-chars');
			var nospaceEl = document.getElementById('dnth-c-nospace');
			var sentsEl = document.getElementById('dnth-c-sents');
			var parasEl = document.getElementById('dnth-c-paras');
			var timesEl = document.getElementById('dnth-c-times');

			var copyBtn = document.getElementById('dnth-c-copy-btn');
			var copyLabel = document.getElementById('dnth-c-copy-label');
			var usageNumEl = document.getElementById('dnth-wcr-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-wcr-faq details.dnth-wcfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $wcr_usage_nonce ); ?>;
			var statsStr = '';

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_wcr_usage', '1');
				fd.append('nonce', trackNonce);
				fd.append('added', '1');
				fetch(trackUrl, {
					method: 'POST',
					credentials: 'same-origin',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					body: fd.toString()
				}).then(function(r) { return r.json(); }).then(function(d) {
					if (d && d.success && d.data && typeof d.data.total === 'number' && usageNumEl) {
						usageNumEl.textContent = d.data.total.toLocaleString() + '+';
					}
				}).catch(function() {});
			}

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function countTextStats() {
				var raw = textEl ? textEl.value : '';
				var wMatch = raw.trim().match(/\S+/g);
				var words = wMatch ? wMatch.length : 0;
				var chars = raw.length;
				var nospace = raw.replace(/\s+/g, '').length;

				var sMatch = raw.trim().match(/[^.!?]+[.!?]+(?=\s|$)/g);
				var sents = sMatch ? sMatch.length : (words > 0 ? 1 : 0);

				var pBlocks = raw.split(/\n\s*\n/).map(function(p) { return p.trim(); }).filter(Boolean);
				var paras = pBlocks.length;

				var readMins = words > 0 ? Math.max(1, Math.ceil(words / 200)) : 0;
				var speakMins = words > 0 ? Math.max(1, Math.ceil(words / 130)) : 0;
				var timesLabel = readMins + 'm read / ' + speakMins + 'm speak';

				if (wordsEl) wordsEl.textContent = words.toLocaleString();
				if (charsEl) charsEl.textContent = chars.toLocaleString();
				if (nospaceEl) nospaceEl.textContent = nospace.toLocaleString();
				if (sentsEl) sentsEl.textContent = sents.toLocaleString();
				if (parasEl) parasEl.textContent = paras.toLocaleString();
				if (timesEl) timesEl.textContent = timesLabel;

				statsStr = [
					'Words: ' + words,
					'Characters (with spaces): ' + chars,
					'Characters (no spaces): ' + nospace,
					'Sentences: ' + sents,
					'Paragraphs: ' + paras,
					'Read / Speak Time: ' + timesLabel
				].join('\n');
			}

			if (textEl) textEl.addEventListener('input', countTextStats);

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!statsStr) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Stats';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(statsStr).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			countTextStats();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();