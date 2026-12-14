<?php
/**
 * The template for displaying single plugin items (CPT or WordPress.org slug).
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'plugins_api' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
}

if ( ! function_exists( 'devnahian_get_wporg_single_plugin_info' ) ) {
	/**
	 * Fetch and cache full plugin information from WordPress.org by slug.
	 *
	 * @param string $slug WordPress.org plugin slug.
	 * @return array<string,mixed>
	 */
	function devnahian_get_wporg_single_plugin_info( $slug ) {
		$slug = sanitize_title( (string) $slug );
		if ( '' === $slug ) {
			return array();
		}

		$cache_key = 'dnth_single_wporg_v2_' . md5( $slug );
		$cached    = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		$api = plugins_api(
			'plugin_information',
			array(
				'slug'   => $slug,
				'fields' => array(
					'short_description' => true,
					'description'       => false,
					'sections'          => false,
					'tested'            => true,
					'requires'          => true,
					'requires_php'      => true,
					'rating'            => true,
					'num_ratings'       => true,
					'downloaded'        => true,
					'downloadlink'      => true,
					'last_updated'      => true,
					'tags'              => true,
					'homepage'          => true,
					'icons'             => true,
					'banners'           => true,
					'active_installs'   => true,
				),
			)
		);

		if ( is_wp_error( $api ) || ! is_object( $api ) || empty( $api->name ) ) {
			set_transient( $cache_key, array(), HOUR_IN_SECONDS );
			return array();
		}

		$thumb_url = '';
		$banners   = isset( $api->banners ) ? (array) $api->banners : array();
		foreach ( array( 'high', 'low' ) as $b_key ) {
			if ( ! empty( $banners[ $b_key ] ) ) {
				$thumb_url = (string) $banners[ $b_key ];
				break;
			}
		}
		if ( '' === $thumb_url ) {
			$icons = isset( $api->icons ) ? (array) $api->icons : array();
			foreach ( array( '2x', '1x', 'default', 'svg' ) as $i_key ) {
				if ( ! empty( $icons[ $i_key ] ) ) {
					$thumb_url = (string) $icons[ $i_key ];
					break;
				}
			}
		}

		$tags = array();
		if ( ! empty( $api->tags ) && is_array( $api->tags ) ) {
			foreach ( array_slice( array_values( $api->tags ), 0, 5 ) as $t_val ) {
				$clean_t = sanitize_text_field( (string) $t_val );
				if ( '' !== $clean_t ) {
					$tags[] = $clean_t;
				}
			}
		}

		$compat_parts = array();
		if ( ! empty( $api->requires ) ) {
			$compat_parts[] = 'WP ' . sanitize_text_field( (string) $api->requires ) . '+';
		}
		if ( ! empty( $api->tested ) ) {
			$compat_parts[] = 'Tested ' . sanitize_text_field( (string) $api->tested );
		}
		if ( ! empty( $api->requires_php ) ) {
			$compat_parts[] = 'PHP ' . sanitize_text_field( (string) $api->requires_php ) . '+';
		}

		$stars = ! empty( $api->rating )
			? number_format_i18n( min( 5, round( ( (float) $api->rating / 100 ) * 5, 1 ) ), 1 )
			: '';

		$data = array(
			'matched'         => true,
			'slug'            => $slug,
			'title'           => html_entity_decode( wp_strip_all_tags( (string) $api->name ), ENT_QUOTES, 'UTF-8' ),
			'description'     => ! empty( $api->short_description ) ? wp_strip_all_tags( (string) $api->short_description ) : '',
			'version'         => ! empty( $api->version ) ? 'v' . ltrim( (string) $api->version, 'vV' ) : 'v1.0',
			'wp_version'      => implode( ' / ', $compat_parts ),
			'active_installs' => isset( $api->active_installs ) ? absint( $api->active_installs ) : 0,
			'downloaded'      => isset( $api->downloaded ) ? absint( $api->downloaded ) : 0,
			'rating_stars'    => $stars,
			'num_ratings'     => isset( $api->num_ratings ) ? absint( $api->num_ratings ) : 0,
			'last_updated'    => ! empty( $api->last_updated ) ? sanitize_text_field( (string) $api->last_updated ) : '',
			'demo_url'        => ! empty( $api->homepage ) ? esc_url_raw( (string) $api->homepage ) : 'https://wordpress.org/plugins/' . rawurlencode( $slug ) . '/',
			'download_url'    => ! empty( $api->download_link ) ? esc_url_raw( (string) $api->download_link ) : 'https://wordpress.org/plugins/' . rawurlencode( $slug ) . '/',
			'thumb_url'       => esc_url_raw( $thumb_url ),
			'tech_stack'      => $tags,
		);

		set_transient( $cache_key, $data, 6 * HOUR_IN_SECONDS );
		return $data;
	}
}

