<?php
/**
 * Template Name: Tool - YouTube Title, Hook & Description Checker
 * Description: Client-side YouTube title length and clarity checker, opening hook analyzer, and description length/summary auditor with one-click copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_yth_slug   = 'youtube_title_hook_checker';
$dnth_yth_option = 'dnth_tool_usage_' . $dnth_yth_slug;
$dnth_yth_base   = 3240;

if ( false === get_option( $dnth_yth_option ) ) {
	add_option( $dnth_yth_option, $dnth_yth_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_yth_usage'] ) && '1' === $_POST['dnth_bump_yth_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_yth_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_yth_option, $dnth_yth_base );
		if ( $current < $dnth_yth_base ) {
			$current = $dnth_yth_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_yth_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'YouTube Title, Hook & Description Checker', 'devnahian' );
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
$server_yth_count = max( $dnth_yth_base, (int) get_option( $dnth_yth_option, $dnth_yth_base ) );
$yth_usage_nonce  = wp_create_nonce( 'dnth_yth_usage_nonce' );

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
				'Checks YouTube title character count and mobile truncation risk',
				'Evaluates opening hook clarity and early description summary',
				'Tracks total description length against YouTube limits with feedback',
				'One-click copy and zero server upload browser-only creator utility',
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
						'text'  => 'A strong opening hook states the problem, promise, or scenario plainly within the first one or two sentences.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my video titles, hooks, or descriptions sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All text checks run locally in your browser; only an anonymous usage counter increments when you copy.',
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
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-yth-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-yth-card {
				padding: 18px;
			}
		}
		.dnth-yth-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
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
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #fef2f2;
			border: 1px solid #fecaca;
			color: #b91c1c;
		}
		.dnth-yth-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-yth-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-yth-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-yth-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-yth-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-yth-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-yth-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-yth-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 12px 14px;
		}
		.dnth-yth-field-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-yth-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-yth-cnt {
			font-size: 12px;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			color: #0369a1;
		}
		.dnth-yth-input,
		.dnth-yth-textarea {
			width: 100%;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
		}
		.dnth-yth-input {
			height: 38px;
			padding: 0 11px;
		}
		.dnth-yth-textarea {
			min-height: 110px;
			padding: 10px 11px;
			line-height: 1.55;
			resize: vertical;
			font-family: inherit;
		}
		.dnth-yth-input:focus,
		.dnth-yth-textarea:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-yth-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-yth-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-yth-copy:hover {
			background: #0284c7;
		}
		.dnth-yth-copy.is-copied {
			background: #15803d;
		}
		.dnth-yth-checks-list {
			margin: 0;
			padding-left: 18px;
			display: flex;
			flex-direction: column;
			gap: 8px;
			font-size: 13px;
			line-height: 1.55;
			color: #334155;
		}
		.dnth-yth-preview-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.dnth-yth-prev-title {
			font-size: 15px;
			font-weight: 800;
			color: #0f172a;
			line-height: 1.4;
		}
		.dnth-yth-prev-sub {
			font-size: 12.5px;
			color: #475569;
			line-height: 1.5;
		}

		/* SEO & FAQ */
		.dnth-yth-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-yth-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-yth-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-yth-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-yth-seo-card p,
		.dnth-yth-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-yth-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-yth-seo-card ol,
		.dnth-yth-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-yth-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-ytfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-ytfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-ytfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-ytfaq-item summary {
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
		.dnth-ytfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-ytfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-ytfaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #fef2f2;
			color: #b91c1c;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-ytfaq-item[open] .dnth-ytfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-ytfaq-chevron {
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
		.dnth-ytfaq-item[open] .dnth-ytfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-ytfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-ytfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-ytfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-ytfaq-cta-box {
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
		.dnth-ytfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-ytfaq-cta-btn {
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
		.dnth-ytfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Check YouTube title length, opening hook clarity, and description length locally in your browser without code.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-yth-wrap">
		<div class="dnth-container">
			<div class="dnth-yth-card">
				<div class="dnth-yth-topbar">
					<div class="dnth-yth-pills">
						<span class="dnth-yth-pill"><?php esc_html_e( 'YouTube Copy Checker', 'devnahian' ); ?></span>
						<span class="dnth-yth-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-yth-pill is-green" title="<?php esc_attr_e( 'Total YouTube copy checks copied', 'devnahian' ); ?>">
							<span class="dnth-yth-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-yth-usage-num"><?php echo esc_html( number_format_i18n( $server_yth_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-yth-note"><?php esc_html_e( 'Title, hook & description readiness check', 'devnahian' ); ?></span>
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
								<span class="dnth-yth-cnt" id="dnth-y-hcnt">0 words</span>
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
							<button type="button" class="dnth-yth-copy" id="dnth-y-copy-btn">
								<span id="dnth-y-copy-label"><?php esc_html_e( 'Copy Package', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-yth-preview-card">
							<div class="dnth-yth-prev-title" id="dnth-y-prev-title"></div>
							<div class="dnth-yth-prev-sub" id="dnth-y-prev-lead"></div>
						</div>

						<ul class="dnth-yth-checks-list" id="dnth-y-feedback"></ul>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-yth-seo">
				<div class="dnth-yth-seo-grid">
					<div class="dnth-yth-seo-card">
						<h2><?php esc_html_e( 'How to Review Your Title, Hook & Description', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Your Draft Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Paste your working video title, opening hook lines, and description.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Length & Clarity Signals:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Review title length, hook word count, and description opening lines.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Refine & Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Tighten any wordy phrasing and click Copy Package to save your draft.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'A clear hook names the viewer situation or benefit directly without slow filler.', 'devnahian' ); ?></p>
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
			var titleEl = document.getElementById('dnth-y-title');
			var hookEl = document.getElementById('dnth-y-hook');
			var descEl = document.getElementById('dnth-y-desc');

			var tCntEl = document.getElementById('dnth-y-tcnt');
			var hCntEl = document.getElementById('dnth-y-hcnt');
			var dCntEl = document.getElementById('dnth-y-dcnt');

			var prevTitleEl = document.getElementById('dnth-y-prev-title');
			var prevLeadEl = document.getElementById('dnth-y-prev-lead');
			var feedbackEl = document.getElementById('dnth-y-feedback');
			var copyBtn = document.getElementById('dnth-y-copy-btn');
			var copyLabel = document.getElementById('dnth-y-copy-label');
			var usageNumEl = document.getElementById('dnth-yth-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-yth-faq details.dnth-ytfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $yth_usage_nonce ); ?>;
			var packageText = '';

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_yth_usage', '1');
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

			function esc(s) {
				return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
			}

			function countWords(s) {
				var m = String(s || '').trim().match(/\S+/g);
				return m ? m.length : 0;
			}

			function checkYouTubeCopy() {
				var t = (titleEl ? titleEl.value : '').trim();
				var h = (hookEl ? hookEl.value : '').trim();
				var d = (descEl ? descEl.value : '').trim();

				var tLen = t.length;
				var hWords = countWords(h);
				var dLen = d.length;

				if (tCntEl) tCntEl.textContent = tLen + ' / 100';
				if (hCntEl) hCntEl.textContent = hWords + (hWords === 1 ? ' word' : ' words');
				if (dCntEl) dCntEl.textContent = dLen + ' / 5000';

				if (prevTitleEl) prevTitleEl.textContent = t || 'Your Video Title';
				var firstLine = d.split(/\r?\n/)[0] || 'Your opening description summary appears here.';
				if (prevLeadEl) prevLeadEl.textContent = firstLine;

				var notes = [];
				if (!tLen) {
					notes.push('Add a clear title describing what viewers will get.');
				} else if (tLen > 70) {
					notes.push('Title is ' + tLen + ' characters—consider trimming under 65–70 chars so it is less likely to clip.');
				} else if (tLen < 35) {
					notes.push('Title is short (' + tLen + ' chars)—make sure it still communicates clear topic context.');
				} else {
					notes.push('Title length (' + tLen + ' chars) sits in a practical range for readability.');
				}

				if (!hWords) {
					notes.push('Write an opening hook so viewers immediately understand why the video matters.');
				} else if (hWords > 65) {
					notes.push('Opening hook is ' + hWords + ' words—try tightening the first lines so it gets to the point faster.');
				} else {
					notes.push('Opening hook is ' + hWords + ' words—concise enough to state the core idea early.');
				}

				if (dLen < 80) {
					notes.push('Description is brief (' + dLen + ' chars)—add a short summary of key points covered.');
				} else {
					notes.push('Description includes ' + dLen + ' characters of context.');
				}

				if (feedbackEl) {
					feedbackEl.innerHTML = notes.map(function(n) { return '<li>' + esc(n) + '</li>'; }).join('');
				}

				packageText = [
					'Title: ' + (t || ''),
					'',
					'Opening Hook:',
					h || '',
					'',
					'Description:',
					d || ''
				].join('\n');
			}

			[titleEl, hookEl, descEl].forEach(function(el) {
				if (el) el.addEventListener('input', checkYouTubeCopy);
			});

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!packageText.trim()) return;
					bumpUsage();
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

			checkYouTubeCopy();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();