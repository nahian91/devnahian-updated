<?php
/**
 * Template Name: Template Tutorial
 *
 * @package devnahian
 */

get_header();

$selected_cat = isset( $_GET['tutorial_cat'] ) ? sanitize_title( wp_unslash( $_GET['tutorial_cat'] ) ) : '';
$paged        = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );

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

<style>
	/* ==========================================================================
	   DNTH TEMPLATE TUTORIAL STYLES
	   ========================================================================== */
	.dnth-tut-hero {
		position: relative;
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(14, 165, 233, 0.16), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(99, 102, 241, 0.13), transparent 60%),
			linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 60px 0 52px;
		overflow: hidden;
	}

	[data-dnth-theme="dark"] .dnth-tut-hero {
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(56, 189, 248, 0.18), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(129, 140, 248, 0.15), transparent 60%),
			linear-gradient(180deg, #0b1120 0%, #050811 100%);
	}

	.dnth-tut-hero-inner {
		position: relative;
		z-index: 2;
		max-width: 780px;
		margin: 0 auto;
		display: flex;
		flex-direction: column;
		align-items: center;
		text-align: center;
		gap: 16px;
	}

	.dnth-tut-breadcrumb {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		flex-wrap: wrap;
		gap: 8px;
		padding: 6px 14px;
		border-radius: 999px;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		font-size: 12.5px;
		font-weight: 600;
		color: var(--dnth-text-muted, #64748b);
	}

	[data-dnth-theme="dark"] .dnth-tut-breadcrumb {
		background: rgba(17, 24, 39, 0.85);
		border-color: rgba(255, 255, 255, 0.12);
	}

	.dnth-tut-breadcrumb a {
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
	}

	.dnth-tut-hero h1 {
		margin: 0;
		font-size: clamp(30px, 4.4vw, 46px);
		font-weight: 800;
		letter-spacing: -0.9px;
		line-height: 1.15;
		color: var(--dnth-text-heading, #0f172a);
	}

	[data-dnth-theme="dark"] .dnth-tut-hero h1 {
		color: #f8fafc;
	}

	.dnth-tut-hero p {
		margin: 0;
		max-width: 600px;
		font-size: 15.5px;
		line-height: 1.7;
		color: var(--dnth-text-body, #475569);
	}

	[data-dnth-theme="dark"] .dnth-tut-hero p {
		color: #cbd5e1;
	}

	.dnth-tut-section {
		padding: 56px 0 84px;
		background: var(--dnth-bg-page, #f8fafc);
	}

	[data-dnth-theme="dark"] .dnth-tut-section {
		background: var(--dnth-bg-page, #050811);
	}

	.dnth-tut-filter-bar {
		display: flex;
		flex-wrap: wrap;
		gap: 8px;
		margin-bottom: 32px;
	}

	.dnth-tut-filter-link {
		display: inline-flex;
		align-items: center;
		padding: 7px 14px;
		border-radius: 999px;
		font-size: 13px;
		font-weight: 700;
		text-decoration: none;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-body, #475569);
		transition: all 0.2s ease;
	}

	[data-dnth-theme="dark"] .dnth-tut-filter-link {
		background: #0f172a;
		border-color: rgba(255, 255, 255, 0.12);
		color: #cbd5e1;
	}

	.dnth-tut-filter-link:hover,
	.dnth-tut-filter-link.is-active {
		background: linear-gradient(135deg, #0ea5e9, #3b82f6);
		border-color: transparent;
		color: #ffffff;
	}

	.dnth-tut-grid {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 24px;
	}

	.dnth-tut-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 16px;
		overflow: hidden;
		display: flex;
		flex-direction: column;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	[data-dnth-theme="dark"] .dnth-tut-card {
		background: #0f172a;
		border-color: rgba(255, 255, 255, 0.1);
	}

	.dnth-tut-card:hover {
		transform: translateY(-4px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-tut-cover {
		position: relative;
		aspect-ratio: 16 / 9;
		background: linear-gradient(135deg, #0b1120 0%, #0284c7 65%, #4f46e5 100%);
		overflow: hidden;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-tut-cover img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
		transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-tut-card:hover .dnth-tut-cover img {
		transform: scale(1.04);
	}

	.dnth-tut-video-badge {
		position: absolute;
		right: 10px;
		bottom: 10px;
		padding: 4px 9px;
		border-radius: 6px;
		background: rgba(5, 8, 17, 0.85);
		color: #38bdf8;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 700;
	}

	.dnth-tut-body {
		padding: 20px 22px;
		display: flex;
		flex-direction: column;
		flex: 1;
	}

	.dnth-tut-meta-top {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		gap: 6px;
		margin-bottom: 10px;
	}

	.dnth-tut-cat {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 700;
		padding: 3px 9px;
		border-radius: 6px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
	}

	.dnth-tut-res-badge {
		font-family: 'JetBrains Mono', monospace;
		font-size: 10.5px;
		font-weight: 700;
		padding: 3px 8px;
		border-radius: 6px;
		background: rgba(16, 185, 129, 0.12);
		color: #059669;
	}

	[data-dnth-theme="dark"] .dnth-tut-res-badge {
		color: #34d399;
	}

	.dnth-tut-title {
		margin: 0 0 10px;
		font-size: 18px;
		font-weight: 700;
		line-height: 1.38;
		color: var(--dnth-text-heading, #0f172a);
	}

	[data-dnth-theme="dark"] .dnth-tut-title {
		color: #f8fafc;
	}

	.dnth-tut-title a {
		color: inherit;
		text-decoration: none;
	}

	.dnth-tut-card:hover .dnth-tut-title a {
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-tut-foot {
		margin-top: auto;
		padding-top: 14px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		display: flex;
		align-items: center;
		justify-content: space-between;
		font-size: 12.5px;
		color: var(--dnth-text-muted, #64748b);
	}

	[data-dnth-theme="dark"] .dnth-tut-foot {
		border-top-color: rgba(255, 255, 255, 0.1);
		color: #94a3b8;
	}

	.dnth-tut-cta {
		font-weight: 700;
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
	}

	.dnth-tut-pagination {
		margin-top: 44px;
		display: flex;
		justify-content: center;
		flex-wrap: wrap;
		gap: 8px;
	}

	.dnth-tut-pagination .page-numbers {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		min-width: 40px;
		height: 40px;
		padding: 0 14px;
		border-radius: 10px;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-heading, #0f172a);
		font-size: 13.5px;
		font-weight: 700;
		text-decoration: none;
	}

	.dnth-tut-pagination .page-numbers:hover,
	.dnth-tut-pagination .page-numbers.current {
		background: linear-gradient(135deg, #0ea5e9, #3b82f6);
		border-color: transparent;
		color: #ffffff;
	}

	@media (max-width: 992px) {
		.dnth-tut-grid {
			grid-template-columns: repeat(2, minmax(0, 1fr));
		}
	}

	@media (max-width: 600px) {
		.dnth-tut-grid {
			grid-template-columns: 1fr;
			gap: 18px;
		}
	}
</style>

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
						$tut_id       = get_the_ID();
						$tut_url      = get_permalink( $tut_id );
						$youtube_url  = (string) get_post_meta( $tut_id, '_tutorial_youtube_url', true );
						$resource_url = (string) get_post_meta( $tut_id, '_tutorial_resource_url', true );
						$tut_terms    = get_the_terms( $tut_id, 'tutorial_category' );
						?>
						<article id="post-<?php echo (int) $tut_id; ?>" <?php post_class( 'dnth-tut-card' ); ?>>
							<div class="dnth-tut-cover">
								<a href="<?php echo esc_url( $tut_url ); ?>">
									<?php if ( has_post_thumbnail( $tut_id ) ) : ?>
										<?php
										echo get_the_post_thumbnail(
											$tut_id,
											'medium_large',
											array(
												'loading' => 'lazy',
												'alt'     => the_title_attribute( array( 'echo' => false ) ),
											)
										);
										?>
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