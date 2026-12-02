<?php
/**
 * The template for displaying single project items with Gallery & Video Popup Modals.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_resolve_project_video' ) ) {
	/**
	 * Convert a YouTube or Vimeo URL into an embeddable URL, or return direct video URL.
	 *
	 * @param string $url Raw video URL.
	 * @return array{type:string,src:string}
	 */
	function devnahian_resolve_project_video( $url ) {
		$url = trim( (string) $url );
		if ( '' === $url ) {
			return array( 'type' => '', 'src' => '' );
		}

		$parts = wp_parse_url( $url );
		if ( ! empty( $parts['host'] ) ) {
			$host = strtolower( $parts['host'] );
			$path = isset( $parts['path'] ) ? trim( $parts['path'], '/' ) : '';

			if ( false !== strpos( $host, 'youtu.be' ) ) {
				$segments = explode( '/', $path );
				$vid      = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $segments[0] ?? '' ) );
				if ( '' !== $vid ) {
					return array( 'type' => 'iframe', 'src' => 'https://www.youtube.com/embed/' . $vid . '?autoplay=1&rel=0' );
				}
			} elseif ( false !== strpos( $host, 'youtube.com' ) ) {
				$vid = '';
				if ( ! empty( $parts['query'] ) ) {
					parse_str( $parts['query'], $q );
					if ( ! empty( $q['v'] ) ) {
						$vid = (string) $q['v'];
					}
				}
				if ( '' === $vid && 0 === strpos( $path, 'embed/' ) ) {
					$vid = substr( $path, strlen( 'embed/' ) );
				} elseif ( '' === $vid && 0 === strpos( $path, 'shorts/' ) ) {
					$vid = substr( $path, strlen( 'shorts/' ) );
				}
				$vid = preg_replace( '/[^A-Za-z0-9_-]/', '', $vid );
				if ( '' !== $vid ) {
					return array( 'type' => 'iframe', 'src' => 'https://www.youtube.com/embed/' . $vid . '?autoplay=1&rel=0' );
				}
			} elseif ( false !== strpos( $host, 'vimeo.com' ) ) {
				$segments = explode( '/', $path );
				$vid      = preg_replace( '/[^0-9]/', '', (string) end( $segments ) );
				if ( '' !== $vid ) {
					return array( 'type' => 'iframe', 'src' => 'https://player.vimeo.com/video/' . $vid . '?autoplay=1' );
				}
			}
		}

		if ( preg_match( '/\.(mp4|webm|ogg)(\?.*)?$/i', $url ) ) {
			$scheme = strtolower( (string) wp_parse_url( $url, PHP_URL_SCHEME ) );
			if ( '' === $scheme || in_array( $scheme, array( 'http', 'https' ), true ) ) {
				return array( 'type' => 'video', 'src' => $url );
			}
		}

		return array( 'type' => '', 'src' => '' );
	}
}

if ( ! function_exists( 'devnahian_get_tech_svg_icon' ) ) {
	/**
	 * Return a crisp inline SVG icon matched to the technology name.
	 *
	 * @param string $tech_name Technology label (e.g. WordPress, PHP, React, Tailwind CSS).
	 * @return string Safe inline SVG markup.
	 */
	function devnahian_get_tech_svg_icon( $tech_name ) {
		$lower = strtolower( trim( (string) $tech_name ) );

		// WordPress
		if ( false !== strpos( $lower, 'wordpress' ) || 'wp' === $lower ) {
			return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M2.5 12h3.2l3.6 9.2L12.6 11l3.1 10.2 3.8-9.2h2"/><path d="M12 2a10 10 0 0 1 7.4 3.3"/></svg>';
		}

		// WooCommerce / E-commerce / Shop
		if ( false !== strpos( $lower, 'woo' ) || false !== strpos( $lower, 'commerce' ) || false !== strpos( $lower, 'shop' ) ) {
			return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>';
		}

		// Elementor / Page Builder / UI / Figma
		if ( false !== strpos( $lower, 'elementor' ) || false !== strpos( $lower, 'figma' ) || false !== strpos( $lower, 'ui' ) || false !== strpos( $lower, 'ux' ) ) {
			return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#db2777" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>';
		}

		// PHP / Laravel / Backend
		if ( false !== strpos( $lower, 'php' ) || false !== strpos( $lower, 'laravel' ) ) {
			return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#4f46e5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="M7 15V9h2.5a2 2 0 0 1 0 4H7"/><path d="M15 9v6"/><path d="M15 12h3"/></svg>';
		}

		// React / Next.js / Vue
		if ( false !== strpos( $lower, 'react' ) || false !== strpos( $lower, 'next' ) || false !== strpos( $lower, 'vue' ) ) {
			return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#06b6d4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="2"/><ellipse cx="12" cy="12" rx="10" ry="4"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)"/></svg>';
		}

		// JavaScript / TypeScript / jQuery / Node
		if ( false !== strpos( $lower, 'js' ) || false !== strpos( $lower, 'javascript' ) || false !== strpos( $lower, 'typescript' ) || false !== strpos( $lower, 'jquery' ) || false !== strpos( $lower, 'node' ) ) {
			return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>';
		}

		// CSS / Tailwind / Bootstrap / Sass / HTML
		if ( false !== strpos( $lower, 'css' ) || false !== strpos( $lower, 'tailwind' ) || false !== strpos( $lower, 'bootstrap' ) || false !== strpos( $lower, 'sass' ) || false !== strpos( $lower, 'html' ) ) {
			return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0ea5e9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>';
		}

		// MySQL / Database / SQL
		if ( false !== strpos( $lower, 'sql' ) || false !== strpos( $lower, 'database' ) || false !== strpos( $lower, 'db' ) || false !== strpos( $lower, 'mongo' ) ) {
			return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>';
		}

		// REST API / AJAX / JSON
		if ( false !== strpos( $lower, 'api' ) || false !== strpos( $lower, 'ajax' ) || false !== strpos( $lower, 'rest' ) || false !== strpos( $lower, 'json' ) ) {
			return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>';
		}

		// SEO / Speed / Performance / Cache
		if ( false !== strpos( $lower, 'seo' ) || false !== strpos( $lower, 'speed' ) || false !== strpos( $lower, 'cache' ) || false !== strpos( $lower, 'performance' ) ) {
			return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>';
		}

		// Git / GitHub
		if ( false !== strpos( $lower, 'git' ) ) {
			return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="6" y1="3" x2="6" y2="15"/><circle cx="18" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><path d="M18 9a9 9 0 0 1-9 9"/></svg>';
		}

		// Default Code Bracket Icon
		return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>';
	}
}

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

