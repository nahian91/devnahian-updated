<?php
/**
 * Template Name: Template Themes
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'devnahian_get_cover_title' ) ) {
	/**
	 * Resolve a custom cover title meta value with fallback to the post title.
	 *
	 * @param int    $post_id  Post ID.
	 * @param string $meta_key Meta key storing custom cover title.
	 * @return string
	 */
	function devnahian_get_cover_title( $post_id, $meta_key ) {
		$custom = (string) get_post_meta( $post_id, $meta_key, true );
		if ( '' !== trim( $custom ) ) {
			return $custom;
		}
		return get_the_title( $post_id );
	}
}

if ( ! function_exists( 'devnahian_seed_theme_html_wp_terms' ) ) {
	/**
	 * Ensure 'html' and 'wordpress' terms exist in theme_category (cached check).
	 */
	function devnahian_seed_theme_html_wp_terms() {
		if ( ! taxonomy_exists( 'theme_category' ) || get_transient( 'dnth_theme_terms_seeded' ) ) {
			return;
		}

		$defaults = array(
			'html'      => __( 'HTML', 'devnahian' ),
			'wordpress' => __( 'WordPress', 'devnahian' ),
		);

		foreach ( $defaults as $slug => $label ) {
			if ( ! term_exists( $slug, 'theme_category' ) ) {
				wp_insert_term( $label, 'theme_category', array( 'slug' => $slug ) );
			}
		}

		set_transient( 'dnth_theme_terms_seeded', 1, DAY_IN_SECONDS );
	}
}
devnahian_seed_theme_html_wp_terms();

if ( ! function_exists( 'devnahian_get_theme_cover_palette' ) ) {
	/**
	 * Resolve a deterministic palette for theme CSS fallback thumbnails.
	 *
	 * @param string $seed_text Seed string (category, tech stack, or theme title).
	 * @return array{bg:string,accent:string,pill_bg:string,pill_border:string,pill_text:string}
	 */
	function devnahian_get_theme_cover_palette( $seed_text ) {
		$palettes = array(
			'sky'     => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(56, 189, 248, 0.30), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(14, 165, 233, 0.24), transparent 65%), linear-gradient(145deg, #071324 0%, #0c2d48 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%)',
				'pill_bg'     => 'rgba(56, 189, 248, 0.18)',
				'pill_border' => 'rgba(56, 189, 248, 0.45)',
				'pill_text'   => '#7dd3fc',
			),
			'amber'   => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(251, 191, 36, 0.28), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(245, 158, 11, 0.22), transparent 65%), linear-gradient(145deg, #1c1917 0%, #422006 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #fbbf24 0%, #fb923c 55%, #fde047 100%)',
				'pill_bg'     => 'rgba(251, 191, 36, 0.18)',
				'pill_border' => 'rgba(251, 191, 36, 0.45)',
				'pill_text'   => '#fde047',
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
		);

		$lower = strtolower( trim( (string) $seed_text ) );
		if ( false !== strpos( $lower, 'html' ) || false !== strpos( $lower, 'tailwind' ) || false !== strpos( $lower, 'css' ) ) {
			return $palettes['amber'];
		}
		if ( false !== strpos( $lower, 'wordpress' ) || false !== strpos( $lower, 'wp' ) || false !== strpos( $lower, 'woo' ) ) {
			return $palettes['sky'];
		}
		if ( false !== strpos( $lower, 'block' ) || false !== strpos( $lower, 'react' ) || false !== strpos( $lower, 'fse' ) ) {
			return $palettes['indigo'];
		}

		$list = array_values( $palettes );
		$idx  = abs( (int) crc32( '' !== $lower ? $lower : 'devnahian-theme' ) ) % count( $list );
		return $list[ $idx ];
	}
}

