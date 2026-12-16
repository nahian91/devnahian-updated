<?php
/**
 * Template Name: Tool - CSV to JSON & JSON to CSV Converter
 * Description: Client-side CSV to JSON and JSON array / NDJSON to CSV converter with auto-delimiter detection, quoted-field & escape support, Pretty/Compact JSON toggle, live data table preview, file upload/download, one-click copy, live usage counter, and full SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'CSV to JSON & JSON to CSV Converter', 'devnahian' );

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
$usage_count      = function_exists( 'devnahian_get_tool_usage_count' )
	? devnahian_get_tool_usage_count( $current_page_id )
	: absint( get_post_meta( $current_page_id, '_dnth_tool_usage_count', true ) );
$usage_endpoint   = esc_url_raw( rest_url( 'dnth/v1/tool-use' ) );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'WebApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'description'         => 'Free online CSV to JSON & JSON to CSV Converter. Convert CSV rows to JSON arrays or JSON arrays/NDJSON to CSV with auto-delimiter detection, quoted-field parsing, Pretty/Compact JSON, live data table preview, and file upload/download locally in your browser.',
			'applicationCategory' => 'DeveloperApplication',
			'browserRequirements' => 'Requires JavaScript. Works in all modern desktop and mobile browsers.',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'author'              => array(
				'@type' => 'Person',
				'name'  => 'Abdullah Nahian',
				'url'   => home_url( '/' ),
			),
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'CSV to JSON array converter with auto-delimiter detection, quoted fields, and type inference',
				'JSON array of objects or NDJSON to CSV converter with RFC-compliant quoting and escaping',
				'Live visual data table preview, Pretty/Compact JSON toggle, file upload, and .JSON/.CSV download',
				'Zero server upload browser-only data format tool',
			),
		),
		array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => 'Home',
					'item'     => home_url( '/' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => 'Free Tools',
					'item'     => $tools_hub_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => $display_title,
					'item'     => $page_permalink,
				),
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
						'text'  => 'Provide a JSON array of flat objects (such as [{"name":"Item","price":10}]) or newline-delimited JSON objects (NDJSON) so object keys can map cleanly to CSV column headers.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does CSV to JSON handle commas inside quoted fields?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Values enclosed in double quotes can contain commas or line breaks without splitting into extra columns, and doubled double-quotes ("") are unescaped into a literal quote.',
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
						'text'  => 'No. Parsing, table preview, and conversion run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom data tools or WordPress engineering?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom data utilities, import/export scripts, or WordPress development.',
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
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) { .dnth-csvj-wrap { padding: 20px 0 68px; } }
		.dnth-csvj-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) { .dnth-csvj-card { padding: 16px; border-radius: 20px; } }
		.dnth-csvj-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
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
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #eff6ff;
			border: 1px solid #bfdbfe;
			color: #1d4ed8;
			line-height: 1.2;
		}
		.dnth-csvj-pill.is-green { background: #ecfdf5; border-color: #a7f3d0; color: #047857; }
		.dnth-csvj-pill.is-usage {
			background: #0f172a;
			border-color: #1e293b;
			color: #38bdf8;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-csvj-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 999px;
			background: #38bdf8;
			display: inline-block;
		}
		.dnth-csvj-note { font-size: 12.5px; font-weight: 600; color: #64748b; }

		/* Mode Bar */
		.dnth-csvj-bar {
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
		@media (max-width: 640px) { .dnth-csvj-bar { padding: 12px; border-radius: 14px; } }
		.dnth-csvj-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) { .dnth-csvj-modes { width: auto; } }
		.dnth-csvj-mode-btn {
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
		}
		@media (max-width: 640px) { .dnth-csvj-mode-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-csvj-mode-btn:hover,
		.dnth-csvj-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-csvj-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}
		.dnth-csvj-opts { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
		.dnth-csvj-select {
			height: 36px;
			padding: 0 10px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12px;
			font-weight: 700;
		}
		.dnth-csvj-check {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			font-size: 12px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
		}
		.dnth-csvj-check input { accent-color: #0284c7; width: 15px; height: 15px; }

		/* Grid */
		.dnth-csvj-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
		@media (max-width: 900px) { .dnth-csvj-grid { grid-template-columns: 1fr; gap: 18px; } }
		.dnth-csvj-pane {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 12px;
			min-width: 0;
		}
		@media (max-width: 640px) { .dnth-csvj-pane { padding: 15px; border-radius: 16px; } }
		.dnth-csvj-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-csvj-pane-head h2 { margin: 0; font-size: 1.08rem; font-weight: 800; color: #0f172a; }
		.dnth-csvj-btns { display: flex; gap: 7px; flex-wrap: wrap; }
		@media (max-width: 480px) { .dnth-csvj-btns { width: 100%; } }
		.dnth-csvj-btn {
			padding: 8px 12px;
			min-height: 36px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) { .dnth-csvj-btn { flex: 1 1 auto; text-align: center; } }
		.dnth-csvj-btn:hover { border-color: #0284c7; color: #0369a1; background: #f0f9ff; }
		.dnth-csvj-btn.is-active { background: #0f172a; border-color: #0f172a; color: #ffffff; }
		.dnth-csvj-btn.is-dark {
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-color: #0284c7;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
		}
		.dnth-csvj-btn.is-dark:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-csvj-btn.is-copied { background: #15803d; border-color: #15803d; color: #ffffff; }

		.dnth-csvj-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 290px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.62;
			resize: vertical;
			transition: border-color 0.15s ease, box-shadow 0.15s ease;
		}
		@media (max-width: 640px) { .dnth-csvj-textarea { min-height: 225px; padding: 13px; font-size: 12px; } }
		.dnth-csvj-textarea:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2); }

		.dnth-csvj-foot {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			min-height: 20px;
		}
		.dnth-csvj-stat { font-size: 12px; font-weight: 700; color: #64748b; }
		.dnth-csvj-err { margin: 0; font-size: 12.5px; font-weight: 700; color: #dc2626; }

		/* Live Data Table Preview */
		.dnth-csvj-tbl-wrap {
			margin-top: 22px;
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 16px;
			display: none;
			flex-direction: column;
			gap: 10px;
		}
		.dnth-csvj-tbl-wrap.has-rows { display: flex; }
		.dnth-csvj-tbl-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-csvj-tbl-head strong { font-size: 13px; color: #0f172a; }
		.dnth-csvj-tbl-head span { font-size: 11.5px; font-weight: 700; color: #64748b; }
		.dnth-csvj-tbl-scroll {
			overflow-x: auto;
			border-radius: 12px;
			border: 1px solid #e2e8f0;
			background: #ffffff;
		}
		.dnth-csvj-table {
			width: 100%;
			border-collapse: collapse;
			font-size: 12.5px;
		}
		.dnth-csvj-table th,
		.dnth-csvj-table td {
			padding: 8px 12px;
			border-bottom: 1px solid #f1f5f9;
			text-align: left;
			white-space: nowrap;
		}
		.dnth-csvj-table th {
			background: #f1f5f9;
			font-weight: 800;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-csvj-table td {
			color: #334155;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}

		/* SEO & FAQ */
		.dnth-csvj-seo { margin-top: 32px; display: flex; flex-direction: column; gap: 22px; }
		.dnth-csvj-seo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap: 20px; }
		.dnth-csvj-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) { .dnth-csvj-seo-card { padding: 18px; border-radius: 16px; } }
		.dnth-csvj-seo-card h2 { margin: 0 0 12px; font-size: 1.2rem; font-weight: 800; color: #0f172a; }
		.dnth-csvj-seo-card p, .dnth-csvj-seo-card li { font-size: 0.95rem; line-height: 1.7; color: #475569; }
		.dnth-csvj-seo-card p { margin: 0 0 12px; }
		.dnth-csvj-seo-card ol, .dnth-csvj-seo-card ul { margin: 0; padding-left: 20px; }
		.dnth-csvj-seo-card li + li { margin-top: 8px; }

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-cffaq-list { display: flex; flex-direction: column; gap: 12px; }
		.dnth-cffaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-cffaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-cffaq-item summary {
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
		@media (max-width: 600px) { .dnth-cffaq-item summary { font-size: 13.8px; padding: 14px; } }
		.dnth-cffaq-item summary::-webkit-details-marker { display: none; }
		.dnth-cffaq-q-left { display: flex; align-items: center; gap: 11px; min-width: 0; }
		.dnth-cffaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #eff6ff;
			color: #1d4ed8;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-cffaq-item[open] .dnth-cffaq-q-icon { background: #0284c7; color: #ffffff; }
		.dnth-cffaq-chevron {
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
		.dnth-cffaq-item[open] .dnth-cffaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-cffaq-answer { padding: 0 18px 16px 61px; }
		@media (max-width: 600px) { .dnth-cffaq-answer { padding: 0 15px 15px 15px; } }
		.dnth-cffaq-answer p { margin: 0; font-size: 13.8px; line-height: 1.68; color: #475569; }
		.dnth-cffaq-cta-box {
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
		.dnth-cffaq-cta-text { font-size: 13.5px; font-weight: 700; color: #0f172a; }
		.dnth-cffaq-cta-btn {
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
		.dnth-cffaq-cta-btn:hover { background: #0369a1; color: #ffffff; transform: translateY(-1px); }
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
			<p><?php esc_html_e( 'Convert CSV rows to formatted JSON arrays or JSON arrays/NDJSON to CSV with live table preview, auto-delimiter detection, and file export locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-csvj-wrap">
		<div class="dnth-container">
			<div class="dnth-csvj-card">
				<div class="dnth-csvj-topbar">
					<div class="dnth-csvj-pills">
						<span class="dnth-csvj-pill"><?php esc_html_e( 'CSV & JSON Converter Pro', 'devnahian' ); ?></span>
						<span class="dnth-csvj-pill is-green"><?php esc_html_e( 'Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-csvj-pill is-usage" title="<?php esc_attr_e( 'Live verified usage counter', 'devnahian' ); ?>">
							<span class="dnth-csvj-usage-dot" aria-hidden="true"></span>
							<span>
								<?php esc_html_e( 'Used', 'devnahian' ); ?>
								<strong id="dnth-tool-usage-num"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?></strong>
								<?php esc_html_e( 'times', 'devnahian' ); ?>
							</span>
						</span>
					</div>
					<span class="dnth-csvj-note"><?php esc_html_e( 'Auto-delimiter, quoted fields, NDJSON, table preview & file I/O', 'devnahian' ); ?></span>
				</div>

				<!-- Mode & Options Bar -->
				<div class="dnth-csvj-bar">
					<div class="dnth-csvj-modes" role="group" aria-label="<?php esc_attr_e( 'Conversion direction', 'devnahian' ); ?>">
						<button type="button" class="dnth-csvj-mode-btn is-active" data-cmode="csv2json"><?php esc_html_e( 'CSV → JSON', 'devnahian' ); ?></button>
						<button type="button" class="dnth-csvj-mode-btn" data-cmode="json2csv"><?php esc_html_e( 'JSON → CSV', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-csvj-opts">
						<select id="dnth-c-delim" class="dnth-csvj-select" aria-label="<?php esc_attr_e( 'Delimiter', 'devnahian' ); ?>">
							<option value="auto" selected><?php esc_html_e( 'Delimiter: Auto-Detect', 'devnahian' ); ?></option>
							<option value=","><?php esc_html_e( 'Comma (,)', 'devnahian' ); ?></option>
							<option value=";"><?php esc_html_e( 'Semicolon (;)', 'devnahian' ); ?></option>
							<option value="\t"><?php esc_html_e( 'Tab (TSV)', 'devnahian' ); ?></option>
						</select>
						<label class="dnth-csvj-check">
							<input type="checkbox" id="dnth-c-infer" checked />
							<span><?php esc_html_e( 'Parse numbers & booleans', 'devnahian' ); ?></span>
						</label>
					</div>
				</div>

				<!-- Grid -->
				<div class="dnth-csvj-grid">
					<div class="dnth-csvj-pane">
						<div class="dnth-csvj-pane-head">
							<h2 id="dnth-c-in-title"><?php esc_html_e( 'Input CSV', 'devnahian' ); ?></h2>
							<div class="dnth-csvj-btns">
								<button type="button" class="dnth-csvj-btn" id="dnth-c-upload-btn"><?php esc_html_e( 'Upload File', 'devnahian' ); ?></button>
								<input type="file" id="dnth-c-file" accept=".csv,.json,.jsonl,.ndjson,.txt,text/csv,application/json" hidden />
								<button type="button" class="dnth-csvj-btn" id="dnth-c-clear-btn"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
							</div>
						</div>
						<textarea id="dnth-c-input" class="dnth-csvj-textarea" aria-label="<?php esc_attr_e( 'Source data input', 'devnahian' ); ?>"></textarea>
						<div class="dnth-csvj-foot">
							<span class="dnth-csvj-stat" id="dnth-c-in-stat">0 lines</span>
							<p class="dnth-csvj-err" id="dnth-c-err" role="alert"></p>
						</div>
					</div>

					<div class="dnth-csvj-pane">
						<div class="dnth-csvj-pane-head">
							<h2 id="dnth-c-out-title"><?php esc_html_e( 'Converted JSON', 'devnahian' ); ?></h2>
							<div class="dnth-csvj-btns">
								<button type="button" class="dnth-csvj-btn is-active" id="dnth-c-fmt-btn"><?php esc_html_e( 'Pretty', 'devnahian' ); ?></button>
								<button type="button" class="dnth-csvj-btn" id="dnth-c-dl-btn"><?php esc_html_e( 'Download', 'devnahian' ); ?></button>
								<button type="button" class="dnth-csvj-btn is-dark" id="dnth-c-copy-btn">
									<span id="dnth-c-copy-label"><?php esc_html_e( 'Copy Result', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
						<textarea id="dnth-c-output" class="dnth-csvj-textarea" aria-label="<?php esc_attr_e( 'Converted output', 'devnahian' ); ?>"></textarea>
						<div class="dnth-csvj-foot">
							<span class="dnth-csvj-stat" id="dnth-c-out-stat">0 records</span>
						</div>
					</div>
				</div>

				<!-- Live Data Table Preview -->
				<div class="dnth-csvj-tbl-wrap" id="dnth-c-tbl-wrap">
					<div class="dnth-csvj-tbl-head">
						<strong><?php esc_html_e( 'Live Data Table Preview', 'devnahian' ); ?></strong>
						<span id="dnth-c-tbl-meta">0 rows &times; 0 columns</span>
					</div>
					<div class="dnth-csvj-tbl-scroll">
						<table class="dnth-csvj-table" id="dnth-c-table"></table>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-csvj-seo">
				<div class="dnth-csvj-seo-grid">
					<div class="dnth-csvj-seo-card">
						<h2><?php esc_html_e( 'How to Convert Between CSV & JSON', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose Conversion Direction & Delimiter:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select CSV to JSON or JSON to CSV, and use Auto-Detect or choose comma, semicolon, or tab.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Paste or Upload Your Data:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter CSV, a JSON array of objects, or NDJSON lines, or upload a local .csv / .json file.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Inspect Table Preview, Copy or Download:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Verify columns in the live table preview, toggle Pretty/Compact JSON, and copy or download the result.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-csvj-seo-card">
						<h2><?php esc_html_e( 'Data Formatting Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Quote Values With Delimiters or Line Breaks:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Wrapping text fields in double quotes keeps commas, semicolons, or newlines inside a single cell.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Use Consistent Keys for CSV Export:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Objects in a JSON array or NDJSON lines with consistent keys produce clean uniform CSV columns.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Validate Before Importing:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check the live table preview and error indicator before importing into scripts, spreadsheets, or WordPress.', 'devnahian' ); ?></li>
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
								<p><?php esc_html_e( 'Provide a JSON array of objects or newline-delimited JSON objects (NDJSON) so keys map cleanly to CSV header columns.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'Quoted fields preserve delimiters or line breaks inside the value and unescape doubled double-quotes ("") into literal quotes.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'Yes. The first row acts as the key names for each converted JSON object.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'No. Conversion and table preview run locally in your browser with zero server upload.', 'devnahian' ); ?></p>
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
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom data utilities, import/export scripts, or WordPress development.', 'devnahian' ); ?></p>
								<div class="dnth-cffaq-cta-box">
									<span class="dnth-cffaq-cta-text"><?php esc_html_e( 'Need custom data utilities or WordPress engineering?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-cffaq-cta-btn">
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
			var toolPostId = <?php echo (int) $current_page_id; ?>;
			var usageEndpoint = <?php echo wp_json_encode( $usage_endpoint ); ?>;
			var usageNumEl = document.getElementById('dnth-tool-usage-num');
			var usageTracked = false;

			// Sync latest usage count on page load to bypass full-page cache.
			if (toolPostId && usageEndpoint && usageNumEl) {
				fetch(usageEndpoint + '?post_id=' + encodeURIComponent(toolPostId), {
					method: 'GET',
					credentials: 'omit'
				})
				.then(function(r) { return r.json(); })
				.then(function(data) {
					if (data && data.ok && typeof data.count === 'number') {
						usageNumEl.textContent = data.count.toLocaleString();
					}
				})
				.catch(function() {});
			}

			function recordToolUsage() {
				if (usageTracked || !toolPostId || !usageEndpoint) return;
				usageTracked = true;
				fetch(usageEndpoint, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					body: JSON.stringify({ post_id: toolPostId }),
					keepalive: true
				})
				.then(function(r) { return r.json(); })
				.then(function(data) {
					if (data && data.ok && typeof data.count === 'number' && usageNumEl) {
						usageNumEl.textContent = data.count.toLocaleString();
					}
				})
				.catch(function() {});
			}

			var modeBtns = document.querySelectorAll('.dnth-csvj-mode-btn');
			var delimEl = document.getElementById('dnth-c-delim');
			var inferEl = document.getElementById('dnth-c-infer');
			var uploadBtn = document.getElementById('dnth-c-upload-btn');
			var fileInput = document.getElementById('dnth-c-file');
			var clearBtn = document.getElementById('dnth-c-clear-btn');
			var fmtBtn = document.getElementById('dnth-c-fmt-btn');

			var inTitle = document.getElementById('dnth-c-in-title');
			var outTitle = document.getElementById('dnth-c-out-title');
			var inEl = document.getElementById('dnth-c-input');
			var outEl = document.getElementById('dnth-c-output');
			var inStatEl = document.getElementById('dnth-c-in-stat');
			var outStatEl = document.getElementById('dnth-c-out-stat');
			var errEl = document.getElementById('dnth-c-err');

			var tblWrap = document.getElementById('dnth-c-tbl-wrap');
			var tblMeta = document.getElementById('dnth-c-tbl-meta');
			var tableEl = document.getElementById('dnth-c-table');

			var copyBtn = document.getElementById('dnth-c-copy-btn');
			var copyLabel = document.getElementById('dnth-c-copy-label');
			var dlBtn = document.getElementById('dnth-c-dl-btn');
			var faqDetails = document.querySelectorAll('#dnth-csvj-faq details.dnth-cffaq-item');

			var mode = 'csv2json';
			var isPrettyJson = true;

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function escHtml(s) {
				return String(s === null || s === undefined ? '' : s)
					.replace(/&/g, '&amp;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;');
			}

			function detectDelimiter(text) {
				var firstLine = String(text || '').split(/\r?\n/)[0] || '';
				var tabs = (firstLine.match(/\t/g) || []).length;
				var semis = (firstLine.match(/;/g) || []).length;
				var commas = (firstLine.match(/,/g) || []).length;
				if (tabs > commas && tabs >= semis) return '\t';
				if (semis > commas && semis >= tabs) return ';';
				return ',';
			}

			function getDelimiter(sampleText) {
				var raw = delimEl ? delimEl.value : 'auto';
				if (raw === 'auto') return detectDelimiter(sampleText);
				return raw === '\\t' ? '\t' : raw;
			}

			function parseCsvRows(text, delim) {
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
						} else if (ch === delim) {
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
				return rows.filter(function(r) {
					return r.some(function(cell) { return cell.trim() !== ''; });
				});
			}

			function parseJsonFlexible(src) {
				var trimmed = src.trim();
				try {
					return JSON.parse(trimmed);
				} catch (e) {
					// Support NDJSON / JSONL (one JSON object per line)
					var lines = trimmed.split(/\r?\n/).filter(function(l) { return l.trim() !== ''; });
					if (lines.length > 1) {
						return lines.map(function(l) { return JSON.parse(l); });
					}
					throw new Error('Invalid JSON syntax.');
				}
			}

			function csvToJson(src, delim, inferTypes) {
				var rows = parseCsvRows(src, delim);
				if (rows.length < 2) {
					throw new Error('Include a header row and at least one data row.');
				}
				var headers = rows[0].map(function(h, idx) {
					return h.trim() || ('col_' + (idx + 1));
				});
				var arr = [];
				for (var r = 1; r < rows.length; r++) {
					var obj = {};
					headers.forEach(function(key, cIdx) {
						var cell = rows[r][cIdx] !== undefined ? rows[r][cIdx] : '';
						var trimmed = cell.trim();
						if (inferTypes) {
							if (/^(true|false)$/i.test(trimmed)) {
								obj[key] = trimmed.toLowerCase() === 'true';
							} else if (/^-?\d+(\.\d+)?$/.test(trimmed)) {
								obj[key] = Number(trimmed);
							} else {
								obj[key] = cell;
							}
						} else {
							obj[key] = cell;
						}
					});
					arr.push(obj);
				}
				var formatted = isPrettyJson ? JSON.stringify(arr, null, 2) : JSON.stringify(arr);
				return { text: formatted, count: arr.length, records: arr, headers: headers };
			}

			function escapeCsvCell(v, delim) {
				var s = v === null || v === undefined ? '' : String(v);
				var needsQuote = s.indexOf('"') !== -1 || s.indexOf('\n') !== -1 || s.indexOf('\r') !== -1 || s.indexOf(delim) !== -1;
				if (needsQuote) {
					return '"' + s.replace(/"/g, '""') + '"';
				}
				return s;
			}

			function jsonToCsv(src, delim) {
				var parsed = parseJsonFlexible(src);
				if (!Array.isArray(parsed) || !parsed.length || typeof parsed[0] !== 'object' || parsed[0] === null) {
					throw new Error('Provide a non-empty JSON array of objects or NDJSON lines.');
				}
				var keySet = {};
				parsed.forEach(function(item) {
					if (item && typeof item === 'object') {
						Object.keys(item).forEach(function(k) { keySet[k] = true; });
					}
				});
				var keys = Object.keys(keySet);
				var lines = [keys.map(function(k) { return escapeCsvCell(k, delim); }).join(delim)];
				parsed.forEach(function(item) {
					var row = keys.map(function(k) {
						var val = item ? item[k] : '';
						if (typeof val === 'object' && val !== null) return escapeCsvCell(JSON.stringify(val), delim);
						return escapeCsvCell(val, delim);
					});
					lines.push(row.join(delim));
				});
				return { text: lines.join('\n'), count: parsed.length, records: parsed, headers: keys };
			}

			function renderTablePreview(records, headers) {
				if (!tblWrap || !tableEl || !tblMeta) return;
				if (!Array.isArray(records) || !records.length || !Array.isArray(headers) || !headers.length) {
					tblWrap.classList.remove('has-rows');
					tableEl.innerHTML = '';
					return;
				}
				var previewSlice = records.slice(0, 20);
				var thead = '<thead><tr>' + headers.map(function(h) { return '<th>' + escHtml(h) + '</th>'; }).join('') + '</tr></thead>';
				var tbody = '<tbody>' + previewSlice.map(function(rec) {
					return '<tr>' + headers.map(function(h) {
						var v = rec[h];
						if (typeof v === 'object' && v !== null) v = JSON.stringify(v);
						return '<td>' + escHtml(v) + '</td>';
					}).join('') + '</tr>';
				}).join('') + '</tbody>';

				tableEl.innerHTML = thead + tbody;
				tblMeta.textContent = 'Showing ' + previewSlice.length + ' of ' + records.length + ' rows \u00D7 ' + headers.length + ' columns';
				tblWrap.classList.add('has-rows');
			}

			function convertNow(isUserInteraction) {
				if (isUserInteraction) recordToolUsage();
				if (!inEl || !outEl) return;
				if (errEl) errEl.textContent = '';

				var raw = inEl.value;
				var lineCount = raw.trim() ? raw.split(/\r?\n/).length : 0;
				if (inStatEl) inStatEl.textContent = lineCount + (lineCount === 1 ? ' line' : ' lines');

				if (!raw.trim()) {
					outEl.value = '';
					if (outStatEl) outStatEl.textContent = '0 records';
					renderTablePreview([], []);
					return;
				}

				try {
					var delim = getDelimiter(raw);
					var infer = inferEl ? inferEl.checked : true;
					var res = mode === 'csv2json' ? csvToJson(raw, delim, infer) : jsonToCsv(raw, delim);
					outEl.value = res.text;
					if (outStatEl) {
						outStatEl.textContent = res.count + (res.count === 1 ? ' record' : ' records');
					}
					renderTablePreview(res.records, res.headers);
				} catch (err) {
					if (errEl) errEl.textContent = err.message;
					outEl.value = '';
					if (outStatEl) outStatEl.textContent = '0 records';
					renderTablePreview([], []);
				}
			}

			function setSampleForMode() {
				if (!inEl) return;
				if (mode === 'csv2json') {
					if (inTitle) inTitle.textContent = 'Input CSV';
					if (outTitle) outTitle.textContent = 'Converted JSON';
					inEl.value = 'tool,category,client_side\n"WebP Converter","SEO & Speed",true\n"JSON Formatter","Developer UI",true';
				} else {
					if (inTitle) inTitle.textContent = 'Input JSON Array';
					if (outTitle) outTitle.textContent = 'Converted CSV';
					inEl.value = JSON.stringify([
						{ tool: 'WebP Converter', category: 'SEO & Speed', client_side: true },
						{ tool: 'JSON Formatter', category: 'Developer UI', client_side: true }
					], null, 2);
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					mode = btn.getAttribute('data-cmode') || 'csv2json';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					setSampleForMode();
					convertNow(true);
				});
			});

			if (fmtBtn) {
				fmtBtn.addEventListener('click', function() {
					isPrettyJson = !isPrettyJson;
					fmtBtn.classList.toggle('is-active', isPrettyJson);
					fmtBtn.textContent = isPrettyJson ? 'Pretty' : 'Compact';
					convertNow(true);
				});
			}

			if (clearBtn && inEl) {
				clearBtn.addEventListener('click', function() {
					inEl.value = '';
					convertNow(false);
					inEl.focus();
				});
			}

			if (delimEl) delimEl.addEventListener('change', function() { convertNow(true); });
			if (inferEl) inferEl.addEventListener('change', function() { convertNow(true); });
			if (inEl) inEl.addEventListener('input', function() { convertNow(true); });

			if (uploadBtn && fileInput) {
				uploadBtn.addEventListener('click', function() { fileInput.click(); });
				fileInput.addEventListener('change', function() {
					var f = fileInput.files && fileInput.files[0];
					if (!f) return;
					var reader = new FileReader();
					reader.onload = function(ev) {
						var content = String(ev.target.result || '');
						if (inEl) inEl.value = content;
						var lowerName = (f.name || '').toLowerCase();
						if (lowerName.endsWith('.json') || lowerName.endsWith('.jsonl') || lowerName.endsWith('.ndjson') || content.trim().startsWith('[')) {
							mode = 'json2csv';
						} else if (lowerName.endsWith('.csv')) {
							mode = 'csv2json';
						}
						modeBtns.forEach(function(b) {
							b.classList.toggle('is-active', b.getAttribute('data-cmode') === mode);
						});
						if (inTitle) inTitle.textContent = mode === 'csv2json' ? 'Input CSV' : 'Input JSON Array';
						if (outTitle) outTitle.textContent = mode === 'csv2json' ? 'Converted JSON' : 'Converted CSV';
						convertNow(true);
					};
					reader.readAsText(f);
					fileInput.value = '';
				});
			}

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					recordToolUsage();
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
					recordToolUsage();
					var ext = mode === 'csv2json' ? 'json' : 'csv';
					var mime = mode === 'csv2json' ? 'application/json;charset=utf-8' : 'text/csv;charset=utf-8';
					var blob = new Blob([outEl.value], { type: mime });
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

			setSampleForMode();
			convertNow(false);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();