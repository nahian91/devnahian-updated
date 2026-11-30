<?php
/**
 * The main template file.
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

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_get_category_cover_palette' ) ) {
	/**
	 * Resolve a deterministic visual color palette for a post's primary category.
	 *
	 * @param WP_Term|null $category Primary category term object.
	 * @return array{key:string,label:string,bg:string,accent:string,pill_bg:string,pill_border:string,pill_text:string}
	 */
	function devnahian_get_category_cover_palette( $category ) {
		$palettes = array(
			'wordpress'  => array(
				'key'         => 'wordpress',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(56, 189, 248, 0.30), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(14, 165, 233, 0.24), transparent 65%), linear-gradient(145deg, #071324 0%, #0c2d48 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%)',
				'pill_bg'     => 'rgba(56, 189, 248, 0.18)',
				'pill_border' => 'rgba(56, 189, 248, 0.45)',
				'pill_text'   => '#7dd3fc',
			),
			'css'        => array(
				'key'         => 'css',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(236, 72, 153, 0.28), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(168, 85, 247, 0.24), transparent 65%), linear-gradient(145deg, #1a0b2e 0%, #3b0764 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #f472b6 0%, #c084fc 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(244, 114, 182, 0.18)',
				'pill_border' => 'rgba(244, 114, 182, 0.45)',
				'pill_text'   => '#f9a8d4',
			),
			'javascript' => array(
				'key'         => 'javascript',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(250, 204, 21, 0.26), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(245, 158, 11, 0.22), transparent 65%), linear-gradient(145deg, #1c1917 0%, #422006 58%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #facc15 0%, #fb923c 55%, #fde047 100%)',
				'pill_bg'     => 'rgba(250, 204, 21, 0.18)',
				'pill_border' => 'rgba(250, 204, 21, 0.45)',
				'pill_text'   => '#fde047',
			),
			'php'        => array(
				'key'         => 'php',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(129, 140, 248, 0.30), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(99, 102, 241, 0.25), transparent 65%), linear-gradient(145deg, #111633 0%, #1e1b4b 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #818cf8 0%, #a78bfa 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(129, 140, 248, 0.18)',
				'pill_border' => 'rgba(129, 140, 248, 0.45)',
				'pill_text'   => '#a5b4fc',
			),
			'tutorial'   => array(
				'key'         => 'tutorial',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(52, 211, 153, 0.28), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(16, 185, 129, 0.22), transparent 65%), linear-gradient(145deg, #06221c 0%, #064e3b 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #34d399 0%, #2dd4bf 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(52, 211, 153, 0.18)',
				'pill_border' => 'rgba(52, 211, 153, 0.45)',
				'pill_text'   => '#6ee7b7',
			),
			'html'       => array(
				'key'         => 'html',
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 12%, rgba(251, 113, 133, 0.28), transparent 60%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(249, 115, 22, 0.22), transparent 65%), linear-gradient(145deg, #270e14 0%, #4c0519 55%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #fb7185 0%, #fb923c 55%, #facc15 100%)',
				'pill_bg'     => 'rgba(251, 113, 133, 0.18)',
				'pill_border' => 'rgba(251, 113, 133, 0.45)',
				'pill_text'   => '#fda4af',
			),
		);

		$fallback_list = array_values( $palettes );
		$label         = ( $category && ! empty( $category->name ) ) ? (string) $category->name : __( 'Article', 'devnahian' );
		$slug          = ( $category && ! empty( $category->slug ) ) ? strtolower( (string) $category->slug ) : '';

		if ( 'js' === $slug || false !== strpos( $slug, 'javascript' ) || false !== strpos( $slug, 'js' ) ) {
			$chosen = $palettes['javascript'];
		} elseif ( false !== strpos( $slug, 'css' ) || false !== strpos( $slug, 'tailwind' ) || false !== strpos( $slug, 'sass' ) ) {
			$chosen = $palettes['css'];
		} elseif ( false !== strpos( $slug, 'wordpress' ) || 'wp' === $slug || false !== strpos( $slug, 'plugin' ) || false !== strpos( $slug, 'gutenberg' ) ) {
			$chosen = $palettes['wordpress'];
		} elseif ( false !== strpos( $slug, 'php' ) || false !== strpos( $slug, 'laravel' ) || false !== strpos( $slug, 'mysql' ) ) {
			$chosen = $palettes['php'];
		} elseif ( false !== strpos( $slug, 'html' ) ) {
			$chosen = $palettes['html'];
		} elseif ( false !== strpos( $slug, 'tutorial' ) || false !== strpos( $slug, 'guide' ) || false !== strpos( $slug, 'video' ) ) {
			$chosen = $palettes['tutorial'];
		} else {
			$hash_source = '' !== $slug ? $slug : $label;
			$idx         = abs( (int) crc32( $hash_source ) ) % count( $fallback_list );
			$chosen      = $fallback_list[ $idx ];
		}

		$chosen['label'] = $label;
		return $chosen;
	}
}

