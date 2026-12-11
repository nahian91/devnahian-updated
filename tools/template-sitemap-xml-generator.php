<?php
/**
 * Template Name: Tool - XML Sitemap Generator
 * Description: Client-side XML sitemap (sitemap.xml) generator from a list of URLs with changefreq, priority, custom lastmod date, deduplication, trailing-slash normalizer, one-click copy, and .xml download with mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'XML Sitemap Generator', 'devnahian' );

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

$contact_page_url  = home_url( '/contact/' );
$default_site_url  = home_url( '/' );
$default_today_iso = wp_date( 'Y-m-d' );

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
				'Generates valid sitemap.xml documents from newline-separated URLs',
				'Supports optional lastmod date, changefreq, priority, deduplication, and slash normalization',
				'One-click XML copy and sitemap.xml file download',
				'Zero server upload browser-only sitemap generator',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How do I format URLs inside the XML Sitemap Generator?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Enter one full http:// or https:// URL per line (optionally followed by | priority | YYYY-MM-DD); blank and duplicate lines are handled automatically.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How do I download the generated sitemap as an XML file?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Click Download sitemap.xml above the XML output box or use Copy XML to copy the markup.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'What do changefreq, priority, and lastmod do in a sitemap?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'They provide optional metadata hints to search crawlers about update frequency, relative URL priority, and modification date.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my URL lists stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Sitemap generation runs locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request technical SEO or WordPress development help?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need technical SEO support, WordPress setup, or custom web tools, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-xsg-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-xsg-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-xsg-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-xsg-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-xsg-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-xsg-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-xsg-pill {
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
		.dnth-xsg-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-xsg-note {
			font-size: 12.5px;
			font-weight: 700;
			color: #475569;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* Grid */
		.dnth-xsg-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-xsg-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-xsg-panel {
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
			.dnth-xsg-panel {
				padding: 15px;
				border-radius: 16px;
				gap: 12px;
			}
		}
		.dnth-xsg-panel h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-xsg-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}
		@media (max-width: 560px) {
			.dnth-xsg-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-xsg-field {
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
		.dnth-xsg-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-xsg-hint {
			font-size: 11.5px;
			color: #64748b;
			font-weight: 600;
		}
		.dnth-xsg-input,
		.dnth-xsg-select,
		.dnth-xsg-textarea {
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
		}
		.dnth-xsg-input,
		.dnth-xsg-select {
			height: 40px;
			padding: 0 11px;
		}
		.dnth-xsg-textarea {
			min-height: 155px;
			padding: 12px;
			line-height: 1.62;
			resize: vertical;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			background: #0f172a;
			border-color: #1e293b;
			color: #f8fafc;
		}
		.dnth-xsg-input:focus,
		.dnth-xsg-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-xsg-textarea:focus,
		.dnth-xsg-xml:focus {
			outline: none;
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}
		.dnth-xsg-check {
			display: flex;
			align-items: center;
			gap: 8px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 13px;
			padding: 11px 13px;
			font-size: 12.8px;
			font-weight: 700;
			color: #0f172a;
			cursor: pointer;
		}
		.dnth-xsg-check input {
			width: 16px;
			height: 16px;
			accent-color: #0284c7;
			flex-shrink: 0;
		}
		.dnth-xsg-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-xsg-actions {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		@media (max-width: 480px) {
			.dnth-xsg-actions {
				width: 100%;
			}
		}
		.dnth-xsg-btn-dark {
			padding: 9px 15px;
			min-height: 40px;
			border-radius: 11px;
			border: none;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			color: #ffffff;
			font-size: 12.2px;
			font-weight: 700;
			cursor: pointer;
			box-shadow: 0 6px 14px rgba(2, 132, 199, 0.22);
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) {
			.dnth-xsg-btn-dark,
			.dnth-xsg-btn-light {
				flex: 1 1 auto;
				text-align: center;
			}
		}
		.dnth-xsg-btn-dark:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-xsg-btn-light {
			padding: 9px 14px;
			min-height: 40px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.2px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-xsg-btn-light:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}
		.dnth-xsg-btn-light.is-copied {
			background: #15803d;
			border-color: #15803d;
			color: #ffffff;
		}
		.dnth-xsg-xml {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 365px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.62;
			resize: vertical;
		}
		@media (max-width: 640px) {
			.dnth-xsg-xml {
				min-height: 290px;
				padding: 13px;
				font-size: 11.8px;
			}
		}

		/* SEO & FAQ */
		.dnth-xsg-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-xsg-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-xsg-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-xsg-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-xsg-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-xsg-seo-card p,
		.dnth-xsg-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-xsg-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-xsg-seo-card ol,
		.dnth-xsg-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-xsg-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-xsfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-xsfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-xsfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-xsfaq-item summary {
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
			.dnth-xsfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-xsfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-xsfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-xsfaq-q-icon {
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
		.dnth-xsfaq-item[open] .dnth-xsfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-xsfaq-chevron {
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
		.dnth-xsfaq-item[open] .dnth-xsfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-xsfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-xsfaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-xsfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-xsfaq-cta-box {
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
		.dnth-xsfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-xsfaq-cta-btn {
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
		.dnth-xsfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Generate a clean sitemap.xml document from a list of URLs with optional lastmod, changefreq, and priority locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-xsg-wrap">
		<div class="dnth-container">
			<div class="dnth-xsg-card">
				<div class="dnth-xsg-topbar">
					<div class="dnth-xsg-pills">
						<span class="dnth-xsg-pill"><?php esc_html_e( 'XML Sitemap Pro', 'devnahian' ); ?></span>
						<span class="dnth-xsg-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-xsg-note" id="dnth-x-count-note">3 valid URLs</span>
				</div>

				<!-- Workspace -->
				<div class="dnth-xsg-grid">
					<div class="dnth-xsg-panel">
						<h2><?php esc_html_e( 'URLs & Sitemap Options', 'devnahian' ); ?></h2>

						<div class="dnth-xsg-field">
							<label for="dnth-x-urls"><?php esc_html_e( 'URLs (One Per Line)', 'devnahian' ); ?></label>
							<span class="dnth-xsg-hint"><?php esc_html_e( 'Optional per-line override: URL | Priority | YYYY-MM-DD', 'devnahian' ); ?></span>
							<textarea id="dnth-x-urls" class="dnth-xsg-textarea" aria-label="<?php esc_attr_e( 'URLs one per line', 'devnahian' ); ?>"><?php echo esc_textarea( trailingslashit( $default_site_url ) . " | 1.0\n" . trailingslashit( $tools_hub_url ) . "\n" . trailingslashit( $contact_page_url ) ); ?></textarea>
						</div>

						<div class="dnth-xsg-row-2">
							<div class="dnth-xsg-field">
								<label for="dnth-x-freq"><?php esc_html_e( 'Change Frequency', 'devnahian' ); ?></label>
								<select id="dnth-x-freq" class="dnth-xsg-select">
									<option value="weekly" selected>weekly</option>
									<option value="daily">daily</option>
									<option value="monthly">monthly</option>
									<option value="yearly">yearly</option>
								</select>
							</div>
							<div class="dnth-xsg-field">
								<label for="dnth-x-prio"><?php esc_html_e( 'Default Priority', 'devnahian' ); ?></label>
								<select id="dnth-x-prio" class="dnth-xsg-select">
									<option value="0.8" selected>0.8</option>
									<option value="1.0">1.0</option>
									<option value="0.6">0.6</option>
									<option value="0.5">0.5</option>
								</select>
							</div>
						</div>

						<div class="dnth-xsg-row-2">
							<div class="dnth-xsg-field">
								<label for="dnth-x-date"><?php esc_html_e( 'Default Lastmod Date', 'devnahian' ); ?></label>
								<input type="date" id="dnth-x-date" class="dnth-xsg-input" value="<?php echo esc_attr( $default_today_iso ); ?>" />
							</div>
							<div class="dnth-xsg-field">
								<label for="dnth-x-slash"><?php esc_html_e( 'Trailing Slash', 'devnahian' ); ?></label>
								<select id="dnth-x-slash" class="dnth-xsg-select">
									<option value="keep" selected><?php esc_html_e( 'Keep As Entered', 'devnahian' ); ?></option>
									<option value="add"><?php esc_html_e( 'Ensure Trailing /', 'devnahian' ); ?></option>
									<option value="strip"><?php esc_html_e( 'Remove Trailing /', 'devnahian' ); ?></option>
								</select>
							</div>
						</div>

						<label class="dnth-xsg-check">
							<input type="checkbox" id="dnth-x-lastmod" checked />
							<span><?php esc_html_e( 'Include <lastmod> tag in generated URLs', 'devnahian' ); ?></span>
						</label>

						<label class="dnth-xsg-check">
							<input type="checkbox" id="dnth-x-dedupe" checked />
							<span><?php esc_html_e( 'Remove duplicate URLs automatically', 'devnahian' ); ?></span>
						</label>
					</div>

					<div class="dnth-xsg-panel">
						<div class="dnth-xsg-out-head">
							<h2><?php esc_html_e( 'Generated sitemap.xml', 'devnahian' ); ?></h2>
							<div class="dnth-xsg-actions">
								<button type="button" class="dnth-xsg-btn-light" id="dnth-x-copy-btn">
									<span id="dnth-x-copy-label"><?php esc_html_e( 'Copy XML', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-xsg-btn-dark" id="dnth-x-dl-btn"><?php esc_html_e( 'Download sitemap.xml', 'devnahian' ); ?></button>
							</div>
						</div>
						<textarea id="dnth-x-xml" class="dnth-xsg-xml" aria-label="<?php esc_attr_e( 'Generated sitemap.xml markup', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-xsg-seo">
				<div class="dnth-xsg-seo-grid">
					<div class="dnth-xsg-seo-card">
						<h2><?php esc_html_e( 'How to Generate a sitemap.xml File', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste Your URLs:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter full http:// or https:// URLs, one URL per line.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Choose Metadata Options:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pick change frequency, priority, trailing slash handling, and whether to include <lastmod>.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Download:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Download sitemap.xml to save the file or Copy XML to copy the markup.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-xsg-seo-card">
						<h2><?php esc_html_e( 'XML Sitemap Best Practices', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Include Canonical URLs Only:', 'devnahian' ); ?></strong> <?php esc_html_e( 'List clean, indexable URLs rather than redirected, blocked, or duplicate URLs.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep URLs Properly Escaped:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Special characters like & in URLs are XML-escaped automatically in the generated output.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Host at Root or Submit in Search Console:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Upload sitemap.xml to your site root or submit its URL in your search console.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-xsg-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-xsfaq-list" id="dnth-xsg-faq">
						<details class="dnth-xsfaq-item" open>
							<summary>
								<span class="dnth-xsfaq-q-left">
									<span class="dnth-xsfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I format URLs inside the XML Sitemap Generator?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-xsfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-xsfaq-answer">
								<p><?php esc_html_e( 'Enter one http:// or https:// URL per line; empty lines are skipped automatically.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-xsfaq-item">
							<summary>
								<span class="dnth-xsfaq-q-left">
									<span class="dnth-xsfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I download the generated sitemap as an XML file?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-xsfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-xsfaq-answer">
								<p><?php esc_html_e( 'Click Download sitemap.xml above the XML box or use Copy XML to copy the markup.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-xsfaq-item">
							<summary>
								<span class="dnth-xsfaq-q-left">
									<span class="dnth-xsfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'What do changefreq, priority, and lastmod do in a sitemap?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-xsfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-xsfaq-answer">
								<p><?php esc_html_e( 'They provide optional hints to crawlers about update frequency, relative priority, and last modification date.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-xsfaq-item">
							<summary>
								<span class="dnth-xsfaq-q-left">
									<span class="dnth-xsfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my URL lists stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-xsfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-xsfaq-answer">
								<p><?php esc_html_e( 'No. Sitemap generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-xsfaq-item">
							<summary>
								<span class="dnth-xsfaq-q-left">
									<span class="dnth-xsfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request technical SEO or WordPress development help?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-xsfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-xsfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need technical SEO support, WordPress setup, or custom web tools, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-xsfaq-cta-box">
									<span class="dnth-xsfaq-cta-text"><?php esc_html_e( 'Need technical SEO or WordPress help?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-xsfaq-cta-btn">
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
			var urlsEl = document.getElementById('dnth-x-urls');
			var freqEl = document.getElementById('dnth-x-freq');
			var prioEl = document.getElementById('dnth-x-prio');
			var dateEl = document.getElementById('dnth-x-date');
			var slashEl = document.getElementById('dnth-x-slash');
			var lastmodEl = document.getElementById('dnth-x-lastmod');
			var dedupeEl = document.getElementById('dnth-x-dedupe');
			var xmlEl = document.getElementById('dnth-x-xml');
			var countNoteEl = document.getElementById('dnth-x-count-note');
			var copyBtn = document.getElementById('dnth-x-copy-btn');
			var copyLabel = document.getElementById('dnth-x-copy-label');
			var dlBtn = document.getElementById('dnth-x-dl-btn');
			var faqDetails = document.querySelectorAll('#dnth-xsg-faq details.dnth-xsfaq-item');

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function escXml(str) {
				return String(str || '')
					.replace(/&/g, '&amp;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;')
					.replace(/"/g, '&quot;')
					.replace(/'/g, '&apos;');
			}

			function normalizeSlash(urlStr, slashMode) {
				try {
					var parsed = new URL(urlStr);
					if (slashMode === 'add') {
						if (!parsed.pathname.endsWith('/') && !/\.[a-z0-9]{1,8}$/i.test(parsed.pathname)) {
							parsed.pathname += '/';
						}
					} else if (slashMode === 'strip') {
						if (parsed.pathname.length > 1 && parsed.pathname.endsWith('/')) {
							parsed.pathname = parsed.pathname.replace(/\/+$/, '');
						}
					}
					return parsed.toString();
				} catch (e) {
					return urlStr;
				}
			}

			function renderSitemap() {
				if (!xmlEl) return;
				var rawLines = (urlsEl ? urlsEl.value : '').split(/\r?\n/);
				var defaultFreq = (freqEl && freqEl.value) || 'weekly';
				var defaultPrio = (prioEl && prioEl.value) || '0.8';
				var defaultDate = (dateEl && dateEl.value.trim()) || '';
				var slashMode = (slashEl && slashEl.value) || 'keep';
				var includeLastmod = !!(lastmodEl && lastmodEl.checked);
				var dedupe = !!(dedupeEl && dedupeEl.checked);

				var seen = {};
				var entries = [];

				rawLines.forEach(function(line) {
					var trimmed = line.trim();
					if (!trimmed) return;
					var cols = trimmed.split('|').map(function(c) { return c.trim(); });
					var u = cols[0] || '';
					if (!u) return;
					if (!/^https?:\/\//i.test(u)) {
						u = 'https://' + u.replace(/^\/+/, '');
					}
					u = normalizeSlash(u, slashMode);

					if (dedupe) {
						if (seen[u]) return;
						seen[u] = true;
					}

					var customPrio = cols[1] && /^(0(\.\d+)?|1(\.0+)?)$/.test(cols[1]) ? Number(cols[1]).toFixed(1) : defaultPrio;
					var customDate = cols[2] && /^\d{4}-\d{2}-\d{2}$/.test(cols[2]) ? cols[2] : defaultDate;

					entries.push({
						loc: u,
						prio: customPrio,
						lastmod: customDate
					});
				});

				if (countNoteEl) {
					countNoteEl.textContent = entries.length + (entries.length === 1 ? ' valid URL' : ' valid URLs');
				}

				var parts = [
					'<?xml version="1.0" encoding="UTF-8"?>',
					'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
				];

				entries.forEach(function(item) {
					parts.push('  <url>');
					parts.push('    <loc>' + escXml(item.loc) + '</loc>');
					if (includeLastmod && item.lastmod) {
						parts.push('    <lastmod>' + escXml(item.lastmod) + '</lastmod>');
					}
					parts.push('    <changefreq>' + escXml(defaultFreq) + '</changefreq>');
					parts.push('    <priority>' + escXml(item.prio) + '</priority>');
					parts.push('  </url>');
				});

				parts.push('</urlset>');
				xmlEl.value = parts.join('\n');
			}

			[urlsEl, freqEl, prioEl, dateEl, slashEl, lastmodEl, dedupeEl].forEach(function(el) {
				if (!el) return;
				var evt = (el.tagName === 'SELECT' || el.type === 'checkbox') ? 'change' : 'input';
				el.addEventListener(evt, renderSitemap);
			});

			if (copyBtn && xmlEl) {
				copyBtn.addEventListener('click', function() {
					if (!xmlEl.value.trim()) return;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy XML';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(xmlEl.value).then(done).catch(function() {
							xmlEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						xmlEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			if (dlBtn && xmlEl) {
				dlBtn.addEventListener('click', function() {
					if (!xmlEl.value.trim()) return;
					var blob = new Blob([xmlEl.value], { type: 'application/xml;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = 'sitemap.xml';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(url); }, 1000);
				});
			}

			renderSitemap();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();