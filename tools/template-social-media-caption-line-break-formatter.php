<?php
/**
 * Template Name: Tool - Social Media Caption & Line-Break Formatter
 * Description: Client-side social media caption formatter that cleans extra spaces and blank lines, formats spacing with invisible line-break spacers for social posts, tracks character/word counts and platform limits, and copies cleanly with mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Social Media Caption & Line-Break Formatter', 'devnahian' );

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
				'Cleans messy line breaks and repeated blank lines in social captions',
				'Supports Single Line Gap, Invisible Spacer, and Clean Paragraphs spacing modes',
				'Live character and word counter with platform limit indicators and one-click copy',
				'Zero server upload browser-only creator formatting utility',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'Why do social media captions sometimes lose spacing when pasted?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Copying from docs, notes apps, or editors with trailing spaces or extra blank lines can create awkward spacing or collapsed lines in social composers.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What is the difference between Single Line Gap, Invisible Spacer, and Clean Paragraphs?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Single Line Gap places a standard blank line between lines, Invisible Spacer adds a zero-width/braille spacer so social apps keep empty gaps intact, and Clean Paragraphs normalizes extra blank lines.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does this tool limit or cut off my caption text?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. It displays live character and word counts along with platform length indicators without silently deleting your text.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my social captions or drafts stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Formatting runs locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom creator utilities or WordPress development?',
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
		.dnth-smf-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-smf-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-smf-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-smf-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-smf-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-smf-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-smf-pill {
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
		.dnth-smf-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-smf-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Action Bar */
		.dnth-smf-bar {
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
		@media (max-width: 640px) {
			.dnth-smf-bar {
				padding: 12px;
				border-radius: 14px;
			}
		}
		.dnth-smf-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 720px) {
			.dnth-smf-modes {
				width: auto;
			}
		}
		.dnth-smf-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 15px;
			min-height: 40px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) {
			.dnth-smf-mode-btn {
				flex: 1 1 auto;
				text-align: center;
				padding: 8px 12px;
			}
		}
		.dnth-smf-mode-btn:hover,
		.dnth-smf-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-smf-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}
		.dnth-smf-counts {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			color: #334155;
		}
		.dnth-smf-chip {
			padding: 4px 10px;
			border-radius: 999px;
			background: #ffffff;
			border: 1px solid #cbd5e1;
		}
		.dnth-smf-chip.is-over {
			background: #fef2f2;
			border-color: #fecaca;
			color: #b91c1c;
		}

		/* Grid */
		.dnth-smf-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 22px;
			align-items: stretch;
		}
		@media (max-width: 900px) {
			.dnth-smf-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-smf-pane {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) {
			.dnth-smf-pane {
				padding: 15px;
				border-radius: 16px;
			}
		}
		.dnth-smf-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-smf-pane-head h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-smf-clear {
			padding: 7px 12px;
			min-height: 36px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #475569;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-smf-clear:hover {
			border-color: #0f172a;
			color: #0f172a;
		}
		.dnth-smf-copy {
			padding: 9px 15px;
			min-height: 40px;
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
		@media (max-width: 480px) {
			.dnth-smf-copy {
				width: 100%;
			}
		}
		.dnth-smf-copy:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-smf-copy.is-copied {
			background: #15803d;
		}
		.dnth-smf-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 265px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: inherit;
			font-size: 13.8px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) {
			.dnth-smf-textarea {
				min-height: 205px;
				padding: 13px;
				font-size: 13.5px;
			}
		}
		.dnth-smf-textarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-smf-textarea.is-out {
			border-color: #1e293b;
			background: #0f172a;
			color: #f8fafc;
		}
		.dnth-smf-textarea.is-out:focus {
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}

		/* SEO & FAQ */
		.dnth-smf-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-smf-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-smf-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-smf-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-smf-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-smf-seo-card p,
		.dnth-smf-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-smf-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-smf-seo-card ol,
		.dnth-smf-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-smf-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-sfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-sfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-sfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-sfaq-item summary {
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
		@media (max-width: 600px) {
			.dnth-sfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-sfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-sfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-sfaq-q-icon {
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
		.dnth-sfaq-item[open] .dnth-sfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-sfaq-chevron {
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
		.dnth-sfaq-item[open] .dnth-sfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-sfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-sfaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-sfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-sfaq-cta-box {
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
		.dnth-sfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-sfaq-cta-btn {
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
		.dnth-sfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Clean messy line breaks, normalize spacing, and check caption length for social posts locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-smf-wrap">
		<div class="dnth-container">
			<div class="dnth-smf-card">
				<div class="dnth-smf-topbar">
					<div class="dnth-smf-pills">
						<span class="dnth-smf-pill"><?php esc_html_e( 'Caption Formatter Pro', 'devnahian' ); ?></span>
						<span class="dnth-smf-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-smf-note"><?php esc_html_e( 'Fixes stray blank lines & trailing spaces', 'devnahian' ); ?></span>
				</div>

				<!-- Toolbar -->
				<div class="dnth-smf-bar">
					<div class="dnth-smf-modes" role="group" aria-label="<?php esc_attr_e( 'Line spacing style', 'devnahian' ); ?>">
						<button type="button" class="dnth-smf-mode-btn is-active" data-smode="spaced"><?php esc_html_e( 'Single Line Gap', 'devnahian' ); ?></button>
						<button type="button" class="dnth-smf-mode-btn" data-smode="invisible"><?php esc_html_e( 'Invisible Spacer (IG/FB)', 'devnahian' ); ?></button>
						<button type="button" class="dnth-smf-mode-btn" data-smode="clean"><?php esc_html_e( 'Clean Paragraphs', 'devnahian' ); ?></button>
					</div>
					<div class="dnth-smf-counts">
						<span class="dnth-smf-chip" id="dnth-m-chars">0 chars</span>
						<span class="dnth-smf-chip" id="dnth-m-words">0 words</span>
						<span class="dnth-smf-chip" id="dnth-m-xlimit">X: 0/280</span>
					</div>
				</div>

				<!-- Workspace -->
				<div class="dnth-smf-grid">
					<div class="dnth-smf-pane">
						<div class="dnth-smf-pane-head">
							<h2><?php esc_html_e( 'Raw Caption', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-smf-clear" id="dnth-m-clear-btn"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
						</div>
						<textarea id="dnth-m-input" class="dnth-smf-textarea" aria-label="<?php esc_attr_e( 'Raw social caption text', 'devnahian' ); ?>"><?php echo esc_textarea( "Shipped a new free browser utility today.  \n\n\n\nNo signup, no file upload, and works right on your phone.\n\n\nWhich daily task would you love a quick tool for next?" ); ?></textarea>
					</div>

					<div class="dnth-smf-pane">
						<div class="dnth-smf-pane-head">
							<h2><?php esc_html_e( 'Formatted Caption', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-smf-copy" id="dnth-m-copy-btn">
								<span id="dnth-m-copy-label"><?php esc_html_e( 'Copy Caption', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-m-output" class="dnth-smf-textarea is-out" aria-label="<?php esc_attr_e( 'Formatted social caption text', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-smf-seo">
				<div class="dnth-smf-seo-grid">
					<div class="dnth-smf-seo-card">
						<h2><?php esc_html_e( 'How to Format Captions in Seconds', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste Your Raw Caption:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Drop your draft text from notes, documents, or chats into the left editor.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Pick a Spacing Mode:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose Single Line Gap, Invisible Spacer for Instagram/Facebook, or Clean Paragraphs.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Length & Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Review character and word counts at the top, then click Copy Caption.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-smf-seo-card">
						<h2><?php esc_html_e( 'Readable Caption Habits', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Break Up Long Walls of Text:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Short lines and clear pauses make posts easier to scan on mobile.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Avoid Excessive Blank Gaps:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Three or four empty lines in a row can feel disjointed when scrolling.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Platform Length:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Keep an eye on character count when posting to platforms with tighter limits.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-smf-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-sfaq-list" id="dnth-smf-faq">
						<details class="dnth-sfaq-item" open>
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="21" y1="10" x2="3" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="21" y1="18" x2="3" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'Why do social media captions sometimes lose spacing when pasted?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'Trailing spaces and extra blank lines from editors or notes apps can cause awkward spacing when pasted.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'What is the difference between Single Line Gap, Invisible Spacer, and Clean Paragraphs?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'Single Line Gap puts one blank line between non-empty lines, Invisible Spacer adds a clean spacer character so mobile apps preserve empty gaps, and Clean Paragraphs collapses extra blank lines into single breaks.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Does this tool limit or cut off my caption text?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'No. It reports character and word counts so you can see length without silently trimming your words.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my social captions or drafts stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'No. Formatting runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-sfaq-item">
							<summary>
								<span class="dnth-sfaq-q-left">
									<span class="dnth-sfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom creator utilities or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-sfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-sfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, content workflows, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-sfaq-cta-box">
									<span class="dnth-sfaq-cta-text"><?php esc_html_e( 'Need custom creator tools or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-sfaq-cta-btn">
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
			var modeBtns = document.querySelectorAll('.dnth-smf-mode-btn');
			var inEl = document.getElementById('dnth-m-input');
			var outEl = document.getElementById('dnth-m-output');
			var charsEl = document.getElementById('dnth-m-chars');
			var wordsEl = document.getElementById('dnth-m-words');
			var xlimitEl = document.getElementById('dnth-m-xlimit');
			var clearBtn = document.getElementById('dnth-m-clear-btn');
			var copyBtn = document.getElementById('dnth-m-copy-btn');
			var copyLabel = document.getElementById('dnth-m-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-smf-faq details.dnth-sfaq-item');

			var mode = 'spaced';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function refreshCounts(text) {
				var cCount = text.length;
				var wMatch = text.trim().match(/\S+/g);
				var wCount = wMatch ? wMatch.length : 0;

				if (charsEl) charsEl.textContent = cCount + (cCount === 1 ? ' char' : ' chars');
				if (wordsEl) wordsEl.textContent = wCount + (wCount === 1 ? ' word' : ' words');
				if (xlimitEl) {
					xlimitEl.textContent = 'X: ' + cCount + '/280';
					if (cCount > 280) xlimitEl.classList.add('is-over');
					else xlimitEl.classList.remove('is-over');
				}
			}

			function formatCaption() {
				if (!inEl || !outEl) return;
				var raw = inEl.value || '';
				var lines = raw.split(/\r?\n/).map(function(l) {
					return l.replace(/[ \t]+/g, ' ').trim();
				});

				var formatted = '';
				if (mode === 'spaced') {
					var nonEmpty = lines.filter(function(l) { return l.length > 0; });
					formatted = nonEmpty.join('\n\n');
				} else if (mode === 'invisible') {
					var nonEmptyInv = lines.filter(function(l) { return l.length > 0; });
					formatted = nonEmptyInv.join('\n\u2800\n');
				} else {
					var outLines = [];
					var prevBlank = false;
					lines.forEach(function(l) {
						if (!l.length) {
							if (!prevBlank && outLines.length > 0) {
								outLines.push('');
								prevBlank = true;
							}
						} else {
							outLines.push(l);
							prevBlank = false;
						}
					});
					formatted = outLines.join('\n').trim();
				}

				outEl.value = formatted;
				refreshCounts(formatted);
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-smode') || 'spaced';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					formatCaption();
				});
			});

			if (inEl) inEl.addEventListener('input', formatCaption);
			if (outEl) {
				outEl.addEventListener('input', function() {
					refreshCounts(outEl.value || '');
				});
			}

			if (clearBtn && inEl) {
				clearBtn.addEventListener('click', function() {
					inEl.value = '';
					formatCaption();
					inEl.focus();
				});
			}

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Caption';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(outEl.value).then(done).catch(function() {
							outEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						outEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			formatCaption();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();