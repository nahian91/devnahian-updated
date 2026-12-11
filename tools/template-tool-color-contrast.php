<?php
/**
 * Template Name: Tool - Color Palette & Contrast Checker
 * Description: Client-side WCAG color contrast ratio checker, one-click auto-fix, tonal palette generator, color-blindness simulator (Protanopia, Deuteranopia, Tritanopia), and multi-format token exporter (CSS/Tailwind/SCSS) with mobile-first UI, 5-item single-open FAQ, contact CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Color Palette & Contrast Checker', 'devnahian' );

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
				'WCAG 2.1 contrast ratio calculator with AA and AAA badges',
				'One-click contrast auto-fixer preserving brand hue',
				'Tonal color scale and harmonious palette generator with quick presets',
				'Color vision deficiency preview (Protanopia, Deuteranopia & Tritanopia)',
				'CSS Variables, Tailwind CSS, and SCSS token exporter with zero server upload',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'What contrast ratio is recommended for readable body text?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'A contrast ratio of at least 4.5:1 is the standard WCAG AA benchmark for normal-sized text, while 3:1 applies to large text and essential UI graphics.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How does the palette generator build complementary shades?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It converts your base color into HSL space and derives a full tonal scale, softer tints, a complementary accent, and clean CSS/Tailwind tokens locally in your browser.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why test colors on a sample UI card instead of swatches alone?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Viewing headings, body copy, borders, and buttons together reveals how surface hierarchy and text contrast feel in real interface layouts.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my color choices or palettes stored on the server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All contrast calculations, palette generation, and code exports run locally in your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I get help building a custom accessible theme or design system?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress frontend styling, accessible UI components, or design tokens for your site, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-cc-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(124, 58, 237, 0.08), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-cc-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-cc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-cc-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-cc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-cc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-cc-pill {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			padding: 6px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
			line-height: 1.2;
		}
		.dnth-cc-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-cc-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Theme Presets Bar */
		.dnth-cc-presets-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 13px 16px;
			margin-bottom: 22px;
		}
		@media (max-width: 640px) {
			.dnth-cc-presets-bar {
				padding: 12px;
				border-radius: 14px;
			}
		}
		.dnth-cc-presets-lbl {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cc-presets {
			display: flex;
			align-items: center;
			gap: 7px;
			flex-wrap: wrap;
		}
		.dnth-cc-preset-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			padding: 6px 12px;
			min-height: 34px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dnth-cc-preset-btn:hover,
		.dnth-cc-preset-btn.is-active {
			border-color: #0284c7;
			background: linear-gradient(135deg, #0f172a 0%, #172554 100%);
			color: #ffffff;
		}

		/* Main Workspace */
		.dnth-cc-grid {
			display: grid;
			grid-template-columns: 1.02fr 1.18fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-cc-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}

		.dnth-cc-controls {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) {
			.dnth-cc-controls {
				padding: 15px;
				border-radius: 16px;
			}
		}
		.dnth-cfield {
			display: flex;
			flex-direction: column;
			gap: 6px;
			min-width: 0;
		}
		.dnth-cfield label {
			font-size: 13px;
			font-weight: 800;
			color: #0f172a;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-cfield-rgb {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11px;
			font-weight: 600;
			color: #64748b;
		}
		.dnth-cpicker-row {
			display: flex;
			align-items: center;
			gap: 8px;
			min-width: 0;
		}
		.dnth-ccolor-input {
			width: 48px;
			height: 40px;
			padding: 2px 4px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			cursor: pointer;
			flex-shrink: 0;
		}
		.dnth-chex-input {
			flex: 1;
			min-width: 0;
			max-width: 100%;
			box-sizing: border-box;
			height: 40px;
			padding: 0 12px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 13px;
			font-weight: 700;
		}
		.dnth-chex-input:focus {
			outline: none;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-cbtn-row {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-cswap-btn {
			appearance: none;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			padding: 8px 13px;
			min-height: 38px;
			border-radius: 10px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		@media (max-width: 480px) {
			.dnth-cswap-btn {
				flex: 1 1 auto;
				text-align: center;
			}
		}
		.dnth-cswap-btn:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}
		.dnth-autofix-btn {
			appearance: none;
			border: none;
			background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);
			color: #ffffff;
			padding: 8px 14px;
			min-height: 38px;
			border-radius: 10px;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			display: none;
			align-items: center;
			justify-content: center;
			gap: 5px;
			box-shadow: 0 4px 12px rgba(124, 58, 237, 0.24);
			transition: background 0.15s ease;
		}
		@media (max-width: 480px) {
			.dnth-autofix-btn {
				width: 100%;
			}
		}
		.dnth-autofix-btn.is-visible {
			display: inline-flex;
		}
		.dnth-autofix-btn:hover {
			background: #5b21b6;
		}

		/* Contrast Score Box */
		.dnth-cc-score-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			padding: 16px;
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-cc-ratio-top {
			display: flex;
			align-items: baseline;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-cc-ratio-num {
			font-size: 30px;
			font-weight: 800;
			color: #0f172a;
			line-height: 1;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-cc-badges {
			display: flex;
			gap: 6px;
			flex-wrap: wrap;
		}
		.dnth-cbadge {
			padding: 4px 9px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 800;
		}
		.dnth-cbadge.is-pass {
			background: #dcfce7;
			color: #15803d;
		}
		.dnth-cbadge.is-fail {
			background: #fee2e2;
			color: #b91c1c;
		}

		/* Right Preview + Palette Stack */
		.dnth-cc-right {
			display: flex;
			flex-direction: column;
			gap: 18px;
			min-width: 0;
		}
		.dnth-cc-stage-wrap {
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			overflow: hidden;
			background: #ffffff;
		}
		.dnth-cc-stage-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			padding: 11px 16px;
			background: #f8fafc;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-cc-stage-label {
			font-size: 12px;
			font-weight: 800;
			color: #334155;
		}
		.dnth-vision-tabs {
			display: flex;
			background: #e2e8f0;
			padding: 3px;
			border-radius: 9px;
			gap: 2px;
			flex-wrap: wrap;
		}
		.dnth-vision-tab {
			border: none;
			background: transparent;
			color: #475569;
			font-size: 11px;
			font-weight: 700;
			padding: 4px 8px;
			min-height: 28px;
			border-radius: 7px;
			cursor: pointer;
		}
		.dnth-vision-tab.is-active {
			background: #ffffff;
			color: #0f172a;
			box-shadow: 0 1px 2px rgba(15, 23, 42, 0.1);
		}
		.dnth-cc-ui-stage {
			padding: 24px 18px;
			transition: background 0.15s ease, color 0.15s ease, filter 0.2s ease;
		}
		@media (max-width: 640px) {
			.dnth-cc-ui-stage {
				padding: 18px 14px;
			}
		}
		.dnth-cc-ui-card {
			max-width: 440px;
			margin: 0 auto;
			border-radius: 16px;
			padding: 20px 22px;
			border: 1px solid rgba(128, 128, 128, 0.25);
			box-shadow: 0 10px 28px rgba(0, 0, 0, 0.08);
			transition: background 0.15s ease, color 0.15s ease;
		}
		.dnth-cc-ui-eyebrow {
			display: inline-block;
			font-size: 11px;
			font-weight: 800;
			text-transform: uppercase;
			letter-spacing: 0.05em;
			padding: 3px 9px;
			border-radius: 6px;
			margin-bottom: 10px;
		}
		.dnth-cc-ui-card h2 {
			margin: 0 0 8px;
			font-size: 1.2rem;
			font-weight: 800;
		}
		.dnth-cc-ui-card p {
			margin: 0 0 16px;
			font-size: 0.94rem;
			line-height: 1.6;
		}
		.dnth-cc-ui-btn {
			display: inline-block;
			padding: 9px 18px;
			border-radius: 10px;
			font-size: 13px;
			font-weight: 700;
			text-decoration: none;
		}

		/* Palette Swatches & CSS Output */
		.dnth-cc-palette-box {
			background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 18px 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
			min-width: 0;
		}
		@media (max-width: 640px) {
			.dnth-cc-palette-box {
				padding: 15px;
				border-radius: 16px;
			}
		}
		.dnth-cc-swatches-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 800;
			color: #334155;
		}
		.dnth-cc-swatches {
			display: grid;
			grid-template-columns: repeat(5, minmax(0, 1fr));
			gap: 8px;
		}
		@media (max-width: 600px) {
			.dnth-cc-swatches {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
		}
		.dnth-cswatch {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 7px;
			display: flex;
			flex-direction: column;
			gap: 5px;
			cursor: pointer;
			transition: transform 0.14s ease, border-color 0.14s ease;
		}
		.dnth-cswatch:hover {
			transform: translateY(-2px);
			border-color: #0284c7;
		}
		.dnth-cswatch-chip {
			height: 34px;
			border-radius: 8px;
			border: 1px solid rgba(15, 23, 42, 0.08);
		}
		.dnth-cswatch-label {
			font-size: 10.5px;
			font-weight: 800;
			color: #475569;
		}
		.dnth-cswatch-hex {
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 11.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-cc-code-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-cc-code-head h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-fmt-tabs {
			display: inline-flex;
			background: #e2e8f0;
			padding: 3px;
			border-radius: 9px;
			gap: 2px;
		}
		.dnth-fmt-tab {
			border: none;
			background: transparent;
			color: #475569;
			font-size: 11.5px;
			font-weight: 700;
			padding: 5px 10px;
			min-height: 30px;
			border-radius: 7px;
			cursor: pointer;
		}
		.dnth-fmt-tab.is-active {
			background: #ffffff;
			color: #0f172a;
			box-shadow: 0 1px 3px rgba(15, 23, 42, 0.1);
		}
		.dnth-cc-code-btns {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		@media (max-width: 480px) {
			.dnth-cc-code-btns {
				width: 100%;
			}
			.dnth-cc-copy-btn,
			.dnth-cc-dl-btn {
				flex: 1 1 auto;
				text-align: center;
			}
		}
		.dnth-cc-copy-btn {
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
		.dnth-cc-copy-btn:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
		}
		.dnth-cc-copy-btn.is-copied {
			background: #15803d;
		}
		.dnth-cc-dl-btn {
			padding: 8px 13px;
			min-height: 40px;
			border-radius: 11px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-cc-dl-btn:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}
		.dnth-cc-code-area {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 195px;
			padding: 14px;
			border-radius: 13px;
			border: 1px solid #1e293b;
			background: #0f172a;
			color: #f8fafc;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.62;
			resize: vertical;
		}
		.dnth-cc-code-area:focus {
			outline: none;
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}

		/* SEO Content & FAQ */
		.dnth-cc-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-cc-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-cc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-cc-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-cc-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-cc-seo-card p,
		.dnth-cc-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-cc-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-cc-seo-card ol,
		.dnth-cc-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-cc-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-ccfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-ccfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-ccfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-ccfaq-item summary {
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
			.dnth-ccfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-ccfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-ccfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-ccfaq-q-icon {
			width: 32px;
			height: 32px;
			border-radius: 10px;
			background: #e0f2fe;
			color: #0284c7;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-ccfaq-item[open] .dnth-ccfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-ccfaq-chevron {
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
		.dnth-ccfaq-item[open] .dnth-ccfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-ccfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-ccfaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-ccfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-ccfaq-cta-box {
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
		.dnth-ccfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-ccfaq-cta-btn {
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
		.dnth-ccfaq-cta-btn:hover {
			background: #0369a1;
			color: #ffffff;
			transform: translateY(-1px);
		}
	</style>

	<!-- SVG Filters for Color Vision Simulation -->
	<svg width="0" height="0" style="position:fixed;left:-9999px;pointer-events:none;" aria-hidden="true">
		<defs>
			<filter id="dnth-filter-protanopia">
				<feColorMatrix type="matrix" values="0.567,0.433,0,0,0 0.558,0.442,0,0,0 0,0.242,0.758,0,0 0,0,0,1,0" />
			</filter>
			<filter id="dnth-filter-deuteranopia">
				<feColorMatrix type="matrix" values="0.625,0.375,0,0,0 0.7,0.3,0,0,0 0,0.3,0.7,0,0 0,0,0,1,0" />
			</filter>
			<filter id="dnth-filter-tritanopia">
				<feColorMatrix type="matrix" values="0.95,0.05,0,0,0 0,0.433,0.567,0,0 0,0.475,0.525,0,0 0,0,0,1,0" />
			</filter>
		</defs>
	</svg>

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
			<p><?php esc_html_e( 'Check text-to-background contrast ratios, auto-fix accessibility issues, generate tonal palette tokens, and copy CSS or Tailwind variables locally.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-cc-wrap">
		<div class="dnth-container">
			<div class="dnth-cc-card">
				<div class="dnth-cc-topbar">
					<div class="dnth-cc-pills">
						<span class="dnth-cc-pill"><?php esc_html_e( 'Contrast & Palette Studio Pro', 'devnahian' ); ?></span>
						<span class="dnth-cc-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-cc-note"><?php esc_html_e( 'Live WCAG 2.1 ratio + Auto-Fix + CSS/Tailwind tokens', 'devnahian' ); ?></span>
				</div>

				<!-- Accessible Theme Presets -->
				<div class="dnth-cc-presets-bar">
					<span class="dnth-cc-presets-lbl"><?php esc_html_e( 'Accessible Theme Presets:', 'devnahian' ); ?></span>
					<div class="dnth-cc-presets" role="group" aria-label="<?php esc_attr_e( 'Color theme presets', 'devnahian' ); ?>">
						<button type="button" class="dnth-cc-preset-btn is-active" data-theme="light-sky"><?php esc_html_e( 'Light Sky', 'devnahian' ); ?></button>
						<button type="button" class="dnth-cc-preset-btn" data-theme="dark-midnight"><?php esc_html_e( 'Dark Midnight', 'devnahian' ); ?></button>
						<button type="button" class="dnth-cc-preset-btn" data-theme="warm-paper"><?php esc_html_e( 'Warm Paper', 'devnahian' ); ?></button>
						<button type="button" class="dnth-cc-preset-btn" data-theme="emerald-clean"><?php esc_html_e( 'Emerald Clean', 'devnahian' ); ?></button>
					</div>
				</div>

				<!-- Main Grid -->
				<div class="dnth-cc-grid">
					<!-- Color Pickers & Contrast Status -->
					<div class="dnth-cc-controls">
						<div class="dnth-cfield">
							<label for="dnth-cc-fg-hex">
								<span><?php esc_html_e( 'Text / Foreground Color', 'devnahian' ); ?></span>
								<span class="dnth-cfield-rgb" id="dnth-cc-fg-rgb">rgb(15, 23, 42)</span>
							</label>
							<div class="dnth-cpicker-row">
								<input type="color" id="dnth-cc-fg-picker" class="dnth-ccolor-input" value="#0f172a" />
								<input type="text" id="dnth-cc-fg-hex" class="dnth-chex-input" value="#0f172a" maxlength="7" />
							</div>
						</div>

						<div class="dnth-cfield">
							<label for="dnth-cc-bg-hex">
								<span><?php esc_html_e( 'Surface / Background Color', 'devnahian' ); ?></span>
								<span class="dnth-cfield-rgb" id="dnth-cc-bg-rgb">rgb(248, 250, 252)</span>
							</label>
							<div class="dnth-cpicker-row">
								<input type="color" id="dnth-cc-bg-picker" class="dnth-ccolor-input" value="#f8fafc" />
								<input type="text" id="dnth-cc-bg-hex" class="dnth-chex-input" value="#f8fafc" maxlength="7" />
							</div>
						</div>

						<div class="dnth-cfield">
							<label for="dnth-cc-acc-hex">
								<span><?php esc_html_e( 'Primary Accent Color (For Palette & Button)', 'devnahian' ); ?></span>
								<span class="dnth-cfield-rgb" id="dnth-cc-acc-rgb">rgb(2, 132, 199)</span>
							</label>
							<div class="dnth-cpicker-row">
								<input type="color" id="dnth-cc-acc-picker" class="dnth-ccolor-input" value="#0284c7" />
								<input type="text" id="dnth-cc-acc-hex" class="dnth-chex-input" value="#0284c7" maxlength="7" />
							</div>
						</div>

						<div class="dnth-cbtn-row">
							<button type="button" class="dnth-cswap-btn" id="dnth-cc-swap-btn"><?php esc_html_e( 'Swap Text & Surface', 'devnahian' ); ?></button>
							<button type="button" class="dnth-cswap-btn" id="dnth-cc-random-btn"><?php esc_html_e( 'Random Accent', 'devnahian' ); ?></button>
							<button type="button" class="dnth-cswap-btn" id="dnth-cc-reset-btn"><?php esc_html_e( 'Reset', 'devnahian' ); ?></button>
							<button type="button" class="dnth-autofix-btn" id="dnth-cc-autofix-btn">
								<span><?php esc_html_e( 'Auto-Fix to AA (4.5:1)', 'devnahian' ); ?></span>
							</button>
						</div>

						<div class="dnth-cc-score-box">
							<div class="dnth-cc-ratio-top">
								<span class="dnth-cc-ratio-num" id="dnth-cc-ratio">18.20:1</span>
								<span class="dnth-cc-note" id="dnth-cc-rating"><?php esc_html_e( 'AAA Contrast', 'devnahian' ); ?></span>
							</div>
							<div class="dnth-cc-badges" id="dnth-cc-badges"></div>
						</div>
					</div>

					<!-- Live Card Preview + Generated Palette CSS -->
					<div class="dnth-cc-right">
						<div class="dnth-cc-stage-wrap">
							<div class="dnth-cc-stage-bar">
								<span class="dnth-cc-stage-label"><?php esc_html_e( 'Live Component Preview', 'devnahian' ); ?></span>
								<div class="dnth-vision-tabs" role="group" aria-label="<?php esc_attr_e( 'Color vision simulation', 'devnahian' ); ?>">
									<button type="button" class="dnth-vision-tab is-active" data-vision="normal">Normal</button>
									<button type="button" class="dnth-vision-tab" data-vision="protanopia">Protanopia</button>
									<button type="button" class="dnth-vision-tab" data-vision="deuteranopia">Deuteranopia</button>
									<button type="button" class="dnth-vision-tab" data-vision="tritanopia">Tritanopia</button>
								</div>
							</div>
							<div class="dnth-cc-ui-stage" id="dnth-cc-stage">
								<div class="dnth-cc-ui-card" id="dnth-cc-sample-card">
									<span class="dnth-cc-ui-eyebrow" id="dnth-cc-sample-tag"><?php esc_html_e( 'WCAG Preview', 'devnahian' ); ?></span>
									<h2 id="dnth-cc-sample-heading"><?php esc_html_e( 'Readable UI Hierarchy', 'devnahian' ); ?></h2>
									<p id="dnth-cc-sample-body"><?php esc_html_e( 'Good contrast keeps paragraphs easy to read on light and dark surfaces without straining the eyes.', 'devnahian' ); ?></p>
									<a href="#dnth-cc-css-out" class="dnth-cc-ui-btn" id="dnth-cc-sample-btn"><?php esc_html_e( 'Sample Action', 'devnahian' ); ?></a>
								</div>
							</div>
						</div>

						<div class="dnth-cc-palette-box" id="dnth-cc-css-out">
							<div class="dnth-cc-swatches-head">
								<span><?php esc_html_e( 'Generated Palette Swatches (Tap any swatch to copy HEX)', 'devnahian' ); ?></span>
								<span id="dnth-cc-swatch-toast" style="color:#0284c7;"></span>
							</div>
							<div class="dnth-cc-swatches" id="dnth-cc-swatches"></div>

							<div class="dnth-cc-code-head">
								<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
									<h2><?php esc_html_e( 'Design Tokens', 'devnahian' ); ?></h2>
									<div class="dnth-fmt-tabs" role="group" aria-label="<?php esc_attr_e( 'Token export format', 'devnahian' ); ?>">
										<button type="button" class="dnth-fmt-tab is-active" data-fmt="css">CSS :root</button>
										<button type="button" class="dnth-fmt-tab" data-fmt="tailwind">Tailwind</button>
										<button type="button" class="dnth-fmt-tab" data-fmt="scss">SCSS</button>
									</div>
								</div>
								<div class="dnth-cc-code-btns">
									<button type="button" class="dnth-cc-copy-btn" id="dnth-cc-copy-btn">
										<span id="dnth-cc-copy-label"><?php esc_html_e( 'Copy Tokens', 'devnahian' ); ?></span>
									</button>
									<button type="button" class="dnth-cc-dl-btn" id="dnth-cc-dl-btn"><?php esc_html_e( 'Download File', 'devnahian' ); ?></button>
								</div>
							</div>

							<textarea id="dnth-cc-code" class="dnth-cc-code-area" readonly aria-label="<?php esc_attr_e( 'Generated color tokens', 'devnahian' ); ?>"></textarea>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & Design Guide -->
			<div class="dnth-cc-seo">
				<div class="dnth-cc-seo-grid">
					<div class="dnth-cc-seo-card">
						<h2><?php esc_html_e( 'How to Check Contrast & Build a Clean Palette', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Choose Text, Surface & Accent Colors:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pick or type hex colors for your text, page or card background, and primary accent.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Review AA & AAA Badges:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Aim for 4.5:1 or higher on normal body text and 3:1 or higher on large text and interface elements, or use Auto-Fix.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Copy CSS or Tailwind Tokens:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the generated variables into your stylesheet or Tailwind config to keep colors consistent across your site.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-cc-seo-card">
						<h2><?php esc_html_e( 'Practical UI Color Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Avoid Pure White Glare on Saturated Accents:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check button text contrast carefully when pairing bright accents with white or dark labels.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Use Neutral Grays for Borders & Muted Captions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Keep subtle borders low-contrast so primary content and actions stay in focus.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Color Vision Accessibility:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Switch between Normal, Protanopia, Deuteranopia, and Tritanopia modes to ensure buttons and labels remain distinguishable.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-cc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-ccfaq-list" id="dnth-cc-faq">
						<details class="dnth-ccfaq-item" open>
							<summary>
								<span class="dnth-ccfaq-q-left">
									<span class="dnth-ccfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
									</span>
									<span><?php esc_html_e( 'What contrast ratio is recommended for readable body text?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ccfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ccfaq-answer">
								<p><?php esc_html_e( 'A contrast ratio of at least 4.5:1 is the standard WCAG AA benchmark for normal text, while 3:1 is the threshold for large text and UI components.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ccfaq-item">
							<summary>
								<span class="dnth-ccfaq-q-left">
									<span class="dnth-ccfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="10.5" r="2.5"/><circle cx="8.5" cy="7.5" r="2.5"/><circle cx="6.5" cy="12.5" r="2.5"/><path d="M12 22a10 10 0 0 1 0-20c5.5 0 10 4 10 9.5 0 2.5-1.5 4.5-4 4.5h-2.5c-1.1 0-2 .9-2 2 0 .6.2 1.2.6 1.6.4.4.4 1.1.1 1.6-.3.5-.9.8-1.5.8z"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the palette generator build complementary shades?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ccfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ccfaq-answer">
								<p><?php esc_html_e( 'It converts your accent hex to HSL and derives a soft tint, a deeper hover shade, tonal steps, and a complementary tone locally in your browser.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ccfaq-item">
							<summary>
								<span class="dnth-ccfaq-q-left">
									<span class="dnth-ccfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
									</span>
									<span><?php esc_html_e( 'Why test colors on a sample UI card instead of swatches alone?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ccfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ccfaq-answer">
								<p><?php esc_html_e( 'Viewing headings, body copy, borders, and buttons together reveals how surface hierarchy and text contrast feel in real interface layouts.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ccfaq-item">
							<summary>
								<span class="dnth-ccfaq-q-left">
									<span class="dnth-ccfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my color choices or palettes stored on the server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ccfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ccfaq-answer">
								<p><?php esc_html_e( 'No. Everything runs locally inside your browser with zero server storage of your palette selections.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-ccfaq-item">
							<summary>
								<span class="dnth-ccfaq-q-left">
									<span class="dnth-ccfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I get help building a custom accessible theme or design system?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-ccfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-ccfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress frontend styling, accessible UI components, or design tokens for your site, reach out directly.', 'devnahian' ); ?></p>
								<div class="dnth-ccfaq-cta-box">
									<span class="dnth-ccfaq-cta-text"><?php esc_html_e( 'Want custom WordPress UI design or front-end development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-ccfaq-cta-btn">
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
			var themePresetBtns = document.querySelectorAll('.dnth-cc-preset-btn');
			var fgPicker = document.getElementById('dnth-cc-fg-picker');
			var fgHex = document.getElementById('dnth-cc-fg-hex');
			var fgRgbEl = document.getElementById('dnth-cc-fg-rgb');
			var bgPicker = document.getElementById('dnth-cc-bg-picker');
			var bgHex = document.getElementById('dnth-cc-bg-hex');
			var bgRgbEl = document.getElementById('dnth-cc-bg-rgb');
			var accPicker = document.getElementById('dnth-cc-acc-picker');
			var accHex = document.getElementById('dnth-cc-acc-hex');
			var accRgbEl = document.getElementById('dnth-cc-acc-rgb');

			var swapBtn = document.getElementById('dnth-cc-swap-btn');
			var randomBtn = document.getElementById('dnth-cc-random-btn');
			var resetBtn = document.getElementById('dnth-cc-reset-btn');
			var autoFixBtn = document.getElementById('dnth-cc-autofix-btn');
			var ratioEl = document.getElementById('dnth-cc-ratio');
			var ratingEl = document.getElementById('dnth-cc-rating');
			var badgesEl = document.getElementById('dnth-cc-badges');

			var stageEl = document.getElementById('dnth-cc-stage');
			var sampleCard = document.getElementById('dnth-cc-sample-card');
			var sampleTag = document.getElementById('dnth-cc-sample-tag');
			var sampleHeading = document.getElementById('dnth-cc-sample-heading');
			var sampleBody = document.getElementById('dnth-cc-sample-body');
			var sampleBtn = document.getElementById('dnth-cc-sample-btn');
			var swatchesEl = document.getElementById('dnth-cc-swatches');
			var swatchToast = document.getElementById('dnth-cc-swatch-toast');
			var codeOut = document.getElementById('dnth-cc-code');
			var copyBtn = document.getElementById('dnth-cc-copy-btn');
			var copyLabel = document.getElementById('dnth-cc-copy-label');
			var dlBtn = document.getElementById('dnth-cc-dl-btn');
			var fmtTabs = document.querySelectorAll('.dnth-fmt-tab');
			var visionTabs = document.querySelectorAll('.dnth-vision-tab');
			var faqDetails = document.querySelectorAll('#dnth-cc-faq details.dnth-ccfaq-item');

			var currentFormat = 'css';

			var themePresets = {
				'light-sky': { fg: '#0f172a', bg: '#f8fafc', acc: '#0284c7' },
				'dark-midnight': { fg: '#f8fafc', bg: '#0f172a', acc: '#38bdf8' },
				'warm-paper': { fg: '#1c1917', bg: '#faf8f5', acc: '#b45309' },
				'emerald-clean': { fg: '#064e3b', bg: '#ecfdf5', acc: '#059669' }
			};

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

			function normalizeHex(raw, fallback) {
				var s = String(raw || '').trim();
				if (s.charAt(0) !== '#') s = '#' + s;
				if (/^#[0-9a-fA-F]{3}$/.test(s)) {
					s = '#' + s[1] + s[1] + s[2] + s[2] + s[3] + s[3];
				}
				if (/^#[0-9a-fA-F]{6}$/.test(s)) {
					return s.toLowerCase();
				}
				return fallback;
			}

			function hexToRgb(hex) {
				var clean = normalizeHex(hex, '#000000').slice(1);
				return {
					r: parseInt(clean.slice(0, 2), 16),
					g: parseInt(clean.slice(2, 4), 16),
					b: parseInt(clean.slice(4, 6), 16)
				};
			}

			function rgbToHex(r, g, b) {
				var toHex = function(n) {
					var clamped = Math.max(0, Math.min(255, Math.round(n)));
					return clamped.toString(16).padStart(2, '0');
				};
				return '#' + toHex(r) + toHex(g) + toHex(b);
			}

			function relLuminance(hex) {
				var rgb = hexToRgb(hex);
				var channels = [rgb.r, rgb.g, rgb.b].map(function(c) {
					var s = c / 255;
					return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
				});
				return 0.2126 * channels[0] + 0.7152 * channels[1] + 0.0722 * channels[2];
			}

			function contrastRatio(hexA, hexB) {
				var l1 = relLuminance(hexA);
				var l2 = relLuminance(hexB);
				var lighter = Math.max(l1, l2);
				var darker = Math.min(l1, l2);
				return (lighter + 0.05) / (darker + 0.05);
			}

			function hexToHsl(hex) {
				var rgb = hexToRgb(hex);
				var r = rgb.r / 255;
				var g = rgb.g / 255;
				var b = rgb.b / 255;
				var max = Math.max(r, g, b);
				var min = Math.min(r, g, b);
				var h = 0;
				var s = 0;
				var l = (max + min) / 2;

				if (max !== min) {
					var d = max - min;
					s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
					if (max === r) h = (g - b) / d + (g < b ? 6 : 0);
					else if (max === g) h = (b - r) / d + 2;
					else h = (r - g) / d + 4;
					h /= 6;
				}

				return {
					h: Math.round(h * 360),
					s: Math.round(s * 100),
					l: Math.round(l * 100)
				};
			}

			function hslToHex(h, s, l) {
				var hue = ((h % 360) + 360) % 360 / 360;
				var sat = Math.max(0, Math.min(100, s)) / 100;
				var light = Math.max(0, Math.min(100, l)) / 100;

				if (sat === 0) {
					var gray = light * 255;
					return rgbToHex(gray, gray, gray);
				}

				var hue2rgb = function(p, q, t) {
					var tt = t;
					if (tt < 0) tt += 1;
					if (tt > 1) tt -= 1;
					if (tt < 1 / 6) return p + (q - p) * 6 * tt;
					if (tt < 1 / 2) return q;
					if (tt < 2 / 3) return p + (q - p) * (2 / 3 - tt) * 6;
					return p;
				};

				var q = light < 0.5 ? light * (1 + sat) : light + sat - light * sat;
				var p = 2 * light - q;
				return rgbToHex(
					hue2rgb(p, q, hue + 1 / 3) * 255,
					hue2rgb(p, q, hue) * 255,
					hue2rgb(p, q, hue - 1 / 3) * 255
				);
			}

			function copyToClipboard(text, callback) {
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(text).then(callback).catch(function() {
						var tmp = document.createElement('textarea');
						tmp.value = text;
						document.body.appendChild(tmp);
						tmp.select();
						try { document.execCommand('copy'); } catch (e) {}
						document.body.removeChild(tmp);
						callback();
					});
				} else {
					var tmp = document.createElement('textarea');
					tmp.value = text;
					document.body.appendChild(tmp);
					tmp.select();
					try { document.execCommand('copy'); } catch (e) {}
					document.body.removeChild(tmp);
					callback();
				}
			}

			function renderAll(syncInputs) {
				var fg = normalizeHex(fgHex ? fgHex.value : '#0f172a', '#0f172a');
				var bg = normalizeHex(bgHex ? bgHex.value : '#f8fafc', '#f8fafc');
				var acc = normalizeHex(accHex ? accHex.value : '#0284c7', '#0284c7');

				if (syncInputs) {
					if (fgHex) fgHex.value = fg;
					if (bgHex) bgHex.value = bg;
					if (accHex) accHex.value = acc;
				}
				if (fgPicker) fgPicker.value = fg;
				if (bgPicker) bgPicker.value = bg;
				if (accPicker) accPicker.value = acc;

				var fgRgb = hexToRgb(fg);
				var bgRgb = hexToRgb(bg);
				var accRgb = hexToRgb(acc);
				if (fgRgbEl) fgRgbEl.textContent = 'rgb(' + fgRgb.r + ', ' + fgRgb.g + ', ' + fgRgb.b + ')';
				if (bgRgbEl) bgRgbEl.textContent = 'rgb(' + bgRgb.r + ', ' + bgRgb.g + ', ' + bgRgb.b + ')';
				if (accRgbEl) accRgbEl.textContent = 'rgb(' + accRgb.r + ', ' + accRgb.g + ', ' + accRgb.b + ')';

				var ratio = contrastRatio(fg, bg);
				var ratioStr = ratio.toFixed(2) + ':1';
				if (ratioEl) ratioEl.textContent = ratioStr;

				var passAaNormal = ratio >= 4.5;
				var passAaLarge = ratio >= 3.0;
				var passAaaNormal = ratio >= 7.0;

				if (autoFixBtn) {
					if (!passAaNormal) {
						autoFixBtn.classList.add('is-visible');
					} else {
						autoFixBtn.classList.remove('is-visible');
					}
				}

				if (ratingEl) {
					if (passAaaNormal) ratingEl.textContent = 'AAA Contrast';
					else if (passAaNormal) ratingEl.textContent = 'AA Contrast';
					else if (passAaLarge) ratingEl.textContent = 'Large Text Only';
					else ratingEl.textContent = 'Low Contrast';
				}

				var btnTextColor = contrastRatio('#ffffff', acc) >= 4.5 ? '#ffffff' : '#0f172a';
				var btnRatio = contrastRatio(btnTextColor, acc);
				var btnPass = btnRatio >= 4.5;

				if (badgesEl) {
					var makeBadge = function(lbl, ok) {
						return '<span class="dnth-cbadge ' + (ok ? 'is-pass' : 'is-fail') + '">' + lbl + ': ' + (ok ? 'Pass' : 'Fail') + '</span>';
					};
					badgesEl.innerHTML =
						makeBadge('AA Normal (4.5:1)', passAaNormal) +
						makeBadge('AA Large (3:1)', passAaLarge) +
						makeBadge('AAA Normal (7:1)', passAaaNormal) +
						makeBadge('Button (' + btnRatio.toFixed(1) + ':1)', btnPass);
				}

				var hsl = hexToHsl(acc);
				var ultraTint = hslToHex(hsl.h, Math.min(90, Math.max(20, hsl.s)), 97);
				var softTint = hslToHex(hsl.h, Math.min(90, Math.max(20, hsl.s)), 93);
				var lightAccent = hslToHex(hsl.h, Math.min(90, hsl.s), 74);
				var deepAccent = hslToHex(hsl.h, hsl.s, Math.max(22, hsl.l - 14));
				var darkestAccent = hslToHex(hsl.h, hsl.s, Math.max(12, hsl.l - 26));
				var compAccent = hslToHex(hsl.h + 180, Math.min(85, Math.max(30, hsl.s)), Math.min(55, Math.max(35, hsl.l)));

				var bgLum = relLuminance(bg);
				var cardSurface = bgLum > 0.5 ? '#ffffff' : hslToHex(hexToHsl(bg).h, Math.min(25, hexToHsl(bg).s), Math.min(20, hexToHsl(bg).l + 6));
				if (stageEl) stageEl.style.background = bg;
				if (sampleCard) {
					sampleCard.style.background = cardSurface;
					sampleCard.style.borderColor = bgLum > 0.5 ? 'rgba(15, 23, 42, 0.12)' : 'rgba(255, 255, 255, 0.14)';
				}
				if (sampleTag) {
					sampleTag.style.background = softTint;
					sampleTag.style.color = deepAccent;
				}
				if (sampleHeading) sampleHeading.style.color = fg;
				if (sampleBody) sampleBody.style.color = fg;
				if (sampleBtn) {
					sampleBtn.style.background = acc;
					sampleBtn.style.color = btnTextColor;
				}

				var palette = [
					{ name: 'Surface', hex: bg },
					{ name: 'Text', hex: fg },
					{ name: 'Soft Tint', hex: softTint },
					{ name: 'Primary', hex: acc },
					{ name: 'Deep / Hover', hex: deepAccent }
				];

				if (swatchesEl) {
					swatchesEl.innerHTML = palette.map(function(item) {
						return '<div class="dnth-cswatch" data-hex="' + item.hex + '" title="Tap to copy ' + item.hex + '">' +
							'<div class="dnth-cswatch-chip" style="background:' + item.hex + ';"></div>' +
							'<span class="dnth-cswatch-label">' + item.name + '</span>' +
							'<span class="dnth-cswatch-hex">' + item.hex + '</span>' +
							'</div>';
					}).join('');

					swatchesEl.querySelectorAll('.dnth-cswatch').forEach(function(sw) {
						sw.addEventListener('click', function() {
							var hexVal = sw.getAttribute('data-hex');
							copyToClipboard(hexVal, function() {
								if (swatchToast) {
									swatchToast.textContent = 'Copied ' + hexVal + '!';
									setTimeout(function() { swatchToast.textContent = ''; }, 1400);
								}
							});
						});
					});
				}

				var outputCode = '';
				if (currentFormat === 'tailwind') {
					outputCode = [
						'// tailwind.config.js',
						'colors: {',
						"  surface: '" + bg + "',",
						"  ink: '" + fg + "',",
						'  brand: {',
						"    50: '" + ultraTint + "',",
						"    100: '" + softTint + "',",
						"    300: '" + lightAccent + "',",
						"    500: '" + acc + "',",
						"    700: '" + deepAccent + "',",
						"    900: '" + darkestAccent + "',",
						'  },',
						"  complement: '" + compAccent + "',",
						'}'
					].join('\n');
				} else if (currentFormat === 'scss') {
					outputCode = [
						'$color-bg: ' + bg + ';',
						'$color-text: ' + fg + ';',
						'$color-primary-50: ' + ultraTint + ';',
						'$color-primary-100: ' + softTint + ';',
						'$color-primary-300: ' + lightAccent + ';',
						'$color-primary: ' + acc + ';',
						'$color-primary-hover: ' + deepAccent + ';',
						'$color-primary-900: ' + darkestAccent + ';',
						'$color-complement: ' + compAccent + ';'
					].join('\n');
				} else {
					outputCode = [
						':root {',
						'  --color-bg: ' + bg + ';',
						'  --color-text: ' + fg + ';',
						'  --color-primary-50: ' + ultraTint + ';',
						'  --color-primary-100: ' + softTint + ';',
						'  --color-primary-300: ' + lightAccent + ';',
						'  --color-primary: ' + acc + ';',
						'  --color-primary-hover: ' + deepAccent + ';',
						'  --color-primary-900: ' + darkestAccent + ';',
						'  --color-complement: ' + compAccent + ';',
						'}'
					].join('\n');
				}

				if (codeOut) {
					codeOut.value = outputCode;
				}
			}

			themePresetBtns.forEach(function(btn) {
				btn.addEventListener('click', function() {
					var key = btn.getAttribute('data-theme');
					var preset = themePresets[key];
					if (!preset) return;
					themePresetBtns.forEach(function(b) { b.classList.remove('is-active'); });
					btn.classList.add('is-active');
					if (fgHex) fgHex.value = preset.fg;
					if (bgHex) bgHex.value = preset.bg;
					if (accHex) accHex.value = preset.acc;
					renderAll(true);
				});
			});

			visionTabs.forEach(function(tab) {
				tab.addEventListener('click', function() {
					visionTabs.forEach(function(t) { t.classList.remove('is-active'); });
					tab.classList.add('is-active');
					var mode = tab.getAttribute('data-vision');
					if (stageEl) {
						if (mode === 'protanopia') stageEl.style.filter = 'url(#dnth-filter-protanopia)';
						else if (mode === 'deuteranopia') stageEl.style.filter = 'url(#dnth-filter-deuteranopia)';
						else if (mode === 'tritanopia') stageEl.style.filter = 'url(#dnth-filter-tritanopia)';
						else stageEl.style.filter = 'none';
					}
				});
			});

			fmtTabs.forEach(function(tab) {
				tab.addEventListener('click', function() {
					fmtTabs.forEach(function(t) { t.classList.remove('is-active'); });
					tab.classList.add('is-active');
					currentFormat = tab.getAttribute('data-fmt') || 'css';
					renderAll(false);
				});
			});

			if (autoFixBtn && fgHex && bgHex) {
				autoFixBtn.addEventListener('click', function() {
					var fg = normalizeHex(fgHex.value, '#0f172a');
					var bg = normalizeHex(bgHex.value, '#f8fafc');
					var bgLum = relLuminance(bg);
					var fgHsl = hexToHsl(fg);
					var goDarker = bgLum > 0.18;

					var bestHex = fg;
					for (var step = 0; step <= 100; step++) {
						var candidateL = goDarker ? Math.max(0, fgHsl.l - step) : Math.min(100, fgHsl.l + step);
						var candidateHex = hslToHex(fgHsl.h, fgHsl.s, candidateL);
						if (contrastRatio(candidateHex, bg) >= 4.6) {
							bestHex = candidateHex;
							break;
						}
					}

					fgHex.value = bestHex;
					renderAll(true);
				});
			}

			if (fgPicker && fgHex) {
				fgPicker.addEventListener('input', function() { fgHex.value = fgPicker.value; renderAll(false); });
				fgHex.addEventListener('input', function() { renderAll(false); });
				fgHex.addEventListener('change', function() { renderAll(true); });
			}
			if (bgPicker && bgHex) {
				bgPicker.addEventListener('input', function() { bgHex.value = bgPicker.value; renderAll(false); });
				bgHex.addEventListener('input', function() { renderAll(false); });
				bgHex.addEventListener('change', function() { renderAll(true); });
			}
			if (accPicker && accHex) {
				accPicker.addEventListener('input', function() { accHex.value = accPicker.value; renderAll(false); });
				accHex.addEventListener('input', function() { renderAll(false); });
				accHex.addEventListener('change', function() { renderAll(true); });
			}

			if (swapBtn && fgHex && bgHex) {
				swapBtn.addEventListener('click', function() {
					var tmp = fgHex.value;
					fgHex.value = bgHex.value;
					bgHex.value = tmp;
					renderAll(true);
				});
			}

			if (randomBtn && accHex) {
				randomBtn.addEventListener('click', function() {
					var randHue = Math.floor(Math.random() * 360);
					accHex.value = hslToHex(randHue, 78, 42);
					renderAll(true);
				});
			}

			if (resetBtn) {
				resetBtn.addEventListener('click', function() {
					if (fgHex) fgHex.value = '#0f172a';
					if (bgHex) bgHex.value = '#f8fafc';
					if (accHex) accHex.value = '#0284c7';
					themePresetBtns.forEach(function(b) {
						b.classList.toggle('is-active', b.getAttribute('data-theme') === 'light-sky');
					});
					renderAll(true);
				});
			}

			if (copyBtn && codeOut) {
				copyBtn.addEventListener('click', function() {
					var val = codeOut.value;
					if (!val) return;
					copyToClipboard(val, function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Tokens';
						}, 1500);
					});
				});
			}

			if (dlBtn && codeOut) {
				dlBtn.addEventListener('click', function() {
					var ext = currentFormat === 'tailwind' ? 'js' : (currentFormat === 'scss' ? 'scss' : 'css');
					var blob = new Blob([codeOut.value], { type: 'text/plain;charset=utf-8' });
					var url = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = url;
					a.download = 'color-palette-tokens.' + ext;
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
				});
			}

			renderAll(true);
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();