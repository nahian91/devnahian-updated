<?php
/**
 * Template Name: Resources Showcase
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_enqueue_resources_showcase_styles' ) ) {
	/**
	 * Enqueue card hover styles for the Resources Showcase template.
	 */
	function devnahian_enqueue_resources_showcase_styles() {
		if ( is_admin() || ! is_page_template() ) {
			return;
		}

		$handle = 'devnahian-resources-showcase';
		wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
		wp_enqueue_style( $handle );
		wp_add_inline_style(
			$handle,
			'
			.dnr-card { transition: all 0.3s ease; }
			.dnr-card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0,0,0,0.1) !important; }
			.dnr-card:hover img { transform: scale(1.1); }
			.hover-blue:hover { color: #0d6efd !important; }
			.dnr-breadcrumb { display: inline-flex; align-items: center; gap: 8px; font-size: 13.5px; margin-bottom: 10px; opacity: 0.9; }
			.dnr-breadcrumb a { color: inherit; text-decoration: none; }
			.dnr-breadcrumb a:hover { text-decoration: underline; }
			'
		);
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_resources_showcase_styles', 25 );

get_header();

$current_res_page_id    = (int) get_queried_object_id();
$resources_page_title   = get_the_title( $current_res_page_id ) ?: __( 'Resources', 'devnahian' );
$resources_page_url     = get_permalink( $current_res_page_id );
if ( ! is_string( $resources_page_url ) || '' === $resources_page_url ) {
	$resources_page_url = home_url( '/resources/' );
}
?>

