<?php
/**
 * The template for displaying single project items.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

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

$contact_phone = get_theme_mod( 'dnth_contact_phone', '+880 1686-195607' );
$contact_email = get_theme_mod( 'dnth_contact_email', 'nahiansylhet@gmail.com' );
$contact_wa    = get_theme_mod( 'dnth_contact_whatsapp', 'https://wa.me/8801686195607' );
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$post_id      = get_the_ID();
		$proj_desc    = (string) get_post_meta( $post_id, '_project_description', true );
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

		$video_embed = devnahian_resolve_project_video( $proj_video );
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
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="dnth-single-cover">
								<?php echo wp_kses_post( get_the_post_thumbnail( $post_id, 'large', array( 'loading' => 'eager' ) ) ); ?>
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