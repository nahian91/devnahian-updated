<?php
/**
 * The template for displaying single tutorial posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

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

while ( have_posts() ) :
	the_post();

	$dnth_post_id      = get_the_ID();
	$dnth_youtube_raw  = (string) get_post_meta( $dnth_post_id, '_tutorial_youtube_url', true );
	$dnth_embed_url    = function_exists( 'devnahian_get_youtube_embed_url' )
		? devnahian_get_youtube_embed_url( $dnth_youtube_raw )
		: devnahian_fallback_youtube_embed_url( $dnth_youtube_raw );
	$dnth_resource_url = (string) get_post_meta( $dnth_post_id, '_tutorial_resource_url', true );

	$dnth_tutorial_terms = get_the_terms( $dnth_post_id, 'tutorial_category' );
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
							<?php if ( '' === $dnth_embed_url && has_post_thumbnail( $dnth_post_id ) ) : ?>
								<div class="dnth-article-cover">
									<?php echo wp_kses_post( get_the_post_thumbnail( $dnth_post_id, 'large', array( 'loading' => 'lazy' ) ) ); ?>
								</div>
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