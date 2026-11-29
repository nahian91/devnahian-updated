<?php
/**
 * Template Name: Home
 *
 * @package devnahian
 */

get_header();

if ( ! function_exists( 'plugins_api' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
}

// 1. Live WordPress.org Plugins Data (cached for 6 hours).
$wp_author_slug = get_theme_mod( 'dnth_wporg_author', 'nahian91' );
$transient_key  = 'dnth_home_wporg_' . sanitize_key( $wp_author_slug );
$wporg_plugins  = get_transient( $transient_key );

if ( false === $wporg_plugins ) {
	$api_response = plugins_api(
		'query_plugins',
		array(
			'author'   => $wp_author_slug,
			'per_page' => 24,
			'fields'   => array(
				'short_description' => true,
				'tested'            => true,
				'requires'          => true,
				'rating'            => true,
				'downloaded'        => true,
				'downloadlink'      => true,
				'last_updated'      => true,
				'homepage'          => true,
				'icons'             => true,
				'active_installs'   => true,
			),
		)
	);

	if ( ! is_wp_error( $api_response ) && ! empty( $api_response->plugins ) ) {
		$wporg_plugins = $api_response->plugins;
		usort(
			$wporg_plugins,
			function ( $a, $b ) {
				$a = (object) $a;
				$b = (object) $b;
				return ( (int) ( $b->active_installs ?? 0 ) ) <=> ( (int) ( $a->active_installs ?? 0 ) );
			}
		);
		set_transient( $transient_key, $wporg_plugins, 6 * HOUR_IN_SECONDS );
	} else {
		$wporg_plugins = array();
	}
}

$live_plugin_count  = count( $wporg_plugins );
$live_install_sum   = 0;
$live_download_sum  = 0;
foreach ( $wporg_plugins as $p_item ) {
	$p_obj             = (object) $p_item;
	$live_install_sum  += isset( $p_obj->active_installs ) ? absint( $p_obj->active_installs ) : 0;
	$live_download_sum += isset( $p_obj->downloaded ) ? absint( $p_obj->downloaded ) : 0;
}

// 2. Dynamic Post / Project Counts for Hero Metrics.
$published_posts_count  = (int) wp_count_posts( 'post' )->publish;
$project_cpt_name       = post_type_exists( 'project' ) ? 'project' : ( post_type_exists( 'projects' ) ? 'projects' : '' );
$published_projects_cnt = $project_cpt_name ? (int) wp_count_posts( $project_cpt_name )->publish : 0;

$metric_1_val = $live_plugin_count > 0 ? $live_plugin_count . '+' : '15+';
$metric_1_lbl = __( 'WP.org Plugins', 'devnahian' );

$metric_2_val = $published_projects_cnt > 0 ? $published_projects_cnt . '+' : ( $published_posts_count > 0 ? $published_posts_count . '+' : '80+' );
$metric_2_lbl = $published_projects_cnt > 0 ? __( 'Projects Built', 'devnahian' ) : ( $published_posts_count > 0 ? __( 'Published Guides', 'devnahian' ) : __( 'Sites Built', 'devnahian' ) );

$metric_3_val = $live_install_sum > 0 ? number_format_i18n( $live_install_sum ) . '+' : '500+';
$metric_3_lbl = $live_install_sum > 0 ? __( 'Active Installs', 'devnahian' ) : __( 'Happy Clients', 'devnahian' );

// 3. Dynamic Contact & Social Links (Customizer-ready with sensible defaults).
$contact_phone = get_theme_mod( 'dnth_contact_phone', '+880 1686-195607' );
$contact_email = get_theme_mod( 'dnth_contact_email', 'nahiansylhet@gmail.com' );
$contact_wa    = get_theme_mod( 'dnth_contact_whatsapp', 'https://wa.me/8801686195607' );
$youtube_url   = get_theme_mod( 'dnth_youtube_url', 'https://www.youtube.com/@CodewithAbdullahNahian' );
$wporg_profile = 'https://profiles.wordpress.org/' . rawurlencode( $wp_author_slug ) . '/';

$showcase_plugins_display   = $live_plugin_count > 0 ? $live_plugin_count . '+' : '15+';
$showcase_installs_display  = $live_install_sum > 0 ? number_format_i18n( $live_install_sum ) . '+' : '10K+';
$showcase_downloads_display = $live_download_sum > 0 ? number_format_i18n( $live_download_sum ) . '+' : '50K+';

// 4. 6 Random Video Tutorials from "Code with Abdullah Nahian".
$video_pool = array(
	array(
		'video_id' => 'Rq1VChEG73k',
		'title'    => __( 'How To Make a FREE WordPress Portfolio Website With Elementor 2024', 'devnahian' ),
		'category' => __( 'WordPress & Elementor', 'devnahian' ),
		'duration' => '1:26:50',
		'url'      => 'https://www.youtube.com/watch?v=Rq1VChEG73k',
	),
	array(
		'video_id' => 'CErNSiabpH4',
		'title'    => __( '[FREE] Elementor Header & Footer Builder Plugin 2025 Tutorial', 'devnahian' ),
		'category' => __( 'Elementor & Header/Footer', 'devnahian' ),
		'duration' => '23:21',
		'url'      => 'https://www.youtube.com/watch?v=CErNSiabpH4',
	),
	array(
		'video_id' => 'V-YKk1RIunI',
		'title'    => __( 'Create a Multilevel Dropdown Menu with Animations with HTML & CSS', 'devnahian' ),
		'category' => __( 'HTML & CSS', 'devnahian' ),
		'duration' => '12:37',
		'url'      => 'https://www.youtube.com/watch?v=V-YKk1RIunI',
	),
	array(
		'video_id' => '7PTF0Cf0ZYQ',
		'title'    => __( 'How to Build a High-End Blog Grid in Elementor (No Coding)', 'devnahian' ),
		'category' => __( 'Elementor Blog Grid', 'devnahian' ),
		'duration' => '07:38',
		'url'      => 'https://www.youtube.com/watch?v=7PTF0Cf0ZYQ',
	),
	array(
		'video_id' => 'VmsVHOXeAas',
		'title'    => __( 'How to Create an Awesome Contact Us Page in Elementor FREE', 'devnahian' ),
		'category' => __( 'Elementor Contact Page', 'devnahian' ),
		'duration' => '11:59',
		'url'      => 'https://www.youtube.com/watch?v=VmsVHOXeAas',
	),
	array(
		'video_id' => 'kovGw1My3z8',
		'title'    => __( 'How to Make Tours & Travels Website with WordPress & WP Travel Engine', 'devnahian' ),
		'category' => __( 'WordPress Travel Site', 'devnahian' ),
		'duration' => '1:28:08',
		'url'      => 'https://www.youtube.com/watch?v=kovGw1My3z8',
	),
	array(
		'video_id' => 'zpQ9kyNaOEU',
		'title'    => __( 'Create a Business Website Without Coding | WordPress + Elementor FREE', 'devnahian' ),
		'category' => __( 'Business Website', 'devnahian' ),
		'duration' => '1:16:23',
		'url'      => 'https://www.youtube.com/watch?v=zpQ9kyNaOEU',
	),
	array(
		'video_id' => 'cKWLAS8jp5Q',
		'title'    => __( 'How to Build Elementor Custom Widget Step by Step Guide', 'devnahian' ),
		'category' => __( 'Custom Elementor Widget', 'devnahian' ),
		'duration' => '42:54',
		'url'      => 'https://www.youtube.com/watch?v=cKWLAS8jp5Q',
	),
	array(
		'video_id' => 'LODVdDMinGI',
		'title'    => __( 'How to Build Elementor Custom Widget | Elementor Custom Widget', 'devnahian' ),
		'category' => __( 'Elementor Development', 'devnahian' ),
		'duration' => '25:12',
		'url'      => 'https://www.youtube.com/watch?v=LODVdDMinGI',
	),
);

shuffle( $video_pool );
$video_items = array_slice( $video_pool, 0, 6 );
?>

<style>
	/* ==========================================================================
	   DNTH HOME PAGE STYLES (HERO, STACK, SERVICES, DARK HIRE CTA, PROJECTS, PLUGINS, VIDEOS, FAQ, BLOG)
	   ========================================================================== */
	.dnth-mono {
		font-family: 'JetBrains Mono', monospace;
	}

	/* Hero Section */
	.dnth-hero {
		position: relative;
		background: var(--dnth-bg-surface, #ffffff);
		color: var(--dnth-text-heading, #0f172a);
		padding: 68px 0 80px;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		overflow: hidden;
	}

	.dnth-hero-grid-bg {
		position: absolute;
		inset: 0;
		background-image: linear-gradient(rgba(15, 23, 42, 0.045) 1px, transparent 1px),
			linear-gradient(90deg, rgba(15, 23, 42, 0.045) 1px, transparent 1px);
		background-size: 44px 44px;
		mask-image: radial-gradient(ellipse at center, black 45%, transparent 85%);
		-webkit-mask-image: radial-gradient(ellipse at center, black 45%, transparent 85%);
		pointer-events: none;
	}

	[data-dnth-theme="dark"] .dnth-hero-grid-bg {
		background-image: linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
			linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
	}

	.dnth-hero-inner {
		position: relative;
		z-index: 2;
		display: grid;
		grid-template-columns: 1.12fr 0.88fr;
		align-items: center;
		gap: 48px;
	}

	.dnth-status-badge {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		padding: 6px 14px;
		border-radius: 999px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		color: var(--dnth-primary-dark, #0284c7);
		font-size: 12.5px;
		font-weight: 700;
		margin-bottom: 18px;
	}

	.dnth-status-dot {
		width: 7px;
		height: 7px;
		border-radius: 50%;
		background: var(--dnth-primary, #0ea5e9);
	}

	.dnth-hero-heading {
		font-size: clamp(32px, 5vw, 56px);
		font-weight: 800;
		line-height: 1.14;
		letter-spacing: -1.1px;
		margin: 0 0 18px;
	}

	.dnth-gradient-text {
		background: linear-gradient(95deg, #0284c7 0%, #4f46e5 55%, #9333ea 100%);
		-webkit-background-clip: text;
		-webkit-text-fill-color: transparent;
	}

	[data-dnth-theme="dark"] .dnth-gradient-text {
		background: linear-gradient(95deg, #38bdf8 0%, #818cf8 55%, #c084fc 100%);
		-webkit-background-clip: text;
		-webkit-text-fill-color: transparent;
	}

	.dnth-hero-sub {
		color: var(--dnth-text-body, #475569);
		font-size: clamp(15.5px, 2vw, 17px);
		line-height: 1.72;
		max-width: 550px;
		margin: 0 0 30px;
	}

	.dnth-hero-buttons {
		display: flex;
		flex-wrap: wrap;
		gap: 12px;
		margin-bottom: 36px;
	}

	.dnth-hero-metrics {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 16px;
		padding-top: 24px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-metric-item strong {
		display: block;
		font-size: clamp(21px, 3vw, 26px);
		font-weight: 800;
		color: var(--dnth-text-heading, #0f172a);
		line-height: 1.2;
	}

	.dnth-metric-item span {
		font-size: 12.5px;
		color: var(--dnth-text-muted, #64748b);
	}

	/* Hero Right: Premium Engineering Architecture Panel */
	.dnth-hero-showcase {
		position: relative;
		background:
			radial-gradient(circle at 90% 10%, rgba(14, 165, 233, 0.11), transparent 45%),
			radial-gradient(circle at 12% 95%, rgba(99, 102, 241, 0.10), transparent 45%),
			linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 26px;
		padding: 24px;
		display: flex;
		flex-direction: column;
		gap: 16px;
		overflow: hidden;
		transition: border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1), transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-hero-showcase::before {
		content: "";
		position: absolute;
		top: 0;
		left: 24px;
		right: 24px;
		height: 2px;
		background: linear-gradient(90deg, transparent, #0ea5e9, #6366f1, transparent);
		pointer-events: none;
	}

	.dnth-hero-showcase:hover {
		border-color: rgba(14, 165, 233, 0.55);
	}

	[data-dnth-theme="dark"] .dnth-hero-showcase {
		background:
			radial-gradient(circle at 90% 10%, rgba(56, 189, 248, 0.16), transparent 48%),
			radial-gradient(circle at 12% 95%, rgba(129, 140, 248, 0.14), transparent 48%),
			linear-gradient(180deg, #0e172a 0%, #070c18 100%);
		border-color: rgba(255, 255, 255, 0.13);
	}

	.dnth-panel-topbar {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px;
		padding-bottom: 14px;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
	}

	[data-dnth-theme="dark"] .dnth-panel-topbar {
		border-bottom-color: rgba(255, 255, 255, 0.09);
	}

	.dnth-panel-brand {
		display: flex;
		align-items: center;
		gap: 10px;
	}

	.dnth-panel-pulse {
		width: 8px;
		height: 8px;
		border-radius: 50%;
		background: #10b981;
		box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.18);
		flex-shrink: 0;
	}

	.dnth-panel-eyebrow {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.7px;
		color: var(--dnth-text-muted, #64748b);
	}

	[data-dnth-theme="dark"] .dnth-panel-eyebrow {
		color: #94a3b8;
	}

	.dnth-verified-tag {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		padding: 4px 10px;
		border-radius: 999px;
		background: rgba(16, 185, 129, 0.12);
		border: 1px solid rgba(16, 185, 129, 0.28);
		color: #059669;
		text-decoration: none;
		white-space: nowrap;
		transition: border-color 0.2s ease, transform 0.2s ease;
	}

	.dnth-verified-tag:hover {
		border-color: rgba(16, 185, 129, 0.55);
		transform: translateY(-1px);
	}

	[data-dnth-theme="dark"] .dnth-verified-tag {
		color: #34d399;
		background: rgba(16, 185, 129, 0.14);
	}

	.dnth-panel-kpis {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 10px;
	}

	.dnth-panel-kpi {
		background: rgba(255, 255, 255, 0.8);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 13px;
		padding: 12px 12px;
		transition: border-color 0.2s ease, transform 0.2s ease;
	}

	.dnth-panel-kpi:hover {
		border-color: var(--dnth-primary, #0ea5e9);
		transform: translateY(-2px);
	}

	[data-dnth-theme="dark"] .dnth-panel-kpi {
		background: rgba(15, 23, 42, 0.78);
		border-color: rgba(255, 255, 255, 0.09);
	}

	.dnth-panel-kpi strong {
		display: block;
		font-family: 'JetBrains Mono', monospace;
		font-size: 16px;
		font-weight: 800;
		color: var(--dnth-text-heading, #0f172a);
		line-height: 1.25;
	}

	[data-dnth-theme="dark"] .dnth-panel-kpi strong {
		color: #f8fafc;
	}

	.dnth-panel-kpi span {
		display: block;
		font-size: 11px;
		font-weight: 600;
		color: var(--dnth-text-muted, #64748b);
		margin-top: 3px;
	}

	[data-dnth-theme="dark"] .dnth-panel-kpi span {
		color: #94a3b8;
	}

	.dnth-code-window {
		background: #060b16;
		border: 1px solid rgba(148, 163, 184, 0.2);
		border-radius: 16px;
		padding: 15px 16px;
		font-size: 12px;
		line-height: 1.78;
		color: #cbd5e1;
		overflow-x: auto;
	}

	.dnth-code-dots {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 8px;
		margin-bottom: 10px;
		padding-bottom: 8px;
		border-bottom: 1px solid rgba(255, 255, 255, 0.08);
	}

	.dnth-code-dots-left {
		display: flex;
		align-items: center;
		gap: 6px;
	}

	.dnth-code-dots span.dot {
		width: 9px;
		height: 9px;
		border-radius: 50%;
		display: inline-block;
	}

	.dnth-code-meta {
		display: flex;
		align-items: center;
		gap: 8px;
	}

	.dnth-code-file {
		font-size: 11px;
		color: #94a3b8;
	}

	.dnth-snippet-copy {
		background: rgba(255, 255, 255, 0.07);
		border: 1px solid rgba(255, 255, 255, 0.14);
		color: #e2e8f0;
		border-radius: 6px;
		padding: 2px 8px;
		font-family: 'JetBrains Mono', monospace;
		font-size: 10.5px;
		font-weight: 600;
		cursor: pointer;
		transition: border-color 0.2s ease, color 0.2s ease;
	}

	.dnth-snippet-copy:hover {
		border-color: #38bdf8;
		color: #7dd3fc;
	}

	.dnth-c-keyword { color: #c084fc; }
	.dnth-c-fn { color: #38bdf8; }
	.dnth-c-str { color: #34d399; }
	.dnth-c-comment { color: #64748b; }

	.dnth-eco-pills {
		display: grid;
		grid-template-columns: repeat(2, 1fr);
		gap: 10px;
	}

	.dnth-eco-pill {
		background: rgba(255, 255, 255, 0.8);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 12px;
		padding: 11px 13px;
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 8px;
		font-size: 12.5px;
		font-weight: 700;
		color: var(--dnth-text-heading, #0f172a);
		transition: border-color 0.2s ease, transform 0.2s ease;
	}

	.dnth-eco-pill:hover {
		border-color: var(--dnth-primary, #0ea5e9);
		transform: translateY(-1px);
	}

	[data-dnth-theme="dark"] .dnth-eco-pill {
		background: rgba(15, 23, 42, 0.78);
		border-color: rgba(255, 255, 255, 0.09);
		color: #f1f5f9;
	}

	.dnth-eco-pill span:last-child {
		color: var(--dnth-primary-dark, #0284c7);
		background: var(--dnth-primary-soft, #e0f2fe);
		padding: 2px 7px;
		border-radius: 6px;
		font-family: 'JetBrains Mono', monospace;
		font-size: 10.5px;
		font-weight: 700;
		white-space: nowrap;
	}

	[data-dnth-theme="dark"] .dnth-eco-pill span:last-child {
		color: #7dd3fc;
		background: rgba(14, 165, 233, 0.16);
	}

	/* Compact Tech Stack Strip */
	.dnth-stack-strip {
		background: var(--dnth-bg-subtle, #f1f5f9);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 18px 0;
	}

	[data-dnth-theme="dark"] .dnth-stack-strip {
		background: rgba(11, 17, 32, 0.72);
	}

	.dnth-stack-inner {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 18px;
	}

	.dnth-stack-label {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11.5px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.7px;
		color: var(--dnth-primary-dark, #0284c7);
		white-space: nowrap;
		flex-shrink: 0;
	}

	.dnth-stack-label-dot {
		width: 7px;
		height: 7px;
		border-radius: 50%;
		background: var(--dnth-primary, #0ea5e9);
	}

	.dnth-stack-scroll {
		flex: 1;
		min-width: 0;
		overflow-x: auto;
		-webkit-overflow-scrolling: touch;
		scrollbar-width: none;
	}

	.dnth-stack-scroll::-webkit-scrollbar {
		display: none;
	}

	.dnth-stack-list {
		display: flex;
		align-items: center;
		justify-content: flex-end;
		flex-wrap: wrap;
		gap: 8px;
	}

	.dnth-stack-chip {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 6px 12px;
		border-radius: 999px;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-heading, #0f172a);
		font-size: 12.5px;
		font-weight: 600;
		white-space: nowrap;
		transition: border-color 0.2s cubic-bezier(0.22, 1, 0.36, 1), color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-stack-chip:hover {
		border-color: var(--dnth-primary, #0ea5e9);
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-stack-chip-role {
		font-family: 'JetBrains Mono', monospace;
		font-size: 10.5px;
		font-weight: 600;
		color: var(--dnth-text-muted, #64748b);
	}

	/* Section Layout & Headers */
	.dnth-section {
		padding: 80px 0;
	}

	.dnth-section-head {
		max-width: 640px;
		margin: 0 auto 44px;
		text-align: center;
	}

	.dnth-eyebrow {
		display: inline-block;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11.5px;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 1px;
		color: var(--dnth-primary-dark, #0284c7);
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		padding: 5px 12px;
		border-radius: 999px;
		margin-bottom: 12px;
	}

	.dnth-section-head h2 {
		font-size: clamp(26px, 3.6vw, 36px);
		font-weight: 800;
		letter-spacing: -0.7px;
		line-height: 1.22;
		margin: 0 0 10px;
	}

	.dnth-section-head p {
		color: var(--dnth-text-body, #475569);
		font-size: 15.5px;
		margin: 0;
	}

	/* What I Do 2x2 Grid */
	.dnth-services-grid {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 24px;
	}

	.dnth-service-card {
		position: relative;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 20px;
		padding: 28px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		overflow: hidden;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-service-card::before {
		content: "";
		position: absolute;
		top: 0;
		left: 0;
		right: 0;
		height: 3px;
		background: var(--dnth-card-accent, linear-gradient(90deg, #0ea5e9, #3b82f6));
		opacity: 0.85;
	}

	.dnth-service-card:hover {
		transform: translateY(-4px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-service-top {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px;
		margin-bottom: 18px;
	}

	.dnth-service-icon {
		width: 48px;
		height: 48px;
		border-radius: 13px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		font-size: 20px;
		border: 1px solid var(--dnth-border, #e2e8f0);
		flex-shrink: 0;
	}

	.dnth-service-num {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11.5px;
		font-weight: 700;
		color: var(--dnth-text-muted, #64748b);
		padding: 4px 10px;
		border-radius: 999px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-service-card h3 {
		font-size: 20px;
		font-weight: 800;
		margin: 0 0 10px;
		letter-spacing: -0.35px;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-service-card p {
		color: var(--dnth-text-body, #475569);
		font-size: 14.5px;
		line-height: 1.7;
		margin: 0 0 22px;
	}

	.dnth-service-card .dnth-tag-row {
		padding-top: 16px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		display: flex;
		flex-wrap: wrap;
		gap: 7px;
	}

	.dnth-tech-tag {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		padding: 4px 10px;
		border-radius: 6px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-body, #475569);
	}

	/* Dark Hiring CTA Section (Positioned Above Projects & Plugins) */
	.dnth-hire-section {
		padding: 76px 0;
		background: #090d16;
		color: #ffffff;
		border-top: 1px solid rgba(255, 255, 255, 0.08);
		border-bottom: 1px solid rgba(255, 255, 255, 0.08);
	}

	.dnth-hire-card {
		background: #0b1120;
		border: 1px solid rgba(255, 255, 255, 0.12);
		border-radius: 28px;
		padding: 36px;
		display: grid;
		grid-template-columns: 1.05fr 0.95fr;
		align-items: center;
		gap: 32px;
	}

	.dnth-hire-status {
		display: inline-flex;
		align-items: center;
		gap: 8px;
		font-size: 12px;
		font-weight: 700;
		color: #34d399;
		background: rgba(16, 185, 129, 0.14);
		border: 1px solid rgba(52, 211, 153, 0.3);
		padding: 5px 12px;
		border-radius: 999px;
		margin-bottom: 14px;
	}

	.dnth-hire-status-dot {
		width: 7px;
		height: 7px;
		border-radius: 50%;
		background: #34d399;
	}

	.dnth-hire-copy h3 {
		font-size: clamp(23px, 3.2vw, 30px);
		font-weight: 800;
		letter-spacing: -0.6px;
		line-height: 1.22;
		color: #ffffff;
		margin: 0 0 12px;
	}

	.dnth-hire-copy p {
		font-size: 15px;
		color: #94a3b8;
		line-height: 1.7;
		margin: 0 0 22px;
		max-width: 520px;
	}

	.dnth-hire-actions {
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
	}

	.dnth-hire-section .dnth-btn-outline {
		background: rgba(255, 255, 255, 0.04);
		border-color: rgba(255, 255, 255, 0.18);
		color: #f8fafc;
	}

	.dnth-hire-section .dnth-btn-outline:hover {
		background: rgba(56, 189, 248, 0.14);
		border-color: #38bdf8;
		color: #7dd3fc;
	}

	.dnth-hire-methods {
		display: grid;
		grid-template-columns: repeat(2, 1fr);
		gap: 12px;
	}

	.dnth-hire-item {
		background: rgba(15, 23, 42, 0.9);
		border: 1px solid rgba(255, 255, 255, 0.1);
		border-radius: 14px;
		padding: 14px 16px;
		display: flex;
		align-items: flex-start;
		justify-content: space-between;
		gap: 10px;
		text-decoration: none;
		color: #ffffff;
		transition: border-color 0.2s cubic-bezier(0.22, 1, 0.36, 1), transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	a.dnth-hire-item:hover {
		border-color: #38bdf8;
		transform: translateY(-2px);
	}

	.dnth-hire-item-main {
		display: flex;
		align-items: flex-start;
		gap: 12px;
		min-width: 0;
		text-decoration: none;
		color: inherit;
	}

	.dnth-hire-icon {
		width: 38px;
		height: 38px;
		border-radius: 10px;
		background: rgba(14, 165, 233, 0.14);
		border: 1px solid rgba(56, 189, 248, 0.3);
		color: #38bdf8;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
	}

	.dnth-hire-item small {
		display: block;
		font-size: 11px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.4px;
		color: #94a3b8;
	}

	.dnth-hire-item strong {
		display: block;
		font-size: 13.5px;
		font-weight: 700;
		color: #f8fafc;
		word-break: break-word;
		margin-top: 2px;
	}

	.dnth-copy-btn {
		min-height: 30px;
		padding: 4px 9px;
		border-radius: 7px;
		background: rgba(255, 255, 255, 0.08);
		border: 1px solid rgba(255, 255, 255, 0.16);
		color: #e2e8f0;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		cursor: pointer;
		flex-shrink: 0;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-copy-btn:hover {
		border-color: #38bdf8;
		color: #7dd3fc;
	}

	/* Projects Section */
	.dnth-projects-grid {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 24px;
	}

	.dnth-project-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 16px;
		overflow: hidden;
		display: flex;
		flex-direction: column;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-project-card:hover {
		transform: translateY(-4px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-project-thumb {
		position: relative;
		aspect-ratio: 16 / 9;
		background: linear-gradient(135deg, #0b1120 0%, #0284c7 65%, #4f46e5 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		overflow: hidden;
		display: flex;
		align-items: flex-end;
		padding: 16px;
		color: #ffffff;
	}

	.dnth-project-thumb img {
		position: absolute;
		inset: 0;
		width: 100%;
		height: 100%;
		object-fit: cover;
		z-index: 0;
		transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-project-card:hover .dnth-project-thumb img {
		transform: scale(1.04);
	}

	.dnth-project-thumb::after {
		content: "";
		position: absolute;
		inset: 0;
		background: linear-gradient(180deg, rgba(5, 8, 17, 0.15) 0%, rgba(5, 8, 17, 0.82) 100%);
		z-index: 1;
	}

	.dnth-project-badge {
		position: relative;
		z-index: 2;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 700;
		padding: 4px 10px;
		border-radius: 6px;
		background: rgba(5, 8, 17, 0.78);
		border: 1px solid rgba(255, 255, 255, 0.16);
		color: #38bdf8;
	}

	.dnth-project-body {
		padding: 20px 22px 22px;
		display: flex;
		flex-direction: column;
		flex: 1;
	}

	.dnth-project-body h3 {
		font-size: 17.5px;
		font-weight: 700;
		line-height: 1.35;
		margin: 0 0 8px;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-project-body h3 a {
		color: inherit;
		text-decoration: none;
	}

	.dnth-project-body h3 a:hover {
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-project-body p {
		font-size: 13.5px;
		line-height: 1.65;
		color: var(--dnth-text-body, #475569);
		margin: 0 0 16px;
	}

	.dnth-project-foot {
		margin-top: auto;
		padding-top: 14px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 10px;
	}

	.dnth-project-link {
		font-size: 13px;
		font-weight: 700;
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
	}

	.dnth-project-link:hover {
		text-decoration: underline;
	}

	/* Plugins Section */
	.dnth-surface-section {
		background: var(--dnth-bg-surface, #ffffff);
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-plugins-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 22px;
	}

	.dnth-plugin-card {
		background: var(--dnth-bg-page, #f8fafc);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 14px;
		padding: 24px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-plugin-card:hover {
		transform: translateY(-4px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-plugin-top {
		display: flex;
		align-items: flex-start;
		justify-content: space-between;
		gap: 12px;
		margin-bottom: 14px;
	}

	.dnth-plugin-icon {
		width: 44px;
		height: 44px;
		border-radius: 11px;
		background: linear-gradient(135deg, #0ea5e9, #6366f1);
		color: #fff;
		font-weight: 800;
		font-size: 14px;
		display: flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
		overflow: hidden;
	}

	.dnth-plugin-icon img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
	}

	.dnth-plugin-version {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11.5px;
		padding: 3px 9px;
		border-radius: 6px;
		background: rgba(16, 185, 129, 0.12);
		border: 1px solid rgba(16, 185, 129, 0.3);
		color: #059669;
		font-weight: 600;
	}

	.dnth-plugin-card h3 {
		font-size: 17px;
		font-weight: 700;
		margin: 0 0 8px;
	}

	.dnth-plugin-card p {
		font-size: 14px;
		color: var(--dnth-text-body, #475569);
		margin: 0 0 18px;
	}

	.dnth-plugin-stats {
		display: flex;
		align-items: center;
		justify-content: space-between;
		padding-top: 14px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		font-size: 13px;
		color: var(--dnth-text-muted, #64748b);
		font-weight: 600;
	}

	/* Video Tutorials Section */
	.dnth-dark-section {
		background: #090d16;
		color: #fff;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-dark-section .dnth-section-head h2 {
		color: #fff;
	}

	.dnth-dark-section .dnth-section-head p {
		color: #94a3b8;
	}

	.dnth-videos-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 22px;
	}

	.dnth-video-tile {
		position: relative;
		aspect-ratio: 16 / 9;
		border-radius: 14px;
		overflow: hidden;
		padding: 18px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		text-align: left;
		color: #fff;
		border: 1px solid rgba(255, 255, 255, 0.14);
		font-family: inherit;
		cursor: pointer;
		background: #0f172a;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-video-tile:hover {
		transform: translateY(-5px);
		border-color: #38bdf8;
	}

	.dnth-video-tile img.dnth-vid-bg {
		position: absolute;
		inset: 0;
		width: 100%;
		height: 100%;
		object-fit: cover;
		z-index: 0;
	}

	.dnth-video-tile::before {
		content: "";
		position: absolute;
		inset: 0;
		background: linear-gradient(180deg, rgba(5, 8, 17, 0.2) 0%, rgba(5, 8, 17, 0.9) 100%);
		z-index: 1;
	}

	.dnth-vid-time {
		position: relative;
		z-index: 2;
		align-self: flex-end;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		padding: 3px 8px;
		border-radius: 6px;
		background: rgba(5, 8, 17, 0.84);
		border: 1px solid rgba(255, 255, 255, 0.14);
	}

	.dnth-play-circle {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		z-index: 2;
		width: 52px;
		height: 52px;
		border-radius: 50%;
		background: rgba(255, 255, 255, 0.16);
		backdrop-filter: blur(8px);
		border: 1px solid rgba(255, 255, 255, 0.35);
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 16px;
		transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-video-tile:hover .dnth-play-circle {
		background: #ef4444;
		border-color: #ef4444;
		transform: translate(-50%, -50%) scale(1.08);
	}

	.dnth-vid-meta {
		position: relative;
		z-index: 2;
	}

	.dnth-vid-meta span {
		font-size: 11px;
		font-weight: 700;
		color: #38bdf8;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}

	.dnth-vid-meta strong {
		display: block;
		font-size: 15px;
		line-height: 1.35;
		margin-top: 2px;
	}

	/* FAQ Section */
	.dnth-faq-list {
		max-width: 780px;
		margin: 0 auto;
		display: flex;
		flex-direction: column;
		gap: 12px;
	}

	.dnth-faq-box {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 14px;
	}

	.dnth-faq-box[open] {
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-faq-box summary {
		list-style: none;
		min-height: 56px;
		padding: 18px 20px;
		font-size: 15.5px;
		font-weight: 700;
		cursor: pointer;
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 14px;
	}

	.dnth-faq-box summary::-webkit-details-marker {
		display: none;
	}

	.dnth-faq-plus {
		width: 30px;
		height: 30px;
		border-radius: 8px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-primary-dark, #0284c7);
		display: inline-flex;
		align-items: center;
		justify-content: center;
		font-weight: 700;
		flex-shrink: 0;
		transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-faq-box[open] .dnth-faq-plus {
		transform: rotate(45deg);
		background: var(--dnth-primary-soft, #e0f2fe);
		border-color: var(--dnth-primary-border, #bae6fd);
	}

	.dnth-faq-body {
		padding: 0 20px 18px;
		font-size: 14.5px;
		color: var(--dnth-text-body, #475569);
		line-height: 1.72;
	}

	/* Blog Section */
	.dnth-blog-section {
		background: var(--dnth-bg-surface, #ffffff);
		border-top: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-blog-header-row {
		display: flex;
		align-items: flex-end;
		justify-content: space-between;
		flex-wrap: wrap;
		gap: 16px;
		margin-bottom: 36px;
	}

	.dnth-blog-header-copy {
		max-width: 580px;
	}

	.dnth-blog-header-copy h2 {
		font-size: clamp(26px, 3.6vw, 36px);
		font-weight: 800;
		letter-spacing: -0.7px;
		line-height: 1.22;
		margin: 0 0 8px;
	}

	.dnth-blog-header-copy p {
		color: var(--dnth-text-body, #475569);
		font-size: 15.5px;
		margin: 0;
	}

	.dnth-blog-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 24px;
	}

	.dnth-blog-card {
		background: var(--dnth-bg-page, #f8fafc);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 14px;
		overflow: hidden;
		display: flex;
		flex-direction: column;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-blog-card:hover {
		transform: translateY(-5px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-blog-cover {
		position: relative;
		aspect-ratio: 16 / 9;
		padding: 18px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		color: #fff;
		text-decoration: none;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		overflow: hidden;
	}

	.dnth-blog-cover img {
		position: absolute;
		inset: 0;
		width: 100%;
		height: 100%;
		object-fit: cover;
		z-index: 0;
	}

	.dnth-blog-cover::after {
		content: "";
		position: absolute;
		inset: 0;
		background: linear-gradient(180deg, rgba(5, 8, 17, 0.18) 0%, rgba(5, 8, 17, 0.78) 100%);
		z-index: 1;
	}

	.dnth-blog-cat,
	.dnth-blog-cover-title {
		position: relative;
		z-index: 2;
	}

	.dnth-blog-cat {
		align-self: flex-start;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		padding: 4px 10px;
		border-radius: 6px;
		background: rgba(5, 8, 17, 0.76);
		border: 1px solid rgba(255, 255, 255, 0.16);
		color: #38bdf8;
	}

	.dnth-blog-cover-title {
		font-size: 15.5px;
		font-weight: 800;
		line-height: 1.32;
	}

	.dnth-blog-body {
		padding: 20px;
		display: flex;
		flex-direction: column;
		flex: 1;
	}

	.dnth-blog-meta {
		display: flex;
		align-items: center;
		gap: 8px;
		font-size: 12px;
		font-weight: 600;
		color: var(--dnth-text-muted, #64748b);
		margin-bottom: 10px;
	}

	.dnth-blog-meta img {
		width: 22px;
		height: 22px;
		border-radius: 50%;
	}

	.dnth-blog-title {
		font-size: 17px;
		font-weight: 700;
		line-height: 1.4;
		color: var(--dnth-text-heading, #0f172a);
		margin: 0 0 10px;
	}

	.dnth-blog-title a {
		color: inherit;
		text-decoration: none;
		transition: color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-blog-card:hover .dnth-blog-title a {
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-blog-excerpt {
		font-size: 14px;
		color: var(--dnth-text-body, #475569);
		margin: 0 0 18px;
	}

	.dnth-blog-foot {
		margin-top: auto;
		padding-top: 14px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		display: flex;
		align-items: center;
		justify-content: space-between;
		font-size: 13px;
		font-weight: 700;
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
	}

	/* Video Modal */
	.dnth-modal {
		position: fixed;
		inset: 0;
		background: rgba(5, 8, 17, 0.86);
		backdrop-filter: blur(8px);
		z-index: 220;
		display: none;
		align-items: center;
		justify-content: center;
		padding: 16px;
	}

	.dnth-modal.dnth-open {
		display: flex;
	}

	.dnth-modal-dialog {
		background: #0b1120;
		border: 1px solid rgba(255, 255, 255, 0.16);
		border-radius: 20px;
		width: 100%;
		max-width: 600px;
		padding: 20px;
		color: #fff;
	}

	.dnth-modal-top {
		display: flex;
		justify-content: space-between;
		align-items: center;
		gap: 12px;
		margin-bottom: 14px;
	}

	.dnth-modal-close {
		background: rgba(255, 255, 255, 0.08);
		border: 1px solid rgba(255, 255, 255, 0.14);
		color: #fff;
		width: 38px;
		height: 38px;
		border-radius: 9px;
		font-size: 20px;
		cursor: pointer;
		flex-shrink: 0;
	}

	.dnth-modal-player {
		aspect-ratio: 16 / 9;
		border-radius: 14px;
		background: linear-gradient(135deg, #0284c7, #312e81);
		border: 1px solid rgba(255, 255, 255, 0.14);
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		text-align: center;
		padding: 20px;
		gap: 14px;
	}

	/* Responsive Breakpoints */
	@media (max-width: 1024px) {
		.dnth-hero-inner,
		.dnth-hire-card {
			grid-template-columns: 1fr;
			gap: 28px;
		}
		.dnth-projects-grid,
		.dnth-plugins-grid,
		.dnth-videos-grid,
		.dnth-blog-grid {
			grid-template-columns: repeat(2, 1fr);
		}
	}

	@media (max-width: 900px) {
		.dnth-stack-inner {
			flex-direction: column;
			align-items: flex-start;
			gap: 12px;
		}
		.dnth-stack-scroll {
			width: 100%;
		}
		.dnth-stack-list {
			flex-wrap: nowrap;
			justify-content: flex-start;
			padding-bottom: 2px;
		}
	}

	@media (max-width: 768px) {
		.dnth-hero {
			padding: 44px 0 56px;
		}
		.dnth-section,
		.dnth-hire-section {
			padding: 58px 0;
		}
		.dnth-services-grid {
			grid-template-columns: 1fr;
			gap: 18px;
		}
		.dnth-service-card,
		.dnth-hire-card {
			padding: 22px 20px;
		}
	}

	@media (max-width: 600px) {
		.dnth-hero-buttons,
		.dnth-hire-actions {
			flex-direction: column;
		}
		.dnth-hero-buttons .dnth-btn,
		.dnth-hire-actions .dnth-btn {
			width: 100%;
		}
		.dnth-panel-kpis,
		.dnth-hire-methods,
		.dnth-eco-pills,
		.dnth-projects-grid,
		.dnth-plugins-grid,
		.dnth-videos-grid,
		.dnth-blog-grid {
			grid-template-columns: 1fr;
		}
	}
</style>

<main id="primary" class="site-main">

	<!-- Hero Section -->
	<section id="dnth-home" class="dnth-hero">
		<div class="dnth-hero-grid-bg"></div>

		<div class="dnth-container dnth-hero-inner">
			<div>
				<div class="dnth-status-badge">
					<span class="dnth-status-dot"></span>
					<span><?php echo esc_html( get_theme_mod( 'dnth_hero_badge', __( 'WordPress & Full-Stack Web Developer', 'devnahian' ) ) ); ?></span>
				</div>

				<h1 class="dnth-hero-heading">
					<?php esc_html_e( 'I Build Fast', 'devnahian' ); ?> <span class="dnth-gradient-text"><?php esc_html_e( 'WordPress Sites, Plugins', 'devnahian' ); ?></span> &amp; <?php esc_html_e( 'Web Apps.', 'devnahian' ); ?>
				</h1>

				<p class="dnth-hero-sub">
					<?php echo esc_html( get_theme_mod( 'dnth_hero_sub', __( 'Hi, I’m Abdullah Nahian. I create custom WordPress themes, plugins, and clean websites for businesses—and share step-by-step tutorials to help developers build better sites.', 'devnahian' ) ) ); ?>
				</p>

				<div class="dnth-hero-buttons">
					<a href="#dnth-hire-cta" class="dnth-btn dnth-btn-primary"><?php esc_html_e( 'Hire Me for a Project', 'devnahian' ); ?> &rarr;</a>
					<a href="#dnth-videos" class="dnth-btn dnth-btn-outline"><?php esc_html_e( 'Watch Video Tutorials', 'devnahian' ); ?></a>
				</div>

				<div class="dnth-hero-metrics">
					<div class="dnth-metric-item">
						<strong><?php echo esc_html( $metric_1_val ); ?></strong>
						<span><?php echo esc_html( $metric_1_lbl ); ?></span>
					</div>
					<div class="dnth-metric-item">
						<strong><?php echo esc_html( $metric_2_val ); ?></strong>
						<span><?php echo esc_html( $metric_2_lbl ); ?></span>
					</div>
					<div class="dnth-metric-item">
						<strong><?php echo esc_html( $metric_3_val ); ?></strong>
						<span><?php echo esc_html( $metric_3_lbl ); ?></span>
					</div>
				</div>
			</div>

			<!-- Right Engineering Architecture Panel -->
			<aside class="dnth-hero-showcase" aria-label="<?php esc_attr_e( 'WordPress Engineering Stack Overview', 'devnahian' ); ?>">
				<div class="dnth-panel-topbar">
					<div class="dnth-panel-brand">
						<span class="dnth-panel-pulse" aria-hidden="true"></span>
						<span class="dnth-panel-eyebrow"><?php esc_html_e( 'Engineering Workbench', 'devnahian' ); ?></span>
					</div>
					<a href="<?php echo esc_url( $wporg_profile ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-verified-tag">
						WP.org @<?php echo esc_html( $wp_author_slug ); ?> &nearr;
					</a>
				</div>

				<div class="dnth-panel-kpis">
					<div class="dnth-panel-kpi">
						<strong><?php echo esc_html( $showcase_plugins_display ); ?></strong>
						<span><?php esc_html_e( 'WP Plugins', 'devnahian' ); ?></span>
					</div>
					<div class="dnth-panel-kpi">
						<strong><?php echo esc_html( $showcase_installs_display ); ?></strong>
						<span><?php esc_html_e( 'Active Installs', 'devnahian' ); ?></span>
					</div>
					<div class="dnth-panel-kpi">
						<strong><?php echo esc_html( $showcase_downloads_display ); ?></strong>
						<span><?php esc_html_e( 'Downloads', 'devnahian' ); ?></span>
					</div>
				</div>

				<div class="dnth-code-window dnth-mono">
					<div class="dnth-code-dots">
						<div class="dnth-code-dots-left">
							<span class="dot" style="background:#ef4444;"></span>
							<span class="dot" style="background:#f59e0b;"></span>
							<span class="dot" style="background:#10b981;"></span>
						</div>
						<div class="dnth-code-meta">
							<span class="dnth-code-file">plugin-init.php</span>
							<button type="button" class="dnth-snippet-copy" id="dnth-copy-snippet"><?php esc_html_e( 'Copy', 'devnahian' ); ?></button>
						</div>
					</div>
					<div id="dnth-code-snippet-text">
						<div><span class="dnth-c-comment">// Clean, fast &amp; secure WordPress architecture</span></div>
						<div><span class="dnth-c-keyword">add_action</span>( <span class="dnth-c-str">'init'</span>, <span class="dnth-c-keyword">function</span>() {</div>
						<div>&nbsp;&nbsp;<span class="dnth-c-fn">dnth_build_custom_website</span>();</div>
						<div>&nbsp;&nbsp;<span class="dnth-c-fn">dnth_create_wp_plugins</span>();</div>
						<div>} );</div>
					</div>
				</div>

				<div class="dnth-eco-pills">
					<div class="dnth-eco-pill"><span><?php esc_html_e( 'Custom Plugins', 'devnahian' ); ?></span><span>WordPress</span></div>
					<div class="dnth-eco-pill"><span><?php esc_html_e( 'Custom Blocks', 'devnahian' ); ?></span><span>Gutenberg</span></div>
					<div class="dnth-eco-pill"><span><?php esc_html_e( 'Fast Websites', 'devnahian' ); ?></span><span>HTML/CSS</span></div>
					<div class="dnth-eco-pill"><span><?php esc_html_e( 'Online Stores', 'devnahian' ); ?></span><span>WooCommerce</span></div>
				</div>
			</aside>
		</div>
	</section>

	<!-- Compact Tech Stack & WordPress Capabilities Strip -->
	<section id="dnth-stack" class="dnth-stack-strip" aria-label="<?php esc_attr_e( 'Tech Stack and WordPress Capabilities', 'devnahian' ); ?>">
		<div class="dnth-container">
			<div class="dnth-stack-inner">
				<div class="dnth-stack-label">
					<span class="dnth-stack-label-dot" aria-hidden="true"></span>
					<span><?php esc_html_e( 'Core Stack & Capabilities', 'devnahian' ); ?></span>
				</div>

				<div class="dnth-stack-scroll">
					<div class="dnth-stack-list">
						<span class="dnth-stack-chip">
							<span><?php esc_html_e( 'WordPress Core', 'devnahian' ); ?></span>
							<span class="dnth-stack-chip-role">Hooks &amp; APIs</span>
						</span>
						<span class="dnth-stack-chip">
							<span><?php esc_html_e( 'Custom Plugins', 'devnahian' ); ?></span>
							<span class="dnth-stack-chip-role">PHP &amp; WPDB</span>
						</span>
						<span class="dnth-stack-chip">
							<span><?php esc_html_e( 'Gutenberg Blocks', 'devnahian' ); ?></span>
							<span class="dnth-stack-chip-role">Block Editor</span>
						</span>
						<span class="dnth-stack-chip">
							<span><?php esc_html_e( 'Elementor', 'devnahian' ); ?></span>
							<span class="dnth-stack-chip-role">Custom Widgets</span>
						</span>
						<span class="dnth-stack-chip">
							<span><?php esc_html_e( 'WooCommerce', 'devnahian' ); ?></span>
							<span class="dnth-stack-chip-role">Stores &amp; Flows</span>
						</span>
						<span class="dnth-stack-chip">
							<span><?php esc_html_e( 'REST API & AJAX', 'devnahian' ); ?></span>
							<span class="dnth-stack-chip-role">Dynamic UI</span>
						</span>
						<span class="dnth-stack-chip">
							<span><?php esc_html_e( 'Speed & Security', 'devnahian' ); ?></span>
							<span class="dnth-stack-chip-role">Hardening</span>
						</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- What I Do (2x2 Grid) -->
	<section id="dnth-services" class="dnth-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'What I Do', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'Simple, Reliable Web Development', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Whether you need a custom WordPress plugin, a fast business website, or an online store, I build things that are easy to manage.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-services-grid">
				<article class="dnth-service-card" style="--dnth-card-accent: linear-gradient(90deg, #0ea5e9, #2563eb);">
					<div>
						<div class="dnth-service-top">
							<div class="dnth-service-icon" style="background:#e0f2fe;color:#0284c7;">&#9881;</div>
							<span class="dnth-service-num">01</span>
						</div>
						<h3><?php esc_html_e( 'Custom WordPress Plugins', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'Need a feature that existing plugins don’t offer? I build lightweight, secure plugins tailored to your exact workflow—from booking forms and payment gateways to custom dashboards.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">PHP &amp; MySQL</span>
						<span class="dnth-tech-tag">Payment Gateways</span>
						<span class="dnth-tech-tag">Custom Dashboards</span>
						<span class="dnth-tech-tag">Fast &amp; Secure</span>
					</div>
				</article>

				<article class="dnth-service-card" style="--dnth-card-accent: linear-gradient(90deg, #6366f1, #8b5cf6);">
					<div>
						<div class="dnth-service-top">
							<div class="dnth-service-icon" style="background:#eef2ff;color:#4f46e5;">&#9638;</div>
							<span class="dnth-service-num">02</span>
						</div>
						<h3><?php esc_html_e( 'Custom Gutenberg Blocks', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'I turn complex layouts into simple drag-and-drop WordPress blocks so you can edit pages visually without touching code.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">Block Editor</span>
						<span class="dnth-tech-tag">React</span>
						<span class="dnth-tech-tag">Easy Editing</span>
					</div>
				</article>

				<article class="dnth-service-card" style="--dnth-card-accent: linear-gradient(90deg, #f59e0b, #ea580c);">
					<div>
						<div class="dnth-service-top">
							<div class="dnth-service-icon" style="background:#fef3c7;color:#d97706;">&#9998;</div>
							<span class="dnth-service-num">03</span>
						</div>
						<h3><?php esc_html_e( 'Elementor Websites & Widgets', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'Clean, mobile-friendly websites built with Elementor, plus custom widgets whenever your design needs something special.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">Elementor</span>
						<span class="dnth-tech-tag">Custom Widgets</span>
						<span class="dnth-tech-tag">Mobile Ready</span>
					</div>
				</article>

				<article class="dnth-service-card" style="--dnth-card-accent: linear-gradient(90deg, #10b981, #059669);">
					<div>
						<div class="dnth-service-top">
							<div class="dnth-service-icon" style="background:#dcfce7;color:#15803d;">&#128187;</div>
							<span class="dnth-service-num">04</span>
						</div>
						<h3><?php esc_html_e( 'Business Websites & Online Stores', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'Complete websites and WooCommerce stores built from scratch—fast loading, SEO-ready, and easy for your team to update every day.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">Custom Themes</span>
						<span class="dnth-tech-tag">WooCommerce</span>
						<span class="dnth-tech-tag">Fast Loading</span>
						<span class="dnth-tech-tag">SEO Friendly</span>
					</div>
				</article>
			</div>
		</div>
	</section>

	<!-- Dark Hiring CTA Section (Positioned Above Projects & Plugins) -->
	<section id="dnth-hire-cta" class="dnth-hire-section" aria-labelledby="dnth-hire-heading">
		<div class="dnth-container">
			<div class="dnth-hire-card">
				<div class="dnth-hire-copy">
					<span class="dnth-hire-status">
						<span class="dnth-hire-status-dot" aria-hidden="true"></span>
						<?php echo esc_html( get_theme_mod( 'dnth_hire_badge', __( 'Available for Freelance & Agency Work', 'devnahian' ) ) ); ?>
					</span>
					<h3 id="dnth-hire-heading"><?php esc_html_e( 'Want a Custom WordPress Plugin or Website Built?', 'devnahian' ); ?></h3>
					<p>
						<?php esc_html_e( 'I help businesses and agencies build custom WordPress plugins, Gutenberg blocks, WooCommerce stores, and fast websites. Reach out by phone, email, or WhatsApp to discuss your project.', 'devnahian' ); ?>
					</p>
					<div class="dnth-hire-actions">
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $contact_phone ) ); ?>" class="dnth-btn dnth-btn-primary">
							<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							<span>
								<?php
								/* translators: %s: Phone number. */
								printf( esc_html__( 'Call %s', 'devnahian' ), esc_html( $contact_phone ) );
								?>
							</span>
						</a>
						<a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>" class="dnth-btn dnth-btn-outline">
							<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
							<span><?php esc_html_e( 'Email Me', 'devnahian' ); ?></span>
						</a>
						<a href="<?php echo esc_url( $contact_wa ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-wa">
							<span><?php esc_html_e( 'WhatsApp', 'devnahian' ); ?></span>
						</a>
					</div>
				</div>

				<div class="dnth-hire-methods">
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $contact_phone ) ); ?>" class="dnth-hire-item">
						<div class="dnth-hire-item-main">
							<span class="dnth-hire-icon" aria-hidden="true">
								<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
							</span>
							<div>
								<small><?php esc_html_e( 'Direct Phone', 'devnahian' ); ?></small>
								<strong><?php echo esc_html( $contact_phone ); ?></strong>
							</div>
						</div>
					</a>

					<div class="dnth-hire-item">
						<a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>" class="dnth-hire-item-main">
							<span class="dnth-hire-icon" aria-hidden="true">
								<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
							</span>
							<div>
								<small><?php esc_html_e( 'Email', 'devnahian' ); ?></small>
								<strong><?php echo esc_html( $contact_email ); ?></strong>
							</div>
						</a>
						<button type="button" class="dnth-copy-btn" id="dnth-copy-email" data-dnth-email="<?php echo esc_attr( $contact_email ); ?>" aria-label="<?php esc_attr_e( 'Copy email address', 'devnahian' ); ?>"><?php esc_html_e( 'Copy', 'devnahian' ); ?></button>
					</div>

					<a href="<?php echo esc_url( $contact_wa ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-hire-item">
						<div class="dnth-hire-item-main">
							<span class="dnth-hire-icon" aria-hidden="true">
								<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
							</span>
							<div>
								<small><?php esc_html_e( 'WhatsApp', 'devnahian' ); ?></small>
								<strong><?php echo esc_html( $contact_phone ); ?></strong>
							</div>
						</div>
					</a>

					<a href="<?php echo esc_url( $wporg_profile ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-hire-item">
						<div class="dnth-hire-item-main">
							<span class="dnth-hire-icon" aria-hidden="true">
								<svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
							</span>
							<div>
								<small><?php esc_html_e( 'Location & WP.org', 'devnahian' ); ?></small>
								<strong><?php echo esc_html( sprintf( '%s • @%s', get_theme_mod( 'dnth_location_label', __( 'Sylhet, BD', 'devnahian' ) ), $wp_author_slug ) ); ?></strong>
							</div>
						</div>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- Projects Section (Dynamic CPT if available, with clean fallback cards) -->
	<section id="dnth-projects" class="dnth-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'Selected Work', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'Recent WordPress & Web Projects', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Practical builds covering custom themes, Elementor & ACF workflows, and online stores.', 'devnahian' ); ?></p>
			</div>

			<?php
			$projects_query = null;
			if ( $project_cpt_name ) {
				$projects_query = new WP_Query(
					array(
						'post_type'           => $project_cpt_name,
						'post_status'         => 'publish',
						'posts_per_page'      => 6,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
			}
			?>

			<div class="dnth-projects-grid">
				<?php if ( $projects_query && $projects_query->have_posts() ) : ?>
					<?php while ( $projects_query->have_posts() ) : ?>
						<?php
						$projects_query->the_post();
						$proj_id    = get_the_ID();
						$proj_stack = get_post_meta( $proj_id, 'project_stack', true );
						$proj_live  = get_post_meta( $proj_id, 'project_live_url', true );
						$proj_badge = $proj_stack ? $proj_stack : __( 'WordPress', 'devnahian' );
						$proj_link  = $proj_live ? $proj_live : get_permalink();
						?>
						<article class="dnth-project-card">
							<a href="<?php echo esc_url( $proj_link ); ?>" <?php echo $proj_live ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="dnth-project-thumb">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
								<?php endif; ?>
								<span class="dnth-project-badge"><?php echo esc_html( $proj_badge ); ?></span>
							</a>
							<div class="dnth-project-body">
								<h3>
									<a href="<?php echo esc_url( $proj_link ); ?>" <?php echo $proj_live ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
										<?php the_title(); ?>
									</a>
								</h3>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18, '...' ) ); ?></p>
								<div class="dnth-project-foot">
									<span class="dnth-tech-tag"><?php echo esc_html( $proj_badge ); ?></span>
									<a href="<?php echo esc_url( $proj_link ); ?>" <?php echo $proj_live ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="dnth-project-link">
										<?php echo $proj_live ? esc_html__( 'Live Preview', 'devnahian' ) : esc_html__( 'Case Details', 'devnahian' ); ?> &rarr;
									</a>
								</div>
							</div>
						</article>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<article class="dnth-project-card">
						<div class="dnth-project-thumb">
							<span class="dnth-project-badge">Elementor + ACF Pro</span>
						</div>
						<div class="dnth-project-body">
							<h3><?php esc_html_e( 'Vehicle & Car Booking Platform', 'devnahian' ); ?></h3>
							<p><?php esc_html_e( 'Custom fields, dynamic archive filters, and clean booking inquiry flows tailored for rental businesses.', 'devnahian' ); ?></p>
							<div class="dnth-project-foot">
								<span class="dnth-tech-tag">WordPress &amp; ACF</span>
								<a href="#dnth-hire-cta" class="dnth-project-link"><?php esc_html_e( 'Request Similar', 'devnahian' ); ?> &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-project-card">
						<div class="dnth-project-thumb">
							<span class="dnth-project-badge">WooCommerce</span>
						</div>
						<div class="dnth-project-body">
							<h3><?php esc_html_e( 'Custom Storefront & Loop Grids', 'devnahian' ); ?></h3>
							<p><?php esc_html_e( 'Streamlined product cards, custom cart/checkout styling, and mobile-first shopping layouts.', 'devnahian' ); ?></p>
							<div class="dnth-project-foot">
								<span class="dnth-tech-tag">WooCommerce</span>
								<a href="#dnth-hire-cta" class="dnth-project-link"><?php esc_html_e( 'Request Similar', 'devnahian' ); ?> &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-project-card">
						<div class="dnth-project-thumb">
							<span class="dnth-project-badge">Custom Plugin &amp; Theme</span>
						</div>
						<div class="dnth-project-body">
							<h3><?php esc_html_e( 'Agency & Service Business Sites', 'devnahian' ); ?></h3>
							<p><?php esc_html_e( 'Fast-loading business sites and lightweight WordPress plugins built for easy day-to-day content management.', 'devnahian' ); ?></p>
							<div class="dnth-project-foot">
								<span class="dnth-tech-tag">PHP &amp; WordPress</span>
								<a href="#dnth-hire-cta" class="dnth-project-link"><?php esc_html_e( 'Request Similar', 'devnahian' ); ?> &rarr;</a>
							</div>
						</div>
					</article>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Open-Source WordPress.org Plugins (Live API with Fallback) -->
	<section id="dnth-plugins" class="dnth-section dnth-surface-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'Free Plugins', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'My WordPress.org Plugins', 'devnahian' ); ?></h2>
				<p>
					<?php
					if ( $live_plugin_count > 0 ) {
						printf(
							/* translators: 1: Number of plugins, 2: Active installs count, 3: Author slug. */
							esc_html__( '%1$d live plugins on WordPress.org (@%3$s) with %2$s+ active installations.', 'devnahian' ),
							absint( $live_plugin_count ),
							esc_html( number_format_i18n( $live_install_sum ) ),
							esc_html( $wp_author_slug )
						);
					} else {
						esc_html_e( 'Free plugins I built and maintain on the official WordPress directory for site owners and developers.', 'devnahian' );
					}
					?>
				</p>
			</div>

			<div class="dnth-plugins-grid">
				<?php if ( ! empty( $wporg_plugins ) ) : ?>
					<?php
					$featured_plugins = array_slice( $wporg_plugins, 0, 6 );
					foreach ( $featured_plugins as $plugin ) :
						$plugin      = (object) $plugin;
						$p_slug      = isset( $plugin->slug ) ? $plugin->slug : '';
						$p_name      = isset( $plugin->name ) ? html_entity_decode( wp_strip_all_tags( $plugin->name ), ENT_QUOTES, 'UTF-8' ) : '';
						$p_desc      = isset( $plugin->short_description ) ? wp_strip_all_tags( $plugin->short_description ) : '';
						$p_ver       = ! empty( $plugin->version ) ? 'v' . ltrim( $plugin->version, 'vV' ) : 'v1.0';
						$p_installs  = isset( $plugin->active_installs ) ? absint( $plugin->active_installs ) : 0;
						$p_inst_text = $p_installs >= 10 ? number_format_i18n( $p_installs ) . '+' : __( '<10', 'devnahian' );
						$p_url       = 'https://wordpress.org/plugins/' . rawurlencode( $p_slug ) . '/';
						$p_icons     = isset( $plugin->icons ) ? (array) $plugin->icons : array();
						$p_icon_url  = ! empty( $p_icons['2x'] ) ? $p_icons['2x'] : ( ! empty( $p_icons['1x'] ) ? $p_icons['1x'] : '' );
						?>
						<div class="dnth-plugin-card">
							<div>
								<div class="dnth-plugin-top">
									<div class="dnth-plugin-icon">
										<?php if ( $p_icon_url ) : ?>
											<img src="<?php echo esc_url( $p_icon_url ); ?>" alt="<?php echo esc_attr( $p_name ); ?>" loading="lazy">
										<?php else : ?>
											<?php echo esc_html( strtoupper( substr( preg_replace( '/[^a-zA-Z]/', '', $p_name ), 0, 2 ) ?: 'WP' ) ); ?>
										<?php endif; ?>
									</div>
									<span class="dnth-plugin-version"><?php echo esc_html( $p_ver ); ?></span>
								</div>
								<h3><a href="<?php echo esc_url( $p_url ); ?>" target="_blank" rel="noopener noreferrer" style="color:inherit;text-decoration:none;"><?php echo esc_html( $p_name ); ?></a></h3>
								<p><?php echo esc_html( $p_desc ); ?></p>
							</div>
							<div class="dnth-plugin-stats">
								<span><?php echo esc_html( $p_inst_text ); ?> <?php esc_html_e( 'Active', 'devnahian' ); ?></span>
								<a href="<?php echo esc_url( $p_url ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--dnth-primary-dark,#0284c7);"><?php esc_html_e( 'Download Free', 'devnahian' ); ?> &nearr;</a>
							</div>
						</div>
					<?php endforeach; ?>
				<?php else : ?>
					<div class="dnth-plugin-card">
						<div>
							<div class="dnth-plugin-top">
								<div class="dnth-plugin-icon">EL</div>
								<span class="dnth-plugin-version">v1.4.0</span>
							</div>
							<h3><?php esc_html_e( 'Awesome Team Widgets for Elementor', 'devnahian' ); ?></h3>
							<p><?php esc_html_e( 'Display your team members in clean grids or sliders with photos, roles, and social links in minutes.', 'devnahian' ); ?></p>
						</div>
						<div class="dnth-plugin-stats">
							<span>&#9733; 5.0 Rating</span>
							<a href="<?php echo esc_url( $wporg_profile ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--dnth-primary-dark,#0284c7);"><?php esc_html_e( 'Download Free', 'devnahian' ); ?> &nearr;</a>
						</div>
					</div>

					<div class="dnth-plugin-card">
						<div>
							<div class="dnth-plugin-top">
								<div class="dnth-plugin-icon">SEO</div>
								<span class="dnth-plugin-version">v2.1.0</span>
							</div>
							<h3><?php esc_html_e( 'Clean Schema & Meta Toolkit', 'devnahian' ); ?></h3>
							<p><?php esc_html_e( 'Helps Google and social networks understand your pages better with automatic meta tags and clean schema.', 'devnahian' ); ?></p>
						</div>
						<div class="dnth-plugin-stats">
							<span>&#9733; 5.0 Rating</span>
							<a href="<?php echo esc_url( $wporg_profile ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--dnth-primary-dark,#0284c7);"><?php esc_html_e( 'Download Free', 'devnahian' ); ?> &nearr;</a>
						</div>
					</div>

					<div class="dnth-plugin-card">
						<div>
							<div class="dnth-plugin-top">
								<div class="dnth-plugin-icon">UI</div>
								<span class="dnth-plugin-version">v1.2.5</span>
							</div>
							<h3><?php esc_html_e( 'Post Views & Read-Time Insights', 'devnahian' ); ?></h3>
							<p><?php esc_html_e( 'See how many real visitors read your posts each day and how long they stay—without slowing down your site.', 'devnahian' ); ?></p>
						</div>
						<div class="dnth-plugin-stats">
							<span>&#9733; 5.0 Rating</span>
							<a href="<?php echo esc_url( $wporg_profile ); ?>" target="_blank" rel="noopener noreferrer" style="color:var(--dnth-primary-dark,#0284c7);"><?php esc_html_e( 'Download Free', 'devnahian' ); ?> &nearr;</a>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- 6 Random Video Tutorials Section with Thumbnails -->
	<section id="dnth-videos" class="dnth-section dnth-dark-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow" style="background:rgba(56,189,248,0.14);border-color:rgba(56,189,248,0.3);color:#7dd3fc;"><?php esc_html_e( 'Video Tutorials', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'Watch Full Website Builds on YouTube', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( '6 random tutorials from Code with Abdullah Nahian on every load—tap any video to preview or watch on YouTube.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-videos-grid">
				<?php foreach ( $video_items as $vid ) : ?>
					<?php
					$vid_id    = preg_replace( '/[^a-zA-Z0-9_-]/', '', $vid['video_id'] );
					$thumb_url = 'https://i.ytimg.com/vi/' . $vid_id . '/hqdefault.jpg';
					?>
					<button
						type="button"
						class="dnth-video-tile"
						data-dnth-title="<?php echo esc_attr( $vid['title'] ); ?>"
						data-dnth-url="<?php echo esc_url( $vid['url'] ); ?>"
					>
						<img class="dnth-vid-bg" src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $vid['title'] ); ?>" loading="lazy">
						<span class="dnth-vid-time"><?php echo esc_html( $vid['duration'] ); ?></span>
						<span class="dnth-play-circle" aria-hidden="true">&#9654;</span>
						<div class="dnth-vid-meta">
							<span><?php echo esc_html( $vid['category'] ); ?></span>
							<strong><?php echo esc_html( $vid['title'] ); ?></strong>
						</div>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- FAQ Section -->
	<section id="dnth-faq" class="dnth-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'Questions & Answers', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Quick answers about hiring me for a project or watching tutorials.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-faq-list">
				<details class="dnth-faq-box" open>
					<summary>
						<span><?php esc_html_e( 'Can I hire you to build a custom website or WordPress plugin?', 'devnahian' ); ?></span>
						<span class="dnth-faq-plus">+</span>
					</summary>
					<div class="dnth-faq-body">
						<?php
						printf(
							/* translators: 1: Email address, 2: Phone number. */
							esc_html__( 'Yes! I work with businesses and agencies to build custom WordPress themes, plugins, Elementor widgets, and online stores. Send me your idea at %1$s or call %2$s.', 'devnahian' ),
							'<strong>' . esc_html( $contact_email ) . '</strong>',
							'<strong>' . esc_html( $contact_phone ) . '</strong>'
						);
						?>
					</div>
				</details>

				<details class="dnth-faq-box">
					<summary>
						<span><?php esc_html_e( 'Are the YouTube tutorials free to watch?', 'devnahian' ); ?></span>
						<span class="dnth-faq-plus">+</span>
					</summary>
					<div class="dnth-faq-body">
						<?php esc_html_e( 'Yes, all video tutorials on the channel are free to watch. Click any video card above to open the tutorial directly on YouTube.', 'devnahian' ); ?>
					</div>
				</details>

				<details class="dnth-faq-box">
					<summary>
						<span><?php esc_html_e( 'Where can I get help if I get stuck while building a site?', 'devnahian' ); ?></span>
						<span class="dnth-faq-plus">+</span>
					</summary>
					<div class="dnth-faq-body">
						<?php esc_html_e( 'You can reach out via email, WhatsApp, or our community channels to ask questions and get help with your project.', 'devnahian' ); ?>
					</div>
				</details>

				<details class="dnth-faq-box">
					<summary>
						<span><?php esc_html_e( 'Do I need prior coding experience for beginner tutorials?', 'devnahian' ); ?></span>
						<span class="dnth-faq-plus">+</span>
					</summary>
					<div class="dnth-faq-body">
						<?php esc_html_e( 'Not at all. Beginner tutorials start from the very first step and explain everything clearly with real examples.', 'devnahian' ); ?>
					</div>
				</details>
			</div>
		</div>
	</section>

	<!-- Blog Section (Dynamic WP_Query for 3 Latest Posts) -->
	<section id="dnth-blog" class="dnth-section dnth-blog-section">
		<div class="dnth-container">
			<div class="dnth-blog-header-row">
				<div class="dnth-blog-header-copy">
					<span class="dnth-eyebrow"><?php esc_html_e( 'Latest Insights', 'devnahian' ); ?></span>
					<h2><?php esc_html_e( 'Explore Our Recent Blog Posts', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Stay updated with fresh insights, practical tips, and in-depth guides crafted to help you grow your skills and stay ahead in the digital world.', 'devnahian' ); ?></p>
				</div>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>" class="dnth-btn dnth-btn-outline dnth-btn-sm"><?php esc_html_e( 'View All Posts', 'devnahian' ); ?> &rarr;</a>
			</div>

			<div class="dnth-blog-grid">
				<?php
				$args = array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				);

				$latest_posts_query = new WP_Query( $args );

				if ( $latest_posts_query->have_posts() ) :
					$blog_gradients = array(
						'linear-gradient(135deg,#0f172a,#0284c7)',
						'linear-gradient(135deg,#064e3b,#059669)',
						'linear-gradient(135deg,#312e81,#6366f1)',
					);
					$b_idx          = 0;

					while ( $latest_posts_query->have_posts() ) :
						$latest_posts_query->the_post();
						$author_id     = get_the_author_meta( 'ID' );
						$categories    = get_the_category();
						$primary_cat   = ! empty( $categories ) ? $categories[0]->name : __( 'Article', 'devnahian' );
						$cover_bg      = $blog_gradients[ $b_idx % count( $blog_gradients ) ];
						$b_idx++;
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'dnth-blog-card' ); ?>>
							<a href="<?php the_permalink(); ?>" class="dnth-blog-cover" style="background:<?php echo esc_attr( $cover_bg ); ?>;">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
								<?php endif; ?>
								<span class="dnth-blog-cat"><?php echo esc_html( $primary_cat ); ?></span>
								<div class="dnth-blog-cover-title"><?php the_title(); ?></div>
							</a>
							<div class="dnth-blog-body">
								<div class="dnth-blog-meta">
									<?php echo wp_kses_post( get_avatar( $author_id, 44 ) ); ?>
									<span><?php echo esc_html( get_the_author() ); ?></span>
									<span>&bull;</span>
									<span><?php echo esc_html( get_the_date() ); ?></span>
								</div>
								<h3 class="dnth-blog-title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="dnth-blog-excerpt">
									<?php echo esc_html( wp_trim_words( get_the_excerpt(), 20, '...' ) ); ?>
								</p>
								<a href="<?php the_permalink(); ?>" class="dnth-blog-foot">
									<span><?php esc_html_e( 'Read Article', 'devnahian' ); ?></span>
									<span>&rarr;</span>
								</a>
							</div>
						</article>
						<?php
					endwhile;
				else :
					get_template_part( 'template-parts/content', 'none' );
				endif;

				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>

</main><!-- #main -->

<!-- Video Modal -->
<div class="dnth-modal" id="dnth-video-modal" role="dialog" aria-modal="true" aria-labelledby="dnth-modal-heading">
	<div class="dnth-modal-dialog">
		<div class="dnth-modal-top">
			<h3 id="dnth-modal-heading" style="font-size:17px;margin:0;"><?php esc_html_e( 'Video Tutorial', 'devnahian' ); ?></h3>
			<button type="button" class="dnth-modal-close" id="dnth-modal-close" aria-label="<?php esc_attr_e( 'Close modal', 'devnahian' ); ?>">&times;</button>
		</div>
		<div class="dnth-modal-player">
			<p style="font-size:15px;color:#e0f2fe;max-width:440px;margin:0;"><?php esc_html_e( 'Watch the full step-by-step video tutorial on YouTube.', 'devnahian' ); ?></p>
			<a id="dnth-modal-watch-link" href="<?php echo esc_url( $youtube_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-primary"><?php esc_html_e( 'Watch on YouTube', 'devnahian' ); ?> &nearr;</a>
		</div>
	</div>
</div>

<script>
	document.addEventListener('DOMContentLoaded', function () {
		// 0. Copy Code Snippet in Hero Showcase
		const dnthSnippetBtn = document.getElementById('dnth-copy-snippet');
		const dnthSnippetEl = document.getElementById('dnth-code-snippet-text');
		if (dnthSnippetBtn && dnthSnippetEl && navigator.clipboard) {
			dnthSnippetBtn.addEventListener('click', function () {
				const snippetText = dnthSnippetEl.innerText.trim();
				navigator.clipboard.writeText(snippetText).then(function () {
					dnthSnippetBtn.textContent = '<?php echo esc_js( __( 'Copied!', 'devnahian' ) ); ?>';
					setTimeout(function () {
						dnthSnippetBtn.textContent = '<?php echo esc_js( __( 'Copy', 'devnahian' ) ); ?>';
					}, 1800);
				});
			});
		}

		// 1. One-Click Copy Email in Hiring CTA
		const dnthCopyBtn = document.getElementById('dnth-copy-email');
		if (dnthCopyBtn && navigator.clipboard) {
			dnthCopyBtn.addEventListener('click', function () {
				const email = dnthCopyBtn.getAttribute('data-dnth-email');
				navigator.clipboard.writeText(email).then(function () {
					dnthCopyBtn.textContent = '<?php echo esc_js( __( 'Copied!', 'devnahian' ) ); ?>';
					setTimeout(function () {
						dnthSnippetBtn.textContent = '<?php echo esc_js( __( 'Copy', 'devnahian' ) ); ?>';
					}, 2000);
				});
			});
		}

		// 2. Video Preview Lightbox
		const dnthModal = document.getElementById('dnth-video-modal');
		const dnthModalHeading = document.getElementById('dnth-modal-heading');
		const dnthWatchLink = document.getElementById('dnth-modal-watch-link');
		const dnthCloseBtn = document.getElementById('dnth-modal-close');

		document.querySelectorAll('.dnth-video-tile').forEach(function (tile) {
			tile.addEventListener('click', function () {
				dnthModalHeading.textContent = tile.getAttribute('data-dnth-title');
				const vidUrl = tile.getAttribute('data-dnth-url');
				if (dnthWatchLink && vidUrl) {
					dnthWatchLink.href = vidUrl;
				}
				dnthModal.classList.add('dnth-open');
			});
		});

		function dnthCloseModal() {
			if (dnthModal) dnthModal.classList.remove('dnth-open');
		}

		if (dnthCloseBtn) dnthCloseBtn.addEventListener('click', dnthCloseModal);
		if (dnthModal) {
			dnthModal.addEventListener('click', function (e) {
				if (e.target === dnthModal) dnthCloseModal();
			});
		}
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && dnthModal && dnthModal.classList.contains('dnth-open')) {
				dnthCloseModal();
			}
		});
	});
</script>

<?php
get_footer();