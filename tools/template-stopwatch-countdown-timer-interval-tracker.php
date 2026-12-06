<?php
/**
 * Template Name: Tool - Stopwatch, Countdown Timer & Interval Tracker
 * Description: Client-side stopwatch with lap splits, countdown timer, and interval round tracker with one-click log copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_sct_slug   = 'stopwatch_countdown_interval_tr';
$dnth_sct_option = 'dnth_tool_usage_' . $dnth_sct_slug;
$dnth_sct_base   = 3890;

if ( false === get_option( $dnth_sct_option ) ) {
	add_option( $dnth_sct_option, $dnth_sct_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_sct_usage'] ) && '1' === $_POST['dnth_bump_sct_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_sct_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_sct_option, $dnth_sct_base );
		if ( $current < $dnth_sct_base ) {
			$current = $dnth_sct_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_sct_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Stopwatch, Countdown Timer & Interval Tracker', 'devnahian' );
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
$server_sct_count = max( $dnth_sct_base, (int) get_option( $dnth_sct_option, $dnth_sct_base ) );
$sct_usage_nonce  = wp_create_nonce( 'dnth_sct_usage_nonce' );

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
				'Stopwatch with start, pause, reset, and lap split recording',
				'Countdown timer with custom minutes and seconds',
				'Repeating interval round tracker with work and rest durations',
				'One-click session log copy with zero server upload',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How do I switch between the stopwatch, countdown timer, and interval tracker?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Select Stopwatch, Countdown, or Interval in the mode bar at the top of the workspace.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does the interval round tracker work?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Set your work seconds, rest seconds, and total rounds, then start to step automatically through each work and rest phase.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does the timer keep running if I switch browser tabs?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It uses timestamp math so elapsed and remaining time stay aligned with real clock time while the page stays open.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my lap splits or timer sessions stored on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All timing and lap records stay locally in your browser; only an anonymous usage counter increments when you copy.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom productivity tools or WordPress development?',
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
		.dnth-sct-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-sct-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-sct-card {
				padding: 18px;
			}
		}
		.dnth-sct-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-sct-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-sct-pill {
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
		.dnth-sct-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-sct-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-sct-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode Bar */
		.dnth-sct-bar {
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
		.dnth-sct-modes {
			display: inline-flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-sct-mode-btn {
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
		.dnth-sct-mode-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-sct-mode-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Grid */
		.dnth-sct-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-sct-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-sct-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-sct-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-sct-clock-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 22px 18px;
			text-align: center;
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.dnth-sct-phase {
			font-size: 12px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #0284c7;
		}
		.dnth-sct-clock {
			font-size: 2.3rem;
			font-weight: 900;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			line-height: 1.2;
		}
		.dnth-sct-ctrl-row {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			justify-content: center;
		}
		.dnth-sct-btn-dark {
			padding: 9px 16px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-sct-btn-dark:hover {
			background: #0284c7;
		}
		.dnth-sct-btn-light {
			padding: 9px 14px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-sct-btn-light:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-sct-btn-light.is-copied {
			background: #15803d;
			border-color: #15803d;
			color: #ffffff;
		}
		.dnth-sct-row-2,
		.dnth-sct-row-3 {
			display: grid;
			gap: 10px;
		}
		.dnth-sct-row-2 {
			grid-template-columns: 1fr 1fr;
		}
		.dnth-sct-row-3 {
			grid-template-columns: repeat(3, 1fr);
		}
		@media (max-width: 560px) {
			.dnth-sct-row-2,
			.dnth-sct-row-3 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-sct-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 11px 13px;
		}
		.dnth-sct-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-sct-input {
			width: 100%;
			height: 36px;
			padding: 0 10px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 700;
		}
		.dnth-sct-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-sct-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-sct-log {
			width: 100%;
			min-height: 220px;
			padding: 13px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.6;
			resize: vertical;
		}

		/* SEO & FAQ */
		.dnth-sct-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-sct-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-sct-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-sct-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-sct-seo-card p,
		.dnth-sct-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-sct-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-sct-seo-card ol,
		.dnth-sct-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-sct-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-scfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-scfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-scfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-scfaq-item summary {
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
		.dnth-scfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-scfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-scfaq-q-icon {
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
		.dnth-scfaq-item[open] .dnth-scfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-scfaq-chevron {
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
		.dnth-scfaq-item[open] .dnth-scfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-scfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-scfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-scfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-scfaq-cta-box {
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
		.dnth-scfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-scfaq-cta-btn {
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
		.dnth-scfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Use a stopwatch with lap splits, a countdown timer, or a repeating interval tracker locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-sct-wrap">
		<div class="dnth-container">
			<div class="dnth-sct-card">
				<div class="dnth-sct-topbar">
					<div class="dnth-sct-pills">
						<span class="dnth-sct-pill"><?php esc_html_e( 'Timer & Intervals', 'devnahian' ); ?></span>
						<span class="dnth-sct-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-sct-pill is-green" title="<?php esc_attr_e( 'Total timer logs copied', 'devnahian' ); ?>">
							<span class="dnth-sct-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-sct-usage-num"><?php echo esc_html( number_format_i18n( $server_sct_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-sct-note"><?php esc_html_e( 'Stopwatch, countdown & interval rounds', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-sct-bar">
					<div class="dnth-sct-modes" role="group" aria-label="<?php esc_attr_e( 'Timer mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-sct-mode-btn is-active" data-tmode="stopwatch">Stopwatch</button>
						<button type="button" class="dnth-sct-mode-btn" data-tmode="countdown">Countdown</button>
						<button type="button" class="dnth-sct-mode-btn" data-tmode="interval">Interval</button>
					</div>
					<span class="dnth-sct-note" id="dnth-t-status-note"><?php esc_html_e( 'Ready', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-sct-grid">
					<div class="dnth-sct-panel">
						<div class="dnth-sct-clock-box">
							<div class="dnth-sct-phase" id="dnth-t-phase">Stopwatch</div>
							<div class="dnth-sct-clock" id="dnth-t-display">00:00.0</div>
						</div>

						<div class="dnth-sct-ctrl-row">
							<button type="button" class="dnth-sct-btn-dark" id="dnth-t-start-btn">Start</button>
							<button type="button" class="dnth-sct-btn-light" id="dnth-t-lap-btn">Lap</button>
							<button type="button" class="dnth-sct-btn-light" id="dnth-t-reset-btn">Reset</button>
						</div>

						<!-- Countdown Setup -->
						<div class="dnth-sct-row-2" id="dnth-t-cd-cfg" style="display:none;">
							<div class="dnth-sct-field">
								<label for="dnth-t-cd-min"><?php esc_html_e( 'Minutes', 'devnahian' ); ?></label>
								<input type="number" id="dnth-t-cd-min" class="dnth-sct-input" min="0" max="999" value="5" />
							</div>
							<div class="dnth-sct-field">
								<label for="dnth-t-cd-sec"><?php esc_html_e( 'Seconds', 'devnahian' ); ?></label>
								<input type="number" id="dnth-t-cd-sec" class="dnth-sct-input" min="0" max="59" value="0" />
							</div>
						</div>

						<!-- Interval Setup -->
						<div class="dnth-sct-row-3" id="dnth-t-int-cfg" style="display:none;">
							<div class="dnth-sct-field">
								<label for="dnth-t-work-s"><?php esc_html_e( 'Work (sec)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-t-work-s" class="dnth-sct-input" min="5" max="3600" value="45" />
							</div>
							<div class="dnth-sct-field">
								<label for="dnth-t-rest-s"><?php esc_html_e( 'Rest (sec)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-t-rest-s" class="dnth-sct-input" min="0" max="3600" value="15" />
							</div>
							<div class="dnth-sct-field">
								<label for="dnth-t-rounds"><?php esc_html_e( 'Rounds', 'devnahian' ); ?></label>
								<input type="number" id="dnth-t-rounds" class="dnth-sct-input" min="1" max="99" value="4" />
							</div>
						</div>
					</div>

					<div class="dnth-sct-panel">
						<div class="dnth-sct-out-head">
							<h2><?php esc_html_e( 'Splits & Session Log', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-sct-btn-light" id="dnth-t-copy-btn">
								<span id="dnth-t-copy-label"><?php esc_html_e( 'Copy Log', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-t-log" class="dnth-sct-log" aria-label="<?php esc_attr_e( 'Stopwatch lap splits and session log', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-sct-seo">
				<div class="dnth-sct-seo-grid">
					<div class="dnth-sct-seo-card">
						<h2><?php esc_html_e( 'How to Use Stopwatch, Countdown & Intervals', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose a Timer Mode:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Switch between Stopwatch for elapsed timing and splits, Countdown for a set duration, or Interval for rounds.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Set Durations When Needed:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Adjust minutes/seconds for Countdown or work/rest/rounds for Interval mode.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Start, Record & Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use Start, Lap, and Reset controls, then copy your log when done.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-sct-seo-card">
						<h2><?php esc_html_e( 'Focused Timing Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Intervals Realistic:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pair focused work blocks with short rest breaks you can sustain across all rounds.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Log Splits for Comparisons:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Recording laps makes it easier to compare tasks, drills, or study segments.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Durations Before Starting:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Confirm minutes, seconds, or round counts before pressing Start.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-sct-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-scfaq-list" id="dnth-sct-faq">
						<details class="dnth-scfaq-item" open>
							<summary>
								<span class="dnth-scfaq-q-left">
									<span class="dnth-scfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I switch between the stopwatch, countdown timer, and interval tracker?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-scfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-scfaq-answer">
								<p><?php esc_html_e( 'Click Stopwatch, Countdown, or Interval in the mode bar at the top.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-scfaq-item">
							<summary>
								<span class="dnth-scfaq-q-left">
									<span class="dnth-scfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the interval round tracker work?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-scfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-scfaq-answer">
								<p><?php esc_html_e( 'Set work seconds, rest seconds, and rounds, then start to cycle through each round automatically.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-scfaq-item">
							<summary>
								<span class="dnth-scfaq-q-left">
									<span class="dnth-scfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Does the timer keep running if I switch browser tabs?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-scfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-scfaq-answer">
								<p><?php esc_html_e( 'Yes, elapsed and remaining durations are computed from clock timestamps while the page remains open.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-scfaq-item">
							<summary>
								<span class="dnth-scfaq-q-left">
									<span class="dnth-scfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my lap splits or timer sessions stored on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-scfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-scfaq-answer">
								<p><?php esc_html_e( 'No. Everything stays locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-scfaq-item">
							<summary>
								<span class="dnth-scfaq-q-left">
									<span class="dnth-scfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom productivity tools or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-scfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-scfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, interactive utilities, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-scfaq-cta-box">
									<span class="dnth-scfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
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
			var modeBtns = document.querySelectorAll('.dnth-sct-mode-btn');
			var phaseEl = document.getElementById('dnth-t-phase');
			var clockEl = document.getElementById('dnth-t-display');
			var statusNoteEl = document.getElementById('dnth-t-status-note');

			var startBtn = document.getElementById('dnth-t-start-btn');
			var lapBtn = document.getElementById('dnth-t-lap-btn');
			var resetBtn = document.getElementById('dnth-t-reset-btn');

			var cdCfg = document.getElementById('dnth-t-cd-cfg');
			var cdMinEl = document.getElementById('dnth-t-cd-min');
			var cdSecEl = document.getElementById('dnth-t-cd-sec');

			var intCfg = document.getElementById('dnth-t-int-cfg');
			var workSEl = document.getElementById('dnth-t-work-s');
			var restSEl = document.getElementById('dnth-t-rest-s');
			var roundsEl = document.getElementById('dnth-t-rounds');

			var logEl = document.getElementById('dnth-t-log');
			var copyBtn = document.getElementById('dnth-t-copy-btn');
			var copyLabel = document.getElementById('dnth-t-copy-label');
			var usageNumEl = document.getElementById('dnth-sct-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-sct-faq details.dnth-scfaq-item');

			var mode = 'stopwatch';
			var running = false;
			var lastTick = 0;
			var elapsedMs = 0;
			var cdRemainingMs = 300000;
			var intElapsedMs = 0;
			var laps = [];
			var timerId = null;

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $sct_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_sct_usage', '1');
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

			function fmtTenths(ms) {
				var totalTenths = Math.max(0, Math.floor(ms / 100));
				var tenths = totalTenths % 10;
				var totalSecs = Math.floor(totalTenths / 10);
				var secs = totalSecs % 60;
				var mins = Math.floor(totalSecs / 60);
				return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0') + '.' + tenths;
			}

			function getCdTotalMs() {
				var m = Math.max(0, parseInt(cdMinEl ? cdMinEl.value : 5, 10) || 0);
				var s = Math.max(0, Math.min(59, parseInt(cdSecEl ? cdSecEl.value : 0, 10) || 0));
				return (m * 60 + s) * 1000;
			}

			function getIntervalState() {
				var workMs = Math.max(1000, (parseInt(workSEl ? workSEl.value : 45, 10) || 45) * 1000);
				var restMs = Math.max(0, (parseInt(restSEl ? restSEl.value : 15, 10) || 15) * 1000);
				var rounds = Math.max(1, parseInt(roundsEl ? roundsEl.value : 4, 10) || 4);
				var cycleMs = workMs + restMs;
				var totalSessionMs = cycleMs * rounds;

				if (intElapsedMs >= totalSessionMs) {
					return { done: true, round: rounds, rounds: rounds, phase: 'Completed', remMs: 0 };
				}
				var rIdx = Math.floor(intElapsedMs / cycleMs);
				var inCycle = intElapsedMs % cycleMs;
				if (inCycle < workMs || restMs === 0) {
					return { done: false, round: rIdx + 1, rounds: rounds, phase: 'Work', remMs: workMs - inCycle };
				}
				return { done: false, round: rIdx + 1, rounds: rounds, phase: 'Rest', remMs: cycleMs - inCycle };
			}

			function renderClock() {
				if (mode === 'countdown') {
					if (phaseEl) phaseEl.textContent = 'Countdown';
					if (clockEl) clockEl.textContent = fmtTenths(cdRemainingMs);
				} else if (mode === 'interval') {
					var st = getIntervalState();
					if (phaseEl) phaseEl.textContent = st.phase + ' • Round ' + st.round + '/' + st.rounds;
					if (clockEl) clockEl.textContent = fmtTenths(st.remMs);
				} else {
					if (phaseEl) phaseEl.textContent = 'Stopwatch';
					if (clockEl) clockEl.textContent = fmtTenths(elapsedMs);
				}
				if (statusNoteEl) statusNoteEl.textContent = running ? 'Running' : 'Paused / Ready';
				if (startBtn) startBtn.textContent = running ? 'Pause' : 'Start';
			}

			function stepTick() {
				if (!running) return;
				var now = Date.now();
				var dt = Math.max(0, now - lastTick);
				lastTick = now;

				if (mode === 'stopwatch') {
					elapsedMs += dt;
				} else if (mode === 'countdown') {
					cdRemainingMs = Math.max(0, cdRemainingMs - dt);
					if (cdRemainingMs === 0) {
						running = false;
						laps.unshift('Countdown finished');
						updateLog();
					}
				} else if (mode === 'interval') {
					intElapsedMs += dt;
					var st = getIntervalState();
					if (st.done) {
						running = false;
						laps.unshift('Interval session completed (' + st.rounds + ' rounds)');
						updateLog();
					}
				}
				renderClock();
			}

			function updateLog() {
				if (logEl) logEl.value = laps.join('\n');
			}

			function setRunning(nextRun) {
				running = nextRun;
				if (running) {
					lastTick = Date.now();
					if (!timerId) {
						timerId = setInterval(stepTick, 100);
					}
				}
				renderClock();
			}

			function resetCurrentMode() {
				setRunning(false);
				if (mode === 'countdown') {
					cdRemainingMs = getCdTotalMs();
				} else if (mode === 'interval') {
					intElapsedMs = 0;
				} else {
					elapsedMs = 0;
				}
				renderClock();
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-tmode') || 'stopwatch';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					if (cdCfg) cdCfg.style.display = mode === 'countdown' ? 'grid' : 'none';
					if (intCfg) intCfg.style.display = mode === 'interval' ? 'grid' : 'none';
					if (lapBtn) lapBtn.style.display = mode === 'stopwatch' ? '' : 'none';
					resetCurrentMode();
				});
			});

			if (startBtn) {
				startBtn.addEventListener('click', function() {
					if (!running && mode === 'countdown' && cdRemainingMs <= 0) {
						cdRemainingMs = getCdTotalMs();
					}
					if (!running && mode === 'interval' && getIntervalState().done) {
						intElapsedMs = 0;
					}
					setRunning(!running);
				});
			}

			if (lapBtn) {
				lapBtn.addEventListener('click', function() {
					if (mode !== 'stopwatch') return;
					laps.unshift('Lap ' + (laps.length + 1) + ': ' + fmtTenths(elapsedMs));
					updateLog();
				});
			}

			if (resetBtn) {
				resetBtn.addEventListener('click', resetCurrentMode);
			}

			[cdMinEl, cdSecEl].forEach(function(el) {
				if (el) el.addEventListener('input', function() {
					if (mode === 'countdown' && !running) {
						cdRemainingMs = getCdTotalMs();
						renderClock();
					}
				});
			});

			[workSEl, restSEl, roundsEl].forEach(function(el) {
				if (el) el.addEventListener('input', function() {
					if (mode === 'interval' && !running) {
						intElapsedMs = 0;
						renderClock();
					}
				});
			});

			if (copyBtn && logEl) {
				copyBtn.addEventListener('click', function() {
					var txt = logEl.value || (phaseEl ? phaseEl.textContent : '') + ' — ' + (clockEl ? clockEl.textContent : '');
					if (!txt) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Log';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(txt).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			renderClock();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();