if ( ! function_exists( 'devnahian_get_single_plugin_palette' ) ) {
	/**
	 * Resolve a deterministic palette for single plugin CSS fallback cover.
	 *
	 * @param string $seed_text Seed string.
	 * @return array{bg:string,accent:string,pill_bg:string,pill_border:string,pill_text:string}
	 */
	function devnahian_get_single_plugin_palette( $seed_text ) {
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
			'emerald' => array(
				'bg'          => 'radial-gradient(ellipse 75% 75% at 88% 14%, rgba(52, 211, 153, 0.28), transparent 62%), radial-gradient(ellipse 65% 65% at 12% 92%, rgba(16, 185, 129, 0.22), transparent 65%), linear-gradient(145deg, #06221c 0%, #064e3b 56%, #0f172a 100%)',
				'accent'      => 'linear-gradient(90deg, #34d399 0%, #2dd4bf 55%, #38bdf8 100%)',
				'pill_bg'     => 'rgba(52, 211, 153, 0.18)',
				'pill_border' => 'rgba(52, 211, 153, 0.45)',
				'pill_text'   => '#6ee7b7',
			),
		);

		$lower = strtolower( trim( (string) $seed_text ) );
		if ( false !== strpos( $lower, 'premium' ) || false !== strpos( $lower, 'pro' ) ) {
			return $palettes['amber'];
		}
		if ( false !== strpos( $lower, 'free' ) ) {
			return $palettes['emerald'];
		}
		return $palettes['sky'];
	}
}

$req_uri       = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
$uri_path      = trim( (string) wp_parse_url( $req_uri, PHP_URL_PATH ), '/' );
$slug_from_url = (string) get_query_var( 'dnth_wporg_plugin_slug' );
if ( '' === $slug_from_url && preg_match( '#/plugins/([a-z0-9-]+)/?$#i', '/' . $uri_path . '/', $m ) ) {
	$slug_from_url = $m[1];
}
$slug_from_url = sanitize_title( $slug_from_url );

$queried_obj = get_queried_object();
$has_wp_post = ( $queried_obj instanceof WP_Post && 'plugins' === $queried_obj->post_type ) || have_posts();

$view = array(
	'is_virtual'      => false,
	'is_free'         => false,
	'canonical_url'   => '',
	'badge_label'     => __( 'Plugin', 'devnahian' ),
	'title'           => '',
	'cover_title'     => '',
	'description'     => '',
	'demo_url'        => '',
	'download_url'    => '',
	'version'         => '',
	'wp_version'      => '',
	'active_installs' => 0,
	'downloaded'      => 0,
	'rating_stars'    => '',
	'num_ratings'     => 0,
	'last_updated'    => '',
	'published'       => '',
	'published_iso'   => '',
	'modified_iso'    => '',
	'tech_stack'      => array(),
	'features'        => array(),
	'thumb_html'      => '',
	'thumb_url'       => '',
	'prev_post'       => null,
	'next_post'       => null,
);

