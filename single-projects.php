<?php
/**
 * The template for displaying single project items.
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
					return array( 'type' => 'iframe', 'src' => 'https://www.youtube.com/embed/' . $vid );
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
					return array( 'type' => 'iframe', 'src' => 'https://www.youtube.com/embed/' . $vid );
				}
			} elseif ( false !== strpos( $host, 'vimeo.com' ) ) {
				$segments = explode( '/', $path );
				$vid      = preg_replace( '/[^0-9]/', '', (string) end( $segments ) );
				if ( '' !== $vid ) {
					return array( 'type' => 'iframe', 'src' => 'https://player.vimeo.com/video/' . $vid );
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
	 * @param string $seed_text Seed string (tech stack or project title/slug).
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
	 * Ensure single project SVG cover and CSS fallback thumbnail styles are always present.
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
			.dnth-single-svg-wrap {
				width: 100%;
				display: block;
				overflow: hidden;
				border-radius: inherit;
			}
			.dnth-single-svg-wrap svg {
				width: 100%;
				height: auto;
				display: block;
			}
			.dnth-single-cover-frame {
				position: relative;
				width: 100%;
				min-height: 300px;
				padding: 28px 30px;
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
		$post_id      = get_the_ID();
		$cover_meta   = (string) get_post_meta( $post_id, '_project_cover_title', true );
		$cover_title  = '' !== trim( $cover_meta ) ? trim( $cover_meta ) : get_the_title( $post_id );
		$proj_desc    = (string) get_post_meta( $post_id, '_project_description', true );
		$raw_svg      = (string) get_post_meta( $post_id, '_project_svg_code', true );
		$clean_svg    = devnahian_sanitize_project_svg( $raw_svg );
		$proj_live    = (string) get_post_meta( $post_id, '_project_live_url', true );
		$proj_dl      = (string) get_post_meta( $post_id, '_project_download_url', true );
		$proj_video   = (string) get_post_meta( $post_id, '_project_video_url', true );
		$proj_version = (string) get_post_meta( $post_id, '_project_version', true );
		$proj_stack   = get_post_meta( $post_id, '_project_tech_stack', true );
		$proj_feats   = get_post_meta( $post_id, '_project_features', true );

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

		$badge_text  = ! empty( $stack_tags ) ? $stack_tags[0] : __( 'Web Project', 'devnahian' );
		$palette     = devnahian_get_project_cover_palette( $badge_text . ' ' . $cover_title );
		$cover_style = sprintf(
			'--dnth-proj-bg:%1$s;--dnth-proj-accent:%2$s;--dnth-proj-pill-bg:%3$s;--dnth-proj-pill-border:%4$s;--dnth-proj-pill-text:%5$s;',
			$palette['bg'],
			$palette['accent'],
			$palette['pill_bg'],
			$palette['pill_border'],
			$palette['pill_text']
		);

		$video_embed = devnahian_resolve_project_video( $proj_video );
		$has_svg     = ( '' !== $clean_svg );
		$has_thumb   = has_post_thumbnail( $post_id );
		$archive_url = get_post_type_archive_link( get_post_type() );
		$archive_url = $archive_url ? $archive_url : home_url( '/projects/' );
		$prev_post   = get_previous_post();
		$next_post   = get_next_post();
		?>

		<section class="dnth-single-hero" aria-label="<?php esc_attr_e( 'Project Header and Breadcrumb', 'devnahian' ); ?>">
			<div class="dnth-container dnth-single-hero-inner">
				<nav class="dnth-single-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
					</a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( $archive_url ); ?>">
						<span><?php esc_html_e( 'Projects', 'devnahian' ); ?></span>
					</a>
					<span aria-hidden="true">/</span>
					<span><?php the_title(); ?></span>
				</nav>

				<h1><?php the_title(); ?></h1>

				<?php if ( '' !== trim( $proj_desc ) ) : ?>
					<p class="dnth-single-lead"><?php echo esc_html( wp_trim_words( $proj_desc, 28, '...' ) ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== trim( $proj_live ) || '' !== trim( $proj_dl ) ) : ?>
					<div class="dnth-single-hero-actions">
						<?php if ( '' !== trim( $proj_live ) ) : ?>
							<a href="<?php echo esc_url( $proj_live ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-primary">
								<?php esc_html_e( 'View Live Project', 'devnahian' ); ?> &nearr;
							</a>
						<?php endif; ?>
						<?php if ( '' !== trim( $proj_dl ) ) : ?>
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
						<?php if ( $has_svg || $has_thumb ) : ?>
							<div class="dnth-single-cover">
								<?php if ( $has_svg ) : ?>
									<div class="dnth-single-svg-wrap" role="img" aria-label="<?php echo esc_attr( $cover_title ); ?>">
										<?php echo $clean_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</div>
								<?php else : ?>
									<?php echo wp_kses_post( get_the_post_thumbnail( $post_id, 'large', array( 'loading' => 'eager' ) ) ); ?>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $video_embed['src'] ) : ?>
							<div class="dnth-single-video">
								<div class="dnth-video-frame">
									<?php if ( 'iframe' === $video_embed['type'] ) : ?>
										<iframe
											src="<?php echo esc_url( $video_embed['src'] ); ?>"
											title="<?php echo esc_attr( get_the_title() ); ?>"
											allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
											allowfullscreen
										></iframe>
									<?php elseif ( 'video' === $video_embed['type'] ) : ?>
										<video src="<?php echo esc_url( $video_embed['src'] ); ?>" controls preload="metadata"></video>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( ! $has_svg && ! $has_thumb && '' === $video_embed['src'] ) : ?>
							<div class="dnth-single-cover">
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
									<h2 class="dnth-single-cover-heading"><?php echo esc_html( $cover_title ); ?></h2>
									<div class="dnth-single-cover-foot">
										<span><?php esc_html_e( 'Case Study Showcase', 'devnahian' ); ?></span>
										<span><?php echo esc_html( '' !== trim( $proj_version ) ? $proj_version : get_the_date( 'Y', $post_id ) ); ?></span>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( '' !== trim( $proj_desc ) || ! empty( $clean_features ) ) : ?>
							<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-single-article' ); ?>>
								<?php if ( '' !== trim( $proj_desc ) ) : ?>
									<h2><?php esc_html_e( 'About This Project', 'devnahian' ); ?></h2>
									<p class="dnth-single-desc-text"><?php echo esc_html( $proj_desc ); ?></p>
								<?php endif; ?>

								<?php if ( ! empty( $clean_features ) ) : ?>
									<div class="dnth-single-features-block">
										<h3><?php esc_html_e( 'Key Features', 'devnahian' ); ?></h3>
										<ul class="dnth-single-features-list">
											<?php foreach ( $clean_features as $feature_item ) : ?>
												<li><?php echo esc_html( $feature_item ); ?></li>
											<?php endforeach; ?>
										</ul>
									</div>
								<?php endif; ?>
							</article>
						<?php endif; ?>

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

					<aside class="dnth-single-sidebar" aria-label="<?php esc_attr_e( 'Project Details', 'devnahian' ); ?>">
						<div class="dnth-single-card">
							<h2 class="dnth-single-card-title"><?php esc_html_e( 'Project Overview', 'devnahian' ); ?></h2>
							<ul class="dnth-spec-list">
								<?php if ( '' !== trim( $proj_version ) ) : ?>
									<li class="dnth-spec-row">
										<span class="dnth-spec-label"><?php esc_html_e( 'Version / Status', 'devnahian' ); ?></span>
										<span class="dnth-spec-value"><?php echo esc_html( $proj_version ); ?></span>
									</li>
								<?php endif; ?>

								<li class="dnth-spec-row">
									<span class="dnth-spec-label"><?php esc_html_e( 'Published', 'devnahian' ); ?></span>
									<span class="dnth-spec-value"><?php echo esc_html( get_the_date() ); ?></span>
								</li>
							</ul>

							<?php if ( ! empty( $stack_tags ) ) : ?>
								<div class="dnth-single-tags">
									<?php foreach ( $stack_tags as $tag_item ) : ?>
										<span class="dnth-single-tag"><?php echo esc_html( $tag_item ); ?></span>
									<?php endforeach; ?>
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

	<?php endwhile; ?>
</main><!-- #main -->

<?php
get_footer();