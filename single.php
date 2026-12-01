<?php
/**
 * The template for displaying all single posts.
 *
 * Optimized for:
 * - Unique / daily post views tracking
 * - Reading time
 * - Pro links and tables styling
 * - Related posts
 * - Emoji post ratings (percentage) & social share card
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_enqueue_single_post_pro_styles_inline' ) ) {
	/**
	 * Enqueue pro styles for links and tables inside single posts.
	 */
	function devnahian_enqueue_single_post_pro_styles_inline() {
		if ( is_admin() || ! is_singular( 'post' ) ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-theme-style', 'enqueued' )
			? 'devnahian-theme-style'
			: ( wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-single-pro' );

		if ( 'devnahian-single-pro' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			/* Links inside single post content */
			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) a:not([class*="btn"]):not([class*="button"]):not(.dnth-toc-link):not(.dnth-share-btn):not(.dnth-related-cat) {
				position: relative;
				color: #0284c7;
				font-weight: 600;
				text-decoration: none;
				background-image: linear-gradient(currentColor, currentColor);
				background-position: 0 100%;
				background-repeat: no-repeat;
				background-size: 0% 1.5px;
				padding-bottom: 1px;
				border-radius: 3px;
				transition: color 0.18s ease, background-size 0.24s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.18s ease;
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) a:not([class*="btn"]):not([class*="button"]):not(.dnth-toc-link):not(.dnth-share-btn):not(.dnth-related-cat):hover {
				color: #0369a1;
				background-size: 100% 1.5px;
				background-color: rgba(2, 132, 199, 0.06);
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) a:not([class*="btn"]):not([class*="button"]):not(.dnth-toc-link):not(.dnth-share-btn):not(.dnth-related-cat):focus-visible {
				outline: 2px solid #0ea5e9;
				outline-offset: 2px;
				background-color: rgba(14, 165, 233, 0.12);
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) a[target="_blank"]:not([class*="btn"]):not([class*="button"]):not(.dnth-share-btn)::after {
				content: " ↗";
				font-size: 0.82em;
				font-weight: 700;
				opacity: 0.72;
				vertical-align: super;
				line-height: 0;
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) a code {
				color: inherit;
				background: rgba(15, 23, 42, 0.06);
				padding: 2px 5px;
				border-radius: 5px;
			}

			/* Tables inside single post content */
			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) table {
				width: 100%;
				max-width: 100%;
				border-collapse: separate;
				border-spacing: 0;
				margin: 24px 0;
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-radius: 14px;
				overflow: hidden;
				box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
				font-size: 14px;
				line-height: 1.55;
			}

			@media (max-width: 768px) {
				:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) table {
					display: block;
					overflow-x: auto;
					-webkit-overflow-scrolling: touch;
					white-space: nowrap;
				}
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) thead {
				background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) th {
				color: #f8fafc;
				font-weight: 700;
				font-size: 12.5px;
				letter-spacing: 0.35px;
				text-transform: uppercase;
				text-align: left;
				padding: 13px 16px;
				border-bottom: 1px solid rgba(255, 255, 255, 0.12);
				border-right: 1px solid rgba(255, 255, 255, 0.06);
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) th:last-child {
				border-right: 0;
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) td {
				padding: 12px 16px;
				color: #1e293b;
				border-bottom: 1px solid #e2e8f0;
				border-right: 1px solid #f1f5f9;
				vertical-align: top;
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) td:last-child {
				border-right: 0;
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) tbody tr:nth-child(even) {
				background-color: #f8fafc;
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) tbody tr {
				transition: background-color 0.15s ease;
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) tbody tr:hover {
				background-color: #eff6ff;
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-single-article) tbody tr:last-child td {
				border-bottom: 0;
			}

			:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) caption {
				caption-side: bottom;
				padding-top: 10px;
				font-size: 12px;
				font-weight: 600;
				color: #64748b;
				text-align: center;
			}

			@media (prefers-reduced-motion: reduce) {
				:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) a,
				:is(.single-post .entry-content, .single-post .post-content, .single-post .dnth-article-body, .single-post .dnth-single-article) tbody tr {
					transition: none;
				}
			}
		';

		wp_add_inline_style( $handle, $css );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_single_post_pro_styles_inline', 50 );

get_header();