if ( $has_wp_post ) {
	if ( have_posts() ) {
		the_post();
		$post_id = (int) get_the_ID();
	} else {
		$post_id = (int) $queried_obj->ID;
		setup_postdata( $queried_obj );
	}

	$meta_slug  = sanitize_title( (string) get_post_meta( $post_id, '_plugin_wporg_slug', true ) );
	$post_slug  = sanitize_title( (string) get_post_field( 'post_name', $post_id ) );
	$lookup_slg = '' !== $meta_slug ? $meta_slug : $post_slug;
	$wporg_info = '' !== $lookup_slg ? devnahian_get_wporg_single_plugin_info( $lookup_slg ) : array();
	$is_wporg   = ! empty( $wporg_info['matched'] );

	$m_desc  = (string) get_post_meta( $post_id, '_plugin_description', true );
	$m_demo  = (string) get_post_meta( $post_id, '_plugin_demo_url', true );
	$m_dl    = (string) get_post_meta( $post_id, '_plugin_download_url', true );
	$m_ver   = (string) get_post_meta( $post_id, '_plugin_version', true );
	$m_wpver = (string) get_post_meta( $post_id, '_plugin_wp_version', true );
	$m_cover = (string) get_post_meta( $post_id, '_plugin_cover_title', true );
	$m_stack = get_post_meta( $post_id, '_plugin_tech_stack', true );
	$m_feats = get_post_meta( $post_id, '_plugin_features', true );

	$stack_items = array();
	if ( is_array( $m_stack ) && ! empty( $m_stack ) ) {
		foreach ( $m_stack as $st ) {
			if ( '' !== trim( (string) $st ) ) {
				$stack_items[] = trim( (string) $st );
			}
		}
	} elseif ( $is_wporg && ! empty( $wporg_info['tech_stack'] ) ) {
		$stack_items = $wporg_info['tech_stack'];
	}

	$feat_items = array();
	if ( is_array( $m_feats ) ) {
		foreach ( $m_feats as $ft ) {
			if ( '' !== trim( (string) $ft ) ) {
				$feat_items[] = trim( (string) $ft );
			}
		}
	}

	$raw_title               = (string) get_the_title( $post_id );
	$view['is_free']         = $is_wporg;
	$view['canonical_url']   = get_permalink( $post_id );
	$view['badge_label']     = $is_wporg ? __( 'Free', 'devnahian' ) : __( 'Premium', 'devnahian' );
	$view['title']           = '' !== trim( $raw_title ) ? $raw_title : ( $is_wporg ? (string) $wporg_info['title'] : '' );
	$view['cover_title']     = '' !== trim( $m_cover ) ? trim( $m_cover ) : $view['title'];
	$view['description']     = '' !== trim( $m_desc ) ? $m_desc : ( $is_wporg ? (string) $wporg_info['description'] : '' );
	$view['demo_url']        = '' !== trim( $m_demo ) ? $m_demo : ( $is_wporg ? (string) $wporg_info['demo_url'] : '' );
	$view['download_url']    = '' !== trim( $m_dl ) ? $m_dl : ( $is_wporg ? (string) $wporg_info['download_url'] : '' );
	$view['version']         = '' !== trim( $m_ver ) ? $m_ver : ( $is_wporg ? (string) $wporg_info['version'] : '' );
	$view['wp_version']      = '' !== trim( $m_wpver ) ? $m_wpver : ( $is_wporg ? (string) $wporg_info['wp_version'] : '' );
	$view['active_installs'] = $is_wporg ? (int) $wporg_info['active_installs'] : 0;
	$view['downloaded']      = $is_wporg ? (int) $wporg_info['downloaded'] : 0;
	$view['rating_stars']    = $is_wporg ? (string) $wporg_info['rating_stars'] : '';
	$view['num_ratings']     = $is_wporg ? (int) $wporg_info['num_ratings'] : 0;
	$view['last_updated']    = $is_wporg ? (string) $wporg_info['last_updated'] : '';
	$view['published']       = get_the_date( '', $post_id );
	$view['published_iso']   = get_the_date( 'c', $post_id );
	$view['modified_iso']    = get_the_modified_date( 'c', $post_id );
	$view['tech_stack']      = $stack_items;
	$view['features']        = $feat_items;
	$view['thumb_html']      = has_post_thumbnail( $post_id )
		? get_the_post_thumbnail(
			$post_id,
			'large',
			array(
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'decoding'      => 'async',
				'alt'           => $view['title'],
			)
		)
		: '';
	$view['thumb_url']       = has_post_thumbnail( $post_id )
		? (string) get_the_post_thumbnail_url( $post_id, 'large' )
		: ( $is_wporg ? (string) $wporg_info['thumb_url'] : '' );
	$view['prev_post']       = get_previous_post();
	$view['next_post']       = get_next_post();
} elseif ( '' !== $slug_from_url ) {
	$wporg_info = devnahian_get_wporg_single_plugin_info( $slug_from_url );
	if ( ! empty( $wporg_info['matched'] ) ) {
		status_header( 200 );
		global $wp_query;
		if ( $wp_query ) {
			$wp_query->is_404 = false;
		}
		$view['is_virtual']      = true;
		$view['is_free']         = true;
		$view['canonical_url']   = home_url( '/plugins/' . rawurlencode( $slug_from_url ) . '/' );
		$view['badge_label']     = __( 'Free', 'devnahian' );
		$view['title']           = (string) $wporg_info['title'];
		$view['cover_title']     = (string) $wporg_info['title'];
		$view['description']     = (string) $wporg_info['description'];
		$view['demo_url']        = (string) $wporg_info['demo_url'];
		$view['download_url']    = (string) $wporg_info['download_url'];
		$view['version']         = (string) $wporg_info['version'];
		$view['wp_version']      = (string) $wporg_info['wp_version'];
		$view['active_installs'] = (int) $wporg_info['active_installs'];
		$view['downloaded']      = (int) $wporg_info['downloaded'];
		$view['rating_stars']    = (string) $wporg_info['rating_stars'];
		$view['num_ratings']     = (int) $wporg_info['num_ratings'];
		$view['last_updated']    = (string) $wporg_info['last_updated'];
		$view['published']       = __( 'WordPress.org', 'devnahian' );
		$view['tech_stack']      = (array) $wporg_info['tech_stack'];
		$view['thumb_url']       = (string) $wporg_info['thumb_url'];
	}
}

