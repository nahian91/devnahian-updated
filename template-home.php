<?php
/**
 * Template Name: Home
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_sanitize_project_svg' ) ) {
	/**
	 * Fallback inline SVG sanitizer if CPT helper is not already loaded.
	 *
	 * @param string $raw_svg Raw SVG string.
	 * @return string
	 */
	function devnahian_sanitize_project_svg( $raw_svg ) {
		$raw_svg = trim( (string) $raw_svg );
		if ( '' === $raw_svg ) {
			return '';
		}

		$clean = preg_replace( '#<script\b[^>]*>.*?</script>#is', '', $raw_svg );
		$clean = preg_replace( '/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', (string) $clean );

		$allowed = array(
			'svg'            => array(
				'xmlns'               => true,
				'viewbox'             => true,
				'viewBox'             => true,
				'width'               => true,
				'height'              => true,
				'fill'                => true,
				'stroke'              => true,
				'stroke-width'        => true,
				'stroke-linecap'      => true,
				'stroke-linejoin'     => true,
				'class'               => true,
				'role'                => true,
				'aria-hidden'         => true,
				'aria-label'          => true,
				'preserveaspectratio' => true,
				'preserveAspectRatio' => true,
			),
			'g'              => array(
				'fill'      => true,
				'stroke'    => true,
				'transform' => true,
				'class'     => true,
				'opacity'   => true,
			),
			'path'           => array(
				'd'               => true,
				'fill'            => true,
				'stroke'          => true,
				'stroke-width'    => true,
				'stroke-linecap'  => true,
				'stroke-linejoin' => true,
				'opacity'         => true,
				'transform'       => true,
			),
			'rect'           => array(
				'x'            => true,
				'y'            => true,
				'width'        => true,
				'height'       => true,
				'rx'           => true,
				'ry'           => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
				'opacity'      => true,
				'transform'    => true,
			),
			'circle'         => array(
				'cx'           => true,
				'cy'           => true,
				'r'            => true,
				'fill'         => true,
				'stroke'       => true,
				'stroke-width' => true,
				'opacity'      => true,
			),
			'ellipse'        => array(
				'cx'      => true,
				'cy'      => true,
				'rx'      => true,
				'ry'      => true,
				'fill'    => true,
				'stroke'  => true,
				'opacity' => true,
			),
			'line'           => array(
				'x1'           => true,
				'y1'           => true,
				'x2'           => true,
				'y2'           => true,
				'stroke'       => true,
				'stroke-width' => true,
			),
			'polygon'        => array(
				'points' => true,
				'fill'   => true,
				'stroke' => true,
			),
			'defs'           => array(),
			'lineargradient' => array(
				'id'                => true,
				'x1'                => true,
				'y1'                => true,
				'x2'                => true,
				'y2'                => true,
				'gradientunits'     => true,
				'gradientTransform' => true,
			),
			'radialgradient' => array(
				'id' => true,
				'cx' => true,
				'cy' => true,
				'r'  => true,
			),
			'stop'           => array(
				'offset'       => true,
				'stop-color'   => true,
				'stop-opacity' => true,
			),
			'text'           => array(
				'x'           => true,
				'y'           => true,
				'fill'        => true,
				'font-size'   => true,
				'font-family' => true,
				'font-weight' => true,
				'text-anchor' => true,
			),
		);

		$sanitized = wp_kses( (string) $clean, $allowed );
		if ( false === stripos( $sanitized, '<svg' ) ) {
			return '';
		}

		return trim( $sanitized );
	}
}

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
	 * Enqueue updated SVG & CSS thumbnail styles + Dark 3-Column International Testimonials Grid styles.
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
			/* Updated Home Project & Blog Thumbnails (3:2 Ratio + SVG Support) */
			.dnth-project-thumb,
			.dnth-blog-cover {
				aspect-ratio: 3 / 2;
				min-height: 215px;
				overflow: hidden;
				background: #070b14;
			}
			.dnth-home-svg-wrap {
				width: 100%;
				height: 100%;
				display: block;
				overflow: hidden;
			}
			.dnth-home-svg-wrap svg {
				width: 100%;
				height: 100%;
				display: block;
				transition: transform 0.35s ease;
			}
			.dnth-project-card:hover .dnth-home-svg-wrap svg {
				transform: scale(1.03);
			}
			.dnth-home-inner-cover {
				position: relative;
				width: 100%;
				height: 100%;
				min-height: 215px;
				padding: 18px 20px;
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
				font-size: 18px;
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

			/* Dark 3-Column International Testimonials Grid (USA, UK, Australia) */
			.dnth-testi-section {
				position: relative;
				background:
					radial-gradient(ellipse 70% 50% at 15% 15%, rgba(56, 189, 248, 0.12), transparent 65%),
					radial-gradient(ellipse 65% 50% at 85% 85%, rgba(129, 140, 248, 0.12), transparent 65%),
					linear-gradient(160deg, #060a14 0%, #0b1222 52%, #070c18 100%);
				border-top: 1px solid rgba(148, 163, 184, 0.14);
				border-bottom: 1px solid rgba(148, 163, 184, 0.14);
				color: #f8fafc;
				overflow: hidden;
			}
			.dnth-testi-section::before {
				content: "";
				position: absolute;
				inset: 0;
				background-image:
					linear-gradient(to right, rgba(255, 255, 255, 0.025) 1px, transparent 1px),
					linear-gradient(to bottom, rgba(255, 255, 255, 0.025) 1px, transparent 1px);
				background-size: 36px 36px;
				mask-image: radial-gradient(ellipse 85% 80% at 50% 50%, #000 35%, transparent 100%);
				-webkit-mask-image: radial-gradient(ellipse 85% 80% at 50% 50%, #000 35%, transparent 100%);
				pointer-events: none;
			}
			.dnth-testi-section > .dnth-container {
				position: relative;
				z-index: 1;
			}
			.dnth-testi-section .dnth-section-head h2 {
				color: #ffffff;
			}
			.dnth-testi-section .dnth-section-head p {
				color: #94a3b8;
			}
			.dnth-testi-grid {
				display: grid;
				grid-template-columns: repeat(3, 1fr);
				gap: 24px;
				align-items: stretch;
			}
			@media (max-width: 1024px) {
				.dnth-testi-grid {
					grid-template-columns: repeat(2, 1fr);
				}
			}
			@media (max-width: 680px) {
				.dnth-testi-grid {
					grid-template-columns: 1fr;
				}
			}
			.dnth-testi-card {
				position: relative;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 20px;
				background: rgba(15, 23, 42, 0.78);
				backdrop-filter: blur(10px);
				-webkit-backdrop-filter: blur(10px);
				border: 1px solid rgba(148, 163, 184, 0.16);
				border-radius: 18px;
				padding: 26px 26px 24px;
				box-shadow: 0 12px 32px rgba(2, 6, 23, 0.45);
				overflow: hidden;
				transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease, background 0.22s ease;
			}
			.dnth-testi-card::before {
				content: "";
				position: absolute;
				top: 0;
				left: 0;
				right: 0;
				height: 3.5px;
				background: var(--dnth-t-accent, linear-gradient(90deg, #38bdf8, #818cf8));
			}
			.dnth-testi-card:hover {
				transform: translateY(-4px);
				background: rgba(18, 28, 51, 0.92);
				border-color: rgba(56, 189, 248, 0.38);
				box-shadow: 0 20px 40px rgba(2, 6, 23, 0.65);
			}
			.dnth-testi-card-top {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 10px;
				margin-bottom: 14px;
			}
			.dnth-testi-stars {
				display: inline-flex;
				align-items: center;
				gap: 2px;
				color: #fbbf24;
				font-size: 15px;
				letter-spacing: 1px;
			}
			.dnth-testi-region-pill {
				display: inline-flex;
				align-items: center;
				gap: 5px;
				font-family: "JetBrains Mono", monospace;
				font-size: 11px;
				font-weight: 700;
				padding: 4px 10px;
				border-radius: 999px;
				background: rgba(30, 41, 59, 0.9);
				border: 1px solid rgba(148, 163, 184, 0.22);
				color: #e2e8f0;
			}
			.dnth-testi-quote {
				margin: 0;
				font-size: 14.5px;
				line-height: 1.7;
				color: #cbd5e1;
			}
			.dnth-testi-footer {
				display: flex;
				align-items: center;
				gap: 13px;
				padding-top: 16px;
				border-top: 1px solid rgba(148, 163, 184, 0.14);
			}
			.dnth-testi-avatar {
				width: 44px;
				height: 44px;
				border-radius: 12px;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				font-weight: 800;
				font-size: 15px;
				letter-spacing: 0.4px;
				flex-shrink: 0;
			}
			.dnth-testi-author strong {
				display: block;
				font-size: 15px;
				font-weight: 800;
				color: #f8fafc;
				line-height: 1.25;
			}
			.dnth-testi-author span {
				display: block;
				font-size: 12.5px;
				color: #94a3b8;
				margin-top: 3px;
				line-height: 1.35;
			}

			/* Subtle SVG Animations */
			@keyframes dnthSvgPulse {
				0%, 100% { opacity: 1; transform: scale(1); }
				50% { opacity: 0.45; transform: scale(1.22); }
			}
			@keyframes dnthSvgFloat {
				0%, 100% { transform: translateY(0); }
				50% { transform: translateY(-5px); }
			}
			@keyframes dnthSvgGlow {
				0%, 100% { opacity: 0.85; }
				50% { opacity: 1; }
			}
			.dnth-svg-pulse {
				transform-box: fill-box;
				transform-origin: center;
				animation: dnthSvgPulse 2.4s ease-in-out infinite;
			}
			.dnth-svg-float {
				transform-box: fill-box;
				transform-origin: center;
				animation: dnthSvgFloat 4.6s ease-in-out infinite;
			}
			.dnth-svg-glow {
				animation: dnthSvgGlow 5s ease-in-out infinite;
			}
			@media (prefers-reduced-motion: reduce) {
				.dnth-svg-pulse,
				.dnth-svg-float,
				.dnth-svg-glow {
					animation: none;
				}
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

$showcase_plugins_display   = $live_plugin_count > 0 ? $live_plugin_count . '+' : '14+';
$showcase_installs_display  = $live_install_sum > 0 ? number_format_i18n( $live_install_sum ) . '+' : '1,150+';
$showcase_downloads_display = $live_download_sum > 0 ? number_format_i18n( $live_download_sum ) . '+' : '50K+';

// 4. Featured Video Tutorials from "Code with Abdullah Nahian" (Deterministic for SEO & Crawling).
$video_items = array(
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
		'video_id' => 'cKWLAS8jp5Q',
		'title'    => __( 'How to Build Elementor Custom Widget Step by Step Guide', 'devnahian' ),
		'category' => __( 'Custom Elementor Widget', 'devnahian' ),
		'duration' => '42:54',
		'url'      => 'https://www.youtube.com/watch?v=cKWLAS8jp5Q',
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
		'video_id' => 'V-YKk1RIunI',
		'title'    => __( 'Create a Multilevel Dropdown Menu with Animations with HTML & CSS', 'devnahian' ),
		'category' => __( 'HTML & CSS', 'devnahian' ),
		'duration' => '12:37',
		'url'      => 'https://www.youtube.com/watch?v=V-YKk1RIunI',
	),
);

$home_projects_cpt = post_type_exists( 'projects' ) ? 'projects' : ( post_type_exists( 'project' ) ? 'project' : '' );
?>

<main id="primary" class="site-main">

	<!-- Hero Section -->
	<section id="dnth-home" class="dnth-hero" aria-labelledby="dnth-hero-title">
		<div class="dnth-hero-grid-bg"></div>

		<div class="dnth-container dnth-hero-inner">
			<div>
				<div class="dnth-status-badge">
					<span class="dnth-status-dot"></span>
					<span><?php echo esc_html( get_theme_mod( 'dnth_hero_badge', __( 'WordPress & Full-Stack Web Developer', 'devnahian' ) ) ); ?></span>
				</div>

				<h1 id="dnth-hero-title" class="dnth-hero-heading">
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
	<section id="dnth-services" class="dnth-section" aria-labelledby="dnth-services-heading">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'What I Do', 'devnahian' ); ?></span>
				<h2 id="dnth-services-heading"><?php esc_html_e( 'Simple, Reliable Web Development', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Whether you need a custom WordPress plugin, a fast business website, or an online store, I build things that are easy to manage.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-services-grid">
				<article class="dnth-service-card" style="--dnth-card-accent: linear-gradient(90deg, #0ea5e9, #2563eb);">
					<div>
						<div class="dnth-service-top">
							<div class="dnth-service-icon" style="background:#e0f2fe;color:#0284c7;" aria-hidden="true">&#9881;</div>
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
							<div class="dnth-service-icon" style="background:#eef2ff;color:#4f46e5;" aria-hidden="true">&#9638;</div>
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
							<div class="dnth-service-icon" style="background:#fef3c7;color:#d97706;" aria-hidden="true">&#9998;</div>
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
							<div class="dnth-service-icon" style="background:#dcfce7;color:#15803d;" aria-hidden="true">&#128187;</div>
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
					<h2 id="dnth-hire-heading" style="font-size:clamp(22px,2.8vw,30px);line-height:1.25;"><?php esc_html_e( 'Want a Custom WordPress Plugin or Website Built?', 'devnahian' ); ?></h2>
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

	<!-- Projects Section (Deterministic Ordering for SEO & Caching) -->
	<section id="dnth-projects" class="dnth-section" aria-labelledby="dnth-projects-heading">
		<div class="dnth-container">
			<div class="dnth-section-header-row">
				<div class="dnth-section-header-copy">
					<span class="dnth-eyebrow"><?php esc_html_e( 'Selected Work', 'devnahian' ); ?></span>
					<h2 id="dnth-projects-heading"><?php esc_html_e( 'Recent WordPress & Web Projects', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Practical builds covering custom themes, plugins, management systems, and client web applications.', 'devnahian' ); ?></p>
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
						'orderby'             => array(
							'menu_order' => 'ASC',
							'date'       => 'DESC',
						),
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
						$proj_id       = get_the_ID();
						$project_title = get_the_title( $proj_id );
						$proj_link     = get_permalink( $proj_id );

						// Resolve Badge (_project_badge -> category -> tech stack -> fallback).
						$custom_badge = trim( (string) get_post_meta( $proj_id, '_project_badge', true ) );
						$post_terms   = get_the_terms( $proj_id, 'project_category' );
						$first_cat    = ( ! is_wp_error( $post_terms ) && ! empty( $post_terms ) ) ? $post_terms[0]->name : '';
						$proj_stack   = get_post_meta( $proj_id, '_project_tech_stack', true );
						$first_tech   = is_array( $proj_stack ) && ! empty( $proj_stack ) ? trim( (string) reset( $proj_stack ) ) : '';
						$proj_badge   = '' !== $custom_badge ? $custom_badge : ( '' !== $first_cat ? $first_cat : ( '' !== $first_tech ? $first_tech : __( 'WordPress', 'devnahian' ) ) );

						// Resolve Short Description (_project_short_description -> _project_long_description -> _project_description -> excerpt).
						$proj_desc = trim( (string) get_post_meta( $proj_id, '_project_short_description', true ) );
						if ( '' === $proj_desc ) {
							$proj_desc = trim( (string) get_post_meta( $proj_id, '_project_long_description', true ) );
						}
						if ( '' === $proj_desc ) {
							$proj_desc = trim( (string) get_post_meta( $proj_id, '_project_description', true ) );
						}
						if ( '' === $proj_desc ) {
							$proj_desc = get_the_excerpt();
						}

						// Resolve SVG Thumbnail, Featured Image, or Fallback Cover.
						$raw_svg   = (string) get_post_meta( $proj_id, '_project_svg_code', true );
						$clean_svg = devnahian_sanitize_project_svg( $raw_svg );
						$has_svg   = ( '' !== $clean_svg );
						$has_thumb = has_post_thumbnail( $proj_id );

						$palette     = devnahian_get_home_inner_palette( $proj_badge . ' ' . $project_title );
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
							<a href="<?php echo esc_url( $proj_link ); ?>" class="dnth-project-thumb <?php echo ( $has_svg || ! $has_thumb ) ? 'has-inner-cover' : ''; ?>" aria-label="<?php echo esc_attr( $project_title ); ?>">
								<?php if ( $has_svg ) : ?>
									<div class="dnth-home-svg-wrap" role="img" aria-label="<?php echo esc_attr( $project_title ); ?>">
										<?php echo $clean_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</div>
								<?php elseif ( $has_thumb ) : ?>
									<?php
									echo wp_kses_post(
										get_the_post_thumbnail(
											$proj_id,
											'medium_large',
											array(
												'loading'  => 'lazy',
												'decoding' => 'async',
												'alt'      => $project_title,
											)
										)
									);
									?>
									<div>
										<span class="dnth-project-badge"><?php echo esc_html( $proj_badge ); ?></span>
										<span class="dnth-project-cover-title"><?php echo esc_html( $project_title ); ?></span>
									</div>
								<?php else : ?>
									<div class="dnth-home-inner-cover" style="<?php echo esc_attr( $cover_style ); ?>">
										<div class="dnth-home-inner-cover-top">
											<span class="dnth-home-inner-cover-dots" aria-hidden="true">
												<span></span><span></span><span></span>
											</span>
											<span class="dnth-home-inner-cover-pill"><?php echo esc_html( $proj_badge ); ?></span>
										</div>
										<span class="dnth-home-inner-cover-title"><?php echo esc_html( $project_title ); ?></span>
										<div class="dnth-home-inner-cover-foot">
											<span><?php esc_html_e( 'Case Study', 'devnahian' ); ?></span>
											<span>devnahian.com</span>
										</div>
									</div>
								<?php endif; ?>
							</a>
							<div class="dnth-project-body">
								<h3>
									<a href="<?php echo esc_url( $proj_link ); ?>">
										<?php echo esc_html( $project_title ); ?>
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
									<span class="dnth-home-inner-cover-title"><?php echo esc_html( $fb_proj['title'] ); ?></span>
									<div class="dnth-home-inner-cover-foot">
										<span><?php esc_html_e( 'Case Study', 'devnahian' ); ?></span>
										<span>devnahian.com</span>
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
	<section id="dnth-plugins" class="dnth-section dnth-surface-section" aria-labelledby="dnth-plugins-heading">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'Free Plugins', 'devnahian' ); ?></span>
				<h2 id="dnth-plugins-heading"><?php esc_html_e( 'My WordPress.org Plugins', 'devnahian' ); ?></h2>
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
						<article class="dnth-plugin-card">
							<div>
								<div class="dnth-plugin-top">
									<div class="dnth-plugin-icon">
										<?php if ( $p_icon_url ) : ?>
											<img src="<?php echo esc_url( $p_icon_url ); ?>" width="48" height="48" alt="<?php echo esc_attr( $p_name ); ?>" loading="lazy" decoding="async">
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
						</article>
					<?php endforeach; ?>
				<?php else : ?>
					<article class="dnth-plugin-card">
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
					</article>

					<article class="dnth-plugin-card">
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
					</article>

					<article class="dnth-plugin-card">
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
					</article>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- Video Tutorials Section with Thumbnails + View All button -->
	<section id="dnth-videos" class="dnth-section dnth-dark-section" aria-labelledby="dnth-videos-heading">
		<div class="dnth-container">
			<div class="dnth-section-header-row">
				<div class="dnth-section-header-copy">
					<span class="dnth-eyebrow" style="background:rgba(56,189,248,0.14);border-color:rgba(56,189,248,0.3);color:#7dd3fc;"><?php esc_html_e( 'Video Tutorials', 'devnahian' ); ?></span>
					<h2 id="dnth-videos-heading"><?php esc_html_e( 'Watch Full Website Builds on YouTube', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Step-by-step WordPress, Elementor, and front-end development tutorials from Code with Abdullah Nahian—tap any video to preview or watch on YouTube.', 'devnahian' ); ?></p>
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
						<img class="dnth-vid-bg" src="<?php echo esc_url( $thumb_url ); ?>" width="480" height="360" alt="<?php echo esc_attr( $vid['title'] ); ?>" loading="lazy" decoding="async">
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
	<section id="dnth-faq" class="dnth-section" aria-labelledby="dnth-faq-heading">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow"><?php esc_html_e( 'Questions & Answers', 'devnahian' ); ?></span>
				<h2 id="dnth-faq-heading"><?php esc_html_e( 'Frequently Asked Questions', 'devnahian' ); ?></h2>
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

		<!-- FAQPage Structured Data (JSON-LD) -->
		<script type="application/ld+json">
		{
			"@context": "https://schema.org",
			"@type": "FAQPage",
			"mainEntity": [
				{
					"@type": "Question",
					"name": "Can I hire you to build a custom website or WordPress plugin?",
					"acceptedAnswer": {
						"@type": "Answer",
						"text": <?php echo wp_json_encode( sprintf( 'Yes! I work with businesses and agencies to build custom WordPress themes, plugins, Elementor widgets, and online stores. Send me your idea at %1$s or call %2$s.', $contact_email, $contact_phone ) ); ?>
					}
				},
				{
					"@type": "Question",
					"name": "Are the YouTube tutorials free to watch?",
					"acceptedAnswer": {
						"@type": "Answer",
						"text": "Yes, all video tutorials on the channel are free to watch. Click any video card above to open the tutorial directly on YouTube."
					}
				},
				{
					"@type": "Question",
					"name": "Where can I get help if I get stuck while building a site?",
					"acceptedAnswer": {
						"@type": "Answer",
						"text": "You can reach out via email, WhatsApp, or our community channels to ask questions and get help with your project."
					}
				},
				{
					"@type": "Question",
					"name": "Do I need prior coding experience for beginner tutorials?",
					"acceptedAnswer": {
						"@type": "Answer",
						"text": "Not at all. Beginner tutorials start from the very first step and explain everything clearly with real examples."
					}
				}
			]
		}
		</script>
	</section>

	<!-- Dark International Testimonials Grid Section (USA, UK & Australia) -->
	<section id="dnth-testimonials" class="dnth-section dnth-testi-section" aria-labelledby="dnth-testi-heading">
		<div class="dnth-container">
			<div class="dnth-section-head">
				<span class="dnth-eyebrow" style="background:rgba(56,189,248,0.14);border-color:rgba(56,189,248,0.3);color:#7dd3fc;"><?php esc_html_e( 'Global Client Reviews', 'devnahian' ); ?></span>
				<h2 id="dnth-testi-heading"><?php esc_html_e( 'Trusted by Clients Across the USA, UK & Australia', 'devnahian' ); ?></h2>
				<p><?php esc_html_e( 'Real feedback from business owners, agency directors, and e-commerce founders on custom WordPress development, plugins, and web platforms.', 'devnahian' ); ?></p>
			</div>

			<div class="dnth-testi-grid">
				<!-- 1. USA -->
				<article class="dnth-testi-card" style="--dnth-t-accent: linear-gradient(90deg, #0ea5e9, #38bdf8);">
					<div>
						<div class="dnth-testi-card-top">
							<span class="dnth-testi-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
							<span class="dnth-testi-region-pill">&#127482;&#127480; USA</span>
						</div>
						<blockquote class="dnth-testi-quote">
							&ldquo;<?php esc_html_e( 'Abdullah built a custom WordPress plugin and client portal for our agency that replaced three bloated third-party tools. His PHP code is clean, secure, and our Core Web Vitals jumped straight to 99.', 'devnahian' ); ?>&rdquo;
						</blockquote>
					</div>
					<div class="dnth-testi-footer">
						<span class="dnth-testi-avatar" style="background:rgba(56,189,248,0.16);color:#38bdf8;border:1px solid rgba(56,189,248,0.32);">DV</span>
						<div class="dnth-testi-author">
							<strong><?php esc_html_e( 'David Vance', 'devnahian' ); ?></strong>
							<span><?php esc_html_e( 'Founder, Vance Digital Studio • Austin, TX', 'devnahian' ); ?></span>
						</div>
					</div>
				</article>

				<!-- 2. UK -->
				<article class="dnth-testi-card" style="--dnth-t-accent: linear-gradient(90deg, #6366f1, #818cf8);">
					<div>
						<div class="dnth-testi-card-top">
							<span class="dnth-testi-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
							<span class="dnth-testi-region-pill">&#127468;&#127463; UK</span>
						</div>
						<blockquote class="dnth-testi-quote">
							&ldquo;<?php esc_html_e( 'Working with Nahian on our WooCommerce storefront redesign was effortless. He delivered custom checkout flows, fast product filtering, and clear documentation ahead of our launch deadline.', 'devnahian' ); ?>&rdquo;
						</blockquote>
					</div>
					<div class="dnth-testi-footer">
						<span class="dnth-testi-avatar" style="background:rgba(129,140,248,0.16);color:#a5b4fc;border:1px solid rgba(129,140,248,0.32);">OB</span>
						<div class="dnth-testi-author">
							<strong><?php esc_html_e( 'Oliver Bennett', 'devnahian' ); ?></strong>
							<span><?php esc_html_e( 'Director of E-Commerce, Northbridge Retail • London', 'devnahian' ); ?></span>
						</div>
					</div>
				</article>

				<!-- 3. Australia -->
				<article class="dnth-testi-card" style="--dnth-t-accent: linear-gradient(90deg, #10b981, #34d399);">
					<div>
						<div class="dnth-testi-card-top">
							<span class="dnth-testi-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
							<span class="dnth-testi-region-pill">&#127462;&#127482; Australia</span>
						</div>
						<blockquote class="dnth-testi-quote">
							&ldquo;<?php esc_html_e( 'We hired Abdullah for a custom booking and property availability system in WordPress. Communication across time zones was spot-on, and our staff can manage every listing without developer help.', 'devnahian' ); ?>&rdquo;
						</blockquote>
					</div>
					<div class="dnth-testi-footer">
						<span class="dnth-testi-avatar" style="background:rgba(52,211,153,0.16);color:#6ee7b7;border:1px solid rgba(52,211,153,0.32);">LO</span>
						<div class="dnth-testi-author">
							<strong><?php esc_html_e( 'Liam O’Connor', 'devnahian' ); ?></strong>
							<span><?php esc_html_e( 'Operations Manager, HarbourView Stays • Sydney', 'devnahian' ); ?></span>
						</div>
					</div>
				</article>

				<!-- 4. USA -->
				<article class="dnth-testi-card" style="--dnth-t-accent: linear-gradient(90deg, #f59e0b, #fbbf24);">
					<div>
						<div class="dnth-testi-card-top">
							<span class="dnth-testi-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
							<span class="dnth-testi-region-pill">&#127482;&#127480; USA</span>
						</div>
						<blockquote class="dnth-testi-quote">
							&ldquo;<?php esc_html_e( 'Nahian turned our Figma designs into custom Gutenberg blocks and lightweight Elementor widgets. Our marketing team now builds landing pages in minutes instead of waiting days for dev sprints.', 'devnahian' ); ?>&rdquo;
						</blockquote>
					</div>
					<div class="dnth-testi-footer">
						<span class="dnth-testi-avatar" style="background:rgba(251,191,36,0.16);color:#fde047;border:1px solid rgba(251,191,36,0.32);">SJ</span>
						<div class="dnth-testi-author">
							<strong><?php esc_html_e( 'Sarah Jenkins', 'devnahian' ); ?></strong>
							<span><?php esc_html_e( 'Marketing Lead, Apex Fleet & Mobility • Denver, CO', 'devnahian' ); ?></span>
						</div>
					</div>
				</article>

				<!-- 5. UK -->
				<article class="dnth-testi-card" style="--dnth-t-accent: linear-gradient(90deg, #f43f5e, #fb7185);">
					<div>
						<div class="dnth-testi-card-top">
							<span class="dnth-testi-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
							<span class="dnth-testi-region-pill">&#127468;&#127463; UK</span>
						</div>
						<blockquote class="dnth-testi-quote">
							&ldquo;<?php esc_html_e( 'Reliable, detail-oriented, and genuinely proactive. Abdullah hardened our WordPress security, cleaned up database bloat, and cut our mobile page load time in half within forty-eight hours.', 'devnahian' ); ?>&rdquo;
						</blockquote>
					</div>
					<div class="dnth-testi-footer">
						<span class="dnth-testi-avatar" style="background:rgba(251,113,133,0.16);color:#fda4af;border:1px solid rgba(251,113,133,0.32);">CD</span>
						<div class="dnth-testi-author">
							<strong><?php esc_html_e( 'Charlotte Davies', 'devnahian' ); ?></strong>
							<span><?php esc_html_e( 'Managing Partner, Kensington Advisory • Manchester', 'devnahian' ); ?></span>
						</div>
					</div>
				</article>

				<!-- 6. Australia -->
				<article class="dnth-testi-card" style="--dnth-t-accent: linear-gradient(90deg, #06b6d4, #22d3ee);">
					<div>
						<div class="dnth-testi-card-top">
							<span class="dnth-testi-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
							<span class="dnth-testi-region-pill">&#127462;&#127482; Australia</span>
						</div>
						<blockquote class="dnth-testi-quote">
							&ldquo;<?php esc_html_e( 'We have partnered with Abdullah across multiple client builds in Melbourne. Whether it is custom REST API integrations or full theme architecture, he delivers production-grade code every single time.', 'devnahian' ); ?>&rdquo;
						</blockquote>
					</div>
					<div class="dnth-testi-footer">
						<span class="dnth-testi-avatar" style="background:rgba(34,211,238,0.16);color:#67e8f9;border:1px solid rgba(34,211,238,0.32);">EG</span>
						<div class="dnth-testi-author">
							<strong><?php esc_html_e( 'Ethan Gallagher', 'devnahian' ); ?></strong>
							<span><?php esc_html_e( 'Co-Founder, Melbourne Digital Ventures • Melbourne', 'devnahian' ); ?></span>
						</div>
					</div>
				</article>
			</div>
		</div>
	</section>

	<!-- Blog Section (Latest Posts from Distinct Categories for Strong SEO & Crawlability) -->
	<section id="dnth-blog" class="dnth-section dnth-blog-section" aria-labelledby="dnth-blog-heading">
		<div class="dnth-container">
			<div class="dnth-blog-header-row">
				<div class="dnth-blog-header-copy">
					<span class="dnth-eyebrow"><?php esc_html_e( 'Latest Insights', 'devnahian' ); ?></span>
					<h2 id="dnth-blog-heading"><?php esc_html_e( 'Explore Our Recent Blog Posts', 'devnahian' ); ?></h2>
					<p><?php esc_html_e( 'Stay updated with fresh insights, practical tips, and in-depth guides crafted to help you grow your skills and stay ahead in the digital world.', 'devnahian' ); ?></p>
				</div>
				<a href="<?php echo esc_url( $blog_archive_url ); ?>" class="dnth-btn dnth-btn-outline dnth-btn-sm"><?php esc_html_e( 'View All Posts', 'devnahian' ); ?> &rarr;</a>
			</div>

			<div class="dnth-blog-grid">
				<?php
				$selected_posts = array();
				$picked_ids     = array();
				$picked_cats    = array();

				// Fetch recent posts once (fast single query, zero ORDER BY RAND()).
				$recent_pool_query = new WP_Query(
					array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => 18,
						'orderby'             => 'date',
						'order'               => 'DESC',
						'ignore_sticky_posts' => true,
						'no_found_rows'       => true,
					)
				);

				if ( $recent_pool_query->have_posts() ) {
					// First pass: pick up to 3 latest posts from distinct primary categories.
					foreach ( $recent_pool_query->posts as $candidate_post ) {
						if ( count( $selected_posts ) >= 3 ) {
							break;
						}
						$cats    = get_the_category( $candidate_post->ID );
						$cat_obj = ! empty( $cats ) ? $cats[0] : null;
						$cat_id  = ( $cat_obj instanceof WP_Term ) ? (int) $cat_obj->term_id : 0;

						if ( $cat_id > 0 && ! in_array( $cat_id, $picked_cats, true ) ) {
							$picked_cats[]    = $cat_id;
							$picked_ids[]     = (int) $candidate_post->ID;
							$selected_posts[] = array(
								'post' => $candidate_post,
								'cat'  => $cat_obj,
							);
						}
					}

					// Second pass: if fewer than 3 distinct categories exist, fill with latest remaining posts.
					if ( count( $selected_posts ) < 3 ) {
						foreach ( $recent_pool_query->posts as $candidate_post ) {
							if ( count( $selected_posts ) >= 3 ) {
								break;
							}
							if ( ! in_array( (int) $candidate_post->ID, $picked_ids, true ) ) {
								$cats             = get_the_category( $candidate_post->ID );
								$picked_ids[]     = (int) $candidate_post->ID;
								$selected_posts[] = array(
									'post' => $candidate_post,
									'cat'  => ! empty( $cats ) ? $cats[0] : null,
								);
							}
						}
					}
					wp_reset_postdata();
				}

				if ( ! empty( $selected_posts ) ) :
					foreach ( $selected_posts as $entry ) :
						$post_obj = $entry['post'];
						$cat_obj  = $entry['cat'];
						setup_postdata( $GLOBALS['post'] =& $post_obj ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

						$post_id     = (int) $post_obj->ID;
						$author_id   = (int) $post_obj->post_author;
						$primary_cat = ( $cat_obj instanceof WP_Term ) ? $cat_obj->name : __( 'Article', 'devnahian' );
						$cat_slug    = ( $cat_obj instanceof WP_Term ) ? $cat_obj->slug : 'article';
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
						<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-blog-card', $post_id ); ?>>
							<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="dnth-blog-cover <?php echo ! $has_thumb ? 'has-inner-cover' : ''; ?>" aria-label="<?php echo esc_attr( get_the_title( $post_id ) ); ?>">
								<?php if ( $has_thumb ) : ?>
									<?php echo wp_kses_post( get_the_post_thumbnail( $post_id, 'medium_large', array( 'loading' => 'lazy', 'decoding' => 'async' ) ) ); ?>
									<span class="dnth-blog-cat"><?php echo esc_html( $primary_cat ); ?></span>
									<div class="dnth-blog-cover-title"><?php echo esc_html( get_the_title( $post_id ) ); ?></div>
								<?php else : ?>
									<div class="dnth-home-inner-cover" style="<?php echo esc_attr( $cover_style ); ?>">
										<div class="dnth-home-inner-cover-top">
											<span class="dnth-home-inner-cover-dots" aria-hidden="true">
												<span></span><span></span><span></span>
											</span>
											<span class="dnth-home-inner-cover-pill"><?php echo esc_html( $primary_cat ); ?></span>
										</div>
										<span class="dnth-home-inner-cover-title"><?php echo esc_html( get_the_title( $post_id ) ); ?></span>
										<div class="dnth-home-inner-cover-foot">
											<span><?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ); ?></span>
											<span><?php echo esc_html( get_the_date( 'M j, Y', $post_id ) ); ?></span>
										</div>
									</div>
								<?php endif; ?>
							</a>
							<div class="dnth-blog-body">
								<div class="dnth-blog-meta">
									<?php echo wp_kses_post( get_avatar( $author_id, 44, '', '', array( 'decoding' => 'async' ) ) ); ?>
									<span><?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ); ?></span>
									<span>&bull;</span>
									<span><?php echo esc_html( get_the_date( '', $post_id ) ); ?></span>
								</div>
								<h3 class="dnth-blog-title">
									<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a>
								</h3>
								<p class="dnth-blog-excerpt">
									<?php echo esc_html( wp_trim_words( get_the_excerpt( $post_id ), 20, '...' ) ); ?>
								</p>
								<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="dnth-blog-foot">
									<span><?php esc_html_e( 'Read Article', 'devnahian' ); ?></span>
									<span>&rarr;</span>
								</a>
							</div>
						</article>
						<?php
					endforeach;
					wp_reset_postdata();
				else :
					get_template_part( 'template-parts/content', 'none' );
				endif;
				?>
			</div>
		</div>
	</section>

</main><!-- #main -->

<!-- Video Modal -->
<div class="dnth-modal" id="dnth-video-modal" role="dialog" aria-modal="true" aria-labelledby="dnth-modal-heading">
	<div class="dnth-modal-dialog">
		<div class="dnth-modal-top">
			<p id="dnth-modal-heading" style="font-size:17px;font-weight:700;margin:0;"><?php esc_html_e( 'Video Tutorial', 'devnahian' ); ?></p>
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