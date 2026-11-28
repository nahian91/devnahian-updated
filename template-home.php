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

// 2. Dynamic Post / Course / Project Counts for Hero Metrics.
$published_posts_count  = (int) wp_count_posts( 'post' )->publish;
$course_cpt_name        = post_type_exists( 'courses' ) ? 'courses' : ( post_type_exists( 'course' ) ? 'course' : '' );
$published_courses_cnt  = $course_cpt_name ? (int) wp_count_posts( $course_cpt_name )->publish : 0;
$project_cpt_name       = post_type_exists( 'project' ) ? 'project' : ( post_type_exists( 'projects' ) ? 'projects' : '' );
$published_projects_cnt = $project_cpt_name ? (int) wp_count_posts( $project_cpt_name )->publish : 0;

$metric_1_val = $live_plugin_count > 0 ? $live_plugin_count . '+' : '15+';
$metric_1_lbl = __( 'WP.org Plugins', 'devnahian' );

$metric_2_val = $published_projects_cnt > 0 ? $published_projects_cnt . '+' : ( $published_posts_count > 0 ? $published_posts_count . '+' : '80+' );
$metric_2_lbl = $published_projects_cnt > 0 ? __( 'Projects Built', 'devnahian' ) : ( $published_posts_count > 0 ? __( 'Published Guides', 'devnahian' ) : __( 'Sites Built', 'devnahian' ) );

$metric_3_val = $live_install_sum > 0 ? number_format_i18n( $live_install_sum ) . '+' : ( $published_courses_cnt > 0 ? $published_courses_cnt . '+' : '500+' );
$metric_3_lbl = $live_install_sum > 0 ? __( 'Active Installs', 'devnahian' ) : ( $published_courses_cnt > 0 ? __( 'Active Courses', 'devnahian' ) : __( 'Students', 'devnahian' ) );

// 3. Dynamic Contact & Social Links (Customizer-ready with sensible defaults).
$contact_phone = get_theme_mod( 'dnth_contact_phone', '+880 1686-195607' );
$contact_email = get_theme_mod( 'dnth_contact_email', 'nahiansylhet@gmail.com' );
$contact_wa    = get_theme_mod( 'dnth_contact_whatsapp', 'https://wa.me/8801686195607' );
$youtube_url   = get_theme_mod( 'dnth_youtube_url', 'https://www.youtube.com/@CodewithAbdullahNahian' );
$wporg_profile = 'https://profiles.wordpress.org/' . rawurlencode( $wp_author_slug ) . '/';

$current_user_id = get_current_user_id();
$author_avatar   = $current_user_id
	? get_avatar_url( $current_user_id, array( 'size' => 200 ) )
	: 'https://ui-avatars.com/api/?name=Abdullah+Nahian&size=200&background=0ea5e9&color=fff';

