<?php
/**
 * Template Name: Template Tutorial
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! function_exists( 'dnth_get_youtube_thumbnail_from_url' ) ) {
	/**
	 * Extract YouTube video ID from common YouTube URL formats and return thumbnail URL.
	 *
	 * @param string $url YouTube video URL.
	 * @return string
	 */
	function dnth_get_youtube_thumbnail_from_url( $url ) {
		$url = trim( (string) $url );
		if ( '' === $url ) {
			return '';
		}

		$pattern = '/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|v\/|shorts\/|live\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/i';
		if ( preg_match( $pattern, $url, $matches ) && ! empty( $matches[1] ) ) {
			return 'https://i.ytimg.com/vi/' . $matches[1] . '/hqdefault.jpg';
		}

		return '';
	}
}

$selected_cat = isset( $_GET['tutorial_cat'] ) ? sanitize_title( wp_unslash( $_GET['tutorial_cat'] ) ) : '';
$paged        = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

$terms = get_terms(
	array(
		'taxonomy'   => 'tutorial_category',
		'hide_empty' => true,
	)
);

$query_args = array(
	'post_type'      => 'tutorial',
	'post_status'    => 'publish',
	'posts_per_page' => 9,
	'paged'          => $paged,
	'orderby'        => 'date',
	'order'          => 'DESC',
);

if ( '' !== $selected_cat ) {
	$query_args['tax_query'] = array(
		array(
			'taxonomy' => 'tutorial_category',
			'field'    => 'slug',
			'terms'    => $selected_cat,
		),
	);
}

$tutorials_query = new WP_Query( $query_args );
$page_url        = get_permalink();
?>

<main id="primary" class="site-main">

	<section class="dnth-tut-hero" aria-label="<?php esc_attr_e( 'Tutorials header and breadcrumb', 'devnahian' ); ?>">
		<div class="dnth-container dnth-tut-hero-inner">
			<nav class="dnth-tut-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'devnahian' ); ?></a>
				<span aria-hidden="true">/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'Step-by-step WordPress, Elementor, plugin, and web development tutorials with video walkthroughs and downloadable resources.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-tut-section">
		<div class="dnth-container">

			<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
				<div class="dnth-tut-filter-bar" aria-label="<?php esc_attr_e( 'Filter tutorials by category', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( $page_url ); ?>" class="dnth-tut-filter-link <?php echo '' === $selected_cat ? 'is-active' : ''; ?>">
						<?php esc_html_e( 'All Tutorials', 'devnahian' ); ?>
					</a>
					<?php foreach ( $terms as $term ) : ?>
						<?php
						$filter_url = add_query_arg( 'tutorial_cat', $term->slug, $page_url );
						$is_active  = ( $selected_cat === $term->slug );
						?>
						<a href="<?php echo esc_url( $filter_url ); ?>" class="dnth-tut-filter-link <?php echo $is_active ? 'is-active' : ''; ?>">
							<?php echo esc_html( $term->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if ( $tutorials_query->have_posts() ) : ?>
				<div class="dnth-tut-grid">
					<?php
					while ( $tutorials_query->have_posts() ) :
						$tutorials_query->the_post();
						$tut_id        = get_the_ID();
						$tut_url       = get_permalink( $tut_id );
						$youtube_url   = (string) get_post_meta( $tut_id, '_tutorial_youtube_url', true );
						$resource_url  = (string) get_post_meta( $tut_id, '_tutorial_resource_url', true );
						$tut_terms     = get_the_terms( $tut_id, 'tutorial_category' );
						$yt_thumb_url  = dnth_get_youtube_thumbnail_from_url( $youtube_url );
						$tut_title_alt = the_title_attribute( array( 'echo' => false ) );
						?>
						<article id="post-<?php echo (int) $tut_id; ?>" <?php post_class( 'dnth-tut-card' ); ?>>
							<div class="dnth-tut-cover">
								<a href="<?php echo esc_url( $tut_url ); ?>">
									<?php if ( has_post_thumbnail( $tut_id ) ) : ?>
										<?php
										echo wp_kses_post(
											get_the_post_thumbnail(
												$tut_id,
												'medium_large',
												array(
													'loading' => 'lazy',
													'alt'     => $tut_title_alt,
												)
											)
										);
										?>
									<?php elseif ( '' !== $yt_thumb_url ) : ?>
										<img
											src="<?php echo esc_url( $yt_thumb_url ); ?>"
											alt="<?php echo esc_attr( $tut_title_alt ); ?>"
											loading="lazy"
										>
									<?php endif; ?>
								</a>
								<?php if ( '' !== trim( $youtube_url ) ) : ?>
									<span class="dnth-tut-video-badge"><?php esc_html_e( 'YouTube Video', 'devnahian' ); ?></span>
								<?php endif; ?>
							</div>

							<div class="dnth-tut-body">
								<div class="dnth-tut-meta-top">
									<?php if ( ! empty( $tut_terms ) && ! is_wp_error( $tut_terms ) ) : ?>
										<?php foreach ( array_slice( $tut_terms, 0, 2 ) as $t_item ) : ?>
											<a href="<?php echo esc_url( add_query_arg( 'tutorial_cat', $t_item->slug, $page_url ) ); ?>" class="dnth-tut-cat">
												<?php echo esc_html( $t_item->name ); ?>
											</a>
										<?php endforeach; ?>
									<?php endif; ?>

									<?php if ( '' !== trim( $resource_url ) ) : ?>
										<span class="dnth-tut-res-badge"><?php esc_html_e( 'Resource Included', 'devnahian' ); ?></span>
									<?php endif; ?>
								</div>

								<h2 class="dnth-tut-title">
									<a href="<?php echo esc_url( $tut_url ); ?>"><?php the_title(); ?></a>
								</h2>

								<div class="dnth-tut-foot">
									<time datetime="<?php echo esc_attr( get_the_date( 'c', $tut_id ) ); ?>">
										<?php echo esc_html( get_the_date( '', $tut_id ) ); ?>
									</time>
									<a href="<?php echo esc_url( $tut_url ); ?>" class="dnth-tut-cta">
										<?php esc_html_e( 'Watch & Download', 'devnahian' ); ?> &rarr;
									</a>
								</div>
							</div>
						</article>
						<?php
					endwhile;
					?>
				</div>

				<?php if ( $tutorials_query->max_num_pages > 1 ) : ?>
					<nav class="dnth-tut-pagination" aria-label="<?php esc_attr_e( 'Tutorials pagination', 'devnahian' ); ?>">
						<?php
						echo wp_kses_post(
							paginate_links(
								array(
									'total'     => $tutorials_query->max_num_pages,
									'current'   => $paged,
									'prev_text' => esc_html__( 'Previous', 'devnahian' ),
									'next_text' => esc_html__( 'Next', 'devnahian' ),
								)
							)
						);
						?>
					</nav>
				<?php endif; ?>

			<?php else : ?>
				<?php get_template_part( 'template-parts/content', 'none' ); ?>
			<?php endif; ?>

			<?php wp_reset_postdata(); ?>

		</div>
	</section>

</main><!-- #main -->

<?php
get_footer();