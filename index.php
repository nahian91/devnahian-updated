<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package devnahian
 */

get_header();

if ( ! function_exists( 'devnahian_build_alternate_cover_title' ) ) {
	/**
	 * Build a varied cover headline from the post title without repeating it verbatim.
	 *
	 * @param string $title   Original post title.
	 * @param int    $post_id Post ID for deterministic variation.
	 * @return array{kicker:string,headline:string}
	 */
	function devnahian_build_alternate_cover_title( $title, $post_id ) {
		$clean = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $title ) ) );
		if ( '' === $clean ) {
			return array(
				'kicker'   => __( 'Developer Note', 'devnahian' ),
				'headline' => __( 'Practical Web & WordPress Guide', 'devnahian' ),
			);
		}

		$words = preg_split( '/\s+/', $clean );
		$count = count( $words );

		if ( $count >= 4 ) {
			$mid      = (int) floor( $count / 2 );
			$tail     = implode( ' ', array_slice( $words, $mid ) );
			$head     = implode( ' ', array_slice( $words, 0, $mid ) );
			$patterns = array(
				array( __( 'Deep Dive', 'devnahian' ), $tail . ' — ' . __( 'Walkthrough', 'devnahian' ) ),
				array( __( 'Field Guide', 'devnahian' ), __( 'Mastering', 'devnahian' ) . ' ' . $tail ),
				array( __( 'Code & Setup', 'devnahian' ), $head . ' · ' . __( 'Step by Step', 'devnahian' ) ),
			);
		} elseif ( $count >= 2 ) {
			$last     = $words[ $count - 1 ];
			$first    = $words[0];
			$patterns = array(
				array( __( 'Dev Notes', 'devnahian' ), $last . ' — ' . __( 'Practical Guide', 'devnahian' ) ),
				array( __( 'How-To', 'devnahian' ), __( 'Working with', 'devnahian' ) . ' ' . $clean ),
				array( __( 'Workflow', 'devnahian' ), $first . ' ' . __( 'Implementation Tips', 'devnahian' ) ),
			);
		} else {
			$patterns = array(
				array( __( 'Dev Notes', 'devnahian' ), $clean . ' — ' . __( 'Guide & Tips', 'devnahian' ) ),
				array( __( 'How-To', 'devnahian' ), __( 'Practical', 'devnahian' ) . ' ' . $clean ),
				array( __( 'Workflow', 'devnahian' ), $clean . ' ' . __( 'in Practice', 'devnahian' ) ),
			);
		}

		$index = absint( $post_id ) % count( $patterns );
		return array(
			'kicker'   => $patterns[ $index ][0],
			'headline' => $patterns[ $index ][1],
		);
	}
}

$devnahian_blog_title = ( is_home() && ! is_front_page() ) ? single_post_title( '', false ) : __( 'Blogs', 'devnahian' );
?>

<main id="primary" class="site-main">

	<section class="dnth-page-hero" aria-label="<?php esc_attr_e( 'Breadcrumb and page header', 'devnahian' ); ?>">
		<div class="dnth-container dnth-page-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current"><?php echo esc_html( $devnahian_blog_title ); ?></span>
			</nav>
			<h1><?php echo esc_html( $devnahian_blog_title ); ?></h1>
			<p><?php esc_html_e( 'Practical WordPress guides, plugin development tips, and full-stack web tutorials.', 'devnahian' ); ?></p>
		</div>
	</section>

	<!-- blog-grid -->
	<section class="dnth-index-section">
		<div class="dnth-container">
			<div class="dnth-index-layout">
				<div class="dnth-index-grid">
					<?php
					if ( have_posts() ) :

						/* Start the Loop */
						while ( have_posts() ) :
							the_post();
							$post_id   = get_the_ID();
							$author_id = get_the_author_meta( 'ID' );
							$alt_cover = devnahian_build_alternate_cover_title( get_the_title( $post_id ), $post_id );
							?>
							<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-index-card' ); ?>>
								<div class="dnth-index-cover">
									<?php if ( has_post_thumbnail() ) : ?>
										<a href="<?php the_permalink(); ?>">
											<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
										</a>
									<?php else : ?>
										<a href="<?php the_permalink(); ?>" class="dnth-index-cover-generated">
											<span class="dnth-index-cover-kicker"><?php echo esc_html( $alt_cover['kicker'] ); ?></span>
											<span class="dnth-index-cover-alt-title"><?php echo esc_html( $alt_cover['headline'] ); ?></span>
										</a>
									<?php endif; ?>
								</div>

								<div class="dnth-index-body">
									<?php if ( has_category() ) : ?>
										<div class="dnth-index-cats">
											<?php the_category( ' ' ); ?>
										</div>
									<?php endif; ?>

									<h2 class="dnth-index-title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h2>

									<div class="dnth-index-excerpt">
										<?php the_excerpt(); ?>
									</div>

									<div class="dnth-index-meta">
										<?php echo wp_kses_post( get_avatar( $author_id, 52 ) ); ?>
										<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>">
											<?php echo esc_html( get_the_author() ); ?>
										</a>
										<span aria-hidden="true">&bull;</span>
										<span><?php echo esc_html( get_the_date() ); ?></span>
									</div>
								</div>
							</article>
							<?php
						endwhile;

					else :

						get_template_part( 'template-parts/content', 'none' );

					endif;
					?>

					<div class="dnth-pagination">
						<?php
						the_posts_pagination(
							array(
								'prev_text' => esc_html__( 'Previous', 'devnahian' ),
								'next_text' => esc_html__( 'Next', 'devnahian' ),
							)
						);
						?>
					</div>
				</div>

				<aside class="dnth-sidebar" aria-label="<?php esc_attr_e( 'Blog Sidebar', 'devnahian' ); ?>">
					<?php get_sidebar(); ?>
				</aside>
			</div>
		</div>
	</section><!--/-->

</main><!-- #main -->

<?php
get_footer();