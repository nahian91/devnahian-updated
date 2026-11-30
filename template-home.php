<?php
/**
 * Template Name: Home
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_get_home_inner_palette' ) ) {
	/**
	 * Resolve a deterministic visual palette matching inner page cover thumbnails.
	 *
	 * @param string $seed_text Seed text (category slug/name, tech stack, or title).
	 * @return array{bg:string,accent:string,pill_bg:string,pill_border:string,pill_text:string}
	 */
	function devnahian_get_home_inner_palette( $seed_text ) {
		$palettes = array(
			'wordpress'  => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(56, 189, 248, 0.30), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(14, 165, 233, 0.24), transparent 65%), linear-gradient(145deg, #071324 0%, #0c2d48 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%)',
				'pill_bg'     => 'rgba(56, 189, 248, 0.18)',
				'pill_border' => 'rgba(56, 189, 248, 0.45)',
				'pill_text'   => '#7dd3fc',
			),
			'css'        => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(236, 72, 153, 0.28), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(168, 85, 247, 0.24), transparent 65%), linear-gradient(145deg, #1a0b2e 0%, #3b0764 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #f472b6 0%, #c084fc 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(244, 114, 182, 0.18)',
				'pill_border' => 'rgba(244, 114, 182, 0.45)',
				'pill_text'   => '#f9a8d4',
			),
			'javascript' => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(250, 204, 21, 0.26), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(245, 158, 11, 0.22), transparent 65%), linear-gradient(145deg, #1c1917 0%, #422006 58%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #facc15 0%, #fb923c 55%, #fde047 100%)',
				'pill_bg'     => 'rgba(250, 204, 21, 0.18)',
				'pill_border' => 'rgba(250, 204, 21, 0.45)',
				'pill_text'   => '#fde047',
			),
			'php'        => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(129, 140, 248, 0.30), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(99, 102, 241, 0.25), transparent 65%), linear-gradient(145deg, #111633 0%, #1e1b4b 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #818cf8 0%, #a78bfa 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(129, 140, 248, 0.18)',
				'pill_border' => 'rgba(129, 140, 248, 0.45)',
				'pill_text'   => '#a5b4fc',
			),
			'emerald'    => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(52, 211, 153, 0.28), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(16, 185, 129, 0.22), transparent 65%), linear-gradient(145deg, #06221c 0%, #064e3b 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #34d399 0%, #2dd4bf 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(52, 211, 153, 0.18)',
				'pill_border' => 'rgba(52, 211, 153, 0.45)',
				'pill_text'   => '#6ee7b7',
			),
		);

		$lower = strtolower( trim( (string) $seed_text ) );
		if ( false !== strpos( $lower, 'woo' ) || false !== strpos( $lower, 'shop' ) || false !== strpos( $lower, 'store' ) || false !== strpos( $lower, 'tutorial' ) || false !== strpos( $lower, 'guide' ) ) {
			return $palettes['emerald'];
		}
		if ( 'js' === $lower || false !== strpos( $lower, 'javascript' ) || false !== strpos( $lower, 'js' ) || false !== strpos( $lower, 'acf' ) ) {
			return $palettes['javascript'];
		}
		if ( false !== strpos( $lower, 'css' ) || false !== strpos( $lower, 'tailwind' ) || false !== strpos( $lower, 'sass' ) ) {
			return $palettes['css'];
		}
		if ( false !== strpos( $lower, 'php' ) || false !== strpos( $lower, 'elementor' ) || false !== strpos( $lower, 'react' ) || false !== strpos( $lower, 'block' ) ) {
			return $palettes['php'];
		}
		if ( false !== strpos( $lower, 'wordpress' ) || 'wp' === $lower || false !== strpos( $lower, 'plugin' ) ) {
			return $palettes['wordpress'];
		}

		$list = array_values( $palettes );
		$idx  = abs( (int) crc32( '' !== $lower ? $lower : 'devnahian-home' ) ) % count( $list );
		return $list[ $idx ];
	}
}

