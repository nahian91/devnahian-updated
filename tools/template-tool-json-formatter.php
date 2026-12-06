<?php
/**
 * Template Name: Tool - JSON Formatter, Validator & Minifier
 * Description: Client-side JSON formatter, syntax validator, auto-repairer, interactive tree viewer, string escaper, and minifier with file upload, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

/**
 * Self-contained Usage Counter Storage & Lightweight AJAX Handler
 */
$dnth_tool_slug  = 'json_formatter_studio';
$dnth_option_key = 'dnth_tool_usage_' . $dnth_tool_slug;
$dnth_base_count = 3420;

if ( false === get_option( $dnth_option_key ) ) {
	add_option( $dnth_option_key, $dnth_base_count, '', 'no' );
}

if ( isset( $_POST['dnth_track_tool_usage'] ) && $_POST['dnth_track_tool_usage'] === $dnth_tool_slug ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_usage_' . $dnth_tool_slug ) ) {
		$current = (int) get_option( $dnth_option_key, $dnth_base_count );
		$updated = $current + 1;
		update_option( $dnth_option_key, $updated, 'no' );
		wp_send_json_success( array( 'count' => $updated ) );
	}
	wp_send_json_error();
}

$usage_count = (int) get_option( $dnth_option_key, $dnth_base_count );
$usage_nonce = wp_create_nonce( 'dnth_usage_' . $dnth_tool_slug );

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'JSON Formatter, Validator & Minifier', 'devnahian' );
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
				'JSON beautifier with 2-space, 4-space, and tab indentation',
				'One-click JSON syntax auto-repair for trailing commas and single quotes',
				'Interactive collapsible JSON tree viewer with path copy',
				'JSON minifier, string escape/unescape, and alphabetical key sorting',
				'Local .json file upload and download with zero server upload',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How does this JSON formatter and validator work?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It parses and formats your JSON directly inside your browser using native JavaScript JSON.parse and JSON.stringify, reporting syntax errors immediately without sending data to a server.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why is standard JSON strict about quotes and commas?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'RFC 8259 JSON requires double quotes around property names and strings and does not allow trailing commas after the last element in an object or array.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'When should I minify JSON instead of beautifying it?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Beautifying makes JSON easier for humans to read and debug, while minifying removes extra whitespace to reduce payload size during API responses or configuration storage.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is my JSON payload stored or logged on this website?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All JSON validation, formatting, and minification occur locally in your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help with custom WordPress APIs or developer tools?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress endpoints, theme development, or tailored browser utilities, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-jf-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-jf-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 22px;
			padding: 28px;
			box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-jf-card {
				padding: 18px;
			}
		}
		.dnth-jf-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-jf-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-jf-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
		}
		.dnth-jf-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-usage-dot {
			width: 7px;
			height: 7px;
			border-radius: 50%;
			background: #10b981;
			display: inline-block;
		}
		.dnth-jf-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Action Toolbar */
		.dnth-jf-toolbar {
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
		.dnth-jf-actions {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-jf-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 13px;
			border-radius: 9px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-jf-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-jf-btn.is-primary {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-jf-btn.is-primary:hover {
			background: #0284c7;
			border-color: #0284c7;
			color: #ffffff;
		}
		.dnth-jf-toolbar-right {
			display: flex;
			align-items: center;
			gap: 14px;
			flex-wrap: wrap;
		}
		.dnth-jf-check {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			font-size: 12.5px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
		}
		.dnth-jf-check input {
			accent-color: #0284c7;
			cursor: pointer;
		}
		.dnth-jf-indent-wrap {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			font-size: 12.5px;
			font-weight: 700;
			color: #334155;
		}
		.dnth-jf-select {
			height: 36px;
			padding: 0 10px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 700;
		}

		/* Status Banner */
		.dnth-jf-status {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding: 11px 16px;
			border-radius: 12px;
			margin-bottom: 18px;
			font-size: 13px;
			font-weight: 700;
			background: #dcfce7;
			border: 1px solid #86efac;
			color: #166534;
		}
		.dnth-jf-status.is-error {
			background: #fef2f2;
			border-color: #fecaca;
			color: #b91c1c;
		}
		.dnth-jf-status.is-empty {
			background: #f1f5f9;
			border-color: #cbd5e1;
			color: #475569;
		}
		.dnth-jf-repair-btn {
			appearance: none;
			border: none;
			background: #7c3aed;
			color: #ffffff;
			padding: 5px 12px;
			border-radius: 8px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			display: none;
		}
		.dnth-jf-repair-btn.is-visible {
			display: inline-block;
		}
		.dnth-jf-repair-btn:hover {
			background: #6d28d9;
		}

		/* Two-Column Editor */
		.dnth-jf-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 22px;
		}
		@media (max-width: 900px) {
			.dnth-jf-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-jf-pane {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 18px;
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-jf-pane-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-jf-pane-head h2 {
			margin: 0;
			font-size: 1.04rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-jf-view-tabs {
			display: inline-flex;
			background: #e2e8f0;
			padding: 2px;
			border-radius: 8px;
			gap: 2px;
		}
		.dnth-jf-view-tab {
			border: none;
			background: transparent;
			color: #475569;
			font-size: 11px;
			font-weight: 700;
			padding: 3px 9px;
			border-radius: 6px;
			cursor: pointer;
		}
		.dnth-jf-view-tab.is-active {
			background: #ffffff;
			color: #0f172a;
			box-shadow: 0 1px 2px rgba(15, 23, 42, 0.1);
		}
		.dnth-jf-mini-btns {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			flex-wrap: wrap;
		}
		.dnth-jf-mini-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 5px 10px;
			border-radius: 8px;
			font-size: 11.8px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-jf-mini-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-jf-mini-btn.is-dark {
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-jf-mini-btn.is-dark:hover {
			background: #0284c7;
			border-color: #0284c7;
		}
		.dnth-jf-mini-btn.is-copied {
			background: #15803d;
			border-color: #15803d;
		}
		.dnth-jf-textarea {
			width: 100%;
			min-height: 360px;
			padding: 15px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.8px;
			line-height: 1.62;
			resize: vertical;
		}
		.dnth-jf-textarea:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		/* Tree Viewer */
		.dnth-jf-tree {
			display: none;
			width: 100%;
			min-height: 360px;
			max-height: 460px;
			overflow: auto;
			padding: 14px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.65;
		}
		.dnth-tree-node {
			padding-left: 16px;
			border-left: 1px dashed #cbd5e1;
			margin-left: 4px;
		}
		.dnth-tree-row {
			display: flex;
			align-items: baseline;
			gap: 6px;
			padding: 1px 0;
		}
		.dnth-tree-toggle {
			cursor: pointer;
			user-select: none;
			font-weight: 800;
			color: #0284c7;
			background: none;
			border: none;
			padding: 0 3px;
			font-family: inherit;
		}
		.dnth-tree-key {
			color: #6d28d9;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-tree-key:hover {
			text-decoration: underline;
		}
		.dnth-tree-str { color: #15803d; }
		.dnth-tree-num { color: #0369a1; font-weight: 700; }
		.dnth-tree-bool { color: #b45309; font-weight: 700; }
		.dnth-tree-null { color: #94a3b8; font-style: italic; }

		.dnth-jf-meta {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
		}

		/* SEO Content & FAQ */
		.dnth-jf-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-jf-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-jf-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-jf-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-jf-seo-card p,
		.dnth-jf-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-jf-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-jf-seo-card ol,
		.dnth-jf-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-jf-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-jfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-jfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-jfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-jfaq-item summary {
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
		.dnth-jfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-jfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-jfaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #e0f2fe;
			color: #0284c7;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-jfaq-item[open] .dnth-jfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-jfaq-chevron {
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
		.dnth-jfaq-item[open] .dnth-jfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-jfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-jfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-jfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-jfaq-cta-box {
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
		.dnth-jfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-jfaq-cta-btn {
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
		.dnth-jfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Format, validate, auto-repair, inspect as a tree, and minify JSON payloads instantly inside your browser with zero server upload.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-jf-wrap">
		<div class="dnth-container">
			<div class="dnth-jf-card">
				<div class="dnth-jf-topbar">
					<div class="dnth-jf-pills">
						<span class="dnth-jf-pill"><?php esc_html_e( 'JSON Formatter & Validator', 'devnahian' ); ?></span>
						<span class="dnth-jf-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-jf-pill is-green" title="<?php esc_attr_e( 'Total JSON payloads formatted & validated by visitors', 'devnahian' ); ?>">
							<span class="dnth-usage-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-usage-counter"><?php echo esc_html( number_format_i18n( $usage_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-jf-note"><?php esc_html_e( 'Strict RFC 8259 JSON validation + Auto-Repair + Tree Explorer', 'devnahian' ); ?></span>
				</div>

				<!-- Action Toolbar -->
				<div class="dnth-jf-toolbar">
					<div class="dnth-jf-actions">
						<button type="button" class="dnth-jf-btn is-primary" id="dnth-jf-beautify"><?php esc_html_e( 'Beautify / Format', 'devnahian' ); ?></button>
						<button type="button" class="dnth-jf-btn" id="dnth-jf-minify"><?php esc_html_e( 'Minify', 'devnahian' ); ?></button>
						<button type="button" class="dnth-jf-btn" id="dnth-jf-escape"><?php esc_html_e( 'Escape String', 'devnahian' ); ?></button>
						<button type="button" class="dnth-jf-btn" id="dnth-jf-unescape"><?php esc_html_e( 'Unescape', 'devnahian' ); ?></button>
						<button type="button" class="dnth-jf-btn" id="dnth-jf-sample"><?php esc_html_e( 'Load Sample', 'devnahian' ); ?></button>
					</div>

					<div class="dnth-jf-toolbar-right">
						<label class="dnth-jf-check">
							<input type="checkbox" id="dnth-jf-sort-keys" />
							<span><?php esc_html_e( 'Sort Keys (A–Z)', 'devnahian' ); ?></span>
						</label>

						<div class="dnth-jf-indent-wrap">
							<label for="dnth-jf-indent"><?php esc_html_e( 'Indent:', 'devnahian' ); ?></label>
							<select id="dnth-jf-indent" class="dnth-jf-select">
								<option value="2" selected><?php esc_html_e( '2 Spaces', 'devnahian' ); ?></option>
								<option value="4"><?php esc_html_e( '4 Spaces', 'devnahian' ); ?></option>
								<option value="tab"><?php esc_html_e( 'Tab', 'devnahian' ); ?></option>
							</select>
						</div>
					</div>
				</div>

				<!-- Validation Status Banner -->
				<div class="dnth-jf-status" id="dnth-jf-status" role="status" aria-live="polite">
					<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
						<span id="dnth-jf-status-msg"><?php esc_html_e( 'Valid JSON', 'devnahian' ); ?></span>
						<button type="button" class="dnth-jf-repair-btn" id="dnth-jf-repair-btn">✨ <?php esc_html_e( 'Auto-Fix Syntax', 'devnahian' ); ?></button>
					</div>
					<span id="dnth-jf-root-kind"></span>
				</div>

				<!-- Input / Output Editor -->
				<div class="dnth-jf-grid">
					<div class="dnth-jf-pane">
						<div class="dnth-jf-pane-head">
							<h2><?php esc_html_e( 'Raw JSON Input', 'devnahian' ); ?></h2>
							<div class="dnth-jf-mini-btns">
								<input type="file" id="dnth-jf-file-input" accept=".json,.txt,application/json" style="display:none;" />
								<button type="button" class="dnth-jf-mini-btn" id="dnth-jf-upload-btn"><?php esc_html_e( 'Upload .JSON', 'devnahian' ); ?></button>
								<button type="button" class="dnth-jf-mini-btn" id="dnth-jf-clear"><?php esc_html_e( 'Clear', 'devnahian' ); ?></button>
							</div>
						</div>
						<textarea id="dnth-jf-input" class="dnth-jf-textarea" aria-label="<?php esc_attr_e( 'Raw JSON input', 'devnahian' ); ?>">{
  "site": "devnahian.com",
  "tool": "JSON Formatter",
  "clientSide": true,
  "features": ["beautify", "validate", "auto-repair", "tree-view", "minify"]
}</textarea>
						<div class="dnth-jf-meta">
							<span id="dnth-jf-in-size">0 B • 0 lines</span>
						</div>
					</div>

					<div class="dnth-jf-pane">
						<div class="dnth-jf-pane-head">
							<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
								<h2><?php esc_html_e( 'Output', 'devnahian' ); ?></h2>
								<div class="dnth-jf-view-tabs" role="group" aria-label="<?php esc_attr_e( 'Output view mode', 'devnahian' ); ?>">
									<button type="button" class="dnth-jf-view-tab is-active" data-jfview="code">Code</button>
									<button type="button" class="dnth-jf-view-tab" data-jfview="tree">Tree View</button>
								</div>
							</div>
							<div class="dnth-jf-mini-btns">
								<button type="button" class="dnth-jf-mini-btn" id="dnth-jf-use-out"><?php esc_html_e( 'Use as Input', 'devnahian' ); ?></button>
								<button type="button" class="dnth-jf-mini-btn" id="dnth-jf-dl"><?php esc_html_e( 'Download .JSON', 'devnahian' ); ?></button>
								<button type="button" class="dnth-jf-mini-btn is-dark" id="dnth-jf-copy">
									<span id="dnth-jf-copy-label"><?php esc_html_e( 'Copy Output', 'devnahian' ); ?></span>
								</button>
							</div>
						</div>
						<textarea id="dnth-jf-output" class="dnth-jf-textarea" aria-label="<?php esc_attr_e( 'Formatted or minified JSON output', 'devnahian' ); ?>"></textarea>
						<div id="dnth-jf-tree" class="dnth-jf-tree" aria-label="<?php esc_attr_e( 'Interactive JSON tree view', 'devnahian' ); ?>"></div>
						<div class="dnth-jf-meta">
							<span id="dnth-jf-out-size">0 B • 0 lines</span>
							<span id="dnth-jf-diff-label"></span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & Developer Guide -->
			<div class="dnth-jf-seo">
				<div class="dnth-jf-seo-grid">
					<div class="dnth-jf-seo-card">
						<h2><?php esc_html_e( 'How to Format, Validate & Minify JSON', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste or Upload Your JSON Payload:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter an API response or upload a .json file into the left editor—validation runs automatically as you type.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Auto-Repair, Beautify, or Inspect Tree:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use Auto-Fix Syntax to clean up trailing commas or single quotes, switch to Tree View to collapse nested objects, or click Minify.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy or Download:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the result to your clipboard or download a .json file directly from your browser.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-jf-seo-card">
						<h2><?php esc_html_e( 'Common JSON Syntax Errors to Watch For', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Trailing Commas:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Leaving a comma after the last property in an object or last item in an array is valid in JavaScript objects but invalid in JSON.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Single Quotes or Unquoted Keys:', 'devnahian' ); ?></strong> <?php esc_html_e( 'JSON keys and string values must use standard double quotes (").', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Comments or Escaped Payloads:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Use the Unescape button if your JSON is wrapped inside an escaped string literal from logs or APIs.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-jf-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-jfaq-list" id="dnth-json-faq">
						<details class="dnth-jfaq-item" open>
							<summary>
								<span class="dnth-jfaq-q-left">
									<span class="dnth-jfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'How does this JSON formatter and validator work?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-jfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-jfaq-answer">
								<p><?php esc_html_e( 'It validates and formats your input locally in your browser using JavaScript without sending any data to a remote server.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-jfaq-item">
							<summary>
								<span class="dnth-jfaq-q-left">
									<span class="dnth-jfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Why is standard JSON strict about quotes and commas?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-jfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-jfaq-answer">
								<p><?php esc_html_e( 'Standard JSON follows RFC 8259 rules, requiring double quotes for keys and strings and disallowing trailing commas.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-jfaq-item">
							<summary>
								<span class="dnth-jfaq-q-left">
									<span class="dnth-jfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="14" y2="12"/><line x1="4" y1="18" x2="18" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'When should I minify JSON instead of beautifying it?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-jfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-jfaq-answer">
								<p><?php esc_html_e( 'Beautifying makes JSON easier for humans to read and debug, while minifying removes extra whitespace to reduce payload size during API responses or configuration storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-jfaq-item">
							<summary>
								<span class="dnth-jfaq-q-left">
									<span class="dnth-jfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Is my JSON payload stored or logged on this website?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-jfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-jfaq-answer">
								<p><?php esc_html_e( 'No. Everything happens client-side in your browser with zero server storage.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-jfaq-item">
							<summary>
								<span class="dnth-jfaq-q-left">
									<span class="dnth-jfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help with custom WordPress APIs or developer tools?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-jfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-jfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress endpoints, theme development, or tailored browser utilities, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-jfaq-cta-box">
									<span class="dnth-jfaq-cta-text"><?php esc_html_e( 'Need custom WordPress APIs or a tailored developer tool?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-jfaq-cta-btn">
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
			var inputEl = document.getElementById('dnth-jf-input');
			var outputEl = document.getElementById('dnth-jf-output');
			var treeEl = document.getElementById('dnth-jf-tree');
			var beautifyBtn = document.getElementById('dnth-jf-beautify');
			var minifyBtn = document.getElementById('dnth-jf-minify');
			var escapeBtn = document.getElementById('dnth-jf-escape');
			var unescapeBtn = document.getElementById('dnth-jf-unescape');
			var sampleBtn = document.getElementById('dnth-jf-sample');
			var repairBtn = document.getElementById('dnth-jf-repair-btn');
			var sortKeysEl = document.getElementById('dnth-jf-sort-keys');
			var indentEl = document.getElementById('dnth-jf-indent');
			var uploadBtn = document.getElementById('dnth-jf-upload-btn');
			var fileInput = document.getElementById('dnth-jf-file-input');
			var clearBtn = document.getElementById('dnth-jf-clear');
			var useOutBtn = document.getElementById('dnth-jf-use-out');
			var dlBtn = document.getElementById('dnth-jf-dl');
			var copyBtn = document.getElementById('dnth-jf-copy');
			var copyLabel = document.getElementById('dnth-jf-copy-label');
			var viewTabs = document.querySelectorAll('.dnth-jf-view-tab');
			var usageCounterEl = document.getElementById('dnth-usage-counter');

			var statusBox = document.getElementById('dnth-jf-status');
			var statusMsg = document.getElementById('dnth-jf-status-msg');
			var rootKind = document.getElementById('dnth-jf-root-kind');
			var inSizeEl = document.getElementById('dnth-jf-in-size');
			var outSizeEl = document.getElementById('dnth-jf-out-size');
			var diffLabel = document.getElementById('dnth-jf-diff-label');
			var faqDetails = document.querySelectorAll('#dnth-json-faq details.dnth-jfaq-item');

			var latestParsedData = null;
			var currentViewMode = 'code';
			var usageTrackedThisSession = false;
			var trackingConfig = {
				url: <?php echo wp_json_encode( $page_permalink ); ?>,
				slug: <?php echo wp_json_encode( $dnth_tool_slug ); ?>,
				nonce: <?php echo wp_json_encode( $usage_nonce ); ?>
			};

			function trackToolUsage() {
				if (usageTrackedThisSession) return;
				usageTrackedThisSession = true;

				var formData = new URLSearchParams();
				formData.append('dnth_track_tool_usage', trackingConfig.slug);
				formData.append('nonce', trackingConfig.nonce);

				fetch(trackingConfig.url, {
					method: 'POST',
					headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
					body: formData.toString()
				})
				.then(function(res) { return res.json(); })
				.then(function(data) {
					if (data && data.success && data.data && data.data.count && usageCounterEl) {
						usageCounterEl.textContent = Number(data.data.count).toLocaleString() + '+';
					}
				})
				.catch(function() {});
			}

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) {
								other.open = false;
							}
						});
					}
				});
			});

			var samplePayload = {
				id: 104,
				project: 'Free Tools Hub',
				active: true,
				metrics: {
					clientSide: true,
					serverQueries: 0
				},
				tags: ['wordpress', 'json', 'developer']
			};

			function sortObjectKeys(val) {
				if (Array.isArray(val)) {
					return val.map(sortObjectKeys);
				}
				if (val !== null && typeof val === 'object') {
					var sorted = {};
					Object.keys(val).sort().forEach(function(k) {
						sorted[k] = sortObjectKeys(val[k]);
					});
					return sorted;
				}
				return val;
			}

			function formatBytes(bytes) {
				if (!bytes || bytes <= 0) return '0 B';
				if (bytes < 1024) return bytes + ' B';
				return (bytes / 1024).toFixed(1) + ' KB';
			}

			function getIndentValue() {
				if (!indentEl) return 2;
				if (indentEl.value === 'tab') return '\t';
				var n = parseInt(indentEl.value, 10);
				return isNaN(n) ? 2 : n;
			}

			function updateSizeStats() {
				var rawIn = inputEl ? inputEl.value : '';
				var rawOut = outputEl ? outputEl.value : '';
				var inBytes = new Blob([rawIn]).size;
				var outBytes = new Blob([rawOut]).size;
				var inLines = rawIn ? rawIn.split(/\r?\n/).length : 0;
				var outLines = rawOut ? rawOut.split(/\r?\n/).length : 0;

				if (inSizeEl) {
					inSizeEl.textContent = formatBytes(inBytes) + ' • ' + inLines + (inLines === 1 ? ' line' : ' lines');
				}
				if (outSizeEl) {
					outSizeEl.textContent = formatBytes(outBytes) + ' • ' + outLines + (outLines === 1 ? ' line' : ' lines');
				}
				if (diffLabel) {
					if (inBytes > 0 && outBytes > 0) {
						var delta = outBytes - inBytes;
						if (delta < 0) {
							var savedPct = Math.round((Math.abs(delta) / inBytes) * 100);
							diffLabel.textContent = '-' + savedPct + '% size vs input';
						} else if (delta > 0) {
							diffLabel.textContent = '+' + formatBytes(delta) + ' formatted spacing';
						} else {
							diffLabel.textContent = 'Same byte size';
						}
					} else {
						diffLabel.textContent = '';
					}
				}
			}

			function setStatus(state, message, kindText) {
				if (!statusBox) return;
				statusBox.classList.remove('is-error', 'is-empty');
				if (repairBtn) repairBtn.classList.remove('is-visible');

				if (state === 'error') {
					statusBox.classList.add('is-error');
					if (repairBtn) repairBtn.classList.add('is-visible');
				}
				if (state === 'empty') statusBox.classList.add('is-empty');
				if (statusMsg) statusMsg.textContent = message;
				if (rootKind) rootKind.textContent = kindText || '';
			}

			function renderTreeNode(data, keyName, path) {
				var container = document.createElement('div');
				var row = document.createElement('div');
				row.className = 'dnth-tree-row';

				var isObj = data !== null && typeof data === 'object';
				var isArr = Array.isArray(data);

				if (isObj) {
					var keys = Object.keys(data);
					var toggleBtn = document.createElement('button');
					toggleBtn.type = 'button';
					toggleBtn.className = 'dnth-tree-toggle';
					toggleBtn.textContent = '▼';
					row.appendChild(toggleBtn);

					if (keyName !== null) {
						var kSpan = document.createElement('span');
						kSpan.className = 'dnth-tree-key';
						kSpan.textContent = '"' + keyName + '": ';
						kSpan.title = 'Click to copy path: ' + path;
						kSpan.addEventListener('click', function() {
							if (navigator.clipboard) navigator.clipboard.writeText(path);
							if (diffLabel) {
								var prev = diffLabel.textContent;
								diffLabel.textContent = 'Copied path: ' + path;
								setTimeout(function() { diffLabel.textContent = prev; }, 1500);
							}
						});
						row.appendChild(kSpan);
					}

					var summarySpan = document.createElement('span');
					summarySpan.style.color = '#64748b';
					summarySpan.textContent = isArr ? 'Array[' + keys.length + ']' : 'Object{' + keys.length + '}';
					row.appendChild(summarySpan);
					container.appendChild(row);

					var childrenWrap = document.createElement('div');
					childrenWrap.className = 'dnth-tree-node';
					keys.forEach(function(k) {
						var childPath = isArr ? (path + '[' + k + ']') : (path + '.' + k);
						childrenWrap.appendChild(renderTreeNode(data[k], isArr ? null : k, childPath));
					});
					container.appendChild(childrenWrap);

					toggleBtn.addEventListener('click', function() {
						var hidden = childrenWrap.style.display === 'none';
						childrenWrap.style.display = hidden ? 'block' : 'none';
						toggleBtn.textContent = hidden ? '▼' : '▶';
					});
				} else {
					var spacer = document.createElement('span');
					spacer.style.width = '14px';
					spacer.style.display = 'inline-block';
					row.appendChild(spacer);

					if (keyName !== null) {
						var kLeaf = document.createElement('span');
						kLeaf.className = 'dnth-tree-key';
						kLeaf.textContent = '"' + keyName + '": ';
						kLeaf.title = 'Click to copy path: ' + path;
						kLeaf.addEventListener('click', function() {
							if (navigator.clipboard) navigator.clipboard.writeText(path);
							if (diffLabel) {
								var prev = diffLabel.textContent;
								diffLabel.textContent = 'Copied path: ' + path;
								setTimeout(function() { diffLabel.textContent = prev; }, 1500);
							}
						});
						row.appendChild(kLeaf);
					}

					var valSpan = document.createElement('span');
					if (typeof data === 'string') {
						valSpan.className = 'dnth-tree-str';
						valSpan.textContent = '"' + data + '"';
					} else if (typeof data === 'number') {
						valSpan.className = 'dnth-tree-num';
						valSpan.textContent = String(data);
					} else if (typeof data === 'boolean') {
						valSpan.className = 'dnth-tree-bool';
						valSpan.textContent = String(data);
					} else {
						valSpan.className = 'dnth-tree-null';
						valSpan.textContent = 'null';
					}
					row.appendChild(valSpan);
					container.appendChild(row);
				}

				return container;
			}

			function rebuildTreeView() {
				if (!treeEl) return;
				treeEl.innerHTML = '';
				if (latestParsedData !== null) {
					treeEl.appendChild(renderTreeNode(latestParsedData, null, '$'));
				} else {
					treeEl.innerHTML = '<span style="color:#64748b;">Provide valid JSON to inspect interactive tree view.</span>';
				}
			}

			function runTransform(mode) {
				var raw = inputEl ? inputEl.value : '';
				if (!raw.trim()) {
					latestParsedData = null;
					if (outputEl) outputEl.value = '';
					setStatus('empty', 'Paste JSON on the left to validate, format, or minify.', '');
					rebuildTreeView();
					updateSizeStats();
					return;
				}

				try {
					var parsed = JSON.parse(raw);
					if (sortKeysEl && sortKeysEl.checked) {
						parsed = sortObjectKeys(parsed);
					}
					latestParsedData = parsed;
					var kind = Array.isArray(parsed) ? 'Root: Array (' + parsed.length + ' items)' : (parsed !== null && typeof parsed === 'object' ? 'Root: Object (' + Object.keys(parsed).length + ' keys)' : 'Root: ' + typeof parsed);
					var formatted = mode === 'minify'
						? JSON.stringify(parsed)
						: JSON.stringify(parsed, null, getIndentValue());

					if (outputEl) {
						outputEl.value = formatted;
					}
					setStatus('valid', mode === 'minify' ? 'Valid JSON • Minified successfully' : 'Valid JSON • Formatted cleanly', kind);
				} catch (err) {
					latestParsedData = null;
					setStatus('error', 'Invalid JSON: ' + (err && err.message ? err.message : 'Syntax error'), '');
				}

				rebuildTreeView();
				updateSizeStats();
			}

			// Smart Syntax Auto-Repair for common JS/JSON mistakes
			function attemptJsonRepair(raw) {
				var fixed = raw
					// Strip // and /* */ comments
					.replace(/\/\*[\s\S]*?\*\/|\/\/.*/g, '')
					// Replace single-quoted keys/strings with double quotes
					.replace(/([{,]\s*)'([^']+?)'\s*:/g, '$1"$2":')
					.replace(/:\s*'([^']*?)'(\s*[,}\]])/g, ': "$1"$2')
					// Quote unquoted object keys
					.replace(/([{,]\s*)([a-zA-Z0-9_$]+)\s*:/g, '$1"$2":')
					// Remove trailing commas before } or ]
					.replace(/,\s*([}\]])/g, '$1');
				return fixed;
			}

			if (repairBtn && inputEl) {
				repairBtn.addEventListener('click', function() {
					var repaired = attemptJsonRepair(inputEl.value);
					try {
						var parsed = JSON.parse(repaired);
						inputEl.value = JSON.stringify(parsed, null, getIndentValue());
						trackToolUsage();
						runTransform('beautify');
					} catch (e) {
						setStatus('error', 'Could not auto-fix automatically: ' + (e.message || 'Check brackets & quotes.'), '');
					}
				});
			}

			viewTabs.forEach(function(tab) {
				tab.addEventListener('click', function() {
					viewTabs.forEach(function(t) { t.classList.remove('is-active'); });
					tab.classList.add('is-active');
					currentViewMode = tab.getAttribute('data-jfview') || 'code';
					if (outputEl) outputEl.style.display = currentViewMode === 'code' ? 'block' : 'none';
					if (treeEl) treeEl.style.display = currentViewMode === 'tree' ? 'block' : 'none';
				});
			});

			if (beautifyBtn) {
				beautifyBtn.addEventListener('click', function() { trackToolUsage(); runTransform('beautify'); });
			}
			if (minifyBtn) {
				minifyBtn.addEventListener('click', function() { trackToolUsage(); runTransform('minify'); });
			}
			if (escapeBtn && inputEl && outputEl) {
				escapeBtn.addEventListener('click', function() {
					if (!inputEl.value.trim()) return;
					trackToolUsage();
					outputEl.value = JSON.stringify(inputEl.value);
					updateSizeStats();
				});
			}
			if (unescapeBtn && inputEl && outputEl) {
				unescapeBtn.addEventListener('click', function() {
					var raw = inputEl.value.trim();
					if (!raw) return;
					try {
						var unescaped = JSON.parse(raw);
						if (typeof unescaped === 'string') {
							inputEl.value = unescaped;
							trackToolUsage();
							runTransform('beautify');
						}
					} catch (e) {
						setStatus('error', 'Input is not a valid escaped JSON string.', '');
					}
				});
			}
			if (sampleBtn && inputEl) {
				sampleBtn.addEventListener('click', function() {
					inputEl.value = JSON.stringify(samplePayload, null, 2);
					runTransform('beautify');
				});
			}
			if (sortKeysEl) {
				sortKeysEl.addEventListener('change', function() { runTransform('beautify'); });
			}
			if (indentEl) {
				indentEl.addEventListener('change', function() { runTransform('beautify'); });
			}
			if (inputEl) {
				inputEl.addEventListener('input', function() { runTransform('beautify'); });
			}
			if (outputEl) {
				outputEl.addEventListener('input', updateSizeStats);
			}

			if (uploadBtn && fileInput) {
				uploadBtn.addEventListener('click', function() { fileInput.click(); });
				fileInput.addEventListener('change', function(e) {
					var file = e.target.files && e.target.files[0];
					if (!file) return;
					var reader = new FileReader();
					reader.onload = function(ev) {
						if (inputEl) inputEl.value = String(ev.target.result || '');
						trackToolUsage();
						runTransform('beautify');
					};
					reader.readAsText(file);
					fileInput.value = '';
				});
			}

			if (clearBtn && inputEl) {
				clearBtn.addEventListener('click', function() {
					latestParsedData = null;
					inputEl.value = '';
					if (outputEl) outputEl.value = '';
					setStatus('empty', 'Paste JSON on the left to validate, format, or minify.', '');
					rebuildTreeView();
					updateSizeStats();
				});
			}

			if (useOutBtn && inputEl && outputEl) {
				useOutBtn.addEventListener('click', function() {
					if (!outputEl.value) return;
					inputEl.value = outputEl.value;
					runTransform('beautify');
				});
			}

			if (copyBtn && outputEl) {
				copyBtn.addEventListener('click', function() {
					var text = outputEl.value;
					if (!text) return;
					trackToolUsage();

					var onCopied = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Output';
						}, 1500);
					};

					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(text).then(onCopied).catch(function() {
							outputEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							onCopied();
						});
					} else {
						outputEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						onCopied();
					}
				});
			}

			if (dlBtn && outputEl) {
				dlBtn.addEventListener('click', function() {
					var text = outputEl.value;
					if (!text) return;
					trackToolUsage();
					var blob = new Blob([text], { type: 'application/json;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = 'formatted-data.json';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(url);
				});
			}

			runTransform('beautify');
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();