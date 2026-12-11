<?php
/**
 * Template Name: Tool - Daily Focus & Task Priority Planner
 * Description: Client-side daily focus and task priority planner with top priorities, focus block presets, task queue, guardrail notes, one-click plan copy, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Daily Focus & Task Priority Planner', 'devnahian' );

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
			'applicationCategory' => 'ProductivityApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Plans top 3 daily priorities alongside focus block minutes and presets',
				'Organizes supporting tasks one per line with live checklist summary',
				'Includes distraction/session guardrail notes and one-click plan copy',
				'Zero server upload browser-only daily planner',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'Why limit Top Daily Priorities to three main items?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Focusing on a small set of high-impact priorities keeps your day realistic and helps ensure critical work actually gets finished.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How should I enter my secondary tasks?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Enter one task per line in the Supporting Tasks box; each non-empty line appears cleanly in your formatted daily plan.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I adjust the focus block length to fit my work style?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Enter any focus block duration in minutes (such as 25, 45, 60, or 90 minutes) to match your preferred rhythm.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my daily plans or tasks stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Planning runs locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom productivity tools or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom web tools, productivity utilities, or WordPress development.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-dfp-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-dfp-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-dfp-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-dfp-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-dfp-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-dfp-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-dfp-pill {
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
		.dnth-dfp-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-dfp-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-dfp-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-dfp-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-dfp-panel {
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
			.dnth-dfp-panel {
				padding: 15px;
				border-radius: 16px;
				gap: 12px;
			}
		}
		.dnth-dfp-panel h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-dfp-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-dfp-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-dfp-field {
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
		.dnth-dfp-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-dfp-presets {
			display: flex;
			gap: 7px;
			flex-wrap: wrap;
		}
		.dnth-dfp-chip {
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
		.dnth-dfp-chip:hover,
		.dnth-dfp-chip.is-active {
			border-color: #0284c7;
			color: #ffffff;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
		}
		.dnth-dfp-input,
		.dnth-dfp-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
			font-family: inherit;
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-dfp-input {
			height: 40px;
			padding: 0 11px;
		}
		.dnth-dfp-textarea {
			min-height: 92px;
			padding: 10px 12px;
			line-height: 1.55;
			resize: vertical;
		}
		.dnth-dfp-input:focus,
		.dnth-dfp-textarea:focus,
		.dnth-dfp-out-area:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-dfp-summary-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			background: #0f172a;
			color: #f8fafc;
			border-radius: 14px;
			padding: 12px 15px;
			font-size: 12px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-dfp-summary-bar span {
			color: #7dd3fc;
		}
		.dnth-dfp-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-dfp-out-actions {
			display: flex;
			align-items: center;
			gap: 8px;
		}
		@media (max-width: 480px) {
			.dnth-dfp-out-actions {
				width: 100%;
			}
		}
		.dnth-dfp-reset {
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
		.dnth-dfp-reset:hover {
			border-color: #0f172a;
			color: #0f172a;
		}
		.dnth-dfp-copy {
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
			.dnth-dfp-reset,
			.dnth-dfp-copy {
				flex: 1 1 auto;
			}
		}
		.dnth-dfp-copy:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-dfp-copy.is-copied {
			background: #15803d;
		}
		.dnth-dfp-out-area {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 330px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) {
			.dnth-dfp-out-area {
				min-height: 260px;
				padding: 13px;
				font-size: 12px;
			}
		}
		.dnth-dfp-out-area:focus {
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}

		/* SEO & FAQ */
		.dnth-dfp-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-dfp-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-dfp-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-dfp-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-dfp-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-dfp-seo-card p,
		.dnth-dfp-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-dfp-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-dfp-seo-card ol,
		.dnth-dfp-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-dfp-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-dffaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-dffaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-dffaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-dffaq-item summary {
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
			.dnth-dffaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-dffaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-dffaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-dffaq-q-icon {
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
		.dnth-dffaq-item[open] .dnth-dffaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-dffaq-chevron {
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
		.dnth-dffaq-item[open] .dnth-dffaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-dffaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-dffaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-dffaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-dffaq-cta-box {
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
		.dnth-dffaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-dffaq-cta-btn {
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
		.dnth-dffaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Plan top daily priorities, focus block minutes, and supporting tasks with one-click copy locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-dfp-wrap">
		<div class="dnth-container">
			<div class="dnth-dfp-card">
				<div class="dnth-dfp-topbar">
					<div class="dnth-dfp-pills">
						<span class="dnth-dfp-pill"><?php esc_html_e( 'Focus & Priorities Pro', 'devnahian' ); ?></span>
						<span class="dnth-dfp-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-dfp-note"><?php esc_html_e( 'Top 3 priorities, focus blocks & tasks', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-dfp-grid">
					<div class="dnth-dfp-panel">
						<h2><?php esc_html_e( 'Today’s Plan Inputs', 'devnahian' ); ?></h2>

						<div class="dnth-dfp-row-2">
							<div class="dnth-dfp-field">
								<label for="dnth-f-date"><?php esc_html_e( 'Day / Label', 'devnahian' ); ?></label>
								<input type="text" id="dnth-f-date" class="dnth-dfp-input" value="Today’s Focus Plan" />
							</div>
							<div class="dnth-dfp-field">
								<label for="dnth-f-mins"><?php esc_html_e( 'Focus Block (min)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-f-mins" class="dnth-dfp-input" min="5" max="240" value="45" />
							</div>
						</div>

						<div class="dnth-dfp-presets" role="group" aria-label="<?php esc_attr_e( 'Focus block presets', 'devnahian' ); ?>">
							<button type="button" class="dnth-dfp-chip" data-mins="25">25m Sprint</button>
							<button type="button" class="dnth-dfp-chip is-active" data-mins="45">45m Block</button>
							<button type="button" class="dnth-dfp-chip" data-mins="60">60m Deep</button>
							<button type="button" class="dnth-dfp-chip" data-mins="90">90m Session</button>
						</div>

						<div class="dnth-dfp-field">
							<label for="dnth-f-p1"><?php esc_html_e( 'Priority #1 (Must-Do)', 'devnahian' ); ?></label>
							<input type="text" id="dnth-f-p1" class="dnth-dfp-input" value="Ship core feature or main deliverable" />
						</div>

						<div class="dnth-dfp-field">
							<label for="dnth-f-p2"><?php esc_html_e( 'Priority #2', 'devnahian' ); ?></label>
							<input type="text" id="dnth-f-p2" class="dnth-dfp-input" value="Review open feedback and test edge cases" />
						</div>

						<div class="dnth-dfp-field">
							<label for="dnth-f-p3"><?php esc_html_e( 'Priority #3', 'devnahian' ); ?></label>
							<input type="text" id="dnth-f-p3" class="dnth-dfp-input" value="Clear inbox and prep tomorrow’s top task" />
						</div>

						<div class="dnth-dfp-field">
							<label for="dnth-f-tasks"><?php esc_html_e( 'Supporting Tasks (One Per Line)', 'devnahian' ); ?></label>
							<textarea id="dnth-f-tasks" class="dnth-dfp-textarea" aria-label="<?php esc_attr_e( 'Supporting tasks one per line', 'devnahian' ); ?>"><?php echo esc_textarea( "Update documentation notes\nCheck mobile layout spacing\nSend status update" ); ?></textarea>
						</div>

						<div class="dnth-dfp-field">
							<label for="dnth-f-note"><?php esc_html_e( 'Focus Note / Guardrail', 'devnahian' ); ?></label>
							<input type="text" id="dnth-f-note" class="dnth-dfp-input" value="Finish Priority #1 before opening non-urgent chats." />
						</div>
					</div>

					<div class="dnth-dfp-panel">
						<div class="dnth-dfp-out-head">
							<h2><?php esc_html_e( 'Formatted Daily Plan', 'devnahian' ); ?></h2>
							<div class="dnth-dfp-out-actions">
								<button type="button" class="dnth-dfp-reset" id="dnth-f-reset-btn"><?php esc_html_e( 'Rebuild', 'devnahian' ); ?></button>
								<button type="button" class="dnth-dfp-copy" id="dnth-f-copy-btn">
									<span id="dnth-f-copy-label"><?php esc_html_e( 'Copy Plan', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>

						<div class="dnth-dfp-summary-bar" id="dnth-f-summary-bar">
							<span>0 Priorities</span>
							<span>0 Tasks</span>
							<span>0m Est.</span>
						</div>

						<textarea id="dnth-f-output" class="dnth-dfp-out-area" aria-label="<?php esc_attr_e( 'Formatted daily focus plan output', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-dfp-seo">
				<div class="dnth-dfp-seo-grid">
					<div class="dnth-dfp-seo-card">
						<h2><?php esc_html_e( 'How to Plan a Focused Day', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Top 3 Priorities:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose the three outcomes that matter most today, starting with your #1 must-do.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Set Focus Block & Supporting Tasks:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pick a focus block duration or preset and list smaller supporting tasks one per line.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy Your Plan:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Copy Plan to keep your checklist in your notes, doc, or task app.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-dfp-seo-card">
						<h2><?php esc_html_e( 'Prioritization & Focus Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Protect Your First Focus Block:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Give Priority #1 uninterrupted time early before reacting to messages.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Supporting Lists Manageable:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Move overflow items to another day rather than overloading a single schedule.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Write a Clear Guardrail:', 'devnahian' ); ?></strong> <?php esc_html_e( 'A short reminder helps you spot distractions when switching between tasks.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-dfp-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-dffaq-list" id="dnth-dfp-faq">
						<details class="dnth-dffaq-item" open>
							<summary>
								<span class="dnth-dffaq-q-left">
									<span class="dnth-dffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
									</span>
									<span><?php esc_html_e( 'Why limit Top Daily Priorities to three main items?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dffaq-answer">
								<p><?php esc_html_e( 'A focused set of priorities keeps your day realistic and helps ensure high-value work gets finished.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dffaq-item">
							<summary>
								<span class="dnth-dffaq-q-left">
									<span class="dnth-dffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'How should I enter my secondary tasks?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dffaq-answer">
								<p><?php esc_html_e( 'Type one task per line in Supporting Tasks and each non-empty line becomes a checklist item.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dffaq-item">
							<summary>
								<span class="dnth-dffaq-q-left">
									<span class="dnth-dffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I adjust the focus block length to fit my work style?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dffaq-answer">
								<p><?php esc_html_e( 'Yes. Enter any minute value in Focus Block or pick a preset to match your preferred session length.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dffaq-item">
							<summary>
								<span class="dnth-dffaq-q-left">
									<span class="dnth-dffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my daily plans or tasks stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dffaq-answer">
								<p><?php esc_html_e( 'No. Planning runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dffaq-item">
							<summary>
								<span class="dnth-dffaq-q-left">
									<span class="dnth-dffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom productivity tools or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dffaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom web tools, productivity utilities, or WordPress development.', 'devnahian' ); ?></p>
								<div class="dnth-dffaq-cta-box">
									<span class="dnth-dffaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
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
			var dateEl = document.getElementById('dnth-f-date');
			var minsEl = document.getElementById('dnth-f-mins');
			var presetChips = document.querySelectorAll('.dnth-dfp-chip');
			var p1El = document.getElementById('dnth-f-p1');
			var p2El = document.getElementById('dnth-f-p2');
			var p3El = document.getElementById('dnth-f-p3');
			var tasksEl = document.getElementById('dnth-f-tasks');
			var noteEl = document.getElementById('dnth-f-note');
			var summaryBar = document.getElementById('dnth-f-summary-bar');
			var resetBtn = document.getElementById('dnth-f-reset-btn');
			var outEl = document.getElementById('dnth-f-output');
			var copyBtn = document.getElementById('dnth-f-copy-btn');
			var copyLabel = document.getElementById('dnth-f-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-dfp-faq details.dnth-dffaq-item');

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function syncPresetButtons(mins) {
				presetChips.forEach(function(chip) {
					var val = parseInt(chip.getAttribute('data-mins') || '0', 10);
					if (val === mins) chip.classList.add('is-active');
					else chip.classList.remove('is-active');
				});
			}

			function formatDurationLabel(totalMins) {
				if (totalMins < 60) return totalMins + 'm';
				var h = Math.floor(totalMins / 60);
				var m = totalMins % 60;
				return m > 0 ? (h + 'h ' + m + 'm') : (h + 'h');
			}

			function renderPlan() {
				if (!outEl) return;
				var heading = (dateEl ? dateEl.value.trim() : '') || 'Today’s Focus Plan';
				var mins = Math.max(5, Math.min(240, parseInt(minsEl ? minsEl.value : 45, 10) || 45));
				syncPresetButtons(mins);

				var priorities = [
					p1El ? p1El.value.trim() : '',
					p2El ? p2El.value.trim() : '',
					p3El ? p3El.value.trim() : ''
				].filter(Boolean);

				var tasks = (tasksEl ? tasksEl.value : '')
					.split(/\r?\n/)
					.map(function(l) { return l.trim().replace(/^[-*•\[\]xX\s]+/, ''); })
					.filter(Boolean);

				var note = (noteEl ? noteEl.value.trim() : '');
				var estTotalMins = priorities.length * mins;

				if (summaryBar) {
					summaryBar.innerHTML =
						'<span>' + priorities.length + (priorities.length === 1 ? ' Priority' : ' Priorities') + '</span>' +
						'<span>' + tasks.length + (tasks.length === 1 ? ' Task' : ' Tasks') + '</span>' +
						'<span>' + formatDurationLabel(estTotalMins) + ' Focus</span>';
				}

				var lines = [
					heading,
					'Focus Block: ' + mins + ' minutes',
					'',
					'TOP PRIORITIES'
				];

				if (priorities.length) {
					priorities.forEach(function(pr, idx) {
						lines.push((idx + 1) + '. [ ] ' + pr);
					});
				} else {
					lines.push('1. [ ] Add your top priority');
				}

				lines.push('', 'SUPPORTING TASKS');
				if (tasks.length) {
					tasks.forEach(function(tk) {
						lines.push('- [ ] ' + tk);
					});
				} else {
					lines.push('- [ ] None listed');
				}

				if (note) {
					lines.push('', 'GUARDRAIL / NOTE', note);
				}

				outEl.value = lines.join('\n');
			}

			presetChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					var val = parseInt(chip.getAttribute('data-mins') || '45', 10);
					if (minsEl) minsEl.value = String(val);
					renderPlan();
				});
			});

			[dateEl, minsEl, p1El, p2El, p3El, tasksEl, noteEl].forEach(function(el) {
				if (el) el.addEventListener('input', renderPlan);
			});

			if (resetBtn) {
				resetBtn.addEventListener('click', renderPlan);
			}

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value.trim()) return;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Plan';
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

			renderPlan();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();