if ( ! function_exists( 'devnahian_get_project_cover_palette' ) ) {
	/**
	 * Resolve a deterministic visual palette for project fallback CSS thumbnails.
	 *
	 * @param string $seed_text Seed string (badge or project title/slug).
	 * @return array{bg:string,accent:string,pill_bg:string,pill_border:string,pill_text:string}
	 */
	function devnahian_get_project_cover_palette( $seed_text ) {
		$palettes = array(
			'sky'     => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(56, 189, 248, 0.30), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(14, 165, 233, 0.24), transparent 65%), linear-gradient(145deg, #071324 0%, #0c2d48 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%)',
				'pill_bg'     => 'rgba(56, 189, 248, 0.18)',
				'pill_border' => 'rgba(56, 189, 248, 0.45)',
				'pill_text'   => '#7dd3fc',
			),
			'indigo'  => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(129, 140, 248, 0.30), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(99, 102, 241, 0.24), transparent 65%), linear-gradient(145deg, #111633 0%, #1e1b4b 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #818cf8 0%, #a78bfa 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(129, 140, 248, 0.18)',
				'pill_border' => 'rgba(129, 140, 248, 0.45)',
				'pill_text'   => '#a5b4fc',
			),
			'emerald' => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(52, 211, 153, 0.28), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(16, 185, 129, 0.22), transparent 65%), linear-gradient(145deg, #06221c 0%, #064e3b 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #34d399 0%, #2dd4bf 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(52, 211, 153, 0.18)',
				'pill_border' => 'rgba(52, 211, 153, 0.45)',
				'pill_text'   => '#6ee7b7',
			),
			'rose'    => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(251, 113, 133, 0.28), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(244, 63, 94, 0.22), transparent 65%), linear-gradient(145deg, #270e14 0%, #4c0519 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #fb7185 0%, #f472b6 55%, #fbbf24 100%)',
				'pill_bg'     => 'rgba(251, 113, 133, 0.18)',
				'pill_border' => 'rgba(251, 113, 133, 0.45)',
				'pill_text'   => '#fda4af',
			),
			'amber'   => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(251, 191, 36, 0.26), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(245, 158, 11, 0.22), transparent 65%), linear-gradient(145deg, #1c1917 0%, #422006 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #fbbf24 0%, #fb923c 55%, #fde047 100%)',
				'pill_bg'     => 'rgba(251, 191, 36, 0.18)',
				'pill_border' => 'rgba(251, 191, 36, 0.45)',
				'pill_text'   => '#fde047',
			),
		);

		$lower = strtolower( trim( (string) $seed_text ) );
		if ( false !== strpos( $lower, 'woo' ) || false !== strpos( $lower, 'shop' ) || false !== strpos( $lower, 'store' ) ) {
			return $palettes['emerald'];
		}
		if ( false !== strpos( $lower, 'elementor' ) || false !== strpos( $lower, 'react' ) || false !== strpos( $lower, 'block' ) ) {
			return $palettes['indigo'];
		}
		if ( false !== strpos( $lower, 'plugin' ) || false !== strpos( $lower, 'php' ) || false !== strpos( $lower, 'api' ) ) {
			return $palettes['rose'];
		}
		if ( false !== strpos( $lower, 'acf' ) || false !== strpos( $lower, 'theme' ) ) {
			return $palettes['amber'];
		}

		$list = array_values( $palettes );
		$idx  = abs( (int) crc32( '' !== $lower ? $lower : 'devnahian-project' ) ) % count( $list );
		return $list[ $idx ];
	}
}

