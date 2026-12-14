<?php
/**
 * Template Name: Template Plugins
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'plugins_api' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
}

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

if ( ! function_exists( 'dnth_format_active_installs' ) ) {
	/**
	 * Format active installs count to match WordPress.org display (e.g., 1,000+, 100+).
	 *
	 * @param int $installs Raw active installs number from API.
	 * @return string
	 */
	function dnth_format_active_installs( $installs ) {
		$installs = absint( $installs );
		if ( $installs >= 1000000 ) {
			return number_format_i18n( floor( $installs / 1000000 ) ) . 'M+';
		}
		if ( $installs >= 10 ) {
			return number_format_i18n( $installs ) . '+';
		}
		return __( 'Less than 10', 'devnahian' );
	}
}

if ( ! function_exists( 'devnahian_get_wporg_plugins_sorted' ) ) {
	/**
	 * Fetch and cache all plugins by author from WordPress.org ordered by active installs.
	 *
	 * @param string $author_slug WordPress.org author slug.
	 * @return array<int,object|array<string,mixed>>
	 */
	function devnahian_get_wporg_plugins_sorted( $author_slug ) {
		$author_slug = sanitize_key( (string) $author_slug );
		if ( '' === $author_slug ) {
			$author_slug = 'nahian91';
		}

		$transient_key = 'dnth_wporg_plugins_sorted_' . $author_slug;
		$wporg_plugins = get_transient( $transient_key );

		if ( false !== $wporg_plugins && is_array( $wporg_plugins ) ) {
			return $wporg_plugins;
		}

		$api_response = plugins_api(
			'query_plugins',
			array(
				'author'   => $author_slug,
				'per_page' => 50,
				'fields'   => array(
					'short_description' => true,
					'description'       => false,
					'sections'          => false,
					'tested'            => true,
					'requires'          => true,
					'requires_php'      => true,
					'rating'            => true,
					'ratings'           => false,
					'downloaded'        => true,
					'downloadlink'      => true,
					'last_updated'      => true,
					'added'             => false,
					'tags'              => false,
					'compatibility'     => false,
					'homepage'          => true,
					'versions'          => false,
					'donate_link'       => false,
					'reviews'           => false,
					'banners'           => true,
					'icons'             => true,
					'active_installs'   => true,
				),
			)
		);

		if ( ! is_wp_error( $api_response ) && ! empty( $api_response->plugins ) ) {
			$wporg_plugins = $api_response->plugins;

			usort(
				$wporg_plugins,
				function ( $a, $b ) {
					$a = (object) $a;
					$b = (object) $b;

					$installs_a = isset( $a->active_installs ) ? (int) $a->active_installs : 0;
					$installs_b = isset( $b->active_installs ) ? (int) $b->active_installs : 0;

					if ( $installs_a === $installs_b ) {
						$downloads_a = isset( $a->downloaded ) ? (int) $a->downloaded : 0;
						$downloads_b = isset( $b->downloaded ) ? (int) $b->downloaded : 0;
						return $downloads_b <=> $downloads_a;
					}

					return $installs_b <=> $installs_a;
				}
			);

			set_transient( $transient_key, $wporg_plugins, 6 * HOUR_IN_SECONDS );
			return $wporg_plugins;
		}

		return array();
	}
}