<main id="primary" class="site-main">

	<section class="breadcumb-area" aria-labelledby="dnth-resources-page-title" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/assets/img/bg-footer.jpg' ); ?>'); background-size: cover; background-position: center; padding: 80px 0;">
		<div class="container">
			<div class="row">
				<div class="col-md-12 text-center">
					<div class="post-single-content">
						<nav class="dnr-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'devnahian' ); ?></a>
							<span aria-hidden="true">/</span>
							<span aria-current="page"><?php the_title(); ?></span>
						</nav>
						<h1 id="dnth-resources-page-title" style="margin: 0;"><?php the_title(); ?></h1>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="blog-grid py-5" aria-label="<?php esc_attr_e( 'Resources Directory', 'devnahian' ); ?>" style="background: #f8f9fa;">
		<div class="container">
			<div class="row">
				<?php
				$paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

				$args = array(
					'post_type'      => 'resource',
					'post_status'    => 'publish',
					'posts_per_page' => 12,
					'paged'          => $paged,
					'orderby'        => 'date',
					'order'          => 'DESC',
				);

				$resources_query  = new WP_Query( $args );
				$schema_item_list = array();

				if ( $resources_query->have_posts() ) :
					$has_acf      = function_exists( 'get_field' );
					$position_idx = ( $paged - 1 ) * 12;

					while ( $resources_query->have_posts() ) :
						$resources_query->the_post();
						$position_idx++;
						$res_id    = get_the_ID();
						$res_title = get_the_title( $res_id );
						$res_url   = get_permalink( $res_id );

						// 1. Fetch ACF Fields safely.
						$acf_image  = $has_acf ? get_field( 'resource_image', $res_id ) : null;
						$raw_badge  = $has_acf ? get_field( 'resource_badge', $res_id ) : '';
						$badge      = is_scalar( $raw_badge ) ? trim( (string) $raw_badge ) : '';
						$raw_price  = $has_acf ? get_field( 'resource_price', $res_id ) : '';
						$price      = ( is_scalar( $raw_price ) && '' !== trim( (string) $raw_price ) ) ? trim( (string) $raw_price ) : '0';
						$raw_desc   = $has_acf ? get_field( 'resource_short_description', $res_id ) : '';
						$short_desc = is_scalar( $raw_desc ) ? (string) $raw_desc : '';

						// 2. Taxonomy Fallback for Badge.
						if ( '' === $badge ) {
							$terms = get_the_terms( $res_id, 'resource_cat' );
							$badge = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : __( 'Resource', 'devnahian' );
						}

						// 3. Image Logic: Priority to ACF Image (Array, ID, or URL), then Featured Image, then Placeholder.
						$img_url = '';
						if ( is_array( $acf_image ) && ! empty( $acf_image['url'] ) ) {
							$img_url = (string) $acf_image['url'];
						} elseif ( is_numeric( $acf_image ) ) {
							$resolved_img = wp_get_attachment_image_url( (int) $acf_image, 'medium_large' );
							$img_url      = is_string( $resolved_img ) ? $resolved_img : '';
						} elseif ( is_string( $acf_image ) && '' !== trim( $acf_image ) ) {
							$img_url = trim( $acf_image );
						} elseif ( has_post_thumbnail( $res_id ) ) {
							$thumb_url = get_the_post_thumbnail_url( $res_id, 'medium_large' );
							$img_url   = is_string( $thumb_url ) ? $thumb_url : '';
						}

						if ( '' === $img_url ) {
							$img_url = get_template_directory_uri() . '/assets/img/placeholder.jpg';
						}

						$clean_full_desc = '' !== trim( $short_desc )
							? wp_strip_all_tags( $short_desc )
							: wp_strip_all_tags( get_the_excerpt() );

						$excerpt_text = '' !== trim( $short_desc )
							? wp_trim_words( $clean_full_desc, 12 )
							: wp_trim_words( $clean_full_desc, 10 );

						// Build Schema item entry.
						$numeric_price = preg_replace( '/[^0-9.]/', '', $price );
						$item_node     = array(
							'@type'       => 'CreativeWork',
							'name'        => wp_strip_all_tags( $res_title ),
							'description' => $clean_full_desc,
							'image'       => $img_url,
							'url'         => $res_url,
							'author'      => array(
								'@type' => 'Person',
								'name'  => 'Abdullah Nahian',
								'url'   => home_url( '/' ),
							),
						);

						if ( '' !== $numeric_price && is_numeric( $numeric_price ) ) {
							$item_node['offers'] = array(
								'@type'         => 'Offer',
								'price'         => (string) $numeric_price,
								'priceCurrency' => 'USD',
								'availability'  => 'https://schema.org/InStock',
								'url'           => $res_url,
							);
						}

						$schema_item_list[] = array(
							'@type'    => 'ListItem',
							'position' => $position_idx,
							'item'     => $item_node,
						);
						?>
						<div class="col-lg-4 col-md-6 mb-4">
							<article id="post-<?php echo (int) $res_id; ?>" <?php post_class( 'dnr-card shadow-sm h-100 bg-white rounded overflow-hidden d-flex flex-column' ); ?> style="transition: 0.3s; border: 1px solid #eee;">

								<div class="dnr-img-wrapper position-relative overflow-hidden">
									<?php if ( '' !== $badge ) : ?>
										<span class="position-absolute badge bg-primary m-3 px-3 py-2" style="z-index: 2; top: 0; left: 0; border-radius: 50px;">
											<?php echo esc_html( $badge ); ?>
										</span>
									<?php endif; ?>

									<a href="<?php echo esc_url( $res_url ); ?>" aria-label="<?php echo esc_attr( $res_title ); ?>">
										<img src="<?php echo esc_url( $img_url ); ?>" width="400" height="230" alt="<?php echo esc_attr( $res_title ); ?>" class="w-100" style="height: 230px; object-fit: cover; transition: 0.5s;" loading="lazy" decoding="async">
									</a>
								</div>

								<div class="p-4 d-flex flex-column flex-grow-1">
									<h2 class="resourcs-title" style="font-size: 1.25rem;">
										<a href="<?php echo esc_url( $res_url ); ?>"><?php echo esc_html( $res_title ); ?></a>
									</h2>

									<p class="resourcs-desc">
										<?php echo esc_html( $excerpt_text ); ?>
									</p>

									<div class="resourcs-title-price mt-auto">
										<div class="price-box">
											<span><?php echo esc_html( $price ); ?></span>
										</div>
										<div class="button-box">
											<a href="<?php echo esc_url( $res_url ); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
												<?php esc_html_e( 'View Details', 'devnahian' ); ?>
											</a>
										</div>
									</div>
								</div>

							</article>
						</div>
						<?php
					endwhile;
					?>

					<?php if ( $resources_query->max_num_pages > 1 ) : ?>
						<div class="col-12 mt-4">
							<nav class="pagination-main" aria-label="<?php esc_attr_e( 'Resources pagination', 'devnahian' ); ?>">
								<?php
								echo wp_kses_post(
									paginate_links(
										array(
											'total'     => $resources_query->max_num_pages,
											'current'   => $paged,
											'prev_text' => esc_html__( 'Previous', 'devnahian' ),
											'next_text' => esc_html__( 'Next', 'devnahian' ),
										)
									)
								);
								?>
							</nav>
						</div>
					<?php endif; ?>

					<?php
					wp_reset_postdata();
				else :
					?>
					<div class="col-12 text-center py-5">
						<h2><?php esc_html_e( 'No Resources Found', 'devnahian' ); ?></h2>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php
	$current_canonical = $paged > 1 ? get_pagenum_link( $paged ) : $resources_page_url;
	$resources_schema  = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'CollectionPage',
				'@id'         => $current_canonical . '#webpage',
				'name'        => wp_strip_all_tags( $resources_page_title ),
				'url'         => $current_canonical,
				'description' => __( 'Curated WordPress resources, templates, plugins, and web development assets by Abdullah Nahian.', 'devnahian' ),
				'inLanguage'  => get_bloginfo( 'language' ),
			),
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $current_canonical . '#breadcrumb',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => __( 'Home', 'devnahian' ),
						'item'     => home_url( '/' ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => wp_strip_all_tags( $resources_page_title ),
						'item'     => $resources_page_url,
					),
				),
			),
		),
	);

	if ( ! empty( $schema_item_list ) ) {
		$resources_schema['@graph'][] = array(
			'@type'           => 'ItemList',
			'@id'             => $current_canonical . '#itemlist',
			'numberOfItems'   => count( $schema_item_list ),
			'itemListElement' => $schema_item_list,
		);
	}
	?>
	<script type="application/ld+json"><?php echo wp_json_encode( $resources_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

</main><!-- #main -->

<?php
get_footer();