<?php
/**
 * Template Name: Tool - AI Prompt Builder (Text, Image & Video)
 * Description: Client-side structured AI prompt builder for text assistants, image generators, and video scenes with presets, negative/constraint controls, one-click copy, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'AI Prompt Builder (Text, Image & Video)', 'devnahian' );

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
				'Structured prompt builder for text tasks, image scenes, and video shots',
				'Customizable subject, style/mood, framing/format, and negative/avoid details',
				'Quick preset chips and one-click prompt copy with zero server upload',
				'Mobile-first browser utility for creators, marketers, and builders',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How does this AI prompt builder help if I do not want to write code?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'You fill in clear fields like subject or goal, style or lighting, framing or format, and optional things to avoid, then copy a structured prompt ready for your AI tool.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I use the same builder for text, image, and video prompts?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Switch between Text Prompt, Image Prompt, and Video Prompt at the top to tailor the prompt structure for each format.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why include style, format, or camera/motion details in a prompt?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Clear context reduces guesswork and helps AI tools return outputs closer to the tone, composition, or motion you need on the first try.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my prompt ideas or inputs stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Prompts are assembled locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom web tools or WordPress solutions?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom web tools, content workflows, or WordPress development.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-prb-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-prb-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-prb-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-prb-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-prb-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-prb-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-prb-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #eff6ff;
			border: 1px solid #bfdbfe;
			color: #1d4ed8;
			line-height: 1.2;
		}
		.dnth-prb-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-prb-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode Bar */
		.dnth-prb-bar {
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
			.dnth-prb-bar {
				padding: 12px;
				border-radius: 14px;
			}
		}
		.dnth-prb-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) {
			.dnth-prb-modes {
				width: auto;
			}
		}
		.dnth-prb-mode-btn {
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
			transition: all 0.16s ease;
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}
		@media (max-width: 640px) {
			.dnth-prb-mode-btn {
				flex: 1 1 auto;
				padding: 8px 12px;
			}
		}
		.dnth-prb-mode-btn:hover,
		.dnth-prb-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-prb-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Grid */
		.dnth-prb-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-prb-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-prb-panel {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 15px;
			min-width: 0;
		}
		@media (max-width: 640px) {
			.dnth-prb-panel {
				padding: 15px;
				border-radius: 16px;
				gap: 13px;
			}
		}
		.dnth-prb-presets {
			display: flex;
			gap: 7px;
			flex-wrap: wrap;
		}
		.dnth-prb-chip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 12px;
			min-height: 34px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-prb-chip:hover,
		.dnth-prb-chip:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-prb-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			min-width: 0;
		}
		.dnth-prb-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-prb-input {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 42px;
			padding: 0 12px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13.5px;
			font-weight: 600;
			transition: border-color 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-prb-input:focus,
		.dnth-prb-textarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-prb-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-prb-out-head h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-prb-out-actions {
			display: flex;
			align-items: center;
			gap: 8px;
		}
		@media (max-width: 480px) {
			.dnth-prb-out-actions {
				width: 100%;
			}
		}
		.dnth-prb-reset {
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
		.dnth-prb-reset:hover {
			border-color: #0f172a;
			color: #0f172a;
		}
		.dnth-prb-copy {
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
			.dnth-prb-reset,
			.dnth-prb-copy {
				flex: 1 1 auto;
			}
		}
		.dnth-prb-copy:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-prb-copy.is-copied {
			background: #15803d;
		}
		.dnth-prb-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 275px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: inherit;
			font-size: 13.8px;
			line-height: 1.68;
			resize: vertical;
			box-shadow: inset 0 1px 3px rgba(15, 23, 42, 0.03);
		}
		@media (max-width: 640px) {
			.dnth-prb-textarea {
				min-height: 230px;
				padding: 13px;
				font-size: 13.2px;
			}
		}
		.dnth-prb-meta {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
		}

		/* SEO & FAQ */
		.dnth-prb-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-prb-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-prb-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-prb-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-prb-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-prb-seo-card p,
		.dnth-prb-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-prb-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-prb-seo-card ol,
		.dnth-prb-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-prb-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-pfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-pfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-pfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-pfaq-item summary {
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
			.dnth-pfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-pfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-pfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-pfaq-q-icon {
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
		.dnth-pfaq-item[open] .dnth-pfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-pfaq-chevron {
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
		.dnth-pfaq-item[open] .dnth-pfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-pfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-pfaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-pfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-pfaq-cta-box {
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
		.dnth-pfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-pfaq-cta-btn {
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
		.dnth-pfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Build clear prompts for text tasks, image scenes, and short video clips without writing code.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-prb-wrap">
		<div class="dnth-container">
			<div class="dnth-prb-card">
				<div class="dnth-prb-topbar">
					<div class="dnth-prb-pills">
						<span class="dnth-prb-pill"><?php esc_html_e( 'AI Prompt Builder Pro', 'devnahian' ); ?></span>
						<span class="dnth-prb-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-prb-note"><?php esc_html_e( 'Structured prompts for text, image & video', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-prb-bar">
					<div class="dnth-prb-modes" role="group" aria-label="<?php esc_attr_e( 'Prompt category', 'devnahian' ); ?>">
						<button type="button" class="dnth-prb-mode-btn is-active" data-pmode="text"><?php esc_html_e( 'Text Prompt', 'devnahian' ); ?></button>
						<button type="button" class="dnth-prb-mode-btn" data-pmode="image"><?php esc_html_e( 'Image Prompt', 'devnahian' ); ?></button>
						<button type="button" class="dnth-prb-mode-btn" data-pmode="video"><?php esc_html_e( 'Video Prompt', 'devnahian' ); ?></button>
					</div>
					<span class="dnth-prb-note" id="dnth-p-hint"><?php esc_html_e( 'Structured task, tone & output format', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-prb-grid">
					<div class="dnth-prb-panel">
						<div class="dnth-prb-presets" id="dnth-p-presets" aria-label="<?php esc_attr_e( 'Quick presets', 'devnahian' ); ?>"></div>

						<div class="dnth-prb-field">
							<label for="dnth-p-subject" id="dnth-p-lbl-1"><?php esc_html_e( 'Topic or Task', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-subject" class="dnth-prb-input" />
						</div>

						<div class="dnth-prb-field">
							<label for="dnth-p-style" id="dnth-p-lbl-2"><?php esc_html_e( 'Tone or Style', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-style" class="dnth-prb-input" />
						</div>

						<div class="dnth-prb-field">
							<label for="dnth-p-extra" id="dnth-p-lbl-3"><?php esc_html_e( 'Output Format & Audience', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-extra" class="dnth-prb-input" />
						</div>

						<div class="dnth-prb-field">
							<label for="dnth-p-avoid" id="dnth-p-lbl-4"><?php esc_html_e( 'Things to Avoid (Optional)', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-avoid" class="dnth-prb-input" />
						</div>
					</div>

					<div class="dnth-prb-panel">
						<div class="dnth-prb-out-head">
							<h2><?php esc_html_e( 'Generated Prompt', 'devnahian' ); ?></h2>
							<div class="dnth-prb-out-actions">
								<button type="button" class="dnth-prb-reset" id="dnth-p-reset-btn"><?php esc_html_e( 'Reset', 'devnahian' ); ?></button>
								<button type="button" class="dnth-prb-copy" id="dnth-p-copy-btn">
									<span id="dnth-p-copy-label"><?php esc_html_e( 'Copy Prompt', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>

						<textarea id="dnth-p-output" class="dnth-prb-textarea" aria-label="<?php esc_attr_e( 'Generated AI prompt', 'devnahian' ); ?>"></textarea>

						<div class="dnth-prb-meta">
							<span id="dnth-p-stats">0 words • 0 chars</span>
							<span id="dnth-p-mode-tag"><?php esc_html_e( 'Mode: Text', 'devnahian' ); ?></span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-prb-seo">
				<div class="dnth-prb-seo-grid">
					<div class="dnth-prb-seo-card">
						<h2><?php esc_html_e( 'How to Build Better Prompts Quickly', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Text, Image, or Video:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select the mode that matches what you are creating.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Fill in Clear Details:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Describe your subject, style or lighting, framing or format, and optional exclusions.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy & Refine:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Paste the prompt into your tool and tweak any detail after seeing the first result.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-prb-seo-card">
						<h2><?php esc_html_e( 'Practical Prompting Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Be Specific About What You Want:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Clear constraints beat long vague instructions.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Iterate in Small Steps:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Start with a clean base prompt, then adjust one element at a time.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Review & Edit Outputs:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Always check facts, tone, and details before publishing.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-prb-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-pfaq-list" id="dnth-prb-faq">
						<details class="dnth-pfaq-item" open>
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'How does this AI prompt builder help if I do not want to write code?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'You fill in simple fields and copy a structured prompt ready to paste into your AI tool.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I use the same builder for text, image, and video prompts?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Yes. Switch between Text Prompt, Image Prompt, and Video Prompt anytime.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Why include style, format, or camera/motion details in a prompt?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Specific details guide the output style, framing, or structure much more reliably.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my prompt ideas or inputs stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'No. Prompts are built locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-pfaq-item">
							<summary>
								<span class="dnth-pfaq-q-left">
									<span class="dnth-pfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom web tools or WordPress solutions?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-pfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-pfaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom web tools, content workflows, or WordPress development.', 'devnahian' ); ?></p>
								<div class="dnth-pfaq-cta-box">
									<span class="dnth-pfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-pfaq-cta-btn">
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
			var modeBtns = document.querySelectorAll('.dnth-prb-mode-btn');
			var presetsWrap = document.getElementById('dnth-p-presets');
			var hintEl = document.getElementById('dnth-p-hint');
			var lbl1 = document.getElementById('dnth-p-lbl-1');
			var lbl2 = document.getElementById('dnth-p-lbl-2');
			var lbl3 = document.getElementById('dnth-p-lbl-3');
			var lbl4 = document.getElementById('dnth-p-lbl-4');
			var subjEl = document.getElementById('dnth-p-subject');
			var styleEl = document.getElementById('dnth-p-style');
			var extraEl = document.getElementById('dnth-p-extra');
			var avoidEl = document.getElementById('dnth-p-avoid');
			var outEl = document.getElementById('dnth-p-output');
			var resetBtn = document.getElementById('dnth-p-reset-btn');
			var copyBtn = document.getElementById('dnth-p-copy-btn');
			var copyLabel = document.getElementById('dnth-p-copy-label');
			var statsEl = document.getElementById('dnth-p-stats');
			var modeTagEl = document.getElementById('dnth-p-mode-tag');
			var faqDetails = document.querySelectorAll('#dnth-prb-faq details.dnth-pfaq-item');

			var presetsByMode = {
				text: [
					{
						label: 'Newsletter Outline',
						subject: 'Weekly newsletter outline on practical productivity habits',
						style: 'clear, concise, and encouraging',
						extra: 'bulleted sections with actionable takeaways for busy creators',
						avoid: 'fluff, generic cliches, and overly long intros'
					},
					{
						label: 'Product Comparison',
						subject: 'Side-by-side comparison of two static site hosting workflows',
						style: 'objective, technical, and easy to scan',
						extra: 'markdown table followed by a short recommendation summary',
						avoid: 'marketing hype or unverified claims'
					}
				],
				image: [
					{
						label: 'Editorial Desk',
						subject: 'Minimalist wooden desk setup beside a sunlit window with a laptop and ceramic cup',
						style: 'warm natural daylight, editorial architectural photography',
						extra: 'medium wide framing, 16:9 aspect ratio, sharp focus',
						avoid: 'clutter, harsh flash, text overlays, watermarks'
					},
					{
						label: '3D Isometric Icon',
						subject: 'Clean isometric 3D studio render of a code editor window and cloud sync badge',
						style: 'soft studio lighting, matte clay and glass textures, pastel sky backdrop',
						extra: 'centered composition, 1:1 square, generous margin',
						avoid: 'busy background noise, distorted geometry, low-res artifacts'
					}
				],
				video: [
					{
						label: 'Cafe Pour Shot',
						subject: 'Barista pouring steamed milk into a stoneware cup on a quiet morning counter',
						style: 'soft golden morning sunlight, calm atmospheric mood',
						extra: 'slow push-in camera movement, steady unhurried pacing',
						avoid: 'jerky handheld shake, sudden jump cuts, harsh shadows'
					},
					{
						label: 'Tech Workspace',
						subject: 'Close-up of hands typing on a mechanical keyboard beside a glowing monitor at dusk',
						style: 'cool ambient rim light with warm desk lamp accent',
						extra: 'smooth lateral dolly pan, 24fps cinematic pacing',
						avoid: 'motion blur smear, flickering lights, text distortion'
					}
				]
			};

			var mode = 'text';

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function renderPresets() {
				if (!presetsWrap) return;
				presetsWrap.innerHTML = '';
				var list = presetsByMode[mode] || presetsByMode.text;
				list.forEach(function(item) {
					var btn = document.createElement('button');
					btn.type = 'button';
					btn.className = 'dnth-prb-chip';
					btn.textContent = item.label;
					btn.addEventListener('click', function() {
						if (subjEl) subjEl.value = item.subject;
						if (styleEl) styleEl.value = item.style;
						if (extraEl) extraEl.value = item.extra;
						if (avoidEl) avoidEl.value = item.avoid;
						buildPrompt();
					});
					presetsWrap.appendChild(btn);
				});
			}

			function applyModeDefaults() {
				var list = presetsByMode[mode] || presetsByMode.text;
				var first = list[0];
				if (first) {
					if (subjEl) subjEl.value = first.subject;
					if (styleEl) styleEl.value = first.style;
					if (extraEl) extraEl.value = first.extra;
					if (avoidEl) avoidEl.value = first.avoid;
				}
				renderPresets();
				buildPrompt();
			}

			function buildPrompt() {
				var s = (subjEl ? subjEl.value.trim() : '') || 'your subject';
				var st = (styleEl ? styleEl.value.trim() : '') || 'clear and natural';
				var ex = (extraEl ? extraEl.value.trim() : '') || 'clean structure';
				var av = avoidEl ? avoidEl.value.trim() : '';
				var promptText = '';

				if (mode === 'image') {
					if (hintEl) hintEl.textContent = 'Subject, lighting/style, framing & exclusions';
					if (lbl1) lbl1.textContent = 'Main Subject & Setting';
					if (lbl2) lbl2.textContent = 'Visual Style & Lighting';
					if (lbl3) lbl3.textContent = 'Framing & Aspect Ratio';
					if (lbl4) lbl4.textContent = 'Exclude / Avoid (Optional)';
					if (modeTagEl) modeTagEl.textContent = 'Mode: Image';

					promptText = s + '. Style and lighting: ' + st + '. Composition and format: ' + ex + '.';
					if (av) {
						promptText += ' Avoid: ' + av + '.';
					}
				} else if (mode === 'video') {
					if (hintEl) hintEl.textContent = 'Scene action, mood/lighting & camera motion';
					if (lbl1) lbl1.textContent = 'Scene Action & Setting';
					if (lbl2) lbl2.textContent = 'Mood & Lighting';
					if (lbl3) lbl3.textContent = 'Camera Motion & Pacing';
					if (lbl4) lbl4.textContent = 'Avoid in Shot (Optional)';
					if (modeTagEl) modeTagEl.textContent = 'Mode: Video';

					promptText = 'Video clip of ' + s + '. Mood and lighting: ' + st + '. Camera motion and pacing: ' + ex + '.';
					if (av) {
						promptText += ' Avoid: ' + av + '.';
					}
				} else {
					if (hintEl) hintEl.textContent = 'Structured task, tone, format & constraints';
					if (lbl1) lbl1.textContent = 'Topic or Task';
					if (lbl2) lbl2.textContent = 'Tone or Style';
					if (lbl3) lbl3.textContent = 'Output Format & Audience';
					if (lbl4) lbl4.textContent = 'Constraints / Avoid (Optional)';
					if (modeTagEl) modeTagEl.textContent = 'Mode: Text';

					promptText = 'Create ' + s + '. Use a ' + st + ' tone and present the output as ' + ex + '.';
					if (av) {
						promptText += ' Avoid ' + av + '.';
					}
				}

				if (outEl) {
					outEl.value = promptText;
				}
				if (statsEl) {
					var words = promptText.trim() ? promptText.trim().split(/\s+/).length : 0;
					statsEl.textContent = words + ' words • ' + promptText.length + ' chars';
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-pmode') || 'text';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					applyModeDefaults();
				});
			});

			[subjEl, styleEl, extraEl, avoidEl].forEach(function(el) {
				if (el) el.addEventListener('input', buildPrompt);
			});

			if (resetBtn) {
				resetBtn.addEventListener('click', function() {
					if (subjEl) subjEl.value = '';
					if (styleEl) styleEl.value = '';
					if (extraEl) extraEl.value = '';
					if (avoidEl) avoidEl.value = '';
					if (outEl) outEl.value = '';
					if (statsEl) statsEl.textContent = '0 words • 0 chars';
					if (subjEl) subjEl.focus();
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
							if (copyLabel) copyLabel.textContent = 'Copy Prompt';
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

			applyModeDefaults();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();