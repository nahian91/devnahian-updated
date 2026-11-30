<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

get_header();

$blog_archive_url = get_post_type_archive_link( 'post' );
if ( ! is_string( $blog_archive_url ) || '' === $blog_archive_url ) {
	$blog_archive_url = home_url( '/' );
}
?>

<main id="primary" class="site-main">
	<section class="dnth-404-section error-404 not-found">
		<div class="dnth-container">
			<div class="dnth-404-card">
				<span class="dnth-404-pill">
					<span class="dnth-404-dot" aria-hidden="true"></span>
					<span><?php esc_html_e( 'ERROR 404 • PAGE NOT FOUND', 'devnahian' ); ?></span>
				</span>

				<div class="dnth-404-code" aria-hidden="true">404</div>

				<header class="page-header">
					<h1 class="dnth-404-title"><?php esc_html_e( 'Oops! That page can’t be found.', 'devnahian' ); ?></h1>
				</header><!-- .page-header -->

				<p class="dnth-404-text">
					<?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search or jump back to one of the main sections below.', 'devnahian' ); ?>
				</p>

				<div class="dnth-404-search">
					<?php get_search_form(); ?>
				</div>

				<div class="dnth-404-actions">
					<a class="dnth-btn dnth-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
						<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
						<span><?php esc_html_e( 'Back to Home', 'devnahian' ); ?></span>
					</a>
					<a class="dnth-btn dnth-btn-outline" href="<?php echo esc_url( home_url( '/#dnth-courses' ) ); ?>">
						<span><?php esc_html_e( 'Browse Courses', 'devnahian' ); ?></span>
					</a>
					<a class="dnth-btn dnth-btn-outline" href="<?php echo esc_url( $blog_archive_url ); ?>">
						<span><?php esc_html_e( 'Read Blog', 'devnahian' ); ?></span>
					</a>
				</div>
			</div>
		</div>
	</section><!-- .error-404 -->
</main><!-- #main -->

<?php
get_footer();