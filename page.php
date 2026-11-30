<?php
/**
 * The template for displaying all pages.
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

defined( 'ABSPATH' ) || exit;

get_header();
?>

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