<?php
/**
 * The template for displaying single project items
 *
 * @package devnahian
 */

get_header();

$post_id      = get_the_ID();
$proj_stack   = get_post_meta( $post_id, 'project_stack', true );
$proj_live    = get_post_meta( $post_id, 'project_live_url', true );
$proj_repo    = get_post_meta( $post_id, 'project_repo_url', true );
$proj_client  = get_post_meta( $post_id, 'project_client', true );
$proj_year    = get_post_meta( $post_id, 'project_year', true );
$proj_summary = get_post_meta( $post_id, 'project_summary', true );

$stack_tags = array();
if ( is_string( $proj_stack ) && '' !== trim( $proj_stack ) ) {
	$stack_tags = array_filter( array_map( 'trim', explode( ',', $proj_stack ) ) );
}

$taxonomy_terms = array();
foreach ( get_object_taxonomies( get_post_type(), 'names' ) as $tax_name ) {
	$terms = get_the_terms( $post_id, $tax_name );
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$taxonomy_terms[] = $term->name;
		}
	}
}
$all_tags = array_unique( array_merge( $stack_tags, $taxonomy_terms ) );

$archive_url   = get_post_type_archive_link( get_post_type() );
$archive_url   = $archive_url ? $archive_url : home_url( '/#dnth-projects' );
$contact_phone = get_theme_mod( 'dnth_contact_phone', '+880 1686-195607' );
$contact_email = get_theme_mod( 'dnth_contact_email', 'nahiansylhet@gmail.com' );
$contact_wa    = get_theme_mod( 'dnth_contact_whatsapp', 'https://wa.me/8801686195607' );
?>

