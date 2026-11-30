<?php
/**
 * The template for displaying single tutorial posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_fallback_youtube_embed_url' ) ) {
	/**
	 * Fallback YouTube URL resolver in case helper isn't loaded.
	 *
	 * @param string $url Raw YouTube URL.
	 * @return string
	 */
	function devnahian_fallback_youtube_embed_url( $url ) {
		$url = trim( (string) $url );
		if ( '' === $url ) {
			return '';
		}

		if ( preg_match( '/^[A-Za-z0-9_-]{6,20}$/', $url ) ) {
			return 'https://www.youtube.com/embed/' . $url;
		}

		$parts = wp_parse_url( $url );
		if ( empty( $parts['host'] ) ) {
			return '';
		}

		$host     = strtolower( $parts['host'] );
		$path     = isset( $parts['path'] ) ? trim( $parts['path'], '/' ) : '';
		$video_id = '';

		if ( false !== strpos( $host, 'youtu.be' ) ) {
			$segments = explode( '/', $path );
			$video_id = isset( $segments[0] ) ? $segments[0] : '';
		} elseif ( false !== strpos( $host, 'youtube.com' ) ) {
			if ( ! empty( $parts['query'] ) ) {
				parse_str( $parts['query'], $query_vars );
				if ( ! empty( $query_vars['v'] ) ) {
					$video_id = (string) $query_vars['v'];
				}
			}
			if ( '' === $video_id && 0 === strpos( $path, 'embed/' ) ) {
				$video_id = substr( $path, strlen( 'embed/' ) );
			} elseif ( '' === $video_id && 0 === strpos( $path, 'shorts/' ) ) {
				$video_id = substr( $path, strlen( 'shorts/' ) );
			}
		}

		$video_id = preg_replace( '/[^A-Za-z0-9_-]/', '', $video_id );
		if ( '' === $video_id ) {
			return '';
		}

		return 'https://www.youtube.com/embed/' . $video_id;
	}
}

if ( ! function_exists( 'devnahian_get_single_tutorial_palette' ) ) {
	/**
	 * Resolve a deterministic palette for single tutorial CSS fallback covers.
	 *
	 * @param WP_Term|null $term Primary tutorial_category term.
	 * @return array{bg:string,accent:string,pill_bg:string,pill_border:string,pill_text:string}
	 */
	function devnahian_get_single_tutorial_palette( $term ) {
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

		$slug = ( $term && ! empty( $term->slug ) ) ? strtolower( (string) $term->slug ) : '';
		if ( false !== strpos( $slug, 'elementor' ) || false !== strpos( $slug, 'block' ) || false !== strpos( $slug, 'react' ) ) {
			return $palettes['indigo'];
		}
		if ( false !== strpos( $slug, 'woo' ) || false !== strpos( $slug, 'plugin' ) || false !== strpos( $slug, 'php' ) ) {
			return $palettes['emerald'];
		}
		if ( false !== strpos( $slug, 'css' ) || false !== strpos( $slug, 'js' ) || false !== strpos( $slug, 'html' ) ) {
			return $palettes['amber'];
		}

		$list = array_values( $palettes );
		$idx  = abs( (int) crc32( '' !== $slug ? $slug : 'devnahian-single-tutorial' ) ) % count( $list );
		return $list[ $idx ];
	}
}

