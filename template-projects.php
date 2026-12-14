<?php
/**
 * Template Name: Template Projects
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

if ( ! function_exists( 'devnahian_enqueue_projects_cover_styles' ) ) {
	/**
	 * Enqueue styles for category filter tabs, SVG animations, and clean project cards.
	 */
	function devnahian_enqueue_projects_cover_styles() {
		if ( is_admin() ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-projects-covers';
		if ( 'devnahian-projects-covers' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			/* Category Filter Tabs */
			.dnth-project-tabs {
				display: flex;
				align-items: center;
				justify-content: center;
				flex-wrap: wrap;
				gap: 10px;
				margin-bottom: 36px;
			}
			.dnth-project-tab-btn {
				display: inline-flex;
				align-items: center;
				gap: 7px;
				padding: 10px 20px;
				border-radius: 999px;
				font-size: 14px;
				font-weight: 700;
				line-height: 1;
				color: #334155;
				background: #ffffff;
				border: 1.5px solid #e2e8f0;
				cursor: pointer;
				transition: all 0.2s ease;
			}
			.dnth-project-tab-btn:hover {
				border-color: #0284c7;
				color: #0284c7;
				transform: translateY(-1px);
			}
			.dnth-project-tab-btn.is-active {
				background: #0f172a;
				border-color: #0f172a;
				color: #ffffff;
				box-shadow: 0 6px 16px rgba(15, 23, 42, 0.14);
			}
			.dnth-project-tab-count {
				font-size: 11.5px;
				font-weight: 700;
				padding: 2px 7px;
				border-radius: 999px;
				background: #f1f5f9;
				color: #475569;
			}
			.dnth-project-tab-btn.is-active .dnth-project-tab-count {
				background: rgba(255, 255, 255, 0.16);
				color: #e2e8f0;
			}

			/* Project Card Structure: Thumbnail -> Badge -> Heading -> Short Desc -> Button */
			.dnth-projects-section .dnth-project-card {
				display: flex;
				flex-direction: column;
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-radius: 16px;
				overflow: hidden;
				transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
			}
			.dnth-projects-section .dnth-project-card:hover {
				transform: translateY(-4px);
				border-color: #93c5fd;
				box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
			}
			.dnth-projects-section .dnth-project-card.is-hidden {
				display: none;
			}
			.dnth-projects-section .dnth-project-cover {
				aspect-ratio: 3 / 2;
				min-height: 215px;
				overflow: hidden;
				background: #090d16;
			}
			.dnth-projects-section .dnth-project-cover a {
				display: block;
				width: 100%;
				height: 100%;
			}
			.dnth-project-svg-wrap {
				width: 100%;
				height: 100%;
				display: block;
				overflow: hidden;
			}
			.dnth-project-svg-wrap svg {
				width: 100%;
				height: 100%;
				display: block;
			}
			.dnth-project-cover-frame {
				position: relative;
				width: 100%;
				height: 100%;
				min-height: 215px;
				padding: 18px 20px;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 12px;
				background: var(--dnth-proj-bg, linear-gradient(145deg, #090e1a 0%, #111827 55%, #1e293b 100%));
				color: #f8fafc;
				overflow: hidden;
			}
			.dnth-project-cover-frame::before {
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
			.dnth-project-cover-frame::after {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				bottom: 0;
				height: 3.5px;
				background: var(--dnth-proj-accent, linear-gradient(90deg, #38bdf8 0%, #818cf8 55%, #34d399 100%));
				pointer-events: none;
			}
			.dnth-project-cover-top {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 8px;
			}
			.dnth-project-cover-dots {
				display: inline-flex;
				align-items: center;
				gap: 5px;
			}
			.dnth-project-cover-dots span {
				width: 7px;
				height: 7px;
				border-radius: 999px;
			}
			.dnth-project-cover-dots span:nth-child(1) { background: rgba(248, 113, 113, 0.85); }
			.dnth-project-cover-dots span:nth-child(2) { background: rgba(251, 191, 36, 0.85); }
			.dnth-project-cover-dots span:nth-child(3) { background: rgba(52, 211, 153, 0.85); }
			.dnth-project-cover-pill {
				font-family: "JetBrains Mono", monospace;
				font-size: 10.5px;
				font-weight: 700;
				letter-spacing: 0.4px;
				padding: 3px 9px;
				border-radius: 999px;
				background: var(--dnth-proj-pill-bg, rgba(56, 189, 248, 0.16));
				border: 1px solid var(--dnth-proj-pill-border, rgba(56, 189, 248, 0.35));
				color: var(--dnth-proj-pill-text, #7dd3fc);
				white-space: nowrap;
				max-width: 170px;
				overflow: hidden;
				text-overflow: ellipsis;
			}
			.dnth-project-cover-heading {
				position: relative;
				z-index: 1;
				display: block;
				margin: 0;
				font-size: 19.5px;
				font-weight: 800;
				line-height: 1.28;
				letter-spacing: -0.45px;
				color: #f8fafc;
				display: -webkit-box;
				-webkit-line-clamp: 3;
				-webkit-box-orient: vertical;
				overflow: hidden;
			}
			.dnth-project-cover-foot {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 10px;
				padding-top: 10px;
				border-top: 1px solid rgba(255, 255, 255, 0.14);
				font-family: "JetBrains Mono", monospace;
				font-size: 11px;
				color: #cbd5e1;
			}
			.dnth-projects-section .dnth-project-body {
				flex: 1;
				display: flex;
				flex-direction: column;
				padding: 22px 24px 24px;
			}
			.dnth-project-badge-row {
				margin-bottom: 12px;
			}
			.dnth-project-badge {
				display: inline-flex;
				align-items: center;
				padding: 4px 12px;
				border-radius: 999px;
				font-size: 12px;
				font-weight: 700;
				letter-spacing: 0.3px;
				background: #e0f2fe;
				color: #0369a1;
				border: 1px solid #bae6fd;
			}
			.dnth-projects-section .dnth-project-title {
				margin: 0 0 10px;
				font-size: 20px;
				font-weight: 800;
				line-height: 1.32;
				color: #0f172a;
			}
			.dnth-projects-section .dnth-project-title a {
				color: inherit;
				text-decoration: none;
			}
			.dnth-projects-section .dnth-project-title a:hover {
				color: #0284c7;
			}
			.dnth-projects-section .dnth-project-excerpt {
				margin: 0 0 20px;
				font-size: 14.5px;
				line-height: 1.6;
				color: #475569;
			}
			.dnth-projects-section .dnth-project-foot {
				margin-top: auto;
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
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_projects_cover_styles', 30 );

get_header();

$current_projects_id = (int) get_queried_object_id();
$projects_page_title = get_the_title( $current_projects_id ) ?: __( 'Projects', 'devnahian' );
$projects_page_url   = get_permalink( $current_projects_id );
if ( ! is_string( $projects_page_url ) || '' === $projects_page_url ) {
	$projects_page_url = home_url( '/projects/' );
}
?>

<main id="primary" class="site-main">

	<section class="dnth-projects-hero" aria-labelledby="dnth-projects-page-title">
		<div class="dnth-container dnth-projects-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current" aria-current="page"><?php esc_html_e( 'Projects', 'devnahian' ); ?></span>
			</nav>
			<h1 id="dnth-projects-page-title"><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'A showcase of custom WordPress themes, plugins, WooCommerce stores, and client web applications.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-projects-section" aria-label="<?php esc_attr_e( 'Projects Portfolio', 'devnahian' ); ?>">
		<div class="dnth-container">
			<?php
			$categories = get_terms(
				array(
					'taxonomy'   => 'project_category',
					'hide_empty' => true,
				)
			);

			$args = array(
				'post_type'           => 'projects',
				'post_status'         => 'publish',
				'posts_per_page'      => 50,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
			);

			$projects_query    = new WP_Query( $args );
			$schema_item_list  = array();

			if ( $projects_query->have_posts() ) :
				$total_found = (int) $projects_query->post_count;
				?>
				<?php if ( ! is_wp_error( $categories ) && ! empty( $categories ) ) : ?>
					<div class="dnth-project-tabs" role="group" aria-label="<?php esc_attr_e( 'Filter projects by category', 'devnahian' ); ?>">
						<button type="button" class="dnth-project-tab-btn is-active" data-filter="all" aria-pressed="true">
							<span><?php esc_html_e( 'All Projects', 'devnahian' ); ?></span>
							<span class="dnth-project-tab-count"><?php echo esc_html( number_format_i18n( $total_found ) ); ?></span>
						</button>
						<?php foreach ( $categories as $cat_term ) : ?>
							<button
								type="button"
								class="dnth-project-tab-btn"
								data-filter="<?php echo esc_attr( $cat_term->slug ); ?>"
								aria-pressed="false"
							>
								<span><?php echo esc_html( $cat_term->name ); ?></span>
								<span class="dnth-project-tab-count"><?php echo esc_html( number_format_i18n( (int) $cat_term->count ) ); ?></span>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="dnth-projects-grid" id="dnth-projects-grid">
					<?php
					$position_idx = 0;
					while ( $projects_query->have_posts() ) :
						$projects_query->the_post();
						$position_idx++;
						$project_id    = get_the_ID();
						$project_title = get_the_title( $project_id );
						$details_url   = get_permalink( $project_id );

						// Resolve categories for tab filtering.
						$post_terms = get_the_terms( $project_id, 'project_category' );
						$term_slugs = array();
						$first_cat  = '';
						if ( ! is_wp_error( $post_terms ) && ! empty( $post_terms ) ) {
							foreach ( $post_terms as $term_item ) {
								$term_slugs[] = $term_item->slug;
								if ( '' === $first_cat ) {
									$first_cat = $term_item->name;
								}
							}
						}
						$cats_attr = implode( ' ', $term_slugs );

						// Badge: custom _project_badge -> primary category -> fallback label.
						$custom_badge = trim( (string) get_post_meta( $project_id, '_project_badge', true ) );
						$badge_label  = '' !== $custom_badge ? $custom_badge : ( '' !== $first_cat ? $first_cat : __( 'Web Project', 'devnahian' ) );

						// Short Description with fallback to Long / Legacy Description.
						$short_desc = trim( (string) get_post_meta( $project_id, '_project_short_description', true ) );
						if ( '' === $short_desc ) {
							$short_desc = trim( (string) get_post_meta( $project_id, '_project_long_description', true ) );
						}
						if ( '' === $short_desc ) {
							$short_desc = trim( (string) get_post_meta( $project_id, '_project_description', true ) );
						}

						$schema_item_list[] = array(
							'@type'    => 'ListItem',
							'position' => $position_idx,
							'item'     => array(
								'@type'       => 'CreativeWork',
								'name'        => wp_strip_all_tags( $project_title ),
								'description' => wp_strip_all_tags( '' !== $short_desc ? $short_desc : get_the_excerpt( $project_id ) ),
								'url'         => $details_url,
								'creator'     => array(
									'@type' => 'Person',
									'name'  => 'Abdullah Nahian',
									'url'   => home_url( '/' ),
								),
							),
						);

						$raw_svg   = (string) get_post_meta( $project_id, '_project_svg_code', true );
						$clean_svg = devnahian_sanitize_project_svg( $raw_svg );
						$version   = trim( (string) get_post_meta( $project_id, '_project_version', true ) );

						$palette     = devnahian_get_project_cover_palette( $badge_label . ' ' . $project_title );
						$cover_style = sprintf(
							'--dnth-proj-bg:%1$s;--dnth-proj-accent:%2$s;--dnth-proj-pill-bg:%3$s;--dnth-proj-pill-border:%4$s;--dnth-proj-pill-text:%5$s;',
							$palette['bg'],
							$palette['accent'],
							$palette['pill_bg'],
							$palette['pill_border'],
							$palette['pill_text']
						);
						?>
						<article
							id="post-<?php echo (int) $project_id; ?>"
							<?php post_class( 'dnth-project-card' ); ?>
							data-categories="<?php echo esc_attr( $cats_attr ); ?>"
						>
							<!-- 1. Thumbnail -->
							<div class="dnth-project-cover">
								<a href="<?php echo esc_url( $details_url ); ?>" aria-label="<?php echo esc_attr( $project_title ); ?>">
									<?php if ( '' !== $clean_svg ) : ?>
										<div class="dnth-project-svg-wrap" role="img" aria-label="<?php echo esc_attr( $project_title ); ?>">
											<?php echo $clean_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</div>
									<?php elseif ( has_post_thumbnail( $project_id ) ) : ?>
										<?php
										echo wp_kses_post(
											get_the_post_thumbnail(
												$project_id,
												'medium_large',
												array(
													'loading'  => 'lazy',
													'decoding' => 'async',
													'alt'      => $project_title,
												)
											)
										);
										?>
									<?php else : ?>
										<div
											class="dnth-project-cover-frame"
											style="<?php echo esc_attr( $cover_style ); ?>"
										>
											<div class="dnth-project-cover-top">
												<span class="dnth-project-cover-dots" aria-hidden="true">
													<span></span><span></span><span></span>
												</span>
												<span class="dnth-project-cover-pill"><?php echo esc_html( $badge_label ); ?></span>
											</div>
											<span class="dnth-project-cover-heading"><?php echo esc_html( $project_title ); ?></span>
											<div class="dnth-project-cover-foot">
												<span><?php esc_html_e( 'Case Study', 'devnahian' ); ?></span>
												<span><?php echo esc_html( '' !== $version ? $version : get_the_date( 'Y', $project_id ) ); ?></span>
											</div>
										</div>
									<?php endif; ?>
								</a>
							</div>

							<div class="dnth-project-body">
								<!-- 2. Badge -->
								<div class="dnth-project-badge-row">
									<span class="dnth-project-badge"><?php echo esc_html( $badge_label ); ?></span>
								</div>

								<!-- 3. Heading -->
								<h2 class="dnth-project-title">
									<a href="<?php echo esc_url( $details_url ); ?>">
										<?php echo esc_html( $project_title ); ?>
									</a>
								</h2>

								<!-- 4. Short Description -->
								<?php if ( '' !== $short_desc ) : ?>
									<p class="dnth-project-excerpt"><?php echo esc_html( wp_trim_words( $short_desc, 22, '...' ) ); ?></p>
								<?php endif; ?>

								<!-- 5. Button -->
								<div class="dnth-project-foot">
									<a href="<?php echo esc_url( $details_url ); ?>" class="dnth-project-details-btn">
										<span><?php esc_html_e( 'Project Details', 'devnahian' ); ?></span>
										<span aria-hidden="true">&rarr;</span>
									</a>
								</div>
							</div>
						</article>
						<?php
					endwhile;
					?>
				</div>

				<script>
				document.addEventListener('DOMContentLoaded', function() {
					const tabs = document.querySelectorAll('.dnth-project-tab-btn');
					const cards = document.querySelectorAll('#dnth-projects-grid .dnth-project-card');
					if (!tabs.length || !cards.length) return;

					function applyCategoryFilter(filter) {
						let matchedAny = false;
						tabs.forEach(function(btn) {
							const isTarget = (btn.getAttribute('data-filter') === filter);
							btn.classList.toggle('is-active', isTarget);
							btn.setAttribute('aria-pressed', isTarget ? 'true' : 'false');
							if (isTarget) matchedAny = true;
						});

						if (!matchedAny) {
							filter = 'all';
							tabs[0].classList.add('is-active');
							tabs[0].setAttribute('aria-pressed', 'true');
						}

						cards.forEach(function(card) {
							if ('all' === filter) {
								card.classList.remove('is-hidden');
								return;
							}
							const rawCats = card.getAttribute('data-categories') || '';
							const catList = rawCats.split(/\s+/).filter(Boolean);
							if (catList.includes(filter)) {
								card.classList.remove('is-hidden');
							} else {
								card.classList.add('is-hidden');
							}
						});
					}

					tabs.forEach(function(tab) {
						tab.addEventListener('click', function() {
							applyCategoryFilter(tab.getAttribute('data-filter'));
						});
					});

					try {
						const urlParams = new URLSearchParams(window.location.search);
						const initialCat = (urlParams.get('project_cat') || '').trim();
						if (initialCat) {
							applyCategoryFilter(initialCat);
						}
					} catch (e) {}
				});
				</script>
				<?php
			else :
				get_template_part( 'template-parts/content', 'none' );
			endif;
			wp_reset_postdata();

			$projects_schema = array(
				'@context' => 'https://schema.org',
				'@graph'   => array(
					array(
						'@type'       => 'CollectionPage',
						'@id'         => $projects_page_url . '#webpage',
						'name'        => wp_strip_all_tags( $projects_page_title ),
						'url'         => $projects_page_url,
						'description' => __( 'Portfolio of custom WordPress themes, plugins, WooCommerce stores, and web applications built by Abdullah Nahian.', 'devnahian' ),
						'inLanguage'  => get_bloginfo( 'language' ),
					),
					array(
						'@type'           => 'BreadcrumbList',
						'@id'             => $projects_page_url . '#breadcrumb',
						'itemListElement' => array(
							array(
								'@type'    => 'ListItem',
								'position' => 1,
								'name'     => __( 'Home', 'devnahian' ),
								'item'     => home_url( '/' ),
							),
							array(
								'@type'    => 'ListItem',
								'position' => 2,
								'name'     => wp_strip_all_tags( $projects_page_title ),
								'item'     => $projects_page_url,
							),
						),
					),
				),
			);

			if ( ! empty( $schema_item_list ) ) {
				$projects_schema['@graph'][] = array(
					'@type'           => 'ItemList',
					'@id'             => $projects_page_url . '#itemlist',
					'numberOfItems'   => count( $schema_item_list ),
					'itemListElement' => $schema_item_list,
				);
			}
			?>
		</div>
	</section>

	<script type="application/ld+json"><?php echo wp_json_encode( $projects_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

</main><!-- #main -->

<?php
get_footer();