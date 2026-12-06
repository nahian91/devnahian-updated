<?php
/**
 * Template Name: Tool - Daily Focus & Task Priority Planner
 * Description: Client-side daily focus and task priority planner with top priorities, secondary task queue, focus block notes, one-click plan copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_dfp_slug   = 'daily_focus_task_planner';
$dnth_dfp_option = 'dnth_tool_usage_' . $dnth_dfp_slug;
$dnth_dfp_base   = 3150;

if ( false === get_option( $dnth_dfp_option ) ) {
	add_option( $dnth_dfp_option, $dnth_dfp_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_dfp_usage'] ) && '1' === $_POST['dnth_bump_dfp_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_dfp_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_dfp_option, $dnth_dfp_base );
		if ( $current < $dnth_dfp_base ) {
			$current = $dnth_dfp_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_dfp_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Daily Focus & Task Priority Planner', 'devnahian' );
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
$server_dfp_count = max( $dnth_dfp_base, (int) get_option( $dnth_dfp_option, $dnth_dfp_base ) );
$dfp_usage_nonce  = wp_create_nonce( 'dnth_dfp_usage_nonce' );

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
				'Plans top 3 daily priorities alongside focus block minutes',
				'Organizes supporting tasks one per line with live checklist summary',
				'Includes distraction/session notes and one-click plan copy',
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
						'text'  => 'Yes. Enter any focus block duration in minutes (such as 25, 45, or 50 minutes) to match your preferred rhythm.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my daily plans or tasks stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Planning runs locally inside your browser; only an anonymous usage counter increments when you copy your plan.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom productivity tools or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, productivity utilities, or WordPress development, reach out via the contact page.',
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
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-dfp-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-dfp-card {
				padding: 18px;
			}
		}
		.dnth-dfp-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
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
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
		}
		.dnth-dfp-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-dfp-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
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
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-dfp-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-dfp-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 13px;
		}
		.dnth-dfp-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-dfp-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}
		@media (max-width: 560px) {
			.dnth-dfp-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-dfp-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 12px;
		}
		.dnth-dfp-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-dfp-input,
		.dnth-dfp-textarea {
			width: 100%;
			border-radius: 8px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 12.8px;
			font-weight: 600;
		}
		.dnth-dfp-input {
			height: 35px;
			padding: 0 10px;
		}
		.dnth-dfp-textarea {
			min-height: 92px;
			padding: 9px 10px;
			line-height: 1.55;
			resize: vertical;
			font-family: inherit;
		}
		.dnth-dfp-input:focus,
		.dnth-dfp-textarea:focus,
		.dnth-dfp-out-area:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-dfp-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-dfp-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-dfp-copy:hover {
			background: #0284c7;
		}
		.dnth-dfp-copy.is-copied {
			background: #15803d;
		}
		.dnth-dfp-out-area {
			width: 100%;
			min-height: 340px;
			padding: 14px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.4px;
			line-height: 1.65;
			resize: vertical;
		}

		/* SEO & FAQ */
		.dnth-dfp-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-dfp-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-dfp-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-dfp-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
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

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-dffaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-dffaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-dffaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-dffaq-item summary {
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
		.dnth-dffaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-dffaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-dffaq-q-icon {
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
		.dnth-dffaq-item[open] .dnth-dffaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-dffaq-chevron {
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
		.dnth-dffaq-item[open] .dnth-dffaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-dffaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-dffaq-answer {
				padding: 0 16px 16px 18px;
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
			border-radius: 12px;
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
						<span class="dnth-dfp-pill"><?php esc_html_e( 'Focus & Priorities', 'devnahian' ); ?></span>
						<span class="dnth-dfp-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-dfp-pill is-green" title="<?php esc_attr_e( 'Total daily plans copied', 'devnahian' ); ?>">
							<span class="dnth-dfp-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-dfp-usage-num"><?php echo esc_html( number_format_i18n( $server_dfp_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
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
							<button type="button" class="dnth-dfp-copy" id="dnth-f-copy-btn">
								<span id="dnth-f-copy-label"><?php esc_html_e( 'Copy Plan', 'devnahian' ); ?></span>
							</button>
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
							<li><strong><?php esc_html_e( 'Set Focus Block & Supporting Tasks:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pick a focus block duration and list smaller supporting tasks one per line.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'Yes. Enter any minute value in Focus Block to match your preferred session length.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'Yes. If you need custom web tools, productivity utilities, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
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
			var p1El = document.getElementById('dnth-f-p1');
			var p2El = document.getElementById('dnth-f-p2');
			var p3El = document.getElementById('dnth-f-p3');
			var tasksEl = document.getElementById('dnth-f-tasks');
			var noteEl = document.getElementById('dnth-f-note');
			var outEl = document.getElementById('dnth-f-output');
			var copyBtn = document.getElementById('dnth-f-copy-btn');
			var copyLabel = document.getElementById('dnth-f-copy-label');
			var usageNumEl = document.getElementById('dnth-dfp-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-dfp-faq details.dnth-dffaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $dfp_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_dfp_usage', '1');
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

			function renderPlan() {
				if (!outEl) return;
				var heading = (dateEl ? dateEl.value.trim() : '') || 'Today’s Focus Plan';
				var mins = Math.max(5, parseInt(minsEl ? minsEl.value : 45, 10) || 45);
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

			[dateEl, minsEl, p1El, p2El, p3El, tasksEl, noteEl].forEach(function(el) {
				if (el) el.addEventListener('input', renderPlan);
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
							if (copyLabel) copyLabel.textContent = 'Copy Plan';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(outEl.value).then(done).catch(function() { done(); });
					} else {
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