if ( ! function_exists( 'devnahian_enqueue_single_tutorial_cover_styles' ) ) {
	/**
	 * Ensure single tutorial CSS fallback cover styles render cleanly.
	 */
	function devnahian_enqueue_single_tutorial_cover_styles() {
		if ( is_admin() || ! is_singular( 'tutorial' ) ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-single-tutorial-cover';
		if ( 'devnahian-single-tutorial-cover' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			.dnth-single-tut-cover-frame {
				position: relative;
				width: 100%;
				min-height: 280px;
				padding: 26px 28px;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 16px;
				background: var(--dnth-tut-bg, linear-gradient(145deg, #071324 0%, #0c2d48 56%, #0f172a 100%));
				color: #f8fafc;
				overflow: hidden;
			}
			.dnth-single-tut-cover-frame::after {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				bottom: 0;
				height: 4px;
				background: var(--dnth-tut-accent, linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%));
			}
			.dnth-single-tut-cover-top {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 10px;
			}
			.dnth-single-tut-cover-pill {
				font-family: "JetBrains Mono", monospace;
				font-size: 11px;
				font-weight: 700;
				padding: 4px 11px;
				border-radius: 999px;
				background: var(--dnth-tut-pill-bg, rgba(56, 189, 248, 0.18));
				border: 1px solid var(--dnth-tut-pill-border, rgba(56, 189, 248, 0.45));
				color: var(--dnth-tut-pill-text, #7dd3fc);
			}
			.dnth-single-tut-cover-heading {
				position: relative;
				z-index: 1;
				margin: 0;
				font-size: clamp(22px, 3vw, 32px);
				font-weight: 800;
				line-height: 1.25;
				color: #f8fafc;
			}
			.dnth-single-tut-cover-foot {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 12px;
				padding-top: 12px;
				border-top: 1px solid rgba(255, 255, 255, 0.14);
				font-family: "JetBrains Mono", monospace;
				font-size: 11.5px;
				color: #cbd5e1;
			}
		';

		wp_add_inline_style( $handle, $css );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_single_tutorial_cover_styles', 34 );

get_header();

while ( have_posts() ) :
	the_post();

	$dnth_post_id      = get_the_ID();
	$dnth_youtube_raw  = (string) get_post_meta( $dnth_post_id, '_tutorial_youtube_url', true );
	$dnth_embed_url    = function_exists( 'devnahian_get_youtube_embed_url' )
		? devnahian_get_youtube_embed_url( $dnth_youtube_raw )
		: devnahian_fallback_youtube_embed_url( $dnth_youtube_raw );
	$dnth_resource_url = (string) get_post_meta( $dnth_post_id, '_tutorial_resource_url', true );

	$dnth_tutorial_terms = get_the_terms( $dnth_post_id, 'tutorial_category' );
	$dnth_primary_term   = ( ! empty( $dnth_tutorial_terms ) && ! is_wp_error( $dnth_tutorial_terms ) ) ? $dnth_tutorial_terms[0] : null;
	$dnth_word_count     = str_word_count( wp_strip_all_tags( get_the_content() ) );
	$dnth_reading_time   = max( 1, (int) ceil( $dnth_word_count / 200 ) );
	$dnth_author_id      = (int) get_the_author_meta( 'ID' );

	$dnth_msg_key = function_exists( 'devnahian_get_tutorial_requester_key' )
		? devnahian_get_tutorial_requester_key( $dnth_post_id )
		: 'dnth_tut_msg_' . $dnth_post_id . '_' . get_current_user_id();

	$dnth_flash_msg = get_transient( $dnth_msg_key );
	if ( false !== $dnth_flash_msg ) {
		delete_transient( $dnth_msg_key );
	}

	$dnth_palette      = devnahian_get_single_tutorial_palette( $dnth_primary_term );
	$dnth_cat_pill     = ( $dnth_primary_term && ! empty( $dnth_primary_term->name ) ) ? $dnth_primary_term->name : __( 'Tutorial', 'devnahian' );
	$dnth_cover_style  = sprintf(
		'--dnth-tut-bg:%1$s;--dnth-tut-accent:%2$s;--dnth-tut-pill-bg:%3$s;--dnth-tut-pill-border:%4$s;--dnth-tut-pill-text:%5$s;',
		$dnth_palette['bg'],
		$dnth_palette['accent'],
		$dnth_palette['pill_bg'],
		$dnth_palette['pill_border'],
		$dnth_palette['pill_text']
	);
	?>

	<main id="primary" class="site-main">

		<section class="dnth-single-hero" aria-label="<?php esc_attr_e( 'Tutorial header and breadcrumb', 'devnahian' ); ?>">
			<div class="dnth-container dnth-single-hero-inner">
				<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
					</a>
					<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
					<span><?php esc_html_e( 'Tutorials', 'devnahian' ); ?></span>
					<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
					<span class="dnth-breadcrumb-current"><?php the_title(); ?></span>
				</nav>

				<?php if ( ! empty( $dnth_tutorial_terms ) && ! is_wp_error( $dnth_tutorial_terms ) ) : ?>
					<div class="dnth-single-cats">
						<?php
						foreach ( $dnth_tutorial_terms as $dnth_term ) {
							$dnth_term_link = get_term_link( $dnth_term );
							if ( ! is_wp_error( $dnth_term_link ) ) {
								echo '<a href="' . esc_url( $dnth_term_link ) . '">' . esc_html( $dnth_term->name ) . '</a>';
							}
						}
						?>
					</div>
				<?php endif; ?>

				<h1 class="dnth-single-title"><?php the_title(); ?></h1>

				<div class="dnth-single-meta">
					<span class="dnth-single-author">
						<?php echo wp_kses_post( get_avatar( $dnth_author_id, 56 ) ); ?>
						<a href="<?php echo esc_url( get_author_posts_url( $dnth_author_id ) ); ?>">
							<?php echo esc_html( get_the_author() ); ?>
						</a>
					</span>
					<span aria-hidden="true">&bull;</span>
					<time datetime="<?php echo esc_attr( get_the_date( 'c', $dnth_post_id ) ); ?>">
						<?php echo esc_html( get_the_date( '', $dnth_post_id ) ); ?>
					</time>
					<span aria-hidden="true">&bull;</span>
					<span>
						<?php
						printf(
							/* translators: %d: estimated reading time in minutes */
							esc_html( _n( 'Reading Time: %d min', 'Reading Time: %d mins', $dnth_reading_time, 'devnahian' ) ),
							(int) $dnth_reading_time
						);
						?>
					</span>
				</div>
			</div>
		</section>

		<section class="dnth-single-section">
			<div class="dnth-container">
				<div class="dnth-single-layout">
					<div>
						<article id="post-<?php echo (int) $dnth_post_id; ?>" <?php post_class( 'dnth-article-card' ); ?>>
							<?php if ( '' === $dnth_embed_url ) : ?>
								<?php if ( has_post_thumbnail( $dnth_post_id ) ) : ?>
									<div class="dnth-article-cover">
										<?php echo wp_kses_post( get_the_post_thumbnail( $dnth_post_id, 'large', array( 'loading' => 'lazy' ) ) ); ?>
									</div>
								<?php else : ?>
									<div class="dnth-single-tut-cover-frame" style="<?php echo esc_attr( $dnth_cover_style ); ?>">
										<div class="dnth-single-tut-cover-top">
											<span class="dnth-single-tut-cover-pill"><?php echo esc_html( $dnth_cat_pill ); ?></span>
										</div>
										<h2 class="dnth-single-tut-cover-heading"><?php the_title(); ?></h2>
										<div class="dnth-single-tut-cover-foot">
											<span><?php echo esc_html( get_the_author() ); ?></span>
											<span>
												<?php
												/* translators: %d: estimated reading time in minutes */
												printf( esc_html( _n( '%d min read', '%d mins read', $dnth_reading_time, 'devnahian' ) ), (int) $dnth_reading_time );
												?>
											</span>
										</div>
									</div>
								<?php endif; ?>
							<?php endif; ?>

							<div class="dnth-article-body">
								<?php if ( '' !== $dnth_embed_url ) : ?>
									<div class="dnth-tutorial-video-wrap">
										<div class="dnth-tutorial-video-frame">
											<iframe
												src="<?php echo esc_url( $dnth_embed_url ); ?>"
												title="<?php the_title_attribute(); ?>"
												allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
												loading="lazy"
												allowfullscreen
											></iframe>
										</div>
									</div>
								<?php endif; ?>

								<?php if ( '' !== trim( get_the_content() ) ) : ?>
									<?php the_content(); ?>
								<?php endif; ?>

								<?php if ( '' !== trim( $dnth_resource_url ) ) : ?>
									<div class="dnth-tutorial-download-card">
										<h4 class="dnth-tutorial-download-title"><?php esc_html_e( 'Download Tutorial Resource', 'devnahian' ); ?></h4>
										<p class="dnth-tutorial-download-desc">
											<?php esc_html_e( 'Enter your email address to receive a one-time download link (valid for 24 hours).', 'devnahian' ); ?>
										</p>

										<?php if ( is_array( $dnth_flash_msg ) && ! empty( $dnth_flash_msg['text'] ) ) : ?>
											<?php $dnth_flash_class = ( isset( $dnth_flash_msg['type'] ) && 'success' === $dnth_flash_msg['type'] ) ? 'is-success' : 'is-error'; ?>
											<p class="dnth-tutorial-flash <?php echo esc_attr( $dnth_flash_class ); ?>">
												<?php echo esc_html( $dnth_flash_msg['text'] ); ?>
											</p>
										<?php endif; ?>

										<form method="post" action="<?php echo esc_url( get_permalink( $dnth_post_id ) ); ?>" class="dnth-tutorial-email-form">
											<?php wp_nonce_field( 'dnth_tutorial_dl_' . $dnth_post_id, 'dnth_tutorial_dl_nonce' ); ?>
											<input type="hidden" name="dnth_tutorial_post_id" value="<?php echo (int) $dnth_post_id; ?>" />
											<input
												type="email"
												name="dnth_subscriber_email"
												required
												placeholder="<?php esc_attr_e( 'Enter your email address', 'devnahian' ); ?>"
												class="dnth-tutorial-email-input"
											/>
											<button type="submit" name="dnth_tutorial_download_submit" value="1" class="dnth-btn dnth-btn-primary">
												<?php esc_html_e( 'Send Download Link', 'devnahian' ); ?>
											</button>
										</form>
									</div>
								<?php endif; ?>
							</div>
						</article>
					</div>

					<aside class="dnth-sidebar" aria-label="<?php esc_attr_e( 'Tutorial Sidebar', 'devnahian' ); ?>">
						<?php get_sidebar(); ?>
					</aside>
				</div>
			</div>
		</section>

	</main><!-- #main -->

	<?php
endwhile;

get_footer();