if ( ! function_exists( 'devnahian_get_premium_cpt_plugins' ) ) {
	/**
	 * Fetch all published items from the 'plugins' CPT for the Premium tab.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	function devnahian_get_premium_cpt_plugins() {
		if ( ! post_type_exists( 'plugins' ) ) {
			return array();
		}

		$query = new WP_Query(
			array(
				'post_type'           => 'plugins',
				'post_status'         => 'publish',
				'posts_per_page'      => 50,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
			)
		);

		$items = array();
		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$pid        = get_the_ID();
				$desc       = (string) get_post_meta( $pid, '_plugin_description', true );
				$demo_url   = (string) get_post_meta( $pid, '_plugin_demo_url', true );
				$dl_url     = (string) get_post_meta( $pid, '_plugin_download_url', true );
				$ver        = (string) get_post_meta( $pid, '_plugin_version', true );
				$wp_ver     = (string) get_post_meta( $pid, '_plugin_wp_version', true );
				$raw_stack  = get_post_meta( $pid, '_plugin_tech_stack', true );
				$raw_feats  = get_post_meta( $pid, '_plugin_features', true );
				$cover_tit  = devnahian_get_cover_title( $pid, '_plugin_cover_title' );
				$thumb_html = has_post_thumbnail( $pid )
					? get_the_post_thumbnail(
						$pid,
						'medium_large',
						array(
							'loading'  => 'lazy',
							'decoding' => 'async',
							'alt'      => $cover_tit,
						)
					)
					: '';

				$stack_items = array();
				if ( is_array( $raw_stack ) ) {
					foreach ( $raw_stack as $st ) {
						if ( '' !== trim( (string) $st ) ) {
							$stack_items[] = trim( (string) $st );
						}
					}
				}

				$feat_items = array();
				if ( is_array( $raw_feats ) ) {
					foreach ( $raw_feats as $ft ) {
						if ( '' !== trim( (string) $ft ) ) {
							$feat_items[] = trim( (string) $ft );
						}
					}
				}

				$items[] = array(
					'id'           => $pid,
					'title'        => get_the_title( $pid ),
					'cover_title'  => $cover_tit,
					'description'  => '' !== trim( $desc ) ? $desc : get_the_excerpt( $pid ),
					'demo_url'     => $demo_url,
					'download_url' => $dl_url,
					'version'      => $ver,
					'wp_version'   => $wp_ver,
					'tech_stack'   => $stack_items,
					'features'     => $feat_items,
					'details_url'  => get_permalink( $pid ),
					'thumb_html'   => $thumb_html,
				);
			}
			wp_reset_postdata();
		}

		return $items;
	}
}

if ( ! function_exists( 'devnahian_enqueue_plugins_tab_styles' ) ) {
	/**
	 * Enqueue tab styles and keep premium card button alignment clean.
	 */
	function devnahian_enqueue_plugins_tab_styles() {
		if ( is_admin() ) {
			return;
		}

		$handle = wp_style_is( 'devnahian-style', 'enqueued' ) ? 'devnahian-style' : 'devnahian-plugins-tabs';
		if ( 'devnahian-plugins-tabs' === $handle ) {
			wp_register_style( $handle, false, array(), defined( 'DEVNAHIAN_VERSION' ) ? DEVNAHIAN_VERSION : '1.0.0' );
			wp_enqueue_style( $handle );
		}

		$css = '
			.dnth-plugin-tab-bar {
				display: flex;
				flex-wrap: wrap;
				gap: 10px;
				margin-bottom: 24px;
			}
			.dnth-plugin-tab-link {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				padding: 8px 18px;
				border-radius: 999px;
				font-size: 13.5px;
				font-weight: 700;
				text-decoration: none;
				border: 1px solid #cbd5e1;
				color: #334155;
				background: #ffffff;
			}
			.dnth-plugin-tab-link.is-active {
				background: #0f172a;
				color: #ffffff;
				border-color: #0f172a;
			}
			.dnth-projects-section .dnth-project-foot {
				display: flex;
				align-items: center;
				justify-content: flex-start;
				margin-top: auto;
			}
			.dnth-projects-section .dnth-project-foot .dnth-project-details-btn {
				width: 100%;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				gap: 6px;
				text-align: center;
				white-space: nowrap;
			}
		';

		wp_add_inline_style( $handle, $css );
	}
}
add_action( 'wp_enqueue_scripts', 'devnahian_enqueue_plugins_tab_styles', 42 );

get_header();

// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public tab query parameter.
$raw_tab    = isset( $_GET['plugin_tab'] ) ? sanitize_key( wp_unslash( $_GET['plugin_tab'] ) ) : 'free';
$active_tab = in_array( $raw_tab, array( 'free', 'premium' ), true ) ? $raw_tab : 'free';

$current_page_id = (int) get_queried_object_id();
$page_url        = get_permalink( $current_page_id );
if ( ! is_string( $page_url ) || '' === $page_url ) {
	$page_url = home_url( '/plugins/' );
}
$page_title_text = get_the_title( $current_page_id ) ?: __( 'WordPress Plugins', 'devnahian' );

$wp_author_slug = get_theme_mod( 'dnth_wporg_author', 'nahian91' );
$wporg_plugins  = devnahian_get_wporg_plugins_sorted( $wp_author_slug );
$premium_items  = devnahian_get_premium_cpt_plugins();

