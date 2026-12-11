<?php
/**
 * Template Name: Tool - CSS Flexbox & Grid Layout Generator
 * Description: Client-side CSS Flexbox and Grid layout generator with accurate gap math, align-items control, live preview items, one-click CSS copy, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'CSS Flexbox & Grid Layout Generator', 'devnahian' );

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
				'Generates CSS Grid (grid-template-columns, gap, justify-content, align-items) rules',
				'Generates CSS Flexbox (flex-wrap, gap, justify-content, flex-basis) rules with exact gap math',
				'Live visual item preview with item count controls and one-click CSS copy',
				'Zero server upload browser-only layout generator',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'When should I choose CSS Grid over Flexbox?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'CSS Grid works great for structured two-dimensional column layouts and cards, while Flexbox is ideal for single rows, toolbars, or flexible wrapping items.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How do I switch between Grid and Flexbox modes?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Select CSS Grid or CSS Flexbox in the mode bar at the top of the generator.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does the Columns control affect Grid vs Flexbox?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'In Grid mode it sets repeat(N, minmax(0, 1fr)) columns; in Flexbox mode it calculates flex-basis accounting for row gap so columns align cleanly.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my layout settings stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Layout preview and CSS generation run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom responsive layouts or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Reach out through the contact page for custom layouts, WordPress themes, or web tools.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-fgl-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-fgl-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-fgl-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-fgl-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-fgl-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-fgl-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-fgl-pill {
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
		.dnth-fgl-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-fgl-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Mode Bar */
		.dnth-fgl-bar {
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
		@media (max-width: 640px) {
			.dnth-fgl-bar {
				padding: 12px;
				border-radius: 14px;
			}
		}
		.dnth-fgl-modes {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
			width: 100%;
		}
		@media (min-width: 641px) {
			.dnth-fgl-modes {
				width: auto;
			}
		}
		.dnth-fgl-mode-btn {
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
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}
		@media (max-width: 640px) {
			.dnth-fgl-mode-btn {
				flex: 1 1 auto;
				padding: 8px 12px;
			}
		}
		.dnth-fgl-mode-btn:hover,
		.dnth-fgl-mode-btn:focus-visible {
			border-color: #0284c7;
			color: #0284c7;
			background: #f0f9ff;
			outline: none;
		}
		.dnth-fgl-mode-btn.is-active {
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			border-color: #0f172a;
			color: #ffffff;
			box-shadow: 0 6px 14px rgba(15, 23, 42, 0.18);
		}

		/* Grid */
		.dnth-fgl-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-fgl-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-fgl-panel {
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
			.dnth-fgl-panel {
				padding: 15px;
				border-radius: 16px;
			}
		}
		.dnth-fgl-panel h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-fgl-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-fgl-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-fgl-field {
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
		.dnth-fgl-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-fgl-input,
		.dnth-fgl-select {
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
			font-weight: 700;
			transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
		}
		.dnth-fgl-input:focus,
		.dnth-fgl-select:focus,
		.dnth-fgl-code:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-fgl-item-btns {
			display: flex;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-fgl-mini-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 7px 12px;
			min-height: 36px;
			border-radius: 10px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-fgl-mini-btn:hover,
		.dnth-fgl-mini-btn.is-active {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}

		/* Preview & Output */
		.dnth-fgl-stage {
			background: repeating-conic-gradient(#f8fafc 0% 25%, #ffffff 0% 50%) 50% / 16px 16px;
			border: 1px solid #cbd5e1;
			border-radius: 14px;
			padding: 14px;
			min-width: 0;
			overflow: hidden;
		}
		.dnth-fgl-box {
			background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
			border: 1px solid #7dd3fc;
			color: #0369a1;
			border-radius: 10px;
			padding: 12px 10px;
			text-align: center;
			font-size: 12.5px;
			font-weight: 800;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			min-width: 0;
			box-sizing: border-box;
		}
		.dnth-fgl-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-fgl-copy {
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
			.dnth-fgl-copy {
				width: 100%;
			}
		}
		.dnth-fgl-copy:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-fgl-copy.is-copied {
			background: #15803d;
		}
		.dnth-fgl-code {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 165px;
			padding: 14px;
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
			.dnth-fgl-code {
				min-height: 145px;
				padding: 12px;
				font-size: 12px;
			}
		}
		.dnth-fgl-code:focus {
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}

		/* SEO & FAQ */
		.dnth-fgl-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-fgl-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-fgl-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-fgl-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-fgl-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-fgl-seo-card p,
		.dnth-fgl-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-fgl-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-fgl-seo-card ol,
		.dnth-fgl-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-fgl-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-fgfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-fgfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-fgfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-fgfaq-item summary {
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
			.dnth-fgfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-fgfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-fgfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-fgfaq-q-icon {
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
		.dnth-fgfaq-item[open] .dnth-fgfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-fgfaq-chevron {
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
		.dnth-fgfaq-item[open] .dnth-fgfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-fgfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-fgfaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-fgfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-fgfaq-cta-box {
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
		.dnth-fgfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-fgfaq-cta-btn {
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
		.dnth-fgfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Configure columns, gap, and alignment to generate clean CSS Grid or Flexbox layout rules locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-fgl-wrap">
		<div class="dnth-container">
			<div class="dnth-fgl-card">
				<div class="dnth-fgl-topbar">
					<div class="dnth-fgl-pills">
						<span class="dnth-fgl-pill"><?php esc_html_e( 'CSS Grid & Flexbox Pro', 'devnahian' ); ?></span>
						<span class="dnth-fgl-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-fgl-note"><?php esc_html_e( 'Columns, gap, alignment & live preview', 'devnahian' ); ?></span>
				</div>

				<!-- Mode Bar -->
				<div class="dnth-fgl-bar">
					<div class="dnth-fgl-modes" role="group" aria-label="<?php esc_attr_e( 'Layout mode', 'devnahian' ); ?>">
						<button type="button" class="dnth-fgl-mode-btn is-active" data-lmode="grid"><?php esc_html_e( 'CSS Grid', 'devnahian' ); ?></button>
						<button type="button" class="dnth-fgl-mode-btn" data-lmode="flex"><?php esc_html_e( 'CSS Flexbox', 'devnahian' ); ?></button>
					</div>
					<span class="dnth-fgl-note" id="dnth-l-mode-note"><?php esc_html_e( 'CSS Grid layout with repeat() columns', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-fgl-grid">
					<div class="dnth-fgl-panel">
						<h2><?php esc_html_e( 'Layout Controls', 'devnahian' ); ?></h2>

						<div class="dnth-fgl-row-2">
							<div class="dnth-fgl-field">
								<label for="dnth-l-cols"><?php esc_html_e( 'Columns', 'devnahian' ); ?></label>
								<select id="dnth-l-cols" class="dnth-fgl-select">
									<option value="1">1</option>
									<option value="2">2</option>
									<option value="3" selected>3</option>
									<option value="4">4</option>
								</select>
							</div>
							<div class="dnth-fgl-field">
								<label for="dnth-l-gap"><?php esc_html_e( 'Gap (px)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-l-gap" class="dnth-fgl-input" min="0" max="80" value="16" />
							</div>
						</div>

						<div class="dnth-fgl-row-2">
							<div class="dnth-fgl-field">
								<label for="dnth-l-justify"><?php esc_html_e( 'Justify Content', 'devnahian' ); ?></label>
								<select id="dnth-l-justify" class="dnth-fgl-select">
									<option value="stretch" selected>stretch</option>
									<option value="start">start</option>
									<option value="center">center</option>
									<option value="space-between">space-between</option>
								</select>
							</div>
							<div class="dnth-fgl-field">
								<label for="dnth-l-align"><?php esc_html_e( 'Align Items', 'devnahian' ); ?></label>
								<select id="dnth-l-align" class="dnth-fgl-select">
									<option value="stretch" selected>stretch</option>
									<option value="start">start</option>
									<option value="center">center</option>
									<option value="end">end</option>
								</select>
							</div>
						</div>

						<div class="dnth-fgl-field">
							<label><?php esc_html_e( 'Preview Item Count', 'devnahian' ); ?></label>
							<div class="dnth-fgl-item-btns" role="group" aria-label="<?php esc_attr_e( 'Preview item count', 'devnahian' ); ?>">
								<button type="button" class="dnth-fgl-mini-btn" data-icount="3">3 Items</button>
								<button type="button" class="dnth-fgl-mini-btn" data-icount="4">4 Items</button>
								<button type="button" class="dnth-fgl-mini-btn is-active" data-icount="6">6 Items</button>
								<button type="button" class="dnth-fgl-mini-btn" data-icount="8">8 Items</button>
							</div>
						</div>
					</div>

					<div class="dnth-fgl-panel">
						<div class="dnth-fgl-out-head">
							<h2><?php esc_html_e( 'Live Preview & CSS', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-fgl-copy" id="dnth-l-copy-btn">
								<span id="dnth-l-copy-label"><?php esc_html_e( 'Copy CSS', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-fgl-stage" id="dnth-l-stage"></div>

						<textarea id="dnth-l-code" class="dnth-fgl-code" aria-label="<?php esc_attr_e( 'Generated CSS layout snippet', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-fgl-seo">
				<div class="dnth-fgl-seo-grid">
					<div class="dnth-fgl-seo-card">
						<h2><?php esc_html_e( 'How to Generate Grid & Flexbox Code', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick CSS Grid or CSS Flexbox:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Switch layout modes in the bar above the controls.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Adjust Columns, Gap & Alignment:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose column count, spacing in pixels, and justify-content or align-items.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test & Copy CSS:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check the live item preview and click Copy CSS for your stylesheet.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-fgl-seo-card">
						<h2><?php esc_html_e( 'Responsive Layout Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Use minmax(0, 1fr) in Grids:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Preventing column overflow helps grid tracks stay clean when items contain wide text or code.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Stack to 1 Column on Small Screens:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Multi-column grids usually read better when collapsed to 1 column inside a mobile media query.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Use gap for Even Spacing:', 'devnahian' ); ?></strong> <?php esc_html_e( 'The gap property avoids outer margin edge cases between rows and columns.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-fgl-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-fgfaq-list" id="dnth-fgl-faq">
						<details class="dnth-fgfaq-item" open>
							<summary>
								<span class="dnth-fgfaq-q-left">
									<span class="dnth-fgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
									</span>
									<span><?php esc_html_e( 'When should I choose CSS Grid over Flexbox?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-fgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-fgfaq-answer">
								<p><?php esc_html_e( 'Use CSS Grid for two-dimensional column grids and Flexbox for single-row alignment or wrapping item groups.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-fgfaq-item">
							<summary>
								<span class="dnth-fgfaq-q-left">
									<span class="dnth-fgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'How do I switch between Grid and Flexbox modes?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-fgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-fgfaq-answer">
								<p><?php esc_html_e( 'Click CSS Grid or CSS Flexbox in the mode bar at the top.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-fgfaq-item">
							<summary>
								<span class="dnth-fgfaq-q-left">
									<span class="dnth-fgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the Columns control affect Grid vs Flexbox?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-fgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-fgfaq-answer">
								<p><?php esc_html_e( 'It sets repeat(N, minmax(0, 1fr)) in Grid mode and calculates flex-basis accounting for row gap in Flexbox mode.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-fgfaq-item">
							<summary>
								<span class="dnth-fgfaq-q-left">
									<span class="dnth-fgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my layout settings stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-fgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-fgfaq-answer">
								<p><?php esc_html_e( 'No. Layout generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-fgfaq-item">
							<summary>
								<span class="dnth-fgfaq-q-left">
									<span class="dnth-fgfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom responsive layouts or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-fgfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-fgfaq-answer">
								<p><?php esc_html_e( 'Yes. Reach out through the contact page for custom layouts, WordPress themes, or web tools.', 'devnahian' ); ?></p>
								<div class="dnth-fgfaq-cta-box">
									<span class="dnth-fgfaq-cta-text"><?php esc_html_e( 'Need custom layouts or WordPress development?', 'devnahian' ); ?></span>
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
			var modeBtns = document.querySelectorAll('.dnth-fgl-mode-btn');
			var itemCountBtns = document.querySelectorAll('.dnth-fgl-mini-btn');
			var modeNoteEl = document.getElementById('dnth-l-mode-note');
			var colsEl = document.getElementById('dnth-l-cols');
			var gapEl = document.getElementById('dnth-l-gap');
			var justifyEl = document.getElementById('dnth-l-justify');
			var alignEl = document.getElementById('dnth-l-align');
			var stageEl = document.getElementById('dnth-l-stage');
			var codeEl = document.getElementById('dnth-l-code');
			var copyBtn = document.getElementById('dnth-l-copy-btn');
			var copyLabel = document.getElementById('dnth-l-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-fgl-faq details.dnth-fgfaq-item');

			var currentMode = 'grid';
			var itemCount = 6;

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function syncStageItems() {
				if (!stageEl) return;
				var frag = document.createDocumentFragment();
				for (var i = 1; i <= itemCount; i++) {
					var box = document.createElement('div');
					box.className = 'dnth-fgl-box';
					box.textContent = String(i);
					frag.appendChild(box);
				}
				stageEl.innerHTML = '';
				stageEl.appendChild(frag);
			}

			function renderLayout() {
				var cols = Math.max(1, Math.min(4, parseInt(colsEl ? colsEl.value : 3, 10) || 3));
				var gap = Math.max(0, Math.min(80, parseInt(gapEl ? gapEl.value : 16, 10) || 0));
				var justify = (justifyEl ? justifyEl.value : 'stretch') || 'stretch';
				var align = (alignEl ? alignEl.value : 'stretch') || 'stretch';

				syncStageItems();

				var boxes = stageEl ? stageEl.querySelectorAll('.dnth-fgl-box') : [];
				var flexJustify = justify === 'stretch' ? 'flex-start' : justify;
				var flexAlign = align === 'stretch' ? 'stretch' : (align === 'start' ? 'flex-start' : (align === 'end' ? 'flex-end' : align));

				if (currentMode === 'flex') {
					if (modeNoteEl) modeNoteEl.textContent = 'CSS Flexbox wrapping layout';
					var basis = cols === 1
						? '100%'
						: 'calc((100% - ' + ((cols - 1) * gap) + 'px) / ' + cols + ')';

					if (stageEl) {
						stageEl.style.display = 'flex';
						stageEl.style.flexWrap = 'wrap';
						stageEl.style.gridTemplateColumns = '';
						stageEl.style.gap = gap + 'px';
						stageEl.style.justifyContent = flexJustify;
						stageEl.style.alignItems = flexAlign;
					}

					boxes.forEach(function(b) {
						b.style.flex = '0 0 ' + basis;
						b.style.width = basis;
					});

					if (codeEl) {
						codeEl.value = [
							'.layout-container {',
							'  display: flex;',
							'  flex-wrap: wrap;',
							'  gap: ' + gap + 'px;',
							'  justify-content: ' + flexJustify + ';',
							'  align-items: ' + flexAlign + ';',
							'}',
							'.layout-item {',
							'  flex: 0 0 ' + basis + ';',
							'}'
						].join('\n');
					}
				} else {
					if (modeNoteEl) modeNoteEl.textContent = 'CSS Grid layout with repeat() columns';
					if (stageEl) {
						stageEl.style.display = 'grid';
						stageEl.style.flexWrap = '';
						stageEl.style.gridTemplateColumns = 'repeat(' + cols + ', minmax(0, 1fr))';
						stageEl.style.gap = gap + 'px';
						stageEl.style.justifyContent = justify;
						stageEl.style.alignItems = align;
					}

					boxes.forEach(function(b) {
						b.style.flex = '';
						b.style.width = '';
					});

					if (codeEl) {
						codeEl.value = [
							'.layout-container {',
							'  display: grid;',
							'  grid-template-columns: repeat(' + cols + ', minmax(0, 1fr));',
							'  gap: ' + gap + 'px;',
							'  justify-content: ' + justify + ';',
							'  align-items: ' + align + ';',
							'}'
						].join('\n');
					}
				}
			}

			modeBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					currentMode = btn.getAttribute('data-lmode') || 'grid';
					modeBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					renderLayout();
				});
			});

			itemCountBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var cnt = parseInt(btn.getAttribute('data-icount') || '6', 10);
					if ([3, 4, 6, 8].indexOf(cnt) === -1) return;
					itemCount = cnt;
					itemCountBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					renderLayout();
				});
			});

			[colsEl, gapEl, justifyEl, alignEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', renderLayout);
			});

			if (copyBtn && codeEl) {
				copyBtn.addEventListener('click', function() {
					if (!codeEl.value.trim()) return;
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy CSS';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(codeEl.value).then(done).catch(function() {
							codeEl.select();
							try { document.execCommand('copy'); } catch (e) {}
							done();
						});
					} else {
						codeEl.select();
						try { document.execCommand('copy'); } catch (e) {}
						done();
					}
				});
			}

			renderLayout();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();