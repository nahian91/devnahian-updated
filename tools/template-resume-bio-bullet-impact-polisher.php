<?php
/**
 * Template Name: Tool - Resume & Bio Bullet Impact Polisher
 * Description: Client-side resume and profile bullet polisher that turns rough duties into action-oriented bullets with auto-varied verbs, per-line or global outcome support, bullet format options, one-click copy, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Resume & Bio Bullet Impact Polisher', 'devnahian' );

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
			'applicationCategory' => 'UtilitiesApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Polishes rough resume or bio lines into clear action-led bullets',
				'Supports auto-varied action verbs, per-line outcomes, and bullet format toggles',
				'One-click copy with zero server upload',
				'Browser-only career and profile writing utility',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How does this bullet polisher improve rough resume or bio lines?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It removes passive filler phrasing, leads with a strong action verb, and structures the statement around what you built or improved and the outcome.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Should I customize the generated wording before sending my resume?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Always replace placeholders or generic clauses with genuine numbers and concrete outcomes from your actual work.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I polish multiple lines at once?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Paste one draft line per row and each non-empty line will be formatted into a clean bullet.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my resume notes or personal details stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Formatting runs locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom web tools or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, portfolio sites, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-rbi-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-rbi-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-rbi-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-rbi-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-rbi-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-rbi-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-rbi-pill {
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
		.dnth-rbi-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-rbi-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-rbi-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-rbi-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-rbi-panel {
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
			.dnth-rbi-panel {
				padding: 15px;
				border-radius: 16px;
				gap: 12px;
			}
		}
		.dnth-rbi-panel h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-rbi-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-rbi-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-rbi-field {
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
		.dnth-rbi-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-rbi-hint {
			font-size: 11.5px;
			color: #64748b;
			font-weight: 600;
		}
		.dnth-rbi-input,
		.dnth-rbi-select,
		.dnth-rbi-textarea {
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
			font-family: inherit;
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-rbi-input,
		.dnth-rbi-select {
			height: 40px;
			padding: 0 11px;
		}
		.dnth-rbi-textarea {
			min-height: 150px;
			padding: 12px;
			line-height: 1.58;
			resize: vertical;
		}
		.dnth-rbi-input:focus,
		.dnth-rbi-select:focus,
		.dnth-rbi-textarea:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-rbi-check {
			display: flex;
			align-items: center;
			gap: 9px;
			font-size: 13px;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
			padding: 10px 12px;
			border-radius: 12px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
		}
		.dnth-rbi-check input {
			accent-color: #0284c7;
			width: 16px;
			height: 16px;
			flex-shrink: 0;
		}
		.dnth-rbi-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-rbi-copy {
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
			.dnth-rbi-copy {
				width: 100%;
			}
		}
		.dnth-rbi-copy:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-rbi-copy.is-copied {
			background: #15803d;
		}
		.dnth-rbi-out-area {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 280px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.8px;
			line-height: 1.68;
			resize: vertical;
		}
		@media (max-width: 640px) {
			.dnth-rbi-out-area {
				min-height: 225px;
				padding: 13px;
				font-size: 12.2px;
			}
		}
		.dnth-rbi-out-area:focus {
			outline: none;
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}

		/* SEO & FAQ */
		.dnth-rbi-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-rbi-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-rbi-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-rbi-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-rbi-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-rbi-seo-card p,
		.dnth-rbi-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-rbi-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-rbi-seo-card ol,
		.dnth-rbi-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-rbi-seo-card li + li {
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
			background: #eff6ff;
			color: #1d4ed8;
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
			<p><?php esc_html_e( 'Turn rough task notes into clear, action-led resume or bio bullets locally in your browser without code.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-rbi-wrap">
		<div class="dnth-container">
			<div class="dnth-rbi-card">
				<div class="dnth-rbi-topbar">
					<div class="dnth-rbi-pills">
						<span class="dnth-rbi-pill"><?php esc_html_e( 'Bullet Polisher Pro', 'devnahian' ); ?></span>
						<span class="dnth-rbi-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-rbi-note"><?php esc_html_e( 'Action-first phrasing for resumes & bios', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-rbi-grid">
					<div class="dnth-rbi-panel">
						<h2><?php esc_html_e( 'Draft Lines & Action Verb', 'devnahian' ); ?></h2>

						<div class="dnth-rbi-row-2">
							<div class="dnth-rbi-field">
								<label for="dnth-r-verb"><?php esc_html_e( 'Primary Action Verb', 'devnahian' ); ?></label>
								<select id="dnth-r-verb" class="dnth-rbi-select">
									<option value="Built" selected>Built</option>
									<option value="Improved">Improved</option>
									<option value="Streamlined">Streamlined</option>
									<option value="Delivered">Delivered</option>
									<option value="Led">Led</option>
									<option value="Engineered">Engineered</option>
									<option value="Optimized">Optimized</option>
								</select>
							</div>
							<div class="dnth-rbi-field">
								<label for="dnth-r-marker"><?php esc_html_e( 'List Prefix Style', 'devnahian' ); ?></label>
								<select id="dnth-r-marker" class="dnth-rbi-select">
									<option value="bullet" selected>• Bullet</option>
									<option value="dash">- Markdown Dash</option>
									<option value="number">1. Numbered</option>
								</select>
							</div>
						</div>

						<label class="dnth-rbi-check">
							<input type="checkbox" id="dnth-r-vary" checked />
							<span><?php esc_html_e( 'Auto-vary action verbs across multiple bullets', 'devnahian' ); ?></span>
						</label>

						<div class="dnth-rbi-field">
							<label for="dnth-r-outcome"><?php esc_html_e( 'Default Outcome / Result Note (Optional)', 'devnahian' ); ?></label>
							<input type="text" id="dnth-r-outcome" class="dnth-rbi-input" value="faster load times and clearer workflows" placeholder="<?php esc_attr_e( 'Leave blank or use | per line below', 'devnahian' ); ?>" />
						</div>

						<div class="dnth-rbi-field">
							<label for="dnth-r-lines"><?php esc_html_e( 'Rough Notes (Task or Task | Custom Outcome)', 'devnahian' ); ?></label>
							<span class="dnth-rbi-hint"><?php esc_html_e( 'Tip: Add | after any line to specify a custom result for that bullet', 'devnahian' ); ?></span>
							<textarea id="dnth-r-lines" class="dnth-rbi-textarea" aria-label="<?php esc_attr_e( 'Rough resume or bio notes', 'devnahian' ); ?>"><?php echo esc_textarea( "was responsible for redesigning landing pages | higher visitor engagement\nhelped speed up client websites and clean up code\norganized weekly project handoffs with design team | on-time sprint releases" ); ?></textarea>
						</div>
					</div>

					<div class="dnth-rbi-panel">
						<div class="dnth-rbi-out-head">
							<h2><?php esc_html_e( 'Polished Bullets', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-rbi-copy" id="dnth-r-copy-btn">
								<span id="dnth-r-copy-label"><?php esc_html_e( 'Copy Bullets', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-r-output" class="dnth-rbi-out-area" aria-label="<?php esc_attr_e( 'Polished resume or bio bullets', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-rbi-seo">
				<div class="dnth-rbi-seo-grid">
					<div class="dnth-rbi-seo-card">
						<h2><?php esc_html_e( 'How to Polish Resume & Bio Bullets', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Paste Your Rough Lines:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Enter raw notes or past job duties—one item per line, optionally followed by | and a specific outcome.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Pick Action Verb & Prefix Style:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose a direct verb, toggle verb variation, and select bullet, dash, or numbered formatting.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Fine-Tune & Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Adjust wording in the output box so every bullet reflects your actual experience.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-rbi-seo-card">
						<h2><?php esc_html_e( 'Strong Bullet Writing Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Skip Filler Openers:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Phrases like "responsible for" or "helped with" dilute impact; start straight with the action.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Keep Every Claim Honest:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Only include metrics or results you can accurately stand behind.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Stay Concise:', 'devnahian' ); ?></strong> <?php esc_html_e( 'One crisp sentence per bullet is easier to scan than a dense paragraph.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-rbi-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-rfaq-list" id="dnth-rbi-faq">
						<details class="dnth-rfaq-item" open>
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'How does this bullet polisher improve rough resume or bio lines?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'It trims common filler openers, leads with strong action verbs, and pairs the work with an outcome note.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
									</span>
									<span><?php esc_html_e( 'Should I customize the generated wording before sending my resume?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'Yes. Treat the output as a clean draft and tailor specific tools, scope, and results to match your role.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I polish multiple lines at once?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'Yes. Enter one draft line per row and each non-empty line becomes a formatted bullet.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my resume notes or personal details stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'No. Formatting runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rfaq-item">
							<summary>
								<span class="dnth-rfaq-q-left">
									<span class="dnth-rfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom web tools or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, portfolio sites, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-rfaq-cta-box">
									<span class="dnth-rfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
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
			var verbEl = document.getElementById('dnth-r-verb');
			var markerEl = document.getElementById('dnth-r-marker');
			var varyChk = document.getElementById('dnth-r-vary');
			var outcomeEl = document.getElementById('dnth-r-outcome');
			var linesEl = document.getElementById('dnth-r-lines');
			var outEl = document.getElementById('dnth-r-output');
			var copyBtn = document.getElementById('dnth-r-copy-btn');
			var copyLabel = document.getElementById('dnth-r-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-rbi-faq details.dnth-rfaq-item');

			var verbPool = ['Built', 'Improved', 'Streamlined', 'Delivered', 'Led', 'Engineered', 'Optimized'];

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function cleanClause(line) {
				return line
					.trim()
					.replace(/^[-*•\d.)]+\s*/, '')
					.replace(/^(was responsible for|responsible for|helped to|helped with|worked on|assisted with|tasked with)\s+/i, '')
					.replace(/[.]+$/, '')
					.trim();
			}

			function polishBullets() {
				if (!linesEl || !outEl) return;
				var primaryVerb = (verbEl && verbEl.value) || 'Built';
				var markerType = (markerEl && markerEl.value) || 'bullet';
				var autoVary = !!(varyChk && varyChk.checked);
				var defaultOutcome = (outcomeEl && outcomeEl.value.trim()) || '';
				var rawLines = (linesEl.value || '').split(/\r?\n/);

				var startIdx = verbPool.indexOf(primaryVerb);
				if (startIdx < 0) startIdx = 0;

				var bullets = [];
				var bulletIdx = 0;
				rawLines.forEach(function(rawLine) {
					var parts = rawLine.split('|');
					var cleaned = cleanClause(parts[0] || '');
					if (!cleaned) return;

					var lineOutcome = parts.length > 1 ? parts.slice(1).join('|').trim().replace(/[.]+$/, '') : defaultOutcome;
					var verb = autoVary
						? verbPool[(startIdx + bulletIdx) % verbPool.length]
						: primaryVerb;

					var lowerBody = cleaned.charAt(0).toLowerCase() + cleaned.slice(1);
					var sentence = verb + ' ' + lowerBody;
					if (lineOutcome) {
						sentence += ', supporting ' + lineOutcome;
					}

					var prefix = '• ';
					if (markerType === 'dash') prefix = '- ';
					else if (markerType === 'number') prefix = (bulletIdx + 1) + '. ';

					bullets.push(prefix + sentence + '.');
					bulletIdx++;
				});

				outEl.value = bullets.join('\n');
			}

			[verbEl, markerEl, varyChk, outcomeEl, linesEl].forEach(function(el) {
				if (!el) return;
				var evt = (el.tagName === 'SELECT' || el.type === 'checkbox') ? 'change' : 'input';
				el.addEventListener(evt, polishBullets);
			});

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Bullets';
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

			polishBullets();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();