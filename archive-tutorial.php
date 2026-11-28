<?php
/**
 * Template Name: Template Tutorial
 *
 * @package devnahian
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$dnth_default_bg = get_template_directory_uri() . '/assets/img/bg-footer.jpg';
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
	.dnth-breadcrumb-content h4 {
		margin: 0;
		color: #ffffff;
		font-weight: 700;
		line-height: 1.25;
	}
	.dnth-tutorial-grid-section {
		padding: 48px 0 64px;
		background-color: #f8fafc;
	}
	.dnth-tutorial-col {
		margin-bottom: 28px;
		display: flex;
	}
	.dnth-tutorial-card {
		display: flex;
		flex-direction: column;
		width: 100%;
		background: #ffffff;
		border: 1px solid #e2e8f0;
		border-radius: 14px;
		overflow: hidden;
		box-shadow: 0 10px 25px -15px rgba(15, 23, 42, 0.16);
		transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
	}
	.dnth-tutorial-card:hover {
		transform: translateY(-4px);
		border-color: #cbd5e1;
		box-shadow: 0 18px 32px -16px rgba(15, 23, 42, 0.24);
	}
	.dnth-tutorial-card-image {
		position: relative;
		aspect-ratio: 16 / 9;
		overflow: hidden;
		background-color: #0f172a;
	}
	.dnth-tutorial-card-image a {
		display: block;
		width: 100%;
		height: 100%;
	}
	.dnth-tutorial-card-img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
		transition: transform 0.35s ease;
	}
	.dnth-tutorial-card:hover .dnth-tutorial-card-img {
		transform: scale(1.04);
	}
	.dnth-tutorial-card-content {
		display: flex;
		flex-direction: column;
		flex: 1;
		padding: 22px 24px 24px;
	}
	.dnth-tutorial-categories {
		display: flex;
		flex-wrap: wrap;
		gap: 6px;
		margin-bottom: 12px;
	}
	.dnth-tutorial-cat-link {
		display: inline-block;
		padding: 3px 10px;
		border-radius: 999px;
		background-color: #eff6ff;
		color: #1d4ed8;
		font-size: 0.75rem;
		font-weight: 600;
		text-decoration: none;
		transition: background-color 0.2s ease, color 0.2s ease;
	}
	.dnth-tutorial-cat-link:hover {
		background-color: #1d4ed8;
		color: #ffffff;
	}
	.dnth-tutorial-card-title {
		margin: 0 0 14px;
		font-size: 1.125rem;
		font-weight: 700;
		line-height: 1.4;
	}
	.dnth-tutorial-card-title a {
		color: #0f172a;
		text-decoration: none;
		transition: color 0.2s ease;
	}
	.dnth-tutorial-card-title a:hover {
		color: #2563eb;
	}
	.dnth-tutorial-card-footer {
		margin-top: auto;
		padding-top: 14px;
		border-top: 1px solid #f1f5f9;
		display: flex;
		align-items: center;
		justify-content: space-between;
		font-size: 0.825rem;
		color: #64748b;
	}
	.dnth-tutorial-read-more {
		font-weight: 600;
		color: #2563eb;
		text-decoration: none;
		display: inline-flex;
		align-items: center;
		gap: 4px;
	}
	.dnth-tutorial-read-more:hover {
		color: #1d4ed8;
	}
	.dnth-pagination-main {
		margin-top: 16px;
		display: flex;
		flex-wrap: wrap;
		justify-content: center;
		gap: 8px;
	}
	.dnth-pagination-main .page-numbers {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		min-width: 40px;
		height: 40px;
		padding: 0 14px;
		border-radius: 8px;
		background-color: #ffffff;
		border: 1px solid #cbd5e1;
		color: #0f172a;
		font-size: 0.9rem;
		font-weight: 600;
		text-decoration: none;
		transition: all 0.2s ease;
	}
	.dnth-pagination-main .page-numbers:hover {
		border-color: #2563eb;
		color: #2563eb;
	}
	.dnth-pagination-main .page-numbers.current {
		background-color: #2563eb;
		border-color: #2563eb;
		color: #ffffff;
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
		.dnth-tutorial-card-content {
			padding: 18px 20px 20px;
		}
	}
</style>

<main id="primary" class="site-main dnth-tutorial-page">

	<section class="breadcumb-area dnth-tutorial-breadcrumb" style="background-image:url('<?php echo esc_url( $dnth_default_bg ); ?>');">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<div class="post-single-content dnth-breadcrumb-content">
						<h4><?php the_title(); ?></h4>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="blog-grid dnth-tutorial-grid-section">
		<div class="container-fluid">
			<div class="row">
				<div class="col-lg-8 dnth-tutorial-main-col">
					<div class="row dnth-tutorial-cards-row">
						<?php
						$dnth_paged = max( 1, get_query_var( 'paged' ) );

						$dnth_args = array(
							'post_type'      => 'tutorial',
							'posts_per_page' => 20,
							'paged'          => $dnth_paged,
							'orderby'        => 'date',
							'order'          => 'DESC',
							'post_status'    => 'publish',
						);

						$dnth_tutorials_query = new WP_Query( $dnth_args );

						if ( $dnth_tutorials_query->have_posts() ) :
							while ( $dnth_tutorials_query->have_posts() ) :
								$dnth_tutorials_query->the_post();

								$dnth_tutorial_image_data = function_exists( 'get_field' ) ? get_field( 'tutorial_image' ) : null;
								$dnth_image_size          = 'medium_large';
								$dnth_image_attr          = array(
									'loading' => 'lazy',
									'class'   => 'dnth-tutorial-card-img',
								);
								$dnth_post_title_attr     = esc_attr( get_the_title() );
								?>
								<div class="col-lg-6 col-md-6 dnth-tutorial-col">
									<article class="post-card dnth-tutorial-card">
										<div class="post-card-image dnth-tutorial-card-image">
											<a href="<?php the_permalink(); ?>" aria-label="<?php echo $dnth_post_title_attr; ?>">
												<?php
												if ( ! empty( $dnth_tutorial_image_data ) ) {
													if ( is_numeric( $dnth_tutorial_image_data ) ) {
														echo wp_get_attachment_image( (int) $dnth_tutorial_image_data, $dnth_image_size, false, $dnth_image_attr );
													} elseif ( is_array( $dnth_tutorial_image_data ) && isset( $dnth_tutorial_image_data['ID'] ) ) {
														echo wp_get_attachment_image( (int) $dnth_tutorial_image_data['ID'], $dnth_image_size, false, $dnth_image_attr );
													} elseif ( is_string( $dnth_tutorial_image_data ) && filter_var( $dnth_tutorial_image_data, FILTER_VALIDATE_URL ) ) {
														echo '<img src="' . esc_url( $dnth_tutorial_image_data ) . '" alt="' . $dnth_post_title_attr . '" class="dnth-tutorial-card-img" loading="lazy">';
													} elseif ( is_array( $dnth_tutorial_image_data ) && isset( $dnth_tutorial_image_data['url'] ) ) {
														echo '<img src="' . esc_url( $dnth_tutorial_image_data['url'] ) . '" alt="' . $dnth_post_title_attr . '" class="dnth-tutorial-card-img" loading="lazy">';
													}
												} elseif ( has_post_thumbnail() ) {
													the_post_thumbnail( $dnth_image_size, $dnth_image_attr );
												} else {
													$dnth_placeholder_img = get_template_directory_uri() . '/assets/img/placeholder-image.jpg';
													echo '<img src="' . esc_url( $dnth_placeholder_img ) . '" alt="' . esc_attr__( 'Placeholder Image', 'devnahian' ) . '" class="dnth-tutorial-card-img" loading="lazy">';
												}
												?>
											</a>
										</div>

										<div class="post-card-content dnth-tutorial-card-content">
											<?php
											$dnth_tutorial_categories = get_the_terms( get_the_ID(), 'tutorial_category' );

											if ( ! empty( $dnth_tutorial_categories ) && ! is_wp_error( $dnth_tutorial_categories ) ) {
												$dnth_category_links = array();

												foreach ( $dnth_tutorial_categories as $dnth_category ) {
													$dnth_term_link = get_term_link( $dnth_category );

													if ( ! is_wp_error( $dnth_term_link ) ) {
														$dnth_category_links[] = sprintf(
															'<a href="%1$s" class="dnth-tutorial-cat-link">%2$s</a>',
															esc_url( $dnth_term_link ),
															esc_html( $dnth_category->name )
														);
													}
												}

												if ( ! empty( $dnth_category_links ) ) {
													echo '<div class="tutorial-categories dnth-tutorial-categories">' . implode( '', $dnth_category_links ) . '</div>';
												}
											}
											?>
											<h5 class="dnth-tutorial-card-title">
												<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
											</h5>

											<div class="dnth-tutorial-card-footer">
												<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
													<?php echo esc_html( get_the_date() ); ?>
												</time>
												<a href="<?php the_permalink(); ?>" class="dnth-tutorial-read-more">
													<?php esc_html_e( 'Watch Tutorial', 'devnahian' ); ?>
													<span aria-hidden="true">&rarr;</span>
												</a>
											</div>
										</div>
									</article>
								</div>
								<?php
							endwhile;

							if ( $dnth_tutorials_query->max_num_pages > 1 ) :
								?>
								<div class="col-12 dnth-pagination-col">
									<div class="pagination-main dnth-pagination-main">
										<?php
										echo wp_kses_post(
											paginate_links(
												array(
													'total'        => $dnth_tutorials_query->max_num_pages,
													'current'      => $dnth_paged,
													'prev_text'    => esc_html__( '&laquo; Previous', 'devnahian' ),
													'next_text'    => esc_html__( 'Next &raquo;', 'devnahian' ),
													'add_args'     => false,
													'add_fragment' => '',
												)
											)
										);
										?>
									</div>
								</div>
								<?php
							endif;

						else :
							get_template_part( 'template-parts/content', 'none' );
						endif;

						wp_reset_postdata();
						?>
					</div>
				</div>

				<div class="col-lg-4 dnth-tutorial-sidebar-col">
					<div class="dnth-tutorial-sidebar-sticky">
						<?php get_sidebar(); ?>
					</div>
				</div>
			</div>
		</div>
	</section>

</main><!-- #main -->

<?php
get_footer();