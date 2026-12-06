<?php
/**
 * Template Name: Tool - Cover Letter & Cold Outreach Email Builder
 * Description: Client-side cover letter and cold outreach email builder with mode switcher, live draft preview, one-click copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_cle_slug   = 'cover_letter_outreach_builder';
$dnth_cle_option = 'dnth_tool_usage_' . $dnth_cle_slug;
$dnth_cle_base   = 2910;

if ( false === get_option( $dnth_cle_option ) ) {
	add_option( $dnth_cle_option, $dnth_cle_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_cle_usage'] ) && '1' === $_POST['dnth_bump_cle_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_cle_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_cle_option, $dnth_cle_base );
		if ( $current < $dnth_cle_base ) {
			$current = $dnth_cle_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_cle_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Cover Letter & Cold Outreach Email Builder', 'devnahian' );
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
$server_cle_count = max( $dnth_cle_base, (int) get_option( $dnth_cle_option, $dnth_cle_base ) );
$cle_usage_nonce  = wp_create_nonce( 'dnth_cle_usage_nonce' );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Generates tailored job application cover letters and cold outreach emails',
				'Supports custom recipient, role/offer, proof highlight, and call to action',
				'Editable live draft output with one-click copy',
				'Zero server upload browser-only writing utility',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How do I switch between a Cover Letter and a Cold Outreach Email?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Select Cover Letter or Cold Outreach Email in the mode bar at the top of the builder.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I edit the generated draft before sending it?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. The output box is directly editable so you can fine-tune tone, details, or sign-off before copying.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What makes a strong proof or value highlight?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Mention a concrete project, skill, or outcome relevant to the recipient instead of generic claims.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my names, emails, or draft messages stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Drafting runs locally inside your browser; only an anonymous usage counter increments when you copy.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom web tools or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, interactive utilities, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-cle-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-cle-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-cle-card {
				padding: 18px;
			}
		}
		.dnth-cle-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-cle-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-cle-pill {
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
		.dnth-cle-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-cle-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-cle-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode Bar */
		.dnth-cle-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px 18px;
			margin-bottom: 22px;
		}
		.dnth-cle-modes {
			display: inline-flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-cle-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 15px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-cle-mode-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-cle-mode-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Grid */
		.dnth-cle-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-cle-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-cle-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 13px;
		}
		.dnth-cle-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cle-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}
		@media (max-width: 560px) {
			.dnth-cle-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-cle-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 12px;
		}
		.dnth-cle-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cle-input,
		.dnth-cle-textarea {
			width: 100%;
			border-radius: 8px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 12.8px;
			font-weight: 600;
		}
		.dnth-cle-input {
			height: 35px;
			padding: 0 10px;
		}
		.dnth-cle-textarea {
			min-height: 76px;
			padding: 9px 10px;
			line-height: 1.5;
			resize: vertical;
			font-family: inherit;
		}
		.dnth-cle-input:focus,
		.dnth-cle-textarea:focus,
		.dnth-cle-out-area:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-cle-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-cle-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-cle-copy:hover {
			background: #0284c7;
		}
		.dnth-cle-copy.is-copied {
			background: #15803d;
		}
		.dnth-cle-out-area {
			width: 100%;
			min-height: 330px;
			padding: 14px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: inherit;
			font-size: 13.2px;
			line-height: 1.66;
			resize: vertical;
		}

		/* SEO & FAQ */
		.dnth-cle-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-cle-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-cle-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-cle-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cle-seo-card p,
		.dnth-cle-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-cle-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-cle-seo-card ol,
		.dnth-cle-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-cle-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-clfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-clfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-clfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-clfaq-item summary {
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
		.dnth-clfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-clfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-clfaq-q-icon {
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
		.dnth-clfaq-item[open] .dnth-clfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-clfaq-chevron {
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
		.dnth-clfaq-item[open] .dnth-clfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-clfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-clfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-clfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-clfaq-cta-box {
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
		.dnth-clfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-clfaq-cta-btn {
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
		.dnth-clfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Draft clear, tailored cover letters and cold outreach emails locally in your browser without code.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-cle-wrap">
		<div class="dnth-container">
			<div class="dnth-cle-card">
				<div class="dnth-cle-topbar">
					<div class="dnth-cle-pills">
						<span class="dnth-cle-pill"><?php esc_html_e( 'Outreach & Cover Letter', 'devnahian' ); ?></span>
						<span class="dnth-cle-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-cle-pill is-green" title="<?php esc_attr_e( 'Total drafts copied', 'devnahian' ); ?>">
							<span class="dnth-cle-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-cle-usage-num"><?php echo esc_html( number_format_i18n( $server_cle_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-cle-note"><?php esc_html_e( 'Cover letter & cold email templates', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-cle-bar">
					<div class="dnth-cle-modes" role="group" aria-label="<?php esc_attr_e( 'Message type', 'devnahian' ); ?>">
						<button type="button" class="dnth-cle-mode-btn is-active" data-cmode="cover">Cover Letter</button>
						<button type="button" class="dnth-cle-mode-btn" data-cmode="cold">Cold Outreach Email</button>
					</div>
					<span class="dnth-cle-note" id="dnth-l-mode-note"><?php esc_html_e( 'Job application cover letter draft', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-cle-grid">
					<div class="dnth-cle-panel">
						<h2><?php esc_html_e( 'Details & Context', 'devnahian' ); ?></h2>

						<div class="dnth-cle-row-2">
							<div class="dnth-cle-field">
								<label for="dnth-l-sender"><?php esc_html_e( 'Your Name', 'devnahian' ); ?></label>
								<input type="text" id="dnth-l-sender" class="dnth-cle-input" value="Nahian Rahman" />
							</div>
							<div class="dnth-cle-field">
								<label for="dnth-l-recipient"><?php esc_html_e( 'Recipient / Hiring Team', 'devnahian' ); ?></label>
								<input type="text" id="dnth-l-recipient" class="dnth-cle-input" value="Hiring Team" />
							</div>
						</div>

						<div class="dnth-cle-row-2">
							<div class="dnth-cle-field">
								<label for="dnth-l-company"><?php esc_html_e( 'Company / Brand', 'devnahian' ); ?></label>
								<input type="text" id="dnth-l-company" class="dnth-cle-input" value="Northstar Digital" />
							</div>
							<div class="dnth-cle-field">
								<label for="dnth-l-role"><?php esc_html_e( 'Role or Offer Focus', 'devnahian' ); ?></label>
								<input type="text" id="dnth-l-role" class="dnth-cle-input" value="Frontend & WordPress Developer" />
							</div>
						</div>

						<div class="dnth-cle-field">
							<label for="dnth-l-proof"><?php esc_html_e( 'Relevant Experience / Proof', 'devnahian' ); ?></label>
							<textarea id="dnth-l-proof" class="dnth-cle-textarea" aria-label="<?php esc_attr_e( 'Relevant experience or proof', 'devnahian' ); ?>">I build clean, fast, mobile-friendly websites and custom WordPress templates with attention to layout structure and performance.</textarea>
						</div>

						<div class="dnth-cle-field">
							<label for="dnth-l-cta"><?php esc_html_e( 'Closing / Next Step', 'devnahian' ); ?></label>
							<input type="text" id="dnth-l-cta" class="dnth-cle-input" value="Happy to share relevant work samples or hop on a brief call this week." />
						</div>
					</div>

					<div class="dnth-cle-panel">
						<div class="dnth-cle-out-head">
							<h2><?php esc_html_e( 'Draft Output (Editable)', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-cle-copy" id="dnth-l-copy-btn">
								<span id="dnth-l-copy-label"><?php esc_html_e( 'Copy Draft', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-l-output" class="dnth-cle-out-area" aria-label="<?php esc_attr_e( 'Generated cover letter or cold email draft', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-cle-seo">
				<div class="dnth-cle-seo-grid">
					<div class="dnth-cle-seo-card">
						<h2><?php esc_html_e( 'How to Draft a Cover Letter or Cold Email', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose Cover Letter or Cold Email:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pick the message style that fits whether you are applying for a role or reaching out directly.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Add Specific Context:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Fill in names, company, role or offer focus, relevant proof, and a clear next step.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Polish & Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Edit any line directly in the draft box, then click Copy Draft.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-cle-seo-card">
						<h2><?php esc_html_e( 'Effective Outreach Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Lead with Relevance, Not Fluff:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Show why your background fits their team or project early in the note.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Cold Emails Concise:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Short, scannable paragraphs are easier to read on busy inboxes and mobile screens.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Make the Next Step Easy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Ask for a small, clear action rather than a heavy commitment on the first touch.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-cle-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-clfaq-list" id="dnth-cle-faq">
						<details class="dnth-clfaq-item" open>
							<summary>
								<span class="dnth-clfaq-q-left">
									<span class="dnth-clfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I switch between a Cover Letter and a Cold Outreach Email?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-clfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-clfaq-answer">
								<p><?php esc_html_e( 'Click Cover Letter or Cold Outreach Email in the mode bar at the top.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-clfaq-item">
							<summary>
								<span class="dnth-clfaq-q-left">
									<span class="dnth-clfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I edit the generated draft before sending it?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-clfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-clfaq-answer">
								<p><?php esc_html_e( 'Yes. You can type or edit directly inside the Draft Output box before copying.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-clfaq-item">
							<summary>
								<span class="dnth-clfaq-q-left">
									<span class="dnth-clfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'What makes a strong proof or value highlight?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-clfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-clfaq-answer">
								<p><?php esc_html_e( 'Specific projects, relevant skills, or clear results tied to what the recipient cares about.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-clfaq-item">
							<summary>
								<span class="dnth-clfaq-q-left">
									<span class="dnth-clfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my names, emails, or draft messages stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-clfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-clfaq-answer">
								<p><?php esc_html_e( 'No. Drafting runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-clfaq-item">
							<summary>
								<span class="dnth-clfaq-q-left">
									<span class="dnth-clfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom web tools or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-clfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-clfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, interactive utilities, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-clfaq-cta-box">
									<span class="dnth-clfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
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
			var modeBtns = document.querySelectorAll('.dnth-cle-mode-btn');
			var modeNoteEl = document.getElementById('dnth-l-mode-note');
			var senderEl = document.getElementById('dnth-l-sender');
			var recipientEl = document.getElementById('dnth-l-recipient');
			var companyEl = document.getElementById('dnth-l-company');
			var roleEl = document.getElementById('dnth-l-role');
			var proofEl = document.getElementById('dnth-l-proof');
			var ctaEl = document.getElementById('dnth-l-cta');
			var outEl = document.getElementById('dnth-l-output');
			var copyBtn = document.getElementById('dnth-l-copy-btn');
			var copyLabel = document.getElementById('dnth-l-copy-label');
			var usageNumEl = document.getElementById('dnth-cle-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-cle-faq details.dnth-clfaq-item');

			var currentMode = 'cover';
			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $cle_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_cle_usage', '1');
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

			function buildDraft() {
				if (!outEl) return;
				var sender = (senderEl ? senderEl.value.trim() : '') || 'Your Name';
				var recipient = (recipientEl ? recipientEl.value.trim() : '') || 'Hiring Team';
				var company = (companyEl ? companyEl.value.trim() : '') || 'your team';
				var role = (roleEl ? roleEl.value.trim() : '') || 'this role';
				var proof = (proofEl ? proofEl.value.trim() : '') || 'I bring practical experience and reliable execution.';
				var cta = (ctaEl ? ctaEl.value.trim() : '') || 'I would welcome the chance to connect.';

				if (currentMode === 'cold') {
					if (modeNoteEl) modeNoteEl.textContent = 'Short cold outreach email draft';
					outEl.value = [
						'Subject: Quick idea for ' + company + ' (' + role + ')',
						'',
						'Hi ' + recipient + ',',
						'',
						'I have been following ' + company + ' and wanted to reach out regarding ' + role + '.',
						'',
						proof,
						'',
						cta,
						'',
						'Best regards,',
						sender
					].join('\n');
				} else {
					if (modeNoteEl) modeNoteEl.textContent = 'Job application cover letter draft';
					outEl.value = [
						'Dear ' + recipient + ',',
						'',
						'I am writing to express my interest in the ' + role + ' opportunity at ' + company + '.',
						'',
						proof + ' I enjoy working thoughtfully, communicating clearly, and delivering dependable results that support team goals.',
						'',
						cta,
						'',
						'Sincerely,',
						sender
					].join('\n');
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentMode = btn.getAttribute('data-cmode') || 'cover';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					buildDraft();
				});
			});

			[senderEl, recipientEl, companyEl, roleEl, proofEl, ctaEl].forEach(function(el) {
				if (el) el.addEventListener('input', buildDraft);
			});

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value.trim()) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Draft';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(outEl.value).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			buildDraft();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();