if ( ! function_exists( 'devnahian_enqueue_themes_cover_styles' ) ) {
	/**
	 * Enqueue filter bar, CSS fallback thumbnail, and button row styles for themes template.
	 */
	function devnahian_enqueue_themes_cover_styles() {
		if ( is_admin() ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-themes-covers';
		if ( 'devnahian-themes-covers' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			.dnth-theme-filter-bar {
				display: flex;
				flex-wrap: wrap;
				gap: 10px;
				margin-bottom: 24px;
			}
			.dnth-theme-filter-link {
				display: inline-flex;
				align-items: center;
				padding: 7px 14px;
				border-radius: 999px;
				font-size: 13px;
				font-weight: 600;
				text-decoration: none;
				border: 1px solid #cbd5e1;
				color: #334155;
				background: #ffffff;
			}
			.dnth-theme-filter-link.is-active {
				background: #0f172a;
				color: #ffffff;
				border-color: #0f172a;
			}
			.dnth-projects-section .dnth-project-cover {
				aspect-ratio: 16 / 10;
				min-height: 215px;
				overflow: hidden;
			}
			.dnth-theme-cover-frame {
				position: relative;
				width: 100%;
				height: 100%;
				min-height: 215px;
				padding: 18px 20px;
				display: flex;
				flex-direction: column;
				justify-content: space-between;
				gap: 12px;
				background: var(--dnth-thm-bg, linear-gradient(145deg, #071324 0%, #0c2d48 56%, #0f172a 100%));
				color: #f8fafc;
				overflow: hidden;
			}
			.dnth-theme-cover-frame::after {
				content: "";
				position: absolute;
				left: 0;
				right: 0;
				bottom: 0;
				height: 3.5px;
				background: var(--dnth-thm-accent, linear-gradient(90deg, #38bdf8 0%, #0ea5e9 55%, #7dd3fc 100%));
			}
			.dnth-theme-cover-top {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 8px;
			}
			.dnth-theme-cover-dots {
				display: inline-flex;
				align-items: center;
				gap: 5px;
			}
			.dnth-theme-cover-dots span {
				width: 7px;
				height: 7px;
				border-radius: 999px;
			}
			.dnth-theme-cover-dots span:nth-child(1) { background: rgba(248, 113, 113, 0.88); }
			.dnth-theme-cover-dots span:nth-child(2) { background: rgba(251, 191, 36, 0.88); }
			.dnth-theme-cover-dots span:nth-child(3) { background: rgba(52, 211, 153, 0.88); }
			.dnth-theme-cover-pill {
				font-family: "JetBrains Mono", monospace;
				font-size: 10.5px;
				font-weight: 700;
				padding: 3px 9px;
				border-radius: 999px;
				background: var(--dnth-thm-pill-bg, rgba(56, 189, 248, 0.18));
				border: 1px solid var(--dnth-thm-pill-border, rgba(56, 189, 248, 0.45));
				color: var(--dnth-thm-pill-text, #7dd3fc);
				white-space: nowrap;
				max-width: 170px;
				overflow: hidden;
				text-overflow: ellipsis;
			}
			.dnth-theme-cover-heading {
				position: relative;
				z-index: 1;
				display: block;
				margin: 0;
				font-size: 19.5px;
				font-weight: 800;
				line-height: 1.28;
				color: #f8fafc;
				display: -webkit-box;
				-webkit-line-clamp: 3;
				-webkit-box-orient: vertical;
				overflow: hidden;
			}
			.dnth-theme-cover-foot {
				position: relative;
				z-index: 1;
				display: flex;
				align-items: center;
				justify-content: space-between;
				gap: 10px;
				padding-top: 10px;
				border-top: 1px solid rgba(255, 255, 255, 0.14);
				font-family: "JetBrains Mono", monospace;
				font-size: 11px;
				color: #cbd5e1;
			}
			.dnth-projects-section .dnth-project-foot {
				display: grid;
				grid-template-columns: repeat(2, minmax(0, 1fr));
				gap: 10px;
				margin-top: auto;
			}
			.dnth-projects-section .dnth-project-foot .dnth-project-details-btn {
				display: inline-flex;
				align-items: center;
				justify-content: center;
				gap: 6px;
				text-align: center;
				white-space: nowrap;
			}
			.dnth-projects-section .dnth-project-foot .dnth-project-details-btn:only-child {
				grid-column: 1 / -1;
			}
		';

		wp_add_inline_style( $handle, $css );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_themes_cover_styles', 32 );

get_header();

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public category filter query parameter.
$selected_cat    = isset( $_GET['theme_cat'] ) ? sanitize_title( wp_unslash( $_GET['theme_cat'] ) ) : '';
$current_page_id = (int) get_queried_object_id();
$page_url        = get_permalink( $current_page_id );
if ( ! is_string( $page_url ) || '' === $page_url ) {
	$page_url = home_url( '/themes/' );
}
$page_title_text = get_the_title( $current_page_id ) ?: __( 'Themes', 'devnahian' );

$filter_items = array(
	''          => __( 'All Themes', 'devnahian' ),
	'html'      => __( 'HTML', 'devnahian' ),
	'wordpress' => __( 'WordPress', 'devnahian' ),
);

$extra_terms = get_terms(
	array(
		'taxonomy'   => 'theme_category',
		'hide_empty' => true,
	)
);
if ( ! empty( $extra_terms ) && ! is_wp_error( $extra_terms ) ) {
	foreach ( $extra_terms as $t_obj ) {
		if ( ! isset( $filter_items[ $t_obj->slug ] ) ) {
			$filter_items[ $t_obj->slug ] = $t_obj->name;
		}
	}
}
?>

<main id="primary" class="site-main">

	<section class="dnth-projects-hero" aria-labelledby="dnth-themes-page-title">
		<div class="dnth-container dnth-projects-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span class="dnth-breadcrumb-sep" aria-hidden="true">/</span>
				<span class="dnth-breadcrumb-current" aria-current="page"><?php the_title(); ?></span>
			</nav>
			<h1 id="dnth-themes-page-title"><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'Explore responsive HTML templates and custom WordPress themes built for speed and clean structure.', 'devnahian' ); ?></p>
		</div>
	</section>

	<section class="dnth-projects-section" aria-label="<?php esc_attr_e( 'Themes Directory', 'devnahian' ); ?>">
		<div class="dnth-container">
			<nav class="dnth-theme-filter-bar" aria-label="<?php esc_attr_e( 'Filter themes by category', 'devnahian' ); ?>">
				<?php foreach ( $filter_items as $f_slug => $f_label ) : ?>
					<?php
					$f_link   = '' === $f_slug ? $page_url : add_query_arg( 'theme_cat', $f_slug, $page_url );
					$f_active = ( $selected_cat === $f_slug );
					?>
					<a href="<?php echo esc_url( $f_link ); ?>" class="dnth-theme-filter-link <?php echo $f_active ? 'is-active' : ''; ?>" <?php echo $f_active ? 'aria-current="page"' : ''; ?>>
						<?php echo esc_html( $f_label ); ?>
					</a>
				<?php endforeach; ?>
			</nav>

			<?php
			$query_args = array(
				'post_type'           => 'themes',
				'post_status'         => 'publish',
				'posts_per_page'      => 24,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
			);

			if ( '' !== $selected_cat ) {
				$query_args['tax_query'] = array(
					array(
						'taxonomy' => 'theme_category',
						'field'    => 'slug',
						'terms'    => $selected_cat,
					),
				);
			}

			$themes_query     = new WP_Query( $query_args );
			$schema_item_list = array();

			if ( $themes_query->have_posts() ) :
				$position_idx = 0;
				?>
				<div class="dnth-projects-grid">
					<?php
					while ( $themes_query->have_posts() ) :
						$themes_query->the_post();
						$position_idx++;
						$theme_id    = get_the_ID();
						$theme_title = get_the_title( $theme_id );
						$details_url = get_permalink( $theme_id );
						$cover_title = devnahian_get_cover_title( $theme_id, '_theme_cover_title' );
						$description = (string) get_post_meta( $theme_id, '_theme_description', true );
						$demo_url    = (string) get_post_meta( $theme_id, '_theme_demo_url', true );
						$version     = (string) get_post_meta( $theme_id, '_theme_version', true );
						$wp_version  = (string) get_post_meta( $theme_id, '_theme_wp_version', true );
						$tech_stack  = get_post_meta( $theme_id, '_theme_tech_stack', true );
						$features    = get_post_meta( $theme_id, '_theme_features', true );

						$terms     = get_the_terms( $theme_id, 'theme_category' );
						$cat_label = __( 'Theme', 'devnahian' );
						$cat_slug  = '';
						if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
							$first_term = $terms[0];
							$cat_label  = (string) $first_term->name;
							$cat_slug   = strtolower( (string) $first_term->slug );
						}

						$theme_schema_node = array(
							'@type'               => 'SoftwareApplication',
							'name'                => wp_strip_all_tags( $theme_title ),
							'description'         => wp_strip_all_tags( '' !== trim( $description ) ? $description : get_the_excerpt( $theme_id ) ),
							'url'                 => $details_url,
							'applicationCategory' => 'Web Theme / Template',
							'operatingSystem'     => 'html' === $cat_slug ? 'Web Browser' : 'WordPress',
							'author'              => array(
								'@type' => 'Person',
								'name'  => 'Abdullah Nahian',
								'url'   => home_url( '/' ),
							),
						);

						if ( '' !== trim( $version ) ) {
							$theme_schema_node['softwareVersion'] = trim( $version );
						}
						if ( '' !== trim( $demo_url ) ) {
							$theme_schema_node['sameAs'] = esc_url_raw( $demo_url );
						}

						$schema_item_list[] = array(
							'@type'    => 'ListItem',
							'position' => $position_idx,
							'item'     => $theme_schema_node,
						);

						$primary_tech = '';
						if ( is_array( $tech_stack ) && ! empty( $tech_stack ) ) {
							foreach ( $tech_stack as $t_item ) {
								if ( '' !== trim( (string) $t_item ) ) {
									$primary_tech = trim( (string) $t_item );
									break;
								}
							}
						}

						$pill_text   = '' !== $primary_tech ? $primary_tech : $cat_label;
						$palette     = devnahian_get_theme_cover_palette( $cat_slug . ' ' . $cat_label . ' ' . $pill_text . ' ' . $cover_title );
						$cover_style = sprintf(
							'--dnth-thm-bg:%1$s;--dnth-thm-accent:%2$s;--dnth-thm-pill-bg:%3$s;--dnth-thm-pill-border:%4$s;--dnth-thm-pill-text:%5$s;',
							$palette['bg'],
							$palette['accent'],
							$palette['pill_bg'],
							$palette['pill_border'],
							$palette['pill_text']
						);
						?>
						<article id="post-<?php echo (int) $theme_id; ?>" <?php post_class( 'dnth-project-card' ); ?>>
							<div class="dnth-project-cover">
								<a href="<?php echo esc_url( $details_url ); ?>" aria-label="<?php echo esc_attr( $theme_title ); ?>">
									<?php if ( has_post_thumbnail( $theme_id ) ) : ?>
										<?php
										echo wp_kses_post(
											get_the_post_thumbnail(
												$theme_id,
												'medium_large',
												array(
													'loading'  => 'lazy',
													'decoding' => 'async',
													'alt'      => $cover_title,
												)
											)
										);
										?>
									<?php else : ?>
										<div class="dnth-theme-cover-frame" style="<?php echo esc_attr( $cover_style ); ?>">
											<div class="dnth-theme-cover-top">
												<span class="dnth-theme-cover-dots" aria-hidden="true">
													<span></span><span></span><span></span>
												</span>
												<span class="dnth-theme-cover-pill"><?php echo esc_html( $pill_text ); ?></span>
											</div>
											<span class="dnth-theme-cover-heading"><?php echo esc_html( $cover_title ); ?></span>
											<div class="dnth-theme-cover-foot">
												<span><?php echo esc_html( $cat_label ); ?></span>
												<span><?php echo esc_html( '' !== trim( $version ) ? $version : ( '' !== trim( $wp_version ) ? $wp_version : get_the_date( 'Y', $theme_id ) ) ); ?></span>
											</div>
										</div>
									<?php endif; ?>
								</a>
							</div>

							<div class="dnth-project-body">
								<div class="dnth-project-meta-top">
									<span class="dnth-project-tag"><?php echo esc_html( $cat_label ); ?></span>
									<?php if ( '' !== trim( $version ) ) : ?>
										<span class="dnth-project-version"><?php echo esc_html( $version ); ?></span>
									<?php endif; ?>
								</div>

								<h2 class="dnth-project-title">
									<a href="<?php echo esc_url( $details_url ); ?>"><?php the_title(); ?></a>
								</h2>

								<?php if ( '' !== trim( $description ) ) : ?>
									<p class="dnth-project-excerpt"><?php echo esc_html( wp_trim_words( $description, 20, '...' ) ); ?></p>
								<?php endif; ?>

								<?php if ( is_array( $tech_stack ) && ! empty( $tech_stack ) ) : ?>
									<ul class="dnth-project-tech-list">
										<?php foreach ( array_slice( $tech_stack, 0, 3 ) as $tech_item ) : ?>
											<?php if ( '' !== trim( (string) $tech_item ) ) : ?>
												<li class="dnth-project-tech-item"><?php echo esc_html( $tech_item ); ?></li>
											<?php endif; ?>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<?php if ( is_array( $features ) && ! empty( $features ) ) : ?>
									<ul class="dnth-project-features-preview">
										<?php foreach ( array_slice( $features, 0, 2 ) as $feature_item ) : ?>
											<?php if ( '' !== trim( (string) $feature_item ) ) : ?>
												<li><?php echo esc_html( $feature_item ); ?></li>
											<?php endif; ?>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>

								<div class="dnth-project-foot">
									<a href="<?php echo esc_url( $details_url ); ?>" class="dnth-project-details-btn">
										<span><?php esc_html_e( 'Theme Details', 'devnahian' ); ?></span>
										<span aria-hidden="true">&rarr;</span>
									</a>
									<?php if ( '' !== trim( $demo_url ) ) : ?>
										<a href="<?php echo esc_url( $demo_url ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-project-details-btn">
											<span><?php esc_html_e( 'Live Demo', 'devnahian' ); ?></span>
											<span aria-hidden="true">&nearr;</span>
										</a>
									<?php endif; ?>
								</div>
							</div>
						</article>
						<?php
					endwhile;
					?>
				</div>
				<?php
			else :
				get_template_part( 'template-parts/content', 'none' );
			endif;
			wp_reset_postdata();

			$themes_schema = array(
				'@context' => 'https://schema.org',
				'@graph'   => array(
					array(
						'@type'       => 'CollectionPage',
						'@id'         => $page_url . '#webpage',
						'name'        => wp_strip_all_tags( $page_title_text ),
						'url'         => $page_url,
						'description' => __( 'Responsive HTML templates and custom WordPress themes built for speed and clean structure by Abdullah Nahian.', 'devnahian' ),
						'inLanguage'  => get_bloginfo( 'language' ),
					),
					array(
						'@type'           => 'BreadcrumbList',
						'@id'             => $page_url . '#breadcrumb',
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
								'name'     => wp_strip_all_tags( $page_title_text ),
								'item'     => $page_url,
							),
						),
					),
				),
			);

			if ( ! empty( $schema_item_list ) ) {
				$themes_schema['@graph'][] = array(
					'@type'           => 'ItemList',
					'@id'             => $page_url . '#itemlist',
					'numberOfItems'   => count( $schema_item_list ),
					'itemListElement' => $schema_item_list,
				);
			}
			?>
		</div>
	</section>

	<script type="application/ld+json"><?php echo wp_json_encode( $themes_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

</main><!-- #main -->

<?php
get_footer();