// Ensure proper SEO title, description, canonical, and Open Graph tags even for virtual WP.org plugin routes.
if ( '' !== $view['title'] ) {
	$seo_plugin_title = $view['title'] . ' – ' . __( 'WordPress Plugin', 'devnahian' ) . ' | ' . get_bloginfo( 'name' );
	$seo_plugin_desc  = '' !== trim( $view['description'] )
		? wp_trim_words( wp_strip_all_tags( $view['description'] ), 28, '...' )
		: sprintf( '%s – WordPress plugin developed by Abdullah Nahian.', $view['title'] );

	add_filter(
		'pre_get_document_title',
		function () use ( $seo_plugin_title ) {
			return $seo_plugin_title;
		},
		99
	);

	if ( $view['is_virtual'] ) {
		add_action(
			'wp_head',
			function () use ( $seo_plugin_title, $seo_plugin_desc, $view ) {
				echo '<meta name="description" content="' . esc_attr( $seo_plugin_desc ) . '">' . "\n";
				echo '<meta name="robots" content="index, follow, max-image-preview:large">' . "\n";
				echo '<link rel="canonical" href="' . esc_url( $view['canonical_url'] ) . '">' . "\n";
				echo '<meta property="og:type" content="website">' . "\n";
				echo '<meta property="og:title" content="' . esc_attr( $seo_plugin_title ) . '">' . "\n";
				echo '<meta property="og:description" content="' . esc_attr( $seo_plugin_desc ) . '">' . "\n";
				echo '<meta property="og:url" content="' . esc_url( $view['canonical_url'] ) . '">' . "\n";
				if ( '' !== $view['thumb_url'] ) {
					echo '<meta property="og:image" content="' . esc_url( $view['thumb_url'] ) . '">' . "\n";
				}
				echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
				echo '<meta name="twitter:title" content="' . esc_attr( $seo_plugin_title ) . '">' . "\n";
				echo '<meta name="twitter:description" content="' . esc_attr( $seo_plugin_desc ) . '">' . "\n";
			},
			5
		);
	}
}

get_header();

if ( '' === $view['title'] ) {
	get_template_part( 'template-parts/content', 'none' );
	get_footer();
	return;
}

// Resolve Plugins Directory URL for Breadcrumb & Schema.
$plugins_hub_url   = home_url( '/plugins/' );
$plugins_hub_pages = get_posts(
	array(
		'post_type'              => 'page',
		'post_status'            => 'publish',
		'meta_key'               => '_wp_page_template',
		'meta_value'             => 'template-plugins.php',
		'posts_per_page'         => 1,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	)
);
if ( ! empty( $plugins_hub_pages ) ) {
	$plugins_hub_url = get_permalink( $plugins_hub_pages[0]->ID );
} elseif ( get_post_type_archive_link( 'plugins' ) ) {
	$plugins_hub_url = get_post_type_archive_link( 'plugins' );
}

$contact_phone = get_theme_mod( 'dnth_contact_phone', '+880 1686-195607' );
$contact_email = get_theme_mod( 'dnth_contact_email', 'nahiansylhet@gmail.com' );
$contact_wa    = get_theme_mod( 'dnth_contact_whatsapp', 'https://wa.me/8801686195607' );