if ( ! function_exists( 'devnahian_enqueue_home_inner_cover_styles' ) ) {
	/**
	 * Enqueue inner-page-style CSS thumbnail styles for home project & blog fallback covers.
	 */
	function devnahian_enqueue_home_inner_cover_styles() {
		if ( is_admin() ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-home-covers';
		if ( 'devnahian-home-covers' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			.dnth-home-inner-cover {
				position: relative;
				width: 100%;
				height: 100%;
				min-height: 205px;
				padding: 16px 18px;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 12px;
				background: var(--dnth-hc-bg, linear-gradient(145deg, #071324 0%, #0c2d48 55%, #0f172a 100%));
				color: #f8fafc;
				overflow: hidden;
			}
			.dnth-home-inner-cover::before {
				content: "";
				position: absolute;
				inset: 0;
				background-image:
					linear-gradient(to right, rgba(255, 255, 255, 0.04) 1px, transparent 1px),
					linear-gradient(to bottom, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
				background-size: 22px 22px;
				mask-image: linear-gradient(to bottom, #000 25%, transparent 100%);
				-webkit-mask-image: linear-gradient(to bottom, #000 25%, transparent 100%);
				pointer-events: none;
			}
			.dnth-home-inner-cover::after {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				bottom: 0;
				height: 3.5px;
				background: var(--dnth-hc-accent, linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%));
				pointer-events: none;
			}
			.dnth-home-inner-cover-top {
				position: relative;
				z-index: 2;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 8px;
			}
			.dnth-home-inner-cover-dots {
				display: inline-flex;
				align-items: center;
				gap: 5px;
			}
			.dnth-home-inner-cover-dots span {
				width: 7px;
				height: 7px;
				border-radius: 999px;
			}
			.dnth-home-inner-cover-dots span:nth-child(1) { background: rgba(248, 113, 113, 0.88); }
			.dnth-home-inner-cover-dots span:nth-child(2) { background: rgba(251, 191, 36, 0.88); }
			.dnth-home-inner-cover-dots span:nth-child(3) { background: rgba(52, 211, 153, 0.88); }
			.dnth-home-inner-cover-pill {
				font-family: "JetBrains Mono", monospace;
				font-size: 10.5px;
				font-weight: 700;
				letter-spacing: 0.4px;
				padding: 3px 9px;
				border-radius: 999px;
				background: var(--dnth-hc-pill-bg, rgba(56, 189, 248, 0.18));
				border: 1px solid var(--dnth-hc-pill-border, rgba(56, 189, 248, 0.45));
				color: var(--dnth-hc-pill-text, #7dd3fc);
				white-space: nowrap;
				max-width: 175px;
				overflow: hidden;
				text-overflow: ellipsis;
			}
			.dnth-home-inner-cover-title {
				position: relative;
				z-index: 2;
				margin: 0;
				font-size: 17px;
				font-weight: 800;
				line-height: 1.3;
				letter-spacing: -0.35px;
				color: #f8fafc;
				display: -webkit-box;
				-webkit-line-clamp: 3;
				-webkit-box-orient: vertical;
				overflow: hidden;
			}
			.dnth-home-inner-cover-foot {
				position: relative;
				z-index: 2;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 10px;
				padding-top: 9px;
				border-top: 1px solid rgba(255, 255, 255, 0.14);
				font-family: "JetBrains Mono", monospace;
				font-size: 10.5px;
				color: #cbd5e1;
			}
			.dnth-project-thumb.has-inner-cover,
			.dnth-blog-cover.has-inner-cover {
				padding: 0;
				display: block;
			}
			.dnth-project-thumb.has-inner-cover::after,
			.dnth-blog-cover.has-inner-cover::after,
			.dnth-project-thumb.has-inner-cover .dnth-project-badge,
			.dnth-project-thumb.has-inner-cover .dnth-project-cover-title,
			.dnth-blog-cover.has-inner-cover .dnth-blog-cat,
			.dnth-blog-cover.has-inner-cover .dnth-blog-cover-title {
				display: none;
			}
		';

		wp_add_inline_style( $handle, $css );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_home_inner_cover_styles', 33 );

get_header();

if ( ! function_exists( 'plugins_api' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
}

if ( ! function_exists( 'devnahian_get_cover_title' ) ) {
	/**
	 * Resolve a custom cover title meta value with fallback to the post title.
	 *
	 * @param int    $post_id  Post ID.
	 * @param string $meta_key Meta key storing custom cover title.
	 * @return string
	 */
	function devnahian_get_cover_title( $post_id, $meta_key ) {
		$custom = (string) get_post_meta( $post_id, $meta_key, true );
		if ( '' !== trim( $custom ) ) {
			return $custom;
		}
		return get_the_title( $post_id );
	}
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

$live_plugin_count = count( $wporg_plugins );
$live_install_sum  = 0;
$live_download_sum = 0;
foreach ( $wporg_plugins as $p_item ) {
	$p_obj              = (object) $p_item;
	$live_install_sum  += isset( $p_obj->active_installs ) ? absint( $p_obj->active_installs ) : 0;
	$live_download_sum += isset( $p_obj->downloaded ) ? absint( $p_obj->downloaded ) : 0;
}

// 2. Hero Counters (500+ Worldwide Projects, 30+ Countries, 10+ Years).
$metric_1_val = get_theme_mod( 'dnth_hero_metric_1_val', '500+' );
$metric_1_lbl = get_theme_mod( 'dnth_hero_metric_1_lbl', __( 'Worldwide Projects', 'devnahian' ) );

$metric_2_val = get_theme_mod( 'dnth_hero_metric_2_val', '30+' );
$metric_2_lbl = get_theme_mod( 'dnth_hero_metric_2_lbl', __( 'Countries', 'devnahian' ) );

$metric_3_val = get_theme_mod( 'dnth_hero_metric_3_val', '10+' );
$metric_3_lbl = get_theme_mod( 'dnth_hero_metric_3_lbl', __( 'Years', 'devnahian' ) );

// 3. Dynamic Contact, Social & Page Links.
$contact_phone = get_theme_mod( 'dnth_contact_phone', '+880 1686-195607' );
$contact_email = get_theme_mod( 'dnth_contact_email', 'nahiansylhet@gmail.com' );
$contact_wa    = get_theme_mod( 'dnth_contact_whatsapp', 'https://wa.me/8801686195607' );
$youtube_url   = get_theme_mod( 'dnth_youtube_url', 'https://www.youtube.com/@CodewithAbdullahNahian' );
$wporg_profile = 'https://profiles.wordpress.org/' . rawurlencode( $wp_author_slug ) . '/';

$projects_page_url = '';
$projects_pages    = get_posts(
	array(
		'post_type'              => 'page',
		'post_status'            => 'publish',
		'meta_key'               => '_wp_page_template',
		'meta_value'             => 'template-projects.php',
		'posts_per_page'         => 1,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	)
);
if ( ! empty( $projects_pages ) ) {
	$projects_page_url = get_permalink( $projects_pages[0]->ID );
} elseif ( post_type_exists( 'projects' ) && get_post_type_archive_link( 'projects' ) ) {
	$projects_page_url = get_post_type_archive_link( 'projects' );
} else {
	$projects_page_url = home_url( '/projects/' );
}

$blog_archive_url = get_post_type_archive_link( 'post' );
if ( ! is_string( $blog_archive_url ) || '' === $blog_archive_url ) {
	$blog_archive_url = home_url( '/' );
}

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

$home_projects_cpt = post_type_exists( 'projects' ) ? 'projects' : ( post_type_exists( 'project' ) ? 'project' : '' );
?>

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
						<span class="dnth-metric-icon" aria-hidden="true">
							<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
								<rect x="2" y="3" width="20" height="14" rx="2"/>
								<path d="M8 21h8M12 17v4"/>
							</svg>
						</span>
						<div class="dnth-metric-copy">
							<strong><?php echo esc_html( $metric_1_val ); ?></strong>
							<span><?php echo esc_html( $metric_1_lbl ); ?></span>
						</div>
					</div>

					<div class="dnth-metric-item">
						<span class="dnth-metric-icon" aria-hidden="true">
							<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
								<circle cx="12" cy="12" r="10"/>
								<path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
							</svg>
						</span>
						<div class="dnth-metric-copy">
							<strong><?php echo esc_html( $metric_2_val ); ?></strong>
							<span><?php echo esc_html( $metric_2_lbl ); ?></span>
						</div>
					</div>

					<div class="dnth-metric-item">
						<span class="dnth-metric-icon" aria-hidden="true">
							<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
								<circle cx="12" cy="12" r="10"/>
								<polyline points="12 6 12 12 16 14"/>
							</svg>
						</span>
						<div class="dnth-metric-copy">
							<strong><?php echo esc_html( $metric_3_val ); ?></strong>
							<span><?php echo esc_html( $metric_3_lbl ); ?></span>
						</div>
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

	<!-- Dark Hiring CTA Section -->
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

	<!-- Projects Section (Recent CPT items + View All button) -->
	<section id="dnth-projects" class="dnth-section">
		<div class="dnth-container">
			<div class="dnth-section-header-row">
				<div class="dnth-section-header-copy">
					<span class="dnth-eyebrow"><?php esc_html_e( 'Selected Work', 'devnahian' ); ?></span>
					<h2><?php esc_html_e( 'Recent WordPress & Web Projects', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Practical builds covering custom themes, Elementor & ACF workflows, and online stores.', 'devnahian' ); ?></p>
				</div>
				<a href="<?php echo esc_url( $projects_page_url ); ?>" class="dnth-btn dnth-btn-outline dnth-btn-sm">
					<?php esc_html_e( 'View All Projects', 'devnahian' ); ?> &rarr;
				</a>
			</div>

			<?php
			$projects_query = null;
			if ( $home_projects_cpt ) {
				$projects_query = new WP_Query(
					array(
						'post_type'           => $home_projects_cpt,
						'post_status'         => 'publish',
						'posts_per_page'      => 6,
						'orderby'             => 'date',
						'order'               => 'DESC',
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
						$proj_stack = get_post_meta( $proj_id, '_project_tech_stack', true );
						if ( ! is_array( $proj_stack ) || empty( $proj_stack ) ) {
							$proj_stack = get_post_meta( $proj_id, 'project_stack', true );
						}
						$proj_badge = is_array( $proj_stack ) ? (string) reset( $proj_stack ) : (string) $proj_stack;
						$proj_badge = '' !== trim( $proj_badge ) ? trim( $proj_badge ) : __( 'WordPress', 'devnahian' );

						$proj_desc   = (string) get_post_meta( $proj_id, '_project_description', true );
						$proj_desc   = '' !== trim( $proj_desc ) ? $proj_desc : get_the_excerpt();
						$cover_title = devnahian_get_cover_title( $proj_id, '_project_cover_title' );
						$proj_link   = get_permalink( $proj_id );
						$has_thumb   = has_post_thumbnail( $proj_id );
						$palette     = devnahian_get_home_inner_palette( $proj_badge . ' ' . $cover_title );
						$cover_style = sprintf(
							'--dnth-hc-bg:%1$s;--dnth-hc-accent:%2$s;--dnth-hc-pill-bg:%3$s;--dnth-hc-pill-border:%4$s;--dnth-hc-pill-text:%5$s;',
							$palette['bg'],
							$palette['accent'],
							$palette['pill_bg'],
							$palette['pill_border'],
							$palette['pill_text']
						);
						?>
						<article class="dnth-project-card">
							<a href="<?php echo esc_url( $proj_link ); ?>" class="dnth-project-thumb <?php echo ! $has_thumb ? 'has-inner-cover' : ''; ?>">
								<?php if ( $has_thumb ) : ?>
									<?php
									echo wp_kses_post(
										get_the_post_thumbnail(
											$proj_id,
											'medium_large',
											array(
												'loading' => 'lazy',
												'alt'     => $cover_title,
											)
										)
									);
									?>
									<div>
										<span class="dnth-project-badge"><?php echo esc_html( $proj_badge ); ?></span>
										<span class="dnth-project-cover-title"><?php echo esc_html( $cover_title ); ?></span>
									</div>
								<?php else : ?>
									<div class="dnth-home-inner-cover" style="<?php echo esc_attr( $cover_style ); ?>">
										<div class="dnth-home-inner-cover-top">
											<span class="dnth-home-inner-cover-dots" aria-hidden="true">
												<span></span><span></span><span></span>
											</span>
											<span class="dnth-home-inner-cover-pill"><?php echo esc_html( $proj_badge ); ?></span>
										</div>
										<h3 class="dnth-home-inner-cover-title"><?php echo esc_html( $cover_title ); ?></h3>
										<div class="dnth-home-inner-cover-foot">
											<span><?php esc_html_e( 'Case Study', 'devnahian' ); ?></span>
											<span><?php echo esc_html( get_the_date( 'Y', $proj_id ) ); ?></span>
										</div>
									</div>
								<?php endif; ?>
							</a>
							<div class="dnth-project-body">
								<h3>
									<a href="<?php echo esc_url( $proj_link ); ?>">
										<?php the_title(); ?>
									</a>
								</h3>
								<p><?php echo esc_html( wp_trim_words( $proj_desc, 18, '...' ) ); ?></p>
								<div class="dnth-project-foot">
									<span class="dnth-tech-tag"><?php echo esc_html( $proj_badge ); ?></span>
									<a href="<?php echo esc_url( $proj_link ); ?>" class="dnth-project-link">
										<?php esc_html_e( 'Project Details', 'devnahian' ); ?> &rarr;
									</a>
								</div>
							</div>
						</article>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<?php
					$fallback_projects = array(
						array(
							'badge' => 'Elementor + ACF Pro',
							'title' => __( 'Vehicle & Car Booking Platform', 'devnahian' ),
							'desc'  => __( 'Custom fields, dynamic archive filters, and clean booking inquiry flows tailored for rental businesses.', 'devnahian' ),
							'tag'   => 'WordPress & ACF',
						),
						array(
							'badge' => 'WooCommerce',
							'title' => __( 'Custom Storefront & Loop Grids', 'devnahian' ),
							'desc'  => __( 'Streamlined product cards, custom cart/checkout styling, and mobile-first shopping layouts.', 'devnahian' ),
							'tag'   => 'WooCommerce',
						),
						array(
							'badge' => 'Custom Plugin & Theme',
							'title' => __( 'Agency & Service Business Sites', 'devnahian' ),
							'desc'  => __( 'Fast-loading business sites and lightweight WordPress plugins built for easy day-to-day content management.', 'devnahian' ),
							'tag'   => 'PHP & WordPress',
						),
					);
					foreach ( $fallback_projects as $fb_proj ) :
						$palette     = devnahian_get_home_inner_palette( $fb_proj['badge'] . ' ' . $fb_proj['title'] );
						$cover_style = sprintf(
							'--dnth-hc-bg:%1$s;--dnth-hc-accent:%2$s;--dnth-hc-pill-bg:%3$s;--dnth-hc-pill-border:%4$s;--dnth-hc-pill-text:%5$s;',
							$palette['bg'],
							$palette['accent'],
							$palette['pill_bg'],
							$palette['pill_border'],
							$palette['pill_text']
						);
						?>
						<article class="dnth-project-card">
							<div class="dnth-project-thumb has-inner-cover">
								<div class="dnth-home-inner-cover" style="<?php echo esc_attr( $cover_style ); ?>">
									<div class="dnth-home-inner-cover-top">
										<span class="dnth-home-inner-cover-dots" aria-hidden="true">
											<span></span><span></span><span></span>
										</span>
										<span class="dnth-home-inner-cover-pill"><?php echo esc_html( $fb_proj['badge'] ); ?></span>
									</div>
									<h3 class="dnth-home-inner-cover-title"><?php echo esc_html( $fb_proj['title'] ); ?></h3>
									<div class="dnth-home-inner-cover-foot">
										<span><?php esc_html_e( 'Case Study', 'devnahian' ); ?></span>
										<span><?php echo esc_html( gmdate( 'Y' ) ); ?></span>
									</div>
								</div>
							</div>
							<div class="dnth-project-body">
								<h3><?php echo esc_html( $fb_proj['title'] ); ?></h3>
								<p><?php echo esc_html( $fb_proj['desc'] ); ?></p>
								<div class="dnth-project-foot">
									<span class="dnth-tech-tag"><?php echo esc_html( $fb_proj['tag'] ); ?></span>
									<a href="#dnth-hire-cta" class="dnth-project-link"><?php esc_html_e( 'Request Similar', 'devnahian' ); ?> &rarr;</a>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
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
						$p_inst_text = $p_installs >= 10 ? number_format_i18n( $p_installs ) . '+' : __( 'Fewer than 10', 'devnahian' );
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

	<!-- 6 Random Video Tutorials Section with Thumbnails + View All button -->
	<section id="dnth-videos" class="dnth-section dnth-dark-section">
		<div class="dnth-container">
			<div class="dnth-section-header-row">
				<div class="dnth-section-header-copy">
					<span class="dnth-eyebrow" style="background:rgba(56,189,248,0.14);border-color:rgba(56,189,248,0.3);color:#7dd3fc;"><?php esc_html_e( 'Video Tutorials', 'devnahian' ); ?></span>
					<h2><?php esc_html_e( 'Watch Full Website Builds on YouTube', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( '6 random tutorials from Code with Abdullah Nahian on every load—tap any video to preview or watch on YouTube.', 'devnahian' ); ?></p>
				</div>
				<a href="<?php echo esc_url( $youtube_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-outline dnth-btn-sm">
					<?php esc_html_e( 'View All Tutorials', 'devnahian' ); ?> &nearr;
				</a>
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

	<!-- Blog Section (Dynamic WP_Query for 3 Recent Posts) -->
	<section id="dnth-blog" class="dnth-section dnth-blog-section">
		<div class="dnth-container">
			<div class="dnth-blog-header-row">
				<div class="dnth-blog-header-copy">
					<span class="dnth-eyebrow"><?php esc_html_e( 'Latest Insights', 'devnahian' ); ?></span>
					<h2><?php esc_html_e( 'Explore Our Recent Blog Posts', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Stay updated with fresh insights, practical tips, and in-depth guides crafted to help you grow your skills and stay ahead in the digital world.', 'devnahian' ); ?></p>
				</div>
				<a href="<?php echo esc_url( $blog_archive_url ); ?>" class="dnth-btn dnth-btn-outline dnth-btn-sm"><?php esc_html_e( 'View All Posts', 'devnahian' ); ?> &rarr;</a>
			</div>

			<div class="dnth-blog-grid">
				<?php
				$args = array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => 3,
					'orderby'             => 'date',
					'order'               => 'DESC',
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
				);

				$latest_posts_query = new WP_Query( $args );

				if ( $latest_posts_query->have_posts() ) :
					while ( $latest_posts_query->have_posts() ) :
						$latest_posts_query->the_post();
						$post_id     = get_the_ID();
						$author_id   = get_the_author_meta( 'ID' );
						$categories  = get_the_category( $post_id );
						$primary_cat = ! empty( $categories ) ? $categories[0]->name : __( 'Article', 'devnahian' );
						$cat_slug    = ! empty( $categories ) ? $categories[0]->slug : 'article';
						$has_thumb   = has_post_thumbnail( $post_id );
						$palette     = devnahian_get_home_inner_palette( $cat_slug . ' ' . $primary_cat );
						$cover_style = sprintf(
							'--dnth-hc-bg:%1$s;--dnth-hc-accent:%2$s;--dnth-hc-pill-bg:%3$s;--dnth-hc-pill-border:%4$s;--dnth-hc-pill-text:%5$s;',
							$palette['bg'],
							$palette['accent'],
							$palette['pill_bg'],
							$palette['pill_border'],
							$palette['pill_text']
						);
						?>
						<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-blog-card' ); ?>>
							<a href="<?php the_permalink(); ?>" class="dnth-blog-cover <?php echo ! $has_thumb ? 'has-inner-cover' : ''; ?>" style="<?php echo esc_attr( $palette['bg'] ); ?>">
								<?php if ( $has_thumb ) : ?>
									<?php echo wp_kses_post( get_the_post_thumbnail( $post_id, 'medium_large', array( 'loading' => 'lazy' ) ) ); ?>
									<span class="dnth-blog-cat"><?php echo esc_html( $primary_cat ); ?></span>
									<div class="dnth-blog-cover-title"><?php the_title(); ?></div>
								<?php else : ?>
									<div class="dnth-home-inner-cover" style="<?php echo esc_attr( $cover_style ); ?>">
										<div class="dnth-home-inner-cover-top">
											<span class="dnth-home-inner-cover-dots" aria-hidden="true">
												<span></span><span></span><span></span>
											</span>
											<span class="dnth-home-inner-cover-pill"><?php echo esc_html( $primary_cat ); ?></span>
										</div>
										<h3 class="dnth-home-inner-cover-title"><?php the_title(); ?></h3>
										<div class="dnth-home-inner-cover-foot">
											<span><?php echo esc_html( get_the_author() ); ?></span>
											<span><?php echo esc_html( get_the_date( 'M j, Y', $post_id ) ); ?></span>
										</div>
									</div>
								<?php endif; ?>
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

<?php
get_footer();