while ( have_posts() ) :
	the_post();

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
									<?php echo wp_kses_post( get_the_post_thumbnail( $post_id, 'full', array( 'loading' => 'eager' ) ) ); ?>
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

								$share_url   = rawurlencode( get_permalink( $post_id ) );
								$share_title = rawurlencode( wp_strip_all_tags( get_the_title( $post_id ) ) );

								$reactions = array(
									'love' => array(
										'emoji' => '❤️',
										'label' => __( 'Love', 'devnahian' ),
									),
									'fire' => array(
										'emoji' => '🔥',
										'label' => __( 'Helpful', 'devnahian' ),
									),
									'clap' => array(
										'emoji' => '👏',
										'label' => __( 'Great', 'devnahian' ),
									),
									'bulb' => array(
										'emoji' => '💡',
										'label' => __( 'Insightful', 'devnahian' ),
									),
									'meh'  => array(
										'emoji' => '😐',
										'label' => __( 'Bad', 'devnahian' ),
									),
								);

								$reaction_counts = array();
								$total_reactions = 0;
								foreach ( $reactions as $key => $info ) {
									$cnt                     = max( 0, (int) get_post_meta( $post_id, '_dnth_emoji_' . $key, true ) );
									$reaction_counts[ $key ] = $cnt;
									$total_reactions        += $cnt;
								}
								?>

								<div class="dnth-post-engagement" data-post-id="<?php echo (int) $post_id; ?>" data-nonce="<?php echo esc_attr( wp_create_nonce( 'dnth_rate_post_' . $post_id ) ); ?>">
									<!-- Emoji Rating Card (Percentage Share) -->
									<div class="dnth-engagement-card dnth-emoji-rating">
										<div class="dnth-engagement-head">
											<span class="dnth-engagement-title"><?php esc_html_e( 'Rate this post', 'devnahian' ); ?></span>
											<span class="dnth-rating-feedback" aria-live="polite"></span>
										</div>
										<div class="dnth-emoji-list" role="group" aria-label="<?php esc_attr_e( 'Post emoji reactions', 'devnahian' ); ?>">
											<?php
											foreach ( $reactions as $key => $info ) :
												$pct = $total_reactions > 0 ? (int) round( ( $reaction_counts[ $key ] / $total_reactions ) * 100 ) : 0;
												?>
												<button
													type="button"
													class="dnth-emoji-btn"
													data-reaction="<?php echo esc_attr( $key ); ?>"
													data-count="<?php echo (int) $reaction_counts[ $key ]; ?>"
													aria-label="<?php echo esc_attr( $info['label'] ); ?>"
													title="<?php echo esc_attr( $info['label'] ); ?>"
												>
													<span class="dnth-emoji-icon" aria-hidden="true"><?php echo esc_html( $info['emoji'] ); ?></span>
													<span class="dnth-emoji-label"><?php echo esc_html( $info['label'] ); ?></span>
													<span class="dnth-emoji-count"><?php echo esc_html( $pct . '%' ); ?></span>
												</button>
											<?php endforeach; ?>
										</div>
									</div>

									<!-- Social Share Card -->
									<div class="dnth-engagement-card dnth-share-card">
										<div class="dnth-engagement-head">
											<span class="dnth-engagement-title"><?php esc_html_e( 'Share this post', 'devnahian' ); ?></span>
										</div>
										<div class="dnth-share-buttons">
											<a
												href="<?php echo esc_url( 'https://x.com/intent/tweet?url=' . $share_url . '&text=' . $share_title ); ?>"
												target="_blank"
												rel="noopener noreferrer"
												class="dnth-share-btn"
											>
												<svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
												<span><?php esc_html_e( 'Share on X', 'devnahian' ); ?></span>
											</a>

											<a
												href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . $share_url ); ?>"
												target="_blank"
												rel="noopener noreferrer"
												class="dnth-share-btn"
											>
												<svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg>
												<span><?php esc_html_e( 'Facebook', 'devnahian' ); ?></span>
											</a>

											<a
												href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . $share_url ); ?>"
												target="_blank"
												rel="noopener noreferrer"
												class="dnth-share-btn"
											>
												<svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg>
												<span><?php esc_html_e( 'LinkedIn', 'devnahian' ); ?></span>
											</a>

											<a
												href="<?php echo esc_url( 'https://api.whatsapp.com/send?text=' . $share_title . '%20' . $share_url ); ?>"
												target="_blank"
												rel="noopener noreferrer"
												class="dnth-share-btn"
											>
												<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
												<span><?php esc_html_e( 'WhatsApp', 'devnahian' ); ?></span>
											</a>

											<button type="button" class="dnth-share-btn dnth-copy-link-btn" data-url="<?php echo esc_url( get_permalink( $post_id ) ); ?>">
												<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
												<span class="dnth-copy-link-label"><?php esc_html_e( 'Copy Link', 'devnahian' ); ?></span>
											</button>
										</div>
									</div>
								</div>
							</div>
						</article><!-- #post-<?php the_ID(); ?> -->

						<?php
						$current_post_id = get_the_ID();
						$category_ids    = wp_get_post_categories( $current_post_id );

						if ( ! empty( $category_ids ) ) :
							$related_query = new WP_Query(
								array(
									'post_type'           => 'post',
									'post_status'         => 'publish',
									'category__in'        => $category_ids,
									'posts_per_page'      => 5,
									'ignore_sticky_posts' => true,
									'no_found_rows'       => true,
								)
							);

							if ( $related_query->have_posts() ) :
								$shown_related = 0;
								ob_start();
								while ( $related_query->have_posts() && $shown_related < 4 ) :
									$related_query->the_post();
									$rel_post_id = get_the_ID();
									if ( $rel_post_id === $current_post_id ) {
										continue;
									}
									$shown_related++;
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
													echo wp_kses_post(
														get_the_post_thumbnail(
															$rel_post_id,
															'medium_large',
															array(
																'loading' => 'lazy',
															)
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
								$related_cards_html = ob_get_clean();
								wp_reset_postdata();

								if ( $shown_related > 0 ) :
									?>
									<div class="dnth-related-box">
										<h3 class="dnth-related-heading"><?php esc_html_e( 'Related Posts', 'devnahian' ); ?></h3>
										<div class="dnth-related-grid">
											<?php echo $related_cards_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside related card loop. ?>
										</div>
									</div>
									<?php
								endif;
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