$badge_label = (string) $view['badge_label'];
$pill_text   = ! empty( $view['tech_stack'] ) ? (string) $view['tech_stack'][0] : $badge_label;
$palette     = devnahian_get_single_plugin_palette( $badge_label . ' ' . $pill_text );
$cover_style = sprintf(
	'--dnth-plg-bg:%1$s;--dnth-plg-accent:%2$s;--dnth-plg-pill-bg:%3$s;--dnth-plg-pill-border:%4$s;--dnth-plg-pill-text:%5$s;',
	$palette['bg'],
	$palette['accent'],
	$palette['pill_bg'],
	$palette['pill_border'],
	$palette['pill_text']
);

// Build SoftwareApplication + BreadcrumbList JSON-LD Schema.
$software_schema_node = array(
	'@type'               => 'SoftwareApplication',
	'@id'                 => $view['canonical_url'] . '#software',
	'name'                => wp_strip_all_tags( $view['title'] ),
	'description'         => wp_strip_all_tags( $view['description'] ?: $view['title'] ),
	'url'                 => $view['canonical_url'],
	'applicationCategory' => 'WordPress Plugin',
	'operatingSystem'     => 'WordPress',
	'author'              => array(
		'@type' => 'Person',
		'name'  => 'Abdullah Nahian',
		'url'   => home_url( '/' ),
	),
);

if ( '' !== trim( $view['version'] ) ) {
	$software_schema_node['softwareVersion'] = trim( $view['version'] );
}
if ( '' !== trim( $view['download_url'] ) ) {
	$software_schema_node['downloadUrl'] = esc_url_raw( $view['download_url'] );
}
if ( '' !== trim( $view['thumb_url'] ) ) {
	$software_schema_node['image'] = esc_url_raw( $view['thumb_url'] );
	$software_schema_node['screenshot'] = esc_url_raw( $view['thumb_url'] );
}
if ( '' !== trim( $view['published_iso'] ) ) {
	$software_schema_node['datePublished'] = $view['published_iso'];
}
if ( '' !== trim( $view['modified_iso'] ) ) {
	$software_schema_node['dateModified'] = $view['modified_iso'];
}
if ( ! empty( $view['features'] ) ) {
	$software_schema_node['featureList'] = array_values( $view['features'] );
}
if ( $view['is_free'] ) {
	$software_schema_node['offers'] = array(
		'@type'         => 'Offer',
		'price'         => '0',
		'priceCurrency' => 'USD',
		'availability'  => 'https://schema.org/InStock',
	);
}
if ( '' !== $view['rating_stars'] && (float) $view['rating_stars'] > 0 && $view['num_ratings'] > 0 ) {
	$software_schema_node['aggregateRating'] = array(
		'@type'       => 'AggregateRating',
		'ratingValue' => (string) $view['rating_stars'],
		'bestRating'  => '5',
		'worstRating' => '1',
		'ratingCount' => (int) $view['num_ratings'],
	);
}

$single_plugin_schema = array(
	'@context' => 'https://schema.org',
	'@graph'   => array(
		$software_schema_node,
		array(
			'@type'           => 'BreadcrumbList',
			'@id'             => $view['canonical_url'] . '#breadcrumb',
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
					'name'     => __( 'Plugins', 'devnahian' ),
					'item'     => $plugins_hub_url,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => wp_strip_all_tags( $view['title'] ),
					'item'     => $view['canonical_url'],
				),
			),
		),
	),
);
?>

