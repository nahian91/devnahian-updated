<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package devnahian
 */

get_header();

$devnahian_archive_title = wp_strip_all_tags( get_the_archive_title() );
?>

<main id="primary" class="site-main">

	<section class="dnth-page-hero" aria-label="<?php esc_attr_e( 'Archive breadcrumb and page header', 'devnahian' ); ?>">
		<div class="dnth-container dnth-page-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current"><?php echo esc_html( $devnahian_archive_title ); ?></span>
			</nav>
			<h1><?php echo esc_html( $devnahian_archive_title ); ?></h1>
			<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
		</div>
	</section>

	<section class="dnth-index-section">
		<div class="dnth-container">
			<div class="dnth-index-layout">
				<div class="dnth-index-grid">
					<?php
					if ( have_posts() ) :

						while ( have_posts() ) :
							the_post();
							$post_id     = get_the_ID();
							$post_type   = get_post_type( $post_id );
							$has_thumb   = has_post_thumbnail( $post_id );
							$author_id   = (int) get_the_author_meta( 'ID' );
							$avatar_url  = get_avatar_url( $author_id, array( 'size' => 52 ) );
							$author_name = get_the_author_meta( 'display_name', $author_id );
							$word_count  = str_word_count( wp_strip_all_tags( get_the_content() ) );
							$read_mins   = max( 1, (int) ceil( $word_count / 200 ) );
							$card_text   = '';

							if ( 'projects' === $post_type ) {
								$proj_desc = (string) get_post_meta( $post_id, '_project_description', true );
								if ( '' !== trim( $proj_desc ) ) {
									$card_text = wp_trim_words( $proj_desc, 22, '...' );
								}
							} elseif ( function_exists( 'devnahian_get_clean_excerpt' ) ) {
								$card_text = devnahian_get_clean_excerpt( $post_id, 28 );
							} elseif ( has_excerpt( $post_id ) ) {
								$card_text = wp_trim_words( get_the_excerpt( $post_id ), 22, '...' );
							}
							?>
							<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-index-card' ); ?>>
								<div class="dnth-index-cover">
									<?php if ( $has_thumb ) : ?>
										<a href="<?php the_permalink(); ?>">
											<?php
											the_post_thumbnail(
												'medium_large',
												array(
													'loading' => 'lazy',
													'alt'     => the_title_attribute( array( 'echo' => false ) ),
												)
											);
											?>
										</a>
									<?php else : ?>
										<a href="<?php the_permalink(); ?>" class="dnth-index-cover-frame">
											<div class="dnth-index-cover-top">
												<span class="dnth-index-cover-dots" aria-hidden="true">
													<span></span><span></span><span></span>
												</span>
											</div>
											<h3 class="dnth-index-cover-headline"><?php the_title(); ?></h3>
											<div class="dnth-index-cover-foot">
												<span><?php echo esc_html( $author_name ); ?></span>
												<span>
													<?php
													/* translators: %d: reading time in minutes */
													printf( esc_html( _n( '%d min read', '%d mins read', $read_mins, 'devnahian' ) ), (int) $read_mins );
													?>
												</span>
											</div>
										</a>
									<?php endif; ?>
								</div>

								<div class="dnth-index-body">
									<?php if ( ! $has_thumb && 'post' === $post_type && has_category( '', $post_id ) ) : ?>
										<div class="dnth-index-cats">
											<?php the_category( ' ' ); ?>
										</div>
									<?php elseif ( ! $has_thumb && 'tutorial' === $post_type ) : ?>
										<?php
										$tut_terms = get_the_term_list( $post_id, 'tutorial_category', '<div class="dnth-index-cats">', '', '</div>' );
										if ( $tut_terms && ! is_wp_error( $tut_terms ) ) {
											echo wp_kses_post( $tut_terms );
										}
										?>
									<?php endif; ?>

									<h2 class="dnth-index-title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h2>

									<?php if ( '' !== $card_text ) : ?>
										<div class="dnth-index-excerpt">
											<p><?php echo esc_html( $card_text ); ?></p>
										</div>
									<?php endif; ?>

									<div class="dnth-index-meta">
										<?php if ( $avatar_url ) : ?>
											<img
												src="<?php echo esc_url( $avatar_url ); ?>"
												alt="<?php echo esc_attr( $author_name ); ?>"
												width="26"
												height="26"
												loading="lazy"
											/>
										<?php endif; ?>
										<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
											<?php echo esc_html( $author_name ); ?>
										</a>
										<span aria-hidden="true">&bull;</span>
										<span><?php echo esc_html( get_the_date() ); ?></span>
									</div>
								</div>
							</article>
							<?php
						endwhile;

						$pagination = get_the_posts_pagination(
							array(
								'prev_text' => esc_html__( 'Previous', 'devnahian' ),
								'next_text' => esc_html__( 'Next', 'devnahian' ),
							)
						);
						if ( $pagination ) :
							?>
							<div class="dnth-pagination">
								<?php echo wp_kses_post( $pagination ); ?>
							</div>
							<?php
						endif;

					else :

						get_template_part( 'template-parts/content', 'none' );

					endif;
					?>
				</div>

				<aside class="dnth-sidebar" aria-label="<?php esc_attr_e( 'Archive Sidebar', 'devnahian' ); ?>">
					<?php get_sidebar(); ?>
				</aside>
			</div>
		</div>
	</section>

</main><!-- #main -->

<?php
get_footer();