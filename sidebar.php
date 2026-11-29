<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_single() && ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="sidebar widget-area">
	<div class="dnth-sidebar-inner">

		<?php if ( is_single() || is_home() ) : ?>

			<!-- Support Me Widget -->
			<div class="dnth-widget-card">
				<h5 class="dnth-widget-heading"><?php esc_html_e( 'Support Me', 'devnahian' ); ?></h5>
				<div class="dnth-support-box">
					<p><?php esc_html_e( 'Enjoying the free tutorials and plugins? Consider buying me a coffee.', 'devnahian' ); ?></p>
					<a href="<?php echo esc_url( 'https://www.buymeacoffee.com/nahian' ); ?>" target="_blank" rel="noopener noreferrer">
						<img src="<?php echo esc_url( 'https://img.buymeacoffee.com/button-api/?text=Buy Me a Coffee&emoji=☕&slug=nahian&button_colour=FFDD00&font_colour=000000&font_family=Poppins&outline_colour=000000&coffee_colour=ffffff' ); ?>" alt="<?php esc_attr_e( 'Buy Me a Coffee', 'devnahian' ); ?>" loading="lazy">
					</a>
				</div>
			</div>

			<!-- YouTube Channel Widget -->
			<div class="dnth-widget-card">
				<h5 class="dnth-widget-heading"><?php esc_html_e( 'Learn with Me', 'devnahian' ); ?></h5>
				<a href="<?php echo esc_url( 'https://www.youtube.com/@codewithAbdullahNahian?sub_confirmation=1' ); ?>" class="dnth-yt-sub-btn" target="_blank" rel="noopener noreferrer">
					<img src="<?php echo esc_url( 'https://upload.wikimedia.org/wikipedia/commons/0/09/YouTube_full-color_icon_%282017%29.svg' ); ?>" width="20" height="14" alt="<?php esc_attr_e( 'YouTube', 'devnahian' ); ?>" loading="lazy">
					<span><?php esc_html_e( 'Code with Abdullah Nahian', 'devnahian' ); ?></span>
				</a>
			</div>

			<!-- Categories Widget -->
			<div class="dnth-widget-card">
				<h5 class="dnth-widget-heading"><?php esc_html_e( 'Categories', 'devnahian' ); ?></h5>
				<ul class="dnth-cat-list">
					<?php
					$categories = get_categories(
						array(
							'orderby'    => 'count',
							'order'      => 'DESC',
							'number'     => 5,
							'hide_empty' => true,
						)
					);
					if ( ! empty( $categories ) ) :
						foreach ( $categories as $cat ) :
							$cat_link = get_category_link( $cat->term_id );
							?>
							<li>
								<a href="<?php echo esc_url( $cat_link ); ?>" class="dnth-cat-link">
									<span><?php echo esc_html( $cat->name ); ?></span>
									<span class="dnth-cat-count">
										<?php
										printf(
											/* translators: %d: Number of posts in category. */
											esc_html( _n( '%d Post', '%d Posts', $cat->count, 'devnahian' ) ),
											absint( $cat->count )
										);
										?>
									</span>
								</a>
							</li>
							<?php
						endforeach;
					endif;
					?>
				</ul>
			</div>

			<!-- Most Popular Posts Widget -->
			<div class="dnth-widget-card">
				<h5 class="dnth-widget-heading"><?php esc_html_e( 'Most Popular Posts', 'devnahian' ); ?></h5>
				<ul class="dnth-post-list">
					<?php
					$popular_posts = new WP_Query(
						array(
							'post_type'           => array( 'post', 'tutorial', 'themes' ),
							'posts_per_page'      => 5,
							'meta_key'            => 'post_views_count', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
							'orderby'             => 'meta_value_num',
							'order'               => 'DESC',
							'ignore_sticky_posts' => true,
							'no_found_rows'       => true,
						)
					);
					if ( $popular_posts->have_posts() ) :
						while ( $popular_posts->have_posts() ) :
							$popular_posts->the_post();
							$thumb_url = has_post_thumbnail()
								? get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' )
								: '';
							?>
							<li class="dnth-post-item">
								<div class="dnth-post-thumb">
									<?php if ( $thumb_url ) : ?>
										<a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
											<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
										</a>
									<?php else : ?>
										<a href="<?php the_permalink(); ?>" class="dnth-post-thumb-fallback" aria-label="<?php the_title_attribute(); ?>">
											<span class="dnth-post-thumb-dots" aria-hidden="true">
												<span></span><span></span><span></span>
											</span>
											<span class="dnth-post-thumb-title"><?php the_title(); ?></span>
										</a>
									<?php endif; ?>
								</div>
								<div class="dnth-post-info">
									<p class="dnth-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>
								</div>
							</li>
							<?php
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</ul>
			</div>

			<!-- Latest Updates Widget -->
			<div class="dnth-widget-card">
				<h5 class="dnth-widget-heading"><?php esc_html_e( 'Latest Updates', 'devnahian' ); ?></h5>
				<ul class="dnth-post-list">
					<?php
					$latest_updates = new WP_Query(
						array(
							'post_type'           => 'post',
							'posts_per_page'      => 5,
							'orderby'             => 'date',
							'order'               => 'DESC',
							'ignore_sticky_posts' => true,
							'no_found_rows'       => true,
						)
					);
					if ( $latest_updates->have_posts() ) :
						while ( $latest_updates->have_posts() ) :
							$latest_updates->the_post();
							$thumb_url = has_post_thumbnail()
								? get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' )
								: '';
							?>
							<li class="dnth-post-item">
								<div class="dnth-post-thumb">
									<?php if ( $thumb_url ) : ?>
										<a href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>">
											<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
										</a>
									<?php else : ?>
										<a href="<?php the_permalink(); ?>" class="dnth-post-thumb-fallback" aria-label="<?php the_title_attribute(); ?>">
											<span class="dnth-post-thumb-dots" aria-hidden="true">
												<span></span><span></span><span></span>
											</span>
											<span class="dnth-post-thumb-title"><?php the_title(); ?></span>
										</a>
									<?php endif; ?>
								</div>
								<div class="dnth-post-info">
									<p class="dnth-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>
									<span class="dnth-post-date">
										<svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
										<span><?php echo esc_html( get_the_date() ); ?></span>
									</span>
								</div>
							</li>
							<?php
						endwhile;
						wp_reset_postdata();
					endif;
					?>
				</ul>
			</div>

		<?php endif; ?>

		<?php
		if ( is_active_sidebar( 'sidebar-1' ) ) {
			dynamic_sidebar( 'sidebar-1' );
		}
		?>

	</div>
</aside><!-- #secondary -->