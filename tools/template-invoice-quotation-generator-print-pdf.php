<?php
/**
 * Template Name: Tool - Invoice & Quotation Generator (Print / PDF Ready)
 * Description: Client-side invoice and quotation generator with editable line items, row add/remove, currency selector, issue date, notes/terms, tax and discount calculation, print/PDF export, and text summary copy with mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Invoice & Quotation Generator (Print / PDF Ready)', 'devnahian' );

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
$site_name_default = trim( (string) get_bloginfo( 'name' ) );
if ( '' === $site_name_default ) {
	$site_name_default = 'Studio';
}
$default_issue_date = wp_date( 'Y-m-d' );

$schema_data = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'               => 'SoftwareApplication',
			'name'                => $display_title,
			'url'                 => $page_permalink,
			'applicationCategory' => 'BusinessApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Builds invoices and quotations with editable line items, quantity, and unit rate',
				'Applies discount and tax percentages with live total calculation and currency options',
				'Print / Save as PDF layout and one-click text copy',
				'Zero server upload browser-only freelancer and business billing tool',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How do I save the generated invoice or quotation as a PDF?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Click Print / Save PDF and choose Save as PDF in your browser print dialog.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I switch the document heading between Invoice and Quotation?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Use the Document Type selector to toggle between Invoice and Quotation.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How are discount and tax calculated on the subtotal?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'The discount percentage is subtracted from the line-item subtotal first, and the tax percentage is calculated on the discounted amount.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my client details, rates, or line items stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All invoice math and formatting run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom billing tools or WordPress business development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom business workflows, client portals, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-inv-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-inv-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-inv-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-inv-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-inv-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-inv-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-inv-pill {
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
		.dnth-inv-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-inv-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-inv-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 980px) {
			.dnth-inv-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-inv-panel {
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
			.dnth-inv-panel {
				padding: 15px;
				border-radius: 16px;
				gap: 12px;
			}
		}
		.dnth-inv-panel h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-inv-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		.dnth-inv-item-grid {
			display: grid;
			grid-template-columns: 2fr 0.85fr 1fr auto;
			gap: 8px;
			align-items: center;
		}
		@media (max-width: 600px) {
			.dnth-inv-row-2,
			.dnth-inv-item-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-inv-field {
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
		.dnth-inv-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-inv-input,
		.dnth-inv-select {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			padding: 0 11px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
		}
		.dnth-inv-input:focus,
		.dnth-inv-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-inv-rem-btn {
			appearance: none;
			border: 1px solid #fecaca;
			background: #fef2f2;
			color: #b91c1c;
			height: 40px;
			min-width: 40px;
			padding: 0 10px;
			border-radius: 10px;
			font-size: 13px;
			font-weight: 800;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-inv-rem-btn:hover {
			background: #dc2626;
			border-color: #dc2626;
			color: #ffffff;
		}
		.dnth-inv-items-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 14px;
			display: flex;
			flex-direction: column;
			gap: 10px;
			min-width: 0;
		}
		.dnth-inv-add-btn {
			align-self: flex-start;
			padding: 8px 14px;
			min-height: 38px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-inv-add-btn:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}

		/* Sheet Preview */
		.dnth-inv-sheet {
			background: #ffffff;
			border: 1px solid #cbd5e1;
			border-radius: 18px;
			padding: 22px;
			display: flex;
			flex-direction: column;
			gap: 16px;
			min-width: 0;
			box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-inv-sheet {
				padding: 15px;
				border-radius: 14px;
			}
		}
		.dnth-inv-sheet-top {
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 14px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-inv-doc-type {
			font-size: 1.3rem;
			font-weight: 900;
			color: #0f172a;
			margin: 0 0 2px;
		}
		.dnth-inv-meta {
			font-size: 12.5px;
			color: #475569;
			line-height: 1.55;
		}
		.dnth-inv-table-wrap {
			width: 100%;
			overflow-x: auto;
		}
		.dnth-inv-table {
			width: 100%;
			border-collapse: collapse;
			font-size: 13px;
		}
		.dnth-inv-table th,
		.dnth-inv-table td {
			padding: 9px 6px;
			border-bottom: 1px solid #f1f5f9;
			text-align: left;
		}
		.dnth-inv-table th {
			font-size: 11px;
			font-weight: 800;
			color: #64748b;
			text-transform: uppercase;
			letter-spacing: 0.04em;
		}
		.dnth-inv-table td.num,
		.dnth-inv-table th.num {
			text-align: right;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			white-space: nowrap;
		}
		.dnth-inv-totals {
			margin-left: auto;
			width: 100%;
			max-width: 290px;
			display: flex;
			flex-direction: column;
			gap: 7px;
			font-size: 13px;
		}
		@media (max-width: 480px) {
			.dnth-inv-totals {
				max-width: 100%;
			}
		}
		.dnth-inv-trow {
			display: flex;
			justify-content: space-between;
			gap: 12px;
			color: #475569;
			font-weight: 600;
		}
		.dnth-inv-trow.is-grand {
			padding-top: 9px;
			border-top: 1.5px solid #0f172a;
			color: #0f172a;
			font-size: 15.5px;
			font-weight: 900;
		}
		.dnth-inv-trow strong {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-inv-sheet-note {
			padding-top: 10px;
			border-top: 1px dashed #e2e8f0;
			font-size: 12px;
			color: #64748b;
			line-height: 1.55;
		}
		.dnth-inv-actions {
			display: flex;
			gap: 10px;
			flex-wrap: wrap;
		}
		@media (max-width: 480px) {
			.dnth-inv-actions {
				width: 100%;
			}
		}
		.dnth-inv-btn-dark {
			padding: 10px 16px;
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
			.dnth-inv-btn-dark,
			.dnth-inv-btn-light {
				flex: 1 1 auto;
				text-align: center;
			}
		}
		.dnth-inv-btn-dark:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-inv-btn-light {
			padding: 9px 15px;
			min-height: 40px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-inv-btn-light:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}
		.dnth-inv-btn-light.is-copied {
			background: #15803d;
			border-color: #15803d;
			color: #ffffff;
		}

		@media print {
			.dnth-projects-hero,
			.dnth-inv-topbar,
			.dnth-inv-panel:first-child,
			.dnth-inv-actions,
			.dnth-inv-seo,
			header,
			footer {
				display: none !important;
			}
			.dnth-inv-wrap {
				padding: 0;
				background: #ffffff;
			}
			.dnth-inv-card,
			.dnth-inv-panel,
			.dnth-inv-sheet {
				border: none;
				box-shadow: none;
				padding: 0;
				background: #ffffff;
			}
		}

		/* SEO & FAQ */
		.dnth-inv-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-inv-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-inv-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-inv-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-inv-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-inv-seo-card p,
		.dnth-inv-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-inv-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-inv-seo-card ol,
		.dnth-inv-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-inv-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-ifaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-ifaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-ifaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-ifaq-item summary {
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
			.dnth-ifaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-ifaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-ifaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-ifaq-q-icon {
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
		.dnth-ifaq-item[open] .dnth-ifaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-ifaq-chevron {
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
		.dnth-ifaq-item[open] .dnth-ifaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-ifaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-ifaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-ifaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-ifaq-cta-box {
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
		.dnth-ifaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-ifaq-cta-btn {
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
		.dnth-ifaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Create clean invoices or quotations with line items, discount and tax math, and print-to-PDF support locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-inv-wrap">
		<div class="dnth-container">
			<div class="dnth-inv-card">
				<div class="dnth-inv-topbar">
					<div class="dnth-inv-pills">
						<span class="dnth-inv-pill"><?php esc_html_e( 'Invoice & Quote Builder Pro', 'devnahian' ); ?></span>
						<span class="dnth-inv-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-inv-note"><?php esc_html_e( 'Print / Save PDF or copy plain summary', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-inv-grid">
					<div class="dnth-inv-panel">
						<h2><?php esc_html_e( 'Document & Line Items', 'devnahian' ); ?></h2>

						<div class="dnth-inv-row-2">
							<div class="dnth-inv-field">
								<label for="dnth-i-type"><?php esc_html_e( 'Document Type', 'devnahian' ); ?></label>
								<select id="dnth-i-type" class="dnth-inv-select">
									<option value="Invoice" selected><?php esc_html_e( 'Invoice', 'devnahian' ); ?></option>
									<option value="Quotation"><?php esc_html_e( 'Quotation', 'devnahian' ); ?></option>
								</select>
							</div>
							<div class="dnth-inv-field">
								<label for="dnth-i-num"><?php esc_html_e( 'Document #', 'devnahian' ); ?></label>
								<input type="text" id="dnth-i-num" class="dnth-inv-input" value="INV-001" />
							</div>
						</div>

						<div class="dnth-inv-row-2">
							<div class="dnth-inv-field">
								<label for="dnth-i-date"><?php esc_html_e( 'Issue Date', 'devnahian' ); ?></label>
								<input type="date" id="dnth-i-date" class="dnth-inv-input" value="<?php echo esc_attr( $default_issue_date ); ?>" />
							</div>
							<div class="dnth-inv-field">
								<label for="dnth-i-curr"><?php esc_html_e( 'Currency', 'devnahian' ); ?></label>
								<select id="dnth-i-curr" class="dnth-inv-select">
									<option value="$" selected>$ (USD)</option>
									<option value="৳">৳ (BDT)</option>
									<option value="€">€ (EUR)</option>
									<option value="£">£ (GBP)</option>
								</select>
							</div>
						</div>

						<div class="dnth-inv-row-2">
							<div class="dnth-inv-field">
								<label for="dnth-i-from"><?php esc_html_e( 'From (Your Name / Studio)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-i-from" class="dnth-inv-input" value="<?php echo esc_attr( $site_name_default ); ?>" />
							</div>
							<div class="dnth-inv-field">
								<label for="dnth-i-to"><?php esc_html_e( 'Bill To (Client)', 'devnahian' ); ?></label>
								<input type="text" id="dnth-i-to" class="dnth-inv-input" value="" placeholder="<?php esc_attr_e( 'Client Name or Company', 'devnahian' ); ?>" />
							</div>
						</div>

						<div class="dnth-inv-items-box" id="dnth-i-items">
							<div class="dnth-inv-item-grid js-inv-item">
								<input type="text" class="dnth-inv-input js-idesc" value="Web Engineering & Speed Setup" aria-label="<?php esc_attr_e( 'Item description', 'devnahian' ); ?>" />
								<input type="number" class="dnth-inv-input js-iqty" min="1" value="1" aria-label="<?php esc_attr_e( 'Quantity', 'devnahian' ); ?>" />
								<input type="number" class="dnth-inv-input js-irate" min="0" step="0.01" value="450" aria-label="<?php esc_attr_e( 'Unit rate', 'devnahian' ); ?>" />
								<button type="button" class="dnth-inv-rem-btn js-irem" aria-label="<?php esc_attr_e( 'Remove item', 'devnahian' ); ?>">&times;</button>
							</div>
							<div class="dnth-inv-item-grid js-inv-item">
								<input type="text" class="dnth-inv-input js-idesc" value="Custom Utility Integration" aria-label="<?php esc_attr_e( 'Item description', 'devnahian' ); ?>" />
								<input type="number" class="dnth-inv-input js-iqty" min="1" value="2" aria-label="<?php esc_attr_e( 'Quantity', 'devnahian' ); ?>" />
								<input type="number" class="dnth-inv-input js-irate" min="0" step="0.01" value="125" aria-label="<?php esc_attr_e( 'Unit rate', 'devnahian' ); ?>" />
								<button type="button" class="dnth-inv-rem-btn js-irem" aria-label="<?php esc_attr_e( 'Remove item', 'devnahian' ); ?>">&times;</button>
							</div>
							<button type="button" class="dnth-inv-add-btn" id="dnth-i-add-item">+ <?php esc_html_e( 'Add Line Item', 'devnahian' ); ?></button>
						</div>

						<div class="dnth-inv-row-2">
							<div class="dnth-inv-field">
								<label for="dnth-i-disc"><?php esc_html_e( 'Discount (%)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-i-disc" class="dnth-inv-input" min="0" max="100" step="0.5" value="0" />
							</div>
							<div class="dnth-inv-field">
								<label for="dnth-i-tax"><?php esc_html_e( 'Tax (%)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-i-tax" class="dnth-inv-input" min="0" max="100" step="0.5" value="0" />
							</div>
						</div>

						<div class="dnth-inv-field">
							<label for="dnth-i-terms"><?php esc_html_e( 'Payment Terms / Notes (Optional)', 'devnahian' ); ?></label>
							<input type="text" id="dnth-i-terms" class="dnth-inv-input" value="Payment due within 7 days of issue." />
						</div>
					</div>

					<div class="dnth-inv-panel">
						<div class="dnth-inv-actions">
							<button type="button" class="dnth-inv-btn-dark" id="dnth-i-print-btn"><?php esc_html_e( 'Print / Save PDF', 'devnahian' ); ?></button>
							<button type="button" class="dnth-inv-btn-light" id="dnth-i-copy-btn">
								<span id="dnth-i-copy-label"><?php esc_html_e( 'Copy Summary', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-inv-sheet">
							<div class="dnth-inv-sheet-top">
								<div>
									<h2 class="dnth-inv-doc-type" id="dnth-i-p-type">Invoice</h2>
									<div class="dnth-inv-meta" id="dnth-i-p-num">INV-001</div>
									<div class="dnth-inv-meta" id="dnth-i-p-date"><?php echo esc_html( $default_issue_date ); ?></div>
								</div>
								<div class="dnth-inv-meta" style="text-align:right;">
									<div><strong id="dnth-i-p-from"><?php echo esc_html( $site_name_default ); ?></strong></div>
									<div><?php esc_html_e( 'Bill To:', 'devnahian' ); ?> <strong id="dnth-i-p-to">Client</strong></div>
								</div>
							</div>

							<div class="dnth-inv-table-wrap">
								<table class="dnth-inv-table">
									<thead>
										<tr>
											<th><?php esc_html_e( 'Item', 'devnahian' ); ?></th>
											<th class="num"><?php esc_html_e( 'Qty', 'devnahian' ); ?></th>
											<th class="num"><?php esc_html_e( 'Rate', 'devnahian' ); ?></th>
											<th class="num"><?php esc_html_e( 'Amount', 'devnahian' ); ?></th>
										</tr>
									</thead>
									<tbody id="dnth-i-p-rows"></tbody>
								</table>
							</div>

							<div class="dnth-inv-totals">
								<div class="dnth-inv-trow"><span><?php esc_html_e( 'Subtotal', 'devnahian' ); ?></span><strong id="dnth-i-p-sub">$0.00</strong></div>
								<div class="dnth-inv-trow"><span><?php esc_html_e( 'Discount', 'devnahian' ); ?></span><strong id="dnth-i-p-disc">-$0.00</strong></div>
								<div class="dnth-inv-trow"><span><?php esc_html_e( 'Tax', 'devnahian' ); ?></span><strong id="dnth-i-p-tax">$0.00</strong></div>
								<div class="dnth-inv-trow is-grand"><span><?php esc_html_e( 'Total', 'devnahian' ); ?></span><strong id="dnth-i-p-total">$0.00</strong></div>
							</div>

							<div class="dnth-inv-sheet-note" id="dnth-i-p-terms"></div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-inv-seo">
				<div class="dnth-inv-seo-grid">
					<div class="dnth-inv-seo-card">
						<h2><?php esc_html_e( 'How to Create & Export an Invoice or Quote', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose Invoice or Quotation:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Set the document type, reference number, issue date, sender name, and client name.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Add Line Items & Rates:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter item descriptions, quantities, unit rates, currency, and any discount or tax percentage.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Print to PDF or Copy Summary:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Print / Save PDF to save a PDF or copy a clean text summary.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-inv-seo-card">
						<h2><?php esc_html_e( 'Clear Billing & Quote Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Use Clear Deliverable Names:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Specific line-item labels make invoices easier for clients and accounting teams to approve.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Include Reference Numbers & Dates:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Consistent document numbers and issue dates help track payments and project quotes cleanly.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Double-Check Rates & Totals:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Verify quantities, discounts, and taxes before sending to a client.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-inv-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-ifaq-list" id="dnth-inv-faq">
						<details class="dnth-ifaq-item" open>
							<summary>
								<span class="dnth-ifaq-q-left">
									<span class="dnth-ifaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I save the generated invoice or quotation as a PDF?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ifaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ifaq-answer">
								<p><?php esc_html_e( 'Click Print / Save PDF and choose Save as PDF in your browser print dialog.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ifaq-item">
							<summary>
								<span class="dnth-ifaq-q-left">
									<span class="dnth-ifaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I switch the document heading between Invoice and Quotation?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ifaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ifaq-answer">
								<p><?php esc_html_e( 'Yes. Select Invoice or Quotation from the Document Type dropdown.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ifaq-item">
							<summary>
								<span class="dnth-ifaq-q-left">
									<span class="dnth-ifaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
									</span>
									<span><?php esc_html_e( 'How are discount and tax calculated on the subtotal?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ifaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ifaq-answer">
								<p><?php esc_html_e( 'Discount is deducted from the subtotal first, and tax is calculated on the discounted amount.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ifaq-item">
							<summary>
								<span class="dnth-ifaq-q-left">
									<span class="dnth-ifaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my client details, rates, or line items stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ifaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ifaq-answer">
								<p><?php esc_html_e( 'No. Everything runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ifaq-item">
							<summary>
								<span class="dnth-ifaq-q-left">
									<span class="dnth-ifaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom billing tools or WordPress business development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ifaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ifaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom business workflows, client portals, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-ifaq-cta-box">
									<span class="dnth-ifaq-cta-text"><?php esc_html_e( 'Need custom business workflows or WordPress development?', 'devnahian' ); ?></span>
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
			var typeEl = document.getElementById('dnth-i-type');
			var numEl = document.getElementById('dnth-i-num');
			var dateEl = document.getElementById('dnth-i-date');
			var currEl = document.getElementById('dnth-i-curr');
			var fromEl = document.getElementById('dnth-i-from');
			var toEl = document.getElementById('dnth-i-to');
			var discEl = document.getElementById('dnth-i-disc');
			var taxEl = document.getElementById('dnth-i-tax');
			var termsEl = document.getElementById('dnth-i-terms');
			var itemsBox = document.getElementById('dnth-i-items');
			var addItemBtn = document.getElementById('dnth-i-add-item');

			var pType = document.getElementById('dnth-i-p-type');
			var pNum = document.getElementById('dnth-i-p-num');
			var pDate = document.getElementById('dnth-i-p-date');
			var pFrom = document.getElementById('dnth-i-p-from');
			var pTo = document.getElementById('dnth-i-p-to');
			var pRows = document.getElementById('dnth-i-p-rows');
			var pSub = document.getElementById('dnth-i-p-sub');
			var pDisc = document.getElementById('dnth-i-p-disc');
			var pTax = document.getElementById('dnth-i-p-tax');
			var pTotal = document.getElementById('dnth-i-p-total');
			var pTerms = document.getElementById('dnth-i-p-terms');

			var printBtn = document.getElementById('dnth-i-print-btn');
			var copyBtn = document.getElementById('dnth-i-copy-btn');
			var copyLabel = document.getElementById('dnth-i-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-inv-faq details.dnth-ifaq-item');

			var summaryText = '';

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
				return String(s || '')
					.replace(/&/g, '&amp;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;')
					.replace(/"/g, '&quot;');
			}

			function getCurrencySym() {
				return (currEl && currEl.value) ? currEl.value : '$';
			}

			function fmt(n, sym) {
				return sym + Number(n || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
			}

			function bindRow(row) {
				row.querySelectorAll('input').forEach(function(inp) {
					inp.addEventListener('input', renderInvoice);
				});
				var remBtn = row.querySelector('.js-irem');
				if (remBtn) {
					remBtn.addEventListener('click', function() {
						var allRows = itemsBox ? itemsBox.querySelectorAll('.js-inv-item') : [];
						if (allRows.length > 1) {
							row.remove();
							renderInvoice();
						}
					});
				}
			}

			if (addItemBtn && itemsBox) {
				addItemBtn.addEventListener('click', function() {
					var div = document.createElement('div');
					div.className = 'dnth-inv-item-grid js-inv-item';
					div.innerHTML =
						'<input type="text" class="dnth-inv-input js-idesc" placeholder="Item description" />' +
						'<input type="number" class="dnth-inv-input js-iqty" min="1" value="1" />' +
						'<input type="number" class="dnth-inv-input js-irate" min="0" step="0.01" value="100" />' +
						'<button type="button" class="dnth-inv-rem-btn js-irem" aria-label="Remove item">&times;</button>';
					itemsBox.insertBefore(div, addItemBtn);
					bindRow(div);
					renderInvoice();
				});
			}

			function renderInvoice() {
				var sym = getCurrencySym();
				var docType = (typeEl && typeEl.value) || 'Invoice';
				var docNum = (numEl && numEl.value.trim()) || 'DOC-001';
				var issueDate = (dateEl && dateEl.value.trim()) || '';
				var fromVal = (fromEl && fromEl.value.trim()) || 'Studio';
				var toVal = (toEl && toEl.value.trim()) || 'Client';
				var discPct = Math.max(0, Math.min(100, parseFloat(discEl ? discEl.value : 0) || 0));
				var taxPct = Math.max(0, Math.min(100, parseFloat(taxEl ? taxEl.value : 0) || 0));
				var termsVal = (termsEl && termsEl.value.trim()) || '';

				if (pType) pType.textContent = docType;
				if (pNum) pNum.textContent = docNum;
				if (pDate) {
					pDate.textContent = issueDate ? ('Date: ' + issueDate) : '';
					pDate.style.display = issueDate ? '' : 'none';
				}
				if (pFrom) pFrom.textContent = fromVal;
				if (pTo) pTo.textContent = toVal;

				var rows = Array.prototype.slice.call(document.querySelectorAll('.js-inv-item'));
				var subtotal = 0;
				var lineSummaries = [];
				var htmlRows = '';

				rows.forEach(function(r) {
					var desc = (r.querySelector('.js-idesc') ? r.querySelector('.js-idesc').value.trim() : '') || 'Item';
					var qty = Math.max(0, parseFloat(r.querySelector('.js-iqty') ? r.querySelector('.js-iqty').value : 0) || 0);
					var rate = Math.max(0, parseFloat(r.querySelector('.js-irate') ? r.querySelector('.js-irate').value : 0) || 0);
					var amt = qty * rate;
					subtotal += amt;
					lineSummaries.push('- ' + desc + ': ' + qty + ' x ' + fmt(rate, sym) + ' = ' + fmt(amt, sym));
					htmlRows +=
						'<tr>' +
						'<td>' + esc(desc) + '</td>' +
						'<td class="num">' + qty + '</td>' +
						'<td class="num">' + fmt(rate, sym) + '</td>' +
						'<td class="num">' + fmt(amt, sym) + '</td>' +
						'</tr>';
				});

				if (pRows) pRows.innerHTML = htmlRows;

				var discAmt = subtotal * (discPct / 100);
				var afterDisc = Math.max(0, subtotal - discAmt);
				var taxAmt = afterDisc * (taxPct / 100);
				var grandTotal = afterDisc + taxAmt;

				if (pSub) pSub.textContent = fmt(subtotal, sym);
				if (pDisc) pDisc.textContent = '-' + fmt(discAmt, sym);
				if (pTax) pTax.textContent = fmt(taxAmt, sym);
				if (pTotal) pTotal.textContent = fmt(grandTotal, sym);

				if (pTerms) {
					pTerms.textContent = termsVal;
					pTerms.style.display = termsVal ? '' : 'none';
				}

				var outLines = [
					docType + ' (' + docNum + ')' + (issueDate ? ' • ' + issueDate : ''),
					'From: ' + fromVal,
					'Bill To: ' + toVal,
					'',
					'Items:',
					lineSummaries.join('\n'),
					'',
					'Subtotal: ' + fmt(subtotal, sym),
					'Discount (' + discPct + '%): -' + fmt(discAmt, sym),
					'Tax (' + taxPct + '%): ' + fmt(taxAmt, sym),
					'Total: ' + fmt(grandTotal, sym)
				];
				if (termsVal) {
					outLines.push('', 'Notes: ' + termsVal);
				}
				summaryText = outLines.join('\n');
			}

			document.querySelectorAll('.js-inv-item').forEach(bindRow);
			[typeEl, numEl, dateEl, fromEl, toEl, discEl, taxEl, termsEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', renderInvoice);
			});
			if (currEl) currEl.addEventListener('change', renderInvoice);

			if (printBtn) {
				printBtn.addEventListener('click', function() {
					window.print();
				});
			}

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!summaryText) return;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Summary';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(summaryText).then(done).catch(function() {
							var ta = document.createElement('textarea');
							ta.value = summaryText;
							document.body.appendChild(ta);
							ta.select();
							try { document.execCommand('copy'); } catch (e) {}
							document.body.removeChild(ta);
							done();
						});
					} else {
						done();
					}
				});
			}

			renderInvoice();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();