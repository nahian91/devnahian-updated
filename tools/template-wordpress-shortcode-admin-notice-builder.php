<?php
/**
 * Template Name: Tool - WordPress Shortcode & Admin Notice Builder
 * Description: Client-side WordPress shortcode and admin notice PHP snippet builder with live preview, one-click copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_snb_slug   = 'wp_shortcode_admin_notice_builder';
$dnth_snb_option = 'dnth_tool_usage_' . $dnth_snb_slug;
$dnth_snb_base   = 2280;

if ( false === get_option( $dnth_snb_option ) ) {
	add_option( $dnth_snb_option, $dnth_snb_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_snb_usage'] ) && '1' === $_POST['dnth_bump_snb_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_snb_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_snb_option, $dnth_snb_base );
		if ( $current < $dnth_snb_base ) {
			$current = $dnth_snb_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_snb_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'WordPress Shortcode & Admin Notice Builder', 'devnahian' );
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
$server_snb_count = max( $dnth_snb_base, (int) get_option( $dnth_snb_option, $dnth_snb_base ) );
$snb_usage_nonce  = wp_create_nonce( 'dnth_snb_usage_nonce' );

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
				'Generates escaped WordPress shortcode PHP snippets with shortcode_atts()',
				'Generates WordPress admin_notices PHP snippets (info, success, warning, error)',
				'Supports dismissible notices and capability checks',
				'Zero server upload browser-only WordPress snippet generator',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How do I switch between a Shortcode snippet and an Admin Notice snippet?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Select Shortcode Snippet or Admin Notice Snippet in the mode bar at the top of the tool.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Where should I paste the generated PHP code?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Place it in a custom site-specific plugin or a child theme functions.php file rather than editing core WordPress files.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What do the Admin Notice type and dismissible options do?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'They set the WordPress notice style (info, success, warning, or error) and add is-dismissible when enabled.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my snippet inputs or prefixes stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Code generation runs locally inside your browser; only an anonymous usage counter increments when you copy.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom WordPress development or theme/plugin features?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress plugins, themes, or web utilities, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-snb-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-snb-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-snb-card {
				padding: 18px;
			}
		}
		.dnth-snb-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-snb-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-snb-pill {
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
		.dnth-snb-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-snb-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-snb-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode Bar */
		.dnth-snb-bar {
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
		.dnth-snb-modes {
			display: inline-flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-snb-mode-btn {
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
		.dnth-snb-mode-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-snb-mode-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Grid */
		.dnth-snb-grid {
			display: grid;
			grid-template-columns: 1fr 1.12fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-snb-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-snb-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 13px;
		}
		.dnth-snb-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-snb-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}
		@media (max-width: 560px) {
			.dnth-snb-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-snb-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 12px;
		}
		.dnth-snb-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-snb-input,
		.dnth-snb-select {
			width: 100%;
			height: 35px;
			padding: 0 10px;
			border-radius: 8px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 12.8px;
			font-weight: 600;
		}
		.dnth-snb-input:focus,
		.dnth-snb-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-snb-check {
			display: flex;
			align-items: center;
			gap: 8px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 12px;
			font-size: 12.6px;
			font-weight: 700;
			color: #0f172a;
			cursor: pointer;
		}
		.dnth-snb-check input {
			width: 16px;
			height: 16px;
			accent-color: #0284c7;
		}
		.dnth-snb-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-snb-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-snb-copy:hover {
			background: #0284c7;
		}
		.dnth-snb-copy.is-copied {
			background: #15803d;
		}
		.dnth-snb-code {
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
		.dnth-snb-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-snb-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-snb-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-snb-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-snb-seo-card p,
		.dnth-snb-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-snb-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-snb-seo-card ol,
		.dnth-snb-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-snb-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-snfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-snfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-snfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-snfaq-item summary {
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
		.dnth-snfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-snfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-snfaq-q-icon {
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
		.dnth-snfaq-item[open] .dnth-snfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-snfaq-chevron {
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
		.dnth-snfaq-item[open] .dnth-snfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-snfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-snfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-snfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-snfaq-cta-box {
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
		.dnth-snfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-snfaq-cta-btn {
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
		.dnth-snfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Generate clean WordPress shortcode and admin notice PHP snippets with escaping locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-snb-wrap">
		<div class="dnth-container">
			<div class="dnth-snb-card">
				<div class="dnth-snb-topbar">
					<div class="dnth-snb-pills">
						<span class="dnth-snb-pill"><?php esc_html_e( 'WP Shortcode & Notice', 'devnahian' ); ?></span>
						<span class="dnth-snb-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-snb-pill is-green" title="<?php esc_attr_e( 'Total snippets copied', 'devnahian' ); ?>">
							<span class="dnth-snb-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-snb-usage-num"><?php echo esc_html( number_format_i18n( $server_snb_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-snb-note"><?php esc_html_e( 'add_shortcode() & admin_notices', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-snb-bar">
					<div class="dnth-snb-modes" role="group" aria-label="<?php esc_attr_e( 'Snippet type', 'devnahian' ); ?>">
						<button type="button" class="dnth-snb-mode-btn is-active" data-smode="shortcode">Shortcode Snippet</button>
						<button type="button" class="dnth-snb-mode-btn" data-smode="notice">Admin Notice Snippet</button>
					</div>
					<span class="dnth-snb-note" id="dnth-s-mode-note"><?php esc_html_e( 'Custom shortcode with attributes', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-snb-grid">
					<div class="dnth-snb-panel">
						<h2><?php esc_html_e( 'Snippet Settings', 'devnahian' ); ?></h2>

						<div class="dnth-snb-row-2">
							<div class="dnth-snb-field">
								<label for="dnth-s-prefix"><?php esc_html_e( 'Function Prefix', 'devnahian' ); ?></label>
								<input type="text" id="dnth-s-prefix" class="dnth-snb-input" value="dnth" />
							</div>
							<div class="dnth-snb-field">
								<label for="dnth-s-tag"><?php esc_html_e( 'Shortcode Tag', 'devnahian' ); ?></label>
								<input type="text" id="dnth-s-tag" class="dnth-snb-input" value="cta_banner" />
							</div>
						</div>

						<!-- Shortcode Fields -->
						<div id="dnth-s-sc-fields" style="display:flex;flex-direction:column;gap:12px;">
							<div class="dnth-snb-row-2">
								<div class="dnth-snb-field">
									<label for="dnth-s-attr"><?php esc_html_e( 'Default Attribute Name', 'devnahian' ); ?></label>
									<input type="text" id="dnth-s-attr" class="dnth-snb-input" value="label" />
								</div>
								<div class="dnth-snb-field">
									<label for="dnth-s-attr-val"><?php esc_html_e( 'Default Attribute Value', 'devnahian' ); ?></label>
									<input type="text" id="dnth-s-attr-val" class="dnth-snb-input" value="Get Started" />
								</div>
							</div>
						</div>

						<!-- Admin Notice Fields -->
						<div id="dnth-s-nt-fields" style="display:none;flex-direction:column;gap:12px;">
							<div class="dnth-snb-row-2">
								<div class="dnth-snb-field">
									<label for="dnth-s-ntype"><?php esc_html_e( 'Notice Type', 'devnahian' ); ?></label>
									<select id="dnth-s-ntype" class="dnth-snb-select">
										<option value="info">Info (notice-info)</option>
										<option value="success">Success (notice-success)</option>
										<option value="warning">Warning (notice-warning)</option>
										<option value="error">Error (notice-error)</option>
									</select>
								</div>
								<div class="dnth-snb-field">
									<label for="dnth-s-cap"><?php esc_html_e( 'Required Capability', 'devnahian' ); ?></label>
									<input type="text" id="dnth-s-cap" class="dnth-snb-input" value="manage_options" />
								</div>
							</div>
							<div class="dnth-snb-field">
								<label for="dnth-s-nmsg"><?php esc_html_e( 'Notice Message', 'devnahian' ); ?></label>
								<input type="text" id="dnth-s-nmsg" class="dnth-snb-input" value="Remember to clear cache after updating theme settings." />
							</div>
							<label class="dnth-snb-check">
								<input type="checkbox" id="dnth-s-dismiss" checked />
								<span><?php esc_html_e( 'Add dismissible class (is-dismissible)', 'devnahian' ); ?></span>
							</label>
						</div>
					</div>

					<div class="dnth-snb-panel">
						<div class="dnth-snb-out-head">
							<h2><?php esc_html_e( 'Generated PHP Snippet', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-snb-copy" id="dnth-s-copy-btn">
								<span id="dnth-s-copy-label"><?php esc_html_e( 'Copy PHP', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-s-code" class="dnth-snb-code" aria-label="<?php esc_attr_e( 'Generated WordPress PHP snippet', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-snb-seo">
				<div class="dnth-snb-seo-grid">
					<div class="dnth-snb-seo-card">
						<h2><?php esc_html_e( 'How to Generate Shortcodes & Admin Notices', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose Snippet Mode:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select Shortcode Snippet or Admin Notice Snippet above the controls.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Configure Name & Options:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Set your prefix, shortcode tag or notice type, capability, and message.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy & Paste into WordPress:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Copy PHP and paste the code into a custom plugin or child theme functions.php.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-snb-seo-card">
						<h2><?php esc_html_e( 'WordPress Snippet Best Practices', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Prefix Functions & Shortcodes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Unique prefixes help avoid naming collisions with WordPress core, themes, or plugins.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Escape Output Safely:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Always escape dynamic attributes and text with esc_html(), esc_attr(), or esc_url().', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test on Staging First:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Verify PHP syntax and admin visibility on a staging site before deploying to production.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-snb-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-snfaq-list" id="dnth-snb-faq">
						<details class="dnth-snfaq-item" open>
							<summary>
								<span class="dnth-snfaq-q-left">
									<span class="dnth-snfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I switch between a Shortcode snippet and an Admin Notice snippet?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-snfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-snfaq-answer">
								<p><?php esc_html_e( 'Click Shortcode Snippet or Admin Notice Snippet in the mode bar at the top.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-snfaq-item">
							<summary>
								<span class="dnth-snfaq-q-left">
									<span class="dnth-snfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
									</span>
									<span><?php esc_html_e( 'Where should I paste the generated PHP code?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-snfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-snfaq-answer">
								<p><?php esc_html_e( 'Add it to a custom site plugin or a child theme functions.php file rather than editing core files.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-snfaq-item">
							<summary>
								<span class="dnth-snfaq-q-left">
									<span class="dnth-snfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'What do the Admin Notice type and dismissible options do?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-snfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-snfaq-answer">
								<p><?php esc_html_e( 'They set the WordPress notice class (info, success, warning, or error) and add is-dismissible when checked.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-snfaq-item">
							<summary>
								<span class="dnth-snfaq-q-left">
									<span class="dnth-snfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my snippet inputs or prefixes stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-snfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-snfaq-answer">
								<p><?php esc_html_e( 'No. Code generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-snfaq-item">
							<summary>
								<span class="dnth-snfaq-q-left">
									<span class="dnth-snfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom WordPress development or theme/plugin features?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-snfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-snfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress plugins, themes, or web utilities, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-snfaq-cta-box">
									<span class="dnth-snfaq-cta-text"><?php esc_html_e( 'Need custom WordPress development or utilities?', 'devnahian' ); ?></span>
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
			var modeBtns = document.querySelectorAll('.dnth-snb-mode-btn');
			var modeNoteEl = document.getElementById('dnth-s-mode-note');
			var prefixEl = document.getElementById('dnth-s-prefix');
			var tagEl = document.getElementById('dnth-s-tag');
			var scFields = document.getElementById('dnth-s-sc-fields');
			var ntFields = document.getElementById('dnth-s-nt-fields');
			var attrEl = document.getElementById('dnth-s-attr');
			var attrValEl = document.getElementById('dnth-s-attr-val');
			var ntypeEl = document.getElementById('dnth-s-ntype');
			var capEl = document.getElementById('dnth-s-cap');
			var nmsgEl = document.getElementById('dnth-s-nmsg');
			var dismissEl = document.getElementById('dnth-s-dismiss');
			var codeEl = document.getElementById('dnth-s-code');
			var copyBtn = document.getElementById('dnth-s-copy-btn');
			var copyLabel = document.getElementById('dnth-s-copy-label');
			var usageNumEl = document.getElementById('dnth-snb-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-snb-faq details.dnth-snfaq-item');

			var currentMode = 'shortcode';
			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $snb_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_snb_usage', '1');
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

			function slugifyIdentifier(raw, fallback) {
				var clean = String(raw || '').toLowerCase().replace(/[^a-z0-9_]+/g, '_').replace(/^_+|_+$/g, '');
				return clean || fallback;
			}

			function escapePhpSingle(str) {
				return String(str || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
			}

			function renderSnippet() {
				if (!codeEl) return;
				var prefix = slugifyIdentifier(prefixEl ? prefixEl.value : 'dnth', 'dnth');
				var tag = slugifyIdentifier(tagEl ? tagEl.value : 'cta_banner', 'cta_banner');

				if (currentMode === 'notice') {
					if (modeNoteEl) modeNoteEl.textContent = 'Admin notice via admin_notices hook';
					var ntype = (ntypeEl ? ntypeEl.value : 'info') || 'info';
					var cap = slugifyIdentifier(capEl ? capEl.value : 'manage_options', 'manage_options');
					var msg = escapePhpSingle((nmsgEl ? nmsgEl.value : '') || 'Admin notice message.');
					var dismiss = dismissEl && dismissEl.checked ? ' is-dismissible' : '';
					var fnName = prefix + '_admin_notice_' + tag;

					codeEl.value = [
						'add_action( \'admin_notices\', function() {',
						'\tif ( ! current_user_can( \'' + escapePhpSingle(cap) + '\' ) ) {',
						'\t\treturn;',
						'\t}',
						'\techo \'<div class="notice notice-' + escapePhpSingle(ntype) + dismiss + '"><p>\' . esc_html__( \'' + msg + '\', \'' + escapePhpSingle(prefix) + '\' ) . \'</p></div>\';',
						'} );'
					].join('\n');
				} else {
					if (modeNoteEl) modeNoteEl.textContent = 'Custom shortcode with attributes';
					var attr = slugifyIdentifier(attrEl ? attrEl.value : 'label', 'label');
					var attrVal = escapePhpSingle((attrValEl ? attrValEl.value : '') || 'Get Started');
					var scFn = prefix + '_shortcode_' + tag;

					codeEl.value = [
						'add_shortcode( \'' + escapePhpSingle(tag) + '\', function( $atts ) {',
						'\t$atts = shortcode_atts( array(',
						'\t\t\'' + escapePhpSingle(attr) + '\' => \'' + attrVal + '\',',
						'\t), $atts, \'' + escapePhpSingle(tag) + '\' );',
						'',
						'\t$text = esc_html( (string) $atts[\'' + escapePhpSingle(attr) + '\'] );',
						'\treturn \'<span class="' + escapePhpSingle(prefix) + '-' + escapePhpSingle(tag) + '">\' . $text . \'</span>\';',
						'} );'
					].join('\n');
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentMode = btn.getAttribute('data-smode') || 'shortcode';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					if (scFields) scFields.style.display = currentMode === 'shortcode' ? 'flex' : 'none';
					if (ntFields) ntFields.style.display = currentMode === 'notice' ? 'flex' : 'none';
					renderSnippet();
				});
			});

			[prefixEl, tagEl, attrEl, attrValEl, ntypeEl, capEl, nmsgEl, dismissEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.tagName === 'SELECT' || el.type === 'checkbox' ? 'change' : 'input', renderSnippet);
			});

			if (copyBtn && codeEl) {
				copyBtn.addEventListener('click', function() {
					if (!codeEl.value.trim()) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy PHP';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(codeEl.value).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			renderSnippet();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();