$total_plugins   = count( $wporg_plugins );
$total_premium   = count( $premium_items );
$total_installs  = 0;
$total_downloads = 0;

foreach ( $wporg_plugins as $p_item ) {
	$p_obj            = (object) $p_item;
	$total_installs  += isset( $p_obj->active_installs ) ? absint( $p_obj->active_installs ) : 0;
	$total_downloads += isset( $p_obj->downloaded ) ? absint( $p_obj->downloaded ) : 0;
}

// Build Structured Data (CollectionPage + ItemList of SoftwareApplication + BreadcrumbList).
$schema_list_items = array();
if ( 'free' === $active_tab && ! empty( $wporg_plugins ) ) {
	foreach ( $wporg_plugins as $idx => $s_plugin ) {
		$s_plugin   = (object) $s_plugin;
		$s_slug     = isset( $s_plugin->slug ) ? sanitize_key( $s_plugin->slug ) : '';
		$s_name     = isset( $s_plugin->name ) ? html_entity_decode( wp_strip_all_tags( $s_plugin->name ), ENT_QUOTES, 'UTF-8' ) : '';
		$s_desc     = isset( $s_plugin->short_description ) ? wp_strip_all_tags( $s_plugin->short_description ) : '';
		$s_ver      = ! empty( $s_plugin->version ) ? (string) $s_plugin->version : '1.0.0';
		$s_url      = 'https://wordpress.org/plugins/' . rawurlencode( $s_slug ) . '/';
		$s_dl_url   = ! empty( $s_plugin->download_link ) ? (string) $s_plugin->download_link : 'https://downloads.wordpress.org/plugin/' . rawurlencode( $s_slug ) . '.zip';

		$app_node = array(
			'@type'               => 'SoftwareApplication',
			'name'                => $s_name,
			'description'         => $s_desc,
			'url'                 => $s_url,
			'downloadUrl'         => $s_dl_url,
			'softwareVersion'     => $s_ver,
			'applicationCategory' => 'WordPress Plugin',
			'operatingSystem'     => 'WordPress',
			'author'              => array(
				'@type' => 'Person',
				'name'  => 'Abdullah Nahian',
				'url'   => home_url( '/' ),
			),
			'offers'              => array(
				'@type'         => 'Offer',
				'price'         => '0',
				'priceCurrency' => 'USD',
			),
		);

		$schema_list_items[] = array(
			'@type'    => 'ListItem',
			'position' => $idx + 1,
			'item'     => $app_node,
		);
	}
} elseif ( 'premium' === $active_tab && ! empty( $premium_items ) ) {
	foreach ( $premium_items as $idx => $prem_item ) {
		$schema_list_items[] = array(
			'@type'    => 'ListItem',
			'position' => $idx + 1,
			'item'     => array(
				'@type'               => 'SoftwareApplication',
				'name'                => wp_strip_all_tags( (string) $prem_item['title'] ),
				'description'         => wp_strip_all_tags( (string) $prem_item['description'] ),
				'url'                 => (string) $prem_item['details_url'],
				'softwareVersion'     => ! empty( $prem_item['version'] ) ? (string) $prem_item['version'] : '1.0.0',
				'applicationCategory' => 'WordPress Plugin',
				'operatingSystem'     => 'WordPress',
				'author'              => array(
					'@type' => 'Person',
					'name'  => 'Abdullah Nahian',
					'url'   => home_url( '/' ),
				),
			),
		);
	}
}

$active_canonical_url = ( 'premium' === $active_tab ) ? add_query_arg( 'plugin_tab', 'premium', $page_url ) : $page_url;
$plugins_schema       = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		array(
			'@type'       => 'CollectionPage',
			'@id'         => $active_canonical_url . '#webpage',
			'name'        => wp_strip_all_tags( $page_title_text ),
			'url'         => $active_canonical_url,
			'description' => __( 'Official free WordPress plugins on WordPress.org and custom Premium WordPress plugins built by Abdullah Nahian.', 'devnahian' ),
			'inLanguage'  => get_bloginfo( 'language' ),
		),
		array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $active_canonical_url . '#breadcrumb',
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

if ( ! empty( $schema_list_items ) ) {
	$plugins_schema['@graph'][] = array(
		'@type'           => 'ItemList',
		'@id'             => $active_canonical_url . '#itemlist',
		'numberOfItems'   => count( $schema_list_items ),
		'itemListElement' => $schema_list_items,
	);
}
?>

