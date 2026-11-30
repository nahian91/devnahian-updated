<?php
/**
 * Template Name: Template Tutorial
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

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

if ( ! function_exists( 'dnth_get_tutorial_cover_palette' ) ) {
	/**
	 * Resolve a deterministic color palette for tutorial CSS fallback covers.
	 *
	 * @param WP_Term|null $term Primary tutorial_category term.
	 * @return array{bg:string,accent:string,pill_bg:string,pill_border:string,pill_text:string}
	 */
	function dnth_get_tutorial_cover_palette( $term ) {
		$palettes = array(
			'sky'     => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(56, 189, 248, 0.30), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(14, 165, 233, 0.24), transparent 65%), linear-gradient(145deg, #071324 0%, #0c2d48 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%)',
				'pill_bg'     => 'rgba(56, 189, 248, 0.18)',
				'pill_border' => 'rgba(56, 189, 248, 0.45)',
				'pill_text'   => '#7dd3fc',
			),
			'indigo'  => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(129, 140, 248, 0.30), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(99, 102, 241, 0.24), transparent 65%), linear-gradient(145deg, #111633 0%, #1e1b4b 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #818cf8 0%, #a78bfa 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(129, 140, 248, 0.18)',
				'pill_border' => 'rgba(129, 140, 248, 0.45)',
				'pill_text'   => '#a5b4fc',
			),
			'emerald' => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(52, 211, 153, 0.28), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(16, 185, 129, 0.22), transparent 65%), linear-gradient(145deg, #06221c 0%, #064e3b 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #34d399 0%, #2dd4bf 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(52, 211, 153, 0.18)',
				'pill_border' => 'rgba(52, 211, 153, 0.45)',
				'pill_text'   => '#6ee7b7',
			),
			'amber'   => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(251, 191, 36, 0.26), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(245, 158, 11, 0.22), transparent 65%), linear-gradient(145deg, #1c1917 0%, #422006 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #fbbf24 0%, #fb923c 55%, #fde047 100%)',
				'pill_bg'     => 'rgba(251, 191, 36, 0.18)',
				'pill_border' => 'rgba(251, 191, 36, 0.45)',
				'pill_text'   => '#fde047',
			),
		);

		$slug = ( $term && ! empty( $term->slug ) ) ? strtolower( (string) $term->slug ) : '';
		if ( false !== strpos( $slug, 'elementor' ) || false !== strpos( $slug, 'block' ) || false !== strpos( $slug, 'react' ) ) {
			return $palettes['indigo'];
		}
		if ( false !== strpos( $slug, 'woo' ) || false !== strpos( $slug, 'plugin' ) || false !== strpos( $slug, 'php' ) ) {
			return $palettes['emerald'];
		}
		if ( false !== strpos( $slug, 'css' ) || false !== strpos( $slug, 'js' ) || false !== strpos( $slug, 'html' ) ) {
			return $palettes['amber'];
		}

		$list = array_values( $palettes );
		$idx  = abs( (int) crc32( '' !== $slug ? $slug : 'devnahian-tutorial' ) ) % count( $list );
		return $list[ $idx ];
	}
}

if ( ! function_exists( 'dnth_enqueue_tutorial_fallback_styles' ) ) {
	/**
	 * Enqueue styles for CSS fallback covers in the tutorial grid.
	 */
	function dnth_enqueue_tutorial_fallback_styles() {
		if ( is_admin() ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-tutorial-covers';
		if ( 'devnahian-tutorial-covers' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			.dnth-tut-cover-frame {
				position: relative;
				width: 100%;
				height: 100%;
				padding: 18px 20px;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 10px;
				background: var(--dnth-tut-bg, linear-gradient(145deg, #071324 0%, #0c2d48 56%, #0f172a 100%));
				color: #f8fafc;
				overflow: hidden;
			}
			.dnth-tut-cover-frame::after {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				bottom: 0;
				height: 3px;
				background: var(--dnth-tut-accent, linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%));
			}
			.dnth-tut-cover-top {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 8px;
			}
			.dnth-tut-cover-pill {
				font-family: "JetBrains Mono", monospace;
				font-size: 10.5px;
				font-weight: 700;
				padding: 3px 9px;
				border-radius: 999px;
				background: var(--dnth-tut-pill-bg, rgba(56, 189, 248, 0.18));
				border: 1px solid var(--dnth-tut-pill-border, rgba(56, 189, 248, 0.45));
				color: var(--dnth-tut-pill-text, #7dd3fc);
			}
			.dnth-tut-cover-heading {
				position: relative;
				z-index: 1;
				margin: 0;
				font-size: 17px;
				font-weight: 800;
				line-height: 1.3;
				color: #f8fafc;
				display: -webkit-box;
				-webkit-line-clamp: 3;
				-webkit-box-orient: vertical;
				overflow: hidden;
			}
		';

		wp_add_inline_style( $handle, $css );
	}
}
add_action( 'wp_enqueue_scripts', 'dnth_enqueue_tutorial_fallback_styles', 32 );

get_header();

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
						$primary_term  = ( ! empty( $tut_terms ) && ! is_wp_error( $tut_terms ) ) ? $tut_terms[0] : null;
						$yt_thumb_url  = dnth_get_youtube_thumbnail_from_url( $youtube_url );
						$tut_title_alt = the_title_attribute( array( 'echo' => false ) );
						$palette       = dnth_get_tutorial_cover_palette( $primary_term );
						$cat_pill_text = ( $primary_term && ! empty( $primary_term->name ) ) ? $primary_term->name : __( 'Tutorial', 'devnahian' );
						$cover_style   = sprintf(
							'--dnth-tut-bg:%1$s;--dnth-tut-accent:%2$s;--dnth-tut-pill-bg:%3$s;--dnth-tut-pill-border:%4$s;--dnth-tut-pill-text:%5$s;',
							$palette['bg'],
							$palette['accent'],
							$palette['pill_bg'],
							$palette['pill_border'],
							$palette['pill_text']
						);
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
									<?php else : ?>
										<div class="dnth-tut-cover-frame" style="<?php echo esc_attr( $cover_style ); ?>">
											<div class="dnth-tut-cover-top">
												<span class="dnth-tut-cover-pill"><?php echo esc_html( $cat_pill_text ); ?></span>
											</div>
											<h3 class="dnth-tut-cover-heading"><?php the_title(); ?></h3>
										</div>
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