<main id="primary" class="site-main">
	<section class="dnth-single-hero" aria-labelledby="dnth-single-plugin-title">
		<div class="dnth-container dnth-single-hero-inner">
			<nav class="dnth-single-breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'devnahian' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
					<span><?php esc_html_e( 'Home', 'devnahian' ); ?></span>
				</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( $plugins_hub_url ); ?>"><?php esc_html_e( 'Plugins', 'devnahian' ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( $view['title'] ); ?></span>
			</nav>

			<h1 id="dnth-single-plugin-title"><?php echo esc_html( $view['title'] ); ?></h1>

			<?php if ( '' !== trim( $view['description'] ) ) : ?>
				<p class="dnth-single-lead"><?php echo esc_html( wp_trim_words( $view['description'], 28, '...' ) ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== trim( $view['demo_url'] ) || '' !== trim( $view['download_url'] ) ) : ?>
				<div class="dnth-single-hero-actions">
					<?php if ( '' !== trim( $view['demo_url'] ) ) : ?>
						<a href="<?php echo esc_url( $view['demo_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-primary">
							<?php esc_html_e( 'View Plugin / Demo', 'devnahian' ); ?> &nearr;
						</a>
					<?php endif; ?>
					<?php if ( '' !== trim( $view['download_url'] ) ) : ?>
						<a href="<?php echo esc_url( $view['download_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-outline">
							<?php esc_html_e( 'Download Plugin', 'devnahian' ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<div class="dnth-single-wrap">
		<div class="dnth-container">
			<div class="dnth-single-grid">
				<div class="dnth-single-main">
					<div class="dnth-single-cover">
						<?php if ( '' !== $view['thumb_html'] ) : ?>
							<?php echo wp_kses_post( $view['thumb_html'] ); ?>
						<?php elseif ( '' !== $view['thumb_url'] ) : ?>
							<img src="<?php echo esc_url( $view['thumb_url'] ); ?>" width="772" height="250" alt="<?php echo esc_attr( $view['cover_title'] ); ?>" loading="eager" fetchpriority="high" decoding="async" style="width:100%;max-height:360px;object-fit:cover;display:block;border-radius:12px;">
						<?php else : ?>
							<div style="padding:28px;border-radius:12px;background:var(--dnth-plg-bg);color:#f8fafc;<?php echo esc_attr( $cover_style ); ?>">
								<span style="display:inline-block;padding:4px 10px;border-radius:999px;font-size:11px;background:var(--dnth-plg-pill-bg);border:1px solid var(--dnth-plg-pill-border);color:var(--dnth-plg-pill-text);"><?php echo esc_html( $pill_text ); ?></span>
								<p style="margin:14px 0 0;font-size:22px;font-weight:800;line-height:1.3;color:#f8fafc;"><?php echo esc_html( $view['cover_title'] ); ?></p>
							</div>
						<?php endif; ?>
					</div>

					<?php if ( '' !== trim( $view['description'] ) || ! empty( $view['features'] ) ) : ?>
						<article class="dnth-single-article">
							<?php if ( '' !== trim( $view['description'] ) ) : ?>
								<h2><?php esc_html_e( 'About This Plugin', 'devnahian' ); ?></h2>
								<p class="dnth-single-desc-text"><?php echo esc_html( $view['description'] ); ?></p>
							<?php endif; ?>

							<?php if ( ! empty( $view['features'] ) ) : ?>
								<div class="dnth-single-features-block">
									<h3><?php esc_html_e( 'Key Features', 'devnahian' ); ?></h3>
									<ul class="dnth-single-features-list">
										<?php foreach ( $view['features'] as $feature_item ) : ?>
											<li><?php echo esc_html( $feature_item ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>
						</article>
					<?php endif; ?>

					<?php if ( $view['prev_post'] || $view['next_post'] ) : ?>
						<nav class="dnth-post-nav" aria-label="<?php esc_attr_e( 'Plugin Navigation', 'devnahian' ); ?>">
							<?php if ( $view['prev_post'] ) : ?>
								<a href="<?php echo esc_url( get_permalink( $view['prev_post'] ) ); ?>" class="dnth-post-nav-link">
									<span class="dnth-post-nav-dir">&larr; <?php esc_html_e( 'Previous Plugin', 'devnahian' ); ?></span>
									<span class="dnth-post-nav-title"><?php echo esc_html( get_the_title( $view['prev_post'] ) ); ?></span>
								</a>
							<?php else : ?>
								<span></span>
							<?php endif; ?>

							<?php if ( $view['next_post'] ) : ?>
								<a href="<?php echo esc_url( get_permalink( $view['next_post'] ) ); ?>" class="dnth-post-nav-link is-next">
									<span class="dnth-post-nav-dir"><?php esc_html_e( 'Next Plugin', 'devnahian' ); ?> &rarr;</span>
									<span class="dnth-post-nav-title"><?php echo esc_html( get_the_title( $view['next_post'] ) ); ?></span>
								</a>
							<?php endif; ?>
						</nav>
					<?php endif; ?>
				</div>

				<aside class="dnth-single-sidebar" aria-label="<?php esc_attr_e( 'Plugin Details', 'devnahian' ); ?>">
					<div class="dnth-single-card">
						<h2 class="dnth-single-card-title"><?php esc_html_e( 'Plugin Overview', 'devnahian' ); ?></h2>
						<ul class="dnth-spec-list">
							<li class="dnth-spec-row">
								<span class="dnth-spec-label"><?php esc_html_e( 'Type', 'devnahian' ); ?></span>
								<span class="dnth-spec-value"><?php echo esc_html( $badge_label ); ?></span>
							</li>

							<?php if ( '' !== trim( $view['version'] ) ) : ?>
								<li class="dnth-spec-row">
									<span class="dnth-spec-label"><?php esc_html_e( 'Version / Status', 'devnahian' ); ?></span>
									<span class="dnth-spec-value"><?php echo esc_html( $view['version'] ); ?></span>
								</li>
							<?php endif; ?>

							<?php if ( '' !== trim( $view['wp_version'] ) ) : ?>
								<li class="dnth-spec-row">
									<span class="dnth-spec-label"><?php esc_html_e( 'Compatibility', 'devnahian' ); ?></span>
									<span class="dnth-spec-value"><?php echo esc_html( $view['wp_version'] ); ?></span>
								</li>
							<?php endif; ?>

							<?php if ( $view['active_installs'] > 0 ) : ?>
								<li class="dnth-spec-row">
									<span class="dnth-spec-label"><?php esc_html_e( 'Active Installs', 'devnahian' ); ?></span>
									<span class="dnth-spec-value"><?php echo esc_html( number_format_i18n( $view['active_installs'] ) . '+' ); ?></span>
								</li>
							<?php endif; ?>

							<?php if ( $view['downloaded'] > 0 ) : ?>
								<li class="dnth-spec-row">
									<span class="dnth-spec-label"><?php esc_html_e( 'Downloads', 'devnahian' ); ?></span>
									<span class="dnth-spec-value"><?php echo esc_html( number_format_i18n( $view['downloaded'] ) ); ?></span>
								</li>
							<?php endif; ?>

							<?php if ( '' !== $view['rating_stars'] ) : ?>
								<li class="dnth-spec-row">
									<span class="dnth-spec-label"><?php esc_html_e( 'Rating', 'devnahian' ); ?></span>
									<span class="dnth-spec-value"><?php echo esc_html( $view['rating_stars'] . ' / 5.0' ); ?></span>
								</li>
							<?php endif; ?>

							<?php if ( '' !== trim( $view['last_updated'] ) ) : ?>
								<li class="dnth-spec-row">
									<span class="dnth-spec-label"><?php esc_html_e( 'Last Updated', 'devnahian' ); ?></span>
									<span class="dnth-spec-value"><?php echo esc_html( $view['last_updated'] ); ?></span>
								</li>
							<?php endif; ?>

							<?php if ( '' !== trim( $view['published'] ) ) : ?>
								<li class="dnth-spec-row">
									<span class="dnth-spec-label"><?php esc_html_e( 'Source', 'devnahian' ); ?></span>
									<span class="dnth-spec-value"><?php echo esc_html( $view['published'] ); ?></span>
								</li>
							<?php endif; ?>
						</ul>

						<?php if ( ! empty( $view['tech_stack'] ) ) : ?>
							<div class="dnth-single-tags">
								<?php foreach ( $view['tech_stack'] as $tag_item ) : ?>
									<span class="dnth-single-tag"><?php echo esc_html( $tag_item ); ?></span>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<div class="dnth-single-card">
						<h2 class="dnth-single-card-title"><?php esc_html_e( 'Need a Custom Plugin?', 'devnahian' ); ?></h2>
						<p class="dnth-sidebar-cta-copy">
							<?php esc_html_e( 'I build custom WordPress plugins, Gutenberg blocks, Elementor widgets, and WooCommerce solutions tailored to your workflow.', 'devnahian' ); ?>
						</p>
						<div class="dnth-sidebar-actions">
							<a href="<?php echo esc_url( $contact_wa ); ?>" target="_blank" rel="noopener noreferrer" class="dnth-btn dnth-btn-wa">
								<?php esc_html_e( 'Chat on WhatsApp', 'devnahian' ); ?>
							</a>
							<a href="mailto:<?php echo esc_attr( antispambot( $contact_email ) ); ?>" class="dnth-btn dnth-btn-outline">
								<?php esc_html_e( 'Send Email', 'devnahian' ); ?>
							</a>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $contact_phone ) ); ?>" class="dnth-btn dnth-btn-outline">
								<?php echo esc_html( $contact_phone ); ?>
							</a>
						</div>
					</div>
				</aside>
			</div>
		</div>
	</div>

	<script type="application/ld+json"><?php echo wp_json_encode( $single_plugin_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
</main><!-- #main -->

<?php
get_footer();