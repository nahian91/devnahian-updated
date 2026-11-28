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

while ( have_posts() ) :
	the_post();

	$dnth_has_acf                     = function_exists( 'get_field' );
	$dnth_raw_video_id                = $dnth_has_acf ? get_field( 'tutorial_video_id' ) : '';
	$dnth_tutorial_important_links    = $dnth_has_acf ? get_field( 'tutorial_important_links' ) : array();
	$dnth_select_download             = $dnth_has_acf ? get_field( 'select_download' ) : '';
	$dnth_tutorial_download_shortcode = $dnth_has_acf ? get_field( 'tutorial_download_shortcode' ) : '';
	$dnth_tutorial_download_paid_url  = $dnth_has_acf ? get_field( 'tutorial_download_paid_url' ) : '';
	$dnth_tutorial_download_paid_text = $dnth_has_acf ? get_field( 'tutorial_download_paid_text' ) : '';

	$dnth_tutorial_video_id = is_string( $dnth_raw_video_id ) ? trim( $dnth_raw_video_id ) : '';

	$dnth_download_type = is_array( $dnth_select_download ) && isset( $dnth_select_download['value'] )
		? $dnth_select_download['value']
		: $dnth_select_download;

	$dnth_tutorial_terms = get_the_terms( get_the_ID(), 'tutorial_category' );
	$dnth_word_count     = str_word_count( wp_strip_all_tags( get_the_content() ) );
	$dnth_reading_time   = max( 1, (int) ceil( $dnth_word_count / 200 ) );
	?>

	<style>
		.dnth-tutorial-breadcrumb {
			position: relative;
			background-size: cover;
			background-position: center;
			padding: 64px 0;
			color: #ffffff;
		}
		.dnth-tutorial-breadcrumb::before {
			content: "";
			position: absolute;
			inset: 0;
			background: linear-gradient(135deg, rgba(15, 23, 42, 0.86), rgba(30, 41, 59, 0.72));
		}
		.dnth-tutorial-breadcrumb .container {
			position: relative;
			z-index: 1;
		}
		.dnth-tutorial-breadcrumb h1,
		.dnth-tutorial-breadcrumb h4 {
			margin: 0;
			color: #ffffff;
			font-weight: 700;
			line-height: 1.25;
		}
		.dnth-tutorial-section {
			padding: 48px 0 64px;
			background-color: #f8fafc;
		}
		.dnth-tutorial-article {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 14px;
			overflow: hidden;
			box-shadow: 0 10px 25px -15px rgba(15, 23, 42, 0.18);
		}
		.dnth-tutorial-meta-bar {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding: 18px 28px;
			border-bottom: 1px solid #e2e8f0;
			background-color: #f8fafc;
			font-size: 0.875rem;
			color: #475569;
		}
		.dnth-tutorial-badges {
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
		}
		.dnth-tutorial-badge {
			display: inline-block;
			padding: 4px 12px;
			border-radius: 999px;
			background-color: #eff6ff;
			color: #1d4ed8;
			font-weight: 600;
			font-size: 0.75rem;
			text-decoration: none;
			transition: background-color 0.2s ease, color 0.2s ease;
		}
		.dnth-tutorial-badge:hover {
			background-color: #1d4ed8;
			color: #ffffff;
		}
		.dnth-tutorial-meta-stats {
			display: flex;
			align-items: center;
			gap: 14px;
		}
		.dnth-post-single-image img {
			width: 100%;
			height: auto;
			display: block;
			max-height: 460px;
			object-fit: cover;
		}
		.dnth-post-single-body {
			padding: 28px;
		}
		.dnth-post-single-video {
			margin-bottom: 28px;
		}
		.dnth-tutorial-video-frame {
			position: relative;
			width: 100%;
			padding-bottom: 56.25%;
			border-radius: 12px;
			overflow: hidden;
			background: #0f172a;
			box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
		}
		.dnth-tutorial-video-frame iframe {
			position: absolute;
			inset: 0;
			width: 100%;
			height: 100%;
			border: 0;
		}
		.dnth-post-single-text {
			color: #1e293b;
			line-height: 1.75;
			margin-bottom: 32px;
		}
		.dnth-post-single-text > :last-child {
			margin-bottom: 0;
		}
		.dnth-tutorial-resources-box {
			margin-top: 28px;
			padding: 22px 24px;
			border-radius: 12px;
			background-color: #f8fafc;
			border: 1px solid #e2e8f0;
		}
		.dnth-tutorial-resources-box h4 {
			margin: 0 0 14px;
			font-size: 1.05rem;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-tutorial-links-list {
			display: flex;
			flex-wrap: wrap;
			gap: 10px;
		}
		.dnth-tutorial-link-pill {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 9px 14px;
			border-radius: 8px;
			background-color: #ffffff;
			border: 1px solid #cbd5e1;
			color: #0f172a;
			font-size: 0.9rem;
			font-weight: 500;
			text-decoration: none;
			transition: border-color 0.2s ease, transform 0.2s ease, color 0.2s ease;
		}
		.dnth-tutorial-link-pill:hover {
			border-color: #2563eb;
			color: #2563eb;
			transform: translateY(-1px);
		}
		.dnth-tutorial-download-card {
			margin-top: 28px;
			padding: 24px;
			border-radius: 12px;
			background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
			border: 1px solid #bfdbfe;
		}
		.dnth-tutorial-download-title {
			margin: 0 0 12px;
			font-size: 1.05rem;
			font-weight: 700;
			color: #0f172a;
		}
		.dnth-post-video-download-btn a {
			display: inline-block;
			padding: 12px 22px;
			border-radius: 8px;
			background-color: #2563eb;
			color: #ffffff;
			font-weight: 600;
			text-decoration: none;
			transition: background-color 0.2s ease, transform 0.2s ease;
		}
		.dnth-post-video-download-btn a:hover {
			background-color: #1d4ed8;
			transform: translateY(-1px);
		}
		.dnth-tutorial-empty-note {
			margin: 0;
			color: #64748b;
			font-size: 0.925rem;
		}
		@media (min-width: 992px) {
			.dnth-tutorial-sidebar-sticky {
				position: sticky;
				top: 24px;
			}
		}
		@media (max-width: 575.98px) {
			.dnth-tutorial-breadcrumb {
				padding: 44px 0;
			}
			.dnth-tutorial-meta-bar,
			.dnth-post-single-body {
				padding: 20px;
			}
		}
	</style>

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
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-single dnth-tutorial-article' ); ?>>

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
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
										<?php echo esc_html( get_the_date() ); ?>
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

							<?php if ( has_post_thumbnail() ) : ?>
								<div class="post-single-image dnth-post-single-image">
									<?php the_post_thumbnail( 'large' ); ?>
								</div>
							<?php endif; ?>

							<div class="post-single-body dnth-post-single-body">
								<?php if ( '' !== $dnth_tutorial_video_id ) : ?>
									<div class="post-single-video dnth-post-single-video">
										<div class="dnth-tutorial-video-frame embed-responsive embed-responsive-16by9">
											<iframe class="embed-responsive-item" src="<?php echo esc_url( 'https://www.youtube.com/embed/' . rawurlencode( $dnth_tutorial_video_id ) ); ?>" title="<?php the_title_attribute(); ?>" loading="lazy" allowfullscreen></iframe>
										</div>
									</div>
								<?php endif; ?>

								<?php if ( '' !== trim( get_the_content() ) ) : ?>
									<div class="post-single-text dnth-post-single-text">
										<?php the_content(); ?>
									</div>
								<?php endif; ?>

								<div class="post-video-links dnth-tutorial-resources-box">
									<h4><?php esc_html_e( 'Important Links', 'devnahian' ); ?></h4>
									<?php
									if ( ! empty( $dnth_tutorial_important_links ) && is_array( $dnth_tutorial_important_links ) ) :
										?>
										<div class="dnth-tutorial-links-list">
											<?php
											foreach ( $dnth_tutorial_important_links as $dnth_important_link ) :
												$dnth_important_link_url   = isset( $dnth_important_link['important_link_url'] ) ? trim( (string) $dnth_important_link['important_link_url'] ) : '';
												$dnth_important_link_title = isset( $dnth_important_link['important_link_title'] ) ? trim( (string) $dnth_important_link['important_link_title'] ) : '';
												if ( '' !== $dnth_important_link_url && '' !== $dnth_important_link_title ) :
													?>
													<a href="<?php echo esc_url( $dnth_important_link_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-tutorial-link-pill">
														<span><?php echo esc_html( $dnth_important_link_title ); ?></span>
														<span aria-hidden="true">&#8599;</span>
													</a>
													<?php
												endif;
											endforeach;
											?>
										</div>
										<?php
									else :
										?>
										<p class="dnth-tutorial-empty-note"><?php esc_html_e( 'No important links found.', 'devnahian' ); ?></p>
									<?php endif; ?>
								</div>

								<?php if ( 'download_shortcode' === $dnth_download_type ) : ?>
									<?php if ( is_string( $dnth_tutorial_download_shortcode ) && '' !== trim( $dnth_tutorial_download_shortcode ) ) : ?>
										<div class="post-video-download dnth-tutorial-download-card">
											<h4 class="dnth-tutorial-download-title"><?php esc_html_e( 'Download & Resources', 'devnahian' ); ?></h4>
											<?php echo do_shortcode( $dnth_tutorial_download_shortcode ); ?>
										</div>
									<?php endif; ?>
								<?php else : ?>
									<?php
									$dnth_paid_url  = is_string( $dnth_tutorial_download_paid_url ) ? trim( $dnth_tutorial_download_paid_url ) : '';
									$dnth_paid_text = is_string( $dnth_tutorial_download_paid_text ) ? trim( $dnth_tutorial_download_paid_text ) : '';
									if ( '' !== $dnth_paid_url && '' !== $dnth_paid_text ) :
										?>
										<div class="post-video-download-btn dnth-tutorial-download-card">
											<h4 class="dnth-tutorial-download-title"><?php esc_html_e( 'Download & Resources', 'devnahian' ); ?></h4>
											<a href="<?php echo esc_url( $dnth_paid_url ); ?>" target="_blank" rel="noopener noreferrer">
												<?php echo esc_html( $dnth_paid_text ); ?>
											</a>
										</div>
									<?php endif; ?>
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