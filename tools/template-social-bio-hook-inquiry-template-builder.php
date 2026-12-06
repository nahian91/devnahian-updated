<?php
/**
 * Template Name: Tool - Social Bio, Hook & Inquiry Template Builder
 * Description: Client-side bio, content hook, and client inquiry template builder for creators, freelancers, and agencies with live usage counter, one-click copy, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_bio_slug   = 'social_bio_hook_builder';
$dnth_bio_option = 'dnth_tool_usage_' . $dnth_bio_slug;
$dnth_bio_base   = 2190;

if ( false === get_option( $dnth_bio_option ) ) {
	add_option( $dnth_bio_option, $dnth_bio_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_bio_usage'] ) && '1' === $_POST['dnth_bump_bio_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_bio_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_bio_option, $dnth_bio_base );
		if ( $current < $dnth_bio_base ) {
			$current = $dnth_bio_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_bio_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Social Bio, Hook & Inquiry Template Builder', 'devnahian' );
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
$server_bio_count = max( $dnth_bio_base, (int) get_option( $dnth_bio_option, $dnth_bio_base ) );
$bio_usage_nonce  = wp_create_nonce( 'dnth_bio_usage_nonce' );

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
				'Profile bio generator for social and developer profiles',
				'Headline and post hook starters for creators and writers',
				'Structured project inquiry and scope message template builder',
				'One-click copy with zero server upload browser-only utility',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'What makes a clear profile bio for creators or freelancers?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'State who you help, what you build or publish, and a clear next step in plain, specific language rather than vague buzzwords.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How should I customize generated hooks or inquiry templates?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Edit the generated text directly to match your voice, add real project numbers or timelines, and remove any phrasing that feels unnatural.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What details should a project inquiry include?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Include your main goal, current site or asset link, target timeline, and any key constraints so both sides can scope accurately.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my inputs saved or sent to an external AI API?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Templates are assembled locally in your browser from structured fields.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom WordPress development or web tools?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, landing pages, or WordPress engineering, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-bio-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-bio-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-bio-card {
				padding: 18px;
			}
		}
		.dnth-bio-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-bio-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-bio-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f5f3ff;
			border: 1px solid #ddd6fe;
			color: #5b21b6;
		}
		.dnth-bio-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-bio-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-bio-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode Bar */
		.dnth-bio-bar {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px 18px;
			margin-bottom: 22px;
		}
		.dnth-bio-mode-btn {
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
		.dnth-bio-mode-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-bio-mode-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Grid */
		.dnth-bio-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-bio-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-bio-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-bio-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.dnth-bio-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-bio-input {
			width: 100%;
			height: 38px;
			padding: 0 11px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
		}
		.dnth-bio-input:focus,
		.dnth-bio-textarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-bio-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-bio-out-head h2 {
			margin: 0;
			font-size: 1.05rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-bio-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-bio-copy:hover {
			background: #0284c7;
		}
		.dnth-bio-copy.is-copied {
			background: #15803d;
		}
		.dnth-bio-textarea {
			width: 100%;
			min-height: 250px;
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

		/* SEO & FAQ */
		.dnth-bio-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-bio-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-bio-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-bio-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-bio-seo-card p,
		.dnth-bio-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-bio-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-bio-seo-card ol,
		.dnth-bio-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-bio-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-bfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-bfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-bfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-bfaq-item summary {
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
		.dnth-bfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-bfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-bfaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #f5f3ff;
			color: #5b21b6;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-bfaq-item[open] .dnth-bfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-bfaq-chevron {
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
		.dnth-bfaq-item[open] .dnth-bfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-bfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-bfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-bfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-bfaq-cta-box {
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
		.dnth-bfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-bfaq-cta-btn {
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
		.dnth-bfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Draft clear profile bios, content hooks, and structured project inquiry messages locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-bio-wrap">
		<div class="dnth-container">
			<div class="dnth-bio-card">
				<div class="dnth-bio-topbar">
					<div class="dnth-bio-pills">
						<span class="dnth-bio-pill"><?php esc_html_e( 'Bio, Hook & Inquiry Builder', 'devnahian' ); ?></span>
						<span class="dnth-bio-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-bio-pill is-green" title="<?php esc_attr_e( 'Total templates generated and copied', 'devnahian' ); ?>">
							<span class="dnth-bio-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-bio-usage-num"><?php echo esc_html( number_format_i18n( $server_bio_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-bio-note"><?php esc_html_e( 'Editable templates for profiles, posts & outreach', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-bio-bar" role="group" aria-label="<?php esc_attr_e( 'Template type', 'devnahian' ); ?>">
					<button type="button" class="dnth-bio-mode-btn is-active" data-bmode="bio">Profile Bio</button>
					<button type="button" class="dnth-bio-mode-btn" data-bmode="hook">Post Hook</button>
					<button type="button" class="dnth-bio-mode-btn" data-bmode="inquiry">Client Inquiry</button>
				</div>

				<!-- Workspace -->
				<div class="dnth-bio-grid">
					<div class="dnth-bio-panel">
						<div class="dnth-bio-field">
							<label for="dnth-b-role"><?php esc_html_e( 'Role / Topic Focus', 'devnahian' ); ?></label>
							<input type="text" id="dnth-b-role" class="dnth-bio-input" value="WordPress & Technical SEO" />
						</div>

						<div class="dnth-bio-field">
							<label for="dnth-b-audience"><?php esc_html_e( 'Target Audience / Client', 'devnahian' ); ?></label>
							<input type="text" id="dnth-b-audience" class="dnth-bio-input" value="founders, creators & growing sites" />
						</div>

						<div class="dnth-bio-field">
							<label for="dnth-b-outcome"><?php esc_html_e( 'Key Outcome / Deliverable', 'devnahian' ); ?></label>
							<input type="text" id="dnth-b-outcome" class="dnth-bio-input" value="faster pages, clean structure & practical tools" />
						</div>
					</div>

					<div class="dnth-bio-panel">
						<div class="dnth-bio-out-head">
							<h2 id="dnth-b-out-title"><?php esc_html_e( 'Generated Template', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-bio-copy" id="dnth-b-copy-btn">
								<span id="dnth-b-copy-label"><?php esc_html_e( 'Copy Text', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-b-output" class="dnth-bio-textarea" aria-label="<?php esc_attr_e( 'Generated bio, hook, or inquiry text', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-bio-seo">
				<div class="dnth-bio-seo-grid">
					<div class="dnth-bio-seo-card">
						<h2><?php esc_html_e( 'How to Write Clear Bios, Hooks & Inquiries', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose a Template Mode:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pick Profile Bio for social/portfolio summaries, Post Hook for opening lines, or Client Inquiry for project briefs.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Fill in Concrete Details:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Specify your focus, audience, and real outcome rather than generic labels.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Personalize & Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Adjust any line in the output editor so it sounds natural before copying.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-bio-seo-card">
						<h2><?php esc_html_e( 'Tips for Authentic Outreach & Profiles', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Lead With Clarity:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Readers decide quickly whether a profile or post applies to them—keep the opening direct.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Share Context in Inquiries:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Clear goals, links, and rough timelines make responses much more helpful.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Avoid Overhyped Claims:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Honest, specific positioning builds stronger trust over time.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-bio-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-bfaq-list" id="dnth-bio-faq">
						<details class="dnth-bfaq-item" open>
							<summary>
								<span class="dnth-bfaq-q-left">
									<span class="dnth-bfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
									</span>
									<span><?php esc_html_e( 'What makes a clear profile bio for creators or freelancers?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-bfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-bfaq-answer">
								<p><?php esc_html_e( 'State who you help, what you focus on, and the practical outcome in plain language.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-bfaq-item">
							<summary>
								<span class="dnth-bfaq-q-left">
									<span class="dnth-bfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'How should I customize generated hooks or inquiry templates?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-bfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-bfaq-answer">
								<p><?php esc_html_e( 'Edit the text directly to match your real voice, project details, and timeline.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-bfaq-item">
							<summary>
								<span class="dnth-bfaq-q-left">
									<span class="dnth-bfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'What details should a project inquiry include?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-bfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-bfaq-answer">
								<p><?php esc_html_e( 'Include your main goal, relevant links, and expected timeline so scoping stays clear.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-bfaq-item">
							<summary>
								<span class="dnth-bfaq-q-left">
									<span class="dnth-bfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my inputs saved or sent to an external AI API?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-bfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-bfaq-answer">
								<p><?php esc_html_e( 'No. Everything runs locally in your browser with zero external API calls.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-bfaq-item">
							<summary>
								<span class="dnth-bfaq-q-left">
									<span class="dnth-bfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom WordPress development or web tools?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-bfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-bfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, landing pages, or WordPress engineering, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-bfaq-cta-box">
									<span class="dnth-bfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress engineering?', 'devnahian' ); ?></span>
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
			var modeBtns = document.querySelectorAll('.dnth-bio-mode-btn');
			var roleEl = document.getElementById('dnth-b-role');
			var audEl = document.getElementById('dnth-b-audience');
			var outcEl = document.getElementById('dnth-b-outcome');
			var outTitle = document.getElementById('dnth-b-out-title');
			var outArea = document.getElementById('dnth-b-output');
			var copyBtn = document.getElementById('dnth-b-copy-btn');
			var copyLabel = document.getElementById('dnth-b-copy-label');
			var usageNumEl = document.getElementById('dnth-bio-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-bio-faq details.dnth-bfaq-item');

			var currentMode = 'bio';
			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $bio_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_bio_usage', '1');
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

			function buildTemplate() {
				var role = (roleEl ? roleEl.value.trim() : '') || 'Web & SEO';
				var aud = (audEl ? audEl.value.trim() : '') || 'teams and creators';
				var outc = (outcEl ? outcEl.value.trim() : '') || 'clear, reliable results';

				if (currentMode === 'hook') {
					if (outTitle) outTitle.textContent = 'Generated Post Hooks';
					return [
						'1. Most ' + aud + ' focus on surface tweaks while overlooking ' + outc + ' in ' + role + '.',
						'',
						'2. If you work in ' + role + ', here is a practical way to deliver ' + outc + ' for ' + aud + '.',
						'',
						'3. What changes when you simplify ' + role + ' around ' + outc + '?'
					].join('\n');
				}

				if (currentMode === 'inquiry') {
					if (outTitle) outTitle.textContent = 'Generated Client Inquiry';
					return [
						'Hi,',
						'',
						'I am reaching out regarding ' + role + ' for ' + aud + '.',
						'Our main goal is ' + outc + '.',
						'',
						'Current URL / context: [paste link]',
						'Target timeline: [e.g. 2-3 weeks]',
						'',
						'Would you be open to sharing your approach and availability?'
					].join('\n');
				}

				if (outTitle) outTitle.textContent = 'Generated Profile Bio';
				return role + ' focused on helping ' + aud + ' achieve ' + outc + '. Sharing practical builds, guides, and browser tools.';
			}

			function updateText() {
				if (outArea) outArea.value = buildTemplate();
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentMode = btn.getAttribute('data-bmode') || 'bio';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					updateText();
				});
			});

			[roleEl, audEl, outcEl].forEach(function(el) {
				if (el) el.addEventListener('input', updateText);
			});

			if (copyBtn && outArea) {
				copyBtn.addEventListener('click', function() {
					if (!outArea.value) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Text';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(outArea.value).then(done).catch(function() {
							outArea.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						outArea.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			updateText();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();