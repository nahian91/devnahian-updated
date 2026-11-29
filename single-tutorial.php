<?php
/**
 * The template for displaying single tutorial posts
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

	$dnth_msg_key   = 'dnth_tut_msg_' . $dnth_post_id . '_' . get_current_user_id();
	$dnth_flash_msg = get_transient( $dnth_msg_key );
	if ( false !== $dnth_flash_msg ) {
		delete_transient( $dnth_msg_key );
	}
	?>

	<main id="primary" class="site-main">

		<section class="breadcumb-area dnth-tutorial-breadcrumb" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/bg-footer.jpg' ); ?>');">
			<div class="container">
				<div class="row">
					<div class="col-md-12">
						<div class="post-single-content">
							<h4><?php the_title(); ?></h4>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- post-default -->
		<section class="section dnth-tutorial-section">
			<div class="container-fluid">
				<div class="row">
					<div class="col-lg-8 mb-20">
						<!-- Post-single -->
						<article id="post-<?php echo (int) $dnth_post_id; ?>" <?php post_class( 'post-single dnth-tutorial-article' ); ?>>

							<div class="dnth-tutorial-meta-bar">
								<div class="dnth-tutorial-badges">
									<?php
									if ( ! empty( $dnth_tutorial_terms ) && ! is_wp_error( $dnth_tutorial_terms ) ) :
										foreach ( $dnth_tutorial_terms as $dnth_term ) :
											$dnth_term_link = get_term_link( $dnth_term );
											if ( ! is_wp_error( $dnth_term_link ) ) :
												?>
												<a href="<?php echo esc_url( $dnth_term_link ); ?>" class="dnth-tutorial-badge">
													<?php echo esc_html( $dnth_term->name ); ?>
												</a>
												<?php
											endif;
										endforeach;
									endif;
									?>
								</div>

								<div class="dnth-tutorial-meta-stats">
									<time datetime="<?php echo esc_attr( get_the_date( 'c', $dnth_post_id ) ); ?>">
										<?php echo esc_html( get_the_date( '', $dnth_post_id ) ); ?>
									</time>
									<span>&bull;</span>
									<span>
										<?php
										/* translators: %d: estimated reading time in minutes */
										printf( esc_html__( '%d min read', 'devnahian' ), (int) $dnth_reading_time );
										?>
									</span>
								</div>
							</div>

							<?php if ( has_post_thumbnail( $dnth_post_id ) ) : ?>
								<div class="post-single-image dnth-post-single-image">
									<?php echo get_the_post_thumbnail( $dnth_post_id, 'large' ); ?>
								</div>
							<?php endif; ?>

							<div class="post-single-body dnth-post-single-body">
								<?php if ( '' !== $dnth_embed_url ) : ?>
									<div class="post-single-video dnth-post-single-video">
										<div class="dnth-tutorial-video-frame embed-responsive embed-responsive-16by9">
											<iframe
												class="embed-responsive-item"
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
									<div class="post-single-text dnth-post-single-text">
										<?php the_content(); ?>
									</div>
								<?php endif; ?>

								<?php if ( '' !== trim( $dnth_resource_url ) ) : ?>
									<div class="post-video-download dnth-tutorial-download-card">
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
											<button type="submit" name="dnth_tutorial_download_submit" value="1" class="dnth-tutorial-email-btn">
												<?php esc_html_e( 'Send Download Link', 'devnahian' ); ?>
											</button>
										</form>
									</div>
								<?php endif; ?>
							</div>
						</article><!-- / -->
					</div>

					<div class="col-lg-4">
						<div class="dnth-tutorial-sidebar-sticky">
							<?php get_sidebar(); ?>
						</div>
					</div>
				</div>
			</div>
		</section><!-- / -->

	</main><!-- #main -->

	<?php
endwhile;

get_footer();