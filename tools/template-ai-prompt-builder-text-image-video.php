<?php
/**
 * Template Name: Tool - AI Prompt Builder (Text, Image & Video)
 * Description: Client-side structured AI prompt builder for text assistants, image generators, and video scenes with live copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_prb_slug   = 'ai_prompt_builder_tiv';
$dnth_prb_option = 'dnth_tool_usage_' . $dnth_prb_slug;
$dnth_prb_base   = 3690;

if ( false === get_option( $dnth_prb_option ) ) {
	add_option( $dnth_prb_option, $dnth_prb_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_prb_usage'] ) && '1' === $_POST['dnth_bump_prb_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_prb_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_prb_option, $dnth_prb_base );
		if ( $current < $dnth_prb_base ) {
			$current = $dnth_prb_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_prb_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'AI Prompt Builder (Text, Image & Video)', 'devnahian' );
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
$server_prb_count = max( $dnth_prb_base, (int) get_option( $dnth_prb_option, $dnth_prb_base ) );
$prb_usage_nonce  = wp_create_nonce( 'dnth_prb_usage_nonce' );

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
				'Customizable subject, style/mood, and format or camera details',
				'One-click prompt copy with zero server upload',
				'Browser-only prompt helper for creators and marketers',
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
						'text'  => 'You fill in simple fields like goal or subject, style or mood, and format or motion, and the tool assembles a clear prompt you can copy straight into your preferred AI tool.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I use the same builder for text, image, and video prompts?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Switch between Text, Image, and Video modes at the top to tailor the prompt structure for each type of output.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why include style, format, or camera/motion details in a prompt?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Clear context reduces guesswork and helps AI tools return outputs closer to the tone, framing, or format you need on the first try.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my prompt ideas or inputs stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Prompts are assembled locally inside your browser; only an anonymous usage counter increments when you copy.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom web tools or WordPress solutions?',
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
		.dnth-prb-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-prb-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-prb-card {
				padding: 18px;
			}
		}
		.dnth-prb-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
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
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #eff6ff;
			border: 1px solid #bfdbfe;
			color: #1d4ed8;
		}
		.dnth-prb-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-prb-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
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
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px 18px;
			margin-bottom: 22px;
		}
		.dnth-prb-modes {
			display: inline-flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-prb-mode-btn {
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
		.dnth-prb-mode-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-prb-mode-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Grid */
		.dnth-prb-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-prb-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-prb-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-prb-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.dnth-prb-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-prb-input {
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
		}
		.dnth-prb-out-head h2 {
			margin: 0;
			font-size: 1.05rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-prb-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-prb-copy:hover {
			background: #0284c7;
		}
		.dnth-prb-copy.is-copied {
			background: #15803d;
		}
		.dnth-prb-textarea {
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
		.dnth-prb-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-prb-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-prb-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-prb-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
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

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-pfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-pfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-pfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-pfaq-item summary {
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
		.dnth-pfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-pfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-pfaq-q-icon {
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
		.dnth-pfaq-item[open] .dnth-pfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-pfaq-chevron {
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
		.dnth-pfaq-item[open] .dnth-pfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-pfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-pfaq-answer {
				padding: 0 16px 16px 18px;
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
			border-radius: 12px;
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
						<span class="dnth-prb-pill"><?php esc_html_e( 'AI Prompt Builder', 'devnahian' ); ?></span>
						<span class="dnth-prb-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-prb-pill is-green" title="<?php esc_attr_e( 'Total prompts copied', 'devnahian' ); ?>">
							<span class="dnth-prb-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-prb-usage-num"><?php echo esc_html( number_format_i18n( $server_prb_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-prb-note"><?php esc_html_e( 'Ready-to-paste prompts for text, image & video', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-prb-bar">
					<div class="dnth-prb-modes" role="group" aria-label="<?php esc_attr_e( 'Prompt category', 'devnahian' ); ?>">
						<button type="button" class="dnth-prb-mode-btn is-active" data-pmode="text">Text Prompt</button>
						<button type="button" class="dnth-prb-mode-btn" data-pmode="image">Image Prompt</button>
						<button type="button" class="dnth-prb-mode-btn" data-pmode="video">Video Prompt</button>
					</div>
					<span class="dnth-prb-note" id="dnth-p-hint"><?php esc_html_e( 'Structured task, tone & output format', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-prb-grid">
					<div class="dnth-prb-panel">
						<div class="dnth-prb-field">
							<label for="dnth-p-subject" id="dnth-p-lbl-1"><?php esc_html_e( 'Topic or Task', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-subject" class="dnth-prb-input" value="Weekly newsletter outline on practical productivity habits" />
						</div>

						<div class="dnth-prb-field">
							<label for="dnth-p-style" id="dnth-p-lbl-2"><?php esc_html_e( 'Tone or Style', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-style" class="dnth-prb-input" value="clear, concise, and friendly" />
						</div>

						<div class="dnth-prb-field">
							<label for="dnth-p-extra" id="dnth-p-lbl-3"><?php esc_html_e( 'Output Format & Audience', 'devnahian' ); ?></label>
							<input type="text" id="dnth-p-extra" class="dnth-prb-input" value="bulleted sections for busy creators" />
						</div>
					</div>

					<div class="dnth-prb-panel">
						<div class="dnth-prb-out-head">
							<h2><?php esc_html_e( 'Generated Prompt', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-prb-copy" id="dnth-p-copy-btn">
								<span id="dnth-p-copy-label"><?php esc_html_e( 'Copy Prompt', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-p-output" class="dnth-prb-textarea" aria-label="<?php esc_attr_e( 'Generated AI prompt', 'devnahian' ); ?>"></textarea>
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
							<li><strong><?php esc_html_e( 'Fill in Clear Details:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Describe your subject, style or lighting, and format or camera motion.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'Yes. If you need custom web tools, content workflows, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-pfaq-cta-box">
									<span class="dnth-pfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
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
			var modeBtns = document.querySelectorAll('.dnth-prb-mode-btn');
			var hintEl = document.getElementById('dnth-p-hint');
			var lbl1 = document.getElementById('dnth-p-lbl-1');
			var lbl2 = document.getElementById('dnth-p-lbl-2');
			var lbl3 = document.getElementById('dnth-p-lbl-3');
			var subjEl = document.getElementById('dnth-p-subject');
			var styleEl = document.getElementById('dnth-p-style');
			var extraEl = document.getElementById('dnth-p-extra');
			var outEl = document.getElementById('dnth-p-output');
			var copyBtn = document.getElementById('dnth-p-copy-btn');
			var copyLabel = document.getElementById('dnth-p-copy-label');
			var usageNumEl = document.getElementById('dnth-prb-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-prb-faq details.dnth-pfaq-item');

			var mode = 'text';
			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $prb_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_prb_usage', '1');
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

			function buildPrompt() {
				var s = (subjEl ? subjEl.value.trim() : '') || 'your subject';
				var st = (styleEl ? styleEl.value.trim() : '') || 'clean and clear';
				var ex = (extraEl ? extraEl.value.trim() : '') || 'well-structured output';

				if (mode === 'image') {
					if (hintEl) hintEl.textContent = 'Subject, visual mood & composition details';
					if (lbl1) lbl1.textContent = 'Main Subject & Setting';
					if (lbl2) lbl2.textContent = 'Visual Style & Lighting';
					if (lbl3) lbl3.textContent = 'Framing & Aspect Ratio';
					if (outEl) {
						outEl.value = s + ', ' + st + ' lighting and mood, composed with ' + ex + ', crisp detail, balanced composition.';
					}
					return;
				}

				if (mode === 'video') {
					if (hintEl) hintEl.textContent = 'Scene action, lighting mood & camera motion';
					if (lbl1) lbl1.textContent = 'Scene Action & Setting';
					if (lbl2) lbl2.textContent = 'Mood & Lighting';
					if (lbl3) lbl3.textContent = 'Camera Motion & Pacing';
					if (outEl) {
						outEl.value = 'Short video scene showing ' + s + '. Mood and lighting: ' + st + '. Camera movement and pacing: ' + ex + '. Smooth natural motion.';
					}
					return;
				}

				if (hintEl) hintEl.textContent = 'Structured task, tone & output format';
				if (lbl1) lbl1.textContent = 'Topic or Task';
				if (lbl2) lbl2.textContent = 'Tone or Style';
				if (lbl3) lbl3.textContent = 'Output Format & Audience';
				if (outEl) {
					outEl.value = 'Create ' + s + '. Keep the tone ' + st + ' and format the response as ' + ex + '.';
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-pmode') || 'text';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');

					if (mode === 'image') {
						if (subjEl) subjEl.value = 'Minimalist desk workspace by a sunlit window with a laptop and ceramic mug';
						if (styleEl) styleEl.value = 'warm natural daylight, editorial photography';
						if (extraEl) extraEl.value = 'medium wide shot, 16:9 composition';
					} else if (mode === 'video') {
						if (subjEl) subjEl.value = 'Barista pouring steamed milk into a cup in a quiet morning cafe';
						if (styleEl) styleEl.value = 'soft golden morning light, calm atmosphere';
						if (extraEl) extraEl.value = 'slow push-in shot, steady unhurried pacing';
					} else {
						if (subjEl) subjEl.value = 'Weekly newsletter outline on practical productivity habits';
						if (styleEl) styleEl.value = 'clear, concise, and friendly';
						if (extraEl) extraEl.value = 'bulleted sections for busy creators';
					}
					buildPrompt();
				});
			});

			[subjEl, styleEl, extraEl].forEach(function(el) {
				if (el) el.addEventListener('input', buildPrompt);
			});

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					bumpUsage();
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

			buildPrompt();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();