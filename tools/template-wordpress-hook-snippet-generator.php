<?php
/**
 * Template Name: Tool - WordPress Hook & Snippet Generator
 * Description: Client-side WordPress functions.php hook and snippet builder for SVG uploads, post revision limits, Heartbeat control, XML-RPC disable, login error hardening, and admin cleanup with live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_wph_slug   = 'wp_hook_snippet_generator';
$dnth_wph_option = 'dnth_tool_usage_' . $dnth_wph_slug;
$dnth_wph_base   = 3290;

if ( false === get_option( $dnth_wph_option ) ) {
	add_option( $dnth_wph_option, $dnth_wph_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_wph_usage'] ) && '1' === $_POST['dnth_bump_wph_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_wph_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_wph_option, $dnth_wph_base );
		if ( $current < $dnth_wph_base ) {
			$current = $dnth_wph_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_wph_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'WordPress Hook & Snippet Generator', 'devnahian' );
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
$server_wph_count = max( $dnth_wph_base, (int) get_option( $dnth_wph_option, $dnth_wph_base ) );
$wph_usage_nonce  = wp_create_nonce( 'dnth_wph_usage_nonce' );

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
				'Toggleable WordPress hooks for SVG uploads, revisions, Heartbeat, and XML-RPC',
				'Generic login error messages and dashboard widget cleanup snippets',
				'One-click copy and PHP snippet file download',
				'Zero server upload browser-only WordPress utility',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'Where should I add generated WordPress PHP snippets?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Add snippets to a custom site-specific plugin or a child theme functions.php file rather than editing a parent theme directly.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Why limit post revisions in WordPress?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Capping post revisions (such as keeping the last 5) helps prevent database bloat on sites with frequent content edits.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Is enabling SVG uploads in WordPress safe?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Only allow SVG uploads from trusted administrators or editors, because raw SVG files are XML documents that can contain scripts if unsanitized.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my snippet selections sent to or stored on a server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Snippets are assembled locally in your browser; only a non-identifying usage counter increments when you copy or download.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom WordPress hooks or theme engineering?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom hooks, theme architecture, or WordPress performance work, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-wph-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-wph-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-wph-card {
				padding: 18px;
			}
		}
		.dnth-wph-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-wph-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wph-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 5px 12px;
			border-radius: 999px;
			font-size: 12px;
			font-weight: 700;
			background: #eff6ff;
			border: 1px solid #bfdbfe;
			color: #1d4ed8;
		}
		.dnth-wph-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-wph-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-wph-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-wph-grid {
			display: grid;
			grid-template-columns: 1.05fr 1fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-wph-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-wph-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 14px;
		}
		.dnth-wph-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wph-checks {
			display: flex;
			flex-direction: column;
			gap: 10px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			padding: 14px 16px;
		}
		.dnth-wph-check {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			font-size: 13px;
			line-height: 1.45;
			font-weight: 600;
			color: #334155;
			cursor: pointer;
		}
		.dnth-wph-check input {
			margin-top: 2px;
			accent-color: #0284c7;
			width: 15px;
			height: 15px;
			flex-shrink: 0;
			cursor: pointer;
		}
		.dnth-wph-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 12px;
		}
		@media (max-width: 560px) {
			.dnth-wph-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-wph-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 12px 14px;
		}
		.dnth-wph-field label {
			font-size: 12.5px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wph-input {
			width: 100%;
			height: 36px;
			padding: 0 10px;
			border-radius: 9px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 13px;
			font-weight: 700;
		}
		.dnth-wph-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}

		/* Output */
		.dnth-wph-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dnth-wph-btns {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wph-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
			transition: background 0.15s ease;
		}
		.dnth-wph-copy:hover {
			background: #0284c7;
		}
		.dnth-wph-copy.is-copied {
			background: #15803d;
		}
		.dnth-wph-dl {
			padding: 8px 13px;
			border-radius: 10px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-wph-dl:hover {
			border-color: #0284c7;
			color: #0284c7;
		}
		.dnth-wph-code {
			width: 100%;
			min-height: 410px;
			padding: 15px;
			border-radius: 14px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.62;
			resize: vertical;
		}
		.dnth-wph-code:focus {
			outline: none;
			border-color: #0284c7;
		}
		.dnth-wph-foot {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			flex-wrap: wrap;
			font-size: 12px;
			font-weight: 700;
			color: #64748b;
		}
		.dnth-wph-badge {
			padding: 3px 10px;
			border-radius: 999px;
			background: #dbeafe;
			color: #1d4ed8;
			font-size: 11.5px;
			font-weight: 800;
		}

		/* SEO & FAQ */
		.dnth-wph-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-wph-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-wph-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-wph-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wph-seo-card p,
		.dnth-wph-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-wph-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-wph-seo-card ol,
		.dnth-wph-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-wph-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-hfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-hfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-hfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-hfaq-item summary {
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
		.dnth-hfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-hfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-hfaq-q-icon {
			width: 30px;
			height: 30px;
			border-radius: 9px;
			background: #eff6ff;
			color: #1d4ed8;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.dnth-hfaq-item[open] .dnth-hfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-hfaq-chevron {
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
		.dnth-hfaq-item[open] .dnth-hfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-hfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-hfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-hfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-hfaq-cta-box {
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
		.dnth-hfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-hfaq-cta-btn {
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
		.dnth-hfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Assemble clean WordPress hooks and snippets for media uploads, revisions, Heartbeat, and hardening directly in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-wph-wrap">
		<div class="dnth-container">
			<div class="dnth-wph-card">
				<div class="dnth-wph-topbar">
					<div class="dnth-wph-pills">
						<span class="dnth-wph-pill"><?php esc_html_e( 'WordPress Hook Builder', 'devnahian' ); ?></span>
						<span class="dnth-wph-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-wph-pill is-green" title="<?php esc_attr_e( 'Total WordPress snippets generated', 'devnahian' ); ?>">
							<span class="dnth-wph-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-wph-usage-num"><?php echo esc_html( number_format_i18n( $server_wph_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-wph-note"><?php esc_html_e( 'Paste into child theme functions.php or custom plugin', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-wph-grid">
					<div class="dnth-wph-panel">
						<h2><?php esc_html_e( 'Select WordPress Snippets', 'devnahian' ); ?></h2>

						<div class="dnth-wph-checks">
							<label class="dnth-wph-check">
								<input type="checkbox" id="dnth-h-svg" checked />
								<span><?php esc_html_e( 'Allow SVG uploads in Media Library (upload_mimes)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wph-check">
								<input type="checkbox" id="dnth-h-revisions" checked />
								<span><?php esc_html_e( 'Limit post revisions count (wp_revisions_to_keep)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wph-check">
								<input type="checkbox" id="dnth-h-xmlrpc" checked />
								<span><?php esc_html_e( 'Disable XML-RPC endpoint (xmlrpc_enabled)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wph-check">
								<input type="checkbox" id="dnth-h-login-err" checked />
								<span><?php esc_html_e( 'Use generic login error message on failed sign-in (login_errors)', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wph-check">
								<input type="checkbox" id="dnth-h-heartbeat" />
								<span><?php esc_html_e( 'Throttle WordPress Heartbeat interval on admin/editor screens', 'devnahian' ); ?></span>
							</label>
							<label class="dnth-wph-check">
								<input type="checkbox" id="dnth-h-cleanup-head" />
								<span><?php esc_html_e( 'Remove WordPress generator meta tag and WLW manifest link', 'devnahian' ); ?></span>
							</label>
						</div>

						<div class="dnth-wph-row-2">
							<div class="dnth-wph-field">
								<label for="dnth-h-rev-num"><?php esc_html_e( 'Max Revisions Kept', 'devnahian' ); ?></label>
								<input type="number" id="dnth-h-rev-num" class="dnth-wph-input" min="0" max="50" value="5" />
							</div>
							<div class="dnth-wph-field">
								<label for="dnth-h-hb-sec"><?php esc_html_e( 'Heartbeat Interval (sec)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-h-hb-sec" class="dnth-wph-input" min="15" max="120" step="5" value="60" />
							</div>
						</div>
					</div>

					<div class="dnth-wph-panel">
						<div class="dnth-wph-out-head">
							<h2><?php esc_html_e( 'Generated PHP Snippet', 'devnahian' ); ?></h2>
							<div class="dnth-wph-btns">
								<button type="button" class="dnth-wph-copy" id="dnth-h-copy-btn">
									<span id="dnth-h-copy-label"><?php esc_html_e( 'Copy PHP', 'devnahian' ); ?></span>
								</button>
								<button type="button" class="dnth-wph-dl" id="dnth-h-dl-btn"><?php esc_html_e( 'Download .PHP', 'devnahian' ); ?></button>
							</div>
						</div>

						<textarea id="dnth-h-output" class="dnth-wph-code" aria-label="<?php esc_attr_e( 'Generated WordPress PHP code', 'devnahian' ); ?>"></textarea>

						<div class="dnth-wph-foot">
							<span id="dnth-h-stats">0 hooks selected</span>
							<span class="dnth-wph-badge">PHP 8+ Ready</span>
						</div>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-wph-seo">
				<div class="dnth-wph-seo-grid">
					<div class="dnth-wph-seo-card">
						<h2><?php esc_html_e( 'How to Add WordPress Hooks Safely', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Pick Only Needed Snippets:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Toggle the hooks you need and adjust revision or Heartbeat values to fit your workflow.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Place in Child Theme or Custom Plugin:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Paste the code into a child theme functions.php file or a custom code plugin so theme updates do not overwrite it.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Test Admin & Media Flows:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Verify media uploads, post saving, and login behavior after adding snippets.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-wph-seo-card">
						<h2><?php esc_html_e( 'WordPress Hook Maintenance Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Keep Snippets Modular:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Avoid stacking dozens of unrelated tweaks blindly; keep only rules that solve a real need.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Check Plugin Compatibility:', 'devnahian' ); ?></strong> <?php esc_html_e( 'If a plugin relies on XML-RPC or standard Heartbeat timing, test before disabling them.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Maintain Site Backups:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Always keep a recent backup or staging copy before deploying PHP changes.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-wph-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-hfaq-list" id="dnth-wph-faq">
						<details class="dnth-hfaq-item" open>
							<summary>
								<span class="dnth-hfaq-q-left">
									<span class="dnth-hfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Where should I add generated WordPress PHP snippets?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-hfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-hfaq-answer">
								<p><?php esc_html_e( 'Add snippets to a custom plugin or child theme functions.php file rather than modifying a parent theme directly.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-hfaq-item">
							<summary>
								<span class="dnth-hfaq-q-left">
									<span class="dnth-hfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
									</span>
									<span><?php esc_html_e( 'Why limit post revisions in WordPress?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-hfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-hfaq-answer">
								<p><?php esc_html_e( 'Limiting post revisions helps keep database tables lighter on active sites with frequent edits.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-hfaq-item">
							<summary>
								<span class="dnth-hfaq-q-left">
									<span class="dnth-hfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
									</span>
									<span><?php esc_html_e( 'Is enabling SVG uploads in WordPress safe?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-hfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-hfaq-answer">
								<p><?php esc_html_e( 'Only allow SVG uploads for trusted roles and sanitize SVG files before use since raw SVGs can contain scripts.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-hfaq-item">
							<summary>
								<span class="dnth-hfaq-q-left">
									<span class="dnth-hfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my snippet selections sent to or stored on a server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-hfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-hfaq-answer">
								<p><?php esc_html_e( 'No. Snippets are assembled locally in your browser; only a non-identifying usage counter updates on copy or download.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-hfaq-item">
							<summary>
								<span class="dnth-hfaq-q-left">
									<span class="dnth-hfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom WordPress hooks or theme engineering?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-hfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-hfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom hooks, theme architecture, or WordPress performance work, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-hfaq-cta-box">
									<span class="dnth-hfaq-cta-text"><?php esc_html_e( 'Need custom WordPress hooks or theme development?', 'devnahian' ); ?></span>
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
			var svgChk = document.getElementById('dnth-h-svg');
			var revChk = document.getElementById('dnth-h-revisions');
			var xmlChk = document.getElementById('dnth-h-xmlrpc');
			var errChk = document.getElementById('dnth-h-login-err');
			var hbChk = document.getElementById('dnth-h-heartbeat');
			var headChk = document.getElementById('dnth-h-cleanup-head');
			var revNum = document.getElementById('dnth-h-rev-num');
			var hbSec = document.getElementById('dnth-h-hb-sec');

			var outEl = document.getElementById('dnth-h-output');
			var copyBtn = document.getElementById('dnth-h-copy-btn');
			var copyLabel = document.getElementById('dnth-h-copy-label');
			var dlBtn = document.getElementById('dnth-h-dl-btn');
			var statsEl = document.getElementById('dnth-h-stats');
			var usageNumEl = document.getElementById('dnth-wph-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-wph-faq details.dnth-hfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $wph_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_wph_usage', '1');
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

			function buildPhp() {
				var blocks = ['<?php'];
				var count = 0;

				if (svgChk && svgChk.checked) {
					count++;
					blocks.push([
						'// Allow SVG uploads',
						"add_filter( 'upload_mimes', function( \$mimes ) {",
						"  \$mimes['svg'] = 'image/svg+xml';",
						'  return $mimes;',
						'} );'
					].join('\n'));
				}

				if (revChk && revChk.checked) {
					count++;
					var keep = Math.max(0, Math.min(50, parseInt(revNum ? revNum.value : 5, 10) || 0));
					blocks.push([
						'// Limit post revisions',
						"add_filter( 'wp_revisions_to_keep', function() {",
						'  return ' + keep + ';',
						'} );'
					].join('\n'));
				}

				if (xmlChk && xmlChk.checked) {
					count++;
					blocks.push([
						'// Disable XML-RPC',
						"add_filter( 'xmlrpc_enabled', '__return_false' );"
					].join('\n'));
				}

				if (errChk && errChk.checked) {
					count++;
					blocks.push([
						'// Generic login error message',
						"add_filter( 'login_errors', function() {",
						"  return 'Invalid credentials.';",
						'} );'
					].join('\n'));
				}

				if (hbChk && hbChk.checked) {
					count++;
					var interval = Math.max(15, Math.min(120, parseInt(hbSec ? hbSec.value : 60, 10) || 60));
					blocks.push([
						'// Throttle WordPress Heartbeat interval',
						"add_filter( 'heartbeat_settings', function( \$settings ) {",
						'  $settings[\'interval\'] = ' + interval + ';',
						'  return $settings;',
						'} );'
					].join('\n'));
				}

				if (headChk && headChk.checked) {
					count++;
					blocks.push([
						'// Clean up head meta links',
						"remove_action( 'wp_head', 'wp_generator' );",
						"remove_action( 'wp_head', 'wlwmanifest_link' );"
					].join('\n'));
				}

				if (outEl) {
					outEl.value = count > 0 ? blocks.join('\n\n') : '<?php\n// Select at least one snippet option on the left.';
				}
				if (statsEl) {
					statsEl.textContent = count + (count === 1 ? ' snippet active' : ' snippets active');
				}
			}

			[svgChk, revChk, xmlChk, errChk, hbChk, headChk, revNum, hbSec].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.type === 'checkbox' ? 'change' : 'input', buildPhp);
			});

			if (copyBtn && outEl) {
				copyBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy PHP';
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

			if (dlBtn && outEl) {
				dlBtn.addEventListener('click', function() {
					if (!outEl.value) return;
					bumpUsage();
					var blob = new Blob([outEl.value], { type: 'text/plain;charset=utf-8' });
					var u = URL.createObjectURL(blob);
					var a = document.createElement('a');
					a.href = u;
					a.download = 'wp-custom-snippets.php';
					document.body.appendChild(a);
					a.click();
					document.body.removeChild(a);
					URL.revokeObjectURL(u);
				});
			}

			buildPhp();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();