if ( ! function_exists( 'devnahian_enqueue_single_project_cover_styles' ) ) {
	/**
	 * Enqueue elevated single project UI, SVG animations, Gallery Grid & Lightbox/Video Modals.
	 */
	function devnahian_enqueue_single_project_cover_styles() {
		if ( is_admin() || ! is_singular( 'projects' ) ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-single-project-cover';
		if ( 'devnahian-single-project-cover' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			/* Hero Badge & Actions (Matches Template Projects Hero & Breadcrumb) */
			.dnth-single-badge-pill {
				display: inline-flex;
				align-items: center;
				gap: 7px;
				padding: 5px 14px;
				border-radius: 999px;
				font-size: 12.5px;
				font-weight: 700;
				letter-spacing: 0.4px;
				background: rgba(56, 189, 248, 0.14);
				border: 1px solid rgba(56, 189, 248, 0.35);
				color: #38bdf8;
				margin-bottom: 14px;
			}
			.dnth-single-badge-dot {
				width: 7px;
				height: 7px;
				border-radius: 999px;
				background: #38bdf8;
			}
			.dnth-single-hero-actions {
				display: flex;
				align-items: center;
				flex-wrap: wrap;
				gap: 12px;
				margin-top: 22px;
			}
			.dnth-btn-video-trigger {
				display: inline-flex;
				align-items: center;
				gap: 8px;
				background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%);
				color: #ffffff !important;
				border: none;
				box-shadow: 0 6px 18px rgba(244, 63, 94, 0.28);
				cursor: pointer;
			}
			.dnth-btn-video-trigger:hover {
				transform: translateY(-2px);
				box-shadow: 0 10px 24px rgba(244, 63, 94, 0.36);
			}

			/* Main Cover & SVG Wrapper */
			.dnth-single-cover {
				position: relative;
				border-radius: 18px;
				overflow: hidden;
				border: 1px solid #e2e8f0;
				box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
				margin-bottom: 28px;
				background: #07090f;
			}
			.dnth-single-svg-wrap {
				width: 100%;
				display: block;
				overflow: hidden;
			}
			.dnth-single-svg-wrap svg {
				width: 100%;
				height: auto;
				display: block;
			}
			.dnth-cover-video-overlay-btn {
				position: absolute;
				bottom: 20px;
				right: 20px;
				z-index: 5;
				display: inline-flex;
				align-items: center;
				gap: 9px;
				padding: 11px 20px;
				border-radius: 999px;
				background: rgba(15, 23, 42, 0.88);
				backdrop-filter: blur(8px);
				-webkit-backdrop-filter: blur(8px);
				border: 1px solid rgba(255, 255, 255, 0.22);
				color: #ffffff;
				font-size: 13.5px;
				font-weight: 700;
				cursor: pointer;
				box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
				transition: all 0.2s ease;
			}
			.dnth-cover-video-overlay-btn:hover {
				background: #e11d48;
				border-color: #fb7185;
				transform: translateY(-2px);
			}

			/* Fallback Cover Frame */
			.dnth-single-cover-frame {
				position: relative;
				width: 100%;
				min-height: 310px;
				padding: 32px 34px;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 18px;
				background: var(--dnth-proj-bg, linear-gradient(145deg, #071324 0%, #0c2d48 56%, #0f172a 100%));
				color: #f8fafc;
				overflow: hidden;
			}
			.dnth-single-cover-frame::before {
				content: "";
				position: absolute;
				inset: 0;
				background-image:
					linear-gradient(to right, rgba(255, 255, 255, 0.04) 1px, transparent 1px),
					linear-gradient(to bottom, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
				background-size: 24px 24px;
				mask-image: linear-gradient(to bottom, #000 25%, transparent 100%);
				-webkit-mask-image: linear-gradient(to bottom, #000 25%, transparent 100%);
				pointer-events: none;
			}
			.dnth-single-cover-frame::after {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				bottom: 0;
				height: 4px;
				background: var(--dnth-proj-accent, linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%));
				pointer-events: none;
			}
			.dnth-single-cover-top {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
			}
			.dnth-single-cover-dots {
				display: inline-flex;
				align-items: center;
				gap: 6px;
			}
			.dnth-single-cover-dots span {
				width: 8px;
				height: 8px;
				border-radius: 999px;
			}
			.dnth-single-cover-dots span:nth-child(1) { background: rgba(248, 113, 113, 0.88); }
			.dnth-single-cover-dots span:nth-child(2) { background: rgba(251, 191, 36, 0.88); }
			.dnth-single-cover-dots span:nth-child(3) { background: rgba(52, 211, 153, 0.88); }
			.dnth-single-cover-pill {
				font-family: "JetBrains Mono", monospace;
				font-size: 11px;
				font-weight: 700;
				letter-spacing: 0.4px;
				padding: 4px 11px;
				border-radius: 999px;
				background: var(--dnth-proj-pill-bg, rgba(56, 189, 248, 0.18));
				border: 1px solid var(--dnth-proj-pill-border, rgba(56, 189, 248, 0.45));
				color: var(--dnth-proj-pill-text, #7dd3fc);
			}
			.dnth-single-cover-heading {
				position: relative;
				z-index: 1;
				margin: 0;
				font-size: clamp(24px, 3.2vw, 34px);
				font-weight: 800;
				line-height: 1.24;
				letter-spacing: -0.5px;
				color: #f8fafc;
			}
			.dnth-single-cover-foot {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				padding-top: 12px;
				border-top: 1px solid rgba(255, 255, 255, 0.15);
				font-family: "JetBrains Mono", monospace;
				font-size: 11.5px;
				color: #cbd5e1;
			}

			/* Article & Key Features Grid (Single Clean Icon Fix) */
			.dnth-single-article {
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-radius: 18px;
				padding: 30px 32px;
				margin-bottom: 28px;
				box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
			}
			.dnth-single-article h2 {
				margin-top: 0;
				font-size: 22px;
				font-weight: 800;
				color: #0f172a;
			}
			.dnth-single-desc-text {
				font-size: 15.5px;
				line-height: 1.75;
				color: #334155;
				white-space: pre-line;
			}
			.dnth-single-features-block {
				margin-top: 26px;
				padding-top: 24px;
				border-top: 1px solid #f1f5f9;
			}
			.dnth-single-features-block h3 {
				margin: 0 0 16px;
				font-size: 18px;
				font-weight: 800;
				color: #0f172a;
			}
			.dnth-single-features-list {
				list-style: none !important;
				margin: 0;
				padding: 0;
				display: grid;
				grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
				gap: 12px;
			}
			.dnth-single-features-list li {
				position: relative;
				display: flex;
				align-items: flex-start;
				gap: 10px;
				padding: 12px 14px !important;
				background: #f8fafc;
				border: 1px solid #e2e8f0;
				border-radius: 12px;
				font-size: 14px;
				font-weight: 600;
				color: #1e293b;
				line-height: 1.45;
			}
			.dnth-single-features-list li::before,
			.dnth-single-features-list li::after {
				content: none !important;
				display: none !important;
			}
			.dnth-feat-check {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				width: 21px;
				height: 21px;
				border-radius: 999px;
				background: #dcfce7;
				color: #15803d;
				flex-shrink: 0;
				margin-top: 1px;
			}

			/* Sidebar Technologies List with Related SVG Icons */
			.dnth-sidebar-tech-wrap {
				margin-top: 18px;
				padding-top: 16px;
				border-top: 1px solid #f1f5f9;
			}
			.dnth-sidebar-tech-heading {
				margin: 0 0 12px;
				font-size: 13px;
				font-weight: 700;
				text-transform: uppercase;
				letter-spacing: 0.5px;
				color: #64748b;
			}
			.dnth-sidebar-tech-list {
				list-style: none !important;
				margin: 0;
				padding: 0;
				display: flex;
				flex-direction: column;
				gap: 8px;
			}
			.dnth-sidebar-tech-item {
				display: flex;
				align-items: center;
				gap: 10px;
				padding: 9px 12px;
				border-radius: 10px;
				background: #f8fafc;
				border: 1px solid #e2e8f0;
				font-size: 13.5px;
				font-weight: 700;
				color: #0f172a;
				transition: border-color 0.16s ease, background 0.16s ease;
			}
			.dnth-sidebar-tech-item:hover {
				background: #ffffff;
				border-color: #93c5fd;
			}
			.dnth-sidebar-tech-item::before,
			.dnth-sidebar-tech-item::after {
				content: none !important;
				display: none !important;
			}
			.dnth-sidebar-tech-icon {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				width: 28px;
				height: 28px;
				border-radius: 8px;
				background: #ffffff;
				border: 1px solid #e2e8f0;
				flex-shrink: 0;
			}

			/* Project Screenshots Gallery Grid */
			.dnth-single-gallery-box {
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-radius: 18px;
				padding: 28px 32px;
				margin-bottom: 28px;
				box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
			}
			.dnth-single-gallery-head {
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				margin-bottom: 18px;
			}
			.dnth-single-gallery-head h2 {
				margin: 0;
				font-size: 20px;
				font-weight: 800;
				color: #0f172a;
			}
			.dnth-single-gallery-count {
				font-size: 12.5px;
				font-weight: 700;
				padding: 4px 11px;
				border-radius: 999px;
				background: #f1f5f9;
				color: #475569;
			}
			.dnth-single-gallery-grid {
				display: grid;
				grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
				gap: 16px;
			}
			.dnth-gallery-thumb-btn {
				position: relative;
				display: block;
				width: 100%;
				padding: 0;
				border: 1px solid #e2e8f0;
				border-radius: 14px;
				overflow: hidden;
				aspect-ratio: 16 / 10;
				background: #0f172a;
				cursor: pointer;
				transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
			}
			.dnth-gallery-thumb-btn:hover {
				transform: translateY(-3px);
				border-color: #38bdf8;
				box-shadow: 0 12px 24px rgba(15, 23, 42, 0.12);
			}
			.dnth-gallery-thumb-btn img {
				width: 100%;
				height: 100%;
				object-fit: cover;
				display: block;
				transition: transform 0.35s ease;
			}
			.dnth-gallery-thumb-btn:hover img {
				transform: scale(1.05);
			}
			.dnth-gallery-zoom-badge {
				position: absolute;
				inset: 0;
				background: rgba(15, 23, 42, 0.42);
				display: flex;
				align-items: center;
				justify-content: center;
				opacity: 0;
				transition: opacity 0.2s ease;
			}
			.dnth-gallery-thumb-btn:hover .dnth-gallery-zoom-badge {
				opacity: 1;
			}
			.dnth-gallery-zoom-badge span {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				padding: 7px 14px;
				border-radius: 999px;
				background: rgba(255, 255, 255, 0.95);
				color: #0f172a;
				font-size: 12px;
				font-weight: 700;
			}

			/* Popup Modal Overlay (Shared for Gallery Lightbox & Video Player) */
			.dnth-modal-backdrop {
				position: fixed;
				inset: 0;
				z-index: 99999;
				background: rgba(5, 9, 20, 0.90);
				backdrop-filter: blur(8px);
				-webkit-backdrop-filter: blur(8px);
				display: none;
				align-items: center;
				justify-content: center;
				padding: 24px;
			}
			.dnth-modal-backdrop.is-open {
				display: flex;
			}
			.dnth-modal-dialog {
				position: relative;
				width: 100%;
				max-width: 1040px;
				display: flex;
				flex-direction: column;
				align-items: center;
				gap: 14px;
			}
			.dnth-modal-top-bar {
				width: 100%;
				display: flex;
				align-items: center;
				justify-content: space-between;
				color: #e2e8f0;
				font-size: 14px;
				font-weight: 700;
			}
			.dnth-modal-close {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				width: 40px;
				height: 40px;
				border-radius: 999px;
				border: 1px solid rgba(255, 255, 255, 0.22);
				background: rgba(255, 255, 255, 0.1);
				color: #ffffff;
				font-size: 22px;
				line-height: 1;
				cursor: pointer;
				transition: all 0.18s ease;
			}
			.dnth-modal-close:hover {
				background: #ef4444;
				border-color: #ef4444;
			}
			.dnth-modal-stage {
				position: relative;
				width: 100%;
				background: #090d16;
				border-radius: 16px;
				overflow: hidden;
				border: 1px solid rgba(255, 255, 255, 0.15);
				box-shadow: 0 24px 60px rgba(0, 0, 0, 0.65);
				display: flex;
				align-items: center;
				justify-content: center;
			}
			.dnth-modal-stage img {
				max-width: 100%;
				max-height: 78vh;
				width: auto;
				height: auto;
				display: block;
			}
			.dnth-modal-video-ratio {
				position: relative;
				width: 100%;
				aspect-ratio: 16 / 9;
			}
			.dnth-modal-video-ratio iframe,
			.dnth-modal-video-ratio video {
				position: absolute;
				inset: 0;
				width: 100%;
				height: 100%;
				border: 0;
			}
			.dnth-modal-nav-btn {
				position: absolute;
				top: 50%;
				transform: translateY(-50%);
				z-index: 3;
				width: 44px;
				height: 44px;
				border-radius: 999px;
				border: 1px solid rgba(255, 255, 255, 0.25);
				background: rgba(15, 23, 42, 0.82);
				color: #ffffff;
				font-size: 20px;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				cursor: pointer;
				transition: all 0.18s ease;
			}
			.dnth-modal-nav-btn:hover {
				background: #0284c7;
				border-color: #38bdf8;
			}
			.dnth-modal-nav-btn.is-prev { left: 14px; }
			.dnth-modal-nav-btn.is-next { right: 14px; }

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
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_single_project_cover_styles', 35 );

get_header();

$contact_phone = get_theme_mod( 'dnth_contact_phone', '+880 1686-195607' );
$contact_email = get_theme_mod( 'dnth_contact_email', 'nahiansylhet@gmail.com' );
$contact_wa    = get_theme_mod( 'dnth_contact_whatsapp', 'https://wa.me/8801686195607' );
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$post_id       = get_the_ID();
		$project_title = get_the_title( $post_id );

		$short_desc = trim( (string) get_post_meta( $post_id, '_project_short_description', true ) );
		$long_desc  = trim( (string) get_post_meta( $post_id, '_project_long_description', true ) );
		if ( '' === $long_desc ) {
			$long_desc = trim( (string) get_post_meta( $post_id, '_project_description', true ) );
		}
		if ( '' === $short_desc && '' !== $long_desc ) {
			$short_desc = wp_trim_words( $long_desc, 28, '...' );
		}

		$raw_svg      = (string) get_post_meta( $post_id, '_project_svg_code', true );
		$clean_svg    = devnahian_sanitize_project_svg( $raw_svg );
		$proj_live    = trim( (string) get_post_meta( $post_id, '_project_live_url', true ) );
		$proj_dl      = trim( (string) get_post_meta( $post_id, '_project_download_url', true ) );
		$proj_video   = trim( (string) get_post_meta( $post_id, '_project_video_url', true ) );
		$proj_version = trim( (string) get_post_meta( $post_id, '_project_version', true ) );
		$proj_stack   = get_post_meta( $post_id, '_project_tech_stack', true );
		$proj_feats   = get_post_meta( $post_id, '_project_features', true );

		// Resolve Badge & Categories.
		$post_terms = get_the_terms( $post_id, 'project_category' );
		$cat_names  = array();
		if ( ! is_wp_error( $post_terms ) && ! empty( $post_terms ) ) {
			foreach ( $post_terms as $term_item ) {
				$cat_names[] = $term_item->name;
			}
		}

		$custom_badge = trim( (string) get_post_meta( $post_id, '_project_badge', true ) );
		$badge_text   = '' !== $custom_badge ? $custom_badge : ( ! empty( $cat_names ) ? $cat_names[0] : __( 'Case Study', 'devnahian' ) );

		// Resolve Gallery Images (Media Library attachment IDs or legacy URLs).
		$gallery_raw   = get_post_meta( $post_id, '_project_gallery', true );
		$gallery_items = array();
		if ( is_array( $gallery_raw ) ) {
			foreach ( $gallery_raw as $g_item ) {
				if ( is_numeric( $g_item ) && absint( $g_item ) > 0 ) {
					$att_id   = absint( $g_item );
					$full_url = wp_get_attachment_image_url( $att_id, 'full' );
					$med_url  = wp_get_attachment_image_url( $att_id, 'medium_large' );
					$alt_text = trim( (string) get_post_meta( $att_id, '_wp_attachment_image_alt', true ) );
					if ( $full_url ) {
						$gallery_items[] = array(
							'full'  => $full_url,
							'thumb' => $med_url ? $med_url : $full_url,
							'alt'   => '' !== $alt_text ? $alt_text : $project_title,
						);
					}
				} elseif ( is_string( $g_item ) && '' !== trim( $g_item ) ) {
					$clean_u         = esc_url_raw( trim( $g_item ) );
					$gallery_items[] = array(
						'full'  => $clean_u,
						'thumb' => $clean_u,
						'alt'   => $project_title,
					);
				}
			}
		}

		$stack_tags = array();
		if ( is_array( $proj_stack ) ) {
			foreach ( $proj_stack as $item ) {
				$trimmed = trim( (string) $item );
				if ( '' !== $trimmed ) {
					$stack_tags[] = $trimmed;
				}
			}
		} elseif ( is_string( $proj_stack ) && '' !== trim( $proj_stack ) ) {
			$stack_tags = array_filter( array_map( 'trim', explode( ',', $proj_stack ) ) );
		}

		$clean_features = array();
		if ( is_array( $proj_feats ) ) {
			foreach ( $proj_feats as $feat ) {
				$trimmed = trim( (string) $feat );
				if ( '' !== $trimmed ) {
					$clean_features[] = $trimmed;
				}
			}
		}

		$palette     = devnahian_get_project_cover_palette( $badge_text . ' ' . $project_title );
		$cover_style = sprintf(
			'--dnth-proj-bg:%1$s;--dnth-proj-accent:%2$s;--dnth-proj-pill-bg:%3$s;--dnth-proj-pill-border:%4$s;--dnth-proj-pill-text:%5$s;',
			$palette['bg'],
			$palette['accent'],
			$palette['pill_bg'],
			$palette['pill_border'],
			$palette['pill_text']
		);

		$video_embed = devnahian_resolve_project_video( $proj_video );
		$has_video   = ( '' !== $video_embed['src'] );
		$has_svg     = ( '' !== $clean_svg );
		$has_thumb   = has_post_thumbnail( $post_id );
		$archive_url = get_post_type_archive_link( get_post_type() );
		$archive_url = $archive_url ? $archive_url : home_url( '/projects/' );
		$prev_post   = get_previous_post();
		$next_post   = get_next_post();
		?>

		<!-- Hero & Breadcrumb (Exact Match with Template Projects) -->
		<section class="dnth-projects-hero" aria-label="<?php esc_attr_e( 'Project Header and Breadcrumb', 'devnahian' ); ?>">
			<div class="dnth-container dnth-projects-hero-inner">
				<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
					</a>
					<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
					<a href="<?php echo esc_url( $archive_url ); ?>">
						<span><?php esc_html_e( 'Projects', 'devnahian' ); ?></span>
					</a>
					<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
					<span class="dnth-breadcrumb-current"><?php echo esc_html( $project_title ); ?></span>
				</nav>

				<div class="dnth-single-badge-pill">
					<span class="dnth-single-badge-dot" aria-hidden="true"></span>
					<span><?php echo esc_html( $badge_text ); ?></span>
				</div>

				<h1><?php echo esc_html( $project_title ); ?></h1>

				<?php if ( '' !== $short_desc ) : ?>
					<p><?php echo esc_html( $short_desc ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $proj_live || '' !== $proj_dl || $has_video ) : ?>
					<div class="dnth-single-hero-actions">
						<?php if ( '' !== $proj_live ) : ?>
							<a href="<?php echo esc_url( $proj_live ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-primary">
								<?php esc_html_e( 'View Live Project', 'devnahian' ); ?> &nearr;
							</a>
						<?php endif; ?>

						<?php if ( $has_video ) : ?>
							<button type="button" class="dnth-btn dnth-btn-video-trigger dnth-js-open-video">
								<svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
								<span><?php esc_html_e( 'Watch Video Demo', 'devnahian' ); ?></span>
							</button>
						<?php endif; ?>

						<?php if ( '' !== $proj_dl ) : ?>
							<a href="<?php echo esc_url( $proj_dl ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-outline">
								<?php esc_html_e( 'Download / Repo', 'devnahian' ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<div class="dnth-single-wrap">
			<div class="dnth-container">
				<div class="dnth-single-grid">
					<div class="dnth-single-main">
						<!-- Featured SVG / Thumbnail / Fallback Cover -->
						<div class="dnth-single-cover">
							<?php if ( $has_svg ) : ?>
								<div class="dnth-single-svg-wrap" role="img" aria-label="<?php echo esc_attr( $project_title ); ?>">
									<?php echo $clean_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							<?php elseif ( $has_thumb ) : ?>
								<?php echo wp_kses_post( get_the_post_thumbnail( $post_id, 'large', array( 'loading' => 'eager' ) ) ); ?>
							<?php else : ?>
								<div
									class="dnth-single-cover-frame"
									style="<?php echo esc_attr( $cover_style ); ?>"
								>
									<div class="dnth-single-cover-top">
										<span class="dnth-single-cover-dots" aria-hidden="true">
											<span></span><span></span><span></span>
										</span>
										<span class="dnth-single-cover-pill"><?php echo esc_html( $badge_text ); ?></span>
									</div>
									<h2 class="dnth-single-cover-heading"><?php echo esc_html( $project_title ); ?></h2>
									<div class="dnth-single-cover-foot">
										<span><?php esc_html_e( 'Portfolio Showcase', 'devnahian' ); ?></span>
										<?php if ( '' !== $proj_version ) : ?>
											<span><?php echo esc_html( $proj_version ); ?></span>
										<?php endif; ?>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( $has_video ) : ?>
								<button type="button" class="dnth-cover-video-overlay-btn dnth-js-open-video">
									<svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
									<span><?php esc_html_e( 'Play Video Walkthrough', 'devnahian' ); ?></span>
								</button>
							<?php endif; ?>
						</div>

						<!-- Long Description & Key Features -->
						<?php if ( '' !== $long_desc || ! empty( $clean_features ) ) : ?>
							<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-single-article' ); ?>>
								<?php if ( '' !== $long_desc ) : ?>
									<h2><?php esc_html_e( 'Project Case Study', 'devnahian' ); ?></h2>
									<p class="dnth-single-desc-text"><?php echo esc_html( $long_desc ); ?></p>
								<?php endif; ?>

								<?php if ( ! empty( $clean_features ) ) : ?>
									<div class="dnth-single-features-block">
										<h3><?php esc_html_e( 'Key Features & Highlights', 'devnahian' ); ?></h3>
										<ul class="dnth-single-features-list">
											<?php foreach ( $clean_features as $feature_item ) : ?>
												<li>
													<span class="dnth-feat-check" aria-hidden="true">
														<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
													</span>
													<span><?php echo esc_html( $feature_item ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>
							</article>
						<?php endif; ?>

						<!-- Project Screenshots Gallery (Opens Lightbox Popup Modal) -->
						<?php if ( ! empty( $gallery_items ) ) : ?>
							<section class="dnth-single-gallery-box" aria-label="<?php esc_attr_e( 'Project Screenshots Gallery', 'devnahian' ); ?>">
								<div class="dnth-single-gallery-head">
									<h2><?php esc_html_e( 'Project Gallery', 'devnahian' ); ?></h2>
									<span class="dnth-single-gallery-count">
										<?php
										printf(
											/* translators: %s: Number of screenshots in gallery. */
											esc_html__( '%s Screenshots', 'devnahian' ),
											esc_html( number_format_i18n( count( $gallery_items ) ) )
										);
										?>
									</span>
								</div>

								<div class="dnth-single-gallery-grid">
									<?php foreach ( $gallery_items as $g_index => $g_img ) : ?>
										<button
											type="button"
											class="dnth-gallery-thumb-btn dnth-js-open-gallery"
											data-index="<?php echo (int) $g_index; ?>"
											data-full="<?php echo esc_url( $g_img['full'] ); ?>"
											data-alt="<?php echo esc_attr( $g_img['alt'] ); ?>"
										>
											<img src="<?php echo esc_url( $g_img['thumb'] ); ?>" alt="<?php echo esc_attr( $g_img['alt'] ); ?>" loading="lazy" />
											<span class="dnth-gallery-zoom-badge">
												<span>
													<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/></svg>
													<?php esc_html_e( 'Preview', 'devnahian' ); ?>
												</span>
											</span>
										</button>
									<?php endforeach; ?>
								</div>
							</section>
						<?php endif; ?>

						<!-- Previous / Next Project Navigation -->
						<?php if ( $prev_post || $next_post ) : ?>
							<nav class="dnth-post-nav" aria-label="<?php esc_attr_e( 'Project Navigation', 'devnahian' ); ?>">
								<?php if ( $prev_post ) : ?>
									<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="dnth-post-nav-link">
										<span class="dnth-post-nav-dir">&larr; <?php esc_html_e( 'Previous Project', 'devnahian' ); ?></span>
										<span class="dnth-post-nav-title"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
									</a>
								<?php else : ?>
									<span></span>
								<?php endif; ?>

								<?php if ( $next_post ) : ?>
									<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="dnth-post-nav-link is-next">
										<span class="dnth-post-nav-dir"><?php esc_html_e( 'Next Project', 'devnahian' ); ?> &rarr;</span>
										<span class="dnth-post-nav-title"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
									</a>
								<?php endif; ?>
							</nav>
						<?php endif; ?>
					</div>

					<!-- Sidebar (No Publish Date + Technologies List with Related SVG Icons) -->
					<aside class="dnth-single-sidebar" aria-label="<?php esc_attr_e( 'Project Details', 'devnahian' ); ?>">
						<div class="dnth-single-card">
							<h2 class="dnth-single-card-title"><?php esc_html_e( 'Project Overview', 'devnahian' ); ?></h2>
							<ul class="dnth-spec-list">
								<li class="dnth-spec-row">
									<span class="dnth-spec-label"><?php esc_html_e( 'Highlight', 'devnahian' ); ?></span>
									<span class="dnth-spec-value"><?php echo esc_html( $badge_text ); ?></span>
								</li>

								<?php if ( ! empty( $cat_names ) ) : ?>
									<li class="dnth-spec-row">
										<span class="dnth-spec-label"><?php esc_html_e( 'Category', 'devnahian' ); ?></span>
										<span class="dnth-spec-value"><?php echo esc_html( implode( ', ', $cat_names ) ); ?></span>
									</li>
								<?php endif; ?>

								<?php if ( '' !== $proj_version ) : ?>
									<li class="dnth-spec-row">
										<span class="dnth-spec-label"><?php esc_html_e( 'Version / Status', 'devnahian' ); ?></span>
										<span class="dnth-spec-value"><?php echo esc_html( $proj_version ); ?></span>
									</li>
								<?php endif; ?>
							</ul>

							<?php if ( ! empty( $stack_tags ) ) : ?>
								<div class="dnth-sidebar-tech-wrap">
									<h3 class="dnth-sidebar-tech-heading"><?php esc_html_e( 'Technologies Used', 'devnahian' ); ?></h3>
									<ul class="dnth-sidebar-tech-list">
										<?php foreach ( $stack_tags as $tag_item ) : ?>
											<li class="dnth-sidebar-tech-item">
												<span class="dnth-sidebar-tech-icon">
													<?php echo devnahian_get_tech_svg_icon( $tag_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
												</span>
												<span><?php echo esc_html( $tag_item ); ?></span>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>
						</div>

						<div class="dnth-single-card">
							<h2 class="dnth-single-card-title"><?php esc_html_e( 'Need Something Similar?', 'devnahian' ); ?></h2>
							<p class="dnth-sidebar-cta-copy">
								<?php esc_html_e( 'I build custom WordPress themes, plugins, Elementor widgets, and WooCommerce solutions tailored to your goals.', 'devnahian' ); ?>
							</p>
							<div class="dnth-sidebar-actions">
								<a href="<?php echo esc_url( $contact_wa ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-wa">
									<?php esc_html_e( 'Chat on WhatsApp', 'devnahian' ); ?>
								</a>
								<a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>" class="dnth-btn dnth-btn-outline">
									<?php esc_html_e( 'Send Email', 'devnahian' ); ?>
								</a>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $contact_phone ) ); ?>" class="dnth-btn dnth-btn-outline">
									<?php echo esc_html( $contact_phone ); ?>
								</a>
							</div>
						</div>
					</aside>
				</div>
			</div>
		</div>

		<!-- Gallery Lightbox Popup Modal -->
		<?php if ( ! empty( $gallery_items ) ) : ?>
			<div id="dnth-gallery-modal" class="dnth-modal-backdrop" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Image Gallery Preview', 'devnahian' ); ?>">
				<div class="dnth-modal-dialog">
					<div class="dnth-modal-top-bar">
						<span id="dnth-gallery-counter">1 / <?php echo (int) count( $gallery_items ); ?></span>
						<button type="button" class="dnth-modal-close dnth-js-close-modal" aria-label="<?php esc_attr_e( 'Close Gallery', 'devnahian' ); ?>">&times;</button>
					</div>
					<div class="dnth-modal-stage">
						<?php if ( count( $gallery_items ) > 1 ) : ?>
							<button type="button" class="dnth-modal-nav-btn is-prev" id="dnth-gallery-prev" aria-label="<?php esc_attr_e( 'Previous Image', 'devnahian' ); ?>">&#10094;</button>
							<button type="button" class="dnth-modal-nav-btn is-next" id="dnth-gallery-next" aria-label="<?php esc_attr_e( 'Next Image', 'devnahian' ); ?>">&#10095;</button>
						<?php endif; ?>
						<img id="dnth-gallery-modal-img" src="" alt="" />
					</div>
				</div>
			</div>
		<?php endif; ?>

		<!-- Video Walkthrough Popup Modal -->
		<?php if ( $has_video ) : ?>
			<div
				id="dnth-video-modal"
				class="dnth-modal-backdrop"
				role="dialog"
				aria-modal="true"
				aria-label="<?php esc_attr_e( 'Project Video Walkthrough', 'devnahian' ); ?>"
				data-video-type="<?php echo esc_attr( $video_embed['type'] ); ?>"
				data-video-src="<?php echo esc_url( $video_embed['src'] ); ?>"
			>
				<div class="dnth-modal-dialog">
					<div class="dnth-modal-top-bar">
						<span><?php echo esc_html( $project_title ); ?> — <?php esc_html_e( 'Video Walkthrough', 'devnahian' ); ?></span>
						<button type="button" class="dnth-modal-close dnth-js-close-modal" aria-label="<?php esc_attr_e( 'Close Video', 'devnahian' ); ?>">&times;</button>
					</div>
					<div class="dnth-modal-stage">
						<div class="dnth-modal-video-ratio" id="dnth-video-modal-container"></div>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<script>
		document.addEventListener('DOMContentLoaded', function() {
			// 1. Gallery Lightbox Modal Logic
			const galleryModal = document.getElementById('dnth-gallery-modal');
			const galleryTriggers = document.querySelectorAll('.dnth-js-open-gallery');
			const galleryImg = document.getElementById('dnth-gallery-modal-img');
			const galleryCounter = document.getElementById('dnth-gallery-counter');
			const galleryPrev = document.getElementById('dnth-gallery-prev');
			const galleryNext = document.getElementById('dnth-gallery-next');
			let currentIndex = 0;

			const slides = Array.from(galleryTriggers).map(function(btn) {
				return {
					full: btn.getAttribute('data-full') || '',
					alt: btn.getAttribute('data-alt') || ''
				};
			});

			function showSlide(index) {
				if (!slides.length || !galleryImg) return;
				currentIndex = (index + slides.length) % slides.length;
				galleryImg.src = slides[currentIndex].full;
				galleryImg.alt = slides[currentIndex].alt;
				if (galleryCounter) {
					galleryCounter.textContent = (currentIndex + 1) + ' / ' + slides.length;
				}
			}

			if (galleryModal && galleryTriggers.length) {
				galleryTriggers.forEach(function(btn) {
					btn.addEventListener('click', function() {
						const idx = parseInt(btn.getAttribute('data-index') || '0', 10);
						showSlide(idx);
						galleryModal.classList.add('is-open');
						document.body.style.overflow = 'hidden';
					});
				});

				if (galleryPrev) {
					galleryPrev.addEventListener('click', function(e) {
						e.stopPropagation();
						showSlide(currentIndex - 1);
					});
				}
				if (galleryNext) {
					galleryNext.addEventListener('click', function(e) {
						e.stopPropagation();
						showSlide(currentIndex + 1);
					});
				}
			}

			// 2. Video Walkthrough Modal Logic
			const videoModal = document.getElementById('dnth-video-modal');
			const videoContainer = document.getElementById('dnth-video-modal-container');
			const videoTriggers = document.querySelectorAll('.dnth-js-open-video');

			function openVideoModal() {
				if (!videoModal || !videoContainer) return;
				const vType = videoModal.getAttribute('data-video-type');
				const vSrc = videoModal.getAttribute('data-video-src');
				if (!vSrc) return;

				videoContainer.innerHTML = '';
				if ('iframe' === vType) {
					const iframe = document.createElement('iframe');
					iframe.src = vSrc;
					iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
					iframe.allowFullscreen = true;
					videoContainer.appendChild(iframe);
				} else if ('video' === vType) {
					const video = document.createElement('video');
					video.src = vSrc;
					video.controls = true;
					video.autoplay = true;
					videoContainer.appendChild(video);
				}

				videoModal.classList.add('is-open');
				document.body.style.overflow = 'hidden';
			}

			function closeAllModals() {
				if (galleryModal) {
					galleryModal.classList.remove('is-open');
				}
				if (videoModal) {
					videoModal.classList.remove('is-open');
				}
				if (videoContainer) {
					videoContainer.innerHTML = '';
				}
				document.body.style.overflow = '';
			}

			videoTriggers.forEach(function(btn) {
				btn.addEventListener('click', openVideoModal);
			});

			document.querySelectorAll('.dnth-js-close-modal').forEach(function(btn) {
				btn.addEventListener('click', closeAllModals);
			});

			[galleryModal, videoModal].forEach(function(modalEl) {
				if (!modalEl) return;
				modalEl.addEventListener('click', function(e) {
					if (e.target === modalEl) {
						closeAllModals();
					}
				});
			});

			document.addEventListener('keydown', function(e) {
				if (e.key === 'Escape') {
					closeAllModals();
				} else if (galleryModal && galleryModal.classList.contains('is-open')) {
					if (e.key === 'ArrowLeft') showSlide(currentIndex - 1);
					if (e.key === 'ArrowRight') showSlide(currentIndex + 1);
				}
			});
		});
		</script>

	<?php endwhile; ?>
</main><!-- #main -->

<?php
get_footer();