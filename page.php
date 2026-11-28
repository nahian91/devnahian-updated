<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package devnahian
 */

get_header();
?>

<style>
	/* ==========================================================================
	   DNTH DEFAULT PAGE TEMPLATE STYLES
	   ========================================================================== */
	.dnth-page-hero {
		position: relative;
		background:
			radial-gradient(ellipse 65% 80% at 88% 15%, rgba(14, 165, 233, 0.16), transparent 60%),
			radial-gradient(ellipse 55% 70% at 10% 90%, rgba(99, 102, 241, 0.13), transparent 60%),
			linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		padding: 60px 0 52px;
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
		max-width: 820px;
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

	.dnth-page-hero h1 {
		font-size: clamp(30px, 4.4vw, 46px);
		font-weight: 800;
		letter-spacing: -0.9px;
		line-height: 1.15;
		margin: 0;
		color: var(--dnth-text-heading, #0f172a);
	}

	/* Page Content Section */
	.dnth-page-section {
		padding: 60px 0 84px;
	}

	.dnth-page-card {
		max-width: 920px;
		margin: 0 auto;
		background: var(--dnth-bg-surface, #ffffff);
		border: 1px solid var(--dnth-border, #e2e8f0);
		border-radius: 18px;
		overflow: hidden;
	}

	.dnth-page-cover {
		aspect-ratio: 16 / 8;
		background: var(--dnth-bg-subtle, #f1f5f9);
		border-bottom: 1px solid var(--dnth-border, #e2e8f0);
		overflow: hidden;
	}

	.dnth-page-cover img {
		width: 100%;
		height: 100%;
		object-fit: cover;
		display: block;
	}

	.dnth-page-body {
		padding: 36px;
		font-size: 16px;
		line-height: 1.8;
		color: var(--dnth-text-body, #475569);
	}

	.dnth-page-body h2,
	.dnth-page-body h3,
	.dnth-page-body h4 {
		color: var(--dnth-text-heading, #0f172a);
		font-weight: 800;
		letter-spacing: -0.4px;
		line-height: 1.28;
		margin: 28px 0 12px;
	}

	.dnth-page-body h2 { font-size: clamp(22px, 2.8vw, 28px); }
	.dnth-page-body h3 { font-size: clamp(18px, 2.2vw, 22px); }

	.dnth-page-body p {
		margin: 0 0 18px;
	}

	.dnth-page-body ul,
	.dnth-page-body ol {
		margin: 0 0 20px;
		padding-left: 22px;
	}

	.dnth-page-body li {
		margin-bottom: 8px;
	}

	.dnth-page-body a {
		color: var(--dnth-primary-dark, #0284c7);
		text-decoration: underline;
		text-underline-offset: 3px;
	}

	.dnth-page-body blockquote {
		margin: 24px 0;
		padding: 16px 20px;
		border-left: 3.5px solid var(--dnth-primary, #0ea5e9);
		background: var(--dnth-bg-subtle, #f1f5f9);
		border-radius: 0 12px 12px 0;
		color: var(--dnth-text-heading, #0f172a);
	}

	.dnth-page-links {
		margin-top: 24px;
		padding-top: 18px;
		border-top: 1px solid var(--dnth-border, #e2e8f0);
		font-weight: 700;
		font-size: 14px;
	}

	@media (max-width: 768px) {
		.dnth-page-hero {
			padding: 44px 0 38px;
		}
		.dnth-page-section {
			padding: 44px 0 68px;
		}
		.dnth-page-body {
			padding: 24px 18px;
			font-size: 15px;
		}
	}
</style>

<main id="primary" class="site-main">

	<?php
	while ( have_posts() ) :
		the_post();
		$parent_id = wp_get_post_parent_id( get_the_ID() );
		?>

		<section class="dnth-page-hero" aria-label="<?php esc_attr_e( 'Page header and breadcrumb', 'devnahian' ); ?>">
			<div class="dnth-container dnth-page-hero-inner">
				<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
					</a>
					<?php if ( $parent_id ) : ?>
						<span aria-hidden="true">/</span>
						<a href="<?php echo esc_url( get_permalink( $parent_id ) ); ?>">
							<?php echo esc_html( get_the_title( $parent_id ) ); ?>
						</a>
					<?php endif; ?>
					<span aria-hidden="true">/</span>
					<span><?php the_title(); ?></span>
				</nav>
				<h1><?php the_title(); ?></h1>
			</div>
		</section>

		<section class="dnth-page-section">
			<div class="dnth-container">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'dnth-page-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="dnth-page-cover">
							<?php the_post_thumbnail( 'full', array( 'loading' => 'lazy' ) ); ?>
						</div>
					<?php endif; ?>

					<div class="dnth-page-body">
						<?php
						the_content();

						wp_link_pages(
							array(
								'before' => '<div class="dnth-page-links">' . esc_html__( 'Pages:', 'devnahian' ),
								'after'  => '</div>',
							)
						);
						?>
					</div>
				</article><!-- #post-<?php the_ID(); ?> -->
			</div>
		</section>

		<?php
	endwhile; // End of the loop.
	?>

</main><!-- #main -->

<?php
get_footer();