<?php
/**
 * Template Name: Template Tutorial
 *
 * @package devnahian
 * @since 1.0.0
 */

// Prevent direct access to the file.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main">

	<?php
	// Set default breadcrumb background image.
	$default_bg = get_template_directory_uri() . '/assets/img/bg-footer.jpg';
	?>
	<section class="breadcumb-area" style="background-image:url('<?php echo esc_url( $default_bg ); ?>');">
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

	<section class="blog-grid">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-8 mt-30">
					<div class="row">
						<?php
						// Get the current page number for pagination.
						$paged = max( 1, get_query_var( 'paged' ) );

						// Define the query arguments.
						$args = array(
							'post_type'      => 'tutorial',
							'posts_per_page' => 20,
							'paged'          => $paged,
							'orderby'        => 'date',
							'order'          => 'DESC',
							// Good practice: ensure only published posts are shown.
							'post_status'    => 'publish',
						);

						$tutorials_query = new WP_Query( $args );

						if ( $tutorials_query->have_posts() ) :
							while ( $tutorials_query->have_posts() ) :
								$tutorials_query->the_post();

								// Fetch the ACF image field.
								$tutorial_image_data = function_exists( 'get_field' ) ? get_field( 'tutorial_image' ) : null;

								// Define image sizes for responsive output.
								$image_size     = 'medium_large';
								$image_attr     = array( 'loading' => 'lazy' );
								$post_title_attr = esc_attr( get_the_title() );
								?>
								<div class="col-lg-6 col-md-6">
									<div class="post-card">
										<div class="post-card-image">
											<?php
											// --- Advanced Image Handling Logic ---
											if ( ! empty( $tutorial_image_data ) ) {
												// 1. If ACF returns an Image ID (int).
												if ( is_numeric( $tutorial_image_data ) ) {
													echo wp_get_attachment_image( (int) $tutorial_image_data, $image_size, false, $image_attr );
												}
												// 2. If ACF returns an Image Array (standard setup).
												elseif ( is_array( $tutorial_image_data ) && isset( $tutorial_image_data['ID'] ) ) {
													echo wp_get_attachment_image( $tutorial_image_data['ID'], $image_size, false, $image_attr );
												}
												// 3. If ACF returns an Image URL (simple setup).
												elseif ( is_string( $tutorial_image_data ) && filter_var( $tutorial_image_data, FILTER_VALIDATE_URL ) ) {
													// Note: We cannot easily add srcset/sizes here, so we use standard <img>.
													echo '<img src="' . esc_url( $tutorial_image_data ) . '" alt="' . $post_title_attr . '" loading="lazy">';
												}
												// 4. Fallback to URL if Array was returned (unexpected ACF setting).
												elseif ( is_array( $tutorial_image_data ) && isset( $tutorial_image_data['url'] ) ) {
													echo '<img src="' . esc_url( $tutorial_image_data['url'] ) . '" alt="' . $post_title_attr . '" loading="lazy">';
												}
											}
											// 5. Fallback: Check for WordPress Featured Image.
											elseif ( has_post_thumbnail() ) {
												the_post_thumbnail( $image_size, $image_attr );
											}
											// 6. Final Fallback: Use a placeholder image.
											else {
												$placeholder_img = get_template_directory_uri() . '/assets/img/placeholder-image.jpg';
												echo '<img src="' . esc_url( $placeholder_img ) . '" alt="' . esc_attr__( 'Placeholder Image', 'devnahian' ) . '" loading="lazy">';
											}
											?>
										</div>

										<div class="post-card-content">
											<?php
											// Get custom taxonomy terms.
											$tutorial_categories = get_the_terms( get_the_ID(), 'tutorial_category' );

											if ( ! empty( $tutorial_categories ) && ! is_wp_error( $tutorial_categories ) ) {
												$category_links = array();

												foreach ( $tutorial_categories as $category ) {
													$term_link = get_term_link( $category );

													if ( ! is_wp_error( $term_link ) ) {
														$category_links[] = sprintf(
															'<a href="%1$s">%2$s</a>',
															esc_url( $term_link ),
															esc_html( $category->name )
														);
													}
												}

												if ( ! empty( $category_links ) ) {
													// The links are already escaped, so implode them and wrap in a span.
													echo '<span class="tutorial-categories">' . implode( ', ', $category_links ) . '</span>';
												}
											}
											?>
											<h5>
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h5>
										</div>
									</div>
								</div>
								<?php
							endwhile;

							// --- Pagination ---
							if ( $tutorials_query->max_num_pages > 1 ) :
								?>
								<div class="col-12">
									<div class="pagination-main">
										<?php
										echo wp_kses_post(
											paginate_links(
												array(
													'total'     => $tutorials_query->max_num_pages,
													'current'   => $paged,
													'prev_text' => esc_html__( '&laquo; Previous', 'devnahian' ),
													'next_text' => esc_html__( 'Next &raquo;', 'devnahian' ),
													// Ensures consistent link structure.
													'add_args'  => false,
													'add_fragment' => '',
												)
											)
										);
										?>
									</div>
								</div>
							<?php
							endif;
							// --- End Pagination ---

						else :
							// No posts found.
							get_template_part( 'template-parts/content', 'none' );
						endif;

						// Reset post data to restore the main query.
						wp_reset_postdata();
						?>
					</div>
				</div>

				<div class="col-lg-4">
					<?php get_sidebar(); ?>
				</div>
			</div>
		</div>
	</section>

</main><!-- #main -->

<?php
get_footer();