<style>
	/* ==========================================================================
	   DNTH SINGLE PROJECT STYLES (LIGHT DEFAULT + DARK THEME, ZERO SHADOWS)
	   ========================================================================== */
	.dnth-single-hero {
		position: relative;
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(14, 165, 233, 0.16), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(99, 102, 241, 0.13), transparent 60%),
			linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 56px 0 48px;
		overflow: hidden;
	}

	[data-dnth-theme="dark"] .dnth-single-hero {
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(56, 189, 248, 0.18), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(129, 140, 248, 0.15), transparent 60%),
			linear-gradient(180deg, #0b1120 0%, #050811 100%);
	}

	.dnth-single-hero::before {
		content: "";
		position: absolute;
		inset: 0;
		background-image: radial-gradient(rgba(15, 23, 42, 0.085) 1px, transparent 1px);
		background-size: 24px 24px;
		mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		-webkit-mask-image: linear-gradient(to bottom, #000 15%, transparent 95%);
		pointer-events: none;
	}

	[data-dnth-theme="dark"] .dnth-single-hero::before {
		background-image: radial-gradient(rgba(255, 255, 255, 0.065) 1px, transparent 1px);
	}

	.dnth-single-hero::after {
		content: "";
		position: absolute;
		left: 0;
		right: 0;
		bottom: 0;
		height: 1px;
		background: linear-gradient(90deg, transparent, rgba(14, 165, 233, 0.35), rgba(99, 102, 241, 0.35), transparent);
		pointer-events: none;
	}

	.dnth-single-hero-inner {
		position: relative;
		z-index: 2;
		max-width: 860px;
		margin: 0 auto;
		display: flex;
		flex-direction: column;
		align-items: center;
		text-align: center;
		gap: 16px;
	}

	.dnth-single-breadcrumb {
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

	[data-dnth-theme="dark"] .dnth-single-breadcrumb {
		background: rgba(17, 24, 39, 0.85);
		border-color: rgba(255, 255, 255, 0.12);
	}

	.dnth-single-breadcrumb a {
		display: inline-flex;
		align-items: center;
		gap: 5px;
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: none;
	}

	.dnth-single-breadcrumb a:hover {
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-single-hero h1 {
		margin: 0;
		font-size: clamp(28px, 4.4vw, 46px);
		font-weight: 800;
		letter-spacing: -0.9px;
		line-height: 1.15;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-single-lead {
		margin: 0;
		max-width: 640px;
		font-size: 15.5px;
		line-height: 1.7;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-single-hero-actions {
		display: flex;
		flex-wrap: wrap;
		justify-content: center;
		gap: 10px;
		margin-top: 4px;
	}

	/* Main Two-Column Content */
	.dnth-single-wrap {
		padding: 52px 0 84px;
	}

	.dnth-single-grid {
		display: grid;
		grid-template-columns: minmax(0, 1fr) 340px;
		gap: 32px;
		align-items: start;
	}

	.dnth-single-main {
		display: flex;
		flex-direction: column;
		gap: 24px;
	}

	.dnth-single-cover {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 20px;
		overflow: hidden;
	}

	.dnth-single-cover img {
		width: 100%;
		height: auto;
		max-height: 520px;
		object-fit: cover;
		display: block;
	}

	.dnth-single-article {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 20px;
		padding: 32px;
		color: var(--dnth-text-body, #475569);
		font-size: 15.5px;
		line-height: 1.8;
	}

	.dnth-single-article h2,
	.dnth-single-article h3,
	.dnth-single-article h4 {
		color: var(--dnth-text-heading, #0f172a);
		margin-top: 28px;
		margin-bottom: 12px;
		letter-spacing: -0.3px;
	}

	.dnth-single-article h2:first-child,
	.dnth-single-article h3:first-child {
		margin-top: 0;
	}

	.dnth-single-article pre,
	.dnth-single-article code {
		font-family: 'JetBrains Mono', monospace;
	}

	.dnth-single-article pre {
		background: #0b1120;
		color: #e2e8f0;
		padding: 16px 18px;
		border-radius: 12px;
		border: 1px solid rgba(255, 255, 255, 0.1);
		overflow-x: auto;
		font-size: 12.5px;
		line-height: 1.7;
	}

	/* Sidebar */
	.dnth-single-sidebar {
		position: sticky;
		top: 96px;
		display: flex;
		flex-direction: column;
		gap: 20px;
	}

	.dnth-single-card {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 18px;
		padding: 24px;
	}

	.dnth-single-card-title {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 700;
		text-transform: uppercase;
		letter-spacing: 0.7px;
		color: var(--dnth-primary-dark, #0284c7);
		margin: 0 0 16px;
	}

	.dnth-spec-list {
		list-style: none;
		margin: 0;
		padding: 0;
		display: flex;
		flex-direction: column;
		gap: 12px;
	}

	.dnth-spec-row {
		display: flex;
		align-items: baseline;
		justify-content: space-between;
		gap: 12px;
		padding-bottom: 12px;
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		font-size: 13.5px;
	}

	.dnth-spec-row:last-child {
		padding-bottom: 0;
		border-bottom: none;
	}

	.dnth-spec-label {
		color: var(--dnth-text-muted, #64748b);
		font-weight: 600;
	}

	.dnth-spec-value {
		color: var(--dnth-text-heading, #0f172a);
		font-weight: 700;
		text-align: right;
	}

	.dnth-single-tags {
		display: flex;
		flex-wrap: wrap;
		gap: 7px;
		margin-top: 16px;
		padding-top: 16px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
	}

	.dnth-single-tag {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 600;
		padding: 4px 10px;
		border-radius: 7px;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border: 1px solid var(--dnth-border, #e2e8f0);
		color: var(--dnth-text-body, #475569);
	}

	.dnth-sidebar-cta-copy {
		font-size: 14px;
		line-height: 1.65;
		color: var(--dnth-text-body, #475569);
		margin: 0 0 16px;
	}

	.dnth-sidebar-actions {
		display: flex;
		flex-direction: column;
		gap: 10px;
	}

	.dnth-sidebar-actions .dnth-btn {
		width: 100%;
	}

	/* Prev / Next Project Navigation */
	.dnth-post-nav {
		margin-top: 28px;
		display: grid;
		grid-template-columns: repeat(2, minmax(0, 1fr));
		gap: 16px;
	}

	.dnth-post-nav-link {
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 16px;
		padding: 18px 20px;
		text-decoration: none;
		color: inherit;
		display: flex;
		flex-direction: column;
		gap: 4px;
		transition: border-color 0.2s cubic-bezier(0.22, 1, 0.36, 1), transform 0.2s cubic-bezier(0.22, 1, 0.36, 1);
	}

	.dnth-post-nav-link:hover {
		border-color: var(--dnth-primary, #0ea5e9);
		transform: translateY(-2px);
	}

	.dnth-post-nav-link.is-next {
		text-align: right;
	}

	.dnth-post-nav-dir {
		font-family: 'JetBrains Mono', monospace;
		font-size: 11px;
		font-weight: 700;
		text-transform: uppercase;
		color: var(--dnth-primary-dark, #0284c7);
	}

	.dnth-post-nav-title {
		font-size: 14.5px;
		font-weight: 700;
		color: var(--dnth-text-heading, #0f172a);
	}

	@media (max-width: 960px) {
		.dnth-single-grid {
			grid-template-columns: 1fr;
			gap: 24px;
		}
		.dnth-single-sidebar {
			position: static;
		}
	}

	@media (max-width: 640px) {
		.dnth-single-hero {
			padding: 40px 0 34px;
		}
		.dnth-single-wrap {
			padding: 36px 0 68px;
		}
		.dnth-single-article,
		.dnth-single-card {
			padding: 20px 18px;
		}
		.dnth-post-nav {
			grid-template-columns: 1fr;
		}
		.dnth-post-nav-link.is-next {
			text-align: left;
		}
	}
</style>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$lead_text = $proj_summary ? $proj_summary : get_the_excerpt();
		$prev_post = get_previous_post();
		$next_post = get_next_post();
		?>

		<section class="dnth-single-hero" aria-label="<?php esc_attr_e( 'Project Header and Breadcrumb', 'devnahian' ); ?>">
			<div class="dnth-container dnth-single-hero-inner">
				<nav class="dnth-single-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
					</a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( $archive_url ); ?>">
						<span><?php esc_html_e( 'Projects', 'devnahian' ); ?></span>
					</a>
					<span aria-hidden="true">/</span>
					<span><?php the_title(); ?></span>
				</nav>

				<h1><?php the_title(); ?></h1>

				<?php if ( $lead_text ) : ?>
					<p class="dnth-single-lead"><?php echo esc_html( wp_strip_all_tags( $lead_text ) ); ?></p>
				<?php endif; ?>

				<?php if ( $proj_live || $proj_repo ) : ?>
					<div class="dnth-single-hero-actions">
						<?php if ( $proj_live ) : ?>
							<a href="<?php echo esc_url( $proj_live ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-primary">
								<?php esc_html_e( 'View Live Project', 'devnahian' ); ?> &nearr;
							</a>
						<?php endif; ?>
						<?php if ( $proj_repo ) : ?>
							<a href="<?php echo esc_url( $proj_repo ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-outline">
								<?php esc_html_e( 'Source / Repository', 'devnahian' ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<div class="dnth-single-wrap">
			<div class="dnth-container">
				<div class="dnth-single-grid">
					<div class="dnth-single-main">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="dnth-single-cover">
								<?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
							</div>
						<?php endif; ?>

						<article id="post-<?php the_ID(); ?>" <?php post_class( 'dnth-single-article' ); ?>>
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'devnahian' ),
									'after'  => '</div>',
								)
							);
							?>
						</article>

						<?php if ( $prev_post || $next_post ) : ?>
							<nav class="dnth-post-nav" aria-label="<?php esc_attr_e( 'Project Navigation', 'devnahian' ); ?>">
								<?php if ( $prev_post ) : ?>
									<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="dnth-post-nav-link">
										<span class="dnth-post-nav-dir">&larr; <?php esc_html_e( 'Previous Project', 'devnahian' ); ?></span>
										<span class="dnth-post-nav-title"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
									</a>
								<?php else : ?>
									<span></span>
								<?php endif; ?>

								<?php if ( $next_post ) : ?>
									<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="dnth-post-nav-link is-next">
										<span class="dnth-post-nav-dir"><?php esc_html_e( 'Next Project', 'devnahian' ); ?> &rarr;</span>
										<span class="dnth-post-nav-title"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
									</a>
								<?php endif; ?>
							</nav>
						<?php endif; ?>
					</div>

					<aside class="dnth-single-sidebar" aria-label="<?php esc_attr_e( 'Project Details', 'devnahian' ); ?>">
						<div class="dnth-single-card">
							<h2 class="dnth-single-card-title"><?php esc_html_e( 'Project Overview', 'devnahian' ); ?></h2>
							<ul class="dnth-spec-list">
								<?php if ( $proj_client ) : ?>
									<li class="dnth-spec-row">
										<span class="dnth-spec-label"><?php esc_html_e( 'Client', 'devnahian' ); ?></span>
										<span class="dnth-spec-value"><?php echo esc_html( $proj_client ); ?></span>
									</li>
								<?php endif; ?>

								<li class="dnth-spec-row">
									<span class="dnth-spec-label"><?php esc_html_e( 'Published', 'devnahian' ); ?></span>
									<span class="dnth-spec-value"><?php echo esc_html( $proj_year ? $proj_year : get_the_date() ); ?></span>
								</li>

								<?php if ( $proj_stack ) : ?>
									<li class="dnth-spec-row">
										<span class="dnth-spec-label"><?php esc_html_e( 'Stack', 'devnahian' ); ?></span>
										<span class="dnth-spec-value"><?php echo esc_html( $proj_stack ); ?></span>
									</li>
								<?php endif; ?>
							</ul>

							<?php if ( ! empty( $all_tags ) ) : ?>
								<div class="dnth-single-tags">
									<?php foreach ( $all_tags as $tag_item ) : ?>
										<span class="dnth-single-tag"><?php echo esc_html( $tag_item ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>

						<div class="dnth-single-card">
							<h2 class="dnth-single-card-title"><?php esc_html_e( 'Need Something Similar?', 'devnahian' ); ?></h2>
							<p class="dnth-sidebar-cta-copy">
								<?php esc_html_e( 'I build custom WordPress themes, plugins, Elementor widgets, and WooCommerce solutions tailored to your goals.', 'devnahian' ); ?>
							</p>
							<div class="dnth-sidebar-actions">
								<a href="<?php echo esc_url( $contact_wa ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-wa">
									<?php esc_html_e( 'Chat on WhatsApp', 'devnahian' ); ?>
								</a>
								<a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>" class="dnth-btn dnth-btn-outline">
									<?php esc_html_e( 'Send Email', 'devnahian' ); ?>
								</a>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $contact_phone ) ); ?>" class="dnth-btn dnth-btn-outline">
									<?php echo esc_html( $contact_phone ); ?>
								</a>
							</div>
						</div>
					</aside>
				</div>
			</div>
		</div>

	<?php endwhile; ?>
</main><!-- #main -->

<?php
get_footer();