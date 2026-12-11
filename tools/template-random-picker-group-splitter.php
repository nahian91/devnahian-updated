<?php
/**
 * Template Name: Tool - Random Picker & Group Splitter
 * Description: Client-side random item/winner picker, list shuffler, and balanced group splitter from a custom list with duplicate cleanup, one-click copy, mobile-first UI, accordion FAQ, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title )
	? $page_title
	: __( 'Random Picker & Group Splitter', 'devnahian' );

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
				'Picks one or multiple random items from a line-separated list',
				'Splits shuffled list items into balanced groups or shuffles entire list order',
				'Duplicate line cleaner and one-click result copy with zero server upload',
				'Browser-only utility for classrooms, teams, and giveaways',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'How does the random picker choose items?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It uses unbiased Fisher-Yates shuffling in your browser to select unique items from your non-empty lines without repeating the same line in a single draw.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'How are items distributed when splitting into groups?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Your list is shuffled first and then dealt round-robin across the requested number of groups so group sizes stay as balanced as possible.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I re-run a pick or group split if I want a different result?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. Click Pick Random or Split Groups anytime to generate a fresh shuffle.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my lists or names stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. All shuffling and splitting run locally inside your browser with zero server upload.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom web tools or WordPress development?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom web tools, interactive utilities, or WordPress development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-rpg-wrap {
			padding: 32px 0 84px;
			background:
				radial-gradient(circle at 12% 8%, rgba(14, 165, 233, 0.08), transparent 42%),
				radial-gradient(circle at 88% 18%, rgba(16, 185, 129, 0.07), transparent 40%),
				#f8fafc;
			color: #0f172a;
			overflow-x: clip;
		}
		@media (max-width: 640px) {
			.dnth-rpg-wrap {
				padding: 20px 0 68px;
			}
		}
		.dnth-rpg-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 26px;
			padding: 32px;
			box-shadow: 0 18px 44px -12px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 640px) {
			.dnth-rpg-card {
				padding: 16px;
				border-radius: 20px;
			}
		}
		.dnth-rpg-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #e2e8f0;
		}
		.dnth-rpg-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-rpg-pill {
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
		.dnth-rpg-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-rpg-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-rpg-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: stretch;
		}
		@media (max-width: 960px) {
			.dnth-rpg-grid {
				grid-template-columns: 1fr;
				gap: 18px;
			}
		}
		.dnth-rpg-panel {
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
			.dnth-rpg-panel {
				padding: 15px;
				border-radius: 16px;
				gap: 12px;
			}
		}
		.dnth-rpg-panel-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-rpg-panel h2 {
			margin: 0;
			font-size: 1.08rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-rpg-count-badge {
			font-size: 12px;
			font-weight: 700;
			color: #475569;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-rpg-field {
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
		.dnth-rpg-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-rpg-input,
		.dnth-rpg-textarea {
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
		.dnth-rpg-input {
			height: 40px;
			padding: 0 11px;
			font-weight: 700;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
		}
		.dnth-rpg-textarea {
			min-height: 165px;
			padding: 11px 12px;
			line-height: 1.58;
			resize: vertical;
		}
		.dnth-rpg-input:focus,
		.dnth-rpg-textarea:focus,
		.dnth-rpg-out-area:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
			box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.14);
		}
		.dnth-rpg-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-rpg-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-rpg-btn-row {
			display: flex;
			gap: 9px;
			flex-wrap: wrap;
		}
		@media (max-width: 480px) {
			.dnth-rpg-btn-row {
				width: 100%;
			}
		}
		.dnth-rpg-btn-dark {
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
			.dnth-rpg-btn-dark,
			.dnth-rpg-btn-light {
				flex: 1 1 auto;
				text-align: center;
			}
		}
		.dnth-rpg-btn-dark:hover {
			background: linear-gradient(135deg, #0369a1 0%, #0f172a 100%);
			transform: translateY(-1px);
		}
		.dnth-rpg-btn-light {
			padding: 9px 14px;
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
		.dnth-rpg-btn-light:hover {
			border-color: #0284c7;
			color: #0369a1;
			background: #f0f9ff;
		}
		.dnth-rpg-btn-light.is-copied {
			background: #15803d;
			border-color: #15803d;
			color: #ffffff;
		}
		.dnth-rpg-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-rpg-out-area {
			width: 100%;
			max-width: 100%;
			min-width: 0;
			box-sizing: border-box;
			min-height: 295px;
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
			.dnth-rpg-out-area {
				min-height: 235px;
				padding: 13px;
				font-size: 12px;
			}
		}
		.dnth-rpg-out-area:focus {
			border-color: #38bdf8;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
		}

		/* SEO & FAQ */
		.dnth-rpg-seo {
			margin-top: 32px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}
		.dnth-rpg-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
			gap: 20px;
		}
		.dnth-rpg-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 24px 26px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
		}
		@media (max-width: 640px) {
			.dnth-rpg-seo-card {
				padding: 18px;
				border-radius: 16px;
			}
		}
		.dnth-rpg-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.2rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-rpg-seo-card p,
		.dnth-rpg-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-rpg-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-rpg-seo-card ol,
		.dnth-rpg-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-rpg-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ */
		.dnth-rpfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-rpfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 15px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-rpfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 8px 20px rgba(2, 132, 199, 0.07);
		}
		.dnth-rpfaq-item summary {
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
			.dnth-rpfaq-item summary {
				font-size: 13.8px;
				padding: 14px;
			}
		}
		.dnth-rpfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-rpfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
			min-width: 0;
		}
		.dnth-rpfaq-q-icon {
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
		.dnth-rpfaq-item[open] .dnth-rpfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-rpfaq-chevron {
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
		.dnth-rpfaq-item[open] .dnth-rpfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-rpfaq-answer {
			padding: 0 18px 16px 61px;
		}
		@media (max-width: 600px) {
			.dnth-rpfaq-answer {
				padding: 0 15px 15px 15px;
			}
		}
		.dnth-rpfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-rpfaq-cta-box {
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
		.dnth-rpfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-rpfaq-cta-btn {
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
		.dnth-rpfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Pick random items, shuffle a list, or split entries into balanced groups locally in your browser without code.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-rpg-wrap">
		<div class="dnth-container">
			<div class="dnth-rpg-card">
				<div class="dnth-rpg-topbar">
					<div class="dnth-rpg-pills">
						<span class="dnth-rpg-pill"><?php esc_html_e( 'Picker & Groups Pro', 'devnahian' ); ?></span>
						<span class="dnth-rpg-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
					</div>
					<span class="dnth-rpg-note"><?php esc_html_e( 'Fair Fisher-Yates shuffle for picks & teams', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-rpg-grid">
					<div class="dnth-rpg-panel">
						<div class="dnth-rpg-panel-head">
							<h2><?php esc_html_e( 'List & Options', 'devnahian' ); ?></h2>
							<span class="dnth-rpg-count-badge" id="dnth-r-count-badge">6 items</span>
						</div>

						<div class="dnth-rpg-field">
							<label for="dnth-r-list"><?php esc_html_e( 'Items or Names (One Per Line)', 'devnahian' ); ?></label>
							<textarea id="dnth-r-list" class="dnth-rpg-textarea" aria-label="<?php esc_attr_e( 'Items or names list', 'devnahian' ); ?>"><?php echo esc_textarea( "Amina\nRafi\nNadia\nTariq\nSadia\nFahim" ); ?></textarea>
						</div>

						<div class="dnth-rpg-row-2">
							<div class="dnth-rpg-field">
								<label for="dnth-r-pick-cnt"><?php esc_html_e( 'Items to Pick', 'devnahian' ); ?></label>
								<input type="number" id="dnth-r-pick-cnt" class="dnth-rpg-input" min="1" max="500" value="2" />
							</div>
							<div class="dnth-rpg-field">
								<label for="dnth-r-group-cnt"><?php esc_html_e( 'Number of Groups', 'devnahian' ); ?></label>
								<input type="number" id="dnth-r-group-cnt" class="dnth-rpg-input" min="2" max="100" value="2" />
							</div>
						</div>

						<div class="dnth-rpg-btn-row">
							<button type="button" class="dnth-rpg-btn-dark" id="dnth-r-pick-btn"><?php esc_html_e( 'Pick Random', 'devnahian' ); ?></button>
							<button type="button" class="dnth-rpg-btn-light" id="dnth-r-group-btn"><?php esc_html_e( 'Split Groups', 'devnahian' ); ?></button>
							<button type="button" class="dnth-rpg-btn-light" id="dnth-r-shuffle-btn"><?php esc_html_e( 'Shuffle All', 'devnahian' ); ?></button>
							<button type="button" class="dnth-rpg-btn-light" id="dnth-r-dedupe-btn"><?php esc_html_e( 'Remove Duplicates', 'devnahian' ); ?></button>
						</div>
					</div>

					<div class="dnth-rpg-panel">
						<div class="dnth-rpg-out-head">
							<h2><?php esc_html_e( 'Result Output', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-rpg-btn-light" id="dnth-r-copy-btn">
								<span id="dnth-r-copy-label"><?php esc_html_e( 'Copy Result', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-r-output" class="dnth-rpg-out-area" aria-label="<?php esc_attr_e( 'Random pick or group split output', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-rpg-seo">
				<div class="dnth-rpg-seo-grid">
					<div class="dnth-rpg-seo-card">
						<h2><?php esc_html_e( 'How to Pick Random Items or Split Groups', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Enter Your List:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Type or paste one name or item per line in the input box.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Choose Pick Count or Group Count:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Set how many items to pick or how many groups to create.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Generate & Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Pick Random, Split Groups, or Shuffle All, then copy the result.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-rpg-seo-card">
						<h2><?php esc_html_e( 'Fair Selection Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Remove Blank or Duplicate Lines First:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Clean list entries before picking or splitting so every entry is represented as intended.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Adjust Group Count for Even Teams:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Pick a group count that divides smoothly when you want equal team sizes.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Share Results Right Away:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Copy the formatted picks or group list directly into your chat or doc.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-rpg-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-rpfaq-list" id="dnth-rpg-faq">
						<details class="dnth-rpfaq-item" open>
							<summary>
								<span class="dnth-rpfaq-q-left">
									<span class="dnth-rpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg>
									</span>
									<span><?php esc_html_e( 'How does the random picker choose items?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rpfaq-answer">
								<p><?php esc_html_e( 'It shuffles your non-empty lines in the browser and selects unique entries up to your chosen count.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rpfaq-item">
							<summary>
								<span class="dnth-rpfaq-q-left">
									<span class="dnth-rpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
									</span>
									<span><?php esc_html_e( 'How are items distributed when splitting into groups?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rpfaq-answer">
								<p><?php esc_html_e( 'Items are shuffled and distributed evenly across the requested number of groups.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rpfaq-item">
							<summary>
								<span class="dnth-rpfaq-q-left">
									<span class="dnth-rpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I re-run a pick or group split if I want a different result?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rpfaq-answer">
								<p><?php esc_html_e( 'Yes. Click Pick Random or Split Groups anytime to shuffle again.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rpfaq-item">
							<summary>
								<span class="dnth-rpfaq-q-left">
									<span class="dnth-rpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my lists or names stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rpfaq-answer">
								<p><?php esc_html_e( 'No. All shuffling and splitting run locally in your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-rpfaq-item">
							<summary>
								<span class="dnth-rpfaq-q-left">
									<span class="dnth-rpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom web tools or WordPress development?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-rpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-rpfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom web tools, interactive utilities, or WordPress development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-rpfaq-cta-box">
									<span class="dnth-rpfaq-cta-text"><?php esc_html_e( 'Need custom web tools or WordPress development?', 'devnahian' ); ?></span>
									<a href="<?php echo esc_url( $contact_page_url ); ?>" class="dnth-rpfaq-cta-btn">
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
			var listEl = document.getElementById('dnth-r-list');
			var countBadge = document.getElementById('dnth-r-count-badge');
			var pickCntEl = document.getElementById('dnth-r-pick-cnt');
			var groupCntEl = document.getElementById('dnth-r-group-cnt');
			var pickBtn = document.getElementById('dnth-r-pick-btn');
			var groupBtn = document.getElementById('dnth-r-group-btn');
			var shuffleBtn = document.getElementById('dnth-r-shuffle-btn');
			var dedupeBtn = document.getElementById('dnth-r-dedupe-btn');
			var outEl = document.getElementById('dnth-r-output');
			var copyBtn = document.getElementById('dnth-r-copy-btn');
			var copyLabel = document.getElementById('dnth-r-copy-label');
			var faqDetails = document.querySelectorAll('#dnth-rpg-faq details.dnth-rpfaq-item');

			faqDetails.forEach(function(detail) {
				detail.addEventListener('toggle', function() {
					if (detail.open) {
						faqDetails.forEach(function(other) {
							if (other !== detail && other.open) other.open = false;
						});
					}
				});
			});

			function getItems() {
				var items = String(listEl ? listEl.value : '')
					.split(/\r?\n/)
					.map(function(l) { return l.trim(); })
					.filter(function(l) { return l.length > 0; });
				if (countBadge) {
					countBadge.textContent = items.length + (items.length === 1 ? ' item' : ' items');
				}
				return items;
			}

			function secureRandomInt(maxExclusive) {
				if (window.crypto && window.crypto.getRandomValues) {
					var buf = new Uint32Array(1);
					window.crypto.getRandomValues(buf);
					return buf[0] % maxExclusive;
				}
				return Math.floor(Math.random() * maxExclusive);
			}

			function shuffledCopy(arr) {
				var copy = arr.slice();
				for (var i = copy.length - 1; i > 0; i--) {
					var j = secureRandomInt(i + 1);
					var tmp = copy[i];
					copy[i] = copy[j];
					copy[j] = tmp;
				}
				return copy;
			}

			function runRandomPick() {
				if (!outEl) return;
				var items = getItems();
				if (!items.length) {
					outEl.value = 'Enter at least one item on the left.';
					return;
				}
				var k = Math.max(1, Math.min(items.length, parseInt(pickCntEl ? pickCntEl.value : 1, 10) || 1));
				var picked = shuffledCopy(items).slice(0, k);
				outEl.value = 'Picked (' + k + ' of ' + items.length + '):\n' + picked.map(function(item, idx) {
					return (idx + 1) + '. ' + item;
				}).join('\n');
			}

			function runGroupSplit() {
				if (!outEl) return;
				var items = getItems();
				if (!items.length) {
					outEl.value = 'Enter at least one item on the left.';
					return;
				}
				if (items.length < 2) {
					outEl.value = 'Add at least 2 items to split into groups.';
					return;
				}
				var gCount = Math.max(2, Math.min(items.length, parseInt(groupCntEl ? groupCntEl.value : 2, 10) || 2));
				var pools = shuffledCopy(items);
				var groups = Array.from({ length: gCount }, function() { return []; });
				pools.forEach(function(item, idx) {
					groups[idx % gCount].push(item);
				});

				outEl.value = groups.map(function(grp, idx) {
					return 'Group ' + (idx + 1) + ' (' + grp.length + '):\n• ' + grp.join('\n• ');
				}).join('\n\n');
			}

			function runShuffleAll() {
				if (!outEl) return;
				var items = getItems();
				if (!items.length) {
					outEl.value = 'Enter at least one item on the left.';
					return;
				}
				var shuffled = shuffledCopy(items);
				outEl.value = 'Shuffled Order (' + shuffled.length + ' items):\n' + shuffled.map(function(item, idx) {
					return (idx + 1) + '. ' + item;
				}).join('\n');
			}

			function runRemoveDuplicates() {
				var items = getItems();
				var seen = {};
				var unique = [];
				items.forEach(function(item) {
					var key = item.toLowerCase();
					if (!seen[key]) {
						seen[key] = true;
						unique.push(item);
					}
				});
				if (listEl) listEl.value = unique.join('\n');
				getItems();
				runRandomPick();
			}

			if (listEl) listEl.addEventListener('input', getItems);
			if (pickBtn) pickBtn.addEventListener('click', runRandomPick);
			if (groupBtn) groupBtn.addEventListener('click', runGroupSplit);
			if (shuffleBtn) shuffleBtn.addEventListener('click', runShuffleAll);
			if (dedupeBtn) dedupeBtn.addEventListener('click', runRemoveDuplicates);

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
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

			runRandomPick();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();