<?php
/**
 * The template for displaying all single posts
 *
 * Optimized for:
 * - Unique post views tracking
 * - Reading time
 * - Related posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package devnahian
 */

get_header();

while ( have_posts() ) :
	the_post();

	// Track unique post views.
	if ( function_exists( 'infinity_track_unique_post_views' ) ) {
		infinity_track_unique_post_views();
	}

	$post_id      = get_the_ID();
	$reading_time = function_exists( 'devnahian_get_post_reading_time' )
		? devnahian_get_post_reading_time( $post_id )
		: 1;

	$categories  = get_the_category();
	$primary_cat = ! empty( $categories ) ? $categories[0] : null;
	$author_id   = get_the_author_meta( 'ID' );
	$author_name = get_the_author_meta( 'display_name', $author_id );
	?>

	<main id="primary" class="site-main">

		<section class="dnth-single-hero" aria-label="<?php esc_attr_e( 'Post header and breadcrumb', 'devnahian' ); ?>">
			<div class="dnth-container dnth-single-hero-inner">
				<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
					</a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ); ?>">
						<?php esc_html_e( 'Blog', 'devnahian' ); ?>
					</a>
					<span aria-hidden="true">/</span>
					<span><?php the_title(); ?></span>
				</nav>

				<h1 class="dnth-single-title"><?php the_title(); ?></h1>

				<div class="dnth-single-meta">
					<span class="dnth-single-author">
						<?php echo wp_kses_post( get_avatar( $author_id, 56 ) ); ?>
						<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
							<?php echo esc_html( get_the_author() ); ?>
						</a>
					</span>
					<?php if ( $primary_cat ) : ?>
						<span aria-hidden="true">&bull;</span>
						<a href="<?php echo esc_url( get_category_link( $primary_cat->term_id ) ); ?>">
							<?php echo esc_html( $primary_cat->name ); ?>
						</a>
					<?php endif; ?>
					<span aria-hidden="true">&bull;</span>
					<span>
						<?php
						printf(
							/* translators: %s: Post last modified date. */
							esc_html__( 'Updated: %s', 'devnahian' ),
							esc_html( get_the_modified_date() )
						);
						?>
					</span>
					<span aria-hidden="true">&bull;</span>
					<span>
						<?php
						printf(
							/* translators: %d: Estimated reading time in minutes. */
							esc_html( _n( 'Reading Time: %d min', 'Reading Time: %d mins', $reading_time, 'devnahian' ) ),
							absint( $reading_time )
						);
						?>
					</span>
				</div>
			</div>
		</section>

		<!-- Post Content -->
		<section class="dnth-single-section">
			<div class="dnth-container">
				<div class="dnth-single-layout">
					<div>
						<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-article-card' ); ?>>
							<div class="dnth-article-cover">
								<?php if ( has_post_thumbnail( $post_id ) ) : ?>
									<?php the_post_thumbnail( 'full', array( 'loading' => 'eager' ) ); ?>
								<?php else : ?>
									<div class="dnth-index-cover-frame">
										<div class="dnth-index-cover-top">
											<span class="dnth-index-cover-dots" aria-hidden="true">
												<span></span><span></span><span></span>
											</span>
										</div>
										<h2 class="dnth-index-cover-headline"><?php the_title(); ?></h2>
										<div class="dnth-index-cover-foot">
											<span><?php echo esc_html( $author_name ); ?></span>
											<span>
												<?php
												printf(
													/* translators: %d: Estimated reading time in minutes. */
													esc_html( _n( '%d min read', '%d mins read', $reading_time, 'devnahian' ) ),
													absint( $reading_time )
												);
												?>
											</span>
										</div>
									</div>
								<?php endif; ?>
							</div>

							<div class="dnth-article-body">
								<?php
								the_content();

								wp_link_pages(
									array(
										'before' => '<div class="dnth-page-links">' . esc_html__( 'Pages:', 'devnahian' ),
										'after'  => '</div>',
									)
								);
								?>
							</div>
						</article><!-- #post-<?php the_ID(); ?> -->

						<?php
						// Related Posts via standard WP_Query (WPCS compliant & object-cached).
						$current_post_id = get_the_ID();
						$category_ids    = wp_get_post_categories( $current_post_id );

						if ( ! empty( $category_ids ) ) :
							$related_query = new WP_Query(
								array(
									'post_type'           => 'post',
									'post_status'         => 'publish',
									'category__in'        => $category_ids,
									'post__not_in'        => array( $current_post_id ),
									'posts_per_page'      => 4,
									'ignore_sticky_posts' => true,
									'no_found_rows'       => true,
								)
							);

							if ( $related_query->have_posts() ) :
								?>
								<div class="dnth-related-box">
									<h3 class="dnth-related-heading"><?php esc_html_e( 'Related Posts', 'devnahian' ); ?></h3>
									<div class="dnth-related-grid">
										<?php
										while ( $related_query->have_posts() ) :
											$related_query->the_post();
											$rel_post_id     = get_the_ID();
											$rel_has_thumb   = has_post_thumbnail( $rel_post_id );
											$rel_author_id   = (int) get_the_author_meta( 'ID' );
											$rel_author_name = get_the_author_meta( 'display_name', $rel_author_id );
											$rel_read_mins   = function_exists( 'devnahian_get_post_reading_time' )
												? devnahian_get_post_reading_time( $rel_post_id )
												: max( 1, (int) ceil( str_word_count( wp_strip_all_tags( get_the_content() ) ) / 200 ) );
											$post_categories = get_the_category();
											$first_cat       = ! empty( $post_categories ) ? $post_categories[0] : null;
											?>
											<article class="dnth-related-card">
												<div class="dnth-related-cover">
													<?php if ( $rel_has_thumb ) : ?>
														<a href="<?php the_permalink(); ?>">
															<?php
															the_post_thumbnail(
																'medium_large',
																array(
																	'loading' => 'lazy',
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
															<h4 class="dnth-index-cover-headline"><?php the_title(); ?></h4>
															<div class="dnth-index-cover-foot">
																<span><?php echo esc_html( $rel_author_name ); ?></span>
																<span>
																	<?php
																	printf(
																		/* translators: %d: Estimated reading time in minutes. */
																		esc_html( _n( '%d min read', '%d mins read', $rel_read_mins, 'devnahian' ) ),
																		absint( $rel_read_mins )
																	);
																	?>
																</span>
															</div>
														</a>
													<?php endif; ?>
												</div>
												<div class="dnth-related-body">
													<?php if ( $first_cat ) : ?>
														<a class="dnth-related-cat" href="<?php echo esc_url( get_category_link( $first_cat->term_id ) ); ?>">
															<?php echo esc_html( $first_cat->name ); ?>
														</a>
													<?php endif; ?>
													<h4 class="dnth-related-title">
														<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
													</h4>
												</div>
											</article>
											<?php
										endwhile;
										wp_reset_postdata();
										?>
									</div>
								</div>
								<?php
							endif;
						endif;
						?>
					</div>

					<aside class="dnth-sidebar" aria-label="<?php esc_attr_e( 'Post Sidebar', 'devnahian' ); ?>">
						<?php get_sidebar(); ?>
					</aside>
				</div>
			</div>
		</section>

	</main><!-- #main -->

	<?php
endwhile;

get_footer();