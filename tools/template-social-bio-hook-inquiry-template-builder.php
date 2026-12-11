<?php
/**
 * Template Name: Tool - Social Bio, Hook & Inquiry Template Builder
 * Description: Client-side bio, content hook, and client inquiry template builder for creators, freelancers, and agencies with variation cycling, live character/word counter, one-click copy, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Social Bio, Hook & Inquiry Template Builder', 'devnahian' );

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
				'Profile bio generator for social and developer profiles with character counter',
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
						'text'  => 'No. Templates are assembled locally in your browser from structured fields with zero external API calls.',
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
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(124, 58, 237, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-bio-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-bio-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-bio-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-bio-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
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
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f5f3ff;
			border: 1px solid #ddd6fe;
			color: #5b21b6;
			line-height: 1.2;
		}
		.dnth-bio-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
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
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) {
			.dnth-bio-bar {
				padding: 12px;
				border-radius: 14px;
			}
		}
		.dnth-bio-modes {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) {
			.dnth-bio-modes {
				width: auto;
			}
		}
		.dnth-bio-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 16px;
			min-height: 40px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 640px) {
			.dnth-bio-mode-btn {
				flex: 1 1 auto;
				text-align: center;
				padding: 8px 12px;
			}
		}
		.dnth-bio-mode-btn:hover,
		.dnth-bio-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-bio-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Grid */
		.dnth-bio-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-bio-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-bio-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) {
			.dnth-bio-panel {
				padding: 15px;
				border-radius: 16px;
				gap: 12px;
			}
		}
		.dnth-bio-field {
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
		.dnth-bio-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-bio-input {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			padding: 0 11px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
		}
		.dnth-bio-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-bio-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-bio-out-head h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-bio-out-actions {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		@media (max-width: 480px) {
			.dnth-bio-out-actions {
				width: 100%;
			}
		}
		.dnth-bio-var-btn {
			padding: 8px 13px;
			min-height: 40px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-bio-var-btn:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}
		.dnth-bio-copy {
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
			.dnth-bio-var-btn,
			.dnth-bio-copy {
				flex: 1 1 auto;
				text-align: center;
			}
		}
		.dnth-bio-copy:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-bio-copy.is-copied {
			background: #15803d;
		}
		.dnth-bio-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 235px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: inherit;
			font-size: 13.5px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) {
			.dnth-bio-textarea {
				min-height: 195px;
				padding: 13px;
				font-size: 13px;
			}
		}
		.dnth-bio-textarea:focus {
			outline: none;
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}
		.dnth-bio-metrics {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #475569;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* SEO & FAQ */
		.dnth-bio-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-bio-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-bio-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-bio-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-bio-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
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

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-bfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-bfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-bfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-bfaq-item summary {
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
			.dnth-bfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-bfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-bfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-bfaq-q-icon {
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
		.dnth-bfaq-item[open] .dnth-bfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-bfaq-chevron {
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
		.dnth-bfaq-item[open] .dnth-bfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-bfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-bfaq-answer {
				padding: 0 15px 15px 15px;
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
			border-radius: 14px;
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
						<span class="dnth-bio-pill"><?php esc_html_e( 'Bio, Hook & Inquiry Builder Pro', 'devnahian' ); ?></span>
						<span class="dnth-bio-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-bio-note"><?php esc_html_e( 'Editable templates for profiles, posts & outreach', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-bio-bar">
					<div class="dnth-bio-modes" role="group" aria-label="<?php esc_attr_e( 'Template type', 'devnahian' ); ?>">
						<button type="button" class="dnth-bio-mode-btn is-active" data-bmode="bio"><?php esc_html_e( 'Profile Bio', 'devnahian' ); ?></button>
						<button type="button" class="dnth-bio-mode-btn" data-bmode="hook"><?php esc_html_e( 'Post Hook', 'devnahian' ); ?></button>
						<button type="button" class="dnth-bio-mode-btn" data-bmode="inquiry"><?php esc_html_e( 'Client Inquiry', 'devnahian' ); ?></button>
					</div>
					<span class="dnth-bio-note" id="dnth-b-var-label"><?php esc_html_e( 'Variation 1 of 3', 'devnahian' ); ?></span>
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

						<div class="dnth-bio-field">
							<label for="dnth-b-cta"><?php esc_html_e( 'Call to Action / Next Step (Optional)', 'devnahian' ); ?></label>
							<input type="text" id="dnth-b-cta" class="dnth-bio-input" value="Explore free browser tools & guides below." />
						</div>
					</div>

					<div class="dnth-bio-panel">
						<div class="dnth-bio-out-head">
							<h2 id="dnth-b-out-title"><?php esc_html_e( 'Generated Profile Bio', 'devnahian' ); ?></h2>
							<div class="dnth-bio-out-actions">
								<button type="button" class="dnth-bio-var-btn" id="dnth-b-next-var"><?php esc_html_e( 'Next Style', 'devnahian' ); ?></button>
								<button type="button" class="dnth-bio-copy" id="dnth-b-copy-btn">
									<span id="dnth-b-copy-label"><?php esc_html_e( 'Copy Text', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
						<textarea id="dnth-b-output" class="dnth-bio-textarea" aria-label="<?php esc_attr_e( 'Generated bio, hook, or inquiry text', 'devnahian' ); ?>"></textarea>
						<div class="dnth-bio-metrics">
							<span id="dnth-b-char-stat">0 chars • 0 words</span>
							<span>X / Social Bio Limit: 160 chars</span>
						</div>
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
							<li><strong><?php esc_html_e( 'Fill in Concrete Details:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Specify your focus, audience, real outcome, and next step rather than generic labels.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Cycle Styles, Personalize & Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Switch variations or edit any line in the output editor before copying.', 'devnahian' ); ?></li>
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
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-bfaq-cta-btn">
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
			var ctaEl = document.getElementById('dnth-b-cta');
			var varLabel = document.getElementById('dnth-b-var-label');
			var nextVarBtn = document.getElementById('dnth-b-next-var');
			var outTitle = document.getElementById('dnth-b-out-title');
			var outArea = document.getElementById('dnth-b-output');
			var charStat = document.getElementById('dnth-b-char-stat');
			var copyBtn = document.getElementById('dnth-b-copy-btn');
			var copyLabel = document.getElementById('dnth-b-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-bio-faq details.dnth-bfaq-item');

			var currentMode = 'bio';
			var variationIdx = 0;

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function refreshMetrics() {
				if (!charStat || !outArea) return;
				var val = outArea.value || '';
				var chars = val.length;
				var words = val.trim() ? val.trim().split(/\s+/).length : 0;
				charStat.textContent = chars + ' chars • ' + words + ' words';
			}

			function buildTemplate() {
				var role = (roleEl && roleEl.value.trim()) || 'Web & SEO';
				var aud = (audEl && audEl.value.trim()) || 'teams and creators';
				var outc = (outcEl && outcEl.value.trim()) || 'clear, reliable results';
				var cta = (ctaEl && ctaEl.value.trim()) || '';

				if (varLabel) {
					varLabel.textContent = 'Variation ' + ((variationIdx % 3) + 1) + ' of 3';
				}

				if (currentMode === 'hook') {
					if (outTitle) outTitle.textContent = 'Generated Post Hooks';
					var hookSets = [
						[
							'1. Most ' + aud + ' focus on surface tweaks while overlooking ' + outc + ' in ' + role + '.',
							'',
							'2. If you work in ' + role + ', here is a practical way to deliver ' + outc + ' for ' + aud + '.',
							'',
							'3. What changes when you simplify ' + role + ' around ' + outc + '?'
						],
						[
							'1. Three small ' + role + ' adjustments that consistently lead to ' + outc + ':',
							'',
							'2. Stop overcomplicating ' + role + '. Start with what gives ' + aud + ' ' + outc + '.',
							'',
							'3. A practical checklist for ' + aud + ' aiming for ' + outc + ':'
						],
						[
							'1. Why many ' + role + ' setups stall before reaching ' + outc + ' (and how to fix it):',
							'',
							'2. Built for ' + aud + ': how to turn ' + role + ' into ' + outc + '.',
							'',
							'3. Before your next ' + role + ' launch, check these 3 steps for ' + outc + ':'
						]
					];
					var lines = hookSets[variationIdx % 3].slice();
					if (cta) lines.push('', cta);
					return lines.join('\n');
				}

				if (currentMode === 'inquiry') {
					if (outTitle) outTitle.textContent = 'Generated Client Inquiry';
					var inquirySets = [
						[
							'Hi,',
							'',
							'I am reaching out regarding ' + role + ' for ' + aud + '.',
							'Our main goal is ' + outc + '.',
							'',
							'Current URL / context: [paste link]',
							'Target timeline: [e.g. 2-3 weeks]',
							'',
							cta || 'Would you be open to sharing your approach and availability?'
						],
						[
							'Hello,',
							'',
							'We are looking for help with ' + role + ' tailored to ' + aud + '.',
							'Specifically, we want to achieve ' + outc + '.',
							'',
							'Reference link: [paste URL]',
							'Preferred start window: [e.g. next week]',
							'',
							cta || 'Let me know what details you need to estimate scope.'
						],
						[
							'Hi there,',
							'',
							'Quick project note around ' + role + ': we serve ' + aud + ' and are focused on ' + outc + '.',
							'',
							'Site / asset link: [paste link]',
							'Key priority: [main deliverable]',
							'',
							cta || 'Happy to share more context if you have availability this month.'
						]
					];
					return inquirySets[variationIdx % 3].join('\n');
				}

				if (outTitle) outTitle.textContent = 'Generated Profile Bio';
				var bioTemplates = [
					role + ' focused on helping ' + aud + ' achieve ' + outc + '.' + (cta ? ' ' + cta : ''),
					'Helping ' + aud + ' get ' + outc + ' through ' + role + '.' + (cta ? ' ' + cta : ''),
					role + ' for ' + aud + ' — building ' + outc + '.' + (cta ? ' ' + cta : '')
				];
				return bioTemplates[variationIdx % 3];
			}

			function updateText() {
				if (outArea) outArea.value = buildTemplate();
				refreshMetrics();
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentMode = btn.getAttribute('data-bmode') || 'bio';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					updateText();
				});
			});

			if (nextVarBtn) {
				nextVarBtn.addEventListener('click', function() {
					variationIdx = (variationIdx + 1) % 3;
					updateText();
				});
			}

			[roleEl, audEl, outcEl, ctaEl].forEach(function(el) {
				if (el) el.addEventListener('input', updateText);
			});

			if (outArea) {
				outArea.addEventListener('input', refreshMetrics);
			}

			if (copyBtn && outArea) {
				copyBtn.addEventListener('click', function() {
					if (!outArea.value) return;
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