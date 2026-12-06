<?php
/**
 * Template Name: Tool - CSV to JSON & JSON to CSV Converter
 * Description: Client-side CSV to JSON and JSON array of objects to CSV converter with quoted-field support, one-click copy and download, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_csvj_slug   = 'csv_json_converter';
$dnth_csvj_option = 'dnth_tool_usage_' . $dnth_csvj_slug;
$dnth_csvj_base   = 2910;

if ( false === get_option( $dnth_csvj_option ) ) {
	add_option( $dnth_csvj_option, $dnth_csvj_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_csvj_usage'] ) && '1' === $_POST['dnth_bump_csvj_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_csvj_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_csvj_option, $dnth_csvj_base );
		if ( $current < $dnth_csvj_base ) {
			$current = $dnth_csvj_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_csvj_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'CSV to JSON & JSON to CSV Converter', 'devnahian' );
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

$contact_page_url  = home_url( '/contact/' );
$server_csvj_count = max( $dnth_csvj_base, (int) get_option( $dnth_csvj_option, $dnth_csvj_base ) );
$csvj_usage_nonce  = wp_create_nonce( 'dnth_csvj_usage_nonce' );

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
				'CSV to JSON array converter respecting quoted commas and escaped quotes',
				'JSON array of objects to CSV converter with automatic escaping',
				'One-click copy and file download',
				'Zero server upload browser-only data format tool',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'What input structure does JSON to CSV expect?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Provide a JSON array of flat objects (such as [{"name":"Item","price":10}]) so object keys can become CSV column headers.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does CSV to JSON handle commas inside quoted fields?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Values enclosed in double quotes can contain commas without splitting into extra columns, and doubled double-quotes ("") are unescaped into a literal quote.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Does the first CSV row need column headers?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. The first row is used as property keys for each converted JSON object.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is my CSV or JSON data sent to a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Parsing and conversion run locally inside your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom data tools or WordPress engineering?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom data utilities, import/export scripts, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-csvj-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-csvj-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-csvj-card {
				padding: 18px;
			}
		}
		.dnth-csvj-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-csvj-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-csvj-pill {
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
		.dnth-csvj-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-csvj-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-csvj-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode Bar */
		.dnth-csvj-bar {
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
		.dnth-csvj-modes {
			display: inline-flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-csvj-mode-btn {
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
		.dnth-csvj-mode-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-csvj-mode-btn.is-active {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}

		/* Grid */
		.dnth-csvj-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 22px;
		}
		@media (max-width: 900px) {
			.dnth-csvj-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-csvj-pane {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-csvj-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-csvj-pane-head h2 {
			margin: 0;
			font-size: 1.05rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-csvj-btns {
			display: inline-flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-csvj-btn {
			padding: 7px 14px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-csvj-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-csvj-btn.is-dark {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-csvj-btn.is-dark:hover {
			background: #0284c7;
			border-color: #0284c7;
		}
		.dnth-csvj-btn.is-copied {
			background: #15803d;
			border-color: #15803d;
		}
		.dnth-csvj-textarea {
			width: 100%;
			min-height: 290px;
			padding: 14px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.6;
			resize: vertical;
		}
		.dnth-csvj-textarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-csvj-err {
			margin: 0;
			font-size: 12.5px;
			font-weight: 700;
			color: #dc2626;
			min-height: 18px;
		}

		/* SEO & FAQ */
		.dnth-csvj-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-csvj-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-csvj-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-csvj-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-csvj-seo-card p,
		.dnth-csvj-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-csvj-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-csvj-seo-card ol,
		.dnth-csvj-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-csvj-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-cffaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-cffaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-cffaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-cffaq-item summary {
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
		.dnth-cffaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-cffaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-cffaq-q-icon {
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
		.dnth-cffaq-item[open] .dnth-cffaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-cffaq-chevron {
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
		.dnth-cffaq-item[open] .dnth-cffaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-cffaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-cffaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-cffaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-cffaq-cta-box {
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
		.dnth-cffaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-cffaq-cta-btn {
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
		.dnth-cffaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Convert CSV rows to formatted JSON arrays or JSON object arrays to CSV locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-csvj-wrap">
		<div class="dnth-container">
			<div class="dnth-csvj-card">
				<div class="dnth-csvj-topbar">
					<div class="dnth-csvj-pills">
						<span class="dnth-csvj-pill"><?php esc_html_e( 'CSV & JSON Converter', 'devnahian' ); ?></span>
						<span class="dnth-csvj-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-csvj-pill is-green" title="<?php esc_attr_e( 'Total conversions performed', 'devnahian' ); ?>">
							<span class="dnth-csvj-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-csvj-usage-num"><?php echo esc_html( number_format_i18n( $server_csvj_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-csvj-note"><?php esc_html_e( 'Handles quoted fields & copy/download', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-csvj-bar">
					<div class="dnth-csvj-modes" role="group" aria-label="<?php esc_attr_e( 'Conversion direction', 'devnahian' ); ?>">
						<button type="button" class="dnth-csvj-mode-btn is-active" data-cmode="csv2json">CSV &rarr; JSON</button>
						<button type="button" class="dnth-csvj-mode-btn" data-cmode="json2csv">JSON &rarr; CSV</button>
					</div>
					<span class="dnth-csvj-note" id="dnth-c-hint"><?php esc_html_e( 'First row becomes JSON object keys', 'devnahian' ); ?></span>
				</div>

				<!-- Grid -->
				<div class="dnth-csvj-grid">
					<div class="dnth-csvj-pane">
						<div class="dnth-csvj-pane-head">
							<h2 id="dnth-c-in-title"><?php esc_html_e( 'Input CSV', 'devnahian' ); ?></h2>
						</div>
						<textarea id="dnth-c-input" class="dnth-csvj-textarea" aria-label="<?php esc_attr_e( 'Source data input', 'devnahian' ); ?>"><?php echo esc_textarea( "tool,category,client_side\n\"WebP Converter\",\"SEO & Speed\",true\n\"JSON Formatter\",\"Developer UI\",true" ); ?></textarea>
						<p class="dnth-csvj-err" id="dnth-c-err"></p>
					</div>

					<div class="dnth-csvj-pane">
						<div class="dnth-csvj-pane-head">
							<h2 id="dnth-c-out-title"><?php esc_html_e( 'Converted JSON', 'devnahian' ); ?></h2>
							<div class="dnth-csvj-btns">
								<button type="button" class="dnth-csvj-btn" id="dnth-c-dl-btn"><?php esc_html_e( 'Download', 'devnahian' ); ?></button>
								<button type="button" class="dnth-csvj-btn is-dark" id="dnth-c-copy-btn">
									<span id="dnth-c-copy-label"><?php esc_html_e( 'Copy Result', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
						<textarea id="dnth-c-output" class="dnth-csvj-textarea" aria-label="<?php esc_attr_e( 'Converted output', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-csvj-seo">
				<div class="dnth-csvj-seo-grid">
					<div class="dnth-csvj-seo-card">
						<h2><?php esc_html_e( 'How to Convert Between CSV & JSON', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose Conversion Direction:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select CSV to JSON to turn spreadsheet rows into objects, or JSON to CSV to flatten a JSON array into rows.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Paste Your Data:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter valid CSV or a JSON array of objects into the left box.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Download:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the converted output or download it as a .json or .csv file.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-csvj-seo-card">
						<h2><?php esc_html_e( 'Data Formatting Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Quote Values With Commas or Line Breaks:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Wrapping text fields in double quotes keeps commas inside a single cell.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Use Consistent Keys for CSV Export:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Objects in a JSON array with consistent property names produce clean uniform columns.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Validate Before Importing:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check that JSON brackets and quotes are balanced before importing into scripts or tools.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-csvj-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-cffaq-list" id="dnth-csvj-faq">
						<details class="dnth-cffaq-item" open>
							<summary>
								<span class="dnth-cffaq-q-left">
									<span class="dnth-cffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'What input structure does JSON to CSV expect?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cffaq-answer">
								<p><?php esc_html_e( 'Provide a JSON array of objects so keys can map cleanly to CSV header columns.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cffaq-item">
							<summary>
								<span class="dnth-cffaq-q-left">
									<span class="dnth-cffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
									</span>
									<span><?php esc_html_e( 'How does CSV to JSON handle commas inside quoted fields?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cffaq-answer">
								<p><?php esc_html_e( 'Quoted fields preserve commas inside the value and unescape doubled quotes.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cffaq-item">
							<summary>
								<span class="dnth-cffaq-q-left">
									<span class="dnth-cffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'Does the first CSV row need column headers?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cffaq-answer">
								<p><?php esc_html_e( 'Yes. The first row acts as the key names for each JSON object.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cffaq-item">
							<summary>
								<span class="dnth-cffaq-q-left">
									<span class="dnth-cffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Is my CSV or JSON data sent to a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cffaq-answer">
								<p><?php esc_html_e( 'No. Conversion runs locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cffaq-item">
							<summary>
								<span class="dnth-cffaq-q-left">
									<span class="dnth-cffaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom data tools or WordPress engineering?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cffaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cffaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom data utilities, import/export scripts, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-cffaq-cta-box">
									<span class="dnth-cffaq-cta-text"><?php esc_html_e( 'Need custom data utilities or WordPress engineering?', 'devnahian' ); ?></span>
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
			var modeBtns = document.querySelectorAll('.dnth-csvj-mode-btn');
			var inTitle = document.getElementById('dnth-c-in-title');
			var outTitle = document.getElementById('dnth-c-out-title');
			var hintEl = document.getElementById('dnth-c-hint');
			var inEl = document.getElementById('dnth-c-input');
			var outEl = document.getElementById('dnth-c-output');
			var errEl = document.getElementById('dnth-c-err');
			var copyBtn = document.getElementById('dnth-c-copy-btn');
			var copyLabel = document.getElementById('dnth-c-copy-label');
			var dlBtn = document.getElementById('dnth-c-dl-btn');
			var usageNumEl = document.getElementById('dnth-csvj-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-csvj-faq details.dnth-cffaq-item');

			var mode = 'csv2json';
			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $csvj_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_csvj_usage', '1');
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

			function parseCsvRows(text) {
				var rows = [];
				var row = [];
				var val = '';
				var inQuotes = false;
				for (var i = 0; i < text.length; i++) {
					var ch = text[i];
					var next = text[i + 1];
					if (inQuotes) {
						if (ch === '"' && next === '"') {
							val += '"';
							i++;
						} else if (ch === '"') {
							inQuotes = false;
						} else {
							val += ch;
						}
					} else {
						if (ch === '"') {
							inQuotes = true;
						} else if (ch === ',') {
							row.push(val);
							val = '';
						} else if (ch === '\r' && next === '\n') {
							row.push(val);
							rows.push(row);
							row = [];
							val = '';
							i++;
						} else if (ch === '\n') {
							row.push(val);
							rows.push(row);
							row = [];
							val = '';
						} else {
							val += ch;
						}
					}
				}
				if (val.length > 0 || row.length > 0) {
					row.push(val);
					rows.push(row);
				}
				return rows.filter(function(r) { return r.some(function(cell) { return cell.trim() !== ''; }); });
			}

			function csvToJson(src) {
				var rows = parseCsvRows(src);
				if (rows.length < 2) {
					throw new Error('Include a header row and at least one data row.');
				}
				var headers = rows[0].map(function(h, idx) { return h.trim() || ('col_' + (idx + 1)); });
				var arr = [];
				for (var r = 1; r < rows.length; r++) {
					var obj = {};
					headers.forEach(function(key, cIdx) {
						var cell = rows[r][cIdx] !== undefined ? rows[r][cIdx] : '';
						if (/^(true|false)$/i.test(cell.trim())) {
							obj[key] = cell.trim().toLowerCase() === 'true';
						} else if (/^-?\d+(\.\d+)?$/.test(cell.trim())) {
							obj[key] = Number(cell.trim());
						} else {
							obj[key] = cell;
						}
					});
					arr.push(obj);
				}
				return JSON.stringify(arr, null, 2);
			}

			function escapeCsvCell(v) {
				var s = v === null || v === undefined ? '' : String(v);
				if (/[",\r\n]/.test(s)) {
					return '"' + s.replace(/"/g, '""') + '"';
				}
				return s;
			}

			function jsonToCsv(src) {
				var parsed = JSON.parse(src);
				if (!Array.isArray(parsed) || !parsed.length || typeof parsed[0] !== 'object' || parsed[0] === null) {
					throw new Error('Provide a non-empty JSON array of objects.');
				}
				var keySet = {};
				parsed.forEach(function(item) {
					if (item && typeof item === 'object') {
						Object.keys(item).forEach(function(k) { keySet[k] = true; });
					}
				});
				var keys = Object.keys(keySet);
				var lines = [keys.map(escapeCsvCell).join(',')];
				parsed.forEach(function(item) {
					var row = keys.map(function(k) {
						var val = item ? item[k] : '';
						if (typeof val === 'object' && val !== null) return escapeCsvCell(JSON.stringify(val));
						return escapeCsvCell(val);
					});
					lines.push(row.join(','));
				});
				return lines.join('\n');
			}

			function convertNow() {
				if (!inEl || !outEl) return;
				if (errEl) errEl.textContent = '';
				var raw = inEl.value;
				if (!raw.trim()) {
					outEl.value = '';
					return;
				}
				try {
					outEl.value = mode === 'csv2json' ? csvToJson(raw) : jsonToCsv(raw);
				} catch (err) {
					if (errEl) errEl.textContent = err.message;
					outEl.value = '';
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-cmode') || 'csv2json';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');

					if (mode === 'csv2json') {
						if (inTitle) inTitle.textContent = 'Input CSV';
						if (outTitle) outTitle.textContent = 'Converted JSON';
						if (hintEl) hintEl.textContent = 'First row becomes JSON object keys';
						if (inEl) inEl.value = 'tool,category,client_side\n"WebP Converter","SEO & Speed",true\n"JSON Formatter","Developer UI",true';
					} else {
						if (inTitle) inTitle.textContent = 'Input JSON Array';
						if (outTitle) outTitle.textContent = 'Converted CSV';
						if (hintEl) hintEl.textContent = 'Expects a JSON array of objects';
						if (inEl) inEl.value = JSON.stringify([
							{ tool: 'WebP Converter', category: 'SEO & Speed', client_side: true },
							{ tool: 'JSON Formatter', category: 'Developer UI', client_side: true }
						], null, 2);
					}
					convertNow();
				});
			});

			if (inEl) inEl.addEventListener('input', convertNow);

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Result';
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

			if (dlBtn && outEl) {
				dlBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					bumpUsage();
					var ext = mode === 'csv2json' ? 'json' : 'csv';
					var blob = new Blob([outEl.value], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'converted-data.' + ext;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			convertNow();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();