<?php
/**
 * Template Name: Tool - Elementor Custom CSS & Hover Snippet Builder
 * Description: Client-side Elementor selector CSS builder for card hover lift, image zoom, subtle accent border, and smooth transitions with one-click copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_elc_slug   = 'elementor_custom_css_hover';
$dnth_elc_option = 'dnth_tool_usage_' . $dnth_elc_slug;
$dnth_elc_base   = 2410;

if ( false === get_option( $dnth_elc_option ) ) {
	add_option( $dnth_elc_option, $dnth_elc_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_elc_usage'] ) && '1' === $_POST['dnth_bump_elc_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_elc_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_elc_option, $dnth_elc_base );
		if ( $current < $dnth_elc_base ) {
			$current = $dnth_elc_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_elc_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Elementor Custom CSS & Hover Snippet Builder', 'devnahian' );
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
$server_elc_count = max( $dnth_elc_base, (int) get_option( $dnth_elc_option, $dnth_elc_base ) );
$elc_usage_nonce  = wp_create_nonce( 'dnth_elc_usage_nonce' );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'DesignApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Elementor selector CSS snippet builder for hover lift, image zoom, and border highlight',
				'Customizable lift distance, zoom scale, and accent color',
				'One-click CSS copy with zero server upload',
				'Browser-only frontend helper for Elementor elements and containers',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'Why does Elementor use the word selector in Custom CSS?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'In Elementor Custom CSS, the selector keyword automatically scopes your rules to that specific widget, column, or container instance.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Do I need Elementor Pro to use Custom CSS snippets?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Elementor includes a built-in Custom CSS field in Pro; if you use the free version, you can place equivalent class-based CSS in Appearance > Customize > Additional CSS or your child theme stylesheet.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How do I keep hover animations smooth without layout shifts?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Stick to transform and border-color transitions with short durations around 150ms–250ms rather than animating layout properties like width or margin.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my CSS settings or styles stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Snippet generation runs locally inside your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom Elementor styling or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom Elementor styling, clean UI components, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-elc-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-elc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-elc-card {
				padding: 18px;
			}
		}
		.dnth-elc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-elc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-elc-pill {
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
		.dnth-elc-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-elc-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-elc-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-elc-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-elc-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-elc-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-elc-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-elc-checks {
			display: flex;
			flex-direction: column;
			gap: 10px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
		}
		.dnth-elc-check {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			font-size: 13px;
			line-height: 1.45;
			font-weight: 600;
			color: #334155;
			cursor: pointer;
		}
		.dnth-elc-check input {
			margin-top: 2px;
			accent-color: #0284c7;
			width: 15px;
			height: 15px;
			flex-shrink: 0;
			cursor: pointer;
		}
		.dnth-elc-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-elc-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-elc-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 12px 14px;
		}
		.dnth-elc-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-elc-input,
		.dnth-elc-color {
			width: 100%;
			height: 36px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 700;
		}
		.dnth-elc-input {
			padding: 0 10px;
		}
		.dnth-elc-color {
			padding: 2px;
			background: #ffffff;
			cursor: pointer;
		}
		.dnth-elc-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-elc-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-elc-copy:hover {
			background: #0284c7;
		}
		.dnth-elc-copy.is-copied {
			background: #15803d;
		}
		.dnth-elc-code {
			width: 100%;
			min-height: 290px;
			padding: 14px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.62;
			resize: vertical;
		}

		/* SEO & FAQ */
		.dnth-elc-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-elc-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-elc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-elc-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-elc-seo-card p,
		.dnth-elc-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-elc-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-elc-seo-card ol,
		.dnth-elc-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-elc-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-ecfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-ecfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-ecfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-ecfaq-item summary {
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
		.dnth-ecfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-ecfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-ecfaq-q-icon {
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
		.dnth-ecfaq-item[open] .dnth-ecfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-ecfaq-chevron {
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
		.dnth-ecfaq-item[open] .dnth-ecfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-ecfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-ecfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-ecfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-ecfaq-cta-box {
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
		.dnth-ecfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-ecfaq-cta-btn {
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
		.dnth-ecfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Generate scoped Elementor selector CSS for subtle hover lift, image zoom, and accent borders locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-elc-wrap">
		<div class="dnth-container">
			<div class="dnth-elc-card">
				<div class="dnth-elc-topbar">
					<div class="dnth-elc-pills">
						<span class="dnth-elc-pill"><?php esc_html_e( 'Elementor CSS Builder', 'devnahian' ); ?></span>
						<span class="dnth-elc-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-elc-pill is-green" title="<?php esc_attr_e( 'Total Elementor CSS snippets copied', 'devnahian' ); ?>">
							<span class="dnth-elc-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-elc-usage-num"><?php echo esc_html( number_format_i18n( $server_elc_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-elc-note"><?php esc_html_e( 'Uses Elementor selector scoping', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-elc-grid">
					<div class="dnth-elc-panel">
						<h2><?php esc_html_e( 'Hover & Border Effects', 'devnahian' ); ?></h2>

						<div class="dnth-elc-checks">
							<label class="dnth-elc-check">
								<input type="checkbox" id="dnth-c-lift-chk" checked />
								<span><?php esc_html_e( 'Smooth card lift on hover (translateY)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-elc-check">
								<input type="checkbox" id="dnth-c-zoom-chk" />
								<span><?php esc_html_e( 'Subtle image zoom inside container on hover', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-elc-check">
								<input type="checkbox" id="dnth-c-border-chk" checked />
								<span><?php esc_html_e( 'Highlight border color on hover', 'devnahian' ); ?></span>
							</label>
						</div>

						<div class="dnth-elc-row-2">
							<div class="dnth-elc-field">
								<label for="dnth-c-lift-px"><?php esc_html_e( 'Lift Distance (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-c-lift-px" class="dnth-elc-input" min="1" max="24" value="6" />
							</div>
							<div class="dnth-elc-field">
								<label for="dnth-c-accent"><?php esc_html_e( 'Hover Border Color', 'devnahian' ); ?></label>
								<input type="color" id="dnth-c-accent" class="dnth-elc-color" value="#0284c7" />
							</div>
						</div>
					</div>

					<div class="dnth-elc-panel">
						<div class="dnth-elc-out-head">
							<h2><?php esc_html_e( 'Generated Custom CSS', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-elc-copy" id="dnth-c-copy-btn">
								<span id="dnth-c-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-c-output" class="dnth-elc-code" aria-label="<?php esc_attr_e( 'Generated Elementor CSS snippet', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-elc-seo">
				<div class="dnth-elc-seo-grid">
					<div class="dnth-elc-seo-card">
						<h2><?php esc_html_e( 'How to Add Scoped Hover CSS in Elementor', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Effects & Values:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose card lift, image zoom, or hover border highlight and set your lift distance and accent color.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Open Elementor Custom CSS:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select your widget or container, open Advanced > Custom CSS, and paste the code.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Preview Responsively:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check how hover states look on desktop and ensure touch screens remain clean.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-elc-seo-card">
						<h2><?php esc_html_e( 'Clean Motion & CSS Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Motion Subtle:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Small movements around 4px–8px feel refined and avoid distracting visitors.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Use Short Transitions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Transitions around 0.2s–0.25s feel snappy without feeling sluggish.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Scope Carefully:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Keeping rules scoped to selector avoids unintended side effects on other elements.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-elc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-ecfaq-list" id="dnth-elc-faq">
						<details class="dnth-ecfaq-item" open>
							<summary>
								<span class="dnth-ecfaq-q-left">
									<span class="dnth-ecfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Why does Elementor use the word selector in Custom CSS?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ecfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ecfaq-answer">
								<p><?php esc_html_e( 'Elementor replaces selector with that specific element wrapper class so your styles stay isolated.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ecfaq-item">
							<summary>
								<span class="dnth-ecfaq-q-left">
									<span class="dnth-ecfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'Do I need Elementor Pro to use Custom CSS snippets?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ecfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ecfaq-answer">
								<p><?php esc_html_e( 'Custom CSS per element is an Elementor Pro feature; otherwise you can place a class rule in Additional CSS or your child theme.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ecfaq-item">
							<summary>
								<span class="dnth-ecfaq-q-left">
									<span class="dnth-ecfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I keep hover animations smooth without layout shifts?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ecfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ecfaq-answer">
								<p><?php esc_html_e( 'Animate transform and border/shadow properties with short transitions rather than changing layout box dimensions.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ecfaq-item">
							<summary>
								<span class="dnth-ecfaq-q-left">
									<span class="dnth-ecfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my CSS settings or styles stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ecfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ecfaq-answer">
								<p><?php esc_html_e( 'No. Snippet generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ecfaq-item">
							<summary>
								<span class="dnth-ecfaq-q-left">
									<span class="dnth-ecfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom Elementor styling or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ecfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ecfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom Elementor styling, clean UI components, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-ecfaq-cta-box">
									<span class="dnth-ecfaq-cta-text"><?php esc_html_e( 'Need custom Elementor styling or WordPress development?', 'devnahian' ); ?></span>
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
			var liftChk = document.getElementById('dnth-c-lift-chk');
			var zoomChk = document.getElementById('dnth-c-zoom-chk');
			var borderChk = document.getElementById('dnth-c-border-chk');
			var liftPxEl = document.getElementById('dnth-c-lift-px');
			var accentEl = document.getElementById('dnth-c-accent');
			var outEl = document.getElementById('dnth-c-output');
			var copyBtn = document.getElementById('dnth-c-copy-btn');
			var copyLabel = document.getElementById('dnth-c-copy-label');
			var usageNumEl = document.getElementById('dnth-elc-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-elc-faq details.dnth-ecfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $elc_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_elc_usage', '1');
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

			function buildElementorCss() {
				var px = Math.max(1, Math.min(32, parseInt(liftPxEl ? liftPxEl.value : 6, 10) || 6));
				var accent = (accentEl ? accentEl.value : '') || '#0284c7';
				var rules = [];

				rules.push('selector {\n  transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;\n}');

				var hoverProps = [];
				if (liftChk && liftChk.checked) {
					hoverProps.push('  transform: translateY(-' + px + 'px);');
				}
				if (borderChk && borderChk.checked) {
					hoverProps.push('  border-color: ' + accent + ';');
				}
				if (hoverProps.length) {
					rules.push('selector:hover {\n' + hoverProps.join('\n') + '\n}');
				}

				if (zoomChk && zoomChk.checked) {
					rules.push('selector img {\n  transition: transform 0.25s ease;\n}');
					rules.push('selector:hover img {\n  transform: scale(1.04);\n}');
				}

				if (outEl) {
					outEl.value = rules.join('\n\n');
				}
			}

			[liftChk, zoomChk, borderChk, liftPxEl, accentEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.type === 'checkbox' ? 'change' : 'input', buildElementorCss);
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
							if (copyLabel) copyLabel.textContent = 'Copy CSS';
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

			buildElementorCss();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();