<main id="primary" class="site-main">

	<section class="dnth-products-hero" aria-labelledby="dnth-plugins-page-title">
		<div class="dnth-container dnth-products-hero-inner">
			<nav class="dnth-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php the_title(); ?></span>
			</nav>
			<h1 id="dnth-plugins-page-title"><?php the_title(); ?></h1>
			<p><?php esc_html_e( 'Official free WordPress plugins from WordPress.org and custom Premium plugins built for modern websites.', 'devnahian' ); ?></p>

			<?php if ( 'free' === $active_tab && $total_plugins > 0 ) : ?>
				<div class="dnth-wp-summary-strip">
					<span><strong><?php echo absint( $total_plugins ); ?></strong> <?php esc_html_e( 'Plugins', 'devnahian' ); ?></span>
					<span aria-hidden="true">&bull;</span>
					<span class="dnth-wp-summary-highlight"><strong><?php echo esc_html( number_format_i18n( $total_installs ) ); ?>+</strong> <?php esc_html_e( 'Active Installations', 'devnahian' ); ?></span>
					<span aria-hidden="true">&bull;</span>
					<span><strong><?php echo esc_html( number_format_i18n( $total_downloads ) ); ?></strong> <?php esc_html_e( 'Total Downloads', 'devnahian' ); ?></span>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="dnth-products-section" aria-label="<?php esc_attr_e( 'Plugins Directory', 'devnahian' ); ?>">
		<div class="dnth-container">
			<nav class="dnth-plugin-tab-bar" aria-label="<?php esc_attr_e( 'Plugin category filter', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( remove_query_arg( 'plugin_tab', $page_url ) ); ?>" class="dnth-plugin-tab-link <?php echo 'free' === $active_tab ? 'is-active' : ''; ?>" <?php echo 'free' === $active_tab ? 'aria-current="page"' : ''; ?>>
					<span><?php esc_html_e( 'Free', 'devnahian' ); ?></span>
					<?php if ( $total_plugins > 0 ) : ?>
						<span>(<?php echo absint( $total_plugins ); ?>)</span>
					<?php endif; ?>
				</a>
				<a href="<?php echo esc_url( add_query_arg( 'plugin_tab', 'premium', $page_url ) ); ?>" class="dnth-plugin-tab-link <?php echo 'premium' === $active_tab ? 'is-active' : ''; ?>" <?php echo 'premium' === $active_tab ? 'aria-current="page"' : ''; ?>>
					<span><?php esc_html_e( 'Premium', 'devnahian' ); ?></span>
					<?php if ( $total_premium > 0 ) : ?>
						<span>(<?php echo absint( $total_premium ); ?>)</span>
					<?php endif; ?>
				</a>
			</nav>

			<?php if ( 'free' === $active_tab ) : ?>
				<?php if ( ! empty( $wporg_plugins ) ) : ?>
					<div class="dnth-products-grid">
						<?php
						foreach ( $wporg_plugins as $plugin ) :
							$plugin = (object) $plugin;

							$slug          = isset( $plugin->slug ) ? sanitize_key( $plugin->slug ) : '';
							$name          = isset( $plugin->name ) ? html_entity_decode( wp_strip_all_tags( $plugin->name ), ENT_QUOTES, 'UTF-8' ) : '';
							$short_desc    = isset( $plugin->short_description ) ? wp_strip_all_tags( $plugin->short_description ) : '';
							$author_clean  = isset( $plugin->author ) ? wp_strip_all_tags( $plugin->author ) : __( 'Abdullah Nahian', 'devnahian' );
							$version       = ! empty( $plugin->version ) ? $plugin->version : '1.0.0';
							$requires_wp   = ! empty( $plugin->requires ) ? $plugin->requires : '5.6';
							$tested_up_to  = ! empty( $plugin->tested ) ? $plugin->tested : '6.7';
							$downloaded    = isset( $plugin->downloaded ) ? number_format_i18n( absint( $plugin->downloaded ) ) : '0';
							$installs_text = dnth_format_active_installs( isset( $plugin->active_installs ) ? $plugin->active_installs : 0 );
							$download_link = ! empty( $plugin->download_link ) ? $plugin->download_link : 'https://downloads.wordpress.org/plugin/' . rawurlencode( $slug ) . '.zip';
							$wporg_url     = 'https://wordpress.org/plugins/' . rawurlencode( $slug ) . '/';

							$last_updated_raw = ! empty( $plugin->last_updated ) ? $plugin->last_updated : '';
							$last_updated_ts  = $last_updated_raw ? strtotime( $last_updated_raw ) : false;
							$last_updated     = $last_updated_ts ? date_i18n( 'F j, Y', $last_updated_ts ) : $last_updated_raw;

							$banners    = isset( $plugin->banners ) ? (array) $plugin->banners : array();
							$banner_url = '';
							if ( ! empty( $banners['high'] ) ) {
								$banner_url = $banners['high'];
							} elseif ( ! empty( $banners['low'] ) ) {
								$banner_url = $banners['low'];
							}

							$icons    = isset( $plugin->icons ) ? (array) $plugin->icons : array();
							$icon_url = '';
							if ( ! empty( $icons['2x'] ) ) {
								$icon_url = $icons['2x'];
							} elseif ( ! empty( $icons['1x'] ) ) {
								$icon_url = $icons['1x'];
							} elseif ( ! empty( $icons['default'] ) ) {
								$icon_url = $icons['default'];
							}
							?>
							<article class="dnth-wp-plugin-card">
								<div class="dnth-wp-banner">
									<span class="dnth-wp-banner-installs">
										<span class="dnth-wp-banner-dot" aria-hidden="true"></span>
										<span>
											<?php
											printf(
												/* translators: %s: Active installs count (e.g., 1,000+). */
												esc_html__( '%s Active Installs', 'devnahian' ),
												esc_html( $installs_text )
											);
											?>
										</span>
									</span>
									<a href="<?php echo esc_url( $wporg_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $name ); ?>">
										<?php if ( ! empty( $banner_url ) ) : ?>
											<img src="<?php echo esc_url( $banner_url ); ?>" width="772" height="250" alt="<?php echo esc_attr( $name ); ?>" loading="lazy" decoding="async">
										<?php else : ?>
											<div class="dnth-wp-banner-fallback">
												<?php if ( ! empty( $icon_url ) ) : ?>
													<img src="<?php echo esc_url( $icon_url ); ?>" width="64" height="64" alt="" loading="lazy" decoding="async">
												<?php endif; ?>
												<span><?php echo esc_html( $name ); ?></span>
											</div>
										<?php endif; ?>
									</a>
								</div>

								<div class="dnth-wp-body">
									<h2 class="dnth-wp-title">
										<a href="<?php echo esc_url( $wporg_url ); ?>" target="_blank" rel="noopener noreferrer">
											<?php echo esc_html( $name ); ?>
										</a>
									</h2>

									<?php if ( ! empty( $short_desc ) ) : ?>
										<p class="dnth-wp-desc"><?php echo esc_html( $short_desc ); ?></p>
									<?php endif; ?>

									<ul class="dnth-wp-specs">
										<li>
											<span class="dnth-wp-spec-label"><?php esc_html_e( 'Author:', 'devnahian' ); ?></span>
											<span class="dnth-wp-spec-val"><?php echo esc_html( $author_clean ); ?></span>
										</li>
										<li>
											<span class="dnth-wp-spec-label"><?php esc_html_e( 'Version:', 'devnahian' ); ?></span>
											<span class="dnth-wp-spec-val dnth-wp-spec-mono"><?php echo esc_html( $version ); ?></span>
										</li>
										<li>
											<span class="dnth-wp-spec-label"><?php esc_html_e( 'Requires WP:', 'devnahian' ); ?></span>
											<span class="dnth-wp-spec-val dnth-wp-spec-mono"><?php echo esc_html( $requires_wp ); ?></span>
										</li>
										<li>
											<span class="dnth-wp-spec-label"><?php esc_html_e( 'Tested Up To:', 'devnahian' ); ?></span>
											<span class="dnth-wp-spec-val dnth-wp-spec-mono"><?php echo esc_html( $tested_up_to ); ?></span>
										</li>
										<li>
											<span class="dnth-wp-spec-label"><?php esc_html_e( 'Downloads:', 'devnahian' ); ?></span>
											<span class="dnth-wp-spec-val dnth-wp-spec-mono"><?php echo esc_html( $downloaded ); ?></span>
										</li>
										<li class="dnth-wp-spec-highlight">
											<span class="dnth-wp-spec-label">
												<svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
												<span><?php esc_html_e( 'Active Installations:', 'devnahian' ); ?></span>
											</span>
											<span class="dnth-wp-install-pill"><?php echo esc_html( $installs_text ); ?></span>
										</li>
										<li>
											<span class="dnth-wp-spec-label"><?php esc_html_e( 'Last Updated:', 'devnahian' ); ?></span>
											<span class="dnth-wp-spec-val"><?php echo esc_html( $last_updated ); ?></span>
										</li>
									</ul>

									<div class="dnth-wp-actions">
										<a href="<?php echo esc_url( $download_link ); ?>" class="dnth-wp-btn-download" rel="noopener noreferrer">
											<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
											<span><?php esc_html_e( 'Download Now', 'devnahian' ); ?></span>
										</a>
										<a href="<?php echo esc_url( $wporg_url ); ?>" class="dnth-wp-btn-org" target="_blank" rel="noopener noreferrer">
											<span><?php esc_html_e( 'View on WP.org', 'devnahian' ); ?></span>
											<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
										</a>
									</div>
								</div>
							</article>
							<?php
						endforeach;
						?>
					</div>
				<?php else : ?>
					<div class="dnth-wp-empty">
						<p><?php esc_html_e( 'Unable to load plugins from WordPress.org at the moment. Please visit', 'devnahian' ); ?> <a href="https://profiles.wordpress.org/nahian91/" target="_blank" rel="noopener noreferrer">profiles.wordpress.org/nahian91</a>.</p>
					</div>
				<?php endif; ?>
			<?php else : ?>
				<?php if ( ! empty( $premium_items ) ) : ?>
					<div class="dnth-projects-grid">
						<?php foreach ( $premium_items as $p_item ) : ?>
							<article id="post-<?php echo (int) $p_item['id']; ?>" class="dnth-project-card">
								<?php if ( '' !== $p_item['thumb_html'] ) : ?>
									<div class="dnth-project-cover">
										<a href="<?php echo esc_url( $p_item['details_url'] ); ?>" aria-label="<?php echo esc_attr( $p_item['title'] ); ?>">
											<?php echo wp_kses_post( $p_item['thumb_html'] ); ?>
										</a>
									</div>
								<?php endif; ?>

								<div class="dnth-project-body">
									<div class="dnth-project-meta-top">
										<span class="dnth-project-tag"><?php esc_html_e( 'Premium', 'devnahian' ); ?></span>
										<?php if ( '' !== trim( (string) $p_item['version'] ) ) : ?>
											<span class="dnth-project-version"><?php echo esc_html( $p_item['version'] ); ?></span>
										<?php endif; ?>
									</div>

									<h2 class="dnth-project-title">
										<a href="<?php echo esc_url( $p_item['details_url'] ); ?>">
											<?php echo esc_html( $p_item['title'] ); ?>
										</a>
									</h2>

									<?php if ( '' !== trim( (string) $p_item['description'] ) ) : ?>
										<p class="dnth-project-excerpt"><?php echo esc_html( wp_trim_words( (string) $p_item['description'], 20, '...' ) ); ?></p>
									<?php endif; ?>

									<?php if ( ! empty( $p_item['tech_stack'] ) ) : ?>
										<ul class="dnth-project-tech-list">
											<?php foreach ( array_slice( (array) $p_item['tech_stack'], 0, 3 ) as $tech_item ) : ?>
												<li class="dnth-project-tech-item"><?php echo esc_html( $tech_item ); ?></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>

									<?php if ( ! empty( $p_item['features'] ) ) : ?>
										<ul class="dnth-project-features-preview">
											<?php foreach ( array_slice( (array) $p_item['features'], 0, 2 ) as $feature_item ) : ?>
												<li><?php echo esc_html( $feature_item ); ?></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>

									<div class="dnth-project-foot">
										<a href="<?php echo esc_url( $p_item['details_url'] ); ?>" class="dnth-project-details-btn">
											<span><?php esc_html_e( 'View Details', 'devnahian' ); ?></span>
											<span aria-hidden="true">&rarr;</span>
										</a>
									</div>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<?php get_template_part( 'template-parts/content', 'none' ); ?>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</section>

	<script type="application/ld+json"><?php echo wp_json_encode( $plugins_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>

</main><!-- #main -->

<?php
get_footer();