<?php
/*
Template Name: Tool - Random Picker & Group Splitter
Description: Client-side random item/winner picker and balanced group splitter from a custom list with one-click copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
*
@package devnahian
*/

defined( 'ABSPATH' ) || exit;

$dnth_rpg_slug   = 'random_picker_group_splitter';
$dnth_rpg_option = 'dnth_tool_usage_' . $dnth_rpg_slug;
$dnth_rpg_base   = 3480;

if ( false === get_option( $dnth_rpg_option ) ) {
	add_option( $dnth_rpg_option, $dnth_rpg_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_rpg_usage'] ) && '1' === $_POST['dnth_bump_rpg_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_rpg_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_rpg_option, $dnth_rpg_base );
		if ( $current < $dnth_rpg_base ) {
			$current = $dnth_rpg_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_rpg_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'Random Picker & Group Splitter', 'devnahian' );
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
$server_rpg_count = max( $dnth_rpg_base, (int) get_option( $dnth_rpg_option, $dnth_rpg_base ) );
$rpg_usage_nonce  = wp_create_nonce( 'dnth_rpg_usage_nonce' );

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
				'Splits shuffled list items into balanced groups',
				'One-click result copy with zero server upload',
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
						'text'  => 'No. All shuffling and splitting run locally inside your browser; only an anonymous usage counter increments when you copy.',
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
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-rpg-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-rpg-card {
				padding: 18px;
			}
		}
		.dnth-rpg-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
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
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #f0f9ff;
			border: 1px solid #bae6fd;
			color: #0369a1;
		}
		.dnth-rpg-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-rpg-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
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
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-rpg-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-rpg-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-rpg-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-rpg-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 12px 14px;
		}
		.dnth-rpg-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-rpg-input,
		.dnth-rpg-textarea {
			width: 100%;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 600;
		}
		.dnth-rpg-input {
			height: 36px;
			padding: 0 10px;
			font-weight: 700;
		}
		.dnth-rpg-textarea {
			min-height: 165px;
			padding: 11px;
			line-height: 1.58;
			resize: vertical;
			font-family: inherit;
		}
		.dnth-rpg-input:focus,
		.dnth-rpg-textarea:focus,
		.dnth-rpg-out-area:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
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
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-rpg-btn-dark {
			padding: 9px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-rpg-btn-dark:hover {
			background: #0284c7;
		}
		.dnth-rpg-btn-light {
			padding: 9px 15px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-rpg-btn-light:hover {
			border-color: #0284c7;
			color: #0284c7;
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
		}
		.dnth-rpg-out-area {
			width: 100%;
			min-height: 280px;
			padding: 14px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.4px;
			line-height: 1.62;
			resize: vertical;
		}

		/* SEO & FAQ */
		.dnth-rpg-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-rpg-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-rpg-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-rpg-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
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

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-rpfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-rpfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-rpfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-rpfaq-item summary {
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
		.dnth-rpfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-rpfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-rpfaq-q-icon {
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
		.dnth-rpfaq-item[open] .dnth-rpfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-rpfaq-chevron {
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
		.dnth-rpfaq-item[open] .dnth-rpfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-rpfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-rpfaq-answer {
				padding: 0 16px 16px 18px;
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
			border-radius: 12px;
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
			<p><?php esc_html_e( 'Pick random items or split any list into balanced groups locally in your browser without code.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-rpg-wrap">
		<div class="dnth-container">
			<div class="dnth-rpg-card">
				<div class="dnth-rpg-topbar">
					<div class="dnth-rpg-pills">
						<span class="dnth-rpg-pill"><?php esc_html_e( 'Picker & Groups', 'devnahian' ); ?></span>
						<span class="dnth-rpg-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-rpg-pill is-green" title="<?php esc_attr_e( 'Total random picks or group splits copied', 'devnahian' ); ?>">
							<span class="dnth-rpg-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-rpg-usage-num"><?php echo esc_html( number_format_i18n( $server_rpg_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-rpg-note"><?php esc_html_e( 'Fair shuffle for picks & teams', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-rpg-grid">
					<div class="dnth-rpg-panel">
						<h2><?php esc_html_e( 'List & Options', 'devnahian' ); ?></h2>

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
							<button type="button" class="dnth-rpg-btn-dark" id="dnth-r-pick-btn">Pick Random</button>
							<button type="button" class="dnth-rpg-btn-light" id="dnth-r-group-btn">Split Groups</button>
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
							<li><strong><?php esc_html_e( 'Generate & Copy:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Click Pick Random or Split Groups, then copy the result.', 'devnahian' ); ?></li>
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
			var listEl = document.getElementById('dnth-r-list');
			var pickCntEl = document.getElementById('dnth-r-pick-cnt');
			var groupCntEl = document.getElementById('dnth-r-group-cnt');
			var pickBtn = document.getElementById('dnth-r-pick-btn');
			var groupBtn = document.getElementById('dnth-r-group-btn');
			var outEl = document.getElementById('dnth-r-output');
			var copyBtn = document.getElementById('dnth-r-copy-btn');
			var copyLabel = document.getElementById('dnth-r-copy-label');
			var usageNumEl = document.getElementById('dnth-rpg-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-rpg-faq details.dnth-rpfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $rpg_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_rpg_usage', '1');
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

			function getItems() {
				return String(listEl ? listEl.value : '')
					.split(/\r?\n/)
					.map(function(l) { return l.trim(); })
					.filter(function(l) { return l.length > 0; });
			}

			function shuffledCopy(arr) {
				var copy = arr.slice();
				for (var i = copy.length - 1; i > 0; i--) {
					var j = Math.floor(Math.random() * (i + 1));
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
				var gCount = Math.max(2, Math.min(items.length, parseInt(groupCntEl ? groupCntEl.value : 2, 10) || 2));
				if (items.length < 2) {
					outEl.value = 'Add at least 2 items to split into groups.';
					return;
				}
				var pools = shuffledCopy(items);
				var groups = Array.from({ length: gCount }, function() { return []; });
				pools.forEach(function(item, idx) {
					groups[idx % gCount].push(item);
				});

				outEl.value = groups.map(function(grp, idx) {
					return 'Group ' + (idx + 1) + ' (' + grp.length + '):\n• ' + grp.join('\n• ');
				}).join('\n\n');
			}

			if (pickBtn) pickBtn.addEventListener('click', runRandomPick);
			if (groupBtn) groupBtn.addEventListener('click', runGroupSplit);

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					bumpUsage();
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