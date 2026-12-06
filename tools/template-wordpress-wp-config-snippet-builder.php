<?php
/**
 * Template Name: Tool - WordPress wp-config.php Snippet Builder
 * Description: Client-side WordPress wp-config.php constant snippet generator for debugging, memory limits, revisions, autosave, and trash retention with one-click copy, live usage counter, 5-item single-open FAQ with CTA, theme-matched breadcrumb, and SEO schema.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_wpc_slug   = 'wp_config_snippet_builder';
$dnth_wpc_option = 'dnth_tool_usage_' . $dnth_wpc_slug;
$dnth_wpc_base   = 2390;

if ( false === get_option( $dnth_wpc_option ) ) {
	add_option( $dnth_wpc_option, $dnth_wpc_base, '', 'no' );
}

if ( isset( $_POST['dnth_bump_wpc_usage'] ) && '1' === $_POST['dnth_bump_wpc_usage'] ) {
	if ( isset( $_POST['nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'dnth_wpc_usage_nonce' ) ) {
		$added   = isset( $_POST['added'] ) ? absint( wp_unslash( $_POST['added'] ) ) : 1;
		$current = (int) get_option( $dnth_wpc_option, $dnth_wpc_base );
		if ( $current < $dnth_wpc_base ) {
			$current = $dnth_wpc_base;
		}
		if ( $added > 0 && $added <= 50 ) {
			$updated = $current + $added;
			update_option( $dnth_wpc_option, $updated, false );
			wp_send_json_success( array( 'total' => $updated ) );
		}
		wp_send_json_success( array( 'total' => $current ) );
	}
	wp_send_json_error();
}

get_header();

$current_page_id = (int) get_queried_object_id();
$page_title      = get_the_title( $current_page_id );
$display_title   = '' !== trim( (string) $page_title ) ? $page_title : __( 'WordPress wp-config.php Snippet Builder', 'devnahian' );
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
$server_wpc_count = max( $dnth_wpc_base, (int) get_option( $dnth_wpc_option, $dnth_wpc_base ) );
$wpc_usage_nonce  = wp_create_nonce( 'dnth_wpc_usage_nonce' );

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
				'Generates WP_DEBUG, WP_DEBUG_LOG, and WP_DEBUG_DISPLAY constants safely',
				'Configures WP_MEMORY_LIMIT and WP_MAX_MEMORY_LIMIT values',
				'Sets WP_POST_REVISIONS, AUTOSAVE_INTERVAL, and EMPTY_TRASH_DAYS',
				'Zero server upload browser-only WordPress configuration snippet builder',
			),
		),
		array(
			'@type'      => 'FAQPage',
			'mainEntity' => array(
				array(
					'@type'          => 'Question',
					'name'           => 'Where in wp-config.php should I paste these constants?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Paste them above the /* That\'s all, stop editing! Happy publishing. */ line and below the database credentials.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Should WP_DEBUG_DISPLAY stay enabled on a live production site?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Usually no. On live sites it is safer to log errors to wp-content/debug.log rather than displaying errors on screen.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can increasing WP_MEMORY_LIMIT override hosting limits?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'It raises WordPress\'s requested PHP memory up to the maximum allowed by your server or PHP configuration.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Are my wp-config.php settings stored on this server?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'No. Snippet generation runs locally inside your browser; only an anonymous usage counter increments when you copy.',
					),
				),
				array(
					'@type'          => 'Question',
					'name'           => 'Can I request custom WordPress maintenance or development help?',
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => 'Yes. If you need custom WordPress configuration, performance tuning, or development, reach out via the contact page.',
					),
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<style>
		.dnth-wpc-wrap {
			padding: 36px 0 88px;
			background: #f8fafc;
			color: #0f172a;
		}
		.dnth-wpc-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 24px;
			padding: 30px;
			box-shadow: 0 12px 34px rgba(15, 23, 42, 0.05);
		}
		@media (max-width: 640px) {
			.dnth-wpc-card {
				padding: 18px;
			}
		}
		.dnth-wpc-topbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			padding-bottom: 18px;
			margin-bottom: 22px;
			border-bottom: 1px solid #f1f5f9;
		}
		.dnth-wpc-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dnth-wpc-pill {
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
		.dnth-wpc-pill.is-green {
			background: #ecfdf5;
			border-color: #a7f3d0;
			color: #047857;
		}
		.dnth-wpc-dot {
			width: 8px;
			height: 8px;
			border-radius: 999px;
			background: #10b981;
			box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
		}
		.dnth-wpc-note {
			font-size: 12.5px;
			font-weight: 600;
			color: #64748b;
		}

		/* Grid */
		.dnth-wpc-grid {
			display: grid;
			grid-template-columns: 1fr 1.15fr;
			gap: 24px;
			align-items: start;
		}
		@media (max-width: 960px) {
			.dnth-wpc-grid {
				grid-template-columns: 1fr;
			}
		}
		.dnth-wpc-panel {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			gap: 13px;
		}
		.dnth-wpc-panel h2 {
			margin: 0;
			font-size: 1.06rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wpc-row-2 {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 10px;
		}
		@media (max-width: 560px) {
			.dnth-wpc-row-2 {
				grid-template-columns: 1fr;
			}
		}
		.dnth-wpc-field {
			display: flex;
			flex-direction: column;
			gap: 5px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 12px;
		}
		.dnth-wpc-field label {
			font-size: 12px;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wpc-input,
		.dnth-wpc-select {
			width: 100%;
			height: 35px;
			padding: 0 10px;
			border-radius: 8px;
			border: 1px solid #cbd5e1;
			background: #f8fafc;
			color: #0f172a;
			font-size: 12.8px;
			font-weight: 600;
		}
		.dnth-wpc-input:focus,
		.dnth-wpc-select:focus {
			outline: none;
			background: #ffffff;
			border-color: #0284c7;
		}
		.dnth-wpc-check {
			display: flex;
			align-items: center;
			gap: 8px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 10px 12px;
			font-size: 12.6px;
			font-weight: 700;
			color: #0f172a;
			cursor: pointer;
		}
		.dnth-wpc-check input {
			width: 16px;
			height: 16px;
			accent-color: #0284c7;
		}
		.dnth-wpc-out-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.dnth-wpc-copy {
			padding: 8px 15px;
			border-radius: 10px;
			border: none;
			background: #0f172a;
			color: #ffffff;
			font-size: 12.5px;
			font-weight: 700;
			cursor: pointer;
		}
		.dnth-wpc-copy:hover {
			background: #0284c7;
		}
		.dnth-wpc-copy.is-copied {
			background: #15803d;
		}
		.dnth-wpc-code {
			width: 100%;
			min-height: 330px;
			padding: 14px;
			border-radius: 13px;
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
			font-size: 12.2px;
			line-height: 1.62;
			resize: vertical;
		}

		/* SEO & FAQ */
		.dnth-wpc-seo {
			margin-top: 36px;
			display: flex;
			flex-direction: column;
			gap: 24px;
		}
		.dnth-wpc-seo-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
			gap: 22px;
		}
		.dnth-wpc-seo-card {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 18px;
			padding: 26px 28px;
			box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
		}
		.dnth-wpc-seo-card h2 {
			margin: 0 0 12px;
			font-size: 1.22rem;
			font-weight: 800;
			color: #0f172a;
		}
		.dnth-wpc-seo-card p,
		.dnth-wpc-seo-card li {
			font-size: 0.95rem;
			line-height: 1.7;
			color: #475569;
		}
		.dnth-wpc-seo-card p {
			margin: 0 0 12px;
		}
		.dnth-wpc-seo-card ol,
		.dnth-wpc-seo-card ul {
			margin: 0;
			padding-left: 20px;
		}
		.dnth-wpc-seo-card li + li {
			margin-top: 8px;
		}

		/* Single-Open 5-Item Accordion FAQ with Proper Icons */
		.dnth-wpfaq-list {
			display: flex;
			flex-direction: column;
			gap: 12px;
		}
		.dnth-wpfaq-item {
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			background: #f8fafc;
			overflow: hidden;
			transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
		}
		.dnth-wpfaq-item[open] {
			background: #ffffff;
			border-color: #7dd3fc;
			box-shadow: 0 6px 18px rgba(2, 132, 199, 0.06);
		}
		.dnth-wpfaq-item summary {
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
		.dnth-wpfaq-item summary::-webkit-details-marker {
			display: none;
		}
		.dnth-wpfaq-q-left {
			display: flex;
			align-items: center;
			gap: 11px;
		}
		.dnth-wpfaq-q-icon {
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
		.dnth-wpfaq-item[open] .dnth-wpfaq-q-icon {
			background: #0284c7;
			color: #ffffff;
		}
		.dnth-wpfaq-chevron {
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
		.dnth-wpfaq-item[open] .dnth-wpfaq-chevron {
			transform: rotate(180deg);
			background: #0f172a;
			border-color: #0f172a;
			color: #ffffff;
		}
		.dnth-wpfaq-answer {
			padding: 0 18px 16px 59px;
		}
		@media (max-width: 600px) {
			.dnth-wpfaq-answer {
				padding: 0 16px 16px 18px;
			}
		}
		.dnth-wpfaq-answer p {
			margin: 0;
			font-size: 13.8px;
			line-height: 1.68;
			color: #475569;
		}
		.dnth-wpfaq-cta-box {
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
		.dnth-wpfaq-cta-text {
			font-size: 13.5px;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-wpfaq-cta-btn {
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
		.dnth-wpfaq-cta-btn:hover {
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
			<p><?php esc_html_e( 'Generate wp-config.php constants for debugging, memory limits, revisions, and autosave locally in your browser.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-wpc-wrap">
		<div class="dnth-container">
			<div class="dnth-wpc-card">
				<div class="dnth-wpc-topbar">
					<div class="dnth-wpc-pills">
						<span class="dnth-wpc-pill"><?php esc_html_e( 'wp-config.php Constants', 'devnahian' ); ?></span>
						<span class="dnth-wpc-pill is-green"><?php esc_html_e( '100% Client-Side • Zero Upload', 'devnahian' ); ?></span>
						<span class="dnth-wpc-pill is-green" title="<?php esc_attr_e( 'Total snippets copied', 'devnahian' ); ?>">
							<span class="dnth-wpc-dot" aria-hidden="true"></span>
							<span><?php esc_html_e( 'Used', 'devnahian' ); ?> <strong id="dnth-wpc-usage-num"><?php echo esc_html( number_format_i18n( $server_wpc_count ) ); ?>+</strong> <?php esc_html_e( 'times', 'devnahian' ); ?></span>
						</span>
					</div>
					<span class="dnth-wpc-note"><?php esc_html_e( 'Debug, memory, revisions & autosave', 'devnahian' ); ?></span>
				</div>

				<!-- Workspace -->
				<div class="dnth-wpc-grid">
					<div class="dnth-wpc-panel">
						<h2><?php esc_html_e( 'Configuration Options', 'devnahian' ); ?></h2>

						<div class="dnth-wpc-row-2">
							<div class="dnth-wpc-field">
								<label for="dnth-w-mem"><?php esc_html_e( 'WP_MEMORY_LIMIT', 'devnahian' ); ?></label>
								<select id="dnth-w-mem" class="dnth-wpc-select">
									<option value="128M">128M</option>
									<option value="256M" selected>256M</option>
									<option value="512M">512M</option>
								</select>
							</div>
							<div class="dnth-wpc-field">
								<label for="dnth-w-rev"><?php esc_html_e( 'WP_POST_REVISIONS', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-rev" class="dnth-wpc-input" min="0" max="100" value="5" />
							</div>
						</div>

						<div class="dnth-wpc-row-2">
							<div class="dnth-wpc-field">
								<label for="dnth-w-auto"><?php esc_html_e( 'AUTOSAVE_INTERVAL (sec)', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-auto" class="dnth-wpc-input" min="15" max="3600" value="120" />
							</div>
							<div class="dnth-wpc-field">
								<label for="dnth-w-trash"><?php esc_html_e( 'EMPTY_TRASH_DAYS', 'devnahian' ); ?></label>
								<input type="number" id="dnth-w-trash" class="dnth-wpc-input" min="0" max="365" value="14" />
							</div>
						</div>

						<label class="dnth-wpc-check">
							<input type="checkbox" id="dnth-w-debug" />
							<span><?php esc_html_e( 'Enable WP_DEBUG (true)', 'devnahian' ); ?></span>
						</label>

						<label class="dnth-wpc-check">
							<input type="checkbox" id="dnth-w-debug-log" checked />
							<span><?php esc_html_e( 'Log errors to wp-content/debug.log (WP_DEBUG_LOG)', 'devnahian' ); ?></span>
						</label>

						<label class="dnth-wpc-check">
							<input type="checkbox" id="dnth-w-debug-disp" />
							<span><?php esc_html_e( 'Display errors on screen (WP_DEBUG_DISPLAY)', 'devnahian' ); ?></span>
						</label>
					</div>

					<div class="dnth-wpc-panel">
						<div class="dnth-wpc-out-head">
							<h2><?php esc_html_e( 'Generated wp-config.php Snippet', 'devnahian' ); ?></h2>
							<button type="button" class="dnth-wpc-copy" id="dnth-w-copy-btn">
								<span id="dnth-w-copy-label"><?php esc_html_e( 'Copy Snippet', 'devnahian' ); ?></span>
							</button>
						</div>
						<textarea id="dnth-w-code" class="dnth-wpc-code" aria-label="<?php esc_attr_e( 'Generated wp-config.php PHP constants', 'devnahian' ); ?>"></textarea>
					</div>
				</div>
			</div>

			<!-- SEO & FAQ -->
			<div class="dnth-wpc-seo">
				<div class="dnth-wpc-seo-grid">
					<div class="dnth-wpc-seo-card">
						<h2><?php esc_html_e( 'How to Use wp-config.php Constants', 'devnahian' ); ?></h2>
						<ol>
							<li><strong><?php esc_html_e( 'Select Limits & Revisions:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Choose memory limit, post revision count, autosave interval, and trash days.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Set Debug Flags Safely:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Toggle WP_DEBUG, WP_DEBUG_LOG, and WP_DEBUG_DISPLAY based on your environment.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Backup & Paste Carefully:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Back up wp-config.php first, then paste above the "stop editing" comment.', 'devnahian' ); ?></li>
						</ol>
					</div>

					<div class="dnth-wpc-seo-card">
						<h2><?php esc_html_e( 'wp-config.php Safety Tips', 'devnahian' ); ?></h2>
						<ul>
							<li><strong><?php esc_html_e( 'Always Keep a Backup First:', 'devnahian' ); ?></strong> <?php esc_html_e( 'A syntax typo in wp-config.php can affect site loading, so back up before editing.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Avoid Duplicate define() Keys:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Check if a constant is already defined further up in wp-config.php before adding it.', 'devnahian' ); ?></li>
							<li><strong><?php esc_html_e( 'Turn Off Verbose Debug After Fixes:', 'devnahian' ); ?></strong> <?php esc_html_e( 'Disable debugging flags once troubleshooting is complete.', 'devnahian' ); ?></li>
						</ul>
					</div>
				</div>

				<!-- 5-Item Single-Open Accordion FAQ -->
				<div class="dnth-wpc-seo-card">
					<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
					<div class="dnth-wpfaq-list" id="dnth-wpc-faq">
						<details class="dnth-wpfaq-item" open>
							<summary>
								<span class="dnth-wpfaq-q-left">
									<span class="dnth-wpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
									</span>
									<span><?php esc_html_e( 'Where in wp-config.php should I paste these constants?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wpfaq-answer">
								<p><?php esc_html_e( 'Paste them above the /* That\'s all, stop editing! Happy publishing. */ line.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wpfaq-item">
							<summary>
								<span class="dnth-wpfaq-q-left">
									<span class="dnth-wpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
									</span>
									<span><?php esc_html_e( 'Should WP_DEBUG_DISPLAY stay enabled on a live production site?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wpfaq-answer">
								<p><?php esc_html_e( 'Generally no. Logging to debug.log is safer on live sites than showing errors on screen.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wpfaq-item">
							<summary>
								<span class="dnth-wpfaq-q-left">
									<span class="dnth-wpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/></svg>
									</span>
									<span><?php esc_html_e( 'Can increasing WP_MEMORY_LIMIT override hosting limits?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wpfaq-answer">
								<p><?php esc_html_e( 'It requests more memory for WordPress up to the maximum allowed by your server setup.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wpfaq-item">
							<summary>
								<span class="dnth-wpfaq-q-left">
									<span class="dnth-wpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
									</span>
									<span><?php esc_html_e( 'Are my wp-config.php settings stored on this server?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wpfaq-answer">
								<p><?php esc_html_e( 'No. Snippet generation runs locally inside your browser with zero server upload.', 'devnahian' ); ?></p>
							</div>
						</details>

						<details class="dnth-wpfaq-item">
							<summary>
								<span class="dnth-wpfaq-q-left">
									<span class="dnth-wpfaq-q-icon" aria-hidden="true">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
									</span>
									<span><?php esc_html_e( 'Can I request custom WordPress maintenance or development help?', 'devnahian' ); ?></span>
								</span>
								<span class="dnth-wpfaq-chevron" aria-hidden="true">
									<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
								</span>
							</summary>
							<div class="dnth-wpfaq-answer">
								<p><?php esc_html_e( 'Yes. If you need custom WordPress configuration, performance tuning, or development, reach out via the contact page.', 'devnahian' ); ?></p>
								<div class="dnth-wpfaq-cta-box">
									<span class="dnth-wpfaq-cta-text"><?php esc_html_e( 'Need custom WordPress setup or tuning?', 'devnahian' ); ?></span>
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
			var memEl = document.getElementById('dnth-w-mem');
			var revEl = document.getElementById('dnth-w-rev');
			var autoEl = document.getElementById('dnth-w-auto');
			var trashEl = document.getElementById('dnth-w-trash');
			var debugEl = document.getElementById('dnth-w-debug');
			var debugLogEl = document.getElementById('dnth-w-debug-log');
			var debugDispEl = document.getElementById('dnth-w-debug-disp');
			var codeEl = document.getElementById('dnth-w-code');
			var copyBtn = document.getElementById('dnth-w-copy-btn');
			var copyLabel = document.getElementById('dnth-w-copy-label');
			var usageNumEl = document.getElementById('dnth-wpc-usage-num');
			var faqDetails = document.querySelectorAll('#dnth-wpc-faq details.dnth-wpfaq-item');

			var tracked = false;
			var trackUrl = <?php echo wp_json_encode( $page_permalink ); ?>;
			var trackNonce = <?php echo wp_json_encode( $wpc_usage_nonce ); ?>;

			function bumpUsage() {
				if (tracked) return;
				tracked = true;
				var fd = new URLSearchParams();
				fd.append('dnth_bump_wpc_usage', '1');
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

			function renderConfig() {
				if (!codeEl) return;
				var mem = (memEl ? memEl.value : '256M') || '256M';
				var rev = Math.max(0, parseInt(revEl ? revEl.value : 5, 10) || 0);
				var auto = Math.max(15, parseInt(autoEl ? autoEl.value : 120, 10) || 120);
				var trash = Math.max(0, parseInt(trashEl ? trashEl.value : 14, 10) || 0);
				var dbg = debugEl && debugEl.checked ? 'true' : 'false';
				var dbgLog = debugLogEl && debugLogEl.checked ? 'true' : 'false';
				var dbgDisp = debugDispEl && debugDispEl.checked ? 'true' : 'false';

				codeEl.value = [
					'define( \'WP_MEMORY_LIMIT\', \'' + mem + '\' );',
					'define( \'WP_POST_REVISIONS\', ' + rev + ' );',
					'define( \'AUTOSAVE_INTERVAL\', ' + auto + ' );',
					'define( \'EMPTY_TRASH_DAYS\', ' + trash + ' );',
					'define( \'WP_DEBUG\', ' + dbg + ' );',
					'define( \'WP_DEBUG_LOG\', ' + dbgLog + ' );',
					'define( \'WP_DEBUG_DISPLAY\', ' + dbgDisp + ' );'
				].join('\n');
			}

			[memEl, revEl, autoEl, trashEl, debugEl, debugLogEl, debugDispEl].forEach(function(el) {
				if (!el) return;
				el.addEventListener(el.tagName === 'SELECT' || el.type === 'checkbox' ? 'change' : 'input', renderConfig);
			});

			if (copyBtn && codeEl) {
				copyBtn.addEventListener('click', function() {
					if (!codeEl.value.trim()) return;
					bumpUsage();
					var done = function() {
						copyBtn.classList.add('is-copied');
						if (copyLabel) copyLabel.textContent = 'Copied!';
						setTimeout(function() {
							copyBtn.classList.remove('is-copied');
							if (copyLabel) copyLabel.textContent = 'Copy Snippet';
						}, 1500);
					};
					if (navigator.clipboard && navigator.clipboard.writeText) {
						navigator.clipboard.writeText(codeEl.value).then(done).catch(function() { done(); });
					} else {
						done();
					}
				});
			}

			renderConfig();
		})();
	</script>
</main><!-- #main -->

<?php
get_footer();