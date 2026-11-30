<?php
/**
 * Template Name: Template Projects
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! function_exists( 'devnahian_get_cover_title' ) ) {
	/**
	 * Fallback cover title resolver if helper is not defined.
	 *
	 * @param int    $post_id  Post ID.
	 * @param string $meta_key Meta key storing custom cover title.
	 * @return string
	 */
	function devnahian_get_cover_title( $post_id, $meta_key ) {
		$custom = (string) get_post_meta( $post_id, $meta_key, true );
		if ( '' !== trim( $custom ) ) {
			return $custom;
		}
		return get_the_title( $post_id );
	}
}

$fallback_cover_img = get_template_directory_uri() . '/assets/img/default.jpg';
?>

<main id="primary" class="site-main">

	<section class="dnth-projects-hero" aria-label="<?php esc_attr_e( 'Projects page header and breadcrumb', 'devnahian' ); ?>">
		<div class="dnth-container dnth-projects-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current"><?php esc_html_e( 'Projects', 'devnahian' ); ?></span>
			</nav>
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'A showcase of custom WordPress themes, plugins, WooCommerce stores, and client web applications.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-projects-section">
		<div class="dnth-container">
			<?php
			$args = array(
				'post_type'           => 'projects',
				'post_status'         => 'publish',
				'posts_per_page'      => 24,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
			);

			$projects_query = new WP_Query( $args );

			if ( $projects_query->have_posts() ) :
				?>
				<div class="dnth-projects-grid">
					<?php
					while ( $projects_query->have_posts() ) :
						$projects_query->the_post();
						$project_id          = get_the_ID();
						$details_url         = get_permalink( $project_id );
						$display_cover_title = devnahian_get_cover_title( $project_id, '_project_cover_title' );
						$description         = (string) get_post_meta( $project_id, '_project_description', true );
						$version             = (string) get_post_meta( $project_id, '_project_version', true );
						$tech_stack          = get_post_meta( $project_id, '_project_tech_stack', true );
						$features            = get_post_meta( $project_id, '_project_features', true );
						$tag_label           = __( 'Web Project', 'devnahian' );
						?>
						<article id="post-<?php echo (int) $project_id; ?>" <?php post_class( 'dnth-project-card' ); ?>>
							<div class="dnth-project-cover">
								<a href="<?php echo esc_url( $details_url ); ?>">
									<?php if ( has_post_thumbnail( $project_id ) ) : ?>
										<?php
										echo wp_kses_post(
											get_the_post_thumbnail(
												$project_id,
												'medium_large',
												array(
													'loading' => 'lazy',
													'alt'     => $display_cover_title,
												)
											)
										);
										?>
									<?php else : ?>
										<img
											src="<?php echo esc_url( $fallback_cover_img ); ?>"
											alt="<?php echo esc_attr( $display_cover_title ); ?>"
											loading="lazy"
										/>
									<?php endif; ?>
								</a>
							</div>

							<div class="dnth-project-body">
								<div class="dnth-project-meta-top">
									<span class="dnth-project-tag"><?php echo esc_html( $tag_label ); ?></span>
									<?php if ( '' !== $version ) : ?>
										<span class="dnth-project-version"><?php echo esc_html( $version ); ?></span>
									<?php endif; ?>
								</div>

								<h2 class="dnth-project-title">
									<a href="<?php echo esc_url( $details_url ); ?>">
										<?php the_title(); ?>
									</a>
								</h2>

								<?php if ( '' !== $description ) : ?>
									<p class="dnth-project-excerpt"><?php echo esc_html( wp_trim_words( $description, 20, '...' ) ); ?></p>
								<?php endif; ?>

								<?php if ( is_array( $tech_stack ) && ! empty( $tech_stack ) ) : ?>
									<ul class="dnth-project-tech-list">
										<?php foreach ( array_slice( $tech_stack, 0, 3 ) as $tech_item ) : ?>
											<?php if ( '' !== trim( (string) $tech_item ) ) : ?>
												<li class="dnth-project-tech-item"><?php echo esc_html( $tech_item ); ?></li>
											<?php endif; ?>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<?php if ( is_array( $features ) && ! empty( $features ) ) : ?>
									<ul class="dnth-project-features-preview">
										<?php foreach ( array_slice( $features, 0, 2 ) as $feature_item ) : ?>
											<?php if ( '' !== trim( (string) $feature_item ) ) : ?>
												<li><?php echo esc_html( $feature_item ); ?></li>
											<?php endif; ?>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<div class="dnth-project-foot">
									<a href="<?php echo esc_url( $details_url ); ?>" class="dnth-project-details-btn">
										<span><?php esc_html_e( 'Project Details', 'devnahian' ); ?></span>
										<span aria-hidden="true">&rarr;</span>
									</a>
								</div>
							</div>
						</article>
						<?php
					endwhile;
					?>
				</div>
				<?php
			else :
				get_template_part( 'template-parts/content', 'none' );
			endif;
			wp_reset_postdata();
			?>
		</div>
	</section>

</main><!-- #main -->

<?php
get_footer();