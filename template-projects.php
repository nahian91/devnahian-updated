<?php
/**
 * Template Name: Template Projects
 *
 * @package devnahian
 */

get_header();
?>

<style>
	/* ==========================================================================
	   DNTH PROJECTS TEMPLATE STYLES
	   ========================================================================== */
	.dnth-projects-hero {
		position: relative;
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(14, 165, 233, 0.16), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(99, 102, 241, 0.13), transparent 60%),
			linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 60px 0 52px;
		overflow: hidden;
	}

	[data-dnth-theme="dark"] .dnth-projects-hero {
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(56, 189, 248, 0.18), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(129, 140, 248, 0.15), transparent 60%),
			linear-gradient(180deg, #0b1120 0%, #050811 100%);
	}

	.dnth-projects-hero::before {
		content: "";
		position: absolute;
		inset: 0;
		background-image: radial-gradient(rgba(15, 23, 42, 0.085) 1px, transparent 1px);
		background-size: 24px 24px;
		mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		-webkit-mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		pointer-events: none;
	}

	[data-dnth-theme="dark"] .dnth-projects-hero::before {
		background-image: radial-gradient(rgba(255, 255, 255, 0.065) 1px, transparent 1px);
	}

	.dnth-projects-hero::after {
		content: "";
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		height: 1px;
		background: linear-gradient(90deg, transparent, rgba(14, 165, 233, 0.35), rgba(99, 102, 241, 0.35), transparent);
		pointer-events: none;
	}

	.dnth-projects-hero-inner {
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

	.dnth-breadcrumb {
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

	[data-dnth-theme="dark"] .dnth-breadcrumb {
		background: rgba(17, 24, 39, 0.85);
		border-color: rgba(255, 255, 255, 0.12);
	}

	.dnth-breadcrumb a {
		display: inline-flex;
		align-items: center;
		gap: 5px;
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
		transition: color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-breadcrumb a:hover {
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-projects-hero h1 {
		font-size: clamp(30px, 4.4vw, 46px);
		font-weight: 800;
		letter-spacing: -0.9px;
		line-height: 1.15;
		margin: 0;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-projects-hero p {
		margin: 0;
		max-width: 600px;
		font-size: 15.5px;
		line-height: 1.7;
		color: var(--dnth-text-body, #475569);
	}

	/* Projects Grid Section */
	.dnth-projects-section {
		padding: 64px 0 84px;
	}

	.dnth-projects-grid {
		display: grid;
		grid-template-columns: repeat(3, minmax(0, 1fr));
		gap: 26px;
	}

	.dnth-project-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 16px;
		overflow: hidden;
		display: flex;
		flex-direction: column;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-project-card:hover {
		transform: translateY(-5px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-project-cover {
		position: relative;
		aspect-ratio: 16 / 10;
		background: linear-gradient(135deg, #0b1120 0%, #0284c7 65%, #4f46e5 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		overflow: hidden;
	}

	.dnth-project-cover img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
		transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-project-card:hover .dnth-project-cover img {
		transform: scale(1.04);
	}

	.dnth-project-cover-placeholder {
		width: 100%;
		height: 100%;
		display: flex;
		align-items: center;
		justify-content: center;
		color: rgba(255, 255, 255, 0.85);
		font-family: 'JetBrains Mono', monospace;
		font-size: 13px;
		font-weight: 600;
		padding: 20px;
		text-align: center;
	}

	.dnth-project-body {
		padding: 22px;
		display: flex;
		flex-direction: column;
		flex: 1;
	}

	.dnth-project-meta-top {
		display: flex;
		flex-wrap: wrap;
		align-items: center;
		gap: 8px;
		margin-bottom: 10px;
	}

	.dnth-project-tag {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 0.4px;
		padding: 3px 9px;
		border-radius: 6px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-project-version {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		padding: 3px 8px;
		border-radius: 6px;
		background: var(--dnth-bg-muted, #f1f5f9);
		color: var(--dnth-text-muted, #64748b);
	}

	.dnth-project-title {
		font-size: 18px;
		font-weight: 700;
		line-height: 1.38;
		letter-spacing: -0.25px;
		margin: 0 0 10px;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-project-title a {
		color: inherit;
		text-decoration: none;
		transition: color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-project-card:hover .dnth-project-title a {
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-project-excerpt {
		font-size: 14px;
		line-height: 1.65;
		color: var(--dnth-text-body, #475569);
		margin: 0 0 14px;
	}

	.dnth-project-tech-list {
		display: flex;
		flex-wrap: wrap;
		gap: 6px;
		margin: 0 0 14px;
		padding: 0;
		list-style: none;
	}

	.dnth-project-tech-item {
		font-size: 11.5px;
		font-weight: 600;
		padding: 3px 8px;
		border-radius: 6px;
		background: var(--dnth-bg-muted, #f1f5f9);
		color: var(--dnth-text-body, #475569);
	}

	.dnth-project-features-preview {
		margin: 0 0 18px;
		padding: 0 0 0 16px;
		font-size: 13px;
		line-height: 1.55;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-project-features-preview li {
		margin-bottom: 4px;
	}

	.dnth-project-foot {
		margin-top: auto;
		padding-top: 14px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		display: flex;
		align-items: center;
		justify-content: space-between;
		gap: 10px;
	}

	.dnth-project-details-btn {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		gap: 7px;
		width: 100%;
		min-height: 40px;
		padding: 8px 16px;
		border-radius: 10px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		color: var(--dnth-primary-dark, #0284c7);
		font-size: 13.5px;
		font-weight: 700;
		text-decoration: none;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-project-card:hover .dnth-project-details-btn,
	.dnth-project-details-btn:hover {
		background: linear-gradient(135deg, #0ea5e9, #3b82f6);
		border-color: transparent;
		color: #ffffff;
	}

	/* Pagination */
	.dnth-projects-pagination {
		margin-top: 44px;
		display: flex;
		justify-content: center;
		align-items: center;
		flex-wrap: wrap;
		gap: 8px;
	}

	.dnth-projects-pagination .page-numbers {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		min-width: 42px;
		height: 42px;
		padding: 0 15px;
		border-radius: 10px;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-heading, #0f172a);
		font-size: 13.5px;
		font-weight: 700;
		text-decoration: none;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-projects-pagination .page-numbers:hover,
	.dnth-projects-pagination .page-numbers.current {
		background: linear-gradient(135deg, #0ea5e9, #3b82f6);
		border-color: transparent;
		color: #ffffff;
	}

	@media (max-width: 1024px) {
		.dnth-projects-grid {
			grid-template-columns: repeat(2, minmax(0, 1fr));
		}
	}

	@media (max-width: 768px) {
		.dnth-projects-hero {
			padding: 44px 0 38px;
		}
		.dnth-projects-section {
			padding: 44px 0 68px;
		}
	}

	@media (max-width: 600px) {
		.dnth-projects-grid {
			grid-template-columns: 1fr;
			gap: 20px;
		}
	}
</style>

<main id="primary" class="site-main">

	<section class="dnth-projects-hero" aria-label="<?php esc_attr_e( 'Projects page header and breadcrumb', 'devnahian' ); ?>">
		<div class="dnth-container dnth-projects-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span aria-hidden="true">/</span>
				<span><?php the_title(); ?></span>
			</nav>
			<h1><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'A showcase of custom WordPress themes, plugins, WooCommerce stores, and client web applications.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-projects-section">
		<div class="dnth-container">
			<?php
			$paged = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );

			$args = array(
				'post_type'      => 'projects',
				'post_status'    => 'publish',
				'posts_per_page' => 20,
				'paged'          => $paged,
				'orderby'        => 'date',
				'order'          => 'DESC',
			);

			$projects_query = new WP_Query( $args );

			if ( $projects_query->have_posts() ) :
				?>
				<div class="dnth-projects-grid">
					<?php
					while ( $projects_query->have_posts() ) :
						$projects_query->the_post();
						$project_id  = get_the_ID();
						$details_url = get_permalink( $project_id );
						$description = (string) get_post_meta( $project_id, '_project_description', true );
						$version     = (string) get_post_meta( $project_id, '_project_version', true );
						$tech_stack  = get_post_meta( $project_id, '_project_tech_stack', true );
						$features    = get_post_meta( $project_id, '_project_features', true );
						$tag_label   = __( 'Web Project', 'devnahian' );
						?>
						<article id="post-<?php echo (int) $project_id; ?>" <?php post_class( 'dnth-project-card' ); ?>>
							<div class="dnth-project-cover">
								<a href="<?php echo esc_url( $details_url ); ?>">
									<?php if ( has_post_thumbnail( $project_id ) ) : ?>
										<?php
										echo get_the_post_thumbnail(
											$project_id,
											'medium_large',
											array(
												'loading' => 'lazy',
												'alt'     => the_title_attribute( array( 'echo' => false ) ),
											)
										);
										?>
									<?php else : ?>
										<div class="dnth-project-cover-placeholder"><?php the_title(); ?></div>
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

				<?php if ( $projects_query->max_num_pages > 1 ) : ?>
					<nav class="dnth-projects-pagination" aria-label="<?php esc_attr_e( 'Projects pagination', 'devnahian' ); ?>">
						<?php
						echo wp_kses_post(
							paginate_links(
								array(
									'total'     => $projects_query->max_num_pages,
									'current'   => $paged,
									'prev_text' => esc_html__( 'Previous', 'devnahian' ),
									'next_text' => esc_html__( 'Next', 'devnahian' ),
								)
							)
						);
						?>
					</nav>
				<?php endif; ?>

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