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
		$page_id      = get_the_ID();
		$page_title   = get_the_title( $page_id );
		$page_url     = get_permalink( $page_id );
		$parent_id    = wp_get_post_parent_id( $page_id );
		$has_thumb    = has_post_thumbnail( $page_id );
		$thumb_url    = $has_thumb ? get_the_post_thumbnail_url( $page_id, 'full' ) : '';
		$page_excerpt = has_excerpt( $page_id )
			? wp_strip_all_tags( get_the_excerpt( $page_id ) )
			: wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ), 30, '...' );
		?>

		<section class="dnth-page-hero" aria-labelledby="dnth-page-heading">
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
					<span aria-current="page"><?php the_title(); ?></span>
				</nav>
				<h1 id="dnth-page-heading"><?php the_title(); ?></h1>
			</div>
		</section>

		<section class="dnth-page-section">
			<div class="dnth-container">
				<article id="post-<?php echo (int) $page_id; ?>" <?php post_class( 'dnth-page-card' ); ?>>
					<?php if ( $has_thumb ) : ?>
						<div class="dnth-page-cover">
							<?php
							the_post_thumbnail(
								'full',
								array(
									'fetchpriority' => 'high',
									'decoding'      => 'async',
									'alt'           => $page_title,
								)
							);
							?>
						</div>
					<?php endif; ?>

					<div class="dnth-page-body">
						<?php
						the_content();

						wp_link_pages(
							array(
								'before' => '<nav class="dnth-page-links" aria-label="' . esc_attr__( 'Page sections', 'devnahian' ) . '">' . esc_html__( 'Pages:', 'devnahian' ),
								'after'  => '</nav>',
							)
						);
						?>
					</div>
				</article><!-- #post-<?php echo (int) $page_id; ?> -->
			</div>
		</section>

		<?php
		$breadcrumb_items = array(
			array(
				'@type'    => 'ListItem',
				'position' => 1,
				'name'     => __( 'Home', 'devnahian' ),
				'item'     => home_url( '/' ),
			),
		);

		$next_pos = 2;
		if ( $parent_id ) {
			$breadcrumb_items[] = array(
				'@type'    => 'ListItem',
				'position' => $next_pos++,
				'name'     => wp_strip_all_tags( get_the_title( $parent_id ) ),
				'item'     => get_permalink( $parent_id ),
			);
		}

		$breadcrumb_items[] = array(
			'@type'    => 'ListItem',
			'position' => $next_pos,
			'name'     => wp_strip_all_tags( $page_title ),
			'item'     => $page_url,
		);

		$webpage_node = array(
			'@type'         => 'WebPage',
			'@id'           => $page_url . '#webpage',
			'url'           => $page_url,
			'name'          => wp_strip_all_tags( $page_title ),
			'description'   => $page_excerpt,
			'datePublished' => get_the_date( 'c', $page_id ),
			'dateModified'  => get_the_modified_date( 'c', $page_id ),
			'inLanguage'    => get_bloginfo( 'language' ),
			'author'        => array(
				'@type' => 'Person',
				'name'  => 'Abdullah Nahian',
				'url'   => home_url( '/' ),
			),
			'breadcrumb'    => array(
				'@id' => $page_url . '#breadcrumb',
			),
		);

		if ( ! empty( $thumb_url ) ) {
			$webpage_node['primaryImageOfPage'] = array(
				'@type' => 'ImageObject',
				'url'   => esc_url_raw( $thumb_url ),
			);
		}

		$page_schema = array(
			'@context' => 'https://schema.org',
			'@graph'   => array(
				$webpage_node,
				array(
					'@type'           => 'BreadcrumbList',
					'@id'             => $page_url . '#breadcrumb',
					'itemListElement' => $breadcrumb_items,
				),
			),
		);
		?>
		<script type="application/ld+json"><?php echo wp_json_encode( $page_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

		<?php
	endwhile; // End of the loop.
	?>

</main><!-- #main -->

<?php
get_footer();