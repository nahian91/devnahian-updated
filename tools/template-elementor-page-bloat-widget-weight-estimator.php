<?php
/**
 * Template Name: Tool - Elementor Page Bloat & Widget Weight Estimator
 * Description: Client-side Elementor page bloat estimator evaluating widget count, nested containers, custom fonts, motion effects, and hero media to highlight DOM/CSS/JS weight risks with report copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_elw_slug   = 'elementor_page_bloat_estimator';
$dnth_elw_option = 'dnth_tool_usage_' . $dnth_elw_slug;
$dnth_elw_base   = 2140;

if ( false === get_option( $dnth_elw_option ) ) {
	add_option( $dnth_elw_option, $dnth_elw_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_elw_usage'] ) && '1' === $_POST['dnth_bump_elw_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_elw_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_elw_option, $dnth_elw_base );
		if ( $current < $dnth_elw_base ) {
			$current = $dnth_elw_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_elw_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Elementor Page Bloat & Widget Weight Estimator', 'devnahian' );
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
$server_elw_count = max( $dnth_elw_base, (int) get_option( $dnth_elw_option, $dnth_elw_base ) );
$elw_usage_nonce  = wp_create_nonce( 'dnth_elw_usage_nonce' );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'DeveloperApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Estimates Elementor page DOM and asset weight from widgets, containers, and media',
				'Flags entrance animations, extra font families, and above-the-fold media risks',
				'Actionable cleanup tips and one-click report copy',
				'Zero server upload browser-only layout performance estimator',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How does this tool estimate Elementor page bloat?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It models how widget count, container nesting, font families, motion effects, and hero media contribute to DOM size and rendering work, then summarizes the main bottlenecks.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does a higher widget or container count slow down pages?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Deeply nested containers and large widget counts add wrapper HTML nodes, increasing DOM size and browser layout work.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why watch out for entrance animations on above-the-fold sections?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Elements that start invisible or offset until animation triggers can delay perceived readiness or complicate first-view rendering.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my page estimates stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Calculations run locally inside your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help optimizing a heavy Elementor page?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need Elementor cleanup, container simplification, or WordPress speed optimization, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-elw-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-elw-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-elw-card {
				padding: 18px;
			}
		}
		.dnth-elw-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-elw-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-elw-pill {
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
		.dnth-elw-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-elw-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-elw-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-elw-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-elw-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-elw-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-elw-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-elw-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-elw-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-elw-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 12px 14px;
		}
		.dnth-elw-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-elw-input {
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
		.dnth-elw-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-elw-checks {
			display: flex;
			flex-direction: column;
			gap: 10px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
		}
		.dnth-elw-check {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			font-size: 13px;
			line-height: 1.45;
			font-weight: 600;
			color: #334155;
			cursor: pointer;
		}
		.dnth-elw-check input {
			margin-top: 2px;
			accent-color: #0284c7;
			width: 15px;
			height: 15px;
			flex-shrink: 0;
			cursor: pointer;
		}
		.dnth-elw-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-elw-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-elw-copy:hover {
			background: #0284c7;
		}
		.dnth-elw-copy.is-copied {
			background: #15803d;
		}
		.dnth-elw-summary-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
			display: flex;
			flex-direction: column;
			gap: 8px;
		}
		.dnth-elw-srow {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			font-size: 13px;
			padding: 5px 0;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-elw-srow:last-child {
			border-bottom: none;
		}
		.dnth-elw-srow span {
			color: #475569;
			font-weight: 600;
		}
		.dnth-elw-srow strong {
			color: #0f172a;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-elw-tips {
			margin: 0;
			padding-left: 18px;
			font-size: 13px;
			line-height: 1.6;
			color: #334155;
		}
		.dnth-elw-tips li + li {
			margin-top: 6px;
		}

		/* SEO & FAQ */
		.dnth-elw-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-elw-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-elw-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-elw-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-elw-seo-card p,
		.dnth-elw-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-elw-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-elw-seo-card ol,
		.dnth-elw-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-elw-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-ewfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-ewfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-ewfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-ewfaq-item summary {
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
		.dnth-ewfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-ewfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-ewfaq-q-icon {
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
		.dnth-ewfaq-item[open] .dnth-ewfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-ewfaq-chevron {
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
		.dnth-ewfaq-item[open] .dnth-ewfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-ewfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-ewfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-ewfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-ewfaq-cta-box {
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
		.dnth-ewfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-ewfaq-cta-btn {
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
		.dnth-ewfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Estimate widget and container bloat on Elementor pages and get practical cleanup priorities locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-elw-wrap">
		<div class="dnth-container">
			<div class="dnth-elw-card">
				<div class="dnth-elw-topbar">
					<div class="dnth-elw-pills">
						<span class="dnth-elw-pill"><?php esc_html_e( 'Elementor Bloat Estimator', 'devnahian' ); ?></span>
						<span class="dnth-elw-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-elw-pill is-green" title="<?php esc_attr_e( 'Total Elementor bloat estimates copied', 'devnahian' ); ?>">
							<span class="dnth-elw-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-elw-usage-num"><?php echo esc_html( number_format_i18n( $server_elw_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-elw-note"><?php esc_html_e( 'Quick structural check for page builders', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-elw-grid">
					<div class="dnth-elw-panel">
						<h2><?php esc_html_e( 'Page Structure Inputs', 'devnahian' ); ?></h2>

						<div class="dnth-elw-row-2">
							<div class="dnth-elw-field">
								<label for="dnth-w-widgets"><?php esc_html_e( 'Widgets on Page', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-widgets" class="dnth-elw-input" min="0" value="35" />
							</div>
							<div class="dnth-elw-field">
								<label for="dnth-w-containers"><?php esc_html_e( 'Containers / Sections', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-containers" class="dnth-elw-input" min="0" value="14" />
							</div>
						</div>

						<div class="dnth-elw-field">
							<label for="dnth-w-fonts"><?php esc_html_e( 'Custom / Google Font Families', 'devnahian' ); ?></label>
							<input type="number" id="dnth-w-fonts" class="dnth-elw-input" min="1" max="15" value="2" />
						</div>

						<div class="dnth-elw-checks">
							<label class="dnth-elw-check">
								<input type="checkbox" id="dnth-w-anim" checked />
								<span><?php esc_html_e( 'Entrance / motion animations enabled on widgets', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-elw-check">
								<input type="checkbox" id="dnth-w-hero-video" />
								<span><?php esc_html_e( 'Background video or large slider in top hero', 'devnahian' ); ?></span>
							</label>
						</div>
					</div>

					<div class="dnth-elw-panel">
						<div class="dnth-elw-out-head">
							<h2><?php esc_html_e( 'Estimated Weight & Recommendations', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-elw-copy" id="dnth-w-copy-btn">
								<span id="dnth-w-copy-label"><?php esc_html_e( 'Copy Summary', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-elw-summary-box">
							<div class="dnth-elw-srow">
								<span><?php esc_html_e( 'Estimated DOM Nodes', 'devnahian' ); ?></span>
								<strong id="dnth-w-est-dom">~740 nodes</strong>
							</div>
							<div class="dnth-elw-srow">
								<span><?php esc_html_e( 'Bloat Rating', 'devnahian' ); ?></span>
								<strong id="dnth-w-rating">Moderate</strong>
							</div>
						</div>

						<ul class="dnth-elw-tips" id="dnth-w-tips"></ul>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-elw-seo">
				<div class="dnth-elw-seo-grid">
					<div class="dnth-elw-seo-card">
						<h2><?php esc_html_e( 'How to Keep Elementor Pages Lean', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Page Counts & Flags:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Add widget count, containers, font families, and hero/animation settings.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Review Estimated DOM & Rating:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Spot whether wrapper nesting or extra media is pushing page complexity up.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Simplify Heavy Sections First:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Flatten redundant containers and trim unnecessary animations before tuning fine details.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-elw-seo-card">
						<h2><?php esc_html_e( 'Builder Performance Habits', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Flatten Nested Wrappers:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Extra inner containers add markup without adding visual value.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Limit Font Families & Weights:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Fewer font families and weights keep typography lighter.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Hero Sections Focused:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Clean hero imagery and typography help first views render faster.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-elw-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-ewfaq-list" id="dnth-elw-faq">
						<details class="dnth-ewfaq-item" open>
							<summary>
								<span class="dnth-ewfaq-q-left">
									<span class="dnth-ewfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
									</span>
									<span><?php esc_html_e( 'How does this tool estimate Elementor page bloat?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ewfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ewfaq-answer">
								<p><?php esc_html_e( 'It estimates DOM weight and potential friction from widgets, containers, font count, animations, and hero media.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ewfaq-item">
							<summary>
								<span class="dnth-ewfaq-q-left">
									<span class="dnth-ewfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'Does a higher widget or container count slow down pages?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ewfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ewfaq-answer">
								<p><?php esc_html_e( 'Yes. More widgets and nested containers create more DOM nodes for the browser to style and lay out.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ewfaq-item">
							<summary>
								<span class="dnth-ewfaq-q-left">
									<span class="dnth-ewfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Why watch out for entrance animations on above-the-fold sections?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ewfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ewfaq-answer">
								<p><?php esc_html_e( 'Above-the-fold animations can delay initial visual readiness and add extra script/style work.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ewfaq-item">
							<summary>
								<span class="dnth-ewfaq-q-left">
									<span class="dnth-ewfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my page estimates stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ewfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ewfaq-answer">
								<p><?php esc_html_e( 'No. Calculations run locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ewfaq-item">
							<summary>
								<span class="dnth-ewfaq-q-left">
									<span class="dnth-ewfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help optimizing a heavy Elementor page?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ewfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ewfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need Elementor cleanup, container simplification, or WordPress speed optimization, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-ewfaq-cta-box">
									<span class="dnth-ewfaq-cta-text"><?php esc_html_e( 'Need Elementor cleanup or WordPress speed optimization?', 'devnahian' ); ?></span>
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
			var widgetsEl = document.getElementById('dnth-w-widgets');
			var containersEl = document.getElementById('dnth-w-containers');
			var fontsEl = document.getElementById('dnth-w-fonts');
			var animEl = document.getElementById('dnth-w-anim');
			var heroVidEl = document.getElementById('dnth-w-hero-video');

			var estDomEl = document.getElementById('dnth-w-est-dom');
			var ratingEl = document.getElementById('dnth-w-rating');
			var tipsEl = document.getElementById('dnth-w-tips');
			var copyBtn = document.getElementById('dnth-w-copy-btn');
			var copyLabel = document.getElementById('dnth-w-copy-label');
			var usageNumEl = document.getElementById('dnth-elw-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-elw-faq details.dnth-ewfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $elw_usage_nonce ); ?>;
			var summaryStr = '';

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_elw_usage', '1');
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

			function estimateBloat() {
				var w = Math.max(0, parseInt(widgetsEl ? widgetsEl.value : 35, 10) || 0);
				var c = Math.max(0, parseInt(containersEl ? containersEl.value : 14, 10) || 0);
				var f = Math.max(1, parseInt(fontsEl ? fontsEl.value : 2, 10) || 1);
				var hasAnim = !!(animEl && animEl.checked);
				var hasHeroMedia = !!(heroVidEl && heroVidEl.checked);

				// Base theme shell + estimated container/widget wrapper nodes
				var estDom = 160 + (c * 5) + (w * 9);
				var score = 0;
				score += Math.min(40, Math.round((w / 80) * 40));
				score += Math.min(30, Math.round((c / 30) * 30));
				if (f > 2) score += 10;
				if (hasAnim) score += 10;
				if (hasHeroMedia) score += 10;

				var rating = score >= 60 ? 'Heavy' : (score >= 30 ? 'Moderate' : 'Lean');
				var tips = [];

				if (c > 15) {
					tips.push('Consolidate nested containers where extra wrappers are not needed.');
				}
				if (w > 40) {
					tips.push('Trim or combine widgets on the page to reduce DOM size and style work.');
				}
				if (f > 2) {
					tips.push('Consider limiting active font families to 1–2 for lighter font loading.');
				}
				if (hasAnim) {
					tips.push('Disable entrance animations on top-of-page elements so first paint stays immediate.');
				}
				if (hasHeroMedia) {
					tips.push('Verify hero video or slider assets are compressed and do not delay initial rendering.');
				}
				if (!tips.length) {
					tips.push('Page structure looks relatively lightweight; keep media and plugins well-maintained.');
				}

				if (estDomEl) estDomEl.textContent = '~' + estDom.toLocaleString() + ' nodes';
				if (ratingEl) ratingEl.textContent = rating;
				if (tipsEl) {
					tipsEl.innerHTML = tips.map(function(t) { return '<li>' + esc(t) + '</li>'; }).join('');
				}

				summaryStr = [
					'Estimated DOM Nodes: ~' + estDom + ' nodes',
					'Bloat Rating: ' + rating,
					'Recommendations:',
					tips.map(function(t) { return '- ' + t; }).join('\n')
				].join('\n');
			}

			[widgetsEl, containersEl, fontsEl, animEl, heroVidEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.type === 'checkbox' ? 'change' : 'input', estimateBloat);
			});

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!summaryStr) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Summary';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(summaryStr).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			estimateBloat();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();