// 4. Video Tutorials from "Code with Abdullah Nahian" (CPT 'tutorial' if present, else channel videos).
$video_items = array();
if ( post_type_exists( 'tutorial' ) ) {
	$video_query = new WP_Query(
		array(
			'post_type'           => 'tutorial',
			'post_status'         => 'publish',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $video_query->have_posts() ) {
		while ( $video_query->have_posts() ) {
			$video_query->the_post();
			$vid_id        = get_the_ID();
			$vid_url       = get_post_meta( $vid_id, 'video_url', true );
			$vid_time      = get_post_meta( $vid_id, 'video_duration', true );
			$vid_terms     = get_the_terms( $vid_id, 'category' );
			$video_items[] = array(
				'title'    => get_the_title(),
				'category' => ( ! empty( $vid_terms ) && ! is_wp_error( $vid_terms ) ) ? $vid_terms[0]->name : __( 'Tutorial', 'devnahian' ),
				'duration' => $vid_time ? $vid_time : 'HD',
				'url'      => $vid_url ? $vid_url : $youtube_url,
				'thumb'    => has_post_thumbnail() ? get_the_post_thumbnail_url( $vid_id, 'medium_large' ) : '',
			);
		}
		wp_reset_postdata();
	}
}

if ( empty( $video_items ) ) {
	$video_items = array(
		array(
			'title'    => __( 'How to Make a Digital Agency Website with WordPress & Elementor FREE (2026)', 'devnahian' ),
			'category' => __( 'WordPress & Elementor', 'devnahian' ),
			'duration' => '40:46',
			'url'      => 'https://www.youtube.com/watch?v=m7BmjZb_Upg',
			'thumb'    => '',
		),
		array(
			'title'    => __( 'How to Build a Professional Car Booking Website in WordPress with ACF Pro & Elementor', 'devnahian' ),
			'category' => __( 'ACF Pro & Elementor', 'devnahian' ),
			'duration' => '3:10:11',
			'url'      => 'https://www.youtube.com/watch?v=5jHl7SHouAw',
			'thumb'    => '',
		),
		array(
			'title'    => __( 'How to Make a Modern WooCommerce Loop Grid in Elementor Pro', 'devnahian' ),
			'category' => __( 'WooCommerce & Elementor', 'devnahian' ),
			'duration' => '08:29',
			'url'      => 'https://www.youtube.com/watch?v=TrY4X0qHz9Q',
			'thumb'    => '',
		),
	);
}
?>

<style>
	/* ==========================================================================
	   DNTH HOME PAGE STYLES (HERO, SERVICES, PLUGINS, HIRE CTA, COURSES, VIDEOS, FAQ, BLOG)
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
		grid-template-columns: 1.15fr 0.85fr;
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

	/* Hero Right: Developer Card */
	.dnth-hero-showcase {
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 28px;
		padding: 24px;
	}

	.dnth-mentor-header {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px;
		padding-bottom: 18px;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		margin-bottom: 18px;
	}

	.dnth-mentor-id {
		display: flex;
		align-items: center;
		gap: 14px;
	}

	.dnth-mentor-avatar {
		width: 54px;
		height: 54px;
		border-radius: 15px;
		object-fit: cover;
		border: 2px solid var(--dnth-primary, #0ea5e9);
		flex-shrink: 0;
	}

	.dnth-mentor-meta h3 {
		font-size: 16.5px;
		font-weight: 700;
		color: var(--dnth-text-heading, #0f172a);
		margin: 0;
	}

	.dnth-mentor-meta p {
		font-size: 13px;
		color: var(--dnth-primary-dark, #0284c7);
		font-weight: 600;
		margin: 2px 0 0;
	}

	.dnth-verified-tag {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		padding: 4px 9px;
		border-radius: 999px;
		background: rgba(16, 185, 129, 0.12);
		border: 1px solid rgba(16, 185, 129, 0.28);
		color: #059669;
	}

	.dnth-code-window {
		background: #0b1120;
		border: 1px solid rgba(255, 255, 255, 0.1);
		border-radius: 14px;
		padding: 15px 16px;
		margin-bottom: 16px;
		font-size: 12px;
		line-height: 1.75;
		color: #cbd5e1;
		overflow-x: auto;
	}

	.dnth-code-dots {
		display: flex;
		gap: 6px;
		margin-bottom: 10px;
	}

	.dnth-code-dots span {
		width: 9px;
		height: 9px;
		border-radius: 50%;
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
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 11px;
		padding: 11px 13px;
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 6px;
		font-size: 12.5px;
		font-weight: 600;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-eco-pill span:last-child {
		color: var(--dnth-primary-dark, #0284c7);
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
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

	/* What I Do Bento Grid */
	.dnth-bento-grid {
		display: grid;
		grid-template-columns: repeat(12, 1fr);
		gap: 20px;
	}

	.dnth-bento-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 20px;
		padding: 28px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-bento-card:hover {
		transform: translateY(-4px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-span-7 { grid-column: span 7; }
	.dnth-span-5 { grid-column: span 5; }

	.dnth-bento-icon {
		width: 46px;
		height: 46px;
		border-radius: 12px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		font-size: 20px;
		margin-bottom: 16px;
		border: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-bento-card h3 {
		font-size: 19.5px;
		font-weight: 800;
		margin: 0 0 8px;
		letter-spacing: -0.3px;
	}

	.dnth-bento-card p {
		color: var(--dnth-text-body, #475569);
		font-size: 14.5px;
		margin: 0 0 20px;
	}

	.dnth-tag-row {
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

	/* Direct Hiring CTA Section */
	.dnth-hire-section {
		padding: 0 0 80px;
		background: var(--dnth-bg-surface, #ffffff);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-hire-card {
		background: var(--dnth-bg-page, #f8fafc);
		border: 1px solid var(--dnth-border, #e2e8f0);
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
		color: #059669;
		background: rgba(16, 185, 129, 0.12);
		border: 1px solid rgba(16, 185, 129, 0.28);
		padding: 5px 12px;
		border-radius: 999px;
		margin-bottom: 14px;
	}

	.dnth-hire-status-dot {
		width: 7px;
		height: 7px;
		border-radius: 50%;
		background: #10b981;
	}

	.dnth-hire-copy h3 {
		font-size: clamp(23px, 3.2vw, 30px);
		font-weight: 800;
		letter-spacing: -0.6px;
		line-height: 1.22;
		color: var(--dnth-text-heading, #0f172a);
		margin: 0 0 12px;
	}

	.dnth-hire-copy p {
		font-size: 15px;
		color: var(--dnth-text-body, #475569);
		line-height: 1.7;
		margin: 0 0 22px;
		max-width: 520px;
	}

	.dnth-hire-actions {
		display: flex;
		flex-wrap: wrap;
		gap: 10px;
	}

	.dnth-hire-methods {
		display: grid;
		grid-template-columns: repeat(2, 1fr);
		gap: 12px;
	}

	.dnth-hire-item {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 14px;
		padding: 14px 16px;
		display: flex;
		align-items: flex-start;
		justify-content: space-between;
		gap: 10px;
		text-decoration: none;
		color: inherit;
		transition: border-color 0.2s cubic-bezier(0.22, 1, 0.36, 1), transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	a.dnth-hire-item:hover {
		border-color: var(--dnth-primary, #0ea5e9);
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
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		color: var(--dnth-primary-dark, #0284c7);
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
		color: var(--dnth-text-muted, #64748b);
	}

	.dnth-hire-item strong {
		display: block;
		font-size: 13.5px;
		font-weight: 700;
		color: var(--dnth-text-heading, #0f172a);
		word-break: break-word;
		margin-top: 2px;
	}

	.dnth-copy-btn {
		min-height: 30px;
		padding: 4px 9px;
		border-radius: 7px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-body, #475569);
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		cursor: pointer;
		flex-shrink: 0;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-copy-btn:hover {
		border-color: var(--dnth-primary, #0ea5e9);
		color: var(--dnth-primary-dark, #0284c7);
	}

	/* Courses Section */
	.dnth-courses-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 24px;
	}

	.dnth-course-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 14px;
		overflow: hidden;
		display: flex;
		flex-direction: column;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-course-card:hover {
		transform: translateY(-5px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-course-banner {
		position: relative;
		aspect-ratio: 16 / 9;
		padding: 18px;
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		color: #fff;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		overflow: hidden;
		text-decoration: none;
	}

	.dnth-course-banner img {
		position: absolute;
		inset: 0;
		width: 100%;
		height: 100%;
		object-fit: cover;
		z-index: 0;
	}

	.dnth-course-banner::after {
		content: "";
		position: absolute;
		inset: 0;
		background: linear-gradient(180deg, rgba(5, 8, 17, 0.25) 0%, rgba(5, 8, 17, 0.78) 100%);
		z-index: 1;
	}

	.dnth-banner-top,
	.dnth-banner-headline {
		position: relative;
		z-index: 2;
	}

	.dnth-banner-top {
		display: flex;
		justify-content: space-between;
		align-items: center;
		gap: 8px;
	}

	.dnth-pill-free {
		background: rgba(5, 8, 17, 0.78);
		border: 1px solid rgba(255, 255, 255, 0.16);
		color: #38bdf8;
		font-size: 11px;
		font-weight: 800;
		padding: 4px 10px;
		border-radius: 6px;
		text-transform: uppercase;
		letter-spacing: 0.5px;
	}

	.dnth-pill-level {
		background: rgba(255, 255, 255, 0.16);
		color: #fff;
		font-size: 11px;
		font-weight: 600;
		padding: 4px 10px;
		border-radius: 6px;
	}

	.dnth-banner-headline {
		font-size: 16px;
		font-weight: 800;
		line-height: 1.32;
	}

	.dnth-course-content {
		padding: 18px 20px 20px;
		display: flex;
		flex-direction: column;
		flex: 1;
	}

	.dnth-course-meta-top {
		display: flex;
		align-items: center;
		justify-content: space-between;
		font-size: 12.5px;
		color: var(--dnth-text-muted, #64748b);
		margin-bottom: 8px;
	}

	.dnth-stars {
		color: #f59e0b;
		font-weight: 700;
	}

	.dnth-course-name {
		font-size: 16px;
		font-weight: 700;
		line-height: 1.4;
		color: var(--dnth-text-heading, #0f172a);
		margin: 0 0 8px;
	}

	.dnth-course-name a {
		color: inherit;
		text-decoration: none;
	}

	.dnth-course-summary {
		font-size: 13.5px;
		color: var(--dnth-text-body, #475569);
		margin: 0 0 14px;
	}

	.dnth-course-specs-row {
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 10px;
		margin-bottom: 14px;
		padding: 9px 12px;
		border-radius: 10px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		font-size: 12.5px;
		font-weight: 600;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-course-duration-badge {
		display: inline-flex;
		align-items: center;
		gap: 5px;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11.5px;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-course-price-tag {
		font-family: 'JetBrains Mono', monospace;
		font-size: 12.5px;
		font-weight: 700;
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-course-price-tag.is-free {
		color: #059669;
	}

	[data-dnth-theme="dark"] .dnth-course-price-tag.is-free {
		color: #34d399;
	}

	.dnth-course-price-old {
		text-decoration: line-through;
		opacity: 0.65;
		font-weight: 500;
		margin-right: 4px;
		color: var(--dnth-text-muted, #64748b);
	}

	.dnth-course-bottom {
		margin-top: auto;
		padding-top: 14px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 12px;
	}

	.dnth-author-chip {
		display: flex;
		align-items: center;
		gap: 8px;
		font-size: 12.5px;
		font-weight: 600;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-author-chip img {
		width: 24px;
		height: 24px;
		border-radius: 50%;
	}

	.dnth-enroll-link {
		display: inline-flex;
		align-items: center;
		min-height: 36px;
		font-size: 13px;
		font-weight: 700;
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
		padding: 6px 13px;
		border-radius: 8px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-course-card:hover .dnth-enroll-link {
		background: #0ea5e9;
		border-color: #0ea5e9;
		color: #fff;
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
		background: linear-gradient(180deg, rgba(5, 8, 17, 0.16) 0%, rgba(5, 8, 17, 0.88) 100%);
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
		background: rgba(5, 8, 17, 0.82);
		border: 1px solid rgba(255, 255, 255, 0.12);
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

	/* Blog Section & CTA Banner */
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
		margin-bottom: 64px;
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

	.dnth-cta-banner {
		background: linear-gradient(135deg, #0b1120 0%, #1e1b4b 100%);
		border: 1px solid rgba(255, 255, 255, 0.14);
		border-radius: 28px;
		padding: 42px;
		color: #fff;
		display: flex;
		align-items: center;
		justify-content: space-between;
		flex-wrap: wrap;
		gap: 24px;
	}

	.dnth-cta-banner h3 {
		font-size: clamp(22px, 3vw, 30px);
		font-weight: 800;
		letter-spacing: -0.5px;
		margin: 0 0 8px;
	}

	.dnth-cta-banner p {
		color: #cbd5e1;
		font-size: 15px;
		max-width: 520px;
		margin: 0;
	}

	.dnth-cta-actions {
		display: flex;
		flex-wrap: wrap;
		gap: 12px;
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
		.dnth-span-7,
		.dnth-span-5 {
			grid-column: span 12;
		}
		.dnth-courses-grid,
		.dnth-plugins-grid,
		.dnth-videos-grid,
		.dnth-blog-grid {
			grid-template-columns: repeat(2, 1fr);
		}
	}

	@media (max-width: 768px) {
		.dnth-hero {
			padding: 44px 0 56px;
		}
		.dnth-section {
			padding: 58px 0;
		}
		.dnth-hire-section {
			padding-bottom: 58px;
		}
		.dnth-hire-card {
			padding: 24px 18px;
		}
		.dnth-cta-banner {
			padding: 28px 20px;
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
		.dnth-hire-methods,
		.dnth-eco-pills,
		.dnth-courses-grid,
		.dnth-plugins-grid,
		.dnth-videos-grid,
		.dnth-blog-grid {
			grid-template-columns: 1fr;
		}
		.dnth-cta-actions {
			width: 100%;
			flex-direction: column;
		}
		.dnth-cta-actions .dnth-btn {
			width: 100%;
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
					<?php echo esc_html( get_theme_mod( 'dnth_hero_sub', __( 'Hi, I’m Abdullah Nahian. I create custom WordPress themes, plugins, and clean websites for businesses—and share free, step-by-step courses to help new developers grow.', 'devnahian' ) ) ); ?>
				</p>

				<div class="dnth-hero-buttons">
					<a href="#dnth-hire-cta" class="dnth-btn dnth-btn-primary"><?php esc_html_e( 'Hire Me for a Project', 'devnahian' ); ?> &rarr;</a>
					<a href="#dnth-courses" class="dnth-btn dnth-btn-outline"><?php esc_html_e( 'Browse Free Courses', 'devnahian' ); ?></a>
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

			<!-- Right Developer Profile Card -->
			<aside class="dnth-hero-showcase" aria-label="<?php esc_attr_e( 'Developer Summary', 'devnahian' ); ?>">
				<div class="dnth-mentor-header">
					<div class="dnth-mentor-id">
						<img class="dnth-mentor-avatar" src="<?php echo esc_url( $author_avatar ); ?>" alt="<?php esc_attr_e( 'Abdullah Nahian', 'devnahian' ); ?>">
						<div class="dnth-mentor-meta">
							<h3><?php echo esc_html( get_theme_mod( 'dnth_developer_name', __( 'Abdullah Nahian', 'devnahian' ) ) ); ?></h3>
							<p><?php echo esc_html( get_theme_mod( 'dnth_developer_role', __( 'WordPress & Full-Stack Developer', 'devnahian' ) ) ); ?></p>
						</div>
					</div>
					<span class="dnth-verified-tag">@<?php echo esc_html( $wp_author_slug ); ?></span>
				</div>

				<div class="dnth-code-window dnth-mono">
					<div class="dnth-code-dots">
						<span style="background:#ef4444;"></span>
						<span style="background:#f59e0b;"></span>
						<span style="background:#10b981;"></span>
					</div>
					<div><span class="dnth-c-comment">// Clean, fast &amp; secure WordPress code</span></div>
					<div><span class="dnth-c-keyword">add_action</span>( <span class="dnth-c-str">'init'</span>, <span class="dnth-c-keyword">function</span>() {</div>
					<div>&nbsp;&nbsp;<span class="dnth-c-fn">dnth_build_custom_website</span>();</div>
					<div>&nbsp;&nbsp;<span class="dnth-c-fn">dnth_create_wp_plugins</span>();</div>
					<div>} );</div>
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

	<!-- What I Do -->
	<section id="dnth-services" class="dnth-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'What I Do', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'Simple, Reliable Web Development', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Whether you need a custom WordPress plugin, a fast business website, or an online store, I build things that are easy to manage.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-bento-grid">
				<div class="dnth-bento-card dnth-span-7">
					<div>
						<div class="dnth-bento-icon" style="background:#e0f2fe;color:#0284c7;">&#9881;</div>
						<h3><?php esc_html_e( 'Custom WordPress Plugins', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'Need a feature that existing plugins don’t offer? I build lightweight, secure plugins tailored to your exact workflow—from booking forms and payment gateways to custom dashboards.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">PHP &amp; MySQL</span>
						<span class="dnth-tech-tag">Payment Gateways</span>
						<span class="dnth-tech-tag">Custom Dashboards</span>
						<span class="dnth-tech-tag">Fast &amp; Secure</span>
					</div>
				</div>

				<div class="dnth-bento-card dnth-span-5">
					<div>
						<div class="dnth-bento-icon" style="background:#eef2ff;color:#4f46e5;">&#9638;</div>
						<h3><?php esc_html_e( 'Custom Gutenberg Blocks', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'I turn complex layouts into simple drag-and-drop WordPress blocks so you can edit pages visually without touching code.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">Block Editor</span>
						<span class="dnth-tech-tag">React</span>
						<span class="dnth-tech-tag">Easy Editing</span>
					</div>
				</div>

				<div class="dnth-bento-card dnth-span-5">
					<div>
						<div class="dnth-bento-icon" style="background:#fef3c7;color:#d97706;">&#9998;</div>
						<h3><?php esc_html_e( 'Elementor Websites & Widgets', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'Clean, mobile-friendly websites built with Elementor, plus custom widgets whenever your design needs something special.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">Elementor</span>
						<span class="dnth-tech-tag">Custom Widgets</span>
						<span class="dnth-tech-tag">Mobile Ready</span>
					</div>
				</div>

				<div class="dnth-bento-card dnth-span-7">
					<div>
						<div class="dnth-bento-icon" style="background:#dcfce7;color:#15803d;">&#128187;</div>
						<h3><?php esc_html_e( 'Business Websites & Online Stores', 'devnahian' ); ?></h3>
						<p><?php esc_html_e( 'Complete websites and WooCommerce stores built from scratch—fast loading, SEO-ready, and easy for your team to update every day.', 'devnahian' ); ?></p>
					</div>
					<div class="dnth-tag-row">
						<span class="dnth-tech-tag">Custom Themes</span>
						<span class="dnth-tech-tag">WooCommerce</span>
						<span class="dnth-tech-tag">Fast Loading</span>
						<span class="dnth-tech-tag">SEO Friendly</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Open-Source WordPress.org Plugins (Live API with Fallback) -->
	<section id="dnth-plugins" class="dnth-section dnth-surface-section" style="border-bottom:none;padding-bottom:44px;">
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

	<!-- Hiring CTA Section -->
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

	<!-- Courses Section (No Tabs, Dynamic Tutor LMS Price, Duration & Rating) -->
	<section id="dnth-courses" class="dnth-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'Featured Courses', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'Gain Knowledge That Matters', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Practical video courses in Bangla and English—start from the basics and build real projects at your own pace.', 'devnahian' ); ?></p>
			</div>

			<?php
			$courses_query = null;
			if ( $course_cpt_name ) {
				$courses_query = new WP_Query(
					array(
						'post_type'           => $course_cpt_name,
						'post_status'         => 'publish',
						'posts_per_page'      => 9,
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);
			}

			/**
			 * Get course price info from Tutor LMS / WooCommerce.
			 *
			 * @param int $course_id Course post ID.
			 * @return array{label:string,is_free:bool,sale_price:string,regular_price:string}
			 */
			$dnth_get_course_price_info = function ( $course_id ) {
				$course_id = absint( $course_id );

				$price_type    = get_post_meta( $course_id, '_tutor_course_price_type', true );
				$regular_price = get_post_meta( $course_id, 'tutor_course_price', true );
				$sale_price    = get_post_meta( $course_id, 'tutor_course_sale_price', true );

				if ( 'free' === strtolower( (string) $price_type ) ) {
					return array(
						'label'         => __( 'Free', 'devnahian' ),
						'is_free'       => true,
						'sale_price'    => '',
						'regular_price' => '',
					);
				}

				$woo_product_id = (int) get_post_meta( $course_id, '_tutor_course_product_id', true );
				if ( $woo_product_id > 0 && function_exists( 'wc_get_product' ) ) {
					$product = wc_get_product( $woo_product_id );
					if ( $product ) {
						if ( ! $product->is_purchasable() || (float) $product->get_price() <= 0 ) {
							return array(
								'label'         => __( 'Free', 'devnahian' ),
								'is_free'       => true,
								'sale_price'    => '',
								'regular_price' => '',
							);
						}

						$reg_raw  = $product->get_regular_price();
						$sale_raw = $product->get_sale_price();
						$reg_html = '' !== $reg_raw ? wc_price( (float) $reg_raw ) : '';
						$cur_html = wc_price( (float) $product->get_price() );

						if ( $product->is_on_sale() && '' !== $sale_raw && '' !== $reg_raw ) {
							return array(
								'label'         => wp_strip_all_tags( $cur_html ),
								'is_free'       => false,
								'sale_price'    => wp_strip_all_tags( wc_price( (float) $sale_raw ) ),
								'regular_price' => wp_strip_all_tags( $reg_html ),
							);
						}

						return array(
							'label'         => wp_strip_all_tags( $cur_html ),
							'is_free'       => false,
							'sale_price'    => '',
							'regular_price' => '',
						);
					}
				}

				$effective = ( '' !== (string) $sale_price && (float) $sale_price > 0 ) ? (float) $sale_price : (float) $regular_price;
				if ( $effective <= 0 ) {
					return array(
						'label'         => __( 'Free', 'devnahian' ),
						'is_free'       => true,
						'sale_price'    => '',
						'regular_price' => '',
					);
				}

				$formatted = function_exists( 'wc_price' )
					? wp_strip_all_tags( wc_price( $effective ) )
					: number_format_i18n( $effective, 2 );

				$reg_formatted = ( '' !== (string) $sale_price && (float) $sale_price > 0 && (float) $regular_price > $effective )
					? ( function_exists( 'wc_price' ) ? wp_strip_all_tags( wc_price( (float) $regular_price ) ) : number_format_i18n( (float) $regular_price, 2 ) )
					: '';

				return array(
					'label'         => $formatted,
					'is_free'       => false,
					'sale_price'    => $reg_formatted ? $formatted : '',
					'regular_price' => $reg_formatted,
				);
			};

			/**
			 * Get formatted course duration string from Tutor LMS meta/utilities.
			 *
			 * @param int $course_id Course post ID.
			 * @return string
			 */
			$dnth_get_course_duration = function ( $course_id ) {
				$course_id = absint( $course_id );
				$duration  = get_post_meta( $course_id, '_course_duration', true );

				if ( is_array( $duration ) ) {
					$hours   = isset( $duration['hours'] ) ? absint( $duration['hours'] ) : 0;
					$minutes = isset( $duration['minutes'] ) ? absint( $duration['minutes'] ) : 0;
					$seconds = isset( $duration['seconds'] ) ? absint( $duration['seconds'] ) : 0;

					$parts = array();
					if ( $hours > 0 ) {
						/* translators: %d: Number of hours. */
						$parts[] = sprintf( _n( '%d hr', '%d hrs', $hours, 'devnahian' ), $hours );
					}
					if ( $minutes > 0 ) {
						/* translators: %d: Number of minutes. */
						$parts[] = sprintf( _n( '%d min', '%d mins', $minutes, 'devnahian' ), $minutes );
					}
					if ( empty( $parts ) && $seconds > 0 ) {
						$mins_from_sec = max( 1, (int) round( $seconds / 60 ) );
						/* translators: %d: Number of minutes. */
						$parts[] = sprintf( _n( '%d min', '%d mins', $mins_from_sec, 'devnahian' ), $mins_from_sec );
					}

					if ( ! empty( $parts ) ) {
						return implode( ' ', $parts );
					}
				} elseif ( is_string( $duration ) && '' !== trim( $duration ) ) {
					return trim( $duration );
				}

				if ( function_exists( 'tutor_utils' ) ) {
					$lesson_count = (int) tutor_utils()->get_lesson_count_by_course( $course_id );
					if ( $lesson_count > 0 ) {
						/* translators: %d: Number of lessons. */
						return sprintf( _n( '%d Lesson', '%d Lessons', $lesson_count, 'devnahian' ), $lesson_count );
					}
				}

				return __( 'Self-Paced', 'devnahian' );
			};
			?>

			<style>
				.dnth-course-specs-row {
					display: flex;
					align-items: center;
					justify-content: space-between;
					gap: 10px;
					margin-bottom: 14px;
					padding: 9px 12px;
					border-radius: 10px;
					background: var(--dnth-bg-subtle, #f1f5f9);
					border: 1px solid var(--dnth-border, #e2e8f0);
					font-size: 12.5px;
					font-weight: 600;
					color: var(--dnth-text-body, #475569);
				}

				.dnth-course-duration-badge {
					display: inline-flex;
					align-items: center;
					gap: 5px;
					font-family: 'JetBrains Mono', monospace;
					font-size: 11.5px;
					color: var(--dnth-text-heading, #0f172a);
				}

				.dnth-course-price-tag {
					font-family: 'JetBrains Mono', monospace;
					font-size: 12.5px;
					font-weight: 700;
					color: var(--dnth-primary-dark, #0284c7);
				}

				.dnth-course-price-tag.is-free {
					color: #059669;
				}

				[data-dnth-theme="dark"] .dnth-course-price-tag.is-free {
					color: #34d399;
				}

				.dnth-course-price-old {
					text-decoration: line-through;
					opacity: 0.65;
					font-weight: 500;
					margin-right: 4px;
					color: var(--dnth-text-muted, #64748b);
				}
			</style>

			<div class="dnth-courses-grid" id="dnth-courses-grid">
				<?php if ( $courses_query && $courses_query->have_posts() ) : ?>
					<?php
					$gradients = array(
						'linear-gradient(135deg,#1e293b,#2563eb)',
						'linear-gradient(135deg,#090d16,#0284c7)',
						'linear-gradient(135deg,#0d9488,#0369a1)',
						'linear-gradient(135deg,#312e81,#7c3aed)',
						'linear-gradient(135deg,#be185d,#7e22ce)',
						'linear-gradient(135deg,#0f172a,#059669)',
					);
					$idx       = 0;

					while ( $courses_query->have_posts() ) :
						$courses_query->the_post();
						$c_id        = get_the_ID();
						$bg_gradient = $gradients[ $idx % count( $gradients ) ];
						$idx++;

						$price_info    = $dnth_get_course_price_info( $c_id );
						$duration_text = $dnth_get_course_duration( $c_id );

						$course_level = get_post_meta( $c_id, '_tutor_course_level', true );
						$level_label  = $course_level ? ucfirst( str_replace( '_', ' ', $course_level ) ) : __( 'All Levels', 'devnahian' );

						$rating_avg = '5.0';
						if ( function_exists( 'tutor_utils' ) ) {
							$rating_obj = tutor_utils()->get_course_rating( $c_id );
							if ( $rating_obj && isset( $rating_obj->rating_avg ) && (float) $rating_obj->rating_avg > 0 ) {
								$rating_avg = number_format_i18n( (float) $rating_obj->rating_avg, 1 );
							}
						}

						$c_author_id  = get_the_author_meta( 'ID' );
						$c_avatar_url = get_avatar_url( $c_author_id, array( 'size' => 48 ) );
						$cta_label    = $price_info['is_free'] ? __( 'Join Free', 'devnahian' ) : __( 'View Course', 'devnahian' );
						?>
						<article class="dnth-course-card">
							<a href="<?php the_permalink(); ?>" class="dnth-course-banner" style="background:<?php echo esc_attr( $bg_gradient ); ?>;">
								<?php if ( has_post_thumbnail() ) : ?>
									<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
								<?php endif; ?>
								<div class="dnth-banner-top">
									<span class="dnth-pill-free"><?php echo esc_html( $price_info['label'] ); ?></span>
									<span class="dnth-pill-level"><?php echo esc_html( $level_label ); ?></span>
								</div>
								<div class="dnth-banner-headline"><?php the_title(); ?></div>
							</a>
							<div class="dnth-course-content">
								<div class="dnth-course-meta-top">
									<span><?php echo esc_html( $level_label ); ?></span>
									<span class="dnth-stars">&#9733; <?php echo esc_html( $rating_avg ); ?></span>
								</div>
								<h3 class="dnth-course-name">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h3>
								<p class="dnth-course-summary"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 16, '...' ) ); ?></p>

								<div class="dnth-course-specs-row">
									<span class="dnth-course-duration-badge">
										<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
										<span><?php echo esc_html( $duration_text ); ?></span>
									</span>
									<span class="dnth-course-price-tag <?php echo $price_info['is_free'] ? 'is-free' : ''; ?>">
										<?php if ( ! empty( $price_info['regular_price'] ) ) : ?>
											<span class="dnth-course-price-old"><?php echo esc_html( $price_info['regular_price'] ); ?></span>
										<?php endif; ?>
										<span><?php echo esc_html( $price_info['label'] ); ?></span>
									</span>
								</div>

								<div class="dnth-course-bottom">
									<div class="dnth-author-chip">
										<img src="<?php echo esc_url( $c_avatar_url ); ?>" alt="<?php echo esc_attr( get_the_author() ); ?>" loading="lazy">
										<span><?php echo esc_html( get_the_author() ); ?></span>
									</div>
									<a href="<?php the_permalink(); ?>" class="dnth-enroll-link"><?php echo esc_html( $cta_label ); ?> &rarr;</a>
								</div>
							</div>
						</article>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<article class="dnth-course-card">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#1e293b,#2563eb);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">All Levels</span></div>
							<div class="dnth-banner-headline">WordPress Theme Development in Bangla</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>All Levels</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">WordPress Theme Development in Bangla</h3>
							<p class="dnth-course-summary">Turn any HTML template into a complete, dynamic WordPress theme from scratch.</p>
							<div class="dnth-course-specs-row">
								<span class="dnth-course-duration-badge">36 Lessons</span>
								<span class="dnth-course-price-tag is-free">Free</span>
							</div>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="<?php echo esc_url( $author_avatar ); ?>" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-course-card">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#090d16,#0284c7);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">Intermediate</span></div>
							<div class="dnth-banner-headline">WordPress Plugin Development in Bangla</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>Intermediate</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">WordPress Plugin Development in Bangla</h3>
							<p class="dnth-course-summary">Learn how to create your own WordPress plugins with custom settings, shortcodes, and forms.</p>
							<div class="dnth-course-specs-row">
								<span class="dnth-course-duration-badge">28 Lessons</span>
								<span class="dnth-course-price-tag is-free">Free</span>
							</div>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="<?php echo esc_url( $author_avatar ); ?>" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>

					<article class="dnth-course-card">
						<div class="dnth-course-banner" style="background:linear-gradient(135deg,#be185d,#7e22ce);">
							<div class="dnth-banner-top"><span class="dnth-pill-free">Free</span><span class="dnth-pill-level">Beginner</span></div>
							<div class="dnth-banner-headline">Elementor Page Builder Complete Guide</div>
						</div>
						<div class="dnth-course-content">
							<div class="dnth-course-meta-top"><span>Beginner</span><span class="dnth-stars">&#9733; 5.0</span></div>
							<h3 class="dnth-course-name">Elementor Page Builder Complete Guide</h3>
							<p class="dnth-course-summary">Design responsive pages visually with Elementor—no coding required.</p>
							<div class="dnth-course-specs-row">
								<span class="dnth-course-duration-badge">32 Lessons</span>
								<span class="dnth-course-price-tag is-free">Free</span>
							</div>
							<div class="dnth-course-bottom">
								<div class="dnth-author-chip"><img src="<?php echo esc_url( $author_avatar ); ?>" alt=""><span>Abdullah Nahian</span></div>
								<a href="<?php echo esc_url( home_url( '/courses/' ) ); ?>" class="dnth-enroll-link">Join Free &rarr;</a>
							</div>
						</div>
					</article>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Video Tutorials Section -->
	<section id="dnth-videos" class="dnth-section dnth-dark-section">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow" style="background:rgba(56,189,248,0.14);border-color:rgba(56,189,248,0.3);color:#7dd3fc;"><?php esc_html_e( 'Video Tutorials', 'devnahian' ); ?></span>
				<h2><?php esc_html_e( 'Watch Full Website Builds on YouTube', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Follow along as I build complete websites from start to finish—tap any video to preview.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-videos-grid">
				<?php
				$vid_gradients = array(
					'linear-gradient(135deg,#0f172a,#0284c7)',
					'linear-gradient(135deg,#1e293b,#0d9488)',
					'linear-gradient(135deg,#312e81,#4f46e5)',
				);
				foreach ( $video_items as $v_idx => $vid ) :
					$v_bg = $vid_gradients[ $v_idx % count( $vid_gradients ) ];
					?>
					<button
						type="button"
						class="dnth-video-tile"
						data-dnth-title="<?php echo esc_attr( $vid['title'] ); ?>"
						data-dnth-url="<?php echo esc_url( $vid['url'] ); ?>"
						style="background:<?php echo esc_attr( $v_bg ); ?>;"
					>
						<?php if ( ! empty( $vid['thumb'] ) ) : ?>
							<img class="dnth-vid-bg" src="<?php echo esc_url( $vid['thumb'] ); ?>" alt="" loading="lazy">
						<?php endif; ?>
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
				<p><?php esc_html_e( 'Quick answers about hiring me for a project or joining my free courses.', 'devnahian' ); ?></p>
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
						<span><?php esc_html_e( 'Are the courses really free?', 'devnahian' ); ?></span>
						<span class="dnth-faq-plus">+</span>
					</summary>
					<div class="dnth-faq-body">
						<?php esc_html_e( 'Yes, all listed courses are free to join. Simply click Join Free on any course, create your account, and start watching all lessons right away.', 'devnahian' ); ?>
					</div>
				</details>

				<details class="dnth-faq-box">
					<summary>
						<span><?php esc_html_e( 'Where can I get help if I get stuck while learning?', 'devnahian' ); ?></span>
						<span class="dnth-faq-plus">+</span>
					</summary>
					<div class="dnth-faq-body">
						<?php esc_html_e( 'You can join our Facebook Support Group or WhatsApp community to ask questions and get help from me and other fellow developers.', 'devnahian' ); ?>
					</div>
				</details>

				<details class="dnth-faq-box">
					<summary>
						<span><?php esc_html_e( 'Do I need prior coding experience for beginner courses?', 'devnahian' ); ?></span>
						<span class="dnth-faq-plus">+</span>
					</summary>
					<div class="dnth-faq-body">
						<?php esc_html_e( 'Not at all. Beginner courses start from the very first step and explain everything clearly with real examples.', 'devnahian' ); ?>
					</div>
				</details>
			</div>
		</div>
	</section>

	<!-- Blog Section & CTA Banner (Dynamic WP_Query for 3 Latest Posts) -->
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

			<div id="dnth-contact" class="dnth-cta-banner">
				<div>
					<h3><?php esc_html_e( 'Let’s Build Your Next Project Together', 'devnahian' ); ?></h3>
					<p><?php esc_html_e( 'Need a custom WordPress site, plugin, or want to join our developer community? Reach out anytime.', 'devnahian' ); ?></p>
				</div>
				<div class="dnth-cta-actions">
					<a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>" class="dnth-btn dnth-btn-primary">
						<?php
						/* translators: %s: Email address. */
						printf( esc_html__( 'Email %s', 'devnahian' ), esc_html( $contact_email ) );
						?>
					</a>
					<a href="<?php echo esc_url( $contact_wa ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-wa"><?php esc_html_e( 'Message on WhatsApp', 'devnahian' ); ?></a>
				</div>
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
		// 1. One-Click Copy Email in Hiring CTA
		const dnthCopyBtn = document.getElementById('dnth-copy-email');
		if (dnthCopyBtn && navigator.clipboard) {
			dnthCopyBtn.addEventListener('click', function () {
				const email = dnthCopyBtn.getAttribute('data-dnth-email');
				navigator.clipboard.writeText(email).then(function () {
					dnthCopyBtn.textContent = '<?php echo esc_js( __( 'Copied!', 'devnahian' ) ); ?>';
					setTimeout(function () {
						dnthCopyBtn.textContent = '<?php echo esc_js( __( 'Copy', 'devnahian' ) ); ?>';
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