<?php
/**
 * Template Name: Tool - Regex Tester & Common SEO/Dev Pattern Library
 * Description: Client-side regular expression tester with live match, highlight preview, and capture group breakdown, common SEO, URL, slug, and developer regex presets, one-click copy, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Regex Tester & Common SEO/Dev Pattern Library', 'devnahian' );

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
				'Real-time JavaScript regular expression tester with flag controls',
				'Curated SEO, URL slug, email, and hex color pattern library',
				'Detailed match index, inline highlight preview, and capture group inspector',
				'One-click pattern copy with zero server upload',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'What do regex flags like g, i, and m do in this tester?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'The g flag finds all matches rather than stopping at the first, i makes matching case-insensitive, and m allows ^ and $ to match line starts and ends.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I use these patterns directly in Search Console or code?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'You can use them as starting points, though some engines such as RE2 in Google Search Console or PCRE in PHP/Apache have subtle syntax differences from JavaScript.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why test regular expressions on sample edge cases first?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Testing against valid inputs, empty strings, and near-miss cases helps prevent overly broad matches or unintended exclusions.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is my test text sent to or stored on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All pattern matching and inspection run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom validation rules or developer utilities?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom data validation, technical SEO filtering, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-rgx-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(124, 58, 237, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-rgx-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-rgx-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-rgx-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-rgx-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-rgx-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-rgx-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f5f3ff;
			border: 1px solid #ddd6fe;
			color: #5b21b6;
			line-height: 1.2;
		}
		.dnth-rgx-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-rgx-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Presets Bar */
		.dnth-rgx-presets {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 14px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) {
			.dnth-rgx-presets {
				padding: 12px;
				border-radius: 14px;
			}
		}
		.dnth-rgx-plabel {
			font-size: 11.5px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.04em;
			color: #64748b;
			margin-right: 2px;
		}
		.dnth-rgx-preset-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 7px 13px;
			min-height: 36px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-rgx-preset-btn:hover,
		.dnth-rgx-preset-btn:focus-visible {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-rgx-preset-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Grid */
		.dnth-rgx-grid {
			display: grid;
			grid-template-columns: 1.12fr 0.98fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-rgx-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-rgx-panel {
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
			.dnth-rgx-panel {
				padding: 15px;
				border-radius: 16px;
				gap: 12px;
			}
		}
		.dnth-rgx-field {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 13px 14px;
			min-width: 0;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-rgx-field label {
			display: block;
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
			margin-bottom: 7px;
		}
		.dnth-rgx-expr-row {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			align-items: center;
			min-width: 0;
		}
		.dnth-rgx-input,
		.dnth-rgx-flags {
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			padding: 0 12px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 13px;
			font-weight: 700;
		}
		.dnth-rgx-input {
			flex: 1 1 180px;
		}
		.dnth-rgx-flags {
			width: 78px;
			text-align: center;
		}
		.dnth-rgx-input:focus,
		.dnth-rgx-flags:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-rgx-copy-btn {
			height: 40px;
			padding: 0 15px;
			border-radius: 10px;
			border: none;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			box-shadow: 0 4px 12px rgba(2, 132, 199, 0.2);
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) {
			.dnth-rgx-copy-btn {
				width: 100%;
			}
		}
		.dnth-rgx-copy-btn:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
		}
		.dnth-rgx-copy-btn.is-copied {
			background: #15803d;
		}
		.dnth-rgx-flag-chips {
			display: flex;
			gap: 6px;
			flex-wrap: wrap;
			margin-top: 9px;
		}
		.dnth-rgx-fchip {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #475569;
			padding: 4px 10px;
			min-height: 30px;
			border-radius: 8px;
			font-size: 11.5px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			cursor: pointer;
		}
		.dnth-rgx-fchip.is-on {
			background: #e0f2fe;
			border-color: #38bdf8;
			color: #0369a1;
		}
		.dnth-rgx-textarea {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 175px;
			padding: 13px;
			border-radius: 13px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.62;
			resize: vertical;
		}
		@media (max-width: 640px) {
			.dnth-rgx-textarea {
				min-height: 145px;
				font-size: 12px;
			}
		}
		.dnth-rgx-textarea:focus {
			outline: none;
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}
		.dnth-rgx-highlight {
			background: #ffffff;
			border: 1px solid #cbd5e1;
			border-radius: 12px;
			padding: 11px 13px;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.65;
			color: #1e293b;
			white-space: pre-wrap;
			word-break: break-word;
			max-height: 145px;
			overflow: auto;
		}
		.dnth-rgx-highlight mark {
			background: #bae6fd;
			color: #0c4a6e;
			border-radius: 4px;
			padding: 1px 3px;
			font-weight: 800;
		}
		.dnth-rgx-err {
			margin: 6px 0 0;
			font-size: 12.5px;
			font-weight: 700;
			color: #dc2626;
			min-height: 18px;
		}

		/* Results Box */
		.dnth-rgx-res-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-rgx-res-head h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-rgx-badge {
			padding: 4px 11px;
			border-radius: 999px;
			background: #dcfce7;
			color: #15803d;
			font-size: 12px;
			font-weight: 800;
		}
		.dnth-rgx-matches {
			display: flex;
			flex-direction: column;
			gap: 8px;
			max-height: 390px;
			overflow: auto;
			min-width: 0;
		}
		.dnth-rgx-match-item {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 13px;
			padding: 11px 13px;
			font-size: 12.5px;
		}
		.dnth-rgx-match-val {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-weight: 800;
			color: #0369a1;
			word-break: break-all;
		}
		.dnth-rgx-match-meta {
			font-size: 11.5px;
			color: #64748b;
			margin-top: 3px;
		}
		.dnth-rgx-groups {
			margin-top: 5px;
			display: flex;
			flex-wrap: wrap;
			gap: 5px;
		}
		.dnth-rgx-gchip {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11px;
			background: #f1f5f9;
			color: #334155;
			border-radius: 6px;
			padding: 2px 7px;
			font-weight: 700;
		}

		/* SEO & FAQ */
		.dnth-rgx-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-rgx-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-rgx-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-rgx-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-rgx-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-rgx-seo-card p,
		.dnth-rgx-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-rgx-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-rgx-seo-card ol,
		.dnth-rgx-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-rgx-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-rfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-rfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-rfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-rfaq-item summary {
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
			.dnth-rfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-rfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-rfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-rfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #f5f3ff;
			color: #5b21b6;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-rfaq-item[open] .dnth-rfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-rfaq-chevron {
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
		.dnth-rfaq-item[open] .dnth-rfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-rfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-rfaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-rfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-rfaq-cta-box {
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
		.dnth-rfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-rfaq-cta-btn {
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
		.dnth-rfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Test regular expressions live, inspect matches and capture groups, and start from ready-made SEO, URL, and developer patterns.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-rgx-wrap">
		<div class="dnth-container">
			<div class="dnth-rgx-card">
				<div class="dnth-rgx-topbar">
					<div class="dnth-rgx-pills">
						<span class="dnth-rgx-pill"><?php esc_html_e( 'Regex & Pattern Studio Pro', 'devnahian' ); ?></span>
						<span class="dnth-rgx-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-rgx-note"><?php esc_html_e( 'Instant match, highlight & capture group inspector', 'devnahian' ); ?></span>
				</div>

				<!-- Pattern Presets -->
				<div class="dnth-rgx-presets" role="group" aria-label="<?php esc_attr_e( 'Common regex presets', 'devnahian' ); ?>">
					<span class="dnth-rgx-plabel"><?php esc_html_e( 'Presets:', 'devnahian' ); ?></span>
					<button type="button" class="dnth-rgx-preset-btn is-active" data-preset="slug">URL Slug</button>
					<button type="button" class="dnth-rgx-preset-btn" data-preset="url">HTTPS URLs</button>
					<button type="button" class="dnth-rgx-preset-btn" data-preset="email">Emails</button>
					<button type="button" class="dnth-rgx-preset-btn" data-preset="hex">Hex Colors</button>
					<button type="button" class="dnth-rgx-preset-btn" data-preset="question">Question Queries</button>
				</div>

				<!-- Workspace -->
				<div class="dnth-rgx-grid">
					<div class="dnth-rgx-panel">
						<div class="dnth-rgx-field">
							<label for="dnth-r-pattern"><?php esc_html_e( 'Pattern & Flags', 'devnahian' ); ?></label>
							<div class="dnth-rgx-expr-row">
								<input type="text" id="dnth-r-pattern" class="dnth-rgx-input" value="^[a-z0-9]+(?:-[a-z0-9]+)*$" />
								<input type="text" id="dnth-r-flags" class="dnth-rgx-flags" value="gm" aria-label="<?php esc_attr_e( 'Regex flags', 'devnahian' ); ?>" />
								<button type="button" class="dnth-rgx-copy-btn" id="dnth-r-copy-btn">
									<span id="dnth-r-copy-label"><?php esc_html_e( 'Copy Pattern', 'devnahian' ); ?></span>
								</button>
							</div>
							<div class="dnth-rgx-flag-chips" role="group" aria-label="<?php esc_attr_e( 'Quick flag toggles', 'devnahian' ); ?>">
								<button type="button" class="dnth-rgx-fchip is-on" data-flag="g">g (global)</button>
								<button type="button" class="dnth-rgx-fchip" data-flag="i">i (insensitive)</button>
								<button type="button" class="dnth-rgx-fchip is-on" data-flag="m">m (multiline)</button>
							</div>
							<p class="dnth-rgx-err" id="dnth-r-err" role="alert"></p>
						</div>

						<div class="dnth-rgx-field">
							<label for="dnth-r-test-str"><?php esc_html_e( 'Test String', 'devnahian' ); ?></label>
							<textarea id="dnth-r-test-str" class="dnth-rgx-textarea" aria-label="<?php esc_attr_e( 'Test string for regex', 'devnahian' ); ?>"><?php echo esc_textarea( "clean-wordpress-slug\nNot_A_Slug!\nhttps://example.com/free-tools/\nteam@example.com\n#0284c7" ); ?></textarea>
						</div>

						<div class="dnth-rgx-field">
							<label><?php esc_html_e( 'Highlighted Match Preview', 'devnahian' ); ?></label>
							<div class="dnth-rgx-highlight" id="dnth-r-highlight"></div>
						</div>
					</div>

					<div class="dnth-rgx-panel">
						<div class="dnth-rgx-res-head">
							<h2><?php esc_html_e( 'Matched Results', 'devnahian' ); ?></h2>
							<span class="dnth-rgx-badge" id="dnth-r-match-cnt">0 matches</span>
						</div>

						<div class="dnth-rgx-matches" id="dnth-r-matches"></div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-rgx-seo">
				<div class="dnth-rgx-seo-grid">
					<div class="dnth-rgx-seo-card">
						<h2><?php esc_html_e( 'How to Test & Refine Regular Expressions', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Start With a Preset or Custom Pattern:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pick a common pattern or enter your own expression and flags (such as g, i, or m).', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Paste Realistic Test Cases:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Include both strings that should match and tricky edge cases that should not.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Inspect Matches & Copy Pattern:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check matched substrings, capture groups, and character positions, then copy the expression.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-rgx-seo-card">
						<h2><?php esc_html_e( 'Tips for Writing Maintainable Regex', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Patterns Focused:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Overly complex expressions are hard to debug later; break tricky parsing into clear steps when appropriate.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Escape Literal Dots & Slashes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'An unescaped dot matches any character, so escape periods when matching domains or file extensions.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Edge Cases Before Shipping:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Verify empty strings, hyphens, subdomains, and mixed casing.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-rgx-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-rfaq-list" id="dnth-rgx-faq">
						<details class="dnth-rfaq-item" open>
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'What do regex flags like g, i, and m do in this tester?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'The g flag finds all matches, i ignores case differences, and m lets ^ and $ match line boundaries.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I use these patterns directly in Search Console or code?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'You can use them as starting points, though some engines such as RE2 or PCRE have syntax differences from JavaScript.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
									</span>
									<span><?php esc_html_e( 'Why test regular expressions on sample edge cases first?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'Testing against both valid and invalid examples helps catch unintended matches before deploying.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my test text sent to or stored on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'No. Pattern matching runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom validation rules or developer utilities?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom data validation, technical SEO filtering, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-rfaq-cta-box">
									<span class="dnth-rfaq-cta-text"><?php esc_html_e( 'Need custom validation rules or WordPress engineering?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-rfaq-cta-btn">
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
			var patternEl = document.getElementById('dnth-r-pattern');
			var flagsEl = document.getElementById('dnth-r-flags');
			var flagChips = document.querySelectorAll('.dnth-rgx-fchip');
			var testEl = document.getElementById('dnth-r-test-str');
			var highlightEl = document.getElementById('dnth-r-highlight');
			var errEl = document.getElementById('dnth-r-err');
			var matchesEl = document.getElementById('dnth-r-matches');
			var matchCntEl = document.getElementById('dnth-r-match-cnt');
			var copyBtn = document.getElementById('dnth-r-copy-btn');
			var copyLabel = document.getElementById('dnth-r-copy-label');
			var presetBtns = document.querySelectorAll('.dnth-rgx-preset-btn');
			var faqDetails = document.querySelectorAll('#dnth-rgx-faq details.dnth-rfaq-item');

			var presets = {
				slug: { pattern: '^[a-z0-9]+(?:-[a-z0-9]+)*$', flags: 'gm' },
				url: { pattern: 'https?:\\/\\/[^\\s]+', flags: 'gi' },
				email: { pattern: '([A-Za-z0-9._%+-]+)@([A-Za-z0-9.-]+\\.[A-Za-z]{2,})', flags: 'g' },
				hex: { pattern: '#(?:[0-9a-fA-F]{3}){1,2}\\b', flags: 'g' },
				question: { pattern: '\\b(how|what|why|when|where|which|who)\\b[^?]*\\?', flags: 'gi' }
			};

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

			function syncFlagChips(flagsStr) {
				flagChips.forEach(function(chip) {
					var f = chip.getAttribute('data-flag') || '';
					if (f && flagsStr.indexOf(f) !== -1) chip.classList.add('is-on');
					else chip.classList.remove('is-on');
				});
			}

			function renderHighlightedText(text, found) {
				if (!highlightEl) return;
				if (!found.length) {
					highlightEl.textContent = text;
					return;
				}
				var parts = [];
				var lastIdx = 0;
				found.forEach(function(item) {
					if (item.value.length === 0 || item.index < lastIdx) return;
					parts.push(esc(text.slice(lastIdx, item.index)));
					parts.push('<mark>' + esc(item.value) + '</mark>');
					lastIdx = item.index + item.value.length;
				});
				parts.push(esc(text.slice(lastIdx)));
				highlightEl.innerHTML = parts.join('');
			}

			function runRegex() {
				if (!patternEl || !flagsEl || !testEl || !matchesEl) return;
				if (errEl) errEl.textContent = '';

				var pat = patternEl.value;
				var rawFlags = flagsEl.value.replace(/[^gimsuyd]/g, '');
				syncFlagChips(rawFlags);

				var text = testEl.value;
				if (!pat) {
					if (matchCntEl) matchCntEl.textContent = '0 matches';
					if (highlightEl) highlightEl.textContent = text;
					matchesEl.innerHTML = '<div class="dnth-rgx-match-item"><div class="dnth-rgx-match-meta">Enter a pattern above to see matches.</div></div>';
					return;
				}

				var re;
				try {
					re = new RegExp(pat, rawFlags);
				} catch (err) {
					if (errEl) errEl.textContent = err.message;
					if (matchCntEl) matchCntEl.textContent = 'Invalid';
					if (highlightEl) highlightEl.textContent = text;
					matchesEl.innerHTML = '';
					return;
				}

				var found = [];

				if (re.global || re.sticky) {
					var m;
					var guard = 0;
					while ((m = re.exec(text)) !== null && guard < 200) {
						found.push({ value: m[0], index: m.index, groups: m.slice(1) });
						if (m[0].length === 0) re.lastIndex++;
						guard++;
					}
				} else {
					var single = re.exec(text);
					if (single) {
						found.push({ value: single[0], index: single.index, groups: single.slice(1) });
					}
				}

				renderHighlightedText(text, found);

				if (matchCntEl) {
					matchCntEl.textContent = found.length + (found.length === 1 ? ' match' : ' matches');
				}

				if (!found.length) {
					matchesEl.innerHTML = '<div class="dnth-rgx-match-item"><div class="dnth-rgx-match-meta">No matches found in test string.</div></div>';
					return;
				}

				matchesEl.innerHTML = found.map(function(item, idx) {
					var grpHtml = '';
					if (item.groups && item.groups.length) {
						var chips = item.groups.map(function(g, gIdx) {
							return '<span class="dnth-rgx-gchip">Group ' + (gIdx + 1) + ': ' + esc(g !== undefined ? g : 'undefined') + '</span>';
						}).join('');
						grpHtml = '<div class="dnth-rgx-groups">' + chips + '</div>';
					}
					return '<div class="dnth-rgx-match-item"><div class="dnth-rgx-match-val">' + esc(item.value) + '</div><div class="dnth-rgx-match-meta">Match #' + (idx + 1) + ' • Index ' + item.index + '</div>' + grpHtml + '</div>';
				}).join('');
			}

			flagChips.forEach(function(chip) {
				chip.addEventListener('click', function() {
					if (!flagsEl) return;
					var f = chip.getAttribute('data-flag') || '';
					var cur = flagsEl.value.replace(/[^gimsuyd]/g, '');
					if (cur.indexOf(f) !== -1) {
						cur = cur.replace(new RegExp(f, 'g'), '');
					} else {
						cur += f;
					}
					flagsEl.value = cur;
					runRegex();
				});
			});

			presetBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var key = btn.getAttribute('data-preset');
					if (presets[key] && patternEl && flagsEl) {
						presetBtns.forEach(function(b) { b.classList.remove('is-active'); });
						btn.classList.add('is-active');
						patternEl.value = presets[key].pattern;
						flagsEl.value = presets[key].flags;
						runRegex();
					}
				});
			});

			[patternEl, flagsEl, testEl].forEach(function(el) {
				if (el) el.addEventListener('input', runRegex);
			});

			if (copyBtn && patternEl && flagsEl) {
				copyBtn.addEventListener('click', function() {
					var full = '/' + patternEl.value + '/' + flagsEl.value;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Pattern';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(full).then(done).catch(function() {
							var ta = document.createElement('textarea');
							ta.value = full;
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

			runRegex();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();