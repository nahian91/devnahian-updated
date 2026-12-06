<?php
/**
 * Template Name: Tool - Professional CV / Resume Builder
 * Description: Client-side professional CV and resume builder with live A4 preview, addable experience/education/skill items, Print/PDF export, text copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_cvb_slug   = 'professional_cv_resume_builder';
$dnth_cvb_option = 'dnth_tool_usage_' . $dnth_cvb_slug;
$dnth_cvb_base   = 4620;

if ( false === get_option( $dnth_cvb_option ) ) {
	add_option( $dnth_cvb_option, $dnth_cvb_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_cvb_usage'] ) && '1' === $_POST['dnth_bump_cvb_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_cvb_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_cvb_option, $dnth_cvb_base );
		if ( $current < $dnth_cvb_base ) {
			$current = $dnth_cvb_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_cvb_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Professional CV / Resume Builder', 'devnahian' );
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
$server_cvb_count = max( $dnth_cvb_base, (int) get_option( $dnth_cvb_option, $dnth_cvb_base ) );
$cvb_usage_nonce  = wp_create_nonce( 'dnth_cvb_usage_nonce' );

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
				'Live CV/resume editor with contact details, summary, experience, education, and skills',
				'Add or remove work experience and education entries dynamically',
				'Print / Save as PDF layout and one-click plain-text resume copy',
				'Zero server upload browser-only CV builder',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How do I download my finished CV as a PDF?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Click Print / Save PDF above the preview sheet and choose Save as PDF in your browser print dialog.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I add multiple work experience or education entries?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Use the Add Experience or Add Education buttons in the editor to add extra roles or degrees, or remove any block you do not need.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How should I format work experience highlights inside each role?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Enter one achievement or responsibility per line under Highlights; each non-empty line renders as a clean bullet point on your CV.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my personal details, contact info, or CV text stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All CV editing and preview rendering run locally inside your browser; only an anonymous usage counter increments when you export or copy.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom web tools or WordPress portfolio development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, personal portfolio websites, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-cvb-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-cvb-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-cvb-card {
				padding: 18px;
			}
		}
		.dnth-cvb-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-cvb-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-cvb-pill {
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
		.dnth-cvb-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-cvb-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-cvb-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-cvb-grid {
			display: grid;
			grid-template-columns: 1fr 1.18fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 1020px) {
			.dnth-cvb-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-cvb-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-cvb-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cvb-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}
		@media (max-width: 560px) {
			.dnth-cvb-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-cvb-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 12px;
		}
		.dnth-cvb-field label {
			font-size: 11.8px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cvb-input,
		.dnth-cvb-textarea {
			width: 100%;
			border-radius: 8px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 12.8px;
			font-weight: 600;
		}
		.dnth-cvb-input {
			height: 35px;
			padding: 0 10px;
		}
		.dnth-cvb-textarea {
			min-height: 76px;
			padding: 9px 10px;
			line-height: 1.5;
			resize: vertical;
			font-family: inherit;
		}
		.dnth-cvb-input:focus,
		.dnth-cvb-textarea:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-cvb-subsec {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px;
			display: flex;
			flex-direction: column;
			gap: 10px;
		}
		.dnth-cvb-subhead {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
		}
		.dnth-cvb-subhead h3 {
			margin: 0;
			font-size: 0.92rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cvb-small-btn {
			padding: 5px 10px;
			border-radius: 8px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 11.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-cvb-small-btn:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-cvb-small-btn.is-rem:hover {
			border-color: #dc2626;
			color: #dc2626;
		}
		.dnth-cvb-entry {
			border: 1px solid #e2e8f0;
			background: #f8fafc;
			border-radius: 11px;
			padding: 11px;
			display: flex;
			flex-direction: column;
			gap: 8px;
		}

		/* Actions & CV Sheet */
		.dnth-cvb-actions {
			display: flex;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-cvb-btn-dark {
			padding: 9px 16px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-cvb-btn-dark:hover {
			background: #0284c7;
		}
		.dnth-cvb-btn-light {
			padding: 9px 16px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-cvb-btn-light:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-cvb-btn-light.is-copied {
			background: #15803d;
			border-color: #15803d;
			color: #ffffff;
		}
		.dnth-cvb-sheet {
			background: #ffffff;
			border: 1px solid #cbd5e1;
			border-radius: 14px;
			padding: 26px 28px;
			display: flex;
			flex-direction: column;
			gap: 16px;
		}
		@media (max-width: 600px) {
			.dnth-cvb-sheet {
				padding: 18px;
			}
		}
		.dnth-cvb-cv-head {
			border-bottom: 2px solid #0f172a;
			padding-bottom: 12px;
		}
		.dnth-cvb-cv-name {
			margin: 0;
			font-size: 1.55rem;
			font-weight: 900;
			color: #0f172a;
			letter-spacing: -0.01em;
		}
		.dnth-cvb-cv-role {
			margin: 3px 0 6px;
			font-size: 0.98rem;
			font-weight: 700;
			color: #0369a1;
		}
		.dnth-cvb-cv-contact {
			font-size: 12.2px;
			color: #475569;
			line-height: 1.5;
		}
		.dnth-cvb-cv-sec-title {
			margin: 0 0 6px;
			font-size: 0.82rem;
			font-weight: 900;
			text-transform: uppercase;
			letter-spacing: 0.06em;
			color: #0f172a;
			border-bottom: 1px solid #e2e8f0;
			padding-bottom: 4px;
		}
		.dnth-cvb-cv-p {
			margin: 0;
			font-size: 13px;
			line-height: 1.62;
			color: #334155;
		}
		.dnth-cvb-cv-item {
			margin-bottom: 10px;
		}
		.dnth-cvb-cv-item:last-child {
			margin-bottom: 0;
		}
		.dnth-cvb-cv-item-top {
			display: flex;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cvb-cv-item-sub {
			font-size: 12.2px;
			font-weight: 600;
			color: #475569;
		}
		.dnth-cvb-cv-ul {
			margin: 5px 0 0;
			padding-left: 18px;
			font-size: 12.6px;
			line-height: 1.55;
			color: #334155;
		}
		.dnth-cvb-cv-ul li + li {
			margin-top: 3px;
		}
		.dnth-cvb-skills-tags {
			display: flex;
			flex-wrap: wrap;
			gap: 6px;
		}
		.dnth-cvb-skill-tag {
			padding: 4px 10px;
			border-radius: 999px;
			background: #f1f5f9;
			color: #0f172a;
			font-size: 12px;
			font-weight: 700;
		}

		@media print {
			.dnth-projects-hero,
			.dnth-cvb-topbar,
			.dnth-cvb-panel:first-child,
			.dnth-cvb-actions,
			.dnth-cvb-seo,
			header,
			footer {
				display: none !important;
			}
			.dnth-cvb-wrap {
				padding: 0;
				background: #ffffff;
			}
			.dnth-cvb-card,
			.dnth-cvb-panel,
			.dnth-cvb-sheet {
				border: none;
				box-shadow: none;
				padding: 0;
				background: #ffffff;
			}
		}

		/* SEO & FAQ */
		.dnth-cvb-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-cvb-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-cvb-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-cvb-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cvb-seo-card p,
		.dnth-cvb-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-cvb-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-cvb-seo-card ol,
		.dnth-cvb-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-cvb-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-cvfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-cvfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-cvfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-cvfaq-item summary {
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
		.dnth-cvfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-cvfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-cvfaq-q-icon {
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
		.dnth-cvfaq-item[open] .dnth-cvfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-cvfaq-chevron {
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
		.dnth-cvfaq-item[open] .dnth-cvfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-cvfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-cvfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-cvfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-cvfaq-cta-box {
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
		.dnth-cvfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-cvfaq-cta-btn {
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
		.dnth-cvfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Build a clean, structured CV or resume with live preview, print-to-PDF support, and one-click copy locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-cvb-wrap">
		<div class="dnth-container">
			<div class="dnth-cvb-card">
				<div class="dnth-cvb-topbar">
					<div class="dnth-cvb-pills">
						<span class="dnth-cvb-pill"><?php esc_html_e( 'CV & Resume Builder', 'devnahian' ); ?></span>
						<span class="dnth-cvb-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-cvb-pill is-green" title="<?php esc_attr_e( 'Total CVs exported or copied', 'devnahian' ); ?>">
							<span class="dnth-cvb-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-cvb-usage-num"><?php echo esc_html( number_format_i18n( $server_cvb_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-cvb-note"><?php esc_html_e( 'Live preview • Print / Save PDF or copy text', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-cvb-grid">
					<div class="dnth-cvb-panel">
						<h2><?php esc_html_e( 'Edit CV Details', 'devnahian' ); ?></h2>

						<div class="dnth-cvb-row-2">
							<div class="dnth-cvb-field">
								<label for="dnth-v-name"><?php esc_html_e( 'Full Name', 'devnahian' ); ?></label>
								<input type="text" id="dnth-v-name" class="dnth-cvb-input" value="Nahian Rahman" />
							</div>
							<div class="dnth-cvb-field">
								<label for="dnth-v-role"><?php esc_html_e( 'Target Role / Headline', 'devnahian' ); ?></label>
								<input type="text" id="dnth-v-role" class="dnth-cvb-input" value="WordPress & Frontend Developer" />
							</div>
						</div>

						<div class="dnth-cvb-row-2">
							<div class="dnth-cvb-field">
								<label for="dnth-v-email"><?php esc_html_e( 'Email & Phone', 'devnahian' ); ?></label>
								<input type="text" id="dnth-v-email" class="dnth-cvb-input" value="nahian@example.com • +880 1700-000000" />
							</div>
							<div class="dnth-cvb-field">
								<label for="dnth-v-loc"><?php esc_html_e( 'Location & Portfolio', 'devnahian' ); ?></label>
								<input type="text" id="dnth-v-loc" class="dnth-cvb-input" value="Sylhet, Bangladesh • devnahian.com" />
							</div>
						</div>

						<div class="dnth-cvb-field">
							<label for="dnth-v-summary"><?php esc_html_e( 'Professional Summary', 'devnahian' ); ?></label>
							<textarea id="dnth-v-summary" class="dnth-cvb-textarea" aria-label="<?php esc_attr_e( 'Professional summary', 'devnahian' ); ?>">Frontend and WordPress developer focused on fast, accessible websites, custom page templates, and clean user interfaces for growing businesses.</textarea>
						</div>

						<!-- Experience -->
						<div class="dnth-cvb-subsec">
							<div class="dnth-cvb-subhead">
								<h3><?php esc_html_e( 'Work Experience', 'devnahian' ); ?></h3>
								<button type="button" class="dnth-cvb-small-btn" id="dnth-v-add-exp">+ Add Role</button>
							</div>
							<div id="dnth-v-exp-list">
								<div class="dnth-cvb-entry js-exp-entry">
									<div class="dnth-cvb-row-2">
										<input type="text" class="dnth-cvb-input js-exp-role" value="Senior WordPress & UI Developer" aria-label="Job title" />
										<input type="text" class="dnth-cvb-input js-exp-period" value="2023 – Present" aria-label="Dates" />
									</div>
									<input type="text" class="dnth-cvb-input js-exp-org" value="Independent Studio / Client Projects" aria-label="Company or organization" />
									<textarea class="dnth-cvb-textarea js-exp-bullets" aria-label="Role highlights one per line"><?php echo esc_textarea( "Built custom WordPress page templates and responsive landing pages\nImproved frontend loading speed and mobile layout consistency across client sites" ); ?></textarea>
								</div>
							</div>
						</div>

						<!-- Education -->
						<div class="dnth-cvb-subsec">
							<div class="dnth-cvb-subhead">
								<h3><?php esc_html_e( 'Education', 'devnahian' ); ?></h3>
								<button type="button" class="dnth-cvb-small-btn" id="dnth-v-add-edu">+ Add Education</button>
							</div>
							<div id="dnth-v-edu-list">
								<div class="dnth-cvb-entry js-edu-entry">
									<div class="dnth-cvb-row-2">
										<input type="text" class="dnth-cvb-input js-edu-deg" value="B.Sc. in Computer Science & Engineering" aria-label="Degree" />
										<input type="text" class="dnth-cvb-input js-edu-yr" value="2019 – 2023" aria-label="Year" />
									</div>
									<input type="text" class="dnth-cvb-input js-edu-inst" value="Sylhet Engineering & Technology University" aria-label="Institution" />
								</div>
							</div>
						</div>

						<div class="dnth-cvb-field">
							<label for="dnth-v-skills"><?php esc_html_e( 'Skills (Comma Separated)', 'devnahian' ); ?></label>
							<input type="text" id="dnth-v-skills" class="dnth-cvb-input" value="WordPress, PHP, HTML5, CSS3, JavaScript, Responsive UI, WooCommerce, Performance Tuning" />
						</div>
					</div>

					<div class="dnth-cvb-panel">
						<div class="dnth-cvb-actions">
							<button type="button" class="dnth-cvb-btn-dark" id="dnth-v-print-btn"><?php esc_html_e( 'Print / Save PDF', 'devnahian' ); ?></button>
							<button type="button" class="dnth-cvb-btn-light" id="dnth-v-copy-btn">
								<span id="dnth-v-copy-label"><?php esc_html_e( 'Copy Plain-Text CV', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-cvb-sheet" id="dnth-v-sheet">
							<div class="dnth-cvb-cv-head">
								<h2 class="dnth-cvb-cv-name" id="dnth-v-p-name"></h2>
								<div class="dnth-cvb-cv-role" id="dnth-v-p-role"></div>
								<div class="dnth-cvb-cv-contact" id="dnth-v-p-contact"></div>
							</div>

							<div>
								<h3 class="dnth-cvb-cv-sec-title"><?php esc_html_e( 'Summary', 'devnahian' ); ?></h3>
								<p class="dnth-cvb-cv-p" id="dnth-v-p-summary"></p>
							</div>

							<div>
								<h3 class="dnth-cvb-cv-sec-title"><?php esc_html_e( 'Experience', 'devnahian' ); ?></h3>
								<div id="dnth-v-p-exp"></div>
							</div>

							<div>
								<h3 class="dnth-cvb-cv-sec-title"><?php esc_html_e( 'Education', 'devnahian' ); ?></h3>
								<div id="dnth-v-p-edu"></div>
							</div>

							<div>
								<h3 class="dnth-cvb-cv-sec-title"><?php esc_html_e( 'Skills', 'devnahian' ); ?></h3>
								<div class="dnth-cvb-skills-tags" id="dnth-v-p-skills"></div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-cvb-seo">
				<div class="dnth-cvb-seo-grid">
					<div class="dnth-cvb-seo-card">
						<h2><?php esc_html_e( 'How to Build & Export Your CV', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Fill in Header, Summary & Skills:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Add your name, target role, contact details, summary, and comma-separated skills.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Add Experience & Education:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter roles, dates, organizations, and bullet highlights—one highlight per line.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Save as PDF or Copy Text:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Print / Save PDF to save a PDF or Copy Plain-Text CV for job portals.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-cvb-seo-card">
						<h2><?php esc_html_e( 'Clean CV Writing Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Tailor Role & Summary to the Job:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Highlight the skills and experience most relevant to the position you are applying for.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Bullets Specific & Scannable:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Start highlight lines with clear actions and keep each point concise.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Page Breaks Before Saving PDF:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Preview your CV before saving so spacing and headings look balanced.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-cvb-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-cvfaq-list" id="dnth-cvb-faq">
						<details class="dnth-cvfaq-item" open>
							<summary>
								<span class="dnth-cvfaq-q-left">
									<span class="dnth-cvfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I download my finished CV as a PDF?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cvfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cvfaq-answer">
								<p><?php esc_html_e( 'Click Print / Save PDF above the preview sheet and select Save as PDF in the print dialog.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cvfaq-item">
							<summary>
								<span class="dnth-cvfaq-q-left">
									<span class="dnth-cvfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I add multiple work experience or education entries?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cvfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cvfaq-answer">
								<p><?php esc_html_e( 'Yes. Click + Add Role or + Add Education to add extra entries anytime.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cvfaq-item">
							<summary>
								<span class="dnth-cvfaq-q-left">
									<span class="dnth-cvfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'How should I format work experience highlights inside each role?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cvfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cvfaq-answer">
								<p><?php esc_html_e( 'Write one highlight per line in the Highlights box and each non-empty line becomes a bullet point.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cvfaq-item">
							<summary>
								<span class="dnth-cvfaq-q-left">
									<span class="dnth-cvfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my personal details, contact info, or CV text stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cvfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cvfaq-answer">
								<p><?php esc_html_e( 'No. All CV editing and preview rendering run locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-cvfaq-item">
							<summary>
								<span class="dnth-cvfaq-q-left">
									<span class="dnth-cvfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom web tools or WordPress portfolio development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-cvfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-cvfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, personal portfolio websites, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-cvfaq-cta-box">
									<span class="dnth-cvfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress portfolio development?', 'devnahian' ); ?></span>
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
			var nameEl = document.getElementById('dnth-v-name');
			var roleEl = document.getElementById('dnth-v-role');
			var emailEl = document.getElementById('dnth-v-email');
			var locEl = document.getElementById('dnth-v-loc');
			var sumEl = document.getElementById('dnth-v-summary');
			var skillsEl = document.getElementById('dnth-v-skills');

			var expListEl = document.getElementById('dnth-v-exp-list');
			var addExpBtn = document.getElementById('dnth-v-add-exp');
			var eduListEl = document.getElementById('dnth-v-edu-list');
			var addEduBtn = document.getElementById('dnth-v-add-edu');

			var pName = document.getElementById('dnth-v-p-name');
			var pRole = document.getElementById('dnth-v-p-role');
			var pContact = document.getElementById('dnth-v-p-contact');
			var pSummary = document.getElementById('dnth-v-p-summary');
			var pExp = document.getElementById('dnth-v-p-exp');
			var pEdu = document.getElementById('dnth-v-p-edu');
			var pSkills = document.getElementById('dnth-v-p-skills');

			var printBtn = document.getElementById('dnth-v-print-btn');
			var copyBtn = document.getElementById('dnth-v-copy-btn');
			var copyLabel = document.getElementById('dnth-v-copy-label');
			var usageNumEl = document.getElementById('dnth-cvb-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-cvb-faq details.dnth-cvfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $cvb_usage_nonce ); ?>;
			var plainCvText = '';

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_cvb_usage', '1');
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

			function bindEntryListeners(container) {
				container.querySelectorAll('input, textarea').forEach(function(inp) {
					inp.addEventListener('input', renderCv);
				});
			}

			if (addExpBtn && expListEl) {
				addExpBtn.addEventListener('click', function() {
					var div = document.createElement('div');
					div.className = 'dnth-cvb-entry js-exp-entry';
					div.innerHTML =
						'<div class="dnth-cvb-row-2">' +
						'<input type="text" class="dnth-cvb-input js-exp-role" placeholder="Role / Title" />' +
						'<input type="text" class="dnth-cvb-input js-exp-period" placeholder="Dates" />' +
						'</div>' +
						'<input type="text" class="dnth-cvb-input js-exp-org" placeholder="Company / Organization" />' +
						'<textarea class="dnth-cvb-textarea js-exp-bullets" placeholder="Highlights (one per line)"></textarea>';
					expListEl.appendChild(div);
					bindEntryListeners(div);
					renderCv();
				});
			}

			if (addEduBtn && eduListEl) {
				addEduBtn.addEventListener('click', function() {
					var div = document.createElement('div');
					div.className = 'dnth-cvb-entry js-edu-entry';
					div.innerHTML =
						'<div class="dnth-cvb-row-2">' +
						'<input type="text" class="dnth-cvb-input js-edu-deg" placeholder="Degree / Qualification" />' +
						'<input type="text" class="dnth-cvb-input js-edu-yr" placeholder="Year" />' +
						'</div>' +
						'<input type="text" class="dnth-cvb-input js-edu-inst" placeholder="Institution" />';
					eduListEl.appendChild(div);
					bindEntryListeners(div);
					renderCv();
				});
			}

			function renderCv() {
				var fullName = (nameEl ? nameEl.value.trim() : '') || 'Your Name';
				var roleTitle = (roleEl ? roleEl.value.trim() : '') || 'Professional Title';
				var contactLine = [
					emailEl ? emailEl.value.trim() : '',
					locEl ? locEl.value.trim() : ''
				].filter(Boolean).join(' • ');
				var summary = (sumEl ? sumEl.value.trim() : '');
				var skillsArr = (skillsEl ? skillsEl.value : '')
					.split(',')
					.map(function(s) { return s.trim(); })
					.filter(Boolean);

				if (pName) pName.textContent = fullName;
				if (pRole) pRole.textContent = roleTitle;
				if (pContact) pContact.textContent = contactLine;
				if (pSummary) pSummary.textContent = summary;

				var expHtml = '';
				var textBlocks = [
					fullName.toUpperCase(),
					roleTitle,
					contactLine,
					'',
					'SUMMARY',
					summary,
					'',
					'EXPERIENCE'
				];

				document.querySelectorAll('.js-exp-entry').forEach(function(item) {
					var r = (item.querySelector('.js-exp-role') ? item.querySelector('.js-exp-role').value.trim() : '');
					var per = (item.querySelector('.js-exp-period') ? item.querySelector('.js-exp-period').value.trim() : '');
					var org = (item.querySelector('.js-exp-org') ? item.querySelector('.js-exp-org').value.trim() : '');
					var bLines = (item.querySelector('.js-exp-bullets') ? item.querySelector('.js-exp-bullets').value : '')
						.split(/\r?\n/)
						.map(function(l) { return l.trim().replace(/^[-*•]+\s*/, ''); })
						.filter(Boolean);

					if (!r && !org && !bLines.length) return;

					var lis = bLines.map(function(b) { return '<li>' + esc(b) + '</li>'; }).join('');
					expHtml +=
						'<div class="dnth-cvb-cv-item">' +
						'<div class="dnth-cvb-cv-item-top"><span>' + esc(r || 'Role') + '</span><span>' + esc(per) + '</span></div>' +
						(org ? '<div class="dnth-cvb-cv-item-sub">' + esc(org) + '</div>' : '') +
						(lis ? '<ul class="dnth-cvb-cv-ul">' + lis + '</ul>' : '') +
						'</div>';

					textBlocks.push((r || 'Role') + (per ? ' (' + per + ')' : '') + (org ? ' — ' + org : ''));
					bLines.forEach(function(b) { textBlocks.push('  • ' + b); });
				});
				if (pExp) pExp.innerHTML = expHtml;

				var eduHtml = '';
				textBlocks.push('', 'EDUCATION');
				document.querySelectorAll('.js-edu-entry').forEach(function(item) {
					var deg = (item.querySelector('.js-edu-deg') ? item.querySelector('.js-edu-deg').value.trim() : '');
					var yr = (item.querySelector('.js-edu-yr') ? item.querySelector('.js-edu-yr').value.trim() : '');
					var inst = (item.querySelector('.js-edu-inst') ? item.querySelector('.js-edu-inst').value.trim() : '');

					if (!deg && !inst) return;
					eduHtml +=
						'<div class="dnth-cvb-cv-item">' +
						'<div class="dnth-cvb-cv-item-top"><span>' + esc(deg || 'Degree') + '</span><span>' + esc(yr) + '</span></div>' +
						(inst ? '<div class="dnth-cvb-cv-item-sub">' + esc(inst) + '</div>' : '') +
						'</div>';
					textBlocks.push((deg || 'Degree') + (yr ? ' (' + yr + ')' : '') + (inst ? ' — ' + inst : ''));
				});
				if (pEdu) pEdu.innerHTML = eduHtml;

				if (pSkills) {
					pSkills.innerHTML = skillsArr.map(function(sk) {
						return '<span class="dnth-cvb-skill-tag">' + esc(sk) + '</span>';
					}).join('');
				}
				textBlocks.push('', 'SKILLS', skillsArr.join(', '));

				plainCvText = textBlocks.join('\n').replace(/\n{3,}/g, '\n\n');
			}

			[nameEl, roleEl, emailEl, locEl, sumEl, skillsEl].forEach(function(el) {
				if (el) el.addEventListener('input', renderCv);
			});
			document.querySelectorAll('.js-exp-entry, .js-edu-entry').forEach(bindEntryListeners);

			if (printBtn) {
				printBtn.addEventListener('click', function() {
					bumpUsage();
					window.print();
				});
			}

			if (copyBtn) {
				copyBtn.addEventListener('click', function() {
					if (!plainCvText) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Plain-Text CV';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(plainCvText).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			renderCv();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();