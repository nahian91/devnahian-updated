<?php
/**
 * The template for displaying single theme items.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_get_single_theme_palette' ) ) {
	/**
	 * Resolve a deterministic palette for single theme CSS fallback cover.
	 *
	 * @param string $seed_text Seed string.
	 * @return array{bg:string,accent:string,pill_bg:string,pill_border:string,pill_text:string}
	 */
	function devnahian_get_single_theme_palette( $seed_text ) {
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
		if ( false !== strpos( $lower, 'tailwind' ) || false !== strpos( $lower, 'css' ) || false !== strpos( $lower, 'elementor' ) ) {
			return $palettes['amber'];
		}
		if ( false !== strpos( $lower, 'block' ) || false !== strpos( $lower, 'react' ) || false !== strpos( $lower, 'fse' ) ) {
			return $palettes['indigo'];
		}

		$list = array_values( $palettes );
		$idx  = abs( (int) crc32( '' !== $lower ? $lower : 'devnahian-single-theme' ) ) % count( $list );
		return $list[ $idx ];
	}
}

if ( ! function_exists( 'devnahian_enqueue_single_theme_cover_styles' ) ) {
	/**
	 * Ensure single theme CSS fallback cover renders cleanly.
	 */
	function devnahian_enqueue_single_theme_cover_styles() {
		if ( is_admin() || ! is_singular( 'themes' ) ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-single-theme-cover';
		if ( 'devnahian-single-theme-cover' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			.dnth-single-theme-cover-frame {
				position: relative;
				width: 100%;
				min-height: 290px;
				padding: 28px 30px;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 18px;
				background: var(--dnth-thm-bg, linear-gradient(145deg, #071324 0%, #0c2d48 56%, #0f172a 100%));
				color: #f8fafc;
				overflow: hidden;
			}
			.dnth-single-theme-cover-frame::after {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				bottom: 0;
				height: 4px;
				background: var(--dnth-thm-accent, linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%));
			}
			.dnth-single-theme-cover-top {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
			}
			.dnth-single-theme-cover-dots {
				display: inline-flex;
				align-items: center;
				gap: 6px;
			}
			.dnth-single-theme-cover-dots span {
				width: 8px;
				height: 8px;
				border-radius: 999px;
			}
			.dnth-single-theme-cover-dots span:nth-child(1) { background: rgba(248, 113, 113, 0.88); }
			.dnth-single-theme-cover-dots span:nth-child(2) { background: rgba(251, 191, 36, 0.88); }
			.dnth-single-theme-cover-dots span:nth-child(3) { background: rgba(52, 211, 153, 0.88); }
			.dnth-single-theme-cover-pill {
				font-family: "JetBrains Mono", monospace;
				font-size: 11px;
				font-weight: 700;
				padding: 4px 11px;
				border-radius: 999px;
				background: var(--dnth-thm-pill-bg, rgba(56, 189, 248, 0.18));
				border: 1px solid var(--dnth-thm-pill-border, rgba(56, 189, 248, 0.45));
				color: var(--dnth-thm-pill-text, #7dd3fc);
			}
			.dnth-single-theme-cover-heading {
				position: relative;
				z-index: 1;
				margin: 0;
				font-size: clamp(24px, 3.2vw, 34px);
				font-weight: 800;
				line-height: 1.24;
				color: #f8fafc;
			}
			.dnth-single-theme-cover-foot {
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
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_single_theme_cover_styles', 34 );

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
		$cover_meta   = (string) get_post_meta( $post_id, '_theme_cover_title', true );
		$cover_title  = '' !== trim( $cover_meta ) ? trim( $cover_meta ) : get_the_title( $post_id );
		$theme_desc   = (string) get_post_meta( $post_id, '_theme_description', true );
		$theme_demo   = (string) get_post_meta( $post_id, '_theme_demo_url', true );
		$theme_dl     = (string) get_post_meta( $post_id, '_theme_download_url', true );
		$theme_ver    = (string) get_post_meta( $post_id, '_theme_version', true );
		$theme_wp_ver = (string) get_post_meta( $post_id, '_theme_wp_version', true );
		$theme_stack  = get_post_meta( $post_id, '_theme_tech_stack', true );
		$theme_feats  = get_post_meta( $post_id, '_theme_features', true );

		$stack_tags = array();
		if ( is_array( $theme_stack ) ) {
			foreach ( $theme_stack as $item ) {
				$trimmed = trim( (string) $item );
				if ( '' !== $trimmed ) {
					$stack_tags[] = $trimmed;
				}
			}
		}

		$clean_features = array();
		if ( is_array( $theme_feats ) ) {
			foreach ( $theme_feats as $feat ) {
				$trimmed = trim( (string) $feat );
				if ( '' !== $trimmed ) {
					$clean_features[] = $trimmed;
				}
			}
		}

		$badge_text  = ! empty( $stack_tags ) ? $stack_tags[0] : __( 'WordPress Theme', 'devnahian' );
		$palette     = devnahian_get_single_theme_palette( $badge_text . ' ' . $cover_title );
		$cover_style = sprintf(
			'--dnth-thm-bg:%1$s;--dnth-thm-accent:%2$s;--dnth-thm-pill-bg:%3$s;--dnth-thm-pill-border:%4$s;--dnth-thm-pill-text:%5$s;',
			$palette['bg'],
			$palette['accent'],
			$palette['pill_bg'],
			$palette['pill_border'],
			$palette['pill_text']
		);

		$prev_post = get_previous_post();
		$next_post = get_next_post();
		?>

		<section class="dnth-single-hero" aria-label="<?php esc_attr_e( 'Theme Header and Breadcrumb', 'devnahian' ); ?>">
			<div class="dnth-container dnth-single-hero-inner">
				<nav class="dnth-single-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
					</a>
					<span aria-hidden="true">/</span>
					<span><?php esc_html_e( 'Themes', 'devnahian' ); ?></span>
					<span aria-hidden="true">/</span>
					<span><?php the_title(); ?></span>
				</nav>

				<h1><?php the_title(); ?></h1>

				<?php if ( '' !== trim( $theme_desc ) ) : ?>
					<p class="dnth-single-lead"><?php echo esc_html( wp_trim_words( $theme_desc, 28, '...' ) ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== trim( $theme_demo ) || '' !== trim( $theme_dl ) ) : ?>
					<div class="dnth-single-hero-actions">
						<?php if ( '' !== trim( $theme_demo ) ) : ?>
							<a href="<?php echo esc_url( $theme_demo ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-primary">
								<?php esc_html_e( 'Live Demo', 'devnahian' ); ?> &nearr;
							</a>
						<?php endif; ?>
						<?php if ( '' !== trim( $theme_dl ) ) : ?>
							<a href="<?php echo esc_url( $theme_dl ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-outline">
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
						<div class="dnth-single-cover">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php echo wp_kses_post( get_the_post_thumbnail( $post_id, 'large', array( 'loading' => 'eager' ) ) ); ?>
							<?php else : ?>
								<div class="dnth-single-theme-cover-frame" style="<?php echo esc_attr( $cover_style ); ?>">
									<div class="dnth-single-theme-cover-top">
										<span class="dnth-single-theme-cover-dots" aria-hidden="true">
											<span></span><span></span><span></span>
										</span>
										<span class="dnth-single-theme-cover-pill"><?php echo esc_html( $badge_text ); ?></span>
									</div>
									<h2 class="dnth-single-theme-cover-heading"><?php echo esc_html( $cover_title ); ?></h2>
									<div class="dnth-single-theme-cover-foot">
										<span><?php esc_html_e( 'WordPress Theme Showcase', 'devnahian' ); ?></span>
										<span><?php echo esc_html( '' !== trim( $theme_ver ) ? $theme_ver : get_the_date( 'Y', $post_id ) ); ?></span>
									</div>
								</div>
							<?php endif; ?>
						</div>

						<?php if ( '' !== trim( $theme_desc ) || ! empty( $clean_features ) ) : ?>
							<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-single-article' ); ?>>
								<?php if ( '' !== trim( $theme_desc ) ) : ?>
									<h2><?php esc_html_e( 'About This Theme', 'devnahian' ); ?></h2>
									<p class="dnth-single-desc-text"><?php echo esc_html( $theme_desc ); ?></p>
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
							<nav class="dnth-post-nav" aria-label="<?php esc_attr_e( 'Theme Navigation', 'devnahian' ); ?>">
								<?php if ( $prev_post ) : ?>
									<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="dnth-post-nav-link">
										<span class="dnth-post-nav-dir">&larr; <?php esc_html_e( 'Previous Theme', 'devnahian' ); ?></span>
										<span class="dnth-post-nav-title"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
									</a>
								<?php else : ?>
									<span></span>
								<?php endif; ?>

								<?php if ( $next_post ) : ?>
									<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="dnth-post-nav-link is-next">
										<span class="dnth-post-nav-dir"><?php esc_html_e( 'Next Theme', 'devnahian' ); ?> &rarr;</span>
										<span class="dnth-post-nav-title"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
									</a>
								<?php endif; ?>
							</nav>
						<?php endif; ?>
					</div>

					<aside class="dnth-single-sidebar" aria-label="<?php esc_attr_e( 'Theme Details', 'devnahian' ); ?>">
						<div class="dnth-single-card">
							<h2 class="dnth-single-card-title"><?php esc_html_e( 'Theme Overview', 'devnahian' ); ?></h2>
							<ul class="dnth-spec-list">
								<?php if ( '' !== trim( $theme_ver ) ) : ?>
									<li class="dnth-spec-row">
										<span class="dnth-spec-label"><?php esc_html_e( 'Version / Status', 'devnahian' ); ?></span>
										<span class="dnth-spec-value"><?php echo esc_html( $theme_ver ); ?></span>
									</li>
								<?php endif; ?>

								<?php if ( '' !== trim( $theme_wp_ver ) ) : ?>
									<li class="dnth-spec-row">
										<span class="dnth-spec-label"><?php esc_html_e( 'Compatibility', 'devnahian' ); ?></span>
										<span class="dnth-spec-value"><?php echo esc_html( $theme_wp_ver ); ?></span>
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
							<h2 class="dnth-single-card-title"><?php esc_html_e( 'Need a Custom Theme?', 'devnahian' ); ?></h2>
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