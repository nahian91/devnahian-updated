<?php
/**
 * Template Name: Tool - Canonical & Redirect Rule Builder
 * Description: Client-side canonical link tag and 301 redirect rule builder for HTML head, WordPress functions.php, and Apache .htaccess with one-click copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_crb_slug   = 'canonical_redirect_rule_builder';
$dnth_crb_option = 'dnth_tool_usage_' . $dnth_crb_slug;
$dnth_crb_base   = 2540;

if ( false === get_option( $dnth_crb_option ) ) {
	add_option( $dnth_crb_option, $dnth_crb_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_crb_usage'] ) && '1' === $_POST['dnth_bump_crb_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_crb_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_crb_option, $dnth_crb_base );
		if ( $current < $dnth_crb_base ) {
			$current = $dnth_crb_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_crb_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Canonical & Redirect Rule Builder', 'devnahian' );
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
$server_crb_count = max( $dnth_crb_base, (int) get_option( $dnth_crb_option, $dnth_crb_base ) );
$crb_usage_nonce  = wp_create_nonce( 'dnth_crb_usage_nonce' );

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
				'Generates rel="canonical" link tags for HTML head',
				'Generates WordPress 301 redirect PHP snippets via template_redirect',
				'Generates Apache .htaccess Redirect 301 rules',
				'Zero server upload browser-only canonical and redirect builder',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'When should I use a canonical tag instead of a 301 redirect?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Use a canonical tag when multiple URLs should remain accessible while pointing search engines to one preferred URL; use a 301 redirect when an old URL has permanently moved.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How do I switch between Canonical Tag and 301 Redirect modes?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Select Canonical Tag or 301 Redirect Rule in the mode bar at the top of the tool.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I generate both WordPress PHP and .htaccess 301 rules?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. In 301 Redirect Rule mode you can pick WordPress PHP (template_redirect) or Apache .htaccess Redirect 301.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my URLs or redirect rules stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Rule generation runs locally inside your browser; only an anonymous usage counter increments when you copy.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request technical SEO or WordPress redirect setup help?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress architecture, migrations, or web tools, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-crb-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-crb-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-crb-card {
				padding: 18px;
			}
		}
		.dnth-crb-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-crb-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-crb-pill {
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
		.dnth-crb-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-crb-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-crb-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode Bar */
		.dnth-crb-bar {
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
		.dnth-crb-modes {
			display: inline-flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-crb-mode-btn {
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
		.dnth-crb-mode-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-crb-mode-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Grid */
		.dnth-crb-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-crb-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-crb-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 13px;
		}
		.dnth-crb-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-crb-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 12px;
		}
		.dnth-crb-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-crb-input,
		.dnth-crb-select {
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
		.dnth-crb-input:focus,
		.dnth-crb-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-crb-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-crb-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-crb-copy:hover {
			background: #0284c7;
		}
		.dnth-crb-copy.is-copied {
			background: #15803d;
		}
		.dnth-crb-code {
			width: 100%;
			min-height: 240px;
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
		.dnth-crb-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-crb-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-crb-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-crb-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-crb-seo-card p,
		.dnth-crb-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-crb-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-crb-seo-card ol,
		.dnth-crb-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-crb-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-crfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-crfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-crfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-crfaq-item summary {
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
		.dnth-crfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-crfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-crfaq-q-icon {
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
		.dnth-crfaq-item[open] .dnth-crfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-crfaq-chevron {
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
		.dnth-crfaq-item[open] .dnth-crfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-crfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-crfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-crfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-crfaq-cta-box {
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
		.dnth-crfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-crfaq-cta-btn {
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
		.dnth-crfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Generate clean canonical link tags and 301 redirect rules for HTML, WordPress, or .htaccess locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-crb-wrap">
		<div class="dnth-container">
			<div class="dnth-crb-card">
				<div class="dnth-crb-topbar">
					<div class="dnth-crb-pills">
						<span class="dnth-crb-pill"><?php esc_html_e( 'Canonical & 301 Redirects', 'devnahian' ); ?></span>
						<span class="dnth-crb-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-crb-pill is-green" title="<?php esc_attr_e( 'Total rules copied', 'devnahian' ); ?>">
							<span class="dnth-crb-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-crb-usage-num"><?php echo esc_html( number_format_i18n( $server_crb_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-crb-note"><?php esc_html_e( 'HTML head, WordPress PHP & .htaccess', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-crb-bar">
					<div class="dnth-crb-modes" role="group" aria-label="<?php esc_attr_e( 'Rule mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-crb-mode-btn is-active" data-rmode="canonical">Canonical Tag</button>
						<button type="button" class="dnth-crb-mode-btn" data-rmode="redirect">301 Redirect Rule</button>
					</div>
					<span class="dnth-crb-note" id="dnth-r-mode-note"><?php esc_html_e( 'HTML canonical link tag for preferred URLs', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-crb-grid">
					<div class="dnth-crb-panel">
						<h2><?php esc_html_e( 'URL & Target Inputs', 'devnahian' ); ?></h2>

						<!-- Canonical Input -->
						<div id="dnth-r-can-box" class="dnth-crb-field">
							<label for="dnth-r-can-url"><?php esc_html_e( 'Preferred Canonical URL', 'devnahian' ); ?></label>
							<input type="text" id="dnth-r-can-url" class="dnth-crb-input" value="https://devnahian.com/sample-page/" />
						</div>

						<!-- Redirect Inputs -->
						<div id="dnth-r-red-box" style="display:none;flex-direction:column;gap:12px;">
							<div class="dnth-crb-field">
								<label for="dnth-r-from"><?php esc_html_e( 'Old Path or URL', 'devnahian' ); ?></label>
								<input type="text" id="dnth-r-from" class="dnth-crb-input" value="/old-page/" />
							</div>
							<div class="dnth-crb-field">
								<label for="dnth-r-to"><?php esc_html_e( 'New Target URL', 'devnahian' ); ?></label>
								<input type="text" id="dnth-r-to" class="dnth-crb-input" value="https://devnahian.com/new-page/" />
							</div>
							<div class="dnth-crb-field">
								<label for="dnth-r-target"><?php esc_html_e( 'Output Format', 'devnahian' ); ?></label>
								<select id="dnth-r-target" class="dnth-crb-select">
									<option value="wp">WordPress PHP (template_redirect)</option>
									<option value="htaccess">Apache .htaccess (Redirect 301)</option>
								</select>
							</div>
						</div>
					</div>

					<div class="dnth-crb-panel">
						<div class="dnth-crb-out-head">
							<h2><?php esc_html_e( 'Generated Rule', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-crb-copy" id="dnth-r-copy-btn">
								<span id="dnth-r-copy-label"><?php esc_html_e( 'Copy Rule', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-r-code" class="dnth-crb-code" aria-label="<?php esc_attr_e( 'Generated canonical tag or 301 redirect rule', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-crb-seo">
				<div class="dnth-crb-seo-grid">
					<div class="dnth-crb-seo-card">
						<h2><?php esc_html_e( 'How to Generate Canonical & 301 Rules', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Select Canonical or Redirect:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Switch between Canonical Tag and 301 Redirect Rule in the top bar.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Enter Clean URLs:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Provide your preferred canonical URL or old path and new destination URL.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy & Deploy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Copy Rule and place the output in your head template, WordPress snippet, or .htaccess.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-crb-seo-card">
						<h2><?php esc_html_e( 'URL Consolidation Best Practices', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Use Consistent HTTPS & Slashes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Match your site\'s preferred protocol and trailing-slash convention across canonicals and redirects.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Avoid Redirect Chains:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Point old URLs directly to the final destination URL rather than through intermediate hops.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Live Responses:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Verify status codes and canonical tags after applying changes.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-crb-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-crfaq-list" id="dnth-crb-faq">
						<details class="dnth-crfaq-item" open>
							<summary>
								<span class="dnth-crfaq-q-left">
									<span class="dnth-crfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
									</span>
									<span><?php esc_html_e( 'When should I use a canonical tag instead of a 301 redirect?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-crfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-crfaq-answer">
								<p><?php esc_html_e( 'Use canonical tags for duplicate or parameterized variants that stay accessible, and 301 redirects for permanently moved URLs.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-crfaq-item">
							<summary>
								<span class="dnth-crfaq-q-left">
									<span class="dnth-crfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I switch between Canonical Tag and 301 Redirect modes?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-crfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-crfaq-answer">
								<p><?php esc_html_e( 'Click Canonical Tag or 301 Redirect Rule in the mode bar at the top.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-crfaq-item">
							<summary>
								<span class="dnth-crfaq-q-left">
									<span class="dnth-crfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I generate both WordPress PHP and .htaccess 301 rules?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-crfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-crfaq-answer">
								<p><?php esc_html_e( 'Yes. Choose WordPress PHP or Apache .htaccess under Output Format in 301 Redirect Rule mode.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-crfaq-item">
							<summary>
								<span class="dnth-crfaq-q-left">
									<span class="dnth-crfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my URLs or redirect rules stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-crfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-crfaq-answer">
								<p><?php esc_html_e( 'No. Rule generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-crfaq-item">
							<summary>
								<span class="dnth-crfaq-q-left">
									<span class="dnth-crfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request technical SEO or WordPress redirect setup help?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-crfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-crfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress architecture, migrations, or web tools, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-crfaq-cta-box">
									<span class="dnth-crfaq-cta-text"><?php esc_html_e( 'Need custom WordPress setup or web tools?', 'devnahian' ); ?></span>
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
			var modeBtns = document.querySelectorAll('.dnth-crb-mode-btn');
			var modeNoteEl = document.getElementById('dnth-r-mode-note');
			var canBox = document.getElementById('dnth-r-can-box');
			var redBox = document.getElementById('dnth-r-red-box');
			var canUrlEl = document.getElementById('dnth-r-can-url');
			var fromEl = document.getElementById('dnth-r-from');
			var toEl = document.getElementById('dnth-r-to');
			var targetEl = document.getElementById('dnth-r-target');
			var codeEl = document.getElementById('dnth-r-code');
			var copyBtn = document.getElementById('dnth-r-copy-btn');
			var copyLabel = document.getElementById('dnth-r-copy-label');
			var usageNumEl = document.getElementById('dnth-crb-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-crb-faq details.dnth-crfaq-item');

			var currentMode = 'canonical';
			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $crb_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_crb_usage', '1');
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

			function escAttr(str) {
				return String(str || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
			}

			function escPhp(str) {
				return String(str || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
			}

			function normPath(raw) {
				var s = String(raw || '').trim();
				if (!s) return '/old-page/';
				if (/^https?:\/\//i.test(s)) {
					try {
						var u = new URL(s);
						s = u.pathname || '/';
					} catch (e) {}
				}
				if (s.charAt(0) !== '/') s = '/' + s;
				return s;
			}

			function renderRule() {
				if (!codeEl) return;
				if (currentMode === 'redirect') {
					if (modeNoteEl) modeNoteEl.textContent = 'Permanent 301 redirect rule';
					var fromPath = normPath(fromEl ? fromEl.value : '/old-page/');
					var toUrl = (toEl ? toEl.value.trim() : '') || 'https://devnahian.com/new-page/';
					var fmt = (targetEl ? targetEl.value : 'wp') || 'wp';

					if (fmt === 'htaccess') {
						codeEl.value = 'Redirect 301 ' + fromPath + ' ' + toUrl;
					} else {
						codeEl.value = [
							'add_action( \'template_redirect\', function() {',
							'\t$req_path = wp_parse_url( add_arg( array() ), PHP_URL_PATH );',
							'\tif ( rtrim( (string) $req_path, \'/\' ) === \'' + escPhp(fromPath.replace(/\/+$/, '')) + '\' ) {',
							'\t\twp_safe_redirect( \'' + escPhp(toUrl) + '\', 301 );',
							'\t\texit;',
							'\t}',
							'} );'
						].join('\n');
					}
				} else {
					if (modeNoteEl) modeNoteEl.textContent = 'HTML canonical link tag for preferred URLs';
					var canUrl = (canUrlEl ? canUrlEl.value.trim() : '') || 'https://devnahian.com/sample-page/';
					codeEl.value = '<link rel="canonical" href="' + escAttr(canUrl) + '" />';
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentMode = btn.getAttribute('data-rmode') || 'canonical';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					if (canBox) canBox.style.display = currentMode === 'canonical' ? 'flex' : 'none';
					if (redBox) redBox.style.display = currentMode === 'redirect' ? 'flex' : 'none';
					renderRule();
				});
			});

			[canUrlEl, fromEl, toEl, targetEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', renderRule);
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
							if (copyLabel) copyLabel.textContent = 'Copy Rule';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(codeEl.value).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			renderRule();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();