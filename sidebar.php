<?php
/**
 * The sidebar containing the main widget area.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! is_single() && ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}

$about_author_id = (int) get_post_field( 'post_author', get_queried_object_id() );
if ( $about_author_id <= 0 ) {
	$about_author_id = 1;
}
$about_designation = __( 'WordPress Full-Stack Developer', 'devnahian' );
$about_email       = get_theme_mod( 'dnth_contact_email', 'nahiansylhet@gmail.com' );
$about_phone       = get_theme_mod( 'dnth_contact_phone', '+880 1686-195607' );
$about_wp_org      = 'https://profiles.wordpress.org/nahian91/';
$about_wp_user     = 'profiles.wordpress.org/nahian91';
?>

<aside id="secondary" class="sidebar widget-area">
	<div class="dnth-sidebar-inner">

		<?php if ( is_single() || is_home() ) : ?>

			<!-- About Me Widget -->
			<div class="dnth-widget-card">
				<h5 class="dnth-widget-heading"><?php esc_html_e( 'About Me', 'devnahian' ); ?></h5>
				<div class="dnth-about-card">
					<div class="dnth-about-profile">
						<div class="dnth-about-avatar">
							<?php echo wp_kses_post( get_avatar( $about_author_id, 64 ) ); ?>
						</div>
						<div class="dnth-about-identity">
							<strong class="dnth-about-name"><?php esc_html_e( 'Abdullah Nahian', 'devnahian' ); ?></strong>
							<span class="dnth-about-role"><?php echo esc_html( $about_designation ); ?></span>
						</div>
					</div>

					<ul class="dnth-about-contacts">
						<?php if ( '' !== trim( (string) $about_phone ) ) : ?>
							<li>
								<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^+\d]/', '', (string) $about_phone ) ); ?>" class="dnth-about-contact-link">
									<svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
										<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
									</svg>
									<span><?php echo esc_html( $about_phone ); ?></span>
								</a>
							</li>
						<?php endif; ?>

						<?php if ( '' !== trim( (string) $about_email ) ) : ?>
							<li>
								<a href="<?php echo esc_url( 'mailto:' . sanitize_email( (string) $about_email ) ); ?>" class="dnth-about-contact-link">
									<svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
										<rect width="20" height="16" x="2" y="4" rx="2"/>
										<path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
									</svg>
									<span><?php echo esc_html( $about_email ); ?></span>
								</a>
							</li>
						<?php endif; ?>

						<?php if ( '' !== trim( $about_wp_org ) ) : ?>
							<li>
								<a href="<?php echo esc_url( $about_wp_org ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-about-contact-link">
									<svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
										<circle cx="12" cy="12" r="10"/>
										<path d="M4.93 19.07 9.5 7.5"/>
										<path d="m14.5 7.5 4.57 11.57"/>
										<path d="M12 12l-2.5 7.07"/>
										<path d="m12 12 2.5 7.07"/>
									</svg>
									<span><?php echo esc_html( $about_wp_user ); ?></span>
								</a>
							</li>
						<?php endif; ?>
					</ul>
				</div>
			</div>

			<!-- Support Me Widget -->
			<div class="dnth-widget-card">
				<h5 class="dnth-widget-heading"><?php esc_html_e( 'Support Me', 'devnahian' ); ?></h5>
				<div class="dnth-support-box">
					<p><?php esc_html_e( 'Enjoying the free tutorials and plugins? Consider buying me a coffee.', 'devnahian' ); ?></p>
					<a href="<?php echo esc_url( 'https://www.buymeacoffee.com/nahian' ); ?>" class="dnth-bmc-btn" target="_blank" rel="noopener noreferrer">
						<span aria-hidden="true">☕</span>
						<span><?php esc_html_e( 'Buy Me a Coffee', 'devnahian' ); ?></span>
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
					if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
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
							'post_status'         => 'publish',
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
							'post_status'         => 'publish',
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