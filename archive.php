<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package devnahian
 */

get_header();

$devnahian_archive_title = wp_strip_all_tags( get_the_archive_title() );
?>

<style>
	/* ==========================================================================
	   DNTH ARCHIVE TEMPLATE STYLES (ALIGNED WITH INDEX)
	   ========================================================================== */
	.dnth-page-hero {
		position: relative;
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(14, 165, 233, 0.16), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(99, 102, 241, 0.13), transparent 60%),
			linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 64px 0 56px;
		overflow: hidden;
	}

	[data-dnth-theme="dark"] .dnth-page-hero {
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(56, 189, 248, 0.18), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(129, 140, 248, 0.15), transparent 60%),
			linear-gradient(180deg, #0b1120 0%, #050811 100%);
	}

	.dnth-page-hero::before {
		content: "";
		position: absolute;
		inset: 0;
		background-image: radial-gradient(rgba(15, 23, 42, 0.085) 1px, transparent 1px);
		background-size: 24px 24px;
		mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		-webkit-mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		pointer-events: none;
	}

	[data-dnth-theme="dark"] .dnth-page-hero::before {
		background-image: radial-gradient(rgba(255, 255, 255, 0.065) 1px, transparent 1px);
	}

	.dnth-page-hero::after {
		content: "";
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		height: 1px;
		background: linear-gradient(90deg, transparent, rgba(14, 165, 233, 0.35), rgba(99, 102, 241, 0.35), transparent);
		pointer-events: none;
	}

	.dnth-page-hero-inner {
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

	.dnth-breadcrumb-sep {
		color: var(--dnth-border-strong, #cbd5e1);
		font-weight: 700;
	}

	.dnth-breadcrumb-current {
		color: var(--dnth-text-heading, #0f172a);
		font-weight: 700;
	}

	.dnth-page-hero h1 {
		font-size: clamp(30px, 4.2vw, 46px);
		font-weight: 800;
		letter-spacing: -0.9px;
		line-height: 1.15;
		margin: 0;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-page-hero .archive-description {
		margin: 0;
		max-width: 620px;
		font-size: 15.5px;
		line-height: 1.7;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-page-hero .archive-description p {
		margin: 0;
	}

	.dnth-index-section {
		padding: 68px 0 88px;
	}

	.dnth-index-layout {
		display: grid;
		grid-template-columns: minmax(0, 1fr) 340px;
		gap: 40px;
		align-items: start;
	}

	.dnth-index-grid {
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 26px;
	}

	.dnth-index-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 16px;
		overflow: hidden;
		display: flex;
		flex-direction: column;
		transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-index-card:hover {
		transform: translateY(-5px);
		border-color: var(--dnth-primary, #0ea5e9);
	}

	.dnth-index-cover {
		position: relative;
		aspect-ratio: 16 / 9;
		background: linear-gradient(135deg, #0b1120 0%, #0284c7 65%, #4f46e5 100%);
		overflow: hidden;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-index-cover img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
		transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-index-card:hover .dnth-index-cover img {
		transform: scale(1.03);
	}

	.dnth-index-body {
		padding: 22px;
		display: flex;
		flex-direction: column;
		flex: 1;
	}

	.dnth-index-cats {
		display: flex;
		flex-wrap: wrap;
		gap: 6px;
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		text-transform: uppercase;
		letter-spacing: 0.4px;
		color: var(--dnth-primary-dark, #0284c7);
		margin-bottom: 10px;
	}

	.dnth-index-cats a {
		display: inline-block;
		padding: 3px 9px;
		border-radius: 6px;
		background: var(--dnth-primary-soft, #e0f2fe);
		border: 1px solid var(--dnth-primary-border, #bae6fd);
		color: inherit;
		text-decoration: none;
		transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-index-cats a:hover {
		background: #0ea5e9;
		border-color: #0ea5e9;
		color: #ffffff;
	}

	.dnth-index-title {
		font-size: 18px;
		font-weight: 700;
		line-height: 1.38;
		letter-spacing: -0.25px;
		margin: 0 0 10px;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-index-title a {
		color: inherit;
		text-decoration: none;
		transition: color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-index-card:hover .dnth-index-title a {
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-index-excerpt {
		font-size: 14px;
		line-height: 1.65;
		color: var(--dnth-text-body, #475569);
		margin: 0 0 20px;
	}

	.dnth-index-excerpt p {
		margin: 0;
	}

	.dnth-index-meta {
		margin-top: auto;
		padding-top: 14px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		gap: 8px;
		font-size: 12px;
		font-weight: 600;
		color: var(--dnth-text-muted, #64748b);
	}

	.dnth-index-meta img {
		width: 26px;
		height: 26px;
		border-radius: 50%;
		object-fit: cover;
		display: block;
		border: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-index-meta a {
		color: var(--dnth-text-heading, #0f172a);
		text-decoration: none;
		transition: color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-index-meta a:hover {
		color: var(--dnth-primary-dark, #0284c7);
	}

	/* Pagination */
	.dnth-pagination {
		grid-column: 1 / -1;
		margin-top: 20px;
		display: flex;
		justify-content: center;
	}

	.dnth-pagination .nav-links {
		display: flex;
		align-items: center;
		flex-wrap: wrap;
		gap: 8px;
	}

	.dnth-pagination .page-numbers {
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

	.dnth-pagination .page-numbers:hover,
	.dnth-pagination .page-numbers.current {
		background: linear-gradient(135deg, #0ea5e9, #3b82f6);
		border-color: transparent;
		color: #ffffff;
	}

	/* Sidebar Styling (Same as Index) */
	.dnth-sidebar {
		display: flex;
		flex-direction: column;
		gap: 22px;
	}

	.dnth-sidebar .widget {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 16px;
		padding: 22px;
	}

	.dnth-sidebar .widget-title {
		font-size: 15.5px;
		font-weight: 700;
		letter-spacing: -0.2px;
		margin: 0 0 14px;
		padding-bottom: 10px;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-sidebar .widget ul {
		list-style: none;
		margin: 0;
		padding: 0;
		display: flex;
		flex-direction: column;
		gap: 10px;
		font-size: 14px;
	}

	.dnth-sidebar .widget a {
		color: var(--dnth-text-body, #475569);
		text-decoration: none;
		transition: color 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-sidebar .widget a:hover {
		color: var(--dnth-primary-dark, #0284c7);
	}

	@media (max-width: 1024px) {
		.dnth-index-layout {
			grid-template-columns: 1fr;
			gap: 32px;
		}
	}

	@media (max-width: 768px) {
		.dnth-page-hero {
			padding: 44px 0 38px;
		}
		.dnth-index-section {
			padding: 48px 0 68px;
		}
	}

	@media (max-width: 600px) {
		.dnth-index-grid {
			grid-template-columns: 1fr;
			gap: 20px;
		}
	}
</style>

<main id="primary" class="site-main">

	<section class="dnth-page-hero" aria-label="<?php esc_attr_e( 'Archive breadcrumb and page header', 'devnahian' ); ?>">
		<div class="dnth-container dnth-page-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current"><?php echo esc_html( $devnahian_archive_title ); ?></span>
			</nav>
			<h1><?php echo esc_html( $devnahian_archive_title ); ?></h1>
			<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
		</div>
	</section>

	<section class="dnth-index-section">
		<div class="dnth-container">
			<div class="dnth-index-layout">
				<div class="dnth-index-grid">
					<?php
					if ( have_posts() ) :

						while ( have_posts() ) :
							the_post();
							$post_id     = get_the_ID();
							$post_type   = get_post_type( $post_id );
							$author_id   = (int) get_the_author_meta( 'ID' );
							$avatar_url  = get_avatar_url( $author_id, array( 'size' => 52 ) );
							$author_name = get_the_author_meta( 'display_name', $author_id );
							$card_text   = '';

							if ( 'projects' === $post_type ) {
								$proj_desc = (string) get_post_meta( $post_id, '_project_description', true );
								if ( '' !== trim( $proj_desc ) ) {
									$card_text = wp_trim_words( $proj_desc, 20, '...' );
								}
							} elseif ( has_excerpt( $post_id ) ) {
								$card_text = wp_trim_words( get_the_excerpt( $post_id ), 20, '...' );
							}
							?>
							<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-index-card' ); ?>>
								<?php if ( has_post_thumbnail( $post_id ) ) : ?>
									<div class="dnth-index-cover">
										<a href="<?php the_permalink(); ?>">
											<?php
											the_post_thumbnail(
												'medium_large',
												array(
													'loading' => 'lazy',
													'alt'     => the_title_attribute( array( 'echo' => false ) ),
												)
											);
											?>
										</a>
									</div>
								<?php endif; ?>

								<div class="dnth-index-body">
									<?php if ( 'post' === $post_type && has_category( '', $post_id ) ) : ?>
										<div class="dnth-index-cats">
											<?php the_category( ' ' ); ?>
										</div>
									<?php elseif ( 'tutorial' === $post_type ) : ?>
										<?php
										$tut_terms = get_the_term_list( $post_id, 'tutorial_category', '<div class="dnth-index-cats">', '', '</div>' );
										if ( $tut_terms && ! is_wp_error( $tut_terms ) ) {
											echo wp_kses_post( $tut_terms );
										}
										?>
									<?php endif; ?>

									<h2 class="dnth-index-title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h2>

									<?php if ( '' !== $card_text ) : ?>
										<div class="dnth-index-excerpt">
											<p><?php echo esc_html( $card_text ); ?></p>
										</div>
									<?php endif; ?>

									<div class="dnth-index-meta">
										<?php if ( $avatar_url ) : ?>
											<img
												src="<?php echo esc_url( $avatar_url ); ?>"
												alt="<?php echo esc_attr( $author_name ); ?>"
												width="26"
												height="26"
												loading="lazy"
											/>
										<?php endif; ?>
										<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
											<?php echo esc_html( $author_name ); ?>
										</a>
										<span aria-hidden="true">&bull;</span>
										<span><?php echo esc_html( get_the_date() ); ?></span>
									</div>
								</div>
							</article>
							<?php
						endwhile;

						$pagination = get_the_posts_pagination(
							array(
								'prev_text' => esc_html__( 'Previous', 'devnahian' ),
								'next_text' => esc_html__( 'Next', 'devnahian' ),
							)
						);
						if ( $pagination ) :
							?>
							<div class="dnth-pagination">
								<?php echo wp_kses_post( $pagination ); ?>
							</div>
							<?php
						endif;

					else :

						get_template_part( 'template-parts/content', 'none' );

					endif;
					?>
				</div>

				<aside class="dnth-sidebar" aria-label="<?php esc_attr_e( 'Archive Sidebar', 'devnahian' ); ?>">
					<?php get_sidebar(); ?>
				</aside>
			</div>
		</div>
	</section>

</main><!-- #main -->

<?php
get_footer();