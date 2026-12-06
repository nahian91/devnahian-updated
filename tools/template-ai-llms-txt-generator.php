<?php
/**
 * Template Name: Tool - AI llms.txt & ai.txt Generator
 * Description: Client-side AI llms.txt, llms-full.txt, and ai.txt generator for ChatGPT, Claude, Perplexity, and AI crawlers with live usage counter, copy/download actions, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_llms_slug   = 'ai_llms_txt_generator';
$dnth_llms_option = 'dnth_tool_usage_' . $dnth_llms_slug;
$dnth_llms_base   = 4320;

if ( false === get_option( $dnth_llms_option ) ) {
	add_option( $dnth_llms_option, $dnth_llms_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_llms_usage'] ) && '1' === $_POST['dnth_bump_llms_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_llms_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_llms_option, $dnth_llms_base );
		if ( $current < $dnth_llms_base ) {
			$current = $dnth_llms_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_llms_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'AI llms.txt & ai.txt Generator', 'devnahian' );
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

$contact_page_url    = home_url( '/contact/' );
$server_llms_count   = max( $dnth_llms_base, (int) get_option( $dnth_llms_option, $dnth_llms_base ) );
$llms_usage_nonce    = wp_create_nonce( 'dnth_llms_usage_nonce' );
$site_name_default   = get_bloginfo( 'name' ) ?: 'DevNahian';
$site_tagline_def    = get_bloginfo( 'description' ) ?: 'WordPress engineering, technical SEO, and client-side web tools.';
$site_home_default   = home_url( '/' );
$site_sitemap_def    = home_url( '/sitemap_index.xml' );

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
				'Markdown-structured llms.txt generator for AI crawlers and assistants',
				'Detailed llms-full.txt and AI crawler policy ai.txt builder',
				'Dynamic key links and documentation sections',
				'One-click copy and direct file download with zero server upload',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'What is llms.txt and why do websites use it?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'llms.txt is a clean Markdown file placed at the root of a website to help large language models and AI search assistants discover key pages, documentation, and concise site context.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Where should I upload llms.txt on a WordPress site?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Upload llms.txt to your domain root directory (such as public_html/llms.txt) so it is accessible at https://yourdomain.com/llms.txt.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does llms.txt replace robots.txt or XML sitemaps?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. llms.txt complements robots.txt and XML sitemaps by offering a curated, LLM-friendly overview of important pages and resources.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my site details saved on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. File generation and copying run locally inside your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help with WordPress SEO or custom web tools?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress setup, technical SEO support, or tailored browser utilities, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-llms-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-llms-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-llms-card {
				padding: 18px;
			}
		}
		.dnth-llms-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-llms-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-llms-pill {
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
		.dnth-llms-pill.is-blue {
			background: #f0f9ff;
			border-color: #bae6fd;
			color: #0369a1;
		}
		.dnth-llms-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-llms-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-llms-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Format Switcher Bar */
		.dnth-llms-modebar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 16px;
			padding: 14px 18px;
			margin-bottom: 22px;
		}
		.dnth-llms-modes {
			display: inline-flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-llms-mode-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 15px;
			border-radius: 999px;
			font-size: 12.5px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-llms-mode-btn:hover {
			border-color: #6d28d9;
			color: #6d28d9;
		}
		.dnth-llms-mode-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Main Grid */
		.dnth-llms-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-llms-grid {
				grid-template-columns: 1fr;
			}
		}

		.dnth-llms-form {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-lfield {
			display: flex;
			flex-direction: column;
			gap: 6px;
		}
		.dnth-lfield label {
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-linput,
		.dnth-ltextarea {
			width: 100%;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 13.5px;
			font-family: inherit;
		}
		.dnth-linput {
			height: 40px;
			padding: 0 12px;
		}
		.dnth-ltextarea {
			padding: 10px 12px;
			line-height: 1.55;
			resize: vertical;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
		}
		.dnth-linput:focus,
		.dnth-ltextarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-lrow-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 580px) {
			.dnth-lrow-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-lcheck {
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 12.8px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
		}
		.dnth-lcheck input {
			accent-color: #0284c7;
			width: 15px;
			height: 15px;
		}

		/* Output Panel */
		.dnth-llms-out {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-llms-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-llms-out-head h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-llms-btns {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-llms-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: background 0.15s ease;
		}
		.dnth-llms-copy:hover {
			background: #0284c7;
		}
		.dnth-llms-copy.is-copied {
			background: #15803d;
		}
		.dnth-llms-dl {
			padding: 8px 13px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-llms-dl:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-llms-code {
			width: 100%;
			min-height: 390px;
			padding: 16px;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.62;
			resize: vertical;
		}
		.dnth-llms-code:focus {
			outline: none;
			border-color: #0284c7;
		}
		.dnth-llms-foot {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
		}
		.dnth-llms-badge {
			padding: 3px 10px;
			border-radius: 999px;
			font-size: 11.5px;
			font-weight: 800;
			background: #ede9fe;
			color: #5b21b6;
		}

		/* SEO & FAQ */
		.dnth-llms-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-llms-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-llms-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-llms-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-llms-seo-card p,
		.dnth-llms-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-llms-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-llms-seo-card ol,
		.dnth-llms-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-llms-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-lfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-lfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-lfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-lfaq-item summary {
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
		.dnth-lfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-lfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-lfaq-q-icon {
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
		.dnth-lfaq-item[open] .dnth-lfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-lfaq-chevron {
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
		.dnth-lfaq-item[open] .dnth-lfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-lfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-lfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-lfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-lfaq-cta-box {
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
		.dnth-lfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-lfaq-cta-btn {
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
		.dnth-lfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Generate structured llms.txt, llms-full.txt, and ai.txt files so AI assistants and crawlers understand your site clearly.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-llms-wrap">
		<div class="dnth-container">
			<div class="dnth-llms-card">
				<div class="dnth-llms-topbar">
					<div class="dnth-llms-pills">
						<span class="dnth-llms-pill"><?php esc_html_e( 'AI Discovery & GEO', 'devnahian' ); ?></span>
						<span class="dnth-llms-pill is-blue"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-llms-pill is-green" title="<?php esc_attr_e( 'Total llms.txt files generated', 'devnahian' ); ?>">
							<span class="dnth-llms-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-llms-usage-num"><?php echo esc_html( number_format_i18n( $server_llms_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-llms-note"><?php esc_html_e( 'Ready for ChatGPT, Claude, Perplexity & AI Search', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Switcher -->
				<div class="dnth-llms-modebar">
					<div class="dnth-llms-modes" role="group" aria-label="<?php esc_attr_e( 'Output file format', 'devnahian' ); ?>">
						<button type="button" class="dnth-llms-mode-btn is-active" data-lmode="llms">llms.txt</button>
						<button type="button" class="dnth-llms-mode-btn" data-lmode="full">llms-full.txt</button>
						<button type="button" class="dnth-llms-mode-btn" data-lmode="ai">ai.txt</button>
					</div>
					<span class="dnth-llms-note"><?php esc_html_e( 'Upload to your domain root folder', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-llms-grid">
					<div class="dnth-llms-form">
						<div class="dnth-lrow-2">
							<div class="dnth-lfield">
								<label for="dnth-l-name"><?php esc_html_e( 'Site / Project Name', 'devnahian' ); ?></label>
								<input type="text" id="dnth-l-name" class="dnth-linput" value="<?php echo esc_attr( $site_name_default ); ?>" />
							</div>
							<div class="dnth-lfield">
								<label for="dnth-l-url"><?php esc_html_e( 'Homepage URL', 'devnahian' ); ?></label>
								<input type="url" id="dnth-l-url" class="dnth-linput" value="<?php echo esc_attr( $site_home_default ); ?>" />
							</div>
						</div>

						<div class="dnth-lfield">
							<label for="dnth-l-summary"><?php esc_html_e( 'Concise Site Summary (> blockquote)', 'devnahian' ); ?></label>
							<textarea id="dnth-l-summary" class="dnth-ltextarea" rows="2"><?php echo esc_textarea( $site_tagline_def ); ?></textarea>
						</div>

						<div class="dnth-lfield">
							<label for="dnth-l-sitemap"><?php esc_html_e( 'XML Sitemap URL', 'devnahian' ); ?></label>
							<input type="url" id="dnth-l-sitemap" class="dnth-linput" value="<?php echo esc_attr( $site_sitemap_def ); ?>" />
						</div>

						<div class="dnth-lfield">
							<label for="dnth-l-links"><?php esc_html_e( 'Key Pages (Format: Title | URL | Short Note — one per line)', 'devnahian' ); ?></label>
							<textarea id="dnth-l-links" class="dnth-ltextarea" rows="4"><?php echo esc_textarea( "Free Tools Hub | " . $tools_hub_url . " | Browser-based SEO, AI, and developer utilities\nContact & Custom Work | " . $contact_page_url . " | Custom WordPress and web development inquiries" ); ?></textarea>
						</div>

						<div class="dnth-lfield">
							<label for="dnth-l-notes"><?php esc_html_e( 'Additional Context / Notes for AI Assistants', 'devnahian' ); ?></label>
							<textarea id="dnth-l-notes" class="dnth-ltextarea" rows="2">All tools run client-side in the browser without uploading user files to external servers.</textarea>
						</div>

						<label class="dnth-lcheck">
							<input type="checkbox" id="dnth-l-allow-ai" checked />
							<span><?php esc_html_e( 'Allow AI search & assistant indexing of public documentation and tools', 'devnahian' ); ?></span>
						</label>
					</div>

					<div class="dnth-llms-out">
						<div class="dnth-llms-out-head">
							<h2 id="dnth-l-out-title"><?php esc_html_e( 'Generated llms.txt', 'devnahian' ); ?></h2>
							<div class="dnth-llms-btns">
								<button type="button" class="dnth-llms-copy" id="dnth-l-copy-btn">
									<span id="dnth-l-copy-label"><?php esc_html_e( 'Copy File', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-llms-dl" id="dnth-l-dl-btn"><?php esc_html_e( 'Download', 'devnahian' ); ?></button>
							</div>
						</div>

						<textarea id="dnth-l-output" class="dnth-llms-code" aria-label="<?php esc_attr_e( 'Generated llms.txt content', 'devnahian' ); ?>"></textarea>

						<div class="dnth-llms-foot">
							<span id="dnth-l-stats">0 lines • 0 chars</span>
							<span class="dnth-llms-badge" id="dnth-l-badge">llms.txt</span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-llms-seo">
				<div class="dnth-llms-seo-grid">
					<div class="dnth-llms-seo-card">
						<h2><?php esc_html_e( 'How to Create & Publish llms.txt', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Add Site Identity & Summary:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter your site name, URL, and a clear one-sentence description of what your website covers.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'List Priority Pages & Sitemap:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Add your most helpful hubs, guides, or tools along with concise descriptions so AI models prioritize accurate links.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Download & Upload to Root:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Save the file as llms.txt (or llms-full.txt / ai.txt) and upload it to your site root directory.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-llms-seo-card">
						<h2><?php esc_html_e( 'Practical Tips for AI Readability', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Descriptions Accurate:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Write factual, plain-language summaries rather than keyword stuffing.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Update When Major Pages Change:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Refresh your llms.txt file whenever you launch new tools, pillars, or documentation sections.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Pair With Clean HTML & Schema:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Structured headings, canonical tags, and JSON-LD schema help both search engines and AI answers.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-llms-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-lfaq-list" id="dnth-llms-faq">
						<details class="dnth-lfaq-item" open>
							<summary>
								<span class="dnth-lfaq-q-left">
									<span class="dnth-lfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
									</span>
									<span><?php esc_html_e( 'What is llms.txt and why do websites use it?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'llms.txt is a Markdown file placed at your site root to give AI crawlers and assistants a clean index of key pages and context.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lfaq-item">
							<summary>
								<span class="dnth-lfaq-q-left">
									<span class="dnth-lfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Where should I upload llms.txt on a WordPress site?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'Upload it to your root folder (such as public_html/llms.txt) so it loads directly at https://yourdomain.com/llms.txt.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lfaq-item">
							<summary>
								<span class="dnth-lfaq-q-left">
									<span class="dnth-lfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
									</span>
									<span><?php esc_html_e( 'Does llms.txt replace robots.txt or XML sitemaps?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'No. It works alongside robots.txt and XML sitemaps as a structured overview tailored for AI systems.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lfaq-item">
							<summary>
								<span class="dnth-lfaq-q-left">
									<span class="dnth-lfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my site details saved on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'No. File assembly and copying happen locally inside your browser.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-lfaq-item">
							<summary>
								<span class="dnth-lfaq-q-left">
									<span class="dnth-lfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help with WordPress SEO or custom web tools?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-lfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-lfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress setup, technical SEO support, or tailored browser utilities, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-lfaq-cta-box">
									<span class="dnth-lfaq-cta-text"><?php esc_html_e( 'Need WordPress SEO help or a custom web tool?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-lfaq-cta-btn">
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
			var modeBtns = document.querySelectorAll('.dnth-llms-mode-btn');
			var nameInput = document.getElementById('dnth-l-name');
			var urlInput = document.getElementById('dnth-l-url');
			var summaryInput = document.getElementById('dnth-l-summary');
			var sitemapInput = document.getElementById('dnth-l-sitemap');
			var linksInput = document.getElementById('dnth-l-links');
			var notesInput = document.getElementById('dnth-l-notes');
			var allowAiCheck = document.getElementById('dnth-l-allow-ai');

			var outTitle = document.getElementById('dnth-l-out-title');
			var outArea = document.getElementById('dnth-l-output');
			var copyBtn = document.getElementById('dnth-l-copy-btn');
			var copyLabel = document.getElementById('dnth-l-copy-label');
			var dlBtn = document.getElementById('dnth-l-dl-btn');
			var statsEl = document.getElementById('dnth-l-stats');
			var badgeEl = document.getElementById('dnth-l-badge');
			var usageNumEl = document.getElementById('dnth-llms-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-llms-faq details.dnth-lfaq-item');

			var mode = 'llms';
			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $llms_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_llms_usage', '1');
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

			function parseLinks(raw) {
				var out = [];
				String(raw || '').split(/\r?\n/).forEach(function(line) {
					var t = line.trim();
					if (!t) return;
					var parts = t.split('|').map(function(p) { return p.trim(); });
					if (parts.length >= 2 && parts[1]) {
						out.push({
							title: parts[0] || parts[1],
							url: parts[1],
							note: parts[2] || ''
						});
					}
				});
				return out;
			}

			function buildContent() {
				var name = (nameInput ? nameInput.value.trim() : '') || 'Website';
				var homeUrl = (urlInput ? urlInput.value.trim() : '') || 'https://example.com/';
				var summary = (summaryInput ? summaryInput.value.trim() : '') || 'Website overview and resources.';
				var sitemap = sitemapInput ? sitemapInput.value.trim() : '';
				var notes = notesInput ? notesInput.value.trim() : '';
				var allowAi = allowAiCheck ? allowAiCheck.checked : true;
				var links = parseLinks(linksInput ? linksInput.value : '');

				if (mode === 'ai') {
					var aiLines = [
						'# ai.txt — AI Crawler & Assistant Guidance',
						'Site: ' + name,
						'URL: ' + homeUrl,
						'Policy: ' + (allowAi ? 'allow' : 'disallow'),
						'LLMs-Index: ' + homeUrl.replace(/\/+$/, '') + '/llms.txt'
					];
					if (sitemap) aiLines.push('Sitemap: ' + sitemap);
					if (notes) aiLines.push('Notes: ' + notes);
					return aiLines.join('\n');
				}

				var md = ['# ' + name, '', '> ' + summary];
				if (links.length) {
					md.push('', '## Key Pages');
					links.forEach(function(item) {
						var line = '- [' + item.title + '](' + item.url + ')';
						if (item.note) line += ': ' + item.note;
						md.push(line);
					});
				}
				if (sitemap) {
					md.push('', '## Sitemap', '- [XML Sitemap](' + sitemap + ')');
				}
				if (notes) {
					md.push('', '## Usage Context', notes);
				}
				if (mode === 'full') {
					md.push(
						'',
						'## Extended Site Profile',
						'- Primary Domain: ' + homeUrl,
						'- AI Indexing Preference: ' + (allowAi ? 'Permitted for public reference and discovery' : 'Restricted')
					);
				}
				return md.join('\n');
			}

			function getFileName() {
				if (mode === 'full') return 'llms-full.txt';
				if (mode === 'ai') return 'ai.txt';
				return 'llms.txt';
			}

			function updateOutput() {
				var text = buildContent();
				var fname = getFileName();
				if (outArea) outArea.value = text;
				if (outTitle) outTitle.textContent = 'Generated ' + fname;
				if (badgeEl) badgeEl.textContent = fname;
				if (statsEl) {
					var lines = text ? text.split(/\r?\n/).length : 0;
					statsEl.textContent = lines + ' lines • ' + text.length + ' chars';
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-lmode') || 'llms';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					updateOutput();
				});
			});

			[nameInput, urlInput, summaryInput, sitemapInput, linksInput, notesInput, allowAiCheck].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.type === 'checkbox' ? 'change' : 'input', updateOutput);
			});

			if (copyBtn && outArea) {
				copyBtn.addEventListener('click', function() {
					if (!outArea.value) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy File';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(outArea.value).then(done).catch(function() {
							outArea.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						outArea.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			if (dlBtn && outArea) {
				dlBtn.addEventListener('click', function() {
					if (!outArea.value) return;
					bumpUsage();
					var blob = new Blob([outArea.value], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = getFileName();
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			updateOutput();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();