if ( ! function_exists( 'devnahian_enqueue_index_cover_styles' ) ) {
	/**
	 * Enqueue enhanced category-aware CSS thumbnail styles for blog index covers.
	 */
	function devnahian_enqueue_index_cover_styles() {
		if ( is_admin() ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-index-covers';
		if ( 'devnahian-index-covers' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			.dnth-index-section .dnth-index-cover {
				aspect-ratio: 16 / 10;
				min-height: 250px;
			}
			.dnth-index-section .dnth-index-cover-frame {
				height: 100%;
				min-height: 250px;
				padding: 22px 24px;
				gap: 14px;
				justify-content: space-between;
				background: var(--dnth-cover-bg, linear-gradient(145deg, #090e1a 0%, #111827 55%, #1e293b 100%));
				border-bottom: 0;
			}
			.dnth-index-section .dnth-index-cover-frame::after {
				height: 3.5px;
				background: var(--dnth-cover-accent, linear-gradient(90deg, #38bdf8 0%, #818cf8 55%, #34d399 100%));
			}
			.dnth-index-section .dnth-index-cover-pill {
				background: var(--dnth-cover-pill-bg, rgba(56, 189, 248, 0.16));
				border-color: var(--dnth-cover-pill-border, rgba(56, 189, 248, 0.35));
				color: var(--dnth-cover-pill-text, #7dd3fc);
			}
			.dnth-index-section .dnth-index-cover-headline {
				font-size: 21px;
				line-height: 1.28;
				letter-spacing: -0.5px;
				display: -webkit-box;
				-webkit-line-clamp: 3;
				-webkit-box-orient: vertical;
				overflow: hidden;
			}
			.dnth-index-section .dnth-index-cover-foot {
				font-size: 11.5px;
				padding-top: 12px;
				border-top-color: rgba(255, 255, 255, 0.16);
			}
		';

		wp_add_inline_style( $handle, $css );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_index_cover_styles', 30 );

get_header();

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
							$post_id      = get_the_ID();
							$has_thumb    = has_post_thumbnail( $post_id );
							$author_id    = get_the_author_meta( 'ID' );
							$word_count   = str_word_count( wp_strip_all_tags( get_the_content() ) );
							$read_mins    = max( 1, (int) ceil( $word_count / 200 ) );
							$excerpt_text = function_exists( 'devnahian_get_clean_excerpt' )
								? devnahian_get_clean_excerpt( $post_id, 28 )
								: wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 28, '...' );

							$post_cats   = get_the_category( $post_id );
							$primary_cat = ( ! empty( $post_cats ) && ! is_wp_error( $post_cats ) ) ? $post_cats[0] : null;
							$palette     = devnahian_get_category_cover_palette( $primary_cat );

							$cover_style = sprintf(
								'--dnth-cover-bg:%1$s;--dnth-cover-accent:%2$s;--dnth-cover-pill-bg:%3$s;--dnth-cover-pill-border:%4$s;--dnth-cover-pill-text:%5$s;',
								$palette['bg'],
								$palette['accent'],
								$palette['pill_bg'],
								$palette['pill_border'],
								$palette['pill_text']
							);
							?>
							<article id="post-<?php echo (int) $post_id; ?>" <?php post_class( 'dnth-index-card' ); ?>>
								<div class="dnth-index-cover">
									<?php if ( $has_thumb ) : ?>
										<a href="<?php the_permalink(); ?>">
											<?php echo wp_kses_post( get_the_post_thumbnail( $post_id, 'medium_large', array( 'loading' => 'lazy' ) ) ); ?>
										</a>
									<?php else : ?>
										<a
											href="<?php the_permalink(); ?>"
											class="dnth-index-cover-frame"
											style="<?php echo esc_attr( $cover_style ); ?>"
										>
											<div class="dnth-index-cover-top">
												<span class="dnth-index-cover-dots" aria-hidden="true">
													<span></span><span></span><span></span>
												</span>
												<span class="dnth-index-cover-pill"><?php echo esc_html( $palette['label'] ); ?></span>
											</div>
											<h3 class="dnth-index-cover-headline"><?php the_title(); ?></h3>
											<div class="dnth-index-cover-foot">
												<span><?php echo esc_html( get_the_author() ); ?></span>
												<span>
													<?php
													/* translators: %d: reading time in minutes */
													printf( esc_html( _n( '%d min read', '%d mins read', $read_mins, 'devnahian' ) ), (int) $read_mins );
													?>
												</span>
											</div>
										</a>
									<?php endif; ?>
								</div>

								<div class="dnth-index-body">
									<?php if ( ! $has_thumb && has_category() ) : ?>
										<div class="dnth-index-cats">
											<?php the_category( ' ' ); ?>
										</div>
									<?php endif; ?>

									<h2 class="dnth-index-title">
										<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h2>

									<div class="dnth-index-excerpt">
										<?php echo esc_html( $excerpt_text ); ?>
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