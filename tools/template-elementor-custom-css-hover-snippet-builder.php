<?php
/**
 * Template Name: Tool - Elementor Custom CSS & Hover Snippet Builder
 * Description: Client-side Elementor selector CSS builder for card hover lift, image zoom, accent border, motion duration, and reduced-motion safety with live hover preview, one-click copy, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Elementor Custom CSS & Hover Snippet Builder', 'devnahian' );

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
			'applicationCategory' => 'DesignApplication',
			'operatingSystem'     => 'Any (Web Browser)',
			'isAccessibleForFree' => true,
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
			'featureList'         => array(
				'Elementor selector CSS snippet builder for hover lift, image zoom, and border highlight',
				'Customizable lift distance, zoom scale, transition timing, and accent color',
				'Live hover preview card and one-click CSS copy with zero server upload',
				'Browser-only frontend helper for Elementor elements and containers',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'Why does Elementor use the word selector in Custom CSS?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'In Elementor Custom CSS, the selector keyword automatically scopes your rules to that specific widget, column, or container instance.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Do I need Elementor Pro to use Custom CSS snippets?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Elementor includes a built-in Custom CSS field in Pro; if you use the free version, you can place equivalent class-based CSS in Appearance > Customize > Additional CSS or your child theme stylesheet.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How do I keep hover animations smooth without layout shifts?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Stick to transform and border-color transitions with short durations around 150ms–250ms rather than animating layout properties like width or margin.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my CSS settings or styles stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Snippet generation runs locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom Elementor styling or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom Elementor styling, clean UI components, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-elc-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(124, 58, 237, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(14, 165, 233, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-elc-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-elc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-elc-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-elc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-elc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-elc-pill {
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
		.dnth-elc-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-elc-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-elc-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-elc-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-elc-panel {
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
			.dnth-elc-panel {
				padding: 15px;
				border-radius: 16px;
				gap: 12px;
			}
		}
		.dnth-elc-panel h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-elc-checks {
			display: flex;
			flex-direction: column;
			gap: 10px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 14px 16px;
			box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
		}
		.dnth-elc-check {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			font-size: 13px;
			line-height: 1.45;
			font-weight: 700;
			color: #334155;
			cursor: pointer;
		}
		.dnth-elc-check input {
			margin-top: 2px;
			accent-color: #0284c7;
			width: 16px;
			height: 16px;
			flex-shrink: 0;
			cursor: pointer;
		}
		.dnth-elc-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-elc-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-elc-field {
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
		.dnth-elc-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-elc-input,
		.dnth-elc-select,
		.dnth-elc-color {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			height: 40px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 700;
		}
		.dnth-elc-input,
		.dnth-elc-select {
			padding: 0 11px;
		}
		.dnth-elc-color {
			padding: 2px;
			background: #ffffff;
			cursor: pointer;
		}
		.dnth-elc-input:focus,
		.dnth-elc-select:focus,
		.dnth-elc-code:focus {
			outline: none;
			border-color: #0284c7;
			background: #ffffff;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}

		/* Live Hover Preview Card */
		.dnth-elc-preview-card {
			background: #ffffff;
			border: 1.5px solid #cbd5e1;
			border-radius: 14px;
			padding: 14px;
			display: flex;
			align-items: center;
			gap: 12px;
			min-width: 0;
			transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
		}
		.dnth-elc-preview-media {
			width: 68px;
			height: 52px;
			border-radius: 10px;
			background: linear-gradient(135deg, #0284c7, #6d28d9);
			color: #ffffff;
			font-size: 11px;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			display: flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
			overflow: hidden;
			transition: transform 0.25s ease;
		}
		.dnth-elc-preview-copy {
			min-width: 0;
		}
		.dnth-elc-preview-copy strong {
			display: block;
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-elc-preview-copy span {
			display: block;
			font-size: 11.8px;
			color: #64748b;
			margin-top: 2px;
		}

		.dnth-elc-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-elc-out-head h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-elc-copy {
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
			.dnth-elc-copy {
				width: 100%;
			}
		}
		.dnth-elc-copy:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-elc-copy.is-copied {
			background: #15803d;
		}
		.dnth-elc-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 250px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.5px;
			line-height: 1.65;
			resize: vertical;
		}
		@media (max-width: 640px) {
			.dnth-elc-code {
				min-height: 210px;
				padding: 13px;
				font-size: 12px;
			}
		}
		.dnth-elc-code:focus {
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}

		/* SEO & FAQ */
		.dnth-elc-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-elc-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-elc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-elc-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-elc-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-elc-seo-card p,
		.dnth-elc-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-elc-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-elc-seo-card ol,
		.dnth-elc-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-elc-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-ecfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-ecfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-ecfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-ecfaq-item summary {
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
			.dnth-ecfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-ecfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-ecfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-ecfaq-q-icon {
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
		.dnth-ecfaq-item[open] .dnth-ecfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-ecfaq-chevron {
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
		.dnth-ecfaq-item[open] .dnth-ecfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-ecfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-ecfaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-ecfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-ecfaq-cta-box {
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
		.dnth-ecfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-ecfaq-cta-btn {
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
		.dnth-ecfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Generate scoped Elementor selector CSS for subtle hover lift, image zoom, and accent borders locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-elc-wrap">
		<div class="dnth-container">
			<div class="dnth-elc-card">
				<div class="dnth-elc-topbar">
					<div class="dnth-elc-pills">
						<span class="dnth-elc-pill"><?php esc_html_e( 'Elementor CSS Builder Pro', 'devnahian' ); ?></span>
						<span class="dnth-elc-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-elc-note"><?php esc_html_e( 'Uses Elementor selector scoping', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-elc-grid">
					<div class="dnth-elc-panel">
						<h2><?php esc_html_e( 'Hover & Border Effects', 'devnahian' ); ?></h2>

						<div class="dnth-elc-checks">
							<label class="dnth-elc-check">
								<input type="checkbox" id="dnth-c-lift-chk" checked />
								<span><?php esc_html_e( 'Smooth card lift on hover (translateY)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-elc-check">
								<input type="checkbox" id="dnth-c-zoom-chk" />
								<span><?php esc_html_e( 'Subtle image zoom inside container on hover', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-elc-check">
								<input type="checkbox" id="dnth-c-border-chk" checked />
								<span><?php esc_html_e( 'Highlight border color on hover', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-elc-check">
								<input type="checkbox" id="dnth-c-motion-chk" checked />
								<span><?php esc_html_e( 'Include prefers-reduced-motion fallback', 'devnahian' ); ?></span>
							</label>
						</div>

						<div class="dnth-elc-row-2">
							<div class="dnth-elc-field">
								<label for="dnth-c-lift-px"><?php esc_html_e( 'Lift Distance (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-c-lift-px" class="dnth-elc-input" min="1" max="32" value="6" />
							</div>
							<div class="dnth-elc-field">
								<label for="dnth-c-accent"><?php esc_html_e( 'Hover Border Color', 'devnahian' ); ?></label>
								<input type="color" id="dnth-c-accent" class="dnth-elc-color" value="#0284c7" />
							</div>
						</div>

						<div class="dnth-elc-row-2">
							<div class="dnth-elc-field">
								<label for="dnth-c-zoom-scale"><?php esc_html_e( 'Image Zoom Scale', 'devnahian' ); ?></label>
								<select id="dnth-c-zoom-scale" class="dnth-elc-select">
									<option value="1.03">1.03x (Subtle)</option>
									<option value="1.05" selected>1.05x (Balanced)</option>
									<option value="1.08">1.08x (Noticeable)</option>
								</select>
							</div>
							<div class="dnth-elc-field">
								<label for="dnth-c-duration"><?php esc_html_e( 'Transition Speed', 'devnahian' ); ?></label>
								<select id="dnth-c-duration" class="dnth-elc-select">
									<option value="0.15s">150ms (Snappy)</option>
									<option value="0.2s" selected>200ms (Standard)</option>
									<option value="0.3s">300ms (Smooth)</option>
								</select>
							</div>
						</div>
					</div>

					<div class="dnth-elc-panel">
						<div class="dnth-elc-out-head">
							<h2><?php esc_html_e( 'Live Preview & Custom CSS', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-elc-copy" id="dnth-c-copy-btn">
								<span id="dnth-c-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-elc-preview-card" id="dnth-c-preview-card">
							<div class="dnth-elc-preview-media" id="dnth-c-preview-media">IMG</div>
							<div class="dnth-elc-preview-copy">
								<strong><?php esc_html_e( 'Hover or tap this preview card', 'devnahian' ); ?></strong>
								<span><?php esc_html_e( 'Tests lift, border accent, and image scale together.', 'devnahian' ); ?></span>
							</div>
						</div>

						<textarea id="dnth-c-output" class="dnth-elc-code" aria-label="<?php esc_attr_e( 'Generated Elementor CSS snippet', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-elc-seo">
				<div class="dnth-elc-seo-grid">
					<div class="dnth-elc-seo-card">
						<h2><?php esc_html_e( 'How to Add Scoped Hover CSS in Elementor', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Effects & Values:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose card lift, image zoom, or hover border highlight and set your lift distance, scale, speed, and accent color.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Open Elementor Custom CSS:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Select your widget or container, open Advanced > Custom CSS, and paste the code.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Preview Responsively:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check how hover states look on desktop and ensure touch screens remain clean.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-elc-seo-card">
						<h2><?php esc_html_e( 'Clean Motion & CSS Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Motion Subtle:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Small movements around 4px–8px feel refined and avoid distracting visitors.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Use Short Transitions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Transitions around 150ms–250ms feel snappy without feeling sluggish.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Scope Carefully:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Keeping rules scoped to selector avoids unintended side effects on other elements.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-elc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-ecfaq-list" id="dnth-elc-faq">
						<details class="dnth-ecfaq-item" open>
							<summary>
								<span class="dnth-ecfaq-q-left">
									<span class="dnth-ecfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Why does Elementor use the word selector in Custom CSS?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ecfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ecfaq-answer">
								<p><?php esc_html_e( 'Elementor replaces selector with that specific element wrapper class so your styles stay isolated.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ecfaq-item">
							<summary>
								<span class="dnth-ecfaq-q-left">
									<span class="dnth-ecfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/></svg>
									</span>
									<span><?php esc_html_e( 'Do I need Elementor Pro to use Custom CSS snippets?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ecfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ecfaq-answer">
								<p><?php esc_html_e( 'Custom CSS per element is an Elementor Pro feature; otherwise you can place a class rule in Additional CSS or your child theme.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ecfaq-item">
							<summary>
								<span class="dnth-ecfaq-q-left">
									<span class="dnth-ecfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I keep hover animations smooth without layout shifts?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ecfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ecfaq-answer">
								<p><?php esc_html_e( 'Animate transform and border/shadow properties with short transitions rather than changing layout box dimensions.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ecfaq-item">
							<summary>
								<span class="dnth-ecfaq-q-left">
									<span class="dnth-ecfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my CSS settings or styles stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ecfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ecfaq-answer">
								<p><?php esc_html_e( 'No. Snippet generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ecfaq-item">
							<summary>
								<span class="dnth-ecfaq-q-left">
									<span class="dnth-ecfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom Elementor styling or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ecfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ecfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom Elementor styling, clean UI components, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-ecfaq-cta-box">
									<span class="dnth-ecfaq-cta-text"><?php esc_html_e( 'Need custom Elementor styling or WordPress development?', 'devnahian' ); ?></span>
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
			var liftChk = document.getElementById('dnth-c-lift-chk');
			var zoomChk = document.getElementById('dnth-c-zoom-chk');
			var borderChk = document.getElementById('dnth-c-border-chk');
			var motionChk = document.getElementById('dnth-c-motion-chk');
			var liftPxEl = document.getElementById('dnth-c-lift-px');
			var accentEl = document.getElementById('dnth-c-accent');
			var zoomScaleEl = document.getElementById('dnth-c-zoom-scale');
			var durationEl = document.getElementById('dnth-c-duration');
			var previewCard = document.getElementById('dnth-c-preview-card');
			var previewMedia = document.getElementById('dnth-c-preview-media');
			var outEl = document.getElementById('dnth-c-output');
			var copyBtn = document.getElementById('dnth-c-copy-btn');
			var copyLabel = document.getElementById('dnth-c-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-elc-faq details.dnth-ecfaq-item');

			var currentState = {
				lift: true,
				zoom: false,
				border: true,
				motion: true,
				px: 6,
				accent: '#0284c7',
				scale: '1.05',
				dur: '0.2s'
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

			function applyLivePreviewState(isHovered) {
				if (!previewCard) return;
				previewCard.style.transition = 'transform ' + currentState.dur + ' ease, border-color ' + currentState.dur + ' ease, box-shadow ' + currentState.dur + ' ease';
				if (previewMedia) {
					previewMedia.style.transition = 'transform ' + currentState.dur + ' ease';
				}

				if (isHovered) {
					previewCard.style.transform = currentState.lift ? ('translateY(-' + currentState.px + 'px)') : 'none';
					previewCard.style.borderColor = currentState.border ? currentState.accent : '#cbd5e1';
					previewCard.style.boxShadow = currentState.lift ? '0 14px 26px rgba(15, 23, 42, 0.1)' : 'none';
					if (previewMedia) {
						previewMedia.style.transform = currentState.zoom ? ('scale(' + currentState.scale + ')') : 'none';
					}
				} else {
					previewCard.style.transform = 'none';
					previewCard.style.borderColor = '#cbd5e1';
					previewCard.style.boxShadow = 'none';
					if (previewMedia) {
						previewMedia.style.transform = 'none';
					}
				}
			}

			if (previewCard) {
				previewCard.addEventListener('mouseenter', function() { applyLivePreviewState(true); });
				previewCard.addEventListener('mouseleave', function() { applyLivePreviewState(false); });
				previewCard.addEventListener('click', function() {
					applyLivePreviewState(true);
					setTimeout(function() { applyLivePreviewState(false); }, 700);
				});
			}

			function buildElementorCss() {
				var px = Math.max(1, Math.min(32, parseInt(liftPxEl ? liftPxEl.value : 6, 10) || 6));
				var accent = (accentEl ? accentEl.value : '') || '#0284c7';
				var scale = (zoomScaleEl ? zoomScaleEl.value : '') || '1.05';
				var dur = (durationEl ? durationEl.value : '') || '0.2s';

				currentState = {
					lift: !!(liftChk && liftChk.checked),
					zoom: !!(zoomChk && zoomChk.checked),
					border: !!(borderChk && borderChk.checked),
					motion: !!(motionChk && motionChk.checked),
					px: px,
					accent: accent,
					scale: scale,
					dur: dur
				};

				var rules = [];
				rules.push('selector {\n  transition: transform ' + dur + ' ease, border-color ' + dur + ' ease, box-shadow ' + dur + ' ease;\n}');

				var hoverProps = [];
				if (currentState.lift) {
					hoverProps.push('  transform: translateY(-' + px + 'px);');
				}
				if (currentState.border) {
					hoverProps.push('  border-color: ' + accent + ';');
				}
				if (hoverProps.length) {
					rules.push('selector:hover {\n' + hoverProps.join('\n') + '\n}');
				}

				if (currentState.zoom) {
					rules.push('selector img {\n  transition: transform ' + dur + ' ease;\n}');
					rules.push('selector:hover img {\n  transform: scale(' + scale + ');\n}');
				}

				if (currentState.motion) {
					rules.push('@media (prefers-reduced-motion: reduce) {\n  selector,\n  selector img {\n    transition: none;\n  }\n  selector:hover,\n  selector:hover img {\n    transform: none;\n  }\n}');
				}

				if (outEl) {
					outEl.value = rules.join('\n\n');
				}
				applyLivePreviewState(false);
			}

			[liftChk, zoomChk, borderChk, motionChk, liftPxEl, accentEl, zoomScaleEl, durationEl].forEach(function(el) {
				if (!el) return;
				var evt = (el.type === 'checkbox' || el.tagName === 'SELECT') ? 'change' : 'input';
				el.addEventListener(evt, buildElementorCss);
			});

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy CSS';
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

			buildElementorCss();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();