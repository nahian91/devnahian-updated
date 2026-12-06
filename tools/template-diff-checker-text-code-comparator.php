<?php
/**
 * Template Name: Tool - Diff Checker (Side-by-Side Text & Code Comparator)
 * Description: Client-side line-by-line text and code diff comparator with LCS alignment, added/removed/unchanged line breakdown, ignore-whitespace option, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_dif_slug   = 'text_code_diff_checker';
$dnth_dif_option = 'dnth_tool_usage_' . $dnth_dif_slug;
$dnth_dif_base   = 2640;

if ( false === get_option( $dnth_dif_option ) ) {
	add_option( $dnth_dif_option, $dnth_dif_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_dif_usage'] ) && '1' === $_POST['dnth_bump_dif_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_dif_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_dif_option, $dnth_dif_base );
		if ( $current < $dnth_dif_base ) {
			$current = $dnth_dif_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_dif_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Diff Checker (Side-by-Side Text & Code Comparator)', 'devnahian' );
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
$server_dif_count = max( $dnth_dif_base, (int) get_option( $dnth_dif_option, $dnth_dif_base ) );
$dif_usage_nonce  = wp_create_nonce( 'dnth_dif_usage_nonce' );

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
				'Line-by-line text and code comparison highlighting additions and removals',
				'Optional whitespace trimming before comparing lines',
				'Added and removed line counters with diff summary export',
				'Zero server upload browser-only comparison utility',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How does this diff checker compare two versions of text or code?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It splits both inputs into lines, aligns matching lines using longest-common-subsequence logic, and highlights lines removed from the original alongside lines added in the revised version.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'When should I enable Trim Whitespace?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Enable Trim Whitespace when indentation or trailing spaces changed during copy-pasting and you only want to inspect content or logic changes.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does the diff tool handle very large multi-thousand-line files?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It works best on typical snippets, configs, and drafts up to several hundred lines so browser memory and rendering stay responsive.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my code snippets or drafts uploaded to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Line comparison and summary generation run locally inside your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom developer tools or WordPress engineering?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, code reviews, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-dif-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-dif-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-dif-card {
				padding: 18px;
			}
		}
		.dnth-dif-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-dif-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-dif-pill {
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
		.dnth-dif-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-dif-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-dif-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Action Bar */
		.dnth-dif-bar {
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
		.dnth-dif-bar-left {
			display: flex;
			align-items: center;
			gap: 14px;
			flex-wrap: wrap;
		}
		.dnth-dif-check {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			font-size: 13px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
		}
		.dnth-dif-check input {
			accent-color: #0284c7;
			width: 15px;
			height: 15px;
		}
		.dnth-dif-stats {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 800;
		}
		.dnth-dif-stat-add {
			padding: 3px 10px;
			border-radius: 999px;
			background: #dcfce7;
			color: #15803d;
		}
		.dnth-dif-stat-rem {
			padding: 3px 10px;
			border-radius: 999px;
			background: #fee2e2;
			color: #b91c1c;
		}
		.dnth-dif-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 14px;
			border-radius: 10px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-dif-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-dif-btn.is-primary {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-dif-btn.is-primary:hover {
			background: #0284c7;
			border-color: #0284c7;
		}
		.dnth-dif-btn.is-copied {
			background: #15803d;
			border-color: #15803d;
			color: #ffffff;
		}

		/* Input Grid */
		.dnth-dif-inputs {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 18px;
			margin-bottom: 22px;
		}
		@media (max-width: 900px) {
			.dnth-dif-inputs {
				grid-template-columns: 1fr;
			}
		}
		.dnth-dif-pane {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 16px;
			display: flex;
			flex-direction: column;
			gap: 8px;
		}
		.dnth-dif-pane label {
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-dif-textarea {
			width: 100%;
			min-height: 200px;
			padding: 12px;
			border-radius: 12px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.58;
			resize: vertical;
		}
		.dnth-dif-textarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		/* Diff Output */
		.dnth-dif-out-box {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 18px;
		}
		.dnth-dif-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			margin-bottom: 12px;
		}
		.dnth-dif-out-head h2 {
			margin: 0;
			font-size: 1.05rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-dif-lines {
			background: #ffffff;
			border: 1px solid #cbd5e1;
			border-radius: 13px;
			padding: 12px;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.6;
			max-height: 360px;
			overflow: auto;
		}
		.dnth-dif-line {
			padding: 2px 8px;
			border-radius: 6px;
			white-space: pre-wrap;
			word-break: break-word;
		}
		.dnth-dif-line.is-add {
			background: #dcfce7;
			color: #14532d;
		}
		.dnth-dif-line.is-rem {
			background: #fee2e2;
			color: #7f1d1d;
		}
		.dnth-dif-line.is-eq {
			color: #334155;
		}

		/* SEO & FAQ */
		.dnth-dif-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-dif-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-dif-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-dif-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-dif-seo-card p,
		.dnth-dif-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-dif-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-dif-seo-card ol,
		.dnth-dif-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-dif-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-dfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-dfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-dfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-dfaq-item summary {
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
		.dnth-dfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-dfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-dfaq-q-icon {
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
		.dnth-dfaq-item[open] .dnth-dfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-dfaq-chevron {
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
		.dnth-dfaq-item[open] .dnth-dfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-dfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-dfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-dfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-dfaq-cta-box {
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
		.dnth-dfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-dfaq-cta-btn {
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
		.dnth-dfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Compare two versions of text, code, or configuration side by side to spot added and removed lines locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-dif-wrap">
		<div class="dnth-container">
			<div class="dnth-dif-card">
				<div class="dnth-dif-topbar">
					<div class="dnth-dif-pills">
						<span class="dnth-dif-pill"><?php esc_html_e( 'Line Diff Tool', 'devnahian' ); ?></span>
						<span class="dnth-dif-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-dif-pill is-green" title="<?php esc_attr_e( 'Total text comparisons run', 'devnahian' ); ?>">
							<span class="dnth-dif-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-dif-usage-num"><?php echo esc_html( number_format_i18n( $server_dif_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-dif-note"><?php esc_html_e( 'Highlights removed (-) and added (+) lines', 'devnahian' ); ?></span>
				</div>

				<!-- Toolbar -->
				<div class="dnth-dif-bar">
					<div class="dnth-dif-bar-left">
						<label class="dnth-dif-check">
							<input type="checkbox" id="dnth-d-trim" />
							<span><?php esc_html_e( 'Trim Whitespace', 'devnahian' ); ?></span>
						</label>
						<div class="dnth-dif-stats">
							<span class="dnth-dif-stat-add" id="dnth-d-add-cnt">+0 added</span>
							<span class="dnth-dif-stat-rem" id="dnth-d-rem-cnt">-0 removed</span>
						</div>
					</div>

					<button type="button" class="dnth-dif-btn is-primary" id="dnth-d-copy-btn">
						<span id="dnth-d-copy-label"><?php esc_html_e( 'Copy Diff', 'devnahian' ); ?></span>
					</button>
				</div>

				<!-- Original & Revised Inputs -->
				<div class="dnth-dif-inputs">
					<div class="dnth-dif-pane">
						<label for="dnth-d-left"><?php esc_html_e( 'Original Text / Code', 'devnahian' ); ?></label>
						<textarea id="dnth-d-left" class="dnth-dif-textarea" aria-label="<?php esc_attr_e( 'Original text or code', 'devnahian' ); ?>"><?php echo esc_textarea( "User-agent: *\nDisallow: /wp-admin/\nDisallow: /drafts/" ); ?></textarea>
					</div>

					<div class="dnth-dif-pane">
						<label for="dnth-d-right"><?php esc_html_e( 'Revised Text / Code', 'devnahian' ); ?></label>
						<textarea id="dnth-d-right" class="dnth-dif-textarea" aria-label="<?php esc_attr_e( 'Revised text or code', 'devnahian' ); ?>"><?php echo esc_textarea( "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nSitemap: https://devnahian.com/sitemap_index.xml" ); ?></textarea>
					</div>
				</div>

				<!-- Diff Output -->
				<div class="dnth-dif-out-box">
					<div class="dnth-dif-out-head">
						<h2><?php esc_html_e( 'Comparison Output', 'devnahian' ); ?></h2>
					</div>
					<div class="dnth-dif-lines" id="dnth-d-lines"></div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-dif-seo">
				<div class="dnth-dif-seo-grid">
					<div class="dnth-dif-seo-card">
						<h2><?php esc_html_e( 'How to Compare Text & Code Changes', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste Original & Revised Versions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Put the earlier version on the left and the updated version on the right.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Toggle Whitespace Handling:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check Trim Whitespace if spacing differences should not be treated as changes.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Review & Copy the Diff:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Scan added and removed lines in the output box and copy the diff summary if needed.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-dif-seo-card">
						<h2><?php esc_html_e( 'Best Practices for Reviewing Edits', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Inspect Config & Rule Changes Carefully:', 'devnahian' ); ?></strong> <?php esc_html_e( 'A single changed line in redirects, schema, or code can alter behavior noticeably.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Separate Formatting From Logic:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Trimming whitespace helps focus attention on actual value or logic edits.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Clean Backups:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Save a known-good copy before applying edits to live files.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-dif-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-dfaq-list" id="dnth-dif-faq">
						<details class="dnth-dfaq-item" open>
							<summary>
								<span class="dnth-dfaq-q-left">
									<span class="dnth-dfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
									</span>
									<span><?php esc_html_e( 'How does this diff checker compare two versions of text or code?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dfaq-answer">
								<p><?php esc_html_e( 'It compares lines using sequence alignment and highlights removed lines in red and added lines in green.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dfaq-item">
							<summary>
								<span class="dnth-dfaq-q-left">
									<span class="dnth-dfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'When should I enable Trim Whitespace?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dfaq-answer">
								<p><?php esc_html_e( 'Enable Trim Whitespace when spacing or indentation changes are not relevant to your review.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dfaq-item">
							<summary>
								<span class="dnth-dfaq-q-left">
									<span class="dnth-dfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Does the diff tool handle very large multi-thousand-line files?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dfaq-answer">
								<p><?php esc_html_e( 'It is designed for everyday snippets, configs, and drafts so browser rendering stays fast.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dfaq-item">
							<summary>
								<span class="dnth-dfaq-q-left">
									<span class="dnth-dfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my code snippets or drafts uploaded to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dfaq-answer">
								<p><?php esc_html_e( 'No. Comparison runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-dfaq-item">
							<summary>
								<span class="dnth-dfaq-q-left">
									<span class="dnth-dfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom developer tools or WordPress engineering?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-dfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-dfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, code reviews, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-dfaq-cta-box">
									<span class="dnth-dfaq-cta-text"><?php esc_html_e( 'Need custom developer tools or WordPress help?', 'devnahian' ); ?></span>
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
			var leftEl = document.getElementById('dnth-d-left');
			var rightEl = document.getElementById('dnth-d-right');
			var trimChk = document.getElementById('dnth-d-trim');
			var addCntEl = document.getElementById('dnth-d-add-cnt');
			var remCntEl = document.getElementById('dnth-d-rem-cnt');
			var linesBox = document.getElementById('dnth-d-lines');
			var copyBtn = document.getElementById('dnth-d-copy-btn');
			var copyLabel = document.getElementById('dnth-d-copy-label');
			var usageNumEl = document.getElementById('dnth-dif-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-dif-faq details.dnth-dfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $dif_usage_nonce ); ?>;
			var plainDiffText = '';

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_dif_usage', '1');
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

			function computeDiff(aLines, bLines, trimWs) {
				var normA = aLines.map(function(l) { return trimWs ? l.trim() : l; });
				var normB = bLines.map(function(l) { return trimWs ? l.trim() : l; });
				var m = normA.length;
				var n = normB.length;

				// Cap DP table size to keep UI fast on large pastes
				if (m * n > 250000) {
					var maxLen = Math.max(m, n);
					var fallbackRows = [];
					for (var k = 0; k < maxLen; k++) {
						var la = aLines[k];
						var lb = bLines[k];
						if (la === lb || (trimWs && (la || '').trim() === (lb || '').trim())) {
							fallbackRows.push({ type: 'eq', text: '  ' + (lb !== undefined ? lb : la) });
						} else {
							if (la !== undefined) fallbackRows.push({ type: 'rem', text: '- ' + la });
							if (lb !== undefined) fallbackRows.push({ type: 'add', text: '+ ' + lb });
						}
					}
					return fallbackRows;
				}

				var dp = Array.from({ length: m + 1 }, function() { return new Int32Array(n + 1); });
				for (var i = m - 1; i >= 0; i--) {
					for (var j = n - 1; j >= 0; j--) {
						if (normA[i] === normB[j]) {
							dp[i][j] = 1 + dp[i + 1][j + 1];
						} else {
							dp[i][j] = dp[i + 1][j] >= dp[i][j + 1] ? dp[i + 1][j] : dp[i][j + 1];
						}
					}
				}

				var rows = [];
				var x = 0, y = 0;
				while (x < m && y < n) {
					if (normA[x] === normB[y]) {
						rows.push({ type: 'eq', text: '  ' + bLines[y] });
						x++; y++;
					} else if (dp[x + 1][y] >= dp[x][y + 1]) {
						rows.push({ type: 'rem', text: '- ' + aLines[x] });
						x++;
					} else {
						rows.push({ type: 'add', text: '+ ' + bLines[y] });
						y++;
					}
				}
				while (x < m) {
					rows.push({ type: 'rem', text: '- ' + aLines[x] });
					x++;
				}
				while (y < n) {
					rows.push({ type: 'add', text: '+ ' + bLines[y] });
					y++;
				}
				return rows;
			}

			function renderDiff() {
				if (!leftEl || !rightEl || !linesBox) return;
				var aLines = leftEl.value ? leftEl.value.split(/\r?\n/) : [];
				var bLines = rightEl.value ? rightEl.value.split(/\r?\n/) : [];
				var trimWs = !!(trimChk && trimChk.checked);
				var rows = computeDiff(aLines, bLines, trimWs);

				var added = 0, removed = 0;
				rows.forEach(function(r) {
					if (r.type === 'add') added++;
					else if (r.type === 'rem') removed++;
				});

				if (addCntEl) addCntEl.textContent = '+' + added + ' added';
				if (remCntEl) remCntEl.textContent = '-' + removed + ' removed';

				plainDiffText = rows.map(function(r) { return r.text; }).join('\n');
				linesBox.innerHTML = rows.map(function(r) {
					var cls = r.type === 'add' ? 'is-add' : (r.type === 'rem' ? 'is-rem' : 'is-eq');
					return '<div class="dnth-dif-line ' + cls + '">' + esc(r.text) + '</div>';
				}).join('');
			}

			[leftEl, rightEl, trimChk].forEach(function(el) {
				if (el) el.addEventListener(el.type === 'checkbox' ? 'change' : 'input', renderDiff);
			});

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!plainDiffText) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Diff';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(plainDiffText).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			renderDiff();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();