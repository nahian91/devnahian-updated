<?php
/**
 * Template Name: Tool - Canonical & Redirect Rule Builder
 * Description: Client-side canonical link tag and 301 redirect rule builder for HTML head, WordPress hooks, Apache .htaccess, and Nginx with one-click copy, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Canonical & Redirect Rule Builder', 'devnahian' );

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
$site_home_url    = trailingslashit( home_url( '/' ) );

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
				'Generates rel="canonical" link tags and WordPress wp_head snippets',
				'Generates WordPress 301 redirect PHP snippets via template_redirect',
				'Generates Apache .htaccess Redirect 301 and Nginx return 301 rules',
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
					'name'           => 'Can I generate WordPress PHP, .htaccess, and Nginx 301 rules?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. In 301 Redirect Rule mode you can pick WordPress PHP (template_redirect), Apache .htaccess Redirect 301, or Nginx return 301.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my URLs or redirect rules stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Rule generation runs locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request technical SEO or WordPress redirect setup help?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom WordPress architecture, migrations, or web tools.',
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
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-crb-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-crb-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-crb-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-crb-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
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
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
			line-height: 1.2;
		}
		.dnth-crb-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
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
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) {
			.dnth-crb-bar {
				padding: 12px;
				border-radius: 14px;
			}
		}
		.dnth-crb-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) {
			.dnth-crb-modes {
				width: auto;
			}
		}
		.dnth-crb-mode-btn {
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
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}
		@media (max-width: 640px) {
			.dnth-crb-mode-btn {
				flex: 1 1 auto;
				padding: 8px 12px;
			}
		}
		.dnth-crb-mode-btn:hover,
		.dnth-crb-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-crb-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Grid */
		.dnth-crb-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-crb-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-crb-panel {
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
			.dnth-crb-panel {
				padding: 15px;
				border-radius: 16px;
			}
		}
		.dnth-crb-panel h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-crb-field {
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
		.dnth-crb-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-crb-input,
		.dnth-crb-select {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 42px;
			padding: 0 12px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-crb-input:focus,
		.dnth-crb-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-crb-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-crb-copy {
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
			.dnth-crb-copy {
				width: 100%;
			}
		}
		.dnth-crb-copy:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-crb-copy.is-copied {
			background: #15803d;
		}
		.dnth-crb-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 250px;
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
			.dnth-crb-code {
				min-height: 205px;
				padding: 13px;
				font-size: 12px;
			}
		}
		.dnth-crb-code:focus {
			outline: none;
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}

		/* SEO & FAQ */
		.dnth-crb-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-crb-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-crb-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-crb-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-crb-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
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

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-crfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-crfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-crfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-crfaq-item summary {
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
			.dnth-crfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-crfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-crfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-crfaq-q-icon {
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
		.dnth-crfaq-item[open] .dnth-crfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-crfaq-chevron {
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
		.dnth-crfaq-item[open] .dnth-crfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-crfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-crfaq-answer {
				padding: 0 15px 15px 15px;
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
			border-radius: 14px;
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
			<p><?php esc_html_e( 'Generate clean canonical link tags and 301 redirect rules for HTML, WordPress, .htaccess, or Nginx locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-crb-wrap">
		<div class="dnth-container">
			<div class="dnth-crb-card">
				<div class="dnth-crb-topbar">
					<div class="dnth-crb-pills">
						<span class="dnth-crb-pill"><?php esc_html_e( 'Canonical & 301 Redirects Pro', 'devnahian' ); ?></span>
						<span class="dnth-crb-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-crb-note"><?php esc_html_e( 'HTML head, WordPress PHP, .htaccess & Nginx', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-crb-bar">
					<div class="dnth-crb-modes" role="group" aria-label="<?php esc_attr_e( 'Rule mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-crb-mode-btn is-active" data-rmode="canonical"><?php esc_html_e( 'Canonical Tag', 'devnahian' ); ?></button>
						<button type="button" class="dnth-crb-mode-btn" data-rmode="redirect"><?php esc_html_e( '301 Redirect Rule', 'devnahian' ); ?></button>
					</div>
					<span class="dnth-crb-note" id="dnth-r-mode-note"><?php esc_html_e( 'Canonical link tag or WordPress hook', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-crb-grid">
					<div class="dnth-crb-panel">
						<h2><?php esc_html_e( 'URL & Target Inputs', 'devnahian' ); ?></h2>

						<!-- Canonical Inputs -->
						<div id="dnth-r-can-box" style="display:flex;flex-direction:column;gap:12px;">
							<div class="dnth-crb-field">
								<label for="dnth-r-can-url"><?php esc_html_e( 'Preferred Canonical URL', 'devnahian' ); ?></label>
								<input type="text" id="dnth-r-can-url" class="dnth-crb-input" value="<?php echo esc_attr( $site_home_url . 'sample-page/' ); ?>" />
							</div>
							<div class="dnth-crb-field">
								<label for="dnth-r-can-fmt"><?php esc_html_e( 'Output Format', 'devnahian' ); ?></label>
								<select id="dnth-r-can-fmt" class="dnth-crb-select">
									<option value="html" selected><?php esc_html_e( 'HTML Head (<link rel="canonical">)', 'devnahian' ); ?></option>
									<option value="wp_head"><?php esc_html_e( 'WordPress PHP (wp_head hook)', 'devnahian' ); ?></option>
								</select>
							</div>
						</div>

						<!-- Redirect Inputs -->
						<div id="dnth-r-red-box" style="display:none;flex-direction:column;gap:12px;">
							<div class="dnth-crb-field">
								<label for="dnth-r-from"><?php esc_html_e( 'Old Path or URL', 'devnahian' ); ?></label>
								<input type="text" id="dnth-r-from" class="dnth-crb-input" value="/old-page/" />
							</div>
							<div class="dnth-crb-field">
								<label for="dnth-r-to"><?php esc_html_e( 'New Target URL', 'devnahian' ); ?></label>
								<input type="text" id="dnth-r-to" class="dnth-crb-input" value="<?php echo esc_attr( $site_home_url . 'new-page/' ); ?>" />
							</div>
							<div class="dnth-crb-field">
								<label for="dnth-r-target"><?php esc_html_e( 'Output Format', 'devnahian' ); ?></label>
								<select id="dnth-r-target" class="dnth-crb-select">
									<option value="wp"><?php esc_html_e( 'WordPress PHP (template_redirect)', 'devnahian' ); ?></option>
									<option value="htaccess"><?php esc_html_e( 'Apache .htaccess (Redirect 301)', 'devnahian' ); ?></option>
									<option value="nginx"><?php esc_html_e( 'Nginx (return 301)', 'devnahian' ); ?></option>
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
							<li><strong><?php esc_html_e( 'Enter Clean URLs & Format:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Provide your preferred canonical URL or old path and new destination URL, then pick your target format.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy & Deploy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Copy Rule and place the output in your head template, WordPress snippet, .htaccess, or Nginx config.', 'devnahian' ); ?></li>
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
									<span><?php esc_html_e( 'Can I generate WordPress PHP, .htaccess, and Nginx 301 rules?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-crfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-crfaq-answer">
								<p><?php esc_html_e( 'Yes. Choose WordPress PHP, Apache .htaccess, or Nginx under Output Format in 301 Redirect Rule mode.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom WordPress architecture, migrations, or web tools.', 'devnahian' ); ?></p>
								<div class="dnth-crfaq-cta-box">
									<span class="dnth-crfaq-cta-text"><?php esc_html_e( 'Need custom WordPress setup or web tools?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-crfaq-cta-btn">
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
			var canFmtEl = document.getElementById('dnth-r-can-fmt');
			var fromEl = document.getElementById('dnth-r-from');
			var toEl = document.getElementById('dnth-r-to');
			var targetEl = document.getElementById('dnth-r-target');
			var codeEl = document.getElementById('dnth-r-code');
			var copyBtn = document.getElementById('dnth-r-copy-btn');
			var copyLabel = document.getElementById('dnth-r-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-crb-faq details.dnth-crfaq-item');

			var currentMode = 'canonical';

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
				return String(str || '')
					.replace(/&/g, '&amp;')
					.replace(/"/g, '&quot;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;');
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
					var toUrl = (toEl ? toEl.value.trim() : '') || '/new-page/';
					var fmt = (targetEl ? targetEl.value : 'wp') || 'wp';

					if (fmt === 'htaccess') {
						codeEl.value = 'Redirect 301 ' + fromPath + ' ' + toUrl;
					} else if (fmt === 'nginx') {
						var exactPath = fromPath === '/' ? '/' : fromPath.replace(/\/+$/, '');
						codeEl.value = 'location = ' + exactPath + ' {\n\treturn 301 ' + toUrl + ';\n}';
					} else {
						var cleanCompare = fromPath.replace(/\/+$/, '');
						codeEl.value = [
							'add_action( \'template_redirect\', function() {',
							'\tif ( is_admin() || wp_doing_ajax() ) {',
							'\t\treturn;',
							'\t}',
							'\t$raw_uri  = isset( $_SERVER[\'REQUEST_URI\'] ) ? wp_unslash( $_SERVER[\'REQUEST_URI\'] ) : \'\';',
							'\t$req_path = wp_parse_url( (string) $raw_uri, PHP_URL_PATH );',
							'\tif ( rtrim( (string) $req_path, \'/\' ) === \'' + escPhp(cleanCompare) + '\' ) {',
							'\t\twp_safe_redirect( \'' + escPhp(toUrl) + '\', 301 );',
							'\t\texit;',
							'\t}',
							'} );'
						].join('\n');
					}
				} else {
					if (modeNoteEl) modeNoteEl.textContent = 'Canonical link tag or WordPress hook';
					var canUrl = (canUrlEl ? canUrlEl.value.trim() : '') || 'https://example.com/sample-page/';
					var canFmt = canFmtEl ? canFmtEl.value : 'html';

					if (canFmt === 'wp_head') {
						codeEl.value = [
							'add_action( \'wp_head\', function() {',
							'\tif ( is_admin() ) {',
							'\t\treturn;',
							'\t}',
							'\techo \'\\n<link rel="canonical" href="\' . esc_url( \'' + escPhp(canUrl) + '\' ) . \'" />\\n\';',
							'}, 5 );'
						].join('\n');
					} else {
						codeEl.value = '<link rel="canonical" href="' + escAttr(canUrl) + '" />';
					}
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

			[canUrlEl, canFmtEl, fromEl, toEl, targetEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', renderRule);
			});

			if (copyBtn && codeEl) {
				copyBtn.addEventListener('click', function() {
					if (!codeEl.value.trim()) return;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Rule';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(codeEl.value).then(done).catch(function() {
							codeEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						codeEl.select();
						try { document.execCommand('copy'); } catch (e) {}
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